
<table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
    <tr  bgcolor='#808080'>
        <td style="width: 40px;">No.</td>
        <td style="width: 150px;">Tanggal</td>
        <td style="width: 100px;">Jenis Barang</td>
        <td style="width: 250px;">Nama</td>
        <td style="width: 80px;">Jumlah Barang</td>
        <td style="width: 120px;">Satuan</td>
        <td style="width: 120px;">Harga Satuan</td>
        <td style="width: 120px;">Total Harga</td>
        
        @if($mutasi == 1)
        <td>Suplier</td> 
        @endif
  
        
    
    </tr>
    @php
        $no = 1;
        $total_harga = 0; 
    @endphp
    @if(count($data) > 0)
    @foreach($data as $key => $val) 
    <tr>
        <td style="text-align: center;">{{$no}}</td>
        <td style="text-align: center;">{{ datetime_short_id($val->tanggal) }}</td>
        <td style="text-align: center;">{{$val->jenis->nama}}</td>
        <td style="text-align: center;">{{$val->nama}}</td>
        <td style="text-align: center;">{{$val->qty}}</td>
        <td style="text-align: center;">{{$val->satuan}}</td>
        <td style="text-align: left;">Rp {{ number_format(($val->total_harga / max($val->qty, 1)), 2, ',', '.') }},-</td>
        <td style="text-align: left;">Rp {{ number_format($val->total_harga, 0, ',', '.') }},-</td>
       
        @if($mutasi == 1)
        <td style="text-align: center;">{{$val->supplier->nama}}</td>
        @endif

        <?php $total_harga += $val->total_harga; ?> 
    </tr>
    @php
        $no++;
    @endphp
    @endforeach
    @else
    <tr>
        <td style="text-align: center;" colspan="7">Tidak Ada Data</td>    
    </tr>
    @endif

    <tr>
        <td colspan="{{ $mutasi == 1 ? '6' : '5' }}">Total Harga</td>
        <td style="text-align: left;" colspan="3">Rp {{ number_format($total_harga, 0, ',', '.') }},-</td>
    </tr>
</table>
