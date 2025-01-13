<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Auth;
use PDF;
use Session;
use Carbon\Carbon;

class DemoController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
     //   $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
	 
	public function index2()
    {
    $wordTest = new \PhpOffice\PhpWord\PhpWord();
 
    $newSection = $wordTest->addSection();
 
    $desc1 = "The Portfolio details is a very useful feature of the web page. You can establish your archived details and the works to the entire web community. It was outlined to bring in extra clients, get you selected based on this details.";
 
    $newSection->addText($desc1, array('name' => 'Tahoma', 'size' => 15, 'color' => 'red'));
 
    $objectWriter = \PhpOffice\PhpWord\IOFactory::createWriter($wordTest, 'Word2007');
    try {
        $objectWriter->save(storage_path('TestWordFile.docx'));
    } catch (Exception $e) {
    }
 
    return response()->download(storage_path('TestWordFile.docx'));

		
    }
	public function index()
    {
  $id_pengajuan = 1659;
	$idsatker = 4;
	$datasatker  = DB::table('tbl_satuankerja')->where('tbl_satuankerja.id_satker', $idsatker)->first();
	$datauser  = DB::table('tbl_uji_kalibrasi')->where('tbl_uji_kalibrasi.id_pengajuan',$id_pengajuan)->first();
	
	$select = array('tbl_uji_parameter.id_pengajuan','tbl_uji_parameter.kriteria_uji','t_tarif.KDTARIF','tbl_uji_parameter.KODE_PP','t_tarif.KDAKUN','tbl_uji_parameter.tarif_kriteria_uji AS JMLTARIF','t_tarif.KDMU','t_tarif.SATUAN');
	$selected_param = DB::table('tbl_uji_parameter')
	->select($select)
    /*	
	->join("t_tarif", function ($join) {
		$join->on("t_tarif.KDTARIF", "=", "tbl_uji_parameter.KODE_PARAM")
		     ->on("t_tarif.JMLTARIF", "=", "tbl_uji_parameter.tarif_kriteria_uji");
	       //  ->on("t_tarif.KODE_PP", "=", "tbl_uji_parameter.KODE_PP");
	}) 
   **/	
   ->join("t_tarif", function ($join) {
			 $join->on("t_tarif.KDTARIF", "=", "tbl_uji_parameter.KODE_PARAM")
			->on("t_tarif.JMLTARIF", "=", "tbl_uji_parameter.tarif_kriteria_uji");
		   // ->on("t_tarif.KODE_PP", "=", "tbl_tarif.KODE_PP");
			})
	->where('tbl_uji_parameter.id_pengajuan', $id_pengajuan)	
	->get();
   // dd($selected_param);
	
    $Kodesatker = $datasatker->KDSATKER;
    $namauser = $datauser->company_biaya;	
    $tgl =  Carbon::now()->addDays(7)->format('Y-m-d h:i:s'); 
 	//$newDateTime = Carbon::now()->addDays(5);
	//dd($tgl);
	$total = 0;
	$i = 0;	
	foreach($selected_param as $p)
	{
	$i = $i++;	
	$req_detail = $req_detail.'#'.$namauser.','.$p->KDTARIF.','.$p->KODE_PP.','.$p->KDAKUN.','.$p->JMLTARIF.','.$p->KDMU.','.$p->SATUAN.','.$p->JMLTARIF.',01,51';
	$total = $total + $p->JMLTARIF;
	}
	//}
	  $ddd = $req_detail;
	  $ddd = substr($req_detail,1);
	  $ddd = explode("#",trim($ddd));
	  $dd2 = array();
	foreach($ddd as $data) {
	  $newdata = explode(",",trim($data));
	  $dd2[] = $newdata;
	}  
     /**
	  "58280",  //User DEV
	  "8295790"  prod
      "SIBskji47g55#%a", //Password
	 **/
	$simponi_url = 'http://10.242.142.90/simponi_ws_dev/index.php/api/simponi/index/format/json';
	$simponi_url2 = 'http://10.242.17.238/index.php/api/simponi/index/format/json';
        $req_header = [
             $id_pengajuan, // TR ID Kl
             "58280",  //User ID
             "SIBskji47g55#%a", //Password
             $tgl,
             "019",   //KDDEPT
             "07",   //KDUNIT
             $Kodesatker,  //KDSATKER
             "F",
             "1",
             $total,
             "Bendahara Penerimaan Baristand Industri Palembang",
             $Kodesatker,   //KDSATKER
             "999999999999999",
             "9999999999999999"
        ];
        $req_data = [
            "header" => $req_header,
            "detail" => $dd2
        ];
		
	  $client = new \GuzzleHttp\Client();      
      $response = $client->post($simponi_url, [
     'form_params' => [
        'simponi_req' =>  '{"method": "billingcode_v4","data": '.json_encode($req_data).'}',
          ],
      ]);  
	  
	  $hasil = $response->getBody();
	  $array  = json_decode($hasil); 
    $dev = '{"method": "billingcode_v4","data": '.json_encode($req_data).'}';
    dd($dev);
    
	  $kode = $array->code; 
	  if($array->response->code == 00){		  
       	  $update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update(array('cara_bayar'=>1,'no_billing'=>$array->response->data[1]));
		  
	      $data_file = array('trx_id' => $array->response->data[0],'id_pengajuan'=>$id_pengajuan,'kode_billing'=>$array->response->data[1],'tgl_jam_billing'=>$array->response->data[2],'tgl_jam_expired_billing' => $array->response->data[3],'created_by' => Auth::user()->id,'file' => $hasil);
	      DB::table('tbl_billing')->insert($data_file); 
      }
    
	 //dd(is_null($request->file('gambar')));
      if (is_null($request->file('gambar'))) {		
		return response()->json(['success'=>'Berhasil']);		
       }else
       {
		$uploadedFile = $request->file('gambar');
    	// $destinationPath = 'public/BA';
        $destinationPath = 'BA';
		$nama_file = $uploadedFile->getClientOriginalName();
		$ext = $uploadedFile->getClientOriginalExtension();
		$filename = time().$id_pengajuan.'.'.$ext;
		$uploadedFile->move($destinationPath,$filename);				
		$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update(array('file_billing'=>$filename));   
		return response()->json(['success'=>'Berhasil']);
	   }		   
	   return response()->json(['error'=>$validator->errors()->all()]);
	
  //	dd($selected_param);
    }	
    public function index3()
    {
		$d = new DNS1D();		
		// initiate FPDI
		$pdf = new Fpdi();
		//$pdf->AddPage();
		$pdf->setSourceFile(public_path('pdf/demo2.pdf'));
        //$pageCount = $pdf->setSourceFile(public_path('pdf/demo2.pdf'));
		/*
		$tplId = $pdf->importPage(1);
		$pdf->useTemplate($tplId);		
		$fontSize = '15';
		$fontColor = `255,0,0`;
		$left = 16;
		$top = 40;
		$text = 'Sample Text over overlay';

		
		$pdf->SetFont("helvetica","B", 15);
        $pdf->SetFontSize('12');
		$pdf->SetXY(158,172);
		$pdf->Cell(20, 10, date('d-m-yy'), 0, 0, 'C');
		
		$pdf->Image($this->barcode(), 160, 180, "png");
		**/
        //$pdf = new FPDI();

        $pageCount = $pdf->setSourceFile(public_path('pdf/demo2.pdf'));

		for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
       
			$templateId = $pdf->importPage($pageNo);
			// get the size of the imported page
			$size = $pdf->getTemplateSize($templateId);

			// create a page (landscape or portrait depending on the imported page size)
			if ($size[0] > $size[1]) {
				$pdf->AddPage('L', array($size[0], $size[1]));
			} else {
				$pdf->AddPage('P', array($size[0], $size[1]));
			}

			// use the imported page
			$pdf->useTemplate($templateId);

			$pdf->SetFont('Helvetica');
			$pdf->SetXY(5, 5);
			$pdf->Write(8, 'Demo');
			$pdf->Image($this->barcode(), 110, 190, "png");
			$pdf->Image($this->barcode(), 8, 190, "png");
			$pdf->Image($this->barcode(), 60, 190, "png");
			$pdf->Image($this->barcode(), 120, 5, "png");
			
		}
		$pdf->Output(); 

    }
	public function barcode()
    {
		$codeData = 'Nama';
        return DNS2D::getBarcodePNGPath($codeData, "QRCODE",3,3);
	}

}
