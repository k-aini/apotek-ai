<h1 style="text-align: center;">Laporan Comstock  Menu {{$waktu_makan}} {{$tgl_mulai}} sampai {{$tgl_selesai}} Tahun {{date('Y', strtotime($tgl_selesai))}}</h1> 

<table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
    <tr  bgcolor='#808080'>
        <td style="width: 40px;">No.</td>
        <td style="width: 150px;">Tanggal</td>
        <td style="width: 200px;">Nama Pasien</td>
        <td  style="width: 50px;">Waktu Makan</td>
        <td style="width: 80px;">Makanan Pokok</td>
        <td style="width: 80px;">Makanan Hewani</td>
        <td style="width: 80px;">Makanan Nabati</td>
        <td style="width: 80px;"> Sayur</td>
        <td style="width: 120px;">PIC</td>
        
  
        
    
    </tr>
    @php
        $no = 1;
    @endphp
        @if(count($data) > 0)
            @foreach($data as $key => $val)
               
                <tr>
                    <td style="text-align: center;">{{$no}}</td>
                    <td style="text-align: center;">{{ isset($val->comstock_at) ? datetime_short_id($val->comstock_at) : '' }}</td>
                    <td style="text-align: center;">{{$val->pasien}}</td>
                    <td style="text-align: center;">{{ optional($val)->waktu_makan }}</td>
                    <td style="text-align: center;">{{ isset($val->sisa_pokok) ? $val->sisa_pokok : '' }}</td>
                    <td style="text-align: center;">{{ isset($val->sisa_hewani) ? $val->sisa_hewani : '' }}</td>
                    <td style="text-align: center;">{{ isset($val->sisa_nabati) ? $val->sisa_nabati : '' }}</td>
                    <td style="text-align: center;">{{ isset($val->sisa_sayur) ? $val->sisa_sayur : '' }}</td>
                    <td style="text-align: center;">{{$val->comstock_by}}</td>
                

                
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