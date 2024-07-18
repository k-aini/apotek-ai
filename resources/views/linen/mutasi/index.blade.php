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
                    <button class="btn btn-light btn-refresh">Refresh</button>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-title="Pengiriman Loundry" data-post-id="" data-action-url="linen-mutasi/formMutasi" data-bs-target="#form-modal">
                        Pengiriman Loudry
                    </button>
                    <button class="btn btn-info" data-bs-toggle="modal" data-title="List Barang Per Unit" data-action-url="linen-mutasi/formListBarang" data-bs-target="#form-modal">
                        List Linen
                    </button>
                    @if($mutasiawal == 1)
                    <button class="btn btn-success" data-bs-toggle="modal" data-title="Mutasi Data" data-post-id="" data-action-url="linen-mutasi/formbarangLinen" data-bs-target="#form-modal">
                        Jumlah Barang Linen
                    </button>
                    @endif
                </div>
                <div class="table-responsive">
                    <table id="tableMain" class="display">
                        <thead>
                            <tr>
                                <th style="width: 150px;text-align: center;">Nomor Mutasi</th>
                                <th style="width: 150px;text-align: center;">Status Cucian</th>
                                <th style="width: 150px;text-align: center;">Nama Barang</th>
                                <th style="width: 150px;text-align: center;">Ukuran</th>
                                <th style="width: 150px;text-align: center;">Qty</th>
                                <th style="width: 100px;text-align: center;">Tanggal Mutasi</th>
                                <th style="width: 50px;text-align: center;">Asal Unit</th>
                                <th style="width: 50px;text-align: center;">Unit Tujuan</th>
                                <th style="width: 150px;text-align: center;">Status</th>
                                <th>Ket</th>
                                <th>Seng ngeterno</th>
                                <th style="width: 150px;text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Nomor Mutasi</th>
                                <th>Status Cucian</th>
                                <th>Nama Barang</th>
                                <th>Ukuran</th>
                                <th>Qty</th>
                                <th>Tanggal Mutasi</th>
                                <th>Asal Unit</th>
                                <th>Tujuan Unit</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                                <th>PJ</th>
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
<script src="{{  asset('/js/linen-mutasi.js') }}"></script>
@endpush