<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Auth;
use Session;
use Mail;
use Maatwebsite\Excel\Facades\Excel;
use Milon\Barcode\DNS2D;
use Illuminate\Support\Facades\URL;
use Carbon\Carbon;

class DataPengajuan15Controller extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(){
        $this->middleware('auth');
    }

	public function view_biaya(){
		return view('halal.view_biaya');
	}

	public function view_biaya_detail(){
		return view('halal.view_biaya_detail');
	}

	public function view_audit(){
		return view('halal.view_audit');
	}

	public function view_laporan(){
		return view('halal.view_laporan');
	}

	public function view_invoice(){
		return view('halal.view_invoice');
	}

	public function view_arsip(){
		return view('halal.view_arsip');
	}

    
}
