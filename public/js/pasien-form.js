$(function () {
    $(".btn-refresh").click(function () {
        tableMain.ajax.reload();
    });
    $(".btn-refreshReferral").click(function () {
        tableMainReferral.ajax.reload();
    });

    $(".btn-submitReferral").click(function () {
        submitReferral();
    });
     $(".btn-submitReferralTipe").click(function () {
        submitReferralTipe();
    });

    $("#prov_id").on("change", function () {
        getKota();
    });

    $("#kota_id").on("change", function () {
        getKecamatan();
    });

    $("#kec_id").on("change", function () {
        getKelurahan();
    });

    if ($("#prov_id").val()) {
        getKota();
    }
});



function getKota() {
    $.ajax({
        type: "GET",
        url: base_url('reference/getKota'),
        data: {
            "prov_id": $('#prov_id').val()
        },
        beforeSend: function () {
        },
        success: function (obj) {
            if (obj.metadata.code === 200) {
                $('#kota_id').html('<option value="">-- Pilih Kota/Kab --</option>');
                var response = obj.response;
                response.forEach(element => {
                    $('#kota_id').append($('<option>', {
                        value: element.kota_id,
                        text: element.kota_nama
                    }));
                });
                $('#kota_id').val(kota_id);
                getKecamatan();
            } else {
                toastbs(obj.metadata.message, 'Kesalahan', 'error');
            }
        },
        error: function (event, textStatus, errorThrown) {
            pharseError(event, errorThrown);
        }
    }); 
}

function getKecamatan() {
    $.ajax({
        type: "GET",
        url: base_url('reference/getKecamatan'),
        data: {
            "kota_id": $('#kota_id').val()
        },
        beforeSend: function () {
        },
        success: function (obj) {
            if (obj.metadata.code === 200) {
                $('#kec_id').html('<option value="">-- Pilih Kecamatan --</option>');
                var response = obj.response;
                response.forEach(element => {
                    $('#kec_id').append($('<option>', {
                        value: element.kec_id,
                        text: element.kec_nama,
                    }));
                });
                if (kec_id) {
                    $("#kec_id option").each(function () {
                        if (Number($(this).val()) == Number(kec_id)) {
                            $(this).attr("selected", "selected");
                        }
                    });
                }
                getKelurahan();
            } else {
                toastbs(obj.metadata.message, 'Kesalahan', 'error');
            }
        },
        error: function (event, textStatus, errorThrown) {
            pharseError(event, errorThrown);
        }
    });
}

function getKelurahan() {
    $.ajax({
        type: "GET",
        url: base_url('reference/getKelurahan'),
        data: {
            "kec_id": $('#kec_id').val()
        },
        beforeSend: function () {
        },
        success: function (obj) {
            if (obj.metadata.code === 200) {
                $('#kel_id').html('<option value="">-- Pilih Kelurahan --</option>');
                var response = obj.response;
                response.forEach(element => {
                    $('#kel_id').append($('<option>', {
                        value: element.kel_id,
                        text: element.kel_nama,
                        selected: (element.kel_id == kel_id) ? true : false,
                    }));
                });
                if (kel_id) {
                    $("#kel_id option").each(function () {
                        if (Number($(this).val()) == Number(kel_id)) {
                            $(this).attr("selected", "selected");
                        }
                    });
                }
            } else {
                toastbs(obj.metadata.message, 'Kesalahan', 'error');
            }
        },
        error: function (event, textStatus, errorThrown) {
            pharseError(event, errorThrown);
        }
    });
}

function submit() {
    $("#form_pasien").ajaxForm({
        type: "POST",
        url: $("#form_pasien").attr('action'),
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
        },
        error: function (event, textStatus, errorThrown) {
            enabled();
            pharseError(event, errorThrown);
        }
    });
}

function submitReferral() {
    $("#form_referral").ajaxForm({
        type: "POST",
        url: $("#form_referral").attr('action'),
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
                if ($.fn.DataTable.isDataTable('#tableMainReferral')) {
                    $('#tableMainReferral').DataTable().ajax.reload();
                }
                $('#form_referral').closest('.modal').modal('hide');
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

function submitReferralTipe() {
    $("#form_referralTipe").ajaxForm({
        type: "POST",
        url: $("#form_referralTipe").attr('action'),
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
                if ($.fn.DataTable.isDataTable('#tableMainReferralTipe')) {
                    $('#tableMainReferralTipe').DataTable().ajax.reload();
                }
                // $('#form_referralTipe').modal("hide");
                $('#form_referralTipe').closest('.modal').modal('hide');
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

$(document).ready(function() {
    
    var bankSelect = $("#bank").select2({
        placeholder: 'Pilih Bank',
        dropdownParent: $("#form_referral"),
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getBank'),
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

    if (typeof global_data_bank !== 'undefined' && global_data_bank !== "") {
        var newOption = new Option(global_data_bank, global_data_bank, true, true);
        bankSelect.append(newOption).trigger('change');
    }

    var max_fields = 2; 
    var wrapper_addr = $("#additional-address-container");
    var add_button_addr = $("#add-alamat");
    
    var x = $(".extra-address").length; 

    $(add_button_addr).off().on('click', function(e) {
        e.preventDefault();
        if (x < max_fields) {
            x++;
            var label_num = x + 1; 
            $(wrapper_addr).append(`
                <div class="col-sm-12 extra-address mb-3 animated fadeIn">
                    <div class="form-group">
                        <label class="form-label d-flex justify-content-between">
                            Alamat ${label_num}
                            <a href="javascript:void(0)" class="text-danger remove-field"><small>Hapus</small></a>
                        </label>
                        <textarea rows="2" class="form-control" name="alamat[]"></textarea>
                    </div>
                </div>
            `);
        } else {
            alert('Maksimal hanya 3 alamat.');
        }
    });

    $(wrapper_addr).on("click", ".remove-field", function(e) {
        e.preventDefault();
        $(this).closest('.extra-address').remove();
        x--;
    });

    var max_telp = 2; 
    var wrapper_telp = $("#additional-telp-container");
    var add_button_telp = $("#add-telp");

    var y = $(".extra-telp").length; 

    $(add_button_telp).off().on('click', function(e) {
        e.preventDefault();
        if (y < max_telp) {
            y++;
            var label_num = y + 1;
            $(wrapper_telp).append(`
                <div class="col-sm-12 extra-telp mb-3 animated fadeIn">
                    <div class="form-group">
                        <label class="form-label d-flex justify-content-between">
                            No. Telp ${label_num}
                            <a href="javascript:void(0)" class="text-danger remove-telp"><small>Hapus</small></a>
                        </label>
                        <input type="text" class="form-control" name="no_telp[]" />
                    </div>
                </div>
            `);
        } else {
            alert('Maksimal hanya 3 nomor telepon.');
        }
    });

    $(wrapper_telp).on("click", ".remove-telp", function(e) {
        e.preventDefault();
        $(this).closest('.extra-telp').remove();
        y--;
    });
});


$(document).on("change", "#tipe_bonus", function () {
    let value = $(this).val();

    if (value === "nominal") {
        $("#form_nominal").removeClass("d-none");
        $("#form_percent").addClass("d-none");

        $("#bonus_nominal").prop("required", true);
        $("#percent_value").prop("required", false);
        $("#max_nominal").prop("required", false);

    } else if (value === "percent") {
        $("#form_nominal").addClass("d-none");
        $("#form_percent").removeClass("d-none");

        $("#bonus_nominal").prop("required", false);
        $("#percent_value").prop("required", true);
        $("#max_nominal").prop("required", true);

    } else {
        $("#form_nominal").addClass("d-none");
        $("#form_percent").addClass("d-none");

        $("#bonus_nominal").prop("required", false);
        $("#percent_value").prop("required", false);
        $("#max_nominal").prop("required", false);
    }
});

// Trigger change saat modal muncul (sudah benar)
$(document).on("shown.bs.modal", ".modal", function () {
    $("#tipe_bonus").trigger("change");
});

