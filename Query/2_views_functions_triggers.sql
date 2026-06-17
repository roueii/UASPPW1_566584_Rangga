
CREATE OR REPLACE VIEW view_pendapatan_harian AS
SELECT 
    DATE(tanggal_pembayaran) AS tanggal,
    COUNT(id_pembayaran) AS total_transaksi,
    SUM(jumlah_bayar) AS total_pendapatan
FROM pembayaran
WHERE status_pembayaran = 'Lunas'
GROUP BY DATE(tanggal_pembayaran);

CREATE OR REPLACE VIEW view_peringatan_stok AS
SELECT 
    id_menu, 
    nama_menu, 
    stok, 
    status_menu 
FROM menu 
WHERE stok < 5;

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
