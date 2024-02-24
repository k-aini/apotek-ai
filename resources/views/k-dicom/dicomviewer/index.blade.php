@extends('layouts.main')

@push('style-default')
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h2><center>Detail Gambar DICOM</center></h2><br>
                <div id="imageViewer" style="background-color:#000000;">
                    <center><img src="{{asset($data->dicoJpeg)}}" style="max-width: 100%;height: auto;"></img></center>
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