<table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
    <tr  bgcolor='#808080'>
        <td style="width: 40px;">No.</td>
        <td style="width: 150px;">Tanggal Mutasi</td>
        <td style="width: 250px;">Kode Barang</td>
        <td style="width: 250px;">Nama Barang</td>
        <td style="width: 80px;">Lokasi awal</td>
        <td style="width: 120px;">Lokasi Tujuan</td>
        <td style="width: 150px;">Status</td>
  
        
    
    </tr>
    @php
        $no = 1;
    @endphp
    @if(count($data) > 0)
    @foreach($data as $key => $val) 
    dd($data);
    <tr>
        <td style="text-align: center;">{{$no}}</td>
        <td style="text-align: center;">{{ datetime_short_id($val->mbTanggalMutasi) }}</td>
        <td style="text-align: center;">{{$val->mbBrgKode}}</td>
        <td style="text-align: center;">{{$val->mbBrgNama}}</td>
        <td style="text-align: center;">{{$val->mbAsalUnitNama}}</td>
        <td style="text-align: center;">{{$val->mbUnitNama}}</td>
        <td style="text-align: center;">{{$val->mbStatusMutasi}}</td>     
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