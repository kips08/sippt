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
            $alias = $row[1];
            $uraian = $row[1];
            if(!empty($row[2])){
                $alias .= ' | ' . $row[2];
                $uraian = $row[2];
            }
            
            if(!empty($row[3])){
                $alias .= ' | ' . $row[3];
                $uraian = $row[3];
            }

            if ($i > 0) {
                DB::table('t_tarif')->insert([
                    'kdtarif' => str_pad($latestId + $i, 6, '0', STR_PAD_LEFT),
                    'kdmu' => 1,
                    'turaian' => $uraian,
                    'alias' => $alias,
                    'satuan' => $row[4] ?? '',
                    'jmltarif' => $row[5] ?? '',
                    'kdakun' => 999999,
                    'kode_pp' => $row[6],
                    'kdlevel' =>  $row[0]
                ]);
            }
            $i++;
        }
    }
}
