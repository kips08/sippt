<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Auth;
use PDF;
use Session;
use Storage;

class CetakController extends Controller
{
    public function index(Request $request, $form_type, $id){
		
		//dd($temp);
		$pengajuan  = DB::table('tbl_uji_kalibrasi')
		 ->select('tbl_uji_kalibrasi.*', 'tbl_uji_sample.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi')
    	 ->join('tbl_uji_sample', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_uji_sample.id_pengajuan')
		 ->groupBy('tbl_uji_sample.id_pengajuan')
		 ->where('tbl_uji_kalibrasi.id_pengajuan', $id)
		 ->first();
		$satker     = $pengajuan->id_satker;
		$datasatker  = DB::table('tbl_satuankerja')->where('tbl_satuankerja.id_satker', $satker)->first();
		$biaya      = DB::table('tbl_biaya_lain')->where('id_satker', $satker)->whereNull('deleted_at')->get();
        
		//dd($id);
	   
		$select = array('a.*','b.*','c.*');
		$listalat = DB::table('tbl_head_transaksi_alat_dan_mesin as a')->select($select)
		->where('a.id_pengajuan', $id)
		->LeftJoin('tbl_detail_transaksi_alat_dan_mesin as b', 'b.id_head_transaksi_alat_dan_mesin', '=', 'a.id')
		->LeftJoin('tbl_persediaan_alat_dan_mesin as c', 'b.id_persediaan_alat_dan_mesin', '=', 'c.id')
		->get();

		$dinas      = DB::table('tbl_satuankerja')->where('id_satker', $satker)->whereNull('deleted_at')->first();

        $pelanggan  = DB::table('tbl_pelanggan')->where('id_pelanggan', $pengajuan->id_kontak_pengusul)->first();

        //penambahan pengambilan nama alat di table jenis alat
		$select = array('a.*','b.*','c.*','tbl_jenis_alat_dan_mesin.*');
		$listalat = DB::table('tbl_head_transaksi_alat_dan_mesin as a')->select($select)
        ->where('a.id_pengajuan', $id)
        ->where('a.jenis_transaksi','pemakaian')
		->LeftJoin('tbl_detail_transaksi_alat_dan_mesin as b', 'b.id_head_transaksi_alat_dan_mesin', '=', 'a.id')
        ->LeftJoin('tbl_persediaan_alat_dan_mesin as c', 'b.id_persediaan_alat_dan_mesin', '=', 'c.id')
        ->join('tbl_jenis_alat_dan_mesin','c.id_jenis_alat_dan_mesin','=','tbl_jenis_alat_dan_mesin.id')
		->get();
		$total_bayar = DB::table('tbl_uji_parameter')->select(DB::raw('sum(tarif_kriteria_uji) as jml'))->where('id_pengajuan', $id)->first();
		$total_bayar = $total_bayar->jml;

		$select = array('tbl_jadwalppc.*','users.*');
		$ppc = DB::table('tbl_jadwalppc')->select($select)
		->where('tbl_jadwalppc.id_pengajuan', $pengajuan->id_pengajuan)
		->LeftJoin('users', 'tbl_jadwalppc.id_ppc', '=', 'users.id')
		->get();

		$select = array('tbl_jadwal.*','users.*');
		$jdw = DB::table('tbl_jadwal')->select($select)
		->where('tbl_jadwal.id_pengajuan', $pengajuan->id_pengajuan)
		->LeftJoin('users', 'tbl_jadwal.id_koor', '=', 'users.id')
		->Orderby('tbl_jadwal.id_jdw', 'desc')->limit(1)
		->first();


        if (!empty($pengajuan)) {
           	
			$select2 = array('tbl_jadwalkomite.*','tbl_uji_parameter.kriteria_uji','tbl_uji_parameter.id_sample as id_sample2');		    
			$parameter = DB::table('tbl_jadwalkomite')
			->select($select2)
			->join('tbl_uji_parameter','tbl_uji_parameter.id', '=', 'tbl_jadwalkomite.id_param')
			->where('tbl_jadwalkomite.id_pengajuan', $id)
			->get();
           	$select = array('tbl_uji_parameter.*','tbl_uji_sample.*');	
			$param = DB::table('tbl_uji_parameter')
			->select($select)	
            ->join('tbl_uji_sample','tbl_uji_parameter.id_sample', '=', 'tbl_uji_sample.id_sample')			
			->where('tbl_uji_parameter.id_pengajuan', $id)
			->get();			
			$sample = DB::table('tbl_uji_sample')->where('id_pengajuan', $pengajuan->id_pengajuan)->get();			
			// dd($param);
			
            $form = '';
            switch ($form_type) {
                case 'hasil_uji':
                     if($temp == 't1'){
				//	dd('01');	 
                    $form = 'sample/laporan_hasil_uji';
					}else
					{
					$form = 'sample/laporan_hasil_uji2';	
					}	
                    break;
				case 'hasil_uji2':                    
					if($temp == 't1'){
                    $form = 'sample/laporan_hasil_uji';
					}else
					{
					$form = 'sample/laporan_hasil_uji2';	
					}	
                    break;
                case 'penerimaan':
				    if($pengajuan->kode_uji == 02){
                    $form = 'pengujian/penawaran';
					}else
					{
					$form = 'pengujian/penawaran';	
					}	
                    break;
				case 'penerimaan2':				   
                    $form = 'pengujian/penawaran2';				
                    break;	
				case 'penerimaan2_adendum':				   
                    $form = 'pengujian/penawaran2_adendum';				
                    break;	
				case 'ik':
					$form = 'sample/spk';
				break;
				case 'kaji':
					$form = 'sample/kaji';
				break;
				case 'cetakalat':
                    $form = 'sample/cetakalat';
                    break;
				case 'ppc':
                    $form = 'sample/ppc';
                    break;
			    case 'prappc':
                    $form = 'sample/prappc';
                    break;
            }

            // dd($form);
			$pengajuan->footnote;
			if(in_array($form_type, ['kaji', 'ik'])){
				if($request->ttdKananId == -1){
					$ttd_kanan = 'titik';
				}elseif($request->ttdKananId == 0){
					$ttd_kanan = 'kosong';
				}else{
					$ttd_kanan = DB::table('tbl_ttd')->where('id', $request->ttdKananId)->first();
				}
				if($request->ttdKiriId == -1){
					$ttd_kiri = 'titik';
				}elseif($request->ttdKiriId == 0){
					$ttd_kiri = 'kosong';
				}else{
					$ttd_kiri = DB::table('tbl_ttd')->where('id', $request->ttdKiriId)->first();
				}
				$footnote = DB::table('tbl_footnote')->where('id', $request->footnoteId)->first();
				$pengajuan->footnote = $footnote;
				$pengajuan->ttd_kanan = $ttd_kanan;
				$pengajuan->ttd_kiri = $ttd_kiri;
			}

			if($form_type == "penerimaan2"){
				$tambah = (int)$pengajuan->cetak_tanda_terima + 1;
					$upd_pengajuan 	= array(
						'cetak_tanda_terima' 	=> $tambah,
				);				
				DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $pengajuan->id_pengajuan)->update($upd_pengajuan);
			}

			if($form_type == "penerimaan2_adendum"){
				$tambah = (int)$pengajuan->cetak_tanda_terima_adendum + 1;
					$upd_pengajuan 	= array(
						'cetak_tanda_terima_adendum' 	=> $tambah,
				);				
				DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $pengajuan->id_pengajuan)->update($upd_pengajuan);
			}
			
			if($form_type == "hasil_uji" || $form_type == "hasil_uji2"){
				$pdf = PDF::loadview($form, ['pengajuan'=>$pengajuan,'listalat'=>$listalat, 'param'=>$parameter, 'biaya'=>$biaya,'datasatker'=>$datasatker,'jdw'=>$jdw,'ppc'=>$ppc, 'pelanggan'=>$pelanggan,'dinas'=>$dinas,'total_bayar'=>$total_bayar,'sample'=>$sample]);
				$pdf->setPaper('A4');
                $filename = str_replace(array("/", "\\", ":", "*", "?", "«", "<", ">", "|"), "-", $form).'.pdf';
                ;
				return $pdf->download($filename);
			}elseif($form_type == "ik" || $form_type == "kaji" || $form_type == "penerimaan2" || $form_type == "penerimaan2_adendum")
			{
				$kop_surat = DB::table('tbl_kop_surat')->where('id_satker', $satker)->where('nama','kop billing')->first();	
				if($kop_surat){
					$kop = 'kop/'.$kop_surat->kop;
				}else{
					$kop = null;
				}
				//dd($param);	
                // dd($form);
				$pdf = PDF::loadview($form, ['pengajuan'=>$pengajuan,'listalat'=>$listalat, 'param'=>$param, 'biaya'=>$biaya,'datasatker'=>$datasatker,'jdw'=>$jdw,'ppc'=>$ppc, 'pelanggan'=>$pelanggan,'dinas'=>$dinas,'total_bayar'=>$total_bayar,'sample'=> $sample,'kop'=>$kop]);
				$pdf->setPaper('A4');
				$filename = str_replace(array("/", "\\", ":", "*", "?", "«", "<", ">", "|"), "-", $form).'.pdf';
                
				return $pdf->download($filename);			
			}
			else{
				$kop_surat = DB::table('tbl_kop_surat')->where('id_satker', $satker)->where('nama','kop billing')->first();	
				if($kop_surat){
					$kop = 'kop/'.$kop_surat->kop;
				}else{
					$kop = null;
				}
				return view($form, ['pengajuan'=>$pengajuan,'listalat'=>$listalat, 'param'=>$parameter, 'biaya'=>$biaya,'datasatker'=>$datasatker,'jdw'=>$jdw,'ppc'=>$ppc, 'pelanggan'=>$pelanggan,'dinas'=>$dinas,'total_bayar'=>$total_bayar,'sample'=>$sample,'kop'=>$kop]);
			}
        }
    }
	public function GENT2($form_type,$id,$temp){
		$user_id = Auth::user()->id;
		$date_now = date('Y-m-d H:i:s');
		//dd('asli');
	    $pengajuan  = DB::table('tbl_uji_sample')
		->select('tbl_uji_sample.*','tbl_uji_kalibrasi.*','tbl_uji_kalibrasi.created_at as tgl_order')
		->Join('tbl_uji_kalibrasi', 'tbl_uji_kalibrasi.id_pengajuan', 'tbl_uji_sample.id_pengajuan')
		->where('tbl_uji_sample.id_sample', $id)
		->first();
		 
		// dd($pengajuan);
		$satker     = $pengajuan->id_satker;
		$datasatker  = DB::table('tbl_satuankerja')->where('tbl_satuankerja.id_satker', $satker)->first();
		$biaya      = DB::table('tbl_biaya_lain')->where('id_satker', $satker)->whereNull('deleted_at')->get();
        
		//dd($id);
	   
		$select = array('a.*','b.*','c.*');
		$listalat = DB::table('tbl_head_transaksi_alat_dan_mesin as a')->select($select)
		->where('a.id_pengajuan', $id)
		->LeftJoin('tbl_detail_transaksi_alat_dan_mesin as b', 'b.id_head_transaksi_alat_dan_mesin', '=', 'a.id')
		->LeftJoin('tbl_persediaan_alat_dan_mesin as c', 'b.id_persediaan_alat_dan_mesin', '=', 'c.id')
		->get();

		$dinas      = DB::table('tbl_satuankerja')->where('id_satker', $satker)->whereNull('deleted_at')->first();
        $pelanggan  = DB::table('tbl_pelanggan')->where('id_pelanggan', $pengajuan->id_kontak_pengusul)->first();

        //penambahan pengambilan nama alat di table jenis alat
		$select = array('a.*','b.*','c.*','tbl_jenis_alat_dan_mesin.*');
		$listalat = DB::table('tbl_head_transaksi_alat_dan_mesin as a')->select($select)
        ->where('a.id_pengajuan', $id)
        ->where('a.jenis_transaksi','pemakaian')
		->LeftJoin('tbl_detail_transaksi_alat_dan_mesin as b', 'b.id_head_transaksi_alat_dan_mesin', '=', 'a.id')
        ->LeftJoin('tbl_persediaan_alat_dan_mesin as c', 'b.id_persediaan_alat_dan_mesin', '=', 'c.id')
        ->join('tbl_jenis_alat_dan_mesin','c.id_jenis_alat_dan_mesin','=','tbl_jenis_alat_dan_mesin.id')
		->get();


		$total_bayar = DB::table('tbl_uji_parameter')->select(DB::raw('sum(tarif_kriteria_uji) as jml'))->where('id_pengajuan', $id)->first();
		$total_bayar = $total_bayar->jml;

		$select = array('tbl_jadwalppc.*','users.*');
		$ppc = DB::table('tbl_jadwalppc')->select($select)
		->where('tbl_jadwalppc.id_pengajuan', $pengajuan->id_pengajuan)
		->LeftJoin('users', 'tbl_jadwalppc.id_ppc', '=', 'users.id')
		->get();

		$select = array('tbl_jadwal.*','users.*');
		$jdw = DB::table('tbl_jadwal')->select($select)
		->where('tbl_jadwal.id_pengajuan', $pengajuan->id_pengajuan)
		->LeftJoin('users', 'tbl_jadwal.id_koor', '=', 'users.id')
		->Orderby('tbl_jadwal.id_jdw', 'desc')->limit(1)
		->first();

		$tampung_temp = explode("&",$temp);
          
        if (!empty($pengajuan)) {
			$cek_urutan_lhu = DB::table('tbl_jadwalkomite')->where('id_pengajuan', $pengajuan->id_pengajuan)->orderBy('urutan')->orderBy('id_tr')->get();

			// Cek apakah semua urutan kosong (null atau 0)
			$allOrdersEmpty = $cek_urutan_lhu->every(function ($item) {
				return is_null($item->urutan) || $item->urutan == 0;
			});

		    $select2 = [
				'tbl_jadwalkomite.*',
				'tbl_uji_parameter.kriteria_uji',
				'tbl_uji_parameter.id_sample as id_sample2',
				'tbl_jadwalkomite.akreditasi',
				'tbl_jadwalkomite.subkon',
				'tbl_uji_parameter.jenis'
			];

			$parameter = DB::table('tbl_jadwalkomite')
				->select($select2)
				->leftJoin('tbl_uji_parameter', 'tbl_uji_parameter.id', '=', 'tbl_jadwalkomite.id_param')
				->where('tbl_uji_parameter.id_sample', $id)
				->whereIn('tbl_uji_parameter.jenis', ['0', '3'])
				->when($allOrdersEmpty, function ($query) {
					return $query->orderBy('tbl_uji_parameter.kriteria_uji', 'ASC')
								->orderBy('tbl_jadwalkomite.catatan_analis', 'ASC');
				}, function ($query) {
					return $query->orderBy('tbl_jadwalkomite.urutan', 'ASC');
				})
				->get();				
			
			$sample = DB::table('tbl_uji_sample')->where('id_sample',$id)->first();
			$lampiran = DB::table('tbl_file_hasilkalibrasi')->where('kode_sample', $sample->kode_sample)->get();
			
			if($tampung_temp[0] == 't1'){
				if($sample->jml_print_elektro == 0){
					$form = '';
					switch ($form_type) {
						case 'hasil_uji':
							if($pengajuan->kode_uji == 02){
								if($tampung_temp[0] == 't1'){
									//asli elektronik
									$form = 'pengujian/laporan_hasil_uji';
								}else
								{
									//asli cap basah
									$form = 'pengujian/laporan_hasil_uji2';	
								}
							}else
							{
								if($tampung_temp[0] == 't1'){
									//asli elektronik
									$form = 'pengujian/laporan_hasil_uji';
								}else
								{
									//asli cap basah
									$form = 'pengujian/laporan_hasil_uji2';	
								}	
							}						
						break;
						case 'hasil_uji2':  
							if($pengajuan->kode_uji == 02){				
								if($tampung_temp[0] == 't1'){
									//salinan elektronik
									$form = 'pengujian/laporan_hasil_ujiA';
								}else
								{
									//asli cap basah
									$form = 'pengujian/laporan_hasil_uji2';	
								}	
							}else
							{
								if($tampung_temp[0] == 't1'){
									//salinan elektronik
									$form = 'pengujian/laporan_hasil_ujiA';
								}else
								{
									//asli cap basah
									$form = 'pengujian/laporan_hasil_uji2';	
								}		
							}	
						break;
						case 'penerimaan':
							if($pengajuan->kode_uji == 02){
								$form = 'sample/penawaran';
							}else
							{
								$form = 'pengujian/penawaran';	
							}	
						break;
						case 'ik':
							$form = 'sample/spk';
						break;
						case 'cetakalat':
							$form = 'sample/cetakalat';
						break;
						case 'ppc':
							$form = 'sample/ppc';
						break;
						case 'prappc':
							$form = 'sample/prappc';
						break;
					}
				}else{
					$form = 'sample/laporan_error';	
				}
			}else{
				if($sample->jml_print == 0){
					$form = '';
					switch ($form_type) {
						case 'hasil_uji':
							if($pengajuan->kode_uji == 02){
								if($tampung_temp[0] == 't1'){
									//asli elektronik
									$form = 'pengujian/laporan_hasil_uji';
								}else
								{
									//asli cap basah
									$form = 'pengujian/laporan_hasil_uji2';	
								}
							}else
							{
								if($tampung_temp[0] == 't1'){
									//asli elektronik
									$form = 'pengujian/laporan_hasil_uji';
								}else
								{
									//asli cap basah
									$form = 'pengujian/laporan_hasil_uji2';	
								}	
							}						
						break;
						case 'hasil_uji2':  
							if($pengajuan->kode_uji == 02){				
								if($tampung_temp[0] == 't1'){
									//salinan elektronik
									$form = 'pengujian/laporan_hasil_ujiA';
								}else
								{
									//asli cap basah
									$form = 'pengujian/laporan_hasil_uji2';	
								}	
							}else
							{
								if($tampung_temp[0] == 't1'){
									//salinan elektronik
									$form = 'pengujian/laporan_hasil_ujiA';
								}else
								{
									//asli cap basah
									$form = 'pengujian/laporan_hasil_uji2';	
								}		
							}	
						break;
						case 'penerimaan':
							if($pengajuan->kode_uji == 02){
								$form = 'sample/penawaran';
							}else
							{
								$form = 'pengujian/penawaran';	
							}	
						break;
						case 'ik':
							$form = 'sample/spk';
						break;
						case 'cetakalat':
							$form = 'sample/cetakalat';
						break;
						case 'ppc':
							$form = 'sample/ppc';
						break;
						case 'prappc':
							$form = 'sample/prappc';
						break;
					}
				}else{
					$form = 'sample/laporan_error';	
				}	
			}
			
	

			$temp_kop = DB::table('tbl_kop_surat')->select('kop')->where('id',$tampung_temp[1])->first();
			$kop = 'kop/'.$temp_kop->kop;
			$temp_footer = DB::table('tbl_footer')->select('footer')->where('id',$tampung_temp[2])->first();
			$footer = 'footer/'.$temp_footer->footer;
			$temp_footnote = DB::table('tbl_footnote')->select('footnote')->where('id',$tampung_temp[3])->first();
			$footnote = $temp_footnote->footnote;
			$temp_ttd_kiri = DB::table('tbl_ttd')->select('jabatan','nama','jabatan_inggris','user_id')->where('id',$tampung_temp[4])->first();
			$jabatan_kiri = $temp_ttd_kiri->jabatan;
			$jabatan_inggris_kiri = $temp_ttd_kiri->jabatan_inggris;
			$nama_kiri = $temp_ttd_kiri->nama;
			$user_kiri = $temp_ttd_kiri->user_id;
			$temp_ttd_kanan = DB::table('tbl_ttd')->select('jabatan','nama','jabatan_inggris','user_id')->where('id',$tampung_temp[5])->first();
			$jabatan_kanan = $temp_ttd_kanan->jabatan;
			$jabatan_inggris_kanan = $temp_ttd_kanan->jabatan_inggris;
			$nama_kanan = $temp_ttd_kanan->nama;
			$user_kanan = $temp_ttd_kanan->user_id;
			if($tampung_temp[6] > 0){
				$temp_watermark = DB::table('tbl_watermark')->select('watermark')->where('id',$tampung_temp[6])->first();
				$watermark = 'watermark/'.$temp_watermark->watermark;
			}else{
				$watermark = 'kosong';
			}

			$temp_judul = DB::table('tbl_judul')->select('judul','sub_judul')->where('id',$tampung_temp[7])->first();
			$judul = $temp_judul->judul;
			$sub_judul = $temp_judul->sub_judul;
			$temp_tembusan = DB::table('tbl_tembusan')->select('tembusan_1','tembusan_2')->where('id',$tampung_temp[8])->first();
			$tembusan_1 = $temp_tembusan->tembusan_1;
			$tembusan_2 = $temp_tembusan->tembusan_2;
			if($tampung_temp[9] > 0){
				$temp_kop_lampiran = DB::table('tbl_kop_surat')->select('kop')->where('id',$tampung_temp[9])->first();
				$kop_lampiran = 'kop/'.$temp_kop_lampiran->kop;
			}else{
				$kop_lampiran = 'kosong';
			}
			$jml_param = $tampung_temp[10];
			
			// dd($form);	
			if($form_type == "hasil_uji" || $form_type == "hasil_uji2"){
				$kode = str_replace("/","_",$sample->kode_lhu);
				$nama_pelanggan = $pengajuan->company_pengusul;
				$pdf = PDF::loadview($form, ['pengajuan'=>$pengajuan, 'param'=>$parameter, 'biaya'=>$biaya,'datasatker'=>$datasatker, 'pelanggan'=>$pelanggan,'dinas'=>$dinas,'total_bayar'=>$total_bayar,'sample'=>$sample,'kop' => $kop,'footer'=>$footer,'footnote' => $footnote,'jabatan_kiri'=>$jabatan_kiri,'jabatan_inggris_kiri'=>$jabatan_inggris_kiri,'nama_kiri'=>$nama_kiri,'jabatan_kanan' => $jabatan_kanan,'jabatan_inggris_kanan' => $jabatan_inggris_kanan,'nama_kanan' => $nama_kanan,'watermark' => $watermark,'judul' => $judul,'sub_judul' => $sub_judul,'tembusan_1' => $tembusan_1,'tembusan_2' => $tembusan_2,'lampiran' => $lampiran,'kop_lampiran' => $kop_lampiran,'jml_param' => $jml_param]);
				$pdf->setPaper('A4');
				if($sample->kode_lhu == null){
					$filename = 'LHU_preview_'.$sample->kode_sample.'.pdf';					
				}else{					
					$filename = 'LHU_'.$kode.'.pdf';					
				}
				if($sample->kode_lhu != null){
					if($tampung_temp[0] == 't1'){
						if($sample->jml_print_elektro == 0){
							//asli elektronik
							DB::table('tbl_uji_sample')->where('id_sample', $id)->update(array('jml_print_elektro'=>1,'lhu_original'=>$filename, 'lhu_tte_user_kiri' => $user_kiri,'lhu_tte_user_kanan' => $user_kanan,'tgl_cetak_lhu' => $date_now));
							DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $sample->id_pengajuan)->update(array('file_lhu'=>'TTE'));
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
							$pdf_simpan = PDF::loadview($form, ['pengajuan'=>$pengajuan, 'param'=>$parameter, 'biaya'=>$biaya,'datasatker'=>$datasatker, 'pelanggan'=>$pelanggan,'dinas'=>$dinas,'total_bayar'=>$total_bayar,'sample'=>$sample,'kop' => $kop,'footer'=>$footer,'footnote' => $footnote,'jabatan_kiri'=>$jabatan_kiri,'jabatan_inggris_kiri'=>$jabatan_inggris_kiri,'nama_kiri'=>$nama_kiri,'jabatan_kanan' => $jabatan_kanan,'jabatan_inggris_kanan' => $jabatan_inggris_kanan,'nama_kanan' => $nama_kanan,'watermark' => $watermark,'judul' => $judul,'sub_judul' => $sub_judul,'tembusan_1' => $tembusan_1,'tembusan_2' => $tembusan_2,'lampiran' => $lampiran,'kop_lampiran' => $kop_lampiran,'jml_param' => $jml_param]);
							$pdf_simpan->setPaper('A4');
							file_put_contents(base_path().'/public/LHU/ori/'.$filename,$pdf_simpan->output());
							// Storage::put('LHU/ori/'.$filename, $pdf->output());
						}else{
							DB::table('tbl_uji_sample')->where('id_sample', $id)->update(array('jml_print_elektro'=>1,'tgl_cetak_lhu' => $date_now));
						}
						
					}else
					{
						//asli cap basah
						DB::table('tbl_uji_sample')->where('id_sample', $id)->update(array('jml_print'=>1,'tgl_cetak_lhu' => $date_now, 'tgl_cetak_asli' => $date_now, 'cetak_asli_by' => $user_id));
					}
				}
				
				return $pdf->download($filename);
			}else{
				return view($form, ['pengajuan'=>$pengajuan, 'param'=>$parameter, 'biaya'=>$biaya,'datasatker'=>$datasatker, 'pelanggan'=>$pelanggan,'dinas'=>$dinas,'total_bayar'=>$total_bayar,'sample'=>$sample,'kop' => $kop,'footer'=>$footer,'footnote' => $footnote,'jabatan_kiri'=>$jabatan_kiri,'jabatan_inggris_kiri'=>$jabatan_inggris_kiri,'nama_kiri'=>$nama_kiri,'jabatan_kanan' => $jabatan_kanan,'jabatan_inggris_kanan' => $jabatan_inggris_kanan,'nama_kanan' => $nama_kanan,'watermark' => $watermark,'judul' => $judul,'sub_judul' => $sub_judul,'tembusan_1' => $tembusan_1,'tembusan_2' => $tembusan_2,'lampiran' => $lampiran,'kop_lampiran' => $kop_lampiran,'jml_param' => $jml_param]);
			}
        }	
	}	
	public function GENT($form_type,$id,$temp){
		
		//dd('SALINAN');	   
	    $pengajuan  = DB::table('tbl_uji_sample')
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

		$tampung_temp = explode("&",$temp);

        if (!empty($pengajuan)) {
			$cek_urutan_lhu = DB::table('tbl_jadwalkomite')->where('id_pengajuan', $pengajuan->id_pengajuan)->orderBy('urutan')->orderBy('id_tr')->get();

			// Cek apakah semua urutan kosong (null atau 0)
			$allOrdersEmpty = $cek_urutan_lhu->every(function ($item) {
				return is_null($item->urutan) || $item->urutan == 0;
			});

		    $select2 = [
				'tbl_jadwalkomite.*',
				'tbl_uji_parameter.kriteria_uji',
				'tbl_uji_parameter.id_sample as id_sample2',
				'tbl_jadwalkomite.akreditasi',
				'tbl_jadwalkomite.subkon',
				'tbl_uji_parameter.jenis'
			];

			$parameter = DB::table('tbl_jadwalkomite')
				->select($select2)
				->leftJoin('tbl_uji_parameter', 'tbl_uji_parameter.id', '=', 'tbl_jadwalkomite.id_param')
				->where('tbl_uji_parameter.id_sample', $id)
				->whereIn('tbl_uji_parameter.jenis', ['0', '3'])
				->when($allOrdersEmpty, function ($query) {
					return $query->orderBy('tbl_uji_parameter.kriteria_uji', 'ASC')
								->orderBy('tbl_jadwalkomite.catatan_analis', 'ASC');
				}, function ($query) {
					return $query->orderBy('tbl_jadwalkomite.urutan', 'ASC');
				})
				->get();
       
			$sample = DB::table('tbl_uji_sample')->where('id_sample',$id)->first();
			$lampiran = DB::table('tbl_file_hasilkalibrasi')->where('kode_sample', $sample->kode_sample)->get();
			//dd($sample);
            $form = '';
            switch ($form_type) {
                case 'hasil_uji':
				 	if($pengajuan->kode_uji == 02){
						if($tampung_temp[0] == 't1'){					
							// salinan elektronik
							$form = 'pengujian/laporan_hasil_ujiA';
						}else
						{
							// salinan cap basah
							$form = 'pengujian/laporan_hasil_uji2A';	
						}	
					}else
					{
						if($tampung_temp[0] == 't1'){				
							// salinan elektronik				
							$form = 'sample/laporan_hasil_ujiA';
						}else
						{
							// salinan cap basah
							$form = 'sample/laporan_hasil_uji2A';	
						}	
					}	
                break;
				case 'hasil_uji2': 
                  if($pengajuan->kode_uji == 02){				
						if($tampung_temp[0] == 't1'){
							// salinan elektronik
							$form = 'pengujian/laporan_hasil_ujiA';
						}else
						{
							// salinan cap basah
							$form = 'pengujian/laporan_hasil_uji2A';	
						}
					}else
					{
						if($tampung_temp[0] == 't1'){
							// salinan elektronik
							$form = 'pengujian/laporan_hasil_ujiA';
						}else
						{
							// salinan cap basah
							$form = 'pengujian/laporan_hasil_uji2A';	
						}  
				    } 
                break;
                case 'penerimaan':
				    if($pengajuan->kode_uji == 02){
                    	$form = 'sample/penawaran';
					}else
					{
						$form = 'pengujian/penawaran';	
					}	
                break;	
            }		

			$temp_kop = DB::table('tbl_kop_surat')->select('kop')->where('id',$tampung_temp[1])->first();
			$kop = 'kop/'.$temp_kop->kop;
			$temp_footer = DB::table('tbl_footer')->select('footer')->where('id',$tampung_temp[2])->first();
			$footer = 'footer/'.$temp_footer->footer;
			$temp_footnote = DB::table('tbl_footnote')->select('footnote')->where('id',$tampung_temp[3])->first();
			$footnote = $temp_footnote->footnote;
			$temp_ttd_kiri = DB::table('tbl_ttd')->select('jabatan','nama','jabatan_inggris','user_id')->where('id',$tampung_temp[4])->first();
			$jabatan_kiri = $temp_ttd_kiri->jabatan;
			$jabatan_inggris_kiri = $temp_ttd_kiri->jabatan_inggris;
			$nama_kiri = $temp_ttd_kiri->nama;
			$user_kiri = $temp_ttd_kiri->user_id;
			$temp_ttd_kanan = DB::table('tbl_ttd')->select('jabatan','nama','jabatan_inggris','user_id')->where('id',$tampung_temp[5])->first();
			$jabatan_kanan = $temp_ttd_kanan->jabatan;
			$jabatan_inggris_kanan = $temp_ttd_kanan->jabatan_inggris;
			$nama_kanan = $temp_ttd_kanan->nama;
			$user_kanan = $temp_ttd_kanan->user_id;
			if($tampung_temp[6] > 0){
				$temp_watermark = DB::table('tbl_watermark')->select('watermark')->where('id',$tampung_temp[6])->first();
				$watermark = 'watermark/'.$temp_watermark->watermark;
			}else{
				$watermark = 'kosong';
			}

			$temp_judul = DB::table('tbl_judul')->select('judul','sub_judul')->where('id',$tampung_temp[7])->first();
			$judul = $temp_judul->judul;
			$sub_judul = $temp_judul->sub_judul;
			$temp_tembusan = DB::table('tbl_tembusan')->select('tembusan_1','tembusan_2')->where('id',$tampung_temp[8])->first();
			$tembusan_1 = $temp_tembusan->tembusan_1;
			$tembusan_2 = $temp_tembusan->tembusan_2;
			if($tampung_temp[9] > 0){
				$temp_kop_lampiran = DB::table('tbl_kop_surat')->select('kop')->where('id',$tampung_temp[9])->first();
				$kop_lampiran = 'kop/'.$temp_kop_lampiran->kop;
			}else{
				$kop_lampiran = 'kosong';
			}		
			$jml_param = $tampung_temp[10];
			
			// dd($form);	
			if($form_type == "hasil_uji" || $form_type == "hasil_uji2"){
				$kode = str_replace("/","_",$sample->kode_lhu);
				$timestamp = date('YmdHis');
				$nama_pelanggan = $pengajuan->company_pengusul;
				$pdf = PDF::loadview($form, ['pengajuan'=>$pengajuan, 'param'=>$parameter, 'biaya'=>$biaya,'datasatker'=>$datasatker, 'pelanggan'=>$pelanggan,'dinas'=>$dinas,'total_bayar'=>$total_bayar,'sample'=>$sample,'kop' => $kop,'footer'=>$footer,'footnote' => $footnote,'jabatan_kiri'=>$jabatan_kiri,'jabatan_inggris_kiri'=>$jabatan_inggris_kiri,'nama_kiri'=>$nama_kiri,'jabatan_kanan' => $jabatan_kanan,'jabatan_inggris_kanan' => $jabatan_inggris_kanan,'nama_kanan' => $nama_kanan,'watermark' => $watermark,'judul' => $judul,'sub_judul' => $sub_judul,'tembusan_1' => $tembusan_1,'tembusan_2' => $tembusan_2,'lampiran' => $lampiran,'kop_lampiran' => $kop_lampiran,'jml_param' => $jml_param]);
				$pdf->setPaper('A4');
				if($sample->kode_lhu == null){
					$filename = 'LHU_preview_'.$timestamp.'_'.$sample->kode_sample.'.pdf';					
				}else{					
					$filename = 'LHU_'.$timestamp.'_'.$kode.'.pdf';					
				}
				file_put_contents(base_path().'/public/LHU/preview/'.$filename,$pdf->output());

				return redirect('preview/'.$filename);
			}else{
				return view($form, ['pengajuan'=>$pengajuan, 'param'=>$parameter, 'biaya'=>$biaya,'datasatker'=>$datasatker, 'pelanggan'=>$pelanggan,'dinas'=>$dinas,'total_bayar'=>$total_bayar,'sample'=>$sample,'kop' => $kop,'footer'=>$footer,'footnote' => $footnote,'jabatan_kiri'=>$jabatan_kiri,'jabatan_inggris_kiri'=>$jabatan_inggris_kiri,'nama_kiri'=>$nama_kiri,'jabatan_kanan' => $jabatan_kanan,'jabatan_inggris_kanan' => $jabatan_inggris_kanan,'nama_kanan' => $nama_kanan,'watermark' => $watermark,'judul' => $judul,'sub_judul' => $sub_judul,'tembusan_1' => $tembusan_1,'tembusan_2' => $tembusan_2,'lampiran' => $lampiran,'kop_lampiran' => $kop_lampiran,'jml_param' => $jml_param]);
			}
        }	
	}
	public function GENTADENDUM($form_type,$id,$temp){
		
		//dd('SALINAN');	   
	    $pengajuan  = DB::table('tbl_uji_sample_adendum')
		->select('tbl_uji_sample_adendum.*','tbl_uji_kalibrasi.*','tbl_uji_kalibrasi.created_at as tgl_order')
		->Join('tbl_uji_kalibrasi', 'tbl_uji_kalibrasi.id_pengajuan', 'tbl_uji_sample_adendum.id_pengajuan')
		->where('tbl_uji_sample_adendum.id_sample_adendum', $id)
		->first();

		$satker     = $pengajuan->id_satker;
		$datasatker  = DB::table('tbl_satuankerja')->where('tbl_satuankerja.id_satker', $satker)->first();

		$tampung_temp = explode("&",$temp);

        //dd($pengajuan);
        if (!empty($pengajuan)) {
		    $select2 = array('tbl_jadwaladendum.*','tbl_uji_parameter.kriteria_uji','tbl_uji_parameter.id_sample as id_sample2','tbl_jadwaladendum.akreditasi','tbl_jadwaladendum.subkon','tbl_uji_parameter.jenis');
		    $parameter = DB::table('tbl_jadwaladendum')
			->select($select2)
			->LeftJoin('tbl_uji_parameter','tbl_uji_parameter.id', '=', 'tbl_jadwaladendum.id_param')
			//->where('tbl_jadwaladendum.id_pengajuan', $pengajuan->id_pengajuan)
			->where('tbl_uji_parameter.id_sample', $id)
			->whereIn('tbl_uji_parameter.jenis', ['0','3'])
			->orderBy('tbl_uji_parameter.kriteria_uji', 'ASC')
			->orderBy('tbl_jadwaladendum.catatan_analis', 'ASC')
			->get();	
       
			$sample = DB::table('tbl_uji_sample_adendum')->selectRaw("*,concat(kode_lhu,'') as kode_lhu")->where('id_sample_adendum',$id)->first();
			// dd($sample);
            $form = '';
				// dd($pengajuan->kode_uji);
			if($tampung_temp[9] == '1'){
				if($tampung_temp[0] == 't1'){
					if($sample->jml_print_elektro == 0){
						$form = '';
						switch ($form_type) {
							case 'hasil_uji':
								if($pengajuan->kode_uji == 02){
									if($tampung_temp[0] == 't1'){
										//asli elektronik
										$form = 'pengujian/laporan_hasil_uji';
									}else
									{
										//asli cap basah
										$form = 'pengujian/laporan_hasil_uji2';	
									}
								}else
								{
									if($tampung_temp[0] == 't1'){
										//asli elektronik
										$form = 'pengujian/laporan_hasil_uji';
									}else
									{
										//asli cap basah
										$form = 'pengujian/laporan_hasil_uji2';	
									}	
								}						
							break;
							case 'hasil_uji2':  
								if($pengajuan->kode_uji == 02){				
									if($tampung_temp[0] == 't1'){
										//salinan elektronik
										$form = 'pengujian/laporan_hasil_ujiA';
									}else
									{
										//asli cap basah
										$form = 'pengujian/laporan_hasil_uji2';	
									}	
								}else
								{
									if($tampung_temp[0] == 't1'){
										//salinan elektronik
										$form = 'pengujian/laporan_hasil_ujiA';
									}else
									{
										//asli cap basah
										$form = 'pengujian/laporan_hasil_uji2';	
									}		
								}	
							break;
							case 'penerimaan':
								if($pengajuan->kode_uji == 02){
									$form = 'sample/penawaran';
								}else
								{
									$form = 'pengujian/penawaran';	
								}	
							break;
							case 'ik':
								$form = 'sample/spk';
							break;
							case 'cetakalat':
								$form = 'sample/cetakalat';
							break;
							case 'ppc':
								$form = 'sample/ppc';
							break;
							case 'prappc':
								$form = 'sample/prappc';
							break;
						}
					}else{
						$form = 'sample/laporan_error';	
					}
				}else{
					if($sample->jml_print == 0){
						$form = '';
						switch ($form_type) {
							case 'hasil_uji':
								if($pengajuan->kode_uji == 02){
									if($tampung_temp[0] == 't1'){
										//asli elektronik
										$form = 'pengujian/laporan_hasil_uji';
									}else
									{
										//asli cap basah
										$form = 'pengujian/laporan_hasil_uji2';	
									}
								}else
								{
									if($tampung_temp[0] == 't1'){
										//asli elektronik
										$form = 'pengujian/laporan_hasil_uji';
									}else
									{
										//asli cap basah
										$form = 'pengujian/laporan_hasil_uji2';	
									}	
								}						
							break;
							case 'hasil_uji2':  
								if($pengajuan->kode_uji == 02){				
									if($tampung_temp[0] == 't1'){
										//salinan elektronik
										$form = 'pengujian/laporan_hasil_ujiA';
									}else
									{
										//asli cap basah
										$form = 'pengujian/laporan_hasil_uji2';	
									}	
								}else
								{
									if($tampung_temp[0] == 't1'){
										//salinan elektronik
										$form = 'pengujian/laporan_hasil_ujiA';
									}else
									{
										//asli cap basah
										$form = 'pengujian/laporan_hasil_uji2';	
									}		
								}	
							break;
							case 'penerimaan':
								if($pengajuan->kode_uji == 02){
									$form = 'sample/penawaran';
								}else
								{
									$form = 'pengujian/penawaran';	
								}	
							break;
							case 'ik':
								$form = 'sample/spk';
							break;
							case 'cetakalat':
								$form = 'sample/cetakalat';
							break;
							case 'ppc':
								$form = 'sample/ppc';
							break;
							case 'prappc':
								$form = 'sample/prappc';
							break;
						}
					}else{
						$form = 'sample/laporan_error';	
					}	
				}
			}else{
				switch ($form_type) {
					case 'hasil_uji':
						 if($pengajuan->kode_uji == 02){
							if($tampung_temp[0] == 't1'){					
								// salinan elektronik
								$form = 'pengujian/laporan_hasil_ujiA';
							}else
							{
								// salinan cap basah
								$form = 'pengujian/laporan_hasil_uji2A';	
							}	
						}else
						{
							if($tampung_temp[0] == 't1'){				
								// salinan elektronik				
								$form = 'sample/laporan_hasil_ujiA';
							}else
							{
								// salinan cap basah
								$form = 'sample/laporan_hasil_uji2A';	
							}	
						}	
					break;
					case 'hasil_uji2': 
					  if($pengajuan->kode_uji == 02){				
							if($tampung_temp[0] == 't1'){
								// salinan elektronik
								$form = 'pengujian/laporan_hasil_ujiA';
							}else
							{
								// salinan cap basah
								$form = 'pengujian/laporan_hasil_uji2A';	
							}
						}else
						{
							if($tampung_temp[0] == 't1'){
								// salinan elektronik
								$form = 'pengujian/laporan_hasil_ujiA';
							}else
							{
								// salinan cap basah
								$form = 'pengujian/laporan_hasil_uji2A';	
							}  
						} 
					break;
					case 'penerimaan':
						if($pengajuan->kode_uji == 02){
							$form = 'sample/penawaran';
						}else
						{
							$form = 'pengujian/penawaran';	
						}	
					break;	
				}	
			}		
			
			$temp_kop = DB::table('tbl_kop_surat')->select('kop')->where('id',$tampung_temp[1])->first();
			$kop = 'kop/'.$temp_kop->kop;
			$temp_footer = DB::table('tbl_footer')->select('footer')->where('id',$tampung_temp[2])->first();
			$footer = 'footer/'.$temp_footer->footer;
			$temp_footnote = DB::table('tbl_footnote')->select('footnote')->where('id',$tampung_temp[3])->first();
			$footnote = $temp_footnote->footnote;
			$temp_ttd_kiri = DB::table('tbl_ttd')->select('jabatan','nama','jabatan_inggris','user_id')->where('id',$tampung_temp[4])->first();
			$jabatan_kiri = $temp_ttd_kiri->jabatan;
			$jabatan_inggris_kiri = $temp_ttd_kiri->jabatan_inggris;
			$nama_kiri = $temp_ttd_kiri->nama;
			$user_kiri = $temp_ttd_kiri->user_id;
			$temp_ttd_kanan = DB::table('tbl_ttd')->select('jabatan','nama','jabatan_inggris','user_id')->where('id',$tampung_temp[5])->first();
			$jabatan_kanan = $temp_ttd_kanan->jabatan;
			$jabatan_inggris_kanan = $temp_ttd_kanan->jabatan_inggris;
			$nama_kanan = $temp_ttd_kanan->nama;
			$user_kanan = $temp_ttd_kanan->user_id;
			if($tampung_temp[6] > 0){
				$temp_watermark = DB::table('tbl_watermark')->select('watermark')->where('id',$tampung_temp[6])->first();
				$watermark = 'watermark/'.$temp_watermark->watermark;
			}else{
				$watermark = 'kosong';
			}

			$temp_judul = DB::table('tbl_judul')->select('judul','sub_judul')->where('id',$tampung_temp[7])->first();
			$judul = $temp_judul->judul;
			$sub_judul = $temp_judul->sub_judul;
			$temp_tembusan = DB::table('tbl_tembusan')->select('tembusan_1','tembusan_2')->where('id',$tampung_temp[8])->first();
			$tembusan_1 = $temp_tembusan->tembusan_1;
			$tembusan_2 = $temp_tembusan->tembusan_2;
			if($tampung_temp[10] > 0){
				$temp_kop_lampiran = DB::table('tbl_kop_surat')->select('kop')->where('id',$tampung_temp[10])->first();
				$kop_lampiran = 'kop/'.$temp_kop_lampiran->kop;
			}else{
				$kop_lampiran = 'kosong';
			}
			$jml_param = $tampung_temp[11];
			
			// dd($form);	
			if($form_type == "hasil_uji" || $form_type == "hasil_uji2"){
				$kode = str_replace("/","_",$sample->kode_lhu);
				$nama_pelanggan = $pengajuan->company_pengusul;
				$pdf = PDF::loadview($form, ['pengajuan'=>$pengajuan, 'param'=>$parameter, 'biaya'=>$biaya,'datasatker'=>$datasatker, 'pelanggan'=>$pelanggan,'dinas'=>$dinas,'total_bayar'=>$total_bayar,'sample'=>$sample,'kop' => $kop,'footer'=>$footer,'footnote' => $footnote,'jabatan_kiri'=>$jabatan_kiri,'jabatan_inggris_kiri'=>$jabatan_inggris_kiri,'nama_kiri'=>$nama_kiri,'jabatan_kanan' => $jabatan_kanan,'jabatan_inggris_kanan' => $jabatan_inggris_kanan,'nama_kanan' => $nama_kanan,'watermark' => $watermark,'judul' => $judul,'sub_judul' => $sub_judul,'tembusan_1' => $tembusan_1,'tembusan_2' => $tembusan_2,'lampiran' => $lampiran,'kop_lampiran' => $kop_lampiran,'jml_param' => $jml_param]);
				$pdf->setPaper('A4');
				if($sample->kode_lhu == null){
					$filename = 'LHU_preview_'.$sample->kode_sample.'.pdf';					
				}else{					
					$filename = 'LHU_'.$kode.'.pdf';					
				}
				
				if($tampung_temp[9] == '1'){
					if($tampung_temp[0] == 't1'){
						if($sample->jml_print_elektro == 0){
							//salinan elektronik
							DB::table('tbl_uji_sample_adendum')->where('id_sample_adendum', $id)->update(array('jml_print_elektro'=>1,'lhu_original'=>$filename, 'lhu_tte_user_kiri' => $user_kiri,'lhu_tte_user_kanan' => $user_kanan));
							DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $sample->id_pengajuan)->update(array('file_lhu_adendum'=>'TTE'));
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
							$pdf_simpan = PDF::loadview($form, ['pengajuan'=>$pengajuan, 'param'=>$parameter, 'biaya'=>$biaya,'datasatker'=>$datasatker, 'pelanggan'=>$pelanggan,'dinas'=>$dinas,'total_bayar'=>$total_bayar,'sample'=>$sample,'kop' => $kop,'footer'=>$footer,'footnote' => $footnote,'jabatan_kiri'=>$jabatan_kiri,'jabatan_inggris_kiri'=>$jabatan_inggris_kiri,'nama_kiri'=>$nama_kiri,'jabatan_kanan' => $jabatan_kanan,'jabatan_inggris_kanan' => $jabatan_inggris_kanan,'nama_kanan' => $nama_kanan,'watermark' => $watermark,'judul' => $judul,'sub_judul' => $sub_judul,'tembusan_1' => $tembusan_1,'tembusan_2' => $tembusan_2,'kop_lampiran' => $kop_lampiran,'jml_param' => $jml_param]);
							$pdf_simpan->setPaper('A4');
							file_put_contents(base_path().'/public/LHU/ori/'.$filename,$pdf_simpan->output());
							// Storage::put('LHU/ori/'.$filename, $pdf->output());
						}else{
							DB::table('tbl_uji_sample_adendum')->where('id_sample', $id)->update(array('jml_print_elektro'=>1));
						}
					}else{
						//asli cap basah
						DB::table('tbl_uji_sample_adendum')->where('id_sample', $id)->update(array('jml_print'=>1));
					}
				}

				return $pdf->download($filename);
			}else{
				return view($form, ['pengajuan'=>$pengajuan, 'param'=>$parameter, 'biaya'=>$biaya,'datasatker'=>$datasatker, 'pelanggan'=>$pelanggan,'dinas'=>$dinas,'total_bayar'=>$total_bayar,'sample'=>$sample,'kop' => $kop,'footer'=>$footer,'footnote' => $footnote,'jabatan_kiri'=>$jabatan_kiri,'jabatan_inggris_kiri'=>$jabatan_inggris_kiri,'nama_kiri'=>$nama_kiri,'jabatan_kanan' => $jabatan_kanan,'jabatan_inggris_kanan' => $jabatan_inggris_kanan,'nama_kanan' => $nama_kanan,'watermark' => $watermark,'judul' => $judul,'sub_judul' => $sub_judul,'tembusan_1' => $tembusan_1,'tembusan_2' => $tembusan_2,'lampiran' => $lampiran,'kop_lampiran' => $kop_lampiran,'jml_param' => $jml_param]);
			}
        }	
	}
	public function billing($id,$bill){
		//dd('asli');
	    $pengajuan  = DB::table('tbl_uji_kalibrasi')
		->where('id_pengajuan', $id)
		->first();
		 
		//dd($pengajuan);
		$satker     = $pengajuan->id_satker;
		$datasatker  = DB::table('tbl_satuankerja')->where('tbl_satuankerja.id_satker', $satker)->first();
		$biaya      = DB::table('tbl_biaya_lain')->where('id_satker', $satker)->whereNull('deleted_at')->get();
       
		$dinas      = DB::table('tbl_satuankerja')->where('id_satker', $satker)->whereNull('deleted_at')->first();
        $pelanggan  = DB::table('tbl_pelanggan')->where('id_pelanggan', $pengajuan->id_kontak_pengusul)->first();

		$total_bayar = DB::table('tbl_uji_parameter')->select(DB::raw('sum(tarif_kriteria_uji) as jml'))
		->Join('tbl_uji_sample', 'tbl_uji_sample.id_sample','=','tbl_uji_parameter.id_sample')
		->where('tbl_uji_parameter.id_pengajuan', $id)->first();
		$total_bayar = $total_bayar->jml;
       
        $no_billing  = DB::table('tbl_billing')->where('kode_billing', $bill)->first();		
		$bayar2  = DB::table('tbl_bayar')->where('no_billing', $bill)->first();
		
		$kop_surat = DB::table('tbl_kop_surat')->where('id_satker', $satker)->where('nama','kop billing')->first();	
		// if($kop_surat){
			$kop = 'kop/'.$kop_surat->kop;
		// }else{
		// 	$kop = null;
		// }
		// dd($kop);		
		
        if (!empty($pengajuan)) {
           	$select2 = array('tbl_uji_parameter.kriteria_uji','tbl_uji_parameter.id_sample as id_sample2','tbl_uji_parameter.tarif_kriteria_uji as harga');
		    $parameter = DB::table('tbl_uji_parameter')
			->select($select2)
			->Join('tbl_uji_sample', 'tbl_uji_sample.id_sample','=','tbl_uji_parameter.id_sample')
			//->Join('tbl_uji_parameter','tbl_uji_parameter.id', '=', 'tbl_jadwalkomite.id_param')
			->where('tbl_uji_parameter.id_pengajuan', $id)
			->get();		
	    //  dd($bayar2);
   	     $form = 'cetak_billing';
		 $pdf = PDF::loadview($form, ['pengajuan'=>$pengajuan,'no_billing'=>$no_billing,'param'=>$parameter, 'tglbayar'=>$bayar2,'datasatker'=>$datasatker, 'pelanggan'=>$pelanggan,'dinas'=>$dinas,'total_bayar'=>$total_bayar,'kop'=>$kop]);
		 $pdf->setPaper('A4');
         $filename = $form.'.pdf';
         return $pdf->download($filename);				
        }	
	}	
	public function cetak($id, $jml){
		$sample = DB::table('tbl_uji_sample')->where('id_sample', $id)->first();
		$kodesample = $sample->kode_sample;
		return view('sample/cetakkode', ['jml'=>$jml,'kodesample'=>$kodesample]);
	}
   	public function cetakall($id, $jml){
		$sample = DB::table('tbl_uji_sample')->where('id_pengajuan', $id)
		->get();
		//$kodesample = $sample->kode_sample;
		//dd($sample);
		return view('sample/cetakkodeall', ['jml'=>$jml,'sample'=>$sample,'sample1'=>$sample1,'sample2'=>$sample2]);
	}	
	public function barcode($id){
         $id = base64_encode($id);
         $pdf = PDF::loadview('barcode', ['kode'=>$id]);
		 //$customPaper = array(0,0,360,360);
         //$pdf->set_paper($customPaper);
         $pdf->setPaper('A4');
         $filename = 'barcode.pdf';
         return $pdf->download($filename);
	}

	public function Simpanpreview(Request $request){
		$id_pengajuan = $request->id_pengajuan;
		$kop = $request->kop;
		$footer = $request->footer;
		$footnote = $request->footnote;
		$ttd_kiri = $request->ttd_kiri;
		$ttd_kanan = $request->ttd_kanan;
		$watermark = $request->watermark;
		$judul = $request->judul;
		$tembusan = $request->tembusan;

		$tambah = $kop.'|'.$footer.'|'.$footnote.'|'.$ttd_kiri.'|'.$ttd_kanan.'|'.$watermark.'|'.$judul.'|'.$tembusan;
		$data 	= array(
				'template_lhu' 	=> $tambah,
		);				
		$save = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($data);

		if($save){
			return redirect()->back()->with('success', 'Data Berhasil');
		}else{
			return redirect()->back()->with('error', 'Data Gagal Disimpan');
		}

	}

	public function preview($filename){
		//dd($filename);
		$path = public_path('LHU/preview/'.$filename);
		
		if (file_exists($path)) {
			return view('previewlhu',["name" => $filename,'status' => '200']);
		}else{
			return view('previewlhu',["name" => 'notfound','status' => '404']);
		}
		
	}

	public function surat_penawaran(Request $request)
	{
		$id = $request->id_pengajuan;
		$id_kop = $request->kop_penawaran;
		$nomor_surat = $request->nomor_surat_penawaran;
		$hal_surat = $request->hal_penawaran;
		$id_isi = $request->isi_penawaran;
		$id_tembusan = $request->tembusan_penawaran;
		$id_keterangan = $request->keterangan_penawaran;
		$id_tte = $request->tte_penawaran;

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
			
			$form = 'pengujian/surat_penawaran';
			
			$kop_surat = DB::table('tbl_kop_surat')->where('id', $id_kop)->first();	
			if ($kop_surat) {
				$kop = 'kop/' . $kop_surat->kop;
			} else {
				$kop = null;
			}
			$isi_surat = DB::table('tbl_isi_surat')->where('id', $id_isi)->first();
			if ($isi_surat) {
				$isi = $isi_surat->isi;
			} else {
				$isi = null;
			}
			$tembusan_surat = DB::table('tbl_tembusan')->where('id', $id_tembusan)->first();
			if ($tembusan_surat) {
				$tembusan_1 = $tembusan_surat->tembusan_1;
				$tembusan_2 = $tembusan_surat->tembusan_2;
			} else {
				$tembusan_1 = null;
				$tembusan_2 = null;
			}
			$keterangan_surat = DB::table('tbl_keterangan_surat')->where('id', $id_keterangan)->first();
			if ($keterangan_surat) {
				$keterangan = $keterangan_surat->keterangan;
			} else {
				$keterangan = null;
			}
			$tte = DB::table('tbl_ttd')->where('id', $id_tte)->first();

			
			return view($form, [
				'pengajuan' => $pengajuan,
				'listalat' => $listalat,
				'param' => $parameter,
				'biaya' => $biaya,
				'datasatker' => $datasatker,
				'jdw' => $jdw,
				'ppc' => $ppc,
				'pelanggan' => $pelanggan, 
				'dinas' => $dinas, 
				'total_bayar' => $total_bayar, 
				'sample' => $sample, 
				'kop' => $kop,
				'isi' => $isi,
				'tembusan_1' => $tembusan_1,
				'tembusan_2' => $tembusan_2,
				'keterangan' => $keterangan,
				'tte' => $tte,
				'nomor_surat' => $nomor_surat,
				'hal_surat' => $hal_surat
			]);
			
		}
	}

	public function kwitansi(Request $request)
	{
		$id = $request->id_pengajuan;
		$id_kop = $request->kop_kwitansi;
		$catatan = $request->catatan_kwitansi;
		$id_tte = $request->tte_kwitansi;
		$layanan = $request->opsiLayanan;

		$pengajuan  = DB::table('tbl_uji_kalibrasi')
			->where('tbl_uji_kalibrasi.id_pengajuan', $id)
			->first();
		$satker     = $pengajuan->id_satker;
		$datasatker  = DB::table('tbl_satuankerja')->where('tbl_satuankerja.id_satker', $satker)->first();
		$pelanggan  = DB::table('tbl_pelanggan')->where('id_pelanggan', $pengajuan->id_kontak_pengusul)->first();

		if (!empty($pengajuan)) {
			$parameter = DB::table('tbl_uji_sample')
				->join('tbl_uji_parameter', 'tbl_uji_parameter.id_sample', '=', 'tbl_uji_sample.id_sample')
				->where('tbl_uji_sample.id_pengajuan', $pengajuan->id_pengajuan)
				->orderBy('tbl_uji_parameter.kriteria_uji', 'ASC')
				->get();
			$sample = DB::table('tbl_uji_sample')->where('id_pengajuan', $pengajuan->id_pengajuan)->get();
			
			$form = 'pengujian/kwitansi';
			
			$kop_surat = DB::table('tbl_kop_surat')->where('id', $id_kop)->first();	
			if ($kop_surat) {
				$kop = 'kop/' . $kop_surat->kop;
			} else {
				$kop = null;
			}
			$temp_ttd_kanan = DB::table('tbl_ttd')->select('jabatan','nama','jabatan_inggris','user_id')->where('id',$id_tte)->first();
			$jabatan_kanan = $temp_ttd_kanan->jabatan;
			$jabatan_inggris_kanan = $temp_ttd_kanan->jabatan_inggris;
			$nama_kanan = $temp_ttd_kanan->nama;
			$user_kanan = $temp_ttd_kanan->user_id;

			$filename = 'Kwitansi_'.$pengajuan->no_berita_acara.'_'.$pengajuan->no_billing.'.pdf';
			if($layanan == 1){		

				if($pengajuan->file_kwitansi == null){
					DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $pengajuan->id_pengajuan)
						->update(
							array(
								'file_kwitansi'=>$filename,
								'tte_kwitansi' => $user_kanan
							)
						);
					// $pdf = PDF::loadview($form, [
					// 	'pengajuan' => $pengajuan,
					// 	'parameter' => $parameter,
					// 	'datasatker' => $datasatker,
					// 	'pelanggan' => $pelanggan, 
					// 	'sample' => $sample, 
					// 	'kop' => $kop,
					// 	'catatan' => $catatan,
					// 	'layanan' => $layanan,
					// 	'jabatan_kanan' => $jabatan_kanan,
					// 	'jabatan_inggris_kanan' => $jabatan_inggris_kanan,
					// 	'nama_kanan' => $nama_kanan
					// ]);
					// $pdf->setPaper('A4');

					//simpan
					$pdf_simpan = PDF::loadview($form, [
						'pengajuan' => $pengajuan,
						'parameter' => $parameter,
						'datasatker' => $datasatker,
						'pelanggan' => $pelanggan, 
						'sample' => $sample, 
						'kop' => $kop,
						'catatan' => $catatan,
						'layanan' => $layanan,
						'jabatan_kanan' => $jabatan_kanan,
						'jabatan_inggris_kanan' => $jabatan_inggris_kanan,
						'nama_kanan' => $nama_kanan
					]);
					$pdf_simpan->setPaper('A4');
					file_put_contents(base_path().'/public/LHU/ori/'.$filename,$pdf_simpan->output());

					$pdf = PDF::loadview($form, [
						'pengajuan' => $pengajuan,
						'parameter' => $parameter,
						'datasatker' => $datasatker,
						'pelanggan' => $pelanggan, 
						'sample' => $sample, 
						'kop' => $kop,
						'catatan' => $catatan,
						'layanan' => $layanan,
						'jabatan_kanan' => $jabatan_kanan,
						'jabatan_inggris_kanan' => $jabatan_inggris_kanan,
						'nama_kanan' => $nama_kanan
					]);
					$pdf->setPaper('A4');
					return $pdf->download($filename);
				}else{
					$form = 'sample/laporan_error';	
					$pdf = PDF::loadview($form);
					return $pdf->download($filename);
				}
			}else{				
				$pdf = PDF::loadview($form, [
					'pengajuan' => $pengajuan,
					'parameter' => $parameter,
					'datasatker' => $datasatker,
					'pelanggan' => $pelanggan, 
					'sample' => $sample, 
					'kop' => $kop,
					'catatan' => $catatan,
					'layanan' => $layanan,
					'jabatan_kanan' => $jabatan_kanan,
					'jabatan_inggris_kanan' => $jabatan_inggris_kanan,
					'nama_kanan' => $nama_kanan
				]);
				$pdf->setPaper('A4');
				return $pdf->download($filename);
			}			
			
		}
	}

}
