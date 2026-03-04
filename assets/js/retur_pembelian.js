console.log('retur_pembelian.js - Versi Modal Pilih Barang (Disesuaikan dengan Form Existing)');

$(document).ready(function () {

    let barangPembelian = [];     // Data barang dari pembelian (hasil AJAX)
    let detailBarangRetur = [];   // Barang yang dipilih untuk diretur


    /* ===============================
       PILIH NO FAKTUR (id_pembelian)
    =============================== */
    $('#id_pembelian').on('change', function () {
        const idPembelian = $(this).val();

        // Reset data
        barangPembelian = [];
        detailBarangRetur = [];
        renderTableDetail();

        if (!idPembelian) {
            $('#list_barang_pembelian').html('<tr><td colspan="4" class="text-center text-muted">Pilih No Faktur terlebih dahulu</td></tr>');
            return;
        }

        // Load detail barang pembelian
        $.ajax({
            url: BASE_URL + 'retur/get_detail',
            type: 'POST',
            data: { id_pembelian: idPembelian },
            dataType: 'json',
            success: function (res) {
                if (res && res.length > 0) {
                    barangPembelian = res.map(item => ({
                        id_detail_pembelian: item.id_detail_pembelian,
                        nama_produk: item.nama_produk,
                        qty: parseInt(item.qty),
                        harga_beli: item.harga_beli
                    }));
                } else {
                    barangPembelian = [];
                }
                displayBarangPembelian();
            },
            error: function () {
                alert('Gagal memuat detail pembelian.');
                $('#list_barang_pembelian').html('<tr><td colspan="4" class="text-center text-danger">Error memuat data</td></tr>');
            }
        });
    });

    /* ===============================
       TAMPILKAN LIST BARANG DI MODAL
    =============================== */
    function displayBarangPembelian() {
        let html = '';

        if (barangPembelian.length === 0) {
            html = '<tr><td colspan="4" class="text-center text-muted">Tidak ada barang pada faktur ini</td></tr>';
        } else {
            barangPembelian.forEach(item => {
                const sudahDipilih = detailBarangRetur.some(d => d.id_detail_pembelian === item.id_detail_pembelian);

                html += `
                    <tr>
                        <td>${item.nama_produk}</td>
                        <td>${item.qty}</td>
                        <td>${sudahDipilih ? '<span class="badge badge-success">Sudah ditambahkan</span>' : '<span class="badge badge-secondary">Tersedia</span>'}</td>
                        <td>
                            ${sudahDipilih
                                ? '<button class="btn btn-secondary btn-sm" disabled>Sudah Dipilih</button>'
                                : `<button type="button" class="btn btn-primary btn-sm btn-pilih-barang"
                                        data-id="${item.id_detail_pembelian}"
                                        data-nama="${item.nama_produk}"
                                        data-qty="${item.qty}">
                                        Pilih
                                   </button>`
                            }
                        </td>
                    </tr>`;
            });
        }

        $('#list_barang_pembelian').html(html);
    }

    /* ===============================
       TOMBOL TAMBAH BARANG
    =============================== */
    $(document).on('click', '#btn_tambah_barang', function () {
        if (!$('#id_pembelian').val()) {
            alert('Pilih No Faktur Pembelian terlebih dahulu!');
            return;
        }
        $('#modal_barang').modal('show');
    });

    /* ===============================
       PILIH BARANG DARI MODAL
    =============================== */
    $(document).on('click', '.btn-pilih-barang', function () {
        const id = $(this).data('id');
        const nama = $(this).data('nama');
        const qtyMax = parseInt($(this).data('qty'));

        // Cek duplikat
        if (detailBarangRetur.some(item => item.id_detail_pembelian === id)) {
            alert('Barang ini sudah ditambahkan ke retur!');
            return;
        }

        detailBarangRetur.push({
            id_detail_pembelian: id,
            nama_produk: nama,
            qty: 1,
            qty_max: qtyMax,
            alasan: ''
        });

        renderTableDetail();
        displayBarangPembelian();
        $('#modal_barang').modal('hide');
    });

    /* ===============================
       RENDER TABEL DETAIL RETUR (di tbody #tableRetur)
    =============================== */
    function renderTableDetail() {
        let html = '';

        if (detailBarangRetur.length === 0) {
            html = `
                <tr>
                    <td colspan="5" class="text-center text-muted">
                        Belum ada barang yang ditambahkan. Klik tombol <strong>Tambah Barang</strong>.
                    </td>
                </tr>`;
        } else {
            detailBarangRetur.forEach((item, index) => {
                html += `
                    <tr>
                        <td>
                            ${item.nama_produk}
                            <input type="hidden" name="id_detail_pembelian[]" value="${item.id_detail_pembelian}">
                            <input type="hidden" name="nama_produk[]" value="${item.nama_produk}">
                            <input type="hidden" name="harga_beli[]" value="${item.harga_beli || 0}">
                        </td>
                        <td><small class="text-muted">Max: ${item.qty_max}</small></td>
                        <td>
                            <input type="number" name="qty_retur[]"
                                   class="form-control qty-input"
                                   value="${item.qty}"
                                   min="1" max="${item.qty_max}"
                                   data-index="${index}"
                                   required>
                        </td>
                        <td>
                            <input type="text" name="alasan[]"
                                   class="form-control alasan-input"
                                   value="${item.alasan}"
                                   placeholder="Alasan retur..."
                                   data-index="${index}"
                                   required>
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-danger btn-sm btn-remove-row" data-index="${index}">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>`;
            });
        }

        $('#tableRetur tbody').html(html);
    }

    /* ===============================
       UPDATE QTY & ALASAN
    =============================== */
    $(document).on('input', '.qty-input', function () {
        const index = $(this).data('index');
        let val = parseInt($(this).val()) || 1;
        const max = detailBarangRetur[index].qty_max;

        if (val > max) val = max;
        if (val < 1) val = 1;

        $(this).val(val);
        detailBarangRetur[index].qty = val;
    });

    $(document).on('input', '.alasan-input', function () {
        const index = $(this).data('index');
        detailBarangRetur[index].alasan = $(this).val().trim();
    });

    /* ===============================
       HAPUS BARIS
    =============================== */
    $(document).on('click', '.btn-remove-row', function () {
        const index = parseInt($(this).data('index'));
        detailBarangRetur.splice(index, 1);
        renderTableDetail();
        displayBarangPembelian(); // update status di modal
    });

    /* ===============================
       VALIDASI FORM SEBELUM SUBMIT
    =============================== */
  $('#formRetur').on('submit', function (e) {

    let validQty = false;
    let alasanKosong = false;

    // Cek qty_retur
    $('input[name="qty_retur[]"]').each(function () {
        const val = parseInt($(this).val());
        if (!isNaN(val) && val > 0) {
            validQty = true;
        }
    });

    if (!validQty) {
        e.preventDefault();
        alert('Tambahkan minimal satu barang untuk diretur!');
        return false;
    }

    // Cek alasan
    $('input[name="alasan[]"]').each(function () {
        if (!$(this).val().trim()) {
            alasanKosong = true;
        }
    });

    if (alasanKosong) {
        e.preventDefault();
        alert('Alasan retur wajib diisi untuk semua barang!');
        return false;
    }

});

    // Preview bukti kerusakan (opsional, tetap dipertahankan)
    $('input[name="bukti_kerusakan"]').on('change', function (e) {
        const file = e.target.files[0];
        $('#preview_image').empty();

        if (file) {
            if (!file.type.match('image.*')) {
                alert('File harus berupa gambar!');
                $(this).val('');
                return;
            }
            const reader = new FileReader();
            reader.onload = function (e) {
                $('#preview_image').html(`<img src="${e.target.result}" class="img-thumbnail" style="max-height:250px;">`);
            };
            reader.readAsDataURL(file);
        }
    });

});