$(function () {
    $(".btn-submit").click(function () {
        submit();
    });
    $(".btn-refresh-detail").click(function () {
        tableDetail.ajax.reload();
        tableMain.ajax.reload();
    });

    $("#unit_id").change(function () {
        var unitId = $(this).val();
        if (unitId) {
            $('#NmBahan').prop('disabled', false);
        } else {
            $('#NmBahan').prop('disabled', true);
        }
    });


    $("#NmBahan").select2({
        placeholder: 'Masukkan Linen',
        allowClear: true,
        width: '100%',
        dropdownParent: $('#form-modal'),
        ajax: {
            url: base_url('reference/getLinenJenisStock2'), 
            type: 'GET',
            dataType: 'json',
            delay: 500,
            data: function (params) {
                var unitId = $('#unit_id').val();
                var query = {
                    q: params.term,
                    page: params.page || 1,
                    limit: 10,
                    unit_id: unitId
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
            {"data": "no_berita"},
            {"data": "nama"},
            {"data": "qty"},
            {"data": "ukuran"},
            {"data": "total_harga"},
            {"data": "image"},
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
            url: base_url('linen-musgan/tableDetail'),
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
        deleteDetail(data.id,data.qty,data.jenis_sub_id,data.unit_id);
    });
    
});

$('#NmBahan').on('select2:select', function (e) {
    $('#nama').val(e.params.data.nama);
    $('#ukuran').val(e.params.data.ukuran);
    $('#harga').val(e.params.data.harga);
    $('#stock').val(e.params.data.qty);
    $('#jenis_id').val(e.params.data.jenis_id);
    $('#jenis_sub_id').val(e.params.data.jenis_sub_id);
   
    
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
    // var qty = parseInt(document.getElementById('qty').value);
    // var stock = parseInt(document.getElementById('stock').value);

    // if (qty > stock) {
    //     alert("Jumlah melebihi stok yang tersedia!");
    //     return false;
    // }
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
function validateQty(input) {
    var qty = parseInt(input.value);
    var stock = parseInt(document.getElementById('stock').value);

    if (qty > stock) {
        alert("Jumlah melebihi stok yang tersedia!");
        input.value = stock;
    }
    total(input.value); 
}

function deleteDetail(id,qty,jenis_sub_id,unit_id) {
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
                url: base_url('linen-musgan/deleteSub'),
                data: {
                    "id"                : id,
                    "qty"               :qty,
                    "jenis_sub_id"      :jenis_sub_id,
                    "unit_id"           :unit_id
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