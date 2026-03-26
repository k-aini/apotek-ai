@extends('layouts.main')

@push('style-default')
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
@endpush

@section('content')

<div class="row">
    <div class="col-lg-8 offset-lg-2 text-center absen-container">
        <h1>SCAN HERE!</h1>
        <div class="mt-2">
            {{ $qr }}
        </div>
        <input type="hidden" class="form-control" name="id_booking" id="id_booking" value="{{ isset($id_booking) ? $id_booking: '' }}" required />
        <a href="{{ url('/bookingrapat/cetakqr/' . $absensi->id_booking) }}" target="_blank" class="btn btn-primary mt-2 ml-auto">Export QR</a>
    </div>
</div>
<div class="row mt-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="tableAbsen" class="display">
                        <thead>
                            <tr>
                                <th>Nama </th>
                                <th>Jabatan </th>
                                <th>Jam Masuk </th>
                                <th>Jam Keluar</th>
                                <th>Tanda Tangan</th>
                                <th style="width: 150px;text-align: center;">Status</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Nama</th>
                                <th>Jabatan </th>
                                <th>Jam Masuk </th>
                                <th>Jam Keluar</th>
                                <th>Tanda Tangan</th>
                                <th>Status</th>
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
<script src="{{  asset('/js/absen-masuk.js?v=' . time()) }}"></script>
@endpush