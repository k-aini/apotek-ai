$(function () {
    $(".btn-submit").click(function () {
        submit();
    });

   


    $(".btn-refresh-detail").click(function () {
        tableDetail.ajax.reload();
        tableMain.ajax.reload();
    });

    tableDetail = $('#tableDetail').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false, 
            "targets": 2
        }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        // columns: [
        //     {"data": "id"},
        //     {"data": "nama"},
        //     {"data": "btn"}
        // ],  
        columns: [
            {"data": "id"},
            {"data": "nama",
             "render": function (data, type, row) {
                return data;
             }
            },
            {
                "data": "id",
                "render": function (data, type, row) {
                    return `
                        <div class="btn-group" data-bs-toggle="buttons">
                            <div class="btn btn-primary">
                                <div class="radio radio-primary">
                                    <input id="status_${row.id}_sudah" type="radio" name="status_${row.id}" value="1" checked="">
                                    <label for="status_${row.id}_sudah">Sudah</label>
                                </div>
                                <div class="radio radio-primary">
                                    <input id="status_${row.id}_belum" type="radio" name="status_${row.id}" value="0" >
                                    <label for="status_${row.id}_belum">Belum</label>
                                </div>
                            </div>
                        </div>
                    `;
                }
            }            
           
        ],
        order: [
            [0, "asc"],
        ],
        ajax: {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function () {
                if (tableDetail.hasOwnProperty('settings')) {
                    tableDetail.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('maintenace/tableDetail'),
            data: function (d) {
                d.id = $("#id").val()
                d.nama = $("#nama").val()
            },
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });

    $('#tableDetail tfoot th').each(function () {
        var title = $('#tableDetail tfoot th').eq($(this).index()).text();
        if (title !== "ID") {
            $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
        } else {
            $(this).html('');
        }
    });

    tableDetail.columns().every(function () {
        var that = this;
        $('input', this.footer()).on('keyup change', function (ev) {
            //if (ev.keyCode == 13) { //only on enter keypress (code 13)
            that
                .search(this.value)
                .draw();
            //}
        });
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
                tableDetail.ajax.reload();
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

