@extends('layouts.main')

@push('style-default')
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
@endpush

@section('content')

<div class="row">
    
	<div class="col-sm-12 col-xxl-6 box-col-12">
        <div class="card">
            <div class="card-header">
                <ul class="nav nav-pills" id="pills-icontab" role="tablist">
                    <li class="nav-item"><a class="nav-link active" id="pills-iconhome-tab" data-bs-toggle="pill" href="#pills-iconhome" role="tab" aria-controls="pills-iconhome" aria-selected="true"><i class="icofont icofont-stethoscope-alt"></i>APD & Cuci Tangan</a></li>
                    <li class="nav-item"><a class="nav-link" id="pills-iconprofile-tab" data-bs-toggle="pill" href="#pills-iconprofile" role="tab" aria-controls="pills-iconprofile" aria-selected="false"><i class="icofont icofont-injection-syringe"></i>Senjata Tajam</a></li> 
                    <li class="nav-item"><a class="nav-link" id="pills-ido-tab" data-bs-toggle="pill" href="#pills-ido" role="tab" aria-controls="pills-ido" aria-selected="false"><i class="icofont icofont-heartbeat"></i>IDO</a></li>       
                </ul>
            </div>
            <div class="card-body megaoptions-border-space-sm">

                <div class="tab-content" id="pills-icontabContent">

                    <div class="tab-pane fade show active" id="pills-iconhome" role="tabpanel" aria-labelledby="pills-iconhome-tab">
                        <div class="ml-1 mb-4">
                            <button class="btn btn-light btn-refresh">Refresh</button>
                            <button class="btn btn-warning" data-bs-toggle="modal" data-title="List Stok Unit" data-post-id="" data-action-url="ppi/listLinenStok" data-bs-target="#form-modal">
                                List Stock Jenis
                            </button>
                            @if($validasi == 1)
                            <button class="btn btn-success" data-bs-toggle="modal" data-title="Validasi Data" data-post-id="" data-action-url="ppi/formValidasi" data-bs-target="#form-modal">
                                Validasi PPI
                            </button>
                            @endif
                        </div>
                        <div class="alert alert-info"> 
                                <strong>Informasi</strong>
                                Tolong memasukkan satuan terkecil pada aplikasi .
                        </div>

                        <div class="row">
                            <form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}">
                                <div class="col-sm-12">
                                    <div class="card">
                                         @csrf
                                        <input type="hidden" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
                                        <div class="row">
                                            <div class="col-sm-6 tindakan">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Cari Tindakan</label>
                                                    <select name="tindakan_id" id="tindakan_id" class="form-select ">
                                                    </select>
                                                    <input type="text" name="nama" id="nama" value="{{ isset($data['nama']) ? $data['nama'] : '' }}">
                                                </div>
                                            </div>

                                            <div class="col-sm-6 tindakan" style="display: none;">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Jenis</label>
                                                    <select name="jenis_id" id="jenis_id" class="form-select ">
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-sm-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Unit<small>(wajib)</small></label>
                                                    @if (Auth::user()->unit == 1)
                                                        <select class="form-control" name="unit_id" id="unit_id">
                                                            <option value="">-- Pilih Unit --</option>
                                                            @foreach($unit as $val)
                                                                <option id="option-{{ $val->id }}" value="{{ $val->id }}" {{ isset($data['unit_id']) && $data['unit_id'] == $val->id ? 'selected' : '' }}>{{ $val->nama }}</option>
                                                            @endforeach
                                                        </select>
                                                    @else
                                                        <input type="text" class="form-control" name="unit_id" id="unit_id" value="{{ Auth::user()->unit_name }}" readonly required />
                                                    @endif
                                                </div>

                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Tanggal </label>
                                                    <input type="text" class="form-control calendar" name="tgl" id="tgl" value="{{ date('d-m-Y') }}" required />
                                                </div> 
                                            </div>     
                                            <div class="col-sm-6">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Waktu</label> 
                                                    <input type="time" class="form-control time" name="waktu" id="waktu"  required />
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Petugas</label>
                                                    <select name="petugas" id="petugas" name="petugas" class="form-select "></select>
                                                </div>
                                            </div>  
                                            <div class="col-sm-6">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Dokter/Parmed</label>
                                                    <input  class="form-control" type="text" name="jabatan" id="jabatan" value="{{ isset($data['jabatan']) ? $data['jabatan'] : '' }}" readonly>
                                                    <input  class="form-control" type="text" name="jabatan_id" id="jabatan_id" value="{{ isset($data['jabatan_id']) ? $data['jabatan_id'] : '' }}" readonly>
                                                </div>
                                            </div>    
                                            <div class="col-sm-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Keterangan</label>
                                                    <textarea rows="3" class="form-control" name="keterangan" id="keterangan">{{ isset($data['keterangan']) ? $data['keterangan'] : '' }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="card">
                                        <div class="table-responsive">
                                            <div id="tindakan_sub_table" class="mt-3">
                                                <table class="table">
                                                        <thead>
                                                            <tr>
                                                                <th>Id</th>
                                                                <th>Id Sub</th>
                                                                <th>Kepatuhan</th>
                                                                <th>keterangan</th>
                                                                <th>Nilai</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="tindakan_sub_table_body">
                                                        </tbody>
                                                    </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group right">
                                        <button type="submit" class="btn btn-primary btn-sm btn-submit-input-linen">
                                            Simpan
                                        </button>
                                        <a href="{{url('ppi')}}" class="btn btn-light btn-sm">
                                            Reset
                                        </a>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                <div style="height: 350px">
                                    
                                    <div id="bar-penilaian-unit" class="apex-charts"></div>
                                    </div>
                                </div>
                                
                            </form>

                            


                        </div> 
                    </div>
                <div class="tab-pane fade" id="pills-iconprofile" role="tabpanel" aria-labelledby="pills-iconprofile-tab">

                    <div class="ml-1 mb-4">
                            <button class="btn btn-light btn-refresh-bahan">Refresh</button>
                            <button class="btn btn-warning" data-bs-toggle="modal" data-title="List Stok Bahan" data-post-id="" data-action-url="ppi/listLinenStokBahan" data-bs-target="#form-modal">
                                List Stock Bahan
                            </button>
                            @if($validasi == 1)
                            <button class="btn btn-success" data-bs-toggle="modal" data-title="Validasi Data" data-post-id="" data-action-url="ppi/formValidasiBahan" data-bs-target="#form-modal">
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
                <div class="tab-pane fade" id="pills-ido" role="tabpanel" aria-labelledby="pills-ido-tab">

                    <div class="ml-1 mb-4">
                            <button class="btn btn-light btn-refresh-bahan">Refresh</button>
                            <button class="btn btn-warning" data-bs-toggle="modal" data-title="List Stok Bahan" data-post-id="" data-action-url="ppi/listLinenStokBahan" data-bs-target="#form-modal">
                                List Stock Bahan
                            </button>
                            @if($validasi == 1)
                            <button class="btn btn-success" data-bs-toggle="modal" data-title="Validasi Data" data-post-id="" data-action-url="ppi/formValidasiBahan" data-bs-target="#form-modal">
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
    function updateTime() {
        var now = new Date();
        var hours = now.getHours();
        var minutes = now.getMinutes();
        var seconds = now.getSeconds();

        // Pad single digit minutes and seconds with leading zero
        minutes = minutes < 10 ? '0' + minutes : minutes;
        seconds = seconds < 10 ? '0' + seconds : seconds;

        // Set the value of the input field with the current time
        document.getElementById('waktu').value = hours + ':' + minutes ;
    }

    // Update the time every second
    setInterval(updateTime, 1000);

    // Initial call to update the time when the page loads
    updateTime();

    var tindakan_id = "{{ isset($data['tindakan_id']) ? $data['tindakan_id'] : '' }}";
    var jenis_id = "{{ isset($data['jenis_id']) ? $data['jenis_id'] : '' }}";
</script>

<script src="{{  asset('/js/apexcharts.min.js')}}"></script>
<script src="{{ asset('/theme/cuba/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{  asset('/js/ppi.js?v='.rand(1,9)) }}"></script>
@endpush