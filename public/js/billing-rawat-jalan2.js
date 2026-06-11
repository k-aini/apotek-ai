$(function () {

    // -----------------------------------------------------------------------
    // Init DataTable
    // -----------------------------------------------------------------------
    var table = $('#tableMain').DataTable({
        processing : true,
        serverSide : true,
        autoWidth  : false,
        ajax       : {
            url  : 'billing-rawat-jalan/tableMain',
            type : 'POST',
            data : function (d) {
                d._token       = $('meta[name="csrf-token"]').attr('content');
                d.tanggal      = $('#filter_tanggal').val();
                d.search_value = $('#filter_search').val();
            },
        },
        columns: [
            { data: 'KPNO_TRANSAKSI', name: 'a.KPNO_TRANSAKSI' },
            { data: 'KPKD_PASIEN',    name: 'a.KPKD_PASIEN'    },
            { data: 'NAMAPASIEN',     name: 'b.NAMAPASIEN'      },
            { data: 'alamat',         name: 'b.alamat'          },
            { data: 'tgl_fmt',        name: 'a.KPTGL_PERIKSA', orderable: true, searchable: false },
            { data: 'FMPKLINIKN',     name: 'c.FMPKLINIKN'     },
            { data: 'FMDDOKTERN',     name: 'd.FMDDOKTERN'      },
            { data: 'customer_label', name: 'e.NAME', orderable: false, searchable: false },
            { data: 'btn',            name: 'btn',   orderable: false, searchable: false },
        ],
        searching : false,
        language  : {
            processing : 'Memuat data...',
            zeroRecords: 'Tidak ada data ditemukan',
            info       : 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
            infoEmpty  : 'Tidak ada data',
            paginate   : {
                first   : 'Pertama',
                last    : 'Terakhir',
                next    : 'Berikutnya',
                previous: 'Sebelumnya',
            },
        },
    });

    // -----------------------------------------------------------------------
    // Tombol Tampilkan / Filter
    // -----------------------------------------------------------------------
    $('#btn_filter').on('click', function () {
        table.ajax.reload();
    });

    $('#filter_search').on('keypress', function (e) {
        if (e.which === 13) table.ajax.reload();
    });

    $('.btn-refresh').on('click', function () {
        table.ajax.reload();
    });

    // -----------------------------------------------------------------------
    // Modal: load form via AJAX saat tombol diklik
    // Berlaku untuk semua tombol: Ubah Customer, Ubah Tanggal, Hapus
    // -----------------------------------------------------------------------
    $('#form-modal').on('show.bs.modal', function (e) {
        var btn          = $(e.relatedTarget);
        var title        = btn.data('title');
        var actionUrl    = btn.data('action-url');
        var noTransaksi  = btn.data('no-transaksi');
        var kdCustomer   = btn.data('kd-customer');
        var customerName = btn.data('customer-name');
        var namaPasien   = btn.data('nama-pasien');

        $('#form-modal-title').text(title);
        $('#form-modal-body').html(
            '<div class="text-center py-4"><div class="spinner-border text-primary" role="status"></div></div>'
        );

        $.ajax({
            url  : actionUrl,
            type : 'GET',
            data : {
                no_transaksi  : noTransaksi,
                kd_customer   : kdCustomer,
                customer_name : customerName,
                nama_pasien   : namaPasien,
            },
            success: function (html) {
                $('#form-modal-body').html(html);
            },
            error: function () {
                $('#form-modal-body').html('<p class="text-danger">Gagal memuat form.</p>');
            },
        });
    });

    // Reset body saat modal ditutup
    $('#form-modal').on('hidden.bs.modal', function () {
        $('#form-modal-body').html(
            '<div class="text-center py-4"><div class="spinner-border text-primary" role="status"></div></div>'
        );
    });

});