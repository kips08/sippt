<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengajuanTarif extends Model
{
    protected $table = "tbl_pengajuan_tarif";
    protected $fillable = ["id_mst_tarif_kemenkeu", "id_jenis_tarif", "id_kode_parameter_uji",
    "uraian" ,"satuan", "harga_tarif" ,"status_persetujuan_pjt", "status_persetujuan_kepala_balai",
    "id_satker" ,"pesan_penolakan_pjt" ,"pesan_penolakan_kepala_balai", "created_by", "updated_by",
    "id_user_pjt", "tanggal_persetujuan_pjt", "id_user_kepala_balai", "tanggal_persetujuan_kepala_balai",
    "status"];

}
