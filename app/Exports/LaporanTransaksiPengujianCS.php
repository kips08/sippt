<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Str;

class LaporanTransaksiPengujianCS implements FromArray, WithCustomStartCell,
    ShouldAutoSize, WithTitle, WithStyles, WithColumnFormatting, WithEvents
{
    public $namaPembuat;
    public $tanggalAwal;
    public $tanggalAkhir;
    public $listTransaksi;
    public $jnsRpt;
    public $rowAkhir = 0;
    public $grandTotalTarif = 0; // **BARU: Menyimpan Grand Total**

    protected $paramMap = [];
    protected $sertifikatMap = [];
    protected $emailMap = [];
    protected $kodePelangganMap = [];
    protected $ketTarMap = [];
    protected $inboxMap = [];
    protected $internalNumberMap = []; // **BARU: Menyimpan Nomor Internal yang sudah dihitung**

    public function __construct($namaPembuat, $tanggalAwal, $tanggalAkhir, $listTransaksi, $jnsRpt, $listDraft)
    {
        $this->namaPembuat = $namaPembuat;
        $this->tanggalAwal = $tanggalAwal;
        $this->tanggalAkhir = $tanggalAkhir;
        $this->listTransaksi = $listTransaksi;
        $this->jnsRpt = $jnsRpt;

        $idPengajuanList = collect($listTransaksi)->pluck('id_pengajuan')->unique();
        $userIds = collect($listTransaksi)->pluck('created_by')->unique();
        
        // Dapatkan semua tanggal pengajuan unik untuk optimasi query nomor internal
        $datesToQuery = collect($listTransaksi)->pluck('created_at')->map(fn($date) => Carbon::parse($date)->toDateString())->unique()->toArray();
        
        // --- PRE-FETCHING DATA ---
        $this->paramMap = DB::table('tbl_uji_parameter')->whereIn('id_pengajuan', $idPengajuanList)->get()->groupBy('id_pengajuan');
        $this->sertifikatMap = DB::table('tbl_uji_sample')->whereIn('id_pengajuan', $idPengajuanList)->get()->groupBy('id_pengajuan');
        $this->emailMap = DB::table('users')->whereIn('id', $userIds)->pluck('email', 'id');
        $this->kodePelangganMap = DB::table('tbl_pelanggan')->whereIn('emails', $this->emailMap->values())->pluck('kode_pelanggan', 'emails');
        $this->ketTarMap = DB::table('tbl_jadwalkomite')->whereIn('id_pengajuan', $idPengajuanList)->get()->groupBy('id_pengajuan')->map(fn($rows) => implode(', ', $rows->pluck('catatan_analis')->toArray()));
        $this->inboxMap = DB::table('tbl_inbox')->whereIn('id_pengajuan', $idPengajuanList)->get()->groupBy('id_pengajuan');
        
        // **OPTIMASI KRUSIAL: Pre-fetch semua urutan Nomor Internal**
        $this->internalNumberMap = $this->preFetchInternalNumbers($datesToQuery, $listTransaksi);
    }
    
    // **FUNGSI BARU UNTUK PRE-FETCHING NOMOR INTERNAL**
    private function preFetchInternalNumbers(array $datesToQuery, $listTransaksi)
    {
        $internalNumberMap = [];
        
        // Ambil semua ID pengajuan yang dibuat pada tanggal-tanggal tersebut
        $allIds = DB::table('tbl_uji_kalibrasi')
            ->select('id_pengajuan', DB::raw("DATE(created_at) as created_date"))
            ->whereIn(DB::raw("DATE(created_at)"), $datesToQuery)
            ->orderBy('created_date')
            ->orderBy('id_pengajuan')
            ->get();

        // Kelompokkan dan hitung urutan harian di PHP
        $groupedIds = $allIds->groupBy('created_date');

        foreach ($listTransaksi as $trx) {
            $tglKalibrasi = Carbon::parse($trx->created_at)->toDateString();
            $idsPengajuanHariIni = $groupedIds[$tglKalibrasi] ?? collect();
            
            if ($idsPengajuanHariIni->isEmpty()) continue;
            
            // Konversi ke array ID dan cari index urutan
            $idsArray = $idsPengajuanHariIni->pluck('id_pengajuan')->toArray();
            $urutan = array_search($trx->id_pengajuan, $idsArray);

            if ($urutan !== false) {
                $urutan += 1; // Index array dimulai dari 0, urutan dari 1
                $increment = str_pad($urutan, 4, '0', STR_PAD_LEFT);
                
                $bln = date("m", strtotime($tglKalibrasi));
                $tgl = date("d", strtotime($tglKalibrasi));
                
                $tanpa_increment_ba = substr($trx->no_berita_acara,0,14); 
                $tanpaHurufDepan = substr($tanpa_increment_ba, 2); 

                $internalNumber = $trx->no_berita_acara
                    ? "IN{$tanpaHurufDepan}{$bln}{$tgl}{$increment}"
                    : '';
                
                $internalNumberMap[$trx->id_pengajuan] = $internalNumber;
            }
        }
        
        return $internalNumberMap;
    }


    // **REFACTOR: Menggunakan data yang sudah dihitung**
    private function getNomorInternal($pengajuan)
    {
        return $this->internalNumberMap[$pengajuan->id_pengajuan] ?? '';
    }

    public function array(): array
    {
        $sheet = [];
        $sheet[] = ["Laporan Transaksi Pengujian"];
        $sheet[] = ["", "", "", "", "", ""];
        $sheet[] = ["Dibuat oleh:", $this->namaPembuat];
        $sheet[] = ["Tanggal:", date('d-m-Y')];
        $sheet[] = ["Periode:", "$this->tanggalAwal hingga $this->tanggalAkhir"];
        $sheet[] = ["", "", "", "", "", ""];

        $headers = [
            "No", //1
            "Nomor Order", //2
            "Nomor Internal", //3
            "Nomor Kalibrasi", //4
            "Nama Laporan", //5
            "Alamat Laporan", //6
            "Nama Akun", //7            
            "No Hp", //8
            "Email", //9
            "Alamat", //10
            "Jenis Pembayaran", //11
            "Jenis Pelanggan", //12
            "Jenis Pengajuan", //13
            "Acuan Peraturan", //14
            "Merek Contoh", //15
            "Penerima Contoh", //16
            "Lokasi", //17
            "Lat", //18
            "Lot", //19
            "Ket. Lainnya", //20
            "Jenis Sample", //21
            "Kode Contoh", //22
            "Keterangan Sample", //23
            "Nama Labolatorium", //24
            "No Sertifikat", //25
            "Tanggal Masuk", //26
            "Tanggal Bayar", //27
            "Tanggal Sample", //28
            "Tanggal Pengujian", //29
            "Tanggal Keluar", //30
            "Tanggal Cetak LHU", //31
            // "Tanggal Cetak Tanda Terima", //31
            "Parameter", //32
            "Keterangan Parameter", //33
            "Jumlah Parameter", //34
            "Tarif", //35
            // "Diskon", //36
            "SPM", //37
            "Status Terakhir", //38
            "Keterangan Uji" //39
        ];

        $sheet[] = $headers;

        $x = 7;
        $nomer = 1;
        $this->grandTotalTarif = 0; // Reset Grand Total

        foreach ($this->listTransaksi as $trx) {
            $email = $this->emailMap[$trx->created_by] ?? '-';
            $kode_pelanggan = $this->kodePelangganMap[$email] ?? '-';
            $parameters = $this->paramMap[$trx->id_pengajuan] ?? collect();
            $samples = $this->sertifikatMap[$trx->id_pengajuan] ?? collect();

            $param = $parameters->pluck('kriteria_uji')
                ->map(fn($k) => implode('->', array_slice(explode('->', $k), -2)))
                ->implode(",\n");
                
            $raw_total_tarif = $parameters->sum('tarif_kriteria_uji');
            $this->grandTotalTarif += $raw_total_tarif; // **TAMBAHAN: Hitung Grand Total**
            
            $total_tarif = (float) $raw_total_tarif;
            // $total_tarif = number_format($raw_total_tarif, 0, ',', '.');
            // $total_tarif = Str::replace('.', ',', $total_tarif);
            
            $total_diskon = $parameters->sum('diskon');
                
            $sertifikat = $samples->pluck('kode_lhu')->implode(",\n");
            $kode_sample = $samples->pluck('kode_sample')->implode(",\n");
            $ket_sample = $samples->pluck('ket_sample')->implode(",\n");
            $jenis_sample = $samples->pluck('nama_bahan')->implode(",\n");

            $createdAt = Carbon::parse($trx->created_at)->format('d-m-Y');
            $tglBayar = $trx->tgl_bayar ? Carbon::parse($trx->tgl_bayar)->format('d-m-Y H:i:s') : '-';
            $tglTtd = $trx->tgl_ttd ? Carbon::parse($trx->tgl_ttd)->format('d-m-Y') : '';

            $inbox = $this->inboxMap[$trx->id_pengajuan] ?? collect();
            
            // Menggunakan helper function optional() untuk kode yang lebih ringkas
            $tglSample = optional($inbox->firstWhere('urutan', 8))->created_at;
            $tglMasuk = optional($inbox->firstWhere('urutan', 9))->created_at;
            $tglSelesai = optional($inbox->firstWhere('urutan', 13))->created_at;
            
            $tglSample = $tglSample ? Carbon::parse($tglSample)->format('d-m-Y H:i:s') : '';
            $tglMasuk = $tglMasuk ? Carbon::parse($tglMasuk)->format('d-m-Y H:i:s') : '';
            $tglSelesai = $tglSelesai ? Carbon::parse($tglSelesai)->format('d-m-Y H:i:s') : '';

            $nomor_kalibrasi = $trx->kl_nomor ?? '-';

            $status = match ($trx->status) {
                0 => 'Draft',
                4 => 'Sudah Selesai',
                default => $trx->aktivitas ?? 'Dalam Proses'
            };

            $catatanParam = $this->ketTarMap[$trx->id_pengajuan] ?? '-';
            
            // **PENGGUNAAN FUNGSI BARU**: Ambil nomor internal dari map
            $nomor_internal = $this->getNomorInternal($trx); 

            $sheet[] = [
                $nomer++, //1
                $trx->no_berita_acara, //2
                $nomor_internal, //3
                $nomor_kalibrasi, //4
                $trx->company_laporan, //5
                $trx->alamat_company_laporan, //6
                $trx->nama_kontak_pengusul, //7
                $trx->hp_pengusul, //8
                $trx->email_pengusul, //9
                $trx->alamat_kontak_pengusul, //10
                $trx->nama_bayar, //11
                $trx->tipe, //12
                $trx->jns_pengujian, //13
                $trx->acuan, //14
                $trx->merek_sample, //15
                $trx->penerima_contoh, //16
                $trx->lokasi, //17
                $trx->lat, //18
                $trx->lot, //19
                $trx->keterangan, //20
                $trx->jenis_sample, //21
                $kode_sample, //22
                $ket_sample, //23
                $trx->nama_lab, //24
                $sertifikat, //25
                $createdAt, //26
                $tglBayar, //27
                $tglSample, //28
                $tglMasuk, //29
                $tglSelesai, //30
                $trx->tgl_cetak_lhu, //31
                // $tglTtd, //31
                $param, //32
                $catatanParam, //33
                count($parameters), //34
                $total_tarif, //35
                // $total_diskon . ' %', //36
                $trx->spm, //37
                $status, //38
                $trx->uraian_pengujian //39
            ];

            $x++;
        }
        
        // **BARIS BARU: Menambahkan Total Tarif**
        $totalRow = array_fill(0, count($headers), '');
        $totalRow[count($headers) - 5] = 'TOTAL KESELURUHAN'; // Kolom 32 (Tarif)
        $totalRow[count($headers) - 4] = $this->grandTotalTarif;
        $sheet[] = $totalRow;
        $x++;
        
        $this->rowAkhir = $x;
        return $sheet;
    }

    public function startCell(): string
    {
        return 'B1';
    }

    public function title(): string
    {
        return "Lap-Pengujian-" . date('d-m-Y');
    }

    public function columnFormats(): array
    {
        // Kolom M adalah Nominal Order (Kolom ke-13)
        // Format #.##0 atau #,##0_ digunakan untuk menampilkan nominal tanpa desimal 
        // dengan pemisah ribuan yang benar sesuai locale Excel (umumnya titik di ID).
        $formatRibuanTanpaDesimal = '#,##0'; 
        
        return [
            // Kolom M (Nominal Order) diformat sebagai angka ribuan tanpa desimal
            'AG' => $formatRibuanTanpaDesimal, 
            
            // Kolom Q dan R dipertahankan jika digunakan di bagian lain
            // 'Q' => NumberFormat::FORMAT_TEXT, 
            // 'R' => NumberFormat::FORMAT_TEXT,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $sheet->getStyle("B1:AM1")
                    ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                
                // **TAMBAHAN: Style untuk baris Total**
                $totalRowRange = "B" . ($this->rowAkhir) . ":AJ" . ($this->rowAkhir);
                $sheet->getStyle($totalRowRange)->applyFromArray([
                    'font' => ['bold' => true],
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'color' => ['argb' => 'FFFFD700'], // Kuning Emas
                    ],
                ]);
            },
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->mergeCells("B1:AM1");
        $sheet->getStyle('B7:AM' . $this->rowAkhir)->applyFromArray([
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
}