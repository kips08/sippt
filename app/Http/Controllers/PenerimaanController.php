<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Auth;
use Session;

class PenerimaanController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
     //   $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
		// $value = $request->session()->all();
		//Log::error('sarwo');
		Log::info('Showing user profile for user: ');
        return view('demo/demo');
		// return view('home',['value' => $value]);
    }
}
