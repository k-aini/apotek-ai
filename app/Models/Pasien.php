<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
    use HasFactory;
    protected $table = 'pasien';
    protected $primaryKey = 'KD_PASIEN'; 
    protected $fillable = [
        'KD_PASIEN'
      ,'KD_PASIENOLD'
      ,'KD_KELURAHAN'
      ,'KD_PENDIDIKAN'
      ,'KD_PEKERJAAN'
      ,'KD_PERUSAHAAN'
      ,'KD_PERUSAHAANCOB'
      ,'NAMAPASIEN'
      ,'FIRSTNAME'
      ,'LASTNAME'
      ,'TGL_LAHIR'
      ,'GOL_DARAH'
      ,'JENIS_KELAMIN'
      ,'STATUS_MARITA'
      ,'AGAMA'
      ,'ALAMAT'
      ,'ALAMATSKRG'
      ,'KOTA'
      ,'TELEPON'
      ,'KD_POS'
      ,'KD_ASURANSI'
      ,'NO_ASURANSI'
      ,'JABATAN'
      ,'TANDA_PENGENAL'
      ,'NO_PENGENAL'
      ,'NIP'
      ,'KETERANGAN'
      ,'KODE_LAMA'
      ,'WNI'
      ,'NAMA_KELUARGA'
      ,'TEMPAT_LAHIR'
      ,'PEMEGANG_ASURANSI'
      ,'PANGKAT_POLRI'
      ,'KESAT_POLRI'
      ,'JENISPASIEN'
      ,'STATUS'
      ,'DEPARTEMEN'
      ,'AKTIF'
      ,'DBV'
      ,'VALID'
      ,'KARTU'
      ,'email'
      ,'FB'
      ,'IDKARD'
      ,'GENERALCONSENT'
      ,'KD_PERUSAHAANCOB2'
      ,'CHKFINGER'
      ,'IHS'
      ,'SH_CONSENT'
      ,'SH_NAMA'
      ,'STSPOLIS'
      ,'IMAGE'
    ];
    protected $connection = 'sqlsrv_bill';
    protected $hidden = [];
}
