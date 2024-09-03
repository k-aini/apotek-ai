
$(function () {

    $("#gizimenu_id").select2({
        placeholder: 'Masukkan nama Menu',
        allowClear: true,
        width: 'resolve',
        ajax: {
            url: base_url('reference/getGiziMenu'),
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


    $(".btn-refresh").click(function () {
        tableMain.ajax.reload();
        tableMain2.ajax.reload();
    });

    $(".btn-submit-tester").click(function () {
        submittester();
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
            {"data": "id"},
            {"data": "nama_menu"},
            {"data": "boga_nama"},
            {"data": "tanggal"},  
            {"data": "created_by"},
            {"data": "keterangan"},  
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
            url: base_url('gizi-tester/tableMain'),
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });

    tableMain2 = $('#tableMain2').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false,
            "targets": 1
        }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        columns: [  
            {"data": "id"},
            {"data": "nama_menu"},
            {"data": "tester_nama"},
            {"data": "boga.boga_nama"},
            {"data": "tgl_tester"},  
            {"data": "penilaian"},
            {"data": "note"},  
            {"data": "btn"}
        ],
        order: [
            [3, "asc"],
        ],
        ajax: {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function () {
                if (tableMain2.hasOwnProperty('settings')) {
                    tableMain2.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('gizi-tester/tableMain2'),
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
    $('#tableMain2 tfoot th').each(function () {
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
    tableMain2.columns().every(function () {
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
        getgetGiziMenu(data.gizibahan_sub_id);
        getBoga(data.boga_id);
        $("#tgl_beli").val(data.tgl_beli);
        $("#pembayaran").val(data.pembayaran);
        //$("#satuan").val(data.satuan);
        getSatuan(data.satuan_id);
        $("#harga").val(data.harga);
        $("#keterangan").val(data.keterangan);
    });


    $(".btn-refresh-detail").click(function () {
        tableDetail.ajax.reload();
        tableMain.ajax.reload();
    });


 



});




$('#gizimenu_id').on('select2:select', function (e) {
    $('#nama').val(e.params.data.nama );
});
$('#boga_id').on('select2:select', function (e) {
    $('#boga_nama').val(e.params.data.nama );
});

$("#boga_id").select2({
    placeholder: 'Pilih Boga',
    
    allowClear: true,
    width: '100%',
    ajax: {
        url: base_url('reference/getBoga'),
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

function getGiziMenu(id) {
    if (id) {
        var gizimenu_id = $('#gizimenu_id');
        $.ajax({
            url: base_url('reference/getGiziMenu'),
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
                gizimenu_id.append(option).trigger('change');
            });

            gizimenu_id.trigger({
                type: 'change.select2',
                params: {
                    data: data
                }
            });
        });
    }
}


function getBoga(id) {
    if (id) {
        var boga_id = $('#boga_id');
        $.ajax({
            url: base_url('reference/getBoga'),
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
                boga_id.append(option).trigger('change');
            });

            boga_id.trigger({
                type: 'change.select2',
                params: {
                    data: data
                }
            });
        });
    }
}

function getTester(id) {
    if (id) {
        var boga_id = $('#nama_tester');
        $.ajax({
            url: base_url('reference/getPegawai'),
            type: 'GET',
            dataType: 'json',
            delay: 250,
            data: {
                id: id
            },
            beforeSend: function () {

            },
        }).then(function (data) {
            boga_id.empty(); 
            $.each(data.results, function (i, val) {
                var option = new Option(val.text, val.id, true, true);
                boga_id.append(option).trigger('change');
            });

            boga_id.trigger({
                type: 'change.select2',
                params: {
                    data: data
                }
            });
        });
    }
}

$('#nama_tester').select2({
    multiple: true
});

$("#nama_tester").select2({
    placeholder: 'Pilih tester',
    allowClear: true,
    width: '100%',
    multiple: true, 
    ajax: {
        url: base_url('reference/getPegawai'),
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




function submittester() {
    getMoney();
    $("#form_tester").ajaxForm({
        type: "POST",
        url: $("#form_tester").attr('action'),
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
                tableMain2.ajax.reload();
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
                url: base_url('gizi-tester/deleteData'),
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
    $("#nama").val('');
    $("#qty").val('');
    $("#harga").val('');
    $("#gizibahan_sub_id").val(null).trigger('change');
    $("#supplier_id").val(null).trigger('change');
    $("#satuan").val(null).trigger('change');
    $("#pembayaran").val(null).trigger('change');
}

    

 

