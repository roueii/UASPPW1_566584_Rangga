<?php
// pages/checkout.php
// Pemrosesan Checkout Transaksi Pelanggan

include '../includes/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['cart']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: cart.php");
    exit;
}

$nama_pelanggan = trim($_POST['nama_pelanggan']);
$email = trim($_POST['email']) ?: null;
$telepon = trim($_POST['telepon']) ?: null;
$alamat = trim($_POST['alamat']) ?: null;

if (empty($nama_pelanggan)) {
    $_SESSION['error'] = "Nama lengkap wajib diisi.";
    header("Location: cart.php");
    exit;
}

try {
    $pdo->beginTransaction();

    foreach ($_SESSION['cart'] as $id_menu => $item) {
        $stmt_cek = $pdo->prepare("SELECT fn_cek_stok(?, ?) AS status_stok");
        $stmt_cek->execute([$id_menu, $item['qty']]);
        $res = $stmt_cek->fetch();
        
        if ($res['status_stok'] !== 'Tersedia') {
            throw new Exception("Stok untuk menu '{$item['nama_menu']}' tidak mencukupi. Silakan kurangi jumlah belanja Anda.");
        }
    }
    $stmt_cust = $pdo->prepare("INSERT INTO pelanggan (nama_pelanggan, email, telepon, alamat) VALUES (?, ?, ?, ?)");
    $stmt_cust->execute([$nama_pelanggan, $email, $telepon, $alamat]);
    $id_pelanggan = $pdo->lastInsertId();

    $stmt_order = $pdo->prepare("INSERT INTO pesanan (id_pelanggan, status_pesanan) VALUES (?, 'Pending')");
    $stmt_order->execute([$id_pelanggan]);
    $id_pesanan = $pdo->lastInsertId();

    $stmt_detail = $pdo->prepare("INSERT INTO detail_pesanan (id_pesanan, id_menu, jumlah, harga_satuan, subtotal) VALUES (?, ?, ?, ?, ?)");
    foreach ($_SESSION['cart'] as $id_menu => $item) {
        $stmt_detail->execute([
            $id_pesanan,
            $id_menu,
            $item['qty'],
            $item['harga'],
            $item['subtotal']
        ]);
    }

    $stmt_total = $pdo->prepare("SELECT total_harga FROM pesanan WHERE id_pesanan = ?");
    $stmt_total->execute([$id_pesanan]);
    $order_data = $stmt_total->fetch();
    $total_harga = $order_data['total_harga'];

    $stmt_pay = $pdo->prepare("INSERT INTO pembayaran (id_pesanan, jumlah_bayar, metode_pembayaran, status_pembayaran) VALUES (?, ?, 'Transfer', 'Belum Bayar')");
    $stmt_pay->execute([$id_pesanan, $total_harga]);

    $pdo->commit();

    $_SESSION['cart'] = [];
    
    header("Location: payment.php?id_pesanan=" . $id_pesanan);
    exit;

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    
    $_SESSION['error'] = $e->getMessage();
    header("Location: cart.php");
    exit;
}
?>
