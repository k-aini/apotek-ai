<img src="{{ asset('storage/image/kop_atas.jpg') }}" border="0" width="100%" hight="50" class="img-rounded" align="center" />
<hr>


<body>
<h2 style="text-align: center;">LIST PESERTA RAPAT</h2>
<table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
    <tr  bgcolor='#808080'>
        <th style="width: 40px;text-align: center;">No.</th>
        <th style="width: 150px;text-align: center;">Peserta</th>
        <th style="width: 150px;text-align: center;">Unit</th>
    </tr>
    @php
        $no = 1;
    @endphp
    @foreach($peserta as $val)
    <tr>
        <td style="text-align: center;">{{$no}}</td>
        <td style="text-align: left;">{{ $val->nama }}</td>
        <td style="text-align: left;">{{ $val->unit_name }}</td>
    </tr>
    @php
        $no++;
    @endphp
    @endforeach
</table>
</body>
</html>


<img src="{{ asset('storage/image/kop_bawah.jpg') }}" border="0" width="100%" height="50" class="img-rounded" align="center" />

<script>
    window.onload = function() {
        window.print();
    };
</script>