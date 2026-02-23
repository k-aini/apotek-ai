$(function () {
    $(".btn-submit").click(function () { 
        submit();
    });

    $("#kategori").select2({
        placeholder: 'Masukkan Kode Kategori',
        allowClear: true,
        width: '100%',
        dropdownParent: $('#form-modal'),
        ajax: {
            url: base_url('reference/getKategori'), 
            type: 'GET',
            dataType: 'json',
            delay: 500,
            data: function (params) {
                var query = {
                    q: params.term,
                    page: params.page || 1,
                    limit: 10
                };
                return query;
            },
            processResults: function (data, params) {
                params.page = params.page || 1;
                return {
                    results: data.results,
                    pagination: {
                        more: (params.page * 10) < data.total_count
                    }
                };
            },
            cache: true
        },
        escapeMarkup: function (markup) {
            return markup;
        }
    });

    if(kategori){
        getKategori(kategori); 
    }
});

    function getKategori(id){
        if (id) {
            var kategori = $('#kategori');
            $.ajax({
                url: base_url('reference/getKategori'),
                type: 'GET',
                dataType: 'json',
                delay: 250,
                data: {
                    id: id
                },
                beforeSend: function () {
    
                },
            }).then(function (data) {
    
                // create the option and append to Select2
                $.each(data.results, function (i, val) {
                    var option = new Option(val.text, val.id, true, true);
                    kategori.append(option).trigger('change');
                });
    
                // manually trigger the `select2:select` event
                kategori.trigger({
                    type: 'change.select2',
                    params: {
                        data: data
                    }
                });
            });
        }
    }


$(function () {
    $(".btn-submit").click(function () {
        submit();
    });
});


function submit() {
    $("#form_add").ajaxForm({
        type: "POST",
        url: $("#form_add").attr('action'),
        data: {
            "request": true
        },
        beforeSend: function (result) {
            disabled();
        },
        success: function (obj) {
            enabled();
            if (obj.metadata.code === 200) {
                toastbs(obj.metadata.message, 'Berhasil', 'success');
                tableMain.ajax.reload();
                $('#form-modal').modal("hide");
            } else {
                toastbs(obj.metadata.message, 'Kesalahan', 'error');
            }
        },
        error: function (event, textStatus, errorThrown) {
            enabled();
            pharseError(event, errorThrown);
        }
    });
}