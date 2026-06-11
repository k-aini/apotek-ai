@extends('layouts.main')

@push('style-default')
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
@endpush

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">

                {{-- Filter --}}
                <div class="row mb-3 align-items-end">
                    <div class="col-sm-3">
                        <label class="form-label mb-1">Tanggal Mulai</label>
                        <input type="date"
                            id="filter_tgl_mulai"
                            class="form-control"
                            value="{{ date('Y-m-01') }}" />
                    </div>
                    <div class="col-sm-3">
                        <label class="form-label mb-1">Tanggal Selesai</label>
                        <input type="date"
                            id="filter_tgl_selesai"
                            class="form-control"
                            value="{{ date('Y-m-d') }}" />
                    </div>
                    <div class="col-sm-3">
                        <label class="form-label mb-1">Cari (No. Transaksi / Kode / Nama Pasien)</label>
                        <input type="text"
                            id="filter_search"
                            class="form-control"
                            placeholder="Ketik untuk mencari..." />
                    </div>
                    <div class="col-sm-auto">
                        <button class="btn btn-primary" id="btn_filter">
                            <i class="fa fa-search"></i> Tampilkan
                        </button>
                        <button class="btn btn-light btn-refresh">Refresh</button>
                    </div>
                </div>

                {{-- Table --}}
                <div class="table-responsive">
                    <table id="tableMain" class="display" style="width:100%">
                        <thead>
                            <tr>
                                <th style="text-align:center;">No. Transaksi</th>
                                <th style="text-align:center;">Kode Pasien</th>
                                <th style="text-align:center;">Nama Pasien</th>
                                <th style="text-align:center;">Alamat</th>
                                <th style="text-align:center;">Tgl Transaksi</th>
                                <th style="text-align:center;">Kode Poli</th>
                                <th style="text-align:center;">Customer</th>
                                <th style="text-align:center;">Total</th>
                                <th style="width:140px;text-align:center;">Aksi</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>No. Transaksi</th>
                                <th>Kode Pasien</th>
                                <th>Nama Pasien</th>
                                <th>Alamat</th>
                                <th>Tgl Transaksi</th>
                                <th>Kode Poli</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Aksi</th>
                            </tr>
                        </tfoot>
                        <tbody></tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

@endsection

@push('script-default')
<script src="{{ asset('/theme/cuba/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('/js/billing-ok.js') }}"></script>
@endpush
