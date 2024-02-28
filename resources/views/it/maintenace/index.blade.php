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
                    <button class="btn btn-success" data-bs-toggle="modal" data-title="List Data Sudah Maintenance" data-post-id="" data-action-url="maintenace/formList" data-bs-target="#form-modal">
                        Approval Maintenance
                    </button>
                    <button class="btn btn-danger" data-bs-toggle="modal" data-title="List Data Sudah Maintenance" data-post-id="" data-action-url="maintenace/formListMaintenance" data-bs-target="#form-modal">
                        List Sudah Maintenance
                    </button>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-title="List Data Sudah Maintenance" data-post-id="" data-action-url="maintenace/formList" data-bs-target="#form-modal">
                        Clear Maintenance
                    </button>
                    <button class="btn btn-light btn-refresh">Refresh</button>
                </div>
                <div class="table-responsive">
                    <table id="tableMain" class="display">
                        <thead>
                            <tr>
                                <th>kode</th>
                                <th>kode barang</th>
                                <th>Nama</th>
                                <th>Unit</th>
                                <th>Ruangan</th>
                                <th>SN</th>
                                <th style="width: 150px;text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>kode</th>
                                <th>kode barang</th>
                                <th>Nama</th>
                                <th>Unit</th>
                                <th>Ruangan</th>
                                <th>SN</th>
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
<script src="{{  asset('/js/it-maintenance.js') }}"></script>
@endpush