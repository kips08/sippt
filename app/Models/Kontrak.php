<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kontrak extends Model
{
    use SoftDeletes;

    protected $table = 'tbl_kontrak';

    protected $fillable = [
        'id_satker',
        'nomor_kontrak',
        'kd_lg',
        'Keterangan_kontrak',
        'tgl_mulai',
		'tgl_berakhir',
		'nilai',
        'status',
        'file',
        'created_by',
        'approve_pjt',
        'approve_kep_balai',
        'ket_penolakan',
        'id_pjt',
        'id_kep_balai'
    ];
}
