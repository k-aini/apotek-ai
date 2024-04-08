
$(function () {
    tableValidasi = $('#tableValidasi').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false,
            "targets": 1
        }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        columns: [

            { "data": "id" },
            { "data": "jenisrapat.nama" },
            { "data": "ruangrapat.nama" },
            { "data": "tgl" },
            { "data": "jam_mulai" },
            { "data": "jam_selesai" },
            { "data": "pic" },
            { "data": "valueket" },
            { "data": "checkbox" }
        ],
        order: [
            [0, "asc"],
        ],
        ajax: {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function () {
                if (tableValidasi.hasOwnProperty('settings')) {
                    tableValidasi.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('bookingrapat/tableValidasi'),
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });

    $('#tableValidasi tfoot th').each(function () {
        var title = $('#tableValidasi tfoot th').eq($(this).index()).text();
        if (title !== "ID") {
            $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
        } else {
            $(this).html('');
        }
    });

    
    tableValidasi.columns().every(function () {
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


function validasiData(id) {

    swal({
        title: "Konfirmasi Validasi",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('bookingrapat/validasiData'),
                data: {

                    "id": id
                    , "stat": "validate"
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
                        tableValidasi.ajax.reload();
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

function tolakValidasi(id) {
    if($('#valueket'+id).val() == ''){
        toastbs('Harap diisi keterangan tolak sebelum klik tombol', 'Kesalahan', 'error');
    }else{

        swal({
            title: "Tolak Rapat",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((result) => {
            if (result) {
                $.ajax({
                    type: "POST",
                    url: base_url('bookingrapat/tolakValidasi'),
                    data: {

                        "id": id
                        , "ket" : $('#valueket'+id).val()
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
                            tableValidasi.ajax.reload();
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
}