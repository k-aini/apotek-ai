$(function () {
    tableLabel = $('#tableLabel').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false,
            "targets": 1
        }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        columns: [
            {"data": "NOTRANS"},
            {"data": "NORM"},
            {"data": "NAMAPASIEN"},
            {
                "data": "TGLTRANS",
                render: function (data, type, row) {
                    return moment(data).format('YYYY-MM-DD');
                }
            }
        ],
        order: [
            [3, "desc"],
        ],
        ajax: {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function () {
                if (tableLabel.hasOwnProperty('settings')) {
                    tableLabel.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('explorer/tableLabel'),
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });


    $('#tableLabel tfoot th').each(function () {
        var title = $('#tableLabel tfoot th').eq($(this).index()).text();
        if (title !== "ID") {
            $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
        } else {
            $(this).html('');
        }
    });

    tableLabel.columns().every(function () {
        var that = this;
        $('input', this.footer()).on('keyup change', function (ev) {
            //if (ev.keyCode == 13) { //only on enter keypress (code 13)
            that
                .search(this.value)
                .draw();
            //}
        });
    });

    $('#tableLabel tbody').on('click', 'tr', function() {
        var tr = $(this);
        var row = tableLabel.row(tr);

        if (row.child.isShown()) {
            row.child.hide();
            tr.removeClass('shown');
        } else {
            detail(row.data()).then(function(childRowHtml) {
                row.child(childRowHtml).show();
                tr.addClass('shown');
            }).catch(function(error) {
                console.log("Error loading detail:", error);
            });
        }
    });
});

function detail(d) {
    return new Promise(function(resolve, reject) {
        $.ajax({
            type: "POST",
            url: base_url('explorer/getDetailLabel'),
            data: {
                "id": d.NOTRANS,
                "stat": "get",
                '_token': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (obj) {
                if (obj.metadata.code === 200) {
                    var htmlContent = '';
                    htmlContent += '<table cellpadding="5" cellspacing="0" border="0" style="padding-left:50px;">' +
                                        '<thead>'+
                                            '<td>No</td>'+
                                            '<td>Produk ID</td>'+
                                            '<td>Produk Name</td>'+
                                            '<td>Transaction Number</td>'+
                                            '<td>Action</td>'+
                                        '</thead>';
                                    for (var i = 0; i < obj.response.length; i++) {
                                        htmlContent += '<tr>' +
                                                            '<td>'+ (i + 1) +'</td>' +
                                                            '<td>' + obj.response[i].FDTKD_PRODUK + '</td>' +
                                                            '<td>' + obj.response[i].FDTKDPRODUKN + '</td>' +
                                                            '<td>' + obj.response[i].FDTNO_TRANSAKSI + ' (' + obj.response[i].FDTNOMER + ')</td>' +
                                                            '<td style="margin-left:5px">'+
                                                                '<a href="'+base_url('explorer/printLabel1/'+obj.response[i].FDTNO_TRANSAKSI+'/'+obj.response[i].FDTNOMER)+'" class="btn btn-pill btn-primary" target="_blank"><i class="icofont icofont-printer"></i></a>'+
                                                                '<a href="'+base_url('explorer/printLabel2/'+obj.response[i].FDTNO_TRANSAKSI+'/'+obj.response[i].FDTNOMER)+'" class="btn btn-pill btn-secondary" target="_blank"><i class="icofont icofont-printer"></i></a>'+
                                                                '<a href="'+base_url('explorer/printLabel3/'+obj.response[i].FDTNO_TRANSAKSI+'/'+obj.response[i].FDTNOMER)+'" class="btn btn-pill btn-success" target="_blank"><i class="icofont icofont-printer"></i></a>'+
                                                            '</td>' +
                                                        '</tr>' ;
                                    }
                     htmlContent += '</table>';
                    resolve(htmlContent);
                } else {
                    toastbs(obj.metadata.message, 'Kesalahan', 'error');
                    reject("Error: " + obj.metadata.message);
                }
            },
            error: function (event, textStatus, errorThrown) {
                pharseError(event, errorThrown);
                reject("AJAX Error: " + textStatus);
            }
        });
    });
}
