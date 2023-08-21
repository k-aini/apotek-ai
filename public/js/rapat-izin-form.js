
$(function () {
    tableIzin = $('#tableIzin').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false,
            "targets": 1
        }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        columns: [

            { "data": "id_user" },
            { "data": "user.name" },
            { "data": "group.name" },
            { "data": "rapat.tgl" },
            {
                "data": null,
                "render": function (data, type, row) {
                    return data.rapat.jam_mulai.substr(0, 5) + ' - ' + data.rapat.jam_selesai.substr(0, 5);
                }
            },
            { "data": "keterangan" },
            { "data": "suket2"   },
            { "data": "valueket"   },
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
                if (tableIzin.hasOwnProperty('settings')) {
                    tableIzin.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('bookingrapat/tableIzin'),
            data: function (d) {
                d.id_booking = $("#id_booking").val()
            },
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });

    $('#tableIzin tfoot th').each(function () {
        var title = $('#tableIzin tfoot th').eq($(this).index()).text();
        if (title !== "ID") {
            $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
        } else {
            $(this).html('');
        }
    });

    
    tableIzin.columns().every(function () {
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


function validasiIzin(id) {

    swal({
        title: "Konfirmasi Validasi",
        // text: "Data yang dihapus, tidak dapat dikembalikan!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('bookingrapat/validasiIzin'),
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
                        tableIzin.ajax.reload();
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

function tolakIzin(id) {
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
                    url: base_url('bookingrapat/tolakIzin'),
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
                            tableIzin.ajax.reload();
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

function suket(id) {
    swal({
        title: "Download surat izin",
        text: "Anda akan mendownload surat ijin peserta rapat",
        icon: "success",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            window.location.href = base_url('bookingrapat/suket/' + id);
        }
    });
}