<h5><center>LAPORAN WAKTU TUNGGU LABORATORIUM</center></h5>
<h6><center>PERIODE {{ $request->tgl_mulai_wt }} S/D {{ $request->tgl_selesai_wt }}</center></h6>
<br>
<table class="table table-bordered table-sm" border="1" id="tbl-waktutunggu" style="width: 100%; border-collapse: collapse; font-size: 12px;">
    <thead>
        <tr bgcolor="#808080" style="color: white; text-align: center;">
            <td style="width: 4%;">No.</td>
            <td style="width: 14%;">No. Transaksi</td>
            <td style="width: 10%;">No. RM</td>
            <td style="width: 20%;">Nama Pasien</td>
            <td style="width: 11%;">Tanggal</td>
            <td style="width: 9%;">Jam Mulai</td>
            <td style="width: 9%;">Jam Selesai</td>
            <td style="width: 14%;">Waktu Tunggu</td>
        </tr>
    </thead>
    <tbody>
    @php $no = 1; $totalMenit = 0; $jumlahData = 0; @endphp
    @forelse($data as $row)
    @php
        $tgl        = $row->TGL_TRANSAKSI ? \Carbon\Carbon::parse($row->TGL_TRANSAKSI)->format('d-m-Y') : '-';
        $jamMulai   = $row->JAM_MULAI   ?? '-';
        $jamSelesai = $row->JAM_SELESAI ?? '-';
        $menit      = $row->MENIT_TUNGGU;
        if ($menit !== null) {
            $totalMenit += $menit;
            $jumlahData++;
            $jam     = intdiv((int)$menit, 60);
            $sisaMnt = (int)$menit % 60;
            $waktuTunggu = $jam . ' jam ' . $sisaMnt . ' menit';
        } else {
            $waktuTunggu = '-';
        }
    @endphp
    <tr>
        <td style="text-align: center;">{{ $no++ }}</td>
        <td>{{ $row->MLHNO_TRANSAKSI }}</td>
        <td>{{ $row->FTKD_PASIEN }}</td>
        <td>{{ $row->NAMAPASIEN }}</td>
        <td style="text-align: center;">{{ $tgl }}</td>
        <td style="text-align: center;">{{ $jamMulai }}</td>
        <td style="text-align: center;">{{ $jamSelesai }}</td>
        <td style="text-align: center;">{{ $waktuTunggu }}</td>
    </tr>
    @empty
    <tr>
        <td colspan="8" style="text-align: center;">Tidak ada data</td>
    </tr>
    @endforelse
    </tbody>
    @if($jumlahData > 0)
    @php
        $avgMenit = round($totalMenit / $jumlahData);
        $avgJam   = intdiv($avgMenit, 60);
        $avgSisa  = $avgMenit % 60;
    @endphp
    <tfoot>
        <tr bgcolor="#d3d3d3">
            <td colspan="7" style="text-align: right; font-weight: bold;">Rata-rata Waktu Tunggu</td>
            <td style="text-align: center; font-weight: bold;">{{ $avgJam }} jam {{ $avgSisa }} menit</td>
        </tr>
    </tfoot>
    @endif
</table>
