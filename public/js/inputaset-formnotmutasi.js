$(function () {
    tableNotMutasi = $('#tableNotMutasi').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false,
            "targets": 1
        }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        columns: [
            {"data": "brgTanggalTerima"},
            {"data": "brgKode"},
            {"data": "brgNama"},
            {"data": "brgMerk"},
            {"data": "brgTipe"},
            {"data": "brgSN"},      
            {
                "data": "brgHarga",
                render: function (data, type, row) {
                    return numeral(data).format('0,0');
                },
                className: 'text-center'
            },
            {"data": "supplier.nama"},    
            {"data": "brgKet"},    
        ],
        order: [
            [0, "desc"],
        ],
        ajax: {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function () {
                if (tableNotMutasi.hasOwnProperty('settings')) {
                    tableNotMutasi.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('inputaset/tableNotMutasi'),
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });

    $('#tableNotMutasi tfoot th').each(function () {
        var title = $('#tableNotMutasi tfoot th').eq($(this).index()).text();
        if (title !== "ID") {
            $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
        } else {
            $(this).html('');
        }
    });

    
    tableNotMutasi.columns().every(function () {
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