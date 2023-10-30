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
                    <button class="btn btn-primary" data-bs-toggle="modal" data-title="Mutasi Barang" data-post-id="" data-action-url="mutasiout/formMutasiOut" data-bs-target="#form-modal">
                        Mutasi Barang
                    </button>
                    <button class="btn btn-light btn-refresh">Refresh</button>
                    <button class="btn btn-info" data-bs-toggle="modal" data-title="List Barang Per Unit" data-action-url="mutasiout/formListBarang" data-bs-target="#form-modal">
                        List Barang
                    </button>
                    @if($mutasiawal == 1)
                    <button class="btn btn-success" data-bs-toggle="modal" data-title="Mutasi Data" data-post-id="" data-action-url="mutasiout/formMutasiAwal" data-bs-target="#form-modal">
                        Mutasi Awal
                    </button>
                    <button class="btn btn-warning" data-bs-toggle="modal" data-title="Pembatalan Mutasi" data-post-id="" data-action-url="mutasiout/formPembatalan" data-bs-target="#form-modal">
                        Pembatalan Mutasi Awal
                    </button>
                    @endif
                </div>
                <div class="table-responsive">
                    <table id="tableMain" class="display">
                        <thead>
                            <tr>
                                <th style="width: 150px;text-align: center;">Nomor Mutasi</th>
                                <th style="width: 150px;text-align: center;">Kode Barang</th>
                                <th style="width: 150px;text-align: center;">Nama Barang</th>
                                <th>Tipe</th>
                                <th>Merk</th>
                                <th>SN</th>
                                <th>Harga</th>
                                <th style="width: 100px;text-align: center;">Tanggal Mutasi</th>
                                <th style="width: 50px;text-align: center;">Asal Unit</th>
                                <th style="width: 50px;text-align: center;">Unit Tujuan</th>
                                <th style="width: 150px;text-align: center;">Status</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Nomor Mutasi</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Tipe</th>
                                <th>Merk</th>
                                <th>SN</th>
                                <th>Harga</th>
                                <th>Tanggal Mutasi</th>
                                <th>Asal Unit</th>
                                <th>Unit Tujuan</th>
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
<script src="{{  asset('/js/mutasiout.js?v='.rand(1,9)) }}"></script>
@endpush