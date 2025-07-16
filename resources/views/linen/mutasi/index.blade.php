@extends('layouts.main')

@push('style-default')
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
@endpush

@section('content') 

<div class="row">
    <div class="col-12">
        <div class="card">
            <ul class="nav nav-pills" id="pills-icontab" role="tablist">
                <li class="nav-item"><a class="nav-link active" id="pills-iconhome-tab" data-bs-toggle="pill" href="#pills-iconhome" role="tab" aria-controls="pills-iconhome" aria-selected="true"><i class="icofont icofont-washing-machine"></i>Pengiriman loundry </a></li>
                <li class="nav-item"><a class="nav-link" id="pills-iconprofile-tab" data-bs-toggle="pill" href="#pills-iconprofile" role="tab" aria-controls="pills-iconprofile" aria-selected="false"><i class="icofont icofont-basket"></i>Approval penerimaan Linen</a></li> 
                @if($mutasiawal == 1)
                <li class="nav-item"><a class="nav-link" id="pills-iconsent-tab" data-bs-toggle="pill" href="#pills-iconsent" role="tab" aria-controls="pills-iconsent" aria-selected="false"><i class="icofont icofont-ui-social-link"></i>Kirim balik Linen</a></li>       
                @endif
            </ul>
            <div class="card-body">
                <div class="tab-content" id="pills-icontabContent">
                    <div class="tab-pane fade show active" id="pills-iconhome" role="tabpanel" aria-labelledby="pills-iconhome-tab">
                        <div class="table-responsive">
                            <table id="tableMainUnit" class="display">
                                <thead>
                                    <tr>
                                        <th>Unit</th>
                                        <th style="width: 90px;">Nama Barang</th>
                                        <th style="width: 90px;">Ukuran</th>
                                        <th style="width: 90px;">Qty Unit</th>
                                        <th>Tujuan Unit</th>
                                        <th style="width: 3px;">jumlah</th>
                                        <th>tanggal</th>
                                        <th>Jenis Linen</th>
                                        <th>Keterangan</th>
                                        <th style="width: 120px;text-align: center;">Aksi</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th>Unit</th>
                                        <th>Nama Barang</th>
                                        <th>Ukuran</th>
                                        <th>Qty Unit</th>
                                        <th>Tujuan Unit</th>
                                        <th>jumlah barang</th>
                                        <th>tanggal</th>
                                        <th>Jenis Linen</th>
                                        <th>Keterangan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </tfoot>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="pills-iconprofile" role="tabpanel" aria-labelledby="pills-iconprofile-tab">    
                        
                        <div class="ml-1 mb-4">
                            <button class="btn btn-light btn-refresh">Refresh</button>
                            <!-- <button class="btn btn-primary" data-bs-toggle="modal" data-title="Pengiriman Loundry" data-post-id="" data-action-url="linen-mutasi/formMutasi" data-bs-target="#form-modal">
                                Pengiriman Loudry
                            </button> -->
                            <button class="btn btn-info" data-bs-toggle="modal" data-title="List Barang Per Unit" data-action-url="linen-mutasi/formListBarang" data-bs-target="#form-modal">
                                List Linen
                            </button>
                            @if($mutasiawal == 1)
                            <button class="btn btn-success" data-bs-toggle="modal" data-title="Mutasi Data" data-post-id="" data-action-url="linen-mutasi/formbarangLinen" data-bs-target="#form-modal">
                                Jumlah Barang Linen
                            </button>
                            @endif
                        </div>
                        <div class="table-responsive">
                            <table id="tableMain" class="display">
                                <thead>
                                    <tr>
                                        <th style="width: 150px;text-align: center;">Nomor Mutasi</th>
                                        <th style="width: 150px;text-align: center;">Status Cucian</th>
                                        <th style="width: 150px;text-align: center;">Nama Barang</th>
                                        <th style="width: 150px;text-align: center;">Ukuran</th>
                                        <th style="width: 150px;text-align: center;">Qty</th>
                                        <th style="width: 100px;text-align: center;">Tanggal Mutasi</th>
                                        <th style="width: 50px;text-align: center;">Asal Unit</th>
                                        <th style="width: 50px;text-align: center;">Unit Tujuan</th>
                                        <th style="width: 150px;text-align: center;">Status</th>
                                        <th>Ket</th>
                                        <th>Seng ngeterno</th>
                                        <th style="width: 150px;text-align: center;">Aksi</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th>Nomor Mutasi</th>
                                        <th>Status Cucian</th>
                                        <th>Nama Barang</th>
                                        <th>Ukuran</th>
                                        <th>Qty</th>
                                        <th>Tanggal Mutasi</th>
                                        <th>Asal Unit</th>
                                        <th>Tujuan Unit</th>
                                        <th>Status</th>
                                        <th>Keterangan</th>
                                        <th>PJ</th>
                                        <th>ID</th>
                                    </tr>
                                </tfoot>
                                <tbody>
                                </tbody>
                            </table>
                        </div>                      
                    </div>
                    <div class="tab-pane fade" id="pills-iconsent" role="tabpanel" aria-labelledby="pills-iconsent-tab">
                        <div class="table-responsive">
                            <table id="tableMainSent" class="display">
                                <thead>
                                    <tr>
                                        <th style="width: 150px;text-align: center;">Nomor Mutasi</th>
                                        <th style="width: 150px;text-align: center;">Status Cucian</th>
                                        <th style="width: 150px;text-align: center;">Nama Barang</th>
                                        <th style="width: 150px;text-align: center;">Ukuran</th>
                                        <th style="width: 150px;text-align: center;">Qty</th>
                                        <th style="width: 100px;text-align: center;">Tanggal Mutasi</th>
                                        <th style="width: 50px;text-align: center;">Asal Unit</th>
                                        <th style="width: 50px;text-align: center;">Unit Tujuan</th>
                                        <th style="width: 150px;text-align: center;">Status</th>
                                        <th >Keterangan</th>
                                        <th>Seng ngeterno</th>
                                        <th style="width: 150px;text-align: center;">Aksi</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th>Nomor Mutasi</th>
                                        <th>Status Cucian</th>
                                        <th>Nama Barang</th>
                                        <th>Ukuran</th>
                                        <th>Qty</th>
                                        <th>Tanggal Mutasi</th>
                                        <th>Asal Unit</th>
                                        <th>Tujuan Unit</th>
                                        <th>Status</th>
                                        <th >Keterangan</th>
                                        <th>PJ</th>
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
<script src="{{ asset('/theme/cuba/assets/js/flatpickr.js') }}"></script>
<script src="{{ asset('/theme/cuba/assets/js/sweetalert2.min.js') }}"></script>
<script src="{{  asset('/js/linen-mutasi.js') }}"></script>
@endpush