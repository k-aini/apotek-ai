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
                    <button class="btn btn-primary" data-bs-toggle="modal" data-title="Tambah Data" data-post-id="" data-action-url="gizi-out/formAdd" data-bs-target="#form-modal">
                        Tambah
                    </button>
                    <button class="btn btn-warning" data-bs-toggle="modal" data-title="List Stok Keluar" data-post-id="" data-action-url="gizi-out/listGiziStok" data-bs-target="#form-modal">
                        List Bahan Keluar Bulan ini
                    </button>
                    <button class="btn btn-light btn-refresh">Refresh</button>
                    @if($validasi == 1)
                    <button class="btn btn-success" data-bs-toggle="modal" data-title="Validasi Data" data-post-id="" data-action-url="gizi-out/formValidasi" data-bs-target="#form-modal">
                        Validasi Barang
                    </button>
                    @endif
                </div>
                <div class="table-responsive">
                    <table id="tableMain" class="display">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Jenis</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Jumlah Keluar</th>
                                <th>Satuan</th>
                                <th>Harga</th>
                                <th>Tujuan</th>
                                <th>Ket</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Tanggal</th>
                                <th>Jenis</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Jumlah Keluar</th>
                                <th>Satuan</th>
                                <th>Harga</th>
                                <th>Tujuan</th>
                                <th>Ket</th>
                                <th>Status</th>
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
<script src="{{  asset('/js/gizi-out.js') }}"></script>
@endpush