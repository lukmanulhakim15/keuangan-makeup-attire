<?php
declare(strict_types=1);
session_start();
if (!empty($_SESSION['admin_id'])) { header('Location: index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__ . '/config/database.php';
    $username = trim($_POST['username'] ?? '');
    $password = (string)($_POST['password'] ?? '');
    $stmt = $pdo->prepare('SELECT id, name, username, password_hash, is_active FROM users WHERE username=? LIMIT 1');
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if ($user && (int)$user['is_active'] === 1 && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int)$user['id'];
        $_SESSION['admin_name'] = $user['name'];
        header('Location: index.php'); exit;
    }
    $error = 'Username atau password salah.';
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login Amanda</title><script src="https://cdn.tailwindcss.com"></script><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet"></head>
<body class="min-h-screen bg-[#FAF7F5] flex items-center justify-center p-4" style="font-family:'Plus Jakarta Sans',sans-serif">
<form method="post" class="bg-white w-full max-w-md rounded-3xl border border-[#F0E6E2] p-8 shadow-xl">
<div class="text-center mb-7"><div class="mx-auto w-14 h-14 rounded-2xl bg-[#F3EAE9] text-[#9E676C] grid place-items-center text-2xl font-bold">A</div><h1 class="text-2xl font-bold mt-4 text-[#2B2324]">Amanda Booking</h1><p class="text-sm text-gray-500 mt-1">Masuk ke panel manajemen</p></div>
<?php if($error): ?><div class="bg-red-50 text-red-700 rounded-xl p-3 text-sm mb-4"><?=htmlspecialchars($error,ENT_QUOTES,'UTF-8')?></div><?php endif; ?>
<label class="block text-sm font-semibold mb-1">Username</label><input name="username" required autocomplete="username" class="w-full border rounded-xl p-3 mb-4">
<label class="block text-sm font-semibold mb-1">Password</label><input type="password" name="password" required autocomplete="current-password" class="w-full border rounded-xl p-3 mb-6">
<button class="w-full bg-[#9E676C] hover:bg-[#855358] text-white font-semibold rounded-xl p-3">Login</button>
</form></body></html>
