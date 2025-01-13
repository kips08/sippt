<?php

namespace App\Imports;

use App\Tarif;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class AsTarifImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        $i = 0;
        foreach ($rows as $row) 
        {
            if ($i > 0) {
                Tarif::create([
                    "id_kode_parameter_uji" => $row[1],
                    "uraian" => $row[2],
                    "satuan" => $row[3],
                    "harga_tarif" => $row[4],
                    "Ket_trf" => $row[5],
                    "status" => 0,
                    "jns_trf" => "pnbp"
                ]);
            }
            $i++;
        }
    }

}
