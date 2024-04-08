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
                    <button class="btn btn-primary" data-bs-toggle="modal" data-title="Tambah Data" data-post-id="" data-action-url="bookingrapat/formAdd" data-bs-target="#form-modal">
                        Tambah
                    </button>
                    <button class="btn btn-light btn-refresh">Refresh</button>
                    @if($validasi == 1)
                    <button class="btn btn-success" data-bs-toggle="modal" data-title="Validasi Data" data-post-id="" data-action-url="bookingrapat/formValidasi" data-bs-target="#form-modal">
                        Validasi Booking
                    </button>
                    <button class="btn btn-danger" data-bs-toggle="modal" data-title="Pembatalan Data" data-post-id="" data-action-url="bookingrapat/formPembatalan" data-bs-target="#form-modal">
                        Pembatalan Booking
                    </button>
                    @endif
                </div>


                <!-- <div class="card">
            <div class="card-body">
            </div>
        </div> -->

                <div class="table-responsive">
                    <table id="tableMain" class="display"> 
                        <thead>
                            <tr>
                                <th>jenis_rapat</th>
                                <th style="width: 100px;text-align: center;">Tgl rapat</th>
                                <th style="width: 100px;text-align: center;">Nama rapat</th>
                                <th style="width: 100px;text-align: center;">Ruangan</th>
                                <th style="width: 100px;text-align: center;">jam rapat</th>  
                                <th >Penanggung Jawab</th>
                                <th >Create by</th>
                                <th >Status</th>
                                <th style="width: 150px;text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                            <th>jenis_rapat</th>
                                <th>Tgl rapat</th>
                                <th>Nama Rapat</th>
                                <th>Ruangan</th>
                                <th>jam rapat</th>    
                                <th >Penanggung Jawab</th>
                                <th >Create by</th>
                                <th >Status</th>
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
<script src="{{ asset('/js/bookingrapat.js?v='.rand(1,9)) }}"></script>
@endpush