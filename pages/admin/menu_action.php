<?php
// pages/admin/menu_action.php
// Pemrosesan Aksi CRUD Menu (Insert, Update, Delete) & Upload Foto

include '../../includes/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek autentikasi admin
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

$action = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
} elseif (isset($_GET['action'])) {
    $action = $_GET['action'];
}

if (empty($action)) {
    header("Location: menu.php");
    exit;
}

try {
    // 1. TAMBAH MENU BARU (CREATE)
    if ($action === 'add') {
        $nama_menu = trim($_POST['nama_menu']);
        $deskripsi = trim($_POST['deskripsi']);
        $harga = (float)$_POST['harga'];
        $stok = (int)$_POST['stok'];
        $status_menu = $_POST['status_menu'];
        $foto_name = null;

        // Proses upload foto jika ada
        if (isset($_FILES['foto_menu']) && $_FILES['foto_menu']['error'] === UPLOAD_ERR_OK) {
            $file_tmp = $_FILES['foto_menu']['tmp_name'];
            $file_orig_name = $_FILES['foto_menu']['name'];
            $file_ext = strtolower(pathinfo($file_orig_name, PATHINFO_EXTENSION));
            
            $allowed_exts = ['jpg', 'jpeg', 'png'];
            if (in_array($file_ext, $allowed_exts)) {
                $new_file_name = "menu_" . time() . "." . $file_ext;
                $upload_dir = "../../assets/img/menu/";
                if (move_uploaded_file($file_tmp, $upload_dir . $new_file_name)) {
                    $foto_name = $new_file_name;
                }
            }
        }

        // Insert ke DB
        $stmt = $pdo->prepare("INSERT INTO menu (nama_menu, deskripsi, harga, stok, status_menu, foto) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nama_menu, $deskripsi, $harga, $stok, $status_menu, $foto_name]);

        $_SESSION['menu_msg'] = "Menu '{$nama_menu}' berhasil ditambahkan!";
        $_SESSION['menu_msg_type'] = "success";
    }

    // 2. EDIT MENU (UPDATE)
    elseif ($action === 'edit' && isset($_POST['id_menu'])) {
        $id_menu = (int)$_POST['id_menu'];
        $nama_menu = trim($_POST['nama_menu']);
        $deskripsi = trim($_POST['deskripsi']);
        $harga = (float)$_POST['harga'];
        $stok = (int)$_POST['stok'];
        $status_menu = $_POST['status_menu'];

        // Ambil data menu lama untuk melihat foto lama
        $stmt_old = $pdo->prepare("SELECT foto FROM menu WHERE id_menu = ?");
        $stmt_old->execute([$id_menu]);
        $old_menu = $stmt_old->fetch();
        $foto_name = $old_menu['foto'];

        // Proses upload foto baru jika diunggah
        if (isset($_FILES['foto_menu']) && $_FILES['foto_menu']['error'] === UPLOAD_ERR_OK) {
            $file_tmp = $_FILES['foto_menu']['tmp_name'];
            $file_orig_name = $_FILES['foto_menu']['name'];
            $file_ext = strtolower(pathinfo($file_orig_name, PATHINFO_EXTENSION));
            
            $allowed_exts = ['jpg', 'jpeg', 'png'];
            if (in_array($file_ext, $allowed_exts)) {
                $new_file_name = "menu_" . time() . "." . $file_ext;
                $upload_dir = "../../assets/img/menu/";
                if (move_uploaded_file($file_tmp, $upload_dir . $new_file_name)) {
                    // Hapus file foto lama jika ada
                    if (!empty($foto_name) && file_exists($upload_dir . $foto_name)) {
                        @unlink($upload_dir . $foto_name);
                    }
                    $foto_name = $new_file_name;
                }
            }
        }

        // Update ke DB
        $stmt = $pdo->prepare("UPDATE menu SET nama_menu = ?, deskripsi = ?, harga = ?, stok = ?, status_menu = ?, foto = ? WHERE id_menu = ?");
        $stmt->execute([$nama_menu, $deskripsi, $harga, $stok, $status_menu, $foto_name, $id_menu]);

        $_SESSION['menu_msg'] = "Perubahan menu '{$nama_menu}' berhasil disimpan!";
        $_SESSION['menu_msg_type'] = "success";
    }

    // 3. HAPUS MENU (DELETE)
    elseif ($action === 'delete' && isset($_GET['id_menu'])) {
        $id_menu = (int)$_GET['id_menu'];

        // Ambil info foto untuk dihapus dari folder
        $stmt_old = $pdo->prepare("SELECT nama_menu, foto FROM menu WHERE id_menu = ?");
        $stmt_old->execute([$id_menu]);
        $menu = $stmt_old->fetch();

        if ($menu) {
            if (!empty($menu['foto']) && file_exists("../../assets/img/menu/" . $menu['foto'])) {
                @unlink("../../assets/img/menu/" . $menu['foto']);
            }

            // Hapus dari DB
            $stmt = $pdo->prepare("DELETE FROM menu WHERE id_menu = ?");
            $stmt->execute([$id_menu]);

            $_SESSION['menu_msg'] = "Menu '{$menu['nama_menu']}' berhasil dihapus!";
            $_SESSION['menu_msg_type'] = "success";
        }
    }

} catch (\PDOException $e) {
    $_SESSION['menu_msg'] = "Kesalahan basis data: " . $e->getMessage();
    $_SESSION['menu_msg_type'] = "error";
}

header("Location: menu.php");
exit;
?>
