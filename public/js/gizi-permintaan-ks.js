
$(function () {

    $("#gizimenu_ks").select2({
        placeholder: 'Masukkan Nomor/Nama Barang',
        allowClear: true,
        width: 'resolve',
        ajax: {
            url: base_url('reference/getGiziPermintaan'),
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
        //templateResult: formatResultGiziBahan, 
        templateSelection: formatSelection
    });
    $('#gizimenu_ks').on('select2:select', function (e) {
        $('#harga_jual').val(e.params.data.harga);
        $('#nama').val(e.params.data.nama);
        $('#gizimenu_id').val(e.params.data.id); 
    });

    $(".btn-refresh").click(function () {
        tableMain.ajax.reload();
    });

    $(".btn-submit-inputpermintaan").click(function () {
        submit();
    });


    tableMain = $('#tableMain').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false,
            "targets": 1
        }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        columns: [  
            {"data": "tanggal"},
            {"data": "transaksi_id"},
            {"data": "menu"},  
            {"data": "qty"},
            {"data": "qty_acc"},                    
            {"data": "status"},
            {"data": "btn"}
        ],
        order: [
            [0, "asc"],
        ],
        ajax: {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function () {
                if (tableMain.hasOwnProperty('settings')) {
                    tableMain.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('giziPermintaanKs/tableMain'),
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });


    $('#tableMain tfoot th').each(function () {
        var title = $('#tableMain tfoot th').eq($(this).index()).text();
        if (title !== "ID") {
            $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
        } else {
            $(this).html('');
        }
    });
    tableMain.columns().every(function () {
        var that = this;
        $('input', this.footer()).on('keyup change', function (ev) {
            //if (ev.keyCode == 13) { //only on enter keypress (code 13)
            that
                .search(this.value)
                .draw();
            //}
        });
    });


    $('#tableMain tbody').on('click', 'button.btn-edit', function () {

        $('html, body').animate({
            scrollTop: 0
        }, 500);

        var data = tableMain.row($(this).parents('tr')).data();
        console.log(data);
        $("#id").val(data.id);
        $("#tes").val(data.total_harga);
        $("#qty").val(data.qty);  
        $("#nama").val(data.menu);
        $("#gizimenu_id").val(data.menu_id);
        getGizimenu_ks(data.menu_id);
        $("#tanggal").val(data.tanggal);
        $("#harga_jual").val(data.harga);
        $("#keterangan").val(data.keterangan);
    });



});




$('#gizimenu_ks').on('select2:select', function (e) {
    $('#nama').val(e.params.data.nama );
    $('#gizibahan_id').val(e.params.data.id);
});




function getGizimenu_ks(id) {
    if (id) {
        var gizimenu_ks = $('#gizimenu_ks');
        $.ajax({
            url: base_url('reference/getGiziPermintaan'),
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
                gizimenu_ks.append(option).trigger('change');
            });

            gizimenu_ks.trigger({
                type: 'change.select2',
                params: {
                    data: data
                }
            });
        });
    }
}









function submit() {
    getMoney();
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
                $("#gizimenu_ks").val(null).trigger('change');
                $("#gizimenu_id").val('');
                $("#harga_jual").val('');
                $("#id").val('');
                $("#qty").val('');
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


function deleteData(id) {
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
                url: base_url('giziPermintaanKs/deleteData'),
                data: {
                    "id": id
                    , "stat": "delete"
                    , '_token': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (obj) {
                    if (obj.metadata.code === 200) {
                        $(".btn-refresh").click();
                        toastbs(obj.metadata.message, 'Berhasil', 'success');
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

function resetForm(){
    $("#id").val('');
    $("#qty").val('');
    $("#harga").val('');
    $("#gizimenu_ks").val(null).trigger('change');
}

function approveData(id) {
    //console.log('Isi dari status_barang:', status_barang);
    if($('#qty_acc'+id).val() == ''){
        toastbs('Harap diisi Qty approval sebelum klik tombol', 'Kesalahan', 'error');
    }else{
        swal({
            title: "Konfirmasi Approve",
            text: "Pastikan Qty sudah diberikan sebelum klik ok!",
            icon: "warning",
            
            buttons: true,
        }).then((result) => {
            if (result) {
                $.ajax({
                    type: "POST",
                    url: base_url('giziPermintaanKs/approveData'),
                    data: {
                        "id"  : id,
                        "qty_acc" : $('#qty_acc'+id).val()
                        , '_token': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (obj) {
                        if (obj.metadata.code === 200) {
                            tableMain.ajax.reload();
                            $(".btn-refresh").click();
                            toastbs(obj.metadata.message, 'Berhasil', 'success');
                            swal({
                                title: "Sukses",
                                text: "Pendaftaran berhasil divalidasi!",
                                icon: "success",
                            });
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

function batalApprove(id) {
    swal({
        title: "Konfirmasi",
        text: "Masukkan alasan pembatalan",
        icon: "warning",
        content: "input",
        buttons: true,
        dangerMode: true,
    }).then((value) => {
        if (value == '') {
            swal({
                title: "Kesalahan",
                text: "Alasan pembatalan wajib diisi!",
                icon: "error",
            }).then((value) => {
                batalApprove()
            });
        } else {
            
            if(value!==null){
                $.ajax({
                    type: "POST",
                    url: base_url('giziPermintaanKs/batalApprove'),
                    data: {
                        "id": id
                        , "alasan_tolak": value
                        , '_token': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (obj) {
                        if (obj.metadata.code === 200) {
                            tableMain.ajax.reload();
                            $(".btn-refresh").click();
                            toastbs(obj.metadata.message, 'Berhasil', 'success');
                            swal({
                                title: "Sukses",
                                text: "Permintaan berhasil dibatalkan!",
                                icon: "success",
                            });
                        } else {
                            toastbs(obj.metadata.message, 'Kesalahan', 'error');
                        }
                    },
                    error: function (event, textStatus, errorThrown) {
                        pharseError(event, errorThrown);
                    }
                });
            }
            
        }
    });
}



    

 

