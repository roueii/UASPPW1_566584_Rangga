DROP TABLE IF EXISTS pembayaran;
DROP TABLE IF EXISTS detail_pesanan;
DROP TABLE IF EXISTS menu;
DROP TABLE IF EXISTS pesanan;
DROP TABLE IF EXISTS pelanggan;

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
    id_pesanan INT UNIQUE NOT NULL, -- Relasi 1:1 diwakili dengan UNIQUE FK
    tanggal_pembayaran TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    jumlah_bayar DECIMAL(10,2) NOT NULL CHECK (jumlah_bayar >= 0),
    metode_pembayaran VARCHAR(20) NOT NULL,
    status_pembayaran VARCHAR(20) NOT NULL DEFAULT 'Belum Bayar',
    bukti_pembayaran VARCHAR(255),
    CONSTRAINT chk_metode_pembayaran CHECK (metode_pembayaran IN ('Cash', 'Transfer', 'QRIS')),
    CONSTRAINT chk_status_pembayaran CHECK (status_pembayaran IN ('Belum Bayar', 'Lunas')),
    FOREIGN KEY (id_pesanan) REFERENCES pesanan(id_pesanan) ON DELETE CASCADE
) ENGINE=InnoDB;
