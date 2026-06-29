<table id="tbl-tracking-paket" class="table table-bordered table-sm" style="font-size:12px; width:100%;">
    <thead class="table-dark">
        <tr>
            <th>Tanggal</th>
            <th>No. Rawat</th>
            <th>Nama Pasien</th>
            <th>Ruangan</th>
            <th>Asuransi</th>
            <th>Nama Paket</th>
            <th>Qty Paket</th>
            <th>Nama Barang</th>
            <th>Satuan</th>
            <th>Qty Pakai</th>
            <th>Harga Satuan</th>
            <th>Total Harga</th>
            <th>Dicatat Oleh</th>
        </tr>
    </thead>
    <tbody>
        @php $total_harga = 0; @endphp
        @forelse($data as $row)
            @php $total_harga += $row->total_harga; @endphp
            <tr>
                <td>{{ \Carbon\Carbon::parse($row->created_at)->format('d-m-Y H:i') }}</td>
                <td>{{ $row->no_rawat }}</td>
                <td>{{ $row->nama_pasien }}</td>
                <td>{{ $row->ruangan }}</td>
                <td>{{ $row->asuransi }}</td>
                <td>{{ $row->nama_paket }}</td>
                <td style="text-align:center;">{{ $row->qty_paket }}</td>
                <td>{{ $row->brgNama }}</td>
                <td style="text-align:center;">{{ $row->brgSatuan }}</td>
                <td style="text-align:center;">{{ $row->qty_pakai }}</td>
                <td style="text-align:right;">{{ number_format($row->harga_satuan, 0, ',', '.') }}</td>
                <td style="text-align:right;">{{ number_format($row->total_harga, 0, ',', '.') }}</td>
                <td>{{ $row->created_by }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="13" style="text-align:center;">Tidak ada data pada rentang tanggal tersebut.</td>
            </tr>
        @endforelse
    </tbody>
    @if(count($data) > 0)
    <tfoot>
        <tr class="table-secondary fw-bold">
            <td colspan="11" style="text-align:right;">Total</td>
            <td style="text-align:right;">{{ number_format($total_harga, 0, ',', '.') }}</td>
            <td></td>
        </tr>
    </tfoot>
    @endif
</table>
<small class="text-muted">{{ count($data) }} baris &bull; Periode: {{ $tgl_mulai }} s/d {{ $tgl_selesai }}</small>
