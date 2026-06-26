<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogistikPaketDetail extends Model
{
    use HasFactory;

    protected $table = 'logistik_paket_details';
    protected $fillable = ['logistik_paket_id', 'barang_logistik_id', 'qty'];

    public function paket()
    {
        return $this->belongsTo(LogistikPaket::class, 'logistik_paket_id', 'id');
    }

    public function barang()
    {
        return $this->belongsTo(Inputlogistik::class, 'barang_logistik_id', 'brgId');
    }
}
