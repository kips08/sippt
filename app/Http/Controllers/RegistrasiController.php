<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
Use App\Models\Pelanggan;
Use App\Models\User;

class RegistrasiController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(){

    }

    /**
     * Show the customer listings.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(){
		//dd('demo');
		return view('/pelanggan/register');
    }

     /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
     public function register(){
        
     }
    public function save(Request $request){
        $request->validate([
            'nama_pelanggan'=>'required',
            'email'=>'required',
            'hp'=>'required',
            'alamat'=>'required',
            'nik'=>'required',
            'file_ktp'=>'required|mimes:jpeg,png,jpg|max:1000',
        ]);
        $uploadedFile = $request->file('file_ktp');
        $fileName = $request->get('nama_pelanggan').'.'.$uploadedFile->getClientOriginalExtension();
        $path = Storage::disk('public_uploads')->putFileAs('uploads', $uploadedFile, $fileName);
        
        $pelanggan = new Pelanggan([
            'nama_pelanggan' => $request->get('nama_pelanggan'),
            'email' => $request->get('email'),
            'hp' => $request->get('hp'),
            'alamat' => $request->get('alamat'),
            'nik' => $request->get('nik'),
            'file_ktp' => $path,
            'pass_word' => Hash::make($request->get('password')),
        ]);
        $pelanggan->save();

        $params = $pelanggan->toArray();
        $_pass = !empty($request->password) ? Crypt::encryptString($request->password) : '';
        $user = new User([
                'name' 		=> $params['nama_pelanggan'],
                'username' 	=> $params['email'],
                'password' 	=> $params['pass_word'],
                '_pass' 	=> $_pass,
                'email' 	=> $params['email'],
                'status' 	=> 1,
                'level'		=> 16,
            ]
        );
        
        $user->save();
        return redirect('/')->with('success', 'New Pelanggan Saved!');
    }
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id){

    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id){

    }
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id){

    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function remove($id){

    }
}
