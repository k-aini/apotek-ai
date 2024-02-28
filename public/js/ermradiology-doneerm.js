
$(function () {
    $(".btn-submit-out").click(function () {
        submit();
    });
    
    $("#nopermerm").select2({
        placeholder: 'Pilih Nomor Permintaan',
        dropdownParent: $("#form-modal"),
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getPermintaanERM'),
            type: 'GET',
            dataType: 'json',
            delay: 500,
            data: function (params) {
                var query = {
                    q: params.term,
                    page: params.page || 1,
                    limit: 10,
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

    $('#nopermerm').on('select2:select', function (e) {
        $('#nomerorder').val(e.params.data.id);
        $('#nopermermtrans').val(e.params.data.nama);
        $('#napas').val(e.params.data.namapas);
        $('#normpas').val(e.params.data.normpas);
        $('#tglperm').val(e.params.data.tglperm);
        $('#nobilling').val(e.params.data.nobilling);
        tableDoneERM.ajax.reload();
    });
  
    tableDoneERM = $('#tableDoneERM').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false,
            "targets": 1
        }],
        lengthMenu: [[3, 5, 7], [3, 5, 7]],
        columns: [
            {"data": "TRANS"},
            {"data": "KODE_PRODUK"},
            {"data": "PRODUK"},
            {"data": "status"},  
        ],
        order: [
            [2, "desc"],
        ],
        ajax: {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function () {
                if (tableDoneERM.hasOwnProperty('settings')) {
                    tableDoneERM.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('ermradiology/tableDoneERM'),
            data: function (d) {
              d.trans =  $('#nopermermtrans').val()
            },
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });
  
    $('#tableDoneERM tfoot th').each(function () {
        var title = $('#tableDoneERM tfoot th').eq($(this).index()).text();
        if (title !== "ID") {
            $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
        } else {
            $(this).html('');
        }
    });
  
    
    tableDoneERM.columns().every(function () {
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

function submit() {
    $("#form_donerm").ajaxForm({
        type: "POST",
        url: $("#form_donerm").attr('action'),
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
                $('#form-modal').modal("hide");
            } else {
                toastbs(obj.metadata.message, 'Kesalahan', 'error');
            }
        },
        error: function (event, textStatus, errorThrown) {
            enabled();
            pharseError(event, errorThrown);
        }
    });
}