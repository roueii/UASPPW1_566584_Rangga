<?php
// pages/admin/index.php
// Dashboard Utama Admin Sejenak Rasa

include '../../includes/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// 1. Ambil data Pendapatan Harian dari View 1 (view_pendapatan_harian)
try {
    $stmt_revenue = $pdo->query("SELECT * FROM view_pendapatan_harian ORDER BY tanggal DESC LIMIT 7");
    $revenues = $stmt_revenue->fetchAll();
    
    // Hitung total pendapatan keseluruhan
    $stmt_total_rev = $pdo->query("SELECT SUM(total_pendapatan) as grand_total FROM view_pendapatan_harian");
    $grand_total = (float)$stmt_total_rev->fetch()['grand_total'];
} catch (\PDOException $e) {
    $revenues = [];
    $grand_total = 0.0;
}

// 2. Ambil data Stok Menipis dari View 2 (view_peringatan_stok)
try {
    $stmt_stock = $pdo->query("SELECT * FROM view_peringatan_stok");
    $low_stock_items = $stmt_stock->fetchAll();
} catch (\PDOException $e) {
    $low_stock_items = [];
}

// 3. Ambil data Riwayat Pesanan dengan Kueri Kompleks (JOIN 5 Tabel)
try {
    $stmt_orders = $pdo->query("
        SELECT 
            o.id_pesanan,
            o.tanggal_pesanan,
            o.total_harga,
            o.status_pesanan,
            p.nama_pelanggan,
            pay.metode_pembayaran,
            pay.status_pembayaran,
            pay.bukti_pembayaran,
            GROUP_CONCAT(CONCAT(m.nama_menu, ' (', d.jumlah, 'x)') SEPARATOR ', ') AS rincian_menu
        FROM pesanan o
        INNER JOIN pelanggan p ON o.id_pelanggan = p.id_pelanggan
        INNER JOIN detail_pesanan d ON o.id_pesanan = d.id_pesanan
        INNER JOIN menu m ON d.id_menu = m.id_menu
        LEFT JOIN pembayaran pay ON o.id_pesanan = pay.id_pesanan
        GROUP BY o.id_pesanan, o.tanggal_pesanan, o.total_harga, o.status_pesanan, p.nama_pelanggan, pay.metode_pembayaran, pay.status_pembayaran, pay.bukti_pembayaran
        ORDER BY o.tanggal_pesanan DESC
        LIMIT 10
    ");
    $orders = $stmt_orders->fetchAll();
} catch (\PDOException $e) {
    $orders = [];
    $orders_error = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Sejenak Rasa</title>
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
        .badge-warning-custom {
            background-color: var(--danger);
            color: white;
            padding: 2px 8px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 700;
        }
    </style>
</head>
<body>

<!-- Admin Header -->
<div class="admin-header">
    <div>
        <h1>Sejenak Rasa - Control Panel</h1>
    </div>
    <div style="display: flex; align-items: center; gap: 15px;">
        <span style="font-weight: 600;">Halo, <?php echo htmlspecialchars($_SESSION['admin_name']); ?>!</span>
        <a href="logout.php" class="btn-secondary" style="border-color: white; color: white !important; font-size: 0.85rem; padding: 6px 12px; text-decoration: none;">Keluar</a>
    </div>
</div>

<!-- Admin Sub Navigation -->
<div class="admin-nav-bar">
    <a href="index.php" class="active">📊 Dashboard</a>
    <a href="orders.php">🛒 Kelola Pesanan</a>
    <a href="menu.php">🍗 Kelola Menu</a>
    <a href="../../index.php" target="_blank">🌐 Lihat Website</a>
</div>

<div class="container">
    
    <!-- Warning Stok Menipis (View 2) -->
    <?php if (!empty($low_stock_items)): ?>
        <div class="card alert alert-danger border-danger" role="alert" style="background-color: rgba(224, 122, 95, 0.05); margin-bottom: 30px; padding: 20px;">
            <h3 style="color: var(--danger); display: flex; align-items: center; gap: 10px;">
                ⚠️ Peringatan Stok Menipis (View 2)
            </h3>
            <p style="font-size: 0.95rem; margin-top: 4px; color: var(--text-dark);">
                Berikut adalah menu dengan jumlah stok kritis kurang dari 5 porsi. Mohon segera lakukan restock!
            </p>
            <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 12px;">
                <?php foreach ($low_stock_items as $item): ?>
                    <span class="badge warning" style="background-color: var(--danger); color: white; padding: 6px 12px;">
                        <?php echo htmlspecialchars($item['nama_menu']); ?> (Sisa: <?php echo $item['stok']; ?>)
                    </span>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Statistik Panel -->
    <div class="dashboard-grid">
        <!-- Stat 1: Pendapatan -->
        <div class="stat-card">
            <div class="stat-icon">💰</div>
            <div class="stat-info">
                <h3>Total Pendapatan (Lunas)</h3>
                <p>Rp <?php echo number_format($grand_total, 0, ',', '.'); ?></p>
            </div>
        </div>
        
        <!-- Stat 2: Jumlah Stok Menipis -->
        <div class="stat-card">
            <div class="stat-icon <?php echo !empty($low_stock_items) ? 'danger' : ''; ?>">⚠️</div>
            <div class="stat-info">
                <h3>Item Perlu Restock</h3>
                <p><?php echo count($low_stock_items); ?></p>
            </div>
        </div>
    </div>

    <!-- Layout 2 Kolom -->
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 32px; align-items: start;">
        
        <!-- Kolom Kiri: Riwayat Pesanan Terbaru (Complex JOIN Query) -->
        <div class="card">
            <h3 class="card-title">10 Pesanan Terbaru (Query Kompleks Join 5 Tabel)</h3>
            <?php if (isset($orders_error)): ?>
                <p style="color: var(--danger);"><?php echo $orders_error; ?></p>
            <?php elseif (empty($orders)): ?>
                <p style="color: var(--text-light); text-align: center; padding: 20px;">Belum ada pesanan masuk.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Pelanggan</th>
                                <th>Rincian Belanja</th>
                                <th>Total</th>
                                <th>Bayar</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $o): ?>
                                <tr>
                                    <td style="font-weight: 700;">#<?php echo $o['id_pesanan']; ?></td>
                                    <td><?php echo htmlspecialchars($o['nama_pelanggan']); ?></td>
                                    <td style="font-size: 0.85rem; color: var(--text-light);"><?php echo htmlspecialchars($o['rincian_menu']); ?></td>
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
                                        <a href="orders.php?id_pesanan=<?php echo $o['id_pesanan']; ?>" class="btn-primary" style="font-size: 0.75rem; padding: 6px 10px; border-radius: 4px; box-shadow: none; text-decoration: none;">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <!-- Kolom Kanan: Rekap Pendapatan Harian (View 1) -->
        <div class="card">
            <h3 class="card-title">Pendapatan Harian (View 1)</h3>
            <?php if (empty($revenues)): ?>
                <p style="color: var(--text-light); text-align: center; padding: 20px;">Belum ada data pendapatan harian yang tercatat.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Transaksi</th>
                                <th>Pendapatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($revenues as $rev): ?>
                                <tr>
                                    <td><?php echo date('d/m/Y', strtotime($rev['tanggal'])); ?></td>
                                    <td style="text-align: center; font-weight: 600;"><?php echo $rev['total_transaksi']; ?>x</td>
                                    <td style="font-weight: 700; color: var(--primary);">Rp <?php echo number_format($rev['total_pendapatan'], 0, ',', '.'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

    </div>

</div>

</body>
</html>
