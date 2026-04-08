@extends('layouts.main')

@push('style-default')
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
@endpush

@section('content')

<div class="row mb-3">
    <div class="col-7">
        <form method="GET" action="{{url('explorer/')}}">
            <input type="text" name="search" class="form-control" placeholder="Masukkan Nama Atau Nomor Rekam Medis" value="{{ request()->get('search') }}">
        </form>
    </div>
    <div class="col-5">
        @if($val == 1)
            <button class="btn btn-pill btn-outline-secondary" data-bs-toggle="modal" data-title="Import Data" data-post-id="" data-action-url="explorer/formImportStudies" data-bs-target="#form-modal">
                Import Data
            </button>
            <button class="btn btn-pill btn-outline-light btn-refresh">Refresh Data</button>
        @endif
            <button class="btn btn-pill btn-outline-success" data-bs-toggle="modal" data-title="Cetak Data Billing" data-post-id="" data-action-url="explorer/cetakBill" data-bs-target="#form-modal">
                Cetak Data Billing
            </button>
            <button class="btn btn-pill btn-outline-info" data-bs-toggle="modal" data-title="Cetak Label" data-post-id="" data-action-url="explorer/formLabel" data-bs-target="#form-modal">
                Cetak Label Billing
            </button>
    </div>
</div>

<div class="row">
    @foreach($data as $value)
    <div class="col-xl-4 col-sm-6 col-xxl-3 col-ed-4 box-col-4">
        <div class="card social-profile">
            <div class="d-flex">
                @if($value->read == 'True')
                    <div class="badge-spacing">
                        <span class="badge rounded-pill badge-success">Terbaca</span>
                    </div>
                @endif
            
                @if($value->bc == 'False')
                    <div class="badge-spacing">
                        <span class="badge rounded-pill badge-warning">Sudah QR</span>
                    </div>
                @endif

                @if($value->TEMP_TGL_AMBIL != NULL)
                    <div class="badge-spacing">
                        <span class="badge rounded-pill badge-danger">Sudah Diambil</span>
                    </div>
                @endif
            </div>
            <div class="card-body">
                <div class="social-img-wrap">
                    <div class="social-img">
                        <center><img src="{{ asset('/theme/cuba/assets/images/profile.png') }}" width="50" height="50" alt="profile"></center>
                    </div>
                </div>
                <div class="social-details" style="margin-top:10%;text-align:center">
                    <h6 class="mb-1" style="font-size: 100%"><a href="#">{{$value->TEMP_NAMA}}</a></h6>
                    <p class="c-o-light">{{$value->TEMP_STUDD}} {{$value->TEMP_MODALI}}</p>
                    @if($value->read == 'True')
                        <p class="font-danger" style="margin-bottom:0px;"><strong>({{$value->notrans}})</strong></p>
                    @endif
                    <p class="c-o-light">{{$value->TEMP_RM}} ({{ \Carbon\Carbon::parse($value->TEMP_TGL_STUD)->format('d-F-Y') }})</p>
                    <div class="btn-group btn-group-sm" role="group" aria-label="Button Group">
                        <button class="btn btn-success" data-bs-toggle="modal" data-title="BACA HASIL ALAT" data-post-id="{{$value->TEMP_ID}}" data-post-trans="{{$value->TEMP_ID}}" data-action-url="explorer/formDetail" data-bs-target="#form-modal">
                            <i class="icofont icofont-ui-check"></i>
                        </button>
                        @if($value->read == 'True')
                            <a href="{{ url('explorer/printBacaan', ['trans' => $value->notrans, 'nomer' => $value->nomer]) }}" target="_blank" class="btn btn-pill btn-info" style="margin-left:5px"><i class="icofont icofont-printer"></i></a>
                        @endif
                        @if($value->bc == 'True')
                            <a onclick="GenerateBarcode('{{$value->TEMP_ID}}','{{$value->notrans}}', '{{$value->nomer}}');" class="btn btn-pill btn-light" style="margin-left:5px"><i class="icofont icofont-barcode"></i></a>
                        @endif
                        <button class="btn btn-pill btn-warning" style="margin-left:5px" data-bs-toggle="modal" data-title="KIRIM LINK" data-post-id="{{$value->TEMP_ID}}" data-action-url="explorer/formKirimLink" data-bs-target="#form-modal">
                            <i class="icofont icofont-external-link"></i>
                        </button>
                        <button class="btn btn-pill btn-danger btn-hapus" data-post-id="{{$value->TEMP_ID}}" style="margin-left:5px">
                            <i class="icon-trash"></i>
                        </button>
                        <button class="btn btn-pill btn-primary" style="margin-left:5px" data-bs-toggle="modal" data-title="TANDA TERIMA" data-post-id="{{$value->TEMP_ID}}" data-action-url="explorer/formTandaTerima" data-bs-target="#form-modal">
                            <i class="icofont icofont-people"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div> 
    @endforeach
</div>

<nav aria-label="Page navigation example">
    <ul class="pagination pagination-dark pagin-border-dark gap-2">
        @if ($data->onFirstPage())
            <li class="page-item disabled">
                <a class="page-link rounded-circle" href="#" aria-label="Previous">
                    <span aria-hidden="true">«</span>
                    <span class="sr-only">Previous</span>
                </a>
            </li>
        @else
            <li class="page-item">
                <a class="page-link rounded-circle" href="{{ $data->previousPageUrl() }}" aria-label="Previous">
                    <span aria-hidden="true">«</span>
                    <span class="sr-only">Previous</span>
                </a>
            </li>
        @endif

        @foreach ($data->links()->elements[0] as $page => $url)
            @if ($page == $data->currentPage())
                <li class="page-item active">
                    <a class="page-link rounded-circle" href="{{ $url }}">{{ $page }}</a>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link rounded-circle" href="{{ $url }}">{{ $page }}</a>
                </li>
            @endif
        @endforeach

        @if ($data->hasMorePages())
            <li class="page-item">
                <a class="page-link rounded-circle" href="{{ $data->nextPageUrl() }}" aria-label="Next">
                    <span aria-hidden="true">»</span>
                    <span class="sr-only">Next</span>
                </a>
            </li>
        @else
            <li class="page-item disabled">
                <a class="page-link rounded-circle" href="#" aria-label="Next">
                    <span aria-hidden="true">»</span>
                    <span class="sr-only">Next</span>
                </a>
            </li>
        @endif
    </ul>
</nav>
<br>
@endsection

@push('script-default')
    <script src="{{ asset('/theme/cuba/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
    {{-- <script src="{{  asset('/js/explorer-card.js?v=') . rand(1,99) }}"></script> --}}
    <script src="{{  asset('/js/explorer-card.js?v=') . time() }}"></script>
@endpush