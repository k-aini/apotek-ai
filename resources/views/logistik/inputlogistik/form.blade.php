<form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="brgId" id="brgId" value="{{ isset($data['brgId']) ? $data['brgId'] : '' }}">
    <input type="hidden" name="id_masuk" id="id_masuk" value="{{ isset($data['id_masuk']) ? $data['id_masuk'] : '' }}">
    <div class="row">
        <div class="col-sm-3">
            <div class="form-group mb-6">
                <label class="form-label">Jenis</label>
                <input type="hidden" id="brgKat" >
                <input type="hidden" id="brgGol" >
                <input type="hidden" id="brgJenis_hidden" value="{{ isset($data['brgJenis']) ? $data['brgJenis'] : '' }}">
                <select name="brgJenis" id="brgJenis" class="form-select "></select> 
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-6">
                <label class="form-label">Unit</label>
                <input type="hidden" id="brgUnit_hidden" value="{{ isset($data['brgUnit']) ? $data['brgUnit'] : '' }}">
                <input type="hidden"  name="unitid" id="unitid" value="0" readonly />
                <input type="text" class="form-control" name="unit" id="unit" value="GUDANG" readonly />
            </div>
        </div>

        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Tanggal terima</label>
            
                <!-- <input type="date" class="form-control calendar" name="brgTerima" id="brgTerima" value="{{ isset($data['brgTanggalTerima']) ? $data['brgTanggalTerima'] : '' }}" required />     -->
                <input type="text" class="form-control calendar" name="brgTerima" id="brgTerima" value="{{ isset($data['brgTanggalTerima']) ? $data['brgTanggalTerima'] : date('d-m-Y') }}" required />    
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Nama Barang</label>
                <input type="text" class="form-control" name="brgNama" id="brgNama" oninput="removeDoubleSpaces()" value="{{ isset($data['brgNama']) ? $data['brgNama'] : '' }}" required />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Merk</label>
                <input type="text" class="form-control" name="brgMerk" id="brgMerk" value="{{ isset($data['brgMerk']) ? $data['brgMerk'] : '' }}" required />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Tipe</label>
                <input type="text" class="form-control" name="brgTipe" id="brgTipe" value="{{ isset($data['brgTipe']) ? $data['brgTipe'] : '' }}" required />
            </div>
        </div>

        <div class="col-sm-3">
            <div class="form-group mb-3">

                <label class="form-label">Qty</label> 
                <input type="text" class="form-control" name="brgStok" id="brgStok" value="{{ isset($data['qty']) ? $data['qty'] : '' }}" required />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-6">
                <label class="form-label">Satuan</label>
                <input type="hidden" id="brgSatuan_hidden" value="{{ isset($data['brgSatuan']) ? $data['brgSatuan'] : '' }}">
                <select name="brgSatuan" id="brgSatuan" class="form-select "></select>

            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">

                <label class="form-label">Serial Number</label>
                <input type="text" class="form-control" name="brgSN" id="brgSN" value="{{ isset($data['brgSN']) ? $data['brgSN'] : '' }}" required onkeyup="addkodebrg(this.value)"/>
            </div>
        </div>

        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Garansi (Bulan)</label>
                <input type="number" class="form-control" name="brgGaransi" id="brgGaransi" value="{{ isset($data['brgGaransi']) ? $data['brgGaransi'] : '0' }}" required />

            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">

                <label class="form-label">Harga</label>
                <input type="text" class="form-control money" name="brgHarga" id="brgHarga" value="{{ isset($data['brgHarga']) ? $data['brgHarga'] : '' }}" required />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-6">
                <label class="form-label">Letak Rak</label>
                <select name="rak_id_edit" id="rak_id_edit" class="form-select "></select>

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
                <input type="text" readonly class="form-control" name="brgKode" id="brgKode" value="{{ isset($data['brgKode']) ? $data['brgKode'] : '' }}" required />
            </div>
        </div>
    </div>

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
    function removeDoubleSpaces() {
        var inputField = document.getElementById('brgNama');
        inputField.value = inputField.value.replace(/\s{2,}/g, ' ');
        // inputField.value = inputField.value.trim();
        inputField.value = inputField.value.replace(/^\s+/g, '');
        // inputField.value = inputField.value.replace(/\s+$/g, '');
    }
</script>

<script>
     var brgJenis = "{{ isset($data['brgJenis']) ? $data['brgJenis'] : '' }}";
     var brgSatuan = "{{ isset($data['brgSatuan']) ? $data['brgSatuan'] : '' }}";
     var rak_id_edit = "{{ isset($data['rak_id']) ? $data['rak_id'] : '' }}";
     var brgSupp = "{{ isset($data['brgSupp']) ? $data['brgSupp'] : '' }}";
</script>
<script src="{{  asset('/js/inputlogistik-form.js?v=') . rand(1,99) }}"></script>