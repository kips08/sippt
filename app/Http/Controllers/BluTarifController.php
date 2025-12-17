<?php

namespace App\Http\Controllers;

use App\Imports\BluTarifImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rules\File;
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

        if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_' || Session::get('_LEVEL_NAME') == 'Admin') {
            return view('blu-tarif.index');
        }else{
            return abort(401);
        }
    }

    public function getData(Request $request)
    {
        $paramms = $request->all();
        $perPage = $paramms['length'] ?? 10;
        $page = isset($paramms['start']) ? ($paramms['start'] / $perPage) + 1 : 1;
        $search = $paramms['search']['value'] ?? null;
        if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_'){
            $data = DB::table('t_tarif')->where('id_satker', Session::get('_KODESATKER'));
        }else{
            $data = DB::table('t_tarif');
        }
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
            'file' => [
                'required',
                File::types(['csv', 'txt', 'xls', 'xlsx'])
            ]
        ]);

        $file = $request->file('file');
        $nama_file = rand() . $file->getClientOriginalName();
        $file->move(public_path('uploads'), $nama_file);

        $requiredHeaders = ['kode_level', 'judul', 'sub_judul', 'uraian', 'satuan', 'tarif', 'kode_peraturan'];
        $filePath = public_path('uploads/' . $nama_file);
        $fileData = Excel::toArray([], $filePath);
        if (empty($fileData) || !isset($fileData[0][0]) || array_diff($requiredHeaders, $fileData[0][0])) {
            unlink($filePath);
            return redirect('/import-tarif')->with('error', 'File tidak memiliki header yang sesuai.');
        }

        try {
            Excel::import(new BluTarifImport, $filePath);
            unlink(public_path('uploads/' . $nama_file));
            return redirect('/import-tarif')->with('success', 'Data berhasil diimport');
        } catch (\Throwable $th) {
            return redirect('/import-tarif')->with('error', $th->getMessage());
        }
    }
}
