$(function () {
    $(".btn-submit").click(function () {
        submit();
    });
    

    // $(".btn-submit-bahan").click(function () {
    //     submitBahan();
    // });

    // $(".btn-submit-formula").click(function () {
    //     submitFormula();
    // });

    $(".btn-refresh-detail").click(function () {
        tableDetail.ajax.reload();
        tableMain.ajax.reload();
    });

    // $(".btn-refresh-detail-bahan").click(function () {
    //     tableDetailBahan.ajax.reload();
    //     tableMainBahan.ajax.reload();
    // });

    // $(".btn-refresh-detail-formula").click(function () {
    //     tableDetailFormula.ajax.reload();
    //     tableMainFormula.ajax.reload();
    // });

    tableDetail = $('#tableDetail').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false, 
            "targets": 2
        }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        columns: [
            {"data": "kode_sub"},
            {"data": "linenJenis_kode"},
            {"data": "jenis.jenis_nama"},
            {"data": "jenis_nama_sub"},
            {"data": "ukuran"},    
            {"data": "keterangan"},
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
                if (tableDetail.hasOwnProperty('settings')) {
                    tableDetail.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('linenJenis/tableDetail'),
            data: function (d) {
                d.id = $("#jenis_id").val()
            },
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });

    $('#tableDetail tfoot th').each(function () {
        var title = $('#tableDetail tfoot th').eq($(this).index()).text();
        if (title !== "ID") {
            $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
        } else {
            $(this).html('');
        }
    });

    tableDetail.columns().every(function () {
        var that = this;
        $('input', this.footer()).on('keyup change', function (ev) {
            //if (ev.keyCode == 13) { //only on enter keypress (code 13)
            that
                .search(this.value)
                .draw();
            //}
        });
    });

    $('#tableDetail tbody').on('click', 'button.btn-edit-detail', function () {
        var data = tableDetail.row($(this).parents('tr')).data();
        $("#id").val(data.id);
        $("#jenis_nama_sub").val(data.jenis_nama_sub);
        $("#ukuran").val(data.ukuran);
        $("#keterangan").val(data.keterangan);
        if (data.aktif == 1) {
            $("#stat").val('Aktif');
        } else {
            $("#stat").val('Tidak Aktif');
        }
        scrollModalToTop();
    });


    $('#tableDetail tbody').on('click', 'button.btn-delete-detail', function () {
        var data = tableDetail.row($(this).parents('tr')).data();
        deleteDetail(data.id);
    });
//table master bahan
//             tableDetailBahan = $('#tableDetailBahan').DataTable({
//                 bProcessing: true,
//                 bServerSide: true,
//                 columnDefs: [{
//                     "orderable": false, 
//                     "targets": 2
//                 }],
//                 lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
//                 columns: [
//                     {"data": "kode_sub"},
//                     {"data": "linenBahan_kode"},
//                     {"data": "jenis.bahan_nama"},
//                     {"data": "bahan_nama_sub"},
//                     {"data": "keterangan"},
//                     {"data": "status"},
//                     {"data": "btn"}
//                 ],  
//                 order: [
//                     [0, "asc"],
//                 ],
//                 ajax: {
//                     headers: {
//                         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//                     },
//                     beforeSend: function () {
//                         if (tableDetailBahan.hasOwnProperty('settings')) {
//                             tableDetailBahan.settings()[0].jqXHR.abort();
//                         }
//                     },
//                     url: base_url('linenJenis/tableDetailBahan'),
//                     data: function (d) {
//                         d.id = $("#bahan_id").val()
//                     },
//                     method: 'POST'
//                 },
//                 sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
//                 oLanguage: datatableLang
//             });

//             $('#tableDetailBahan tfoot th').each(function () {
//                 var title = $('#tableDetailBahan tfoot th').eq($(this).index()).text();
//                 if (title !== "ID") {
//                     $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
//                 } else {
//                     $(this).html('');
//                 }
//             });

//             tableDetailBahan.columns().every(function () {
//                 var that = this;
//                 $('input', this.footer()).on('keyup change', function (ev) {
//                     //if (ev.keyCode == 13) { //only on enter keypress (code 13)
//                     that
//                         .search(this.value)
//                         .draw();
//                     //}
//                 });
//             });

//             $('#tableDetailBahan tbody').on('click', 'button.btn-edit-detail-bahan', function () {
//                 var data = tableDetailBahan.row($(this).parents('tr')).data();
//                 $("#id").val(data.id);
//                 $("#bahan_nama_sub").val(data.bahan_nama_sub);
//                 $("#ukuran").val(data.ukuran);
//                 $("#keterangan").val(data.keterangan);
//                 if (data.aktif == 1) {
//                     $("#stat").val('Aktif');
//                 } else {
//                     $("#stat").val('Tidak Aktif');
//                 }
//                 scrollModalToTop();
//             });


//             $('#tableDetailBahan tbody').on('click', 'button.btn-delete-detail-bahan', function () {
//                 var data = tableDetailBahan.row($(this).parents('tr')).data();
//                 deleteDetailBahan(data.id);
//             });
// //table master bahan

//     tableDetailFormula = $('#tableDetailFormula').DataTable({
//         bProcessing: true,
//         bServerSide: true,
//         columnDefs: [{
//             "orderable": false, 
//             "targets": 2
//         }],
//         lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
//         columns: [
//             {"data": "kode_sub"},
//             {"data": "linenFormula_kode"},
//             {"data": "jenis.formula_nama"},
//             {"data": "bahan_nama"},
//             {"data": "keterangan"},
//             {"data": "status"},
//             {"data": "btn"}
//         ],  
//         order: [
//             [0, "asc"],
//         ],
//         ajax: {
//             headers: {
//                 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//             },
//             beforeSend: function () {
//                 if (tableDetailFormula.hasOwnProperty('settings')) {
//                     tableDetailFormula.settings()[0].jqXHR.abort();
//                 }
//             },
//             url: base_url('linenJenis/tableDetailFormula'),
//             data: function (d) {
//                 d.id = $("#formula_id").val()
//             },
//             method: 'POST'
//         },
//         sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
//         oLanguage: datatableLang
//     });

//     $('#tableDetailFormula tfoot th').each(function () {
//         var title = $('#tableDetailFormula tfoot th').eq($(this).index()).text();
//         if (title !== "ID") {
//             $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
//         } else {
//             $(this).html('');
//         }
//     });

//     tableDetailFormula.columns().every(function () {
//         var that = this;
//         $('input', this.footer()).on('keyup change', function (ev) {
//             //if (ev.keyCode == 13) { //only on enter keypress (code 13)
//             that
//                 .search(this.value)
//                 .draw();
//             //}
//         });
//     });

//     $('#tableDetailFormula tbody').on('click', 'button.btn-edit-detail-formula', function () {
//         var data = tableDetailFormula.row($(this).parents('tr')).data();
//         $("#id").val(data.id);
//         $("#takaran").val(data.takaran);
//         $("#keterangan").val(data.keterangan);
//         getLinenBahan(data.bahan_id);
//         if (data.aktif == 1) {
//             $("#stat").val('Aktif');
//         } else {
//             $("#stat").val('Tidak Aktif');
//         }
//         scrollModalToTop();
//     });


//     $('#tableDetailFormula tbody').on('click', 'button.btn-delete-detail-formula', function () {
//         var data = tableDetailFormula.row($(this).parents('tr')).data();
//         deleteDetailFormula(data.id);
//     });

   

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
                tableDetail.ajax.reload();
                $("#id").val('');
                $("#ukuran").val('');
                $("#keterangan").val('');
                $("#stat").val('Aktif');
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

// function submitBahan() {
//     $("#form_bahan").ajaxForm({
//         type: "POST",
//         url: $("#form_bahan").attr('action'),
//         data: {
//             "request": true
//         },
//         beforeSend: function (result) {
//             disabled();
//         },
//         success: function (obj) {
//             enabled();
//             if (obj.metadata.code === 200) {
//                 toastbs(obj.metadata.message, 'Berhasil', 'success');
//                 tableDetailBahan.ajax.reload();
//                 $("#id").val('');
//                 $("#keterangan").val('');
//                 $("#stat").val('Aktif');
//             } else {
//                 toastbs(obj.metadata.message, 'Kesalahan', 'error');
//             }
//         },
//         error: function (event, textStatus, errorThrown) {
//             enabled();
//             pharseError(event, errorThrown);
//         }
//     });
// }

// function submitFormula() {
//     $("#form_formula").ajaxForm({
//         type: "POST",
//         url: $("#form_formula").attr('action'),
//         data: {
//             "request": true
//         },
//         beforeSend: function (result) {
//             disabled();
//         },
//         success: function (obj) {
//             enabled();
//             if (obj.metadata.code === 200) {
//                 toastbs(obj.metadata.message, 'Berhasil', 'success');
//                 tableDetailFormula.ajax.reload();
//                 $("#id").val('');
//                 $("#keterangan").val('');
//                 $("#satuan").val('');
//                 $("#takaran").val('');
//                 $("#stat").val('Aktif');
//             } else {
//                 toastbs(obj.metadata.message, 'Kesalahan', 'error');
//             }
//         },
//         error: function (event, textStatus, errorThrown) {
//             enabled();
//             pharseError(event, errorThrown);
//         }
//     });
// }



function deleteDetail(id) {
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
                url: base_url('linenJenis/deleteSubMenu'),
                data: {
                    "id": id
                    , "stat": "delete"
                    , '_token': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (obj) {
                    if (obj.metadata.code === 200) {
                        $(".btn-refresh").click();
                        tableDetail.ajax.reload();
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

// function deleteDetailBahan(id) {
//     swal({
//         title: "Konfirmasi Hapus",
//         text: "Data yang dihapus, tidak dapat dikembalikan!",
//         icon: "warning",
//         buttons: true,
//         dangerMode: true,
//     }).then((result) => {
//         if (result) {
//             $.ajax({
//                 type: "POST",
//                 url: base_url('linenJenis/deleteSubBahan'),
//                 data: {
//                     "id": id
//                     , "stat": "delete"
//                     , '_token': $('meta[name="csrf-token"]').attr('content')
//                 },
//                 success: function (obj) {
//                     if (obj.metadata.code === 200) {
//                         $(".btn-refresh").click();
//                         tableDetailBahan.ajax.reload();
//                         toastbs(obj.metadata.message, 'Berhasil', 'success');
//                     } else {
//                         toastbs(obj.metadata.message, 'Kesalahan', 'error');
//                     }
//                 },
//                 error: function (event, textStatus, errorThrown) {
//                     pharseError(event, errorThrown);
//                 }
//             });
//         }
//     });
// }

// function deleteDetailFormula(id) {
//     swal({
//         title: "Konfirmasi Hapus",
//         text: "Data yang dihapus, tidak dapat dikembalikan!",
//         icon: "warning",
//         buttons: true,
//         dangerMode: true,
//     }).then((result) => {
//         if (result) {
//             $.ajax({
//                 type: "POST",
//                 url: base_url('linenJenis/deleteSubFormula'),
//                 data: {
//                     "id": id
//                     , "stat": "delete"
//                     , '_token': $('meta[name="csrf-token"]').attr('content')
//                 },
//                 success: function (obj) {
//                     if (obj.metadata.code === 200) {
//                         $(".btn-refresh").click();
//                         tableDetailFormula.ajax.reload();
//                         toastbs(obj.metadata.message, 'Berhasil', 'success');
//                     } else {
//                         toastbs(obj.metadata.message, 'Kesalahan', 'error');
//                     }
//                 },
//                 error: function (event, textStatus, errorThrown) {
//                     pharseError(event, errorThrown);
//                 }
//             });
//         }
//     });
// }

function scrollModalToTop() {
    var modal = $('#form_add');
    modal.scrollTop(0);
}

// $("#bahan_id").select2({
//     placeholder: 'Masukkan Nomor/Nama Barang',
//     allowClear: true,
//     width: 'resolve',
//     dropdownParent: $('#form-modal'),
//     ajax: {
//         url: base_url('reference/getLinenBahan'),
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
//         cache: true,
//     },
//     escapeMarkup: function (markup) {
//         return markup;
//     },
//     templateSelection: formatSelection
// }).on('select2:select', function (e) {
//     var selectedData = e.params.data;
//     $("#bahan_nama").val(selectedData.nama);
//     $("#bahan_id1").val(selectedData.id);
//     $("#bahan_id").val(selectedData.id);
// });


// function getLinenBahan(id) {
//     if (id) {
//         var bahan_id = $('#bahan_id');
//         // bahan_id.empty();
//         $.ajax({
//             url: base_url('reference/getLinenBahan'),
//             type: 'GET',
//             dataType: 'json',
//             delay: 250,
//             data: {
//                 id: id
//             },
//             beforeSend: function () {

//             },
//         }).then(function (data) {

//             $.each(data.results, function (i, val) {
//                 var option = new Option(val.text, val.id, true, true);
//                 bahan_id.append(option).trigger('change');
//             });

//             bahan_id.trigger({
//                 type: 'change.select2',
//                 params: {
//                     data: data
//                 }
//             });
//         });
//     }
// }
