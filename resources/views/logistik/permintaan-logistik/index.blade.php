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
                    <button class="btn btn-success" data-bs-toggle="modal" data-title="Mutasi Data" data-post-id="" data-action-url="permintaanLogistik/formPermintaan" data-bs-target="#form-modal">
                        Permintaan
                    </button>
                    <button class="btn btn-light btn-refresh">Refresh</button>
                    <button class="btn btn-info" data-bs-toggle="modal" data-title="List Barang Per Unit" data-action-url="permintaanLogistik/formListBarang" data-bs-target="#form-modal">
                        List Barang
                    </button>
                    
                    
                  
                </div>
                <div class="table-responsive">
                    <table id="tableMain" class="display">
                        <thead>
                            <tr>
                                <th style="width: 150px;text-align: center;">Nomor Permintaan</th>
                                <th style="width: 150px;text-align: center;">Tanggal</th>
                                <th style="width: 150px;text-align: center;">PIC</th>
                                <th style="width: 150px;text-align: center;">Mengetahui</th>
                                <th style="width: 100px;text-align: center;">Catatan</th>
                                <th style="width: 150px;text-align: center;">Status</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Nomor Mutasi</th>
                                <th>Tanggal</th>
                                <th>PIC</th>
                                <th>Mengetahui</th>
                                <th>Catatan</th>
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
<script src="{{  asset('/js/permintaanlogistik.js') }}"></script>
@endpush