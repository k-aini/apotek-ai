@extends('layouts.main')

@push('style-default')
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
@endpush

@section('content')





<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h5>Gizi Skala Comstock</h5>
                    <button class="btn btn-light btn-refresh">Refresh</button>
                    <ul class="nav nav-tabs">
                        <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#step-1-tab">Data pasien</a></li>
                        <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#step-2-tab">Export data pasien</a></li>
                        <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#step-3-tab">Validasi</a></li>
                    </ul>
                </div>
                <div class="card-body">
                    <form action="#" method="POST">
                        <div class="tab-content">
                            <!-- Step 1 -->
                            <div class="tab-pane fade show active" id="step-1-tab">
                <div class="table-responsive">
                    <table id="tableMain" class="display">
                        <thead>
                            <tr>
                                <th>Id asal</th>
                                <th>Tgl Permintaan</th>
                                <th>Nama Pasien</th>
                                <th>Jenis kelamin</th>
                                <th>Tgl Lahir</th>
                                <th>Bentuk diet</th>
                                <th>Waktu makan</th>
                                <th>aksi</th>
                              
                                
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                            <th>Id asal</th>
                                <th>Tgl Permintaan</th>
                                <th>Nama Pasien</th>
                                <th>Jenis kelamin</th>
                                <th>Tgl Lahir</th>
                                <th>Bentuk diet</th>
                                <th>Waktu makan</th>
                                <th>aksi</th>
                            </tr>
                        </tfoot>
                        <tbody>
                        </tbody>
                    </table>
                </div>
                                
                                <button class="btn btn-primary nextBtn">Next</button>
                            </div>

                            <!-- Step 2 -->
                            <div class="tab-pane fade" id="step-2-tab">
                            <form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET" action="{{url('gizi-skala-comstock/tableExport')}}">
                <div class="row">
                                         
                        <div class="form-group">                           
                            <label>Tanggal Permintaan</label>
                            <div class="input-group mb-3">
                                <input class="form-control calendar" type="text" name="tgl_mulai" id="tgl_mulai" value="{{date('01-m-Y')}}" >
                                <span class="input-group-text">S/D</span>
                                <input class="form-control calendar" type="text" name="tgl_selesai" id="tgl_selesai" value="{{date('d-m-Y')}}" >
                            </div>
                        
                    
                            <div class="col-sm-12">                        
                                <div class="form-group">                           
                                    <label>Waktu Makan</label>
                                    <div class="input-group mb-3">
                                        <select name="waktu_makan" id="waktu_makan" class="form-select " required>
                                            <option value="">ALL</option>
                                            <option value="1">Pagi</option>
                                            <option value="2">Siang</option>
                                            <option value="3">Malam</option>
                                        </select>   
                                    </div>
                                </div>
                            </div>        
                    </div>  
                </div>

                <div class="row">
                    <div class="col-sm-4">
                    </div>
                    <div class="col-sm-4">                        
                        <div class="form-group"> 
                            <div class="input-group mb-3">
                                <button type="button" class="btn btn-light btn-preview-inOut">Preview</button>
                                <button type="submit" class="btn btn-danger btn-print-inOut">Cetak</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                    </div>
                    <div class="col-sm-12 mt-5 preview-data table-responsive">
                    </div>
                </div>

            </form>
                <div class="table-responsive">
                    <!-- <table id="tableExport" class="display">
                        <thead>
                            <tr>
                                <th>Id_asal</th>
                                <th>Tgl Permintaan</th>
                                <th>Nama Pasien</th>
                                <th>Jenis kelamin</th>
                                <th>Status</th>
                                <th>Tgl Lahir</th>
                                <th>Bentuk diet</th>
                                <th>Waktu makan</th>
                                <th>aksi</th>
                              
                                
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                            <th>Id asal</th>
                            <th>Tgl Permintaan</th>
                            <th>Nama Pasien</th>
                                <th>Jenis kelamin</th>
                                <th>Status</th>
                                <th>Tgl Lahir</th>
                                <th>Bentuk diet</th>
                                <th>Waktu makan</th>
                                <th>ID</th>
                            </tr>
                        </tfoot>
                        <tbody>
                        </tbody>
                    </table> -->
                </div>
                            </div>

                            <!-- Step 3 -->
                            <div class="tab-pane fade" id="step-3-tab">
                                
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.nav-tabs .nav-link').forEach((tab, index) => {
        tab.addEventListener('click', () => {
            showStep(index);
        });
    });

    function showStep(stepNumber) {
        document.querySelectorAll('.nav-tabs .nav-link').forEach((tab, index) => {
            tab.classList.toggle('active', index === stepNumber);
        });

        document.querySelectorAll('.tab-pane').forEach((step, index) => {
            step.classList.toggle('show', index === stepNumber);
            step.classList.toggle('active', index === stepNumber);
        });
    }
</script>






    @endsection

@push('script-default')
<script src="{{ asset('/theme/cuba/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{  asset('/js/gizi-comstock.js?v='.rand(1,9)) }}"></script>
@endpush