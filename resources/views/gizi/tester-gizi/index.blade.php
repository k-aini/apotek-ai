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
                        <button class="btn btn-success" data-bs-toggle="modal" data-title="Validasi Data" data-post-id="" data-action-url="gizi-tester/formValidasi" data-bs-target="#form-modal">
                            Validasi Barang
                        </button>
                    
                        @endif
                    </div>


                    <div class="card">
                <div class="card-body">
                <div class="alert alert-info"> 
                        <strong>Informasi</strong>
                        Tolong memasukkan satuan terkecil pada aplikasi .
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

                <div class="table-responsive">
                    <table id="tableMain" class="display">
                        <thead>
                            <tr>
                                <th>Jenis Barang</th>
                                <th>Jenis</th>
                                <th>Nama Barang</th>
                                <th>Kode Barang</th>
                                <th style="width: 100px;text-align: center;">stock</th>
                                <th style="width: 100px;text-align: center;">stock blm validasi</th>
                                <th style="width: 100px;text-align: center;">satuan</th>
                                <th>Status</th>
                                <th style="width: 150px;text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Nama Barang</th>
                                <th>Jenis</th>
                                <th>Nama Barang</th>
                                <th>Kode Barang</th>
                                <th>stock</th>
                                <th>stock blm validasi</th>
                                <th>satuan</th>
                                <th>status</th>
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
@endsection

@push('script-default')
<script src="{{ asset('/theme/cuba/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{  asset('/js/gizi-tester.js?v='.rand(1,9)) }}"></script>
@endpush