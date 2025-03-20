<?php

namespace App\Http\Controllers;

use App\Imports\BluTarifImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Maatwebsite\Excel\Facades\Excel;

class BluTarifController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $level = Session::get('_LEVEL_NAME');
        $akses = Session::get('_AKSES');
        $idsatker = Session::get('_KODESATKER');

        if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_') {
            return view('blu-tarif.index');
        }
    }

    public function getData(Request $request)
    {
        $paramms = $request->all();
        $perPage = $paramms['length'] ?? 10;
        $page = $paramms['draw'] ?? 1;
        $search = $paramms['search']['value'] ?? null;

        $data = DB::table('t_tarif');
        if (!empty($search)) {
            $data->where(function ($query) use ($search) {
                $query->where('turaian', 'like', '%' . $search . '%')
                    ->orWhere('alias', 'like', '%' . $search . '%');
            });
        }

        $data = $data->paginate($perPage, '*', 'page', $page);

        $data = [
            'search' => $search,
            'draw' => (int) $request->input('draw', 1),
            'recordsTotal' => $data->total(),
            'recordsFiltered' => $data->total(),
            'data' => $data->items(),
        ];

        return response()->json($data);
    }

    public function import(Request $request)
    {
        $this->validate($request, [
            'file' => 'required|mimes:csv,xls,xlsx'
        ]);

        $file = $request->file('file');
        $nama_file = rand() . $file->getClientOriginalName();
        $path = $file->storeAs('/', $nama_file);
        Excel::import(new BluTarifImport, storage_path('/app/' . $nama_file));
        Session::flash('sukses', 'Data berhasil di Impor');
        return redirect('/blu-tarif');
    }
}
