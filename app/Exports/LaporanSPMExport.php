<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LaporanSPMExport implements FromArray, WithCustomStartCell,
    ShouldAutoSize, WithTitle, WithStyles, WithColumnFormatting, WithEvents
{
    public $namaPembuat;
    public $tanggalAwal;
    public $tanggalAkhir;
    public $listTransaksi;
    public $jnsRpt;
    public $rowAkhir = 0;

    public function __construct($namaPembuat, $tanggalAwal, $tanggalAkhir, $listTransaksi, $jnsRpt)
    {
        $this->namaPembuat   = $namaPembuat;
        $this->tanggalAwal   = $tanggalAwal;
        $this->tanggalAkhir  = $tanggalAkhir;
        $this->listTransaksi = $listTransaksi;
        $this->jnsRpt        = $jnsRpt;
    }

    public function array(): array
    {
        // Ambil semua pengajuan sekali saja (tidak query per loop)
        $pengajuan = DB::table('tbl_uji_kalibrasi as tuk')
            ->select(
                'tuk.id_pengajuan',
                'tuk.no_berita_acara',
                'ta.urutan',
                'ta.aktivitas',
                'thp.notes',
                'u.name',
                'tl.nama_level',
                'ta.waktu',
                'ti.created_at as start',
                'ti.updated_at as end',
                'ti.status as stat',
                'thp.status as status_approval'
            )
            ->join('tbl_approval as ta', 'ta.id_jns_uji', '=', 'tuk.id_jenis_pengujian')
            ->join('tbl_inbox as ti', function ($join) {
                $join->on('ti.id_pengajuan', '=', 'tuk.id_pengajuan')
                    ->on('ti.urutan', '=', 'ta.urutan');
            })
            ->join('tbl_history_pengajuan as thp', function ($join) {
                $join->on('thp.id_pengajuan', '=', 'tuk.id_pengajuan')
                    ->on('thp.urutan', '=', 'ta.urutan');
            })
            ->join('users as u', 'u.id', '=', 'thp.status_by')
            ->join('tbl_level as tl', 'tl.id', '=', 'thp.role_id')
            ->whereIn('tuk.id_pengajuan', $this->listTransaksi)
            ->get()
            ->groupBy('id_pengajuan');

        // Header awal
        $sheet = [
            ["Laporan SPM (Hari Kerja)"],
            ["", "", "", "", "", ""],
            ["Dibuat oleh:", $this->namaPembuat],
            ["Tanggal:", date('d-m-Y')],
            ["Periode:", "{$this->tanggalAwal} hingga {$this->tanggalAkhir}"],
            ["", "", "", "", "", ""],
            ["No", "Nomor Order", "Urutan", "Aktivitas", "Catatan", "Nama User", "Role", "Mulai", "Selesai", "Target", "SLA"]
        ];

        $nomer = 1;

        foreach ($pengajuan as $rows) {
            $totalMinutes = 0;

            foreach ($rows as $n) {
                $sla = $this->hitungSLADetik($n); // fungsi tambahan, hasil dalam detik
                if( $n->status_approval == 0 || $n->status_approval == 2 ) {
                    $sla = 0; // jika belum approve, SLA dianggap 0
                }
                $totalMinutes += $sla;

                $sheet[] = [
                    $nomer,
                    $n->no_berita_acara,
                    $n->urutan,
                    $n->aktivitas,
                    $n->notes,
                    $n->name,
                    $n->nama_level,
                    $n->start,
                    $n->end,
                    $n->waktu . " Jam",
                    $this->formatSLA($sla) // tetap tampil format Hari/Jam/Menit/detik
                ];
            }

            // Tambahkan baris total SLA setelah grup selesai
            $sheet[] = [
                "", "", "", "", "", "", "", "", "", "TOTAL SLA", $this->formatSLA($totalMinutes)
            ];

            // Tambahkan 1 baris kosong sebagai jarak
            $sheet[] = ["", "", "", "", "", "", "", "", "", "", ""];

            $nomer++;
        }


        $this->rowAkhir = count($sheet);
        return $sheet;
    }

    public function startCell(): string
    {
        return 'B1';
    }

    public function title(): string
    {
        return "Lap-SPM-" . date('d-m-Y');
    }

    public function columnFormats(): array
    {
        return [];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                // Dinamis: ambil kolom terakhir
                $lastColumn = $event->sheet->getDelegate()->getHighestColumn();
                $event->sheet->getDelegate()
                    ->getStyle("B1:{$lastColumn}1")
                    ->getAlignment()
                    ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            },
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $lastColumn = $sheet->getHighestColumn();
        $lastRow    = $sheet->getHighestRow();

        $sheet->mergeCells("B1:{$lastColumn}1");

        $sheet->getStyle("B7:{$lastColumn}{$lastRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '00000000'],
                ],
            ],
        ]);

        return [
            1 => ['font' => ['bold' => true, 'size' => 16]],
            3 => ['font' => ['bold' => true, 'size' => 12, 'italic' => true]],
            4 => ['font' => ['bold' => true, 'size' => 12, 'italic' => true]],
            5 => ['font' => ['bold' => true, 'size' => 12, 'italic' => true]],
            7 => ['font' => ['bold' => true, 'size' => 12]],
        ];
    }

    /**
     * Hitung SLA dengan pengecualian weekend & tanggal merah
     */
    private function hitungSLA($n): string
    {
        $start = Carbon::parse($n->start);
        $end   = $n->stat == 1 ? Carbon::now() : Carbon::parse($n->end);

        if ($end->lt($start)) {
            $end = $start->copy();
        }

        $holiday = new \Grei\TanggalMerah();
        $holidaysCache = []; // cache hasil is_holiday per Ymd
        $totalMinutes = 0;

        // Iterasi per-hari (lebih efisien dari per-menit)
        $periodStart = $start->copy()->startOfDay();
        $periodEnd   = $end->copy()->startOfDay();

        $period = \Carbon\CarbonPeriod::create($periodStart, '1 day', $periodEnd);

        foreach ($period as $day) {
            // skip weekend
            if ($day->isWeekend()) continue;

            $ymd = $day->format('Ymd');
            if (array_key_exists($ymd, $holidaysCache)) {
                $isHoliday = $holidaysCache[$ymd];
            } else {
                $holiday->set_date($ymd);
                $isHoliday = $holiday->is_holiday();
                $holidaysCache[$ymd] = $isHoliday;
            }
            if ($isHoliday) continue;

            // tentukan boundary hari ini (jika hari pertama atau terakhir, gunakan waktu sebenarnya)
            $dayStart = $day->copy()->startOfDay();
            $dayEnd   = $day->copy()->endOfDay();

            if ($day->isSameDay($start)) $dayStart = $start->copy();
            if ($day->isSameDay($end))   $dayEnd   = $end->copy();

            if ($dayEnd->greaterThan($dayStart)) {
                $minutes = $dayStart->diffInMinutes($dayEnd);
                $totalMinutes += $minutes;
            }
        }

        $totalMinutes = max(0, (int) $totalMinutes);
        $days    = intdiv($totalMinutes, 1440);
        $sisa    = $totalMinutes % 1440;
        $hours   = intdiv($sisa, 60);
        $minutes = $sisa % 60;

        if ($days > 0) {
            return "{$days} Hari {$hours} Jam {$minutes} Menit";
        } elseif ($hours > 0) {
            return "{$hours} Jam {$minutes} Menit";
        }
        return "{$minutes} Menit";
    }

    // Hitung SLA dalam menit + detik
    private function hitungSLADetik($n)
    {
        $start = \Carbon\Carbon::parse($n->start);
        $end   = $n->stat == 1 ? \Carbon\Carbon::now() : \Carbon\Carbon::parse($n->end);

        if ($end->lt($start)) {
            $end = $start->copy();
        }

        $period = \Carbon\CarbonPeriod::create($start->copy(), '1 day', $end->copy());
        $holiday = new \Grei\TanggalMerah();
        $totalSeconds = 0;

        foreach ($period as $day) {
            if ($day->isWeekend()) continue;

            $holiday->set_date($day->format('Ymd'));
            if ($holiday->is_holiday()) continue;

            $dayStart = $day->isSameDay($start) ? $start->copy() : $day->copy()->startOfDay();
            $dayEnd   = $day->isSameDay($end) ? $end->copy() : $day->copy()->endOfDay();

            if ($dayEnd->greaterThan($dayStart)) {
                $totalSeconds += max(0, $dayStart->diffInSeconds($dayEnd));
            }
        }

        return $totalSeconds;
    }

    // Format detik ke "X Hari Y Jam Z Menit W Detik"
    private function formatSLA($totalSeconds)
    {
        $days    = intdiv($totalSeconds, 86400); // 1 hari = 86400 detik
        $sisa    = $totalSeconds % 86400;

        $hours   = intdiv($sisa, 3600);
        $sisa    = $sisa % 3600;

        $minutes = intdiv($sisa, 60);
        $seconds = $sisa % 60;

        if ($days > 0) {
            return "{$days} Hari {$hours} Jam {$minutes} Menit {$seconds} Detik";
        } elseif ($hours > 0) {
            return "{$hours} Jam {$minutes} Menit {$seconds} Detik";
        } elseif ($minutes > 0) {
            return "{$minutes} Menit {$seconds} Detik";
        }
        return "{$seconds} Detik";
    }



}
