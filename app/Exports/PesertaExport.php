<?php

namespace App\Exports;

use App\Models\Peserta;
use Maatwebsite\Excel\Concerns\FromCollection;


class PesertaExport implements FromCollection
{
    public function collection()
    {       
       //export
	   $id = request('id');
	  // $dt = Peserta::where('activity_id',$id)->get();
	  $dt = Peserta::where('id_satker','==',1)->get();
	   return $dt->makeHidden(['no_berita_acara","id_satker","total_bayar","merek_sample","ket_pengujian","uraian_pengujian","kode_uji","jml_sample',"tanggal"]);
	  
    }
	
	
	
	
}