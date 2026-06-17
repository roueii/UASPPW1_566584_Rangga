<?php
// pages/payment.php
// Halaman Petunjuk & Konfirmasi Pembayaran Pelanggan

include '../includes/config.php';
include '../includes/header.php';

$id_pesanan = isset($_GET['id_pesanan']) ? (int)$_GET['id_pesanan'] : 0;

if ($id_pesanan <= 0) {
    echo "<div class='container'><div class='card' style='text-align:center;'><h3 style='color:var(--danger);'>ID Pesanan tidak valid.</h3></div></div>";
    include '../includes/footer.php';
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT 
            o.id_pesanan, o.tanggal_pesanan, o.total_harga, o.status_pesanan,
            p.nama_pelanggan, p.telepon, p.alamat,
            pay.metode_pembayaran, pay.status_pembayaran, pay.bukti_pembayaran
        FROM pesanan o
        INNER JOIN pelanggan p ON o.id_pelanggan = p.id_pelanggan
        INNER JOIN pembayaran pay ON o.id_pesanan = pay.id_pesanan
        WHERE o.id_pesanan = ?
    ");
    $stmt->execute([$id_pesanan]);
    $order = $stmt->fetch();
} catch (\PDOException $e) {
    $error_msg = $e->getMessage();
}

if (!$order) {
    echo "<div class='container'><div class='card' style='text-align:center;'><h3 style='color:var(--danger);'>Pesanan tidak ditemukan.</h3></div></div>";
    include '../includes/footer.php';
    exit;
}

$msg = '';
$msg_type = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_proof'])) {
    $metode_pembayaran = $_POST['metode_pembayaran'];
    
    if (isset($_FILES['bukti_pembayaran']) && $_FILES['bukti_pembayaran']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['bukti_pembayaran']['tmp_name'];
        $file_name = $_FILES['bukti_pembayaran']['name'];
        $file_size = $_FILES['bukti_pembayaran']['size'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        $allowed_exts = ['jpg', 'jpeg', 'png'];
        
        if (!in_array($file_ext, $allowed_exts)) {
            $msg = "Format file tidak didukung. Harap upload gambar berformat JPG, JPEG, atau PNG.";
            $msg_type = 'error';
        } elseif ($file_size > 2 * 1024 * 1024) { 
            $msg = "Ukuran file terlalu besar. Maksimal adalah 2MB.";
            $msg_type = 'error';
        } else {
            $new_file_name = "proof_" . $id_pesanan . "_" . time() . "." . $file_ext;
            $upload_dir = "../assets/img/payments/";
            
            if (move_uploaded_file($file_tmp, $upload_dir . $new_file_name)) {
                try {
                    $stmt_update = $pdo->prepare("
                        UPDATE pembayaran 
                        SET metode_pembayaran = ?, bukti_pembayaran = ? 
                        WHERE id_pesanan = ?
                    ");
                    $stmt_update->execute([$metode_pembayaran, $new_file_name, $id_pesanan]);
                    
                    $order['bukti_pembayaran'] = $new_file_name;
                    $order['metode_pembayaran'] = $metode_pembayaran;
                    
                    $msg = "Bukti pembayaran berhasil diunggah! Mohon tunggu verifikasi dari Admin.";
                    $msg_type = 'success';
                } catch (\PDOException $db_err) {
                    $msg = "Gagal memperbarui data pembayaran di database.";
                    $msg_type = 'error';
                }
            } else {
                $msg = "Gagal memindahkan file yang diunggah.";
                $msg_type = 'error';
            }
        }
    } else {
        $msg = "Terjadi kesalahan saat mengunggah file.";
        $msg_type = 'error';
    }
}
?>

<div class="container payment-layout">
    
    <?php if (!empty($msg)): ?>
        <div class="card" style="margin-bottom: 24px; border-color: <?php echo $msg_type === 'success' ? 'var(--success)' : 'var(--danger)'; ?>; background-color: <?php echo $msg_type === 'success' ? 'rgba(61,139,122,0.05)' : 'rgba(224,122,95,0.05)'; ?>;">
            <p style="font-weight: 600; color: <?php echo $msg_type === 'success' ? 'var(--success)' : 'var(--danger)'; ?>;">
                <?php echo $msg_type === 'success' ? '✓' : '✗'; ?> <?php echo $msg; ?>
            </p>
        </div>
    <?php endif; ?>

    <div class="card" style="text-align: center; margin-bottom: 24px;">
        <span style="font-size: 3rem; color: var(--success);">🎉</span>
        <h2 style="font-family: var(--font-serif); margin-top: 8px;">Pesanan Diterima!</h2>
        <p style="color: var(--text-light);">Terima kasih atas pesanan Anda di Sejenak Rasa.</p>
    </div>

    <div class="card" style="margin-bottom: 24px;">
        <h3 class="card-title">Detail Invoice #<?php echo $order['id_pesanan']; ?></h3>
        <table style="width: 100%; margin-top: 0;">
            <tr>
                <td style="font-weight: 600; border-bottom: none; width: 40%;">Pelanggan</td>
                <td style="border-bottom: none;"><?php echo htmlspecialchars($order['nama_pelanggan']); ?></td>
            </tr>
            <tr>
                <td style="font-weight: 600; border-bottom: none;">Tanggal Order</td>
                <td style="border-bottom: none;"><?php echo date('d M Y H:i', strtotime($order['tanggal_pesanan'])); ?></td>
            </tr>
            <tr>
                <td style="font-weight: 600; border-bottom: none;">Status Pesanan</td>
                <td style="border-bottom: none;">
                    <span class="badge <?php echo strtolower($order['status_pesanan']); ?>">
                        <?php echo $order['status_pesanan']; ?>
                    </span>
                </td>
            </tr>
            <tr>
                <td style="font-weight: 600; border-bottom: none;">Status Pembayaran</td>
                <td style="border-bottom: none;">
                    <span class="badge <?php echo $order['status_pembayaran'] === 'Lunas' ? 'selesai' : 'pending'; ?>">
                        <?php echo $order['status_pembayaran']; ?>
                    </span>
                </td>
            </tr>
            <tr style="border-top: 2px dashed var(--accent);">
                <td style="font-weight: 800; font-size: 1.1rem; color: var(--primary); padding-top: 16px;">Total Tagihan</td>
                <td style="font-weight: 800; font-size: 1.1rem; color: var(--primary); padding-top: 16px;">
                    Rp <?php echo number_format($order['total_harga'], 0, ',', '.'); ?>
                </td>
            </tr>
        </table>
    </div>

    <?php if ($order['status_pembayaran'] === 'Belum Bayar'): ?>
        <div class="card">
            <h3 class="card-title">Instruksi Pembayaran</h3>
            
            <div class="payment-method-select">
                <div class="method-option selected" data-method="Transfer">Transfer Bank</div>
                <div class="method-option" data-method="QRIS">QRIS Code</div>
                <div class="method-option" data-method="Cash">Bayar Tunai</div>
            </div>

            <form action="payment.php?id_pesanan=<?php echo $id_pesanan; ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="metode_pembayaran" id="metode_pembayaran" value="Transfer">
                
                <div id="box-transfer" class="payment-details-box active">
                    <p style="margin-bottom: 12px;">Silakan transfer tagihan Anda ke rekening bank resmi kami:</p>
                    <div style="background-color: white; padding: 16px; border-radius: var(--radius-sm); border: 1px solid var(--accent);">
                        <p style="font-weight: 700; color: var(--primary); font-size: 1.1rem;">BANK BCA</p>
                        <p style="font-size: 1.3rem; font-weight: 800; letter-spacing: 1px; margin: 4px 0;">349 090 8111</p>
                        <p style="font-size: 0.9rem; color: var(--text-light);">a.n. Sejenak Rasa UMKM</p>
                    </div>
                </div>

                <div id="box-qris" class="payment-details-box">
                    <p style="text-align: center; margin-bottom: 12px;">Scan kode QRIS di bawah ini menggunakan aplikasi e-wallet (GoPay, OVO, Dana, LinkAja) atau m-Banking Anda:</p>
                    <img src="../assets/img/mock_qris.png" alt="QRIS Code Sejenak Rasa" class="qr-code-img">
                </div>

                <div id="box-cash" class="payment-details-box">
                    <p>Silakan tunjukkan nomor invoice Anda <strong>#<?php echo $order['id_pesanan']; ?></strong> ke kasir Sejenak Rasa saat melakukan pembayaran tunai di kasir restoran kami.</p>
                </div>

                <div class="form-group" id="bukti_pembayaran_group" style="margin-top: 24px;">
                    <label style="font-weight: 700;">Unggah Bukti Pembayaran *</label>
                    <?php if (!empty($order['bukti_pembayaran'])): ?>
                        <div style="margin-bottom: 12px; display: flex; align-items: center; gap: 16px; background: var(--bg-warm); padding: 12px; border-radius: var(--radius-sm); border: 1px solid var(--accent);">
                            <img src="../assets/img/payments/<?php echo htmlspecialchars($order['bukti_pembayaran']); ?>" alt="Bukti Pembayaran" style="width: 80px; height: 80px; object-fit: cover; border-radius: 4px; border: 1px solid #CCC;">
                            <div>
                                <p style="font-weight: 600; color: var(--primary);">Bukti pembayaran telah diunggah.</p>
                                <p style="font-size: 0.8rem; color: var(--text-light);">Anda dapat mengunggah bukti baru untuk mengganti file sebelumnya.</p>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <div class="file-upload-wrapper">
                        <span style="font-size: 1.5rem; color: var(--primary);">📤</span>
                        <span>Klik untuk memilih berkas gambar bukti bayar</span>
                        <span style="font-size: 0.75rem; color: var(--text-light); margin-top: 4px;">(Format: JPG, JPEG, PNG | Maks 2MB)</span>
                        <input type="file" name="bukti_pembayaran" id="bukti_pembayaran" accept="image/*">
                    </div>
                </div>

                <button type="submit" name="upload_proof" class="btn-primary" style="width: 100%; justify-content: center; margin-top: 24px; padding: 14px; border: none;">
                    Kirim Bukti Pembayaran
                </button>
            </form>
        </div>
    <?php else: ?>
        <div class="card" style="text-align: center; border-color: var(--success); background-color: rgba(61,139,122,0.05);">
            <p style="font-size: 1.25rem; font-weight: 700; color: var(--success); margin-bottom: 8px;">✓ Pembayaran Terkonfirmasi!</p>
            <p>Terima kasih! Pembayaran Anda telah kami terima dan pesanan Anda sedang kami proses.</p>
            <a href="menu.php" class="btn-primary" style="margin-top: 20px; text-decoration: none;">Pesan Menu Lainnya</a>
        </div>
    <?php endif; ?>

</div>

<?php
include '../includes/footer.php';
?>
