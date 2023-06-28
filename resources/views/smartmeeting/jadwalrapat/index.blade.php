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
                    <button class="btn btn-primary" data-bs-toggle="modal" data-title="Tambah Data" data-post-id="" data-action-url="jadwalrapat/formAdd" data-bs-target="#form-modal">
                        Tambah
                    </button>
                    <button class="btn btn-light btn-refresh">Refresh</button>
                </div>
                <div class="table-responsive">
                    <table id="tableMain" class="display">
                        <thead>
                            <tr>
                                <th>Jenis Rapat</th>
                                <th>Nama Pimpinan Rapat</th>
                                <th>Tema Rapat</th>
                                <th style="width: 100px;text-align: center;">Tanggal Rapat</th>
                                <th style="width: 100px;text-align: center;">Jam Awal</th>
                                <th style="width: 100px;text-align: center;">Jam Akhir</th>
                                <th style="width: 100px;text-align: center;">Kode Booking</th>
                                <th style="width: 150px;text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Jenis Rapat</th>
                                <th>Nama Pimpinan Rapat</th>
                                <th>Tema Rapat</th>
                                <th>Tanggal</th>
                                <th>Jam Awal</th>
                                <th>Jam Akhir</th>
                                <th>Kode Booking</th>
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
<script src="{{ asset('/js/jadwalrapat.js?v='.rand(1,9)) }}"></script>
@endpush