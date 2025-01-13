@extends('layouts.app')
@section('title','Dashboard Pengujian')
@section('judul_utama','Dashboard')
@section('judul_sub','Pengujian')
<link href="{{url('highcarts/code/css/highcharts.css')}}" rel="stylesheet" type="text/css" />
@section('isi')
<style>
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
<center>
	<h1>Periode {{$tgl1}} - {{$tgl2}}</h1>
</center>
<div class="card-body">
	<div class="row">
		<div class="col-lg-3 col-xs-6">
			<!-- small box -->
			<div class="small-box" style="background-color: #c9daf8;">
				<div class="inner">
					<!-- <h3><label id="totalbox1"></label></h3> -->
					<h3><label >{{$dash['data']['order']['all']}}</label></h3>

					<p>TOTAL ORDER</p>
				</div>
				<div class="icon">
					<i class="ion ion-bag"></i>
				</div>
				<hr>
				<div class="inner">
					<center><h4>SELESAI</h4></center>
					<div class="form-group row" id="flex-con">
						<h4 id="f-left"><label id="">{{$dash['data']['selesai']['all']}}</label> Order</h4>
						<h4 id="f-right"><label id="">{{$dash['data']['sert_selesai']['all']}}</label> Sertifikat</h4>
					</div>
				</div>
				<hr>
				<div class="inner" style="color:red;font-weight:bold;">
					<center><h4>BELUM SELESAI</h4></center>
					<div class="form-group row" id="flex-con">
						<h4 id="f-left"><label id="">{{$dash['data']['belum']['all']}}</label> Order</h4>
						<h4 id="f-right"><label id="">{{$dash['data']['sert_belum']['all']}}</label> Sertifikat</h4>
					</div>
				</div>
				<hr>
				<div class="inner">
					<h1><label >{{$dash['data']['sample']['all']}}</label></h1>
					<p>SAMPLE</p>
				</div>
				<!-- <a href="{{ route('DataPengajuan') }}" class="small-box-footer">
					<i class="fa fa-arrow-circle-right"></i>
				</a> -->
			</div>
		</div>
		<div class="col-lg-3 col-xs-6">
			<!-- small box -->
			<div class="small-box" style="background-color: #e6b8af;">
				<div class="inner">
					<h3><label >{{$dash['data']['order']['pengujian']}}</label></h3>
					<!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox1">0</a></h3> -->
					<p>TOTAL PENGUJIAN</p>
				</div>
				<div class="icon">
					<i class="ion ion-bag"></i>
				</div>
				<hr>
				<div class="inner">
					<center><h4>SELESAI</h4></center>
					<div class="form-group row" id="flex-con">
						<h4 id="f-left"><label id="">{{$dash['data']['selesai']['pengujian']}}</label> Order</h4>
						<h4 id="f-right"><label id="">{{$dash['data']['sert_selesai']['pengujian']}}</label> Sertifikat</h4>
					</div>
				</div>
				<hr>
				<div class="inner" style="color:red;font-weight:bold;">
					<center><h4>BELUM SELESAI</h4></center>
					<div class="form-group row" id="flex-con">
						<h4 id="f-left"><label id="">{{$dash['data']['belum']['pengujian']}}</label> Order</h4>
						<h4 id="f-right"><label id="">{{$dash['data']['sert_belum']['pengujian']}}</label> Sertifikat</h4>
					</div>
				</div>
				<hr>
				<div class="inner">
					<h1><label >{{$dash['data']['sample']['pengujian']}}</label></h1>
					<p>SAMPLE</p>
				</div>
				<!-- <a href="{{ route('DataPengajuan1') }}" class="small-box-footer">
					<i class="fa fa-arrow-circle-right"></i>
				</a> -->
			</div>
		</div>
		<div class="col-lg-3 col-xs-6">
			<!-- small box -->
			<div class="small-box" style="background-color: #f4cccc;">
				<div class="inner">
					<h3><label >{{$dash['data']['order']['sampling']}}</label></h3>
					<!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox">0</a></h3> -->

					<p>TOTAL SAMPLING DAN PENGUJIAN</p>
				</div>
				<div class="icon">
					<i class="ion ion-bag"></i>
				</div>
				<hr>
				<div class="inner">
					<center><h4>SELESAI</h4></center>
					<div class="form-group row" id="flex-con">
						<h4 id="f-left"><label id="">{{$dash['data']['selesai']['sampling']}}</label> Order</h4>
						<h4 id="f-right"><label id="">{{$dash['data']['sert_selesai']['sampling']}}</label> Sertifikat</h4>
					</div>
				</div>
				<hr>
				<div class="inner" style="color:red;font-weight:bold;">
					<center><h4>BELUM SELESAI</h4></center>
					<div class="form-group row" id="flex-con">
						<h4 id="f-left"><label id="">{{$dash['data']['belum']['sampling']}}</label> Order</h4>
						<h4 id="f-right"><label id="">{{$dash['data']['sert_belum']['sampling']}}</label> Sertifikat</h4>
					</div>
				</div>
				<hr>
				<div class="inner">
					<h1><label >{{$dash['data']['sample']['sampling']}}</label></h1>
					<p>SAMPLE</p>
				</div>
				<!-- <a href="{{ route('DataPengajuan2') }}" class="small-box-footer">
					<i class="fa fa-arrow-circle-right"></i>
				</a> -->
			</div>
		</div>
		<div class="col-lg-3 col-xs-6">
			<!-- small box -->
			<div class="small-box" style="background-color: #fce5cd;">
				<div class="inner">
					<h3><label >{{$dash['data']['order']['kalibrasi']}}</label></h3>
					<!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox1">0</a></h3> -->

					<p>TOTAL KALIBRASI</p>
				</div>
				<div class="icon">
					<i class="ion ion-bag"></i>
				</div>
				<hr>
				<div class="inner">
					<center><h4>SELESAI</h4></center>
					<div class="form-group row" id="flex-con">
						<h4 id="f-left"><label id="">{{$dash['data']['selesai']['kalibrasi']}}</label> Order</h4>
						<h4 id="f-right"><label id="">{{$dash['data']['sert_selesai']['kalibrasi']}}</label> Sertifikat</h4>
					</div>
				</div>
				<hr>
				<div class="inner" style="color:red;font-weight:bold;">
					<center><h4>BELUM SELESAI</h4></center>
					<div class="form-group row" id="flex-con">
						<h4 id="f-left"><label id="">{{$dash['data']['belum']['kalibrasi']}}</label> Order</h4>
						<h4 id="f-right"><label id="">{{$dash['data']['sert_belum']['kalibrasi']}}</label> Sertifikat</h4>
					</div>
				</div>
				<hr>
				<div class="inner">
					<h1><label >{{$dash['data']['sample']['kalibrasi']}}</label></h1>
					<p>SAMPLE</p>
				</div>
				<!-- <a href="{{ route('DataPengajuan3') }}" class="small-box-footer">
					<i class="fa fa-arrow-circle-right"></i>
				</a> -->
			</div>
		</div>
		<div class="col-lg-3 col-xs-6">
			<!-- small box -->
			<div class="small-box" style="background-color: #fff2cc;">
				<div class="inner">
					<h3><label >{{$dash['data']['order']['sertifikasi']}}</label></h3>
					<!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox1">0</a></h3> -->

					<p>TOTAL SERTIFIKASI</p>
				</div>
				<div class="icon">
					<i class="ion ion-bag"></i>
				</div>
				<hr>
				<div class="inner">
					<center><h4>SELESAI</h4></center>
					<div class="form-group row" id="flex-con">
						<h4 id="f-left"><label id="">{{$dash['data']['selesai']['sertifikasi']}}</label> Order</h4>
						<h4 id="f-right"><label id="">{{$dash['data']['sert_selesai']['sertifikasi']}}</label> Sertifikat</h4>
					</div>
				</div>
				<hr>
				<div class="inner" style="color:red;font-weight:bold;">
					<center><h4>BELUM SELESAI</h4></center>
					<div class="form-group row" id="flex-con">
						<h4 id="f-left"><label id="">{{$dash['data']['belum']['sertifikasi']}}</label> Order</h4>
						<h4 id="f-right"><label id="">{{$dash['data']['sert_belum']['sertifikasi']}}</label> Sertifikat</h4>
					</div>
				</div>
				<hr>
				<div class="inner">
					<h1><label >{{$dash['data']['sample']['sertifikasi']}}</label></h1>
					<p>SAMPLE</p>
				</div>
				<!-- <a href="{{ route('DataPengajuan4') }}" class="small-box-footer">
					<i class="fa fa-arrow-circle-right"></i>
				</a> -->
			</div>
		</div>
		<div class="col-lg-3 col-xs-6">
			<!-- small box -->
			<div class="small-box" style="background-color: #d9ead3;">
				<div class="inner">
					<h3><label >{{$dash['data']['order']['pelatihan']}}</label></h3>
					<!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox1">0</a></h3> -->

					<p>TOTAL PELATIHAN</p>
				</div>
				<div class="icon">
					<i class="ion ion-bag"></i>
				</div>
				<hr>
				<div class="inner">
					<center><h4>SELESAI</h4></center>
					<div class="form-group row" id="flex-con">
						<h4 id="f-left"><label id="">{{$dash['data']['selesai']['pelatihan']}}</label> Order</h4>
						<h4 id="f-right"><label id="">{{$dash['data']['sert_selesai']['pelatihan']}}</label> Sertifikat</h4>
					</div>
				</div>
				<hr>
				<div class="inner" style="color:red;font-weight:bold;">
					<center><h4>BELUM SELESAI</h4></center>
					<div class="form-group row" id="flex-con">
						<h4 id="f-left"><label id="">{{$dash['data']['belum']['pelatihan']}}</label> Order</h4>
						<h4 id="f-right"><label id="">{{$dash['data']['sert_belum']['pelatihan']}}</label> Sertifikat</h4>
					</div>
				</div>
				<hr>
				<div class="inner">
					<h1><label >{{$dash['data']['sample']['pelatihan']}}</label></h1>
					<p>SAMPLE</p>
				</div>
				<!-- <a href="{{ route('DataPengajuan5') }}" class="small-box-footer">
					<i class="fa fa-arrow-circle-right"></i>
				</a> -->
			</div>
		</div>
		<div class="col-lg-3 col-xs-6">
			<!-- small box -->
			<div class="small-box" style="background-color: #d0e0e3;">
				<div class="inner">
					<h3><label >{{$dash['data']['order']['inspeksi']}}</label></h3>
					<!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox1">0</a></h3> -->

					<p>TOTAL INSPEKSI TEKNIS</p>
				</div>
				<div class="icon">
					<i class="ion ion-bag"></i>
				</div>
				<hr>
				<div class="inner">
					<center><h4>SELESAI</h4></center>
					<div class="form-group row" id="flex-con">
						<h4 id="f-left"><label id="">{{$dash['data']['selesai']['inspeksi']}}</label> Order</h4>
						<h4 id="f-right"><label id="">{{$dash['data']['sert_selesai']['inspeksi']}}</label> Sertifikat</h4>
					</div>
				</div>
				<hr>
				<div class="inner" style="color:red;font-weight:bold;">
					<center><h4>BELUM SELESAI</h4></center>
					<div class="form-group row" id="flex-con">
						<h4 id="f-left"><label id="">{{$dash['data']['belum']['inspeksi']}}</label> Order</h4>
						<h4 id="f-right"><label id="">{{$dash['data']['sert_belum']['inspeksi']}}</label> Sertifikat</h4>
					</div>
				</div>
				<hr>
				<div class="inner">
					<h1><label >{{$dash['data']['sample']['inspeksi']}}</label></h1>
					<p>SAMPLE</p>
				</div>
				<!-- <a href="{{ route('DataPengajuan6') }}" class="small-box-footer">
					<i class="fa fa-arrow-circle-right"></i>
				</a> -->
			</div>
		</div>
		<div class="col-lg-3 col-xs-6">
			<!-- small box -->
			<div class="small-box" style="background-color: #cfe2f3;">
				<div class="inner">
					<h3><label >{{$dash['data']['order']['teknologi']}}</label></h3>
					<!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox1">0</a></h3> -->

					<p>TOTAL TEKNOLOGI PROSES DAN MESIN</p>
				</div>
				<div class="icon">
					<i class="ion ion-bag"></i>
				</div>
				<hr>
				<div class="inner">
					<center><h4>SELESAI</h4></center>
					<div class="form-group row" id="flex-con">
						<h4 id="f-left"><label id="">{{$dash['data']['selesai']['teknologi']}}</label> Order</h4>
						<h4 id="f-right"><label id="">{{$dash['data']['sert_selesai']['teknologi']}}</label> Sertifikat</h4>
					</div>
				</div>
				<hr>
				<div class="inner" style="color:red;font-weight:bold;">
					<center><h4>BELUM SELESAI</h4></center>
					<div class="form-group row" id="flex-con">
						<h4 id="f-left"><label id="">{{$dash['data']['belum']['teknologi']}}</label> Order</h4>
						<h4 id="f-right"><label id="">{{$dash['data']['sert_belum']['teknologi']}}</label> Sertifikat</h4>
					</div>
				</div>
				<hr>
				<div class="inner">
					<h1><label >{{$dash['data']['sample']['teknologi']}}</label></h1>
					<p>SAMPLE</p>
				</div>
				<!-- <a href="{{ route('DataPengajuan7') }}" class="small-box-footer">
					<i class="fa fa-arrow-circle-right"></i>
				</a> -->
			</div>
		</div>
		<div class="col-lg-3 col-xs-6">
			<!-- small box -->
			<div class="small-box" style="background-color: #d9d2e9;">
				<div class="inner">
					<h3><label >{{$dash['data']['order']['konsultasi']}}</label></h3>
					<!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox1">0</a></h3> -->

					<p>TOTAL KONSULTASI</p>
				</div>
				<div class="icon">
					<i class="ion ion-bag"></i>
				</div>
				<hr>
				<div class="inner">
					<center><h4>SELESAI</h4></center>
					<div class="form-group row" id="flex-con">
						<h4 id="f-left"><label id="">{{$dash['data']['selesai']['konsultasi']}}</label> Order</h4>
						<h4 id="f-right"><label id="">{{$dash['data']['sert_selesai']['konsultasi']}}</label> Sertifikat</h4>
					</div>
				</div>
				<hr>
				<div class="inner" style="color:red;font-weight:bold;">
					<center><h4>BELUM SELESAI</h4></center>
					<div class="form-group row" id="flex-con">
						<h4 id="f-left"><label id="">{{$dash['data']['belum']['konsultasi']}}</label> Order</h4>
						<h4 id="f-right"><label id="">{{$dash['data']['sert_belum']['konsultasi']}}</label> Sertifikat</h4>
					</div>
				</div>
				<hr>
				<div class="inner">
					<h1><label >{{$dash['data']['sample']['konsultasi']}}</label></h1>
					<p>SAMPLE</p>
				</div>
				<!-- <a href="{{ route('DataPengajuan8') }}" class="small-box-footer">
					<i class="fa fa-arrow-circle-right"></i>
				</a> -->
			</div>
		</div>
		<div class="col-lg-3 col-xs-6">
			<!-- small box -->
			<div class="small-box" style="background-color: #f7a783;">
				<div class="inner">
					<h3><label >{{$dash['data']['order']['inkubator']}}</label></h3>
					<!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox1">0</a></h3> -->

					<p>TOTAL INKUBATOR</p>
				</div>
				<div class="icon">
					<i class="ion ion-bag"></i>
				</div>
				<hr>
				<div class="inner">
					<center><h4>SELESAI</h4></center>
					<div class="form-group row" id="flex-con">
						<h4 id="f-left"><label id="">{{$dash['data']['selesai']['inkubator']}}</label> Order</h4>
						<h4 id="f-right"><label id="">{{$dash['data']['sert_selesai']['inkubator']}}</label> Sertifikat</h4>
					</div>
				</div>
				<hr>
				<div class="inner" style="color:red;font-weight:bold;">
					<center><h4>BELUM SELESAI</h4></center>
					<div class="form-group row" id="flex-con">
						<h4 id="f-left"><label id="">{{$dash['data']['belum']['inkubator']}}</label> Order</h4>
						<h4 id="f-right"><label id="">{{$dash['data']['sert_belum']['inkubator']}}</label> Sertifikat</h4>
					</div>
				</div>
				<hr>
				<div class="inner">
					<h1><label >{{$dash['data']['sample']['inkubator']}}</label></h1>
					<p>SAMPLE</p>
				</div>
				<!-- <a href="{{ route('DataPengajuan9') }}" class="small-box-footer">
					<i class="fa fa-arrow-circle-right"></i>
				</a> -->
			</div>
		</div>
		<div class="col-lg-3 col-xs-6">
			<!-- small box -->
			<div class="small-box" style="background-color: #ea9999;">
				<div class="inner">
					<h3><label >{{$dash['data']['order']['ti']}}</label></h3>
					<!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox1">0</a></h3> -->

					<p>TOTAL TEKNOLOGI INFORMASI</p>
				</div>
				<div class="icon">
					<i class="ion ion-bag"></i>
				</div>
				<hr>
				<div class="inner">
					<center><h4>SELESAI</h4></center>
					<div class="form-group row" id="flex-con">
						<h4 id="f-left"><label id="">{{$dash['data']['selesai']['ti']}}</label> Order</h4>
						<h4 id="f-right"><label id="">{{$dash['data']['sert_selesai']['ti']}}</label> Sertifikat</h4>
					</div>
				</div>
				<hr>
				<div class="inner" style="color:red;font-weight:bold;">
					<center><h4>BELUM SELESAI</h4></center>
					<div class="form-group row" id="flex-con">
						<h4 id="f-left"><label id="">{{$dash['data']['belum']['ti']}}</label> Order</h4>
						<h4 id="f-right"><label id="">{{$dash['data']['sert_belum']['ti']}}</label> Sertifikat</h4>
					</div>
				</div>
				<hr>
				<div class="inner">
					<h1><label >{{$dash['data']['sample']['ti']}}</label></h1>
					<p>SAMPLE</p>
				</div>
				<!-- <a href="{{ route('DataPengajuan10') }}" class="small-box-footer">
					<i class="fa fa-arrow-circle-right"></i>
				</a> -->
			</div>
		</div>
		<div class="col-lg-3 col-xs-6">
			<!-- small box -->
			<div class="small-box" style="background-color: #f9cb9c;">
				<div class="inner">
					<h3><label >{{$dash['data']['order']['lainnya']}}</label></h3>
					<!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox1">0</a></h3> -->

					<p>TOTAL JASA LAINNYA</p>
				</div>
				<div class="icon">
					<i class="ion ion-bag"></i>
				</div>
				<hr>
				<div class="inner">
					<center><h4>SELESAI</h4></center>
					<div class="form-group row" id="flex-con">
						<h4 id="f-left"><label id="">{{$dash['data']['selesai']['lainnya']}}</label> Order</h4>
						<h4 id="f-right"><label id="">{{$dash['data']['sert_selesai']['lainnya']}}</label> Sertifikat</h4>
					</div>
				</div>
				<hr>
				<div class="inner" style="color:red;font-weight:bold;">
					<center><h4>BELUM SELESAI</h4></center>
					<div class="form-group row" id="flex-con">
						<h4 id="f-left"><label id="">{{$dash['data']['belum']['lainnya']}}</label> Order</h4>
						<h4 id="f-right"><label id="">{{$dash['data']['sert_belum']['lainnya']}}</label> Sertifikat</h4>
					</div>
				</div>
				<hr>
				<div class="inner">
					<h1><label >{{$dash['data']['sample']['lainnya']}}</label></h1>
					<p>SAMPLE</p>
				</div>
				<!-- <a href="{{ route('DataPengajuan12') }}" class="small-box-footer">
					<i class="fa fa-arrow-circle-right"></i>
				</a> -->
			</div>
		</div>
		<!-- <div class="col-lg-3 col-xs-6">
			
			<div class="small-box" style="background-color: #ffd966;">
				<div class="inner">
					<h3><label >{{$dash['data']['order']['litbangyasa']}}</label></h3>
					

					<p>TOTAL PELATIHAN</p>
				</div>
				<div class="icon">
					<i class="ion ion-bag"></i>
				</div>
				<hr>
				<div class="inner">
					<center><h4>SELESAI</h4></center>
					<div class="form-group row" id="flex-con">
						<h4 id="f-left"><label id="">{{$dash['data']['selesai']['litbangyasa']}}</label> Order</h4>
						<h4 id="f-right"><label id="">{{$dash['data']['sert_selesai']['litbangyasa']}}</label> Sertifikat</h4>
					</div>
				</div>
				<hr>
				<div class="inner" style="color:red;font-weight:bold;">
					<center><h4>BELUM SELESAI</h4></center>
					<div class="form-group row" id="flex-con">
						<h4 id="f-left"><label id="">{{$dash['data']['belum']['litbangyasa']}}</label> Order</h4>
						<h4 id="f-right"><label id="">{{$dash['data']['sert_belum']['litbangyasa']}}</label> Sertifikat</h4>
					</div>
				</div>
				<hr>
				<div class="inner">
					<h1><label >{{$dash['data']['sample']['litbangyasa']}}</label></h1>
					<p>SAMPLE</p>
				</div>
				<a href="{{ route('DataPengajuan13') }}" class="small-box-footer">
					<i class="fa fa-arrow-circle-right"></i>
				</a>
			</div>
		</div> 
		<div class="col-lg-3 col-xs-6">
			<div class="small-box" style="background-color: #8e7cc3;">
				<div class="inner">
					<h3><label >{{$dash['data']['order']['rbpi']}}</label></h3>

					<p>TOTAL PELATIHAN</p>
				</div>
				<div class="icon">
					<i class="ion ion-bag"></i>
				</div>
				<hr>
				<div class="inner">
					<center><h4>SELESAI</h4></center>
					<div class="form-group row" id="flex-con">
						<h4 id="f-left"><label id="">{{$dash['data']['selesai']['rbpi']}}</label> Order</h4>
						<h4 id="f-right"><label id="">{{$dash['data']['sert_selesai']['rbpi']}}</label> Sertifikat</h4>
					</div>
				</div>
				<hr>
				<div class="inner" style="color:red;font-weight:bold;">
					<center><h4>BELUM SELESAI</h4></center>
					<div class="form-group row" id="flex-con">
						<h4 id="f-left"><label id="">{{$dash['data']['belum']['rbpi']}}</label> Order</h4>
						<h4 id="f-right"><label id="">{{$dash['data']['sert_belum']['rbpi']}}</label> Sertifikat</h4>
					</div>
				</div>
				<hr>
				<div class="inner">
					<h1><label >{{$dash['data']['sample']['rbpi']}}</label></h1>
					<p>SAMPLE</p>
				</div>
				<a href="{{ route('DataPengajuan14') }}" class="small-box-footer">
					<i class="fa fa-arrow-circle-right"></i>
				</a>
			</div>
		</div> -->
		<div class="col-lg-3 col-xs-6">
			<!-- small box -->
			<div class="small-box" style="background-color: #a1e982;">
				<div class="inner">
					<h3><label >{{$dash['data']['order']['rancang']}}</label></h3>
					<!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox1">0</a></h3> -->

					<p>TOTAL RANCANG BANGUN</p>
				</div>
				<div class="icon">
					<i class="ion ion-bag"></i>
				</div>
				<hr>
				<div class="inner">
					<center><h4>SELESAI</h4></center>
					<div class="form-group row" id="flex-con">
						<h4 id="f-left"><label id="">{{$dash['data']['selesai']['rancang']}}</label> Order</h4>
						<h4 id="f-right"><label id="">{{$dash['data']['sert_selesai']['rancang']}}</label> Sertifikat</h4>
					</div>
				</div>
				<hr>
				<div class="inner" style="color:red;font-weight:bold;">
					<center><h4>BELUM SELESAI</h4></center>
					<div class="form-group row" id="flex-con">
						<h4 id="f-left"><label id="">{{$dash['data']['belum']['rancang']}}</label> Order</h4>
						<h4 id="f-right"><label id="">{{$dash['data']['sert_belum']['rancang']}}</label> Sertifikat</h4>
					</div>
				</div>
				<hr>
				<div class="inner">
					<h1><label >{{$dash['data']['sample']['rancang']}}</label></h1>
					<p>SAMPLE</p>
				</div>
				<!-- <a href="{{ route('DataPengajuan11') }}" class="small-box-footer">
					<i class="fa fa-arrow-circle-right"></i>
				</a> -->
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
				<a href="{{ route('DataPengajuan') }}/selesai" class="small-box-footer">
					<i class="fa fa-arrow-circle-right"></i>
				</a>
			</div>
		</div> -->


	</div>
	<div class="row pt-3"  >
		<div class="col-md-8">
			<form method="get" id="form1" name="form1" action="{{ url('depan') }}">
				<div class="form-group row">
					<div class="col-md-2">
						<label for="jenisPengujian" class="mb-0">
							Jenis Pengujian
						</label>
					</div>
					<div class="col-md-9">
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
					<div class="col-md-9">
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
					<div class="col-md-9">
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
		<div class="col-md-4">
			<div class="row"> 
				<div class="col-lg-3 col-xs-6">          
					<a href="#">
					<div id="container-speed" style="width: 350px; height: 170px; float: left"></div>
					</a>           
					<input type="hidden" value="" name="plan" id="plan">
					<input type="hidden" value="" name="pnbp" id="pnbp">        
				</div>
			</div> 

			<div class="row">
				<div class="col-lg-3 col-xs-6">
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
						<th style="text-align:center; width:20%">Status Terakhir</th>
						<th style="text-align:center; width:10%">SLA/Waktu Selesai</th>

						<th style="text-align:center; width:7%">Detail</th>
					</tr>
				</thead>
				<tbody class="pos-rel">
					<?php
					$i = 1;
					if (!empty($pengajuan)) {
						foreach ($pengajuan as $n) {
							$info = '';
							$view = '';
							$view = URL('DataPengajuan/view/' . $n->id_pengajuan);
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
								
								if($n->jns_pengujian=="Pengujian"){						   
								$view = URL('DataPengajuan/view/'.$n->id_pengajuan);		
								} 
								elseif($n->jns_pengujian=="Sampling dan Pengujian")
								{
								$view = URL('DataPengajuan/view/'.$n->id_pengajuan);
								}
								elseif($n->jns_pengujian=="Kalibrasi")
								{
								$view = URL('DataPengajuan3/view/'.$n->id_pengajuan);
								}
								elseif($n->jns_pengujian=="Sertifikasi")
								{
								$view = URL('DataPengajuan4/view/'.$n->id_pengajuan);
								}
								elseif($n->jns_pengujian=="Pelatihan")
								{
								$view = URL('DataPengajuan5/view/'.$n->id_pengajuan);
								}
								elseif($n->jns_pengujian=="Inspeksi Teknis")
								{
								$view = URL('DataPengajuan6/view/'.$n->id_pengajuan);
								}
								elseif($n->jns_pengujian=="Teknologi Proses dan Mesin")
								{
								$view = URL('DataPengajuan7/view/'.$n->id_pengajuan);
								}
								elseif($n->jns_pengujian=="Konsultasi")
								{
								$view = URL('DataPengajuan8/view/'.$n->id_pengajuan);
								}
								elseif($n->jns_pengujian=="Inkubator Bisnis")
								{
								$view = URL('DataPengajuan9/view/'.$n->id_pengajuan);
								}
								elseif($n->jns_pengujian=="Teknologi Informasi")
								{
								$view = URL('DataPengajuan10/view/'.$n->id_pengajuan);
								}		
								elseif($n->jns_pengujian=="Rancang Bangun")
								{
								$view = URL('DataPengajuan11/view/'.$n->id_pengajuan);
								}								
								else { ///Jasa lainya
								$view = URL('DataPengajuan12/view/'.$n->id_pengajuan);			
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

					   $tgl_order = date("Y-m-d",strtotime($n->created_at_kalibrasi));	 
					   $bln = date("m",strtotime($n->created_at_kalibrasi));  
					   $tgl = date("d",strtotime($n->created_at_kalibrasi));  
					   $increment = substr($n->no_berita_acara,14);		   
					   $nomor_internal = "IN".$nomor.$tgl_order.$increment;
								 $nomor4 = $nomor3.''.$digit4;

								 $kode_ba = DB::table('tbl_uji_kalibrasi')
								 ->selectRaw("id_pengajuan, DATE_FORMAT(created_at, '%Y-%m-%d') as created")
								 ->whereRaw("DATE_FORMAT(created_at, '%Y-%m-%d') = '$tgl_order'")                        
								 ->groupBy('id_pengajuan',DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d')"))
								 ->orderBy("id_pengajuan", "asc")
								 ->get();
								 
					 $ids = array_column(json_decode(json_encode($kode_ba)), 'id_pengajuan');
					 $index = array_search($n->id_pengajuan, $ids);
		 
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
		 
					 $tanpa_increment_ba = substr($n->no_berita_acara,0,14);		   
					 $tanpa_huruf_depan = substr($tanpa_increment_ba,2);		   
		 
					 if($n->no_berita_acara != null || $n->no_berita_acara != "") {
						 $nomor_final_internal = "IN".$tanpa_huruf_depan.$bln.$tgl.$inc;						
					 }else{
						$nomor_final_internal = '';
					 }

							echo '<tr>';
							echo '<td class="td-toggle-details pos-rel">
                       			<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
                      		</td>';
							echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
							echo '<td style="vertical-align: middle;">' . $n->no_berita_acara . '<br>'.$nomor_final_internal.'</td>';
							echo '<td style="vertical-align: middle;">' . $n->created_at_kalibrasi . '</td>';
							echo '<td style="vertical-align: middle;">' . $jenisUji . '</td>';
							echo '<td style="vertical-align: middle;">' . $n->uraian_pengujian . '</td>';
							echo '<td style="vertical-align: middle;">' . $n->jns_tarif . '</td>';
							echo '<td style="vertical-align: middle;">' . $n->start . '</td>';
							echo '<td style="vertical-align: middle;">' . $status . ' </td>';
							echo '<td style="vertical-align: middle;">' . $st . '</td>';

							echo '<td align="center" style="vertical-align: middle;">
						<a href="' . $view . '" title="View Pengajuan"><button class="btn btn-xs btn-primary"><i class="fa fa-eye"></i> View</button></a>
			</td>';
							echo '</tr>';
						}
					}
					?>
				</tbody>

			</table>

			</div>			
			
		</div>

	</div>
</div>
<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/highcharts-more.js"></script>
<script src="https://code.highcharts.com/modules/solid-gauge.js"></script>
<script src="https://code.highcharts.com/maps/modules/drilldown.js"></script>
<link href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/base/jquery-ui.css" rel="stylesheet" type="text/css" />
<link href="{{url('assets/datetimepicker/jquery.datetimepicker.css')}}" rel="stylesheet" type="text/css" />
<script src="{{url('assets/datetimepicker/jquery.datetimepicker.js')}}"></script>
<!-- <script src="https://code.highcharts.com/highcharts.js"></script> -->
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
					$("#totalboxsertifikat2").text(response);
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
				$("#totalboxsertifikat4").text(response);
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
					$("#totalboxselesai3").text(response);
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

	//             $("#totalboxselesai8").text(data[0].Total);
	// 			//$("#tahun").text(tahun);
	//         }
	//     });
	// }

	$(document).ready(function(){  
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

<!--<script src="https://code.highcharts.com/mapdata/countries/id/id-all.js"></script>-->
@endsection