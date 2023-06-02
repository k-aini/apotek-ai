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
                    <button class="btn btn-primary" data-bs-toggle="modal" data-title="Tambah Data" data-post-id="" data-action-url="inputlogistik/formAdd" data-bs-target="#form-modal">
                        Tambah
                    </button>
                    <button class="btn btn-light btn-refresh">Refresh</button>
                    @if($validasi == 1)
                    <button class="btn btn-success" data-bs-toggle="modal" data-title="Validasi Data" data-post-id="" data-action-url="inputlogistik/formValidasi" data-bs-target="#form-modal">
                        Validasi Barang
                    </button>
                    @endif
                </div>
                <div class="table-responsive">
                    <table id="tableMain" class="display">
                        <thead>
                            <tr>
                                <th>Jenis</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th style="width: 100px;text-align: center;">Merk</th>
                                <th style="width: 100px;text-align: center;">Tipe</th>
                                <th style="width: 100px;text-align: center;">Qty</th>
                                <th style="width: 100px;text-align: center;">Harga</th>
                                <th style="width: 100px;text-align: center;">Garansi (Tahun)</th>
                                <th style="width: 150px;text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Jenis</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Merk</th>
                                <th>Tipe</th>
                                <th>Qty</th>
                                <th>Harga</th>
                                <th>garansi</th>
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
<script src="{{ asset('/js/inputlogistik.js') }}"></script>
@endpush