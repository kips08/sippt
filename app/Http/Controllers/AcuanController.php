<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Auth;
use Session;
use App\Models\Log as LogModel;

class AcuanController extends Controller
{
	//
	public function __construct()
	{
		$this->middleware('auth');
	}
	public function index()
	{

		$level = Session::get('_LEVEL_NAME');
		$akses = Session::get('_AKSES');

		$idsatker = Session::get('_KODESATKER');
		if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_') {
			$acuan = DB::table('tbl_acuan')
				->leftJoin('tbl_satuankerja', 'tbl_acuan.id_satker', '=', 'tbl_satuankerja.id_satker')
				->where('tbl_acuan.deleted_at', null)
				->where('tbl_acuan.id_satker', $idsatker)
				->get();
			$satker = DB::table('tbl_satuankerja')->where('deleted_at', null)->where('id_satker', $idsatker)->get();

			return view('acuan', ['acuan' => $acuan, 'satker' => $satker]);
		} else {
			$acuan = DB::table('tbl_acuan')
				->leftJoin('tbl_satuankerja', 'tbl_acuan.id_satker', '=', 'tbl_satuankerja.id_satker')
				->where('tbl_acuan.deleted_at', null)
				->get();
			$satker = DB::table('tbl_satuankerja')->where('deleted_at', null)->get();

			return view('acuan', ['acuan' => $acuan, 'satker' => $satker]);
		}
	}

	public function simpan(Request $request)
	{
		$id 	= !empty($request->id) ? (int)$request->id : 0;
		$nama 	= !empty($request->nama) ? $request->nama : '';
		$id_satker 	= !empty($request->id_satker) ? $request->id_satker : '';
		$acuan 		= !empty($request->acuan) ? $request->acuan : '';
		$no_dokumen 		= !empty($request->no_dokumen) ? $request->no_dokumen : '';
		$edisi 		= !empty($request->edisi) ? $request->edisi : '';
		$revisi 		= !empty($request->revisi) ? $request->revisi : '';
		$tgl_efektif 		= !empty($request->tgl_efektif) ? $request->tgl_efektif : '';
		$type 		= !empty($request->type) ? $request->type : '';
		$save = '';

		$cek_acuan = DB::table('tbl_acuan')
			->where('id', '=', $id)
			->first();
		$_id = !empty($cek_acuan) ? $cek_acuan->id : 0;
		if ((int)$_id > 0 && (int) $id != $_id) {
			$save = 'taken';
		} else {

			$data = array();


			$data = array(
				'nama'		=> $nama,
				'acuan'			=> $acuan,
				'id_satker'		=> $id_satker,
				'no_dokumen'		=> $no_dokumen,
				'edisi'		=> $edisi,
				'revisi'		=> $revisi,
				'tgl_efektif'		=> $tgl_efektif,
				'type'		=> $type,
			);


			if ($id > 0) {
				DB::table('tbl_acuan')->where('id', $id)->update($data);
				$save = $id;

				//buat log
				$user = Auth::user();
				$idsatker = Session::get('_ID_SATKER');
				$data = [
					'user_name' => $user->username,
					'id_satker' => $idsatker,
					'tanggal' => date("Y-m-d H:i:s"),
					'activity' => "Management acuan",
					'keterangan' => "update acuan dengan id " . $id . " : - " . $nama
				];
				LogModel::create($data);
			} else {
				$data += array('created_at' => date('Y-m-d H:i:s'), 'created_by' => Auth::user()->id);
				$save = DB::table('tbl_acuan')->insert($data);

				//buat log
				$user = Auth::user();
				$idsatker = Session::get('_ID_SATKER');
				$data = [
					'user_name' => $user->username,
					'id_satker' => $idsatker,
					'tanggal' => date("Y-m-d H:i:s"),
					'activity' => "Management acuan",
					'keterangan' => "menambah acuan : - " . $nama
				];
				LogModel::create($data);
			}
		}

		// return redirect('acuan');	
		echo $save;
	}

	public function del(Request $request)
	{

		$id = !empty($request->id_del) ? (int)$request->id_del : 0;
		$data = array(
			'deleted_at'	=> date('Y-m-d H:i:s')
		);


		$acuan = DB::table('tbl_acuan')->where('id', $id)->first();
		$user = Auth::user();
		$idsatker = Session::get('_ID_SATKER');
		$data = [
			'user_name' => $user->username,
			'id_satker' => $idsatker,
			'tanggal' => date("Y-m-d H:i:s"),
			'activity' => "Management acuan",
			'keterangan' => "menghapus acuan dengan id : " . $id . " - " . $acuan->nama
		];

		$delete = DB::table('tbl_acuan')->where('id', $id)->delete();
		LogModel::create($data);

		echo $delete;
	}

	public function getList(Request $request)
    {

        $paramms = $request->all();
        $perPage = $paramms['length'] ?? 10;
        $page = isset($paramms['start']) ? ($paramms['start'] / $perPage) + 1 : 1;
        $searchs = $paramms['search'] ?? null;
        $idsatker = Session::get('_KODESATKER');
        $data = DB::table('tbl_acuan')
			->select('nama', 'acuan as id', DB::raw("CONCAT(nama, ' | ', acuan) as text"))
            ->where('id_satker', $request->satker_id)
			->where('type', $request->type);

        if ($request->has('search')) {
            $data->where(function ($query) use ($searchs) {
                $query->where('nama', 'like', '%'.$searchs.'%')
                    ->orWhere('acuan', 'like', '%'.$searchs.'%');
            });
        }

        $datas = $data->limit(100)->get();

        return response()->json(['results' => $datas]);
    }

	public function getListDokumen(Request $request)
    {

        $paramms = $request->all();
        $perPage = $paramms['length'] ?? 10;
        $page = isset($paramms['start']) ? ($paramms['start'] / $perPage) + 1 : 1;
        $searchs = $paramms['search'] ?? null;
        $idsatker = Session::get('_KODESATKER');
        $data = DB::table('tbl_acuan')
			->select('nama', 'no_dokumen as id', DB::raw("CONCAT(nama, ' | ', no_dokumen) as text"))
            ->where('id_satker', $request->satker_id)
			->where('type', $request->type);

        if ($request->has('search')) {
            $data->where(function ($query) use ($searchs) {
                $query->where('nama', 'like', '%'.$searchs.'%')
                    ->orWhere('acuan', 'like', '%'.$searchs.'%');
            });
        }

        $datas = $data->limit(100)->get();

        return response()->json(['results' => $datas]);
    }
}
