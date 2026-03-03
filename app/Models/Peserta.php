<?php
 
namespace App\Models; 
use Illuminate\Database\Eloquent\Model;
 
class Peserta extends Model
{
    protected $table = "rpt_uji_kalibrasi"; 
    protected $fillable = ["no_berita_acara","nama_pelanggan","jenis_pelanggan","id_satker","total_bayar","merek_sample","ket_pengujian","jenis_sertifikasi","uraian_pengujian","kode_uji","jml_sample","tanggal","tanggal_selesai","tanggal_bayar","tanggal_pengesahan","kode_provinsi","kode_kabupaten","created_by",'updated_by','st'];
}