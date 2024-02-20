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

                <!-- <div class="col-sm-6 col-xl-3">
                    <a href="{{ $urlUndangan }}" class="card" data-action-url="bookingrapat/">
                        <div class="card-heading p-2 d-flex align-items-center">
                            <div>
                                <h6 class="font-16">Undangan Rapat</h6>
                            </div>
                            <div class="ml-auto">
                                <svg class="climacon climacon_sun" id="sun" version="1.1" viewBox="15 15 70 70">                        
                                    <clipPath id="sunFillClip">                           
                                        <path d="M0,0v100h100V0H0z M50.001,57.999c-4.417,0-8-3.582-8-7.999c0-4.418,3.582-7.999,8-7.999s7.998,3.581,7.998,7.999C57.999,54.417,54.418,57.999,50.001,57.999z">
                                        </path>                        
                                    </clipPath>                        
                                        <g class="climacon_iconWrap climacon_iconWrap-sun">                           
                                            <g class="climacon_componentWrap climacon_componentWrap-sun">                              
                                                <g class="climacon_componentWrap climacon_componentWrap-sunSpoke">                                 
                                                    <path class="climacon_component climacon_component-stroke climacon_component-stroke_sunSpoke climacon_component-stroke_sunSpoke-east" d="M72.03,51.999h-3.998c-1.105,0-2-0.896-2-1.999s0.895-2,2-2h3.998c1.104,0,2,0.896,2,2S73.136,51.999,72.03,51.999z">
                                                    </path>                                 
                                                    <path class="climacon_component climacon_component-stroke climacon_component-stroke_sunSpoke climacon_component-stroke_sunSpoke-northEast" d="M64.175,38.688c-0.781,0.781-2.049,0.781-2.828,0c-0.781-0.781-0.781-2.047,0-2.828l2.828-2.828c0.779-0.781,2.047-0.781,2.828,0c0.779,0.781,0.779,2.047,0,2.828L64.175,38.688z">
                                                    </path>                                 
                                                    <path class="climacon_component climacon_component-stroke climacon_component-stroke_sunSpoke climacon_component-stroke_sunSpoke-north" d="M50.034,34.002c-1.105,0-2-0.896-2-2v-3.999c0-1.104,0.895-2,2-2c1.104,0,2,0.896,2,2v3.999C52.034,33.106,51.136,34.002,50.034,34.002z">
                                                    </path>                                 
                                                    <path class="climacon_component climacon_component-stroke climacon_component-stroke_sunSpoke climacon_component-stroke_sunSpoke-northWest" d="M35.893,38.688l-2.827-2.828c-0.781-0.781-0.781-2.047,0-2.828c0.78-0.781,2.047-0.781,2.827,0l2.827,2.828c0.781,0.781,0.781,2.047,0,2.828C37.94,39.469,36.674,39.469,35.893,38.688z">
                                                    </path>                                 
                                                    <path class="climacon_component climacon_component-stroke climacon_component-stroke_sunSpoke climacon_component-stroke_sunSpoke-west" d="M34.034,50c0,1.104-0.896,1.999-2,1.999h-4c-1.104,0-1.998-0.896-1.998-1.999s0.896-2,1.998-2h4C33.14,48,34.034,48.896,34.034,50z">
                                                    </path>                                 
                                                    <path class="climacon_component climacon_component-stroke climacon_component-stroke_sunSpoke climacon_component-stroke_sunSpoke-southWest" d="M35.893,61.312c0.781-0.78,2.048-0.78,2.827,0c0.781,0.78,0.781,2.047,0,2.828l-2.827,2.827c-0.78,0.781-2.047,0.781-2.827,0c-0.781-0.78-0.781-2.047,0-2.827L35.893,61.312z">
                                                    </path>                                 
                                                    <path class="climacon_component climacon_component-stroke climacon_component-stroke_sunSpoke climacon_component-stroke_sunSpoke-south" d="M50.034,65.998c1.104,0,2,0.895,2,1.999v4c0,1.104-0.896,2-2,2c-1.105,0-2-0.896-2-2v-4C48.034,66.893,48.929,65.998,50.034,65.998z">                       
                                                    </path>                                 
                                                    <path class="climacon_component climacon_component-stroke climacon_component-stroke_sunSpoke climacon_component-stroke_sunSpoke-southEast" d="M64.175,61.312l2.828,2.828c0.779,0.78,0.779,2.047,0,2.827c-0.781,0.781-2.049,0.781-2.828,0l-2.828-2.827c-0.781-0.781-0.781-2.048,0-2.828C62.126,60.531,63.392,60.531,64.175,61.312z">
                                                    </path>                              
                                                </g>                              
                                            <g class="climacon_componentWrap climacon_componentWrap_sunBody" clip-path="url(#sunFillClip)">                                 
                                            <circle class="climacon_component climacon_component-stroke climacon_component-stroke_sunBody" cx="50.034" cy="50" r="11.999">
                                            </circle>                              
                                        </g>                           
                                                       
                                    
                                </svg>
                            </div>
                            <h3 class="mt-4">{{ $rapat->count() }}</h3>
                        </div>
                    </a>
                </div>
                <div class="col-sm-6 col-xl-3">
                     <a href="{{ $urlPermintaanLog }}" class="card" >
                     <div class="card-heading p-2 d-flex align-items-center">
                            <div>
                                <h6 class="font-10">User</h6>
                            </div>
                            <div class="ml-auto">
                                <i data-feather="user"></i>
                            </div>
                            <h3 class="mt-4">{{ $user->count() }}</h3>
                        </div>
                    </a>
                </div>
                <div class="col-sm-6 col-xl-3">
                     <a href="{{ $urlPermintaanLog }}" class="card" >
                     <div class="card-heading p-2 d-flex align-items-center">
                            <div>
                                <h6 class="font-10">Permintaan Logistik</h5>
                            </div>
                            <div class="ml-auto">
                                             <svg class="climacon climacon_sunriseFill" id="sunriseFill" version="1.1" viewBox="15 15 70 70">                        
                                                <g class="climacon_iconWrap climacon_iconWrap-sunriseFill">                           
                                                    <g class="climacon_componentWrap climacon_componentWrap-sunrise">                              
                                                        <g class="climacon_componentWrap climacon_componentWrap-sunSpoke">                                 
                                                            <path class="climacon_component climacon_component-stroke climacon_component-stroke_sunSpoke climacon_component-stroke_sunSpoke-east" d="M71.997,57.999h-3.998c-1.104,0-2-0.896-2-1.999s0.896-2,2-2h3.998c1.104,0,2,0.896,2,2S73.104,57.999,71.997,57.999z">
                                                            </path>                                 
                                                            <path class="climacon_component climacon_component-stroke climacon_component-stroke_sunSpoke climacon_component-stroke_sunSpoke-east" d="M64.143,44.688c-0.781,0.781-2.05,0.781-2.828,0c-0.781-0.781-0.781-2.047,0-2.828l2.828-2.828c0.778-0.781,2.047-0.781,2.828,0c0.778,0.781,0.778,2.047,0,2.828L64.143,44.688z">

                                                            </path>                                 
                                                            <path class="climacon_component climacon_component-stroke climacon_component-stroke_sunSpoke climacon_component-stroke_sunSpoke-east" d="M50.001,40.002c-1.105,0-2-0.896-2-2v-3.999c0-1.104,0.895-2,2-2c1.104,0,2,0.896,2,2v3.999C52.001,39.106,51.104,40.002,50.001,40.002z"></path>                                 
                                                            <path class="climacon_component climacon_component-stroke climacon_component-stroke_sunSpoke climacon_component-stroke_sunSpoke-east" d="M35.86,44.688l-2.828-2.828c-0.781-0.781-0.781-2.047,0-2.828c0.781-0.781,2.047-0.781,2.828,0l2.828,2.828c0.781,0.781,0.781,2.047,0,2.828C37.907,45.469,36.641,45.469,35.86,44.688z"></path>                                 
                                                            <path class="climacon_component climacon_component-stroke climacon_component-stroke_sunSpoke climacon_component-stroke_sunSpoke-east" d="M34.002,56c0,1.104-0.896,1.999-2,1.999h-4c-1.104,0-1.999-0.896-1.999-1.999s0.896-2,1.999-2h4C33.107,54,34.002,54.896,34.002,56z"></path>                              
                                                        </g>                              
                                                        <g class="climacon_wrapperComponent climacon_wrapperComponent-sunBody">                                 
                                                            <circle class="climacon_component climacon_component-stroke climacon_component-stroke_sunBody" cx="50.001" cy="56" r="11.999">
                                                            </circle>                                 
                                                            <circle class="climacon_component climacon_component-fill climacon_component-fill_sunBody" fill="#FFFFFF" cx="50.001" cy="56" r="7.999">
                                                            </circle>                              
                                                        </g>                              
                                                        <g class="climacon_wrapperComponent climacon_wrapperComponent-arrow">                                 
                                                            <path class="climacon_component climacon_component-stroke climacon_component-stroke_arrow climacon_component-stroke_arrow-up" d="M50.001,63.046c0.552,0,0.999-0.447,0.999-1v-3.827l2.536,2.535c0.39,0.391,1.022,0.391,1.414,0c0.39-0.391,0.39-1.023,0-1.414l-4.242-4.242c-0.391-0.391-1.024-0.391-1.414,0l-4.242,4.242c-0.391,0.391-0.391,1.023,0,1.414c0.391,0.391,1.023,0.391,1.414,0l2.535-2.535v3.827C49.001,62.599,49.448,63.046,50.001,63.046z">

                                                            </path>                              
                                                        </g>                              
                                                        <g class="climacon_wrapperComponent climacon_wrapperComponent-horizonLine">                                 
                                                            <path class="climacon_component climacon_component-stroke climacon_component-stroke_horizonLine" d="M59.999,63.999H40.001c-1.104,0-1.999,0.896-1.999,2s0.896,1.999,1.999,1.999h19.998c1.104,0,2-0.895,2-1.999S61.104,63.999,59.999,63.999z">
                                                        </path>                              
                                                    </g>                           
                                                </g>                        
                                                </g>                     
                                            </svg> 
                                            </div>
                            <h3 class="mt-4">{{ $permintaan->count() }}</h3>
                        </div>
                    </a>
                </div>  

                <div class="col-sm-6 col-xl-3">
                     <a href="{{ $urlrapat }}" class="card" >
                     <div class="card-heading p-2 d-flex align-items-center">
                            <div>
                                <h6 class="font-10">Permintaan Rapat</h6>
                            </div>
                            <div class="ml-auto">
                                     <svg class="climacon climacon_cloudFogMoonAlt" id="cloudFogMoonAlt" version="1.1" viewBox="15 15 70 70">                        
                                        <clipPath id="moonCloudFillClipfill10">                           
                                            <path d="M0,0v100h100V0H0z M60.943,46.641c-4.418,0-7.999-3.582-7.999-7.999c0-3.803,2.655-6.979,6.211-7.792c0.903,4.854,4.726,8.676,9.579,9.58C67.922,43.986,64.745,46.641,60.943,46.641z">

                                            </path>                        
                                        </clipPath>                        
                                        <clipPath id="newMoonCloudFillClip">                           
                                            <path d="M15,15v70h70V15H15z M59.943,65.638c-2.775,0-12.801,0-15.998,0c-8.836,0-15.998-7.162-15.998-15.998c0-8.835,7.162-15.998,15.998-15.998c6.004,0,11.229,3.312,13.965,8.203c0.664-0.113,1.338-0.205,2.033-0.205c6.627,0,11.998,5.373,11.998,12C71.941,60.265,66.57,65.638,59.943,65.638z">

                                            </path>                        
                                        </clipPath>                        
                                        <g class="climacon_iconWrap climacon_iconWrap-cloudFogMoon">                           
                                            <g clip-path="url(#newMoonCloudFillClip)">                              
                                                <g class="climacon_wrapperComponent climacon_wrapperComponent-moon climacon_componentWrap-moon_cloud" clip-path="url(#moonCloudFillClip)">                                 
                                                    <path class="climacon_component climacon_component-stroke climacon_component-stroke_sunBody" d="M61.023,50.641c-6.627,0-11.999-5.372-11.999-11.998c0-6.627,5.372-11.999,11.999-11.999c0.755,0,1.491,0.078,2.207,0.212c-0.132,0.576-0.208,1.173-0.208,1.788c0,4.418,3.582,7.999,8,7.999c0.614,0,1.212-0.076,1.788-0.208c0.133,0.717,0.211,1.452,0.211,2.208C73.021,45.269,67.649,50.641,61.023,50.641z">

                                                    </path>                              
                                                </g>                           
                                            </g>                           
                                            <g class="climacon_wrapperComponent climacon_wrapperComponent-Fog">                              
                                                <path class="climacon_component climacon_component-stroke climacon_component-stroke_fogLine" d="M29.177,55.641c-0.262-0.646-0.473-1.314-0.648-2h43.47c0,0.685-0.069,1.349-0.181,2H29.177z">

                                                </path>                              
                                                <path class="climacon_component climacon_component-stroke climacon_component-stroke_fogLine" d="M36.263,35.643c2.294-1.271,4.93-1.999,7.738-1.999c2.806,0,5.436,0.73,7.728,1.999H36.263z">

                                                </path>                              
                                                <path class="climacon_component climacon_component-stroke climacon_component-stroke_fogLine" d="M28.142,47.642c0.085-0.682,0.218-1.347,0.387-1.999h40.396c0.552,0.613,1.039,1.281,1.455,1.999H28.142z">

                                                </path>                              
                                                <path class="climacon_component climacon_component-stroke climacon_component-stroke_fogLine" d="M29.177,43.643c0.281-0.693,0.613-1.359,0.984-2h27.682c0.04,0.068,0.084,0.135,0.123,0.205c0.664-0.114,1.339-0.205,2.033-0.205c2.451,0,4.729,0.738,6.627,2H29.177z">

                                                </path>                              
                                                <path class="climacon_component climacon_component-stroke climacon_component-stroke_fogLine" d="M31.524,39.643c0.58-0.723,1.225-1.388,1.92-2h21.123c0.689,0.61,1.326,1.28,1.902,2H31.524z">

                                                </path>                              
                                                <path class="climacon_component climacon_component-stroke climacon_component-stroke_fogLine" d="M71.816,51.641H28.142c-0.082-0.656-0.139-1.32-0.139-1.999h43.298C71.527,50.285,71.702,50.953,71.816,51.641z">

                                                </path>                              
                                                <path class="climacon_component climacon_component-stroke climacon_component-stroke_fogLine" d="M71.301,57.641c-0.246,0.699-0.555,1.367-0.921,2H31.524c-0.505-0.629-0.957-1.299-1.363-2H71.301z">
                                                    
                                                </path>                              
                                                <path class="climacon_component climacon_component-stroke climacon_component-stroke_fogLine" d="M33.444,61.641h35.48c-0.68,0.758-1.447,1.435-2.299,2H36.263C35.247,63.078,34.309,62.4,33.444,61.641z">

                                                </path>                           
                                            </g>                        
                                        </g>                     
                                    </svg>
                                </div>
                            <h3 class="mt-4">{{ $permintaanRapat->count() }}</h3>
                        </div>
                    </a>
                </div>                   -->

            </div>
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Chart  IT</h4>
                </div>
                <div class="card-body mb-0">
                    <div class="row">
                        <div class="col-sm-12">
                            <div id="barTrouble" class="apex-charts"></div>
                        </div>
                        <!-- <div class="col-sm-6">
                            <div id="barPengeluaranLogistik" class="apex-charts"></div>
                        </div> -->
                    </div>
              </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Chart  Pengeluaran</h4>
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

