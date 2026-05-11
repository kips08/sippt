<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Auth;
use App\Models\User;
use Session;
use App\Exports\LaporanNonTransaksi;
use App\Exports\LaporanTransaksiPengujianExport;
use App\Exports\LaporanTransaksiKalibrasiExport;
use App\Exports\LaporanTransaksiPengujian;
use App\Exports\LaporanTransaksiPengujianMT;
use App\Exports\LaporanTransaksiPengujianCS;
use App\Exports\LaporanBatalTransaksiPengujianCS;
use App\Exports\LaporanTransaksiPengujianBendahara;
use App\Exports\LaporanTransaksiLHU;
use App\Exports\LaporanBilling;
use App\Exports\LaporanBendaharaRekap;
use App\Exports\LaporanAnalalisRekap;
use App\Exports\LaporanAnalalisDetail;
use App\Exports\LaporanCSLab;
use App\Exports\LaporanCSSample;
use App\Exports\LaporanCSRekap;
use App\Exports\LaporanPenyeliaRekap;
use App\Exports\LaporanPenyeliaDetail;
use App\Exports\LaporanSPMExport;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use PDF;

class DepanController extends Controller
{
	/**
	 * Create a new controller instance.
	 *
	 * @return void
	 */
	public function __construct()
	{
		$this->middleware('auth');
	}


	public function index(Request $request)
	{
		set_time_limit(0);
		//dd('01');
		$level = Session::get('_LEVEL_NAME');
		$user_id = Auth::user()->id;
		$akses = Session::get('_AKSES');
		$role_id = Session::get('_ROLEID');
		$idsatker = Session::get('_ID_SATKER');
		//dd(Session::get('_AKSES'));

		$jenisPengujian = "All";
		if ($request->has('jenisPengujian')) {
			$jenisPengujian = $request->input('jenisPengujian');
			session(['idx-jenis' => $jenisPengujian]); //save to session
		} else {
			//load from session
			if ($request->session()->has('idx-jenis')) {
				$jenisPengujian = $request->session()->get('idx-jenis', 'All');
			}
		}

		$based = "pengajuan";
		if ($request->has('based')) {
			$based = $request->input('based');
			session(['idx-based' => $based]); //save to session
		} else {
			//load from session
			if ($request->session()->has('idx-based')) {
				$based = $request->session()->get('idx-based', 'pengajuan');
			}
		}

		$tgl1 = date('01-m-Y', strtotime("-2 month")); //awal bulan
		// $tgl1 =  Carbon::now()->addMonthsNoOverflow(-1)->format(date('01-m-Y'));
		if ($request->has('tgl1')) {
			$tgl1 = $request->input('tgl1');
			session(['idx-tgl1' => $tgl1]); //save to session
		} else {
			//load from session
			if ($request->session()->has('idx-tgl1')) {
				$tgl1 = $request->session()->get('idx-tgl1', date(date('01-m-Y')));
			}
		}
		// $tgl2 =  Carbon::now()->addMonthsNoOverflow(1)->format('t-m-Y');
		$tgl2 = date('t-m-Y');  //akhir bulan
		if ($request->has('tgl2')) {
			$tgl2 = $request->input('tgl2');
			session(['idx-tgl2' => $tgl2]); //save to session
		} else {
			//load from session
			if ($request->session()->has('idx-tgl2')) {
				$tgl2 = $request->session()->get('idx-tgl2', date('t-m-Y'));
			}
		}

		$jns_uji = DB::table('tbl_jns_uji')
			->select('kode_uji', 'jns_pengujian')
			->groupBy('kode_uji', 'jns_pengujian')
			->where('deleted_at', null);
		if (substr(Session::get('_LEVEL_NAME'), 0, 9) != 'Pelanggan') {
			$jns_uji->where('id_satker', $idsatker);
		}

		$listusers = "All";
		if ($request->has('listuser')) {
			$listusers = $request->input('listuser');
			session(['idx-listuser' => $listusers]); //save to session
		} else {
			//load from session
			if ($request->session()->has('idx-listuser')) {
				$listusers = $request->session()->get('idx-listuser', 'All');
			}
		}
		if ($listusers == "All") {
			$listuser = "All";
		} else {
			$listuser = base64_decode($listusers);
		}

		$listlabs = "All";
		if ($request->has('listlabs')) {
			$listlabs = $request->input('listlabs');
			session(['idx-listlabs' => $listlabs]); //save to session
		} else {
			//load from session
			if ($request->session()->has('idx-listlabs')) {
				$listlabs = $request->session()->get('idx-listlabs', 'All');
			}
		}

		$jns_uji = $jns_uji->get();

		$list_orang = DB::table('users')
			->select('id', 'name')
			->where('status', 1)
			->where('level', $role_id)
			->get();

		$list_lab = DB::table('tbl_laboratorium')
			->select('id_lab as id', 'nama_lab as name')
			->whereNull('deleted_at')
			->where('id_satker', $idsatker)
			->get();

		//echo ($akses);
		if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan') {
			//dd('01');
			$jns_uji = DB::table('tbl_jns_uji')
				->select('kode_uji', 'jns_pengujian')
				->whereExists(function ($query) {
					$query->select(DB::raw(1))
						->from('tbl_uji_kalibrasi')
						->whereRaw('tbl_uji_kalibrasi.kode_uji = tbl_jns_uji.kode_uji')
						->where('tbl_uji_kalibrasi.created_by', Auth::user()->id);
				})
				->groupBy('kode_uji', 'jns_pengujian')
				->where('deleted_at', null)
				->get();

			$select = array(
				'tbl_uji_kalibrasi.created_at as created',
				'tbl_uji_kalibrasi.ket_jns_pengujian as jenis_pengujian',
				'tbl_uji_kalibrasi.status as state',
				'tbl_uji_kalibrasi.uraian_pengujian',
				'tbl_uji_kalibrasi.no_berita_acara',
				'tbl_inbox.*',
				'tbl_approval.output',
				'tbl_jns_uji.jns_pengujian',
				'tbl_uji_kalibrasi.jns_tarif',
				'tbl_uji_kalibrasi.file_billing',
				'tbl_uji_kalibrasi.cara_bayar',
				'tbl_uji_kalibrasi.no_billing',
				'tbl_uji_kalibrasi.lunas',
				'tbl_grk.start_date_deskreview',
				'tbl_grk.end_date_deskreview',
			);

			$pengajuanf = DB::table('tbl_uji_kalibrasi')->select($select)
				->join('tbl_inbox', 'tbl_inbox.id_pengajuan', '=', 'tbl_uji_kalibrasi.id_pengajuan')
				->join('tbl_jns_uji', 'tbl_uji_kalibrasi.id_jenis_pengujian', '=', 'tbl_jns_uji.id_pengujian')
				->leftjoin("tbl_approval", function ($join) {
					$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
						->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
				})
				->leftjoin("tbl_grk", function ($join) {
					$join->on("tbl_grk.tbl_uji_kalibrasi_id", "=", "tbl_uji_kalibrasi.id_pengajuan");
				})
				->where('tbl_uji_kalibrasi.created_by', $user_id)
				->where('tbl_uji_kalibrasi.status', '>', '0');

			$pengajuanf->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

			$pengajuanf->groupBy('tbl_inbox.id_pengajuan');
			$pengajuanf->orderBy('tbl_uji_kalibrasi.id_pengajuan', 'desc');

			if ($jenisPengujian != "All") {
				$pengajuanf->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
			}
			$pengajuan = $pengajuanf->get()
				->map(function ($item) {
					if ($item->jns_pengujian == 'Verifikasi TKDN' && ($item->next_urutan == 11 || $item->next_urutan == 12)) {
						$dateDiff = Carbon::parse($item->start_date_deskreview)->diffInDays($item->end_date_deskreview);
						$item->waktu = (int) $dateDiff * 24;
					}
					return $item;
				});
			;
			///  dd($pengajuan);

			$select2 = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.ket_jns_pengujian as jns_pengujian');
			$pengajuan2 = DB::table('tbl_uji_kalibrasi')->select($select2)
				->where('tbl_uji_kalibrasi.created_by', $user_id)
				->where('tbl_uji_kalibrasi.status', 0)
				->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			if ($jenisPengujian != "All") {
				$pengajuan2->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
			}
			$pengajuan2 = $pengajuan2->get();
			//dd($pengajuan2);
			if ($request->has('export')) {
				switch ($request->input('export')) {
					case 'xls':
						$namaFile = "Laporan Transaksi Pengujian Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
						$user = User::find(Auth::user()->id);
						$file = Excel::download(new LaporanTransaksiPengujian($user->name, $request->tgl1, $request->tgl2, $pengajuan, $akses, $pengajuan2), $namaFile);

						return $file;
						break;
					case 'pdf':
						$user = User::find(Auth::user()->id);
						$namaFile = "Laporan-Transaksi-Pengujian-Periode-" . $request->tgl1 . "-sd-" . $request->tgl2 . ".pdf";
						$pdf = PDF::loadview('dasboard/pdf-Pelanggan', ['pengajuan' => $pengajuan, 'draft' => $pengajuan2, 'tgl' => date('d-m-Y'), 'periode' => $tgl1 . "  hingga  " . $tgl2, 'oleh' => $user->name]);
						$pdf->setPaper('A4', 'landscape');
						$pdf->setWarnings(false);
						return $pdf->download($namaFile);
						break;
					default:
						die('notfound');
						break;
				}
			}
			// dd($pengajuan);
			$view = view('dasboard/Pelanggan', ['pengajuan' => $pengajuan, 'draft' => $pengajuan2, 'based' => $based, 'tgl1' => $tgl1, 'tgl2' => $tgl2, 'jns_uji' => $jns_uji, 'jenisPengujian' => $jenisPengujian]);
		} elseif (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_') {

			$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi', 'tbl_uji_kalibrasi.ket_jns_pengujian as jenis_pengujian', 'tbl_inbox.created_at as start', 'tbl_inbox.updated_at as end', 'tbl_inbox.status as stat', 'tbl_approval.*', 'tbl_jns_uji.jns_pengujian');
			$pengajuanf = DB::table('tbl_uji_kalibrasi')->select($select)
				->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
				->join('tbl_jns_uji', 'tbl_uji_kalibrasi.id_jenis_pengujian', '=', 'tbl_jns_uji.id_pengujian')
				->leftjoin("tbl_approval", function ($join) {
					$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
						->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
				})
				//->where([['tbl_inbox.role', '=', $role_id ],])
				->where('tbl_uji_kalibrasi.id_satker', $idsatker)
				->where('tbl_uji_kalibrasi.status', '>', 0);

			$target = DB::table('tbl_jns_uji')
				->select(DB::raw('sum(tbl_jns_uji_target.target) as count'))
				->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
				->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)))
				->where('tbl_jns_uji.id_satker', $idsatker);

			$hasil = DB::table('tbl_uji_kalibrasi')
				->select(DB::raw('sum(total_bayar) as count'))
				->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
				->where('tbl_uji_kalibrasi.id_satker', $idsatker)
				->whereNotNull("lunas");

			if ($based != "") {
				if ($based == "pengajuan") {
					$pengajuanf->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

					$hasil->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				}
				if ($based == "mulai") {
					$pengajuanf->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

					$hasil->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				}
			}
			if ($jenisPengujian != "All") {
				$pengajuanf->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
				$target->where('tbl_jns_uji.kode_uji', $jenisPengujian);
				$hasil->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
			}

			$pengajuanf->orderBy('tbl_inbox.id', 'DESC');
			$pengajuanf->groupBy('tbl_uji_kalibrasi.id_pengajuan');
			$pengajuan = $pengajuanf->get();
			//$view = "dasboard/CS";

			$target = $target->get();
			$target = $target[0]->count;

			$hasil = $hasil->get();
			$hasil = isset($hasil[0]->count) ? $hasil[0]->count : 0;

			// dd($dash);

			if ($request->has('export')) {
				switch ($request->input('export')) {
					case 'xls':
						$namaFile = "Laporan Transaksi Pengujian Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
						$user = User::find(Auth::user()->id);
						$file = Excel::download(new LaporanTransaksiPengujian($user->name, $request->tgl1, $request->tgl2, $pengajuan, "", array()), $namaFile);

						return $file;
						break;
					case 'pdf':
						$user = User::find(Auth::user()->id);
						$namaFile = "Laporan-Transaksi-Pengujian-Periode-" . $request->tgl1 . "-sd-" . $request->tgl2 . ".pdf";
						$pdf = PDF::loadview('dasboard/pdf-CS', ['pengajuan' => $pengajuan, 'tgl' => date('d-m-Y'), 'periode' => $tgl1 . "  hingga  " . $tgl2, 'oleh' => $user->name]);
						$pdf->setPaper('legal', 'landscape');
						$pdf->setWarnings(false);
						return $pdf->download($namaFile);
						break;
					default:
						die('notfound');
						break;
				}
			} else {
				$dash = $this->dash_admin($based, $tgl1, $tgl2, $jenisPengujian, $idsatker);
				$view = view('dasboard/ADMIN', ['target' => $target, 'hasil' => $hasil, 'pengajuan' => $pengajuan, 'based' => $based, 'tgl1' => $tgl1, 'tgl2' => $tgl2, 'jns_uji' => $jns_uji, 'jenisPengujian' => $jenisPengujian, 'dash' => $dash]);
			}

		} elseif (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Analis' || substr(Session::get('_LEVEL_NAME'), 0, 7) == 'Auditor' || substr(Session::get('_LEVEL_NAME'), 0, 11) == 'Tim Penilai' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Lead Auditor' || substr(Session::get('_LEVEL_NAME'), 0, 21) == 'Verifikator/Validator') {

			// $select = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi','tbl_uji_kalibrasi.ket_jns_pengujian as jenis_pengujian', 'tbl_inbox.created_at as start', 'tbl_inbox.status as stat', 'tbl_inbox.updated_at as end', 'tbl_approval.*', 'tbl_jns_uji.jns_pengujian');
			$select = [
				'tbl_uji_kalibrasi.id_pengajuan',
				'tbl_uji_kalibrasi.uraian_pengujian',
				'tbl_uji_kalibrasi.status',
				'tbl_uji_kalibrasi.no_berita_acara',
				'tbl_approval.waktu',
				'tbl_approval.aktivitas',
				'tbl_uji_kalibrasi.created_at as created_at_kalibrasi',
				'tbl_uji_kalibrasi.ket_jns_pengujian as jenis_pengujian',
				'tbl_inbox.created_at as start',
				'tbl_inbox.status as stat',
				'tbl_inbox.updated_at as end',
				'tbl_inbox.approval_by',
				'tbl_approval.role_id',
				'tbl_jns_uji.jns_pengujian',
				'tbl_grk.start_date_deskreview',
				'tbl_grk.end_date_deskreview',
				'tbl_grk.start_date_revision',
				'tbl_grk.end_date_revision',
			];

			$pengajuanf = DB::table('tbl_uji_kalibrasi')
				->select($select)
				->leftJoin('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
				->leftJoin('tbl_jns_uji', 'tbl_uji_kalibrasi.kode_uji', '=', 'tbl_jns_uji.kode_uji')
				->leftJoin('tbl_approval', function ($join) {
					$join->on('tbl_approval.id_jns_uji', '=', 'tbl_uji_kalibrasi.id_jenis_pengujian')
						->on('tbl_approval.urutan', '=', 'tbl_uji_kalibrasi.next_urutan');
				})
				->leftJoin('tbl_grk', 'tbl_grk.tbl_uji_kalibrasi_id', '=', 'tbl_uji_kalibrasi.id_pengajuan')
				->where('tbl_inbox.approval_by', $user_id);

			// Filter tanggal
			if (!empty($based) && !empty($tgl1) && !empty($tgl2)) {
				$start = Carbon::parse($tgl1)->startOfDay();
				$end   = Carbon::parse($tgl2)->endOfDay();

				if ($based === 'pengajuan') {
					$pengajuanf->whereBetween('tbl_uji_kalibrasi.created_at', [$start, $end]);
				} elseif ($based === 'mulai') {
					$pengajuanf->whereBetween('tbl_inbox.created_at', [$start, $end]);
				}
			}

			// Filter jenis pengujian
			if ($jenisPengujian !== 'All') {
				$pengajuanf->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
			}

			// Grouping
			$pengajuanf->groupBy('tbl_inbox.id_pengajuan', 'tbl_inbox.approval_by');
			$pengajuanf->orderBy('tbl_uji_kalibrasi.id_pengajuan', 'desc');

			// Eksekusi dan manipulasi hasil
			$pengajuan = $pengajuanf->get()->map(function ($item) {
				$item->waktu = null; // default null

				if ($item->jns_pengujian === 'Verifikasi TKDN') {
					if ($item->next_urutan == 11 && $item->start_date_deskreview && $item->end_date_deskreview) {
						$item->waktu = Carbon::parse($item->start_date_deskreview)
							->diffInHours(Carbon::parse($item->end_date_deskreview));
					}

					if ($item->next_urutan == 12 && $item->start_date_revision && $item->end_date_revision) {
						$item->waktu = Carbon::parse($item->start_date_revision)
							->diffInHours(Carbon::parse($item->end_date_revision));
					}
				}

				return $item;
			});
			// $pengajuan = $pengajuanf->get()->map(function ($item) {
			// 	if ($item->jns_pengujian === 'Verifikasi TKDN') {
			// 		if ($item->next_urutan == 11 && $item->start_date_deskreview && $item->end_date_deskreview) {
			// 			$item->waktu = Carbon::parse($item->start_date_deskreview)->diffInDays($item->end_date_deskreview) * 24;
			// 		} elseif ($item->next_urutan == 12 && $item->start_date_revision && $item->end_date_revision) {
			// 			$item->waktu = Carbon::parse($item->start_date_revision)->diffInDays($item->end_date_revision) * 24;
			// 		}
			// 	}
			// 	return $item;
			// });

			//return $pengajuan;

			if ($request->has('export')) {
				if ($request->input('export') == 'xls' || $request->input('export') == 'pdf') {
					switch ($request->input('export')) {
						case 'xls':
							$namaFile = "Laporan Transaksi Pengujian Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
							$user = User::find(Auth::user()->id);
							$file = Excel::download(new LaporanTransaksiPengujian($user->name, $request->tgl1, $request->tgl2, $pengajuan, $akses, array()), $namaFile);

							return $file;
							break;
						case 'pdf':
							$user = User::find(Auth::user()->id);
							$namaFile = "Laporan-Transaksi-Pengujian-Periode-" . $request->tgl1 . "-sd-" . $request->tgl2 . ".pdf";
							$pdf = PDF::loadview('dasboard/pdf-Analis', ['pengajuan' => $pengajuan, 'tgl' => date('d-m-Y'), 'periode' => $tgl1 . "  hingga  " . $tgl2, 'oleh' => $user->name]);
							$pdf->setPaper('A4', 'landscape');
							$pdf->setWarnings(false);
							return $pdf->download($namaFile);
							break;
						default:
							die('notfound');
							break;
					}
				} elseif ($request->input('export') == 'rekap') {
					$pengajuanExcel = DB::table('tbl_uji_kalibrasi')
						->selectRaw("
						tbl_uji_sample.kode_sample,
						tbl_laboratorium.nama_lab ,
						(select jns_pengujian  from tbl_jns_uji WHERE tbl_jns_uji.id_pengujian = tbl_uji_kalibrasi.id_jenis_pengujian limit 1) as pengajuan,
						tbl_uji_sample.nama_bahan ,
						tbl_uji_parameter.kriteria_uji,
						tbl_uji_parameter.id as id_param, 
						tbl_uji_kalibrasi.created_at as tgl_order ,
						tbl_uji_kalibrasi.tgl_bayar  ,
						tbl_uji_kalibrasi.id_jenis_pengujian,  
						tbl_uji_kalibrasi.id_pengajuan,
						tbl_uji_sample.keterangan,
						tbl_uji_sample.ket_sample,
						tbl_uji_sample.tgl_generate_lhu
						")
						->join('tbl_uji_sample','tbl_uji_sample.id_pengajuan','=','tbl_uji_kalibrasi.id_pengajuan')
						->join('tbl_laboratorium','tbl_laboratorium.id_lab','=','tbl_uji_sample.id_lab')
						->join('tbl_uji_parameter','tbl_uji_parameter.id_sample','=','tbl_uji_sample.id_sample') //
						->join('tbl_inbox', 'tbl_inbox.id_pengajuan', '=', 'tbl_uji_kalibrasi.id_pengajuan') //
						->join('tbl_jadwalkomite', 'tbl_jadwalkomite.id_param', '=', 'tbl_uji_parameter.id') //
						->where('tbl_inbox.approval_by', $user_id) //
						->where('tbl_jadwalkomite.user_id', $user_id) //
						->where('tbl_uji_kalibrasi.id_satker', $idsatker);
					if ($based != "") {
						if ($based == "pengajuan") {
							$pengajuanExcel->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
						}
						if ($based == "mulai") {
							$pengajuanExcel->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
						}
					}
					if ($jenisPengujian != "All") {
						$pengajuanExcel->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
					}
					$pengajuanExcels = $pengajuanExcel->get();

					$namaFile = "Laporan Analis Rekap Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
					$user = User::find(Auth::user()->id);
					$file = Excel::download(new LaporanAnalalisRekap($user->name, $request->tgl1, $request->tgl2, $pengajuanExcels, "", array()), $namaFile);

					return $file;
				} else {
					$pengajuanExcel = DB::table('tbl_uji_kalibrasi')
						->selectRaw("
						tbl_uji_sample.kode_sample,
						tbl_laboratorium.nama_lab ,
						(select jns_pengujian  from tbl_jns_uji WHERE tbl_jns_uji.id_pengujian = tbl_uji_kalibrasi.id_jenis_pengujian limit 1) as pengajuan,
						tbl_uji_sample.nama_bahan ,
						tbl_uji_parameter.kriteria_uji,
						tbl_uji_parameter.id as id_param, 
						tbl_uji_kalibrasi.created_at as tgl_order ,
						tbl_uji_kalibrasi.tgl_bayar  ,
						tbl_uji_kalibrasi.id_jenis_pengujian,  
						tbl_uji_parameter.akreditasi  ,
						tbl_uji_parameter.subkon  ,
						tbl_uji_kalibrasi.id_pengajuan,
						tbl_uji_kalibrasi.no_berita_acara,
						tbl_uji_kalibrasi.spm,
						tbl_uji_sample.keterangan,
						tbl_uji_sample.ket_sample,
						tbl_uji_sample.tgl_generate_lhu
						")
						->join('tbl_uji_sample','tbl_uji_sample.id_pengajuan','=','tbl_uji_kalibrasi.id_pengajuan')
						->join('tbl_laboratorium','tbl_laboratorium.id_lab','=','tbl_uji_sample.id_lab')
						->join('tbl_uji_parameter','tbl_uji_parameter.id_sample','=','tbl_uji_sample.id_sample') //
						->join('tbl_inbox', 'tbl_inbox.id_pengajuan', '=', 'tbl_uji_kalibrasi.id_pengajuan') //
						->join('tbl_jadwalkomite', 'tbl_jadwalkomite.id_param', '=', 'tbl_uji_parameter.id') //
						->where('tbl_inbox.approval_by', $user_id) //
						->where('tbl_jadwalkomite.user_id', $user_id) //
						->where('tbl_uji_kalibrasi.id_satker', $idsatker);
					if ($based != "") {
						if ($based == "pengajuan") {
							$pengajuanExcel->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
						}
						if ($based == "mulai") {
							$pengajuanExcel->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
						}
					}
					if ($jenisPengujian != "All") {
						$pengajuanExcel->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
					}
					$pengajuanExcels = $pengajuanExcel->get();

					$namaFile = "Laporan Analis Detail Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
					$user = User::find(Auth::user()->id);
					$file = Excel::download(new LaporanAnalalisDetail($user->name, $request->tgl1, $request->tgl2, $pengajuanExcels, "", array()), $namaFile);

					return $file;
				}
			}

			$view = view('dasboard/Analis', ['pengajuan' => $pengajuan, 'based' => $based, 'tgl1' => $tgl1, 'tgl2' => $tgl2, 'jns_uji' => $jns_uji, 'jenisPengujian' => $jenisPengujian, 'list_orang' => $list_orang, 'listuser' => $listusers]);

		} 
			// elseif ($akses == "gudang") {
			// 	//dd('demo');
			// 	$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi', 'tbl_inbox.created_at as start', 'tbl_inbox.updated_at as end', 'tbl_inbox.status as stat', 'tbl_approval.*');
			// 	$pengajuanf = DB::table('tbl_uji_kalibrasi')->select($select)
			// 		->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
			// 		->leftjoin("tbl_approval", function ($join) {
			// 			$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
			// 				->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
			// 		})
			// 		->where([['tbl_inbox.role', '=', $role_id],])
			// 		->where('tbl_uji_kalibrasi.id_satker', $idsatker)
			// 		->where('tbl_uji_kalibrasi.status', '>', 0)
			// 		->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]])
			// 		->orderBy('tbl_inbox.id', 'DESC')
			// 		->groupBy('tbl_uji_kalibrasi.id_pengajuan');

			// 	if ($jenisPengujian != "All") {
			// 		$pengajuanf->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
			// 	}
			// 	$pengajuan = $pengajuanf->get();

			// 	$select2 = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi');
			// 	$pengajuanf2 = DB::table('tbl_uji_kalibrasi')->select($select2)
			// 		->where('tbl_uji_kalibrasi.created_pic', $user_id)
			// 		->where('tbl_uji_kalibrasi.status', 0)
			// 		->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]])
			// 	;
			// 	if ($jenisPengujian != "All") {
			// 		$pengajuanf2->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
			// 	}
			// 	$pengajuan2 = $pengajuanf2->get();

			// 	if ($request->has('export')) {
			// 		switch ($request->input('export')) {
			// 			case 'xls':
			// 				$namaFile = "Laporan Transaksi Pengujian Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
			// 				$user = User::find(Auth::user()->id);
			// 				$file = Excel::download(new LaporanTransaksiPengujian($user->name, $request->tgl1, $request->tgl2, $pengajuan, $akses, $pengajuan2), $namaFile);

			// 				return $file;
			// 				break;
			// 			case 'pdf':
			// 				$user = User::find(Auth::user()->id);
			// 				$namaFile = "Laporan-Transaksi-Pengujian-Periode-" . $request->tgl1 . "-sd-" . $request->tgl2 . ".pdf";
			// 				$pdf = PDF::loadview('dasboard/pdf-gudang', ['pengajuan' => $pengajuan, 'draf' => $pengajuan2, 'tgl' => date('d-m-Y'), 'periode' => $tgl1 . "  hingga  " . $tgl2, 'oleh' => $user->name]);
			// 				$pdf->setPaper('A4', 'landscape');
			// 				$pdf->setWarnings(false);
			// 				return $pdf->download($namaFile);
			// 				break;
			// 			default:
			// 				die('notfound');
			// 				break;
			// 		}
			// 	}
			// 	$view = view('dasboard/gudang', ['pengajuan' => $pengajuan, 'draf' => $pengajuan2, 'based' => $based, 'tgl1' => $tgl1, 'tgl2' => $tgl2, 'jns_uji' => $jns_uji, 'jenisPengujian' => $jenisPengujian]);
			// 	;
			// } 
		elseif (substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai') {
			//dd('demo');
			$select = array(
				'tbl_uji_kalibrasi.*'
				, 'tbl_uji_kalibrasi.ket_jns_pengujian as jenis_pengujian'
				, 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi'
				, 'tbl_inbox.created_at as start'
				, 'tbl_inbox.updated_at as end'
				, 'tbl_inbox.status as stat'
				, 'tbl_inbox.approval_by'
				, 'tbl_approval.*'
				, 'tbl_jns_uji.jns_pengujian'
			);
			// $select = array('tbl_uji_kalibrasi.*'
			// , 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi','tbl_uji_kalibrasi.ket_jns_pengujian as jenis_pengujian', 'tbl_inbox.created_at as start', 'tbl_inbox.status as stat', 'tbl_inbox.updated_at as end',  'tbl_jns_uji.jns_pengujian');
			$pengajuanf = DB::table('tbl_uji_kalibrasi')->select($select)
				->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
				->join('tbl_jns_uji', 'tbl_uji_kalibrasi.id_jenis_pengujian', '=', 'tbl_jns_uji.id_pengujian')
				->leftjoin("tbl_approval", function ($join) {
					$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
						->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
				})
				->where([['tbl_inbox.role', '=', $role_id],])
				->where('tbl_uji_kalibrasi.id_satker', $idsatker)
				->where('tbl_uji_kalibrasi.status', '>', 0);

			if ($based != "") {
				if ($based == "pengajuan") {
					$pengajuanf->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				}
				if ($based == "mulai") {
					$pengajuanf->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				}
			}
			if ($jenisPengujian != "All") {
				$pengajuanf->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
			}
			$pengajuanf->groupBy('tbl_uji_kalibrasi.id_pengajuan');
			$pengajuanf->orderBy('tbl_uji_kalibrasi.id_pengajuan', 'desc');
			$pengajuan = $pengajuanf->get();

			$select2 = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi', 'tbl_jns_uji.jns_pengujian');
			$pengajuan2 = DB::table('tbl_uji_kalibrasi')->select($select2)
				->join('tbl_jns_uji', 'tbl_uji_kalibrasi.id_jenis_pengujian', '=', 'tbl_jns_uji.id_pengujian')
				->where('tbl_uji_kalibrasi.created_pic', $user_id)
				->where('tbl_uji_kalibrasi.status', 0)
				->get();

			//return $pengajuan;

			if ($request->has('export')) {
				switch ($request->input('export')) {
					case 'xls':
						$namaFile = "Laporan Transaksi Pengujian Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
						$user = User::find(Auth::user()->id);
						$file = Excel::download(new LaporanTransaksiPengujian($user->name, $request->tgl1, $request->tgl2, $pengajuan, "kasiu", array()), $namaFile);

						return $file;
						break;
					case 'pdf':
						$user = User::find(Auth::user()->id);
						$namaFile = "Laporan-Transaksi-Pengujian-Periode-" . $request->tgl1 . "-sd-" . $request->tgl2 . ".pdf";
						$pdf = PDF::loadview('dasboard/pdf-Balai', ['pengajuan' => $pengajuan, 'tgl' => date('d-m-Y'), 'periode' => $tgl1 . "  hingga  " . $tgl2, 'oleh' => $user->name]);
						$pdf->setPaper('A4', 'landscape');
						$pdf->setWarnings(false);
						return $pdf->download($namaFile);
						break;
					default:
						die('notfound');
						break;
				}
			}
			$view = view('dasboard/Balai', ['pengajuan' => $pengajuan, 'draf' => $pengajuan2, 'based' => $based, 'tgl1' => $tgl1, 'tgl2' => $tgl2, 'jns_uji' => $jns_uji, 'jenisPengujian' => $jenisPengujian]);
		} elseif (substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan' || substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Admin Eksekutif') {

			//$pengajuan = DB::table('tbl_uji_kalibrasi')->get();
			$select = array(
				'tbl_uji_kalibrasi.*',
				'tbl_uji_kalibrasi.ket_jns_pengujian as jenis_pengujian',
				'tbl_uji_kalibrasi.created_at as created_at_kalibrasi',
				'tbl_inbox.created_at as start',
				'tbl_inbox.updated_at as end',
				'tbl_inbox.status as stat',
				'tbl_inbox.approval_by',
				'tbl_approval.*',
				'tbl_jns_uji.jns_pengujian',
				'tbl_grk.start_date_deskreview',
				'tbl_grk.end_date_deskreview',
				'tbl_grk.start_date_revision',
				'tbl_grk.end_date_revision'
			);
			$pengajuanf = DB::table('tbl_uji_kalibrasi')->select($select)
				->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
				->join('tbl_jns_uji', 'tbl_uji_kalibrasi.id_jenis_pengujian', '=', 'tbl_jns_uji.id_pengujian')
				->leftjoin("tbl_approval", function ($join) {
					$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
						->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
				})
				->leftjoin("tbl_grk", function ($join) {
					$join->on("tbl_grk.tbl_uji_kalibrasi_id", "=", "tbl_uji_kalibrasi.id_pengajuan");
				})
				->where([['tbl_inbox.role', '=', $role_id],])
				->where('tbl_uji_kalibrasi.id_satker', $idsatker)
				->where('tbl_uji_kalibrasi.status', '>', 0);
			// ->whereRaw("(tbl_inbox.approval_by = $user_id OR tbl_inbox.approval_by = 0 AND tbl_uji_kalibrasi.status = 1)");
			// ->where(function ($query) {
			// 	$query->where('tbl_inbox.approval_by', $user_id)
			// 			->orWhere('tbl_inbox.approval_by', 0);
			// });

			if ($based != "") {
				if ($based == "pengajuan") {
					$pengajuanf->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				}
				if ($based == "mulai") {
					$pengajuanf->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				}
			}

			if ($jenisPengujian != "All") {
				$pengajuanf->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
			}

			if ($listuser != "All") {
				$pengajuanf->where('tbl_inbox.approval_by', $listuser);
			}

			$pengajuanf->groupBy('tbl_uji_kalibrasi.id_pengajuan');
			$pengajuanf->orderBy('tbl_uji_kalibrasi.id_pengajuan', 'desc');
			$pengajuan = $pengajuanf->get();

			$select2 = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi', 'tbl_jns_uji.jns_pengujian');
			$pengajuan2 = DB::table('tbl_uji_kalibrasi')->select($select2)
				->join('tbl_jns_uji', 'tbl_uji_kalibrasi.id_jenis_pengujian', '=', 'tbl_jns_uji.id_pengujian')
				->where('tbl_uji_kalibrasi.created_pic', $user_id)
				->where('tbl_uji_kalibrasi.status', 0)
				->get()
				->map(function ($item) {
					if ($item->jns_pengujian == 'Verifikasi TKDN' && $item->next_urutan == 11) {
						$dateDiff = Carbon::parse($item->start_date_deskreview)->diffInDays($item->end_date_deskreview);
						$item->waktu = (int) $dateDiff * 24;
					} else if ($item->jns_pengujian == 'Verifikasi TKDN' && $item->next_urutan == 12) {
						$dateDiff = Carbon::parse($item->start_date_revision)->diffInDays($item->end_date_revision);
						$item->waktu = (int) $dateDiff * 24;
					}
					return $item;
				});


			//return $pengajuan;

			if ($request->has('export')) {
				if ($request->input('export') == 'xls' || $request->input('export') == 'pdf') {
					$idsPengajuan = DB::table('tbl_uji_kalibrasi')
						->where('id_satker', $idsatker)
						->whereRaw("(status in (1,2,3) AND next_urutan > 0 OR status = 4 AND next_urutan = 0)")
						->when($based != "", fn($query) => $query->whereBetween('created_at', [Carbon::parse($tgl1)->startOfDay(), Carbon::parse($tgl2)->endOfDay()]))
						->when($jenisPengujian != "All", fn($query) => $query->where('kode_uji', $jenisPengujian))
						->when($listuser != "All", fn($query) => $query->whereIn('id_pengajuan', function ($q) use ($listuser) {
							$q->select('id_pengajuan')
							->from('tbl_inbox')
							->where('approval_by', $listuser);
						}))
						->pluck('id_pengajuan');
					$pengajuanExcels = DB::table('tbl_uji_kalibrasi as uk')
						->select([
							'uk.id_pengajuan',
							'uk.no_berita_acara',
							'uk.nama_kontak_pengusul',
							'uk.alamat_kontak_pengusul',
							'uk.company_laporan',
							'uk.alamat_company_laporan',
							'uk.hp_pengusul',
							'uk.email_pengusul',
							'tb.nama_bayar',
							'ju.jns_pengujian',
							'uk.acuan',
							'uk.merek_sample',
							'uk.penerima_contoh',
							'us.lokasi',
							'us.latlot as lat',
							'us.latlot2 as lot',
							'us.keterangan',
							'us.nama_bahan as jenis_sample',
							'us.kl_nomor',
							'us.tgl_cetak_lhu',
							DB::raw("GROUP_CONCAT(DISTINCT us.kode_sample ORDER BY us.kode_sample SEPARATOR ', ') as kode_sample"),
							DB::raw("GROUP_CONCAT(DISTINCT us.ket_sample ORDER BY us.ket_sample SEPARATOR ', ') as ket_sample"),
							'lab.nama_lab',
							DB::raw("GROUP_CONCAT(DISTINCT us.kode_lhu ORDER BY us.kode_lhu SEPARATOR ', ') as sertifikat"),
							'uk.created_at',
							'uk.updated_at',
							'uk.tgl_pengujian',
							'uk.tgl_ttd',
							'uk.tgl_bayar',
							'uk.status',
							'uk.spm',
							'a.aktivitas',
							'uk.uraian_pengujian',
							'uk.created_by',
							DB::raw("CASE
								WHEN uk.type = '01' THEN 'Industri'
								WHEN uk.type = '02' THEN 'Pemerintah'
								WHEN uk.type = '03' THEN 'WNI/Perorangan'
								WHEN uk.type = '04' THEN 'Mahasiswa'
								ELSE 'Lain-lain'
							END as tipe"),
							DB::raw("(SELECT users.name FROM users WHERE users.id = uk.created_by LIMIT 1) as name")
						])
						->leftJoin('tbl_type_bayar as tb', 'tb.kode_bayar', '=', 'uk.type_bayar')
						->leftJoin('tbl_jns_uji as ju', 'ju.kode_uji', '=', 'uk.kode_uji')
						->join('tbl_uji_sample as us', 'us.id_pengajuan', '=', 'uk.id_pengajuan')
						->leftJoin('tbl_laboratorium as lab', 'lab.id_lab', '=', 'us.id_lab')
						->leftJoin('tbl_approval as a', function ($join) {
							$join->on('a.id_jns_uji', '=', 'uk.id_jenis_pengujian')
								->on('a.urutan', '=', 'uk.next_urutan');
						})
						->whereIn('uk.id_pengajuan', $idsPengajuan)
						->groupBy([
							'uk.id_pengajuan', 'uk.no_berita_acara', 'uk.nama_kontak_pengusul', 'tb.nama_bayar', 'ju.jns_pengujian',
							'uk.acuan', 'uk.merek_sample', 'uk.penerima_contoh', 'us.lokasi', 'us.latlot', 'us.latlot2', 'us.keterangan',
							'us.nama_bahan', 'lab.nama_lab', 'uk.created_at', 'uk.updated_at', 'uk.tgl_pengujian', 'uk.tgl_ttd',
							'uk.tgl_bayar', 'uk.spm', 'a.aktivitas', 'uk.uraian_pengujian', 'uk.created_by', 'uk.type'
						])
						->get();

					switch ($request->input('export')) {
						case 'xls':
							$namaFile = "Laporan Transaksi Pengujian Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
							$user = User::find(Auth::user()->id);
							$file = Excel::download(new LaporanTransaksiPengujianCS($user->name, $request->tgl1, $request->tgl2, $pengajuanExcels, "", array()), $namaFile);
							// dd('cs');
							return $file;
							break;
						case 'pdf':
							$user = User::find(Auth::user()->id);
							$namaFile = "Laporan-Transaksi-Pengujian-Periode-" . $request->tgl1 . "-sd-" . $request->tgl2 . ".pdf";
							$pdf = PDF::loadview('dasboard/pdf-CS', ['pengajuan' => $pengajuan, 'tgl' => date('d-m-Y'), 'periode' => $tgl1 . "  hingga  " . $tgl2, 'oleh' => $user->name]);
							$pdf->setPaper('legal', 'landscape');
							$pdf->setWarnings(false);
							return $pdf->download($namaFile);
							break;
						default:
							die('notfound');
							break;
					}

				} elseif($request->input('export') == 'xls_cancel'){
					$idsPengajuan = DB::table('tbl_uji_kalibrasi')
						->where('id_satker', $idsatker)
						->whereRaw("(status = 2 AND next_urutan = 0)")
						->when($based != "", fn($query) => $query->whereBetween('created_at', [Carbon::parse($tgl1)->startOfDay(), Carbon::parse($tgl2)->endOfDay()]))
						->when($jenisPengujian != "All", fn($query) => $query->where('kode_uji', $jenisPengujian))
						->when($listuser != "All", fn($query) => $query->whereIn('id_pengajuan', function ($q) use ($listuser) {
							$q->select('id_pengajuan')
							->from('tbl_inbox')
							->where('approval_by', $listuser);
						}))
						->pluck('id_pengajuan');
					$pengajuanExcels = DB::table('tbl_uji_kalibrasi as uk')
						->select([
							'uk.id_pengajuan',
							'uk.no_berita_acara',
							'uk.nama_kontak_pengusul',
							'uk.alamat_kontak_pengusul',
							'uk.hp_pengusul',
							'uk.email_pengusul',
							'tb.nama_bayar',
							'ju.jns_pengujian',
							'uk.acuan',
							'uk.merek_sample',
							'uk.penerima_contoh',
							'us.lokasi',
							'us.latlot as lat',
							'us.latlot2 as lot',
							'us.keterangan',
							'us.nama_bahan as jenis_sample',
							DB::raw("GROUP_CONCAT(DISTINCT us.kode_sample ORDER BY us.kode_sample SEPARATOR ', ') as kode_sample"),
							DB::raw("GROUP_CONCAT(DISTINCT us.ket_sample ORDER BY us.ket_sample SEPARATOR ', ') as ket_sample"),
							'lab.nama_lab',
							DB::raw("GROUP_CONCAT(DISTINCT us.kode_lhu ORDER BY us.kode_lhu SEPARATOR ', ') as sertifikat"),
							'uk.created_at',
							'uk.updated_at',
							'uk.tgl_pengujian',
							'uk.tgl_ttd',
							'uk.tgl_bayar',
							'uk.status',
							'uk.spm',
							'a.aktivitas',
							'uk.uraian_pengujian',
							'uk.created_by',
							DB::raw("CASE
								WHEN uk.type = '01' THEN 'Industri'
								WHEN uk.type = '02' THEN 'Pemerintah'
								WHEN uk.type = '03' THEN 'WNI/Perorangan'
								WHEN uk.type = '04' THEN 'Mahasiswa'
								ELSE 'Lain-lain'
							END as tipe")
						])
						->leftJoin('tbl_type_bayar as tb', 'tb.kode_bayar', '=', 'uk.type_bayar')
						->leftJoin('tbl_jns_uji as ju', 'ju.kode_uji', '=', 'uk.kode_uji')
						->join('tbl_uji_sample as us', 'us.id_pengajuan', '=', 'uk.id_pengajuan')
						->leftJoin('tbl_laboratorium as lab', 'lab.id_lab', '=', 'us.id_lab')
						->leftJoin('tbl_approval as a', function ($join) {
							$join->on('a.id_jns_uji', '=', 'uk.id_jenis_pengujian')
								->on('a.urutan', '=', 'uk.next_urutan');
						})
						->whereIn('uk.id_pengajuan', $idsPengajuan)
						->groupBy([
							'uk.id_pengajuan', 'uk.no_berita_acara', 'uk.nama_kontak_pengusul', 'tb.nama_bayar', 'ju.jns_pengujian',
							'uk.acuan', 'uk.merek_sample', 'uk.penerima_contoh', 'us.lokasi', 'us.latlot', 'us.latlot2', 'us.keterangan',
							'us.nama_bahan', 'lab.nama_lab', 'uk.created_at', 'uk.updated_at', 'uk.tgl_pengujian', 'uk.tgl_ttd',
							'uk.tgl_bayar', 'uk.spm', 'a.aktivitas', 'uk.uraian_pengujian', 'uk.created_by', 'uk.type'
						])
						->get();

					$namaFile = "Laporan Batal Transaksi Pengujian Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
					$user = User::find(Auth::user()->id);
					$file = Excel::download(new LaporanBatalTransaksiPengujianCS($user->name, $request->tgl1, $request->tgl2, $pengajuanExcels, "", array()), $namaFile);
					// dd('cs');
					return $file;
				} elseif ($request->input('export') == 'rekap_lab') {
					$pengajuanExcel = DB::table('tbl_uji_sample as s')
						->join('tbl_laboratorium as l', 'l.id_lab', '=', 's.id_lab')
						->leftJoin('tbl_uji_kalibrasi as k', 's.id_pengajuan', '=', 'k.id_pengajuan')
						->leftJoin('tbl_uji_parameter as p', 'p.id_sample', '=', 's.id_sample')
						->select(
							'l.nama_lab',
							DB::raw('COUNT(DISTINCT s.id_sample) as jumlah_sample'),
							DB::raw('COUNT(DISTINCT s.id_pengajuan) as jumlah_order'),
							DB::raw('COUNT(DISTINCT p.id) as jumlah_parameter')
						)
						->where('l.id_satker', $idsatker);

					if (!empty($based)) {
						$tglMulai = Carbon::parse($tgl1)->startOfDay();
						$tglSelesai = Carbon::parse($tgl2)->endOfDay();

						$pengajuanExcel->whereBetween('k.created_at', [$tglMulai, $tglSelesai]);
					}

					if ($jenisPengujian !== "All") {
						$pengajuanExcel->where('k.kode_uji', $jenisPengujian);
					}

					$pengajuanExcels = $pengajuanExcel
						->groupBy('l.id_lab', 'l.nama_lab')
						->get();

					$namaFile = "Laporan CS Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
					$user = User::find(Auth::user()->id);
					$file = Excel::download(new LaporanCSLab($user->name, $request->tgl1, $request->tgl2, $pengajuanExcels, "", array()), $namaFile);

					return $file;
				} elseif ($request->input('export') == 'rekap_sample') {
					$pengajuanExcel = DB::table('tbl_uji_kalibrasi')
						->selectRaw(" DISTINCT 
							tbl_jns_uji.jns_pengujian,
							tbl_uji_kalibrasi.id_jenis_pengujian
						")
						->join('tbl_jns_uji', 'tbl_jns_uji.id_pengujian', '=', 'tbl_uji_kalibrasi.id_jenis_pengujian')
						->where('tbl_uji_kalibrasi.id_satker', $idsatker);
					if ($based != "") {
						$pengajuanExcel->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
					}
					// if ($jenisPengujian != "All"){
					// 	$pengajuanExcel->whereRaw('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
					// }
					$pengajuanExcels = $pengajuanExcel->get()->toArray();

					$namaFile = "Laporan CS Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
					$user = User::find(Auth::user()->id);
					$file = Excel::download(new LaporanCSSample($user->name, $request->tgl1, $request->tgl2, $pengajuanExcels, "", array()), $namaFile);

					return $file;
				} else {
					$pengajuanExcel = DB::table('tbl_uji_kalibrasi')
						->selectRaw(" tbl_uji_kalibrasi.nama_kontak_pengusul , tbl_uji_kalibrasi.no_berita_acara, tbl_uji_kalibrasi.id_pengajuan,
							(select jns_pengujian  from tbl_jns_uji WHERE tbl_jns_uji.id_pengujian = tbl_uji_kalibrasi.id_jenis_pengujian limit 1) as pengajuan,
							(select nama_bayar  from tbl_type_bayar WHERE tbl_type_bayar.kode_bayar = tbl_uji_kalibrasi.type_bayar limit 1) as nama_bayar,
							tbl_uji_kalibrasi.created_at as tgl_order,
							(SELECT count(id_sample) from tbl_uji_sample WHERE tbl_uji_sample.id_pengajuan = tbl_uji_kalibrasi.id_pengajuan) as jumlah_sample, 
							(SELECT count(id) from tbl_uji_parameter WHERE tbl_uji_parameter.id_pengajuan = tbl_uji_kalibrasi.id_pengajuan) as jumlah_parameter, 
							tbl_uji_kalibrasi.tgl_bayar ,'' as tgl_approve_uji, tbl_uji_kalibrasi.status ,tbl_uji_kalibrasi.total_bayar ,tbl_approval.aktivitas,tbl_uji_kalibrasi.tgl_ttd
						")
						->join('tbl_jns_uji', 'tbl_jns_uji.id_pengujian', '=', 'tbl_uji_kalibrasi.id_jenis_pengujian')
						->leftjoin("tbl_approval", function ($join) {
							$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
								->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
						})
						->where('tbl_uji_kalibrasi.id_satker', $idsatker);
					if ($based != "") {
						$pengajuanExcel->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
					}
					// if ($jenisPengujian != "All"){
					// 	$pengajuanExcel->whereRaw('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
					// }
					$pengajuanExcels = $pengajuanExcel->get();
					$namaFile = "Laporan CS Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
					$user = User::find(Auth::user()->id);
					$file = Excel::download(new LaporanCSRekap($user->name, $request->tgl1, $request->tgl2, $pengajuanExcels, "", array()), $namaFile);

					return $file;
				}
			}
			$view = "dasboard/CS";
			$view = view($view, ['pengajuan' => $pengajuan, 'draf' => $pengajuan2, 'based' => $based, 'tgl1' => $tgl1, 'tgl2' => $tgl2, 'jns_uji' => $jns_uji, 'jenisPengujian' => $jenisPengujian, 'list_orang' => $list_orang, 'listuser' => $listusers]);

		} 
			// elseif ($akses == "ppc") {

			// 	//$pengajuan = DB::table('tbl_uji_kalibrasi')->get();
			// 	// $select = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi', 'tbl_inbox.created_at as start', 'tbl_inbox.updated_at as end', 'tbl_inbox.status as stat', 'tbl_inbox.status as stat', 'tbl_inbox.updated_at as end', 'tbl_approval.*', 'tbl_jns_uji.jns_pengujian');
			// 	$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi', 'tbl_uji_kalibrasi.ket_jns_pengujian as jenis_pengujian', 'tbl_inbox.created_at as start', 'tbl_inbox.status as stat', 'tbl_inbox.updated_at as end', 'tbl_approval.*', 'tbl_jns_uji.jns_pengujian');
			// 	$pengajuanf = DB::table('tbl_uji_kalibrasi')->select($select)
			// 		->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
			// 		->join('tbl_jns_uji', 'tbl_uji_kalibrasi.id_jenis_pengujian', '=', 'tbl_jns_uji.id_pengujian')
			// 		->leftjoin("tbl_approval", function ($join) {
			// 			$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
			// 				->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
			// 		})
			// 		->where([['tbl_inbox.role', '=', $role_id],])
			// 		->where('tbl_uji_kalibrasi.id_satker', $idsatker)
			// 		->where('tbl_uji_kalibrasi.status', '>', 0);
			// 	// ->where('tbl_inbox.approval_by', $user_id);
			// 	if ($based != "") {
			// 		if ($based == "pengajuan") {
			// 			$pengajuanf->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			// 		}
			// 		if ($based == "mulai") {
			// 			$pengajuanf->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			// 		}
			// 	}
			// 	if ($jenisPengujian != "All") {
			// 		$pengajuanf->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
			// 	}
			// 	$pengajuanf->orderBy('tbl_inbox.id', 'DESC');
			// 	$pengajuanf->groupBy('tbl_uji_kalibrasi.id_pengajuan');
			// 	$pengajuan = $pengajuanf->get();
			// 	//$view = "dasboard/CS";
			// 	if ($request->has('export')) {
			// 		switch ($request->input('export')) {
			// 			case 'xls':
			// 				$namaFile = "Laporan Transaksi Pengujian Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
			// 				$user = User::find(Auth::user()->id);
			// 				$file = Excel::download(new LaporanTransaksiPengujian($user->name, $request->tgl1, $request->tgl2, $pengajuan, $akses, array()), $namaFile);

			// 				return $file;
			// 				break;
			// 			case 'pdf':
			// 				$user = User::find(Auth::user()->id);
			// 				$namaFile = "Laporan-Transaksi-Pengujian-Periode-" . $request->tgl1 . "-sd-" . $request->tgl2 . ".pdf";
			// 				$pdf = PDF::loadview('dasboard/pdf-PPC', ['pengajuan' => $pengajuan, 'tgl' => date('d-m-Y'), 'periode' => $tgl1 . "  hingga  " . $tgl2, 'oleh' => $user->name]);
			// 				$pdf->setPaper('A4', 'landscape');
			// 				$pdf->setWarnings(false);
			// 				return $pdf->download($namaFile);
			// 				break;
			// 			default:
			// 				die('notfound');
			// 				break;
			// 		}
			// 	}
			// 	$view = view('dasboard/PPC', ['pengajuan' => $pengajuan, 'based' => $based, 'tgl1' => $tgl1, 'tgl2' => $tgl2, 'jns_uji' => $jns_uji, 'jenisPengujian' => $jenisPengujian]);
			// } elseif ($akses == "kasiu") {
			// 	//dd('kasiu');
			// 	//$pengajuan = DB::table('tbl_uji_kalibrasi')->get();
			// 	$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi', 'tbl_uji_kalibrasi.ket_jns_pengujian as jenis_pengujian', 'tbl_inbox.created_at as start', 'tbl_inbox.updated_at as end', 'tbl_inbox.status as stat', 'tbl_approval.*', 'tbl_jns_uji.jns_pengujian');
			// 	// $select = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi','tbl_uji_kalibrasi.ket_jns_pengujian as jenis_pengujian', 'tbl_inbox.created_at as start', 'tbl_inbox.status as stat', 'tbl_inbox.updated_at as end',  'tbl_jns_uji.jns_pengujian');
			// 	$pengajuanf = DB::table('tbl_uji_kalibrasi')->select($select)
			// 		->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
			// 		->join('tbl_jns_uji', 'tbl_uji_kalibrasi.id_jenis_pengujian', '=', 'tbl_jns_uji.id_pengujian')
			// 		->leftjoin("tbl_approval", function ($join) {
			// 			$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
			// 				->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
			// 		})
			// 		->where([['tbl_inbox.role', '=', $role_id],])
			// 		->where('tbl_uji_kalibrasi.id_satker', $idsatker)
			// 		->where('tbl_uji_kalibrasi.status', '>', 0);
			// 	// ->where('tbl_inbox.approval_by', $user_id);

			// 	if ($based != "") {
			// 		if ($based == "pengajuan") {
			// 			$pengajuanf->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			// 		}
			// 		if ($based == "mulai") {
			// 			$pengajuanf->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			// 		}
			// 	}
			// 	if ($jenisPengujian != "All") {
			// 		$pengajuanf->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
			// 	}
			// 	$pengajuanf->orderBy('tbl_inbox.id', 'DESC');
			// 	$pengajuanf->groupBy('tbl_uji_kalibrasi.id_pengajuan');
			// 	$pengajuan = $pengajuanf->get();


			// 	//$view = "dasboard/CS";
			// 	if ($request->has('export')) {
			// 		switch ($request->input('export')) {
			// 			case 'xls':
			// 				$namaFile = "Laporan Transaksi Pengujian Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
			// 				$user = User::find(Auth::user()->id);
			// 				$file = Excel::download(new LaporanTransaksiPengujian($user->name, $request->tgl1, $request->tgl2, $pengajuan, $akses, array()), $namaFile);

			// 				return $file;
			// 				break;
			// 			case 'pdf':
			// 				$user = User::find(Auth::user()->id);
			// 				$namaFile = "Laporan-Transaksi-Pengujian-Periode-" . $request->tgl1 . "-sd-" . $request->tgl2 . ".pdf";
			// 				$pdf = PDF::loadview('dasboard/pdf-KASIU', ['pengajuan' => $pengajuan, 'tgl' => date('d-m-Y'), 'periode' => $tgl1 . "  hingga  " . $tgl2, 'oleh' => $user->name]);
			// 				$pdf->setPaper('A4', 'landscape');
			// 				$pdf->setWarnings(false);
			// 				return $pdf->download($namaFile);
			// 				break;
			// 			default:
			// 				die('notfound');
			// 				break;
			// 		}
			// 	}
			// 	$view = view('dasboard/KASIU', ['pengajuan' => $pengajuan, 'based' => $based, 'tgl1' => $tgl1, 'tgl2' => $tgl2, 'jns_uji' => $jns_uji, 'jenisPengujian' => $jenisPengujian]);
			// } 
		elseif (substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' || substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI' || substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Manajer Lembaga') {
			//$pengajuan = DB::table('tbl_uji_kalibrasi')->get();
			$select = array(
				'tbl_uji_kalibrasi.*',
				'tbl_uji_kalibrasi.created_at as created_at_kalibrasi',
				'tbl_uji_kalibrasi.ket_jns_pengujian as jenis_pengujian',
				'tbl_inbox.created_at as start',
				'tbl_inbox.updated_at as end',
				'tbl_inbox.status as stat',
				'tbl_inbox.approval_by',
				'tbl_approval.*',
				'tbl_jns_uji.jns_pengujian',
				'tbl_grk.start_date_deskreview',
				'tbl_grk.end_date_deskreview',
				'tbl_grk.start_date_revision',
				'tbl_grk.end_date_revision',
			);
			// $select = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi','tbl_uji_kalibrasi.ket_jns_pengujian as jenis_pengujian', 'tbl_inbox.created_at as start', 'tbl_inbox.status as stat', 'tbl_inbox.updated_at as end',  'tbl_jns_uji.jns_pengujian');
			$pengajuanf = DB::table('tbl_uji_kalibrasi')->select($select)
				->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
				->join('tbl_jns_uji', 'tbl_uji_kalibrasi.id_jenis_pengujian', '=', 'tbl_jns_uji.id_pengujian')
				->leftjoin("tbl_approval", function ($join) {
					$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
						->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
				})
				->leftjoin("tbl_grk", function ($join) {
					$join->on("tbl_grk.tbl_uji_kalibrasi_id", "=", "tbl_uji_kalibrasi.id_pengajuan");
				})
				->where([['tbl_inbox.role', '=', $role_id],])
				->where('tbl_uji_kalibrasi.id_satker', $idsatker)
				->where('tbl_uji_kalibrasi.status', '>', 0);
			// ->where('tbl_inbox.approval_by', $user_id);
			if ($based != "") {
				if ($based == "pengajuan") {
					$pengajuanf->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				}
				if ($based == "mulai") {
					$pengajuanf->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				}
			}
			if ($jenisPengujian != "All") {
				$pengajuanf->where('tbl_jns_uji.kode_uji', $jenisPengujian);
			}

			if ($listuser != "All") {
				$pengajuanf->where('tbl_inbox.approval_by', $listuser);
			}
			$pengajuanf->groupBy('tbl_uji_kalibrasi.id_pengajuan');
			$pengajuanf->orderBy('tbl_uji_kalibrasi.id_pengajuan', 'desc');
			$pengajuan = $pengajuanf->get()
				->map(function ($item) {
					if ($item->jns_pengujian == 'Verifikasi TKDN' && $item->next_urutan == 11) {
						$dateDiff = Carbon::parse($item->start_date_deskreview)->diffInDays($item->end_date_deskreview);
						$item->waktu = (int) $dateDiff * 24;
					} else if ($item->jns_pengujian == 'Verifikasi TKDN' && $item->next_urutan == 12) {
						$dateDiff = Carbon::parse($item->start_date_revision)->diffInDays($item->end_date_revision);
						$item->waktu = (int) $dateDiff * 24;
					}
					return $item;
				});

			if ($request->has('export')) {
				switch ($request->input('export')) {
					case 'xls':
						$namaFile = "Laporan Transaksi Pengujian Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
						$user = User::find(Auth::user()->id);
						$file = Excel::download(new LaporanTransaksiPengujian($user->name, $request->tgl1, $request->tgl2, $pengajuan, "", array()), $namaFile);

						return $file;
						break;
					case 'pdf':
						$user = User::find(Auth::user()->id);
						$namaFile = "Laporan-Transaksi-Pengujian-Periode-" . $request->tgl1 . "-sd-" . $request->tgl2 . ".pdf";
						$pdf = PDF::loadview('dasboard/pdf-CS', ['pengajuan' => $pengajuan, 'tgl' => date('d-m-Y'), 'periode' => $tgl1 . "  hingga  " . $tgl2, 'oleh' => $user->name]);
						$pdf->setPaper('legal', 'landscape');
						$pdf->setWarnings(false);
						return $pdf->download($namaFile);
						break;
					default:
						die('notfound');
						break;
				}
			}

			$view = view('dasboard/CS', ['pengajuan' => $pengajuan, 'based' => $based, 'tgl1' => $tgl1, 'tgl2' => $tgl2, 'jns_uji' => $jns_uji, 'jenisPengujian' => $jenisPengujian, 'list_orang' => $list_orang, 'listuser' => $listusers]);
		} elseif (substr(Session::get('_LEVEL_NAME'), 0, 8) == 'Penyelia' || substr(Session::get('_LEVEL_NAME'), 0, 30) == 'Manajer/Pengelola Laboratorium' ||  substr(Session::get('_LEVEL_NAME'), 0, 23) == 'Operasional Sertifikasi' || substr(Session::get('_LEVEL_NAME'), 0, 23) == 'Koordinator Sertifikasi' || substr(Session::get('_LEVEL_NAME'), 0, 14) == 'Manajer Teknis') {
			// dd('kasielab');
			$select = array(
				'tbl_uji_kalibrasi.*',
				'tbl_uji_kalibrasi.created_at as created_at_kalibrasi',
				'tbl_uji_kalibrasi.ket_jns_pengujian as jenis_pengujian',
				'tbl_inbox.created_at as start',
				'tbl_inbox.updated_at as end',
				'tbl_inbox.status as stat',
				'tbl_inbox.approval_by',
				'tbl_approval.*',
				'tbl_jns_uji.jns_pengujian',
				'tbl_grk.start_date_deskreview',
				'tbl_grk.end_date_deskreview',
				'tbl_grk.start_date_revision',
				'tbl_grk.end_date_revision',
			);
			// $select = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi','tbl_uji_kalibrasi.ket_jns_pengujian as jenis_pengujian', 'tbl_inbox.created_at as start', 'tbl_inbox.status as stat', 'tbl_inbox.updated_at as end',  'tbl_jns_uji.jns_pengujian');
			$pengajuanf = DB::table('tbl_uji_kalibrasi')->select($select)
				// ->selectRaw('
				// 	(
				// 		SELECT GROUP_CONCAT(DISTINCT tbl_laboratorium.nama_lab SEPARATOR ",")
				// 		FROM tbl_uji_sample
				// 		JOIN tbl_laboratorium ON tbl_laboratorium.id_lab = tbl_uji_sample.id_lab
				// 		WHERE tbl_uji_sample.id_pengajuan = tbl_uji_kalibrasi.id_pengajuan
				// 	limit 1) AS nama_lab,
				// 	(
				// 		SELECT GROUP_CONCAT(DISTINCT tbl_uji_sample.kode_sample SEPARATOR ",")
				// 		FROM tbl_uji_sample
				// 		WHERE tbl_uji_sample.id_pengajuan = tbl_uji_kalibrasi.id_pengajuan
				// 	limit 1) AS kode_sample
		 		// ')
				->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
				->join('tbl_jns_uji', 'tbl_uji_kalibrasi.id_jenis_pengujian', '=', 'tbl_jns_uji.id_pengujian')
				->leftjoin("tbl_approval", function ($join) {
					$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
						->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
				})
				->leftjoin("tbl_grk", function ($join) {
					$join->on("tbl_grk.tbl_uji_kalibrasi_id", "=", "tbl_uji_kalibrasi.id_pengajuan");
				})
				->where([['tbl_inbox.role', '=', $role_id],])
				->where('tbl_uji_kalibrasi.id_satker', $idsatker)
				->where('tbl_uji_kalibrasi.status', '>', 0);
			// ->where('tbl_inbox.approval_by', $user_id);
			//->where('tbl_inbox.status',1)
			//->orderBy('id','DESC')
			if ($based != "") {
				if ($based == "pengajuan") {
					$pengajuanf->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				}
				if ($based == "mulai") {
					$pengajuanf->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				}
			}
			if ($jenisPengujian != "All") {
				$pengajuanf->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
			}

			if ($listuser != "All") {
				$pengajuanf->where('tbl_inbox.approval_by', $listuser);
			}

			if ($listlabs != "All") {
				$pengajuanf->whereRaw("(tbl_uji_kalibrasi.id_pengajuan in (select id_pengajuan from tbl_uji_sample where id_lab = $listlabs))");
			}
			$pengajuanf->groupBy('tbl_uji_kalibrasi.id_pengajuan');
			$pengajuanf->orderBy('tbl_uji_kalibrasi.id_pengajuan', 'desc');
			$pengajuan = $pengajuanf->get()
				->map(function ($item) {
					$item->waktu = null; // default null
					if ($item->jns_pengujian == 'Verifikasi TKDN' && $item->next_urutan == 11) {
						$dateDiff = Carbon::parse($item->start_date_deskreview)->diffInDays($item->end_date_deskreview);
						$item->waktu = (int) $dateDiff * 24;
					} else if ($item->jns_pengujian == 'Verifikasi TKDN' && $item->next_urutan == 12) {
						$dateDiff = Carbon::parse($item->start_date_revision)->diffInDays($item->end_date_revision);
						$item->waktu = (int) $dateDiff * 24;
					}
					return $item;
				});

			$MT = substr($level, 0, 30);
			if ($request->has('export')) {
				if ($request->input('export') == 'xls' || $request->input('export') == 'pdf') {
					switch ($request->input('export')) {
						case 'xls':
							$namaFile = "Laporan Transaksi Pengujian Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
							$user = User::find(Auth::user()->id);
							if ($MT == 'Manajer/Pengelola Laboratorium' || $MT == 'Manajer Teknis') {
								$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi', 'tbl_uji_kalibrasi.ket_jns_pengujian as jenis_pengujian', 'tbl_inbox.created_at as start', 'tbl_inbox.updated_at as end', 'tbl_inbox.status as stat', 'tbl_approval.*', 'tbl_jns_uji.jns_pengujian', 'tbl_uji_parameter.id as id_uji_param', 'tbl_uji_parameter.id_sample', 'tbl_uji_parameter.kriteria_uji', 'tbl_uji_parameter.metode_uji', 'tbl_uji_parameter.hasil_analisa', 'tbl_uji_parameter.satuan', 'tbl_uji_parameter.bakumutu');
								$pengajuanfMT = DB::table('tbl_uji_kalibrasi')->select($select)
									->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
									->join('tbl_jns_uji', 'tbl_uji_kalibrasi.id_jenis_pengujian', '=', 'tbl_jns_uji.id_pengujian')
									->join('tbl_uji_parameter', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_uji_parameter.id_pengajuan')
									->leftjoin("tbl_approval", function ($join) {
										$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
											->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
									})
									->where([['tbl_inbox.role', '=', $role_id],])
									->where('tbl_uji_kalibrasi.id_satker', $idsatker)
									->where('tbl_uji_kalibrasi.status', '>', 0);
								//->where('tbl_inbox.status',1)
								//->orderBy('id','DESC')
								if ($based != "") {
									if ($based == "pengajuan") {
										$pengajuanfMT->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
									}
									if ($based == "mulai") {
										$pengajuanfMT->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
									}
								}
								if ($jenisPengujian != "All") {
									$pengajuanfMT->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
								}

								if ($listuser != "All") {
									$pengajuanfMT->where('tbl_inbox.approval_by', $listuser);
								}
								$pengajuanfMT->orderBy('tbl_inbox.id', 'DESC');
								$pengajuanfMT->groupBy('tbl_uji_kalibrasi.id_pengajuan');
								$pengajuanMT = $pengajuanfMT->get();

								$file = Excel::download(new LaporanTransaksiPengujianMT($user->name, $request->tgl1, $request->tgl2, $pengajuanMT, 'MT', array()), $namaFile);
							} else {
								$file = Excel::download(new LaporanTransaksiPengujian($user->name, $request->tgl1, $request->tgl2, $pengajuan, $akses, array()), $namaFile);
							}

							return $file;
							break;
						case 'pdf':
							$user = User::find(Auth::user()->id);
							$namaFile = "Laporan-Transaksi-Pengujian-Periode-" . $request->tgl1 . "-sd-" . $request->tgl2 . ".pdf";
							$pdf = PDF::loadview('dasboard/pdf-koorlab', ['pengajuan' => $pengajuan, 'tgl' => date('d-m-Y'), 'periode' => $tgl1 . "  hingga  " . $tgl2, 'oleh' => $user->name]);
							$pdf->setPaper('A4', 'landscape');
							$pdf->setWarnings(false);
							return $pdf->download($namaFile);
							break;
						default:
							die('notfound');
							break;
					}
				} elseif ($request->input('export') == 'rekap') {
					$pengajuanExcel = DB::table('tbl_uji_kalibrasi')
						->selectRaw("
						tbl_uji_sample.kode_sample,
						tbl_laboratorium.nama_lab ,
						(select jns_pengujian  from tbl_jns_uji WHERE tbl_jns_uji.id_pengujian = tbl_uji_kalibrasi.id_jenis_pengujian limit 1) as pengajuan,
						tbl_uji_sample.nama_bahan ,
						tbl_uji_parameter.kriteria_uji,
						tbl_uji_parameter.id as id_param, 
						tbl_uji_kalibrasi.created_at as tgl_order ,
						tbl_uji_kalibrasi.tgl_bayar  ,
						tbl_uji_kalibrasi.id_jenis_pengujian,  
						tbl_uji_kalibrasi.id_pengajuan,
						tbl_uji_sample.keterangan,
						tbl_uji_sample.ket_sample,
						tbl_uji_sample.tgl_generate_lhu
						")
						->join('tbl_uji_sample', 'tbl_uji_sample.id_pengajuan', '=', 'tbl_uji_kalibrasi.id_pengajuan')
						->join('tbl_laboratorium', 'tbl_laboratorium.id_lab', '=', 'tbl_uji_sample.id_lab')
						->join('tbl_uji_parameter', 'tbl_uji_parameter.id_sample', '=', 'tbl_uji_sample.id_sample')

						->where('tbl_uji_kalibrasi.id_satker', $idsatker);
					if ($based != "") {
						$pengajuanExcel->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
					}
					if ($jenisPengujian != "All") {
						$pengajuanExcel->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
					}
					$pengajuanExcels = $pengajuanExcel->get();

					$namaFile = "Laporan Penyelia Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
					$user = User::find(Auth::user()->id);
					$file = Excel::download(new LaporanPenyeliaRekap($user->name, $request->tgl1, $request->tgl2, $pengajuanExcels, "", array()), $namaFile);

					return $file;
				} else {
					$pengajuanExcel = DB::table('tbl_uji_kalibrasi')
						->selectRaw("
						tbl_uji_sample.kode_sample,
						tbl_laboratorium.nama_lab ,
						(select jns_pengujian  from tbl_jns_uji WHERE tbl_jns_uji.id_pengujian = tbl_uji_kalibrasi.id_jenis_pengujian limit 1) as pengajuan,
						tbl_uji_sample.nama_bahan ,
						tbl_uji_parameter.kriteria_uji,
						tbl_uji_parameter.id as id_param, 
						tbl_uji_kalibrasi.created_at as tgl_order ,
						tbl_uji_kalibrasi.tgl_bayar  ,
						tbl_uji_kalibrasi.id_jenis_pengujian,  
						tbl_uji_parameter.akreditasi  ,
						tbl_uji_parameter.subkon  ,
						tbl_uji_kalibrasi.id_pengajuan,
						tbl_uji_kalibrasi.no_berita_acara,
						tbl_uji_kalibrasi.spm,
						tbl_uji_sample.keterangan,
						tbl_uji_sample.ket_sample,
						tbl_uji_sample.tgl_generate_lhu
						")
						->join('tbl_uji_sample', 'tbl_uji_sample.id_pengajuan', '=', 'tbl_uji_kalibrasi.id_pengajuan')
						->join('tbl_laboratorium', 'tbl_laboratorium.id_lab', '=', 'tbl_uji_sample.id_lab')
						->join('tbl_uji_parameter', 'tbl_uji_parameter.id_sample', '=', 'tbl_uji_sample.id_sample')

						->where('tbl_uji_kalibrasi.id_satker', $idsatker);
					if ($based != "") {
						$pengajuanExcel->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
					}
					if ($jenisPengujian != "All") {
						$pengajuanExcel->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
					}
					$pengajuanExcels = $pengajuanExcel->get();

					$namaFile = "Laporan Analis Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
					$user = User::find(Auth::user()->id);
					$file = Excel::download(new LaporanPenyeliaDetail($user->name, $request->tgl1, $request->tgl2, $pengajuanExcels, "", array()), $namaFile);

					return $file;
				}
			}

			// dd($pengajuan);
			$view = view('dasboard/koorlab', ['pengajuan' => $pengajuan, 'based' => $based, 'tgl1' => $tgl1, 'tgl2' => $tgl2, 'jns_uji' => $jns_uji, 'jenisPengujian' => $jenisPengujian, 'list_orang' => $list_orang, 'listuser' => $listusers, 'list_lab' => $list_lab, 'listlab' => $listlabs]);
		} 
			// elseif ($akses == "kasielab") {

			// 	//dd('kasielab');

			// 	// $select = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi','tbl_uji_kalibrasi.ket_jns_pengujian as jenis_pengujian', 'tbl_inbox.created_at as start', 'tbl_inbox.updated_at as end', 'tbl_inbox.status as stat', 'tbl_approval.*');
			// 	$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi', 'tbl_uji_kalibrasi.ket_jns_pengujian as jenis_pengujian', 'tbl_inbox.created_at as start', 'tbl_inbox.status as stat', 'tbl_inbox.updated_at as end', 'tbl_approval.*', 'tbl_jns_uji.jns_pengujian');
			// 	$pengajuanf = DB::table('tbl_uji_kalibrasi')->select($select)
			// 		->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
			// 		->leftjoin("tbl_approval", function ($join) {
			// 			$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
			// 				->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
			// 		})
			// 		->where([['tbl_inbox.role', '=', $role_id],])
			// 		->where('tbl_uji_kalibrasi.id_satker', $idsatker)
			// 		->where('tbl_uji_kalibrasi.status', '>', 0);
			// 	// ->where('tbl_inbox.approval_by', $user_id);
			// 	if ($based != "") {
			// 		if ($based == "pengajuan") {
			// 			$pengajuanf->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			// 		}
			// 		if ($based == "mulai") {
			// 			$pengajuanf->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			// 		}
			// 	}
			// 	if ($jenisPengujian != "All") {
			// 		$pengajuanf->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
			// 	}
			// 	$pengajuanf->orderBy('tbl_inbox.id', 'DESC');
			// 	$pengajuanf->groupBy('tbl_uji_kalibrasi.id_pengajuan');
			// 	$pengajuan = $pengajuanf->get();

			// 	//return $pengajuan;
			// 	if ($request->has('export')) {
			// 		switch ($request->input('export')) {
			// 			case 'xls':
			// 				$namaFile = "Laporan Transaksi Pengujian Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
			// 				$user = User::find(Auth::user()->id);
			// 				$file = Excel::download(new LaporanTransaksiPengujian($user->name, $request->tgl1, $request->tgl2, $pengajuan, "koorlab", array()), $namaFile);

			// 				return $file;
			// 				break;
			// 			case 'pdf':
			// 				$user = User::find(Auth::user()->id);
			// 				$namaFile = "Laporan-Transaksi-Pengujian-Periode-" . $request->tgl1 . "-sd-" . $request->tgl2 . ".pdf";
			// 				$pdf = PDF::loadview('dasboard/pdf-kasielab', ['pengajuan' => $pengajuan, 'tgl' => date('d-m-Y'), 'periode' => $tgl1 . "  hingga  " . $tgl2, 'oleh' => $user->name]);
			// 				$pdf->setPaper('A4', 'landscape');
			// 				$pdf->setWarnings(false);
			// 				return $pdf->download($namaFile);
			// 				break;
			// 			default:
			// 				die('notfound');
			// 				break;
			// 		}
			// 	}
			// 	$view = view('dasboard/kasielab', ['pengajuan' => $pengajuan, 'based' => $based, 'tgl1' => $tgl1, 'tgl2' => $tgl2, 'jns_uji' => $jns_uji, 'jenisPengujian' => $jenisPengujian]);
			// } elseif ($akses == "kasieu") {

			// 	//dd('kasieu');
			// 	// $select = array('tbl_uji_kalibrasi.*', 'tbl_inbox.created_at as start', 'tbl_inbox.updated_at as end', 'tbl_inbox.status as stat', 'tbl_approval.*');
			// 	$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi', 'tbl_uji_kalibrasi.ket_jns_pengujian as jenis_pengujian', 'tbl_inbox.created_at as start', 'tbl_inbox.status as stat', 'tbl_inbox.updated_at as end', 'tbl_approval.*', 'tbl_jns_uji.jns_pengujian');
			// 	$pengajuanf = DB::table('tbl_uji_kalibrasi')->select($select)
			// 		->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
			// 		->leftjoin("tbl_approval", function ($join) {
			// 			$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
			// 				->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
			// 		})
			// 		->where([['tbl_inbox.role', '=', $role_id],])
			// 		->where('tbl_uji_kalibrasi.id_satker', $idsatker)
			// 		->where('tbl_uji_kalibrasi.status', '>', 0);
			// 	// ->where('tbl_inbox.approval_by', $user_id);
			// 	if ($based != "") {
			// 		if ($based == "pengajuan") {
			// 			$pengajuanf->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			// 		}
			// 		if ($based == "mulai") {
			// 			$pengajuanf->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			// 		}
			// 	}
			// 	if ($jenisPengujian != "All") {
			// 		$pengajuanf->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
			// 	}
			// 	$pengajuanf->orderBy('tbl_inbox.id', 'DESC');
			// 	$pengajuanf->groupBy('tbl_uji_kalibrasi.id_pengajuan');
			// 	$pengajuan = $pengajuanf->get();

			// 	if ($request->has('export')) {
			// 		switch ($request->input('export')) {
			// 			case 'xls':
			// 				$namaFile = "Laporan Transaksi Pengujian Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
			// 				$user = User::find(Auth::user()->id);
			// 				$file = Excel::download(new LaporanTransaksiPengujian($user->name, $request->tgl1, $request->tgl2, $pengajuan, "koorlab", array()), $namaFile);

			// 				return $file;
			// 				break;
			// 			case 'pdf':
			// 				$user = User::find(Auth::user()->id);
			// 				$namaFile = "Laporan-Transaksi-Pengujian-Periode-" . $request->tgl1 . "-sd-" . $request->tgl2 . ".pdf";
			// 				$pdf = PDF::loadview('dasboard/pdf-koorlab', ['pengajuan' => $pengajuan, 'tgl' => date('d-m-Y'), 'periode' => $tgl1 . "  hingga  " . $tgl2, 'oleh' => $user->name]);
			// 				$pdf->setPaper('A4', 'landscape');
			// 				$pdf->setWarnings(false);
			// 				return $pdf->download($namaFile);
			// 				break;
			// 			default:
			// 				die('notfound');
			// 				break;
			// 		}
			// 	}
			// 	$view = view('dasboard/koorlab', ['pengajuan' => $pengajuan, 'based' => $based, 'tgl1' => $tgl1, 'tgl2' => $tgl2, 'jns_uji' => $jns_uji, 'jenisPengujian' => $jenisPengujian]);
			// } elseif ($akses == "mantek") {

			// 	//$select = array('tbl_uji_kalibrasi.*', 'tbl_inbox.created_at as start','tbl_inbox.status as stat','tbl_inbox.updated_at as end','tbl_approval.*');
			// 	$select = array('tbl_uji_kalibrasi.*', 'tbl_inbox.created_at as start', 'tbl_inbox.updated_at as end', 'tbl_inbox.status as stat', 'tbl_approval.*');
			// 	$pengajuanf = DB::table('tbl_uji_kalibrasi')->select($select)
			// 		->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
			// 		->leftjoin("tbl_approval", function ($join) {
			// 			$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
			// 				->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
			// 		})
			// 		->where([['tbl_inbox.role', '=', $role_id],])
			// 		->where('tbl_uji_kalibrasi.id_satker', $idsatker)
			// 		->where('tbl_uji_kalibrasi.status', '>', 0);
			// 	if ($based != "") {
			// 		if ($based == "pengajuan") {
			// 			$pengajuanf->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			// 		}
			// 		if ($based == "mulai") {
			// 			$pengajuanf->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			// 		}
			// 	}
			// 	if ($jenisPengujian != "All") {
			// 		$pengajuanf->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
			// 	}
			// 	$pengajuanf->orderBy('tbl_inbox.id', 'DESC');
			// 	$pengajuanf->groupBy('tbl_uji_kalibrasi.id_pengajuan');
			// 	$pengajuan = $pengajuanf->get();
			// 	//$view = "dasboard/mantek";
			// 	if ($request->has('export')) {
			// 		switch ($request->input('export')) {
			// 			case 'xls':
			// 				$namaFile = "Laporan Transaksi Pengujian Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
			// 				$user = User::find(Auth::user()->id);
			// 				$file = Excel::download(new LaporanTransaksiPengujian($user->name, $request->tgl1, $request->tgl2, $pengajuan, "koorlab", array()), $namaFile);

			// 				return $file;
			// 				break;
			// 			case 'pdf':
			// 				$user = User::find(Auth::user()->id);
			// 				$namaFile = "Laporan-Transaksi-Pengujian-Periode-" . $request->tgl1 . "-sd-" . $request->tgl2 . ".pdf";
			// 				$pdf = PDF::loadview('dasboard/pdf-mantek', ['pengajuan' => $pengajuan, 'tgl' => date('d-m-Y'), 'periode' => $tgl1 . "  hingga  " . $tgl2, 'oleh' => $user->name]);
			// 				$pdf->setPaper('A4', 'landscape');
			// 				$pdf->setWarnings(false);
			// 				return $pdf->download($namaFile);
			// 				break;
			// 			default:
			// 				die('notfound');
			// 				break;
			// 		}
			// 	}
			// 	$view = view('dasboard/mantek', ['pengajuan' => $pengajuan, 'based' => $based, 'tgl1' => $tgl1, 'tgl2' => $tgl2, 'jns_uji' => $jns_uji, 'jenisPengujian' => $jenisPengujian]);
			// } 
		elseif (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Bendahara') {			


			if ($request->has('export')) {
				if ($request->input('export') == 'xls' || $request->input('export') == 'pdf') {
					

					//return $pengajuan;

					switch ($request->input('export')) {
						case 'xls':
							// dd('01');
							$pengajuanExcel = DB::table('tbl_uji_kalibrasi')
								->selectRaw("
									DISTINCT 
									tbl_uji_kalibrasi.no_berita_acara, 
									tbl_uji_kalibrasi.nama_kontak_pengusul,
									tbl_jns_uji.jns_pengujian,
									tbl_type_bayar.nama_bayar,  
									tbl_uji_kalibrasi.no_billing,
									tbl_uji_kalibrasi.lunas,
									tbl_uji_kalibrasi.ntpn,
									tbl_uji_kalibrasi.ntb,																		
									tbl_uji_kalibrasi.created_at,
									tbl_uji_kalibrasi.tgl_bayar,
									tbl_uji_kalibrasi.total_bayar,
									tbl_uji_kalibrasi.diskon,
									tbl_uji_kalibrasi.id_pengajuan,
									tbl_uji_kalibrasi.generate_billing,
									tbl_billing.tgl_jam_billing,
									tbl_billing.tgl_jam_expired_billing,
									case when tbl_uji_kalibrasi.`type`  = '01' then 'Industri'
										when tbl_uji_kalibrasi.`type` = '02' then 'Pemerintah'
										when tbl_uji_kalibrasi.`type`  = '03' then 'WNI/Perorangan'
										when tbl_uji_kalibrasi.`type`  = '04' then 'Mahasiswa'
									else 'Lain-lain' end as tipe,
									(SELECT GROUP_CONCAT(tbl_uji_sample.kode_lhu SEPARATOR ', ') 
										FROM tbl_uji_sample 
										WHERE tbl_uji_sample.id_pengajuan = tbl_uji_kalibrasi.id_pengajuan) as kode_lhu,
									(SELECT created_at FROM tbl_survey_answer 
										WHERE tbl_survey_answer.id_pengajuan = tbl_uji_kalibrasi.id_pengajuan 
										ORDER BY created_at DESC LIMIT 1) as tgl_survey,
									CASE WHEN tbl_uji_kalibrasi.file_lhu = 'TTE' 
										THEN tbl_uji_kalibrasi.tgl_upload_lhu
										ELSE (SELECT GROUP_CONCAT(tbl_tte.tgl_tte SEPARATOR ', ')
											FROM tbl_tte 
											LEFT JOIN tbl_uji_sample ON tbl_uji_sample.kode_sample = tbl_tte.kode_sample
											WHERE tbl_tte.no_order = tbl_uji_kalibrasi.no_berita_acara
											AND tbl_tte.status = 'Berhasil') 
									END as tgl_tte,
									(SELECT users.name FROM users WHERE users.id = tbl_uji_kalibrasi.created_by LIMIT 1) as name
												
								")
								->leftJoin('tbl_type_bayar', 'tbl_type_bayar.kode_bayar', '=', 'tbl_uji_kalibrasi.type_bayar')
								->leftJoin('tbl_jns_uji', 'tbl_jns_uji.kode_uji', '=', 'tbl_uji_kalibrasi.kode_uji')
								->leftJoin(DB::raw('(SELECT id_pengajuan, MAX(kode_billing) AS kode_billing, MAX(tgl_jam_billing) AS tgl_jam_billing, MAX(tgl_jam_expired_billing) AS tgl_jam_expired_billing FROM tbl_billing GROUP BY id_pengajuan) AS tbl_billing'), 'tbl_billing.id_pengajuan', '=', 'tbl_uji_kalibrasi.id_pengajuan')
								// ->leftJoin('tbl_uji_sample', 'tbl_uji_sample.id_pengajuan', '=', 'tbl_uji_kalibrasi.id_pengajuan')
								->leftJoin('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
								->leftjoin("tbl_approval", function ($join) {
									$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
										->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
								})
								->where('tbl_uji_kalibrasi.id_satker', $idsatker)
								->where([['tbl_inbox.role', '=', $role_id],])
								->where('tbl_uji_kalibrasi.status', '>', 0);
							if ($based != "") {
								$pengajuanExcel->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
							}
							if ($jenisPengujian != "All") {
								$pengajuanExcel->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
							}
							if ($listuser != "All") {
								$pengajuanExcel->where('tbl_inbox.approval_by', $listuser);
							}
							$pengajuanExcels = $pengajuanExcel->get();

							$namaFile = "Laporan Transaksi Pengujian Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
							$user = User::find(Auth::user()->id);
							$file = Excel::download(new LaporanTransaksiPengujianBendahara($user->name, $request->tgl1, $request->tgl2, $pengajuanExcels, "", array()), $namaFile);

							return $file;
							break;
						case 'pdf':
							$user = User::find(Auth::user()->id);
							$namaFile = "Laporan-Transaksi-Pengujian-Periode-" . $request->tgl1 . "-sd-" . $request->tgl2 . ".pdf";
							$pdf = PDF::loadview('dasboard/pdf-Bendaara', ['pengajuan' => $pengajuan, 'tgl' => date('d-m-Y'), 'periode' => $tgl1 . "  hingga  " . $tgl2, 'oleh' => $user->name]);
							$pdf->setPaper('A4', 'landscape');
							$pdf->setWarnings(false);
							return $pdf->download($namaFile);
							break;
						default:
							die('notfound');
							break;
					}
				} elseif ($request->input('export') == 'laporan_billing') {
					$pengajuanExcel = DB::table('tbl_uji_kalibrasi')
						->selectRaw("
							tbl_uji_kalibrasi.no_berita_acara, tbl_uji_kalibrasi.nama_kontak_pengusul, tbl_uji_kalibrasi.total_bayar,
							(select nama_bayar from tbl_type_bayar where tbl_type_bayar.kode_bayar = tbl_uji_kalibrasi.type_bayar limit 1) as type_bayar,
							(select jns_pengujian  from tbl_jns_uji WHERE tbl_jns_uji.id_pengujian = tbl_uji_kalibrasi.id_jenis_pengujian limit 1) as pengajuan,
							case when (select id from tbl_billing WHERE tbl_billing.kode_billing = tbl_uji_kalibrasi.no_billing limit 1) is null then 'manual'
							ELSE 'simponi' end as total_bayar_billing,
							(SELECT GROUP_CONCAT(tbl_uji_sample.kode_lhu SEPARATOR ', ') 
								FROM tbl_uji_sample 
								WHERE tbl_uji_sample.id_pengajuan = tbl_uji_kalibrasi.id_pengajuan) as kode_lhu,
							(SELECT created_at FROM tbl_survey_answer 
								WHERE tbl_survey_answer.id_pengajuan = tbl_uji_kalibrasi.id_pengajuan 
								ORDER BY created_at DESC LIMIT 1) as tgl_survey,
							CASE WHEN tbl_uji_kalibrasi.file_lhu = 'TTE' 
								THEN tbl_uji_kalibrasi.tgl_upload_lhu
								ELSE (SELECT GROUP_CONCAT(tbl_tte.tgl_tte SEPARATOR ', ')
									FROM tbl_tte 
									LEFT JOIN tbl_uji_sample ON tbl_uji_sample.kode_sample = tbl_tte.kode_sample
									WHERE tbl_tte.no_order = tbl_uji_kalibrasi.no_berita_acara
									AND tbl_tte.status = 'Berhasil') 
							END as tgl_tte
						")
						->where('tbl_uji_kalibrasi.id_satker', $idsatker);
					if ($based != "") {
						$pengajuanExcel->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
					}
					if ($jenisPengujian != "All") {
						$pengajuanExcel->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
					}
					$pengajuanExcels = $pengajuanExcel->get();

					$namaFile = "Laporan Bendahara Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
					$user = User::find(Auth::user()->id);
					$file = Excel::download(new LaporanBilling($user->name, $request->tgl1, $request->tgl2, $pengajuanExcels, "", array()), $namaFile);

					return $file;
				} else {
					$pengajuanExcel = DB::table('tbl_uji_kalibrasi')
						->selectRaw("
							tbl_uji_kalibrasi.id_pengajuan,tbl_uji_kalibrasi.no_berita_acara, tbl_uji_kalibrasi.nama_kontak_pengusul, 
							case when tbl_uji_kalibrasi.`type`  = '01' then 'Industri'
										when tbl_uji_kalibrasi.`type` = '02' then 'Pemerintah'
										when tbl_uji_kalibrasi.`type`  = '03' then 'WNI/Perorangan'
										when tbl_uji_kalibrasi.`type`  = '04' then 'Mahasiswa'
										else 'Lain-lain' end as jenis_pelanggan,
							(select nama_bayar from tbl_type_bayar where tbl_type_bayar.kode_bayar = tbl_uji_kalibrasi.type_bayar limit 1) as type_bayar,
							tbl_uji_kalibrasi.no_billing,
							(select jns_pengujian  from tbl_jns_uji WHERE tbl_jns_uji.id_pengujian = tbl_uji_kalibrasi.id_jenis_pengujian limit 1) as pengajuan,
							(select tgl_jam_billing from tbl_billing WHERE tbl_billing.kode_billing = tbl_uji_kalibrasi.no_billing limit 1) as tgl_billing,
							(select tgl_jam_expired_billing from tbl_billing WHERE tbl_billing.kode_billing = tbl_uji_kalibrasi.no_billing limit 1) as tgl_billing_exp,
							case when tbl_uji_kalibrasi.lunas = 1 then 'Lunas' ELSE 'Belum Dibayar' end as status,
							tbl_uji_kalibrasi.ntpn ,tbl_uji_kalibrasi.ntb ,tbl_uji_kalibrasi.created_at as tgl_pengajuan,tbl_uji_kalibrasi.tgl_bayar,tbl_uji_kalibrasi.total_bayar,
							(SELECT GROUP_CONCAT(tbl_uji_sample.kode_lhu SEPARATOR ', ') 
								FROM tbl_uji_sample 
								WHERE tbl_uji_sample.id_pengajuan = tbl_uji_kalibrasi.id_pengajuan) as kode_lhu,
							(SELECT created_at FROM tbl_survey_answer 
								WHERE tbl_survey_answer.id_pengajuan = tbl_uji_kalibrasi.id_pengajuan 
								ORDER BY created_at DESC LIMIT 1) as tgl_survey,
							CASE WHEN tbl_uji_kalibrasi.file_lhu = 'TTE' 
								THEN tbl_uji_kalibrasi.tgl_upload_lhu
								ELSE (SELECT GROUP_CONCAT(tbl_tte.tgl_tte SEPARATOR ', ')
									FROM tbl_tte 
									LEFT JOIN tbl_uji_sample ON tbl_uji_sample.kode_sample = tbl_tte.kode_sample
									WHERE tbl_tte.no_order = tbl_uji_kalibrasi.no_berita_acara
									AND tbl_tte.status = 'Berhasil') 
							END as tgl_tte
						")
						->where('tbl_uji_kalibrasi.id_satker', $idsatker);
					if ($based != "") {
						$pengajuanExcel->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
					}
					if ($jenisPengujian != "All") {
						$pengajuanExcel->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
					}
					$pengajuanExcels = $pengajuanExcel->get();

					$namaFile = "Laporan Bendahara Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
					$user = User::find(Auth::user()->id);
					$file = Excel::download(new LaporanBendaharaRekap($user->name, $request->tgl1, $request->tgl2, $pengajuanExcels, "", array()), $namaFile);

					return $file;
				}
			}else{
				$select = array(
					'tbl_uji_kalibrasi.*',
					'tbl_uji_kalibrasi.created_at as created_at_kalibrasi',
					'tbl_uji_kalibrasi.ket_jns_pengujian as jenis_pengujian',
					'tbl_inbox.created_at as start',
					'tbl_inbox.updated_at as end',
					'tbl_inbox.status as stat',
					'tbl_inbox.approval_by',
					'tbl_approval.*',
					'tbl_jns_uji.jns_pengujian',
					'tbl_grk.start_date_deskreview',
					'tbl_grk.end_date_deskreview',
					'tbl_grk.start_date_revision',
					'tbl_grk.end_date_revision',
				);
				// $select = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi','tbl_uji_kalibrasi.ket_jns_pengujian as jenis_pengujian', 'tbl_inbox.created_at as start', 'tbl_inbox.status as stat', 'tbl_inbox.updated_at as end',  'tbl_jns_uji.jns_pengujian');
				$pengajuanf = DB::table('tbl_uji_kalibrasi')
					->select($select)
					// ->selectRaw('
					// 	(SELECT SUM(tbl_uji_parameter.tarif_kriteria_uji) 
					// 		FROM tbl_uji_sample 
					// 		JOIN tbl_uji_parameter ON tbl_uji_sample.id_sample = tbl_uji_parameter.id_sample 
					// 		WHERE tbl_uji_sample.id_pengajuan = tbl_uji_kalibrasi.id_pengajuan 
					// 	limit 1) as total_tarif'
					// )
					->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
					->join('tbl_jns_uji', 'tbl_uji_kalibrasi.id_jenis_pengujian', '=', 'tbl_jns_uji.id_pengujian')
					->leftjoin("tbl_approval", function ($join) {
						$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
							->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
					})
					->leftjoin("tbl_grk", function ($join) {
						$join->on("tbl_grk.tbl_uji_kalibrasi_id", "=", "tbl_uji_kalibrasi.id_pengajuan");
					})
					->where([['tbl_inbox.role', '=', $role_id],])
					->where('tbl_uji_kalibrasi.id_satker', $idsatker)
					->where('tbl_uji_kalibrasi.status', '>', 0);
				// ->where('tbl_inbox.approval_by', $user_id);
				if ($based != "") {
					if ($based == "pengajuan") {
						$pengajuanf->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
					}
					if ($based == "mulai") {
						$pengajuanf->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
					}
				}
				if ($jenisPengujian != "All") {
					$pengajuanf->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
				}
	
				if ($listuser != "All") {
					$pengajuanf->where('tbl_inbox.approval_by', $listuser);
				}
				$pengajuanf->groupBy('tbl_uji_kalibrasi.id_pengajuan');
				$pengajuanf->orderBy('tbl_uji_kalibrasi.id_pengajuan', 'desc');
				$pengajuan = $pengajuanf->get()
					->map(function ($item) {
						if ($item->jns_pengujian == 'Verifikasi TKDN' && $item->next_urutan == 11) {
							$dateDiff = Carbon::parse($item->start_date_deskreview)->diffInDays($item->end_date_deskreview);
							$item->waktu = (int) $dateDiff * 24;
						} else if ($item->jns_pengujian == 'Verifikasi TKDN' && $item->next_urutan == 12) {
							$dateDiff = Carbon::parse($item->start_date_revision)->diffInDays($item->end_date_revision);
							$item->waktu = (int) $dateDiff * 24;
						}
						return $item;
					});
				//$view = "dasboard/Bendaara";
				$view = view('dasboard/Bendaara', ['pengajuan' => $pengajuan, 'based' => $based, 'tgl1' => $tgl1, 'tgl2' => $tgl2, 'jns_uji' => $jns_uji, 'jenisPengujian' => $jenisPengujian, 'list_orang' => $list_orang, 'listuser' => $listusers]);
			}
		} else {
			//ini untuk admin nasional#
			//dd('01');

			$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.ket_jns_pengujian as jenis_pengujian', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi', 'tbl_approval.*', 'tbl_jns_uji.jns_pengujian');
			$pengajuanf = DB::table('tbl_uji_kalibrasi')->select($select)
				//->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
				->join('tbl_jns_uji', 'tbl_uji_kalibrasi.id_jenis_pengujian', '=', 'tbl_jns_uji.id_pengujian')
				->leftjoin("tbl_approval", function ($join) {
					$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
						->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
				})
				//->where([['tbl_inbox.role', '=', $role_id],])
				//->where('tbl_uji_kalibrasi.id_satker', $idsatker)
				->where('tbl_uji_kalibrasi.status', '>', 0);

			if ($based != "") {
				if ($based == "pengajuan") {
					$pengajuanf->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				}
				if ($based == "mulai") {
					$pengajuanf->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				}
			}
			if ($jenisPengujian != "All") {
				$pengajuanf->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
			}
			//$pengajuanf->orderBy('tbl_inbox.id', 'DESC');
			$pengajuanf->groupBy('tbl_uji_kalibrasi.id_pengajuan');
			$pengajuan = $pengajuanf->get();

			$select2 = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi', 'tbl_jns_uji.jns_pengujian');
			$pengajuan2 = DB::table('tbl_uji_kalibrasi')->select($select2)
				->join('tbl_jns_uji', 'tbl_uji_kalibrasi.id_jenis_pengujian', '=', 'tbl_jns_uji.id_pengujian')
				//->where('tbl_uji_kalibrasi.created_pic', $user_id)
				->where('tbl_uji_kalibrasi.status', 0)
				->get();

			//return $pengajuan;

			if ($request->has('export')) {
				switch ($request->input('export')) {
					case 'xls':
						$namaFile = "Laporan Transaksi Pengujian Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
						$user = User::find(Auth::user()->id);
						$file = Excel::download(new LaporanTransaksiPengujian($user->name, $request->tgl1, $request->tgl2, $pengajuan, "kasiu", array()), $namaFile);

						return $file;
						break;
					case 'pdf':
						$user = User::find(Auth::user()->id);
						$namaFile = "Laporan-Transaksi-Pengujian-Periode-" . $request->tgl1 . "-sd-" . $request->tgl2 . ".pdf";
						$pdf = PDF::loadview('dasboard/pdf-Balai', ['pengajuan' => $pengajuan, 'tgl' => date('d-m-Y'), 'periode' => $tgl1 . "  hingga  " . $tgl2, 'oleh' => $user->name]);
						$pdf->setPaper('A4', 'landscape');
						$pdf->setWarnings(false);
						return $pdf->download($namaFile);
						break;
					default:
						die('notfound');
						break;
				}
			}
			//dd('01');
			$view = view('dasboard/AD', ['pengajuan' => $pengajuan, 'draf' => $pengajuan2, 'based' => $based, 'tgl1' => $tgl1, 'tgl2' => $tgl2, 'jns_uji' => $jns_uji, 'jenisPengujian' => $jenisPengujian]);
			;
		}
		return $view;
	}

	function dash_admin($based, $tgl1, $tgl2, $jenisPengujian, $idsatker)
	{
		$data['data'] = [];
		$data['data'] = array_merge($data['data'], $this->getDataRequestDashboardTotal($based, $tgl1, $tgl2, $jenisPengujian, $idsatker));
		$data['data'] = array_merge($data['data'], $this->getDataRequestDashboardTotalSelesai($based, $tgl1, $tgl2, $jenisPengujian, $idsatker));
		$data['data'] = array_merge($data['data'], $this->getDataRequestDashboardTotalSertifikatSelesai($based, $tgl1, $tgl2, $jenisPengujian, $idsatker));
		$data['data'] = array_merge($data['data'], $this->getDataRequestDashboardTotalBelumSelesai($based, $tgl1, $tgl2, $jenisPengujian, $idsatker));
		$data['data'] = array_merge($data['data'], $this->getDataRequestDashboardTotalSertifikatBelumSelesai($based, $tgl1, $tgl2, $jenisPengujian, $idsatker));
		$data['data'] = array_merge($data['data'], $this->getDataRequestDashboardTotalSample($based, $tgl1, $tgl2, $jenisPengujian, $idsatker));

		return $data;
	}

	function dash_api_admin($based, $tgl1, $tgl2, $jenisPengujian, $idsatker, $jenis_insert)
	{
		$data['data'] = [];
		$data['data'] = array_merge($data['data'], $this->getDataRequestDashboardAPITotal($based, $tgl1, $tgl2, $jenisPengujian, $idsatker, $jenis_insert));
		$data['data'] = array_merge($data['data'], $this->getDataRequestDashboardAPITotalSample($based, $tgl1, $tgl2, $jenisPengujian, $idsatker, $jenis_insert));

		return $data;
	}

	public function depan_admin2(Request $request)
	{
	}
	public function depan_admin(Request $request)
	{
		set_time_limit(0);
		$level = Session::get('_LEVEL_NAME');
		$user_id = Auth::user()->id;
		$akses = Session::get('_AKSES');
		$role_id = Session::get('_ROLEID');
		$idsatker = Session::get('_ID_SATKER');
		$kode = base64_encode($idsatker);
		$tahun = date('Y');

		$satker = DB::table('tbl_satuankerja')->whereNull('deleted_at')->get();

		$jenis_insert = $request->input('jenis_insert');

		$jenisPengujian = "All";
		if ($request->has('jenisPengujian')) {
			$jenisPengujian = $request->input('jenisPengujian');
			session(['idx-jenis' => $jenisPengujian]); //save to session
		} else {
			//load from session
			if ($request->session()->has('idx-jenis')) {
				$jenisPengujian = $request->session()->get('idx-jenis', 'All');
			}
		}

		$based = "order";
		if ($request->has('based')) {
			$based = $request->input('based');
			session(['rpt1-based' => $based]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-based')) {
				$based = $request->session()->get('rpt1-based', 'order');
			}
		}

		if ($request->has('idsatker')) {
			$idsatker = $request->input('idsatker');
			session(['idsatker' => $idsatker]); //save to session
		} else {
			//load from session
			if ($request->session()->has('idsatker')) {
				$idsatker = $request->session()->get('idsatker', 'All');
			}
		}
		//dd($idsatker);
		$tgl1 = date('01-m-Y'); //awal bulan
		if ($request->has('tgl1')) {
			$tgl1 = $request->input('tgl1');
			session(['rpt1-tgl1' => $tgl1]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-tgl1')) {
				$tgl1 = $request->session()->get('rpt1-tgl1', date('01-m-Y'));
			}
		}

		$tgl2 = date('t-m-Y');  //akhir bulan
		if ($request->has('tgl2')) {
			$tgl2 = $request->input('tgl2');
			session(['rpt1-tgl2' => $tgl2]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-tgl2')) {
				$tgl2 = $request->session()->get('rpt1-tgl2', date('t-m-Y'));
			}
		}

		$jns_uji = DB::table('tbl_jns_uji')
			->select('kode_uji', 'jns_pengujian')
			->whereExists(function ($query) {
				$query->select(DB::raw(1))
					->from('tbl_uji_kalibrasi')
					->whereRaw('tbl_uji_kalibrasi.kode_uji = tbl_jns_uji.kode_uji');
				//->where('tbl_uji_kalibrasi.created_by',Auth::user()->id);
			})
			->groupBy('kode_uji', 'jns_pengujian')
			->where('deleted_at', null)
			->get();

		if ($jenis_insert == 'transaksi') {

			$pengajuanf = DB::table('tbl_uji_kalibrasi')
						->select([
							'tbl_uji_kalibrasi.no_berita_acara',
							'tbl_uji_kalibrasi.id_pengajuan',
							'tbl_uji_kalibrasi.nama_kontak_pengusul',
							'tbl_uji_kalibrasi.merek_sample',
							'tbl_uji_kalibrasi.uraian_pengujian',
							'tbl_uji_kalibrasi.ket_pengujian',
							'tbl_uji_kalibrasi.total_bayar',
							'tbl_satuankerja.id_satker',
							'tbl_satuankerja.nama_satker',
							'tbl_jns_uji.jns_pengujian',
							'tbl_uji_kalibrasi.created_at as created_at_kalibrasi',
							'tbl_jenis_pelanggan.nama_jp',
							'tbl_approval.aktivitas',
							'tbl_approval.waktu',
							'tbl_inbox.created_at as start',
							'tbl_inbox.updated_at as end',
							'tbl_inbox.status as stat',
							DB::raw('(SELECT ti.created_at 
									FROM tbl_inbox ti 
									WHERE ti.id_pengajuan = tbl_uji_kalibrasi.id_pengajuan 
										AND ti.urutan = 1 
									LIMIT 1) as start_order'),
							DB::raw('(SELECT ti.updated_at 
									FROM tbl_inbox ti 
									WHERE ti.id_pengajuan = tbl_uji_kalibrasi.id_pengajuan 
									ORDER BY ti.urutan DESC
									LIMIT 1) as last_order'),
						])
						->leftJoin('tbl_jns_uji', 'tbl_uji_kalibrasi.kode_uji', '=', 'tbl_jns_uji.kode_uji')
						->leftJoin('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'tbl_uji_kalibrasi.id_satker')
						->leftJoin('tbl_jenis_pelanggan', 'tbl_jenis_pelanggan.kode_jp', '=', 'tbl_uji_kalibrasi.type')
						->leftJoin('tbl_approval', function ($join) {
							$join->on('tbl_approval.id_jns_uji', '=', 'tbl_uji_kalibrasi.id_jenis_pengujian')
								->on('tbl_approval.urutan', '=', 'tbl_uji_kalibrasi.next_urutan');
						})
						->leftJoin('tbl_inbox', function ($join) {
							$join->on('tbl_inbox.id_pengajuan', '=', 'tbl_uji_kalibrasi.id_pengajuan')
								->on('tbl_inbox.urutan', '=', 'tbl_uji_kalibrasi.next_urutan');
						});

			// builder lain
			$pnbp      = DB::table('tbl_uji_kalibrasi')->select(DB::raw('SUM(total_bayar) as count'))->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'tbl_uji_kalibrasi.id_satker');
			$pelanggan = DB::table('tbl_uji_kalibrasi')->select(DB::raw('COUNT(DISTINCT id_kontak_pengusul) as count'));
			$pelanggan1= DB::table('tbl_uji_kalibrasi')->select(DB::raw('COUNT(DISTINCT id_kontak_pengusul) as count'));
			$order     = DB::table('tbl_uji_kalibrasi')->select(DB::raw('COUNT(id_pengajuan) as count'))->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'tbl_uji_kalibrasi.id_satker');
			$sample    = DB::table('tbl_uji_kalibrasi')->select(DB::raw('COUNT(id_sample) as count'))->join('tbl_uji_sample', 'tbl_uji_sample.id_pengajuan', '=', 'tbl_uji_kalibrasi.id_pengajuan')->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'tbl_uji_sample.sample_satker');
			$target    = DB::table('tbl_jns_uji')->select(DB::raw('SUM(tbl_jns_uji_target.target) as count'))->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', '=', 'tbl_jns_uji.id_pengujian')->where('tbl_jns_uji_target.tahun', $tahun);
			$hasil     = DB::table('tbl_uji_kalibrasi')->select(DB::raw('SUM(total_bayar) as count'))->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'tbl_uji_kalibrasi.id_satker');

			// filter satker
			if ($idsatker != 'All') {
				$pengajuanf->where('tbl_uji_kalibrasi.id_satker', $idsatker);
				$pnbp->where('tbl_uji_kalibrasi.id_satker', $idsatker);
				$pelanggan->where('tbl_uji_kalibrasi.id_satker', $idsatker);
				$pelanggan1->where('tbl_uji_kalibrasi.id_satker', $idsatker);
				$order->where('tbl_uji_kalibrasi.id_satker', $idsatker);
				$sample->where('tbl_uji_sample.sample_satker', $idsatker);
				$target->where('tbl_jns_uji.id_satker', $idsatker);
				$hasil->where('tbl_uji_kalibrasi.id_satker', $idsatker);
			}

			// filter jenis pengujian
			if ($jenisPengujian != 'All') {
				$pengajuanf->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
				$pnbp->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
				$pelanggan->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
				$pelanggan1->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
				$order->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
				$sample->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
				$target->where('tbl_jns_uji.kode_uji', $jenisPengujian);
				$hasil->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
			}

			// filter based (order / selesai)
			if ($based != "") {
				$col = $based == "order" ? "tbl_uji_kalibrasi.created_at" : "tgl_pengujian";
				$range = [Carbon::parse($tgl1)->startOfDay(), Carbon::parse($tgl2)->endOfDay()];

				foreach ([$pengajuanf, $pnbp, $pelanggan, $pelanggan1, $order, $sample, $hasil] as $qb) {
					$qb->whereBetween($col, $range);
				}
			}

			// final eksekusi
			$pengajuan = $pengajuanf->whereNotIn('tbl_uji_kalibrasi.status', [0,2])->groupBy('tbl_uji_kalibrasi.id_pengajuan')->get();
			$pengajuanspm = $pengajuanf->pluck('id_pengajuan')->toArray();
			$pnbp      = ($pnbp->whereNotIn('tbl_uji_kalibrasi.status', [0,2])->value('count')) ?? 0;
			$pelanggan = ($pelanggan->whereNotIn('tbl_uji_kalibrasi.status', [0,2])->value('count')) ?? 0;
			$pelanggan1= ($pelanggan1->whereNotIn('tbl_uji_kalibrasi.status', [0,2])->value('count')) ?? 0;
			$pelanggan2= $pelanggan - $pelanggan1;
			$order     = ($order->whereNotIn('tbl_uji_kalibrasi.status', [0,2])->value('count')) ?? 0;
			$sample    = ($sample->whereNotIn('tbl_uji_kalibrasi.status', [0,2])->value('count')) ?? 0;
			$target    = ($target->value('count')) ?? 0;
			$hasil     = ($hasil->whereNotIn('tbl_uji_kalibrasi.status', [0,2])->value('count')) ?? 0;
			$dash = $this->dash_admin($based, $tgl1, $tgl2, $jenisPengujian, $idsatker);
			
		} elseif ($jenis_insert == 'api' || $jenis_insert == 'upload' || $jenis_insert == 'semuanon') {

			if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai' || substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' || substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI' || substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Manajer Lembaga') {
				$select = array('rpt_uji_kalibrasi.*', 'tbl_satuankerja.*');
				//$join = 'tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker';

				$pengajuanf = DB::table('rpt_uji_kalibrasi')
					->select($select)
					->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
					->where('rpt_uji_kalibrasi.id_satker', $idsatker);
					// ->where('rpt_uji_kalibrasi.kode_uji', '01');

				$pnbp = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker);
					// ->where('rpt_uji_kalibrasi.kode_uji', '01');

				$target = DB::table('tbl_jns_uji')
					->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
					->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
					->where('tbl_jns_uji.id_satker', $idsatker);
					// ->where('tbl_jns_uji.kode_uji', '01');

				$hasil = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker);
					// ->where('rpt_uji_kalibrasi.kode_uji', '01');

				//dd($target);	

				$pelanggan = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('rpt_uji_kalibrasi.id_satker', $idsatker);
					// ->where('kode_uji', '01');

				$pelanggan1 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')");
					// ->where('kode_uji', '01');

				$pelanggan2 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')");
					// ->where('kode_uji', '01');

				$order = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(id_pengajuan) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker);
					// ->where('rpt_uji_kalibrasi.kode_uji', '01');

				$sample = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(jml_sample) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker);
					// ->where('rpt_uji_kalibrasi.kode_uji', '01');



			} else {

				//	dd('01');
				$select = array('rpt_uji_kalibrasi.*', 'tbl_satuankerja.*');
				//	$join = 'tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker';

				if ($idsatker == 'All') {
					// dd($idsatker);				 
					$pengajuanf = DB::table('rpt_uji_kalibrasi')
						->select($select)
						->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker");

					$pnbp = DB::table('rpt_uji_kalibrasi')
						->select(DB::raw('SUM(total_bayar) as count'))
						->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker');

					$pelanggan = DB::table('rpt_uji_kalibrasi')
						->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
						->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker');

					$pelanggan1 = DB::table('rpt_uji_kalibrasi')
						->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
						->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
						->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')");

					$pelanggan2 = DB::table('rpt_uji_kalibrasi')
						->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
						->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
						->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')");

					$order = DB::table('rpt_uji_kalibrasi')
						->select(DB::raw('count(id_pengajuan) as count'))
						->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker');

					$sample = DB::table('rpt_uji_kalibrasi')
						->select(DB::raw('sum(jml_sample) as count'))
						->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker');

					$target = DB::table('tbl_jns_uji')
						->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
						->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian');

					$hasil = DB::table('rpt_uji_kalibrasi')
						->select(DB::raw('sum(total_bayar) as count'))
						->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker');

				} else {
					$pengajuanf = DB::table('rpt_uji_kalibrasi')
						->select($select)
						->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
						->where('rpt_uji_kalibrasi.id_satker', $idsatker);

					$pnbp = DB::table('rpt_uji_kalibrasi')
						->select(DB::raw('sum(total_bayar) as count'))
						->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
						->where('rpt_uji_kalibrasi.id_satker', $idsatker);

					$pelanggan = DB::table('rpt_uji_kalibrasi')
						->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
						->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
						->where('rpt_uji_kalibrasi.id_satker', $idsatker);

					$pelanggan1 = DB::table('rpt_uji_kalibrasi')
						->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
						->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
						->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
						->where('rpt_uji_kalibrasi.id_satker', $idsatker);

					$pelanggan2 = DB::table('rpt_uji_kalibrasi')
						->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
						->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
						->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
						->where('rpt_uji_kalibrasi.id_satker', $idsatker);

					// ->count('rpt_uji_kalibrasi.nama_pelanggan');

					$order = DB::table('rpt_uji_kalibrasi')
						->select(DB::raw('count(id_pengajuan) as count'))
						->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
						->where('rpt_uji_kalibrasi.id_satker', $idsatker);

					$sample = DB::table('rpt_uji_kalibrasi')
						->select(DB::raw('sum(jml_sample) as count'))
						->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
						->where('rpt_uji_kalibrasi.id_satker', $idsatker);

					$target = DB::table('tbl_jns_uji')
						->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
						->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
						->where('tbl_jns_uji.id_satker', $idsatker);

					$hasil = DB::table('rpt_uji_kalibrasi')
						->select(DB::raw('sum(total_bayar) as count'))
						->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
						->where('rpt_uji_kalibrasi.id_satker', $idsatker);

				}
			}

			if ($jenis_insert != "semuanon") {
				if ($jenis_insert == 'api') {
					$kode_metode = 1;
				} elseif ($jenis_insert == 'upload') {
					$kode_metode = 2;
				} else {
					$kode_metode = 3;
				}

				$pengajuanf->where('rpt_uji_kalibrasi.st', $kode_metode);

				$pnbp->where('rpt_uji_kalibrasi.st', $kode_metode);

				$hasil->where('rpt_uji_kalibrasi.st', $kode_metode);

				$pelanggan->where('rpt_uji_kalibrasi.st', $kode_metode);

				$pelanggan1->where('rpt_uji_kalibrasi.st', $kode_metode);

				$pelanggan2->where('rpt_uji_kalibrasi.st', $kode_metode);

				$order->where('rpt_uji_kalibrasi.st', $kode_metode);

				$sample->where('rpt_uji_kalibrasi.st', $kode_metode);

			}

			if ($jenisPengujian != 'All') {
				$pengajuanf->where('rpt_uji_kalibrasi.kode_uji', $jenisPengujian);

				$pnbp->where('rpt_uji_kalibrasi.kode_uji', $jenisPengujian);

				$pelanggan->where('rpt_uji_kalibrasi.kode_uji', $jenisPengujian);

				$pelanggan1->where('rpt_uji_kalibrasi.kode_uji', $jenisPengujian);

				$pelanggan2->where('rpt_uji_kalibrasi.kode_uji', $jenisPengujian);

				$order->where('rpt_uji_kalibrasi.kode_uji', $jenisPengujian);

				$sample->where('rpt_uji_kalibrasi.kode_uji', $jenisPengujian);

				$hasil->where('rpt_uji_kalibrasi.kode_uji', $jenisPengujian);

				$target->where('tbl_jns_uji.kode_uji', $jenisPengujian);
			}

			if ($based != "") {
				//dd('01');
				if ($based == "order") {

					$pengajuanf->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

					$pnbp->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

					$pelanggan->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

					$pelanggan1->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

					$pelanggan2->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

					$order->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

					$hasil->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

					$sample->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

					$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

					// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));
				}
				if ($based == "selesai") {
					$pengajuanf->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

					$pnbp->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

					$pelanggan->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

					$pelanggan1->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

					$pelanggan2->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

					$order->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
					
					$hasil->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);				

					$sample->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

					$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

					// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));
				}
			}

			$pengajuanf->groupBy('rpt_uji_kalibrasi.id_pengajuan');
			$pengajuan = $pengajuanf->get();

			$pnbp = $pnbp->get();
			$pnbp = $pnbp[0]->count;

			$order = $order->get();
			$order = $order[0]->count;

			$sample = $sample->get();
			$sample = $sample[0]->count;

			$pelanggan = $pelanggan->get();
			$pelanggan = $pelanggan[0]->count;

			$pelanggan1 = $pelanggan1->get();
			$pelanggan1 = $pelanggan1[0]->count;

			$pelanggan2 = $pelanggan2->get();
			$pelanggan2 = $pelanggan2[0]->count;

			$target = $target->get();
			$target = $target[0]->count;

			$hasil = $hasil->get();
			$hasil = $hasil[0]->count;
			$dash = $this->dash_api_admin($based, $tgl1, $tgl2, $jenisPengujian, $idsatker, $jenis_insert);

			if ($sample == null) {
				$sample = 0;
			}

			if ($pelanggan == null) {
				$pelanggan = 0;
			}

			if ($order == null) {
				$order = 0;
			}

			if ($pnbp == null) {
				$pnbp = 0;
			}

			if ($hasil == null) {
				$hasil = 0;
			}

		} else {

			$pengajuan = [];

			$pnbp = 0;

			$order = 0;

			$sample = 0;

			$pelanggan = 0;

			$pelanggan1 = 0;

			$pelanggan2 = 0;

			$target = 0;

			$hasil = 0;
		}


		if ($request->has('export')) {
			switch ($request->input('export')) {
				case 'xls':
					$namaFile = "Laporan Transaksi Pengujian Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
					$user = User::find(Auth::user()->id);
					$file = Excel::download(new LaporanTransaksiPengujianExport($user->name, $request->tgl1, $request->tgl2, $pengajuan, $jenisPengujian), $namaFile);

					return $file;
					break;
				case 'xls_spm':
					$namaFile = "Laporan SPM Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
					$user = User::find(Auth::user()->id);
					$file = Excel::download(new LaporanSPMExport($user->name, $request->tgl1, $request->tgl2, $pengajuanspm, $jenisPengujian), $namaFile);

					return $file;
					break;
				case 'pdf':
					$user = User::find(Auth::user()->id);
					$namaFile = "Laporan-Transaksi-Pengujian-Periode-" . $request->tgl1 . "-sd-" . $request->tgl2 . ".pdf";
					$pdf = PDF::loadview('dasboard/pdf-depan1', ['pengajuan' => $pengajuan, 'tgl' => date('d-m-Y'), 'periode' => $tgl1 . "  hingga  " . $tgl2, 'oleh' => $user->name]);
					$pdf->setPaper('legal', 'landscape');
					$pdf->setWarnings(false);
					return $pdf->download($namaFile);
					break;
				default:
					die('notfound');
					break;
			}
		} else {
			$view = view('dasboard/AD', [
				'pengajuan' => $pengajuan,
				'kode' => $kode,
				'based' => $based,
				'satker' => $satker,
				'jns_uji' => $jns_uji,
				'pnbp' => $pnbp,
				'target' => $target,
				'hasil' => $hasil,
				'order' => $order,
				'pelanggan' => $pelanggan,
				'pelanggan1' => $pelanggan1,
				'pelanggan2' => $pelanggan2,
				'sample' => $sample,
				'jenis_insert' => $jenis_insert,
				'idsatker' => $idsatker,
				'jenisPengujian' => $jenisPengujian,
				'tgl1' => $tgl1,
				'tgl2' => $tgl2,
				'dash' => $dash
			]);
			return $view;
		}
	}

	public function adendum(Request $request)
	{
		set_time_limit(0);
		//dd('01');
		$level = Session::get('_LEVEL_NAME');
		$user_id = Auth::user()->id;
		$akses = Session::get('_AKSES');
		$role_id = Session::get('_ROLEID');
		$idsatker = Session::get('_ID_SATKER');
		//dd(Session::get('_AKSES'));

		$jenisPengujian = "All";
		if ($request->has('jenisPengujian')) {
			$jenisPengujian = $request->input('jenisPengujian');
			session(['idx-jenis' => $jenisPengujian]); //save to session
		} else {
			//load from session
			if ($request->session()->has('idx-jenis')) {
				$jenisPengujian = $request->session()->get('idx-jenis', 'All');
			}
		}

		$based = "pengajuan";
		if ($request->has('based')) {
			$based = $request->input('based');
			session(['idx-based' => $based]); //save to session
		} else {
			//load from session
			if ($request->session()->has('idx-based')) {
				$based = $request->session()->get('idx-based', 'pengajuan');
			}
		}

		$tgl1 = date('01-m-Y'); //awal bulan
		// $tgl1 =  Carbon::now()->addMonthsNoOverflow(-1)->format(date('01-m-Y'));
		if ($request->has('tgl1')) {
			$tgl1 = $request->input('tgl1');
			session(['idx-tgl1' => $tgl1]); //save to session
		} else {
			//load from session
			if ($request->session()->has('idx-tgl1')) {
				$tgl1 = $request->session()->get('idx-tgl1', date(date('01-m-Y')));
			}
		}
		// $tgl2 =  Carbon::now()->addMonthsNoOverflow(1)->format('t-m-Y');
		$tgl2 = date('t-m-Y');  //akhir bulan
		if ($request->has('tgl2')) {
			$tgl2 = $request->input('tgl2');
			session(['idx-tgl2' => $tgl2]); //save to session
		} else {
			//load from session
			if ($request->session()->has('idx-tgl2')) {
				$tgl2 = $request->session()->get('idx-tgl2', date('t-m-Y'));
			}
		}

		$jns_uji = DB::table('tbl_jns_uji')
			->select('kode_uji', 'jns_pengujian')
			/* ->whereExists(function ($query) {
																																					$query->select(DB::raw(1))
																																						->from('tbl_uji_kalibrasi')
																																						->whereRaw('tbl_uji_kalibrasi.kode_uji = tbl_jns_uji.kode_uji');
																																				}) */
			->groupBy('kode_uji', 'jns_pengujian')
			->where('deleted_at', null);
		if (substr(Session::get('_LEVEL_NAME'), 0, 9) != 'Pelanggan') {
			$jns_uji->where('id_satker', $idsatker);
		}
		$jns_uji = $jns_uji->get();

		//echo ($akses);
		$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi', 'tbl_uji_kalibrasi.ket_jns_pengujian as jenis_pengujian', 'tbl_inbox.created_at as start', 'tbl_inbox.updated_at as end', 'tbl_inbox.status as stat', 'tbl_jns_uji.jns_pengujian');
		if (substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai') {
			//$pengajuan = DB::table('tbl_uji_kalibrasi')->get();
			// $tgl1 = date('01-01-Y');
			$pengajuanf = DB::table('tbl_uji_kalibrasi')->select($select)
				->selectRaw('(SELECT name FROM users WHERE users.id = tbl_uji_kalibrasi.adendum_approve limit 1) as name_approve')
				->join('tbl_jns_uji', 'tbl_uji_kalibrasi.id_jenis_pengujian', '=', 'tbl_jns_uji.id_pengujian')
				->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
				->where('tbl_uji_kalibrasi.id_satker', $idsatker)
				->where('tbl_uji_kalibrasi.status', 4)
				->where('tbl_uji_kalibrasi.adendum', '>', '0')
				->where('tbl_uji_kalibrasi.adendum_approve', '=', $user_id)
				->whereRaw("
					(
						(
							select status_by  
							from tbl_history_pengajuan 
							where tbl_history_pengajuan.id_pengajuan = tbl_uji_kalibrasi.id_pengajuan
							and tbl_history_pengajuan.urutan = 0 
							and (tbl_history_pengajuan.status = 2 or tbl_history_pengajuan.status = 3)
							and status_by = $user_id
							limit 1
						) = $user_id
						OR tbl_uji_kalibrasi.adendum_approve = $user_id
					) 
				");
			if ($based != "") {
				if ($based == "pengajuan") {
					$pengajuanf->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				}
				if ($based == "mulai") {
					$pengajuanf->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				}
			}
			if ($jenisPengujian != "All") {
				$pengajuanf->where('tbl_jns_uji.kode_uji', $jenisPengujian);
			}
			$pengajuanf->orderBy('tbl_inbox.id', 'DESC');
			$pengajuanf->groupBy('tbl_uji_kalibrasi.id_pengajuan');
			$pengajuan = $pengajuanf->get();


			if ($request->has('export')) {
				switch ($request->input('export')) {
					case 'xls':
						$namaFile = "Laporan Transaksi Pengujian Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
						$user = User::find(Auth::user()->id);
						$file = Excel::download(new LaporanTransaksiPengujian($user->name, $request->tgl1, $request->tgl2, $pengajuan, "", array()), $namaFile);

						return $file;
						break;
					case 'pdf':
						$user = User::find(Auth::user()->id);
						$namaFile = "Laporan-Transaksi-Pengujian-Periode-" . $request->tgl1 . "-sd-" . $request->tgl2 . ".pdf";
						$pdf = PDF::loadview('dasboard/pdf-CS', ['pengajuan' => $pengajuan, 'tgl' => date('d-m-Y'), 'periode' => $tgl1 . "  hingga  " . $tgl2, 'oleh' => $user->name]);
						$pdf->setPaper('legal', 'landscape');
						$pdf->setWarnings(false);
						return $pdf->download($namaFile);
						break;
					default:
						die('notfound');
						break;
				}
			}

			$view = view('dasboard/ADENDUM', ['pengajuan' => $pengajuan, 'based' => $based, 'tgl1' => $tgl1, 'tgl2' => $tgl2, 'jns_uji' => $jns_uji, 'jenisPengujian' => $jenisPengujian]);
		} elseif (substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' || substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI' || substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Manajer Lembaga') {
			//$pengajuan = DB::table('tbl_uji_kalibrasi')->get();
			$pengajuanf = DB::table('tbl_uji_kalibrasi')->select($select)
				->selectRaw('(SELECT name FROM users WHERE users.id = tbl_uji_kalibrasi.adendum_approve limit 1) as name_approve')
				->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
				->join('tbl_jns_uji', 'tbl_uji_kalibrasi.id_jenis_pengujian', '=', 'tbl_jns_uji.id_pengujian')
				->where('tbl_uji_kalibrasi.id_satker', $idsatker)
				->where('tbl_uji_kalibrasi.status', 4);
			if ($based != "") {
				if ($based == "pengajuan") {
					$pengajuanf->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				}
				if ($based == "mulai") {
					$pengajuanf->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				}
			}
			if ($jenisPengujian != "All") {
				$pengajuanf->where('tbl_jns_uji.kode_uji', $jenisPengujian);
			}
			$pengajuanf->orderBy('tbl_inbox.id', 'DESC');
			$pengajuanf->groupBy('tbl_uji_kalibrasi.id_pengajuan');
			$pengajuan = $pengajuanf->get();

			if ($request->has('export')) {
				$pengajuanfI = DB::table('tbl_uji_kalibrasi')->select($select)
					->join('tbl_jns_uji', 'tbl_uji_kalibrasi.id_jenis_pengujian', '=', 'tbl_jns_uji.id_pengujian')
					->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
					->where('tbl_uji_kalibrasi.id_satker', $idsatker)
					->where('tbl_uji_kalibrasi.adendum', '>', '0')
					->where('tbl_uji_kalibrasi.status', 4);

				if ($based != "") {
					if ($based == "pengajuan") {
						$pengajuanfI->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
					}
					if ($based == "mulai") {
						$pengajuanfI->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
					}
				}
				if ($jenisPengujian != "All") {
					$pengajuanfI->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
				}
				//$pengajuanfI->orderBy('tbl_inbox.id', 'DESC');
				$pengajuanfI->groupBy('tbl_uji_kalibrasi.id_pengajuan');
				$pengajuanImport = $pengajuanfI->get();

				switch ($request->input('export')) {
					case 'xls':
						$namaFile = "Laporan Transaksi Pengujian Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
						$user = User::find(Auth::user()->id);
						$file = Excel::download(new LaporanTransaksiPengujian($user->name, $request->tgl1, $request->tgl2, $pengajuanImport, "kasiu", array()), $namaFile);

						return $file;
						break;
					case 'pdf':
						$user = User::find(Auth::user()->id);
						$namaFile = "Laporan-Transaksi-Pengujian-Periode-" . $request->tgl1 . "-sd-" . $request->tgl2 . ".pdf";
						$pdf = PDF::loadview('dasboard/pdf-Balai', ['pengajuan' => $pengajuanImport, 'tgl' => date('d-m-Y'), 'periode' => $tgl1 . "  hingga  " . $tgl2, 'oleh' => $user->name]);
						$pdf->setPaper('A4', 'landscape');
						$pdf->setWarnings(false);
						return $pdf->download($namaFile);
						break;
					default:
						die('notfound');
						break;
				}
			}

			$view = view('dasboard/ADENDUM', ['pengajuan' => $pengajuan, 'based' => $based, 'tgl1' => $tgl1, 'tgl2' => $tgl2, 'jns_uji' => $jns_uji, 'jenisPengujian' => $jenisPengujian]);
		} elseif (substr(Session::get('_LEVEL_NAME'), 0, 8) == 'Penyelia' || substr(Session::get('_LEVEL_NAME'), 0, 30) == 'Manajer/Pengelola Laboratorium' || substr(Session::get('_LEVEL_NAME'), 0, 14) == 'Manajer Teknis') {
			//$pengajuan = DB::table('tbl_uji_kalibrasi')->get();
			$pengajuanf = DB::table('tbl_uji_kalibrasi')->select($select)
				->selectRaw('(SELECT name FROM users WHERE users.id = tbl_uji_kalibrasi.adendum_approve limit 1) as name_approve')
				->join('tbl_jns_uji', 'tbl_uji_kalibrasi.id_jenis_pengujian', '=', 'tbl_jns_uji.id_pengujian')
				->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
				->where('tbl_uji_kalibrasi.id_satker', $idsatker)
				->where('tbl_uji_kalibrasi.status', 4)
				->where('tbl_uji_kalibrasi.adendum', '>', '0')
				->whereRaw("
				(
					(
						select status_by  
						from tbl_history_pengajuan 
						where tbl_history_pengajuan.id_pengajuan = tbl_uji_kalibrasi.id_pengajuan
						and tbl_history_pengajuan.urutan = 0 
						and (tbl_history_pengajuan.status = 2 or tbl_history_pengajuan.status = 3)
						and status_by = $user_id
						limit 1
					) = $user_id
					OR tbl_uji_kalibrasi.adendum_approve = $user_id
				) 
			");
			// ->where('tbl_uji_kalibrasi.adendum_approve', $user_id);
			if ($based != "") {
				if ($based == "pengajuan") {
					$pengajuanf->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				}
				if ($based == "mulai") {
					$pengajuanf->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				}
			}
			if ($jenisPengujian != "All") {
				$pengajuanf->where('tbl_jns_uji.kode_uji', $jenisPengujian);
			}
			$pengajuanf->orderBy('tbl_inbox.id', 'DESC');
			$pengajuanf->groupBy('tbl_uji_kalibrasi.id_pengajuan');
			$pengajuan = $pengajuanf->get();


			if ($request->has('export')) {
				switch ($request->input('export')) {
					case 'xls':
						$namaFile = "Laporan Transaksi Pengujian Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
						$user = User::find(Auth::user()->id);
						$file = Excel::download(new LaporanTransaksiPengujian($user->name, $request->tgl1, $request->tgl2, $pengajuan, "", array()), $namaFile);

						return $file;
						break;
					case 'pdf':
						$user = User::find(Auth::user()->id);
						$namaFile = "Laporan-Transaksi-Pengujian-Periode-" . $request->tgl1 . "-sd-" . $request->tgl2 . ".pdf";
						$pdf = PDF::loadview('dasboard/pdf-CS', ['pengajuan' => $pengajuan, 'tgl' => date('d-m-Y'), 'periode' => $tgl1 . "  hingga  " . $tgl2, 'oleh' => $user->name]);
						$pdf->setPaper('legal', 'landscape');
						$pdf->setWarnings(false);
						return $pdf->download($namaFile);
						break;
					default:
						die('notfound');
						break;
				}
			}

			$view = view('dasboard/ADENDUM', ['pengajuan' => $pengajuan, 'based' => $based, 'tgl1' => $tgl1, 'tgl2' => $tgl2, 'jns_uji' => $jns_uji, 'jenisPengujian' => $jenisPengujian]);
		} else {
			//ini untuk admin nasional#
			//dd('01');			
			$pengajuanf = DB::table('tbl_uji_kalibrasi')->select($select)
				->selectRaw('(SELECT name FROM users WHERE users.id = tbl_uji_kalibrasi.adendum_approve limit 1) as name_approve')
				->join('tbl_jns_uji', 'tbl_uji_kalibrasi.id_jenis_pengujian', '=', 'tbl_jns_uji.id_pengujian')
				->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
				->where('tbl_uji_kalibrasi.id_satker', $idsatker)
				->where('tbl_uji_kalibrasi.status', 4);

			if ($based != "") {
				if ($based == "pengajuan") {
					$pengajuanf->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				}
				if ($based == "mulai") {
					$pengajuanf->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				}
			}
			if ($jenisPengujian != "All") {
				$pengajuanf->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
			}
			//$pengajuanf->orderBy('tbl_inbox.id', 'DESC');
			$pengajuanf->groupBy('tbl_uji_kalibrasi.id_pengajuan');
			$pengajuan = $pengajuanf->get();

			//return $pengajuan;

			if ($request->has('export')) {
				$pengajuanfI = DB::table('tbl_uji_kalibrasi')->select($select)
					->join('tbl_jns_uji', 'tbl_uji_kalibrasi.id_jenis_pengujian', '=', 'tbl_jns_uji.id_pengujian')
					->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
					->where('tbl_uji_kalibrasi.id_satker', $idsatker)
					->where('tbl_uji_kalibrasi.adendum', '>', '0')
					->where('tbl_uji_kalibrasi.status', 4);

				if ($based != "") {
					if ($based == "pengajuan") {
						$pengajuanfI->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
					}
					if ($based == "mulai") {
						$pengajuanfI->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
					}
				}
				if ($jenisPengujian != "All") {
					$pengajuanfI->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
				}
				//$pengajuanfI->orderBy('tbl_inbox.id', 'DESC');
				$pengajuanfI->groupBy('tbl_uji_kalibrasi.id_pengajuan');
				$pengajuanImport = $pengajuanfI->get();

				switch ($request->input('export')) {
					case 'xls':
						$namaFile = "Laporan Transaksi Pengujian Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
						$user = User::find(Auth::user()->id);
						$file = Excel::download(new LaporanTransaksiPengujian($user->name, $request->tgl1, $request->tgl2, $pengajuanImport, "kasiu", array()), $namaFile);

						return $file;
						break;
					case 'pdf':
						$user = User::find(Auth::user()->id);
						$namaFile = "Laporan-Transaksi-Pengujian-Periode-" . $request->tgl1 . "-sd-" . $request->tgl2 . ".pdf";
						$pdf = PDF::loadview('dasboard/pdf-Balai', ['pengajuan' => $pengajuanImport, 'tgl' => date('d-m-Y'), 'periode' => $tgl1 . "  hingga  " . $tgl2, 'oleh' => $user->name]);
						$pdf->setPaper('A4', 'landscape');
						$pdf->setWarnings(false);
						return $pdf->download($namaFile);
						break;
					default:
						die('notfound');
						break;
				}
			}
			//dd('01');
			$view = view('dasboard/ADENDUM', ['pengajuan' => $pengajuan, 'draf' => $pengajuan2, 'based' => $based, 'tgl1' => $tgl1, 'tgl2' => $tgl2, 'jns_uji' => $jns_uji, 'jenisPengujian' => $jenisPengujian]);
			;
		}
		return $view;
	}

	public function lhu(Request $request)
	{
		set_time_limit(0);
		//dd('01');
		$level = Session::get('_LEVEL_NAME');
		$user_id = Auth::user()->id;
		$akses = Session::get('_AKSES');
		$role_id = Session::get('_ROLEID');
		$idsatker = Session::get('_ID_SATKER');
		//dd(Session::get('_AKSES'));

		$jenisPengujian = "All";
		if ($request->has('jenisPengujian')) {
			$jenisPengujian = $request->input('jenisPengujian');
			session(['idx-jenis' => $jenisPengujian]); //save to session
		} else {
			//load from session
			if ($request->session()->has('idx-jenis')) {
				$jenisPengujian = $request->session()->get('idx-jenis', 'All');
			}
		}

		$based = "pengajuan";
		if ($request->has('based')) {
			$based = $request->input('based');
			session(['idx-based' => $based]); //save to session
		} else {
			//load from session
			if ($request->session()->has('idx-based')) {
				$based = $request->session()->get('idx-based', 'pengajuan');
			}
		}

		$tgl1 = date('01-m-Y'); //awal bulan
		// $tgl1 =  Carbon::now()->addMonthsNoOverflow(-1)->format(date('01-m-Y'));
		if ($request->has('tgl1')) {
			$tgl1 = $request->input('tgl1');
			session(['idx-tgl1' => $tgl1]); //save to session
		} else {
			//load from session
			if ($request->session()->has('idx-tgl1')) {
				$tgl1 = $request->session()->get('idx-tgl1', date(date('01-m-Y')));
			}
		}
		// $tgl2 =  Carbon::now()->addMonthsNoOverflow(1)->format('t-m-Y');
		$tgl2 = date('t-m-Y');  //akhir bulan
		if ($request->has('tgl2')) {
			$tgl2 = $request->input('tgl2');
			session(['idx-tgl2' => $tgl2]); //save to session
		} else {
			//load from session
			if ($request->session()->has('idx-tgl2')) {
				$tgl2 = $request->session()->get('idx-tgl2', date('t-m-Y'));
			}
		}

		$jns_uji = DB::table('tbl_jns_uji')
			->select('kode_uji', 'jns_pengujian')
			/* ->whereExists(function ($query) {
																																					$query->select(DB::raw(1))
																																						->from('tbl_uji_kalibrasi')
																																						->whereRaw('tbl_uji_kalibrasi.kode_uji = tbl_jns_uji.kode_uji');
																																				}) */
			->groupBy('kode_uji', 'jns_pengujian')
			->where('deleted_at', null);
		if (substr(Session::get('_LEVEL_NAME'), 0, 9) != 'Pelanggan') {
			$jns_uji->where('id_satker', $idsatker);
		}
		$jns_uji = $jns_uji->get();

		//echo ($akses);
		$select = array(
			'tbl_uji_sample.kode_lhu'
			,
			'tbl_uji_sample.kode_sample'
			,
			// 'tbl_uji_sample.tgl_generate_lhu'
			// ,
			'tbl_uji_kalibrasi.tgl_bayar'
			,
			'tbl_uji_kalibrasi.id_pengajuan'
			,
			'tbl_uji_kalibrasi.file_lhu'
			,
			'tbl_uji_kalibrasi.nama_kontak_pengusul'
			,
			'tbl_uji_sample.ket_sample'
			,
			'tbl_uji_kalibrasi.no_berita_acara'
			,
			'tbl_uji_kalibrasi.spm'
			,
			'tbl_uji_sample.tglttd'
			,
			'tbl_uji_sample.tgl_cetak_lhu'
			,
			'tbl_uji_kalibrasi.tgl_upload_lhu'
			,
			'tbl_uji_kalibrasi.status'
		);

		//ini untuk admin nasional#
		//dd('01');			
		$pengajuanf = DB::table('tbl_uji_kalibrasi')
			->select($select)
			// case when file_lhu = 'TTE' 
			// 	then (select tgl_tte from tbl_tte where tbl_tte.kode_sample = tbl_uji_sample.kode_sample limit 1) 
			// 	else tbl_uji_kalibrasi.tgl_upload_lhu
			// end as tgl_lhu,
			// (select created_at from tbl_inbox where tbl_inbox.id_pengajuan = tbl_uji_kalibrasi.id_pengajuan and tbl_inbox.urutan = 1 limit 1) as start,
			// (
			// 			select created_at 
			// 			from tbl_inbox 
			// 			where tbl_inbox.id_pengajuan = tbl_uji_kalibrasi.id_pengajuan 
			// 			and tbl_inbox.urutan = 9
			// 			limit 1
			// 		) as tanggal_pengajuan,
					// CASE 
					// 	when tbl_uji_kalibrasi.status = 4 then 
					// 		(select updated_at from tbl_inbox where tbl_inbox.id_pengajuan = tbl_uji_kalibrasi.id_pengajuan order by tbl_inbox.id desc limit 1) 
					// 	else '' end as tgl_terima,
			->selectRaw("
					
					(select updated_at from tbl_inbox where tbl_inbox.id_pengajuan = tbl_uji_kalibrasi.id_pengajuan order by tbl_inbox.id desc limit 1) as end,
					(select status from tbl_inbox where tbl_inbox.id_pengajuan = tbl_uji_kalibrasi.id_pengajuan order by tbl_inbox.id desc limit 1) as stat,
					(select count(id)from tbl_uji_parameter where tbl_uji_parameter.id_pengajuan = tbl_uji_kalibrasi.id_pengajuan) as jumlah_param,
					(select jns_pengujian from tbl_jns_uji where tbl_jns_uji.kode_uji = tbl_uji_kalibrasi.kode_uji limit 1) as jns_pengujian,
					'' as lama_penyelesaian,
					(select kode_pelanggan 
						from users 
						join tbl_pelanggan on tbl_pelanggan.emails = users.email 
						where users.id = tbl_uji_kalibrasi.created_by 
						limit 1
					) as kode_pelanggan
				")
			->join('tbl_uji_sample', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_uji_sample.id_pengajuan')
			->where('tbl_uji_kalibrasi.id_satker', $idsatker)
			->whereIn('tbl_uji_kalibrasi.kode_uji', ['01', '02', '03'])
			->whereNotIn('tbl_uji_kalibrasi.status', [0, 2]);

		if ($based != "") {
			if ($based == "pengajuan") {
				$pengajuanf->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			} else if ($based == "generate") {
				$pengajuanf->whereBetween('tbl_uji_sample.tgl_generate_lhu', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			} else if ($based == "cetak") {
				$pengajuanf->whereBetween('tbl_uji_sample.tgl_cetak_lhu', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
		}
		if ($jenisPengujian != "All") {
			$pengajuanf->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
		}
		//$pengajuanf->orderBy('tbl_inbox.id', 'DESC');
		// $pengajuanf->groupBy('tbl_uji_kalibrasi.id_pengajuan');
		$pengajuan = $pengajuanf->get();

		//return $pengajuan;

		if ($request->has('export')) {
			switch ($request->input('export')) {
				case 'xls':
					$namaFile = "Laporan LHU Periode " . $tgl1 . " hingga " . $tgl2 . ".xlsx";
					$user = User::find(Auth::user()->id);
					$file = Excel::download(new LaporanTransaksiLHU($user->name, $tgl1, $tgl2, $pengajuan, "", array()), $namaFile);

					return $file;
					break;
				case 'pdf':
					$user = User::find(Auth::user()->id);
					$namaFile = "Laporan-Transaksi-Pengujian-Periode-" . $request->tgl1 . "-sd-" . $request->tgl2 . ".pdf";
					$pdf = PDF::loadview('dasboard/pdf-Balai', ['pengajuan' => $pengajuan, 'tgl' => date('d-m-Y'), 'periode' => $tgl1 . "  hingga  " . $tgl2, 'oleh' => $user->name]);
					$pdf->setPaper('A4', 'landscape');
					$pdf->setWarnings(false);
					return $pdf->download($namaFile);
					break;
				default:
					die('notfound');
					break;
			}
		}
		//dd('01');
		$view = view('dasboard/LHU', ['pengajuan' => $pengajuan, 'draf' => $pengajuan2, 'based' => $based, 'tgl1' => $tgl1, 'tgl2' => $tgl2, 'jns_uji' => $jns_uji, 'jenisPengujian' => $jenisPengujian]);
		;

		return $view;
	}

	public function depan1(Request $request)
	{
		$level = Session::get('_LEVEL_NAME');
		$user_id = Auth::user()->id;
		$akses = Session::get('_AKSES');
		$role_id = Session::get('_ROLEID');
		$idsatker = Session::get('_ID_SATKER');
		$kode = base64_encode($idsatker);
		$tahun = date('Y');

		$satker = DB::table('tbl_satuankerja')->whereNull('deleted_at')->get();
		//}	

		//dd($kode);
		$based = "order";
		if ($request->has('based')) {
			$based = $request->input('based');
			session(['rpt1-based' => $based]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-based')) {
				$based = $request->session()->get('rpt1-based', 'order');
			}
		}

		if ($request->has('idsatker')) {
			$idsatker = $request->input('idsatker');
			session(['idsatker' => $idsatker]); //save to session
		} else {
			//load from session
			if ($request->session()->has('idsatker')) {
				$idsatker = $request->session()->get('idsatker', 'All');
			}
		}
		//dd($idsatker);
		$tgl1 = date('01-m-Y'); //awal bulan
		if ($request->has('tgl1')) {
			$tgl1 = $request->input('tgl1');
			session(['rpt1-tgl1' => $tgl1]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-tgl1')) {
				$tgl1 = $request->session()->get('rpt1-tgl1', date('01-m-Y'));
			}
		}

		$tgl2 = date('t-m-Y');  //akhir bulan
		if ($request->has('tgl2')) {
			$tgl2 = $request->input('tgl2');
			session(['rpt1-tgl2' => $tgl2]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-tgl2')) {
				$tgl2 = $request->session()->get('rpt1-tgl2', date('t-m-Y'));
			}
		}

		$metode = "0";
		if ($request->has('metode')) {
			$metode = $request->input('metode');
			session(['metode' => $metode]); //save to session
		} else {
			//load from session
			if ($request->session()->has('metode')) {
				$metode = $request->session()->get('metode', '0');
			}
		}

		// $kode_uji = "01";
		// if ($request->has('kode_uji')) {
		// 	$kode_uji = $request->input('kode_uji');
		// 	session(['kode_uji' => $kode_uji]); //save to session
		// } else {
		// 	//load from session
		// 	if ($request->session()->has('kode_uji')) {
		// 		$kode_uji = $request->session()->get('kode_uji', '01');
		// 	}
		// }

		//dd($tgl2);
		//DB::enableQueryLog();
		if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai' || substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' || substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI' || substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Manajer Lembaga') {
			$select = array('rpt_uji_kalibrasi.*', 'tbl_satuankerja.*');
			//$join = 'tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker';

			$pengajuanf = DB::table('rpt_uji_kalibrasi')
				->select($select)
				->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '01');

			$pnbp = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(total_bayar) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '01');

			$target = DB::table('tbl_jns_uji')
				->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
				->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
				->where('tbl_jns_uji.id_satker', $idsatker)
				->where('tbl_jns_uji.kode_uji', '01');

			$hasil = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(total_bayar) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '01');

			//dd($target);	

			$pelanggan = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('kode_uji', '01');

			$pelanggan1 = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
				->where('kode_uji', '01');

			$pelanggan2 = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
				->where('kode_uji', '01');

			$order = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(id_pengajuan) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '01');

			$sample = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(jml_sample) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '01');



		} else {

			//	dd('01');
			$select = array('rpt_uji_kalibrasi.*', 'tbl_satuankerja.*');
			//	$join = 'tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker';
			if ($idsatker == 'All') {
				// dd($idsatker);				 
				$pengajuanf = DB::table('rpt_uji_kalibrasi')
					->select($select)
					->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
					->where('rpt_uji_kalibrasi.kode_uji', '01');

				$pnbp = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('SUM(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '01');

				$pelanggan = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('kode_uji', '01');
				$pelanggan1 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
					->where('kode_uji', '01');
				$pelanggan2 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
					->where('kode_uji', '01');
				//->count('rpt_uji_kalibrasi.nama_pelanggan');

				$order = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(id_pengajuan) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '01');

				$sample = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(jml_sample) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '01');

				$target = DB::table('tbl_jns_uji')
					->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
					->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
					//->where('tbl_jns_uji.id_satker', $idsatker)							
					->where('tbl_jns_uji.kode_uji', '01');

				$hasil = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					// ->where('rpt_uji_kalibrasi.id_satker', $idsatker)							
					->where('rpt_uji_kalibrasi.kode_uji', '01');


				//dd($pnbp);
			} else {
				$pengajuanf = DB::table('rpt_uji_kalibrasi')
					->select($select)
					->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '01');

				$pnbp = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '01');

				$pelanggan = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('kode_uji', '01')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker);

				$pelanggan1 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('kode_uji', '01')
					->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
					->where('rpt_uji_kalibrasi.id_satker', $idsatker);

				$pelanggan2 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('kode_uji', '01')
					->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
					->where('rpt_uji_kalibrasi.id_satker', $idsatker);

				// ->count('rpt_uji_kalibrasi.nama_pelanggan');

				$order = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(id_pengajuan) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '01');


				$sample = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(jml_sample) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '01');

				$target = DB::table('tbl_jns_uji')
					->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
					->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
					->where('tbl_jns_uji.id_satker', $idsatker)
					->where('tbl_jns_uji.kode_uji', '01');

				$hasil = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '01');


			}
		}

		if ($metode != "0") {

			$pengajuanf->where('rpt_uji_kalibrasi.st', $metode);

			$pnbp->where('rpt_uji_kalibrasi.st', $metode);



			$hasil->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan1->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan2->where('rpt_uji_kalibrasi.st', $metode);

			$order->where('rpt_uji_kalibrasi.st', $metode);

			$sample->where('rpt_uji_kalibrasi.st', $metode);

		}

		if ($based != "") {
			//dd('01');
			if ($based == "order") {

				$pengajuanf->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));
			}
			if ($based == "selesai") {
				$pengajuanf->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));
			}
			
			if ($based == "bayar") {
				$pengajuanf->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));
			}
		}

		$pengajuanf->groupBy('rpt_uji_kalibrasi.id_pengajuan');

		$pengajuan = $pengajuanf->get();
		$pnbp = $pnbp->get();
		$order = $order->get();
		$sample = $sample->get();
		$pelanggan = $pelanggan->get();
		$pnbp = $pnbp[0]->count;
		$order = $order[0]->count;
		$sample = $sample[0]->count;
		$pelanggan = $pelanggan[0]->count;
		$pelanggan1 = $pelanggan1->get();
		$pelanggan1 = $pelanggan1[0]->count;
		$pelanggan2 = $pelanggan2->get();
		$pelanggan2 = $pelanggan2[0]->count;
		$target = $target->get();
		$hasil = $hasil->get();
		$target = $target[0]->count;
		$hasil = $hasil[0]->count;
		//dd($target);
		if ($sample == null) {
			$sample = 0;
		}
		if ($pelanggan == null) {
			$pelanggan = 0;
		}
		if ($order == null) {
			$order = 0;
		}
		if ($pnbp == null) {
			$pnbp = 0;
		}
		if ($hasil == null) {
			$hasil = 0;
		}


		if ($request->has('export')) {
			switch ($request->input('export')) {
				case 'xls':
					$namaFile = "Laporan Non-Transaksi Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
					$user = User::find(Auth::user()->id);
					$file = Excel::download(new LaporanNonTransaksi($user->name, $request->tgl1, $request->tgl2, $pengajuan, '01'), $namaFile);

					return $file;
					break;
				case 'pdf':
					$user = User::find(Auth::user()->id);
					$namaFile = "Laporan-Transaksi-Pengujian-Periode-" . $request->tgl1 . "-sd-" . $request->tgl2 . ".pdf";
					$pdf = PDF::loadview('dasboard/pdf-depan1', ['pengajuan' => $pengajuan, 'tgl' => date('d-m-Y'), 'periode' => $tgl1 . "  hingga  " . $tgl2, 'oleh' => $user->name]);
					$pdf->setPaper('legal', 'landscape');
					$pdf->setWarnings(false);
					return $pdf->download($namaFile);
					break;
				default:
					die('notfound');
					break;
			}
		} else {
			//dd($hasil);	
			//  $target = 9000;
			// $hasil = 200;			
			$view = view('dasboard/depan1', [
				'pengajuan' => $pengajuan,
				'kode' => $kode,
				'based' => $based,
				'satker' => $satker,
				'pnbp' => $pnbp,
				'target' => $target,
				'hasil' => $hasil,
				'order' => $order,
				'pelanggan' => $pelanggan,
				'pelanggan1' => $pelanggan1,
				'pelanggan2' => $pelanggan2,
				'idsatker' => $idsatker,
				'sample' => $sample,
				'tgl1' => $tgl1,
				'tgl2' => $tgl2,
				'metode' => $metode,
				'kode_uji' => $kode_uji
			]);
			return $view;
		}
	}
	public function depan2(Request $request)
	{
		$level = Session::get('_LEVEL_NAME');
		$user_id = Auth::user()->id;
		$akses = Session::get('_AKSES');
		$role_id = Session::get('_ROLEID');
		$satker = DB::table('tbl_satuankerja')->whereNull('deleted_at')->get();
		$idsatker = Session::get('_ID_SATKER');
		$kode = base64_encode($idsatker);
		//dd($kode);
		$based = "order";
		if ($request->has('based')) {
			$based = $request->input('based');
			session(['rpt1-based' => $based]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-based')) {
				$based = $request->session()->get('rpt1-based', 'order');
			}
		}

		if ($request->has('idsatker')) {
			$idsatker = $request->input('idsatker');
			session(['idsatker' => $idsatker]); //save to session
		} else {
			//load from session
			if ($request->session()->has('idsatker')) {
				$idsatker = $request->session()->get('idsatker', 'All');
			}
		}
		//dd($idsatker);
		$tgl1 = date('01-m-Y'); //awal bulan
		if ($request->has('tgl1')) {
			$tgl1 = $request->input('tgl1');
			session(['rpt1-tgl1' => $tgl1]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-tgl1')) {
				$tgl1 = $request->session()->get('rpt1-tgl1', date('01-m-Y'));
			}
		}

		$tgl2 = date('t-m-Y');  //akhir bulan
		if ($request->has('tgl2')) {
			$tgl2 = $request->input('tgl2');
			session(['rpt1-tgl2' => $tgl2]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-tgl2')) {
				$tgl2 = $request->session()->get('rpt1-tgl2', date('t-m-Y'));
			}
		}

		$metode = "0";
		if ($request->has('metode')) {
			$metode = $request->input('metode');
			session(['metode' => $metode]); //save to session
		} else {
			//load from session
			if ($request->session()->has('metode')) {
				$metode = $request->session()->get('metode', '0');
			}
		}

		//dd($tgl2);
		//DB::enableQueryLog();
		if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai' || substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' || substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI' || substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Manajer Lembaga') {
			$select = array('rpt_uji_kalibrasi.*', 'tbl_satuankerja.*');
			//$join = 'tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker';

			$pengajuanf = DB::table('rpt_uji_kalibrasi')
				->select($select)
				->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '03');

			$pnbp = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(total_bayar) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '03');

			$pelanggan = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('kode_uji', '03');

			$order = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(id_pengajuan) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '03');

			$sample = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(jml_sample) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '03');
			$target = DB::table('tbl_jns_uji')
				->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
				->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
				->where('tbl_jns_uji.id_satker', $idsatker)
				->where('tbl_jns_uji.kode_uji', '03');

			$hasil = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(total_bayar) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '03');
			$pelanggan1 = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
				->where('kode_uji', '03');
			$pelanggan2 = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
				->where('kode_uji', '03');



		} else {

			$select = array('rpt_uji_kalibrasi.*', 'tbl_satuankerja.*');
			//	$join = 'tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker';
			if ($idsatker == 'All') {
				// dd($idsatker);				 
				$pengajuanf = DB::table('rpt_uji_kalibrasi')
					->select($select)
					->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
					->where('rpt_uji_kalibrasi.kode_uji', '03');

				$pnbp = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '03');

				$pelanggan = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					// ->distinct()
					->where('kode_uji', '03');
				//->count('rpt_uji_kalibrasi.nama_pelanggan');
				$pelanggan1 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					//->where('rpt_uji_kalibrasi.id_satker', $idsatker)	
					->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
					->where('kode_uji', '03');
				$pelanggan2 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					//->where('rpt_uji_kalibrasi.id_satker', $idsatker)	
					->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
					->where('kode_uji', '03');

				$order = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(id_pengajuan) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '03');

				$sample = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(jml_sample) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '03');

				$target = DB::table('tbl_jns_uji')
					->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
					->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
					//   ->where('tbl_jns_uji.id_satker', $idsatker)							
					->where('tbl_jns_uji.kode_uji', '03');
				$hasil = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					//   ->where('rpt_uji_kalibrasi.id_satker', $idsatker)							
					->where('rpt_uji_kalibrasi.kode_uji', '03');

				//dd($pnbp);
			} else {
				$pengajuanf = DB::table('rpt_uji_kalibrasi')
					->select($select)
					->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '03');

				$pnbp = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '03');

				$pelanggan = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('kode_uji', '03')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker);
				// ->count('rpt_uji_kalibrasi.nama_pelanggan');

				$pelanggan1 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
					->where('kode_uji', '03')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker);

				$pelanggan2 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
					->where('kode_uji', '03')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker);


				$order = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(id_pengajuan) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '03');

				$sample = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(jml_sample) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '03');


				$target = DB::table('tbl_jns_uji')
					->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
					->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
					->where('tbl_jns_uji.id_satker', $idsatker)
					->where('tbl_jns_uji.kode_uji', '03');

				$hasil = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '03');

			}
		}

		if ($metode != "0") {

			$pengajuanf->where('rpt_uji_kalibrasi.st', $metode);

			$pnbp->where('rpt_uji_kalibrasi.st', $metode);



			$hasil->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan1->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan2->where('rpt_uji_kalibrasi.st', $metode);

			$order->where('rpt_uji_kalibrasi.st', $metode);

			$sample->where('rpt_uji_kalibrasi.st', $metode);

		}
		// dd($pnbp);
		if ($based != "") {
			//dd('01');
			if ($based == "order") {

				$pengajuanf->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));

			}
			if ($based == "selesai") {
				$pengajuanf->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));
			}
			if ($based == "bayar") {
				$pengajuanf->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));
			}
		}

		$pengajuanf->groupBy('rpt_uji_kalibrasi.id_pengajuan');

		$pengajuan = $pengajuanf->get();
		$pnbp = $pnbp->get();
		$order = $order->get();
		$sample = $sample->get();
		$pelanggan = $pelanggan->get();
		$pnbp = $pnbp[0]->count;
		$order = $order[0]->count;
		$sample = $sample[0]->count;
		$pelanggan = $pelanggan[0]->count;
		$pelanggan1 = $pelanggan1->get();
		$pelanggan1 = $pelanggan1[0]->count;
		$pelanggan2 = $pelanggan2->get();
		$pelanggan2 = $pelanggan2[0]->count;
		$target = $target->get();
		$hasil = $hasil->get();
		$target = $target[0]->count;
		$hasil = $hasil[0]->count;
		$produk1 = 0;
		$produk2 = 0;
		
		if ($sample == null) {
			$sample = 0;
		}
		if ($pelanggan == null) {
			$pelanggan = 0;
		}
		if ($order == null) {
			$order = 0;
		}
		if ($pnbp == null) {
			$pnbp = 0;
		}
		// dd($pnbp);
		if ($request->has('export')) {
			switch ($request->input('export')) {
				case 'xls':
					$namaFile = "Laporan Non-Transaksi Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
					$user = User::find(Auth::user()->id);
					$file = Excel::download(new LaporanNonTransaksi($user->name, $request->tgl1, $request->tgl2, $pengajuan, '03'), $namaFile);

					return $file;
					break;
				case 'pdf':
					$user = User::find(Auth::user()->id);
					$namaFile = "Laporan-Transaksi-Pengujian-Periode-" . $request->tgl1 . "-sd-" . $request->tgl2 . ".pdf";
					$pdf = PDF::loadview('dasboard/pdf-depan1', ['pengajuan' => $pengajuan, 'tgl' => date('d-m-Y'), 'periode' => $tgl1 . "  hingga  " . $tgl2, 'oleh' => $user->name]);
					$pdf->setPaper('legal', 'landscape');
					$pdf->setWarnings(false);
					return $pdf->download($namaFile);
					break;
				default:
					die('notfound');
					break;
			}
		} else {

			//dd($pnbp);
			$view = view('dasboard/depan2', [
				'pengajuan' => $pengajuan,
				'kode' => $kode,
				'based' => $based,
				'satker' => $satker,
				'pnbp' => $pnbp,
				'target' => $target,
				'hasil' => $hasil,
				'order' => $order,
				'pelanggan' => $pelanggan,
				'pelanggan1' => $pelanggan1,
				'pelanggan2' => $pelanggan2,
				'produk1' => $produk1,
				'produk2' => $produk2,
				'idsatker' => $idsatker,
				'sample' => $sample,
				'tgl1' => $tgl1,
				'tgl2' => $tgl2,
				'metode' => $metode

			]);
			return $view;
		}
	}
	public function depan3(Request $request)
	{
		//	dd('03');
		$level = Session::get('_LEVEL_NAME');
		$user_id = Auth::user()->id;
		$akses = Session::get('_AKSES');
		$role_id = Session::get('_ROLEID');
		$satker = DB::table('tbl_satuankerja')->whereNull('deleted_at')->get();
		$idsatker = Session::get('_ID_SATKER');
		$kode = base64_encode($idsatker);
		//dd($kode);
		$based = "order";
		if ($request->has('based')) {
			$based = $request->input('based');
			session(['rpt1-based' => $based]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-based')) {
				$based = $request->session()->get('rpt1-based', 'order');
			}
		}

		if ($request->has('idsatker')) {
			$idsatker = $request->input('idsatker');
			session(['idsatker' => $idsatker]); //save to session
		} else {
			//load from session
			if ($request->session()->has('idsatker')) {
				$idsatker = $request->session()->get('idsatker', 'All');
			}
		}
		//dd($idsatker);
		$tgl1 = date('01-m-Y'); //awal bulan
		if ($request->has('tgl1')) {
			$tgl1 = $request->input('tgl1');
			session(['rpt1-tgl1' => $tgl1]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-tgl1')) {
				$tgl1 = $request->session()->get('rpt1-tgl1', date('01-m-Y'));
			}
		}

		$tgl2 = date('t-m-Y');  //akhir bulan
		if ($request->has('tgl2')) {
			$tgl2 = $request->input('tgl2');
			session(['rpt1-tgl2' => $tgl2]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-tgl2')) {
				$tgl2 = $request->session()->get('rpt1-tgl2', date('t-m-Y'));
			}
		}

		$metode = "0";
		if ($request->has('metode')) {
			$metode = $request->input('metode');
			session(['metode' => $metode]); //save to session
		} else {
			//load from session
			if ($request->session()->has('metode')) {
				$metode = $request->session()->get('metode', '0');
			}
		}

		$kode_uji = "ALL";
		if ($request->has('kode_uji')) {
			$kode_uji = $request->input('kode_uji');
			session(['kode_uji' => $kode_uji]); //save to session
		} else {
			//load from session
			if ($request->session()->has('kode_uji')) {
				$kode_uji = $request->session()->get('kode_uji', 'ALL');
			}
		}

		//dd($tgl2);
		//DB::enableQueryLog();
		if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai' || substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' || substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI' || substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Manajer Lembaga') {
			$select = array('rpt_uji_kalibrasi.*', 'tbl_satuankerja.*');
			//$join = 'tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker';
			$pengajuanf = DB::table('rpt_uji_kalibrasi')
				->select($select)
				->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '05');
			if ($kode_uji != "ALL") {
				if ($kode_uji == "OLD") {
					$pengajuanf = $pengajuanf->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("PRODUK", "SISTEM MANAJEMEN MUTU", "INDUSTRI HIJAU", "PROFESI", "EKOLABEL", "SKEM", "SISTEM HACCP", "SISTEM K3", "SISTEM MANAJEMEN LINGKUNGAN", "SISTEM MANAJEMEN KEAMANAN PANGAN"));
				} else {
					$pengajuanf = $pengajuanf->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
				}
			}

			$pnbp = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(total_bayar) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '05');
			if ($kode_uji != "ALL") {
				if ($kode_uji == "OLD") {
					$pnbp = $pnbp->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("PRODUK", "SISTEM MANAJEMEN MUTU", "INDUSTRI HIJAU", "PROFESI", "EKOLABEL", "SKEM", "SISTEM HACCP", "SISTEM K3", "SISTEM MANAJEMEN LINGKUNGAN", "SISTEM MANAJEMEN KEAMANAN PANGAN"));
				} else {
					$pnbp = $pnbp->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
				}
			}

			$pelanggan = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '05');
			if ($kode_uji != "ALL") {
				if ($kode_uji == "OLD") {
					$pelanggan = $pelanggan->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("PRODUK", "SISTEM MANAJEMEN MUTU", "INDUSTRI HIJAU", "PROFESI", "EKOLABEL", "SKEM", "SISTEM HACCP", "SISTEM K3", "SISTEM MANAJEMEN LINGKUNGAN", "SISTEM MANAJEMEN KEAMANAN PANGAN"));
				} else {
					$pelanggan = $pelanggan->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
				}
			}

			$order = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(id_pengajuan) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '05');
			if ($kode_uji != "ALL") {
				if ($kode_uji == "OLD") {
					$order = $order->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("PRODUK", "SISTEM MANAJEMEN MUTU", "INDUSTRI HIJAU", "PROFESI", "EKOLABEL", "SKEM", "SISTEM HACCP", "SISTEM K3", "SISTEM MANAJEMEN LINGKUNGAN", "SISTEM MANAJEMEN KEAMANAN PANGAN"));
				} else {
					$order = $order->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
				}
			}

			$sample = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(jml_sample) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '05');
			if ($kode_uji != "ALL") {
				if ($kode_uji == "OLD") {
					$sample = $sample->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("PRODUK", "SISTEM MANAJEMEN MUTU", "INDUSTRI HIJAU", "PROFESI", "EKOLABEL", "SKEM", "SISTEM HACCP", "SISTEM K3", "SISTEM MANAJEMEN LINGKUNGAN", "SISTEM MANAJEMEN KEAMANAN PANGAN"));
				} else {
					$sample = $sample->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
				}
			}
			$target = DB::table('tbl_jns_uji')
				->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
				->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
				->where('tbl_jns_uji.id_satker', $idsatker)
				->where('tbl_jns_uji.kode_uji', '05');

			$hasil = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(total_bayar) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '05');
			if ($kode_uji != "ALL") {
				if ($kode_uji == "OLD") {
					$hasil = $hasil->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("PRODUK", "SISTEM MANAJEMEN MUTU", "INDUSTRI HIJAU", "PROFESI", "EKOLABEL", "SKEM", "SISTEM HACCP", "SISTEM K3", "SISTEM MANAJEMEN LINGKUNGAN", "SISTEM MANAJEMEN KEAMANAN PANGAN"));
				} else {
					$hasil = $hasil->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
				}
			}
			$pelanggan1 = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
				->where('rpt_uji_kalibrasi.kode_uji', '05');
			if ($kode_uji != "ALL") {
				if ($kode_uji == "OLD") {
					$pelanggan1 = $pelanggan1->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("PRODUK", "SISTEM MANAJEMEN MUTU", "INDUSTRI HIJAU", "PROFESI", "EKOLABEL", "SKEM", "SISTEM HACCP", "SISTEM K3", "SISTEM MANAJEMEN LINGKUNGAN", "SISTEM MANAJEMEN KEAMANAN PANGAN"));
				} else {
					$pelanggan1 = $pelanggan1->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
				}
			}
			$pelanggan2 = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
				->where('rpt_uji_kalibrasi.kode_uji', '05');
			if ($kode_uji != "ALL") {
				if ($kode_uji == "OLD") {
					$pelanggan2 = $pelanggan2->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("PRODUK", "SISTEM MANAJEMEN MUTU", "INDUSTRI HIJAU", "PROFESI", "EKOLABEL", "SKEM", "SISTEM HACCP", "SISTEM K3", "SISTEM MANAJEMEN LINGKUNGAN", "SISTEM MANAJEMEN KEAMANAN PANGAN"));
				} else {
					$pelanggan2 = $pelanggan2->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
				}
			}

		} else {

			$select = array('rpt_uji_kalibrasi.*', 'tbl_satuankerja.*');
			//	$join = 'tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker';
			if ($idsatker == 'All') {
				// dd($idsatker);				 
				$pengajuanf = DB::table('rpt_uji_kalibrasi')
					->select($select)
					->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
					->where('rpt_uji_kalibrasi.kode_uji', '05');
				if ($kode_uji != "ALL") {
					if ($kode_uji == "OLD") {
						$pengajuanf = $pengajuanf->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("PRODUK", "SISTEM MANAJEMEN MUTU", "INDUSTRI HIJAU", "PROFESI", "EKOLABEL", "SKEM", "SISTEM HACCP", "SISTEM K3", "SISTEM MANAJEMEN LINGKUNGAN", "SISTEM MANAJEMEN KEAMANAN PANGAN"));
					} else {
						$pengajuanf = $pengajuanf->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
					}
				}

				$pnbp = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '05');
				if ($kode_uji != "ALL") {
					if ($kode_uji == "OLD") {
						$pnbp = $pnbp->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("PRODUK", "SISTEM MANAJEMEN MUTU", "INDUSTRI HIJAU", "PROFESI", "EKOLABEL", "SKEM", "SISTEM HACCP", "SISTEM K3", "SISTEM MANAJEMEN LINGKUNGAN", "SISTEM MANAJEMEN KEAMANAN PANGAN"));
					} else {
						$pnbp = $pnbp->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
					}
				}

				$pelanggan = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '05');
				if ($kode_uji != "ALL") {
					if ($kode_uji == "OLD") {
						$pelanggan = $pelanggan->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("PRODUK", "SISTEM MANAJEMEN MUTU", "INDUSTRI HIJAU", "PROFESI", "EKOLABEL", "SKEM", "SISTEM HACCP", "SISTEM K3", "SISTEM MANAJEMEN LINGKUNGAN", "SISTEM MANAJEMEN KEAMANAN PANGAN"));
					} else {
						$pelanggan = $pelanggan->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
					}
				}
				//->count('rpt_uji_kalibrasi.nama_pelanggan');

				$pelanggan1 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
					->where('rpt_uji_kalibrasi.kode_uji', '05');
				if ($kode_uji != "ALL") {
					if ($kode_uji == "OLD") {
						$pelanggan1 = $pelanggan1->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("PRODUK", "SISTEM MANAJEMEN MUTU", "INDUSTRI HIJAU", "PROFESI", "EKOLABEL", "SKEM", "SISTEM HACCP", "SISTEM K3", "SISTEM MANAJEMEN LINGKUNGAN", "SISTEM MANAJEMEN KEAMANAN PANGAN"));
					} else {
						$pelanggan1 = $pelanggan1->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
					}
				}

				$pelanggan2 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
					->where('rpt_uji_kalibrasi.kode_uji', '05');
				if ($kode_uji != "ALL") {
					if ($kode_uji == "OLD") {
						$pelanggan2 = $pelanggan2->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("PRODUK", "SISTEM MANAJEMEN MUTU", "INDUSTRI HIJAU", "PROFESI", "EKOLABEL", "SKEM", "SISTEM HACCP", "SISTEM K3", "SISTEM MANAJEMEN LINGKUNGAN", "SISTEM MANAJEMEN KEAMANAN PANGAN"));
					} else {
						$pelanggan2 = $pelanggan2->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
					}
				}

				$order = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(id_pengajuan) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '05');
				if ($kode_uji != "ALL") {
					if ($kode_uji == "OLD") {
						$order = $order->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("PRODUK", "SISTEM MANAJEMEN MUTU", "INDUSTRI HIJAU", "PROFESI", "EKOLABEL", "SKEM", "SISTEM HACCP", "SISTEM K3", "SISTEM MANAJEMEN LINGKUNGAN", "SISTEM MANAJEMEN KEAMANAN PANGAN"));
					} else {
						$order = $order->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
					}
				}

				$sample = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(jml_sample) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '05');
				if ($kode_uji != "ALL") {
					if ($kode_uji == "OLD") {
						$sample = $sample->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("PRODUK", "SISTEM MANAJEMEN MUTU", "INDUSTRI HIJAU", "PROFESI", "EKOLABEL", "SKEM", "SISTEM HACCP", "SISTEM K3", "SISTEM MANAJEMEN LINGKUNGAN", "SISTEM MANAJEMEN KEAMANAN PANGAN"));
					} else {
						$sample = $sample->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
					}
				}

				$target = DB::table('tbl_jns_uji')
					->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
					->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
					//   ->where('tbl_jns_uji.id_satker', $idsatker)							
					->where('tbl_jns_uji.kode_uji', '05');

				$hasil = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '05');
				//   ->where('rpt_uji_kalibrasi.id_satker', $idsatker);
				if ($kode_uji != "ALL") {
					if ($kode_uji == "OLD") {
						$hasil = $hasil->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("PRODUK", "SISTEM MANAJEMEN MUTU", "INDUSTRI HIJAU", "PROFESI", "EKOLABEL", "SKEM", "SISTEM HACCP", "SISTEM K3", "SISTEM MANAJEMEN LINGKUNGAN", "SISTEM MANAJEMEN KEAMANAN PANGAN"));
					} else {
						$hasil = $hasil->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
					}
				}


				//dd('01');

			} else {
				$pengajuanf = DB::table('rpt_uji_kalibrasi')
					->select($select)
					->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '05');
				if ($kode_uji != "ALL") {
					if ($kode_uji == "OLD") {
						$pengajuanf = $pengajuanf->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("PRODUK", "SISTEM MANAJEMEN MUTU", "INDUSTRI HIJAU", "PROFESI", "EKOLABEL", "SKEM", "SISTEM HACCP", "SISTEM K3", "SISTEM MANAJEMEN LINGKUNGAN", "SISTEM MANAJEMEN KEAMANAN PANGAN"));
					} else {
						$pengajuanf = $pengajuanf->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
					}
				}

				$pnbp = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '05');
				if ($kode_uji != "ALL") {
					if ($kode_uji == "OLD") {
						$pnbp = $pnbp->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("PRODUK", "SISTEM MANAJEMEN MUTU", "INDUSTRI HIJAU", "PROFESI", "EKOLABEL", "SKEM", "SISTEM HACCP", "SISTEM K3", "SISTEM MANAJEMEN LINGKUNGAN", "SISTEM MANAJEMEN KEAMANAN PANGAN"));
					} else {
						$pnbp = $pnbp->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
					}
				}

				$pelanggan = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '05');
				if ($kode_uji != "ALL") {
					if ($kode_uji == "OLD") {
						$pelanggan = $pelanggan->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("PRODUK", "SISTEM MANAJEMEN MUTU", "INDUSTRI HIJAU", "PROFESI", "EKOLABEL", "SKEM", "SISTEM HACCP", "SISTEM K3", "SISTEM MANAJEMEN LINGKUNGAN", "SISTEM MANAJEMEN KEAMANAN PANGAN"));
					} else {
						$pelanggan = $pelanggan->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
					}
				}
				// ->count('rpt_uji_kalibrasi.nama_pelanggan');
				$pelanggan1 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '05');
				if ($kode_uji != "ALL") {
					if ($kode_uji == "OLD") {
						$pelanggan1 = $pelanggan1->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("PRODUK", "SISTEM MANAJEMEN MUTU", "INDUSTRI HIJAU", "PROFESI", "EKOLABEL", "SKEM", "SISTEM HACCP", "SISTEM K3", "SISTEM MANAJEMEN LINGKUNGAN", "SISTEM MANAJEMEN KEAMANAN PANGAN"));
					} else {
						$pelanggan1 = $pelanggan1->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
					}
				}
				$pelanggan2 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '05');
				if ($kode_uji != "ALL") {
					if ($kode_uji == "OLD") {
						$pelanggan2 = $pelanggan2->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("PRODUK", "SISTEM MANAJEMEN MUTU", "INDUSTRI HIJAU", "PROFESI", "EKOLABEL", "SKEM", "SISTEM HACCP", "SISTEM K3", "SISTEM MANAJEMEN LINGKUNGAN", "SISTEM MANAJEMEN KEAMANAN PANGAN"));
					} else {
						$pelanggan2 = $pelanggan2->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
					}
				}


				$order = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(id_pengajuan) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '05');
				if ($kode_uji != "ALL") {
					if ($kode_uji == "OLD") {
						$order = $order->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("PRODUK", "SISTEM MANAJEMEN MUTU", "INDUSTRI HIJAU", "PROFESI", "EKOLABEL", "SKEM", "SISTEM HACCP", "SISTEM K3", "SISTEM MANAJEMEN LINGKUNGAN", "SISTEM MANAJEMEN KEAMANAN PANGAN"));
					} else {
						$order = $order->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
					}
				}


				$sample = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(jml_sample) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '05');
				if ($kode_uji != "ALL") {
					if ($kode_uji == "OLD") {
						$sample = $sample->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("PRODUK", "SISTEM MANAJEMEN MUTU", "INDUSTRI HIJAU", "PROFESI", "EKOLABEL", "SKEM", "SISTEM HACCP", "SISTEM K3", "SISTEM MANAJEMEN LINGKUNGAN", "SISTEM MANAJEMEN KEAMANAN PANGAN"));
					} else {
						$sample = $sample->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
					}
				}

				$target = DB::table('tbl_jns_uji')
					->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
					->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
					->where('tbl_jns_uji.id_satker', $idsatker)
					->where('tbl_jns_uji.kode_uji', '05');

				$hasil = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '05');
				if ($kode_uji != "ALL") {
					if ($kode_uji == "OLD") {
						$hasil = $hasil->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("PRODUK", "SISTEM MANAJEMEN MUTU", "INDUSTRI HIJAU", "PROFESI", "EKOLABEL", "SKEM", "SISTEM HACCP", "SISTEM K3", "SISTEM MANAJEMEN LINGKUNGAN", "SISTEM MANAJEMEN KEAMANAN PANGAN"));
					} else {
						$hasil = $hasil->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
					}
				}

			}
		}

		if ($metode != "0") {

			$pengajuanf->where('rpt_uji_kalibrasi.st', $metode);

			$pnbp->where('rpt_uji_kalibrasi.st', $metode);



			$hasil->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan1->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan2->where('rpt_uji_kalibrasi.st', $metode);

			$order->where('rpt_uji_kalibrasi.st', $metode);

			$sample->where('rpt_uji_kalibrasi.st', $metode);

		}

		if ($based != "") {
			//dd('01');
			if ($based == "order") {

				$pengajuanf->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$pelanggan2->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));

			}
			if ($based == "selesai") {
				$pengajuanf->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$pelanggan2->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));
			}
			if ($based == "bayar") {
				$pengajuanf->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));
			}
		}

		$pengajuanf->groupBy('rpt_uji_kalibrasi.id_pengajuan');

		$pengajuan = $pengajuanf->get();
		$pnbp = $pnbp->get();
		$order = $order->get();
		$sample = $sample->get();
		$pelanggan = $pelanggan->get();
		$pnbp = $pnbp[0]->count;
		$order = $order[0]->count;
		$sample = $sample[0]->count;
		$pelanggan = $pelanggan[0]->count;
		$pelanggan1 = $pelanggan1->get();
		$pelanggan1 = $pelanggan1[0]->count;
		$pelanggan2 = $pelanggan2->get();
		$pelanggan2 = $pelanggan2[0]->count;
		$target = $target->get();
		$hasil = $hasil->get();
		$target = $target[0]->count;
		$hasil = $hasil[0]->count;

		if ($sample == null) {
			$sample = 0;
		}
		if ($pelanggan == null) {
			$pelanggan = 0;
		}
		if ($order == null) {
			$order = 0;
		}
		if ($pnbp == null) {
			$pnbp = 0;
		}
		//dd($pengajuan);
		if ($request->has('export')) {
			switch ($request->input('export')) {
				case 'xls':
					$namaFile = "Laporan Non-Transaksi Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
					$user = User::find(Auth::user()->id);
					$file = Excel::download(new LaporanNonTransaksi($user->name, $request->tgl1, $request->tgl2, $pengajuan, '05'), $namaFile);

					return $file;
					break;
				case 'pdf':
					$user = User::find(Auth::user()->id);
					$namaFile = "Laporan-Transaksi-Pengujian-Periode-" . $request->tgl1 . "-sd-" . $request->tgl2 . ".pdf";
					$pdf = PDF::loadview('dasboard/pdf-depan1', ['pengajuan' => $pengajuan, 'tgl' => date('d-m-Y'), 'periode' => $tgl1 . "  hingga  " . $tgl2, 'oleh' => $user->name]);
					$pdf->setPaper('legal', 'landscape');
					$pdf->setWarnings(false);
					return $pdf->download($namaFile);
					break;
				default:
					die('notfound');
					break;
			}
		} else {
			//dd('03');
			$view = view('dasboard/depan3', [
				'pengajuan' => $pengajuan,
				'kode' => $kode,
				'based' => $based,
				'satker' => $satker,
				'pnbp' => $pnbp,
				'target' => $target,
				'hasil' => $hasil,
				'order' => $order,
				'pelanggan' => $pelanggan,
				'pelanggan1' => $pelanggan1,
				'pelanggan2' => $pelanggan2,
				'idsatker' => $idsatker,
				'sample' => $sample,
				'tgl1' => $tgl1,
				'tgl2' => $tgl2,
				'metode' => $metode,
				'kode_uji' => $kode_uji

			]);
			return $view;
		}
	}
	public function depan4(Request $request)
	{
		$level = Session::get('_LEVEL_NAME');
		$user_id = Auth::user()->id;
		$akses = Session::get('_AKSES');
		$role_id = Session::get('_ROLEID');
		$satker = DB::table('tbl_satuankerja')->whereNull('deleted_at')->get();
		$idsatker = Session::get('_ID_SATKER');
		$kode = base64_encode($idsatker);
		//dd($kode);
		$based = "order";
		if ($request->has('based')) {
			$based = $request->input('based');
			session(['rpt1-based' => $based]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-based')) {
				$based = $request->session()->get('rpt1-based', 'order');
			}
		}

		if ($request->has('idsatker')) {
			$idsatker = $request->input('idsatker');
			session(['idsatker' => $idsatker]); //save to session
		} else {
			//load from session
			if ($request->session()->has('idsatker')) {
				$idsatker = $request->session()->get('idsatker', 'All');
			}
		}
		//dd($idsatker);
		$tgl1 = date('01-m-Y'); //awal bulan
		if ($request->has('tgl1')) {
			$tgl1 = $request->input('tgl1');
			session(['rpt1-tgl1' => $tgl1]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-tgl1')) {
				$tgl1 = $request->session()->get('rpt1-tgl1', date('01-m-Y'));
			}
		}

		$tgl2 = date('t-m-Y');  //akhir bulan
		if ($request->has('tgl2')) {
			$tgl2 = $request->input('tgl2');
			session(['rpt1-tgl2' => $tgl2]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-tgl2')) {
				$tgl2 = $request->session()->get('rpt1-tgl2', date('t-m-Y'));
			}
		}

		$metode = "0";
		if ($request->has('metode')) {
			$metode = $request->input('metode');
			session(['metode' => $metode]); //save to session
		} else {
			//load from session
			if ($request->session()->has('metode')) {
				$metode = $request->session()->get('metode', '0');
			}
		}

		//dd($tgl2);
		//DB::enableQueryLog();
		if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai' || substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' || substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI' || substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Manajer Lembaga') {
			$select = array('rpt_uji_kalibrasi.*', 'tbl_satuankerja.*');
			//$join = 'tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker';

			$pengajuanf = DB::table('rpt_uji_kalibrasi')
				->select($select)
				->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '06');

			$pnbp = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(total_bayar) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '06');

			$pelanggan = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('kode_uji', '06');

			$order = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(id_pengajuan) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '06');

			$sample = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(jml_sample) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '06');

			$target = DB::table('tbl_jns_uji')
				->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
				->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
				->where('tbl_jns_uji.id_satker', $idsatker)
				->where('tbl_jns_uji.kode_uji', '06');

			$hasil = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(total_bayar) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '06');
			$pelanggan1 = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
				->where('kode_uji', '06');
			$pelanggan2 = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
				->where('kode_uji', '06');
		} else {

			$select = array('rpt_uji_kalibrasi.*', 'tbl_satuankerja.*');
			//	$join = 'tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker';
			if ($idsatker == 'All') {
				// dd($idsatker);				 
				$pengajuanf = DB::table('rpt_uji_kalibrasi')
					->select($select)
					->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
					->where('rpt_uji_kalibrasi.kode_uji', '06');

				$pnbp = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '06');

				$pelanggan = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					// ->distinct()
					->where('kode_uji', '06');
				//->count('rpt_uji_kalibrasi.nama_pelanggan');

				$order = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(id_pengajuan) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '06');

				$sample = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(jml_sample) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '06');

				$pelanggan1 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
					->where('kode_uji', '06');

				$pelanggan2 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
					->where('kode_uji', '06');

				$target = DB::table('tbl_jns_uji')
					->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
					->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
					//->where('tbl_jns_uji.id_satker', $idsatker)							
					->where('tbl_jns_uji.kode_uji', '06');

				$hasil = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					//  ->where('rpt_uji_kalibrasi.id_satker', $idsatker)							
					->where('rpt_uji_kalibrasi.kode_uji', '06');

			} else {
				$pengajuanf = DB::table('rpt_uji_kalibrasi')
					->select($select)
					->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '06');

				$pnbp = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '06');

				$pelanggan = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('kode_uji', '06')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker);
				// ->count('rpt_uji_kalibrasi.nama_pelanggan');
				$pelanggan1 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
					->where('kode_uji', '06');
				$pelanggan2 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
					->where('kode_uji', '06');


				$order = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(id_pengajuan) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '06');


				$sample = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(jml_sample) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '06');


				$target = DB::table('tbl_jns_uji')
					->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
					->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
					->where('tbl_jns_uji.id_satker', $idsatker)
					->where('tbl_jns_uji.kode_uji', '06');

				$hasil = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '06');

			}
		}

		if ($metode != "0") {

			$pengajuanf->where('rpt_uji_kalibrasi.st', $metode);

			$pnbp->where('rpt_uji_kalibrasi.st', $metode);



			$hasil->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan1->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan2->where('rpt_uji_kalibrasi.st', $metode);

			$order->where('rpt_uji_kalibrasi.st', $metode);

			$sample->where('rpt_uji_kalibrasi.st', $metode);

		}

		if ($based != "") {
			//dd('01');
			if ($based == "order") {

				$pengajuanf->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));

			}
			if ($based == "selesai") {
				$pengajuanf->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));
			}
			if ($based == "bayar") {
				$pengajuanf->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));
			}
		}

		$pengajuanf->groupBy('rpt_uji_kalibrasi.id_pengajuan');

		$pengajuan = $pengajuanf->get();
		$pnbp = $pnbp->get();
		$order = $order->get();
		$sample = $sample->get();
		$pelanggan = $pelanggan->get();
		$pnbp = $pnbp[0]->count;
		$order = $order[0]->count;
		$sample = $sample[0]->count;
		$pelanggan = $pelanggan[0]->count;
		$pelanggan1 = $pelanggan1->get();
		$pelanggan1 = $pelanggan1[0]->count;
		$pelanggan2 = $pelanggan2->get();
		$pelanggan2 = $pelanggan2[0]->count;
		$target = $target->get();
		$hasil = $hasil->get();
		$target = $target[0]->count;
		$hasil = $hasil[0]->count;

		if ($sample == null) {
			$sample = 0;
		}
		if ($pelanggan == null) {
			$pelanggan = 0;
		}
		if ($order == null) {
			$order = 0;
		}
		if ($pnbp == null) {
			$pnbp = 0;
		}

		if ($request->has('export')) {
			switch ($request->input('export')) {
				case 'xls':
					$namaFile = "Laporan Non-Transaksi Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
					$user = User::find(Auth::user()->id);
					$file = Excel::download(new LaporanNonTransaksi($user->name, $request->tgl1, $request->tgl2, $pengajuan, '06'), $namaFile);

					return $file;
					break;
				case 'pdf':
					$user = User::find(Auth::user()->id);
					$namaFile = "Laporan-Transaksi-Pengujian-Periode-" . $request->tgl1 . "-sd-" . $request->tgl2 . ".pdf";
					$pdf = PDF::loadview('dasboard/pdf-depan1', ['pengajuan' => $pengajuan, 'tgl' => date('d-m-Y'), 'periode' => $tgl1 . "  hingga  " . $tgl2, 'oleh' => $user->name]);
					$pdf->setPaper('legal', 'landscape');
					$pdf->setWarnings(false);
					return $pdf->download($namaFile);
					break;
				default:
					die('notfound');
					break;
			}
		} else {
			$view = view('dasboard/depan4', [
				'pengajuan' => $pengajuan,
				'kode' => $kode,
				'based' => $based,
				'satker' => $satker,
				'pnbp' => $pnbp,
				'target' => $target,
				'hasil' => $hasil,
				'order' => $order,
				'pelanggan' => $pelanggan,
				'pelanggan1' => $pelanggan1,
				'pelanggan2' => $pelanggan2,
				'idsatker' => $idsatker,
				'sample' => $sample,
				'tgl1' => $tgl1,
				'tgl2' => $tgl2,
				'metode' => $metode

			]);
			return $view;
		}
	}
	public function depan5(Request $request)
	{
		//dd('05');
		$level = Session::get('_LEVEL_NAME');
		$user_id = Auth::user()->id;
		$akses = Session::get('_AKSES');
		$role_id = Session::get('_ROLEID');
		$satker = DB::table('tbl_satuankerja')->whereNull('deleted_at')->get();
		$idsatker = Session::get('_ID_SATKER');
		$kode = base64_encode($idsatker);
		//dd($kode);
		$based = "order";
		if ($request->has('based')) {
			$based = $request->input('based');
			session(['rpt1-based' => $based]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-based')) {
				$based = $request->session()->get('rpt1-based', 'order');
			}
		}

		if ($request->has('idsatker')) {
			$idsatker = $request->input('idsatker');
			session(['idsatker' => $idsatker]); //save to session
		} else {
			//load from session
			if ($request->session()->has('idsatker')) {
				$idsatker = $request->session()->get('idsatker', 'All');
			}
		}
		//dd($idsatker);
		$tgl1 = date('01-m-Y'); //awal bulan
		if ($request->has('tgl1')) {
			$tgl1 = $request->input('tgl1');
			session(['rpt1-tgl1' => $tgl1]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-tgl1')) {
				$tgl1 = $request->session()->get('rpt1-tgl1', date('01-m-Y'));
			}
		}

		$tgl2 = date('t-m-Y');  //akhir bulan
		if ($request->has('tgl2')) {
			$tgl2 = $request->input('tgl2');
			session(['rpt1-tgl2' => $tgl2]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-tgl2')) {
				$tgl2 = $request->session()->get('rpt1-tgl2', date('t-m-Y'));
			}
		}

		$metode = "0";
		if ($request->has('metode')) {
			$metode = $request->input('metode');
			session(['metode' => $metode]); //save to session
		} else {
			//load from session
			if ($request->session()->has('metode')) {
				$metode = $request->session()->get('metode', '0');
			}
		}

		//dd($tgl2);
		//DB::enableQueryLog();
		if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai' || substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' || substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI' || substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Manajer Lembaga') {
			$select = array('rpt_uji_kalibrasi.*', 'tbl_satuankerja.*');
			//$join = 'tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker';

			$pengajuanf = DB::table('rpt_uji_kalibrasi')
				->select($select)
				->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '07');

			$pnbp = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(total_bayar) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '07');

			$pelanggan = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('kode_uji', '07');

			$order = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(id_pengajuan) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '07');

			$sample = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(jml_sample) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '07');

			$target = DB::table('tbl_jns_uji')
				->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
				->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
				->where('tbl_jns_uji.id_satker', $idsatker)
				->where('tbl_jns_uji.kode_uji', '07');

			$hasil = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(total_bayar) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '07');
			$pelanggan1 = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
				->where('kode_uji', '07');
			$pelanggan2 = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
				->where('kode_uji', '07');

		} else {

			$select = array('rpt_uji_kalibrasi.*', 'tbl_satuankerja.*');
			//	$join = 'tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker';
			if ($idsatker == 'All') {
				// dd($idsatker);				 
				$pengajuanf = DB::table('rpt_uji_kalibrasi')
					->select($select)
					->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
					->where('rpt_uji_kalibrasi.kode_uji', '07');

				$pnbp = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '07');

				$pelanggan = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					// ->distinct()
					->where('kode_uji', '07');
				//->count('rpt_uji_kalibrasi.nama_pelanggan');
				$pelanggan1 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
					->where('kode_uji', '07');
				$pelanggan2 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
					->where('kode_uji', '07');

				$order = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(id_pengajuan) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '07');

				$sample = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(jml_sample) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '07');

				$target = DB::table('tbl_jns_uji')
					->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
					->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
					// ->where('tbl_jns_uji.id_satker', $idsatker)							
					->where('tbl_jns_uji.kode_uji', '07');

				$hasil = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					//  ->where('rpt_uji_kalibrasi.id_satker', $idsatker)							
					->where('rpt_uji_kalibrasi.kode_uji', '07');

				//dd($pnbp);
			} else {
				$pengajuanf = DB::table('rpt_uji_kalibrasi')
					->select($select)
					->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '07');

				$pnbp = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '07');

				$pelanggan = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('kode_uji', '07')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker);
				// ->count('rpt_uji_kalibrasi.nama_pelanggan');
				$pelanggan1 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
					->where('kode_uji', '07');
				$pelanggan2 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
					->where('kode_uji', '07');

				$order = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(id_pengajuan) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '07');

				$sample = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(jml_sample) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '07');


				$target = DB::table('tbl_jns_uji')
					->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
					->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
					->where('tbl_jns_uji.id_satker', $idsatker)
					->where('tbl_jns_uji.kode_uji', '07');

				$hasil = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '07');

			}
		}

		if ($metode != "0") {

			$pengajuanf->where('rpt_uji_kalibrasi.st', $metode);

			$pnbp->where('rpt_uji_kalibrasi.st', $metode);



			$hasil->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan1->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan2->where('rpt_uji_kalibrasi.st', $metode);

			$order->where('rpt_uji_kalibrasi.st', $metode);

			$sample->where('rpt_uji_kalibrasi.st', $metode);

		}

		if ($based != "") {
			//dd('01');
			if ($based == "order") {

				$pengajuanf->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));

			}
			if ($based == "selesai") {
				$pengajuanf->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));
			}
			if ($based == "bayar") {
				$pengajuanf->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));
			}
		}

		$pengajuanf->groupBy('rpt_uji_kalibrasi.id_pengajuan');

		$pengajuan = $pengajuanf->get();
		$pnbp = $pnbp->get();
		$order = $order->get();
		$sample = $sample->get();
		$pelanggan = $pelanggan->get();
		$pnbp = $pnbp[0]->count;
		$order = $order[0]->count;
		$sample = $sample[0]->count;
		$pelanggan = $pelanggan[0]->count;
		$pelanggan1 = $pelanggan1->get();
		$pelanggan1 = $pelanggan1[0]->count;
		$pelanggan2 = $pelanggan2->get();
		$pelanggan2 = $pelanggan2[0]->count;
		$target = $target->get();
		$hasil = $hasil->get();
		$target = $target[0]->count;
		$hasil = $hasil[0]->count;

		if ($sample == null) {
			$sample = 0;
		}
		if ($pelanggan == null) {
			$pelanggan = 0;
		}
		if ($order == null) {
			$order = 0;
		}
		if ($pnbp == null) {
			$pnbp = 0;
		}

		if ($request->has('export')) {
			switch ($request->input('export')) {
				case 'xls':
					$namaFile = "Laporan Non-Transaksi Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
					$user = User::find(Auth::user()->id);
					$file = Excel::download(new LaporanNonTransaksi($user->name, $request->tgl1, $request->tgl2, $pengajuan, '07'), $namaFile);

					return $file;
					break;
				case 'pdf':
					$user = User::find(Auth::user()->id);
					$namaFile = "Laporan-Transaksi-Pengujian-Periode-" . $request->tgl1 . "-sd-" . $request->tgl2 . ".pdf";
					$pdf = PDF::loadview('dasboard/pdf-depan1', ['pengajuan' => $pengajuan, 'tgl' => date('d-m-Y'), 'periode' => $tgl1 . "  hingga  " . $tgl2, 'oleh' => $user->name]);
					$pdf->setPaper('legal', 'landscape');
					$pdf->setWarnings(false);
					return $pdf->download($namaFile);
					break;
				default:
					die('notfound');
					break;
			}
		} else {
			$view = view('dasboard/depan5', [
				'pengajuan' => $pengajuan,
				'kode' => $kode,
				'based' => $based,
				'satker' => $satker,
				'pnbp' => $pnbp,
				'target' => $target,
				'hasil' => $hasil,
				'order' => $order,
				'pelanggan' => $pelanggan,
				'pelanggan1' => $pelanggan1,
				'pelanggan2' => $pelanggan2,
				'idsatker' => $idsatker,
				'sample' => $sample,
				'tgl1' => $tgl1,
				'tgl2' => $tgl2,
				'metode' => $metode

			]);
			return $view;
		}
	}
	public function depan6(Request $request)
	{
		$level = Session::get('_LEVEL_NAME');
		$user_id = Auth::user()->id;
		$akses = Session::get('_AKSES');
		$role_id = Session::get('_ROLEID');
		$satker = DB::table('tbl_satuankerja')->whereNull('deleted_at')->get();
		$idsatker = Session::get('_ID_SATKER');
		$kode = base64_encode($idsatker);
		//dd($kode);
		$based = "order";
		if ($request->has('based')) {
			$based = $request->input('based');
			session(['rpt1-based' => $based]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-based')) {
				$based = $request->session()->get('rpt1-based', 'order');
			}
		}

		if ($request->has('idsatker')) {
			$idsatker = $request->input('idsatker');
			session(['idsatker' => $idsatker]); //save to session
		} else {
			//load from session
			if ($request->session()->has('idsatker')) {
				$idsatker = $request->session()->get('idsatker', 'All');
			}
		}
		//dd($idsatker);
		$tgl1 = date('01-m-Y'); //awal bulan
		if ($request->has('tgl1')) {
			$tgl1 = $request->input('tgl1');
			session(['rpt1-tgl1' => $tgl1]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-tgl1')) {
				$tgl1 = $request->session()->get('rpt1-tgl1', date('01-m-Y'));
			}
		}

		$tgl2 = date('t-m-Y');  //akhir bulan
		if ($request->has('tgl2')) {
			$tgl2 = $request->input('tgl2');
			session(['rpt1-tgl2' => $tgl2]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-tgl2')) {
				$tgl2 = $request->session()->get('rpt1-tgl2', date('t-m-Y'));
			}
		}

		$metode = "0";
		if ($request->has('metode')) {
			$metode = $request->input('metode');
			session(['metode' => $metode]); //save to session
		} else {
			//load from session
			if ($request->session()->has('metode')) {
				$metode = $request->session()->get('metode', '0');
			}
		}

		//dd($tgl2);
		//DB::enableQueryLog();
		if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai' || substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' || substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI' || substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Manajer Lembaga') {
			$select = array('rpt_uji_kalibrasi.*', 'tbl_satuankerja.*');
			//$join = 'tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker';

			$pengajuanf = DB::table('rpt_uji_kalibrasi')
				->select($select)
				->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '08');

			$pnbp = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(total_bayar) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '08');

			$pelanggan = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '08');

			$order = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(id_pengajuan) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '08');

			$sample = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(jml_sample) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '08');

			$target = DB::table('tbl_jns_uji')
				->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
				->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
				->where('tbl_jns_uji.id_satker', $idsatker)
				->where('tbl_jns_uji.kode_uji', '08');

			$hasil = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(total_bayar) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '08');
			$pelanggan1 = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
				->where('kode_uji', '08');
			$pelanggan2 = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
				->where('kode_uji', '08');


		} else {

			$select = array('rpt_uji_kalibrasi.*', 'tbl_satuankerja.*');
			//	$join = 'tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker';
			if ($idsatker == 'All') {
				// dd($idsatker);				 
				$pengajuanf = DB::table('rpt_uji_kalibrasi')
					->select($select)
					->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
					->where('rpt_uji_kalibrasi.kode_uji', '08');

				$pnbp = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '08');

				$pelanggan = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					// ->distinct()
					->where('kode_uji', '08');
				//->count('rpt_uji_kalibrasi.nama_pelanggan');

				$order = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(id_pengajuan) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '08');

				$sample = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(jml_sample) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '08');

				$target = DB::table('tbl_jns_uji')
					->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
					->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
					// ->where('tbl_jns_uji.id_satker', $idsatker)							
					->where('tbl_jns_uji.kode_uji', '08');

				$hasil = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					// ->where('rpt_uji_kalibrasi.id_satker', $idsatker)							
					->where('rpt_uji_kalibrasi.kode_uji', '08');
				$pelanggan1 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					//	->where('rpt_uji_kalibrasi.id_satker', $idsatker)	
					->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
					->where('kode_uji', '08');
				$pelanggan2 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					//	->where('rpt_uji_kalibrasi.id_satker', $idsatker)	
					->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
					->where('kode_uji', '08');

				//dd($pnbp);
			} else {
				$pengajuanf = DB::table('rpt_uji_kalibrasi')
					->select($select)
					->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '08');

				$pnbp = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '08');

				$pelanggan = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('kode_uji', '08')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker);
				// ->count('rpt_uji_kalibrasi.nama_pelanggan');

				$order = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(id_pengajuan) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '08');


				$sample = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(jml_sample) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '08');

				$target = DB::table('tbl_jns_uji')
					->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
					->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
					->where('tbl_jns_uji.id_satker', $idsatker)
					->where('tbl_jns_uji.kode_uji', '08');

				$hasil = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '08');

				$pelanggan1 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
					->where('kode_uji', '08');

				$pelanggan2 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
					->where('kode_uji', '08');

			}
		}

		if ($metode != "0") {

			$pengajuanf->where('rpt_uji_kalibrasi.st', $metode);

			$pnbp->where('rpt_uji_kalibrasi.st', $metode);



			$hasil->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan1->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan2->where('rpt_uji_kalibrasi.st', $metode);

			$order->where('rpt_uji_kalibrasi.st', $metode);

			$sample->where('rpt_uji_kalibrasi.st', $metode);

		}

		if ($based != "") {
			//dd('01');
			if ($based == "order") {

				$pengajuanf->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));

			}
			if ($based == "selesai") {
				$pengajuanf->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));
			}
			if ($based == "bayar") {
				$pengajuanf->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));
			}
		}

		$pengajuanf->groupBy('rpt_uji_kalibrasi.id_pengajuan');

		$pengajuan = $pengajuanf->get();
		$pnbp = $pnbp->get();
		$order = $order->get();
		$sample = $sample->get();
		$pelanggan = $pelanggan->get();
		$pnbp = $pnbp[0]->count;
		$order = $order[0]->count;
		$sample = $sample[0]->count;
		$pelanggan = $pelanggan[0]->count;
		$pelanggan1 = $pelanggan1->get();
		$pelanggan1 = $pelanggan1[0]->count;
		$pelanggan2 = $pelanggan2->get();
		$pelanggan2 = $pelanggan2[0]->count;
		$target = $target->get();
		$hasil = $hasil->get();
		$target = $target[0]->count;
		$hasil = $hasil[0]->count;

		if ($sample == null) {
			$sample = 0;
		}
		if ($pelanggan == null) {
			$pelanggan = 0;
		}
		if ($order == null) {
			$order = 0;
		}
		if ($pnbp == null) {
			$pnbp = 0;
		}
		//dd($pengajuan);
		if ($request->has('export')) {
			switch ($request->input('export')) {
				case 'xls':
					$namaFile = "Laporan Non-Transaksi Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
					$user = User::find(Auth::user()->id);
					$file = Excel::download(new LaporanNonTransaksi($user->name, $request->tgl1, $request->tgl2, $pengajuan, '08'), $namaFile);

					return $file;
					break;
				case 'pdf':
					$user = User::find(Auth::user()->id);
					$namaFile = "Laporan-Transaksi-Pengujian-Periode-" . $request->tgl1 . "-sd-" . $request->tgl2 . ".pdf";
					$pdf = PDF::loadview('dasboard/pdf-depan1', ['pengajuan' => $pengajuan, 'tgl' => date('d-m-Y'), 'periode' => $tgl1 . "  hingga  " . $tgl2, 'oleh' => $user->name]);
					$pdf->setPaper('legal', 'landscape');
					$pdf->setWarnings(false);
					return $pdf->download($namaFile);
					break;
				default:
					die('notfound');
					break;
			}
		} else {
			$view = view('dasboard/depan6', [
				'pengajuan' => $pengajuan,
				'kode' => $kode,
				'based' => $based,
				'satker' => $satker,
				'pnbp' => $pnbp,
				'target' => $target,
				'hasil' => $hasil,
				'order' => $order,
				'pelanggan' => $pelanggan,
				'pelanggan1' => $pelanggan1,
				'pelanggan2' => $pelanggan2,
				'idsatker' => $idsatker,
				'sample' => $sample,
				'tgl1' => $tgl1,
				'tgl2' => $tgl2,
				'metode' => $metode

			]);
			return $view;
		}
	}
	public function depan7(Request $request)
	{
		$level = Session::get('_LEVEL_NAME');
		$user_id = Auth::user()->id;
		$akses = Session::get('_AKSES');
		$role_id = Session::get('_ROLEID');
		$satker = DB::table('tbl_satuankerja')->whereNull('deleted_at')->get();
		$idsatker = Session::get('_ID_SATKER');
		$kode = base64_encode($idsatker);
		//dd($kode);
		$based = "order";
		if ($request->has('based')) {
			$based = $request->input('based');
			session(['rpt1-based' => $based]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-based')) {
				$based = $request->session()->get('rpt1-based', 'order');
			}
		}

		if ($request->has('idsatker')) {
			$idsatker = $request->input('idsatker');
			session(['idsatker' => $idsatker]); //save to session
		} else {
			//load from session
			if ($request->session()->has('idsatker')) {
				$idsatker = $request->session()->get('idsatker', 'All');
			}
		}
		//dd($idsatker);
		$tgl1 = date('01-m-Y'); //awal bulan
		if ($request->has('tgl1')) {
			$tgl1 = $request->input('tgl1');
			session(['rpt1-tgl1' => $tgl1]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-tgl1')) {
				$tgl1 = $request->session()->get('rpt1-tgl1', date('01-m-Y'));
			}
		}

		$tgl2 = date('t-m-Y');  //akhir bulan
		if ($request->has('tgl2')) {
			$tgl2 = $request->input('tgl2');
			session(['rpt1-tgl2' => $tgl2]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-tgl2')) {
				$tgl2 = $request->session()->get('rpt1-tgl2', date('t-m-Y'));
			}
		}

		$metode = "0";
		if ($request->has('metode')) {
			$metode = $request->input('metode');
			session(['metode' => $metode]); //save to session
		} else {
			//load from session
			if ($request->session()->has('metode')) {
				$metode = $request->session()->get('metode', '0');
			}
		}

		//dd($tgl2);
		//DB::enableQueryLog();
		if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai' || substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' || substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI' || substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Manajer Lembaga') {
			$select = array('rpt_uji_kalibrasi.*', 'tbl_satuankerja.*');
			//$join = 'tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker';

			$pengajuanf = DB::table('rpt_uji_kalibrasi')
				->select($select)
				->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '09');

			$pnbp = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(total_bayar) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '09');

			$pelanggan = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '09');

			$order = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(id_pengajuan) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '09');

			$sample = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(jml_sample) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '09');

			$target = DB::table('tbl_jns_uji')
				->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
				->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
				->where('tbl_jns_uji.id_satker', $idsatker)
				->where('tbl_jns_uji.kode_uji', '09');

			$hasil = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(total_bayar) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '09');
			$pelanggan1 = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
				->where('kode_uji', '09');
			$pelanggan2 = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
				->where('kode_uji', '09');
		} else {

			$select = array('rpt_uji_kalibrasi.*', 'tbl_satuankerja.*');
			//	$join = 'tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker';
			if ($idsatker == 'All') {
				// dd($idsatker);				 
				$pengajuanf = DB::table('rpt_uji_kalibrasi')
					->select($select)
					->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
					->where('rpt_uji_kalibrasi.kode_uji', '09');

				$pnbp = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '09');

				$pelanggan = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					// ->distinct()
					->where('kode_uji', '01');
				//->count('rpt_uji_kalibrasi.nama_pelanggan');

				$order = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(id_pengajuan) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '09');

				$sample = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(jml_sample) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '09');

				$target = DB::table('tbl_jns_uji')
					->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
					->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
					//->where('tbl_jns_uji.id_satker', $idsatker)							
					->where('tbl_jns_uji.kode_uji', '09');

				$hasil = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					//  ->where('rpt_uji_kalibrasi.id_satker', $idsatker)							
					->where('rpt_uji_kalibrasi.kode_uji', '09');
				$pelanggan1 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					//->where('rpt_uji_kalibrasi.id_satker', $idsatker)	
					->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
					->where('kode_uji', '09');
				$pelanggan2 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					//->where('rpt_uji_kalibrasi.id_satker', $idsatker)	
					->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
					->where('kode_uji', '09');

				//dd($pnbp);
			} else {
				$pengajuanf = DB::table('rpt_uji_kalibrasi')
					->select($select)
					->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '09');

				$pnbp = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '09');

				$pelanggan = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('kode_uji', '09')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker);
				// ->count('rpt_uji_kalibrasi.nama_pelanggan');

				$order = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(id_pengajuan) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '09');


				$sample = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(jml_sample) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '09');


				$target = DB::table('tbl_jns_uji')
					->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
					->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
					->where('tbl_jns_uji.id_satker', $idsatker)
					->where('tbl_jns_uji.kode_uji', '09');

				$hasil = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '09');

				$pelanggan1 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
					->where('kode_uji', '09');

				$pelanggan2 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
					->where('kode_uji', '09');

			}
		}

		if ($metode != "0") {

			$pengajuanf->where('rpt_uji_kalibrasi.st', $metode);

			$pnbp->where('rpt_uji_kalibrasi.st', $metode);



			$hasil->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan1->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan2->where('rpt_uji_kalibrasi.st', $metode);

			$order->where('rpt_uji_kalibrasi.st', $metode);

			$sample->where('rpt_uji_kalibrasi.st', $metode);

		}

		if ($based != "") {
			//dd('01');
			if ($based == "order") {

				$pengajuanf->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));

			}
			if ($based == "selesai") {
				$pengajuanf->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));
			}
			if ($based == "bayar") {
				$pengajuanf->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));
			}
		}

		$pengajuanf->groupBy('rpt_uji_kalibrasi.id_pengajuan');

		$pengajuan = $pengajuanf->get();
		$pnbp = $pnbp->get();
		$order = $order->get();
		$sample = $sample->get();
		$pelanggan = $pelanggan->get();
		$pnbp = $pnbp[0]->count;
		$order = $order[0]->count;
		$sample = $sample[0]->count;
		$pelanggan = $pelanggan[0]->count;
		$pelanggan1 = $pelanggan1->get();
		$pelanggan1 = $pelanggan1[0]->count;
		$pelanggan2 = $pelanggan - $pelanggan1;
		$target = $target->get();
		$hasil = $hasil->get();
		$target = $target[0]->count;
		$hasil = $hasil[0]->count;

		if ($sample == null) {
			$sample = 0;
		}

		if ($request->has('export')) {
			switch ($request->input('export')) {
				case 'xls':
					$namaFile = "Laporan Non-Transaksi Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
					$user = User::find(Auth::user()->id);
					$file = Excel::download(new LaporanNonTransaksi($user->name, $request->tgl1, $request->tgl2, $pengajuan, '09'), $namaFile);

					return $file;
					break;
				case 'pdf':
					$user = User::find(Auth::user()->id);
					$namaFile = "Laporan-Transaksi-Pengujian-Periode-" . $request->tgl1 . "-sd-" . $request->tgl2 . ".pdf";
					$pdf = PDF::loadview('dasboard/pdf-depan1', ['pengajuan' => $pengajuan, 'tgl' => date('d-m-Y'), 'periode' => $tgl1 . "  hingga  " . $tgl2, 'oleh' => $user->name]);
					$pdf->setPaper('legal', 'landscape');
					$pdf->setWarnings(false);
					return $pdf->download($namaFile);
					break;
				default:
					die('notfound');
					break;
			}
		} else {
			$view = view('dasboard/depan7', [
				'pengajuan' => $pengajuan,
				'kode' => $kode,
				'based' => $based,
				'satker' => $satker,
				'pnbp' => $pnbp,
				'target' => $target,
				'hasil' => $hasil,
				'order' => $order,
				'pelanggan' => $pelanggan,
				'pelanggan1' => $pelanggan1,
				'pelanggan2' => $pelanggan2,
				'idsatker' => $idsatker,
				'sample' => $sample,
				'tgl1' => $tgl1,
				'tgl2' => $tgl2,
				'metode' => $metode

			]);
			return $view;
		}
	}
	public function depan8(Request $request)
	{
		$level = Session::get('_LEVEL_NAME');
		$user_id = Auth::user()->id;
		$akses = Session::get('_AKSES');
		$role_id = Session::get('_ROLEID');
		$satker = DB::table('tbl_satuankerja')->whereNull('deleted_at')->get();
		$idsatker = Session::get('_ID_SATKER');
		$kode = base64_encode($idsatker);
		//dd($kode);
		$based = "order";
		if ($request->has('based')) {
			$based = $request->input('based');
			session(['rpt1-based' => $based]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-based')) {
				$based = $request->session()->get('rpt1-based', 'order');
			}
		}

		if ($request->has('idsatker')) {
			$idsatker = $request->input('idsatker');
			session(['idsatker' => $idsatker]); //save to session
		} else {
			//load from session
			if ($request->session()->has('idsatker')) {
				$idsatker = $request->session()->get('idsatker', 'All');
			}
		}
		//dd($idsatker);
		$tgl1 = date('01-m-Y'); //awal bulan
		if ($request->has('tgl1')) {
			$tgl1 = $request->input('tgl1');
			session(['rpt1-tgl1' => $tgl1]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-tgl1')) {
				$tgl1 = $request->session()->get('rpt1-tgl1', date('01-m-Y'));
			}
		}

		$tgl2 = date('t-m-Y');  //akhir bulan
		if ($request->has('tgl2')) {
			$tgl2 = $request->input('tgl2');
			session(['rpt1-tgl2' => $tgl2]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-tgl2')) {
				$tgl2 = $request->session()->get('rpt1-tgl2', date('t-m-Y'));
			}
		}

		$metode = "0";
		if ($request->has('metode')) {
			$metode = $request->input('metode');
			session(['metode' => $metode]); //save to session
		} else {
			//load from session
			if ($request->session()->has('metode')) {
				$metode = $request->session()->get('metode', '0');
			}
		}

		//dd($tgl2);
		//DB::enableQueryLog();
		if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai' || substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' || substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI' || substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Manajer Lembaga') {
			$select = array('rpt_uji_kalibrasi.*', 'tbl_satuankerja.*');
			//$join = 'tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker';

			$pengajuanf = DB::table('rpt_uji_kalibrasi')
				->select($select)
				->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '10');

			$pnbp = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(total_bayar) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '10');

			$pelanggan = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '10');

			$order = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(id_pengajuan) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '10');

			$sample = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(jml_sample) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '10');
			$target = DB::table('tbl_jns_uji')
				->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
				->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
				->where('tbl_jns_uji.id_satker', $idsatker)
				->where('tbl_jns_uji.kode_uji', '10');

			$hasil = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(total_bayar) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '10');
			$pelanggan1 = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
				->where('kode_uji', '10');
			$pelanggan2 = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
				->where('kode_uji', '10');

		} else {

			$select = array('rpt_uji_kalibrasi.*', 'tbl_satuankerja.*');
			//	$join = 'tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker';
			if ($idsatker == 'All') {
				// dd($idsatker);				 
				$pengajuanf = DB::table('rpt_uji_kalibrasi')
					->select($select)
					->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
					->where('rpt_uji_kalibrasi.kode_uji', '10');

				$pnbp = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '10');

				$pelanggan = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					// ->distinct()
					->where('kode_uji', '10');
				//->count('rpt_uji_kalibrasi.nama_pelanggan');

				$order = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(id_pengajuan) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '10');

				$sample = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(jml_sample) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '10');


				$target = DB::table('tbl_jns_uji')
					->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
					->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
					// ->where('tbl_jns_uji.id_satker', $idsatker)							
					->where('tbl_jns_uji.kode_uji', '10');

				$hasil = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					// ->where('rpt_uji_kalibrasi.id_satker', $idsatker)							
					->where('rpt_uji_kalibrasi.kode_uji', '10');

				$pelanggan1 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					//->where('rpt_uji_kalibrasi.id_satker', $idsatker)	
					->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
					->where('kode_uji', '10');

				$pelanggan2 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					//->where('rpt_uji_kalibrasi.id_satker', $idsatker)	
					->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
					->where('kode_uji', '10');


				//dd($pnbp);
			} else {
				$pengajuanf = DB::table('rpt_uji_kalibrasi')
					->select($select)
					->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '10');

				$pnbp = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '10');

				$pelanggan = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('kode_uji', '10')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker);
				// ->count('rpt_uji_kalibrasi.nama_pelanggan');

				$order = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(id_pengajuan) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '10');


				$sample = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(jml_sample) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '10');


				$target = DB::table('tbl_jns_uji')
					->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
					->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
					->where('tbl_jns_uji.id_satker', $idsatker)
					->where('tbl_jns_uji.kode_uji', '10');

				$hasil = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '10');


				$pelanggan1 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
					->where('kode_uji', '10');
				$pelanggan2 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
					->where('kode_uji', '10');

			}
		}

		if ($metode != "0") {

			$pengajuanf->where('rpt_uji_kalibrasi.st', $metode);

			$pnbp->where('rpt_uji_kalibrasi.st', $metode);



			$hasil->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan1->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan2->where('rpt_uji_kalibrasi.st', $metode);

			$order->where('rpt_uji_kalibrasi.st', $metode);

			$sample->where('rpt_uji_kalibrasi.st', $metode);

		}

		if ($based != "") {
			//dd('01');
			if ($based == "order") {

				$pengajuanf->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));

			}
			if ($based == "selesai") {
				$pengajuanf->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));
			}
			if ($based == "bayar") {
				$pengajuanf->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));
			}
		}

		$pengajuanf->groupBy('rpt_uji_kalibrasi.id_pengajuan');

		$pengajuan = $pengajuanf->get();
		$pnbp = $pnbp->get();
		$order = $order->get();
		$sample = $sample->get();
		$pelanggan = $pelanggan->get();
		$pnbp = $pnbp[0]->count;
		$order = $order[0]->count;
		$sample = $sample[0]->count;
		$pelanggan = $pelanggan[0]->count;
		$pelanggan1 = $pelanggan1->get();
		$pelanggan1 = $pelanggan1[0]->count;
		$pelanggan2 = $pelanggan2->get();
		$pelanggan2 = $pelanggan2[0]->count;
		$target = $target->get();
		$hasil = $hasil->get();
		$target = $target[0]->count;
		$hasil = $hasil[0]->count;

		if ($sample == null) {
			$sample = 0;
		}

		if ($request->has('export')) {
			switch ($request->input('export')) {
				case 'xls':
					$namaFile = "Laporan Non-Transaksi Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
					$user = User::find(Auth::user()->id);
					$file = Excel::download(new LaporanNonTransaksi($user->name, $request->tgl1, $request->tgl2, $pengajuan, '10'), $namaFile);

					return $file;
					break;
				case 'pdf':
					$user = User::find(Auth::user()->id);
					$namaFile = "Laporan-Transaksi-Pengujian-Periode-" . $request->tgl1 . "-sd-" . $request->tgl2 . ".pdf";
					$pdf = PDF::loadview('dasboard/pdf-depan1', ['pengajuan' => $pengajuan, 'tgl' => date('d-m-Y'), 'periode' => $tgl1 . "  hingga  " . $tgl2, 'oleh' => $user->name]);
					$pdf->setPaper('legal', 'landscape');
					$pdf->setWarnings(false);
					return $pdf->download($namaFile);
					break;
				default:
					die('notfound');
					break;
			}
		} else {
			$view = view('dasboard/depan8', [
				'pengajuan' => $pengajuan,
				'kode' => $kode,
				'based' => $based,
				'satker' => $satker,
				'pnbp' => $pnbp,
				'target' => $target,
				'hasil' => $hasil,
				'order' => $order,
				'pelanggan' => $pelanggan,
				'pelanggan1' => $pelanggan1,
				'pelanggan2' => $pelanggan2,
				'idsatker' => $idsatker,
				'sample' => $sample,
				'tgl1' => $tgl1,
				'tgl2' => $tgl2,
				'metode' => $metode

			]);
			return $view;
		}
	}
	public function depan9(Request $request)
	{
		$level = Session::get('_LEVEL_NAME');
		$user_id = Auth::user()->id;
		$akses = Session::get('_AKSES');
		$role_id = Session::get('_ROLEID');
		$satker = DB::table('tbl_satuankerja')->whereNull('deleted_at')->get();
		$idsatker = Session::get('_ID_SATKER');
		$kode = base64_encode($idsatker);
		//dd($kode);
		$based = "order";
		if ($request->has('based')) {
			$based = $request->input('based');
			session(['rpt1-based' => $based]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-based')) {
				$based = $request->session()->get('rpt1-based', 'order');
			}
		}

		if ($request->has('idsatker')) {
			$idsatker = $request->input('idsatker');
			session(['idsatker' => $idsatker]); //save to session
		} else {
			//load from session
			if ($request->session()->has('idsatker')) {
				$idsatker = $request->session()->get('idsatker', 'All');
			}
		}
		//dd($idsatker);
		$tgl1 = date('01-m-Y'); //awal bulan
		if ($request->has('tgl1')) {
			$tgl1 = $request->input('tgl1');
			session(['rpt1-tgl1' => $tgl1]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-tgl1')) {
				$tgl1 = $request->session()->get('rpt1-tgl1', date('01-m-Y'));
			}
		}

		$tgl2 = date('t-m-Y');  //akhir bulan
		if ($request->has('tgl2')) {
			$tgl2 = $request->input('tgl2');
			session(['rpt1-tgl2' => $tgl2]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-tgl2')) {
				$tgl2 = $request->session()->get('rpt1-tgl2', date('t-m-Y'));
			}
		}

		$metode = "0";
		if ($request->has('metode')) {
			$metode = $request->input('metode');
			session(['metode' => $metode]); //save to session
		} else {
			//load from session
			if ($request->session()->has('metode')) {
				$metode = $request->session()->get('metode', '0');
			}
		}

		//dd($tgl2);
		//DB::enableQueryLog();
		if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai' || substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' || substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI' || substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Manajer Lembaga') {
			$select = array('rpt_uji_kalibrasi.*', 'tbl_satuankerja.*');
			//$join = 'tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker';

			$pengajuanf = DB::table('rpt_uji_kalibrasi')
				->select($select)
				->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '11');

			$pnbp = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(total_bayar) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '11');

			$pelanggan = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '11');

			$order = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(id_pengajuan) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '11');

			$sample = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(jml_sample) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '11');
			$target = DB::table('tbl_jns_uji')
				->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
				->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
				->where('tbl_jns_uji.id_satker', $idsatker)
				->where('tbl_jns_uji.kode_uji', '11');

			$hasil = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(total_bayar) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '11');

			$pelanggan1 = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
				->where('kode_uji', '11');

			$pelanggan2 = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
				->where('kode_uji', '11');

		} else {

			$select = array('rpt_uji_kalibrasi.*', 'tbl_satuankerja.*');
			//	$join = 'tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker';
			if ($idsatker == 'All') {
				// dd($idsatker);				 
				$pengajuanf = DB::table('rpt_uji_kalibrasi')
					->select($select)
					->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
					->where('rpt_uji_kalibrasi.kode_uji', '11');

				$pnbp = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '11');

				$pelanggan = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '11');

				$order = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(id_pengajuan) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '11');

				$sample = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(jml_sample) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '11');

				$target = DB::table('tbl_jns_uji')
					->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
					->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
					// ->where('tbl_jns_uji.id_satker', $idsatker)							
					->where('tbl_jns_uji.kode_uji', '11');

				$hasil = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					//  ->where('rpt_uji_kalibrasi.id_satker', $idsatker)							
					->where('rpt_uji_kalibrasi.kode_uji', '11');


				$pelanggan1 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					//->where('rpt_uji_kalibrasi.id_satker', $idsatker)	
					->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
					->where('kode_uji', '11');
				$pelanggan2 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					//->where('rpt_uji_kalibrasi.id_satker', $idsatker)	
					->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
					->where('kode_uji', '11');

				//dd($pnbp);
			} else {
				$pengajuanf = DB::table('rpt_uji_kalibrasi')
					->select($select)
					->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '11');

				$pnbp = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '11');

				$pelanggan = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('kode_uji', '11')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker);
				// ->count('rpt_uji_kalibrasi.nama_pelanggan');

				$order = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(id_pengajuan) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '11');


				$sample = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(jml_sample) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '11');

				$target = DB::table('tbl_jns_uji')
					->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
					->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
					->where('tbl_jns_uji.id_satker', $idsatker)
					->where('tbl_jns_uji.kode_uji', '11');

				$hasil = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '11');


				$pelanggan1 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
					->where('kode_uji', '11');
				$pelanggan2 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
					->where('kode_uji', '11');

			}
		}

		if ($metode != "0") {

			$pengajuanf->where('rpt_uji_kalibrasi.st', $metode);

			$pnbp->where('rpt_uji_kalibrasi.st', $metode);



			$hasil->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan1->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan2->where('rpt_uji_kalibrasi.st', $metode);

			$order->where('rpt_uji_kalibrasi.st', $metode);

			$sample->where('rpt_uji_kalibrasi.st', $metode);

		}

		if ($based != "") {
			//dd('01');
			if ($based == "order") {

				$pengajuanf->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));

			}
			if ($based == "selesai") {
				$pengajuanf->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));
			}
			if ($based == "bayar") {
				$pengajuanf->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));
			}
		}

		$pengajuanf->groupBy('rpt_uji_kalibrasi.id_pengajuan');

		$pengajuan = $pengajuanf->get();
		$pnbp = $pnbp->get();
		$order = $order->get();
		$sample = $sample->get();
		$pnbp = $pnbp[0]->count;
		$order = $order[0]->count;
		$sample = $sample[0]->count;
		$pelanggan = $pelanggan->get();
		$pelanggan = $pelanggan[0]->count;
		$pelanggan1 = $pelanggan1->get();
		$pelanggan1 = $pelanggan1[0]->count;
		$pelanggan2 = $pelanggan2->get();
		$pelanggan2 = $pelanggan2[0]->count;
		$target = $target->get();
		$hasil = $hasil->get();
		$target = $target[0]->count;
		$hasil = $hasil[0]->count;

		if ($sample == null) {
			$sample = 0;
		}

		if ($request->has('export')) {
			switch ($request->input('export')) {
				case 'xls':
					$namaFile = "Laporan Non-Transaksi Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
					$user = User::find(Auth::user()->id);
					$file = Excel::download(new LaporanNonTransaksi($user->name, $request->tgl1, $request->tgl2, $pengajuan, '11'), $namaFile);

					return $file;
					break;
				case 'pdf':
					$user = User::find(Auth::user()->id);
					$namaFile = "Laporan-Transaksi-Pengujian-Periode-" . $request->tgl1 . "-sd-" . $request->tgl2 . ".pdf";
					$pdf = PDF::loadview('dasboard/pdf-depan1', ['pengajuan' => $pengajuan, 'tgl' => date('d-m-Y'), 'periode' => $tgl1 . "  hingga  " . $tgl2, 'oleh' => $user->name]);
					$pdf->setPaper('legal', 'landscape');
					$pdf->setWarnings(false);
					return $pdf->download($namaFile);
					break;
				default:
					die('notfound');
					break;
			}
		} else {
			$view = view('dasboard/depan9', [
				'pengajuan' => $pengajuan,
				'kode' => $kode,
				'based' => $based,
				'satker' => $satker,
				'pnbp' => $pnbp,
				'target' => $target,
				'hasil' => $hasil,
				'order' => $order,
				'pelanggan' => $pelanggan,
				'pelanggan1' => $pelanggan1,
				'pelanggan2' => $pelanggan2,
				'idsatker' => $idsatker,
				'sample' => $sample,
				'tgl1' => $tgl1,
				'tgl2' => $tgl2,
				'metode' => $metode

			]);
			return $view;
		}
	}
	public function depan10(Request $request)
	{
		$level = Session::get('_LEVEL_NAME');
		$user_id = Auth::user()->id;
		$akses = Session::get('_AKSES');
		$role_id = Session::get('_ROLEID');
		$satker = DB::table('tbl_satuankerja')->whereNull('deleted_at')->get();
		$idsatker = Session::get('_ID_SATKER');
		$kode = base64_encode($idsatker);
		//dd($kode);
		$based = "order";
		if ($request->has('based')) {
			$based = $request->input('based');
			session(['rpt1-based' => $based]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-based')) {
				$based = $request->session()->get('rpt1-based', 'order');
			}
		}

		if ($request->has('idsatker')) {
			$idsatker = $request->input('idsatker');
			session(['idsatker' => $idsatker]); //save to session
		} else {
			//load from session
			if ($request->session()->has('idsatker')) {
				$idsatker = $request->session()->get('idsatker', 'All');
			}
		}
		//dd($idsatker);
		$tgl1 = date('01-m-Y'); //awal bulan
		if ($request->has('tgl1')) {
			$tgl1 = $request->input('tgl1');
			session(['rpt1-tgl1' => $tgl1]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-tgl1')) {
				$tgl1 = $request->session()->get('rpt1-tgl1', date('01-m-Y'));
			}
		}

		$tgl2 = date('t-m-Y');  //akhir bulan
		if ($request->has('tgl2')) {
			$tgl2 = $request->input('tgl2');
			session(['rpt1-tgl2' => $tgl2]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-tgl2')) {
				$tgl2 = $request->session()->get('rpt1-tgl2', date('t-m-Y'));
			}
		}

		$metode = "0";
		if ($request->has('metode')) {
			$metode = $request->input('metode');
			session(['metode' => $metode]); //save to session
		} else {
			//load from session
			if ($request->session()->has('metode')) {
				$metode = $request->session()->get('metode', '0');
			}
		}

		//dd($tgl2);
		//DB::enableQueryLog();
		if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai' || substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' || substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI' || substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Manajer Lembaga') {
			$select = array('rpt_uji_kalibrasi.*', 'tbl_satuankerja.*');
			//$join = 'tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker';

			$pengajuanf = DB::table('rpt_uji_kalibrasi')
				->select($select)
				->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '12');

			$pnbp = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(total_bayar) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '12');

			$pelanggan = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '12');

			$order = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(id_pengajuan) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '12');

			$sample = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(jml_sample) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '12');

			$target = DB::table('tbl_jns_uji')
				->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
				->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
				->where('tbl_jns_uji.id_satker', $idsatker)
				->where('tbl_jns_uji.kode_uji', '12');

			$hasil = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(total_bayar) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '12');
			$pelanggan1 = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
				->where('kode_uji', '12');
			$pelanggan2 = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
				->where('kode_uji', '12');

		} else {

			$select = array('rpt_uji_kalibrasi.*', 'tbl_satuankerja.*');
			//	$join = 'tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker';
			if ($idsatker == 'All') {
				// dd($idsatker);				 
				$pengajuanf = DB::table('rpt_uji_kalibrasi')
					->select($select)
					->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
					->where('rpt_uji_kalibrasi.kode_uji', '12');

				$pnbp = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '12');

				$pelanggan = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					// ->distinct()
					->where('kode_uji', '12');
				//->count('rpt_uji_kalibrasi.nama_pelanggan');
				$pelanggan1 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
					->where('kode_uji', '12');
				$pelanggan2 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
					->where('kode_uji', '12');

				$order = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(id_pengajuan) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '12');

				$sample = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(jml_sample) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '12');


				$target = DB::table('tbl_jns_uji')
					->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
					->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
					//->where('tbl_jns_uji.id_satker', $idsatker)							
					->where('tbl_jns_uji.kode_uji', '12');

				$hasil = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					//  ->where('rpt_uji_kalibrasi.id_satker', $idsatker)							
					->where('rpt_uji_kalibrasi.kode_uji', '12');


				//dd($pnbp);
			} else {
				$pengajuanf = DB::table('rpt_uji_kalibrasi')
					->select($select)
					->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '12');

				$pnbp = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '12');

				$pelanggan = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('kode_uji', '12')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker);
				// ->count('rpt_uji_kalibrasi.nama_pelanggan');
				$pelanggan1 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
					->where('kode_uji', '12');
				$pelanggan2 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
					->where('kode_uji', '12');


				$order = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(id_pengajuan) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '12');


				$sample = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(jml_sample) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '12');


				$target = DB::table('tbl_jns_uji')
					->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
					->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
					->where('tbl_jns_uji.id_satker', $idsatker)
					->where('tbl_jns_uji.kode_uji', '12');

				$hasil = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '12');

			}
		}

		if ($metode != "0") {

			$pengajuanf->where('rpt_uji_kalibrasi.st', $metode);

			$pnbp->where('rpt_uji_kalibrasi.st', $metode);



			$hasil->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan1->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan2->where('rpt_uji_kalibrasi.st', $metode);

			$order->where('rpt_uji_kalibrasi.st', $metode);

			$sample->where('rpt_uji_kalibrasi.st', $metode);

		}

		if ($based != "") {
			//dd('01');
			if ($based == "order") {

				$pengajuanf->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));

			}
			if ($based == "selesai") {
				$pengajuanf->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));
			}
			if ($based == "bayar") {
				$pengajuanf->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));
			}
		}

		$pengajuanf->groupBy('rpt_uji_kalibrasi.id_pengajuan');

		$pengajuan = $pengajuanf->get();
		$pnbp = $pnbp->get();
		$order = $order->get();
		$sample = $sample->get();
		$pelanggan = $pelanggan->get();
		$pnbp = $pnbp[0]->count;
		$order = $order[0]->count;
		$sample = $sample[0]->count;
		$pelanggan = $pelanggan[0]->count;
		$pelanggan1 = $pelanggan1->get();
		$pelanggan1 = $pelanggan1[0]->count;
		$pelanggan2 = $pelanggan2->get();
		$pelanggan2 = $pelanggan2[0]->count;
		$target = $target->get();
		$hasil = $hasil->get();
		$target = $target[0]->count;
		$hasil = $hasil[0]->count;

		if ($sample == null) {
			$sample = 0;
		}

		if ($request->has('export')) {
			switch ($request->input('export')) {
				case 'xls':
					$namaFile = "Laporan Non-Transaksi Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
					$user = User::find(Auth::user()->id);
					$file = Excel::download(new LaporanNonTransaksi($user->name, $request->tgl1, $request->tgl2, $pengajuan, '12'), $namaFile);

					return $file;
					break;
				case 'pdf':
					$user = User::find(Auth::user()->id);
					$namaFile = "Laporan-Transaksi-Pengujian-Periode-" . $request->tgl1 . "-sd-" . $request->tgl2 . ".pdf";
					$pdf = PDF::loadview('dasboard/pdf-depan1', ['pengajuan' => $pengajuan, 'tgl' => date('d-m-Y'), 'periode' => $tgl1 . "  hingga  " . $tgl2, 'oleh' => $user->name]);
					$pdf->setPaper('legal', 'landscape');
					$pdf->setWarnings(false);
					return $pdf->download($namaFile);
					break;
				default:
					die('notfound');
					break;
			}
		} else {
			$view = view('dasboard/depan10', [
				'pengajuan' => $pengajuan,
				'kode' => $kode,
				'based' => $based,
				'satker' => $satker,
				'pnbp' => $pnbp,
				'target' => $target,
				'hasil' => $hasil,
				'order' => $order,
				'pelanggan' => $pelanggan,
				'pelanggan1' => $pelanggan1,
				'pelanggan2' => $pelanggan2,
				'idsatker' => $idsatker,
				'sample' => $sample,
				'tgl1' => $tgl1,
				'tgl2' => $tgl2,
				'metode' => $metode

			]);
			return $view;
		}
	}
	public function depan11(Request $request)
	{
		$level = Session::get('_LEVEL_NAME');
		$user_id = Auth::user()->id;
		$akses = Session::get('_AKSES');
		$role_id = Session::get('_ROLEID');
		$satker = DB::table('tbl_satuankerja')->whereNull('deleted_at')->get();
		$idsatker = Session::get('_ID_SATKER');
		$kode = base64_encode($idsatker);
		//dd($kode);
		$based = "order";
		if ($request->has('based')) {
			$based = $request->input('based');
			session(['rpt1-based' => $based]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-based')) {
				$based = $request->session()->get('rpt1-based', 'order');
			}
		}

		if ($request->has('idsatker')) {
			$idsatker = $request->input('idsatker');
			session(['idsatker' => $idsatker]); //save to session
		} else {
			//load from session
			if ($request->session()->has('idsatker')) {
				$idsatker = $request->session()->get('idsatker', 'All');
			}
		}
		//dd($idsatker);
		$tgl1 = date('01-m-Y'); //awal bulan
		if ($request->has('tgl1')) {
			$tgl1 = $request->input('tgl1');
			session(['rpt1-tgl1' => $tgl1]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-tgl1')) {
				$tgl1 = $request->session()->get('rpt1-tgl1', date('01-m-Y'));
			}
		}

		$tgl2 = date('t-m-Y');  //akhir bulan
		if ($request->has('tgl2')) {
			$tgl2 = $request->input('tgl2');
			session(['rpt1-tgl2' => $tgl2]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-tgl2')) {
				$tgl2 = $request->session()->get('rpt1-tgl2', date('t-m-Y'));
			}
		}

		$metode = "0";
		if ($request->has('metode')) {
			$metode = $request->input('metode');
			session(['metode' => $metode]); //save to session
		} else {
			//load from session
			if ($request->session()->has('metode')) {
				$metode = $request->session()->get('metode', '0');
			}
		}

		//dd($tgl2);
		//DB::enableQueryLog();
		if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai' || substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' || substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI' || substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Manajer Lembaga') {
			$select = array('rpt_uji_kalibrasi.*', 'tbl_satuankerja.*');
			//$join = 'tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker';

			$pengajuanf = DB::table('rpt_uji_kalibrasi')
				->select($select)
				->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '15');

			$pnbp = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(total_bayar) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '15');

			$pelanggan = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '15');

			$order = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(id_pengajuan) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '15');

			$sample = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(jml_sample) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '15');

			$pelanggan1 = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
				->where('kode_uji', '15');

			$pelanggan2 = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
				->where('kode_uji', '15');

			$target = DB::table('tbl_jns_uji')
				->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
				->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
				->where('tbl_jns_uji.id_satker', $idsatker)
				->where('tbl_jns_uji.kode_uji', '15');

			$hasil = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(total_bayar) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '15');

		} else {

			$select = array('rpt_uji_kalibrasi.*', 'tbl_satuankerja.*');
			//	$join = 'tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker';
			if ($idsatker == 'All') {
				// dd($idsatker);				 
				$pengajuanf = DB::table('rpt_uji_kalibrasi')
					->select($select)
					->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
					->where('rpt_uji_kalibrasi.kode_uji', '15');

				$pnbp = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '15');

				$pelanggan = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					// ->distinct()
					->where('kode_uji', '15');
				//->count('rpt_uji_kalibrasi.nama_pelanggan');

				$order = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(id_pengajuan) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '15');

				$sample = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(jml_sample) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '15');

				$target = DB::table('tbl_jns_uji')
					->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
					->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
					//->where('tbl_jns_uji.id_satker', $idsatker)							
					->where('tbl_jns_uji.kode_uji', '15');

				$hasil = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					// ->where('rpt_uji_kalibrasi.id_satker', $idsatker)							
					->where('rpt_uji_kalibrasi.kode_uji', '15');

				$pelanggan1 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					//	->where('rpt_uji_kalibrasi.id_satker', $idsatker)	
					->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
					->where('kode_uji', '15');

				$pelanggan2 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					//	->where('rpt_uji_kalibrasi.id_satker', $idsatker)	
					->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
					->where('kode_uji', '15');

				//dd($pnbp);
			} else {
				$pengajuanf = DB::table('rpt_uji_kalibrasi')
					->select($select)
					->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '15');

				$pnbp = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '15');

				$pelanggan = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('kode_uji', '15')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker);
				// ->count('rpt_uji_kalibrasi.nama_pelanggan');

				$order = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(id_pengajuan) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '15');


				$sample = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(jml_sample) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '15');


				$target = DB::table('tbl_jns_uji')
					->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
					->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
					->where('tbl_jns_uji.id_satker', $idsatker)
					->where('tbl_jns_uji.kode_uji', '15');

				$hasil = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '15');

				$pelanggan1 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
					->where('kode_uji', '15');

				$pelanggan2 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
					->where('kode_uji', '15');

			}
		}

		if ($metode != "0") {

			$pengajuanf->where('rpt_uji_kalibrasi.st', $metode);

			$pnbp->where('rpt_uji_kalibrasi.st', $metode);



			$hasil->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan1->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan2->where('rpt_uji_kalibrasi.st', $metode);

			$order->where('rpt_uji_kalibrasi.st', $metode);

			$sample->where('rpt_uji_kalibrasi.st', $metode);

		}

		if ($based != "") {
			//dd('01');
			if ($based == "order") {

				$pengajuanf->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));

			}
			if ($based == "selesai") {
				$pengajuanf->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));
			}
			if ($based == "bayar") {
				$pengajuanf->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));
			}
		}

		$pengajuanf->groupBy('rpt_uji_kalibrasi.id_pengajuan');

		$pengajuan = $pengajuanf->get();
		$pnbp = $pnbp->get();
		$order = $order->get();
		$sample = $sample->get();
		$pelanggan = $pelanggan->get();
		$pnbp = $pnbp[0]->count;
		$order = $order[0]->count;
		$sample = $sample[0]->count;
		$pelanggan = $pelanggan[0]->count;
		$pelanggan1 = $pelanggan1->get();
		$pelanggan1 = $pelanggan1[0]->count;
		$pelanggan2 = $pelanggan2->get();
		$pelanggan2 = $pelanggan2[0]->count;
		$target = $target->get();
		$hasil = $hasil->get();
		$target = $target[0]->count;
		$hasil = $hasil[0]->count;

		if ($sample == null) {
			$sample = 0;
		}

		if ($request->has('export')) {
			switch ($request->input('export')) {
				case 'xls':
					$namaFile = "Laporan Non-Transaksi Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
					$user = User::find(Auth::user()->id);
					$file = Excel::download(new LaporanNonTransaksi($user->name, $request->tgl1, $request->tgl2, $pengajuan, '15'), $namaFile);

					return $file;
					break;
				case 'pdf':
					$user = User::find(Auth::user()->id);
					$namaFile = "Laporan-Transaksi-Pengujian-Periode-" . $request->tgl1 . "-sd-" . $request->tgl2 . ".pdf";
					$pdf = PDF::loadview('dasboard/pdf-depan1', ['pengajuan' => $pengajuan, 'tgl' => date('d-m-Y'), 'periode' => $tgl1 . "  hingga  " . $tgl2, 'oleh' => $user->name]);
					$pdf->setPaper('legal', 'landscape');
					$pdf->setWarnings(false);
					return $pdf->download($namaFile);
					break;
				default:
					die('notfound');
					break;
			}
		} else {
			$view = view('dasboard/depan11', [
				'pengajuan' => $pengajuan,
				'kode' => $kode,
				'based' => $based,
				'satker' => $satker,
				'pnbp' => $pnbp,
				'target' => $target,
				'hasil' => $hasil,
				'order' => $order,
				'pelanggan' => $pelanggan,
				'pelanggan1' => $pelanggan1,
				'pelanggan2' => $pelanggan2,
				'idsatker' => $idsatker,
				'sample' => $sample,
				'tgl1' => $tgl1,
				'tgl2' => $tgl2,
				'metode' => $metode

			]);
			return $view;
		}
	}
	public function depan12(Request $request)
	{
		//	dd('03');
		$level = Session::get('_LEVEL_NAME');
		$user_id = Auth::user()->id;
		$akses = Session::get('_AKSES');
		$role_id = Session::get('_ROLEID');
		$satker = DB::table('tbl_satuankerja')->whereNull('deleted_at')->get();
		$idsatker = Session::get('_ID_SATKER');
		$kode = base64_encode($idsatker);
		//dd($kode);
		$based = "order";
		if ($request->has('based')) {
			$based = $request->input('based');
			session(['rpt1-based' => $based]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-based')) {
				$based = $request->session()->get('rpt1-based', 'order');
			}
		}

		if ($request->has('idsatker')) {
			$idsatker = $request->input('idsatker');
			session(['idsatker' => $idsatker]); //save to session
		} else {
			//load from session
			if ($request->session()->has('idsatker')) {
				$idsatker = $request->session()->get('idsatker', 'All');
			}
		}
		//dd($idsatker);
		$tgl1 = date('01-m-Y'); //awal bulan
		if ($request->has('tgl1')) {
			$tgl1 = $request->input('tgl1');
			session(['rpt1-tgl1' => $tgl1]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-tgl1')) {
				$tgl1 = $request->session()->get('rpt1-tgl1', date('01-m-Y'));
			}
		}

		$tgl2 = date('t-m-Y');  //akhir bulan
		if ($request->has('tgl2')) {
			$tgl2 = $request->input('tgl2');
			session(['rpt1-tgl2' => $tgl2]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-tgl2')) {
				$tgl2 = $request->session()->get('rpt1-tgl2', date('t-m-Y'));
			}
		}

		$metode = "0";
		if ($request->has('metode')) {
			$metode = $request->input('metode');
			session(['metode' => $metode]); //save to session
		} else {
			//load from session
			if ($request->session()->has('metode')) {
				$metode = $request->session()->get('metode', '0');
			}
		}

		$kode_uji = "ALL";
		if ($request->has('kode_uji')) {
			$kode_uji = $request->input('kode_uji');
			session(['kode_uji' => $kode_uji]); //save to session
		} else {
			//load from session
			if ($request->session()->has('kode_uji')) {
				$kode_uji = $request->session()->get('kode_uji', 'ALL');
			}
		}

		//dd($tgl2);
		//DB::enableQueryLog();
		if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai' || substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' || substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI' || substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Manajer Lembaga') {
			$select = array('rpt_uji_kalibrasi.*', 'tbl_satuankerja.*');
			//$join = 'tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker';
			$pengajuanf = DB::table('rpt_uji_kalibrasi')
				->select($select)
				->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '18');
			if ($kode_uji != "ALL") {
				if ($kode_uji == "OLD") {
					$pengajuanf = $pengajuanf->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("TKDN", "GRK DAN NEK", "EKOLABEL"));
				} else {
					$pengajuanf = $pengajuanf->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
				}
			}

			$pnbp = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(total_bayar) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '18');
			if ($kode_uji != "ALL") {
				if ($kode_uji == "OLD") {
					$pnbp = $pnbp->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("TKDN", "GRK DAN NEK", "EKOLABEL"));
				} else {
					$pnbp = $pnbp->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
				}
			}

			$pelanggan = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '18');
			if ($kode_uji != "ALL") {
				if ($kode_uji == "OLD") {
					$pelanggan = $pelanggan->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("TKDN", "GRK DAN NEK", "EKOLABEL"));
				} else {
					$pelanggan = $pelanggan->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
				}
			}

			$order = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(id_pengajuan) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '18');
			if ($kode_uji != "ALL") {
				if ($kode_uji == "OLD") {
					$order = $order->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("TKDN", "GRK DAN NEK", "EKOLABEL"));
				} else {
					$order = $order->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
				}
			}

			$sample = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(jml_sample) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '18');
			if ($kode_uji != "ALL") {
				if ($kode_uji == "OLD") {
					$sample = $sample->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("TKDN", "GRK DAN NEK", "EKOLABEL"));
				} else {
					$sample = $sample->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
				}
			}
			$target = DB::table('tbl_jns_uji')
				->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
				->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
				->where('tbl_jns_uji.id_satker', $idsatker)
				->where('tbl_jns_uji.kode_uji', '18');

			$hasil = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(total_bayar) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '18');
			if ($kode_uji != "ALL") {
				if ($kode_uji == "OLD") {
					$hasil = $hasil->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("TKDN", "GRK DAN NEK", "EKOLABEL"));
				} else {
					$hasil = $hasil->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
				}
			}
			$pelanggan1 = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
				->where('rpt_uji_kalibrasi.kode_uji', '18');
			if ($kode_uji != "ALL") {
				if ($kode_uji == "OLD") {
					$pelanggan1 = $pelanggan1->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("TKDN", "GRK DAN NEK", "EKOLABEL"));
				} else {
					$pelanggan1 = $pelanggan1->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
				}
			}
			$pelanggan2 = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
				->where('rpt_uji_kalibrasi.kode_uji', '18');
			if ($kode_uji != "ALL") {
				if ($kode_uji == "OLD") {
					$pelanggan2 = $pelanggan2->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("TKDN", "GRK DAN NEK", "EKOLABEL"));
				} else {
					$pelanggan2 = $pelanggan2->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
				}
			}
		} else {

			$select = array('rpt_uji_kalibrasi.*', 'tbl_satuankerja.*');
			//	$join = 'tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker';
			if ($idsatker == 'All') {
				// dd($idsatker);				 
				$pengajuanf = DB::table('rpt_uji_kalibrasi')
					->select($select)
					->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
					->where('rpt_uji_kalibrasi.kode_uji', '18');
				if ($kode_uji != "ALL") {
					if ($kode_uji == "OLD") {
						$pengajuanf = $pengajuanf->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("TKDN", "GRK DAN NEK", "EKOLABEL"));
					} else {
						$pengajuanf = $pengajuanf->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
					}
				}

				$pnbp = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '18');
				if ($kode_uji != "ALL") {
					if ($kode_uji == "OLD") {
						$pnbp = $pnbp->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("TKDN", "GRK DAN NEK", "EKOLABEL"));
					} else {
						$pnbp = $pnbp->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
					}
				}

				$pelanggan = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '18');
				if ($kode_uji != "ALL") {
					if ($kode_uji == "OLD") {
						$pelanggan = $pelanggan->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("TKDN", "GRK DAN NEK", "EKOLABEL"));
					} else {
						$pelanggan = $pelanggan->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
					}
				}
				//->count('rpt_uji_kalibrasi.nama_pelanggan');

				$pelanggan1 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
					->where('rpt_uji_kalibrasi.kode_uji', '18');
				if ($kode_uji != "ALL") {
					if ($kode_uji == "OLD") {
						$pelanggan1 = $pelanggan1->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("TKDN", "GRK DAN NEK", "EKOLABEL"));
					} else {
						$pelanggan1 = $pelanggan1->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
					}
				}
				$pelanggan2 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
					->where('rpt_uji_kalibrasi.kode_uji', '18');
				if ($kode_uji != "ALL") {
					if ($kode_uji == "OLD") {
						$pelanggan2 = $pelanggan2->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("TKDN", "GRK DAN NEK", "EKOLABEL"));
					} else {
						$pelanggan2 = $pelanggan2->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
					}
				}

				$order = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(id_pengajuan) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '18');
				if ($kode_uji != "ALL") {
					if ($kode_uji == "OLD") {
						$order = $order->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("TKDN", "GRK DAN NEK", "EKOLABEL"));
					} else {
						$order = $order->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
					}
				}

				$sample = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(jml_sample) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '18');
				if ($kode_uji != "ALL") {
					if ($kode_uji == "OLD") {
						$sample = $sample->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("TKDN", "GRK DAN NEK", "EKOLABEL"));
					} else {
						$sample = $sample->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
					}
				}

				$target = DB::table('tbl_jns_uji')
					->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
					->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
					//   ->where('tbl_jns_uji.id_satker', $idsatker)							
					->where('tbl_jns_uji.kode_uji', $kode_uji);

				$hasil = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '18');
				//   ->where('rpt_uji_kalibrasi.id_satker', $idsatker);
				if ($kode_uji != "ALL") {
					if ($kode_uji == "OLD") {
						$hasil = $hasil->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("TKDN", "GRK DAN NEK", "EKOLABEL"));
					} else {
						$hasil = $hasil->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
					}
				}


				//dd('01');

			} else {
				$pengajuanf = DB::table('rpt_uji_kalibrasi')
					->select($select)
					->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '18');
				if ($kode_uji != "ALL") {
					if ($kode_uji == "OLD") {
						$pengajuanf = $pengajuanf->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("TKDN", "GRK DAN NEK", "EKOLABEL"));
					} else {
						$pengajuanf = $pengajuanf->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
					}
				}

				$pnbp = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '18');
				if ($kode_uji != "ALL") {
					if ($kode_uji == "OLD") {
						$pnbp = $pnbp->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("TKDN", "GRK DAN NEK", "EKOLABEL"));
					} else {
						$pnbp = $pnbp->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
					}
				}

				$pelanggan = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '18');
				if ($kode_uji != "ALL") {
					if ($kode_uji == "OLD") {
						$pelanggan = $pelanggan->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("TKDN", "GRK DAN NEK", "EKOLABEL"));
					} else {
						$pelanggan = $pelanggan->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
					}
				}
				// ->count('rpt_uji_kalibrasi.nama_pelanggan');
				$pelanggan1 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '18');
				if ($kode_uji != "ALL") {
					if ($kode_uji == "OLD") {
						$pelanggan1 = $pelanggan1->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("TKDN", "GRK DAN NEK", "EKOLABEL"));
					} else {
						$pelanggan1 = $pelanggan1->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
					}
				}
				$pelanggan2 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '18');
				if ($kode_uji != "ALL") {
					if ($kode_uji == "OLD") {
						$pelanggan2 = $pelanggan2->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("TKDN", "GRK DAN NEK", "EKOLABEL"));
					} else {
						$pelanggan2 = $pelanggan2->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
					}
				}


				$order = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(id_pengajuan) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '18');
				if ($kode_uji != "ALL") {
					if ($kode_uji == "OLD") {
						$order = $order->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("TKDN", "GRK DAN NEK", "EKOLABEL"));
					} else {
						$order = $order->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
					}
				}


				$sample = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(jml_sample) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '18');
				if ($kode_uji != "ALL") {
					if ($kode_uji == "OLD") {
						$sample = $sample->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("TKDN", "GRK DAN NEK", "EKOLABEL"));
					} else {
						$sample = $sample->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
					}
				}

				$target = DB::table('tbl_jns_uji')
					->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
					->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
					->where('tbl_jns_uji.id_satker', $idsatker)
					->where('tbl_jns_uji.kode_uji', '18');

				$hasil = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '18');
				if ($kode_uji != "ALL") {
					if ($kode_uji == "OLD") {
						$hasil = $hasil->whereNotIn('rpt_uji_kalibrasi.jenis_sertifikasi', array("TKDN", "GRK DAN NEK", "EKOLABEL"));
					} else {
						$hasil = $hasil->where('rpt_uji_kalibrasi.jenis_sertifikasi', $kode_uji);
					}
				}

			}
		}

		if ($metode != "0") {

			$pengajuanf->where('rpt_uji_kalibrasi.st', $metode);

			$pnbp->where('rpt_uji_kalibrasi.st', $metode);



			$hasil->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan1->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan2->where('rpt_uji_kalibrasi.st', $metode);

			$order->where('rpt_uji_kalibrasi.st', $metode);

			$sample->where('rpt_uji_kalibrasi.st', $metode);

		}

		if ($based != "") {
			//dd('01');
			if ($based == "order") {

				$pengajuanf->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));

			}
			if ($based == "selesai") {
				$pengajuanf->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));
			}
			if ($based == "bayar") {
				$pengajuanf->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));
			}
		}

		$pengajuanf->groupBy('rpt_uji_kalibrasi.id_pengajuan');

		$pengajuan = $pengajuanf->get();
		$pnbp = $pnbp->get();
		$order = $order->get();
		$sample = $sample->get();
		$pelanggan = $pelanggan->get();
		$pnbp = $pnbp[0]->count;
		$order = $order[0]->count;
		$sample = $sample[0]->count;
		$pelanggan = $pelanggan[0]->count;
		$pelanggan1 = $pelanggan1->get();
		$pelanggan1 = $pelanggan1[0]->count;
		$pelanggan2 = $pelanggan2->get();
		$pelanggan2 = $pelanggan2[0]->count;
		$target = $target->get();
		$hasil = $hasil->get();
		$target = $target[0]->count;
		$hasil = $hasil[0]->count;

		if ($sample == null) {
			$sample = 0;
		}
		if ($pelanggan == null) {
			$pelanggan = 0;
		}
		if ($order == null) {
			$order = 0;
		}
		if ($pnbp == null) {
			$pnbp = 0;
		}
		//dd($pengajuan);
		if ($request->has('export')) {
			switch ($request->input('export')) {
				case 'xls':
					$namaFile = "Laporan Non-Transaksi Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
					$user = User::find(Auth::user()->id);
					$file = Excel::download(new LaporanNonTransaksi($user->name, $request->tgl1, $request->tgl2, $pengajuan, '18'), $namaFile);

					return $file;
					break;
				case 'pdf':
					$user = User::find(Auth::user()->id);
					$namaFile = "Laporan-Transaksi-Pengujian-Periode-" . $request->tgl1 . "-sd-" . $request->tgl2 . ".pdf";
					$pdf = PDF::loadview('dasboard/pdf-depan1', ['pengajuan' => $pengajuan, 'tgl' => date('d-m-Y'), 'periode' => $tgl1 . "  hingga  " . $tgl2, 'oleh' => $user->name]);
					$pdf->setPaper('legal', 'landscape');
					$pdf->setWarnings(false);
					return $pdf->download($namaFile);
					break;
				default:
					die('notfound');
					break;
			}
		} else {
			//dd('03');
			$view = view('dasboard/depan12', [
				'pengajuan' => $pengajuan,
				'kode' => $kode,
				'based' => $based,
				'satker' => $satker,
				'pnbp' => $pnbp,
				'target' => $target,
				'hasil' => $hasil,
				'order' => $order,
				'pelanggan' => $pelanggan,
				'pelanggan1' => $pelanggan1,
				'pelanggan2' => $pelanggan2,
				'idsatker' => $idsatker,
				'sample' => $sample,
				'tgl1' => $tgl1,
				'tgl2' => $tgl2,
				'metode' => $metode,
				'kode_uji' => $kode_uji

			]);
			return $view;
		}
	}
	public function depan13(Request $request)
	{
		$level = Session::get('_LEVEL_NAME');
		$user_id = Auth::user()->id;
		$akses = Session::get('_AKSES');
		$role_id = Session::get('_ROLEID');
		$idsatker = Session::get('_ID_SATKER');
		$kode = base64_encode($idsatker);
		$tahun = date('Y');

		$satker = DB::table('tbl_satuankerja')->whereNull('deleted_at')->get();
		//}	

		//dd($kode);
		$based = "order";
		if ($request->has('based')) {
			$based = $request->input('based');
			session(['rpt1-based' => $based]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-based')) {
				$based = $request->session()->get('rpt1-based', 'order');
			}
		}

		if ($request->has('idsatker')) {
			$idsatker = $request->input('idsatker');
			session(['idsatker' => $idsatker]); //save to session
		} else {
			//load from session
			if ($request->session()->has('idsatker')) {
				$idsatker = $request->session()->get('idsatker', 'All');
			}
		}
		//dd($idsatker);
		$tgl1 = date('01-m-Y'); //awal bulan
		if ($request->has('tgl1')) {
			$tgl1 = $request->input('tgl1');
			session(['rpt1-tgl1' => $tgl1]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-tgl1')) {
				$tgl1 = $request->session()->get('rpt1-tgl1', date('01-m-Y'));
			}
		}

		$tgl2 = date('t-m-Y');  //akhir bulan
		if ($request->has('tgl2')) {
			$tgl2 = $request->input('tgl2');
			session(['rpt1-tgl2' => $tgl2]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-tgl2')) {
				$tgl2 = $request->session()->get('rpt1-tgl2', date('t-m-Y'));
			}
		}

		$metode = "0";
		if ($request->has('metode')) {
			$metode = $request->input('metode');
			session(['metode' => $metode]); //save to session
		} else {
			//load from session
			if ($request->session()->has('metode')) {
				$metode = $request->session()->get('metode', '0');
			}
		}

		//dd($tgl2);
		//DB::enableQueryLog();
		if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai' || substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' || substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI' || substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Manajer Lembaga') {
			$select = array('rpt_uji_kalibrasi.*', 'tbl_satuankerja.*');
			//$join = 'tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker';

			$pengajuanf = DB::table('rpt_uji_kalibrasi')
				->select($select)
				->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '19');

			$pnbp = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(total_bayar) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '19');

			$target = DB::table('tbl_jns_uji')
				->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
				->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
				->where('tbl_jns_uji.id_satker', $idsatker)
				->where('tbl_jns_uji.kode_uji', '19');

			$hasil = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(total_bayar) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '19');

			//dd($target);	

			$pelanggan = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('kode_uji', '19');

			$pelanggan1 = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
				->where('kode_uji', '19');

			$pelanggan2 = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
				->where('kode_uji', '19');

			$order = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(id_pengajuan) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '19');

			$sample = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(jml_sample) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '19');



		} else {

			//	dd('19');
			$select = array('rpt_uji_kalibrasi.*', 'tbl_satuankerja.*');
			//	$join = 'tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker';
			if ($idsatker == 'All') {
				// dd($idsatker);				 
				$pengajuanf = DB::table('rpt_uji_kalibrasi')
					->select($select)
					->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
					->where('rpt_uji_kalibrasi.kode_uji', '19');

				$pnbp = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('SUM(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '19');

				$pelanggan = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('kode_uji', '19');
				$pelanggan1 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
					->where('kode_uji', '19');
				$pelanggan2 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
					->where('kode_uji', '19');
				//->count('rpt_uji_kalibrasi.nama_pelanggan');

				$order = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(id_pengajuan) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '19');

				$sample = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(jml_sample) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '19');

				$target = DB::table('tbl_jns_uji')
					->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
					->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
					//->where('tbl_jns_uji.id_satker', $idsatker)							
					->where('tbl_jns_uji.kode_uji', '19');

				$hasil = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					// ->where('rpt_uji_kalibrasi.id_satker', $idsatker)							
					->where('rpt_uji_kalibrasi.kode_uji', '19');


				//dd($pnbp);
			} else {
				$pengajuanf = DB::table('rpt_uji_kalibrasi')
					->select($select)
					->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '19');

				$pnbp = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '19');

				$pelanggan = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('kode_uji', '19')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker);

				$pelanggan1 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('kode_uji', '19')
					->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
					->where('rpt_uji_kalibrasi.id_satker', $idsatker);

				$pelanggan2 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('kode_uji', '19')
					->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
					->where('rpt_uji_kalibrasi.id_satker', $idsatker);

				// ->count('rpt_uji_kalibrasi.nama_pelanggan');

				$order = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(id_pengajuan) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '19');


				$sample = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(jml_sample) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '19');

				$target = DB::table('tbl_jns_uji')
					->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
					->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
					->where('tbl_jns_uji.id_satker', $idsatker)
					->where('tbl_jns_uji.kode_uji', '19');

				$hasil = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '19');


			}
		}

		if ($metode != "0") {

			$pengajuanf->where('rpt_uji_kalibrasi.st', $metode);

			$pnbp->where('rpt_uji_kalibrasi.st', $metode);



			$hasil->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan1->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan2->where('rpt_uji_kalibrasi.st', $metode);

			$order->where('rpt_uji_kalibrasi.st', $metode);

			$sample->where('rpt_uji_kalibrasi.st', $metode);

		}

		if ($based != "") {
			//dd('30');
			if ($based == "order") {

				$pengajuanf->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));
			}
			if ($based == "selesai") {
				$pengajuanf->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));
			}
			if ($based == "bayar") {
				$pengajuanf->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));
			}
		}

		$pengajuanf->groupBy('rpt_uji_kalibrasi.id_pengajuan');

		$pengajuan = $pengajuanf->get();
		$pnbp = $pnbp->get();
		$order = $order->get();
		$sample = $sample->get();
		$pelanggan = $pelanggan->get();
		$pnbp = $pnbp[0]->count;
		$order = $order[0]->count;
		$sample = $sample[0]->count;
		$pelanggan = $pelanggan[0]->count;
		$pelanggan1 = $pelanggan1->get();
		$pelanggan1 = $pelanggan1[0]->count;
		$pelanggan2 = $pelanggan2->get();
		$pelanggan2 = $pelanggan2[0]->count;
		$target = $target->get();
		$hasil = $hasil->get();
		$target = $target[0]->count;
		$hasil = $hasil[0]->count;
		//dd($target);
		if ($sample == null) {
			$sample = 0;
		}
		if ($pelanggan == null) {
			$pelanggan = 0;
		}
		if ($order == null) {
			$order = 0;
		}
		if ($pnbp == null) {
			$pnbp = 0;
		}
		if ($hasil == null) {
			$hasil = 0;
		}


		if ($request->has('export')) {
			switch ($request->input('export')) {
				case 'xls':
					$namaFile = "Laporan Non-Transaksi Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
					$user = User::find(Auth::user()->id);
					$file = Excel::download(new LaporanNonTransaksi($user->name, $request->tgl1, $request->tgl2, $pengajuan, '19'), $namaFile);

					return $file;
					break;
				case 'pdf':
					$user = User::find(Auth::user()->id);
					$namaFile = "Laporan-Transaksi-Pengujian-Periode-" . $request->tgl1 . "-sd-" . $request->tgl2 . ".pdf";
					$pdf = PDF::loadview('dasboard/pdf-depan1', ['pengajuan' => $pengajuan, 'tgl' => date('d-m-Y'), 'periode' => $tgl1 . "  hingga  " . $tgl2, 'oleh' => $user->name]);
					$pdf->setPaper('legal', 'landscape');
					$pdf->setWarnings(false);
					return $pdf->download($namaFile);
					break;
				default:
					die('notfound');
					break;
			}
		} else {
			//dd($hasil);	
			//  $target = 9000;
			// $hasil = 200;			
			$view = view('dasboard/depan13', [
				'pengajuan' => $pengajuan,
				'kode' => $kode,
				'based' => $based,
				'satker' => $satker,
				'pnbp' => $pnbp,
				'target' => $target,
				'hasil' => $hasil,
				'order' => $order,
				'pelanggan' => $pelanggan,
				'pelanggan1' => $pelanggan1,
				'pelanggan2' => $pelanggan2,
				'idsatker' => $idsatker,
				'sample' => $sample,
				'tgl1' => $tgl1,
				'tgl2' => $tgl2,
				'metode' => $metode
			]);
			return $view;
		}
	}
	public function depan14(Request $request)
	{
		$level = Session::get('_LEVEL_NAME');
		$user_id = Auth::user()->id;
		$akses = Session::get('_AKSES');
		$role_id = Session::get('_ROLEID');
		$idsatker = Session::get('_ID_SATKER');
		$kode = base64_encode($idsatker);
		$tahun = date('Y');

		$satker = DB::table('tbl_satuankerja')->whereNull('deleted_at')->get();
		//}	

		//dd($kode);
		$based = "order";
		if ($request->has('based')) {
			$based = $request->input('based');
			session(['rpt1-based' => $based]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-based')) {
				$based = $request->session()->get('rpt1-based', 'order');
			}
		}

		if ($request->has('idsatker')) {
			$idsatker = $request->input('idsatker');
			session(['idsatker' => $idsatker]); //save to session
		} else {
			//load from session
			if ($request->session()->has('idsatker')) {
				$idsatker = $request->session()->get('idsatker', 'All');
			}
		}
		//dd($idsatker);
		$tgl1 = date('01-m-Y'); //awal bulan
		if ($request->has('tgl1')) {
			$tgl1 = $request->input('tgl1');
			session(['rpt1-tgl1' => $tgl1]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-tgl1')) {
				$tgl1 = $request->session()->get('rpt1-tgl1', date('01-m-Y'));
			}
		}

		$tgl2 = date('t-m-Y');  //akhir bulan
		if ($request->has('tgl2')) {
			$tgl2 = $request->input('tgl2');
			session(['rpt1-tgl2' => $tgl2]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-tgl2')) {
				$tgl2 = $request->session()->get('rpt1-tgl2', date('t-m-Y'));
			}
		}

		$metode = "0";
		if ($request->has('metode')) {
			$metode = $request->input('metode');
			session(['metode' => $metode]); //save to session
		} else {
			//load from session
			if ($request->session()->has('metode')) {
				$metode = $request->session()->get('metode', '0');
			}
		}

		//dd($tgl2);
		//DB::enableQueryLog();
		if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai' || substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' || substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI' || substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Manajer Lembaga') {
			$select = array('rpt_uji_kalibrasi.*', 'tbl_satuankerja.*');
			//$join = 'tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker';

			$pengajuanf = DB::table('rpt_uji_kalibrasi')
				->select($select)
				->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '16');

			$pnbp = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(total_bayar) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '16');

			$target = DB::table('tbl_jns_uji')
				->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
				->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
				->where('tbl_jns_uji.id_satker', $idsatker)
				->where('tbl_jns_uji.kode_uji', '16');

			$hasil = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(total_bayar) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '16');

			//dd($target);	

			$pelanggan = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('kode_uji', '16');

			$pelanggan1 = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
				->where('kode_uji', '16');

			$pelanggan2 = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
				->where('kode_uji', '16');

			$order = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(id_pengajuan) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '16');

			$sample = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(jml_sample) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '16');



		} else {

			//	dd('16');
			$select = array('rpt_uji_kalibrasi.*', 'tbl_satuankerja.*');
			//	$join = 'tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker';
			if ($idsatker == 'All') {
				// dd($idsatker);				 
				$pengajuanf = DB::table('rpt_uji_kalibrasi')
					->select($select)
					->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
					->where('rpt_uji_kalibrasi.kode_uji', '16');

				$pnbp = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('SUM(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '16');

				$pelanggan = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('kode_uji', '16');
				$pelanggan1 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
					->where('kode_uji', '16');
				$pelanggan2 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
					->where('kode_uji', '16');
				//->count('rpt_uji_kalibrasi.nama_pelanggan');

				$order = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(id_pengajuan) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '16');

				$sample = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(jml_sample) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '16');

				$target = DB::table('tbl_jns_uji')
					->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
					->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
					//->where('tbl_jns_uji.id_satker', $idsatker)							
					->where('tbl_jns_uji.kode_uji', '16');

				$hasil = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					// ->where('rpt_uji_kalibrasi.id_satker', $idsatker)							
					->where('rpt_uji_kalibrasi.kode_uji', '16');


				//dd($pnbp);
			} else {
				$pengajuanf = DB::table('rpt_uji_kalibrasi')
					->select($select)
					->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '16');

				$pnbp = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '16');

				$pelanggan = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('kode_uji', '16')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker);

				$pelanggan1 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('kode_uji', '16')
					->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
					->where('rpt_uji_kalibrasi.id_satker', $idsatker);

				$pelanggan2 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('kode_uji', '16')
					->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
					->where('rpt_uji_kalibrasi.id_satker', $idsatker);

				// ->count('rpt_uji_kalibrasi.nama_pelanggan');

				$order = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(id_pengajuan) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '16');


				$sample = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(jml_sample) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '16');

				$target = DB::table('tbl_jns_uji')
					->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
					->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
					->where('tbl_jns_uji.id_satker', $idsatker)
					->where('tbl_jns_uji.kode_uji', '16');

				$hasil = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '16');


			}
		}

		if ($metode != "0") {

			$pengajuanf->where('rpt_uji_kalibrasi.st', $metode);

			$pnbp->where('rpt_uji_kalibrasi.st', $metode);



			$hasil->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan1->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan2->where('rpt_uji_kalibrasi.st', $metode);

			$order->where('rpt_uji_kalibrasi.st', $metode);

			$sample->where('rpt_uji_kalibrasi.st', $metode);

		}

		if ($based != "") {
			//dd('30');
			if ($based == "order") {

				$pengajuanf->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));
			}
			if ($based == "selesai") {
				$pengajuanf->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));
			}
			if ($based == "bayar") {
				$pengajuanf->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));
			}
		}

		$pengajuanf->groupBy('rpt_uji_kalibrasi.id_pengajuan');

		$pengajuan = $pengajuanf->get();
		$pnbp = $pnbp->get();
		$order = $order->get();
		$sample = $sample->get();
		$pelanggan = $pelanggan->get();
		$pnbp = $pnbp[0]->count;
		$order = $order[0]->count;
		$sample = $sample[0]->count;
		$pelanggan = $pelanggan[0]->count;
		$pelanggan1 = $pelanggan1->get();
		$pelanggan1 = $pelanggan1[0]->count;
		$pelanggan2 = $pelanggan2->get();
		$pelanggan2 = $pelanggan2[0]->count;
		$target = $target->get();
		$hasil = $hasil->get();
		$target = $target[0]->count;
		$hasil = $hasil[0]->count;
		//dd($target);
		if ($sample == null) {
			$sample = 0;
		}
		if ($pelanggan == null) {
			$pelanggan = 0;
		}
		if ($order == null) {
			$order = 0;
		}
		if ($pnbp == null) {
			$pnbp = 0;
		}
		if ($hasil == null) {
			$hasil = 0;
		}


		if ($request->has('export')) {
			switch ($request->input('export')) {
				case 'xls':
					$namaFile = "Laporan Non-Transaksi Pengujian Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
					$user = User::find(Auth::user()->id);
					$file = Excel::download(new LaporanNonTransaksi($user->name, $request->tgl1, $request->tgl2, $pengajuan, '16'), $namaFile);

					return $file;
					break;
				case 'pdf':
					$user = User::find(Auth::user()->id);
					$namaFile = "Laporan-Transaksi-Pengujian-Periode-" . $request->tgl1 . "-sd-" . $request->tgl2 . ".pdf";
					$pdf = PDF::loadview('dasboard/pdf-depan1', ['pengajuan' => $pengajuan, 'tgl' => date('d-m-Y'), 'periode' => $tgl1 . "  hingga  " . $tgl2, 'oleh' => $user->name]);
					$pdf->setPaper('legal', 'landscape');
					$pdf->setWarnings(false);
					return $pdf->download($namaFile);
					break;
				default:
					die('notfound');
					break;
			}
		} else {
			//dd($hasil);	
			//  $target = 9000;
			// $hasil = 200;			
			$view = view('dasboard/depan14', [
				'pengajuan' => $pengajuan,
				'kode' => $kode,
				'based' => $based,
				'satker' => $satker,
				'pnbp' => $pnbp,
				'target' => $target,
				'hasil' => $hasil,
				'order' => $order,
				'pelanggan' => $pelanggan,
				'pelanggan1' => $pelanggan1,
				'pelanggan2' => $pelanggan2,
				'idsatker' => $idsatker,
				'sample' => $sample,
				'tgl1' => $tgl1,
				'tgl2' => $tgl2,
				'metode' => $metode
			]);
			return $view;
		}
	}
	public function depan15(Request $request)
	{
		$level = Session::get('_LEVEL_NAME');
		$user_id = Auth::user()->id;
		$akses = Session::get('_AKSES');
		$role_id = Session::get('_ROLEID');
		$idsatker = Session::get('_ID_SATKER');
		$kode = base64_encode($idsatker);
		$tahun = date('Y');

		$satker = DB::table('tbl_satuankerja')->whereNull('deleted_at')->get();
		//}	

		//dd($kode);
		$based = "order";
		if ($request->has('based')) {
			$based = $request->input('based');
			session(['rpt1-based' => $based]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-based')) {
				$based = $request->session()->get('rpt1-based', 'order');
			}
		}

		if ($request->has('idsatker')) {
			$idsatker = $request->input('idsatker');
			session(['idsatker' => $idsatker]); //save to session
		} else {
			//load from session
			if ($request->session()->has('idsatker')) {
				$idsatker = $request->session()->get('idsatker', 'All');
			}
		}
		//dd($idsatker);
		$tgl1 = date('01-m-Y'); //awal bulan
		if ($request->has('tgl1')) {
			$tgl1 = $request->input('tgl1');
			session(['rpt1-tgl1' => $tgl1]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-tgl1')) {
				$tgl1 = $request->session()->get('rpt1-tgl1', date('01-m-Y'));
			}
		}

		$tgl2 = date('t-m-Y');  //akhir bulan
		if ($request->has('tgl2')) {
			$tgl2 = $request->input('tgl2');
			session(['rpt1-tgl2' => $tgl2]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-tgl2')) {
				$tgl2 = $request->session()->get('rpt1-tgl2', date('t-m-Y'));
			}
		}

		$metode = "0";
		if ($request->has('metode')) {
			$metode = $request->input('metode');
			session(['metode' => $metode]); //save to session
		} else {
			//load from session
			if ($request->session()->has('metode')) {
				$metode = $request->session()->get('metode', '0');
			}
		}

		//dd($tgl2);
		//DB::enableQueryLog();
		if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai' || substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' || substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI' || substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Manajer Lembaga') {
			$select = array('rpt_uji_kalibrasi.*', 'tbl_satuankerja.*');
			//$join = 'tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker';

			$pengajuanf = DB::table('rpt_uji_kalibrasi')
				->select($select)
				->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '17');

			$pnbp = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(total_bayar) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '17');

			$target = DB::table('tbl_jns_uji')
				->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
				->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
				->where('tbl_jns_uji.id_satker', $idsatker)
				->where('tbl_jns_uji.kode_uji', '17');

			$hasil = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(total_bayar) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '17');

			//dd($target);	

			$pelanggan = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('kode_uji', '17');

			$pelanggan1 = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
				->where('kode_uji', '17');

			$pelanggan2 = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
				->where('kode_uji', '17');

			$order = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('count(id_pengajuan) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '17');

			$sample = DB::table('rpt_uji_kalibrasi')
				->select(DB::raw('sum(jml_sample) as count'))
				->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
				->where('rpt_uji_kalibrasi.id_satker', $idsatker)
				->where('rpt_uji_kalibrasi.kode_uji', '17');



		} else {

			//	dd('17');
			$select = array('rpt_uji_kalibrasi.*', 'tbl_satuankerja.*');
			//	$join = 'tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker';
			if ($idsatker == 'All') {
				// dd($idsatker);				 
				$pengajuanf = DB::table('rpt_uji_kalibrasi')
					->select($select)
					->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
					->where('rpt_uji_kalibrasi.kode_uji', '17');

				$pnbp = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('SUM(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '17');

				$pelanggan = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('kode_uji', '17');
				$pelanggan1 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
					->where('kode_uji', '17');
				$pelanggan2 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
					->where('kode_uji', '17');
				//->count('rpt_uji_kalibrasi.nama_pelanggan');

				$order = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(id_pengajuan) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '17');

				$sample = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(jml_sample) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.kode_uji', '17');

				$target = DB::table('tbl_jns_uji')
					->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
					->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
					//->where('tbl_jns_uji.id_satker', $idsatker)							
					->where('tbl_jns_uji.kode_uji', '17');

				$hasil = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					// ->where('rpt_uji_kalibrasi.id_satker', $idsatker)							
					->where('rpt_uji_kalibrasi.kode_uji', '17');


				//dd($pnbp);
			} else {
				$pengajuanf = DB::table('rpt_uji_kalibrasi')
					->select($select)
					->selectRaw("(select name from users where users.id = case when rpt_uji_kalibrasi.updated_by > 0 then rpt_uji_kalibrasi.updated_by else rpt_uji_kalibrasi.created_by end) as name, rpt_uji_kalibrasi.updated_at2 as tgl_upload_ext, tbl_provinsi.nama_provinsi, tbl_kabupaten.nama_kabupaten, tbl_negara.nama_negara")
				->leftjoin("tbl_provinsi", "tbl_provinsi.kode_provinsi", "rpt_uji_kalibrasi.kode_provinsi")
				->leftjoin("tbl_kabupaten", "tbl_kabupaten.kode_kabupaten", "rpt_uji_kalibrasi.kode_kabupaten")
				->leftjoin("tbl_negara", "tbl_negara.ID", "rpt_uji_kalibrasi.kode_negara")
				->leftjoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi.id_satker")
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '17');

				$pnbp = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '17');

				$pelanggan = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('kode_uji', '17')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker);

				$pelanggan1 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('kode_uji', '17')
					->whereRaw("LOWER(jenis_pelanggan) in ('industri','perusahaan')")
					->where('rpt_uji_kalibrasi.id_satker', $idsatker);

				$pelanggan2 = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(DISTINCT rpt_uji_kalibrasi.nama_pelanggan, jenis_pelanggan) as count'))
					->where('kode_uji', '17')
					->whereRaw("LOWER(jenis_pelanggan) not in ('industri','perusahaan')")
					->where('rpt_uji_kalibrasi.id_satker', $idsatker);

				// ->count('rpt_uji_kalibrasi.nama_pelanggan');

				$order = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('count(id_pengajuan) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '17');


				$sample = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(jml_sample) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '17');

				$target = DB::table('tbl_jns_uji')
					->select(DB::raw('sum(tbl_jns_uji_target.target_external) as count'))
					->join('tbl_jns_uji_target', 'tbl_jns_uji_target.id_pengujian', 'tbl_jns_uji.id_pengujian')
					->where('tbl_jns_uji.id_satker', $idsatker)
					->where('tbl_jns_uji.kode_uji', '17');

				$hasil = DB::table('rpt_uji_kalibrasi')
					->select(DB::raw('sum(total_bayar) as count'))
					->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
					->where('rpt_uji_kalibrasi.id_satker', $idsatker)
					->where('rpt_uji_kalibrasi.kode_uji', '17');


			}
		}

		if ($metode != "0") {

			$pengajuanf->where('rpt_uji_kalibrasi.st', $metode);

			$pnbp->where('rpt_uji_kalibrasi.st', $metode);



			$hasil->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan1->where('rpt_uji_kalibrasi.st', $metode);

			$pelanggan2->where('rpt_uji_kalibrasi.st', $metode);

			$order->where('rpt_uji_kalibrasi.st', $metode);

			$sample->where('rpt_uji_kalibrasi.st', $metode);

		}

		if ($based != "") {
			//dd('30');
			if ($based == "order") {

				$pengajuanf->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));
			}
			if ($based == "selesai") {
				$pengajuanf->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));
			}
			if ($based == "bayar") {
				$pengajuanf->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pnbp->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan1->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$pelanggan2->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$order->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
				
				$hasil->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$sample->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);

				$target->where('tbl_jns_uji_target.tahun', date("Y", strtotime($tgl1)));

				// $hasil->where(DB::raw('YEAR(rpt_uji_kalibrasi.tanggal)'), date("Y", strtotime($tgl1)));
			}
		}

		$pengajuanf->groupBy('rpt_uji_kalibrasi.id_pengajuan');

		$pengajuan = $pengajuanf->get();
		$pnbp = $pnbp->get();
		$order = $order->get();
		$sample = $sample->get();
		$pelanggan = $pelanggan->get();
		$pnbp = $pnbp[0]->count;
		$order = $order[0]->count;
		$sample = $sample[0]->count;
		$pelanggan = $pelanggan[0]->count;
		$pelanggan1 = $pelanggan1->get();
		$pelanggan1 = $pelanggan1[0]->count;
		$pelanggan2 = $pelanggan2->get();
		$pelanggan2 = $pelanggan2[0]->count;
		$target = $target->get();
		$hasil = $hasil->get();
		$target = $target[0]->count;
		$hasil = $hasil[0]->count;
		//dd($target);
		if ($sample == null) {
			$sample = 0;
		}
		if ($pelanggan == null) {
			$pelanggan = 0;
		}
		if ($order == null) {
			$order = 0;
		}
		if ($pnbp == null) {
			$pnbp = 0;
		}
		if ($hasil == null) {
			$hasil = 0;
		}


		if ($request->has('export')) {
			switch ($request->input('export')) {
				case 'xls':
					$namaFile = "Laporan Non-Transaksi Pengujian Periode " . $request->tgl1 . " hingga " . $request->tgl2 . ".xlsx";
					$user = User::find(Auth::user()->id);
					$file = Excel::download(new LaporanNonTransaksi($user->name, $request->tgl1, $request->tgl2, $pengajuan, '17'), $namaFile);

					return $file;
					break;
				case 'pdf':
					$user = User::find(Auth::user()->id);
					$namaFile = "Laporan-Transaksi-Pengujian-Periode-" . $request->tgl1 . "-sd-" . $request->tgl2 . ".pdf";
					$pdf = PDF::loadview('dasboard/pdf-depan1', ['pengajuan' => $pengajuan, 'tgl' => date('d-m-Y'), 'periode' => $tgl1 . "  hingga  " . $tgl2, 'oleh' => $user->name]);
					$pdf->setPaper('legal', 'landscape');
					$pdf->setWarnings(false);
					return $pdf->download($namaFile);
					break;
				default:
					die('notfound');
					break;
			}
		} else {
			//dd($hasil);	
			//  $target = 9000;
			// $hasil = 200;			
			$view = view('dasboard/depan15', [
				'pengajuan' => $pengajuan,
				'kode' => $kode,
				'based' => $based,
				'satker' => $satker,
				'pnbp' => $pnbp,
				'target' => $target,
				'hasil' => $hasil,
				'order' => $order,
				'pelanggan' => $pelanggan,
				'pelanggan1' => $pelanggan1,
				'pelanggan2' => $pelanggan2,
				'idsatker' => $idsatker,
				'sample' => $sample,
				'tgl1' => $tgl1,
				'tgl2' => $tgl2,
				'metode' => $metode
			]);
			return $view;
		}
	}
	public function proyeksi_penerimaan(Request $request){
		$level = Session::get('_LEVEL_NAME');
		$user_id = Auth::user()->id;
		$akses = Session::get('_AKSES');
		$role_id = Session::get('_ROLEID');
		$idsatker = Session::get('_ID_SATKER');
		$kode = base64_encode($idsatker);

		$satker = DB::table('tbl_satuankerja')->whereNull('deleted_at')->get();

		if ($request->has('idsatker')) {
			$idsatker = $request->input('idsatker');
			session(['idsatker' => $idsatker]);
		} else {
			if ($request->session()->has('idsatker')) {
				$idsatker = $request->session()->get('idsatker', 'All');
			}
		}

		$tgl1 = date('Y'); //awal bulan (tahun)
		if ($request->has('tgl1')) {
			$tgl1 = $request->input('tgl1');
			session(['rpt1-tgl1' => $tgl1]);
		} else {
			if ($request->session()->has('rpt1-tgl1')) {
				$tgl1 = $request->session()->get('rpt1-tgl1', date('Y'));
			}
		}

		$tgl2 = date('Y');  //akhir bulan (tahun)
		if ($request->has('tgl2')) {
			$tgl2 = $request->input('tgl2');
			session(['rpt1-tgl2' => $tgl2]);
		} else {
			if ($request->session()->has('rpt1-tgl2')) {
				$tgl2 = $request->session()->get('rpt1-tgl2', date('Y'));
			}
		}

		$pengajuanf = DB::table('rpt_uji_kalibrasi_total')
					->select(
						'rpt_uji_kalibrasi_total.*',
						'tbl_satuankerja.nama_satker',
						DB::raw("tbl_jns_uji.jns_pengujian as jenis_layanan")
					)
					->leftJoin("tbl_satuankerja", "tbl_satuankerja.id_satker", "rpt_uji_kalibrasi_total.id_satker")
					->join("tbl_jns_uji","tbl_jns_uji.kode_uji","rpt_uji_kalibrasi_total.jenis_layanan");

		if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai' || substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' || substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI' || substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Manajer Lembaga') {
			if ($idsatker != 'All') {
				$pengajuanf->where('rpt_uji_kalibrasi_total.id_satker', $idsatker);
			}
		} else {
            // For non-admin, force idsatker
            $real_idsatker = Session::get('_ID_SATKER');
			$pengajuanf->where('rpt_uji_kalibrasi_total.id_satker', $real_idsatker);
		}

		$pengajuanf->whereBetween('rpt_uji_kalibrasi_total.tahun', [$tgl1, $tgl2]);

		$pengajuan = $pengajuanf->distinct()->get();

        // Dummy data for other variables to prevent view errors if they are still referenced
		$pnbp = 0;
		$order = 0;
		$sample = 0;
		$pelanggan = 0;
		$pelanggan1 = 0;
		$pelanggan2 = 0;
		$target = 0;
		$hasil = 0;
        $metode = "0";
        $based = "order";

        if ($request->has('export')) {
            switch ($request->input('export')) {
                case 'xls':
                    $namaFile = "Laporan Proyeksi Penerimaan Periode " . $tgl1 . " hingga " . $tgl2 . ".xlsx";
                    $user = User::find(Auth::user()->id);
                    $file = Excel::download(new \App\Exports\LaporanNonTransaksi($user->name, $tgl1, $tgl2, $pengajuan, 'proyeksi_penerimaan'), $namaFile);
                    return $file;
                    break;
                case 'pdf':
                    // Note: PDF template might need adjustment for proyeksi_penerimaan
                    $user = User::find(Auth::user()->id);
                    $namaFile = "Laporan-Proyeksi-Penerimaan-" . $tgl1 . "-sd-" . $tgl2 . ".pdf";
                    $pdf = PDF::loadview('dasboard/pdf-depan1', ['pengajuan' => $pengajuan, 'tgl' => date('d-m-Y'), 'periode' => $tgl1 . "  hingga  " . $tgl2, 'oleh' => $user->name]);
                    $pdf->setPaper('legal', 'landscape');
                    $pdf->setWarnings(false);
                    return $pdf->download($namaFile);
                    break;
            }
        }

		$view = view('dasboard/depan16', [
			'pengajuan' => $pengajuan,
			'kode' => $kode,
			'based' => $based,
			'satker' => $satker,
			'pnbp' => $pnbp,
			'target' => $target,
			'hasil' => $hasil,
			'order' => $order,
			'pelanggan' => $pelanggan,
			'pelanggan1' => $pelanggan1,
			'pelanggan2' => $pelanggan2,
			'idsatker' => $idsatker,
			'sample' => $sample,
			'tgl1' => $tgl1,
			'tgl2' => $tgl2,
			'metode' => $metode
		]);
		return $view;
	}
	public function getprop(Request $request)
	{
		$result = DB::table('tbl_pelanggan')->select(DB::raw('count(id_pelanggan) as jml'))->get();
		$jml = $result[0]->jml;
		return response()->json($jml);
	}

	public function getchart1(Request $request)
	{

		$select = array('tbl_satuankerja.nama_satker', DB::raw('COUNT(tbl_uji_kalibrasi.id_pengajuan) as jumlah'));
		//$select = array('tbl_satuankerja.nama_satker');
		$result = DB::table('tbl_uji_kalibrasi')->select(($select))->join('tbl_satuankerja', 'tbl_uji_kalibrasi.id_satker', '=', 'tbl_satuankerja.id_satker')
			->whereYear('tbl_uji_kalibrasi.created_at', date("Y"))
			->groupBy('tbl_uji_kalibrasi.id_satker')
			->get();
		return response()->json($result);
	}
	public function getchart2(Request $request)
	{
		$result = DB::table('tbl_pelanggan')->select(DB::raw('count(id_pelanggan) as jml'))->get();
		$jml = $result[0]->jml;
		return response()->json($jml);
	}
	public function getchart3(Request $request)
	{

		$select = array('tbl_satuankerja.nama_satker', DB::raw('sum(tbl_uji_parameter.tarif_kriteria_uji) as jumlah'));


		$result = DB::table('tbl_uji_parameter')->select(($select))
			->join('tbl_uji_kalibrasi', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_uji_parameter.id_pengajuan')
			->join('tbl_satuankerja', 'tbl_uji_parameter.sample_satker', '=', 'tbl_satuankerja.id_satker')
			->groupBy('tbl_uji_parameter.sample_satker')
			->whereYear('tbl_uji_parameter.created_at', date("Y"))
			->get();


		return response()->json($result);
	}

	public function getchart4(Request $request)
	{
		$select = array(DB::raw('MONTH(tbl_uji_parameter.created_at)as bulan'), DB::raw('sum(tbl_uji_parameter.tarif_kriteria_uji) as jumlah'));
		$result = DB::table('tbl_uji_parameter')->select(($select))
			->join('tbl_satuankerja', 'tbl_uji_parameter.sample_satker', '=', 'tbl_satuankerja.id_satker')
			->groupBy(DB::raw('MONTH(tbl_uji_parameter.created_at)'))
			->where('tbl_satuankerja.kode_satker', 'B021101')
			->whereYear('tbl_uji_parameter.created_at', date("Y"))
			->get();

		$result1 = DB::table('tbl_uji_parameter')->select(($select))
			->join('tbl_satuankerja', 'tbl_uji_parameter.sample_satker', '=', 'tbl_satuankerja.id_satker')
			->groupBy(DB::raw('MONTH(tbl_uji_parameter.created_at)'))
			->where('tbl_satuankerja.kode_satker', 'B027101')
			->whereYear('tbl_uji_parameter.created_at', date("Y"))
			->get();

		$result2 = DB::table('tbl_uji_parameter')->select(($select))
			->join('tbl_satuankerja', 'tbl_uji_parameter.sample_satker', '=', 'tbl_satuankerja.id_satker')
			->groupBy(DB::raw('MONTH(tbl_uji_parameter.created_at)'))
			->where('tbl_satuankerja.kode_satker', 1.06)
			->whereYear('tbl_uji_parameter.created_at', date("Y"))
			->get();

		$arr = array();
		$arr['name'] = 'Aceh';
		foreach ($result as $ch) {
			$bulan = $ch->bulan;
			$jumlah = $ch->jumlah;
			$arr['bulan'][] = $bulan;
			$arr['jumlah'][] = $jumlah;
		}

		$arr1 = array();
		$arr1['name'] = 'Manado';
		foreach ($result1 as $ch1) {
			$bulan = $ch1->bulan;
			$jumlah = $ch1->jumlah;
			$arr1['bulan'][] = $bulan;
			$arr1['jumlah'][] = $jumlah;
		}

		$arr2 = array();
		$arr2['name'] = 'Ambon';
		foreach ($result2 as $ch2) {
			$bulan = $ch2->bulan;
			$jumlah = $ch2->jumlah;
			$arr2['bulan'][] = $bulan;
			$arr2['jumlah'][] = $jumlah;
		}

		$result = array();
		array_push($result, $arr);
		array_push($result, $arr1, $arr2);

		return json_encode($result, JSON_NUMERIC_CHECK);
	}
	public function getDataRequest4(Request $request)
	{
		$user_id = Auth::user()->id;
		$akses = Session::get('_AKSES');
		$role_id = Session::get('_ROLEID');
		$idsatker = Session::get('_ID_SATKER');

		$dataRequest = $request->get('dataRequest');
		$kode = $request->get('kode');
		//	dd($kode);
		$level = Auth::user()->level;
		$level_data = DB::table('tbl_level')->where('id', $level)->first();

		if (Session::get('_LEVEL_NAME') == 'Admin') {
			$dataReq = DB::table('rpt_uji_kalibrasi')->distinct()
				->where('kode_uji', $kode)
				->count('rpt_uji_kalibrasi.nama_pelanggan');
		} else {
			$dataReq = DB::table('rpt_uji_kalibrasi')->distinct()
				->where('kode_uji', $kode)
				->where('id_satker', $idsatker)
				->count('rpt_uji_kalibrasi.nama_pelanggan');

			//->get();
		}

		echo $dataReq;
	}
	public function getDataRequest3(Request $request)
	{
		$user_id = Auth::user()->id;
		$akses = Session::get('_AKSES');
		$role_id = Session::get('_ROLEID');
		$idsatker = Session::get('_ID_SATKER');

		$dataRequest = $request->get('dataRequest');
		$kode = $request->get('kode');
		//	dd($kode);
		$level = Auth::user()->level;
		$level_data = DB::table('tbl_level')->where('id', $level)->first();
		$dataReq = '';
		switch ($dataRequest) {
			case 'plg2':
				if (Session::get('_LEVEL_NAME') == 'Admin' ) {
					$dataReq = DB::table('rpt_uji_kalibrasi')->distinct()
						->where('kode_uji', '01')
						->count('rpt_uji_kalibrasi.nama_pelanggan');
					//dd($dataReq);
					$dataReq[0]->count = $dataReq;
				} else {
					$dataReq = DB::table('rpt_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as count'))
						->where('kode_uji', $kode)
						->where('id_satker', $idsatker)
						->groupBy('rpt_uji_kalibrasi.nama_pelanggan')
						->get();
				}
				break;
			case 'plg':
				if (Session::get('_LEVEL_NAME') == 'Admin' ) {
					//$dataReq = DB::table('tbl_pelanggan')->select(DB::raw('count(id_pelanggan) as count'))->get();
					$dataReq = DB::table('rpt_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as count'))
						->where('kode_uji', $kode)
						->get();
				} else {
					$dataReq = DB::table('rpt_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as count'))
						->where('kode_uji', $kode)
						->where('id_satker', $idsatker)
						->get();
				}
				break;
			case 'pnpb':
				if (Session::get('_LEVEL_NAME') == 'Admin' ) {
					if ($kode == '00') {
						$dataReq = DB::table('tbl_uji_kalibrasi')->select(DB::raw('sum(total_bayar) as count'))
							->get();
					} else {
						$dataReq = DB::table('rpt_uji_kalibrasi')->select(DB::raw('sum(total_bayar) as count'))
							//->whereYear('created_at', date("Y"))
							->where('kode_uji', $kode)
							//->whereIn('status',[1,3,4])  		
							->get();
					}
				} else {
					$dataReq = DB::table('rpt_uji_kalibrasi')->select(DB::raw('sum(total_bayar) as count'))
						//->whereYear('created_at', date("Y"))
						->where('id_satker', $idsatker)
						->where('kode_uji', $kode)
						//->whereIn('status',[1,3,4])  		
						->get();
				}
				break;
			case 'sample':
				if (Session::get('_LEVEL_NAME') == 'Admin') {
					//baru
					$dataReq = DB::table('rpt_uji_kalibrasi')->select(DB::raw('sum(jml_sample) as count'))
						->where('kode_uji', $kode)
						//->groupBy('rpt_uji_kalibrasi.nama_pelanggan') 
						->get();
				} else {
					$dataReq = DB::table('rpt_uji_kalibrasi')->select(DB::raw('sum(jml_sample) as count'))
						->where('id_satker', $idsatker)
						->where('kode_uji', $kode)
						//->groupBy('rpt_uji_kalibrasi.nama_pelanggan') 
						->get();
				}
				break;
		}
		echo $dataReq[0]->count;
	}
	public function getDataRequest(Request $request)
	{

		//$level = Session::get('_LEVEL_NAME');
		$user_id = Auth::user()->id;
		$akses = Session::get('_AKSES');
		$role_id = Session::get('_ROLEID');
		$idsatker = Session::get('_ID_SATKER');

		$jenisPengujian = "All";
		if ($request->has('jenisPengujian')) {
			$jenisPengujian = $request->input('jenisPengujian');
			session(['idx-jenis' => $jenisPengujian]); //save to session
		} else {
			//load from session
			if ($request->session()->has('idx-jenis')) {
				$jenisPengujian = $request->session()->get('idx-jenis', 'All');
			}
		}

		$based = "pengajuan";
		if ($request->has('based')) {
			$based = $request->input('based');
			session(['idx-based' => $based]); //save to session
		} else {
			//load from session
			if ($request->session()->has('idx-based')) {
				$based = $request->session()->get('idx-based', 'pengajuan');
			}
		}

		$tgl1 = date('01-m-Y', strtotime("-2 month")); //awal bulan
		// $tgl1 =  Carbon::now()->addMonthsNoOverflow(-1)->format(date('01-m-Y'));
		if ($request->has('tgl1')) {
			$tgl1 = $request->input('tgl1');
			session(['idx-tgl1' => $tgl1]); //save to session
		} else {
			//load from session
			if ($request->session()->has('idx-tgl1')) {
				$tgl1 = $request->session()->get('idx-tgl1', date(date('01-m-Y')));
			}
		}
		// $tgl2 =  Carbon::now()->addMonthsNoOverflow(1)->format('t-m-Y');
		$tgl2 = date('t-m-Y');  //akhir bulan
		if ($request->has('tgl2')) {
			$tgl2 = $request->input('tgl2');
			session(['idx-tgl2' => $tgl2]); //save to session
		} else {
			//load from session
			if ($request->session()->has('idx-tgl2')) {
				$tgl2 = $request->session()->get('idx-tgl2', date('t-m-Y'));
			}
		}

		$dataRequest = $request->get('dataRequest');
		$kode = $request->get('kode');

		$level = Auth::user()->level;
		$level_data = DB::table('tbl_level')->where('id', $level)->first();
		$dataReq = '';
		switch ($dataRequest) {
			case 'all':
				if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan') {
					$dataReq = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as count'))->where('created_by', $user_id)->where('status', '>', 0)->get();
				} elseif (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_') {
					//$dataReq = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as count'))->where('id_satker', $idsatker)->where('status','>',0)->get();
					$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi', 'tbl_inbox.created_at as start', 'tbl_inbox.updated_at as end', 'tbl_inbox.status as stat', 'tbl_approval.*');
					$count = DB::table('tbl_uji_kalibrasi')->select($select)
						->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
						->leftjoin("tbl_approval", function ($join) {
							$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
								->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
						})
						//->where([['tbl_inbox.role', '=', $role_id ],])
						->where('tbl_uji_kalibrasi.id_satker', $idsatker)
						->where('tbl_uji_kalibrasi.status', '>', 0)
						->orderBy('tbl_inbox.id', 'DESC')
						->groupBy('tbl_uji_kalibrasi.id_pengajuan')
						->get()->count();

					$dataReq = [
						(object) ["count" => $count]
					];
				} elseif (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_') {
					$dataReq = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as count'))->where('id_satker', $idsatker)->where('status', '>', 0)->get();
				} elseif (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Analis' || substr(Session::get('_LEVEL_NAME'), 0, 7) == 'Auditor' || substr(Session::get('_LEVEL_NAME'), 0, 11) == 'Tim Penilai' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Lead Auditor' || substr(Session::get('_LEVEL_NAME'), 0, 21) == 'Verifikator/Validator') {
					$dataReq = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as count'))->where('id_satker', $idsatker)->where('status', '>', 0)->get();
				} elseif (substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan' || substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Admin Eksekutif') {
					//$dataReq = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as count'))->where('id_satker', $idsatker)->where('status','>',0)->get();
					// $select = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi', 'tbl_inbox.created_at as start', 'tbl_inbox.updated_at as end', 'tbl_inbox.status as stat', 'tbl_approval.*');
					// $count = DB::table('tbl_uji_kalibrasi')->select($select)
					// 	->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
					// 	->leftjoin("tbl_approval", function ($join) {
					// 		$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
					// 			->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
					// 	})
					// 	->where([['tbl_inbox.role', '=', $role_id],])
					// 	->where('tbl_uji_kalibrasi.id_satker', $idsatker)
					// 	->where('tbl_uji_kalibrasi.status', '>', 0)
					// 	->orderBy('tbl_inbox.id', 'DESC')
					// 	->groupBy('tbl_uji_kalibrasi.id_pengajuan')
					// 	->get()->count();

					// $select2 = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi');
					// $count2 = DB::table('tbl_uji_kalibrasi')->select($select2)
					// 	->where('tbl_uji_kalibrasi.created_pic', $user_id)
					// 	->where('tbl_uji_kalibrasi.status', 0)
					// 	->get()->count();

					// $count3 = $count + $count2;

					
					$dataReqs = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(tbl_uji_kalibrasi.id_pengajuan) as count'))
						->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
						->where('tbl_uji_kalibrasi.id_satker', $idsatker)
						->where('tbl_inbox.approval_by', Auth::user()->id)
						->where([['tbl_inbox.role', '=', $role_id]])
						->whereIn('tbl_inbox.status', [1,3]);
						if ($based != "") {
							if ($based == "pengajuan") {
								$dataReqs->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
							}
							if ($based == "mulai") {
								$dataReqs->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
							}
						}
						if ($jenisPengujian != "All") {
							$dataReqs->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
						}
						$dataReq = $dataReqs->get();
					// $count = DB::table('tbl_uji_kalibrasi')->select('tbl_uji_kalibrasi.id_pengajuan')
					// 	->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
					// 	->leftjoin("tbl_approval", function ($join) {
					// 		$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
					// 			->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
					// 	})
					// 	->where([['tbl_inbox.role', '=', $role_id],])
					// 	->where('tbl_uji_kalibrasi.id_satker', $idsatker)
					// 	->where('tbl_uji_kalibrasi.status', '>', 0)
					// 	->orderBy('tbl_inbox.id', 'DESC')
					// 	->groupBy('tbl_uji_kalibrasi.id_pengajuan')
					// 	->get()->count();

					
				} elseif (substr(Session::get('_LEVEL_NAME'), 0, 8) == 'Penyelia' || substr(Session::get('_LEVEL_NAME'), 0, 30) == 'Manajer/Pengelola Laboratorium' || substr(Session::get('_LEVEL_NAME'), 0, 14) == 'Manajer Teknis') {
					// $dataReq = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as count'))->where('id_satker', $idsatker)->where('status', '>', 0)->get();
					
					$dataReqs = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(tbl_uji_kalibrasi.id_pengajuan) as count'))
						->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
						->where('tbl_uji_kalibrasi.id_satker', $idsatker)
						->where('tbl_inbox.approval_by', Auth::user()->id)
						->where([['tbl_inbox.role', '=', $role_id]])
						->whereIn('tbl_inbox.status', [1,3]);
						if ($based != "") {
							if ($based == "pengajuan") {
								$dataReqs->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
							}
							if ($based == "mulai") {
								$dataReqs->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
							}
						}
						if ($jenisPengujian != "All") {
							$dataReqs->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
						}
						$dataReq = $dataReqs->orderBy('tbl_inbox.id', 'DESC')
									->get();
				} elseif (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Bendahara') {
					//$dataReq = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as count'))->where('id_satker', $idsatker)->where('status','>',0)->get();

					$dataReqs = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(tbl_uji_kalibrasi.id_pengajuan) as count'))
						->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
						->where('tbl_uji_kalibrasi.id_satker', $idsatker)
						->where('tbl_inbox.approval_by', Auth::user()->id)
						->where([['tbl_inbox.role', '=', $role_id]])
						->whereIn('tbl_inbox.status', [1,3]);
						if ($based != "") {
							if ($based == "pengajuan") {
								$dataReqs->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
							}
							if ($based == "mulai") {
								$dataReqs->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
							}
						}
						if ($jenisPengujian != "All") {
							$dataReqs->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
						}
						$dataReq = $dataReqs->orderBy('tbl_inbox.id', 'DESC')
									->get();

				} elseif (substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' || substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI' || substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Manajer Lembaga') {
					// $select = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi', 'tbl_inbox.created_at as start', 'tbl_inbox.updated_at as end', 'tbl_inbox.status as stat', 'tbl_approval.*');
					// $count = DB::table('tbl_uji_kalibrasi')->select($select)
					// 	->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
					// 	->leftjoin("tbl_approval", function ($join) {
					// 		$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
					// 			->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
					// 	})
					// 	->where([['tbl_inbox.role', '=', $role_id],])
					// 	->where('tbl_uji_kalibrasi.id_satker', $idsatker)
					// 	->where('tbl_uji_kalibrasi.status', '>', 0)
					// 	->orderBy('tbl_inbox.id', 'DESC')
					// 	->groupBy('tbl_uji_kalibrasi.id_pengajuan')
					// 	->get()->count();

					// $dataReq = [
					// 	(object) ["count" => $count]
					// ];
					$dataReqs = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(tbl_uji_kalibrasi.id_pengajuan) as count'))
						->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
						->where('tbl_uji_kalibrasi.id_satker', $idsatker)
						->where('tbl_inbox.approval_by', Auth::user()->id)
						->where([['tbl_inbox.role', '=', $role_id]])
						->whereIn('tbl_inbox.status', [1,3]);
						if ($based != "") {
							if ($based == "pengajuan") {
								$dataReqs->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
							}
							if ($based == "mulai") {
								$dataReqs->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
							}
						}
						if ($jenisPengujian != "All") {
							$dataReqs->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
						}
						$dataReq = $dataReqs->orderBy('tbl_inbox.id', 'DESC')
									->get();
				} 
					// elseif ($akses == "ppc") {
					// 	$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi', 'tbl_inbox.created_at as start', 'tbl_inbox.updated_at as end', 'tbl_inbox.status as stat', 'tbl_approval.*');
					// 	$count = DB::table('tbl_uji_kalibrasi')->select($select)
					// 		->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
					// 		->leftjoin("tbl_approval", function ($join) {
					// 			$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
					// 				->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
					// 		})
					// 		->where([['tbl_inbox.role', '=', $role_id],])
					// 		->where('tbl_uji_kalibrasi.id_satker', $idsatker)
					// 		->where('tbl_uji_kalibrasi.status', '>', 0)
					// 		->orderBy('tbl_inbox.id', 'DESC')
					// 		->groupBy('tbl_uji_kalibrasi.id_pengajuan')
					// 		->get()->count();

					// 	$dataReq = [
					// 		(object) ["count" => $count]
					// 	];
					// } elseif ($akses == "kasiu") {
					// 	$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi', 'tbl_inbox.created_at as start', 'tbl_inbox.updated_at as end', 'tbl_inbox.status as stat', 'tbl_approval.*');
					// 	$count = DB::table('tbl_uji_kalibrasi')->select($select)
					// 		->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
					// 		->leftjoin("tbl_approval", function ($join) {
					// 			$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
					// 				->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
					// 		})
					// 		->where([['tbl_inbox.role', '=', $role_id],])
					// 		->where('tbl_uji_kalibrasi.id_satker', $idsatker)
					// 		->where('tbl_uji_kalibrasi.status', '>', 0)
					// 		->orderBy('tbl_inbox.id', 'DESC')
					// 		->groupBy('tbl_uji_kalibrasi.id_pengajuan')
					// 		->get()->count();

					// 	$dataReq = [
					// 		(object) ["count" => $count]
					// 	];
					// } 
				elseif (substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai') {
					// $select = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi', 'tbl_inbox.created_at as start', 'tbl_inbox.updated_at as end', 'tbl_inbox.status as stat', 'tbl_approval.*');
					// $count = DB::table('tbl_uji_kalibrasi')->select($select)
					// 	->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
					// 	->leftjoin("tbl_approval", function ($join) {
					// 		$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
					// 			->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
					// 	})
					// 	// ->where([['tbl_inbox.role', '=', $role_id],])
					// 	->whereYear('tbl_uji_kalibrasi.created_at', date("Y"))
					// 	->whereIn('tbl_uji_kalibrasi.status', [1, 3, 4])
					// 	->where('tbl_uji_kalibrasi.id_satker', $idsatker)
					// 	->where('tbl_uji_kalibrasi.status', '>', 0)
					// 	->orderBy('tbl_inbox.id', 'DESC')
					// 	->groupBy('tbl_uji_kalibrasi.id_pengajuan')
					// 	->get()->count();

					// $select2 = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi');
					// $count2 = DB::table('tbl_uji_kalibrasi')->select($select2)
					// 	->where('tbl_uji_kalibrasi.created_pic', $user_id)
					// 	->where('tbl_uji_kalibrasi.status', 0)
					// 	->get()->count();

					// $count3 = $count + $count2;
					// $dataReq = [
					// 	(object) ["count" => $count3]
					// ];

					$dataReqs = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(tbl_uji_kalibrasi.id_pengajuan) as count'))
						->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
						->where('tbl_uji_kalibrasi.id_satker', $idsatker)
						->where('tbl_inbox.approval_by', Auth::user()->id)
						->where([['tbl_inbox.role', '=', $role_id]])
						->whereIn('tbl_inbox.status', [1,3]);
						if ($based != "") {
							if ($based == "pengajuan") {
								$dataReqs->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
							}
							if ($based == "mulai") {
								$dataReqs->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
							}
						}
						if ($jenisPengujian != "All") {
							$dataReqs->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
						}
						$dataReq = $dataReqs->orderBy('tbl_inbox.id', 'DESC')
									->get();
				} 
					// elseif ($akses == "sekretaris_bskji") {
					// 	$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi', 'tbl_inbox.created_at as start', 'tbl_inbox.updated_at as end', 'tbl_inbox.status as stat', 'tbl_approval.*');
					// 	$count = DB::table('tbl_uji_kalibrasi')->select($select)
					// 		->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
					// 		->leftjoin("tbl_approval", function ($join) {
					// 			$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
					// 				->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
					// 		})
					// 		->where([['tbl_inbox.role', '=', $role_id],])
					// 		->where('tbl_uji_kalibrasi.id_satker', $idsatker)
					// 		->where('tbl_uji_kalibrasi.status', '>', 0)
					// 		->orderBy('tbl_inbox.id', 'DESC')
					// 		->groupBy('tbl_uji_kalibrasi.id_pengajuan')
					// 		->get()->count();

					// 	$select2 = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi');
					// 	$count2 = DB::table('tbl_uji_kalibrasi')->select($select2)
					// 		->where('tbl_uji_kalibrasi.created_pic', $user_id)
					// 		->where('tbl_uji_kalibrasi.status', 0)
					// 		->get()->count();

					// 	$count3 = $count + $count2;
					// 	$dataReq = [
					// 		(object) ["count" => $count3]
					// 	];
					// } elseif ($akses == "kepala_bskji") {
					// 	$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi', 'tbl_inbox.created_at as start', 'tbl_inbox.updated_at as end', 'tbl_inbox.status as stat', 'tbl_approval.*');
					// 	$count = DB::table('tbl_uji_kalibrasi')->select($select)
					// 		->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
					// 		->leftjoin("tbl_approval", function ($join) {
					// 			$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
					// 				->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
					// 		})
					// 		->where([['tbl_inbox.role', '=', $role_id],])
					// 		->where('tbl_uji_kalibrasi.id_satker', $idsatker)
					// 		->where('tbl_uji_kalibrasi.status', '>', 0)
					// 		->orderBy('tbl_inbox.id', 'DESC')
					// 		->groupBy('tbl_uji_kalibrasi.id_pengajuan')
					// 		->get()->count();

					// 	$select2 = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi');
					// 	$count2 = DB::table('tbl_uji_kalibrasi')->select($select2)
					// 		->where('tbl_uji_kalibrasi.created_pic', $user_id)
					// 		->where('tbl_uji_kalibrasi.status', 0)
					// 		->get()->count();

					// 	$count3 = $count + $count2;
					// 	$dataReq = [
					// 		(object) ["count" => $count3]
					// 	];
					// } 
				else {
					$dataReq = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as count'))->get();
				}
				break;
			case 'plg':
				$dataReq = DB::table('tbl_pelanggan')->select(DB::raw('count(id_pelanggan) as count'))->get();
				//$dataReq = DB::table('rpt_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as count'))->get();
				break;
			case 'sample':
				if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan') {
					//old
					$dataReq = DB::table('tbl_uji_sample')->select(DB::raw('count(qty) as count'))->join('tbl_uji_kalibrasi', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_uji_parameter.id_pengajuan')->where('created_by', $user_id)->get();
					//new --> need to be confirmed
				} elseif (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_') {
					//$dataReq = DB::table('tbl_uji_sample')->select(DB::raw('count(qty) as count'))->where('sample_satker', $idsatker)->get();
					//new
					$dataReq = DB::table('rpt_uji_kalibrasi')->select(DB::raw('sum(jml_sample) as count'))->where('id_satker', $idsatker)->get();
				} elseif (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Analis' || substr(Session::get('_LEVEL_NAME'), 0, 7) == 'Auditor' || substr(Session::get('_LEVEL_NAME'), 0, 11) == 'Tim Penilai' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Lead Auditor' || substr(Session::get('_LEVEL_NAME'), 0, 21) == 'Verifikator/Validator') {
					//lama
					$dataReqs = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(tbl_uji_kalibrasi.id_pengajuan) as count'))
						->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
						//->where('tbl_uji_kalibrasi.id_satker', $idsatker)
						->where([['tbl_inbox.role', '=', $role_id],])
						->where('tbl_uji_kalibrasi.id_satker', $idsatker)
						->where('tbl_inbox.approval_by', Auth::user()->id);

						if ($based != "") {
							if ($based == "pengajuan") {
								$dataReqs->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
							}
							if ($based == "mulai") {
								$dataReqs->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
							}
						}
						if ($jenisPengujian != "All") {
							$dataReqs->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
						}

						$dataReq = [
							(object) ["count" => $dataReqs->groupBy('tbl_uji_kalibrasi.id_pengajuan')->get()->count()]
						];
				} elseif (substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan' || substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Admin Eksekutif') {
					//lama
					// $dataReq = DB::table('tbl_uji_sample')->select(DB::raw('count(id_sample) as count'))
					// ->where('sample_satker', $idsatker)
					// ->get();
					//baru
					$dataReq = DB::table('rpt_uji_kalibrasi')->select(DB::raw('sum(jml_sample) as count'))->where('id_satker', $idsatker)->get();
				} elseif (substr(Session::get('_LEVEL_NAME'), 0, 8) == 'Penyelia' || substr(Session::get('_LEVEL_NAME'), 0, 30) == 'Manajer/Pengelola Laboratorium' || substr(Session::get('_LEVEL_NAME'), 0, 14) == 'Manajer Teknis') {
					//lama
					// $dataReq = DB::table('tbl_uji_sample')->select(DB::raw('count(DISTINCT tbl_uji_sample.id_sample) as count'))
					//   ->join('tbl_uji_parameter', 'tbl_uji_sample.id_sample', '=', 'tbl_uji_parameter.id_sample')				  
					//   ->where('sample_satker', $idsatker)
					//   ->distinct('tbl_uji_sample.kode_sample')
					//   ->get();
					//baru
					$dataReq = DB::table('rpt_uji_kalibrasi')->select(DB::raw('sum(jml_sample) as count'))->where('id_satker', $idsatker)->get();
				} elseif (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Bendahara') {
					//lama
					//$dataReq = DB::table('tbl_uji_sample')->select(DB::raw('count(id_sample) as count'))->where('sample_satker', $idsatker)->get();
					//baru
					$dataReq = DB::table('rpt_uji_kalibrasi')->select(DB::raw('sum(jml_sample) as count'))->where('id_satker', $idsatker)->get();
				} else {
					//lama
					//$dataReq = DB::table('tbl_uji_sample')->select(DB::raw('count(id_sample) as count'))->get();
					//baru
					$dataReq = DB::table('rpt_uji_kalibrasi')->select(DB::raw('sum(jml_sample) as count'))->get();
				}
				break;
			case 'samplein':
				$dataReqs = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(tbl_uji_kalibrasi.id_pengajuan) as count'))
						->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
						//->where('tbl_uji_kalibrasi.id_satker', $idsatker)
						->where('tbl_inbox.status', 1)
						->where([['tbl_inbox.role', '=', $role_id],])
						->where('tbl_uji_kalibrasi.id_satker', $idsatker)
						->where('tbl_inbox.approval_by', Auth::user()->id);

						if ($based != "") {
							if ($based == "pengajuan") {
								$dataReqs->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
							}
							if ($based == "mulai") {
								$dataReqs->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
							}
						}
						if ($jenisPengujian != "All") {
							$dataReqs->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
						}

						$dataReq = [
							(object) ["count" => $dataReqs->groupBy('tbl_uji_kalibrasi.id_pengajuan')->get()->count()]
						];
				break;
			case 'sampleall':
				$dataReq = DB::table('tbl_uji_sample')->select(DB::raw('count(DISTINCT tbl_uji_sample.id_sample) as count'))
					->join('tbl_uji_parameter', 'tbl_uji_sample.id_sample', '=', 'tbl_uji_parameter.id_sample')
					->distinct('tbl_uji_sample.kode_sample')
					->get();
				break;
			case 'sampleon':
				if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Analis' || substr(Session::get('_LEVEL_NAME'), 0, 7) == 'Auditor' || substr(Session::get('_LEVEL_NAME'), 0, 11) == 'Tim Penilai' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Lead Auditor' || substr(Session::get('_LEVEL_NAME'), 0, 21) == 'Verifikator/Validator') {

					$dataReqs = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(tbl_uji_kalibrasi.id_pengajuan) as count'))
						->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
						//->where('tbl_uji_kalibrasi.id_satker', $idsatker)
						->where('tbl_inbox.status', 3)
						->where([['tbl_inbox.role', '=', $role_id],])
						->where('tbl_uji_kalibrasi.id_satker', $idsatker)
						->where('tbl_inbox.approval_by', Auth::user()->id);

						if ($based != "") {
							if ($based == "pengajuan") {
								$dataReqs->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
							}
							if ($based == "mulai") {
								$dataReqs->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
							}
						}
						if ($jenisPengujian != "All") {
							$dataReqs->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
						}

						$dataReq = [
							(object) ["count" => $dataReqs->groupBy('tbl_uji_kalibrasi.id_pengajuan')->get()->count()]
						];
				} elseif (substr(Session::get('_LEVEL_NAME'), 0, 8) == 'Penyelia' || substr(Session::get('_LEVEL_NAME'), 0, 30) == 'Manajer/Pengelola Laboratorium' || substr(Session::get('_LEVEL_NAME'), 0, 14) == 'Manajer Teknis') {

					//  $dataReq = DB::table('tbl_uji_sample')->select(DB::raw('count(DISTINCT tbl_uji_sample.id_sample) as count'))
					//   ->join('tbl_uji_parameter', 'tbl_uji_sample.id_sample', '=', 'tbl_uji_parameter.id_sample')
					//  // ->where('tbl_uji_parameter.id_koorlab', $user_id)
					//   ->where('sample_satker', $idsatker)
					//   //->where('tbl_uji_parameter.st',3)
					//   ->where('tbl_uji_parameter.st',2)
					//   ->distinct('tbl_uji_sample.kode_sample')
					//   ->get();

					$sample = DB::table('tbl_uji_sample')
						->where('sample_satker', $idsatker)
						->get();
					$jumlahSelesai = 0;
					foreach ($sample as $sm) {
						$parameter = DB::table('tbl_uji_parameter')->where("id_sample", $sm->id_sample)->get();

						$stateSelesai = false;
						foreach ($parameter as $param) {
							if ($param->st == 2) {
								$stateSelesai = true;
							} else {
								$stateSelesai = false;
								break;
							}
						}

						if ($stateSelesai) {
							$jumlahSelesai = $jumlahSelesai + 1;
						} else {
							$jumlahSelesai = $jumlahSelesai;
						}
					}

					$dataReq = [
						(object) ["count" => $jumlahSelesai]
					];
				} else {
					$dataReq = DB::table('tbl_uji_sample')->select(DB::raw('count(DISTINCT id_sample) as count'))
						->join('tbl_inbox', 'tbl_uji_sample.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
						->where('tbl_inbox.status', 3)
						// ->where('tbl_inbox.approval_by', $user_id)
						->groupBy('tbl_inbox.id_pengajuan')
						->get();
				}
				break;
			case 'prop':
				$dataReq = DB::table('tbl_pelanggan')->select(DB::raw('count(id_pelanggan) as count'))->where('id_provinsi', $kode)->get();
				break;
			case 'kab':
				$dataReq = DB::table('tbl_pelanggan')->select(DB::raw('count(id_pelanggan) as count'))->where('id_kabupaten', $kode)->get();
				break;
			case 'cert':

				// $dataReq = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(id_sample) as count'))
				// 	->join('tbl_uji_sample', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_uji_sample.id_pengajuan')
				// 	->where('tbl_uji_kalibrasi.id_satker', $idsatker)
				// 	->where('tbl_uji_kalibrasi.status', 4)
				// 	// ->groupBy('tbl_uji_kalibrasi.id_pengajuan')
				// 	->get();
				$dataReqs = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(tbl_uji_kalibrasi.id_pengajuan) as count'))
						->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
						//->where('tbl_uji_kalibrasi.id_satker', $idsatker)
						->where('tbl_inbox.status', 1)
						->where([['tbl_inbox.role', '=', $role_id],])
						->where('tbl_uji_kalibrasi.id_satker', $idsatker)
						->where('tbl_inbox.approval_by', Auth::user()->id);

						if ($based != "") {
							if ($based == "pengajuan") {
								$dataReqs->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
							}
							if ($based == "mulai") {
								$dataReqs->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
							}
						}
						if ($jenisPengujian != "All") {
							$dataReqs->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
						}

						$dataReq = [
							(object) ["count" => $dataReqs->groupBy('tbl_uji_kalibrasi.id_pengajuan')->get()->count()]
						];
				break;
			case 'pending':

				//$dataReq = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as count'))->where('id_satker', $idsatker)->where('status','!=' ,4)->where('status','!=' ,0)->get();

				if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Bendahara') {
					//$dataReq = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as count'))->where('id_satker', $idsatker)->where('status','>',0)->get();

					$dataReqs = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(tbl_uji_kalibrasi.id_pengajuan) as count'))
						->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
						->where('tbl_uji_kalibrasi.id_satker', $idsatker)
						->where('tbl_inbox.approval_by', Auth::user()->id)
						->where([['tbl_inbox.role', '=', $role_id]])
						->where('tbl_inbox.status',1);
						if ($based != "") {
							if ($based == "pengajuan") {
								$dataReqs->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
							}
							if ($based == "mulai") {
								$dataReqs->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
							}
						}
						if ($jenisPengujian != "All") {
							$dataReqs->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
						}
						$dataReq = $dataReqs->orderBy('tbl_inbox.id', 'DESC')
									->get();
									
						
				} elseif (substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan' || substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Admin Eksekutif') {
					//$dataReq = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as count'))->where('id_satker', $idsatker)->where('status','>',0)->get();
					$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi', 'tbl_inbox.created_at as start', 'tbl_inbox.updated_at as end', 'tbl_inbox.status as stat', 'tbl_approval.*');
					$count = DB::table('tbl_uji_kalibrasi')->select($select)
						->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
						->leftjoin("tbl_approval", function ($join) {
							$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
								->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
						})
						->where([['tbl_inbox.role', '=', $role_id],])
						->where('tbl_uji_kalibrasi.id_satker', $idsatker)
						->where('tbl_uji_kalibrasi.status', '!=', 0)
						->where('tbl_uji_kalibrasi.status', '!=', 4)
						->orderBy('tbl_inbox.id', 'DESC')
						->groupBy('tbl_uji_kalibrasi.id_pengajuan')
						->get()->count();

					// $select2 = array('tbl_uji_kalibrasi.*','tbl_uji_kalibrasi.created_at as created_at_kalibrasi');
					// $count2 = DB::table('tbl_uji_kalibrasi')->select($select2)
					// ->where('tbl_uji_kalibrasi.created_pic', $user_id)
					// ->where('tbl_uji_kalibrasi.status',0)
					// ->get()->count();

					// $count3 = $count + $count2;
					$dataReq = [
						(object) ["count" => $count]
					];
				} elseif (substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' || substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI' || substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Manajer Lembaga') {
					// $select = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi', 'tbl_inbox.created_at as start', 'tbl_inbox.updated_at as end', 'tbl_inbox.status as stat', 'tbl_approval.*');
					// $count = DB::table('tbl_uji_kalibrasi')->select($select)
					// 	->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
					// 	->leftjoin("tbl_approval", function ($join) {
					// 		$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
					// 			->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
					// 	})
					// 	->where([['tbl_inbox.role', '=', $role_id],])
					// 	->where('tbl_uji_kalibrasi.id_satker', $idsatker)
					// 	->where('tbl_uji_kalibrasi.status', '!=', 0)
					// 	->where('tbl_uji_kalibrasi.status', '!=', 4)
					// 	->orderBy('tbl_inbox.id', 'DESC')
					// 	->groupBy('tbl_uji_kalibrasi.id_pengajuan')
					// 	->get()->count();

					// $dataReq = [
					// 	(object) ["count" => $count]
					// ];
					$dataReqs = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(tbl_uji_kalibrasi.id_pengajuan) as count'))
						->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
						->where('tbl_uji_kalibrasi.id_satker', $idsatker)
						->where('tbl_inbox.approval_by', Auth::user()->id)
						->where([['tbl_inbox.role', '=', $role_id]])
						->where('tbl_inbox.status',1);
						if ($based != "") {
							if ($based == "pengajuan") {
								$dataReqs->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
							}
							if ($based == "mulai") {
								$dataReqs->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
							}
						}
						if ($jenisPengujian != "All") {
							$dataReqs->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
						}
						$dataReq = $dataReqs->orderBy('tbl_inbox.id', 'DESC')
									->get();
				} 
					// elseif ($akses == "ppc") {
					// 	$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi', 'tbl_inbox.created_at as start', 'tbl_inbox.updated_at as end', 'tbl_inbox.status as stat', 'tbl_approval.*');
					// 	$count = DB::table('tbl_uji_kalibrasi')->select($select)
					// 		->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
					// 		->leftjoin("tbl_approval", function ($join) {
					// 			$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
					// 				->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
					// 		})
					// 		->where([['tbl_inbox.role', '=', $role_id],])
					// 		->where('tbl_uji_kalibrasi.id_satker', $idsatker)
					// 		->where('tbl_uji_kalibrasi.status', '!=', 0)
					// 		->where('tbl_uji_kalibrasi.status', '!=', 4)
					// 		->orderBy('tbl_inbox.id', 'DESC')
					// 		->groupBy('tbl_uji_kalibrasi.id_pengajuan')
					// 		->get()->count();

					// 	$dataReq = [
					// 		(object) ["count" => $count]
					// 	];
					// } elseif ($akses == "kasiu") {
					// 	$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi', 'tbl_inbox.created_at as start', 'tbl_inbox.updated_at as end', 'tbl_inbox.status as stat', 'tbl_approval.*');
					// 	$count = DB::table('tbl_uji_kalibrasi')->select($select)
					// 		->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
					// 		->leftjoin("tbl_approval", function ($join) {
					// 			$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
					// 				->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
					// 		})
					// 		->where([['tbl_inbox.role', '=', $role_id],])
					// 		->where('tbl_uji_kalibrasi.id_satker', $idsatker)
					// 		->where('tbl_uji_kalibrasi.status', '!=', 0)
					// 		->where('tbl_uji_kalibrasi.status', '!=', 4)
					// 		->orderBy('tbl_inbox.id', 'DESC')
					// 		->groupBy('tbl_uji_kalibrasi.id_pengajuan')
					// 		->get()->count();

					// 	$dataReq = [
					// 		(object) ["count" => $count]
					// 	];
					// } 
				elseif (substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai') {

					// $select = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi', 'tbl_inbox.created_at as start', 'tbl_inbox.updated_at as end', 'tbl_inbox.status as stat', 'tbl_approval.*');
					// $count = DB::table('tbl_uji_kalibrasi')
					// 	->select($select)
					// 	->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
					// 	->leftjoin("tbl_approval", function ($join) {
					// 		$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
					// 			->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
					// 	})
					// 	->where([['tbl_inbox.role', '=', $role_id],])
					// 	->where('tbl_uji_kalibrasi.id_satker', $idsatker)
					// 	->where('tbl_uji_kalibrasi.status', '!=', 4)
					// 	->where('tbl_uji_kalibrasi.status', '!=', 0)
					// 	->orderBy('tbl_inbox.id', 'DESC')
					// 	->groupBy('tbl_uji_kalibrasi.id_pengajuan')
					// 	->get()->count();

					// $dataReq = [
					// 	(object) ["count" => $count]
					// ];
					$dataReqs = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(tbl_uji_kalibrasi.id_pengajuan) as count'))
						->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
						->where('tbl_uji_kalibrasi.id_satker', $idsatker)
						->where('tbl_inbox.approval_by', Auth::user()->id)
						->where([['tbl_inbox.role', '=', $role_id]])
						->where('tbl_inbox.status',1);
						if ($based != "") {
							if ($based == "pengajuan") {
								$dataReqs->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
							}
							if ($based == "mulai") {
								$dataReqs->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
							}
						}
						if ($jenisPengujian != "All") {
							$dataReqs->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
						}
						$dataReq = $dataReqs->orderBy('tbl_inbox.id', 'DESC')
									->get();
									
				} elseif (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_') {
					//$dataReq = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as count'))->where('id_satker', $idsatker)->where('status','>',0)->get();
					$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi', 'tbl_inbox.created_at as start', 'tbl_inbox.updated_at as end', 'tbl_inbox.status as stat', 'tbl_approval.*');
					$count = DB::table('tbl_uji_kalibrasi')->select($select)
						->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
						->leftjoin("tbl_approval", function ($join) {
							$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
								->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
						})
						//->where([['tbl_inbox.role', '=', $role_id ],])
						->where('tbl_uji_kalibrasi.id_satker', $idsatker)
						->where('tbl_uji_kalibrasi.status', '!=', 0)
						->where('tbl_uji_kalibrasi.status', '!=', 4)
						->orderBy('tbl_inbox.id', 'DESC')
						->groupBy('tbl_uji_kalibrasi.id_pengajuan')
						->get()->count();

					$dataReq = [
						(object) ["count" => $count]
					];
				} else {
					$dataReq = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as count'))->where('id_satker', $idsatker)->where('status', '!=', 4)->where('status', '!=', 0)->get();
				}


				break;
			case 'baru':

				//$dataReq = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as count'))->where('id_satker', $idsatker)->where('status',1)->get();

				if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan') {
					$dataReq = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(tbl_uji_kalibrasi.id_pengajuan) as count'))
						->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
						->where('tbl_uji_kalibrasi.created_by', Auth::user()->id)
						->where('tbl_inbox.status', 1)
						->groupBy('tbl_uji_kalibrasi.id_pengajuan')
						->get();
				} elseif (substr(Session::get('_LEVEL_NAME'), 0, 8) == 'Penyelia' || substr(Session::get('_LEVEL_NAME'), 0, 30) == 'Manajer/Pengelola Laboratorium' || substr(Session::get('_LEVEL_NAME'), 0, 14) == 'Manajer Teknis') {

					$dataReqs = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(tbl_uji_kalibrasi.id_pengajuan) as count'))
						->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
						//->where('tbl_uji_kalibrasi.id_satker', $idsatker)
						->where('tbl_inbox.status', 1)
						->where([['tbl_inbox.role', '=', $role_id],])
						->where('tbl_uji_kalibrasi.id_satker', $idsatker)
						->where('tbl_inbox.approval_by', Auth::user()->id);

						if ($based != "") {
							if ($based == "pengajuan") {
								$dataReqs->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
							}
							if ($based == "mulai") {
								$dataReqs->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
							}
						}
						if ($jenisPengujian != "All") {
							$dataReqs->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
						}

						$dataReq = [
							(object) ["count" => $dataReqs->groupBy('tbl_uji_kalibrasi.id_pengajuan')->get()->count()]
						];
				} else {
						
					$dataReqs = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(tbl_uji_kalibrasi.id_pengajuan) as count'))
						->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
						->where('tbl_uji_kalibrasi.id_satker', $idsatker)
						->where('tbl_inbox.approval_by', Auth::user()->id)
						->where([['tbl_inbox.role', '=', $role_id]])
						->where('tbl_inbox.status', 1);
						if ($based != "") {
							if ($based == "pengajuan") {
								$dataReqs->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
							}
							if ($based == "mulai") {
								$dataReqs->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
							}
						}
						if ($jenisPengujian != "All") {
							$dataReqs->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
						}
						$dataReq = $dataReqs->get();
				}


				break;
			case 'selesai':
				//$dataReq = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as count'))->where('id_satker', $idsatker)->where('status',4)->get();

				// if ($akses == "ppc") {
				// 	$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi', 'tbl_inbox.created_at as start', 'tbl_inbox.updated_at as end', 'tbl_inbox.status as stat', 'tbl_approval.*');
				// 	$count = DB::table('tbl_uji_kalibrasi')->select($select)
				// 		->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
				// 		->leftjoin("tbl_approval", function ($join) {
				// 			$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
				// 				->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
				// 		})
				// 		->where([['tbl_inbox.role', '=', $role_id],])
				// 		->where('tbl_uji_kalibrasi.id_satker', $idsatker)
				// 		//->where('tbl_uji_kalibrasi.status','!=', 0)
				// 		->where('tbl_uji_kalibrasi.status', 4)
				// 		->orderBy('tbl_inbox.id', 'DESC')
				// 		->groupBy('tbl_uji_kalibrasi.id_pengajuan')
				// 		->get()->count();

				// 	$dataReq = [
				// 		(object) ["count" => $count]
				// 	];
				// } else
				if (substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai') {
					$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi', 'tbl_inbox.created_at as start', 'tbl_inbox.updated_at as end', 'tbl_inbox.status as stat', 'tbl_approval.*');
					$count = DB::table('tbl_uji_kalibrasi')->select($select)
						->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
						->leftjoin("tbl_approval", function ($join) {
							$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
								->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
						})
						->where([['tbl_inbox.role', '=', $role_id],])
						->where('tbl_uji_kalibrasi.id_satker', $idsatker)
						->where('tbl_uji_kalibrasi.status', 4)
						->orderBy('tbl_inbox.id', 'DESC')
						->groupBy('tbl_uji_kalibrasi.id_pengajuan')
						->get()->count();

					// $select2 = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi');
					// $count2 = DB::table('tbl_uji_kalibrasi')->select($select2)
					// ->where('tbl_uji_kalibrasi.created_pic', $user_id)
					// ->where('tbl_uji_kalibrasi.status',0)
					// ->get()->count();

					// $count3 = $count + $count2;
					$dataReq = [
						(object) ["count" => $count]
					];
				} 
				// elseif ($akses == "kasiu") {
				// 	$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi', 'tbl_inbox.created_at as start', 'tbl_inbox.updated_at as end', 'tbl_inbox.status as stat', 'tbl_approval.*');
				// 	$count = DB::table('tbl_uji_kalibrasi')->select($select)
				// 		->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
				// 		->leftjoin("tbl_approval", function ($join) {
				// 			$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
				// 				->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
				// 		})
				// 		->where([['tbl_inbox.role', '=', $role_id],])
				// 		->where('tbl_uji_kalibrasi.id_satker', $idsatker)
				// 		->where('tbl_uji_kalibrasi.status', 4)
				// 		->orderBy('tbl_inbox.id', 'DESC')
				// 		->groupBy('tbl_uji_kalibrasi.id_pengajuan')
				// 		->get()->count();

				// 	$dataReq = [
				// 		(object) ["count" => $count]
				// 	];
				// } 
				elseif (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_') {
					//$dataReq = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as count'))->where('id_satker', $idsatker)->where('status','>',0)->get();
					$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi', 'tbl_inbox.created_at as start', 'tbl_inbox.updated_at as end', 'tbl_inbox.status as stat', 'tbl_approval.*');
					$count = DB::table('tbl_uji_kalibrasi')->select($select)
						->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
						->leftjoin("tbl_approval", function ($join) {
							$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
								->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
						})
						//->where([['tbl_inbox.role', '=', $role_id ],])
						->where('tbl_uji_kalibrasi.id_satker', $idsatker)
						->where('tbl_uji_kalibrasi.status', 4)
						->orderBy('tbl_inbox.id', 'DESC')
						->groupBy('tbl_uji_kalibrasi.id_pengajuan')
						->get()->count();

					$dataReq = [
						(object) ["count" => $count]
					];
				} else {
					$dataReqs = DB::table('tbl_uji_kalibrasi')
							->select(DB::raw('count(tbl_uji_kalibrasi.id_pengajuan) as count'))
							->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
							->where('tbl_uji_kalibrasi.id_satker', $idsatker)
							->where('tbl_inbox.status', 3)
							->where('tbl_inbox.approval_by', Auth::user()->id)
							->where([['tbl_inbox.role', '=', $role_id]]);
						if ($based != "") {
							if ($based == "pengajuan") {
								$dataReqs->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
							}
							if ($based == "mulai") {
								$dataReqs->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
							}
						}
						if ($jenisPengujian != "All") {
							$dataReqs->where('tbl_uji_kalibrasi.kode_uji', $jenisPengujian);
						}
						$dataReq = $dataReqs->get();
					
					// $dataReq = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(tbl_uji_kalibrasi.id_pengajuan) as count'))
					// 	->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
					// 	->where('tbl_uji_kalibrasi.id_satker', $idsatker)
					// 	->where('tbl_uji_kalibrasi.status', 1)
					// 	->where('tbl_inbox.approval_by', Auth::user()->id)
					// 	->groupBy('tbl_uji_kalibrasi.id_pengajuan')
					// 	->get();
				}

				break;
			case 'appr':
				if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan') {
					$dataReq = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as count'))->where('created_by', Auth::user()->id)->where('status', 4)->get();
				} else {
					$dataReq = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as count'))->where('id_satker', $idsatker)->where('status', 4)->get();
				}
				break;

			case 'wait':
				if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan') {
					//$dataReq = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as count'))->where('created_by', Auth::user()->id)->where('status',3)->get();
					$select = array('tbl_uji_kalibrasi.created_at as created', 'tbl_uji_kalibrasi.status as state', 'tbl_uji_kalibrasi.uraian_pengujian', 'tbl_uji_kalibrasi.no_berita_acara', 'tbl_inbox.*', 'tbl_approval.output');
					$count = DB::table('tbl_uji_kalibrasi')->select($select)
						->join('tbl_inbox', 'tbl_inbox.id_pengajuan', '=', 'tbl_uji_kalibrasi.id_pengajuan')
						->leftjoin("tbl_approval", function ($join) {
							$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
								->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
						})
						->where('tbl_uji_kalibrasi.created_by', $user_id)
						//->where('tbl_uji_kalibrasi.status','!=','0')
						->where('tbl_uji_kalibrasi.status', '!=', 0)
						->where('tbl_uji_kalibrasi.status', '!=', 4)
						->groupBy('tbl_inbox.id_pengajuan')
						->orderBy('tbl_uji_kalibrasi.id_pengajuan', 'desc')
						->get()->count();

					$dataReq = [
						(object) [
							"count" => $count
						]
					];
				} else {
					$dataReq = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as count'))->where('id_satker', $idsatker)->where('status', 3)->get();
				}
				break;
			case 'rjct':
				if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan') {
					$dataReq = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as count'))->where('created_by', Auth::user()->id)->where('status', 2)->get();
				} else {
					$dataReq = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as count'))->where('id_satker', $idsatker)->where('status', 2)->get();
				}
				break;
			case 'pnpb':

				//$dataReq = DB::table('tbl_uji_parameter')->select(DB::raw('sum(tarif_kriteria_uji) as count'))
				//->whereYear('created_at', date("Y"))
				// ->get();

				//##########update confirm Om Sarwo 6-09-2021 --> pnpb dari table uji Kalibrasi
				//old
				$dataReq = DB::table('tbl_uji_kalibrasi')->select(DB::raw('sum(total_bayar) as count'))
					->whereYear('created_at', date("Y"))
					->whereIn('status', [1, 3, 4])
					->get();
				//new 
				// $dataReq = DB::table('rpt_uji_kalibrasi')->select(DB::raw('sum(total_bayar) as count'))
				// 	->whereYear('created_at', date("Y"))
				// 	//->whereIn('status',[1,3,4])  		
				// 	->get();


				break;
			case 'target':
				if (Session::get('_LEVEL_NAME') == 'Admin') {
					$dataReq = DB::table('tbl_target')->select(DB::raw('sum(nominal) as count'))->where('tahun', date("Y"))->get();
				} else {
					$dataReq = DB::table('tbl_target')->select(DB::raw('sum(nominal) as count'))->where('id_satker', $idsatker)->where('tahun', date("Y"))->get();
				}
				break;
		}
		echo $dataReq[0]->count;
	}
	public function getDataRequestDashboardTotal($based, $tgl1, $tgl2, $jenisPengujian, $idsatker)
	{
		// helper untuk filter
		$applyFilters = function ($query) use ($idsatker, $based, $tgl1, $tgl2) {
			if ($idsatker > 0 && $idsatker != 'All') {
				$query->where('tbl_uji_kalibrasi.id_satker', $idsatker);
			}

			if ($based != "") {
				$range = [Carbon::parse($tgl1)->startOfDay(), Carbon::parse($tgl2)->endOfDay()];

				switch ($based) {
					case "pengajuan":
					case "order":
						$query->whereBetween('tbl_uji_kalibrasi.created_at', $range);
						break;
					case "mulai":
						$query->whereBetween('tbl_inbox.created_at', $range);
						break;
					case "selesai":
						$query->whereBetween('tbl_uji_kalibrasi.tgl_pengujian', $range);
						break;
				}
			}

			return $query;
		};

		// query builder dasar
		$baseQuery = function () {
			return DB::table('tbl_uji_kalibrasi')
				->select('tbl_uji_kalibrasi.id_pengajuan', 'tbl_uji_kalibrasi.kode_uji')
				->leftJoin("tbl_approval", function ($join) {
					$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
						->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
				})
				->where('tbl_uji_kalibrasi.status', '>', 0)
				->whereNotIn('tbl_uji_kalibrasi.status', [0, 2]);
		};

		// semua data (tanpa filter kode_uji)
		$all = $applyFilters($baseQuery())
			->groupBy('tbl_uji_kalibrasi.id_pengajuan')
			->get()
			->count();

		// daftar kode_uji & label
		$jenis = [
			'01' => 'pengujian',
			'02' => 'sampling',
			'03' => 'kalibrasi',
			'05' => 'sertifikasi',
			'06' => 'pelatihan',
			'07' => 'inspeksi',
			'08' => 'teknologi',
			'09' => 'konsultasi',
			'10' => 'inkubator',
			'11' => 'ti',
			'12' => 'lainnya',
			'13' => 'litbangyasa',
			'14' => 'rbpi',
		];

		// query sekali untuk semua kode_uji
		$counts = $applyFilters($baseQuery())
			->select('tbl_uji_kalibrasi.kode_uji', DB::raw('COUNT(DISTINCT tbl_uji_kalibrasi.id_pengajuan) as total'))
			->groupBy('tbl_uji_kalibrasi.kode_uji')
			->pluck('total', 'tbl_uji_kalibrasi.kode_uji')
			->toArray();

		// rakit hasil akhir
		$data['order'] = ['all' => $all];

		foreach ($jenis as $kode => $label) {
			$data['order'][$label] = $counts[$kode] ?? 0;
		}

		return $data;
	}

	public function getDataRequestDashboardTotalSelesai($based, $tgl1, $tgl2, $jenisPengujian, $idsatker)
	{
		// helper filter
		$applyFilters = function ($query) use ($idsatker, $based, $tgl1, $tgl2) {
			if ($idsatker > 0 && $idsatker != 'All') {
				$query->where('tbl_uji_kalibrasi.id_satker', $idsatker);
			}

			if ($based != "") {
				$range = [Carbon::parse($tgl1)->startOfDay(), Carbon::parse($tgl2)->endOfDay()];

				switch ($based) {
					case "pengajuan":
					case "order":
						$query->whereBetween('tbl_uji_kalibrasi.created_at', $range);
						break;
					case "mulai":
						$query->whereBetween('tbl_inbox.created_at', $range);
						break;
					case "selesai":
						$query->whereBetween('tbl_uji_kalibrasi.tgl_pengujian', $range);
						break;
				}
			}

			return $query;
		};

		// query dasar
		$baseQuery = function () {
			return DB::table('tbl_uji_kalibrasi')
				->select('tbl_uji_kalibrasi.id_pengajuan', 'tbl_uji_kalibrasi.kode_uji')
				->leftJoin("tbl_approval", function ($join) {
					$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
						->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
				})
				->where(function ($query) {
					$query->whereNotNull("file_lhu")
						->orWhere('tbl_uji_kalibrasi.status', 4);
				});
		};

		// semua data selesai (all)
		$all = $applyFilters($baseQuery())
			->groupBy('tbl_uji_kalibrasi.id_pengajuan')
			->get()
			->count();

		// mapping kode_uji → label
		$jenis = [
			'01' => 'pengujian',
			'02' => 'sampling',
			'03' => 'kalibrasi',
			'05' => 'sertifikasi',
			'06' => 'pelatihan',
			'07' => 'inspeksi',
			'08' => 'teknologi',
			'09' => 'konsultasi',
			'10' => 'inkubator',
			'11' => 'ti',
			'12' => 'lainnya',
			'13' => 'litbangyasa',
			'14' => 'rbpi',
		];

		// query group by kode_uji, langsung count unik id_pengajuan
		$counts = $applyFilters($baseQuery())
			->select('tbl_uji_kalibrasi.kode_uji', DB::raw('COUNT(DISTINCT tbl_uji_kalibrasi.id_pengajuan) as total'))
			->groupBy('tbl_uji_kalibrasi.kode_uji')
			->pluck('total', 'kode_uji')
			->toArray();

		// rakit hasil akhir
		$data['selesai'] = ['all' => $all];

		foreach ($jenis as $kode => $label) {
			$data['selesai'][$label] = $counts[$kode] ?? 0;
		}

		return $data;
	}

	public function getDataRequestDashboardTotalSertifikatSelesai($based, $tgl1, $tgl2, $jenisPengujian, $idsatker)
	{
		$data['sert_selesai'] = [];

		// helper filter
		$applyFilters = function ($query) use ($idsatker, $based, $tgl1, $tgl2) {
			if ($idsatker > 0 && $idsatker != 'All') {
				$query->where('tbl_uji_kalibrasi.id_satker', $idsatker);
			}

			if ($based != "") {
				$range = [Carbon::parse($tgl1)->startOfDay(), Carbon::parse($tgl2)->endOfDay()];

				switch ($based) {
					case "pengajuan":
					case "order":
						$query->whereBetween('tbl_uji_kalibrasi.created_at', $range);
						break;
					case "mulai":
						$query->whereBetween('tbl_inbox.created_at', $range);
						break;
					case "selesai":
						$query->whereBetween('tbl_uji_kalibrasi.tgl_pengujian', $range);
						break;
				}
			}

			return $query;
		};

		// query dasar
		$baseQuery = function () {
			return DB::table('tbl_uji_kalibrasi')
				->select('tbl_uji_kalibrasi.id_pengajuan', 'tbl_uji_kalibrasi.kode_uji')
				->join('tbl_uji_sample', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_uji_sample.id_pengajuan')
				->where(function ($query) {
					$query->whereNotNull("file_lhu")
						->orWhere('tbl_uji_kalibrasi.status', 4);
				})
				->whereNotNull('tbl_uji_sample.kode_lhu')
				->whereNotIn('tbl_uji_kalibrasi.status', [0, 2]);
		};

		// total semua (tanpa filter kode_uji)
		$all = $applyFilters($baseQuery())
			->groupBy('tbl_uji_kalibrasi.id_pengajuan')
			->get()
			->count();
		$data['sert_selesai']['all'] = $all;

		// daftar kode_uji & label
		$jenis = [
			'01' => 'pengujian',
			'02' => 'sampling',
			'03' => 'kalibrasi',
			'05' => 'sertifikasi',
			'06' => 'pelatihan',
			'07' => 'inspeksi',
			'08' => 'teknologi',
			'09' => 'konsultasi',
			'10' => 'inkubator',
			'11' => 'ti',
			'12' => 'lainnya',
			'13' => 'litbangyasa',
			'14' => 'rbpi',
		];

		// ambil count per kode_uji sekali query
		$counts = $applyFilters($baseQuery())
			->select('tbl_uji_kalibrasi.kode_uji', DB::raw('COUNT(DISTINCT tbl_uji_kalibrasi.id_pengajuan) as total'))
			->groupBy('tbl_uji_kalibrasi.kode_uji')
			->pluck('total', 'tbl_uji_kalibrasi.kode_uji')
			->toArray();

		// rakit hasil akhir
		foreach ($jenis as $kode => $label) {
			$data['sert_selesai'][$label] = $counts[$kode] ?? 0;
		}

		return $data;
	}

	public function getDataRequestDashboardTotalBelumSelesai($based, $tgl1, $tgl2, $jenisPengujian, $idsatker)
	{
		$data['belum'] = [];

		// helper filter
		$applyFilters = function ($query) use ($idsatker, $based, $tgl1, $tgl2) {
			if ($idsatker > 0 && $idsatker != 'All') {
				$query->where('tbl_uji_kalibrasi.id_satker', $idsatker);
			}

			if ($based != "") {
				$range = [Carbon::parse($tgl1)->startOfDay(), Carbon::parse($tgl2)->endOfDay()];

				switch ($based) {
					case "pengajuan":
					case "order":
						$query->whereBetween('tbl_uji_kalibrasi.created_at', $range);
						break;
					case "mulai":
						$query->whereBetween('tbl_inbox.created_at', $range);
						break;
					case "selesai":
						$query->whereBetween('tbl_uji_kalibrasi.tgl_pengujian', $range);
						break;
				}
			}

			return $query;
		};

		// query dasar
		$baseQuery = function () {
			return DB::table('tbl_uji_kalibrasi')
				->select('tbl_uji_kalibrasi.id_pengajuan', 'tbl_uji_kalibrasi.kode_uji')
				->leftJoin("tbl_approval", function ($join) {
					$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
						->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
				})
				->whereNull("file_lhu")
				->whereIn('tbl_uji_kalibrasi.status', [1, 3]);
		};

		// total semua
		$all = $applyFilters($baseQuery())
			->groupBy('tbl_uji_kalibrasi.id_pengajuan')
			->get()
			->count();
		$data['belum']['all'] = $all;

		// daftar jenis uji
		$jenis = [
			'01' => 'pengujian',
			'02' => 'sampling',
			'03' => 'kalibrasi',
			'05' => 'sertifikasi',
			'06' => 'pelatihan',
			'07' => 'inspeksi',
			'08' => 'teknologi',
			'09' => 'konsultasi',
			'10' => 'inkubator',
			'11' => 'ti',
			'12' => 'lainnya',
			'13' => 'litbangyasa',
			'14' => 'rbpi',
		];

		// ambil count per kode_uji sekali query
		$counts = $applyFilters($baseQuery())
			->select('tbl_uji_kalibrasi.kode_uji', DB::raw('COUNT(DISTINCT tbl_uji_kalibrasi.id_pengajuan) as total'))
			->groupBy('tbl_uji_kalibrasi.kode_uji')
			->pluck('total', 'tbl_uji_kalibrasi.kode_uji')
			->toArray();

		// rakit hasil akhir
		foreach ($jenis as $kode => $label) {
			$data['belum'][$label] = $counts[$kode] ?? 0;
		}

		return $data;
	}

	public function getDataRequestDashboardTotalSertifikatBelumSelesai($based, $tgl1, $tgl2, $jenisPengujian, $idsatker)
	{
		$data['sert_belum'] = [];

		// helper filter
		$applyFilters = function ($query) use ($idsatker, $based, $tgl1, $tgl2) {
			if ($idsatker > 0 && $idsatker != 'All') {
				$query->where('tbl_uji_kalibrasi.id_satker', $idsatker);
			}

			if ($based != "") {
				$range = [Carbon::parse($tgl1)->startOfDay(), Carbon::parse($tgl2)->endOfDay()];

				switch ($based) {
					case "pengajuan":
					case "order":
						$query->whereBetween('tbl_uji_kalibrasi.created_at', $range);
						break;
					case "mulai":
						$query->whereBetween('tbl_inbox.created_at', $range);
						break;
					case "selesai":
						$query->whereBetween('tbl_uji_kalibrasi.tgl_pengujian', $range);
						break;
				}
			}

			return $query;
		};

		// query dasar
		$baseQuery = function () {
			return DB::table('tbl_uji_kalibrasi')
				->select('tbl_uji_kalibrasi.id_pengajuan', 'tbl_uji_kalibrasi.kode_uji')
				->join('tbl_uji_sample', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_uji_sample.id_pengajuan')
				->whereIn('tbl_uji_kalibrasi.status', [1, 3])
				->whereNull("file_lhu")
				->whereNotNull('tbl_uji_sample.kode_lhu');
		};

		// total semua
		$all = $applyFilters($baseQuery())
			->groupBy('tbl_uji_kalibrasi.id_pengajuan')
			->get()
			->count();
		$data['sert_belum']['all'] = $all;

		// daftar jenis uji
		$jenis = [
			'01' => 'pengujian',
			'02' => 'sampling',
			'03' => 'kalibrasi',
			'05' => 'sertifikasi',
			'06' => 'pelatihan',
			'07' => 'inspeksi',
			'08' => 'teknologi',
			'09' => 'konsultasi',
			'10' => 'inkubator',
			'11' => 'ti',
			'12' => 'lainnya',
			'13' => 'litbangyasa',
			'14' => 'rbpi',
			'15' => 'rancang',
		];

		// ambil count per kode_uji
		$counts = $applyFilters($baseQuery())
			->select('tbl_uji_kalibrasi.kode_uji', DB::raw('COUNT(DISTINCT tbl_uji_kalibrasi.id_pengajuan) as total'))
			->groupBy('tbl_uji_kalibrasi.kode_uji')
			->pluck('total', 'tbl_uji_kalibrasi.kode_uji')
			->toArray();

		// isi data akhir
		foreach ($jenis as $kode => $label) {
			$data['sert_belum'][$label] = $counts[$kode] ?? 0;
		}

		return $data;
	}

	public function getDataRequestDashboardTotalSample($based, $tgl1, $tgl2, $jenisPengujian, $idsatker)
	{
		$data['sample'] = [];

		// helper filter
		$applyFilters = function ($query) use ($idsatker, $based, $tgl1, $tgl2) {
			if ($idsatker > 0 && $idsatker != 'All') {
				$query->where('tbl_uji_kalibrasi.id_satker', $idsatker);
			}

			if ($based != "") {
				$range = [Carbon::parse($tgl1)->startOfDay(), Carbon::parse($tgl2)->endOfDay()];
				switch ($based) {
					case "pengajuan":
					case "order":
						$query->whereBetween('tbl_uji_kalibrasi.created_at', $range);
						break;
					case "mulai":
						$query->whereBetween('tbl_inbox.created_at', $range);
						break;
					case "selesai":
						$query->whereBetween('tbl_uji_kalibrasi.tgl_pengujian', $range);
						break;
				}
			}
			return $query;
		};

		// query dasar
		$baseQuery = function () {
			return DB::table('tbl_uji_kalibrasi')
				->select('tbl_uji_kalibrasi.id_pengajuan', 'tbl_uji_kalibrasi.kode_uji')
				->join('tbl_uji_sample', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_uji_sample.id_pengajuan')
				->whereNotIn('tbl_uji_kalibrasi.status', [0, 2]);
		};

		// total all
		$all = $applyFilters($baseQuery())
			->groupBy('tbl_uji_kalibrasi.id_pengajuan')
			->get()
			->count();
		$data['sample']['all'] = $all;

		// daftar kode_uji
		$jenis = [
			'01' => 'pengujian',
			'02' => 'sampling',
			'03' => 'kalibrasi',
			'05' => 'sertifikasi',
			'06' => 'pelatihan',
			'07' => 'inspeksi',
			'08' => 'teknologi',
			'09' => 'konsultasi',
			'10' => 'inkubator',
			'11' => 'ti',
			'12' => 'lainnya',
			'13' => 'litbangyasa',
			'14' => 'rbpi',
			'15' => 'rancang',
			'16' => 'uji_profisiensi',
			'17' => 'produsen_bahan_acuan',
		];

		// ambil count per kode_uji
		$counts = $applyFilters($baseQuery())
			->select('tbl_uji_kalibrasi.kode_uji', DB::raw('COUNT(DISTINCT tbl_uji_kalibrasi.id_pengajuan) as total'))
			->groupBy('tbl_uji_kalibrasi.kode_uji')
			->pluck('total', 'tbl_uji_kalibrasi.kode_uji')
			->toArray();

		// isi hasil akhir
		foreach ($jenis as $kode => $label) {
			$data['sample'][$label] = $counts[$kode] ?? 0;
		}

		return $data;
	}

	public function getDataRequestDashboardAPITotal($based, $tgl1, $tgl2, $jenisPengujian, $idsatker, $jenis_insert)
	{
		$user_id = Auth::user()->id;
		$akses = Session::get('_AKSES');
		$role_id = Session::get('_ROLEID');
		$data['order'] = [];

		$all = DB::table('rpt_uji_kalibrasi')->select('rpt_uji_kalibrasi.id_pengajuan')->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker');

		if ($idsatker > 0 && $idsatker != 'All') {
			$all->where('rpt_uji_kalibrasi.id_satker', $idsatker);
		}

		if ($based != "") {
			//dd('01');
			if ($based == "order") {
				$all->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			if ($based == "selesai") {
				$all->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			if ($based == "bayar") {
				$all->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
		}

		if ($jenis_insert != "semuanon") {
			if ($jenis_insert == 'api') {
				$kode_metode = 1;
			} elseif ($jenis_insert == 'upload') {
				$kode_metode = 2;
			} else {
				$kode_metode = 3;
			}

			$all->where('rpt_uji_kalibrasi.st', $kode_metode);

		}

		$data['order'] = array_merge($data['order'], ["all" => $all->groupBy('rpt_uji_kalibrasi.id_pengajuan')->get()->count()]);

		$pengujian = DB::table('rpt_uji_kalibrasi')->select('rpt_uji_kalibrasi.id_pengajuan')->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
			->where('rpt_uji_kalibrasi.kode_uji', '01');


		if ($idsatker > 0 && $idsatker != 'All') {
			$pengujian->where('rpt_uji_kalibrasi.id_satker', $idsatker);
		}

		if ($based != "") {
			if ($based == "order") {
				$pengujian->whereBetween('rpt_uji_kalibrasi.tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			if ($based == "selesai") {
				$pengujian->whereBetween('rpt_uji_kalibrasi.tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			
			if ($based == "bayar") {
				$pengujian->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
		}


		if ($jenis_insert != "semuanon") {
			if ($jenis_insert == 'api') {
				$kode_metode = 1;
			} elseif ($jenis_insert == 'upload') {
				$kode_metode = 2;
			} else {
				$kode_metode = 3;
			}

			$pengujian->where('rpt_uji_kalibrasi.st', $kode_metode);

		}

		$data['order'] = array_merge($data['order'], ["pengujian" => $pengujian->groupBy('rpt_uji_kalibrasi.id_pengajuan')->get()->count()]);

		$sampling = DB::table('rpt_uji_kalibrasi')->select('rpt_uji_kalibrasi.id_pengajuan')->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
			->where('rpt_uji_kalibrasi.kode_uji', '02');


		if ($idsatker > 0 && $idsatker != 'All') {
			$sampling->where('rpt_uji_kalibrasi.id_satker', $idsatker);
		}

		if ($based != "") {
			if ($based == "order") {
				$sampling->whereBetween('rpt_uji_kalibrasi.tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			if ($based == "selesai") {
				$sampling->whereBetween('rpt_uji_kalibrasi.tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			
			if ($based == "bayar") {
				$sampling->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
		}

		if ($jenis_insert != "semuanon") {
			if ($jenis_insert == 'api') {
				$kode_metode = 1;
			} elseif ($jenis_insert == 'upload') {
				$kode_metode = 2;
			} else {
				$kode_metode = 3;
			}

			$sampling->where('rpt_uji_kalibrasi.st', $kode_metode);

		}

		$data['order'] = array_merge($data['order'], ["sampling" => $sampling->groupBy('rpt_uji_kalibrasi.id_pengajuan')->get()->count()]);

		$kalibrasi = DB::table('rpt_uji_kalibrasi')->select('rpt_uji_kalibrasi.id_pengajuan')->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
			->where('rpt_uji_kalibrasi.kode_uji', '03');


		if ($idsatker > 0 && $idsatker != 'All') {
			$kalibrasi->where('rpt_uji_kalibrasi.id_satker', $idsatker);
		}

		if ($based != "") {
			if ($based == "order") {
				$kalibrasi->whereBetween('rpt_uji_kalibrasi.tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			if ($based == "selesai") {
				$kalibrasi->whereBetween('rpt_uji_kalibrasi.tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			
			if ($based == "bayar") {
				$kalibrasi->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
		}

		if ($jenis_insert != "semuanon") {
			if ($jenis_insert == 'api') {
				$kode_metode = 1;
			} elseif ($jenis_insert == 'upload') {
				$kode_metode = 2;
			} else {
				$kode_metode = 3;
			}

			$kalibrasi->where('rpt_uji_kalibrasi.st', $kode_metode);

		}

		$data['order'] = array_merge($data['order'], ["kalibrasi" => $kalibrasi->groupBy('rpt_uji_kalibrasi.id_pengajuan')->get()->count()]);

		$sertifikasi = DB::table('rpt_uji_kalibrasi')->select('rpt_uji_kalibrasi.id_pengajuan')->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
			->where('rpt_uji_kalibrasi.kode_uji', '05');


		if ($idsatker > 0 && $idsatker != 'All') {
			$sertifikasi->where('rpt_uji_kalibrasi.id_satker', $idsatker);
		}

		if ($based != "") {
			if ($based == "order") {
				$sertifikasi->whereBetween('rpt_uji_kalibrasi.tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			if ($based == "selesai") {
				$sertifikasi->whereBetween('rpt_uji_kalibrasi.tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			
			if ($based == "bayar") {
				$sertifikasi->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
		}

		if ($jenis_insert != "semuanon") {
			if ($jenis_insert == 'api') {
				$kode_metode = 1;
			} elseif ($jenis_insert == 'upload') {
				$kode_metode = 2;
			} else {
				$kode_metode = 3;
			}

			$sertifikasi->where('rpt_uji_kalibrasi.st', $kode_metode);

		}

		$data['order'] = array_merge($data['order'], ["sertifikasi" => $sertifikasi->groupBy('rpt_uji_kalibrasi.id_pengajuan')->get()->count()]);

		$pelatihan = DB::table('rpt_uji_kalibrasi')->select('rpt_uji_kalibrasi.id_pengajuan')->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
			->where('rpt_uji_kalibrasi.kode_uji', '06');


		if ($idsatker > 0 && $idsatker != 'All') {
			$pelatihan->where('rpt_uji_kalibrasi.id_satker', $idsatker);
		}

		if ($based != "") {
			if ($based == "order") {
				$pelatihan->whereBetween('rpt_uji_kalibrasi.tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			if ($based == "selesai") {
				$pelatihan->whereBetween('rpt_uji_kalibrasi.tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			
			if ($based == "bayar") {
				$pelatihan->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
		}

		if ($jenis_insert != "semuanon") {
			if ($jenis_insert == 'api') {
				$kode_metode = 1;
			} elseif ($jenis_insert == 'upload') {
				$kode_metode = 2;
			} else {
				$kode_metode = 3;
			}

			$pelatihan->where('rpt_uji_kalibrasi.st', $kode_metode);

		}

		$data['order'] = array_merge($data['order'], ["pelatihan" => $pelatihan->groupBy('rpt_uji_kalibrasi.id_pengajuan')->get()->count()]);

		$inspeksi = DB::table('rpt_uji_kalibrasi')->select('rpt_uji_kalibrasi.id_pengajuan')->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
			->where('rpt_uji_kalibrasi.kode_uji', '07');


		if ($idsatker > 0 && $idsatker != 'All') {
			$inspeksi->where('rpt_uji_kalibrasi.id_satker', $idsatker);
		}

		if ($based != "") {
			if ($based == "order") {
				$inspeksi->whereBetween('rpt_uji_kalibrasi.tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			if ($based == "selesai") {
				$inspeksi->whereBetween('rpt_uji_kalibrasi.tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			
			if ($based == "bayar") {
				$inspeksi->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
		}

		if ($jenis_insert != "semuanon") {
			if ($jenis_insert == 'api') {
				$kode_metode = 1;
			} elseif ($jenis_insert == 'upload') {
				$kode_metode = 2;
			} else {
				$kode_metode = 3;
			}

			$inspeksi->where('rpt_uji_kalibrasi.st', $kode_metode);

		}

		$data['order'] = array_merge($data['order'], ["inspeksi" => $inspeksi->groupBy('rpt_uji_kalibrasi.id_pengajuan')->get()->count()]);

		$teknologi = DB::table('rpt_uji_kalibrasi')->select('rpt_uji_kalibrasi.id_pengajuan')->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
			->where('rpt_uji_kalibrasi.kode_uji', '08');


		if ($idsatker > 0 && $idsatker != 'All') {
			$teknologi->where('rpt_uji_kalibrasi.id_satker', $idsatker);
		}

		if ($based != "") {
			if ($based == "order") {
				$teknologi->whereBetween('rpt_uji_kalibrasi.tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			if ($based == "selesai") {
				$teknologi->whereBetween('rpt_uji_kalibrasi.tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			
			if ($based == "bayar") {
				$teknologi->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
		}

		if ($jenis_insert != "semuanon") {
			if ($jenis_insert == 'api') {
				$kode_metode = 1;
			} elseif ($jenis_insert == 'upload') {
				$kode_metode = 2;
			} else {
				$kode_metode = 3;
			}

			$teknologi->where('rpt_uji_kalibrasi.st', $kode_metode);

		}

		$data['order'] = array_merge($data['order'], ["teknologi" => $teknologi->groupBy('rpt_uji_kalibrasi.id_pengajuan')->get()->count()]);

		$konsultasi = DB::table('rpt_uji_kalibrasi')->select('rpt_uji_kalibrasi.id_pengajuan')->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
			->where('rpt_uji_kalibrasi.kode_uji', '09');


		if ($idsatker > 0 && $idsatker != 'All') {
			$konsultasi->where('rpt_uji_kalibrasi.id_satker', $idsatker);
		}

		if ($based != "") {
			if ($based == "order") {
				$konsultasi->whereBetween('rpt_uji_kalibrasi.tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			if ($based == "selesai") {
				$konsultasi->whereBetween('rpt_uji_kalibrasi.tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			
			if ($based == "bayar") {
				$konsultasi->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
		}

		if ($jenis_insert != "semuanon") {
			if ($jenis_insert == 'api') {
				$kode_metode = 1;
			} elseif ($jenis_insert == 'upload') {
				$kode_metode = 2;
			} else {
				$kode_metode = 3;
			}

			$konsultasi->where('rpt_uji_kalibrasi.st', $kode_metode);

		}

		$data['order'] = array_merge($data['order'], ["konsultasi" => $konsultasi->groupBy('rpt_uji_kalibrasi.id_pengajuan')->get()->count()]);

		$inkubator = DB::table('rpt_uji_kalibrasi')->select('rpt_uji_kalibrasi.id_pengajuan')->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
			->where('rpt_uji_kalibrasi.kode_uji', '10');


		if ($idsatker > 0 && $idsatker != 'All') {
			$inkubator->where('rpt_uji_kalibrasi.id_satker', $idsatker);
		}

		if ($based != "") {
			if ($based == "order") {
				$inkubator->whereBetween('rpt_uji_kalibrasi.tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			if ($based == "selesai") {
				$inkubator->whereBetween('rpt_uji_kalibrasi.tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			
			if ($based == "bayar") {
				$inkubator->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
		}

		if ($jenis_insert != "semuanon") {
			if ($jenis_insert == 'api') {
				$kode_metode = 1;
			} elseif ($jenis_insert == 'upload') {
				$kode_metode = 2;
			} else {
				$kode_metode = 3;
			}

			$inkubator->where('rpt_uji_kalibrasi.st', $kode_metode);

		}

		$data['order'] = array_merge($data['order'], ["inkubator" => $inkubator->groupBy('rpt_uji_kalibrasi.id_pengajuan')->get()->count()]);

		$ti = DB::table('rpt_uji_kalibrasi')->select('rpt_uji_kalibrasi.id_pengajuan')->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
			->where('rpt_uji_kalibrasi.kode_uji', '11');


		if ($idsatker > 0 && $idsatker != 'All') {
			$ti->where('rpt_uji_kalibrasi.id_satker', $idsatker);
		}

		if ($based != "") {
			if ($based == "order") {
				$ti->whereBetween('rpt_uji_kalibrasi.tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			if ($based == "selesai") {
				$ti->whereBetween('rpt_uji_kalibrasi.tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			
			if ($based == "bayar") {
				$ti->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
		}

		if ($jenis_insert != "semuanon") {
			if ($jenis_insert == 'api') {
				$kode_metode = 1;
			} elseif ($jenis_insert == 'upload') {
				$kode_metode = 2;
			} else {
				$kode_metode = 3;
			}

			$ti->where('rpt_uji_kalibrasi.st', $kode_metode);

		}

		$data['order'] = array_merge($data['order'], ["ti" => $ti->groupBy('rpt_uji_kalibrasi.id_pengajuan')->get()->count()]);

		$lainnya = DB::table('rpt_uji_kalibrasi')->select('rpt_uji_kalibrasi.id_pengajuan')->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
			->where('rpt_uji_kalibrasi.kode_uji', '12');


		if ($idsatker > 0 && $idsatker != 'All') {
			$lainnya->where('rpt_uji_kalibrasi.id_satker', $idsatker);
		}

		if ($based != "") {
			if ($based == "order") {
				$lainnya->whereBetween('rpt_uji_kalibrasi.tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			if ($based == "selesai") {
				$lainnya->whereBetween('rpt_uji_kalibrasi.tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			
			if ($based == "bayar") {
				$lainnya->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
		}

		if ($jenis_insert != "semuanon") {
			if ($jenis_insert == 'api') {
				$kode_metode = 1;
			} elseif ($jenis_insert == 'upload') {
				$kode_metode = 2;
			} else {
				$kode_metode = 3;
			}

			$lainnya->where('rpt_uji_kalibrasi.st', $kode_metode);

		}

		$data['order'] = array_merge($data['order'], ["lainnya" => $lainnya->groupBy('rpt_uji_kalibrasi.id_pengajuan')->get()->count()]);

		$litbangyasa = DB::table('rpt_uji_kalibrasi')->select('rpt_uji_kalibrasi.id_pengajuan')->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
			->where('rpt_uji_kalibrasi.kode_uji', '13');


		if ($idsatker > 0 && $idsatker != 'All') {
			$litbangyasa->where('rpt_uji_kalibrasi.id_satker', $idsatker);
		}

		if ($based != "") {
			if ($based == "order") {
				$litbangyasa->whereBetween('rpt_uji_kalibrasi.tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			if ($based == "selesai") {
				$litbangyasa->whereBetween('rpt_uji_kalibrasi.tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			
			if ($based == "bayar") {
				$litbangyasa->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
		}

		if ($jenis_insert != "semuanon") {
			if ($jenis_insert == 'api') {
				$kode_metode = 1;
			} elseif ($jenis_insert == 'upload') {
				$kode_metode = 2;
			} else {
				$kode_metode = 3;
			}

			$litbangyasa->where('rpt_uji_kalibrasi.st', $kode_metode);

		}

		$data['order'] = array_merge($data['order'], ["litbangyasa" => $litbangyasa->groupBy('rpt_uji_kalibrasi.id_pengajuan')->get()->count()]);

		$rbpi = DB::table('rpt_uji_kalibrasi')->select('rpt_uji_kalibrasi.id_pengajuan')->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
			->where('rpt_uji_kalibrasi.kode_uji', '14');


		if ($idsatker > 0 && $idsatker != 'All') {
			$rbpi->where('rpt_uji_kalibrasi.id_satker', $idsatker);
		}

		if ($based != "") {
			if ($based == "order") {
				$rbpi->whereBetween('rpt_uji_kalibrasi.tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			if ($based == "selesai") {
				$rbpi->whereBetween('rpt_uji_kalibrasi.tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			
			if ($based == "bayar") {
				$rbpi->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
		}

		if ($jenis_insert != "semuanon") {
			if ($jenis_insert == 'api') {
				$kode_metode = 1;
			} elseif ($jenis_insert == 'upload') {
				$kode_metode = 2;
			} else {
				$kode_metode = 3;
			}

			$rbpi->where('rpt_uji_kalibrasi.st', $kode_metode);

		}

		$data['order'] = array_merge($data['order'], ["rbpi" => $rbpi->groupBy('rpt_uji_kalibrasi.id_pengajuan')->get()->count()]);

		$rancang = DB::table('rpt_uji_kalibrasi')->select('rpt_uji_kalibrasi.id_pengajuan')->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
			->where('rpt_uji_kalibrasi.kode_uji', '15');


		if ($idsatker > 0 && $idsatker != 'All') {
			$rancang->where('rpt_uji_kalibrasi.id_satker', $idsatker);
		}

		if ($based != "") {
			if ($based == "order") {
				$rancang->whereBetween('rpt_uji_kalibrasi.tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			if ($based == "selesai") {
				$rancang->whereBetween('rpt_uji_kalibrasi.tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			
			if ($based == "bayar") {
				$rancang->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
		}

		if ($jenis_insert != "semuanon") {
			if ($jenis_insert == 'api') {
				$kode_metode = 1;
			} elseif ($jenis_insert == 'upload') {
				$kode_metode = 2;
			} else {
				$kode_metode = 3;
			}

			$rancang->where('rpt_uji_kalibrasi.st', $kode_metode);

		}

		$data['order'] = array_merge($data['order'], ["rancang" => $rancang->groupBy('rpt_uji_kalibrasi.id_pengajuan')->get()->count()]);

		$uji_profisiensi = DB::table('rpt_uji_kalibrasi')->select('rpt_uji_kalibrasi.id_pengajuan')->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
			->where('rpt_uji_kalibrasi.kode_uji', '16');


		if ($idsatker > 0 && $idsatker != 'All') {
			$uji_profisiensi->where('rpt_uji_kalibrasi.id_satker', $idsatker);
		}

		if ($based != "") {
			if ($based == "order") {
				$uji_profisiensi->whereBetween('rpt_uji_kalibrasi.tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			if ($based == "selesai") {
				$uji_profisiensi->whereBetween('rpt_uji_kalibrasi.tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			
			if ($based == "bayar") {
				$uji_profisiensi->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
		}

		if ($jenis_insert != "semuanon") {
			if ($jenis_insert == 'api') {
				$kode_metode = 1;
			} elseif ($jenis_insert == 'upload') {
				$kode_metode = 2;
			} else {
				$kode_metode = 3;
			}

			$uji_profisiensi->where('rpt_uji_kalibrasi.st', $kode_metode);

		}

		$data['order'] = array_merge($data['order'], ["uji_profisiensi" => $uji_profisiensi->groupBy('rpt_uji_kalibrasi.id_pengajuan')->get()->count()]);

		$produsen_bahan_acuan = DB::table('rpt_uji_kalibrasi')->select('rpt_uji_kalibrasi.id_pengajuan')->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
			->where('rpt_uji_kalibrasi.kode_uji', '17');


		if ($idsatker > 0 && $idsatker != 'All') {
			$produsen_bahan_acuan->where('rpt_uji_kalibrasi.id_satker', $idsatker);
		}

		if ($based != "") {
			if ($based == "order") {
				$produsen_bahan_acuan->whereBetween('rpt_uji_kalibrasi.tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			if ($based == "selesai") {
				$produsen_bahan_acuan->whereBetween('rpt_uji_kalibrasi.tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			
			if ($based == "bayar") {
				$produsen_bahan_acuan->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
		}

		if ($jenis_insert != "semuanon") {
			if ($jenis_insert == 'api') {
				$kode_metode = 1;
			} elseif ($jenis_insert == 'upload') {
				$kode_metode = 2;
			} else {
				$kode_metode = 3;
			}

			$produsen_bahan_acuan->where('rpt_uji_kalibrasi.st', $kode_metode);

		}

		$data['order'] = array_merge($data['order'], ["produsen_bahan_acuan" => $produsen_bahan_acuan->groupBy('rpt_uji_kalibrasi.id_pengajuan')->get()->count()]);

		$verifikasi = DB::table('rpt_uji_kalibrasi')->select('rpt_uji_kalibrasi.id_pengajuan')->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
			->where('rpt_uji_kalibrasi.kode_uji', '18');


		if ($idsatker > 0 && $idsatker != 'All') {
			$verifikasi->where('rpt_uji_kalibrasi.id_satker', $idsatker);
		}

		if ($based != "") {
			if ($based == "order") {
				$verifikasi->whereBetween('rpt_uji_kalibrasi.tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			if ($based == "selesai") {
				$verifikasi->whereBetween('rpt_uji_kalibrasi.tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			
			if ($based == "bayar") {
				$verifikasi->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
		}

		if ($jenis_insert != "semuanon") {
			if ($jenis_insert == 'api') {
				$kode_metode = 1;
			} elseif ($jenis_insert == 'upload') {
				$kode_metode = 2;
			} else {
				$kode_metode = 3;
			}

			$verifikasi->where('rpt_uji_kalibrasi.st', $kode_metode);

		}

		$data['order'] = array_merge($data['order'], ["verifikasi" => $verifikasi->groupBy('rpt_uji_kalibrasi.id_pengajuan')->get()->count()]);

		$halal = DB::table('rpt_uji_kalibrasi')->select('rpt_uji_kalibrasi.id_pengajuan')->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
			->where('rpt_uji_kalibrasi.kode_uji', '19');


		if ($idsatker > 0 && $idsatker != 'All') {
			$halal->where('rpt_uji_kalibrasi.id_satker', $idsatker);
		}

		if ($based != "") {
			if ($based == "order") {
				$halal->whereBetween('rpt_uji_kalibrasi.tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			if ($based == "selesai") {
				$halal->whereBetween('rpt_uji_kalibrasi.tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			
			if ($based == "bayar") {
				$halal->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
		}

		if ($jenis_insert != "semuanon") {
			if ($jenis_insert == 'api') {
				$kode_metode = 1;
			} elseif ($jenis_insert == 'upload') {
				$kode_metode = 2;
			} else {
				$kode_metode = 3;
			}

			$halal->where('rpt_uji_kalibrasi.st', $kode_metode);

		}

		$data['order'] = array_merge($data['order'], ["halal" => $halal->groupBy('rpt_uji_kalibrasi.id_pengajuan')->get()->count()]);

		return $data;
	}
	public function getDataRequestDashboardAPITotalSample($based, $tgl1, $tgl2, $jenisPengujian, $idsatker, $jenis_insert)
	{

		$user_id = Auth::user()->id;
		$akses = Session::get('_AKSES');
		$role_id = Session::get('_ROLEID');
		$data['sample'] = [];

		$all = DB::table('rpt_uji_kalibrasi')->select(DB::raw('sum(jml_sample) as count'))->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker');

		if ($idsatker > 0 && $idsatker != 'All') {
			$all->where('rpt_uji_kalibrasi.id_satker', $idsatker);
		}

		if ($based != "") {
			//dd('01');
			if ($based == "order") {
				$all->whereBetween('tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			if ($based == "selesai") {
				$all->whereBetween('tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			
			if ($based == "bayar") {
				$all->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
		}

		if ($jenis_insert != "semuanon") {
			if ($jenis_insert == 'api') {
				$kode_metode = 1;
			} elseif ($jenis_insert == 'upload') {
				$kode_metode = 2;
			} else {
				$kode_metode = 3;
			}

			$all->where('rpt_uji_kalibrasi.st', $kode_metode);

		}

		$data['sample'] = array_merge($data['sample'], ["all" => $all->first()->count ?? 0]);

		$pengujian = DB::table('rpt_uji_kalibrasi')->select(DB::raw('sum(jml_sample) as count'))->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
			->where('rpt_uji_kalibrasi.kode_uji', '01');


		if ($idsatker > 0 && $idsatker != 'All') {
			$pengujian->where('rpt_uji_kalibrasi.id_satker', $idsatker);
		}

		if ($based != "") {
			if ($based == "order") {
				$pengujian->whereBetween('rpt_uji_kalibrasi.tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			if ($based == "selesai") {
				$pengujian->whereBetween('rpt_uji_kalibrasi.tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			
			if ($based == "bayar") {
				$pengujian->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
		}


		if ($jenis_insert != "semuanon") {
			if ($jenis_insert == 'api') {
				$kode_metode = 1;
			} elseif ($jenis_insert == 'upload') {
				$kode_metode = 2;
			} else {
				$kode_metode = 3;
			}

			$pengujian->where('rpt_uji_kalibrasi.st', $kode_metode);

		}

		$data['sample'] = array_merge($data['sample'], ["pengujian" => $pengujian->first()->count ?? 0]);

		$sampling = DB::table('rpt_uji_kalibrasi')->select(DB::raw('sum(jml_sample) as count'))->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
			->where('rpt_uji_kalibrasi.kode_uji', '02');


		if ($idsatker > 0 && $idsatker != 'All') {
			$sampling->where('rpt_uji_kalibrasi.id_satker', $idsatker);
		}

		if ($based != "") {
			if ($based == "order") {
				$sampling->whereBetween('rpt_uji_kalibrasi.tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			if ($based == "selesai") {
				$sampling->whereBetween('rpt_uji_kalibrasi.tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			
			if ($based == "bayar") {
				$sampling->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
		}

		if ($jenis_insert != "semuanon") {
			if ($jenis_insert == 'api') {
				$kode_metode = 1;
			} elseif ($jenis_insert == 'upload') {
				$kode_metode = 2;
			} else {
				$kode_metode = 3;
			}

			$sampling->where('rpt_uji_kalibrasi.st', $kode_metode);

		}

		$data['sample'] = array_merge($data['sample'], ["sampling" => $sampling->first()->count ?? 0]);

		$kalibrasi = DB::table('rpt_uji_kalibrasi')->select(DB::raw('sum(jml_sample) as count'))->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
			->where('rpt_uji_kalibrasi.kode_uji', '03');


		if ($idsatker > 0 && $idsatker != 'All') {
			$kalibrasi->where('rpt_uji_kalibrasi.id_satker', $idsatker);
		}

		if ($based != "") {
			if ($based == "order") {
				$kalibrasi->whereBetween('rpt_uji_kalibrasi.tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			if ($based == "selesai") {
				$kalibrasi->whereBetween('rpt_uji_kalibrasi.tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			
			if ($based == "bayar") {
				$kalibrasi->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
		}

		if ($jenis_insert != "semuanon") {
			if ($jenis_insert == 'api') {
				$kode_metode = 1;
			} elseif ($jenis_insert == 'upload') {
				$kode_metode = 2;
			} else {
				$kode_metode = 3;
			}

			$kalibrasi->where('rpt_uji_kalibrasi.st', $kode_metode);

		}

		$data['sample'] = array_merge($data['sample'], ["kalibrasi" => $kalibrasi->first()->count ?? 0]);

		$sertifikasi = DB::table('rpt_uji_kalibrasi')->select(DB::raw('sum(jml_sample) as count'))->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
			->where('rpt_uji_kalibrasi.kode_uji', '05');


		if ($idsatker > 0 && $idsatker != 'All') {
			$sertifikasi->where('rpt_uji_kalibrasi.id_satker', $idsatker);
		}

		if ($based != "") {
			if ($based == "order") {
				$sertifikasi->whereBetween('rpt_uji_kalibrasi.tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			if ($based == "selesai") {
				$sertifikasi->whereBetween('rpt_uji_kalibrasi.tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			
			if ($based == "bayar") {
				$sertifikasi->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
		}

		if ($jenis_insert != "semuanon") {
			if ($jenis_insert == 'api') {
				$kode_metode = 1;
			} elseif ($jenis_insert == 'upload') {
				$kode_metode = 2;
			} else {
				$kode_metode = 3;
			}

			$sertifikasi->where('rpt_uji_kalibrasi.st', $kode_metode);

		}

		$data['sample'] = array_merge($data['sample'], ["sertifikasi" => $sertifikasi->first()->count ?? 0]);

		$pelatihan = DB::table('rpt_uji_kalibrasi')->select(DB::raw('sum(jml_sample) as count'))->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
			->where('rpt_uji_kalibrasi.kode_uji', '06');


		if ($idsatker > 0 && $idsatker != 'All') {
			$pelatihan->where('rpt_uji_kalibrasi.id_satker', $idsatker);
		}

		if ($based != "") {
			if ($based == "order") {
				$pelatihan->whereBetween('rpt_uji_kalibrasi.tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			if ($based == "selesai") {
				$pelatihan->whereBetween('rpt_uji_kalibrasi.tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			
			if ($based == "bayar") {
				$pelatihan->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
		}

		if ($jenis_insert != "semuanon") {
			if ($jenis_insert == 'api') {
				$kode_metode = 1;
			} elseif ($jenis_insert == 'upload') {
				$kode_metode = 2;
			} else {
				$kode_metode = 3;
			}

			$pelatihan->where('rpt_uji_kalibrasi.st', $kode_metode);

		}

		$data['sample'] = array_merge($data['sample'], ["pelatihan" => $pelatihan->first()->count ?? 0]);

		$inspeksi = DB::table('rpt_uji_kalibrasi')->select(DB::raw('sum(jml_sample) as count'))->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
			->where('rpt_uji_kalibrasi.kode_uji', '07');


		if ($idsatker > 0 && $idsatker != 'All') {
			$inspeksi->where('rpt_uji_kalibrasi.id_satker', $idsatker);
		}

		if ($based != "") {
			if ($based == "order") {
				$inspeksi->whereBetween('rpt_uji_kalibrasi.tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			if ($based == "selesai") {
				$inspeksi->whereBetween('rpt_uji_kalibrasi.tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			
			if ($based == "bayar") {
				$inspeksi->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
		}

		if ($jenis_insert != "semuanon") {
			if ($jenis_insert == 'api') {
				$kode_metode = 1;
			} elseif ($jenis_insert == 'upload') {
				$kode_metode = 2;
			} else {
				$kode_metode = 3;
			}

			$inspeksi->where('rpt_uji_kalibrasi.st', $kode_metode);

		}

		$data['sample'] = array_merge($data['sample'], ["inspeksi" => $inspeksi->first()->count ?? 0]);

		$teknologi = DB::table('rpt_uji_kalibrasi')->select(DB::raw('sum(jml_sample) as count'))->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
			->where('rpt_uji_kalibrasi.kode_uji', '08');


		if ($idsatker > 0 && $idsatker != 'All') {
			$teknologi->where('rpt_uji_kalibrasi.id_satker', $idsatker);
		}

		if ($based != "") {
			if ($based == "order") {
				$teknologi->whereBetween('rpt_uji_kalibrasi.tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			if ($based == "selesai") {
				$teknologi->whereBetween('rpt_uji_kalibrasi.tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			
			if ($based == "bayar") {
				$teknologi->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
		}

		if ($jenis_insert != "semuanon") {
			if ($jenis_insert == 'api') {
				$kode_metode = 1;
			} elseif ($jenis_insert == 'upload') {
				$kode_metode = 2;
			} else {
				$kode_metode = 3;
			}

			$teknologi->where('rpt_uji_kalibrasi.st', $kode_metode);

		}

		$data['sample'] = array_merge($data['sample'], ["teknologi" => $teknologi->first()->count ?? 0]);

		$konsultasi = DB::table('rpt_uji_kalibrasi')->select(DB::raw('sum(jml_sample) as count'))->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
			->where('rpt_uji_kalibrasi.kode_uji', '09');


		if ($idsatker > 0 && $idsatker != 'All') {
			$konsultasi->where('rpt_uji_kalibrasi.id_satker', $idsatker);
		}

		if ($based != "") {
			if ($based == "order") {
				$konsultasi->whereBetween('rpt_uji_kalibrasi.tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			if ($based == "selesai") {
				$konsultasi->whereBetween('rpt_uji_kalibrasi.tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			
			if ($based == "bayar") {
				$konsultasi->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
		}

		if ($jenis_insert != "semuanon") {
			if ($jenis_insert == 'api') {
				$kode_metode = 1;
			} elseif ($jenis_insert == 'upload') {
				$kode_metode = 2;
			} else {
				$kode_metode = 3;
			}

			$konsultasi->where('rpt_uji_kalibrasi.st', $kode_metode);

		}

		$data['sample'] = array_merge($data['sample'], ["konsultasi" => $konsultasi->first()->count ?? 0]);

		$inkubator = DB::table('rpt_uji_kalibrasi')->select(DB::raw('sum(jml_sample) as count'))->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
			->where('rpt_uji_kalibrasi.kode_uji', '10');


		if ($idsatker > 0 && $idsatker != 'All') {
			$inkubator->where('rpt_uji_kalibrasi.id_satker', $idsatker);
		}

		if ($based != "") {
			if ($based == "order") {
				$inkubator->whereBetween('rpt_uji_kalibrasi.tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			if ($based == "selesai") {
				$inkubator->whereBetween('rpt_uji_kalibrasi.tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			
			if ($based == "bayar") {
				$inkubator->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
		}

		if ($jenis_insert != "semuanon") {
			if ($jenis_insert == 'api') {
				$kode_metode = 1;
			} elseif ($jenis_insert == 'upload') {
				$kode_metode = 2;
			} else {
				$kode_metode = 3;
			}

			$inkubator->where('rpt_uji_kalibrasi.st', $kode_metode);

		}

		$data['sample'] = array_merge($data['sample'], ["inkubator" => $inkubator->first()->count ?? 0]);

		$ti = DB::table('rpt_uji_kalibrasi')->select(DB::raw('sum(jml_sample) as count'))->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
			->where('rpt_uji_kalibrasi.kode_uji', '11');


		if ($idsatker > 0 && $idsatker != 'All') {
			$ti->where('rpt_uji_kalibrasi.id_satker', $idsatker);
		}

		if ($based != "") {
			if ($based == "order") {
				$ti->whereBetween('rpt_uji_kalibrasi.tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			if ($based == "selesai") {
				$ti->whereBetween('rpt_uji_kalibrasi.tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			
			if ($based == "bayar") {
				$ti->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
		}

		if ($jenis_insert != "semuanon") {
			if ($jenis_insert == 'api') {
				$kode_metode = 1;
			} elseif ($jenis_insert == 'upload') {
				$kode_metode = 2;
			} else {
				$kode_metode = 3;
			}

			$ti->where('rpt_uji_kalibrasi.st', $kode_metode);

		}

		$data['sample'] = array_merge($data['sample'], ["ti" => $ti->first()->count ?? 0]);

		$lainnya = DB::table('rpt_uji_kalibrasi')->select(DB::raw('sum(jml_sample) as count'))->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
			->where('rpt_uji_kalibrasi.kode_uji', '12');


		if ($idsatker > 0 && $idsatker != 'All') {
			$lainnya->where('rpt_uji_kalibrasi.id_satker', $idsatker);
		}

		if ($based != "") {
			if ($based == "order") {
				$lainnya->whereBetween('rpt_uji_kalibrasi.tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			if ($based == "selesai") {
				$lainnya->whereBetween('rpt_uji_kalibrasi.tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			
			if ($based == "bayar") {
				$lainnya->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
		}

		if ($jenis_insert != "semuanon") {
			if ($jenis_insert == 'api') {
				$kode_metode = 1;
			} elseif ($jenis_insert == 'upload') {
				$kode_metode = 2;
			} else {
				$kode_metode = 3;
			}

			$lainnya->where('rpt_uji_kalibrasi.st', $kode_metode);

		}

		$data['sample'] = array_merge($data['sample'], ["lainnya" => $lainnya->first()->count ?? 0]);

		$litbangyasa = DB::table('rpt_uji_kalibrasi')->select(DB::raw('sum(jml_sample) as count'))->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
			->where('rpt_uji_kalibrasi.kode_uji', '13');


		if ($idsatker > 0 && $idsatker != 'All') {
			$litbangyasa->where('rpt_uji_kalibrasi.id_satker', $idsatker);
		}

		if ($based != "") {
			if ($based == "order") {
				$litbangyasa->whereBetween('rpt_uji_kalibrasi.tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			if ($based == "selesai") {
				$litbangyasa->whereBetween('rpt_uji_kalibrasi.tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			
			if ($based == "bayar") {
				$litbangyasa->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
		}

		if ($jenis_insert != "semuanon") {
			if ($jenis_insert == 'api') {
				$kode_metode = 1;
			} elseif ($jenis_insert == 'upload') {
				$kode_metode = 2;
			} else {
				$kode_metode = 3;
			}

			$litbangyasa->where('rpt_uji_kalibrasi.st', $kode_metode);

		}

		$data['sample'] = array_merge($data['sample'], ["litbangyasa" => $litbangyasa->first()->count ?? 0]);

		$rbpi = DB::table('rpt_uji_kalibrasi')->select(DB::raw('sum(jml_sample) as count'))->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
			->where('rpt_uji_kalibrasi.kode_uji', '14');


		if ($idsatker > 0 && $idsatker != 'All') {
			$rbpi->where('rpt_uji_kalibrasi.id_satker', $idsatker);
		}

		if ($based != "") {
			if ($based == "order") {
				$rbpi->whereBetween('rpt_uji_kalibrasi.tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			if ($based == "selesai") {
				$rbpi->whereBetween('rpt_uji_kalibrasi.tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			
			if ($based == "bayar") {
				$rbpi->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
		}

		if ($jenis_insert != "semuanon") {
			if ($jenis_insert == 'api') {
				$kode_metode = 1;
			} elseif ($jenis_insert == 'upload') {
				$kode_metode = 2;
			} else {
				$kode_metode = 3;
			}

			$rbpi->where('rpt_uji_kalibrasi.st', $kode_metode);

		}

		$data['sample'] = array_merge($data['sample'], ["rbpi" => $rbpi->first()->count ?? 0]);

		$rancang = DB::table('rpt_uji_kalibrasi')->select(DB::raw('sum(jml_sample) as count'))->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
			->where('rpt_uji_kalibrasi.kode_uji', '15');


		if ($idsatker > 0 && $idsatker != 'All') {
			$rancang->where('rpt_uji_kalibrasi.id_satker', $idsatker);
		}

		if ($based != "") {
			if ($based == "order") {
				$rancang->whereBetween('rpt_uji_kalibrasi.tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			if ($based == "selesai") {
				$rancang->whereBetween('rpt_uji_kalibrasi.tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			
			if ($based == "bayar") {
				$rancang->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
		}

		if ($jenis_insert != "semuanon") {
			if ($jenis_insert == 'api') {
				$kode_metode = 1;
			} elseif ($jenis_insert == 'upload') {
				$kode_metode = 2;
			} else {
				$kode_metode = 3;
			}

			$rancang->where('rpt_uji_kalibrasi.st', $kode_metode);

		}

		$data['sample'] = array_merge($data['sample'], ["rancang" => $rancang->first()->count ?? 0]);

		$uji_profisiensi = DB::table('rpt_uji_kalibrasi')->select(DB::raw('sum(jml_sample) as count'))->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
			->where('rpt_uji_kalibrasi.kode_uji', '16');


		if ($idsatker > 0 && $idsatker != 'All') {
			$uji_profisiensi->where('rpt_uji_kalibrasi.id_satker', $idsatker);
		}

		if ($based != "") {
			if ($based == "order") {
				$uji_profisiensi->whereBetween('rpt_uji_kalibrasi.tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			if ($based == "selesai") {
				$uji_profisiensi->whereBetween('rpt_uji_kalibrasi.tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			
			if ($based == "bayar") {
				$uji_profisiensi->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
		}

		if ($jenis_insert != "semuanon") {
			if ($jenis_insert == 'api') {
				$kode_metode = 1;
			} elseif ($jenis_insert == 'upload') {
				$kode_metode = 2;
			} else {
				$kode_metode = 3;
			}

			$uji_profisiensi->where('rpt_uji_kalibrasi.st', $kode_metode);

		}

		$data['sample'] = array_merge($data['sample'], ["uji_profisiensi" => $uji_profisiensi->first()->count ?? 0]);

		$produsen_bahan_acuan = DB::table('rpt_uji_kalibrasi')->select(DB::raw('sum(jml_sample) as count'))->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
			->where('rpt_uji_kalibrasi.kode_uji', '17');


		if ($idsatker > 0 && $idsatker != 'All') {
			$produsen_bahan_acuan->where('rpt_uji_kalibrasi.id_satker', $idsatker);
		}

		if ($based != "") {
			if ($based == "order") {
				$produsen_bahan_acuan->whereBetween('rpt_uji_kalibrasi.tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			if ($based == "selesai") {
				$produsen_bahan_acuan->whereBetween('rpt_uji_kalibrasi.tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			
			if ($based == "bayar") {
				$produsen_bahan_acuan->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
		}

		if ($jenis_insert != "semuanon") {
			if ($jenis_insert == 'api') {
				$kode_metode = 1;
			} elseif ($jenis_insert == 'upload') {
				$kode_metode = 2;
			} else {
				$kode_metode = 3;
			}

			$produsen_bahan_acuan->where('rpt_uji_kalibrasi.st', $kode_metode);

		}

		$data['sample'] = array_merge($data['sample'], ["produsen_bahan_acuan" => $produsen_bahan_acuan->first()->count ?? 0]);

		$verifikasi = DB::table('rpt_uji_kalibrasi')->select(DB::raw('sum(jml_sample) as count'))->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
			->where('rpt_uji_kalibrasi.kode_uji', '18');


		if ($idsatker > 0 && $idsatker != 'All') {
			$verifikasi->where('rpt_uji_kalibrasi.id_satker', $idsatker);
		}

		if ($based != "") {
			if ($based == "order") {
				$verifikasi->whereBetween('rpt_uji_kalibrasi.tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			if ($based == "selesai") {
				$verifikasi->whereBetween('rpt_uji_kalibrasi.tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			
			if ($based == "bayar") {
				$verifikasi->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
		}

		if ($jenis_insert != "semuanon") {
			if ($jenis_insert == 'api') {
				$kode_metode = 1;
			} elseif ($jenis_insert == 'upload') {
				$kode_metode = 2;
			} else {
				$kode_metode = 3;
			}

			$verifikasi->where('rpt_uji_kalibrasi.st', $kode_metode);

		}

		$data['sample'] = array_merge($data['sample'], ["verifikasi" => $verifikasi->first()->count ?? 0]);

		$halal = DB::table('rpt_uji_kalibrasi')->select(DB::raw('sum(jml_sample) as count'))->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')
			->where('rpt_uji_kalibrasi.kode_uji', '19');


		if ($idsatker > 0 && $idsatker != 'All') {
			$halal->where('rpt_uji_kalibrasi.id_satker', $idsatker);
		}

		if ($based != "") {
			if ($based == "order") {
				$halal->whereBetween('rpt_uji_kalibrasi.tanggal', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			if ($based == "selesai") {
				$halal->whereBetween('rpt_uji_kalibrasi.tanggal_selesai', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
			
			if ($based == "bayar") {
				$halal->whereBetween('tanggal_bayar', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
			}
		}

		if ($jenis_insert != "semuanon") {
			if ($jenis_insert == 'api') {
				$kode_metode = 1;
			} elseif ($jenis_insert == 'upload') {
				$kode_metode = 2;
			} else {
				$kode_metode = 3;
			}

			$halal->where('rpt_uji_kalibrasi.st', $kode_metode);

		}

		$data['sample'] = array_merge($data['sample'], ["halal" => $halal->first()->count ?? 0]);


		return $data;
	}

	public function show($id, Request $request){
		// Ambil parameter pagination
		$start = $request->input('start', 0);
		$length = $request->input('length', 10);
		$search = $request->input('search.value');

		// Query dasar
		$query = DB::table('tbl_uji_kalibrasi')
			->select('tbl_uji_sample.kode_sample', 'tbl_laboratorium.nama_lab', 'tbl_uji_parameter.kriteria_uji')
			->join('tbl_uji_sample', 'tbl_uji_sample.id_pengajuan', '=', 'tbl_uji_kalibrasi.id_pengajuan')
			->join('tbl_laboratorium', 'tbl_laboratorium.id_lab', '=', 'tbl_uji_sample.id_lab')
			->join('tbl_uji_parameter', 'tbl_uji_sample.id_sample', '=', 'tbl_uji_parameter.id_sample')
			->where('tbl_uji_kalibrasi.id_pengajuan', $id);

		// Jika pencarian
		if ($search) {
			$query->where(function ($q) use ($search) {
				$q->where('tbl_uji_sample.kode_sample', 'like', "%$search%")
				->orWhere('tbl_laboratorium.nama_lab', 'like', "%$search%");
			});
		}

		// Hitung total sebelum filter dan setelah filter
		$recordsTotal = DB::table('tbl_uji_kalibrasi')
					->select('tbl_uji_sample.kode_sample', 'tbl_laboratorium.nama_lab', 'tbl_uji_parameter.kriteria_uji')
					->join('tbl_uji_sample', 'tbl_uji_sample.id_pengajuan', '=', 'tbl_uji_kalibrasi.id_pengajuan')
					->join('tbl_laboratorium', 'tbl_laboratorium.id_lab', '=', 'tbl_uji_sample.id_lab')
					->join('tbl_uji_parameter', 'tbl_uji_sample.id_sample', '=', 'tbl_uji_parameter.id_sample')
					->where('tbl_uji_kalibrasi.id_pengajuan', $id)
					->count();
		$recordsFiltered = $query->count();

		// Ambil data sesuai pagination
		$data = $query
			->offset($start)
			->limit($length)
			->get();

		// Format sesuai DataTables
		return response()->json([
			'draw' => intval($request->input('draw')),
			'recordsTotal' => $recordsTotal,
			'recordsFiltered' => $recordsFiltered,
			'data' => $data
		]);
	}
}
