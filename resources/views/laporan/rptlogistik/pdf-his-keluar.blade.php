<table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
    <tr bgcolor='#808080'>
        <td style="width: 40px;">No.</td>
        <td style="width: 100px;">Kode</td>
        <td style="width: 200px;">Nama</td>
        <td style="width: 50px;">Tanggal Beli</td>
        <td style="width: 50px;">Jumlah</td>
        <td style="width: 50px;">Unit</td>
        <td style="width: 80px;">User Input</td>
        <td style="width: 80px;">User Approval</td>
    </tr>
    @php
        $no = 1;
        $total_jumlah = 0;
        $total_harga = 0;
    @endphp
    @if(count($data) > 0)
        @foreach($data as $val)
            @php
                $total_jumlah += $val->qty ?? 0;
                $total_harga += $val->total_harga ?? 0;
            @endphp
            <tr>
                <td style="text-align: center;">{{$no++}}</td>
                <td style="text-align: center;">{{$val->brgKode}}</td>
                <td style="text-align: center;">{{ $val->barang->brgNama ?? '-' }}</td>
                <td style="text-align: center;">{{$val->tgl_mutasi}}</td>
                <td style="text-align: center;">{{ $val->qty ?? '' }}</td>
                <!-- <td style="text-align: center;">Rp {{ number_format($val->total_harga, 0, ',', '.') }},-</td> -->
                <td style="text-align: center;">{{ $val->unit->nama ?? '' }}</td>
                <td style="text-align: center;">{{ $val->created_by ?? '' }}</td>
                <td style="text-align: center;">{{ $val->approval2_by ?? '' }}</td>
            </tr>
        @endforeach
        <!-- Baris total jumlah dan total harga -->
        <tr bgcolor='#d3d3d3' style="font-weight: bold;">
            <td colspan="4" style="text-align: right;">Total Jumlah Barang:</td>
            <td style="text-align: center;">{{ $total_jumlah }}</td>
            <td style="text-align: center;">Rp {{ number_format($total_harga, 0, ',', '.') }},-</td>
            <td colspan="2"></td>
        </tr>
    @endif
</table>
