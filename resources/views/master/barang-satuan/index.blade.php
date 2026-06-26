@extends('layouts.main')

@push('style-default')
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
@endpush

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <ul class="nav nav-pills" id="pills-icontab" role="tablist">
                    <li class="nav-item"><a class="nav-link active" id="pills-iconhome-tab" data-bs-toggle="pill" href="#pills-iconhome" role="tab" aria-controls="pills-iconhome" aria-selected="true"><i class="icofont icofont-law"></i>Master Satuan</a></li>
                    <li class="nav-item"><a class="nav-link" id="pills-iconprofile-tab" data-bs-toggle="pill" href="#pills-iconprofile" role="tab" aria-controls="pills-iconprofile" aria-selected="false"><i class="icofont icofont-ui-clip-board"></i>Master Rak</a></li> 
                    <li class="nav-item"><a class="nav-link" id="pills-paket-tab" data-bs-toggle="pill" href="#pills-paket" role="tab" aria-controls="pills-paket" aria-selected="false"><i class="icofont icofont-box"></i>Master Paket</a></li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content" id="pills-icontabContent">
                    <div class="tab-pane fade show active" id="pills-iconhome" role="tabpanel" aria-labelledby="pills-iconhome-tab">
                        <div class="ml-1 mb-4">
                            <button class="btn btn-primary" data-bs-toggle="modal" data-title="Tambah Data" data-post-id="" data-action-url="barang-satuan/formAdd" data-bs-target="#form-modal">
                                Tambah
                            </button>
                            <button class="btn btn-light btn-refresh">Refresh</button>
                        </div>
                        <div class="table-responsive">
                            <table id="tableMain" class="display">
                                <thead>
                                    <tr>
                                        <th>Satuan</th>
                                        <th style="width: 150px;text-align: center;">Aksi</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th>Satuan</th> 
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
                            <button class="btn btn-primary" data-bs-toggle="modal" data-title="Tambah Data" data-post-id="" data-action-url="barang-satuan/formAddRak" data-bs-target="#form-modal">
                                Tambah
                            </button>
                            <button class="btn btn-light btn-refresh-rak">Refresh</button>
                        </div>
                        <div class="table-responsive">
                            <table id="tableMainRak" class="display">
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>Keterangan</th>
                                        <th>Status</th> 
                                        <th style="width: 150px;text-align: center;">Aksi</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th>Nama</th>
                                        <th>Keterangan</th> 
                                        <th>Status</th> 
                                        <th>ID</th>
                                    </tr>
                                </tfoot>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div> 
                    <div class="tab-pane fade" id="pills-paket" role="tabpanel" aria-labelledby="pills-paket-tab">
                        <div class="ml-1 mb-4">
                            <button class="btn btn-primary" data-bs-toggle="modal" data-title="Tambah Data Paket" data-post-id="" data-action-url="barang-satuan/formAddPaket" data-bs-target="#form-modal">
                                Tambah
                            </button>
                            <button class="btn btn-light btn-refresh-paket">Refresh</button>
                        </div>
                        <div class="table-responsive">
                            <table id="tableMainPaket" class="display">
                                <thead>
                                    <tr>
                                        <th>Nama Paket</th>
                                        <th>Isi Paket (Barang Logistik)</th>
                                        <th>Status</th> 
                                        <th style="width: 150px;text-align: center;">Aksi</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th>Nama Paket</th>
                                        <th>Isi Paket</th> 
                                        <th>Status</th> 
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
<script src="{{  asset('/js/barang-satuan.js') }}"></script>
@endpush