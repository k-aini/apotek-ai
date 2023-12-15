

<div class="table-responsive mt-3">
<input type="hidden" name="GiziTester_id" id="GiziTester_id" value="{{ isset($GiziTester_id) ? $GiziTester_id : '' }}">
    <table id="tableDetail" class="display">
        <thead>
            <tr>
                <th style="text-align: center;">ID</th>
                <th style="text-align: center;">nama menu</th>
                <th style="text-align: center;">Nama Tester</th>
                <th style="text-align: center;">Penilaian</th>
                <th style="text-align: center;">Note</th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th>ID Sub </th>
                <th>Nama Tester </th> 
                <th>Status</th>
                <th>Penilaian</th>
                <th>Note</th>
            </tr> 
        </tfoot>
        <tbody>
        </tbody>
    </table>
</div>
<script src="{{  asset('/js/gizi-tester-hasil.js?v=') . rand(1,9) }}"></script>