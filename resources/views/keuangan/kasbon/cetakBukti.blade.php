<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

<body><hr>
<table width="100%" border="0">
<tbody>
  </tbody>
<tbody>
  <tr>
    <td width="5%"></td>
    <td width="11%"></td>
    <td width="15%"></td>
    <td width="23%"></td>
    <td width="27%"></td>
    <td width="19%"></td>
    </tr>
  <tr>
    <td colspan="4">&nbsp;</td>
    <td colspan="2">Tanggal : {{ \Carbon\Carbon::parse($data->tgl_kembali)->format('d F Y') }}</td>
    </tr>
  <tr>
    <td> </td>
    <td colspan="4" style="border: 1px solid black"><center>
      <strong>BUKTI PENERIMAAN</strong>
    </center></td>
    <td style="border: 1px solid black; text-align: center"> <strong>KAS / BANK</strong></td>
    
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td colspan="2">Diterima dari</td>
    <td colspan="2">: RS.KS</td>
    <td>&nbsp;</td>
    </tr>
  <tr>
    <td>&nbsp;</td>
    <td colspan="2">Sejumlah</td>
    <td colspan="2">: {{ 'Rp ' . number_format($data->jumlah, 0, ',', '.') }}</td>
    <td>&nbsp;</td>
    </tr>
  <tr>
    <td>&nbsp;</td>
    <td colspan="2">Untuk Dept/Devisi</td>
    <td colspan="2">: {{$data->unit->nama}}</td>
    <td>&nbsp;</td>
    </tr>
  <tr>
    <td>&nbsp;</td>
    <td colspan="4" style="border: 1px solid black"><center>
      <b>Uraian</b>
      </center></td>
    <td style="border: 1px solid black"><center>
      <b>Jumlah</b>
      </center></td>
    <!-- <td></td>
      <td> </td>
      <td> </td>
      <td> </td> -->
  </tr>
  <tr>
	  
    <td height="28"></td>
    <td colspan="4" style="border: 1px solid black">{{$data->uraian}}</td>
    <td align='right' style="border: 1px solid black">Rp{{number_format($data->jumlah_acc, 0, ',', '.')}}</td>
    </tr>
  <tr>
    <td height="28"></td>
    <td colspan="4" style="border: 1px solid black">{{$data->ket_pakai.' Rp '.number_format($data->jumlah_pakai, 0, ',', '.')}}</td>
    <td align='right' style="border: 1px solid black">&nbsp;</td>
    </tr>
  <tr>
    <td height="28"></td>
    <td colspan="4" style="border: 1px solid black">{{$data->cash_kembali.' Rp ' .number_format($data->jumlah_kembali, 0, ',', '.')}}</td>
    <td align='right' style="border: 1px solid black" >&nbsp;</td>
    </tr>
  <tr>
    <td height="28"></td>
    <td colspan="4" style="border: 1px solid black">&nbsp;</td>
    <td align='right' style="border: 1px solid black"> </td>
    </tr>
  <tr>
    <td height="28"></td>
    <td colspan="2" >Cek / Giro</td>
    <td colspan="2" >TOTAL</td>
    <td align='right' style="border: 1px solid black; "><b>{{ 'Rp ' . number_format($data->jumlah, 0, ',', '.') }}</b></td>
    </tr>
  <tr>
    <td></td>
    <td>Bank</td>
    <td></td>
    <td>No</td>
    <td>Tanggal:</td>
    <td>Jumlah</td>
    </tr>
  <tr>
    <td></td>
    <td>Bank</td>
    <td></td>
    <td>No</td>
    <td>Tanggal:</td>
    <td>Jumlah</td>
    </tr>
  <tr>
    <td></td>
    <td colspan="2" rowspan="2" style="border: 1px solid black">Diserahkan,<br/>{{$data->pemohon}}</td>
    <td >&nbsp;</td>
    <td colspan="2" rowspan="2" style="border: 1px solid black">Diterima Oleh :<br/> {{$data->app_bukti_by}}</td>
    </tr>
  <tr>
    <td height="74"></td>
    <td></td>
    </tr>
</tbody>
<tbody>
</tbody>
</table>
</body>
</html>