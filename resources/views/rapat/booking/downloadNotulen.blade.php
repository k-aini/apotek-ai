<header><img src="{{ asset('storage/image/kop_atas.jpg') }}" border="0" width="100%" hight="50" class="img-rounded" align="center" />
<hr></header>



<table width="100%" border="0">
 
    <tr>
      <td colspan="8" align="center"> NOTULEN </td>
    </tr>
    <tr>
      <td colspan="8" align="center"> RAPAT {{$data->tema}} </td>
    </tr>
    <tr>
      <td colspan="8" align="center"> RS Keluarga Sehat {{$cabang->nama}} </td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td colspan="2" width="10%">Hari/Tanggal&nbsp; </td>
      <td>:</td>
      <td>{{ date('l', strtotime($data->tgl)) . '/' . date('d-m-Y', strtotime($data->tgl)) }}</td>
      <td></td>
      <td></td>
      <td></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td colspan="2">Waktu&nbsp; </td>
      <td>:</td>
      <td>{{ substr($data->jam_mulai, 0, 5) . 'WIB  -  ' . substr($data->jam_selesai, 0, 5).' WIB' }}</td>
      <td></td>
      <td></td>
      <td></td>
    </tr>
    <tr>
      <td></td>
      <td colspan="2"> Tempat&nbsp;</td>
      <td>:</td>
      <td>{{$data->id_ruangan}}</td>
      <td></td>
      <td></td>
      <td></td>
    </tr>
    <tr>
      <td></td>
      <td colspan="2"> Pemimpin rapat&nbsp;</td>
      <td>:</td>
      <td>{{$data->pembicara}}</td>
      <td></td>
		<td></td>
      <td></td>
      
    </tr>
    <tr>
      <td></td>
      <td colspan="2"> Peserta hadir&nbsp;</td>
      <td>:</td>
      <td>{{$totalHadir}}</td>
      <td></td>
      <td></td>
      <td></td>
    </tr>
    <tr>
      <td></td>
      <td colspan="2">Peserta tidak hadir&nbsp;</td>
      <td>:</td>
      <td>{{$totalTdkHadir}}</td>
      <td></td>
      <td></td>
      <td></td>
    </tr>
    <tr>
      <td></td>
      <td colspan="2">Peserta Izin</td>
      <td>:</td>
      <td>{{$izin}}</td>
      <td></td>
      <td></td>
      <td></td>
    </tr>
    <tr>
      <td></td>
      <td colspan="2"> Notulis&nbsp;</td>
      <td>:</td>
      <td>{{$data->pembicara}}</td>
      <td></td>
      <td></td>
      <td></td>
    </tr>
    <tr>
      <td colspan="8" align="center">ISI NOTULEN </td>
    </tr>
    <tr>
      <td></td>
		<td width="1%">I.</td>
      <td colspan="7"> Agenda Rapat</td>
    </tr>
    <tr>
      <td></td>
      <td></td>
      <td colspan="7">{{$data->tema}} </td>
		
      
    </tr>
	<tr>
      <td></td>
	  <td>II.</td>
      <td colspan="7"> Pembahasan</td>
    </tr>
    <tr>
      <td></td>
      <td></td>
      <td colspan="7">{{$data->ringkasan_rapat}} </td>
    </tr>
	  <tr>
      <td></td>
	  <td>III.</td>
      <td colspan="7"> KESIMPULAN</td>
    </tr>
    <tr>
      <td></td>
      <td></td>
      <td colspan="7">{{$data->keputusan}} </td>
    </tr>
	  <tr>
      <td></td>
	  <td>IV.</td>
      <td colspan="7"> REKOMENDASI</td>
    </tr>
    <tr>
      <td></td>
      <td></td>
      <td colspan="7">{{$data->tindak_lanjut}} </td>
    </tr>
    <tr>
      <td></td>
      <td></td>
      <td colspan="8" height="100"> </td>
    </tr>
   
    

</table>
<footer><td colspan="8"><img src="{{ asset('storage/image/kop_bawah.jpg') }}" border="0" width="100%" height="80" class="img-rounded" align="center" /><td></footer>

  
<script>
    window.onload = function() {
        window.print();
    };
</script>