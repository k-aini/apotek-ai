
$(function () {
    tabelUndangan = $('#tabelUndangan').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false,
            "targets": 1
        }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        columns: [

            { "data": "id_user" },
            { "data": "nama" },
            { "data": "no_tlpluar," },
            {
                "data": null,
                "render": function (data, type, row) {
                    return data.rapat.jam_mulai.substr(0, 5) + ' - ' + data.rapat.jam_selesai.substr(0, 5);
                }
            },
            { "data": "print" } 
        ],
        order: [
            [0, "asc"],
        ],
        ajax: {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function () {
                if (tabelUndangan.hasOwnProperty('settings')) {
                    tabelUndangan.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('bookingrapat/tableUndanganLuar'),
            data: function (d) {
                d.id_booking = $("#id_booking").val()
            },
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });

    $('#tabelUndangan tfoot th').each(function () {
        var title = $('#tabelUndangan tfoot th').eq($(this).index()).text();
        if (title !== "ID") {
            $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
        } else {
            $(this).html('');
        }
    });

    
    tabelUndangan.columns().every(function () {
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

function printQRLuar(id){
    $('#id_booking').val(id);
    document.getElementById('printQRLuar').click();
}

