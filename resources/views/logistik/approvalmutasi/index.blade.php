@extends('layouts.main')

@push('style-default')
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
@endpush

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h5>MUTASI OUT</h5>
                <button class="btn btn-primary btn-allapprove-out">Approve All</button>
                <div class="table-responsive">
                    <table id="tableMain" class="display"> 
                        <thead>
                            <tr>
                            <th style="width: 100px;text-align: center;">Nomor Mutasi</th>
                                <th style="width: 150px;text-align: center;">Kode Barang</th>
                                <th style="width: 150px;text-align: center;">Nama Barang</th>
                                <th style="width: 100px;text-align: center;">Tanggal Mutasi</th>
                                <th style="width: 100px;text-align: center;">Jumlah</th>
                                <th style="width: 100px;text-align: center;">Asal Unit</th>
                                <th style="width: 100px;text-align: center;">Unit Tujuan</th>
                                <th style="width: 100px;text-align: center;">Status</th>
                                <th style="width: 100px;text-align: center;">Keterangan</th>
                                <th style="width: 50px;text-align: center;">Admin</th>
                                <th style="width: 50px;text-align: center;">Kepala</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Nomor Mutasi</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Tanggal Mutasi</th>
                                <th>Jumlah</th>
                                <th>Asal Unit</th>
                                <th>Tujuan Unit</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                                <th>ID</th>
                            </tr>
                        </tfoot>
                        <tbody>
                        </tbody>
                    </table>
                </div>

                <h5>MUTASI IN</h5>
                <button class="btn btn-primary btn-allapprove-in">Approve All</button>
                <div class="table-responsive">
                    <table id="tableMain2" class="display">
                        <thead>
                            <tr>
                            <th style="width: 100px;text-align: center;">Nomor Mutasi</th>
                                <th style="width: 150px;text-align: center;">Kode Barang</th>
                                <th style="width: 150px;text-align: center;">Nama Barang</th>
                                <th style="width: 100px;text-align: center;">Tanggal Mutasi</th>
                                <th style="width: 100px;text-align: center;">Jumlah</th>
                                <th style="width: 100px;text-align: center;">Asal Unit</th>
                                <th style="width: 100px;text-align: center;">Unit Tujuan</th>
                                <th style="width: 100px;text-align: center;">Status</th>
                                <th style="width: 100px;text-align: center;">Kondisi</th>
                                <th style="width: 50px;text-align: center;">Admin</th>
                                <th style="width: 50px;text-align: center;">Kepala</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Nomor Mutasi</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Tanggal Mutasi</th>
                                <th>Jumlah</th>
                                <th>Asal Unit</th>
                                <th>Tujuan Unit</th>
                                <th>Status</th>
                                <th>Kondisi</th>
                                <th>ID</th>
                            </tr>
                        </tfoot>
                        <tbody>
                        </tbody>
                    </table>
                </div>

                <h5>PINDAH RUANG</h5>
                <button class="btn btn-primary btn-allapprove-ruang">Approve All</button>
                <div class="table-responsive">
                    <table id="tableMain3" class="display">
                        <thead>
                            <tr>
                                <th style="width: 100px;text-align: center;">Nomor Mutasi</th>
                                <th style="width: 150px;text-align: center;">Kode Barang</th>
                                <th style="width: 150px;text-align: center;">Nama Barang</th>
                                <th style="width: 100px;text-align: center;">Tanggal Mutasi</th>
                                <th style="width: 100px;text-align: center;">Jumlah</th>
                                <th style="width: 100px;text-align: center;">Asal Unit</th>
                                <th style="width: 100px;text-align: center;">Unit Tujuan</th>
                                <th style="width: 100px;text-align: center;">Status</th>
                                <th style="width: 100px;text-align: center;">Keterangan</th>
                                <th style="width: 50px;text-align: center;">Admin</th>
                                <th style="width: 50px;text-align: center;">Kepala</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Nomor Mutasi</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Tanggal Mutasi</th>
                                <th>Jumlah</th>
                                <th>Asal Unit</th>
                                <th>Tujuan Unit</th>
                                <th>Status</th>
                                <th>Keterangan</th>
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

<script src="{{  asset('/js/approvalmutasilogistik.js') }}"></script> 

@endpush