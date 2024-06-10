$(function () {
    $(".btn-refresh").click(function () {
        window.location.reload(); 
    });

    // setInterval(function() {
    //     window.location.reload(); 
    // }, 120000);  

    tableMain = $('#tableMain').DataTable({
        "paging": true,
        lengthMenu: [[10, 25, 50, 100, 1000], [10, 25, 50, 100, 1000]],
        order: [
            [4, "desc"],
            [10, "desc"],
        ],
        // bProcessing: true,
        // bServerSide: true,
        // columnDefs: [{
        //     "orderable": false,
        //     "targets": 1
        // }],
        // lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        // columns: [
        //     {
        //         "data": "study.PatientMainDicomTags.PatientBirthDate",
        //         render: function (data, type, row) {
        //             if (data === '') {
        //                 return '-';
        //             } else {
        //                 return moment(data).format('YYYY-MM-DD');
        //             }
        //         }
        //     },
        //     {"data": "study.PatientMainDicomTags.PatientName"},
        //     {"data": "study.PatientMainDicomTags.PatientID"},
        //     {
        //         "data": "study.MainDicomTags.StudyDescription",
        //         render: function (data, type, row) {
        //             if (!data) {
        //                 if (row.series && row.series.length > 0 && row.series[0].MainDicomTags && row.series[0].MainDicomTags.Manufacturer) {
        //                     return row.series[0].MainDicomTags.Manufacturer;
        //                 } else {
        //                     return "Data tidak tersedia";
        //                 }
        //             } else {
        //                 return data;
        //             }
        //         }
        //     },
        //     {
        //         "data": "study.MainDicomTags.StudyDate",
        //         render: function (data, type, row) {
        //             return moment(data).format('YYYY-MM-DD');
        //         }
        //     },
        //     {
        //         "data": "series.MainDicomTags.Modality",
        //         render: function (data, type, row) {
        //             if (row.series && row.series.length > 0) {
        //                 return row.series[0].MainDicomTags.Modality;
        //             } else {
        //                 return "";
        //             }
        //         }
        //     },
        //     {"data": "study.MainDicomTags.AccessionNumber"},
        //     {
        //         "data": "series.MainDicomTags.Series",
        //         render: function (data, type, row) {
        //             if (row.series && row.series.length > 0) {
        //                 return row.series.length;
        //             } else {
        //                 return 0;
        //             }
        //         }
        //     },
        //     {"data": "btn"},
        //     {"data": "cetak"},
        //     {
        //         "data": "study.MainDicomTags.StudyTime",
        //         "visible": false
        //     }
        // ],
        // "rowId": "study.ID",
        // order: [
        //     [4, "desc"],
        //     [10, "desc"],
        // ],
        // ajax: {
        //     headers: {
        //         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        //     },
        //     beforeSend: function () {
        //         if (tableMain.hasOwnProperty('settings')) {
        //             tableMain.settings()[0].jqXHR.abort();
        //         }
        //     },
        //     url: base_url('explorer/tableMain'),
        //     method: 'POST'
        // },
        // sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        // oLanguage: datatableLang
    });
  
    // $('#tableMain tfoot th').each(function () {
    //     var title = $('#tableMain tfoot th').eq($(this).index()).text();
    //     if (title !== "ID") {
    //         $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
    //     } 
    //     else {
    //         $(this).html('');
    //     }
    // });

    // tableMain.columns().every(function () {
    //     var that = this;
    //     $('input', this.footer()).on('keyup change', function (ev) {
    //         //if (ev.keyCode == 13) { //only on enter keypress (code 13)
    //         that
    //             .search(this.value)
    //             .draw();
    //         //}
    //     });
    // });
});

function printERM(id){
    $('#idRad').val(id);
    document.getElementById('printqr').click();
}
