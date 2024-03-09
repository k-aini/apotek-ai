
$(function () {
    $(".btn-refresh").click(function () {
        tableMain.ajax.reload();
    });

    tableMain = $('#tableMain').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false,
            "targets": 1
        }],
        lengthMenu: [[1, 2, 3], [1, 2, 3]],
        columns: [
            {"data": "PatientMainDicomTags.PatientID"},
            {"data": "PatientMainDicomTags.PatientName"},
            {
                "data": "PatientMainDicomTags.PatientBirthDate",
                render: function (data, type, row) {
                    return moment(data).format('YYYY-MM-DD');
                }
            },
            {"data": "MainDicomTags.StudyDescription"},
            {
                "data": "MainDicomTags.StudyDate",
                render: function (data, type, row) {
                    return moment(data).format('YYYY-MM-DD');
                }
            },
            {"data": "PatientMainDicomTags.PatientSex"}
        ],
        order: [
            [4, "desc"],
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
            url: base_url('dicomreader/tableMain'),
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

    $('#tableMain tbody').on( 'click', 'tr', function () {
        showLoading();
        // console.log(tableMain.row( this ).data());
        var series = tableMain.row( this ).data().Series;
        var patient = tableMain.row( this ).data().PatientMainDicomTags.PatientID + '.' + tableMain.row( this ).data().PatientMainDicomTags.PatientName;
        $('#patient').empty();
        $('#patient').append(patient);
        $('#idStudi').val(tableMain.row( this ).data().ID);
        $('#tglStudi').val(tableMain.row( this ).data().MainDicomTags.StudyDate.replace(/^(\d{4})(\d{2})(\d{2})$/, '$1-$2-$3'));
        $('#tglLahir').val(tableMain.row( this ).data().PatientMainDicomTags.PatientBirthDate.replace(/^(\d{4})(\d{2})(\d{2})$/, '$1-$2-$3'));
        $('#nmStudy').val(tableMain.row( this ).data().MainDicomTags.StudyDescription);
        $('#countser').val(tableMain.row( this ).data().Series.length);

        $.ajax({
            type: "POST",
            url: base_url('dicomreader/showSeries'),
            data: {
                "series": series.toString()
                , "patient": patient
                , '_token' : $('meta[name="csrf-token"]').attr('content')
            },
            success: function (obj) {
                hideLoading();
                $('#bodySeries').empty();
                for(var i=0;i<obj.data.length;i++){
                    // console.log(obj.data[i]);
                    if (obj.hasOwnProperty('data') && Array.isArray(obj.data) && obj.data[i] && obj.data[i].hasOwnProperty('ID')) {
                        var row = '<tr class="trdetail'+i+'" onclick="saveInstances(\'' + obj.data[i].ID + '\', \'' + obj.data[i].Instances + '\', \'' + obj.data[i].MainDicomTags.SeriesNumber + '\')">'+
                        '<td hidden>'+i+'</td>'+
                        '<td>'+obj.data[i].MainDicomTags.SeriesNumber+'</td>'+
                        '<td>'+obj.data[i].MainDicomTags.Modality+'</td>'+
                        '<td>'+obj.data[i].MainDicomTags.StationName+'</td> '+
                        '<td>'+moment(obj.data[i].MainDicomTags.SeriesDate).format('YYYY-MM-DD')+'</td>'+
                        '<td>'+obj.data[i].MainDicomTags.SeriesInstanceUID+'</td> '+
                        '<td>'+obj.data[i].Instances+'</td> '+
                        '</tr>';
                    } else {
                        var row = '';
                        $('#pasien').val(obj.data[i]);
                    }
                    $('#tableSeries').append(row);
                }
            },
            error: function (event, textStatus, errorThrown) {
                pharseError(event, errorThrown);
            }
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

function saveInstances(ID, Instances, NoSer){
    // console.log(CountSer);
    swal({
        title: "Konfirmasi Proses",
        text: "Proses pengambilan DICOM",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            showLoading();
            $.ajax({
                type: "POST",
                url: base_url('dicomreader/saveInstances'),
                data: {
                    "ID"        : ID
                    ,"instances": Instances
                    ,"countser" : $('#countser').val()
                    ,"noser"    : NoSer
                    ,"idstudi"  : $('#idStudi').val()
                    ,"pasien"   : $('#pasien').val()
                    ,"studitgl" : $('#tglStudi').val()
                    ,"lahirtgl" : $('#tglLahir').val()
                    ,"studinm"  : $('#nmStudy').val()
                    , '_token'  : $('meta[name="csrf-token"]').attr('content')
                },
                success: function (obj) {
                    // console.log(obj);
                    if (obj.metadata.code === 200) {
                        // $(".btn-refresh").click();
                        hideLoading();
                        swal("Selamat!", obj.metadata.message, "success");
                        setTimeout(function() {
                            location.reload();
                        }, 2000);
                    } else {
                        hideLoading();
                        swal("Peringatan!", obj.metadata.message, "warning");
                    }
                    
                },
                error: function (event, textStatus, errorThrown) {
                    pharseError(event, errorThrown);
                }
            });
        }
    });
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
                url: base_url('dicomreader/deleteData'),
                data: {
                    "id": id
                    , "stat": "delete"
                    , '_token': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (obj) {
                    if (obj.metadata.code === 200) {
                        $(".btn-refresh").click();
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