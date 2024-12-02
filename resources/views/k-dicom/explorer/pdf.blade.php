<style>
    #headerind {
        text-align: center;
        margin-bottom: 0px;
    }
    #headereng {
        text-align: center;
        font-style: italic;
        margin-top: 0;
    }
    td {
        font-size: 12px; 
    }

    hr {
        border: 2px solid #999999; /* Garis tebal dengan warna #999999 */
        margin: 20px 0; /* Margin atas dan bawah garis */
    }
</style>
<h3 id="headerind"><strong>HASIL PEMERIKSAAN RADIOLOGI</strong></h3>
<h4 id="headereng"><small>RADIOLOGY RESULT EXAMINATION<small></h4>

<table width="100%" border="0"> 
    <tr>
        <td width="12%">Nama Pasien</td>
        <td width="2%">:</td>
        <td width="20%">{{$data[0]->patNmBaca}}</td>
        <td width="15%">No Transaksi</td>
        <td width="2%">:</td>
        <td width="20%">{{$data[0]->bilNoTrans}}</td>
    </tr>
    <tr>
        <td width="12%" style="font-style:italic;"><small>Patient Name</small></td>
        <td width="2%"></td>
        <td width="20%"></td>
        <td width="15%" style="font-style:italic;"><small>Transaction Number<small></td>
        <td width="2%"></td>
        <td width="20%"></td>
    </tr>
    
    <tr>
        <td width="12%">No.Rekam Medik</td>
        <td width="2%">:</td>
        <td width="20%">{{$data[0]->patIdBaca}}</td>
        <td width="15%">Ruang</td>
        <td width="2%">:</td>
        <td width="20%">-</td>
    </tr>
    <tr>
        <td width="12%" style="font-style:italic;"><small>Medical Record Number</small></td>
        <td width="2%"></td>
        <td width="20%"></td>
        <td width="15%" style="font-style:italic;"><small>Room<small></td>
        <td width="2%"></td>
        <td width="20%"></td>
    </tr>

    <tr>
        <td width="12%">Tgl Lahir</td>
        <td width="2%">:</td>
        <td width="20%">{{ date('d-m-Y', strtotime($data[0]->additional_data->TGL_LAHIR)) }}</td>
        <td width="15%">Dokter Pengirim</td>
        <td width="2%">:</td>
        <td width="20%">{{$data[0]->additional_data->KPKD_DOKTERPENGIRIMN}}</td>
    </tr>
    <tr>
        <td width="12%" style="font-style:italic;"><small>Medical Record Number</small></td>
        <td width="2%"></td>
        <td width="20%"></td>
        <td width="15%" style="font-style:italic;"><small>Room<small></td>
        <td width="2%"></td>
        <td width="20%"></td>
    </tr>

    <tr>
        <td width="12%">Jenis Kelamin</td>
        <td width="2%">:</td>
        <td width="20%">{{ ($data[0]->additional_data->JENIS_KELAMIN == 1) ? "Pria/Man" : "Wanita/Woman" }}</td>
        <td width="15%">Dokter Penanggung Jawab</td>
        <td width="2%">:</td>
        <td width="20%">{{$data[0]->additional_data->FMDDOKTERN}}</td>
    </tr>
    <tr>
        <td width="12%" style="font-style:italic;"><small>Gender</small></td>
        <td width="2%"></td>
        <td width="20%"></td>
        <td width="15%" style="font-style:italic;"><small>Head of Radiology<small></td>
        <td width="2%"></td>
        <td width="20%"></td>
    </tr>

    <tr>
        <td width="12%">Tanggal Periksa</td>
        <td width="2%">:</td>
        <td width="20%">{{ date('d-m-Y', strtotime($data[0]->bilTglTrans)) }} ( {{ date('H:i:s', strtotime($data[0]->last_updated)) }} WIB )</td>
        <td width="15%">Halaman</td>
        <td width="2%">:</td>
        <td width="20%">1</td>
    </tr>
    <tr>
        <td width="12%" style="font-style:italic;"><small>Date</small></td>
        <td width="2%"></td>
        <td width="20%"></td>
        <td width="15%" style="font-style:italic;"><small>Page Number<small></td>
        <td width="2%"></td>
        <td width="20%"></td>
    </tr>
</table>
<hr>
{{-- {!! html_entity_decode($data[0]->tempBaca) !!} --}}
{{-- {{ $data[0]->tempBaca }} --}}
<div style="font-size: 12px;">
    {!! $bacaan !!}
</div>
<hr>

<table width="100%" border="0">
    <tr>
        <td style="text-align:left;">GAMBAR HASIL PEMERIKSAAN</td>
        <td style="text-align:right;">Semarang, {{date('d-m-Y', strtotime($data[0]->bilTglTrans))}}</td>
    </tr>
    <tr>
        @if(!empty($barcode))
            <td style="text-align:left;">
                <img src="{{ $barcode }}" alt="Barcode" style="width:15%; height:15%;"> 
            </td>
        @else
            <td style="text-align:left;">
                
            </td>
        @endif
        <td style="text-align:right;"><img src={{$ttd}} alt="ttddr" style="width:15%;height:15%;"><td>
    </tr>
    <tr>
        <td style="text-align:left;">Scan Untuk Melihat Gambar nya</td>
        <td style="text-align:right;">{{$data[0]->additional_data->FMDDOKTERN}}</td>
    </tr>
</table>

<p><small>Hasil pemeriksaan Radiologi ini adalah bagian dari <strong>DOKUMEN REKAM MEDIK</strong>. mohon dijaga kerahasiaannya.</small></p>