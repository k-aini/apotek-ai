$(function () {
    $(".btn-submit").click(function () {
        submit();
    });

    $('#id_jenis_rapat').on('change', function () {
        var nama = $("#id_jenis_rapat option:selected").text();
        $('#name').val(nama);
    });
    

    

    // $("#jenis_rapat").select2({
    //     placeholder: 'Pilih Jenis Rapat',
    //     dropdownParent: $("#form-modal"),
    //     allowClear: true,
    //     width: '100%',
    //     ajax: {
    //         url: base_url('reference/getJenisRapat/'),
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

    // $('#jenis_rapat').on('select2:select', function (e) {
    //     $('#id_jenis_rapat').val(e.params.data.id);
    // });
    
    


    $("#nama_ruangan").select2({
        placeholder: 'Pilih Jenis Rapat',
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

    $('#nama_ruangan').on('select2:select', function (e) {
        $('#id_ruangan').val(e.params.data.id);
    });    

});

if($('#editdata').val() == 1){
    SetAutoSelect2("reference/getRuangan/", $('#id_ruangan').val(), "jenis_rapat");
    SetAutoSelect2("reference/getJenisRapat/", $('#id_jenis_rapat').val(), "nama_ruangan");
}

function clickedit(event){
    var title = event.target.getAttribute('data-title');
    var postId = event.target.getAttribute('data-post-id');
    var actionUrl = event.target.getAttribute('data-action-url');
    var target = event.target.getAttribute('data-bs-target');
    $('#form-modal').modal('show');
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

    function addbooking(val){
        var unit            = document.getElementById('jenis_rapat').value;
        var jammulai        = document.getElementById('jam_mulai').value;
        var jamMulaiParts   = jammulai.split(':');
        var jamMulai        = parseInt(jamMulaiParts[0]); // Jam
        var menitMulai      = parseInt(jamMulaiParts[1]); // Menit

        var jamselesai      = document.getElementById('jam_selesai').value;
        var jamSelesaiParts = jamselesai.split(':');
        var jamSelesai      = parseInt(jamSelesaiParts[0]); // Jam
        var menitSelesai    = parseInt(jamSelesaiParts[1]);

        var tgl             = document.getElementById('tgl_rencana').value;
        var parts           = tgl.split('-');
        var formattedTgl    = parts[2] + '-' + parts[1] + '-' + parts[0];
        var tgl2            = new Date(formattedTgl);
        var bln             = tgl2.getMonth() + 1;
        var tgl3            = tgl2.getDate();
        var thn             = tgl2.getFullYear();
    
        
    
        document.getElementById('booking_id').value = unit +  + jamMulai + menitMulai + jamSelesai + menitSelesai  + tgl3 + bln + thn;
        
    }


