@extends('layouts.main')

@push('style-default')
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="alert alert-info">
                    <strong>Informasi</strong>
                    Jika logistik tidak ada di barang , klik pada tombol logistik baru .
                </div>
                <form name="form_permintaan" id="form_permintaan" autocomplete="off" method="POST" action="{{$url}}">
                    @csrf
                    <input type="hidden" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Cari Logistik</label>
                                <select name="logistik_id" id="logistik_id" class="form-select ">
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group mb-3">
                                <label class="form-label">Jumlah</label>
                                <input type="text"  class="form-control" name="jumlah" id="jumlah" required />
                                </select>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group mb-3">
                                <label class="form-label">Harga</label>
                                <input type="text" readonly class="form-control" name="harga" id="harga" />
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group mb-3">
                                <label class="form-label">Spesifikasi</label>
                                <textarea rows="3" name="spesifikasi" id="spesifikasi" class="form-control "></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="form-group right">
                        <button type="submit" class="btn btn-primary btn-sm btn-submit-registrasi">
                            Simpan
                        </button>
                        <a href="{{url('registrasi')}}" class="btn btn-light btn-sm">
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
                                <th style="width: 90px;">No.permintaan</th>
                                <th style="width: 90px;">PIC</th>
                                <th>Nama Barang</th>
                                <th>jumlah</th>
                                <th>Spesifikasi</th>
                                <th style="width: 120px;text-align: center;">Status</th>
                                <th style="width: 120px;text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Tanggal</th>
                                <th>No. permintaan</th>
                                <th>PIC</th>
                                <th>Nama Barang</th>
                                <th>jumlah</th>
                                <th>Spesifikasi</th>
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
<script src="{{  asset('/js/permintaanlogistik.js') }}"></script>
@endpush