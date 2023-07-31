<form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="brgId" id="brgId" value="{{ isset($data['brgId']) ? $data['brgId'] : '' }}">
    <input type="hidden" name="editdata" id="editdata" value="{{$editdata}}">
    <div class="row">
        <div class="col-sm-6">
            <div class="form-group mb-6">
                <label class="form-label">Jenis</label>
                <input type="hidden" id="brgKat" >
                <input type="hidden" id="brgGol" >
                <input type="hidden" id="brgJenis_hidden" value="{{ isset($data['brgJenis']) ? $data['brgJenis'] : '' }}">
                <select name="brgJenis" id="brgJenis" class="form-select "></select>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-6">
                <label class="form-label">Unit</label>
                <input type="hidden" id="brgUnit_hidden" value="{{ isset($data['brgUnit']) ? $data['brgUnit'] : $idaset }}">
                <select name="brgUnit" id="brgUnit" class="form-select " disabled></select>
            </div>
        </div>

        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Tanggal terima</label>
                <input type="date" class="form-control" name="brgTanggalTerima" id="brgTanggalTerima" value="{{ isset($data['brgTanggalTerima']) ? $data['brgTanggalTerima'] : '' }}" />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Nama Barang</label>
                <input type="text" class="form-control" name="brgNama" id="brgNama" value="{{ isset($data['brgNama']) ? $data['brgNama'] : '' }}" />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Merk</label>
                <input type="text" class="form-control" name="brgMerk" id="brgMerk" value="{{ isset($data['brgMerk']) ? $data['brgMerk'] : '' }}" />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Tipe</label>
                <input type="text" class="form-control" name="brgTipe" id="brgTipe" value="{{ isset($data['brgTipe']) ? $data['brgTipe'] : '' }}" />
            </div>
        </div>

        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Serial Number</label>
                <input type="text" class="form-control" name="brgSN" id="brgSN" value="{{ isset($data['brgSN']) ? $data['brgSN'] : '' }}" onkeyup="addkodebrg(this.value)"/>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Garansi (Bulan)</label>
                <input type="number" class="form-control" name="brgGaransi" id="brgGaransi" value="{{ isset($data['brgGaransi']) ? $data['brgGaransi'] : '' }}" />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Harga</label>
                <input type="text" class="form-control money" name="brgHarga" id="brgHarga" value="{{ isset($data['brgHarga']) ? $data['brgHarga'] : '' }}" />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Masa Pakai</label>
                <input type="number" class="form-control" name="brgMasaSusut" id="brgMasaSusut" value="{{ isset($data['brgMasaSusut']) ? $data['brgMasaSusut'] : '' }}" />
            </div>
        </div>

        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Supplier</label>
                <input type="hidden" id="brgSupp_hidden" value="{{ isset($data['brgSupp']) ? $data['brgSupp'] : '' }}">
                <select name="brgSupp" id="brgSupp" class="form-select "></select>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Kode Barang</label>
                <input type="text" readonly class="form-control" name="brgKode" id="brgKode" value="{{ isset($data['brgKode']) ? $data['brgKode'] : '' }}" />
            </div>
        </div>
        <div class="col-sm-12">
            <div class="mb-3">
                <label for="formFile" class="form-label">Gambar</label>
                <input class="form-control @error('brgGambar') is-invalid @enderror" type="file" id="brgGambar" name="brgGambar"value="{{ isset($data['brgGambar']) ? $data['brgGambar'] : '' }}" >
                @error('brgGambar')
                <div class="invalid-feedback">
                    {{$masage}}
                <div>
                @enderror
            </div>
        </div>
    </div>

    @if($editdata == 0)
    <div class="col-sm-3">
        <div class="form-group mb-3">
            <input type="hidden" name="idx" id="idx" />
            <button type="button" class="btn btn-primary" onclick="tambahdetail()">Tambah</button>
        </div>
    </div>

    <style>
        .table-container {
        max-height: 300px; /* Sesuaikan dengan tinggi yang diinginkan */
        overflow-y: auto;
        }

        table {
            width: 750px; /* Sesuaikan dengan lebar tabel yang diinginkan */
            table-layout: fixed;
            border-collapse: collapse;
        }
        th {
            position: sticky;
            top: 0;
            z-index: 2;
        }
    </style>

    <div class="table-responsive">
        <table id="tableDetail" class="table table-container" style="table-layout: fixed;border-collapse: collapse;">
            <thead>
                <tr>
                    <th style="width: 150px;text-align: center;">Kode Barang</th>
                    <th style="width: 200px;text-align: center;">Nama Barang</th>
                    <th style="width: 150px;text-align: center;">Merk</th>
                    <th style="width: 150px;text-align: center;">Tipe</th>
                    <th style="width: 50px;text-align: center;">Serial Number</th>
                    <th style="width: 50px;text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>
    @else
    @endif

    <br>
    <div class="form-group">
        <button type="submit" class="btn btn-primary btn-sm btn-submit">
            Simpan
        </button>
        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal" aria-label="Close">
            Tutup
        </button>
    </div>
</form>
<script>
    // var barang_jenis_id = "{{ isset($data['barang_jenis_id']) ? $data['barang_jenis_id'] : '' }}";
    // var barang_kategori_id = "{{ isset($data['barang_kategori_id']) ? $data['barang_kategori_id'] : '' }}";
    // var satuan = "{{ isset($data['satuan']) ? $data['satuan'] : '' }}";
</script>
<script src="{{  asset('/js/inputaset-form.js?v=') . rand(1,9) }}"></script>