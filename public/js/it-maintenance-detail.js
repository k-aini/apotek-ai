// $(function () {
    
//     tableDetailMaintenance = $('#tableDetailMaintenance').DataTable({
//         bProcessing: true,
//         bServerSide: true,
//         columnDefs: [{
//             "orderable": false, 
//             "targets": 2
//         }],
//         lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
//         columns: [
//             {"data": "detail_pengecekan"},
//             {"data": "ket"},
//         ],  
        
//         order: [
//             [0, "asc"],
//         ],
//         ajax: {
//             headers: {
//                 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//             },
//             beforeSend: function () {
//                 if (tableDetailMaintenance.hasOwnProperty('settings')) {
//                     tableDetailMaintenance.settings()[0].jqXHR.abort();
//                 }
//             },
//             url: base_url('maintenace/tableDetailMaintenance'),
//             data: function (d) {
//                 d.maintenance_id = $("#id").val()
//                 //d.nama = $("#nama").val()
//             },
//             method: 'POST'
//         },
//         sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
//         oLanguage: datatableLang
//     });

//     $('#tableDetailMaintenance tfoot th').each(function () {
//         var title = $('#tableDetailMaintenance tfoot th').eq($(this).index()).text();
//         if (title !== "ID") {
//             $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
//         } else {
//             $(this).html('');
//         }
//     });

//     tableDetailMaintenance.columns().every(function () {
//         var that = this;
//         $('input', this.footer()).on('keyup change', function (ev) {
//             //if (ev.keyCode == 13) { //only on enter keypress (code 13)
//             that
//                 .search(this.value)
//                 .draw();
//             //}
//         });
//     });

    

// });


$(function () {


    tableDetail = $('#tableDetail').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false,
            "targets": 2
        }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        columns: [
            {"data": "id"},
            {"data": "nama"},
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
            url: base_url('gizibahan/tableDetail'),
            data: function (d) {
                d.gizibahan_id = $("#gizibahan_id").val()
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
        $("#kode").val(data.kode);
    });

    $('#tableDetail tbody').on('click', 'button.btn-delete-detail', function () {
        var data = tableDetail.row($(this).parents('tr')).data();
        deleteDetail(data.id);
    });

});





