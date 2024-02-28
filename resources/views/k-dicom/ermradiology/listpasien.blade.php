<form name="form_listpasienpasien" id="form_listpasienpasien" autocomplete="off" target="_blank" method="GET" action="{{$url}}">
    @csrf
    <input type="hidden" id="idRad" name="idRad">
    <div class="table-responsive">
        <table id="tableListPasien" class="display">
            <thead>
                <tr>
                    <th>No Permintaan</th>
                    <th>No Billing</th>
                    <th>No RM</th>
                    <th>Nama Pasien</th>
                    <th>Nama Produk</th>
                    <th>Tanggal Permintaan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>No Permintaan</th>
                    <th>No Billing</th>
                    <th>No RM</th>
                    <th>Nama Pasien</th>
                    <th>Nama Produk</th>
                    <th>Tanggal Permintaan</th>
                    <th>ID</th>
                </tr>
            </tfoot>
            <tbody>
            </tbody> 
        </table>
    </div>
    <button type="submit" hidden id="printqr" class="btn btn-danger btn-print">Cetak</button>
</form>

<script src="{{ asset('/js/ermradiology-listpasien.js?v=') . rand(1,9) }}"></script>