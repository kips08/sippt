<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\PasswordReset;
use App\Models\User;
use Hash;
use Illuminate\Support\Facades\Crypt;

class ResetPasswordController extends Controller
{
    public function index($token){

        return view("auth.passwords.reset_password",["token" => $token]);
    }

    public function updatePassword(Request $request){

        $request->validate([
            'email' => 'required|email|exists:users',
            'password' => 'required|string|min:6|confirmed',
            'password_confirmation' => 'required',

        ],['email.exists' => 'Email Belum terdaftar!']);

        $cariPasswordReset = PasswordReset::where(["email" => $request->email, "token" => $request->token])
        ->get()->first();

        if($cariPasswordReset != null){
            //return $request->all();

            $data = ["password" => Hash::make($request->password),
                    '_pass' => Crypt::encryptString($request->password)];

            User::where('email', $request->email)->update($data);
            PasswordReset::where("email", $request->email)->delete();

            return redirect('/login')->with('success', 'Your password has been changed!');
        }else{
            return back()->with('error', 'Invalid Token!');
        }

        //return $request;

        //return redirect('/login')->with('success', 'Your password has been changed!');
    }
}
