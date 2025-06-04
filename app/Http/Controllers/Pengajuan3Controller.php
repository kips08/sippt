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


class Pengajuan3Controller extends Controller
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
		$type_bayar = DB::table('tbl_type_bayar')->where('kode', 03)->where('deleted_at', null)->get();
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
				->where('tbl_kontrak.id_satker', $satker[0]->id_satker)
				->where('tbl_kontrak.deleted_at', null)
				->join("tbl_satuankerja", "tbl_satuankerja.id_satker", "=", "tbl_kontrak.id_satker")
				->join("users", "users.id", "=", "tbl_kontrak.kd_lg")
				->join("tbl_pelanggan", "tbl_pelanggan.emails", "=", "users.email")
				->get();

			$pelanggan = DB::table('tbl_pelanggan')->where('deleted_at', null)->where('emails', Auth::user()->email)->first();

			return view('kalibrasi/pengajuan', ['jns_uji' => $jns_uji, 'type' => $type, 'type_bayar' => $type_bayar, 'satker' => $satker, 'pelanggan' => $pelanggan, 'kontrak' => $kontrak]);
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


			return view('kalibrasi/pengajuancs', ['jns_uji' => $jns_uji, 'type' => $type, 'type_bayar' => $type_bayar, 'satker' => $satker, 'pelanggan' => $pelanggan]);
		} else {
			return abort(401);
		}
	}

	public function simpan(Request $request)
	{

		//dd('01');		
		$akses = Session::get('_AKSES');
		if (substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan') {
			$id_pelanggan = !empty($request->id_pelanggan) ? $request->id_pelanggan : 0;
		} else {
			$id_pelanggan = 	Auth::user()->id;
		}

		$id_kontak = !empty($request->kode_pelanggan) ? $request->kode_pelanggan : 0;
		$id_kontrak = !empty($request->kontrak) ? $request->kontrak : 0;
		$kontak = !empty($request->kontak) ? ucwords($request->kontak) : '';
		$al_kontak = !empty($request->al_kontak) ? $request->al_kontak : 0;
		$tel_kontak = !empty($request->tel_kontak) ? $request->tel_kontak : '';
		$email = !empty($request->email) ? $request->email : '';
		$perusahaan = !empty($request->perusahaan) ? ucwords($request->perusahaan) : '';
		$negara = !empty($request->negara) ? ($request->negara) : 0;
		$provinsi = !empty($request->provinsi) ? ($request->provinsi) : 0;
		$kabupaten = !empty($request->kabupaten) ? ($request->kabupaten) : 0;
		$al_prs = !empty($request->al_prs) ? $request->al_prs : '';
		$tel_prs = !empty($request->tel_prs) ? ucwords($request->tel_prs) : '';
		$tgl_pengujian = !empty($request->tgl_pengujian) ? date('Y-m-d', strtotime($request->tgl_pengujian)) : '';
		$nama_barang = !empty($request->nama_barang) ? ucwords($request->nama_barang) : '';
		$merek_sample = !empty($request->merek_sample) ? ucwords($request->merek_sample) : '';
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

		$tarif_baru = !empty($request->tarif_baru) ? $request->tarif_baru : '';

		$uploadedFile = !empty($request->file('userfile')) ? $request->file('userfile') : '';
		//dd($type); ket_jns_pengujian al_kontak
		$save = '';
		$data = array();
		$this->validate($request, [
			'userfile.*' => 'nullable|mimes:xls,jpeg,png,jpg,pdf|max:5000'
		]);

		$penerima_contoh = !empty($request->penerima_contoh) ? $request->penerima_contoh : '';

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
			'kode_uji'		            => $kode_uji,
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
			"ket_jns_pengujian"         => $ket_jns_pengujian,
			"tarif_baru"				=> $tarif_baru,
		);

		$satker = DB::table('tbl_satuankerja')->where('id_satker', $kode_satker)->first();
		
		if(strtolower($satker->keuangan) == 'pnbp'){
			$data['jns_tarif'] = 'pnbp';
		} else if(strtolower($satker->keuangan) == 'blu'){
			$data['jns_tarif'] = 'blu';
		}

		if ($penerima_contoh == 'Kalibrasi di perusahaan') {
			$data['tempat_kalibrasi'] = $request->tempat_kalibrasi;
		}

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

		return redirect()->action('Sample2Controller@chooseParam', ['id' => $save]);
	}
}
