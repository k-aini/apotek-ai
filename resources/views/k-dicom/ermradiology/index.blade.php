@extends('layouts.main')

@push('style-default')
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="ml-1 mb-4">
                    <button class="btn btn-pill btn-outline-primary" data-bs-toggle="modal" data-title="Cari Data Pasien Radiology" data-post-id="" data-action-url="ermradiology/findPasien" data-bs-target="#form-modal">
                        Cari Data
                    </button>
                    <button class="btn btn-pill btn-outline-light txt-dark btn-refresh">Refresh</button>
                </div>
                <form name="form_erm" id="form_erm" autocomplete="off" method="POST" action="{{$url}}">
                    @csrf
                    <input type="hidden" name="id" id="id" value="">
                    <div class="row">
                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                                <label class="form-label">Nomor Transaksi</label>
                                <input type="text" name="notrans" id="notrans" class="form-control" readonly>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group mb-3">
                                <label class="form-label">No RM</label> 
                                <input type="text" class="form-control" name="norm" id="norm" readonly>
                            </div>
                        </div>
                        <div class="col-sm-5">
                            <div class="form-group mb-3">
                                <label class="form-label">Nama Pasien</label> 
                                <input type="text" class="form-control" name="namapasien" id="namapasien" readonly>
                            </div>
                        </div>  
                        <div class="col-sm-2">
                            <div class="form-group mb-3">
                                <label class="form-label">Tanggal Lahir</label> 
                                <input type="text" class="form-control" name="tgllahir" id="tgllahir" readonly>
                            </div>
                        </div>    
                        <div class="col-sm-4">
                            <div class="form-group mb-3">
                                <label class="form-label">Alamat</label> 
                                <input type="text" class="form-control" name="alamat" id="alamat" readonly>
                            </div>
                        </div> 
                        <div class="col-sm-4">
                            <div class="form-group mb-3">
                                <label class="form-label">Produk</label> 
                                <input type="text" class="form-control" name="produk" id="produk" readonly>
                            </div>
                        </div>    
                        <div class="col-sm-4">
                            <div class="form-group mb-3">
                                <label class="form-label">DICOM File</label> 
                                <select name="dicomfile" id="dicomfile" class="form-select "></select>
                            </div>
                        </div>    
                        <div class="col-sm-12">
                            <div class="form-group mb-3">
                                <label class="form-label">Hasil</label> 
                                <textarea rows="20" name="hasil" id="hasil" placeholder="HASIL RADIOLOGY"></textarea>
                            </div>
                        </div>    
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group mb-3">
                            <button type="submit" class="btn btn-primary btn-sm btn-submit">
                                Simpan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script-default')
<script src="{{ asset('/theme/cuba/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{  asset('/js/ermradiology.js') }}"></script>
<script src="https://cdn.ckeditor.com/4.16.1/standard/ckeditor.js"></script>
@endpush