$(function () {
    $(".btn-submit").click(function () {
        submit();
    });

    $("#pinjIdListBrg").select2({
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

    $('#pinjIdListBrg').on('select2:select', function (e) {
        $('#pinjIdListBrg_hidden').val(e.params.data.id);
        $('#pinjKdBrgMutasi').val(e.params.data.kode);
        $('#pinjNmBarang').val(e.params.data.name);
        $('#pinjUnit').val(e.params.data.idunit);
        $('#pinjUnitNama').val(e.params.data.nmunit);
    });

    $("#pinjUnitTujuan").select2({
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

    $('#pinjUnitTujuan').on('select2:select', function (e) {
        $('#pinjUnitTujuan_hidden').val(e.params.data.id);
        $('#pinjUnitTujuanNama').val(e.params.data.name);
    });

    tableDetail = $('#tableDetail').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false,
            "targets": 1
        }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        columns: [
            {"data": "pinjKdBrgMutasi"},
            {"data": "pinjNmBarang"},
            {"data": "pinjUnitTujuanNama"},
            {"data": "pinjTanggal"},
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
            url: base_url('formpinjam/tableDetail'),
            data: function (d) {
                d.kdpj = $("#pinjKodePinjam").val()
            },
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });

});

function getkodepinjam(val){
    // console.log(val);
    var uni     = document.getElementById('pinjUnitTujuan').value;
    var una     = document.getElementById('pinjIdListBrg').value;
    var tgl2    = new Date(val);
    var bln     = tgl2.getMonth() + 1;
    var tgl3    = tgl2.getDate();
    var thn     = tgl2.getFullYear();
   
    document.getElementById('pinjKodePinjam').value = una + uni + '-' + tgl3 + bln + thn;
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
            "request": true,
        },
        beforeSend: function (result) {
            disabled();
        },
        success: function (obj) {
            enabled();
                if (obj.metadata.code === 200) {
                    toastbs(obj.metadata.message, 'Berhasil', 'success');
                    tableDetail.ajax.reload();
                    tableMain.ajax.reload();
                    $("#pinjIdListBrg").val('').trigger('change');
                    // $('#form-modal').modal("hide");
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

function validasiData(id) {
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
                url: base_url('inputaset/validasiData'),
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
                        tableValidasi.ajax.reload();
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