$(function () {
    setInterval(function() {
        tableAbsen.ajax.reload();
    }, 5000);
    var id_booking = $('#id_booking').val();

    tableAbsen = $('#tableAbsen').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false, 
            "targets": 1
        }],
        lengthMenu: [[100], [100]],  
        columns: [
            {"data": "nama"},
            {"data": "group_nama"},  
            {"data": "jam_masuk1"},
            {"data": "jam_keluar1"},
            {"data": "signature"},
            {"data": "status"},
        ],
        order: [
            [0, "asc"],
        ],
        ajax: {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function () {
                if (tableAbsen.hasOwnProperty('settings')) {
                    tableAbsen.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('bookingrapat/tableAbsen/' + id_booking),
            method: 'POST'
            
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });

    $('#tableAbsen tfoot th').each(function () {
        var title = $('#tableAbsen tfoot th').eq($(this).index()).text();
        if (title !== "ID") {
            $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
        } else {
            $(this).html('');
        }
    });
    tableAbsen.columns().every(function () {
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