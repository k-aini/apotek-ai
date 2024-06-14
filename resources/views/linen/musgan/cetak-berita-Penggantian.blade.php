
<body>
<hr>
<h2 style="text-align: center;"><strong><u>Berita Acara Penggantian Linen</u></strong></h2>
  <p style="text-align: center;">Nomor:{{$data->first()->no_berita}} </p>

<table width="100%" border="0" style="font-size: 20px;">
  <tbody>
    <tr>
    <td width="10%"> </td>
<td width="10%" > </td>
      <td width="13%"> </td>
      <td width="11%"> </td>
      <td width="21%"></td>
      <td width="18%"> </td>
      <td width="20%"> </td>
      <td width="11%"> </td>
      <td width="10%"> </td>
</tr>
    <tr>
    <td> </td>
      <td colspan="7">Pada Hari ini :</td>
    </tr>
    <tr>
    <td> </td>
      <td>&nbsp;</td>
      <td>Hari</td>
      <td>:</td>
      <td>{{ \Carbon\Carbon::parse($data->first()->tgl_berita)->translatedFormat('l') }}</td>
      <td></td>
      <td></td>
      <td></td>
      <td> </td>
    </tr>
    <tr>
    <td> </td>
      <td>&nbsp;</td>
      <td>Tanggal</td>
		<td>:</td>
		<td>{{ \Carbon\Carbon::parse($data->first()->tgl_berita)->locale('id')->format('d-m-Y') }}</td>
      <td colspan="2">&nbsp;</td>
      
      <td> </td>
      <td> </td>
</tr>
    <tr>
    <td> </td>
      <td> </td>
      <td> </td>
      <td> </td>
      <td></td>
      <td> </td>
      <td> </td>
      <td> </td>
      <td> </td>
</tr>
    <tr>
    <td> </td>
      <td> </td>
      <td>Tempat </td>
      <td>:</td>
      <td colspan="3" >Unit Linen RS Keluarga Sehat III Semarang</td>
      <td> </td>
</tr>
    <tr>
    <td> </td>
	    <td height="20"></td>
	    <td colspan="6">&nbsp;</td>
      <td> </td>
    </tr>
    <tr>
    <td> </td>
      <td colspan="7">Telah dilakukan Pengantian Linen  dengan daftar sebagai berikut :</td>
      <td> </td>
    </tr>
	  <tr>
    <td> </td>
      <td colspan="7"><br>
        <br>
          <table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
              <tbody>
                  <tr>
                      <td style="text-align: center;">No</td>
                      <td style="text-align: center;">Nama Bahan</td>
                      <td style="text-align: center;">Jumlah</td>
                      <td style="text-align: center;">Ukuran</td>
                      <td style="text-align: center;">Harga</td>
                      <td style="text-align: center;">Alasan</td>
                  </tr>
                  @php
                      $no = 1;
                      $totalHarga = 0; // Inisialisasi total harga
                  @endphp
                  @foreach($tabel as $val)
                  <tr>
                      <td style="text-align: center;">{{$no}}</td>
                      <td style="text-align: left;">{{ $val->nama }}</td>
                      <td style="text-align: center;">{{ $val->qty }}</td>
                      <td style="text-align: center;">{{ $val->ukuran }}</td>
                      <td style="text-align: center;">{{ 'Rp ' . number_format($val->total_harga, 0, ',', '.') }}</td>
                      <td style="text-align: center;">{{ $val->keterangan }}</td>
                    </tr>
                  @php
                      $no++;
                      $totalHarga += $val->total_harga; // Menambahkan harga ke total
                  @endphp
                  @endforeach
                  <tr>
                      <td colspan="4" style="text-align: right; font-weight: bold;">Jumlah Total</td>
                      <td colspan="2" style="text-align: center; font-weight: bold;">{{ 'Rp ' . number_format($totalHarga, 0, ',', '.') }}</td>
                  </tr>
              </tbody>
          </table>

		  
	  </td>
    <td> </td>
    </tr>
	  <tr>
    <td> </td>
      <td> </td>
      <td> </td>
      <td> </td>
      <td></td>
      <td> </td>
      <td> </td>
      <td> </td>
      <td> </td>
</tr>
	  <tr>
    <td> </td>
	    <td colspan="7"></td>
      <td> </td>
    </tr>
	  <tr>
    <td> </td>
      <td colspan="7">{{$data->first()->keterangan}}</td>
      <td> </td>
    </tr>
	  <tr>
    <td> </td>
      <td height="35"> </td>
      <td> </td>
      <td> </td>
      <td></td>
      
      <td colspan="3">Semarang, {{ \Carbon\Carbon::now()->formatLocalized('%d %B %Y') }}  </td>
      <td> </td>
    </tr>
	   <tr>
     <td> </td>
      <td height="26" colspan="2">Menyetujui,  </td>
      <td> </td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td colspan="2">Pelaksana, </td>
      <td> </td>
    </tr>
	  
      <tr>
      <td> </td>
	     <td height="100"></td>
	     <td></td>
	     <td></td>
	     <td></td>
	     <td></td>
	     <td></td>
	     <td></td>
       <td> </td>
    </tr>
      <tr>
        <td> </td>
        <td colspan="2" ><u><strong>{{$data->first()->pj_unit}}</strong></u></td>
        <td></td>
        <td></td>
        <td></td>
        <td colspan="2"><u><strong>{{$data->first()->koor_linen}}</strong></u></td>
        <td> </td>
      </tr>
      <tr>
      <td> </td>
        <td colspan="2" >Pj Unit Linen</td>
        
        <td></td>
        <td></td>
        <td></td>
        <td colspan="2">Pelaksana</td>
        
        <td> </td>
      </tr>
      <tr>
      <td> </td>
        <td >&nbsp;</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td> </td>
      </tr>
      <tr>
      <td> </td>
        <td colspan="7" >&nbsp;</td>
        <td> </td>
      </tr>
      <tr>
      <td> </td>
        <td colspan="7" ><center>Mengetahui,</center></td>
        <td> </td>
      </tr>
      <tr>
      <td> </td>
        <td height="88" colspan="7" >&nbsp;</td>
        <td> </td>
      </tr>
      <tr>
      <td> </td>
        <td colspan="7" ><u><strong><center>{{$data->first()->manager}}</center></strong></u></td>
        <td> </td>
      </tr>
      <tr>
      <td> </td>
      <td colspan="7" ><center>Manajer Umum<center>     </td>
      <td> </td>
    </tr>
<tr>
      <td> </td>
      <td > </td>
      <td> </td>
      <td> </td>
      <td></td>
      <td> </td>
      <td colspan="2"></td>
      <td> </td>
</tr>
  </tbody>
</table>


</body>