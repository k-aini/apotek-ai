<?php

namespace App\CustomClass;

use Exception;
use Illuminate\Support\Facades\DB;

class CodeGenerator
{
    public function __construct()
    {
    }

    public static function generateCodeItem(){
        $firstCode = 'BRG';
        $kode = DB::table('barang')->select([
            DB::raw("MAX(SUBSTRING(kode,4,5)) AS kode"),
        ])
            ->whereRaw("SUBSTRING(kode,1,3) = '{$firstCode}'")
            ->first();
        if (!$kode) {
            $code = 1;
        } else {
            $code = $kode->kode + 1;
        }

        return $firstCode . str_pad($code, 5, "0", STR_PAD_LEFT);
    }

    public static function generateCodeKasir()
    {
        $firstCode = 'INV' . date('ym');
        $kode = DB::table('kasir')->select([
            DB::raw("MAX(SUBSTRING(kode,8,4)) AS kode"),
        ])
            ->whereRaw("SUBSTRING(kode,1,7) = '{$firstCode}'")
            ->first();
        if (!$kode) {
            $code = 1;
        } else {
            $code = $kode->kode + 1;
        }

        return $firstCode . str_pad($code, 4, "0", STR_PAD_LEFT);
    }

    public static function generateCodeRegistrasi()
    {
        $firstCode = date('Ym');
        $kode = DB::table('registrasi')->select([
            DB::raw("MAX(SUBSTRING(kode,7,4)) AS kode"),
        ])
            ->whereRaw("SUBSTRING(kode,1,6) = '{$firstCode}'")
            ->first();
        if (!$kode) {
            $code = 1;
        } else {
            $code = $kode->kode + 1;
        }

        return $firstCode . str_pad($code, 4, "0", STR_PAD_LEFT);
    }

    public static function generateCodeBooking(){
        $firstCode = date('ym');
        $kode = DB::table('registrasi')->select([
            DB::raw("MAX(SUBSTRING(kode_booking,5,4)) AS kode"),
        ])
            ->whereRaw("SUBSTRING(kode_booking,1,4) = '{$firstCode}'")
            ->first();
        if (!$kode) {
            $code = 1;
        } else {
            $code = $kode->kode + 1;
        }

        return $firstCode . str_pad($code, 4, "0", STR_PAD_LEFT) . str_pad(rand(1,99),2,'0',STR_PAD_LEFT);
    }

    public static function generateKodeTindakan()
    {
        $kode = DB::table('tindakan')->select([
            DB::raw("MAX(kode) AS kode"),
        ])
            ->first();
        if (!$kode) {
            $code = 1;
        } else {
            $code = $kode->kode + 1;
        }

        return str_pad($code, 4, "0", STR_PAD_LEFT);
    }

    public static function generateKodePasien($nama)
    {
        // Karakter awal berupa huruf
        $firstCode = substr($nama, 0, 1);
        $kode = DB::table('pasien')->select([
            DB::raw("MAX(SUBSTRING(no_rm,2,5)) AS kode"),
        ])
            ->whereRaw("SUBSTRING(no_rm,1,1) = '{$firstCode}'")
            ->first();
        if (!$kode) {
            $code = 1;
        } else {
            $code = $kode->kode + 1;
        }

        return $firstCode . str_pad($code, 5, "0", STR_PAD_LEFT);
    }

    public static function generateKodePegawai()
    {
        $firstCode = '1';
        $kode = DB::table('pegawai')->select([
            DB::raw("MAX(SUBSTRING(kode,5,6)) AS kode"),
        ])
            ->whereRaw("SUBSTRING(kode,1,1) = '{$firstCode}'")
            ->first();
        if (!$kode) {
            $code = 1;
        } else {
            $code = $kode->kode + 1;
        }
        $formattedCode = number_format($code, 0, ',', '.');
        return $firstCode . str_pad($formattedCode, 4, "0", STR_PAD_LEFT);

        //return $firstCode . str_pad($code, 4, "0", STR_PAD_LEFT);
    }

    public static function generateCodeAsuransi()
    {
        $kode = DB::table('asuransi')->select([
            DB::raw("MAX(kode) AS kode"),
        ])->first();
        if (!$kode) {
            $code = 1;
        } else {
            $code = $kode->kode + 1;
        }

        return str_pad($code, 3, "0", STR_PAD_LEFT);
    }

    public static function generateCodeCabang()
    {
        $kode = DB::table('cabang')->select([
            DB::raw("MAX(kode) AS kode"),
        ])->first();
        if (!$kode) {
            $code = 1;
        } else {
            $code = $kode->kode + 1;
        }

        return str_pad($code, 4, "0", STR_PAD_LEFT);
    }

    public static function generateKodeBahanGizi()
    {
        $kode = DB::table('GiziBahanInput')->select([
            DB::raw("MAX(id) AS kode"),
        ])
            ->first();
        if (!$kode) {
            $code = 1;
        } else {
            $code = $kode->kode + 1;
        }

        return str_pad($code, 4, "0", STR_PAD_LEFT);
    }

    public static function generateKodeGiziOut()
    {
        $kode = DB::table('GiziBahanOut')->select([
            DB::raw("MAX(id) AS kode"),
        ])
            ->first();
        if (!$kode) {
            $code = 1;
        } else {
            $code = $kode->kode + 1;
        }

        return str_pad($code, 4, "0", STR_PAD_LEFT);
    }

    public static function generateKodeGiziMusnah()
    {
        $kode = DB::table('GiziBahanMusnah')->select([
            DB::raw("MAX(id) AS kode"),
        ])
            ->first();
        if (!$kode) {
            $code = 1;
        } else {
            $code = $kode->kode + 1;
        }

        return str_pad($code, 6, "0", STR_PAD_LEFT);
    }
    public static function generatePesertaLuar()
    {
        $kode = DB::table('absensi_detail')->select([
            DB::raw("MAX(id) AS kode"),
        ])
            ->first();
        if (!$kode) {
            $code = 1;
        } else {
            $code = $kode->kode + 1;
        }

        return str_pad($code, 1, "0", STR_PAD_LEFT);
    }


    public static function generateNoBeritaLinen()
    {
        $kode = DB::table('LinenBeritaMusnah')->select([
            DB::raw("MAX(id) AS kode"),
        ])->first();

        
        if (!$kode || !$kode->kode) {
            $numericCode = 1;
        } else {
            
            $currentId = explode('/', $kode->kode)[0]; 
            $numericCode = intval($currentId) + 1;
        }

        
        $currentMonth = date('n'); 
        $romawi = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
            7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'
        ];
        $currentMonthRomawi = $romawi[$currentMonth];

        // Format ID baru
        $formattedCode = str_pad($numericCode, 2, "0", STR_PAD_LEFT);
        $currentYear = date('Y');
        $newId = "{$formattedCode}/KSHSemarang/Linen/{$currentMonthRomawi}/{$currentYear}";

        return $newId;
    }
    public static function generateKontrolIdo($id_ido)
    {
        $kode = DB::table('ppiIdoKontrol')->select([
            DB::raw("MAX(CAST(RIGHT(kontrol, LEN(kontrol) - CHARINDEX('-', kontrol)) AS INT)) AS kode"),
        ])
        ->where('id_ido', $id_ido)
        ->first();

        if (!$kode || $kode->kode === null) {
            $code = 1;
        } else {
            $code = intval($kode->kode) + 1;
        }

        return 'kontrol ke-' . $code;
    }

    public static function generateMutuUrut($unit_id)
    {
        $maxUrut = DB::table('mutuIndikatorUnit')
            ->where('unit_id', $unit_id)
            ->max('urut');

        return $maxUrut !== null ? intval($maxUrut) + 1 : 1;
    }







    
}
