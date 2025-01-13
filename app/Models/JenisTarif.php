<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisTarif extends Model
{
    protected $table = "tbl_jenis_tarif";
    protected $fillable = ["id_kode_kategori_uji","nama","created_by","updated_by"];
}
