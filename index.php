<?php
// index.php
// Halaman Beranda Pelanggan Sejenak Rasa

include 'includes/header.php';
?>

<section class="hero">
    <div class="hero-content">
        <h3 class="hero-subtitle">Cita Rasa Otentik</h3>
        <h1 class="hero-title">Nikmati Kehangatan <span>Sejenak Rasa</span></h1>
        <p class="hero-description">
            Hidangan ayam bakar lezat berlumur bumbu rempah tradisional pilihan yang dipanggang sempurna. Tempat terbaik untuk rehat sejenak menikmati hidangan istimewa bersama kerabat.
        </p>
        <div class="hero-actions">
            <a href="pages/menu.php" class="btn-primary">Pesan Sekarang</a>
            <a href="#tentang-kami" class="btn-secondary">Pelajari Selengkapnya</a>
        </div>
    </div>
    
    <div class="hero-image-container">
        <div class="hero-blob"></div>
        <img src="assets/img/Logo_Sejenak_Rasa.png" alt="Ayam Bakar Sejenak Rasa" class="hero-image">
    </div>
</section>

<section id="tentang-kami" class="section-header">
    <h3 class="section-subtitle">Tentang Kami</h3>
    <h2 class="section-title">Kenapa Harus Sejenak Rasa?</h2>
    <div class="section-divider"></div>
</section>

<section class="features">
    <div class="feature-card">
        <div class="feature-icon">🍗</div>
        <h3 class="feature-title">Rempah Pilihan</h3>
        <p class="feature-desc">Bumbu racikan resep rahasia keluarga yang meresap sempurna hingga ke serat daging ayam terdalam.</p>
    </div>
    
    <div class="feature-card">
        <div class="feature-icon">🔥</div>
        <h3 class="feature-title">Panggang Sempurna</h3>
        <p class="feature-desc">Dipanggang menggunakan arang kelapa berkualitas tinggi secara higienis untuk menghasilkan aroma asap khas.</p>
    </div>
    
    <div class="feature-card">
        <div class="feature-icon">💰</div>
        <h3 class="feature-title">Harga Bersahabat</h3>
        <p class="feature-desc">Menyajikan makanan dengan porsi kenyang, rasa premium, namun tetap ramah di dompet mahasiswa.</p>
    </div>
</section>

<?php
include 'includes/footer.php';
?>
