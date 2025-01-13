<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SatuanKerja extends Model
{
    protected $table = "tbl_satuankerja";
    protected $fillable = ["id_satker","kode_satker","kan","nama_satker","singkatan","keuangan","alamat",
    "email", "website", "created_by"];
}
