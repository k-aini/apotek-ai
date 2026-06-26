<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogistikPaket extends Model
{
    use HasFactory;
    
    protected $table = 'logistik_pakets';
    protected $fillable = ['nama_paket', 'aktif', 'created_by', 'updated_by'];

    public function details()
    {
        return $this->hasMany(LogistikPaketDetail::class, 'logistik_paket_id', 'id');
    }
}
