<?php

namespace App\Models;

use CodeIgniter\Model;

class PenyewaModel extends Model
{
    protected $table            = 'penyewa';
    protected $primaryKey       = 'id_penyewa';
    protected $allowedFields    = [
        'nama',
        'no_hp',
        'email',
        'pekerjaan',
        'kontak_darurat',
    ];
    protected $returnType       = 'array';
    protected $useTimestamps    = false;
    protected $skipValidation   = true;
}
