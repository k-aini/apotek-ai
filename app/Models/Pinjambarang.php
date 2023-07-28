<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pinjambarang extends Model
{
    use HasFactory;
    protected $table = 'pinjambarang';
    protected $primaryKey = 'pinjId';
    protected $fillable = [
        'pinjKodePinjam',
        'pinjIdListBrg',
        'pinjKdBrgMutasi',
        'pinjNmBarang',

        'pinjUnit',
        'pinjUnitNama',
        'pinjUnitTujuan',
        'pinjUnitTujuanNama',
        'pinjTanggal',
        'pinjStatusKembali',

        'pinjApproval',
        'pinjApprovalKet',
        'pinjApprovalTgl',

        'created_by',
        'updated_by',
    ];

    protected $hidden = [];

    public function listbarang()
    {
        return $this->hasOne('App\Models\Listbarangaset', 'lbBrgKodeMutasi', 'pinjKdBrgMutasi');
    }
}
