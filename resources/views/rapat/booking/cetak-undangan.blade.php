<hr>
<table width="100%" border="0">
  <tbody>
    <tr>
<td width="8%"> </td>
      <td width="2%"> </td>
      <td width="12%"> </td>
      <td width="1%"></td>
      <td width="47%"> </td>
      <td width="20%"> </td>
      <td width="10%"> </td>
</tr>
    <tr>
      <td> Lamp</td>
      <td>: </td>
      <td> 1</td>
      <td></td>
      <td> </td>
      <td> </td>
      <td> </td>
</tr>
    <tr>
      <td> Hal</td>
      <td>: </td>
      <td colspan="4">Undangan</td>
      <!-- <td></td>
      <td> </td>
      <td> </td>
      <td> </td> -->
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
	  {{$data->jenisrapat->nama}} &nbsp; RS Keluarga Sehat III Semarang<br>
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
	    <td height="20"></td>
	    <td colspan="6">&nbsp;</td>
    </tr>
    <tr>
      <td> </td>
      <td colspan="4"> Dengan hormat,  </td>
      <td> </td>
      <td> </td>
</tr>
	  <tr>
      <td> </td>
      <td colspan="6">{{$data->tema}} , maka akan dilaksanakan rapat pada :</td>
      
</tr>
	  <tr>
      <td> </td>
      <td> </td>
      <td>Tanggal<br>
		  Pukul<br>
		  Tempat<br>
		  Tema</td>
      <td>:<br>
		  :<br>
		  :<br>
		  :<br></td>
      <td colspan="3">
        {{$tanggal}}<br>
        {{$f1.'-'.$f2}} WIB<br>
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
      <td height="35"> </td>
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
      <td colspan="2">{{'Semarang,'.$tanggal}}  </td>
    </tr>
	  
	  <tr>
      <td height="150"> </td>
      <td> </td>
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
      <!-- <td> </td> -->
      <td colspan="2">{{$data->pic}}</td>
</tr>
  </tbody>
</table>