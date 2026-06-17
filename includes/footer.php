<?php
// includes/footer.php
// Template footer dengan resolusi jalur dinamis
?>
<footer>
    <div class="footer-content">
        <div class="footer-brand">
            <h2>Sejenak Rasa</h2>
            <p>Menghadirkan kehangatan dan kelezatan cita rasa ayam bakar otentik untuk memanjakan lidah Anda di setiap saat senggang.</p>
        </div>
        
        <div class="footer-section">
            <h3>Tautan Cepat</h3>
            <ul>
                <li><a href="<?php echo $root_prefix; ?>index.php">Beranda</a></li>
                <li><a href="<?php echo $root_prefix; ?>pages/menu.php">Menu Kami</a></li>
                <li><a href="<?php echo $root_prefix; ?>pages/cart.php">Keranjang Belanja</a></li>
            </ul>
        </div>
        
        <div class="footer-section">
            <h3>Hubungi Kami</h3>
            <ul>
                <li>📍 5 Jl. AIP KS Tubun Slawi, Jawa Tengah</li>
                <li>📞 +62 895-4291-41476</li>
                <li>✉️ @sejenakrasa.id</li>
            </ul>
        </div>
    </div>
    
    <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> Sejenak Rasa.</p>
    </div>
</footer>

<!-- jQuery, Bootstrap 5 & Custom App JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo $root_prefix; ?>assets/js/app.js"></script>

</body>
</html>
