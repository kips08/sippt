<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Illuminate\Support\Facades\DB;

class LaporanSurvey implements FromArray,WithCustomStartCell,
ShouldAutoSize,WithTitle,WithStyles,WithColumnFormatting,WithEvents
{
    /**
    * @return \Illuminate\Support\Collection
    */
    // public function collection()
    // {
    //     //
    // }
    
    public $namaPembuat = "";
    public $tanggalAwal = "";
    public $tanggalAkhir = "";
    public $data = "";
    public $detail = "";
    public $question = "";
    public $listDraft = array();
    public $jnsRpt = "";
    public $rowAkhir = 0;

    public function __construct($namaPembuat,$question,$data,$detail){
        $this->namaPembuat = $namaPembuat;
        $this->question = $question;
        $this->data = $data;
        $this->detail = $detail;
    }

    public function array(): array{

        $valueSheet = [];
        $valueSheet[0] =  ["Laporan Hasil Survey "];
        $valueSheet[1] =  ["","","","","",""];
        $valueSheet[2] =  ["Dibuat oleh : ",$this->namaPembuat];
        $valueSheet[3] =  ["Tanggal : ",date('d-m-Y')];
        $valueSheet[4] =  ["","","","","",""];
        $valueSheet[5] =  ["","","","","",""];

        $header = ["No", "Satuan Kerja", "Tanggal Order", "Tanggal Survey", "Nama", "No Order"];
        $jumlah_pertanyaan = count($this->question);
        for ($i = 1; $i <= $jumlah_pertanyaan; $i++) {
            $header[] = "Pertanyaan " . $i;
            $header[] = "Jawaban " . $i;
        }
        $valueSheet[6] = $header;
        
        $x=7;
        $nomer =1;
        foreach ($this->data as $row) {
            $tampung = [
                $nomer,  // Column for "No"
                $row->nama_satker,  // Column for "No"
                date('d-m-Y H:i:s', strtotime($row->order_date)),  // Column for "Nama"
                date('d-m-Y H:i:s', strtotime($row->survey_date)),  // Column for "Nama"
                $row->name,  // Column for "Nama"
                $row->no_berita_acara  // Column for "No Order"
            ];
    
            // Initialize question-answer columns for each question
            foreach ($this->question as $pertanyaan) {
                $foundAnswer = null;
    
                // Search for matching answer for the current row and question
                foreach ($this->detail as $rows) {
                    if ($row->id_answer == $rows->id_answer && $rows->id_question == $pertanyaan->id_question) {
                        $foundAnswer = $rows->answer;
                        break;  // Stop searching once a matching answer is found
                    }
                }
    
                // Append the question and answer to the row, if no answer, put blank
                $tampung[] = $pertanyaan->question;  // Pertanyaan
                $tampung[] = $foundAnswer ?? "";  // Jawaban, leave blank if no answer found
            }
    
            // Add the constructed row to the value sheet
            $valueSheet[$x] = $tampung;
    
            $x++;
            $nomer++;
        }


        $this->rowAkhir = $x;

        return $valueSheet;
    }

    public function startCell(): string
    {
        return 'B1';
    }

    public function title(): string
    {
        $newDate = date('d-m-Y');
        return "Lap-Pengujian-$newDate";
    }

    public function columnFormats(): array
    {
        return [
         //   'D' => NumberFormat::FORMAT_DATE_DDMMYYYY,
         //   'H' => NumberFormat::FORMAT_DATE_DDMMYYYY,
        ];
    }

    public function registerEvents(): array
    {
        
        return [
            AfterSheet::class    => function(AfterSheet $event) {

           
                        $stylest="B1:D1";

                
                $event->sheet->getDelegate()->getStyle($stylest)
                                ->getAlignment()
                                ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
   
            },
        ];
    }

    public function styles(Worksheet $sheet)
    {
        
                $mergeCells="B1:D1";
        

        $sheet->mergeCells($mergeCells);

        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '00000000'],
                ],
            ],
        ];

                // $sheet->getStyle('B7:D'.$this->rowAkhir)->applyFromArray($styleArray);

        return [
            // Style the first row as bold text.
            1    => ['font' => ['bold' => true,'size' => 16]],
            3    => ['font' => ['bold' => true,'size' => 12,'italic' => true]],
            4    => ['font' => ['bold' => true,'size' => 12,'italic' => true]],
            5    => ['font' => ['bold' => true,'size' => 12,'italic' => true]],
            7    => ['font' => ['bold' => true,'size' => 12]],
        ];
    }

}
