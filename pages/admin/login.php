<?php
// pages/admin/login.php
// Halaman Login Admin Sejenak Rasa

include_once '../../includes/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect jika sudah login
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    
    if (empty($username) || empty($password)) {
        $error = "Username dan Password wajib diisi.";
    } else {
        try {
            // Cari user dengan username 'admin'
            $stmt = $pdo->prepare("SELECT * FROM pelanggan WHERE username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch();
            
            // Verifikasi password hash
            if ($user && password_verify($password, $user['password'])) {
                // Set session admin
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = $user['id_pelanggan'];
                $_SESSION['admin_name'] = $user['nama_pelanggan'];
                
                header("Location: index.php");
                exit;
            } else {
                $error = "Username atau Password salah.";
            }
        } catch (\PDOException $e) {
            $error = "Terjadi kesalahan database: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Sejenak Rasa</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background-color: var(--bg-warm);
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            animation: slideUp 0.5s ease-out;
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="card login-card">
        <div style="text-align: center; margin-bottom: 24px;">
            <img src="../../assets/img/Logo_Sejenak_Rasa.png" alt="Logo Sejenak Rasa" class="logo-img" style="height: 70px; margin-bottom: 12px;">
            <h2 style="font-family: var(--font-serif); color: var(--primary);">Login Admin</h2>
            <p style="color: var(--text-light); font-size: 0.9rem;">Kelola Menu & Pesanan Sejenak Rasa</p>
        </div>
        
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger" role="alert" style="padding: 12px; border-radius: var(--radius-sm); margin-bottom: 20px; font-size: 0.9rem; font-weight: 600; text-align: center;">
                ✗ <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <form action="login.php" method="POST" id="loginForm">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" class="form-control" placeholder="Masukkan username admin" required>
                <div class="invalid-feedback-custom" id="err-username" style="color: var(--danger); font-size: 0.85rem; margin-top: 4px; display: none;"></div>
            </div>
            
            <div class="form-group" style="margin-bottom: 30px;">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required>
                <div class="invalid-feedback-custom" id="err-password" style="color: var(--danger); font-size: 0.85rem; margin-top: 4px; display: none;"></div>
            </div>
            
            <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; padding: 12px; border: none;">
                Masuk ke Dashboard
            </button>
        </form>
        
        <div style="text-align: center; margin-top: 24px;">
            <a href="../../index.php" style="font-size: 0.9rem; color: var(--primary); font-weight: 600; text-decoration: none;">← Kembali ke Beranda</a>
        </div>
    </div>
</div>

<!-- Native JS Validation Script -->
<script src="../../assets/js/admin_validation.js"></script>

</body>
</html>
