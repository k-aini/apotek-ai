<h1 style="text-align: center;">Laporan History Bahan keluar  </h1> 
<h4 style="text-align: center;">Periode: {{ $tgl_mulai ?? '-' }} s/d {{ $tgl_selesai ?? '-' }}</h4>

<table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
    <tr bgcolor='#808080'>
        <td style="width: 40px;">No.</td>
        <td style="width: 200px;">Nama Barang</td>
        <td style="width: 50px;">Tanggal Keluar</td>
        <td style="width: 50px;">Jumlah barang</td>
        <td style="width: 50px;">Harga</td>
        <td style="width: 80px;">User input</td>
        <td style="width: 80px;">User validasi</td> 
    </tr>
    @php
        $no = 1;
        $total_qty = 0;
        $total_semua_harga = 0;
    @endphp
    @if(count($data) > 0)
        @foreach($data as $key => $val)
            @php
                $total_qty += $val->qty;
                $total_semua_harga += $val->total_harga;
            @endphp
            <tr>
                <td style="text-align: center;">{{$no++}}</td>
                <td style="text-align: center;">{{$val->nama}}</td>
                <td style="text-align: center;">{{ $val->tgl_keluar ? \Carbon\Carbon::parse($val->tgl_keluar)->format('d-m-Y') : '' }}</td>
                <td style="text-align: center;">{{ $val->qty}}</td>
                <td style="text-align: center;">Rp {{ number_format($val->total_harga, 0, ',', '.') }},-</td>
                <td style="text-align: center;">{{$val->created_by}}</td>
                <td style="text-align: center;">{{$val->updated_by}}</td>
            </tr>
        @endforeach
        <tr>
            <td colspan="3" style="text-align: right; font-weight: bold; padding-right: 10px;">Total</td>
            <td style="text-align: center; font-weight: bold;">{{ number_format($total_qty, 0, ',', '.') }}</td>
            <td style="text-align: center; font-weight: bold;">Rp {{ number_format($total_semua_harga, 0, ',', '.') }},-</td>
            <td colspan="2"></td>
        </tr>
    @endif
</table>
