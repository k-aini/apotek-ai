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
                    <button class="btn btn-pill btn-outline-info" data-bs-toggle="modal" data-title="Cetak Data ERM" data-post-id="" data-action-url="explorer/listPasien" data-bs-target="#form-modal">
                        Cetak Data
                    </button>
                    <button class="btn btn-pill btn-outline-light btn-refresh">Refresh</button>
                    <form name="form_listpasienpasien" id="form_listpasienpasien" autocomplete="off" target="_blank" method="GET" action="{{$url}}">
                        @csrf
                        <input type="hidden" id="idRad" name="idRad">
                        <button type="submit" hidden id="printqr" class="btn btn-danger btn-print">Cetak</button>
                    </form>
                </div>
                <div class="table-responsive">
                    <table id="tableMain" class="display">
                        <thead>
                            <tr>
                                <th>Patient Birth Date</th>
                                <th>Patient Name</th>
                                <th>Patient ID</th>
                                <th>Study Description</th>
                                <th>Study Date</th>
                                <th>Modalities in Study</th>
                                <th>Accession Number</th>
                                <th># Series</th>
                                <th style="width: 150px;text-align: center;">Action</th>
                                <th style="width: 80px;text-align: center;">Cetak</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Patient Birth Date</th>
                                <th>Patient Name</th>
                                <th>Patient ID</th>
                                <th>Study Description</th>
                                <th>Study Date</th>
                                <th>Modalities in Study</th>
                                <th>Accession Number</th>
                                <th># Series</th>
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
<script src="{{  asset('/js/explorer.js') }}"></script>
<script src="https://cdn.ckeditor.com/4.16.1/standard/ckeditor.js"></script>
@endpush