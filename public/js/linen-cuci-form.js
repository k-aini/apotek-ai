$(function () {
    $(".btn-submit").click(function () {
        submit();
    });
    $(".btn-submit-kering").click(function () {
        submitKering();
    });

    $("#formula_id").select2({
        placeholder: 'Masukkan Jenis Cucian',
        allowClear: true,
        width: 'resolve',
        dropdownParent: $('#form-modal'),
        ajax: {
            url: base_url('reference/getLinenFormula'),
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
            cache: true,
        },
        escapeMarkup: function (markup) {
            return markup;
        }, 
        templateSelection: formatSelection
    });

    $('#formula_id').on('select2:select', function (e) {
        $('#formula_nama').val(e.params.data.nama );
        $('#formula_id1').val(e.params.data.id);

        getFormula(data.id);

        
    });

    $("#mesin_id").select2({
        placeholder: 'Pilih Mesin',
        dropdownParent: $("#form-modal"),
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getLinenMesin'),
            type: 'GET',
            dataType: 'json',
            delay: 500,
            data: function (params) {
                var query = {
                    q: params.term,
                    page: params.page || 1,
                    limit: 10,
                    jenis: 'cuci'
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

    $("#mesin_id2").select2({
        placeholder: 'Pilih Mesin',
        dropdownParent: $("#form-modal"),
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getLinenMesin'),
            type: 'GET',
            dataType: 'json',
            delay: 500,
            data: function (params) {
                var query = {
                    q: params.term,
                    page: params.page || 1,
                    limit: 10,
                    jenis: 'kering'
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

    $('#mesin_id').on('select2:select', function (e) {
        $('#mesin_id1').val(e.params.data.id);
        $('#nama').val(e.params.data.nama);

        getMesin(data.id);
    });

    $('#mesin_id2').on('select2:select', function (e) {
        $('#mesin_id1').val(e.params.data.id);
        $('#nama').val(e.params.data.nama);

        getMesin2(data.id);
    });

    
    $('#jumlah').on('input', function(){
            // Allow only numbers and dot
    $(this).val($(this).val().replace(/[^0-9.]/g, ''));
    });

    if (mesin_id) {
        getMesin(mesin_id);
    }
    if (mesin_id2) {
        getMesin2(mesin_id);
    }
    if (formula_id) {
        getFormula(formula_id);
    }


        

});

function getFormula(id) {
    if (id) {
        var formula_id = $('#formula_id');
        $.ajax({
            url: base_url('reference/getLinenFormula'),
            success: function(data) {
                getJeniSubId(data.jenis_sub_id);
            }
        });
    }
}

function getJeniSubId(id) {
    if (id) {
        var formula_id = $('#formula_id'); // Pastikan Anda mendefinisikan formula_id di sini
        $.ajax({
            url: base_url('reference/getLinenJenisStock'),
            type: 'GET',
            dataType: 'json',
            delay: 250,
            data: {
                id: id
            },
            beforeSend: function () {

            },
        }).then(function (data) {
            $.each(data.results, function (i, val) {
                var option = new Option(val.text, val.id, true, true);
                formula_id.append(option).trigger('change');
            });

            formula_id.trigger({
                type: 'change.select2',
                params: {
                    data: data
                }
            });
        });
    }
}

function getMesin(id) {
    if (id) {
        var mesin_id = $('#mesin_id');
        $.ajax({
            url: base_url('reference/getLinenMesin'),
            type: 'GET',
            dataType: 'json',
            delay: 250,
            data: {
                id: id
            },
            beforeSend: function () {

            },
        }).then(function (data) {
            $.each(data.results, function (i, val) {
                var option = new Option(val.text, val.id, true, true);
                mesin_id.append(option).trigger('change');
            });

            mesin_id.trigger('change.select2'); // Pastikan Anda memanggil trigger dengan benar
        });
    }
}


 
function submit() {
    getMoney();
    $("#form_cuci").ajaxForm({
        type: "POST",
        url: $("#form_cuci").attr('action'),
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
            setMoney();
        },
        error: function (event, textStatus, errorThrown) {
            enabled();
            pharseError(event, errorThrown);
        }
    });
}

function submitKering() {
    getMoney();
    $("#form_kering").ajaxForm({
        type: "POST",
        url: $("#form_kering").attr('action'),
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
                tableMainKering.ajax.reload();
                $('#form-modal').modal("hide");
            } else {
                toastbs(obj.metadata.message, 'Kesalahan', 'error');
            }
            setMoney();
        },
        error: function (event, textStatus, errorThrown) {
            enabled();
            pharseError(event, errorThrown);
        }
    });
}


function validasiData(id) {
    swal({
        title: "Konfirmasi Validasi",
        // text: "Data yang dihapus, tidak dapat dikembalikan!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('mutasiout/validasiData'),
                data: {
                    "id": id
                    , "stat": "validate"
                    , '_token': $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function (result) {
                    disabled();
                },
                success: function (obj) {
                    enabled();
                    if (obj.metadata.code === 200) {
                        $(".btn-refresh").click();
                        toastbs(obj.metadata.message, 'Berhasil', 'success');
                        tableValidasi.ajax.reload();
                    } else {
                        toastbs(obj.metadata.message, 'Kesalahan', 'error');
                    }
                },
                error: function (event, textStatus, errorThrown) {
                    pharseError(event, errorThrown);
                }
            });
        }
    });
}






