
$(function () {
    tableListBahanGizi = $('#tableListBahanGizi').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false,
            "targets": 1
        }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        columns: [

            { "data": "jenis_sub_id" },
            { "data": "jenis.jenis_nama" },
            { "data": "nama" },
            { "data": "ukuran" },
            { "data": "satuan" },
            { "data": "stock" },
            { "data": "stock_rusak" },
        ],
        order: [
            [0, "desc"],
        ],
        ajax: {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function () {
                if (tableListBahanGizi.hasOwnProperty('settings')) {
                    tableListBahanGizi.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('linen-pembelian/tableListLinen'),
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });

    $('#tableListBahanGizi tfoot th').each(function () {
        var title = $('#tableListBahanGizi tfoot th').eq($(this).index()).text();
        if (title !== "ID") {
            $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
        } else {
            $(this).html('');
        }
    });  
    tableListBahanGizi.columns().every(function () {
        var that = this;
        $('input', this.footer()).on('keyup change', function (ev) {
            //if (ev.keyCode == 13) { //only on enter keypress (code 13)
            that
                .search(this.value)
                .draw();
            //}
        });
    });


                tableListBahan = $('#tableListBahan').DataTable({
                    bProcessing: true,
                    bServerSide: true,
                    columnDefs: [{
                        "orderable": false,
                        "targets": 1
                    }],
                    lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
                    columns: [

                        { "data": "bahan_sub_id" },
                        { "data": "bahan.bahan_nama" },
                        { "data": "nama" },
                        { "data": "satuan" },
                        { "data": "stock" },
                        { "data": "stock_rusak" },
                        
                    ],
                    order: [
                        [0, "desc"],
                    ],
                    ajax: {
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        beforeSend: function () {
                            if (tableListBahan.hasOwnProperty('settings')) {
                                tableListBahan.settings()[0].jqXHR.abort();
                            }
                        },
                        url: base_url('linen-pembelian/tableListLinenBahan'),
                        method: 'POST'
                    },
                    sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
                    oLanguage: datatableLang
                });

                $('#tableListBahan tfoot th').each(function () {
                    var title = $('#tableListBahan tfoot th').eq($(this).index()).text();
                    if (title !== "ID") {
                        $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
                    } else {
                        $(this).html('');
                    }
                });  
                tableListBahan.columns().every(function () {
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




