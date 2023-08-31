@extends('layouts.main')

@push('style-default')
@endpush

@section('content')

<div class="wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6 col-xl-3"> 
                    <a href="{{ $urlUndangan }}" class="card" data-action-url="bookingrapat/">
                        <div class="card-heading p-2">
                            <div class="mini-stat-icon float-right">
                                <i class="mdi mdi-account-supervisor-outline bg-primary  text-white"></i>
                            </div>
                            <div>
                                <h6 class="font-16">Undangan Rapat</h5>
                            </div>
                            <h3 class="mt-4">{{ $rapat->count() }}</h3>
                        </div>
                    </a>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card">
                        <div class="card-heading p-2">
                            <div class="mini-stat-icon float-right"> 
                                <i class=" bg-success "></i>
                            </div>
                            <div>
                                <h6 class="font-16">User</h5>
                            </div>
                            <h3 class="mt-4">{{ $user->count() }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                     <a href="{{ $urlPermintaanLog }}" class="card" >
                        <div class="card-heading p-2">
                            <div class="mini-stat-icon float-right">
                                <i class="bi bi-people-fill bg-warning text-white"></i>
                            </div>
                            <div>
                                <h6 class="font-10">Permintaan Logistik</h5>
                            </div>
                            <h3 class="mt-4">{{ $permintaan->count() }}</h3>
                        </div>
                    </a>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <!-- <div class="card"> -->
                    <a href="{{ $urlrapat }}" class="card" data-action-url="bookingrapat/">
                        <div class="card-heading p-2">
                            <div class="mini-stat-icon float-right">
                                <i class="mdi mdi-account-tie-outline bg-danger text-white"></i>
                            </div>
                            <div>
                                <h6 >Permintaan Rapat</h5>
                            </div>
                            <h3 class="mt-4">{{ $permintaanRapat->count() }}</h3>
                        </div>
                    <!-- </div> -->
                    </a>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Chart Per Pengeluaran</h4>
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
        </div>
        <!-- end container-fluid -->
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.28.3/dist/apexcharts.min.js"></script>


<script src="{{  asset('/js/coba.js?v=') . rand(1,9) }}"></script>

@endsection

