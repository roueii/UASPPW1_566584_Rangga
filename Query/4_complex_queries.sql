SELECT 
    p.id_pelanggan,
    p.nama_pelanggan,
    o.id_pesanan,
    o.tanggal_pesanan,
    m.nama_menu,
    d.jumlah AS jumlah_porsi,
    d.harga_satuan,
    d.subtotal AS total_item,
    o.total_harga AS total_keseluruhan,
    pay.metode_pembayaran,
    pay.status_pembayaran,
    pay.tanggal_pembayaran
FROM pelanggan p
INNER JOIN pesanan o ON p.id_pelanggan = o.id_pelanggan
INNER JOIN detail_pesanan d ON o.id_pesanan = d.id_pesanan
INNER JOIN menu m ON d.id_menu = m.id_menu
LEFT JOIN pembayaran pay ON o.id_pesanan = pay.id_pesanan
ORDER BY o.tanggal_pesanan DESC, d.id_detail ASC;

SELECT 
    m.id_menu,
    m.nama_menu,
    m.harga,
    SUM(d.jumlah) AS total_porsi_terjual,
    SUM(d.subtotal) AS total_pendapatan_menu
FROM menu m
INNER JOIN detail_pesanan d ON m.id_menu = d.id_menu
GROUP BY m.id_menu, m.nama_menu, m.harga
HAVING total_porsi_terjual >= (
    SELECT AVG(sub.total_porsi)
    FROM (
        SELECT SUM(jumlah) AS total_porsi
        FROM detail_pesanan
        GROUP BY id_menu
    ) sub
)
ORDER BY total_porsi_terjual DESC;

SELECT 
    p.id_pelanggan,
    p.nama_pelanggan,
    p.email,
    p.telepon,
    SUM(o.total_harga) AS total_seluruh_belanja,
    COUNT(o.id_pesanan) AS jumlah_transaksi_sukses
FROM pelanggan p
INNER JOIN pesanan o ON p.id_pelanggan = o.id_pelanggan
WHERE o.status_pesanan = 'Selesai'
GROUP BY p.id_pelanggan, p.nama_pelanggan, p.email, p.telepon
HAVING total_seluruh_belanja > (
    SELECT AVG(sub_belanja.total_belanja)
    FROM (
        SELECT SUM(total_harga) AS total_belanja
        FROM pesanan
        WHERE status_pesanan = 'Selesai'
        GROUP BY id_pelanggan
    ) sub_belanja
)
ORDER BY total_seluruh_belanja DESC;
