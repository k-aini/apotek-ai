<table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
    <tr  bgcolor='#808080'>
        <td style="width: 40px;">No.</td>
        <td style="width: 150px;">Tanggal Masuk</td>
        <td style="width: 150px;">Kode Barang</td>
        <td style="width: 120px;">Nama Barang</td>
        <td style="width: 80px;">Unit</td>
        <td style="width: 150px;">Jumlah</td>
        <td style="width: 100px;">Gambar</td>
    
    </tr>
    @php
        $no = 1;
    @endphp
    @foreach($data as $val)
    <tr>
        <td style="text-align: center;">{{$no}}</td>
        <td style="text-align: center;">{{$val->tanggal}}</td>
        <td style="text-align: center;">{{$val->brgKode}}</td>
        <td style="text-align: center;">{{$val->nmBarang}}</td>
        <td style="text-align: center;">{{$val->unit->nama}}</td>
        <td style="text-align: center;">{{$val->qty}}</td>  
        <td style="text-align: center;"><img src="/storage/image/{{ $val->logistik->jenis->image ?? 'image-14.png'}}" alt="image" height="42" width="42"></td> 
         

       
    </tr>
    @php
        $no++;
    @endphp
    @endforeach
</table>