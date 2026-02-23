<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
<div class="card">
    <div class="tab-content" id="pills-icontabContent">
        <div class="row">
            <div class="col-sm-6">
                <form name="form_indikator" id="form_indikator" autocomplete="off" method="POST" action="{{$url}}">
                    <div class="card">
                        @csrf
                        <input type="hidden" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
                        <input type="hidden" name="id_ind" id="id_ind" value="{{ isset($data2['id']) ? $data2['id'] : '' }}">
                        <input type="text" class="form-control" name="frekuensi" id="frekuensi" value="{{ isset($data['frekuensi']) ? $data['frekuensi'] : '' }}" readonly>
                        <input type="hidden" name="idedit" id="idedit" value="">
                        <input type="hidden" name="jenis_id" id="jenis_id" value="{{ isset($data['jenis_id']) ? $data['jenis_id'] : '' }}">
                        <input type="hidden" name="nama" id="nama" value="{{ isset($data['nama']) ? $data['nama'] : '' }}">
                        <input type="hidden" name="unit_id" id="unit_id" value="{{ isset($data2['unit_id']) ? $data2['unit_id'] : '' }}">
                        <input type="hidden" name="standar" id="standar" value="{{ isset($data['standar']) ? $data['standar'] : '' }}">
                        <input type="hidden" name="formula" id="formula" value="{{ isset($data['formula']) ? $data['formula'] : '' }}">

                        <div class="col-sm-12">
                            <h6>Unit : {{$data2->unit['nama']}}</h6> 
                            <table class="table table-hover">
                                <tr>
                                    <td style="width: 135px;"> Jenis Indikator</td>
                                    <td>{{$data->jenis['nama']}}</td>
                                    <td style="width: 150px;">Penanggung Jawab</td>
                                    <td style="width: 220px;">{{$data2['nama_pj']}}</td>
                                </tr>
                                <tr>
                                    <td>Indikator</td>
                                    <td colspan="3">{{$data['nama']}}</td>
                                </tr>
                                <tr>
                                    <td>Standar</td>
                                    <td colspan="3">: {{$data['standar']}}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-sm-12">
                            @if(isset($data['frekuensi']) && $data['frekuensi'] == 'Bulanan')
                                <label>Bulan Penilaian</label>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" id="tgl_bulanan" class="datepicker-here form-control digits" 
                                            data-language="en" data-min-view="months" data-view="months" 
                                            data-date-format="mm-yyyy" name="tgl_tran" 
                                            value="{{ date('m-Y') }}" required>
                                    </div>
                                </div>
                                @elseif(isset($data['frekuensi']) && $data['frekuensi'] == 'Harian'|| $data['frekuensi'] == 'Mingguan')
                                <label>Tanggal Penilaian</label>
                                <div class="input-group">
                                    <div class="form-line">
                                        <input type="text" name="tgl_tran" value="{{ date('d-m-Y') }}" 
                                            placeholder="Tanggal Penilaian" id="tgl_harian" 
                                            class="form-control calendar" readonly />
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="col-sm-12">
                            <label class="">Keterangan</label>
                            <div class="input-group">
                                <div class="form-line">
                                    <textarea name="keterangan" cols="40" rows="10" placeholder="Keterangan" id="keterangan" class="form-control" required="" autofocus="" style="resize: vertical;height: 50px;min-height: 50px;"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="row">
                                <div class="col-sm-6">
                                    <label class="">Numerator</label>
                                    <small>{{$data['num']}}</small>
                                    <div class="input-group">
                                        <div class="form-line">
                                            <input type="text" name="num" value="" placeholder="Numerator" id="num" class="form-control" required />
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6" id="denumContainer">
                                    <label class="">Denumerator</label>
                                    <small>{{$data['denum']}}</small>
                                    <div class="input-group">
                                        <div class="form-line">
                                            <input type="text" name="denum" value="" placeholder="Denumerator" id="denum" class="form-control"  />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group right">
                                <button type="submit" class="btn btn-primary btn-sm btn-submit">
                                    Simpan
                                </button>
                                <a href="{{url('indikator')}}" class="btn btn-light btn-sm">
                                    Reset
                                </a>
                                <button type="button" class="btn btn-success btn-sm btn-kirim">
                                    FORMULIR PDCA
                                </button>

                                <!-- <a href="#" class="btn btn-success" data-bs-toggle="modal" id="kirimDataBtn" data-title="FORMULIR PLAN DO CHECK ACTION (PDCA)" data-post-id="{{$data->id}}"  data-action-url="indikator/formKirimIndikator" data-bs-target="#form-modal2">Kirim Data</a> -->
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-sm-6">
                <div class="card">
                    <div class="mb-3 row g-3">
                        <label class="col-sm-3 col-form-label text-sm-end">Bulan</label>
                        <div class="col-xl-5 col-sm-9">
                            <input type="text" id="bulan_tahun" class="datepicker-here form-control digits" type="text" data-language="en" data-min-view="months" data-view="months" data-date-format="mm-yyyy" name="bulan_tahun" value="{{ date('m-Y') }}" required>
                        </div>
                    </div>
                    <div class="table-responsive mt-12">
                        <table id="tableDetail" class="display">
                            <thead>
                                <tr>
                                    <th>Tgl Penilaian</th>
                                    <th>Keterangan</th>
                                    <th>Numerator</th>
                                    <th>Denumerator</th>
                                    <th>Hasil</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr>
                                    <th>Tgl Penilaian</th>
                                    <th>Keterangan</th>
                                    <th>Numerator</th>
                                    <th>Denumerator</th>
                                    <th>Hasil</th>
                                    <th>ID</th>
                                </tr>
                            </tfoot>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <form name="form_kirim" id="form_kirim" autocomplete="on" method="POST" action="{{$urlkirim}}">
            @csrf
                        <input type="hidden" class="form-control" name="frekuensi" id="frekuensi" value="{{ isset($data['frekuensi']) ? $data['frekuensi'] : '' }}" readonly>
                        <input type="hidden" name="id2" id="id2" value="{{ isset($data['id']) ? $data['id'] : '' }}">
                        <input type="hidden" name="id_ind2" id="id_ind2" value="{{ isset($data2['id']) ? $data2['id'] : '' }}">
                        <input type="hidden" name="jenis_id2" id="jenis_id2" value="{{ isset($data['jenis_id']) ? $data['jenis_id'] : '' }}">
                        <input type="hidden" name="nama2" id="nama2" value="{{ isset($data['nama']) ? $data['nama'] : '' }}">
                        <input type="hidden" name="unit_id2" id="unit_id2" value="{{ isset($data2['unit_id']) ? $data2['unit_id'] : '' }}">
                        <input type="hidden" id="bulan_tahun_kirim" type="text"  name="bulan_tahun_kirim" required>
                        <input type="hidden" name="formula2" id="formula2" value="{{ isset($data['formula']) ? $data['formula'] : '' }}">
                <div class="additional-fields">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group mb-6">
                                <label class="form-label">PLAN </label>
                                <textarea rows="12" class="form-control" autocomplete="on" name="plann" id="plann" required>{{ isset($data['plan']) ? $data['plan'] : '' }}</textarea>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group mb-3">
                                <label class="form-label">DO</label>
                                <textarea rows="12" class="form-control" autocomplete="on" placeholder="Do" name="do" id="do" required>{{ isset($data['do']) ? $data['do'] : '' }}</textarea>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group mb-3">
                                <label class="form-label">CHECK </label>
                                <textarea rows="12" class="form-control" autocomplete="on" name="check" id="check" placeholder="Check" required>{{ isset($data['check']) ? $data['check'] : '' }}</textarea>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group mb-3">
                                <label class="form-label">ACTION/ACT</label>
                                <textarea rows="12" class="form-control" autocomplete="on" placeholder="Action/ACT" name="action" id="action" required>{{ isset($data['action']) ? $data['action'] : '' }}</textarea>
                            </div>
                        </div>
                        <!-- <div class="col-sm-12">
                            <div class="form-group mb-3">
                                <label class="form-label">LANGKAH KERJA UNTUK MENCAPAI TARGET</label>
                                <textarea rows="12" class="form-control" autocomplete="on" placeholder="Langkah" name="langkah" id="langkah" required>{{ isset($data['do']) ? $data['do'] : '' }}</textarea>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group mb-3">
                                <label class="form-label">MASALAH DAN ANALISA MASALAH</label>
                                <textarea rows="12" class="form-control" autocomplete="on" placeholder="Action/ACT" name="masalah" id="masalah" required>{{ isset($data['masalah']) ? $data['masalah'] : '' }}</textarea>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group mb-3">
                                <label class="form-label">UPAYA PERBAIKAN</label>
                                <textarea rows="12" class="form-control" autocomplete="on" placeholder="Action/ACT" name="upaya" id="upaya" required>{{ isset($data['upaya']) ? $data['upaya'] : '' }}</textarea>
                            </div>
                        </div> -->
                        <div class="col-sm-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Penanggungjawab Mutu Unit</label>
                                <input rows="1" class="form-control"  value="{{ Auth::user()->name }}" name="penanggungjawab" id="penanggungjawab" required readonly>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Kepala Unit</label>
                                <select name="kepala" id="kepala" class="form-select" required></select>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group center">
                                <center>
                                    <button type="submit" class="btn btn-primary btn-sm btn-kirimIndikator">
                                    Kirim Indikator
                                    </button>
                                </center>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <div id="harian-container" class="col-md-12" style="display: none;">
                <div style="height: 350px">
                    <div id="line-penilaian-unit" class="apex-charts">
                    </div>
                </div>
            </div> 
        <!-- Div for Mingguan -->
            <div id="mingguan-container" class="col-md-12" style="display: none;">
                <div style="height: 350px">
                    <div id="line-penilaian-unit-mingguan" class="apex-charts"></div>
                </div>
            </div>
        <!-- Div for Bulanan -->
            <div id="bulanan-container" class="col-md-12" style="display: none;">
                <div style="height: 350px">
                    <div id="line-penilaian-unit-bulanan" class="apex-charts">
                    </div>
                </div>
            </div>  
        </div>
    </div>
</div>

<script src="{{ asset('/js/apexcharts.min.js') }}"></script>
<script src="{{ asset('/theme/cuba/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('/js/mutu-formIndikator.js?v='.rand(1,9)) }}"></script>

<script>


    $(document).ready(function() {
        var frekuensi = $('#frekuensi').val();

        if (frekuensi === 'Harian') {
            $('#harian-container').show();
            $('#mingguan-container').hide();
            $('#bulanan-container').hide();
        } else if (frekuensi === 'Mingguan'){
            $('#harian-container').hide();
            $('#mingguan-container').show();
            $('#bulanan-container').hide();
        } else if (frekuensi === 'Bulanan') {
            $('#harian-container').hide();
            $('#mingguan-container').hide();
            $('#bulanan-container').show();
        }

        
    });
</script>

