$(function () {
    $(".btn-submit").click(function () {
        submit();
    });
    
    if($('#unit_hidden').val() != ''){
        SetAutoSelect2("reference/getUnit", $('#unit_hidden').val(), "unit");
    }
    
    $("#unit").select2({
        placeholder: 'Masukkan Kode Unit',
        allowClear: true,
        width: '100%',
        dropdownParent: $('#form-modal'),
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

    if(unit){
        getUnit(unit); 
    }
});
if($('#editdata').val() == 1){
   
    SetAutoSelect2("reference/getUnit", $('#unit_hidden').val(), "unit");
   
}
function getUnit(id){
    if (id) {
        var unit = $('#unit');
        $.ajax({
            url: base_url('reference/getUnit'),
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
                unit.append(option).trigger('change');
            });
 
            // manually trigger the `select2:select` event
            unit.trigger({
                type: 'change.select2',
                params: {
                    data: data
                }
            });
        });
    }
}

$(function () {
    $(".btn-submit").click(function () {
        submit();
    });
});


function submit() {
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
        },
        error: function (event, textStatus, errorThrown) {
            enabled();
            pharseError(event, errorThrown);
        }
    });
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
