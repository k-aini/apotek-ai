

<table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
  
    <tr  bgcolor='#808080'>
        <td style="width: 150px;">Tanggal</td>
        <td style="width: 150px;">Unit</td>
        <td style="width: 200px;">PJ</td>
        <td  style="width: 50px;">Keterangan</td>
        <td style="width: 80px;">Total Nilai</td>
        <td style="width: 80px;">Rata-rata</td>
    </tr>
    
    </tr>
    @php
        
    @endphp
    @foreach($data as $val) 
    <tr>
                    <td style="text-align: center;">{{ isset($val->tanggal) ? datetime_short_id($val->tanggal) : '' }}</td>
                    <td style="text-align: center;">{{$val->unit->nama}}</td>
                    <td style="text-align: center;">{{$val->pegawai->nama }}</td>
                    <td style="text-align: center;">{{$val->keterangan }}</td>
                    <td style="text-align: center;">{{$val->nilai }}</td>
                    <td style="text-align: center;">{{ number_format($val->rata_rata , 2) }}%</td>               
            
    </tr>
    @php
        
    @endphp
    @endforeach 
</table>