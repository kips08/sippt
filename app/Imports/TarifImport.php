<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use App\Tarif;
//use App\TarifTest;
use App\JenisTarif;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;


class TarifImport implements ToCollection
{
    /**
    * @param Collection $collection
    */

    public function collection(Collection $collection)
    {
        $x=0;
        foreach($collection as $row){
            
                
				$vendor = Tarif::where('KODE_PARAM',$row[6])->where('harga_tarif',$row[4])->first();
                    
                if($vendor === null){
                    Tarif::create([
                        "id_kode_parameter_uji" => $row[0],
                        "uraian" => $row[1],
                        "Ket_trf" => $row[2],
                        "satuan" => $row[3],
                        "harga_tarif" => $row[4],
                        "status" => $row[7],
                        "jns_tarif" => 'pnbp',
                        "KODE_PP" => $row[5],
                        "KODE_PARAM" => $row[6]
                        // "created_by" => $row[0],
                        // "updated_by" => $row[0]
                    ]);
                }else{
                    $cek = Tarif::where('KODE_PARAM',$row[6])->where('harga_tarif',$row[4])
								->update(array(
                                    "id_kode_parameter_uji" => $row[0],
                                    "uraian" => $row[1],
                                    "Ket_trf" => $row[2],
                                    "satuan" => $row[3],
                                    "harga_tarif" => $row[4],
                                    "status" => $row[7],
                                    "jns_tarif" => 'pnbp',
                                    "KODE_PP" => $row[5],
                                    "KODE_PARAM" => $row[6]
                                ));								
                }
                    
                
            

            $x++;
        }
    }


    //tutorial documentation https://www.malasngoding.com/export-excel-laravel/
    //php artisan vendor:publish --provider="Maatwebsite\Excel\ExcelServiceProvider"
}
