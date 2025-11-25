@extends('layouts.app')
@section('title','Dashboard Transaksi')
@section('judul_utama','Dashboard')
@section('judul_sub','Transaksi')
<link href="{{url('highcarts/code/css/highcharts.css')}}" rel="stylesheet" type="text/css" />
<style type="text/css">
	.row * {
		box-sizing: border-box;
	}
	.kotak_judul {
		 border-bottom: 1px solid #fff;
		 padding-bottom: 2px;
		 margin: 0;
	}
	.box-header {
		color: #444;
		display: block;
		padding: 10px;
		position: relative;
	}
	.breadcrumb{
		float:right;
		background:transparent;
	}
</style>
@section('isi')
<div class="card-body">
	<div class="row">
			<div class="col-lg-3 col-xs-6">
			<!-- small box -->
			<div class="small-box bg-blue">
				<div class="inner">
				<h3><label id="totalbox1"></label><sup style="font-size: 20px"></sup></h3>
				<p>TOTAL ORDER</p>
				</div>
				<div class="icon">
				<i class="ion ion-bag ion-2x"></i>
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
				<h3><label id="totalbox2"></label><sup style="font-size: 20px"></sup></h3>
				<!--<font color="white"><h3><a href="{{ route('DataPengajuan') }}" id="totalbox4"></a></h3></font>-->

				<p>TOTAL PNBP(JUTA)</p>
				</div>
				<div class="icon">
				<i class="fa fa-dollar"></i>
				</div>
				<!-- <a href="{{ route('DataPengajuan') }}/dataorder" class="small-box-footer">
				<i class="fa fa-arrow-circle-right"></i>
				</a> -->
				<div class="small-box-footer"><br></div>
			</div>
			</div>
			<div class="col-lg-3 col-xs-6">
			<!-- small box -->
			<div class="small-box bg-yellow">
				<div class="inner">
				<h3><label id="totalbox3"></label><sup style="font-size: 20px"></sup></h3>
				<!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox3"></a></h3>-->

				<p>TOTAL PENDING ORDER</p>
				</div>
				<div class="icon">
				<i class="ion ion-bag ion-2x"></i>
				</div>
				<!-- <a href="{{ route('DataPengajuan') }}/pending" class="small-box-footer">
				<i class="fa fa-arrow-circle-right"></i>
				</a> -->
				<div class="small-box-footer"><br></div>
			</div>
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
					<option value="All" <?php echo $listuser=="All"?"selected":""?> >Semua User</option>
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
			<button class="btn btn-outline-secondary" type="button"  id="btnPdf">
				<i class="fa fa-file-pdf mr-1"></i> PDF
			</button>

			<button class="btn btn-outline-secondary" type="button"  id="btnExcelLaporanBilling">
			<i class="fa fa-file-excel mr-1"></i>
			Laporan Billing
			</button>

			<button class="btn btn-outline-secondary" type="button"  id="btnExcelLaporanBendahara">
			<i class="fa fa-file-excel mr-1"></i>
			Laporan Bendahara Rekap
			</button>

            </div>
            </div>

			
          
          </form>
		</div>
	</div>

  <div class="row">
   <br>
  <br>

		<div class="col-md-12">
          <!-- small box -->
          	<table id="example88" class="d-style w-100 table text-dark-m1 text-95 border-y-1 brc-black-tp11 collapsed dtr-table">
				<thead>
					<tr>
						<th class="td-toggle-details border-0 bgc-white shadow-sm"></th>
						<th style="text-align:center; width:4%">No.</th>
						<th style="text-align:center; width:5%">Nomor Order</th>
						<th style="text-align:center; width:10%">Pelanggan</th>
						<th style="text-align:center; width:10%">Tanggal Pengajuan</th>
						<th style="text-align:center; width:10%">Jenis Pengujian</th>
						<th style="text-align:center; width:10%">Keterangan Uji</th>
						<th style="text-align:center; width:10%">Tgl Mulai</th>
						<th style="text-align:center; width:10%">Billing</th>
						<th style="text-align:center; width:10%">Nominal</th>
						<th style="text-align:center; width:10%">E-Billing</th>
						<th style="text-align:center; width:10%">Status Terakhir</th>
						<!-- <th style="text-align:center; width:10%">SLA/Waktu Selesai</th> -->

						<th style="text-align:center; width:7%">Detail</th>
					</tr>
				</thead>
				<tbody>
					<?php

						// --- 1. Helper Functions (Logic SLA & View URL Tidak Diubah) ---

						/**
						 * Menghitung waktu kerja (SLA). Logic dipertahankan sesuai permintaan.
						 */
						// $hitungSLA = function($n) {
						// 	$w_full = $n->waktu * 60;
						// 	$w1 = $w_full * 0.5; // 50%
						// 	$w2 = $w_full * 0.3; // 30%
						// 	$w3 = $w_full * 0.2; // 20%

						// 	$start = \Carbon\Carbon::parse($n->start);
						// 	$end   = $n->stat == 1 ? \Carbon\Carbon::now() : \Carbon\Carbon::parse($n->end);

						// 	if ($end->lt($start)) $end = $start->copy();

						// 	$period = \Carbon\CarbonPeriod::create($start->copy(), '1 day', $end->copy());
						// 	$holiday = new \Grei\TanggalMerah();
						// 	$totalMinutes = 0;

						// 	foreach ($period as $day) {
						// 		if ($day->isWeekend()) continue;
						// 		$holiday->set_date($day->format('Ymd'));
						// 		if ($holiday->is_holiday()) continue;

						// 		$dayStart = $day->copy()->startOfDay();
						// 		$dayEnd   = $day->copy()->endOfDay();

						// 		if ($day->isSameDay($start)) $dayStart = $start->copy();
						// 		if ($day->isSameDay($end))   $dayEnd   = $end->copy();

						// 		if ($dayEnd->greaterThan($dayStart)) {
						// 			$totalMinutes += max(0, $dayStart->diffInMinutes($dayEnd));
						// 		}
						// 	}

						// 	$totalMinutes = max(0, (int) $totalMinutes);
						// 	$days    = intdiv($totalMinutes, 1440);
						// 	$sisa    = $totalMinutes % 1440;
						// 	$hours   = intdiv($sisa, 60);
						// 	$minutes = $sisa % 60;

						// 	if ($days > 0) $durasiText = "{$days} Hari {$hours} Jam {$minutes} Menit";
						// 	elseif ($hours > 0) $durasiText = "{$hours} Jam {$minutes} Menit";
						// 	else $durasiText = "{$minutes} Menit";

						// 	if ($totalMinutes > $w_full) $style = "background-color:red;color:white;";
						// 	elseif ($totalMinutes < $w1 && $totalMinutes > $w2 && $totalMinutes > $w3) $style = "background-color:yellow;color:red;";
						// 	elseif ($totalMinutes < $w1 && $totalMinutes < $w2 && $totalMinutes > $w3) $style = "background-color:green;color:white;";
						// 	else $style = "";

						// 	return "<div style='{$style}'>" . $n->waktu . " / " . $durasiText . "</div>";
						// };

						/**
						 * Menentukan URL view yang benar (Logic dipertahankan).
						 */
						$getViewUrl = function($n) {
							$baseURL = 'DataPengajuan';
							switch ($n->jns_pengujian) {
								case "Pengujian":
								case "Sampling dan Pengujian":
									$path = "{$baseURL}/view/";
									break;
								case "Kalibrasi":
									$path = "{$baseURL}3/view/";
									break;
								case "Sertifikasi":
									$path = "{$baseURL}4/view/";
									break;
								case "Pelatihan":
									$path = "{$baseURL}5/view/";
									break;
								case "Inspeksi Teknis":
									$path = "{$baseURL}6/view/";
									break;
								case "Teknologi Proses dan Mesin":
									$path = "{$baseURL}7/view/";
									break;
								case "Konsultasi":
									$path = "{$baseURL}8/view/";
									break;
								case "Inkubator Bisnis":
									$path = "{$baseURL}9/view/";
									break;
								case "Teknologi Informasi":
									$path = "{$baseURL}10/view/";
									break;
								case "Rancang Bangun":
									$path = "{$baseURL}11/view/";
									break;
								case "GRK":
									return URL('grk/view/' . $n->id_pengajuan);
								default: // Jasa lainya
									$path = "{$baseURL}12/view/";
									break;
							}
							return URL($path . $n->id_pengajuan);
						};

						// --- 2. Pre-fetching Data (Meningkatkan Efisiensi KRUSIAL) ---

						$billing_status_data = [];
						$today = date("Y-m-d");

						if (!empty($pengajuan)) {
							$billingNumbers = array_column(json_decode(json_encode($pengajuan)), 'no_billing');
							$billingNumbers = array_filter($billingNumbers); // Hanya ambil yang punya no_billing

							if (!empty($billingNumbers)) {
								// Ambil semua data expired billing yang relevan dalam 1 query.
								$billing_records = \DB::table('tbl_billing')
									->select('kode_billing', 'tgl_jam_expired_billing')
									->whereIn('kode_billing', $billingNumbers)
									->orderBy('id', 'DESC')
									->get();
								
								// Kelompokkan data berdasarkan kode_billing, ambil yang terbaru (karena diurutkan DESC)
								$latest_billing = $billing_records->groupBy('kode_billing')->map(function($group) {
									return $group->first(); // Ambil record dengan ID terbesar/terakhir
								});
								
								// Kalkulasi status billing
								foreach ($pengajuan as $n) {
									$kode = $n->no_billing;
									$exp = $latest_billing[$kode] ?? null;

									if ($exp == null && $n->lunas == null) {
										$stat = 'Manual';
									} elseif ($n->lunas != null) {
										$stat = 'Lunas';
									} elseif ($exp != null) {
										$expDate = date("Y-m-d", strtotime($exp->tgl_jam_expired_billing));
										if ($expDate <= $today) {
											$stat = "<div style='background-color:red;color:white;'> Expired</div>";
										} else {
											$stat = date("d-m-Y", strtotime($exp->tgl_jam_expired_billing));
										}
									} else {
										$stat = 'Lunas'; // Default fallback, mengikuti logic asli $n->lunas
									}
									$billing_status_data[$n->id_pengajuan] = $stat;
								}
							}
						}

						// --- 3. Main Table Loop (Dibersihkan) ---

						$i = 1;
						if (!empty($pengajuan)) {
							foreach ($pengajuan as $n) {
								
								// --- Redundansi Dihapus: Perhitungan waktu manual $w1,$w2,$w3, dll dihapus karena hanya dipakai di logic yang sudah di-comment di file lama. ---
								
								// --- Status Akhir (Logic tidak diubah) ---
								$status = $n->aktivitas;
								if ($n->status == 4) {
									$status ="<div style='background-color:green;color:white;'>Sudah Selesai</div>";
								}
								
								// --- View URL (Logic gabungan dipertahankan) ---
								$view = $getViewUrl($n);
								// if ($n->status == 4 && $n->jns_pengujian == "Pengujian") {
								// 	$view = URL('DataPengajuan/view/'.$n->id_pengajuan);
								// } elseif ($n->status == 4 && $n->jns_pengujian != "Pengujian") {
								// 	$view = URL('DataPengajuan3/view/'.$n->id_pengajuan);
								// }
								
								// --- SLA Carbon Status ---
								// $sla = $hitungSLA($n);
								
								// --- Jenis Pengujian Style ---
								$jenisUji = ($n->jns_pengujian == "Pengujian") 
									? "<div style='background-color:grey;color:white;padding: 2px;'> " . $n->jns_pengujian . "</div>"
									: "<div style='background-color:yellow;color:black;padding: 2px;'> " . $n->jns_pengujian . "</div>";

								// --- Billing Link & Nominal ---
								$billing_html = 'Belum Ada Pembayaran';
								$nominal_html = 'Rp ' . number_format($n->total_bayar, 0, ',', '.');
								
								if ($n->no_billing) {
									$link = URL('BA/'.$n->file_billing);
									$billing = URL('billing/'.$n->id_pengajuan.'/'.$n->no_billing);
									$link2 = '<a href="'.$billing.'" target="_blank" download><i class="icon-download-alt"> </i> Download Billing Simponi </a>' ;
									
									if ($n->cara_bayar == 1) { // Simponi billing
										$billing_html = $n->no_billing . '<br>' . $link2;
									} else { // Other billing (local file)
										$billing_html = '<a href="'.$link.'" target="_blank" download><i class="icon-download-alt"> </i> '.$n->no_billing.' </a>';
									}
								}
								
								// --- E-Billing Status (Menggunakan data pre-fetched) ---
								$stat = $billing_status_data[$n->id_pengajuan] ?? 'N/A';
								
								// --- Style Row ---
								$bg = ($n->approval_by == \Auth::user()->id && $n->role_id == \Session::get('_ROLEID')) 
									? 'style="background-color: #d1e7dd;"' 
									: '';

								// --- Render Row ---
								?>
								<tr <?= $bg ?>>
									<td class="td-toggle-details pos-rel">
										<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
									</td>
									<td align="center" style="vertical-align: middle;"><?= $i++ ?>.</td>
									<td style="vertical-align: middle;"><?= $n->no_berita_acara ?></td>
									<td style="vertical-align: middle;"><?= $n->nama_kontak_pengusul ?></td>
									<td style="vertical-align: middle;"><?= $n->created_at_kalibrasi ?></td>
									<td style="vertical-align: middle;"><?= $jenisUji ?></td>
									<td style="vertical-align: middle;"><?= $n->uraian_pengujian ?></td>
									<td style="vertical-align: middle;"><?= $n->start ?></td>
									<td style="vertical-align: middle;"><?= $billing_html ?></td>
									<td style="vertical-align: middle;"><?= $nominal_html ?></td>
									<td style="vertical-align: middle;"><?= $stat ?></td> 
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
	$('#btnPdf').click(function(){
		if ($('#export').length) { $('#export').remove(); }
		$('#form1').append('<input type="hidden" id="export" name="export" value="pdf" />');
		document.form1.target = "_blank";
		document.form1.submit();
	});

	$('#btnExcelLaporanBilling').click(function(){
		if ($('#export').length) { $('#export').remove(); }
		$('#form1').append('<input type="hidden" id="export" name="export" value="laporan_billing" />');
		document.form1.target = "_blank";
		document.form1.submit();
	});

	$('#btnExcelLaporanBendahara').click(function(){
		if ($('#export').length) { $('#export').remove(); }
		$('#form1').append('<input type="hidden" id="export" name="export" value="laporan_bendahara_rekap" />');
		document.form1.target = "_blank";
		document.form1.submit();
	});
	
	$(function() {
		$('#example88').dataTable({responsive:true});
	});

    getJml1();
    getJml2();
    getJml4();


//box1 (total request)
function getJml1(){
    var url = "{{ route('data_request') }}";

    $.ajax({
        data: {dataRequest:'all', _token: "{{ csrf_token() }}",},
        url: url,
        type:'POST',
        // dataType:'json',
        error:function(XMLHttpRequest){
            console.log(XMLHttpRequest);
        },
        success:function(response){
            $("#totalbox1").text(response);
        }
    });
}

// box 2 (request disetujui)
function getJml2(){
    var url = "{{ route('data_request') }}";

    $.ajax({
        data: {dataRequest:'pnpb', _token: "{{ csrf_token() }}",},
        url: url,
        type:'POST',
        // dataType:'json',
        error:function(XMLHttpRequest){
            console.log(XMLHttpRequest);
        },
        success:function(response){

          //  var rp = $.number(response,0, ',' );
		//	$("#totalbox2").text(rp);

			var pnbp = parseFloat(response)/1000000;
			var rp = new Intl.NumberFormat('id-ID').format(pnbp);
			//$('#pnbp').val(pnbp);
			$("#totalbox2").text(rp);
			//$("#tahun").text(tahun);
        }
    });
}
function getJml4(){
    var url = "{{ route('data_request') }}";

    $.ajax({
        data: {dataRequest:'pending', _token: "{{ csrf_token() }}",},
        url: url,
        type:'POST',
        // dataType:'json',
        error:function(XMLHttpRequest){
            console.log(XMLHttpRequest);
        },
        success:function(response){

            $("#totalbox3").text(response);
        }
    });
}
</script>

 
@endsection
