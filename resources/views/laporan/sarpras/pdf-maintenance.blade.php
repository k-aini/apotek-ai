

<table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
  
    <tr  bgcolor='#808080'>
        <td style="width: 150px;">Tanggal</td>
        <td style="width: 200px;">Nama barang</td>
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
    <td style="text-align: center;">{{ isset($val->tgl_pengecekan) ? datetime_short_id($val->tgl_pengecekan) : '' }}</td>
                    <td style="text-align: center;">{{$val->nama}}</td>
                    <td style="text-align: center;">{{ isset($val->unit->nama) ? $val->unit->nama : '' }}</td>
                    <td style="text-align: center;">{{ isset($val->keterangan) ? $val->keterangan : '' }}</td>
                    <td style="text-align: center;">{{ isset($val->pengecekan_by) ? $val->pengecekan_by : '' }}</td>
                    <td style="text-align: center;">
                        @if ($val->approval == 0)
                            Pengajuan ke Sarpras
                        @elseif ($val->approval == 1)
                            APP Unit -> K Sarpras
                        @elseif ($val->approval == 2)
                            Diterima Sarpras
                        @elseif ($val->approval == 3)
                            Tolak Sarpras
                        @elseif ($val->approval == 4)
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