CREATE DATABASE IF NOT EXISTS amanda_booking CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE amanda_booking;

CREATE TABLE IF NOT EXISTS users (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 username VARCHAR(60) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('super_admin','admin','staff') NOT NULL DEFAULT 'admin',
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 last_login_at DATETIME NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS app_settings (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 setting_key VARCHAR(100) NOT NULL UNIQUE,
 setting_value TEXT NULL,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT IGNORE INTO app_settings(setting_key,setting_value) VALUES
('brand_name','Amanda'),('brand_tagline','Makeup & Attire'),('owner_name','Amanda Putri');

CREATE TABLE IF NOT EXISTS financial_transactions (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 transaction_date DATE NOT NULL,
 transaction_type ENUM('Pemasukan','Pengeluaran') NOT NULL,
 category ENUM('Makeup','Attire') NOT NULL,
 description VARCHAR(255) NOT NULL,
 address VARCHAR(255) NULL,
 amount DECIMAL(14,2) NOT NULL DEFAULT 0,
 payment_status ENUM('DP','Lunas') NOT NULL DEFAULT 'Lunas',
 dp_amount DECIMAL(14,2) NOT NULL DEFAULT 0,
 remaining_amount DECIMAL(14,2) NOT NULL DEFAULT 0,
 created_by BIGINT UNSIGNED NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_financial_user FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE SET NULL,
 INDEX idx_financial_date(transaction_date),
 INDEX idx_financial_category(category),
 INDEX idx_financial_type(transaction_type)
) ENGINE=InnoDB;

-- Tabel pendukung untuk pengembangan modul booking terperinci berikutnya.
CREATE TABLE IF NOT EXISTS customers (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(150) NOT NULL,
 whatsapp VARCHAR(30) NULL,
 instagram VARCHAR(100) NULL,
 address TEXT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS booking_makeup (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 booking_code VARCHAR(40) NOT NULL UNIQUE,
 customer_id BIGINT UNSIGNED NULL,
 service_type ENUM('Makeup Reguler','Engagement') NOT NULL DEFAULT 'Makeup Reguler',
 event_date DATE NOT NULL,
 event_time TIME NULL,
 makeup_theme VARCHAR(150) NULL,
 makeup_package VARCHAR(150) NULL,
 decoration_color VARCHAR(100) NULL,
 total_cost DECIMAL(14,2) NOT NULL DEFAULT 0,
 booking_status ENUM('Menunggu DP','Fix Booking','Selesai','Dibatalkan') NOT NULL DEFAULT 'Menunggu DP',
 notes TEXT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(customer_id) REFERENCES customers(id) ON DELETE SET NULL,
 INDEX idx_makeup_event_date(event_date)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS attire_items (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 item_code VARCHAR(60) NOT NULL UNIQUE,
 item_name VARCHAR(150) NOT NULL,
 size VARCHAR(30) NULL,
 color VARCHAR(60) NULL,
 rental_price DECIMAL(14,2) NOT NULL DEFAULT 0,
 item_status ENUM('Tersedia','Tidak Aktif','Perawatan') NOT NULL DEFAULT 'Tersedia'
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS booking_attire (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 rental_code VARCHAR(40) NOT NULL UNIQUE,
 customer_id BIGINT UNSIGNED NULL,
 attire_item_id BIGINT UNSIGNED NULL,
 rental_date DATE NULL,
 event_date DATE NOT NULL,
 return_date DATE NULL,
 rental_price DECIMAL(14,2) NOT NULL DEFAULT 0,
 rental_status ENUM('Belum Diambil','Sedang Disewa','Sudah Kembali','Dibatalkan') NOT NULL DEFAULT 'Belum Diambil',
 notes TEXT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(customer_id) REFERENCES customers(id) ON DELETE SET NULL,
 FOREIGN KEY(attire_item_id) REFERENCES attire_items(id) ON DELETE SET NULL,
 INDEX idx_attire_event_date(event_date)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS payment_transactions (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 financial_transaction_id BIGINT UNSIGNED NULL,
 payment_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 payment_type ENUM('DP','Pembayaran Tambahan','Pelunasan','Refund') NOT NULL,
 amount DECIMAL(14,2) NOT NULL,
 payment_method VARCHAR(40) NOT NULL DEFAULT 'Transfer',
 proof_file VARCHAR(255) NULL,
 notes TEXT NULL,
 FOREIGN KEY(financial_transaction_id) REFERENCES financial_transactions(id) ON DELETE CASCADE,
 INDEX idx_payment_date(payment_date)
) ENGINE=InnoDB;
