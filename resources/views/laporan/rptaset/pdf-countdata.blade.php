<table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
    <tr  bgcolor='#808080'>
        <td style="width: 40px;">No.</td>
        <td style="width: 250px;">Nama Barang</td>
        <td style="width: 120px;">Jumlahbarang</td>
  
        
    
    </tr>
    @php
        $no = 1;
    @endphp
    @if(count($data) > 0)
    @foreach($data as $key => $val) 
    
    <tr>
        <td style="text-align: center;">{{$no}}</td>
        <td style="text-align: center;">{{$val->lbBrgNama}}</td>
        <td style="text-align: center;">{{$val->countnama}}</td>
    @php
        $no++;
    @endphp
    @endforeach
    @else
    <tr>
        <td style="text-align: center;" colspan="6">Tidak Ada Data</td>    
    </tr>
    @endif
</table>