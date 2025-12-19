<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Pages;
use App\Models\Sop;
use App\Models\UjiKalibrasi;
use Illuminate\Http\Request;
//use Snowfire\Beautymail\Beautymail;
use Illuminate\Support\Facades\DB;
use Session;

class PageController extends Controller
{

    public function index()
    {
        //dd('01');

        $pages = Pages::select('title', 'content')->where('code', 'BERANDA')->first();
        $app = env('APP_NAME');
        return view('page.index', compact('pages', 'app'));
    }

    public function sop()
    {
        $pages = Sop::where('is_active', '=', 1)->get();
        return view('page.sop', compact('pages'));
    }

    public function services()
    {
        $pages = Pages::select('title', 'content')->where('code', 'LAYANAN')->first();
        return view('page.services', compact('pages'));
    }

    public function kontak()
    {
        $pages = Pages::select('title', 'content')->where('code', 'KONTAK')->first();
        return view('page.kontak', compact('pages'));
    }

    public function kontakstore(Request $request)
    {
        $capcay = Session::get('capcay');
        $this->validate($request, [
            'fullname' => 'required',
            'email' => 'required|email',
            'hp' => 'required',
            'subject' => 'required',
            'message' => 'required',
            'capcha' => 'required'
            // 'g-recaptcha-response' => 'required|captcha'
        ]);

        $capcha = $request->capcha;
        if ($capcay == $capcha) {
            // $beautymail = app()->make(Beautymail::class);
            // $beautymail->send('mail.contactus', [
            // 'fullname' => $request->get('fullname'),
            // 'hp' => $request->get('hp'),
            // 'email' => $request->get('email'),
            // 'subject' => $request->get('subject'),
            // 'user_message' => $request->get('message')
            // ], function ($message) use ($request) {
            // $message
            // ->from($request->get('email'))
            // ->to('infolitbang@kemenperin.go.id', 'Admin')
            // ->subject($request->get('subject'));
            // });
            return back()->with('success', 'Terima kasih telah menghubungi kami');
        } else {
            return redirect('/kontak')->with('error', 'Invalid Captcha');
        }
    }

    public function tracking($id)
    {
        // dd($id);
        $id = base64_decode($id);

        $select = array(
            'tbl_uji_kalibrasi.created_at as created',
            'tbl_uji_kalibrasi.status as state',
            'tbl_uji_kalibrasi.uraian_pengujian',
            'tbl_uji_kalibrasi.no_berita_acara',
            'tbl_inbox.*',
            DB::raw("IF(tbl_uji_kalibrasi.next_urutan = 0, 'Sudah selesai', tbl_approval.output) as output"),
            'tbl_jns_uji.jns_pengujian',
            'tbl_uji_kalibrasi.spm',
            'tbl_uji_kalibrasi.tgl_bayar'
        );
        $uji = DB::table('tbl_uji_kalibrasi')->select($select)
            ->join('tbl_inbox', 'tbl_inbox.id_pengajuan', '=', 'tbl_uji_kalibrasi.id_pengajuan')
            ->join('tbl_jns_uji', 'tbl_uji_kalibrasi.id_jenis_pengujian', '=', 'tbl_jns_uji.id_pengujian')
            ->leftjoin("tbl_approval", function ($join) {
                $join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
                    ->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
            })
            ->where('tbl_uji_kalibrasi.id_pengajuan', $id)
            ->where('tbl_uji_kalibrasi.status', '>', '0')
            ->groupBy('tbl_inbox.id_pengajuan')
            ->orderBy('tbl_uji_kalibrasi.id_pengajuan', 'desc')
            ->first();

        $result = [];
        if (!empty($uji)) {
            $result = $uji;
        }
        return view('page.tracking', compact('result'));
    }

    public function trackingstore(Request $request)
    {
        $capcay = Session::get('capcay');
        $this->validate($request, [
            'noorder' => 'required',
            'capcha' => 'required'
            // 'g-recaptcha-response' => 'required|captcha'
        ]);
        $noorder = $request->get('noorder');
        $capcha = $request->capcha;
        $uji = UjiKalibrasi::select('id_pengajuan', 'nama_kontak_pengusul', 'no_berita_acara')->where('no_berita_acara', $noorder)->first();
        if ($capcay == $capcha) {
            if (!empty($uji)) {
                return redirect('/tracking/' . base64_encode($uji->id_pengajuan))->with('success', 'Data ditemukan');
            }
            return redirect('/tracking/' . base64_encode(0))->with('error', 'Data tidak ditemukan');
        } else {
            return redirect('/tracking/' . base64_encode(0))->with('error', 'Invalid Captcha');
        }
    }
}
