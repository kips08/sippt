<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailTransaksiBahan extends Model
{
    protected $table = "tbl_detail_transaksi_bahan";
    protected $fillable = ["id_head_transaksi_bahan","id_jenis_kimia","id_bahan_kimia",
    "uraian","jumlah","satuan","saldo_awal","saldo"];
}
