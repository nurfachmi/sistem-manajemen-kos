<?php

namespace App\Models;

use CodeIgniter\Model;

class KontrakModel extends Model
{
    protected $table            = 'kontrak';
    protected $primaryKey       = 'id_kontrak';
    protected $allowedFields    = [
        'id_kamar',
        'id_penyewa',
        'tgl_mulai',
        'tgl_selesai',
        'deposit',
        'status',
    ];
    protected $returnType       = 'array';
    protected $useTimestamps    = false;
    protected $skipValidation   = true;
}
