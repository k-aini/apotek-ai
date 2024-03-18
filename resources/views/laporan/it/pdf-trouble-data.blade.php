

<table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
  
    <tr  bgcolor='#808080'>
        <td style="width: 150px;">Tanggal</td>
        <td style="width: 200px;">Jenis Aplikasi</td>
        <td  style="width: 50px;">Unit</td>
        <td style="width: 80px;">Keterangan</td>
        <td style="width: 80px;">Tindakan</td>
        <td style="width: 80px;">Status</td>
    </tr>
    
    </tr>
    @php
        
    @endphp
    @foreach($data as $val)  
    <tr>
    <td style="text-align: center;">{{ isset($val->tanggal) ? datetime_short_id($val->tanggal) : '' }}</td>
                    <td style="text-align: center;">{{$val->aplikasi->nama}}</td>
                    <td style="text-align: center;">{{ isset($val->unit->nama) ? $val->unit->nama : '' }}</td>
                    <td style="text-align: center;">{{ isset($val->ket_trouble) ? $val->ket_trouble : '' }}</td>
                    <td style="text-align: center;">{{ isset($val->tindakan_by) ? $val->tindakan_by : '' }}</td>
                    <td style="text-align: center;">
                        @if ($val->approval == 0)
                            Pengerjaan oleh IT
                        @else
                            Selesai
                        @endif
                    </td>
            
    </tr>
    @php
        
    @endphp
    @endforeach
</table>