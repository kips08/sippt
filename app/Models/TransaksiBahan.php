<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiBahan extends Model
{

    protected $table = "tbl_transaksi_bahan";
    protected $fillable = ["kode_satuan_kerja","id_jenis_kimia","id_bahan_kimia","tanggal","jenis_transaksi","jumlah","uraian","debet","kredit","saldo",
    "id_petugas_gudang","role_petugas_gudang","id_petugas_penerima","id_role_petugas_penerima",
    "created_by","updated_by"];

}
