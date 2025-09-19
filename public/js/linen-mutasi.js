$(function () {
    /********************* REFRESH ********************************/    
    $(".btn-refresh").click(function () {
        tableMain.ajax.reload();
        tableMainUnit.ajax.reload();
        tableMainSent.ajax.reload();
    });

    /********************* TABLE MAIN (history) *******************/
    tableMain = $('#tableMain').DataTable({
        bProcessing: true,
        bServerSide: false,
        columnDefs: [{
            orderable: true,
            targets: 1
        }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        columns: [
            { data: "no_history" },
            { data: "jenis_cuci" },
            {
                data: "jenis_sub",
                render: data => data ? data.jenis_nama_sub : "-"
            },
            {
                data: "jenis_sub",
                render: data => data ? data.ukuran : "-"
            },
            { data: "qty" },
            { data: "tgl_serah" },
            {
                data: "unit_asal",
                render: data => data ? data.nama : "-"
            },
            {
                data: "unit_tujuan",
                render: data => data ? data.nama : "-"
            },
            { data: "ket" },
            { data: "keterangan" },
            { data: "pic" },
            { data: "btn" }
        ],
        order: [[0, "desc"]],
        ajax: {
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            beforeSend: function () {
                if (tableMain.hasOwnProperty('settings')) {
                    tableMain.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('linen-mutasi/tableMain'),
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });

    /* --- footer filter (tableMain) --- */
    $('#tableMain tfoot th').each(function () {
        const title = $('#tableMain tfoot th').eq($(this).index()).text();
        $(this).html(title !== "ID" ? `<input type="text" class="form-control form-control-sm form-datatable" placeholder="Cari ${title}" />` : '');
    });

    tableMain.columns().every(function () {
        const that = this;
        $('input', this.footer()).on('keyup change', function () {
            that.search(this.value).draw();
        });
    });

    /********************* TABLE MAIN UNIT (stok unit) *************/
    // tableMainUnit = $('#tableMainUnit').DataTable({
    //     bProcessing: true,
    //     bServerSide: false,
    //     columnDefs: [{ orderable: false, targets: 6 }],
    //     lengthMenu: [[25, 50, 100, 250], [10, 25, 50, 100, 250]],
    //     columns: [
    //         {
    //             data: "unit",
    //             render: data => data ? data.nama : "-"
    //         },
    //         {
    //             data: "jenis_sub",
    //             render: data => data ? data.jenis_nama_sub : "-"
    //         },
    //         {
    //             data: "jenis_sub",
    //             render: data => data ? data.ukuran : "-"
    //         },
    //         { data: "qty" },
    //         { data: "unit_tujuan" },   
    //         { data: "jumlah" },         
    //         { data: "tgl_input" },        
    //         { data: "infeksius" },      
    //         { data: "keterangan" },    
    //         { data: "btn" }
    //     ],
    //     order: [[0, "desc"], [1, "desc"]],
    //     ajax: {
    //         headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
    //         beforeSend: function () {
    //             if (tableMainUnit.hasOwnProperty('settings')) {
    //                 tableMainUnit.settings()[0].jqXHR.abort();
    //             }
    //         },
    //         url: base_url('linen-mutasi/tableMainUnit'),
    //         method: 'POST'
    //     },
    //     sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
    //     oLanguage: datatableLang
    // });

    tableMainUnit = $('#tableMainUnit').DataTable({
        processing: true,
        serverSide: false, // client-side
        columnDefs: [{ orderable: false, targets: 6 }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]], // samakan
        columns: [
            {
                data: "unit",
                render: data => data ? data.nama : "-"
            },
            {
                data: "jenis_sub",
                render: data => data ? data.jenis_nama_sub : "-"
            },
            {
                data: "jenis_sub",
                render: data => data ? data.ukuran : "-"
            },
            { data: "qty" },
            { data: "unit_tujuan" },
            { data: "jumlah" },
            { data: "tgl_input" },
            { data: "infeksius" },
            { data: "keterangan" },
            { data: "btn" }
        ],
        order: [[0, "desc"], [1, "desc"]],
        ajax: {
            url: base_url('linen-mutasi/tableMainUnit'),
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
            // beforeSend dihapus karena tidak perlu
        },
        sDom: "<'row'<'col-sm-6 mb-0'l><'col-sm-6 mb-0 text-end'>>" +
              "t" +
              "<'row'<'col-sm-6 mb-0'i><'col-sm-6 mb-0 text-end'p>>",
        oLanguage: datatableLang
    });
    
    /* --- footer filter (tableMainUnit) --- */
    $('#tableMainUnit tfoot th').each(function () {
        const title = $('#tableMainUnit tfoot th').eq($(this).index()).text();
        $(this).html(title !== "ID" ? `<input type="text" class="form-control form-control-sm form-datatable" placeholder="Cari ${title}" />` : '');
    });

    tableMainUnit.columns().every(function () {
        const that = this;
        $('input', this.footer()).on('keyup change', function () {
            that.search(this.value).draw();
        });
    });

    /******** Select2 & Flatpickr in draw callback (dynamic rows) ******/
    const initSelect2UnitTujuan = (elem) => {
        $(elem).select2({
            placeholder: 'Pilih Unit',
            width: '100%',
            ajax: {
                url: base_url('reference/getUnitLinen'),
                dataType: 'json',
                delay: 250,
                data: params => ({
                    q: params.term,
                    page: params.page || 1,
                    limit: 10,
                    exclude_unit_id: typeof excludeUnitId !== 'undefined' ? excludeUnitId : null
                }),
                processResults: (data, params) => ({
                    results: data.results,
                    pagination: { more: (params.page * 10) < data.total_count }
                })
            },
            allowClear: true
        });
    };

    $('#tableMainUnit').on('draw.dt', function () {
        
        $('.select2-unit-tujuan').not('.select2-hidden-accessible').each(function () {
            initSelect2UnitTujuan(this);
        });
        
        $('.input-tanggal').not('.flatpickr-input').each(function () {

            // hari ini
            const today   = new Date();
            // 7 hari ke‑belakang
            const minDate = new Date(today.getTime() - 7 * 24 * 60 * 60 * 1000);
      
            flatpickr(this, {
                dateFormat : 'd-m-Y',
                defaultDate: today,
                maxDate    : today,   // tidak bisa pilih > hari ini
                minDate    : minDate  // tidak bisa pilih < 7 hari lalu
            });
        });
    });

    /********************* TABLE MAIN (history) *******************/
    tableMainSent = $('#tableMainSent').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            orderable: true,
            targets: 1
        }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        columns: [
            { data: "no_history" },
            { data: "jenis_cuci" },
            {
                data: "jenis_sub",
                render: data => data ? data.jenis_nama_sub : "-"
            },
            {
                data: "jenis_sub",
                render: data => data ? data.ukuran : "-"
            },
            { data: "qty" },
            { data: "tgl_serah" },
            {
                data: "unit_tujuan",
                render: data => data ? data.nama : "-"
            },
            {
                data: "unit_asal",
                render: data => data ? data.nama : "-"
            },
           
            { data: "tgl_kirim" },
            { data: "ketBalik" },   
            { data: "pic" },
            { data: "btn" }
        ],
        order: [[0, "desc"]],
        ajax: {
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            beforeSend: function () {
                if (tableMainSent.hasOwnProperty('settings')) {
                    tableMainSent.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('linen-mutasi/tableMainSent'),
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });

    /* --- footer filter (tableMain) --- */
    $('#tableMainSent tfoot th').each(function () {
        const title = $('#tableMainSent tfoot th').eq($(this).index()).text();
        $(this).html(title !== "ID" ? `<input type="text" class="form-control form-control-sm form-datatable" placeholder="Cari ${title}" />` : '');
    });

    tableMainSent.columns().every(function () {
        const that = this;
        $('input', this.footer()).on('keyup change', function () {
            that.search(this.value).draw();
        });
    });

});

/********************* ACTION BUTTONS ***************************/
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
                url: base_url('linen-mutasi/deleteData'),
                data: {
                    id,
                    stat: "delete",
                    _token: $('meta[name="csrf-token"]').attr('content')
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

function validasiData(id) {
    Swal.fire({
        title: 'Konfirmasi Approval',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Approval',
        cancelButtonText : 'Batal',
        reverseButtons   : true
    }).then((result) => {
        if (result.isConfirmed) {

            $.ajax({
                type: 'POST',
                url : base_url('linen-mutasi/validasiData'),
                data: {
                    id,
                    stat  : 'validate',
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: disabled,
                success: function (obj) {
                    enabled();
                    if (obj.metadata.code === 200) {
                        toastbs(obj.metadata.message, 'Berhasil', 'success');
                        tableMain.ajax.reload();
                        tableMainUnit.ajax.reload();
                        tableMainSent.ajax.reload();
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


$('#tableMainUnit').on('input', '.input-jumlah', function () {
    const max  = parseInt($(this).data('max'), 10) || 0;
    const val  = parseInt($(this).val(), 10)      || 0;

    if (val > max) {
        Swal.fire({
            icon: 'warning',
            title: 'Melebihi stok!',
            text : 'Jumlah tidak boleh lebih dari ' + max,
            timer: 1500,
            showConfirmButton: false
          });          

        $(this).val(max);           
    }
});


$('#tableMainUnit').on('click', '.simpan-linen', function () {
   
    const $btn = $(this);            
    const id   = $btn.data('id');   

  
    const unit_tujuan   = $('.select2-unit-tujuan[data-id="'+id+'"]').val();
    const jumlah        = $('.input-jumlah[data-id="'+id+'"]').val();
    const tanggal       = $('.input-tanggal[data-id="'+id+'"]').val();
    const infeksius     = $('.select-infeksius[data-id="'+id+'"]').val();
    const keterangan    = $('.textarea-keterangan[data-id="'+id+'"]').val();


    const unit_asal_id  = $btn.data('unit_id');
    const jenis_id      = $btn.data('jenis_id');
    const jenis_sub_id  = $btn.data('jenis_sub_id');
    const ukuran        = $btn.data('ukuran');


    if (!unit_tujuan) {
        return Swal.fire('Peringatan', 'Unit tujuan wajib dipilih', 'warning');
    }
    if (!jumlah || jumlah <= 0) {
        return Swal.fire('Peringatan', 'Jumlah harus > 0', 'warning');
    }


    $.ajax({
        url : base_url('linen-mutasi/insertMutasiLinen'),
        type: 'POST',
        data: {
            id,
            unit_id        : unit_asal_id,
            unit_tujuan_id : unit_tujuan,
            jumlah,
            tgl_serah      : tanggal,       // format dd-mm-YYYY
            infeksius,
            keterangan,
            jenis_id,
            jenis_sub_id,
            ukuran,
            _token         : $('meta[name="csrf-token"]').attr('content')
        },

        beforeSend: function () {
            $btn.prop('disabled', true);    
        },

        success: function (res) {
            if (res.metadata.code === 200) {
                Swal.fire('Sukses', res.metadata.message, 'success');
                tableMain.ajax.reload();
                tableMainUnit.ajax.reload();
                tableMainSent.ajax.reload();
            } else {
                Swal.fire('Gagal', res.metadata.message, 'error');
            }
        },

        error: function (xhr) {
            Swal.fire(
                'Error',
                xhr.responseJSON?.metadata?.message || 'Terjadi kesalahan',
                'error'
            );
        },

        complete: function () {
            $btn.prop('disabled', false);  
        }
    });
});


function kirimBalik(id) {
    Swal.fire({
        title: 'Konfirmasi Kirim Balik',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Kirim Balik Unit',
        cancelButtonText : 'Batal',
        reverseButtons   : true
    }).then((result) => {
        if (result.isConfirmed) {

            $.ajax({
                type: 'POST',
                url : base_url('linen-mutasi/kirimBalik'),
                data: {
                    id,
                    stat  : 'validate',
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: disabled,
                success: function (obj) {
                    enabled();
                    if (obj.metadata.code === 200) {
                        toastbs(obj.metadata.message, 'Berhasil', 'success');
                        tableMain.ajax.reload();
                        tableMainUnit.ajax.reload();
                        tableMainSent.ajax.reload();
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


$('#tableMainSent').on('click', '.kirim-balik', function () {
   
    const $btn = $(this);            
    const id   = $btn.data('id');   

    const tanggal       = $('.input-tgl_kirim[data-id="'+id+'"]').val();
    const keterangan    = $('.textarea-ketBalik[data-id="'+id+'"]').val();


    if (!tanggal) {
        return Swal.fire('Peringatan', 'Tanggal wajib dipilih', 'warning');
    }


    $.ajax({
        url : base_url('linen-mutasi/kirimBalik'),
        type: 'POST',
        data: {
            id,
            tgl_serah      : tanggal,       
            keterangan,
            _token         : $('meta[name="csrf-token"]').attr('content')
        },

        beforeSend: function () {
            $btn.prop('disabled', true);    
        },

        success: function (res) {
            if (res.metadata.code === 200) {
                Swal.fire('Sukses', res.metadata.message, 'success');
                tableMain.ajax.reload();
                tableMainUnit.ajax.reload();
                tableMainSent.ajax.reload();
            } else {
                Swal.fire('Gagal', res.metadata.message, 'error');
            }
        },

        error: function (xhr) {
            Swal.fire(
                'Error',
                xhr.responseJSON?.metadata?.message || 'Terjadi kesalahan',
                'error'
            );
        },

        complete: function () {
            $btn.prop('disabled', false);  
        }
    });
});




  

