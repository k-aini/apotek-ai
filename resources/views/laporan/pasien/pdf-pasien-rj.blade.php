<table class="table table-bordered" border="1" style="width: 100%; border-collapse: collapse;">
    <tr style="background-color: #ADD8E6; font-weight: bold; text-align: center;">
        <td>No.</td>
        <td>NORM</td>
        <td>NAMA</td>
        <td>JENIS KELAMIN</td>
        <td>UMUR</td>
        <td>UMUR LENGKAP</td>
        <td>ALAMAT</td>
        <td>KECAMATAN</td>
        <td>KABUPATEN</td>
        <td>TGL KUNJUNGAN</td>
        <td>JENIS PASIEN</td>
        <td>POLI</td> 
        <td>DPJP</td> 
        <td>Kode Diagnosa</td> 
        <td>Nama Diagnosa</td>
        <td>Status Rawat</td>
        <td>Referral</td>
        <td>Total Harga</td> 
    </tr>
    @php
        $no = 1;
        $total = 0;
        $dalam_kota = 0;
        $luar_kota = 0;
    @endphp
    @foreach($data as $val)
    <tr>
        <td>{{$no}}</td>
        <td>{{$val->kode_pasien}}</td>
        <td>{{$val->NAMAPASIEN}}</td>
        <td>{{$val->jenis_kelamin}}</td>
        <td>{{$val->UMUR}}</td>
        <td>{{$val->UMUR_LENGKAP}}</td>
        <td>{{$val->ALAMAT}}</td>
        <td>{{$val->KECAMATAN}}</td>
        <td>{{$val->KABUPATEN}}</td>
        <td>{{ \Carbon\Carbon::parse($val->tgl_kunjungan)->format('d-m-Y') }}</td>
        <td>{{$val->nama_asuransi}}</td>
        <td>{{$val->poli}}</td>
        <td>{{$val->nama_dokter}}</td>
        <td>{{$val->kodeDiagnosa}}</td>
        <td>{{$val->namaDiagnosa}}</td> 
        <td>{{$val->STATUS_RAWAT}}</td>
        <td>{{$val->nama_referral}}</td>
        <td>Rp. {{ number_format($val->TOTAL_HARGA, 0, ',', '.') }},-</td>
    </tr>
    @php
        $no++;
        $total++;

        // Hitung jumlah pasien dalam kota & luar kota
        if(strtoupper(trim($val->KABUPATEN)) == 'SEMARANG') {
            $dalam_kota++;
        } else {
            $luar_kota++;
        }
    @endphp
    @endforeach

    <tr>
        <td colspan="3" style="text-align: right; font-weight: bold;">TOTAL PASIEN</td>
        <td colspan="7" style="text-align: center; font-weight: bold;">{{ number_format($total, 0) }}</td> 
    </tr>
    <tr>
        <td colspan="3" style="text-align: right; font-weight: bold;">JUMLAH PASIEN DALAM KOTA (SEMARANG)</td>
        <td colspan="7" style="text-align: center; font-weight: bold; color: green;">{{ number_format($dalam_kota, 0) }}</td>
    </tr>
    <tr>
        <td colspan="3" style="text-align: right; font-weight: bold;">JUMLAH PASIEN LUAR KOTA (≠ SEMARANG)</td>
        <td colspan="7" style="text-align: center; font-weight: bold; color: red;">{{ number_format($luar_kota, 0) }}</td>
    </tr>
</table>
