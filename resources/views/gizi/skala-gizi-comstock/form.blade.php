<style>
  table {
    border-collapse: collapse;
    width: 100%;
  }

  table, th, td {
    border: 1px solid black;
  }
</style>

<form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}">
    @csrf

    <div class="row">
    <input type="text" class="form-control" name="id_asal" id="id_asal" value="{{ isset($data['kd_asal']) ? $data['kd_asal'] : '' }}" readonly />
            <div class="col-sm-6">
                <div class="form-group mb-3">
                    <label class="form-label">Nama Pasien </label>
                    <input type="text" class="form-control" name="nama" id="nama" value="{{ isset($data['pasien']) ? $data['pasien'] : '' }}" readonly />
                </div>
            </div>


            
            <div class="col-sm-6">
                <div class="form-group mb-3">
                    <label class="form-label">No.Rekammedik </label>
                    <input type="text" class="form-control" name="nama" id="nama" value="{{ isset($data['kd_pasien']) ? $data['kd_pasien'] : '' }}" readonly />
                </div>
            </div>

            
            <div class="col-sm-4">
                <div class="form-group mb-3">
                    <label class="form-label">Jenis Kelamin </label>
                    <input type="text" class="form-control" name="nama" id="nama" value="{{ isset($data['jenis_kelamin']) ? $data['jenis_kelamin'] : '' }}" readonly />
                </div>
            </div>

            <div class="col-sm-4">
                <div class="form-group mb-3">
                    <label class="form-label">Tanggal Lahir </label>
                    <input type="text" class="form-control" name="nama" id="nama" value="{{ isset( $data['tgl_lahir']) ? $data['tgl_lahir'] : '' }}" readonly />
                </div>
            </div>

            <div class="col-sm-4">
                <div class="form-group mb-3">
                    <label class="form-label">Jenis Diet</label>
                    <input type="text" class="form-control" name="bentuk_diet" id="bentuk_diet" value="{{ isset( $data['bentuk_diet']) ? $data['bentuk_diet'] : '' }}" readonly />
                </div>
            </div>
        </div>
        <div class="row">

        <br/>
        
        @if(isset($data['bentuk_diet']) && $data['bentuk_diet'] == 'Cair Susu')
            <table width="100%" border="1" id="table2">
                <tbody>
                    <tr>
                    <td rowspan="2" style="text-align: center">Waktu Makan</td>
                    <td rowspan="2" style="text-align: center">Jenis Makanan</td>
                    <td colspan="6" style="text-align: center"><strong>Sisa Makan</strong></td>
                    </tr>
                    
                    <tr>
                    <td style="text-align: center"><img src="{{ asset('storage/gizi/0.jpg') }}" 
                        border="0" class="img-rounded" style="width: 40%;" alt="Image" /></td>

                    <td style="text-align: center"><img src="{{ asset('storage/gizi/25.jpg') }}" 
                        border="0" class="img-rounded" style="width: 40%;" alt="Image" /></td>
                    <td style="text-align: center"><img src="{{ asset('storage/gizi/50.jpg') }}" 
                        border="0" class="img-rounded" style="width: 40%;" alt="Image" /></td>
                    <td style="text-align: center"><img src="{{ asset('storage/gizi/75.jpg') }}" 
                        border="0" class="img-rounded" style="width: 40%;" alt="Image" /></td>
                    <td style="text-align: center"><img src="{{ asset('storage/gizi/95.jpg') }}" 
                        border="0" class="img-rounded" style="width: 40%;" alt="Image" /></td>
                    <td style="text-align: center"><img src="{{ asset('storage/gizi/100.jpg') }}" 
                        border="0" class="img-rounded" style="width: 40%;" alt="Image" /></td>
                    </tr>
                    <tr>
                        <td rowspan="1" style="text-align: center">{{$data->waktu_makan}}</td>
                        <td>Susu</td>
                        <td style="text-align: center"><input class="form-check-input" id="susu_0" type="radio" name="susu" value="0" checked  required>0%</td>
                        <td style="text-align: center"><input class="form-check-input" id="susu_25" type="radio" name="susu" value="25" required>25%</td>
                        <td style="text-align: center"><input class="form-check-input" id="susu_50" type="radio" name="susu" value="50" required>50%</td>
                        <td style="text-align: center"><input class="form-check-input" id="susu_75" type="radio" name="susu" value="75" required>75%</td>
                        <td style="text-align: center"><input class="form-check-input" id="susu_95" type="radio" name="susu" value="95" required>95%</td>
                        <td style="text-align: center"><input class="form-check-input" id="susu_100" type="radio" name="susu" value="100" required>100%</td>
                    </tr>
                    
                </tbody>
            </table>
            @elseif(isset($data['bentuk_diet']) && $data['bentuk_diet'] == 'MP-ASI')
            <table width="100%" border="1" id="table3">
                <tbody>
                    <tr>
                    <td rowspan="2" style="text-align: center">Waktu Makan</td>
                    <td rowspan="2" style="text-align: center">Jenis Makanan</td>
                    <td colspan="6" style="text-align: center"><strong>Sisa Makan</strong></td>
                    </tr>
                    
                    <tr>
                    <td style="text-align: center"><img src="{{ asset('storage/gizi/0.jpg') }}" 
                        border="0" class="img-rounded" style="width: 40%;" alt="Image" /></td>

                    <td style="text-align: center"><img src="{{ asset('storage/gizi/25.jpg') }}" 
                        border="0" class="img-rounded" style="width: 40%;" alt="Image" /></td>
                    <td style="text-align: center"><img src="{{ asset('storage/gizi/50.jpg') }}" 
                        border="0" class="img-rounded" style="width: 40%;" alt="Image" /></td>
                    <td style="text-align: center"><img src="{{ asset('storage/gizi/75.jpg') }}" 
                        border="0" class="img-rounded" style="width: 40%;" alt="Image" /></td>
                    <td style="text-align: center"><img src="{{ asset('storage/gizi/95.jpg') }}" 
                        border="0" class="img-rounded" style="width: 40%;" alt="Image" /></td>
                    <td style="text-align: center"><img src="{{ asset('storage/gizi/100.jpg') }}" 
                        border="0" class="img-rounded" style="width: 40%;" alt="Image" /></td>
                    </tr>
                    <tr>
                        <td rowspan="1" style="text-align: center">{{$data->waktu_makan}}</td>
                        <td>MP-ASI</td>
                        <td style="text-align: center"><input class="form-check-input" id="mpasi_0" type="radio" name="mpasi" value="0" checked  required>0%</td>
                        <td style="text-align: center"><input class="form-check-input" id="mpasi_25" type="radio" name="mpasi" value="25" required>25%</td>
                        <td style="text-align: center"><input class="form-check-input" id="mpasi_50" type="radio" name="mpasi" value="50" required>50%</td>
                        <td style="text-align: center"><input class="form-check-input" id="mpasi_75" type="radio" name="mpasi" value="75" required>75%</td>
                        <td style="text-align: center"><input class="form-check-input" id="mpasi_95" type="radio" name="mpasi" value="95" required>95%</td>
                        <td style="text-align: center"><input class="form-check-input" id="mpasi_100" type="radio" name="mpasi" value="100" required>100%</td>
                    </tr>
                    
                </tbody>
            </table>
        @else
            <table width="100%" border="1" id="table1">
                <tbody>
                    <tr>
                    <td rowspan="2" style="text-align: center">Waktu Makan</td>
                    <td rowspan="2" style="text-align: center">Jenis Makanan</td>
                    <td colspan="6" style="text-align: center"><strong>Sisa Makan</strong></td>
                    </tr>
                    
                    <tr>
                    <td style="text-align: center"><img src="{{ asset('storage/gizi/0.jpg') }}" 
                        border="0" class="img-rounded" style="width: 40%;" alt="Image" /></td>

                    <td style="text-align: center"><img src="{{ asset('storage/gizi/25.jpg') }}" 
                        border="0" class="img-rounded" style="width: 40%;" alt="Image" /></td>
                    <td style="text-align: center"><img src="{{ asset('storage/gizi/50.jpg') }}" 
                        border="0" class="img-rounded" style="width: 40%;" alt="Image" /></td>
                    <td style="text-align: center"><img src="{{ asset('storage/gizi/75.jpg') }}" 
                        border="0" class="img-rounded" style="width: 40%;" alt="Image" /></td>
                    <td style="text-align: center"><img src="{{ asset('storage/gizi/95.jpg') }}" 
                        border="0" class="img-rounded" style="width: 40%;" alt="Image" /></td>
                    <td style="text-align: center"><img src="{{ asset('storage/gizi/100.jpg') }}" 
                        border="0" class="img-rounded" style="width: 40%;" alt="Image" /></td>
                    </tr>
                    <tr>
                        <td rowspan="5" style="text-align: center">{{$data->waktu_makan}}</td>
                        <td>M.pokok</td>
                        <td style="text-align: center"><input class="form-check-input" id="pokok_0" type="radio" name="pokok" value="0"  required>0%</td>
                        <td style="text-align: center"><input class="form-check-input" id="pokok_25" type="radio" name="pokok" value="25" required>25%</td>
                        <td style="text-align: center"><input class="form-check-input" id="pokok_50" type="radio" name="pokok" value="50" required>50%</td>
                        <td style="text-align: center"><input class="form-check-input" id="pokok_75" type="radio" name="pokok" value="75" required>75%</td>
                        <td style="text-align: center"><input class="form-check-input" id="pokok_95" type="radio" name="pokok" value="95" required>95%</td>
                        <td style="text-align: center"><input class="form-check-input" id="pokok_100" type="radio" name="pokok" value="100" required>100%</td>
                    </tr>
                    <tr>
                        <td>L.Hewani</td>
                        <td style="text-align: center"><input class="form-check-input" id="hewani_0" type="radio" name="hewani" value="0" required>0%</td>
                        <td style="text-align: center"><input class="form-check-input" id="hewani_25" type="radio" name="hewani" value="25" required>25%</td>
                        <td style="text-align: center"><input class="form-check-input" id="hewani_50" type="radio" name="hewani" value="50" required>50%</td>
                        <td style="text-align: center"><input class="form-check-input" id="hewani_75" type="radio" name="hewani" value="75" required>75%</td>
                        <td style="text-align: center"><input class="form-check-input" id="hewani_95" type="radio" name="hewani" value="95" required>95%</td>
                        <td style="text-align: center"><input class="form-check-input" id="hewani_100" type="radio" name="hewani" value="100" required>100%</td>
                    </tr>

                    <tr>
                    <td>L.Nabati</td>
                        <td style="text-align: center"><input class="form-check-input" id="nabati_0" type="radio" name="nabati" value="0" required>0%</td>
                        <td style="text-align: center"><input class="form-check-input" id="nabati_25" type="radio" name="nabati" value="25" required>25%</td>
                        <td style="text-align: center"><input class="form-check-input" id="nabati_50" type="radio" name="nabati" value="50" required>50%</td>
                        <td style="text-align: center"><input class="form-check-input" id="nabati_75" type="radio" name="nabati" value="75" required>75%</td>
                        <td style="text-align: center"><input class="form-check-input" id="nabati_95" type="radio" name="nabati" value="95" required>95%</td>
                        <td style="text-align: center"><input class="form-check-input" id="nabati_100" type="radio" name="nabati" value="100" required>100%</td>
                    </tr>
                    <tr>
                    <td>Sayur</td>
                    <td style="text-align: center"><input class="form-check-input" id="sayur_0" type="radio" name="sayur" value="0" required>0%</td>
                        <td style="text-align: center"><input class="form-check-input" id="sayur_25" type="radio" name="sayur" value="25" required>25%</td>
                        <td style="text-align: center"><input class="form-check-input" id="sayur_50" type="radio" name="sayur" value="50" required>50%</td>
                        <td style="text-align: center"><input class="form-check-input" id="sayur_75" type="radio" name="sayur" value="75" required>75%</td>
                        <td style="text-align: center"><input class="form-check-input" id="sayur_95" type="radio" name="sayur" value="95" required>95%</td>
                        <td style="text-align: center"><input class="form-check-input" id="sayur_100" type="radio" name="sayur" value="100" required>100%</td>
                    </tr>
                    <tr>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    </tr>
                </tbody>
            </table>
        @endif
       

        <div class="col-sm-6">
                <div class="form-group mb-3">
<center>
                    <button type="submit" class="btn btn-primary btn-sm btn-submit">
                        Simpan
                    </button>
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal" aria-label="Close">
                        Tutup
                    </button>
</center>
                </div>
        </div>
    </div>


</form>

<script src="{{  asset('/js/gizi-comstock-form.js?v=') . rand(1,9) }}"></script>