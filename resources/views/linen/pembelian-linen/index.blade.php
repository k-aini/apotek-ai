@extends('layouts.main')

@push('style-default')
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
@endpush

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <ul class="nav nav-pills" id="pills-icontab" role="tablist">
                <li class="nav-item"><a class="nav-link active" id="pills-iconhome-tab" data-bs-toggle="pill" href="#pills-iconhome" role="tab" aria-controls="pills-iconhome" aria-selected="true"><i class="icofont icofont-baby-cloth"></i>Pembelian Linen </a></li>
                <li class="nav-item"><a class="nav-link" id="pills-iconprofile-tab" data-bs-toggle="pill" href="#pills-iconprofile" role="tab" aria-controls="pills-iconprofile" aria-selected="false"><i class="icofont icofont-bucket2"></i>Pembelian Bahan cuci</a></li>        
            </ul>
            <div class="card-body">
                <div class="tab-content" id="pills-icontabContent">
                
                    <div class="tab-pane fade show active" id="pills-iconhome" role="tabpanel" aria-labelledby="pills-iconhome-tab">
                        <div class="ml-1 mb-4">
                            <button class="btn btn-light btn-refresh">Refresh</button>
                            <button class="btn btn-warning" data-bs-toggle="modal" data-title="List Stok Unit" data-post-id="" data-action-url="linen-pembelian/listLinenStok" data-bs-target="#form-modal">
                                List Stock Jenis
                            </button>

                            <button class="btn btn-secondary" data-bs-toggle="modal" data-title="List Stok Harga" data-post-id="" data-action-url="linen-pembelian/listLinenHarga" data-bs-target="#form-modal">
                                List Stock Harga
                            </button>
                            @if($validasi == 1)
                            <button class="btn btn-success" data-bs-toggle="modal" data-title="Validasi Data" data-post-id="" data-action-url="linen-pembelian/formValidasi" data-bs-target="#form-modal">
                                Validasi Barang
                            </button>
                            @endif
                        </div>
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
                                            <label class="form-label">Cari Linen</label>
                                            <select name="jenis_sub_id" id="jenis_sub_id" class="form-select ">
                                            </select>
                                            <input type="hidden" name="nama" id="nama" value="{{ isset($data['nama']) ? $data['nama'] : '' }}">
                                            <input type="hidden" name="jenis_id" id="jenis_id" value="{{ isset($data['jenis_id']) ? $data['jenis_id'] : '' }}">
                                            <input type="hidden" name="jenis_sub_id1" id="jenis_sub_id1" value="{{ isset($data['id']) ? $data['id'] : '' }}">
                                            <input type="hidden" name="ukuran" id="ukuran" value="{{ isset($data['ukuran']) ? $data['ukuran'] : '' }}">
                                            <input type="text" name="golongan_id" id="golongan_id" value="{{ isset($data['golongan_id']) ? $data['golongan_id'] : '' }}">
                                        </div>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="form-group mb-2">
                                            <label class="form-label">Satuan</label>
                                            <select class="form-control" name="satuan" id="satuan">
                                                @foreach($pembayaran as $val)
                                                <option value="{{$val}}" {{ isset($data['satuan']) && $data['satuan']==$val ? 'selected' : '' }}>{{$val}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Qty</label> 
                                            <input type="text" class="form-control" name="qty" id="qty" value="0" required />
                                            <input type="hidden" class="form-control" name="qtylama" id="qtylama" value="0" />
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Harga</label><small>*satuan</small>
                                            <input type="text" class="form-control money" name="harga" id="harga" value="{{ isset($data['harga']) ? $data['harga'] : '' }}" required />
                                            <label class="form-label">Total Harga</label>
                                            <input type="text" class="form-control money" name="total_harga" id="total_harga" value="" required />
                                        </div>
                                    </div>

                                    <div class="col-sm-4">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Supplier</label>
                                            <select name="supplier_id" id="supplier_id" class="form-select "></select>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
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
                                    <button type="submit" class="btn btn-primary btn-sm btn-submit-input-linen">
                                        Simpan
                                    </button>
                                    <a href="{{url('linen-pembelian')}}" class="btn btn-light btn-sm">
                                        Reset
                                    </a>
                                </div>
                            </form>
                            <div class="table-responsive">
                            <table id="tableMain" class="display">
                                <thead>
                                    <tr>
                                        <th>Jenis Barang</th>
                                        <th>Nama Barang</th>
                                        <th>Ukuran</th>
                                        <th>Qty</th>
                                        <th style="width: 100px;text-align: center;">stock validasi</th>
                                        <th style="width: 100px;text-align: center;">stock blm validasi</th>
                                        <th style="width: 100px;text-align: center;">satuan</th>
                                        <th>Status</th>
                                        <th style="width: 150px;text-align: center;">Aksi</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                    <th>Jenis Barang</th>
                                        <th>Nama Barang</th>
                                        <th>Ukuran</th>
                                        <th>Qty</th>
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
                    <div class="tab-pane fade" id="pills-iconprofile" role="tabpanel" aria-labelledby="pills-iconprofile-tab">

                    <div class="ml-1 mb-4">
                            <button class="btn btn-light btn-refresh-bahan">Refresh</button>
                            <button class="btn btn-warning" data-bs-toggle="modal" data-title="List Stok Bahan" data-post-id="" data-action-url="linen-pembelian/listLinenStokBahan" data-bs-target="#form-modal">
                                List Stock Bahan
                            </button>
                            @if($validasi == 1)
                            <button class="btn btn-success" data-bs-toggle="modal" data-title="Validasi Data" data-post-id="" data-action-url="linen-pembelian/formValidasiBahan" data-bs-target="#form-modal">
                                Validasi Bahan
                            </button>
                            @endif
                    </div>
                    <div class="alert alert-info"> 
                                <strong>Informasi</strong>
                                Tolong memasukkan satuan terkecil pada aplikasi .
                        </div>
                            <form name="form_bahan" id="form_bahan" autocomplete="off" method="POST" action="{{$url2}}">
                                @csrf
                                <input type="hidden" name="id2" id="id2" value="{{ isset($data2['id']) ? $data2['id'] : '' }}">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Cari Linen</label>
                                            <select name="bahan_sub_id" id="bahan_sub_id" class="form-select ">
                                            </select>
                                            <input type="hidden" name="nama_bahan" id="nama_bahan" value="{{ isset($data2['nama']) ? $data2['nama'] : '' }}">
                                            <input type="hidden" name="bahan_id" id="bahan_id" value="{{ isset($data2['bahan_id']) ? $data2['bahan_id'] : '' }}">
                                            <input type="hidden" name="bahan_sub_id1" id="bahan_sub_id1" value="{{ isset($data2['id']) ? $data2['id'] : '' }}">
                                        </div>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="form-group mb-2">
                                            <label class="form-label">Satuan</label>
                                            <select class="form-control" name="satuan_bahan" id="satuan_bahan">
                                                @foreach($satuan2 as $val)
                                                <option value="{{$val}}" {{ isset($data2['satuan']) && $data2['satuan']==$val ? 'selected' : '' }}>{{$val}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Qty</label> 
                                            <input type="text" class="form-control" name="qty_bahan" id="qty_bahan" value="0" required />
                                            <input type="hidden" class="form-control" name="qtylama_bahan" id="qtylama_bahan" value="0" />
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Harga</label><small>*satuan</small>
                                            <input type="text" class="form-control money" name="harga_bahan" id="harga_bahan" value="{{ isset($data2['harga']) ? $data2['harga'] : '' }}" required />
                                            <label class="form-label">Total Harga</label>
                                            <input type="text" class="form-control money" name="total_harga_bahan" id="total_harga_bahan" value="" required />
                                        </div>
                                    </div>

                                    <div class="col-sm-4">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Supplier</label>
                                            <select name="supplier_id_bahan" id="supplier_id_bahan" class="form-select"></select>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Tanggal terima</label>
                                            <input type="text" class="form-control calendar" name="tgl_beli_bahan" id="tgl_beli_bahan" value="{{ isset($data2['tgl_beli']) ? $data2['tgl_beli'] : date('d-m-Y') }}" required />
                                        </div>
                                    </div>          
                                    <div class="col-sm-12">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Keterangan</label>
                                            <textarea rows="3" class="form-control" name="keterangan_bahan" id="keterangan_bahan">{{ isset($data2['keterangan']) ? $data2['keterangan'] : '' }}</textarea>
                                        </div>
                                    </div>

                                </div>

                                <div class="form-group right">
                                    <button type="submit" class="btn btn-primary btn-sm btn-submit-input-bahan">
                                        Simpan
                                    </button>
                                    <a href="{{url('linen-pembelian')}}" class="btn btn-light btn-sm">
                                        Reset
                                    </a>
                                </div>
                            </form>
                            <div class="table-responsive">
                            <table id="tableMain_bahan" class="display">
                                <thead>
                                    <tr>
                                        <th>Jenis Barang</th>
                                        <th>Nama Barang</th>
                                        <th style="width: 100px;text-align: center;">stock</th>
                                        <th style="width: 100px;text-align: center;">stock Pembelian</th>
                                        <th style="width: 100px;text-align: center;">stock blm validasi</th>
                                        <th style="width: 100px;text-align: center;">satuan</th>
                                        <th>Status</th>
                                        <th style="width: 150px;text-align: center;">Aksi</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                    <th>Jenis Barang</th>
                                        <th>Nama Barang</th>
                                        <th>stock</th>
                                        <th>stock Pembelian </th>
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

    $(document).ready(function() {
        $('#qty_Bahan, #harga_bahan').on('input', function() {
            var qty_bahan = $('#qty_bahan').val();
            var harga_bahan = $('#harga_bahan').val();
            var total_harga_bahan = qty_bahan * harga_bahan;
            $('#total_harga_bahan').val(total_harga_bahan);
        });
    });
</script>
<script src="{{ asset('/theme/cuba/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{  asset('/js/linen-pembelian.js?v='.rand(1,9)) }}"></script>
@endpush