<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisBahanKimia extends Model
{
    protected $table = "tbl_jenis_bahan_kimia";
    protected $fillable = ["bahasa_pasar","bahasa_kimia", "rumus_kimia","created_by", "updated_by"];
}
