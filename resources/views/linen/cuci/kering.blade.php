<form name="form_kering" id="form_kering" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
    <div class="row">
        <div class="col-sm-6">
            <div class="form-group mb-6">
                <label class="form-label">Jam Mulai Rapat</label>
                <input type="time" class="form-control" name="jam_mulai" id="jam_mulai" value="{{ isset($data['jam_mulai']) ? $data['jam_mulai'] : '' }}" required  onchange="hitungJumlahWaktu()"/>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-6">
                <label class="form-label">Jam Selesai</label>
                <input type="time" class="form-control time" name="jam_selesai" id="jam_selesai" value="{{ isset($data['jam_selesai']) ? $data['jam_selesai'] : '' }}" required  onchange="hitungJumlahWaktu()" />
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-4">
                <label class="form-label">Jumlah waktu</label>
                <input type="text" class="form-control" name="jumlah" id="jumlah" value="{{ isset($data['jumlah']) ? $data['jumlah'] : '' }}" required readonly/>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-2">
                <label class="form-label">Tanggal Pengeringan</label>

                <input type="text" class="form-control calendar" name="tgl_cuci" id="tgl_cuci" value="{{ isset($data['tgl_cuci']) ? $data['tgl_cuci'] : date('d-m-Y') }}" required />
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-4"> 
                <label class="form-label">Mesin yang digunakan</label>
                <select name="mesin_id2" id="mesin_id2" class="form-select"></select>
                <input type="hidden" name="nama" id="nama" value="{{ isset($data['nama']) ? $data['nama'] : '' }}">
                <input type="hidden" name="mesin_id1" id="mesin_id1" value="{{ isset($data['mesin_id']) ? $data['mesin_id'] : '' }}"> 
            </div>
        </div>       
    </div>
    <br>
    <div class="form-group">
        <button type="submit" class="btn btn-primary btn-sm btn-submit-kering">
            Simpan
        </button>
        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal" aria-label="Close">
            Tutup
        </button>
    </div>
</form>
<script>
    // Fungsi untuk menghitung jumlah waktu
    function hitungJumlahWaktu() {
        var jamMulai = document.getElementById('jam_mulai').value;
        var jamSelesai = document.getElementById('jam_selesai').value;
        var jamMulaiParts = jamMulai.split(':');
        var jamSelesaiParts = jamSelesai.split(':');
        var jamMulaiTotalMenit = parseInt(jamMulaiParts[0]) * 60 + parseInt(jamMulaiParts[1]);
        var jamSelesaiTotalMenit = parseInt(jamSelesaiParts[0]) * 60 + parseInt(jamSelesaiParts[1]);
        var jumlahWaktuTotalMenit = jamSelesaiTotalMenit - jamMulaiTotalMenit;
        var jumlahWaktuJam = Math.floor(jumlahWaktuTotalMenit / 60);
        var jumlahWaktuMenit = jumlahWaktuTotalMenit % 60;
        document.getElementById('jumlah').value = jumlahWaktuJam + ' jam ' + jumlahWaktuMenit + ' menit';
    }
</script>



<script src="{{ asset('/js/linen-cuci-form.js?v=') . rand(1,9) }}"></script>
