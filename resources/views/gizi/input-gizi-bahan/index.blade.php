@extends('layouts.main')

@push('style-default')
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
@endpush

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <ul class="nav nav-pills" id="pills-icontab" role="tablist">
                    @if(Auth::user()->group_id == 1 || Auth::user()->group_id == 12|| Auth::user()->group_id == 14)
                        <li class="nav-item"><a class="nav-link active" id="pills-iconhome-tab" data-bs-toggle="pill" href="#pills-iconhome" role="tab" aria-controls="pills-iconhome" aria-selected="true"><i class="icofont icofont-fruits"></i>Pembelian</a></li>
                        <li class="nav-item"><a class="nav-link" id="pills-iconunit-tab" data-bs-toggle="pill" href="#pills-iconunit" role="tab" aria-controls="pills-iconunit" aria-selected="false"><i class="icofont icofont-lobster"></i>Koreksi</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link active" id="pills-iconhome-tab" data-bs-toggle="pill" href="#pills-iconhome" role="tab" aria-controls="pills-iconhome" aria-selected="true"><i class="icofont icofont-fruits"></i>Pembelian</a></li>
                    @endif
                </ul>
            </div>
            <div class="card-body megaoptions-border-space-sm">
                <div class="tab-content" id="pills-icontabContent">
                    <div class="tab-pane fade show active" id="pills-iconhome" role="tabpanel" aria-labelledby="pills-iconhome-tab">
                        <div class="card-body">
                            <div class="ml-1 mb-4">
                                <button class="btn btn-light btn-refresh">Refresh</button>
                                <button class="btn btn-warning" data-bs-toggle="modal" data-title="List Stok Gizi" data-action-url="gizi-input/listGiziStok" data-bs-target="#form-modal">
                                    List Stock
                                </button>
                                @if($validasi == 1)
                                <button class="btn btn-success" data-bs-toggle="modal" data-title="Validasi Data" data-action-url="gizi-input/formValidasi" data-bs-target="#form-modal">
                                    Validasi Barang
                                </button>
                                @endif
                            </div>
                            <div class="card">
                                <div class="card-body">
                                    <div class="alert alert-info"> 
                                        <strong>Informasi</strong>
                                        Tolong memasukkan satuan terkecil pada aplikasi.
                                    </div>
                                    <form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}">
                                        @csrf
                                        <input type="hidden" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
                                        <div class="row">
                                            <!-- Bahan -->
                                            <div class="col-sm-6">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Cari Bahan</label>
                                                    <select name="gizibahan_sub_id" id="gizibahan_sub_id" class="form-select"></select>
                                                    <input type="hidden" name="nama" id="nama" value="{{ isset($data['nama']) ? $data['nama'] : '' }}">
                                                    <input type="hidden" name="gizibahan_id" id="gizibahan_id" value="{{ isset($data['gizibahan_id']) ? $data['gizibahan_id'] : '' }}">
                                                </div>
                                            </div>
                                            <!-- Pembayaran -->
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
                                            <!-- Qty -->
                                            <div class="col-sm-3">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Qty</label>
                                                    <input type="text" class="form-control" name="qty" id="qty" value="0" required />
                                                    <input type="hidden" name="qtylama" id="qtylama" value="0" />
                                                </div>
                                            </div>
                                            <!-- Satuan -->
                                            <div class="col-sm-3">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Satuan</label>

                                                    <input type="text" name="satuan_id" class="form-control" id="satuan_id" required readonly />
                                                    
                                                </div>
                                            </div>
                                            <!-- Harga -->
                                            <div class="col-sm-3">
                                                <div class="form-group mb-3">
                                                    
                                                    <label class="form-label">Total Harga</label>
                                                    <input type="text" class="form-control money" name="total_harga" id="total_harga" value="" required />

                                                    <label class="form-label">Harga</label><small>*satuan</small>
                                                    <input type="text" class="form-control money" name="harga" id="harga" value="{{ isset($data['harga']) ? $data['harga'] : '' }}" required readonly />
                                                </div>
                                            </div>
                                            <!-- Supplier -->
                                            <div class="col-sm-3">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Supplier</label>
                                                    <select name="supplier_id" id="supplier_id" class="form-select"></select>
                                                </div>
                                            </div>
                                            <!-- Tanggal Terima -->
                                            <div class="col-sm-3">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Tanggal terima</label>
                                                    <input type="text" class="form-control calendar" name="tgl_beli" id="tgl_beli" value="{{ isset($data['tgl_beli']) ? $data['tgl_beli'] : date('d-m-Y') }}" required readonly  />
                                                </div>
                                            </div>
                                            <!-- Keterangan -->
                                            <div class="col-sm-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Keterangan</label>
                                                    <textarea rows="3" class="form-control" name="keterangan" id="keterangan">{{ isset($data['keterangan']) ? $data['keterangan'] : '' }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group right">
                                            <button type="submit" class="btn btn-primary btn-sm btn-submit-inputgizibahan">Simpan</button>
                                            <a href="{{ url('gizi-input') }}" class="btn btn-light btn-sm">Reset</a>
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
                                            <th style="width: 100px;text-align: center;">Stock</th>
                                            <th style="width: 100px;text-align: center;">Stock Blm Validasi</th>
                                            <th style="width: 100px;text-align: center;">Satuan</th>
                                            <th>Status</th>
                                            <th style="width: 150px;text-align: center;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>Jenis Barang</th>
                                            <th>Jenis</th>
                                            <th>Nama Barang</th>
                                            <th>Kode Barang</th>
                                            <th>Stock</th>
                                            <th>Stock Blm Validasi</th>
                                            <th>Satuan</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                    <!-- Koreksi Tab Content -->
                    <div class="tab-pane fade" id="pills-iconunit" role="tabpanel" aria-labelledby="pills-iconunit-tab">
                    <div class="card-body">
                            
                            <div class="card">
                                <div class="card-body">
                                    <div class="alert alert-info"> 
                                        <strong>Informasi</strong>
                                        Tolong memasukkan satuan terkecil pada aplikasi.
                                    </div>
                                    <form name="form_edit" id="form_edit" autocomplete="off" method="POST" action="{{$urlEdit}}">
                                        @csrf
                                        <input type="hidden" name="id2" id="id2" value="{{ isset($data['id']) ? $data['id'] : '' }}">
                                        <div class="row">
                                            <!-- Bahan -->
                                            <div class="col-sm-6">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Cari Bahan</label>
                                                    <select name="gizibahan_sub_id2" id="gizibahan_sub_id2" class="form-select"  ></select>
                                                    <input type="hidden" name="nama2" id="nama2" value="{{ isset($data['nama']) ? $data['nama'] : '' }}">
                                                    <input type="hidden" name="gizibahan_id2" id="gizibahan_id2" value="{{ isset($data['gizibahan_id']) ? $data['gizibahan_id'] : '' }}">
                                                    <input type="hidden" name="gizibahan_edit" id="gizibahan_edit" value="{{ isset($data['gizibahan_sub_id']) ? $data['gizibahan_sub_id'] : '' }}">
                                                </div>
                                            </div>
                                            <!-- Pembayaran -->
                                            <div class="col-sm-3">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Pembayaran</label>
                                                    <select class="form-control" name="pembayaran2" id="pembayaran2">
                                                        @foreach($pembayaran as $val)
                                                        <option value="{{$val}}" {{ isset($data['pembayaran']) && $data['pembayaran']==$val ? 'selected' : '' }}>{{$val}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <!-- Qty -->
                                            <div class="col-sm-3">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Qty</label>
                                                    <input type="text" class="form-control" name="qty2" id="qty2" value="0" required />
                                                    <input type="hidden" name="qtylama2" id="qtylama2" value="0" />
                                                </div>
                                            </div>
                                            <!-- Satuan -->
                                            <div class="col-sm-3">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Satuan</label>
                                                    <select class="form-control" name="satuan_id2" id="satuan_id2">
                                                        <!-- @foreach($satuan as $val)
                                                        <option value="{{$val->satuan}}" {{ isset($data['satuan']) && $data['satuan']==$val->satuan ? 'selected' : '' }}>{{$val->satuan}}</option>
                                                        @endforeach -->
                                                    </select>
                                                </div>
                                            </div>
                                            <!-- Harga -->
                                            <div class="col-sm-3">
                                                <div class="form-group mb-3">
                                                    
                                                    <label class="form-label">Total Harga</label>
                                                    <input type="text" class="form-control money" name="total_harga2" id="total_harga2" value="" required />

                                                    <label class="form-label">Harga</label><small>*satuan</small>
                                                    <input type="text" class="form-control money" name="harga2" id="harga2" value="{{ isset($data['harga']) ? $data['harga'] : '' }}" required readonly/>
                                                </div>
                                            </div>
                                            <!-- Supplier -->
                                            <div class="col-sm-3">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Supplier</label>
                                                    <select name="supplier_id2" id="supplier_id2" class="form-select"></select>
                                                </div>
                                            </div>
                                            <!-- Tanggal Terima -->
                                            <div class="col-sm-3">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Tanggal terima</label>
                                                    <!-- <input type="text" class="form-control calendar" name="tgl_beli" id="tgl_beli" required /> -->

                                                    <input type="text" class="form-control calendar" name="tgl_beli2" id="tgl_beli2" value="{{ isset($data['tgl_beli']) ? $data['tgl_beli'] : date('d-m-Y') }}" required />
                                                </div>
                                            </div>
                                            <!-- Keterangan -->
                                            <div class="col-sm-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Keterangan</label>
                                                    <textarea rows="3" class="form-control" name="keterangan2" id="keterangan2">{{ isset($data['keterangan']) ? $data['keterangan'] : '' }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group right">
                                            <button type="submit" class="btn btn-primary btn-sm btn-submit-edit">Simpan</button>
                                            <a href="{{ url('gizi-input') }}" class="btn btn-light btn-sm">Reset</a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table id="tableMain2" class="display">
                                    <thead>
                                        <tr>
                                            <th>Jenis Barang</th>
                                            <th>Tanggal Pembelian</th>
                                            <th>Nama Barang</th>
                                            <th style="width: 100px;text-align: center;">Stock</th>
                                            <th style="width: 100px;text-align: center;">Satuan</th>
                                            <th>Status</th>
                                            <th style="width: 150px;text-align: center;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>Jenis Barang</th>
                                            <th>Jenis</th>
                                            <th>Nama Barang</th>
                                            <th>Stock</th>
                                            <th>Satuan</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('script-default')
<script>
function toNumber(value) {
    if (!value) return 0;
    return parseFloat(value.toString().replace(/\./g, '').replace(/,/g, '.')) || 0;
}

function formatDisplayNumber(num) {

    if (num === "" || num === null || typeof num === 'undefined') return "";
    var n = typeof num === 'number' ? num : parseFloat(num.toString().replace(',', '.')) || 0;
    var fixed = n.toFixed(3);
    var parts = fixed.split('.');
    var intPart = parts[0];
    var decPart = parts[1];

    intPart = intPart.replace(/\B(?=(\d{3})+(?!\d))/g, ".");

    return intPart + ',' + decPart;
}

$(document).ready(function() {

    // FORM 1
    $('#total_harga, #qty').on('input', function() {
        var total = toNumber($('#total_harga').val());
        var qty   = toNumber($('#qty').val());
        var harga = 0;

        if (qty > 0) {
            harga = total / qty;
        }

        $('#harga').val(formatDisplayNumber(harga));
    });

    $('#total_harga2, #qty2').on('input', function() {
        var total2 = toNumber($('#total_harga2').val());
        var qty2   = toNumber($('#qty2').val());
        var harga2 = 0;

        if (qty2 > 0) {
            harga2 = total2 / qty2;
        }

        $('#harga2').val(formatDisplayNumber(harga2));
    });

    $('#harga, #harga2').on('focus', function() {
        var v = $(this).val();
        $(this).val(v.toString().replace(/\./g, '').replace(',', '.'));
    }).on('blur', function() {
        var v = toNumber($(this).val());
        $(this).val(formatDisplayNumber(v));
    });

});


</script>
<script src="{{ asset('/theme/cuba/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{  asset('/js/gizi-input.js?v='.rand(1,9)) }}"></script>
@endpush