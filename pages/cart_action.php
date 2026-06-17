<?php
// pages/cart_action.php
// Pemrosesan Aksi Keranjang AJAX

header('Content-Type: application/json');
include '../includes/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$response = ['success' => false, 'message' => 'Aksi tidak dikenali.'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action === 'add' && isset($_POST['id_menu'])) {
        $id_menu = (int)$_POST['id_menu'];

        $stmt = $pdo->prepare("SELECT id_menu, nama_menu, harga, stok, status_menu FROM menu WHERE id_menu = ?");
        $stmt->execute([$id_menu]);
        $menu = $stmt->fetch();

        if ($menu) {
            $current_qty_in_cart = isset($_SESSION['cart'][$id_menu]) ? $_SESSION['cart'][$id_menu]['qty'] : 0;
            $new_qty = $current_qty_in_cart + 1;

            if ($menu['status_menu'] !== 'Tersedia') {
                $response['message'] = "Maaf, menu {$menu['nama_menu']} saat ini tidak tersedia.";
            } elseif ($new_qty > $menu['stok']) {
                $response['message'] = "Maaf, stok {$menu['nama_menu']} tidak cukup (Hanya tersisa {$menu['stok']}).";
            } else {
                $_SESSION['cart'][$id_menu] = [
                    'id_menu' => $menu['id_menu'],
                    'nama_menu' => $menu['nama_menu'],
                    'harga' => (float)$menu['harga'],
                    'qty' => $new_qty,
                    'subtotal' => $new_qty * (float)$menu['harga']
                ];
                
                $response['success'] = true;
                $response['message'] = "Item berhasil ditambahkan.";
            }
        } else {
            $response['message'] = "Menu tidak ditemukan.";
        }
    }

    elseif ($action === 'update_qty' && isset($_POST['id_menu'], $_POST['qty'])) {
        $id_menu = (int)$_POST['id_menu'];
        $qty = (int)$_POST['qty'];

        if ($qty < 1) {
            $response['message'] = "Kuantitas minimal adalah 1.";
        } else {
            $stmt = $pdo->prepare("SELECT nama_menu, harga, stok, status_menu FROM menu WHERE id_menu = ?");
            $stmt->execute([$id_menu]);
            $menu = $stmt->fetch();

            if ($menu) {
                if ($qty > $menu['stok']) {
                    $response['message'] = "Stok {$menu['nama_menu']} tidak cukup (Hanya tersisa {$menu['stok']}).";
                } else {
                    $_SESSION['cart'][$id_menu]['qty'] = $qty;
                    $_SESSION['cart'][$id_menu]['subtotal'] = $qty * (float)$menu['harga'];
                    
                    $response['success'] = true;
                    $response['message'] = "Jumlah diperbarui.";
                }
            } else {
                $response['message'] = "Menu tidak ditemukan.";
            }
        }
    }

    elseif ($action === 'remove' && isset($_POST['id_menu'])) {
        $id_menu = (int)$_POST['id_menu'];
        if (isset($_SESSION['cart'][$id_menu])) {
            unset($_SESSION['cart'][$id_menu]);
            $response['success'] = true;
            $response['message'] = "Item dihapus dari keranjang.";
        } else {
            $response['message'] = "Item tidak ditemukan dalam keranjang.";
        }
    }

    if ($response['success']) {
        $cart_count = 0;
        $total_harga = 0.0;
        foreach ($_SESSION['cart'] as $id => $item) {
            $cart_count += $item['qty'];
            $total_harga += $item['subtotal'];
        }
        
        $response['cart_count'] = $cart_count;
        $response['total_harga'] = $total_harga;
        $response['items'] = $_SESSION['cart'];
    }
}

echo json_encode($response);
?>
