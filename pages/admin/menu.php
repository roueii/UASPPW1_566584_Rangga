<?php
// pages/admin/menu.php
// Kelola Menu Restoran (CRUD UI, Foto Menu, Search, & Pagination Sederhana)

include_once '../../includes/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

$action = isset($_GET['action']) ? $_GET['action'] : 'list'; // 'list', 'add', 'edit'
$id_menu = isset($_GET['id_menu']) ? (int)$_GET['id_menu'] : 0;
$msg = isset($_SESSION['menu_msg']) ? $_SESSION['menu_msg'] : '';
$msg_type = isset($_SESSION['menu_msg_type']) ? $_SESSION['menu_msg_type'] : 'success';

// Hapus pesan setelah ditampilkan
unset($_SESSION['menu_msg']);
unset($_SESSION['menu_msg_type']);

// Fetch data untuk edit
$menu_data = null;
if ($action === 'edit' && $id_menu > 0) {
    $stmt = $pdo->prepare("SELECT * FROM menu WHERE id_menu = ?");
    $stmt->execute([$id_menu]);
    $menu_data = $stmt->fetch();
    if (!$menu_data) {
        $_SESSION['menu_msg'] = "Menu tidak ditemukan.";
        $_SESSION['menu_msg_type'] = "error";
        header("Location: menu.php");
        exit;
    }
}

// Pagination setup
$limit = 10;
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
        $stmt = $pdo->prepare("SELECT * FROM menu WHERE nama_menu LIKE :search ORDER BY nama_menu ASC LIMIT :limit OFFSET :offset");
        $stmt->bindValue(':search', "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        $menus = $stmt->fetchAll();
    } else {
        // Count total without search
        $total_items = $pdo->query("SELECT COUNT(*) FROM menu")->fetchColumn();

        // Fetch items without search
        $stmt = $pdo->prepare("SELECT * FROM menu ORDER BY nama_menu ASC LIMIT :limit OFFSET :offset");
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        $menus = $stmt->fetchAll();
    }
    
    $total_pages = ceil($total_items / $limit);
    if ($total_pages < 1) $total_pages = 1;
} catch (\PDOException $e) {
    $menus = [];
    $msg = "Terjadi kesalahan database: " . $e->getMessage();
    $msg_type = "error";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Menu - Sejenak Rasa</title>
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
    <a href="orders.php">🛒 Kelola Pesanan</a>
    <a href="menu.php" class="active">🍗 Kelola Menu</a>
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

    <?php if ($action === 'add' || $action === 'edit'): ?>
        <!-- FORM ADD / EDIT MENU -->
        <div style="margin-bottom: 20px;">
            <a href="menu.php" style="font-weight: 600; color: var(--primary); text-decoration: none;">&larr; Kembali ke Daftar Menu</a>
        </div>
        
        <div class="card" style="max-width: 600px; margin: 0 auto;">
            <h3 class="card-title"><?php echo $action === 'add' ? 'Tambah Menu Baru' : 'Edit Menu #' . $id_menu; ?></h3>
            
            <form action="menu_action.php" method="POST" enctype="multipart/form-data" id="menuForm">
                <input type="hidden" name="action" value="<?php echo $action; ?>">
                <?php if ($action === 'edit'): ?>
                    <input type="hidden" name="id_menu" value="<?php echo $id_menu; ?>">
                <?php endif; ?>
                
                <div class="form-group">
                    <label for="nama_menu">Nama Menu *</label>
                    <input type="text" id="nama_menu" name="nama_menu" class="form-control" placeholder="Contoh: Ayam Bakar Sejenak Madu" value="<?php echo $menu_data ? htmlspecialchars($menu_data['nama_menu']) : ''; ?>" required>
                    <div class="invalid-feedback-custom" id="err-nama_menu" style="color: var(--danger); font-size: 0.85rem; margin-top: 4px; display: none;"></div>
                </div>
                
                <div class="form-group">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3" placeholder="Masukkan deskripsi singkat tentang menu"><?php echo $menu_data ? htmlspecialchars($menu_data['deskripsi']) : ''; ?></textarea>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="form-group">
                        <label for="harga">Harga Rupiah *</label>
                        <input type="number" id="harga" name="harga" class="form-control" placeholder="Contoh: 22000" value="<?php echo $menu_data ? (int)$menu_data['harga'] : ''; ?>" required min="0">
                        <div class="invalid-feedback-custom" id="err-harga" style="color: var(--danger); font-size: 0.85rem; margin-top: 4px; display: none;"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="stok">Stok Porsi *</label>
                        <input type="number" id="stok" name="stok" class="form-control" placeholder="Contoh: 15" value="<?php echo $menu_data ? (int)$menu_data['stok'] : '0'; ?>" required min="0">
                        <div class="invalid-feedback-custom" id="err-stok" style="color: var(--danger); font-size: 0.85rem; margin-top: 4px; display: none;"></div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="status_menu">Status Menu *</label>
                    <select id="status_menu" name="status_menu" class="form-control">
                        <option value="Tersedia" <?php echo ($menu_data && $menu_data['status_menu'] === 'Tersedia') ? 'selected' : ''; ?>>Tersedia</option>
                        <option value="Habis" <?php echo ($menu_data && $menu_data['status_menu'] === 'Habis') ? 'selected' : ''; ?>>Habis</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Foto Hidangan</label>
                    <?php if ($menu_data && !empty($menu_data['foto'])): ?>
                        <div style="margin-bottom: 12px;">
                            <img src="../../assets/img/menu/<?php echo htmlspecialchars($menu_data['foto']); ?>" alt="Foto Menu" style="width: 120px; height: 100px; object-fit: cover; border-radius: var(--radius-sm); border: 1px solid var(--accent);">
                            <p style="font-size: 0.85rem; color: var(--text-light);">Gambar saat ini. Unggah baru untuk mengganti.</p>
                        </div>
                    <?php endif; ?>
                    
                    <div class="file-upload-wrapper">
                        <span style="font-size: 1.5rem; color: var(--primary);">📷</span>
                        <span>Klik untuk mengunggah gambar menu</span>
                        <span style="font-size: 0.75rem; color: var(--text-light); margin-top: 4px;">(Format: JPG, JPEG, PNG | Maks 2MB)</span>
                        <input type="file" name="foto_menu" id="foto_menu" accept="image/*">
                    </div>
                </div>
                
                <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; margin-top: 24px; padding: 12px; border: none;">
                    <?php echo $action === 'add' ? 'Tambahkan Menu' : 'Simpan Perubahan'; ?>
                </button>
            </form>
        </div>

    <?php else: ?>
        <!-- ALL MENUS TABLE LIST -->
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; border-bottom: 2px solid var(--accent); padding-bottom: 12px;">
                <h3 class="card-title" style="margin-bottom: 0; border-bottom: none; padding-bottom: 0;">Daftar Menu Hidangan</h3>
                <a href="menu.php?action=add" class="btn-primary" style="padding: 8px 16px; font-size: 0.9rem; text-decoration: none;">+ Tambah Menu Baru</a>
            </div>
            
            <!-- Search Form for Admin -->
            <form action="menu.php" method="GET" class="row mb-4">
                <div class="col-12 col-md-4">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama menu..." value="<?php echo htmlspecialchars($search); ?>">
                        <button class="btn btn-sm btn-primary" type="submit" style="box-shadow: none;">Cari</button>
                        <?php if ($search !== ''): ?>
                            <a href="menu.php" class="btn btn-sm btn-secondary d-flex align-items-center" style="box-shadow: none; text-decoration: none;">Reset</a>
                        <?php endif; ?>
                    </div>
                </div>
            </form>
            
            <?php if (empty($menus)): ?>
                <p style="color: var(--text-light); text-align: center; padding: 40px 0;">Menu tidak ditemukan.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Foto</th>
                                <th>Nama Menu</th>
                                <th>Deskripsi</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($menus as $m): ?>
                                <?php
                                    $image_path = "../../assets/img/menu/" . htmlspecialchars($m['foto']);
                                    if (!file_exists($image_path) || empty($m['foto'])) {
                                        $image_path = "../../assets/img/Logo_Sejenak_Rasa.png";
                                    }
                                ?>
                                <tr>
                                    <td>
                                        <img src="<?php echo $image_path; ?>" alt="<?php echo htmlspecialchars($m['nama_menu']); ?>" style="width: 60px; height: 50px; object-fit: cover; border-radius: 4px; border: 1px solid var(--accent);">
                                    </td>
                                    <td style="font-weight: 700;"><?php echo htmlspecialchars($m['nama_menu']); ?></td>
                                    <td style="font-size: 0.85rem; color: var(--text-light); max-width: 250px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        <?php echo htmlspecialchars($m['deskripsi']); ?>
                                    </td>
                                    <td style="font-weight: 600; color: var(--primary);">Rp <?php echo number_format($m['harga'], 0, ',', '.'); ?></td>
                                    <td style="font-weight: 600;"><?php echo $m['stok']; ?> porsi</td>
                                    <td>
                                        <span class="badge <?php echo $m['status_menu'] === 'Tersedia' ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-warning-subtle text-warning border border-warning-subtle'; ?>" style="font-size: 0.8rem; padding: 4px 10px;">
                                            <?php echo htmlspecialchars($m['status_menu']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div style="display: flex; gap: 8px;">
                                            <a href="menu.php?action=edit&id_menu=<?php echo $m['id_menu']; ?>" class="btn-secondary text-decoration-none" style="font-size: 0.75rem; padding: 6px 10px;">
                                                Edit
                                            </a>
                                            <a href="menu_action.php?action=delete&id_menu=<?php echo $m['id_menu']; ?>" 
                                               class="btn btn-danger text-white text-decoration-none" 
                                               style="font-size: 0.75rem; padding: 6px 10px; box-shadow: none;"
                                               onclick="return confirm('Apakah Anda yakin ingin menghapus menu <?php echo htmlspecialchars($m['nama_menu'], ENT_QUOTES); ?>?');">
                                                Hapus
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Bootstrap Pagination Admin -->
                <?php if ($total_pages > 1): ?>
                    <div class="d-flex justify-content-center mt-4">
                        <nav aria-label="Navigasi Halaman Admin">
                            <ul class="pagination pagination-sm">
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
        </div>
    <?php endif; ?>

</div>

<!-- Native JS Validation & UI Script -->
<script src="../../assets/js/admin_validation.js"></script>

</body>
</html>
