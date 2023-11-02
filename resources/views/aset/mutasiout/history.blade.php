<h4 style="align :center;">HISTORY MUTASI ASET</h4>
<table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
    <tr  bgcolor='#808080'>
        <td style="width: 40px;">No.</td>
        <td style="width: 150px;">Tanggal Mutasi</td>
        <td style="width: 150px;">Kode Barang</td>
        <td style="width: 120px;">Nama Barang</td>
        <td style="width: 120px;">Tipe</td>
        <td style="width: 120px;">Merk</td>
        <td style="width: 80px;">Asal Unit</td>
        <td style="width: 250px;">Unit Sekarang</td> 
        <td style="width: 250px;">No SN</td>
    
    </tr>
    @php
        $no = 1;
    @endphp
    @foreach($data as $val)
    <tr>
        <td style="text-align: center;">{{$no}}</td>
        <td style="text-align: center;">{{ datetime_short_id($val->mbTanggalMutasi) }}</td>
        <td style="text-align: center;">{{$val->mbBrgKodeMutasi}}</td>
        <td style="text-align: center;">{{$val->mbBrgNama}}</td>
        <td style="text-align: center;">{{$val->barang->brgTipe}}</td>
        <td style="text-align: center;">{{$val->barang->brgMerk}}</td>
        <td style="text-align: center;">{{$val->mbAsalUnitNama}}</td>
        <td style="text-align: center;">{{$val->mbUnitNama}}</td>
        <td style="text-align: center;">{{$val->barang->brgSN}}</td>
    </tr>
    @php
        $no++;
    @endphp
    @endforeach 
</table>