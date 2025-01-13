<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AppPelangganController extends Controller
{
    public function index(){
     	return view('/pelanggan/home');  
    }
}
