$(function () {
    $(".btn-submit").click(function (e) {
       // e.preventDefault(); // Prevent default form submission
        submit();
    });

    $(".btn-refresh-detail").click(function () {
        tableDetailKontrol.ajax.reload();
    });

        tableDetailKontrol = $('#tableDetailKontrol').DataTable({
            bProcessing: true,
            bServerSide: true,
            columnDefs: [{
                "orderable": false,
                "targets": 4
            }],
            lengthMenu: [[3,10, 25, 50, 100, 250], [3,10, 25, 50, 100, 250]],
            columns: [
                {"data": "id"},
                {
                    "data": "tanggal",
                    render: function (data, type, row) {
                        return tgl_id_short(data);
                    }
                },
                {"data": "kontrol"},
                {"data": "ket"},
                {"data": "keterangan"},
                {"data": "image"},
                // {
                //     "data": "image",
                //     render: function (data, type, row) {
                //         var imageHtml = '';
                //         if (data) {
                //             var images = JSON.parse(data);
                //             images.forEach(function (image) {
                //                 var url = asset("storage/ido/" + image);
                //                 imageHtml += '<a href="#" data-bs-toggle="modal" data-title="View Gambar" data-post-id="' + row.id + '" data-action-url="ppi/formGambarIdo" data-bs-target="#form-modal2">';
                //                 imageHtml += '<img src="' + url + '" border="0" width="40" class="img-rounded" align="center" style="margin: 2px;" />';
                //                 imageHtml += '</a>';
                //             });
                //         } else {
                //             var url = asset("storage/image/image-14.png");
                //             imageHtml = '<a href="#" data-bs-toggle="modal" data-title="View Gambar" data-post-id="' + row.id + '" data-action-url="ppi/formGambarIdo" data-bs-target="#form-modal2">';
                //             imageHtml += '<img src="' + url + '" border="0" width="40" class="img-rounded" align="center" style="margin: 2px;" />';
                //             imageHtml += '</a>';
                //         }
                //         return imageHtml;
                //     }
                // },
                {"data": "btn"}
            ],
            order: [
                [0, "asc"],
            ],
            ajax: {
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function () {
                    if (tableDetailKontrol.hasOwnProperty('settings')) {
                        tableDetailKontrol.settings()[0].jqXHR.abort();
                    }
                },
                url: base_url('ppi/tableDetailKontrol'),
                data: function (d) {
                    d.id = $("#id").val();
                },
                method: 'POST'
            },
            sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
            oLanguage: datatableLang
        });

        $('#tableDetailKontrol tfoot th').each(function () {
            var title = $('#tableDetailKontrol tfoot th').eq($(this).index()).text();
            if (title !== "ID") {
                $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
            } else {
                $(this).html('');
            }
        });

        tableDetailKontrol.columns().every(function () {
            var that = this;
            $('input', this.footer()).on('keyup change', function (ev) {
                that.search(this.value).draw();
            });
        });

        $('#tableDetailKontrol tbody').on('click', 'button.btn-edit-detail', function () {
            var data = tableDetailKontrol.row($(this).parents('tr')).data();
            $("#idedit").val(data.id);
            $("#keterangan").val(data.keterangan);
            $("#tgl").val(data.tanggal);
        });

        $('#tableDetailKontrol tbody').on('click', 'button.btn-delete-detail', function () {
            var data = tableDetailKontrol.row($(this).parents('tr')).data();
            deleteDetail(data.id);
        });

});

function submit() {
    $("#form_add_kontrol").ajaxForm({
        type: "POST",
        url: $("#form_add_kontrol").attr('action'), 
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
                tableDetailKontrol.ajax.reload();
                 $("#idedit").val('');
                 $("#keterangan").val('');
                 $("#tgl").val('Y-m-d');
                // $("#stat").val('Aktif');
            } else {
                toastbs(obj.metadata.message, 'Kesalahan', 'error');
            }
        },
        error: function (event, textStatus, errorThrown) {
            enabled();
            pharseError(event, errorThrown);
        }
    });
}

function previewImages(input) {
    var previewContainer = document.getElementById('image-preview');
    previewContainer.innerHTML = ""; 

    if (input.files) {
        var files = input.files;
        for (var i = 0; i < files.length; i++) {
            var reader = new FileReader();

            reader.onload = function (e) {
                var img = document.createElement('img');
                img.src = e.target.result;
                img.style.width = "100px";
                img.style.height = "100px";
                img.style.margin = "5px";
                previewContainer.appendChild(img);
            }

            reader.readAsDataURL(files[i]);
        }
    }
}



function deleteDetail(id) {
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
                url: base_url('ppi/deleteSub'),
                data: {
                    "id": id,
                    "stat": "delete",
                    '_token': $('meta[name="csrf-token"]').attr('content')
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
