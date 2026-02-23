<h5><center>LAPORAN KUNJUNGAN RADIOLOGI</center></h5>
<h6><center>PERIODE {{$request->tgl_mulai}} S/D {{$request->tgl_selesai}}</center></h6>
<br>
<table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
    <tr bgcolor='#808080'>
        <td style="width: 5%;">No.</td>
        <td style="width: 12%;">TRANS</td>
        <td style="width: 10%;">TGL LAHIR</td>
        <td style="width: 10%;">RM PASIEN</td>
        <td style="width: 20%;">PASIEN</td>
        <td style="width: 10%;">TGL PERIKSA</td>
        <td style="width: 12%;">JENIS PASIEN</td>
        <td style="width: 10%;">JAM BILLING</td>
    </tr>
    @php
        $no = 1;
        $umum = 0;
        $bpjs = 0;
        $asuransi = 0;
        $bpjstk = 0;
        $total = 0;
    @endphp
    @foreach($data as $val)
    <tr>
        <td style="text-align: center;">{{$no++}}</td>
        <td>{{ $val->KPNO_TRANSAKSI }}</td>
        <td>{{ \Carbon\Carbon::parse($val->TGL_LAHIR)->format('d-m-Y') }}</td>
        <td>{{ strval($val->KPKD_PASIEN) }}</td>
        <td>{{$val->NAMAPASIEN}}</td>
        <td>{{ \Carbon\Carbon::parse($val->KPTGL_PERIKSA)->format('d-m-Y') }}</td>
        <td>{{$val->FMKCUSTN}}</td>
        <td>{{ \Carbon\Carbon::parse($val->UPDATERS)->format('H:i:s') }}</td>
    </tr>
        @php
            if($val->FMKCUST_ID == '00006'){
                $umum++;
            }
            if($val->FMKCUST_ID == '00003'){
                $asuransi++;
            }
            if($val->FMKCUST_ID == '00023'){
                $bpjs++;
            }
            if($val->FMKCUST_ID == '05'){
                $bpjstk++;
            }
        @endphp
    @endforeach
    <tr>
        <td style="text-align: right; font-weight: bold; padding-right: 20px;">TOTAL</td>
        <td colspan="5" style="text-align: right; font-weight: bold; padding-right: 20px;">
            Umum: {{ number_format($umum, 0) }} | 
            BPJS: {{ number_format($bpjs, 0) }} | 
            Asuransi: {{ number_format($asuransi, 0) }} | 
            BPJSTK: {{ number_format($bpjstk, 0) }}
        </td>
    </tr>
    
</table>