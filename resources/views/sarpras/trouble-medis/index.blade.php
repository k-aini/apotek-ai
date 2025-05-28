@extends('layouts.main')

@push('style-default')
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                @if($validasi == 1)
                <div class="alert alert-info"> 
                    <strong>Informasi</strong>
                    Jika trouble bukan Perangkat , klik pada tombol trouble lain . 
                </div>
                @endif
                <form name="form_trouble" id="form_trouble" autocomplete="off" method="POST" action="{{$url}}">
                    @csrf
                    <input type="hidden" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
                    <input type="hidden" name="nm_unit" id="nm_unit" value="{{ $unitname }}">
                    <input type="hidden" name="unit" id="unit" value="{{ $unit }}">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Cari Perangkat Medis
                                    @if($validasi == 1)    
                                        <button type="button" class="btn btn-xs btn-primary" data-bs-toggle="modal" data-title="Tambah Data" data-post-id="" data-action-url="sarpras-trouble-medis/formTrouble" data-bs-target="#form-modal">Trouble Lain</button>
                                    @endif
                                </label>
                                <select name="aset_id" id="aset_id" class="form-select ">
                                </select>
                                <input type="hidden"  class="form-control" name="unit_id" id="unit_id"  />
                                <input type="hidden"  class="form-control" name="ruangan_id" id="ruangan_id"  />
                                <input type="hidden"  class="form-control" name="barang_id" id="barang_id"  />
                                <input type="hidden"  class="form-control" name="barang_nama" id="barang_nama"  /> 
                            </div>
                        </div>
                       
                        <div class="col-sm-6"> 
                            <div class="form-group mb-3">
                                <label class="form-label">SN</label>
                                <input type="text"  class="form-control" name="barang_sn" id="barang_sn" required readonly/>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group mb-3"> 
                                <label class="form-label">Tanggal Trouble</label>
                                <input type="text" class="form-control calendar" name="tgl" id="tgl" value="{{ isset($data['tanggal']) ? $data['tanggal'] : date('d-m-Y') }}" required />    
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-3">
                                <label for="image" class="form-label">Gambar Trouble <small>*optional</small></label>
                                <input class="form-control @error('image') is-invalid @enderror" type="file" id="image" name="image"value="{{ isset($data['image']) ? $data['image'] : '' }}" onchange="previewImage(this)"  >
                                @error('image')
                                <div class="invalid-feedback">
                                    {{$masage}}
                                    <div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <img id="image-preview1" src="" alt="Preview Image" style="height: 5cm; width: 5cm; display: none;">
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-3">
                                <label class="form-label">Faktor <small>(wajib)</small></label>
                                <select class="form-control" name="faktor_id" id="faktor_id" onchange="updateFaktorNama()">
                                    <option value="">-- Pilih Jenis Faktor --</option>
                                    @foreach($ItTroubleFaktor as $val)
                                        <option id="option-{{$val->id}}" value="{{$val->id}}" {{ isset($data['faktor_id']) && $data['faktor_id']==$val->id ? 'selected' : '' }}>{{$val->nama}}</option>
                                    @endforeach
                                </select> 
                                <input type="hidden"  class="form-control" name="faktor_nama" id="faktor_nama" required />
                            </div>
                        </div>

                        @if($validasi == 1)  
                        <div class="col-sm-6">  
                            <div class="form-group mb-3">
                                <label class="form-label">Estimasi Pengerjaan</label>
                                <input type="text"  class="form-control" name="estimasi" id="estimasi" required />
                            </div>
                        </div>
                        @endif

                        <div class="col-sm-12">
                            <div class="form-group mb-3">
                                <label class="form-label">Ket Trouble</label>
                                <textarea rows="3" name="ket_trouble" id="ket_trouble" class="form-control "></textarea>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group mb-3">
                                @if($validasi == 1)
                                <label class="form-label">Tindakan</label>
                                    <textarea rows="3" name="tindakan" id="tindakan" class="form-control"></textarea>
                                @endif
                            </div>
                        </div>
                        <!-- <div class="col-sm-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Tindakan</label>
                                <textarea rows="3" name="tindakan" id="tindakan" class="form-control "></textarea>
                            </div>
                        </div> -->
                        

                    </div>

                    <div class="form-group right">
                        <button type="submit" class="btn btn-primary btn-sm btn-submit-trouble">
                            Simpan
                        </button>
                        <a href="{{url('trouble')}}" class="btn btn-light btn-sm">
                            Reset
                        </a>
                    </div>
                </form>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <button class="btn btn-light btn-refresh">Refresh</button>
                    <div class="table-responsive">
                        <table id="tableMain" class="display">
                            <thead>
                                <tr>   
                                    <th style="width: 90px;">Tanggal</th>
                                    <th style="width: 90px;">id</th>
                                    <th style="width: 90px;">Nama Barang</th>
                                    <th>Unit</th>
                                    <th>Trouble</th>
                                    <th>Penyelesaian</th>
                                    <th>Estimasi</th>
                                    <th>PIC</th>
                                    <th>Status</th> 
                                    <th style="width: 120px;text-align: center;">Aksi</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>id</th>
                                    <th>Nama Barang</th>
                                    <th>Unit</th>
                                    <th>Trouble</th>
                                    <th>Penyelesaian</th>
                                    <th>Estimasi</th>
                                    <th>PIC</th>
                                    <th>Status </th>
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
<script src="{{  asset('/js/sarpras-medis-trouble.js') }}"></script> 

@endpush