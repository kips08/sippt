<!DOCTYPE html>
<html>
<head>
	<title>Form Penerimaan</title>
	<style type="text/css">
		*{
			box-sizing: border-box;
		}
		@page{
			margin: 0px;
		}
		body{
			margin: 0px;
		}
		* {
            font-family: Verdana, Arial, sans-serif;
        }
		table{
			width: 100%;
			margin-left: 5px;
			border-collapse: collapse;
			empty-cells: show;
		}
		table tr td{
			font-size: 9pt;
			font-weight: normal;
			padding-left:10px;
			/*padding-right: 2px;*/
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
		table#header-rep{
			width: 100%;
			margin-left: 20px;
		}
		table#header-rep th {
			border-bottom: 2px solid black;
			border-left: none !important;
			border-right: none !important;
		}
		table#header-data tr td{
			/*border: 2px solid black;*/
			line-height: 5px;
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
			/*text-align: right;*/
		}
		table#tabel-parameter{
			width: 95%;
			/*padding: 10px;*/
		}
		table#tabel-parameter tr th{
			border: 1px solid black;
			line-height: 20px;
		}
		table#tabel-parameter tr td{
			border: 1px solid black;
			vertical-align: middle;
			text-align: center;
		}
		table#sum-tab{
			margin-top: 10px;
			width: 95%;
		}
		table#sum-tab tr td{
			/*border:2px solid black;*/
		}
		table#footer-tab{
			margin-top: 10px;
			width: 95%;
		}
		table#footer-tab tr td{
			/*border:2px solid black;	*/
		}
		.text-title{
			font-weight: bold;
		}
		.sign-box{
		float: left;
		width: 150px;
		height: 150px;
		}	

	</style>
</head>
<body>
	<div>
	<table id="header-rep">
		<!-- <thead> -->
			<tr>
				<th>
					<img src="{{ asset('assets/kemenperin_logo.jpg') }}" style="width: 200px; height: 150px; background-color: white; vertical-align: middle;">
				</th>
				<th colspan="3" width="65%">
					<p>
						BADAN PENELITIAN DAN PENGEMBANGAN INDUSTRI
						<br> <span style="font-size: 14pt;">BALAI RISET DAN STANDARDISASI INDUSTRI</span>
						<br> <span id="head_add"> Jln. Cut Nyak Dhien No. 377 Lamteumen Timur Banda Aceh 23230 Telp. (0615) 49714 Fax. (0651) 49556 - 6302642
						<br> E-mail: <span style="color: blue">brs_bna@yahoo.com</span> Website: <span style="color: blue">http/baristandaceh.kemenperin.go.id</span></span>
						<br><span style="font-size: 8pt;">BANDA ACEH 23236</span>
					</p>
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
			<td class="info-text"><p>668/InsdL/11/2019</p></td>
			
			<td width="20%" class="info-text info-text-right"><p>Tanggal Penerimaan<br></p></td>
			<td width="2%" class="info-text"><p>:</p></td>
			<td class="info-text "><p><?php echo date('d-m-Y') ?></p></td>
		</tr>

		<tr>
			<td width="20%" class="info-text info-text-right "><p>Komoditi/Produk</p></td>
			<td width="2%" class="info-text"><p>:</p></td>
			<td class="info-text"><p>Air budidaya ikan nila</p></td>
		</tr>
		
		<tr>
			<td width="20%" class="info-text info-text-right "><p>Merek Contoh</p></td>
			<td width="2%" class="info-text info-text-right"><p>:</p></td>
			<td class="info-text"><p>A1, B1, C1, D1</p></td>
		</tr>

		<tr>
			<td width="20%" class="info-text info-text-right "><p>Jumlah contoh</p></td>
			<td width="2%" class="info-text"><p>:</p></td>
			<td class="info-text"><p>4</p></td>
		</tr>

		<tr>
			<td width="20%" class="info-text info-text-right"><p>Contoh Diambil Oleh</p></td>
			<td width="2%" class="info-text"><p>:</p></td>
			<td class="info-text"><p>Pelanggan</p></td>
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
		<tr>
			<td>1</td>
			<td>Nitrat (NO3)</td>
			<td>4</td>
			<td>25.000</td>
			<td>100.000</td>
		</tr>
	</table>
	<table id="sum-tab">
		<tr>
			<td colspan="3" width="55%">Jumlah biaya</td>
			<td style="text-align: right;">Rp</td>
			<td style="text-align: right;">100.000</td>
		</tr>
		<tr>
			<td colspan="3" width="55%">Biaya Peralatan</td>
			<td style="text-align: right;">Rp</td>
			<td style="text-align: right;"></td>
		</tr>
		<tr>
			<td colspan="3" width="55%">Biaya Petugas</td>
			<td style="text-align: right;">Rp</td>
			<td style="text-align: right;"></td>
		</tr>
		<tr>
			<td colspan="3" width="55%">Biaya Transport dan Akomodasi</td>
			<td style="text-align: right;">Rp</td>
			<td style="text-align: right;"></td>
		</tr>
		<tr>
			<td colspan="3" width="55%">Biaya Lain-lain</td>
			<td style="text-align: right;">Rp</td>
			<td style="text-align: right;">10.000</td>
		</tr>
		<tr>
			<td colspan="3" width="55%">Biaya Keseluruhan</td>
			<td style="text-align: right;">Rp</td>
			<td style="text-align: right;">110.000</td>
		</tr>
		<tr>
			<td colspan="3" width="55%">Diskon 25%</td>
			<td style="text-align: right;">Rp</td>
			<td style="text-align: right;">27.500</td>
		</tr>
		<tr>
			<td colspan="3" width="55%">Uang Muka</td>
			<td style="text-align: right;">Rp</td>
			<td style="text-align: right;"></td>
		</tr>
		<tr>
			<td colspan="3" width="55%">Sisa Pembayaran</td>
			<td style="text-align: right;">Rp</td>
			<td style="text-align: right;">82.500</td>
		</tr>
	</table>
	<div style="margin-left: 15px; font-size: 10pt;"><p>Petugas Pengambil Contoh/Penghubung</p></div>
	<table id="footer-tab" style="margin-bottom: 50px">
		<tr>
			<td width="15%" style="text-align: right;">Nama</td>
			<td width="2%" style="text-align: left;">:</td>
			<td width="30%" style="text-align: left;">Miftahul Jannah</td>

			<td width="15%" style="text-align: right;">Nama Perusahaan</td>
			<td width="2%" style="text-align: left;">:</td>
			<td width="30%" style="text-align: left;">Miftahul Jannah</td>
		</tr>
		<tr>
			<td style="text-align: right;">Alamat</td>
			<td style="text-align: left;">:</td>
			<td style="text-align: left;">Baristand Aceh</td>

			<td style="text-align: right; vertical-align: top;">Alamat Perusahaan</td>
			<td style="text-align: left; vertical-align: top;">:</td>
			<td style="text-align: left; vertical-align: top;">Universitas Malikussaleh Fak. Teknik Jurusan Teknik Pertanian Jl. Cot Teungku Ne-Reuleut Kec. Muara Batu-Aceh Utara</td>
		</tr>
		<tr>
			<td style="text-align: right;">Laporan Hasil Ditujukan Kepada</td>
			<td style="text-align: left;">:</td>
		</tr>
		<tr>
			<td style="text-align: right;">Laporan Dibuat Untuk</td>
			<td style="text-align: left;">:</td>
			<td style="text-align: left;">Miftahul Jannah</td>
		</tr>
		<tr>
			<td style="text-align: right; vertical-align: top;">Dengan Alamat</td>
			<td style="text-align: left; vertical-align: top;">:</td>
			<td style="text-align: left; vertical-align: top;">Universitas Malikussaleh Fak. Teknik Jurusan Teknik Pertanian Jl. Cot Teungku Ne-Reuleut Kec. Muara Batu-Aceh Utara</td>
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
			<span style="text-decoration: underline;">Miftahul Jannah</span>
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
			<span style="text-decoration: underline;">Abd. Latief</span>
		</p>
	</div>
</body>
</html>