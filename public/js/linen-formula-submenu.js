$(function () {
  
    $(".btn-submit-formula").click(function () {
        submitFormula();
    });

    
    $(".btn-refresh-detail-formula").click(function () {
        tableDetailFormula.ajax.reload();
        tableMainFormula.ajax.reload();
    });


//table master bahan

    tableDetailFormula = $('#tableDetailFormula').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false, 
            "targets": 2
        }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        columns: [
            {"data": "kode_sub"},
            {"data": "linenFormula_kode"},
            {"data": "jenis.formula_nama"},
            {"data": "bahan_nama"},
            {"data": "takaran"},
            {"data": "satuan"},
            {"data": "keterangan"},
            {"data": "status"},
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
                if (tableDetailFormula.hasOwnProperty('settings')) {
                    tableDetailFormula.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('linenJenis/tableDetailFormula'),
            data: function (d) {
                d.id = $("#formula_id").val()
            },
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });

    $('#tableDetailFormula tfoot th').each(function () {
        var title = $('#tableDetailFormula tfoot th').eq($(this).index()).text();
        if (title !== "ID") {
            $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
        } else {
            $(this).html('');
        }
    });

    tableDetailFormula.columns().every(function () {
        var that = this;
        $('input', this.footer()).on('keyup change', function (ev) {
            //if (ev.keyCode == 13) { //only on enter keypress (code 13)
            that
                .search(this.value)
                .draw();
            //}
        });
    });

    $('#tableDetailFormula tbody').on('click', 'button.btn-edit-detail-formula', function () {
        var data = tableDetailFormula.row($(this).parents('tr')).data();
        $("#id").val(data.id);
        $("#takaran").val(data.takaran);
        $("#keterangan").val(data.keterangan);
        getLinenBahan(data.bahan_id);
        if (data.aktif == 1) {
            $("#stat").val('Aktif');
        } else {
            $("#stat").val('Tidak Aktif');
        }
        scrollModalToTop();
    });


    $('#tableDetailFormula tbody').on('click', 'button.btn-delete-detail-formula', function () {
        var data = tableDetailFormula.row($(this).parents('tr')).data();
        deleteDetailFormula(data.id);
    });

   

});



function submitFormula() {
    $("#form_formula").ajaxForm({
        type: "POST",
        url: $("#form_formula").attr('action'),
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
                tableDetailFormula.ajax.reload();
                $("#id").val('');
                $("#keterangan").val('');
                $("#satuan").val('');
                $("#takaran").val('');
                $("#stat").val('Aktif');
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





function deleteDetailFormula(id) {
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
                url: base_url('linenJenis/deleteSubFormula'),
                data: {
                    "id": id
                    , "stat": "delete"
                    , '_token': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (obj) {
                    if (obj.metadata.code === 200) {
                        $(".btn-refresh").click();
                        tableDetailFormula.ajax.reload();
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

function scrollModalToTop() {
    var modal = $('#form_add');
    modal.scrollTop(0);
}

$("#bahan_id").select2({
    placeholder: 'Masukkan Nomor/Nama Barang',
    allowClear: true,
    width: 'resolve',
    dropdownParent: $('#form-modal'),
    ajax: {
        url: base_url('reference/getLinenBahan'),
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
    var selectedData = e.params.data;
    $("#bahan_nama").val(selectedData.nama);
    $("#bahan_id1").val(selectedData.id);
    $("#bahan_id").val(selectedData.id);
});


function getLinenBahan(id) {
    if (id) {
        var bahan_id = $('#bahan_id');
        // bahan_id.empty();
        $.ajax({
            url: base_url('reference/getLinenBahan'),
            type: 'GET',
            dataType: 'json',
            delay: 250,
            data: {
                id: id
            },
            beforeSend: function () {

            },
        }).then(function (data) {

            $.each(data.results, function (i, val) {
                var option = new Option(val.text, val.id, true, true);
                bahan_id.append(option).trigger('change');
            });

            bahan_id.trigger({
                type: 'change.select2',
                params: {
                    data: data
                }
            });
        });
    }
}
