<img src="{{ asset('storage/image/kop_atas.jpg') }}" border="0" width="100%" hight="50" class="img-rounded" align="center" />
<hr>


<body>
<table width="100%" border="0">
  <tbody>
    <tr>
<td width="4%"> </td>
      <td width="2%"> </td>
      <td width="12%"> </td>
      <td width="1%"></td>
      <td width="47%"> </td>
      <td width="20%"> </td>
      <td width="14%"> </td>
</tr>
    <tr>
      <td> Lamp</td>
      <td>: </td>
      <td> </td>
      <td></td>
      <td> </td>
      <td> </td>
      <td> </td>
</tr>
    <tr>
      <td> Hal</td>
      <td>: </td>
      <td> </td>
      <td></td>
      <td> </td>
      <td> </td>
      <td> </td>
</tr>
    <tr>
      <td> </td>
      <td> </td>
      <td> </td>
      <td></td>
      <td> </td>
      <td> </td>
      <td> </td>
</tr>
    <tr>
      <td> </td>
      <td colspan="6">Kepada Yth,<br>
	  {{$data->jenisrapat->nama}} &nbsp; RS Keluarga Sehat III {{$cabang->nama}}<br>
		di -</td>
      
</tr>
    <tr>
      <td> </td>
      <td> </td>
      <td>tempat</td>
      <td></td>
      <td> </td>
      <td> </td>
      <td> </td>
</tr>
    <tr>
      <td> </td>
      <td colspan="4"> Dengan hormat,  </td>
      <td> </td>
      <td> </td>
</tr>
	  <tr>
	    <td height="38"></td>
	    <td colspan="6">&nbsp;</td>
    </tr>
	  <tr>
      <td> </td>
      <td colspan="6">{{$data->tema}} , maka akan dilaksanakan rapat pada</td>
      
</tr>
	  <tr>
      <td> </td>
      <td> </td>
      <td>Tanggal<br>
		  Pukul<br>
		  Tema<br>
		  Link Zoom</td>
      <td>:<br>
		  :<br>
		  :<br>
		  :<br></td>
      <td colspan="3">
        {{datetime_short_id($data->tgl)}}<br>
        {{$data->jam_mulai.'-'.$data->jam_selesai}}<br>
        {{$data->tema}}<br>
        .<br>  </td>
    </tr>
	  <tr>
      <td> </td>
      <td> </td>
      <td> </td>
      <td></td>
      <td> </td>
      <td> </td>
      <td> </td>
</tr>
	  <tr>
	    <td></td>
	    <td colspan="6">&nbsp;</td>
    </tr>
	  <tr>
      <td> </td>
      <td colspan="6">
        Demikian yang dapat kami sampaikan mohon dapat hadir <strong>tepat waktu</strong>. Atas perhatian dan kerjasamanya kami mengucapkan terima kasih.
        </td>
</tr>
	  <tr>
      <td> </td>
      <td> </td>
      <td> </td>
      <td></td>
      <td> </td>
      <td> </td>
      <td> </td>
</tr>
	   <tr>
      <td height="26"> </td>
      <td> </td>
      <td> </td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td colspan="2">{{'Semarang,'.datetime_short_id($data->tgl)}}  </td>
    </tr>
	  
	  <tr>
      <td height="400"> </td>
      <td> </td>
      <td> </td>
      <td></td>
      <td> </td>
      <td> </td>
      <td> </td>
</tr>
  </tbody>
</table>
</body>
</html>


<img src="{{ asset('storage/image/kop_bawah.jpg') }}" border="0" width="100%" height="50" class="img-rounded" align="center" />


<script>
    window.onload = function() {
        window.print();
    };
</script>