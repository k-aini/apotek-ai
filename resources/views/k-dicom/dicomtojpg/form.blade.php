<form name="form_uploadata" id="form_uploadata" autocomplete="off" method="POST" action="#">
    @csrf
    <div class="table-responsive">
        <table id="tableImage" class="display">
            <thead>
                <tr>
                    <th>No RM</th>
                    <th>Nama Pasien</th>
                    <th>Tanggal Lahir</th>
                    <th>Tanggal Study</th>
                    <th>Study</th>
                    <th>Lihat Gambar</th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>No RM</th>
                    <th>Nama Pasien</th>
                    <th>Tanggal Lahir</th>
                    <th>Tanggal Study</th>
                    <th>Study</th>
                    <th>ID</th>
                </tr>
            </tfoot>
            <tbody>
            </tbody> 
        </table>
    </div>
</form>
<script src="{{  asset('/js/dicomtojpg-form.js?v=') . rand(1,9) }}"></script>