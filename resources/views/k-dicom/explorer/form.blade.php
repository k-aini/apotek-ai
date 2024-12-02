<form name="form_baca" id="form_baca" autocomplete="off" method="POST" action="{{$url}}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="idBaca" id="idBaca" value="{{ $data['TEMP_ID'] }}">

    <div class="text-center profile-details">
        @php
            $patientName = $data['TEMP_NAMA'];
            $cleanedName = preg_replace('/[^a-zA-Z]/', ' ', $patientName);
            $cleanedName = preg_replace('/\s+/', ' ', $cleanedName);
            $cleanedName = trim($cleanedName);
        @endphp
        <h5>{{ $cleanedName }}</h5>
        <h6>{{ $data['TEMP_RM'] }}</h6>
    </div>

    <div class="row">
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Study ID</label>
                <input type="hidden" name="idPat" id="idPat" value="{{ $data['TEMP_RM'] }}">
                <input type="hidden" name="patNm" id="patNm" value="{{ $cleanedName }}">
                <input type="text" class="form-control" name="idStud" id="idStud" value="{{ $data['TEMP_STUD'] }}" readonly />
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Study UID</label>
                <input type="text" class="form-control" name="uidStud" id="uidStud" value="{{ $data['TEMP_STUDL'] }}" readonly />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Study</label>
                <input type="text" class="form-control" name="nmStud" id="nmStud" value="{{ $data['TEMP_STUDD'] }}" readonly />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Study Date</label>
                <input type="text" class="form-control" name="dtStud" id="dtStud" value="{{ date('Y-m-d', strtotime($data['TEMP_TGL_STUD'])) }}" readonly />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Study Date</label>
                <input type="text" class="form-control" name="dtStud" id="dtStud" value="{{ date('Y-m-d', strtotime($data['TEMP_TGL_STUD'])) }}" readonly />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Modality</label>
                <input type="text" class="form-control" name="brtStud" id="brtStud" value="{{ $data['TEMP_MODALI'] }}" readonly  />
            </div>
        </div>
    </div>
    <h6><center>CHOOSE SERIES WHICH WANT TO READ</center></h6>
    <div class="table-responsive">
        <table id="tableDetail" class="table table-hover">
            <thead>
                <tr>
                    <th style="display: none;">Series ID</th>
                    <th>Series Number</th>
                    <th>Series Description</th>
                    <th style="width: 120px;text-align: center;">Modality</th>
                    <th style="width: 100px;text-align: center;"># instances</th>
                </tr>
            </thead>
            <tbody>
                @foreach($series as $val)
                <tr>
                    <td style="display: none;">{{$val['ID']}}</td>
                    <td>{{$val['MainDicomTags']['SeriesNumber']}}</td>
                    @if(isset($val['MainDicomTags']['SeriesDescription']))
                        <td>{{$val['MainDicomTags']['SeriesDescription']}}</td>
                    @else
                        <td>{{$val['MainDicomTags']['Manufacturer']}}</td>
                    @endif
                    <td style="text-align: center;">{{$val['MainDicomTags']['Modality']}}</td>
                    <td style="text-align: center;">{{ count($val['Instances']) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <br>
    
    <div class="row" id="bacaanform" style="display: none;">
        <h5><center>SERIES : <span id="nmseries">-</span></center></h5>
        <div class="col-sm-12">
            <div class="form-group mb-4">
                <label class="form-label">Pilih Nomor Transaksi</label> 
                <select name="notrans_show" id="notrans_show" class="form-select"></select>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-4">
                <label class="form-label">No Transaksi Billing</label> 
                <input type="hidden" class="form-control" name="idSerBaca" id="idSerBaca" required/>
                <input type="text" class="form-control" name="transBill" id="transBill" readonly  />
            </div>
        </div>
        <div class="col-sm-2">
            <div class="form-group mb-4">
                <label class="form-label">Tanggal Transaksi</label> 
                <input type="text" class="form-control" name="tglBill" id="tglBill" readonly  />
            </div>
        </div>
        <div class="col-sm-1">
            <div class="form-group mb-4">
                <label class="form-label">Unit</label> 
                <input type="text" class="form-control" name="unitBill" id="unitBill" readonly  />
            </div>
        </div>
        <div class="col-sm-2">
            <div class="form-group mb-4">
                <label class="form-label">Kode Produk</label> 
                <input type="text" class="form-control" name="kdProdBill" id="kdProdBill" readonly  />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-4">
                <label class="form-label">Nama Produk</label> 
                <input type="text" class="form-control" name="namaprod" id="namaprod" readonly  />
            </div>
        </div>
        <div class="col-sm-1">
            <div class="form-group mb-4">
                <label class="form-label">Nomor</label> 
                <input type="text" class="form-control" name="orderidBill" id="orderidBill" readonly  />
            </div>
        </div>

        <div class="col-sm-6" hidden>
            <div class="form-group mb-4">
                <label class="form-label">Pilih Template</label> 
                <input type="hidden" id="temphidden" name="temphidden">
                <select name="tempPil" id="tempPil" class="form-select" ></select>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Pilih Dokter Pembaca</label> 
                <select name="dokBaca" id="dokBaca" class="form-select">
                    <option value="">-------Pilih Dokter------</option>
                    @foreach($reader as $rea)
                        <option value="{{$rea->namaDokter}}">{{$rea->namaDokter}}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="col-sm-2">
            <div class="form-group mb-3">
                <label class="form-label">OSIMIS</label><br>
                <button type="button" class="btn btn-outline-primary btn-sm btn-osimis"><i class="icofont icofont-eye-alt"></i></button>
            </div>
        </div>
        <div class="col-sm-2">
            <div class="form-group mb-3">
                <label class="form-label">STONE</label><br>
                <button type="button" class="btn btn-outline-secondary btn-sm btn-stone"><i class="icofont icofont-eye-alt"></i></button>
            </div>
        </div>
        <div class="col-sm-2">
            <div class="form-group mb-3">
                <label class="form-label">OHIF</label><br>
                <button type="button" class="btn btn-outline-info btn-sm btn-ohif"><i class="icofont icofont-server"></i></button>
            </div>
        </div>

        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Template</label> 
                <textarea rows="10" name="template" id="template" class="form-control" placeholder="TEMPLATE RADIOLOGI"></textarea>
            </div>
        </div>
    </div>

    <br>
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
<script src="{{  asset('/js/explore-form.js?v=') . rand(1,9) }}"></script>