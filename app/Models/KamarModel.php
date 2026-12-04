<?php

namespace App\Models;

use CodeIgniter\Model;

class KamarModel extends Model
{
    protected $table            = 'kamar';
    protected $primaryKey       = 'id_kamar';
    protected $allowedFields    = [
        'id_bangunan',
        'nomor',
        'tipe',
        'tarif_sewa',
        'status',
    ];
    protected $returnType       = 'array';
    protected $useTimestamps    = false;
    protected $skipValidation   = true;
}
