// =============================================================================
// billing-farmasi.js
// =============================================================================

var tableMain;

$(function () {

    // -----------------------------------------------------------------------
    // Init DataTable
    // -----------------------------------------------------------------------
    tableMain = $('#tableMain').DataTable({
        processing   : true,
        serverSide   : true,
        responsive   : true,
        searching    : false,
        lengthChange : true,
        pageLength   : 25,
        ajax: {
            url  : '/billing-farmasi/tableMain',
            type : 'POST',
            data : function (d) {
                d._token       = $('meta[name="csrf-token"]').attr('content');
                d.tanggal      = $('#filter_tanggal').val();
                d.search_value = $('#filter_search').val();
            },
        },
        columns: [
            { data: 'FHFJBUKTI_ID',     name: 'FHFJBUKTI_ID'     },
            { data: 'FHFJNO_TRANSAKSI', name: 'FHFJNO_TRANSAKSI' },
            { data: 'tgl_fmt',          name: 'FHFJDATE', orderable: true, searchable: false },
            { data: 'kelompok_label',   name: 'FHFJJENISCUST_ID', orderable: false, searchable: false },
            { data: 'FHFJPOLYN',        name: 'FHFJPOLYN'        },
            { data: 'FHFJDOKTERN',      name: 'FHFJDOKTERN'      },
            { data: 'customer_label',   name: 'FHFJCUST_ID', orderable: false, searchable: false },
            { data: 'FHFJADDR1',        name: 'FHFJADDR1'        },
            { data: 'btn',              name: 'btn', orderable: false, searchable: false },
        ],
        order      : [[2, 'desc']],
        language   : {
            processing : '<div class="spinner-border spinner-border-sm text-primary" role="status"></div> Memuat data...',
            zeroRecords: 'Tidak ada data ditemukan',
            info       : 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
            infoEmpty  : 'Tidak ada data',
            paginate   : {
                previous : 'Sebelumnya',
                next     : 'Selanjutnya',
            },
        },
    });

    // -----------------------------------------------------------------------
    // Tombol Tampilkan / Filter
    // -----------------------------------------------------------------------
    $('#btn_filter').on('click', function () {
        tableMain.ajax.reload();
    });

    // -----------------------------------------------------------------------
    // Tombol Refresh
    // -----------------------------------------------------------------------
    $('.btn-refresh').on('click', function () {
        tableMain.ajax.reload(null, false);
    });

    // -----------------------------------------------------------------------
    // Enter pada search box
    // -----------------------------------------------------------------------
    $('#filter_search').on('keypress', function (e) {
        if (e.which === 13) {
            tableMain.ajax.reload();
        }
    });

    // -----------------------------------------------------------------------
    // Modal: isi title & load form via AJAX saat modal dibuka
    // -----------------------------------------------------------------------
    $('#form-modal').on('show.bs.modal', function (e) {
        var $btn       = $(e.relatedTarget);
        var title      = $btn.data('title');
        var actionUrl  = $btn.data('action-url');

        // Set judul modal
        $('#form-modal-title').text(title);

        // Tampilkan spinner dulu
        $('#form-modal-body').html(
            '<div class="text-center py-4">' +
            '<div class="spinner-border text-primary" role="status"></div>' +
            '</div>'
        );

        // Kumpulkan semua data-* dari tombol sebagai parameter GET
        var params = {
            bukti_id       : $btn.data('bukti-id'),
            kd_jenis_cust  : $btn.data('kd-jenis-cust'),
            nama_jenis_cust: $btn.data('nama-jenis-cust'),
        };

        // Load partial view ke modal body
        $.get(actionUrl, params, function (html) {
            $('#form-modal-body').html(html);
        }).fail(function () {
            $('#form-modal-body').html(
                '<div class="alert alert-danger">Gagal memuat form.</div>'
            );
        });
    });

    // Reset modal body saat ditutup
    $('#form-modal').on('hidden.bs.modal', function () {
        $('#form-modal-body').html(
            '<div class="text-center py-4">' +
            '<div class="spinner-border text-primary" role="status"></div>' +
            '</div>'
        );
    });

});