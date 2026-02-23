

$(function () {
    $(".btn-refresh").click(function () {
        tableMain.ajax.reload();
    });
    $("#aset_id").select2({
        placeholder: 'Masukkan SN/Nama Barang',
        allowClear: true,
        width: 'resolve',
        ajax: {
            url: base_url('reference/getSarprasAsetTroubleMedis'),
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
    });
    $('#aset_id').on('select2:select', function (e) {
        $('#unit_id').val(e.params.data.unit_id);
        $('#ruangan_id').val(e.params.data.ruangan_id);
        $('#barang_id').val(e.params.data.id);
        $('#barang_nama').val(e.params.data.nama_barang);
        $('#barang_sn').val(e.params.data.barang_sn);

      
       // var imageSrc = e.params.data.image ? baseUrl + e.params.data.image : baseUrl + 'image-14.png';
        var imageSrc = e.params.data.image ? baseUrl + '/' + e.params.data.image : baseUrl + '/image-14.png';

        $('#image-preview').attr('src', imageSrc);
        $('#image-preview').show();
        
        //var nm_unit  = $('#nm_unit').val();
        var unit      = $('#unit').val();
        var tgl2      = new Date();
        var bln       = tgl2.getMonth() + 1;
        var tgl3      = tgl2.getDate();
        var thn       = tgl2.getFullYear();
    
        document.getElementById('NoPermintaan').value = unit  + bln + tgl3 + thn;
        document.getElementById('kodeBarang').value = e.params.data.kode ;
    
        
    });

    $(".btn-submit-trouble").click(function () {
        submitTrouble();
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
            {"data": "id"},
            {"data": "nama_barang"},
            {"data": "unit.nama"},
            {"data": "ket_trouble"},
            {"data": "tindakan"},
            {"data": "estimasi"},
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
            url: base_url('sarpras-trouble-medis/tableMain'),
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
        //console.log(data);
        getData(data.barang_id);
       
        $("#id").val(data.id);
        $("#unit_id").val(data.unit_id);
        $("#ruangan_id").val(data.ruangan_id);
        $("#barang_id").val(data.barang_id);
        $("#barang_nama").val(data.nama_barang);
        $("#barang_sn").val(data.SN);
        $("#ket_trouble").val(data.ket_trouble);
        $("#tindakan").val(data.tindakan);
        $("#estimasi").val(data.estimasi);

    });
    
    $("#faktor_id").select2({
        placeholder: 'Masukkan Kode faktor_id',
        allowClear: true,
        width: 'resolve',
        ajax: {
            url: base_url('reference/getTroubleFaktor'),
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
    });

    $('#faktor_id').on('select2:select', function (e) {
        $('#faktor_nama').val(e.params.data.nama);
    
        
    });
    // if(faktor_id){
    //     getTroubleFaktor(faktor_id); 
    // }
    
});

    function clickedit(event){
        var title = event.target.getAttribute('data-title');
        var postId = event.target.getAttribute('data-post-id');
        var actionUrl = event.target.getAttribute('data-action-url');
        var target = event.target.getAttribute('data-bs-target');

        $('#form-modal').modal('show');
    }

    

    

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

    function getData(id) {
        if (id) {
            var id_masuk = $('#aset_id');
            $.ajax({
                url: base_url('reference/getSarprasAsetTroubleMedis'),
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
                    id_masuk.append(option).trigger('change');
                });
    
                id_masuk.trigger({
                    type: 'change.select2',
                    params: {
                        data: data
                    }
                });
                if (data.results.length > 0) {
                    var selectedOption = data.results[0]; 
                    $('#aset_id').val(selectedOption.barang_id); 
                }
            });
        }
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
                    url: base_url('sarpras-trouble-medis/deleteData'),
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
        $("#aset_id").val('');
        $("#image").val('');
        $("#ket_trouble").val('');
        $("#tindakan").val('');
        $("#estimasi").val('');
        $("#unit_id").val('');
    }

    function batalApprove(id) {
        swal({
            title: "Konfirmasi",
            text: "Masukkan alasan pembatalan",
            icon: "info",
            content: "input",
            buttons: true,
            dangerMode: true,
        }).then((value) => {
            if (value == '') {
                swal({
                    title: "Kesalahan",
                    text: "Alasan pembatalan wajib diisi!",
                    icon: "error",
                }).then((value) => {
                    batalApprove()
                });
            } else {
                
                if(value!==null){
                    $.ajax({
                        type: "POST",
                        url: base_url('sarpras-trouble-medis/batalApprove'),
                        data: {
                            "id": id
                            , "alasan_tolak": value
                            , '_token': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (obj) {
                            if (obj.metadata.code === 200) {
                                tableMain.ajax.reload();
                                $(".btn-refresh").click();
                                toastbs(obj.metadata.message, 'Berhasil', 'success');
                                swal({
                                    title: "Sukses",
                                    text: "Permintaan berhasil dibatalkan!",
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
                
            }
        });
    }


    function approvedata(id) {
        
            swal({
                title: "Konfirmasi Approve",
                text: "Mengetahui Kepala IT",
                icon: "warning",
                buttons: true,
            }).then((result) => {
                if (result) {
                    $.ajax({
                        type: "POST",
                        url: base_url('sarpras-trouble-medis/approvedata'),
                        data: {
                            "id"  : id
                            , '_token': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (obj) {
                            if (obj.metadata.code === 200) {
                                tableMain.ajax.reload();
                                $(".btn-refresh").click();
                                toastbs(obj.metadata.message, 'Berhasil', 'success');
                                swal({
                                    title: "Sukses",
                                    text: "Pendaftaran berhasil divalidasi!",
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
    

    function approvedata1(id) {
       
            swal({
                title: "Konfirmasi Approve",
                text: "Approval admin Unit",
                icon: "warning",
                buttons: true,
            }).then((result) => {
                if (result) {
                    $.ajax({
                        type: "POST",
                        url: base_url('sarpras-trouble-medis/approvedata1'),
                        data: {
                            "id"  : id,
                             '_token': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (obj) {
                            if (obj.metadata.code === 200) {
                                tableMain.ajax.reload();
                                $(".btn-refresh").click();
                                toastbs(obj.metadata.message, 'Berhasil', 'success');
                                swal({
                                    title: "Sukses",
                                    text: "Pendaftaran berhasil divalidasi!",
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
    


    function approvedataInternet(id) { swal({
                title: "Konfirmasi Approve",
                text: "Trouble Selesai",
                icon: "warning",
                
                buttons: true,
            }).then((result) => {
                if (result) {
                    $.ajax({
                        type: "POST",
                        url: base_url('sarpras-trouble-medis/approvedataInternet'),
                        data: {
                            "id"  : id
                            , '_token': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (obj) {
                            if (obj.metadata.code === 200) {
                                tableMain.ajax.reload();
                                $(".btn-refresh").click();
                                toastbs(obj.metadata.message, 'Berhasil', 'success');
                                swal({
                                    title: "Sukses",
                                    text: "Pendaftaran berhasil divalidasi!",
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

        // function approvedata2(id,tindakan) {
        //     swal({
        //         title: "Konfirmasi Approve",
        //         text: "Isikan Tindakan oleh Sarpras",
        //         icon: "info",
        //         content: "input",
        //         buttons: true,
        //         dangerMode: true,
        //     }).then((value) => {
        //         if (value == '') {
        //             swal({
        //                 title: "Kesalahan",
        //                 text: "tindakan wajib diisi!",
        //                 icon: "error",
        //             }).then((value) => {
        //                 rejectdata()
        //             });
        //         } else {
                    
        //             if(value!==null){
        //                 $.ajax({
        //                     type: "POST",
        //                     url: base_url('sarpras-trouble-medis/approvedata2'),
        //                     data: {
        //                         "id"            : id
        //                         , "tindakan"    : value
        //                         , '_token'      : $('meta[name="csrf-token"]').attr('content')
        //                     },
        //                     success: function (obj) {
        
        //                         if (obj.metadata.code === 200) {
        //                             tableMain.ajax.reload();
        //                             toastbs(obj.metadata.message, 'Berhasil', 'success');
        //                         } else {
        //                             toastbs(obj.metadata.message, 'Kesalahan', 'error');
        //                         }
        //                     },
        //                     error: function (event, textStatus, errorThrown) {
        //                         pharseError(event, errorThrown);
        //                     }
        //                 });
        //             }
                    
        //         }
        //     });
        // }

        function approvedata2(id, tindakan) {
            swal({
                title: "Konfirmasi Approve",
                html: `
                    <div style="text-align: left;">
                        <label>Tindakan oleh Sarpras:</label>
                        <input id="input-tindakan" class="swal-content__input" />
                        <label style="margin-top:10px;">Estimasi Waktu (misal: 2 hari):</label>
                        <input id="input-estimasi" class="swal-content__input" />
                    </div>
                `,
                icon: "info",
                buttons: {
                    cancel: "Batal",
                    confirm: "Submit"
                },
                content: {
                    element: "div",
                    attributes: {
                        innerHTML: `
                            <label>Tindakan oleh Sarpras:</label>
                            <input id="input-tindakan" class="swal-content__input" />
                            <br><br>
                            <label>Estimasi Waktu:</label>
                            <input id="input-estimasi" class="swal-content__input" />
                        `
                    }
                }
            }).then(() => {
                const tindakanValue = document.getElementById('input-tindakan').value;
                const estimasiValue = document.getElementById('input-estimasi').value;
        
                if (tindakanValue === '' || estimasiValue === '') {
                    swal({
                        title: "Kesalahan",
                        text: "Tindakan dan Estimasi wajib diisi!",
                        icon: "error",
                    });
                } else {
                    $.ajax({
                        type: "POST",
                        url: base_url('sarpras-trouble-medis/approvedata2'),
                        data: {
                            id: id,
                            tindakan: tindakanValue,
                            estimasi: estimasiValue,
                            _token: $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (obj) {
                            if (obj.metadata.code === 200) {
                                tableMain.ajax.reload();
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


    function getTroubleFaktor(id){
        if (id) {
            var faktor_id = $('#faktor_id');
            $.ajax({
                url: base_url('reference/getTroubleFaktor'),
                type: 'GET',
                dataType: 'json',
                delay: 250,
                data: {
                    id: id
                },
                beforeSend: function () {
    
                },
            }).then(function (data) {
    
                // create the option and append to Select2
                $.each(data.results, function (i, val) {
                    var option = new Option(val.text, val.id, true, true);
                    faktor_id.append(option).trigger('change');
                });
    
                // manually trigger the `select2:select` event
                faktor_id.trigger({
                    type: 'change.select2',
                    params: {
                        data: data
                    }
                });
            });
        }
    }

    function updateFaktorNama() {
        var selectedOption = document.getElementById("faktor_id").value;
        var faktorNamaInput = document.getElementById("faktor_nama");
        var selectedOptionText = document.getElementById("option-" + selectedOption).innerText;
        faktorNamaInput.value = selectedOptionText;
    }