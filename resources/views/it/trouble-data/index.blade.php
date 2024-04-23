@extends('layouts.main')

@push('style-default')
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body"> 
                
                <form name="form_trouble" id="form_trouble" autocomplete="off" method="POST" action="{{$url}}">
                    @csrf
                    <input type="hidden" name="id" id="id" value="{{ isset($data['kd_trans']) ? $data['kd_trans'] : '' }}">
                    <input type="hidden" name="nm_unit" id="nm_unit" value="{{ $unitname }}">
                    <input type="hidden" name="unit" id="unit" value="{{ $unit }}">
                    <div class="row">
                        <div class="col-sm-4">
                            <div class="mb-3">
                                <label class="form-label">Aplikasi<small>(wajib)</small></label>
                                <select class="form-control" name="aplikasi_id" id="aplikasi_id" onchange="updateAplikasi()" >
                                    <option value="">-- Pilih Jenis Aplikasi --</option>
                                    @foreach($ItTroubleJenisAplikasi as $val)
                                        <option id="option-{{$val->id}}" value="{{$val->id}}" {{ isset($data['aplikasi_id']) && $data['aplikasi_id']==$val->id ? 'selected' : '' }}>{{$val->nama}}</option>
                                    @endforeach
                                </select> 
                                <input type="hidden"  class="form-control" name="aplikasi_nama" id="aplikasi_nama" required />
                            </div>
                        </div>
                       
                        <div class="col-sm-4">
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

                        <div class="col-sm-4">
                            <div class="mb-3">
                                <label class="form-label">Faktor <small>(wajib)</small></label>
                                <select class="form-control" name="faktor_id" id="faktor_id" >
                                    <option value="">-- Pilih Jenis Faktor --</option>
                                    @foreach($ItTroubleFaktor as $val)
                                        <option id="option-{{$val->id}}" value="{{$val->id}}" {{ isset($data['faktor_id']) && $data['faktor_id']==$val->id ? 'selected' : '' }}>{{$val->nama}}</option>
                                    @endforeach
                                </select> 
                                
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
                                <label for="image" class="form-label">Gambar Permintaan <small>*optional</small></label>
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
                            <div class="form-group mb-3">
                                <label class="form-label">Ket Trouble</label>
                                <textarea rows="3" name="ket_trouble" id="ket_trouble" class="form-control "></textarea>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Tindakan</label>
                                <textarea rows="3" name="tindakan" id="tindakan" class="form-control "></textarea>
                            </div>
                        </div>
                        <div class="col-sm-12"> 
                            <div class="form-group mb-3">
                                <label class="form-label">Estimasi Pengerjaan</label>
                                <input type="text"  class="form-control" name="estimasi" id="estimasi" required />
                            </div>
                        </div>

                    </div>

                    <div class="form-group right">
                        <button type="submit" class="btn btn-primary btn-sm btn-submit-trouble">
                            Simpan
                        </button>
                        <a href="{{url('troubleData')}}" class="btn btn-light btn-sm">
                            Reset
                        </a>
                    </div>
                </form>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="tableMain" class="display">
                        <thead>
                            <tr>
                                
                                <th style="width: 90px;">Tanggal</th>
                                <th>Aplikasi</th>
                                <th style="width: 90px;">Unit</th>
                                <th style="width: 90px;">Faktor</th>
                                <th>Trouble</th>
                                <th>Penyelesaian</th>
                                <th>Estimasi</th>
                                <th>Gambar</th>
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
                                <th>Gambar</th>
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
<script src="{{  asset('/js/it-trouble-data.js') }}"></script> 

@endpush