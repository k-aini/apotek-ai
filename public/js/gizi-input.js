
$(function () {

    $("#gizibahan_sub_id").select2({
        placeholder: 'Masukkan Nomor/Nama Barang',
        allowClear: true,
        width: 'resolve',
        ajax: {
            url: base_url('reference/getGizibahan'),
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
    // if($('#gizibahan_sub_id').val() != ''){
    //     SetAutoSelect2("reference/getUnit", $('#brgUnit_hidden').val(), "brgUnit");
    // }

    $(".btn-refresh").click(function () {
        tableMain.ajax.reload();
    });

    $(".btn-submit-inputgizibahan").click(function () {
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
            {"data": "jenis.nama"},
            {"data": "gizibahan_sub_id"},
            {"data": "nama"},
            {"data": "idb"},  
            {"data": "stok.stock"},
            {"data": "stok.stock_blmValidasi"},       
            {"data": "satuan.satuan"},                    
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
            url: base_url('gizi-input/tableMain'),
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
        $("#id").val(data.idb);
        $("#qty").val(data.qty);
        $("#qtylama").val(data.qty);
        $("#nama").val(data.nama);
        $("#gizibahan_id").val(data.gizibahan_id);
        getGizibahan(data.gizibahan_sub_id);
        getSupplier(data.supplier_id);
        $("#tgl_beli").val(data.tgl_beli);
        $("#pembayaran").val(data.pembayaran);
        $("#total_harga").val(data.total_harga);
        //$("#satuan").val(data.satuan);
        getSatuan(data.satuan_id);
        $("#harga").val(data.harga);
        $("#keterangan").val(data.keterangan);
    });



});




$('#gizibahan_sub_id').on('select2:select', function (e) {
    $('#nama').val(e.params.data.nama );
    $('#gizibahan_id').val(e.params.data.gizibahan_id);
});

$("#supplier_id").select2({
    placeholder: 'Pilih Supplier',
    
    allowClear: true,
    width: '100%',
    ajax: {
        url: base_url('reference/getSupplier'),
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

function getGizibahan(id) {
    if (id) {
        var gizibahan_sub_id = $('#gizibahan_sub_id');
        $.ajax({
            url: base_url('reference/getGizibahan'),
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
                gizibahan_sub_id.append(option).trigger('change');
            });

            gizibahan_sub_id.trigger({
                type: 'change.select2',
                params: {
                    data: data
                }
            });
        });
    }
}


function getSupplier(id) {
    if (id) {
        var supplier_id = $('#supplier_id');
        $.ajax({
            url: base_url('reference/getSupplier'),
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
                supplier_id.append(option).trigger('change');
            });

            // manually trigger the `select2:select` event
            supplier_id.trigger({
                type: 'change.select2',
                params: {
                    data: data
                }
            });
        });
    }
}

function getSatuan(id) {
    if (id) {
        var satuan_id = $('#satuan_id');
        $.ajax({
            url: base_url('reference/getBarangSatuan'),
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
                satuan_id.append(option).trigger('change');
            });

            // manually trigger the `select2:select` event
            satuan_id.trigger({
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


function deleteData(id,id2,qty) {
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
                url: base_url('gizi-input/deleteData'),
                data: {
                    "id": id,
                    "id2":id2,
                    "qty":qty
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
    $("#nama").val('');
    $("#qty").val('');
    $("#harga").val('');
    $("#gizibahan_sub_id").val(null).trigger('change');
    $("#supplier_id").val(null).trigger('change');
    $("#satuan").val(null).trigger('change');
    $("#pembayaran").val(null).trigger('change');
}



    

 

