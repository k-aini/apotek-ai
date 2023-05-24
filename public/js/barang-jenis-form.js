$(function () {
    $(".btn-submit").click(function () {
        submit();
    });

    $("#prov_id").on("change", function () {
        getKota();
    });

    $("#kota_id").on("change", function () {
        getKecamatan();
    });

    $("#kec_id").on("change", function () {
        getKelurahan();
    });

    if ($("#prov_id").val()) {
        getKota();
    }
});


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
            url: base_url('reference/getKategori/'), 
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
            url: base_url('reference/getKategori/'),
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

function getGolongan() {
    $.ajax({
        type: "GET",
        url: base_url('reference/getGolongan'),
        data: {
            "kat_id": $('#kategori').val()
        },
        beforeSend: function () {
        },
        success: function (obj) {
            if (obj.metadata.code === 200) {
                $('#golongan').html('<option value="">-- Pilih Golongan --</option>');
                var response = obj.response;
                response.forEach(element => {
                    $('#golongan').append($('<option>', {
                        value: element.id,
                        text: element.nama
                    }));
                });
                $('#golongan').val(id);
                getKecamatan();
            } else {
                toastbs(obj.metadata.message, 'Kesalahan', 'error');
            }
        },
        error: function (event, textStatus, errorThrown) {
            pharseError(event, errorThrown);
        }
    });
}


/* $(function () {
    $(".btn-submit").click(function () {
        submit();
    });

    $("#golongan").select2({
        placeholder: 'Masukkan Kode Golongan',
        allowClear: true,
        width: '100%',
        dropdownParent: $('#form-modal'),
        ajax: {
            url: base_url('reference/getGolongan/'), 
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

    if(golongan){
        getGolongan(golongan); 
    }
});

function getGolongan(id){
    if (id) {
        var golongan = $('#golongan');
        $.ajax({
            url: base_url('reference/getGolongan/'),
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
                golongan.append(option).trigger('change');
            });
 
            // manually trigger the `select2:select` event
            golongan.trigger({
                type: 'change.select2',
                params: {
                    data: data
                }
            });
        });
    }
}
*/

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


