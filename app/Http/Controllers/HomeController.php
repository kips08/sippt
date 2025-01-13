<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use Session;

class HomeController extends Controller
{
	/**
	 * Create a new controller instance.
	 *
	 * @return void
	 */
	public function __construct()
	{
		$this->middleware('auth');
	}

	/**
	 * Show the application dashboard.
	 *
	 * @return \Illuminate\Contracts\Support\Renderable
	 */
	public function index()
	{
	//	dd('01');
		$level = Session::get('_AKSES');
		// dd($level);
		if($level== "adminalat"){
            return redirect("/halaman_utama_alat");
        } else if($level == "adminbahan"){
		return redirect("/pemakaian_bahan");
		}
	    else if (Session::get('_LEVEL_NAME') == 'Admin' || substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_') {
         return redirect('/nasional');
        }
		else if ($level == "sekretaris_bskji") {
         return view('homea');
        }
	    else if ($level == "kepala_bskji") {
         return view('homea');
        }
		else
		{
		return redirect('/depan');	
		}	
		return view('home');
		// return view('home',['value' => $value]);
	}
}
