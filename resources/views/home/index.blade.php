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


                <div class="mb-3 row g-3">
                    <label class="col-sm-3 col-form-label text-sm-end">Bulan</label>
                    <div class="col-xl-5 col-sm-3">
                    <input type="text" id="bulan_tahun" name='bulan_tahun' class="datepicker-here form-control digits" type="text" data-language="en" data-min-view="months" data-view="months" data-date-format="mm-yyyy"  value="{{ date('m-Y') }}" required>   
                    <!-- <input type="text" id="bulan_tahun" name="bulan_tahun" class="form-control digits" value="{{ date('m-Y') }}" required> -->
                    </div>
                    <div class="col-xl-4 col-sm-3">
                        <button id="prosesButton" class="btn btn-primary">Proses</button>
                    </div>
                </div>
                <div class="card-header">
                    <h4 class="mb-0">Chart  IT Hardware</h4>
                </div>
                <div class="card-body mb-0">
                    <div class="row">
                        <div class="col-sm-3">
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
                        <div class="col-sm-3">
                            <div id="barTroubleBulanan" class="apex-charts"></div>
                        </div>
                        <div class="col-sm-3">
                            <canvas id="pieChart" width="400" height="400"></canvas>
                        </div>
                        <div class="col-sm-3">
                            <div id="maintenance" class="apex-charts"></div>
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
                        <div class="col-sm-3">
                            <div id="maintenanceSarpras" class="apex-charts"></div>
                        </div>
                    </div>
              </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Chart ATEM</h4>
                </div>
                <div class="card-body mb-0">
                    <div class="row">
                        <div class="col-sm-4">
                            <div id="barTroubleAtem" class="apex-charts"></div>
                            <table id="tabel-barTroubleAtem" class="table">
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
                            <div id="barTroubleBulananAtem" class="apex-charts"></div>
                        </div>
                        <div class="col-sm-4">
                            <canvas id="pieChartAtem" width="400" height="400"></canvas>
                        </div>
                        <div class="col-sm-3">
                            <div id="maintenanceAtem" class="apex-charts"></div>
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

            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Chart  MUTU</h4>
                </div>
                <div class="card-body mb-0">
                    <div class="row">
                        <div class="col-md-12">
                            <div style="height: 350px">
                                <div id="line-penilaian-indikator" class="apex-charts">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>  
            </div>

            <div class="card"> 
                <div class="card-header">
                    <h4 class="mb-0">RATA-RATA PENILAIAN MUTU PER UNIT</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <button class="btn btn-light btn-refresh">Refresh</button>
                            <div class="table-responsive">
                                <table id="tableMain" class="display">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>UNIT</th>
                                            <th>Nama Indikator</th>
                                            <th style="width: 120px;text-align: center;">Nilai</th>
                                            <th>Progress</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>No</th>
                                            <th>UNIT</th>
                                            <th>Nama Indikator</th>
                                            <th>Nilai</th>
                                            <th>Progress</th>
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
        </div>
        <!-- end container-fluid -->
    </div>
    @endsection
    @push('script-default')
  
        <script src="{{ asset('/theme/cuba/assets/js/jquery-3.6.0.min.js') }}"></script>
        <script src="{{ asset('/theme/cuba/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
        <script src="{{ asset('/theme/cuba/assets/js/chart/apexcharts.min.js') }}"></script>
        <script src="{{ asset('/theme/cuba/assets/js/chart/chart.js') }}"></script>

        <script src="{{  asset('/js/coba.js?v=') . rand(1,9) }}"></script>

        
    
    @endpush
       



