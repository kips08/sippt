<?php

#namespace App\Imports;
namespace App\Imports;
use App\Models\Peserta;
//use Maatwebsite\Excel\Concerns\ToModel;
//use Maatwebsite\Excel\Concerns\WithValidation;
use Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Validators\Failure;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Session;
class PesertaImport implements ToCollection,WithValidation,WithStartRow 
{ 
    use Importable, SkipsFailures;
	public function __construct($kode) {
	$this->kode = $kode;	
	}
	
   public function collection(Collection $rows)
   {		
       foreach($rows as $row)
       {
		   $satker = Session::get('_KODESATKER');
		   $tgl_pengujian = $this->transformDate($row[1]);
		   $tgl_selesai = $this->transformDate($row[2]);
           $vendor = Peserta::where('no_berita_acara', '=', $row['0'])->first();
           //return $vendor;
           
		   if($this->kode == 12 || $this->kode == 11 || $this->kode == 10 || $this->kode == "08" || $this->kode == "07" || $this->kode == "09" || $this->kode == "15"){
			   
		   if($vendor === null) {
           Peserta::create([
								'no_berita_acara'=>$row[0],
								'nama_pelanggan'=>$row[3],
								'id_satker'=>  $satker,
								'total_bayar'=>$row[8],
								'merek_sample' =>$row[5],
								'ket_pengujian' => $row[6], 
								'uraian_pengujian' => $row[7], 
								'jenis_pelanggan' => $row[4],
								'kode_uji'=> $this->kode,
								'st'=> 2,
								'tanggal' => date('Y-m-d', strtotime($tgl_pengujian)),
								'tanggal_selesai' => date('Y-m-d', strtotime($tgl_selesai))   
             ]);             
           } 
           else 
           { 
	      // dd($row[0]);
           DB::table('rpt_uji_kalibrasi')
		   ->where('no_berita_acara', '=', $row[0])
		   ->where('id_satker', '=', $satker)
		   ->update(array('st'=> 2,'nama_pelanggan'=> $row[3],'jenis_pelanggan'=> $row[4],'total_bayar'=> $row[8],'merek_sample'=> $row[5],'ket_pengujian'=> $row[6],'tanggal'=> date('Y-m-d', strtotime($tgl_pengujian)),'tanggal_selesai'=> date('Y-m-d', strtotime($tgl_selesai))));
           }

           }
		   elseif($this->kode == "05")
		   {
		        if($vendor === null) {
                 Peserta::create([
								'no_berita_acara'=>$row[0],
								'nama_pelanggan'=>$row[3],
								'id_satker'=>  $satker,
								'total_bayar'=>$row[9],
								'merek_sample' =>$row[6],
								'ket_pengujian' => $row[7], 
								'uraian_pengujian' => $row[8], 
								'jml_sample' => $row[10],
								'jenis_pelanggan' => $row[4],
								'jenis_sertifikasi' => $row[5],
								'kode_uji'=> $this->kode,
								'st'=> 2,
								'tanggal' => date('Y-m-d', strtotime($tgl_pengujian)),
								'tanggal_selesai' => date('Y-m-d', strtotime($tgl_selesai))   
             ]);             
           } 
           else 
           { 
	      // dd($row[0]); 
           DB::table('rpt_uji_kalibrasi')
		   ->where('no_berita_acara', '=', $row[0])
		   ->where('id_satker', '=', $satker)
		   ->update(array('st'=> 2,'nama_pelanggan'=> $row[3],'jenis_pelanggan'=> $row[4],'total_bayar'=> $row[9],'uraian_pengujian'=> $row[8],'jenis_sertifikasi'=> $row[5],'merek_sample'=> $row[6],'ket_pengujian'=> $row[7],'jml_sample'=> $row[10],'tanggal'=> date('Y-m-d', strtotime($tgl_pengujian)),'tanggal_selesai'=> date('Y-m-d', strtotime($tgl_selesai))));
           }	   
			   
		   }
		   
		   else
		   {
		
            if($vendor === null) {
                        Peserta::create([
								'no_berita_acara'=>$row[0],
								'nama_pelanggan'=>$row[3],
								'id_satker'=>  $satker,
								'total_bayar'=>$row[8],
								'merek_sample' =>$row[5],
								'ket_pengujian' => $row[6], 
								'uraian_pengujian' => $row[7], 
								'jml_sample' => $row[9],
								'jenis_pelanggan' => $row[4],
								'kode_uji'=> $this->kode,
								'st'=> 2,
								'tanggal' => date('Y-m-d', strtotime($tgl_pengujian)),
								'tanggal_selesai' => date('Y-m-d', strtotime($tgl_selesai))   
             ]);             
           } 
           else 
           { 
	      // dd($row[0]);
           DB::table('rpt_uji_kalibrasi')
		   ->where('no_berita_acara', '=', $row[0])
		   ->where('id_satker', '=', $satker)
		   ->update(array('st'=> 2,'nama_pelanggan'=> $row[3],'jenis_pelanggan'=> $row[4],'total_bayar'=> $row[8],'merek_sample'=> $row[5],'ket_pengujian'=> $row[6],'jml_sample'=> $row[9],'tanggal'=> date('Y-m-d', strtotime($tgl_pengujian)),'tanggal_selesai'=> date('Y-m-d', strtotime($tgl_selesai))));
           }
		   
			   
		   } 


             		   
       } 
     } 
	public function transformDate($value, $format = 'Y-m-d')
	{
		try {
			return \Carbon\Carbon::instance(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value));
		} catch (\ErrorException $e) {
			return \Carbon\Carbon::createFromFormat($format, $value);
		}
	}
	public function startRow(): int
    {
        return 2;
    }
	public function rules(): array
	{
	return [
		//'email' => 'required',
	 ];
	 }
}