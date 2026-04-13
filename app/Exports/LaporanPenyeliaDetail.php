<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use Illuminate\Support\Facades\DB;
use Session;
use Auth;
use DateTime;

class LaporanPenyeliaDetail implements 
    FromArray, WithCustomStartCell,
    ShouldAutoSize, WithTitle,
    WithStyles, WithColumnFormatting,
    WithEvents
{
    use \Maatwebsite\Excel\Concerns\Exportable;

    public $namaPembuat;
    public $tanggalAwal;
    public $tanggalAkhir;
    public $listTransaksi;
    public $listDraft;
    public $jnsRpt;
    public $rowAkhir = 0;

    public function __construct($namaPembuat,$tanggalAwal,$tanggalAkhir,$listTransaksi,$jnsRpt,$listDraft){
        $this->namaPembuat     = $namaPembuat;
        $this->tanggalAwal     = $tanggalAwal;
        $this->tanggalAkhir    = $tanggalAkhir;
        $this->listTransaksi   = $listTransaksi;
        $this->jnsRpt          = $jnsRpt;
        $this->listDraft       = $listDraft;
    }

    public function array(): array
    {
        $valueSheet = [
            ["Laporan Transaksi Pengujian"],
            [""],
            ["Dibuat oleh : ", $this->namaPembuat],
            ["Tanggal : ", date('d-m-Y')],
            ["Periode : ", "{$this->tanggalAwal} hingga {$this->tanggalAkhir}"],
            [""],
            [
                "No","No Order Internal","Kode Sample","Nama Sample","Jenis Sample","Nama Laboratorium",
                "Kategori Pengujian","Nama Penyelia","Nama Analis","Parameter","Keterangan Parameter",
                "Status Akreditasi","Status Subkon","Hasil Uji","Satuan","Acuan","Metode Uji",
                "Persyaratan / Baku Mutu", "Tanggal Order","Tanggal Mulai Uji",
                "Tanggal Selesai Uji",
                // "Tanggal Selesai LHU",
                "SPM","SPM Real (Hari Kerja)"
            ]
        ];

        $startRow = 7;
        $no = 1;
        $user_id = Auth::id();

        // Ambil semua ID yang akan dibutuhkan agar query dilakukan sekali
        $pengajuanIDs = $this->listTransaksi->pluck('id_pengajuan')->unique();
        $paramIDs     = $this->listTransaksi->pluck('id_param')->unique();
        $jenisIDs     = $this->listTransaksi->pluck('id_jenis_pengujian')->unique();

        // Query sekaligus (batch)
        $approval = DB::table('tbl_approval')
                        ->join('tbl_level','tbl_level.id','=','tbl_approval.role_id')
                        ->whereIn('tbl_approval.id_jns_uji',$jenisIDs)
                        ->where('tbl_level.nama_level','LIKE','%Penyelia%')
                        ->get()
                        ->keyBy('id_jns_uji');

        $inbox = DB::table('tbl_inbox')
                ->whereIn('id_pengajuan',$pengajuanIDs)
                ->get()
                ->groupBy('id_pengajuan');

        $users = DB::table('users')
                ->whereIn('id', [
                    $user_id,
                    ...$inbox->flatten()->pluck('approval_by')->unique()
                ])
                ->get()
                ->keyBy('id');

        $jadwal = DB::table('tbl_jadwalkomite')
                ->whereIn('id_param', $paramIDs)
                ->get()
                ->keyBy('id_param');

        $ujiSample = DB::table('tbl_uji_sample')
                ->whereIn('id_pengajuan',$pengajuanIDs)
                ->orderBy('id_sample','DESC')
                ->get()
                ->groupBy('id_pengajuan');

        $userPenyelia = $users[$user_id];

        // --- Ambil semua tanggal unik dulu ---
        $tanggalKalibrasi = $this->listTransaksi->pluck('tgl_order')->map(fn($t) => date('Y-m-d', strtotime($t)))->unique();
        
        // --- Query semua data inc_no_order sekaligus ---
        $incNoOrders = DB::table('tbl_uji_kalibrasi')
            ->selectRaw("id_pengajuan, DATE_FORMAT(created_at, '%Y-%m-%d') as created")
            ->whereIn(DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d')"), $tanggalKalibrasi)
            ->orderBy('id_pengajuan', 'asc')
            ->get()
            ->groupBy('created'); // hasil per tanggal

        foreach($this->listTransaksi as $t){
            
            // Internals
            // $tanggalOrder = date('d-m-Y', strtotime($t->tgl_order));
            // $nomor = substr($t->no_berita_acara, 2, 18);
            // $digit = substr($t->no_berita_acara, 17, 3);
            // $digit2 = date("d", strtotime($t->tgl_order));
            // $nomor2 = "IN{$nomor}{$digit2}";
            // $digit3 = substr($nomor2, 20, 2);
            // $nomor3 = substr($nomor2, 0, -5);
            // $nomor4 = $nomor3 . ($digit3 + $digit);
            // --- Nomor Internal ---
            $tglOrder = \Carbon\Carbon::parse($t->tgl_order);
            $tgl_order_str = $tglOrder->format('Y-m-d');
            $bln = $tglOrder->format('m');
            $tgl = $tglOrder->format('d');

            // Ambil data inc_no_order dari hasil query di atas
            $incSet = $incNoOrders->get($tgl_order_str, collect());
            $ids = $incSet->pluck('id_pengajuan')->toArray();
            $index = array_search($t->id_pengajuan, $ids);

            $inc = str_pad(($index !== false ? $index + 1 : 0), 4, '0', STR_PAD_LEFT);

            // Nomor internal final
            $nomor_final_internal = '';
            if (!empty($t->no_berita_acara)) {
                $tanpa_increment_ba = substr($t->no_berita_acara, 0, 14);
                $tanpa_huruf_depan = substr($tanpa_increment_ba, 2);
                $nomor_final_internal = "IN{$tanpa_huruf_depan}{$bln}{$tgl}{$inc}";
            }

            $approvalRole = $approval[$t->id_jenis_pengujian] ?? null;
            $inboxRecord  = $inbox[$t->id_pengajuan][0] ?? null;
            $userAnalis   = $users[$inboxRecord->approval_by] ?? null;
            $jadwalData   = $jadwal[$t->id_param] ?? null;
            $generate_lhu = $ujiSample[$t->id_pengajuan][0] ?? null;
            $tgl_analisis = DB::table('tbl_history_pengajuan')->where('id_pengajuan',  $t->id_pengajuan)->where('urutan',10)->latest()->first();
            $tgl_mulai_pengujian = !empty($tgl_analisis->created_at)? date_format(date_create($tgl_analisis->created_at), 'Y-m-d H:i:s'): '';

            // Hitung selisih hari
            $date1 = new DateTime($generate_lhu->tgl_generate_lhu);
            $date2 = new DateTime($t->tgl_bayar);
            $interval = $date2->diff($date1);
            $selisih = "{$interval->y} Tahun, {$interval->m} Bulan, {$interval->d} Hari";

            $valueSheet[$startRow] = [
                $no,
                $nomor_final_internal,
                $t->kode_sample,
                $t->ket_sample,
                $t->nama_bahan,
                $t->nama_lab,
                $t->pengajuan,
                $userPenyelia->name,
                $userAnalis->name ?? '',
                $t->kriteria_uji,
                $jadwalData->catatan_analis ?? '',
                $t->akreditasi,
                $t->subkon,
                $jadwalData->hasil_analisa ?? '',
                $jadwalData->satuan ?? '',
                $jadwalData->metode_uji ?? '',
                $jadwalData->metode_uji ?? '',
                ($jadwalData->standart ?? '') . ' / ' . ($jadwalData->bakumutu ?? ''),
                $t->tgl_order,
                // $t->tgl_bayar,
                $tgl_mulai_pengujian,
                $t->tgl_generate_lhu,
                $t->spm,
                $selisih
            ];

            $startRow++;
            $no++;
        }

        $this->rowAkhir = $startRow;
        return $valueSheet;
    }

    public function startCell(): string { return 'B1'; }
    public function title(): string { return "Lap-Pengujian-".date('d-m-Y'); }

    public function columnFormats(): array {
        return [
            'Q' => NumberFormat::FORMAT_TEXT,
            'R' => NumberFormat::FORMAT_TEXT,
            'L' => NumberFormat::FORMAT_TEXT,
            'M' => NumberFormat::FORMAT_TEXT,
        ];
    }

    public function registerEvents(): array {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $event->sheet->getDelegate()->getStyle('B1:Y1')
                    ->getAlignment()
                    ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            },
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->mergeCells("B1:Y1");

        $sheet->getStyle('B7:Y'.$this->rowAkhir)->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle'=>'thin']]
        ]);

        return [
            1 => ['font' => ['bold'=>true,'size'=>16]],
            3 => ['font' => ['bold'=>true,'size'=>12,'italic'=>true]],
            4 => ['font' => ['bold'=>true,'size'=>12,'italic'=>true]],
            5 => ['font' => ['bold'=>true,'size'=>12,'italic'=>true]],
            7 => ['font' => ['bold'=>true,'size'=>12]],
        ];
    }
}
