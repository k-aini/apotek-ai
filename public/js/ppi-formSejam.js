
var chartColors = ['#008FFB', '#00E396', '#FEB019', '#FF4560', '#775DD0'];
var chartBarPpiCuci;

$(function () {

    $(".btn-submit").click(function () {
        submit();
    });

    $("#petugas").select2({
        placeholder: 'Masukkan Nama Tindakan',
        allowClear: true,
        width: 'resolve',
        dropdownParent: $('#form-modal'),
        ajax: {
            url: base_url('reference/getPpiPetugas'),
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
            cache: true,
        },
        escapeMarkup: function (markup) { 
            return markup;
        }, 
        templateSelection: formatSelection
    });

    $('#petugas').on('select2:select', function (e) {
        $('#jabatan').val(e.params.data.jenis_pegawai );
        $('#jabatan_id').val(e.params.data.jenis_pegawai_id  );
    });

    $('#unit_id_sejam').change(function() {
        $('#unit_id').val($(this).val());
    });

    

});






function submit() {
    var csrfToken = $('meta[name="csrf-token"]').attr('content');
    var tableData = [];
    $('#table_id tbody tr').each(function(row, tr) {
        var rowData = {
            'jenis_id': $(tr).find('td:eq(4)').text(),
            'jenis_sub_id': $(tr).find('td:eq(5)').text(),
            'total_jumlah': $(tr).find('td:eq(3) select').val()
        };
        tableData.push(rowData);
    });

    var jsonData = JSON.stringify(tableData);

    var formData = new FormData();
    formData.append('_token', csrfToken);
    formData.append('unit', $('#unit').val());
    formData.append('tindakan_nama', $('#tindakan_nama').val());
    formData.append('petugas', $('#petugas').val());
    formData.append('jabatan', $('#jabatan').val());
    formData.append('jabatan_id', $('#jabatan_id').val());
    formData.append('tanggal', $('#tanggal').val());
    formData.append('waktu', $('#waktu').val());
    formData.append('keterangan', $('#keterangan').val());
    formData.append('items', jsonData);

    var imageFile = $('#image')[0].files[0];
    if (imageFile) {
        formData.append('image', imageFile);
    }

    $.ajax({
        type: "POST",
        url: $("#form_add_apd").attr('action'),
        data: formData,
        processData: false,
        contentType: false,
        beforeSend: function(result) {
            disabled();
        },
        success: function(obj) {
            enabled();
            if (obj.metadata.code === 200) {
                toastbs(obj.metadata.message, 'Berhasil', 'success');
                tableSejam.ajax.reload();
                //barPpiSejam();
                $("#petugas").val('');
                $("#jabatan").val('');
                $("#jabatan_id").val('');
                $('#form-modal').modal("hide");
            } else {
                toastbs(obj.metadata.message, 'Kesalahan', 'error');
            }
        },
        error: function(event, textStatus, errorThrown) {
            enabled();
            pharseError(event, errorThrown);
        }
    });
}

function previewImage(input) {
    var preview = document.getElementById('image-preview2');
    var file = input.files[0];
    var reader = new FileReader();

    reader.onload = function (e) {
        preview.src = e.target.result;
        preview.style.display = 'block';
    };

    if (file) {
         reader.readAsDataURL(file);
    } else {
        preview.src = '';
        preview.style.display = 'none';
    }
}













    

 

