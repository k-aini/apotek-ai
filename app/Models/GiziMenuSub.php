<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GiziMenuSub extends Model
{
    use HasFactory;
    protected $table = 'gizimenu_sub';
    protected $primaryKey = 'id';
    protected $fillable = [
        'gizimenu_id',
        'gizibahan_id',
        'gizibahansub_id',
        'kode',
        'qty',
        'satuan_id',
        'nama',
        'stat',
        'created_by',
        'updated_by'
    ];

    protected $hidden = [];

    public function gizimenu()
    {
        return $this->hasOne('App\Models\GiziMenu', 'id', 'gizimenu_id');
    }
}
