<?php

namespace App\Http\Controllers;

use App\Imports\BluTarifImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rules\File;
use Maatwebsite\Excel\Facades\Excel;

class PersyaratanDokumenSertifikasiController extends Controller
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

        $jenis_sertifikasi = DB::table("tbl_sub_jns_sertifikasi as tsjs")->select('id','name')->get();

        if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_') {
            // $view = $type != 'pengujian' ? 'metode-kalibrasi.index' : 'metode-pengujian.index';
            return view("persyaratan-dokumen-sertifikasi.index", ["idsatker" => $idsatker, "jenis_sertifikasi" => $jenis_sertifikasi]);
        } else{
            return redirect("/nasional");
        }
    }

    public function getData(Request $request)
    {
        $paramms = $request->all();
        $perPage = $paramms['length'] ?? 10;
        $page = isset($paramms['start']) ? ($paramms['start'] / $perPage) + 1 : 1;
        $search = $paramms['search']['value'] ?? null;
        $idsatker = Session::get('_KODESATKER');

        $data = DB::table('tbl_persyaratan_dokumen_sertifikasi as tpds')
            ->select('tpds.*', 'tbl_satuankerja.nama_satker as satker_desc', 'tbl_sub_jns_sertifikasi.name as jenis_sertifikasi')
            ->leftJoin('tbl_satuankerja', 'tpds.id_satuankerja', '=', 'tbl_satuankerja.id_satker')
            ->leftJoin("tbl_sub_jns_sertifikasi", 'tbl_sub_jns_sertifikasi.id', 'tpds.id_sub_jns_sertifikasi')
            // ->where('type', $type)
            ->where('tpds.id_satuankerja', $idsatker);

        if (!empty($search)) {
            $data->where(function ($query) use ($search) {
                $query->where('tpds.name', 'like', '%' . $search . '%')
                    ->orWhere('tbl_sub_jns_sertifikasi.name', 'like', '%' . $search . '%')
                    ;
            });
        }

        $data = $data->orderBy('id', 'desc');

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

    public function store(Request $request)
    {

        $view = "persyaratan-dokumen-sertifikasi";

        try {

            $idsatker = Session::get('_KODESATKER');

            $data = [
                'id_satuankerja' => $idsatker,
                'id_sub_jns_sertifikasi' => $request->id_sub_jns_sertifikasi,
                'name' => $request->name
            ];

            DB::table('tbl_persyaratan_dokumen_sertifikasi')->insert($data);

            return redirect($view)->with('success', 'Data berhasil disimpan');
        } catch (\Throwable $th) {
            return redirect($view)->with('error', 'Data gagal disimpan');
        }
    }

    public function show($id)
    {
        $data = DB::table('tbl_persyaratan_dokumen_sertifikasi')->where('id', $id)->first();
        return response()->json($data);
    }

    public function update(Request $request, $id)
    {
        $view = "persyaratan-dokumen-sertifikasi";
        try {
            $idsatker = Session::get('_KODESATKER');
            $data = [
                'id_sub_jns_sertifikasi' => $request->id_sub_jns_sertifikasi,
                'name' => $request->name,
            ];

            DB::table('tbl_persyaratan_dokumen_sertifikasi')->where('id', $id)->update($data);
            return response()->json(['status' => 'success']);
        } catch (\Throwable $th) {
            return response()->json(['status' => 'error'], 500);
        }
    }

    public function destroy($id)
    {
        try {
            DB::table('tbl_persyaratan_dokumen_sertifikasi')->where('id', $id)->delete();
            return response()->json(['status' => 'success']);
        } catch (\Throwable $th) {
            return response()->json(['status' => 'error'], 500);
        }
    }

    // public function getList(Request $request)
    // {
    //     $request->validate([
    //         'type' => 'required|string',
    //     ]);

    //     $paramms = $request->all();
    //     $perPage = $paramms['length'] ?? 10;
    //     $page = isset($paramms['start']) ? ($paramms['start'] / $perPage) + 1 : 1;
    //     $searchs = $paramms['search'] ?? null;
    //     $idsatker = Session::get('_KODESATKER');
    //     $data = DB::table('t_metode')->select('nama', 'metode as id', DB::raw('CONCAT(nama, " | ", metode) as text'))
    //         ->where('satker_id', $request->satker_id)
    //         ->where('type', $request->type);

    //     if ($request->has('search')) {
    //         $data->where(function ($query) use ($searchs) {
    //             $query->where('nama', 'LIKE', '%' . $searchs . '%')
    //                 ->orWhere('metode', 'LIKE', '%' . $searchs . '%');
    //         });
    //     }

    //     $data = $data->limit(100)->get();

    //     return response()->json(['results' => $data]);
    // }
}
