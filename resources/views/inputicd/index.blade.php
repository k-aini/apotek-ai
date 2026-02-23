@extends('layouts.main')

@push('style-default')
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
@endpush

@section('content')

<div class="row">
    <div class="col-sm-12 col-xxl-12 box-col-12">
        <div class="card">
            <div class="card-header">
                <ul class="nav nav-pills" id="pills-icontab" role="tablist">
                    <li class="nav-item"><a class="nav-link active" id="pills-icd9-tab" data-bs-toggle="pill" href="#pills-icd9" role="tab" aria-controls="pills-icd9" aria-selected="true"><i class="icofont icofont-stethoscope-alt"></i>ICD 9</a></li>
                    <li class="nav-item"><a class="nav-link" id="pills-icd10-tab" data-bs-toggle="pill" href="#pills-icd10" role="tab" aria-controls="pills-icd10" aria-selected="false"><i class="icofont icofont-injection-syringe"></i>ICD 10</a></li>   
                </ul>
            </div>
            <div class="card-body megaoptions-border-space-sm">
                <div class="tab-content" id="pills-icontabContent">
                    <div class="tab-pane fade show active" id="pills-icd9" role="tabpanel" aria-labelledby="pills-icd9-tab">
                        <div class="ml-1 mb-4">
                            <button class="btn btn-primary" data-bs-toggle="modal" data-title="Tambah Data" data-post-id="" data-action-url="inputicd/formAdd" data-bs-target="#form-modal">
                                Tambah
                            </button>
                            <button class="btn btn-light btn-refresh-icd9">Refresh</button>
                        </div>
                        <div class="table-responsive">
                            <table id="tableICD9" class="display">
                                <thead>
                                    <tr>
                                        <th>KODE</th>
                                        <th>KETERANGAN</th>
                                        <th style="width: 150px;text-align: center;">Aksi</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th>KODE</th>
                                        <th>KETERANGAN</th>
                                        <th>ID</th>
                                    </tr>
                                </tfoot>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane fade show" id="pills-icd10" role="tabpanel" aria-labelledby="pills-icd10-tab">
                        <div class="ml-1 mb-4">
                            <button class="btn btn-primary" data-bs-toggle="modal" data-title="Tambah Data" data-post-id="" data-action-url="inputicd/formAdd" data-bs-target="#form-modal">
                                Tambah
                            </button>
                            <button class="btn btn-light btn-refresh-icd10">Refresh</button>
                        </div>
                        <div class="table-responsive">
                            <table id="tableICD10" class="display">
                                <thead>
                                    <tr>
                                        <th>KODE</th>
                                        <th>KETERANGAN</th>
                                        <th style="width: 150px;text-align: center;">Aksi</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th>KODE</th>
                                        <th>KETERANGAN</th>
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
<script src="{{  asset('/js/inputicd.js?v=') . rand(1,9) }}"></script>
@endpush