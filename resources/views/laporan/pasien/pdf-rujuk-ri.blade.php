<table class="table table-bordered" border="1" style="width: 100%; border-collapse: collapse;">
    <tr style="background-color: #ADD8E6; font-weight: bold; text-align: center;">
        <td>No.</td>
        <td>NO RM</td>
        <td>JENIS KELAMANIN</td>
        <td>UMUR</td>
        <td>UMUR LENGKAP</td>
        <td>DIAGNOSA</td>
        <td>TANGGAL</td>
        <td>D. PERUJUK</td>
        <td>DPJP</td>
        <td>JENIS PASIEN</td>
        <td>DARI</td>
        <td>KECAMATAN</td>
        <td>KABUPATEN</td>
        @if($request->sumber_data == 'BRJ' && $request->jenis_pasien_rujuk == 1)
        <td>RUJUKAN</td>
        @endif
    </tr>
    @php
        $no = 1;
        $total = 0;
        $dalam_kota = 0;
        $luar_kota = 0;
    @endphp
    @foreach($data as $val)
    <tr>
        <td style="text-align: center;">{{$no}}</td>
        <td style="text-align: center;">{{$val->NORM}}</td>
        <td style="text-align: center;">{{$val->jenkel}}</td>
        <td style="text-align: center;">{{$val->UMUR}}</td>
        <td style="text-align: center;">{{$val->UMUR_LENGKAP}}</td>
        <td style="text-align: center;">{{$val->DIAGNOSA}}</td>
        <td style="text-align: center;">
            {{ \Carbon\Carbon::parse($val->DATE)->format('d-m-Y') }}
        </td>
        <td style="text-align: center;">{{$val->dokter_perunjuk}}</td> 
        <td style="text-align: center;">{{$val->DPJP}}</td>
        <td style="text-align: center;">{{$val->Jenis_pasien}}</td>
        <td style="text-align: center;">{{$val->rujukan_dari}}</td>
        <td style="text-align: center;">{{$val->KECAMATAN}}</td>
        <td style="text-align: center;">{{$val->kabupaten}}</td>
        @if($request->sumber_data == 'BRJ' && $request->jenis_pasien_rujuk == 1)
        <td style="text-align: center;">{{$val->RUJUK_FKTP}}</td>
        @endif
    </tr>
    @php
        $no++;
        $total++;

        // Hitung jumlah pasien dalam kota & luar kota
        if(strtoupper(trim($val->kabupaten)) == 'SEMARANG') {
            $dalam_kota++;
        } else {
            $luar_kota++;
        }
    @endphp
    @endforeach

    <tr>
        <td colspan="3" style="text-align: right; font-weight: bold;">TOTAL PASIEN</td>
        <td  colspan="7" style="text-align: center; font-weight: bold;">{{ number_format($total, 0) }}</td>
    </tr>
    <tr>
        <td colspan="3" style="text-align: right; font-weight: bold;">JUMLAH PASIEN DALAM KOTA (SEMARANG)</td>
        <td colspan="7" style="text-align: center; font-weight: bold; color: green;">{{ number_format($dalam_kota, 0) }}</td>
    </tr>
    <tr>
        <td colspan="3" style="text-align: right; font-weight: bold;">JUMLAH PASIEN LUAR KOTA (≠ SEMARANG)</td>
        <td colspan="7" style="text-align: center; font-weight: bold; color: red;">{{ number_format($luar_kota, 0) }}</td>
    </tr>
</table>
