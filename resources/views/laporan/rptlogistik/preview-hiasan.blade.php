<h5><center>LAPORAN TRACKING HIASAN / ASESORIS KE PASIEN</center></h5>
<h6><center>PERIODE {{ $request->tgl_mulai_hiasan }} S/D {{ $request->tgl_selesai_hiasan }}</center></h6>
<br>
<table class="table table-bordered table-sm" border="1" id="tbl-hiasan" style="width:100%;border-collapse:collapse;font-size:12px;">
    <thead>
        <tr bgcolor="#808080" style="color:white;text-align:center;">
            <td style="width:4%;">No.</td>
            <td style="width:12%;">No. Transaksi</td>
            <td style="width:9%;">No. RM</td>
            <td style="width:18%;">Nama Pasien</td>
            <td style="width:10%;">Kamar</td>
            <td style="width:9%;">Penjamin</td>
            <td style="width:18%;">Barang / Paket</td>
            <td style="width:10%;">Tgl Pemberian</td>
            <td style="width:10%;">Perawat</td>
        </tr>
    </thead>
    <tbody>
    @forelse($data as $i => $row)
    <tr>
        <td style="text-align:center;">{{ $i + 1 }}</td>
        <td>{{ $row->no_transaksi }}</td>
        <td>{{ $row->kd_pasien }}</td>
        <td>{{ $row->nama_pasien }}</td>
        <td>{{ $row->nama_kamar }}</td>
        <td style="text-align:center;">{{ $row->penjamin }}</td>
        <td>{{ $row->barang_nama }}</td>
        <td style="text-align:center;">{{ \Carbon\Carbon::parse($row->tgl_pemberian)->format('d-m-Y H:i') }}</td>
        <td>{{ $row->user ? $row->user->name : '-' }}</td>
    </tr>
    @empty
    <tr><td colspan="9" style="text-align:center;">Tidak ada data</td></tr>
    @endforelse
    </tbody>
    <tfoot>
        <tr bgcolor="#d3d3d3">
            <td colspan="8" style="text-align:right;font-weight:bold;">Total Pemberian</td>
            <td style="text-align:center;font-weight:bold;">{{ $data->count() }} item</td>
        </tr>
    </tfoot>
</table>
