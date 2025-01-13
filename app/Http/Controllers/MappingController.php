<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Auth;
use PDF;
use Session;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;


class MappingController extends Controller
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
	public function index($ID)
    {	 
	 //2021019 | 2021054
     $t_tarif    = DB::table('t_tarif')
	 ->where('KODE_PP', $ID)
	 ->where('JMLTARIF','<>',0)
	 ->where('ALIAS','')
	 ->get();
	 $no = 1;
     foreach($t_tarif as $list){
		 $ID =	$list->ID;
		 $URAIAN =	$list->TURAIAN;
		 $ALIAS =	$list->ALIAS;
		 $KODE =	$list->KDTARIF;
		 $SIPPT_TARIF  = DB::table('t_tarif')
		 ->where('ALIAS', 'like', '%' . $URAIAN . '%')->first();
		// if($list->id_kode_parameter_uji == '600300500600100'){
		 $HASIL = $no++.'#'.$list->KDTARIF.'(<>)'.$SIPPT_TARIF->ALIAS.'(#1#)'.$URAIAN.'(#2#)';
	     echo nl2br($HASIL."\n");
		 //}		 
         //DB::table('t_tarif')->where('ID', $ID)->update(array('ALIAS' => $SIPPT_TARIF->uraian));      	 
	 }
    }
	public function sink()
    { 	
	 //dd('01');
     $T_UJI_TARIF   = DB::table('tbl_tarif')
	 //->where('id_pengajuan', 1178)
	 ->get();
     foreach($T_UJI_TARIF as $list){
		 $ID =	$list->id;		
		 $KODE_TARIF  = DB::table('t_tarif')
		 ->where('id', '=',$ID)->first();
         $URAIAN = 	$list->uraian;	
      	 $param2 = explode('->', $URAIAN );
		 $jml = count($param2);
	      if($jml == 3){
		  $param = $param2[2];
		  }elseif($jml == 2)
		  {
		   $param = $param2[1];	
		  }
		  else{
		   $param = $param2[3];
		 }	 
		 $SIMPONI  = DB::table('t_tarif')
		 ->where('ALIAS', 'like','%'.$param.'%')->first();		 
		 echo nl2br($param."\n"); 
		 echo nl2br($SIMPONI->KDTARIF."\n"); 
		 
         DB::table('tbl_tarif')->where('id', $ID)->update(array('KODE_PARAM' => $SIMPONI->KDTARIF,'KODE_PP' => '2021019'));      	 
	 }
    }	
	public function sink2()
    { 	
	 //dd('01');
     $T_UJI_TARIF   = DB::table('tbl_uji_parameter')
	 //->where('id_pengajuan', 1178)
	 ->get();
     foreach($T_UJI_TARIF as $list){
		 $ID =	$list->id_parameter_uji;		
		 $KODE_TARIF  = DB::table('t_tarif')
		 ->where('id', '=',$ID)->first();
         $URAIAN = 	$list->kriteria_uji;	
      	 $param2 = explode('->', $URAIAN );
		 $jml = count($param2);
	      if($jml == 3){
		  $param = $param2[2];
		  }elseif($jml == 2)
		  {
		   $param = $param2[1];	
		  }
		  else{
		   $param = $param2[3];
		 }	 
		 $SIMPONI  = DB::table('t_tarif')
		 ->where('ALIAS', 'like','%'.$param.'%')->first();		 
		 echo nl2br($param."\n"); 
		 echo nl2br($SIMPONI->KDTARIF."\n"); 
		 
         DB::table('tbl_uji_parameter')->where('id_parameter_uji', $ID)->update(array('KODE_PARAM' => $SIMPONI->KDTARIF,'KODE_PP' => '2021019'));      	 
	 }
    }
    
   public function billing(Request $request) {
       $simponi_url = 'http://10.242.142.90/simponi_ws_dev/index.php/api/simponi/index/format/json';
        $bill = [
            "sipipit12345781",   //TR ID Kl
            "58280",            //user ID
            "SIBskji47g55#%a", //password
            "820220506241439",   //kode billing 
             "019",   //kode KL
             "07",   //kode satker
             "247246"  //kode eselon
        ];
      $client = new \GuzzleHttp\Client();      
      $response = $client->post($simponi_url, [
     'form_params' => [
        'simponi_req' =>  '{"method": "inquirybilling_v2","data": '.json_encode($bill).'}',
          ],
      ]);
      // dd($response);       

       echo $response->getBody();

    } 
    public function tarif(Request $request)
    {
	$id_pengajuan = 446;	
	$select = array('tbl_uji_parameter.id_pengajuan','tbl_uji_parameter.kriteria_uji','t_tarif.KDTARIF','tbl_uji_parameter.KODE_PP','t_tarif.KDAKUN','tbl_uji_parameter.tarif_kriteria_uji AS JMLTARIF','t_tarif.KDMU','t_tarif.SATUAN');
	$selected_param = DB::table('tbl_uji_parameter')
	->select($select)	
	->join("t_tarif", function ($join) {
		$join->on("t_tarif.KODE_TRF", "=", "tbl_uji_parameter.KODE_PARAM")
		     ->on("t_tarif.JMLTARIF", "=", "tbl_uji_parameter.tarif_kriteria_uji")
	         ->on("t_tarif.KODE_PP", "=", "tbl_uji_parameter.KODE_PP");
	})  
	->where('tbl_uji_parameter.id_pengajuan', $id_pengajuan)
	//->where('tbl_uji_parameter.id', 1081)		
	->get();
  //  dd($selected_param);
 	$tgl =  Carbon::now()->format('m-d-Y H:i:s'); 
	//dd($tgl);
	$total = 0;
    //$req_detail = '';
	//if (is_array($req_detail)) {
	$i = 0;	
	foreach($selected_param as $p)
	{
	$i = $i++;	
	$req_detail = $req_detail.'#'.'nama_wajib_bayar,'.$p->KDTARIF.','.$p->KODE_PP.','.$p->KDAKUN.','.$p->JMLTARIF.','.$p->KDMU.','.$p->SATUAN.','.$p->JMLTARIF.',01,51';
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
   // $req_detail = [
            // ["nama_wajib_bayar",001515,2021054,425283,116000,1,"per contoh",116000,"01","51"],["nama_wajib_bayar",001515,2021054,425283,116000,1,"per contoh",116000,"01","51"],["nama_wajib_bayar",001515,2021054,425283,116000,1,"per contoh",116000,"01","51"]
    // ];
  $simponi_url = 'http://10.242.142.90/simponi_ws_dev/index.php/api/simponi/index/format/json';
        $req_header = [
            "sipipit12345781", // TR ID Kl
             "58280",  //User ID
             "SIBskji47g55#%a", //Password
             $tgl,
             "019",   //kode KL
             "07",   //kode satker
             "247246",  //kode eselon
             "F",
             "1",
             $total,
             "nama_wajib_bayar",
             "247246",
             "999999999999999",
             "9999999999999999"
        ];

		
        $req_data = [
            "header" => $req_header,
            "detail" => $dd2,
            //"detail2" => $req_detail
        ];		
		//$hasil = '{"method":"billingcode_v4","data":{"header":["sipipit12345781","58280","SIBskji47g55#%a","2022-06-02 23:59:00","019","07","247246","F","1",762000,"nama_wajib_bayar","247246","999999999999999","9999999999999999"],"detail":[["nama_wajib_bayar","001515","2021054","425283","116000","1","per contoh","116000","01","51"],["nama_wajib_bayar","001515","2021054","425283","116000","1","per contoh","116000","01","51"],["nama_wajib_bayar","001515","2021054","425283","116000","1","per contoh","116000","01","51"],["nama_wajib_bayar","001517","2021054","425283","138000","1","per contoh","138000","01","51"],["nama_wajib_bayar","001517","2021054","425283","138000","1","per contoh","138000","01","51"],["nama_wajib_bayar","001517","2021054","425283","138000","1","per contoh","138000","01","51"]],"detail2":[["nama_wajib_bayar",845,2021054,425283,116000,1,"per contoh",116000,"01","51"],["nama_wajib_bayar",845,2021054,425283,116000,1,"per contoh",116000,"01","51"],["nama_wajib_bayar",845,2021054,425283,116000,1,"per contoh",116000,"01","51"]]},"response":{"code":"00","message":"Sukses","data":["2022060228533177","820220602241939","2022-06-02 17:44:47","2022-06-02 23:59:00"]}}';
      $client = new \GuzzleHttp\Client();      
      $response = $client->post($simponi_url, [
     'form_params' => [
        'simponi_req' =>  '{"method": "billingcode_v4","data": '.json_encode($req_data).'}',
          ],
      ]);	
	  $hasil = $response->getBody();
	  $array  = json_decode($hasil); 
	  $kode = $array->code; 
	  if($array->response->code == 00){
	  //dd($array->response->data[4]); 
	  $update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update(array('file_billing'=>$filename,'no_billing'=>$array->response->data[0]));
	  
	  $data_file = array('trx_id' => $array->response->data[0],'id_pengajuan'=>$id_pengajuan,'kode_billing'=>$array->response->data[1],'tgl_jam_billing'=>$array->response->data[2],'tgl_jam_expired_billing' => $array->response->data[3],'created_by' => Auth::user()->id);
	  DB::table('tbl_billing')->insert($data_file); 
	  
	  }
	 // dd('01');

      // dd($response);       

      echo $response->getBody();
		
	}	
	public function tarif2(Request $request)
    {
	   
      $simponi_url = 'http://10.242.142.90/simponi_ws_dev/index.php/api/simponi/index/format/json';
        $req_header = [
            "sipipit12345781", // TR ID Kl
             "58280",  //User ID
             "SIBskji47g55#%a", //Password
             "2022-06-15 23:59:00",
             "019",   //kode KL
             "07",   //kode satker
             "247246",  //kode eselon
             "F",
             "1",
             1650000,
             "nama_wajib_bayar",
             "247246",
             "999999999999999",
             "9999999999999999"
        ];
        $req_detail = [
            ["nama_wajib_bayar",
            "002176",
            "2021054",
            "425421",
            1650000,
            1,
            "per orang per hari",
            1650000,
            "01",
            "51"]
        ];
        $req_data = [
            "header" => $req_header,
            "detail" => $req_detail
        ];
		
		//dd($req_data);
      $client = new \GuzzleHttp\Client();
      
      $response = $client->post($simponi_url, [
     'form_params' => [
        'simponi_req' =>  '{"method": "billingcode_v4","data": '.json_encode($req_data).'}',
          ],
      ]);
      // dd($response);       

       echo $response->getBody();
		
	}	
}