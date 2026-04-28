
$(function () {
    tableListRak = $('#tableListRak').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false,
            "targets": [5, 6]
        }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        columns: [
            { "data": "brgKode" },
            { "data": "brgNama" },
            { "data": "brgMerk" },
            { "data": "qty_sisa" },
            { "data": "NamaRak" },
            {
                "data": "rak_id",
                "render": function(data, type, row) {
                    return `<select class="select-pindah-rak" data-kode="${row.brgKode}" data-rak="${row.rak_id}" style="width:100%;"></select>`;
                }
            },
            {
                "data": null,
                "render": function(data, type, row) {
                    return `<button type="button" class="btn btn-success btn-sm btn-pindah-rak" data-kode="${row.brgKode}" data-rak="${row.rak_id}">Pindah</button>`;
                }
            }
        ],
        order: [
            [2, "desc"],
        ],
        ajax: {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function () {
                if (tableListRak.hasOwnProperty('settings')) {
                    tableListRak.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('inputlogistik/tableListRak'),
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang,
        drawCallback: function() {
            $('.select-pindah-rak').select2({
                placeholder: 'Pilih Rak Baru',
                allowClear: true,
                width: '100%',
                dropdownParent: $('#form-modal'),
                ajax: {
                    url: base_url('reference/getRak'),
                    type: 'GET',
                    dataType: 'json',
                    delay: 500,
                    data: function(params) {
                        return { q: params.term, page: params.page || 1, limit: 10 };
                    },
                    processResults: function(data, params) {
                        params.page = params.page || 1;
                        return {
                            results: data.results,
                            pagination: { more: (params.page * 10) < data.total_count }
                        };
                    },
                    cache: true
                },
                escapeMarkup: function(markup) { return markup; }
            });
        }
    });

    $('#tableListRak tfoot th').each(function () {
        var title = $('#tableListRak tfoot th').eq($(this).index()).text();
        if (title !== "ID") {
            $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
        } else {
            $(this).html('');
        }
    });
    tableListRak.columns().every(function () {
        var that = this;
        $('input', this.footer()).on('keyup change', function (ev) {
            that.search(this.value).draw();
        });
    });
});

$(document).on('click', '.btn-pindah-rak', function() {
    var brgKode = $(this).data('kode');
    var oldRakId = $(this).data('rak');
    var newRakId = $(`.select-pindah-rak[data-kode="${brgKode}"][data-rak="${oldRakId}"]`).val();

    if (!newRakId) {
        toastbs('Pilih rak tujuan terlebih dahulu', 'Peringatan', 'warning');
        return;
    }

    if (newRakId == oldRakId) {
        toastbs('Rak tujuan sama dengan rak saat ini', 'Peringatan', 'warning');
        return;
    }

    $.ajax({
        url: base_url('inputlogistik/pindahRak'),
        method: 'POST',
        data: {
            brg_kode: brgKode,
            old_rak_id: oldRakId,
            new_rak_id: newRakId,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            if (response.metadata.code === 200) {
                toastbs(response.metadata.message, 'Berhasil', 'success');
                tableListRak.ajax.reload(null, false);
            } else {
                toastbs(response.metadata.message, 'Kesalahan', 'error');
            }
        },
        error: function(event) {
            pharseError(event, '');
        }
    });
});


