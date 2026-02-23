$(function () {
    $(".btn-submit").click(function () {
        submit();
    });

    $("#brgJenis").select2({
        placeholder: 'Pilih Jenis',
        dropdownParent: $("#form-modal"),
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getJenis'), 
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

    if(brgJenis){
        getbrgJenis(brgJenis);
    }

    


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

   
    

    $("#brgSatuan").select2({
        placeholder: 'Pilih Satuan',
        dropdownParent: $("#form-modal"),
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getBarangSatuan'),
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

    $("#rak_id_edit").select2({
        placeholder: 'Pilih Rak',
        dropdownParent: $("#form-modal"),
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

    if(brgSatuan){
        getbrgSatuan(brgSatuan);
    }
    if(brgSupp){
        getbrgSupp(brgSupp);
    }
    if(rak_id_edit){
        getRak(rak_id_edit);
    }

 

});

if($('#editdata').val() == 1){
    SetAutoSelect2("reference/getJenisaset", $('#brgJenis_hidden').val(), "brgJenis");
    SetAutoSelect2("reference/getUnit", $('#brgUnit_hidden').val(), "brgUnit");
    SetAutoSelect2("reference/getSupplier", $('#brgSupp_hidden').val(), "brgSupp");
}


function addkodebrg(val){ 
    var kat     = document.getElementById('brgKat').value;
    var gol     = document.getElementById('brgGol').value;
    var jen     = document.getElementById('brgJenis').value;
    var uni     = document.getElementById('unitid').value;
    var tgl     = document.getElementById('brgTerima').value;

    var parts = tgl.split('-');
    var formattedTgl = parts[2] + '-' + parts[1] + '-' + parts[0];
    var tgl2 = new Date(formattedTgl);
    
    var bln = tgl2.getMonth() + 1;
    var tgl3 = tgl2.getDate();
    var thn = tgl2.getFullYear();


    var nma     = document.getElementById('brgNama').value.trim();;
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

    // console.log(tgl);
    // console.log(tgl2);
    // console.log(tgl3);
    document.getElementById('brgKode').value = has + '-' +kat + gol + jen + uni + '-' + tgl3 + bln + thn + '-' + val;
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

function getbrgJenis(id){
    if (id) {
        var icd9 = $('#brgJenis');
        $.ajax({
            url: base_url('reference/getJenis'),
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
                icd9.append(option).trigger('change');
            });
 
            // manually trigger the `select2:select` event
            icd9.trigger({
                type: 'change.select2',
                params: {
                    data: data
                }
            });
        });
    }
}

function getbrgSatuan(id){
    if (id) {
        var icd9 = $('#brgSatuan');
        $.ajax({
            url: base_url('reference/getBarangSatuan'),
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
                icd9.append(option).trigger('change');
            });
 
            // manually trigger the `select2:select` event
            icd9.trigger({
                type: 'change.select2',
                params: {
                    data: data
                }
            });
        });
    }
}

function getbrgSupp(id){
    if (id) {
        var icd9 = $('#brgSupp');
        $.ajax({
            url: base_url('reference/getSupplier'),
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
                icd9.append(option).trigger('change');
            });
 
            // manually trigger the `select2:select` event
            icd9.trigger({
                type: 'change.select2',
                params: {
                    data: data
                }
            });
        });
    }
}

function getRak(id){
    if (id) {
        var rak_id = $('#rak_id_edit');
        $.ajax({
            url: base_url('reference/getRak'),
            type: 'GET',
            dataType: 'json',
            delay: 250,
            data: {
                id: id
            },
            beforeSend: function () {
            },
        }).then(function (data) {
            $.each(data.results, function (i, val) {
                var option = new Option(val.text, val.id, true, true);
                rak_id.append(option).trigger('change');
            });
            rak_id.trigger({
                type: 'change.select2',
                params: {
                    data: data
                }
            });
        });
    }
}
