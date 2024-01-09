<table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
    <tr  bgcolor='#808080'>
        <td style="width: 40px;">No.</td>
        <td style="width: 150px;">Tanggal Kasbon</td>
        <td style="width: 100px;">Unit</td>
        <td style="width: 150px;">Jumlah Kasbon</td>
        <td style="width: 120px;">Jumlah ACC</td>
        <td style="width: 80px;">Jumlah dipakai</td>
        <td style="width: 250px;">Jumlah kembali</td>
        <td style="width: 100px;">Ket Pakai</td>
        <td style="width: 150px;">Pemohon</td>
    
    </tr>
    @php
        $no = 1;
    @endphp
    @foreach($data as $val)
    <tr>
        <td style="text-align: center;">{{$no}}</td>
        <td style="text-align: center;">{{ datetime_short_id($val->tgl_kasbon) }}</td>
        <td style="text-align: center;">{{$val->unit->nama}}</td>
        <td style="text-align: center;">{{number_format($val->jumlah,0)}}</td>
        <td style="text-align: center;">{{isset($val->jumlah_acc)       ?number_format($val->jumlah_acc,0): ''}}</td>
        <td style="text-align: center;">{{isset($val->jumlah_pakai)     ?number_format($val->jumlah_pakai,0): ''}}</td>
        <td style="text-align: center;">{{isset($val->jumlah_kembali)  ? number_format($val->jumlah_kembali, 0) : '' }}</td>
        <td style="text-align: center;">{{isset($val->ket_pakai)  ?$val->ket_pakai: ''}}</td>
        <td style="text-align: center;">{{$val->pemohon}}</td> 
         

       
    </tr>
    @php
        $no++;
    @endphp
    @endforeach
</table>