
$(function () {
    $(".btn-submit").click(function() {
        submit();
    });

    $("#modalityalat").select2({
        placeholder: 'Pilih Data Alat',
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getAlat'),
            type: 'GET',
            dataType: 'json',
            delay: 500,
            data: function (params) {
                var query = {
                    q: params.term,
                    page: params.page || 1,
                    limit: 10,
                    where: $('#norm').val(),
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

    document.getElementById('uploadGambar').addEventListener('change', function() {
        var files = this.files;
        var imagepreview = document.getElementById('imagepreview');
        imagepreview.innerHTML = ''; // Menghapus pratinjau yang ada sebelumnya
    
        for (var i = 0; i < files.length; i++) {
            var file = files[i];
            if (file.type.match('image.*')) {
                var reader = new FileReader();
                reader.onload = function(event) {
                    var img = document.createElement('img');
                    img.src = event.target.result;
                    img.style.maxWidth = '10%';
                    img.style.marginBottom = '10px';
                    img.style.marginLeft = '10px';
                    imagepreview.appendChild(img);
    
                    img.addEventListener('click', function() {
                        const viewer = new Viewer(img, {
                            toolbar: {
                                zoomIn: true,
                                zoomOut: true,
                                oneToOne: true,
                                reset: true,
                                prev: false,
                                play: false,
                                next: false,
                                rotateLeft: true,
                                rotateRight: true,
                                flipHorizontal: true,
                                flipVertical: true,
                            },
                            button: false, // Sembunyikan tombol aksi
                        });
                    });
                }
                reader.readAsDataURL(file);
            }
        }
    });    

    // $('#modalityalat').on('select2:select', function (e) {
    //     showLoading();
    //     $.ajax({
    //         type: "GET",
    //         url: base_url('ermradiology/getDataAlat'),
    //         data: {
    //             "idpasien"         : e.params.data.idpas
    //             , '_token'          : $('meta[name="csrf-token"]').attr('content')
    //         },
    //         success: function (obj) {
    //             // console.log(obj);
    //             var filePaths = obj.response;

    //             function readNextImage(index) {
    //                 if (index >= filePaths.length) return;

    //                 var container = document.createElement('div');
    //                 container.classList.add('img-preview-container');

    //                 var img = document.createElement('img');
    //                 img.classList.add('img-preview');

    //                 var checkbox = document.createElement('input');
    //                 checkbox.type = 'checkbox';
    //                 checkbox.name = 'image' + index;
    //                 checkbox.value = filePaths[index];
    //                 checkbox.checked = true;
    //                 checkbox.id = 'image' + index; 
    //                 checkbox.classList.add('form-check-input');         

    //                 var reader = new FileReader();
                    
    //                 reader.onload = function (e) {
    //                     img.src = e.target.result;
    //                     img.style.display = 'block';

    //                     img.addEventListener('click', function() {
    //                         const viewer = new Viewer(img, {
    //                             toolbar: {
    //                                 zoomIn: true,
    //                                 zoomOut: true,
    //                                 oneToOne: true,
    //                                 reset: true,
    //                                 prev: false,
    //                                 play: false,
    //                                 next: false,
    //                                 rotateLeft: true,
    //                                 rotateRight: true,
    //                                 flipHorizontal: true,
    //                                 flipVertical: true,
    //                             },
    //                             button: false, // Sembunyikan tombol aksi
    //                         });
    //                     });
                        
    //                     container.appendChild(checkbox);
    //                     container.appendChild(img);
                    
    //                     document.getElementById('imagepreview').appendChild(container);
                        
    //                     readNextImage(index + 1);
    //                 };
                    
    //                 // Baca file menggunakan fetch
    //                 fetch(filePaths[index])
    //                     .then(response => response.blob())
    //                     .then(blob => reader.readAsDataURL(blob))
    //                     .catch(error => console.error('Error reading file:', error));

    //                     $('#index').val(index);
    //             }

    //             // Panggil fungsi untuk membaca gambar pertama
    //             readNextImage(0);
    //             hideLoading();
    //         },
    //         error: function (event, textStatus, errorThrown) {
    //             hideLoading();
    //             pharseError(event, errorThrown);
    //         }
    //     });
    // });

    $("#detailproduk").select2({
        placeholder: 'Pilih Detail Produk',
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getDetailProduk'),
            type: 'GET',
            dataType: 'json',
            delay: 500,
            data: function (params) {
                var query = {
                    q: params.term,
                    page: params.page || 1,
                    limit: 10,
                    ID: $('#notrans').val(),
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

    $('#detailproduk').on('select2:select', function (e) {
        // console.log(e.params.data);
        $('#produk').val(e.params.data.nama);
        $('#kdproduk').val(e.params.data.notrans);
        $('#nomerurutdet').val(e.params.data.nomerurut);
    });

    $("#nomorpermintaan").select2({
        placeholder: 'Pilih Nomor Transaksi Billing',
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getDataPermintaan'),
            type: 'GET',
            dataType: 'json',
            delay: 500,
            data: function (params) {
                var query = {
                    q: params.term,
                    page: params.page || 1,
                    limit: 10,
                    ID: $('#norm').val(),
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

    $('#nomorpermintaan').on('select2:select', function (e) {
        // console.log(e.params.data);
        $('#tglmasuk').val(moment(e.params.data.tglmasuk).format('YYYY-MM-DD'));
        $('#kdprodukbilling').val(e.params.data.kdbilling);
        $('#kdunit').val(e.params.data.unit);
        $('#orderbill').val(e.params.data.id);
        $('#notransbilling').val(e.params.data.notrans);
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

function showLoading() {
    document.querySelector('.overlay').style.display = 'block';
    document.querySelector('.spinner').style.display = 'block';

    document.body.style.pointerEvents = 'none';
  }

  function hideLoading() {
    document.querySelector('.overlay').style.display = 'none';
    document.querySelector('.spinner').style.display = 'none';

    document.body.style.pointerEvents = 'auto';
  }

function clearAllFields() {
    const inputFields = document.querySelectorAll('input');
    
    inputFields.forEach(input => {
        input.value = '';
    });
    
    $('#detailproduk').val(null).trigger('change');
    $('#nomorpermintaan').val(null).trigger('change');
    $('#study').val(null).trigger('change');
    $('#series').val(null).trigger('change');
    document.getElementById('hasil').innerHTML = '';
    document.getElementById('imagepreview').innerHTML = '';
}

function resetDiv(){
    document.getElementById('imagepreview').innerHTML = '';
    $('#study').val(null).trigger('change');
    $('#series').val(null).trigger('change');
}

function submit() {
    $("#form_erm").ajaxForm({
        type: "POST",
        url: $("#form_erm").attr('action'),
        data: {
            "request": true
        },
        beforeSend: function (result) {
            disabled();
        },
        success: function (obj) {
            enabled();
            console.log(obj);
            if (obj.metadata.code === 200) {
                toastbs(obj.metadata.message, 'Berhasil', 'success');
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