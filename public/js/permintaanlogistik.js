

$(function () {
    $(".btn-refresh").click(function () {
        tableMain.ajax.reload();
    });
    $("#logistik_id").select2({
        placeholder: 'Masukkan Nomor/Nama Barang',
        allowClear: true,
        width: 'resolve',
        ajax: {
            url: base_url('reference/getLogistikformutasi'),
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
    $('#logistik_id').on('select2:select', function (e) {
        $('#id_barang').val(e.params.data.id);
        $('#nmBarang').val(e.params.data.name);
        $('#kodeBarang').val(e.params.data.kode);
        $('#harga').val(e.params.data.harga);
        $('#brgStok').val(e.params.data.brgStok);
        $('#barang_id').val(e.params.data.id);
        $('#id_masuk').val(e.params.data.id_masuk);
        $('#gambar').val(e.params.data.image);

      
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

    $(".btn-submit-permintaan").click(function () {
        submitPermintaan();
    });


    tableMain = $('#tableMain').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false,
            "targets": 6
        }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        columns: [
          
            {"data": "tgl"},
            {"data": "permintaan_id"},
            {"data": "pic"},
            {"data": "nama"},
            {"data": "qty"},
            {"data": "qty_approval"},
            {"data": "stockunit"},
            {"data": "spesifikasi"},
            {"data": "status_barang"},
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
            url: base_url('permintaanlogistik/tableMain'),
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
        getLogistikformutasi(data.id_masuk);
       
        $("#id").val(data.id);
        $("#jumlah").val(data.qty);
        $("#hargaBarang").val(data.perkiraan_harga);
        $("#barang_id").val(data.barang_id);
        $("#NoPermintaan").val(data.permintaan_id);
        $("#kodeBarang").val(data.barang_kode);
        $("#hargaSatuan").val(data.harga_satuan);
        $("#nmBarang").val(data.nama);
        $("#id_masuk").val(data.id_masuk);
        $("#spesifikasi").val(data.spesifikasi);
        $("#gambar").val(data.image);

        var imageSrc = data.image ? baseUrl + '/' + data.image : baseUrl + '/image-14.png';
        console.log(imageSrc);
        $('#image-preview').attr('src', imageSrc);
        $('#image-preview').show();

    });
});

    function clickedit(event){
        var title = event.target.getAttribute('data-title');
        var postId = event.target.getAttribute('data-post-id');
        var actionUrl = event.target.getAttribute('data-action-url');
        var target = event.target.getAttribute('data-bs-target');

        $('#form-modal').modal('show');
    }

    

    function addharga(val) {
        var qtyawal = parseFloat(document.getElementById('brgStok').value);
        var harga = parseFloat(document.getElementById('harga').value);
        var qty = parseFloat(document.getElementById('jumlah').value);

        if (qty > qtyawal) {
            alert("Jumlah tidak boleh lebih dari Stok!");
            document.getElementById('jumlah').value = qtyawal; 
            qty = qtyawal; 
        }


        var hargaBarang = (harga  * qty); 
        var hargaSatuan = (harga );


        document.getElementById('hargaBarang').value = hargaBarang.toFixed(2); 
        document.getElementById('hargaSatuan').value = hargaSatuan.toFixed(2); 
    }

    function submitPermintaan() {
        $("#form_permintaan").ajaxForm({
            type: "POST",
            url: $("#form_permintaan").attr('action'),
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

    function getLogistikformutasi(id) {
        if (id) {
            var id_masuk = $('#logistik_id');
            $.ajax({
                url: base_url('reference/getLogistikformutasi'),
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
                    $('#harga').val(selectedOption.harga); 
                    $('#brgStok').val(selectedOption.brgStok);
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
                    url: base_url('permintaanlogistik/deleteData'),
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
        $("#nmLogistik").val('');
        $("#qty").val('');
        $("#harga").val('');
        $("#spesifikasi").val('');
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
                        url: base_url('permintaanlogistik/batalApprove'),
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

    function batalApprove1(id) {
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
                        url: base_url('permintaanlogistik/batalApprove1'),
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

    function batalApprove2(id) {
        swal({
            title: "Konfirmasi Kepala",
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
                    batalApprove2()
                });
            } else {
                
                if(value!==null){
                    $.ajax({
                        type: "POST",
                        url: base_url('permintaanlogistik/batalApprove2'),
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
        if($('#qty_approval'+id).val() == ''){
            toastbs('Harap diisi  Qty approval sebelum klik tombol', 'Kesalahan', 'error');
        }else{
            swal({
                title: "Konfirmasi Approve",
                text: "Pastikan Qty sudah diberikan sebelum klik ok!",
                icon: "warning",
                buttons: true,
            }).then((result) => {
                if (result) {
                    $.ajax({
                        type: "POST",
                        url: base_url('permintaanlogistik/approvedata'),
                        data: {
                            "id"  : id,
                            "qty_approval" : $('#qty_approval'+id).val()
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
    }

    function approvedata1(id) {
        if($('#qty_approval'+id).val() == ''){
            toastbs('Harap diisi Qty approval sebelum klik tombol', 'Kesalahan', 'error');
        }else{
            swal({
                title: "Konfirmasi Approve",
                text: "Pastikan Qty sudah diberikan sebelum klik ok!",
                icon: "warning",
                buttons: true,
            }).then((result) => {
                if (result) {
                    $.ajax({
                        type: "POST",
                        url: base_url('permintaanlogistik/approvedata1'),
                        data: {
                            "id"  : id,
                            "qty_approval" : $('#qty_approval'+id).val()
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
    }


    function approvedata2(id,brgHarga,brgKode,status_barang,id_masuk) {
        //console.log('Isi dari status_barang:', status_barang);
        if($('#qty_approval'+id).val() == ''){
            toastbs('Harap diisi Qty approval sebelum klik tombol', 'Kesalahan', 'error');
        }else{
            swal({
                title: "Konfirmasi Approve",
                text: "Pastikan Qty sudah diberikan sebelum klik ok!",
                icon: "warning",
                
                buttons: true,
            }).then((result) => {
                if (result) {
                    $.ajax({
                        type: "POST",
                        url: base_url('permintaanlogistik/approvedata2'),
                        data: {
                            "id"  : id,
                            "brgKode": brgKode,
                            "brgHarga":brgHarga,
                            "status_barang":status_barang,
                            "id_masuk":id_masuk,
                            "qty_approval" : $('#qty_approval'+id).val()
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
    }