<form name="form_detail" id="form_detail" autocomplete="off" autocomplete="off" target="_blank" method="GET" action="">
    @csrf
    <input type="hidden" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
    <div class="table-responsive">
        <table id="tableCuciDetail" class="display">
            <thead>
                <tr>
                    <th>Nama Bahan</th>
                    <th>Jumlah</th>
                    <th>satuan</th>
                    <th style="width: 100px;text-align: center;">harga_total</th>
                    
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>Nama Barang</th>
                    <th>Jumlah</th>
                    <th>satuan</th>
                    <th>harga_total</th> 
                    
                </tr>
            </tfoot>
            <tbody>
            </tbody>
        </table>
    </div>
    
</form>

<script src="{{  asset('/js/linen-form-detail.js?v=') . rand(1,9) }}"></script>