<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;

class BluTarifImport implements ToCollection
{

    public function collection(Collection $rows)
    {
        $i = 0;
        $latestId = DB::table('t_tarif')->max('kdtarif');
        foreach ($rows as $row) {
            if ($i > 0) {
                DB::table('t_tarif')->insert([
                    'kdtarif' => str_pad($latestId + $i, 6, '0', STR_PAD_LEFT),
                    'kdmu' => 1,
                    'turaian' => $row[3],
                    'alias' => $row[1] . ' | ' . ' | ' . $row[2] . ' | ' . $row[3],
                    'satuan' => $row[4],
                    'jmltarif' => $row[5],
                    'kdakun' => 999999,
                    'kode_pp' => $row[6]
                ]);
            }
            $i++;
        }
    }
}
