<?php

namespace App\Models;

use CodeIgniter\Model;

class LokasiModel extends Model
{
    protected $table            = 'lokasi';
    protected $primaryKey       = 'id_lokasi';
    protected $allowedFields    = [
        'nama_lokasi',
        'alamat',
        'kota',
        'kode_pos',
    ];
    protected $returnType       = 'array';
    protected $useTimestamps    = false;
    protected $skipValidation   = true;
}
