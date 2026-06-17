/**
 * assets/js/admin_validation.js
 * Validasi Form Sisi Klien menggunakan Native JavaScript
 * Memenuhi kriteria JS: addEventListener, confirm(), Manipulasi DOM pesan error inline
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // --- 1. Validasi Form Login Admin ---
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function(event) {
            let isValid = true;
            
            const usernameInput = document.getElementById('username');
            const passwordInput = document.getElementById('password');
            
            const errUsername = document.getElementById('err-username');
            const errPassword = document.getElementById('err-password');
            
            // Validasi Username
            if (usernameInput.value.trim().length < 4) {
                errUsername.textContent = 'Username minimal harus 4 karakter.';
                errUsername.style.display = 'block';
                usernameInput.style.borderColor = 'var(--danger)';
                isValid = false;
            } else {
                errUsername.style.display = 'none';
                usernameInput.style.borderColor = 'rgba(111, 190, 178, 0.4)';
            }
            
            // Validasi Password
            if (passwordInput.value.trim().length < 4) {
                errPassword.textContent = 'Password minimal harus 4 karakter.';
                errPassword.style.display = 'block';
                passwordInput.style.borderColor = 'var(--danger)';
                isValid = false;
            } else {
                errPassword.style.display = 'none';
                passwordInput.style.borderColor = 'rgba(111, 190, 178, 0.4)';
            }
            
            if (!isValid) {
                event.preventDefault(); // Batalkan submit
            }
        });
    }

    // --- 2. Validasi Form Tambah / Edit Menu ---
    const menuForm = document.getElementById('menuForm');
    if (menuForm) {
        menuForm.addEventListener('submit', function(event) {
            let isValid = true;
            
            const namaMenuInput = document.getElementById('nama_menu');
            const hargaInput = document.getElementById('harga');
            const stokInput = document.getElementById('stok');
            
            const errNamaMenu = document.getElementById('err-nama_menu');
            const errHarga = document.getElementById('err-harga');
            const errStok = document.getElementById('err-stok');
            
            // Validasi Nama Menu
            if (namaMenuInput.value.trim() === '') {
                errNamaMenu.textContent = 'Nama menu wajib diisi.';
                errNamaMenu.style.display = 'block';
                namaMenuInput.style.borderColor = 'var(--danger)';
                isValid = false;
            } else {
                errNamaMenu.style.display = 'none';
                namaMenuInput.style.borderColor = 'rgba(111, 190, 178, 0.4)';
            }
            
            // Validasi Harga
            const hargaVal = parseFloat(hargaInput.value);
            if (isNaN(hargaVal) || hargaVal <= 0) {
                errHarga.textContent = 'Harga hidangan harus lebih besar dari 0.';
                errHarga.style.display = 'block';
                hargaInput.style.borderColor = 'var(--danger)';
                isValid = false;
            } else {
                errHarga.style.display = 'none';
                hargaInput.style.borderColor = 'rgba(111, 190, 178, 0.4)';
            }

            // Validasi Stok
            const stokVal = parseInt(stokInput.value);
            if (isNaN(stokVal) || stokVal < 0) {
                errStok.textContent = 'Stok hidangan minimal adalah 0 porsi.';
                errStok.style.display = 'block';
                stokInput.style.borderColor = 'var(--danger)';
                isValid = false;
            } else {
                errStok.style.display = 'none';
                stokInput.style.borderColor = 'rgba(111, 190, 178, 0.4)';
            }
            
            if (!isValid) {
                event.preventDefault(); // Batalkan submit jika validasi gagal
                return;
            }

            // Jika valid, munculkan JS confirm() sebelum submit
            const actionInput = menuForm.querySelector('input[name="action"]');
            const actionText = (actionInput && actionInput.value === 'edit') ? 'menyimpan perubahan' : 'menambahkan menu baru';
            
            const konfirmasi = confirm(`Apakah Anda yakin ingin ${actionText} ini?`);
            if (!konfirmasi) {
                event.preventDefault(); // Batalkan submit jika user membatalkan
            }
        });
    }
});
