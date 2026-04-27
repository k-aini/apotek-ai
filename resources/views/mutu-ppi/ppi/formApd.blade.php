
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">





        <div class="card">
                <div class="tab-content" id="pills-icontabContent">
                    <div class="row">

                                <div class="col-sm-6">
                                    <form name="form_add_apd" id="form_add_apd" autocomplete="off" method="POST" action="{{$url}}">
                                        <div class="card">
                                            @csrf
                                            <input type="hidden" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
                                            <input type="hidden" name="editable" id="editable">
                                            <input type="hidden" name="tindakan_id" id="tindakan_id" value="{{ isset($data['tindakan_id']) ? $data['tindakan_id'] : '' }}">
                                            <input type="hidden" name="nama" id="nama" value="{{ isset($data['nama']) ? $data['nama'] : '' }}">
                                            <input type="hidden" name="unit_id" id="unit_id" value="{{ isset($data['unit_id']) ? $data['unit_id'] : '' }}">

                                                <div class="col-sm-12">
                                                    <div class="mb-3 form-group">
                                                        <label class="form-label">Tanggal</label>
                                                        <select class="form-control" name="tgl" id="tgl" required>
                                                            @php
                                                                use Carbon\Carbon;

                                                                $today = Carbon::today();

                                                                if (isset($validasi) && $validasi == 1) {
                                                                    // dari kemarin sampai 30 hari ke belakang
                                                                    $start = $today->copy()->subDays(30);
                                                                    $end   = $today->copy()->subDay(); // kemarin

                                                                    $dates = [];
                                                                    for ($d = $end->copy(); $d->gte($start); $d->subDay()) {
                                                                        $dates[] = $d->copy();
                                                                    }

                                                                } else {
                                                                    // default (3 hari terakhir)
                                                                    $dates = [
                                                                        $today->copy(),
                                                                        $today->copy()->subDay(),
                                                                        $today->copy()->subDays(2),
                                                                    ];
                                                                }
                                                            @endphp

                                                            @foreach($dates as $date)
                                                                <option value="{{ $date->format('d-m-Y') }}">
                                                                    {{ $date->format('d-m-Y') }}

                                                                    @if($date->isToday())
                                                                        (Hari Ini)
                                                                    @elseif($date->isYesterday())
                                                                        (Kemarin)
                                                                    @elseif($date->isSameDay(\Carbon\Carbon::today()->subDays(2)))
                                                                        (Dua Hari yang Lalu)
                                                                    @endif

                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="mb-3 form-group">
                                                        <label class="form-label">Waktu</label>
                                                        <input type="time" class="form-control time" name="waktu" id="waktu"  required />
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="mb-3 form-group">
                                                        <label class="form-label">Petugas</label>
                                                        <select name="petugas" id="petugas" name="petugas" class="form-select " required></select>
                                                        <input type="hidden" name="petugas_hidden" id="petugas_hidden" name="petugas" class="form-control"/>
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="mb-3 form-group">
                                                        <label class="form-label">Dokter/Parmed</label>
                                                        <input  class="form-control" type="text" name="jabatan" id="jabatan" value="{{ isset($data['jabatan']) ? $data['jabatan'] : '' }}" readonly required>
                                                        <input  class="form-control" type="hidden" name="jabatan_id" id="jabatan_id" value="{{ isset($data['jabatan_id']) ? $data['jabatan_id'] : '' }}" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="mb-3 form-group">
                                                        <label class="form-label">Keterangan</label>
                                                        <textarea rows="3" class="form-control" name="keterangan" id="keterangan">{{ isset($data['keterangan']) ? $data['keterangan'] : '' }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="mt-3 table-responsive">
                                                        <table id="table_id" class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
                                                            <tr  bgcolor='#808080'>
                                                                <td style="width: 40px;">No.</td>
                                                                <td style="width: 150px;">Jenis </td>
                                                                <td style="width: 150px;">Detail </td>
                                                                <td style="width: 100px;">status</td>
                                                                <td style="display: none;">jenis_id</td>
                                                                <td style="display: none;">jenis_sub_id</td>
                                                            </tr>
                                                            @php
                                                                $no = 1;
                                                            @endphp
                                                            @if(count($data2) > 0)
                                                            @foreach($data2 as $key => $val)
                                                            <tr>
                                                                <td style="text-align: center;">{{$no}}</td>
                                                                <td style="text-align: center;">{{ $val->jenis->nama }}</td>
                                                                <td style="text-align: center;">{{ $val->tindakan_nama_sub }}</td>
                                                                <td style="text-align: center;">
                                                                    <select name="status[{{$val->id}}]" class="form-control">
                                                                        <option value="100">Iya</option>
                                                                        <option value="0">Tidak</option>
                                                                    </select>
                                                                </td>
                                                                <td style="display: none;">{{ $val->jenis->id }}</td>
                                                                <td style="display: none;">{{ $val->jenis_id_sub }}</td>
                                                            </tr>
                                                            @php
                                                                $no++;
                                                            @endphp
                                                            @endforeach
                                                            @else
                                                            <tr>
                                                                <td style="text-align: center;" colspan="7">Tidak Ada Data</td>
                                                            </tr>
                                                            @endif
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="form-group right">
                                                        <button type="submit" class="btn btn-primary btn-sm btn-submit">
                                                            Simpan
                                                        </button>
                                                        <a href="{{url('ppi')}}" class="btn btn-light btn-sm">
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
                                        <div class="mt-12 table-responsive">
                                            <table id="tableDetail" class="display">
                                                    <thead>
                                                        <tr>
                                                            <th>Tgl Penilaian</th>
                                                            <th>Petugas</th>
                                                            <th>Keterangan</th>
                                                            <th>Nilai</th>

                                                            <th>Aksi</th>
                                                        </tr>
                                                    </thead>
                                                    <tfoot>
                                                        <tr>
                                                            <th>Tgl Penilaian</th>
                                                            <th>Petugas</th>
                                                            <th>Keterangan</th>
                                                            <th>Nilai</th>

                                                            <th>ID</th>
                                                        </tr>
                                                    </tfoot>
                                                    <tbody>
                                                    </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div style="height: 350px">

                                        <div id="line-penilaian-unit" class="apex-charts">

                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div style="height: 350px">

                                        <div id="line-penilaian-apd" class="apex-charts">

                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div style="height: 350px">

                                        <div id="line-penilaian-tangan" class="apex-charts">

                                        </div>
                                    </div>
                                </div>
                    </div>
                </div>
        </div>



     <script>
        // Function to add a leading zero if needed
        function addLeadingZero(num) {
            return (num < 10 ? '0' : '') + num;
        }

        // Get the current time
        var now = new Date();
        var hours = addLeadingZero(now.getHours());
        var minutes = addLeadingZero(now.getMinutes());

        // Set the value of the input field
        document.getElementById('waktu').value = hours + ':' + minutes;



    </script>

<script src="{{  asset('/js/apexcharts.min.js')}}"></script>
<script src="{{ asset('/theme/cuba/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{  asset('/js/ppi-formApd.js?v='.rand(1,9)) }}"></script>
