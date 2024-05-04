
$(function () {
    tableFind = $('#tableFind').DataTable({
      bProcessing: true,
      bServerSide: true,
      columnDefs: [{
          "orderable": false,
          "targets": 1
      }],
      lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
      columns: [
          {"data": "TRANS"},
          {"data": "KODE_ASAL",
            render: function (data, type, row) {
                if(!row.KODE_ASAL){
                    return "-";
                }
                else{
                    return data;
                }
            }
          },
          {"data": "TANGGAL_PERMINTAAN",
              render: function (data, type, row) {
                return moment(data).format('YYYY-MM-DD');
            }
          },
          {"data": "PASIEN"},
          {"data": "status"},
          {"data": "btn"},    
      ],
      order: [
          [2, "desc"],
      ],
      ajax: {
          headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          beforeSend: function () {
              if (tableFind.hasOwnProperty('settings')) {
                  tableFind.settings()[0].jqXHR.abort();
              }
          },
          url: base_url('ermradiology/tableFind'),
          data: function (d) {
            d.tgl_transaksi =  $('#tgl_transaksi').val()
            d.pilpasien     =  $('#pilpasien').val()
            d.rirj          =  $('#rirj').val()
          },
          method: 'POST'
      },
      sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
      oLanguage: datatableLang
  });

  $('#tableFind tfoot th').each(function () {
      var title = $('#tableFind tfoot th').eq($(this).index()).text();
      if (title !== "ID") {
          $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
      } else {
          $(this).html('');
      }
  });

  
  tableFind.columns().every(function () {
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

function showLoading() {
    document.querySelector('.overlay').style.display = 'block';
    document.querySelector('.spinner').style.display = 'block';
    // Optionally, disable clicks
    document.body.style.pointerEvents = 'none';
  }

  // Function to hide loading spinner and enable clicks
  function hideLoading() {
    document.querySelector('.overlay').style.display = 'none';
    document.querySelector('.spinner').style.display = 'none';
    // Re-enable clicks
    document.body.style.pointerEvents = 'auto';
  }

function refresh(){
  tableFind.ajax.reload();
}

function sendToIndex(id, nomer, tgl, rirj){
    $.ajax({
      type: "POST",
      url: base_url('ermradiology/putIntoIndex'),
      data: {
          "ID"              : id
          ,"nomer"          : nomer
          ,"tglpermintaan"  : tgl
          ,"rirj"           : rirj
          , '_token'        : $('meta[name="csrf-token"]').attr('content')
      },
      success: function (obj) {
          // console.log(obj);
          $('#notrans').val(obj.response[0].TRANS);
          $('#norm').val(obj.response[0].KD_PASIEN);
          $('#namapasien').val(obj.response[0].PASIEN);
          $('#tglpermintaan').val(moment(obj.response[0].TANGGAL_PERMINTAAN).format('YYYY-MM-DD'));
          if(!obj.response[0].KODE_ASAL){
            $('#kodeasal').val('-');
          }
          else{
            $('#kodeasal').val(obj.response[0].KODE_ASAL);
          }
          $('#mhrnomer').val(obj.response[0].ORDER_LABRAD_ID);
          $('#form-modal').modal('hide');
          if(rirj == 2){
            $('#detailproduk').attr('disabled', false);
          }
          else{
            $('#detailproduk').attr('disabled', true);
            $('#produk').val(obj.response[0].detailrad); 
          }
          $('#koderirj').val(rirj);
      },
      error: function (event, textStatus, errorThrown) {
          pharseError(event, errorThrown);
      }
    });
}