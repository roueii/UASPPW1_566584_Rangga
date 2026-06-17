-- database.sql
-- Gabungan Skema Tabel (DDL), Fungsi, Triggers, Views, dan Data Seeder
-- UAS PBD X PPW - Sejenak Rasa

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS pembayaran;
DROP TABLE IF EXISTS detail_pesanan;
DROP TABLE IF EXISTS menu;
DROP TABLE IF EXISTS pesanan;
DROP TABLE IF EXISTS pelanggan;
SET FOREIGN_KEY_CHECKS = 1;

-- =========================================================================
-- 1. TABEL-TABEL UTAMA (DDL)
-- =========================================================================

CREATE TABLE pelanggan (
    id_pelanggan INT AUTO_INCREMENT PRIMARY KEY,
    nama_pelanggan VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    telepon VARCHAR(15),
    alamat TEXT,
    username VARCHAR(50) UNIQUE,
    password VARCHAR(255)
) ENGINE=InnoDB;

CREATE TABLE menu (
    id_menu INT AUTO_INCREMENT PRIMARY KEY,
    nama_menu VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    harga DECIMAL(10,2) NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    foto VARCHAR(255),
    status_menu VARCHAR(20) NOT NULL DEFAULT 'Tersedia',
    CONSTRAINT chk_status_menu CHECK (status_menu IN ('Tersedia', 'Habis'))
) ENGINE=InnoDB;

CREATE TABLE pesanan (
    id_pesanan INT AUTO_INCREMENT PRIMARY KEY,
    id_pelanggan INT NOT NULL,
    tanggal_pesanan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_harga DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    status_pesanan VARCHAR(20) NOT NULL DEFAULT 'Pending',
    CONSTRAINT chk_status_pesanan CHECK (status_pesanan IN ('Pending', 'Diproses', 'Selesai', 'Dibatalkan')),
    FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE detail_pesanan (
    id_detail INT AUTO_INCREMENT PRIMARY KEY,
    id_pesanan INT NOT NULL,
    id_menu INT NOT NULL,
    jumlah INT NOT NULL CHECK (jumlah > 0),
    harga_satuan DECIMAL(10,2) NOT NULL CHECK (harga_satuan >= 0),
    subtotal DECIMAL(10,2) NOT NULL CHECK (subtotal >= 0),
    FOREIGN KEY (id_pesanan) REFERENCES pesanan(id_pesanan) ON DELETE CASCADE,
    FOREIGN KEY (id_menu) REFERENCES menu(id_menu) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE pembayaran (
    id_pembayaran INT AUTO_INCREMENT PRIMARY KEY,
    id_pesanan INT UNIQUE NOT NULL,
    tanggal_pembayaran TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    jumlah_bayar DECIMAL(10,2) NOT NULL CHECK (jumlah_bayar >= 0),
    metode_pembayaran VARCHAR(20) NOT NULL,
    status_pembayaran VARCHAR(20) NOT NULL DEFAULT 'Belum Bayar',
    bukti_pembayaran VARCHAR(255),
    CONSTRAINT chk_metode_pembayaran CHECK (metode_pembayaran IN ('Cash', 'Transfer', 'QRIS')),
    CONSTRAINT chk_status_pembayaran CHECK (status_pembayaran IN ('Belum Bayar', 'Lunas')),
    FOREIGN KEY (id_pesanan) REFERENCES pesanan(id_pesanan) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =========================================================================
-- 2. VIEWS, FUNGSI, DAN TRIGGERS
-- =========================================================================

-- View 1: Pendapatan Harian
CREATE OR REPLACE VIEW view_pendapatan_harian AS
SELECT 
    DATE(tanggal_pembayaran) AS tanggal,
    COUNT(id_pembayaran) AS total_transaksi,
    SUM(jumlah_bayar) AS total_pendapatan
FROM pembayaran
WHERE status_pembayaran = 'Lunas'
GROUP BY DATE(tanggal_pembayaran);

-- View 2: Peringatan Stok Menipis (< 5)
CREATE OR REPLACE VIEW view_peringatan_stok AS
SELECT 
    id_menu, 
    nama_menu, 
    stok, 
    status_menu 
FROM menu 
WHERE stok < 5;

-- Fungsi 1: Total Belanja Pelanggan
DROP FUNCTION IF EXISTS fn_total_belanja_pelanggan;
DELIMITER $$
CREATE FUNCTION fn_total_belanja_pelanggan(p_id_pelanggan INT) 
RETURNS DECIMAL(10,2)
DETERMINISTIC
READS SQL DATA
BEGIN
    DECLARE v_total DECIMAL(10,2);
    
    SELECT COALESCE(SUM(total_harga), 0) INTO v_total
    FROM pesanan
    WHERE id_pelanggan = p_id_pelanggan 
      AND status_pesanan = 'Selesai';
      
    RETURN v_total;
END$$
DELIMITER ;

-- Fungsi 2: Cek Ketersediaan Stok
DROP FUNCTION IF EXISTS fn_cek_stok;
DELIMITER $$
CREATE FUNCTION fn_cek_stok(p_id_menu INT, p_jumlah_diminta INT) 
RETURNS VARCHAR(20)
DETERMINISTIC
READS SQL DATA
BEGIN
    DECLARE v_stok INT;
    DECLARE v_status VARCHAR(20);
    
    SELECT stok INTO v_stok FROM menu WHERE id_menu = p_id_menu;
    
    IF v_stok >= p_jumlah_diminta THEN
        SET v_status = 'Tersedia';
    ELSE
        SET v_status = 'Stok Tidak Cukup';
    END IF;
    
    RETURN v_status;
END$$
DELIMITER ;

-- Trigger 1: Potong Stok Otomatis Saat Pesanan Masuk
DROP TRIGGER IF EXISTS trg_potong_stok;
DELIMITER $$
CREATE TRIGGER trg_potong_stok
AFTER INSERT ON detail_pesanan
FOR EACH ROW
BEGIN
    UPDATE menu 
    SET stok = stok - NEW.jumlah
    WHERE id_menu = NEW.id_menu;
END$$
DELIMITER ;

-- Trigger 2: Update Otomatis Total Harga Pesanan
DROP TRIGGER IF EXISTS trg_update_total_harga;
DELIMITER $$
CREATE TRIGGER trg_update_total_harga
AFTER INSERT ON detail_pesanan
FOR EACH ROW
BEGIN
    UPDATE pesanan 
    SET total_harga = total_harga + NEW.subtotal
    WHERE id_pesanan = NEW.id_pesanan;
END$$
DELIMITER ;

-- =========================================================================
-- 3. SEED DATA CONTOH (DML)
-- =========================================================================

SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE pembayaran;
TRUNCATE TABLE detail_pesanan;
TRUNCATE TABLE pesanan;
TRUNCATE TABLE menu;
TRUNCATE TABLE pelanggan;
SET FOREIGN_KEY_CHECKS = 1;

-- Seed Pelanggan & Akun Admin (Password admin: admin123)
INSERT INTO pelanggan (nama_pelanggan, email, telepon, alamat, username, password) VALUES
('Admin Sejenak Rasa', 'admin@sejenakrasa.com', '081111111111', 'Kantor Sejenak Rasa', 'admin', '$2y$10$cPuMELJ8vzuwr8TzgEQLKuxFHWiwMBX9BLnmvpZpQPD8NGQ5EhOJu'),
('Budi Santoso', 'budi@gmail.com', '081234567890', 'Jl. Merdeka No. 10, Jakarta', 'budi_santoso', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'), 
('Siti Rahma', 'siti@gmail.com', '085678901234', 'Jl. Sudirman No. 25, Bandung', 'siti_rahma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Andi Wijaya', 'andi@gmail.com', '087890123456', 'Jl. Diponegoro No. 8, Yogyakarta', 'andi_wijaya', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Dewi Sartika', 'dewi@gmail.com', '089012345678', 'Jl. Kartini No. 4, Surabaya', 'dewi_sartika', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Seed Menu
INSERT INTO menu (nama_menu, deskripsi, harga, stok, foto, status_menu) VALUES
('Ayam Bakar Sejenak Madu', 'Nasi dengan Ayam bakar bumbu madu khas Sejenak Rasa + Sambal + Lalapan', 22000.00, 15, 'menu_ayam_madu.jpg', 'Tersedia'),
('Ayam Bakar Sejenak Rica', 'Nasi dengan Ayam bakar bumbu rica-rica super pedas + Lalapan', 23000.00, 3, 'menu_ayam_rica.jpg', 'Tersedia'), 
('Ayam Bakar Sejenak Original', 'Nasi dengan Ayam bakar bumbu original legendaris + Sambal korek', 20000.00, 20, 'menu_ayam_original.jpg', 'Tersedia'),
('Es Teh Selasih', 'Es Teh Manis segar dengan taburan biji selasih', 5000.00, 50, 'menu_es_teh.jpg', 'Tersedia'),
('Es Jeruk Peras', 'Es Jeruk Peras dari jeruk lokal pilihan', 7000.00, 25, 'menu_es_jeruk.jpg', 'Tersedia');

-- Seed Transaksi 1 (Budi Santoso)
INSERT INTO pesanan (id_pesanan, id_pelanggan, tanggal_pesanan, total_harga, status_pesanan) VALUES
(1, 2, '2026-06-15 12:30:00', 0.00, 'Selesai');
INSERT INTO detail_pesanan (id_pesanan, id_menu, jumlah, harga_satuan, subtotal) VALUES
(1, 1, 2, 22000.00, 44000.00),
(1, 4, 2, 5000.00, 10000.00);
INSERT INTO pembayaran (id_pesanan, tanggal_pembayaran, jumlah_bayar, metode_pembayaran, status_pembayaran, bukti_pembayaran) VALUES
(1, '2026-06-15 12:35:00', 54000.00, 'QRIS', 'Lunas', 'bukti_budi.jpg');

-- Seed Transaksi 2 (Siti Rahma)
INSERT INTO pesanan (id_pesanan, id_pelanggan, tanggal_pesanan, total_harga, status_pesanan) VALUES
(2, 3, '2026-06-16 11:00:00', 0.00, 'Selesai');
INSERT INTO detail_pesanan (id_pesanan, id_menu, jumlah, harga_satuan, subtotal) VALUES
(2, 2, 1, 23000.00, 23000.00),
(2, 5, 1, 7000.00, 7000.00);
INSERT INTO pembayaran (id_pesanan, tanggal_pembayaran, jumlah_bayar, metode_pembayaran, status_pembayaran, bukti_pembayaran) VALUES
(2, '2026-06-16 11:05:00', 30000.00, 'Transfer', 'Lunas', 'bukti_siti.jpg');

-- Seed Transaksi 3 (Andi Wijaya)
INSERT INTO pesanan (id_pesanan, id_pelanggan, tanggal_pesanan, total_harga, status_pesanan) VALUES
(3, 4, '2026-06-16 14:15:00', 0.00, 'Selesai');
INSERT INTO detail_pesanan (id_pesanan, id_menu, jumlah, harga_satuan, subtotal) VALUES
(3, 3, 3, 20000.00, 60000.00),
(3, 4, 3, 5000.00, 15000.00);
INSERT INTO pembayaran (id_pesanan, tanggal_pembayaran, jumlah_bayar, metode_pembayaran, status_pembayaran, bukti_pembayaran) VALUES
(3, '2026-06-16 14:20:00', 75000.00, 'Cash', 'Lunas', NULL);

-- Seed Transaksi 4 (Dewi Sartika)
INSERT INTO pesanan (id_pesanan, id_pelanggan, tanggal_pesanan, total_harga, status_pesanan) VALUES
(4, 5, '2026-06-16 15:00:00', 0.00, 'Pending');
INSERT INTO detail_pesanan (id_pesanan, id_menu, jumlah, harga_satuan, subtotal) VALUES
(4, 1, 1, 22000.00, 22000.00);
INSERT INTO pembayaran (id_pesanan, tanggal_pembayaran, jumlah_bayar, metode_pembayaran, status_pembayaran, bukti_pembayaran) VALUES
(4, '2026-06-16 15:00:00', 22000.00, 'Transfer', 'Belum Bayar', NULL);

-- =========================================================================
-- 4. CONTOH-CONTOH KUERI KOMPLEKS (JOIN 5 TABEL / SUBQUERY / HAVING)
-- =========================================================================
/*
-- A. Kueri Join 5 Tabel (Dashboard Admin)
SELECT 
    p.id_pelanggan, p.nama_pelanggan, o.id_pesanan, o.tanggal_pesanan,
    m.nama_menu, d.jumlah AS jumlah_porsi, d.harga_satuan, d.subtotal,
    o.total_harga AS total_keseluruhan, pay.metode_pembayaran, pay.status_pembayaran
FROM pelanggan p
INNER JOIN pesanan o ON p.id_pelanggan = o.id_pelanggan
INNER JOIN detail_pesanan d ON o.id_pesanan = d.id_pesanan
INNER JOIN menu m ON d.id_menu = m.id_menu
LEFT JOIN pembayaran pay ON o.id_pesanan = pay.id_pesanan
ORDER BY o.tanggal_pesanan DESC;

-- B. Kueri Menu Terlaris di atas Rata-rata Penjualan (HAVING + Subquery)
SELECT m.id_menu, m.nama_menu, SUM(d.jumlah) AS total_porsi_terjual
FROM menu m
INNER JOIN detail_pesanan d ON m.id_menu = d.id_menu
GROUP BY m.id_menu, m.nama_menu
HAVING total_porsi_terjual >= (
    SELECT AVG(sub.total_porsi)
    FROM (SELECT SUM(jumlah) AS total_porsi FROM detail_pesanan GROUP BY id_menu) sub
);
*/
