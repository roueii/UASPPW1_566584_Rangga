<?php
// pages/cart.php
// Halaman Keranjang Belanja Pelanggan

include '../includes/config.php';
include '../includes/header.php';

$cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$total_harga = 0;
foreach ($cart_items as $item) {
    $total_harga += $item['subtotal'];
}
?>

<section class="section-header" style="margin-bottom: 20px;">
    <h3 class="section-subtitle">Daftar Pilihan</h3>
    <h2 class="section-title">Keranjang Belanja</h2>
    <div class="section-divider"></div>
</section>

<div class="container">
    <?php if (empty($cart_items)): ?>
        <div class="card" style="text-align: center; padding: 60px 24px;">
            <div style="font-size: 3rem; margin-bottom: 20px;">🛒</div>
            <h3>Keranjang Anda Kosong</h3>
            <p style="color: var(--text-light); margin-bottom: 24px;">Anda belum menambahkan hidangan apa pun ke dalam keranjang belanja.</p>
            <a href="menu.php" class="btn-primary" style="text-decoration: none;">Lihat Katalog Menu</a>
        </div>
    <?php else: ?>
        <div class="cart-layout">
            <div class="card">
                <h3 class="card-title">Item Pesanan</h3>
                <div class="cart-items">
                    <?php foreach ($cart_items as $id_menu => $item): ?>
                        <?php
                            $stmt = $pdo->prepare("SELECT foto FROM menu WHERE id_menu = ?");
                            $stmt->execute([$id_menu]);
                            $menu = $stmt->fetch();
                            $image_path = "../assets/img/menu/" . htmlspecialchars($menu['foto'] ?? '');
                            if (!file_exists($image_path) || empty($menu['foto'])) {
                                $image_path = "../assets/img/Logo_Sejenak_Rasa.png";
                            }
                        ?>
                        <div class="cart-item" data-id="<?php echo $id_menu; ?>">
                            <img src="<?php echo $image_path; ?>" alt="<?php echo htmlspecialchars($item['nama_menu']); ?>" class="cart-item-img">
                            
                            <div>
                                <h4 class="cart-item-name"><?php echo htmlspecialchars($item['nama_menu']); ?></h4>
                                <span class="cart-item-price">
                                    <?php echo $item['qty']; ?> x Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?> 
                                    (Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?>)
                                </span>
                            </div>
                            
                            <div class="cart-item-controls">
                                <div class="quantity-controls">
                                    <button class="qty-btn" data-id="<?php echo $id_menu; ?>" data-change="-1">-</button>
                                    <span class="qty-val"><?php echo $item['qty']; ?></span>
                                    <button class="qty-btn" data-id="<?php echo $id_menu; ?>" data-change="1">+</button>
                                </div>
                            </div>
                            
                            <div>
                                <button class="btn-remove" data-id="<?php echo $id_menu; ?>" title="Hapus Item" aria-label="Hapus <?php echo htmlspecialchars($item['nama_menu']); ?>">&times;</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <form action="checkout.php" method="POST" class="checkout-form" id="checkoutForm">
                <div class="card">
                    <h3 class="card-title">Informasi Pelanggan</h3>
                    
                    <div class="form-group">
                        <label for="nama_pelanggan">Nama Lengkap *</label>
                        <input type="text" id="nama_pelanggan" name="nama_pelanggan" class="form-control" placeholder="Masukkan nama Anda" required>
                        <div class="invalid-feedback-custom" id="err-nama_pelanggan" style="color: var(--danger); font-size: 0.85rem; margin-top: 4px; display: none;"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Alamat Email (Opsional)</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="contoh@gmail.com">
                    </div>
                    
                    <div class="form-group">
                        <label for="telepon">Nomor Telepon / WhatsApp (Opsional)</label>
                        <input type="tel" id="telepon" name="telepon" class="form-control" placeholder="0812xxxxxxxx">
                        <div class="invalid-feedback-custom" id="err-telepon" style="color: var(--danger); font-size: 0.85rem; margin-top: 4px; display: none;"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="alamat">Nomor Meja / Alamat Pengiriman (Opsional)</label>
                        <textarea id="alamat" name="alamat" class="form-control" rows="3" placeholder="Masukkan nomor meja Anda (jika makan di tempat) atau alamat lengkap pengiriman"></textarea>
                    </div>
                    
                    <div class="checkout-summary" style="margin-top: 32px;">
                        <h3 class="card-title" style="font-size: 1.2rem; margin-bottom: 16px; border-bottom: 1px dashed var(--accent);">Ringkasan Biaya</h3>
                        
                        <div class="summary-row">
                            <span>Subtotal Belanja</span>
                            <span class="summary-val subtotal">Rp <?php echo number_format($total_harga, 0, ',', '.'); ?></span>
                        </div>
                        
                        <div class="summary-row total">
                            <span>Total Harga</span>
                            <span class="summary-val total">Rp <?php echo number_format($total_harga, 0, ',', '.'); ?></span>
                        </div>
                        
                        <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; margin-top: 24px; padding: 14px; border: none;">
                            Buat Pesanan Sekarang
                        </button>
                    </div>
                </div>
            </form>
        </div>
    <?php endif; ?>
</div>

<?php
include '../includes/footer.php';
?>
