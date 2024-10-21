
$(function () {
    $(".btn-refresh").click(function () {
        tableMain.ajax.reload();
    });

    $(".btn-submit").click(function () {
        submit();
    });
    document.getElementById('qtyHabis').addEventListener('input', function() {
        var qty = parseFloat(document.getElementById('qty').value) || 0;
        var qtyHabis = parseFloat(this.value) || 0;

        if (qtyHabis > qty) {
            alert('Jumlah barang yang diinput melebihi stok');
            this.value = qty; 
        }
    });
    // Listen to changes on the kondisi dropdown and toggle fields accordingly
    document.getElementById('kondisi').addEventListener('change', toggleKejadianFields);

    function toggleKejadianFields() {
        var kondisi = document.getElementById('kondisi').value;
        var tanggalKejadianDiv = document.getElementById('tanggalKejadianDiv');
        var kejadianDiv = document.getElementById('kejadianDiv');
        var tanggalKejadianInput = document.getElementById('tanggalKejadian');
        var kejadianTextarea = document.getElementById('kejadian');

        if (kondisi === 'Hilang' || kondisi === 'Rusak') {
            tanggalKejadianDiv.style.display = 'block';
            kejadianDiv.style.display = 'block';
            tanggalKejadianInput.setAttribute('required', 'required');
            kejadianTextarea.setAttribute('required', 'required');
        } else {
            tanggalKejadianDiv.style.display = 'none';
            kejadianDiv.style.display = 'none';
            tanggalKejadianInput.removeAttribute('required');
            kejadianTextarea.removeAttribute('required');
        }
    }
    document.getElementById('kondisi').addEventListener('change', toggleKejadianFields);
    document.addEventListener('DOMContentLoaded', toggleKejadianFields);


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
            {"data": "unit.nama"}, 
            {"data": "brgKode"},
            {"data": "logistik.brgNama"},
            {"data": "tanggal"},
            {"data": "kondisi"}, 
            {"data": "qty"},        
            {"data": "image"},                    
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
                if (tableMain.hasOwnProperty('settings')) {
                    tableMain.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('bhphabis/tableMain'),
            method: 'POST'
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
            //if (ev.keyCode == 13) { //only on enter keypress (code 13)
            that
                .search(this.value)
                .draw();
            //}
        });
    });

    $('#tableMain tbody').on('click', 'button.btn-edit', function () {

        $('html, body').animate({
            scrollTop: 0
        }, 500);

        var data = tableMain.row($(this).parents('tr')).data();
        $("#id").val(data.id);
        $("#brgKode").val(data.brgKode);
        $("#nmBarang").val(data.nmBarang);
        $("#unit_id").val(data.unit_id);
        $("#qtyHabis").val(data.qty);
        $("#tanggal").val(data.tanggal);

        getLogistik(data.brgKode,data.unit_id);
        
        $("#kondisi").val(data.kondisi).change();
        toggleKejadianFields();
        $("#tanggalKejadian").val(data. tgl_kejadian);
        $("#kejadian").val(data.keterangan);
         
    });
});


$("#logistik_id").select2({
    placeholder: 'Masukkan Nomor/Nama Barang',
    allowClear: true,
    width: 'resolve',
    ajax: {
        url: base_url('reference/getLogistikUnit'),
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
    templateResult: formatResultLogistik, 
    templateSelection: formatSelection
});

$('#logistik_id').on('select2:select', function (e) {
        $('#id_keluar').val(e.params.data.id);
        $('#qty').val(e.params.data.qty);
        $('#brgKode').val(e.params.data.brgKode);
        $('#nmBarang').val(e.params.data.nmBarang);
        $('#unit_id').val(e.params.data.unit_id);   
});

// function getLogistik(id,unit_id) {
//     if (id,unit_id) {
//         var brgKode = $('#brgKode');
//         var unit_id = $('#unit_id');
//         $.ajax({
//             url: base_url('reference/getLogistikUnit'),
//             type: 'GET',
//             dataType: 'json',
//             delay: 250,
//             data: {
//                 id      :id,
//                 unit_id :unit_id
//             },
//             beforeSend: function () {

//             },
//         }).then(function (data) {
//             $.each(data.results, function (i, val) {
//                 var option = new Option(val.text, val.id, true, true);
//                 gizibahan_sub_id.append(option).trigger('change');
//             });

//             gizibahan_sub_id.trigger({
//                 type: 'change.select2',
//                 params: {
//                     data: data
//                 }
//             });
//         });
//     }
// }

$('#tableMain tbody').on('click', 'button.btn-edit', function () {
    // Capture data and pass it to getLogistik
    var data = $(this).data(); // Assuming your button contains data attributes like data-brgkode, data-unit_id
    getLogistik(data.brgKode, data.unit_id);
});

function getLogistik(id, unit_id) {
    if (id && unit_id) {
        $.ajax({
            url: base_url('reference/getLogistikUnit'),
            type: 'GET',
            dataType: 'json',
            data: {
                id: id,
                unit_id: unit_id
            },
            beforeSend: function () {
            },
            success: function (data) {
                var logistik_id = $('#logistik_id');
                logistik_id.empty(); 

                $.each(data.results, function (i, val) {
                    var option = new Option(val.text, val.id, true, true);
                    logistik_id.append(option).trigger('change');
                    $('#qty').val(val.qty);
                });

                logistik_id.trigger({
                    type: 'change.select2',
                    params: {
                        data: data
                    }
                });
            },
            error: function (xhr, status, error) {
                console.error('Error fetching data:', error);
            }
        });
    }
}



function clickedit(event){
    var title = event.target.getAttribute('data-title');
    var postId = event.target.getAttribute('data-post-id');
    var postId2 = event.target.getAttribute('data-post-id2');
    var actionUrl = event.target.getAttribute('data-action-url');
    var target = event.target.getAttribute('data-bs-target');

    $('#form-modal').modal('show');
}

function deleteData(id,id2) {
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
                url: base_url('bhphabis/deleteData'),
                data: {
                    "id": id,
                    "id2":id2
                    , "stat": "delete"
                    , '_token': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (obj) {
                    if (obj.metadata.code === 200) {
                       
                        toastbs(obj.metadata.message, 'Berhasil', 'success');
                        tableMain.ajax.reload();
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


function submit() {
        getMoney();
        $("#form_logistik").ajaxForm({
            type: "POST",
            url: $("#form_logistik").attr('action'),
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

function Approval(id,id2) {
        swal({
            title: "Approval Data",
            text: "Apakah yakin data yang di inputkan sudah benar!",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((result) => {
            if (result) {
                $.ajax({
                    type: "POST",
                    url: base_url('bhphabis/approvalData'),
                    data: {
                        "id": id,
                        "id2":id2
                        , "stat": "Approval"
                        , '_token': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (obj) {
                        if (obj.metadata.code === 200) {
                            toastbs(obj.metadata.message, 'Berhasil', 'success');
                            tableMain.ajax.reload();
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