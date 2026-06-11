// =============================================================================
// billing-farmasi-form.js
// Submit form di dalam modal via AJAX (identik polanya dengan billing-rawat-jalan-form.js)
// =============================================================================

$(function () {

    // -----------------------------------------------------------------------
    // Submit: form_ubah_kelompok_pasien
    // -----------------------------------------------------------------------
    $(document).on('submit', '#form_ubah_kelompok_pasien', function (e) {
        e.preventDefault();

        var $form   = $(this);
        var $btn    = $form.find('.btn-submit');
        var url     = $form.attr('action');
        var data    = $form.serialize();

        $btn.prop('disabled', true).text('Menyimpan...');

        $.ajax({
            url      : url,
            type     : 'POST',
            data     : data,
            dataType : 'json',
            success  : function (res) {
                if (res.metadata.code === 200) {
                    Swal.fire({
                        icon             : 'success',
                        title            : 'Berhasil',
                        text             : res.metadata.message,
                        timer            : 1500,
                        showConfirmButton: false,
                    }).then(function () {
                        $('#form-modal').modal('hide');
                        tableMain.ajax.reload(null, false);
                    });
                } else {
                    Swal.fire({
                        icon : 'error',
                        title: 'Gagal',
                        text : res.metadata.message,
                    });
                }
            },
            error    : function () {
                Swal.fire({
                    icon : 'error',
                    title: 'Error',
                    text : 'Terjadi kesalahan pada server.',
                });
            },
            complete : function () {
                $btn.prop('disabled', false).text('Simpan');
            },
        });
    });

});