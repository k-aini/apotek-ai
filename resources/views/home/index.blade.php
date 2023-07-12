@extends('layouts.main')

@push('style-default')
@endpush

@section('content')
<div class="wrapper">
        <div class="container-fluid">
            <div class="row">

                <div class="col-sm-6 col-xl-3"> 
                    <div class="card">
                        <div class="card-heading p-4">
                            <div class="mini-stat-icon float-right">
                                <i class="mdi mdi-account-supervisor-outline bg-primary  text-white"></i>
                            </div>
                            <div>
                                <h5 class="font-16">Rapat</h5>
                            </div>
                            <h3 class="mt-4">{{ $rapat->count() }}</h3>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-3">
                    <div class="card">
                        <div class="card-heading p-4">
                            <div class="mini-stat-icon float-right">
                                <i class="mdi mdi-google-classroom bg-success text-white"></i>
                            </div>
                            <div>
                                <h5 class="font-16">User</h5>
                            </div>
                            <h3 class="mt-4">{{ $user->count() }}</h3>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-3">
                    <div class="card">
                        <div class="card-heading p-4">
                            <div class="mini-stat-icon float-right">
                                <i class="mdi mdi-clipboard-multiple-outline bg-warning text-white"></i>
                            </div>
                            <div>
                                <h5 class="font-16">Events</h5>
                            </div>
                            
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-3">
                    <div class="card">
                        <div class="card-heading p-4">
                            <div class="mini-stat-icon float-right">
                                <i class="mdi mdi-account-tie-outline bg-danger text-white"></i>
                            </div>
                            <div>
                                <h5 class="font-16">Admins</h5>
                            </div>
                            
                        </div>
                    </div>
                </div>

            </div>

        </div>
        <!-- end container-fluid -->
    </div>


<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/export-data.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>

@endsection

