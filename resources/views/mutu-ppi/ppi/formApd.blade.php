
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">



    
	<div class="col-sm-12 col-xxl-6 box-col-12">
        <div class="card">
                <div class="tab-content" id="pills-icontabContent">                      
                    <div class="row">
                            
                                <div class="col-sm-6">
                                    <form name="form_add_apd" id="form_add_apd" autocomplete="off" method="POST" action="{{$url}}">
                                        <div class="card">
                                            @csrf
                                            <input type="hidden" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
                                            <input type="hidden" name="tindakan_id" id="tindakan_id" value="{{ isset($data['tindakan_id']) ? $data['tindakan_id'] : '' }}">
                                            <input type="hidden" name="nama" id="nama" value="{{ isset($data['nama']) ? $data['nama'] : '' }}">
                                            <input type="hidden" name="unit_id" id="unit_id" value="{{ isset($data['unit_id']) ? $data['unit_id'] : '' }}">
                                           
                                                <div class="col-sm-12">
                                                    <div class="form-group mb-3">
                                                        <label class="form-label">Tanggal </label>
                                                        <input type="text" class="form-control calendar" name="tgl" id="tgl" value="{{ date('d-m-Y') }}" required />
                                                    </div> 
                                                </div>     
                                                <div class="col-sm-12">
                                                    <div class="form-group mb-3">
                                                        <label class="form-label">Waktu</label> 
                                                        <input type="time" class="form-control time" name="waktu" id="waktu"  required />
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="form-group mb-3">
                                                        <label class="form-label">Petugas</label>
                                                        <select name="petugas" id="petugas" name="petugas" class="form-select " required></select>
                                                    </div>
                                                </div>  
                                                <div class="col-sm-12">
                                                    <div class="form-group mb-3">
                                                        <label class="form-label">Dokter/Parmed</label>
                                                        <input  class="form-control" type="text" name="jabatan" id="jabatan" value="{{ isset($data['jabatan']) ? $data['jabatan'] : '' }}" readonly required>
                                                        <input  class="form-control" type="hidden" name="jabatan_id" id="jabatan_id" value="{{ isset($data['jabatan_id']) ? $data['jabatan_id'] : '' }}" readonly>
                                                    </div>
                                                </div>    
                                                <div class="col-sm-12">
                                                    <div class="form-group mb-3">
                                                        <label class="form-label">Keterangan</label>
                                                        <textarea rows="3" class="form-control" name="keterangan" id="keterangan">{{ isset($data['keterangan']) ? $data['keterangan'] : '' }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="table-responsive mt-3">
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
                                        <div class="table-responsive mt-12">
                                            <table id="tableDetail" class="display">
                                                    <thead>
                                                        <tr>
                                                            <th>Tgl Penilaian</th>
                                                            <th>Keterangan</th>
                                                            <th>Nilai</th>
                                                            <th>Aksi</th>
                                                        </tr>
                                                    </thead>
                                                    <tfoot>
                                                        <tr>
                                                            <th>Tgl Penilaian</th>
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
                    </div> 
                </div>  
        </div>           
     </div>


<script>
    function updateTime() {
        var now = new Date();
        var hours = now.getHours();
        var minutes = now.getMinutes();

        // Pad single digit minutes with leading zero
        minutes = minutes < 10 ? '0' + minutes : minutes;

        // Set the value of the input field with the current time (hours and minutes)
        document.getElementById('waktu').value = hours + ':' + minutes ;
    }

    // Update the time every minute (60,000 milliseconds)
    setInterval(updateTime, 60000);

    // Initial call to update the time when the page loads
    updateTime();

//     $(function() {
//             $('#bulan_tahun').datepicker({
//                 dateFormat: 'mm-yy',
//                 changeMonth: true,
//                 changeYear: true,
//                 showButtonPanel: true,

//                 onClose: function(dateText, inst) {
//                     var month = $("#ui-datepicker-div .ui-datepicker-month :selected").val();
//                     var year = $("#ui-datepicker-div .ui-datepicker-year :selected").val();
//                     $(this).datepicker('setDate', new Date(year, month, 1));
//                 }
//             });

//             $('#bulan_tahun').focus(function () {
//                 $(".ui-datepicker-calendar").hide();
//                 $("#ui-datepicker-div").position({
//                     my: "center top",
//                     at: "center bottom",
//                     of: $(this)
//                 });
//             });
//         });
// </script>

<script src="{{  asset('/js/apexcharts.min.js')}}"></script>
<script src="{{ asset('/theme/cuba/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{  asset('/js/ppi-formApd.js?v='.rand(1,9)) }}"></script>
