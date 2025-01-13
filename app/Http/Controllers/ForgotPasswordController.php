<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\PasswordReset;
use Illuminate\Support\Str;
use Mail;

class ForgotPasswordController extends Controller
{
    public function index()
    {
        return view("auth.passwords.forgot_password");
    }

    public function postEmail(Request $request)
    {

        $request->validate([
            'email' => 'required|email|exists:users',
        ], ['email.exists' => 'Email Belum terdaftar!']);

        $token = Str::random(64);

        $data = [
            "email" => $request->email,
            "token" => $token
        ];

        PasswordReset::create($data);

        Mail::send('auth.passwords.email_reset_password', ['token' => $token], function ($pesan) use ($request) {
            $pesan->to($request->email, $request->email)->subject('Reset Password Notification');
            $pesan->from(env('MAIL_USERNAME'));
        });

        //return $request;

        return back()->with('success', 'We have e-mailed your password reset link');
    }
}
