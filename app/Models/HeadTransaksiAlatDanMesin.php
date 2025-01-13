<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeadTransaksiAlatDanMesin extends Model
{
    protected $table = "tbl_head_transaksi_alat_dan_mesin";
    protected $fillable = ["id_pengajuan","kode_satker","jenis_transaksi","tanggal","lokasi_peminjaman",
    "id_petugas_gudang","id_role_petugas_gudang","id_peminjam","id_role_peminjam"];
}
