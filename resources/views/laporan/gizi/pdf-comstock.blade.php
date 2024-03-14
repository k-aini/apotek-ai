<h1 style="text-align: center;">Laporan Comstock  Menu {{$waktu_makan}} {{$tgl_mulai}} sampai {{$tgl_selesai}} Tahun {{date('Y', strtotime($tgl_selesai))}}</h1> 

<table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
    <tr  bgcolor='#808080'>
        <td style="width: 40px;">No.</td>
        <td style="width: 150px;">Tanggal</td>
        <td style="width: 200px;">Kode Pasien</td>
        <td style="width: 200px;">Nama Pasien</td>
        <td  style="width: 50px;">Waktu Makan</td>
        <td  style="width: 50px;">Bentuk Diet</td>
        <td style="width: 80px;">Makanan Pokok</td>
        <td style="width: 80px;">Makanan Hewani</td>
        <td style="width: 80px;">Makanan Nabati</td>
        <td style="width: 80px;"> Sayur</td>
        <td style="width: 80px;"> Sisa Susu</td>
        <td style="width: 80px;"> Sisa Mpasi</td>
        <td style="width: 80px;"> Rata Rata</td>
        <td style="width: 120px;">PIC</td>
        
  
        
    
    </tr>
    @php
        $no = 1;
        $totalSisaPokok = 0;
        $totalSisaHewani = 0;
        $totalSisaNabati = 0;
        $totalSisaSayur = 0;
        $totalSisaSusu = 0;
        $countCairSusu = 0;
        $totalSisaMpasi = 0;
        $countMpasi = 0;
        $bagi=0
    @endphp
        @if(count($data) > 0)
            @foreach($data as $key => $val)
               
                <tr>
                    <td style="text-align: center;">{{$no}}</td>
                    <td style="text-align: center;">{{ isset($val->comstock_at) ? datetime_short_id($val->comstock_at) : '' }}</td>
                    <td style="text-align: center;">{{$val->kd_pasien}}</td>
                    <td style="text-align: center;">{{$val->pasien}}</td>
                    <td style="text-align: center;">{{ optional($val)->waktu_makan }}</td>
                    <td style="text-align: center;">{{ optional($val)->bentuk_diet }}</td>
                    <td style="text-align: center;">{{ isset($val->sisa_pokok) ? $val->sisa_pokok : '' }}</td>
                    <td style="text-align: center;">{{ isset($val->sisa_hewani) ? $val->sisa_hewani : '' }}</td>
                    <td style="text-align: center;">{{ isset($val->sisa_nabati) ? $val->sisa_nabati : '' }}</td>
                    <td style="text-align: center;">{{ isset($val->sisa_sayur) ? $val->sisa_sayur : '' }}</td>
                    <td style="text-align: center;">{{ isset($val->sisa_susu) ? $val->sisa_susu : '' }}</td>
                    <td style="text-align: center;">{{ isset($val->sisa_mpasi) ? $val->sisa_mpasi : '' }}</td>
                    <td style="text-align: center;">{{ isset($val->rata_rata) ? $val->rata_rata : '' }}</td>
                    <td style="text-align: center;">{{$val->comstock_by}}</td>
                

                
                </tr>
            @php
                $totalSisaPokok += isset($val->sisa_pokok) ? $val->sisa_pokok : 0;
                $totalSisaHewani += isset($val->sisa_hewani) ? $val->sisa_hewani : 0;
                $totalSisaNabati += isset($val->sisa_nabati) ? $val->sisa_nabati : 0;
                $totalSisaSayur += isset($val->sisa_sayur) ? $val->sisa_sayur : 0;
                $totalSisaSusu += isset($val->sisa_susu) ? $val->sisa_susu : 0;
                $totalSisaMpasi += isset($val->sisa_mpasi) ? $val->sisa_mpasi : 0;
                    if ($val->bentuk_diet == 'Cair Susu') {
                        $countCairSusu++;
                    }
                    else if ($val->bentuk_diet == 'MP-ASI') {
                        $countMpasi++;
                    }
                    else{
                        $bagi++;
                    }

                
                $no++;
            
            @endphp
        
    @endforeach
           

        <tr>
            <td colspan="6" style="text-align: center;">Total Rata-rata</td>
            <td style="text-align: center;">{{ number_format($totalSisaPokok / $bagi, 2) . '%' }}</td>
            <td style="text-align: center;">{{ number_format($totalSisaHewani / $bagi, 2) . '%' }}</td>
            <td style="text-align: center;">{{ number_format($totalSisaNabati / $bagi, 2) . '%' }}</td>
            <td style="text-align: center;">{{ number_format($totalSisaSayur / $bagi, 2) . '%' }}</td>
            <td style="text-align: center;">
            @if ($countCairSusu > 0)
                {{ number_format($totalSisaSusu / $countCairSusu , 2) . '%' }}
            @else
                0%
            @endif
        </td>
        <td style="text-align: center;">
            @if ($countMpasi > 0)
                {{ number_format($totalSisaMpasi / $countMpasi , 2) . '%' }}
            @else
                0%
            @endif
        </td>

            <!-- <td style="text-align: center;">{{ number_format($totalSisaSusu / $countCairSusu , 2) . '%' }}</td>
            <td style="text-align: center;">{{ number_format($totalSisaMpasi / $countMpasi , 2) . '%' }}</td> -->
            <td colspan="2"></td>
        </tr>
    @else
    <tr>
        <td style="text-align: center;" colspan="7">Tidak Ada Data</td>    
    </tr>
    @endif
</table>