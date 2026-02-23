
$(function () {
    tableListPasien = $('#tableListPasien').DataTable({
      bProcessing: true,
      bServerSide: true,
      columnDefs: [{
          "orderable": false,
          "targets": 1
      }],
      lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
      columns: [
          {"data": "idPerm"},
          {"data": "idBilling"},
          {"data": "idPas"},
          {"data": "namaPas"},
          {"data": "nmProduk"},
          {"data": "tglPerm"},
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
              if (tableListPasien.hasOwnProperty('settings')) {
                  tableListPasien.settings()[0].jqXHR.abort();
              }
          },
          url: base_url('ermradiology/tableListPasien'),
          data: function (d) {
            d.tgl_transaksi =  $('#tgl_transaksi').val()
            d.pilpasien       =  $('#pilpasien').val()
          },
          method: 'POST'
      },
      sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
      oLanguage: datatableLang
  });

  $('#tableListPasien tfoot th').each(function () {
      var title = $('#tableListPasien tfoot th').eq($(this).index()).text();
      if (title !== "ID") {
          $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
      } else {
          $(this).html('');
      }
  });

  
  tableListPasien.columns().every(function () {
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

function printERM(id){
    $('#idRad').val(id);
    document.getElementById('printqr').click();
}