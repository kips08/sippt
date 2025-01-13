<?php

namespace App\Http\Controllers;
use Mail;
use Illuminate\Http\Request;

class EmailDemo extends Controller
{
     
    public function index(){
        return view('mail/formmail');
    }
    public function send(Request $request){
        try{
            Mail::send('mail/isiemail', array('pesan' => $request->pesan) , function($pesan) use($request){
                $pesan->to($request->penerima,'Verifikasi')->subject('Verifikasi Email');
                $pesan->from(env('MAIL_USERNAME','webmail@thebravylab.com'),'Verifikasi Akun email anda');
            });
        }catch (Exception $e){
            return response (['status' => false,'errors' => $e->getMessage()]);
        }
    }
	
	
}
