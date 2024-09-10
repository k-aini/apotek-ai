$(function () {
    toggleDenum();

    $(".btn-submit").click(function () {
        submit();
    });
    $("#kepala").select2({
        placeholder: 'Masukkan Petugas',
        allowClear: true,
        width: 'resolve',
        dropdownParent: $('#form_kirim'),
        ajax: {
            url: base_url('reference/getUser'),
            type: 'GET',
            dataType: 'json',
            delay: 500,
            data: function (params) { 
                var query = {
                    q: params.term,
                    unit_id: $('#unit_id').val(),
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
            cache: true,
        },
        escapeMarkup: function (markup) {
            return markup;
        }, 
        templateSelection: formatSelection
    });
    
  
});

function submit() {
    $("#form_kirim").ajaxForm({
        type: "POST",
        url: $("#form_kirim").attr('action'),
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













    

 

