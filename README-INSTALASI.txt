AMANDA BOOKING MANAGEMENT - PHP NATIVE + MYSQL
================================================

ISI PAKET
- index.php              Dashboard dan seluruh UI transaksi dari file asli
- api.php                API PHP untuk membaca/menyimpan/mengubah/menghapus data MySQL
- login.php              Login admin
- logout.php             Logout
- create_admin.php       Pembuatan akun admin pertama (hapus setelah digunakan)
- config/database.php    Koneksi PDO
- database.sql           Struktur database

INSTALASI XAMPP
1. Ekstrak folder amanda_booking_php ke C:\xampp\htdocs\
2. Jalankan Apache dan MySQL di XAMPP.
3. Buka http://localhost/phpmyadmin
4. Import file database.sql.
5. Periksa config/database.php:
   DB_HOST=127.0.0.1, DB_NAME=amanda_booking, DB_USER=root, DB_PASS=''
6. Buka http://localhost/amanda_booking_php/create_admin.php
7. Buat username dan password admin (minimal 10 karakter).
8. HAPUS create_admin.php setelah admin berhasil dibuat.
9. Buka http://localhost/amanda_booking_php/login.php
10. Login dan gunakan aplikasi.

CATATAN PERBAIKAN
- Menghapus integrasi Firebase dengan konfigurasi placeholder.
- Menghapus ketergantungan penyimpanan localStorage untuk transaksi.
- Data transaksi kini dibaca dan disimpan melalui PHP API + MySQL.
- Menambahkan validasi transaksi dan prepared statements PDO.
- Menambahkan login berbasis PHP session dan password_hash/password_verify.
- Menambahkan tombol logout.
- Pengaturan brand disimpan di MySQL.
- Data contoh browser tidak otomatis dimasukkan ke database.

FITUR YANG ADA DI FILE ASLI
Dashboard KPI/grafik, kategori pemasukan-pengeluaran Makeup dan Attire,
filter keuangan, laporan, ekspor PDF, pengaturan brand, tambah/edit/hapus transaksi.

BATASAN VERSI INI
File yang Anda unggah adalah satu halaman dashboard keuangan dengan transaksi umum,
bukan seluruh modul booking Makeup/Attire dan bukan file backend Apps Script.
Karena itu paket ini mengonversi fitur yang memang ada di file tersebut.
Tabel database booking terperinci sudah disiapkan sebagai fondasi, tetapi CRUD
booking, inventaris, dan kalender terpisah belum diimplementasikan dalam paket ini.

AKSES INTERNET
Jangan langsung mengekspos XAMPP di komputer pribadi ke internet.
Untuk penggunaan online, unggah paket ke VPS/hosting yang mendukung PHP dan MySQL,
gunakan HTTPS, ganti kredensial database, dan nonaktifkan/hapus create_admin.php.
