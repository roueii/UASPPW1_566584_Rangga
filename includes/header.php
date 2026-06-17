<?php
// includes/header.php
// Header template dengan penyesuaian jalur aset dan navigasi dinamis

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$cart_count = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['qty'];
    }
}

$current_page = basename($_SERVER['PHP_SELF']);

// Deteksi kedalaman folder dinamis untuk path relatif yang valid
$root_prefix = '';
if (strpos($_SERVER['PHP_SELF'], '/pages/admin/') !== false) {
    $root_prefix = '../../';
} elseif (strpos($_SERVER['PHP_SELF'], '/pages/') !== false) {
    $root_prefix = '../';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sejenak Rasa - Nasi Ayam Bakar Nikmat</title>
    
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo $root_prefix; ?>assets/css/style.css">
</head>
<body>

<header>
    <div class="navbar navbar-expand-md container-fluid px-4">
        <a href="<?php echo $root_prefix; ?>index.php" class="logo-container navbar-brand">
            <img src="<?php echo $root_prefix; ?>assets/img/Logo_Sejenak_Rasa.png" alt="Logo Sejenak Rasa" class="logo-img">
            <span class="logo-text">Sejenak Rasa</span>
        </a>
        
        <ul class="nav-links navbar-nav collapse navbar-collapse" id="navbarNav">
            <li class="nav-item"><a href="<?php echo $root_prefix; ?>index.php" class="nav-link <?php echo $current_page == 'index.php' ? 'active' : ''; ?>">Beranda</a></li>
            <li class="nav-item"><a href="<?php echo $root_prefix; ?>pages/menu.php" class="nav-link <?php echo $current_page == 'menu.php' ? 'active' : ''; ?>">Menu Kami</a></li>
            <li class="nav-item"><a href="<?php echo $root_prefix; ?>pages/cart.php" class="nav-link <?php echo $current_page == 'cart.php' ? 'active' : ''; ?>">Keranjang</a></li>
            <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
                <li class="nav-item"><a href="<?php echo $root_prefix; ?>pages/admin/index.php" class="btn btn-secondary nav-link text-primary" style="padding: 6px 12px; font-size: 0.85rem;">Dashboard Admin</a></li>
            <?php else: ?>
                <li class="nav-item"><a href="<?php echo $root_prefix; ?>pages/admin/login.php" class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'admin/') !== false ? 'active' : ''; ?>">Admin</a></li>
            <?php endif; ?>
        </ul>

        <div class="nav-actions">
            <a href="<?php echo $root_prefix; ?>pages/cart.php" class="cart-icon-btn btn position-relative" title="Keranjang Belanja">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="21" r="1"></circle>
                    <circle cx="20" cy="21" r="1"></circle>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                </svg>
                <?php if ($cart_count > 0): ?>
                    <span class="cart-count badge bg-danger position-absolute"><?php echo $cart_count; ?></span>
                <?php endif; ?>
            </a>
            
            <button class="menu-toggle navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </div>
</header>
