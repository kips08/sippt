<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Facades\Session;

class BluTarifImport implements ToCollection
{

    public function collection(Collection $rows)
    {
        $idsatker = Session::get('_KODESATKER');
        unset($rows[0]);
        $kode_trf_map = [];

foreach ($rows as $row) {
    if (empty($row[0]) || empty($row[3])) {
        continue;
    }

    $level_parts = explode('-', $row[0]);
    $kode = $row[0];

    // Uraian dan alias
    $alias = '';
    $uraian = $row[3];
    if (!empty($row[1])) $alias .= $row[1];
    if (!empty($row[2])) $alias .= ' | ' . $row[2];
    if (empty($row[1]) && empty($row[2])) {
        $alias .= $row[3];
    } else {
        $alias .= ' | ' . $row[3];
    }

    $latestId = DB::table('t_tarif')->where('id_satker', $idsatker)->max('kdtarif');
    $latestId = $latestId ? intval($latestId) : 0;

    $kode_trf = '';

    if (empty($row[1]) && empty($row[2]) && !empty($row[3])) {
        // Level 1
        $prefix = $idsatker;
        $last = DB::table('t_tarif')
            ->where('id_satker', $idsatker)
            ->whereRaw('LENGTH(KODE_TRF) = LENGTH(?)', [$prefix . '00'])
            ->orderByDesc('KODE_TRF')
            ->first();

        $lastNumber = 0;
        if ($last && isset($last->KODE_TRF)) {
            $lastNumber = intval(substr($last->KODE_TRF, strlen($prefix)));
        }

        $newNumber = $lastNumber + 1;
        $kode_trf = $prefix . str_pad($newNumber, 2, '0', STR_PAD_LEFT);
        $kode_trf_map[$kode] = $kode_trf;

    } elseif (!empty($row[1]) && empty($row[2]) && !empty($row[3])) {
        // Level 2
        $parent_kode_raw = explode('-', $kode)[0];
        $parent_kode_trf = $kode_trf_map[$parent_kode_raw] ?? DB::table('t_tarif')
            ->where('id_satker', $idsatker)
            ->where('kode', $parent_kode_raw)
            ->value('KODE_TRF');

        if (!$parent_kode_trf) continue;

        $last = DB::table('t_tarif')
            ->where('id_satker', $idsatker)
            ->where('KODE_TRF', 'like', $parent_kode_trf . '%')
            ->whereRaw("LENGTH(KODE_TRF) = LENGTH(?)", [$parent_kode_trf . '000001'])
            ->orderByDesc('KODE_TRF')
            ->first();

        $lastNumber = 0;
        if ($last && isset($last->KODE_TRF)) {
            $lastNumber = intval(substr($last->KODE_TRF, strlen($parent_kode_trf)));
        }

        $newNumber = $lastNumber + 1;
        $kode_trf = $parent_kode_trf . str_pad($newNumber, 6, '0', STR_PAD_LEFT);
        $kode_trf_map[$kode] = $kode_trf;
    } else {
        // Level 3
        $parent_key = implode('-', array_slice(explode('-', $kode), 0, 2));
        $parent_kode_trf = $kode_trf_map[$parent_key] ?? DB::table('t_tarif')
            ->where('id_satker', $idsatker)
            ->where('kode', $parent_key)
            ->value('KODE_TRF');

        if (!$parent_kode_trf) continue;

        $last = DB::table('t_tarif')
            ->where('id_satker', $idsatker)
            ->where('KODE_TRF', 'like', $parent_kode_trf . '%')
            ->whereRaw("LENGTH(KODE_TRF) = LENGTH(?)", [$parent_kode_trf . '000001'])
            ->orderByDesc('KODE_TRF')
            ->first();

        $lastNumber = 0;
        if ($last && isset($last->KODE_TRF)) {
            $lastNumber = intval(substr($last->KODE_TRF, strlen($parent_kode_trf)));
        }

        $newNumber = $lastNumber + 1;
        $kode_trf = $parent_kode_trf . str_pad($newNumber, 6, '0', STR_PAD_LEFT);
    }

    $existing = DB::table('t_tarif')
        ->where('id_satker', $idsatker)
        ->where('kode', $kode)
        ->first();

    if ($existing === null) {

        $data = [
            'kdtarif'    => str_pad($latestId + 1, 6, '0', STR_PAD_LEFT),
            'kdmu'       => 1,
            'turaian'    => $uraian,
            'alias'      => $alias,
            'satuan'     => $row[4] ?? '',
            'jmltarif'   => $row[5] ?? 0,
            'kdakun'     => 999999,
            'kode_pp'    => $row[6],
            'kode_trf'   => $kode_trf,
            'kdlevel'    => count($level_parts),
            'id_satker'  => $idsatker,
            'kode_uji'   => $row[7],
            'kode'       => $kode,
        ];

        DB::table('t_tarif')->insert($data);
    } else {

        $data = [
            'kdtarif'    => str_pad($latestId + 1, 6, '0', STR_PAD_LEFT),
            'kdmu'       => 1,
            'turaian'    => $uraian,
            'alias'      => $alias,
            'satuan'     => $row[4] ?? '',
            'jmltarif'   => $row[5] ?? 0,
            'kdakun'     => 999999,
            'kode_pp'    => $row[6],
            // 'kode_trf'   => $kode_trf,
            // 'kdlevel'    => count($level_parts),
            'id_satker'  => $idsatker,
            'kode_uji'   => $row[7],
            // 'kode'       => $kode,
        ];
        DB::table('t_tarif')
            ->where('id', $existing->ID)
            ->update($data);
    }
}


    }
}
