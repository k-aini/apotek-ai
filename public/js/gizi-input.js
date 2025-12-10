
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

    $("#gizibahan_sub_id2").select2({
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
    $(".btn-refresh").click(function () {
        tableMain.ajax.reload();
        tableMain2.ajax.reload();
    });

    $(".btn-submit-inputgizibahan").click(function () {
        submit();
    });
    $(".btn-submit-edit").click(function () {
        submitEdit();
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
       // console.log(data);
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
        $("#satuan_id").val(data.satuan);
        getSatuan(data.satuan.satuan);
        $("#harga").val(data.harga);
        $("#keterangan").val(data.keterangan);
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
                                {"data": "jenis.nama"},
                                {"data": "tgl_beli"},
                                {"data": "nama"},  
                                {"data": "qty"},       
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
                                    if (tableMain2.hasOwnProperty('settings')) {
                                        tableMain2.settings()[0].jqXHR.abort();
                                    }
                                },
                                url: base_url('gizi-input/tableMain2'),
                                method: 'POST'
                            },
                            sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
                            oLanguage: datatableLang
                        });


                        $('#tableMain2 tfoot th').each(function () {
                            var title = $('#tableMain tfoot th').eq($(this).index()).text();
                            if (title !== "ID") {
                                $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
                            } else {
                                $(this).html('');
                            }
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


                        $('#tableMain2 tbody').on('click', 'button.btn-edit', function () {

                            $('html, body').animate({
                                scrollTop: 0
                            }, 500);

                            var data = tableMain2.row($(this).parents('tr')).data();
                            //console.log(data.satuan.id);
                            $("#id2").val(data.idb);
                            $("#qty2").val(data.qty);
                            $("#qtylama2").val(data.qty);
                            $("#nama2").val(data.nama);
                            $("#gizibahan_id2").val(data.gizibahan_id);
                            getGizibahan2(data.gizibahan_sub_id);
                            getSupplier2(data.supplier_id);
                            $("#tgl_beli2").val(data.tgl_beli);
                            $("#pembayaran2").val(data.pembayaran);
                            $("#total_harga2").val(data.total_harga);
                            $("#satuan_id2").val(data.satuan);
                            getSatuan2(data.satuan.satuan);
                            $("#harga2").val(data.harga);
                            $("#keterangan2").val(data.keterangan);
                             $('#gizibahan_edit').val(data.gizibahan_sub_id);
                        });



});




$('#gizibahan_sub_id').on('select2:select', function (e) {
    $('#nama').val(e.params.data.nama );
    $('#gizibahan_id').val(e.params.data.gizibahan_id);
    $('#satuan_id').val(e.params.data.satuan);
});

$('#gizibahan_sub_id2').on('select2:select', function (e) {
    $('#nama2').val(e.params.data.nama );
    $('#gizibahan_id2').val(e.params.data.gizibahan_id);
    $('#gizibahan_edit').val(e.params.data.id);
    $('#satuan_id2').val(e.params.data.satuan);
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

$("#supplier_id2").select2({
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

// $("#satuan_id").select2({
//     placeholder: 'Pilih satuan',
    
//     allowClear: true,
//     width: '100%',
//     ajax: {
//         url: base_url('reference/getBarangSatuan'),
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

// $("#satuan_id2").select2({
//     placeholder: 'Pilih Satuan',
    
//     allowClear: true,
//     width: '100%',
//     ajax: {
//         url: base_url('reference/getBarangSatuan'),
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

function getGizibahan2(id) {
    if (id) {
        var gizibahan_sub_id = $('#gizibahan_sub_id2');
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


function getSupplier2(id) {
    if (id) {
        var supplier_id = $('#supplier_id2');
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

// function getSatuan2(id) {
//     if (id) {
//         console.log('test');
//         var satuan_id2 = $('#satuan_id2');
//         $.ajax({
//             url: base_url('reference/getBarangSatuan'),
//             type: 'GET',
//             dataType: 'json',
//             delay: 250,
//             data: {
//                 id: id
//             },
//             beforeSend: function () {

//             },
//         }).then(function (data) {

//             // create the option and append to Select2
//             $.each(data.results, function (i, val) {
//                 var option = new Option(val.text, val.id, true, true);
//                 satuan_id2.append(option).trigger('change');
//             });

//             // manually trigger the `select2:select` event
//             satuan_id2.trigger({
//                 type: 'change.select2',
//                 params: {
//                     data: data
//                 }
//             });
//         });
//     }
// }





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

function submitEdit() {
    getMoney();
    $("#form_edit").ajaxForm({
        type: "POST",
        url: $("#form_edit").attr('action'),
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

function deleteData2(id,id2,qty) {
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
                url: base_url('gizi-input/deleteData2'),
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

function deleteDataEdit(id,id2,qty) {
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
                url: base_url('gizi-input/deleteDataEdit'),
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


//-----------------------------------------
//tidak bisa input besok
        // $(document).ready(function () {
        //     $(".calendar").datepicker({
        //         dateFormat: "dd-mm-yyyy", 
        //         //: new Date(new Date().getFullYear(), 0, 1), 
        //         maxDate: new Date(new Date().getFullYear(), new Date().getMonth(), new Date().getDate()), 
        //         defaultDate: new Date(), 
        //         changeMonth: true, 
        //         changeYear: true  
        //     }).datepicker("setDate", new Date()); 
        // });


        $(document).ready(function () {
            $(".calendar").datepicker({
                dateFormat: "dd-mm-yyyy",  
                maxDate: new Date(new Date().getFullYear(), new Date().getMonth(), new Date().getDate()),  
                minDate: new Date(new Date().getFullYear(), new Date().getMonth(), new Date().getDate() - 11), 
                defaultDate: new Date(),  
                changeMonth: true,  
                changeYear: true  
            }).datepicker("setDate", new Date());  
        });
        
        
        






    

 

