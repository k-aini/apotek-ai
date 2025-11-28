<h1 style="text-align: center;">Laporan History Bahan keluar  </h1> 

<table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
    <tr bgcolor='#808080'>
        <td style="width: 40px;">No.</td>
        <td style="width: 200px;">Nama Barang</td>
        <td style="width: 50px;">Tanggal pembelian</td>
        <td style="width: 50px;">Jumlah barang</td>
        <td style="width: 50px;">Harga</td>
        <td style="width: 80px;">User input</td>
        <td style="width: 80px;">User validasi</td>
    </tr>
    @php
        $no = 1;
    @endphp
    @if(count($data) > 0)
        @foreach($data as $key => $val)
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
    @endif
</table>
