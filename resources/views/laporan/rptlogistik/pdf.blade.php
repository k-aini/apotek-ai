<table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
    <tr bgcolor='#808080'>
        <td style="width: 40px;">No.</td>
        <td style="width: 150px;">Tanggal Masuk</td>
        <td style="width: 150px;">Kode Barang</td>
        <td style="width: 120px;">Nama Barang</td>
        <td style="width: 120px;">Kategori</td>
        <td style="width: 80px;">Merk</td>
        <td style="width: 250px;">Tipe</td>
        <td style="width: 150px;">Jumlah</td>
        <td style="width: 150px;">Harga Total</td>
        <td style="width: 150px;">Suplier</td>
        <td style="width: 150px;">No RAK</td>
    </tr>
    @php
        $no = 1;
        $total = 0;
    @endphp
    @foreach($data as $val)
    <tr>
        <td style="text-align: center;">{{$no}}</td>
        <td style="text-align: center;">{{ datetime_short_id($val->brgTanggalTerima) }}</td>
        <td style="text-align: center;">{{$val->brgKode}}</td>
        <td style="text-align: center;">{{$val->brgNama}}</td>
        <td style="text-align: center;">{{$val->nama_kategori}}</td>
        <td style="text-align: center;">{{$val->brgMerk}}</td>
        <td style="text-align: center;">{{$val->brgTipe}}</td>
        <td style="text-align: center;">{{$val->qty}}</td>
        <td style="text-align: center;">{{ number_format($val->brgHarga * $val->qty, 0, ',', ',') }}</td>
        <td style="text-align: center;">{{$val->nama_suplier}}</td>  
        <td style="text-align: center;">{{$val->rak_nama}}</td>
    </tr>
    @php
        $total += $val->brgHarga * $val->qty;
        $no++;
    @endphp
    @endforeach
    <tr>
        <td colspan="7" style="text-align: right; font-weight: bold;">Total Pembelian:</td>
        <td style="text-align: center; font-weight: bold;">Rp {{ number_format($total, 0, ',', '.') }}</td>
        <td colspan="2"></td>
    </tr>
</table>
