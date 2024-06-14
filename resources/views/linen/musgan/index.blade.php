@extends('layouts.main')

@push('style-default')
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
@endpush

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <ul class="nav nav-pills" id="pills-icontab" role="tablist">
                <li class="nav-item"><a class="nav-link active" id="pills-iconhome-tab" data-bs-toggle="pill" href="#pills-iconhome" role="tab" aria-controls="pills-iconhome" aria-selected="true"><i class="icofont icofont-recycling-man"></i>Pemusnahan </a></li>
                <li class="nav-item"><a class="nav-link" id="pills-iconprofile-tab" data-bs-toggle="pill" href="#pills-iconprofile" role="tab" aria-controls="pills-iconprofile" aria-selected="false"><i class="icofont icofont-recycle-alt"></i>Penggantian</a></li>        
            </ul>
            <div class="card-body">
                <div class="tab-content" id="pills-icontabContent">
                    <div class="tab-pane fade show active" id="pills-iconhome" role="tabpanel" aria-labelledby="pills-iconhome-tab">
                        <div class="ml-1 mb-4"> 
                            <button class="btn btn-secondary-gradien" data-bs-toggle="modal" data-title="Tambah Data Pemusnahan" data-post-id="" data-action-url="linen-musgan/formAddNota" data-bs-target="#form-modal">
                                Tambah Berita pemusnahan Linen
                            </button>
                            <button class="btn btn-light btn-refresh">Refresh</button>
                        
                        </div>
                        <div class="table-responsive">
                            <table id="tableMain" class="display">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>No Berita</th>
                                        <th>Koor Linen</th>
                                        <th>Pj unit</th>
                                        <th>Manager </th>
                                        <th>Aksi</th>
                                        
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                    <th>Tanggal</th>
                                        <th>No Berita</th>
                                        <th>Koor Linen</th>
                                        <th>Pj unit</th>
                                        <th>Manager</th>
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
                                <button class="btn btn-secondary-gradien" data-bs-toggle="modal" data-title="Tambah Data Penggantian" data-post-id="" data-action-url="linen-musgan/formAddNotaGanti" data-bs-target="#form-modal">
                                    Tambah Berita Pergantian Linen
                                </button>
                                <button class="btn btn-light btn-refresh-penggantian">Refresh</button>
                            
                            </div>
                            <div class="table-responsive">
                                <table id="tablePenggantian" class="display">
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>No Berita</th>
                                            <th>Koor Linen</th>
                                            <th>Pj unit</th>
                                            <th>Manager </th>
                                            
                                            <th>Status </th>
                                            <th>Aksi</th>
                                            
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>No Berita</th>
                                            <th>Koor Linen</th>
                                            <th>Pj unit</th>
                                            <th>Manager</th>
                                            
                                            <th>Status </th>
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
</div>


@endsection

@push('script-default')
<script src="{{ asset('/theme/cuba/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{  asset('/js/linen-musgan.js') }}"></script>
@endpush