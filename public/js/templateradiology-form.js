$(function () {
    $(".btn-submit").click(function () {
        submit();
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

    CKEDITOR.on('instanceReady', function(event) {
        CKEDITOR.instances.template.setData($('#template_hidden').val());
    });

    $('#treeBasic').jstree({
        'core' : {
            'themes' : {
                'responsive': true
            }
        },
        'state': {
            'key': 'tree-state' 
        },
        'types' : {
            'default' : { 
                'icon' : 'icofont icofont-hospital'
            },
            'file' : {
                'icon' : 'icofont icofont-file-alt font-dark'
            },
            'autism' : {
                'icon' : 'icofont icofont-autism'
            }
        },
        'plugins' : ['types']
    });

    $('#treeBasic').on('select_node.jstree', function (e, data) {
        // console.log(data);
        if(data.node.children.length == 0){
            $('#klasid').val(data.node.data.value1);
            $('#taripjns').val(data.node.data.value2);
            tableProduct.ajax.reload();
        }
    });

    tableProduct = $('#tableProduct').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false,
            "targets": 1
        }],
        lengthMenu: [[3, 4, 5], [3, 4, 5]],
        columns: [
            {"data": "FMPPRODUK_ID"},
            {"data": "FMPKLAS_ID"},
            {"data": "FMPPRODUKN"}
        ],
        order: [
            [0, "asc"],
        ],
        ajax: {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function () {
                if (tableProduct.hasOwnProperty('settings')) {
                    tableProduct.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('templateradiology/tableProduct'),
            data: function (d) {
                d.idklas    =  $('#klasid').val()
                d.jnstarip  =  $('#taripjns').val()
            },
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });

    $('#tableProduct tfoot th').each(function () {
        var title = $('#tableProduct tfoot th').eq($(this).index()).text();
        if (title !== "ID") {
            $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
        } else {
            $(this).html('');
        }
    });

    tableProduct.columns().every(function () {
        var that = this;
        $('input', this.footer()).on('keyup change', function (ev) {
            //if (ev.keyCode == 13) { //only on enter keypress (code 13)
            that
                .search(this.value)
                .draw();
            //}
        });
    });

    $('#tableProduct tbody').on('click', 'tr', function () {
        // console.log(tableProduct.row( this ).data());
        $('#kdProduk').val(tableProduct.row( this ).data().FMPPRODUK_ID);
        $('#kdKlass').val(tableProduct.row( this ).data().FMPKLAS_ID);
        $('#nmProduk').val(tableProduct.row( this ).data().FMPPRODUKN);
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