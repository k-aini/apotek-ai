$(function () {
    tableProses = $('#tableProses').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false,
            "targets": 1
        }],
        lengthMenu: [[5, 10, 15, 20, 25], [5, 10, 15, 20, 25]],
        columns: [
            {"data": "MRHNO_TRANSAKSI"},
            {"data": "MRHKD_PASIEN"},
            {"data": "NAMAPASIEN"},
            {"data": "MRHTGL_MASUK"},
            {"data": "btn"},  
        ],
        order: [
            [0, "desc"],
        ],
        ajax: {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function () {
                if (tableProses.hasOwnProperty('settings')) {
                    tableProses.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('dicomreader/tableProses'),
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });

    $('#tableProses tfoot th').each(function () {
        var title = $('#tableProses tfoot th').eq($(this).index()).text();
        if (title !== "ID") {
            $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
        } else {
            $(this).html('');
        }
    });

    
    tableProses.columns().every(function () {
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

function prosesdata(id) {
    var tabel       = document.getElementById("tableProses");
    var nrow        = tabel.rows.length;
    var id_trans    = '';
    var id_pasien   = '';
    var namapasien  = '';
    var tgl_masuk   = '';
    for(var i=1;i<nrow;i++){
        if(id == tabel.rows[i].cells[0].innerHTML){
            // console.log('oke masuk ke'+id);
            // id_trans    = tabel.rows[i].cells[0].innerHTML;
            id_pasien   = tabel.rows[i].cells[1].innerHTML;
            namapasien  = tabel.rows[i].cells[2].innerHTML;
            tgl_masuk   = tabel.rows[i].cells[3].innerHTML;
        }
    }
    swal({
        title: "Konfirmasi Proses",
        // text: "Data yang dihapus, tidak dapat dikembalikan!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('dicomreader/prosesData'),
                data: {
                    "id_trans": id
                    ,"id_pasien": id_pasien
                    ,"namapasien": namapasien
                    ,"tgl_masuk": tgl_masuk
                    , "stat": "proses"
                    , '_token': $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function (result) {
                    disabled();
                },
                success: function (obj) {
                    enabled();
                    if (obj.metadata.code === 200) {
                        $(".btn-refresh").click();
                        toastbs(obj.metadata.message, 'Berhasil', 'success');
                        tableProses.ajax.reload();
                        $('#form-modal').modal("hide");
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