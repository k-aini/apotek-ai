// ============================================================
//  billing-customer-form.js
//  Handle submit form Add / Edit customer
// ============================================================

$(document).ready(function () {

    // ----------------------------------------------------------
    // Sinkronisasi field CUSID: saat mode tambah, salin ke hidden
    // ----------------------------------------------------------
    $('#CUSID_input').on('input', function () {
        var val = $(this).val().toUpperCase();
        $(this).val(val);
        $('#CUSID').val(val);
    });

    // ----------------------------------------------------------
    // Submit Form
    // ----------------------------------------------------------
    $('#form_add').on('submit', function (e) {
        e.preventDefault();

        // Pastikan CUSID hidden terisi (mode tambah)
        if ($('#CUSID').val() === '') {
            $('#CUSID').val($('#CUSID_input').val().toUpperCase());
        }

        var formData  = $(this).serialize();
        var actionUrl = $(this).attr('action');

        $('.btn-submit').prop('disabled', true).text('Menyimpan...');

        $.ajax({
            url    : actionUrl,
            type   : 'POST',
            data   : formData,
            success: function (res) {
                $('.btn-submit').prop('disabled', false).text('Simpan');

                if (res.metadata.code === 200) {
                    // Tutup modal dulu
                    $('#form-modal').modal('hide');

                    // Reload tabel
                    if (typeof tableMain !== 'undefined') {
                        tableMain.ajax.reload(null, false);
                    }

                    // Tampilkan notifikasi sukses
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon             : 'success',
                            title            : 'Berhasil',
                            text             : res.metadata.message,
                            timer            : 1500,
                            showConfirmButton : false,
                        });
                    } else {
                        alert('Berhasil: ' + res.metadata.message);
                    }

                } else {
                    // Tampilkan pesan gagal (modal tetap terbuka)
                    if (typeof Swal !== 'undefined') {
                        Swal.fire('Gagal!', res.metadata.message, 'error');
                    } else {
                        alert('Gagal: ' + res.metadata.message);
                    }
                }
            },
            error: function () {
                $('.btn-submit').prop('disabled', false).text('Simpan');
                if (typeof Swal !== 'undefined') {
                    Swal.fire('Error!', 'Terjadi kesalahan sistem.', 'error');
                } else {
                    alert('Terjadi kesalahan sistem.');
                }
            },
        });
    });
});