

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
                    @if ($data->izinkan === null)

                        @if ($data->absen_masuk === null)
                        
                            <div class="card-body card-body-scan">
                                <h4 class="card-title font-16 mt-0">Scan Here!</h4>
                                <div id="preview" style="width: 100%; margin: auto;" class="text-center"></div>
                            </div>
                            
                            <script defer src="{{ asset('/plugins/html5-qrcode/html5-qrcode.min.js') }}"></script>
                            <script defer src="{{ asset('/js/absen-scan.js?v=' . rand(1,100)) }}"></script>
                            
                        @else
                            <div class="card-body">
                                <h4 class="card-title font-16 mt-0">Detail</h4>
                                <div class="table-responsive">
                                    <table class="table table-bordered text-nowrap">
                                        <thead>
                                            <tr>
                                                <th>Waktu Absen Masuk</th>
                                                <th>Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>jam {{$data->absen_masuk}}</td>
                                                <td>
                                                    {!! ($data->telat == 1) ? '<span class="badge badge-danger">Terlambat</span>' : '<span class="badge badge-primary">Sukses</span>' !!}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <a href="{{ url('/absen/') }}" class="btn btn-danger">kembali</a>
                            </div>
                        @endif
                    
                    @else
                       <div class="card-body">
                            <h4 class="card-title font-16 mt-0">Detail</h4>
                            <div class="table-responsive">
                                <table class="table table-bordered text-nowrap">
                                    <thead>
                                        <tr>
                                            <th>Waktu Absen</th>
                                            <th>Keterangan</th>
                                            @if ($data->izinkan == 2)
                                            <th>Alasan</th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if ($data->izinkan == 0)
                                            <tr align="center">
                                                <td>Izin</td>
                                                <td>
                                                    <span class="badge badge-warning">PENDING</span>
                                                </td>
                                            </tr>
                                        @endif
                                        @if ($data->izinkan == 1)
                                            <tr align="center">
                                                <td>Izin</td>
                                                <td>
                                                    <span class="badge badge-warning">Di izinkan</span>
                                                </td>
                                            </tr>
                                        @endif
                                        @if ($data->izinkan == 2)
                                            <tr align="center">
                                                <td>Izin</td>
                                                <td>
                                                    <span class="badge badge-danger">Izin Di Tolak</span>
                                                </td>
                                                <td>{{$data->alasan}}</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close">
                                Tutup
                            </button>
                            
                        </div>
                    @endif
                </div>
            </div>
        </div>
    
