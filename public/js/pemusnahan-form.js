$(function () {
    $(".btn-submit").click(function () {
        submit();
    });

    $("#musBrgId").select2({
        placeholder: 'Pilih Barang',
        dropdownParent: $("#form-modal"),
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getBarangformutasi'),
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

    $('#musBrgId').on('select2:select', function (e) {
        $('#musBrgNama').val(e.params.data.name);
        $('#musBrgKode').val(e.params.data.kode);

        var kataArray = e.params.data.name.split(" ");
        var has = "";

        if(kataArray.length === 1){
            has = e.params.data.name.replace(/([AEIOU ])/gi, '');
            has = has.substring(0, 3);
        }
        else{
            if(/\d/.test(e.params.data.name)){
                var karAngka = e.params.data.name.match(/\d+/);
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

        var tgl2      = new Date();
        var bln       = tgl2.getMonth() + 1;
        var tgl3      = tgl2.getDate();
        var thn       = tgl2.getFullYear();

        document.getElementById('musNoMusnah').value = 'MS-KSH-' + has + '-' + bln + tgl3 + thn;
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