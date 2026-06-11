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
                        <label class="form-label mb-1">Tanggal</label>
                        <input type="date"
                            id="filter_tanggal"
                            class="form-control"
                            value="{{ date('Y-m-d') }}" />
                    </div>
                    <div class="col-sm-5">
                        <label class="form-label mb-1">Cari (No. Bukti / No. Transaksi / Jenis Customer)</label>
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
                                <th style="text-align:center;">No. Bukti</th>
                                <th style="text-align:center;">No. Transaksi</th>
                                <th style="text-align:center;">Tanggal</th>
                                <th style="text-align:center;">Kelompok Pasien</th>
                                <th style="text-align:center;">Poliklinik</th>
                                <th style="text-align:center;">Dokter</th>
                                <th style="text-align:center;">Customer</th>
                                <th style="text-align:center;">Alamat</th>
                                <th style="width:130px;text-align:center;">Aksi</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>No. Bukti</th>
                                <th>No. Transaksi</th>
                                <th>Tanggal</th>
                                <th>Kelompok Pasien</th>
                                <th>Poliklinik</th>
                                <th>Dokter</th>
                                <th>Customer</th>
                                <th>Alamat</th>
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

{{-- Modal Form --}}
<div class="modal fade" id="form-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="form-modal-title">Form</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="form-modal-body">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status"></div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('script-default')
<script src="{{ asset('/theme/cuba/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('/js/billingfarmasi.js') }}"></script>
@endpush