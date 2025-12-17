<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Input;
use Auth;
use Session;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use App\Exports\LaporanSurvey;
use Maatwebsite\Excel\Facades\Excel;
use File;
use Carbon\Carbon;


class SurveyController extends Controller
{
    //

	public function __construct(){
        $this->middleware('auth');
    }

	public function index(){
		$user_id = Auth::user()->id;
		$level = Session::get('_LEVEL_NAME');
		$role_id = Session::get('_ROLEID');

		if(Session::get('_SURVEY') > 0){
			$survey = DB::table('tbl_survey')->where('tbl_survey.deleted_at', null)->get();
			if (Session::get('_LEVEL_NAME') == 'Admin')
			{
				return view('survey',['survey' => $survey]);
			}
			else
			{
			return view('surveyuser',['survey' => $survey]);
			}

		}else{
			// return response()->json(['error' => 'Unauthenticated.'], 401);
			return abort(401);
		}
	}

	public function isisurvey(Request $request){
		$id = 3;
		$idpg 	= $request->idpg;
		//dd($idpg);
		$question = '';
		$survey = '';
		if(Session::get('_SURVEY') > 0){
			if($id > 0){
				$choice = DB::table('tbl_survey_question_choice')->where([['deleted_at', null]])->orderBy('order_number', 'ASC')->get();
				$question = DB::table('tbl_survey_question')->where([['deleted_at', null],['id_survey', $id],])->orderBy('order_number', 'ASC')->get();
				$survey = DB::table('tbl_survey')->where([['deleted_at', null],['id_survey', $id],])->first();
			}
			return view('isi_survey',['question' => $question,'survey'=>$survey,'choice'=>$choice,'idpg'=>$idpg]);
		}else{
			return abort(401);
		}
	}

	public function simpan(Request $request){
		$id_survey = !empty($request->id_survey) ? (int)$request->id_survey : 0;

		$survey_name = !empty($request->survey_name) ? ucwords($request->survey_name) : '';
		$status = !empty($request->status) ?(int) $request->status : 0;
		$save = '';
		$data = array();
		$data = array(
			'survey_name'	=> $survey_name,
			'status'		=> $status
		);

		if($id_survey > 0){
			DB::table('tbl_survey')->where('id_survey',$id_survey)->update($data);
			$save = $id_survey;
		}else{
			$data += array('created_at' => date('Y-m-d H:i:s'),'created_by' => Auth::user()->id);
			$save = DB::table('tbl_survey')->insert($data);
		}

		echo $save;
	}

	public function del(Request $request){
		$id_user = !empty($request->id_user) ? (int)$request->id_user : 0;
		$data = array(
			'deleted_at'	=> date('Y-m-d H:i:s')
		);
		echo DB::table('tbl_survey')->where('id_survey',$id_user)->update($data);
	}

	public function question($id=0){
		$question = '';
		$survey = '';
		if(Session::get('_SURVEY') > 0){
			if($id > 0){
				$question = DB::table('tbl_survey_question')->where([['deleted_at', null],['id_survey', $id],])->orderBy('order_number', 'ASC')->get();
				$survey = DB::table('tbl_survey')->where([['deleted_at', null],['id_survey', $id],])->first();
			}
			return view('question',['question' => $question,'survey'=>$survey]);
		}else{
			return abort(401);
		}
  	}

	public function simpan_question(Request $request){
		$id_survey = !empty($request->id_survey) ? (int)$request->id_survey : 0;
		$id_question = !empty($request->id_question) ? (int)$request->id_question : 0;
		$ord_numb = !empty($request->ord_numb) ? (int)$request->ord_numb : 0;
		$question = !empty($request->question) ? $request->question : '';
		$question_type = !empty($request->ans_type) ? $request->ans_type : '';
		$save = '';
		$data = array();
		$data = array(
			'order_number'	=> $ord_numb,
			'question_type'	=> $question_type,
			'question'		=> $question
		);

		if($id_question > 0){
			DB::table('tbl_survey_question')->where('id_question',$id_question)->update($data);
			$save = $id_survey;
		}else{
			$data += array('created_at' => date('Y-m-d H:i:s'),'created_by' => Auth::user()->id,'id_survey'=>$id_survey);
			$save = DB::table('tbl_survey_question')->insert($data);
		}

		echo $save;
	}

	public function del_question(Request $request){
		$id_user = !empty($request->id_user) ? (int)$request->id_user : 0;
		$data = array(
			'deleted_at'	=> date('Y-m-d H:i:s')
		);
		echo DB::table('tbl_survey_question')->where('id_question',$id_user)->update($data);
	}

	public function choice($id=0){
		$question = '';
		$choice = '';
		$survey = '';
		if(Session::get('_SURVEY') > 0){
			if($id > 0){
				$choice = DB::table('tbl_survey_question_choice')->where([['deleted_at', null],['id_question', $id],])->orderBy('order_number', 'ASC')->get();
				$question = DB::table('tbl_survey_question')->where([['deleted_at', null],['id_question', $id],])->first();
				$survey = DB::table('tbl_survey')->where([['deleted_at', null],['id_survey', $question->id_survey],])->first();
			}
			return view('choice',['question' => $question,'choice'=>$choice,'survey'=>$survey]);
		}else{
			return abort(401);
		}
  	}

	public function simpan_choice(Request $request){
		$id_choice = !empty($request->id_choice) ? (int)$request->id_choice : 0;
		$id_question = !empty($request->id_question) ? (int)$request->id_question : 0;
		$ord_numb = !empty($request->ord_numb) ? (int)$request->ord_numb : 0;
		$choice = !empty($request->choice) ? $request->choice : '';
		$save = '';
		$data = array();
		$data = array(
			'order_number'	=> $ord_numb,
			'choice'		=> $choice
		);

		if($id_choice > 0){
			DB::table('tbl_survey_question_choice')->where('id_sqc',$id_choice)->update($data);
			$save = $id_choice;
		}else{
			$data += array('created_at' => date('Y-m-d H:i:s'),'created_by' => Auth::user()->id,'id_question'=>$id_question);
			$save = DB::table('tbl_survey_question_choice')->insert($data);
		}

		echo $save;
	}

	public function del_choice(Request $request){
		$id_user = !empty($request->id_user) ? (int)$request->id_user : 0;
		$data = array(
			'deleted_at'	=> date('Y-m-d H:i:s')
		);
		echo DB::table('tbl_survey_question_choice')->where('id_sqc',$id_user)->update($data);
	}

	public function preview($id=0){
		$question = '';
		$survey = '';
		if(Session::get('_SURVEY') > 0){
			if($id > 0){
				$choice = DB::table('tbl_survey_question_choice')->where([['deleted_at', null]])->orderBy('order_number', 'ASC')->get();
				$question = DB::table('tbl_survey_question')->where([['deleted_at', null],['id_survey', $id],])->orderBy('order_number', 'ASC')->get();
				$survey = DB::table('tbl_survey')->where([['deleted_at', null],['id_survey', $id],])->first();
			}
			return view('preview',['question' => $question,'survey'=>$survey,'choice'=>$choice]);
		}else{
			return abort(401);
		}
  	}
	public function simpan_answer(Request $request){
		$save = '';
		$id_user 		= Auth::user()->id;
		$idpg = !empty($request->id_pg) ? $request->id_pg : '';
		Log::info('Showing user profile for user: ');
		Log::info($idpg);
		// $update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $idpg)->update(array('survey'=>1));
	    // $update = DB::table('tbl_uji_kalibrasi')->update(array('survey'=>1));
		$this->simpan_answer2($request);

		$kode = DB::table('tbl_uji_kalibrasi')->select('kode_uji')->where('id_pengajuan', $idpg)->first();
		// $data = [
		// 	'survey_name' => $request->survey_name,
		// 	'id_survey' => $request->id_survey,
		// 	'id_pengajuan' => $idpg,
		// 	'jawaban' => json_encode($request->answer)
		// ];
		echo $kode->kode_uji;
	}

	public function simpan_answer2(Request $request){

		$id_user 		= Auth::user()->id;
		$id_survey 		= !empty($request->id_survey) ? (int)$request->id_survey : 0;
		$survey_name 	= !empty($request->survey_name) ? (int)$request->survey_name : 0;
		$id_question	= !empty($request->id_question) ? (int)$request->id_question : 0;
		$idpg			= !empty($request->id_pg) ? (int)$request->id_pg : 0;
		$question 		= !empty($request->question) ? $request->input('question') : '';
		$_question 		= !empty($request->_question) ? $request->input('_question') : '';
		$_type 			= !empty($request->_type) ? $request->input('_type') : '';
		// $question_type = !empty($request->ans_type) ? $request->ans_type : '';
		
		$save = '';
		$answer = array();
		$answer['id_user'] 		= $id_user;
		$answer['id_survey']	= $id_survey;
		$answer['id_pengajuan']	= $idpg;
		$answer['created_at']	= date('Y-m-d H:i:s');
		// $cek_exist = DB::table('tbl_survey_answer')->where('deleted_at', null)
		// 			->where('id_user', $id_user)
		// 			->where('id_survey', $id_survey)
		// 			->first();
		// dd($cek_exist);
		// if (!empty($cek_exist)) {
		// 	$save = -1;
		// }else{
			// submit to survey_answer header table
			$id_answer = DB::table('tbl_survey_answer')->insertGetId($answer);
			$req = $request->all();
			// $id_answer = DB::table('survey_answer')->insertGetId($answer);
			$count = count($request->question);
			if ($id_answer>0) {
				//submit to survey_answer_detail
				$details = array();
					for ($i=0; $i < $count; $i++) {
						$details['id_answer'] 	= $id_answer;
						$details['id_question'] = $question[$i];

						switch ($_type[$question[$i]]) {
							case 'checkbox':
							$obj = 'checkboxÞ'.$question[$i];

							if (isset($req[$obj])) {
								$length = count($req[$obj]);
								foreach ($req[$obj] as $key => $value) {
										$details['answer'] = $value;
										$details['created_at'] = date('Y-m-d H:i:s');
										$save = DB::table('survey_answer_detail')->insert($details);
								}

							}
							break;

							case 'radiogroup':
							$obj = 'radiogroupÞ'.$question[$i];

							if (isset($req[$obj])) {
									$details['answer'] = $req[$obj];
									$details['created_at'] = date('Y-m-d H:i:s');
									$save = DB::table('tbl_survey_answer_detail')->insert($details);
							}
							break;

							case 'comment':
							$obj = 'commentÞ'.$question[$i];
							if (isset($req[$obj])) {
										$details['answer'] = $req[$obj];
										$details['created_at'] = date('Y-m-d H:i:s');
										$save = DB::table('tbl_survey_answer_detail')->insert($details);
							}
							break;
					}

				}
			}
		// }
		$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $idpg)->update(array('survey'=>1));
		echo $save;
	}

	public function hasilSurvey(Request $request){
		$idsatker = Session::get('_ID_SATKER');
		$akses = Session::get('_AKSES');

		$tgl1 = date('01-m-Y',strtotime("-2 month")); //awal bulan
		// $tgl1 =  Carbon::now()->addMonthsNoOverflow(-1)->format(date('01-m-Y'));
		if ($request->has('tgl1') != null) {
			$tgl1 = $request->input('tgl1');
			session(['idx-tgl1' => $tgl1]); //save to session
		} else {
			//load from session
			if ($request->session()->has('idx-tgl1')) {
				$tgl1 = $request->session()->get('idx-tgl1', date(date('01-m-Y')));
			}
		}
       	// $tgl2 =  Carbon::now()->addMonthsNoOverflow(1)->format('t-m-Y');
		$tgl2 = date('t-m-Y');  //akhir bulan
		if ($request->has('tgl2') != null) {
			$tgl2 = $request->input('tgl2');
			session(['idx-tgl2' => $tgl2]); //save to session
		} else {
			//load from session
			if ($request->session()->has('idx-tgl2')) {
				$tgl2 = $request->session()->get('idx-tgl2', date('t-m-Y'));
			}
		}
		if (Session::get('_LEVEL_NAME') == 'Admin') {
			$data['survey'] = DB::table('tbl_survey_answer')
								->select('tbl_survey_answer.id_answer', 'tbl_uji_kalibrasi.no_berita_acara','tbl_uji_kalibrasi.created_at', 'tbl_survey_answer.created_at as survey_date', 'users.name')
								->selectRaw("(Select nama_satker from tbl_satuankerja where tbl_satuankerja.id_satker = tbl_uji_kalibrasi.id_satker) as nama_satker")
								->join('tbl_uji_kalibrasi', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_survey_answer.id_pengajuan')
								->join('users', 'users.id', '=', 'tbl_survey_answer.id_user')
								->whereBetween('tbl_uji_kalibrasi.created_at', [
											[
												Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), 
												Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()
											]
										]
									)
								->get();
		}else{
			$data['survey'] = DB::table('tbl_survey_answer')
								->select('tbl_survey_answer.id_answer', 'tbl_uji_kalibrasi.no_berita_acara','tbl_uji_kalibrasi.created_at', 'tbl_survey_answer.created_at as survey_date', 'users.name')
								->selectRaw("(Select nama_satker from tbl_satuankerja where tbl_satuankerja.id_satker = tbl_uji_kalibrasi.id_satker) as nama_satker")
								->join('tbl_uji_kalibrasi', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_survey_answer.id_pengajuan')
								->join('users', 'users.id', '=', 'tbl_survey_answer.id_user')
								->where('tbl_uji_kalibrasi.id_satker', $idsatker)
								->whereBetween('tbl_uji_kalibrasi.created_at', [
											[
												Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), 
												Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()
											]
										]
									)
								->get();
		}
		$data['tgl1'] = $tgl1;
		$data['tgl2'] = $tgl2;
		return view('hasil-survey',$data);
	}

	public function hasilSurveyDetail($id){
		$idsatker = Session::get('_ID_SATKER');
		$data['detail'] = DB::table('tbl_survey_answer')
							->join('tbl_uji_kalibrasi', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_survey_answer.id_pengajuan')
							->join('users', 'users.id', '=', 'tbl_survey_answer.id_user')
							->where('tbl_survey_answer.id_answer', $id)
							->first();

		$data['survey'] = DB::table('tbl_survey_answer_detail')
							->select('tbl_survey_question.question')
							->selectRaw("
								CASE 
									WHEN tbl_survey_answer_detail.answer REGEXP '^[0-9]+$' > 0 
									THEN (select choice from tbl_survey_question_choice where tbl_survey_question_choice.id_sqc = tbl_survey_answer_detail.answer)
									ELSE tbl_survey_answer_detail.answer
								END AS answer
							")
							->join('tbl_survey_question', 'tbl_survey_question.id_question', '=', 'tbl_survey_answer_detail.id_question')
							->where('tbl_survey_answer_detail.id_answer', $id)
							->get();
		return view('hasil-survey-detail',$data);
	}

	function cetakSurvey(Request $request){
		ini_set('max_execution_time', 0);
		$kode_satker = Session::get('_KODESATKER');
		$level = Session::get('_LEVEL_NAME');

		$tgl1 = date('01-m-Y',strtotime("-2 month")); //awal bulan
		// $tgl1 =  Carbon::now()->addMonthsNoOverflow(-1)->format(date('01-m-Y'));
		if ($request->has('tgl1') != null) {
			$tgl1 = $request->input('tgl1');
			session(['idx-tgl1' => $tgl1]); //save to session
		} else {
			//load from session
			if ($request->session()->has('idx-tgl1')) {
				$tgl1 = $request->session()->get('idx-tgl1', date(date('01-m-Y')));
			}
		}
       	// $tgl2 =  Carbon::now()->addMonthsNoOverflow(1)->format('t-m-Y');
		$tgl2 = date('t-m-Y');  //akhir bulan
		if ($request->has('tgl2') != null) {
			$tgl2 = $request->input('tgl2');
			session(['idx-tgl2' => $tgl2]); //save to session
		} else {
			//load from session
			if ($request->session()->has('idx-tgl2')) {
				$tgl2 = $request->session()->get('idx-tgl2', date('t-m-Y'));
			}
		}

		if(Session::get('_LEVEL_NAME') == 'Admin'){
			$namaFile = "Laporan Hasil Survey .xlsx";
			
			$data = DB::table('tbl_survey_answer')
						->select('tbl_survey_answer.*', 'tbl_uji_kalibrasi.*','tbl_uji_kalibrasi.created_at as order_date', 'tbl_survey_answer.created_at as survey_date', 'users.name')
						->selectRaw("(Select nama_satker from tbl_satuankerja where tbl_satuankerja.id_satker = tbl_uji_kalibrasi.id_satker) as nama_satker")
						->join('tbl_uji_kalibrasi', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_survey_answer.id_pengajuan')
						->join('users', 'users.id', '=', 'tbl_survey_answer.id_user')
						->whereBetween('tbl_uji_kalibrasi.created_at', [
									[
										Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), 
										Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()
									]
								]
							)
						->get();
		}else{
			$satker = DB::table('tbl_satuankerja')->select('nama_satker')->where('id_satker',$kode_satker)->first();
			$namaFile = "Laporan Hasil Survey ".$satker->nama_satker.".xlsx";
			
			$data = DB::table('tbl_survey_answer')
						->select('tbl_survey_answer.*', 'tbl_uji_kalibrasi.*','tbl_uji_kalibrasi.created_at as order_date', 'tbl_survey_answer.created_at as survey_date', 'users.name')
						->selectRaw("(Select nama_satker from tbl_satuankerja where tbl_satuankerja.id_satker = tbl_uji_kalibrasi.id_satker) as nama_satker")
						->join('tbl_uji_kalibrasi', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_survey_answer.id_pengajuan')
						->join('users', 'users.id', '=', 'tbl_survey_answer.id_user')
						->where('tbl_uji_kalibrasi.id_satker', $kode_satker)
						->whereBetween('tbl_uji_kalibrasi.created_at', [
									[
										Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), 
										Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()
									]
								]
							)
						->get();
		}
		$user = User::find(Auth::user()->id); 


		$question = DB::table('tbl_survey_question')
					->where('id_survey', 3)
					->get();


		$detail = DB::table('tbl_survey_answer_detail')
					->select('tbl_survey_answer_detail.id_question','tbl_survey_answer_detail.id_answer')
					->selectRaw("
						CASE 
							WHEN tbl_survey_answer_detail.answer REGEXP '^[0-9]+$' > 0 
							THEN (select choice from tbl_survey_question_choice where tbl_survey_question_choice.id_sqc = tbl_survey_answer_detail.answer)
							ELSE tbl_survey_answer_detail.answer
						END AS answer
					")
					->get();

		$file = Excel::download(new LaporanSurvey($user->name, $question,$data,$detail), $namaFile);

		return $file;
	}

}
