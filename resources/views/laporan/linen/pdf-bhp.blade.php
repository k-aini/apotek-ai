
<h2 style="text-align: center;">Laporan Pengeluaran BHP Linen </h2>
<table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
  
    <tr  bgcolor='#808080'>
        <td style="width: 150px;">Tanggal</td>
        <td style="width: 200px;">Nama barang</td>
        <td  style="width: 50px;">Ukuran</td>
        <td  style="width: 50px;">Harga</td>
    </tr>
    
    </tr>
    @php
        
    @endphp
    @foreach($data as $val) 
    <tr>
                    <td style="text-align: center;">{{ isset($val->created_at) ? datetime_short_id($val->created_at) : '' }}</td>
                    <td style="text-align: center;">{{$val->formulaSub->bahan_nama}}</td>
                    <td style="text-align: center;">{{$val->jumlah . ' ' . $val->satuan}}</td>
                    <td style="text-align: center;">{{number_format($val->harga_total,0)}}</td>
        @endforeach
                    <tr  bgcolor='#5D94FC'>
                    <td colspan="3" style="text-align: right;">Total Harga:</td>
                    <td style="text-align: center;">{{'Rp.'. number_format($data->sum('harga_total'), 0) }}</td>
    </tr>

            
    </tr>
   
</table>
<br/>
<table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">

<tr bgcolor='#5D94FC'>
    <td style="width: 200px;">Nama Bahan</td>
    <td style="width: 200px;">Total Terpakai</td>
</tr>
@foreach($data->groupBy('formulaSub.bahan_nama') as $bahan => $items)
<tr>
    <td style="width: 200px;">{{$bahan}}</td>
    <td style="width: 200px;">{{ $items->sum('jumlah') }}</td>
</tr>
@endforeach
</table>