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
                    <li class="nav-item"><a class="nav-link active" id="pills-iconhome-tab" data-bs-toggle="pill" href="#pills-iconhome" role="tab" aria-controls="pills-iconhome" aria-selected="true"><i class="icofont icofont-stethoscope-alt"></i>Indikator Mutu</a></li>
                    <!-- <li class="nav-item"><a class="nav-link" id="pills-iconprofile-tab" data-bs-toggle="pill" href="#pills-iconprofile" role="tab" aria-controls="pills-iconprofile" aria-selected="false"><i class="icofont icofont-injection-syringe"></i>Benda Tajam</a></li> 
                    <li class="nav-item"><a class="nav-link" id="pills-ido-tab" data-bs-toggle="pill" href="#pills-ido" role="tab" aria-controls="pills-ido" aria-selected="false"><i class="icofont icofont-heartbeat"></i>IDO</a></li>        -->
                </ul>
            </div>
            <div class="card-body megaoptions-border-space-sm">

                <div class="tab-content" id="pills-icontabContent">

                    <div class="tab-pane fade show active" id="pills-iconhome" role="tabpanel" aria-labelledby="pills-iconhome-tab">
                        <div class="ml-1 mb-4">
                            <button class="btn btn-light btn-refresh">Refresh</button>
                            @if($akses == 1)
                            <button class="btn btn-success" data-bs-toggle="modal" data-title="Tambah Indikator Mutu" data-post-id="" data-action-url="indikator/formAdd" data-bs-target="#form-modal">
                                Tambah
                            </button> 
                            @endif
                        </div>

                        <div class="row">
                            <form name="form_add" id="form_add" autocomplete="off" method="POST" >
                                <div class="col-sm-4">
                                    <div class="mb-3">
                                        <label class="form-label">Unit<small>(wajib)</small></label>

                                        @if (Auth::user()->unit == 1||Auth::user()->unit == 82)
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
                                            <th>jenis Indikator</th>
                                            <th>Indikator</th>
                                            <th>Standart</th>
                                            <th>Status</th>
                                            <th>Keterangan</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>Nomor</th>
                                            <th>jenis Indikator</th>
                                            <th>Indikator</th>
                                            <th>Standart</th>
                                            <th>Status</th>
                                            <th>Keterangan</th>
                                            <th>ID</th>  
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
<script src="{{  asset('/js/mutu.js?v='.rand(1,9)) }}"></script>
@endpush