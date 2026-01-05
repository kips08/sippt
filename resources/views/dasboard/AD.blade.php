@extends('layouts.app')
@section('title','Dashboard Transaksi')
@section('judul_utama','Dashboard')
@section('judul_sub','Transaksi')
<link href="{{url('highcarts/code/css/highcharts.css')}}" rel="stylesheet" type="text/css" />
<style>
 .custom2 {
        width: 600px;
        min-height: 400px;
 }
	#flex-con{
		display: flex;
		margin: 10px;
	}
	#f-left{
		flex:1;
	}
	#f-right{
		flex:1;
	}
 </style>
@section('isi')
<?php
// $tll =  DB::table('rpt_uji_kalibrasi')
//             ->distinct()
// 			->where('kode_uji', '01')
//             ->count('rpt_uji_kalibrasi.nama_pelanggan');

?>

	<center>
		<h1>Periode {{$tgl1}} - {{$tgl2}}</h1>
	</center>
	
	<div class="row">
			<div class="col-lg-3 col-xs-6">
				<!-- small box -->
				<div class="small-box" style="background-color: #c9daf8;">
					<div class="inner">
						<!-- <h3><label id="totalbox1"></label></h3> -->
						<h3><label >{{@$dash['data']['order']['all']}}</label></h3>

						<p>TOTAL ORDER</p>
					</div>
					<div class="icon">
						<i class="ion ion-bag"></i>
					</div>
					<hr>
					@if($jenis_insert == 'transaksi')
					<div class="inner">
						<center><h4>SELESAI</h4></center>
						<div class="form-group row" id="flex-con">
							<h4 id="f-left"><label id="">{{@$dash['data']['selesai']['all']}}</label> Order</h4>
							<h4 id="f-right"><label id="">{{@$dash['data']['sert_selesai']['all']}}</label> Sertifikat</h4>
						</div>
					</div>
					<hr>
					<div class="inner" style="color:red;font-weight:bold;">
						<center><h4>BELUM SELESAI</h4></center>
						<div class="form-group row" id="flex-con">
							<h4 id="f-left"><label id="">{{@$dash['data']['belum']['all']}}</label> Order</h4>
							<h4 id="f-right"><label id="">{{@$dash['data']['sert_belum']['all']}}</label> Sertifikat</h4>
						</div>
					</div>
					<hr>
					@endif
					<div class="inner">
						<h1><label >{{@$dash['data']['sample']['all']}}</label></h1>
						<p>SAMPLE</p>
					</div>
					@if($jenis_insert == 'transaksi')
					<!-- <a href="{{ route('DataPengajuan') }}" class="small-box-footer">
						<i class="fa fa-arrow-circle-right"></i>
					</a> -->
					@endif
				</div>
			</div>
			<div class="col-lg-3 col-xs-6">
				<!-- small box -->
				<div class="small-box" style="background-color: #e6b8af;">
					<div class="inner">
						<h3><label >{{@$dash['data']['order']['pengujian']}}</label></h3>
						<!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox1">0</a></h3> -->
						<p>TOTAL PENGUJIAN</p>
					</div>
					<div class="icon">
						<i class="ion ion-bag"></i>
					</div>
					<hr>
					@if($jenis_insert == 'transaksi')
					<div class="inner">
						<center><h4>SELESAI</h4></center>
						<div class="form-group row" id="flex-con">
							<h4 id="f-left"><label id="">{{@$dash['data']['selesai']['pengujian']}}</label> Order</h4>
							<h4 id="f-right"><label id="">{{@$dash['data']['sert_selesai']['pengujian']}}</label> Sertifikat</h4>
						</div>
					</div>
					<hr>
					<div class="inner" style="color:red;font-weight:bold;">
						<center><h4>BELUM SELESAI</h4></center>
						<div class="form-group row" id="flex-con">
							<h4 id="f-left"><label id="">{{@$dash['data']['belum']['pengujian']}}</label> Order</h4>
							<h4 id="f-right"><label id="">{{@$dash['data']['sert_belum']['pengujian']}}</label> Sertifikat</h4>
						</div>
					</div>
					<hr>
					@endif
					<div class="inner">
						<h1><label >{{@$dash['data']['sample']['pengujian']}}</label></h1>
						<p>SAMPLE</p>
					</div>
					@if($jenis_insert == 'transaksi')
					<!-- <a href="{{ route('DataPengajuan1') }}" class="small-box-footer">
						<i class="fa fa-arrow-circle-right"></i>
					</a> -->
					@endif
				</div>
			</div>
			<div class="col-lg-3 col-xs-6">
				<!-- small box -->
				<div class="small-box" style="background-color: #f4cccc;">
					<div class="inner">
						<h3><label >{{@$dash['data']['order']['sampling']}}</label></h3>
						<!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox">0</a></h3> -->

						<p>TOTAL SAMPLING DAN PENGUJIAN</p>
					</div>
					<div class="icon">
						<i class="ion ion-bag"></i>
					</div>
					<hr>
					@if($jenis_insert == 'transaksi')
					<div class="inner">
						<center><h4>SELESAI</h4></center>
						<div class="form-group row" id="flex-con">
							<h4 id="f-left"><label id="">{{@$dash['data']['selesai']['sampling']}}</label> Order</h4>
							<h4 id="f-right"><label id="">{{@$dash['data']['sert_selesai']['sampling']}}</label> Sertifikat</h4>
						</div>
					</div>
					<hr>
					<div class="inner" style="color:red;font-weight:bold;">
						<center><h4>BELUM SELESAI</h4></center>
						<div class="form-group row" id="flex-con">
							<h4 id="f-left"><label id="">{{@$dash['data']['belum']['sampling']}}</label> Order</h4>
							<h4 id="f-right"><label id="">{{@$dash['data']['sert_belum']['sampling']}}</label> Sertifikat</h4>
						</div>
					</div>
					<hr>
					@endif
					<div class="inner">
						<h1><label >{{@$dash['data']['sample']['sampling']}}</label></h1>
						<p>SAMPLE</p>
					</div>
					@if($jenis_insert == 'transaksi')
					<!-- <a href="{{ route('DataPengajuan2') }}" class="small-box-footer">
						<i class="fa fa-arrow-circle-right"></i>
					</a> -->
					@endif
				</div>
			</div>
			<div class="col-lg-3 col-xs-6">
				<!-- small box -->
				<div class="small-box" style="background-color: #fce5cd;">
					<div class="inner">
						<h3><label >{{@$dash['data']['order']['kalibrasi']}}</label></h3>
						<!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox1">0</a></h3> -->

						<p>TOTAL KALIBRASI</p>
					</div>
					<div class="icon">
						<i class="ion ion-bag"></i>
					</div>
					<hr>
					@if($jenis_insert == 'transaksi')
					<div class="inner">
						<center><h4>SELESAI</h4></center>
						<div class="form-group row" id="flex-con">
							<h4 id="f-left"><label id="">{{@$dash['data']['selesai']['kalibrasi']}}</label> Order</h4>
							<h4 id="f-right"><label id="">{{@$dash['data']['sert_selesai']['kalibrasi']}}</label> Sertifikat</h4>
						</div>
					</div>
					<hr>
					<div class="inner" style="color:red;font-weight:bold;">
						<center><h4>BELUM SELESAI</h4></center>
						<div class="form-group row" id="flex-con">
							<h4 id="f-left"><label id="">{{@$dash['data']['belum']['kalibrasi']}}</label> Order</h4>
							<h4 id="f-right"><label id="">{{@$dash['data']['sert_belum']['kalibrasi']}}</label> Sertifikat</h4>
						</div>
					</div>
					<hr>
					@endif
					<div class="inner">
						<h1><label >{{@$dash['data']['sample']['kalibrasi']}}</label></h1>
						<p>SAMPLE</p>
					</div>
					@if($jenis_insert == 'transaksi')
					<!-- <a href="{{ route('DataPengajuan3') }}" class="small-box-footer">
						<i class="fa fa-arrow-circle-right"></i>
					</a> -->
					@endif
				</div>
			</div>
			<div class="col-lg-3 col-xs-6">
				<!-- small box -->
				<div class="small-box" style="background-color: #fff2cc;">
					<div class="inner">
						<h3><label >{{@$dash['data']['order']['sertifikasi']}}</label></h3>
						<!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox1">0</a></h3> -->

						<p>TOTAL SERTIFIKASI</p>
					</div>
					<div class="icon">
						<i class="ion ion-bag"></i>
					</div>
					<hr>
					@if($jenis_insert == 'transaksi')
					<div class="inner">
						<center><h4>SELESAI</h4></center>
						<div class="form-group row" id="flex-con">
							<h4 id="f-left"><label id="">{{@$dash['data']['selesai']['sertifikasi']}}</label> Order</h4>
							<h4 id="f-right"><label id="">{{@$dash['data']['sert_selesai']['sertifikasi']}}</label> Sertifikat</h4>
						</div>
					</div>
					<hr>
					<div class="inner" style="color:red;font-weight:bold;">
						<center><h4>BELUM SELESAI</h4></center>
						<div class="form-group row" id="flex-con">
							<h4 id="f-left"><label id="">{{@$dash['data']['belum']['sertifikasi']}}</label> Order</h4>
							<h4 id="f-right"><label id="">{{@$dash['data']['sert_belum']['sertifikasi']}}</label> Sertifikat</h4>
						</div>
					</div>
					<hr>
					@endif
					<div class="inner">
						<h1><label >{{@$dash['data']['sample']['sertifikasi']}}</label></h1>
						<p>SAMPLE</p>
					</div>
					@if($jenis_insert == 'transaksi')
					<!-- <a href="{{ route('DataPengajuan4') }}" class="small-box-footer">
						<i class="fa fa-arrow-circle-right"></i>
					</a> -->
					@endif
				</div>
			</div>
			<div class="col-lg-3 col-xs-6">
				<!-- small box -->
				<div class="small-box" style="background-color: #d9ead3;">
					<div class="inner">
						<h3><label >{{@$dash['data']['order']['pelatihan']}}</label></h3>
						<!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox1">0</a></h3> -->

						<p>TOTAL PELATIHAN</p>
					</div>
					<div class="icon">
						<i class="ion ion-bag"></i>
					</div>
					<hr>
					@if($jenis_insert == 'transaksi')
					<div class="inner">
						<center><h4>SELESAI</h4></center>
						<div class="form-group row" id="flex-con">
							<h4 id="f-left"><label id="">{{@$dash['data']['selesai']['pelatihan']}}</label> Order</h4>
							<h4 id="f-right"><label id="">{{@$dash['data']['sert_selesai']['pelatihan']}}</label> Sertifikat</h4>
						</div>
					</div>
					<hr>
					<div class="inner" style="color:red;font-weight:bold;">
						<center><h4>BELUM SELESAI</h4></center>
						<div class="form-group row" id="flex-con">
							<h4 id="f-left"><label id="">{{@$dash['data']['belum']['pelatihan']}}</label> Order</h4>
							<h4 id="f-right"><label id="">{{@$dash['data']['sert_belum']['pelatihan']}}</label> Sertifikat</h4>
						</div>
					</div>
					<hr>
					@endif
					<div class="inner">
						<h1><label >{{@$dash['data']['sample']['pelatihan']}}</label></h1>
						<p>SAMPLE</p>
					</div>
					@if($jenis_insert == 'transaksi')
					<!-- <a href="{{ route('DataPengajuan5') }}" class="small-box-footer">
						<i class="fa fa-arrow-circle-right"></i>
					</a> -->
					@endif
				</div>
			</div>
			<div class="col-lg-3 col-xs-6">
				<!-- small box -->
				<div class="small-box" style="background-color: #d0e0e3;">
					<div class="inner">
						<h3><label >{{@$dash['data']['order']['inspeksi']}}</label></h3>
						<!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox1">0</a></h3> -->

						<p>TOTAL INSPEKSI TEKNIS</p>
					</div>
					<div class="icon">
						<i class="ion ion-bag"></i>
					</div>
					<hr>
					@if($jenis_insert == 'transaksi')
					<div class="inner">
						<center><h4>SELESAI</h4></center>
						<div class="form-group row" id="flex-con">
							<h4 id="f-left"><label id="">{{@$dash['data']['selesai']['inspeksi']}}</label> Order</h4>
							<h4 id="f-right"><label id="">{{@$dash['data']['sert_selesai']['inspeksi']}}</label> Sertifikat</h4>
						</div>
					</div>
					<hr>
					<div class="inner" style="color:red;font-weight:bold;">
						<center><h4>BELUM SELESAI</h4></center>
						<div class="form-group row" id="flex-con">
							<h4 id="f-left"><label id="">{{@$dash['data']['belum']['inspeksi']}}</label> Order</h4>
							<h4 id="f-right"><label id="">{{@$dash['data']['sert_belum']['inspeksi']}}</label> Sertifikat</h4>
						</div>
					</div>
					<hr>
					@endif
					<div class="inner">
						<h1><label >{{@$dash['data']['sample']['inspeksi']}}</label></h1>
						<p>SAMPLE</p>
					</div>
					@if($jenis_insert == 'transaksi')
					<!-- <a href="{{ route('DataPengajuan6') }}" class="small-box-footer">
						<i class="fa fa-arrow-circle-right"></i>
					</a> -->
					@endif
				</div>
			</div>
			<div class="col-lg-3 col-xs-6">
				<!-- small box -->
				<div class="small-box" style="background-color: #cfe2f3;">
					<div class="inner">
						<h3><label >{{@$dash['data']['order']['teknologi']}}</label></h3>
						<!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox1">0</a></h3> -->

						<p>TOTAL TEKNOLOGI PROSES DAN MESIN</p>
					</div>
					<div class="icon">
						<i class="ion ion-bag"></i>
					</div>
					<hr>
					@if($jenis_insert == 'transaksi')
					<div class="inner">
						<center><h4>SELESAI</h4></center>
						<div class="form-group row" id="flex-con">
							<h4 id="f-left"><label id="">{{@$dash['data']['selesai']['teknologi']}}</label> Order</h4>
							<h4 id="f-right"><label id="">{{@$dash['data']['sert_selesai']['teknologi']}}</label> Sertifikat</h4>
						</div>
					</div>
					<hr>
					<div class="inner" style="color:red;font-weight:bold;">
						<center><h4>BELUM SELESAI</h4></center>
						<div class="form-group row" id="flex-con">
							<h4 id="f-left"><label id="">{{@$dash['data']['belum']['teknologi']}}</label> Order</h4>
							<h4 id="f-right"><label id="">{{@$dash['data']['sert_belum']['teknologi']}}</label> Sertifikat</h4>
						</div>
					</div>
					<hr>
					@endif
					<div class="inner">
						<h1><label >{{@$dash['data']['sample']['teknologi']}}</label></h1>
						<p>SAMPLE</p>
					</div>
					@if($jenis_insert == 'transaksi')
					<!-- <a href="{{ route('DataPengajuan7') }}" class="small-box-footer">
						<i class="fa fa-arrow-circle-right"></i>
					</a> -->
					@endif
				</div>
			</div>
			<div class="col-lg-3 col-xs-6">
				<!-- small box -->
				<div class="small-box" style="background-color: #d9d2e9;">
					<div class="inner">
						<h3><label >{{@$dash['data']['order']['konsultasi']}}</label></h3>
						<!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox1">0</a></h3> -->

						<p>TOTAL KONSULTASI</p>
					</div>
					<div class="icon">
						<i class="ion ion-bag"></i>
					</div>
					<hr>
					@if($jenis_insert == 'transaksi')
					<div class="inner">
						<center><h4>SELESAI</h4></center>
						<div class="form-group row" id="flex-con">
							<h4 id="f-left"><label id="">{{@$dash['data']['selesai']['konsultasi']}}</label> Order</h4>
							<h4 id="f-right"><label id="">{{@$dash['data']['sert_selesai']['konsultasi']}}</label> Sertifikat</h4>
						</div>
					</div>
					<hr>
					<div class="inner" style="color:red;font-weight:bold;">
						<center><h4>BELUM SELESAI</h4></center>
						<div class="form-group row" id="flex-con">
							<h4 id="f-left"><label id="">{{@$dash['data']['belum']['konsultasi']}}</label> Order</h4>
							<h4 id="f-right"><label id="">{{@$dash['data']['sert_belum']['konsultasi']}}</label> Sertifikat</h4>
						</div>
					</div>
					<hr>
					@endif
					<div class="inner">
						<h1><label >{{@$dash['data']['sample']['konsultasi']}}</label></h1>
						<p>SAMPLE</p>
					</div>
					@if($jenis_insert == 'transaksi')
					<!-- <a href="{{ route('DataPengajuan8') }}" class="small-box-footer">
						<i class="fa fa-arrow-circle-right"></i>
					</a> -->
					@endif
				</div>
			</div>
			<div class="col-lg-3 col-xs-6">
				<!-- small box -->
				<div class="small-box" style="background-color: #f7a783;">
					<div class="inner">
						<h3><label >{{@$dash['data']['order']['inkubator']}}</label></h3>
						<!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox1">0</a></h3> -->

						<p>TOTAL INKUBATOR</p>
					</div>
					<div class="icon">
						<i class="ion ion-bag"></i>
					</div>
					<hr>
					@if($jenis_insert == 'transaksi')
					<div class="inner">
						<center><h4>SELESAI</h4></center>
						<div class="form-group row" id="flex-con">
							<h4 id="f-left"><label id="">{{@$dash['data']['selesai']['inkubator']}}</label> Order</h4>
							<h4 id="f-right"><label id="">{{@$dash['data']['sert_selesai']['inkubator']}}</label> Sertifikat</h4>
						</div>
					</div>
					<hr>
					<div class="inner" style="color:red;font-weight:bold;">
						<center><h4>BELUM SELESAI</h4></center>
						<div class="form-group row" id="flex-con">
							<h4 id="f-left"><label id="">{{@$dash['data']['belum']['inkubator']}}</label> Order</h4>
							<h4 id="f-right"><label id="">{{@$dash['data']['sert_belum']['inkubator']}}</label> Sertifikat</h4>
						</div>
					</div>
					<hr>
					@endif
					<div class="inner">
						<h1><label >{{@$dash['data']['sample']['inkubator']}}</label></h1>
						<p>SAMPLE</p>
					</div>
					@if($jenis_insert == 'transaksi')
					<!-- <a href="{{ route('DataPengajuan9') }}" class="small-box-footer">
						<i class="fa fa-arrow-circle-right"></i>
					</a> -->
					@endif
				</div>
			</div>
			<div class="col-lg-3 col-xs-6">
				<!-- small box -->
				<div class="small-box" style="background-color: #ea9999;">
					<div class="inner">
						<h3><label >{{@$dash['data']['order']['ti']}}</label></h3>
						<!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox1">0</a></h3> -->

						<p>TOTAL TEKNOLOGI INFORMASI</p>
					</div>
					<div class="icon">
						<i class="ion ion-bag"></i>
					</div>
					<hr>
					@if($jenis_insert == 'transaksi')
					<div class="inner">
						<center><h4>SELESAI</h4></center>
						<div class="form-group row" id="flex-con">
							<h4 id="f-left"><label id="">{{@$dash['data']['selesai']['ti']}}</label> Order</h4>
							<h4 id="f-right"><label id="">{{@$dash['data']['sert_selesai']['ti']}}</label> Sertifikat</h4>
						</div>
					</div>
					<hr>
					<div class="inner" style="color:red;font-weight:bold;">
						<center><h4>BELUM SELESAI</h4></center>
						<div class="form-group row" id="flex-con">
							<h4 id="f-left"><label id="">{{@$dash['data']['belum']['ti']}}</label> Order</h4>
							<h4 id="f-right"><label id="">{{@$dash['data']['sert_belum']['ti']}}</label> Sertifikat</h4>
						</div>
					</div>
					<hr>
					@endif
					<div class="inner">
						<h1><label >{{@$dash['data']['sample']['ti']}}</label></h1>
						<p>SAMPLE</p>
					</div>
					@if($jenis_insert == 'transaksi')
					<!-- <a href="{{ route('DataPengajuan10') }}" class="small-box-footer">
						<i class="fa fa-arrow-circle-right"></i>
					</a> -->
					@endif
				</div>
			</div>
			<div class="col-lg-3 col-xs-6">
				<!-- small box -->
				<div class="small-box" style="background-color: #f9cb9c;">
					<div class="inner">
						<h3><label >{{@$dash['data']['order']['lainnya']}}</label></h3>
						<!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox1">0</a></h3> -->

						<p>TOTAL JASA LAINNYA</p>
					</div>
					<div class="icon">
						<i class="ion ion-bag"></i>
					</div>
					<hr>
					@if($jenis_insert == 'transaksi')
					<div class="inner">
						<center><h4>SELESAI</h4></center>
						<div class="form-group row" id="flex-con">
							<h4 id="f-left"><label id="">{{@$dash['data']['selesai']['lainnya']}}</label> Order</h4>
							<h4 id="f-right"><label id="">{{@$dash['data']['sert_selesai']['lainnya']}}</label> Sertifikat</h4>
						</div>
					</div>
					<hr>
					<div class="inner" style="color:red;font-weight:bold;">
						<center><h4>BELUM SELESAI</h4></center>
						<div class="form-group row" id="flex-con">
							<h4 id="f-left"><label id="">{{@$dash['data']['belum']['lainnya']}}</label> Order</h4>
							<h4 id="f-right"><label id="">{{@$dash['data']['sert_belum']['lainnya']}}</label> Sertifikat</h4>
						</div>
					</div>
					<hr>
					@endif
					<div class="inner">
						<h1><label >{{@$dash['data']['sample']['lainnya']}}</label></h1>
						<p>SAMPLE</p>
					</div>
					@if($jenis_insert == 'transaksi')
					<!-- <a href="{{ route('DataPengajuan12') }}" class="small-box-footer">
						<i class="fa fa-arrow-circle-right"></i>
					</a> -->
					@endif
				</div>
			</div>
			<!-- <div class="col-lg-3 col-xs-6">
				
				<div class="small-box" style="background-color: #ffd966;">
					<div class="inner">
						<h3><label >{{@$dash['data']['order']['litbangyasa']}}</label></h3>
						

						<p>TOTAL PELATIHAN</p>
					</div>
					<div class="icon">
						<i class="ion ion-bag"></i>
					</div>
					<hr>
					@if($jenis_insert == 'transaksi')
					<div class="inner">
						<center><h4>SELESAI</h4></center>
						<div class="form-group row" id="flex-con">
							<h4 id="f-left"><label id="">{{@$dash['data']['selesai']['litbangyasa']}}</label> Order</h4>
							<h4 id="f-right"><label id="">{{@$dash['data']['sert_selesai']['litbangyasa']}}</label> Sertifikat</h4>
						</div>
					</div>
					<hr>
					<div class="inner" style="color:red;font-weight:bold;">
						<center><h4>BELUM SELESAI</h4></center>
						<div class="form-group row" id="flex-con">
							<h4 id="f-left"><label id="">{{@$dash['data']['belum']['litbangyasa']}}</label> Order</h4>
							<h4 id="f-right"><label id="">{{@$dash['data']['sert_belum']['litbangyasa']}}</label> Sertifikat</h4>
						</div>
					</div>
					<hr>
					@endif
					<div class="inner">
						<h1><label >{{@$dash['data']['sample']['litbangyasa']}}</label></h1>
						<p>SAMPLE</p>
					</div>
					@if($jenis_insert == 'transaksi')
					<a href="{{ route('DataPengajuan13') }}" class="small-box-footer">
						<i class="fa fa-arrow-circle-right"></i>
					</a>
					@endif
				</div>
			</div> 
			<div class="col-lg-3 col-xs-6">
				<div class="small-box" style="background-color: #8e7cc3;">
					<div class="inner">
						<h3><label >{{@$dash['data']['order']['rbpi']}}</label></h3>

						<p>TOTAL PELATIHAN</p>
					</div>
					<div class="icon">
						<i class="ion ion-bag"></i>
					</div>
					<hr>
					@if($jenis_insert == 'transaksi')
					<div class="inner">
						<center><h4>SELESAI</h4></center>
						<div class="form-group row" id="flex-con">
							<h4 id="f-left"><label id="">{{@$dash['data']['selesai']['rbpi']}}</label> Order</h4>
							<h4 id="f-right"><label id="">{{@$dash['data']['sert_selesai']['rbpi']}}</label> Sertifikat</h4>
						</div>
					</div>
					<hr>
					<div class="inner" style="color:red;font-weight:bold;">
						<center><h4>BELUM SELESAI</h4></center>
						<div class="form-group row" id="flex-con">
							<h4 id="f-left"><label id="">{{@$dash['data']['belum']['rbpi']}}</label> Order</h4>
							<h4 id="f-right"><label id="">{{@$dash['data']['sert_belum']['rbpi']}}</label> Sertifikat</h4>
						</div>
					</div>
					<hr>
					@endif
					<div class="inner">
						<h1><label >{{@$dash['data']['sample']['rbpi']}}</label></h1>
						<p>SAMPLE</p>
					</div>
					@if($jenis_insert == 'transaksi')
					<a href="{{ route('DataPengajuan14') }}" class="small-box-footer">
						<i class="fa fa-arrow-circle-right"></i>
					</a>
					@endif
				</div>
			</div> -->
			<div class="col-lg-3 col-xs-6">
				<!-- small box -->
				<div class="small-box" style="background-color: #a1e982;">
					<div class="inner">
						<h3><label >{{@$dash['data']['order']['rancang']}}</label></h3>
						<!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox1">0</a></h3> -->

						<p>TOTAL RANCANG BANGUN</p>
					</div>
					<div class="icon">
						<i class="ion ion-bag"></i>
					</div>
					<hr>
					@if($jenis_insert == 'transaksi')
					<div class="inner">
						<center><h4>SELESAI</h4></center>
						<div class="form-group row" id="flex-con">
							<h4 id="f-left"><label id="">{{@$dash['data']['selesai']['rancang']}}</label> Order</h4>
							<h4 id="f-right"><label id="">{{@$dash['data']['sert_selesai']['rancang']}}</label> Sertifikat</h4>
						</div>
					</div>
					<hr>
					<div class="inner" style="color:red;font-weight:bold;">
						<center><h4>BELUM SELESAI</h4></center>
						<div class="form-group row" id="flex-con">
							<h4 id="f-left"><label id="">{{@$dash['data']['belum']['rancang']}}</label> Order</h4>
							<h4 id="f-right"><label id="">{{@$dash['data']['sert_belum']['rancang']}}</label> Sertifikat</h4>
						</div>
					</div>
					<hr>
					@endif
					<div class="inner">
						<h1><label >{{@$dash['data']['sample']['rancang']}}</label></h1>
						<p>SAMPLE</p>
					</div>
					@if($jenis_insert == 'transaksi')
					<!-- <a href="{{ route('DataPengajuan11') }}" class="small-box-footer">
						<i class="fa fa-arrow-circle-right"></i>
					</a> -->
					@endif
				</div>
			</div>
			<div class="col-lg-3 col-xs-6">
				<!-- small box -->
				<div class="small-box" style="background-color: #829ae9ff;">
					<div class="inner">
						<h3><label >{{@$dash['data']['order']['uji_profisiensi']}}</label></h3>
						<!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox1">0</a></h3> -->

						<p>TOTAL PENYELENGGARA UJI PROFISIENSI</p>
					</div>
					<div class="icon">
						<i class="ion ion-bag"></i>
					</div>
					<hr>
					@if($jenis_insert == 'transaksi')
					<div class="inner">
						<center><h4>SELESAI</h4></center>
						<div class="form-group row" id="flex-con">
							<h4 id="f-left"><label id="">{{@$dash['data']['selesai']['uji_profisiensi']}}</label> Order</h4>
							<h4 id="f-right"><label id="">{{@$dash['data']['sert_selesai']['uji_profisiensi']}}</label> Sertifikat</h4>
						</div>
					</div>
					<hr>
					<div class="inner" style="color:red;font-weight:bold;">
						<center><h4>BELUM SELESAI</h4></center>
						<div class="form-group row" id="flex-con">
							<h4 id="f-left"><label id="">{{@$dash['data']['belum']['uji_profisiensi']}}</label> Order</h4>
							<h4 id="f-right"><label id="">{{@$dash['data']['sert_belum']['uji_profisiensi']}}</label> Sertifikat</h4>
						</div>
					</div>
					<hr>
					@endif
					<div class="inner">
						<h1><label >{{@$dash['data']['sample']['uji_profisiensi']}}</label></h1>
						<p>SAMPLE</p>
					</div>
					@if($jenis_insert == 'transaksi')
					<!-- <a href="{{ route('DataPengajuan11') }}" class="small-box-footer">
						<i class="fa fa-arrow-circle-right"></i>
					</a> -->
					@endif
				</div>
			</div>
			<div class="col-lg-3 col-xs-6">
				<!-- small box -->
				<div class="small-box" style="background-color: #af83e3ff;">
					<div class="inner">
						<h3><label >{{@$dash['data']['order']['produsen_bahan_acuan']}}</label></h3>
						<!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox1">0</a></h3> -->

						<p>TOTAL PRODUSEN BAHAN ACUAN</p>
					</div>
					<div class="icon">
						<i class="ion ion-bag"></i>
					</div>
					<hr>
					@if($jenis_insert == 'transaksi')
					<div class="inner">
						<center><h4>SELESAI</h4></center>
						<div class="form-group row" id="flex-con">
							<h4 id="f-left"><label id="">{{@$dash['data']['selesai']['produsen_bahan_acuan']}}</label> Order</h4>
							<h4 id="f-right"><label id="">{{@$dash['data']['sert_selesai']['produsen_bahan_acuan']}}</label> Sertifikat</h4>
						</div>
					</div>
					<hr>
					<div class="inner" style="color:red;font-weight:bold;">
						<center><h4>BELUM SELESAI</h4></center>
						<div class="form-group row" id="flex-con">
							<h4 id="f-left"><label id="">{{@$dash['data']['belum']['produsen_bahan_acuan']}}</label> Order</h4>
							<h4 id="f-right"><label id="">{{@$dash['data']['sert_belum']['produsen_bahan_acuan']}}</label> Sertifikat</h4>
						</div>
					</div>
					<hr>
					@endif
					<div class="inner">
						<h1><label >{{@$dash['data']['sample']['produsen_bahan_acuan']}}</label></h1>
						<p>SAMPLE</p>
					</div>
					@if($jenis_insert == 'transaksi')
					<!-- <a href="{{ route('DataPengajuan11') }}" class="small-box-footer">
						<i class="fa fa-arrow-circle-right"></i>
					</a> -->
					@endif
				</div>
			</div>
			<div class="col-lg-3 col-xs-6">
				<!-- small box -->
				<div class="small-box" style="background-color: #d48484ff;">
					<div class="inner">
						<h3><label >{{@$dash['data']['order']['verifikasi']}}</label></h3>
						<!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox1">0</a></h3> -->

						<p>TOTAL VERIFIKASI</p>
					</div>
					<div class="icon">
						<i class="ion ion-bag"></i>
					</div>
					<hr>
					@if($jenis_insert == 'transaksi')
					<div class="inner">
						<center><h4>SELESAI</h4></center>
						<div class="form-group row" id="flex-con">
							<h4 id="f-left"><label id="">{{@$dash['data']['selesai']['verifikasi']}}</label> Order</h4>
							<h4 id="f-right"><label id="">{{@$dash['data']['sert_selesai']['verifikasi']}}</label> Sertifikat</h4>
						</div>
					</div>
					<hr>
					<div class="inner" style="color:red;font-weight:bold;">
						<center><h4>BELUM SELESAI</h4></center>
						<div class="form-group row" id="flex-con">
							<h4 id="f-left"><label id="">{{@$dash['data']['belum']['verifikasi']}}</label> Order</h4>
							<h4 id="f-right"><label id="">{{@$dash['data']['sert_belum']['verifikasi']}}</label> Sertifikat</h4>
						</div>
					</div>
					<hr>
					@endif
					<div class="inner">
						<h1><label >{{@$dash['data']['sample']['verifikasi']}}</label></h1>
						<p>SAMPLE</p>
					</div>
					@if($jenis_insert == 'transaksi')
					<!-- <a href="{{ route('DataPengajuan11') }}" class="small-box-footer">
						<i class="fa fa-arrow-circle-right"></i>
					</a> -->
					@endif
				</div>
			</div>
			<div class="col-lg-3 col-xs-6">
				<!-- small box -->
				<div class="small-box" style="background-color: #5ab334ff;">
					<div class="inner">
						<h3><label >{{@$dash['data']['order']['halal']}}</label></h3>
						<!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox1">0</a></h3> -->

						<p>TOTAL HALAL</p>
					</div>
					<div class="icon">
						<i class="ion ion-bag"></i>
					</div>
					<hr>
					@if($jenis_insert == 'transaksi')
					<div class="inner">
						<center><h4>SELESAI</h4></center>
						<div class="form-group row" id="flex-con">
							<h4 id="f-left"><label id="">{{@$dash['data']['selesai']['halal']}}</label> Order</h4>
							<h4 id="f-right"><label id="">{{@$dash['data']['sert_selesai']['halal']}}</label> Sertifikat</h4>
						</div>
					</div>
					<hr>
					<div class="inner" style="color:red;font-weight:bold;">
						<center><h4>BELUM SELESAI</h4></center>
						<div class="form-group row" id="flex-con">
							<h4 id="f-left"><label id="">{{@$dash['data']['belum']['halal']}}</label> Order</h4>
							<h4 id="f-right"><label id="">{{@$dash['data']['sert_belum']['halal']}}</label> Sertifikat</h4>
						</div>
					</div>
					<hr>
					@endif
					<div class="inner">
						<h1><label >{{@$dash['data']['sample']['halal']}}</label></h1>
						<p>SAMPLE</p>
					</div>
					@if($jenis_insert == 'transaksi')
					<!-- <a href="{{ route('DataPengajuan11') }}" class="small-box-footer">
						<i class="fa fa-arrow-circle-right"></i>
					</a> -->
					@endif
				</div>
			</div>

			<!-- <div class="col-lg-3 col-xs-6">
				//small box
				<div class="small-box bg-green">
					<div class="inner">
						<h3><label id="totalboxx">0</label><sup style="font-size: 20px"></sup></h3>
						//<font color="white"><h3><a href="{{ route('DataPengajuan') }}" id="totalbox4"></a></h3></font>

						<p>TOTAL ORDER SELESAI</p>
					</div>
					<div class="icon">
						<i class="ion ion-bag"></i>
					</div>
					@if($jenis_insert == 'transaksi')
					<a href="{{ route('DataPengajuan') }}/selesai" class="small-box-footer">
						<i class="fa fa-arrow-circle-right"></i>
					</a>
					@endif
				</div>
			</div> -->


	</div>

	<div class="card-body">
		<div class="row pt-3">
			<div class="col-md-12">
			<div class="card">
				<div class="card-header">
					<h5 class="card-title">Filter</h5>
					<div class="card-toolbar">
						<a href="#" data-action="toggle" class="card-toolbar-btn text-grey-d1">
							<i class="fa fa-chevron-up"></i>
						</a>
					</div>
				</div>
				<div class="card-body">
					<form method="get" id="form1" name="form1" action="{{ url('nasional') }}">
						<div class="form-group row">
							<div class="col-md-2">
							<label for="based-on" class="mb-0">
								Jenis
							</label>
							</div>
							<div class="col-md-6">
								<select class="ace-select text-dark-m1 bgc-default-l5 bgc-h-warning-l3 brc-default-m3 brc-h-warning-m1" id="jenis_insert" name="jenis_insert">
									<option value="">--Pilih Jenis--</option>
									<option value="transaksi" <?php echo $jenis_insert=="transaksi"?"selected":""?>>Transaksi</option>
									<option value="api" <?php echo $jenis_insert=="api"?"selected":""?>>API</option>
									<option value="upload" <?php echo $jenis_insert=="upload"?"selected":""?>>Upload Excel</option>
									<option value="semuanon" <?php echo $jenis_insert=="semuanon"?"selected":""?>>Semua (API/Upload)</option>
									<option value="nan" <?php echo $jenis_insert=="nan"?"selected":""?>>Tidak Diketahui (API/Upload)</option>
								</select>
							</div>
						</div>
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
									<option value="order" <?php echo $based=="order"?"selected":""?> >Tanggal Order</option>
									<option value="selesai" <?php echo $based=="selesai"?"selected":""?> >Tanggal Selesai</option>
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
							<button class="btn btn-outline-secondary" type="button"  id="btnExcelSPM">
							<i class="fa fa-file-excel mr-1"></i>
							Excel SPM
							</button>
							<button class="btn btn-outline-secondary" type="button"  id="btnPdf">
							<i class="fa fa-file-pdf mr-1"></i>
							PDF
							</button>
							</div>
						</div>
					</form>
				</div>
			</div>
			</div>
		</div>  
	<br>

	<div class="row"> 

			<div class="col-lg-4 col-xs-6">
				<!-- small box -->
			
			</div>
			<div class="col-lg-4 col-xs-6">
				<!-- small box -->
				
			</div>		  
			<div class="col-lg-4 col-xs-6">         
				
			</div>
	</div>  
  
	@if($jenis_insert == 'transaksi')
		<div class="row">
			<div class="col-lg-4 col-xs-6">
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
						&nbsp;
					</a>
				</div>           
			</div> 
			
			<div class="col-lg-4 col-xs-6">
				<div class="small-box bg-green">
					<div class="inner">
						<?php 
							$pnbp2 = $pnbp/1000;
							$pnbp2 	= 'Rp '.number_format($pnbp,0,',','.'); 
						?>
						<h3><label id="totalbox41">{{$pnbp2}}</label><sup style="font-size: 20px"></sup></h3> 
						<!--<font color="white"><h3><a href="{{ route('DataPengajuan') }}" id="totalbox4"></a></h3></font>-->
						
						<p>Nilai PNBP dalam Ribuan (Rp.)</p>
					</div>
					<div class="icon">
						<i class="ion ion-bag"></i>
					</div>
					<a href="#" class="small-box-footer">
						&nbsp;
					</a>
				</div> 
			</div>
			
			<div class="col-lg-4 col-xs-6">        
				<a href="#">
					<div id="container-speed" style="width: 350px; height: 170px; float: left"></div>
				</a>           
				<input type="hidden" value="" name="plan" id="plan">
				<input type="hidden" value="" name="pnbp" id="pnbp">   

				<table class="d-style w-100 table text-dark-m1 text-95 border-y-1 brc-black-tp11 collapsed dtr-table">
					<thead>
						<tr>              						
							<th style="text-align:left; width:40%;bg-color:blue;">Target</th>
							<th style="text-align:left; width:40%">Actual/Pencapaian</th>
						</tr>
					<tbody class="pos-rel">
						<?php	
							// echo 			   
							// $pnbp3 = $pnbp/1000;
							// $pnbp3 	= 'Rp '.number_format($pnbp,0,',','.');
							$pnbp3 	= number_format($pnbp,0,',','.');
							echo '<tr>'; 
							echo '<td style="text-align: left;">'. number_format($target, 0,",",".").'</td>';
							echo '<td style="text-align: left;">'.$pnbp3.'</td>'; 
							echo '<tr>';
						?>
					</tbody>
				</table>			  
			</div>
		</div> 
	@elseif($jenis_insert == 'api' || $jenis_insert == 'upload' || $jenis_insert == 'semuanon' || $jenis_insert == 'nan')
		<div class="row">
			<div class="col-lg-4 col-xs-6">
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
						&nbsp;
					</a>
				</div>           
			</div> 
			
			<div class="col-lg-4 col-xs-6">
				<div class="small-box bg-green">
					<div class="inner">
						<h3><label id="totalbox41">{{$sample}}</label><sup style="font-size: 20px"></sup></h3> 
						
						<p>JUMLAH SAMPLE</p>
					</div>
					<div class="icon">
						<i class="ion ion-bag"></i>
					</div>
					<a href="#" class="small-box-footer">
						&nbsp;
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
				<div class="small-box bg-green">
					<div class="inner">
						<?php 
							$pnbp2 = $pnbp/1000;
							$pnbp2 	= 'Rp '.number_format($pnbp,0,',','.'); 
						?>
						<h3><label id="totalbox41">{{$pnbp2}}</label><sup style="font-size: 20px"></sup></h3> 
						<!--<font color="white"><h3><a href="{{ route('DataPengajuan') }}" id="totalbox4"></a></h3></font>-->
						
						<p>Nilai PNBP dalam Ribuan (Rp.)</p>
					</div>
					<div class="icon">
						<i class="ion ion-bag"></i>
					</div>
					<a href="#" class="small-box-footer">
						&nbsp;
					</a>
				</div> 
			</div>
			
			<div class="col-lg-4 col-xs-6">
				<div class="small-box bg-red">
					<div class="inner">
						<h3><label id="totalbox21">{{$pelanggan}}</label></h3>
						<!--<h3><a href="{{ route('DataPengajuan') }}" id="totalbox2"></a></h3>-->

						<p>INDUSTRI : {{$pelanggan1}}  || NON INDUSTRI : {{$pelanggan2}} </p>
					</div>
					<div class="icon">
						<i class="ion-android-people"></i>
					</div>
					<a href="#" class="small-box-footer">
						&nbsp;
					</a>
				</div>           
			</div> 
									
			<div class="col-lg-4 col-xs-6">
				<table class="d-style w-100 table text-dark-m1 text-95 border-y-1 brc-black-tp11 collapsed dtr-table">
					<thead>
						<tr>              						
							<th style="text-align:left; width:40%;bg-color:blue;">Target</th>
							<th style="text-align:left; width:40%">Actual/Pencapaian</th>
						</tr>
					<tbody class="pos-rel">
						<?php	
							// echo 			   
							// $pnbp3 = $pnbp/1000;
							// $pnbp3 	= 'Rp '.number_format($pnbp,0,',','.');
							$pnbp3 	= number_format($hasil,0,',','.');
							echo '<tr>'; 
							echo '<td style="text-align: left;">'. number_format($target, 0,",",".").'</td>';
							echo '<td style="text-align: left;">'.$pnbp3.'</td>'; 
							echo '<tr>';
						?>
					</tbody>
				</table>			  
			</div>
		</div> 
	@else
	@endif

	@if($jenis_insert == 'transaksi')
		<div class="row pt-3">
			<div class="col-md-12">
				<div class="table-responsive">
					<table id="example89" class="d-style w-100 table text-dark-m1 text-95 border-y-1 brc-black-tp11 collapsed dtr-table">
						<thead>
							<tr>
								<th class="td-toggle-details border-0 bgc-white shadow-sm"></th>
								<th style="text-align:center; width:3%">No.</th>
								<th style="text-align:center; width:8%">Nomor Order</th>
								<th style="text-align:center; width:10%">Tanggal Order</th>
								<th style="text-align:center; width:10%">Jenis Pengajuan</th>
								<th style="text-align:center; width:12%">Nama Pelanggan / Jenis</th>
								<th style="text-align:center; width:10%">Satker</th>
								<th style="text-align:center; width:10%">Ket Pengujian</th>
								<th style="text-align:center; width:10%">Uraian</th>
								<th style="text-align:center; width:7%">Ket Lainnya</th>
								<th style="text-align:center; width:7%">Total Bayar</th>
								<th style="text-align:center; width:7%">Status Terakhir</th>
								<!-- <th style="text-align:center; width:6%">SLA</th>
								<th style="text-align:center; width:6%">SPM</th> -->
							</tr>
						</thead>
						<tbody class="pos-rel">
							<?php
							// closure untuk hitung SLA (tidak memakai deklarasi function global)
							// $hitungSLA = function($n) {
							// 	// SLA thresholds (konversi jam -> menit)
							// 	$w_full = $n->waktu * 60;
							// 	$w1 = $w_full * 0.5; // 50%
							// 	$w2 = $w_full * 0.3; // 30%
							// 	$w3 = $w_full * 0.2; // 20%

							// 	$start = \Carbon\Carbon::parse($n->start);
							// 	$end   = $n->stat == 1 ? \Carbon\Carbon::now() : \Carbon\Carbon::parse($n->end);

							// 	// safeguard
							// 	if ($end->lt($start)) {
							// 		$end = $start->copy();
							// 	}

							// 	// iterate per-hari (gunakan tanggal lengkap agar jam dipertahankan)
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

							// 	// warna SLA (saya pakai pembanding terhadap total SLA penuh)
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

							// $hitungSPM = function($n) {
							// 	// SLA thresholds (konversi jam -> menit)
							// 	$w_full = $n->waktu * 60;
							// 	$w1 = $w_full * 0.5; // 50%
							// 	$w2 = $w_full * 0.3; // 30%
							// 	$w3 = $w_full * 0.2; // 20%

							// 	$start = \Carbon\Carbon::parse($n->start_order);
							// 	$end   = $n->last_order == null ? \Carbon\Carbon::now() : \Carbon\Carbon::parse($n->last_order);

							// 	// safeguard
							// 	if ($end->lt($start)) {
							// 		$end = $start->copy();
							// 	}

							// 	// iterate per-hari (gunakan tanggal lengkap agar jam dipertahankan)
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

							// 	return "<div>" . $durasiText . "</div>";
							// };

							$i = 1;
							if (!empty($pengajuan)) {
								foreach ($pengajuan as $n) {
									// STATUS mapping
									$statusMap = [
										4 => "<div style='background-color:green;color:white;'>Sudah Selesai</div>",
										0 => "<div style='background-color:red;color:white;'>Draft</div>",
									];
									$status = $statusMap[$n->status] ?? $n->aktivitas;

									// NOMOR INTERNAL (ringkas)
									$tgl_order = date("Y-m-d", strtotime($n->created_at_kalibrasi));
									$bln = date("m", strtotime($n->created_at_kalibrasi));
									$tgl = date("d", strtotime($n->created_at_kalibrasi));

									$kode_ba = DB::table('tbl_uji_kalibrasi')
										->whereDate('created_at', $tgl_order)
										->orderBy("id_pengajuan", "asc")
										->pluck('id_pengajuan')
										->toArray();

									$index = array_search($n->id_pengajuan, $kode_ba);
									$inc   = str_pad(($index === false ? 0 : $index + 1), 4, "0", STR_PAD_LEFT);

									$nomor_final_internal = $n->no_berita_acara
										? "IN".substr($n->no_berita_acara, 2, 12).$bln.$tgl.$inc
										: '';

									// JENIS PENGAJUAN
									$jenisStyle = $n->jns_pengujian == "Pengujian"
										? "background-color:grey;color:white;"
										: "background-color:yellow;color:black;";

									$jenisUji = "<div style='{$jenisStyle}padding:2px;'>{$n->jns_pengujian}</div>";

									// SLA (pakai closure)
									// $sla = $hitungSLA($n);
									// $spm = $hitungSPM($n);

									// OUTPUT ROW (heredoc-like echo)
									echo "
									<tr>
										<td class='td-toggle-details pos-rel'>
											<div class='position-lc h-95 ml-1px border-l-3 brc-purple-m1'></div>
										</td>
										<td align='center' style='vertical-align:middle;'>{$i}.</td>
										<td style='vertical-align:middle;'>{$n->no_berita_acara}<br>{$nomor_final_internal}</td>
										<td style='vertical-align:middle;'>".date('d-m-Y', strtotime($n->created_at_kalibrasi))."</td>
										<td style='vertical-align:middle;'>{$jenisUji}</td>
										<td style='vertical-align:middle;'>Nama: {$n->nama_kontak_pengusul}<br>Jenis: {$n->nama_jp}</td>
										<td style='vertical-align:middle;'>{$n->nama_satker}</td>
										<td style='vertical-align:middle;'>{$n->merek_sample}</td>
										<td style='vertical-align:middle;'>{$n->uraian_pengujian}</td>
										<td style='vertical-align:middle;'>{$n->ket_pengujian}</td>
										<td style='vertical-align:middle;'>".number_format($n->total_bayar, 0, ',', '.')."</td>
										<td style='vertical-align:middle;'>{$status}</td>
										
									</tr>";
									// <td style='vertical-align:middle;'>{$sla}</td>
									// 	<td style='vertical-align:middle;'>{$spm}</td>
									$i++;
								}
							}
							?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	@elseif($jenis_insert == 'api' || $jenis_insert == 'upload' || $jenis_insert == 'semuanon' || $jenis_insert == 'nan')
		<div class="row pt-3">
			<div class="col-md-12">
				<div class="table-responsive">
					<table id="example88" class="d-style w-100 table text-dark-m1 text-95 border-y-1 brc-black-tp11 collapsed dtr-table">
						<thead>
							<tr>
							<th class="td-toggle-details border-0 bgc-white shadow-sm"></th>						
							<th style="text-align:center; width:4%">No.</th>	
							<th style="text-align:center; width:4%">Pilih</th>
							<th style="text-align:center; width:10%">Nomor Order</th>
									<th style="text-align:center; width:17%">Tanggal Order</th>
							<th style="text-align:center; width:17%">Tanggal Selesai</th>
							<th style="text-align:center; width:10%">Nama Pelanggan/Jenis</th>             
							<th style="text-align:center; width:17%">Satker</th>
							<th style="text-align:center; width:17%">Ket Pengujian</th>             
									<th style="text-align:center; width:17%">Uraian</th>
									<th style="text-align:center; width:17%">Ket Lainya</th>
							<th style="text-align:center; width:10%">Total Bayar</th>
							<th style="text-align:center; width:7%">Jml Sample</th>			  
							<th style="text-align:center; width:17%">Delete/Update On<br>metode</th>
							</tr>
						</thead>
						<tbody class="pos-rel">
							<?php
							$i = 1;
							$level = Session::get('_LEVEL_NAME');
							if (!empty($pengajuan)) {
							foreach ($pengajuan as $n) {
								if($n->st==1){
								$st = "API: ".$n->name;	 
								}elseif($n->st==2)
								{
								$st = "Upload : ".$n->name;	 
								}else
										{
								$st = "NAN";		 
								}					 
								if(@$n->jns_pengujian=="Pengujian"){
								$jenisUji = "<div style='background-color:grey;color:white;padding: 2px;'> " . @$n->jns_pengujian . "</div>";
								} else { 
								$jenisUji = "<div style='background-color:yellow;color:black;padding: 2px;'> " . @$n->jns_pengujian . "</div>";
								}
								echo '<tr>';
								echo '<td class="td-toggle-details pos-rel">
											<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
											</td>';
								echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
								echo '<td align="center" style="vertical-align: middle;"><input type="checkbox" name="id_api[]" id="id_api" value="'.$n->id_pengajuan.'" ></td>';
								echo '<td style="vertical-align: middle;">'. $n->no_berita_acara . '</td>'; 
								echo '<td style="vertical-align: middle;">'.date("d-m-Y", strtotime($n->tanggal)).'</td>';
								echo '<td style="vertical-align: middle;">'.date("d-m-Y", strtotime($n->tanggal_selesai)).'</td>';
										echo '<td style="vertical-align: middle;">Nama : '. $n->nama_pelanggan . '<br> Jenis : '. $n->jenis_pelanggan . '</td>';
								echo '<td style="vertical-align: middle;">' . $n->nama_satker. '</td>';
								echo '<td style="vertical-align: middle;">'. $n->merek_sample . '</td>';
										echo '<td style="vertical-align: middle;">'.$n->uraian_pengujian . '</td>';
								echo '<td style="vertical-align: middle;">'.$n->ket_pengujian . '</td>';	
								echo '<td style="vertical-align: middle;">'. number_format($n->total_bayar, 0,",","."). '</td>';	
								echo '<td style="vertical-align: middle;">'. $n->jml_sample . '</td>';	
								if(substr($level,0,8) == 'Pimpinan'){
									echo '<td style="vertical-align: middle;"> <br>Tgl : '.date("d-m-Y h:i:s", strtotime($n->tgl_upload_ext)).'<br>'.$st.'</td>';
								}else {
									echo '<td style="vertical-align: middle;"><a href="#" onClick="DeleteRpt('. $n->id_pengajuan.')" class="btn btn-danger"><span class="fa fa-trash"></span></a> <br>Tgl : '.date("d-m-Y h:i:s", strtotime($n->tgl_upload_ext)).'<br>'.$st.'</td>';
								}	 
								echo '</tr>';
							}
							}
							?>
						</tbody>
					</table>
				</div>			
			</div>
		</div>
	@else
	@endif

	<div class="modal fade" id="upload2" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
			<div class="modal-header">
			<h5 class="modal-title" id="exampleModalLongTitle">Upload Data</h5>
			<button type="button" class="close" data-dismiss="modal" aria-label="Close">
				<span aria-hidden="true">&times;</span>
			</button>
			</div>
			<div class="modal-body">
				<div class="col-md-12">
					<form method="post" id="upload_form" enctype="multipart/form-data">					  
						<div class="alert alert-danger print-error-msg" style="display:none">
							<ul></ul>
						</div>

						<input type="hidden" name="_token" value="{{ csrf_token() }}">
						@if ($errors->any())
						<div class="alert alert-danger">
							<ul>
							@foreach ($errors->all() as $error)
								<li>{{ $error }}</li>
							@endforeach
							</ul>
						</div>
						@endif
						<div class="form-group">						 
							<input type="hidden" name="id_pengajuan" value ="{{@$id_pengajuan}}" class="form-control">
							<input type="hidden" name="kode_uji" value ="01" class="form-control">
							<label>Upload File: (Max : 2 mb) (*Format File : .xls)</label>
							<input type="file" name="gambar" id="gambar" class="form-control" accept=".xls, .xlsx">
						</div>

						<div class="form-group">
							<button class="btn btn-success upload-image" type="submit">Upload</button>
						</div>
					</form>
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
<link href="{{ asset('assets/1.12.1-jquery-ui.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('assets/3.2.1-font-awesome.css') }}" rel="stylesheet" type="text/css" />
<script type="text/javascript">
$(document).ready(function(){  
 // alert('dev');
  
  $('.tgl').datetimepicker({
    dayOfWeekStart : 1,
    changeYear: false,
    timepicker:false,
    scrollInput:false,
    format:'d-m-Y',
    lang:'en',
		maxDate: new Date()
  }); 
reloadGauge();   
});

function reloadGauge(){
	var plan = <?php echo $target ? : 0; ?>;
	var actual = <?php echo $hasil ? $hasil : 0; ?>;
	var tahun = <?php echo date('Y', strtotime($tgl1)); ?>;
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
                               '<span style="font-size:12px;color:silver"> (Rp.)</span></div>'
                    },
                    tooltip: {
                        valueSuffix: ' (Rp.)'
                    }
                }]
            }));
			
			
			var chartitle = {
                text: 'Sumber Pendapatan PNPB'
            }
            // $('#pnpb').highcharts({
                // title: chartitle,
                // series: treeseries
            // });		
	
  	}
	

	function DeleteRpt(id){		
		$.ajax({
            url: "{{url('destroy-rpt-kalibrasi')}}/" + id,
            type: "GET",
            dataType: 'json',
            success: function(data) {          
				window.location.reload();
                swal("success", "data berhasil di delete", "success");
            },
            error: function(data) {
                console.log('Error:', data);
                swal("error", "error delete data.er:" + data, "error");
            }
        });   
	}

	$("#success-alert").hide();
	$("input").attr("autocomplete", "off");
	$(document).ready(function() {
		$('#example89').dataTable({
			responsive: true
		});
		$('#example88').dataTable({
			responsive: true
		});
	});
    getJml1();
    getJml2();
    getJml3();
	$('#api').click(function(){
		$('#api2').modal({
			backdrop: 'static',
			keyboard: false
		});
	  $('#api2').modal('show');	

	});
	$('#upload').click(function(){
	  $('#upload2').modal({
			backdrop: 'static',
			keyboard: false
	  });
	  $('#upload2').modal('show');	
	  $('#upload_form').on('submit', function(event){
	  event.preventDefault();		 
	  var id_pengajuan = "{{@$id_pengajuan}}";
	  var kode_uji = "01";
	  var lk = "{{ URL('non-transaksi/pengujian') }}";
	  var dt = $("#upload_form").serialize();
	  var formData = new FormData();
	  formData.append('id_pengajuan',id_pengajuan);
	  formData.append('kode_uji',kode_uji);
	  formData.append('gambar', document.querySelector('#gambar').files[0]);
	  $.ajax({
	   url:"{{route('Upload.store7')}}",
	   method:"POST",
	   data:new FormData(this),
	   dataType:'JSON',
	   contentType: false,
	   cache: false,
	   processData: false,
	   success:function(data)
	   {
	    window.location = lk;
	   }
	  })
	 });
	});
	
  $('#btnFilter').click(function(){
    document.form1.target = "_self";
    if ($('#export').length) { $('#export').remove(); }
    document.form1.submit();
  });

  $('#btnExcelSPM').click(function(){
    if ($('#export').length) { $('#export').remove(); }
    $('#form1').append('<input type="hidden" id="export" name="export" value="xls_spm" />');
      document.form1.target = "_blank";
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

 function getJml1(){
    var url = "{{ route('data_request4') }}"; 

    $.ajax({
        data: {dataRequest:'plg',kode:'01', _token: "{{ csrf_token() }}",},
        url: url,
        type:'POST',
        // dataType:'json',
        error:function(XMLHttpRequest){
            console.log(XMLHttpRequest);
        },
        success:function(response){
            $("#totalbox1").text(response);
			//alert($dataReq);
        }
    });
}
function getJml2(){
    var url = "{{ route('data_request3') }}";       

    $.ajax({
        data: {dataRequest:'plg',kode:'01', _token: "{{ csrf_token() }}",},
        url: url,
        type:'POST',
        // dataType:'json',
        error:function(XMLHttpRequest){
            console.log(XMLHttpRequest);
        },
        success:function(response){           
            $("#totalbox2").text(response);
			//$("#tahun").text(tahun);
        }
    });
}

//box 4 (waiting)
function getJml3(){
    var url = "{{ route('data_request3') }}";       

    $.ajax({
        data: {dataRequest:'pnpb',kode:'01', _token: "{{ csrf_token() }}",},
        url: url,
        type:'POST',
        // dataType:'json',
        error:function(XMLHttpRequest){
            console.log(XMLHttpRequest);
        },
        success:function(response){   
            //error_log('sarwo');
           // debugger;
            // console.log(response);			
          	var pnbp = parseFloat(response)/1000000;
			var rp = new Intl.NumberFormat('id-ID').format(pnbp);
			$('#pnbp').val(pnbp);	
			if(rp==''){
				rp="0";
			}
			$("#totalbox4").text(rp);	
            //error_log			
        }
    });
}
</script>
 
@endsection