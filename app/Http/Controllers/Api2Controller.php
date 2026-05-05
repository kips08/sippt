<?php
namespace App\Http\Controllers;
use App\Models\NotificationMessage;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\ApiModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Auth;
use Mail;
use Illuminate\Support\Str;
use App\Http\Service\NatsService;

class Api2Controller extends Controller
{
	public function login()
	{
		if (Auth::attempt(['username' => request('username'), 'password' => request('password')])) {
			$user = Auth::user();
			$user->api_token = Str::random(100);
			$user->save();
			return response()->json(['success' => $user], 200);
		} else {
			return response()->json(['error' => 'Unauthorised'], 401);
		}
	}

	public function get_satker2()
	{
		$all = DB::table('tbl_satuankerja')
			->select('id_satker', 'kode_satker', 'nama_satker','singkatan as nama_satker_singkat','alamat')
			->get();
		return response()->json($all, 200);
	}

	public function get_negara2()
	{
		$all = DB::table('tbl_negara')
			->select('ID as kode_negara', 'nama_negara')
			->get();
		return response()->json($all, 200);
	}

	public function get_provinsi2()
	{
		$all = DB::table('tbl_provinsi')
			->select('kode_provinsi', 'nama_provinsi')
			->get();
		return response()->json($all, 200);
	}

	public function get_kabupaten2($id = 0)
	{
		$all = DB::table('tbl_kabupaten')->where('id_provinsi', $id)
			->select('id_provinsi as kode_provinsi', DB::raw("REPLACE(kode_kabupaten, '.', '') as kode_kabupaten"), 'nama_kabupaten')
			->get();
		return response()->json($all, 200);
	}

	public function get_all_pengujian2($id = 0)
	{
		$id = base64_decode($id);
		//dd($id); 
		$all = ApiModel::where("kode_uji", "=", "01")->where("id_satker", "=", $id)
			->select('no_berita_acara AS no_order', 'nama_pelanggan AS nama_pelanggan', 'jenis_pelanggan AS jenis_pelanggan', 'id_satker AS id_satker', 'tanggal AS tanggal_order', 'tanggal_selesai AS tanggal_selesai', 'merek_sample AS keterangan_uji', 'ket_pengujian AS keterangan_lainnya', 'total_bayar AS total_bayar', 'jml_sample AS jml_sample')
			->get();
		return response()->json($all, 200);
	}

	public function get_all_kalibrasi2($id = 0)
	{
		$id = base64_decode($id);
		$all = ApiModel::where("kode_uji", "=", "03")->where("id_satker", "=", $id)
			->select('no_berita_acara AS no_order', 'nama_pelanggan AS nama_pelanggan', 'id_satker AS id_satker', 'tanggal AS tanggal_order', 'tanggal_selesai AS tanggal_selesai', 'merek_sample AS keterangan_uji', 'ket_pengujian AS keterangan_lainnya', 'uraian_pengujian AS uraian_pengujian', 'total_bayar AS total_bayar', 'jml_sample AS jml_sample')
			->get();
		return response()->json($all, 200);
	}

	public function get_all_sertifikasi2($id)
	{
		$id = base64_decode($id);
		$all = ApiModel::where("kode_uji", "=", "05")->where("id_satker", "=", $id)
			->select('no_berita_acara AS no_order', 'jenis_pelanggan AS jenis_pelanggan', 'nama_pelanggan AS nama_pelanggan', 'id_satker AS id_satker', 'tanggal AS tanggal_order', 'tanggal_selesai AS tanggal_selesai', 'merek_sample AS keterangan_uji', 'ket_pengujian AS keterangan_lainnya', 'total_bayar AS total_bayar', 'jml_sample AS jml_sample')
			->get();
		return response()->json($all, 200);
	}

	public function get_all_pelatihan2($id)
	{
		$id = base64_decode($id);
		$all = ApiModel::where("kode_uji", "=", "06")->where("id_satker", "=", $id)
			->select('no_berita_acara AS no_order', 'nama_pelanggan AS nama_pelanggan', 'jenis_pelanggan AS jenis_pelanggan', 'id_satker AS id_satker', 'tanggal AS tanggal_order', 'tanggal_selesai AS tanggal_selesai', 'merek_sample AS keterangan_uji', 'ket_pengujian AS keterangan_lainnya', 'uraian_pengujian AS uraian_pengujian', 'total_bayar AS total_bayar', 'jml_sample AS jml_sample')
			->get();
		return response()->json($all, 200);
	}

	public function get_all_inspeksiteknis2($id)
	{
		//dd('01'); 
		$id = base64_decode($id);
		$all = ApiModel::where("kode_uji", "=", "07")->where("id_satker", "=", $id)
			->select('no_berita_acara AS no_order', 'nama_pelanggan AS nama_pelanggan', 'jenis_pelanggan AS jenis_pelanggan', 'id_satker AS id_satker', 'tanggal AS tanggal_order', 'tanggal_selesai AS tanggal_selesai', 'merek_sample AS keterangan_uji', 'ket_pengujian AS keterangan_lainnya', 'uraian_pengujian AS uraian_pengujian', 'total_bayar AS total_bayar', 'jml_sample AS jml_sample')
			->get();
		return response()->json($all, 200);
	}

	public function get_all_teknologiproses2($id)
	{
		//dd('01');
		$id = base64_decode($id);
		$all = ApiModel::where("kode_uji", "=", "08")->where("id_satker", "=", $id)
			->select('no_berita_acara AS no_order', 'nama_pelanggan AS nama_pelanggan', 'jenis_pelanggan AS jenis_pelanggan', 'id_satker AS id_satker', 'tanggal AS tanggal_order', 'tanggal_selesai AS tanggal_selesai', 'merek_sample AS keterangan_uji', 'ket_pengujian AS keterangan_lainnya', 'uraian_pengujian AS uraian_pengujian', 'total_bayar AS total_bayar', 'jml_sample AS jml_sample')
			->get();
		return response()->json($all, 200);
	}

	public function get_all_konsultasi2($id)
	{
		//dd('01');
		$id = base64_decode($id);
		$all = ApiModel::where("kode_uji", "=", "09")->where("id_satker", "=", $id)
			->select('no_berita_acara AS no_order', 'nama_pelanggan AS nama_pelanggan', 'jenis_pelanggan AS jenis_pelanggan', 'id_satker AS id_satker', 'tanggal AS tanggal_order', 'tanggal_selesai AS tanggal_selesai', 'merek_sample AS keterangan_uji', 'ket_pengujian AS keterangan_lainnya', 'uraian_pengujian AS uraian_pengujian', 'total_bayar AS total_bayar', 'jml_sample AS jml_sample')
			->get();
		return response()->json($all, 200);
	}

	public function get_all_inkubator2($id)
	{
		//dd('01');
		$id = base64_decode($id);
		$all = ApiModel::where("kode_uji", "=", "10")->where("id_satker", "=", $id)
			->select('no_berita_acara AS no_order', 'nama_pelanggan AS nama_pelanggan', 'jenis_pelanggan AS jenis_pelanggan', 'id_satker AS id_satker', 'tanggal AS tanggal_order', 'tanggal_selesai AS tanggal_selesai', 'merek_sample AS keterangan_uji', 'ket_pengujian AS keterangan_lainnya', 'uraian_pengujian AS uraian_pengujian', 'total_bayar AS total_bayar', 'jml_sample AS jml_sample')
			->get();
		return response()->json($all, 200);
	}

	public function get_all_rbpi2($id)
	{
		//dd('01');
		$id = base64_decode($id);
		$all = ApiModel::where("kode_uji", "=", "15")->where("id_satker", "=", $id)
			->select('no_berita_acara AS no_order', 'nama_pelanggan AS nama_pelanggan', 'jenis_pelanggan AS jenis_pelanggan', 'id_satker AS id_satker', 'tanggal AS tanggal_order', 'tanggal_selesai AS tanggal_selesai', 'merek_sample AS keterangan_uji', 'ket_pengujian AS keterangan_lainnya', 'uraian_pengujian AS uraian_pengujian', 'total_bayar AS total_bayar', 'jml_sample AS jml_sample')
			->get();
		return response()->json($all, 200);
	}

	public function get_all_lainnya2($id)
	{
		//dd('01');
		$id = base64_decode($id);
		$all = ApiModel::where("kode_uji", "=", "12")->where("id_satker", "=", $id)
			->select('no_berita_acara AS no_order', 'nama_pelanggan AS nama_pelanggan', 'jenis_pelanggan AS jenis_pelanggan', 'id_satker AS id_satker', 'tanggal AS tanggal_order', 'tanggal_selesai AS tanggal_selesai', 'merek_sample AS keterangan_uji', 'ket_pengujian AS keterangan_lainnya', 'uraian_pengujian AS uraian_pengujian', 'total_bayar AS total_bayar', 'jml_sample AS jml_sample')
			->get();
		return response()->json($all, 200);
	}

	public function get_all_ti2($id)
	{
		//dd('01');
		$id = base64_decode($id);
		$all = ApiModel::where("kode_uji", "=", "11")->where("id_satker", "=", $id)
			->select('no_berita_acara AS no_order', 'nama_pelanggan AS nama_pelanggan', 'jenis_pelanggan AS jenis_pelanggan', 'id_satker AS id_satker', 'tanggal AS tanggal_order', 'tanggal_selesai AS tanggal_selesai', 'merek_sample AS keterangan_uji', 'ket_pengujian AS keterangan_lainnya', 'uraian_pengujian AS uraian_pengujian', 'total_bayar AS total_bayar', 'jml_sample AS jml_sample')
			->get();
		return response()->json($all, 200);
	}

	public function get_all_ujip2($id)
	{
		//dd('01');
		$id = base64_decode($id);
		$all = ApiModel::where("kode_uji", "=", "16")->where("id_satker", "=", $id)
			->select('no_berita_acara AS no_order', 'nama_pelanggan AS nama_pelanggan', 'jenis_pelanggan AS jenis_pelanggan', 'id_satker AS id_satker', 'tanggal AS tanggal_order', 'tanggal_selesai AS tanggal_selesai', 'merek_sample AS keterangan_uji', 'ket_pengujian AS keterangan_lainnya', 'uraian_pengujian AS uraian_pengujian', 'total_bayar AS total_bayar', 'jml_sample AS jml_sample')
			->get();
		return response()->json($all, 200);
	}

	public function get_all_pba2($id)
	{
		//dd('01');
		$id = base64_decode($id);
		$all = ApiModel::where("kode_uji", "=", "17")->where("id_satker", "=", $id)
			->select('no_berita_acara AS no_order', 'nama_pelanggan AS nama_pelanggan', 'jenis_pelanggan AS jenis_pelanggan', 'id_satker AS id_satker', 'tanggal AS tanggal_order', 'tanggal_selesai AS tanggal_selesai', 'merek_sample AS keterangan_uji', 'ket_pengujian AS keterangan_lainnya', 'uraian_pengujian AS uraian_pengujian', 'total_bayar AS total_bayar', 'jml_sample AS jml_sample')
			->get();
		return response()->json($all, 200);
	}

	public function get_all_smutu2($id)
	{
		//dd('01');
		$id = base64_decode($id);
		$all = ApiModel::where("kode_uji", "=", "18")->where("id_satker", "=", $id)
			->select('no_berita_acara AS no_order', 'nama_pelanggan AS nama_pelanggan', 'jenis_pelanggan AS jenis_pelanggan', 'id_satker AS id_satker', 'tanggal AS tanggal_order', 'tanggal_selesai AS tanggal_selesai', 'merek_sample AS keterangan_uji', 'ket_pengujian AS keterangan_lainnya', 'uraian_pengujian AS uraian_pengujian', 'total_bayar AS total_bayar', 'jml_sample AS jml_sample')
			->get();
		return response()->json($all, 200);
	}

	public function get_all_shijau2($id)
	{
		//dd('01');
		$id = base64_decode($id);
		$all = ApiModel::where("kode_uji", "=", "19")->where("id_satker", "=", $id)
			->select('no_berita_acara AS no_order', 'nama_pelanggan AS nama_pelanggan', 'jenis_pelanggan AS jenis_pelanggan', 'id_satker AS id_satker', 'tanggal AS tanggal_order', 'tanggal_selesai AS tanggal_selesai', 'merek_sample AS keterangan_uji', 'ket_pengujian AS keterangan_lainnya', 'uraian_pengujian AS uraian_pengujian', 'total_bayar AS total_bayar', 'jml_sample AS jml_sample')
			->get();
		return response()->json($all, 200);
	}

	public function get_all_sprofesi2($id)
	{
		//dd('01');
		$id = base64_decode($id);
		$all = ApiModel::where("kode_uji", "=", "20")->where("id_satker", "=", $id)
			->select('no_berita_acara AS no_order', 'nama_pelanggan AS nama_pelanggan', 'jenis_pelanggan AS jenis_pelanggan', 'id_satker AS id_satker', 'tanggal AS tanggal_order', 'tanggal_selesai AS tanggal_selesai', 'merek_sample AS keterangan_uji', 'ket_pengujian AS keterangan_lainnya', 'uraian_pengujian AS uraian_pengujian', 'total_bayar AS total_bayar', 'jml_sample AS jml_sample')
			->get();
		return response()->json($all, 200);
	}

	public function get_all_sekolabel2($id)
	{
		//dd('01');
		$id = base64_decode($id);
		$all = ApiModel::where("kode_uji", "=", "21")->where("id_satker", "=", $id)
			->select('no_berita_acara AS no_order', 'nama_pelanggan AS nama_pelanggan', 'jenis_pelanggan AS jenis_pelanggan', 'id_satker AS id_satker', 'tanggal AS tanggal_order', 'tanggal_selesai AS tanggal_selesai', 'merek_sample AS keterangan_uji', 'ket_pengujian AS keterangan_lainnya', 'uraian_pengujian AS uraian_pengujian', 'total_bayar AS total_bayar', 'jml_sample AS jml_sample')
			->get();
		return response()->json($all, 200);
	}

	public function get_all_skem2($id)
	{
		//dd('01');
		$id = base64_decode($id);
		$all = ApiModel::where("kode_uji", "=", "22")->where("id_satker", "=", $id)
			->select('no_berita_acara AS no_order', 'nama_pelanggan AS nama_pelanggan', 'jenis_pelanggan AS jenis_pelanggan', 'id_satker AS id_satker', 'tanggal AS tanggal_order', 'tanggal_selesai AS tanggal_selesai', 'merek_sample AS keterangan_uji', 'ket_pengujian AS keterangan_lainnya', 'uraian_pengujian AS uraian_pengujian', 'total_bayar AS total_bayar', 'jml_sample AS jml_sample')
			->get();
		return response()->json($all, 200);
	}

	public function get_all_shaccp2($id)
	{
		//dd('01');
		$id = base64_decode($id);
		$all = ApiModel::where("kode_uji", "=", "23")->where("id_satker", "=", $id)
			->select('no_berita_acara AS no_order', 'nama_pelanggan AS nama_pelanggan', 'jenis_pelanggan AS jenis_pelanggan', 'id_satker AS id_satker', 'tanggal AS tanggal_order', 'tanggal_selesai AS tanggal_selesai', 'merek_sample AS keterangan_uji', 'ket_pengujian AS keterangan_lainnya', 'uraian_pengujian AS uraian_pengujian', 'total_bayar AS total_bayar', 'jml_sample AS jml_sample')
			->get();
		return response()->json($all, 200);
	}

	public function get_all_sk32($id)
	{
		//dd('01');
		$id = base64_decode($id);
		$all = ApiModel::where("kode_uji", "=", "24")->where("id_satker", "=", $id)
			->select('no_berita_acara AS no_order', 'nama_pelanggan AS nama_pelanggan', 'jenis_pelanggan AS jenis_pelanggan', 'id_satker AS id_satker', 'tanggal AS tanggal_order', 'tanggal_selesai AS tanggal_selesai', 'merek_sample AS keterangan_uji', 'ket_pengujian AS keterangan_lainnya', 'uraian_pengujian AS uraian_pengujian', 'total_bayar AS total_bayar', 'jml_sample AS jml_sample')
			->get();
		return response()->json($all, 200);
	}

	public function get_all_slingkungan2($id)
	{
		//dd('01');
		$id = base64_decode($id);
		$all = ApiModel::where("kode_uji", "=", "25")->where("id_satker", "=", $id)
			->select('no_berita_acara AS no_order', 'nama_pelanggan AS nama_pelanggan', 'jenis_pelanggan AS jenis_pelanggan', 'id_satker AS id_satker', 'tanggal AS tanggal_order', 'tanggal_selesai AS tanggal_selesai', 'merek_sample AS keterangan_uji', 'ket_pengujian AS keterangan_lainnya', 'uraian_pengujian AS uraian_pengujian', 'total_bayar AS total_bayar', 'jml_sample AS jml_sample')
			->get();
		return response()->json($all, 200);
	}

	public function get_all_skp2($id)
	{
		//dd('01');
		$id = base64_decode($id);
		$all = ApiModel::where("kode_uji", "=", "26")->where("id_satker", "=", $id)
			->select('no_berita_acara AS no_order', 'nama_pelanggan AS nama_pelanggan', 'jenis_pelanggan AS jenis_pelanggan', 'id_satker AS id_satker', 'tanggal AS tanggal_order', 'tanggal_selesai AS tanggal_selesai', 'merek_sample AS keterangan_uji', 'ket_pengujian AS keterangan_lainnya', 'uraian_pengujian AS uraian_pengujian', 'total_bayar AS total_bayar', 'jml_sample AS jml_sample')
			->get();
		return response()->json($all, 200);
	}

	public function get_all_vtkdn2($id)
	{
		//dd('01');
		$id = base64_decode($id);
		$all = ApiModel::where("kode_uji", "=", "18")->where("id_satker", "=", $id)
			->select('no_berita_acara AS no_order', 'nama_pelanggan AS nama_pelanggan', 'jenis_pelanggan AS jenis_pelanggan', 'id_satker AS id_satker', 'tanggal AS tanggal_order', 'tanggal_selesai AS tanggal_selesai', 'merek_sample AS keterangan_uji', 'ket_pengujian AS keterangan_lainnya', 'uraian_pengujian AS uraian_pengujian', 'total_bayar AS total_bayar', 'jml_sample AS jml_sample')
			->get();
		return response()->json($all, 200);
	}

	public function get_all_vgrk2($id)
	{
		//dd('01');
		$id = base64_decode($id);
		$all = ApiModel::where("kode_uji", "=", "28")->where("id_satker", "=", $id)
			->select('no_berita_acara AS no_order', 'nama_pelanggan AS nama_pelanggan', 'jenis_pelanggan AS jenis_pelanggan', 'id_satker AS id_satker', 'tanggal AS tanggal_order', 'tanggal_selesai AS tanggal_selesai', 'merek_sample AS keterangan_uji', 'ket_pengujian AS keterangan_lainnya', 'uraian_pengujian AS uraian_pengujian', 'total_bayar AS total_bayar', 'jml_sample AS jml_sample')
			->get();
		return response()->json($all, 200);
	}

	public function get_all_vekolabel2($id)
	{
		//dd('01');
		$id = base64_decode($id);
		$all = ApiModel::where("kode_uji", "=", "29")->where("id_satker", "=", $id)
			->select('no_berita_acara AS no_order', 'nama_pelanggan AS nama_pelanggan', 'jenis_pelanggan AS jenis_pelanggan', 'id_satker AS id_satker', 'tanggal AS tanggal_order', 'tanggal_selesai AS tanggal_selesai', 'merek_sample AS keterangan_uji', 'ket_pengujian AS keterangan_lainnya', 'uraian_pengujian AS uraian_pengujian', 'total_bayar AS total_bayar', 'jml_sample AS jml_sample')
			->get();
		return response()->json($all, 200);
	}

	public function get_all_halal2($id)
	{
		//dd('01');
		$id = base64_decode($id);
		$all = ApiModel::where("kode_uji", "=", "19")->where("id_satker", "=", $id)
			->select('no_berita_acara AS no_order', 'nama_pelanggan AS nama_pelanggan', 'jenis_pelanggan AS jenis_pelanggan', 'id_satker AS id_satker', 'tanggal AS tanggal_order', 'tanggal_selesai AS tanggal_selesai', 'merek_sample AS keterangan_uji', 'ket_pengujian AS keterangan_lainnya', 'uraian_pengujian AS uraian_pengujian', 'total_bayar AS total_bayar', 'jml_sample AS jml_sample')
			->get();
		return response()->json($all, 200);
	}

	public function post_pengujian2($id = 0, Request $request)
	{
		$id = base64_decode($id);
		$tgl = date('Y-m-d H:i:s');
		$input = $request->all();
		$user_id = Auth::user()->id;

		$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', 4)->first();
		if ($cek_satker == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Satker Tidak Ditemukan',
					'note' => 'Satker Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'PENGUJIAN'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'Satker Tidak Ditemukan'
			], 404);
		}

		$user = DB::table('users')->where('id', $user_id)->first();
		if ($user == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'User Tidak Ditemukan',
					'note' => 'User Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'PENGUJIAN'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'User Tidak Ditemukan'
			], 404);
		}
		$token = Str::random(64);

		$rules = [
			'no_order' => 'required',
			'nama_pelanggan' => 'required',
			'keterangan_uji' => 'required',
			'jml_sample' => 'integer|min:1',
			'total_bayar' => 'integer|min:0',
			'tanggal_order' => 'required|date_format:d-m-Y',
			'tanggal_selesai' => 'nullable|date_format:d-m-Y',
			'tanggal_bayar' => 'required|date_format:d-m-Y',
			'tanggal_pengesahan' => 'nullable|date_format:d-m-Y',
			'kode_negara' => 'required|integer|exists:tbl_negara,ID',
			'kode_provinsi' => 'required|integer|exists:tbl_provinsi,kode_provinsi',
			'kode_kabupaten' => 'required|integer|exists:tbl_kabupaten,kode_kabupaten',
			'jenis_pelanggan' => 'required|in:INDUSTRI,NON-INDUSTRI'
		];

		$tanggal_pengesahan = $request->tanggal_pengesahan;
		if ($tanggal_pengesahan == '' || $tanggal_pengesahan == null) {
			$tanggal_pengesahan = $request->tanggal_bayar;
		}else{
			$tanggal_pengesahan = $request->tanggal_pengesahan;
		}
		$validator = Validator::make($request->all(), $rules);
		if ($validator->fails()) {

			// Mail::send('mail.validator_api', ['salah' => $validator->errors()->first()] , function($pesan) use($user){
			// 		$pesan->to($user->email,$user->email)->subject('VALIDATOR API');
			// 		$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
			// });

			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
					'note' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'PENGUJIAN'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Error No Order: ' . $request->no_order . ' '. $validator->errors()->first());

			return response()->json([
				'status' => 400,
				'message' => $validator->errors()->first()
			], 422);
		}

		$jenis_klasifikasi = $request->jenis_klasifikasi;
		if (strtoupper($jenis_klasifikasi) == 'FISIKA') {
			$jenis_klasifikasi = 'FISIKA';
		} elseif (strtoupper($jenis_klasifikasi) == 'KIMIA') {
			$jenis_klasifikasi = 'KIMIA';
		} elseif (strtoupper($jenis_klasifikasi) == 'MEKANIK') {
			$jenis_klasifikasi = 'MEKANIK';
		} elseif (strtoupper($jenis_klasifikasi) == 'MIKROBIOLOGI') {
			$jenis_klasifikasi = 'MIKROBIOLOGI';
		} elseif (strtoupper($jenis_klasifikasi) == 'LINGKUNGAN') {
			$jenis_klasifikasi = 'LINGKUNGAN';
		} elseif (strtoupper($jenis_klasifikasi) == 'ELEKTRONIKA') {
			$jenis_klasifikasi = 'ELEKTRONIKA';
		} elseif (strtoupper($jenis_klasifikasi) == 'TELEMATIKA') {
			$jenis_klasifikasi = 'TELEMATIKA';
		} elseif (strtoupper($jenis_klasifikasi) == 'KELISTRIKAN') {
			$jenis_klasifikasi = 'KELISTRIKAN';
		} else {
			return response()->json([
				'status' => 400,
				'message' => 'Jenis Klasifikasi Tidak Valid'
			], 404);
		}

		$cek = DB::table('rpt_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as jml'))->where('no_berita_acara', $request->no_order)->where('id_satker', $id)->where('kode_uji', '01')->first();
		if ($cek->jml == 0) {
			$insert = new ApiModel;
			$insert->no_berita_acara = $request->no_order;
			$insert->nama_pelanggan = $request->nama_pelanggan;
			$insert->jenis_pelanggan = $request->jenis_pelanggan;
			$insert->jenis_sertifikasi = $jenis_klasifikasi;
			$insert->id_satker = $id;
			$insert->tanggal = date('Y-m-d', strtotime($request->tanggal_order));
			$insert->tanggal_selesai = date('Y-m-d', strtotime($request->tanggal_selesai));
			$insert->merek_sample = $request->keterangan_uji;
			$insert->ket_pengujian = $request->keterangan_lainnya;
			$insert->uraian_pengujian = $request->uraian_pengujian;
			$insert->total_bayar = $request->total_bayar;
			$insert->jml_sample = $request->jml_sample ?? 0;
			$insert->kode_uji = "01";
			$insert->st = "1";
			$insert->created_by = $user_id;
			$insert->tanggal_bayar = date('Y-m-d', strtotime($request->tanggal_bayar));
			$insert->tanggal_pengesahan = date('Y-m-d', strtotime($tanggal_pengesahan));
			$insert->kode_negara = $request->kode_negara;
			$insert->kode_provinsi = $request->kode_provinsi;
			$insert->kode_kabupaten = $request->kode_kabupaten;
			$insert->save();

			if ($insert->exists) {
				$message = 'PENGUJIAN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Tambahkan';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'PENGUJIAN'
				]);
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di tambah',
				], 200);
			} else {
				$message = 'PENGUJIAN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Tambahkan';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'PENGUJIAN'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di tambah',
				], 400);
			}

		} else {
			$tes = DB::table('rpt_uji_kalibrasi')
				->where('no_berita_acara', $request->no_order)
				->where('id_satker', $id)
				->where('kode_uji', '01')
				->update(
					array(
						'updated_by' => $user_id, 
						'nama_pelanggan' => $request->nama_pelanggan,
						'tanggal_pengesahan' => date('Y-m-d', strtotime($tanggal_pengesahan)),
						'tanggal_bayar' => date('Y-m-d', strtotime($request->tanggal_bayar)), 
						'jenis_pelanggan' => $request->jenis_pelanggan, 
						'tanggal' => date('Y-m-d', strtotime($request->tanggal_order)), 
						'tanggal_selesai' => date('Y-m-d', strtotime($request->tanggal_selesai)), 
						'merek_sample' => $request->keterangan_uji, 
						'ket_pengujian' => $request->keterangan_lainnya, 
						'uraian_pengujian' => $request->uraian_pengujian, 
						'jenis_sertifikasi' => $jenis_klasifikasi, 
						'total_bayar' => $request->total_bayar, 
						'jml_sample' => $request->jml_sample ?? 0, 
						'kode_negara' => $request->kode_negara,
						'kode_provinsi' => $request->kode_provinsi,
						'kode_kabupaten' => $request->kode_kabupaten,
						'status_dashboard' => 0,
						'updated_at2' => $tgl
					)
				);

			if ($tes >= 1) {
				$message = 'PENGUJIAN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'PENGUJIAN'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di ubah',
				], 200);

			} else {
				$message = 'PENGUJIAN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'PENGUJIAN'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di ubah',
				], 400);
			}

		}

	}

	public function post_nonaktif_pengujian2($id = 0, Request $request)
	{
		$id = base64_decode($id);
		$tgl = date('Y-m-d H:i:s');
		$input = $request->all();
		$user_id = Auth::user()->id;

		$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
		if ($cek_satker == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Satker Tidak Ditemukan',
					'note' => 'Satker Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'PENGUJIAN'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'Satker Tidak Ditemukan'
			], 404);
		}

		$user = DB::table('users')->where('id', $user_id)->first();
		if ($user == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'User Tidak Ditemukan',
					'note' => 'User Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'PENGUJIAN'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'User Tidak Ditemukan'
			], 404);
		}
		$token = Str::random(64);

		$cek = DB::table('rpt_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as jml'))->where('no_berita_acara', $request->no_order)->where('id_satker', $id)->where('kode_uji', '01')->first();

		if ($cek->jml == 0) {

		} else {
			$tes = DB::table('rpt_uji_kalibrasi')
				->where('no_berita_acara', $request->no_order)
				->where('id_satker', $id)
				->where('kode_uji', '01')
				->update(array('updated_by' => $user_id, 'status' => 1, 'status_dashboard' => 0, 'updated_at2' => $tgl));

			if ($tes >= 1) {
				$message = 'Non Aktif PENGUJIAN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'PENGUJIAN'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di ubah',
				], 200);

			} else {
				$message = 'Non Aktif PENGUJIAN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'PENGUJIAN'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di ubah',
				], 400);
			}

		}
	}

	public function post_kalibrasi2($id = 0, Request $request)
	{
		$id = base64_decode($id);
		$tgl = date('Y-m-d H:i:s');
		$input = $request->all();
		$user_id = Auth::user()->id;

		$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
		if ($cek_satker == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Satker Tidak Ditemukan',
					'note' => 'Satker Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'KALIBRASI'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'Satker Tidak Ditemukan'
			], 404);
		}

		$user = DB::table('users')->where('id', $user_id)->first();
		if ($user == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'User Tidak Ditemukan',
					'note' => 'User Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'KALIBRASI'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'User Tidak Ditemukan'
			], 404);
		}
		$token = Str::random(64);

		$rules = [
			'no_order' => 'required',
			'nama_pelanggan' => 'required',
			'keterangan_kalibrasi' => 'required',
			'jml_alat' => 'integer|min:1',
			'total_bayar' => 'integer|min:0',
			'tanggal_order' => 'required|date_format:d-m-Y',
			'tanggal_selesai' => 'nullable|date_format:d-m-Y',
			'tanggal_bayar' => 'required|date_format:d-m-Y',
			'tanggal_pengesahan' => 'nullable|date_format:d-m-Y',
			'kode_negara' => 'required|integer|exists:tbl_negara,ID',
			'kode_provinsi' => 'required|integer|exists:tbl_provinsi,kode_provinsi',
			'kode_kabupaten' => 'required|integer|exists:tbl_kabupaten,kode_kabupaten',
			'jenis_pelanggan' => 'required|in:INDUSTRI,NON-INDUSTRI'
		];

		$tanggal_pengesahan = $request->tanggal_pengesahan;
		if ($tanggal_pengesahan == '' || $tanggal_pengesahan == null) {
			$tanggal_pengesahan = $request->tanggal_bayar;
		}else{
			$tanggal_pengesahan = $request->tanggal_pengesahan;
		}
		$validator = Validator::make($request->all(), $rules);
		if ($validator->fails()) {


			// Mail::send('mail.validator_api', ['salah' => $validator->errors()->first()] , function($pesan) use($user){
			// 		$pesan->to($user->email,$user->email)->subject('VALIDATOR API');
			// 		$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
			// });
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
					'note' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'KALIBRASI'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Error No Order: ' . $request->no_order . ' '. $validator->errors()->first());

			return response()->json([
				'status' => 400,
				'message' => $validator->errors()->first()
			], 422);
		}

		$jenis_klasifikasi = $request->jenis_klasifikasi;
		if (strtoupper($jenis_klasifikasi) == 'SUHU DAN KELEMBABAN') {
			$jenis_klasifikasi = 'SUHU DAN KELEMBABAN';
		} elseif (strtoupper($jenis_klasifikasi) == 'MASSA DAN BESARAN TERKAIT') {
			$jenis_klasifikasi = 'MASSA DAN BESARAN TERKAIT';
		} elseif (strtoupper($jenis_klasifikasi) == 'PANJANG DAN BESARAN TERKAIT') {
			$jenis_klasifikasi = 'PANJANG DAN BESARAN TERKAIT';
		} elseif (strtoupper($jenis_klasifikasi) == 'KELISTRIKAN DAN KEMAGNETAN') {
			$jenis_klasifikasi = 'KELISTRIKAN DAN KEMAGNETAN';
		} elseif (strtoupper($jenis_klasifikasi) == 'WAKTU DAN FREKUENSI') {
			$jenis_klasifikasi = 'WAKTU DAN FREKUENSI';
		} elseif (strtoupper($jenis_klasifikasi) == 'AKUSTIK DAN GETARAN') {
			$jenis_klasifikasi = 'AKUSTIK DAN GETARAN';
		} elseif (strtoupper($jenis_klasifikasi) == 'FOTOMETRI DAN RADIOMETRI') {
			$jenis_klasifikasi = 'FOTOMETRI DAN RADIOMETRI';
		} elseif (strtoupper($jenis_klasifikasi) == 'INSTRUMEN PENGUJIAN') {
			$jenis_klasifikasi = 'INSTRUMEN PENGUJIAN';
		} elseif (strtoupper($jenis_klasifikasi) == 'RADIASI PENGIONAN') {
			$jenis_klasifikasi = 'RADIASI PENGIONAN';
		} elseif (strtoupper($jenis_klasifikasi) == 'PERALATAN KESEHATAN') {
			$jenis_klasifikasi = 'PERALATAN KESEHATAN';
		} else {
			return response()->json([
				'status' => 400,
				'message' => 'Jenis Klasifikasi Tidak Valid'
			], 404);
		}

		$cek = DB::table('rpt_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as jml'))->where('no_berita_acara', $request->no_order)->where('id_satker', $id)->where('kode_uji', '03')->first();
		if ($cek->jml == 0) {
			$insert = new ApiModel;
			$insert->no_berita_acara = $request->no_order;
			$insert->nama_pelanggan = $request->nama_pelanggan;
			$insert->jenis_pelanggan = $request->jenis_pelanggan;
			$insert->jenis_sertifikasi = $jenis_klasifikasi;
			$insert->id_satker = $id;
			$insert->tanggal = date('Y-m-d', strtotime($request->tanggal_order));
			$insert->tanggal_selesai = date('Y-m-d', strtotime($request->tanggal_selesai));
			$insert->merek_sample = $request->keterangan_kalibrasi;
			$insert->ket_pengujian = $request->keterangan_lainnya;
			$insert->uraian_pengujian = $request->uraian_kalibrasi;
			$insert->total_bayar = $request->total_bayar;
			$insert->jml_sample = $request->jml_alat;
			$insert->kode_uji = "03";
			$insert->st = "1";
			$insert->created_by = $user_id;
			$insert->tanggal_bayar = date('Y-m-d', strtotime($request->tanggal_bayar));
			$insert->tanggal_pengesahan = date('Y-m-d', strtotime($tanggal_pengesahan));
			$insert->kode_negara = $request->kode_negara;
			$insert->kode_provinsi = $request->kode_provinsi;
			$insert->kode_kabupaten = $request->kode_kabupaten;
			$insert->save();

			if ($insert->exists) {
				$message = 'KALIBRASI dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Tambahkan';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'KALIBRASI'
				]);
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di tambah',
				], 200);
			} else {
				$message = 'KALIBRASI dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Tambahkan';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'KALIBRASI'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di tambah',
				], 400);
			}
		} else {
			$tes = DB::table('rpt_uji_kalibrasi')
				->where('no_berita_acara', $request->no_order)
				->where('id_satker', $id)
				->where('kode_uji', '03')
				->update(
					array(
						'updated_by' => $user_id, 
						'nama_pelanggan' => $request->nama_pelanggan,
						'tanggal_pengesahan' => date('Y-m-d', strtotime($tanggal_pengesahan)),
						'tanggal_bayar' => date('Y-m-d', strtotime($request->tanggal_bayar)), 
						'jenis_pelanggan' => $request->jenis_pelanggan, 
						'tanggal' => date('Y-m-d', strtotime($request->tanggal_order)), 
						'tanggal_selesai' => date('Y-m-d', strtotime($request->tanggal_selesai)), 
						'merek_sample' => $request->keterangan_kalibrasi, 
						'ket_pengujian' => $request->keterangan_lainnya, 
						'uraian_pengujian' => $request->uraian_kalibrasi, 
						'jenis_sertifikasi' => $jenis_klasifikasi, 
						'total_bayar' => $request->total_bayar, 
						'jml_sample' => $request->jml_alat, 
						'kode_negara' => $request->kode_negara,
						'kode_provinsi' => $request->kode_provinsi,
						'kode_kabupaten' => $request->kode_kabupaten,
						'status_dashboard' => 0,
						'updated_at2' => $tgl
					)
				);

			if ($tes >= 1) {
				$message = 'KALIBRASI dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'KALIBRASI'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di ubah',
				], 200);

			} else {
				$message = 'KALIBRASI dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'KALIBRASI'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di ubah',
				], 400);
			}

		}
	}

	public function post_nonaktif_kalibrasi2($id = 0, Request $request)
	{
		$id = base64_decode($id);
		$tgl = date('Y-m-d H:i:s');
		$input = $request->all();
		$user_id = Auth::user()->id;

		$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
		if ($cek_satker == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Satker Tidak Ditemukan',
					'note' => 'Satker Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'KALIBRASI'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'Satker Tidak Ditemukan'
			], 404);
		}

		$user = DB::table('users')->where('id', $user_id)->first();
		if ($user == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'User Tidak Ditemukan',
					'note' => 'User Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'KALIBRASI'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'User Tidak Ditemukan'
			], 404);
		}
		$token = Str::random(64);

		$cek = DB::table('rpt_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as jml'))->where('no_berita_acara', $request->no_order)->where('id_satker', $id)->where('kode_uji', '03')->first();
		if ($cek->jml == 0) {

		} else {
			$tes = DB::table('rpt_uji_kalibrasi')
				->where('no_berita_acara', $request->no_order)
				->where('id_satker', $id)
				->where('kode_uji', '03')
				->update(array('updated_by' => $user_id, 'status' => 1, 'status_dashboard' => 0, 'updated_at2' => $tgl));

			if ($tes >= 1) {
				$message = 'Non Aktif KALIBRASI dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'KALIBRASI'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di ubah',
				], 200);

			} else {
				$message = 'Non Aktif KALIBRASI dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'KALIBRASI'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di ubah',
				], 400);
			}

		}
	}

	public function post_sertifikasi2($id = 0, Request $request)
	{
		$id = base64_decode($id);
		$tgl = date('Y-m-d H:i:s');
		$input = $request->all();
		$user_id = Auth::user()->id;

		$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
		if ($cek_satker == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Satker Tidak Ditemukan',
					'note' => 'Satker Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'SERTIFIKASI'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'Satker Tidak Ditemukan'
			], 404);
		}

		$user = DB::table('users')->where('id', $user_id)->first();
		if ($user == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'User Tidak Ditemukan',
					'note' => 'User Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'SERTIFIKASI'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'User Tidak Ditemukan'
			], 404);
		}
		$token = Str::random(64);

		$rules = [
			'no_order' => 'required',
			'nama_pelanggan' => 'required',
			'keterangan_sertifikasi' => 'required',
			'jml_sertifikat' => 'integer|min:1',
			'total_bayar' => 'integer|min:0',
			'tanggal_order' => 'required|date_format:d-m-Y',
			'tanggal_selesai' => 'nullable|date_format:d-m-Y',
			'tanggal_bayar' => 'required|date_format:d-m-Y',
			'tanggal_pengesahan' => 'nullable|date_format:d-m-Y',
			'kode_negara' => 'required|integer|exists:tbl_negara,ID',
			'kode_provinsi' => 'required|integer|exists:tbl_provinsi,kode_provinsi',
			'kode_kabupaten' => 'required|integer|exists:tbl_kabupaten,kode_kabupaten',
			'jenis_pelanggan' => 'required|in:INDUSTRI,NON-INDUSTRI'
		];

		$tanggal_pengesahan = $request->tanggal_pengesahan;
		if ($tanggal_pengesahan == '' || $tanggal_pengesahan == null) {
			$tanggal_pengesahan = $request->tanggal_bayar;
		}else{
			$tanggal_pengesahan = $request->tanggal_pengesahan;
		}
		$validator = Validator::make($request->all(), $rules);
		if ($validator->fails()) {


			// Mail::send('mail.validator_api', ['salah' => $validator->errors()->first()] , function($pesan) use($user){
			// 		$pesan->to($user->email,$user->email)->subject('VALIDATOR API');
			// 		$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
			// });

			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
					'note' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'SERTIFIKASI'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Error No Order: ' . $request->no_order . ' '. $validator->errors()->first());
			return response()->json([
				'status' => 400,
				'message' => $validator->errors()->first()
			], 422);
		}

		$jenis_sertifikasi = $request->jenis_sertifikasi;
		if (strtoupper($jenis_sertifikasi) == 'PRODUK') {
			$jenis_sertifikasi = 'PRODUK';
		} elseif (strtoupper($jenis_sertifikasi) == 'SISTEM MANAJEMEN MUTU') {
			$jenis_sertifikasi = 'SISTEM MANAJEMEN MUTU';
		} elseif (strtoupper($jenis_sertifikasi) == 'INDUSTRI HIJAU') {
			$jenis_sertifikasi = 'INDUSTRI HIJAU';
		} elseif (strtoupper($jenis_sertifikasi) == 'PROFESI') {
			$jenis_sertifikasi = 'PROFESI';
		} elseif (strtoupper($jenis_sertifikasi) == 'EKOLABEL') {
			$jenis_sertifikasi = 'EKOLABEL';
		} elseif (strtoupper($jenis_sertifikasi) == 'SKEM') {
			$jenis_sertifikasi = 'SKEM';
		} elseif (strtoupper($jenis_sertifikasi) == 'SISTEM HACCP') {
			$jenis_sertifikasi = 'SISTEM HACCP';
		} elseif (strtoupper($jenis_sertifikasi) == 'SISTEM K3') {
			$jenis_sertifikasi = 'SISTEM K3';
		} elseif (strtoupper($jenis_sertifikasi) == 'SISTEM MANAJEMEN LINGKUNGAN') {
			$jenis_sertifikasi = 'SISTEM MANAJEMEN LINGKUNGAN';
		} elseif (strtoupper($jenis_sertifikasi) == 'SISTEM MANAJEMEN KEAMANAN PANGAN') {
			$jenis_sertifikasi = 'SISTEM MANAJEMEN KEAMANAN PANGAN';
		} elseif (strtoupper($jenis_sertifikasi) == 'LAINNYA') {
			$jenis_sertifikasi = 'LAINNYA';
		} else {
			return response()->json([
				'status' => 400,
				'message' => 'Jenis Sertifikasi Tidak Valid'
			], 404);
		}


		$cek = DB::table('rpt_uji_kalibrasi')
			->select(DB::raw('count(id_pengajuan) as jml'))
			->where('no_berita_acara', $request->no_order)
			->where('id_satker', $id)
			->where('jenis_sertifikasi', $jenis_sertifikasi)
			->where('kode_uji', '05')->first();
		if ($cek->jml == 0) {
			$insert = new ApiModel;
			$insert->no_berita_acara = $request->no_order;
			$insert->nama_pelanggan = $request->nama_pelanggan;
			$insert->jenis_pelanggan = $request->jenis_pelanggan;
			$insert->jenis_sertifikasi = $jenis_sertifikasi;
			$insert->id_satker = $id;
			$insert->tanggal = date('Y-m-d', strtotime($request->tanggal_order));
			$insert->tanggal_selesai = date('Y-m-d', strtotime($request->tanggal_selesai));
			$insert->merek_sample = $request->keterangan_sertifikasi;
			$insert->ket_pengujian = $request->uraian_sertifikasi;
			$insert->uraian_pengujian = $request->keterangan_lainnya;
			$insert->total_bayar = $request->total_bayar;
			$insert->jml_sample = $request->jml_sertifikat;
			$insert->kode_uji = "05";
			$insert->st = "1";
			$insert->created_by = $user_id;
			$insert->tanggal_bayar = date('Y-m-d', strtotime($request->tanggal_bayar));
			$insert->tanggal_pengesahan = date('Y-m-d', strtotime($tanggal_pengesahan));
			$insert->kode_negara = $request->kode_negara;
			$insert->kode_provinsi = $request->kode_provinsi;
			$insert->kode_kabupaten = $request->kode_kabupaten;
			$insert->save();

			if ($insert->exists) {
				$message = 'SERTIFIKASI dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Tambahkan';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'SERTIFIKASI'
				]);
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di tambah',
				], 200);
			} else {
				$message = 'SERTIFIKASI dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Tambahkan';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'SERTIFIKASI'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di tambah',
				], 400);
			}
		} else {
			$tes = DB::table('rpt_uji_kalibrasi')
				->where('no_berita_acara', $request->no_order)
				->where('id_satker', $id)
				->where('kode_uji', '05')
				->update(
					array(
						'updated_by' => $user_id, 
						'nama_pelanggan' => $request->nama_pelanggan,
						'tanggal_pengesahan' => date('Y-m-d', strtotime($tanggal_pengesahan)),
						'tanggal_bayar' => date('Y-m-d', strtotime($request->tanggal_bayar)), 
						'jenis_pelanggan' => $request->jenis_pelanggan, 
						'tanggal' => date('Y-m-d', strtotime($request->tanggal_order)), 
						'tanggal_selesai' => date('Y-m-d', strtotime($request->tanggal_selesai)), 
						'merek_sample' => $request->keterangan_sertifikasi, 
						'ket_pengujian' => $request->uraian_sertifikasi, 
						'uraian_pengujian' => $request->keterangan_lainnya, 
						'jenis_sertifikasi' => $jenis_sertifikasi, 
						'total_bayar' => $request->total_bayar, 
						'jml_sample' => $request->jml_sertifikat, 
						'kode_negara' => $request->kode_negara,
						'kode_provinsi' => $request->kode_provinsi,
						'kode_kabupaten' => $request->kode_kabupaten,
						'status_dashboard' => 0,
						'updated_at2' => $tgl
					)
				);
			if ($tes >= 1) {
				$message = 'SERTIFIKASI dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'SERTIFIKASI'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di ubah',
				], 200);

			} else {
				$message = 'SERTIFIKASI dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'SERTIFIKASI'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di ubah',
				], 400);
			}

		}
	}

	public function post_nonaktif_sertifikasi2($id = 0, Request $request)
	{
		$id = base64_decode($id);
		$tgl = date('Y-m-d H:i:s');
		$input = $request->all();
		$user_id = Auth::user()->id;

		$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
		if ($cek_satker == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Satker Tidak Ditemukan',
					'note' => 'Satker Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'SERTIFIKASI'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'Satker Tidak Ditemukan'
			], 404);
		}

		$user = DB::table('users')->where('id', $user_id)->first();
		if ($user == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'User Tidak Ditemukan',
					'note' => 'User Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'SERTIFIKASI'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'User Tidak Ditemukan'
			], 404);
		}
		$token = Str::random(64);

		$cek = DB::table('rpt_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as jml'))->where('no_berita_acara', $request->no_order)->where('id_satker', $id)->where('kode_uji', '05')->first();
		if ($cek->jml == 0) {

		} else {
			$tes = DB::table('rpt_uji_kalibrasi')
				->where('no_berita_acara', $request->no_order)
				->where('id_satker', $id)
				->where('kode_uji', '05')
				->update(array('updated_by' => $user_id, 'status' => 1, 'status_dashboard' => 0, 'updated_at2' => $tgl));
			if ($tes >= 1) {
				$message = 'Non Aktif SERTIFIKASI dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'SERTIFIKASI'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di ubah',
				], 200);

			} else {
				$message = 'Non Aktif SERTIFIKASI dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'SERTIFIKASI'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di ubah',
				], 400);
			}

		}
	}

	public function post_pelatihan2($id = 0, Request $request)
	{
		$id = base64_decode($id);
		$tgl = date('Y-m-d H:i:s');
		$input = $request->all();
		$user_id = Auth::user()->id;

		$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
		if ($cek_satker == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Satker Tidak Ditemukan',
					'note' => 'Satker Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'PELATIHAN'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'Satker Tidak Ditemukan'
			], 404);
		}

		$user = DB::table('users')->where('id', $user_id)->first();
		if ($user == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'User Tidak Ditemukan',
					'note' => 'User Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'PELATIHAN'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'User Tidak Ditemukan'
			], 404);
		}
		$token = Str::random(64);

		$rules = [
			'no_order' => 'required',
			'nama_pelanggan' => 'required',
			'keterangan_pelatihan' => 'required',
			'jml_peserta' => 'integer|min:1',
			'total_bayar' => 'integer|min:0',
			'tanggal_order' => 'required|date_format:d-m-Y',
			'tanggal_selesai' => 'nullable|date_format:d-m-Y',
			'tanggal_bayar' => 'required|date_format:d-m-Y',
			'tanggal_pengesahan' => 'nullable|date_format:d-m-Y',
			'kode_negara' => 'required|integer|exists:tbl_negara,ID',
			'kode_provinsi' => 'required|integer|exists:tbl_provinsi,kode_provinsi',
			'kode_kabupaten' => 'required|integer|exists:tbl_kabupaten,kode_kabupaten',
			'jenis_pelanggan' => 'required|in:INDUSTRI,NON-INDUSTRI'
		];

		$tanggal_pengesahan = $request->tanggal_pengesahan;
		if ($tanggal_pengesahan == '' || $tanggal_pengesahan == null) {
			$tanggal_pengesahan = $request->tanggal_bayar;
		}else{
			$tanggal_pengesahan = $request->tanggal_pengesahan;
		}
		$validator = Validator::make($request->all(), $rules);
		if ($validator->fails()) {


			// Mail::send('mail.validator_api', ['salah' => $validator->errors()->first()] , function($pesan) use($user){
			// 		$pesan->to($user->email,$user->email)->subject('VALIDATOR API');
			// 		$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
			// });
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
					'note' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'PELATIHAN'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Error No Order: ' . $request->no_order . ' '. $validator->errors()->first());
			return response()->json([
				'status' => 400,
				'message' => $validator->errors()->first()
			], 422);
		}

		$cek = DB::table('rpt_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as jml'))->where('no_berita_acara', $request->no_order)->where('id_satker', $id)->where('kode_uji', '06')->first();
		if ($cek->jml == 0) {
			$insert = new ApiModel;
			$insert->no_berita_acara = $request->no_order;
			$insert->nama_pelanggan = $request->nama_pelanggan;
			$insert->jenis_pelanggan = $request->jenis_pelanggan;
			$insert->id_satker = $id;
			$insert->tanggal = date('Y-m-d', strtotime($request->tanggal_order));
			$insert->tanggal_selesai = date('Y-m-d', strtotime($request->tanggal_selesai));
			$insert->merek_sample = $request->keterangan_pelatihan;
			$insert->ket_pengujian = $request->keterangan_lainnya;
			$insert->uraian_pengujian = $request->uraian_pelatihan;
			$insert->total_bayar = $request->total_bayar;
			$insert->jml_sample = $request->jml_peserta;
			$insert->kode_uji = "06";
			$insert->st = "1";
			$insert->created_by = $user_id;
			$insert->tanggal_bayar = date('Y-m-d', strtotime($request->tanggal_bayar));
			$insert->tanggal_pengesahan = date('Y-m-d', strtotime($tanggal_pengesahan));
			$insert->kode_negara = $request->kode_negara;
			$insert->kode_provinsi = $request->kode_provinsi;
			$insert->kode_kabupaten = $request->kode_kabupaten;
			$insert->save();
			if ($insert->exists) {
				$message = 'PELATIHAN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Tambahkan';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'PELATIHAN'
				]);
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di tambah',
				], 200);
			} else {
				$message = 'PELATIHAN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Tambahkan';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'PELATIHAN'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di tambah',
				], 400);
			}
		} else {
			$tes = DB::table('rpt_uji_kalibrasi')
				->where('no_berita_acara', $request->no_order)
				->where('id_satker', $id)
				->where('kode_uji', '06')
				->update(
					array(
						'updated_by' => $user_id, 
						'nama_pelanggan' => $request->nama_pelanggan,
						'tanggal_pengesahan' => date('Y-m-d', strtotime($tanggal_pengesahan)),
						'tanggal_bayar' => date('Y-m-d', strtotime($request->tanggal_bayar)), 
						'jenis_pelanggan' => $request->jenis_pelanggan, 
						'tanggal' => date('Y-m-d', strtotime($request->tanggal_order)), 
						'tanggal_selesai' => date('Y-m-d', strtotime($request->tanggal_selesai)), 
						'merek_sample' => $request->keterangan_pelatihan, 
						'ket_pengujian' => $request->keterangan_lainnya, 
						'uraian_pengujian' => $request->uraian_pelatihan, 
						'total_bayar' => $request->total_bayar, 
						'jml_sample' => $request->jml_peserta, 
						'kode_negara' => $request->kode_negara,
						'kode_provinsi' => $request->kode_provinsi,
						'kode_kabupaten' => $request->kode_kabupaten,
						'status_dashboard' => 0,
						'updated_at2' => $tgl
					)
				);
			if ($tes >= 1) {
				$message = 'PELATIHAN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'PELATIHAN'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di ubah',
				], 200);

			} else {
				$message = 'PELATIHAN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'PELATIHAN'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di ubah',
				], 400);
			}
		}
	}

	public function post_nonaktif_pelatihan2($id = 0, Request $request)
	{
		$id = base64_decode($id);
		$tgl = date('Y-m-d H:i:s');
		$input = $request->all();
		$user_id = Auth::user()->id;

		$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
		if ($cek_satker == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Satker Tidak Ditemukan',
					'note' => 'Satker Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'PELATIHAN'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'Satker Tidak Ditemukan'
			], 404);
		}

		$user = DB::table('users')->where('id', $user_id)->first();
		if ($user == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'User Tidak Ditemukan',
					'note' => 'User Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'PELATIHAN'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'User Tidak Ditemukan'
			], 404);
		}
		$token = Str::random(64);

		$cek = DB::table('rpt_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as jml'))->where('no_berita_acara', $request->no_order)->where('id_satker', $id)->where('kode_uji', '06')->first();
		if ($cek->jml == 0) {

		} else {
			$tes = DB::table('rpt_uji_kalibrasi')
				->where('no_berita_acara', $request->no_order)
				->where('id_satker', $id)
				->where('kode_uji', '06')
				->update(array('updated_by' => $user_id, 'status' => 1, 'status_dashboard' => 0, 'updated_at2' => $tgl));
			if ($tes >= 1) {
				$message = 'Non Aktif PELATIHAN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'PELATIHAN'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di ubah',
				], 200);

			} else {
				$message = 'Non Aktif PELATIHAN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'PELATIHAN'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di ubah',
				], 400);
			}
		}
	}

	public function post_inspeksiteknis2($id = 0, Request $request)
	{
		$id = base64_decode($id);
		$tgl = date('Y-m-d H:i:s');
		$input = $request->all();
		$user_id = Auth::user()->id;

		$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
		if ($cek_satker == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Satker Tidak Ditemukan',
					'note' => 'Satker Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'INSPEKSI TEKNIS'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'Satker Tidak Ditemukan'
			], 404);
		}

		$user = DB::table('users')->where('id', $user_id)->first();
		if ($user == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'User Tidak Ditemukan',
					'note' => 'User Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'INSPEKSI TEKNIS'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'User Tidak Ditemukan'
			], 404);
		}
		$token = Str::random(64);

		$rules = [
			'no_order' => 'required',
			'nama_pelanggan' => 'required',
			'keterangan_inspeksi' => 'required',
			'jml_sample' => 'integer|min:1',
			'total_bayar' => 'integer|min:0',
			'tanggal_order' => 'required|date_format:d-m-Y',
			'tanggal_selesai' => 'nullable|date_format:d-m-Y',
			'tanggal_bayar' => 'required|date_format:d-m-Y',
			'tanggal_pengesahan' => 'nullable|date_format:d-m-Y',
			'kode_negara' => 'required|integer|exists:tbl_negara,ID',
			'kode_provinsi' => 'required|integer|exists:tbl_provinsi,kode_provinsi',
			'kode_kabupaten' => 'required|integer|exists:tbl_kabupaten,kode_kabupaten',
			'jenis_pelanggan' => 'required|in:INDUSTRI,NON-INDUSTRI'
		];

		$tanggal_pengesahan = $request->tanggal_pengesahan;
		if ($tanggal_pengesahan == '' || $tanggal_pengesahan == null) {
			$tanggal_pengesahan = $request->tanggal_bayar;
		}else{
			$tanggal_pengesahan = $request->tanggal_pengesahan;
		}
		$validator = Validator::make($request->all(), $rules);
		if ($validator->fails()) {


			// Mail::send('mail.validator_api', ['salah' => $validator->errors()->first()] , function($pesan) use($user){
			// 		$pesan->to($user->email,$user->email)->subject('VALIDATOR API');
			// 		$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
			// });
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
					'note' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'INSPEKSI TEKNIS'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Error No Order: ' . $request->no_order . ' '. $validator->errors()->first());
			return response()->json([
				'status' => 400,
				'message' => $validator->errors()->first()
			], 422);
		}

		$cek = DB::table('rpt_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as jml'))->where('no_berita_acara', $request->no_order)->where('id_satker', $id)->where('kode_uji', '07')->first();
		if ($cek->jml == 0) {
			$insert = new ApiModel;
			$insert->no_berita_acara = $request->no_order;
			$insert->nama_pelanggan = $request->nama_pelanggan;
			$insert->jenis_pelanggan = $request->jenis_pelanggan;
			$insert->id_satker = $id;
			$insert->tanggal = date('Y-m-d', strtotime($request->tanggal_order));
			$insert->tanggal_selesai = date('Y-m-d', strtotime($request->tanggal_selesai));
			$insert->merek_sample = $request->keterangan_inspeksi;
			$insert->ket_pengujian = $request->keterangan_lainnya;
			$insert->uraian_pengujian = $request->uraian_inspeksi;
			$insert->total_bayar = $request->total_bayar;
			$insert->jml_sample = $request->jml_sample ?? 0;
			$insert->kode_uji = "07";
			$insert->st = "1";
			$insert->created_by = $user_id;
			$insert->tanggal_bayar = date('Y-m-d', strtotime($request->tanggal_bayar));
			$insert->tanggal_pengesahan = date('Y-m-d', strtotime($tanggal_pengesahan));
			$insert->kode_negara = $request->kode_negara;
			$insert->kode_provinsi = $request->kode_provinsi;
			$insert->kode_kabupaten = $request->kode_kabupaten;
			$insert->save();

			if ($insert->exists) {
				$message = 'INSPEKSI TEKNIS dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Tambahkan';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'INSPEKSI TEKNIS'
				]);
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di tambah',
				], 200);
			} else {
				$message = 'INSPEKSI TEKNIS dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Tambahkan';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'INSPEKSI TEKNIS'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di tambah',
				], 400);
			}
		} else {
			$tes = DB::table('rpt_uji_kalibrasi')
				->where('no_berita_acara', $request->no_order)
				->where('id_satker', $id)
				->where('kode_uji', '07')
				->update(
					array(
						'updated_by' => $user_id, 
						'nama_pelanggan' => $request->nama_pelanggan,
						'tanggal_pengesahan' => date('Y-m-d', strtotime($tanggal_pengesahan)),
						'tanggal_bayar' => date('Y-m-d', strtotime($request->tanggal_bayar)), 
						'jenis_pelanggan' => $request->jenis_pelanggan, 
						'tanggal' => date('Y-m-d', strtotime($request->tanggal_order)), 
						'tanggal_selesai' => date('Y-m-d', strtotime($request->tanggal_selesai)), 
						'merek_sample' => $request->keterangan_inspeksi, 
						'ket_pengujian' => $request->keterangan_lainnya, 
						'uraian_pengujian' => $request->uraian_inspeksi, 
						'total_bayar' => $request->total_bayar, 
						'jml_sample' => $request->jml_sample ?? 0, 
						'kode_negara' => $request->kode_negara,
						'kode_provinsi' => $request->kode_provinsi,
						'kode_kabupaten' => $request->kode_kabupaten,
						'status_dashboard' => 0,
						'updated_at2' => $tgl
					)
				);
			if ($tes >= 1) {
				$message = 'INSPEKSI TEKNIS dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'INSPEKSI TEKNIS'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di ubah',
				], 200);

			} else {
				$message = 'INSPEKSI TEKNIS dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'INSPEKSI TEKNIS'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di ubah',
				], 400);
			}
		}
	}

	public function post_nonaktif_inspeksiteknis2($id = 0, Request $request)
	{
		$id = base64_decode($id);
		$tgl = date('Y-m-d H:i:s');
		$input = $request->all();
		$user_id = Auth::user()->id;

		$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
		if ($cek_satker == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Satker Tidak Ditemukan',
					'note' => 'Satker Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'INSPEKSI TEKNIS'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'Satker Tidak Ditemukan'
			], 404);
		}

		$user = DB::table('users')->where('id', $user_id)->first();
		if ($user == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'User Tidak Ditemukan',
					'note' => 'User Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'INSPEKSI TEKNIS'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'User Tidak Ditemukan'
			], 404);
		}
		$token = Str::random(64);

		$cek = DB::table('rpt_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as jml'))->where('no_berita_acara', $request->no_order)->where('id_satker', $id)->where('kode_uji', '07')->first();
		if ($cek->jml == 0) {

		} else {
			$tes = DB::table('rpt_uji_kalibrasi')
				->where('no_berita_acara', $request->no_order)
				->where('id_satker', $id)
				->where('kode_uji', '07')
				->update(array('updated_by' => $user_id, 'status' => 1, 'status_dashboard' => 0, 'updated_at2' => $tgl));
			if ($tes >= 1) {
				$message = 'Non Aktif INSPEKSI TEKNIS dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'INSPEKSI TEKNIS'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di ubah',
				], 200);

			} else {
				$message = 'Non Aktif INSPEKSI TEKNIS dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'INSPEKSI TEKNIS'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di ubah',
				], 400);
			}
		}
	}

	public function post_teknologiproses2($id = 0, Request $request)
	{

		$id = base64_decode($id);
		$tgl = date('Y-m-d H:i:s');
		$input = $request->all();
		$user_id = Auth::user()->id;

		$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
		if ($cek_satker == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Satker Tidak Ditemukan',
					'note' => 'Satker Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'TEKNOLOGI PROSES & MESIN'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'Satker Tidak Ditemukan'
			], 404);
		}

		$user = DB::table('users')->where('id', $user_id)->first();
		if ($user == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'User Tidak Ditemukan',
					'note' => 'User Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'TEKNOLOGI PROSES & MESIN'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'User Tidak Ditemukan'
			], 404);
		}
		$token = Str::random(64);

		$rules = [
			'no_order' => 'required',
			'nama_pelanggan' => 'required',
			'keterangan_tekpro' => 'required',
			'jml_alat' => 'integer|min:1',
			'total_bayar' => 'integer|min:0',
			'tanggal_order' => 'required|date_format:d-m-Y',
			'tanggal_selesai' => 'nullable|date_format:d-m-Y',
			'tanggal_bayar' => 'required|date_format:d-m-Y',
			'tanggal_pengesahan' => 'nullable|date_format:d-m-Y',
			'kode_negara' => 'required|integer|exists:tbl_negara,ID',
			'kode_provinsi' => 'required|integer|exists:tbl_provinsi,kode_provinsi',
			'kode_kabupaten' => 'required|integer|exists:tbl_kabupaten,kode_kabupaten',
			'jenis_pelanggan' => 'required|in:INDUSTRI,NON-INDUSTRI'
		];

		$tanggal_pengesahan = $request->tanggal_pengesahan;
		if ($tanggal_pengesahan == '' || $tanggal_pengesahan == null) {
			$tanggal_pengesahan = $request->tanggal_bayar;
		}else{
			$tanggal_pengesahan = $request->tanggal_pengesahan;
		}
		$validator = Validator::make($request->all(), $rules);
		if ($validator->fails()) {
			// Mail::send('mail.validator_api', ['salah' => $validator->errors()->first()] , function($pesan) use($user){
			// 		$pesan->to($user->email,$user->email)->subject('VALIDATOR API');
			// 		$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
			// });
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
					'note' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'TEKNOLOGI PROSES & MESIN'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Error No Order: ' . $request->no_order . ' '. $validator->errors()->first());
			return response()->json([
				'status' => 400,
				'message' => $validator->errors()->first()
			], 422);
		}

		$cek = DB::table('rpt_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as jml'))->where('no_berita_acara', $request->no_order)->where('id_satker', $id)->where('kode_uji', '08')->first();
		if ($cek->jml == 0) {
			$insert = new ApiModel;
			$insert->no_berita_acara = $request->no_order;
			$insert->nama_pelanggan = $request->nama_pelanggan;
			$insert->jenis_pelanggan = $request->jenis_pelanggan;
			$insert->id_satker = $id;
			$insert->tanggal = date('Y-m-d', strtotime($request->tanggal_order));
			$insert->tanggal_selesai = date('Y-m-d', strtotime($request->tanggal_selesai));
			$insert->merek_sample = $request->keterangan_tekpro;
			$insert->ket_pengujian = $request->keterangan_lainnya;
			$insert->uraian_pengujian = $request->uraian_tekpro;
			$insert->total_bayar = $request->total_bayar;
			$insert->jml_sample = $request->jml_alat ?? 0;
			$insert->kode_uji = "08";
			$insert->st = "1";
			$insert->created_by = $user_id;
			$insert->tanggal_bayar = date('Y-m-d', strtotime($request->tanggal_bayar));
			$insert->tanggal_pengesahan = date('Y-m-d', strtotime($tanggal_pengesahan));
			$insert->kode_negara = $request->kode_negara;
			$insert->kode_provinsi = $request->kode_provinsi;
			$insert->kode_kabupaten = $request->kode_kabupaten;
			$insert->save();
			if ($insert->exists) {
				$message = 'TEKNOLOGI PROSES & MESIN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Tambahkan';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'TEKNOLOGI PROSES & MESIN'
				]);
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di tambah',
				], 200);
			} else {
				$message = 'TEKNOLOGI PROSES & MESIN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Tambahkan';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'TEKNOLOGI PROSES & MESIN'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di tambah',
				], 400);
			}
		} else {
			$tes = DB::table('rpt_uji_kalibrasi')
				->where('no_berita_acara', $request->no_order)
				->where('id_satker', $id)
				->where('kode_uji', '08')
				->update(
					array(
						'updated_by' => $user_id, 
						'nama_pelanggan' => $request->nama_pelanggan,
						'tanggal_pengesahan' => date('Y-m-d', strtotime($tanggal_pengesahan)),
						'tanggal_bayar' => date('Y-m-d', strtotime($request->tanggal_bayar)), 
						'jenis_pelanggan' => $request->jenis_pelanggan, 
						'tanggal' => date('Y-m-d', strtotime($request->tanggal_order)), 
						'tanggal_selesai' => date('Y-m-d', strtotime($request->tanggal_selesai)), 
						'merek_sample' => $request->keterangan_tekpro, 
						'ket_pengujian' => $request->keterangan_lainnya, 
						'uraian_pengujian' => $request->uraian_tekpro, 
						'total_bayar' => $request->total_bayar, 
						'jml_sample' => $request->jml_alat ?? 0, 
						'kode_negara' => $request->kode_negara,
						'kode_provinsi' => $request->kode_provinsi,
						'kode_kabupaten' => $request->kode_kabupaten,
						'status_dashboard' => 0,
						'updated_at2' => $tgl
					)
				);
			if ($tes >= 1) {
				$message = 'TEKNOLOGI PROSES & MESIN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'TEKNOLOGI PROSES & MESIN'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di ubah',
				], 200);

			} else {
				$message = 'TEKNOLOGI PROSES & MESIN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'TEKNOLOGI PROSES & MESIN'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di ubah',
				], 400);
			}
		}
	}

	public function post_nonaktif_teknologiproses2($id = 0, Request $request)
	{

		$id = base64_decode($id);
		$tgl = date('Y-m-d H:i:s');
		$input = $request->all();
		$user_id = Auth::user()->id;

		$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
		if ($cek_satker == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Satker Tidak Ditemukan',
					'note' => 'Satker Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'TEKNOLOGI PROSES & MESIN'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'Satker Tidak Ditemukan'
			], 404);
		}

		$user = DB::table('users')->where('id', $user_id)->first();
		if ($user == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'User Tidak Ditemukan',
					'note' => 'User Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'TEKNOLOGI PROSES & MESIN'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'User Tidak Ditemukan'
			], 404);
		}
		$token = Str::random(64);

		$cek = DB::table('rpt_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as jml'))->where('no_berita_acara', $request->no_order)->where('id_satker', $id)->where('kode_uji', '08')->first();
		if ($cek->jml == 0) {

		} else {
			$tes = DB::table('rpt_uji_kalibrasi')
				->where('no_berita_acara', $request->no_order)
				->where('id_satker', $id)
				->where('kode_uji', '08')
				->update(array('updated_by' => $user_id, 'status' => 1, 'status_dashboard' => 0, 'updated_at2' => $tgl));
			if ($tes >= 1) {
				$message = 'Non Aktif TEKNOLOGI PROSES & MESIN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'TEKNOLOGI PROSES & MESIN'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di ubah',
				], 200);

			} else {
				$message = 'Non Aktif TEKNOLOGI PROSES & MESIN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'TEKNOLOGI PROSES & MESIN'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di ubah',
				], 400);
			}
		}
	}

	public function post_konsultasi2($id = 0, Request $request)
	{

		$id = base64_decode($id);
		$tgl = date('Y-m-d H:i:s');
		$input = $request->all();
		$user_id = Auth::user()->id;

		$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
		if ($cek_satker == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Satker Tidak Ditemukan',
					'note' => 'Satker Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'KONSULTANSI'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'Satker Tidak Ditemukan'
			], 404);
		}

		$user = DB::table('users')->where('id', $user_id)->first();
		if ($user == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'User Tidak Ditemukan',
					'note' => 'User Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'KONSULTANSI'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'User Tidak Ditemukan'
			], 404);
		}
		$token = Str::random(64);

		$rules = [
			'no_order' => 'required',
			'nama_pelanggan' => 'required',
			'keterangan_konsultasi' => 'required',
			'jml_laporan' => 'integer|min:1',
			'total_bayar' => 'integer|min:0',
			'tanggal_order' => 'required|date_format:d-m-Y',
			'tanggal_selesai' => 'nullable|date_format:d-m-Y',
			'tanggal_bayar' => 'required|date_format:d-m-Y',
			'tanggal_pengesahan' => 'nullable|date_format:d-m-Y',
			'kode_negara' => 'required|integer|exists:tbl_negara,ID',
			'kode_provinsi' => 'required|integer|exists:tbl_provinsi,kode_provinsi',
			'kode_kabupaten' => 'required|integer|exists:tbl_kabupaten,kode_kabupaten',
			'jenis_pelanggan' => 'required|in:INDUSTRI,NON-INDUSTRI'
		];

		$tanggal_pengesahan = $request->tanggal_pengesahan;
		if ($tanggal_pengesahan == '' || $tanggal_pengesahan == null) {
			$tanggal_pengesahan = $request->tanggal_bayar;
		}else{
			$tanggal_pengesahan = $request->tanggal_pengesahan;
		}
		$validator = Validator::make($request->all(), $rules);
		if ($validator->fails()) {


			// Mail::send('mail.validator_api', ['salah' => $validator->errors()->first()] , function($pesan) use($user){
			// 		$pesan->to($user->email,$user->email)->subject('VALIDATOR API');
			// 		$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
			// });
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
					'note' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'KONSULTANSI'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Error No Order: ' . $request->no_order . ' '. $validator->errors()->first());
			return response()->json([
				'status' => 400,
				'message' => $validator->errors()->first()
			], 422);
		}

		$cek = DB::table('rpt_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as jml'))->where('no_berita_acara', $request->no_order)->where('id_satker', $id)->where('kode_uji', '09')->first();
		if ($cek->jml == 0) {
			$insert = new ApiModel;
			$insert->no_berita_acara = $request->no_order;
			$insert->nama_pelanggan = $request->nama_pelanggan;
			$insert->jenis_pelanggan = $request->jenis_pelanggan;
			$insert->id_satker = $id;
			$insert->tanggal = date('Y-m-d', strtotime($request->tanggal_order));
			$insert->tanggal_selesai = date('Y-m-d', strtotime($request->tanggal_selesai));
			$insert->merek_sample = $request->keterangan_konsultasi;
			$insert->ket_pengujian = $request->keterangan_lainnya;
			$insert->uraian_pengujian = $request->uraian_konsultasi;
			$insert->total_bayar = $request->total_bayar;
			$insert->jml_sample = $request->jml_laporan ?? 0;
			$insert->kode_uji = "09";
			$insert->st = "1";
			$insert->created_by = $user_id;
			$insert->tanggal_bayar = date('Y-m-d', strtotime($request->tanggal_bayar));
			$insert->tanggal_pengesahan = date('Y-m-d', strtotime($tanggal_pengesahan));
			$insert->kode_negara = $request->kode_negara;
			$insert->kode_provinsi = $request->kode_provinsi;
			$insert->kode_kabupaten = $request->kode_kabupaten;
			$insert->save();
			if ($insert->exists) {
				$message = 'KONSULTANSI dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Tambahkan';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'KONSULTANSI'
				]);
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di tambah',
				], 200);
			} else {
				$message = 'KONSULTANSI dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Tambahkan';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'KONSULTANSI'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di tambah',
				], 400);
			}
		} else {
			$tes = DB::table('rpt_uji_kalibrasi')
				->where('no_berita_acara', $request->no_order)
				->where('id_satker', $id)
				->where('kode_uji', '09')
				->update(
					array(
						'updated_by' => $user_id, 
						'nama_pelanggan' => $request->nama_pelanggan,
						'tanggal_pengesahan' => date('Y-m-d', strtotime($tanggal_pengesahan)),
						'tanggal_bayar' => date('Y-m-d', strtotime($request->tanggal_bayar)), 
						'tanggal' => date('Y-m-d', strtotime($request->tanggal_order)), 
						'tanggal_selesai' => date('Y-m-d', strtotime($request->tanggal_selesai)), 
						'merek_sample' => $request->keterangan_konsultasi, 
						'ket_pengujian' => $request->keterangan_lainnya, 
						'uraian_pengujian' => $request->uraian_konsultasi, 
						'total_bayar' => $request->total_bayar, 
						'jml_sample' => $request->jml_laporan ?? 0, 
						'kode_negara' => $request->kode_negara,
						'kode_provinsi' => $request->kode_provinsi,
						'kode_kabupaten' => $request->kode_kabupaten,
						'status_dashboard' => 0,
						'updated_at2' => $tgl
					)
				);
			if ($tes >= 1) {
				$message = 'KONSULTANSI dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'KONSULTANSI'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di ubah',
				], 200);

			} else {
				$message = 'KONSULTANSI dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'KONSULTANSI'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di ubah',
				], 400);
			}
		}
	}

	public function post_nonaktif_konsultasi2($id = 0, Request $request)
	{

		$id = base64_decode($id);
		$tgl = date('Y-m-d H:i:s');
		$input = $request->all();
		$user_id = Auth::user()->id;

		$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
		if ($cek_satker == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Satker Tidak Ditemukan',
					'note' => 'Satker Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'KONSULTANSI'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'Satker Tidak Ditemukan'
			], 404);
		}

		$user = DB::table('users')->where('id', $user_id)->first();
		if ($user == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'User Tidak Ditemukan',
					'note' => 'User Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'KONSULTANSI'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'User Tidak Ditemukan'
			], 404);
		}
		$token = Str::random(64);

		$cek = DB::table('rpt_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as jml'))->where('no_berita_acara', $request->no_order)->where('id_satker', $id)->where('kode_uji', '09')->first();
		if ($cek->jml == 0) {

		} else {
			$tes = DB::table('rpt_uji_kalibrasi')
				->where('no_berita_acara', $request->no_order)
				->where('id_satker', $id)
				->where('kode_uji', '09')
				->update(array('updated_by' => $user_id, 'status' => 1, 'status_dashboard' => 0, 'updated_at2' => $tgl));
			if ($tes >= 1) {
				$message = 'Non Aktif KONSULTANSI dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'KONSULTANSI'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di ubah',
				], 200);

			} else {
				$message = 'Non Aktif KONSULTANSI dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'KONSULTANSI'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di ubah',
				], 400);
			}
		}
	}

	public function post_inkubator2($id = 0, Request $request)
	{
		$id = base64_decode($id);
		$tgl = date('Y-m-d H:i:s');
		$input = $request->all();
		$user_id = Auth::user()->id;

		$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
		if ($cek_satker == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Satker Tidak Ditemukan',
					'note' => 'Satker Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'INKUBATOR BISNIS'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'Satker Tidak Ditemukan'
			], 404);
		}

		$user = DB::table('users')->where('id', $user_id)->first();
		if ($user == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'User Tidak Ditemukan',
					'note' => 'User Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'INKUBATOR BISNIS'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'User Tidak Ditemukan'
			], 404);
		}
		$token = Str::random(64);

		$rules = [
			'no_order' => 'required',
			'nama_pelanggan' => 'required',
			'keterangan_inkubasi' => 'required',
			'jml_laporan' => 'integer|min:1',
			'total_bayar' => 'integer|min:0',
			'tanggal_order' => 'required|date_format:d-m-Y',
			'tanggal_selesai' => 'nullable|date_format:d-m-Y',
			'tanggal_bayar' => 'required|date_format:d-m-Y',
			'tanggal_pengesahan' => 'nullable|date_format:d-m-Y',
			'kode_negara' => 'required|integer|exists:tbl_negara,ID',
			'kode_provinsi' => 'required|integer|exists:tbl_provinsi,kode_provinsi',
			'kode_kabupaten' => 'required|integer|exists:tbl_kabupaten,kode_kabupaten',
			'jenis_pelanggan' => 'required|in:INDUSTRI,NON-INDUSTRI'
		];

		$tanggal_pengesahan = $request->tanggal_pengesahan;
		if ($tanggal_pengesahan == '' || $tanggal_pengesahan == null) {
			$tanggal_pengesahan = $request->tanggal_bayar;
		}else{
			$tanggal_pengesahan = $request->tanggal_pengesahan;
		}
		$validator = Validator::make($request->all(), $rules);
		if ($validator->fails()) {


			// Mail::send('mail.validator_api', ['salah' => $validator->errors()->first()] , function($pesan) use($user){
			// 		$pesan->to($user->email,$user->email)->subject('VALIDATOR API');
			// 		$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
			// });
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
					'note' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'INKUBATOR BISNIS'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Error No Order: ' . $request->no_order . ' '. $validator->errors()->first());
			return response()->json([
				'status' => 400,
				'message' => $validator->errors()->first()
			], 422);
		}

		$cek = DB::table('rpt_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as jml'))->where('no_berita_acara', $request->no_order)->where('id_satker', $id)->where('kode_uji', '10')->first();
		if ($cek->jml == 0) {
			$insert = new ApiModel;
			$insert->no_berita_acara = $request->no_order;
			$insert->nama_pelanggan = $request->nama_pelanggan;
			$insert->jenis_pelanggan = $request->jenis_pelanggan;
			$insert->id_satker = $id;
			$insert->tanggal = date('Y-m-d', strtotime($request->tanggal_order));
			$insert->tanggal_selesai = date('Y-m-d', strtotime($request->tanggal_selesai));
			$insert->merek_sample = $request->keterangan_inkubasi;
			$insert->ket_pengujian = $request->keterangan_lainnya;
			$insert->uraian_pengujian = $request->uraian_inkubasi;
			$insert->total_bayar = $request->total_bayar;
			$insert->jml_sample = $request->jml_laporan ?? 0;
			$insert->kode_uji = "10";
			$insert->st = "1";
			$insert->created_by = $user_id;
			$insert->tanggal_bayar = date('Y-m-d', strtotime($request->tanggal_bayar));
			$insert->tanggal_pengesahan = date('Y-m-d', strtotime($tanggal_pengesahan));
			$insert->kode_negara = $request->kode_negara;
			$insert->kode_provinsi = $request->kode_provinsi;
			$insert->kode_kabupaten = $request->kode_kabupaten;
			$insert->save();
			if ($insert->exists) {
				$message = 'INKUBATOR BISNIS dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Tambahkan';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'INKUBATOR BISNIS'
				]);
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di tambah',
				], 200);
			} else {
				$message = 'INKUBATOR BISNIS dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Tambahkan';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'INKUBATOR BISNIS'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di tambah',
				], 400);
			}
		} else {
			$tes = DB::table('rpt_uji_kalibrasi')
				->where('no_berita_acara', $request->no_order)
				->where('id_satker', $id)
				->where('kode_uji', '10')
				->update(
					array(
						'updated_by' => $user_id, 
						'nama_pelanggan' => $request->nama_pelanggan,
						'tanggal_pengesahan' => date('Y-m-d', strtotime($tanggal_pengesahan)),
						'tanggal_bayar' => date('Y-m-d', strtotime($request->tanggal_bayar)), 
						'jenis_pelanggan' => $request->jenis_pelanggan, 
						'tanggal' => date('Y-m-d', strtotime($request->tanggal_order)), 
						'tanggal_selesai' => date('Y-m-d', strtotime($request->tanggal_selesai)), 
						'merek_sample' => $request->keterangan_inkubasi, 
						'ket_pengujian' => $request->keterangan_lainnya, 
						'uraian_pengujian' => $request->uraian_inkubasi, 
						'total_bayar' => $request->total_bayar, 
						'jml_sample' => $request->jml_laporan ?? 0, 
						'kode_negara' => $request->kode_negara,
						'kode_provinsi' => $request->kode_provinsi,
						'kode_kabupaten' => $request->kode_kabupaten,
						'status_dashboard' => 0,
						'updated_at2' => $tgl
					)
				);
			if ($tes >= 1) {
				$message = 'INKUBATOR BISNIS dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'INKUBATOR BISNIS'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di ubah',
				], 200);

			} else {
				$message = 'INKUBATOR BISNIS dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'INKUBATOR BISNIS'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di ubah',
				], 400);
			}
		}
	}

	public function post_nonaktif_inkubator2($id = 0, Request $request)
	{
		$id = base64_decode($id);
		$tgl = date('Y-m-d H:i:s');
		$input = $request->all();
		$user_id = Auth::user()->id;

		$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
		if ($cek_satker == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Satker Tidak Ditemukan',
					'note' => 'Satker Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'INKUBATOR BISNIS'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'Satker Tidak Ditemukan'
			], 404);
		}

		$user = DB::table('users')->where('id', $user_id)->first();
		if ($user == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'User Tidak Ditemukan',
					'note' => 'User Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'INKUBATOR BISNIS'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'User Tidak Ditemukan'
			], 404);
		}
		$token = Str::random(64);

		$cek = DB::table('rpt_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as jml'))->where('no_berita_acara', $request->no_order)->where('id_satker', $id)->where('kode_uji', '10')->first();
		if ($cek->jml == 0) {

		} else {
			$tes = DB::table('rpt_uji_kalibrasi')
				->where('no_berita_acara', $request->no_order)
				->where('id_satker', $id)
				->where('kode_uji', '10')
				->update(array('updated_by' => $user_id, 'status' => 1, 'status_dashboard' => 0, 'updated_at2' => $tgl));
			if ($tes >= 1) {
				$message = 'Non Aktif INKUBATOR BISNIS dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'INKUBATOR BISNIS'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di ubah',
				], 200);

			} else {
				$message = 'Non Aktif INKUBATOR BISNIS dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'INKUBATOR BISNIS'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di ubah',
				], 400);
			}
		}
	}

	public function post_ti2($id = 0, Request $request)
	{
		$id = base64_decode($id);
		$tgl = date('Y-m-d H:i:s');
		$input = $request->all();
		$user_id = Auth::user()->id;

		$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
		if ($cek_satker == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Satker Tidak Ditemukan',
					'note' => 'Satker Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'TEKNOLOGI INFORMASI'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'Satker Tidak Ditemukan'
			], 404);
		}

		$user = DB::table('users')->where('id', $user_id)->first();
		if ($user == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'User Tidak Ditemukan',
					'note' => 'User Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'TEKNOLOGI INFORMASI'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'User Tidak Ditemukan'
			], 404);
		}
		$token = Str::random(64);

		$rules = [
			'no_order' => 'required',
			'nama_pelanggan' => 'required',
			'keterangan_ti' => 'required',
			'jml_laporan' => 'integer|min:1',
			'total_bayar' => 'integer|min:0',
			'tanggal_order' => 'required|date_format:d-m-Y',
			'tanggal_selesai' => 'nullable|date_format:d-m-Y',
			'tanggal_bayar' => 'required|date_format:d-m-Y',
			'tanggal_pengesahan' => 'nullable|date_format:d-m-Y',
			'kode_negara' => 'required|integer|exists:tbl_negara,ID',
			'kode_provinsi' => 'required|integer|exists:tbl_provinsi,kode_provinsi',
			'kode_kabupaten' => 'required|integer|exists:tbl_kabupaten,kode_kabupaten',
			'jenis_pelanggan' => 'required|in:INDUSTRI,NON-INDUSTRI'
		];

		$tanggal_pengesahan = $request->tanggal_pengesahan;
		if ($tanggal_pengesahan == '' || $tanggal_pengesahan == null) {
			$tanggal_pengesahan = $request->tanggal_bayar;
		}else{
			$tanggal_pengesahan = $request->tanggal_pengesahan;
		}
		$validator = Validator::make($request->all(), $rules);
		if ($validator->fails()) {


			// Mail::send('mail.validator_api', ['salah' => $validator->errors()->first()] , function($pesan) use($user){
			// 		$pesan->to($user->email,$user->email)->subject('VALIDATOR API');
			// 		$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
			// });
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
					'note' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'TEKNOLOGI INFORMASI'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Error No Order: ' . $request->no_order . ' '. $validator->errors()->first());
			return response()->json([
				'status' => 400,
				'message' => $validator->errors()->first()
			], 422);
		}

		$cek = DB::table('rpt_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as jml'))->where('no_berita_acara', $request->no_order)->where('id_satker', $id)->where('kode_uji', '11')->first();
		if ($cek->jml == 0) {
			$insert = new ApiModel;
			$insert->no_berita_acara = $request->no_order;
			$insert->nama_pelanggan = $request->nama_pelanggan;
			$insert->jenis_pelanggan = $request->jenis_pelanggan;
			$insert->id_satker = $id;
			$insert->tanggal = date('Y-m-d', strtotime($request->tanggal_order));
			$insert->tanggal_selesai = date('Y-m-d', strtotime($request->tanggal_selesai));
			$insert->merek_sample = $request->keterangan_ti;
			$insert->ket_pengujian = $request->keterangan_lainnya;
			$insert->uraian_pengujian = $request->uraian_ti;
			$insert->total_bayar = $request->total_bayar;
			$insert->jml_sample = $request->jml_laporan ?? 0;
			$insert->kode_uji = "11";
			$insert->st = "1";
			$insert->created_by = $user_id;
			$insert->tanggal_bayar = date('Y-m-d', strtotime($request->tanggal_bayar));
			$insert->tanggal_pengesahan = date('Y-m-d', strtotime($tanggal_pengesahan));
			$insert->kode_negara = $request->kode_negara;
			$insert->kode_provinsi = $request->kode_provinsi;
			$insert->kode_kabupaten = $request->kode_kabupaten;
			$insert->save();
			if ($insert->exists) {
				$message = 'TEKNOLOGI INFORMASI dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Tambahkan';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'TEKNOLOGI INFORMASI'
				]);
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di tambah',
				], 200);
			} else {
				$message = 'TEKNOLOGI INFORMASI dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Tambahkan';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'TEKNOLOGI INFORMASI'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di tambah',
				], 400);
			}
		} else {
			$tes = DB::table('rpt_uji_kalibrasi')
				->where('no_berita_acara', $request->no_order)
				->where('id_satker', $id)
				->where('kode_uji', '11')
				->update(
					array(
						'updated_by' => $user_id, 
						'nama_pelanggan' => $request->nama_pelanggan,
						'tanggal_pengesahan' => date('Y-m-d', strtotime($tanggal_pengesahan)),
						'tanggal_bayar' => date('Y-m-d', strtotime($request->tanggal_bayar)), 
						'jenis_pelanggan' => $request->jenis_pelanggan, 
						'tanggal' => date('Y-m-d', strtotime($request->tanggal_order)), 
						'tanggal_selesai' => date('Y-m-d', strtotime($request->tanggal_selesai)), 
						'merek_sample' => $request->keterangan_uji, 
						'ket_pengujian' => $request->keterangan_lainnya, 
						'uraian_pengujian' => $request->uraian_pengujian, 
						'total_bayar' => $request->total_bayar, 
						'jml_sample' => $request->jml_laporan ?? 0, 
						'kode_negara' => $request->kode_negara,
						'kode_provinsi' => $request->kode_provinsi,
						'kode_kabupaten' => $request->kode_kabupaten,
						'status_dashboard' => 0,
						'updated_at2' => $tgl
					)
				);
			if ($tes >= 1) {
				$message = 'TEKNOLOGI INFORMASI dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'TEKNOLOGI INFORMASI'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di ubah',
				], 200);

			} else {
				$message = 'TEKNOLOGI INFORMASI dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'TEKNOLOGI INFORMASI'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di ubah',
				], 400);
			}
		}
	}

	public function post_nonaktif_ti2($id = 0, Request $request)
	{
		$id = base64_decode($id);
		$tgl = date('Y-m-d H:i:s');
		$input = $request->all();
		$user_id = Auth::user()->id;

		$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
		if ($cek_satker == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Satker Tidak Ditemukan',
					'note' => 'Satker Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'TEKNOLOGI INFORMASI'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'Satker Tidak Ditemukan'
			], 404);
		}

		$user = DB::table('users')->where('id', $user_id)->first();
		if ($user == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'User Tidak Ditemukan',
					'note' => 'User Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'TEKNOLOGI INFORMASI'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'User Tidak Ditemukan'
			], 404);
		}
		$token = Str::random(64);

		$cek = DB::table('rpt_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as jml'))->where('no_berita_acara', $request->no_order)->where('id_satker', $id)->where('kode_uji', '11')->first();
		if ($cek->jml == 0) {

		} else {
			$tes = DB::table('rpt_uji_kalibrasi')
				->where('no_berita_acara', $request->no_order)
				->where('id_satker', $id)
				->where('kode_uji', '11')
				->update(array('updated_by' => $user_id, 'status' => 1, 'status_dashboard' => 0, 'updated_at2' => $tgl));
			if ($tes >= 1) {
				$message = 'Non Aktif TEKNOLOGI INFORMASI dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'TEKNOLOGI INFORMASI'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di ubah',
				], 200);

			} else {
				$message = 'Non Aktif TEKNOLOGI INFORMASI dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'TEKNOLOGI INFORMASI'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di ubah',
				], 400);
			}
		}
	}

	public function post_jasalainnya2($id = 0, Request $request)
	{
		$id = base64_decode($id);
		$tgl = date('Y-m-d H:i:s');
		$input = $request->all();
		$user_id = Auth::user()->id;

		$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
		if ($cek_satker == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Satker Tidak Ditemukan',
					'note' => 'Satker Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'JASA LAINNYA'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'Satker Tidak Ditemukan'
			], 404);
		}

		$user = DB::table('users')->where('id', $user_id)->first();
		if ($user == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'User Tidak Ditemukan',
					'note' => 'User Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'JASA LAINNYA'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'User Tidak Ditemukan'
			], 404);
		}
		$token = Str::random(64);

		$rules = [
			'no_order' => 'required',
			'nama_pelanggan' => 'required',
			'keterangan_jasalainnya' => 'required',
			'jml_laporan' => 'integer|min:1',
			'total_bayar' => 'integer|min:0',
			'tanggal_order' => 'required|date_format:d-m-Y',
			'tanggal_selesai' => 'nullable|date_format:d-m-Y',
			'tanggal_bayar' => 'required|date_format:d-m-Y',
			'tanggal_pengesahan' => 'nullable|date_format:d-m-Y',
			'kode_negara' => 'required|integer|exists:tbl_negara,ID',
			'kode_provinsi' => 'required|integer|exists:tbl_provinsi,kode_provinsi',
			'kode_kabupaten' => 'required|integer|exists:tbl_kabupaten,kode_kabupaten',
			'jenis_pelanggan' => 'required|in:INDUSTRI,NON-INDUSTRI'
		];

		$tanggal_pengesahan = $request->tanggal_pengesahan;
		if ($tanggal_pengesahan == '' || $tanggal_pengesahan == null) {
			$tanggal_pengesahan = $request->tanggal_bayar;
		}else{
			$tanggal_pengesahan = $request->tanggal_pengesahan;
		}
		$validator = Validator::make($request->all(), $rules);
		if ($validator->fails()) {


			// Mail::send('mail.validator_api', ['salah' => $validator->errors()->first()] , function($pesan) use($user){
			// 		$pesan->to($user->email,$user->email)->subject('VALIDATOR API');
			// 		$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
			// });
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
					'note' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'JASA LAINNYA'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Error No Order: ' . $request->no_order . ' '. $validator->errors()->first());
			return response()->json([
				'status' => 400,
				'message' => $validator->errors()->first()
			], 422);
		}

		$cek = DB::table('rpt_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as jml'))->where('no_berita_acara', $request->no_order)->where('id_satker', $id)->where('kode_uji', '12')->first();
		if ($cek->jml == 0) {
			$insert = new ApiModel;
			$insert->no_berita_acara = $request->no_order;
			$insert->nama_pelanggan = $request->nama_pelanggan;
			$insert->jenis_pelanggan = $request->jenis_pelanggan;
			$insert->id_satker = $id;
			$insert->tanggal = date('Y-m-d', strtotime($request->tanggal_order));
			$insert->tanggal_selesai = date('Y-m-d', strtotime($request->tanggal_selesai));
			$insert->merek_sample = $request->keterangan_jasalainnya;
			$insert->ket_pengujian = $request->keterangan_lainnya;
			$insert->uraian_pengujian = $request->uraian_jasalainnya;
			$insert->total_bayar = $request->total_bayar;
			$insert->jml_sample = $request->jml_laporan ?? 0;
			$insert->kode_uji = "12";
			$insert->st = "1";
			$insert->created_by = $user_id;
			$insert->tanggal_bayar = date('Y-m-d', strtotime($request->tanggal_bayar));
			$insert->tanggal_pengesahan = date('Y-m-d', strtotime($tanggal_pengesahan));
			$insert->kode_negara = $request->kode_negara;
			$insert->kode_provinsi = $request->kode_provinsi;
			$insert->kode_kabupaten = $request->kode_kabupaten;
			$insert->save();
			if ($insert->exists) {
				$message = 'JASA LAINNYA dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Tambahkan';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'JASA LAINNYA'
				]);
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di tambah',
				], 200);
			} else {
				$message = 'JASA LAINNYA dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Tambahkan';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'JASA LAINNYA'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di tambah',
				], 400);
			}
		} else {
			$tes = DB::table('rpt_uji_kalibrasi')
				->where('no_berita_acara', $request->no_order)
				->where('id_satker', $id)
				->where('kode_uji', '12')
				->update(
					array(
						'updated_by' => $user_id, 
						'nama_pelanggan' => $request->nama_pelanggan,
						'tanggal_pengesahan' => date('Y-m-d', strtotime($tanggal_pengesahan)),
						'tanggal_bayar' => date('Y-m-d', strtotime($request->tanggal_bayar)), 
						'jenis_pelanggan' => $request->jenis_pelanggan, 
						'tanggal' => date('Y-m-d', strtotime($request->tanggal_order)), 
						'tanggal_selesai' => date('Y-m-d', strtotime($request->tanggal_selesai)), 
						'merek_sample' => $request->keterangan_jasalainnya, 
						'ket_pengujian' => $request->keterangan_lainnya, 
						'uraian_pengujian' => $request->uraian_jasalainnya, 
						'total_bayar' => $request->total_bayar, 
						'jml_sample' => $request->jml_laporan ?? 0, 
						'kode_negara' => $request->kode_negara,
						'kode_provinsi' => $request->kode_provinsi,
						'kode_kabupaten' => $request->kode_kabupaten,
						'status_dashboard' => 0,
						'updated_at2' => $tgl
					)
				);
			if ($tes >= 1) {
				$message = 'JASA LAINNYA dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'JASA LAINNYA'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di ubah',
				], 200);

			} else {
				$message = 'JASA LAINNYA dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'JASA LAINNYA'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di ubah',
				], 400);
			}
		}
	}

	public function post_nonaktif_jasalainnya2($id = 0, Request $request)
	{
		$id = base64_decode($id);
		$tgl = date('Y-m-d H:i:s');
		$input = $request->all();
		$user_id = Auth::user()->id;

		$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
		if ($cek_satker == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Satker Tidak Ditemukan',
					'note' => 'Satker Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'JASA LAINNYA'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'Satker Tidak Ditemukan'
			], 404);
		}

		$user = DB::table('users')->where('id', $user_id)->first();
		if ($user == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'User Tidak Ditemukan',
					'note' => 'User Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'JASA LAINNYA'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'User Tidak Ditemukan'
			], 404);
		}
		$token = Str::random(64);

		$cek = DB::table('rpt_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as jml'))->where('no_berita_acara', $request->no_order)->where('id_satker', $id)->where('kode_uji', '12')->first();
		if ($cek->jml == 0) {

		} else {
			$tes = DB::table('rpt_uji_kalibrasi')
				->where('no_berita_acara', $request->no_order)
				->where('id_satker', $id)
				->where('kode_uji', '12')
				->update(array('updated_by' => $user_id, 'status' => 1, 'status_dashboard' => 0, 'updated_at2' => $tgl));
			if ($tes >= 1) {
				$message = 'Non Aktif JASA LAINNYA dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'JASA LAINNYA'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di ubah',
				], 200);

			} else {
				$message = 'Non Aktif JASA LAINNYA dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'JASA LAINNYA'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di ubah',
				], 400);
			}
		}
	}

	public function post_rbpi2($id = 0, Request $request)
	{
		$id = base64_decode($id);
		$tgl = date('Y-m-d H:i:s');
		$input = $request->all();
		$user_id = Auth::user()->id;

		$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
		if ($cek_satker == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Satker Tidak Ditemukan',
					'note' => 'Satker Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'RANCANG BANGUN'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'Satker Tidak Ditemukan'
			], 404);
		}

		$user = DB::table('users')->where('id', $user_id)->first();
		if ($user == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'User Tidak Ditemukan',
					'note' => 'User Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'RANCANG BANGUN'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'User Tidak Ditemukan'
			], 404);
		}
		$token = Str::random(64);

		$rules = [
			'no_order' => 'required',
			'nama_pelanggan' => 'required',
			'keterangan_rbpi' => 'required',
			'jml_alat' => 'integer|min:1',
			'total_bayar' => 'integer|min:0',
			'tanggal_order' => 'required|date_format:d-m-Y',
			'tanggal_selesai' => 'nullable|date_format:d-m-Y',
			'tanggal_bayar' => 'required|date_format:d-m-Y',
			'tanggal_pengesahan' => 'nullable|date_format:d-m-Y',
			'kode_negara' => 'required|integer|exists:tbl_negara,ID',
			'kode_provinsi' => 'required|integer|exists:tbl_provinsi,kode_provinsi',
			'kode_kabupaten' => 'required|integer|exists:tbl_kabupaten,kode_kabupaten',
			'jenis_pelanggan' => 'required|in:INDUSTRI,NON-INDUSTRI'
		];

		$tanggal_pengesahan = $request->tanggal_pengesahan;
		if ($tanggal_pengesahan == '' || $tanggal_pengesahan == null) {
			$tanggal_pengesahan = $request->tanggal_bayar;
		}else{
			$tanggal_pengesahan = $request->tanggal_pengesahan;
		}
		$validator = Validator::make($request->all(), $rules);
		if ($validator->fails()) {


			// Mail::send('mail.validator_api', ['salah' => $validator->errors()->first()] , function($pesan) use($user){
			// 		$pesan->to($user->email,$user->email)->subject('VALIDATOR API');
			// 		$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
			// });
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
					'note' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'RANCANG BANGUN'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Error No Order: ' . $request->no_order . ' '. $validator->errors()->first());
			return response()->json([
				'status' => 400,
				'message' => $validator->errors()->first()
			], 422);
		}

		$cek = DB::table('rpt_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as jml'))->where('no_berita_acara', $request->no_order)->where('id_satker', $id)->where('kode_uji', '15')->first();
		if ($cek->jml == 0) {
			$insert = new ApiModel;
			$insert->no_berita_acara = $request->no_order;
			$insert->nama_pelanggan = $request->nama_pelanggan;
			$insert->jenis_pelanggan = $request->jenis_pelanggan;
			$insert->id_satker = $id;
			$insert->tanggal = date('Y-m-d', strtotime($request->tanggal_order));
			$insert->tanggal_selesai = date('Y-m-d', strtotime($request->tanggal_selesai));
			$insert->merek_sample = $request->keterangan_rbpi;
			$insert->ket_pengujian = $request->keterangan_lainnya;
			$insert->uraian_pengujian = $request->uraian_rbpi;
			$insert->total_bayar = $request->total_bayar;
			$insert->jml_sample = $request->jml_alat ?? 0;
			$insert->kode_uji = "15";
			$insert->st = "1";
			$insert->created_by = $user_id;
			$insert->tanggal_bayar = date('Y-m-d', strtotime($request->tanggal_bayar));
			$insert->tanggal_pengesahan = date('Y-m-d', strtotime($tanggal_pengesahan));
			$insert->kode_negara = $request->kode_negara;
			$insert->kode_provinsi = $request->kode_provinsi;
			$insert->kode_kabupaten = $request->kode_kabupaten;
			$insert->save();
			if ($insert->exists) {
				$message = 'RANCANG BANGUN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Tambahkan';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'RANCANG BANGUN'
				]);
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di tambah',
				], 200);
			} else {
				$message = 'RANCANG BANGUN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Tambahkan';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'RANCANG BANGUN'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di tambah',
				], 400);
			}
		} else {
			$tes = DB::table('rpt_uji_kalibrasi')
				->where('no_berita_acara', $request->no_order)
				->where('id_satker', $id)
				->where('kode_uji', '15')
				->update(
					array(
						'updated_by' => $user_id, 
						'nama_pelanggan' => $request->nama_pelanggan,
						'tanggal_pengesahan' => date('Y-m-d', strtotime($tanggal_pengesahan)),
						'tanggal_bayar' => date('Y-m-d', strtotime($request->tanggal_bayar)), 
						'jenis_pelanggan' => $request->jenis_pelanggan, 
						'tanggal' => date('Y-m-d', strtotime($request->tanggal_order)), 
						'tanggal_selesai' => date('Y-m-d', strtotime($request->tanggal_selesai)), 
						'merek_sample' => $request->keterangan_rbpi, 
						'ket_pengujian' => $request->keterangan_lainnya, 
						'uraian_pengujian' => $request->uraian_rbpi, 
						'total_bayar' => $request->total_bayar, 
						'jml_sample' => $request->jml_alat ?? 0, 
						'kode_negara' => $request->kode_negara,
						'kode_provinsi' => $request->kode_provinsi,
						'kode_kabupaten' => $request->kode_kabupaten,
						'status_dashboard' => 0,
						'updated_at2' => $tgl
					)
				);
			if ($tes >= 1) {
				$message = 'RANCANG BANGUN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'RANCANG BANGUN'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di ubah',
				], 200);

			} else {
				$message = 'RANCANG BANGUN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'RANCANG BANGUN'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di ubah',
				], 400);
			}
		}
	}

	public function post_nonaktif_rbpi2($id = 0, Request $request)
	{
		$id = base64_decode($id);
		$tgl = date('Y-m-d H:i:s');
		$input = $request->all();
		$user_id = Auth::user()->id;

		$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
		if ($cek_satker == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Satker Tidak Ditemukan',
					'note' => 'Satker Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'RANCANG BANGUN'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'Satker Tidak Ditemukan'
			], 404);
		}

		$user = DB::table('users')->where('id', $user_id)->first();
		if ($user == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'User Tidak Ditemukan',
					'note' => 'User Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'RANCANG BANGUN'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'User Tidak Ditemukan'
			], 404);
		}
		$token = Str::random(64);

		$cek = DB::table('rpt_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as jml'))->where('no_berita_acara', $request->no_order)->where('id_satker', $id)->where('kode_uji', '15')->first();
		if ($cek->jml == 0) {

		} else {
			$tes = DB::table('rpt_uji_kalibrasi')
				->where('no_berita_acara', $request->no_order)
				->where('id_satker', $id)
				->where('kode_uji', '15')
				->update(array('updated_by' => $user_id, 'status' => 1, 'status_dashboard' => 0, 'updated_at2' => $tgl));
			if ($tes >= 1) {
				$message = 'Non Aktif RANCANG BANGUN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'RANCANG BANGUN'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di ubah',
				], 200);

			} else {
				$message = 'Non Aktif RANCANG BANGUN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'RANCANG BANGUN'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di ubah',
				], 400);
			}
		}
	}

	public function post_ujip2($id = 0, Request $request)
	{

		$id = base64_decode($id);
		$tgl = date('Y-m-d H:i:s');
		$input = $request->all();
		$user_id = Auth::user()->id;

		$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
		if ($cek_satker == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Satker Tidak Ditemukan',
					'note' => 'Satker Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'PENYELENGGARA UJI PROFISIENSI'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'Satker Tidak Ditemukan'
			], 404);
		}

		$user = DB::table('users')->where('id', $user_id)->first();
		if ($user == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'User Tidak Ditemukan',
					'note' => 'User Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'PENYELENGGARA UJI PROFISIENSI'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'User Tidak Ditemukan'
			], 404);
		}
		$token = Str::random(64);

		$rules = [
			'no_order' => 'required',
			'nama_pelanggan' => 'required',
			'keterangan_uji' => 'required',
			'jml_laporan' => 'integer|min:1',
			'total_bayar' => 'integer|min:0',
			'tanggal_order' => 'required|date_format:d-m-Y',
			'tanggal_selesai' => 'nullable|date_format:d-m-Y',
			'tanggal_bayar' => 'required|date_format:d-m-Y',
			'tanggal_pengesahan' => 'nullable|date_format:d-m-Y',
			'kode_negara' => 'required|integer|exists:tbl_negara,ID',
			'kode_provinsi' => 'required|integer|exists:tbl_provinsi,kode_provinsi',
			'kode_kabupaten' => 'required|integer|exists:tbl_kabupaten,kode_kabupaten',
			'jenis_pelanggan' => 'required|in:INDUSTRI,NON-INDUSTRI'
		];

		$tanggal_pengesahan = $request->tanggal_pengesahan;
		if ($tanggal_pengesahan == '' || $tanggal_pengesahan == null) {
			$tanggal_pengesahan = $request->tanggal_bayar;
		}else{
			$tanggal_pengesahan = $request->tanggal_pengesahan;
		}
		$validator = Validator::make($request->all(), $rules);
		if ($validator->fails()) {

			// Mail::send('mail.validator_api', ['salah' => $validator->errors()->first()] , function($pesan) use($user){
			// 		$pesan->to($user->email,$user->email)->subject('VALIDATOR API');
			// 		$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
			// });

			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
					'note' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'PENYELENGGARA UJI PROFISIENSI'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Error No Order: ' . $request->no_order . ' '. $validator->errors()->first());
			return response()->json([
				'status' => 400,
				'message' => $validator->errors()->first()
			], 422);
		}

		$cek = DB::table('rpt_uji_kalibrasi')
			->select(DB::raw('count(id_pengajuan) as jml'))
			->where('no_berita_acara', $request->no_order)
			->where('id_satker', $id)
			->where('kode_uji', '16')
			->first();

		if ($cek->jml == 0) {
			$insert = new ApiModel;
			$insert->no_berita_acara = $request->no_order;
			$insert->nama_pelanggan = $request->nama_pelanggan;
			$insert->jenis_pelanggan = $request->jenis_pelanggan;
			$insert->id_satker = $id;
			$insert->tanggal = date('Y-m-d', strtotime($request->tanggal_order));
			$insert->tanggal_selesai = date('Y-m-d', strtotime($request->tanggal_selesai));
			$insert->merek_sample = $request->keterangan_uji;
			$insert->ket_pengujian = $request->keterangan_lainnya;
			$insert->uraian_pengujian = $request->uraian;
			$insert->total_bayar = $request->total_bayar;
			$insert->jml_sample = $request->jml_laporan ?? 0;
			$insert->kode_uji = "16";
			$insert->st = "1";
			$insert->created_by = $user_id;
			$insert->tanggal_bayar = date('Y-m-d', strtotime($request->tanggal_bayar));
			$insert->tanggal_pengesahan = date('Y-m-d', strtotime($tanggal_pengesahan));
			$insert->kode_negara = $request->kode_negara;
			$insert->kode_provinsi = $request->kode_provinsi;
			$insert->kode_kabupaten = $request->kode_kabupaten;
			$insert->save();

			if ($insert->exists) {
				$message = 'PENYELENGGARA UJI PROFISIENSI dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Tambahkan';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'PENYELENGGARA UJI PROFISIENSI'
				]);
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di tambah',
				], 200);
			} else {
				$message = 'PENYELENGGARA UJI PROFISIENSI dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Tambahkan';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'PENYELENGGARA UJI PROFISIENSI'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di tambah',
				], 400);
			}

		} else {
			$tes = DB::table('rpt_uji_kalibrasi')
				->where('no_berita_acara', $request->no_order)
				->where('id_satker', $id)
				->where('kode_uji', '16')
				->update(
					array(
						'updated_by' => $user_id,
						'nama_pelanggan' => $request->nama_pelanggan,
						'tanggal_pengesahan' => date('Y-m-d', strtotime($tanggal_pengesahan)),
						'tanggal_bayar' => date('Y-m-d', strtotime($request->tanggal_bayar)),
						'jenis_pelanggan' => $request->jenis_pelanggan,
						'tanggal' => date('Y-m-d', strtotime($request->tanggal_order)),
						'tanggal_selesai' => date('Y-m-d', strtotime($request->tanggal_selesai)),
						'merek_sample' => $request->keterangan_uji,
						'ket_pengujian' => $request->keterangan_lainnya,
						'uraian_pengujian' => $request->uraian,
						'total_bayar' => $request->total_bayar,
						'jml_sample' => $request->jml_laporan ?? 0,
						'kode_negara' => $request->kode_negara,
						'kode_provinsi' => $request->kode_provinsi,
						'kode_kabupaten' => $request->kode_kabupaten,
						'status_dashboard' => 0,
						'updated_at2' => $tgl
					)
				);

			if ($tes >= 1) {
				$message = 'PENYELENGGARA UJI PROFISIENSI dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'PENYELENGGARA UJI PROFISIENSI'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di ubah',
				], 200);

			} else {
				$message = 'PENYELENGGARA UJI PROFISIENSI dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'PENYELENGGARA UJI PROFISIENSI'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di ubah',
				], 400);
			}

		}
	}

	public function post_nonaktif_ujip2($id = 0, Request $request)
	{
		$id = base64_decode($id);
		$tgl = date('Y-m-d H:i:s');
		$input = $request->all();
		$user_id = Auth::user()->id;

		$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
		if ($cek_satker == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Satker Tidak Ditemukan',
					'note' => 'Satker Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'PENYELENGGARA UJI PROFISIENSI'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'Satker Tidak Ditemukan'
			], 404);
		}

		$user = DB::table('users')->where('id', $user_id)->first();
		if ($user == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'User Tidak Ditemukan',
					'note' => 'User Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'PENYELENGGARA UJI PROFISIENSI'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'User Tidak Ditemukan'
			], 404);
		}
		$token = Str::random(64);

		$cek = DB::table('rpt_uji_kalibrasi')
			->select(DB::raw('count(id_pengajuan) as jml'))
			->where('no_berita_acara', $request->no_order)
			->where('id_satker', $id)
			->where('kode_uji', '16')
			->first();

		if ($cek->jml == 0) {

		} else {
			$tes = DB::table('rpt_uji_kalibrasi')
				->where('no_berita_acara', $request->no_order)
				->where('id_satker', $id)
				->where('kode_uji', '16')
				->update(array('updated_by' => $user_id, 'status' => 1, 'status_dashboard' => 0, 'updated_at2' => $tgl));

			if ($tes >= 1) {
				$message = 'Non Aktif PENYELENGGARA UJI PROFISIENSI dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'PENYELENGGARA UJI PROFISIENSI'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di ubah',
				], 200);

			} else {
				$message = 'Non Aktif PENYELENGGARA UJI PROFISIENSI dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'PENYELENGGARA UJI PROFISIENSI'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di ubah',
				], 400);
			}

		}
	}

	public function post_pba2($id = 0, Request $request)
	{

		$id = base64_decode($id);
		$tgl = date('Y-m-d H:i:s');
		$input = $request->all();
		$user_id = Auth::user()->id;

		$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
		if ($cek_satker == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Satker Tidak Ditemukan',
					'note' => 'Satker Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'PRODUSEN BAHAN ACUAN'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'Satker Tidak Ditemukan'
			], 404);
		}

		$user = DB::table('users')->where('id', $user_id)->first();
		if ($user == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'User Tidak Ditemukan',
					'note' => 'User Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'PRODUSEN BAHAN ACUAN'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'User Tidak Ditemukan'
			], 404);
		}
		$token = Str::random(64);

		$rules = [
			'no_order' => 'required',
			'nama_pelanggan' => 'required',
			'keterangan_uji' => 'required',
			'jml_sample' => 'integer|min:1',
			'total_bayar' => 'integer|min:0',
			'tanggal_order' => 'required|date_format:d-m-Y',
			'tanggal_selesai' => 'nullable|date_format:d-m-Y',
			'tanggal_bayar' => 'required|date_format:d-m-Y',
			'tanggal_pengesahan' => 'nullable|date_format:d-m-Y',
			'kode_negara' => 'required|integer|exists:tbl_negara,ID',
			'kode_provinsi' => 'required|integer|exists:tbl_provinsi,kode_provinsi',
			'kode_kabupaten' => 'required|integer|exists:tbl_kabupaten,kode_kabupaten',
			'jenis_pelanggan' => 'required|in:INDUSTRI,NON-INDUSTRI'
		];

		$tanggal_pengesahan = $request->tanggal_pengesahan;
		if ($tanggal_pengesahan == '' || $tanggal_pengesahan == null) {
			$tanggal_pengesahan = $request->tanggal_bayar;
		}else{
			$tanggal_pengesahan = $request->tanggal_pengesahan;
		}
		$validator = Validator::make($request->all(), $rules);
		if ($validator->fails()) {

			// Mail::send('mail.validator_api', ['salah' => $validator->errors()->first()] , function($pesan) use($user){
			// 		$pesan->to($user->email,$user->email)->subject('VALIDATOR API');
			// 		$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
			// });
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
					'note' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'PRODUSEN BAHAN ACUAN'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Error No Order: ' . $request->no_order . ' '. $validator->errors()->first());
			return response()->json([
				'status' => 400,
				'message' => $validator->errors()->first()
			], 422);
		}

		$cek = DB::table('rpt_uji_kalibrasi')
			->select(DB::raw('count(id_pengajuan) as jml'))
			->where('no_berita_acara', $request->no_order)
			->where('id_satker', $id)
			->where('kode_uji', '17')
			->first();

		if ($cek->jml == 0) {
			$insert = new ApiModel;
			$insert->no_berita_acara = $request->no_order;
			$insert->nama_pelanggan = $request->nama_pelanggan;
			$insert->jenis_pelanggan = $request->jenis_pelanggan;
			$insert->id_satker = $id;
			$insert->tanggal = date('Y-m-d', strtotime($request->tanggal_order));
			$insert->tanggal_selesai = date('Y-m-d', strtotime($request->tanggal_selesai));
			$insert->merek_sample = $request->keterangan_uji;
			$insert->ket_pengujian = $request->keterangan_lainnya;
			$insert->uraian_pengujian = $request->uraian;
			$insert->total_bayar = $request->total_bayar;
			$insert->jml_sample = $request->jml_sample ?? 0;
			$insert->kode_uji = "17";
			$insert->st = "1";
			$insert->created_by = $user_id;
			$insert->tanggal_bayar = date('Y-m-d', strtotime($request->tanggal_bayar));
			$insert->tanggal_pengesahan = date('Y-m-d', strtotime($tanggal_pengesahan));
			$insert->kode_negara = $request->kode_negara;
			$insert->kode_provinsi = $request->kode_provinsi;
			$insert->kode_kabupaten = $request->kode_kabupaten;
			$insert->save();

			if ($insert->exists) {
				$message = 'PRODUSEN BAHAN ACUAN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Tambahkan';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'PRODUSEN BAHAN ACUAN'
				]);
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di tambah',
				], 200);
			} else {
				$message = 'PRODUSEN BAHAN ACUAN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Tambahkan';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'PRODUSEN BAHAN ACUAN'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di tambah',
				], 400);
			}

		} else {
			$tes = DB::table('rpt_uji_kalibrasi')
				->where('no_berita_acara', $request->no_order)
				->where('id_satker', $id)
				->where('kode_uji', '17')
				->update(
					array(
						'updated_by' => $user_id,
						'nama_pelanggan' => $request->nama_pelanggan,
						'tanggal_pengesahan' => date('Y-m-d', strtotime($tanggal_pengesahan)),
						'tanggal_bayar' => date('Y-m-d', strtotime($request->tanggal_bayar)),
						'jenis_pelanggan' => $request->jenis_pelanggan,
						'tanggal' => date('Y-m-d', strtotime($request->tanggal_order)),
						'tanggal_selesai' => date('Y-m-d', strtotime($request->tanggal_selesai)),
						'merek_sample' => $request->keterangan_uji,
						'ket_pengujian' => $request->keterangan_lainnya,
						'uraian_pengujian' => $request->uraian,
						'total_bayar' => $request->total_bayar,
						'jml_sample' => $request->jml_sample ?? 0,
						'kode_negara' => $request->kode_negara,
						'kode_provinsi' => $request->kode_provinsi,
						'kode_kabupaten' => $request->kode_kabupaten,
						'status_dashboard' => 0,
						'updated_at2' => $tgl
					)
				);

			if ($tes >= 1) {
				$message = 'PRODUSEN BAHAN ACUAN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'PRODUSEN BAHAN ACUAN'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di ubah',
				], 200);

			} else {
				$message = 'PRODUSEN BAHAN ACUAN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'PRODUSEN BAHAN ACUAN'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di ubah',
				], 400);
			}

		}
	}

	public function post_nonaktif_pba2($id = 0, Request $request)
	{
		$id = base64_decode($id);
		$tgl = date('Y-m-d H:i:s');
		$input = $request->all();
		$user_id = Auth::user()->id;

		$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
		if ($cek_satker == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Satker Tidak Ditemukan',
					'note' => 'Satker Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'PRODUSEN BAHAN ACUAN'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'Satker Tidak Ditemukan'
			], 404);
		}

		$user = DB::table('users')->where('id', $user_id)->first();
		if ($user == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'User Tidak Ditemukan',
					'note' => 'User Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'PRODUSEN BAHAN ACUAN'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'User Tidak Ditemukan'
			], 404);
		}
		$token = Str::random(64);

		$cek = DB::table('rpt_uji_kalibrasi')
			->select(DB::raw('count(id_pengajuan) as jml'))
			->where('no_berita_acara', $request->no_order)
			->where('id_satker', $id)
			->where('kode_uji', '17')
			->first();

		if ($cek->jml == 0) {

		} else {
			$tes = DB::table('rpt_uji_kalibrasi')
				->where('no_berita_acara', $request->no_order)
				->where('id_satker', $id)
				->where('kode_uji', '17')
				->update(array('updated_by' => $user_id, 'status' => 1, 'status_dashboard' => 0, 'updated_at2' => $tgl));

			if ($tes >= 1) {
				$message = 'Non Aktif PRODUSEN BAHAN ACUAN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'PRODUSEN BAHAN ACUAN'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di ubah',
				], 200);

			} else {
				$message = 'Non Aktif PRODUSEN BAHAN ACUAN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'PRODUSEN BAHAN ACUAN'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di ubah',
				], 400);
			}

		}
	}

	// public function post_smutu2($id = 0, Request $request)
	// {

	// 	$id = base64_decode($id);
	// 	$tgl = date('Y-m-d H:i:s');
	// 	$input = $request->all();
	// 	$user_id = Auth::user()->id;

	// 	$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
	// 	if ($cek_satker == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'Satker Tidak Ditemukan',
	// 				'note' => 'Satker Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'Satker Tidak Ditemukan'
	// 		], 404);
	// 	}

	// 	$user = DB::table('users')->where('id', $user_id)->first();
	// 	if ($user == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'User Tidak Ditemukan',
	// 				'note' => 'User Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'User Tidak Ditemukan'
	// 		], 404);
	// 	}
	// 	$token = Str::random(64);

	// 	$rules = [
	// 		'no_order' => 'required',
	// 		'nama_pelanggan' => 'required',
	// 		'keterangan_sertifikasi' => 'required',
	// 		'jml_sertifikat' => 'required|integer|min:0',
	// 		'jml_sample' => 'integer|min:1',
	// 		'total_bayar' => 'integer|min:0',
	// 		'tanggal_order' => 'required|date_format:d-m-Y',
	// 		'tanggal_selesai' => 'nullable|date_format:d-m-Y',
	// 		'tanggal_bayar' => 'required|date_format:d-m-Y',
	// 		'tanggal_pengesahan' => 'nullable|date_format:d-m-Y'
	// 	];

	// 	$tanggal_pengesahan = $request->tanggal_pengesahan;
		// if ($tanggal_pengesahan == '' || $tanggal_pengesahan == null) {
		// 	$tanggal_pengesahan = $request->tanggal_bayar;
		// }else{
		// 	$tanggal_pengesahan = $request->tanggal_pengesahan;
		// }
		// $validator = Validator::make($request->all(), $rules);
	// 	if ($validator->fails()) {

	// 		// Mail::send('mail.validator_api', ['salah' => $validator->errors()->first()] , function($pesan) use($user){
	// 		// 		$pesan->to($user->email,$user->email)->subject('VALIDATOR API');
	// 		// 		$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 		// });

	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
	// 				'note' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Error No Order: ' . $request->no_order . ' '. $validator->errors()->first());
	// 		return response()->json([
	// 			'status' => 400,
	// 			'message' => $validator->errors()->first()
	// 		], 422);
	// 	}

	// 	$cek = DB::table('rpt_uji_kalibrasi')
	// 		->select(DB::raw('count(id_pengajuan) as jml'))
	// 		->where('no_berita_acara', $request->no_order)
	// 		->where('id_satker', $id)
	// 		->where('kode_uji', '18')
	// 		->first();

	// 	if ($cek->jml == 0) {
	// 		$insert = new ApiModel;
	// 		$insert->no_berita_acara = $request->no_order;
	// 		$insert->nama_pelanggan = $request->nama_pelanggan;
	// 		$insert->jenis_pelanggan = $request->jenis_pelanggan;
	// 		$insert->jenis_sertifikasi = $request->jenis_sertifikasi;
	// 		$insert->id_satker = $id;
	// 		$insert->tanggal = date('Y-m-d', strtotime($request->tanggal_order));
	// 		$insert->tanggal_selesai = date('Y-m-d', strtotime($request->tanggal_selesai));
	// 		$insert->merek_sample = $request->keterangan_sertifikasi;
	// 		$insert->ket_pengujian = $request->uraian_sertifikasi;
	// 		$insert->uraian_pengujian = $request->keterangan_lainnya;
	// 		$insert->total_bayar = $request->total_bayar;
	// 		$insert->jml_sample = $request->jml_sertifikat;
	// 		$insert->kode_uji = "18";
	// 		$insert->st = "1";
	// 		$insert->created_by = $user_id;
	// 		$insert->tanggal_bayar = date('Y-m-d', strtotime($request->tanggal_bayar));
	// 		$insert->tanggal_pengesahan = date('Y-m-d', strtotime($tanggal_pengesahan));
	// 		$insert->save();

	// 		if ($insert->exists) {
	// 			$message = 'PELATIHAN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Tambahkan';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Success',
	// 				'category' => 'API',
	// 				'module' => 'PELATIHAN'
	// 			]);
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			return response([
	// 				'status' => true,
	// 				'message' => 'Data berhasil di tambah',
	// 			], 200);
	// 		} else {
	// 			$message = 'PELATIHAN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Tambahkan';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'PELATIHAN'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
	// 			// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
	// 			// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 			// });
	// 			return response([
	// 				'status' => false,
	// 				'message' => 'Data gagal di tambah',
	// 			], 400);
	// 		}

	// 	} else {
	// 		$tes = DB::table('rpt_uji_kalibrasi')
	// 			->where('no_berita_acara', $request->no_order)
	// 			->where('id_satker', $id)
	// 			->where('kode_uji', '18')
	// 			->update(
	// 				array(
	// 					'updated_by' => $user_id,
	// 					'nama_pelanggan' => $request->nama_pelanggan
	// 					,
	// 					'jenis_pelanggan' => $request->jenis_pelanggan,
	// 					'tanggal' => date('Y-m-d', strtotime($request->tanggal_order)),
	// 					'tanggal_selesai' => date('Y-m-d', strtotime($request->tanggal_selesai)),
	// 					'merek_sample' => $request->keterangan_sertifikasi,
	// 					'ket_pengujian' => $request->uraian_sertifikasi,
	// 					'uraian_pengujian' => $request->keterangan_lainnya,
	// 					'jenis_sertifikasi' => $request->jenis_sertifikasi,
	// 					'total_bayar' => $request->total_bayar,
	// 					'jml_sample' => $request->jml_sertifikat,
	// 					'updated_at2' => $tgl
	// 				)
	// 			);

	// 		if ($tes >= 1) {
	// 			$message = 'Verifikasi dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Success',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			return response([
	// 				'status' => true,
	// 				'message' => 'Data berhasil di ubah',
	// 			], 200);

	// 		} else {
	// 			$message = 'Verifikasi dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
	// 			// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
	// 			// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 			// });
	// 			return response([
	// 				'status' => false,
	// 				'message' => 'Data gagal di ubah',
	// 			], 400);
	// 		}

	// 	}
	// }

	// public function post_nonaktif_smutu2($id = 0, Request $request)
	// {
	// 	$id = base64_decode($id);
	// 	$tgl = date('Y-m-d H:i:s');
	// 	$input = $request->all();
	// 	$user_id = Auth::user()->id;

	// 	$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
	// 	if ($cek_satker == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'Satker Tidak Ditemukan',
	// 				'note' => 'Satker Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'Satker Tidak Ditemukan'
	// 		], 404);
	// 	}

	// 	$user = DB::table('users')->where('id', $user_id)->first();
	// 	if ($user == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'User Tidak Ditemukan',
	// 				'note' => 'User Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'User Tidak Ditemukan'
	// 		], 404);
	// 	}
	// 	$token = Str::random(64);

	// 	$cek = DB::table('rpt_uji_kalibrasi')
	// 		->select(DB::raw('count(id_pengajuan) as jml'))
	// 		->where('no_berita_acara', $request->no_order)
	// 		->where('id_satker', $id)
	// 		->where('kode_uji', '18')
	// 		->first();

	// 	if ($cek->jml == 0) {

	// 	} else {
	// 		$tes = DB::table('rpt_uji_kalibrasi')
	// 			->where('no_berita_acara', $request->no_order)
	// 			->where('id_satker', $id)
	// 			->where('kode_uji', '18')
	// 			->update(array('updated_by' => $user_id, 'status' => 1, 'status_dashboard' => 0, 'updated_at2' => $tgl));

	// 		if ($tes >= 1) {
	// 			$message = 'Verifikasi dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Success',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			return response([
	// 				'status' => true,
	// 				'message' => 'Data berhasil di ubah',
	// 			], 200);

	// 		} else {
	// 			$message = 'Verifikasi dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
	// 			// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
	// 			// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 			// });
	// 			return response([
	// 				'status' => false,
	// 				'message' => 'Data gagal di ubah',
	// 			], 400);
	// 		}

	// 	}
	// }

	// public function post_shijau2($id = 0, Request $request)
	// {

	// 	$id = base64_decode($id);
	// 	$tgl = date('Y-m-d H:i:s');
	// 	$input = $request->all();
	// 	$user_id = Auth::user()->id;

	// 	$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
	// 	if ($cek_satker == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'Satker Tidak Ditemukan',
	// 				'note' => 'Satker Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'Satker Tidak Ditemukan'
	// 		], 404);
	// 	}

	// 	$user = DB::table('users')->where('id', $user_id)->first();
	// 	if ($user == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'User Tidak Ditemukan',
	// 				'note' => 'User Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'User Tidak Ditemukan'
	// 		], 404);
	// 	}
	// 	$token = Str::random(64);

	// 	$rules = [
	// 		'no_order' => 'required',
	// 		'nama_pelanggan' => 'required',
	// 		'keterangan_sertifikasi' => 'required',
	// 		'jml_sertifikat' => 'required|integer|min:0',

			// 'jml_sample' => 'integer|min:1',
	// 		'total_bayar' => 'integer|min:0',
	// 		'tanggal_order' => 'required|date_format:d-m-Y',
	// 		'tanggal_selesai' => 'nullable|date_format:d-m-Y',
	// 		'tanggal_bayar' => 'required|date_format:d-m-Y',
	// 		'tanggal_pengesahan' => 'nullable|date_format:d-m-Y'
	// 	];

	// 	$tanggal_pengesahan = $request->tanggal_pengesahan;
		// if ($tanggal_pengesahan == '' || $tanggal_pengesahan == null) {
		// 	$tanggal_pengesahan = $request->tanggal_bayar;
		// }else{
		// 	$tanggal_pengesahan = $request->tanggal_pengesahan;
		// }
		// $validator = Validator::make($request->all(), $rules);
	// 	if ($validator->fails()) {

	// 		// Mail::send('mail.validator_api', ['salah' => $validator->errors()->first()] , function($pesan) use($user){
	// 		// 		$pesan->to($user->email,$user->email)->subject('VALIDATOR API');
	// 		// 		$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 		// });
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
	// 				'note' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Error No Order: ' . $request->no_order . ' '. $validator->errors()->first());

	// 		return response()->json([
	// 			'status' => 400,
	// 			'message' => $validator->errors()->first()
	// 		], 422);
	// 	}

	// 	$cek = DB::table('rpt_uji_kalibrasi')
	// 		->select(DB::raw('count(id_pengajuan) as jml'))
	// 		->where('no_berita_acara', $request->no_order)
	// 		->where('id_satker', $id)
	// 		->where('kode_uji', '19')
	// 		->first();

	// 	if ($cek->jml == 0) {
	// 		$insert = new ApiModel;
	// 		$insert->no_berita_acara = $request->no_order;
	// 		$insert->nama_pelanggan = $request->nama_pelanggan;
	// 		$insert->jenis_pelanggan = $request->jenis_pelanggan;
	// 		$insert->jenis_sertifikasi = $request->jenis_sertifikasi;
	// 		$insert->id_satker = $id;
	// 		$insert->tanggal = date('Y-m-d', strtotime($request->tanggal_order));
	// 		$insert->tanggal_selesai = date('Y-m-d', strtotime($request->tanggal_selesai));
	// 		$insert->merek_sample = $request->keterangan_sertifikasi;
	// 		$insert->ket_pengujian = $request->uraian_sertifikasi;
	// 		$insert->uraian_pengujian = $request->keterangan_lainnya;
	// 		$insert->total_bayar = $request->total_bayar;
	// 		$insert->jml_sample = $request->jml_sertifikat;
	// 		$insert->kode_uji = "19";
	// 		$insert->st = "1";
	// 		$insert->created_by = $user_id;
	// 		$insert->tanggal_bayar = date('Y-m-d', strtotime($request->tanggal_bayar));
	// 		$insert->tanggal_pengesahan = date('Y-m-d', strtotime($tanggal_pengesahan));
	// 		$insert->save();

	// 		if ($insert->exists) {
	// 			$message = 'PELATIHAN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Tambahkan';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Success',
	// 				'category' => 'API',
	// 				'module' => 'PELATIHAN'
	// 			]);
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			return response([
	// 				'status' => true,
	// 				'message' => 'Data berhasil di tambah',
	// 			], 200);
	// 		} else {
	// 			$message = 'PELATIHAN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Tambahkan';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'PELATIHAN'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
	// 			// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
	// 			// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 			// });
	// 			return response([
	// 				'status' => false,
	// 				'message' => 'Data gagal di tambah',
	// 			], 400);
	// 		}

	// 	} else {
	// 		$tes = DB::table('rpt_uji_kalibrasi')
	// 			->where('no_berita_acara', $request->no_order)
	// 			->where('id_satker', $id)
	// 			->where('kode_uji', '19')
	// 			->update(
	// 				array(
	// 					'updated_by' => $user_id,
	// 					'nama_pelanggan' => $request->nama_pelanggan
	// 					,
	// 					'jenis_pelanggan' => $request->jenis_pelanggan,
	// 					'tanggal' => date('Y-m-d', strtotime($request->tanggal_order)),
	// 					'tanggal_selesai' => date('Y-m-d', strtotime($request->tanggal_selesai)),
	// 					'merek_sample' => $request->keterangan_sertifikasi,
	// 					'ket_pengujian' => $request->uraian_sertifikasi,
	// 					'uraian_pengujian' => $request->keterangan_lainnya,
	// 					'jenis_sertifikasi' => $request->jenis_sertifikasi,
	// 					'total_bayar' => $request->total_bayar,
	// 					'jml_sample' => $request->jml_sertifikat,
	// 					'updated_at2' => $tgl
	// 				)
	// 			);

	// 		if ($tes >= 1) {
	// 			$message = 'Verifikasi dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Success',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			return response([
	// 				'status' => true,
	// 				'message' => 'Data berhasil di ubah',
	// 			], 200);

	// 		} else {
	// 			$message = 'Verifikasi dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
	// 			// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
	// 			// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 			// });
	// 			return response([
	// 				'status' => false,
	// 				'message' => 'Data gagal di ubah',
	// 			], 400);
	// 		}

	// 	}
	// }

	// public function post_nonaktif_shijau2($id = 0, Request $request)
	// {
	// 	$id = base64_decode($id);
	// 	$tgl = date('Y-m-d H:i:s');
	// 	$input = $request->all();
	// 	$user_id = Auth::user()->id;

	// 	$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
	// 	if ($cek_satker == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'Satker Tidak Ditemukan',
	// 				'note' => 'Satker Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'Satker Tidak Ditemukan'
	// 		], 404);
	// 	}

	// 	$user = DB::table('users')->where('id', $user_id)->first();
	// 	if ($user == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'User Tidak Ditemukan',
	// 				'note' => 'User Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'User Tidak Ditemukan'
	// 		], 404);
	// 	}
	// 	$token = Str::random(64);

	// 	$cek = DB::table('rpt_uji_kalibrasi')
	// 		->select(DB::raw('count(id_pengajuan) as jml'))
	// 		->where('no_berita_acara', $request->no_order)
	// 		->where('id_satker', $id)
	// 		->where('kode_uji', '19')
	// 		->first();

	// 	if ($cek->jml == 0) {

	// 	} else {
	// 		$tes = DB::table('rpt_uji_kalibrasi')
	// 			->where('no_berita_acara', $request->no_order)
	// 			->where('id_satker', $id)
	// 			->where('kode_uji', '19')
	// 			->update(array('updated_by' => $user_id, 'status' => 1, 'status_dashboard' => 0, 'updated_at2' => $tgl));

	// 		if ($tes >= 1) {
	// 			$message = 'Verifikasi dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Success',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			return response([
	// 				'status' => true,
	// 				'message' => 'Data berhasil di ubah',
	// 			], 200);

	// 		} else {
	// 			$message = 'Verifikasi dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
	// 			// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
	// 			// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 			// });
	// 			return response([
	// 				'status' => false,
	// 				'message' => 'Data gagal di ubah',
	// 			], 400);
	// 		}

	// 	}
	// }

	// public function post_sprofesi2($id = 0, Request $request)
	// {

	// 	$id = base64_decode($id);
	// 	$tgl = date('Y-m-d H:i:s');
	// 	$input = $request->all();
	// 	$user_id = Auth::user()->id;

	// 	$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
	// 	if ($cek_satker == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'Satker Tidak Ditemukan',
	// 				'note' => 'Satker Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'Satker Tidak Ditemukan'
	// 		], 404);
	// 	}

	// 	$user = DB::table('users')->where('id', $user_id)->first();
	// 	if ($user == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'User Tidak Ditemukan',
	// 				'note' => 'User Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'User Tidak Ditemukan'
	// 		], 404);
	// 	}
	// 	$token = Str::random(64);

	// 	$rules = [
	// 		'no_order' => 'required',
	// 		'nama_pelanggan' => 'required',
	// 		'keterangan_sertifikasi' => 'required',
	// 		'jml_sertifikat' => 'required|integer|min:0',

			// 'jml_sample' => 'integer|min:1',
	// 		'total_bayar' => 'integer|min:0',
	// 		'tanggal_order' => 'required|date_format:d-m-Y',
	// 		'tanggal_selesai' => 'nullable|date_format:d-m-Y',
	// 		'tanggal_bayar' => 'required|date_format:d-m-Y',
	// 		'tanggal_pengesahan' => 'nullable|date_format:d-m-Y'
	// 	];

	// 	$tanggal_pengesahan = $request->tanggal_pengesahan;
		// if ($tanggal_pengesahan == '' || $tanggal_pengesahan == null) {
		// 	$tanggal_pengesahan = $request->tanggal_bayar;
		// }else{
		// 	$tanggal_pengesahan = $request->tanggal_pengesahan;
		// }
		// $validator = Validator::make($request->all(), $rules);
	// 	if ($validator->fails()) {

	// 		// Mail::send('mail.validator_api', ['salah' => $validator->errors()->first()] , function($pesan) use($user){
	// 		// 		$pesan->to($user->email,$user->email)->subject('VALIDATOR API');
	// 		// 		$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 		// });
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
	// 				'note' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Error No Order: ' . $request->no_order . ' '. $validator->errors()->first());

	// 		return response()->json([
	// 			'status' => 400,
	// 			'message' => $validator->errors()->first()
	// 		], 422);
	// 	}

	// 	$cek = DB::table('rpt_uji_kalibrasi')
	// 		->select(DB::raw('count(id_pengajuan) as jml'))
	// 		->where('no_berita_acara', $request->no_order)
	// 		->where('id_satker', $id)
	// 		->where('kode_uji', '20')
	// 		->first();

	// 	if ($cek->jml == 0) {
	// 		$insert = new ApiModel;
	// 		$insert->no_berita_acara = $request->no_order;
	// 		$insert->nama_pelanggan = $request->nama_pelanggan;
	// 		$insert->jenis_pelanggan = $request->jenis_pelanggan;
	// 		$insert->jenis_sertifikasi = $request->jenis_sertifikasi;
	// 		$insert->id_satker = $id;
	// 		$insert->tanggal = date('Y-m-d', strtotime($request->tanggal_order));
	// 		$insert->tanggal_selesai = date('Y-m-d', strtotime($request->tanggal_selesai));
	// 		$insert->merek_sample = $request->keterangan_sertifikasi;
	// 		$insert->ket_pengujian = $request->uraian_sertifikasi;
	// 		$insert->uraian_pengujian = $request->keterangan_lainnya;
	// 		$insert->total_bayar = $request->total_bayar;
	// 		$insert->jml_sample = $request->jml_sertifikat;
	// 		$insert->kode_uji = "20";
	// 		$insert->st = "1";
	// 		$insert->created_by = $user_id;
	// 		$insert->tanggal_bayar = date('Y-m-d', strtotime($request->tanggal_bayar));
	// 		$insert->tanggal_pengesahan = date('Y-m-d', strtotime($tanggal_pengesahan));
	// 		$insert->save();

	// 		if ($insert->exists) {
	// 			$message = 'PELATIHAN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Tambahkan';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Success',
	// 				'category' => 'API',
	// 				'module' => 'PELATIHAN'
	// 			]);
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			return response([
	// 				'status' => true,
	// 				'message' => 'Data berhasil di tambah',
	// 			], 200);
	// 		} else {
	// 			$message = 'PELATIHAN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Tambahkan';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'PELATIHAN'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
	// 			// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
	// 			// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 			// });
	// 			return response([
	// 				'status' => false,
	// 				'message' => 'Data gagal di tambah',
	// 			], 400);
	// 		}

	// 	} else {
	// 		$tes = DB::table('rpt_uji_kalibrasi')
	// 			->where('no_berita_acara', $request->no_order)
	// 			->where('id_satker', $id)
	// 			->where('kode_uji', '20')
	// 			->update(
	// 				array(
	// 					'updated_by' => $user_id,
	// 					'nama_pelanggan' => $request->nama_pelanggan
	// 					,
	// 					'jenis_pelanggan' => $request->jenis_pelanggan,
	// 					'tanggal' => date('Y-m-d', strtotime($request->tanggal_order)),
	// 					'tanggal_selesai' => date('Y-m-d', strtotime($request->tanggal_selesai)),
	// 					'merek_sample' => $request->keterangan_sertifikasi,
	// 					'ket_pengujian' => $request->uraian_sertifikasi,
	// 					'uraian_pengujian' => $request->keterangan_lainnya,
	// 					'jenis_sertifikasi' => $request->jenis_sertifikasi,
	// 					'total_bayar' => $request->total_bayar,
	// 					'jml_sample' => $request->jml_sertifikat,
	// 					'updated_at2' => $tgl
	// 				)
	// 			);

	// 		if ($tes >= 1) {
	// 			$message = 'Verifikasi dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Success',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			return response([
	// 				'status' => true,
	// 				'message' => 'Data berhasil di ubah',
	// 			], 200);

	// 		} else {
	// 			$message = 'Verifikasi dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
	// 			// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
	// 			// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 			// });
	// 			return response([
	// 				'status' => false,
	// 				'message' => 'Data gagal di ubah',
	// 			], 400);
	// 		}

	// 	}
	// }

	// public function post_nonaktif_sprofesi2($id = 0, Request $request)
	// {
	// 	$id = base64_decode($id);
	// 	$tgl = date('Y-m-d H:i:s');
	// 	$input = $request->all();
	// 	$user_id = Auth::user()->id;

	// 	$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
	// 	if ($cek_satker == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'Satker Tidak Ditemukan',
	// 				'note' => 'Satker Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'Satker Tidak Ditemukan'
	// 		], 404);
	// 	}

	// 	$user = DB::table('users')->where('id', $user_id)->first();
	// 	if ($user == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'User Tidak Ditemukan',
	// 				'note' => 'User Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'User Tidak Ditemukan'
	// 		], 404);
	// 	}
	// 	$token = Str::random(64);

	// 	$cek = DB::table('rpt_uji_kalibrasi')
	// 		->select(DB::raw('count(id_pengajuan) as jml'))
	// 		->where('no_berita_acara', $request->no_order)
	// 		->where('id_satker', $id)
	// 		->where('kode_uji', '20')
	// 		->first();

	// 	if ($cek->jml == 0) {

	// 	} else {
	// 		$tes = DB::table('rpt_uji_kalibrasi')
	// 			->where('no_berita_acara', $request->no_order)
	// 			->where('id_satker', $id)
	// 			->where('kode_uji', '20')
	// 			->update(array('updated_by' => $user_id, 'status' => 1, 'status_dashboard' => 0, 'updated_at2' => $tgl));

	// 		if ($tes >= 1) {
	// 			$message = 'Verifikasi dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Success',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			return response([
	// 				'status' => true,
	// 				'message' => 'Data berhasil di ubah',
	// 			], 200);

	// 		} else {
	// 			$message = 'Verifikasi dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
	// 			// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
	// 			// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 			// });
	// 			return response([
	// 				'status' => false,
	// 				'message' => 'Data gagal di ubah',
	// 			], 400);
	// 		}

	// 	}
	// }

	// public function post_sekolabel2($id = 0, Request $request)
	// {

	// 	$id = base64_decode($id);
	// 	$tgl = date('Y-m-d H:i:s');
	// 	$input = $request->all();
	// 	$user_id = Auth::user()->id;

	// 	$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
	// 	if ($cek_satker == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'Satker Tidak Ditemukan',
	// 				'note' => 'Satker Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'Satker Tidak Ditemukan'
	// 		], 404);
	// 	}

	// 	$user = DB::table('users')->where('id', $user_id)->first();
	// 	if ($user == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'User Tidak Ditemukan',
	// 				'note' => 'User Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'User Tidak Ditemukan'
	// 		], 404);
	// 	}
	// 	$token = Str::random(64);

	// 	$rules = [
	// 		'no_order' => 'required',
	// 		'nama_pelanggan' => 'required',
	// 		'keterangan_sertifikasi' => 'required',
	// 		'jml_sertifikat' => 'required|integer|min:0',

			// 'jml_sample' => 'integer|min:1',
	// 		'total_bayar' => 'integer|min:0',
	// 		'tanggal_order' => 'required|date_format:d-m-Y',
	// 		'tanggal_selesai' => 'nullable|date_format:d-m-Y',
	// 		'tanggal_bayar' => 'required|date_format:d-m-Y',
	// 		'tanggal_pengesahan' => 'nullable|date_format:d-m-Y'
	// 	];

	// 	$tanggal_pengesahan = $request->tanggal_pengesahan;
		// if ($tanggal_pengesahan == '' || $tanggal_pengesahan == null) {
		// 	$tanggal_pengesahan = $request->tanggal_bayar;
		// }else{
		// 	$tanggal_pengesahan = $request->tanggal_pengesahan;
		// }
		// $validator = Validator::make($request->all(), $rules);
	// 	if ($validator->fails()) {

	// 		// Mail::send('mail.validator_api', ['salah' => $validator->errors()->first()] , function($pesan) use($user){
	// 		// 		$pesan->to($user->email,$user->email)->subject('VALIDATOR API');
	// 		// 		$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 		// });

	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
	// 				'note' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Error No Order: ' . $request->no_order . ' '. $validator->errors()->first());
	// 		return response()->json([
	// 			'status' => 400,
	// 			'message' => $validator->errors()->first()
	// 		], 422);
	// 	}

	// 	$cek = DB::table('rpt_uji_kalibrasi')
	// 		->select(DB::raw('count(id_pengajuan) as jml'))
	// 		->where('no_berita_acara', $request->no_order)
	// 		->where('id_satker', $id)
	// 		->where('kode_uji', '21')
	// 		->first();

	// 	if ($cek->jml == 0) {
	// 		$insert = new ApiModel;
	// 		$insert->no_berita_acara = $request->no_order;
	// 		$insert->nama_pelanggan = $request->nama_pelanggan;
	// 		$insert->jenis_pelanggan = $request->jenis_pelanggan;
	// 		$insert->jenis_sertifikasi = $request->jenis_sertifikasi;
	// 		$insert->id_satker = $id;
	// 		$insert->tanggal = date('Y-m-d', strtotime($request->tanggal_order));
	// 		$insert->tanggal_selesai = date('Y-m-d', strtotime($request->tanggal_selesai));
	// 		$insert->merek_sample = $request->keterangan_sertifikasi;
	// 		$insert->ket_pengujian = $request->uraian_sertifikasi;
	// 		$insert->uraian_pengujian = $request->keterangan_lainnya;
	// 		$insert->total_bayar = $request->total_bayar;
	// 		$insert->jml_sample = $request->jml_sertifikat;
	// 		$insert->kode_uji = "21";
	// 		$insert->st = "1";
	// 		$insert->created_by = $user_id;
	// 		$insert->tanggal_bayar = date('Y-m-d', strtotime($request->tanggal_bayar));
	// 		$insert->tanggal_pengesahan = date('Y-m-d', strtotime($tanggal_pengesahan));
	// 		$insert->save();

	// 		if ($insert->exists) {
	// 			$message = 'PELATIHAN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Tambahkan';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Success',
	// 				'category' => 'API',
	// 				'module' => 'PELATIHAN'
	// 			]);
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			return response([
	// 				'status' => true,
	// 				'message' => 'Data berhasil di tambah',
	// 			], 200);
	// 		} else {
	// 			$message = 'PELATIHAN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Tambahkan';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'PELATIHAN'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
	// 			// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
	// 			// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 			// });
	// 			return response([
	// 				'status' => false,
	// 				'message' => 'Data gagal di tambah',
	// 			], 400);
	// 		}

	// 	} else {
	// 		$tes = DB::table('rpt_uji_kalibrasi')
	// 			->where('no_berita_acara', $request->no_order)
	// 			->where('id_satker', $id)
	// 			->where('kode_uji', '21')
	// 			->update(
	// 				array(
	// 					'updated_by' => $user_id,
	// 					'nama_pelanggan' => $request->nama_pelanggan
	// 					,
	// 					'jenis_pelanggan' => $request->jenis_pelanggan,
	// 					'tanggal' => date('Y-m-d', strtotime($request->tanggal_order)),
	// 					'tanggal_selesai' => date('Y-m-d', strtotime($request->tanggal_selesai)),
	// 					'merek_sample' => $request->keterangan_sertifikasi,
	// 					'ket_pengujian' => $request->uraian_sertifikasi,
	// 					'uraian_pengujian' => $request->keterangan_lainnya,
	// 					'jenis_sertifikasi' => $request->jenis_sertifikasi,
	// 					'total_bayar' => $request->total_bayar,
	// 					'jml_sample' => $request->jml_sertifikat,
	// 					'updated_at2' => $tgl
	// 				)
	// 			);

	// 		if ($tes >= 1) {
	// 			$message = 'Verifikasi dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Success',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			return response([
	// 				'status' => true,
	// 				'message' => 'Data berhasil di ubah',
	// 			], 200);

	// 		} else {
	// 			$message = 'Verifikasi dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
	// 			// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
	// 			// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 			// });
	// 			return response([
	// 				'status' => false,
	// 				'message' => 'Data gagal di ubah',
	// 			], 400);
	// 		}

	// 	}
	// }

	// public function post_nonaktif_sekolabel2($id = 0, Request $request)
	// {
	// 	$id = base64_decode($id);
	// 	$tgl = date('Y-m-d H:i:s');
	// 	$input = $request->all();
	// 	$user_id = Auth::user()->id;

	// 	$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
	// 	if ($cek_satker == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'Satker Tidak Ditemukan',
	// 				'note' => 'Satker Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'Satker Tidak Ditemukan'
	// 		], 404);
	// 	}

	// 	$user = DB::table('users')->where('id', $user_id)->first();
	// 	if ($user == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'User Tidak Ditemukan',
	// 				'note' => 'User Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'User Tidak Ditemukan'
	// 		], 404);
	// 	}
	// 	$token = Str::random(64);

	// 	$cek = DB::table('rpt_uji_kalibrasi')
	// 		->select(DB::raw('count(id_pengajuan) as jml'))
	// 		->where('no_berita_acara', $request->no_order)
	// 		->where('id_satker', $id)
	// 		->where('kode_uji', '21')
	// 		->first();

	// 	if ($cek->jml == 0) {

	// 	} else {
	// 		$tes = DB::table('rpt_uji_kalibrasi')
	// 			->where('no_berita_acara', $request->no_order)
	// 			->where('id_satker', $id)
	// 			->where('kode_uji', '21')
	// 			->update(array('updated_by' => $user_id, 'status' => 1, 'status_dashboard' => 0, 'updated_at2' => $tgl));

	// 		if ($tes >= 1) {
	// 			$message = 'Verifikasi dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Success',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			return response([
	// 				'status' => true,
	// 				'message' => 'Data berhasil di ubah',
	// 			], 200);

	// 		} else {
	// 			$message = 'Verifikasi dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
	// 			// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
	// 			// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 			// });
	// 			return response([
	// 				'status' => false,
	// 				'message' => 'Data gagal di ubah',
	// 			], 400);
	// 		}

	// 	}
	// }

	// public function post_skem2($id = 0, Request $request)
	// {

	// 	$id = base64_decode($id);
	// 	$tgl = date('Y-m-d H:i:s');
	// 	$input = $request->all();
	// 	$user_id = Auth::user()->id;

	// 	$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
	// 	if ($cek_satker == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'Satker Tidak Ditemukan',
	// 				'note' => 'Satker Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'Satker Tidak Ditemukan'
	// 		], 404);
	// 	}

	// 	$user = DB::table('users')->where('id', $user_id)->first();
	// 	if ($user == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'User Tidak Ditemukan',
	// 				'note' => 'User Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'User Tidak Ditemukan'
	// 		], 404);
	// 	}
	// 	$token = Str::random(64);

	// 	$rules = [
	// 		'no_order' => 'required',
	// 		'nama_pelanggan' => 'required',
	// 		'keterangan_sertifikasi' => 'required',
	// 		'jml_sertifikat' => 'required|integer|min:0',

			// 'jml_sample' => 'integer|min:1',
	// 		'total_bayar' => 'integer|min:0',
	// 		'tanggal_order' => 'required|date_format:d-m-Y',
	// 		'tanggal_selesai' => 'nullable|date_format:d-m-Y',
	// 		'tanggal_bayar' => 'required|date_format:d-m-Y',
	// 		'tanggal_pengesahan' => 'nullable|date_format:d-m-Y'
	// 	];

	// 	$tanggal_pengesahan = $request->tanggal_pengesahan;
		// if ($tanggal_pengesahan == '' || $tanggal_pengesahan == null) {
		// 	$tanggal_pengesahan = $request->tanggal_bayar;
		// }else{
		// 	$tanggal_pengesahan = $request->tanggal_pengesahan;
		// }
		// $validator = Validator::make($request->all(), $rules);
	// 	if ($validator->fails()) {

	// 		// Mail::send('mail.validator_api', ['salah' => $validator->errors()->first()] , function($pesan) use($user){
	// 		// 		$pesan->to($user->email,$user->email)->subject('VALIDATOR API');
	// 		// 		$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 		// });

	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
	// 				'note' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Error No Order: ' . $request->no_order . ' '. $validator->errors()->first());
	// 		return response()->json([
	// 			'status' => 400,
	// 			'message' => $validator->errors()->first()
	// 		], 422);
	// 	}

	// 	$cek = DB::table('rpt_uji_kalibrasi')
	// 		->select(DB::raw('count(id_pengajuan) as jml'))
	// 		->where('no_berita_acara', $request->no_order)
	// 		->where('id_satker', $id)
	// 		->where('kode_uji', '22')
	// 		->first();

	// 	if ($cek->jml == 0) {
	// 		$insert = new ApiModel;
	// 		$insert->no_berita_acara = $request->no_order;
	// 		$insert->nama_pelanggan = $request->nama_pelanggan;
	// 		$insert->jenis_pelanggan = $request->jenis_pelanggan;
	// 		$insert->jenis_sertifikasi = $request->jenis_sertifikasi;
	// 		$insert->id_satker = $id;
	// 		$insert->tanggal = date('Y-m-d', strtotime($request->tanggal_order));
	// 		$insert->tanggal_selesai = date('Y-m-d', strtotime($request->tanggal_selesai));
	// 		$insert->merek_sample = $request->keterangan_sertifikasi;
	// 		$insert->ket_pengujian = $request->uraian_sertifikasi;
	// 		$insert->uraian_pengujian = $request->keterangan_lainnya;
	// 		$insert->total_bayar = $request->total_bayar;
	// 		$insert->jml_sample = $request->jml_sertifikat;
	// 		$insert->kode_uji = "22";
	// 		$insert->st = "1";
	// 		$insert->created_by = $user_id;
	// 		$insert->tanggal_bayar = date('Y-m-d', strtotime($request->tanggal_bayar));
	// 		$insert->tanggal_pengesahan = date('Y-m-d', strtotime($tanggal_pengesahan));
	// 		$insert->save();

	// 		if ($insert->exists) {
	// 			$message = 'PELATIHAN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Tambahkan';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Success',
	// 				'category' => 'API',
	// 				'module' => 'PELATIHAN'
	// 			]);
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			return response([
	// 				'status' => true,
	// 				'message' => 'Data berhasil di tambah',
	// 			], 200);
	// 		} else {
	// 			$message = 'PELATIHAN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Tambahkan';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'PELATIHAN'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
	// 			// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
	// 			// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 			// });
	// 			return response([
	// 				'status' => false,
	// 				'message' => 'Data gagal di tambah',
	// 			], 400);
	// 		}

	// 	} else {
	// 		$tes = DB::table('rpt_uji_kalibrasi')
	// 			->where('no_berita_acara', $request->no_order)
	// 			->where('id_satker', $id)
	// 			->where('kode_uji', '22')
	// 			->update(
	// 				array(
	// 					'updated_by' => $user_id,
	// 					'nama_pelanggan' => $request->nama_pelanggan
	// 					,
	// 					'jenis_pelanggan' => $request->jenis_pelanggan,
	// 					'tanggal' => date('Y-m-d', strtotime($request->tanggal_order)),
	// 					'tanggal_selesai' => date('Y-m-d', strtotime($request->tanggal_selesai)),
	// 					'merek_sample' => $request->keterangan_sertifikasi,
	// 					'ket_pengujian' => $request->uraian_sertifikasi,
	// 					'uraian_pengujian' => $request->keterangan_lainnya,
	// 					'jenis_sertifikasi' => $request->jenis_sertifikasi,
	// 					'total_bayar' => $request->total_bayar,
	// 					'jml_sample' => $request->jml_sertifikat,
	// 					'updated_at2' => $tgl
	// 				)
	// 			);

	// 		if ($tes >= 1) {
	// 			$message = 'Verifikasi dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Success',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			return response([
	// 				'status' => true,
	// 				'message' => 'Data berhasil di ubah',
	// 			], 200);

	// 		} else {
	// 			$message = 'Verifikasi dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
	// 			// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
	// 			// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 			// });
	// 			return response([
	// 				'status' => false,
	// 				'message' => 'Data gagal di ubah',
	// 			], 400);
	// 		}

	// 	}
	// }

	// public function post_nonaktif_skem2($id = 0, Request $request)
	// {
	// 	$id = base64_decode($id);
	// 	$tgl = date('Y-m-d H:i:s');
	// 	$input = $request->all();
	// 	$user_id = Auth::user()->id;

	// 	$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
	// 	if ($cek_satker == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'Satker Tidak Ditemukan',
	// 				'note' => 'Satker Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'Satker Tidak Ditemukan'
	// 		], 404);
	// 	}

	// 	$user = DB::table('users')->where('id', $user_id)->first();
	// 	if ($user == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'User Tidak Ditemukan',
	// 				'note' => 'User Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'User Tidak Ditemukan'
	// 		], 404);
	// 	}
	// 	$token = Str::random(64);

	// 	$cek = DB::table('rpt_uji_kalibrasi')
	// 		->select(DB::raw('count(id_pengajuan) as jml'))
	// 		->where('no_berita_acara', $request->no_order)
	// 		->where('id_satker', $id)
	// 		->where('kode_uji', '22')
	// 		->first();

	// 	if ($cek->jml == 0) {

	// 	} else {
	// 		$tes = DB::table('rpt_uji_kalibrasi')
	// 			->where('no_berita_acara', $request->no_order)
	// 			->where('id_satker', $id)
	// 			->where('kode_uji', '22')
	// 			->update(array('updated_by' => $user_id, 'status' => 1, 'status_dashboard' => 0, 'updated_at2' => $tgl));

	// 		if ($tes >= 1) {
	// 			$message = 'Verifikasi dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Success',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			return response([
	// 				'status' => true,
	// 				'message' => 'Data berhasil di ubah',
	// 			], 200);

	// 		} else {
	// 			$message = 'Verifikasi dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
	// 			// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
	// 			// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 			// });
	// 			return response([
	// 				'status' => false,
	// 				'message' => 'Data gagal di ubah',
	// 			], 400);
	// 		}

	// 	}
	// }

	// public function post_shaccp2($id = 0, Request $request)
	// {

	// 	$id = base64_decode($id);
	// 	$tgl = date('Y-m-d H:i:s');
	// 	$input = $request->all();
	// 	$user_id = Auth::user()->id;

	// 	$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
	// 	if ($cek_satker == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'Satker Tidak Ditemukan',
	// 				'note' => 'Satker Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'Satker Tidak Ditemukan'
	// 		], 404);
	// 	}

	// 	$user = DB::table('users')->where('id', $user_id)->first();
	// 	if ($user == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'User Tidak Ditemukan',
	// 				'note' => 'User Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'User Tidak Ditemukan'
	// 		], 404);
	// 	}
	// 	$token = Str::random(64);

	// 	$rules = [
	// 		'no_order' => 'required',
	// 		'nama_pelanggan' => 'required',
	// 		'keterangan_sertifikasi' => 'required',
	// 		'jml_sertifikat' => 'required|integer|min:0',

			// 'jml_sample' => 'integer|min:1',
	// 		'total_bayar' => 'integer|min:0',
	// 		'tanggal_order' => 'required|date_format:d-m-Y',
	// 		'tanggal_selesai' => 'nullable|date_format:d-m-Y',
	// 		'tanggal_bayar' => 'required|date_format:d-m-Y',
	// 		'tanggal_pengesahan' => 'nullable|date_format:d-m-Y'
	// 	];

	// 	$tanggal_pengesahan = $request->tanggal_pengesahan;
		// if ($tanggal_pengesahan == '' || $tanggal_pengesahan == null) {
		// 	$tanggal_pengesahan = $request->tanggal_bayar;
		// }else{
		// 	$tanggal_pengesahan = $request->tanggal_pengesahan;
		// }
		// $validator = Validator::make($request->all(), $rules);
	// 	if ($validator->fails()) {

	// 		// Mail::send('mail.validator_api', ['salah' => $validator->errors()->first()] , function($pesan) use($user){
	// 		// 		$pesan->to($user->email,$user->email)->subject('VALIDATOR API');
	// 		// 		$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 		// });
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
	// 				'note' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Error No Order: ' . $request->no_order . ' '. $validator->errors()->first());

	// 		return response()->json([
	// 			'status' => 400,
	// 			'message' => $validator->errors()->first()
	// 		], 422);
	// 	}

	// 	$cek = DB::table('rpt_uji_kalibrasi')
	// 		->select(DB::raw('count(id_pengajuan) as jml'))
	// 		->where('no_berita_acara', $request->no_order)
	// 		->where('id_satker', $id)
	// 		->where('kode_uji', '23')
	// 		->first();

	// 	if ($cek->jml == 0) {
	// 		$insert = new ApiModel;
	// 		$insert->no_berita_acara = $request->no_order;
	// 		$insert->nama_pelanggan = $request->nama_pelanggan;
	// 		$insert->jenis_pelanggan = $request->jenis_pelanggan;
	// 		$insert->jenis_sertifikasi = $request->jenis_sertifikasi;
	// 		$insert->id_satker = $id;
	// 		$insert->tanggal = date('Y-m-d', strtotime($request->tanggal_order));
	// 		$insert->tanggal_selesai = date('Y-m-d', strtotime($request->tanggal_selesai));
	// 		$insert->merek_sample = $request->keterangan_sertifikasi;
	// 		$insert->ket_pengujian = $request->uraian_sertifikasi;
	// 		$insert->uraian_pengujian = $request->keterangan_lainnya;
	// 		$insert->total_bayar = $request->total_bayar;
	// 		$insert->jml_sample = $request->jml_sertifikat;
	// 		$insert->kode_uji = "23";
	// 		$insert->st = "1";
	// 		$insert->created_by = $user_id;
	// 		$insert->tanggal_bayar = date('Y-m-d', strtotime($request->tanggal_bayar));
	// 		$insert->tanggal_pengesahan = date('Y-m-d', strtotime($tanggal_pengesahan));
	// 		$insert->save();

	// 		if ($insert->exists) {
	// 			$message = 'PELATIHAN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Tambahkan';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Success',
	// 				'category' => 'API',
	// 				'module' => 'PELATIHAN'
	// 			]);
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			return response([
	// 				'status' => true,
	// 				'message' => 'Data berhasil di tambah',
	// 			], 200);
	// 		} else {
	// 			$message = 'PELATIHAN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Tambahkan';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'PELATIHAN'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
	// 			// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
	// 			// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 			// });
	// 			return response([
	// 				'status' => false,
	// 				'message' => 'Data gagal di tambah',
	// 			], 400);
	// 		}

	// 	} else {
	// 		$tes = DB::table('rpt_uji_kalibrasi')
	// 			->where('no_berita_acara', $request->no_order)
	// 			->where('id_satker', $id)
	// 			->where('kode_uji', '23')
	// 			->update(
	// 				array(
	// 					'updated_by' => $user_id,
	// 					'nama_pelanggan' => $request->nama_pelanggan
	// 					,
	// 					'jenis_pelanggan' => $request->jenis_pelanggan,
	// 					'tanggal' => date('Y-m-d', strtotime($request->tanggal_order)),
	// 					'tanggal_selesai' => date('Y-m-d', strtotime($request->tanggal_selesai)),
	// 					'merek_sample' => $request->keterangan_sertifikasi,
	// 					'ket_pengujian' => $request->uraian_sertifikasi,
	// 					'uraian_pengujian' => $request->keterangan_lainnya,
	// 					'jenis_sertifikasi' => $request->jenis_sertifikasi,
	// 					'total_bayar' => $request->total_bayar,
	// 					'jml_sample' => $request->jml_sertifikat,
	// 					'updated_at2' => $tgl
	// 				)
	// 			);

	// 		if ($tes >= 1) {
	// 			$message = 'Verifikasi dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Success',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			return response([
	// 				'status' => true,
	// 				'message' => 'Data berhasil di ubah',
	// 			], 200);

	// 		} else {
	// 			$message = 'Verifikasi dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
	// 			// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
	// 			// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 			// });
	// 			return response([
	// 				'status' => false,
	// 				'message' => 'Data gagal di ubah',
	// 			], 400);
	// 		}

	// 	}
	// }

	// public function post_nonaktif_shaccp2($id = 0, Request $request)
	// {
	// 	$id = base64_decode($id);
	// 	$tgl = date('Y-m-d H:i:s');
	// 	$input = $request->all();
	// 	$user_id = Auth::user()->id;

	// 	$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
	// 	if ($cek_satker == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'Satker Tidak Ditemukan',
	// 				'note' => 'Satker Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'Satker Tidak Ditemukan'
	// 		], 404);
	// 	}

	// 	$user = DB::table('users')->where('id', $user_id)->first();
	// 	if ($user == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'User Tidak Ditemukan',
	// 				'note' => 'User Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'User Tidak Ditemukan'
	// 		], 404);
	// 	}
	// 	$token = Str::random(64);

	// 	$cek = DB::table('rpt_uji_kalibrasi')
	// 		->select(DB::raw('count(id_pengajuan) as jml'))
	// 		->where('no_berita_acara', $request->no_order)
	// 		->where('id_satker', $id)
	// 		->where('kode_uji', '23')
	// 		->first();

	// 	if ($cek->jml == 0) {

	// 	} else {
	// 		$tes = DB::table('rpt_uji_kalibrasi')
	// 			->where('no_berita_acara', $request->no_order)
	// 			->where('id_satker', $id)
	// 			->where('kode_uji', '23')
	// 			->update(array('updated_by' => $user_id, 'status' => 1, 'status_dashboard' => 0, 'updated_at2' => $tgl));

	// 		if ($tes >= 1) {
	// 			$message = 'Verifikasi dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Success',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			return response([
	// 				'status' => true,
	// 				'message' => 'Data berhasil di ubah',
	// 			], 200);

	// 		} else {
	// 			$message = 'Verifikasi dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
	// 			// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
	// 			// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 			// });
	// 			return response([
	// 				'status' => false,
	// 				'message' => 'Data gagal di ubah',
	// 			], 400);
	// 		}

	// 	}
	// }

	// public function post_sk32($id = 0, Request $request)
	// {
	// 	$id = base64_decode($id);
	// 	$tgl = date('Y-m-d H:i:s');
	// 	$input = $request->all();
	// 	$user_id = Auth::user()->id;

	// 	$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
	// 	if ($cek_satker == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'Satker Tidak Ditemukan',
	// 				'note' => 'Satker Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'Satker Tidak Ditemukan'
	// 		], 404);
	// 	}

	// 	$user = DB::table('users')->where('id', $user_id)->first();
	// 	if ($user == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'User Tidak Ditemukan',
	// 				'note' => 'User Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'User Tidak Ditemukan'
	// 		], 404);
	// 	}
	// 	$token = Str::random(64);

	// 	$rules = [
	// 		'no_order' => 'required',
	// 		'nama_pelanggan' => 'required',
	// 		'keterangan_sertifikasi' => 'required',
	// 		'jml_sertifikat' => 'required|integer|min:0',

			// 'jml_sample' => 'integer|min:1',
	// 		'total_bayar' => 'integer|min:0',
	// 		'tanggal_order' => 'required|date_format:d-m-Y',
	// 		'tanggal_selesai' => 'nullable|date_format:d-m-Y',
	// 		'tanggal_bayar' => 'required|date_format:d-m-Y',
	// 		'tanggal_pengesahan' => 'nullable|date_format:d-m-Y'
	// 	];

	// 	$tanggal_pengesahan = $request->tanggal_pengesahan;
		// if ($tanggal_pengesahan == '' || $tanggal_pengesahan == null) {
		// 	$tanggal_pengesahan = $request->tanggal_bayar;
		// }else{
		// 	$tanggal_pengesahan = $request->tanggal_pengesahan;
		// }
		// $validator = Validator::make($request->all(), $rules);
	// 	if ($validator->fails()) {

	// 		// Mail::send('mail.validator_api', ['salah' => $validator->errors()->first()] , function($pesan) use($user){
	// 		// 		$pesan->to($user->email,$user->email)->subject('VALIDATOR API');
	// 		// 		$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 		// });
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
	// 				'note' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Error No Order: ' . $request->no_order . ' '. $validator->errors()->first());

	// 		return response()->json([
	// 			'status' => 400,
	// 			'message' => $validator->errors()->first()
	// 		], 422);
	// 	}

	// 	$cek = DB::table('rpt_uji_kalibrasi')
	// 		->select(DB::raw('count(id_pengajuan) as jml'))
	// 		->where('no_berita_acara', $request->no_order)
	// 		->where('id_satker', $id)
	// 		->where('kode_uji', '24')
	// 		->first();

	// 	if ($cek->jml == 0) {
	// 		$insert = new ApiModel;
	// 		$insert->no_berita_acara = $request->no_order;
	// 		$insert->nama_pelanggan = $request->nama_pelanggan;
	// 		$insert->jenis_pelanggan = $request->jenis_pelanggan;
	// 		$insert->jenis_sertifikasi = $request->jenis_sertifikasi;
	// 		$insert->id_satker = $id;
	// 		$insert->tanggal = date('Y-m-d', strtotime($request->tanggal_order));
	// 		$insert->tanggal_selesai = date('Y-m-d', strtotime($request->tanggal_selesai));
	// 		$insert->merek_sample = $request->keterangan_sertifikasi;
	// 		$insert->ket_pengujian = $request->uraian_sertifikasi;
	// 		$insert->uraian_pengujian = $request->keterangan_lainnya;
	// 		$insert->total_bayar = $request->total_bayar;
	// 		$insert->jml_sample = $request->jml_sertifikat;
	// 		$insert->kode_uji = "24";
	// 		$insert->st = "1";
	// 		$insert->created_by = $user_id;
	// 		$insert->tanggal_bayar = date('Y-m-d', strtotime($request->tanggal_bayar));
	// 		$insert->tanggal_pengesahan = date('Y-m-d', strtotime($tanggal_pengesahan));
	// 		$insert->save();

	// 		if ($insert->exists) {
	// 			$message = 'PELATIHAN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Tambahkan';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Success',
	// 				'category' => 'API',
	// 				'module' => 'PELATIHAN'
	// 			]);
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			return response([
	// 				'status' => true,
	// 				'message' => 'Data berhasil di tambah',
	// 			], 200);
	// 		} else {
	// 			$message = 'PELATIHAN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Tambahkan';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'PELATIHAN'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
	// 			// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
	// 			// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 			// });
	// 			return response([
	// 				'status' => false,
	// 				'message' => 'Data gagal di tambah',
	// 			], 400);
	// 		}

	// 	} else {
	// 		$tes = DB::table('rpt_uji_kalibrasi')
	// 			->where('no_berita_acara', $request->no_order)
	// 			->where('id_satker', $id)
	// 			->where('kode_uji', '24')
	// 			->update(
	// 				array(
	// 					'updated_by' => $user_id,
	// 					'nama_pelanggan' => $request->nama_pelanggan
	// 					,
	// 					'jenis_pelanggan' => $request->jenis_pelanggan,
	// 					'tanggal' => date('Y-m-d', strtotime($request->tanggal_order)),
	// 					'tanggal_selesai' => date('Y-m-d', strtotime($request->tanggal_selesai)),
	// 					'merek_sample' => $request->keterangan_sertifikasi,
	// 					'ket_pengujian' => $request->uraian_sertifikasi,
	// 					'uraian_pengujian' => $request->keterangan_lainnya,
	// 					'jenis_sertifikasi' => $request->jenis_sertifikasi,
	// 					'total_bayar' => $request->total_bayar,
	// 					'jml_sample' => $request->jml_sertifikat,
	// 					'updated_at2' => $tgl
	// 				)
	// 			);

	// 		if ($tes >= 1) {
	// 			$message = 'Verifikasi dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Success',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			return response([
	// 				'status' => true,
	// 				'message' => 'Data berhasil di ubah',
	// 			], 200);

	// 		} else {
	// 			$message = 'Verifikasi dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
	// 			// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
	// 			// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 			// });
	// 			return response([
	// 				'status' => false,
	// 				'message' => 'Data gagal di ubah',
	// 			], 400);
	// 		}

	// 	}
	// }

	// public function post_nonaktif_sk32($id = 0, Request $request)
	// {
	// 	$id = base64_decode($id);
	// 	$tgl = date('Y-m-d H:i:s');
	// 	$input = $request->all();
	// 	$user_id = Auth::user()->id;

	// 	$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
	// 	if ($cek_satker == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'Satker Tidak Ditemukan',
	// 				'note' => 'Satker Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'Satker Tidak Ditemukan'
	// 		], 404);
	// 	}

	// 	$user = DB::table('users')->where('id', $user_id)->first();
	// 	if ($user == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'User Tidak Ditemukan',
	// 				'note' => 'User Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'User Tidak Ditemukan'
	// 		], 404);
	// 	}
	// 	$token = Str::random(64);

	// 	$cek = DB::table('rpt_uji_kalibrasi')
	// 		->select(DB::raw('count(id_pengajuan) as jml'))
	// 		->where('no_berita_acara', $request->no_order)
	// 		->where('id_satker', $id)
	// 		->where('kode_uji', '24')
	// 		->first();

	// 	if ($cek->jml == 0) {

	// 	} else {
	// 		$tes = DB::table('rpt_uji_kalibrasi')
	// 			->where('no_berita_acara', $request->no_order)
	// 			->where('id_satker', $id)
	// 			->where('kode_uji', '24')
	// 			->update(array('updated_by' => $user_id, 'status' => 1, 'status_dashboard' => 0, 'updated_at2' => $tgl));

	// 		if ($tes >= 1) {
	// 			$message = 'Verifikasi dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Success',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			return response([
	// 				'status' => true,
	// 				'message' => 'Data berhasil di ubah',
	// 			], 200);

	// 		} else {
	// 			$message = 'Verifikasi dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
	// 			// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
	// 			// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 			// });
	// 			return response([
	// 				'status' => false,
	// 				'message' => 'Data gagal di ubah',
	// 			], 400);
	// 		}

	// 	}
	// }

	// public function post_slingkungan2($id = 0, Request $request)
	// {

	// 	$id = base64_decode($id);
	// 	$tgl = date('Y-m-d H:i:s');
	// 	$input = $request->all();
	// 	$user_id = Auth::user()->id;

	// 	$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
	// 	if ($cek_satker == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'Satker Tidak Ditemukan',
	// 				'note' => 'Satker Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'Satker Tidak Ditemukan'
	// 		], 404);
	// 	}

	// 	$user = DB::table('users')->where('id', $user_id)->first();
	// 	if ($user == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'User Tidak Ditemukan',
	// 				'note' => 'User Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'User Tidak Ditemukan'
	// 		], 404);
	// 	}
	// 	$token = Str::random(64);

	// 	$rules = [
	// 		'no_order' => 'required',
	// 		'nama_pelanggan' => 'required',
	// 		'keterangan_sertifikasi' => 'required',
	// 		'jml_sertifikat' => 'required|integer|min:0',

			// 'jml_sample' => 'integer|min:1',
	// 		'total_bayar' => 'integer|min:0',
	// 		'tanggal_order' => 'required|date_format:d-m-Y',
	// 		'tanggal_selesai' => 'nullable|date_format:d-m-Y',
	// 		'tanggal_bayar' => 'required|date_format:d-m-Y',
	// 		'tanggal_pengesahan' => 'nullable|date_format:d-m-Y'
	// 	];

	// 	$tanggal_pengesahan = $request->tanggal_pengesahan;
		// if ($tanggal_pengesahan == '' || $tanggal_pengesahan == null) {
		// 	$tanggal_pengesahan = $request->tanggal_bayar;
		// }else{
		// 	$tanggal_pengesahan = $request->tanggal_pengesahan;
		// }
		// $validator = Validator::make($request->all(), $rules);
	// 	if ($validator->fails()) {

	// 		// Mail::send('mail.validator_api', ['salah' => $validator->errors()->first()] , function($pesan) use($user){
	// 		// 		$pesan->to($user->email,$user->email)->subject('VALIDATOR API');
	// 		// 		$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 		// });

	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
	// 				'note' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Error No Order: ' . $request->no_order . ' '. $validator->errors()->first());
	// 		return response()->json([
	// 			'status' => 400,
	// 			'message' => $validator->errors()->first()
	// 		], 422);
	// 	}

	// 	$cek = DB::table('rpt_uji_kalibrasi')
	// 		->select(DB::raw('count(id_pengajuan) as jml'))
	// 		->where('no_berita_acara', $request->no_order)
	// 		->where('id_satker', $id)
	// 		->where('kode_uji', '25')
	// 		->first();

	// 	if ($cek->jml == 0) {
	// 		$insert = new ApiModel;
	// 		$insert->no_berita_acara = $request->no_order;
	// 		$insert->nama_pelanggan = $request->nama_pelanggan;
	// 		$insert->jenis_pelanggan = $request->jenis_pelanggan;
	// 		$insert->jenis_sertifikasi = $request->jenis_sertifikasi;
	// 		$insert->id_satker = $id;
	// 		$insert->tanggal = date('Y-m-d', strtotime($request->tanggal_order));
	// 		$insert->tanggal_selesai = date('Y-m-d', strtotime($request->tanggal_selesai));
	// 		$insert->merek_sample = $request->keterangan_sertifikasi;
	// 		$insert->ket_pengujian = $request->uraian_sertifikasi;
	// 		$insert->uraian_pengujian = $request->keterangan_lainnya;
	// 		$insert->total_bayar = $request->total_bayar;
	// 		$insert->jml_sample = $request->jml_sertifikat;
	// 		$insert->kode_uji = "25";
	// 		$insert->st = "1";
	// 		$insert->created_by = $user_id;
	// 		$insert->tanggal_bayar = date('Y-m-d', strtotime($request->tanggal_bayar));
	// 		$insert->tanggal_pengesahan = date('Y-m-d', strtotime($tanggal_pengesahan));
	// 		$insert->save();

	// 		if ($insert->exists) {
	// 			$message = 'PELATIHAN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Tambahkan';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Success',
	// 				'category' => 'API',
	// 				'module' => 'PELATIHAN'
	// 			]);
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			return response([
	// 				'status' => true,
	// 				'message' => 'Data berhasil di tambah',
	// 			], 200);
	// 		} else {
	// 			$message = 'PELATIHAN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Tambahkan';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'PELATIHAN'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
	// 			// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
	// 			// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 			// });
	// 			return response([
	// 				'status' => false,
	// 				'message' => 'Data gagal di tambah',
	// 			], 400);
	// 		}

	// 	} else {
	// 		$tes = DB::table('rpt_uji_kalibrasi')
	// 			->where('no_berita_acara', $request->no_order)
	// 			->where('id_satker', $id)
	// 			->where('kode_uji', '25')
	// 			->update(
	// 				array(
	// 					'updated_by' => $user_id,
	// 					'nama_pelanggan' => $request->nama_pelanggan
	// 					,
	// 					'jenis_pelanggan' => $request->jenis_pelanggan,
	// 					'tanggal' => date('Y-m-d', strtotime($request->tanggal_order)),
	// 					'tanggal_selesai' => date('Y-m-d', strtotime($request->tanggal_selesai)),
	// 					'merek_sample' => $request->keterangan_sertifikasi,
	// 					'ket_pengujian' => $request->uraian_sertifikasi,
	// 					'uraian_pengujian' => $request->keterangan_lainnya,
	// 					'jenis_sertifikasi' => $request->jenis_sertifikasi,
	// 					'total_bayar' => $request->total_bayar,
	// 					'jml_sample' => $request->jml_sertifikat,
	// 					'updated_at2' => $tgl
	// 				)
	// 			);

	// 		if ($tes >= 1) {
	// 			$message = 'Verifikasi dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Success',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			return response([
	// 				'status' => true,
	// 				'message' => 'Data berhasil di ubah',
	// 			], 200);

	// 		} else {
	// 			$message = 'Verifikasi dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
	// 			// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
	// 			// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 			// });
	// 			return response([
	// 				'status' => false,
	// 				'message' => 'Data gagal di ubah',
	// 			], 400);
	// 		}

	// 	}
	// }

	// public function post_nonaktif_slingkungan2($id = 0, Request $request)
	// {
	// 	$id = base64_decode($id);
	// 	$tgl = date('Y-m-d H:i:s');
	// 	$input = $request->all();
	// 	$user_id = Auth::user()->id;

	// 	$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
	// 	if ($cek_satker == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'Satker Tidak Ditemukan',
	// 				'note' => 'Satker Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'Satker Tidak Ditemukan'
	// 		], 404);
	// 	}

	// 	$user = DB::table('users')->where('id', $user_id)->first();
	// 	if ($user == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'User Tidak Ditemukan',
	// 				'note' => 'User Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'User Tidak Ditemukan'
	// 		], 404);
	// 	}
	// 	$token = Str::random(64);

	// 	$cek = DB::table('rpt_uji_kalibrasi')
	// 		->select(DB::raw('count(id_pengajuan) as jml'))
	// 		->where('no_berita_acara', $request->no_order)
	// 		->where('id_satker', $id)
	// 		->where('kode_uji', '25')
	// 		->first();

	// 	if ($cek->jml == 0) {

	// 	} else {
	// 		$tes = DB::table('rpt_uji_kalibrasi')
	// 			->where('no_berita_acara', $request->no_order)
	// 			->where('id_satker', $id)
	// 			->where('kode_uji', '25')
	// 			->update(array('updated_by' => $user_id, 'status' => 1, 'status_dashboard' => 0, 'updated_at2' => $tgl));

	// 		if ($tes >= 1) {
	// 			$message = 'Verifikasi dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Success',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			return response([
	// 				'status' => true,
	// 				'message' => 'Data berhasil di ubah',
	// 			], 200);

	// 		} else {
	// 			$message = 'Verifikasi dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
	// 			// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
	// 			// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 			// });
	// 			return response([
	// 				'status' => false,
	// 				'message' => 'Data gagal di ubah',
	// 			], 400);
	// 		}

	// 	}
	// }

	// public function post_skp2($id = 0, Request $request)
	// {

	// 	$id = base64_decode($id);
	// 	$tgl = date('Y-m-d H:i:s');
	// 	$input = $request->all();
	// 	$user_id = Auth::user()->id;

	// 	$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
	// 	if ($cek_satker == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'Satker Tidak Ditemukan',
	// 				'note' => 'Satker Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'Satker Tidak Ditemukan'
	// 		], 404);
	// 	}

	// 	$user = DB::table('users')->where('id', $user_id)->first();
	// 	if ($user == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'User Tidak Ditemukan',
	// 				'note' => 'User Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'User Tidak Ditemukan'
	// 		], 404);
	// 	}
	// 	$token = Str::random(64);

	// 	$rules = [
	// 		'no_order' => 'required',
	// 		'nama_pelanggan' => 'required',
	// 		'keterangan_sertifikasi' => 'required',
	// 		'jml_sertifikat' => 'required|integer|min:0',

			// 'jml_sample' => 'integer|min:1',
	// 		'total_bayar' => 'integer|min:0',
	// 		'tanggal_order' => 'required|date_format:d-m-Y',
	// 		'tanggal_selesai' => 'nullable|date_format:d-m-Y',
	// 		'tanggal_bayar' => 'required|date_format:d-m-Y',
	// 		'tanggal_pengesahan' => 'nullable|date_format:d-m-Y'
	// 	];

	// 	$tanggal_pengesahan = $request->tanggal_pengesahan;
		// if ($tanggal_pengesahan == '' || $tanggal_pengesahan == null) {
		// 	$tanggal_pengesahan = $request->tanggal_bayar;
		// }else{
		// 	$tanggal_pengesahan = $request->tanggal_pengesahan;
		// }
		// $validator = Validator::make($request->all(), $rules);
	// 	if ($validator->fails()) {

	// 		// Mail::send('mail.validator_api', ['salah' => $validator->errors()->first()] , function($pesan) use($user){
	// 		// 		$pesan->to($user->email,$user->email)->subject('VALIDATOR API');
	// 		// 		$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 		// });

	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
	// 				'note' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Error No Order: ' . $request->no_order . ' '. $validator->errors()->first());
	// 		return response()->json([
	// 			'status' => 400,
	// 			'message' => $validator->errors()->first()
	// 		], 422);
	// 	}

	// 	$cek = DB::table('rpt_uji_kalibrasi')
	// 		->select(DB::raw('count(id_pengajuan) as jml'))
	// 		->where('no_berita_acara', $request->no_order)
	// 		->where('id_satker', $id)
	// 		->where('kode_uji', '26')
	// 		->first();

	// 	if ($cek->jml == 0) {
	// 		$insert = new ApiModel;
	// 		$insert->no_berita_acara = $request->no_order;
	// 		$insert->nama_pelanggan = $request->nama_pelanggan;
	// 		$insert->jenis_pelanggan = $request->jenis_pelanggan;
	// 		$insert->jenis_sertifikasi = $request->jenis_sertifikasi;
	// 		$insert->id_satker = $id;
	// 		$insert->tanggal = date('Y-m-d', strtotime($request->tanggal_order));
	// 		$insert->tanggal_selesai = date('Y-m-d', strtotime($request->tanggal_selesai));
	// 		$insert->merek_sample = $request->keterangan_sertifikasi;
	// 		$insert->ket_pengujian = $request->uraian_sertifikasi;
	// 		$insert->uraian_pengujian = $request->keterangan_lainnya;
	// 		$insert->total_bayar = $request->total_bayar;
	// 		$insert->jml_sample = $request->jml_sertifikat;
	// 		$insert->kode_uji = "26";
	// 		$insert->st = "1";
	// 		$insert->created_by = $user_id;
	// 		$insert->tanggal_bayar = date('Y-m-d', strtotime($request->tanggal_bayar));
	// 		$insert->tanggal_pengesahan = date('Y-m-d', strtotime($tanggal_pengesahan));
	// 		$insert->save();

	// 		if ($insert->exists) {
	// 			$message = 'PELATIHAN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Tambahkan';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Success',
	// 				'category' => 'API',
	// 				'module' => 'PELATIHAN'
	// 			]);
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			return response([
	// 				'status' => true,
	// 				'message' => 'Data berhasil di tambah',
	// 			], 200);
	// 		} else {
	// 			$message = 'PELATIHAN dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Tambahkan';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'note' => $message,
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'PELATIHAN'
	// 			]);
	// 			// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
	// 			// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
	// 			// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
	// 			// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 			// });
	// 			return response([
	// 				'status' => false,
	// 				'message' => 'Data gagal di tambah',
	// 			], 400);
	// 		}

	// 	} else {
	// 		$tes = DB::table('rpt_uji_kalibrasi')
	// 			->where('no_berita_acara', $request->no_order)
	// 			->where('id_satker', $id)
	// 			->where('kode_uji', '26')
	// 			->update(
	// 				array(
	// 					'updated_by' => $user_id,
	// 					'nama_pelanggan' => $request->nama_pelanggan
	// 					,
	// 					'jenis_pelanggan' => $request->jenis_pelanggan,
	// 					'tanggal' => date('Y-m-d', strtotime($request->tanggal_order)),
	// 					'tanggal_selesai' => date('Y-m-d', strtotime($request->tanggal_selesai)),
	// 					'merek_sample' => $request->keterangan_sertifikasi,
	// 					'ket_pengujian' => $request->uraian_sertifikasi,
	// 					'uraian_pengujian' => $request->keterangan_lainnya,
	// 					'jenis_sertifikasi' => $request->jenis_sertifikasi,
	// 					'total_bayar' => $request->total_bayar,
	// 					'jml_sample' => $request->jml_sertifikat,
	// 					'updated_at2' => $tgl
	// 				)
	// 			);

	// 		if ($tes >= 1) {
	// 			$message = 'Sertifikasi Manajemen Keamanan Pangan dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'status' => 'success'
	// 			]);
	// 			event(new \App\Events\NotificationMessage($message, $user_id));
	// 			return response([
	// 				'status' => true,
	// 				'message' => 'Data berhasil di ubah',
	// 			], 200);

	// 		} else {
	// 			$message = 'Sertifikasi Manajemen Keamanan Pangan dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'status' => 'failed'
	// 			]);
	// 			event(new \App\Events\NotificationMessage($message, $user_id));
	// 			// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
	// 			// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
	// 			// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 			// });
	// 			return response([
	// 				'status' => false,
	// 				'message' => 'Data gagal di ubah',
	// 			], 400);
	// 		}

	// 	}
	// }

	// public function post_nonaktif_skp2($id = 0, Request $request)
	// {
	// 	$id = base64_decode($id);
	// 	$tgl = date('Y-m-d H:i:s');
	// 	$input = $request->all();
	// 	$user_id = Auth::user()->id;

	// 	$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
	// 	if ($cek_satker == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'Satker Tidak Ditemukan',
	// 				'note' => 'Satker Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'Satker Tidak Ditemukan'
	// 		], 404);
	// 	}

	// 	$user = DB::table('users')->where('id', $user_id)->first();
	// 	if ($user == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'User Tidak Ditemukan',
	// 				'note' => 'User Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'User Tidak Ditemukan'
	// 		], 404);
	// 	}
	// 	$token = Str::random(64);

	// 	$cek = DB::table('rpt_uji_kalibrasi')
	// 		->select(DB::raw('count(id_pengajuan) as jml'))
	// 		->where('no_berita_acara', $request->no_order)
	// 		->where('id_satker', $id)
	// 		->where('kode_uji', '26')
	// 		->first();

	// 	if ($cek->jml == 0) {

	// 	} else {
	// 		$tes = DB::table('rpt_uji_kalibrasi')
	// 			->where('no_berita_acara', $request->no_order)
	// 			->where('id_satker', $id)
	// 			->where('kode_uji', '26')
	// 			->update(array('updated_by' => $user_id, 'status' => 1, 'status_dashboard' => 0, 'updated_at2' => $tgl));

	// 		if ($tes >= 1) {
	// 			$message = 'Nonaktif Sertifikasi Manajemen Keamanan Pangan dengan No order ' . $request->no_order . ' Berhasil Di ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'status' => 'success'
	// 			]);
	// 			event(new \App\Events\NotificationMessage($message, $user_id));
	// 			return response([
	// 				'status' => true,
	// 				'message' => 'berhasil',
	// 			], 200);
	// 		} else {
	// 			$message = 'Nonaktif Sertifikasi Manajemen Keamanan Pangan dengan No order ' . $request->no_order . ' Gagal Di ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'status' => 'failed'
	// 			]);
	// 			event(new \App\Events\NotificationMessage($message, $user_id));
	// 			// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
	// 			// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
	// 			// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 			// });
	// 			return response([
	// 				'status' => false,
	// 				'message' => 'gagal',
	// 			], 400);
	// 		}

	// 	}
	// }

	public function post_vtkdn2($id = 0, Request $request)
	{

		$id = base64_decode($id);
		$tgl = date('Y-m-d H:i:s');
		$input = $request->all();
		$user_id = Auth::user()->id;

		$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
		if ($cek_satker == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Satker Tidak Ditemukan',
					'note' => 'Satker Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'Verifikasi'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'Satker Tidak Ditemukan'
			], 404);
		}

		$user = DB::table('users')->where('id', $user_id)->first();
		if ($user == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'User Tidak Ditemukan',
					'note' => 'User Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'Verifikasi'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'User Tidak Ditemukan'
			], 404);
		}
		$token = Str::random(64);

		$rules = [
			'no_order' => 'required',
			'nama_pelanggan' => 'required',
			'keterangan_verifikasi' => 'required',
			'jml_sample' => 'integer|min:1',
			'total_bayar' => 'integer|min:0',
			'tanggal_order' => 'required|date_format:d-m-Y',
			'tanggal_selesai' => 'nullable|date_format:d-m-Y',
			'tanggal_bayar' => 'required|date_format:d-m-Y',
			'tanggal_pengesahan' => 'nullable|date_format:d-m-Y',
			'kode_negara' => 'required|integer|exists:tbl_negara,ID',
			'kode_provinsi' => 'required|integer|exists:tbl_provinsi,kode_provinsi',
			'kode_kabupaten' => 'required|integer|exists:tbl_kabupaten,kode_kabupaten',
			'jenis_pelanggan' => 'required|in:INDUSTRI,NON-INDUSTRI'
		];

		$tanggal_pengesahan = $request->tanggal_pengesahan;
		if ($tanggal_pengesahan == '' || $tanggal_pengesahan == null) {
			$tanggal_pengesahan = $request->tanggal_bayar;
		}else{
			$tanggal_pengesahan = $request->tanggal_pengesahan;
		}
		$validator = Validator::make($request->all(), $rules);
		if ($validator->fails()) {

			// Mail::send('mail.validator_api', ['salah' => $validator->errors()->first()] , function($pesan) use($user){
			// 		$pesan->to($user->email,$user->email)->subject('VALIDATOR API');
			// 		$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
			// });

			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
					'note' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'Verifikasi'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Error No Order: ' . $request->no_order . ' '. $validator->errors()->first());
			return response()->json([
				'status' => 400,
				'message' => $validator->errors()->first()
			], 422);
		}

		$jenis_verifikasi = $request->jenis_verifikasi;
		if (strtoupper($jenis_verifikasi) == 'TKDN') {
			$jenis_verifikasi = 'TKDN';
		} elseif (strtoupper($jenis_verifikasi) == 'GRK DAN NEK') {
			$jenis_verifikasi = 'GRK DAN NEK';
		} elseif (strtoupper($jenis_verifikasi) == 'EKOLABEL') {
			$jenis_verifikasi = 'EKOLABEL';
		} elseif (strtoupper($jenis_verifikasi) == 'ALKOHOL') {
			$jenis_verifikasi = 'ALKOHOL';
		} elseif (strtoupper($jenis_verifikasi) == 'LAINNYA') {
			$jenis_verifikasi = 'LAINNYA';
		} else {
			return response()->json([
				'status' => 400,
				'message' => 'Jenis verifikasi Tidak Valid'
			], 404);
		}

		$cek = DB::table('rpt_uji_kalibrasi')
			->select(DB::raw('count(id_pengajuan) as jml'))
			->where('no_berita_acara', $request->no_order)
			->where('id_satker', $id)
			->where('jenis_sertifikasi', $jenis_verifikasi)
			->where('kode_uji', '18')
			->first();

		if ($cek->jml == 0) {
			$insert = new ApiModel;
			$insert->no_berita_acara = $request->no_order;
			$insert->nama_pelanggan = $request->nama_pelanggan;
			$insert->jenis_pelanggan = $request->jenis_pelanggan;
			$insert->jenis_sertifikasi = $jenis_verifikasi;
			$insert->id_satker = $id;
			$insert->tanggal = date('Y-m-d', strtotime($request->tanggal_order));
			$insert->tanggal_selesai = date('Y-m-d', strtotime($request->tanggal_selesai));
			$insert->merek_sample = $request->keterangan_verifikasi;
			$insert->ket_pengujian = $request->uraian_verifikasi;
			$insert->uraian_pengujian = $request->keterangan_lainnya;
			$insert->total_bayar = $request->total_bayar;
			$insert->jml_sample = $request->jml_sample ?? 0;
			$insert->kode_uji = "18";
			$insert->st = "1";
			$insert->created_by = $user_id;
			$insert->tanggal_bayar = date('Y-m-d', strtotime($request->tanggal_bayar));
			$insert->tanggal_pengesahan = date('Y-m-d', strtotime($tanggal_pengesahan));
			$insert->kode_negara = $request->kode_negara;
			$insert->kode_provinsi = $request->kode_provinsi;
			$insert->kode_kabupaten = $request->kode_kabupaten;
			$insert->save();

			if ($insert->exists) {
				$message = 'Verifikasi dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Tambahkan';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'Verifikasi'
				]);
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di tambah',
				], 200);
			} else {
				$message = 'Verifikasi dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Tambahkan';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'Verifikasi'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di tambah',
				], 400);
			}

		} else {
			$tes = DB::table('rpt_uji_kalibrasi')
				->where('no_berita_acara', $request->no_order)
				->where('id_satker', $id)
				->where('kode_uji', '18')
				->update(
					array(
						'updated_by' => $user_id,
						'nama_pelanggan' => $request->nama_pelanggan,
						'jenis_pelanggan' => $request->jenis_pelanggan,
						'tanggal' => date('Y-m-d', strtotime($request->tanggal_order)),
						'tanggal_selesai' => date('Y-m-d', strtotime($request->tanggal_selesai)),
						'tanggal_pengesahan' => date('Y-m-d', strtotime($tanggal_pengesahan)),
						'tanggal_bayar' => date('Y-m-d', strtotime($request->tanggal_bayar)),
						'merek_sample' => $request->keterangan_verifikasi,
						'ket_pengujian' => $request->uraian_verifikasi,
						'uraian_pengujian' => $request->keterangan_lainnya,
						'jenis_sertifikasi' => $jenis_verifikasi,
						'total_bayar' => $request->total_bayar,
						'jml_sample' => $request->jml_sample ?? 0,
						'kode_negara' => $request->kode_negara,
						'kode_provinsi' => $request->kode_provinsi,
						'kode_kabupaten' => $request->kode_kabupaten,
						'status_dashboard' => 0,
						'updated_at2' => $tgl
					)
				);

			if ($tes >= 1) {
				$message = 'Verifikasi dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'Verifikasi'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di ubah',
				], 200);

			} else {
				$message = 'Verifikasi dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'Verifikasi'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di ubah',
				], 400);
			}

		}
	}

	public function post_nonaktif_vtkdn2($id = 0, Request $request)
	{
		$id = base64_decode($id);
		$tgl = date('Y-m-d H:i:s');
		$input = $request->all();
		$user_id = Auth::user()->id;

		$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
		if ($cek_satker == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Satker Tidak Ditemukan',
					'note' => 'Satker Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'Verifikasi'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'Satker Tidak Ditemukan'
			], 404);
		}

		$user = DB::table('users')->where('id', $user_id)->first();
		if ($user == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'User Tidak Ditemukan',
					'note' => 'User Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'Verifikasi'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'User Tidak Ditemukan'
			], 404);
		}
		$token = Str::random(64);

		$cek = DB::table('rpt_uji_kalibrasi')
			->select(DB::raw('count(id_pengajuan) as jml'))
			->where('no_berita_acara', $request->no_order)
			->where('id_satker', $id)
			->where('kode_uji', '18')
			->first();

		if ($cek->jml == 0) {

		} else {
			$tes = DB::table('rpt_uji_kalibrasi')
				->where('no_berita_acara', $request->no_order)
				->where('id_satker', $id)
				->where('kode_uji', '18')
				->update(array('updated_by' => $user_id, 'status' => 1, 'status_dashboard' => 0, 'updated_at2' => $tgl));

			if ($tes >= 1) {
				$message = 'Nonaktif Verifikasi dengan No order ' . $request->no_order . ' Berhasil Di ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'status' => 'success'
				]);
				event(new \App\Events\NotificationMessage($message, $user_id));
				return response([
					'status' => true,
					'message' => 'berhasil',
				], 200);
			} else {
				$message = 'Nonaktif Verifikasi dengan No order ' . $request->no_order . ' Gagal Di ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'status' => 'failed'
				]);
				event(new \App\Events\NotificationMessage($message, $user_id));
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'gagal',
				], 400);
			}

		}
	}

	// public function post_vgrk2($id = 0, Request $request)
	// {

	// 	$id = base64_decode($id);
	// 	$tgl = date('Y-m-d H:i:s');
	// 	$input = $request->all();
	// 	$user_id = Auth::user()->id;

	// 	$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
	// 	if ($cek_satker == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'Satker Tidak Ditemukan',
	// 				'note' => 'Satker Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'Satker Tidak Ditemukan'
	// 		], 404);
	// 	}

	// 	$user = DB::table('users')->where('id', $user_id)->first();
	// 	if ($user == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'User Tidak Ditemukan',
	// 				'note' => 'User Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'User Tidak Ditemukan'
	// 		], 404);
	// 	}
	// 	$token = Str::random(64);

	// 	$rules = [
	// 		'no_order' => 'required',
	// 		'nama_pelanggan' => 'required',
	// 		'keterangan_verifikasi' => 'required',
	// 		'jml_sertifikat' => 'required|integer|min:0',
			// 'jml_sample' => 'integer|min:1',
	// 		'total_bayar' => 'integer|min:0',
	// 		'tanggal_order' => 'required|date_format:d-m-Y',
	// 		'tanggal_selesai' => 'nullable|date_format:d-m-Y',
	// 		'tanggal_bayar' => 'required|date_format:d-m-Y',
	// 		'tanggal_pengesahan' => 'nullable|date_format:d-m-Y'
	// 	];

	// 	$tanggal_pengesahan = $request->tanggal_pengesahan;
		// if ($tanggal_pengesahan == '' || $tanggal_pengesahan == null) {
		// 	$tanggal_pengesahan = $request->tanggal_bayar;
		// }else{
		// 	$tanggal_pengesahan = $request->tanggal_pengesahan;
		// }
		// $validator = Validator::make($request->all(), $rules);
	// 	if ($validator->fails()) {

	// 		// Mail::send('mail.validator_api', ['salah' => $validator->errors()->first()] , function($pesan) use($user){
	// 		// 		$pesan->to($user->email,$user->email)->subject('VALIDATOR API');
	// 		// 		$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 		// });

	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
	// 				'note' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Error No Order: ' . $request->no_order . ' '. $validator->errors()->first());
	// 		return response()->json([
	// 			'status' => 400,
	// 			'message' => $validator->errors()->first()
	// 		], 422);
	// 	}

	// 	$cek = DB::table('rpt_uji_kalibrasi')
	// 		->select(DB::raw('count(id_pengajuan) as jml'))
	// 		->where('no_berita_acara', $request->no_order)
	// 		->where('id_satker', $id)
	// 		->where('kode_uji', '28')
	// 		->first();

	// 	if ($cek->jml == 0) {
	// 		$insert = new ApiModel;
	// 		$insert->no_berita_acara = $request->no_order;
	// 		$insert->nama_pelanggan = $request->nama_pelanggan;
	// 		$insert->jenis_pelanggan = $request->jenis_pelanggan;
	// 		$insert->jenis_sertifikasi = $request->jenis_verifikasi;
	// 		$insert->id_satker = $id;
	// 		$insert->tanggal = date('Y-m-d', strtotime($request->tanggal_order));
	// 		$insert->tanggal_selesai = date('Y-m-d', strtotime($request->tanggal_selesai));
	// 		$insert->merek_sample = $request->keterangan_verifikasi;
	// 		$insert->ket_pengujian = $request->uraian_verifikasi;
	// 		$insert->uraian_pengujian = $request->keterangan_lainnya;
	// 		$insert->total_bayar = $request->total_bayar;
	// 		$insert->jml_sample = $request->jml_sertifikat;
	// 		$insert->kode_uji = "28";
	// 		$insert->st = "1";
	// 		$insert->created_by = $user_id;
	// 		$insert->tanggal_bayar = date('Y-m-d', strtotime($request->tanggal_bayar));
	// 		$insert->tanggal_pengesahan = date('Y-m-d', strtotime($tanggal_pengesahan));
	// 		$insert->save();

	// 		if ($insert->exists) {
	// 			$message = 'Verifikasi GRK dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Tambahkan';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'status' => 'success'
	// 			]);
	// 			event(new \App\Events\NotificationMessage($message, $user_id));
	// 			return response([
	// 				'status' => true,
	// 				'message' => 'Data berhasil di tambah',
	// 			], 200);
	// 		} else {
	// 			$message = 'Verifikasi GRK dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Tambahkan';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'status' => 'failed'
	// 			]);
	// 			event(new \App\Events\NotificationMessage($message, $user_id));
	// 			// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
	// 			// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
	// 			// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 			// });
	// 			return response([
	// 				'status' => false,
	// 				'message' => 'Data gagal di tambah',
	// 			], 400);
	// 		}

	// 	} else {
	// 		$tes = DB::table('rpt_uji_kalibrasi')
	// 			->where('no_berita_acara', $request->no_order)
	// 			->where('id_satker', $id)
	// 			->where('kode_uji', '28')
	// 			->update(
	// 				array(
	// 					'updated_by' => $user_id,
	// 					'nama_pelanggan' => $request->nama_pelanggan
	// 					,
	// 					'jenis_pelanggan' => $request->jenis_pelanggan,
	// 					'tanggal' => date('Y-m-d', strtotime($request->tanggal_order)),
	// 					'tanggal_selesai' => date('Y-m-d', strtotime($request->tanggal_selesai)),
	// 					'merek_sample' => $request->keterangan_verifikasi,
	// 					'ket_pengujian' => $request->uraian_verifikasi,
	// 					'uraian_pengujian' => $request->keterangan_lainnya,
	// 					'jenis_sertifikasi' => $request->jenis_verifikasi,
	// 					'total_bayar' => $request->total_bayar,
	// 					'jml_sample' => $request->jml_sertifikat,
	// 					'updated_at2' => $tgl
	// 				)
	// 			);

	// 		if ($tes >= 1) {
	// 			$message = 'Verifikasi GRK dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'status' => 'success'
	// 			]);
	// 			event(new \App\Events\NotificationMessage($message, $user_id));
	// 			return response([
	// 				'status' => true,
	// 				'message' => 'Data berhasil di ubah',
	// 			], 200);

	// 		} else {
	// 			$message = 'Verifikasi GRK dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'status' => 'failed'
	// 			]);
	// 			event(new \App\Events\NotificationMessage($message, $user_id));
	// 			// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
	// 			// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
	// 			// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 			// });
	// 			return response([
	// 				'status' => false,
	// 				'message' => 'Data gagal di ubah',
	// 			], 400);
	// 		}

	// 	}
	// }

	// public function post_nonaktif_vgrk2($id = 0, Request $request)
	// {
	// 	$id = base64_decode($id);
	// 	$tgl = date('Y-m-d H:i:s');
	// 	$input = $request->all();
	// 	$user_id = Auth::user()->id;

	// 	$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
	// 	if ($cek_satker == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'Satker Tidak Ditemukan',
	// 				'note' => 'Satker Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'Satker Tidak Ditemukan'
	// 		], 404);
	// 	}

	// 	$user = DB::table('users')->where('id', $user_id)->first();
	// 	if ($user == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'User Tidak Ditemukan',
	// 				'note' => 'User Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'User Tidak Ditemukan'
	// 		], 404);
	// 	}
	// 	$token = Str::random(64);

	// 	$cek = DB::table('rpt_uji_kalibrasi')
	// 		->select(DB::raw('count(id_pengajuan) as jml'))
	// 		->where('no_berita_acara', $request->no_order)
	// 		->where('id_satker', $id)
	// 		->where('kode_uji', '28')
	// 		->first();

	// 	if ($cek->jml == 0) {

	// 	} else {
	// 		$tes = DB::table('rpt_uji_kalibrasi')
	// 			->where('no_berita_acara', $request->no_order)
	// 			->where('id_satker', $id)
	// 			->where('kode_uji', '28')
	// 			->update(array('updated_by' => $user_id, 'status' => 1, 'status_dashboard' => 0, 'updated_at2' => $tgl));

	// 		if ($tes >= 1) {
	// 			$message = 'Nonaktif Verifikasi GRK dengan No order ' . $request->no_order . ' Berhasil Di ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'status' => 'success'
	// 			]);
	// 			event(new \App\Events\NotificationMessage($message, $user_id));
	// 			return response([
	// 				'status' => true,
	// 				'message' => 'berhasil',
	// 			], 200);
	// 		} else {
	// 			$message = 'Nonaktif Verifikasi GRK dengan No order ' . $request->no_order . ' Gagal Di ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'status' => 'failed'
	// 			]);
	// 			event(new \App\Events\NotificationMessage($message, $user_id));
	// 			// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
	// 			// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
	// 			// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 			// });
	// 			return response([
	// 				'status' => false,
	// 				'message' => 'gagal',
	// 			], 400);
	// 		}

	// 	}
	// }

	// public function post_vekolabel2($id = 0, Request $request)
	// {

	// 	$id = base64_decode($id);
	// 	$tgl = date('Y-m-d H:i:s');
	// 	$input = $request->all();
	// 	$user_id = Auth::user()->id;

	// 	$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
	// 	if ($cek_satker == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'Satker Tidak Ditemukan',
	// 				'note' => 'Satker Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'Satker Tidak Ditemukan'
	// 		], 404);
	// 	}

	// 	$user = DB::table('users')->where('id', $user_id)->first();
	// 	if ($user == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'User Tidak Ditemukan',
	// 				'note' => 'User Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'User Tidak Ditemukan'
	// 		], 404);
	// 	}
	// 	$token = Str::random(64);

	// 	$rules = [
	// 		'no_order' => 'required',
	// 		'nama_pelanggan' => 'required',
	// 		'keterangan_verifikasi' => 'required',
	// 		'jml_sertifikat' => 'required|integer|min:0',

			// 'jml_sample' => 'integer|min:1',
	// 		'total_bayar' => 'integer|min:0',
	// 		'tanggal_order' => 'required|date_format:d-m-Y',
	// 		'tanggal_selesai' => 'nullable|date_format:d-m-Y',
	// 		'tanggal_bayar' => 'required|date_format:d-m-Y',
	// 		'tanggal_pengesahan' => 'nullable|date_format:d-m-Y'
	// 	];

	// 	$tanggal_pengesahan = $request->tanggal_pengesahan;
		// if ($tanggal_pengesahan == '' || $tanggal_pengesahan == null) {
		// 	$tanggal_pengesahan = $request->tanggal_bayar;
		// }else{
		// 	$tanggal_pengesahan = $request->tanggal_pengesahan;
		// }
		// $validator = Validator::make($request->all(), $rules);
	// 	if ($validator->fails()) {

	// 		// Mail::send('mail.validator_api', ['salah' => $validator->errors()->first()] , function($pesan) use($user){
	// 		// 		$pesan->to($user->email,$user->email)->subject('VALIDATOR API');
	// 		// 		$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 		// });

	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
	// 				'note' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Error No Order: ' . $request->no_order . ' '. $validator->errors()->first());
	// 		return response()->json([
	// 			'status' => 400,
	// 			'message' => $validator->errors()->first()
	// 		], 422);
	// 	}

	// 	$cek = DB::table('rpt_uji_kalibrasi')
	// 		->select(DB::raw('count(id_pengajuan) as jml'))
	// 		->where('no_berita_acara', $request->no_order)
	// 		->where('id_satker', $id)
	// 		->where('kode_uji', '29')
	// 		->first();

	// 	if ($cek->jml == 0) {
	// 		$insert = new ApiModel;
	// 		$insert->no_berita_acara = $request->no_order;
	// 		$insert->nama_pelanggan = $request->nama_pelanggan;
	// 		$insert->jenis_pelanggan = $request->jenis_pelanggan;
	// 		$insert->jenis_sertifikasi = $request->jenis_verifikasi;
	// 		$insert->id_satker = $id;
	// 		$insert->tanggal = date('Y-m-d', strtotime($request->tanggal_order));
	// 		$insert->tanggal_selesai = date('Y-m-d', strtotime($request->tanggal_selesai));
	// 		$insert->merek_sample = $request->keterangan_verifikasi;
	// 		$insert->ket_pengujian = $request->uraian_verifikasi;
	// 		$insert->uraian_pengujian = $request->keterangan_lainnya;
	// 		$insert->total_bayar = $request->total_bayar;
	// 		$insert->jml_sample = $request->jml_sertifikat;
	// 		$insert->kode_uji = "29";
	// 		$insert->st = "1";
	// 		$insert->created_by = $user_id;
	// 		$insert->tanggal_bayar = date('Y-m-d', strtotime($request->tanggal_bayar));
	// 		$insert->tanggal_pengesahan = date('Y-m-d', strtotime($tanggal_pengesahan));
	// 		$insert->save();

	// 		if ($insert->exists) {
	// 			$message = 'Halal dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Tambahkan';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'status' => 'success'
	// 			]);
	// 			event(new \App\Events\NotificationMessage($message, $user_id));
	// 			return response([
	// 				'status' => true,
	// 				'message' => 'Data berhasil di tambah',
	// 			], 200);
	// 		} else {
	// 			$message = 'Halal dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Tambahkan';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'status' => 'failed'
	// 			]);
	// 			event(new \App\Events\NotificationMessage($message, $user_id));
	// 			// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
	// 			// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
	// 			// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 			// });
	// 			return response([
	// 				'status' => false,
	// 				'message' => 'Data gagal di tambah',
	// 			], 400);
	// 		}

	// 	} else {
	// 		$tes = DB::table('rpt_uji_kalibrasi')
	// 			->where('no_berita_acara', $request->no_order)
	// 			->where('id_satker', $id)
	// 			->where('kode_uji', '29')
	// 			->update(
	// 				array(
	// 					'updated_by' => $user_id,
	// 					'nama_pelanggan' => $request->nama_pelanggan
	// 					,
	// 					'jenis_pelanggan' => $request->jenis_pelanggan,
	// 					'tanggal' => date('Y-m-d', strtotime($request->tanggal_order)),
	// 					'tanggal_selesai' => date('Y-m-d', strtotime($request->tanggal_selesai)),
	// 					'merek_sample' => $request->keterangan_verifikasi,
	// 					'ket_pengujian' => $request->uraian_verifikasi,
	// 					'uraian_pengujian' => $request->keterangan_lainnya,
	// 					'jenis_sertifikasi' => $request->jenis_verifikasi,
	// 					'total_bayar' => $request->total_bayar,
	// 					'jml_sample' => $request->jml_sertifikat,
	// 					'updated_at2' => $tgl
	// 				)
	// 			);

	// 		if ($tes >= 1) {
	// 			$message = 'Halal dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'status' => 'success'
	// 			]);
	// 			event(new \App\Events\NotificationMessage($message, $user_id));
	// 			return response([
	// 				'status' => true,
	// 				'message' => 'Data berhasil di ubah',
	// 			], 200);

	// 		} else {
	// 			$message = 'Halal dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'status' => 'failed'
	// 			]);
	// 			event(new \App\Events\NotificationMessage($message, $user_id));
	// 			// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
	// 			// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
	// 			// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 			// });
	// 			return response([
	// 				'status' => false,
	// 				'message' => 'Data gagal di ubah',
	// 			], 400);
	// 		}

	// 	}
	// }

	// public function post_nonaktif_vekolabel2($id = 0, Request $request)
	// {
	// 	$id = base64_decode($id);
	// 	$tgl = date('Y-m-d H:i:s');
	// 	$input = $request->all();
	// 	$user_id = Auth::user()->id;

	// 	$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
	// 	if ($cek_satker == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'Satker Tidak Ditemukan',
	// 				'note' => 'Satker Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'Satker Tidak Ditemukan'
	// 		], 404);
	// 	}

	// 	$user = DB::table('users')->where('id', $user_id)->first();
	// 	if ($user == null) {
	// 		NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => 'User Tidak Ditemukan',
	// 				'note' => 'User Tidak Ditemukan',
	// 				'status' => 'Failed',
	// 				'category' => 'API',
	// 				'module' => 'Verifikasi'
	// 			]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

	// 		return response()->json([
	// 			'status' => 404,
	// 			'message' => 'User Tidak Ditemukan'
	// 		], 404);
	// 	}
	// 	$token = Str::random(64);

	// 	$cek = DB::table('rpt_uji_kalibrasi')
	// 		->select(DB::raw('count(id_pengajuan) as jml'))
	// 		->where('no_berita_acara', $request->no_order)
	// 		->where('id_satker', $id)
	// 		->where('kode_uji', '29')
	// 		->first();

	// 	if ($cek->jml == 0) {

	// 	} else {
	// 		$tes = DB::table('rpt_uji_kalibrasi')
	// 			->where('no_berita_acara', $request->no_order)
	// 			->where('id_satker', $id)
	// 			->where('kode_uji', '29')
	// 			->update(array('updated_by' => $user_id, 'status' => 1, 'status_dashboard' => 0, 'updated_at2' => $tgl));

	// 		if ($tes >= 1) {
	// 			$message = 'Nonaktif Verifikasi Ekolabel dengan No order ' . $request->no_order . ' Berhasil Di ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'status' => 'success'
	// 			]);
	// 			event(new \App\Events\NotificationMessage($message, $user_id));
	// 			return response([
	// 				'status' => true,
	// 				'message' => 'berhasil',
	// 			], 200);
	// 		} else {
	// 			$message = 'Nonaktif Verifikasi Ekolabel dengan No order ' . $request->no_order . ' Gagal Di ubah';
	// 			NotificationMessage::create([
	// 				'user_id' => $user_id,
	// 				'no_order' => $request->no_order,
	// 				'pesan' => $message,
	// 				'status' => 'failed'
	// 			]);
	// 			event(new \App\Events\NotificationMessage($message, $user_id));
	// 			// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
	// 			// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
	// 			// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
	// 			// });
	// 			return response([
	// 				'status' => false,
	// 				'message' => 'gagal',
	// 			], 400);
	// 		}

	// 	}
	// }

	public function post_halal2($id = 0, Request $request)
	{

		$id = base64_decode($id);
		$tgl = date('Y-m-d H:i:s');
		$input = $request->all();
		$user_id = Auth::user()->id;

		$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
		if ($cek_satker == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Satker Tidak Ditemukan',
					'note' => 'Satker Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'HALAL'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'Satker Tidak Ditemukan'
			], 404);
		}

		$user = DB::table('users')->where('id', $user_id)->first();
		if ($user == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'User Tidak Ditemukan',
					'note' => 'User Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'HALAL'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'User Tidak Ditemukan'
			], 404);
		}
		$token = Str::random(64);

		$rules = [
			'no_order' => 'required',
			'nama_pelanggan' => 'required',
			'keterangan_uji' => 'required',
			'jml_sample' => 'integer|min:1',
			'total_bayar' => 'integer|min:0',
			'tanggal_order' => 'required|date_format:d-m-Y',
			'tanggal_selesai' => 'nullable|date_format:d-m-Y',
			'tanggal_bayar' => 'required|date_format:d-m-Y',
			'tanggal_pengesahan' => 'nullable|date_format:d-m-Y',
			'kode_negara' => 'required|integer|exists:tbl_negara,ID',
			'kode_provinsi' => 'required|integer|exists:tbl_provinsi,kode_provinsi',
			'kode_kabupaten' => 'required|integer|exists:tbl_kabupaten,kode_kabupaten',
			'jenis_pelanggan' => 'required|in:INDUSTRI,NON-INDUSTRI'
		];

		$tanggal_pengesahan = $request->tanggal_pengesahan;
		if ($tanggal_pengesahan == '' || $tanggal_pengesahan == null) {
			$tanggal_pengesahan = $request->tanggal_bayar;
		}else{
			$tanggal_pengesahan = $request->tanggal_pengesahan;
		}
		$validator = Validator::make($request->all(), $rules);
		if ($validator->fails()) {

			// Mail::send('mail.validator_api', ['salah' => $validator->errors()->first()] , function($pesan) use($user){
			// 		$pesan->to($user->email,$user->email)->subject('VALIDATOR API');
			// 		$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
			// });
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
					'note' => 'Error No Order: ' . $request->no_order . ' - '. $validator->errors()->first(),
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'HALAL'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Error No Order: ' . $request->no_order . ' '. $validator->errors()->first());
			return response()->json([
				'status' => 400,
				'message' => $validator->errors()->first()
			], 422);
		}

		$cek = DB::table('rpt_uji_kalibrasi')
			->select(DB::raw('count(id_pengajuan) as jml'))
			->where('no_berita_acara', $request->no_order)
			->where('id_satker', $id)
			->where('kode_uji', '19')
			->first();

		if ($cek->jml == 0) {
			$insert = new ApiModel;
			$insert->no_berita_acara = $request->no_order;
			$insert->nama_pelanggan = $request->nama_pelanggan;
			$insert->jenis_pelanggan = $request->jenis_pelanggan;
			$insert->id_satker = $id;
			$insert->tanggal = date('Y-m-d', strtotime($request->tanggal_order));
			$insert->tanggal_selesai = date('Y-m-d', strtotime($request->tanggal_selesai));
			$insert->merek_sample = $request->keterangan_uji;
			$insert->ket_pengujian = $request->keterangan_lainnya;
			$insert->uraian_pengujian = $request->uraian;
			$insert->total_bayar = $request->total_bayar;
			$insert->jml_sample = $request->jml_sample ?? 0;
			$insert->kode_uji = "19";
			$insert->st = "1";
			$insert->created_by = $user_id;
			$insert->tanggal_bayar = date('Y-m-d', strtotime($request->tanggal_bayar));
			$insert->tanggal_pengesahan = date('Y-m-d', strtotime($tanggal_pengesahan));
			$insert->kode_negara = $request->kode_negara;
			$insert->kode_provinsi = $request->kode_provinsi;
			$insert->kode_kabupaten = $request->kode_kabupaten;
			$insert->save();

			if ($insert->exists) {
				$message = 'HALAL dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Tambahkan';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'HALAL'
				]);
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di tambah',
				], 200);
			} else {
				$message = 'HALAL dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Tambahkan';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'HALAL'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di tambah',
				], 400);
			}

		} else {
			$tes = DB::table('rpt_uji_kalibrasi')
				->where('no_berita_acara', $request->no_order)
				->where('id_satker', $id)
				->where('kode_uji', '19')
				->update(
					array(
						'updated_by' => $user_id,
						'nama_pelanggan' => $request->nama_pelanggan,
						'tanggal_pengesahan' => date('Y-m-d', strtotime($tanggal_pengesahan)),
						'tanggal_bayar' => date('Y-m-d', strtotime($request->tanggal_bayar)),
						'jenis_pelanggan' => $request->jenis_pelanggan,
						'tanggal' => date('Y-m-d', strtotime($request->tanggal_order)),
						'tanggal_selesai' => date('Y-m-d', strtotime($request->tanggal_selesai)),
						'merek_sample' => $request->keterangan_uji,
						'ket_pengujian' => $request->keterangan_lainnya,
						'uraian_pengujian' => $request->uraian,
						'total_bayar' => $request->total_bayar,
						'jml_sample' => $request->jml_sample ?? 0,
						'kode_negara' => $request->kode_negara,
						'kode_provinsi' => $request->kode_provinsi,
						'kode_kabupaten' => $request->kode_kabupaten,
						'status_dashboard' => 0,
						'updated_at2' => $tgl
					)
				);

			if ($tes >= 1) {
				$message = 'HALAL dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'HALAL'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di ubah',
				], 200);

			} else {
				$message = 'HALAL dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'HALAL'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di ubah',
				], 400);
			}

		}
	}

	public function post_nonaktif_halal2($id = 0, Request $request)
	{
		$id = base64_decode($id);
		$tgl = date('Y-m-d H:i:s');
		$input = $request->all();
		$user_id = Auth::user()->id;

		$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
		if ($cek_satker == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'Satker Tidak Ditemukan',
					'note' => 'Satker Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'HALAL'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'Satker Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'Satker Tidak Ditemukan'
			], 404);
		}

		$user = DB::table('users')->where('id', $user_id)->first();
		if ($user == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => 'User Tidak Ditemukan',
					'note' => 'User Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'HALAL'
				]);
			// (new NatsService())->publish('notifications.'. $user_id, 'User Tidak Ditemukan');

			return response()->json([
				'status' => 404,
				'message' => 'User Tidak Ditemukan'
			], 404);
		}
		$token = Str::random(64);

		$cek = DB::table('rpt_uji_kalibrasi')
			->select(DB::raw('count(id_pengajuan) as jml'))
			->where('no_berita_acara', $request->no_order)
			->where('id_satker', $id)
			->where('kode_uji', '19')
			->first();

		if ($cek->jml == 0) {

		} else {
			$tes = DB::table('rpt_uji_kalibrasi')
				->where('no_berita_acara', $request->no_order)
				->where('id_satker', $id)
				->where('kode_uji', '19')
				->update(array('updated_by' => $user_id, 'status' => 1, 'status_dashboard' => 0, 'updated_at2' => $tgl));

			if ($tes >= 1) {
				$message = 'Non Aktif HALAL dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Berhasil Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'HALAL'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				return response([
					'status' => true,
					'message' => 'Data berhasil di ubah',
				], 200);

			} else {
				$message = 'Non Aktif HALAL dengan No order ' . $request->no_order . ' Nama ' . $request->nama_pelanggan . ' Gagal Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => $request->no_order,
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'HALAL'
				]);
				// event(new \App\Events\NotificationMessage($message, $user_id));
				// (new NatsService())->publish('notifications.'. $user_id, $message);
				// Mail::send('mail.data', ['content' => $content] , function($pesan) use($user){
				// 	$pesan->to($user->email,$user->email)->subject('API SIPPT');
				// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
				// });
				return response([
					'status' => false,
					'message' => 'Data gagal di ubah',
				], 400);
			}

		}
	}

	public function post_bayar(Request $request)
	{
		$data = file_get_contents('php://input');
		$tampung = str_replace('\r\n', '', $data);
		$tampung2 = str_replace('=', ":", $tampung);
		$array = json_decode($tampung2);

		$user_id_simponi = $array->simponi_req->data[0];
		$trx_id_simponi = $array->simponi_req->data[1];
		$kode_billing_simponi = $array->simponi_req->data[2];
		$ntpn = $array->simponi_req->data[3];
		$ntb = $array->simponi_req->data[4];
		$tgl_jam_pembayaran = $array->simponi_req->data[5];
		$bank_persepsi = $array->simponi_req->data[6];
		$channel_pembayaran = $array->simponi_req->data[7];
		$tgl_buku = $array->simponi_req->data[8];

		// dd($array);
		// $user_id_simponi = $input[0];
		// $trx_id_simponi = $input[1];
		// $kode_billing_simponi = $input[2];
		// $ntpn = $input[3];
		// $ntb = $input[4];
		// $tgl_jam_pembayaran = $input[5];
		// $bank_persepsi = $input[6];
		// $channel_pembayaran = $input[7];
		// $tgl_buku = $input[8];

		// $datablk  = $array->simponi_req->data; 
		$datablk = [
			$user_id_simponi
			,
			$trx_id_simponi
			,
			$kode_billing_simponi
			,
			$ntpn
			,
			$ntb
			,
			$tgl_jam_pembayaran
			,
			$bank_persepsi
			,
			$channel_pembayaran
			,
			$tgl_buku
		];

		$cekbill = DB::table('tbl_billing')->where('status', 0)->where('kode_billing', $kode_billing_simponi)->get()->count();
		$cekorder = DB::table('tbl_uji_kalibrasi')->where('no_billing', $kode_billing_simponi)->get()->count();
		$order = DB::table('tbl_uji_kalibrasi')->where('no_billing', $kode_billing_simponi)->first();
		$cekId = DB::table('tbl_billing')->where('kode_billing', $kode_billing_simponi)->first();

		if ($cekbill >= 1 && $cekorder >= 1) {
			DB::table('tbl_uji_kalibrasi')
				->where('no_billing', $kode_billing_simponi)
				->update(array(
					'ntpn' => $ntpn,
					'ntb' => $ntb,
					'bank_persepsi' => $bank_persepsi,
					'channel_pembayaran' => $channel_pembayaran,
					'metode_bayar' => "Langsung Kas Negara",
					'tgl_bayar' => $tgl_jam_pembayaran,
					'lunas' => 1
				));

			DB::table('tbl_billing')
				->where('kode_billing', $kode_billing_simponi)
				->update(array(
					'status' => 2
				));
			// $sel = array('tbl_approval.*', 'users.id as id_user','users.*');		
			// $next_approver = DB::table('tbl_approval')
			// 			//->select($sel)
			// 			->whereNull('tbl_approval.deleted_at')->where('urutan', 7)
			// 			->where('id_jns_uji', '=',$order->id_jenis_pengujian)			
			// 			->join('tbl_role_permissions', 'tbl_approval.role_id', '=', 'tbl_role_permissions.role_id')
			// 			->join('users', 'tbl_role_permissions.user_id', '=', 'users.id')
			// 			->get();
			// foreach ($next_approver as $key => $value) {  
			// 	$data_inbox 	= array(
			// 		'id_pengajuan'	=> $order->id_pengajuan,
			// 		'approval_by' 	=> $value->user_id,  //#
			// 		'role' 			=> $value->level, //#
			// 		'status' 		=> 1,
			// 		'urutan' 		=> 7,
			// 		'created_at'	=> date('Y-m-d H:i:s')
			// 	);
			// }							
			// DB::table('tbl_inbox')->where('id_pengajuan', $order->id_pengajuan)->update(array('status'=>3));
			// $inbox = DB::table('tbl_inbox')->insert($data_inbox);							
			$status = 3;
			$req_data = [
				"method" => "activeinquiry_v2",
				"data" => $datablk,
				"response_code" => $status
			];
			$response = '{"simponi_result": ' . json_encode($req_data) . '}';
			$data_file = array(
				'no_billing' => $kode_billing_simponi,
				'id_pengajuan' => $cekId->id_pengajuan,
				'NTB' => $ntb,
				'NTPN' => $ntpn,
				'tgl_bayar' => $tgl_jam_pembayaran,
				'file' => $response
			);
			DB::table('tbl_bayar')->insert($data_file);
		} elseif ($cekbill == 0 && $cekorder == 1) {
			$status = 2;
			$req_data = [
				"method" => "activeinquiry_v2",
				"data" => $datablk,
				"response_code" => $status
			];
		} else {
			$status = 2;
			$req_data = [
				"message" => "gagal",
				"response_code" => $status
			];
		}
		$response = '{"simponi_result": ' . json_encode($req_data) . '}';
		return json_decode(json_encode($response));

	}

	public function update_data_uji(Request $request, $id)
	{

		$check = ApiModel::firstWhere('id', $id);
		if ($check) {
			$data = ApiModel::find($id);
			$data->merek_sample = $request->input('merek_sample');
			$data->ket_pengujian = $request->input('ket_pengujian');
			$data->uraian_pengujian = $request->input('uraian_pengujian');
			$data->save();
			return response([
				'status' => true,
				'message' => 'Data berhasil di ubah',
			], 200);
		} else {

			return response([
				'status' => false,
				'message' => 'Data Tidak ditemukan'
			], 404);
		}
	}

	public function update_data_kalibrasi(Request $request, $id)
	{

		$check = ApiModel::firstWhere('id', $id);
		if ($check) {
			$data = BarangModel::find($id);
			$data->merek_sample = $request->input('merek_sample');
			$data->ket_pengujian = $request->input('ket_pengujian');
			$data->uraian_pengujian = $request->input('uraian_pengujian');
			$data->save();
			return response([
				'status' => true,
				'message' => 'Data berhasil di ubah',
			], 200);
		} else {

			return response([
				'status' => false,
				'message' => 'Data Tidak ditemukan'
			], 404);
		}
	}

	public function delete($id)
	{
		$check = ApiModel::firstWhere('id_pengajuan', $id);
		if ($check) {
			ApiModel::destroy($id);
			return response([
				'status' => true,
				'message' => 'Data Dihapus',
			], 200);
		} else {
			return response([
				'status' => false,
				'message' => 'Kode Tidak ditemukan'
			], 404);
		}
	}

	public function test($id)
	{
		ini_set('max_execution_time', 0);

		$id_pengajuan = $id;

		$idsatker = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->first();
		$datasatker = DB::table('tbl_satuankerja')->where('tbl_satuankerja.id_satker', $idsatker->id_satker)->first();
		$Kodesatker = $datasatker->KDSATKER;

		$cekbill = DB::table('tbl_billing')->select('trx_id', 'kode_billing')->where('id_pengajuan', $id_pengajuan)->orderBy('id', 'DESC')->first();

		$simponi_url = 'http://10.242.17.238/index.php/api/simponi/index/format/json';
		$bill = [
			$cekbill->trx_id,   //TR ID Kl
			"8295790",  //User ID
			"SIBskji47g55#%a", //Password
			$cekbill->kode_billing,  //kode billing 
			"019",   //kode KL
			"07",   //kode eselon
			$Kodesatker  //kode satker
		];

		$client = new \GuzzleHttp\Client();
		$response = $client->post($simponi_url, [
			'form_params' => [
				'simponi_req' => '{"method": "inquirybilling_v2","data": ' . json_encode($bill) . '}',
			],
		]);

		$hasil = $response->getBody();
		$array = json_decode($hasil);

		return response()->json($array);

	}

	function redundan()
	{
		ini_set('max_execution_time', 0);
		$array = DB::table('rpt_uji_kalibrasi')->selectRaw("no_berita_acara,id_satker,count(no_berita_acara)")->groupBY('no_berita_acara', 'id_satker')->having('COUNT(no_berita_acara)', '>', 1)->limit(880)->get();
		$array2 = [];

		foreach ($array as $row) {
			$array2[] = DB::table('rpt_uji_kalibrasi')->selectRaw("id_pengajuan,no_berita_acara")->where('no_berita_acara', $row->no_berita_acara)->get();
		}

		$del = [];
		for ($i = 0; $i < count($array2); $i++) {
			for ($x = 1; $x < count($array2[$i]); $x++) {
				$del[] = DB::table("rpt_uji_kalibrasi")->where("id_pengajuan", $array2[$i][$x]->id_pengajuan)->delete();
			}
		}

		return response()->json($del);
	}

	function cek_simponi_100()
	{
		ini_set('max_execution_time', 0);
		$cekbill = DB::table('tbl_billing')
			->select('tbl_billing.trx_id', 'tbl_billing.kode_billing', 'tbl_uji_kalibrasi.id_pengajuan')
			->join('tbl_uji_kalibrasi', 'tbl_uji_kalibrasi.no_billing', 'tbl_billing.kode_billing')
			->where('tbl_billing.status', '0')
			->where('tbl_uji_kalibrasi.lunas', '1')
			->orderBy('id', 'DESC')->limit(100)->get();

		$simponi_url = env('SIMPONI_URL');
		$array2 = [];

		foreach ($cekbill as $row) {
			$bill = [
				$row->trx_id,   //TR ID Kl
				env('SIMPONI_USER'),  //User ID
				"SIBskji47g55#%a", //Password
				$row->kode_billing,  //kode billing 
				"019",   //kode KL
				"07",   //kode eselon
				"248920"  //kode satker -> palembang
			];

			$client = new \GuzzleHttp\Client();
			$response = $client->post($simponi_url, [
				'form_params' => [
					'simponi_req' => '{"method": "inquirybilling_v2","data": ' . json_encode($bill) . '}',
				],
			]);

			// $hasil = '{"method":"inquirybilling_v2","data":["2022051327495215","58280","SIBskji47g55#%a","820220513241495","019","07","247246"],"response":{"code":"00","message":"Sukses.","data":["2022051327505040","59649166769","60D291F085CC38CF","2022-05-13 14:06:32","520008000990","7014","2022-05-13 00:00:00"]}}';

			$hasil = $response->getBody();
			$array = json_decode($hasil);
			// $kode = $array->code; 
			if ($array->response->code == '00') {
				$update = DB::table('tbl_uji_kalibrasi')
					->where('id_pengajuan', $row->id_pengajuan)
					->update(array(
						'ntb' => $array->response->data[1],
						'ntpn' => $array->response->data[2],
						'bank_persepsi' => $array->response->data[4],
						'channel_pembayaran' => $array->response->data[5],
						'metode_bayar' => "Langsung Kas Negara",
						'tgl_bayar' => $array->response->data[3]
					));
				$data_file = array(
					'no_billing' => $row->kode_billing,
					'id_pengajuan' => $row->id_pengajuan,
					'NTB' => $array->response->data[1],
					'NTPN' => $array->response->data[2],
					'tgl_bayar' => $array->response->data[3],
					'file' => $array
				);
				DB::table('tbl_bayar')->insert($data_file);

				// DB::table('tbl_uji_kalibrasi')
				// ->where('no_billing',$row->kode_billing)
				// ->update(array(
				// 	'ntpn'=>$array->response->data[2],
				// 	'ntb' => $array->response->data[1],
				// 	'bank_persepsi'=>$array->response->data[4],
				// 	'channel_pembayaran'=>$array->response->data[5],
				// 	'metode_bayar'=>"Langsung Kas Negara",
				// 	'tgl_bayar' => $array->response->data[3],
				// 	'lunas'=>1
				// ));

				DB::table('tbl_billing')
					->where('kode_billing', $row->kode_billing)
					->update(array(
						'status' => 2
					));

			}
		}

		return response()->json([
			'message' => 'cek'
		]);
	}

	function cek_api(Request $request)
	{
		ini_set('max_execution_time', 0);
		$satker = $request->satker;
		$mulai = $request->mulai;
		$akhir = $request->akhir;

		$data_satker = DB::table('tbl_satuankerja')->select('nama_satker', 'singkatan')->where('id_satker', $satker)->first();
		$data['satker'] = [
			'nama' => $data_satker->nama_satker,
			'singkatan' => $data_satker->singkatan
		];

		$pengujian = DB::table('tbl_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('status', '4')
			->where('kode_uji', '01')
			->whereRaw("created_at BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$pengujian_api = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '01')
			->where('st', '1')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$pengujian_upload = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '01')
			->where('st', '2')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$pengujian_nan = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '01')
			->whereNotIn('st', [1, 2])
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		///////////////////////////////
		$pengujian_bayar = DB::table('tbl_uji_kalibrasi')
			->selectRaw('SUM(total_bayar) as bayar')
			->where('id_satker', $satker)
			->where('status', '4')
			->where('kode_uji', '01')
			->whereRaw("created_at BETWEEN '$mulai' and '$akhir' ")
			->first();
		$pengujian_api_bayar = DB::table('rpt_uji_kalibrasi')
			->selectRaw('SUM(total_bayar) as bayar')
			->where('id_satker', $satker)
			->where('kode_uji', '01')
			->where('st', '1')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		$pengujian_upload_bayar = DB::table('rpt_uji_kalibrasi')
			->selectRaw('SUM(total_bayar) as bayar')
			->where('id_satker', $satker)
			->where('kode_uji', '01')
			->where('st', '2')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		$pengujian_nan_bayar = DB::table('rpt_uji_kalibrasi')
			->selectRaw('SUM(total_bayar) as bayar')
			->where('id_satker', $satker)
			->where('kode_uji', '01')
			->whereNotIn('st', [1, 2])
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		///////////////////////////////
		$data['pengujian'] = [
			'transaksi' => $pengujian,
			'api' => $pengujian_api,
			'upload' => $pengujian_upload,
			'nan' => $pengujian_nan,
			'transaksi_bayar' => $pengujian_bayar->bayar ?? 0,
			'api_bayar' => $pengujian_api_bayar->bayar ?? 0,
			'upload_bayar' => $pengujian_upload_bayar->bayar ?? 0,
			'nan_bayar' => $pengujian_nan_bayar->bayar ?? 0
		];

		$uji_profisiensi = DB::table('tbl_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('status', '4')
			->where('kode_uji', '16')
			->whereRaw("created_at BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$uji_profisiensi_api = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '16')
			->where('st', '1')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$uji_profisiensi_upload = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '16')
			->where('st', '2')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$uji_profisiensi_nan = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '16')
			->whereNotIn('st', [1, 2])
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		///////////////////////////////
		$uji_profisiensi_bayar = DB::table('tbl_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('status', '4')
			->where('kode_uji', '16')
			->whereRaw("created_at BETWEEN '$mulai' and '$akhir' ")
			->first();
		$uji_profisiensi_api_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '16')
			->where('st', '1')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		$uji_profisiensi_upload_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '16')
			->where('st', '2')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		$uji_profisiensi_nan_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '16')
			->whereNotIn('st', [1, 2])
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		///////////////////////////////
		$data['uji_profisiensi'] = [
			'transaksi' => $uji_profisiensi,
			'api' => $uji_profisiensi_api,
			'upload' => $uji_profisiensi_upload,
			'nan' => $uji_profisiensi_nan,
			'transaksi_bayar' => $uji_profisiensi->bayar ?? 0,
			'api_bayar' => $uji_profisiensi_api->bayar ?? 0,
			'upload_bayar' => $uji_profisiensi_upload->bayar ?? 0,
			'nan_bayar' => $uji_profisiensi_nan->bayar ?? 0
		];

		$bahan_acuan = DB::table('tbl_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('status', '4')
			->where('kode_uji', '17')
			->whereRaw("created_at BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$bahan_acuan_api = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '17')
			->where('st', '1')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$bahan_acuan_upload = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '17')
			->where('st', '2')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$bahan_acuan_nan = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '17')
			->whereNotIn('st', [1, 2])
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		///////////////////////////////
		$bahan_acuan_bayar = DB::table('tbl_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('status', '4')
			->where('kode_uji', '17')
			->whereRaw("created_at BETWEEN '$mulai' and '$akhir' ")
			->first();
		$bahan_acuan_api_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '17')
			->where('st', '1')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		$bahan_acuan_upload_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '17')
			->where('st', '2')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		$bahan_acuan_nan_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '17')
			->whereNotIn('st', [1, 2])
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		///////////////////////////////
		$data['bahan_acuan'] = [
			'transaksi' => $bahan_acuan,
			'api' => $bahan_acuan_api,
			'upload' => $bahan_acuan_upload,
			'nan' => $bahan_acuan_nan,
			'transaksi_bayar' => $bahan_acuan->bayar ?? 0,
			'api_bayar' => $bahan_acuan_api->bayar ?? 0,
			'upload_bayar' => $bahan_acuan_upload->bayar ?? 0,
			'nan_bayar' => $bahan_acuan_nan->bayar ?? 0
		];

		$kalibrasi = DB::table('tbl_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('status', '4')
			->where('kode_uji', '03')
			->whereRaw("created_at BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$kalibrasi_api = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '03')
			->where('st', '1')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$kalibrasi_upload = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '03')
			->where('st', '2')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$kalibrasi_nan = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '03')
			->whereNotIn('st', [1, 2])
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		///////////////////////////////
		$kalibrasi_bayar = DB::table('tbl_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('status', '4')
			->where('kode_uji', '03')
			->whereRaw("created_at BETWEEN '$mulai' and '$akhir' ")
			->first();
		$kalibrasi_api_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '03')
			->where('st', '1')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		$kalibrasi_upload_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '03')
			->where('st', '2')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		$kalibrasi_nan_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '03')
			->whereNotIn('st', [1, 2])
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		///////////////////////////////
		$data['kalibrasi'] = [
			'transaksi' => $kalibrasi,
			'api' => $kalibrasi_api,
			'upload' => $kalibrasi_upload,
			'nan' => $kalibrasi_nan,
			'transaksi_bayar' => $kalibrasi->bayar ?? 0,
			'api_bayar' => $kalibrasi_api->bayar ?? 0,
			'upload_bayar' => $kalibrasi_upload->bayar ?? 0,
			'nan_bayar' => $kalibrasi_nan->bayar ?? 0
		];

		$sertifikasi = DB::table('tbl_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('status', '4')
			->where('kode_uji', '05')
			->whereRaw("created_at BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$sertifikasi_api = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '05')
			->where('st', '1')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$sertifikasi_upload = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '05')
			->where('st', '2')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$sertifikasi_nan = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '05')
			->whereNotIn('st', [1, 2])
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		///////////////////////////////
		$sertifikasi_bayar = DB::table('tbl_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('status', '4')
			->where('kode_uji', '05')
			->whereRaw("created_at BETWEEN '$mulai' and '$akhir' ")
			->first();
		$sertifikasi_api_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '05')
			->where('st', '1')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		$sertifikasi_upload_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '05')
			->where('st', '2')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		$sertifikasi_nan_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '05')
			->whereNotIn('st', [1, 2])
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		///////////////////////////////
		$data['sertifikasi'] = [
			'transaksi' => $sertifikasi,
			'api' => $sertifikasi_api,
			'upload' => $sertifikasi_upload,
			'nan' => $sertifikasi_nan,
			'transaksi_bayar' => $sertifikasi->bayar ?? 0,
			'api_bayar' => $sertifikasi_api->bayar ?? 0,
			'upload_bayar' => $sertifikasi_upload->bayar ?? 0,
			'nan_bayar' => $sertifikasi_nan->bayar ?? 0
		];

		$verifikasi = DB::table('tbl_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('status', '4')
			->where('kode_uji', '18')
			->whereRaw("created_at BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$verifikasi_api = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '18')
			->where('st', '1')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$verifikasi_upload = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '18')
			->where('st', '2')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$verifikasi_nan = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '18')
			->whereNotIn('st', [1, 2])
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		///////////////////////////////
		$verifikasi_bayar = DB::table('tbl_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('status', '4')
			->where('kode_uji', '18')
			->whereRaw("created_at BETWEEN '$mulai' and '$akhir' ")
			->first();
		$verifikasi_api_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '18')
			->where('st', '1')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		$verifikasi_upload_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '18')
			->where('st', '2')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		$verifikasi_nan_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '18')
			->whereNotIn('st', [1, 2])
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		///////////////////////////////
		$data['verifikasi'] = [
			'transaksi' => $verifikasi,
			'api' => $verifikasi_api,
			'upload' => $verifikasi_upload,
			'nan' => $verifikasi_nan,
			'transaksi_bayar' => $verifikasi->bayar ?? 0,
			'api_bayar' => $verifikasi_api->bayar ?? 0,
			'upload_bayar' => $verifikasi_upload->bayar ?? 0,
			'nan_bayar' => $verifikasi_nan->bayar ?? 0
		];

		$halal = DB::table('tbl_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('status', '4')
			->where('kode_uji', '19')
			->whereRaw("created_at BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$halal_api = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '19')
			->where('st', '1')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$halal_upload = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '19')
			->where('st', '2')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$halal_nan = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '19')
			->whereNotIn('st', [1, 2])
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		///////////////////////////////
		$halal_bayar = DB::table('tbl_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('status', '4')
			->where('kode_uji', '19')
			->whereRaw("created_at BETWEEN '$mulai' and '$akhir' ")
			->first();
		$halal_api_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '19')
			->where('st', '1')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		$halal_upload_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '19')
			->where('st', '2')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		$halal_nan_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '19')
			->whereNotIn('st', [1, 2])
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		///////////////////////////////
		$data['halal'] = [
			'transaksi' => $halal,
			'api' => $halal_api,
			'upload' => $halal_upload,
			'nan' => $halal_nan,
			'transaksi_bayar' => $halal->bayar ?? 0,
			'api_bayar' => $halal_api->bayar ?? 0,
			'upload_bayar' => $halal_upload->bayar ?? 0,
			'nan_bayar' => $halal_nan->bayar ?? 0
		];

		$pelatihan = DB::table('tbl_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('status', '4')
			->where('kode_uji', '06')
			->whereRaw("created_at BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$pelatihan_api = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '06')
			->where('st', '1')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$pelatihan_upload = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '06')
			->where('st', '2')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$pelatihan_nan = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '06')
			->whereNotIn('st', [1, 2])
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		///////////////////////////////
		$pelatihan_bayar = DB::table('tbl_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('status', '4')
			->where('kode_uji', '06')
			->whereRaw("created_at BETWEEN '$mulai' and '$akhir' ")
			->first();
		$pelatihan_api_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '06')
			->where('st', '1')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		$pelatihan_upload_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '06')
			->where('st', '2')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		$pelatihan_nan_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '06')
			->whereNotIn('st', [1, 2])
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		///////////////////////////////
		$data['pelatihan'] = [
			'transaksi' => $pelatihan,
			'api' => $pelatihan_api,
			'upload' => $pelatihan_upload,
			'nan' => $pelatihan_nan,
			'transaksi_bayar' => $pelatihan->bayar ?? 0,
			'api_bayar' => $pelatihan_api->bayar ?? 0,
			'upload_bayar' => $pelatihan_upload->bayar ?? 0,
			'nan_bayar' => $pelatihan_nan->bayar ?? 0
		];

		$inspeksi_teknis = DB::table('tbl_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('status', '4')
			->where('kode_uji', '07')
			->whereRaw("created_at BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$inspeksi_teknis_api = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '07')
			->where('st', '1')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$inspeksi_teknis_upload = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '07')
			->where('st', '2')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$inspeksi_teknis_nan = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '07')
			->whereNotIn('st', [1, 2])
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		///////////////////////////////
		$inspeksi_teknis_bayar = DB::table('tbl_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('status', '4')
			->where('kode_uji', '07')
			->whereRaw("created_at BETWEEN '$mulai' and '$akhir' ")
			->first();
		$inspeksi_teknis_api_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '07')
			->where('st', '1')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		$inspeksi_teknis_upload_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '07')
			->where('st', '2')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		$inspeksi_teknis_nan_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '07')
			->whereNotIn('st', [1, 2])
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		///////////////////////////////
		$data['inspeksi_teknis'] = [
			'transaksi' => $inspeksi_teknis,
			'api' => $inspeksi_teknis_api,
			'upload' => $inspeksi_teknis_upload,
			'nan' => $inspeksi_teknis_nan,
			'transaksi_bayar' => $inspeksi_teknis->bayar ?? 0,
			'api_bayar' => $inspeksi_teknis_api->bayar ?? 0,
			'upload_bayar' => $inspeksi_teknis_upload->bayar ?? 0,
			'nan_bayar' => $inspeksi_teknis_nan->bayar ?? 0
		];

		$teknologi_proses_mesin = DB::table('tbl_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('status', '4')
			->where('kode_uji', '08')
			->whereRaw("created_at BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$teknologi_proses_mesin_api = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '08')
			->where('st', '1')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$teknologi_proses_mesin_upload = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '08')
			->where('st', '2')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$teknologi_proses_mesin_nan = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '08')
			->whereNotIn('st', [1, 2])
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		///////////////////////////////
		$teknologi_proses_mesin_bayar = DB::table('tbl_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('status', '4')
			->where('kode_uji', '08')
			->whereRaw("created_at BETWEEN '$mulai' and '$akhir' ")
			->first();
		$teknologi_proses_mesin_api_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '08')
			->where('st', '1')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		$teknologi_proses_mesin_upload_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '08')
			->where('st', '2')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		$teknologi_proses_mesin_nan_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '08')
			->whereNotIn('st', [1, 2])
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		///////////////////////////////
		$data['teknologi_proses_mesin'] = [
			'transaksi' => $teknologi_proses_mesin,
			'api' => $teknologi_proses_mesin_api,
			'upload' => $teknologi_proses_mesin_upload,
			'nan' => $teknologi_proses_mesin_nan,
			'transaksi_bayar' => $teknologi_proses_mesin->bayar ?? 0,
			'api_bayar' => $teknologi_proses_mesin_api->bayar ?? 0,
			'upload_bayar' => $teknologi_proses_mesin_upload->bayar ?? 0,
			'nan_bayar' => $teknologi_proses_mesin_nan->bayar ?? 0
		];

		$konsultansi = DB::table('tbl_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('status', '4')
			->where('kode_uji', '09')
			->whereRaw("created_at BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$konsultansi_api = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '09')
			->where('st', '1')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$konsultansi_upload = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '09')
			->where('st', '2')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$konsultansi_nan = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '09')
			->whereNotIn('st', [1, 2])
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		///////////////////////////////
		$konsultansi_bayar = DB::table('tbl_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('status', '4')
			->where('kode_uji', '09')
			->whereRaw("created_at BETWEEN '$mulai' and '$akhir' ")
			->first();
		$konsultansi_api_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '09')
			->where('st', '1')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		$konsultansi_upload_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '09')
			->where('st', '2')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		$konsultansi_nan_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '09')
			->whereNotIn('st', [1, 2])
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		///////////////////////////////
		$data['konsultansi'] = [
			'transaksi' => $konsultansi,
			'api' => $konsultansi_api,
			'upload' => $konsultansi_upload,
			'nan' => $konsultansi_nan,
			'transaksi_bayar' => $konsultansi->bayar ?? 0,
			'api_bayar' => $konsultansi_api->bayar ?? 0,
			'upload_bayar' => $konsultansi_upload->bayar ?? 0,
			'nan_bayar' => $konsultansi_nan->bayar ?? 0
		];

		$rancang_bangun = DB::table('tbl_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('status', '4')
			->where('kode_uji', '15')
			->whereRaw("created_at BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$rancang_bangun_api = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '15')
			->where('st', '1')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$rancang_bangun_upload = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '15')
			->where('st', '2')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$rancang_bangun_nan = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '15')
			->whereNotIn('st', [1, 2])
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		///////////////////////////////
		$rancang_bangun_bayar = DB::table('tbl_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('status', '4')
			->where('kode_uji', '15')
			->whereRaw("created_at BETWEEN '$mulai' and '$akhir' ")
			->first();
		$rancang_bangun_api_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '15')
			->where('st', '1')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		$rancang_bangun_upload_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '15')
			->where('st', '2')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		$rancang_bangun_nan_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '15')
			->whereNotIn('st', [1, 2])
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		///////////////////////////////
		$data['rancang_bangun'] = [
			'transaksi' => $rancang_bangun,
			'api' => $rancang_bangun_api,
			'upload' => $rancang_bangun_upload,
			'nan' => $rancang_bangun_nan,
			'transaksi_bayar' => $rancang_bangun->bayar ?? 0,
			'api_bayar' => $rancang_bangun_api->bayar ?? 0,
			'upload_bayar' => $rancang_bangun_upload->bayar ?? 0,
			'nan_bayar' => $rancang_bangun_nan->bayar ?? 0
		];

		$inkubator = DB::table('tbl_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('status', '4')
			->where('kode_uji', '10')
			->whereRaw("created_at BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$inkubator_api = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '10')
			->where('st', '1')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$inkubator_upload = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '10')
			->where('st', '2')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$inkubator_nan = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '10')
			->whereNotIn('st', [1, 2])
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		///////////////////////////////
		$inkubator_bayar = DB::table('tbl_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('status', '4')
			->where('kode_uji', '10')
			->whereRaw("created_at BETWEEN '$mulai' and '$akhir' ")
			->first();
		$inkubator_api_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '10')
			->where('st', '1')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		$inkubator_upload_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '10')
			->where('st', '2')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		$inkubator_nan_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '10')
			->whereNotIn('st', [1, 2])
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		///////////////////////////////
		$data['inkubator'] = [
			'transaksi' => $inkubator,
			'api' => $inkubator_api,
			'upload' => $inkubator_upload,
			'nan' => $inkubator_nan,
			'transaksi_bayar' => $inkubator->bayar ?? 0,
			'api_bayar' => $inkubator_api->bayar ?? 0,
			'upload_bayar' => $inkubator_upload->bayar ?? 0,
			'nan_bayar' => $inkubator_nan->bayar ?? 0
		];

		$teknologi_informasi = DB::table('tbl_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('status', '4')
			->where('kode_uji', '11')
			->whereRaw("created_at BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$teknologi_informasi_api = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '11')
			->where('st', '1')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$teknologi_informasi_upload = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '11')
			->where('st', '2')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$teknologi_informasi_nan = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '11')
			->whereNotIn('st', [1, 2])
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		///////////////////////////////
		$teknologi_informasi_bayar = DB::table('tbl_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('status', '4')
			->where('kode_uji', '11')
			->whereRaw("created_at BETWEEN '$mulai' and '$akhir' ")
			->first();
		$teknologi_informasi_api_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '11')
			->where('st', '1')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		$teknologi_informasi_upload_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '11')
			->where('st', '2')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		$teknologi_informasi_nan_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '11')
			->whereNotIn('st', [1, 2])
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		///////////////////////////////
		$data['teknologi_informasi'] = [
			'transaksi' => $teknologi_informasi,
			'api' => $teknologi_informasi_api,
			'upload' => $teknologi_informasi_upload,
			'nan' => $teknologi_informasi_nan,
			'transaksi_bayar' => $teknologi_informasi->bayar ?? 0,
			'api_bayar' => $teknologi_informasi_api->bayar ?? 0,
			'upload_bayar' => $teknologi_informasi_upload->bayar ?? 0,
			'nan_bayar' => $teknologi_informasi_nan->bayar ?? 0
		];

		$jasa_lainnya = DB::table('tbl_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('status', '4')
			->where('kode_uji', '12')
			->whereRaw("created_at BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$jasa_lainnya_api = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '12')
			->where('st', '1')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$jasa_lainnya_upload = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '12')
			->where('st', '2')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		$jasa_lainnya_nan = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->where('kode_uji', '12')
			->whereNotIn('st', [1, 2])
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->get()->count();
		///////////////////////////////
		$jasa_lainnya_bayar = DB::table('tbl_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('status', '4')
			->where('kode_uji', '12')
			->whereRaw("created_at BETWEEN '$mulai' and '$akhir' ")
			->first();
		$jasa_lainnya_api_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '12')
			->where('st', '1')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		$jasa_lainnya_upload_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '12')
			->where('st', '2')
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		$jasa_lainnya_nan_bayar = DB::table('rpt_uji_kalibrasi')
			->where('id_satker', $satker)
			->selectRaw('SUM(total_bayar) as bayar')
			->where('kode_uji', '12')
			->whereNotIn('st', [1, 2])
			->whereRaw("tanggal BETWEEN '$mulai' and '$akhir' ")
			->first();
		///////////////////////////////
		$data['jasa_lainnya'] = [
			'transaksi' => $jasa_lainnya,
			'api' => $jasa_lainnya_api,
			'upload' => $jasa_lainnya_upload,
			'nan' => $jasa_lainnya_nan,
			'transaksi_bayar' => $jasa_lainnya->bayar ?? 0,
			'api_bayar' => $jasa_lainnya_api->bayar ?? 0,
			'upload_bayar' => $jasa_lainnya_upload->bayar ?? 0,
			'nan_bayar' => $jasa_lainnya_nan->bayar ?? 0
		];

		echo "satker : \n";
		echo "  nama : " . $data['satker']['nama'] . "\n";
		echo "  singkatan : " . $data['satker']['singkatan'] . "\n";
		echo "\n";

		echo "pengujian :\n";
		echo "  transaksi : " . $data['pengujian']['transaksi'] . "\n";
		echo "  transaksi Total Bayar: " . $data['pengujian']['transaksi_bayar'] . "\n";
		echo "  api : " . $data['pengujian']['api'] . "\n";
		echo "  api Total Bayar: " . $data['pengujian']['api_bayar'] . "\n";
		echo "  upload : " . $data['pengujian']['upload'] . "\n";
		echo "  upload Total Bayar: " . $data['pengujian']['upload_bayar'] . "\n";
		echo "  nan : " . $data['pengujian']['nan'] . "\n";
		echo "  nan Total Bayar: " . $data['pengujian']['nan_bayar'] . "\n";
		echo "\n";

		echo "uji_profisiensi :\n";
		echo "  transaksi : " . $data['uji_profisiensi']['transaksi'] . "\n";
		echo "  transaksi Total Bayar : " . $data['uji_profisiensi']['transaksi_bayar'] . "\n";
		echo "  api : " . $data['uji_profisiensi']['api'] . "\n";
		echo "  api Total Bayar : " . $data['uji_profisiensi']['api_bayar'] . "\n";
		echo "  upload : " . $data['uji_profisiensi']['upload'] . "\n";
		echo "  upload Total Bayar : " . $data['uji_profisiensi']['upload_bayar'] . "\n";
		echo "  nan : " . $data['uji_profisiensi']['nan'] . "\n";
		echo "  nan Total Bayar : " . $data['uji_profisiensi']['nan_bayar'] . "\n";
		echo "\n";

		echo "bahan_acuan :\n";
		echo "  transaksi : " . $data['bahan_acuan']['transaksi'] . "\n";
		echo "  transaksi Total Bayar : " . $data['bahan_acuan']['transaksi_bayar'] . "\n";
		echo "  api : " . $data['bahan_acuan']['api'] . "\n";
		echo "  api Total Bayar : " . $data['bahan_acuan']['api_bayar'] . "\n";
		echo "  upload : " . $data['bahan_acuan']['upload'] . "\n";
		echo "  upload Total Bayar : " . $data['bahan_acuan']['upload_bayar'] . "\n";
		echo "  nan : " . $data['bahan_acuan']['nan'] . "\n";
		echo "  nan Total Bayar : " . $data['bahan_acuan']['nan_bayar'] . "\n";
		echo "\n";

		echo "kalibrasi :\n";
		echo "  transaksi : " . $data['kalibrasi']['transaksi'] . "\n";
		echo "  transaksi Total Bayar : " . $data['kalibrasi']['transaksi_bayar'] . "\n";
		echo "  api : " . $data['kalibrasi']['api'] . "\n";
		echo "  api Total Bayar : " . $data['kalibrasi']['api_bayar'] . "\n";
		echo "  upload : " . $data['kalibrasi']['upload'] . "\n";
		echo "  upload Total Bayar : " . $data['kalibrasi']['upload_bayar'] . "\n";
		echo "  nan : " . $data['kalibrasi']['nan'] . "\n";
		echo "  nan Total Bayar : " . $data['kalibrasi']['nan_bayar'] . "\n";
		echo "\n";

		echo "sertifikasi :\n";
		echo "  transaksi : " . $data['sertifikasi']['transaksi'] . "\n";
		echo "  transaksi Total Bayar : " . $data['sertifikasi']['transaksi_bayar'] . "\n";
		echo "  api : " . $data['sertifikasi']['api'] . "\n";
		echo "  api Total Bayar : " . $data['sertifikasi']['api_bayar'] . "\n";
		echo "  upload : " . $data['sertifikasi']['upload'] . "\n";
		echo "  upload Total Bayar : " . $data['sertifikasi']['upload_bayar'] . "\n";
		echo "  nan : " . $data['sertifikasi']['nan'] . "\n";
		echo "  nan Total Bayar : " . $data['sertifikasi']['nan_bayar'] . "\n";
		echo "\n";

		echo "verifikasi :\n";
		echo "  transaksi : " . $data['verifikasi']['transaksi'] . "\n";
		echo "  transaksi Total Bayar : " . $data['verifikasi']['transaksi_bayar'] . "\n";
		echo "  api : " . $data['verifikasi']['api'] . "\n";
		echo "  api Total Bayar : " . $data['verifikasi']['api_bayar'] . "\n";
		echo "  upload : " . $data['verifikasi']['upload'] . "\n";
		echo "  upload Total Bayar : " . $data['verifikasi']['upload_bayar'] . "\n";
		echo "  nan : " . $data['verifikasi']['nan'] . "\n";
		echo "  nan Total Bayar : " . $data['verifikasi']['nan_bayar'] . "\n";
		echo "\n";

		echo "halal :\n";
		echo "  transaksi : " . $data['halal']['transaksi'] . "\n";
		echo "  transaksi Total Bayar : " . $data['halal']['transaksi_bayar'] . "\n";
		echo "  api : " . $data['halal']['api'] . "\n";
		echo "  api Total Bayar : " . $data['halal']['api_bayar'] . "\n";
		echo "  upload : " . $data['halal']['upload'] . "\n";
		echo "  upload Total Bayar : " . $data['halal']['upload_bayar'] . "\n";
		echo "  nan : " . $data['halal']['nan'] . "\n";
		echo "  nan Total Bayar : " . $data['halal']['nan_bayar'] . "\n";
		echo "\n";

		echo "pelatihan :\n";
		echo "  transaksi : " . $data['pelatihan']['transaksi'] . "\n";
		echo "  transaksi Total Bayar : " . $data['pelatihan']['transaksi_bayar'] . "\n";
		echo "  api : " . $data['pelatihan']['api'] . "\n";
		echo "  api Total Bayar : " . $data['pelatihan']['api_bayar'] . "\n";
		echo "  upload : " . $data['pelatihan']['upload'] . "\n";
		echo "  upload Total Bayar : " . $data['pelatihan']['upload_bayar'] . "\n";
		echo "  nan : " . $data['pelatihan']['nan'] . "\n";
		echo "  nan Total Bayar : " . $data['pelatihan']['nan_bayar'] . "\n";
		echo "\n";

		echo "inspeksi_teknis :\n";
		echo "  transaksi : " . $data['inspeksi_teknis']['transaksi'] . "\n";
		echo "  transaksi Total Bayar : " . $data['inspeksi_teknis']['transaksi_bayar'] . "\n";
		echo "  api : " . $data['inspeksi_teknis']['api'] . "\n";
		echo "  api Total Bayar : " . $data['inspeksi_teknis']['api_bayar'] . "\n";
		echo "  upload : " . $data['inspeksi_teknis']['upload'] . "\n";
		echo "  upload Total Bayar : " . $data['inspeksi_teknis']['upload_bayar'] . "\n";
		echo "  nan : " . $data['inspeksi_teknis']['nan'] . "\n";
		echo "  nan Total Bayar : " . $data['inspeksi_teknis']['nan_bayar'] . "\n";
		echo "\n";

		echo "teknologi_proses_mesin :\n";
		echo "  transaksi : " . $data['teknologi_proses_mesin']['transaksi'] . "\n";
		echo "  transaksi Total Bayar : " . $data['teknologi_proses_mesin']['transaksi_bayar'] . "\n";
		echo "  api : " . $data['teknologi_proses_mesin']['api'] . "\n";
		echo "  api Total Bayar : " . $data['teknologi_proses_mesin']['api_bayar'] . "\n";
		echo "  upload : " . $data['teknologi_proses_mesin']['upload'] . "\n";
		echo "  upload Total Bayar : " . $data['teknologi_proses_mesin']['upload_bayar'] . "\n";
		echo "  nan : " . $data['teknologi_proses_mesin']['nan'] . "\n";
		echo "  nan Total Bayar : " . $data['teknologi_proses_mesin']['nan_bayar'] . "\n";
		echo "\n";

		echo "konsultansi :\n";
		echo "  transaksi : " . $data['konsultansi']['transaksi'] . "\n";
		echo "  transaksi Total Bayar : " . $data['konsultansi']['transaksi_bayar'] . "\n";
		echo "  api : " . $data['konsultansi']['api'] . "\n";
		echo "  api Total Bayar : " . $data['konsultansi']['api_bayar'] . "\n";
		echo "  upload : " . $data['konsultansi']['upload'] . "\n";
		echo "  upload Total Bayar : " . $data['konsultansi']['upload_bayar'] . "\n";
		echo "  nan : " . $data['konsultansi']['nan'] . "\n";
		echo "  nan Total Bayar : " . $data['konsultansi']['nan_bayar'] . "\n";
		echo "\n";

		echo "rancang_bangun :\n";
		echo "  transaksi : " . $data['rancang_bangun']['transaksi'] . "\n";
		echo "  transaksi Total Bayar : " . $data['rancang_bangun']['transaksi_bayar'] . "\n";
		echo "  api : " . $data['rancang_bangun']['api'] . "\n";
		echo "  api Total Bayar : " . $data['rancang_bangun']['api_bayar'] . "\n";
		echo "  upload : " . $data['rancang_bangun']['upload'] . "\n";
		echo "  upload Total Bayar : " . $data['rancang_bangun']['upload_bayar'] . "\n";
		echo "  nan : " . $data['rancang_bangun']['nan'] . "\n";
		echo "  nan Total Bayar : " . $data['rancang_bangun']['nan_bayar'] . "\n";
		echo "\n";

		echo "inkubator :\n";
		echo "  transaksi : " . $data['inkubator']['transaksi'] . "\n";
		echo "  transaksi Total Bayar : " . $data['inkubator']['transaksi_bayar'] . "\n";
		echo "  api : " . $data['inkubator']['api'] . "\n";
		echo "  api Total Bayar : " . $data['inkubator']['api_bayar'] . "\n";
		echo "  upload : " . $data['inkubator']['upload'] . "\n";
		echo "  upload Total Bayar : " . $data['inkubator']['upload_bayar'] . "\n";
		echo "  nan : " . $data['inkubator']['nan'] . "\n";
		echo "  nan Total Bayar : " . $data['inkubator']['nan_bayar'] . "\n";
		echo "\n";

		echo "teknologi_informasi :\n";
		echo "  transaksi : " . $data['teknologi_informasi']['transaksi'] . "\n";
		echo "  transaksi Total Bayar : " . $data['teknologi_informasi']['transaksi_bayar'] . "\n";
		echo "  api : " . $data['teknologi_informasi']['api'] . "\n";
		echo "  api Total Bayar : " . $data['teknologi_informasi']['api_bayar'] . "\n";
		echo "  upload : " . $data['teknologi_informasi']['upload'] . "\n";
		echo "  upload Total Bayar : " . $data['teknologi_informasi']['upload_bayar'] . "\n";
		echo "  nan : " . $data['teknologi_informasi']['nan'] . "\n";
		echo "  nan Total Bayar : " . $data['teknologi_informasi']['nan_bayar'] . "\n";
		echo "\n";

		echo "jasa_lainnya :\n";
		echo "  transaksi : " . $data['jasa_lainnya']['transaksi'] . "\n";
		echo "  transaksi Total Bayar : " . $data['jasa_lainnya']['transaksi_bayar'] . "\n";
		echo "  api : " . $data['jasa_lainnya']['api'] . "\n";
		echo "  api Total Bayar : " . $data['jasa_lainnya']['api_bayar'] . "\n";
		echo "  upload : " . $data['jasa_lainnya']['upload'] . "\n";
		echo "  upload Total Bayar : " . $data['jasa_lainnya']['upload_bayar'] . "\n";
		echo "  nan : " . $data['jasa_lainnya']['nan'] . "\n";
		echo "  nan Total Bayar : " . $data['jasa_lainnya']['nan_bayar'] . "\n";
	}

	public function fix()
	{

		DB::table('tbl_inbox as t1')
		->join('tbl_inbox as t2', function ($join) {
			$join->on('t1.id_pengajuan', '=', 't2.id_pengajuan')
				->whereRaw('t1.urutan = t2.urutan + 1');
		})
		->where('t1.created_at', '0000-00-00')
		->update([
			't1.created_at' => DB::raw('t2.updated_at')
		]);

		$data = DB::table('tbl_inbox')
			->selectRaw("count(id)")
			// ->select('id', 'id_pengajuan', 'urutan', 'created_at', 'updated_at')
			->where('created_at', '=', '0000-00-00')
			// ->where('id_pengajuan',  2970)
			// ->orderBy('id', 'desc')
			->get();

		return response()->json([
			'data' => $data,
		]);
	}

	/**
	 * sendToApiTbl - Mengirim data dari tbl_uji_kalibrasi (transaksi) ke API eksternal
	 * Dijalankan via cronjob, mengirim per batch
	 */
	public function sendToApiTbl()
	{
		ini_set('max_execution_time', 0);
		$today = date('Y-m-d');
		$yesterday = date('Y-m-d', strtotime('-1 day'));
		$tomorrow = date('Y-m-d', strtotime('+1 day'));
		$batchSize = 10;
		$results = [];
		$totalSent = 0;
		$totalFailed = 0;

		try {
			// ============================================================
			// 1. Ambil data dari tbl_uji_kalibrasi (transaksi) hari ini
			//    yang belum dikirim (status_dashboard = 0 atau NULL)
			// ============================================================
			$tblData = DB::table('tbl_uji_kalibrasi')
				->select(
					'tbl_uji_kalibrasi.id_satker',
					'tbl_satuankerja.nama_satker',
					'tbl_uji_kalibrasi.no_berita_acara as no_order',
					'tbl_uji_kalibrasi.ket_jns_pengujian',
					'tbl_jns_uji.jns_pengujian as jenis_pelayanan',
					'tbl_uji_kalibrasi.created_at as tgl_order',
					DB::raw("(
						Select tgl_generate_lhu
						FROM tbl_uji_sample
						WHERE tbl_uji_sample.id_pengajuan=tbl_uji_kalibrasi.id_pengajuan
						ORDER BY id_sample DESC
						LIMIT 1
					) as tgl_selesai"),
					'tbl_uji_kalibrasi.ket_pengujian as keterangan_layanan',
					'tbl_uji_kalibrasi.uraian_pengujian as uraian_layanan',
					'tbl_uji_kalibrasi.total_bayar',
					DB::raw("(
						Select COUNT(id_sample)
						from tbl_uji_sample
						where tbl_uji_sample.id_pengajuan=tbl_uji_kalibrasi.id_pengajuan
					) as jumlah_sample"),
					DB::raw("
						CASE
						WHEN tbl_jns_uji.jns_pengujian = 'Pengujian' THEN 'Sample'
						WHEN tbl_jns_uji.jns_pengujian = 'Sampling dan Pengujian' THEN 'Sample'
						WHEN tbl_jns_uji.jns_pengujian = 'Kalibrasi' THEN 'Alat'
						WHEN tbl_jns_uji.jns_pengujian = 'Sertifikasi' THEN 'Sertifikat'
						WHEN tbl_jns_uji.jns_pengujian = 'Pelatihan' THEN 'Orang'
						WHEN tbl_jns_uji.jns_pengujian = 'Inspeksi Teknis' THEN 'Laporan'
						WHEN tbl_jns_uji.jns_pengujian = 'Teknologi Proses dan Mesin' THEN 'Laporan'
						WHEN tbl_jns_uji.jns_pengujian = 'Konsultasi' THEN 'Laporan'
						WHEN tbl_jns_uji.jns_pengujian = 'Teknologi Informasi' THEN 'Laporan'
						WHEN tbl_jns_uji.jns_pengujian = 'Jasa Lainnya' THEN 'Laporan'
						WHEN tbl_jns_uji.jns_pengujian = 'Pelaksanaan Litbangyasa' THEN 'Laporan'
						WHEN tbl_jns_uji.jns_pengujian = 'Alih Teknologi dan RBPI' THEN 'Laporan'
						WHEN tbl_jns_uji.jns_pengujian = 'Inkubator Bisnis' THEN 'Laporan'
						WHEN tbl_jns_uji.jns_pengujian = 'Rancang Bangun' THEN 'Laporan'
						ELSE 'Tidak Diketahui'
						END as satuan_uraian_layanan
					"),
					'tbl_uji_kalibrasi.tgl_bayar as tanggal_bayar',
					'tbl_pelanggan.nama_pelanggan as nama_perusahaan',
					DB::raw("
						CASE WHEN tbl_pelanggan.type = 1 THEN 'Industri'
						WHEN tbl_pelanggan.type = 2 THEN 'Pemerintah'
						WHEN tbl_pelanggan.type = 3 THEN 'WNI/Perorangan'
						WHEN tbl_pelanggan.type = 4 THEN 'Mahasiswa'
						ELSE 'Lain-lain'
						END as jenis_industri
					"),
					'tbl_provinsi.kode_provinsi',
					'tbl_provinsi.nama_provinsi',
					'tbl_kabupaten.kode_kabupaten',
					'tbl_kabupaten.nama_kabupaten'
				)
				->LeftJoin('tbl_satuankerja', 'tbl_uji_kalibrasi.id_satker', '=', 'tbl_satuankerja.id_satker')
				->LeftJoin('tbl_jns_uji', 'tbl_uji_kalibrasi.id_jenis_pengujian', '=', 'tbl_jns_uji.id_pengujian')
				->LeftJoin('users', 'tbl_uji_kalibrasi.created_by', '=', 'users.id')
				->LeftJoin('tbl_pelanggan', 'users.email', '=', 'tbl_pelanggan.emails')
				->LeftJoin('tbl_provinsi', 'tbl_pelanggan.id_provinsi', '=', 'tbl_provinsi.kode_provinsi')
				->LeftJoin('tbl_kabupaten', 'tbl_pelanggan.id_kabupaten', '=', 'tbl_kabupaten.kode_kabupaten')
				// ->whereIn('tbl_uji_kalibrasi.status', [4])
				->where('tbl_uji_kalibrasi.lunas', 1)
				->where(function ($q) {
					$q->where('tbl_uji_kalibrasi.status_dashboard', 0)
						->orWhereNull('tbl_uji_kalibrasi.status_dashboard');
				})
				->whereDate('tbl_uji_kalibrasi.updated_at', '>=', $yesterday)
				->whereDate('tbl_uji_kalibrasi.updated_at', '<=', $tomorrow)
				->orderBy('tbl_uji_kalibrasi.updated_at', 'ASC')
				->get();

			$allData = [];
			foreach ($tblData as $row) {
				$allData[] = (array)$row;
			}

			$totalData = count($allData);

			if ($totalData === 0) {
				return response()->json([
					'success' => true,
					'message' => 'Tidak ada data baru dari tbl_uji_kalibrasi untuk dikirim hari ini (' . $today . ')',
					'total_data' => 0,
					'total_batch' => 0
				]);
			}

			// ============================================================
			// 2. Chunk per batch dan kirim
			// ============================================================
			$chunks = array_chunk($allData, $batchSize);
			$totalBatch = count($chunks);
			$client = new \GuzzleHttp\Client();

			foreach ($chunks as $batchIndex => $chunk) {
				$batchNumber = $batchIndex + 1;

				// Transform data sesuai format API eksternal
				$transformedData = [];
				$noOrders = [];

				foreach ($chunk as $row) {
					// Format tanggal
					$tanggalOrder = isset($row['tgl_order']) ? date('Y-m-d', strtotime($row['tgl_order'])) : '';
					$tanggalSelesai = isset($row['tgl_selesai']) ? date('Y-m-d', strtotime($row['tgl_selesai'])) : '';
					$tanggalBayar = isset($row['tanggal_bayar']) ? date('Y-m-d', strtotime($row['tanggal_bayar'])) : '';

					$transformedData[] = [
						'satker' => [
							'id' => (int)($row['id_satker'] ?? 0),
							'nama_satker' => $row['nama_satker'] ?? ''
						],
						'no_order' => $row['no_order'] ?? '',
						'jenis_pelayanan' => $row['jenis_pelayanan'] ?? '',
						'tanggal_order' => $tanggalOrder,
						'tanggal_selesai' => $tanggalSelesai,
						'keterangan_layanan' => $row['keterangan_layanan'] ?? '-',
						'uraian_layanan' => $row['uraian_layanan'] ?? '-',
						'total_bayar' => (int)($row['total_bayar'] ?? 0),
						'jumlah_sample' => (int)($row['jumlah_sample'] ?? 0),
						'tanggal_bayar' => $tanggalBayar,
						'tanggal_pengesahan' => $tanggalBayar,
						'jenis_sertifikasi' => $row['jenis_pelayanan'] == 'Sertifikasi' ? $row['ket_jns_pengujian'] : null,
						'jenis_verifikasi' => $row['jenis_pelayanan'] != 'Sertifikasi' ? $row['ket_jns_pengujian'] : null,
						'satuan_uraian_layanan' => $row['satuan_uraian_layanan'] ?? null,
						'pelanggan' => [
							'nama_pelanggan' => $row['nama_perusahaan'] ?? '',
							'jenis_industri' => $row['jenis_industri'] ?? '',
							'provinsi' => [
								'id' => (int)($row['kode_provinsi'] ?? 0),
								'nama_provinsi' => $row['nama_provinsi'] ?? ''
							],
							'kota' => [
								'id' => (int)($row['kode_kabupaten'] ?? 0),
								'nama_kota' => $row['nama_kabupaten'] ?? ''
							]
						]
					];

					$noOrder = $row['no_order'] ?? '';
					if (!empty($noOrder)) {
						$noOrders[] = $noOrder;
					}
				}

				// Kirim batch ke API eksternal
				try {
					$response = $client->post(env('EXTERNAL_API_URL'), [
						'json' => $transformedData,
						'headers' => [
							'Authorization' => 'Bearer ' . (env('EXTERNAL_API_TOKEN') ?? ''),
							'Content-Type' => 'application/json'
						],
						'connect_timeout' => 30,
						'timeout' => 120
					]);

					$responseBody = json_decode($response->getBody()->getContents(), true);

					// Update status_dashboard = 1 setelah berhasil
					if (!empty($noOrders)) {
						DB::table('tbl_uji_kalibrasi')
							->whereIn('no_berita_acara', $noOrders)
							->update(['status_dashboard' => 1]);
					}

					$totalSent += count($transformedData);

					$results[] = [
						'batch' => $batchNumber,
						'count' => count($transformedData),
						'status' => 'success',
						'response' => $responseBody
					];

					\Log::info("sendToApiTbl Batch {$batchNumber}/{$totalBatch}: Berhasil mengirim " . count($transformedData) . " data");

				} catch (\GuzzleHttp\Exception\RequestException $e) {
					$errorMsg = $e->getMessage();
					if ($e->hasResponse()) {
						$errorMsg = $e->getResponse()->getBody()->getContents();
					}

					$totalFailed += count($transformedData);

					$results[] = [
						'batch' => $batchNumber,
						'count' => count($transformedData),
						'status' => 'failed',
						'error' => $errorMsg,
						'failed_no_orders' => $noOrders
					];

					\Log::error("sendToApiTbl Batch {$batchNumber}/{$totalBatch}: Gagal - " . $errorMsg . " | No Order: " . implode(', ', $noOrders));
				}
			}

			return response()->json([
				'success' => $totalFailed === 0,
				'message' => "Proses tbl_uji_kalibrasi selesai. Total data: {$totalData}, Berhasil: {$totalSent}, Gagal: {$totalFailed}",
				'date' => $today,
				'total_data' => $totalData,
				'total_batch' => $totalBatch,
				'batch_size' => $batchSize,
				'total_sent' => $totalSent,
				'total_failed' => $totalFailed,
				'details' => $results
			]);

		} catch (\Exception $e) {
			\Log::error('sendToApiTbl Error: ' . $e->getMessage() . ' at line ' . $e->getLine());

			return response()->json([
				'success' => false,
				'message' => 'Error: ' . $e->getMessage(),
				'date' => $today
			], 500);
		}
	}

	/**
	 * sendToApiRpt - Mengirim data dari rpt_uji_kalibrasi (api/upload) ke API eksternal
	 * Dijalankan via cronjob, mengirim per batch
	 */
	public function sendToApiRpt()
	{
		ini_set('max_execution_time', 0);
		$today = date('Y-m-d');
		$yesterday = date('Y-m-d', strtotime('-1 day'));
		$tomorrow = date('Y-m-d', strtotime('+1 day'));
		$batchSize = 10;
		$results = [];
		$totalSent = 0;
		$totalFailed = 0;

		try {
			// ============================================================
			// 1. Ambil data dari rpt_uji_kalibrasi (api/upload) hari ini
			//    yang belum dikirim (status_dashboard = 0 atau NULL)
			// ============================================================
			$rptData = DB::table('rpt_uji_kalibrasi')
				->select(
					'rpt_uji_kalibrasi.id_satker',
					'tbl_satuankerja.nama_satker',
					'rpt_uji_kalibrasi.no_berita_acara as no_order',
					'rpt_uji_kalibrasi.jenis_sertifikasi',
					DB::raw("
						CASE
							WHEN rpt_uji_kalibrasi.kode_uji = '01' THEN 'Pengujian'
							WHEN rpt_uji_kalibrasi.kode_uji = '02' THEN 'Sampling dan Pengujian'
							WHEN rpt_uji_kalibrasi.kode_uji = '03' THEN 'Kalibrasi'
							WHEN rpt_uji_kalibrasi.kode_uji = '05' THEN 'Sertifikasi'
							WHEN rpt_uji_kalibrasi.kode_uji = '06' THEN 'Pelatihan'
							WHEN rpt_uji_kalibrasi.kode_uji = '07' THEN 'Inspeksi Teknis'
							WHEN rpt_uji_kalibrasi.kode_uji = '08' THEN 'Teknologi Proses dan Mesin'
							WHEN rpt_uji_kalibrasi.kode_uji = '09' THEN 'Konsultasi'
							WHEN rpt_uji_kalibrasi.kode_uji = '11' THEN 'Teknologi Informasi'
							WHEN rpt_uji_kalibrasi.kode_uji = '12' THEN 'Jasa Lainnya'
							WHEN rpt_uji_kalibrasi.kode_uji = '13' THEN 'Pelaksanaan Litbangyasa'
							WHEN rpt_uji_kalibrasi.kode_uji = '14' THEN 'Alih Teknologi dan RBPI'
							WHEN rpt_uji_kalibrasi.kode_uji = '10' THEN 'Inkubator Bisnis'
							WHEN rpt_uji_kalibrasi.kode_uji = '15' THEN 'Rancang Bangun'
							WHEN rpt_uji_kalibrasi.kode_uji = '16' THEN 'Penyelenggara Uji Profisiensi'
							WHEN rpt_uji_kalibrasi.kode_uji = '17' THEN 'Produsen Bahan Acuan'
							WHEN rpt_uji_kalibrasi.kode_uji = '18' THEN 'Verifikasi TKDN'
							WHEN rpt_uji_kalibrasi.kode_uji = '19' THEN 'Pemeriksaan Produk Halal'
							ELSE 'Tidak Diketahui'
						END as jenis_pelayanan
					"),
					'rpt_uji_kalibrasi.tanggal as tgl_order',
					'rpt_uji_kalibrasi.tanggal_selesai as tgl_selesai',
					'rpt_uji_kalibrasi.ket_pengujian as keterangan_layanan',
					'rpt_uji_kalibrasi.uraian_pengujian as uraian_layanan',
					'rpt_uji_kalibrasi.total_bayar',
					DB::raw("COALESCE(rpt_uji_kalibrasi.jml_sample, 0) as jumlah_sample"),
					DB::raw("
						CASE
						WHEN rpt_uji_kalibrasi.kode_uji = '01' THEN 'Sample'
						WHEN rpt_uji_kalibrasi.kode_uji = '02' THEN 'Sample'
						WHEN rpt_uji_kalibrasi.kode_uji = '03' THEN 'Alat'
						WHEN rpt_uji_kalibrasi.kode_uji = '05' THEN 'Sertifikat'
						WHEN rpt_uji_kalibrasi.kode_uji = '06' THEN 'Orang'
						WHEN rpt_uji_kalibrasi.kode_uji = '07' THEN 'Laporan'
						WHEN rpt_uji_kalibrasi.kode_uji = '08' THEN 'Laporan'
						WHEN rpt_uji_kalibrasi.kode_uji = '09' THEN 'Laporan'
						WHEN rpt_uji_kalibrasi.kode_uji = '11' THEN 'Laporan'
						WHEN rpt_uji_kalibrasi.kode_uji = '12' THEN 'Laporan'
						WHEN rpt_uji_kalibrasi.kode_uji = '13' THEN 'Laporan'
						WHEN rpt_uji_kalibrasi.kode_uji = '14' THEN 'Laporan'
						WHEN rpt_uji_kalibrasi.kode_uji = '10' THEN 'Laporan'
						WHEN rpt_uji_kalibrasi.kode_uji = '15' THEN 'Laporan'
						WHEN rpt_uji_kalibrasi.kode_uji = '16' THEN 'Laporan'
						WHEN rpt_uji_kalibrasi.kode_uji = '17' THEN 'Laporan'
						WHEN rpt_uji_kalibrasi.kode_uji = '18' THEN 'Laporan'
						WHEN rpt_uji_kalibrasi.kode_uji = '19' THEN 'Laporan'
						ELSE 'Tidak Diketahui'
						END as satuan_uraian_layanan
					"),
					'rpt_uji_kalibrasi.tanggal_bayar',
					'rpt_uji_kalibrasi.nama_pelanggan as nama_perusahaan',
					'rpt_uji_kalibrasi.jenis_pelanggan as jenis_industri',
					'tbl_provinsi.kode_provinsi',
					'tbl_provinsi.nama_provinsi',
					'tbl_kabupaten.kode_kabupaten',
					'tbl_kabupaten.nama_kabupaten'
				)
				->LeftJoin('tbl_satuankerja', 'rpt_uji_kalibrasi.id_satker', '=', 'tbl_satuankerja.id_satker')
				->LeftJoin('tbl_provinsi', 'rpt_uji_kalibrasi.kode_provinsi', '=', 'tbl_provinsi.kode_provinsi')
				->LeftJoin('tbl_kabupaten', 'rpt_uji_kalibrasi.kode_kabupaten', '=', 'tbl_kabupaten.kode_kabupaten')
				->where(function ($q) {
					$q->where('rpt_uji_kalibrasi.status_dashboard', 0)
						->orWhereNull('rpt_uji_kalibrasi.status_dashboard');
				})
				->whereDate('rpt_uji_kalibrasi.updated_at2', '>=', $yesterday)
				->whereDate('rpt_uji_kalibrasi.updated_at2', '<=', $tomorrow)
				->orderBy('rpt_uji_kalibrasi.updated_at2', 'ASC')
				->get();

			$allData = [];
			foreach ($rptData as $row) {
				$allData[] = (array)$row;
			}

			$totalData = count($allData);

			if ($totalData === 0) {
				return response()->json([
					'success' => true,
					'message' => 'Tidak ada data baru dari rpt_uji_kalibrasi untuk dikirim hari ini (' . $today . ')',
					'total_data' => 0,
					'total_batch' => 0
				]);
			}

			// ============================================================
			// 2. Chunk per batch dan kirim
			// ============================================================
			$chunks = array_chunk($allData, $batchSize);
			$totalBatch = count($chunks);
			$client = new \GuzzleHttp\Client();

			foreach ($chunks as $batchIndex => $chunk) {
				$batchNumber = $batchIndex + 1;

				// Transform data sesuai format API eksternal
				$transformedData = [];
				$noOrders = [];

				foreach ($chunk as $row) {
					// Format tanggal
					$tanggalOrder = isset($row['tgl_order']) ? date('Y-m-d', strtotime($row['tgl_order'])) : '';
					$tanggalSelesai = isset($row['tgl_selesai']) ? date('Y-m-d', strtotime($row['tgl_selesai'])) : '';
					$tanggalBayar = isset($row['tanggal_bayar']) ? date('Y-m-d', strtotime($row['tanggal_bayar'])) : '';

					$transformedData[] = [
						'satker' => [
							'id' => (int)($row['id_satker'] ?? 0),
							'nama_satker' => $row['nama_satker'] ?? ''
						],
						'no_order' => $row['no_order'] ?? '',
						'jenis_pelayanan' => $row['jenis_pelayanan'] ?? '',
						'tanggal_order' => $tanggalOrder,
						'tanggal_selesai' => $tanggalSelesai,
						'keterangan_layanan' => $row['keterangan_layanan'] ?? '-',
						'uraian_layanan' => $row['uraian_layanan'] ?? '-',
						'total_bayar' => (int)($row['total_bayar'] ?? 0),
						'jumlah_sample' => (int)($row['jumlah_sample'] ?? 0),
						'tanggal_bayar' => $tanggalBayar,
						'tanggal_pengesahan' => $tanggalBayar,
						'jenis_sertifikasi' => $row['jenis_pelayanan'] == 'Sertifikasi' ? $row['jenis_sertifikasi'] : null,
						'jenis_verifikasi' => $row['jenis_pelayanan'] != 'Sertifikasi' ? $row['jenis_sertifikasi'] : null,
						'satuan_uraian_layanan' => $row['satuan_uraian_layanan'] ?? null,
						'pelanggan' => [
							'nama_pelanggan' => $row['nama_perusahaan'] ?? '',
							'jenis_industri' => $row['jenis_industri'] ?? '',
							'provinsi' => [
								'id' => (int)($row['kode_provinsi'] ?? 0),
								'nama_provinsi' => $row['nama_provinsi'] ?? ''
							],
							'kota' => [
								'id' => (int)($row['kode_kabupaten'] ?? 0),
								'nama_kota' => $row['nama_kabupaten'] ?? ''
							]
						]
					];

					$noOrder = $row['no_order'] ?? '';
					if (!empty($noOrder)) {
						$noOrders[] = $noOrder;
					}
				}

				// Kirim batch ke API eksternal
				try {
					$response = $client->post(env('EXTERNAL_API_URL'), [
						'json' => $transformedData,
						'headers' => [
							'Authorization' => 'Bearer ' . (env('EXTERNAL_API_TOKEN') ?? ''),
							'Content-Type' => 'application/json'
						],
						'connect_timeout' => 30,
						'timeout' => 120
					]);

					$responseBody = json_decode($response->getBody()->getContents(), true);

					// Update status_dashboard = 1 setelah berhasil
					if (!empty($noOrders)) {
						DB::table('rpt_uji_kalibrasi')
							->whereIn('no_berita_acara', $noOrders)
							->update(['status_dashboard' => 1]);
					}

					$totalSent += count($transformedData);

					$results[] = [
						'batch' => $batchNumber,
						'count' => count($transformedData),
						'status' => 'success',
						'response' => $responseBody
					];

					\Log::info("sendToApiRpt Batch {$batchNumber}/{$totalBatch}: Berhasil mengirim " . count($transformedData) . " data");

				} catch (\GuzzleHttp\Exception\RequestException $e) {
					$errorMsg = $e->getMessage();
					if ($e->hasResponse()) {
						$errorMsg = $e->getResponse()->getBody()->getContents();
					}

					$totalFailed += count($transformedData);

					$results[] = [
						'batch' => $batchNumber,
						'count' => count($transformedData),
						'status' => 'failed',
						'error' => $errorMsg,
						'failed_no_orders' => $noOrders
					];

					\Log::error("sendToApiRpt Batch {$batchNumber}/{$totalBatch}: Gagal - " . $errorMsg . " | No Order: " . implode(', ', $noOrders));
				}
			}

			return response()->json([
				'success' => $totalFailed === 0,
				'message' => "Proses rpt_uji_kalibrasi selesai. Total data: {$totalData}, Berhasil: {$totalSent}, Gagal: {$totalFailed}",
				'date' => $today,
				'total_data' => $totalData,
				'total_batch' => $totalBatch,
				'batch_size' => $batchSize,
				'total_sent' => $totalSent,
				'total_failed' => $totalFailed,
				'details' => $results
			]);

		} catch (\Exception $e) {
			\Log::error('sendToApiRpt Error: ' . $e->getMessage() . ' at line ' . $e->getLine());

			return response()->json([
				'success' => false,
				'message' => 'Error: ' . $e->getMessage(),
				'date' => $today
			], 500);
		}
	}

	public function post_proyeksi_penerimaan($id = 0, Request $request)
	{
		$id = base64_decode($id);
		$tgl = date('Y-m-d H:i:s');
		$input = $request->all();
		$user_id = Auth::user()->id;

		$cek_satker = DB::table('tbl_satuankerja')->where('id_satker', $id)->first();
		if ($cek_satker == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => '-',
					'pesan' => 'Satker Tidak Ditemukan',
					'note' => 'Satker Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'PROYEKSI PENERIMAAN'
				]);

			return response()->json([
				'status' => 404,
				'message' => 'Satker Tidak Ditemukan'
			], 404);
		}

		$user = DB::table('users')->where('id', $user_id)->first();
		if ($user == null) {
			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => '-',
					'pesan' => 'User Tidak Ditemukan',
					'note' => 'User Tidak Ditemukan',
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'PROYEKSI PENERIMAAN'
				]);

			return response()->json([
				'status' => 404,
				'message' => 'User Tidak Ditemukan'
			], 404);
		}

		$rules = [
			'jenis_layanan' => 'required',
			'jenis_klasifikasi' => 'nullable',
			'proyeksi_penerimaan' => 'required|integer|min:1',
			'tahun' => 'required|integer'
		];

		$validator = Validator::make($request->all(), $rules);
		if ($validator->fails()) {

			NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => '-',
					'pesan' => 'Error Proyeksi Penerimaan: ' . $validator->errors()->first(),
					'note' => 'Error Proyeksi Penerimaan: ' . $validator->errors()->first(),
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'PROYEKSI PENERIMAAN'
				]);

			return response()->json([
				'status' => 400,
				'message' => $validator->errors()->first()
			], 422);
		}

		$jenis_layanan = strtoupper($request->jenis_layanan);
		if ($jenis_layanan == 'PENGUJIAN') {
			$jenis_layanan = '01';
		} elseif ($jenis_layanan == 'KALIBRASI') {
			$jenis_layanan = '03';
		} elseif ($jenis_layanan == 'SERTIFIKASI') {
			$jenis_layanan = '05';
		} elseif ($jenis_layanan == 'PELATIHAN') {
			$jenis_layanan = '06';
		} elseif ($jenis_layanan == 'INSPEKSI TEKNIS') {
			$jenis_layanan = '07';
		} elseif ($jenis_layanan == 'TEKNOLOGI PROSES') {
			$jenis_layanan = '08';
		} elseif ($jenis_layanan == 'KONSULTASI') {
			$jenis_layanan = '09';
		} elseif ($jenis_layanan == 'INKUBATOR') {
			$jenis_layanan = '10';
		} elseif ($jenis_layanan == 'TEKNOLOGI INFORMASI') {
			$jenis_layanan = '11';
		} elseif ($jenis_layanan == 'JASA LAINNYA') {
			$jenis_layanan = '12';
		} elseif ($jenis_layanan == 'RANCANG BANGUN') {
			$jenis_layanan = '15';
		} elseif ($jenis_layanan == 'UJI PROFISIENSI') {
			$jenis_layanan = '16';
		} elseif ($jenis_layanan == 'PRODUSEN BAHAN ACUAN') {
			$jenis_layanan = '17';
		} elseif ($jenis_layanan == 'VERIFIKASI') {
			$jenis_layanan = '18';
		} elseif ($jenis_layanan == 'HALAL') {
			$jenis_layanan = '19';
		} else {
			return response()->json([
				'status' => 400,
				'message' => 'Jenis Layanan Tidak Valid'
			], 404);
		}

		$cek = DB::table('rpt_uji_kalibrasi_total')
			->where('id_satker', $id)
			->where('jenis_layanan', $jenis_layanan)
			->where('jenis_klasifikasi', $request->jenis_klasifikasi)
			->where('tahun', $request->tahun)
			->first();

		if ($cek == null) {
			$insert = DB::table('rpt_uji_kalibrasi_total')->insert([
				'id_satker' => $id,
				'jenis_layanan' => $jenis_layanan,
				'jenis_klasifikasi' => $request->jenis_klasifikasi,
				'proyeksi_penerimaan' => $request->proyeksi_penerimaan,
				'tahun' => $request->tahun,
				'created_by' => $user_id,
				'created_at' => $tgl,
				'updated_by' => $user_id,
				'updated_at' => $tgl
			]);

			if ($insert) {
				$message = 'Proyeksi Penerimaan Satker ' . $id . ' Layanan ' . $jenis_layanan . ' Tahun ' . $request->tahun . ' Berhasil Di Tambahkan';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => '-',
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'PROYEKSI PENERIMAAN'
				]);
				return response([
					'status' => true,
					'message' => 'Data berhasil di tambah',
				], 200);
			} else {
				$message = 'Proyeksi Penerimaan Satker ' . $id . ' Layanan ' . $jenis_layanan . ' Tahun ' . $request->tahun . ' Gagal Di Tambahkan';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => '-',
					'pesan' => $message,
					'note' => $message,
					'status' => 'Failed',
					'category' => 'API',
					'module' => 'PROYEKSI PENERIMAAN'
				]);
				return response([
					'status' => false,
					'message' => 'Data gagal di tambah',
				], 400);
			}

		} else {
			$tes = DB::table('rpt_uji_kalibrasi_total')
				->where('id_satker', $id)
				->where('jenis_layanan', $jenis_layanan)
				->where('jenis_klasifikasi', $request->jenis_klasifikasi)
				->where('tahun', $request->tahun)
				->update([
					'proyeksi_penerimaan' => $request->proyeksi_penerimaan,
					'updated_by' => $user_id,
					'updated_at' => $tgl
				]);

			if ($tes >= 1) {
				$message = 'Proyeksi Penerimaan Satker ' . $id . ' Layanan ' . $jenis_layanan . ' Tahun ' . $request->tahun . ' Berhasil Di Ubah';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => '-',
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'PROYEKSI PENERIMAAN'
				]);
				return response([
					'status' => true,
					'message' => 'Data berhasil di ubah',
				], 200);

			} else {
				$message = 'Proyeksi Penerimaan Satker ' . $id . ' Layanan ' . $jenis_layanan . ' Tahun ' . $request->tahun . ' Tidak Ada Perubahan';
				NotificationMessage::create([
					'user_id' => $user_id,
					'no_order' => '-',
					'pesan' => $message,
					'note' => $message,
					'status' => 'Success',
					'category' => 'API',
					'module' => 'PROYEKSI PENERIMAAN'
				]);
				return response([
					'status' => true,
					'message' => 'Data tidak ada perubahan',
				], 200);
			}

		}

	}
}
