$(function () {
    $(".btn-submit").click(function () {
        submit();
    });

    $("#pinjIdListBrg").select2({
        placeholder: 'Pilih Barang',
        dropdownParent: $("#form-modal"),
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getBarangperunit'),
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

    $('#pinjIdListBrg').on('select2:select', function (e) {
        $('#pinjIdListBrg_hidden').val(e.params.data.id);
        $('#pinjKdBrgMutasi').val(e.params.data.kode);
        $('#pinjNmBarang').val(e.params.data.name);
        $('#pinjUnit').val(e.params.data.idunit);
        $('#pinjUnitNama').val(e.params.data.nmunit);
    });

    $("#pinjUnitTujuan").select2({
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

    $('#pinjUnitTujuan').on('select2:select', function (e) {
        $('#pinjUnitTujuan_hidden').val(e.params.data.id);
        $('#pinjUnitTujuanNama').val(e.params.data.name);
    });

    tableValidasi = $('#tableValidasi').DataTable({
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
            {"data": "brgMerk"},
            {"data": "brgTipe"},
            {"data": "brgSN"},
            {
                "data": "brgHarga",
                render: function (data, type, row) {
                    return numeral(data).format('0,0');
                },
                className: 'text-center'
            },
            {"data": "brgGaransi"},
            {"data": "checkbox"}
        ],
        order: [
            [0, "asc"],
        ],
        ajax: {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function () {
                if (tableValidasi.hasOwnProperty('settings')) {
                    tableValidasi.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('inputaset/tableValidasi'),
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });

    $('#tableValidasi tfoot th').each(function () {
        var title = $('#tableValidasi tfoot th').eq($(this).index()).text();
        if (title !== "ID") {
            $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
        } else {
            $(this).html('');
        }
    });
    tableValidasi.columns().every(function () {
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
    var idbrg       = document.getElementById('pinjIdListBrg_hidden').value;
    var kdbrg       = document.getElementById('pinjKdBrgMutasi').value;
    var nmbrg       = document.getElementById('pinjNmBarang').value;
    var unibrg      = document.getElementById('pinjUnit').value;
    var uninm       = document.getElementById('pinjUnitNama').value;
    var unitid      = document.getElementById('pinjUnitTujuan_hidden').value;
    var untnm       = document.getElementById('pinjUnitTujuanNama').value;
    var tgbrg       = document.getElementById('pinjTanggal').value;
    var kdpjm      = document.getElementById('pinjKodePinjam').value;

    var form = document.getElementById("form_add");
    var inputs = form.querySelectorAll("input, select");

    for (var i = 0; i < inputs.length; i++) {
        if(inputs[i].id != 'pinjId'){
            if(inputs[i].type != "hidden"){
                if (inputs[i].value === "") {
                    toastbs("Silahkan isi semua inputan", 'Kesalahan', 'error');
                    inputs[i].style.border = "2px solid red";
                    return false;
                }
            }
        }
    }

    var row = '<tr class="trdetail'+idx+'">'+
                '<td hidden>'+idx+'</td>'+
                '<td><center>'+kdbrg+'</center><input type="hidden" id="kdbrg'+idx+'" value="'+kdbrg+'"><input type="hidden" id="idbrg'+idx+'" value="'+idbrg+'"></td>'+
                '<td><center>'+nmbrg+'</center><input type="hidden" id="unibrg'+idx+'" value="'+unibrg+'"><input type="hidden" id="nmbrg'+idx+'" value="'+nmbrg+'"></td>'+
                '<td><center>'+untnm+'</center><input type="hidden" id="uninm'+idx+'" value="'+uninm+'"><input type="hidden" id="untnm'+idx+'" value="'+untnm+'"></td>'+
                '<td><center>'+tgbrg+'</center><input type="hidden" id="unitid'+idx+'" value="'+unitid+'"><input type="hidden" id="tgbrg'+idx+'" value="'+tgbrg+'"><input type="hidden" id="kdpjm'+idx+'" value="'+kdpjm+'"></td>'+
                '<td class="deleterow" style="color:red;"><center><i class="icon-close"></i></center></td>'+
              '</tr>';
    $('#tableDetail').append(row);
    idx++;
    $('#idx').val(idx);
    $('#pinjIdListBrg').val('').trigger('change');

}


function getkodepinjam(val){
    console.log(val);
    var uni     = document.getElementById('pinjUnitTujuan').value;
    var una     = document.getElementById('pinjIdListBrg').value;
    var tgl2    = new Date(val);
    var bln     = tgl2.getMonth() + 1;
    var tgl3    = tgl2.getDate();
    var thn     = tgl2.getFullYear();
   
    document.getElementById('pinjKodePinjam').value = una + uni + '-' + tgl3 + bln + thn;
}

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

function submit() {
    getMoney();
    var edit = $('#editdata').val();
    if(edit == 1){
        $("#form_add").ajaxForm({
            type: "POST",
            url: $("#form_add").attr('action'),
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
    else{
        var tabel = document.getElementById('tableDetail');
        var nrow = tabel.rows.length;
    
        var requestData = {
            "request": true,
            "detail": [] 
        };
    
        var idxidx=[];
        for(var i=1;i<nrow;i++){
            var jns     = 'jnsbrg'+tabel.rows[i].cells[0].innerHTML;
            var valjns  = $('#'+jns).val();
            var kdb     = 'kdebrg'+tabel.rows[i].cells[0].innerHTML;
            var valkdb  = $('#'+kdb).val();
            var uni     = 'unibrg'+tabel.rows[i].cells[0].innerHTML;
            var valuni  = $('#'+uni).val();
            var nma     = 'nmabrg'+tabel.rows[i].cells[0].innerHTML;
            var valnma  = $('#'+nma).val();
            var tgl     = 'tglbrg'+tabel.rows[i].cells[0].innerHTML;
            var valtgl  = $('#'+tgl).val();
            var mrk     = 'mrkbrg'+tabel.rows[i].cells[0].innerHTML;
            var valmrk  = $('#'+mrk).val();
            var hrg     = 'hrgbrg'+tabel.rows[i].cells[0].innerHTML;
            var valhrg  = $('#'+hrg).val();
            var tip     = 'tipbrg'+tabel.rows[i].cells[0].innerHTML;
            var valtip  = $('#'+tip).val();
            var sst     = 'sstbrg'+tabel.rows[i].cells[0].innerHTML;
            var valsst  = $('#'+sst).val();
            var sup     = 'supbrg'+tabel.rows[i].cells[0].innerHTML;
            var valsup  = $('#'+sup).val();
            var grs     = 'grsbrg'+tabel.rows[i].cells[0].innerHTML;
            var valgrs  = $('#'+grs).val();
            var snu     = 'snbrg'+tabel.rows[i].cells[0].innerHTML;
            var valsnu  = $('#'+snu).val();
    
            idxidx[i] = tabel.rows[i].cells[0].innerHTML;
    
            var detail = {
                'brgJenis'      : valjns,
                'brgKode'       : valkdb,
                'brgUnit'       : valuni,
                'brgNama'       : valnma,
                'brgTglTerima'  : valtgl,
                'brgMerk'       : valmrk,
                'brgHarga'      : valhrg,
                'brgTipe'       : valtip,
                'brgMasaSusut'  : valsst,
                'brgSupp'       : valsup,
                'brgGaransi'    : valgrs,
                'brgSN'         : valsnu
            };
    
            requestData.detail.push(detail);
        }
    
        var ajaxData = {
            "data": JSON.stringify(requestData)
        };
        $("#form_add").ajaxForm({
            type: "POST",
            url: $("#form_add").attr('action'),
            data: ajaxData,
            beforeSend: function (result) {
                disabled();
            },
            success: function (obj) {
                enabled();
                console.log(obj);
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
                url: base_url('inputaset/validasiData'),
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