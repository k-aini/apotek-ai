@extends('layouts.main')

@push('style-default')
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
@endpush

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
            </div>
        </div>

                <div class="table-responsive">
                    <table id="tableMain" class="display"> 
                        <thead>
                            <tr>
                                <th>jenis_rapat</th>
                                <th >Tema Rapat</th>
                                <th style="width: 100px;text-align: center;">Tgl rapat</th>
                                <th style="width: 100px;text-align: center;">Ruangan</th>
                                <th style="width: 100px;text-align: center;">jam rapat</th>  
                                <th style="width: 150px;text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                            <th>jenis_rapat</th>
                            <th >Tema Rapat</th>
                                <th>Tgl rapat</th>
                                <th>Ruangan</th>
                                <th>jam rapat</th>    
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
<script src="{{ asset('/js/laporanrapat.js?v='.rand(1,9)) }}"></script>
@endpush