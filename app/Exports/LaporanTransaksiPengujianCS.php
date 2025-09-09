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

    protected $paramMap = [];
    protected $sertifikatMap = [];
    protected $emailMap = [];
    protected $kodePelangganMap = [];
    protected $ketTarMap = [];
    protected $inboxMap = [];

    public function __construct($namaPembuat, $tanggalAwal, $tanggalAkhir, $listTransaksi, $jnsRpt, $listDraft)
    {
        $this->namaPembuat = $namaPembuat;
        $this->tanggalAwal = $tanggalAwal;
        $this->tanggalAkhir = $tanggalAkhir;
        $this->listTransaksi = $listTransaksi;
        $this->jnsRpt = $jnsRpt;

        $idPengajuanList = collect($listTransaksi)->pluck('id_pengajuan')->unique();
        $userIds = collect($listTransaksi)->pluck('created_by')->unique();

        $this->paramMap = DB::table('tbl_uji_parameter')->whereIn('id_pengajuan', $idPengajuanList)->get()->groupBy('id_pengajuan');
        $this->sertifikatMap = DB::table('tbl_uji_sample')->whereIn('id_pengajuan', $idPengajuanList)->get()->groupBy('id_pengajuan');
        $this->emailMap = DB::table('users')->whereIn('id', $userIds)->pluck('email', 'id');
        $this->kodePelangganMap = DB::table('tbl_pelanggan')->whereIn('emails', $this->emailMap->values())->pluck('kode_pelanggan', 'emails');
        $this->ketTarMap = DB::table('tbl_jadwalkomite')->whereIn('id_pengajuan', $idPengajuanList)->get()->groupBy('id_pengajuan')->map(fn($rows) => implode(', ', $rows->pluck('catatan_analis')->toArray()));
        $this->inboxMap = DB::table('tbl_inbox')->whereIn('id_pengajuan', $idPengajuanList)->get()->groupBy('id_pengajuan');
    }

    private function generateNomorInternal($pengajuan)
    {
        $tglKalibrasi = date("d-m-Y", strtotime($pengajuan->created_at));
        $bln = date("m", strtotime($tglKalibrasi));
        $tgl = date("d", strtotime($tglKalibrasi));

        $idsPengajuan = DB::table('tbl_uji_kalibrasi')
            ->whereDate('created_at', $tglKalibrasi)
            ->orderBy('id_pengajuan')
            ->pluck('id_pengajuan')
            ->toArray();

        $urutan = array_search($pengajuan->id_pengajuan, $idsPengajuan) + 1;
        $increment = str_pad($urutan, 4, '0', STR_PAD_LEFT); // hasil: 0001 dst

        $tanpa_increment_ba = substr($pengajuan->no_berita_acara,0,14);		  
        $tanpaHurufDepan = substr($tanpa_increment_ba, 2); // BA2407120004 -> 2407120004

        return $pengajuan->no_berita_acara
            ? "IN{$tanpaHurufDepan}{$bln}{$tgl}{$increment}"
            : '';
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
            "No", "Nomor Order", "Nomor Internal", "Nama Perusahaan", "No Hp", "Email", "Alamat",
            "Jenis Pembayaran", "Jenis Pelanggan", "Jenis Pengajuan", "Acuan Peraturan", "Merek Contoh",
            "Penerima Contoh", "Lokasi", "Lat", "Lot", "Ket. Lainnya", "Jenis Sample", "Kode Contoh",
            "Keterangan Sample", "Nama Labolatorium", "No Sertifikat", "Tanggal Masuk", "Tanggal Bayar",
            "Tanggal Sample", "Tanggal Pengujian", "Tanggal Keluar", "Tanggal Cetak Tanda Terima", "Parameter",
            "Keterangan Parameter", "Jumlah Parameter", "Tarif", "Diskon", "SPM", "Status Terakhir", "Keterangan Uji"
        ];

        $sheet[] = $headers;

        $x = 7;
        $nomer = 1;

        foreach ($this->listTransaksi as $trx) {
            $email = $this->emailMap[$trx->created_by] ?? '-';
            $kode_pelanggan = $this->kodePelangganMap[$email] ?? '-';
            $parameters = $this->paramMap[$trx->id_pengajuan] ?? collect();
            $samples = $this->sertifikatMap[$trx->id_pengajuan] ?? collect();

            $param = $parameters->pluck('kriteria_uji')
                ->map(fn($k) => implode('->', array_slice(explode('->', $k), -2)))
                ->implode(",\n");
            $total_tarif = $parameters->sum('tarif_kriteria_uji');
            $total_tarif = number_format($total_tarif, 0, ',', '.');
            $total_tarif = Str::replace('.', ',', $total_tarif);
            $total_diskon = $parameters->sum('diskon');
                
            $sertifikat = $samples->pluck('kode_lhu')->implode(",\n");
            $kode_sample = $samples->pluck('kode_sample')->implode(",\n");
            $ket_sample = $samples->pluck('ket_sample')->implode(",\n");
            $jenis_sample = $samples->pluck('nama_bahan')->implode(",\n");

            $createdAt = Carbon::parse($trx->created_at)->format('d-m-Y');
            $tglBayar = $trx->tgl_bayar ? Carbon::parse($trx->tgl_bayar)->format('d-m-Y H:i:s') : '-';
            $tglTtd = $trx->tgl_ttd ? Carbon::parse($trx->tgl_ttd)->format('d-m-Y') : '';

            $inbox = $this->inboxMap[$trx->id_pengajuan] ?? collect();
            $tglSample = optional($inbox->firstWhere('urutan', 8))->created_at;
            $tglMasuk = optional($inbox->firstWhere('urutan', 9))->created_at;
            $tglSelesai = optional($inbox->firstWhere('urutan', 13))->created_at;
            $tglMasuk = $tglMasuk ? Carbon::parse($tglMasuk)->format('d-m-Y H:i:s') : '';
            $tglSelesai = $tglSelesai ? Carbon::parse($tglSelesai)->format('d-m-Y H:i:s') : '';

            $status = match ($trx->status) {
                0 => 'Draft',
                4 => 'Sudah Selesai',
                default => $trx->aktivitas ?? 'Dalam Proses'
            };

            $catatanParam = $this->ketTarMap[$trx->id_pengajuan] ?? '-';
            $nomor_internal = $this->generateNomorInternal($trx);

            $sheet[] = [
                $nomer++, $trx->no_berita_acara, $nomor_internal, $trx->nama_kontak_pengusul,
                $trx->hp_pengusul, $trx->email_pengusul, $trx->alamat_kontak_pengusul,
                $trx->nama_bayar, $trx->tipe, $trx->jns_pengujian, $trx->acuan, $trx->merek_sample,
                $trx->penerima_contoh, $trx->lokasi, $trx->lat, $trx->lot, $trx->keterangan,
                $trx->jenis_sample, $kode_sample, $ket_sample, $trx->nama_lab, $sertifikat,
                $createdAt, $tglBayar, $tglSample, $tglMasuk, $tglSelesai, $tglTtd,
                $param, $catatanParam, count($parameters),
                $total_tarif, $total_diskon . ' %',
                $trx->spm, $status, $trx->uraian_pengujian
            ];

            $x++;
        }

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
        return [];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $event->sheet->getDelegate()->getStyle("B1:AJ1")
                    ->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            },
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->mergeCells("B1:AJ1");
        $sheet->getStyle('B7:AJ' . $this->rowAkhir)->applyFromArray([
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
