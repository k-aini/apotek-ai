$(function () {
    $(".btn-submit").click(function () {
        submit();
    });



    $("#NmBahan").select2({
        placeholder: 'Masukkan Bahan',
        allowClear: true,
        width: '100%',
        dropdownParent: $('#form-modal'),
        ajax: {
            url: base_url('reference/getBahanStok'), 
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

    if(NmBahan){
        getNmBahan(NmBahan);
    }

    $("#unit_tujuan").select2({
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
});

$(document).ready(function () {
    
    $("#tujuan").on("change", function () {
        if ($(this).val() == 'UNIT') {
            $(".unit").show();
        } else {
            $(".unit").hide();
        }
    });
});


$('#NmBahan').on('select2:select', function (e) {
    $('#nama').val(e.params.data.nama);
    $('#satuan').val(e.params.data.satuan);
    $('#stock').val(e.params.data.stock);
    $('#gizibahan_sub_id').val(e.params.data.gizibahan_sub_id);
    $('#gizibahan_id').val(e.params.data.gizibahan_id);
    $('#id_in').val(e.params.data.id);
   
    
});

function getNmBahan(id){
    if (id) {
        var NmBahan = $('#NmBahan');
        $.ajax({
            url: base_url('reference/getBahanStok'),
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
                NmBahan.append(option).trigger('change');
            });
 
            // manually trigger the `select2:select` event
            NmBahan.trigger({
                type: 'change.select2',
                params: {
                    data: data
                }
            });
        });
    }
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
            setMoney();
            pharseError(event, errorThrown);
        }
    });
}

$(document).ready(function () {
    $(".calendar").datepicker({
        dateFormat: "dd-mm-yyyy",  
        maxDate: new Date(new Date().getFullYear(), new Date().getMonth(), new Date().getDate()),  
        minDate: new Date(new Date().getFullYear(), new Date().getMonth(), new Date().getDate() - 60), 
        defaultDate: new Date(),  
        changeMonth: true,  
        changeYear: true  
    }).datepicker("setDate", new Date());  
});

// //tidak bisa input besok
// $(document).ready(function () {
//     $(".calendar").datepicker({
//         dateFormat: "dd-mm-yyyy", 
//         //: new Date(new Date().getFullYear(), 0, 1), 
//         maxDate: new Date(new Date().getFullYear(), new Date().getMonth(), new Date().getDate()), 
//         defaultDate: new Date(), 
//         changeMonth: true, 
//         changeYear: true  
//     }).datepicker("setDate", new Date()); 
// });




