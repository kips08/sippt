@extends('layouts/app')
@section('title','Pengujian')
@section('judul_utama','Pengajuan')
@section('judul_sub','Order')


@section('isi')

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

<div class="row pt-3">
	<div class="col-md-12">
		<div class="card">
			<div class="card-header">
				<h5 class="card-title">
				Filter
				</h5>
				<div class="card-toolbar">
					<a href="#" data-action="toggle" class="card-toolbar-btn text-grey-d1">
						<i class="fa fa-chevron-up"></i>
					</a>
				</div>
			</div>
		<div class="card-body">
			<form method="get" id="form1" name="form1" action="{{ route('DataPengajuan'.$no_data) }}">
				<?php $akses = Session::get('_AKSES'); ?>
				@if (Session::get('_LEVEL_NAME') == 'Admin') 
				<div class="form-group row">
					<div class="col-md-2">
						<label for="based-on" class="mb-0">
						Satker
						</label>
					</div>
					<div class="col-md-6">				
						<select class="ace-select text-dark-m1 bgc-default-l5 bgc-h-warning-l3 brc-default-m3 brc-h-warning-m1" id="idsatker" name="idsatker">
							<option value="All" <?php echo $idsatker=="All"?"selected":""?> >Semua Balai</option>
							@foreach ($satker as $s)
							<option value="{{ $s->id_satker }}" <?php echo $s->id_satker == $idsatker?"selected":""?> > {{$s->nama_satker}}</option>
							@endforeach
						</select>
					</div>
				</div>		  	  
				@endif	  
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
						<!-- <button class="btn btn-outline-secondary" type="button"  id="btnExcel">
							<i class="fa fa-file-excel mr-1"></i>
							Excel
						</button>
						<button class="btn btn-outline-secondary" type="button"  id="btnPdf">
							<i class="fa fa-file-pdf mr-1"></i>
							PDF
						</button> -->
					</div>
				</div>
				</form>
			</div>
		</div>
	</div>
</div>  

<div class="row"> 
	<div class="col-lg-4 col-xs-6">
		<!-- small box -->
		<div class="small-box bg-red">
		<div class="inner">
			<h3><label id="totalbox21">{{$order}}</label></h3>
			<!--<h3><a href="{{ route('DataPengajuan') }}" id="totalbox2"></a></h3>-->

			<p>JUMLAH ORDER </p>
		</div>
		<div class="icon">
			<i class="ion-android-people"></i>
		</div>
		<a href="#" class="small-box-footer">
		<i class="fa fa-arrow-circle-right"></i>
		</a>
		</div>
	</div>
	<div class="col-lg-4 col-xs-6">
		<!-- small box -->
		<div class="small-box bg-blue">
		<div class="inner">
			<h3><label id="totalbox11">{{$sample}}</label></h3>
			<!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox1"></a></h3>-->

			<p>JUMLAH SAMPLE</p>
		</div>
		<div class="icon">
			<i class="ion ion-erlenmeyer-flask-bubbles"></i>
		</div>
		<a href="#" class="small-box-footer">
		<i class="fa fa-arrow-circle-right"></i>
		</a>
		</div>
	</div>		  
	<div class="col-lg-4 col-xs-6">          
		<a href="#">
		<div id="container-speed" style="width: 350px; height: 170px; float: left"></div>
		</a>           
		<input type="hidden" value="" name="plan" id="plan">
		<input type="hidden" value="" name="pnbp" id="pnbp">        
	</div>
</div> 

<div class="row">
  
	<div class="col-lg-4 col-xs-6">
	<!-- small box -->
	<div class="small-box bg-green">
		<div class="inner">
			<?php 
			$pnbp = $hasil/1000;
			$pnbp 	= 'Rp '.number_format($pnbp,0,',','.'); ?>
		<h3><label id="totalbox41">{{$pnbp}}</label><sup style="font-size: 20px"></sup></h3> 
			
		<p>Nilai PNBP dalam Ribuan (Rp.)</p>
		</div>
		<div class="icon">
		<i class="ion ion-bag"></i>
		</div>
		<a href="#" class="small-box-footer">
		<i class="fa fa-arrow-circle-right"></i>
		</a>
	</div>
	</div>

	<div class="col-lg-4 col-xs-6"></div>

	<div class="col-lg-4 col-xs-6">
		<table class="d-style w-100 table text-dark-m1 text-95 border-y-1 brc-black-tp11 collapsed dtr-table">
			<thead>
				<tr>              						
					<th style="text-align:left; width:40%">Target</th>
					<th style="text-align:left; width:40%">Actual/Pencapaian</th>	
				</tr>
			</thead>	
		
			<tbody class="pos-rel">
			<?php
			echo '<tr>'; 
			echo '<td style="text-align: left;">'. number_format($target, 0,",",".").'</td>';
			echo '<td style="text-align: left;">'. number_format($hasil, 0,",",".").'</td>'; 
			echo '<tr>';
			?>
			</tbody>
		</table>			  
	</div>
	
</div> 

<div class="card-body">
	<div class='alert alert-info alert-dismissable' id="success-alert">
	
		<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
		<div id="id_text"><b>Welcome</b></div>
	</div>

	<div class="table-responsive">
		<table id="example88" class="table table-bordered table-striped">
			<thead><tr>
				<th style="text-align:center; width:4%">No.</th>
				<th style="text-align:center; width:5%">Nomor Order<br>No. Internal</th>
				<th style="text-align:center; width:17%">Tanggal Pengajuan</th>
				<th style="text-align:center; width:17%">Jenis Pengujian</th>
				<th style="text-align:center; width:17%">Keterangan Uji</th>
				<th style="text-align:center; width:17%">Jenis Tarif</th>
				<th style="text-align:center; width:17%">Tgl Mulai</th>
				<th style="text-align:center; width:20%">Status Terakhir</th>
				<th style="text-align:center; width:10%">SLA/Waktu Selesai</th>
			</tr>
			</thead>
			<tbody>
				<?php 
					$i =1;
					
					if(!empty($pengajuan)){
						foreach($pengajuan as $n){	
							$info = '';
								//$waktu=date_create($n->waktu);
								$w1 = ($n->waktu * 0.5) * 60;
								$w2 = ($n->waktu * 0.3) * 60;
								$w3 = ($n->waktu * 0.2) * 60;
								$date1 = strtotime($n->start);
								if ($n->stat == 1) {
									$sekarang = date('Y-m-d H:i:s');
								} else {
									$sekarang = $n->end;
								}

								$date2 = strtotime($sekarang);
								$diff = abs($date2 - $date1);
								$years = floor($diff / (365 * 60 * 60 * 24));
								$months = floor(($diff - $years * 365 * 60 * 60 * 24) / (30 * 60 * 60 * 24));
								$days = floor(($diff - $years * 365 * 60 * 60 * 24 - $months * 30 * 60 * 60 * 24) / (60 * 60 * 24));
								$hours = floor(($diff - $years * 365 * 60 * 60 * 24 - $months * 30 * 60 * 60 * 24 - $days * 60 * 60 * 24) / (60 * 60));
								$minutes = floor(($diff - $years * 365 * 60 * 60 * 24 - $months * 30 * 60 * 60 * 24 - $days * 60 * 60 * 24 - $hours * 60 * 60) / 60);
								$totalwaktu = $days * 60 * 24 + $hours * 60 + $minutes;
								$lamakerja = round($totalwaktu / 60, 2);

								if ($n->status == 4) {
									$status = "<div style='background-color:green;color:white;'>Sudah Selesai</div>";
									//$view = URL('DataPengajuan/view/' . $n->id_pengajuan);
								} else if ($n->status == 0) {
									$status = "<div style='background-color:red;color:white;'>Draft</div>";
									$view = URL('sample/' . $n->id_pengajuan);
								} else {
									
								$status = $n->aktivitas;
								}

								if ($totalwaktu > $w1 && $totalwaktu > $w2 && $totalwaktu > $w3) {
									$st = "<div style='background-color:red;color:white;'> " . $n->waktu . "/" . $lamakerja . " -Jam</div>";
								} else if ($totalwaktu > $w2 && $totalwaktu < $w1 && $totalwaktu > $w3) {
									$st = "<div style='background-color:yellow;color:red;'> " . $n->waktu . "/" . $lamakerja . " -Jam</div>";
								} else if ($totalwaktu < $w2 && $totalwaktu < $w1 && $totalwaktu > $w3) {
									$st = "<div style='background-color:green;color:white;'> " . $n->waktu . "/" . $lamakerja . " -Jam</div>";
								} else {
									$st = "<div> " . $n->waktu . "/" . $lamakerja . " -Jam</div>";
								}

								if($n->jns_pengujian=="Pengujian"){
									$jenisUji = "<div style='background-color:grey;color:white;padding: 2px;'> " . $n->jns_pengujian . "</div>";
								} else { 
									$jenisUji = "<div style='background-color:yellow;color:black;padding: 2px;'> " . $n->jns_pengujian . "</div>";
								}
						$nomor = substr($n->no_berita_acara,2, 18);  // returns "cde"
						$digit = substr($n->no_berita_acara,17, 3); 
						$digit2 = date("d",strtotime($n->created_at_kalibrasi));	   
						$nomor2 = "IN".$nomor.''.$digit2;
						$digit3 = substr($nomor2,20, 2);
						$nomor3 = substr($nomor2,0, -5);					   
						$digit4 = (int)$digit3 + (int)$digit;
						$nomor4 = $nomor3.''.$digit4;


								echo '<tr>';
								echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
								echo '<td style="vertical-align: middle;">' . $n->no_berita_acara . '<br>'.$nomor4.'</td>';
								echo '<td style="vertical-align: middle;">' . $n->created_at_kalibrasi . '</td>';
								echo '<td style="vertical-align: middle;">' . $jenisUji . '</td>';
								echo '<td style="vertical-align: middle;">' . $n->uraian_pengujian . '</td>';
								echo '<td style="vertical-align: middle;">' . $n->jns_tarif . '</td>';
								echo '<td style="vertical-align: middle;">' . $n->start . '</td>';
								echo '<td style="vertical-align: middle;">' . $status . ' </td>';
								echo '<td style="vertical-align: middle;">' . $st . '</td>';

								echo '</tr>';
						}
					}
				?>
			</tbody>
		
		</table>
	</div>
</div>

<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/highcharts-more.js"></script>
<script src="https://code.highcharts.com/modules/solid-gauge.js"></script>
<script src="https://code.highcharts.com/maps/modules/drilldown.js"></script>
<link href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/base/jquery-ui.css" rel="stylesheet" type="text/css" />
<link href="{{url('assets/datetimepicker/jquery.datetimepicker.css')}}" rel="stylesheet" type="text/css" />
<script src="{{url('assets/datetimepicker/jquery.datetimepicker.js')}}"></script>
	
<script type="text/javascript">
function disableBack() {
    window.history.forward()
}
window.onload = disableBack();
window.onpageshow = function(e) {
    if (e.persisted)
        disableBack();
}
    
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
    $('#example88').dataTable({});
	
	$('#btnFilter').click(function(){
		document.form1.target = "_self";
		if ($('#export').length) { $('#export').remove(); }
		document.form1.submit();
	});
});

$(document).ready(function(){  
	reloadGauge();   
});

function reloadGauge(){
	var plan = <?php echo $target ?? 0; ?>;
	var actual = <?php echo $hasil ?? 0; ?>;
	var tahun = <?php echo date('Y-m-d', strtotime($tgl1)); ?>;
	getgaug(tahun,plan,actual);
}
 
function getgaug(tahun, plan, pnbp){
	var chartype = {
		type: 'solidgauge'
	}
	var chartitle = null
	var chartpane = {
		center: ['50%', '85%'],
		size: '140%',
		startAngle: -90,
		endAngle: 90,
		background: {
			backgroundColor: (Highcharts.theme && Highcharts.theme.background2) || '#EEE',
			innerRadius: '60%',
			outerRadius: '100%',
			shape: 'arc'
		}
	}
	var chartooltip = {
		enabled: false
	}
	var chartyaxis = {
		stops: [
			[0.1, '#55BF3B'], // green
			[0.5, '#DDDF0D'], // yellow
			[0.9, '#DF5353'] // red
		],
		lineWidth: 0,
		minorTickInterval: null,
		tickPixelInterval: 400,
		tickWidth: 0,
		title: {
			y: -70
		},
		labels: {
			y: 16
		}
	}
	var chartplotoptions = {
		solidgauge: {
			dataLabels: {
				y: 5,
				borderWidth: 0,
				useHTML: true
			}
		}
	}
	var gaugeOptions = {
		chart:chartype,
		title: chartitle,
		pane: chartpane,
		tooltip:chartooltip,
		yAxis: chartyaxis,
		plotOptions: chartplotoptions
	};				

	$('#container-speed').highcharts(Highcharts.merge(gaugeOptions, {

		yAxis: {
			min: 0,
			max: plan,
			title: {
				text: 'Target Vs Actual'
			}
		},
		credits: {
			enabled: false
		},
		series: [{
			name: 'Target',
			data: [pnbp],
			dataLabels: {
				format: '<div style="text-align:center"><span style="font-size:25px;color:' +
					((Highcharts.theme && Highcharts.theme.contrastTextColor) || 'black') + '">{y}</span><br/>' +
						'<span style="font-size:12px;color:silver">Juta (Rp.)</span></div>'
			},
			tooltip: {
				valueSuffix: ' Juta (Rp.)'
			}
		}]
	}));
	
	
	var chartitle = {
		text: 'Sumber Pendapatan PNPB'
	}
	// $('#pnpb').highcharts({
	// 	title: chartitle,
	// 	series: treeseries
	// });		
	
}
</script>
@endsection
