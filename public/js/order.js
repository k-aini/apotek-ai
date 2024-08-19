
$(function () {
    $(".btn-refresh").click(function () {
        tableMain.ajax.reload();
    });

    tableMain = $('#tableMain').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false,
            "targets": 1
        }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        columns: [
            {
                "data": "last_updated",
                render: function (data, type, row) {
                    return moment(data).format('YYYY-MM-DD');
                }
            },
            {"data": "invoicenu"},
            {"data": "metodbayar"},
            {
                "data": "buktiupload",
                render: function (data, type, row) {
                    return '<img class="preview-image" src="data:image/png;base64,' + data + '" height="20"/>';
                }
            },    
            {"data": "btn"}
        ],
        order: [
            [0, "desc"],
        ],
        ajax: {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function () {
                if (tableMain.hasOwnProperty('settings')) {
                    tableMain.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('pesanmakanan/tableMain'),
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });


    $('#tableMain tfoot th').each(function () {
        var title = $('#tableMain tfoot th').eq($(this).index()).text();
        if (title !== "ID") {
            $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
        } else {
            $(this).html('');
        }
    });
    tableMain.columns().every(function () {
        var that = this;
        $('input', this.footer()).on('keyup change', function (ev) {
            //if (ev.keyCode == 13) { //only on enter keypress (code 13)
            that
                .search(this.value)
                .draw();
            //}
        });
    });

    $('#tableMain').on('click', 'img.preview-image', function () {
        var imageUrl = $(this).attr('src');
        $('#modal-image').attr('src', imageUrl);
        $('#form-modal-bukti-bayar').modal('show');
    });
});

function doneList(id) {
    swal({
        title: "Konfirmasi Penyelesaian Pesanan",
        text: "Data yang diselesaikan, tidak dapat dibatalkan!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('pesanmakanan/doneList'),
                data: {
                    "id": id
                    , "stat": "done"
                    , '_token': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (obj) {
                    if (obj.metadata.code === 200) {
                        toastbs(obj.metadata.message, 'Berhasil', 'success');
                        tableMain.ajax.reload();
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


function showList(id) {
    document.getElementById('cetakbut').style.display = '';
    $.ajax({
        type: "POST",
        url: base_url('pesanmakanan/getList'),
        data: {
            "id": id
            , "stat": "get"
            , '_token': $('meta[name="csrf-token"]').attr('content')
        },
        success: function (obj) {
            if (obj.metadata.code === 200) {
                var array = JSON.parse(obj.response.item);
                if ($.fn.DataTable.isDataTable('#tableList')) {
                    $('#tableList').DataTable().clear().destroy();
                    $('#nmpemesan').text('-');
                    $('#notelp').text('-');
                    $('#kmr').text('-');
                    $('#invoice').text('-');
                    $('#metod').text('-');
                }

                $('#nmpemesan').text(obj.response.namapasien);
                $('#notelp').text(obj.response.nomortelp);
                $('#kmr').text(obj.response.nomorruang);
                $('#invoice').text(obj.response.invoicenu);
                $('#metod').text(obj.response.metodbayar);

                $('#tableList').DataTable({
                    "paging": true,
                    "lengthMenu": [[2, 3, 5], [2, 3, 5]],
                    "data": array,
                    "columns": [
                        { "data": "nama" },
                        {
                            "data": "price",
                            "render": function (data, type, row) {
                                return 'Rp ' + data.toLocaleString('id-ID');
                            }
                        },
                        { "data": "quantity" },
                        { "data": "noteCheck",
                            "render": function (data, type, row) {
                                return data === '' ? '-' : data;
                            }
                         },
                        {
                            "data": null,
                            "render": function (data, type, row) {
                                var totalPrice = row.price * row.quantity;
                                return 'Rp ' + totalPrice.toLocaleString('id-ID');
                            },
                        }
                    ]
                });
                generateStruk();
    
            } else {
                toastbs(obj.metadata.message, 'Kesalahan', 'error');
            }
        },
        error: function (event, textStatus, errorThrown) {
            pharseError(event, errorThrown);
        }
    });
}

function generateStruk() {
    var namaPemesan = document.getElementById("nmpemesan").innerText.trim();
    var noTelp = document.getElementById("notelp").innerText.trim();
    var kamar = document.getElementById("kmr").innerText.trim();
    var invoice = document.getElementById("invoice").innerText.trim();
    
    var table = document.getElementById("tableList").getElementsByTagName('tbody')[0];
    var rows = table.getElementsByTagName('tr');

    var maxItemLength = 20; 
    var jumlahLength = 10; 
    var totalLength = 15; 
    var hargaSatuanLength = 11; 
    var totalKeseluruhan = 0;

    var strukContent = `
    ===========================================
                STRUK PEMESANAN
    ===========================================
    Nama Pemesan  : ${namaPemesan}
    Nomor Telpon  : ${noTelp}
    Kamar         : ${kamar}
    Invoice       : ${invoice}
    -------------------------------------------
    Item                      Jumlah      Total
    -------------------------------------------
    `;

    function splitItem(item, maxLength) {
        var lines = [];
        while (item.length > maxLength) {
            var part = item.substring(0, maxLength);
            var lastSpace = part.lastIndexOf(' ');
            if (lastSpace === -1) lastSpace = maxLength;
            lines.push(item.substring(0, lastSpace));
            item = item.substring(lastSpace + 1);
        }
        lines.push(item);
        return lines;
    }

    function cleanCurrency(value) {
        var cleanedValue = value.replace(/Rp\s*/g, '').replace(/\./g, '');
        return parseFloat(cleanedValue) || 0;
    }

    for (var i = 0; i < rows.length; i++) {
        var cols = rows[i].getElementsByTagName('td');
        var item = cols[0].innerText.trim();
        var jumlah = cols[2].innerText.trim();
        var hargaSatuanString = cols[1].innerText.trim();
        var totalString = cols[4].innerText.trim();
        
        var hargaSatuan = cleanCurrency(hargaSatuanString);
        var total = cleanCurrency(totalString);
        totalKeseluruhan += total;

        // Pisahkan item jika terlalu panjang
        var itemLines = splitItem(item, maxItemLength);

        // Tambahkan baris pertama dengan data item
        strukContent += `${itemLines[0].padEnd(maxItemLength)} ${jumlah.padStart(jumlahLength)} ${hargaSatuan.toLocaleString('id-ID').padStart(hargaSatuanLength)}\n`;
        strukContent += `${''.padEnd(maxItemLength)} ${''.padStart(jumlahLength)} ${total.toLocaleString('id-ID').padStart(totalLength)}\n`;

        // Tambahkan baris tambahan untuk item yang panjang
        for (var j = 1; j < itemLines.length; j++) {
            strukContent += `${itemLines[j].padEnd(maxItemLength)} ${''.padStart(jumlahLength + hargaSatuanLength + totalLength + 2)}\n`;
        }
    }

    var metodbayar = document.getElementById("metod").innerText.trim();

    // Tambahkan total keseluruhan dan metode pembayaran
    strukContent += `
    -------------------------------------------
    TOTAL : ${totalKeseluruhan.toLocaleString('id-ID').padStart(maxItemLength + totalLength)}
    ${metodbayar} : ${totalKeseluruhan.toLocaleString('id-ID').padStart(maxItemLength + totalLength)}
    ===========================================
                TERIMA KASIH
    ===========================================
    `;
 

    document.getElementById("strukContent").innerText = strukContent;
}

function cetakStruk() {
    var printContents = document.getElementById("strukContent").innerText;
    var originalContents = document.body.innerHTML;

    document.body.innerHTML = `<pre>${printContents}</pre>`;
    window.print();

    document.body.innerHTML = originalContents;
}

