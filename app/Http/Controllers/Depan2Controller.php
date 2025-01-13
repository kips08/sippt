<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Auth;
use Session;

class Depan2Controller extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
		$level = Session::get('_LEVEL_NAME');
		$user_id = Auth::user()->id;
		$akses = Session::get('_AKSES');
		$role_id = Session::get('_ROLEID');
		$idsatker = Session::get('_ID_SATKER');
	//	dd($akses);
			if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan')
			{
			 $select = array('tbl_uji_kalibrasi.*', 'tbl_kontrak.*');
				$pengajuan = DB::table('tbl_kontrak')->select($select)
				->leftjoin('tbl_uji_kalibrasi', 'tbl_uji_kalibrasi.id_kontrak', '=', 'tbl_kontrak.id_kontrak')
				->where('tbl_kontrak.kd_lg', $user_id)
				->where('tbl_uji_kalibrasi.status','>', 0)
				->groupBy('tbl_kontrak.id_kontrak')
				->get();

				$view = view('kontrak/Pelanggan',['pengajuan' => $pengajuan,'draf' => $pengajuan2]);

			}
			elseif(substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Bendahara'){

				$select = array('tbl_uji_kalibrasi.*', 'tbl_kontrak.*');
				$pengajuan = DB::table('tbl_kontrak')->select($select)
				->leftjoin('tbl_uji_kalibrasi', 'tbl_uji_kalibrasi.id_kontrak', '=', 'tbl_kontrak.id_kontrak')
				->where('tbl_uji_kalibrasi.id_satker', $idsatker)
				->where('tbl_uji_kalibrasi.status','>', 0)
				->groupBy('tbl_kontrak.id_kontrak')
				->get();
				//$view = "dasboard/Bendaara";
			//	dd('de');
				$view = view('kontrak/Bendaara',['pengajuan' => $pengajuan]);

			}
			else{
			}
	       return $view;
    }

    public function indexByKontrak($id_kontrak)
    {
		$level = Session::get('_LEVEL_NAME');
		$user_id = Auth::user()->id;
		$akses = Session::get('_AKSES');
		$role_id = Session::get('_ROLEID');
		$idsatker = Session::get('_ID_SATKER');
		//dd($akses);
			if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan')
			{
				$select = array('tbl_uji_kalibrasi.total_bayar as total_bayar','tbl_uji_kalibrasi.jml_hari as jml_hari','tbl_uji_kalibrasi.qty_ppc as qty_ppc','tbl_uji_kalibrasi.bsert as bsert','tbl_uji_kalibrasi.created_at as created','tbl_uji_kalibrasi.status as state','tbl_uji_kalibrasi.uraian_pengujian','tbl_uji_kalibrasi.no_berita_acara','tbl_inbox.*','tbl_approval.output');

				$pengajuan = DB::table('tbl_uji_kalibrasi')->select($select)
				->join('tbl_inbox', 'tbl_inbox.id_pengajuan', '=', 'tbl_uji_kalibrasi.id_pengajuan')
				->leftjoin("tbl_approval",function($join){
				 $join->on("tbl_approval.id_jns_uji","=","tbl_uji_kalibrasi.id_jenis_pengujian")
                ->on("tbl_approval.urutan","=","tbl_uji_kalibrasi.next_urutan");})
				->where('tbl_uji_kalibrasi.created_by', $user_id)
                ->where('tbl_uji_kalibrasi.status','!=','0')
                ->where('tbl_uji_kalibrasi.id_kontrak',$id_kontrak)
                ->groupBy('tbl_inbox.id_pengajuan')
                ->orderBy('tbl_uji_kalibrasi.id_pengajuan','desc')
				->get();

				$select = array('tbl_kontrak.*','tbl_bayar_kontrak.*');
			    $billing = DB::table('tbl_bayar_kontrak')->select($select)
			    ->Join('tbl_kontrak', 'tbl_bayar_kontrak.id_kontrak', '=', 'tbl_kontrak.id_kontrak')
			    ->where('tbl_bayar_kontrak.id_kontrak', $id_kontrak)
                ->where('tbl_bayar_kontrak.deleted_at', null)
				->groupBy('tbl_bayar_kontrak.file_bill')
			    ->get();
		        //dd($pengajuan);
                $view = view('kontrak/Pelanggan',[
                    'pengajuan' => $pengajuan,'billing'=>$billing,
                    'id_kontrak' => $id_kontrak
                ]);

			}
			elseif(substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan'){
				//$pengajuan = DB::table('tbl_uji_kalibrasi')->get();
				$select = array('tbl_uji_kalibrasi.*', 'tbl_inbox.created_at as start','tbl_inbox.updated_at as end','tbl_inbox.status as stat','tbl_approval.*');
				$pengajuan = DB::table('tbl_uji_kalibrasi')->select($select)
				->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
				->leftjoin("tbl_approval",function($join){
				 $join->on("tbl_approval.id_jns_uji","=","tbl_uji_kalibrasi.id_jenis_pengujian")
                ->on("tbl_approval.urutan","=","tbl_uji_kalibrasi.next_urutan");})
				->where([['tbl_inbox.role', '=', $role_id ],])
				->where('tbl_uji_kalibrasi.id_satker', $idsatker)
				->where('tbl_uji_kalibrasi.status','>', 0)
				->orderBy('tbl_inbox.id', 'DESC')
				->groupBy('tbl_uji_kalibrasi.id_pengajuan')
				->get();

				$select2 = array('tbl_uji_kalibrasi.*');
				$pengajuan2 = DB::table('tbl_uji_kalibrasi')->select($select2)
				->where('tbl_uji_kalibrasi.created_pic', $user_id)
				->where('tbl_uji_kalibrasi.status',0)
				->get();

				$view = view('kontrak/CS',['pengajuan' => $pengajuan,'draf' => $pengajuan2]);
			 }
			 elseif(substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' || substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI'){
				//$pengajuan = DB::table('tbl_uji_kalibrasi')->get();
				$select = array('tbl_uji_kalibrasi.*', 'tbl_inbox.created_at as start','tbl_inbox.updated_at as end','tbl_inbox.status as stat','tbl_approval.*');
				$pengajuan = DB::table('tbl_uji_kalibrasi')->select($select)
				->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
				->leftjoin("tbl_approval",function($join){
				 $join->on("tbl_approval.id_jns_uji","=","tbl_uji_kalibrasi.id_jenis_pengujian")
                ->on("tbl_approval.urutan","=","tbl_uji_kalibrasi.next_urutan");})
				->where([['tbl_inbox.role', '=', $role_id ],])
				->where('tbl_uji_kalibrasi.id_satker', $idsatker)
				->where('tbl_uji_kalibrasi.status','>', 0)
				->orderBy('tbl_inbox.id', 'DESC')
				->groupBy('tbl_uji_kalibrasi.id_pengajuan')
				->get();
				//$view = "dasboard/CS";
				$view = view('kontrak/CS',['pengajuan' => $pengajuan]);
			 }
			elseif(substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Bendahara'){

				$select = array('tbl_uji_kalibrasi.*', 'tbl_inbox.created_at as start','tbl_inbox.updated_at as end','tbl_inbox.status as stat','tbl_approval.*');
				$pengajuan = DB::table('tbl_uji_kalibrasi')->select($select)
				->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
				->leftjoin("tbl_approval",function($join){
				 $join->on("tbl_approval.id_jns_uji","=","tbl_uji_kalibrasi.id_jenis_pengujian")
                ->on("tbl_approval.urutan","=","tbl_uji_kalibrasi.next_urutan");})
				->where([['tbl_inbox.role', '=', $role_id ],])
				->where('tbl_uji_kalibrasi.id_satker', $idsatker)
				->where('tbl_uji_kalibrasi.status','>', 0)
				->orderBy('tbl_inbox.id', 'DESC')
				->groupBy('tbl_uji_kalibrasi.id_pengajuan')
				->get();
				//$view = "dasboard/Bendaara";
				$view = view('kontrak/Bendaara',['pengajuan' => $pengajuan]);

			}
			else{
			}
	      return $view;
    }

   	public function approvebyr(Request $request){
        $id_bayar = !empty($request->id_bayar) ? (int)$request->id_bayar : 0;


        $selectKontrak = DB::table('tbl_bayar_kontrak')->where('id_bayar',$id_bayar)->first();
        //update pengajuan
        $data1 = [
            "lunas" => 1
        ];

        //satu pengajuan
        $updateUjiKalibrasi = DB::table("tbl_uji_kalibrasi")->where("id_pengajuan",$selectKontrak->id_pengajuan)->update($data1);
        //lebih dari satu pengajuan
        $selectBayarKontraks = DB::table('tbl_bayar_kontrak')->where('nobil',$selectKontrak->nobil)->get();
        foreach($selectBayarKontraks as $bayarKontrak){
            $updateUjiKalibrasi = DB::table("tbl_uji_kalibrasi")->where("id_pengajuan",$bayarKontrak->id_pengajuan)->update($data1);
        }

		$data = array(
			'tgl_approve'	=> date('Y-m-d H:i:s'),
			'status' => 3
		);
        echo DB::table('tbl_bayar_kontrak')->where('id_bayar',$id_bayar)->update($data);

    }

    public function getDataRequest(Request $request){

		//$level = Session::get('_LEVEL_NAME');
		$user_id = Auth::user()->id;
		$akses = Session::get('_AKSES');
		$role_id = Session::get('_ROLEID');
		$idsatker = Session::get('_ID_SATKER');

        $dataRequest = $request->get('dataRequest');
		$kode = $request->get('kode');

        $level       = Auth::user()->level;
        $level_data  = DB::table('tbl_level')->where('id', $level)->first();
        $dataReq = '';
        switch ($dataRequest) {
            case 'all':
				if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan')
				{
				$dataReq = DB::table('tbl_uji_kalibrasi')->select(DB::raw('sum(total_bayar) as count'))->where('created_by', $user_id)->where('status','>',0)->where('type_bayar','kontrak')->get();
				}elseif (substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan'){
				$dataReq = DB::table('tbl_uji_kalibrasi')->select(DB::raw('sum(total_bayar) as count'))->where('id_satker', $idsatker)->where('status','>',0)->where('type_bayar','kontrak')->get();
				}elseif (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Bendahara'){
				$dataReq = DB::table('tbl_uji_kalibrasi')->select(DB::raw('sum(total_bayar) as count'))->where('id_satker', $idsatker)->where('status','>',0)->where('type_bayar','kontrak')->get();
                }else {
				$dataReq = DB::table('tbl_uji_kalibrasi')->select(DB::raw('sum(total_bayar) as count'))->where('type_bayar','kontrak')->get();
				}
                break;
			case 'pending':
		       if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan')
				{
				$dataReq = DB::table('tbl_uji_kalibrasi')->select(DB::raw('sum(total_bayar) as count'))->where('created_by', $user_id)->where('status','>',0)->where('lunas',null)->where('type_bayar','kontrak')->get();
				}elseif (substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan'){
				$dataReq = DB::table('tbl_uji_kalibrasi')->select(DB::raw('sum(total_bayar) as count'))->where('id_satker', $idsatker)->where('status','>',0)->where('lunas',null)->where('type_bayar','kontrak')->get();
				}elseif (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Bendahara'){
				$dataReq = DB::table('tbl_uji_kalibrasi')->select(DB::raw('sum(total_bayar) as count'))->where('id_satker', $idsatker)->where('status','>',0)->where('lunas',null)->where('type_bayar','kontrak')->get();
                }else {
				$dataReq = DB::table('tbl_uji_kalibrasi')->select(DB::raw('sum(total_bayar) as count'))->where('lunas','<>',1)->where('type_bayar','kontrak')->get();
				}
                break;
			case 'lunas':
               if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan')
				{
				$dataReq = DB::table('tbl_uji_kalibrasi')->select(DB::raw('sum(total_bayar) as count'))->where('created_by', $user_id)->where('status','>',0)->where('lunas',1)->where('type_bayar','kontrak')->get();
				}elseif (substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan'){
				$dataReq = DB::table('tbl_uji_kalibrasi')->select(DB::raw('sum(total_bayar) as count'))->where('id_satker', $idsatker)->where('status','>',0)->where('lunas',1)->where('type_bayar','kontrak')->get();
				}elseif (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Bendahara'){
				$dataReq = DB::table('tbl_uji_kalibrasi')->select(DB::raw('sum(total_bayar) as count'))->where('id_satker', $idsatker)->where('status','>',0)->where('lunas',1)->where('type_bayar','kontrak')->get();
                }else {
				$dataReq = DB::table('tbl_uji_kalibrasi')->select(DB::raw('sum(total_bayar) as count'))->where('type_bayar','kontrak')->get();
				}
                break;
            }
        echo $dataReq[0]->count;
    }
}
