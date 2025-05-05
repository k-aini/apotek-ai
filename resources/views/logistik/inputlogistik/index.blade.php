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
                    <button class="btn btn-primary" data-bs-toggle="modal" data-title="Tambah Data" data-post-id="" data-action-url="inputlogistik/formAdd" data-bs-target="#form-modal">
                        Tambah
                    </button>
                    <button class="btn btn-light btn-refresh">Refresh</button>
                    @if($validasi == 1)
                    <button class="btn btn-info" data-bs-toggle="modal" data-title="List Data" data-post-id="" data-action-url="inputlogistik/listLogistik" data-bs-target="#form-modal">
                        List Logistik
                    </button>
                    <button class="btn btn-success" data-bs-toggle="modal" data-title="Validasi Data" data-post-id="" data-action-url="inputlogistik/formValidasi" data-bs-target="#form-modal">
                        Validasi Barang
                    </button>
                    </button>
                    <button class="btn btn-secondary btn-rak" data-title="Penempatan Rak"  data-action-url="{{ url('inputlogistik/rak') }}" > 
                      Penempatan Rak </button>
                   
                    @endif
                </div>


                <div class="card">
            <div class="card-body">
                <div class="alert alert-info">
                    <strong>Informasi</strong>
                    Jika barang baru mohon klik tambah 
                </div>
                <form name="form_logistik" id="form_logistik" autocomplete="off" method="POST" action="{{$url2}}">
                    @csrf
                    <input type="hidden" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Cari Logistik</label>
                                <select name="logistik_id" id="logistik_id" class="form-select ">
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                                <label class="form-label">Qty</label> 
                                <input type="text" class="form-control" name="qty" id="qty" value="0" required />
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                                <label class="form-label">Garansi</label> 
                                <input type="text" class="form-control" name="garansi" id="garansi" value="0" required />
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                                <label class="form-label">Harga</label>
                                <input type="text" class="form-control money" name="brgHarga" id="brgHarga" value="{{ isset($data['brgHarga']) ? $data['brgHarga'] : '' }}" required />
                            </div>
                         </div>

                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                                <label class="form-label">Supplier</label>
                                <input type="hidden" id="supplier_hidden" value="{{ isset($data['brgSupp']) ? $data['brgSupp'] : '' }}">
                                <select name="supplier" id="supplier" class="form-select "></select>
                            </div>
                        </div>
                        
                        
                        <div class="col-sm-3">
                             <div class="form-group mb-3">
                                <label class="form-label">Tanggal terima</label>
                                <input type="text" class="form-control calendar" name="brgTanggalTerima" id="brgTanggalTerima" value="{{ isset($data['brgTanggalTerima']) ? $data['brgTanggalTerima'] : '' }}" required readonly />
                             </div>
                        </div> 
                        
                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                                <label class="form-label">Letak Rak</label>
                                <select name="rak_id" id="rak_id" class="form-select " required></select>
                            </div>
                        </div>


                    </div>

                    <div class="form-group right">
                        <button type="submit" class="btn btn-primary btn-sm btn-submit-inputlogistik">
                            Simpan
                        </button>
                        <a href="{{url('inputlogistik')}}" class="btn btn-light btn-sm">
                            Reset
                        </a>
                    </div>
                </form>
            </div>
        </div>

                <div class="table-responsive">
                    <table id="tableMain" class="display">
                        <thead>
                            <tr>
                                <th>Jenis</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th style="width: 100px;text-align: center;">Merk</th>
                                <th style="width: 100px;text-align: center;">Tipe</th>
                                <th style="width: 100px;text-align: center;">Qty</th>
                                <th style="width: 100px;text-align: center;">Qty blm Val</th>
                                <th style="width: 100px;text-align: center;">Letak Rak</th>
                                <th style="width: 100px;text-align: center;">Gambar</th>
                                <th style="width: 100px;text-align: center;">Status</th>
                                <th style="width: 150px;text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Jenis</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Merk</th>
                                <th>Tipe</th>
                                <th>Qty</th>
                                <th>Qty blm Val</th>
                                <th>Letak Rak</th>
                                <th>Gambar</th>
                                <th>Status</th>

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
<script src="{{  asset('/js/inputlogistik.js?v='.rand(1,9)) }}"></script> 
@endpush