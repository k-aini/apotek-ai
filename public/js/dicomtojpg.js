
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
        // console.log(tableMain.row( this ).data().PatientMainDicomTags);
        var series = tableMain.row( this ).data().Series;
        var patient = tableMain.row( this ).data().PatientMainDicomTags.PatientID + '.' + tableMain.row( this ).data().PatientMainDicomTags.PatientName;
        $('#patient').empty();
        $('#patient').append(patient);

        $.ajax({
            type: "POST",
            url: base_url('dicomreader/showSeries'),
            data: {
                "series": series.toString()
                , '_token': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (obj) {
                $('#bodySeries').empty();
                for(var i=0;i<obj.data.length;i++){
                    // console.log(obj.data[i]);
                    var row = '<tr class="trdetail'+i+'" onclick=gotoViewer("'+obj.data[i].ID+'")>'+
                    '<td hidden>'+i+'</td>'+
                    '<td>'+obj.data[i].MainDicomTags.SeriesNumber+'</td>'+
                    '<td>'+obj.data[i].MainDicomTags.Modality+'</td>'+
                    '<td>'+obj.data[i].MainDicomTags.StationName+'</td> '+
                    '<td>'+moment(obj.data[i].MainDicomTags.SeriesDate).format('YYYY-MM-DD')+'</td>'+
                    '<td>'+obj.data[i].MainDicomTags.SeriesInstanceUID+'</td> '+
                    '<td>'+obj.data[i].Instances+'</td> '+
                    '</tr>';
                    $('#tableSeries').append(row);
                }
            },
            error: function (event, textStatus, errorThrown) {
                pharseError(event, errorThrown);
            }
        });
    });
});

function gotoViewer(ID){
    window.open("http://53.2.0.210:8042/web-viewer/app/viewer.html?series="+ID, "_blank");
}

function prosesDicom(norm, notrans, namapasien){
    // console.log(namapasien);
    var nmpasien = namapasien.replace(/\s/g, '');
    $.ajax({
        type: "POST",
        url: base_url('dicomreader/prosesDicom'),
        data: {
            "norm": norm
            ,"notrans": notrans
            ,"namapasien": nmpasien
            , '_token': $('meta[name="csrf-token"]').attr('content')
        },
        success: function (obj) {
            console.log(obj);
            $(".btn-refresh").click();
            swal('Selamat!', 'Masuk Python', 'success');
        },
        error: function (event, textStatus, errorThrown) {
            pharseError(event, errorThrown);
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