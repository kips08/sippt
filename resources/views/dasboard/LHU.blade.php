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
		<form method="get" id="form1" name="form1" action="{{ url('lhu') }}">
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
                <option value="generate" <?php echo $based=="generate"?"selected":""?> >Tanggal Generate LHU</option>
                <option value="cetak" <?php echo $based=="cetak"?"selected":""?> >Tanggal Cetak LHU</option>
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
						<th style="text-align:center; width:17%">Jenis Pengajuan</th>
						<th style="text-align:center; width:5%">No. LHU</th>
						<th style="text-align:center; width:17%">Kode Contoh</th>
						<th style="text-align:center; width:17%">Tanggal Selesai LHU</th>
						<th style="text-align:center; width:17%">Tanggal Pengajuan</th>
						<th style="text-align:center; width:17%">Tanggal Pengujian</th>
						<th style="text-align:center; width:17%">Nama Perusahaan</th>
						<th style="text-align:center; width:20%">Jenis Contoh</th>
						<th style="text-align:center; width:10%">No Order</th>
						<th style="text-align:center; width:10%">SPM</th>
						<th style="text-align:center; width:10%">Lama Penyelesaian</th>
						<th style="text-align:center; width:10%">Total Parameter</th>
						<!-- <th style="text-align:center; width:10%">Tanggal LHU Selesai TTD</th> -->
						<th style="text-align:center; width:10%">Tanggal LHU Diterima Pelanggan</th>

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
							$view = URL('DataPengajuan/adendum/' . $n->id_pengajuan);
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
								//$view = URL('DataPengajuan/adendum/' . $n->id_pengajuan);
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

							// if ($totalwaktu > $w1 && $totalwaktu > $w2 && $totalwaktu > $w3) {
							// 	$st = "<div style='background-color:red;color:white;'> " . $n->waktu . "/" . $lamakerja . " -Jam</div>";
							// } else if ($totalwaktu > $w2 && $totalwaktu < $w1 && $totalwaktu > $w3) {
							// 	$st = "<div style='background-color:yellow;color:red;'> " . $n->waktu . "/" . $lamakerja . " -Jam</div>";
							// } else if ($totalwaktu < $w2 && $totalwaktu < $w1 && $totalwaktu > $w3) {
							// 	$st = "<div style='background-color:green;color:white;'> " . $n->waktu . "/" . $lamakerja . " -Jam</div>";
							// } else {
								// $st = "<div> " . $n->waktu . "/" . $lamakerja . " -Jam</div>";
								$st = "<div> " . $lamakerja . " -Jam</div>";
							// }

							 if($n->jns_pengujian=="Pengujian"){
								$jenisUji = "<div style='background-color:grey;color:white;padding: 2px;'> " . $n->jns_pengujian . "</div>";
							 } else { 
							 	$jenisUji = "<div style='background-color:yellow;color:black;padding: 2px;'> " . $n->jns_pengujian . "</div>";
							 }
					//    $nomor = substr($n->no_berita_acara,2, 18);  // returns "cde"
					//    $digit = substr($n->no_berita_acara,17, 3); 
					//    $digit2 = date("d",strtotime($n->created_at_kalibrasi));	   
					//    $nomor2 = "IN".$nomor.''.$digit2;
					//    $digit3 = substr($nomor2,20, 2);
					//    $nomor3 = substr($nomor2,0, -5);					   
					//    $digit4 = (int)$digit3 + (int)$digit;
					//    $nomor4 = $nomor3.''.$digit4;


							echo '<tr>';
							echo '<td class="td-toggle-details pos-rel">
                       			<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
                      		</td>';
							echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
							echo '<td style="vertical-align: middle;">' . $n->jns_pengujian.'</td>';
							echo '<td style="vertical-align: middle;">' . $n->kode_lhu.'</td>';
							echo '<td style="vertical-align: middle;">' . $n->kode_sample . '</td>';
							echo '<td style="vertical-align: middle;">' . $n->tgl_generate_lhu . '</td>';
							echo '<td style="vertical-align: middle;">' . $n->start . '</td>';
							echo '<td style="vertical-align: middle;">' . $n->tanggal_pengajuan . '</td>';
							echo '<td style="vertical-align: middle;">' . $n->nama_kontak_pengusul . '</td>';
							echo '<td style="vertical-align: middle;">' . $n->ket_sample . '</td>';
							echo '<td style="vertical-align: middle;">' . $n->no_berita_acara . '</td>';
							echo '<td style="vertical-align: middle;">' . $n->spm . '</td>';
							echo '<td style="vertical-align: middle;">' . $st . ' </td>';
							echo '<td style="vertical-align: middle;">' . $n->jumlah_param . '</td>';
							// echo '<td style="vertical-align: middle;">' . $n->tglttd . '</td>';
							echo '<td style="vertical-align: middle;">' . $n->tgl_terima . '</td>';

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
<link href="{{url('assets/datetimepicker/jquery.datetimepicker.css')}}" rel="stylesheet" type="text/css" />
<script src="{{url('assets/datetimepicker/jquery.datetimepicker.js')}}"></script>
<script src="https://code.highcharts.com/highcharts.js"></script>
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

<!--<script src="https://code.highcharts.com/mapdata/countries/id/id-all.js"></script>-->
@endsection