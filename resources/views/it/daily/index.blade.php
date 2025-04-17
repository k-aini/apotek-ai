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
                    <button class="btn btn-pill btn-outline-info" data-bs-toggle="modal" data-title="Generate QR TTD Laborat" data-post-id="" data-action-url="itdaily/formGenerateQR" data-bs-target="#form-modal">
                        Generate QR TTD Laborat
                    </button>
                </div>
                <form name="form_daily" id="form_daily" autocomplete="off" method="POST" action="{{$url}}">
                    @csrf
                    <input type="hidden" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
                    <input type="hidden" name="nm_unit" id="nm_unit" value="{{ $unitname }}">
                    <input type="hidden" name="unit" id="unit" value="{{ $unit }}">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Pilih jenis</label>
                                <select name="jenis" id="jenis" class="form-select" required onchange="toggleFields()">
                                    <option>Pilh jenis</option>    
                                    <option value="1">Aset</option>
                                    <option value="2">Non Aset</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-6">  
                            <div class="form-group mb-3">
                                <label class="form-label">Nama Activity</label>
                                <textarea rows="2" name="nama" id="nama" class="form-control"></textarea>
                            </div>
                        </div>
                        <div class="col-sm-6" id="unit-fields">
                            <div class="mb-3">
                                <label class="form-label">Unit<small>(wajib)</small></label>
                                    <select class="form-control" name="unit_id2" id="unit_id2">
                                        <option value="">-- Pilih Unit --</option>
                                        @foreach($unitPilih as $val)
                                            <option id="option-{{ $val->id }}" value="{{ $val->id }}" {{ isset($data['unit_id']) && $data['unit_id'] == $val->id ? 'selected' : '' }}>{{ $val->nama }}</option>
                                        @endforeach
                                    </select>
                            </div>
                        </div>
                        <div class="col-sm-6" id="aset-fields">
                            <div class="form-group mb-3">
                                <label class="form-label">Cari Perangkat</label>
                                <select name="aset_id" id="aset_id" class="form-select">
                                </select>
                                <input type="hidden" class="form-control" name="unit_id" id="unit_id" />
                                <input type="hidden" class="form-control" name="ruangan_id" id="ruangan_id" />
                                <input type="hidden" class="form-control" name="barang_id" id="barang_id" />
                                <input type="hidden" class="form-control" name="barang_nama" id="barang_nama" />
                            </div>
                        </div>
                       
                        <div class="col-sm-6" id="sn-field"> 
                            <div class="form-group mb-3">
                                <label class="form-label">SN</label>
                                <input type="text" class="form-control" name="barang_sn" id="barang_sn" required readonly />
                            </div>
                        </div>
                        
                        <div class="col-sm-6">
                            <div class="form-group mb-3"> 
                                <label class="form-label">Tanggal </label>
                                <input type="text" class="form-control calendar" name="tgl" id="tgl" value="{{ isset($data['tanggal']) ? $data['tanggal'] : date('d-m-Y') }}" required />    
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-3">
                                <label for="image" class="form-label">Gambar  <small>*optional</small></label>
                                <input class="form-control @error('image') is-invalid @enderror" type="file" id="image" name="image" value="{{ isset($data['image']) ? $data['image'] : '' }}" onchange="previewImage(this)">
                                @error('image')
                                <div class="invalid-feedback">
                                    {{$message}}
                                </div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <img id="image-preview1" src="" alt="Preview Image" style="height: 5cm; width: 5cm; display: none;">
                        </div>
                        <div class="col-sm-6">  
                            <div class="form-group mb-3">
                                <label class="form-label">Estimasi Pengerjaan</label>
                                <input type="text" class="form-control" name="estimasi" id="estimasi" required />
                            </div>
                        </div>
                    </div>
                    <div class="form-group right">
                        <button type="submit" class="btn btn-primary btn-sm btn-submit-daily">
                            Simpan
                        </button>
                        <a href="{{url('itdaily')}}" class="btn btn-light btn-sm">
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
                                <th style="width: 90px;">Jenis</th>
                                <th>Unit</th>
                                <th>Keterangan</th>
                                <th>Estimasi</th>
                                <th>PIC</th>
                                <th>Image</th>
                                <th>Status</th> 
                                <th style="width: 120px;text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Tanggal</th>
                                <th>Nama</th>
                                <th>Unit</th>
                                <th>Aset</th>
                                <th>Estimasi</th>
                                <th>PIC</th>
                                <th>Image</th>
                                <th>Status</th>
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

<script src="{{  asset('/js/it-daily.js') }}"></script><script>
    function toggleFields() {
        var jenis = document.getElementById('jenis').value;
        var asetFields = document.getElementById('aset-fields');
        var snField = document.getElementById('sn-field');
        var unitFields= document.getElementById('unit-fields');

        if (jenis == "1") {
            asetFields.style.display = 'block';
            snField.style.display = 'block';
            unitFields.style.display = 'none';
        } else if (jenis == "2") {
            asetFields.style.display = 'none';
            snField.style.display = 'none';
            unitFields.style.display = 'block';
        } else {
            asetFields.style.display = 'none';
            snField.style.display = 'none';
            unitFields.style.display = 'none';
        }
    }
    document.addEventListener('DOMContentLoaded', function() {
        toggleFields();
    });
</script> 
@endpush


