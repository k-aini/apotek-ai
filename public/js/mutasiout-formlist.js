$(function () {
    tableListBarang = $('#tableListBarang').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false,
            "targets": 1
        }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        columns: [
            {"data": "lbBrgKodeMutasi"},
            {"data": "lbBrgNama"},
            {"data": "brgTipe"},
            {"data": "brgSN"},
            {"data": "brgTanggalTerima"},
            {"data": "lbUnitNama"},
            {"data": "ruangan"},
            {"data": "btn"},
        ],
        order: [
            [0, "asc"],
        ],
        ajax: {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function () {
                if (tableListBarang.hasOwnProperty('settings')) {
                    tableListBarang.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('mutasiout/tableListBarang'),
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });


    $('#tableListBarang tfoot th').each(function () {
        var title = $('#tableListBarang tfoot th').eq($(this).index()).text();
        if (title !== "ID") {
            $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
        } else {
            $(this).html('');
        }
    });
    tableListBarang.columns().every(function () {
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

function printQR(id){
    $('#idbarang').val(id);
    document.getElementById('printqr').click();
}