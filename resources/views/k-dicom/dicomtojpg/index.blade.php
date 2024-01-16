@extends('layouts.main')

@push('style-default')
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4><center>MODALITY DICOM READER</center></h4>
                <h5><center>STUDIES</center></h5>
                <div class="ml-1 mb-4">
                    <button class="btn btn-pill btn-outline-light txt-dark btn-refresh">Refresh</button>
                </div>
                <div class="table-responsive">
                    <table id="tableMain" class="display">
                        <thead>
                            <tr>
                                <th>No RM</th>
                                <th>Nama Pasien</th>
                                <th>Tanggal Lahir</th>
                                <th>Study</th>
                                <th>Tanggal Study</th>
                                <th width="10%">Jenis Kelamin</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>No RM</th>
                                <th>Nama Pasien</th>
                                <th>Tanggal Lahir</th>
                                <th>Study</th>
                                <th>Tanggal Study</th>
                                <th>Jenis Kelamin</th>
                            </tr>
                        </tfoot>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h5><center>SERIES</center></h5>
                <h6><center><span id="patient"></span></center></h6>
                <div class="table-responsive">
                    <table id="tableSeries" class="table">
                        <thead>
                            <tr>
                                <th>No Series</th>
                                <th width="8%">Modal</th>
                                <th>Nama Stasiun</th>
                                <th>Tanggal Series</th>
                                <th>Series UID</th>
                                <th>Instances</th>
                            </tr>
                        </thead>
                        <tbody id="bodySeries">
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
<script src="{{  asset('/js/dicomtojpg.js') }}"></script>
@endpush