$(function () {
    $(".btn-submit").click(function () {
        submit();
    });

    $('#pegawai_id').on('change', function () {
        var nama = $("#pegawai_id option:selected").text();
        $('#name').val(nama);
    });

    $('#unit').on('select2:select', function (e) {
        $('#unit_name').val(e.params.data.name);
    });
    
    $("#unit").select2({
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

    $("#unitMutu").select2({
        placeholder: 'Pilih Unit Mutu',
        dropdownParent: $("#form-modal"),
        allowClear: true,
        width: '100%',
        multiple: true,
        ajax: {
            url: base_url('reference/getMutuUnit'),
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

    // if (typeof selectedUnitMutu !== 'undefined' && selectedUnitMutu.length > 0) {
    //     $.each(selectedUnitMutu, function(index, value) {
    //         var option = new Option(value, value, true, true);
    //         $('#unitMutu').append(option).trigger('change');
    //     });
    // }

    getUserGroup();
});

if($('#editable').val() == 1){
    SetAutoSelect2("reference/getUnit", $('#unit_hidden').val(), "unit");
    SetAutoSelect3("reference/getMutuUnit", $('#unitMutu_hidden').val(), "unitMutu");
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
function SetAutoSelect3(url, idx, field){
    $.ajax({
        type: "GET",
        url: url,
        data: ({
          q: idx.replace(/[\[\]"]/g, ''),
        }),
        beforeSend: function () {
            $('#' + field).val(null).trigger('change');
        },
        dataType: "json",
        success: function(data) {
            // console.log(data);
            if (data.total_count > 0) {
                // Set selected
                data.results.forEach(value => {
                    var $newOption = $("<option selected='selected'></option>").val(value.id).text(value.text);
                    $("#" + field).append($newOption).trigger('change');
                });
            } else {
                $('#' + field).val(null).trigger('change');
            }
        }
    });
}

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
                $('#form-modal').modal("hide");
                toastbs(obj.metadata.message, 'Berhasil', 'success');
                tableMain.ajax.reload();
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

function getUserGroup() {
    $.ajax({
        type: "POST",
        url: base_url('user/getUserGroup'),
        data: {
            "request": true
            , "_token": $('meta[name="csrf-token"]').attr('content')
        },
        beforeSend: function () {
            $('#group_id').html("");
        },
        success: function (obj) {
            $.each(obj.response, function (key, value) {
                $('#group_id')
                    .append($("<option></option>")
                        .attr("value", value.id)
                        .text(value.name));
                if (group_id) {
                    $('#group_id').val(group_id);
                }
            });
        },
        error: function (event, textStatus, errorThrown) {
            pharseError(event, errorThrown);
        }
    });
}