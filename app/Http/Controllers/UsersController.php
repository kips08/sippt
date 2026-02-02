<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Auth;
use Illuminate\Support\Facades\Storage;
use Session;
use Mail;
use App\Models\Log as LogModel;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanPelanggan;
use App\Exports\LaporanPengguna;
use File;

class UsersController extends Controller
{
    //

	public function index(){
		//dd('01');
		 $level = Session::get('_LEVEL_NAME');
		 $aksess = Session::get('_AKSES');
		 $satker = Session::get('_KODESATKER');
		 
		if(Session::get('_USERS') > 0){
			// dd($aksess);
			$akses = DB::table('tbl_akses')			
			->get();
           	if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_')
			{
				//dd('01');
				$select		= array('users.*','tbl_pelanggan.*', 'tbl_level.nama_level','users.nik as niks');
				$users 	= DB::table('users')->select($select)->where('users.deleted_at', null)
				->join('tbl_level', 'tbl_level.id', '=', 'users.level')
				->leftJoin('tbl_pelanggan', 'tbl_pelanggan.emails', '=', 'users.username')
				->where('tbl_level.id_satker', $satker)
				->whereRaw("SUBSTRING(nama_level,1,9) <> 'Pelanggan'")
				->get();

				$level = DB::table('tbl_level')
				->select('tbl_level.id','tbl_level.nama_level','tbl_level.kode_satker')
				->leftJoin('tbl_satuankerja','tbl_satuankerja.id_satker','=','tbl_level.kode_satker')
				->where('tbl_level.id_satker', $satker)
				->where('tbl_level.deleted_at', null)
				->get();
				return view('user',['users' => $users,'level' => $level,'akses' => $akses]);
				//dd($users);
			}elseif (Session::get('_LEVEL_NAME') == 'Admin') {
				$select		= array('users.*','tbl_pelanggan.*', 'tbl_level.nama_level','users.nik as niks');
				$users 	= DB::table('users')->select($select)->where('users.deleted_at', null)
				->join('tbl_level', 'tbl_level.id', '=', 'users.level')
				->leftJoin('tbl_pelanggan', 'tbl_pelanggan.emails', '=', 'users.username')
				//  ->where('tbl_level.id_satker', $satker)
				->whereRaw("SUBSTRING(nama_level,1,9) <> 'Pelanggan'")
				->get();

				$level = DB::table('tbl_level')
				->select('tbl_level.id','tbl_level.nama_level','tbl_level.kode_satker')
				->leftJoin('tbl_satuankerja','tbl_satuankerja.id_satker','=','tbl_level.kode_satker')
				// ->where('tbl_level.id_satker', $satker)
				->where('tbl_level.deleted_at', null)
				->get();
				return view('user',['users' => $users,'level' => $level,'akses' => $akses]);
			}else
			{
				$select		= array('users.*','tbl_pelanggan.*', 'tbl_level.nama_level','users.nik as niks');
				$users 	= DB::table('users')->select($select)->where('users.deleted_at', null)
				->join('tbl_level', 'tbl_level.id', '=', 'users.level')
				->leftJoin('tbl_pelanggan', 'tbl_pelanggan.emails', '=', 'users.username')
				->where('tbl_level.id_satker', $satker)
				->whereRaw("SUBSTRING(nama_level,1,9) <> 'Pelanggan'")
				->get();

				$level = DB::table('tbl_level')
				->select('tbl_level.id','tbl_level.nama_level','tbl_level.kode_satker')
				->leftJoin('tbl_satuankerja','tbl_satuankerja.id_satker','=','tbl_level.kode_satker')
				->where('tbl_level.id_satker', $satker)
				->where('tbl_level.deleted_at', null)
				->get();
				return view('user',['users' => $users,'level' => $level,'akses' => $akses]);
			}

            // dd($akses);
			
		}else{
			// return response()->json(['error' => 'Unauthenticated.'], 401);
			return abort(401);
		}
	}
    public function pelanggan(Request $request){
		//dd('dev');
		set_time_limit(0);
		$level = Session::get('_LEVEL_NAME');
		$akses = Session::get('_AKSES');
		$kode_satker = Session::get('_KODESATKER');
		$akses = DB::table('tbl_akses')->get();
		$tgl1_daftar = $request->input('tgl1_daftar');
		$tgl2_daftar = $request->input('tgl2_daftar');
		$tgl1_transaksi = $request->input('tgl1_transaksi');
		$tgl2_transaksi = $request->input('tgl2_transaksi');

		if($kode_satker > 0 ){
			$satker = $kode_satker;
		}else{
			$satker = $request->input('satker');
		}
		
		if(Session::get('_USERS') > 0){
			$satkers = DB::table('tbl_satuankerja')->whereNull('deleted_at')->get();

    		$select		= array('users.*','tbl_pelanggan.*', 'tbl_level.nama_level');
			$users 	= DB::table('users')
					->select($select)
					->selectRaw(" date_format(users.created_at, '%d-%m-%Y') as tgl_daftar")
					->leftJoin('tbl_pelanggan', 'tbl_pelanggan.emails', '=', 'users.email')
					->join('tbl_level', 'tbl_level.id', '=', 'users.level')
					// ->where('users.deleted_at', null)
					->whereRaw("SUBSTRING(nama_level,1,9) = 'Pelanggan'");
			
			
			if ($tgl1_daftar != null && $tgl2_daftar != null) {
				$users = $users->whereBetween(DB::raw("date_format(users.created_at, '%Y-%m-%d')"), [$tgl1_daftar, $tgl2_daftar]);
			}

			if ($tgl1_transaksi != null && $tgl2_transaksi != null && $satker > 0) {
				$users = $users
						->join('tbl_uji_kalibrasi', 'tbl_uji_kalibrasi.created_by', '=', 'users.id')
						->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'tbl_uji_kalibrasi.id_satker')
						->where('tbl_satuankerja.id_satker', $satker)
						->whereBetween(DB::raw("date_format(tbl_uji_kalibrasi.created_at, '%Y-%m-%d')"), [$tgl1_transaksi, $tgl2_transaksi]);
			}

			$users = $users->groupBy('users.id')->get();

            $jenisPelanggan = DB::table("tbl_jenis_pelanggan")->get();
			$negara = DB::table('tbl_negara')->where('deleted_at', null)->orderBy('created_at', 'ASC')->get();

			$level = DB::table('tbl_level')
			->select('tbl_level.id','tbl_level.nama_level','tbl_level.kode_satker')
			->leftJoin('tbl_satuankerja','tbl_satuankerja.id_satker','=','tbl_level.kode_satker')
			->where('tbl_level.id_satker', $kode_satker)
			->where('tbl_level.deleted_at', null)
			->get();

			if ($request->has('export')) {
				switch ($request->input('export')) {
					case 'xls':
							// $satker = DB::table('tbl_satuankerja')->select('id_provinsi')->where('id_satker',$kode_satker)->first();
							// if($tgl1_transaksi == null || $tgl2_transaksi == null){
							// 	$tgl1_transaksi = date('Y-m-01');
							// 	$tgl2_transaksi = date('Y-m-t');
							// }
							$namaFile = "Laporan List Pelanggan.xlsx";
							$user = User::find(Auth::user()->id); 
							$data = DB::table('users')
								->select(
									'tbl_pelanggan.*',
									'users.status',
									DB::raw("DATE_FORMAT(users.created_at, '%d-%m-%Y') as tgl_daftar")
								)
								->leftJoin('tbl_pelanggan', 'tbl_pelanggan.emails', '=', 'users.email')
								->join('tbl_level', 'tbl_level.id', '=', 'users.level')
								// ->whereNull('users.deleted_at')
								->whereRaw("SUBSTRING(tbl_level.nama_level,1,9) = 'Pelanggan'");

							// filter daftar (users.created_at)
							if ($tgl1_daftar && $tgl2_daftar) {
								$data->whereBetween(DB::raw("DATE(users.created_at)"), [$tgl1_daftar, $tgl2_daftar]);
							}

							// filter transaksi + satker
							if ($tgl1_transaksi && $tgl2_transaksi && $satker > 0) {
								$data->addSelect('tbl_satuankerja.nama_satker')
								->addSelect(
									DB::raw("COUNT(tbl_uji_kalibrasi.id_pengajuan) as total_pengajuan"),
									DB::raw("SUM(CASE WHEN tbl_uji_kalibrasi.status = 0 THEN 1 ELSE 0 END) as draft"),
									DB::raw("SUM(CASE WHEN tbl_uji_kalibrasi.status = 1 THEN 1 ELSE 0 END) as `order`"),
									DB::raw("SUM(CASE WHEN tbl_uji_kalibrasi.status = 2 AND tbl_uji_kalibrasi.next_urutan = 0 THEN 1 ELSE 0 END) as cancel"),
									DB::raw("SUM(CASE WHEN tbl_uji_kalibrasi.status = 2 AND tbl_uji_kalibrasi.next_urutan > 0 THEN 1 ELSE 0 END) as reject"),
									DB::raw("SUM(CASE WHEN tbl_uji_kalibrasi.status = 3 THEN 1 ELSE 0 END) as proses"),
									DB::raw("SUM(CASE WHEN tbl_uji_kalibrasi.status = 4 THEN 1 ELSE 0 END) as selesai")
								)
								->join('tbl_uji_kalibrasi', 'tbl_uji_kalibrasi.created_by', '=', 'users.id')
								->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'tbl_uji_kalibrasi.id_satker')
								->where('tbl_satuankerja.id_satker', $satker) // konsisten: pakai $satker
								->whereBetween(DB::raw("DATE(tbl_uji_kalibrasi.created_at)"), [$tgl1_transaksi, $tgl2_transaksi]);
							}

							// pastikan unik per user
							$data = $data->groupBy('users.id')->get();

							$file = Excel::download(new LaporanPelanggan($user->name, $data), $namaFile);

							return $file;
						break;
					default:
						break;
				}
			}
			return view('user2',
				[
					'users' => $users,
					'level' => $level,
					'akses' => $akses,
					'jenisPelanggan' => $jenisPelanggan,
					'negara' => $negara,
					'satkers' => $satkers,
					'satker' => $satker,
					'tgl1_daftar' => $tgl1_daftar,
					'tgl2_daftar' => $tgl2_daftar,
					'tgl1_transaksi' => $tgl1_transaksi,
					'tgl2_transaksi' => $tgl2_transaksi
				]
			);
		}else{
			// return response()->json(['error' => 'Unauthenticated.'], 401);
			return abort(401);
		}
	}
	function Cetakpelanggan(){
		ini_set('max_execution_time', 0);
	}
	
    public function Profile(){
        $user_id = Auth::user()->id;
        $select		= array('users.*','tbl_pelanggan.*');
        $users 	= DB::table('users')->select($select)->where('users.deleted_at', null)
            ->where('id',"=",$user_id)
            ->join('tbl_pelanggan', 'tbl_pelanggan.emails', '=', 'users.email')
            ->get()->first();

        $negara = DB::table('tbl_negara')->where('deleted_at', null)->get();

        return view('profile',['users' => $users, 'negara' => $negara]);
	}
	public function update(Request $request){
        $validate = $this->validate($request , [
            'email' => 'required|unique:users,email,'.$request->id_user,
            'username' => 'required|unique:users,username,'.$request->id_user
        ], [
            'email.unique' => 'email sudah digunakan',
            'username.unique' => 'username sudah digunakan',
        ]);

		$_pass = !empty($request->password) ? Crypt::encryptString($request->password) : '';
        $password = !empty($request->password) ? Hash::make($request->password) : '';

        $user = User::find($request->id_user);
        $pelanggan = Pelanggan::where(['emails' => $user->email, 'deleted_at' => null])->get()->first();

        $user->name = $request->fullname;
        $user->email = $request->email;
        $user->username = $request->username;
        $request->password != null ? $user->_pass =  $_pass : '';
        $request->password != null ? $user->password =  $password : '';

        $pelanggan->nama_pelanggan = $request->fullname;
        $pelanggan->NIK = $request->NIK;
        $pelanggan->emails = $request->email;
        $pelanggan->hp = $request->hp;
        $pelanggan->alamat = $request->alamat;
        if($request->hasFile('file_ktp')){
            $fileName = $user->name . '.' . $request->file('file_ktp')->getClientOriginalExtension() ;
            $pelanggan->file_ktp = $fileName ;
            Storage::disk('public_uploads')->putFileAs('uploads', $request->file('file_ktp'), $fileName);
        }
        $request->password != null ? $pelanggan->pass_word = $password : '';
        $pelanggan->kontak_person = $request->kontak_person;
        $pelanggan->hp_kontak_person = $request->hp_kontak_person;
        $request->negara != null ? $pelanggan->id_negara = $request->negara : '' ;
        $request->provinsi != null ? $pelanggan->id_provinsi = $request->provinsi : '' ;
        $request->kabupaten != null ? $pelanggan->id_kabupaten = $request->kabupaten : '' ;

        $user->save();
        $pelanggan->save();

        return redirect('User/Profile');
	}

	public function simpan(Request $request){

		$id_user = !empty($request->id_user) ? (int)$request->id_user : 0;
		$fullname = !empty($request->fullname) ? $request->fullname : '';
		$email = !empty($request->email) ? $request->email : '';
		$status = !empty($request->status) ? (int)$request->status : '0';
		$level = !empty($request->level) ? $request->level : '';
		$akses = !empty($request->aksesi) ? $request->aksesi : '';
		//$username = !empty($request->username) ? Crypt::encryptString($request->username) : '';
		$username = !empty($request->username) ? $request->username : '';
		$_pass = !empty($request->password) ? Crypt::encryptString($request->password) : '';
		$password = !empty($request->password) ? Hash::make($request->password) : '';
		$nik = !empty($request->nik) ? $request->nik : '';
		$no_hp = !empty($request->no_hp) ? $request->no_hp : '';
        // dd($nik); 
		// if ($username == 'admin')
		// {
        // $level = 1;
		// }
		$data = array();
		$data = array(
			'username'		=> $username,
			'name'			=> $fullname,
			'email'			=> $email,
			'level'			=> $level,
			'akses'			=> 'akses',
			'NIK'			=> $nik,
			'no_hp'			=> $no_hp,
			'status'		=> $status
		);
		if(!empty($password)){
			$data += array('password' => $password);
			$data += array('_pass' => $_pass);
		}

		
		

		$save = 0;
		
		if($id_user > 0){
			$cek_username = DB::table('users')->select('id')->where('username',$username)->whereNull('deleted_at')->first();
			if($cek_username != null && $cek_username->id != $id_user){
				return 'taken';
			}
			$cek_email = DB::table('users')->select('id')->where('email',$email)->whereNull('deleted_at')->first();
			if($cek_username != null && $cek_username->id != $id_user){
				return 'takens';
			}

            $cek_insert = DB::table('users')->where('id',$id_user)->update($data);

            if(substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan'){

                $pelanggan = DB::table("tbl_pelanggan")->where("emails",$email)->get()->first();

                $data2 = [
                    "NIK" => $nik
                ];

                if($request->jenis_pelanggan != null){
                    $data2 += ['type' => $request->jenis_pelanggan];
                }

                if($pelanggan != null){
                    DB::table('tbl_pelanggan')->where('emails',$email)->update($data2);
                }
            }


			$save = $cek_insert;

		    $pesan = 'Terima Kasih Account telah Aktif, Silahkan Login ke Sistem SIPPT-BSKJI';
			//Mail::send('mail/isiemail2', array('pesan' => $pesan) , function($pesan) use($request){
			//        $pesan->to($request->email,'aktivasi account')->subject('Aktivasi Akun');
					// $pesan->from(env('MAIL_USERNAME','SIPPT-BPPI'),'Aktivasi Akun account SIPPT-BPPI');
			//		$pesan->from(env('MAIL_USERNAME','developer2612@gmail.com'),'Aktivasi Akun account SIPPT-BPPI');
			//   });
			//buat log
            $user = Auth::user();
            $idsatker = Session::get('_ID_SATKER');
            $data = [
                'user_name' => $user->username,
                'id_satker' => $idsatker,
                'tanggal' => date("Y-m-d H:i:s"),
                'activity' => "Management User",
                'keterangan' => "update user : ".$username
            ];
            LogModel::create($data);

		}else{
			$cek_username = DB::table('users')->where('username',$username)->whereNull('deleted_at')->first();
			if($cek_username != null){
				return 'taken';
			}
			$cek_email = DB::table('users')->where('email',$username)->whereNull('deleted_at')->first();
			if($cek_username != null){
				return 'takens';
			}
			$data += array('created_at' => date('Y-m-d H:i:s'));
			$save = DB::table('users')->insert($data);

            //buat log
            $user = Auth::user();
            $idsatker = Session::get('_ID_SATKER');
            $data = [
                'user_name' => $user->username,
                'id_satker' => $idsatker,
                'tanggal' => date("Y-m-d H:i:s"),
                'activity' => "Management User",
                'keterangan' => "menambah user : ".$username
            ];
            LogModel::create($data);
		}
		return ''.$save;
	}

   	public function simpan2(Request $request){
		
	  //  dd($request->alamat);
		$id_user = !empty($request->id_user) ? (int)$request->id_user : 0;
		$fullname = !empty($request->fullname) ? $request->fullname : '';
		$no_hp = !empty($request->no_hp) ? $request->no_hp : '';
		$email = !empty($request->email) ? $request->email : '';
		$status = !empty($request->status) ? (int)$request->status : '0';
		$level = !empty($request->level) ? $request->level : '';
		$alamat = !empty($request->alamat) ? $request->alamat : '';
		$nik = !empty($request->nik) ? $request->nik : '';
		$jenis_pelanggan = !empty($request->jenis_pelanggan) ? $request->jenis_pelanggan : '';
		$negara = !empty($request->negara) ? $request->negara : '';
		$provinsi = !empty($request->provinsi) ? $request->provinsi : '';
		$kabupaten = !empty($request->kabupaten) ? $request->kabupaten : '';
		$alamat = !empty($request->alamat) ? $request->alamat : '';
		//$username = !empty($request->username) ? Crypt::encryptString($request->username) : '';
		$username = !empty($request->username) ? $request->username : '';
		$_pass = !empty($request->password) ? Crypt::encryptString($request->password) : '';
		$password = !empty($request->password) ? Hash::make($request->password) : '';

		if ($username == 'admin')
		{
        $level = 1;
		}
		$data_pelanggan = array();
		$data_pelanggan = array(
			'nama_pelanggan'    => $fullname,
			'emails'            => $email,
			'hp'                => $no_hp,
			'id_negara'         => $negara,
			'id_provinsi'       => $provinsi,
			'id_kabupaten'      => $kabupaten,
			'alamat'            => $alamat,
			'NIK'               => $nik,
			'type'             => $jenis_pelanggan,
		);
		$data_user = array();
		$data_user = array(
			'name'			=> $fullname,
			'username'		=> $username,
			'email'			=> $email,
			'status'		=> $status,
			'level'			=> $level
		);
		$data_order = array();
		$data_order = array(
			'type'             => $jenis_pelanggan,
			'company_biaya'	=> $fullname,
			'nama_kontak_pengusul' => $fullname,
			'alamat_kontak_pengusul' => $alamat,
			'hp_pengusul' => $no_hp,
			'email_pengusul' => $email
		);
		if(!empty($password)){
			$data_user += array('password' => $password);
			$data_user += array('_pass' => $_pass);
		}
		$save = 0;
		if($id_user > 0){
			$cek_user = DB::table('users')->where('id',$id_user)->first();
			
			if($cek_user->status == $status){

			}else{
				if($status == 1){
					$content = 'Terima Kasih akun telah Aktif, Silahkan Login ke Sistem SIPPT-BSKJI';

					// Mail::send('mail.data', ['content' => $content] , function($pesan) use($request){
					// 	$pesan->to($request->email,$request->email)->subject('AKUN SIPPT');
					// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
					// });
				}else{
					$content = 'Terima Kasih akun telah Non-Aktif';

					// Mail::send('mail.data', ['content' => $content] , function($pesan) use($request){
					// 	$pesan->to($request->email,$request->email)->subject('AKUN SIPPT');
					// 	$pesan->from(env('MAIL_USERNAME','SIPPT-BSKJI'),'SIPPT-BSKJI');
					// });
				}
			}
			

            if($level == 16){
				$email_user = DB::table('users')->where('id',$id_user)->first();
				$pelanggan = DB::table("tbl_pelanggan")->where("emails",$email_user->email)->first();
			   	$uploadedFile = $request->file('file_ktp');
				   
				if(!empty($uploadedFile)){
					$fileName = $fullname . '.' . $uploadedFile->getClientOriginalExtension();
					$path = Storage::disk('public_uploads')->putFileAs('uploads', $uploadedFile, $fileName);
					$data_pelanggan += array('file_ktp' => $fileName);
				}

                if($pelanggan != null){
                    $cek = DB::table('tbl_pelanggan')->where('id_pelanggan',$pelanggan->id_pelanggan)->update($data_pelanggan);
					
					if($cek){
						$ceks = DB::table('users')->where('id',$id_user)->update($data_user);
						if($ceks){
							$cekss= DB::table('tbl_uji_kalibrasi')->where('created_by',$id_user)->whereIn('status',[1,3])->update($data_order);
						}
					}else{
						$ceks = DB::table('users')->where('id',$id_user)->update($data_user);
						if($ceks){
							$cekss= DB::table('tbl_uji_kalibrasi')->where('created_by',$id_user)->whereIn('status',[1,3])->update($data_order);
						}
					}
                }


            }else{
				$ceks = DB::table('users')->where('id',$id_user)->update($data_user);
						if($ceks){
							$cekss= DB::table('tbl_uji_kalibrasi')->where('created_by',$id_user)->whereIn('status',[1,3])->update($data_order);
						}
			}

			$save = $id_user;

		    
			//Mail::send('mail/isiemail2', array('pesan' => $pesan) , function($pesan) use($request){
			//        $pesan->to($request->email,'aktivasi account')->subject('Aktivasi Akun');
					// $pesan->from(env('MAIL_USERNAME','SIPPT-BPPI'),'Aktivasi Akun account SIPPT-BPPI');
			//		$pesan->from(env('MAIL_USERNAME','developer2612@gmail.com'),'Aktivasi Akun account SIPPT-BPPI');
			//   });
			//buat log
            $user = Auth::user();
            $idsatker = Session::get('_ID_SATKER');
            $data = [
                'user_name' => $user->username,
                'id_satker' => $idsatker,
                'tanggal' => date("Y-m-d H:i:s"),
                'activity' => "Management User",
                'keterangan' => "update user : ".$username
            ];
            LogModel::create($data);

			return redirect('user/pelanggan');
		}else{
			$data_user += array('created_at' => date('Y-m-d H:i:s'));
			$data_user += array('akses' => "pengguna");
			$save = DB::table('users')->insert($data_user);

			$uploadedFile = $request->file('file_ktp');
				   
			if(!empty($uploadedFile)){
				$fileName = $fullname . '.' . $uploadedFile->getClientOriginalExtension();
				$path = Storage::disk('public_uploads')->putFileAs('uploads', $uploadedFile, $fileName);
				$data_pelanggan += array('file_ktp' => $fileName);
			}
			$save2 = DB::table('tbl_pelanggan')->insert($data_pelanggan);

            //buat log
            $user = Auth::user();
            $idsatker = Session::get('_ID_SATKER');
            $data = [
                'user_name' => $user->username,
                'id_satker' => $idsatker,
                'tanggal' => date("Y-m-d H:i:s"),
                'activity' => "Management User",
                'keterangan' => "menambah user : ".$username
            ];
            LogModel::create($data);
			return redirect('user/pelanggan');
		}
		// echo $save;
	}


	public function del(Request $request){
		$id_user = !empty($request->id_user) ? (int)$request->id_user : 0;
		$data = array(
			'deleted_at'	=> date('Y-m-d H:i:s')
		);

		$delete = DB::table('users')->where('id',$id_user)->update($data);

        $username = DB::table('users')->where('id',$id_user)->first();

        $delpelanggan = DB::table('tbl_pelanggan')->where('emails',$username->email)->where('deleted_at', null)->update($data);

        //buat log
        $user = Auth::user();
        $idsatker = Session::get('_ID_SATKER');
        $data = [
            'user_name' => $user->username,
            'id_satker' => $idsatker,
            'tanggal' => date("Y-m-d H:i:s"),
            'activity' => "Management User",
            'keterangan' => "menghapus user : ".$username->username
        ];
        LogModel::create($data);

        echo $delete;
	}

	public function show(Request $request)
    {
        $value = $request->session()->all();
		return view('user',['value' => $value]);
        //
    }

    public function editProfileView(){
		$id_satker = Session::get('_ID_SATKER');
		
		$data['satker'] = DB::table('tbl_satuankerja')->select('survey')
			->where('deleted_at', '=', null)
			->where('id_satker', '=', $id_satker)
			->first();
        return view("edit_profile",$data);
    }

    public function editProfile(Request $request){
        try{
            $idUser = Auth::user()->id;

            $_pass = !empty($request->new_password) ? Crypt::encryptString($request->new_password) : '';
            $password = !empty($request->new_password) ? Hash::make($request->new_password) : '';

            $data = [
                'password' => $password,
                '_pass' => $_pass
            ];

            $user = User::find($idUser)->update($data);

            //return Auth::user()->id;
            return response()->json(['status' => "200", "pesan" => "berhasil" ]);
        }catch(\Exception $e){
            return response()->json(['status' => "500", "pesan" => $e->getMessage() ]);
        }
    }

	public function pusatBantuan(){
		$level = Session::get('_LEVEL_NAME');
		$akses = Session::get('_AKSES');
		$satker = Session::get('_KODESATKER');
		$user_id = Auth::user()->id;

		$bantuan = DB::table('tbl_pusat_bantuan')
					->selectRaw("
						tbl_pusat_bantuan.*,
						users.name as nama_pelanggan
					")
					->join('users','users.id','=','tbl_pusat_bantuan.created_by')
					// ->join('tbl_pelanggan','tbl_pelanggan.emails','=','users.email')
					->get();
		
		return view('pusat-bantuan',['bantuan' => $bantuan, 'akses' => $akses, 'user_id' => $user_id]);
	}

	public function storePusatBantuan(Request $request){

		$id = !empty($request->id) ? $request->id : '';
		$klasifikasi = !empty($request->klasifikasi) ? $request->klasifikasi : '';
		$judul = !empty($request->judul) ? $request->judul : '';
		$status = 'open';
		$created_by = Auth::user()->id;
		$uploadedFile = $request->file('file');
		
		$tgl = date('Ymd');
		$panjang_tgl = (int)strlen($tgl) + (int)2;
		
		$cek_kode = DB::table('tbl_pusat_bantuan')->selectRaw("MAX(SUBSTRING(kode,".$panjang_tgl.")) as kode ")->whereRaw("SUBSTRING_INDEX(kode,'-',1) = '".$tgl."' ")->first();

		$incr = sprintf("%05d", (int)$cek_kode->kode + (int)1);
		$kode = $tgl.'-'.$incr;

		$data = array();

		$save = 0;
		if($id > 0){

			if($uploadedFile){
				// $destinationPath = 'public/Bantuan';
                $destinationPath = 'Bantuan';
				$nama_file = $uploadedFile->getClientOriginalName();
				$ext = $uploadedFile->getClientOriginalExtension();
				$explode = explode('.'.$ext,$nama_file);
				$filename = time().$id_pengajuan.$explode[0].'.'.$ext;
				$uploadedFile->move($destinationPath,$filename);

				$file = DB::table('tbl_pusat_bantuan')->where('id',$id)->first();
				// $destinationPath = 'public/Bantuan';
                $destinationPath = 'Bantuan';
				File::delete($destinationPath.'/'.$file->file);

				$data = array(
					'klasifikasi'	=> $klasifikasi,
					'judul'			=> $judul,
					'file'			=> $filename
				);
			}else {
				$data = array(
					'klasifikasi'	=> $klasifikasi,
					'judul'			=> $judul
				);
			}

            $save = DB::table('tbl_pusat_bantuan')->where('id',$id)->update($data);

		    // $pesan = 'Terima Kasih Account telah Aktif, Silahkan Login ke Sistem SIPPT-BSKJI';
			//Mail::send('mail/isiemail2', array('pesan' => $pesan) , function($pesan) use($request){
			//        $pesan->to($request->email,'aktivasi account')->subject('Aktivasi Akun');
					// $pesan->from(env('MAIL_USERNAME','SIPPT-BPPI'),'Aktivasi Akun account SIPPT-BPPI');
			//		$pesan->from(env('MAIL_USERNAME','developer2612@gmail.com'),'Aktivasi Akun account SIPPT-BPPI');
			//   });
			//buat log
            // $user = Auth::user();
            // $idsatker = Session::get('_ID_SATKER');
            // $data = [
            //     'user_name' => $user->username,
            //     'id_satker' => $idsatker,
            //     'tanggal' => date("Y-m-d H:i:s"),
            //     'activity' => "Management User",
            //     'keterangan' => "update user : ".$username
            // ];
            // LogModel::create($data);

		}else{

			if($uploadedFile){
				// $destinationPath = 'public/Bantuan';
                $destinationPath = 'Bantuan';
				$nama_file = $uploadedFile->getClientOriginalName();
				$ext = $uploadedFile->getClientOriginalExtension();
				$explode = explode('.'.$ext,$nama_file);
				$filename = time().$id_pengajuan.$explode[0].'.'.$ext;
				$uploadedFile->move($destinationPath,$filename);

				$data = array(
					'klasifikasi'	=> $klasifikasi,
					'judul'			=> $judul,
					'status'		=> $status,
					'created_by'	=> $created_by,
					'kode'			=> $kode,
					'file'			=> $filename
				);
			}else {
				$data = array(
					'klasifikasi'	=> $klasifikasi,
					'judul'			=> $judul,
					'status'		=> $status,
					'created_by'	=> $created_by,
					'kode'			=> $kode
				);
			}
			
			$save = DB::table('tbl_pusat_bantuan')->insert($data);

            //buat log
            // $user = Auth::user();
            // $idsatker = Session::get('_ID_SATKER');
            // $data = [
            //     'user_name' => $user->username,
            //     'id_satker' => $idsatker,
            //     'tanggal' => date("Y-m-d H:i:s"),
            //     'activity' => "Management User",
            //     'keterangan' => "menambah user : ".$username
            // ];
            // LogModel::create($data);
		}
		
		return redirect('user/pusat-bantuan');
	}

	public function delPusatBantuan(Request $request){
		$id = !empty($request->id) ? (int)$request->id : 0;

		$file = DB::table('tbl_pusat_bantuan_detail')->where('id_bantuan',$id)->get();
		foreach ($file as $row) {
			// $destinationPath = 'public/Bantuan';
            $destinationPath = 'Bantuan';
			$cek_detail = File::delete($destinationPath.'/'.$row->file);
			$delete_detail = DB::table('tbl_pusat_bantuan_detail')->where('id',$row->id)->delete();
		}

		if($delete_detail){
			$file_bantuan = DB::table('tbl_pusat_bantuan')->where('id',$id)->get();
			// $destinationPath_bantuan = 'public/Bantuan';
            $destinationPath_bantuan = 'Bantuan';
			$cek_detail_bantuan = File::delete($destinationPath_bantuan.'/'.$row->file);
		}

		if($cek_detail_bantuan){
			$delete = DB::table('tbl_pusat_bantuan')->where('id',$id)->delete();
		}else {
			$delete = 1;
		}
	
        echo $delete;
	}

	public function closePusatBantuan(Request $request){

		$id = !empty($request->id) ? $request->id : '';
		$status = !empty($request->status) ? $request->status : '';
		$created_by = Auth::user()->id;
		
		$data = array();

		if($status == 'open'){
			$data = array(
				'status'	=> 'close'
			);
		}else{
			$data = array(
				'status'	=> 'open'
			);
		}

            $save = DB::table('tbl_pusat_bantuan')->where('id',$id)->update($data);

		echo $save;
	}
	
	public function pusatBantuanDetail($id){
		$level = Session::get('_LEVEL_NAME');
		$akses = Session::get('_AKSES');
		$satker = Session::get('_KODESATKER');
		$user_id = Auth::user()->id;

		$pembuat = DB::table('tbl_pusat_bantuan')
					->where('id',$id)->first();


		$bantuan = DB::table('tbl_pusat_bantuan_detail')
					->where('id_bantuan',$id)->get();
					
		return view('pusat-bantuan-detail',['bantuan' => $bantuan, 'akses' => $akses, 'user_id' => $user_id, 'pembuat' => $pembuat]);
	}

	public function storePusatBantuanDetail(Request $request){

		$id = !empty($request->id) ? $request->id : '';
		$id_bantuan = !empty($request->id_bantuan) ? $request->id_bantuan : '';
		$jawaban = !empty($request->jawaban) ? $request->jawaban : '';
		$tanggapan = !empty($request->tanggapan) ? $request->tanggapan : '';
		$created_by = Auth::user()->id;
		$uploadedFile = $request->file('file');
		
		$data = array();

		$save = 0;
		if($id > 0){

			if($uploadedFile){
				// $destinationPath = 'public/Bantuan';
                $destinationPath = 'Bantuan';
				$nama_file = $uploadedFile->getClientOriginalName();
				$ext = $uploadedFile->getClientOriginalExtension();
				$explode = explode('.'.$ext,$nama_file);
				$filename = time().$id_pengajuan.$explode[0].'.'.$ext;
				$uploadedFile->move($destinationPath,$filename);

				$file = DB::table('tbl_pusat_bantuan_detail')->where('id',$id)->first();
				// $destinationPath = 'public/Bantuan';
                $destinationPath = 'Bantuan';
				File::delete($destinationPath.'/'.$file->file);
				
				$data = array(
					'jawaban'	=> $jawaban,
					'tanggapan'	=> $tanggapan,
					'file'		=> $filename
				);
			}else {
				$data = array(
					'jawaban'	=> $jawaban,
					'tanggapan'	=> $tanggapan
				);
			}
			

            $save = DB::table('tbl_pusat_bantuan_detail')->where('id',$id)->update($data);

		}else{

			if($uploadedFile){
				// $destinationPath = 'public/Bantuan';
                $destinationPath = 'Bantuan';
				$nama_file = $uploadedFile->getClientOriginalName();
				$ext = $uploadedFile->getClientOriginalExtension();
				$explode = explode('.'.$ext,$nama_file);
				$filename = time().$id_pengajuan.$explode[0].'.'.$ext;
				$uploadedFile->move($destinationPath,$filename);

				$data = array(
					'jawaban'	=> $jawaban,
					'tanggapan'			=> $tanggapan,
					'id_bantuan' => $id_bantuan,
					'created_by'	=> $created_by,
					'file'		=> $filename
				);
			}else {
				$data = array(
					'jawaban'	=> $jawaban,
					'tanggapan'			=> $tanggapan,
					'id_bantuan' => $id_bantuan,
					'created_by'	=> $created_by
				);
			}
			

			$save = DB::table('tbl_pusat_bantuan_detail')->insert($data);
		}

		return redirect('user/pusat-bantuan/'.$id_bantuan);
	}

	public function delPusatBantuanDetail(Request $request){
		$id = !empty($request->id) ? (int)$request->id : 0;

		$file = DB::table('tbl_pusat_bantuan_detail')->where('id',$id)->first();
		// $destinationPath = 'public/Bantuan';
        $destinationPath = 'Bantuan';
		$cek = File::delete($destinationPath.'/'.$file->file);

		if($cek){
			$delete = DB::table('tbl_pusat_bantuan_detail')->where('id',$id)->delete();
		}else{
			$delete = 1;
		}

        echo $delete;
	}

	public function logActivity(Request $request){
		return view('log-activity');
	}

	public function getLoginLogs(Request $request)
	{
		// 1. Ambil Parameter DataTables
		$draw        = $request->input('draw');
		$start       = $request->input('start', 0);
		$length      = $request->input('length', 10);
		$searchValue = $request->input('search.value');
		$fromDate    = $request->input('from_date');
		$toDate      = $request->input('to_date');

		// 2. Bangun Base Query
		$query = DB::table('tbl_log')
			->leftJoin('users', 'tbl_log.user_name', '=', 'users.username')
			->leftJoin('tbl_level', 'users.level', '=', 'tbl_level.id')
			->where('tbl_log.activity', 'Login')
			->select(
				DB::raw('DATE(tbl_log.created_at) as login_date'),
				DB::raw('MAX(tbl_log.created_at) as created_at'),
				'users.username as user_name',
				'users.email as user_email',
				'users.level',
				'tbl_level.nama_level as role_name',
				DB::raw('COUNT(*) as total_login')
			)
			->groupBy(
				DB::raw('DATE(tbl_log.created_at)'),
				'users.username',
				'users.email',
				'users.level',
				'tbl_level.nama_level'
			);

		// 3. Apply Date Filter
		if (!empty($fromDate) && !empty($toDate)) {
			$query->whereBetween(DB::raw('DATE(tbl_log.created_at)'), [$fromDate, $toDate]);
		}

		// 4. Terapkan Filter Pencarian (Search)
		if (!empty($searchValue)) {
			$query->where(function($q) use ($searchValue) {
				$q->where('users.username', 'like', "%{$searchValue}%")
					->orWhere('users.email', 'like', "%{$searchValue}%")
					->orWhere('tbl_level.nama_level', 'like', "%{$searchValue}%")
					->orWhereRaw('DATE(tbl_log.created_at) like ?', ["%{$searchValue}%"]);
			});
		}

		// 5. Hitung total records (sebelum filter search dan date)
		$totalQuery = DB::table('tbl_log')
			->where('tbl_log.activity', 'Login');
		
		if (!empty($fromDate) && !empty($toDate)) {
			$totalQuery->whereBetween(DB::raw('DATE(tbl_log.created_at)'), [$fromDate, $toDate]);
		}
		
		$totalQuery->select(DB::raw('COUNT(DISTINCT CONCAT(DATE(tbl_log.created_at), "_", tbl_log.created_by, "_", tbl_log.role_id)) as cnt'));
		$totalRecords = $totalQuery->first()->cnt ?? 0;

		// 6. Hitung filtered records
		$filteredQuery = DB::table('tbl_log')
			->leftJoin('users', 'tbl_log.user_name', '=', 'users.username')
			->leftJoin('tbl_level', 'users.level', '=', 'tbl_level.id')
			->where('tbl_log.activity', 'Login')
			->select(
				DB::raw('DATE(tbl_log.created_at) as login_date'),
				'users.level'
			)
			->groupBy(
				DB::raw('DATE(tbl_log.created_at)'),
				'users.level'
			);

		if (!empty($fromDate) && !empty($toDate)) {
			$filteredQuery->whereBetween(DB::raw('DATE(tbl_log.created_at)'), [$fromDate, $toDate]);
		}

		if (!empty($searchValue)) {
			$filteredQuery->where(function($q) use ($searchValue) {
				$q->where('users.username', 'like', "%{$searchValue}%")
					->orWhere('users.email', 'like', "%{$searchValue}%")
					->orWhere('tbl_level.nama_level', 'like', "%{$searchValue}%")
					->orWhereRaw('DATE(tbl_log.created_at) like ?', ["%{$searchValue}%"]);
			});
		}
		$filteredRecords = $filteredQuery->count();

		// 7. Ambil Data dengan Pagination - Urutkan berdasarkan created_at DESC
		$data = $query
			->orderBy('created_at', 'desc')
			->offset($start)
			->limit($length)
			->get();

		return response()->json([
			'draw'            => intval($draw),
			'recordsTotal'    => intval($totalRecords),
			'recordsFiltered' => intval($filteredRecords),
			'data'            => $data
		]);
	}

}
