
$(function () {
    $(".btn-refresh").click(function () {
        tableMain.ajax.reload();
    });

    $(".btn-submit-inputlogistik").click(function () {
        submitDepan();
    });
    $('.btn-rak').click(function() {
        var url = $(this).data('action-url');
        window.location.href = url;
    });


    tableMainRak = $('#tableMainRak').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false,
            "targets": 1
        }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        columns: [
            // {"data": "id"},
            {"data": "brgKode"}, 
            {"data": "brgTanggalTerima"},
            {"data": "brgNama"},
            {"data": "brgMerk"},
            {"data": "qty_sisa"}, 
            {
                "data": "NamaRak",
                "render": function(data, type, row) {
                    return `<select class="select-rak" data-id="${row.id}">
                        <option value="">Pilih Rak</option>
                    </select>`;
                }
            },       
            {"data": "image"}, 
            {
                "data": "simpan",
                "render": function(data, type, row) {
                    return `<button class="btn btn-success btn-sm simpan-rak" data-id="${row.id}">Simpan</button>`;
                }
            }
        ],
        order: [
            [0, "asc"],
        ],
        ajax: {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function () {
                if (tableMainRak.hasOwnProperty('settings')) {
                    tableMainRak.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('inputlogistik/tableMainRak'),
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang,
        drawCallback: function() {
            // Inisialisasi Select2 setelah render DataTable
            $('.select-rak').select2({
                placeholder: 'Pilih Rak',
                allowClear: true,
                width: '100%',
                ajax: {
                    url: base_url('reference/getRak'),
                    type: 'GET',
                    dataType: 'json',
                    delay: 500,
                    data: function (params) {
                        return {
                            q: params.term,
                            page: params.page || 1,
                            limit: 10
                        };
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
        }
    });


    $('#tableMainRak tfoot th').each(function () {
        var title = $('#tableMainRak tfoot th').eq($(this).index()).text();
        if (title !== "ID") {
            $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
        } else {
            $(this).html('');
        }
    });
    tableMainRak.columns().every(function () {
        var that = this;
        $('input', this.footer()).on('keyup change', function (ev) {
            that
                .search(this.value)
                .draw();
            
        });
    });


});

$(document).on('click', '.simpan-rak', function() {
    var id = $(this).data('id');
    var selectedRak = $(`select[data-id="${id}"]`).val();

    if (!selectedRak) {
        alert('Pilih rak terlebih dahulu');
        return;
    }

    $.ajax({
        url: base_url('inputlogistik/updateRak'),
        method: 'POST',
        data: {
            id: id,
            rak_id: selectedRak,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            if (response.success) {
                alert('Rak berhasil diperbarui');
                tableMainRak.ajax.reload(null, false); 
            } else {
                alert('Gagal memperbarui rak');
            }
        },
        error: function() {
            alert('Terjadi kesalahan');
        }
    });
});



$("#logistik_id").select2({
    placeholder: 'Masukkan Nomor/Nama Barang',
    allowClear: true,
    width: 'resolve',
    ajax: {
        url: base_url('reference/getLogistik'),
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
    templateResult: formatResultLogistik, 
    templateSelection: formatSelection
});


function clickedit(event){
    var title = event.target.getAttribute('data-title');
    var postId = event.target.getAttribute('data-post-id');
    var postId2 = event.target.getAttribute('data-post-id2');
    var actionUrl = event.target.getAttribute('data-action-url');
    var target = event.target.getAttribute('data-bs-target');

    $('#form-modal').modal('show');
}

function deleteData(id,id2) {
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
                url: base_url('inputlogistik/deleteData'),
                data: {
                    "id": id,
                    "id2":id2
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

$("#brgSupp").select2({
        placeholder: 'Pilih Supplier',
        dropdownParent: $("#form-modal"),
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getSupplier'),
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

    $("#supplier").select2({
        placeholder: 'Pilih Supplier',
        
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getSupplier'),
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


    $("#rak_id").select2({
        placeholder: 'Pilih Rak',
        
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getRak'),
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

    function submitDepan() {
        getMoney();
        $("#form_logistik").ajaxForm({
            type: "POST",
            url: $("#form_logistik").attr('action'),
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
                    tableMain.ajax.reload();
                } else {
                    toastbs(obj.metadata.message, 'Kesalahan', 'error');
                }
                setMoney();
            },
            error: function (event, textStatus, errorThrown) {
                enabled();
                pharseError(event, errorThrown);
            }
        });
    }

