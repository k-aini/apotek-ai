

$(function () {
    $(".btn-refresh").click(function () {
        tableMain.ajax.reload();
    });

    $(".btn-submit-trouble").click(function () {
        submitTrouble();
    });
    lightbox.option({
        'resizeDuration': 200,
        'wrapAround': true
    });


    tableMain = $('#tableMain').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": true,
            "targets": 6
        }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        columns: [
          
            {"data": "tanggal"},
            {"data": "aplikasi.nama"},
            {"data": "unit.nama"},
            {"data": "faktor.nama"},
            {"data": "ket_trouble"},
            {"data": "tindakan"},
            {"data": "estimasi"},
            {"data": "image"},
            {"data": "tindakan_by"},
            {"data": "keterangan"},   
            {"data": "btn"},
        ],
        order: [
            [0, "desc"],
            [1, "desc"],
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
            url: base_url('troubleData/tableMain'),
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
        console.log(data);
        $("#id").val(data.kd_trans);
        $("#aplikasi_id").val(data.aplikasi_id);
        //$("#unit_id").val(data.unit_id);
        $("#faktor_id").val(data.faktor_id);
        $("#ket_trouble").val(data.ket_trouble);
        $("#tindakan").val(data.tindakan);
        $("#estimasi").val(data.estimasi);

    });
    
    
    
});


    

    

    function submitTrouble() {
        $("#form_trouble").ajaxForm({
            type: "POST",
            url: $("#form_trouble").attr('action'),
            data: {
                "request": true
            },
            beforeSend: function (result) {
                disabled();
            },
            success: function (obj) {
                enabled();
                if (obj.metadata.code === 200) {
                    swal({
                        title: "Berhasil",
                        text: obj.metadata.message,
                        icon: "success",
                    });
                    tableMain.ajax.reload();
                    resetForm();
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


    

    function deleteData(id) {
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
                    url: base_url('troubleData/deleteData'),
                    data: {
                        "id": id,
                        "stat": "delete",
                        '_token': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (obj) {
                        if (obj.metadata.code === 200) {
                            tableMain.ajax.reload(); // Refresh tabel setelah berhasil menghapus data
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

    function resetForm(){
        $("#id").val('');
        $("#aplikasi_id").val('');
        $("#image").val('');
        $("#ket_trouble").val('');
        $("#tindakan").val('');
        $("#estimasi").val('');
        $("#unit_id").val('');
    }


    


    function approvedata(id) { swal({
                title: "Konfirmasi Selesai",
                text: "Trouble Selesai",
                icon: "warning",
                
                buttons: true,
            }).then((result) => {
                if (result) {
                    $.ajax({
                        type: "POST",
                        url: base_url('troubleData/approvedata'),
                        data: {
                            "id"  : id
                            , '_token': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (obj) {
                            if (obj.metadata.code === 200) {
                                tableMain.ajax.reload();
                                $(".btn-refresh").click();
                                tableMain.ajax.reload();
                                toastbs(obj.metadata.message, 'Berhasil', 'success');
                                swal({
                                    title: "Sukses",
                                    text: "Trouble berhasil divalidasi!",
                                    icon: "success",
                                    
                                });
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
    


    function previewImage(input) {
        var preview = document.getElementById('image-preview1');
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

 

    function updateAplikasi() {
        var selectedOption = document.getElementById("aplikasi_id").value;
        var aplikasiNamaInput = document.getElementById("aplikasi_nama");
        var selectedOptionText = document.getElementById("option-" + selectedOption).innerText;
        aplikasiNamaInput.value = selectedOptionText;
    }
