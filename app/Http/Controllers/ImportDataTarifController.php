<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\TarifImport;

class ImportDataTarifController extends Controller
{

    public function importDataTarif(Request $request){
        // import data
        Excel::import(new TarifImport, $request->file('file'));

        return "Terimport";
    }

    public function importDataTarifv2(Request $request){
        try{
            // import data
            Excel::import(new TarifImport, $request->file('file'));

            return response()->json(["status" => "200", "pesan" => "Berhasil terimport" ]);
        }catch(\Exception $e){
            return response()->json(["status" => "500", "pesan" => $e->getMessage() ]);
        }
    }
}
