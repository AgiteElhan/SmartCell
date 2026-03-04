/* operator-custom.js - Letakkan di assets/js/ */

$(document).ready(function() {
    
    // Initialize Tooltips
    $('[data-toggle="tooltip"]').tooltip();
    
    // Table Row Hover Effect
    $('#dataTable tbody tr').hover(
        function() {
            $(this).addClass('table-active');
        },
        function() {
            $(this).removeClass('table-active');
        }
    );

    
    // Search Input Animation
    $('input[wire\\:model\\.live="search"]').on('focus', function() {
        $(this).parent().addClass('shadow-sm');
    }).on('blur', function() {
        $(this).parent().removeClass('shadow-sm');
    });
    
    // Dropdown Animation
    $('.dropdown').on('show.bs.dropdown', function() {
        $(this).find('.dropdown-menu').addClass('animated--fade-in');
    });
    
    // Button Click Effect
    $('.btn').on('click', function() {
        $(this).addClass('active');
        setTimeout(() => {
            $(this).removeClass('active');
        }, 200);
    });
    
    // Print Button Functionality
    $('.dropdown-item').on('click', function(e) {
        e.preventDefault();
        var type = $(this).text().trim();
        
        // Show loading toast (jika menggunakan toastr)
        if (typeof toastr !== 'undefined') {
            toastr.info('Sedang memproses export ' + type + '...', 'Harap Tunggu');
        }
        
        // Tambahkan logika export di sini
        console.log('Export type: ' + type);
    });
    
    // Pagination Select Animation
    $('select[wire\\:model\\.live="paginate"]').on('change', function() {
        $(this).addClass('border-primary');
        setTimeout(() => {
            $(this).removeClass('border-primary');
        }, 500);
    });
    
    // Smooth Scroll to Top
    if ($('.btn-primary').length) {
        $('.btn-primary').on('click', function() {
            $('html, body').animate({
                scrollTop: 0
            }, 'smooth');
        });
    }
    
    // Table Responsive Helper
    function adjustTableResponsive() {
        if ($(window).width() < 768) {
            $('.table').addClass('table-sm');
        } else {
            $('.table').removeClass('table-sm');
        }
    }
    
    adjustTableResponsive();
    $(window).resize(adjustTableResponsive);
    
    // Loading Animation when clicking export
    $('.dropdown-item').on('click', function() {
        var $table = $('#dataTable');
        $table.addClass('table-loading');
        
        setTimeout(function() {
            $table.removeClass('table-loading');
        }, 2000);
    });
    
});

// Function untuk export ke Excel (contoh)
function exportToExcel() {
    // Implementasi export Excel
    console.log('Exporting to Excel...');
}

// Function untuk export ke PDF (contoh)
function exportToPDF() {
    // Implementasi export PDF
    console.log('Exporting to PDF...');
}

/* operator-custom.js - Letakkan di assets/js/ */

$(document).ready(function() {
    
    // Initialize Tooltips
    $('[data-toggle="tooltip"]').tooltip();
    
    // Table Row Hover Effect
    $('#dataTable tbody tr').hover(
        function() {
            $(this).addClass('table-active');
        },
        function() {
            $(this).removeClass('table-active');
        }
    );
    
    // Confirm Delete with SweetAlert (jika sudah terinstall)
    $('.btn-delete').on('click', function(e) {
        e.preventDefault();
        var url = $(this).attr('href');
        
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: "Yakin ingin menghapus data ini?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            });
        } else {
            // Fallback ke confirm biasa
            if (confirm('Yakin ingin menghapus data ini?')) {
                window.location.href = url;
            }
        }
    });
    
    // Search Input Animation
    $('input[wire\\:model\\.live="search"]').on('focus', function() {
        $(this).parent().addClass('shadow-sm');
    }).on('blur', function() {
        $(this).parent().removeClass('shadow-sm');
    });
    
    // Dropdown Animation
    $('.dropdown').on('show.bs.dropdown', function() {
        $(this).find('.dropdown-menu').addClass('animated--fade-in');
    });
    
    // Button Click Effect
    $('.btn').on('click', function() {
        $(this).addClass('active');
        setTimeout(() => {
            $(this).removeClass('active');
        }, 200);
    });
    
    // Print Button Functionality
    $('.dropdown-item').on('click', function(e) {
        e.preventDefault();
        var type = $(this).text().trim();
        
        // Show loading toast (jika menggunakan toastr)
        if (typeof toastr !== 'undefined') {
            toastr.info('Sedang memproses export ' + type + '...', 'Harap Tunggu');
        }
        
        // Tambahkan logika export di sini
        console.log('Export type: ' + type);
    });
    
    // Pagination Select Animation
    $('select[wire\\:model\\.live="paginate"]').on('change', function() {
        $(this).addClass('border-primary');
        setTimeout(() => {
            $(this).removeClass('border-primary');
        }, 500);
    });
    
    // Smooth Scroll to Top
    if ($('.btn-primary').length) {
        $('.btn-primary').on('click', function() {
            $('html, body').animate({
                scrollTop: 0
            }, 'smooth');
        });
    }
    
    // Table Responsive Helper
    function adjustTableResponsive() {
        if ($(window).width() < 768) {
            $('.table').addClass('table-sm');
        } else {
            $('.table').removeClass('table-sm');
        }
    }
    
    adjustTableResponsive();
    $(window).resize(adjustTableResponsive);
    
    // Loading Animation when clicking export
    $('.dropdown-item').on('click', function() {
        var $table = $('#dataTable');
        $table.addClass('table-loading');
        
        setTimeout(function() {
            $table.removeClass('table-loading');
        }, 2000);
    });
    
});

// Function untuk export ke Excel (contoh)
function exportToExcel() {
    // Implementasi export Excel
    console.log('Exporting to Excel...');
}

// Function untuk export ke PDF (contoh)
function exportToPDF() {
    // Implementasi export PDF
    console.log('Exporting to PDF...');
}

// ==========================================
// FORM OPERATOR FUNCTIONS
// ==========================================

$(document).ready(function() {
    
    // Toggle Password Visibility
    $('#togglePassword').on('click', function() {
        var passwordInput = $('#password');
        var icon = $(this).find('i');
        
        if (passwordInput.attr('type') === 'password') {
            passwordInput.attr('type', 'text');
            icon.removeClass('fa-eye').addClass('fa-eye-slash');
            $(this).attr('title', 'Sembunyikan Password');
        } else {
            passwordInput.attr('type', 'password');
            icon.removeClass('fa-eye-slash').addClass('fa-eye');
            $(this).attr('title', 'Tampilkan Password');
        }
    });
    
    // Form Validation
    $('#formOperator').on('submit', function(e) {
        var nama = $('input[name="nama_lengkap"]').val().trim();
        var username = $('input[name="username"]').val().trim();
        var password = $('input[name="password"]').val();
        
        // Validasi Nama
        if (nama.length < 3) {
            e.preventDefault();
            showAlert('error', 'Nama harus minimal 3 karakter!');
            $('input[name="nama_lengkap"]').focus();
            return false;
        }
        
        // Validasi Username
        if (username.length < 5) {
            e.preventDefault();
            showAlert('error', 'Username harus minimal 5 karakter!');
            $('input[name="username"]').focus();
            return false;
        }
        
        // Validasi Password
        if (password.length < 6) {
            e.preventDefault();
            showAlert('error', 'Password harus minimal 6 karakter!');
            $('input[name="password"]').focus();
            return false;
        }
        
        // Show loading
        showLoadingButton();
    });
    
    // Real-time validation
    $('input[name="username"]').on('input', function() {
        var value = $(this).val();
        // Remove spaces and special characters
        value = value.replace(/[^a-zA-Z0-9_]/g, '');
        $(this).val(value.toLowerCase());
    });
    
    // Character counter for password
    $('input[name="password"]').on('input', function() {
        var length = $(this).val().length;
        var small = $(this).parent().next('.form-text');
        
        if (length < 6) {
            small.removeClass('text-muted text-success').addClass('text-danger');
            small.text('Password minimal 6 karakter (saat ini: ' + length + ' karakter)');
        } else if (length >= 6 && length < 8) {
            small.removeClass('text-muted text-danger').addClass('text-warning');
            small.text('Password cukup kuat (' + length + ' karakter)');
        } else {
            small.removeClass('text-muted text-danger').addClass('text-success');
            small.text('Password kuat! (' + length + ' karakter)');
        }
    });
    
    // Reset button confirmation
    $('button[type="reset"]').on('click', function(e) {
        if (!confirm('Yakin ingin mereset semua input?')) {
            e.preventDefault();
        }
    });
    
    // Auto focus first input
    if ($('#formOperator').length) {
        setTimeout(function() {
            $('input[name="nama_lengkap"]').focus();
        }, 300);
    }
    
});

// Helper Functions
function showAlert(type, message) {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            icon: type,
            title: type === 'error' ? 'Oops...' : 'Berhasil!',
            text: message,
            confirmButtonColor: '#4e73df'
        });
    } else if (typeof toastr !== 'undefined') {
        toastr[type](message);
    } else {
        alert(message);
    }
}

function showLoadingButton() {
    var submitBtn = $('#formOperator button[type="submit"]');
    submitBtn.html('<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...').prop('disabled', true);
}


/* operator-custom.js - Letakkan di assets/js/ */

$(document).ready(function() {
    
    // Initialize Tooltips
    $('[data-toggle="tooltip"]').tooltip();
    
    // Table Row Hover Effect
    $('#dataTable tbody tr').hover(
        function() {
            $(this).addClass('table-active');
        },
        function() {
            $(this).removeClass('table-active');
        }
    );
    
    // Confirm Delete with SweetAlert (jika sudah terinstall)
    $('.btn-delete').on('click', function(e) {
        e.preventDefault();
        var url = $(this).attr('href');
        
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: "Yakin ingin menghapus data ini?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            });
        } else {
            // Fallback ke confirm biasa
            if (confirm('Yakin ingin menghapus data ini?')) {
                window.location.href = url;
            }
        }
    });
    
    // Search Input Animation
    $('input[wire\\:model\\.live="search"]').on('focus', function() {
        $(this).parent().addClass('shadow-sm');
    }).on('blur', function() {
        $(this).parent().removeClass('shadow-sm');
    });
    
    // Dropdown Animation
    $('.dropdown').on('show.bs.dropdown', function() {
        $(this).find('.dropdown-menu').addClass('animated--fade-in');
    });
    
    // Button Click Effect
    $('.btn').on('click', function() {
        $(this).addClass('active');
        setTimeout(() => {
            $(this).removeClass('active');
        }, 200);
    });
    
    // Print Button Functionality
    $('.dropdown-item').on('click', function(e) {
        e.preventDefault();
        var type = $(this).text().trim();
        
        // Show loading toast (jika menggunakan toastr)
        if (typeof toastr !== 'undefined') {
            toastr.info('Sedang memproses export ' + type + '...', 'Harap Tunggu');
        }
        
        // Tambahkan logika export di sini
        console.log('Export type: ' + type);
    });
    
    // Pagination Select Animation
    $('select[wire\\:model\\.live="paginate"]').on('change', function() {
        $(this).addClass('border-primary');
        setTimeout(() => {
            $(this).removeClass('border-primary');
        }, 500);
    });
    
    // Smooth Scroll to Top
    if ($('.btn-primary').length) {
        $('.btn-primary').on('click', function() {
            $('html, body').animate({
                scrollTop: 0
            }, 'smooth');
        });
    }
    
    // Table Responsive Helper
    function adjustTableResponsive() {
        if ($(window).width() < 768) {
            $('.table').addClass('table-sm');
        } else {
            $('.table').removeClass('table-sm');
        }
    }
    
    adjustTableResponsive();
    $(window).resize(adjustTableResponsive);
    
    // Loading Animation when clicking export
    $('.dropdown-item').on('click', function() {
        var $table = $('#dataTable');
        $table.addClass('table-loading');
        
        setTimeout(function() {
            $table.removeClass('table-loading');
        }, 2000);
    });
    
});

// Function untuk export ke Excel (contoh)
function exportToExcel() {
    // Implementasi export Excel
    console.log('Exporting to Excel...');
}

// Function untuk export ke PDF (contoh)
function exportToPDF() {
    // Implementasi export PDF
    console.log('Exporting to PDF...');
}

// ==========================================
// FORM OPERATOR FUNCTIONS
// ==========================================

$(document).ready(function() {
    
    // Toggle Password Visibility
    $('#togglePassword').on('click', function() {
        var passwordInput = $('#password');
        var icon = $(this).find('i');
        
        if (passwordInput.attr('type') === 'password') {
            passwordInput.attr('type', 'text');
            icon.removeClass('fa-eye').addClass('fa-eye-slash');
            $(this).attr('title', 'Sembunyikan Password');
        } else {
            passwordInput.attr('type', 'password');
            icon.removeClass('fa-eye-slash').addClass('fa-eye');
            $(this).attr('title', 'Tampilkan Password');
        }
    });
    
    // Form Validation
    $('#formOperator').on('submit', function(e) {
        var nama = $('input[name="nama_lengkap"]').val().trim();
        var username = $('input[name="username"]').val().trim();
        var password = $('input[name="password"]').val();
        
        // Validasi Nama
        if (nama.length < 3) {
            e.preventDefault();
            showAlert('error', 'Nama harus minimal 3 karakter!');
            $('input[name="nama_lengkap"]').focus();
            return false;
        }
        
        // Validasi Username
        if (username.length < 5) {
            e.preventDefault();
            showAlert('error', 'Username harus minimal 5 karakter!');
            $('input[name="username"]').focus();
            return false;
        }
        
        // Validasi Password
        if (password.length < 6) {
            e.preventDefault();
            showAlert('error', 'Password harus minimal 6 karakter!');
            $('input[name="password"]').focus();
            return false;
        }
        
        // Show loading
        showLoadingButton();
    });
    
    // Real-time validation
    $('input[name="username"]').on('input', function() {
        var value = $(this).val();
        // Remove spaces and special characters
        value = value.replace(/[^a-zA-Z0-9_]/g, '');
        $(this).val(value.toLowerCase());
    });
    
    // Character counter for password
    $('input[name="password"]').on('input', function() {
        var length = $(this).val().length;
        var small = $(this).parent().next('.form-text');
        
        if (length < 6) {
            small.removeClass('text-muted text-success').addClass('text-danger');
            small.text('Password minimal 6 karakter (saat ini: ' + length + ' karakter)');
        } else if (length >= 6 && length < 8) {
            small.removeClass('text-muted text-danger').addClass('text-warning');
            small.text('Password cukup kuat (' + length + ' karakter)');
        } else {
            small.removeClass('text-muted text-danger').addClass('text-success');
            small.text('Password kuat! (' + length + ' karakter)');
        }
    });
    
    // Reset button confirmation
    $('button[type="reset"]').on('click', function(e) {
        if (!confirm('Yakin ingin mereset semua input?')) {
            e.preventDefault();
        }
    });
    
    // Auto focus first input
    if ($('#formOperator').length) {
        setTimeout(function() {
            $('input[name="nama_lengkap"]').focus();
        }, 300);
    }
    
});

// Helper Functions
function showAlert(type, message) {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            icon: type,
            title: type === 'error' ? 'Oops...' : 'Berhasil!',
            text: message,
            confirmButtonColor: '#4e73df'
        });
    } else if (typeof toastr !== 'undefined') {
        toastr[type](message);
    } else {
        alert(message);
    }
}

function showLoadingButton() {
    var submitBtn = $('#formOperator button[type="submit"]');
    submitBtn.html('<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...').prop('disabled', true);
}

// ==========================================
// FORM EDIT OPERATOR FUNCTIONS
// ==========================================

$(document).ready(function() {
    
    // Toggle Password Visibility for Edit Form
    $('#togglePasswordEdit').on('click', function() {
        var passwordInput = $('#passwordEdit');
        var icon = $(this).find('i');
        
        if (passwordInput.attr('type') === 'password') {
            passwordInput.attr('type', 'text');
            icon.removeClass('fa-eye').addClass('fa-eye-slash');
            $(this).attr('title', 'Sembunyikan Password');
        } else {
            passwordInput.attr('type', 'password');
            icon.removeClass('fa-eye-slash').addClass('fa-eye');
            $(this).attr('title', 'Tampilkan Password');
        }
    });
    
    // Change Password Checkbox Handler
    $('#changePassword').on('change', function() {
        var passwordInput = $('#passwordEdit');
        var toggleBtn = $('#togglePasswordEdit');
        
        if ($(this).is(':checked')) {
            passwordInput.prop('disabled', false).focus();
            passwordInput.attr('placeholder', 'Masukkan password baru...');
            toggleBtn.prop('disabled', false);
        } else {
            passwordInput.prop('disabled', true).val('');
            passwordInput.attr('placeholder', 'Centang "Ubah Password" untuk mengubah...');
            toggleBtn.prop('disabled', true);
        }
    });
    
    // Initialize password field as disabled on page load
    if ($('#changePassword').length && !$('#changePassword').is(':checked')) {
        $('#passwordEdit').prop('disabled', true);
        $('#passwordEdit').attr('placeholder', 'Centang "Ubah Password" untuk mengubah...');
        $('#togglePasswordEdit').prop('disabled', true);
        $('#passwordEdit').removeAttr('required');
    }
    
    // Form Edit Validation
    $('#formEditOperator').on('submit', function(e) {
        var nama = $('input[name="nama_lengkap"]').val().trim();
        var username = $('input[name="username"]').val().trim();
        var password = $('#passwordEdit').val();
        var changePasswordChecked = $('#changePassword').is(':checked');
        
        // Validasi Nama
        if (nama.length < 3) {
            e.preventDefault();
            showAlert('error', 'Nama harus minimal 3 karakter!');
            $('input[name="nama_lengkap"]').focus();
            return false;
        }
        
        // Validasi Username
        if (username.length < 5) {
            e.preventDefault();
            showAlert('error', 'Username harus minimal 5 karakter!');
            $('input[name="username"]').focus();
            return false;
        }
        
        // Validasi Password (hanya jika checkbox dicentang)
        if (changePasswordChecked && password.length > 0 && password.length < 6) {
            e.preventDefault();
            showAlert('error', 'Password harus minimal 6 karakter!');
            $('#passwordEdit').focus();
            return false;
        }
        
        // Confirmation before update
        if (!confirm('Apakah Anda yakin ingin mengupdate data ini?')) {
            e.preventDefault();
            return false;
        }
        
        // Show loading
        showLoadingButtonEdit();
    });
    
    // Real-time validation for edit form
    $('#formEditOperator input[name="username"]').on('input', function() {
        var value = $(this).val();
        value = value.replace(/[^a-zA-Z0-9_]/g, '');
        $(this).val(value.toLowerCase());
    });
    
    // Character counter for password edit
    $('#passwordEdit').on('input', function() {
        if (!$(this).prop('disabled')) {
            var length = $(this).val().length;
            var small = $(this).parent().next('.form-text');
            
            if (length === 0) {
                small.removeClass('text-danger text-warning text-success').addClass('text-muted');
                small.text('Password minimal 6 karakter (kosongkan jika tidak ingin mengubah)');
            } else if (length < 6) {
                small.removeClass('text-muted text-success text-warning').addClass('text-danger');
                small.text('Password minimal 6 karakter (saat ini: ' + length + ' karakter)');
            } else if (length >= 6 && length < 8) {
                small.removeClass('text-muted text-danger text-success').addClass('text-warning');
                small.text('Password cukup kuat (' + length + ' karakter)');
            } else {
                small.removeClass('text-muted text-danger text-warning').addClass('text-success');
                small.text('Password kuat! (' + length + ' karakter)');
            }
        }
    });
    
    // Reset button confirmation for edit form
    $('#formEditOperator button[type="reset"]').on('click', function(e) {
        if (!confirm('Yakin ingin mereset semua perubahan?')) {
            e.preventDefault();
        } else {
            // Reset checkbox and disable password
            setTimeout(function() {
                $('#changePassword').prop('checked', false).trigger('change');
            }, 10);
        }
    });
    
    // Auto focus first input on edit form
    if ($('#formEditOperator').length) {
        setTimeout(function() {
            $('input[name="nama_lengkap"]').focus();
        }, 300);
    }
    
    // Highlight changed fields
    $('#formEditOperator input[type="text"], #formEditOperator input[type="password"]').on('input', function() {
        if ($(this).data('original-value') !== $(this).val()) {
            $(this).addClass('border-warning');
        } else {
            $(this).removeClass('border-warning');
        }
    });
    
    // Store original values
    $('#formEditOperator input[type="text"]').each(function() {
        $(this).data('original-value', $(this).val());
    });
    
});

function showLoadingButtonEdit() {
    var submitBtn = $('#formEditOperator button[type="submit"]');
    submitBtn.html('<i class="fa-solid fa-spinner fa-spin"></i> Mengupdate...').prop('disabled', true);
}
/**
 * Custom JavaScript untuk Form Member
 */

$(document).ready(function() {
    
    // Initialize form validation
    initFormValidation();
    
    // Input animations and enhancements
    initInputEnhancements();
    
    // Phone number formatter
    initPhoneFormatter();
    
    // Auto-resize textarea
    initAutoResizeTextarea();
    
    // Form submit with loading state
    initFormSubmit();
    
    // Reset button confirmation
    initResetConfirmation();
    
    console.log('✓ Member form scripts loaded successfully');
});

/**
 * Initialize Form Validation
 */
function initFormValidation() {
    // Bootstrap validation
    const forms = document.querySelectorAll('.needs-validation');
    
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
                
                // Scroll to first error
                const firstError = form.querySelector(':invalid');
                if (firstError) {
                    firstError.scrollIntoView({ 
                        behavior: 'smooth', 
                        block: 'center' 
                    });
                    firstError.focus();
                }
                
                // Show error notification
                showNotification('error', 'Mohon lengkapi semua field yang wajib diisi!');
            }
            
            form.classList.add('was-validated');
        }, false);
    });
    
    // Real-time validation
    $('.form-control-enhanced').on('blur', function() {
        if (this.checkValidity()) {
            $(this).removeClass('is-invalid').addClass('is-valid');
        } else {
            $(this).removeClass('is-valid').addClass('is-invalid');
        }
    });
    
    // Gender radio validation
    $('input[name="jenis_kelamin"]').on('change', function() {
        $('#genderError').hide();
        $('.gender-options').removeClass('border-danger');
    });
}

/**
 * Initialize Input Enhancements
 */
function initInputEnhancements() {
    // Add focus effect to form controls
    $('.form-control-enhanced').on('focus', function() {
        $(this).closest('.form-group-enhanced').addClass('focused');
        $(this).parent('.input-group').addClass('focused');
    }).on('blur', function() {
        $(this).closest('.form-group-enhanced').removeClass('focused');
        $(this).parent('.input-group').removeClass('focused');
    });
    
    // Character counter for textarea
    $('textarea[name="alamat"]').after(
        '<div class="char-counter text-muted text-right mt-1" style="font-size: 0.8rem;"></div>'
    );
    
    $('textarea[name="alamat"]').on('input', function() {
        const length = $(this).val().length;
        const counter = $(this).next('.char-counter');
        counter.html(`<i class="fa-solid fa-keyboard"></i> ${length} karakter`);
        
        if (length > 200) {
            counter.addClass('text-warning');
        } else {
            counter.removeClass('text-warning');
        }
    });
    
    // Capitalize first letter for nama member
    $('input[name="nama_member"]').on('blur', function() {
        let val = $(this).val();
        if (val) {
            // Capitalize each word
            val = val.toLowerCase().split(' ').map(word => 
                word.charAt(0).toUpperCase() + word.slice(1)
            ).join(' ');
            $(this).val(val);
        }
    });
    
    // Level member preview
    $('select[name="level_member"]').on('change', function() {
        const level = $(this).val();
        const icons = {
            'Bronze': '🥉',
            'Silver': '🥈',
            'Gold': '🥇',
            'Platinum': '💎'
        };
        
        showNotification('info', `Level dipilih: ${icons[level]} ${level}`);
    });
}

/**
 * Initialize Phone Formatter
 */
function initPhoneFormatter() {
    const phoneInput = $('input[name="no_hp"]');
    
    // Only allow numbers
    phoneInput.on('keypress', function(e) {
        if (e.which < 48 || e.which > 57) {
            e.preventDefault();
            return false;
        }
    });
    
    // Format phone number
    phoneInput.on('input', function() {
        let val = $(this).val().replace(/\D/g, '');
        
        // Auto add 0 prefix for Indonesian numbers
        if (val.length > 0 && val[0] !== '0') {
            val = '0' + val;
        }
        
        $(this).val(val);
        
        // Validation feedback
        if (val.length >= 10 && val.length <= 15) {
            $(this).removeClass('is-invalid').addClass('is-valid');
        } else if (val.length > 0) {
            $(this).removeClass('is-valid').addClass('is-invalid');
        }
    });
    
    // Paste handler
    phoneInput.on('paste', function(e) {
        setTimeout(() => {
            let val = $(this).val().replace(/\D/g, '');
            $(this).val(val);
        }, 10);
    });
}

/**
 * Initialize Auto Resize Textarea
 */
function initAutoResizeTextarea() {
    $('textarea.form-control-enhanced').each(function() {
        this.setAttribute('style', 'height:' + (this.scrollHeight) + 'px;overflow-y:hidden;');
    }).on('input', function() {
        this.style.height = 'auto';
        this.style.height = (this.scrollHeight) + 'px';
    });
}

/**
 * Initialize Form Submit
 */
function initFormSubmit() {
    $('#formMember').on('submit', function(e) {
        const form = this;
        
        if (!form.checkValidity()) {
            return; // Let validation handle it
        }
        
        // Add loading state to submit button
        const submitBtn = $(this).find('button[type="submit"]');
        const originalText = submitBtn.html();
        
        submitBtn.addClass('loading')
                 .html('<i class="fas fa-spinner fa-spin"></i> Menyimpan...')
                 .prop('disabled', true);
        
        // Re-enable after 3 seconds (fallback)
        setTimeout(() => {
            submitBtn.removeClass('loading')
                     .html(originalText)
                     .prop('disabled', false);
        }, 3000);
    });
}

/**
 * Initialize Reset Confirmation
 */
function initResetConfirmation() {
    $('button[type="reset"]').on('click', function(e) {
        e.preventDefault();
        
        if (isFormFilled()) {
            if (confirm('⚠️ Konfirmasi Reset\n\nApakah Anda yakin ingin mereset form?\nSemua data yang telah diisi akan hilang!')) {
                $('#formMember')[0].reset();
                $('#formMember').removeClass('was-validated');
                $('.form-control-enhanced').removeClass('is-valid is-invalid');
                $('.char-counter').html('');
                
                showNotification('success', 'Form berhasil direset!');
            }
        } else {
            showNotification('info', 'Form sudah kosong!');
        }
    });
}

/**
 * Check if form has any filled fields
 */
function isFormFilled() {
    let filled = false;
    $('#formMember input, #formMember textarea, #formMember select').each(function() {
        if ($(this).val() && $(this).val() !== '') {
            filled = true;
            return false; // break loop
        }
    });
    return filled;
}

/**
 * Show notification toast
 */
function showNotification(type, message) {
    const icons = {
        'success': 'fa-circle-check',
        'error': 'fa-circle-exclamation',
        'info': 'fa-circle-info',
        'warning': 'fa-triangle-exclamation'
    };
    
    const colors = {
        'success': '#1cc88a',
        'error': '#e74a3b',
        'info': '#36b9cc',
        'warning': '#f6c23e'
    };
    
    const toast = $(`
        <div class="toast-notification" style="
            position: fixed;
            top: 20px;
            right: 20px;
            background: white;
            padding: 15px 20px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            border-left: 4px solid ${colors[type]};
            z-index: 9999;
            min-width: 300px;
            animation: slideInRight 0.3s ease;
        ">
            <div style="display: flex; align-items: center; gap: 10px;">
                <i class="fa-solid ${icons[type]}" style="color: ${colors[type]}; font-size: 1.2rem;"></i>
                <span style="flex: 1; font-weight: 600;">${message}</span>
                <button class="close-toast" style="
                    background: none;
                    border: none;
                    font-size: 1.2rem;
                    cursor: pointer;
                    color: #858796;
                ">&times;</button>
            </div>
        </div>
    `);
    
    $('body').append(toast);
    
    // Auto hide after 3 seconds
    setTimeout(() => {
        toast.fadeOut(300, function() { $(this).remove(); });
    }, 3000);
    
    // Close button
    toast.find('.close-toast').on('click', function() {
        toast.fadeOut(300, function() { $(this).remove(); });
    });
}

// Add animation styles
$('<style>')
    .prop('type', 'text/css')
    .html(`
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(100px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .form-group-enhanced.focused {
            animation: pulse 0.5s ease;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.01); }
        }
        
        .input-group.focused .input-group-text {
            animation: glow 1s ease;
        }
        
        @keyframes glow {
            0%, 100% { box-shadow: none; }
            50% { box-shadow: 0 0 10px rgba(78, 115, 223, 0.5); }
        }
    `)
    .appendTo('head');

    /**
 * Pembelian Form - JavaScript Functions with AJAX
 * Author: Your Name
 * Description: Handle pembelian form interactions, calculations, and AJAX
 */

(function($) {
    'use strict';

    // Initialize on document ready
    $(document).ready(function() {
        initializePembelian();
    });

    /**
     * Initialize all pembelian form functions
     */
    function initializePembelian() {
        // Set default date to today
        setDefaultDate();
        
        // Bind event listeners
        bindEventListeners();
        
        // Initialize tooltips if Bootstrap is available
        if (typeof $().tooltip === 'function') {
            $('[data-toggle="tooltip"]').tooltip();
        }
    }

    /**
     * Set default date to today
     */
    function setDefaultDate() {
        const today = new Date().toISOString().split('T')[0];
        $('input[name="tanggal"]').val(today);
    }

    /**
     * Bind all event listeners
     */
    function bindEventListeners() {
        // Calculate subtotal on qty or harga change
        $(document).on('input change', '.qty, .harga', function() {
            calculateSubtotal($(this));
        });

        // Add new row
        $('#addRow').on('click', function() {
            addNewRow();
        });

        // Remove row
        $(document).on('click', '.remove', function() {
            removeRow($(this));
        });

        // Form validation on submit
        $('#formPembelian').on('submit', function(e) {
            return validateForm(e);
        });

        // Format number inputs
        $(document).on('blur', '.qty, .harga', function() {
            formatNumberInput($(this));
        });

        // AJAX: Get product price when product is selected
        $(document).on('change', '.produk', function() {
            getProductPrice($(this));
        });
    }

    /**
     * Get product price via AJAX
     * @param {jQuery} selectElement - The select element that triggered the change
     */
    function getProductPrice(selectElement) {
        const row = selectElement.closest('tr');
        const idProduk = selectElement.val();
        const loadingIcon = row.find('.loading-price');
        const hargaInput = row.find('.harga');

        if (idProduk !== '') {
            // Show loading indicator
            loadingIcon.show();
            hargaInput.prop('disabled', true);

            $.ajax({
                url: BASE_URL + "pembelian/getHargaProduk",
                type: "POST",
                data: { id_produk: idProduk },
                dataType: "json",
                success: function(response) {
                    // Hide loading indicator
                    loadingIcon.hide();
                    hargaInput.prop('disabled', false);

                    if (response && response.harga_beli) {
                        // Set price
                        hargaInput.val(response.harga_beli);
                        
                        // Add animation effect
                        hargaInput.addClass('highlight-success');
                        setTimeout(function() {
                            hargaInput.removeClass('highlight-success');
                        }, 1000);

                        // Calculate subtotal if qty exists
                        const qty = row.find('.qty').val() || 0;
                        const subtotal = qty * response.harga_beli;
                        row.find('.subtotal').val(subtotal);
                        
                        calculateTotal();
                        
                        // Show success notification
                        showNotification('Harga berhasil dimuat', 'success');
                    } else {
                        showNotification('Harga tidak ditemukan', 'warning');
                    }
                },
                error: function(xhr, status, error) {
                    // Hide loading indicator
                    loadingIcon.hide();
                    hargaInput.prop('disabled', false);
                    
                    console.error('AJAX Error:', error);
                    showNotification('Gagal memuat harga produk', 'error');
                }
            });
        } else {
            // Clear price if no product selected
            hargaInput.val('');
            row.find('.subtotal').val('');
            calculateTotal();
        }
    }

    /**
     * Calculate subtotal for a row
     * @param {jQuery} element - The input element that triggered the calculation
     */
    function calculateSubtotal(element) {
        const row = element.closest('tr');
        const qty = parseFloat(row.find('.qty').val()) || 0;
        const harga = parseFloat(row.find('.harga').val()) || 0;
        const subtotal = qty * harga;
        
        row.find('.subtotal').val(subtotal);
        
        // Add animation effect
        row.find('.subtotal').addClass('highlight');
        setTimeout(function() {
            row.find('.subtotal').removeClass('highlight');
        }, 500);
        
        calculateTotal();
    }

    /**
     * Calculate total from all subtotals
     */
    function calculateTotal() {
        let total = 0;
        
        $('.subtotal').each(function() {
            const value = parseFloat($(this).val()) || 0;
            total += value;
        });
        
        $('#total').val(total);
        
        // Add animation effect
        $('#total').addClass('highlight');
        setTimeout(function() {
            $('#total').removeClass('highlight');
        }, 500);
    }

    /**
     * Add new row to the table
     */
    function addNewRow() {
        const firstRow = $('#tablePembelian tbody tr:first');
        const newRow = firstRow.clone();
        
        // Clear all input values
        newRow.find('input').val('');
        newRow.find('select').prop('selectedIndex', 0);
        newRow.find('.loading-price').hide();
        
        // Add animation class
        newRow.addClass('item-row');
        
        // Append to tbody
        $('#tablePembelian tbody').append(newRow);
        
        // Focus on first input
        newRow.find('select').first().focus();
        
        // Show success message
        showNotification('Baris baru ditambahkan', 'success');
    }

    /**
     * Remove row from the table
     * @param {jQuery} button - The remove button that was clicked
     */
    function removeRow(button) {
        const rowCount = $('#tablePembelian tbody tr').length;
        
        if (rowCount > 1) {
            const row = button.closest('tr');
            
            // Add fade out animation
            row.fadeOut(300, function() {
                $(this).remove();
                calculateTotal();
                showNotification('Baris berhasil dihapus', 'info');
            });
        } else {
            showNotification('Minimal harus ada 1 baris', 'warning');
        }
    }

    /**
     * Validate form before submission
     * @param {Event} e - The submit event
     * @returns {boolean} - Whether the form is valid
     */
    function validateForm(e) {
        let isValid = true;
        let errorMessages = [];

        // Check if tanggal is filled
        const tanggal = $('input[name="tanggal"]').val();
        if (!tanggal) {
            errorMessages.push('Tanggal harus diisi');
            isValid = false;
        }

        // Check if supplier is selected
        const supplier = $('select[name="id_supplier"]').val();
        if (!supplier) {
            errorMessages.push('Supplier harus dipilih');
            isValid = false;
        }

        // Check each row
        let hasEmptyRow = false;
        let hasInvalidQty = false;
        let hasInvalidPrice = false;
        
        $('#tablePembelian tbody tr').each(function() {
            const produk = $(this).find('select[name="id_produk[]"]').val();
            const qty = parseFloat($(this).find('.qty').val());
            const harga = parseFloat($(this).find('.harga').val());

            if (!produk || !qty || !harga) {
                hasEmptyRow = true;
            }
            
            if (qty && qty <= 0) {
                hasInvalidQty = true;
            }
            
            if (harga && harga < 0) {
                hasInvalidPrice = true;
            }
        });

        if (hasEmptyRow) {
            errorMessages.push('Semua baris harus diisi lengkap');
            isValid = false;
        }
        
        if (hasInvalidQty) {
            errorMessages.push('Qty harus lebih dari 0');
            isValid = false;
        }
        
        if (hasInvalidPrice) {
            errorMessages.push('Harga tidak boleh negatif');
            isValid = false;
        }

        // Check if total is greater than 0
        const total = parseFloat($('#total').val()) || 0;
        if (total <= 0) {
            errorMessages.push('Total pembelian harus lebih dari 0');
            isValid = false;
        }

        // Show error messages if any
        if (!isValid) {
            e.preventDefault();
            showNotification(errorMessages.join('<br>'), 'error');
        }

        return isValid;
    }

    /**
     * Format number input
     * @param {jQuery} input - The input element to format
     */
    function formatNumberInput(input) {
        let value = parseFloat(input.val());
        if (!isNaN(value)) {
            input.val(value);
        }
    }

    /**
     * Show notification message
     * @param {string} message - The message to display
     * @param {string} type - The type of notification (success, error, warning, info)
     */
    function showNotification(message, type) {
        // Check if SweetAlert2 is available
        if (typeof Swal !== 'undefined') {
            const iconType = type === 'error' ? 'error' : type;
            const title = type === 'error' ? 'Validasi Gagal' : 
                         type === 'success' ? 'Berhasil' : 
                         type === 'warning' ? 'Perhatian' : 'Informasi';
            
            Swal.fire({
                icon: iconType,
                title: title,
                html: message,
                timer: type === 'success' || type === 'info' ? 2000 : undefined,
                showConfirmButton: type === 'error' || type === 'warning',
                toast: type === 'success' || type === 'info',
                position: type === 'success' || type === 'info' ? 'top-end' : 'center'
            });
        } else {
            // Fallback to native alert
            alert(message);
        }
    }

    /**
     * Format currency (Indonesian Rupiah)
     * @param {number} amount - The amount to format
     * @returns {string} - Formatted currency string
     */
    function formatCurrency(amount) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(amount);
    }

    // Add CSS animation classes dynamically
    const style = document.createElement('style');
    style.textContent = `
        .highlight {
            animation: highlightAnimation 0.5s ease;
        }
        
        .highlight-success {
            animation: highlightSuccessAnimation 1s ease;
        }
        
        @keyframes highlightAnimation {
            0% { background-color: #fff3cd; }
            100% { background-color: transparent; }
        }
        
        @keyframes highlightSuccessAnimation {
            0% { 
                background-color: #d4edda; 
                transform: scale(1.05);
            }
            100% { 
                background-color: transparent;
                transform: scale(1);
            }
        }
        
        .input-group-text {
            background-color: transparent;
            border: none;
        }
        
        .loading-price {
            color: #4e73df;
        }
    `;
    document.head.appendChild(style);

})(jQuery);
