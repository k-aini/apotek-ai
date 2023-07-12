$(function () {
    $(".btn-submit").click(function () {
        submit();
    });

    if($('#brgUnit_hidden').val() != ''){
        SetAutoSelect2("reference/getUnit/", $('#brgUnit_hidden').val(), "brgUnit");
    }

    $("#brgJenis").select2({
        placeholder: 'Pilih Jenis',
        dropdownParent: $("#form-modal"),
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getJenisaset/'),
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

    $('#brgJenis').on('select2:select', function (e) {
        $('#brgKat').val(e.params.data.kat);
        $('#brgGol').val(e.params.data.gol);
    });

    $("#brgUnit").select2({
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

    $('#brgUnit').on('select2:select', function (e) {
        $('#brgUnit_hidden').val(e.params.data.id);
        
        $('#brgUnit').prop('disabled', true);
    });

    $("#brgSupp").select2({
        placeholder: 'Pilih Supplier',
        dropdownParent: $("#form-modal"),
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getSupplier/'),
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

if($('#editdata').val() == 1){
    SetAutoSelect2("reference/getJenisaset/", $('#brgJenis_hidden').val(), "brgJenis");
    SetAutoSelect2("reference/getSupplier/", $('#brgSupp_hidden').val(), "brgSupp");
}

function tambahdetail(){
    var idx         = ($('#idx').val() != '') ? $('#idx').val() : 1;
    var jnsbrg      = document.getElementById('brgJenis').value;
    var unibrg      = document.getElementById('brgUnit').value;
    var tglbrg      = document.getElementById('brgTanggalTerima').value;
    var nmabrg      = document.getElementById('brgNama').value;
    var mrkbrg      = document.getElementById('brgMerk').value;
    var tipbrg      = document.getElementById('brgTipe').value;
    var snbrg       = document.getElementById('brgSN').value;
    var grsbrg      = document.getElementById('brgGaransi').value;
    var hrgbrg      = document.getElementById('brgHarga').value;
    var sstbrg      = document.getElementById('brgMasaSusut').value;
    var supbrg      = document.getElementById('brgSupp').value;
    var kdebrg      = document.getElementById('brgKode').value;

    var harga       = parseFloat(hrgbrg.replace(/,/g, ""));
    var hrg         = harga.toFixed(2);

    var form = document.getElementById("form_add");
    var inputs = form.querySelectorAll("input, select");

    for (var i = 0; i < inputs.length; i++) {
        if(inputs[i].id != 'brgId'){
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
                '<td><center>'+kdebrg+'</center><input type="hidden" id="jnsbrg'+idx+'" value="'+jnsbrg+'"><input type="hidden" id="kdebrg'+idx+'" value="'+kdebrg+'"></td>'+
                '<td><center>'+nmabrg+'</center><input type="hidden" id="unibrg'+idx+'" value="'+unibrg+'"><input type="hidden" id="nmabrg'+idx+'" value="'+nmabrg+'"></td>'+
                '<td><center>'+mrkbrg+'</center><input type="hidden" id="tglbrg'+idx+'" value="'+tglbrg+'"><input type="hidden" id="mrkbrg'+idx+'" value="'+mrkbrg+'"></td>'+
                '<td><center>'+tipbrg+'</center><input type="hidden" id="hrgbrg'+idx+'" value="'+hrg+'"><input type="hidden" id="tipbrg'+idx+'" value="'+tipbrg+'"></td>'+
                '<td><center>'+snbrg+'</center><input type="hidden" id="sstbrg'+idx+'" value="'+sstbrg+'"><input type="hidden" id="supbrg'+idx+'" value="'+supbrg+'"><input type="hidden" id="grsbrg'+idx+'" value="'+grsbrg+'"><input type="hidden" id="snbrg'+idx+'" value="'+snbrg+'"></td>'+
                '<td class="deleterow" style="color:red;"><center><i class="icon-close"></i></center></td>'+
              '</tr>';
    $('#tableDetail').append(row);
    idx++;
    $('#idx').val(idx);
    $('#brgSN').val('').trigger('change');

}


function addkodebrg(val){
    var kat     = document.getElementById('brgKat').value;
    var gol     = document.getElementById('brgGol').value;
    var jen     = document.getElementById('brgJenis').value;
    var uni     = document.getElementById('brgUnit').value;
    var tgl     = document.getElementById('brgTanggalTerima').value;
    var tgl2    = new Date(tgl);
    var bln     = tgl2.getMonth() + 1;
    var tgl3    = tgl2.getDate();
    var thn     = tgl2.getFullYear();
    var nma     = document.getElementById('brgNama').value;
    
    var kataArray = nma.split(" ");
    var has = "";

    if(kataArray.length === 1){
        has = nma.replace(/([AEIOU])/gi, '');
        has = has.substring(0, 3);
    }
    else{
        for (var i = 0; i < kataArray.length; i++) {
            if (i < 3) {
                has += kataArray[i][0];
            }
        }
    }

    if (val.length > 4) {
        var v = val.substring(val.length - 4);
    }
    else{
        var v = val;

    }
   
    document.getElementById('brgKode').value = has + '-' + kat + gol + jen + uni + '-' + tgl3 + bln + thn + '-' + v;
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