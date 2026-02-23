$(function () {
    $(".btn-submit").click(function () {
        submit();
    });
    $(".btn-refresh-detail").click(function () {
        tableDetail.ajax.reload();
        tableMain.ajax.reload();
    });

    $("#NmBahan").select2({
        placeholder: 'Masukkan Bahan',
        allowClear: true,
        width: '100%',
        dropdownParent: $('#form-modal'),
        ajax: {
            url: base_url('reference/getBahanStok'), 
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
            cache: true
        },
        escapeMarkup: function (markup) {
            return markup;
        }
    });

    if(NmBahan){
        getNmBahan(NmBahan);
    }

    tableDetail = $('#tableDetail').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false,
            "targets": 2
        }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        columns: [
            {"data": "id"},
            {"data": "no_trans_in"},
            {"data": "nama"},
            {"data": "qty"},
            {"data": "satuan"},
            {"data": "total_harga"},
            {"data": "btn"}
        ],  
        order: [
            [0, "asc"],
        ],
        ajax: {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function () {
                if (tableDetail.hasOwnProperty('settings')) {
                    tableDetail.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('gizi-musnah/tableDetail'),
            data: function (d) {
                d.id = $("#id").val()
            },
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });

    $('#tableDetail tfoot th').each(function () {
        var title = $('#tableDetail tfoot th').eq($(this).index()).text();
        if (title !== "ID") {
            $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
        } else {
            $(this).html('');
        }
    });

    tableDetail.columns().every(function () {
        var that = this;
        $('input', this.footer()).on('keyup change', function (ev) {
            that
                .search(this.value)
                .draw();
        });
    });

    $('#tableDetail tbody').on('click', 'button.btn-edit-detail', function () {
        var data = tableDetail.row($(this).parents('tr')).data();
        $("#no_trans_mu").val(data.no_trans_mu);
        $("#qty").val(data.qty);
        $("#nama").val(data.nama);
        $("#satuan").val(data.satuan);
        $("#total_harga").val(data.total_harga);
    });

    $('#tableDetail tbody').on('click', 'button.btn-delete-detail', function () {
        var data = tableDetail.row($(this).parents('tr')).data();
        deleteDetail(data.id,data.qty,data.no_trans_in,data.gizibahan_sub_id);
    });
    
});

$('#NmBahan').on('select2:select', function (e) {
    $('#nama').val(e.params.data.nama);
    $('#satuan').val(e.params.data.satuan);
    $('#harga').val(e.params.data.harga);
    $('#stock').val(e.params.data.stock);
    $('#jenis').val(e.params.data.jenis);
    $('#gizibahan_sub_id').val(e.params.data.id);
    $('#gizibahan_id').val(e.params.data.gizibahan_id);
    $('#input_id').val(e.params.data.input_id);
   
    
});

function getNmBahan(id){
    if (id) {
        var NmBahan = $('#NmBahan');
        $.ajax({
            url: base_url('reference/getBahanStok'),
            type: 'GET',
            dataType: 'json',
            delay: 250,
            data: {
                id: id
            },
            beforeSend: function () {
 
            },
        }).then(function (data) {
 
            // create the option and append to Select2
            $.each(data.results, function (i, val) {
                var option = new Option(val.text, val.id, true, true);
                NmBahan.append(option).trigger('change');
            });
 
            // manually trigger the `select2:select` event
            NmBahan.trigger({
                type: 'change.select2',
                params: {
                    data: data
                }
            });
        });
    }
}

function submit() {
    getMoney();
    $("#form_add").ajaxForm({
        type: "POST",
        url: $("#form_add").attr('action'),
        data: {
            "request": true
        },
        beforeSend: function (result) {
            disabled();
        },
        success: function (obj) {
            enabled();
            if (obj.metadata.code === 200) {
                toastbs(obj.metadata.message, 'Berhasil', 'success');
                tableDetail.ajax.reload();
                $("#nama").val('');
                $("#qty").val('');
                //$('#form-modal').modal("hide");
            } else {
                toastbs(obj.metadata.message, 'Kesalahan', 'error');
            }
            setMoney();
        },
        error: function (event, textStatus, errorThrown) {
            enabled();
            setMoney();
            pharseError(event, errorThrown);
        }
    });
}

function total(val){ 
    var qty          = document.getElementById('qty').value;
    var harga        = document.getElementById('harga').value;

    document.getElementById('totalHrg').value = (qty*harga);
}

function deleteDetail(id,qty,no_trans_in,gizibahan_sub_id) {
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
                url: base_url('gizi-musnah/deleteSub'),
                data: {
                    "id"                : id,
                    "qty"               :qty,
                    "no_trans_in"       :no_trans_in,
                    "gizibahan_sub_id"  :gizibahan_sub_id
                    , "stat": "delete"
                    , '_token': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (obj) {
                    if (obj.metadata.code === 200) {
                        $(".btn-refresh-detail").click();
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