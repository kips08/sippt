<?php

namespace App\Http\Controllers;

use Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SettingController extends Controller
{
	private function _getLastSertifikatNomor($idUnor = null)
	{
		$settingSertifikat = DB::table('tbl_setting_sertifikat')->where('id_unor', $idUnor)->first();
		$inc = '001';

		if (!is_null($settingSertifikat)) {
			$format = $settingSertifikat->format_nomor;
			$temp = DB::select("
				select lpad(cast(cast(substring(nomor, position('{INC}' in '$format'), 3) as unsigned) + 1 as char), 3, '0') as auto_nomor
				from tbl_sertifikat
				order by id desc
				limit 1
			");

			if (!is_null($temp) && !empty($temp) && count($temp) > 0) {
				$inc = $temp[0]->auto_nomor;
			} else {
				$inc = '001';
			};
		};

		return $inc;
	}

	public function sertifikat_pelatihan($id)
	{
		$idUnor = Session::get('_ID_SATKER');
		$settingSertifikat = DB::table('tbl_setting_sertifikat')->where('id_unor', $idUnor)->orderBy('id', 'desc')->first();
		$satuanKerja = DB::table('tbl_satuankerja')->where('id_satker', $idUnor)->first();
		$sertifikatLastSistemNomor = $this->_getLastSertifikatNomor($idUnor);

		return view(
			'setting/sertifikat_pelatihan',
			[
				'id_unor' => $idUnor,
				'id_pengajuan' => $id,
				'setting_sertifikat' => $settingSertifikat,
				'satuan_kerja' => $satuanKerja,
				'last_sistem_nomor' => $sertifikatLastSistemNomor,
			]
		);
	}

	public function save_sertifikat_pelatihan(Request $request)
	{
		try {
			$id_pengajuan = $request->id_pengajuan;
			$id_unor = $request->id_unor;
			$last_nomor = $request->last_nomor;
			$format_nomor = $request->format_nomor;
			$file_ttd = $request->file('file_ttd');
			$file_template = $request->file('file_template');

			$isExist = DB::table('tbl_setting_sertifikat')->where('id_pengajuan', $id_pengajuan)->first();

			$destinationPath = 'templates';
			$file_ttd_filename = null;
			$file_template_filename = null;

			if (!is_null($file_ttd)) {
				$file_ttd_ext = $file_ttd->getClientOriginalExtension();
				$file_ttd_filename = 'ttd-' . time() . $id_unor . '.' . $file_ttd_ext;
				$file_ttd->move($destinationPath, $file_ttd_filename);
			} else {
				$file_ttd_filename = (!is_null($isExist)) ? $isExist->file_ttd : null;
			};
			if (!is_null($file_template)) {
				$file_template_ext = $file_template->getClientOriginalExtension();
				$file_template_filename = 'sertifikat_pelatihan-' . time() . $id_unor . '.' . $file_template_ext;
				$file_template->move($destinationPath, $file_template_filename);
			} else {
				$file_template_filename = (!is_null($isExist)) ? $isExist->file_template : null;
			};

			$payload = array(
				'id_pengajuan' => $id_pengajuan,
				'id_unor' => $id_unor,
				'last_nomor' => $last_nomor,
				'format_nomor' => $format_nomor,
				'file_ttd' => $file_ttd_filename,
				'file_template' => $file_template_filename,
				'type' => 'Pelatihan',
			);

			if (is_null($isExist)) {
				DB::table('tbl_setting_sertifikat')->insert($payload);
			} else {
				DB::table('tbl_setting_sertifikat')->where('id_pengajuan', $id_pengajuan)->update($payload);
			};

			echo json_encode(array('status' => true, 'data' => 'Data berhasil disimpan.'));
		} catch (\Throwable $th) {
			echo json_encode(array('status' => false, 'data' => 'Terjadi kesalahan ketika menyimpan data.'));
		};
	}
}
