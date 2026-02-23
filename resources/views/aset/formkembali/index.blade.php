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
                    <!-- <button class="btn btn-primary" data-bs-toggle="modal" data-title="Tambah Data" data-post-id="" data-action-url="formkembali/formAdd" data-bs-target="#form-modal">
                        Tambah
                    </button> -->
                    @if($validasi == 1)
                    <button class="btn btn-success" data-bs-toggle="modal" data-title="Approval Data" data-post-id="" data-action-url="formkembali/formValidasi" data-bs-target="#form-modal">
                        Approval Kembali
                    </button>
                    @endif
                    <button class="btn btn-light btn-refresh">Refresh</button>
                </div>
                <div class="table-responsive">
                    <table id="tableMain" class="display">
                        <thead>
                            <tr>
                                <th>Kode Pinjam</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th style="width: 100px;text-align: center;">Unit Asal</th>
                                <th style="width: 100px;text-align: center;">Unit Tujuan</th>
                                <th style="width: 100px;text-align: center;">Tanggal Pinjam</th>
                                <th style="width: 150px;text-align: center;">Status</th>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Kode Pinjam</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Unit Asal</th>
                                <th>Unit Tujuan</th>
                                <th>Tanggal Pinjam</th>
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
<!-- <script src="{{  asset('/js/formpinjam.js') }}"></script> -->
<script src="{{  asset('/js/formkembali.js?v=') . rand(1,9) }}"></script>
@endpush