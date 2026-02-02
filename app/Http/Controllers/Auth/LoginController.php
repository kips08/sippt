<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use DB;
use Session;
use Cache;
use Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Log as LogModel;
use PHPUnit\Framework\Constraint\Count;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/home';
    protected $username;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->username = $this->findUsername();
    }

    public function findUsername()
    {
        $login = request()->input('username');

        $fieldType = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        request()->merge([$fieldType => $login]);

        return $fieldType;
    }

    /**
     * Get username property.
     *
     * @return string
     */
    public function username()
    {
        return $this->username;
    }

    public function login(Request $request)
    {
        $capcay = Session::get('capcay');
        $this->validate(
            $request,
            [
                'username' => 'required',
                'password' => 'required',
				'capcha' => 'required'
				// 'g-recaptcha-response' => 'required|captcha'
            ]
        );
        
        $user = $request->username;
        $pass = $request->password;
        $capcha = $request->capcha;
        
		if($capcay == $capcha){
            if (\Auth::attempt([
                'username' => $request->username, 'status' => 1,
                'password' => $request->password
            ])) {
                //dd('ff');
                $select = array('users.*','tbl_level.target', 'users.akses', 'tbl_level.wlhu', 'tbl_level.wfterima', 'tbl_level.wbayar', 'tbl_level.no_berita_acara', 'tbl_level.nama_level', 'tbl_level.users', 'tbl_level.id_satker as id_satker', 'tbl_level.satker as satker', 'tbl_level.level as _level', 'tbl_level.uji_parameter', 'tbl_level.area', 'tbl_level.jp', 'tbl_level.pelanggan', 'tbl_level.kode_satker as kode_satker', 'tbl_level.lab','tbl_level.kontrak', 'tbl_level.param', 'tbl_level.tarif_kemenkeu', 'tbl_level.satker', 'tbl_level.survey', 'tbl_level.km', 'tbl_level.kat_km', 'tbl_level.jns_uji', 'tbl_level.data_pengujian', 'tbl_level.layanan', 'tbl_level.biaya_lain as biaya_lain', 'tbl_level.input_hasil as input_hasil', 'tbl_level.data_pengajuan', 'tbl_pelanggan.id_pelanggan', 'tbl_pelanggan.type as typePel');

                $users = DB::table('users')
                            ->select($select)
                            ->where(['users.id' => Auth::user()->id])
                            ->join('tbl_level', 'users.level', '=', 'tbl_level.id')
                            ->leftJoin('tbl_pelanggan', 'users.email', '=', 'tbl_pelanggan.emails')
                            ->first();

                Session::put('_ID', !empty($users->id) ? $users->id : 0);
                //Session::put('_KODESATKER', !empty($users->id_satker) && $users->id_satker : 0);
                Session::put('_KODESATKER', !empty($users->id_satker) ? $users->id_satker : 0);
                Session::put('_POTO', !empty($users->gambar) ? $users->gambar : 0);
                // Session::put('_ROLEID', !empty($users->level) ? $users->level : 0);
                Session::put('_TARGET', !empty($users->target) ? $users->target : 0);
                Session::put('_NAME', !empty($users->name) ? $users->name : 0);
                // Session::put('_LEVEL_NAME', !empty($users->nama_level) ? $users->nama_level : 0);
                Session::put('_USERS', !empty($users->users) && $users->users > 0 ? 1 : 0);
                // Session::put('_LEVEL', !empty($users->_level) && $users->_level > 0 ? 1 : 0);
                Session::put('_AREA', !empty($users->area) && $users->area > 0 ? 1 : 0);
                Session::put('_JP', !empty($users->jp) && $users->jp > 0 ? 1 : 0);
                Session::put('_LAYANAN', !empty($users->layanan) && $users->layanan > 0 ? 1 : 0);

                Session::put('_KONTRAK', !empty($users->kontrak) && $users->kontrak > 0 ? 1 : 0);

                Session::put('_AKSES', !empty($users->akses) ? $users->akses : 0);
                Session::put('_INPUTHASIL', !empty($users->input_hasil) ? $users->input_hasil : 0);
                Session::put('_BIAYA_LAIN', !empty($users->biaya_lain) ? $users->biaya_lain : 0);

                Session::put('_WLHU', !empty($users->wlhu) ? $users->wlhu : 0);
                Session::put('_WFTERIMA', !empty($users->wfterima) ? $users->wfterima : 0);
                Session::put('_WFBACARA', !empty($users->no_berita_acara) ? $users->no_berita_acara : 0);
                Session::put('_WBAYAR', !empty($users->wbayar) ? $users->wbayar : 0);


                Session::put('_PELANGGAN', !empty($users->pelanggan) && $users->pelanggan > 0 ? 1 : 0);
                Session::put('_LAB', !empty($users->lab) && $users->lab > 0 ? 1 : 0);
                Session::put('_PARAM', !empty($users->param) && $users->param > 0 ? 1 : 0);
                Session::put('_TARIF_KEMENKEU', !empty($users->tarif_kemenkeu) && $users->tarif_kemenkeu > 0 ? 1 : 0);
                Session::put('_SATKER', !empty($users->satker) ? $users->satker : 0);
                Session::put('_SURVEY', !empty($users->survey) && $users->survey > 0 ? 1 : 0);
                Session::put('_KM', !empty($users->km) && $users->km > 0 ? 1 : 0);
                Session::put('_KAT_KM', !empty($users->kat_km) && $users->kat_km > 0 ? 1 : 0);
                Session::put('_JNSUJI', !empty($users->jns_uji) && $users->jns_uji > 0 ? 1 : 0);
                Session::put('_DTUJI', $users->data_pengujian > 0 ? 1 : 0);
                Session::put('_UJIPAM', $users->uji_parameter > 0 ? 1 : 0);
                Session::put('_PENGAJUAN', !empty($users->data_pengajuan) && $users->data_pengajuan > 0 ? 1 : 0);
                Session::put('_KDPEL', !empty($users->id_pelanggan) ? $users->id_pelanggan : 0);
                Session::put('_TYPE_PELANGGAN', !empty($users->typePel) ? $users->typePel : '');
                Session::put('_ID_SATKER', !empty($users->id_satker) && $users->id_satker > 0 ? $users->id_satker : 0);
                Session::put('_EMAIL_PELANGGAN', !empty($users->email) ? $users->email : '');

                //region List Role SSO
                $UserRole=DB::table('tbl_role_permissions')->select('tbl_role_permissions.*','tbl_level.nama_level as rolename','users.name as Fullname','tbl_level.akses as level_akses')                    
                        ->join('users', 'users.id', '=', 'tbl_role_permissions.user_id')
                        ->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id')              
                        ->where('tbl_role_permissions.user_id',$users->id)
                        ->get();
                // dd($UserRole);
                if(Count($UserRole))
                {
                    Session::put('_ROLE_SSO_EXIST', 1);
                    Session::put('_ROLE_SSO',$UserRole);

                    $first_role = null;

                    foreach ($UserRole as $row) {
                        if ($row->role_id == $users->level) {
                            $first_role = $row->role_id;
                            $first_rolename = $row->rolename;
                            break;
                        }
                    }

                    if ($first_role == null) {
                        Auth::logout();
                        return redirect('/login')->with('error', 'Akses tidak ditemukan, hubungi admin');
                    }

                    Session::put('_ROLEID', !empty($first_role) ? $first_role : 0);
                    Session::put('_LEVEL', !empty($first_rolename) && $first_rolename > 0 ? 1 : 0);
                    Session::put('_LEVEL_NAME', !empty($first_rolename) ? $first_rolename : 0);
                }
                else
                {
                    if(
                        Session::get('_LEVEL_NAME') == 'Admin' || $users->nama_level == 'Pimpinan' || 
                        substr($users->nama_level,0,6) == 'Admin_' || substr($users->nama_level,0,15) == 'Pimpinan Satker' || 
                        substr($users->nama_level,0,9) == 'Pelanggan'                         
                    )
                    {                        
                        Session::put('_ROLE_SSO_EXIST', 0);
                        Session::put('_ROLE_SSO','');

                        Session::put('_ROLEID', !empty($users->level) ? $users->level : 0);
                        Session::put('_LEVEL', !empty($users->_level) && $users->_level > 0 ? 1 : 0);
                        Session::put('_LEVEL_NAME', !empty($users->nama_level) ? $users->nama_level : 0);
                    }else{
                        Auth::logout();
                        return redirect('/login')->with('error', 'Akses tidak ditemukan, hubungi admin');
                    }
                }            
                //endregion

                //buat log
                $user = Auth::user();
                $idsatker = Session::get('_ID_SATKER');
                $data = [
                    'user_name' => $user->username,
                    'id_satker' => $idsatker,
                    'tanggal' => date("Y-m-d H:i:s"),
                    'activity' => "Login",
                    'keterangan' => "Menggunakan Aplikasi",
                    'created_by' => Session::get('_ID'),
                    'role_id' => Session::get('_ROLEID')
                ];
                LogModel::create($data);
                
                
                
                if(Session::get('_AKSES') == "adminalat"){
                    return redirect("/halaman_utama_alat");
                } else if(Session::get('_AKSES') == "adminbahan"){
                return redirect("/pemakaian_bahan");
                }
                //else if (Session::get('_AKSES') != "admin") {
                    // return redirect('/depan');
                // }
                else if (substr(Session::get('_LEVEL_NAME'), 0, 5) == 'Admin' || substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_') {
                    return redirect('/home');
                }
                else if (Session::get('_AKSES') == "sekretaris_bskji") {
                    return redirect('/home');
                }
                else if (Session::get('_AKSES') == "kepala_bskji") {
                    return redirect('/home');
                }
                else
                {				
                return redirect('/depan');
                }

            }else
            {
            return redirect('/login')->with('error', 'Invalid Username or Password');
            }	
        }else{
            return redirect('/login')->with('error', 'Invalid Captcha');
        }

    }

    public function logout()
    {

        //buat log
        $user = Auth::user();
        $idsatker = Session::get('_ID_SATKER');
        Auth::logout();
        Session::flush();
        Cache::flush();
        $data = [
            'user_name' => $user->username,
            'id_satker' => $idsatker,
            'tanggal' => date("Y-m-d H:i:s"),
            'activity' => "Logout",
            'keterangan' => "User keluar dari aplikasi"
        ];
        LogModel::create($data);

        // auth()->logout();
        // Auth::logout();
        // Auth::guard('web')->logout();
        return redirect('/login');
    }

    public function createCaptcha() {
		$code = rand(0,9).rand(0,9).rand(0,9).rand(0,9).rand(0,9).rand(0,9);
		// $inicapcay = [
		// 	'inicapcay' => $code
		// ];
        Session::put('capcay', $code);
		$test = $this->buatCaptcha($code);
        return $test;
	}

    function buatCaptcha($text)
    {
        
        $width=120;
        $height=40;
        $my_img = imagecreate( $width, $height );
        imagefilledrectangle($my_img, 0, 0, 160, 40, imagecolorallocate($my_img, 244, 245, 245));
        $code="";
        for($i=0;$i<5;$i++){
            $color = imagecolorallocate($my_img, rand(160,230), rand(160,240), rand(160,250));
            imageline($my_img, rand(1,10), rand(2,35), rand(1,140), rand(1,35), $color) ;
        }
        $ellipse_count = 5;
        $grey   = imagecolorallocate($my_img, 128, 128, 128);
        for ($i = 0; $i < $ellipse_count; $i++) {
        $cx = (int)rand(-1*($width/2), $width + ($width/2));
        $cy = (int)rand(-1*($height/2), $height + ($height/2));
        $h  = (int)rand($height/2, 2*$height);
        $w  = (int)rand($width/2, 2*$width);
        $color = imagecolorallocate($my_img, rand(160,230), rand(160,240), rand(160,250));
        imageellipse($my_img, $cx, $cy, $w, $h, $color);
        }

        $n = strlen($text);
        for($i=0;$i<$n;$i++){		
            $color = imagecolorallocate($my_img, rand(0,100), rand(0,100), rand(0,100));
            imagestring( $my_img, 5, (10+(rand(15,17)*$i)), rand(2,15), $text[$i],  $color );
        }			

        header( "Content-type: image/png" );
        imagepng( $my_img );
        // imagecolorallocate( $color );
        return imagedestroy( $my_img );
    }

    
}
