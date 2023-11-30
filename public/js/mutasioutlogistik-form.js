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

    $('#brgKode').on('select2:select', function (e) {
        $('#mbBrgId_hidden').val(e.params.data.id);
        $('#mbBrgNama').val(e.params.data.name);
        //$('#mbBrgKode').val(e.params.data.kode);
        $('#qtyawal').val(e.params.data.qty);
        $('#mbBrgKodeMutasi').val(e.params.data.kode);
        $('#harga').val(e.params.data.harga);
        $('#brgqtyawal').val(e.params.data.brgStok);
        $('#id_keluar').val(e.params.data.id_keluar);
        $('#id_masuk').val(e.params.data.id_masuk);
        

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

});

function tambahdetail(){

    
    var idx         = ($('#idx').val() != '') ? $('#idx').val() : 1;
    var idbarang    = document.getElementById('mbBrgId_hidden').value;
    var nomutasi    = document.getElementById('mbNoMutasi').value;
    var kdbarang    = document.getElementById('mbBrgKodeMutasi').value;
   
    var nmbarang    = document.getElementById('mbBrgNama').value;
    var tglmutasi   = document.getElementById('mbTanggalMutasi').value;
    var asalunitid  = document.getElementById('mbAsalUnit').value;
    var asalunitnm  = document.getElementById('mbAsalUnitNama').value;
    var idunit      = document.getElementById('mbUnit_hidden').value;
    var nmunit      = document.getElementById('mbUnitNama').value;
    var qty         = document.getElementById('qty').value;
    if (!qty || qty.trim() === '') {
        alert('Qty tidak boleh kosong!');
        return;
    }
    var qtyawal     = document.getElementById('qtyawal').value;
    var brgqtyawal  = document.getElementById('brgqtyawal').value;
    var hargaBarang = document.getElementById('hargaBarang').value;
    var id_masuk    = document.getElementById('id_masuk').value;

    var row = '<tr class="trdetail'+idx+'">'+
                '<td hidden>'+idx+'</td>'+
                '<td><center>'+nomutasi+'</center><input type="hidden" id="idbarang'+idx+'" value="'+idbarang+'"><input type="hidden" id="nomutasi'+idx+'" value="'+nomutasi+'"></td>'+
                '<td><center>'+kdbarang+'</center><input type="hidden" id="kdbarang'+idx+'" value="'+kdbarang+'"> <input type="hidden" id="id_masuk'+idx+'" value="'+id_masuk+'"></td> '+
                '<td><center>'+nmbarang+'</center><input type="hidden" id="nmbarang'+idx+'" value="'+nmbarang+'"></td>'+
                '<td><center>'+tglmutasi+'</center><input type="hidden" id="tglmutasi'+idx+'" value="'+tglmutasi+'"></td>'+
                '<td><center>'+asalunitnm+'</center><input type="hidden" id="asalunitid'+idx+'" value="'+asalunitid+'"><input type="hidden" id="asalunitnm'+idx+'" value="'+asalunitnm+'"></td>'+
                '<td><center>'+nmunit+'</center><input type="hidden" id="idunit'+idx+'" value="'+idunit+'"><input type="hidden" id="nmunit'+idx+'" value="'+nmunit+'"></td>'+
                '<td><center>'+qty+'</center><input type="hidden" id="brgqtyawal'+idx+'" value="'+brgqtyawal+'"><input type="hidden" id="qtyawal'+idx+'" value="'+qtyawal+'"></td><input type="hidden" id="idunit'+idx+'" value="'+qty+'"><input type="hidden" id="qty'+idx+'" value="'+qty+'"></td>'+
                '<td><center>'+hargaBarang+'</center><input type="hidden" id="hargabarang'+idx+'" value="'+hargaBarang+'"><input type="hidden" id="qty'+idx+'" value="'+qty+'"></td>'+
                '<td class="deleterow" style="color:red;"><center><i class="icon-close"></i></center></td>'+
              '</tr>';
    $('#tableDetail').append(row);
    idx++;
    $('#idx').val(idx);
    $('#mbBrgId').val('').trigger('change');

    $('#qty').val('');

}

// function tambahdetailout(){
//     var idx         = ($('#idx').val() != '') ? $('#idx').val() : 1;
//     var idbarang    = document.getElementById('mbBrgId_hidden').value;
//     var nomutasi    = document.getElementById('mbNoMutasi').value;
//     var kdbarang    = document.getElementById('mbBrgKodeMutasi').value;
//     var id_keluar   = document.getElementById('id_keluar').value;
//     var nmbarang    = document.getElementById('mbBrgNama').value;
//     var tglmutasi   = document.getElementById('mbTanggalMutasi').value;
//     var asalunitid  = document.getElementById('mbAsalUnit').value;
//     var asalunitnm  = document.getElementById('mbAsalUnitNama').value;
//     var idunit      = document.getElementById('mbUnit_hidden').value;
//     var nmunit      = document.getElementById('mbUnitNama').value;
//     var qty         = document.getElementById('qty').value;
//     var qtyawal     = document.getElementById('qtyawal').value;
//     var brgqtyawal  = document.getElementById('brgqtyawal').value;
//     var hargaBarang = document.getElementById('hargaBarang').value;
//     var hargaawal   = document.getElementById('harga').value;
//     var mutasilama  = document.getElementById('mutasilama').value;

//     var row = '<tr class="trdetail'+idx+'">'+
//                 '<td hidden>'+idx+'</td>'+
//                 '<td><center>'+nomutasi+'</center><input type="hidden" id="idbarang'+idx+'" value="'+idbarang+'"><input type="hidden" id="nomutasi'+idx+'" value="'+nomutasi+'"></td>'+
//                 '<td><center>'+kdbarang+'</center><input type="hidden" id="id_keluar'+idx+'" value="'+id_keluar+'"><input type="hidden" id="kdbarang'+idx+'" value="'+kdbarang+'"></td>'+
//                 '<td><center>'+nmbarang+'</center><input type="hidden" id="nmbarang'+idx+'" value="'+nmbarang+'"></td>'+
//                 '<td><center>'+tglmutasi+'</center><input type="hidden" id="tglmutasi'+idx+'" value="'+tglmutasi+'"><input type="hidden" id="mutasilama'+idx+'" value="'+mutasilama+'"></td>'+
//                 '<td><center>'+asalunitnm+'</center><input type="hidden" id="asalunitid'+idx+'" value="'+asalunitid+'"><input type="hidden" id="asalunitnm'+idx+'" value="'+asalunitnm+'"></td>'+
//                 '<td><center>'+nmunit+'</center><input type="hidden" id="idunit'+idx+'" value="'+idunit+'"><input type="hidden" id="nmunit'+idx+'" value="'+nmunit+'"></td>'+
//                 '<td><center>'+qty+'</center><input type="hidden" id="brgqtyawal'+idx+'" value="'+brgqtyawal+'"><input type="hidden" id="qtyawal'+idx+'" value="'+qtyawal+'"></td><input type="hidden" id="idunit'+idx+'" value="'+qty+'"><input type="hidden" id="qty'+idx+'" value="'+qty+'"></td>'+
//                 '<td><center>'+hargaBarang+'</center><input type="hidden" id="hargabarang'+idx+'" value="'+hargaBarang+'"><input type="hidden" id="hargaawal'+idx+'" value="'+hargaawal+'"></td>'+
//                 '<td class="deleterow" style="color:red;"><center><i class="icon-close"></i></center></td>'+
//               '</tr>';
//     $('#tableDetail2').append(row);
//     idx++;
//     $('#idx').val(idx);
//     $('#mbBrgId').val('').trigger('change');

// }

$(document).on('click', '.deleterow', function() {
    var idx = $(this).closest('tr').attr('class').replace('trdetail', '');
    
    $('.trdetail' + idx).remove();
});

$(document).on('click', '.deleterow2', function() {
    var idx = $(this).closest('tr').attr('class').replace('trdetail2', '');
    
    $('.trdetail2' + idx).remove();
});



function submit() {
    getMoney();

    var tabel = document.getElementById('tableDetail');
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
    $("#form_mutasiawal").ajaxForm({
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



// function submitout() {
//     getMoney();

//     var tabel = document.getElementById('tableDetail2');
//     var nrow = tabel.rows.length; 

//     var requestData = {
//         "request": true,
//         "detail": [] 
//     };

//     var idxidx=[];
//     for(var i=1;i<nrow;i++){
//         var nmut            = 'nomutasi'+tabel.rows[i].cells[0].innerHTML;
//         var valnmut         = $('#'+nmut).val();
//         var idbrg           = 'idbarang'+tabel.rows[i].cells[0].innerHTML;
//         var validbrg        = $('#'+idbrg).val();  
//         var kdbrg           = 'kdbarang'+tabel.rows[i].cells[0].innerHTML;
//         var valkdbrg        = $('#'+kdbrg).val();
//         var nmbrg           = 'nmbarang'+tabel.rows[i].cells[0].innerHTML;
//         var valnmbrg        = $('#'+nmbrg).val();
//         var tglmt           = 'tglmutasi'+tabel.rows[i].cells[0].innerHTML;
//         var valtglmt        = $('#'+tglmt).val();
//         var auniid          = 'asalunitid'+tabel.rows[i].cells[0].innerHTML;
//         var valauniid       = $('#'+auniid).val();
//         var auninm          = 'asalunitnm'+tabel.rows[i].cells[0].innerHTML;
//         var valauninm       = $('#'+auninm).val();
//         var idunit          = 'idunit'+tabel.rows[i].cells[0].innerHTML;
//         var validunit       = $('#'+idunit).val();
//         var nmunit          = 'nmunit'+tabel.rows[i].cells[0].innerHTML;
//         var valnmunit       = $('#'+nmunit).val();
//         var qtyawal         = 'qtyawal'+tabel.rows[i].cells[0].innerHTML;
//         var valqtyawal      = $('#'+qtyawal).val();
//         var brgqtyawal      = 'brgqtyawal'+tabel.rows[i].cells[0].innerHTML;
//         var valbrgqtyawal   = $('#'+brgqtyawal).val();
//         var qty             = 'qty'+tabel.rows[i].cells[0].innerHTML;
//         var valqty          = $('#'+qty).val();
//         var hargaawal       = 'hargaawal'+tabel.rows[i].cells[0].innerHTML;
//         var valhargaawal    = $('#'+hargaawal).val();
//         var harga           = 'hargabarang'+tabel.rows[i].cells[0].innerHTML;
//         var valharga        = $('#'+harga).val();
//         var id_keluar       = 'id_keluar'+tabel.rows[i].cells[0].innerHTML;
//         var valid_keluar    = $('#'+id_keluar).val();
//         var mutasilama      = 'mutasilama'+tabel.rows[i].cells[0].innerHTML;
//         var valmutasilama   = $('#'+mutasilama).val();
//         var id_masuk      = 'id_masuk'+tabel.rows[i].cells[0].innerHTML;
//         var valid_masuk   = $('#'+id_masuk).val();

//         idxidx[i] = tabel.rows[i].cells[0].innerHTML;

//         var detail = {
//             'mutasi'        : valnmut,
//             'idBrg'         : validbrg,
//             'kdBrg'         : valkdbrg,
//             'nmBrg'         : valnmbrg,
//             'tglMut'        : valtglmt,
//             'aUniId'        : valauniid,
//             'aUniNm'        : valauninm,
//             'uniId'         : validunit,
//             'uniNm'         : valnmunit,
//             'qty'           : valqty,
//             'qtyawal'       : valqtyawal,
//             'brgqtyawal'    : valbrgqtyawal,
//             'hargaawal'     : valhargaawal,
//             'harga'         : valharga,
//             'id_keluar'     : valid_keluar,
//             'mutasilama'    : valmutasilama,
//             'id_masuk'      : valid_masuk
//         };

//         requestData.detail.push(detail);
//     }

//     var ajaxData = {
//         "data": JSON.stringify(requestData)
//     };
//     $("#form_mutasiout").ajaxForm({
//         type: "POST",
//         url: $("#form_mutasiawal").attr('action'),
//         data: ajaxData,
//         beforeSend: function (result) {
//             disabled();
//         },
//         success: function (obj) {
//             // console.log(obj);
//             enabled();
//             if (obj.metadata.code === 200) {
//                 toastbs(obj.metadata.message, 'Berhasil', 'success');
//                 tableMain.ajax.reload();
//                 $('#form-modal').modal("hide");
//             } else {
//                 toastbs(obj.metadata.message, 'Kesalahan', 'error');
//             }
//             setMoney();
//         },
//         error: function (event, textStatus, errorThrown) {
//             enabled();
//             pharseError(event, errorThrown);
//         }
//     });
// }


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

function addharga(val){ 
    var harga     = document.getElementById('harga').value;
    //var qty     = document.getElementById('qty').value;

   
  

    //console.log(tgltest);
    document.getElementById('hargaBarang').value = harga;
}



