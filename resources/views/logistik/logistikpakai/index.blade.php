@extends('layouts.main')

@push('style-default')
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
@endpush

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <!-- <div class="alert alert-info">
                    <strong>Informasi</strong>
                    Jika barang baru mohon klik tambah 
                </div> -->
                <form name="form_logistik" id="form_logistik" autocomplete="off" method="POST" action="{{$url2}}">
                    @csrf
                    <input type="hidden" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group mb-3">
                                <label class="form-label">Cari Logistik</label>
                                <select name="logistik_id" id="logistik_id" class="form-select ">
                                </select>
                                <input type="hidden"  class="form-control" name="qty" id="qty"  />
                                <input type="hidden"  class="form-control" name="brgKode" id="brgKode"  /> 
                                <input type="hidden"  class="form-control" name="nmBarang" id="nmBarang"  /> 
                                <input type="hidden"  class="form-control" name="unit_id" id="unit_id"  />
                        
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                                <label class="form-label">Qty</label> 
                                <input type="text" class="form-control" name="qtyHabis" id="qtyHabis" value="0" required  />
                            </div>
                        </div>
                        <div class="col-sm-3">
                             <div class="form-group mb-3">
                                <label class="form-label">Tanggal</label>
                                <input type="text" class="form-control calendar" name="tanggal" id="tanggal" value="{{ isset($data['tanggal']) ? $data['tanggal'] : '' }}" required />
                             </div>
                        </div>                        
                        <div class="col-sm-3">
                             <div class="form-group mb-3">
                                <label class="form-label">Kondisi</label>
                                    <select name="kondisi" id="kondisi" class="form-select " required>
                                        <option value="Habis">Habis Pemakaian</option>
                                        <option value="Hilang">Hilang</option>
                                        <option value="Rusak">Rusak</option>                                   
                                    </select>
                             </div>
                        </div> 
                        <div class="col-sm-3" id="tanggalKejadianDiv" style="display: none;">
                            <div class="form-group mb-3">
                                <label class="form-label">Tanggal Kejadian</label>
                                <input type="text" class="form-control calendar" name="tanggalKejadian" id="tanggalKejadian" value="{{ isset($data['tanggal']) ? $data['tanggal'] : '' }}" />
                            </div>
                        </div> 
                        <div class="col-sm-12" id="kejadianDiv" style="display: none;">
                            <div class="form-group mb-3">
                                <label class="form-label">Kejadian</label>
                                <textarea name="kejadian" cols="40" rows="4" placeholder="Tulis kejadian" id="kejadian" class="form-control" autofocus=""></textarea>
                            </div>
                        </div> 

                    </div>

                    <div class="form-group right">
                        <button type="submit" class="btn btn-primary btn-sm btn-submit">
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
                                <th>ID</th>
                                <th>Unit</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th style="width: 100px;text-align: center;">Tanggal</th>
                                <th style="width: 100px;text-align: center;">Pemakaian</th>
                                <th style="width: 100px;text-align: center;">Qty</th>
                                <th style="width: 100px;text-align: center;">Penanggung Jawab</th>
                                <th >Status</th>
                                <th style="width: 150px;text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>ID</th>
                                <th>Unit</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Tanggal</th>
                                <th>Pemakaian</th>
                                <th>Qty</th>
                                <th>Penanggung Jawab</th>
                                <th>Aksi</th>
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
<script src="{{  asset('/js/logistikpakai.js?v='.rand(1,9)) }}"></script>
@endpush

