@extends('layouts.app')
@section('title','Dashboard Pengujian')
@section('judul_utama','Dashboard')
@section('judul_sub','Pengujian')
<link href="{{url('highcarts/code/css/highcharts.css')}}" rel="stylesheet" type="text/css" />
@section('isi')
<div class="card-body">
	<div class="row">
		<br>
		<br>

		<div class="col-md-12">
			<h1>Transaksi</h1>
			<div class="table-responsive">
				<table id="example88" class="d-style w-100 table text-dark-m1 text-95 border-y-1 brc-black-tp11 collapsed dtr-table">
					<thead>
						<tr>
							<th class="td-toggle-details border-0 bgc-white shadow-sm"></th>
							<th style="text-align:center; width:4%">No.</th>
							<th style="text-align:center; width:5%">Nomor Order</th>
							<th style="text-align:center; width:17%">Kode Sample</th>
							<th style="text-align:center; width:17%">Jenis Pengujian</th>				
							<th style="text-align:center; width:17%">Reset Print LHU</th>
							<th style="text-align:center; width:17%">Reset Print Elektronik LHU</th>
							
						</tr>
					</thead>
					<tbody class="pos-rel">
						<?php
						$i = 1;
						if (!empty($pengajuan)) {
							foreach ($pengajuan as $n) {
			

								if ($n->status == 4) {
									$status = "<div style='background-color:green;color:white;'>Sudah Selesai</div>";
									//$view = URL('DataPengajuan/view/' . $n->id_pengajuan);
								} else if ($n->status == 0) {
									$status = "<div style='background-color:red;color:white;'>Draft</div>";
									$view = URL('sample/' . $n->id_pengajuan);
								} else {
									
								$status = $n->aktivitas;
								}

									
								echo '<tr>';
								echo '<td class="td-toggle-details pos-rel">
									<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
								</td>';
								echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
								echo '<td style="vertical-align: middle;">' . $n->no_berita_acara . '</td>';
								echo '<td style="vertical-align: center;">' . $n->kode_sample . '</td>';
								echo '<td style="text-align: center;">' . $n->ket_jns_pengujian . '</td>';	
								echo '<td style="text-align: center;"><button type="button" id="' . $n->id_sample . '" class="btn btn-danger btn_delete_param">'.$n->jml_print.'</button></td>';							
								echo '<td style="text-align: center;"><button type="button" id="' . $n->id_sample . '" class="btn btn-danger btn_delete_param_elektronik">'.$n->jml_print_elektro.'</button></td>';							
								echo '</tr>';
							}
						}
						?>
					</tbody>

				</table>
			</div>						
		</div>

		<br>
		<br>
		<br>
		<div class="col-md-12">
		<h1>Adendum</h1>
			<div class="table-responsive">
				<table id="example99" class="d-style w-100 table text-dark-m1 text-95 border-y-1 brc-black-tp11 collapsed dtr-table">
					<thead>
						<tr>
							<th class="td-toggle-details border-0 bgc-white shadow-sm"></th>
							<th style="text-align:center; width:4%">No.</th>
							<th style="text-align:center; width:5%">Nomor Order</th>
							<th style="text-align:center; width:17%">Kode Sample</th>
							<th style="text-align:center; width:17%">Jenis Pengujian</th>				
							<th style="text-align:center; width:17%">Reset Print LHU</th>
							<th style="text-align:center; width:17%">Reset Print Elektronik LHU</th>
							
						</tr>
					</thead>
					<tbody class="pos-rel">
						<?php
						$i = 1;
						if (!empty($pengajuan_adendum)) {
							foreach ($pengajuan_adendum as $n) {
			

								if ($n->status == 4) {
									$status = "<div style='background-color:green;color:white;'>Sudah Selesai</div>";
									//$view = URL('DataPengajuan/view/' . $n->id_pengajuan);
								} else if ($n->status == 0) {
									$status = "<div style='background-color:red;color:white;'>Draft</div>";
									$view = URL('sample/' . $n->id_pengajuan);
								} else {
									
								$status = $n->aktivitas;
								}

									
								echo '<tr>';
								echo '<td class="td-toggle-details pos-rel">
									<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
								</td>';
								echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
								echo '<td style="vertical-align: middle;">' . $n->no_berita_acara . '</td>';
								echo '<td style="vertical-align: center;">' . $n->kode_sample . '</td>';
								echo '<td style="text-align: center;">' . $n->ket_jns_pengujian . '</td>';	
								echo '<td style="text-align: center;"><button type="button" id="' . $n->id_sample_adendum . '" class="btn btn-danger btn_delete_param_adendum">'.$n->jml_print.'</button></td>';							
								echo '<td style="text-align: center;"><button type="button" id="' . $n->id_sample_adendum . '" class="btn btn-danger btn_delete_param_adendum_elektronik">'.$n->jml_print_elektro.'</button></td>';							
								echo '</tr>';
							}
						}
						?>
					</tbody>

				</table>
			</div>
		</div>

		<br>
		<br>
		<br>
		<div class="col-md-12">
		<h1>Kwitansi</h1>
			<div class="table-responsive">
				<table id="example77" class="d-style w-100 table text-dark-m1 text-95 border-y-1 brc-black-tp11 collapsed dtr-table">
					<thead>
						<tr>
							<th class="td-toggle-details border-0 bgc-white shadow-sm"></th>
							<th style="text-align:center; width:4%">No.</th>
							<th style="text-align:center; width:5%">Nomor Order</th>
							<th style="text-align:center; width:17%">Nomor Billing</th>
							<th style="text-align:center; width:17%">Jenis Pengujian</th>				
							<th style="text-align:center; width:17%">Reset Print LHU</th>
							
						</tr>
					</thead>
					<tbody class="pos-rel">
						<?php
						$i = 1;
						if (!empty($pengajuan_kwitansi)) {
							foreach ($pengajuan_kwitansi as $n) {
								$status = $n->tte_kwitansi > 0 ? "1" : "0"; 
								echo '<tr>';
								echo '<td class="td-toggle-details pos-rel">
									<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
								</td>';
								echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
								echo '<td style="vertical-align: middle;">' . $n->no_berita_acara . '</td>';
								echo '<td style="vertical-align: center;">' . $n->no_billing . '</td>';
								echo '<td style="text-align: center;">' . $n->ket_jns_pengujian . '</td>';	
								echo '<td style="text-align: center;"><button type="button" id="' . $n->id_pengajuan . '" class="btn btn-danger btn_delete_param_kwitansi">'.$status.'</button></td>';							
								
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
<script type="text/javascript">
	$("#success-alert").hide();
	$("input").attr("autocomplete", "off");

	$(function() {
		$('#example88').dataTable({
			responsive: true
		});
		$('#example99').dataTable({
			responsive: true
		});
		$('#example77').dataTable({
			responsive: true
		});
	});

	function currencyFormat(num) {
		return 'Rp' + num.toFixed(2).replace(/(\d)(?=(\d{3})+(?!\d))/g, 'Rp.1,')
	}
	$(document).on('click', '.btn_delete_param', function (e) {
		e.preventDefault();
		e.stopPropagation();
			var id = $(this).attr('id');
			if(confirm("Apakah anda yakin akan mereset print LHU?")){
				//alert(id);
				//var url = "{{ url('DataPengajuan/resetlhu') }}";
				var url = "{{ url('DataPengajuan/resetlhu') }}";
				$.ajax({
					data : {id_sample : id, _token : "{{ csrf_token() }}"},
					url : url,
					type : "POST",
					success : function(response){
						window.location.reload();
					}
				});
			}else{
				return false;
			}
	});
	$(document).on('click', '.btn_delete_param_elektronik', function (e) {
		e.preventDefault();
		e.stopPropagation();
			var id = $(this).attr('id');			
			if(confirm("Apakah anda yakin akan mereset print LHU?")){
				//alert(id);
				//var url = "{{ url('DataPengajuan/resetlhu') }}";
				var url = "{{ url('DataPengajuan/resetlhuelektronik') }}";
				$.ajax({
					data : {id_sample : id, _token : "{{ csrf_token() }}"},
					url : url,
					type : "POST",
					success : function(response){
						window.location.reload();
					}
				});
			}else{
				return false;
			}
	});
	$(document).on('click', '.btn_delete_param_adendum', function (e) {
		e.preventDefault();
		e.stopPropagation();
			var id = $(this).attr('id');
			if(confirm("Apakah anda yakin akan mereset print LHU?")){
				//alert(id);
				//var url = "{{ url('DataPengajuan/resetlhuadendum') }}";
				var url = "{{ url('DataPengajuan/resetlhuadendum') }}";
				$.ajax({
					data : {id_sample : id, _token : "{{ csrf_token() }}"},
					url : url,
					type : "POST",
					success : function(response){
						window.location.reload();
					}
				});
			}else{
				return false;
			}
	});
	$(document).on('click', '.btn_delete_param_adendum_elektronik', function (e) {
		e.preventDefault();
		e.stopPropagation();
			var id = $(this).attr('id');
			if(confirm("Apakah anda yakin akan mereset print LHU?")){
				//alert(id);
				//var url = "{{ url('DataPengajuan/resetlhuadendum') }}";
				var url = "{{ url('DataPengajuan/resetlhuadendumelektronik') }}";
				$.ajax({
					data : {id_sample : id, _token : "{{ csrf_token() }}"},
					url : url,
					type : "POST",
					success : function(response){
						window.location.reload();
					}
				});
			}else{
				return false;
			}
	});
	$(document).on('click', '.btn_delete_param_kwitansi', function (e) {
		e.preventDefault();
		e.stopPropagation();
			var id = $(this).attr('id');
			if(confirm("Apakah anda yakin akan mereset print Kwitansi?")){
				//alert(id);
				//var url = "{{ url('DataPengajuan/resetlhuadendum') }}";
				var url = "{{ url('DataPengajuan/resetkwitansi') }}";
				$.ajax({
					data : {id_pengajuan : id, _token : "{{ csrf_token() }}"},
					url : url,
					type : "POST",
					success : function(response){
						window.location.reload();
					}
				});
			}else{
				return false;
			}
	});
</script>

 
@endsection