@extends('layouts.main')

@push('style-default')
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
@endpush

@section('content')
<script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>
<div class="row">
    <div class="col-sm-12 col-xxl-12 box-col-12">
        <div class="card">
            <div class="card-header">
                <ul class="nav nav-pills" id="pills-icontab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="pills-kunjungan-tab" data-bs-toggle="pill" href="#pills-kunjungan" role="tab" aria-controls="pills-kunjungan" aria-selected="true">
                            <i class="icofont icofont-bubble-down"></i> KUNJUNGAN LABORATORIUM
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="pills-waktutunggu-tab" data-bs-toggle="pill" href="#pills-waktutunggu" role="tab" aria-controls="pills-waktutunggu" aria-selected="false">
                            <i class="icofont icofont-clock-time"></i> Waktu Tunggu
                        </a>
                    </li>
                </ul>
            </div>

            <div class="card-body megaoptions-border-space-sm">
                <div class="tab-content" id="pills-icontabContent">

                    {{-- TAB 1: KUNJUNGAN LABORATORIUM --}}
                    <div class="tab-pane fade show active" id="pills-kunjungan" role="tabpanel" aria-labelledby="pills-kunjungan-tab">
                        <button class="btn btn-pill btn-outline-info mb-3" data-bs-toggle="modal" data-title="Cetak Data GDT Billing" data-post-id="" data-action-url="rptlab/formCetakGDT" data-bs-target="#form-modal">
                            Cetak GDT
                        </button>
                        <form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET" action="{{url('rptlab/printData')}}">
                            <div class="row justify-content-center">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label>Filter Tanggal</label>
                                        <div class="input-group mb-3">
                                            <input class="form-control calendar" type="text" name="tgl_mulai" id="tgl_mulai" value="{{date('d-m-Y')}}" required>
                                            <span class="input-group-text">S/D</span>
                                            <input class="form-control calendar" type="text" name="tgl_selesai" id="tgl_selesai" value="{{date('d-m-Y')}}" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="form-label">Filter Asal</label>
                                        <select class="form-control mb-3" name="filter_from" id="filter_from">
                                            <option value="1" selected>Semua</option>
                                            <option value="2">RJ</option>
                                            <option value="3">RI</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-4"></div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <div class="input-group mb-3">
                                            <button type="button" class="btn btn-light btn-preview">Preview</button>
                                            <button type="submit" class="btn btn-danger btn-print-inOut">Cetak PDF</button>
                                            <button type="button" class="btn btn-success" onclick="exportData('xlsx', $('#tgl_mulai').val())">Cetak Excel</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4"></div>
                                <div class="col-sm-12 mt-5 preview-data table-responsive" id="preview-data"></div>
                            </div>
                        </form>
                    </div>

                    {{-- TAB 2: WAKTU TUNGGU --}}
                    <div class="tab-pane fade" id="pills-waktutunggu" role="tabpanel" aria-labelledby="pills-waktutunggu-tab">
                        <form id="form_waktutunggu" autocomplete="off">
                            <div class="row justify-content-center">
                                <div class="col-sm-5">
                                    <div class="form-group">
                                        <label>Filter Tanggal</label>
                                        <div class="input-group mb-3">
                                            <input class="form-control calendar" type="text" name="tgl_mulai_wt" id="tgl_mulai_wt" value="{{date('d-m-Y')}}" required>
                                            <span class="input-group-text">S/D</span>
                                            <input class="form-control calendar" type="text" name="tgl_selesai_wt" id="tgl_selesai_wt" value="{{date('d-m-Y')}}" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label class="form-label">Filter Asal</label>
                                        <select class="form-control mb-3" id="filter_asal_wt">
                                            <option value="0">Semua</option>
                                            <option value="rj">RJ - Rawat Jalan</option>
                                            <option value="ri">RI - Rawat Inap</option>
                                            <option value="bpl">BPL - Lab Only</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-4"></div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <div class="input-group mb-3">
                                            <button type="button" class="btn btn-light btn-preview-waktutunggu">Preview</button>
                                            <button type="button" class="btn btn-success" onclick="exportDataWaktuTunggu('xlsx')">Cetak Excel</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4"></div>
                                <div class="col-sm-12 mt-5 preview-data-waktutunggu table-responsive" id="preview-data-waktutunggu"></div>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script-default')
<script src="{{ asset('/theme/cuba/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{  asset('/js/rptlaborat.js?v=' . time()) }}"></script>
@endpush
