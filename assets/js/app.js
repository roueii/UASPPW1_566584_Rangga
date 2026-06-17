/* assets/js/app.js */
$(document).ready(function() {
    
    // --- Mobile Menu Toggle ---
    $('.menu-toggle').on('click', function() {
        $('.nav-links').toggleClass('active');
        $(this).toggleClass('open');
    });

    // --- Toast Notification Helper ---
    function showToast(message, type = 'success') {
        // Create container if not exists
        if ($('.toast-container').length === 0) {
            $('body').append('<div class="toast-container"></div>');
        }

        const icon = type === 'success' ? '✓' : '✗';
        const toastHtml = `
            <div class="toast ${type}">
                <span class="toast-icon">${icon}</span>
                <span class="toast-text">${message}</span>
            </div>
        `;

        const $toast = $(toastHtml);
        $('.toast-container').append($toast);

        // Remove toast after 3 seconds
        setTimeout(function() {
            $toast.fadeOut(300, function() {
                $(this).remove();
            });
        }, 3000);
    }

    // --- AJAX: Add Menu to Cart ---
    $('.btn-add-cart').on('click', function(e) {
        e.preventDefault();
        const $btn = $(this);
        const menuId = $btn.data('id');
        const menuName = $btn.data('name');

        $btn.prop('disabled', true);

        $.ajax({
            url: 'cart_action.php',
            type: 'POST',
            dataType: 'json',
            data: {
                action: 'add',
                id_menu: menuId
            },
            success: function(response) {
                $btn.prop('disabled', false);
                
                if (response.success) {
                    showToast(`${menuName} berhasil ditambahkan!`, 'success');
                    // Update cart badge
                    updateCartBadge(response.cart_count);
                } else {
                    showToast(response.message || 'Gagal menambahkan item.', 'error');
                }
            },
            error: function() {
                $btn.prop('disabled', false);
                showToast('Terjadi kesalahan koneksi server.', 'error');
            }
        });
    });

    // --- Helper: Update Cart Badge Count ---
    function updateCartBadge(count) {
        let $badge = $('.cart-count');
        if (count > 0) {
            if ($badge.length === 0) {
                $('.cart-icon-btn').append(`<span class="cart-count">${count}</span>`);
            } else {
                $badge.text(count);
            }
        } else {
            $badge.remove();
        }
    }

    // --- Page: Cart Interaction ---
    // Increase / Decrease Quantity
    $('.cart-layout').on('click', '.qty-btn', function() {
        const $btn = $(this);
        const menuId = $btn.data('id');
        const change = $btn.data('change'); // 1 or -1
        const $qtyVal = $btn.siblings('.qty-val');
        const currentQty = parseInt($qtyVal.text());
        const newQty = currentQty + change;

        if (newQty < 1) return; // Use remove button instead

        $.ajax({
            url: 'cart_action.php',
            type: 'POST',
            dataType: 'json',
            data: {
                action: 'update_qty',
                id_menu: menuId,
                qty: newQty
            },
            success: function(response) {
                if (response.success) {
                    $qtyVal.text(newQty);
                    
                    // Update subtotals and totals
                    updateCartTotals(response);
                    showToast('Jumlah pesanan diperbarui!', 'success');
                } else {
                    showToast(response.message || 'Stok tidak mencukupi.', 'error');
                }
            },
            error: function() {
                showToast('Gagal mengubah kuantitas.', 'error');
            }
        });
    });

    // Remove Item
    $('.cart-layout').on('click', '.btn-remove', function() {
        const $btn = $(this);
        const menuId = $btn.data('id');
        const $itemRow = $btn.closest('.cart-item');

        $.ajax({
            url: 'cart_action.php',
            type: 'POST',
            dataType: 'json',
            data: {
                action: 'remove',
                id_menu: menuId
            },
            success: function(response) {
                if (response.success) {
                    $itemRow.fadeOut(300, function() {
                        $(this).remove();
                        if ($('.cart-item').length === 0) {
                            // Empty cart reload
                            location.reload();
                        } else {
                            updateCartTotals(response);
                        }
                    });
                    showToast('Menu dihapus dari keranjang!', 'success');
                } else {
                    showToast('Gagal menghapus item.', 'error');
                }
            },
            error: function() {
                showToast('Gagal menghapus item.', 'error');
            }
        });
    });

    // Helper: Update totals in UI
    function updateCartTotals(data) {
        // Update Cart Badge Count
        updateCartBadge(data.cart_count);

        // Update each item row price if applicable
        if (data.items) {
            $.each(data.items, function(id, item) {
                const $itemRow = $(`.cart-item[data-id="${id}"]`);
                const formattedSubtotal = 'Rp ' + parseFloat(item.subtotal).toLocaleString('id-ID');
                $itemRow.find('.cart-item-price').text(`${item.qty} x Rp ${parseFloat(item.harga).toLocaleString('id-ID')} (${formattedSubtotal})`);
            });
        }

        // Update overall Summary
        if (data.total_harga) {
            const formattedTotal = 'Rp ' + parseFloat(data.total_harga).toLocaleString('id-ID');
            $('.summary-val.subtotal').text(formattedTotal);
            $('.summary-val.total').text(formattedTotal);
        }
    }

    // --- Page: Payment Method Switcher ---
    $('.method-option').on('click', function() {
        const $opt = $(this);
        const method = $opt.data('method'); // 'Cash', 'Transfer', 'QRIS'

        // Highlight selected option
        $('.method-option').removeClass('selected');
        $opt.addClass('selected');

        // Update hidden field value
        $('#metode_pembayaran').val(method);

        // Toggle info boxes
        $('.payment-details-box').removeClass('active');
        $(`#box-${method.toLowerCase()}`).addClass('active');

        // Optional payment proof field requirements
        if (method === 'Cash') {
            $('#bukti_pembayaran_group').slideUp();
            $('#bukti_pembayaran').prop('required', false);
        } else {
            $('#bukti_pembayaran_group').slideDown();
            $('#bukti_pembayaran').prop('required', true);
        }
    });

    // Form input file change feedback
    $('#bukti_pembayaran').on('change', function() {
        const fileName = $(this).val().split('\\').pop();
        if (fileName) {
            $(this).siblings('span').text(fileName).css('color', '#34908B');
        } else {
            $(this).siblings('span').text('Unggah Bukti Transfer (PNG/JPG)');
        }
    });

    $('#foto_menu').on('change', function() {
        const fileName = $(this).val().split('\\').pop();
        if (fileName) {
            $(this).siblings('span').text(fileName).css('color', '#34908B');
        } else {
            $(this).siblings('span').text('Unggah Foto Menu (PNG/JPG)');
        }
    });

    // --- Native JS: Checkout Form Validation ---
    const checkoutForm = document.getElementById('checkoutForm');
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', function(event) {
            let isValid = true;
            
            const nameInput = document.getElementById('nama_pelanggan');
            const phoneInput = document.getElementById('telepon');
            
            const errName = document.getElementById('err-nama_pelanggan');
            const errPhone = document.getElementById('err-telepon');
            
            // Validasi Nama Lengkap
            if (nameInput.value.trim().length < 3) {
                errName.textContent = 'Nama lengkap minimal harus 3 karakter.';
                errName.style.display = 'block';
                nameInput.style.borderColor = 'var(--danger)';
                isValid = false;
            } else {
                errName.style.display = 'none';
                nameInput.style.borderColor = 'rgba(111, 190, 178, 0.4)';
            }
            
            // Validasi Nomor Telepon (Opsional, jika diisi harus angka dan minimal 10 digit)
            const phoneVal = phoneInput.value.trim();
            if (phoneVal !== '') {
                const phoneRegex = /^[0-9]+$/;
                if (!phoneRegex.test(phoneVal) || phoneVal.length < 10) {
                    errPhone.textContent = 'Nomor telepon harus berupa angka saja (minimal 10 digit).';
                    errPhone.style.display = 'block';
                    phoneInput.style.borderColor = 'var(--danger)';
                    isValid = false;
                } else {
                    errPhone.style.display = 'none';
                    phoneInput.style.borderColor = 'rgba(111, 190, 178, 0.4)';
                }
            } else {
                errPhone.style.display = 'none';
                phoneInput.style.borderColor = 'rgba(111, 190, 178, 0.4)';
            }
            
            if (!isValid) {
                event.preventDefault(); // Batalkan pengiriman form jika tidak valid
            }
        });
    }

});

