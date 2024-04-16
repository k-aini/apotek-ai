@extends('layouts.main')

@push('style-default')
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
@endpush

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <!-- <div class="ml-1 mb-4">
                    <button class="btn btn-light btn-refresh">Refresh</button>
                    <button class="btn btn-warning" data-bs-toggle="modal" data-title="List Stok Gizi" data-post-id="" data-action-url="giziPermintaanKs/listGiziStok" data-bs-target="#form-modal">
                        List Stock
                    </button>
                    @if($validasi == 1)
                    <button class="btn btn-success" data-bs-toggle="modal" data-title="Validasi Data" data-post-id="" data-action-url="giziPermintaanKs/formValidasi" data-bs-target="#form-modal">
                        Validasi Barang
                    </button>
                   
                    @endif
                </div> -->


                <div class="card">
            <div class="card-body">
            <div class="alert alert-info"> 
                    <strong>Informasi</strong>
                    Tolong memasukkan satuan terkecil pada aplikasi .
                </div>
                <form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}">
                    @csrf
                    <input type="hidden" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
                    
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Cari Bahan</label>
                                <select name="gizimenu_ks" id="gizimenu_ks" class="form-select ">
                                </select>
                                <input type="hidden" name="nama" id="nama" value="{{ isset($data['nama']) ? $data['nama'] : '' }}">
                                <input type="hidden" name="gizimenu_id" id="gizimenu_id" value="{{ isset($data['gizimenu_id']) ? $data['gizimenu_id'] : '' }}">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Jumlah Pesanan</label> 
                                <input type="text" class="form-control" name="qty" id="qty" value="0" required />
                            </div>
                        </div>
                        
                        <div class="col-sm-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Harga</label><small>*satuan</small>
                                <input type="text" class="form-control" name="harga_jual" id="harga_jual" value="{{ isset($data['harga']) ? $data['harga'] : '' }}" required readonly />
                            </div>
                         </div>

                        
                        <div class="col-sm-6">
                             <div class="form-group mb-3">
                                <label class="form-label">Tanggal</label>
                                <input type="text" class="form-control calendar" name="tanggal" id="tanggal" value="{{ isset($data['tanggal']) ? $data['tanggal'] : date('d-m-Y') }}" required />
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
                        <button type="submit" class="btn btn-primary btn-sm btn-submit-inputpermintaan">
                            Simpan
                        </button>
                        <a href="{{url('giziPermintaanKs')}}" class="btn btn-light btn-sm">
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
                                <th>Tanggal</th>
                                <th>No transaksi </th>
                                <th>Menu</th>
                                <th style="width: 100px;text-align: center;">Jumlah</th>
                                <th>Jumlah ACC</th>
                                <th>Status</th>
                                <th style="width: 150px;text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Tanggal</th>
                                <th>No transaksi </th>
                                <th>Menu</th>
                                <th>Jumlah</th>
                                <th>Jumlah ACC</th>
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
<script>
    $(document).ready(function() {
        $('#qty, #harga').on('input', function() {
            var qty = $('#qty').val();
            var harga = $('#harga').val();
            var total_harga = qty * harga;
            $('#total_harga').val(total_harga);
        });
    });
</script>
<script src="{{ asset('/theme/cuba/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{  asset('/js/gizi-permintaan-ks.js?v='.rand(1,9)) }}"></script>
@endpush