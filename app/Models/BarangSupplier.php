<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarangSupplier extends Model
{
    use HasFactory;
    protected $table = 'barang_supplier';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nama',
        'no_tlp',
        'user_input',
        'alamat',
        'user_edit',
        'created_unit',
    ];

    protected $hidden = [];
}
