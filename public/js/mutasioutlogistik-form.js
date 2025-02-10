$(function () {
    
    $(".btn-submit").click(function () {
        submit();
    });

    $(".btn-submit-out").click(function () {
        submitout();
    });

    $("#brgKode").select2({
        placeholder: 'Pilih Barang',
        dropdownParent: $("#form-modal"), 
        allowClear: true,
        width: '100%',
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
            cache: true
        },
        escapeMarkup: function (markup) {
            return markup;
        }
    });

    // Event listener for select2 selection on brgKode
    $('#brgKode').on('select2:select', function (e) {
        $('#mbBrgId_hidden').val(e.params.data.id);
        $('#mbBrgNama').val(e.params.data.name);
        $('#qtyawal').val(e.params.data.brgStok);
        $('#mbBrgKodeMutasi').val(e.params.data.kode);
        $('#harga').val(e.params.data.harga);
        $('#id_keluar').val(e.params.data.id_keluar);
        $('#id_masuk').val(e.params.data.id_masuk);
        $('#rak_id').val(e.params.data.rak);

        // Call updateNoMutasi immediately after setting values
        updateNoMutasi();
    });

    // Function to update mbNoMutasi based on current idmutasi value
    function updateNoMutasi() {
        var idmutasi = $('#mbUnit_hidden').val();

        if (idmutasi) {
            var tgl2 = new Date();
            var bln = String(tgl2.getMonth() + 1).padStart(2, '0');
            var tgl3 = String(tgl2.getDate()).padStart(2, '0');
            var thn = tgl2.getFullYear();

            var mbNoMutasi = idmutasi + '-' + bln + tgl3 + thn;
            $('#mbNoMutasi').val(mbNoMutasi);
        }
    }

    // Initial call to updateNoMutasi to ensure mbNoMutasi is set if idmutasi is already available
    updateNoMutasi();


    $("#brgKode2").select2({
        placeholder: 'Pilih Barang',
        dropdownParent: $("#form-modal"),
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getLogistikperunit'),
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

    $('#brgKode2').on('select2:select', function (e) {
        $('#mbAsalUnit').val(e.params.data.unit);
        $('#mbAsalUnitNama').val(e.params.data.namaunit);
        $('#mutasilama').val(e.params.data.mutasilama);
        $('#mbBrgId_hidden').val(e.params.data.id);
        $('#mbBrgNama').val(e.params.data.name);
        $('#qtyawal').val(e.params.data.qty);
        $('#mbBrgKodeMutasi').val(e.params.data.kode);
        $('#harga').val(e.params.data.harga);
        $('#brgqtyawal').val(e.params.data.brgStok);
        $('#id_keluar').val(e.params.data.id_keluar);
       // $('#id_masuk').val(e.params.data.id_masuk);

        var idmutasi  = $('#mbUnit_hidden').val();
        //var qty       =$('#qty').val();
        var tgl2      = new Date();
        var bln       = tgl2.getMonth() + 1;
        var tgl3      = tgl2.getDate();
        var thn       = tgl2.getFullYear();

        document.getElementById('mbNoMutasi').value = idmutasi + '-' + bln + tgl3 + thn;
        document.getElementById('mbBrgKodeMutasi').value = e.params.data.kode ;
        //document.getElementById('hargaBarang').value = ( (e.params.data.harga)/ (e.params.data.qty) )* qty;
        
    });

    

   

    $("#mbUnit").select2({
        placeholder: 'Pilih Unit',
        dropdownParent: $("#form-modal"),
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getUnit'),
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

    $('#mbUnit').on('select2:select', function (e) {
        $('#mbUnit_hidden').val(e.params.data.id);
        $('#mbUnitNama').val(e.params.data.name);
        
        $('#mbUnit').prop('disabled', true);
    });

    
    tableListBarang = $('#tableListBarang').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false,
            "targets": 1
        }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        columns: [
            {"data": "brgKode"}, 
            {"data": "brgNama"},
            {"data": "tgl_mutasi"},
            {"data": "unitTujuan"}, 
            {"data": "qty"},
            
        ],
        order: [
            [0, "asc"],
        ],
        ajax: {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function () {
                if (tableListBarang.hasOwnProperty('settings')) {
                    tableListBarang.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('mutasioutLogistik/tableListBarang'),
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });


    $('#tableListBarang tfoot th').each(function () {
        var title = $('#tableListBarang tfoot th').eq($(this).index()).text();
        if (title !== "ID") {
            $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
        } else {
            $(this).html('');
        }
    });
    tableListBarang.columns().every(function () {
        var that = this;
        $('input', this.footer()).on('keyup change', function (ev) {
            //if (ev.keyCode == 13) { //only on enter keypress (code 13)
            that
                .search(this.value)
                .draw();
            //}
        });
    });

             tableDetail = $('#tableDetail').DataTable({
                bProcessing: true,
                bServerSide: true,
                columnDefs: [{
                    "orderable": false,
                    "targets": 1
                }],
                lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
                columns: [
                    {"data": "id"},
                    {"data": "brgKode"}, 
                    {"data": "barang.brgNama"},
                    {"data": "awal.nama"},
                    {"data": "tujuan.nama"}, 
                    {"data": "qty"},    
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
                    url: base_url('mutasioutLogistik/tableDetail'),
                    method: 'POST',
                    data: function (d) {
                        d.nomorMutasi = $('#mbNoMutasi').val(); // Kirim nomor mutasi sebagai data ke server
                    }
                },
                sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
                oLanguage: datatableLang
            });

            $('#tableDetail tfoot th').each(function () {
                var title = $('#tableListBarang tfoot th').eq($(this).index()).text();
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
    getMoney();
    $("#form_mutasiawal").ajaxForm({
        type: "POST",
        url: $("#form_mutasiawal").attr('action'),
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
                $("#qty").val('');
                $("#brgKode").val('');
                $("#mbAsalUnitNama").val('');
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



function submitout() {
    getMoney();

    var tabel = document.getElementById('tableDetail2');
    var nrow = tabel.rows.length; 

    var requestData = {
        "request": true,
        "detail": [] 
    };

    var idxidx=[];
    for(var i=1;i<nrow;i++){
        var nmut            = 'nomutasi'+tabel.rows[i].cells[0].innerHTML;
        var valnmut         = $('#'+nmut).val();
        var idbrg           = 'idbarang'+tabel.rows[i].cells[0].innerHTML;
        var validbrg        = $('#'+idbrg).val();  
        var kdbrg           = 'kdbarang'+tabel.rows[i].cells[0].innerHTML;
        var valkdbrg        = $('#'+kdbrg).val();
        var nmbrg           = 'nmbarang'+tabel.rows[i].cells[0].innerHTML;
        var valnmbrg        = $('#'+nmbrg).val();
        var tglmt           = 'tglmutasi'+tabel.rows[i].cells[0].innerHTML;
        var valtglmt        = $('#'+tglmt).val();
        var auniid          = 'asalunitid'+tabel.rows[i].cells[0].innerHTML;
        var valauniid       = $('#'+auniid).val();
        var auninm          = 'asalunitnm'+tabel.rows[i].cells[0].innerHTML;
        var valauninm       = $('#'+auninm).val();
        var idunit          = 'idunit'+tabel.rows[i].cells[0].innerHTML;
        var validunit       = $('#'+idunit).val();
        var nmunit          = 'nmunit'+tabel.rows[i].cells[0].innerHTML;
        var valnmunit       = $('#'+nmunit).val();
        var qtyawal         = 'qtyawal'+tabel.rows[i].cells[0].innerHTML;
        var valqtyawal      = $('#'+qtyawal).val();
        var brgqtyawal      = 'brgqtyawal'+tabel.rows[i].cells[0].innerHTML;
        var valbrgqtyawal   = $('#'+brgqtyawal).val();
        var qty             = 'qty'+tabel.rows[i].cells[0].innerHTML;
        var valqty          = $('#'+qty).val();
        var hargaawal       = 'hargaawal'+tabel.rows[i].cells[0].innerHTML;
        var valhargaawal    = $('#'+hargaawal).val();
        var harga           = 'hargabarang'+tabel.rows[i].cells[0].innerHTML;
        var valharga        = $('#'+harga).val();
        var id_keluar       = 'id_keluar'+tabel.rows[i].cells[0].innerHTML;
        var valid_keluar    = $('#'+id_keluar).val();
        var mutasilama      = 'mutasilama'+tabel.rows[i].cells[0].innerHTML;
        var valmutasilama   = $('#'+mutasilama).val();
        var id_masuk      = 'id_masuk'+tabel.rows[i].cells[0].innerHTML;
        var valid_masuk   = $('#'+id_masuk).val();

        idxidx[i] = tabel.rows[i].cells[0].innerHTML;

        var detail = {
            'mutasi'        : valnmut,
            'idBrg'         : validbrg,
            'kdBrg'         : valkdbrg,
            'nmBrg'         : valnmbrg,
            'tglMut'        : valtglmt,
            'aUniId'        : valauniid,
            'aUniNm'        : valauninm,
            'uniId'         : validunit,
            'uniNm'         : valnmunit,
            'qty'           : valqty,
            'qtyawal'       : valqtyawal,
            'brgqtyawal'    : valbrgqtyawal,
            'hargaawal'     : valhargaawal,
            'harga'         : valharga,
            'id_keluar'     : valid_keluar,
            'mutasilama'    : valmutasilama,
            'id_masuk'      : valid_masuk
        };

        requestData.detail.push(detail);
    }

    var ajaxData = {
        "data": JSON.stringify(requestData)
    };
    $("#form_mutasiout").ajaxForm({
        type: "POST",
        url: $("#form_mutasiawal").attr('action'),
        data: ajaxData,
        beforeSend: function (result) {
            disabled();
        },
        success: function (obj) {
            // console.log(obj);
            enabled();
            if (obj.metadata.code === 200) {
                toastbs(obj.metadata.message, 'Berhasil', 'success');
                tableMain.ajax.reload();
                $('#form-modal').modal("hide");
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


function validasiData(id) {
    swal({
        title: "Konfirmasi Validasi",
        // text: "Data yang dihapus, tidak dapat dikembalikan!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('mutasiout/validasiData'),
                data: {
                    "id": id
                    , "stat": "validate"
                    , '_token': $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function (result) {
                    disabled();
                },
                success: function (obj) {
                    enabled();
                    if (obj.metadata.code === 200) {
                        $(".btn-refresh").click();
                        toastbs(obj.metadata.message, 'Berhasil', 'success');
                        tableValidasi.ajax.reload();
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

function addharga(val) { 
    var stokAwal = parseInt(document.getElementById('qtyawal').value); 
    var qty = parseInt(val);
    if (qty > stokAwal) {
        alert('Jumlah yang dimasukkan melebihi stok barang yang tersedia.');
        document.getElementById('qty').value = stokAwal; 
    }
}

$(document).ready(function () {
    $(".calendar").datepicker({
        dateFormat: "dd-mm-yyyy", 
        maxDate: new Date(new Date().getFullYear(), new Date().getMonth(), new Date().getDate()), 
        defaultDate: new Date(), 
        changeMonth: true, 
        changeYear: true  
    }).datepicker("setDate", new Date()); 
});



