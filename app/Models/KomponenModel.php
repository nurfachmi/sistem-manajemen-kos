<?php

namespace App\Models;

use CodeIgniter\Model;

class KomponenModel extends Model
{
    protected $table            = 'komponen_tagihan';
    protected $primaryKey       = 'id_komponen';
    protected $allowedFields    = [
        'id_tagihan',
        'jenis',
        'nominal',
        'keterangan',
    ];
    protected $returnType       = 'array';
    protected $useTimestamps    = false;
    protected $skipValidation   = true;
}
