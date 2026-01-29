<h1 style="text-align: center; font-size: 14pt;">
    Laporan Stock Logistik 
</h1>
<h3 style="text-align: center; font-size: 11pt;">
    Periode: {{ $tanggalAwal }} s/d {{ $tanggalAkhir }}
</h3>



<table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
    <tr bgcolor='#808080'>
        <td style="width: 40px;">No.</td>
        <td style="width: 40px;">Nama Barang</td>
        <td style="width: 40px;">Golongan</td>
        <td style="width: 40px;">Type</td>
        <td style="width: 40px;">Rack</td>
        <td style="width: 50px;">Stock Awal</td>
        <td style="width: 50px;">Total Stock Masuk</td>
        <td style="width: 50px;">Total Stock Keluar</td>
        <td style="width: 50px;">Stock Sekarang</td>
        <td style="width: 50px;">Satuan</td>
        <td style="width: 50px;">Supplier</td>
        <td style="width: 80px;">Harga Satuan</td>
        <td style="width: 80px;">Harga Total</td>
    </tr>

    @php $no = 1; @endphp
    
    @foreach($data as $val)
    <tr>
        <td style="text-align:center;">{{ $no++ }}</td>
        <td style="text-align:center;">{{ $val->nama_barang }}</td>
        <td style="text-align:center;">{{ $val->nama_golongan }}</td>
        <td style="text-align:center;">{{ $val->brgTipe }}</td>
        <td style="text-align:center;">{{ $val->nama_rak }}</td>
        <td style="text-align:center;">{{ $val->saldo_awal }}</td>
        <td style="text-align:center;">{{ $val->masuk_periode }}</td>
        <td style="text-align:center;">{{ $val->keluar_periode }}</td>
        <td style="text-align:center; font-weight:bold;">{{ $val->saldo_akhir }}</td>
        <td style="text-align:center;">{{ $val->brgSatuan }}</td>
        <td style="text-align:center;">{{ $val->supplier_nama }}</td>

        <td style="text-align:right;">
            Rp {{ number_format($val->harga_satuan,0,',','.') }}
        </td>

        <td style="text-align:right; font-weight:bold;">
            Rp {{ number_format($val->saldo_akhir * $val->harga_satuan,0,',','.') }}
        </td>
    </tr>
    @endforeach
</table>


