<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Cuba admin is super flexible, powerful, clean &amp; modern responsive bootstrap 5 admin template with unlimited possibilities.">
    <meta name="keywords" content="admin template, Cuba admin template, dashboard template, flat admin template, responsive admin template, web app">
    <meta name="author" content="pixelstrap">
    <link rel="icon" href="{{ asset('/theme/cuba/assets/images/logo/logokshkecil.png') }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset('/theme/cuba/assets/images/logo/logokshkecil.png') }}" type="image/x-icon">
    <title>.: ANTRIAN ADMISI :.</title>
    <!-- Google font-->
    <link href="https://fonts.googleapis.com/css?family=Rubik:400,400i,500,500i,700,700i&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,300i,400,400i,500,500i,700,700i,900&amp;display=swap" rel="stylesheet">

    <link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/font-awesome.css') }}">
    <!-- ico-font-->
    <link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/icofont.css') }}">
    <!-- Themify icon-->
    <link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/themify.css') }}">
    <!-- Flag icon-->
    <link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/flag-icon.css') }}">
    <!-- Feather icon-->
    <link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/feather-icon.css') }}">
    <!-- Plugins css start-->
    <!-- Plugins css Ends-->
    <!-- Bootstrap css-->
    <link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/bootstrap.css') }}">
    <!-- App css-->
    <link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/style.css') }}">
    <link id="color" rel="stylesheet" href="{{ asset('/theme/cuba/assets/css/color-1.css') }}" media="screen">
    <!-- Responsive css-->
    <link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/responsive.css') }}">
  </head>
  <body>
    <!-- tap on top starts-->
    <div class="tap-top"><i data-feather="chevrons-up"></i></div>
    <!-- tap on tap ends-->
    
    <!-- Container-fluid starts-->
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h2 class="font-info"><center><strong>ANTRIAN LOKET ADMISI KSH III SEMARANG</strong></center></h2>
                    </div> 
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-3">
                <div class="card">
                    <div class="card-header">
                        <h5 class="font-secondary"><center><strong>LOKET 1</strong></center></h5>
                    </div>
                    <div class="card-body">
                        <h1><center>{{!empty($dataloket->panggil1) ? $dataloket->panggil1 : 0}}</center></h1>
                    </div>
                    <div class="card-footer">
                        @php
                            $sisa = $dataloket->loket1 - $dataloket->panggil1;
                        @endphp
                        <h4><center>SISA KUOTA LOKET 1 : {{$sisa}}</center></h4>
                    </div> 
                </div>
            </div>
            <div class="col-sm-3">
                <div class="card">
                    <div class="card-header">
                        <h5 class="font-secondary"><center><strong>LOKET 2</strong></center></h5>
                    </div>
                    <div class="card-body">
                        <h1><center>0</center></h1>
                    </div>
                    <div class="card-footer">
                        <h4><center>SISA KUOTA LOKET 2 : 0</center></h4>
                    </div>   
                </div>
            </div>
            <div class="col-sm-3">
                <div class="card">
                    <div class="card-header">
                        <h5 class="font-secondary"><center><strong>LOKET 3</strong></center></h5>
                    </div>
                    <div class="card-body">
                        <h1><center>0</center></h1>
                    </div>
                    <div class="card-footer">
                        <h4><center>SISA KUOTA LOKET 3 : 0</center></h4>
                    </div>   
                </div>
            </div>
            <div class="col-sm-3">
                <div class="card">
                    <div class="card-header">
                        <h5 class="font-secondary"><center><strong>LOKET 4</strong></center></h5>
                    </div>
                    <div class="card-body">
                        <h1><center>0</center></h1>
                    </div>
                    <div class="card-footer">
                        <h4><center>SISA KUOTA LOKET 4 : 0</center></h4>
                    </div>   
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-3">
                <div class="card">
                    <div class="card-header">
                        <h5 class="font-secondary"><center><strong>LOKET 5</strong></center></h5>
                    </div>
                    <div class="card-body">
                        <h1><center>0</center></h1>
                    </div>
                    <div class="card-footer">
                        <h4><center>SISA KUOTA LOKET 5 : 0</center></h4>
                    </div>   
                </div>
            </div>
            <div class="col-sm-3">
                <div class="card">
                    <div class="card-header">
                        <h5 class="font-secondary"><center><strong>LOKET 6</strong></center></h5>
                    </div>
                    <div class="card-body">
                        <h1><center>0</center></h1>
                    </div>
                    <div class="card-footer">
                        <h4><center>SISA KUOTA LOKET 6 : 0</center></h4>
                    </div>   
                </div>
            </div>
            <div class="col-sm-3">
                <div class="card">
                    <div class="card-header">
                        <h5 class="font-secondary"><center><strong>LOKET 7</strong></center></h5>
                    </div>
                    <div class="card-body">
                        <h1><center>0</center></h1>
                    </div>
                    <div class="card-footer">
                        <h4><center>SISA KUOTA LOKET 7 : 0</center></h4>
                    </div>   
                </div>
            </div>
            <div class="col-sm-3">
                <div class="card">
                    <div class="card-header">
                        <h5 class="font-secondary"><center><strong>LOKET 8</strong></center></h5>
                    </div>
                    <div class="card-body">
                        <h1><center>0</center></h1>
                    </div>
                    <div class="card-footer">
                        <h4><center>SISA KUOTA LOKET 8 : 0</center></h4>
                    </div>   
                </div>
            </div>
        </div>
    </div>
    <!-- Container-fluid Ends-->

    <footer >
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 footer-copyright text-center">
                    <p class="mb-0">Copyright 2023 © IT KSH 3 Semarang </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- latest jquery-->
    <script src="{{  asset('/theme/cuba/assets/js/jquery-3.5.1.min.js') }}"></script>
    <!-- Bootstrap js-->
    <script src="{{  asset('/theme/cuba/assets/js/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <!-- feather icon js-->
    <script src="{{  asset('/theme/cuba/assets/js/icons/feather-icon/feather.min.js') }}"></script>
    <script src="{{  asset('/theme/cuba/assets/js/icons/feather-icon/feather-icon.js') }}"></script>
    <!-- scrollbar js-->
    <script src="{{  asset('/theme/cuba/assets/js/scrollbar/simplebar.js') }} "></script>
    <script src="{{  asset('/theme/cuba/assets/js/scrollbar/custom.js') }} "></script>
    <!-- Sidebar jquery-->
    <script src="{{  asset('/theme/cuba/assets/js/config.js') }}"></script>
    <!-- Plugins JS start-->
    <script src="{{  asset('/theme/cuba/assets/js/sidebar-menu.js') }} "></script>
    <script src="{{  asset('/theme/cuba/assets/js/photoswipe/photoswipe.min.js') }} "></script>
    <script src="{{  asset('/theme/cuba/assets/js/photoswipe/photoswipe-ui-default.min.js') }} a"></script>
    <script src="{{  asset('/theme/cuba/assets/js/photoswipe/photoswipe.js') }} "></script>
    <script src="{{  asset('/theme/cuba/assets/js/tooltip-init.js') }} "></script>
    <!-- Plugins JS Ends-->
    <!-- Theme js-->
    <script src="{{  asset('/theme/cuba/assets/js/script.js') }}"></script>
    <script src="{{  asset('/theme/cuba/assets/js/theme-customizer/customizer.js') }}"></script>
    <!-- login js-->
    <!-- Plugin used-->
  </body>
</html>