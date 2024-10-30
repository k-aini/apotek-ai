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
                    <button class="btn btn-info" data-bs-toggle="modal" data-title="List Data" data-post-id="" data-action-url="inputlogistik/listRak" data-bs-target="#form-modal">
                        List Logistik
                    </button>   
                </div>

                <div class="table-responsive">
                    <table id="tableMainRak" class="display">
                        <thead>
                            <tr>
                               
                                <th>Kode Barang</th>
                                <th>Tanggal Pembalian</th>
                                <th>Nama Barang</th>
                                <th style="width: 100px;text-align: center;">Merk</th>
                                <th style="width: 100px;text-align: center;">Qty</th>
                                <th style="width: 100px;text-align: center;">Letak Rak</th>
                                <th style="width: 100px;text-align: center;">Gambar</th>
                                <th style="width: 150px;text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                
                                <th>Kode Barang</th>
                                <th>Tanggal Pembalian</th>
                                <th>Nama Barang</th>
                                <th>Merk</th>
                                <th>Qty</th>
                                <th>Letak Rak</th>
                                <th>Gambar</th>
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
<script src="{{  asset('/js/inputlogistik-rak.js?v='.rand(1,9)) }}"></script>
@endpush