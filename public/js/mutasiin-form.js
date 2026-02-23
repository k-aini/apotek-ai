$(function () {
    $(".btn-submit").click(function () {
        submitin();
    });

    SetAutoSelect2("reference/getUnit", $('#mbiUnit_hidden').val(), "mbiUnit");
    
    $("#mbiBrgId").select2({
        placeholder: 'Pilih Barang',
        dropdownParent: $("#form-modal"),
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getBarangperunit'),
            type: 'GET',
            dataType: 'json',
            delay: 500,
            data: function (params) {
                var query = {
                    q: params.term,
                    page: params.page || 1,
                    limit: 10, 
                    unitasl : $('#mbiAsalUnit').val()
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

    $('#mbiBrgId').on('select2:select', function (e) {
        $('#mbiBrgId_hidden').val(e.params.data.id);
        $('#mbiBrgNama').val(e.params.data.name);
        $('#mbiBrgKode').val(e.params.data.kdlm);
        $('#mbiBrgKodeMutasi').val(e.params.data.kode);
        $('#mbiAsalUnit').val(e.params.data.idunit);
        $('#mbiAsalUnitNama').val(e.params.data.nmunit);

        var idmutasi  = $('#mbiUnit_hidden').val();
        var tgl2      = new Date();
        var bln       = tgl2.getMonth() + 1;
        var tgl3      = tgl2.getDate();
        var thn       = tgl2.getFullYear();

        document.getElementById('mbiNoMutasi').value = idmutasi + '-' + bln + tgl3 + thn;
        // document.getElementById('mbiBrgKodeMutasi').value = e.params.data.kdlm + '-' + idmutasi;
        document.getElementById('mbiBrgKodeMutasi').value = e.params.data.kdlm;
    });

    $("#mbiUnit").select2({
        placeholder: 'Pilih Unit',
        dropdownParent: $("#form-modal"),
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getUnit'),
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

    $('#mbiUnit').on('select2:select', function (e) {
        $('#mbiUnit_hidden').val(e.params.data.id);
        $('#mbiUnitNama').val(e.params.data.name);
        
        $('#mbiUnit').prop('disabled', true);
    });

    $("#mbiAsalUnit_show").select2({
        placeholder: 'Pilih Unit',
        dropdownParent: $("#form-modal"),
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getUnit'),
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

    $('#mbiAsalUnit_show').on('select2:select', function (e) {
        $('#mbiAsalUnit').val(e.params.data.id);
        $('#mbiAsalUnitNama').val(e.params.data.name);
    });

    tableDetailIn = $('#tableDetailIn').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false,
            "targets": 1
        }],
        lengthMenu: [[3, 5, 7, 9, 10], [3, 5, 7, 9, 10]],
        columns: [
            {"data": "mbNoMutasi"},
            {"data": "mbBrgKodeMutasi"},
            {"data": "mbBrgNama"},
            {"data": "mbTanggalMutasi"},
            {"data": "mbAsalUnitNama"},
            {"data": "mbUnitNama"},
            {"data": "mbAlasanMutasi"},
            {"data": "btn"},
        ],
        order: [
            [0, "asc"],
        ],
        ajax: {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function () {
                if (tableDetailIn.hasOwnProperty('settings')) {
                    tableDetailIn.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('mutasiin/tableDetailIn'),
            data: function (d) {
                d.kdbrg = $("#mbiNoMutasi").val(),
                d.unit = $("#mbiAsalUnit").val()
            },
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });


    $('#tableDetailIn tfoot th').each(function () {
        var title = $('#tableDetailIn tfoot th').eq($(this).index()).text();
        if (title !== "ID") {
            $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
        } else {
            $(this).html('');
        }
    });
    // tableDetailIn.columns().every(function () {
    //     var that = this;
    //     $('input', this.footer()).on('keyup change', function (ev) {
    //         //if (ev.keyCode == 13) { //only on enter keypress (code 13)
    //         that
    //             .search(this.value)
    //             .draw();
    //         //}
    //     });
    // });

});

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

function submitin() {
    getMoney();
    $("#form_mutasiin").ajaxForm({
        type: "POST",
        url: $("#form_mutasiin").attr('action'),
        data: {
            "request": true
        },
        beforeSend: function (result) {
            disabled();
        },
        success: function (obj) {
            enabled();
                if (obj.metadata.code === 200) {
                    tableDetailIn.ajax.reload();
                    tableMain.ajax.reload();
                    $('#mbiBrgId').val('').trigger('change');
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

function deleteDataForm(id) {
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
                url: base_url('mutasiin/deleteData'),
                data: {
                    "id": id
                    , "stat": "delete"
                    , '_token': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (obj) {
                    if (obj.metadata.code === 200) {
                        // toastbs(obj.metadata.message, 'Berhasil', 'success');
                        tableDetailIn.ajax.reload();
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