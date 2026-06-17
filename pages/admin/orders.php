<?php
// pages/admin/orders.php
// Kelola & Update Status Pesanan Pelanggan

include '../../includes/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

$id_pesanan = isset($_GET['id_pesanan']) ? (int)$_GET['id_pesanan'] : 0;
$msg = '';
$msg_type = 'success';

// Proses Update Status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $status_pesanan = $_POST['status_pesanan'];
    $status_pembayaran = $_POST['status_pembayaran'];
    
    try {
        $pdo->beginTransaction();
        
        // Update status pesanan
        $stmt1 = $pdo->prepare("UPDATE pesanan SET status_pesanan = ? WHERE id_pesanan = ?");
        $stmt1->execute([$status_pesanan, $id_pesanan]);
        
        // Update status pembayaran
        $stmt2 = $pdo->prepare("UPDATE pembayaran SET status_pembayaran = ? WHERE id_pesanan = ?");
        $stmt2->execute([$status_pembayaran, $id_pesanan]);
        
        $pdo->commit();
        $msg = "Status pesanan #{$id_pesanan} berhasil diperbarui!";
        $msg_type = 'success';
    } catch (\PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $msg = "Gagal memperbarui status: " . $e->getMessage();
        $msg_type = 'error';
    }
}

// Fetch order list or detailed single order
$order = null;
$items = [];
if ($id_pesanan > 0) {
    // 1. Get detailed order (JOIN pesanan, pelanggan, pembayaran)
    $stmt = $pdo->prepare("
        SELECT 
            o.*, p.nama_pelanggan, p.email, p.telepon, p.alamat,
            pay.metode_pembayaran, pay.status_pembayaran, pay.bukti_pembayaran
        FROM pesanan o
        INNER JOIN pelanggan p ON o.id_pelanggan = p.id_pelanggan
        INNER JOIN pembayaran pay ON o.id_pesanan = pay.id_pesanan
        WHERE o.id_pesanan = ?
    ");
    $stmt->execute([$id_pesanan]);
    $order = $stmt->fetch();
    
    if ($order) {
        // 2. Get order items (JOIN detail_pesanan, menu)
        $stmt_items = $pdo->prepare("
            SELECT d.*, m.nama_menu 
            FROM detail_pesanan d
            INNER JOIN menu m ON d.id_menu = m.id_menu
            WHERE d.id_pesanan = ?
        ");
        $stmt_items->execute([$id_pesanan]);
        $items = $stmt_items->fetchAll();
    }
} else {
    // Get all orders list
    $stmt_all = $pdo->query("
        SELECT 
            o.id_pesanan, o.tanggal_pesanan, o.total_harga, o.status_pesanan,
            p.nama_pelanggan, pay.status_pembayaran
        FROM pesanan o
        INNER JOIN pelanggan p ON o.id_pelanggan = p.id_pelanggan
        INNER JOIN pembayaran pay ON o.id_pesanan = pay.id_pesanan
        ORDER BY o.tanggal_pesanan DESC
    ");
    $all_orders = $stmt_all->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan - Sejenak Rasa</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .admin-header {
            background-color: var(--primary);
            color: white;
            padding: 20px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 3px solid var(--secondary);
        }
        .admin-header h1 {
            font-family: var(--font-serif);
            font-size: 1.8rem;
        }
        .admin-nav-bar {
            background-color: var(--accent);
            padding: 10px 24px;
            display: flex;
            gap: 20px;
        }
        .admin-nav-bar a {
            color: var(--primary-dark);
            font-weight: 700;
            font-size: 0.95rem;
            text-decoration: none;
        }
        .admin-nav-bar a:hover, .admin-nav-bar a.active {
            color: var(--primary);
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="admin-header">
    <h1>Sejenak Rasa - Control Panel</h1>
    <div style="display: flex; align-items: center; gap: 15px;">
        <span style="font-weight: 600;">Halo, <?php echo htmlspecialchars($_SESSION['admin_name']); ?>!</span>
        <a href="logout.php" class="btn-secondary" style="border-color: white; color: white !important; font-size: 0.85rem; padding: 6px 12px; text-decoration: none;">Keluar</a>
    </div>
</div>

<div class="admin-nav-bar">
    <a href="index.php">📊 Dashboard</a>
    <a href="orders.php" class="active">🛒 Kelola Pesanan</a>
    <a href="menu.php">🍗 Kelola Menu</a>
    <a href="../../index.php" target="_blank">🌐 Lihat Website</a>
</div>

<div class="container">
    
    <?php if (!empty($msg)): ?>
        <div class="card" style="margin-bottom: 24px; border-color: <?php echo $msg_type === 'success' ? 'var(--success)' : 'var(--danger)'; ?>; background-color: <?php echo $msg_type === 'success' ? 'rgba(61,139,122,0.05)' : 'rgba(224,122,95,0.05)'; ?>;">
            <p style="font-weight: 600; color: <?php echo $msg_type === 'success' ? 'var(--success)' : 'var(--danger)'; ?>;">
                <?php echo $msg_type === 'success' ? '✓' : '✗'; ?> <?php echo $msg; ?>
            </p>
        </div>
    <?php endif; ?>

    <?php if ($order): ?>
        <!-- VIEW 1: DETAILED SINGLE ORDER VIEW -->
        <div style="margin-bottom: 20px;">
            <a href="orders.php" style="font-weight: 600; color: var(--primary); text-decoration: none;">&larr; Kembali ke Daftar Pesanan</a>
        </div>
        
        <div style="display: grid; grid-template-columns: 1.2fr 1fr; gap: 32px; align-items: start;">
            <!-- Kolom Kiri: Rincian Item & Pelanggan -->
            <div>
                <div class="card" style="margin-bottom: 24px;">
                    <h3 class="card-title">Rincian Pesanan #<?php echo $order['id_pesanan']; ?></h3>
                    
                    <h4 style="margin-top: 16px; border-bottom: 1px solid var(--accent); padding-bottom: 6px;">Data Pelanggan</h4>
                    <table style="width: 100%; margin-top: 8px;">
                        <tr>
                            <td style="font-weight: 600; border-bottom: none; width: 30%; padding: 6px 0;">Nama</td>
                            <td style="border-bottom: none; padding: 6px 0;"><?php echo htmlspecialchars($order['nama_pelanggan']); ?></td>
                        </tr>
                        <tr>
                            <td style="font-weight: 600; border-bottom: none; padding: 6px 0;">Telepon</td>
                            <td style="border-bottom: none; padding: 6px 0;"><?php echo htmlspecialchars($order['telepon'] ?: '-'); ?></td>
                        </tr>
                        <tr>
                            <td style="font-weight: 600; border-bottom: none; padding: 6px 0;">Email</td>
                            <td style="border-bottom: none; padding: 6px 0;"><?php echo htmlspecialchars($order['email'] ?: '-'); ?></td>
                        </tr>
                        <tr>
                            <td style="font-weight: 600; border-bottom: none; padding: 6px 0;">Meja / Alamat</td>
                            <td style="border-bottom: none; padding: 6px 0;"><?php echo nl2br(htmlspecialchars($order['alamat'] ?: '-')); ?></td>
                        </tr>
                    </table>

                    <h4 style="margin-top: 24px; border-bottom: 1px solid var(--accent); padding-bottom: 6px;">Daftar Item Belanja</h4>
                    <table style="width: 100%; margin-top: 8px;">
                        <thead>
                            <tr>
                                <th style="background: none; color: var(--text-dark); border-bottom: 2px solid var(--accent); padding: 8px 0;">Menu</th>
                                <th style="background: none; color: var(--text-dark); border-bottom: 2px solid var(--accent); padding: 8px 0; text-align: center;">Qty</th>
                                <th style="background: none; color: var(--text-dark); border-bottom: 2px solid var(--accent); padding: 8px 0; text-align: right;">Harga Satuan</th>
                                <th style="background: none; color: var(--text-dark); border-bottom: 2px solid var(--accent); padding: 8px 0; text-align: right;">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item): ?>
                                <tr>
                                    <td style="padding: 10px 0;"><?php echo htmlspecialchars($item['nama_menu']); ?></td>
                                    <td style="padding: 10px 0; text-align: center;"><?php echo $item['jumlah']; ?></td>
                                    <td style="padding: 10px 0; text-align: right;">Rp <?php echo number_format($item['harga_satuan'], 0, ',', '.'); ?></td>
                                    <td style="padding: 10px 0; text-align: right; font-weight: 600;">Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <tr style="border-top: 2px dashed var(--accent);">
                                <td colspan="3" style="font-weight: 800; font-size: 1.1rem; color: var(--primary); padding-top: 16px;">Total Belanja</td>
                                <td style="font-weight: 800; font-size: 1.1rem; color: var(--primary); padding-top: 16px; text-align: right;">
                                    Rp <?php echo number_format($order['total_harga'], 0, ',', '.'); ?>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Kolom Kanan: Verifikasi Pembayaran & Form Aksi -->
            <div>
                <!-- Form Update Status -->
                <div class="card" style="margin-bottom: 24px;">
                    <h3 class="card-title">Update Status Transaksi</h3>
                    <form action="orders.php?id_pesanan=<?php echo $id_pesanan; ?>" method="POST">
                        <div class="form-group">
                            <label for="status_pesanan">Status Pesanan</label>
                            <select id="status_pesanan" name="status_pesanan" class="form-control">
                                <option value="Pending" <?php echo $order['status_pesanan'] === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="Diproses" <?php echo $order['status_pesanan'] === 'Diproses' ? 'selected' : ''; ?>>Diproses</option>
                                <option value="Selesai" <?php echo $order['status_pesanan'] === 'Selesai' ? 'selected' : ''; ?>>Selesai</option>
                                <option value="Dibatalkan" <?php echo $order['status_pesanan'] === 'Dibatalkan' ? 'selected' : ''; ?>>Dibatalkan</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="status_pembayaran">Status Pembayaran</label>
                            <select id="status_pembayaran" name="status_pembayaran" class="form-control">
                                <option value="Belum Bayar" <?php echo $order['status_pembayaran'] === 'Belum Bayar' ? 'selected' : ''; ?>>Belum Bayar</option>
                                <option value="Lunas" <?php echo $order['status_pembayaran'] === 'Lunas' ? 'selected' : ''; ?>>Lunas</option>
                            </select>
                        </div>

                        <div style="background-color: var(--bg-warm); padding: 12px; border-radius: var(--radius-sm); border: 1px solid var(--accent); margin-bottom: 20px;">
                            <p style="font-size: 0.9rem; margin-bottom: 4px;"><strong>Metode Terpilih:</strong> <?php echo htmlspecialchars($order['metode_pembayaran']); ?></p>
                            <p style="font-size: 0.9rem;"><strong>Jumlah Bayar:</strong> Rp <?php echo number_format($order['total_harga'], 0, ',', '.'); ?></p>
                        </div>
                        
                        <button type="submit" name="update_status" class="btn-primary" style="width: 100%; justify-content: center; padding: 12px; border: none;">
                            Simpan Perubahan Status
                        </button>
                    </form>
                </div>

                <!-- Bukti Pembayaran Upload Inspector -->
                <div class="card">
                    <h3 class="card-title">Bukti Pembayaran</h3>
                    <?php if (empty($order['bukti_pembayaran'])): ?>
                        <p style="color: var(--text-light); text-align: center; padding: 20px;">Belum ada bukti pembayaran yang diunggah oleh pelanggan.</p>
                    <?php else: ?>
                        <div style="text-align: center;">
                            <img src="../../assets/img/payments/<?php echo htmlspecialchars($order['bukti_pembayaran']); ?>" alt="Bukti Pembayaran" style="max-width: 100%; max-height: 400px; border-radius: var(--radius-sm); border: 2px solid var(--accent); box-shadow: var(--shadow-sm);">
                            <div style="margin-top: 12px;">
                                <a href="../../assets/img/payments/<?php echo htmlspecialchars($order['bukti_pembayaran']); ?>" target="_blank" class="btn-secondary" style="font-size: 0.85rem; padding: 8px 16px; text-decoration: none;">
                                    Buka Gambar di Tab Baru
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    <?php else: ?>
        <!-- VIEW 2: ALL ORDERS LIST VIEW -->
        <div class="card">
            <h3 class="card-title">Semua Pesanan Masuk</h3>
            <?php if (empty($all_orders)): ?>
                <p style="color: var(--text-light); text-align: center; padding: 40px 0;">Belum ada pesanan masuk dalam sistem.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Tanggal</th>
                                <th>Pelanggan</th>
                                <th>Total Harga</th>
                                <th>Status Bayar</th>
                                <th>Status Order</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($all_orders as $o): ?>
                                <tr>
                                    <td style="font-weight: 700;">#<?php echo $o['id_pesanan']; ?></td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($o['tanggal_pesanan'])); ?></td>
                                    <td><?php echo htmlspecialchars($o['nama_pelanggan']); ?></td>
                                    <td style="font-weight: 600;">Rp <?php echo number_format($o['total_harga'], 0, ',', '.'); ?></td>
                                    <td>
                                        <span class="badge <?php echo $o['status_pembayaran'] === 'Lunas' ? 'selesai' : 'pending'; ?>">
                                            <?php echo htmlspecialchars($o['status_pembayaran']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge <?php echo strtolower($o['status_pesanan']); ?>">
                                            <?php echo htmlspecialchars($o['status_pesanan']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="orders.php?id_pesanan=<?php echo $o['id_pesanan']; ?>" class="btn btn-primary text-white text-decoration-none" style="font-size: 0.8rem; padding: 6px 12px; box-shadow: none;">
                                            Detail & Aksi
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

</div>

</body>
</html>
