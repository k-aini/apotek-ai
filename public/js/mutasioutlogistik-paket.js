$(function () {
    $(".btn-submit-out-paket").click(function () {
        submitoutpaket();
    });

    $("#paketKode").select2({
        placeholder: 'Pilih Paket',
        dropdownParent: $("#form-modal"),
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('mutasioutLogistik/getPaketForMutasi'),
            type: 'GET',
            dataType: 'json',
            delay: 500,
            data: function (params) {
                return {
                    q: params.term,
                    page: params.page || 1,
                    limit: 10
                };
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
        }
    });

    $("#mbUnit").select2({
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
                return {
                    q: params.term,
                    page: params.page || 1,
                    limit: 10,
                    is_ri: 1
                };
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
        }
    });

    $('#mbUnit').on('select2:select', function (e) {
        $('#mbUnit_hidden').val(e.params.data.id);
        $('#mbUnitNama').val(e.params.data.name);
        
        var idmutasi = e.params.data.id;
        var tgl2 = new Date();
        var bln = String(tgl2.getMonth() + 1).padStart(2, '0');
        var tgl3 = String(tgl2.getDate()).padStart(2, '0');
        var thn = tgl2.getFullYear();
        $('#mbNoMutasi').val(idmutasi + '-' + bln + tgl3 + thn);

        $('#mbUnit').prop('disabled', true);
    });
});

function tambahpaketout() {
    var unitTujuan = $('#mbUnit_hidden').val();
    var unitTujuanNm = $('#mbUnitNama').val();
    var paketId = $('#paketKode').val();
    var qtyPaket = $('#qty_paket').val();
    var noMutasi = $('#mbNoMutasi').val();
    var tglMutasi = $('#mbTanggalMutasi').val();

    if (!unitTujuan || !paketId || !qtyPaket || qtyPaket < 1) {
        toastbs('Harap isi Tujuan Unit, Nama Paket, dan Jumlah Paket dengan benar.', 'Peringatan', 'warning');
        return;
    }

    $.ajax({
        type: "GET",
        url: base_url('mutasioutLogistik/getDetailPaketStock'),
        data: {
            paket_id: paketId,
            qty_paket: qtyPaket,
            unit_tujuan: unitTujuan // sending this just in case, though stock check is based on user's current unit
        },
        beforeSend: function () {
            disabled();
        },
        success: function (response) {
            enabled();
            if (response.metadata.code === 200) {
                var items = response.response;
                items.forEach(function(item) {
                    var newidx = $('#tableDetail2 tbody tr').length + 1;
                    // Note: This injects rows identically to how tambahdetailout() would have done it
                    var html = '<tr>';
                    html += '<td align="center"><input type="hidden" name="nomutasi' + newidx + '" id="nomutasi' + newidx + '" value="' + noMutasi + '"><div id="dnomutasi' + newidx + '">' + noMutasi + '</div></td>';
                    
                    html += '<td align="center"><input type="hidden" name="kdbarang' + newidx + '" id="kdbarang' + newidx + '" value="' + item.kode + '">';
                    html += '<input type="hidden" name="idbarang' + newidx + '" id="idbarang' + newidx + '" value="' + item.id + '">';
                    html += '<div id="dkdbarang' + newidx + '">' + item.kode + '</div></td>';
                    
                    html += '<td align="center"><input type="hidden" name="nmbarang' + newidx + '" id="nmbarang' + newidx + '" value="' + item.name + '"><div id="dnmbarang' + newidx + '">' + item.name + '</div></td>';
                    
                    html += '<td align="center"><input type="hidden" name="tglmutasi' + newidx + '" id="tglmutasi' + newidx + '" value="' + tglMutasi + '"><div id="dtglmutasi' + newidx + '">' + tglMutasi + '</div></td>';
                    
                    html += '<td align="center"><input type="hidden" name="asalunitid' + newidx + '" id="asalunitid' + newidx + '" value="' + item.unit + '">';
                    html += '<input type="hidden" name="asalunitnm' + newidx + '" id="asalunitnm' + newidx + '" value="' + item.namaunit + '">';
                    html += '<div id="dasalunitnm' + newidx + '">' + item.namaunit + '</div></td>';
                    
                    html += '<td align="center"><input type="hidden" name="idunit' + newidx + '" id="idunit' + newidx + '" value="' + unitTujuan + '">';
                    html += '<input type="hidden" name="nmunit' + newidx + '" id="nmunit' + newidx + '" value="' + unitTujuanNm + '">';
                    html += '<div id="dnmunit' + newidx + '">' + unitTujuanNm + '</div></td>';
                    
                    html += '<td align="center"><input type="hidden" name="qty' + newidx + '" id="qty' + newidx + '" value="' + item.qty_needed + '">';
                    html += '<input type="hidden" name="qtyawal' + newidx + '" id="qtyawal' + newidx + '" value="' + item.qty + '">'; // qty from stock
                    html += '<input type="hidden" name="brgqtyawal' + newidx + '" id="brgqtyawal' + newidx + '" value="' + item.brgStok + '">'; // global brgstok
                    html += '<div id="dqty' + newidx + '">' + item.qty_needed + '</div></td>';
                    
                    html += '<td align="center"><input type="hidden" name="hargabarang' + newidx + '" id="hargabarang' + newidx + '" value="' + item.harga + '">';
                    html += '<input type="hidden" name="hargaawal' + newidx + '" id="hargaawal' + newidx + '" value="' + item.harga + '">';
                    html += '<input type="hidden" name="id_keluar' + newidx + '" id="id_keluar' + newidx + '" value="' + item.id_keluar + '">';
                    html += '<input type="hidden" name="mutasilama' + newidx + '" id="mutasilama' + newidx + '" value="' + item.mutasilama + '">';
                    html += '<input type="hidden" name="id_masuk' + newidx + '" id="id_masuk' + newidx + '" value="">'; // optional depending on needs
                    html += '<div id="dhargabarang' + newidx + '">' + item.harga + '</div></td>';
                    
                    html += '<td align="center"><button type="button" class="btn btn-danger btn-sm" onclick="deleterow(this)"><i class="icofont icofont-trash"></i></button></td>';
                    html += '</tr>';
                    
                    $('#tableDetail2 tbody').append(html);
                });
                toastbs('Paket berhasil dijabarkan.', 'Berhasil', 'success');
                // clear select2
                $('#paketKode').val(null).trigger('change');
                $('#qty_paket').val('');
            } else {
                toastbs(response.metadata.message, 'Kesalahan', 'error');
            }
        },
        error: function (event, textStatus, errorThrown) {
            enabled();
            pharseError(event, errorThrown);
        }
    });
}

function deleterow(btn) {
    var row = btn.parentNode.parentNode;
    row.parentNode.removeChild(row);
}

function submitoutpaket() {
    var tabel = document.getElementById('tableDetail2');
    var nrow = tabel.rows.length; 
    if (nrow <= 1) {
        toastbs('Belum ada item untuk disimpan.', 'Kesalahan', 'warning');
        return;
    }
    
    var requestData = {
        "request": true,
        "detail": [] 
    };

    // The index starts from 1 due to the header row, and we read the hidden fields based on their IDs
    for (var i = 1; i < nrow; i++) {
        // extract the actual index from the row (we can parse it from the id of the first hidden input)
        var firstInput = tabel.rows[i].cells[0].querySelector('input[type="hidden"]');
        if (!firstInput) continue;
        var idx = firstInput.id.replace('nomutasi', '');
        
        var valnmut         = $('#nomutasi'+idx).val();
        var validbrg        = $('#idbarang'+idx).val();  
        var valkdbrg        = $('#kdbarang'+idx).val();
        var valnmbrg        = $('#nmbarang'+idx).val();
        var valtglmt        = $('#tglmutasi'+idx).val();
        var valauniid       = $('#asalunitid'+idx).val();
        var valauninm       = $('#asalunitnm'+idx).val();
        var validunit       = $('#idunit'+idx).val();
        var valnmunit       = $('#nmunit'+idx).val();
        var valqtyawal      = $('#qtyawal'+idx).val();
        var valbrgqtyawal   = $('#brgqtyawal'+idx).val();
        var valqty          = $('#qty'+idx).val();
        var valhargaawal    = $('#hargaawal'+idx).val();
        var valharga        = $('#hargabarang'+idx).val();
        var valid_keluar    = $('#id_keluar'+idx).val();
        var valmutasilama   = $('#mutasilama'+idx).val();
        var valid_masuk     = $('#id_masuk'+idx).val();

        var detail = {
            'mutasi'        : valnmut,
            'idBrg'         : validbrg,
            'kdBrg'         : valkdbrg,
            'nmBrg'         : valnmbrg,
            'tglMut'        : valtglmt,
            'aUniId'        : valauniid,
            'aUniNm'        : valauninm,
            'uniId'         : validunit,
            'uniNm'         : valnmunit,
            'qty'           : valqty,
            'qtyawal'       : valqtyawal,
            'brgqtyawal'    : valbrgqtyawal,
            'hargaawal'     : valhargaawal,
            'harga'         : valharga,
            'id_keluar'     : valid_keluar,
            'mutasilama'    : valmutasilama,
            'id_masuk'      : valid_masuk
        };
        requestData.detail.push(detail);
    }

    var ajaxData = {
        "data": JSON.stringify(requestData)
    };
    
    // We submit to insertMutasi exactly like mutasioutlogistik-form.js does
    $("#form_mutasiout").ajaxForm({
        type: "POST",
        url: base_url('mutasioutLogistik/insertMutasiPaket'),
        data: ajaxData,
        beforeSend: function (result) {
            disabled();
        },
        success: function (obj) {
            enabled();
            if (obj.metadata.code === 200) {
                toastbs(obj.metadata.message, 'Berhasil', 'success');
                $('#tableMain').DataTable().ajax.reload();
                $('#form-modal').modal("hide");
            } else {
                toastbs(obj.metadata.message, 'Kesalahan', 'error');
            }
        },
        error: function (event, textStatus, errorThrown) {
            enabled();
            pharseError(event, errorThrown);
        }
    });
    
    // Trigger submission
    $("#form_mutasiout").submit();
}
