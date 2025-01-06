
 $(function () {
    $(".btn-submit").click(function () {
        submit();
    });

    tableDetail =  $('#tableDetail').DataTable({
        "paging": true,
        lengthMenu: [[2, 3, 5], [2, 3, 5]],
    });

    $('#tableDetail tbody').on('click', 'tr', function () {
        var data = tableDetail.row(this).data();
        $('#idSerBaca').val(data[0]);
        $('#nmseries').text(data[2]);

        $.ajax({
            type: "GET",
            url: base_url('explorer/getBacaan'),
            data: {
                "idStud": $('#idStud').val()
                , "idSer": data[0]
                , "stat": "get"
                , '_token': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (obj) {
                if (obj.metadata.code === 200) {
                    if(obj.response != null){
                        // $('#notrans_show').prop('disabled', true);
                        $('#tempPil').prop('disabled', true);
                        $('#idSerBaca').val(obj.response.idSerBaca);
                        $('#transBill').val(obj.response.bilNoTrans);
                        $('#tglBill').val(obj.response.bilTglTrans);
                        $('#unitBill').val(obj.response.bilUnit);
                        $('#kdProdBill').val(obj.response.bilKdProduk);
                        $('#orderidBill').val(obj.response.bilNomor);
                        $('#dokBaca').val(obj.response.readed_by).trigger('change');
                        $('#template').val(obj.response.tempBaca);
                    }
                    else{
                        $('#notrans_show').prop('disabled', false);
                        $('#tempPil').prop('disabled', false);
                        $('#transBill').val('');
                        $('#tglBill').val('');
                        $('#unitBill').val('');
                        $('#kdProdBill').val('');
                        $('#orderidBill').val('');
                        $('#dokBaca').val('').trigger('change');
                        $('#template').val('');
                    }
                } else {
                    toastbs(obj.metadata.message, 'Kesalahan', 'error');
                }
            },
            error: function (event, textStatus, errorThrown) {
                pharseError(event, errorThrown);
            }
        });
        document.getElementById('bacaanform').style.display = '';
    });

    $(".btn-osimis").click(function () {
        window.open('http://53.2.0.2:8042/osimis-viewer/app/index.html?study='+$('#idStud').val(), '_blank', 'width=800,height=600');
    });
    $(".btn-stone").click(function () {
        window.open('http://53.2.0.2:8042/stone-webviewer/index.html?study='+$('#uidStud').val(), '_blank', 'width=800,height=600');
    });
    $(".btn-ohif").click(function () {
        window.open('http://53.2.0.2:8042/ohif/viewer?url=../studies/'+$('#idStud').val()+'/ohif-dicom-json', '_blank', 'width=800,height=600');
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

    // $('#tempPil').on('select2:select', function (e) {
    //     if (CKEDITOR.instances.hasOwnProperty('template')) {
    //         CKEDITOR.instances.template.setData(e.params.data.templ);
    //     }
    // });

    // if($('#temphidden').val() != ''){
    //     if (CKEDITOR.instances.hasOwnProperty('template')) {
    //         CKEDITOR.instances.template.setData($('#temphidden').val());
    //     }
    // }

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
        // console.log(e.params.data);
        $('#tglBill').val(moment(e.params.data.tglmasuk).format('YYYY-MM-DD'));
        $('#kdProdBill').val(e.params.data.kdbilling);
        $('#namaprod').val(e.params.data.kdbillingn);
        $('#unitBill').val(e.params.data.unit);
        $('#orderidBill').val(e.params.data.no);
        $('#transBill').val(e.params.data.notrans);
        
    });

});

function saveRest(idStud){
    swal({
        title: "Finish rest of the series",
        text: "Sure want to finish all?",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('explorer/saveRestSeries'),
                data: {
                    "idStud": idStud
                    , "stat": "save"
                    , '_token': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (obj) {
                    if (obj.metadata.code === 200) {
                        toastbs(obj.metadata.message, 'Berhasil', 'success');
                        $('#form-modal').modal("hide");
                        window.location.reload(); 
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

function submit() {
    $("#form_baca").ajaxForm({
        type: "POST",
        url: $("#form_baca").attr('action'),
        data: {
            "request": true
        },
        beforeSend: function (result) {
            disabled();
        },
        success: function (obj) {
            enabled();
            if (obj.metadata.code === 200) {
                swal({
                    position: "top-end",
                    icon: "success",
                    title: obj.metadata.message,
                    showConfirmButton: false,
                    timer: 1500
                  }).then(function() {
                    $('#form-modal').modal("hide");
                    window.location.reload();
                });
                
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


