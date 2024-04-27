@extends('layouts.main')

@push('style-default')
@endpush

@section('content')

<div class="wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12 col-xl-12">
                    <a href="{{ $urlUndangan }}"  data-action-url="bookingrapat/">
                        <button type="button" class="btn btn-pill btn-primary btn-air-primary btn-primary-gradien">Undangan Rapat <h5 class="mt-2">{{ $rapat->count() }}</h5></button>
                    </a>
                    <a href="{{ $urlPermintaanLog }}" >
                        <button type="button" class="btn btn-pill btn-secondary btn-air-secondary btn-secondary-gradien">Permintaan Logistik <h5 class="mt-2">{{ $permintaan->count() }}</h5></button>
                    </a>
                    <a href="{{ $urlrapat }}"  >
                        <button type="button" class="btn btn-pill btn-success btn-air-success btn-success-gradien">Permintaan Rapat <h5 class="mt-2">{{ $permintaanRapat->count() }}</h5></button>
                    </a>
                    <a href="{{ $urlPenerimaanGizi }}"  >    
                        <button type="button" class="btn btn-pill btn-info btn-air-info btn-info-gradien">Penerimaan Gizi <h5 class="mt-2">{{ $penerimaangizi->count() }}</h5></button>
                    </a>
                        <button type="button" class="btn btn-pill btn-warning btn-air-warning btn-warning-gradien">TETAP SENYUM <h5 class="mt-2"><i class="icofont icofont-emo-simple-smile"></i></h5></button>
                        <!-- <button type="button" class="btn btn-pill btn-danger btn-air-danger btn-danger-gradien"><h5 class="mt-2"></h5></button> -->
                </div>


            </div>
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Chart  IT Hardware</h4>
                </div>
                <div class="card-body mb-0">
                    <div class="row">
                        <div class="col-sm-4">
                            <div id="barTrouble" class="apex-charts"></div>
                            <table id="tabel-barTrouble" class="table">
                                <thead>
                                    <tr>
                                        <th scope="col">Nama Barang</th>
                                        <th scope="col">Unit</th>
                                        <th scope="col">Tindakan</th>
                                        <th scope="col">Penyebab</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>

                        </div>
                        <div class="col-sm-4">
                            <div id="barTroubleBulanan" class="apex-charts"></div>
                        </div>
                        <div class="col-sm-4">
                            <canvas id="pieChart" width="400" height="400"></canvas>
                        </div>
                    </div>
              </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Chart  IT Software</h4>
                </div>
                <div class="card-body mb-0">
                    <div class="row">
                        <div class="col-sm-4">
                            <div id="barTroubleData" class="apex-charts"></div>
                            <table id="tabel-barTrouble-Data" class="table">
                                <thead>
                                    <tr>
                                        <th scope="col">Nama Barang</th>
                                        <th scope="col">Unit</th>
                                        <th scope="col">Tindakan</th>
                                        <th scope="col">Penyebab</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>

                        </div>
                        <div class="col-sm-4">
                            <div id="barTroubleBulananData" class="apex-charts"></div>
                        </div>
                        <div class="col-sm-4">
                            <canvas id="pieChartData" width="400" height="400"></canvas>
                        </div>
                    </div>
              </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Chart Sarpras</h4>
                </div>
                <div class="card-body mb-0">
                    <div class="row">
                        <div class="col-sm-4">
                            <div id="barTroubleSarpras" class="apex-charts"></div>
                            <table id="tabel-barTroubleSarpras" class="table">
                                <thead>
                                    <tr>
                                        <th scope="col">Nama Barang</th>
                                        <th scope="col">Unit</th>
                                        <th scope="col">Tindakan</th>
                                        <th scope="col">Penyebab</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>

                        </div>
                        <div class="col-sm-4">
                            <div id="barTroubleBulananSarpras" class="apex-charts"></div>
                        </div>
                        <div class="col-sm-4">
                            <canvas id="pieChartSarpras" width="400" height="400"></canvas>
                        </div>
                    </div>
              </div>
            </div>
            

            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Chart  Sosial</h4>
                </div>
                <div class="card-body mb-0">
                    <div class="row">
                        <div class="col-sm-6">
                            <div id="barSosial" class="apex-charts"></div>
                        </div>
                        <div class="col-sm-6">
                            <div id="barSaldoSosial" class="apex-charts"></div>
                        </div>
                    </div>
                </div>  
            </div>

            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Chart  Aset Logistik</h4>
                </div>
                <div class="card-body mb-0">
                    <div class="row">
                        <div class="col-sm-6">
                            <div id="barPengeluaran" class="apex-charts"></div>
                        </div>
                        <div class="col-sm-6">
                            <div id="barPengeluaranLogistik" class="apex-charts"></div>
                        </div>
                    </div>
                </div>  
            </div>

            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Chart  Gizi</h4>
                </div>
                <div class="card-body mb-0">
                    <div class="row">
                        <div class="col-sm-6">
                            <div id="barGiziPembelian" class="apex-charts"></div>
                        </div>
                        <div class="col-sm-6">
                            <div id="barGiziKs" class="apex-charts"></div>
                        </div>
                    </div>
                </div>  
            </div>
        </div>
        <!-- end container-fluid -->
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.28.3/dist/apexcharts.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


<script src="{{  asset('/js/coba.js?v=') . rand(1,9) }}"></script>

@endsection

