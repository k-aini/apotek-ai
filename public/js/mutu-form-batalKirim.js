$(function () {


    $(".btn-refresh-detail").click(function () {
        tableBatalKirim.ajax.reload();
        tableMain.ajax.reload();
    });

    tableBatalKirim = $('#tableBatalKirim').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false,
            "targets": 2
        }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        columns: [
            {"data": "id"},
            {"data": "unit.nama"},
            {"data": "indikator.nama"},
            {
                "data": "bulan",
                "render": function (data, type, row) {
                    var monthNames = {
                        "01": "Januari", "02": "Februari", "03": "Maret", "04": "April",
                        "05": "Mei", "06": "Juni", "07": "Juli", "08": "Agustus",
                        "09": "September", "10": "Oktober", "11": "November", "12": "Desember"
                    };
                    var bulan = monthNames[data] || data;
                    return bulan + '-' + row.tahun;
                }
            },
            {
                "data": "tanggal",
                "render": function (data, type, row) {
                    if (data) {
                        return data.split(' ')[0]; 
                    }
                    return '';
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
                if (tableBatalKirim.hasOwnProperty('settings')) {
                    tableBatalKirim.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('indikator/tableBatalKirim'),
            data: function (d) {
                d.id= $("#id").val()
            },
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });

    $('#tableBatalKirim tfoot th').each(function () {
        var title = $('#tableBatalKirim tfoot th').eq($(this).index()).text();
        if (title !== "ID") {
            $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
        } else {
            $(this).html('');
        }
    });

    tableBatalKirim.columns().every(function () {
        var that = this;
        $('input', this.footer()).on('keyup change', function (ev) {
            //if (ev.keyCode == 13) { //only on enter keypress (code 13)
            that
                .search(this.value)
                .draw();
            //}
        });
    });

    $('#tableBatalKirim tbody').on('click', 'button.btn-delete-detail', function () {
        var data = tableBatalKirim.row($(this).parents('tr')).data();
        deleteDetail(data.id);
    });

});


// function deleteDetail(id) {
//     swal({
//         title: "Konfirmasi Batal kirim",
//         text: "Data yang Batal kirim, akan dikembalikan ke kepala unit!",
//         icon: "warning",
//         buttons: true,
//         dangerMode: true,
//     }).then((result) => {
//         if (result) {
//             $.ajax({
//                 type: "POST",
//                 url: base_url('indikator/batalKirimPdca'),
//                 data: {
//                     "id": id,
//                     "stat": "update",
//                     '_token': $('meta[name="csrf-token"]').attr('content')
//                 },
//                 success: function (obj) {
//                     if (obj.metadata.code === 200) {
//                         tableBatalKirim.ajax.reload();
//                         tableMain.ajax.reload();
//                         toastbs(obj.metadata.message, 'Berhasil', 'success');
//                     } else {
//                         toastbs(obj.metadata.message, 'Kesalahan', 'error');
//                     }
//                 },
//                 error: function (event, textStatus, errorThrown) {
//                     pharseError(event, errorThrown);
//                 }
//             });
//         }
//     });
// }


function batalKirimPdca(id, id2) {

    swal({
        title: "Konfirmasi Batal kirim",
                text: "Data yang Batal kirim, akan dikembalikan ke kepala unit!",
                icon: "warning",
                buttons: true,
                dangerMode: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('indikator/batalKirimPdca'),
                data: {

                    "id": id,
                    "id2": id2

                    , "stat": "validate"
                    , '_token': $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function (result) {
                    disabled();
                },
                success: function (obj) {
                    enabled();
                    if (obj.metadata.code === 200) {
                        toastbs(obj.metadata.message, 'Berhasil', 'success');
                        tableBatalKirim.ajax.reload();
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

