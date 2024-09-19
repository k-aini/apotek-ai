
$(function () {


    var unitIdo = parseInt($('#unit_ido').val());
    var isReadOnly = (unitIdo !== 1 && unitIdo !== 70);

    $(".btn-refresh").click(function () {
        tableMain.ajax.reload();
    });

    $("#unit_id").select2({
        placeholder: 'Masukkan Unit',
        allowClear: true,
        width: 'resolve',
        ajax: {
            url: base_url('reference/getMutuUnit'),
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
    }).on('select2:select', function (e) {

        var selectedUnitId = e.params.data.id;
        tableMain.ajax.reload(null, true);
    });

 

    $(".btn-refresh").click(function () {
        tableMain.ajax.reload();
    });
  






    tableMain = $('#tableMain').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false,
            "targets": 1
        }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        columns: [  
            {"data": "id"},   
            {"data": "indikator.jenis.nama"}, 
            {"data": "namalink"}, 
            {"data": "indikator.standar"},
            {"data": "indikator.stat"},
            {"data": "ket"},      
            {"data": "btn"}
        ],
        order: [
            [0, "asc"],
        ],
        ajax: {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function () {
                if ($("#unit_id").val() == '') {
                    return false;
                }
                if (tableMain.hasOwnProperty('settings')) {
                    tableMain.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('indikator/tableMain'),
            method: 'POST',
            data: function (d) {
                // Mengirim nilai unit_id yang dipilih sebagai parameter
                d.unit_id = $("#unit_id").val();
            }
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });


    $('#tableMain tfoot th').each(function () {
        var title = $('#tableMain tfoot th').eq($(this).index()).text();
        if (title !== "ID") {
            $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
        } else {
            $(this).html('');
        }
    });
    tableMain.columns().every(function () {
        var that = this;
        $('input', this.footer()).on('keyup change', function (ev) {
            that
                .search(this.value)
                .draw();
            //}
        });
    });   
    
 
        
});


function deleteData(idunit, idIndikator,unit_id) {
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
                url: base_url('indikator/deleteData'),
                data: {
                    idunit          : idunit,
                    idIndikator     : idIndikator,
                    unit_id         : unit_id,
                    stat: "delete",
                    _token: $('meta[name="csrf-token"]').attr('content')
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













    

 

