<h1 style="text-align: center;">Laporan Stock Bahan Gizi {{$jenis}}</h1> 

<table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
    <tr bgcolor='#808080'>
        <td style="width: 40px;">No.</td>
        <td style="width: 200px;">Nama</td>
        <td style="width: 50px;">Stock</td>
        <td style="width: 50px;">Total Stock Masuk</td>
        <td style="width: 50px;">Total Stock Keluar</td>
        <td style="width: 80px;">Total Stock Rusak</td>
        <td style="width: 80px;">Satuan</td>
        <td style="width: 80px;">Harga Stock Total</td>
    </tr>
    @php
        $no = 1;
    @endphp
    @if(count($data) > 0)
        @foreach($data as $key => $val)
            @php
                // Mengambil harga terakhir dari GiziDetail
                $hargaTerakhir = $val->GiziDetail->last()->harga ?? 0;
                // Menghitung harga stok total
                $hargaStokTotal = $hargaTerakhir * $val->stock;
            @endphp
            <tr>
                <td style="text-align: center;">{{$no++}}</td>
                <td style="text-align: center;">{{$val->nama}}</td>
                <td style="text-align: center;">{{$val->stock}}</td>
                <td style="text-align: center;">{{ optional($val)->stock_masuk }}</td>
                <td style="text-align: center;">{{ optional($val)->stock_keluar }}</td>
                <td style="text-align: center;">{{ isset($val->stock_rusak) ? $val->stock_rusak : '' }}</td>
                <td style="text-align: center;">{{ isset($val->satuan_id) ? $val->satuan_id : '' }}</td>
                <td style="text-align: center;">Rp {{ number_format($hargaStokTotal, 0, ',', '.') }},-</td>
            </tr>
        @endforeach
    @endif
</table>
