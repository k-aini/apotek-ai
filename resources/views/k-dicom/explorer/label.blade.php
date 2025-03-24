<form name="form_label" id="form_label" autocomplete="off" method="POST" action="{{$url}}" enctype="multipart/form-data">
    @csrf
    <div class="table-responsive">
        <table id="tableLabel" class="display">
            <thead>
                <tr>
                    <th>TRANS</th>
                    <th>MR</th>
                    <th>NAME</th>
                    <th>DATE</th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>TRANS</th>
                    <th>MR</th>
                    <th>NAME</th>
                    <th>DATE</th>
                </tr>
            </tfoot>
        </table>
    </div>
</form>
<script src="{{  asset('/js/explore-label.js?v=') . rand(1,99) }}"></script>