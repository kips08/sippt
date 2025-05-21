<?php

namespace App\Http\Controllers;

use App\Imports\BluTarifImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rules\File;
use Maatwebsite\Excel\Facades\Excel;

class MetodeController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request, $type = 'pengujian')
    {
        $level = Session::get('_LEVEL_NAME');
        $akses = Session::get('_AKSES');
        $idsatker = Session::get('_KODESATKER');

        if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_') {
            $view = $type != 'pengujian' ? 'metode-kalibrasi.index' : 'metode-pengujian.index';
            return view($view);
        }
    }

    public function getData(Request $request, $type)
    {
        $paramms = $request->all();
        $perPage = $paramms['length'] ?? 10;
        $page = isset($paramms['start']) ? ($paramms['start'] / $perPage) + 1 : 1;
        $search = $paramms['search']['value'] ?? null;
        $idsatker = Session::get('_KODESATKER');

        $data = DB::table('t_metode')
            ->select('t_metode.*', 'tbl_satuankerja.nama_satker as satker_desc')
            ->leftJoin('tbl_satuankerja', 't_metode.satker_id', '=', 'tbl_satuankerja.id_satker')
            ->where('type', $type)
            ->where('satker_id', $idsatker);

        if (!empty($search)) {
            $data->where(function ($query) use ($search) {
                $query->where('nama', 'like', '%' . $search . '%')
                    ->orWhere('metode', 'like', '%' . $search . '%');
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

    public function store(Request $request, $type = 'pengujian')
    {
        $view = "metode/$type";
        try {
            $idsatker = Session::get('_KODESATKER');
            $data = [
                'nama' => $request->nama,
                'satker_id' => $idsatker,
                'metode' => $request->metode,
                'type' => $request->type,
            ];

            DB::table('t_metode')->insert($data);
            return redirect($view)->with('success', 'Data berhasil disimpan');
        } catch (\Throwable $th) {
            return redirect($view)->with('error', 'Data gagal disimpan');
        }
    }

    public function show($id)
    {
        $data = DB::table('t_metode')->where('id', $id)->first();
        return response()->json($data);
    }

    public function update(Request $request, $id)
    {
        $view = "metode/$request->type";
        try {
            $idsatker = Session::get('_KODESATKER');
            $data = [
                'nama' => $request->nama,
                'metode' => $request->metode,
            ];

            DB::table('t_metode')->where('id', $id)->update($data);
            return response()->json(['status' => 'success']);
        } catch (\Throwable $th) {
            return response()->json(['status' => 'error'], 500);
        }
    }

    public function destroy($id)
    {
        try {
            DB::table('t_metode')->where('id', $id)->delete();
            return response()->json(['status' => 'success']);
        } catch (\Throwable $th) {
            return response()->json(['status' => 'error'], 500);
        }
    }

    public function getList(Request $request)
    {
        $request->validate([
            'type' => 'required|string',
        ]);

        $paramms = $request->all();
        $perPage = $paramms['length'] ?? 10;
        $page = isset($paramms['start']) ? ($paramms['start'] / $perPage) + 1 : 1;
        $searchs = $paramms['search'] ?? null;
        $idsatker = Session::get('_KODESATKER');
        $data = DB::table('t_metode')->select('nama', 'metode as id', DB::raw('CONCAT(nama, " | ", metode) as text'))
            ->where('satker_id', $request->satker_id)
            ->where('type', $request->type);

        if ($request->has('search')) {
            $data->where(function ($query) use ($searchs) {
                $query->where('nama', 'LIKE', '%' . $searchs . '%')
                    ->orWhere('metode', 'LIKE', '%' . $searchs . '%');
            });
        }

        $data = $data->limit(100)->get();

        return response()->json(['results' => $data]);
    }
}
