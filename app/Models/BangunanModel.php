<?php

namespace App\Models;

use CodeIgniter\Model;

class BangunanModel extends Model
{
    protected $table            = 'bangunan';
    protected $primaryKey       = 'id_bangunan';
    protected $allowedFields    = [
        'id_lokasi',
        'nama_gedung',
        'jumlah_lantai',
        'keterangan',
    ];
    protected $returnType       = 'array';
    protected $useTimestamps    = false;
    protected $skipValidation   = true;
}
