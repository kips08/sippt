<?php

namespace App\Http\Controllers;

use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use App\Models\Pelanggan;
use App\Models\User;
use Mail;
use Session;


class RegistrasiPelangganController extends Controller
{

    public function __construct()
    {
    }

    /**
     * Show the customer listings.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function register()
    {
        //dd('demo');
        $negara = DB::table('tbl_negara')->where('deleted_at', null)->orderBy('created_at', 'ASC')->get();
        return view('pelanggan/register', ['negara' => $negara]);
    }

    public function store(Request $request)
    {

        $capcay = Session::get('capcay');
        //jika negara indonesia
        if ($request->negara == 62) {
            $request->validate([
                'type' => 'required',
                'nama_pelanggan' => 'required',
                'negara' => 'required',
                'provinsi' => 'required',
                'kabupaten' => 'required',
                'emails' => 'required|email|unique:tbl_pelanggan',
                'hp' => 'required|numeric',
                'kontak_person' => 'required',
                'hp_kontak_person' => 'required|numeric',
                'alamat' => 'required',
                'nik' => 'unique:tbl_pelanggan',
                'password' => 'confirmed|min:5',
                'capcha' => 'required',
                'file_ktp' => 'required|mimes:jpeg,png,jpg,pdf',
                'kode_pelanggan' => 'nullable|string|max:255'
                //'g-recaptcha-response' => 'required|captcha'
            ]);
        } else {
            $request->validate([
                'type' => 'required',
                'nama_pelanggan' => 'required',
                'negara' => 'required',
                // 'provinsi' => 'required',
                // 'kabupaten' => 'required',
                'emails' => 'required|email|unique:tbl_pelanggan',
                'hp' => 'required|numeric',
                'kontak_person' => 'required',
                'hp_kontak_person' => 'required|numeric',
                'alamat' => 'required',
                'nik' => 'unique:tbl_pelanggan',
                'password' => 'confirmed|min:5',
                'capcha' => 'required',
                'file_ktp' => 'mimes:jpeg,png,jpg,pdf',
                'kode_pelanggan' => 'nullable|string|max:255'
                //'g-recaptcha-response' => 'required|captcha'
            ]);

            //$request->set('provinsi') = "00";
            //$request->set('kabupaten') = "00";
            $request->merge([
                'provinsi' => "00",
                'kabupaten' => "00"
            ]);
        }

        $email = $request->get('emails');
        $cek_email = DB::table('tbl_pelanggan')->whereNull('deleted_at')->where('emails', '=', $email)->first();
        if ($cek_email) {
            return redirect('/pelanggan/register')->with('error', 'Email sudah digunakan');
        }

        $capcha = $request->capcha;
        if ($capcay == $capcha) {
            $uploadedFile = $request->file('file_ktp');
            $fileName = $request->get('nama_pelanggan') . '.' . $uploadedFile->getClientOriginalExtension();
            $path = Storage::disk('public_uploads')->putFileAs('uploads', $uploadedFile, $fileName);

            //cek pelanggan
            $exist = ' ';
            $kodePelanggan = $request->get('kode_pelanggan');
            $cek = DB::table('tbl_pelanggan')->where('deleted_at', '=', null)->where('kode_pelanggan', '=', $kodePelanggan)->first();


            //$kode_pg = DB::table('tbl_pelanggan')->where('id_provinsi',  $request->get('provinsi'))->whereNotNull('kode_pelanggan')->where('kabupaten',  $request->get('kabupaten'))->latest()->first();
            $kode_pg = DB::table('tbl_pelanggan')->whereNotNull('kode_pelanggan')->latest()->first();
            if ($kode_pg) {
                $kode_pg = (int) $kode_pg->id_pelanggan;
                $kode_pg = $kode_pg + 1;
            } else {
                $kode_pg = 1;
            }

            if (!empty($cek)) {
                $exist = 'Y';
            } else {
                //	Log::info($request->get('negara'));
                $nik = $request->get('nik');
                $npwp = $request->get('npwp');
                $kartu = $request->get('kartu');
                $email = $request->get('emails');

                if (isset($nik) && !empty($nik)) {
                    $nik = $nik;
                }
                if (isset($npwp) && !empty($npwp)) {
                    $nik = $npwp;
                }
                if (isset($kartu) && !empty($kartu)) {
                    $nik = $kartu;
                }
                $kode_pelanggan = "P " . $request->get('kabupaten') . " " . $request->get('type') . " 0000" . $kode_pg;

                if ($request->negara == 62) {
                    $pelanggan = new Pelanggan([
                        'nama_pelanggan' => $request->get('nama_pelanggan'),
                        'emails' => $request->get('emails'),
                        'hp' => $request->get('hp'),
                        'kode_pelanggan' => $kode_pelanggan,
                        'kontak_person' => $request->get('kontak_person'),
                        'hp_kontak_person' => $request->get('hp_kontak_person'),
                        'id_negara' => $request->get('negara'),
                        'id_provinsi' => $request->get('provinsi'),
                        'id_kabupaten' => $request->get('kabupaten'),
                        'alamat' => $request->get('alamat'),
                        // 'akses'               =>'pengguna',
                        'nik' => $nik,
                        'file_ktp' => $fileName,
                        'pass_word' => Hash::make($request->get('password')),
                        'type' => $request->get('type'),
                        'lat' => $request->get('lat'),
                        'lot' => $request->get('lot')
                    ]);
                    $pelanggan->save();
                } else {
                    $pelanggan = new Pelanggan([
                        'nama_pelanggan' => $request->get('nama_pelanggan'),
                        'emails' => $request->get('emails'),
                        'hp' => $request->get('hp'),
                        'kode_pelanggan' => $kode_pelanggan,
                        'kontak_person' => $request->get('kontak_person'),
                        'hp_kontak_person' => $request->get('hp_kontak_person'),
                        'id_negara' => $request->get('negara'),
                        'id_provinsi' => 00,
                        'id_kabupaten' => 00,
                        'alamat' => $request->get('alamat'),
                        'nik' => $nik,
                        // 'akses'               =>'pengguna',
                        'file_ktp' => $fileName,
                        'pass_word' => Hash::make($request->get('password')),
                        'type' => $request->get('type'),
                        'lat' => $request->get('lat'),
                        'lot' => $request->get('lot')
                    ]);
                    $pelanggan->save();
                }

            }


            // $contactName = $request->get('nama_pelanggan');
            // $contactEmail = $email;
            // $contactMessage = 'terima kasih telah melakukan registrasi, mohon ditunggu account, akan aktif segera, atau hubungi admin, untuk proses lebih cepat';
            // $data = array('name'=>$contactName, 'email'=>$contactEmail, 'message'=>$contactMessage);
            // Mail::send('mail/register', $data, function($message) use ($contactEmail, $contactName)
            // {
            // $message->to($contactEmail, $contactName);
            // $message->from(env('MAIL_USERNAME','webmail@thebravylab.com'),'Verifikasi Akun email anda');
            // });

            //$pesan = 'Terima kasih telah melakukan registrasi, mohon ditunggu account akan segera aktif dan bisa digunakan';
            //Mail::send('mail/isiemail', array('pesan' => $pesan) , function($pesan) use($request){
            //         $pesan->to($request->get('emails'),'Verifikasi')->subject('Verifikasi Email');
            //         $pesan->from(env('MAIL_USERNAME','SIPPT-BPPI'),'Verifikasi Akun email anda');
            //    });

            $params = $pelanggan->toArray();
            $_pass = !empty($request->password) ? Crypt::encryptString($request->password) : '';
            $user = new User(
                [
                    'name' => $params['nama_pelanggan'],
                    'username' => $request->get('emails'),
                    'password' => $params['pass_word'],
                    '_pass' => $_pass,
                    'email' => $request->get('emails'),
                    'status' => 0,
                    "akses" => "pengguna",
                    'level' => 16,
                ]
            );

            $user->save();

            // $user = User::find($user->id);
            // event(new Registered($user));

            return redirect('/login')->with('success', 'Registrasi berhasil, silahkan login');
        } else {
            return redirect('/registrasipelanggan')->with('error', 'Invalid Captcha');
        }
    }

    public function sendMail(Request $request)
    {
        //dd($request->all());

        $validator = \Validator::make(
            $request->all(),
            [
                'name' => 'required|max:255',
                'email' => 'required|email|max:255',
                'subject' => 'required',
                'bodymessage' => 'required'
            ]
        );

        if ($validator->fails()) {
            return redirect('contact')->withInput()->withErrors($validator);
        }
        $name = $request->name;
        $email = $request->email;
        $title = $request->subject;
        $content = $request->bodymessage;

        Mail::send('emails.visitor_email', ['name' => $name, 'email' => $email, 'title' => $title, 'content' => $content], function ($message) {
            $message->to('your.email@gmail.com')->subject('Subject of the message!');
        });
        // return redirect('contact')->with('status', 'You have successfully sent an email to the admin!');

    }
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
    }
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function remove($id)
    {
    }
}

