<!DOCTYPE html>
<html>
<head>
	<title>Form Penerimaan</title>
	<style type="text/css">
		*{
			box-sizing: border-box;
		}
	
		body{
			margin: 0px;
		}
		* {
            font-family: Verdana, Arial, sans-serif;
        }
		table{
			width: 100%;
			margin-left: 15px;
			border-collapse: collapse;
			empty-cells: show;
		}
		table#header-rep{
			width: 100%;
			margin-left: -2px;
		}
		table#header-rep th {
			border-bottom: 2px solid black;
			border-left: none !important;
			border-right: none !important;
		}
		table tr td{
			font-size: 9pt;
			font-weight: bold;
			padding-left:5px;
			padding-right: 2px;
		}
		table tr th{
			font-size: 10pt;
			vertical-align: middle;
			text-align: center;
		}
		table tr{
			position: relative;
			margin-right: -20px;
		}
		#head_add{
			font-size: 6pt;
		}
		.text-en{
			font-style: italic;
			font-weight: normal;
		}
		.text-title{
			text-align: center; 
			font-size: 14pt;
		}
		.info-text{
			vertical-align: top;
			height: 1%;
		}
		.info-text-right{
			text-align: right;
		}
		table#tabel-hasil{
			width: 90%;
			margin-left: 30px;
			padding: 10px;
		}
		table#tabel-hasil tr th{
			border: 1px solid black;
		}
		table#tabel-hasil tr td{
			border: 1px solid black;
			vertical-align: middle;
			text-align: center;
		}
		

	</style>
</head>
<body>
	<?php 
		$no_pengajuan				= !empty($pengajuan->id_pengajuan)? $pengajuan->id_pengajuan : 0;
		$company_pengusul 			= !empty($pengajuan->company_pengusul)? $pengajuan->company_pengusul: ''; 
		$nama 			            = !empty($pengajuan->singkatan)? $pengajuan->singkatan: ''; 
		$alamat 			        = !empty($pengajuan->alamat)? $pengajuan->alamat: ''; 
		$email 			            = !empty($pengajuan->email)? $pengajuan->email: ''; 
		$website 			        = !empty($pengajuan->website)? $pengajuan->website: ''; 
		$alamat_company_pengusul 	= !empty($pengajuan->alamat_company_pengusul)? $pengajuan->alamat_company_pengusul: '';
		$no_berita_acara			= !empty($pengajuan->no_berita_acara)? $pengajuan->no_berita_acara: '';
		$sample_pengujian 			= !empty($pengajuan->sample_pengujian)? $pengajuan->sample_pengujian : '';
		$keterangan		  			= !empty($pengajuan->ket_pengujian)? $pengajuan->ket_pengujian: ''; 
		$uraian 		  			= !empty($pengajuan->uraian_pengujian)? $pengajuan->uraian_pengujian: ''; 
		$tgl_pengujian				= !empty($pengajuan->tgl_pengujian)? date_format(date_create($pengajuan->tgl_pengujian), 'd-m-Y'): '';
		$tgl_penerimaan 			= !empty($pengajuan->created_at)? (date_format(date_create($pengajuan->created_at), 'd-m-Y')): '';

	?>
	<div>
	<table id="header-rep">
		<!-- <thead> -->
			<tr>
				<th style="margin-right: -150px; border-left: 3px solid black;">
					<img src="{{ asset('assets/kemenperin_logo.jpg') }}" style="width: 150px; height: 120px; background-color: white; vertical-align: middle;">
				</th>
				<th colspan="3" width="65%" style="margin-right: -50px;">
					<p>
						BADAN PENELITIAN DAN PENGEMBANGAN INDUSTRI
						<br> BALAI RISET DAN STANDARDISASI INDUSTRI
						<br> LABORATORIUM PENGUJI BARISTAND INDUSTRI {{ $nama }}
						<br> <span id="head_add"> {{ $alamat }}
						<br> E-mail: <span style="color: blue">{{ $email }}</span> Website: <span style="color: blue">{{ $website }}</span></span>
					</p>
				</th>
				<th style="margin-right: -80px; border-right: 3px;">
					<img src="{{ asset('assets/kan_logo.png') }}" style="width: 90px; height: 100px; background-color: white;vertical-align: middle;">
				</th>
			</tr>
			<tr>
				<td colspan="5">	
					<p class="text-title">
						<span class="text-id">Berita Acara Penerimaan Contoh</span>
					</p>
				</td>
			</tr>
	</table>
	<table cellpadding="0" cellspacing="0" style="margin-top: -1px;" id="header-data">
		<tr>
			<td width="20%" class="info-text info-text-right "><p>No Berita Acara<br></p></td>
			<td width="2%" class="info-text"><p>:</p></td>
			<td class="info-text"><p>{{$pengajuan->no_berita_acara}}</p></td>
			
			<td width="20%" class="info-text info-text-right"><p>Tanggal Penerimaan<br></p></td>
			<td width="2%" class="info-text"><p>:</p></td>
			<td class="info-text "><p>{{date_format(date_create($pengajuan->created_at), 'd-m-Y')}}</p></td>
		</tr>

		<tr>
			<td width="20%" class="info-text info-text-right "><p>Komoditi/Produk</p></td>
			<td width="2%" class="info-text"><p>:</p></td>
			<td class="info-text"><p>{{$pengajuan->sample_pengujian}}</p></td>
		</tr>
		
		<tr>
			<td width="20%" class="info-text info-text-right "><p>Merek Contoh</p></td>
			<td width="2%" class="info-text info-text-right"><p>:</p></td>
			<td class="info-text"><p>{{$pengajuan->merek_sample}}</p></td>
		</tr>

		<tr>
			<td width="20%" class="info-text info-text-right "><p>Jumlah contoh</p></td>
			<td width="2%" class="info-text"><p>:</p></td>
			<td class="info-text"><p>{{$pengajuan->qty_pengujian}}</p></td>
		</tr>

		<tr>
			<td width="20%" class="info-text info-text-right"><p>Contoh Diambil Oleh</p></td>
			<td width="2%" class="info-text"><p>:</p></td>
			<td class="info-text"><p>{{$pengajuan->sample_oleh}}</p></td>
		</tr>
	</table>	
	<!-- tabel hasil -->

	<table id="tabel-parameter" >
		<tr>
			<th width="5%">NO</th>
			<th width="20%">KOMODITI/PARAMETER</th>
			<th width="15%">JUMLAH</th>
			<th width="20%">HARGA SATUAN (Rp)</th>
			<th width="20%">TOTAL (Rp)</th>
		</tr>
		<?php
			if(!empty($param)){
			$i = 1;
			$grandTotal = 0;
			foreach($param as $p){
				$total = $p->tarif_kriteria_uji * $pengajuan->qty_pengujian;
				echo "<tr>
					<td>".$i."</td>
					<td>".$p->kriteria_uji."</td>
					<td>".$pengajuan->qty_pengujian."</td>
					<td>".$p->tarif_kriteria_uji."</td>
					<td>".number_format($total,2)."</td>
				</tr>";
				$i++;
				$grandTotal += $total;
				}
			}
		?>
	</table>
	<table id="sum-tab">
		<tr>
			<td colspan="3" width="55%">Jumlah biaya</td>
			<td style="text-align: right;">Rp</td>
			<td style="text-align: right;">{{ number_format($grandTotal, 2) }}</td>
		</tr>
		<?php
			if (!empty($biaya)) {
				foreach ($biaya as $b) {
					echo "<tr>
						<td colspan='3' width='55%'>".$b->nama_biaya."</td>
						<td style='text-align: right;'>Rp</td>
						<td style='text-align: right;'>".number_format($b->nominal,2)."</td>
					</tr>";					

					$grandTotal += $b->nominal;
				}
			}
		?>

		<tr>
			<td colspan="3" width="55%">Biaya Keseluruhan</td>
			<td style="text-align: right;">Rp</td>
			<td style="text-align: right;">{{ number_format($grandTotal,2) }}</td>
		</tr>
		<tr>
			<td></td>
		</tr>
		<tr>
			<td></td>
		</tr>
		<?php
		if ($pelanggan->type == 'student') {
			$diskon = $grandTotal * 0.25;
			echo "<tr>
			<td colspan='3' width='55%'>Diskon 25%</td>
			<td style='text-align: right;'>Rp</td>
			<td style='text-align: right;'>".$diskon."</td>
			</tr>";

			$bayar = $grandTotal - $diskon;
			echo "<tr>
				<td colspan='3' width='55%'>Total Bayar</td>
				<td style='text-align: right;'>Rp</td>
				<td style='text-align: right;'>".number_format($bayar,2)."</td>
			</tr>";
		}
		?>

	</table>
	<div style="margin-left: 15px; font-size: 10pt;"><p>Petugas Pengambil Contoh/Penghubung</p></div>
	<table id="footer-tab" style="margin-bottom: 50px">
		<tr>
			<td width="15%" style="text-align: right;">Nama</td>
			<td width="2%" style="text-align: left;">:</td>
			<td width="30%" style="text-align: left;">{{Auth::user()->name}}</td>

			<td width="15%" style="text-align: right;">Nama Perusahaan</td>
			<td width="2%" style="text-align: left;">:</td>
			<td width="30%" style="text-align: left;">{{$pengajuan->company_pengusul}}</td>
		</tr>
		<tr>
			<td style="text-align: right;">Alamat</td>
			<td style="text-align: left;">:</td>
			<td style="text-align: left;">Baristand Aceh</td>

			<td style="text-align: right; vertical-align: top;">Alamat Perusahaan</td>
			<td style="text-align: left; vertical-align: top;">:</td>
			<td style="text-align: left; vertical-align: top;">{{$pengajuan->alamat_company_pengusul}}</td>
		</tr>
		<tr>
			<td style="text-align: right;">Laporan Hasil Ditujukan Kepada</td>
			<td style="text-align: left;">:</td>
		</tr>
		<tr>
			<td style="text-align: right;">Laporan Dibuat Untuk</td>
			<td style="text-align: left;">:</td>
			<td style="text-align: left;">{{$pelanggan->nama_pelanggan}}</td>
		</tr>
		<tr>
			<td style="text-align: right; vertical-align: top;">Dengan Alamat</td>
			<td style="text-align: left; vertical-align: top;">:</td>
			<td style="text-align: left; vertical-align: top;">{{$pelanggan->alamat}}</td>
		</tr>
	</table>

	<div style="margin-left: 200px;" class="sign-box">
		<p style="text-align: center; font-size: 9pt; font-weight: bold;">Pembawa Contoh
			<br>
			<br>
			<br>
			<br>
			<br>
			<br>
			<br>
			<span style="text-decoration: underline;">{{$pelanggan->nama_pelanggan}}</span>
		</p>
	</div>
	<div style="margin-left: 80px;" class="sign-box">
		<p style="text-align: center; font-size: 9pt; font-weight: bold;">Penerima Contoh
			<br>
			<br>
			<br>
			<br>
			<br>
			<br>
			<br>
			<span style="text-decoration: underline;">{{Auth::user()->name}}</span>
		</p>
	</div>
</body>
</html>