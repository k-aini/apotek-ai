<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
<div class="card">
    <div class="tab-content" id="pills-icontabContent">
        <div class="row">
            <div class="col-sm-6">
                <form name="form_indikator" id="form_indikator" autocomplete="off" method="POST" action="{{$url}}">
                    <div class="card">
                        @csrf
                        <input type="hidden" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
                        <input type="text" name="frekuensi" id="frekuensi" value="{{ isset($data['frekuensi']) ? $data['frekuensi'] : '' }}">
                        <input type="hidden" name="idedit" id="idedit" value="">
                        <input type="hidden" name="jenis_id" id="jenis_id" value="{{ isset($data['jenis_id']) ? $data['jenis_id'] : '' }}">
                        <input type="hidden" name="nama" id="nama" value="{{ isset($data['nama']) ? $data['nama'] : '' }}">
                        <input type="hidden" name="unit_id" id="unit_id" value="{{ isset($data['unit_id']) ? $data['unit_id'] : '' }}">
                        <input type="hidden" name="standar" id="standar" value="{{ isset($data['standar']) ? $data['standar'] : '' }}">

                        <div class="col-sm-12">
                            <h6>Unit : {{$data->unit['nama']}}</h6>
                            <table class="table table-hover">
                                <tr>
                                    <td style="width: 135px;"> Jenis Indikator</td>
                                    <td>{{$data->jenis['nama']}}</td>
                                    <td style="width: 150px;">Penanggung Jawab</td>
                                    <td style="width: 220px;">{{$data['nama_pj']}}</td>
                                </tr>
                                <tr>
                                    <td>Indikator</td>
                                    <td colspan="3">{{$data['nama']}}</td>
                                </tr>
                                <tr>
                                    <td>Standar</td>
                                    <td colspan="3">: 100%</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-sm-12">
                            <label class="">Tanggal Penilaian</label>
                            <div class="input-group">
                                <div class="form-line">
                                    <input type="text" name="tgl_tran" value="{{ date('d-m-Y') }}" placeholder="Tanggal Penilaian" id="tgl_tran" class="form-control calendar" />
                                </div>
                            </div>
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
                                            <input type="text" name="num" value="" placeholder="Numerator" id="num" class="form-control" required="" />
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label class="">Denumerator</label>
                                    <small>{{$data['denum']}}</small>
                                    <div class="input-group">
                                        <div class="form-line">
                                            <input type="text" name="denum" value="" placeholder="Denumerator" id="denum" class="form-control" required="" />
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

