<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarangJenis extends Model
{
    use HasFactory;
    protected $table = 'barang_jenis';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nama',
        'kat_id',
        'gol_id',
        'image',
        'user_input',
        'user_edit',
        'created_unit',
    ];

    protected $hidden = [];

    public function unit()
    {
        return $this->belongsTo('App\Models\BarangUnit', 'created_unit', 'id');
    }
}
