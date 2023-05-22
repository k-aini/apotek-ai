<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisAset extends Model
{
    use HasFactory;
    protected $table = 'jenisaset';
    protected $primaryKey = 'jeId';
    protected $fillable = [
        'jeKode',
        'jeNama',

        'jeKatId',
        'jeGolId',
    ];

    protected $hidden = [];

    public function golongan()
    {
        return $this->hasOne('App\Models\GolonganAset', 'golId', 'jeGolId');
    }
    
    public function kategori()
    {
        return $this->hasOne('App\Models\KategoriAset', 'katId', 'jeKatId');
    }
}
