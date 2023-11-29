$(function () {
    $(".btn-submit").click(function () {
        submit();
    });

    if($('#brgUnit_hidden').val() != ''){
        SetAutoSelect2("reference/getUnit", $('#brgUnit_hidden').val(), "brgUnit");
    }

    $("#brgJenis").select2({
        placeholder: 'Pilih Jenis',
        dropdownParent: $("#form-modal"),
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getJenisaset'),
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

    $('#brgJenis').on('select2:select', function (e) {
        $('#brgKat').val(e.params.data.kat);
        $('#brgGol').val(e.params.data.gol);
    });

    $("#brgUnit").select2({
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

    $('#brgUnit').on('select2:select', function (e) {
        $('#brgUnit_hidden').val(e.params.data.id);
        
        $('#brgUnit').prop('disabled', true);
    });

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

    tableDetail = $('#tableDetail').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false,
            "targets": 1
        }],
        lengthMenu: [[3, 5, 7, 9, 10], [3, 5, 7, 9, 10]],
        columns: [
            {"data": "brgKode"},
            {"data": "brgNama"},
            {"data": "brgMerk"},
            {"data": "brgTipe"},
            {"data": "brgSN"},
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
                if (tableDetail.hasOwnProperty('settings')) {
                    tableDetail.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('inputaset/tableDetail'),
            data: function (d) {
                d.kdbrg = $("#brgKode").val()
            },
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });

});

if($('#editdata').val() == 1){
    SetAutoSelect2("reference/getJenisaset", $('#brgJenis_hidden').val(), "brgJenis");
    SetAutoSelect2("reference/getSupplier", $('#brgSupp_hidden').val(), "brgSupp");
}

function addkodebrg(val){
    var kat     = document.getElementById('brgKat').value;
    var gol     = document.getElementById('brgGol').value;
    var jen     = document.getElementById('brgJenis').value;
    var uni     = document.getElementById('brgUnit').value;
    var tgl     = document.getElementById('brgTanggalTerima').value;
    var tgl2    = new Date(tgl);
    var bln     = tgl2.getMonth() + 1;
    var tgl3    = tgl2.getDate();
    var thn     = tgl2.getFullYear();
    var nma     = document.getElementById('brgNama').value;

    document.getElementById('brgKode').value = hasil + '-' + val;
    
    var kataArray = nma.split(" ");
    var has = "";

    if(kataArray.length === 1){
        has = nma.replace(/([AEIOU ])/gi, '');
        has = has.substring(0, 3);
    }
    else{
        if(/\d/.test(nma)){
            var karAngka = nma.match(/\d+/);
            if(karAngka[0].length < 3){
                for (var i = 0; i < kataArray.length; i++) {
                    if(i == 1){
                        if(karAngka[0].length == 1){
                            has += '0'+karAngka[0];
                        }
                        else{
                            has += karAngka[0];
                        }
                        break;
                    }
                    else{
                        has += kataArray[i][0];
                    }
                }
            }
            else{
                subAngka = karAngka[0].substring(karAngka[0].length - 2);
                for (var i = 0; i < kataArray.length; i++) {
                    if(i == 1){
                        has += subAngka;
                        break;
                    }
                    else{
                        has += kataArray[i][0];
                    }
                }
            }
        }
        else{
            for (var i = 0; i < kataArray.length; i++) {
                if (i < 3) {
                    if (kataArray[i][0] === ' ') {
                        break;
                    }
                    else{
                        has += kataArray[i][0];
                    }
                }
            }
        }
    }

    if (val.length >= 6) {
        var v = val.substring(val.length - 6);
    }
    else{
        if(val.length < 6){
            var v = "0".repeat(6 - val.length) + val;
        }
        else{
            var v = val;
        }
    }
    
    var hasil = '';
    for (var i = 0; i < 3; i++) {
        var rand    = Math.floor(Math.random() * (90 - 65 + 1)) + 65;
        hasil  += String.fromCharCode(rand);
    }
    document.getElementById('brgKode').value = has + '-' + tgl3 + bln + thn + '-' + v + '-' + hasil;
    // document.getElementById('brgKode').value = has + '-' + kat + gol + jen + uni + '-' + tgl3 + bln + thn + '-' + v;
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
            "hidden1": $('#brgUnit').val()
        },
        beforeSend: function (result) {
            disabled();
        },
        success: function (obj) {
            enabled();
                if (obj.metadata.code === 200) {
                    if($('#editdata').val() == 0){
                        tableDetail.ajax.reload();
                        $('#brgSN').val('').trigger('change');
                    }
                    else{
                        toastbs(obj.metadata.message, 'Berhasil', 'success');
                        tableMain.ajax.reload();
                        $('#form-modal').modal("hide");
                    }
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
                url: base_url('inputaset/deleteData'),
                data: {
                    "id": id
                    , "stat": "delete"
                    , '_token': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (obj) {
                    if (obj.metadata.code === 200) {
                        toastbs(obj.metadata.message, 'Berhasil', 'success');
                        tableDetail.ajax.reload();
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