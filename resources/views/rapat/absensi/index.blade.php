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
                    <button class="btn btn-light btn-refresh">Refresh</button>
                </div>


                <div class="card">
            <div class="card-body">
            </div>
        </div>

                <div class="table-responsive"> 
                    <table id="tableMain" class="display"> 
                        <thead>
                            <tr>
                                <th>jenis_rapat</th>
                                <th style="width: 100px;text-align: center;">Tgl rapat</th>
                                <th style="width: 100px;text-align: center;">jam rapat</th>  
                                <th >Penanggung Jawab</th>
                                <th >Create by</th>
                                <th style="width: 150px;text-align: center;">Absen</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                            <th>jenis_rapat</th>
                                <th>Tgl rapat</th>
                                <th>jam rapat</th>    
                                <th >Penanggung Jawab</th>
                                <th >Create by</th>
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
<script src="{{ asset('/js/absenrapat.js?v='.rand(1,9)) }}"></script>
@endpush