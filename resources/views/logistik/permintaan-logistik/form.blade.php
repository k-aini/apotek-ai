<form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="text" name="unit" id="unit" value="{{ $unitid }}">
    <input type="text" name="nm_unit" id="nm_unit" value="{{ $unitname }}">
    <input type="text" name="username" id="username" value="{{ 'Kepala '.$unitname }}">
    <input type="text" name="username" id="username" value="{{ $username }}">
    <div class="row">
        <div class="col-sm-4">
            <div class="form-group mb-4">
                <label class="form-label">Nama Barang</label> 
                <input type="text" name="harga" id="harga" value="">
                 <select name="brgKode" id="brgKode" class="form-select "></select> 
            </div>
        </div>

        <div class="col-sm-4">
            <div class="form-group mb-4">
                <label class="form-label">Jumlah Barang</label>
                <input type="number"  class="form-control" name="qty" id="qty" value="{{ isset($data['qty']) ? $data['qty'] : '' }}" required onkeyup="addharga(this.value)" />
            </div>
        </div>


        <div class="col-sm-2">
            <div class="form-group mb-2">
                <label class="form-label">Tanggal mutasi</label>
                <input type="date" class="form-control" readonly name="mbTanggalMutasi" id="mbTanggalMutasi" value="{{ isset($data['mbTanggalMutasi']) ? $data['mbTanggalMutasi'] : date('Y-m-d') }}" required />
            </div>
        </div>
        <div class="col-sm-2">
            <div class="form-group mb-2">
                <label class="form-label">No. Mutasi</label>
                <input type="text" readonly class="form-control" name="mbNoMutasi" id="mbNoMutasi" value="{{ isset($data['mbNoMutasi']) ? $data['mbNoMutasi'] : '' }}" required />
            </div>
        </div>
        <div class="col-sm-2">
            <div class="form-group mb-2">
                <label class="form-label">Nama Barang</label>
                <input type="text" readonly class="form-control" name="nmBarang" id="nmBarang" value="{{ isset($data['nmBarang']) ? $data['nmBarang'] : '' }}" required />
            </div>
        </div>
       
        <div class="col-sm-2">
            <div class="form-group mb-2">
                <label class="form-label">Kode Barang</label>
                <input type="hidden" name="idx" id="idx" />
                <input type="text" readonly class="form-control" name="kodeBarang" id="kodeBarang" value="{{ isset($data['kodeBarang']) ? $data['kodeBarang'] : '' }}" required />
            </div>
        </div>
        <div class="col-sm-2">
            <div class="form-group mb-2">
                <label class="form-label">Harga Barang</label>
                
                <input type="text" readonly class="form-control" name="hargaBarang" id="hargaBarang" value="{{ isset($data['hargaBarang']) ? $data['hargaBarang'] : '' }}" required />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <button id="myButton" type="button" class="btn btn-primary" onclick="tambahdetail()">Tambah</button>
            </div>
        </div>
    </div>
    <div class="table-responsive">
        <table id="tableDetail" class="table">
            <thead>
                <tr>
                    <th style="width: 150px;text-align: center;">Nomor Mutasi</th>
                    <th style="width: 150px;text-align: center;">Kode Barang</th>
                    <th style="width: 150px;text-align: center;">Nama Barang</th>
                    <th style="width: 100px;text-align: center;">Tanggal Mutasi</th>
                    <th style="width: 100px;text-align: center;">Asal Unit</th>
                    <th style="width: 100px;text-align: center;">Unit Tujuan</th>
                    <th style="width: 100px;text-align: center;">Jumlah</th>
                    <th style="width: 100px;text-align: center;">harga</th>
                    <th style="width: 150px;text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>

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
    var qty = document.getElementById('qty');
    var button = document.getElementById('myButton');
    var qtyawal = document.getElementById('qtyawal');

    
  function handleInputChange() {
               
                var hideButton =   qty => qtyawal;
    
    if (hideButton) {
      //button.style.display = 'none';
    } else {
      //button.style.display = 'block';
    }
  }

  // Add an event listener to the input field
  qty.addEventListener('input', handleInputChange);
</script>
<script src="{{  asset('/js/logistik-permintaan-form.js?v=') . rand(1,9) }}"></script>