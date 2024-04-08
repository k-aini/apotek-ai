<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarangKategori extends Model
{
    use HasFactory;
    protected $table = 'barang_kategori';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nama',
        'user_input',
        'user_edit',
        'created_unit',
        
    ];

    protected $hidden = [];
}
