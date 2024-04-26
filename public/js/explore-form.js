
 $(function () {
    $(".btn-submit").click(function () {
        submit();
    });

    $(".btn-osimis").click(function () {
        window.open('http://53.2.0.210:8042/osimis-viewer/app/index.html?study='+$('#idStud').val(), '_blank', 'width=800,height=600');
    });
    $(".btn-ohif").click(function () {
        window.open('http://53.2.0.210:8042/ohif/viewer?url=../studies/'+$('#idStud').val()+'/ohif-dicom-json', '_blank', 'width=800,height=600');
    });

    CKEDITOR.replace( 'template', {
        on: {
            contentDom: function( evt ) {
                evt.editor.editable().on( 'contextmenu', function( contextEvent ) {
                    var path = evt.editor.elementPath();
    
                    if ( !path.contains( 'table' ) ) {
                        contextEvent.cancel();
                    }
                }, null, null, 5 );
            }
        }
    });

    $("#tempPil").select2({
        placeholder: 'Pilih Template',
        dropdownParent: $("#form-modal"),
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getTemplateRadiologi'),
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

    $('#tempPil').on('select2:select', function (e) {
        if (CKEDITOR.instances.hasOwnProperty('template')) {
            CKEDITOR.instances.template.setData(e.params.data.templ);
        }
    });

});

function submit() {
    $("#form_baca").ajaxForm({
        type: "POST",
        url: $("#form_baca").attr('action'),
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


