<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeadTransaksiBahan extends Model
{
    protected $table = "tbl_head_transaksi_bahan";
    protected $fillable = ["kode_satuan_kerja","tanggal","jenis_transaksi","id_petugas_gudang",
    "id_role_petugas_gudang","id_petugas_penerima","id_role_petugas_penerima"];
}
