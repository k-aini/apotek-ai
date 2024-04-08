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
                    <button class="btn btn-light btn-refresh">Refresh</button>
                    <button class="btn btn-warning" data-bs-toggle="modal" data-title="List Stok Gizi" data-post-id="" data-action-url="gizi-input/listGiziStok" data-bs-target="#form-modal">
                        List Stock
                    </button>
                    @if($validasi == 1)
                    <button class="btn btn-success" data-bs-toggle="modal" data-title="Validasi Data" data-post-id="" data-action-url="gizi-input/formValidasi" data-bs-target="#form-modal">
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
                <form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}">
                    @csrf
                    <input type="hidden" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Cari Bahan</label>
                                <select name="gizibahan_sub_id" id="gizibahan_sub_id" class="form-select ">
                                </select>
                                <input type="hidden" name="nama" id="nama" value="{{ isset($data['nama']) ? $data['nama'] : '' }}">
                                <input type="hidden" name="gizibahan_id" id="gizibahan_id" value="{{ isset($data['gizibahan_id']) ? $data['gizibahan_id'] : '' }}">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                                <label class="form-label">Pembayaran</label>
                                <select class="form-control" name="pembayaran" id="pembayaran">
                                    @foreach($pembayaran as $val)
                                    <option value="{{$val}}" {{ isset($data['pembayaran']) && $data['pembayaran']==$val ? 'selected' : '' }}>{{$val}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                                <label class="form-label">Qty</label> 
                                <input type="text" class="form-control" name="qty" id="qty" value="0" required />
                                <input type="hidden" class="form-control" name="qtylama" id="qtylama" value="0" />
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                                <label class="form-label">Satuan</label>
                                <select class="form-control" name="satuan_id" id="satuan_id">
                                    @foreach($satuan as $val)
                                    <option value="{{$val->satuan}}" {{ isset($data['satuan']) && $data['satuan']==$val->satuan ? 'selected' : '' }} >{{$val->satuan}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                                <label class="form-label">Harga</label><small>*satuan</small>
                                <input type="text" class="form-control money" name="harga" id="harga" value="{{ isset($data['harga']) ? $data['harga'] : '' }}" required />
                                <label class="form-label">Total Harga</label>
                                <input type="text" class="form-control money" name="total_harga" id="total_harga" value="" required />
                            </div>
                         </div>

                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                                <label class="form-label">Supplier</label>
                                <select name="supplier_id" id="supplier_id" class="form-select "></select>
                            </div>
                        </div>
                        <div class="col-sm-3">
                             <div class="form-group mb-3">
                                <label class="form-label">Tanggal terima</label>
                                <input type="text" class="form-control calendar" name="tgl_beli" id="tgl_beli" value="{{ isset($data['tgl_beli']) ? $data['tgl_beli'] : date('d-m-Y') }}" required />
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
                        <button type="submit" class="btn btn-primary btn-sm btn-submit-inputgizibahan">
                            Simpan
                        </button>
                        <a href="{{url('gizi-input')}}" class="btn btn-light btn-sm">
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
<script src="{{  asset('/js/gizi-input.js?v='.rand(1,9)) }}"></script>
@endpush