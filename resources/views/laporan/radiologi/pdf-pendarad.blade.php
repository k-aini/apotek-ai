<h5><center>LAPORAN PENDAPATAN RADIOLOGI</center></h5>
<h6><center>PERIODE {{$request->tgl_mulai}} S/D {{$request->tgl_selesai}}</center></h6>
<br>
<table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
    <tr bgcolor='#808080'>
        <td style="width: 5%;">No.</td>
        <td style="width: 10%;">TGL PERIKSA</td>
        <td style="width: 10%;">RM PASIEN</td>
        <td style="width: 25%;">PASIEN</td>
        <td style="width: 10%;">JENIS PEMERIKSAAN</td>
        <td style="width: 10%;">RADIOGRAFER</td>
        <td style="width: 10%;">RADIOLOG</td>
        <td style="width: 10%;">KET</td>
        <td style="width: 10%;">TARIF</td>
    </tr>
    @php
        $no = 1;
        $notarif = 1;
        $nopas = 1;
        $total = 0;
        $totalpas = 0;
        $ar_tarif = [];
        $ar_pas = [];
    @endphp
    @foreach($data as $val)
    <tr>
        <td style="text-align: center;">{{$no++}}</td>
        <td>{{ \Carbon\Carbon::parse($val->FTTGL_TRANSAKSI)->format('d-m-Y') }}</td>
        <td>{{ strval($val->FTKD_PASIEN) }}</td>
        <td>{{$val->NAMAPASIEN}}</td>
        <td>{{$val->FDTKDPRODUKN}}</td>
        <td>{{$val->USERRS}}</td>
        <td>{{$val->FMDDOKTERN}}</td>
        <td>{{$val->CUSNAME}}</td>
        {{-- <td>{{ number_format($val->FDTHARGA, 0, '', '.') }}</td> --}}
        <td>{{ $val->FDTHARGA}}</td>
    </tr>
        @php
            $total += $val->FDTHARGA;

            if (isset($ar_tarif[$val->FDTKDPRODUKN])) {
                $ar_tarif[$val->FDTKDPRODUKN] += $val->FDTHARGA;
            } else {
                $ar_tarif[$val->FDTKDPRODUKN] = $val->FDTHARGA;
            }

            if (isset($ar_pas[$val->FDTKDPRODUKN])) {
                $ar_pas[$val->FDTKDPRODUKN] += 1;
            } else {
                $ar_pas[$val->FDTKDPRODUKN] = 1;
            }
        @endphp
    @endforeach
    <tr>
        <td colspan="8" style="text-align: right; font-weight: bold; padding-right: 20px;">TOTAL</td>
        <td style="text-align: left; font-weight: bold; padding-right: 20px;">{{ number_format($total, 0, ',', '.') }} </td>
    </tr>
</table>

<br><br>

<div class="row">
    <div class="col-md-6 col-sm-6">
        <table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
            <tr bgcolor='#808080'>
                <td style="width: 5%;">No.</td>
                <td style="width: 20%;">Jenis Pemeriksaan</td>
                <td style="width: 8%;">Total Tarif</td>
            </tr>
            @foreach($ar_tarif as $tarif => $sumtarif)
            <tr>
                <td style="text-align: center;">{{$notarif++}}</td>
                <td>{{$tarif}}</td>
                {{-- <td>{{ number_format($sumtarif, 0, ',', '.') }}</td> --}}
                <td>{{$sumtarif}}</td>
            </tr>
            @endforeach
            <tr>
                <td colspan="2" style="text-align: right; font-weight: bold; padding-right: 20px;">TOTAL</td>
                <td style="text-align: left; font-weight: bold; padding-right: 20px;">{{ number_format($total, 0, ',', '.') }} </td>
            </tr>
        </table>
    </div>
    <div class="col-md-6 col-sm-6">
        <table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
            <tr bgcolor='#808080'>
                <td style="width: 5%;">No.</td>
                <td style="width: 20%;">Jenis Pemeriksaan</td>
                {{-- <td style="width: 20%;">Jenis</td> --}}
                <td style="width: 8%;">Total Pasien</td>
            </tr>
            @foreach($ar_pas as $pas => $sumpas)
            <tr>
                <td style="text-align: center;">{{$nopas++}}</td>
                <td>{{$pas}}</td>
                {{-- <td>{{$jenis}}</td> --}}
                <td>{{ number_format($sumpas, 0, ',', '.') }}</td>
            </tr>
            @php
                $totalpas += $sumpas;
            @endphp
            @endforeach
            <tr>
                <td colspan="2" style="text-align: right; font-weight: bold; padding-right: 20px;">TOTAL</td>
                <td style="text-align: left; font-weight: bold; padding-right: 20px;">{{ number_format($totalpas, 0, ',', '.') }} </td>
            </tr>
        </table>
    </div>
</div>