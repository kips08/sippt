<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Auth;
use PDF;
use Session;

class VerifikasiGrkController extends Controller
{
    //
    public function __construct()
    {
        // $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        $user_id = $user->id;
        $level = Session::get('_LEVEL_NAME');
        $role_id = Session::get('_ROLEID');
        $akses = Session::get('_AKSES');

        $jns_uji = DB::table('tbl_jns_uji')
            ->whereNull('deleted_at')
            ->get();
        $satker = DB::table('tbl_satuankerja')
            ->whereNull('deleted_at')
            ->get();
        $type = DB::table('tbl_jenis_pelanggan')
            ->whereNull('deleted_at')
            ->get();
        $type_bayar = DB::table('tbl_type_bayar')
            ->where('kode', 05)
            ->whereNull('deleted_at')
            ->get();

        $select = ["tbl_kontrak.*", "tbl_satuankerja.nama_satker", "tbl_pelanggan.nama_pelanggan", "users.id", "users.email"];
        $kontrak = DB::table('tbl_kontrak')
            ->select($select)
            ->where('tbl_kontrak.id_satker', $satker[0]->id_satker)
            ->whereNull('tbl_kontrak.deleted_at')
            ->join("tbl_satuankerja", "tbl_satuankerja.id_satker", "tbl_kontrak.id_satker")
            ->join("users", "users.id", "tbl_kontrak.kd_lg")
            ->join("tbl_pelanggan", "tbl_pelanggan.emails", "users.email")
            ->get();

        if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan') {
            $pelanggan = DB::table('tbl_pelanggan')
                ->where('emails', $user->email)
                ->whereNull('deleted_at')
                ->first();

            return view('grk/verifikasi/verifikasi', [
                'jns_uji' => $jns_uji,
                'type' => $type,
                'type_bayar' => $type_bayar,
                'satker' => $satker,
                'pelanggan' => $pelanggan,
                'kontrak' => $kontrak
            ]);
        } elseif (substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan' || substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Admin Eksekutif') {
            $pelanggan = DB::table('tbl_pelanggan')
                ->leftJoin('users', 'users.email', 'tbl_pelanggan.emails')
                ->join('tbl_level', 'tbl_level.id', '=', 'users.level')
                ->whereRaw("SUBSTRING(nama_level,1,9) = 'Pelanggan'")
                ->where('users.status', 1)
                ->whereNull('tbl_pelanggan.deleted_at')
                ->whereNull('users.deleted_at')
                ->get();

            return view('grk/verifikasi/verifikasi', [
                'jns_uji' => $jns_uji,
                'type' => $type,
                'type_bayar' => $type_bayar,
                'satker' => $satker,
                'pelanggan' => $pelanggan,
                'kontrak' => $kontrak
            ]);
        } else {
            return abort(401);
        }
    }

    public function store(Request $request)
    {
        $akses = Session::get('_AKSES');
        $user = Auth::user();
        $id_pelanggan = substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan' || substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Admin Eksekutif' ? $request->id_pelanggan ?? 0 : $user->id;

        $id_kontak = $request->kode_pelanggan ?? 0;
        $id_kontrak = $request->kontrak ?? 0;
        $kontak = !empty($request->kontak) ? ucwords($request->kontak) : '';
        $al_kontak = $request->al_kontak ?? 0;
        $tel_kontak = $request->tel_kontak ?? '';
        $email = $request->email ?? '';
        $perusahaan = !empty($request->perusahaan) ? ucwords($request->perusahaan) : '';
        $al_prs = $request->al_prs ?? '';
        $tel_prs = !empty($request->tel_prs) ? ucwords($request->tel_prs) : '';
        $tgl_pengujian = !empty($request->tgl_pengujian) ? $request->tgl_pengujian : '';
        $nama_barang = !empty($request->nama_barang) ? ucwords($request->nama_barang) : '';
        $merek_sample = !empty($request->merek_sample) ? ucwords($request->merek_sample) : '';
        $keterangan = $request->keterangan ?? '';
        $uraian = $request->uraian ?? '';
        $biaya_nama = $request->biaya_nama ?? '';
        $alamat_biaya = $request->alamat_biaya ?? '';
        $laporan_nama = $request->laporan_nama ?? '';
        $tos1 = !empty($request->tos1) ? 1 : 0;
        $bahasa = !empty($request->bahasa) ? (int) $request->bahasa : '';
        $sisa = !empty($request->sisa) ? (int) $request->sisa : '';
        $tos2 = !empty($request->tos2) ? 1 : 0;
        $kode_satker = $request->satker ?? '';
        $type_bayar = $request->type_bayar ?? '01';
        $type = $request->type ?? '';
        $acuan = $request->acuan ?? '';
        $qty_pengujian = $request->qty_pengujian ?? '';
        $periode = $request->periode ?? '';
        $tarif_baru = $request->tarif_baru ?? '';
        $jns_uji = $request->jns_uji ?? '';
        $val = explode('Þ', $jns_uji);
        $jns_uji = $val[0];
        $kode_uji = $val[1];

        $this->validate($request, [
            'userfile.*' => 'nullable|mimes:xls,jpeg,png,jpg,pdf|max:5000'
        ]);

        $select = [DB::raw('min(urutan) as urutan')];
        $_urutan = DB::table('tbl_approval')
            ->select($select)
            ->where('id_jns_uji', $jns_uji)
            ->where('id_satker', $kode_satker)
            ->orderBy('urutan', 'ASC')
            ->groupBy(['id_jns_uji'])
            ->first();

        $approval = DB::table('tbl_approval')
            ->where('id_jns_uji', $jns_uji)
            ->where('id_satker', $kode_satker)
            ->where('urutan', $_urutan->urutan)
            ->whereNull('deleted_at')
            ->get();

        $jml_approver = 1;
        $next_urutan = 1;
        $next_role = !empty($approval->role_id) ? (int) $approval->role_id : 0;
        $pelanggan = DB::table('tbl_pelanggan')
            ->select('tbl_pelanggan.*', 'users.id as user_id')
            ->leftJoin('users', 'users.email', 'tbl_pelanggan.emails')
            ->where('emails', $email)
            ->first();
        $id_kontak = $pelanggan->id_pelanggan ?? 0;

        $data = [
            'id_kontak_pengusul' => $id_kontak,
            'nama_kontak_pengusul' => $kontak,
            'alamat_kontak_pengusul' => $al_kontak,
            'hp_pengusul' => $tel_kontak,
            'email_pengusul' => $email,
            'company_pengusul' => $perusahaan,
            'alamat_company_pengusul' => $al_prs,
            'phone_company_pengusul' => $tel_prs,
            'tgl_pengujian' => $tgl_pengujian,
            'id_jenis_pengujian' => $jns_uji,
            'kode_uji' => $kode_uji,
            'id_satker' => $kode_satker,
            'sample_pengujian' => $nama_barang,
            'merek_sample' => $merek_sample,
            'sample_oleh' => 'Pelanggan',
            'ket_pengujian' => 'Verifikasi TKDN',
            'uraian_pengujian' => $uraian,
            'company_biaya' => $biaya_nama,
            'alamat_company_biaya' => $alamat_biaya,
            'company_laporan' => $laporan_nama,
            'pernyataan_perubahan' => $tos1,
            'bahasa' => $bahasa,
            'sisa_sample' => $sisa,
            'next_urutan' => $next_urutan,
            'next_role' => $next_role,
            'type' => $type,
            'acuan' => $acuan,
            'periode' => Carbon::parse($request->periode_start)->format('d-m-Y'),
            'qty_pengujian' => $qty_pengujian,
            'type_bayar' => $type_bayar,
            'jml_approver' => $jml_approver,
            'created_at' => Carbon::now(),
            'created_by' => $pelanggan->user_id,
            'created_pic' => $user->id,
            "id_kontrak" => $id_kontrak,
            "tarif_baru" => $tarif_baru,
            'status' => 1
        ];

        $savedId = 0;
        try {
            DB::beginTransaction();
            $savedId = DB::table('tbl_uji_kalibrasi')->insertGetId($data);

            $grkId = DB::table('tbl_grk')->insertGetId([
                'tbl_uji_kalibrasi_id' => $savedId,
                'submission_type' => $request->submission_type,
                'nama_pemilik' => $request->nama_pemilik,
                'nama_pj' => $request->nama_pj,
                'nama_pimpinan' => $request->nama_pimpinan,
                'jumlah_fasilitas' => $request->jumlah_fasilitas,
                'kriteria' => $request->kriteria == 'lainnya' ? $request->kriteria_lainnya : $request->kriteria,
                'periode' => Carbon::parse($request->periode_start)->format('d-m-Y') . ' - ' . Carbon::parse($request->periode_end)->format('d-m-Y'),
                'jumlah_karyawan' => $request->jumlah_karyawan,
                'deskripsi_aktivitas' => $request->deskripsi_aktivitas ?? null,
                'bt_organisasi' => $request->bt_organisasi ?? null,
                'bt_pelaporan' => isset($request->bt_pelaporan) ? implode(', ', $request->bt_pelaporan) : null,
                'bt_jns_invetarisasi' => isset($request->bt_jns_invetarisasi) ? implode(', ', $request->bt_jns_invetarisasi) : null,
                'bt_jns_emisi' => isset($request->bt_jns_emisi) ? implode(', ', $request->bt_jns_emisi) : null,
                'metodologi_pengumpulan_data' => $request->metodologi_pengumpulan_data,
                'materialitas' => !empty($request->materialitas) ? $request->materialitas : (!empty($request->materialitas_lain) ? $request->materialitas_lain : null),
                'tingkat_transfer_data' => $request->tingkat_transfer_data,
                'tingkat_jaminan' => $request->tingkat_jaminan,
                'konsultan_nama' => $request->konsultan_nama ?? null,
                'konsultan_institusi' => $request->konsultan_institusi ?? null,
                'pihak_eksternal' => $request->pihak_eksternal ?? null,
                'tanggal_pengajuan' => Carbon::now(),
                'created_at' => Carbon::now(),
            ]);

            $kategoriEmisi = $request->kategori_emisi;
            $emisi = [];
            foreach ($kategoriEmisi as &$value) {
                if (isset($value['emisi'])) {
                    $value['grk_id'] = $grkId;
                    $value['created_at'] = Carbon::now();
                    $value['justifikasi'] = null;
                    $emisi[] = $value;
                } else {
                    $value['grk_id'] = $grkId;
                    $value['created_at'] = Carbon::now();
                    $value['emisi'] = '-';
                    $value['jumlah'] = '-';
                    $value['justifikasi'] = $value['justifikasi'];
                    $emisi[] = $value;
                }
            }

            DB::table('tbl_grk_emisi')->insert($emisi);

            // $destinationPath = 'public/files';
            $destinationPath = 'files';
            $dokumenOrganisasi = $request->dokumenOrganisasi ?? null;
            if (!empty($dokumenOrganisasi) && !empty($savedId)) {
                $filename = null;
                $ext = null;
                if ($request->hasFile('dokumenOrganisasi.file')) {
                    $file = $request->file('dokumenOrganisasi.file');
                    $nama_file = $file->getClientOriginalName();
                    $ext = explode('/', $file->getMimeType())[1];
                    $filename = time() . $nama_file;
                    $file->move($destinationPath, $filename);
                }

                $data_file = [
                    'grk_id' => $grkId,
                    'filename' => $filename,
                    'ext' => $ext,
                    'document_name' => 'dokumen_organisasi',
                    'keterangan' => @$dokumenOrganisasi['keterangan'],
                    'section' => 'ketersediaan',
                    'created_at' => date('Y-m-d H:i:s'),
                    'user_id' => Auth::user()->id
                ];
                DB::table('tbl_grk_document')->insert($data_file);
            }

            $dokumenProbis = $request->dokumenProbis ?? null;
            if (!empty($dokumenProbis) && !empty($savedId)) {
                $filename = null;
                $ext = null;

                if ($request->hasFile('dokumenProbis.file')) {
                    $file = $request->file('dokumenProbis.file');
                    $nama_file = $file->getClientOriginalName();
                    $ext = explode('/', $file->getMimeType())[1];
                    $filename = time() . $nama_file;
                    $file->move($destinationPath, $filename);
                }

                $data_file = [
                    'grk_id' => $grkId,
                    'filename' => $filename,
                    'ext' => $ext,
                    'document_name' => 'dokumen_probis',
                    'keterangan' => @$dokumenProbis['keterangan'],
                    'section' => 'ketersediaan',
                    'created_at' => date('Y-m-d H:i:s'),
                    'user_id' => Auth::user()->id
                ];
                DB::table('tbl_grk_document')->insert($data_file);
            }

            $dokumenQc = $request->dokumenQc ?? null;
            if (!empty($dokumenQc) && !empty($savedId)) {
                $filename = null;
                $ext = null;

                if ($request->hasFile('dokumenQc.file')) {
                    $file = $request->file('dokumenQc.file');
                    $nama_file = $file->getClientOriginalName();
                    $ext = explode('/', $file->getMimeType())[1];
                    $filename = time() . $nama_file;
                    $file->move($destinationPath, $filename);
                }

                $data_file = [
                    'grk_id' => $grkId,
                    'filename' => $filename,
                    'ext' => $ext,
                    'document_name' => 'dokumen_qc',
                    'keterangan' => @$dokumenQc['keterangan'],
                    'section' => 'ketersediaan',
                    'created_at' => date('Y-m-d H:i:s'),
                    'user_id' => Auth::user()->id
                ];
                DB::table('tbl_grk_document')->insert($data_file);
            }

            $dokumenProsedur = $request->dokumenProsedur ?? null;
            if (!empty($dokumenProsedur) && !empty($savedId)) {
                $filename = null;
                $ext = null;

                if ($request->hasFile('dokumenProsedur.file')) {
                    $file = $request->file('dokumenProsedur.file');
                    $nama_file = $file->getClientOriginalName();
                    $ext = explode('/', $file->getMimeType())[1];
                    $filename = time() . $nama_file;
                    $file->move($destinationPath, $filename);
                }

                $data_file = [
                    'grk_id' => $grkId,
                    'filename' => $filename,
                    'ext' => $ext,
                    'document_name' => 'dokumen_prosedur',
                    'keterangan' => @$dokumenProsedur['keterangan'],
                    'section' => 'ketersediaan',
                    'created_at' => date('Y-m-d H:i:s'),
                    'user_id' => Auth::user()->id
                ];
                DB::table('tbl_grk_document')->insert($data_file);
            }

            $dokumenTinjauan = $request->dokumenTinjauan ?? null;
            if (!empty($dokumenTinjauan) && !empty($savedId)) {
                $filename = null;
                $ext = null;

                if ($request->hasFile('dokumenTinjauan.file')) {
                    $file = $request->file('dokumenTinjauan.file');
                    $nama_file = $file->getClientOriginalName();
                    $ext = explode('/', $file->getMimeType())[1];
                    $filename = time() . $nama_file;
                    $file->move($destinationPath, $filename);
                }

                $data_file = [
                    'grk_id' => $grkId,
                    'filename' => $filename,
                    'ext' => $ext,
                    'document_name' => 'dokumen_tinjauan',
                    'keterangan' => @$dokumenTinjauan['keterangan'],
                    'section' => 'ketersediaan',
                    'created_at' => date('Y-m-d H:i:s'),
                    'user_id' => Auth::user()->id
                ];
                DB::table('tbl_grk_document')->insert($data_file);
            }

            $dokumenInstruksi = $request->dokumenInstruksi ?? null;
            if (!empty($dokumenInstruksi) && !empty($savedId)) {
                $filename = null;
                $ext = null;

                if ($request->hasFile('dokumenInstruksi.file')) {
                    $file = $request->file('dokumenInstruksi.file');
                    $nama_file = $file->getClientOriginalName();
                    $ext = explode('/', $file->getMimeType())[1];
                    $filename = time() . $nama_file;
                    $file->move($destinationPath, $filename);
                }

                $data_file = [
                    'grk_id' => $grkId,
                    'filename' => $filename,
                    'ext' => $ext,
                    'document_name' => 'dokumen_instruksi',
                    'keterangan' => @$dokumenInstruksi['keterangan'],
                    'section' => 'ketersediaan',
                    'created_at' => date('Y-m-d H:i:s'),
                    'user_id' => Auth::user()->id
                ];
                DB::table('tbl_grk_document')->insert($data_file);
            }

            $data_history = [];
            if ($savedId > 0) {
                $data_history = ['id_pengajuan' => $savedId, 'status' => 1, 'created_at' => date('Y-m-d H:i:s'), 'urutan' => 0];
                DB::table('tbl_history_pengajuan')->insert($data_history);
            }

            // //workflow inbox
            foreach ($approval as $a) {
                $data_inbox = [
                    'id_pengajuan' => $savedId,
                    'approval_by' => '',
                    'role' => $a->role_id,
                    'status' => $data_history['status'],
                    'urutan' => $data['next_urutan'],
                    'created_at' => Carbon::now()
                ];

                $inbox = DB::table('tbl_inbox')->insert($data_inbox);
            }

            DB::commit();
            return redirect('depan');
        } catch (\Throwable $th) {
            DB::rollBack();
            return $th->getMessage();
        }
    }

    public function indexValidasi()
    {
        $user = Auth::user();
        $user_id = $user->id;
        $level = Session::get('_LEVEL_NAME');
        $role_id = Session::get('_ROLEID');
        $akses = Session::get('_AKSES');

        $jns_uji = DB::table('tbl_jns_uji')
            ->whereNull('deleted_at')
            ->get();
        $satker = DB::table('tbl_satuankerja')
            ->whereNull('deleted_at')
            ->get();
        $type = DB::table('tbl_jenis_pelanggan')
            ->whereNull('deleted_at')
            ->get();
        $type_bayar = DB::table('tbl_type_bayar')
            ->where('kode', 05)
            ->whereNull('deleted_at')
            ->get();

        $select = ["tbl_kontrak.*", "tbl_satuankerja.nama_satker", "tbl_pelanggan.nama_pelanggan", "users.id", "users.email"];
        $kontrak = DB::table('tbl_kontrak')
            ->select($select)
            ->where('tbl_kontrak.id_satker', $satker[0]->id_satker)
            ->whereNull('tbl_kontrak.deleted_at')
            ->join("tbl_satuankerja", "tbl_satuankerja.id_satker", "tbl_kontrak.id_satker")
            ->join("users", "users.id", "tbl_kontrak.kd_lg")
            ->join("tbl_pelanggan", "tbl_pelanggan.emails", "users.email")
            ->get();

        if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan') {
            $pelanggan = DB::table('tbl_pelanggan')
                ->where('emails', $user->email)
                ->whereNull('deleted_at')
                ->first();

            return view('grk/validasi/validasi', [
                'jns_uji' => $jns_uji,
                'type' => $type,
                'type_bayar' => $type_bayar,
                'satker' => $satker,
                'pelanggan' => $pelanggan,
                'kontrak' => $kontrak
            ]);
        } elseif (substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan' || substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Admin Eksekutif') {
            $pelanggan = DB::table('tbl_pelanggan')
                ->leftJoin('users', 'users.email', 'tbl_pelanggan.emails')
                ->join('tbl_level', 'tbl_level.id', '=', 'users.level')
                ->whereRaw("SUBSTRING(nama_level,1,9) = 'Pelanggan'")
                ->where('users.status', 1)
                ->whereNull('tbl_pelanggan.deleted_at')
                ->whereNull('users.deleted_at')
                ->get();

            return view('grk/validasi/validasi', [
                'jns_uji' => $jns_uji,
                'type' => $type,
                'type_bayar' => $type_bayar,
                'satker' => $satker,
                'pelanggan' => $pelanggan,
                'kontrak' => $kontrak
            ]);
        } else {
            return abort(401);
        }
    }

    public function storeValidasi(Request $request)
    {
        $akses = Session::get('_AKSES');
        $user = Auth::user();
        $id_pelanggan = substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan' || substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Admin Eksekutif' ? $request->id_pelanggan ?? 0 : $user->id;

        $id_kontak = $request->kode_pelanggan ?? 0;
        $id_kontrak = $request->kontrak ?? 0;
        $kontak = !empty($request->kontak) ? ucwords($request->kontak) : '';
        $al_kontak = $request->al_kontak ?? 0;
        $tel_kontak = $request->tel_kontak ?? '';
        $email = $request->email ?? '';
        $perusahaan = !empty($request->perusahaan) ? ucwords($request->perusahaan) : '';
        $al_prs = $request->al_prs ?? '';
        $tel_prs = !empty($request->tel_prs) ? ucwords($request->tel_prs) : '';
        $tgl_pengujian = !empty($request->tgl_pengujian) ? $request->tgl_pengujian : '';
        $nama_barang = !empty($request->nama_barang) ? ucwords($request->nama_barang) : '';
        $merek_sample = !empty($request->merek_sample) ? ucwords($request->merek_sample) : '';
        $keterangan = $request->keterangan ?? '';
        $uraian = $request->uraian ?? '';
        $biaya_nama = $request->biaya_nama ?? '';
        $alamat_biaya = $request->alamat_biaya ?? '';
        $laporan_nama = $request->laporan_nama ?? '';
        $tos1 = !empty($request->tos1) ? 1 : 0;
        $bahasa = !empty($request->bahasa) ? (int) $request->bahasa : '';
        $sisa = !empty($request->sisa) ? (int) $request->sisa : '';
        $tos2 = !empty($request->tos2) ? 1 : 0;
        $kode_satker = $request->satker ?? '';
        $type_bayar = $request->type_bayar ?? '01';
        $type = $request->type ?? '';
        $acuan = $request->acuan ?? '';
        $qty_pengujian = $request->qty_pengujian ?? '';
        $periode = $request->periode ?? '';
        $tarif_baru = $request->tarif_baru ?? '';
        $jns_uji = $request->jns_uji ?? '';
        $val = explode('Þ', $jns_uji);
        $jns_uji = $val[0];
        $kode_uji = $val[1];

        $this->validate($request, [
            'userfile.*' => 'nullable|mimes:xls,jpeg,png,jpg,pdf|max:5000'
        ]);

        $select = [DB::raw('min(urutan) as urutan')];
        $_urutan = DB::table('tbl_approval')
            ->select($select)
            ->where('id_jns_uji', $jns_uji)
            ->where('id_satker', $kode_satker)
            ->orderBy('urutan', 'ASC')
            ->groupBy(['id_jns_uji'])
            ->first();

        $approval = DB::table('tbl_approval')
            ->where('id_jns_uji', $jns_uji)
            ->where('id_satker', $kode_satker)
            ->where('urutan', $_urutan->urutan)
            ->whereNull('deleted_at')
            ->get();

        $jml_approver = 1;
        $next_urutan = 1;
        $next_role = !empty($approval->role_id) ? (int) $approval->role_id : 0;
        $pelanggan = DB::table('tbl_pelanggan')
            ->select('tbl_pelanggan.*', 'users.id as user_id')
            ->leftJoin('users', 'users.email', 'tbl_pelanggan.emails')
            ->where('emails', $email)
            ->first();
        $id_kontak = $pelanggan->id_pelanggan ?? 0;

        $data = [
            'id_kontak_pengusul' => $id_kontak,
            'nama_kontak_pengusul' => $kontak,
            'alamat_kontak_pengusul' => $al_kontak,
            'hp_pengusul' => $tel_kontak,
            'email_pengusul' => $email,
            'company_pengusul' => $perusahaan,
            'alamat_company_pengusul' => $al_prs,
            'phone_company_pengusul' => $tel_prs,
            'tgl_pengujian' => $tgl_pengujian,
            'id_jenis_pengujian' => $jns_uji,
            'kode_uji' => $kode_uji,
            'id_satker' => $kode_satker,
            'sample_pengujian' => $nama_barang,
            'merek_sample' => $merek_sample,
            'sample_oleh' => 'Pelanggan',
            'ket_pengujian' => 'Verifikasi TKDN',
            'uraian_pengujian' => $uraian,
            'company_biaya' => $biaya_nama,
            'alamat_company_biaya' => $alamat_biaya,
            'company_laporan' => $laporan_nama,
            'pernyataan_perubahan' => $tos1,
            'bahasa' => $bahasa,
            'sisa_sample' => $sisa,
            'next_urutan' => $next_urutan,
            'next_role' => $next_role,
            'type' => $type,
            'acuan' => $acuan,
            'periode' => Carbon::parse($request->periode_start)->format('d-m-Y'),
            'qty_pengujian' => $qty_pengujian,
            'type_bayar' => $type_bayar,
            'jml_approver' => $jml_approver,
            'created_at' => Carbon::now(),
            'created_by' => $pelanggan->user_id,
            'created_pic' => $user->id,
            "id_kontrak" => $id_kontrak,
            "tarif_baru" => $tarif_baru,
            'status' => 1
        ];

        $savedId = 0;
        try {
            DB::beginTransaction();
            $savedId = DB::table('tbl_uji_kalibrasi')->insertGetId($data);

            $grkId = DB::table('tbl_grk')->insertGetId([
                'tbl_uji_kalibrasi_id' => $savedId,
                'submission_type' => $request->submission_type,
                'nama_pemilik' => $request->nama_pemilik,
                'nama_pj' => $request->nama_pj,
                'nama_pimpinan' => $request->nama_pimpinan,
                'jumlah_fasilitas' => $request->jumlah_fasilitas,
                'kriteria' => $request->kriteria == 'lainnya' ? $request->kriteria_lainnya : $request->kriteria,
                'periode' => Carbon::parse($request->periode_start)->format('d-m-Y') . ' - ' . Carbon::parse($request->periode_end)->format('d-m-Y'),
                'jumlah_karyawan' => $request->jumlah_karyawan,
                'deskripsi_aktivitas' => $request->deskripsi_aktivitas ?? null,
                'bt_organisasi' => $request->bt_organisasi ?? null,
                'bt_pelaporan' => isset($request->bt_pelaporan) ? implode(', ', $request->bt_pelaporan) : null,
                'bt_jns_invetarisasi' => isset($request->bt_jns_invetarisasi) ? implode(', ', $request->bt_jns_invetarisasi) : null,
                'bt_jns_emisi' => isset($request->bt_jns_emisi) ? implode(', ', $request->bt_jns_emisi) : null,
                'metodologi_pengumpulan_data' => $request->metodologi_pengumpulan_data,
                'tingkat_transfer_data' => $request->tingkat_transfer_data,
                'tingkat_jaminan' => $request->tingkat_jaminan,
                'konsultan_nama' => $request->konsultan_nama ?? null,
                'konsultan_institusi' => $request->konsultan_institusi ?? null,
                'pihak_eksternal' => $request->pihak_eksternal ?? null,
                'materialitas' => !empty($request->materialitas) ? $request->materialitas : (!empty($request->materialitas_lain) ? $request->materialitas_lain : null),
                'jumlah_emisi_serapan' => $request->jumlah_emisi_serapan ?? null,
                'jumlah_emisi_serapan_baseline' => $request->jumlah_emisi_serapan_baseline ?? null,
                'sumber_grk' => $request->sumber_grk ?? null,
                'tanggal_pengajuan' => Carbon::now(),
                'created_at' => Carbon::now(),
            ]);

            // $destinationPath = 'public/files';
            $destinationPath = 'files';
            $dokumenOrganisasi = $request->dokumenOrganisasi ?? null;
            if (!empty($dokumenOrganisasi) && !empty($savedId)) {
                $filename = null;
                $ext = null;
                if ($request->hasFile('dokumenOrganisasi.file')) {
                    $file = $request->file('dokumenOrganisasi.file');
                    $nama_file = $file->getClientOriginalName();
                    $ext = explode('/', $file->getMimeType())[1];
                    $filename = time() . $nama_file;
                    $file->move($destinationPath, $filename);
                }

                $data_file = [
                    'grk_id' => $grkId,
                    'filename' => $filename,
                    'ext' => $ext,
                    'document_name' => 'dokumen_organisasi',
                    'keterangan' => @$dokumenOrganisasi['keterangan'],
                    'section' => 'ketersediaan',
                    'created_at' => date('Y-m-d H:i:s'),
                    'user_id' => Auth::user()->id
                ];
                DB::table('tbl_grk_document')->insert($data_file);
            }

            $dokumenProbis = $request->dokumenProbis ?? null;
            if (!empty($dokumenProbis) && !empty($savedId)) {
                $filename = null;
                $ext = null;

                if ($request->hasFile('dokumenProbis.file')) {
                    $file = $request->file('dokumenProbis.file');
                    $nama_file = $file->getClientOriginalName();
                    $ext = explode('/', $file->getMimeType())[1];
                    $filename = time() . $nama_file;
                    $file->move($destinationPath, $filename);
                }

                $data_file = [
                    'grk_id' => $grkId,
                    'filename' => $filename,
                    'ext' => $ext,
                    'document_name' => 'dokumen_probis',
                    'keterangan' => @$dokumenProbis['keterangan'],
                    'section' => 'ketersediaan',
                    'created_at' => date('Y-m-d H:i:s'),
                    'user_id' => Auth::user()->id
                ];
                DB::table('tbl_grk_document')->insert($data_file);
            }

            $dokumenQc = $request->dokumenQc ?? null;
            if (!empty($dokumenQc) && !empty($savedId)) {
                $filename = null;
                $ext = null;

                if ($request->hasFile('dokumenQc.file')) {
                    $file = $request->file('dokumenQc.file');
                    $nama_file = $file->getClientOriginalName();
                    $ext = explode('/', $file->getMimeType())[1];
                    $filename = time() . $nama_file;
                    $file->move($destinationPath, $filename);
                }

                $data_file = [
                    'grk_id' => $grkId,
                    'filename' => $filename,
                    'ext' => $ext,
                    'document_name' => 'dokumen_qc',
                    'keterangan' => @$dokumenQc['keterangan'],
                    'section' => 'ketersediaan',
                    'created_at' => date('Y-m-d H:i:s'),
                    'user_id' => Auth::user()->id
                ];
                DB::table('tbl_grk_document')->insert($data_file);
            }

            $dokumenProsedur = $request->dokumenProsedur ?? null;
            if (!empty($dokumenProsedur) && !empty($savedId)) {
                $filename = null;
                $ext = null;

                if ($request->hasFile('dokumenProsedur.file')) {
                    $file = $request->file('dokumenProsedur.file');
                    $nama_file = $file->getClientOriginalName();
                    $ext = explode('/', $file->getMimeType())[1];
                    $filename = time() . $nama_file;
                    $file->move($destinationPath, $filename);
                }

                $data_file = [
                    'grk_id' => $grkId,
                    'filename' => $filename,
                    'ext' => $ext,
                    'document_name' => 'dokumen_prosedur',
                    'keterangan' => @$dokumenProsedur['keterangan'],
                    'section' => 'ketersediaan',
                    'created_at' => date('Y-m-d H:i:s'),
                    'user_id' => Auth::user()->id
                ];
                DB::table('tbl_grk_document')->insert($data_file);
            }

            $dokumenTinjauan = $request->dokumenTinjauan ?? null;
            if (!empty($dokumenTinjauan) && !empty($savedId)) {
                $filename = null;
                $ext = null;

                if ($request->hasFile('dokumenTinjauan.file')) {
                    $file = $request->file('dokumenTinjauan.file');
                    $nama_file = $file->getClientOriginalName();
                    $ext = explode('/', $file->getMimeType())[1];
                    $filename = time() . $nama_file;
                    $file->move($destinationPath, $filename);
                }

                $data_file = [
                    'grk_id' => $grkId,
                    'filename' => $filename,
                    'ext' => $ext,
                    'document_name' => 'dokumen_tinjauan',
                    'keterangan' => @$dokumenTinjauan['keterangan'],
                    'section' => 'ketersediaan',
                    'created_at' => date('Y-m-d H:i:s'),
                    'user_id' => Auth::user()->id
                ];
                DB::table('tbl_grk_document')->insert($data_file);
            }

            $dokumenInstruksi = $request->dokumenInstruksi ?? null;
            if (!empty($dokumenInstruksi) && !empty($savedId)) {
                $filename = null;
                $ext = null;

                if ($request->hasFile('dokumenInstruksi.file')) {
                    $file = $request->file('dokumenInstruksi.file');
                    $nama_file = $file->getClientOriginalName();
                    $ext = explode('/', $file->getMimeType())[1];
                    $filename = time() . $nama_file;
                    $file->move($destinationPath, $filename);
                }

                $data_file = [
                    'grk_id' => $grkId,
                    'filename' => $filename,
                    'ext' => $ext,
                    'document_name' => 'dokumen_instruksi',
                    'keterangan' => @$dokumenInstruksi['keterangan'],
                    'section' => 'ketersediaan',
                    'created_at' => date('Y-m-d H:i:s'),
                    'user_id' => Auth::user()->id
                ];
                DB::table('tbl_grk_document')->insert($data_file);
            }

            $data_history = [];
            if ($savedId > 0) {
                $data_history = ['id_pengajuan' => $savedId, 'status' => 1, 'created_at' => date('Y-m-d H:i:s'), 'urutan' => 0];
                DB::table('tbl_history_pengajuan')->insert($data_history);
            }

            // //workflow inbox
            foreach ($approval as $a) {
                $data_inbox = [
                    'id_pengajuan' => $savedId,
                    'approval_by' => '',
                    'role' => $a->role_id,
                    'status' => $data_history['status'],
                    'urutan' => $data['next_urutan'],
                    'created_at' => Carbon::now()
                ];

                $inbox = DB::table('tbl_inbox')->insert($data_inbox);
            }

            DB::commit();
            return redirect('depan');
        } catch (\Throwable $th) {
            DB::rollBack();
            return $th->getMessage();
        }
    }

    public function uploadSPKSPH(Request $request, $id)
    {
        try {
            // $destinationPath = 'public/files';
            $destinationPath = 'files';

            $dokumenSPH = $request->dokumenSPH;
            if (!empty($dokumenSPH)) {
                $sph_dodcument = DB::table('tbl_grk_document')
                    ->select('id', 'filename')
                    ->where('grk_id', $id)
                    ->where('document_name', 'dokumen_sph')
                    ->first();

                if (!empty($sph_dodcument) && file_exists(public_path('files/' . $sph_dodcument->filename))) {
                    unlink(public_path('files/' . $sph_dodcument->filename));
                }

                $file = $request->file('dokumenSPH');
                $nama_file = $file->getClientOriginalName();
                $ext = explode('/', $file->getMimeType())[1];
                $filename = time() . $nama_file;
                $file->move($destinationPath, $filename);
                $data_file = [
                    'grk_id' => $id,
                    'filename' => $filename,
                    'ext' => $ext,
                    'section' => 'dokumen_sph_spk',
                    'document_name' => 'dokumen_sph',
                    'created_at' => date('Y-m-d H:i:s'),
                    'user_id' => Auth::user()->id
                ];

                DB::table('tbl_grk_document')
                    ->updateOrInsert(
                        [
                            'grk_id' => $id,
                            'section' => 'dokumen_sph_spk',
                            'document_name' => 'dokumen_sph'
                        ],
                        $data_file
                    );
            }

            $dokumenSPK = $request->dokumenSPK;
            if (!empty($dokumenSPK)) {
                $spk_document = DB::table('tbl_grk_document')
                    ->select('id', 'filename')
                    ->where('grk_id', $id)
                    ->where('document_name', 'dokumen_spk')
                    ->first();

                if (!empty($spk_document) && file_exists(public_path('files/' . $spk_document->filename))) {
                    unlink(public_path('files/' . $spk_document->filename));
                }
                $file = $request->file('dokumenSPK');
                $nama_file = $file->getClientOriginalName();
                $ext = explode('/', $file->getMimeType())[1];
                $filename = time() . $nama_file;
                $file->move($destinationPath, $filename);
                $data_file = [
                    'grk_id' => $id,
                    'filename' => $filename,
                    'ext' => $ext,
                    'section' => 'dokumen_sph_spk',
                    'document_name' => 'dokumen_spk',
                    'created_at' => date('Y-m-d H:i:s'),
                    'user_id' => Auth::user()->id
                ];
                DB::table('tbl_grk_document')
                    ->updateOrInsert(
                        [
                            'grk_id' => $id,
                            'section' => 'dokumen_sph_spk',
                            'document_name' => 'dokumen_spk'
                        ],
                        $data_file
                    );
            }

            return response()->json(['message' => 'Upload SPH & SPK berhasil']);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Upload SPH & SPK gagal'], 500);
        }
    }

    public function updateUrutan(Request $request, $id)
    {
        $pengujian = DB::table('tbl_uji_kalibrasi')
            ->where('id_pengajuan', $id)
            ->first();

        $nextApproval = DB::table('tbl_approval')
            ->where('id_jns_uji', $pengujian->id_jenis_pengujian)
            ->where('urutan', $request->urutan + 1)
            ->first();

        try {
            DB::beginTransaction();
            DB::table('tbl_inbox')
                ->where('id_pengajuan', $id)
                ->where('urutan', $request->urutan)
                ->update(['status' => 3, 'approval_by' => Auth::user()->id]);

            DB::table('tbl_uji_kalibrasi')
                ->where('id_pengajuan', $id)
                ->update(['next_urutan' => $request->urutan + 1]);

            DB::table('tbl_inbox')
                ->insert([
                    'id_pengajuan' => $id,
                    'urutan' => $request->urutan + 1,
                    'approval_by' => 0,
                    'status' => 1,
                    'role' => $nextApproval->role_id
                ]);

            DB::commit();
            return response()->json(['message' => 'Update Urutan berhasil']);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => 'Update Urutan gagal'], 500);
        }
    }

    public function insertVerificator(Request $request, $id)
    {
        try {
            DB::beginTransaction();
            $lead = explode('Þ', $request->ketuaVV);
            $members = $request->anggotaVV ?? [];
            $id_pengajuan = $request->id_pengajuan;

            $body = [];
            for ($i = 0; $i < count($members); $i++) {
                $member = explode('Þ', $members[$i]);
                $body[] = [
                    'pengajuan_id' => $id_pengajuan,
                    'grk_id' => $id,
                    'user_id' => $member[0],
                    'role' => 'anggota',
                    'created_at' => Carbon::now()
                ];
            }

            $body[] = [
                'pengajuan_id' => $id_pengajuan,
                'grk_id' => $id,
                'user_id' => $lead[0],
                'role' => 'ketua',
                'created_at' => Carbon::now()
            ];

            DB::table('tbl_grk_vv')
                ->insert($body);
            DB::commit();
            return response()->json(['message' => 'Insert Verifikator/Validator berhasil']);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => 'Insert Verifikator/Validator gagal'], 500);
        }
    }

    public function updateApproval(Request $request, $id)
    {
        try {
            DB::table('tbl_grk_vv')
                ->where('grk_id', $id)
                ->where('user_id', Auth::user()->id)
                ->update([
                    'is_approve' => $request->is_approve
                ]);

            return response()->json(['message' => 'Update Approval berhasil']);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => 'Update Approval gagal'], 500);
        }
    }

    public function generateSuratTugas(Request $request, $id)
    {
        $grk = DB::table('tbl_grk')
            ->select(
                'tbl_grk.*',
                'tbl_uji_kalibrasi.no_berita_acara as no_order',
                'tbl_jns_uji.jns_pengujian as jns_uji',
                'tbl_pelanggan.alamat',
                'tbl_kabupaten.nama_kabupaten as nama_kabupaten',
                'tbl_satuankerja.alamat as alamat_satker',
                DB::raw('CURDATE() as tanggal_generate'),
                'kabupaten_satker.nama_kabupaten as nama_kabupaten_satker'
            )
            ->leftJoin('tbl_uji_kalibrasi', 'tbl_uji_kalibrasi.id_pengajuan', 'tbl_grk.tbl_uji_kalibrasi_id')
            ->leftJoin('tbl_approval', function ($join) {
                $join->on('tbl_approval.id_jns_uji', 'tbl_uji_kalibrasi.id_jenis_pengujian')
                    ->on('tbl_approval.id_satker', 'tbl_uji_kalibrasi.id_satker')
                    ->on('tbl_approval.urutan', 'tbl_uji_kalibrasi.next_urutan');
            })
            ->leftJoin('tbl_jns_uji', 'tbl_jns_uji.id_pengujian', 'tbl_uji_kalibrasi.id_jenis_pengujian')
            ->leftJoin('tbl_pelanggan', 'tbl_pelanggan.emails', 'tbl_uji_kalibrasi.email_pengusul')
            ->leftJoin('tbl_kabupaten', 'tbl_kabupaten.id', 'tbl_pelanggan.id_kabupaten')
            ->leftJoin('tbl_satuankerja', 'tbl_satuankerja.id_satker', 'tbl_uji_kalibrasi.id_satker')
            ->leftJoin('tbl_kabupaten as kabupaten_satker', 'kabupaten_satker.id', 'tbl_satuankerja.id_kabupaten')
            ->where('tbl_grk.id', $id)
            ->first();

        $grk->tanggal_generate = Carbon::now()->locale('id')->format('d/m/Y');
        $grk->tanggal = $request->tanggal;
        $datetgl = Carbon::createFromFormat('d/m/Y', $grk->tanggal)->locale('id')->format('Y-m-d');
        $grk->hari = Carbon::parse($datetgl)->locale('id')->dayName;
        $grk->tanggal = Carbon::parse($datetgl)->locale('id')->day . ' ' . Carbon::parse($datetgl)->locale('id')->monthName . ' ' . Carbon::parse($datetgl)->locale('id')->year;
        $grk->tempat = $grk->nama_kabupaten ?? $grk->alamat;
        $grk->no_order = $request->nomor_surat;
        if (!empty($grk->nama_kabupaten_satker)) {
            $grk->alamat_satker = $grk->nama_kabupaten_satker;
        }

        $role_map = [
            'ketua' => 'Ketua',
            'anggota' => 'Anggota Tim',
            'witness' => 'Witness',
            'observer' => 'Observer',
            'tenaga ahli' => 'Tenaga Ahli'
        ];
        $grk_team = DB::table('tbl_grk_vv')
            ->select('users.name as nama', 'tbl_grk_vv.role as jabatan', 'tbl_grk_vv.name as witness_name')
            ->leftJoin('users', 'users.id', 'tbl_grk_vv.user_id')
            ->where('grk_id', $id)
            ->where('is_approve', 'approve')
            ->orderBy('role', 'DESC')
            ->get()
            ->sortBy(function ($item) {
                return !in_array($item->jabatan, ['ketua', 'anggota']);
            })
            ->map(function ($item) use ($role_map) {
                $item->jabatan = $role_map[$item->jabatan];
                return $item;
            });

        $no = 1;
        foreach ($grk_team as &$value) {
            $value->no = $no++;
        }

        $documentSuratTugas = DB::table('tbl_grk_document')
            ->where('grk_id', $id)
            ->where('section', 'surat_tugas')
            ->where('document_name', 'surat_tugas')
            ->first();

        if (!empty($documentSuratTugas)) {
            if (file_exists(public_path('files/' . $documentSuratTugas->filename))) {
                unlink(public_path('files/' . $documentSuratTugas->filename));
            }
        }

        $filename = strtotime(Carbon::now()) . '_' . '_Surat Tugas_' . $grk->jns_uji . '.pdf';
        $pdf = PDF::loadView('grk/template/surat-tugas', compact('grk', 'grk_team'));
        $pdf->save(public_path('files/' . $filename));

        // save file to database
        try {
            DB::beginTransaction();
            DB::table('tbl_grk_document')
                ->updateOrInsert(
                    [
                        'grk_id' => $id,
                        'section' => 'surat_tugas',
                        'document_name' => 'surat_tugas'
                    ],
                    [
                        'grk_id' => $id,
                        'filename' => $filename,
                        'ext' => 'pdf',
                        'document_name' => 'surat_tugas',
                        'section' => 'surat_tugas',
                        'created_at' => date('Y-m-d H:i:s'),
                        'user_id' => Auth::user()->id
                    ]
                );

            DB::table('tbl_grk')
                ->where('id', $id)
                ->update([
                    'start_date_deskreview' => Carbon::createFromFormat('d/m/Y', $request->tanggal_mulai_mandays)->format('Y-m-d'),
                    'end_date_deskreview' => Carbon::createFromFormat('d/m/Y', $request->tanggal_selesai_mandays)->format('Y-m-d'),
                    'start_date_revision' => Carbon::createFromFormat('d/m/Y', $request->tgl_mulai_perbaikan)->format('Y-m-d'),
                    'end_date_revision' => Carbon::createFromFormat('d/m/Y', $request->tgl_selesai_perbaikan)->format('Y-m-d')
                ]);

            DB::commit();
            return response()->json(['message' => 'Generate Surat Tugas berhasil']);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => 'Generate Surat Tugas gagal'], 500);
        }
    }

    public function uploadReqPerbaikan(Request $request, $id)
    {
        $pengajuan = DB::table('tbl_uji_kalibrasi')
            ->leftJoin('tbl_grk', 'tbl_grk.tbl_uji_kalibrasi_id', 'tbl_uji_kalibrasi.id_pengajuan')
            ->where('tbl_grk.id', $id)
            ->first();
        try {
            // $destinationPath = 'public/files';
            $destinationPath = 'files';
            $dataFile = [];

            $upload = $request->upload;
            foreach ($upload as $key => $value) {
                if ($request->hasFile('upload.' . $key . '.file')) {
                    $file = $request->file('upload.' . $key . '.file');
                    $ext = explode('/', $file->getMimeType())[1];
                    $filename = time() . 'GRK' . $value['filename'] . '.' . $ext;
                    $file->move($destinationPath, $filename);
                    $dataFile[] = [
                        'grk_id' => $id,
                        'filename' => $filename,
                        'ext' => $ext,
                        'section' => 'dokumen_request_perbaikan',
                        'document_name' => $value['filename'],
                        'keterangan' => $value['keterangan'],
                        'created_at' => date('Y-m-d H:i:s'),
                        'user_id' => Auth::user()->id
                    ];
                }
            }

            DB::beginTransaction();
            if (!empty($request->tgl_mulai_mandays)) {
                DB::table('tbl_grk')
                    ->where('id', $id)
                    ->update([
                        'start_date_revision' => Carbon::createFromFormat('d/m/Y', $request->tgl_mulai_mandays)->format('Y-m-d'),
                        'end_date_revision' => Carbon::createFromFormat('d/m/Y', $request->tgl_selesai_mandays)->format('Y-m-d'),
                    ]);
            }

            DB::table('tbl_grk_document')
                ->insert($dataFile);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
        }

        return redirect('grk/view/' . $pengajuan->id_pengajuan);
    }

    public function uploadPerbaikanUser(Request $request, $id)
    {
        $pengajuan = DB::table('tbl_uji_kalibrasi')
            ->leftJoin('tbl_grk', 'tbl_grk.tbl_uji_kalibrasi_id', 'tbl_uji_kalibrasi.id_pengajuan')
            ->where('tbl_grk.id', $id)
            ->first();
        try {
            // $destinationPath = 'public/files';
            $destinationPath = 'files';
            $dataFile = [];

            $upload = $request->upload;
            foreach ($upload as $key => $value) {
                if ($request->hasFile('upload.' . $key . '.file')) {
                    $file = $request->file('upload.' . $key . '.file');
                    $ext = explode('/', $file->getMimeType())[1];
                    $filename = time() . 'GRK_perbaikan_user' . $value['filename'] . '.' . $ext;;
                    $file->move($destinationPath, $filename);
                    $dataFile[] = [
                        'grk_id' => $id,
                        'filename' => $filename,
                        'ext' => $ext,
                        'section' => 'dokumen_perbaikan',
                        'document_name' => $value['filename'],
                        'keterangan' => $value['keterangan'],
                        'created_at' => date('Y-m-d H:i:s'),
                        'user_id' => Auth::user()->id
                    ];
                }
            }

            DB::beginTransaction();
            if (!empty($request->tgl_mulai_mandays)) {
                DB::table('tbl_grk')
                    ->where('id', $id)
                    ->update([
                        'start_date_revision' => Carbon::createFromFormat('d/m/Y', $request->tgl_mulai_mandays)->format('Y-m-d'),
                        'end_date_revision' => Carbon::createFromFormat('d/m/Y', $request->tgl_selesai_mandays)->format('Y-m-d'),
                    ]);
            }

            DB::table('tbl_grk_document')
                ->insert($dataFile);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
        }

        return redirect('grk/view/' . $pengajuan->id_pengajuan);
    }

    public function insertVerifikator(Request $request, $id)
    {
        $grk = DB::table('tbl_grk')->where('id', $id)->first();
        try {
            DB::beginTransaction();

            DB::table('tbl_grk_vv')
                ->insert([
                    'pengajuan_id' => $grk->tbl_uji_kalibrasi_id,
                    'grk_id' => $id,
                    'user_id' => $request->peninjau,
                    'role' => 'anggota',
                    'created_at' => Carbon::now()
                ]);
            DB::commit();
            return response()->json(['message' => 'Insert Verifikator berhasil']);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => 'Insert Verifikator gagal'], 500);
        }
    }

    public function setKetuaVerifikator($id)
    {
        $pengajuan = DB::table('tbl_grk_vv')->where('id', $id)->first();
        try {
            DB::beginTransaction();

            DB::table('tbl_grk_vv')
                ->where('id', $id)
                ->update([
                    'role' => 'ketua'
                ]);

            DB::table('tbl_grk_vv')
                ->where('id', '!=',  $id)
                ->where('grk_id', $pengajuan->grk_id)
                ->where(function ($query) {
                    $query->where('role', 'anggota')
                        ->orWhere('role', 'ketua');
                })
                ->update([
                    'role' => 'anggota'
                ]);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
        }
        return redirect('grk/view/' . $pengajuan->pengajuan_id);
    }

    public function insertPeninjau(Request $request, $id)
    {
        $grk = DB::table('tbl_grk')->where('id', $id)->first();
        try {
            DB::beginTransaction();

            DB::table('tbl_grk_vv')
                ->insert([
                    'pengajuan_id' => $grk->tbl_uji_kalibrasi_id,
                    'grk_id' => $id,
                    'user_id' => $request->peninjau,
                    'role' => 'peninjau',
                    'created_at' => Carbon::now()
                ]);
            DB::commit();
            return response()->json(['message' => 'Insert Peninjau berhasil']);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => 'Insert Peninjau gagal'], 500);
        }
    }

    public function removePeninjau($id)
    {
        $pengajuan = DB::table('tbl_grk_vv')->where('id', $id)->first();
        try {
            DB::beginTransaction();

            DB::table('tbl_grk_vv')
                ->where('id', $id)
                ->delete();
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
        }
        return redirect('grk/view/' . $pengajuan->pengajuan_id);
    }

    public function setKetuaPeninjau($id)
    {
        $pengajuan = DB::table('tbl_grk_vv')->where('id', $id)->first();
        try {
            DB::beginTransaction();

            DB::table('tbl_grk_vv')
                ->where('id', $id)
                ->update([
                    'role' => 'ketua peninjau'
                ]);

            DB::table('tbl_grk_vv')
                ->where('id', '!=',  $id)
                ->where('grk_id', $pengajuan->grk_id)
                ->where(function ($query) {
                    $query->where('role', 'peninjau')
                        ->orWhere('role', 'ketua peninjau');
                })
                ->update([
                    'role' => 'peninjau'
                ]);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
        }
        return redirect('grk/view/' . $pengajuan->pengajuan_id);
    }

    public function generateSuratPeninjau(Request $request, $id)
    {
        $grk = DB::table('tbl_grk')
            ->select(
                'tbl_grk.*',
                'tbl_uji_kalibrasi.no_berita_acara as no_order',
                'tbl_jns_uji.jns_pengujian as jns_uji',
                'tbl_pelanggan.nama_pelanggan as nama_perusahaan',
                'tbl_pelanggan.alamat',
                'tbl_kabupaten.nama_kabupaten as nama_kabupaten',
                'tbl_satuankerja.alamat as alamat_satker',
                DB::raw('CURDATE() as tanggal_generate'),
                'kabupaten_satker.nama_kabupaten as nama_kabupaten_satker'
            )
            ->leftJoin('tbl_uji_kalibrasi', 'tbl_uji_kalibrasi.id_pengajuan', 'tbl_grk.tbl_uji_kalibrasi_id')
            ->leftJoin('tbl_approval', function ($join) {
                $join->on('tbl_approval.id_jns_uji', 'tbl_uji_kalibrasi.id_jenis_pengujian')
                    ->on('tbl_approval.id_satker', 'tbl_uji_kalibrasi.id_satker')
                    ->on('tbl_approval.urutan', 'tbl_uji_kalibrasi.next_urutan');
            })
            ->leftJoin('tbl_jns_uji', 'tbl_jns_uji.id_pengujian', 'tbl_uji_kalibrasi.id_jenis_pengujian')
            ->leftJoin('tbl_pelanggan', 'tbl_pelanggan.emails', 'tbl_uji_kalibrasi.email_pengusul')
            ->leftJoin('tbl_satuankerja', 'tbl_satuankerja.id_satker', 'tbl_uji_kalibrasi.id_satker')
            ->leftJoin('tbl_kabupaten', 'tbl_kabupaten.id', 'tbl_pelanggan.id_kabupaten')
            ->leftJoin('tbl_kabupaten as kabupaten_satker', 'kabupaten_satker.id', 'tbl_satuankerja.id_kabupaten')
            ->where('tbl_grk.id', $id)
            ->first();

        $grk->tanggal_generate = $this->fomartDateHuman(Carbon::now()->format('d/m/Y'));
        $grk->tanggal_mulai = $this->fomartDateHuman($request->tanggal_mulai);
        $grk->tanggal_selesai = $this->fomartDateHuman($request->tanggal_selesai);
        $grk->no_order = $request->nomor_surat;
        if (!empty($grk->nama_kabupaten_satker)) {
            $grk->alamat_satker = $grk->nama_kabupaten_satker;
        }

        $grk->manajer_lembaga = Auth::user()->name;

        $peninjaus = DB::table('tbl_grk_vv')
            ->select('tbl_grk_vv.*', 'users.name')
            ->leftJoin('users', 'tbl_grk_vv.user_id', '=', 'users.id')
            ->where('grk_id', $grk->id)
            ->where(function ($query) {
                $query->where('tbl_grk_vv.role', 'peninjau')
                    ->orWhere('tbl_grk_vv.role', 'ketua peninjau');
            })
            ->orderBy('tbl_grk_vv.role', 'asc')
            ->get()
            ->map(function ($item) {
                $item->jabatan = Str::title($item->jabatan);
                return $item;
            });;

        $no = 1;
        foreach ($peninjaus as &$value) {
            $value->no = $no++;
        }

        $ketua_peninjau = $peninjaus->where('role', 'ketua peninjau')->first()->name;

        $filename = strtotime(Carbon::now()) . '_Surat Tugas Tinjauan Mandiri_' . $grk->jns_uji . '.pdf';
        $pdf = PDF::loadView('grk/template/surat-tugas-tinjauan-mandiri', compact('grk', 'peninjaus', 'ketua_peninjau'));
        $pdf->save(public_path('files/' . $filename));

        $documentPeninjauExsisting = DB::table('tbl_grk_document')->where('grk_id', $id)
            ->where('section', 'surat_tugas_peninjau')
            ->where('document_name', 'surat_tugas_peninjau')
            ->first();

        if (!empty($documentPeninjauExsisting)) {
            if (file_exists(public_path('files/' . $documentPeninjauExsisting->filename))) {
                unlink(public_path('files/' . $documentPeninjauExsisting->filename));
            }
        }

        // save file to database
        try {
            DB::beginTransaction();
            DB::table('tbl_grk_document')
                ->updateOrInsert(
                    [
                        'grk_id' => $id,
                        'section' => 'surat_tugas_peninjau',
                        'document_name' => 'surat_tugas_peninjau'
                    ],
                    [
                        'grk_id' => $id,
                        'filename' => $filename,
                        'ext' => 'pdf',
                        'document_name' => 'surat_tugas_peninjau',
                        'section' => 'surat_tugas_peninjau',
                        'created_at' => date('Y-m-d H:i:s'),
                        'user_id' => Auth::user()->id
                    ]
                );

            DB::commit();
            return response()->json(['message' => 'Generate Surat Tugas Peninjau berhasil']);
        } catch (\Throwable $th) {
            DB::rollBack();
            if (file_exists(public_path('files/' . $filename))) {
                unlink(public_path('files/' . $filename));
            }
            return response()->json(['message' => 'Generate Surat Tugas Peninjau gagal'], 500);
        }
    }

    public function uploadTinjauanMandiriDokumen(Request $request, $id)
    {
        $pengajuan = DB::table('tbl_uji_kalibrasi')
            ->leftJoin('tbl_grk', 'tbl_grk.tbl_uji_kalibrasi_id', 'tbl_uji_kalibrasi.id_pengajuan')
            ->where('tbl_grk.id', $id)
            ->first();
        try {
            // $destinationPath = 'public/files';
            $destinationPath = 'files';
            $dataFile = [];

            $upload = $request->upload;
            foreach ($upload as $key => $value) {
                if ($request->hasFile('upload.' . $key . '.file')) {
                    $file = $request->file('upload.' . $key . '.file');
                    $ext = explode('/', $file->getMimeType())[1];
                    $filename = time() . 'GRK' . $value['filename'] . '.' . $ext;
                    $file->move($destinationPath, $filename);
                    $dataFile[] = [
                        'grk_id' => $id,
                        'filename' => $filename,
                        'ext' => $ext,
                        'section' => 'dokumen_tinjauan_mandiri',
                        'document_name' => $value['filename'],
                        'keterangan' => $value['keterangan'],
                        'created_at' => date('Y-m-d H:i:s'),
                        'user_id' => Auth::user()->id
                    ];
                }
            }

            DB::beginTransaction();

            DB::table('tbl_grk_document')
                ->insert($dataFile);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
        }

        return redirect('grk/view/' . $pengajuan->id_pengajuan);
    }

    public function removeDocument($id)
    {
        $document = DB::table('tbl_grk_document')->where('id', $id)->first();
        $grk = DB::table('tbl_grk')->where('id', $document->grk_id)->first();
        try {
            DB::beginTransaction();
            if (file_exists(public_path('files/' . $document->filename))) {
                unlink(public_path('files/' . $document->filename));
            }

            DB::table('tbl_grk_document')
                ->where('id', $id)
                ->delete();
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
        }
        return redirect('grk/view/' . $grk->tbl_uji_kalibrasi_id);
    }

    public function generateBaPeninjau(Request $request, $id)
    {
        $grk = DB::table('tbl_grk')
            ->select(
                'tbl_grk.*',
                'tbl_uji_kalibrasi.no_berita_acara as no_order',
                'tbl_jns_uji.jns_pengujian as jns_uji',
                'tbl_pelanggan.nama_pelanggan',
                'tbl_pelanggan.alamat',
                'tbl_kabupaten.nama_kabupaten as nama_kabupaten',
                'tbl_satuankerja.alamat as alamat_satker',
                DB::raw('CURDATE() as tanggal_generate'),
                'kabupaten_satker.nama_kabupaten as nama_kabupaten_satker'
            )
            ->leftJoin('tbl_uji_kalibrasi', 'tbl_uji_kalibrasi.id_pengajuan', 'tbl_grk.tbl_uji_kalibrasi_id')
            ->leftJoin('tbl_approval', function ($join) {
                $join->on('tbl_approval.id_jns_uji', 'tbl_uji_kalibrasi.id_jenis_pengujian')
                    ->on('tbl_approval.id_satker', 'tbl_uji_kalibrasi.id_satker')
                    ->on('tbl_approval.urutan', 'tbl_uji_kalibrasi.next_urutan');
            })
            ->leftJoin('tbl_jns_uji', 'tbl_jns_uji.id_pengujian', 'tbl_uji_kalibrasi.id_jenis_pengujian')
            ->leftJoin('tbl_pelanggan', 'tbl_pelanggan.emails', 'tbl_uji_kalibrasi.email_pengusul')
            ->leftJoin('tbl_satuankerja', 'tbl_satuankerja.id_satker', 'tbl_uji_kalibrasi.id_satker')
            ->leftJoin('tbl_kabupaten', 'tbl_kabupaten.id', 'tbl_pelanggan.id_kabupaten')
            ->leftJoin('tbl_kabupaten as kabupaten_satker', 'kabupaten_satker.id', 'tbl_satuankerja.id_kabupaten')
            ->where('tbl_grk.id', $id)
            ->first();

        $grk->nama_perusahaan = $grk->nama_pelanggan;
        $grk->no_order = $request->nomor_surat;
        $grk->tanggal_generate = Carbon::now()->locale('id')->format('d/m/Y');
        $grk->menerbitkan_ba = $request->menerbitkan_ba;
        $grk->ba_deskripsi = $request->ba_deskripsi;
        $grk->tanggal = $request->tanggal;
        $datetgl = Carbon::createFromFormat('d/m/Y', $grk->tanggal)->locale('id')->format('Y-m-d');
        $grk->hari = Carbon::parse($datetgl)->locale('id')->dayName;
        $grk->day = Carbon::parse($datetgl)->locale('id')->day;
        $grk->bulan = Carbon::parse($datetgl)->locale('id')->monthName;
        $grk->tahun = Carbon::parse($datetgl)->locale('id')->year;
        $grk->tanggal = $this->fomartDateHuman($grk->tanggal);
        if (!empty($grk->nama_kabupaten_satker)) {
            $grk->alamat_satker = $grk->nama_kabupaten_satker;
        }

        $grk->manajer_lembaga = Auth::user()->name;

        $peninjaus = DB::table('tbl_grk_vv')
            ->select('tbl_grk_vv.*', 'users.name')
            ->leftJoin('users', 'tbl_grk_vv.user_id', '=', 'users.id')
            ->where('grk_id', $grk->id)
            ->where(function ($query) {
                $query->where('tbl_grk_vv.role', 'peninjau')
                    ->orWhere('tbl_grk_vv.role', 'ketua peninjau');
            })
            ->orderBy('tbl_grk_vv.role', 'asc')
            ->get()
            ->map(function ($item) {
                $item->jabatan = Str::title($item->role);
                return $item;
            });;

        $no = 1;
        foreach ($peninjaus as &$value) {
            $value->no = $no++;
        }

        $filename = strtotime(Carbon::now()) . '_BA Tinjauan Mandiri_' . $grk->jns_uji . '.pdf';
        $pdf = PDF::loadView('grk/template/ba-peninjau-mandiri', compact('grk', 'peninjaus'));
        $pdf->save(public_path('files/' . $filename));

        $documentPeninjauExsisting = DB::table('tbl_grk_document')->where('grk_id', $id)
            ->where('section', 'ba_peninjauan_mandiri')
            ->where('document_name', 'ba_peninjauan_mandiri')
            ->first();

        if (!empty($documentPeninjauExsisting)) {
            if (file_exists(public_path('files/' . $documentPeninjauExsisting->filename))) {
                unlink(public_path('files/' . $documentPeninjauExsisting->filename));
            }
        }

        // save file to database
        try {
            DB::beginTransaction();
            DB::table('tbl_grk_document')
                ->updateOrInsert(
                    [
                        'grk_id' => $id,
                        'section' => 'ba_peninjauan_mandiri',
                        'document_name' => 'ba_peninjauan_mandiri'
                    ],
                    [
                        'grk_id' => $id,
                        'filename' => $filename,
                        'ext' => 'pdf',
                        'document_name' => 'ba_peninjauan_mandiri',
                        'section' => 'ba_peninjauan_mandiri',
                        'created_at' => date('Y-m-d H:i:s'),
                        'user_id' => Auth::user()->id
                    ]
                );

            DB::commit();
            return response()->json(['message' => 'Generate BA Peninjau berhasil']);
        } catch (\Throwable $th) {
            DB::rollBack();
            if (file_exists(public_path('files/' . $filename))) {
                unlink(public_path('files/' . $filename));
            }
            return response()->json(['message' => 'Generate BA Peninjau gagal'], 500);
        }
    }

    public function uploadPernyatanVV(Request $request, $id)
    {
        $pengajuan = DB::table('tbl_uji_kalibrasi')
            ->leftJoin('tbl_grk', 'tbl_grk.tbl_uji_kalibrasi_id', 'tbl_uji_kalibrasi.id_pengajuan')
            ->where('tbl_grk.id', $id)
            ->first();
        try {
            // $destinationPath = 'public/files';
            $destinationPath = 'files';
            $dataFile = [];

            $upload = $request->upload;
            foreach ($upload as $key => $value) {
                if ($request->hasFile('upload.' . $key . '.file')) {
                    $file = $request->file('upload.' . $key . '.file');
                    $ext = explode('/', $file->getMimeType())[1];
                    $filename = time() . 'GRK' . 'dokumen pernyataan verifikasi_validasi' . '.' . $ext;
                    $file->move($destinationPath, $filename);
                    $dataFile[] = [
                        'grk_id' => $id,
                        'filename' => $filename,
                        'ext' => $ext,
                        'section' => 'dokumen_pernyataan_vv',
                        'document_name' => 'dokumen pernyataan verifikasi validasi',
                        'keterangan' => null,
                        'created_at' => date('Y-m-d H:i:s'),
                        'user_id' => Auth::user()->id
                    ];
                }
            }

            DB::beginTransaction();

            DB::table('tbl_grk_document')
                ->insert($dataFile);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
        }

        return redirect('grk/view/' . $pengajuan->id_pengajuan);
    }

    public function uploadLaporanVV(Request $request, $id)
    {
        $pengajuan = DB::table('tbl_uji_kalibrasi')
            ->leftJoin('tbl_grk', 'tbl_grk.tbl_uji_kalibrasi_id', 'tbl_uji_kalibrasi.id_pengajuan')
            ->where('tbl_grk.id', $id)
            ->first();
        try {
            // $destinationPath = 'public/files';
            $destinationPath = 'files';
            $dataFile = [];

            $upload = $request->upload;
            foreach ($upload as $key => $value) {
                if ($request->hasFile('upload.' . $key . '.file')) {
                    $file = $request->file('upload.' . $key . '.file');
                    $ext = explode('/', $file->getMimeType())[1];
                    $filename = time() . 'GRK' . 'dokumen laporan verifikasi_validasi' . '.' . $ext;
                    $file->move($destinationPath, $filename);
                    $dataFile[] = [
                        'grk_id' => $id,
                        'filename' => $filename,
                        'ext' => $ext,
                        'section' => 'dokumen_pernyataan_vv_signed',
                        'document_name' => 'dokumen laporan verifikasi validasi',
                        'keterangan' => null,
                        'created_at' => date('Y-m-d H:i:s'),
                        'user_id' => Auth::user()->id
                    ];
                }
            }

            DB::beginTransaction();

            DB::table('tbl_grk_document')
                ->insert($dataFile);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
        }

        return redirect('grk/view/' . $pengajuan->id_pengajuan);
    }

    public function exportVerifikasiForm($id)
    {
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

        $grk_documents = DB::table('tbl_grk_document')
            ->select('tbl_grk_document.*', 'users.name as uploaded_by')
            ->leftJoin('users', 'users.id', 'tbl_grk_document.user_id')
            ->where('grk_id', $id)
            ->where('section', 'ketersediaan')
            ->get()
            ->map(function ($item) use ($DOCUMENT_NAME) {
                $item->label = $DOCUMENT_NAME[$item->document_name];
                return $item;
            })
            ->groupBy('section');

        $verifikasi = DB::table('tbl_grk')
            ->where('id', $id)
            ->firstOrFail();

        $tbl_uji = DB::table('tbl_uji_kalibrasi')
            ->select('tbl_pelanggan.nama_pelanggan', 'tbl_pelanggan.alamat as alamat_pelanggan')
            ->leftJoin('tbl_pelanggan', 'tbl_pelanggan.emails', 'tbl_uji_kalibrasi.email_pengusul')
            ->where('id_pengajuan', $verifikasi->tbl_uji_kalibrasi_id)
            ->first();

        $emisi = DB::table('tbl_grk_emisi')
            ->where('grk_id', $id)
            ->get()
            ->map(function ($item) use ($KATEGORI_EMISI) {
                $item->kategori = $KATEGORI_EMISI[$item->code];
                return $item;
            });

        $jns_emisi = explode(', ', $verifikasi->bt_jns_emisi);
        $tgl_pengujian =  Carbon::parse($verifikasi->tanggal_pengajuan)->locale('id');
        $verifikasi->bt_jns_emisi = $jns_emisi;
        $verifikasi->emisi = $emisi;
        $verifikasi->documents = $grk_documents;
        $verifikasi->tanggal_pengajuan = $tgl_pengujian->day . ' ' . $tgl_pengujian->monthName . ' ' . $tgl_pengujian->year;
        $verifikasi->nama_pelanggan = $tbl_uji->nama_pelanggan;
        $verifikasi->alamat_pelanggan = $tbl_uji->alamat_pelanggan;
        $periode = explode(' - ', $verifikasi->periode);
        $verifikasi->periode = $this->fomartDateHuman(Carbon::createFromFormat('d-m-Y', $periode[0])->format('d/m/Y')) .
            ' s/d ' . $this->fomartDateHuman(Carbon::createFromFormat('d-m-Y', $periode[1])->format('d/m/Y'));

        if ($verifikasi->submission_type == 'verifikasi') {
            $pdf = PDF::loadView('grk/template/export-form-verifikasi', compact('verifikasi'));
        } else {
            $pdf = PDF::loadView('grk/template/export-form-validasi', compact('verifikasi'));
        }
        return $pdf->stream();
    }

    public function uploadDocument($id, Request $request)
    {
        $pengajuan = DB::table('tbl_uji_kalibrasi')
            ->leftJoin('tbl_grk', 'tbl_grk.tbl_uji_kalibrasi_id', 'tbl_uji_kalibrasi.id_pengajuan')
            ->where('tbl_grk.id', $id)
            ->first();

        try {
            DB::beginTransaction();
            $destinationPath = 'files';
            $documents = $request->documents ?? [];

            foreach ($documents as $key => $value) {
                $body = [
                    'grk_id' => $id,
                    'filename' => $value['filename'] ?? null,
                    'ext' => null,
                ];
                if (isset($value['keterangan']) && !empty($value['keterangan'])) {
                    $body['keterangan'] = $value['keterangan'];
                }

                if ($request->hasFile('documents.' . $key . '.file')) {
                    if (!empty($value['filename']) && file_exists(public_path('files/' . $value['filename']))) {
                        unlink(public_path('files/' . $value['filename']));
                    }

                    $file = $request->file('documents.' . $key . '.file');
                    $nama_file = $file->getClientOriginalName();
                    $body['ext'] = explode('/', $file->getMimeType())[1];
                    $body['filename'] = time() . $nama_file;
                    $file->move($destinationPath, $body['filename']);
                }

                DB::table('tbl_grk_document')
                    ->where('grk_id', $id)
                    ->where('id', $value['id'])
                    ->update($body);
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => 'Internal server error'], 500);
        }

        return response()->json(['message' => 'Upload Dokumen berhasil']);
    }

    private function fomartDateHuman($date)
    {
        $data = Carbon::createFromFormat('d/m/Y', $date)->locale('id');

        return $data->day . ' ' . $data->monthName . ' ' . $data->year;
    }

    public function setRoleVerificator(Request $request, $id)
    {
        $pengajuan = DB::table('tbl_grk_vv')->where('id', $id)->first();
        try {
            DB::beginTransaction();

            DB::table('tbl_grk_vv')
                ->where('id', $id)
                ->update([
                    'role' => $request->role ?? 'anggota'
                ]);

            if (in_array($request->role, ['witness', 'tenaga ahli', 'observer'])) {
                DB::table('tbl_grk_vv')
                    ->where('id', $id)
                    ->update([
                        'is_approve' => 'approve'
                    ]);
            } else {
                DB::table('tbl_grk_vv')
                    ->where('id', $id)
                    ->update([
                        'is_approve' => null
                    ]);
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
        }
        return redirect('grk/view/' . $pengajuan->pengajuan_id);
    }

    public function addWitness(Request $request, $id)
    {
        $grk = DB::table('tbl_grk')->where('id', $id)->first();
        try {
            DB::beginTransaction();

            DB::table('tbl_grk_vv')
                ->insert([
                    'pengajuan_id' => $grk->tbl_uji_kalibrasi_id,
                    'grk_id' => $id,
                    'name' => $request->name,
                    'role' => 'witness',
                    'is_approve' => 'approve',
                    'created_at' => Carbon::now()
                ]);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
        }
        return redirect('grk/view/' . $grk->tbl_uji_kalibrasi_id);
    }

    public function generateSuratTugasVerificator(Request $request, $id)
    {
        $grk = DB::table('tbl_grk')
            ->select(
                'tbl_grk.*',
                'tbl_uji_kalibrasi.no_berita_acara as no_order',
                'tbl_jns_uji.jns_pengujian as jns_uji',
                'tbl_pelanggan.alamat',
                'tbl_pelanggan.nama_pelanggan as nama_perusahaan',
                'tbl_kabupaten.nama_kabupaten as nama_kabupaten',
                'tbl_satuankerja.alamat as alamat_satker',
                DB::raw('CURDATE() as tanggal_generate'),
                'kabupaten_satker.nama_kabupaten as nama_kabupaten_satker'
            )
            ->leftJoin('tbl_uji_kalibrasi', 'tbl_uji_kalibrasi.id_pengajuan', 'tbl_grk.tbl_uji_kalibrasi_id')
            ->leftJoin('tbl_approval', function ($join) {
                $join->on('tbl_approval.id_jns_uji', 'tbl_uji_kalibrasi.id_jenis_pengujian')
                    ->on('tbl_approval.id_satker', 'tbl_uji_kalibrasi.id_satker')
                    ->on('tbl_approval.urutan', 'tbl_uji_kalibrasi.next_urutan');
            })
            ->leftJoin('tbl_jns_uji', 'tbl_jns_uji.id_pengujian', 'tbl_uji_kalibrasi.id_jenis_pengujian')
            ->leftJoin('tbl_pelanggan', 'tbl_pelanggan.emails', 'tbl_uji_kalibrasi.email_pengusul')
            ->leftJoin('tbl_kabupaten', 'tbl_kabupaten.id', 'tbl_pelanggan.id_kabupaten')
            ->leftJoin('tbl_satuankerja', 'tbl_satuankerja.id_satker', 'tbl_uji_kalibrasi.id_satker')
            ->leftJoin('tbl_kabupaten as kabupaten_satker', 'kabupaten_satker.id', 'tbl_satuankerja.id_kabupaten')
            ->where('tbl_grk.id', $id)
            ->first();

        $from = DB::table('tbl_inbox')
            ->select('users.name as from_name', 'users.id as from_id')
            ->leftJoin('users', 'users.id', 'tbl_inbox.approval_by')
            ->where('id_pengajuan', $grk->tbl_uji_kalibrasi_id)
            ->where('urutan', 10)
            ->first();

        $grk_team = DB::table('tbl_grk_vv')
            ->select(
                'users.name as nama',
                'tbl_grk_vv.name as witness_name',
                'tbl_grk_vv.role as jabatan',
                'tbl_grk_vv.approve_date',
                'tbl_grk_vv.created_at',
                'tbl_grk_vv.is_approve',
                'tbl_grk_vv.first_time',
            )
            ->leftJoin('users', 'users.id', 'tbl_grk_vv.user_id')
            ->where('grk_id', $id)
            ->where('tbl_grk_vv.id', $request->verificator_id)
            ->orderBy('role', 'DESC')
            ->first();

        $grk->tgl_mulai_perbaikan = $this->fomartDateHuman(Carbon::parse($grk->start_date_revision)->format('d/m/Y'));
        $grk->tgl_selesai_perbaikan = $this->fomartDateHuman(Carbon::parse($grk->end_date_revision)->format('d/m/Y'));

        $grk->is_approve = $grk_team->is_approve;
        if (!empty($grk_team->is_approve)) {
            $grk->approve_desc = $grk->is_approve == 'approve' ? 'sanggup' : 'tidak sanggup';
        } else {
            $grk->approve_desc = 'sanggup/tidak sanggup';
        }

        $grk->first_time = $grk_team->first_time;
        if (!empty($grk_team->first_time)) {
            $grk->first_time_desc = $grk->first_time ? 'tidak melakukan' : 'pernah';
        } else {
            $grk->first_time_desc = 'tidak melakukan/pernah';
        }
        $grk->bt_pelaporan = explode(', ', $grk->bt_pelaporan);
        $grk->from_name = $from->from_name;
        $grk->from_id = $from->from_id;
        $grk->tanggal_generate = Carbon::now()->locale('id')->format('d/m/Y');
        $grk->tanggal = !empty($grk_team->created_at) ?
            $this->fomartDateHuman(Carbon::parse($grk_team->created_at)->format('d/m/Y')) :
            $this->fomartDateHuman(Carbon::now()->format('d/m/Y'));

        $grk->tanggal_approve = !empty($grk_team->approve_date) ?
            $this->fomartDateHuman(Carbon::createFromFormat('Y-m-d', $grk_team->approve_date)->format('d/m/Y')) :
            $this->fomartDateHuman(Carbon::now()->format('d/m/Y'));

        $grk->tempat = $grk->nama_kabupaten ?? $grk->alamat;
        if (!empty($grk->nama_kabupaten_satker)) {
            $grk->alamat_satker = $grk->nama_kabupaten_satker;
        }

        $filename = strtotime(Carbon::now()) . '_' . '_Surat Tugas_' . $grk->jns_uji . '.pdf';
        $pdf = PDF::loadView('grk/template/surat-tugas-verificator', compact('grk', 'grk_team'));
        return $pdf->stream();
    }

    public function updateTermsVerification(Request $request, $id)
    {
        $grk = DB::table('tbl_grk')->where('id', $id)->first();
        DB::table('tbl_grk_vv')
            ->where('grk_id', $id)
            ->where('user_id', Auth::user()->id)
            ->update([
                'is_approve' => $request->is_approve,
                'approve_date' => Carbon::now(),
                'first_time' => $request->first_time
            ]);

        return redirect('grk/view/' . $grk->tbl_uji_kalibrasi_id);
    }

    public function insertPrice(Request $request, $id)
    {
        $grk = DB::table('tbl_grk')->where('id', $id)->first();
        
        DB::table('tbl_grk')->where('id', $id)->update([
            'nominal' => $request->nominal,
            'updated_at' => Carbon::now()
        ]);

        return response()->json(['message' => 'Harga berhasil diupdate']);
    }
}
