
$(function () {
    tableCetakSeries = $('#tableCetakSeries').DataTable({
      bProcessing: true,
      bServerSide: true,
      columnDefs: [{
          "orderable": false,
          "targets": 1
      }],
      lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
      columns: [
          {"data": "bilTglTrans"},
          {"data": "bilNoTrans"},
          {"data": "patIdBaca"},
          {"data": "patNmBaca"},
          {"data": "bilKdProduk"},
          {"data": "generate"},
          {"data": "btn"},    
      ],
      order: [
          [0, "desc"],
      ],
      ajax: {
          headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          beforeSend: function () {
              if (tableCetakSeries.hasOwnProperty('settings')) {
                  tableCetakSeries.settings()[0].jqXHR.abort();
              }
          },
          url: base_url('explorer/tablePerSeries'),
          data: function (d) {
            d.idstud =  $('#idStudBaca').val()
          },
          method: 'POST'
      },
      sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
      oLanguage: datatableLang
  });

  $('#tableCetakSeries tfoot th').each(function () {
      var title = $('#tableCetakSeries tfoot th').eq($(this).index()).text();
      if (title !== "ID") {
          $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
      } else {
          $(this).html('');
      }
  });

  
  tableCetakSeries.columns().every(function () {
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

function printPerSeries(id){
    $.ajax({
        type: "POST",
        url: base_url('explorer/cetakSeries'),
        data: {
            "idSerBaca": id,
            "stat": "printdata",
            '_token': $('meta[name="csrf-token"]').attr('content')
        },
        success: function (response) {
            // Assuming response is a blob PDF
            const blob = new Blob([response], { type: 'application/pdf' });
            const url = URL.createObjectURL(blob);
            window.open(url, '_blank');
        },
        error: function (event, textStatus, errorThrown) {
            console.error('Error:', textStatus, errorThrown);
            toastbs('An error occurred while processing your request.', 'Error', 'error');
        },
        xhrFields: {
            responseType: 'blob' // This ensures the response is treated as binary
        }
    });
}

function GenerateQR(id, notrans){
    $.ajax({
        type: "POST",
        url: base_url('explorer/generateQR'),
        data: {
             "id": id
            ,"notrans": notrans
            ,"stat": "importgambar"
            , '_token': $('meta[name="csrf-token"]').attr('content')
        },
        success: function (obj) {
            if (obj.metadata.code === 200) {
                console.log(obj.response);
                tableCetakSeries.ajax.reload();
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
