@extends('layouts.main')

@push('style-default')
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
@endpush
<style>
.highlight-red {
    background-color: red !important;
    color: white;
}


    .edit-antibiotik {
        width: 100%;
        height: 100px; /* Adjust the height as needed */
    }

</style>
@section('content')

<div class="row">
    
	<div class="col-sm-12 col-xxl-12 box-col-12">
        <div class="card">
            <div class="card-header">
                <ul class="nav nav-pills" id="pills-icontab" role="tablist">
                    <li class="nav-item"><a class="nav-link active" id="pills-iconhome-tab" data-bs-toggle="pill" href="#pills-iconhome" role="tab" aria-controls="pills-iconhome" aria-selected="true"><i class="icofont icofont-stethoscope-alt"></i>APD & Cuci Tangan</a></li>
                    <li class="nav-item"><a class="nav-link" id="pills-iconprofile-tab" data-bs-toggle="pill" href="#pills-iconprofile" role="tab" aria-controls="pills-iconprofile" aria-selected="false"><i class="icofont icofont-injection-syringe"></i>Benda Tajam</a></li> 
                    <li class="nav-item"><a class="nav-link" id="pills-ido-tab" data-bs-toggle="pill" href="#pills-ido" role="tab" aria-controls="pills-ido" aria-selected="false"><i class="icofont icofont-heartbeat"></i>IDO</a></li>       
                </ul>
            </div>
            <div class="card-body megaoptions-border-space-sm">

                <div class="tab-content" id="pills-icontabContent">

                    <div class="tab-pane fade show active" id="pills-iconhome" role="tabpanel" aria-labelledby="pills-iconhome-tab">
                        <div class="ml-1 mb-4">
                            <button class="btn btn-light btn-refresh">Refresh</button>
                            <button class="btn btn-success" data-bs-toggle="modal" data-title="Tambah Tindakan Unit" data-post-id="" data-action-url="ppi/formAdd" data-bs-target="#form-modal">
                                Tambah
                            </button>
                            <!-- @if($validasi == 1)
                            <button class="btn btn-warning" data-bs-toggle="modal" data-title="Validasi Data" data-post-id="" data-action-url="ppi/formValidasi" data-bs-target="#form-modal">
                                Validasi PPI
                            </button>
                            @endif -->
                        </div>

                        <div class="row">
                            <form name="form_add" id="form_add" autocomplete="off" method="POST" >
                                <div class="col-sm-4">
                                    <div class="mb-3">
                                        <label class="form-label">Unit<small>(wajib)</small></label>

                                        @if (Auth::user()->unit == 1||Auth::user()->unit == 70)
                                            <select class="form-control" name="unit_id" id="unit_id">
                                                <option value="">-- Pilih Unit --</option>
                                                @foreach($unit as $val)
                                                    <option id="option-{{ $val->id }}" value="{{ $val->id }}" {{ isset($data['unit_id']) && $data['unit_id'] == $val->id ? 'selected' : '' }}>{{ $val->nama }}</option>
                                                @endforeach
                                            </select>
                                        @else
                                            <input type="hidden" class="form-control" name="unit_id" id="unit_id" value="{{ Auth::user()->unit }}" readonly  />
                                            <input type="text" class="form-control" name="unit_nama" id="unit_nama" value="{{ Auth::user()->unit_name}}" readonly  />
                                        @endif
                                    </div>
                                </div>
                            </form>
                            <div class="table-responsive">
                                <table id="tableMain" class="display">
                                    <thead>
                                        <tr>
                                            <th>Nomor</th>
                                            <th>Unit</th>
                                            <th>Jenis</th>
                                            <th style="width: 150px;text-align: center;">Tindakan</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>Nomor</th>
                                            <th>Unit</th>
                                            <th>Jenis</th>
                                            <th>Tindakan</th>
                                            <th>ID</th>  
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div> 
                    </div>
                <div class="tab-pane fade" id="pills-iconprofile" role="tabpanel" aria-labelledby="pills-iconprofile-tab">

                        <div class="ml-1 mb-4">
                            <button class="btn btn-light btn-refresh-sejam">Refresh</button>
                            <button id="btnTambah" class="btn btn-success" data-bs-toggle="modal" data-title="Tambah Audit Benda tajam" data-post-id="" data-action-url="ppi/formAddSejam" data-bs-target="#form-modal">
                                Tambah
                            </button>
                            <!-- @if($validasi == 1)
                            <button class="btn btn-warning" data-bs-toggle="modal" data-title="Validasi Data" data-post-id="" data-action-url="ppi/formValidasi" data-bs-target="#form-modal">
                                Validasi PPI
                            </button>
                            @endif -->
                        </div>

                        <div class="row">
                            <form name="form_add" id="form_add" autocomplete="off" method="POST">
                                <div class="row">    
                                    <div class="col-sm-4">
                                        <div class="mb-3">
                                            <label class="form-label">Unit<small>(wajib)</small></label>
                                            @if (Auth::user()->unit == 1||Auth::user()->unit == 70)
                                                <select class="form-control" name="unit_id_sejam" id="unit_id_sejam">
                                                    <option value="">-- Pilih Unit --</option>
                                                    @foreach($unit as $val)
                                                        <option id="option-{{ $val->id }}" value="{{ $val->id }}" {{ isset($data['unit_id']) && $data['unit_id'] == $val->id ? 'selected' : '' }}>{{ $val->nama }}</option>
                                                    @endforeach
                                                </select>
                                            @else
                                                <input type="text" class="form-control" name="unit_id_sejam" id="unit_id_sejam" value="{{ Auth::user()->unit }}" readonly required />
                                            <input type="text" class="form-control" name="unit_nama_sejam" id="unit_nama_sejam" value="{{ Auth::user()->unit_name}}" readonly  />
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="mb-3">
                                            <label class="col-sm-3 col-form-label text-sm-end">Bulan</label>
                                            <!-- <input type="text" id="bulan_tahun_sejam" class="form-control" name="bulan_tahun_sejam" value="{{ date('m-Y') }}" required> -->

                                            <input type="text" id="bulan_tahun_sejam" class="datepicker-here form-control digits" data-language="en" data-min-view="months" data-view="months" data-date-format="mm-yyyy" name="bulan_tahun_sejam" value="{{ date('m-Y') }}" required>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <div class="table-responsive">
                                <table id="tableSejam" class="display">
                                    <thead>
                                        <tr>
                                            <th>Nomor</th>
                                            <th>Unit</th>
                                            <th>keterangan</th>
                                            <th style="width: 150px;text-align: center;">Total Nilai</th>
                                            <th>rata rata</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>Nomor</th>
                                            <th>Unit</th>
                                            <th>keterangan</th>
                                            <th>Nilai</th>
                                            <th>rata rata</th>
                                            <th>ID</th>  
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-md-12">
                                <div style="height: 350px">
                                    <div id="lineSejam" name="lineSejam" class="apex-charts"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                <div class="tab-pane fade" id="pills-ido" role="tabpanel" aria-labelledby="pills-ido-tab">

                        <div class="ml-1 mb-4">
                            <button class="btn btn-light btn-refresh-ido">Refresh</button>
                            <button class="btn btn-warning" data-bs-toggle="modal" data-title="Export Data" data-post-id="" data-action-url="ppi/formExIdo" data-bs-target="#form-modal">Export Ido</button>
                        </div>

                        <div class="row">
                        <input type="hidden" class="form-control" name="unit_ido" id="unit_ido" value="{{ Auth::user()->unit}}" readonly  />
                        <input type="hidden" class="form-control" name="unit_ido_nama" id="unit_ido_nama" value="{{ Auth::user()->unit_name}}" readonly  />
                            
                            <div class="table-responsive">
                                <table id="tableIdo" class="display"> 
                                    <thead>
                                        <tr>
                                            <th>Nama Pasien</th>
                                            <th>RM</th>
                                            <th>Dokter</th>
                                            <th>Tanggal</th>
                                            <th>Diagnosa</th>
                                            <th>Tidakan</th>
                                            <th>Jam Mulai</th>
                                            <th>Jam Selesai</th>
                                            <th style="width: 550px;text-align: center;">ANTIBIOTIK</th>
                                            <th>Status</th>
                                            <th>Kondisi Luka</th>
                                            <th>Aksi</th>

                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>Nama Pasien</th>
                                            <th>RM</th>
                                            <th>Dokter</th>
                                            <th>Tanggal</th>
                                            <th>Diagnosa</th>
                                            <th>Tidakan</th>
                                            <th>Jam Mulai</th>
                                            <th>Jam Selesai</th>
                                            <th>ANTIBIOTIK</th> 
                                            <th>Status</th>
                                            <th>Kondisi Luka</th>
                                            <th>Aksi</th> 
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                </div>
            </div>
        </div>           
     </div>
</div>
    
@endsection

@push('script-default')

<script src="{{  asset('/js/apexcharts.min.js')}}"></script>
<script src="{{ asset('/theme/cuba/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{  asset('/js/ppi.js?v='.rand(1,9)) }}"></script>
@endpush