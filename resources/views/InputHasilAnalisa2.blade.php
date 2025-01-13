<!DOCTYPE html>
<html>
<head>
	<title>Laporan Hasil Uji</title>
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
<!-- <table style="width: 100%; border: 2px solid black;"> -->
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
				<th style="margin-right: -100px; border-right: 3px solid black;">
					<img src="{{ asset('assets/kan_logo.png') }}" style="width: 110px; height: 100px; background-color: white;vertical-align: middle;">
				</th>
			</tr>
			<tr>
				<!-- <td colspan="5" style="border-left: 3px solid black; border-right: 3px solid black;"> -->
				<td colspan="5">	
					<p class="text-title">
						<span class="text-id">LAPORAN HASIL UJI </span>
						<br><span style="font-size: 13pt;" class="text-en">Report of Analysis</span>
					</p>
				</td>
			</tr>
	</table>
	<table width="100%" cellpadding="0" cellspacing="0" style="margin-top: -1px;">
		<tr>
			<td width="20%" class="info-text info-text-right "><p>Tanggal Penerbitan<br><span class="text-en">date of issue</span></p></td>
			<td width="2%" class="info-text"><p>:</p></td>
			<td class="info-text"><p><?php echo date('d-m-Y'); ?></p></td>
			
			<td width="20%" class="info-text info-text-right"><p>Nomor Laporan<br><span class="text-en">Report Number</span></p></td>
			<td width="2%" class="info-text"><p>:</p></td>
			<td class="info-text "><p>{{ $no_pengajuan }}</p></td>
		</tr>

		<tr>
			<td width="20%" class="info-text info-text-right "><p>Kepada<br><span class="text-en">To</span></p></td>
			<td width="2%" class="info-text"><p>:</p></td>
			<td class="info-text"><p>{{$company_pengusul}}<br>{{$alamat_company_pengusul}}</p></td>

			<td width="20%" class="info-text info-text-right"><p>Nomor Analisis<br><span class="text-en">Analysis Number</span></p></td>
			<td width="2%" class="info-text"><p>:</p></td>
			<td class="info-text "><p>19-55-55-55</p></td>
		</tr>
		
		<tr>
			<td colspan="6" class="info-text  "><p>Yang bertanda tangan di bawah ini menerangkan bahwa:<br><span class="text-en">The undersigned certifies that exammination</span></p>
			</td>
		</tr>
		
		<tr>

			<td width="20%" class="info-text info-text-right "><p>Dari contoh<br><span class="text-en">Of the Sample(s)</span></p></td>
			<td width="2%" class="info-text info-text-right"><p>:</p></td>
			<td class="info-text"><p>{{$sample_pengujian}}</p></td>

			<td width="20%" class="info-text info-text-right"><p>Nomor BAPC<br><span class="text-en">BAPC Number</span></p></td>
			<td width="2%" class="info-text"><p>:</p></td>
			<td class="info-text "><p>{{ $no_berita_acara }}</p></td>
		</tr>

		<tr>
			<td width="20%" class="info-text info-text-right "><p>Keterangan contoh<br><span class="text-en">Identity Sample(s)</span></p></td>
			<td width="2%" class="info-text"><p>:</p></td>
			<td class="info-text"><p>{{$keterangan}}</p></td>
						
			<td width="20%" class="info-text info-text-right"><p>Untuk Analisis<br><span class="text-en">For Analysis</span></p></td>
			<td width="2%" class="info-text"><p>:</p></td>
			<td class="info-text "><p>Sesuai Parameter Uji</p></td>
		</tr>


		<tr>
			<td width="20%" class="info-text info-text-right "><p>Tanggal Sampling<br><span class="text-en">Date of Sampling</span></p></td>
			<td width="2%" class="info-text"><p>:</p></td>
			<td class="info-text"><p>{{ $tgl_penerimaan }}</p></td>
					
			<td width="20%" class="info-text info-text-right"><p>Tanggal Penerimaan<br><span class="text-en">Received On</span></p></td>
			<td width="2%" class="info-text"><p>:</p></td>
			<td class="info-text "><p>{{ $tgl_penerimaan }}</p></td>
		</tr>

		<tr>
			<td width="20%" class="info-text info-text-right "><p>Tanggal Analisis<br><span class="text-en">Date of Analysis</span></p></td>
			<td width="2%" class="info-text"><p>:</p></td>
			<td class="info-text"><p>{{ $tgl_pengujian }}</p></td>
			
			<td width="20%" class="info-text info-text-right"><p>Hasil<br><span class="text-en">Results</span></p></td>
			<td width="2%" class="info-text"><p>:</p></td>
			<td class="info-text "><p></p></td>
		</tr>
	</table>	
	<!-- tabel hasil -->
	
	
		
				<table id="tabel-hasil" >
					<thead><tr>
						<th style="text-align:center; width:4%">NO.</th>
						<th style="text-align:center; width:25%">KODE SAMPLE</th>
						<th style="text-align:center; width:40%">JENIS SAMPLE</th>
						<th style="text-align:center; width:37%">KETERANGAN SAMPLE</th>					
					</tr>
					</thead>
				
                <?php 
							$i =1;
							$total = 0;
							if(!empty($sample)){
								foreach($sample as $n){
                                if($n->id_paket == 0)
								{	
								$ket = "Non Paket";
                                }else
								{
								$ket = $n->nama_layanan;	
								}	
                               if($n->total_bayar > 0)
							   {								   
								echo '<tr>';
									echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
									echo '<td style="vertical-align: middle;">'.$n->kode_sample.'</td>';
									echo '<td style="vertical-align: middle;">'.$n->nama_bahan.'</td>';
									echo '<td style="vertical-align: middle;">'.$n->ket_sample.'</td>';				
									
								
							    echo '</tr>';	
							   }
								
								}
							}	
								

				?>				
				
				</table>	
			   
		

	<table id="tabel-hasil" >
		<tr>
			<th width="3%">NO</th>
			<th width="12%">KODE SAMPLE</th>
			<th width="14%">PARAMETER UJI</th>
			<th width="12%">METODE UJI</th>
			<th width="10%">SATUAN</th>
			<th width="20%">BAKU MUTU</th>
			<th width="10%">HASIL UJI</th>
		</tr>
		<?php
			if(!empty($param)){
			$i = 1;
			foreach($param as $p){
				$kriteria_uji 	= !empty($p->kriteria_uji)? $p->kriteria_uji : '';
				$metode_uji		= !empty($p->metode_uji)? $p->metode_uji : '';
				$satuan 		= !empty($p->satuan)? $p->satuan : '';
				$baku_mutu		= !empty($p->baku_mutu)? $p->baku_mutu : '';
				$hasil_analisa 	= !empty($p->hasil_analisa)? $p->hasil_analisa : '';
				$kode_sample	= !empty($p->kode_sample)? $p->kode_sample : '';
				echo "<tr>
					<td>".$i."</td>
					<td>".$kode_sample."</td>
					<td>".$kriteria_uji."</td>
					<td>".$metode_uji."</td>
					<td>".$satuan."</td>
					<td>".$baku_mutu."</td>
					<td>".$hasil_analisa."</td>
				</tr>";
				$i++;
				}
			}
		?>
	</table>
	
	
	
	
	<div style="margin-left: 300px; margin-top: 10px;"><p style="text-align: center; font-size: 10pt; font-weight: bold;">BARISTAND INDUSTRI {{ $nama }}<br>Manajer Teknis/LABBA,</p></div>
	</div>
	<div style="margin-left: 300px; margin-top: 25px;"><p style="font-size: 10pt; text-align: center; font-weight: bold;"><span style="text-decoration: underline;">(_________________________)</span></p></div>
</body>
</html>