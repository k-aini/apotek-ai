<hr style="height:2px; border:none; background-color:black;">
<table width="100%">
  <tbody>
    <tr>
      <td width="5%"></td>
      <td width="6%"></td>
      <td width="6%"></td>
      <td width="2%"></td>
      <td width="10%"></td>
      <td width="2%"></td>
      <td width="38%"></td>
      <td width="26%"></td>
      <td width="5%"></td>
    </tr>
    <tr>
      <td></td>
      <td colspan="2">Lampiran</td>
      <td>:</td>
      <td colspan="4">1</td>
      <td></td>
    </tr>
    <tr>
      <td></td>
      <td colspan="2">Hal</td>
      <td>:</td>
      <td colspan="4">Undangan {{ $data->tema }}</td>
      <td></td>
    </tr>
    <tr>
      <td colspan="9">&nbsp;</td>
    </tr>
    <tr>
      <td></td>
      <td colspan="7">
        Kepada Yth,
      </td>
      <td></td>
    </tr>
    <tr>
      <td></td>
      <td colspan="7">{{ $data->jenisrapat->nama }} RS Keluarga Sehat III Semarang</td>
      <td></td>
    </tr>
    <tr>
      <td></td>
      <td colspan="7">di tempat</td>
      <td></td>
    </tr>
    <tr>
	    <td colspan="9">&nbsp;</td>
    </tr>
    <tr>
      <td></td>
      <td colspan="7">Dimohon kehadiran Bapak/lbu pada:</td>
      <td></td>
    </tr>
    <tr>
      <td colspan="2"></td>
      <td colspan="3">Tanggal</td>
      <td>:</td>
      <td colspan="2">{{ $tanggal }}</td>
      <td></td>
    </tr>
    <tr>
      <td colspan="2"></td>
      <td colspan="3">Jam</td>
      <td>:</td>
      <td colspan="2">{{ $f1 . ' — ' . $f2 }} WIB</td>
      <td></td>
    </tr>
    <tr>
      <td colspan="2"></td>
      <td colspan="3">Tempat</td>
      <td>:</td>
      <td colspan="2">{{ $data->nama }}</td>
      <td></td>
    </tr>
	  <tr>
      <td colspan="2"></td>
      <td colspan="3">Tema</td>
      <td>:<br>
      <td colspan="2">{{ $data->tema }}</td>
      <td></td>
    </tr>
    <tr>
	    <td colspan="9">&nbsp;</td>
    </tr>
	  <tr>
      <td></td>
      <td colspan="7">
        Demikian informasi ini kami sampaikan. Besar harapan kami agar Bapak/Ibu dapat hadir <strong>tepat waktu</strong>. Atas perhatian dan kerja sama Bapak/Ibu, kami sampaikan terima kasih.
      </td>
      <td></td>
    </tr>
    <tr>
	    <td colspan="9">&nbsp;</td>
    </tr>
	  <tr>
      <td></td>
	    <td colspan="6">&nbsp;</td>
      <td>{{'Semarang, ' . $tanggal}}  </td>
      <td></td>
    </tr>
    <tr>
	    <td colspan="9">&nbsp;</td>
    </tr>
    <tr>
	    <td colspan="9">&nbsp;</td>
    </tr>
    <tr>
	    <td colspan="9">&nbsp;</td>
    </tr>
    <tr>
      <td></td>
	    <td colspan="6">&nbsp;</td>
      <td>{{ $data->pic }}</td>
      <td></td>
    </tr>
  </tbody>
</table>