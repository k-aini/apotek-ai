$(function () {
    $(".btn-submit").click(function () {
        submit();
    });

    tableApproval = $('#tableApproval').DataTable({ 
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false,
            "targets": 1
        }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        columns: [
            {"data": "idMutasi"},
            {"data": "lbBrgNama"},
            {"data": "barang.brgMerk"},
            {"data": "barang.brgTipe"},
            {"data": "lbUnitNama"},
            {"data": "lbRuanganTempNama"},
            {"data": "checkbox"},
            {"data": "checkbox2"}
        ],
        order: [
            [0, "asc"],
        ],
        ajax: {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function () {
                if (tableApproval.hasOwnProperty('settings')) {
                    tableApproval.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('penempatanlogistik/tableApproval'),
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });


    $('#tableApproval tfoot th').each(function () {
        var title = $('#tableApproval tfoot th').eq($(this).index()).text();
        if (title !== "ID") {
            $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
        } else {
            $(this).html('');
        }
    });
    tableApproval.columns().every(function () {
        var that = this;
        $('input', this.footer()).on('keyup change', function (ev) {
            //if (ev.keyCode == 13) { //only on enter keypress (code 13)
            that
                .search(this.value)
                .draw();
            //}
        });
    });


    $("#lbUnit").select2({
        placeholder: 'Pilih Unit',
        dropdownParent: $("#form-modal"),
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getUnit/'),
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

    $('#lbUnit').on('select2:select', function (e) {
        $('#lbUnit_hidden').val(e.params.data.id);

        $('#lbUnit_hidden').prop('disabled', true);
    });

    $("#lbRuangan").select2({
        placeholder: 'Pilih Ruangan',
        dropdownParent: $("#form-modal"),
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getRuangan/'),
            type: 'GET',
            dataType: 'json',
            delay: 500,
            data: function (params) {
                var query = {
                    q: params.term,
                    r: $('#lbUnit_hidden').val(),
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

    $('#lbRuangan').on('select2:select', function (e) {
        $('#lbRuangan_hidden').val(e.params.data.id);
        $('#lbRuanganNama').val(e.params.data.nmunit);
    });

});

if($('#editdata').val() == 1){
    SetAutoSelect2("reference/getUnit/", $('#lbUnit_hidden').val(), "lbUnit");
    if($('#lbRuangan_hidden').val() != ''){
        SetAutoSelect2("reference/getRuangan/", $('#lbRuangan_hidden').val(), "ruangan");
    }
}

function SetAutoSelect2(url, idx, field){
    $.ajax({
        type: "GET",
        url: url,
        data: ({
          id: idx
        }),
        dataType: "json",
        success: function(data) {
            // console.log(data);
          if (data.results[0].id) {
            // Set selected
            var $newOption = $("<option selected='selected'></option>").val(data.results[0].id).text(data.results[0].text);
            $("#" + field).append($newOption).trigger('change');
          } else {
            $('#' + field).val(null).trigger('change');
          }
  
        }
      });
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
                tableMain.ajax.reload();
                $('#form-modal').modal("hide");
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
function addharga(val){ 
    var qtyawal     = document.getElementById('qty_hidden').value;
    var harga     = document.getElementById('harga_hidden').value;
    var qty     = document.getElementById('qty').value;

   
  

    //console.log(tgltest);
    document.getElementById('harga').value = ( harga/ qtyawal )* qty;
}