// Handler generik untuk submit form dalam modal
// Berlaku untuk: form_ubah_customer, form_ubah_tanggal, form_hapus_transaksi, dst.
function handleFormSubmit(formId, options) {
    options = options || {};

    $(document).on('submit', '#' + formId, function (e) {
        e.preventDefault();

        var $form    = $(this);
        var $btn     = $form.find('.btn-submit');
        var btnLabel = options.btnLabel || 'Simpan';

        $btn.prop('disabled', true).text('Menyimpan...');

        $.ajax({
            url    : $form.attr('action'),
            type   : 'POST',
            data   : $form.serialize(),
            success: function (res) {
                if (res.metadata.code === 200) {
                    Swal.fire({
                        icon             : 'success',
                        title            : 'Berhasil',
                        text             : res.metadata.message,
                        timer            : 1500,
                        showConfirmButton: false,
                    }).then(function () {
                        $('#form-modal').modal('hide');
                        $('#tableMain').DataTable().ajax.reload(null, false);
                    });
                } else {
                    Swal.fire({
                        icon : 'error',
                        title: 'Gagal',
                        text : res.metadata.message,
                    });
                    $btn.prop('disabled', false).text(btnLabel);
                }
            },
            error: function () {
                Swal.fire({
                    icon : 'error',
                    title: 'Error',
                    text : 'Terjadi kesalahan, silakan coba lagi.',
                });
                $btn.prop('disabled', false).text(btnLabel);
            },
        });
    });
}

$(function () {
    handleFormSubmit('form_ubah_customer', { btnLabel: 'Simpan' });
    handleFormSubmit('form_ubah_tanggal',  { btnLabel: 'Simpan' });

    // Form hapus: label tombol berbeda karena bertuliskan "Ya, Hapus & Arsipkan"
    handleFormSubmit('form_hapus_transaksi', { btnLabel: 'Ya, Hapus & Arsipkan' });
});