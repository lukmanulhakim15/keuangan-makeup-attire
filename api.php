<?php
declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');

function respond(array $data, int $status = 200): never {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}
if (empty($_SESSION['admin_id'])) respond(['success'=>false,'message'=>'Sesi login berakhir. Silakan login kembali.'], 401);

require __DIR__ . '/config/database.php';

$action = $_GET['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

function body(): array {
    $data = json_decode(file_get_contents('php://input'), true);
    return is_array($data) ? $data : [];
}
function txOut(array $r): array {
    return [
        'id'=>(int)$r['id'],
        'date'=>$r['transaction_date'],
        'type'=>$r['transaction_type'],
        'category'=>$r['category'],
        'desc'=>$r['description'],
        'alamat'=>$r['address'] ?? '',
        'amount'=>(float)$r['amount'],
        'statusPembayaran'=>$r['payment_status'],
        'nominalDP'=>(float)$r['dp_amount'],
        'sisaPembayaran'=>(float)$r['remaining_amount']
    ];
}

try {
    if ($action === 'bootstrap' && $method === 'GET') {
        $rows = $pdo->query("SELECT * FROM financial_transactions ORDER BY transaction_date DESC, id DESC")->fetchAll();
        $settingsRows = $pdo->query("SELECT setting_key, setting_value FROM app_settings")->fetchAll();
        $settings = [];
        foreach ($settingsRows as $row) $settings[$row['setting_key']] = $row['setting_value'];
        respond(['success'=>true, 'transactions'=>array_map('txOut',$rows), 'settings'=>[
            'brandName'=>$settings['brand_name'] ?? 'Amanda',
            'brandTagline'=>$settings['brand_tagline'] ?? 'Makeup & Attire',
            'ownerName'=>$settings['owner_name'] ?? 'Amanda Putri'
        ]]);
    }

    if ($method !== 'POST') respond(['success'=>false,'message'=>'Metode tidak diizinkan.'],405);
    $data = body();

    if ($action === 'save') {
        $id = isset($data['id']) && $data['id'] !== '' ? (int)$data['id'] : 0;
        $date = trim((string)($data['date'] ?? ''));
        $type = (string)($data['type'] ?? '');
        $category = (string)($data['category'] ?? '');
        $desc = trim((string)($data['desc'] ?? ''));
        $address = trim((string)($data['alamat'] ?? ''));
        $amount = (float)($data['amount'] ?? 0);
        $status = (string)($data['statusPembayaran'] ?? 'Lunas');
        $dp = $status === 'DP' ? (float)($data['nominalDP'] ?? 0) : $amount;
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/',$date) || !in_array($type,['Pemasukan','Pengeluaran'],true) || !in_array($category,['Makeup','Attire'],true) || !in_array($status,['DP','Lunas'],true) || $desc === '' || $amount <= 0 || $dp < 0 || $dp > $amount || ($status==='DP' && $dp<=0)) {
            respond(['success'=>false,'message'=>'Data tidak valid. Periksa tanggal, kategori, keterangan, nominal, dan DP.'],422);
        }
        $remaining = $status === 'DP' ? $amount - $dp : 0;
        if ($id > 0) {
            $stmt = $pdo->prepare("UPDATE financial_transactions SET transaction_date=?, transaction_type=?, category=?, description=?, address=?, amount=?, payment_status=?, dp_amount=?, remaining_amount=?, updated_at=NOW() WHERE id=?");
            $stmt->execute([$date,$type,$category,$desc,$address,$amount,$status,$dp,$remaining,$id]);
            if (!$stmt->rowCount()) {
                $check=$pdo->prepare("SELECT id FROM financial_transactions WHERE id=?"); $check->execute([$id]);
                if (!$check->fetch()) respond(['success'=>false,'message'=>'Transaksi tidak ditemukan.'],404);
            }
        } else {
            $stmt = $pdo->prepare("INSERT INTO financial_transactions (transaction_date,transaction_type,category,description,address,amount,payment_status,dp_amount,remaining_amount,created_by) VALUES (?,?,?,?,?,?,?,?,?,?)");
            $stmt->execute([$date,$type,$category,$desc,$address,$amount,$status,$dp,$remaining,(int)$_SESSION['admin_id']]);
            $id = (int)$pdo->lastInsertId();
        }
        $q=$pdo->prepare("SELECT * FROM financial_transactions WHERE id=?"); $q->execute([$id]);
        respond(['success'=>true,'transaction'=>txOut($q->fetch())]);
    }

    if ($action === 'delete') {
        $id=(int)($data['id'] ?? 0);
        if ($id<=0) respond(['success'=>false,'message'=>'ID transaksi tidak valid.'],422);
        $stmt=$pdo->prepare("DELETE FROM financial_transactions WHERE id=?");
        $stmt->execute([$id]);
        if (!$stmt->rowCount()) respond(['success'=>false,'message'=>'Transaksi tidak ditemukan.'],404);
        respond(['success'=>true]);
    }

    if ($action === 'settings') {
        $map = ['brand_name'=>'brandName','brand_tagline'=>'brandTagline','owner_name'=>'ownerName'];
        foreach ($map as $key=>$field) {
            $value = trim((string)($data[$field] ?? ''));
            $stmt=$pdo->prepare("INSERT INTO app_settings (setting_key,setting_value) VALUES (?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)");
            $stmt->execute([$key,$value]);
        }
        respond(['success'=>true]);
    }

    respond(['success'=>false,'message'=>'Aksi tidak dikenal.'],404);
} catch (Throwable $e) {
    error_log((string)$e);
    respond(['success'=>false,'message'=>'Terjadi kesalahan server. Periksa log PHP.'],500);
}
