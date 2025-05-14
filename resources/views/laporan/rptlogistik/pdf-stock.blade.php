<h1 style="text-align: center;">Laporan Stock Logistik</h1>

<table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
    <tr bgcolor='#808080'>
        <td style="width: 40px;">No.</td>
        <td style="width: 100px;">jenis</td>
        <td style="width: 100px;">Type</td>
        <td style="width: 200px;">Nama</td>
        <td style="width: 50px;">Stock</td>
        <td style="width: 50px;">Total Stock Masuk</td>
        <td style="width: 50px;">Total Stock Keluar</td>
        <td style="width: 80px;">Satuan</td>
        <td style="width: 80px;">Harga Satuan</td>
        <td style="width: 80px;">Harga Stock Total</td>
        <td style="width: 80px;">RAK</td>
        <td style="width: 80px;">Suplier</td>
    </tr>
    @php
        $no = 1;
    @endphp
    @if(count($data) > 0)
        @foreach($data as $val)
            @php
                // Calculate Harga Stock Total
                $hargaStokTotal = $val->brgStok * $val->brgHarga;
            @endphp
            <tr>
                <td style="text-align: center;">{{$no++}}</td>
                <td style="text-align: center;">{{$val->brgJenis}}</td>
                <td style="text-align: center;">{{$val->type}}</td>
                <td style="text-align: center;">{{$val->brgNama}}</td>
                <td style="text-align: center;">{{$val->brgStok}}</td>
                <td style="text-align: center;">{{ $val->qty ?? '' }}</td>
                <td style="text-align: center;">{{ $val->qtyKeluar ?? '' }}</td>
                <td style="text-align: center;">{{ $val->brgSatuan ?? '' }}</td>
                <td style="text-align: center;">Rp {{ number_format($val->brgHarga, 0, ',', '.') }},-</td>
                <td style="text-align: center;">Rp {{ number_format($hargaStokTotal, 0, ',', '.') }},-</td>
                <td style="text-align: center;">{{ $val->nama_rak ?? '' }}</td>
                <td style="text-align: center;">{{ $val->nama_sup ?? '' }}</td>
            </tr>
        @endforeach
    @endif
</table>
