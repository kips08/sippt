<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisAlatDanMesin extends Model
{
    protected $table = "tbl_jenis_alat_dan_mesin";
    protected $fillable = ["nama","fungsi", "created_by" ,"updated_by"];
}
