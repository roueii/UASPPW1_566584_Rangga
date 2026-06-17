SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE pembayaran;
TRUNCATE TABLE detail_pesanan;
TRUNCATE TABLE pesanan;
TRUNCATE TABLE menu;
TRUNCATE TABLE pelanggan;
SET FOREIGN_KEY_CHECKS = 1;

INSERT INTO pelanggan (nama_pelanggan, email, telepon, alamat, username, password) VALUES
('Admin Sejenak Rasa', 'admin@sejenakrasa.com', '081111111111', 'Kantor Sejenak Rasa', 'admin', '$2y$10$cPuMELJ8vzuwr8TzgEQLKuxFHWiwMBX9BLnmvpZpQPD8NGQ5EhOJu'),
('Budi Santoso', 'budi@gmail.com', '081234567890', 'Jl. Merdeka No. 10, Jakarta', 'budi_santoso', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'), 
('Siti Rahma', 'siti@gmail.com', '085678901234', 'Jl. Sudirman No. 25, Bandung', 'siti_rahma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Andi Wijaya', 'andi@gmail.com', '087890123456', 'Jl. Diponegoro No. 8, Yogyakarta', 'andi_wijaya', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Dewi Sartika', 'dewi@gmail.com', '089012345678', 'Jl. Kartini No. 4, Surabaya', 'dewi_sartika', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

INSERT INTO menu (nama_menu, deskripsi, harga, stok, foto, status_menu) VALUES
('Ayam Bakar Sejenak Madu', 'Nasi dengan Ayam bakar bumbu madu khas Sejenak Rasa + Sambal + Lalapan', 22000.00, 15, 'menu_ayam_madu.jpg', 'Tersedia'),
('Ayam Bakar Sejenak Rica', 'Nasi dengan Ayam bakar bumbu rica-rica super pedas + Lalapan', 23000.00, 3, 'menu_ayam_rica.jpg', 'Tersedia'), 
('Ayam Bakar Sejenak Original', 'Nasi dengan Ayam bakar bumbu original legendaris + Sambal korek', 20000.00, 20, 'menu_ayam_original.jpg', 'Tersedia'),
('Es Teh Selasih', 'Es Teh Manis segar dengan taburan biji selasih', 5000.00, 50, 'menu_es_teh.jpg', 'Tersedia'),
('Es Jeruk Peras', 'Es Jeruk Peras dari jeruk lokal pilihan', 7000.00, 25, 'menu_es_jeruk.jpg', 'Tersedia');

INSERT INTO pesanan (id_pelanggan, tanggal_pesanan, total_harga, status_pesanan) VALUES
(2, '2026-06-15 12:30:00', 0.00, 'Selesai'); -- Kemarin

INSERT INTO detail_pesanan (id_pesanan, id_menu, jumlah, harga_satuan, subtotal) VALUES
(1, 1, 2, 22000.00, 44000.00),
(1, 4, 2, 5000.00, 10000.00);

INSERT INTO pembayaran (id_pesanan, tanggal_pembayaran, jumlah_bayar, metode_pembayaran, status_pembayaran, bukti_pembayaran) VALUES
(1, '2026-06-15 12:35:00', 54000.00, 'QRIS', 'Lunas', 'bukti_budi.jpg');

INSERT INTO pesanan (id_pelanggan, tanggal_pesanan, total_harga, status_pesanan) VALUES
(3, '2026-06-16 11:00:00', 0.00, 'Selesai'); -- Hari ini

INSERT INTO detail_pesanan (id_pesanan, id_menu, jumlah, harga_satuan, subtotal) VALUES
(2, 2, 1, 23000.00, 23000.00),
(2, 5, 1, 7000.00, 7000.00);

INSERT INTO pembayaran (id_pesanan, tanggal_pembayaran, jumlah_bayar, metode_pembayaran, status_pembayaran, bukti_pembayaran) VALUES
(2, '2026-06-16 11:05:00', 30000.00, 'Transfer', 'Lunas', 'bukti_siti.jpg');

INSERT INTO pesanan (id_pelanggan, tanggal_pesanan, total_harga, status_pesanan) VALUES
(4, '2026-06-16 14:15:00', 0.00, 'Selesai'); 

INSERT INTO detail_pesanan (id_pesanan, id_menu, jumlah, harga_satuan, subtotal) VALUES
(3, 3, 3, 20000.00, 60000.00),
(3, 4, 3, 5000.00, 15000.00);

-- Insert Pembayaran Ketiga (Andi)
INSERT INTO pembayaran (id_pesanan, tanggal_pembayaran, jumlah_bayar, metode_pembayaran, status_pembayaran, bukti_pembayaran) VALUES
(3, '2026-06-16 14:20:00', 75000.00, 'Cash', 'Lunas', NULL);

INSERT INTO pesanan (id_pelanggan, tanggal_pesanan, total_harga, status_pesanan) VALUES
(5, '2026-06-16 15:00:00', 0.00, 'Pending'); 

INSERT INTO detail_pesanan (id_pesanan, id_menu, jumlah, harga_satuan, subtotal) VALUES
(4, 1, 1, 22000.00, 22000.00);

INSERT INTO pembayaran (id_pesanan, tanggal_pembayaran, jumlah_bayar, metode_pembayaran, status_pembayaran, bukti_pembayaran) VALUES
(4, '2026-06-16 15:00:00', 22000.00, 'Transfer', 'Belum Bayar', NULL);
