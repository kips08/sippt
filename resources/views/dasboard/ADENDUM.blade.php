@extends('layouts.app')
@section('title','Dashboard Transaksi Addendum')
@section('judul_utama','Dashboard')
@section('judul_sub','Transaksi Addendum')
<link href="{{url('highcarts/code/css/highcharts.css')}}" rel="stylesheet" type="text/css" />
@section('isi')
<div class="card-body">
	<div class="row">

		<div class="col-lg-3 col-xs-6">
			<!-- small box -->
			<div class="small-box bg-aqua">
				<div class="inner">
					<!-- <h3><label id="totalbox1"></label></h3> -->
					<h3><a href="#" id="totalbox1">0</a></h3>

					<p>TOTAL ORDER</p>
				</div>
				<div class="icon">
					<i class="ion ion-bag"></i>
				</div>
				<!-- <a href="#" class="small-box-footer">
					<i class="fa fa-arrow-circle-right"></i>
				</a> -->
			</div>
		</div>
		<div class="col-lg-3 col-xs-6">
			<!-- small box -->
			<div class="small-box bg-green">
				<div class="inner">
					<h3><label id="totalbox4">0</label><sup style="font-size: 20px"></sup></h3>
					<!--<font color="white"><h3><a href="#" id="totalbox4"></a></h3></font>-->

					<p>TOTAL ORDER SELESAI</p>
				</div>
				<div class="icon">
					<i class="ion ion-bag"></i>
				</div>
				<!-- <a href="#/selesai" class="small-box-footer">
					<i class="fa fa-arrow-circle-right"></i>
				</a> -->
			</div>
		</div>
		<div class="col-lg-3 col-xs-6">
			<!-- small box -->
			<div class="small-box bg-yellow">
				<div class="inner">
					<h3><label id="totalbox3">0</label><sup style="font-size: 20px"></sup></h3>
					<!-- <h3><a href="#" id="totalbox3"></a></h3>-->

					<p>TOTAL SERTIFIKAT</p>
				</div>
				<div class="icon">
					<i class="fa fa-certificate"></i>
				</div>
				<!-- <a href="#" class="small-box-footer">
					<i class="fa fa-arrow-circle-right"></i>
				</a> -->
			</div>
		</div>

	</div>
	<div class="row pt-3"  >
		<div class="col-md-12">
		<form method="get" id="form1" name="form1" action="{{ url('adendum-lhu') }}">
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
						<th style="text-align:center; width:17%">Tanggal Pengajuan</th>
						<th style="text-align:center; width:17%">Jenis Pengujian</th>
						<th style="text-align:center; width:17%">Keterangan Uji</th>
						<th style="text-align:center; width:17%">Jenis Tarif</th>
						<th style="text-align:center; width:17%">Tgl Mulai</th>
						<!-- <th style="text-align:center; width:20%">Status Terakhir</th> -->
						<th style="text-align:center; width:20%">Status Addendum</th>
						<th style="text-align:center; width:10%">SLA/Waktu Selesai</th>

						<th style="text-align:center; width:7%">Detail</th>
					</tr>
				</thead>
				<tbody class="pos-rel">
					<?php
						$i = 1;

						// CACHE untuk nomor BA per tanggal
						$cacheKodeBA = [];

						if (!empty($pengajuan)) {

							foreach ($pengajuan as $n) {

								/* ----------------------------------------
								* PERSIAPAN TANGGAL
								* ---------------------------------------- */
								$tglOrder = date("Y-m-d", strtotime($n->created_at_kalibrasi));
								$bln = substr($tglOrder, 5, 2);
								$tgl = substr($tglOrder, 8, 2);

								/* ----------------------------------------
								* CACHE QUERY BERAT (HANYA 1x PER TANGGAL)
								* ---------------------------------------- */
								if (!isset($cacheKodeBA[$tglOrder])) {

									$cacheKodeBA[$tglOrder] = DB::table('tbl_uji_kalibrasi')
										->selectRaw("id_pengajuan")
										->whereDate('created_at', $tglOrder)
										->orderBy("id_pengajuan")
										->pluck('id_pengajuan')
										->toArray();
								}

								$ids = $cacheKodeBA[$tglOrder];
								$index = array_search($n->id_pengajuan, $ids);
								$inc = str_pad(($index !== false ? $index + 1 : 1), 4, '0', STR_PAD_LEFT);

								/* ----------------------------------------
								* NOMOR INTERNAL
								* ---------------------------------------- */
								$nomor_final_internal = '';
								if (!empty($n->no_berita_acara)) {
									$nomor_final_internal = "IN" . substr($n->no_berita_acara, 2, 12) . $bln . $tgl . $inc;
								}

								/* ----------------------------------------
								* HITUNG SLA
								* ---------------------------------------- */
								$mulai = strtotime($n->start);
								$akhir = $n->stat == 1 ? time() : strtotime($n->end);

								$diffMenit = intdiv(abs($akhir - $mulai), 60);
								$lamaKerjaJam = round($diffMenit / 60, 2);

								$w1 = $n->waktu * 30;  // 0.5 * 60
								$w2 = $n->waktu * 18;  // 0.3 * 60
								$w3 = $n->waktu * 12;  // 0.2 * 60

								if ($diffMenit > $w1) {
									$st = "<div style='background-color:red;color:white;'>$n->waktu/$lamaKerjaJam -Jam</div>";
								} elseif ($diffMenit > $w2) {
									$st = "<div style='background-color:yellow;color:red;'>$n->waktu/$lamaKerjaJam -Jam</div>";
								} elseif ($diffMenit > $w3) {
									$st = "<div style='background-color:green;color:white;'>$n->waktu/$lamaKerjaJam -Jam</div>";
								} else {
									$st = "<div>$n->waktu/$lamaKerjaJam -Jam</div>";
								}

								/* ----------------------------------------
								* STATUS UTAMA
								* ---------------------------------------- */
								if ($n->status == 4) {
									$status = "<div style='background-color:green;color:white;'>Sudah Selesai</div>";
									$view   = URL('DataPengajuan/adendum/'.$n->id_pengajuan);
								} elseif ($n->status == 0) {
									$status = "<div style='background-color:red;color:white;'>Draft</div>";
									$view   = URL('sample/'.$n->id_pengajuan);
								} else {
									$status = $n->aktivitas;
									$view   = URL('DataPengajuan/adendum/'.$n->id_pengajuan);
								}

								/* ----------------------------------------
								* STATUS ADENDUM
								* ---------------------------------------- */
								if($n->adendum > 5){
									$status_adendum = 'Selesai';
								}else{
									$status_adendum = $n->name_approve
										? "Menunggu Dari <b>$n->name_approve</b>"
										: "";
								}

								/* ----------------------------------------
								* LABEL JENIS UJI
								* ---------------------------------------- */
								$warnaUji = ($n->jns_pengujian == "Pengujian")
									? "background-color:grey;color:white;"
									: "background-color:yellow;color:black;";

								$jenisUji = "<div style='$warnaUji padding:2px;'>$n->jns_pengujian</div>";

								/* ----------------------------------------
								* OUTPUT
								* ---------------------------------------- */
								echo "
								<tr>
									<td class='td-toggle-details pos-rel'><div class='position-lc h-95 ml-1px border-l-3 brc-purple-m1'></div></td>
									<td align='center'>{$i}.</td>
									<td>{$n->no_berita_acara}<br>{$nomor_final_internal}</td>
									<td>{$n->created_at_kalibrasi}</td>
									<td>{$jenisUji}</td>
									<td>{$n->uraian_pengujian}</td>
									<td>{$n->jns_tarif}</td>
									<td>{$n->start}</td>
									
									<td>{$status_adendum}</td>
									<td>{$st}</td>
									<td align='center'>
										<a href='{$view}'><button class='btn btn-xs btn-primary'><i class='fa fa-eye'></i> View</button></a>
									</td>
								</tr>";
								// <td>{$status}</td>

								$i++;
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
	$('#btnPdf').click(function(){
		if ($('#export').length) { $('#export').remove(); }
		$('#form1').append('<input type="hidden" id="export" name="export" value="pdf" />');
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
					$("#totalbox2").text(response);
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



	function getJml4() {
		var url = "{{ route('data_request') }}";

		$.ajax({
			data: {
				dataRequest: 'cert',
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
				
			}
		});
	}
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