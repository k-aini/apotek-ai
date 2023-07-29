$("#logistik_id").select2({
    placeholder: 'Masukkan Nomor/Nama Barang',
    allowClear: true,
    width: 'resolve',
    ajax: {
        url: base_url('reference/getLogistikformutasi'),
        type: 'GET',
        dataType: 'json',
        delay: 500,
        data: function (params) {
            var query = {
                q: params.term,
                page: params.page || 1,
                limit: 10
            };
            return query;
        },
        processResults: function (data, params) {
            params.page = params.page || 1;
            return {
                results: data.results,
                pagination: {
                    more: (params.page * 10) < data.total_count
                }
            };
        },
        cache: true,
    },
    escapeMarkup: function (markup) {
        return markup;
    },
});

$(function () {
    $(".btn-refresh").click(function () {
        tableMain.ajax.reload();
    });

    $(".btn-submit-registrasi").click(function () {
        submitRegistrasi();
    });

    tableMain = $('#tableMain').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false,
            "targets": 6
        }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        columns: [
            {"data": "tgl"},
            {"data": "permintaan_id"},
            {"data": "pic"},
            {"data": "nama"},
            {"data": "qty"},
            {"data": "spesifikasi"},
            {"data": "keterangan"}, 
            {"data": "btn"},
        ],
        order: [
            [0, "desc"],
            [1, "desc"],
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
            url: base_url('permintaanlogistik/tableMain'),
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


    $('#tableMain tbody').on('click', 'button.btn-edit', function () {
        var data = tableMain.row($(this).parents('tr')).data();
        console.log(data);
        getPasien(data.pasien_id);
        getPoli(data.poli_id);
        getDokter(data.pegawai_id);
        $("#id").val(data.id);
        $("#keluhan").val(data.keluhan);
    });
});

function clickedit(event){
    var title = event.target.getAttribute('data-title');
    var postId = event.target.getAttribute('data-post-id');
    var actionUrl = event.target.getAttribute('data-action-url');
    var target = event.target.getAttribute('data-bs-target');

    $('#form-modal').modal('show');
}

function deleteData(id) {
    swal({
        title: "Konfirmasi Hapus",
        text: "Data yang dihapus, tidak dapat dikembalikan!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('permintaanLogistik/deleteData'),
                data: {
                    "id": id
                    , "stat": "delete"
                    , '_token': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (obj) {
                    if (obj.metadata.code === 200) {
                        $(".btn-refresh").click();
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