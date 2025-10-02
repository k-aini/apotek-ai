<table class="table table-bordered" border="1" style="width: 100%; border-collapse: collapse;">
    <tr style="background-color: #ADD8E6; font-weight: bold; text-align: center;">
        <td>No.</td>
        <td>PASIEN</td>
        <td>DPJP</td>
        <td>PEMBAYARAN</td>
        <td>POLY</td>
        <td>TGL PERIKSA</td>
        <td>JAM ANJUNGAN</td>
        <td>JAM ADMISI</td>
        <td>JAM POLI</td>
        <td>JAM DOKTER</td>
        <td>JAM FARMASI</td>
        <td>JAM SELESAI</td>
    </tr>
    @php
        $no = 1;
        $total = 0;
    @endphp
    @foreach($data as $key => $val)
    <tr>
        <td style="text-align: center;">{{$no}}</td>
        <td style="text-align: center;">{{$val->nama_pasien}}</td>
        <td style="text-align: center;">{{$val->nama_dokter}}</td>
        <td style="text-align: center;">{{$val->nama_asuransi}}</td>
        <td style="text-align: center;">{{$val->FMPKLINIKN}}</td>
        <td style="text-align: center;">
            {{ \Carbon\Carbon::parse($val->TGL_PERIKSA)->format('d-m-Y') }}
        </td>
        <td style="text-align: center;">{{$val->jam_ajgn}}</td> 
        <td style="text-align: center;">{{$val->jam_admisi}}</td> 
        <td style="text-align: center;">{{$val->jam_poli}}</td> 
        <td style="text-align: center;">{{$val->jam_apotik_antri}}</td> 
        <td style="text-align: center;">{{$val->jam_apotik_panggil}}</td> 
        <td style="text-align: center;">{{$val->jam_apotik_selesai}}</td> 
    </tr>
    @php
        $no++;
        $total++;
    @endphp
    @endforeach
    <tr>
        <td colspan="3" style="text-align: right; font-weight: bold;">TOTAL</td>
        <td style="text-align: center; font-weight: bold;">{{ number_format($total, 0) }}</td>
    </tr>
</table>
