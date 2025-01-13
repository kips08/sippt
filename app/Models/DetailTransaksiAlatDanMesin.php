<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailTransaksiAlatDanMesin extends Model
{
    protected $table = "tbl_detail_transaksi_alat_dan_mesin";
    protected $fillable = ["id_head_transaksi_alat_dan_mesin","id_persediaan_alat_dan_mesin",
    "perkiraan_pengembalian","status"];
}
