

<!-- <style>
    @media (min-width: 768px) { 
        #qr-reader{
            width: 500px;
            align-items: center;
        }
     }
</style> -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card absen-container">
                    <div id="result"></div>                       
                            <div class="card-body card-body-scan">
                                <h4 class="card-title font-16 mt-0">Scan Here!</h4>
                                <div id="preview" style="width: 100%; margin: auto;" class="text-center"></div>
                            </div>                            
                            <script defer src="{{ asset('/plugins/html5-qrcode/html5-qrcode.min.js') }}"></script>
                            <script defer src="{{ asset('/js/rapat-scan-undangan.js?v=' . rand(1,100)) }}"></script>
                              
                </div>
            </div>
        </div>
    
