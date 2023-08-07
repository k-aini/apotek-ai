$(function () {
    $(".btn-submit").click(function () {
        submit();
    });

    
    


});

function tambahdetail(){
    
    var idx                 = ($('#idx').val() != '') ? $('#idx').val() : 1;
    var nmLogistik          = document.getElementById('nmLogistik').value;
    var noPermintaan        = document.getElementById('noPermintaan').value;
    var qty                 = document.getElementById('qty').value;
    var spes         = document.getElementById('spes').value;
    var perkiraan_harga     = document.getElementById('perkiraan_harga').value;

console.log('Hasil idx: ' + spes);

    var row = '<tr class="trdetail'+idx+'">'+
                '<td hidden>'+idx+'</td>'+
                '<td><center>'+noPermintaan+    '</center><input type="hidden" id="noPermintaan'+idx+'"       value="'+noPermintaan+'"></td>'+
                '<td><center>'+nmLogistik+        '</center><input type="hidden" id="nmLogistik'+idx+'"           value="'+nmLogistik+'"></td>'+
                '<td><center>'+qty+             '</center><input type="hidden" id="qty'+idx+'"                value="'+qty+'"></td>'+
                '<td><center>'+spes+            '</center><input type="hidden" id="spes'+idx+'"        value="'+spes+'"></td>'+
                '<td><center>'+perkiraan_harga+ '</center><input type="hidden" id="perkiraan_harga'+idx+'"    value="'+perkiraan_harga+'"></td>'+
                '<td class="deleterow" style="color:red;"><center><i class="icon-close"></i></center></td>'+
              '</tr>';
    $('#tableDetail').append(row);
    idx++;
    $('#idx').val(idx);
   // $('#nmLogistik').val('').trigger('change');
    //console.log('Hasil idx: ' + idx);

}



$(document).on('click', '.deleterow', function() {
    var idx = $(this).closest('tr').attr('class').replace('trdetail', '');
    
    $('.trdetail' + idx).remove();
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
        var nmLogistik                  = 'nmLogistik'+tabel.rows[i].cells[0].innerHTML;
        var valnmLogistik                = $('#'+nmLogistik).val();
        var noPermintaan                = 'noPermintaan'+tabel.rows[i].cells[0].innerHTML;
        var valnoPermintaan             = $('#'+noPermintaan).val();  
        var qty                         = 'qty'+tabel.rows[i].cells[0].innerHTML;
        var valqty                      = $('#'+qty).val();
        var spes                        = 'spes'+tabel.rows[i].cells[0].innerHTML;
        var valspes                     = $('#'+spes).val();
        var perkiraan_harga             = 'perkiraan_harga'+tabel.rows[i].cells[0].innerHTML;
        var valperkiraan_harga          = $('#'+perkiraan_harga).val();
        

        idxidx[i] = tabel.rows[i].cells[0].innerHTML;

        var detail = {
            'nmLogistik'            : valnmLogistik,
            'noPermintaan'          : valnoPermintaan,
            'qty'                   : valqty,
            'spes'                  : valspes,
            'perkiraan_harga'       : valperkiraan_harga,
            
            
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
    var unit = $('#unit').val();
    var tgl2 = new Date();
    var bln = tgl2.getMonth() + 1;
    var tgl3 = tgl2.getDate();
    var thn = tgl2.getFullYear();

    var noPermintaan = unit + bln + tgl3 + thn + val;
    document.getElementById('noPermintaan').value = noPermintaan;
}


