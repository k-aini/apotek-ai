$(function () {

    // -----------------------------------------------------------------------
    // Init DataTable
    // -----------------------------------------------------------------------
    var table = $('#tableMain').DataTable({
        processing : true,
        serverSide : true,
        autoWidth  : false,
        ajax       : {
            url  : 'billing-ok/tableMain',
            type : 'POST',
            data : function (d) {
                d._token       = $('meta[name="csrf-token"]').attr('content');
                d.tgl_mulai    = $('#filter_tgl_mulai').val();
                d.tgl_selesai  = $('#filter_tgl_selesai').val();
                d.search_value = $('#filter_search').val();
            },
        },
        columns: [
            { data: 'FTNO_TRANSAKSI', name: 'a.FTNO_TRANSAKSI' },
            { data: 'FTKD_PASIEN',    name: 'a.FTKD_PASIEN'    },
            { data: 'NAMAPASIEN',     name: 'b.NAMAPASIEN'      },
            { data: 'alamat',         name: 'b.alamat'          },
            { data: 'tgl_fmt',        name: 'a.FTTGL_TRANSAKSI', orderable: true, searchable: false },
            { data: 'FTKD_POLI',      name: 'a.FTKD_POLI'      },
            { data: 'customer_label', name: 'c.NAME', orderable: false, searchable: false },
            { data: 'total_fmt',      name: 'a.FTTOTAL', orderable: false, searchable: false },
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
    // Tombol Batal Transfer
    // -----------------------------------------------------------------------
    $('#tableMain').on('click', '.btn-batal-transfer', function () {
        var noTransaksi = $(this).data('no-transaksi');
        var namaPasien  = $(this).data('nama-pasien');

        Swal.fire({
            title  : 'Konfirmasi Batal Transfer',
            html   : '<p>Anda akan membatalkan transfer untuk:</p>'
                   + '<strong>' + noTransaksi + '</strong>'
                   + (namaPasien ? '<br><span class="text-muted">' + namaPasien + '</span>' : '')
                   + '<br><br>'
                   + '<div class="alert alert-warning text-start" style="font-size:13px;">'
                   + '<b>Proses yang akan dilakukan:</b><br>'
                   + '1. Hapus data TRANSAKSIPASIENINAPD<br>'
                   + '2. Hapus data TRANSAKSIBAYARD<br>'
                   + '3. Hapus data TRANSAKSIPASIEND (ADL006)<br>'
                   + '4. Ubah status FKUNCI = 0'
                   + '</div>',
            icon   : 'warning',
            showCancelButton  : true,
            confirmButtonColor: '#d33',
            cancelButtonColor : '#6c757d',
            confirmButtonText : 'Ya, Batalkan Transfer',
            cancelButtonText  : 'Batal',
        }).then(function (result) {
            if (result.isConfirmed) {
                $.ajax({
                    url  : 'billing-ok/batalTransfer',
                    type : 'POST',
                    data : {
                        _token       : $('meta[name="csrf-token"]').attr('content'),
                        no_transaksi : noTransaksi,
                    },
                    success: function (res) {
                        if (res.metadata.code === 200) {
                            Swal.fire({
                                title: 'Berhasil!',
                                text : res.metadata.message,
                                icon : 'success',
                            }).then(function () {
                                table.ajax.reload();
                            });
                        } else {
                            Swal.fire({
                                title: 'Gagal!',
                                text : res.metadata.message,
                                icon : 'error',
                            });
                        }
                    },
                    error: function (xhr) {
                        Swal.fire({
                            title: 'Error!',
                            text : 'Terjadi kesalahan pada server.',
                            icon : 'error',
                        });
                    },
                });
            }
        });
    });

});
