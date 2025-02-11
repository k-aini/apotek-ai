<h5><center>LAPORAN KUNJUNGAN LABORATORIUM</center></h5>
<h6><center>PERIODE {{$request->tgl_mulai}} S/D {{$request->tgl_selesai}}</center></h6>
<br>
<table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
    <tr bgcolor='#808080'>
        <td style="width: 5%;">No.</td>
        <td style="width: 10%;">TGL LAHIR</td>
        <td style="width: 10%;">RM PASIEN</td>
        <td style="width: 15%;">PASIEN</td>
        <td style="width: 25%;">PRODUK</td>
        <td style="width: 5%;">X</td>
    </tr>
    @php
        $no = 1;
        $total = 0;
    @endphp
    @foreach($data as $val)
    <tr>
        <td style="text-align: center;">{{$no++}}</td>
        <td>{{ \Carbon\Carbon::parse($val['data']->TGL_LAHIR)->format('d-m-Y') }}</td>
        <td>{{ strval($val['data']->KPKD_PASIEN) }}</td>
        <td>{{$val['data']->NAMAPASIEN}}</td>
        <td>
            @if (!empty($val['data']->produk))
                <ul>
                    @foreach ($val['data']->produk as $product)
                        <li>{{ $product['FDTKDPRODUKN'] }} ({{ $product['count'] }}x)</li>
                    @endforeach
                </ul>
            @else
                N/A
            @endif
        </td>
        <td>{{$val['count']}}</td>
    </tr>
    @endforeach
    <tr>
        <td colspan="3" style="text-align: right;font-weight: bold;"> TOTAL </td>
        <td style="text-align: right;font-weight: bold;">{{number_format($total,0)}}</td>
    </tr>
</table>