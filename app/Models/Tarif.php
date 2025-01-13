<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarif extends Model
{
    protected $table = "tbl_tarif";
    protected $fillable = ["id_kode_parameter_uji","id_mst_tarif_kemenkeu","id_jenis_tarif","uraian","satuan","harga_tarif","Ket_trf","created_by","updated_by","status","jns_tarif","KODE_PP","KODE_PARAM"];
}
