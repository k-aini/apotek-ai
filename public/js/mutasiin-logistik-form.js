$(function () {
    $(".btn-submit").click(function () {
        submitin();
    });

    SetAutoSelect2("reference/getUnit/", $('#mbiUnit_hidden').val(), "mbiUnit");

    $("#mbiBrgId").select2({
        placeholder: 'Pilih Barang',
        dropdownParent: $("#form-modal"),
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getLogistikperunit/'),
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

    $('#mbiBrgId').on('select2:select', function (e) {
        $('#mbiBrgId_hidden').val(e.params.data.id);
        $('#mbiBrgNama').val(e.params.data.name);
        $('#mbiBrgKode').val(e.params.data.kode);
        $('#mbiBrgKodeMutasi').val(e.params.data.kode);
        $('#mbiAsalUnit').val(e.params.data.idunit);
        $('#mbiAsalUnitNama').val(e.params.data.nmunit);
        $('#qtyawal').val(e.params.data.qtyawal);
        $('#harga').val(e.params.data.harga);

        var idmutasi  = $('#mbiUnit_hidden').val();
        var tgl2      = new Date();
        var bln       = tgl2.getMonth() + 1;
        var tgl3      = tgl2.getDate();
        var thn       = tgl2.getFullYear();

        document.getElementById('mbiNoMutasi').value = idmutasi + '-' + bln + tgl3 + thn;
        // document.getElementById('mbiBrgKodeMutasi').value = e.params.data.kdlm + '-' + idmutasi;
        document.getElementById('mbiBrgKodeMutasi').value = e.params.data.kode;
    });

    $("#mbiUnit").select2({
        placeholder: 'Pilih Unit',
        dropdownParent: $("#form-modal"),
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getUnit/'),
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

    $('#mbiUnit').on('select2:select', function (e) {
        $('#mbiUnit_hidden').val(e.params.data.id);
        $('#mbiUnitNama').val(e.params.data.name);
        
        $('#mbiUnit').prop('disabled', true);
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
            {"data": "idMutasi"},
            {"data": "brgNama"},
            {"data": "tgl_mutasi"},
            {"data": "unitAwal"},
            {"data": "qty"},
            {"data": "kondisi"},
            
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
            url: base_url('mutasiinlogistik/tableListBarang'),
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

function SetAutoSelect2(url, idx, field){
    $.ajax({
        type: "GET",
        url: url,
        data: ({
            id: idx
        }),
        dataType: "json",
        success: function(data) {
            // console.log(data);
          if (data.results[0].id) {
            // Set selected
            var $newOption = $("<option selected='selected'></option>").val(data.results[0].id).text(data.results[0].text);
            $("#" + field).append($newOption).trigger('change');
          } else {
            $('#' + field).val(null).trigger('change');
          }
  
        }
      });
}

function tambahdetailin(){
    var idx         = ($('#idx').val() != '') ? $('#idx').val() : 1;
    var idbarang    = document.getElementById('mbiBrgId_hidden').value;
    var nomutasi    = document.getElementById('mbiNoMutasi').value;
    var kdbarang    = document.getElementById('mbiBrgKodeMutasi').value;
    var nmbarang    = document.getElementById('mbiBrgNama').value;
    var tglmutasi   = document.getElementById('mbiTanggalMutasi').value;
    var asalunitid  = document.getElementById('mbiAsalUnit').value;
    var asalunitnm  = document.getElementById('mbiAsalUnitNama').value;
    var idunit      = document.getElementById('mbiUnit_hidden').value;
    var qty         = document.getElementById('qty').value;
    var kondisi1    = document.getElementById('kondisi').value;
    if (kondisi1 == 0) {
        kondisi = 'BARU';
    } else if (kondisi1 == 1) {
        kondisi = 'RUSAK';
    }

    var nmunit      = document.getElementById('mbiUnitNama').value;
    var harga       = document.getElementById('hargaBarang').value;

    var row = '<tr class="trdetail'+idx+'">'+
                '<td hidden>'+idx+'</td>'+
                '<td><center>'+nomutasi+'</center><input type="hidden" id="idbarang'+idx+'" value="'+idbarang+'"><input type="hidden" id="nomutasi'+idx+'" value="'+nomutasi+'"></td>'+
                '<td><center>'+kdbarang+'</center><input type="hidden" id="kdbarang'+idx+'" value="'+kdbarang+'"></td>'+
                '<td><center>'+nmbarang+'</center><input type="hidden" id="nmbarang'+idx+'" value="'+nmbarang+'"></td>'+
                '<td><center>'+tglmutasi+'</center><input type="hidden" id="tglmutasi'+idx+'" value="'+tglmutasi+'"></td>'+
                '<td><center>'+asalunitnm+'</center><input type="hidden" id="asalunitid'+idx+'" value="'+asalunitid+'"><input type="hidden" id="asalunitnm'+idx+'" value="'+asalunitnm+'"></td>'+
                '<td><center>'+nmunit+'</center><input type="hidden" id="idunit'+idx+'" value="'+idunit+'"><input type="hidden" id="nmunit'+idx+'" value="'+nmunit+'"></td>'+
                '<td><center>'+qty+'</center><input type="hidden" id="harga'+idx+'" value="'+harga+'"><input type="hidden" id="qty'+idx+'" value="'+qty+'"></td>'+
                '<td><center>'+kondisi+'</center><input type="hidden" id="kondisi'+idx+'" value="'+kondisi1+'"><input type="hidden" id="kondisi1'+idx+'" value="'+kondisi+'"></td>'+
                '<td class="deleterow" style="color:red;"><center><i class="icon-close"></i></center></td>'+
              '</tr>';
    $('#tableDetail').append(row);
    idx++;
    $('#idx').val(idx);
    $('#mbiBrgId').val('').trigger('change');

}

$(document).on('click', '.deleterow', function() {
    var idx = $(this).closest('tr').attr('class').replace('trdetail', '');
    
    $('.trdetail' + idx).remove();
});

function printQR(id){
    $('#idbarang').val(id);
    document.getElementById('printqr').click();
}

function submitin() {
    getMoney();

    var tabel = document.getElementById('tableDetail');
    var nrow = tabel.rows.length;

    var requestData = {
        "request": true,
        "detail": [] 
    };

    var idxidx=[];
    for(var i=1;i<nrow;i++){
        var nmut       = 'nomutasi'+tabel.rows[i].cells[0].innerHTML;
        var valnmut    = $('#'+nmut).val();
        var idbrg      = 'idbarang'+tabel.rows[i].cells[0].innerHTML;
        var validbrg   = $('#'+idbrg).val();     
        var kdbrg      = 'kdbarang'+tabel.rows[i].cells[0].innerHTML;
        var valkdbrg   = $('#'+kdbrg).val();
        var tglmt      = 'tglmutasi'+tabel.rows[i].cells[0].innerHTML;
        var valtglmt   = $('#'+tglmt).val();
        var auniid     = 'asalunitid'+tabel.rows[i].cells[0].innerHTML;
        var valauniid  = $('#'+auniid).val();
        var idunit     = 'idunit'+tabel.rows[i].cells[0].innerHTML;
        var validunit  = $('#'+idunit).val();
        var qty        = 'qty'+tabel.rows[i].cells[0].innerHTML;
        var valqty     = $('#'+qty).val();
        var kondisi    = 'kondisi'+tabel.rows[i].cells[0].innerHTML;
        var valkondisi = $('#'+kondisi).val();
        var harga      = 'harga'+tabel.rows[i].cells[0].innerHTML;
        var valharga   = $('#'+harga).val();

        idxidx[i] = tabel.rows[i].cells[0].innerHTML;

        var detail = {
            'mutasi'    : valnmut,
            'idBrg'     : validbrg,
            'kdBrg'     : valkdbrg,
            'tglMut'    : valtglmt,
            'aUniId'    : valauniid,
            'uniId'     : validunit,
            'qty'       : valqty,
            'kondisi'   : valkondisi,
            'harga'     : valharga,
        };

        requestData.detail.push(detail);
    }

    var ajaxData = {
        "data": JSON.stringify(requestData)
    };
    $("#form_mutasiin").ajaxForm({
        type: "POST",
        url: $("#form_mutasiin").attr('action'),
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

function addharga(val){ 
    var qtyawal     = document.getElementById('qtyawal').value;
    var harga       = document.getElementById('harga').value;
    var qty         = document.getElementById('qty').value;

   
  

    //console.log(tgltest);
    document.getElementById('hargaBarang').value = ( harga/ qtyawal )* qty;
}

