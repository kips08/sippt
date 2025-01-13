<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $table = 'tbl_pelanggan';
    protected $primaryKey = 'id_pelanggan';

    protected $fillable = [
        'kode_pelanggan',
        'nama_pelanggan',
        'pass_word',
        'emails',
        'hp',
        'kontak_person',
        'hp_kontak_person',
        'alamat',
        'nik',
        'file_ktp',
        'created_at',
        'deleted_at',
        'akses',
        'id_negara',
        'id_provinsi',
        'id_kabupaten',
        'type',
        'lat',
        'lot'
    ];
}
