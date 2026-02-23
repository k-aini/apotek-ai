
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
	
        
                <div class="tab-content" id="pills-icontabContent">                       
                    <div class="row">
                            <input type="hidden" name="tindakan_nama" id="tindakan_nama" value="{{$nama}}"> 
                                
                                    <form name="form_add_apd" enctype="multipart/form-data" id="form_add_apd" autocomplete="off" method="POST" action="{{$url}}">                                      
                                            @csrf
                                        <div class="card">
                                            <div class="col-sm-12">
                                                <div class="mb-3">
                                                    <label class="form-label">Unit<small>(wajib)</small></label>
                                                    @if (Auth::user()->unit == 1||Auth::user()->unit == 70)
                                                        <select class="form-control" name="unit" id="unit">
                                                            <option value="">-- Pilih Unit --</option>
                                                            @foreach($unit as $val)
                                                                <option id="option-{{ $val->id }}" value="{{ $val->id }}" {{ isset($data['unit_id']) && $data['unit_id'] == $val->id ? 'selected' : '' }}>{{ $val->nama }}</option>
                                                            @endforeach
                                                        </select>
                                                    @else
                                                        <input type="text" class="form-control" id="unit_id_sejam_display" value="{{ Auth::user()->unit_name }}" readonly required />
                                                        <input type="hidden" name="unit" id="unit" value="{{ Auth::user()->unit }}" />
                                                    @endif

                                                </div>

                                            </div>    
                                            <div class="col-sm-12">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Tanggal</label>
                                                    <select class="form-control" name="tanggal" id="tanggal" required>
                                                        @php
                                                            $today = date('d-m-Y');
                                                            $yesterday = date('d-m-Y', strtotime('-1 day'));
                                                            $twoDaysAgo = date('d-m-Y', strtotime('-2 days'));
                                                        @endphp
                                                        <option value="{{ $today }}">{{ $today }} (Hari Ini)</option>
                                                        <option value="{{ $yesterday }}">{{ $yesterday }} (Kemarin)</option>
                                                        <option value="{{ $twoDaysAgo }}">{{ $twoDaysAgo }} (Dua Hari yang Lalu)</option>
                                                    </select>
                                                </div> 
                                            </div>     
                                                <div class="col-sm-12">
                                                    <div class="form-group mb-3">
                                                        <label class="form-label">Waktu</label> 
                                                        <input type="time" class="form-control time" name="waktu" id="waktu"  required />
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="form-group mb-3">
                                                        <label class="form-label">Petugas</label>
                                                        <select name="petugas" id="petugas" name="petugas" class="form-select " required></select>
                                                    </div>
                                                </div>  
                                                <div class="col-sm-12">
                                                    <div class="form-group mb-3">
                                                        <label class="form-label">Dokter/Parmed</label>
                                                        <input  class="form-control" type="text" name="jabatan" id="jabatan" value="{{ isset($data['jabatan']) ? $data['jabatan'] : '' }}" readonly required>
                                                        <input  class="form-control" type="hidden" name="jabatan_id" id="jabatan_id" value="{{ isset($data['jabatan_id']) ? $data['jabatan_id'] : '' }}" readonly>
                                                    </div>
                                                </div>  
                                                <div class="mb-12">
                                                    <label for="image" class="form-label">Foto <small style="color: red;">*jika ada</small></label>
                                                    <input class="form-control @error('image') is-invalid @enderror" type="file" id="image" name="image" onchange="previewImage(this)">
                                                    @error('image')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                    @enderror
                                                </div>

                                                <div class="col-sm-12">
                                                    <img id="image-preview2" src="" alt="Preview Image" style="height: 5cm; width: 5cm; display: none;">
                                                </div> 
                                                <div class="col-sm-12">
                                                    <div class="form-group mb-3">
                                                        <label class="form-label">Keterangan</label>
                                                        <textarea rows="3" class="form-control" name="keterangan" id="keterangan">{{ isset($data['keterangan']) ? $data['keterangan'] : '' }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="table-responsive mt-3">
                                                    <table id="table_id" class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
                                                        <tr bgcolor='#808080'>
                                                            <td style="width: 40px;">No.</td>
                                                            <td style="width: 150px;">Jenis </td>
                                                            <td style="width: 150px;">Detail </td>
                                                            <td style="width: 100px;">Status</td>
                                                            <td style="display: none;">jenis_id</td> 
                                                            <td style="display: none;">jenis_sub_id</td>   
                                                        </tr>
                                                        @php
                                                            $no = 1;
                                                        @endphp
                                                        @if(count($data) > 0)
                                                            @foreach($data as $key => $val)
                                                                @if($val->jenis) 
                                                                    <tr>
                                                                        <td style="text-align: center;">{{$no}}</td>
                                                                        <td style="text-align: center;">{{ $val->jenis->nama }}</td>
                                                                        <td style="text-align: center;">{{ $val->jenis_nama_sub }}</td>
                                                                        <td style="text-align: center;">
                                                                            <select name="status[{{$val->id}}]" class="form-control">
                                                                                <option value="100">Iya</option>
                                                                                <option value="0">Tidak</option>
                                                                            </select>
                                                                        </td>  
                                                                        <td style="display: none;">{{ $val->jenis->id }}</td>
                                                                        <td style="display: none;">{{ $val->jenis_id_sub }}</td>   
                                                                    </tr>
                                                                    @php
                                                                        $no++;
                                                                    @endphp
                                                                @endif
                                                            @endforeach
                                                        @else
                                                            <tr>
                                                                <td style="text-align: center;" colspan="7">Tidak Ada Data</td>    
                                                            </tr>
                                                        @endif
                                                    </table>

                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="form-group right">
                                                        <button type="submit" class="btn btn-primary btn-sm btn-submit">
                                                            Simpan
                                                        </button>
                                                        <a href="{{url('ppi')}}" class="btn btn-light btn-sm">
                                                            Reset
                                                        </a>
                                                    </div>
                                                </div>
                                        </div>
                                    </form>
                                
                            </div>     
                    </div> 
                </div>  
                   
     



<script src="{{  asset('/js/apexcharts.min.js')}}"></script>
<script src="{{ asset('/theme/cuba/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{  asset('/js/ppi-formSejam.js?v='.rand(1,9)) }}"></script>
