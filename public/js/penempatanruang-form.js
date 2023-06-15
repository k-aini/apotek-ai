$(function () {
    $(".btn-submit").click(function () {
        submit();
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
        $('#lbRuanganNama').val(e.params.data.name);
    });

});

if($('#editdata').val() == 1){
    SetAutoSelect2("reference/getUnit/", $('#lbUnit_hidden').val(), "lbUnit");
    SetAutoSelect2("reference/getRuangan/", $('#lbRuangan_hidden').val(), "lbRuangan");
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
    
    var kataArray = nma.split(" ");
    var has = "";

    if(kataArray.length === 1){
        has = nma.replace(/([AEIOU])/gi, '');
        has = has.substring(0, 3);
    }
    else{
        for (var i = 0; i < kataArray.length; i++) {
            if (i < 3) {
                has += kataArray[i][0];
            }
        }
    }
   
    document.getElementById('brgKode').value = has + '-' + kat + gol + jen + uni + '-' + tgl3 + bln + thn + '-' + val;
}

function SetAutoSelect2(url, idx, field){
    $.ajax({
        type: "GET",
        url: url,
        data: ({
          q: idx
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