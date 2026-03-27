<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RapatPeserta extends Model
{
    use HasFactory;
    protected $table = 'absensi_detail';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id_booking',
        'id_user',
        'nama',
        'id_group',
        'group_nama',
        'absen_masuk',
        'telat',
        'absen_keluar',
        'izinkan',
        'suket',
        'keterangan',
        'no_tlpluar',
        'qr_undangan',
        'created_by',
        'updated_by',
        'alasan',
        'signature',
    ];

    protected $hidden = [];

    public function rapat()
    {
        return $this->hasOne('App\Models\Rapat', 'id_booking', 'id_booking');
    }
    public function user()
    {
        return $this->hasOne('App\Models\User', 'id', 'id_user');
    }
    public function group()
    {
        return $this->hasOne('App\Models\Groups', 'id', 'id_group');
    }
}
