<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GiziBahanSub extends Model
{
    use HasFactory;
    protected $table = 'gizibahan_sub';
    protected $primaryKey = 'id';
    protected $fillable = [
        'gizibahan_id',
        'id',
        'nama',
        'stat',
        'satuan',
        'created_by', 
        'updated_by'
    ];

    protected $hidden = [];

    public function gizibahan()
    {
        return $this->hasOne('App\Models\GiziBahan', 'id', 'gizibahan_id');
    }
}
