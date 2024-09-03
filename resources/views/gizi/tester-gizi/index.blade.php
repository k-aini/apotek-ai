@extends('layouts.main')

@push('style-default')
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
@endpush

@section('content')

<div class="row">
    <div class="col-12">
        @if($user == 1)
            <div class="card">
                <div class="card-body">
                    <div class="ml-1 mb-4">
                        <button class="btn btn-light btn-refresh">Refresh</button>
                        
                        @if($validasi == 1)
                        
                        <button class="btn btn-pill btn-primary btn-lg" data-bs-toggle="modal" data-title="Tambah menu" data-post-id="" data-action-url="gizimenu/formAdd" data-bs-target="#form-modal">
                            + Master Menu
                        </button>
                    
                        @endif
                    </div>


                    <div class="card">
                <div class="card-body">
                <div class="alert alert-info"> 
                        <strong>Informasi</strong>
                        Tolong Periksa kembali sebelum di simpan .
                    </div>
                    <form name="form_tester" id="form_tester" autocomplete="off" method="POST" action="{{$url}}">
                        @csrf
                        <input type="hidden" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="form-group mb-3">
                                    <label class="form-label">Cari Bahan</label>
                                    <select name="gizimenu_id" id="gizimenu_id" class="form-select ">
                                    </select>
                                    <input type="hidden" name="nama" id="nama" value="{{ isset($data['nama']) ? $data['nama'] : '' }}">
                                    
                                </div>
                            </div>
                            
                            <div class="col-sm-4">
                                <div class="form-group mb-3">
                                    <label class="form-label">Pic</label> 
                                    <input type="text" class="form-control" name="pic" id="pic" value="{{Auth::user()->name}}" readonly />
                                </div>
                            </div>
                            
                            

                            <div class="col-sm-4">
                                <div class="form-group mb-3">
                                    <label class="form-label">Boga</label>
                                    <select name="boga_id" id="boga_id" class="form-select "></select>
                                    <input type="hidden" name="boga_nama" id="boga_nama" value="{{ isset($data['nama']) ? $data['nama'] : '' }}">
                                </div>
                            </div>
 
                            <div class="col-sm-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Tester</label>
                                    <select name="nama_tester[]" id="nama_tester" class="form-select" multiple></select>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Tanggal Tester</label>
                                    <input type="text" class="form-control calendar" name="tgl_tester" id="tgl_tester" value="{{ isset($data['tgl_tester']) ? $data['tgl_tester'] : date('d-m-Y') }}" required />
                                </div>
                            </div>          
                            <div class="col-sm-12">
                                <div class="form-group mb-3">
                                    <label class="form-label">Keterangan</label>
                                    <textarea rows="3" class="form-control" name="keterangan" id="keterangan">{{ isset($data['keterangan']) ? $data['keterangan'] : '' }}</textarea>
                                </div>
                            </div>

                        </div>

                        <div class="form-group right">
                            <button type="submit" class="btn btn-primary btn-sm btn-submit-tester">
                                Simpan
                            </button>
                            <a href="{{url('gizi-tester')}}" class="btn btn-light btn-sm">
                                Reset
                            </a>
                        </div>
                    </form>
                </div>
            </div>
            
            @endif
            @if(Auth::user()->group_id == 1||Auth::user()->group_id == 8)
                <div class="table-responsive">
                    <table id="tableMain" class="display">
                        <thead>
                            <tr>
                                <th>id</th>
                                <th>Nama Makanan</th>
                                <th>Boga</th>
                                <th>Tanggal tester</th>
                                <th style="width: 100px;text-align: center;">PIC</th>
                                <th style="width: 100px;text-align: center;">Keterangan</th>
                                <th style="width: 150px;text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                            <th>id</th>
                                <th>Nama Makanan</th>
                                <th>Boga</th>
                                <th>Tanggal tester</th>
                                <th>PIC</th>
                                <th>Keterangan</th>
                                <th>Aksi</th>
                            </tr>
                        </tfoot>
                        <tbody>
                        </tbody>
                    </table>
                </div>

          
                <div class="table-responsive">
                        <table id="tableMain2" class="display">
                            <thead>
                                <tr>
                                    <th>id</th>
                                    <th>Nama Makanan</th>
                                    <th>Nama Tester</th>
                                    <th>Boga</th>
                                    <th>Tanggal tester</th>
                                    <th style="width: 100px;text-align: center;">Penilaian</th>
                                    <th style="width: 100px;text-align: center;">Note</th>
                                    <th style="width: 150px;text-align: center;">Aksi</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr>
                                <th>id</th>
                                    <th>Nama Makanan</th>
                                    <th>Nama Tester</th>
                                    <th>Boga</th>
                                    <th>Tanggal tester</th>
                                    <th>Penilaian</th>
                                    <th>Note</th>
                                    <th>Aksi</th>
                                </tr>
                            </tfoot>
                            <tbody>
                            </tbody>
                        </table>
                </div>
                
            @elseif(Auth::user()->group_id == 5 || Auth::user()->group_id == 13)
                <div class="table-responsive">
                        <table id="tableMain" class="display">
                            <thead>
                                <tr>
                                    <th>id</th>
                                    <th>Nama Makanan</th>
                                    <th>Boga</th>
                                    <th>Tanggal tester</th>
                                    <th style="width: 100px;text-align: center;">PIC</th>
                                    <th style="width: 100px;text-align: center;">Keterangan</th>
                                    <th style="width: 150px;text-align: center;">Aksi</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr>
                                <th>id</th>
                                    <th>Nama Makanan</th>
                                    <th>Boga</th>
                                    <th>Tanggal tester</th>
                                    <th>PIC</th>
                                    <th>Keterangan</th>
                                    <th>Aksi</th>
                                </tr>
                            </tfoot>
                            <tbody>
                            </tbody>
                        </table>
                </div>
            @else
                <div class="table-responsive">
                        <table id="tableMain2" class="display">
                            <thead>
                                <tr>
                                    <th>id</th>
                                    <th>Nama Makanan</th>
                                    <th>Nama Tester</th>
                                    <th>Boga</th>
                                    <th>Tanggal tester</th>
                                    <th style="width: 100px;text-align: center;">Penilaian</th>
                                    <th style="width: 100px;text-align: center;">Note</th>
                                    <th style="width: 150px;text-align: center;">Aksi</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr>
                                <th>id</th>
                                    <th>Nama Makanan</th>
                                    <th>Nama Tester</th>
                                    <th>Boga</th>
                                    <th>Tanggal tester</th>
                                    <th>Penilaian</th>
                                    <th>Note</th>
                                    <th>Aksi</th>
                                </tr>
                            </tfoot>
                            <tbody>
                            </tbody>
                        </table>
                </div>
                
            @endif
        </div>
    </div>
</div>
@endsection

@push('script-default')
<script src="{{ asset('/theme/cuba/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{  asset('/js/gizi-tester.js?v='.rand(1,9)) }}"></script>
@endpush