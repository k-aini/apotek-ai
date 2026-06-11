// ============================================================
//  billing-customer.js
//  DataTable utama + fungsi delete + refresh modal
// ============================================================

var tableMain;

// ----------------------------------------------------------
// Helper alert — pakai sweetalert2 jika ada, fallback alert
// ----------------------------------------------------------
function showAlert(icon, title, text, callback) {
    if (typeof Swal !== 'undefined') {
        Swal.fire({ icon: icon, title: title, text: text, timer: icon === 'success' ? 1500 : undefined, showConfirmButton: icon !== 'success' }).then(function () {
            if (typeof callback === 'function') callback();
        });
    } else {
        alert('[' + title + '] ' + text);
        if (typeof callback === 'function') callback();
    }
}

function showConfirm(title, text, callback) {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title             : title,
            text              : text,
            icon              : 'warning',
            showCancelButton  : true,
            confirmButtonColor: '#d33',
            cancelButtonColor : '#6c757d',
            confirmButtonText : 'Ya, Hapus!',
            cancelButtonText  : 'Batal',
        }).then(function (result) {
            if (result.isConfirmed && typeof callback === 'function') callback();
        });
    } else {
        if (confirm(title + '\n' + text)) {
            if (typeof callback === 'function') callback();
        }
    }
}

$(document).ready(function () {

    // ----------------------------------------------------------
    // Inisialisasi DataTable
    // ----------------------------------------------------------
    tableMain = $('#tableMain').DataTable({
        processing : true,
        serverSide : true,
        ajax       : {
            url  : '/billing-customer/tableMain',
            type : 'POST',
            data : function (d) {
                d._token = $('meta[name="csrf-token"]').attr('content');
            },
        },
        columns: [
            { data: 'CUSID',         name: 'CUSTOMER.CUSID' },
            { data: 'NAME',          name: 'CUSTOMER.NAME' },
            { data: 'ADDRESS1',      name: 'CUSTOMER.ADDRESS1' },
            { data: 'TELP',          name: 'CUSTOMER.TELP' },
            { data: 'CONTACT',       name: 'CUSTOMER.CONTACT' },
            { data: 'KELOMPOK_NAMA', name: 'KELOMPOKCUSTOMER.FMKCUSTN', defaultContent: '-' },
            { data: 'limit_fmt',     name: 'CUSTOMER.LIMIT', orderable: true, searchable: false, className: 'text-right' },
            { data: 'aktif_label',   name: 'CUSTOMER.AKTIF', orderable: false, searchable: false, className: 'text-center' },
            { data: 'btn',           name: 'btn', orderable: false, searchable: false },
        ],
        order     : [[1, 'asc']],
        pageLength: 25,
        language  : { url: '/theme/cuba/assets/json/datatable-id.json' },
    });

    // ----------------------------------------------------------
    // Tombol refresh tabel
    // ----------------------------------------------------------
    $(document).on('click', '.btn-refresh', function () {
        tableMain.ajax.reload(null, false);
    });

    // ----------------------------------------------------------
    // Modal: load form sebelum ditampilkan
    // ----------------------------------------------------------
    $('#form-modal').on('show.bs.modal', function (e) {
        var btn       = $(e.relatedTarget);
        var title     = btn.data('title');
        var postId    = btn.data('post-id');
        var actionUrl = btn.data('action-url');

        $(this).find('.modal-title').text(title);
        $('#form-modal .modal-body').html('<div class="text-center p-4"><span class="spinner-border"></span></div>');

        $.ajax({
            url    : '/' + actionUrl,
            type   : 'GET',
            data   : { id: postId },
            success: function (res) {
                $('#form-modal .modal-body').html(res);
            },
            error: function () {
                $('#form-modal .modal-body').html('<p class="text-danger text-center">Gagal memuat form.</p>');
            },
        });
    });
});

// ----------------------------------------------------------
// Fungsi delete (dipanggil dari kolom btn)
// ----------------------------------------------------------
function deleteData(id) {
    showConfirm(
        'Hapus Data?',
        'Customer dengan ID "' + id + '" akan dihapus. Lanjutkan?',
        function () {
            $.ajax({
                url    : '/billing-customer/deleteData',
                type   : 'POST',
                data   : {
                    id    : id,
                    _token: $('meta[name="csrf-token"]').attr('content'),
                },
                success: function (res) {
                    if (res.metadata.code === 200) {
                        showAlert('success', 'Berhasil!', res.metadata.message, function () {
                            tableMain.ajax.reload(null, false);
                        });
                    } else {
                        showAlert('error', 'Gagal!', res.metadata.message);
                    }
                },
                error: function () {
                    showAlert('error', 'Error!', 'Terjadi kesalahan sistem.');
                },
            });
        }
    );
}