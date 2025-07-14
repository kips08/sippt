<?php

namespace App\Http\Controllers;

use App\Models\NotificationMessage;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class GrkController extends Controller
{
    public function __construct() {}

    public function view($id_pengajuan = 0)
    {
        $select = ['tbl_uji_kalibrasi.*', 'tbl_jns_uji.jns_pengujian', 'tbl_jenis_pelanggan.nama_jp'];
        $pengajuan = DB::table('tbl_uji_kalibrasi')
            ->select($select)
            ->where('id_pengajuan', $id_pengajuan)
            ->leftJoin('tbl_jns_uji', 'tbl_uji_kalibrasi.id_jenis_pengujian', '=', 'tbl_jns_uji.id_pengujian')
            ->leftJoin('tbl_pelanggan', 'tbl_pelanggan.emails', 'tbl_uji_kalibrasi.email_pengusul')
            ->leftJoin('tbl_jenis_pelanggan', 'tbl_pelanggan.type', '=', 'tbl_jenis_pelanggan.kode_jp')
            ->first();

        $jenis_aju = !empty($pengajuan->kode_uji) ? $pengajuan->kode_uji : 0;
        $type_bayar = !empty($pengajuan->type_bayar) ? $pengajuan->type_bayar : '';

        $select = ['tbl_uji_parameter.*', 'users.name', 'tbl_uji_sample.*'];

        $parameter_uji = DB::table('tbl_uji_parameter')->select($select)
            ->join(
                'tbl_uji_sample',
                'tbl_uji_sample.id_sample',
                '=',
                'tbl_uji_parameter.id_sample'
            )
            ->LeftJoin('users', 'tbl_uji_parameter.id_analis', '=', 'users.id')
            ->whereNull('tbl_uji_parameter.deleted_at')
            ->where('tbl_uji_parameter.id_pengajuan', $id_pengajuan)
            ->get();

        $history = DB::table('tbl_history_pengajuan')
				->select('tbl_history_pengajuan.*','users.name')
				->selectRaw("
					CASE
						WHEN tbl_history_pengajuan.role_id is null THEN 
							(SELECT nama_level FROM tbl_level WHERE tbl_level.id = users.level)
						ELSE
							(SELECT nama_level FROM tbl_level WHERE tbl_level.id = tbl_history_pengajuan.role_id)
					END as nama_level
				")
				->leftJoin('users', 'tbl_history_pengajuan.status_by', '=', 'users.id')
				// ->leftJoin('tbl_level', 'users.level', '=', 'tbl_level.id')
				->where('id_pengajuan', $id_pengajuan)
				->orderBy('tbl_history_pengajuan.id')
				->get();

        $select = [
            'tbl_jadwalkomite.*',
            'users.*',
            'tbl_uji_parameter.kriteria_uji as kriteria_uji',
            'tbl_uji_sample.*'
        ];
        $pic_ppc = DB::table('tbl_jadwalkomite')->select($select)
            ->where('tbl_jadwalkomite.id_pengajuan', $id_pengajuan)
            ->join('tbl_uji_parameter', 'tbl_jadwalkomite.id_param', '=', 'tbl_uji_parameter.id')
            ->join('tbl_uji_sample', 'tbl_uji_sample.id_sample', '=', 'tbl_uji_parameter.id_sample')
            ->LeftJoin('users', 'tbl_jadwalkomite.user_id', '=', 'users.id')
            ->get();

        $select = ['tbl_jadwal.*', 'users.*'];
        $jadwal = DB::table('tbl_jadwal')->select($select)
            ->where('tbl_jadwal.id_pengajuan', $id_pengajuan)
            ->LeftJoin('users', 'tbl_jadwal.id_koor', '=', 'users.id')
            ->Orderby('tbl_jadwal.id_jdw', 'desc')->limit(1)
            ->get();

        $select = ['a.*', 'b.*', 'c.*'];
        $listalat = DB::table('tbl_head_transaksi_alat_dan_mesin as a')->select($select)
            ->where('a.id_pengajuan', $id_pengajuan)
            ->LeftJoin('tbl_detail_transaksi_alat_dan_mesin as b', 'b.id_head_transaksi_alat_dan_mesin', '=', 'a.id')
            ->LeftJoin('tbl_persediaan_alat_dan_mesin as c', 'b.id_persediaan_alat_dan_mesin', '=', 'c.id')
            ->get();

        $select = ['tbl_jadwalppc.*', 'users.*'];
        $list_ppc = DB::table('tbl_jadwalppc')->select($select)
            ->where('tbl_jadwalppc.id_pengajuan', $id_pengajuan)
            ->LeftJoin('users', 'tbl_jadwalppc.id_ppc', '=', 'users.id')
            ->get();

        $idjadwal = $pic_ppc->first();
        $idjadwal = $idjadwal->id_jdw;
        $status = DB::table('tbl_inbox')
            ->select('tbl_inbox.*', 'users.name', 'tbl_level.*')
            ->leftJoin('tbl_level', 'tbl_inbox.role', '=', 'tbl_level.id')
            ->leftJoin('users', 'tbl_inbox.approval_by', '=', 'users.id')
            ->where('tbl_inbox.id_pengajuan', $id_pengajuan)
            ->where('tbl_inbox.status', 1)
            ->orderBy('tbl_inbox.id')
            ->get();
        $urut = $status->first();

        $statuse = DB::table('tbl_approval')
            ->whereNull('deleted_at')
            ->where('id_jns_uji', '=', $pengajuan->id_jenis_pengujian)
            ->where('urutan', '=', $pengajuan->next_urutan)
            ->get();

        $select = ['tbl_uji_sample.*'];

        $sample = DB::table('tbl_uji_sample')
            ->select($select)
            ->join('tbl_uji_parameter', 'tbl_uji_parameter.id_sample', '=', 'tbl_uji_sample.id_sample')
            ->groupBy('tbl_uji_sample.id_sample')
            ->where('tbl_uji_sample.id_pengajuan', $id_pengajuan)
            ->get();

        $lab = DB::table('tbl_laboratorium')->where('tbl_laboratorium.id_satker', $pengajuan->id_satker)->get();
        $kop = DB::table('tbl_kop_surat')->where('tbl_kop_surat.id_satker', $pengajuan->id_satker)->get();
        $footer = DB::table('tbl_footer')->where('tbl_footer.id_satker', $pengajuan->id_satker)->get();
        $footnote = DB::table('tbl_footnote')->where('tbl_footnote.id_satker', $pengajuan->id_satker)->get();
        $ttd = DB::table('tbl_ttd')->where('tbl_ttd.id_satker', $pengajuan->id_satker)->get();

        $select = ['users.*'];
        $analis = DB::table('users')->select($select)
            ->join('tbl_role_permissions', 'users.id', '=', 'tbl_role_permissions.user_id')
            ->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id')
            ->where('tbl_level.kode_satker', $pengajuan->id_satker)
            ->whereIn('tbl_role_permissions.role_id', function($query){
                $query->select('id')
                    ->from('tbl_level')
                    ->where(function ($querys) {
                        $querys->where('nama_level','LIKE','%Auditor%')
                                ->orWhere('nama_level','LIKE','%Tim Penilai%')
                                ->orWhere('nama_level','LIKE','%Lead Auditor%');
                    });
            })
            // ->where('users.akses', 'analis')
            ->where('users.status', '1')
            ->whereNull('users.deleted_at')
            ->get();

        $select = ['users.*'];
        $ppc = DB::table('users')->select($select)
            ->join('tbl_role_permissions', 'users.id', '=', 'tbl_role_permissions.user_id')
            ->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id')
            ->where('tbl_level.kode_satker', $pengajuan->id_satker)
            ->whereIn('tbl_role_permissions.role_id', function($query){
                $query->select('id')
                    ->from('tbl_level')
                    ->where(function ($querys) {
                        $querys->where('nama_level','LIKE','%Auditor%')
                                ->orWhere('nama_level','LIKE','%Tim Penilai%')
                                ->orWhere('nama_level','LIKE','%Lead Auditor%');
                    });
            })
            // ->where('users.akses', 'analis')
            ->where('users.status', '1')
            ->whereNull('users.deleted_at')
            ->get();

        $alat = DB::table('tbl_persediaan_alat_dan_mesin')->where('kode_satker', $pengajuan->id_satker)->get();
        $files = DB::table('tbl_file_ujikalibrasi')->where('id_pengajuan', $id_pengajuan)->get();

        if (!empty($pengajuan->next_urutan)) {
            $next_step = DB::table('tbl_approval')->select(DB::raw('min(urutan) as urutan'))
                ->whereNull('deleted_at')
                ->where('id_jns_uji', '=', $pengajuan->id_jenis_pengujian)
                ->where('urutan', '>', $pengajuan->next_urutan)
                ->where('id_satker', $pengajuan->id_satker)
                ->get();
            $obj = $next_step->first();
        } else {
            ///*********		
            if ($pengajuan->kode_uji == 06) {
                $next_step = DB::table('tbl_approval')->select(DB::raw('min(urutan) as urutan'))
                    ->whereNull('deleted_at')
                    ->where('id_jns_uji', '=', $pengajuan->id_jenis_pengujian)
                    ->where('urutan', '=', 23)
                    ->get();
                $obj = $next_step->first();
            } else {
                $next_step = DB::table('tbl_approval')->select(DB::raw('min(urutan) as urutan'))
                    ->whereNull('deleted_at')
                    ->where('id_jns_uji', '=', $pengajuan->id_jenis_pengujian)
                    ->where('urutan', '=', 15)
                    ->get();
                $obj = $next_step->first();
            }
            ///*********
        }

        $total_bayar = DB::table('tbl_uji_parameter')
            ->select(DB::raw('sum(tarif_kriteria_uji) as jml'))
            ->where('id_pengajuan', $id_pengajuan)
            ->first();
        $total_bayar = $total_bayar->jml;

        $sel = ['tbl_approval.*', 'users.id as id_user', 'users.*'];
        $next_approver = DB::table('tbl_approval')
			->select($sel)
			->selectRaw('(select nama_level from tbl_level where tbl_level.id = tbl_approval.role_id) as nama_level')
            ->whereNull('tbl_approval.deleted_at')->where('urutan', $obj->urutan)
            ->where('id_jns_uji', '=', $pengajuan->id_jenis_pengujian)
            ->where('users.status', '=', '1')
            ->join('tbl_role_permissions', 'tbl_approval.role_id', '=', 'tbl_role_permissions.role_id')
            ->join('users', 'tbl_role_permissions.user_id', '=', 'users.id')
            ->get();

        $urutane = !empty($urut->urutan) ? $urut->urutan : '';
        $sel2 = ['tbl_approval.*', 'users.id as id_user', 'users.*'];

        $next_approver2 = DB::table('tbl_approval')
            ->whereNull('tbl_approval.deleted_at')
            ->where('urutan', $urutane)
            ->where('id_jns_uji', '=', $pengajuan->id_jenis_pengujian)
            ->get();
        $stat = $next_approver2->first();

        if ($pengajuan->kode_uji == 18) {
            if ($obj->urutan == 5 || $obj->urutan == 7 || $obj->urutan == 14 || $obj->urutan == 21) {
                $sel = ['tbl_approval.*', 'users.id as id_user', 'users.*'];
                $next_approver = DB::table('tbl_approval')
                    ->select($sel)
                    ->selectRaw('(select nama_level from tbl_level where tbl_level.id = tbl_approval.role_id) as nama_level')
                    ->where('users.status', '=', '1')
                    ->whereNull('tbl_approval.deleted_at')
                    ->where('urutan', $obj->urutan)
                    ->where('users.email', $pengajuan->email_pengusul)
                    ->where(
                        'id_jns_uji',
                        '=',
                        $pengajuan->id_jenis_pengujian
                    )
					->whereRaw("SUBSTRING(nama_level,1,9) = 'Pelanggan'")
                    ->join('users', 'tbl_approval.role_id', '=', 'users.level')
                    ->join('tbl_level', 'tbl_level.id', '=', 'users.level')
                    ->get();
            } else {
                $sel = ['tbl_approval.*', 'users.id as id_user', 'users.*'];
                $next_approver = DB::table('tbl_approval')
                    ->select($sel)
                    ->selectRaw('(select nama_level from tbl_level where tbl_level.id = tbl_approval.role_id) as nama_level')
                    ->where('users.status', '=', '1')
                    ->whereNull('tbl_approval.deleted_at')
                    ->where('urutan', $obj->urutan)
                    ->where(
                        'id_jns_uji',
                        '=',
                        $pengajuan->id_jenis_pengujian
                    )
                    ->join('tbl_role_permissions', 'tbl_approval.role_id', '=', 'tbl_role_permissions.role_id')
					->join('users', 'tbl_role_permissions.user_id', '=', 'users.id')
                    ->get();
            }
            $KATEGORI_EMISI = [
                '1_1' => '1.1 Pembakaran tidak bergerak',
                '1_2' => '1.2 Pembakaran bergerak',
                '1_3' => '1.3 Proses industri',
                '1_4' => '1.4 Fugitive',
                '1_5' => '1.5 Penggunaan lahan',
                '2_1' => '2.1 Penggunaan listrik dan energi yang diimpor (seperti dari PLN, dll)',
                '2_2' => '2.2 Penggunaan energi yang diimpor selain listrik',
                '3_1' => '3.1 Transportasi dan distribusi di hulu',
                '3_2' => '3.2 Transportasi dan distribusi di hilir',
                '3_3' => '3.3 Transportasi perjalanan karyawan',
                '3_4' => '3.4 Transportasi klien dan pengunjung',
                '3_5' => '3.5 Transportasi perjalanan bisnis',
                '4_1' => '4.1 Pengadaan barang produksi',
                '4_2' => '4.2 Pengadaan barang modal',
                '4_3' => '4.3 Pemusnahan limbah padat dan cair',
                '4_4' => '4.4 Penggunaan aset-aset',
                '4_5' => '4.5 Penggunaan jasa lainnya',
                '5_1' => '5.1 Penggunaan produk',
                '5_2' => '5.2 Aset sewaan',
                '5_3' => '5.3 Produk fase masa akhir',
                '5_4' => '5.4 Investasi perusahaan',
                '6_1' => '6.1 Lainnya.....',
            ];

            $DOCUMENT_NAME = [
                'dokumen_organisasi' => 'Struktur organisasi manajemen mutu data-informasi GRK',
                'dokumen_probis' => 'Proses bisnis perusahaan',
                'dokumen_qc' => 'Prosedur manajemen mutu data informasi GRK (QA/QC)',
                'dokumen_prosedur' => 'Prosedur pengelolaan rekaman',
                'dokumen_tinjauan' => 'Prosedur tinjauan dan perhitungan ulang tahun dasar',
                'dokumen_instruksi' => 'Instruksi Kerja/Prosedur/Kriteria/Proses pengecualian emisi tidak langsung (Kategori 3, 4, dan 5)',
            ];
            $grk = DB::table('tbl_grk')
                ->where('tbl_uji_kalibrasi_id', $id_pengajuan)
                ->first();
            $grk->start_date_revision = Carbon::parse($grk->start_date_revision)->format('d-m-Y');
            $grk->end_date_revision = Carbon::parse($grk->end_date_revision)->format('d-m-Y');
            $grk_emisi = DB::table('tbl_grk_emisi')
                ->where('grk_id', $grk->id)
                ->get()
                ->map(function ($item) use ($KATEGORI_EMISI) {
                    $item->label = $KATEGORI_EMISI[$item->code];
                    return $item;
                });
            $grk_documents = DB::table('tbl_grk_document')
                ->select('tbl_grk_document.*', 'users.name as uploaded_by')
                ->where('grk_id', $grk->id)
                ->leftJoin('users', 'users.id', 'tbl_grk_document.user_id')
                ->get()
                ->map(function ($item) use ($DOCUMENT_NAME) {
                    $item->label = $DOCUMENT_NAME[$item->document_name];
                    return $item;
                })
                ->groupBy('section');

            $grk_approval = DB::table('tbl_grk_vv')
                ->select('tbl_grk_vv.*', 'users.name', 'tbl_grk_vv.name as witness_name')
                ->leftJoin('users', 'tbl_grk_vv.user_id', '=', 'users.id')
                ->where('grk_id', $grk->id)
                ->where(function ($query) {
                    $query->where('tbl_grk_vv.role', 'ketua')
                        ->orWhere('tbl_grk_vv.role', 'anggota')
                        ->orWhere('tbl_grk_vv.role', 'observer')
                        ->orWhere('tbl_grk_vv.role', 'witness')
                        ->orWhere('tbl_grk_vv.role', 'tenaga ahli');
                })
                ->orderBy('tbl_grk_vv.role', 'desc')
                ->get()
                ->sortBy(function ($item) {
                    return !in_array($item->role, ['ketua', 'anggota']);
                });

            $grk_peninjau = DB::table('tbl_grk_vv')
                ->select('tbl_grk_vv.*', 'users.name')
                ->leftJoin('users', 'tbl_grk_vv.user_id', '=', 'users.id')
                ->where('grk_id', $grk->id)
                ->where(function ($query) {
                    $query->where('tbl_grk_vv.role', 'peninjau')
                        ->orWhere('tbl_grk_vv.role', 'ketua peninjau');
                })
                ->orderBy('tbl_grk_vv.role', 'asc')
                ->get();
            $pengajuan->grk = $grk;
            $pengajuan->grk_emisi = $grk_emisi;
            $pengajuan->grk_document = $grk_documents;
            $pengajuan->grk_approval = $grk_approval;
            $pengajuan->grk_peninjau = $grk_peninjau;
        }

        foreach ($next_approver as $key => $value) {
            if (substr($value->nama_level,0,6) == 'Analis' || substr($value->nama_level,0,7) == 'Auditor' || substr($value->nama_level,0,11) == 'Tim Penilai' || substr($value->nama_level,0,12) == 'Lead Auditor') {
                $select = ['tbl_uji_kalibrasi.*', 'tbl_jadwalkomite.*'];
                $selected = DB::table('tbl_uji_kalibrasi')
                    ->select($select)
                    ->leftJoin('tbl_jadwalkomite', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_jadwalkomite.id_pengajuan')
                    ->where('tbl_uji_kalibrasi.id_pengajuan', $id_pengajuan)
                    ->where('tbl_jadwalkomite.user_id', $value->user_id)
                    ->get();

                if ($selected->isEmpty()) {
                    $next_approver->forget($key);
                }
            }
        }


        // Hasil Konsultasi
        $hasilJasaLainnyaExist = DB::table('tbl_hasil_konsultasi')
            ->select('*')
            ->where('id_uji', $id_pengajuan)
            ->first();
        // END ## Hasil Konsultasi  
        //untuk blade 
        if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Analis' || substr(Session::get('_LEVEL_NAME'), 0, 7) == 'Auditor' || substr(Session::get('_LEVEL_NAME'), 0, 11) == 'Tim Penilai' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Lead Auditor') {

            $select2 = [
                'tbl_jadwalkomite.*',
                'tbl_uji_parameter.kriteria_uji',
                'tbl_jadwalkomite.hasil_analisa as hasiluji'
            ];
            $selected_param = DB::table('tbl_jadwalkomite')
                ->select($select2)
                ->LeftJoin('tbl_uji_parameter', 'tbl_uji_parameter.id', '=', 'tbl_jadwalkomite.id_param')
                ->where('tbl_jadwalkomite.id_pengajuan', $id_pengajuan)
                ->where('tbl_jadwalkomite.user_id', Auth::user()->id)
                ->get();


            $select2 = [
                'tbl_uji_parameter.*',
                'tbl_tarif.*',
                'tbl_uji_sample.kode_sample'
            ];

            $hasil_param = DB::table('tbl_uji_parameter')
                ->select($select2)
                ->LeftJoin('tbl_uji_sample', 'tbl_uji_sample.id_sample', '=', 'tbl_uji_parameter.id_sample')
                ->join('tbl_tarif', 'tbl_uji_parameter.id_parameter_uji', '=', 'tbl_tarif.id')
                ->where('tbl_uji_parameter.id_pengajuan', $id_pengajuan)
                ->where('tbl_uji_parameter.id_analis', Auth::user()->id)
                ->where('tbl_uji_parameter.st', 1)
                ->whereNull('tbl_uji_parameter.deleted_at')
                ->get();

            $view = 'grk/dashboard/view_analisa';

            return view($view, ['pengajuan' => $pengajuan, 'history' => $history, 'statuse' => $status, 'sample' => $sample, 'parameter_uji' => $parameter_uji, 'next_approver' => $next_approver, 'hasil_param' => $hasil_param, 'oto' => $stat, 'selected_param' => $selected_param, 'total_bayar' => $total_bayar, 'kop' => $kop, 'footer' => $footer, 'footnote' => $footnote, 'ttd' => $ttd]);
        } else if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan') {
            $view = 'grk/dashboard/view_pelanggan';
            $survey_balai = DB::table('tbl_satuankerja')
                ->select('survey')
                ->where('id_satker', $pengajuan->id_satker)
                ->first();

            return view(
                $view,
                [
                    'pengajuan' => $pengajuan,
                    'statuse' => $status,
                    'sample' => $sample,
                    'pic_ppc' => $pic_ppc,
                    'history' => $history,
                    'files' => $files,
                    'parameter_uji' => $parameter_uji,
                    'next_approver' => $next_approver,
                    'oto' => $stat,
                    'total_bayar' => $total_bayar,
                    'hasil_jasa_lainnya_exist' => $hasilJasaLainnyaExist,
                    'kop' => $kop,
                    'footer' => $footer,
                    'footnote' => $footnote,
                    'ttd' => $ttd,
                    'survey_balai' => $survey_balai
                ]
            );
        } else if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Bendahara') {
            $view = 'grk/dashboard/view_bendahara';
            $select = [
                'tbl_uji_parameter.ID as IDI',
                'tbl_uji_parameter.*',
                'users.name',
                'tbl_uji_sample.*',
                't_tarif.KDTARIF AS TRF',
                't_tarif.TURAIAN AS TURAIAN',
                't_tarif.JMLTARIF',
                't_tarif.KODE_PP'
            ];
            $parameter_uji = DB::table('tbl_uji_parameter')
                ->select($select)
                ->join(
                    'tbl_uji_sample',
                    'tbl_uji_sample.id_sample',
                    '=',
                    'tbl_uji_parameter.id_sample'
                )
                ->leftjoin("t_tarif", function ($join) {
                    $join->on("t_tarif.KDTARIF", "=", "tbl_uji_parameter.KODE_PARAM")
                        ->on("t_tarif.JMLTARIF", "=", "tbl_uji_parameter.tarif_kriteria_uji");
                })
                ->LeftJoin('users', 'tbl_uji_parameter.id_analis', '=', 'users.id')
                ->whereNull('tbl_uji_parameter.deleted_at')
                ->where('tbl_uji_parameter.id_pengajuan', $id_pengajuan)
                ->get();

            if (!empty($parameter_uji)) {
                foreach ($parameter_uji as $n) {
                    /*SIMPONISEMENTARA **/
                    $SIMPONI = DB::table('tbl_tarif')
                        ->where('uraian', 'like', '%' . $n->kriteria_uji . '%')
                        ->where('harga_tarif', $n->tarif_kriteria_uji)
                        ->first();

                    DB::table('tbl_uji_parameter')
                        ->where('id', $n->IDI)
                        ->whereRaw("(KODE_PARAM = '' or KODE_PARAM is null)")
                        ->update(['KODE_PARAM' => $SIMPONI->KODE_PARAM, 'KODE_PP' => '2021019']);
                }
            }
            $tbl_e_billing = DB::table('tbl_billing')
                ->where('id_pengajuan', $id_pengajuan)
                ->orderBy('id', 'desc')
                ->first();

            return view(
                $view,
                [
                    'pengajuan' => $pengajuan,
                    'statuse' => $status,
                    'sample2' => $sample,
                    'pic_ppc' => $pic_ppc,
                    'ppc' => $ppc,
                    'jdwl' => $pic_ppc,
                    'history' => $history,
                    'files' => $files,
                    'parameter_uji' => $parameter_uji,
                    'next_approver' => $next_approver,
                    'oto' => $stat,
                    'total_bayar' => $total_bayar,
                    'kop' => $kop,
                    'footer' => $footer,
                    'footnote' => $footnote,
                    'ttd' => $ttd,
                    'tbl_e_billing' => $tbl_e_billing
                ]
            );
        } else if (substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' || substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI') {
            $view = 'grk/dashboard/view_pjt';

            return view(
                $view,
                [
                    'pengajuan' => $pengajuan,
                    'statuse' => $status,
                    'sample' => $sample,
                    'pic_ppc' => $pic_ppc,
                    'ppc' => $ppc,
                    'pic_ppc' => $pic_ppc,
                    'lab' => $lab,
                    'history' => $history,
                    'files' => $files,
                    'parameter_uji' => $parameter_uji,
                    'next_approver' => $next_approver,
                    'oto' => $stat,
                    'total_bayar' => $total_bayar,
                    'hasil_jasa_lainnya_exist' => $hasilJasaLainnyaExist,
                    'kop' => $kop,
                    'footer' => $footer,
                    'footnote' => $footnote,
                    'ttd' => $ttd
                ]
            );
        } else if (substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan') {
            $view = 'grk/dashboard/view_cs';

            return view(
                $view,
                [
                    'pengajuan' => $pengajuan,
                    'statuse' => $status,
                    'sample2' => $sample,
                    'sample' => $sample,
                    'pic_ppc' => $pic_ppc,
                    'ppc' => $ppc,
                    'pic_ppc' => $pic_ppc,
                    'analis' => $analis,
                    'lab' => $lab,
                    'history' => $history,
                    'files' => $files,
                    'parameter_uji' => $parameter_uji,
                    'next_approver' => $next_approver,
                    'oto' => $stat,
                    'total_bayar' => $total_bayar,
                    'hasil_jasa_lainnya_exist' => $hasilJasaLainnyaExist,
                    'kop' => $kop,
                    'footer' => $footer,
                    'footnote' => $footnote,
                    'ttd' => $ttd
                ]
            );
        } else if (Session::get('_AKSES') == 'kasielab') {;
            return view(
                'lainya/view_kasie',
                [
                    'pengajuan' => $pengajuan,
                    'statuse' => $status,
                    'pic_ppc' => $pic_ppc,
                    'list_ppc' => $list_ppc,
                    'ppc' => $ppc,
                    'pic_ppc' => $pic_ppc,
                    'idjadwal' => $idjadwal,
                    'lab' => $lab,
                    'alat' => $alat,
                    'sample' => $sample,
                    'sample2' => $sample,
                    'history' => $history,
                    'files' => $files,
                    'parameter_uji' => $parameter_uji,
                    'next_approver' => $next_approver,
                    'oto' => $stat,
                    'total_bayar' => $total_bayar,
                    'kop' => $kop,
                    'footer' => $footer,
                    'footnote' => $footnote,
                    'ttd' => $ttd
                ]
            );
        } else if (substr(Session::get('_LEVEL_NAME'), 0, 8) == 'Penyelia' || substr(Session::get('_LEVEL_NAME'), 0, 30) == 'Manajer/Pengelola Laboratorium' ||  substr(Session::get('_LEVEL_NAME'), 0, 23) == 'Operasional Sertifikasi' || substr(Session::get('_LEVEL_NAME'), 0, 23) == 'Koordiantor Sertifikasi') {
            $view = 'grk/dashboard/view_koorlab';

            return view(
                $view,
                [
                    'pengajuan' => $pengajuan,
                    'pic_ppc' => $pic_ppc,
                    'statuse' => $status,
                    'sample' => $sample,
                    'history' => $history,
                    'files' => $files,
                    'analis' => $analis,
                    'parameter_uji' => $parameter_uji,
                    'next_approver' => $next_approver,
                    'oto' => $stat,
                    'total_bayar' => $total_bayar,
                    'kop' => $kop,
                    'footer' => $footer,
                    'footnote' => $footnote,
                    'ttd' => $ttd
                ]
            );
        } else if (substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai') {

            return view(
                'lainya/view_kalab',
                [
                    'pengajuan' => $pengajuan,
                    'statuse' => $status,
                    'pic_ppc' => $pic_ppc,
                    'list_ppc' => $list_ppc,
                    'ppc' => $ppc,
                    'jdwl' => $pic_ppc,
                    'idjadwal' => $idjadwal,
                    'lab' => $lab,
                    'alat' => $alat,
                    'sample' => $sample,
                    'sample2' => $sample,
                    'history' => $history,
                    'files' => $files,
                    'parameter_uji' => $parameter_uji,
                    'next_approver' => $next_approver,
                    'oto' => $stat,
                    'total_bayar' => $total_bayar,
                    'hasil_jasa_lainnya_exist' => $hasilJasaLainnyaExist,
                    'kop' => $kop,
                    'footer' => $footer,
                    'footnote' => $footnote,
                    'ttd' => $ttd
                ]
            );
        } else if (Session::get('_AKSES') == 'kasiu') {
            return view(
                'lainya/view_kasiu',
                [
                    'pengajuan' => $pengajuan,
                    'statuse' => $status,
                    'pic_ppc' => $pic_ppc,
                    'list_ppc' => $list_ppc,
                    'ppc' => $ppc,
                    'jdwl' => $pic_ppc,
                    'idjadwal' => $idjadwal,
                    'lab' => $lab,
                    'alat' => $alat,
                    'sample' => $sample,
                    'sample2' => $sample,
                    'history' => $history,
                    'files' => $files,
                    'parameter_uji' => $parameter_uji,
                    'next_approver' => $next_approver,
                    'oto' => $stat,
                    'total_bayar' => $total_bayar,
                    'kop' => $kop,
                    'footer' => $footer,
                    'footnote' => $footnote,
                    'ttd' => $ttd
                ]
            );
        } else if (Session::get('_AKSES') == 'ppc') {

            return view(
                'lainya/view_ppc',
                [
                    'pengajuan' => $pengajuan,
                    'statuse' => $status,
                    'pic_ppc' => $pic_ppc,
                    'ppc' => $ppc,
                    'jdwl' => $pic_ppc,
                    'list_ppc' => $list_ppc,
                    'alat' => $alat,
                    'idjadwal' => $idjadwal,
                    'lab' => $lab,
                    'listalat' => $listalat,
                    'sample' => $sample,
                    'sample2' => $sample,
                    'history' => $history,
                    'files' => $files,
                    'parameter_uji' => $parameter_uji,
                    'next_approver' => $next_approver,
                    'oto' => $stat,
                    'total_bayar' => $total_bayar,
                    'kop' => $kop,
                    'footer' => $footer,
                    'footnote' => $footnote,
                    'ttd' => $ttd
                ]
            );
        } else if (Session::get('_AKSES') == 'gudang') {
            return view(
                'lainya/view_gudang',
                [
                    'pengajuan' => $pengajuan,
                    'statuse' => $status,
                    'pic_ppc' => $pic_ppc,
                    'ppc' => $ppc,
                    'jdwl' => $pic_ppc,
                    'idjadwal' => $idjadwal,
                    'lab' => $lab,
                    'listalat' => $listalat,
                    'sample' => $sample,
                    'sample2' => $sample,
                    'history' => $history,
                    'files' => $files,
                    'parameter_uji' => $parameter_uji,
                    'next_approver' => $next_approver,
                    'oto' => $stat,
                    'total_bayar' => $total_bayar,
                    'kop' => $kop,
                    'footer' => $footer,
                    'footnote' => $footnote,
                    'ttd' => $ttd
                ]
            );
        } else {
            return view(
                'view_pengajuan',
                [
                    'pengajuan' => $pengajuan,
                    'statuse' => $status,
                    'sample' => $sample,
                    'history' => $history,
                    'files' => $files,
                    'parameter_uji' => $parameter_uji,
                    'next_approver' => $next_approver,
                    'total_bayar' => $total_bayar,
                    'kop' => $kop,
                    'footer' => $footer,
                    'footnote' => $footnote,
                    'ttd' => $ttd
                ]
            );
        }
    }

    public function upd_status(Request $request)
    {
        $id_pengajuan         = !empty($request->id) ? (int)$request->id : 0;
        $id_user              = !empty($request->id_kontak_pengusul) ? $request->id_kontak_pengusul : '';
        $id_jenis_pengujian = !empty($request->id_jenis_pengujian) ? (int)$request->id_jenis_pengujian : 0;
        $status             = !empty($request->nilai) ? (int)$request->nilai : 0;
        $urutan             = !empty($request->urutan) ? (int)$request->urutan : 0;
        $role_id             = !empty($request->role) ? (int)$request->role : 0;
        $id_satker             = !empty($request->id_satker) ? (int)$request->id_satker : 0;
        $notes                 = !empty($request->note) ? $request->note : '';
        $lhunotes             = !empty($request->lhunote) ? $request->lhunote : '';
        $kesimpulan             = !empty($request->kesimpulan) ? $request->kesimpulan : '';
        $lhu                 = !empty($request->lhu) ? $request->lhu : 0;

        $jml_approver        = !empty($request->jml_approver) ? $request->jml_approver : '';
        $tgl                 = date('Y-m-d H:i:s');
        $req                 = $request->all();
        $count_nextappr        = !empty($req['approver']) ? count($req['approver']) : 0;

        $approval             = '';
        $dt_updt            = array();
        $dt_inbx             = array();
        $diff                = 0;

        $current_urutan = $urutan; //next
        $next = DB::table('tbl_approval')
            ->select(DB::raw('min(urutan) as urutan,aktivitas'))
            ->where([['deleted_at', null], ['id_jns_uji', $id_jenis_pengujian], ['urutan', '>', $urutan]])
            ->where('id_satker', $id_satker)
            ->orderBy('urutan', 'ASC')
            ->get();
        $select = array('tbl_uji_kalibrasi.*', 'tbl_jns_uji.jns_pengujian');

        $pengajuan = DB::table('tbl_uji_kalibrasi')
            ->select($select)
            ->selectRaw("tbl_uji_kalibrasi.created_at as created_at_kalibrasi")
            ->where('id_pengajuan', $id_pengajuan)
            ->leftJoin('tbl_jns_uji', 'tbl_uji_kalibrasi.id_jenis_pengujian', '=', 'tbl_jns_uji.id_pengujian')
            ->first();
        $id_pelanggan     = $pengajuan->id_kontak_pengusul;
        $email = DB::table('tbl_pelanggan')
            ->select(DB::raw('emails'))
            ->where('id_pelanggan', $id_pelanggan)
            ->get()
            ->first();
        $email_to = $email->emails;
        $grk = DB::table('tbl_grk')->where('tbl_uji_kalibrasi_id', $id_pengajuan)->first();

        if ($count_nextappr == 0 && $status != 2 && $next[0]->urutan != null) {
            return redirect('DataPengajuan/view/' . $id_pengajuan);
        }

        if ($status > 2) {
            if ($status == 4) {
                if ($current_urutan > 0 && $jml_approver == 1) {

                    $dt_inbx = array('status' => 3, 'updated_at' => $tgl);
                    if ($lhu == 1) {
                        Log::info('LHU Simpul');
                        $dt_updt = array('status' => !empty($next[0]->urutan) ? 3 : 4, 'next_urutan' => !empty($next[0]->urutan) ? (int)$next[0]->urutan + (int)1 : 0, 'jml_approver' => $count_nextappr, 'status_by' => Auth::user()->id, 'lhunote' => $lhunotes, 'lhu_simpul' => $kesimpulan);
                        $update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($dt_updt);
                    } else {
                        $dt_updt = array('status' => !empty($next[0]->urutan) ? 3 : 4, 'next_urutan' => !empty($next[0]->urutan) ? (int)$next[0]->urutan + (int)1 : 0, 'jml_approver' => $count_nextappr, 'status_by' => Auth::user()->id);
                        $update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($dt_updt);
                    }
                } else if ($current_urutan > 0 && $jml_approver > 1) {

                    $inbox = DB::table('tbl_inbox')->select(DB::raw('count(status) as approve'))->where('id_pengajuan', $id_pengajuan)->where('urutan', $urutan)->where('status', 3)->get();
                    $cinbox = DB::table('tbl_inbox')->select(DB::raw('count(status) as approve'))->where('id_pengajuan', $id_pengajuan)->where('urutan', $urutan)->where('status', 1)->get();
                    $diff = $jml_approver - $inbox[0]->approve;


                    if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Analis' || substr(Session::get('_LEVEL_NAME'), 0, 7) == 'Auditor' || substr(Session::get('_LEVEL_NAME'), 0, 11) == 'Tim Penilai' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Lead Auditor') {
                        if ($cinbox[0]->approve == 1) {
                            $dt_updt = array('status' => 3, 'status_by' => Auth::user()->id, 'next_urutan' => (int)$next[0]->urutan + (int)1, 'jml_approver' => $count_nextappr);
                            $dt_inbx = array('status' => 3, 'updated_at' => $tgl);
                            $update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($dt_updt);
                        } else {
                            $dt_inbx = array('status' => 3, 'updated_at' => $tgl);
                        }
                    } else {

                        if ($diff == 1) {
                            $dt_updt = array('status' => 3, 'status_by' => Auth::user()->id, 'next_urutan' => (int)$next[0]->urutan + (int)1, 'jml_approver' => $count_nextappr);
                            $dt_inbx = array('status' => 3, 'updated_at' => $tgl);
                        } elseif ($diff > 1) {
                            $dt_updt = array('status' => 3, 'next_urutan' => (int)$next[0]->urutan + (int)1, 'jml_approver' => $count_nextappr);
                            $dt_inbx = array('status' => 3, 'updated_at' => $tgl);
                        }
                        if ($lhu == 1) {
                            Log::info('LHU Simpul 2');
                            $dt_updt = array('status' => !empty($next[0]->urutan) ? 3 : 4, 'next_urutan' => !empty($next[0]->urutan) ? (int)$next[0]->urutan + (int)1 : 0, 'jml_approver' => $count_nextappr, 'status_by' => Auth::user()->id, 'lhunote' => $lhunotes, 'lhu_simpul' => $kesimpulan);
                            $update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($dt_updt);
                        } else {
                            Log::info('LHU Simpul 3');
                            $update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($dt_updt);
                        }
                    }
                } else {
                    //harusnya ke sini terakhir
                    $dt_updt = array('status' => 4, 'next_urutan' => 0, 'next_role' => 0);
                    $update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($dt_updt);
                }
            } else {
                if ($current_urutan > 0 && $jml_approver == 1) {

                    $dt_inbx = array('status' => 3, 'updated_at' => $tgl);
                    if ($lhu == 1) {
                        Log::info('LHU Simpul');
                        $dt_updt = array('status' => !empty($next[0]->urutan) ? 3 : 4, 'next_urutan' => !empty($next[0]->urutan) ? $next[0]->urutan : 0, 'jml_approver' => $count_nextappr, 'status_by' => Auth::user()->id, 'lhunote' => $lhunotes, 'lhu_simpul' => $kesimpulan);
                        $update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($dt_updt);
                    } else {

                        $dt_updt = array('status' => !empty($next[0]->urutan) ? 3 : 4, 'next_urutan' => !empty($next[0]->urutan) ? $next[0]->urutan : 0, 'jml_approver' => $count_nextappr, 'status_by' => Auth::user()->id);
                        $update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($dt_updt);
                    }
                } else if ($current_urutan > 0 && $jml_approver > 1) {

                    $inbox = DB::table('tbl_inbox')
                        ->select(DB::raw('count(status) as approve'))
                        ->where('id_pengajuan', $id_pengajuan)
                        ->where('urutan', $urutan)
                        ->where('status', 3)
                        ->get();

                    $cinbox = DB::table('tbl_inbox')
                        ->select(DB::raw('count(status) as approve'))
                        ->where('id_pengajuan', $id_pengajuan)
                        ->where('urutan', $urutan)
                        ->where('status', 1)
                        ->get();
                    $diff = $jml_approver - $inbox[0]->approve;


                    if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Analis' || substr(Session::get('_LEVEL_NAME'), 0, 7) == 'Auditor' || substr(Session::get('_LEVEL_NAME'), 0, 11) == 'Tim Penilai' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Lead Auditor' || (substr(Session::get('_LEVEL_NAME'), 0, 8) == 'Penyelia' || substr(Session::get('_LEVEL_NAME'), 0, 30) == 'Manajer/Pengelola Laboratorium' ||  substr(Session::get('_LEVEL_NAME'), 0, 23) == 'Operasional Sertifikasi' || substr(Session::get('_LEVEL_NAME'), 0, 23) == 'Koordiantor Sertifikasi' && $current_urutan == 17)) {
                        if ($cinbox[0]->approve == 1) {
                            $dt_updt = array(
                                'status' => 3,
                                'status_by' => Auth::user()->id,
                                'next_urutan' => $next[0]->urutan,
                                'jml_approver' => $count_nextappr
                            );
                            $dt_inbx = array('status' => 3, 'updated_at' => $tgl);
                            $update = DB::table('tbl_uji_kalibrasi')
                                ->where('id_pengajuan', $id_pengajuan)
                                ->update($dt_updt);
                        } else {
                            $dt_inbx = array('status' => 3, 'updated_at' => $tgl);
                        }
                    } else {

                        if ($diff == 1) {
                            $dt_updt = array('status' => 3, 'status_by' => Auth::user()->id, 'next_urutan' => $next[0]->urutan, 'jml_approver' => $count_nextappr);
                            $dt_inbx = array('status' => 3, 'updated_at' => $tgl);
                        } elseif ($diff > 1) {
                            $dt_updt = array('status' => 3, 'next_urutan' => $next[0]->urutan, 'jml_approver' => $count_nextappr);
                            $dt_inbx = array('status' => 3, 'updated_at' => $tgl);
                        }

                        if ($lhu == 1) {
                            Log::info('LHU Simpul 2');
                            $dt_updt = array('status' => !empty($next[0]->urutan) ? 3 : 4, 'next_urutan' => !empty($next[0]->urutan) ? $next[0]->urutan : 0, 'jml_approver' => $count_nextappr, 'status_by' => Auth::user()->id, 'lhunote' => $lhunotes, 'lhu_simpul' => $kesimpulan);
                            $update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($dt_updt);
                        } else {
                            Log::info('LHU Simpul 3');
                            $update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($dt_updt);
                        }
                    }
                } else {
                    //harusnya ke sini terakhir
                    $dt_updt = array('status' => 4, 'next_urutan' => 0, 'next_role' => 0);
                    $update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($dt_updt);
                }
            }
        }
        //update reject
        if ($status == 2) {
            if ($urutan > 1) {
                $select = array(DB::raw('max(urutan) as urutan,role_id'));
                $back_approval    = DB::table('tbl_history_pengajuan')
                    ->select(DB::raw('max(urutan) as urutan'))
                    ->where('id_pengajuan', $id_pengajuan)
                    ->where('urutan', '<', $urutan)
                    ->orderBy('urutan', 'DESC')
                    ->groupBy('id_pengajuan')
                    ->first();
                $urutan_mundur     = !empty($back_approval->urutan) ? $back_approval->urutan : 0;
            } else {
                Log::info('uji 2');
                $urutan_mundur     = $urutan;
            }

            $jml_app = DB::table('tbl_inbox')->select(DB::raw('count(id) as count'))
                ->where('id_pengajuan', $id_pengajuan)
                ->where('urutan', $urutan_mundur)
                ->get();
            $jml_app = $jml_app[0]->count;

            $dt_updt = array('status' => 2, 'next_urutan' => $urutan_mundur, 'updated_at' => $tgl, 'status_by' => Auth::user()->id, 'jml_approver' => $jml_app);
            $dt_inbx = array('status' => 1, 'updated_at' => $tgl);

            $dt_in = array('st' => 0, 'updated_by' => Null, 'hasil_analisa' => Null);

            DB::table('tbl_inbox')
                ->where('id_pengajuan', $id_pengajuan)
                ->where('urutan', $urutan)
                ->delete();


            //update wf untuk approver sebelum

            $inbox_upd = DB::table('tbl_inbox')->where('id_pengajuan', $id_pengajuan)
                ->where('urutan', $urutan_mundur)
                ->where('st', 0)
                ->update($dt_inbx);

            $update = DB::table('tbl_uji_kalibrasi')
                ->where('id_pengajuan', $id_pengajuan)
                ->update($dt_updt);

            if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Analis' || substr(Session::get('_LEVEL_NAME'), 0, 7) == 'Auditor' || substr(Session::get('_LEVEL_NAME'), 0, 11) == 'Tim Penilai' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Lead Auditor') {
                DB::table('tbl_uji_parameter')
                    ->where('id_pengajuan', $id_pengajuan)
                    ->update($dt_in);
            }
        }

        if ($status == 4) {
            $nilai = 3;
        } else {
            $nilai = $status;
        }

        //array data untuk tabel history
        $data = array(
			'id_pengajuan'	=> $id_pengajuan,
			'urutan'		=> $urutan,
			'status'		=> $nilai,
			'status_by'		=> Auth::user()->id,
			'notes'			=> $notes,
			'created_at'	=> $tgl,
			'role_id'		=> Session::get('_ROLEID')
		);
        $history     = DB::table('tbl_history_pengajuan')->insert($data);
        if ($status == 3) {
            $subjek = "Approve";
        } else {
            $subjek = "Reject";
        }

        //$this->send_mail($subjek,$notes,$email_to);
        // $userNotify = DB::table('users')
        // 	->where('email', $email_to)
        // 	->first();

        // NotificationMessage::create([
        // 	'user_id' => $userNotify->id,
        // 	'no_order' => $id_pengajuan,
        // 	'pesan' => 'Informasi Approval',
        // 	'note' => $notes,
        // 	'status' => strtolower($subjek),
        // 	'category' => 'app'
        // ]);
        // event(new \App\Events\NotificationMessage('Informasi Approval', $userNotify->id));

        //update workflow untuk current approver
        if ((substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Analis' || substr(Session::get('_LEVEL_NAME'), 0, 7) == 'Auditor' || substr(Session::get('_LEVEL_NAME'), 0, 11) == 'Tim Penilai' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Lead Auditor') && $status == 3) {

            #update inbox untuk approve
            $inbox_upd = DB::table('tbl_inbox')->where('id_pengajuan', $id_pengajuan)->where('approval_by', Auth::user()->id)->update($dt_inbx);
        } else if ((substr(Session::get('_LEVEL_NAME'), 0, 8) == 'Penyelia' || substr(Session::get('_LEVEL_NAME'), 0, 30) == 'Manajer/Pengelola Laboratorium' ||  substr(Session::get('_LEVEL_NAME'), 0, 23) == 'Operasional Sertifikasi' || substr(Session::get('_LEVEL_NAME'), 0, 23) == 'Koordiantor Sertifikasi') && ($status == 3 || $status == 4)) {

            #update inbox untuk approve
            if ($current_urutan == 17) {
                $inbox_upd = DB::table('tbl_inbox')
                    ->where('id_pengajuan', $id_pengajuan)
                    ->where('approval_by', Auth::user()->id)
                    ->update($dt_inbx);
            } else {
                $inbox_upd = DB::table('tbl_inbox')
                    ->where('id_pengajuan', $id_pengajuan)
                    ->where('role', Session::get('_ROLEID'))
                    ->update($dt_inbx);
            }
        } else {
            if ($status == 3 || $status == 4) {
                $inbox_upd = DB::table('tbl_inbox')->where('id_pengajuan', $id_pengajuan)->where('role', Session::get('_ROLEID'))->update($dt_inbx);
            }
        }

        
        if ($status > 1) {
            //workflow inbox untuk next approver
            if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Analis' || 
                substr(Session::get('_LEVEL_NAME'), 0, 7) == 'Auditor' || 
                substr(Session::get('_LEVEL_NAME'), 0, 11) == 'Tim Penilai' || 
                substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Lead Auditor' || 
                (
                    (substr(Session::get('_LEVEL_NAME'), 0, 8) == 'Penyelia' || 
                    substr(Session::get('_LEVEL_NAME'), 0, 30) == 'Manajer/Pengelola Laboratorium' ||  
                    substr(Session::get('_LEVEL_NAME'), 0, 23) == 'Operasional Sertifikasi' || 
                    substr(Session::get('_LEVEL_NAME'), 0, 23) == 'Koordiantor Sertifikasi') && $current_urutan == 17
                )
            ) {
                if ($jml_approver > 1) { //cek jika urutan saat ini approver >
                    if ($diff > 0) {
                        if (isset($req['approver'])) {
                            if ($cinbox[0]->approve == 1) {
                                // Log::info('approve sarwo 2');
                                foreach ($req['approver'] as $key => $value) {
                                    $_role             = 0;
                                    $val             = explode('Þ', $value);
                                    $data_inbox     = array(
                                        'id_pengajuan'    => $id_pengajuan,
                                        'approval_by'     => (int)$val[0],
                                        'role'             => (int)$val[3],
                                        'status'         => 1,
                                        'urutan'         => (int)$val[2],
                                        'created_at'    => date('Y-m-d H:i:s')
                                    );

                                    $inbox = DB::table('tbl_inbox')->insert($data_inbox);

                                    $notifMessage = 'Informasi dengan no ' . $pengajuan->no_berita_acara . ' akan ' . $next[0]->aktivitas;
                                    NotificationMessage::create([
                                        'user_id' => $val[0],
                                        'no_order' => $id_pengajuan,
                                        'pesan' => $notifMessage,
                                        'note' => $notes,
                                        'status' => strtolower($subjek),
                                        'category' => 'app'
                                    ]);

                                    event(new \App\Events\NotificationMessage($notifMessage, $val[0]));
                                }
                            }
                        }
                    }
                } else {

                    if (isset($req['approver'])) {

                        //Log::info('approve sarwo 3');
                        foreach ($req['approver'] as $key => $value) {
                            $_role             = 0;
                            $val             = explode('Þ', $value);
                            $data_inbox     = array(
                                'id_pengajuan'    => $id_pengajuan,
                                'approval_by'     => (int)$val[0],
                                'role'             => (int)$val[3],
                                'status'         => 1,
                                'urutan'         => (int)$val[2],
                                'created_at'    => date('Y-m-d H:i:s')
                            );

                            $inbox = DB::table('tbl_inbox')->insert($data_inbox);

                            $notifMessage = 'Informasi dengan no ' . $pengajuan->no_berita_acara . ' akan ' . $next[0]->aktivitas;
                            NotificationMessage::create([
                                'user_id' => $val[0],
                                'no_order' => $id_pengajuan,
                                'pesan' => $notifMessage,
                                'note' => $notes,
                                'status' => strtolower($subjek),
                                'category' => 'app'
                            ]);

                            event(new \App\Events\NotificationMessage($notifMessage, $val[0]));
                        }
                    }
                }
                Log::info('end analis');
            } else {
                if ($jml_approver > 1) {

                    if ($diff > 0) {
                        if (isset($req['approver'])) {
                            foreach ($req['approver'] as $key => $value) {
                                $_role             = 0;
                                $val             = explode('Þ', $value);
                                $data_inbox     = array(
                                    'id_pengajuan'    => $id_pengajuan,
                                    'approval_by'     => (int)$val[0],
                                    'role'             => (int)$val[3],
                                    'status'         => 1,
                                    'urutan'         => (int)$val[2],
                                    'created_at'    => date('Y-m-d H:i:s')
                                );

                                $inbox = DB::table('tbl_inbox')->insert($data_inbox);
                                $notifMessage = 'Informasi dengan no ' . $pengajuan->no_berita_acara . ' akan ' . $next[0]->aktivitas;
                                NotificationMessage::create([
                                    'user_id' => $val[0],
                                    'no_order' => $id_pengajuan,
                                    'pesan' => $notifMessage,
                                    'note' => $notes,
                                    'status' => strtolower($subjek),
                                    'category' => 'app'
                                ]);

                                event(new \App\Events\NotificationMessage($notifMessage, $val[0]));
                            }

                            //$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($dt_updt);
                        }
                    }
                } else {
                    if (isset($req['approver'])) {
                        if ($status == 4) {
                            foreach ($req['approver'] as $key => $value) {
                                $_role             = 0;
                                $val             = explode('Þ', $value);
                                $data_inbox     = array(
                                    'id_pengajuan'    => $id_pengajuan,
                                    'approval_by'     => (int)$val[0],
                                    'role'             => (int)$val[3],
                                    'status'         => 1,
                                    'urutan'         => (int)$val[2],
                                    'created_at'    => date('Y-m-d H:i:s')
                                );

                                $inbox = DB::table('tbl_inbox')->insert($data_inbox);
                                $notifMessage = 'Informasi dengan no ' . $pengajuan->no_berita_acara . ' akan ' . $next[0]->aktivitas;
                                NotificationMessage::create([
                                    'user_id' => $val[0],
                                    'no_order' => $id_pengajuan,
                                    'pesan' => $notifMessage,
                                    'note' => $notes,
                                    'status' => strtolower($subjek),
                                    'category' => 'app'
                                ]);

                                event(new \App\Events\NotificationMessage($notifMessage, $val[0]));
                            }
                        } else {
                            foreach ($req['approver'] as $key => $value) {
                                $_role             = 0;
                                $val             = explode('Þ', $value);
                                $data_inbox     = array(
                                    'id_pengajuan'    => $id_pengajuan,
                                    'approval_by'     => (int)$val[0],
                                    'role'             => (int)$val[3],
                                    'status'         => 1,
                                    'urutan'         => (int)$val[2],
                                    'created_at'    => date('Y-m-d H:i:s')
                                );

                                $inbox = DB::table('tbl_inbox')->insert($data_inbox);
                                $notifMessage = 'Informasi dengan no ' . $pengajuan->no_berita_acara . ' akan ' . $next[0]->aktivitas;
                                NotificationMessage::create([
                                    'user_id' => $val[0],
                                    'no_order' => $id_pengajuan,
                                    'pesan' => $notifMessage,
                                    'note' => $notes,
                                    'status' => strtolower($subjek),
                                    'category' => 'app'
                                ]);

                                event(new \App\Events\NotificationMessage($notifMessage, $val[0]));
                            }
                        }
                    }
                }
            }
        }

        $satkerNotify = DB::table('tbl_satuankerja')->where('id_satker', $id_satker)->first();
        if (!empty($satkerNotify->wa_instance)) {
            $tgl_order = date("Y-m-d", strtotime($pengajuan->created_at_kalibrasi));
            $bln = date("m", strtotime($pengajuan->created_at_kalibrasi));
            $tgl = date("d", strtotime($pengajuan->created_at_kalibrasi));
            $kode_ba = DB::table('tbl_uji_kalibrasi')
                ->selectRaw("id_pengajuan, DATE_FORMAT(created_at, '%Y-%m-%d') as created")
                ->whereRaw("DATE_FORMAT(created_at, '%Y-%m-%d') = '$tgl_order'")
                ->groupBy('id_pengajuan', DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d')"))
                ->orderBy("id_pengajuan", "asc")
                ->get();

            $ids = array_column(json_decode(json_encode($kode_ba)), 'id_pengajuan');
            $index = array_search($id_pengajuan, $ids);

            $kode_ba_parse = $index + 1;
            $pjg = strlen($kode_ba_parse);

            if ($pjg == 1) {
                $inc = "000" . $kode_ba_parse;
            } else if ($pjg == 2) {
                $inc = "00" . $kode_ba_parse;
            } else if ($pjg == 3) {
                $inc = "0" . $kode_ba_parse;
            } else {
                $inc = $kode_ba_parse;
            }

            $tanpa_increment_ba = substr($pengajuan->no_berita_acara, 0, 14);
            $tanpa_huruf_depan = substr($tanpa_increment_ba, 2);

            if ($pengajuan->no_berita_acara != null || $pengajuan->no_berita_acara != "") {
                $nomor_final_internal = "IN" . $tanpa_huruf_depan . $bln . $tgl . $inc;
            } else {
                $nomor_final_internal = '';
            }

            $pesan = '';
            $pesan .= 'Order dengan nomor ' . $pengajuan->no_berita_acara . ' | ' . $nomor_final_internal . ' akan dilakukan ';
            $pesan .= $next[0]->aktivitas;
            $wa_satker = $satkerNotify->wa_instance;
            foreach ($req['approver'] as $key => $value) {
                $val = explode('Þ', $value);

                $data_user = DB::table('users')
                    ->select('users.email', 'users.no_hp', 'tbl_level.nama_level')
                    ->join('tbl_role_permissions', 'users.id', '=', 'tbl_role_permissions.user_id')
                    ->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id')
                    ->where('users.id', (int)$val[0])->first();
                if (substr($data_user->nama_level, 0, 9) == 'Pelanggan') {
                    $data_pelanggan = DB::table('tbl_pelanggan')->where('emails', $data_user->email)->first();
                    $no_hp = $data_pelanggan->hp;
                } else {
                    $no_hp = $data_user->no_hp;
                }

                $curl = curl_init();
                curl_setopt_array($curl, array(
                    CURLOPT_URL => $wa_satker,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => '',
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 0,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => 'POST',
                    CURLOPT_POSTFIELDS => 'no_ponsel=62' . $no_hp . '&pesan=' . $pesan,
                    CURLOPT_HTTPHEADER => array(
                        'Content-Type: application/x-www-form-urlencoded'
                    ),
                ));

                $response = curl_exec($curl);

                curl_close($curl);
            }
        }

        return redirect()->action('DataPengajuanController@index');
    }
}
