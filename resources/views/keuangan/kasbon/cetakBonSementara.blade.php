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
    <td width="1%"></td>
    <td width="5%"></td>
    <td width="16%"></td>
    <td width="2%"></td>
    <td width="1%"></td>
    <td width="30%"></td>
    <td width="28%"></td>
    <td width="17%"></td>
  </tr>
  <tr>
    <td colspan="8"><center>
      <strong>KAS BON SEMENTARA</strong>
    </center></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td colspan="4">&nbsp;</td>
    <!-- <td></td>
      <td> </td>
      <td> </td>
      <td> </td> -->
  </tr>
  <tr>
    <td height="28"></td>
    <td colspan="2">TANGGAL </td>
    <td>: </td>
    <td colspan="4">{{ \Carbon\Carbon::parse($data->tgl_kasbon)->format('d F Y') }}</td>
    </tr>
  <tr>
    <td height="28"></td>
    <td colspan="2">DI BERIKAN KEPADA</td> 
    <td>: </td>
    <td colspan="4">KEUANGAN</td>
    </tr>
  <tr>
    <td height="28"></td>
    <td colspan="2">UANG SEJUMLAH</td>
    <td>: </td>
    <td colspan="4">{{ 'Rp ' . number_format($data->jumlah, 0, ',', '.') }}</td>
    </tr>
  <tr>
    <td height="28"></td>
    <td colspan="2">TERBILANG</td>
    <td>: </td>
    <td colspan="4"><strong>{{ucwords(terbilang($data->jumlah)).' Rupiah'}}</strong></td>
    </tr>
  <tr>
    <td height="28"></td>
    <td colspan="2">UNTUK KEPERLUAN</td>
    <td>: </td>
    <td colspan="4">{{$data->keperluan}}</td>
    </tr>
  <tr>
    <td height="28"></td>
    <td></td>
    <td></td>
    <td></td>
    <td colspan="4"></td>
    </tr>
  <tr>
    <td></td>
    <td></td>
    <td colspan="4">Pemohon,</td>
    <td colspan="2">Disetujui,</td>
  </tr>
  <tr>
    <td height="74"></td>
    <td></td>
    <td></td>
    <td colspan="3"></td>
    <td colspan="2">&nbsp;</td>
  </tr>
  <tr>
    <td></td>
    <td></td>
    <td colspan="4">({{$data->pemohon}}) </td>
    <!-- <td> </td> -->
    <td colspan="2">(Manager Keuangan)</td>
  </tr>
</tbody>
<tbody>
</tbody>
</table>
</body>
</html>