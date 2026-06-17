<?php
// pages/menu.php
// Katalog Menu dengan Fitur Search & Pagination Sederhana (Bootstrap + Custom CSS)

include_once '../includes/config.php';
include '../includes/header.php';

// Pagination setup
$limit = 6;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Search setup
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

try {
    if ($search !== '') {
        // Count total with search
        $stmt_count = $pdo->prepare("SELECT COUNT(*) FROM menu WHERE nama_menu LIKE ?");
        $stmt_count->execute(["%$search%"]);
        $total_items = $stmt_count->fetchColumn();

        // Fetch items with search
        $stmt = $pdo->prepare("SELECT * FROM menu WHERE nama_menu LIKE :search ORDER BY status_menu DESC, nama_menu ASC LIMIT :limit OFFSET :offset");
        $stmt->bindValue(':search', "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        $menus = $stmt->fetchAll();
    } else {
        // Count total without search
        $total_items = $pdo->query("SELECT COUNT(*) FROM menu")->fetchColumn();

        // Fetch items without search
        $stmt = $pdo->prepare("SELECT * FROM menu ORDER BY status_menu DESC, nama_menu ASC LIMIT :limit OFFSET :offset");
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        $menus = $stmt->fetchAll();
    }
    
    $total_pages = ceil($total_items / $limit);
    if ($total_pages < 1) $total_pages = 1;
} catch (\PDOException $e) {
    $menus = [];
    $error_msg = $e->getMessage();
}
?>

<section class="section-header" style="margin-bottom: 20px;">
    <h3 class="section-subtitle">Pilihan Terbakarmu</h3>
    <h2 class="section-title">Katalog Menu Kuliner</h2>
    <div class="section-divider"></div>
</section>

<!-- Search Form Section (Bootstrap Style) -->
<div class="container mb-5">
    <form action="menu.php" method="GET" class="row justify-content-center">
        <div class="col-12 col-md-6">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Cari menu ayam bakar / minuman..." value="<?php echo htmlspecialchars($search); ?>">
                <button class="btn btn-primary" type="submit" style="padding: 10px 20px; box-shadow: none;">Cari</button>
                <?php if ($search !== ''): ?>
                    <a href="menu.php" class="btn btn-secondary d-flex align-items-center" style="padding: 10px 20px; box-shadow: none;">Reset</a>
                <?php endif; ?>
            </div>
        </div>
    </form>
</div>

<?php if (isset($error_msg)): ?>
    <div class="container text-center">
        <div class="card" style="border-color: var(--danger); background-color: rgba(224, 122, 95, 0.05); max-width: 600px; margin: 0 auto;">
            <h3 style="color: var(--danger); font-family: var(--font-serif); margin-bottom: 12px;">Gagal Memuat Menu</h3>
            <p>Pastikan Anda telah membuat database <code>sejenak_rasa</code> di Laragon dan mengeksekusi script database.sql.</p>
            <p style="font-size: 0.85rem; color: var(--text-light); margin-top: 10px;">Detail Error: <?php echo htmlspecialchars($error_msg); ?></p>
        </div>
    </div>
<?php elseif (empty($menus)): ?>
    <div class="container text-center">
        <div class="card" style="max-width: 600px; margin: 0 auto;">
            <h3 style="font-family: var(--font-serif); margin-bottom: 12px;">Menu Tidak Ditemukan</h3>
            <?php if ($search !== ''): ?>
                <p>Tidak ada hidangan yang cocok dengan kata kunci "<strong><?php echo htmlspecialchars($search); ?></strong>".</p>
                <a href="menu.php" class="btn btn-primary mt-3" style="box-shadow: none;">Lihat Semua Menu</a>
            <?php else: ?>
                <p>Database berhasil dihubungkan, namun tabel <code>menu</code> masih kosong.</p>
                <p>Silakan eksekusi script seeder <code>database.sql</code> untuk menambahkan menu contoh.</p>
            <?php endif; ?>
        </div>
    </div>
<?php else: ?>
    <!-- Grid Menu Hidangan -->
    <div class="menu-grid">
        <?php foreach ($menus as $menu): ?>
            <?php 
                $is_tersedia = ($menu['status_menu'] === 'Tersedia' && $menu['stok'] > 0);
                $image_path = "../assets/img/menu/" . htmlspecialchars($menu['foto']);
            
                if (!file_exists($image_path) || empty($menu['foto'])) {
                    $image_path = "../assets/img/Logo_Sejenak_Rasa.png";
                }
            ?>
            <div class="menu-card">
                <div class="menu-img-wrapper">
                    <img src="<?php echo $image_path; ?>" alt="<?php echo htmlspecialchars($menu['nama_menu']); ?>" class="menu-img">
                    <?php if (!$is_tersedia): ?>
                        <span class="menu-badge habis">Habis</span>
                    <?php else: ?>
                        <span class="menu-badge">Stok: <?php echo $menu['stok']; ?></span>
                    <?php endif; ?>
                </div>
                
                <div class="menu-info">
                    <h3 class="menu-name"><?php echo htmlspecialchars($menu['nama_menu']); ?></h3>
                    <p class="menu-description"><?php echo htmlspecialchars($menu['deskripsi'] ?: 'Hidangan ayam bakar lezat yang disajikan segar.'); ?></p>
                    
                    <div class="menu-footer">
                        <span class="menu-price">Rp <?php echo number_format($menu['harga'], 0, ',', '.'); ?></span>
                        <button class="btn-add-cart" 
                                data-id="<?php echo $menu['id_menu']; ?>" 
                                data-name="<?php echo htmlspecialchars($menu['nama_menu']); ?>"
                                <?php echo !$is_tersedia ? 'disabled' : ''; ?>
                                aria-label="Tambah <?php echo htmlspecialchars($menu['nama_menu']); ?> ke keranjang">
                            +
                        </button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Bootstrap Pagination Navigation -->
    <?php if ($total_pages > 1): ?>
        <div class="container d-flex justify-content-center mt-5">
            <nav aria-label="Navigasi Halaman">
                <ul class="pagination">
                    <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                        <a class="page-link" href="menu.php?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>" aria-label="Sebelumnya" style="color: var(--primary);">
                            <span aria-hidden="true">&laquo;</span>
                        </a>
                    </li>
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <li class="page-item <?php echo $page == $i ? 'active' : ''; ?>">
                            <a class="page-link" href="menu.php?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>" style="<?php echo $page == $i ? 'background-color: var(--primary); border-color: var(--primary); color: white;' : 'color: var(--primary);'; ?>">
                                <?php echo $i; ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                        <a class="page-link" href="menu.php?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>" aria-label="Berikutnya" style="color: var(--primary);">
                            <span aria-hidden="true">&raquo;</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    <?php endif; ?>
<?php endif; ?>

<?php
include '../includes/footer.php';
?>
