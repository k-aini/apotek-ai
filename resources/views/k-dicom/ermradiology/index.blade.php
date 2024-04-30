@extends('layouts.main')

@push('style-default')
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
<style>
  /* Styles for overlay */
  .overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    z-index: 9999;
    display: none;
  }

  /* Styles for spinner */
  .spinner {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: 10000;
    display: none;
  }

  /* Styles for content */
  .z-content {
    z-index: 1;
  }

  #imagepreview {
    display: flex; /* Mengaktifkan flexbox */
    flex-wrap: wrap; /* Mengatur wrap konten ke baris baru jika tidak muat */
    }

    .img-preview-container {
        margin-right: 20px; /* Jarak antara gambar dan checkbox */
        margin-bottom: 20px; /* Jarak antara baris */
        display: flex; /* Mengaktifkan flexbox di dalam kontainer */
        align-items: center; /* Pusatkan vertikal di dalam kontainer */
    }

    .img-preview {
        width: 200px; /* Ubah sesuai kebutuhan */
        height: auto; /* Tinggi gambar akan disesuaikan secara proporsional */
        margin-left: 10px; /* Jarak antara gambar dan checkbox */
    }
</style>
@endpush

@section('content')
<div class="overlay"></div>

<div class="spinner">
    <div class="loader-box">
        <div class="loader-2"></div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="ml-1 mb-4">
                    <button class="btn btn-pill btn-outline-primary" data-bs-toggle="modal" data-title="Cari Data Pasien Radiology" data-post-id="" data-action-url="ermradiology/findPasien" data-bs-target="#form-modal">
                        Cari Data
                    </button>
                    <button class="btn btn-pill btn-outline-info" data-bs-toggle="modal" data-title="Cetak Data ERM" data-post-id="" data-action-url="ermradiology/listPasien" data-bs-target="#form-modal">
                        Cetak Data
                    </button>
                    <button class="btn btn-pill btn-outline-success" data-bs-toggle="modal" data-title="Selesaikan ERM" data-post-id="" data-action-url="ermradiology/doneERM" data-bs-target="#form-modal">
                        Selesaikan ERM
                    </button>
                </div>
                <form name="form_erm" id="form_erm" autocomplete="off" method="POST" action="{{$url}}" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                                <label class="form-label">Nomor Transaksi</label>
                                <input type="hidden" name="mhrnomer" id="mhrnomer">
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
                                <label class="form-label">Tanggal Permintaan</label> 
                                <input type="text" class="form-control" name="tglpermintaan" id="tglpermintaan" readonly>
                            </div>
                        </div>    
                        <div class="col-sm-4">
                            <div class="form-group mb-3">
                                <label class="form-label">Kode Asal</label> 
                                <input type="text" class="form-control" name="kodeasal" id="kodeasal" readonly>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group mb-3">
                                <label class="form-label">Detail Produk</label> 
                                <select name="detailproduk" id="detailproduk" class="form-select "></select>
                            </div>
                        </div> 
                        <div class="col-sm-4">
                            <div class="form-group mb-3">
                                <label class="form-label">Produk</label> 
                                <input type="hidden" name="kdproduk" id="kdproduk">
                                <input type="hidden" name="nomerurutdet" id="nomerurutdet">
                                <input type="text" class="form-control" name="produk" id="produk" readonly>
                            </div>
                        </div>    
                        <div class="col-sm-4">
                            <div class="form-group mb-3">
                                <label class="form-label">Nomor Transaksi Billing</label> 
                                <input type="hidden" name="orderbill" id="orderbill">
                                <input type="hidden" name="notransbilling" id="notransbilling">
                                <input type="hidden" name="kdunit" id="kdunit">
                                <select name="nomorpermintaan" id="nomorpermintaan" class="form-select "></select>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group mb-3">
                                <label class="form-label">Tanggal Masuk</label> 
                                <input type="text" class="form-control" name="tglmasuk" id="tglmasuk" readonly>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group mb-3">
                                <label class="form-label">Kode Produk Billing</label> 
                                <input type="text" class="form-control" name="kdprodukbilling" id="kdprodukbilling" readonly>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Data Alat</label> 
                                <select name="modalityalat" id="modalityalat" class="form-select "></select>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Upload Gambar</label> 
                                <input class="form-control" type="file" id="uploadGambar" name="uploadGambar" >
                            </div>
                        </div>
                        <div class="col-sm-12" id="imagepreview">
                            
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group mb-3">
                            <button type="submit" class="btn btn-primary btn-sm btn-submit">
                                Simpan
                            </button>
                            <!-- <button type="button" class="btn btn-secondary btn-sm btn-reset" onclick="resetDiv()">
                                    Reset Gambar
                            </button> -->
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
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/viewerjs/1.11.1/viewer.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/viewerjs/1.11.1/viewer.min.js"></script>
@endpush