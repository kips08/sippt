<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Auth;
use Session;

class MPelatihanController extends Controller
{
	public function index()
	{
		//dd('01');
		$select = array('tbl_mpelatihan.*', 'tbl_satuankerja.nama_satker', 'tbl_satuankerja.kode_satker', 'tbl_satuankerja.alamat');
		$materi = DB::table('tbl_mpelatihan')
			->select($select)
			->leftjoin('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'tbl_mpelatihan.id_satker')
			->get();

		return view('materi_pelatihan', ['materi' => $materi]);
	}

	public function pengajar()
	{
		$select = array('tbl_pengajar_pelatihan.*', 'tbl_satuankerja.nama_satker', 'tbl_satuankerja.kode_satker', 'tbl_satuankerja.alamat');
		$pengajar = DB::table('tbl_pengajar_pelatihan')
			->select($select)
			->leftjoin('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'tbl_pengajar_pelatihan.id_satker')
			->get();
		$materi = DB::table('tbl_mpelatihan')->get();
		//	dd($materi);
		return view('pengajar_pelatihan', ['pengajar' => $pengajar, 'materi' => $materi]);
	}

	public function store2(Request $request)
	{
		$data 		= array();
		$id	= !empty($request->id2) ? $request->id2 : 0;
		$id_materi  = !empty($request->id_materi) ? $request->id_materi : '';
		$save		= 0;
		$data		= array(
			'id_pengajar' 	=> $id,
			'id_materi'		=> $id_materi,
		);
		$save = DB::table('tbl_materi_pelatihan')->insert($data);
		echo $save;
	}

	public function store(Request $request)
	{
		$data 		= array();
		$id	= !empty($request->id) ? $request->id : 0;
		//dd($id);
		$komoditi  = !empty($request->komoditi) ? $request->komoditi : '';
		$nomor_sni	= !empty($request->nomor_sni) ? $request->nomor_sni : 0;
		$judul_sni	= !empty($request->judul_sni) ? $request->judul_sni : 0;
		$sistem_sertifikasi	= !empty($request->sistem_sertifikasi) ? $request->sistem_sertifikasi : 0;
		$save		= 0;
		$data		= array(
			'komoditi' 	=> $komoditi,
			'nomor_sni'		=> $nomor_sni,
			'judul_sni'		=> $judul_sni,
			'sistem_sertifikasi' => $sistem_sertifikasi,
		);
		if ($id > 0) {
			$save = DB::table('tbl_lspro')->where('id', $id)->update($data);
		} else {
			$save = DB::table('tbl_lspro')->insert($data);
		}
		echo $save;
	}

	public function update(Request $request)
	{
		$id_satker 	= !empty($request->id_satker) ? $request->id_satker : 0;
		$ruang_lingkup  = !empty($request->ruang_lingkup) ? $request->ruang_lingkup : '';
		$data	= array(
			'ruang_lingkup' => $ruang_lingkup,
		);
		if ($id_satker > 0) {
			$delete = DB::table('tbl_satuankerja')->where('id_satker', $id_satker)->update($data);
		}
	}

	public function delete(Request $request)
	{
		$id 	= !empty($request->id) ? $request->id : 0;
		$data	= array(
			'deleted_at' => date('Y-m-d H:i:s'),
			//'deleted_by' => Auth::user()->id,
		);
		if ($id > 0) {
			$delete = DB::table('tbl_lspro')->where('id', $id)->update($data);
		}
	}

	public function store_dok(Request $request)
	{
		try {
			$id_materi = $request->ref;
			$id_materi = ($id_materi == 'null' || empty($id_materi)) ? null : $id_materi;
			$jenis_pelatihan = $request->jenis_pelatihan;
			$materiDok = $request->file('materi_dok');
			$materiDokKeterangan = $request->materi_dok_keterangan;

			// $destinationPath = 'public/sert2';
            $destinationPath = 'sert2';
			$payload = array(
				'id_satker' => Session::get('_ID_SATKER'),
				'kode_tarif' => 0,
				'jenis_pelatihan' => $jenis_pelatihan,
			);
			$payloadDok = array();

			if (!is_null($id_materi) && !empty($id_materi)) {
				DB::table('tbl_mpelatihan')->where('id', $id_materi)->update($payload);
			} else {
				$id_materi = DB::table('tbl_mpelatihan')->insertGetId($payload);
			};

			if (!is_null($id_materi) && !is_null($materiDok)) {
				foreach ($materiDok as $index => $item) {
					$rand_string = $this->_generateRandomString();
					$item_ext = $item->getClientOriginalExtension();
					$item_filename = time() . '_' . $rand_string . '.' . $item_ext;
					$item->move($destinationPath, $item_filename);

					$payloadDok[] = array(
						'id_materi' => $id_materi,
						'role' => Session::get('_LEVEL_NAME'),
						'filename' => $item_filename,
						'keterangan' => isset($materiDokKeterangan[$index]) ? $materiDokKeterangan[$index] : null,
					);
				};

				DB::table('tbl_dok_materi')->insert($payloadDok);
			};

			echo json_encode(array('status' => true, 'data' => 'Data berhasil disimpan.'));
		} catch (\Throwable $th) {
			echo json_encode(array('status' => false, 'data' => 'Terjadi kesalahan ketika menyimpan data.'));
		};
	}

	public function get_dok(Request $request)
	{
		$id_materi = $request->id_materi;
		$temp = DB::table("tbl_dok_materi")->where("id_materi", $id_materi)->get();

		return $temp;
	}

	public function delete_dok(Request $request)
	{
		$id = $request->id;
		$temp = DB::table("tbl_dok_materi")->where("id", $id)->first();

		if (!is_null($temp)) {
			$tempFilename = $temp->filename;
			$isDelete = DB::table("tbl_dok_materi")->where("id", $id)->delete();

			if ($isDelete) {
				@unlink(base_path() . '/public/sert2/' . $tempFilename);
				echo json_encode(array('status' => true, 'data' => 'Data berhasil dihapus.'));
			} else {
				echo json_encode(array('status' => false, 'data' => 'Terjadi kesalahan ketika menghapus data!'));
			};
		} else {
			echo json_encode(array('status' => false, 'data' => 'Data tidak ditemukan!'));
		};
	}

	public function delete_materi(Request $request)
	{
		$id = $request->id;
		$temp = DB::table("tbl_mpelatihan")->where("id", $id)->first();

		if (!is_null($temp)) {
			$tempDok = DB::table('tbl_dok_materi')->where('id_materi', $id)->get();

			DB::table("tbl_dok_materi")->where("id_materi", $id)->delete();
			DB::table("tbl_mpelatihan")->where("id", $id)->delete();

			if (count($tempDok) > 0) {
				foreach ($tempDok as $index => $item) {
					@unlink(base_path() . '/public/sert2/' . $item->filename);
				};
			};

			echo json_encode(array('status' => true, 'data' => 'Data berhasil dihapus.'));
		} else {
			echo json_encode(array('status' => false, 'data' => 'Data tidak ditemukan!'));
		};
	}

	private function _generateRandomString($length = 10)
	{
		$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
		$charactersLength = strlen($characters);
		$randomString = '';
		for ($i = 0; $i < $length; $i++) {
			$randomString .= $characters[rand(0, $charactersLength - 1)];
		};
		return $randomString;
	}
}
