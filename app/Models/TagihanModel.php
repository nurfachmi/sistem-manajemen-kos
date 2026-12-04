<?php

namespace App\Models;

use CodeIgniter\Model;

class TagihanModel extends Model
{
    protected $table            = 'tagihan';
    protected $primaryKey       = 'id_tagihan';
    protected $allowedFields    = [
        'id_kontrak',
        'periode',
        'jatuh_tempo',
        'total',
        'status',
    ];
    protected $returnType       = 'array';
    protected $useTimestamps    = false;
    protected $skipValidation   = true;
}
