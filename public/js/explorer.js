$(function () {
    $(".btn-refresh").click(function () {
        tableMain.ajax.reload();
    });

    $(".btn-importdata").click(function () {
        importdata(); 
    });

    // setInterval(importdata, 30 * 60 * 1000);
    // setInterval(importdata, 10 * 1000);

    tableMain = $('#tableMain').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false,
            "targets": 2
        }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        columns: [
            {"data": "TEMP_LASTMODIF"},
            {
                "data": "TEMP_TGL_LAHIR",
                render: function (data, type, row) {
                    if(data == ''){
                        return '-';
                    }
                    else{
                        return moment(data).format('YYYY-MM-DD');
                    }
                }
            },
            {
                "data": "TEMP_NAMA",
                render: function (data, type, row) {
                    if (data === '') {
                        return '-';
                    } else {
                        let cleanedName = data.replace(/[^a-zA-Z]/g, ' ');
                        cleanedName = cleanedName.replace(/\s+/g, ' ').trim();
                        return cleanedName;
                    }
                }
            },
            {"data": "TEMP_RM"},
            {"data": "TEMP_STUDD"},
            {
                "data": "TEMP_TGL_STUD",
                render: function (data, type, row) {
                    return moment(data).format('YYYY-MM-DD');
                }
            },
            {"data": "dpjp"},
            {"data": "TEMP_MODALI"},
            {"data": "btn"},
            {"data": "cetak"},
            {"data": "btndel"}
        ],
        "rowId": "TEMP_ID",
        order: [
            [5, "desc"],
            [0, "desc"],
        ],
        ajax: {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function () {
                if (tableMain.hasOwnProperty('settings')) {
                    tableMain.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('explorer/tableMain'),
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });
  
    $('#tableMain tfoot th').each(function () {
        var title = $('#tableMain tfoot th').eq($(this).index()).text();
        if (title !== "ID") {
            $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
        } 
        else {
            $(this).html('');
        }
    });

    tableMain.columns().every(function () {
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

function importdata(){
    $.ajax({
        type: "POST",
        url: base_url('explorer/importData'),
        data: {
             "stat": "importdata"
            , '_token': $('meta[name="csrf-token"]').attr('content')
        },
        beforeSend: function (result) {
            disabled();
        },
        success: function (obj) {
            enabled();
            if (obj.metadata.code === 200) {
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

function printERM(id){
    $('#idRad').val(id);
    document.getElementById('printqr').click();
}

function deleteStudy(id) {
    swal({
        title: "Konfirmasi Hapus",
        text: "Data yang dihapus, tidak dapat dikembalikan!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('explorer/deleteStudy'),
                data: {
                    "id": id
                    , "stat": "delete"
                    , '_token': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (obj) {
                    if (obj.metadata.code === 200) {
                        $(".btn-refresh").click();
                        toastbs(obj.metadata.message, 'Berhasil', 'success');
                    } else {
                        toastbs(obj.metadata.message, 'Kesalahan', 'error');
                    }
                },
                error: function (event, textStatus, errorThrown) {
                    pharseError(event, errorThrown);
                }
            });
        }
    });
}
