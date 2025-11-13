<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SendWaNotification implements ShouldQueue
{
    use Queueable;

    private $id_pengajuan;
    private $pengajuan;
    private $next;
    private $req;
    private $satkerNotify;

    /**
     * Create a new job instance.
     */
    public function __construct($id_pengajuan, $pengajuan, $next, $req, $satkerNotify)
    {
        $this->id_pengajuan = $id_pengajuan;
        $this->pengajuan = $pengajuan;
        $this->next = $next;
        $this->req = $req;
        $this->satkerNotify = $satkerNotify;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $tgl_order = date("Y-m-d", strtotime($this->pengajuan->created_at_kalibrasi));
        $bln = date("m", strtotime($this->pengajuan->created_at_kalibrasi));
        $tgl = date("d", strtotime($this->pengajuan->created_at_kalibrasi));
        $kode_ba = DB::table('tbl_uji_kalibrasi')
            ->selectRaw("id_pengajuan, DATE_FORMAT(created_at, '%Y-%m-%d') as created")
            ->whereRaw("DATE_FORMAT(created_at, '%Y-%m-%d') = '$tgl_order'")
            ->groupBy('id_pengajuan', DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d')"))
            ->orderBy("id_pengajuan", "asc")
            ->get();

        $ids = array_column(json_decode(json_encode($kode_ba)), 'id_pengajuan');
        $index = array_search($this->id_pengajuan, $ids);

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

        $tanpa_increment_ba = substr($this->pengajuan->no_berita_acara, 0, 14);
        $tanpa_huruf_depan = substr($tanpa_increment_ba, 2);

        if ($this->pengajuan->no_berita_acara != null || $this->pengajuan->no_berita_acara != "") {
            $nomor_final_internal = "IN" . $tanpa_huruf_depan . $bln . $tgl . $inc;
        } else {
            $nomor_final_internal = '';
        }

        $wa_satker_port = $this->satkerNotify->wa_instance;
        $wa_url = env('WA_SERVER_URL') . ":" . $wa_satker_port;
        foreach ($this->req['approver'] as $key => $value) {
            $pesan = '';
            $pesan .= 'Order dengan nomor ';
            $val = explode('Þ', $value);

            // ini n query need to be optimized
            $data_user = DB::table('users')
                ->select('users.email', 'users.no_hp', 'users.id', 'tbl_level.nama_level')
                ->join('tbl_level', 'tbl_level.id', '=', 'users.level')
                ->where('users.id', (int)$val[0])
                ->first();

            $level = DB::table('tbl_level')
                ->select('tbl_level.id', 'tbl_level.nama_level')
                ->join('tbl_role_permissions', 'tbl_role_permissions.role_id', '=', 'tbl_level.id')
                ->where('tbl_role_permissions.user_id', (int)$val[0])
                ->where('tbl_role_permissions.role_id', (int)$val[3])
                ->first();

            $data_user->nama_level = $level ? $level->nama_level : $data_user->nama_level;

            if (substr($data_user->nama_level, 0, 9) == 'Pelanggan') {
                $data_pelanggan = DB::table('tbl_pelanggan')->where('emails', $data_user->email)->first();
                $no_hp = "62" . $data_pelanggan->hp;
                $pesan .= $this->pengajuan->no_berita_acara . ' akan dilakukan ';
            } else if (
                substr($data_user->nama_level, 0, 8) == 'Penyelia' ||
                substr($data_user->nama_level, 0, 6) == 'Anilis' ||
                substr($data_user->nama_level, 0, 42) == 'Manajer/Pengelola Laboratorium (Palembang)'
            ) {
                $no_hp = "62" . $data_user->no_hp;
                $pesan .= $nomor_final_internal . ' akan dilakukan ';
            } else if (
                substr($data_user->nama_level, 0, 16) == 'Customer Service' ||
                substr($data_user->nama_level, 0, 9) == 'Bendahara' ||
                substr($data_user->nama_level, 0, 29) == 'Manajer/Pengelola Jasa Teknis'
            ) {
                $no_hp = "62" . $data_user->no_hp;
                $pesan .= $nomor_final_internal . ' & ' . $this->pengajuan->no_berita_acara . ' akan dilakukan ';
            } else {
                $no_hp = "62" . $data_user->no_hp;
                $pesan .= $this->pengajuan->no_berita_acara . ' akan dilakukan ';
            }

            $pesan .= $this->next[0]->aktivitas . '';

            try {
                $client = new \GuzzleHttp\Client([
                    'headers' => [
                        'X-Api-Key' => env('WA_API_KEY')
                    ]
                ]);
                $response = $client->post($wa_url . '/api/sendText', [
                    'json' => [
                        'chatId' => $no_hp . '@c.us',
                        'text' => $pesan,
                        'session' => 'default'
                    ]
                ]);
            } catch (\Exception $e) {
                Log::debug("message " . $e->getMessage());
            }
        }
    }
}
