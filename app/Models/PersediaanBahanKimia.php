<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersediaanBahanKimia extends Model
{
    protected $table = "tbl_persediaan_bahan_kimia";
    protected $fillable = ["id_jenis_kimia","kode_satuan_kerja","jumlah","satuan"];
}
