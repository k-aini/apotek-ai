<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuJual extends Model
{
    use HasFactory;
    protected $table = 'MENU_JUAL';
    protected $primaryKey = 'idjual';
    public $timestamps = false;
    protected $fillable = [
        'kategori',
        'namamakanan',
        'kategorimakanan',
        'status',
        'satuan',
        'hpp',
        'harga_jual',
        'gambar',
        
        'saved_by',
        'last_saved',
    ];

    protected $hidden = [];
}
