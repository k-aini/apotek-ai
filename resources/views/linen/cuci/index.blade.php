@extends('layouts.main')

@push('style-default')
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
@endpush

@section('content') 

<div class="row">
    <div class="col-12">
        <div class="card">
            <ul class="nav nav-pills" id="pills-icontab" role="tablist">
                <li class="nav-item"><a class="nav-link active" id="pills-iconhome-tab" data-bs-toggle="pill" href="#pills-iconhome" role="tab" aria-controls="pills-iconhome" aria-selected="true"><i class="icofont icofont-washing-machine"></i>Pencucian Linen </a></li>
                <li class="nav-item"><a class="nav-link" id="pills-iconprofile-tab" data-bs-toggle="pill" href="#pills-iconprofile" role="tab" aria-controls="pills-iconprofile" aria-selected="false"><i class="icofont icofont-bucket1"></i>Pengeringan Linen</a></li>        
            </ul>
            <div class="card-body">
                <div class="tab-content" id="pills-icontabContent">
                    <div class="tab-pane fade show active" id="pills-iconhome" role="tabpanel" aria-labelledby="pills-iconhome-tab">
                        <div class="ml-1 mb-4">
                            <button class="btn btn-primary" data-bs-toggle="modal" data-title="Pencucian Linen" data-post-id="" data-action-url="linen-cuci/formCuci" data-bs-target="#form-modal">
                                Pencucian
                            </button>
                            <button class="btn btn-light btn-refresh">Refresh</button>
                        </div>
                        <div class="table-responsive">
                            <table id="tableMain" class="display">
                                <thead>
                                    <tr>
                                        <th style="text-align: center;">Nomor Cuci</th>
                                        <th style="text-align: center;">Jenis Cucian</th>
                                        <th style="text-align: center;">Tgl Cuci</th>
                                        <th style="text-align: center;">Jumlah</th>
                                        <th style="text-align: center;">Satuan</th> 
                                        <th style="text-align: center;">Mesin</th>
                                        <th style="text-align: center;">Status</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th>Nomor Cuci</th>
                                        <th>Jenis Cucian</th>
                                        <th>Tgl Cuci</th>
                                        <th>Jumlah</th>
                                        <th>Satuan</th> 
                                        <th>Mesin</th>
                                        <th>Status</th>
                                    </tr>
                                </tfoot>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="pills-iconprofile" role="tabpanel" aria-labelledby="pills-iconprofile-tab">
                        <div class="ml-1 mb-4">
                            <button class="btn btn-primary" data-bs-toggle="modal" data-title="Pengeringan Linen" data-post-id="" data-action-url="linen-cuci/formKering" data-bs-target="#form-modal">
                                Pengeringan
                            </button>
                            <button class="btn btn-light btn-refresh-kering">Refresh</button>
                        </div>
                        <div class="table-responsive">
                            <table id="tableMainKering" class="display">
                                <thead>
                                    <tr>
                                        <th style="text-align: center;">Nomor Cuci</th>
                                        <th style="text-align: center;">Tgl Cuci</th>
                                        <th style="text-align: center;">Jumlah</th>
                                        <th style="text-align: center;">Satuan</th> 
                                        <th style="text-align: center;">Mesin</th>
                                        <th style="text-align: center;">Status</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th>Nomor Cuci</th>
                                        <th>Tgl Cuci</th>
                                        <th>Jumlah</th>
                                        <th>Satuan</th> 
                                        <th>Mesin</th>
                                        <th>Status</th>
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
<script src="{{  asset('/js/linen-cuci.js') }}"></script>
@endpush