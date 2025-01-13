<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BahanKimia extends Model
{
    protected $table = "tbl_bahan_kimia";
    protected $fillable = ["id_jenis_bahan_kimia", "jenis_kemasan", "ukuran_kemasan",
        "satuan_ukuran_kemasan","created_by","updated_by"];
}
