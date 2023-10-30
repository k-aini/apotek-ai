<form name="form_add" id="form_add" autocomplete="off" method="POST" action="">
    @csrf
    <input type="hidden" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
    
    <div class="row">
        
        <div class="col-sm-12">
            <div class="form-group mb-12">
                <label class="form-label">No Berita</label>
                <input type="text" class="form-control" name="no_berita" id="no_berita" value="{{ isset($data['id']) ? $data['no_berita'] : '' }}" required readonly/>
            
            </div>
        </div>    
        
        
    </div>

    
</form>
<div class="table-responsive mt-3">
    <table id="tableDetail" class="display">
        <thead>
            <tr>
                <th>id</th>
                <th style="width: 90px;text-align: center;">Kode</th>
                <th style="text-align: center;">Nama Bahan</th>
                <th style="width: 90px;text-align: center;">Qty</th>
                <th style="text-align: center;">Satuan</th>
                <th style="width: 200px;text-align: center;">Harga</th>
                <th style="text-align: center;">Aksi</th>
                
            </tr>
        </thead>
        <tfoot>
            <tr>
              <th>id</th>
                <th>Kode</th>
                <th>Nama</th>
                <th>Qty</th>
                <th>Satuan</th>
                <th>Harga</th>
                <th>Harga</th>
            </tr> 
        </tfoot>
        <tbody>
        </tbody>
    </table>
</div>


<script src="{{  asset('/js/gizi-musnah-form.js?v=') . rand(1,9) }}"></script>