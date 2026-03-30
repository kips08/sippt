<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Auth;
use PDF;
use Session;
use setasign\Fpdi\Fpdi;

class Cetak2Controller extends Controller
{
	public function index(Request $request, $form_type, $id)
	{

		//dd($temp);
		$pengajuan  = DB::table('tbl_uji_kalibrasi')
			->join('tbl_uji_sample', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_uji_sample.id_pengajuan')
			->groupBy('tbl_uji_sample.id_pengajuan')
			->where('tbl_uji_kalibrasi.id_pengajuan', $id)
			->first();
		$satker     = $pengajuan->id_satker;
		$datasatker  = DB::table('tbl_satuankerja')->where('tbl_satuankerja.id_satker', $satker)->first();
		$biaya      = DB::table('tbl_biaya_lain')->where('id_satker', $satker)->whereNull('deleted_at')->get();

		//dd($id);

		$select = array('a.*', 'b.*', 'c.*');
		$listalat = DB::table('tbl_head_transaksi_alat_dan_mesin as a')->select($select)
			->where('a.id_pengajuan', $id)
			->LeftJoin('tbl_detail_transaksi_alat_dan_mesin as b', 'b.id_head_transaksi_alat_dan_mesin', '=', 'a.id')
			->LeftJoin('tbl_persediaan_alat_dan_mesin as c', 'b.id_persediaan_alat_dan_mesin', '=', 'c.id')
			->get();

		$dinas      = DB::table('tbl_satuankerja')->where('id_satker', $satker)->whereNull('deleted_at')->first();
		$pelanggan  = DB::table('tbl_pelanggan')->where('id_pelanggan', $pengajuan->id_kontak_pengusul)->first();

		//penambahan pengambilan nama alat di table jenis alat
		$select = array('a.*', 'b.*', 'c.*', 'tbl_jenis_alat_dan_mesin.*');
		$listalat = DB::table('tbl_head_transaksi_alat_dan_mesin as a')->select($select)
			->where('a.id_pengajuan', $id)
			->where('a.jenis_transaksi', 'pemakaian')
			->LeftJoin('tbl_detail_transaksi_alat_dan_mesin as b', 'b.id_head_transaksi_alat_dan_mesin', '=', 'a.id')
			->LeftJoin('tbl_persediaan_alat_dan_mesin as c', 'b.id_persediaan_alat_dan_mesin', '=', 'c.id')
			->join('tbl_jenis_alat_dan_mesin', 'c.id_jenis_alat_dan_mesin', '=', 'tbl_jenis_alat_dan_mesin.id')
			->get();
		$total_bayar = DB::table('tbl_uji_parameter')->select(DB::raw('sum(tarif_kriteria_uji) as jml'))->where('id_pengajuan', $id)->first();
		$total_bayar = $total_bayar->jml;

		$select = array('tbl_jadwalppc.*', 'users.*');
		$ppc = DB::table('tbl_jadwalppc')->select($select)
			->where('tbl_jadwalppc.id_pengajuan', $pengajuan->id_pengajuan)
			->LeftJoin('users', 'tbl_jadwalppc.id_ppc', '=', 'users.id')
			->get();

		$select = array('tbl_jadwal.*', 'users.*');
		$jdw = DB::table('tbl_jadwal')->select($select)
			->where('tbl_jadwal.id_pengajuan', $pengajuan->id_pengajuan)
			->LeftJoin('users', 'tbl_jadwal.id_koor', '=', 'users.id')
			->Orderby('tbl_jadwal.id_jdw', 'desc')->limit(1)
			->first();


		if (!empty($pengajuan)) {
			$select2 = array('tbl_jadwalkomite.*', 'tbl_uji_parameter.kriteria_uji', 'tbl_uji_parameter.id_sample as id_sample2');
			$parameter = DB::table('tbl_jadwalkomite')
				->select($select2)
				->LeftJoin('tbl_uji_parameter', 'tbl_uji_parameter.id', '=', 'tbl_jadwalkomite.id_param')
				->where('tbl_jadwalkomite.id_pengajuan', $pengajuan->id_pengajuan)
				->orderBy('tbl_uji_parameter.kriteria_uji', 'ASC')
				->get();
			$sample = DB::table('tbl_uji_sample')->where('id_pengajuan', $pengajuan->id_pengajuan)->get();

			//dd($parameter);
			$form = '';
			switch ($form_type) {
				case 'hasil_uji':
					if ($temp == 't1') {
						$form = 'kalibrasi/laporan_hasil_uji';
					} else {
						$form = 'kalibrasi/laporan_hasil_uji2';
					}
					break;
				case 'hasil_uji2':
					if ($temp == 't1') {
						$form = 'sample/laporan_hasil_uji';
					} else {
						$form = 'sample/laporan_hasil_uji2';
					}
					break;
				case 'penerimaan':
				if ($pengajuan->kode_uji == 02) {
						$form = 'sample/penawaran';
					} else {
						$form = 'pengujian/penawaran';
					}
					break;
			}

			$pengajuan->footnote;
			if ($form_type == 'penerimaan') {
				$kop_surat = DB::table('tbl_kop_surat')->where('id_satker', $satker)->where('nama', 'kop billing')->first();
				if ($kop_surat) {
					$kop = 'kop/' . $kop_surat->kop;
				} else {
					$kop = null;
				}
				$footnote = DB::table('tbl_footnote')->where('id', $request->footnoteId)->first();
				$menyerahkan = $request->menyerahkan;
				$pengajuan->footnote = $footnote;
				$pengajuan->menyerahkan = $menyerahkan;
			}

			if ($form_type == "hasil_uji" || $form_type == "hasil_uji2") {
				$pdf = PDF::loadview($form, ['pengajuan' => $pengajuan, 'listalat' => $listalat, 'param' => $parameter, 'biaya' => $biaya, 'datasatker' => $datasatker, 'jdw' => $jdw, 'ppc' => $ppc, 'pelanggan' => $pelanggan, 'dinas' => $dinas, 'total_bayar' => $total_bayar, 'sample' => $sample, 'kop' => $kop]);
				$pdf->setPaper('A4');
				$filename = $form . '.pdf';
				return $pdf->download($filename);
			} else {
				return view($form, ['pengajuan' => $pengajuan, 'listalat' => $listalat, 'param' => $parameter, 'biaya' => $biaya, 'datasatker' => $datasatker, 'jdw' => $jdw, 'ppc' => $ppc, 'pelanggan' => $pelanggan, 'dinas' => $dinas, 'total_bayar' => $total_bayar, 'sample' => $sample, 'kop' => $kop]);
			}
		}
	}
	public function GENT2($form_type, $id, $temp)
	{
		//dd('asli');
		set_time_limit(0);
		$pengajuan  = DB::table('tbl_uji_sample')
			->select('tbl_uji_sample.*', 'tbl_uji_kalibrasi.*')
			// 	->selectRaw("
			// 	(SELECT tbl_inbox.updated_at 
			// 	FROM tbl_inbox 
			// 	JOIN tbl_uji_kalibrasi ON tbl_inbox.id_pengajuan = tbl_uji_kalibrasi.id_pengajuan 
			// 	JOIN tbl_approval ON tbl_approval.id_jns_uji = tbl_uji_kalibrasi.id_jenis_pengujian 
			// 	JOIN tbl_level ON tbl_approval.role_id = tbl_level.id 
			// 	WHERE tbl_inbox.urutan = tbl_approval.urutan 
			// 	AND tbl_uji_kalibrasi.id_pengajuan = tbl_uji_sample.id_pengajuan 
			// 	AND tbl_inbox.status = 3 
			// 	AND substr(nama_level,1,8)= 'Penyelia'
			// 	AND tbl_approval.analis = 1 limit 1) as tgl_terima_sample, 
				
			// 	(SELECT tbl_inbox.updated_at 
			// 	FROM tbl_inbox 
			// 	JOIN tbl_uji_kalibrasi ON tbl_inbox.id_pengajuan = tbl_uji_kalibrasi.id_pengajuan 
			// 	JOIN tbl_approval ON tbl_approval.id_jns_uji = tbl_uji_kalibrasi.id_jenis_pengujian 
			// 	JOIN tbl_level ON tbl_approval.role_id = tbl_level.id 
			// 	WHERE tbl_inbox.urutan = tbl_approval.urutan
			// 	AND tbl_uji_kalibrasi.id_pengajuan = tbl_uji_sample.id_pengajuan  
			// 	AND tbl_inbox.status = 3 
			// 	AND substr(nama_level,1,6)= 'Analis'
			// 	ORDER BY tbl_inbox.id DESC limit 1) as tgl_kalibrasi 
			// ")
			->Join('tbl_uji_kalibrasi', 'tbl_uji_kalibrasi.id_pengajuan', 'tbl_uji_sample.id_pengajuan')
			->where('tbl_uji_sample.id_sample', $id)
			->first();

		// dd($pengajuan);
		$satker     = $pengajuan->id_satker;
		$datasatker  = DB::table('tbl_satuankerja')->where('tbl_satuankerja.id_satker', $satker)->first();
		$biaya      = DB::table('tbl_biaya_lain')->where('id_satker', $satker)->whereNull('deleted_at')->get();

		//dd($id);

		$select = array('a.*', 'b.*', 'c.*');
		$listalat = DB::table('tbl_head_transaksi_alat_dan_mesin as a')->select($select)
			->where('a.id_pengajuan', $id)
			->LeftJoin('tbl_detail_transaksi_alat_dan_mesin as b', 'b.id_head_transaksi_alat_dan_mesin', '=', 'a.id')
			->LeftJoin('tbl_persediaan_alat_dan_mesin as c', 'b.id_persediaan_alat_dan_mesin', '=', 'c.id')
			->get();

		$dinas      = DB::table('tbl_satuankerja')->where('id_satker', $satker)->whereNull('deleted_at')->first();
		$pelanggan  = DB::table('tbl_pelanggan')->where('id_pelanggan', $pengajuan->id_kontak_pengusul)->first();

		//penambahan pengambilan nama alat di table jenis alat
		$select = array('a.*', 'b.*', 'c.*', 'tbl_jenis_alat_dan_mesin.*');
		$listalat = DB::table('tbl_head_transaksi_alat_dan_mesin as a')->select($select)
			->where('a.id_pengajuan', $id)
			->where('a.jenis_transaksi', 'pemakaian')
			->LeftJoin('tbl_detail_transaksi_alat_dan_mesin as b', 'b.id_head_transaksi_alat_dan_mesin', '=', 'a.id')
			->LeftJoin('tbl_persediaan_alat_dan_mesin as c', 'b.id_persediaan_alat_dan_mesin', '=', 'c.id')
			->join('tbl_jenis_alat_dan_mesin', 'c.id_jenis_alat_dan_mesin', '=', 'tbl_jenis_alat_dan_mesin.id')
			->get();


		$total_bayar = DB::table('tbl_uji_parameter')->select(DB::raw('sum(tarif_kriteria_uji) as jml'))->where('id_pengajuan', $id)->first();
		$total_bayar = $total_bayar->jml;

		$select = array('tbl_jadwalppc.*', 'users.*');
		$ppc = DB::table('tbl_jadwalppc')->select($select)
			->where('tbl_jadwalppc.id_pengajuan', $pengajuan->id_pengajuan)
			->LeftJoin('users', 'tbl_jadwalppc.id_ppc', '=', 'users.id')
			->get();

		$select = array('tbl_jadwal.*', 'users.*');
		$jdw = DB::table('tbl_jadwal')->select($select)
			->where('tbl_jadwal.id_pengajuan', $pengajuan->id_pengajuan)
			->LeftJoin('users', 'tbl_jadwal.id_koor', '=', 'users.id')
			->Orderby('tbl_jadwal.id_jdw', 'desc')->limit(1)
			->first();

		$tampung_temp = explode("&", $temp);

		if (!empty($pengajuan)) {
			$select2 = array('tbl_jadwalkomite.*', 'tbl_uji_parameter.kriteria_uji', 'tbl_uji_parameter.id_sample as id_sample2');
			$parameter = DB::table('tbl_jadwalkomite')
				->select($select2)
				->LeftJoin('tbl_uji_parameter', 'tbl_uji_parameter.id', '=', 'tbl_jadwalkomite.id_param')
				->where('tbl_uji_parameter.id_sample', $id)
				->orderBy('tbl_uji_parameter.kriteria_uji', 'ASC')
				->get();

			$sample = DB::table('tbl_uji_sample')->where('id_sample', $id)->first();

			//dd($sample->jml_print);
			if ($tampung_temp[0] == 't1') {
				if ($sample->jml_print_elektro == 0) {
					$form = '';
					switch ($form_type) {
						case 'hasil_uji':
							if ($tampung_temp[0] == 't1') {
								//asli elektronik
								$form = 'kalibrasi/laporan_hasil_uji2';
							} else {
								//asli cap basah
								$form = 'kalibrasi/laporan_hasil_uji';
							}
							break;
						case 'hasil_uji2':
							if ($tampung_temp[0] == 't1') {
								$form = 'kalibrasi/laporan_hasil_ujiA';
							} else {
								$form = 'kalibrasi/laporan_hasil_uji2';
							}
							break;
					}
				} else {
					$form = 'sample/laporan_error';
				}
			} else {
				if ($sample->jml_print == 0) {
					$form = '';
					switch ($form_type) {
						case 'hasil_uji':
							if ($tampung_temp[0] == 't1') {
								//asli elektronik
								$form = 'kalibrasi/laporan_hasil_uji2';
							} else {
								//asli cap basah
								$form = 'kalibrasi/laporan_hasil_uji';
							}
							break;
						case 'hasil_uji2':
							if ($tampung_temp[0] == 't1') {
								$form = 'kalibrasi/laporan_hasil_ujiA';
							} else {
								$form = 'kalibrasi/laporan_hasil_uji2';
							}
							break;
					}
				} else {
					$form = 'sample/laporan_error';
				}
			}

			$temp_kop = DB::table('tbl_kop_surat')->select('kop')->where('id', $tampung_temp[1])->first();
			$kop = 'kop/' . $temp_kop->kop;
			$temp_footer = DB::table('tbl_footer')->select('footer')->where('id', $tampung_temp[2])->first();
			$footer = 'footer/' . $temp_footer->footer;
			$temp_footnote = DB::table('tbl_footnote')->select('footnote')->where('id', $tampung_temp[3])->first();
			$footnote = $temp_footnote->footnote;
			$temp_ttd_kiri = DB::table('tbl_ttd')->select('user_id', 'jabatan', 'nama', 'jabatan_inggris')->where('id', $tampung_temp[4])->first();
			$jabatan_kiri = $temp_ttd_kiri->jabatan;
			$jabatan_inggris_kiri = $temp_ttd_kiri->jabatan_inggris;
			$nama_kiri = $temp_ttd_kiri->nama;
			$user_kiri = $temp_ttd_kiri->user_id;
			$temp_ttd_kanan = DB::table('tbl_ttd')->select('user_id', 'jabatan', 'nama', 'jabatan_inggris')->where('id', $tampung_temp[5])->first();
			$jabatan_kanan = $temp_ttd_kanan->jabatan;
			$jabatan_inggris_kanan = $temp_ttd_kanan->jabatan_inggris;
			$nama_kanan = $temp_ttd_kanan->nama;
			$user_kanan = $temp_ttd_kanan->user_id;
			if ($tampung_temp[6] > 0) {
				$temp_watermark = DB::table('tbl_watermark')->select('watermark')->where('id', $tampung_temp[6])->first();
				$watermark = 'watermark/' . $temp_watermark->watermark;
			} else {
				$watermark = 'kosong';
			}
			$temp_judul = DB::table('tbl_judul')->select('judul', 'sub_judul')->where('id', $tampung_temp[7])->first();
			$judul = $temp_judul->judul;
			$sub_judul = $temp_judul->sub_judul;
			$temp_tembusan = DB::table('tbl_tembusan')->select('tembusan_1', 'tembusan_2')->where('id', $tampung_temp[8])->first();
			$tembusan_1 = $temp_tembusan->tembusan_1;
			$tembusan_2 = $temp_tembusan->tembusan_2;
			if($tampung_temp[10] > 0){
				$temp_logos = DB::table('tbl_logo')->select('logo')->where('id', $tampung_temp[10])->first();
				$logos = 'logo/' . $temp_logos->logo;
			}else{
				$logos = 'kosong';
			}

			//dd($form);
			//  DB::table('tbl_uji_sample')->where('id_sample', $id)->update(array('jml_print'=>1));		
			if ($form_type == "hasil_uji" || $form_type == "hasil_uji2") {
				$kode = str_replace("/", "_", $sample->kode_lhu);
				$pdf = PDF::loadview($form, ['pengajuan' => $pengajuan, 'listalat' => $listalat, 'param' => $parameter, 'biaya' => $biaya, 'datasatker' => $datasatker, 'jdw' => $jdw, 'ppc' => $ppc, 'pelanggan' => $pelanggan, 'dinas' => $dinas, 'total_bayar' => $total_bayar, 'sample' => $sample, 'kop' => $kop, 'footer' => $footer, 'footnote' => $footnote, 'jabatan_kiri' => $jabatan_kiri, 'jabatan_inggris_kiri' => $jabatan_inggris_kiri, 'nama_kiri' => $nama_kiri, 'jabatan_kanan' => $jabatan_kanan, 'jabatan_inggris_kanan' => $jabatan_inggris_kanan, 'nama_kanan' => $nama_kanan, 'watermark' => $watermark, 'judul' => $judul, 'sub_judul' => $sub_judul, 'tembusan_1' => $tembusan_1, 'tembusan_2' => $tembusan_2, 'logos' => $logos]);
				$pdf->setPaper('A4');
				if ($sample->kode_lhu == null) {
					$filename = 'LHU_preview_' . $sample->kode_sample . '.pdf';
				} else {
					$filename = 'LHU_' . $kode . '.pdf';
				}

				// return $pdf->download($filename);
				$pdfPath = base_path() . '/public/UJI/' . $filename;
				file_put_contents(base_path() . '/public/UJI/' . $filename, $pdf->output());
				return $pdfPath;
			} else {
				return view($form, ['pengajuan' => $pengajuan, 'listalat' => $listalat, 'param' => $parameter, 'biaya' => $biaya, 'datasatker' => $datasatker, 'jdw' => $jdw, 'ppc' => $ppc, 'pelanggan' => $pelanggan, 'dinas' => $dinas, 'total_bayar' => $total_bayar, 'sample' => $sample]);
			}
		}
	}
	public function GENT($form_type, $id, $temp)
	{

		set_time_limit(0);
		//dd('SALINAN');	   
		$pengajuan  = DB::table('tbl_uji_sample')
			->select('tbl_uji_sample.*', 'tbl_uji_kalibrasi.*')
		// 	->selectRaw("
		// 	(SELECT tbl_inbox.updated_at 
		// 	FROM tbl_inbox 
		// 	JOIN tbl_uji_kalibrasi ON tbl_inbox.id_pengajuan = tbl_uji_kalibrasi.id_pengajuan 
		// 	JOIN tbl_approval ON tbl_approval.id_jns_uji = tbl_uji_kalibrasi.id_jenis_pengujian 
		// 	JOIN tbl_level ON tbl_approval.role_id = tbl_level.id 
		// 	WHERE tbl_inbox.urutan = tbl_approval.urutan 
		// 	AND tbl_uji_kalibrasi.id_pengajuan = tbl_uji_sample.id_pengajuan 
		// 	AND tbl_inbox.status = 3 
		// 	AND substr(nama_level,1,8)= 'Penyelia'
		// 	AND tbl_approval.analis = 1 limit 1) as tgl_terima_sample, 
			
		// 	(SELECT tbl_inbox.updated_at 
		// 	FROM tbl_inbox 
		// 	JOIN tbl_uji_kalibrasi ON tbl_inbox.id_pengajuan = tbl_uji_kalibrasi.id_pengajuan 
		// 	JOIN tbl_approval ON tbl_approval.id_jns_uji = tbl_uji_kalibrasi.id_jenis_pengujian 
		// 	JOIN tbl_level ON tbl_approval.role_id = tbl_level.id 
		// 	WHERE tbl_inbox.urutan = tbl_approval.urutan
		// 	AND tbl_uji_kalibrasi.id_pengajuan = tbl_uji_sample.id_pengajuan  
		// 	AND tbl_inbox.status = 3 
		// 	AND substr(nama_level,1,6)= 'Analis'
		// 	ORDER BY tbl_inbox.id DESC limit 1) as tgl_kalibrasi 
		// ")
			->Join('tbl_uji_kalibrasi', 'tbl_uji_kalibrasi.id_pengajuan', 'tbl_uji_sample.id_pengajuan')
			->where('tbl_uji_sample.id_sample', $id)
			->first();

		$satker     = $pengajuan->id_satker;
		$datasatker  = DB::table('tbl_satuankerja')->where('tbl_satuankerja.id_satker', $satker)->first();
		$biaya      = DB::table('tbl_biaya_lain')->where('id_satker', $satker)->whereNull('deleted_at')->get();
		$dinas      = DB::table('tbl_satuankerja')->where('id_satker', $satker)->whereNull('deleted_at')->first();

		$pelanggan  = DB::table('tbl_pelanggan')->where('id_pelanggan', $pengajuan->id_kontak_pengusul)->first();


		$total_bayar = DB::table('tbl_uji_parameter')->select(DB::raw('sum(tarif_kriteria_uji) as jml'))->where('id_pengajuan', $id)->first();
		$total_bayar = $total_bayar->jml;
		//dd($pengajuan);

		$tampung_temp = explode("&", $temp);

		if (!empty($pengajuan)) {
			$select2 = array('tbl_jadwalkomite.*', 'tbl_uji_parameter.kriteria_uji', 'tbl_uji_parameter.id_sample as id_sample2');
			$parameter = DB::table('tbl_jadwalkomite')
				->select($select2)
				->LeftJoin('tbl_uji_parameter', 'tbl_uji_parameter.id', '=', 'tbl_jadwalkomite.id_param')
				//->where('tbl_jadwalkomite.id_pengajuan', $pengajuan->id_pengajuan)
				->where('tbl_uji_parameter.id_sample', $id)
				->orderBy('tbl_uji_parameter.kriteria_uji', 'ASC')
				->get();

			$sample = DB::table('tbl_uji_sample')->where('id_sample', $id)->first();
			//dd($temp);
			$form = '';
			switch ($form_type) {
				case 'hasil_uji':
					if ($tampung_temp[0] == 't1') {
						//salinan elektronik
						$form = 'kalibrasi/laporan_hasil_ujiA';
					} else {
						//salinan cap basah
						$form = 'kalibrasi/laporan_hasil_uji2A';
					}
					break;
				case 'hasil_uji2':
					if ($tampung_temp[0] == 't1') {
						//salinan elektronik
						$form = 'kalibrasi/laporan_hasil_ujiA';
					} else {
						//salinan cap basah
						$form = 'kalibrasi/laporan_hasil_uji2A';
					}
					break;
				case 'penerimaan':
					if ($pengajuan->kode_uji == 02) {
						$form = 'sample/penawaran';
					} else {
						$form = 'pengujian/penawaran';
					}
					break;
			}

			$temp_kop = DB::table('tbl_kop_surat')->select('kop')->where('id', $tampung_temp[1])->first();
			$kop = 'kop/' . $temp_kop->kop;
			$temp_footer = DB::table('tbl_footer')->select('footer')->where('id', $tampung_temp[2])->first();
			$footer = 'footer/' . $temp_footer->footer;
			$temp_footnote = DB::table('tbl_footnote')->select('footnote')->where('id', $tampung_temp[3])->first();
			$footnote = $temp_footnote->footnote;
			$temp_ttd_kiri = DB::table('tbl_ttd')->select('jabatan', 'nama', 'jabatan_inggris')->where('id', $tampung_temp[4])->first();
			$jabatan_kiri = $temp_ttd_kiri->jabatan;
			$jabatan_inggris_kiri = $temp_ttd_kiri->jabatan_inggris;
			$nama_kiri = $temp_ttd_kiri->nama;
			$temp_ttd_kanan = DB::table('tbl_ttd')->select('jabatan', 'nama', 'jabatan_inggris')->where('id', $tampung_temp[5])->first();
			$jabatan_kanan = $temp_ttd_kanan->jabatan;
			$jabatan_inggris_kanan = $temp_ttd_kanan->jabatan_inggris;
			$nama_kanan = $temp_ttd_kanan->nama;
			$user_kanan = $temp_ttd_kanan->user_id;
			if ($tampung_temp[6] > 0) {
				$temp_watermark = DB::table('tbl_watermark')->select('watermark')->where('id', $tampung_temp[6])->first();
				$watermark = 'watermark/' . $temp_watermark->watermark;
			} else {
				$watermark = 'kosong';
			}
			$temp_judul = DB::table('tbl_judul')->select('judul', 'sub_judul')->where('id', $tampung_temp[7])->first();
			$judul = $temp_judul->judul;
			$sub_judul = $temp_judul->sub_judul;
			$temp_tembusan = DB::table('tbl_tembusan')->select('tembusan_1', 'tembusan_2')->where('id', $tampung_temp[8])->first();
			$tembusan_1 = $temp_tembusan->tembusan_1;
			$tembusan_2 = $temp_tembusan->tembusan_2;
			if($tampung_temp[10] > 0){
				$temp_logos = DB::table('tbl_logo')->select('logo')->where('id', $tampung_temp[10])->first();
				$logos = 'logo/' . $temp_logos->logo;
			}else{
				$logos = 'kosong';
			}

			if ($form_type == "hasil_uji" || $form_type == "hasil_uji2") {
				$kode = str_replace("/", "_", $sample->kode_lhu);
				$pdf = PDF::loadview($form, ['pengajuan' => $pengajuan, 'listalat' => $listalat, 'param' => $parameter, 'biaya' => $biaya, 'datasatker' => $datasatker, 'jdw' => $jdw, 'ppc' => $ppc, 'pelanggan' => $pelanggan, 'dinas' => $dinas, 'total_bayar' => $total_bayar, 'sample' => $sample, 'kop' => $kop, 'footer' => $footer, 'footnote' => $footnote, 'jabatan_kiri' => $jabatan_kiri, 'jabatan_inggris_kiri' => $jabatan_inggris_kiri, 'nama_kiri' => $nama_kiri, 'jabatan_kanan' => $jabatan_kanan, 'jabatan_inggris_kanan' => $jabatan_inggris_kanan, 'nama_kanan' => $nama_kanan, 'watermark' => $watermark, 'judul' => $judul, 'sub_judul' => $sub_judul, 'tembusan_1' => $tembusan_1, 'tembusan_2' => $tembusan_2, 'logos' => $logos]);
				$pdf->setPaper('A4');
				if ($sample->kode_lhu == null) {
					$filename = 'LHU_preview_' . $sample->kode_sample . '.pdf';
				} else {
					$filename = 'LHU_' . $kode . '.pdf';
				}
				// return $pdf->download($filename);
				$pdfPath = base_path() . '/public/UJI/' . $filename;
				file_put_contents(base_path() . '/public/UJI/' . $filename, $pdf->output());
				return $pdfPath;
			} else {
				return view($form, ['pengajuan' => $pengajuan, 'listalat' => $listalat, 'param' => $parameter, 'biaya' => $biaya, 'datasatker' => $datasatker, 'pelanggan' => $pelanggan, 'dinas' => $dinas, 'total_bayar' => $total_bayar, 'sample' => $sample]);
			}
		}
	}

	public function gabunganGENT2($form_type, $id, $temp)
	{
		// Mengatur waktu eksekusi agar tidak timeout
		set_time_limit(0);
		$date_now = date('Y-m-d H:i:s');
		
		$pengajuan  = DB::table('tbl_uji_sample')
		->select('tbl_uji_sample.*','tbl_uji_kalibrasi.*','tbl_uji_kalibrasi.created_at as tgl_order')
		->Join('tbl_uji_kalibrasi', 'tbl_uji_kalibrasi.id_pengajuan', 'tbl_uji_sample.id_pengajuan')
		->where('tbl_uji_sample.id_sample', $id)
		->first();

		// Buat PDF dari HTML menggunakan dompdf
		$dompdfPath = $this->GENT2($form_type, $id, $temp);
		if (!file_exists($dompdfPath)) {
			return response()->json(['error' => 'File not found.']);
		}

		// Ambil data sample dari database
		$sample = DB::table('tbl_uji_sample')->where('id_sample', $id)->first();
		$kode = str_replace("/", "_", $sample->kode_lhu);

		// Tentukan nama file untuk hasil gabungan
		$filename = $sample->kode_lhu == null ? 'LHU_merged_' . $sample->kode_sample . '.pdf' : 'LHU_merged_' . $kode . '.pdf';

		// Ambil file PDF dari tabel tbl_file_hasilkalibrasi
		$file_uji = DB::table('tbl_file_hasilkalibrasi')->where('kode_sample', $sample->kode_sample)->get();

		// Array untuk menyimpan path file PDF
		$pdf_files = [];
		$pdf_files[] = $dompdfPath; // Tambahkan file PDF yang dihasilkan dari DOMPDF

		// Tambahkan file PDF dari database ke array
		foreach ($file_uji as $value) {
			$existingPdfPath = public_path('UJI/' . $value->file_name);
			if (file_exists($existingPdfPath)) {
				$pdf_files[] = $existingPdfPath;
			} else {
				return response()->json(['error' => 'Second PDF file not found: ' . $value->file_name]);
			}
		}

		$tampung_temp = explode("&", $temp);
		// $temp_kop = DB::table('tbl_kop_surat')->select('kop')->where('id', $tampung_temp[1])->first();
		// $kop = 'kop/' . $temp_kop->kop;
		// $tampung_temp = explode("&", $temp);
		if($tampung_temp[9] > 0){
			$temp_kop_lampiran = DB::table('tbl_kop_surat')->select('kop')->where('id', $tampung_temp[9])->first();
			$kop_lampiran = 'kop/'.$temp_kop_lampiran->kop;
		}else{
			$kop_lampiran = 'kosong';
		}
		
		$temp_footer = DB::table('tbl_footer')->select('footer')->where('id', $tampung_temp[2])->first();
		$footer = 'footer/' . $temp_footer->footer;
		$temp_footnote = DB::table('tbl_footnote')->select('footnote')->where('id', $tampung_temp[3])->first();
		$footnote = $temp_footnote->footnote;
		$temp_ttd_kiri = DB::table('tbl_ttd')->select('user_id', 'jabatan', 'nama', 'jabatan_inggris')->where('id', $tampung_temp[4])->first();
		$user_kiri = $temp_ttd_kiri->user_id;
		$temp_ttd_kanan = DB::table('tbl_ttd')->select('user_id', 'jabatan', 'nama', 'jabatan_inggris')->where('id', $tampung_temp[5])->first();
		$user_kanan = $temp_ttd_kanan->user_id;

		// Menggabungkan file PDF
		$fpdi = new Fpdi();
		$total_halaman = 0;
		foreach ($pdf_files as $pdf_file) {
			try {
				// Coba membaca file PDF
				$pageCount = $fpdi->setSourceFile($pdf_file);
		
				// Jika $pageCount null atau false, set ke 0
				$pageCount = $pageCount ?? 0;
		
				// Tambahkan jumlah halaman ke total
				$total_halaman += $pageCount;
				
			} catch (\Exception $e) {
				\Log::error('Error saat membaca PDF: ' . $e->getMessage());
				return redirect('DataPengajuan3/view/'.$sample->id_pengajuan)->with('error', 'Terjadi kesalahan saat membaca file PDF. Pastikan format PDF didukung.');
			}
		}

		$totalPageNumber = 1; // Inisialisasi nomor halaman total
		foreach ($pdf_files as $pdf_file) {
			$pageCount = $fpdi->setSourceFile($pdf_file) ?? 0;
			for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
				$templateId = $fpdi->importPage($pageNo);
				$fpdi->addPage();
				$fpdi->useTemplate($templateId);

				if($kop_lampiran != 'kosong'){
					if($totalPageNumber != 1){
						// Tambahkan header jika file ada
						$headerImagePath = public_path($kop_lampiran); // Ganti dengan path header Anda
						if (file_exists($headerImagePath)) {
							$fpdi->Image($headerImagePath, 0, 0, 210, 35); // Sesuaikan posisi dan ukuran
						}					
					}				
				}

				// Tentukan posisi Y untuk nomor halaman (di atas footer)
				$footerY = 270; // Y position of the footer
				$pageNumberY = $footerY - 10; // Y position for page number (10 points above footer)

				// Tambahkan nomor halaman di atas footer
				$fpdi->SetY($pageNumberY); // Pindah ke posisi Y untuk nomor halaman
				$fpdi->SetFont('Arial', 'I', 8); // Set font untuk nomor halaman
				$fpdi->Cell(0, 10, 'Halaman ' . $totalPageNumber . ' dari ' . $total_halaman, 0, 0, 'L'); // Tambahkan nomor halaman di tengah


				// Tambahkan footnote di sebelah kanan
				$fpdi->SetX(190); // Pindah ke posisi X untuk footnote (sejajar dengan kanan)
				$fpdi->Cell(0, 10, $footnote, 0, 0, 'R'); // Tambahkan footnote di sebelah kanan

				// Tambahkan footer jika file ada
				$footerImagePath = public_path($footer); // Ganti dengan path footer Anda
				if (file_exists($footerImagePath)) {
					$fpdi->Image($footerImagePath, 0, $footerY, 210, (100 / 96) * 25.4); // Sesuaikan posisi dan ukuran
				}
				// Increment nomor halaman total
				$totalPageNumber++; // Tambahkan 1 untuk setiap halaman yang ditambahkan
			}
		}

		// Output hasil gabungan ke browser untuk diunduh
		$outputPath = public_path('UJI/' . $filename);
		$fpdi->Output($outputPath, 'F'); // Simpan file gabungan ke disk

		if ($sample->kode_lhu != null) {
			if ($tampung_temp[0] == 't1') {
				if ($sample->jml_print_elektro == 0) {
					//salinan elektronik
					DB::table('tbl_uji_sample')->where('id_sample', $id)->update(array('jml_print_elektro' => 1, 'lhu_original' => $filename, 'lhu_tte_user_kiri' => $user_kiri, 'lhu_tte_user_kanan' => $user_kanan, 'tgl_cetak_lhu' => $date_now));
					DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $sample->id_pengajuan)->update(array('file_lhu' => 'TTE'));
	
					$data_tte = [
						'tgl_order' => $pengajuan->tgl_order,
						'no_order' => $pengajuan->no_berita_acara,
						'kode_sample' => $sample->kode_sample,
						'kode_lhu' => $sample->kode_lhu,
						'nama_bahan' => $sample->nama_bahan,
						'ket_sample' => $sample->ket_sample,
						'status' => 'Berhasil',
						'deskripsi' => 'TTE LHU dibuat',
						'alamat' => '-',
						'id_satker' => $sample->sample_satker,
						'created_by' => $user_id
					];
					$save_tte = DB::table('tbl_tte')->insert($data_tte);
					//simpan
					// $pdf_simpan = PDF::loadview($form, ['pengajuan'=>$pengajuan, 'param'=>$parameter, 'biaya'=>$biaya,'datasatker'=>$datasatker, 'pelanggan'=>$pelanggan,'dinas'=>$dinas,'total_bayar'=>$total_bayar,'sample'=>$sample,'kop' => $kop,'footer'=>$footer,'footnote' => $footnote,'jabatan_kiri'=>$jabatan_kiri,'jabatan_inggris_kiri'=>$jabatan_inggris_kiri,'nama_kiri'=>$nama_kiri,'jabatan_kanan' => $jabatan_kanan,'jabatan_inggris_kanan' => $jabatan_inggris_kanan,'nama_kanan' => $nama_kanan,'watermark' => $watermark,'judul' => $judul,'sub_judul' => $sub_judul,'tembusan_1' => $tembusan_1,'tembusan_2' => $tembusan_2]);
					// $pdf_simpan->setPaper('A4');
					// file_put_contents(base_path().'/public/LHU/ori/'.$filename,$pdf_simpan->output());
					// Storage::put('LHU/ori/'.$filename, $pdf->output());
					// Output hasil gabungan ke browser untuk diunduh
					$paath = public_path('LHU/ori/' . $filename);
					$fpdi->Output($paath, 'F'); // Simpan file gabungan ke disk
				} else {
					DB::table('tbl_uji_sample')->where('id_sample', $id)->update(array('jml_print_elektro' => 1, 'tgl_cetak_lhu' => $date_now));
				}
			} else {
				//asli cap basah
				DB::table('tbl_uji_sample')->where('id_sample', $id)->update(array('jml_print' => 1, 'tgl_cetak_asli' => $date_now));
			}
		}

		// Mengirim file untuk diunduh
		return response()->download($outputPath)->deleteFileAfterSend(true);
	}
	public function gabunganGENT($form_type, $id, $temp)
	{
		// Mengatur waktu eksekusi agar tidak timeout
		set_time_limit(0);

		// Buat PDF dari HTML menggunakan dompdf
		$dompdfPath = $this->GENT($form_type, $id, $temp);
		if (!file_exists($dompdfPath)) {
			// return response()->json(['error' => 'File not found.']);
			return redirect()->back()->with('error', 'File tidak ditemukan.');
		}

		// Ambil data sample dari database
		$sample = DB::table('tbl_uji_sample')->where('id_sample', $id)->first();
		$kode = str_replace("/", "_", $sample->kode_lhu);

		// Tentukan nama file untuk hasil gabungan
		$filename = $sample->kode_lhu == null ? 'LHU_merged_' . $sample->kode_sample . '.pdf' : 'LHU_merged_' . $kode . '.pdf';

		// Ambil file PDF dari tabel tbl_file_hasilkalibrasi
		$file_uji = DB::table('tbl_file_hasilkalibrasi')->where('kode_sample', $sample->kode_sample)->get();

		// Array untuk menyimpan path file PDF
		$pdf_files = [];
		$pdf_files[] = $dompdfPath; // Tambahkan file PDF yang dihasilkan dari DOMPDF

		// Tambahkan file PDF dari database ke array
		foreach ($file_uji as $value) {
			$existingPdfPath = public_path('UJI/' . $value->file_name);
			if (file_exists($existingPdfPath)) {
				$pdf_files[] = $existingPdfPath;
			} else {
				// return response()->json(['error' => 'Second PDF file not found: ' . $value->file_name]);
				return redirect()->back()->with('error', 'File tidak ditemukan.');
			}
		}

		$tampung_temp = explode("&", $temp);
		if($tampung_temp[9] > 0){
			$temp_kop_lampiran = DB::table('tbl_kop_surat')->select('kop')->where('id', $tampung_temp[9])->first();
			$kop_lampiran = 'kop/'.$temp_kop_lampiran->kop;
		}else{
			$kop_lampiran = 'kosong';
		}
		$temp_footer = DB::table('tbl_footer')->select('footer')->where('id', $tampung_temp[2])->first();
		$footer = 'footer/' . $temp_footer->footer;
		$temp_footnote = DB::table('tbl_footnote')->select('footnote')->where('id', $tampung_temp[3])->first();
		$footnote = $temp_footnote->footnote;

		// Menggabungkan file PDF
		$fpdi = new Fpdi();

		$total_halaman = 0;
		foreach ($pdf_files as $pdf_file) {
			try {
				// Coba membaca file PDF
				$pageCount = $fpdi->setSourceFile($pdf_file);
		
				// Jika $pageCount null atau false, set ke 0
				$pageCount = $pageCount ?? 0;
		
				// Tambahkan jumlah halaman ke total
				$total_halaman += $pageCount;
				
			} catch (\Exception $e) {
				\Log::error('Error saat membaca PDF: ' . $e->getMessage());
				return redirect('DataPengajuan3/view/'.$sample->id_pengajuan)->with('error', 'Terjadi kesalahan saat membaca file PDF. Pastikan format PDF didukung.');
			}
		}
		// dd($total_halaman);
		$totalPageNumber = 1; // Inisialisasi nomor halaman total
		foreach ($pdf_files as $pdf_file) {
			$pageCount = $fpdi->setSourceFile($pdf_file) ?? 0;
			for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
				$templateId = $fpdi->importPage($pageNo);
				$fpdi->addPage();
				$fpdi->useTemplate($templateId);

				if($kop_lampiran != 'kosong'){
					if($totalPageNumber != 1){
						// Tambahkan header jika file ada
						$headerImagePath = public_path($kop_lampiran); // Ganti dengan path header Anda
						if (file_exists($headerImagePath)) {
							$fpdi->Image($headerImagePath, 0, 0, 210, 35); // Sesuaikan posisi dan ukuran
						}					
					}
				}

				// Tentukan posisi Y untuk nomor halaman (di atas footer)
				$footerY = 270; // Y position of the footer
				$pageNumberY = $footerY - 10; // Y position for page number (10 points above footer)

				// Tambahkan nomor halaman di atas footer
				$fpdi->SetY($pageNumberY); // Pindah ke posisi Y untuk nomor halaman
				$fpdi->SetFont('Arial', 'I', 8); // Set font untuk nomor halaman
				$fpdi->Cell(0, 10, 'Halaman ' . $totalPageNumber . ' dari ' . $total_halaman, 0, 0, 'L'); // Tambahkan nomor halaman di tengah


				// Tambahkan footnote di sebelah kanan
				$fpdi->SetX(190); // Pindah ke posisi X untuk footnote (sejajar dengan kanan)
				$fpdi->Cell(0, 10, $footnote, 0, 0, 'R'); // Tambahkan footnote di sebelah kanan

				// Tambahkan footer jika file ada
				$footerImagePath = public_path($footer); // Ganti dengan path footer Anda
				if (file_exists($footerImagePath)) {
					$fpdi->Image($footerImagePath, 0, $footerY, 210, (100 / 96) * 25.4); // Sesuaikan posisi dan ukuran
				}
				// Increment nomor halaman total
				$totalPageNumber++; // Tambahkan 1 untuk setiap halaman yang ditambahkan
			}
		}

		// Output hasil gabungan ke browser untuk diunduh
		// $outputPath = public_path('UJI/' . $filename);
		file_put_contents(base_path().'/public/LHU/preview/'.$filename,$fpdi->Output('S'));
		// $fpdi->Output($outputPath, 'F'); // Simpan file gabungan ke disk

		// Mengirim file untuk diunduh
		// return response()->download($outputPath)->deleteFileAfterSend(true);
		return redirect('preview/'.$filename);
	}

	public function cetak($id, $jml)
	{

		$sample = DB::table('tbl_uji_sample')->where('id_sample', $id)->first();

		$kodesample = $sample->kode_sample;
		return view('sample/cetakkode', ['jml' => $jml, 'kodesample' => $kodesample]);
	}

	public function barcode($id)
	{
		$id = base64_encode($id);
		$pdf = PDF::loadview('barcode', ['kode' => $id]);
		//$customPaper = array(0,0,360,360);
		//$pdf->set_paper($customPaper);
		$pdf->setPaper('A4');
		$filename = 'barcode.pdf';
		return $pdf->download($filename);
	}
}
