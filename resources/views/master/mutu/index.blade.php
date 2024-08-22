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
                <li class="nav-item"><a class="nav-link active" id="pills-iconhome-tab" data-bs-toggle="pill" href="#pills-iconhome" role="tab" aria-controls="pills-iconhome" aria-selected="true"><i class="icofont icofont-animal-snail-alt-1"></i>Master Jenis MUTU</a></li>
                <li class="nav-item"><a class="nav-link" id="pills-iconprofile-tab" data-bs-toggle="pill" href="#pills-iconprofile" role="tab" aria-controls="pills-iconprofile" aria-selected="false"><i class="icofont icofont-animal-frog-tracks"></i>Master Tipe MUTU</a></li>
                <li class="nav-item"><a class="nav-link" id="pills-iconunit-tab" data-bs-toggle="pill" href="#pills-iconunit" role="tab" aria-controls="pills-iconunit" aria-selected="false"><i class="icofont icofont-tree-alt"></i>Master Unit</a></li>
            </ul>
            <div class="tab-content" id="pills-icontabContent">
                <div class="tab-pane fade show active" id="pills-iconhome" role="tabpanel" aria-labelledby="pills-iconhome-tab">
                    <hr/>
                    <div class="ml-1 mb-4">
                        <h4>Master Jenis MUTU</h4>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-title="Tambah Data" data-post-id="" data-action-url="mutu_master/formAdd" data-bs-target="#form-modal">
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
                    <h4>Master Tipe MUTU</h4>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-title="Tambah Data Tipe MUTU" data-post-id="" data-action-url="mutu_master/formAddTipe" data-bs-target="#form-modal">
                            Tambah
                        </button>
                        <button class="btn btn-light btn-refresh-tipe">Refresh</button>
                    </div>

                    <div class="table-responsive">
                        <table id="tableMainTipe" class="display">
                            <thead>
                                <tr>
                                    <th style="text-align: center;">id</th>
                                    <th style="text-align: center;">Nama</th>
                                    <th style="text-align: center;">Status</th>
                                    <th style="width: 200px;text-align: center;">Aksi</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr>
                                    <th style="text-align: center;">id</th>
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

                <div class="tab-pane fade" id="pills-iconunit" role="tabpanel" aria-labelledby="pills-iconunit-tab">
                    <div class="ml-1 mb-4">
                    <h4>Master Unit Mutu</h4>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-title="Tambah Data Unit Mutu" data-post-id="" data-action-url="mutu_master/formAddUnit" data-bs-target="#form-modal">
                            Tambah
                        </button>
                        <button class="btn btn-light btn-refresh-unit">Refresh</button>
                    </div>

                    <div class="table-responsive">
                        <table id="tableMainUnit" class="display">
                            <thead>
                                <tr>
                                    <th style="text-align: center;">id</th>
                                    <th style="text-align: center;">Nama</th>
                                    <th style="width: 200px;text-align: center;">Aksi</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr>
                                    <th style="text-align: center;">id</th>
                                    <th style="text-align: center;">Nama</th>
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
<script src="{{  asset('/js/mutu-jenis.js') }}"></script>
@endpush