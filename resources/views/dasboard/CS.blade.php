@extends('layouts.app')
@section('title','Dashboard Pengujian')
@section('judul_utama','Dashboard')
@section('judul_sub','Pengujian')
<link href="{{url('highcarts/code/css/highcharts.css')}}" rel="stylesheet" type="text/css" />
@section('isi')
<div class="card-body">
	<div class="row">

		<div class="col-lg-3 col-xs-6">
			<!-- small box -->
			<div class="small-box bg-aqua">
				<div class="inner">
					<h3><label id="totalbox1">0</label><sup style="font-size: 20px"></sup></h3>
					<!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox1">0</a></h3> -->

					<p>TOTAL ORDER</p>
				</div>
				<div class="icon">
					<i class="ion ion-bag"></i>
				</div>
				<!-- <a href="{{ route('DataPengajuan') }}" class="small-box-footer">
					<i class="fa fa-arrow-circle-right"></i>
				</a> -->
				<div class="small-box-footer"><br></div>
			</div>
		</div>
		<div class="col-lg-3 col-xs-6">
			<!-- small box -->
			<div class="small-box bg-green">
				<div class="inner">
					<h3><label id="totalbox4">0</label><sup style="font-size: 20px"></sup></h3>
					<!--<font color="white"><h3><a href="{{ route('DataPengajuan') }}" id="totalbox4"></a></h3></font>-->

					<p>TOTAL ORDER SELESAI</p>
				</div>
				<div class="icon">
					<i class="ion ion-bag"></i>
				</div>
				<!-- <a href="{{ route('DataPengajuan') }}/selesai" class="small-box-footer">
					<i class="fa fa-arrow-circle-right"></i>
				</a> -->
				<div class="small-box-footer"><br></div>
			</div>
		</div>
		<div class="col-lg-3 col-xs-6">
			<!-- small box -->
			<div class="small-box bg-yellow">
				<div class="inner">
					<h3><label id="totalbox3">0</label><sup style="font-size: 20px"></sup></h3>
					<!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox3"></a></h3>-->

					<p>TOTAL ORDER PROSES</p>
				</div>
				<div class="icon">
					<i class="fa fa-certificate"></i>
				</div>
				<!-- <a href="{{ route('DataPengajuan') }}/cert" class="small-box-footer">
					<i class="fa fa-arrow-circle-right"></i>
				</a> -->
				<div class="small-box-footer"><br></div>
			</div>
		</div>

	</div>
	<div class="row pt-3"  >
		<div class="col-md-12">
		<form method="get" id="form1" name="form1" action="{{ url('depan') }}">
		<div class="form-group row">
			<div class="col-md-2">
				<label for="jenisPengujian" class="mb-0">
				Jenis Pengujian
				</label>
			</div>
			<div class="col-md-6">
				<select class="ace-select text-dark-m1 bgc-default-l5 bgc-h-warning-l3 brc-default-m3 brc-h-warning-m1" id="jenisPengujian" name="jenisPengujian">
				<option value="All" <?php echo $jenisPengujian=="All"?"selected":""?> >Semua Pengujian</option>
				@foreach ($jns_uji as $s)
				<option value="{{ $s->kode_uji }}" {{ ( $s->kode_uji == $jenisPengujian ) ? 'selected' : '' }} > {{$s->jns_pengujian}}</option>
				@endforeach
				</select>
			</div>
		</div>
		<div class="form-group row">
			<div class="col-md-2">
				<label for="jenisPengujian" class="mb-0">
				User
				</label>
			</div>
			<div class="col-md-6">
				<select class="ace-select text-dark-m1 bgc-default-l5 bgc-h-warning-l3 brc-default-m3 brc-h-warning-m1" id="listuser" name="listuser">
					<option value="All" <?php echo $listuser=="All"?"selected":""?> >Semua Users</option>
					@foreach ($list_orang as $row)
					<option value="{{ base64_encode($row->id) }}" {{ ( base64_encode($row->id) == $listuser ) ? 'selected' : '' }} > {{$row->name}}</option>
					@endforeach
				</select>
			</div>
		</div>
          <div class="form-group row">
            <div class="col-md-2">
              <label for="based-on" class="mb-0">
                Berdasarkan
              </label>
            </div>
            <div class="col-md-6">
              <select class="ace-select text-dark-m1 bgc-default-l5 bgc-h-warning-l3 brc-default-m3 brc-h-warning-m1" id="based" name="based">
                <option value="pengajuan" <?php echo $based=="pengajuan"?"selected":""?> >Tanggal Pengajuan</option>
                <option value="mulai" <?php echo $based=="mulai"?"selected":""?> >Tanggal Mulai</option>
              </select>
            </div>
          </div>
          <div class="form-group row">
            <div class="col-md-2">
                <label for="tgl1" class="mb-0">
                  Tanggal
                </label>
            </div>
            <div class="col-md-6">
              <div class="input-group">
                <input class="form-control tgl datepicker" name="tgl1" id="tgl1" placeholder="Tgl Mulai"  type="text" value="{{$tgl1}}" > 
                <span class="input-group-text">s/d</span>
                <input class="form-control tgl datepicker" name="tgl2" id="tgl2" placeholder="Tgl Selesai"  type="text"  value="{{$tgl2}}" > 
              </div>
            </div>
          </div>
          <div class="form-group row">
            <div class="offset-md-2 col-md-10 text-nowrap">
              <button class="btn btn-outline-primary" type="button" id="btnFilter">
              <i class="fa fa-search mr-1"></i>
              Filter
            </button>

            <button class="btn btn-outline-secondary" type="button"  id="btnExcel">
              <i class="fa fa-file-excel mr-1"></i>
              Excel
            </button>
            <button class="btn btn-outline-secondary" type="button"  id="btnExcelCancel">
              <i class="fa fa-file-excel mr-1"></i>
              Excel Cancel Order
            </button>
			<button class="btn btn-outline-secondary" type="button"  id="btnPdf">
					<i class="fa fa-file-pdf mr-1"></i> PDF
				</button>

            <button class="btn btn-outline-secondary" type="button"  id="btnRekapLab">
              <i class="fa fa-file-excel mr-1"></i>
              Laporan Rekap Lab
            </button>

            <button class="btn btn-outline-secondary" type="button"  id="btnRekapSample">
              <i class="fa fa-file-excel mr-1"></i>
              Laporan Rekap Sample
            </button>

            <button class="btn btn-outline-secondary" type="button"  id="btnRekap">
              <i class="fa fa-file-excel mr-1"></i>
              Laporan Rekap
            </button>
            </div>
          </div>
          </form>
		</div>
	</div>
	<div class="row pt-3"  >
		

		<div class="col-md-12">
			<div class="table-responsive">
				<table id="example88" class="d-style w-100 table text-dark-m1 text-95 border-y-1 brc-black-tp11 collapsed dtr-table">
					<thead>
						<tr>
							<th class="td-toggle-details border-0 bgc-white shadow-sm"></th>
							<th style="text-align:center; width:4%">No.</th>
							<th style="text-align:center; width:5%">Nomor Order<br>No. Internal</th>
							<th style="text-align:center; width:5%">Nama Pelanggan</th>
							<th style="text-align:center; width:17%">Tanggal Pengajuan</th>
							<th style="text-align:center; width:17%">Jenis Pengujian</th>
							<th style="text-align:center; width:17%">Keterangan Uji</th>
							<th style="text-align:center; width:17%">Jenis Tarif</th>
							<!-- <th style="text-align:center; width:17%">Tgl Mulai</th> -->
							<th style="text-align:center; width:10%">Billing</th>
							<th style="text-align:center; width:17%">TTE</th>
							<th style="text-align:center; width:20%">Status Terakhir</th>
							<!-- <th style="text-align:center; width:10%">SLA/Waktu Selesai</th> -->

							<th style="text-align:center; width:7%">Detail</th>
						</tr>
					</thead>
					<tbody class="pos-rel">
						<?php

							// --- 1. Helper Functions (Logic Tidak Diubah) ---

							/**
							 * Menghitung waktu kerja (SLA) dengan mempertimbangkan hari libur/akhir pekan.
							 */
							// $hitungSLA = function($n) {
							// 	// SLA thresholds (konversi jam -> menit)
							// 	$w_full = $n->waktu * 60;
							// 	$w1 = $w_full * 0.5; // 50%
							// 	$w2 = $w_full * 0.3; // 30%
							// 	$w3 = $w_full * 0.2; // 20%

							// 	$start = \Carbon\Carbon::parse($n->start);
							// 	$end   = ($n->stat == 1) ? \Carbon\Carbon::now() : \Carbon\Carbon::parse($n->end);

							// 	// safeguard
							// 	if ($end->lt($start)) {
							// 		$end = $start->copy();
							// 	}

							// 	$period = \Carbon\CarbonPeriod::create($start->copy(), '1 day', $end->copy());
							// 	$holiday = new \Grei\TanggalMerah();
							// 	$totalMinutes = 0;

							// 	foreach ($period as $day) {
							// 		// skip weekend
							// 		if ($day->isWeekend()) continue;

							// 		// skip tanggal merah
							// 		$holiday->set_date($day->format('Ymd'));
							// 		if ($holiday->is_holiday()) continue;

							// 		// tentukan batas per-hari
							// 		$dayStart = $day->copy()->startOfDay();
							// 		$dayEnd   = $day->copy()->endOfDay();

							// 		if ($day->isSameDay($start)) $dayStart = $start->copy();
							// 		if ($day->isSameDay($end))   $dayEnd   = $end->copy();

							// 		if ($dayEnd->greaterThan($dayStart)) {
							// 			// pastikan hitung dari start ke end (positif)
							// 			$minutes = max(0, $dayStart->diffInMinutes($dayEnd));
							// 			$totalMinutes += $minutes;
							// 		}
							// 	}

							// 	// format durasi
							// 	$totalMinutes = max(0, (int) $totalMinutes);
							// 	$days    = intdiv($totalMinutes, 1440);
							// 	$sisa    = $totalMinutes % 1440;
							// 	$hours   = intdiv($sisa, 60);
							// 	$minutes = $sisa % 60;

							// 	if ($days > 0) {
							// 		$durasiText = "{$days} Hari {$hours} Jam {$minutes} Menit";
							// 	} elseif ($hours > 0) {
							// 		$durasiText = "{$hours} Jam {$minutes} Menit";
							// 	} else {
							// 		$durasiText = "{$minutes} Menit";
							// 	}

							// 	// warna SLA (mempertahankan logic asli Anda: totalMinutes dibandingkan dengan w_full, w1, w2, w3)
							// 	// Walaupun logic aslinya (w1 > w2 > w3) agak aneh untuk penentuan warna, kami pertahankan.
							// 	if ($totalMinutes > $w_full) {
							// 		$style = "background-color:red;color:white;";
							// 	} elseif ($totalMinutes < $w1 && $totalMinutes > $w2 && $totalMinutes > $w3) {
							// 		$style = "background-color:yellow;color:red;";
							// 	} elseif ($totalMinutes < $w1 && $totalMinutes < $w2 && $totalMinutes > $w3) {
							// 		$style = "background-color:green;color:white;";
							// 	} else {
							// 		$style = "";
							// 	}

							// 	return "<div style='{$style}'>" . $n->waktu . " / " . $durasiText . "</div>";
							// };

							/**
							 * Menentukan URL view yang benar (Logic tidak diubah).
							 */
							$getViewUrl = function($n) {
								if ($n->status == 0) return URL('sample/' . $n->id_pengajuan);
								
								$baseURL = 'DataPengajuan';
								switch ($n->jns_pengujian) {
									case "Pengujian":
									case "Sampling dan Pengujian":
										return URL("{$baseURL}/view/" . $n->id_pengajuan);
									case "Kalibrasi":
										return URL("{$baseURL}3/view/" . $n->id_pengajuan);
									case "Sertifikasi":
										return URL("{$baseURL}4/view/" . $n->id_pengajuan);
									case "Pelatihan":
										return URL("{$baseURL}5/view/" . $n->id_pengajuan);
									case "Inspeksi Teknis":
										return URL("{$baseURL}6/view/" . $n->id_pengajuan);
									case "Teknologi Proses dan Mesin":
										return URL("{$baseURL}7/view/" . $n->id_pengajuan);
									case "Konsultasi":
										return URL("{$baseURL}8/view/" . $n->id_pengajuan);
									case "Inkubator Bisnis":
										return URL("{$baseURL}9/view/" . $n->id_pengajuan);
									case "Teknologi Informasi":
										return URL("{$baseURL}10/view/" . $n->id_pengajuan);
									case "Rancang Bangun":
										return URL("{$baseURL}11/view/" . $n->id_pengajuan);
									case "GRK":
										return URL('grk/view/' . $n->id_pengajuan);
									default: // Jasa lainya
										return URL("{$baseURL}12/view/" . $n->id_pengajuan);
								}
							};

							// --- 2. Pre-fetching Data (Peningkatan Efisiensi KRUSIAL) ---

							$tte_status_data = [];
							// $internal_number_indices = [];

							// if (!empty($pengajuan)) {
							// 	// Ambil semua ID yang diperlukan
							// 	$pengajuanIds = array_column(json_decode(json_encode($pengajuan)), 'id_pengajuan');

							// 	// 2.1. Optimasi Status TTE (Menggantikan query DB di dalam loop)
							// 	$tte_status_data = \DB::table('tbl_uji_sample')
							// 		->select('id_pengajuan', \DB::raw("
							// 			CASE 
							// 				WHEN (COUNT(*) = 0 OR SUM(CASE WHEN lhu_tte_user_kanan IS NULL THEN 1 ELSE 0 END) = COUNT(*)) THEN 'Tidak TTE'
							// 				WHEN SUM(CASE WHEN status_tte_kanan > 0 THEN 1 ELSE 0 END) = SUM(CASE WHEN lhu_tte_user_kanan IS NOT NULL THEN 1 ELSE 0 END) THEN CONCAT('Sudah TTE ', SUM(CASE WHEN status_tte_kanan > 0 THEN 1 ELSE 0 END), ' Sample dari ', COUNT(*))
							// 				ELSE 'Proses TTE'
							// 			END AS cek
							// 		"))
							// 		->whereIn('id_pengajuan', $pengajuanIds)
							// 		->groupBy('id_pengajuan')
							// 		->pluck('cek', 'id_pengajuan')
							// 		->toArray();

							// 	// 2.2. Optimasi Perhitungan Indeks Nomor Internal (Menggantikan query DB tbl_uji_kalibrasi di dalam loop)
							// 	$submissions_by_date = [];

							// 	// Kelompokkan data yang sudah ada berdasarkan tanggal
							// 	foreach ($pengajuan as $n) {
							// 		$tgl_order = date("Y-m-d", strtotime($n->created_at_kalibrasi));
							// 		if (!isset($submissions_by_date[$tgl_order])) {
							// 			$submissions_by_date[$tgl_order] = [];
							// 		}
							// 		// Gunakan ID sebagai kunci, ini mempertahankan logic ORDER BY id_pengajuan ASC
							// 		$submissions_by_date[$tgl_order][$n->id_pengajuan] = $n;
							// 	}

							// 	// Hitung indeks urutan (increment)
							// 	foreach ($submissions_by_date as $submissions) {
							// 		ksort($submissions); // Sort by key (id_pengajuan) to maintain original logic
							// 		$index = 1;
							// 		foreach (array_keys($submissions) as $id) {
							// 			$kode_ba_parse = $index++;
							// 			$pjg = strlen($kode_ba_parse);
										
							// 			// Logika padding 0000 (tidak diubah)
							// 			$inc = match ($pjg) {
							// 				1 => "000" . $kode_ba_parse,
							// 				2 => "00" . $kode_ba_parse,
							// 				3 => "0" . $kode_ba_parse,
							// 				default => $kode_ba_parse,
							// 			};
							// 			$internal_number_indices[$id] = $inc;
							// 		}
							// 	}
							// }

							// --- Ambil semua tanggal unik dulu ---
							$tanggalKalibrasi = $pengajuan->pluck('created_at_kalibrasi')->map(fn($t) => date('Y-m-d', strtotime($t)))->unique();

							// --- Query semua data inc_no_order sekaligus ---
							$incNoOrders = DB::table('tbl_uji_kalibrasi')
								->selectRaw("id_pengajuan, DATE_FORMAT(created_at, '%Y-%m-%d') as created")
								->whereIn(DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d')"), $tanggalKalibrasi)
								->orderBy('id_pengajuan', 'asc')
								->get()
								->groupBy('created'); // hasil per tanggal

							// --- 3. Main Table Loop (Dibersihkan) ---

							$i = 1;
							
							if (!empty($pengajuan)) {
								foreach ($pengajuan as $n) {
									
									// --- Status Akhir (Logic tidak diubah) ---
									$status = $n->aktivitas;
									if ($n->status == 4) $status = "<div style='background-color:green;color:white;'>Sudah Selesai</div>";
									else if ($n->status == 0) $status = "<div style='background-color:red;color:white;'>Draft</div>";
									
									// --- Nomor Internal (Logic tidak diubah) ---
														// $tgl_order = date("Y-m-d",strtotime($n->created_at_kalibrasi));	 
														// $bln = date("m",strtotime($n->created_at_kalibrasi));  
														// $tgl = date("d",strtotime($n->created_at_kalibrasi));  

														// $inc_no_order = DB::table('tbl_uji_kalibrasi')
														// 		->selectRaw("id_pengajuan, DATE_FORMAT(created_at, '%Y-%m-%d') as created")
														// 		->whereRaw("DATE_FORMAT(created_at, '%Y-%m-%d') = '$tgl_order'")                        
														// 		->groupBy('id_pengajuan',DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d')"))
														// 		->orderBy("id_pengajuan", "asc")
														// 		->get();
																
														// $ids = array_column(json_decode(json_encode($inc_no_order)), 'id_pengajuan');
														// $index = array_search($n->id_pengajuan, $ids);

														// $inc_no_order_parse = $index + 1;
														// $pjg = strlen($inc_no_order_parse);

														// if ($pjg == 1) {
														// 	$inc = "000" . $inc_no_order_parse;
														// } else if ($pjg == 2) {
														// 	$inc = "00" . $inc_no_order_parse;
														// } else if ($pjg == 3) {
														// 	$inc = "0" . $inc_no_order_parse;
														// } else {
														// 	$inc = $inc_no_order_parse;
														// }

														// $tanpa_increment_ba = substr($n->no_berita_acara,0,14);		   
														// $tanpa_huruf_depan = substr($tanpa_increment_ba,2);		   

														// if($n->no_berita_acara != null || $n->no_berita_acara != "") {
														// 	$nomor_final_internal = "IN".$tanpa_huruf_depan.$bln.$tgl.$inc;						
														// }else{
														// 	$nomor_final_internal = '';
														// }	

									// --- Nomor Internal ---
									$tglOrder = \Carbon\Carbon::parse($n->created_at_kalibrasi);
									$tgl_order_str = $tglOrder->format('Y-m-d');
									$bln = $tglOrder->format('m');
									$tgl = $tglOrder->format('d');

									// Ambil data inc_no_order dari hasil query di atas
									$incSet = $incNoOrders->get($tgl_order_str, collect());
									$ids = $incSet->pluck('id_pengajuan')->toArray();
									$index = array_search($n->id_pengajuan, $ids);

									$inc = str_pad(($index !== false ? $index + 1 : 0), 4, '0', STR_PAD_LEFT);

									// Nomor internal final
									$nomor_final_internal = '';
									if (!empty($n->no_berita_acara)) {
										$tanpa_increment_ba = substr($n->no_berita_acara, 0, 14);
										$tanpa_huruf_depan = substr($tanpa_increment_ba, 2);
										$nomor_final_internal = "IN{$tanpa_huruf_depan}{$bln}{$tgl}{$inc}";
									}
									// $nomor_final_internal = '';
									// $inc = $internal_number_indices[$n->id_pengajuan] ?? '';
									
									// if ($n->no_berita_acara && $inc) {
									// 	// Ekstraksi tanggal dan bulan dari created_at_kalibrasi
									// 	$bln = date("m", strtotime($n->created_at_kalibrasi));
									// 	$tgl = date("d", strtotime($n->created_at_kalibrasi)); 
										
									// 	// Logika string manipulation yang rumit (dipertahankan)
									// 	$nomor = substr($n->no_berita_acara,2, 18); 
									// 	$nomor_final_internal = '';
										
									// 	// Mendapatkan bagian BA tanpa increment 4 digit terakhir (XX.XXX.XXX.XXX)
									// 	$tanpa_increment_ba = substr($n->no_berita_acara,0,14); 
									// 	$tanpa_huruf_depan = substr($tanpa_increment_ba,2);
										
									// 	// Final string construction (dipertahankan dari logic asli sebelum loop)
									// 	$nomor_final_internal = "IN".$tanpa_huruf_depan.$bln.$tgl.$inc;
									// }

									// --- Billing Link ---
									$billing_html = 'Belum Ada Pembayaran';
									if ($n->no_billing) {
										$link = URL('BA/'.$n->file_billing);
										$link2 = URL('billing/'.$n->id_pengajuan.'/'.$n->no_billing);
										
										if ($n->cara_bayar == 1) { // Simponi billing
											$billing_html = $n->no_billing . '<br><a href="'.$link2.'" target="_blank" download><i class="icon-download-alt"> </i> Download Billing Simponi </a>'; 
										} else { // Other billing (local file)
											$billing_html = '<a href="'.$link.'" target="_blank" download><i class="icon-download-alt"> </i> '.$n->no_billing.' </a>';
										}
									}

									// --- TTE Status dan View URL ---
									$cek_tte_text = $tte_status_data[$n->id_pengajuan] ?? 'Tidak TTE';
									$view = $getViewUrl($n);
										
									// --- Style Row ---
									$bg = ($n->approval_by == \Auth::user()->id && $n->role_id == \Session::get('_ROLEID')) 
										? 'style="background-color: #d1e7dd;"' 
										: '';

									// --- Jenis Pengujian Style ---
									$jenisUji = ($n->jns_pengujian == "Pengujian") 
										? "<div style='background-color:grey;color:white;padding: 2px;'> " . $n->jns_pengujian . "</div>"
										: "<div style='background-color:yellow;color:black;padding: 2px;'> " . $n->jns_pengujian . "</div>";
										
									// --- SLA Status ---
									// $sla = $hitungSLA($n);

									// --- Render Row Menggunakan Sintaks Blade yang Lebih Bersih ---
						?>
							<tr <?= $bg ?>>
								<td class="td-toggle-details pos-rel">
									<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
								</td>
								<td align="center" style="vertical-align: middle;"><?= $i++ ?>.</td>
								<td style="vertical-align: middle;"><?= $n->no_berita_acara ?><br><?= $nomor_final_internal ?></td>
								<td style="vertical-align: middle;"><?= $n->nama_kontak_pengusul ?></td>
								<td style="vertical-align: middle;"><?= $n->created_at_kalibrasi ?></td>
								<td style="vertical-align: middle;"><?= $jenisUji ?></td>
								<td style="vertical-align: middle;"><?= $n->uraian_pengujian ?></td>
								<td style="vertical-align: middle;"><?= $n->jns_tarif ?></td>
								<td style="vertical-align: middle;"><?= $billing_html ?></td>
								<td style="vertical-align: middle;"><?= $cek_tte_text ?></td>
								<td style="vertical-align: middle;"><?= $status ?></td>
								<!-- <td style="vertical-align: middle;"><?php //$sla ?></td> -->
								<td align="center" style="vertical-align: middle;">
									<a href="<?= $view ?>" title="View Pengajuan"><button class="btn btn-xs btn-primary"><i class="fa fa-eye"></i> View</button></a>
								</td>
							</tr>
						<?php
								}
							}
						?>
					</tbody>

				</table>
			</div>						
		</div>

	</div>
</div>
<link href="{{url('assets/datetimepicker/jquery.datetimepicker.css')}}" rel="stylesheet" type="text/css" />
<script src="{{url('assets/datetimepicker/jquery.datetimepicker.js')}}"></script>
<script src="{{ asset('assets/highcharts.js') }}"></script>
<script src="{{ asset('assets/highcharts-more.js') }}"></script>
<script src="{{ asset('assets/solid-gauge.js') }}"></script>
<script src="{{ asset('assets/drilldown.js') }}"></script>
<script type="text/javascript">
	$("#success-alert").hide();
	$("input").attr("autocomplete", "off");
	$('.tgl').datetimepicker({
		dayOfWeekStart : 1,
		changeYear: false,
		timepicker:false,
		scrollInput:false,
		format:'d-m-Y',
		lang:'en',
		maxDate: new Date()
	});

	$(function() {
		$('#example88').dataTable({
			responsive: true
		});
	});

	$('#btnFilter').click(function(){
		document.form1.target = "_self";
		if ($('#export').length) { $('#export').remove(); }
		document.form1.submit();
	});

	$('#btnExcel').click(function(){
		if ($('#export').length) { $('#export').remove(); }
		$('#form1').append('<input type="hidden" id="export" name="export" value="xls" />');
		document.form1.target = "_blank";
		document.form1.submit();
	});
	$('#btnExcelCancel').click(function(){
		if ($('#export').length) { $('#export').remove(); }
		$('#form1').append('<input type="hidden" id="export" name="export" value="xls_cancel" />');
		document.form1.target = "_blank";
		document.form1.submit();
	});
	$('#btnPdf').click(function(){
		if ($('#export').length) { $('#export').remove(); }
		$('#form1').append('<input type="hidden" id="export" name="export" value="pdf" />');
		document.form1.target = "_blank";
		document.form1.submit();
	});
	$('#btnRekapLab').click(function(){
		if ($('#export').length) { $('#export').remove(); }
		$('#form1').append('<input type="hidden" id="export" name="export" value="rekap_lab" />');
		document.form1.target = "_blank";
		document.form1.submit();
	});
	$('#btnRekapSample').click(function(){
		if ($('#export').length) { $('#export').remove(); }
		$('#form1').append('<input type="hidden" id="export" name="export" value="rekap_sample" />');
		document.form1.target = "_blank";
		document.form1.submit();
	});
	$('#btnRekap').click(function(){
		if ($('#export').length) { $('#export').remove(); }
		$('#form1').append('<input type="hidden" id="export" name="export" value="rekap" />');
		document.form1.target = "_blank";
		document.form1.submit();
	});

	
	getJml1();
	getJml2();
	getJml3();
	getJml4();
	//box1 (total request)
	function getJml1() {
		var url = "{{ route('data_request') }}";

		$.ajax({
			data: {
				dataRequest: 'all',
				_token: "{{ csrf_token() }}",
			},
			url: url,
			type: 'POST',
			// dataType:'json',
			error: function(XMLHttpRequest) {
				console.log(XMLHttpRequest);
			},
			success: function(response) {
				if(response!=''){
					$("#totalbox1").text(response);
				}
				
			}
		});
	}

	// box 2 (request disetujui)
	function getJml2() {
		var url = "{{ route('data_request') }}";

		$.ajax({
			data: {
				dataRequest: 'baru',
				_token: "{{ csrf_token() }}",
			},
			url: url,
			type: 'POST',
			// dataType:'json',
			error: function(XMLHttpRequest) {
				console.log(XMLHttpRequest);
			},
			success: function(response) {
				if(response!=''){
					$("#totalbox3").text(response);
				}
				
				//$("#tahun").text(tahun);
			}
		});
	}

	function currencyFormat(num) {
		return 'Rp' + num.toFixed(2).replace(/(\d)(?=(\d{3})+(?!\d))/g, 'Rp.1,')
	}

	//box 4 (waiting)
	function getJml3() {
		var url = "{{ route('data_request') }}";

		$.ajax({
			data: {
				dataRequest: 'selesai',
				_token: "{{ csrf_token() }}",
			},
			url: url,
			type: 'POST',
			// dataType:'json',
			error: function(XMLHttpRequest) {
				console.log(XMLHttpRequest);
			},
			success: function(response) {
				//var response = currencyFormat(response);
				$("#totalbox4").text(response);
			}
		});
	}



	// function getJml4() {
	// 	var url = "{{ route('data_request') }}";

	// 	$.ajax({
	// 		data: {
	// 			dataRequest: 'cert',
	// 			_token: "{{ csrf_token() }}",
	// 		},
	// 		url: url,
	// 		type: 'POST',
	// 		// dataType:'json',
	// 		error: function(XMLHttpRequest) {
	// 			console.log(XMLHttpRequest);
	// 		},
	// 		success: function(response) {

	// 			if(response!=''){
	// 				$("#totalbox3").text(response);
	// 			}
				
	// 		}
	// 	});
	// }
	// function getJml3(){
	//     var url = '';

	//     $.ajax({
	//         url:url,
	//         dataType:'json',
	//         error:function(){
	//             alert("error occured!!!");
	//         },
	//         success:function(data){

	//             $("#totalbox8").text(data[0].Total);
	// 			//$("#tahun").text(tahun);
	//         }
	//     });
	// }
</script>

 
@endsection