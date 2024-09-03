@extends('layouts.main')

@push('style-default')
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
@endpush

@section('content')

<div class="row">
    <div class="col-12 col-xxl-12 box-col-12">
        <div class="card">
            <div class="card-header">
                <ul class="nav nav-pills" id="pills-icontab" role="tablist">
                    <li class="nav-item"><a class="nav-link active" id="pills-foodbasket-tab" data-bs-toggle="pill" href="#pills-foodbasket" role="tab" aria-controls="pills-foodbasket" aria-selected="true"><i class="icofont icofont-food-basket"></i>KS MART</a></li>
                    <li class="nav-item"><a class="nav-link" id="pills-restaurant-tab" data-bs-toggle="pill" href="#pills-restaurant" role="tab" aria-controls="pills-restaurant" aria-selected="false"><i class="icofont icofont-restaurant"></i>GIZI / KANTIN</a></li> 
                </ul>
            </div>
            <div class="card-body megaoptions-border-space-sm">
                <div class="tab-content" id="pills-icontabContent">
                    <div class="tab-pane fade show active" id="pills-foodbasket" role="tabpanel" aria-labelledby="pills-foodbasket-tab">
                        <div class="ml-1 mb-4">
                            <button class="btn btn-primary" data-bs-toggle="modal" data-title="Tambah Data" data-post-id="" data-action-url="barang-unit/formAdd" data-bs-target="#form-modal">
                                Tambah
                            </button>
                            <button class="btn btn-light btn-refresh">Refresh</button>
                        </div>
                        <div class="table-responsive">
                            <table id="tableKSmart" class="display">
                                <thead>
                                    <tr>
                                        <th>Nama Unit</th>
                                        <th style="width: 150px;text-align: center;">Aksi</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th>Nama Unit</th>
                                        <th>ID</th>
                                    </tr>
                                </tfoot>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="pills-restaurant" role="tabpanel" aria-labelledby="pills-restaurant-tab">
                        <div class="ml-1 mb-4">
                            <button class="btn btn-primary" data-bs-toggle="modal" data-title="Tambah Data" data-post-id="" data-action-url="barang-unit/formAdd" data-bs-target="#form-modal">
                                Tambah
                            </button>
                            <button class="btn btn-light btn-refresh">Refresh</button>
                        </div>
                        <div class="table-responsive">
                            <table id="tableKantin" class="display">
                                <thead>
                                    <tr>
                                        <th>Nama Unit</th>
                                        <th style="width: 150px;text-align: center;">Aksi</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th>Nama Unit</th>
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
    </div>
</div>
@endsection

@push('script-default')
<script src="{{ asset('/theme/cuba/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{  asset('/js/menujual.js?v=') . rand(1,9) }}"></script>
@endpush