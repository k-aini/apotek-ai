@extends('layouts.main')

@push('style-default')
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
@endpush

@section('content')

<div class="col-sm-12 col-xl-12 xl-100">
    <div class="card height-equal">
        <!-- <div class="card-header">
            <h5>Master Linen</h5>
        </div> -->
        <div class="card-body">
            <ul class="nav nav-pills" id="pills-icontab" role="tablist">
                <li class="nav-item"><a class="nav-link active" id="pills-iconhome-tab" data-bs-toggle="pill" href="#pills-iconhome" role="tab" aria-controls="pills-iconhome" aria-selected="true"><i class="icofont icofont-baby-cloth"></i>Master Jenis</a></li>
                <li class="nav-item"><a class="nav-link" id="pills-iconprofile-tab" data-bs-toggle="pill" href="#pills-iconprofile" role="tab" aria-controls="pills-iconprofile" aria-selected="false"><i class="icofont icofont-bucket2"></i>Master bahan Cuci</a></li>
                <li class="nav-item"><a class="nav-link" id="pills-iconcontact-tab" data-bs-toggle="pill" href="#pills-iconcontact" role="tab" aria-controls="pills-iconcontact" aria-selected="false"><i class="icofont icofont-laboratory"></i>Formula</a></li>
                <li class="nav-item"><a class="nav-link" id="pills-iconmesin-tab" data-bs-toggle="pill" href="#pills-iconmesin" role="tab" aria-controls="pills-iconcontact" aria-selected="false"><i class="icofont icofont-washing-machine"></i>Mesin</a></li>
            </ul>
            <div class="tab-content" id="pills-icontabContent">
                <div class="tab-pane fade show active" id="pills-iconhome" role="tabpanel" aria-labelledby="pills-iconhome-tab">
                    <hr/>
                    <div class="ml-1 mb-4">
                        <h4>Master Jenis</h4>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-title="Tambah Data" data-post-id="" data-action-url="linenJenis/formAdd" data-bs-target="#form-modal">
                            Tambah
                        </button>
                        <button class="btn btn-light btn-refresh">Refresh</button>
                    </div>

                    <div class="table-responsive">
                        <table id="tableMain" class="display">
                            <thead>
                                <tr>
                                    <th style="text-align: center;">Kode</th>
                                    <th style="text-align: center;">Nama</th>
                                    <th style="text-align: center;">Status</th>
                                    <th style="width: 200px;text-align: center;">Aksi</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr>
                                    <th style="text-align: center;">Kode</th>
                                    <th style="text-align: center;">Nama</th>
                                    <th style="text-align: center;">Status</th>
                                    <th>ID</th>
                                </tr>
                            </tfoot>
                            <tbody>
                            </tbody> 
                        </table>
                    </div>

                </div>
                <div class="tab-pane fade" id="pills-iconprofile" role="tabpanel" aria-labelledby="pills-iconprofile-tab">
                    <div class="ml-1 mb-4">
                    <h4>Master Bahan</h4>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-title="Tambah Data" data-post-id="" data-action-url="linenJenis/formAddBahan" data-bs-target="#form-modal">
                            Tambah
                        </button>
                        <button class="btn btn-light btn-refresh-bahan">Refresh</button>
                    </div>

                    <div class="table-responsive">
                        <table id="tableMainBahan" class="display">
                            <thead>
                                <tr>
                                    <th style="text-align: center;">Kode</th>
                                    <th style="text-align: center;">Nama</th>
                                    <th style="text-align: center;">Status</th>
                                    <th style="width: 200px;text-align: center;">Aksi</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr>
                                    <th style="text-align: center;">Kode</th>
                                    <th style="text-align: center;">Nama</th>
                                    <th style="text-align: center;">Status</th>
                                    <th>ID</th>
                                </tr>
                            </tfoot>
                            <tbody>
                            </tbody> 
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade" id="pills-iconcontact" role="tabpanel" aria-labelledby="pills-iconcontact-tab">
                    <div class="ml-1 mb-4">
                    <h4>Master Formula</h4>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-title="Tambah Data" data-post-id="" data-action-url="linenJenis/formAddFormula" data-bs-target="#form-modal">
                            Tambah
                        </button>
                        <button class="btn btn-light btn-refresh-formula">Refresh</button>
                    </div>

                    <div class="table-responsive">
                        <table id="tableMainFormula" class="display">
                            <thead>
                                <tr>
                                    <th style="text-align: center;">Kode</th>
                                    <th style="text-align: center;">Nama</th>
                                    <th style="text-align: center;">Status</th>
                                    <th style="width: 200px;text-align: center;">Aksi</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr>
                                    <th style="text-align: center;">Kode</th>
                                    <th style="text-align: center;">Nama</th>
                                    <th style="text-align: center;">Status</th>
                                    <th>ID</th>
                                </tr>
                            </tfoot>
                            <tbody>
                            </tbody> 
                        </table>
                    </div>
                </div>

                <div class="tab-pane fade" id="pills-iconmesin" role="tabpanel" aria-labelledby="pills-iconmesin-tab">
                    <div class="ml-1 mb-4">
                    <h4>Master Mesin</h4>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-title="Tambah Data" data-post-id="" data-action-url="linenJenis/formAddMesin" data-bs-target="#form-modal">
                            Tambah
                        </button>
                        <button class="btn btn-light btn-refresh-mesin">Refresh</button>
                    </div>

                    <div class="table-responsive">
                        <table id="tableMainMesin" class="display">
                            <thead>
                                <tr>
                                    <th style="text-align: center;">Kode</th>
                                    <th style="text-align: center;">Nama</th>
                                    <th style="text-align: center;">Status</th>
                                    <th style="width: 200px;text-align: center;">Aksi</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr>
                                    <th style="text-align: center;">Kode</th>
                                    <th style="text-align: center;">Nama</th>
                                    <th style="text-align: center;">Status</th>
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

@endsection

@push('script-default')
<script src="{{ asset('/theme/cuba/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{  asset('/js/linen-jenis.js') }}"></script>
@endpush