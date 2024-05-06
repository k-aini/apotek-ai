
$(function () {

    $("#tindakan_id").select2({
        placeholder: 'Masukkan Nama Tindakan',
        allowClear: true,
        width: 'resolve',
        ajax: {
            url: base_url('reference/getPpiTindakan'),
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

    $("#tindakan_id").on('change', function(){
        var selectedTindakanId = $(this).val();
    
        $.ajax({
            url: base_url('reference/getPpiTindakanSub'), 
            type: 'GET',
            dataType: 'json',
            data: {id: selectedTindakanId},
            success: function(response){
                $('#tindakan_sub_table_body').empty();
                $.each(response.results, function(index, item){
                    var newRow = '<tr>' +
                        '<td>' + item.jenis_nama + '</td>' +
                        '<td>' + item.tindakan_nama_sub + '</td>' +
                        '<td>' +
                            '<select class="form-select">' +
                                '<option value="100">Ya</option>' +
                                '<option value="0">Tidak</option>' +
                            '</select>' +
                        '</td>' +
                        '</tr>';
                    $('#tindakan_sub_table_body').append(newRow);
                });
            }
            
        });
    });


    $("#petugas").select2({
        placeholder: 'Masukkan Nama Petugas',
        allowClear: true,
        width: 'resolve',
        ajax: {
            url: base_url('reference/getPpiPetugas'),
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

    $('#petugas').on('select2:select', function (e) {
        $('#jabatan').val(e.params.data.jenis_pegawai );
        
    });

    
    

    $(".btn-refresh").click(function () {
        tableMain.ajax.reload();
    });
    $(".btn-refresh-bahan").click(function () {
        tableMain_bahan.ajax.reload();
    });

    $(".btn-submit-input-linen").click(function () {
        submit();
    });

    $(".btn-submit-input-bahan").click(function () {
        submitBahan();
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
            {"data": "jenis.jenis_nama"},   
            {"data": "nama"}, 
            {"data": "ukuran"},
            {"data": "qty"},     
            {"data": "stock.stock"},
            {"data": "stock.stock_blmValidasi"},       
            {"data": "satuan"},                    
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
            url: base_url('ppi/tableMain'),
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
        $("#id").val(data.no_trans);
        $("#qty").val(data.qty);
        $("#qtylama").val(data.qty);
        $("#ukuran").val(data.ukuran);
        $("#nama").val(data.nama);
        $("#jenis_id").val(data.jenis_id);
        $("#jenis_sub_id1").val(data.jenis_sub_id);
        getLinenJenis(data.jenis_sub_id);
        getSupplier(data.supplier_id);
        $("#tgl_beli").val(data.tgl_beli);
        $("#total_harga").val(data.total_harga);
        $("#harga").val(data.harga);
        $("#keterangan").val(data.keterangan);
    });


                // tableMain_bahan = $('#tableMain_bahan').DataTable({
                //     bProcessing: true,
                //     bServerSide: true,
                //     columnDefs: [{
                //         "orderable": false,
                //         "targets": 1
                //     }],
                //     lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
                //     columns: [  
                //         {"data": "bahan.bahan_nama"},   
                //         {"data": "nama"},      
                //         {"data": "stock.stock"},
                //         {"data": "qty"},
                //         {"data": "stock.stock_blmValidasi"},       
                //         {"data": "satuan"},                    
                //         {"data": "status"},
                //         {"data": "btn"}
                //     ],
                //     order: [
                //         [0, "asc"],
                //     ],
                //     ajax: {
                //         headers: {
                //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                //         },
                //         beforeSend: function () {
                //             if (tableMain_bahan.hasOwnProperty('settings')) {
                //                 tableMain_bahan.settings()[0].jqXHR.abort();
                //             }
                //         },
                //         url: base_url('linen-pembelian/tableMain_bahan'),
                //         method: 'POST'
                //     },
                //     sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
                //     oLanguage: datatableLang
                // });


                // $('#tableMain_bahan tfoot th').each(function () {
                //     var title = $('#tableMain_bahan tfoot th').eq($(this).index()).text();
                //     if (title !== "ID") {
                //         $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
                //     } else {
                //         $(this).html('');
                //     }
                // });
                // tableMain_bahan.columns().every(function () {
                //     var that = this;
                //     $('input', this.footer()).on('keyup change', function (ev) {
                //         //if (ev.keyCode == 13) { //only on enter keypress (code 13)
                //         that
                //             .search(this.value)
                //             .draw();
                //         //}
                //     });
                // });


                // $('#tableMain_bahan tbody').on('click', 'button.btn-edit', function () {

                //     $('html, body').animate({
                //         scrollTop: 0
                //     }, 500);

                //     var data = tableMain_bahan.row($(this).parents('tr')).data();
                //     console.log(data);
                //     $("#id2").val(data.no_trans);
                //     $("#qty_bahan").val(data.qty);
                //     $("#qtylama_bahan").val(data.qty);
                //     $("#nama_bahan").val(data.nama);
                //     $("#bahan_id").val(data.bahan_id);
                //     $("#satuan_bahan").val(data.satuan);
                //     $("#bahan_sub_id1").val(data.bahan_sub_id);
                //     getLinenBahan(data.bahan_sub_id);
                //     getSupplier_bahan(data.supplier_id);
                //     $("#tgl_beli_bahan").val(data.tgl_beli);
                //     $("#total_harga_bahan").val(data.total_harga);
                //     $("#harga_bahan").val(data.harga);
                //     $("#keterangan_bahan").val(data.keterangan);
                // });


});




$('#tindakan_id').on('select2:select', function (e) {
    $('#nama').val(e.params.data.nama );
});

// $('#bahan_sub_id').on('select2:select', function (e) {
//     $('#nama_bahan').val(e.params.data.nama );
//     $('#bahan_id').val(e.params.data.bahan_id);
//     $('#bahan_sub_id1').val(e.params.data.id);
// });



// $("#supplier_id_bahan").select2({
//     placeholder: 'Pilih Supplier',
    
//     allowClear: true,
//     width: '100%',
//     ajax: {
//         url: base_url('reference/getSupplier'),
//         type: 'GET',
//         dataType: 'json',
//         delay: 500,
//         data: function (params) {
//             var query = {
//                 q: params.term,
//                 page: params.page || 1,
//                 limit: 10
//             };
//             return query;
//         },
//         processResults: function (data, params) {
//             params.page = params.page || 1;
//             return {
//                 results: data.results,
//                 pagination: {
//                     more: (params.page * 10) < data.total_count
//                 }
//             };
//         },
//         cache: true
//     },
//     escapeMarkup: function (markup) {
//         return markup;
//     }
// });

function getLinenJenis(id) {
    if (id) {
        var jenis_sub_id = $('#jenis_sub_id');
        $.ajax({
            url: base_url('reference/getLinenJenis'),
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
                jenis_sub_id.append(option).trigger('change');
            });

            jenis_sub_id.trigger({
                type: 'change.select2',
                params: {
                    data: data
                }
            });
        });
    }
}

function getPpiTindakan(id) {
    if (id) {
        var bahan_sub_id = $('#bahan_sub_id');
        $.ajax({
            url: base_url('reference/tindakan_id'),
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
                bahan_sub_id.append(option).trigger('change');
            });

            bahan_sub_id.trigger({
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
                $("#id").val('');
                $("#keterangan").val('');
                $("#satuan").val('');
                $("#qty").val('');
                $("#qtylama").val('');
                $("#total_harga").val('');
                $("#harga").val('');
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

function submitBahan() {
    getMoney();
    $("#form_bahan").ajaxForm({
        type: "POST",
        url: $("#form_bahan").attr('action'),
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
                tableMain_bahan.ajax.reload();
                $("#id2").val('');
                $("#keterangan_bahan").val('');
                $("#satuan_bahan").val('');
                $("#qty_bahan").val('');
                $("#qtylama_bahan").val('');
                $("#total_harga_bahan").val('');
                $("#harga_bahan").val('');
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
                url: base_url('linen-pembelian/deleteData'),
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


function deleteDataBahan(id,id2,qty) {
    swal({
        title: "Konfirmasi Hapus Pembelian",
        text: "Data yang dihapus, tidak dapat dikembalikan!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('linen-pembelian/deleteDataBahan'),
                data: {
                    "id": id,
                    "id2":id2,
                    "qty":qty
                    , "stat": "delete"
                    , '_token': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (obj) {
                    if (obj.metadata.code === 200) {
                        tableMain_bahan.ajax.reload();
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



    

 

