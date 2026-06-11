@extends('layouts.main')

@push('style-default')
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
<style>
    /* Styling tambahan untuk menyesuaikan dengan tema Cuba */
    .nav-pills .nav-link.active, .nav-pills .show > .nav-link {
        background-color: #7366ff; /* Warna primary Cuba */
    }
    .nav-pills .nav-link {
        border-radius: 20px;
        padding: 10px 25px;
        font-weight: 600;
        color: #898989;
    }
    .tab-content {
        padding-top: 20px;
    }
</style>
@endpush

@section('content')
<script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header pb-0">
                <ul class="nav nav-pills nav-primary" id="pills-tab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="pills-eklaim-tab" data-bs-toggle="pill" href="#pills-eklaim" role="tab" aria-controls="pills-eklaim" aria-selected="true">
                            <i class="icofont icofont-ui-check"></i> Cek Eklaim
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="pills-missing-sep-tab" data-bs-toggle="pill" href="#pills-missing-sep" role="tab" aria-controls="pills-missing-sep" aria-selected="false">
                            <i class="icofont icofont-search-document"></i> Cek Missing SEP
                        </a>
                    </li>
                </ul>
            </div>
            
            <div class="card-body">
                <div class="tab-content" id="pills-tabContent">
                    
                    <!-- TAB 1: CEK EKLAIM (EXISTING SCRIPT) -->
                    <div class="tab-pane fade show active" id="pills-eklaim" role="tabpanel" aria-labelledby="pills-eklaim-tab">
                        <form id="form_print" autocomplete="off">
                            <div class="row">
                                <div class="col-md-4">
                                    <label class="form-label">Tanggal Keluar (Mulai)</label>
                                    <input class="form-control calendar" type="text" id="tgl_mulai" value="{{date('d-m-Y')}}">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Tanggal Keluar (Selesai)</label>
                                    <input class="form-control calendar" type="text" id="tgl_selesai" value="{{date('d-m-Y')}}">
                                </div>

                                <div class="col-md-4 d-flex align-items-end">
                                    <button type="button" class="btn btn-primary w-100 btn-cari">
                                        <i class="fa fa-search"></i> Cari Data Eklaim
                                    </button>
                                </div>
                            </div>

                            <!-- ACTION -->
                            <div class="row mt-4">
                                <div class="col-md-12 text-center">
                                    <div id="action-button"></div>
                                </div>
                            </div>

                            <!-- PROGRESS -->
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <div id="progress-area" style="display:none;">
                                        <div class="progress">
                                            <div id="progress-bar" class="progress-bar bg-success" style="width:0%">0%</div>
                                        </div>
                                        <div class="text-center mt-2" id="progress-text"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- TABLE -->
                            <div class="row mt-4">
                                <div class="col-md-12 preview-data table-responsive" id="preview-data"></div>
                            </div>
                        </form>
                    </div>

                    <!-- TAB 2: CEK MISSING SEP (PLACEHOLDER) -->
                    <div class="tab-pane fade" id="pills-missing-sep" role="tabpanel" aria-labelledby="pills-missing-sep-tab">
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label">Tanggal SEP (Mulai)</label>
                                <input class="form-control calendar" type="text" id="missing_tgl_mulai" value="{{date('d-m-Y')}}">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Tanggal SEP (Selesai)</label>
                                <input class="form-control calendar" type="text" id="missing_tgl_selesai" value="{{date('d-m-Y')}}">
                            </div>

                            <div class="col-md-4 d-flex align-items-end">
                                <button type="button" class="btn btn-info w-100 btn-cari-missing text-white">
                                    <i class="fa fa-search"></i> Cari SEP Kosong di LPK
                                </button>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-12 text-center">
                                <div id="action-missing-button"></div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-12">
                                <div id="progress-missing-area" style="display:none;">
                                    <div class="progress">
                                        <div id="progress-missing-bar" class="progress-bar bg-info" style="width:0%">0%</div>
                                    </div>
                                    <div class="text-center mt-2" id="progress-missing-text"></div>
                                </div>
                            </div>
                        </div>

                        <div id="filter-missing-area" class="mt-4 mb-3 text-center" style="display:none;">
                            <div class="btn-group" role="group" aria-label="Filter Status">
                                <input type="radio" class="btn-check btn-filter-missing" name="filterSEP" id="btnall" data-filter="all" checked>
                                <label class="btn btn-outline-secondary" for="btnall">Semua</label>

                                <input type="radio" class="btn-check btn-filter-missing" name="filterSEP" id="btnfinal" data-filter="final">
                                <label class="btn btn-outline-success" for="btnfinal">Final</label>

                                <input type="radio" class="btn-check btn-filter-missing" name="filterSEP" id="btnbelum" data-filter="belum">
                                <label class="btn btn-outline-danger" for="btnbelum">Belum Tergrouping</label>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-12 table-responsive" id="preview-missing-data"></div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script-default')
<script src="{{ asset('/theme/cuba/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{  asset('/js/rpteklaim.js?v='.rand(1,999)) }}"></script>
<script>
let globalData = [];

// =======================
// LOAD DATA
// =======================
$('.btn-cari').click(function() {

     // RESET UI
    $('#progress-area').hide();
    $('#progress-bar').css('width', '0%').text('0%');
    $('#progress-text').html('');
    $('#action-button').html('');

    let tgl_mulai = $('#tgl_mulai').val();
    let tgl_selesai = $('#tgl_selesai').val();


    // CONVERT dd-mm-yyyy → Date
    function parseTanggal(tgl){
        let parts = tgl.split('-'); // [dd, mm, yyyy]
        return new Date(parts[2], parts[1] - 1, parts[0]);
    }

    let startDate = parseTanggal(tgl_mulai);
    let endDate = parseTanggal(tgl_selesai);

    // VALIDASI 1: tanggal kebalik
    if(startDate > endDate){
        alert('Tanggal mulai tidak boleh lebih besar dari tanggal selesai!');
        return;
    }

    // VALIDASI 2: maksimal 60 hari
    let diffTime = endDate - startDate;
    let diffDays = diffTime / (1000 * 60 * 60 * 24);

    if(diffDays > 60){
        alert('Rentang tanggal maksimal 60 hari (2 bulan)!');
        return;
    }

    $.get('/rpteklaim/data', { tgl_mulai, tgl_selesai }, function(res){

        globalData = res;

        let html = `<table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>No SEP</th>
                    <th>Tgl Keluar</th>
                    <th>KD CBG</th>
                    <th>DESK</th>
                    <th>TARIF BASE</th>
                    <th>TOTAL</th>
                </tr>
            </thead><tbody>`;

        if(res.length > 0){

            $('#action-button').html(`
                <button type="button" class="btn btn-danger btn-sync">
                    Sinkronisasi (${res.length} data)
                </button>
            `);

            res.forEach((row, i)=>{
                html += `<tr>
                    <td>${i+1}</td>
                    <td>${row.FMNOSEP}</td>
                    <td>${row.TGL_KELUAR}</td>
                    <td>${row.KD_CBG ?? '<span class="text-danger">NULL</span>'}</td>
                    <td>${row.DESK ?? '<span class="text-danger">NULL</span>'}</td>
                    <td>${row.TARIF_BASE ?? '<span class="text-danger">NULL</span>'}</td>
                    <td>${row.TOTAL_CBG ?? '<span class="text-danger">NULL</span>'}</td>
                </tr>`;
            });

        } else {
            $('#action-button').html('');
            html += `<tr><td colspan="5" class="text-center">Tidak ada data</td></tr>`;
        }

        html += '</tbody></table>';
        $('#preview-data').html(html);

    });

});


// =======================
// SYNC DATA (REAL PROGRESS)
// =======================
$(document).on('click', '.btn-sync', async function(e){

    e.preventDefault();

    let sepList = globalData
        .map(x => x.FMNOSEP)
        .filter(x => x);

    // LIMIT
    if(sepList.length > 1000){
        alert('Max 1000 data!');
        return;
    }

    if(!confirm(`Sinkronisasi ${sepList.length} data ?`)) return;

    // UI LOCK
    $('.btn-sync').prop('disabled', true).text('Proses...');
    $('#progress-area').show();

    let total = sepList.length;
    let success = 0;
    let failed = 0;

    for(let i = 0; i < total; i++){

        let sep = sepList[i];

        try{

            let res = await $.ajax({
                url: '/rpteklaim/sync',
                method: 'POST',
                data: {
                    sep: sep,
                    _token: '{{ csrf_token() }}'
                }
            });

            if(res.status == 'success'){
                success++;
            } else {
                failed++;
            }

        } catch(e){
            failed++;
        }

        // UPDATE PROGRESS REAL
        let percent = Math.round(((i+1)/total)*100);

        $('#progress-bar')
            .css('width', percent+'%')
            .text(percent+'%');

        $('#progress-text').html(`
            ${i+1}/${total} diproses | 
            ✅ ${success} | ❌ ${failed}
        `);
    }

    $('.btn-sync').prop('disabled', false).text('Sinkronisasi');

    alert(`Selesai\nSuccess: ${success}\nFailed: ${failed}`);

});








let missingSepData = [];

// =======================
// 1. CARI DATA MISSING DARI SQL SERVER
// =======================
$('.btn-cari-missing').click(function() {
    // Reset UI
    $('#progress-missing-area').hide();
    $('#progress-missing-bar').css('width', '0%').text('0%');
    $('#preview-missing-data').html('<div class="text-center">Memuat data...</div>');
    $('#action-missing-button').html('');

    let tgl_mulai = $('#missing_tgl_mulai').val();
    let tgl_selesai = $('#missing_tgl_selesai').val();

    $.get('/rpteklaim/get-missing', { tgl_mulai, tgl_selesai }, function(res) {
        missingSepData = res;

        let html = `<table class="table table-bordered" id="table-missing">
            <thead>
                <tr>
                    <th>No</th>
                    <th>No SEP</th>
                    <th>Tgl SEP</th>
                    <th>No Transaksi</th>
                    <th>Status E-Klaim</th>
                </tr>
            </thead><tbody>`;

        if(res.length > 0) {
            $('#action-missing-button').html(`
                <button type="button" class="btn btn-warning btn-check-eklaim">
                    <i class="fa fa-play"></i> Cek Status E-Klaim satu per satu (${res.length} data)
                </button>
            `);

            res.forEach((row, i) => {
                html += `<tr id="row-sep-${row.FMNOSEP}">
                    <td>${i+1}</td>
                    <td>${row.FMNOSEP}</td>
                    <td>${row.FMTGL_SEP}</td>
                    <td>${row.FMNOTRANSAKSI}</td>
                    <td class="status-eklaim"><span class="badge badge-light-secondary text-dark">Menunggu...</span></td>
                </tr>`;
            });
        } else {
            html += `<tr><td colspan="5" class="text-center">Semua SEP sudah ada di LPK</td></tr>`;
        }

        html += '</tbody></table>';
        $('#preview-missing-data').html(html);
    });
});

// =======================
// 2. CEK STATUS E-KLAIM (ASYNC LOOP)
// =======================
$(document).on('click', '.btn-check-eklaim', async function() {
    if(!confirm(`Mulai cek ${missingSepData.length} data ke server E-Klaim?`)) return;

    // UI Lock
    $('.btn-check-eklaim').prop('disabled', true).html('<i class="fa fa-spin fa-spinner"></i> Memproses...');
    $('#progress-missing-area').show();

    let total = missingSepData.length;
    let sudahFinal = 0;
    let belumAda = 0;

    for(let i = 0; i < total; i++) {
        let sep = missingSepData[i].FMNOSEP;
        let $row = $(`#row-sep-${sep}`);

        // Beri tanda baris yang sedang diproses
        $row.addClass('table-warning');
        $row.find('.status-eklaim').html('<span class="badge badge-primary">Checking...</span>');

        try {
            // Panggil fungsi di Controller yang tadi sudah kita buat khusus cek 1 SEP
            let res = await $.post('/rpteklaim/check-single-sep', { 
                sep: sep,
                _token: '{{ csrf_token() }}'
            });

            if(res.status_cd == 'final') {
                sudahFinal++;
                $row.find('.status-eklaim').html(`<span class="badge badge-success">FINAL (${res.cbg_code})</span>`);
            } else {
                belumAda++;
                $row.find('.status-eklaim').html('<span class="badge badge-danger">BELUM TERGROUPING</span>');
            }
        } catch(e) {
            $row.find('.status-eklaim').html('<span class="badge badge-dark">ERROR API</span>');
        }

        // Hapus tanda baris
        $row.removeClass('table-warning');

        // Update Progress
        let percent = Math.round(((i+1)/total)*100);
        $('#progress-missing-bar').css('width', percent+'%').text(percent+'%');
        $('#progress-missing-text').html(`${i+1}/${total} SEP dicek | ✅ Final: ${sudahFinal} | ❌ Belum Tergrouping: ${belumAda}`);
        
        // Auto scroll ke baris yang sedang dicek agar user tahu sampai mana
        $row[0].scrollIntoView({ behavior: "smooth", block: "center" });
    }

    $('.btn-check-eklaim').prop('disabled', false).html('<i class="fa fa-play"></i> Ulangi Pengecekan');
    
    // 1. Munculkan area filter
    $('#filter-missing-area').fadeIn();

    // 2. Scroll kembali ke atas tab agar user bisa lihat filternya
    $('html, body').animate({
        scrollTop: $("#pills-missing-sep").offset().top - 100
    }, 500);

    alert('Pengecekan Selesai!');
});



$(document).on('change', '.btn-filter-missing', function() {
    let filter = $(this).data('filter');
    
    // Tambahkan efek fadeOut dulu supaya transisinya halus
    $('#table-missing tbody').fadeOut(100, function() {
        $('#table-missing tbody tr').each(function() {
            let statusBadge = $(this).find('.status-eklaim').text().toLowerCase();

            if (filter === 'all') {
                $(this).show();
            } else if (filter === 'final') {
                statusBadge.includes('final') ? $(this).show() : $(this).hide();
            } else if (filter === 'belum') {
                statusBadge.includes('belum') ? $(this).show() : $(this).hide();
            }
        });
        $(this).fadeIn(100);
    });
});
</script>
@endpush