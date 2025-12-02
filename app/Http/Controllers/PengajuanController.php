<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Auth;
use Session;
use App\Models\Kontrak;
use App\Models\User;


class PengajuanController extends Controller
{
	/**
	 * Create a new controller instance.
	 *
	 * @return void
	 */
	public function __construct() {}
	public function index()
	{
		$user_id = Auth::user()->id;

		$level = Session::get('_LEVEL_NAME');
		$role_id = Session::get('_ROLEID');
		$akses = Session::get('_AKSES');

		$jns_uji = DB::table('tbl_jns_uji')->where('deleted_at', null)->get();
		$type = DB::table('tbl_jenis_pelanggan')->where('deleted_at', null)->get();
		$type_bayar = DB::table('tbl_type_bayar')->where('kode', 01)->where('deleted_at', null)->get();
		$simbol = DB::table('tbl_simbol')->get();
		//dd('demo');
		if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan') {
			$satker = DB::table('tbl_satuankerja')->whereNull('deleted_at')->get();

			//$kontrak = Kontrak::all();
			$user = Auth::user();
			$pelanggan = DB::table("tbl_pelanggan")->where("emails", $user->email)->get();
			$tanggalSekarang = date("Y-m-d h:i:s");
			//return $tanggalSekarang;

			$select = ["tbl_kontrak.*", "tbl_satuankerja.nama_satker", "tbl_pelanggan.nama_pelanggan", "users.id", "users.email"];
			$kontrak = DB::table('tbl_kontrak')
				->select($select)
				//->where('tbl_kontrak.id_satker',$satker[0]->id_satker)
				->where('tbl_kontrak.kd_lg', $user->id)
				->where('tbl_kontrak.deleted_at', null)
				// ->where("tgl_mulai","<=",$tanggalSekarang)
				//->where("tgl_berakhir",">=",$tanggalSekarang)
				->join("tbl_satuankerja", "tbl_satuankerja.id_satker", "=", "tbl_kontrak.id_satker")
				->join("users", "users.id", "=", "tbl_kontrak.kd_lg")
				->join("tbl_pelanggan", "tbl_pelanggan.emails", "=", "users.email")
				->get();

			$pelanggan = DB::table('tbl_pelanggan')->where('deleted_at', null)->where('emails', Auth::user()->email)->first();

			return view('pengujian/pengajuan', ['jns_uji' => $jns_uji, 'type' => $type, 'type_bayar' => $type_bayar, 'satker' => $satker, 'pelanggan' => $pelanggan, 'kontrak' => $kontrak, 'simbol' => $simbol]);
		} elseif (substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan') {

			$idsatker = Session::get('_KODESATKER');
			$satker = DB::table('tbl_satuankerja')->where('id_satker', $idsatker)->whereNull('deleted_at')->get();
			$pelanggan = DB::table('tbl_pelanggan')
				->select('tbl_pelanggan.*', 'users.*', 'tbl_level.id as id_level')
				->Join('users', 'users.email', '=', 'tbl_pelanggan.emails')
				->join('tbl_level', 'tbl_level.id', '=', 'users.level')
				->whereRaw("SUBSTRING(nama_level,1,9) = 'Pelanggan'")
				->where('users.status', 1)
				->where('tbl_pelanggan.deleted_at', null)
				->where('users.deleted_at', null)
				->get();
			//dd($pelanggan);
			return view('pengujian/pengajuancs', ['jns_uji' => $jns_uji, 'type' => $type, 'type_bayar' => $type_bayar, 'satker' => $satker, 'pelanggan' => $pelanggan, 'simbol' => $simbol]);
		} else {
			return abort(401);
		}
	}

	public function kontrakPelanggan(Request $request)
	{
		try {

			$user = User::find($request->id_user);
			$pelanggan = DB::table("tbl_pelanggan")->where("emails", $user->email)->get();
			$tanggalSekarang = date("Y-m-d h:i:s");
			//return $tanggalSekarang;

			$select = ["tbl_kontrak.*", "tbl_satuankerja.nama_satker", "tbl_pelanggan.nama_pelanggan", "users.id", "users.email"];
			$kontrak = DB::table('tbl_kontrak')
				->select($select)
				//->where('tbl_kontrak.id_satker',$satker[0]->id_satker)
				->where('tbl_kontrak.kd_lg', $user->id)
				->where('tbl_kontrak.deleted_at', null)
				->where("tgl_mulai", "<=", $tanggalSekarang)
				->where("tgl_berakhir", ">=", $tanggalSekarang)
				->join("tbl_satuankerja", "tbl_satuankerja.id_satker", "=", "tbl_kontrak.id_satker")
				->join("users", "users.id", "=", "tbl_kontrak.kd_lg")
				->join("tbl_pelanggan", "tbl_pelanggan.emails", "=", "users.email")
				->get();

			return response()->json(["status" => "200", "pesan" => "berhasil", "data" =>  $kontrak]);
		} catch (\Exception $e) {
			return response()->json(["status" => "500", "pesan" => $e->getMessage()]);
		}
	}

	public function simpan(Request $request)
	{

		$akses = Session::get('_AKSES');
		if (substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan') {
			$id_pelanggan = !empty($request->id_pelanggan) ? $request->id_pelanggan : 0;
		} else {
			$id_pelanggan = Auth::user()->id;
		}

		//dd(Auth::user()->id);

		$id_kontak = !empty($request->kode_pelanggan) ? $request->kode_pelanggan : 0;
		$id_kontrak = !empty($request->kontrak) ? $request->kontrak : 0;
		$kontak = !empty($request->kontak) ? $request->kontak : '';
		$al_kontak = !empty($request->al_kontak) ? $request->al_kontak : 0;
		$tel_kontak = !empty($request->tel_kontak) ? $request->tel_kontak : '';
		$email = !empty($request->email) ? $request->email : '';
		$perusahaan = !empty($request->perusahaan) ? $request->perusahaan : '';
		$negara = !empty($request->negara) ? ($request->negara) : 0;
		$provinsi = !empty($request->provinsi) ? ($request->provinsi) : 0;
		$kabupaten = !empty($request->kabupaten) ? ($request->kabupaten) : 0;
		$al_prs = !empty($request->al_prs) ? $request->al_prs : '';
		$tel_prs = !empty($request->tel_prs) ? $request->tel_prs : '';
		$tgl_pengujian = !empty($request->tgl_pengujian) ? date('Y-m-d', strtotime($request->tgl_pengujian)) : '';
		$nama_barang = !empty($request->nama_barang) ? $request->nama_barang : '';
		$merek_sample = !empty($request->merek_sample) ? $request->merek_sample : '';
		//$qty = !empty($request->qty) ? $request->qty : '';
		$keterangan = !empty($request->keterangan) ? $request->keterangan : '';
		$uraian = !empty($request->uraian) ? $request->uraian : '';
		$biaya_nama = !empty($request->biaya_nama) ? $request->biaya_nama : '';
		$alamat_biaya = !empty($request->alamat_biaya) ? $request->alamat_biaya : '';
		$laporan_nama = !empty($request->laporan_nama) ? $request->laporan_nama : '';
		$laporan_alamat = !empty($request->laporan_alamat) ? $request->laporan_alamat : '';
		$tos1 = !empty($request->tos1) ? 1 : 0;
		$bahasa = !empty($request->bahasa) ? (int)$request->bahasa : '';
		$sisa = !empty($request->sisa) ? (int)$request->sisa : '';
		$tos2 = !empty($request->tos2) ? 1 : 0;
		$jns_uji = !empty($request->jns_uji) ? $request->jns_uji : '';
		$val 	= explode('Þ', $jns_uji);
		$jns_uji = $val[0];
		$kode_uji = $val[1];
		$kode_satker = !empty($request->satker) ? $request->satker : '';
		$type_bayar = !empty($request->type_bayar) ? $request->type_bayar : 0;
		//Input::get('result');
		$type = !empty($request->type) ? $request->type : '';
		$acuan = !empty($request->acuan) ? $request->acuan : '';
		$titik = !empty($request->qty_pengujian) ? $request->qty_pengujian : '';
		$periode = !empty($request->periode) ? $request->periode : '';
		$ket_jns_pengujian = !empty($request->ket_jns_pengujian) ? $request->ket_jns_pengujian : '';

		$penerima_contoh = !empty($request->penerima_contoh) ? $request->penerima_contoh : '';

		$tarif_baru = !empty($request->tarif_baru) ? $request->tarif_baru : '';

		$uploadedFile = !empty($request->file('userfile')) ? $request->file('userfile') : '';
		//dd($type);
		$save = '';
		$data = array();
		$this->validate($request, [
			'userfile.*' => 'nullable|mimes:xls,jpeg,png,jpg,pdf|max:5000'
		]);

		$select = array(DB::raw('min(urutan) as urutan'));
		$_urutan = DB::table('tbl_approval')->select($select)->whereNull('deleted_at')->where('id_jns_uji', $jns_uji)->where('id_satker', $kode_satker)->orderBy('urutan', 'ASC')->groupBy('id_jns_uji')->first();


		$approval = DB::table('tbl_approval')->whereNull('deleted_at')->where('id_jns_uji', $jns_uji)->where('id_satker', $kode_satker)->where('urutan', $_urutan->urutan)->get();
		//khusus untuk approver pertama, jumlah approver diset 1 orang
		$jml_approver = 1;
		// $jml_approver =

		$next_urutan = 1;
		$next_role = !empty($approval->role_id) ? (int)$approval->role_id : 0;
		$pelanggan = DB::table('tbl_pelanggan')->where('emails', $email)->first();
		$id_kontak = !empty($pelanggan->id_pelanggan) ? $pelanggan->id_pelanggan : 0;

		//get Jenis tarif
		$tbl_Jenis_Uji = DB::table("tbl_jns_uji")->where('id_satker', $kode_satker)->where('kode_uji', $kode_uji)->first();

		$data = array(
			'id_kontak_pengusul'		=> $id_kontak,
			'nama_kontak_pengusul'		=> $kontak,
			'alamat_kontak_pengusul'	=> $al_kontak,
			'hp_pengusul'				=> $tel_kontak,
			'email_pengusul'			=> $email,
			'company_pengusul'			=> $perusahaan,
			'alamat_company_pengusul'	=> $al_prs,
			'phone_company_pengusul'	=> $tel_prs,
			'tgl_pengujian'				=> $tgl_pengujian,
			'id_jenis_pengujian'		=> $jns_uji,
			'kode_uji'		=> $kode_uji,
			'id_satker'					=> $kode_satker,
			'sample_pengujian'			=> $nama_barang,
			'merek_sample'				=> $merek_sample,
			'penerima_contoh'			=> $penerima_contoh,
			'sample_oleh'				=> 'Pelanggan',
			'ket_pengujian'				=> $keterangan,
			'uraian_pengujian'			=> $uraian,
			'company_biaya'				=> $biaya_nama,
			'alamat_company_biaya'		=> $alamat_biaya,
			'company_laporan'			=> $laporan_nama,
			'alamat_company_laporan'	=> $laporan_alamat,
			'pernyataan_perubahan'		=> $tos1,
			'bahasa'					=> $bahasa,
			'sisa_sample'				=> $sisa,
			'pernyataan_setuju'			=> $tos2,
			'status'					=> 0,
			'next_urutan'				=> $next_urutan,
			'next_role'					=> $next_role,
			'type'				    	=> $type,
			'acuan'				    	=> $acuan,
			'periode'				    => $periode,
			'qty_pengujian'			    => $titik,
			'type_bayar'				=> $type_bayar,
			'jml_approver'				=> $jml_approver,
			'created_at'				=> date('Y-m-d H:i:s'),
			'created_by'				=> $id_pelanggan,
			'created_pic'				=> Auth::user()->id,
			"id_kontrak"                => $id_kontrak,
			"jns_tarif"					=> $tbl_Jenis_Uji->jns_tarif,
			"ket_jns_pengujian"         => $ket_jns_pengujian,
			"tarif_baru"				=> $tarif_baru
		);

		$satker = DB::table('tbl_satuankerja')->where('id_satker', $kode_satker)->first();
		
		if(strtolower($satker->keuangan) == 'pnbp'){
			$data['jns_tarif'] = 'pnbp';
		} else if(strtolower($satker->keuangan) == 'blu'){
			$data['jns_tarif'] = 'blu';
		}

		//dd($data);
		if ($id_pelanggan <> 0) {
			$save = 0;
			$save = DB::table('tbl_uji_kalibrasi')->insertGetId($data);
			$data_file = array();
			// $destinationPath = 'public/files';
			$destinationPath = 'files';
			if (!empty($uploadedFile) && $save > 0) {
				foreach ($uploadedFile as $uf) {
					$nama_file = $uf->getClientOriginalName();
					$ext = $uf->getClientOriginalExtension();
					$filename = time() . $nama_file;
					$uf->move($destinationPath, $filename);
					$data_file = array('file' => $filename, 'file_name' => $nama_file, 'ext' => $ext, 'id_pengajuan' => $save, 'created_at' => date('Y-m-d H:i:s'));
					DB::table('tbl_file_ujikalibrasi')->insert($data_file);
				}
			}

			$data_history = array();
			if ($save > 0) {
				$data_history = array('id_pengajuan' => $save, 'status' => 1, 'created_at' => date('Y-m-d H:i:s'), 'urutan' => 0);
				DB::table('tbl_history_pengajuan')->insert($data_history);
			}

			//workflow inbox
			foreach ($approval as $a) {
				$data_inbox = array(
					'id_pengajuan'	=> $save,
					'approval_by' 	=> '',
					'role' 			=> $a->role_id,
					'status' 		=> $data_history['status'],
					'urutan' 		=> $data['next_urutan'],
					'created_at'	=> date('Y-m-d H:i:s')
				);

				$inbox = DB::table('tbl_inbox')->insert($data_inbox);
			}
		}
		return redirect()->action('SampleController@chooseParam', ['id' => $save]);
	}

	public function updatedata(Request $request)
	{
		//dd('2');	
		$id	= !empty($request->id) ? $request->id : 0;

		$data_old = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id)->first();

		$sample	= !empty($request->sample) ? $request->sample : 0;
		$penerima_contoh = !empty($request->contoh) ? $request->contoh : 0;
		$nama_kontak_pengusul = !empty($request->nama_kontak_pengusul) ? $request->nama_kontak_pengusul : 0;
		$alamat_kontak_pengusul = !empty($request->alamat_kontak_pengusul) ? $request->alamat_kontak_pengusul : 0;
		$company_pengusul = !empty($request->company_pengusul) ? $request->company_pengusul : 0;
		$alamat_company_pengusul = !empty($request->alamat_company_pengusul) ? $request->alamat_company_pengusul : 0;
		$nama_jp = !empty($request->nama_jp) ? $request->nama_jp : 0;
		$type_bayar = !empty($request->type_bayar) ? $request->type_bayar : 0;
		$ket_pen = !empty($request->ket_pen) ? $request->ket_pen : 0;

		$company_biaya = !empty($request->company_biaya) ? $request->company_biaya : 0;
		$alamat_company_biaya = !empty($request->alamat_company_biaya) ? $request->alamat_company_biaya : 0;
		$company_laporan = !empty($request->company_laporan) ? $request->company_laporan : 0;
		$alamat_company_laporan = !empty($request->alamat_company_laporan) ? $request->alamat_company_laporan : 0;

		$uraian_pengujian = !empty($request->uraian_pengujian) ? $request->uraian_pengujian : $data_old->uraian_pengujian;

		$uploadedFile = $request->file('file_ba');
		$uploadedFile_kaji = $request->file('file_kaji_ulang');
		if (!empty($uploadedFile) || !empty($uploadedFile_kaji)) {
			// $destinationPath = 'public/BA';		
			if (!empty($uploadedFile) && !empty($uploadedFile_kaji)) {
				$destinationPath = 'BA';
				$nama_file = $uploadedFile->getClientOriginalName();
				$ext = $uploadedFile->getClientOriginalExtension();
				$filename = time() . $nama_file;
				$uploadedFile->move($destinationPath, $filename);

				$destinationPath_kaji = 'kaji_ulang';
				$nama_file_kaji = $uploadedFile_kaji->getClientOriginalName();
				$ext_kaji = $uploadedFile_kaji->getClientOriginalExtension();
				$filename_kaji = time() . $nama_file_kaji;
				$uploadedFile_kaji->move($destinationPath_kaji, $filename_kaji);

				$data = array(
					'merek_sample'	=> $sample,
					'penerima_contoh'	=> $penerima_contoh,
					// 'type'	=> $nama_jp,
					'type_bayar'	=> $type_bayar,
					// 'nama_kontak_pengusul'	=> $nama_kontak_pengusul,
					// 'alamat_kontak_pengusul'	=> $alamat_kontak_pengusul,
					// 'company_pengusul'	=> $company_pengusul,
					// 'alamat_company_pengusul'	=> $alamat_company_pengusul,
					'ket_pengujian'	=> $ket_pen,
					'company_biaya'	=> $company_biaya,
					'alamat_company_biaya'	=> $alamat_company_biaya,
					'company_laporan'	=> $company_laporan,
					'alamat_company_laporan'	=> $alamat_company_laporan,
					'uraian_pengujian'	=> $uraian_pengujian,
					'file_ba'	=> $filename,
					'file_kaji_ulang'	=> $filename_kaji,
				);
			} else if (!empty($uploadedFile_kaji)) {
				$destinationPath = 'kaji_ulang';
				$nama_file = $uploadedFile_kaji->getClientOriginalName();
				$ext = $uploadedFile_kaji->getClientOriginalExtension();
				$filename = time() . $nama_file;
				$uploadedFile_kaji->move($destinationPath, $filename);
				$data = array(
					'merek_sample'	=> $sample,
					'penerima_contoh'	=> $penerima_contoh,
					// 'type'	=> $nama_jp,
					'type_bayar'	=> $type_bayar,
					// 'nama_kontak_pengusul'	=> $nama_kontak_pengusul,
					// 'alamat_kontak_pengusul'	=> $alamat_kontak_pengusul,
					// 'company_pengusul'	=> $company_pengusul,
					// 'alamat_company_pengusul'	=> $alamat_company_pengusul,
					'ket_pengujian'	=> $ket_pen,
					'company_biaya'	=> $company_biaya,
					'alamat_company_biaya'	=> $alamat_company_biaya,
					'company_laporan'	=> $company_laporan,
					'alamat_company_laporan'	=> $alamat_company_laporan,
					'uraian_pengujian'	=> $uraian_pengujian,
					'file_kaji_ulang'	=> $filename,
				);
			} else {
				$destinationPath = 'BA';
				$nama_file = $uploadedFile->getClientOriginalName();
				$ext = $uploadedFile->getClientOriginalExtension();
				$filename = time() . $nama_file;
				$uploadedFile->move($destinationPath, $filename);
				$data = array(
					'merek_sample'	=> $sample,
					'penerima_contoh'	=> $penerima_contoh,
					// 'type'	=> $nama_jp,
					'type_bayar'	=> $type_bayar,
					// 'nama_kontak_pengusul'	=> $nama_kontak_pengusul,
					// 'alamat_kontak_pengusul'	=> $alamat_kontak_pengusul,
					// 'company_pengusul'	=> $company_pengusul,
					// 'alamat_company_pengusul'	=> $alamat_company_pengusul,
					'ket_pengujian'	=> $ket_pen,
					'company_biaya'	=> $company_biaya,
					'alamat_company_biaya'	=> $alamat_company_biaya,
					'company_laporan'	=> $company_laporan,
					'alamat_company_laporan'	=> $alamat_company_laporan,
					'uraian_pengujian'	=> $uraian_pengujian,
					'file_ba'	=> $filename,
				);
			}
		} else {
			$data = array(
				'merek_sample'	=> $sample,
				'penerima_contoh'	=> $penerima_contoh,
				// 'type'	=> $nama_jp,
				'type_bayar'	=> $type_bayar,
				// 'nama_kontak_pengusul'	=> $nama_kontak_pengusul,
				// 'alamat_kontak_pengusul'	=> $alamat_kontak_pengusul,
				// 'company_pengusul'	=> $company_pengusul,
				// 'alamat_company_pengusul'	=> $alamat_company_pengusul,
				'ket_pengujian'	=> $ket_pen,
				'company_biaya'	=> $company_biaya,
				'alamat_company_biaya'	=> $alamat_company_biaya,
				'company_laporan'	=> $company_laporan,
				'alamat_company_laporan'	=> $alamat_company_laporan,
				'uraian_pengujian'	=> $uraian_pengujian,
			);
		}

		echo DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id)->update($data);
	}
	public function updatedata2(Request $request)
	{
		//dd('2');	
		$id	= !empty($request->id) ? $request->id : 0;

		$data_old = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id)->first();

		$sample	= !empty($request->sample) ? $request->sample : 0;
		$penerima_contoh = !empty($request->contoh) ? $request->contoh : 0;
		$nama_kontak_pengusul = !empty($request->nama_kontak_pengusul) ? $request->nama_kontak_pengusul : 0;
		$alamat_kontak_pengusul = !empty($request->alamat_kontak_pengusul) ? $request->alamat_kontak_pengusul : 0;
		$company_pengusul = !empty($request->company_pengusul) ? $request->company_pengusul : 0;
		$alamat_company_pengusul = !empty($request->alamat_company_pengusul) ? $request->alamat_company_pengusul : 0;
		$nama_jp = !empty($request->nama_jp) ? $request->nama_jp : 0;
		$type_bayar = !empty($request->type_bayar) ? $request->type_bayar : 0;
		$ket_pen = !empty($request->ket_pen) ? $request->ket_pen : 0;
		$uraian_pengujian = !empty($request->uraian_pengujian) ? $request->uraian_pengujian : $data_old->uraian_pengujian;

		$data = array(
			'merek_sample'	=> $sample,
			'penerima_contoh'	=> $penerima_contoh,
			// 'type'	=> $nama_jp,
			'type_bayar'	=> $type_bayar,
			// 'nama_kontak_pengusul'	=> $nama_kontak_pengusul,
			// 'alamat_kontak_pengusul'	=> $alamat_kontak_pengusul,
			// 'company_pengusul'	=> $company_pengusul,
			// 'alamat_company_pengusul'	=> $alamat_company_pengusul,
			'ket_pengujian'	=> $ket_pen,
			'uraian_pengujian'	=> $uraian_pengujian
		);
		echo DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id)->update($data);
	}

	public function updatedataadendum(Request $request)
	{
		//dd('2');	
		$id	= !empty($request->id) ? $request->id : 0;
		$sample	= !empty($request->sample) ? $request->sample : 0;
		$penerima_contoh = !empty($request->contoh) ? $request->contoh : 0;
		$nama_kontak_pengusul = !empty($request->nama_kontak_pengusul) ? $request->nama_kontak_pengusul : 0;
		$alamat_kontak_pengusul = !empty($request->alamat_kontak_pengusul) ? $request->alamat_kontak_pengusul : 0;
		$company_pengusul = !empty($request->company_pengusul) ? $request->company_pengusul : 0;
		$alamat_company_pengusul = !empty($request->alamat_company_pengusul) ? $request->alamat_company_pengusul : 0;
		$nama_jp = !empty($request->nama_jp) ? $request->nama_jp : 0;
		$type_bayar = !empty($request->type_bayar) ? $request->type_bayar : 0;
		$ket_pen = !empty($request->ket_pen) ? $request->ket_pen : 0;
		$catatan_adendum = !empty($request->catatan_adendum) ? $request->catatan_adendum : 0;
		$catatan_adendum_2 = !empty($request->catatan_adendum_2) ? $request->catatan_adendum_2 : 0;

		$company_biaya = !empty($request->company_biaya) ? $request->company_biaya : 0;
		$alamat_company_biaya = !empty($request->alamat_company_biaya) ? $request->alamat_company_biaya : 0;
		$company_laporan = !empty($request->company_laporan) ? $request->company_laporan : 0;
		$alamat_company_laporan = !empty($request->alamat_company_laporan) ? $request->alamat_company_laporan : 0;

		$data = array(
			'merek_sample'	=> $sample,
			'penerima_contoh'	=> $penerima_contoh,
			// 'type'	=> $nama_jp,
			'type_bayar'	=> $type_bayar,
			// 'nama_kontak_pengusul'	=> $nama_kontak_pengusul,
			// 'alamat_kontak_pengusul'	=> $alamat_kontak_pengusul,
			// 'company_pengusul'	=> $company_pengusul,
			// 'alamat_company_pengusul'	=> $alamat_company_pengusul,
			'ket_pengujian'	=> $ket_pen,
			'company_biaya'	=> $company_biaya,
			'alamat_company_biaya'	=> $alamat_company_biaya,
			'company_laporan'	=> $company_laporan,
			'alamat_company_laporan'	=> $alamat_company_laporan,
			'catatan_adendum'	=> $catatan_adendum,
			'catatan_adendum_2'	=> $catatan_adendum_2
		);
		echo DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id)->update($data);
	}
	public function areaFetch(Request $request)
	{
		$table  = '';
		$output = '';
		$select = !empty($request->select) ? 'id_' . $request->select : '';
		$value  = !empty($request->value) ? $request->value : 0;
		$dependent = !empty($request->dependent) ? 'kode_' . $request->dependent : '';

		if (!empty($dependent)) {

			if ($dependent === 'kode_provinsi') {
				$table = 'tbl_provinsi';
				$area = DB::table($table)
					->whereNull('deleted_at')
					->where('id_negara', $value)
					->groupBy('kode_provinsi')
					->get();
			} elseif ($dependent === 'kode_kabupaten') {
				$table = 'tbl_kabupaten';
				$area = DB::table($table)
					->whereNull('deleted_at')
					->where('id_provinsi', $value)
					->groupBy('kode_kabupaten')
					->get();
			} else {
				$area = collect();
			}

			$output = '<option value="" disabled selected>Pilih ' . e(ucfirst($request->dependent)) . '</option>';

			foreach ($area as $a) {
				if ($request->dependent === 'provinsi') {
					$id  = e($a->kode_provinsi);
					$val = e($a->nama_provinsi);
				} else {
					$id  = e($a->kode_kabupaten);
					$val = e($a->nama_kabupaten);
				}

				$output .= '<option value="' . $id . '">' . $val . '</option>';
			}

			echo $output;

		} else {
			$output = '';
			if (!empty($request->select) && !empty($request->value) && $request->select === 'kabupaten') {
				$kab = DB::table('tbl_kabupaten')
					->whereNull('deleted_at')
					->where('kode_kabupaten', $value)
					->first();

				if ($kab) {
					$output = json_encode([
						'lat' => $kab->lat,
						'long' => $kab->long,
					], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); // Mencegah XSS via JSON
				}
			}

			echo $output;
		}
	}

	public function layananFetch(Request $request)
	{
		$select 	= !empty($request->select) ? $request->select : '';
		$value 		= !empty($request->value) ? $request->value : '';
		$dependent 	= !empty($request->dependent) ? $request->dependent : '';
		$type 		= !empty($request->type) ? $request->type : '';
		$opsi		= !empty($request->opsi) ? $request->opsi : 0;
		$selected 	= '';
		$operator 	= '=';
		$count 		= 0;

		$data = DB::table('uji_parameter')
			->where($select, $operator, $value)
			->whereNull('deleted_at')
			->get();

		if ($opsi == 2) {
			$selected 	= 'selected';
			$count 		= $data->count();
		}

		$output = '<option value="" disabled selected>-Pilih Kriteria Uji-</option>';

		foreach ($data as $key => $d) {

			$uraian = '';
			$uraian .= $d->kriteria_uji . '----------' . $d->tarif_kriteria_uji;
			$output .= '<option value="' . $d->id . 'Þ' . $d->tarif_kriteria_uji . 'Þ' . $d->id_analis . 'Þ' . $d->id_layanan . 'Þ' . $d->kriteria_uji . 'Þ' . $d->tarif_layanan . '" ' . $selected . '>' . $uraian . '</option>';
		}

		echo "$output";
	}

	public function layananFetch2(Request $request)
	{
		$select 	= !empty($request->select) ? $request->select : '';
		$value 		= !empty($request->value) ? $request->value : '';
		$dependent 	= !empty($request->dependent) ? $request->dependent : '';
		$type 		= !empty($request->type) ? $request->type : '';
		$kode_uji 	= !empty($request->kode) ? $request->kode : '';
		$opsi		= !empty($request->opsi) ? $request->opsi : 0;
		$selected 	= '';
		$operator 	= '=';
		$count 		= 0;

		if ($kode_uji == 01) {
			$data = DB::table('tbl_jns_uji')
				->where($select, $operator, $value)
				->whereNull('deleted_at')
				->whereIn('kode_uji', [01, 02])
				->get();
		} elseif ($kode_uji == 03) {
			$data = DB::table('tbl_jns_uji')
				->where($select, $operator, $value)
				->whereNull('deleted_at')
				->whereIn('kode_uji', [03, 04])
				->get();
		} else {
			//dd($kode_uji);
			$data = DB::table('tbl_jns_uji')
				->where($select, $operator, $value)
				->where('kode_uji', $kode_uji)
				->whereNull('deleted_at')

				->get();
		}

		if ($opsi == 2) {
			$selected 	= 'selected';
			$count 		= $data->count();
		}

		$output = '<option value="" disabled selected>-Pilih Jenis Pengajuan-</option>';

		foreach ($data as $key => $d) {

			$uraian = '';
			$kode = $d->id_pengujian . 'Þ' . $d->kode_uji;
			$uraian .= $d->jns_pengujian;
			$output .= '<option value="' . $kode . '" ' . $selected . '>' . $uraian . '</option>';
		}

		echo "$output";
	}

	public function layananFetch3(Request $request)
	{
		$select 	= !empty($request->select) ? $request->select : '';
		$value 		= !empty($request->value) ? $request->value : '';
		$dependent 	= !empty($request->dependent) ? $request->dependent : '';
		$selected 	= '';
		$count 		= 0;
		$data = DB::table('tbl_jns_uji')
			->where($select, $operator, $value)
			->whereNull('deleted_at')
			->first();
		$output = '<input value="" disabled selected>-Pilih Jenis Pengajuan-</option>';
		echo "$output";
	}

	public function kategoriFetch(Request $request)
	{
		$kode_peraturan 	= !empty($request->kode_peraturan) ? $request->kode_peraturan : '';
		$modul 	= !empty($request->modul) ? $request->modul : '';
		$jns_tarif = $request->jns_tarif ?? 'simponi';
		$id_pengajuan = $request->id_pengajuan ?? '0';
        $kode_satker = Session::get('_KODESATKER');
		if($kode_satker == '0'){
			$pengujian = DB::table('tbl_uji_kalibrasi')->select('id_satker')->where('id_pengajuan', $id_pengajuan)->first();
			$idsatker = $pengujian->id_satker;
		}else{
			$idsatker = Session::get('_KODESATKER');
		}


		if ($modul == 'pengujian') {
			if ($jns_tarif == 'blu') {
				$data = DB::table('t_tarif')
					->select(
						'id',
						'kode_pp as kode_peraturan',
						'kode_trf as id_kode_kategori_uji',
						'alias as nama'
					)
					->where('id_satker', $idsatker)
					->where('kode_pp', $kode_peraturan)
					->where('kode_uji', 'like', '%pengujian%')
					->where('kdlevel', 1)
					->get();
			} else {
				$data = DB::table('t_simponi')
					->selectRaw('id,kode_peraturan,kdtarif as id_kode_kategori_uji')
					->selectRaw('
						CASE WHEN kode_peraturan = 2021019 THEN
							CONCAT(SUBSTRING_INDEX(ALIAS, "|",2) , " - ", nmitem)
						ELSE
							nmitem
						END as nama
					')
					->where('kode_peraturan', $kode_peraturan)
					->where(function ($query) {
						$query->whereRaw(" (REPLACE(REPLACE(SUBSTRING_INDEX(ALIAS,'|',1), ' ', ''),' ','') = 'II.JASAPELAYANANTEKNISPENGUJIAN' and kdlevel = 2) ")
							->orWhereRaw(" (REPLACE(REPLACE(SUBSTRING_INDEX(ALIAS,'|',1), ' ', ''),' ','') = 'I.JASAPELAYANANTEKNISPENGUJIAN' and kdlevel = 2) ")
							->orWhereRaw(" ( CASE when kode_peraturan = 2021019 then REPLACE(REPLACE(SUBSTRING_INDEX(SUBSTRING_INDEX(ALIAS , '|', -2), '|', 1), ' ', ''),' ','')  = 'I.JASAPELAYANANTEKNISPENGUJIAN' and `kdlevel` = 4 end) ");
					})
					->get();
			}
		} elseif ($modul == 'kalibrasi') {
			if ($jns_tarif == 'blu') {
				$data = DB::table('t_tarif')
					->select(
						'id',
						'kode_pp as kode_peraturan',
						'kode_trf as id_kode_kategori_uji',
						'alias as nama'
					)
					->where('id_satker', $idsatker)
					->where('kode_pp', $kode_peraturan)
					->where('kode_uji', 'like', '%kalibrasi%')
					->where('kdlevel', 1)
					->get();
			} else {
				$data = DB::table('t_simponi')
					->selectRaw('id,kode_peraturan,kdtarif as id_kode_kategori_uji')
					->selectRaw('
					CASE WHEN kode_peraturan = 2021019 THEN
						CONCAT(SUBSTRING_INDEX(ALIAS, "|",2) , " - ", nmitem)
					ELSE
						nmitem
					END as nama
				')
					->where('kode_peraturan', $kode_peraturan)
					->where(function ($query) {
						$query->whereRaw(" (REPLACE(REPLACE(SUBSTRING_INDEX(ALIAS,'|',1), ' ', ''),' ','') = 'III.JASAPELAYANANTEKNISKALIBRASI' and kdlevel = 2) ")
							->orWhereRaw(" (REPLACE(REPLACE(SUBSTRING_INDEX(ALIAS,'|',1), ' ', ''),' ','') = 'II.JASAPELAYANANTEKNISKALIBRASI' and kdlevel = 2) ")
							->orWhereRaw(" ( CASE when kode_peraturan = 2021019 then REPLACE(REPLACE(SUBSTRING_INDEX(SUBSTRING_INDEX(ALIAS , '|', -2), '|', 1), ' ', ''),' ','')  = 'II.JASAPELAYANANTEKNISKALIBRASI' and `kdlevel` = 4 end) ");
					})
					->get();
			}
		} elseif ($modul == 'sertifikasi') {
			if ($jns_tarif == 'blu') {
				$data = DB::table('t_tarif')
					->select(
						'id',
						'kode_pp as kode_peraturan',
						'kode_trf as id_kode_kategori_uji',
						'alias as nama'
					)
					->where('id_satker', $idsatker)
					->where('kode_pp', $kode_peraturan)
					->where('kode_uji', 'like', '%sertifikasi%')
					->where('kdlevel', 1)
					->get();
			}else{
				$data = DB::table('t_simponi')
					->selectRaw('id,kode_peraturan,kdtarif as id_kode_kategori_uji,nmitem as nama')
					->where('kode_peraturan', $kode_peraturan)
					->where(function ($query) {
						$query->whereRaw(" (REPLACE(REPLACE(SUBSTRING_INDEX(ALIAS,'|',1), ' ', ''),' ','') = 'VII.JASAPELAYANANTEKNISSERTIFIKASI' and kdlevel = 2) ");
					})
					->get();
			}
		} elseif ($modul == 'pelatihan') {
			if ($jns_tarif == 'blu') {
				$data = DB::table('t_tarif')
					->select(
						'id',
						'kode_pp as kode_peraturan',
						'kode_trf as id_kode_kategori_uji',
						'alias as nama'
					)
					->where('id_satker', $idsatker)
					->where('kode_pp', $kode_peraturan)
					->where('kode_uji', 'like', '%pelatihan%')
					->where('kdlevel', 1)
					->get();
			}else{
				$data = DB::table('t_simponi')
					->selectRaw('id,kode_peraturan,kdtarif as id_kode_kategori_uji,nmitem as nama')
					->where('kode_peraturan', $kode_peraturan)
					->where(function ($query) {
						$query->whereRaw(" (REPLACE(REPLACE(SUBSTRING_INDEX(ALIAS,'|',1), ' ', ''),' ','') = 'IV.JASAPELAYANANPELATIHANTEKNIS' and kdlevel = 2) ")
							->orWhereRaw(" (REPLACE(REPLACE(SUBSTRING_INDEX(ALIAS,'|',1), ' ', ''),' ','') = 'III.JASAPELAYANANPELATIHANTEKNIS' and kdlevel = 2) ");
					})
					->get();
			}
		} elseif ($modul == 'inspeksi') {
			if ($jns_tarif == 'blu') {
				$data = DB::table('t_tarif')
					->select(
						'id',
						'kode_pp as kode_peraturan',
						'kode_trf as id_kode_kategori_uji',
						'alias as nama'
					)
					->where('id_satker', $idsatker)
					->where('kode_pp', $kode_peraturan)
					->where('kode_uji', 'like', '%inspeksi%')
					->where('kdlevel', 1)
					->get();
			}else{
				$data = DB::table('t_simponi')
					->selectRaw('id,kode_peraturan,kdtarif as id_kode_kategori_uji,nmitem as nama')
					->where('kode_peraturan', $kode_peraturan)
					->where(function ($query) {
						$query->whereRaw(" (REPLACE(REPLACE(SUBSTRING_INDEX(ALIAS,'|',1), ' ', ''),' ','') = 'V.JASAPELAYANANINSPEKSITEKNIS' and kdlevel = 2) ")
							->orWhereRaw(" (REPLACE(REPLACE(SUBSTRING_INDEX(ALIAS,'|',1), ' ', ''),' ','') = 'IV.JASAPELAYANANINSPEKSITEKNIK' and kdlevel = 2) ");
					})
					->get();
			}
		} elseif ($modul == 'teknologiproses') {
			if ($jns_tarif == 'blu') {
				$data = DB::table('t_tarif')
					->select(
						'id',
						'kode_pp as kode_peraturan',
						'kode_trf as id_kode_kategori_uji',
						'alias as nama'
					)
					->where('id_satker', $idsatker)
					->where('kode_pp', $kode_peraturan)
					->where('kode_uji', 'like', '%teknologiproses%')
					->where('kdlevel', 1)
					->get();
			}else{
				$data = DB::table('t_simponi')
					->selectRaw('id,kode_peraturan,kdtarif as id_kode_kategori_uji,nmitem as nama')
					->where('kode_peraturan', $kode_peraturan)
					->where(function ($query) {
						$query->whereRaw(" (REPLACE(REPLACE(SUBSTRING_INDEX(ALIAS,'|',1), ' ', ''),' ','') = 'VI.JASAPELAYANANTEKNISTEKNOLOGIPROSESDANMESIN' and kdlevel = 2) ")
							->orWhereRaw(" (REPLACE(REPLACE(SUBSTRING_INDEX(ALIAS,'|',1), ' ', ''),' ','') = 'V.JASAPELAYANANTEKNISTEKNOLOGIPROSESDANMESIN' and kdlevel = 2) ");
					})
					->get();
			}
		} elseif ($modul == 'konsultasi') {
			if ($jns_tarif == 'blu') {
				$data = DB::table('t_tarif')
					->select(
						'id',
						'kode_pp as kode_peraturan',
						'kode_trf as id_kode_kategori_uji',
						'alias as nama'
					)
					->where('id_satker', $idsatker)
					->where('kode_pp', $kode_peraturan)
					->where('kode_uji', 'like', '%konsultasi%')
					->where('kdlevel', 1)
					->get();
			}else{
				$data = DB::table('t_simponi')
					->selectRaw('id,kode_peraturan,kdtarif as id_kode_kategori_uji,nmitem as nama')
					->where('kode_peraturan', $kode_peraturan)
					->where(function ($query) {
						$query->whereRaw(" (REPLACE(REPLACE(SUBSTRING_INDEX(ALIAS,'|',1), ' ', ''),' ','') = 'VIII.JASAPELAYANANTEKNISKONSULTANSI' and kdlevel = 2) ");
					})
					->get();
			}
		} elseif ($modul == 'lainnya') {
			if ($jns_tarif == 'blu') {
				$data = DB::table('t_tarif')
					->select(
						'id',
						'kode_pp as kode_peraturan',
						'kode_trf as id_kode_kategori_uji',
						'alias as nama'
					)
					->where('id_satker', $idsatker)
					->where('kode_pp', $kode_peraturan)
					->where('kode_uji', 'like', '%lainnya%')
					->where('kdlevel', 1)
					->get();
			}else{
				$data = DB::table('t_simponi')
					->selectRaw('id,kode_peraturan,kdtarif as id_kode_kategori_uji,nmitem as nama')
					->whereRaw("( Case When kode_peraturan = 2021019 then kdlevel = 4 else kdlevel = 2 end)")
					->where('kode_peraturan', $kode_peraturan)
					// ->where(function ($query) {
					// 	$query->whereRaw("REPLACE(SUBSTRING_INDEX(ALIAS,'|',1), ' ', '') = 'VI. HASIL KEGIATAN PRAKTEK PENDIDIKAN VOKASI' ")
					// 		->orWhereRaw("REPLACE(SUBSTRING_INDEX(ALIAS,'|',1), ' ', '') = 'I. JASA PELAYANAN TEKNIS PENGUJIAN' ")
					// 		->orWhereRaw("REPLACE(SUBSTRING_INDEX(ALIAS,'|',1), ' ', '') = 'III. JASA PELAYANAN PELATIHAN TEKNIS' ")
					// 		->orWhereRaw("REPLACE(SUBSTRING_INDEX(ALIAS,'|',1), ' ', '') = 'JASA PELAYANAN PENYELENGGARAAN PENDIDIKAN' ")
					// 		->orWhereRaw("REPLACE(SUBSTRING_INDEX(ALIAS,'|',1), ' ', '') = 'I. JASA PELAYANAN PENYELENGGARAAN PENDIDIKAN' ")
					// 		->orWhereRaw("REPLACE(SUBSTRING_INDEX(ALIAS,'|',1), ' ', '') = 'IX. JASA PENGGUNAAN SARANA DAN PRASARANA SESUAI TUGAS DAN FUNGSI' ")
					// 		->orWhereRaw("REPLACE(SUBSTRING_INDEX(ALIAS,'|',1), ' ', '') = 'X. DENDA ADMINISTRATIF SISTEM INFORMASI INDUSTRI NASIONAL' ")
					// 		->orWhereRaw("REPLACE(SUBSTRING_INDEX(ALIAS,'|',1), ' ', '') = 'XI. JASA PELAYANAN YANG BERASAL DARI KERJASAMA DENGAN PIHAK LAIN' ")
					// 		->orWhereRaw("REPLACE(SUBSTRING_INDEX(ALIAS,'|',1), ' ', '') = 'XII. DENDA ADMINISTRATIF UNTUK PELANGGARAN' ");
					// })
					->get();
			}
		} else {
			if ($jns_tarif == 'blu') {
				$data = DB::table('t_tarif')
					->select(
						'id',
						'kode_pp as kode_peraturan',
						'kode_trf as id_kode_kategori_uji',
						'alias as nama'
					)
					->where('id_satker', $idsatker)
					->where('kode_pp', $kode_peraturan)
					->where('kdlevel', 1)
					->get();
			}else{
				$data = DB::table('t_simponi')
					->selectRaw('id,kode_peraturan,kdtarif as id_kode_kategori_uji,nmitem as nama')
					->where('kdlevel', 2)
					->where('kode_peraturan', $kode_peraturan)
					->get();
			}
		}

		$output = '<option value="" disabled selected>-Pilih Kategori-</option>';

		foreach ($data as $key) {
			$output .= '<option value="' . $key->id . '">' . $key->kode_peraturan . ' | ' . $key->nama . '</option>';
		}

		echo "$output";
	}

	public function kategoriFetchlvl2(Request $request)
	{
		$id 	= !empty($request->id) ? $request->id : '';
		$modul 	= !empty($request->modul) ? $request->modul : '';

		$simponi = DB::table('t_simponi')->where('id', $id)->first();

		$data = DB::table('t_simponi')
			->selectRaw('id,kode_peraturan,kdtarif as id_kode_kategori_uji,nmitem as nama')
			->where('kdlevel', 2)
			->where('kode_peraturan', $simponi->kode_peraturan)
			->whereRaw("REPLACE(SUBSTRING_INDEX(ALIAS,'|',1), ' ', '') = '" . str_replace(" ", "", $simponi->nmitem) . "' ")
			->get();

		$output = '<option value="" disabled selected>-Pilih Kategori-</option>';

		foreach ($data as $key) {
			$output .= '<option value="' . $key->id . '">' . $key->kode_peraturan . ' | ' . $key->nama . '</option>';
		}

		echo "$output";
	}
	public function kategoriFetchlvl2single(Request $request)
	{
		$param 	= !empty($request->param) ? $request->param : '';

		$simponi = DB::table('t_simponi')->where('id', $param)->first();

		$data = DB::table('t_simponi')
			->selectRaw('id,kode_peraturan,kdtarif as id_kode_kategori_uji,nmitem as nama')
			->where('kdlevel', 2)
			->where('kode_peraturan', $simponi->kode_peraturan)
			->whereRaw("SUBSTRING_INDEX(ALIAS,'|',2) = SUBSTRING_INDEX('" . $simponi->ALIAS . "','|',2) ")
			->first();

		// $output = '<option value="" disabled selected>-Pilih Kategori-</option>';

		// foreach ($data as $key) {
		// 	$output .= '<option value="'.$key->id.'">'.$key->kode_peraturan.' | '.$key->nama.'</option>';
		// }

		echo $data->id;
	}


	public function getPaketPrice(Request $request) {}
	public function listPengajuan()
	{
		$select = array('tbl_uji_kalibrasi.*', 'tbl_jns_uji.*');
		$pengajuan = DB::table('tbl_uji_kalibrasi')
			->select(DB::raw('distinct(tbl_uji_parameter.id_pengajuan)'))
			->join('tbl_uji_parameter', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_uji_parameter.id_pengajuan')
			->whereBetween('tbl_uji_kalibrasi.status', array(1, 4))
			->where('tbl_uji_parameter.id_analis', Auth::user()->id)
			->whereNull('tbl_uji_parameter.hasil_analisa')
			->whereNull('tbl_uji_parameter.deleted_at')
			->get();
		$id_pengajuan = array();
		foreach ($pengajuan as $val) {
			array_push($id_pengajuan, $val->id_pengajuan);
		}
		$list = DB::table('tbl_uji_kalibrasi')
			->join('tbl_jns_uji', 'tbl_uji_kalibrasi.id_jenis_pengujian', '=', 'tbl_jns_uji.id_pengujian')
			->whereIn('tbl_uji_kalibrasi.id_pengajuan', $id_pengajuan)
			->get();

		return view('pengajuan/list_pengajuan', ['list' => $list]);
	}
}
