@extends('layouts.main')

@push('style-default')
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
<style>
  /* Styles for overlay */
  .overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    z-index: 9999;
    display: none;
  }

  /* Styles for spinner */
  .spinner {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: 10000;
    display: none;
  }

  /* Styles for content */
  .z-content {
    z-index: 1;
  }
</style>
@endpush

@section('content')
<div class="overlay"></div>

<div class="spinner">
    <div class="loader-box">
        <div class="loader-2"></div>
    </div>
</div>

<div class="row z-content">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4><center>MODALITY DICOM READER</center></h4>
                <h5><center>STUDIES</center></h5>
                <div class="ml-1 mb-4">
                    <button class="btn btn-pill btn-outline-primary" data-bs-toggle="modal" data-title="Show Image" data-post-id="" data-action-url="dicomreader/formImage" data-bs-target="#form-modal">
                        Show Image
                    </button>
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
                <input type="hidden" id="pasien" name="pasien">
                <input type="hidden" id="idStudi" name="idStudi">
                <input type="hidden" id="tglStudi" name="tglStudi">
                <input type="hidden" id="tglLahir" name="tglLahir">
                <input type="hidden" id="countser" name="countser">
                <input type="hidden" id="nmStudy" name="nmStudy">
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