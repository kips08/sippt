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


class Pengajuan4Controller extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
    }
    public function index()
	{
		//dd('01');
		$user_id = Auth::user()->id;
		$level = Session::get('_LEVEL_NAME');
		$role_id = Session::get('_ROLEID');
		$akses = Session::get('_AKSES');
        $kode_satker_user = Session::get("_KODESATKER");

		$jns_uji = DB::table('tbl_jns_uji')->where('deleted_at', null)->get();
		$jns_sert = DB::table('tbl_jns_sertifikasi')->get();
		$type = DB::table('tbl_jenis_pelanggan')->where('deleted_at', null)->get();
		$type_bayar = DB::table('tbl_type_bayar')->where('kode',05)->where('deleted_at', null)->get();



        //dd('demo');
		if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan')
		{
			$satker = DB::table('tbl_satuankerja')->whereNull('deleted_at')->get();
			//$kontrak = Kontrak::all();
			$user = Auth::user();
			$pelanggan = DB::table("tbl_pelanggan")->where("emails",$user->email)->get();
			$tanggalSekarang = date("Y-m-d h:i:s");
			//return $tanggalSekarang;
			$select = ["tbl_kontrak.*","tbl_satuankerja.nama_satker","tbl_pelanggan.nama_pelanggan","users.id","users.email"];
			$kontrak = DB::table('tbl_kontrak')
			->select($select)
			->where('tbl_kontrak.id_satker',$satker[0]->id_satker)
			//->where('tbl_kontrak.kd_lg',$user->id)
			->where('tbl_kontrak.deleted_at',null)
		  // ->where("tgl_mulai","<=",$tanggalSekarang)
			//->where("tgl_berakhir",">=",$tanggalSekarang)
			->join("tbl_satuankerja","tbl_satuankerja.id_satker","=","tbl_kontrak.id_satker")
			->join("users","users.id","=","tbl_kontrak.kd_lg")
			->join("tbl_pelanggan","tbl_pelanggan.emails","=","users.email")
			->get();
			$pelanggan = DB::table('tbl_pelanggan')->where('deleted_at', null)->where('emails', Auth::user()->email)->first();
			return view('sertifikasi/pengajuan3',['jns_uji' => $jns_uji, 'type' => $type,'type_bayar' => $type_bayar,'jns_sert'=>$jns_sert,'satker' => $satker, 'pelanggan' => $pelanggan , 'kontrak' => $kontrak]);
		}elseif (substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan') {

			$idsatker = Session::get('_KODESATKER');
			$satker = DB::table('tbl_satuankerja')->where('id_satker', $idsatker)->whereNull('deleted_at')->get();
			$pelanggan = DB::table('tbl_pelanggan')
			->select('tbl_pelanggan.*','users.*','tbl_level.id as id_level')
			->Join('users','users.email', '=', 'tbl_pelanggan.emails')
			->join('tbl_level', 'tbl_level.id', '=', 'users.level')
			->whereRaw("SUBSTRING(nama_level,1,9) = 'Pelanggan'")
			->where('users.status', 1)
			->where('tbl_pelanggan.deleted_at', null)
			->where('users.deleted_at', null)
			->get();

            //hanya satker cs itu sendiri
            if( substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' ){
                $satker = DB::table('tbl_satuankerja')
                            ->where("id_satker", $kode_satker_user)
                            ->whereNull('deleted_at')->get();
            }

			return view('sertifikasi/pengajuan3',['jns_uji' => $jns_uji, 'type' => $type,'type_bayar' => $type_bayar,'jns_sert'=>$jns_sert,'satker' => $satker, 'pelanggan' => $pelanggan , 'kontrak' => $kontrak]);
		}else
		{
		return abort(401);
		}
   	}
    public function individu()
	{
		//dd('01');
		$user_id = Auth::user()->id;
		$level = Session::get('_LEVEL_NAME');
		$role_id = Session::get('_ROLEID');
		$akses = Session::get('_AKSES');
        $kode_satker_user = Session::get("_KODESATKER");

		$jns_uji = DB::table('tbl_jns_uji')->where('deleted_at', null)->get();
		$jns_sert = DB::table('tbl_jns_sertifikasi')->get();
		$satker = DB::table('tbl_satuankerja')->whereNull('deleted_at')->get();
		$type = DB::table('tbl_jenis_pelanggan')->where('deleted_at', null)->get();
		$type_bayar = DB::table('tbl_type_bayar')->where('kode',05)->where('deleted_at', null)->get();
        //dd('demo');

		//$kontrak = Kontrak::all();
		$user = Auth::user();
		$pelanggan = DB::table("tbl_pelanggan")->where("emails",$user->email)->get();
		$tanggalSekarang = date("Y-m-d h:i:s");
		//return $tanggalSekarang;

		$select = ["tbl_kontrak.*","tbl_satuankerja.nama_satker","tbl_pelanggan.nama_pelanggan","users.id","users.email"];
		$kontrak = DB::table('tbl_kontrak')
		->select($select)
		->where('tbl_kontrak.id_satker',$satker[0]->id_satker)
		//->where('tbl_kontrak.kd_lg',$user->id)
		->where('tbl_kontrak.deleted_at',null)
		// ->where("tgl_mulai","<=",$tanggalSekarang)
		//->where("tgl_berakhir",">=",$tanggalSekarang)
		->join("tbl_satuankerja","tbl_satuankerja.id_satker","=","tbl_kontrak.id_satker")
		->join("users","users.id","=","tbl_kontrak.kd_lg")
		->join("tbl_pelanggan","tbl_pelanggan.emails","=","users.email")
		->get();

		if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan')
		{
			$pelanggan = DB::table('tbl_pelanggan')->where('deleted_at', null)->where('emails', Auth::user()->email)->first();
			return view('sertifikasi/pengajuan2',['jns_uji' => $jns_uji, 'type' => $type,'type_bayar' => $type_bayar,'jns_sert'=>$jns_sert,'satker' => $satker, 'pelanggan' => $pelanggan , 'kontrak' => $kontrak]);
		}elseif (substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan') {
			$pelanggan = DB::table('tbl_pelanggan')
			->select('tbl_pelanggan.*','users.*','tbl_level.id as id_level')
			->Join('users','users.email', '=', 'tbl_pelanggan.emails')
			->join('tbl_level', 'tbl_level.id', '=', 'users.level')
			->whereRaw("SUBSTRING(nama_level,1,9) = 'Pelanggan'")
			->where('users.status', 1)
			->where('tbl_pelanggan.deleted_at', null)
			->where('users.deleted_at', null)
			->get();

            //hanya satker cs itu sendiri
            if( substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' ){
                $satker = DB::table('tbl_satuankerja')
                            ->where("id_satker", $kode_satker_user)
                            ->whereNull('deleted_at')->get();
            }

			return view('sertifikasi/pengajuan2',['jns_uji' => $jns_uji, 'type' => $type,'type_bayar' => $type_bayar,'jns_sert'=>$jns_sert,'satker' => $satker, 'pelanggan' => $pelanggan , 'kontrak' => $kontrak]);
		}else
		{
		return abort(401);
		}
    }
	public function industri()
	{
		//dd('01');
		$user_id = Auth::user()->id;
		$level = Session::get('_LEVEL_NAME');
		$role_id = Session::get('_ROLEID');
		$akses = Session::get('_AKSES');
        $kode_satker_user = Session::get("_KODESATKER");

		$jns_uji = DB::table('tbl_jns_uji')->where('deleted_at', null)->get();
		$jns_sert = DB::table('tbl_jns_sertifikasi')->get();
		$satker = DB::table('tbl_satuankerja')->whereNull('deleted_at')->get();
		$type = DB::table('tbl_jenis_pelanggan')->where('deleted_at', null)->get();
		$type_bayar = DB::table('tbl_type_bayar')->where('kode',05)->where('deleted_at', null)->get();
        //dd('demo');

		//$kontrak = Kontrak::all();
		$user = Auth::user();
		$pelanggan = DB::table("tbl_pelanggan")->where("emails",$user->email)->get();
		$tanggalSekarang = date("Y-m-d h:i:s");
		//return $tanggalSekarang;

		$select = ["tbl_kontrak.*","tbl_satuankerja.nama_satker","tbl_pelanggan.nama_pelanggan","users.id","users.email"];
		$kontrak = DB::table('tbl_kontrak')
		->select($select)
		->where('tbl_kontrak.id_satker',$satker[0]->id_satker)
		//->where('tbl_kontrak.kd_lg',$user->id)
		->where('tbl_kontrak.deleted_at',null)
	  // ->where("tgl_mulai","<=",$tanggalSekarang)
		//->where("tgl_berakhir",">=",$tanggalSekarang)
		->join("tbl_satuankerja","tbl_satuankerja.id_satker","=","tbl_kontrak.id_satker")
		->join("users","users.id","=","tbl_kontrak.kd_lg")
		->join("tbl_pelanggan","tbl_pelanggan.emails","=","users.email")
		->get();

		if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan')
		{
			$pelanggan = DB::table('tbl_pelanggan')->where('deleted_at', null)->where('emails', Auth::user()->email)->first();
			return view('sertifikasi/pengajuan',['jns_uji' => $jns_uji, 'type' => $type,'type_bayar' => $type_bayar,'jns_sert'=>$jns_sert,'satker' => $satker, 'pelanggan' => $pelanggan , 'kontrak' => $kontrak]);
		}elseif (substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan') {
			$pelanggan = DB::table('tbl_pelanggan')
			->select('tbl_pelanggan.*','users.*','tbl_level.id as id_level')
			->Join('users','users.email', '=', 'tbl_pelanggan.emails')
			->join('tbl_level', 'tbl_level.id', '=', 'users.level')
			->whereRaw("SUBSTRING(nama_level,1,9) = 'Pelanggan'")
			->where('users.status', 1)
			->where('tbl_pelanggan.deleted_at', null)
			->where('users.deleted_at', null)
			->get();

            //hanya satker cs itu sendiri
            if( substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' ){
                $satker = DB::table('tbl_satuankerja')
                            ->where("id_satker", $kode_satker_user)
                            ->whereNull('deleted_at')->get();
            }

			return view('sertifikasi/pengajuan',['jns_uji' => $jns_uji, 'type' => $type,'type_bayar' => $type_bayar,'jns_sert'=>$jns_sert,'satker' => $satker, 'pelanggan' => $pelanggan , 'kontrak' => $kontrak]);
		}else
		{
		return abort(401);
		}
    }
    public function Sni()
	{
		//dd('01');
		$user_id = Auth::user()->id;
		$level = Session::get('_LEVEL_NAME');
		$role_id = Session::get('_ROLEID');
		$akses = Session::get('_AKSES');
        $kode_satker_user = Session::get("_KODESATKER");

		$jns_uji = DB::table('tbl_jns_uji')->where('deleted_at', null)->get();
		$jns_sert = DB::table('tbl_jns_sertifikasi')->get();
		$satker = DB::table('tbl_satuankerja')->whereNull('deleted_at')->get();
		$type = DB::table('tbl_jenis_pelanggan')->where('deleted_at', null)->get();
		$type_bayar = DB::table('tbl_type_bayar')->where('kode',05)->where('deleted_at', null)->get();
        //dd('demo');


		//$kontrak = Kontrak::all();
		$user = Auth::user();
		$tanggalSekarang = date("Y-m-d h:i:s");
		//return $tanggalSekarang;

		$select = ["tbl_kontrak.*","tbl_satuankerja.nama_satker","tbl_pelanggan.nama_pelanggan","users.id","users.email"];
		$kontrak = DB::table('tbl_kontrak')
		->select($select)
		->where('tbl_kontrak.id_satker',$satker[0]->id_satker)
		//->where('tbl_kontrak.kd_lg',$user->id)
		->where('tbl_kontrak.deleted_at',null)
		// ->where("tgl_mulai","<=",$tanggalSekarang)
		//->where("tgl_berakhir",">=",$tanggalSekarang)
		->join("tbl_satuankerja","tbl_satuankerja.id_satker","=","tbl_kontrak.id_satker")
		->join("users","users.id","=","tbl_kontrak.kd_lg")
		->join("tbl_pelanggan","tbl_pelanggan.emails","=","users.email")
		->get();

		if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan')
		{

            // $pelanggan = DB::table("tbl_pelanggan")->where("emails",$user->email)->get();

			$pelanggan = DB::table('tbl_pelanggan')->where('deleted_at', null)->where('emails', Auth::user()->email)->first();
			return view('sertifikasi/pengajuan4',['jns_uji' => $jns_uji, 'type' => $type,'type_bayar' => $type_bayar,'jns_sert'=>$jns_sert,'satker' => $satker, 'pelanggan' => $pelanggan , 'kontrak' => $kontrak,'akses'=>$akses]);
		}elseif (substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan')
		{
			$pelanggan = DB::table('tbl_pelanggan')
			->select('tbl_pelanggan.*','users.*','tbl_level.id as id_level')
			->Join('users','users.email', '=', 'tbl_pelanggan.emails')
			->join('tbl_level', 'tbl_level.id', '=', 'users.level')
			->whereRaw("SUBSTRING(nama_level,1,9) = 'Pelanggan'")
			->where('users.status', 1)
			->where('tbl_pelanggan.deleted_at', null)
			->where('users.deleted_at', null)
			->get();

            //hanya satker cs itu sendiri
            if( substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' ){
                $satker = DB::table('tbl_satuankerja')
                            ->where("id_satker", $kode_satker_user)
                            ->whereNull('deleted_at')->get();
            }

			return view('sertifikasi/pengajuan4',['jns_uji' => $jns_uji, 'type' => $type,'type_bayar' => $type_bayar,'jns_sert'=>$jns_sert,'satker' => $satker, 'pelanggan' => $pelanggan , 'kontrak' => $kontrak,'akses'=>$akses]);
		}else
		{
		return abort(401);
		}
    }
	public function simpan(Request $request){

		//Log::info('demo simpan');
        $akses = Session::get('_AKSES');
		if(substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan')
		{
		$id_pelanggan = !empty($request->id_pelanggan) ? $request->id_pelanggan : 0;
		}else
		{
		$id_pelanggan = 	Auth::user()->id;
		}

		$id_kontak = !empty($request->kode_pelanggan) ? $request->kode_pelanggan : 0;
        $id_kontrak = !empty($request->kontrak) ? $request->kontrak : 0;
		$kontak = !empty($request->kontak) ? $request->kontak : '';
		$al_kontak = !empty($request->al_kontak) ? $request->al_kontak : 0;
		$tel_kontak = !empty($request->tel_kontak) ? $request->tel_kontak : '';
		$email = !empty($request->email) ? $request->email : '';
		$perusahaan = !empty($request->perusahaan) ? $request->perusahaan : '';
		$negara = !empty($request->negara)?($request->negara):0;
		$provinsi = !empty($request->provinsi)?($request->provinsi):0;
		$kabupaten = !empty($request->kabupaten)?($request->kabupaten):0;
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
		$keteranganfile = !empty($request->keteranganfile) ? $request->keteranganfile : '';

		$save = '';
		$data = array();
		$this->validate($request, [
			'userfile.*' => 'nullable|mimes:xls,jpeg,png,jpg,pdf|max:5000',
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
		$id_kontak = !empty($pelanggan->id_pelanggan)? $pelanggan->id_pelanggan:0;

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
			'sample_oleh'				=> 'Pelanggan',
			'ket_pengujian'				=> $keterangan,
			'uraian_pengujian'			=> $uraian,
			'company_biaya'				=> $biaya_nama,
			'alamat_company_biaya'		=> $alamat_biaya,
			'company_laporan'			=> $laporan_nama,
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
			"tarif_baru"				=> $tarif_baru
		);

		$save = 0;
		$save = DB::table('tbl_uji_kalibrasi')->insertGetId($data);
		//untuk organisasi audit
		$data_audit= array();
		if($save > 0){
			$data_audit = array(
			'id_tr'=>$save,
			'alamat' => $request->alamat,
			'jml_personel' => $request->jml_personel,
			'jam_operational'=>$request->jam_operational);
			DB::table('tbl_st_audit')->insert($data_audit);
		}

		$data_tambahan = array();
		if($save > 0){
			$data_tambahan = array('id_tr'=>$save,'text1' => $request->info1,'text2' => $request->info2,'text3'=>$request->info3,'text4'=>$request->info4,'text5'=>$request->info5,'text6'=>$request->info6,'text7'=>$request->info7);
			DB::table('tbl_st_informasi')->insert($data_tambahan);
		}

		$penghitung = 0;
		$data_file = array();
		// $destinationPath = 'public/sert';
        $destinationPath = 'sert';
		if(!empty($uploadedFile) && $save > 0){
			foreach($uploadedFile as $uf){
				$nama_file = $uf->getClientOriginalName();
				$ext = $uf->getClientOriginalExtension();
				$filename = time().$nama_file;
				$uf->move($destinationPath,$filename);
				$data_file = array('file' => $filename,'file_name' => $nama_file,'ext' => $ext,'id_pengajuan'=>$save, 'keterangan' => @$keteranganfile[$penghitung], 'created_at' => date('Y-m-d H:i:s'));
				DB::table('tbl_file_ujikalibrasi')->insert($data_file);
				$penghitung++;
			}
		}

		$data_history = array();
		if($save > 0){
			$data_history = array('id_pengajuan'=>$save,'status' => 1,'created_at' => date('Y-m-d H:i:s'),'urutan'=>0);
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
			'created_at'	=> date('Y-m-d H:i:s') );

			$inbox = DB::table('tbl_inbox')->insert($data_inbox);
		}
		return redirect()->action('Sample3Controller@chooseParam', ['id'=>$save]);

	}
	public function simpan3(Request $request){
        //untuk pelatihan
	    $akses = Session::get('_AKSES');
		if(substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan')
		{
		$id_pelanggan = !empty($request->id_pelanggan) ? $request->id_pelanggan : 0;
		}else
		{
		$id_pelanggan = 	Auth::user()->id;
		}

		$id_kontak = !empty($request->kode_pelanggan) ? $request->kode_pelanggan : 0;
        $id_kontrak = !empty($request->kontrak) ? $request->kontrak : 0;
		$kontak = !empty($request->kontak) ? $request->kontak : '';
		$al_kontak = !empty($request->al_kontak) ? $request->al_kontak : 0;
		$tel_kontak = !empty($request->tel_kontak) ? $request->tel_kontak : '';
		$email = !empty($request->email) ? $request->email : '';
		$perusahaan = !empty($request->perusahaan) ? $request->perusahaan : '';
		$negara = !empty($request->negara)?($request->negara):0;
		$provinsi = !empty($request->provinsi)?($request->provinsi):0;
		$kabupaten = !empty($request->kabupaten)?($request->kabupaten):0;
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
		$id_kontak = !empty($pelanggan->id_pelanggan)? $pelanggan->id_pelanggan:0;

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
			'sample_oleh'				=> 'Pelanggan',
			'ket_pengujian'				=> $keterangan,
			'uraian_pengujian'			=> $uraian,
			'company_biaya'				=> $biaya_nama,
			'alamat_company_biaya'		=> $alamat_biaya,
			'company_laporan'			=> $laporan_nama,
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
			"tarif_baru"				=> $tarif_baru
		);

		$save = 0;
		$save = DB::table('tbl_uji_kalibrasi')->insertGetId($data);
		$data_file = array();
		// $destinationPath = 'public/files';
        $destinationPath = 'files';
		if(!empty($uploadedFile) && $save > 0){
			foreach($uploadedFile as $uf){
				$nama_file = $uf->getClientOriginalName();
				$ext = $uf->getClientOriginalExtension();
				$filename = time().$nama_file;
				$uf->move($destinationPath,$filename);
				$data_file = array('file' => $filename,'file_name' => $nama_file,'ext' => $ext,'id_pengajuan'=>$save,'created_at' => date('Y-m-d H:i:s'));
				DB::table('tbl_file_ujikalibrasi')->insert($data_file);
			}
		}

		//$save = 0;
		//$save = DB::table('tbl_uji_kalibrasi')->insertGetId($data);
		//untuk pendidikan
		$data_audit= array();
		if($save > 0){
			$data_audit = array(
			'id_tr'=>$save,
			'jenjang' => $request->jenjang,
			'nama' => $request->name_sekolah);
			DB::table('tbl_st_pendidikan')->insert($data_audit);
		}

	   //untuk akademis
	    $data_akademis= array();
		if($save > 0){
			$data_akademis = array(
			'id_tr'=>$save,
			'judul' => !empty($request->nama_pelatihan1) ? $request->nama_pelatihan1 : '-',
			'tanggal' => !empty($request->tanggal1) ? date('Y-m-d', strtotime($request->tanggal1)):'',
			'durasi' => !empty($request->durasi1) ? $request->durasi1 :'',
			'ijazah' => !empty($request->ijazah1) ?	$request->ijazah1 :'-',
			'penyelengara' => !empty($request->penyelenggara1) ? $request->penyelenggara1:'-',
			'tempat' => !empty($request->tempat1) ? $request->tempat1:'-'
			);
			DB::table('tbl_st_akademis')->insert($data_akademis);
		}

		$data_akademis2= array();
		if($save > 0){
			$data_akademis2 = array(
			'id_tr'=>$save,
			'judul' => !empty($request->nama_pelatihan2) ? $request->nama_pelatihan2 : '-',
			'tanggal' => !empty($request->tanggal2) ? date('Y-m-d', strtotime($request->tanggal2)):'',
			'durasi' => !empty($request->durasi2) ? $request->durasi2 :'',
			'ijazah' => !empty($request->ijazah2) ?	$request->ijazah2 :'-',
			'penyelengara' => !empty($request->penyelenggara2) ? $request->penyelenggara2:'-',
			'tempat' => !empty($request->tempat2) ? $request->tempat2:'-'
			);
			DB::table('tbl_st_akademis')->insert($data_akademis2);
		}

		$data_akademis3= array();
		if($save > 0){
			$data_akademis3 = array(
			'id_tr'=>$save,
			'judul' => !empty($request->nama_pelatihan3) ? $request->nama_pelatihan3 : '-',
			'tanggal' => !empty($request->tanggal3) ? date('Y-m-d', strtotime($request->tanggal3)):'',
			'durasi' => !empty($request->durasi3) ? $request->durasi3 :'',
			'ijazah' => !empty($request->ijazah3) ?	$request->ijazah3 :'-',
			'penyelengara' => !empty($request->penyelenggara3) ? $request->penyelenggara3:'-',
			'tempat' => !empty($request->tempat3) ? $request->tempat3:'-'
			);
			DB::table('tbl_st_akademis')->insert($data_akademis3);
		}

	    $data_pengalaman= array();
		if($save > 0){
			$data_pengalaman = array(
			'id_tr'=>$save,
			'perusahaan' => !empty($request->perusahaan1) ? $request->perusahaan1 : '',
			'divisi' => !empty($request->divisi1) ? $request->divisi1 : '',
			'posisi' => !empty($request->posisi1) ? $request->posisi1 : '',
			'mulai' => !empty(date('Y-m-d', strtotime($request->mulai1))) ? date('Y-m-d', strtotime($request->mulai1)) : '',
			'berakhir' => !empty(date('Y-m-d', strtotime($request->berakhir1))) ? date('Y-m-d', strtotime($request->berakhir1)) :'',
			'keterangan' => !empty($request->keterangan1) ? $request->keterangan1:''
			);
			DB::table('tbl_st_pengalaman')->insert($data_pengalaman);
		}

	   $data_pengalaman2= array();
		if($save > 0){
			$data_pengalaman2 = array(
			'id_tr'=>$save,
			'perusahaan' => !empty($request->perusahaan2) ? $request->perusahaan2 : '',
			'divisi' => !empty($request->divisi2) ? $request->divisi2 : '',
			'posisi' => !empty($request->posisi2) ? $request->posisi2 : '',
			'mulai' => !empty(date('Y-m-d', strtotime($request->mulai2))) ? date('Y-m-d', strtotime($request->mulai2)) : '',
			'berakhir' => !empty(date('Y-m-d', strtotime($request->berakhir2))) ? date('Y-m-d', strtotime($request->berakhir2)) :'',
			'keterangan' => !empty($request->keterangan2) ? $request->keterangan2:''
			);
			DB::table('tbl_st_pengalaman')->insert($data_pengalaman2);
		}

		$data_pengalaman3= array();
		if($save > 0){
			$data_pengalaman3 = array(
			'id_tr'=>$save,
			'perusahaan' => !empty($request->perusahaan3) ? $request->perusahaan3 : '',
			'divisi' => !empty($request->divisi3) ? $request->divisi3 : '',
			'posisi' => !empty($request->posisi3) ? $request->posisi3 : '',
			'mulai' => !empty(date('Y-m-d', strtotime($request->mulai3))) ? date('Y-m-d', strtotime($request->mulai3)) : '',
			'berakhir' => !empty(date('Y-m-d', strtotime($request->berakhir3))) ? date('Y-m-d', strtotime($request->berakhir3)) :'',
			'keterangan' => !empty($request->keterangan3) ? $request->keterangan3:''
			);
			DB::table('tbl_st_pengalaman')->insert($data_pengalaman3);
		}

		$data_saat_ini= array();
		if($save > 0){
			$data_saat_ini = array(
			'id_tr'=>$save,
			'posisi' => $request->posisi,
			'uraian' => $request->uraian);
			DB::table('tbl_st_pekerjaan')->insert($data_saat_ini);
		}


		$data_history = array();
		if($save > 0){
			$data_history = array('id_pengajuan'=>$save,'status' => 1,'created_at' => date('Y-m-d H:i:s'),'urutan'=>0);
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
			'created_at'	=> date('Y-m-d H:i:s') );
			$inbox = DB::table('tbl_inbox')->insert($data_inbox);
		}
		return redirect()->action('Sample3Controller@chooseParam', ['id'=>$save]);

	}

}
