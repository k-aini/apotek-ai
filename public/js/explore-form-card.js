
 $(function () {
    $(".btn-submit").click(function () {
        submit();
    });

    $(".btn-batalbaca").click(function () {
        batalBaca();
    });

    $("#notrans_show").select2({
        placeholder: 'Pilih Nomor Transaksi Billing',
        allowClear: true,
        dropdownParent: $("#form-modal"),
        width: '100%',
        ajax: {
            url: base_url('reference/getDataPermintaan'),
            type: 'GET',
            dataType: 'json',
            delay: 500,
            data: function (params) {
                var query = {
                    q: params.term,
                    page: params.page || 1,
                    limit: 10,
                    ID: $('#idPat').val(),
                    tgl: $('#dtStud').val(),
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

    $('#notrans_show').on('select2:select', function (e) {
        $.ajax({
            type: "POST",
            url: base_url('explorer/checkBacaan'),
            data: {
                "trans": e.params.data.notrans
                , "id": e.params.data.no
                , "stat": "check"
                , '_token': $('meta[name="csrf-token"]').attr('content')
            },
             beforeSend: function () {
                disabled();
            },
            success: function (obj) {
                enabled();
                if (obj.metadata.code === 200) {
                    if(obj.response.status == 205){
                        $('#tglBill').val(moment(e.params.data.tglmasuk).format('YYYY-MM-DD'));
                        $('#kdProdBill').val(e.params.data.kdbilling);
                        $('#namaprod').val(e.params.data.kdbillingn);
                        $('#unitBill').val(e.params.data.unit);
                        $('#orderidBill').val(e.params.data.no);
                        $('#transBill').val(e.params.data.notrans);
                        $('#TIPE').val(e.params.data.notrans);
                    }
                    else{
                        if(obj.response.data.MRHHASIL == '' || obj.response.data.MRHHASIL == '.' || obj.response.data.MRHHASIL == ','){
                            $('#tglBill').val(moment(e.params.data.tglmasuk).format('YYYY-MM-DD'));
                            $('#kdProdBill').val(e.params.data.kdbilling);
                            $('#namaprod').val(e.params.data.kdbillingn);
                            $('#unitBill').val(e.params.data.unit);
                            $('#orderidBill').val(e.params.data.no);
                            $('#transBill').val(e.params.data.notrans);
                            $('#TIPE').val(e.params.data.notrans);
                        }
                        else{
                            toastbs("Pilihan anda sudah terbaca, silahkan pilih yang lain", 'Informasi', 'warning');
                            return;
                        }
                    }
                } else {
                    toastbs(obj.metadata.message, 'Kesalahan', 'error');
                }
            },
            error: function (event, textStatus, errorThrown) {
                enabled();
                pharseError(event, errorThrown);
            }
        });
    });

    $(".btn-stone").click(function () {
        window.open('http://53.2.0.8:8042/stone-webviewer/index.html?study='+$('#uid').val(), '_blank', 'width=800,height=600');
    });

    $("#tempPil").select2({
        placeholder: 'Pilih Template',
        dropdownParent: $("#form-modal"),
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getTemplateRadiologi'),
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

    $('#tempPil').on('select2:select', function (e) {
        if (CKEDITOR.instances.hasOwnProperty('template')) {
            CKEDITOR.instances.template.setData(e.params.data.templ);
        }
        else{
            $('#template').text(e.params.data.templ);
        }
    });

});

function submit() {
    $("#form_baca").ajaxForm({
        type: "POST",
        url: $("#form_baca").attr('action'),
        data: {
            "request": true,
            'idPat' : $('#idPat').val(),
            'idBaca' : $('#idBaca').val()
        },
        beforeSend: function (result) {
            disabled();
        },
        success: function (obj) {
            enabled();
            if (obj.metadata.code === 200) {
                toastbs(obj.metadata.message, 'Berhasil', 'success');
                var printUrl = base_url('explorer/printBacaan/'+obj.response.trans+'/'+obj.response.nomer);
                window.open(printUrl, '_blank');
                window.location.reload();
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

function batalBaca(){
    var trans = $('#transBill').val();
    var id    = $('#orderidBill').val();

    if(trans != '' && id != ''){
        swal({
            title: "Konfirmasi Hapus",
            text: "Data yang dihapus, tidak dapat dikembalikan!",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((result) => {
            if (result) {
                $.ajax({
                    type: "POST",
                    url: base_url('explorer/deleteBacaan'),
                    data: {
                        "id": id
                        , "trans": trans
                        , "stat": "delete"
                        , '_token': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (obj) {
                        if (obj.metadata.code === 200) {
                            toastbs(obj.metadata.message, 'Berhasil', 'success');
                            $(".btn-refresh").click();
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
}



