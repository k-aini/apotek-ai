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
                    <button class="btn btn-pill btn-outline-primary-2x" data-bs-toggle="modal" data-title="Proses Data DICOM" data-post-id="" data-action-url="dicomreader/formProses" data-bs-target="#form-modal">
                        Ambil Data Billing
                    </button>
                    <button class="btn btn-pill btn-outline-light txt-dark btn-refresh">Refresh</button>
                </div>
                <div class="table-responsive">
                    <table id="tableMain" class="display">
                        <thead>
                            <tr>
                                <th>No Transaksi</th>
                                <th>No RM</th>
                                <th>Nama Pasien</th>
                                <th>Tanggal Masuk</th>
                                <th style="width: 150px;text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>No Transaksi</th>
                                <th>No RM</th>
                                <th>Nama Pasien</th>
                                <th>Tanggal Masuk</th>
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
<script src="{{  asset('/js/dicomtojpg.js') }}"></script>
@endpush