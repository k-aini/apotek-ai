$(function () {
    tableHapusBarang = $('#tableHapusBarang').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false,
            "targets": 1
        }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        columns: [
            {"data": "brgTanggalTerima"},
            {"data": "lbBrgKode"},
            {"data": "lbBrgNama"},
            {"data": "brgMerk"},
            {"data": "brgTipe"},
            {"data": "brgSN"},    
            {"data": "lbUnitNama"},   
            {"data": "lbRuanganNama"},    
            {
                "data": "brgHarga",
                render: function (data, type, row) {
                    return numeral(data).format('0,0');
                },
                className: 'text-center'
            },
            {"data": "nama"},    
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
                if (tableHapusBarang.hasOwnProperty('settings')) {
                    tableHapusBarang.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('mutasiin/tableHapusBarang'),
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });


    $('#tableHapusBarang tfoot th').each(function () {
        var title = $('#tableHapusBarang tfoot th').eq($(this).index()).text();
        if (title !== "ID") {
            $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
        } else {
            $(this).html('');
        }
    });
    tableHapusBarang.columns().every(function () {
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

function HapusData(kode){
    swal({
        title: "Konfirmasi Hapus",
        text: "Data yang dihapus, tidak dapat dikembalikan!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            swal({
                title: "Peringatan Terakhir",
                text: "Apakah Anda benar-benar yakin ingin menghapus data ini?",
                icon: "warning",
                buttons: ["Tidak", "Ya, Hapus!"],
                dangerMode: true,
            }).then((finalResult) => {
                if (finalResult) {
                    $.ajax({
                        type: "POST",
                        url: base_url('mutasiin/hapusBarang'),
                        data: {
                            "kode": kode,
                            "stat": "delete",
                            '_token': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (obj) {
                            if (obj.metadata.code === 200) {
                                tableHapusBarang.ajax.reload();
                                toastbs(obj.metadata.message, 'Berhasil', 'success');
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
    });
}