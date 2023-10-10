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
                    @if($validasi == 1)
                    <button class="btn btn-success" data-bs-toggle="modal" data-title="Validasi Data" data-post-id="" data-action-url="gizi-input/formValidasi" data-bs-target="#form-modal">
                        Validasi Barang
                    </button>
                   
                    @endif
                </div>


                <div class="card">
            <div class="card-body">
                <form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}">
                    @csrf
                    <input type="text" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Cari Bahan</label>
                                <select name="BahanSub_id" id="BahanSub_id" class="form-select ">
                                </select>
                                <input type="text" name="nama" id="nama" value="{{ isset($data['nama']) ? $data['nama'] : '' }}">
                                <input type="text" name="gizibahan_id" id="gizibahan_id" value="{{ isset($data['gizibahan_id']) ? $data['gizibahan_id'] : '' }}">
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
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                                <label class="form-label">Satuan</label>
                                <select class="form-control" name="satuan" id="satuan">
                                    @foreach($satuan as $val)
                                    <option value="{{$val->id}}" {{ isset($data['satuan']) && $data['satuan']==$val->id ? 'selected' : '' }} >{{$val->satuan}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                                <label class="form-label">Harga</label><small>*satuan</small>
                                <input type="text" class="form-control money" name="harga" id="harga" value="{{ isset($data['harga']) ? $data['harga'] : '' }}" required />
                            </div>
                         </div>

                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                                <label class="form-label">Supplier</label>
                                <select name="supplier" id="supplier" class="form-select "></select>
                            </div>
                        </div>
                        <div class="col-sm-3">
                             <div class="form-group mb-3">
                                <label class="form-label">Tanggal terima</label>
                                <input type="text" class="form-control calendar" name="tgl_beli" id="tgl_beli" value="{{ isset($data['tgl_beli']) ? $data['tgl_beli'] : '' }}" required />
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
                                <th>Nama Barang</th>
                                <th>Jenis</th>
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
<script src="{{  asset('/js/gizi-input.js?v='.rand(1,9)) }}"></script>
@endpush