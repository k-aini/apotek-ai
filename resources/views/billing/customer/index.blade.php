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
                    <button class="btn btn-primary"
                        data-bs-toggle="modal"
                        data-title="Tambah Customer"
                        data-post-id=""
                        data-action-url="billing-customer/formAdd"
                        data-bs-target="#form-modal">
                        Tambah
                    </button>
                    <button class="btn btn-light btn-refresh">Refresh</button>
                </div>

                <div class="table-responsive">
                    <table id="tableMain" class="display">
                        <thead>
                            <tr>
                                <th style="width:120px;text-align:center;">ID Customer</th>
                                <th style="text-align:center;">Nama</th>
                                <th style="text-align:center;">Alamat</th>
                                <th style="text-align:center;">Telepon</th>
                                <th style="text-align:center;">Contact Person</th>
                                <th style="text-align:center;">Kelompok</th>
                                <th style="width:120px;text-align:center;">Limit</th>
                                <th style="width:100px;text-align:center;">Status</th>
                                <th style="width:180px;text-align:center;">Aksi</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>ID Customer</th>
                                <th>Nama</th>
                                <th>Alamat</th>
                                <th>Telepon</th>
                                <th>Contact Person</th>
                                <th>Kelompok</th>
                                <th>Limit</th>
                                <th>Status</th>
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
<script src="{{ asset('/js/billing-customer.js') }}"></script>
@endpush