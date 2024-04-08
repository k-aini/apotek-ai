$(function () {
    $(".btn-submit").click(function () {
        submit();
    });

    tableImage = $('#tableImage').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false,
            "targets": 1
        }],
        lengthMenu: [[5, 10, 15], [5, 10, 15]],
        columns: [
            {"data": "dicoPasId"},
            {"data": "dicoPasNm"},
            {"data": "dicoPasTglLahir"},
            {"data": "dicoPasTglStudy"},
            {"data": "dicoStudyNm"},
            {"data": "btn"},
        ],
        order: [
            [3, "desc"],
        ],
        ajax: {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function () {
                if (tableImage.hasOwnProperty('settings')) {
                    tableImage.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('dicomreader/tableImage'),
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });


    $('#tableImage tfoot th').each(function () {
        var title = $('#tableImage tfoot th').eq($(this).index()).text();
        if (title !== "ID") {
            $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
        } else {
            $(this).html('');
        }
    });
    tableImage.columns().every(function () {
        var that = this;
        $('input', this.footer()).on('keyup change', function (ev) {
            //if (ev.keyCode == 13) { //only on enter keypress (code 13)
            that
                .search(this.value)
                .draw();
            //}
        });
    });

});