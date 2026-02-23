<h5><center>LAPORAN TOTAL PASIEN</center></h5>
<h6><center>PERIODE {{$request->tgl_mulai}} S/D {{$request->tgl_selesai}}</center></h6>
<br>
<table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
    <tr bgcolor='#808080'>
        <td rowspan="2" style="width: 5%;">No.</td>
        <td rowspan="2" style="width: 25%;">UNIT</td>
        <td colspan="2" style="width: 25%;">KUNJUNGAN PASIEN DALAM KOTA</td>
        <td colspan="2" style="width: 25%;">KUNJUNGAN PASIEN LUAR KOTA</td>
        <td rowspan="2" style="width: 10%;">JUMLAH</td>
    </tr>
    <tr bgcolor='#808080'>
        <td>LAKI-LAKI</td>
        <td>PEREMPUAN</td>
        <td>LAKI-LAKI</td>
        <td>PEREMPUAN</td>
    </tr>
    @php
        $no = 1;
        $lks = 0;
        $pers = 0;
        $lkns = 0;
        $perns = 0;
        $total = 0;
        foreach ($data as $key => $val) {
            if($val->KABUPATEN == 'SEMARANG' || $val->KABUPATEN == 'KAB SEMARANG'){
                if($val->JENIS_KELAMIN == 1){
                    $lks++;
                }
                else{
                    $pers++;
                }
            }
            else{
                if($val->JENIS_KELAMIN == 1){
                    $lkns++;
                }
                else{
                    $perns++;
                }
            }
            $total++;
        }
    @endphp
    <tr>
        <td style="width: 5%;">1. </td>
        <td style="width: 25%;">RADIOLOGI</td>
        <td style="width: 10%;">{{$lks}}</td>
        <td style="width: 10%;">{{$pers}}</td>
        <td style="width: 10%;">{{$lkns}}</td>
        <td style="width: 10%;">{{$perns}}</td>
        <td style="width: 10%;">{{$total}}</td>
    </tr>
</table>