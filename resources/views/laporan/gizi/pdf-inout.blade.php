<table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
    <tr  bgcolor='#808080'>
        <td style="width: 40px;">No.</td>
        <td style="width: 150px;">Tanggal</td>
        <td style="width: 250px;">Jenis Barang</td>
        <td>nama</td>
        <td style="width: 80px;">Jumlah Barang</td>
        <td style="width: 120px;">Satuan</td>
  
        
    
    </tr>
    @php
        $no = 1;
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
</table>