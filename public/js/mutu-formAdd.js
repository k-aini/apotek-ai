
$(function () {
    

    $('#nama_unit').select2({
        multiple: true
    });
    
    $(".btn-submit").click(function () {
        submit();
    });
    
    $('#nama_unit').select2({
        placeholder: 'Pilih Unit',
        allowClear: true,
        width: '100%',
        multiple: true,
        dropdownParent: $('#form-modal'),
        ajax: {
            url: base_url('reference/getUnitMutu'),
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
        }
    });
   
    if (typeof selectedUnits !== 'undefined' && selectedUnits.length > 0) {
            $.each(selectedUnits, function(index, value) {
                var option = new Option(value, value, true, true);
                $('#nama_unit').append(option).trigger('change');
            });
        }

    // if (typeof selectedUnits !== 'undefined' && selectedUnits.length > 0) {
    //     $.each(selectedUnits, function(index, value) {
    //         var option = new Option(value, value, true, true);
    //         $('#nama_unit').append(option).trigger('change');
    //     });
    // }
});
    
        // $("#nama_unit").select2({
        //     placeholder: 'Pilih Unit',
        //     allowClear: true,
        //     width: '100%',
        //     multiple: true,
        //     dropdownParent: $('#form-modal'),
        //     ajax: {
        //         url: base_url('reference/getUnitMutu'),
        //         type: 'GET',
        //         dataType: 'json',
        //         delay: 500,
        //         data: function (params) {
        //             var query = {
        //                 q: params.term,
        //                 page: params.page || 1,
        //                 limit: 10
        //             };
        //             return query;
        //         },
        //         processResults: function (data, params) {
        //             params.page = params.page || 1;
        //             return {
        //                 results: data.results,
        //                 pagination: {
        //                     more: (params.page * 10) < data.total_count
        //                 }
        //             };
        //         },
        //         cache: true
        //     },
        //     escapeMarkup: function (markup) {
        //         return markup;
        //     }
        // });




function submit() {
    $("#form_baru").ajaxForm({
        type: "POST",
        url: $("#form_baru").attr('action'),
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
                $('#form-form_baru').modal("hide");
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



