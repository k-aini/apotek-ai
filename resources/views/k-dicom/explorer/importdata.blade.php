<div class="d-flex justify-content-end align-items-center gap-3 mb-3">
    <label class=" form-label mb-0" for="studies_date">Study Date</label>
    <div>
        <input class="form-control calendar" type="text" name="studies_date" id="studies_date" value="{{ date('d-m-Y') }}" />
    </div>
    <div>
        <button class="btn btn-primary btn-sm" type="button" onclick="getDataStudies()">Pilih</button>
    </div>
</div>   
<form name="form_import" id="form_import" autocomplete="off" method="POST" action="{{$url}}" enctype="multipart/form-data">
    @csrf
    <div class="table-responsive">
        <table id="tableImport" class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>NAME</th>
                    <th>DATE</th>
                    <th>DESCRIPTION</th>
                    <th>MODALITY</th>
                    <th style="text-align: center;">ACTION <input type="checkbox" id="checkAll"></th>
                </tr>
            </thead>
            <tbody>
                @if($data)
                    @foreach($data as $val)
                    <tr>
                        <td>{{$val['patid']}}</td>
                        <td>{{$val['name']}}</td>
                        <td>{{$val['date']}}</td>
                        <td>{{$val['desc']}}</td>
                        <td>{{$val['moda']}}</td>
                        <td style="text-align: center;">
                            <input class="form-check-input" id="studId" type="checkbox" value="{{ $val['studid'] }}">
                        </td>
                    </tr>
                    @endforeach
                @else
                    {{-- <td colspan="6" class="font-danger" style="text-align: center"><i class="icofont icofont-warning-alt"></i> TIDAK ADA DATA</td> --}}
                    <td colspan="6" class="font-primary" style="text-align: center">Pilih <em>Study Date</em> terlebih dahulu <i class="icofont icofont-warning-alt"></i></td>
                @endif
            </tbody>
        </table>
    </div>

    <br>
    <div class="form-group">
        <button type="button" class="btn btn-primary btn-sm btn-submit">
            Simpan
        </button>
        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal" aria-label="Close">
            Tutup
        </button>
    </div>
</form>
{{-- <script src="{{  asset('/js/explore-importdata.js?v=') . rand(1,99) }}"></script> --}}
<script src="{{  asset('/js/explore-importdata.js?v=') . time() }}"></script>