<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersediaanAlatDanMesin extends Model
{
    protected $table = "tbl_persediaan_alat_dan_mesin";
    protected $fillable = ["id_jenis_alat_dan_mesin", "kode_satker", "merek", "tahun_pembuatan",
     "tahun_pembelian","tipe","range_ukur", "lokasi_mesin_atau_peralatan", "kalibrasi_awal", "kalibrasi_akhir",
      "keterangan", "gambar","kondisi",
    //   "status",
      "created_by", "updated_by"];
}
