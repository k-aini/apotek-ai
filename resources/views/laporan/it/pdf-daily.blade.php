

<table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
  
    <tr  bgcolor='#808080'>
        <td style="width: 150px;">Tanggal</td>
        <td style="width: 200px;">Kegiatan</td>
        <td  style="width: 50px;">SN</td>
        <td  style="width: 50px;">Unit</td>
        <td style="width: 80px;">Keterangan</td>
        <td style="width: 80px;">PIC</td>
        <td style="width: 80px;">Status</td>
    </tr>
    
    </tr>
    @php
        
    @endphp
    @foreach($data as $val) 
    <tr>
                    <td style="text-align: center;">{{ isset($val->tanggal) ? datetime_short_id($val->tanggal) : '' }}</td>
                    <td style="text-align: center;">{{$val->activity}}</td>
                    <td style="text-align: center;">{{ isset($val->DetailBarang->brgSN) ? $val->DetailBarang->brgSN : '' }}</td>
                    <td style="text-align: center;">{{ isset($val->unit->nama) ? $val->unit->nama : '' }}</td>
                    <td style="text-align: center;">
                        @if ($val->jenis == 1)
                            Aset
                        @elseif ($val->jenis == 2)
                            NON ASET
                        @else
                            Status tidak valid
                        @endif
                    </td>
                    <td style="text-align: center;">{{ isset($val->tindakan_by) ? $val->tindakan_by : '' }}</td>
                    
                    <td style="text-align: center;">
                        @if ($val->approval == 0)
                            Pengerjaan
                        @elseif ($val->approval == 1)
                            Selesai
                        @else
                            Status tidak valid
                        @endif
                    </td>
            
    </tr>
    @php
        
    @endphp
    @endforeach
</table>