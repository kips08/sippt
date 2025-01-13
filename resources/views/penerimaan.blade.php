<html>
<header>
  <style>
    @page { margin: 180px 50px; }
    #header { position: fixed; left: 0px; top: -180px; right: 0px; height: 200px; background-color: none; text-align: center; }
    #footer { position: fixed; left: 0px; bottom: -180px; right: 0px; height: 100px; background-color: lightblue; }
    #footer .page:after { content: counter(page, upper-roman); }
  </style>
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
		
		
		table#sum-hasil{
			width: 90%;
			margin-left: 30px;
			padding: 10px;
		}
		table#sum-hasil tr th{
			border: 0px solid black;
		}
		table#sum-hasil tr td{
			border: 0px solid black;
			vertical-align: middle;
			text-align: center;
		}
		

	</style>
	
</header>	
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
  <div id="header">
    <table id="header-rep">
		<!-- <thead> -->
			<tr>
				<th style="margin-right: -150px; border-left: 3px solid black;">
			  <!-- <img src="/var/www/sippt-bppi/assets/kemenperin_logo.jpg" style="width: 150px; height: 120px; background-color: white; vertical-align: middle;">-->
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
				<!--<img src="/var/www/sippt-bppi/assets/kan_logo.png" style="width: 110px; height: 100px; background-color: white;vertical-align: middle;">-->
						
				<img src="{{ asset('assets/kan_logo.png') }}" style="width: 110px; height: 100px; background-color: white;vertical-align: middle;">
					
						
				</th>
			</tr>				
	
	</table>
	
  </div>
  <div>
  <table>
  <tr>
				<!-- <td colspan="5" style="border-left: 3px solid black; border-right: 3px solid black;"> -->
				<td colspan="5">	
					<p class="text-title">
						<span class="text-id">Berita Acara Penerimaan Contoh</span>
						
					</p>
				</td>
			</tr>
  </table>
  </div>
  
  <div id="content">
		
    <p>
		<table cellpadding="1" cellspacing="0" style="margin-top: -1px;">
		<tr>
			<td width="20%" class="info-text info-text-left "><p>Nomor Order<br></p></td>
			<td width="2%" class="info-text"><p>:</p></td>
			<td class="info-text"><p>{{$pengajuan->no_berita_acara}}</p></td>
			
			<td width="20%" class="info-text info-text-left"><p>Tanggal Penerimaan<br></p></td>
			<td width="2%" class="info-text"><p>:</p></td>
			<td class="info-text "><p>{{date_format(date_create($pengajuan->created_at), 'd-m-Y')}}</p></td>
		</tr>

		<tr>
			<td width="20%" class="info-text info-text-left "><p>ID/Nama Pelanggan</p></td>
			<td width="2%" class="info-text"><p>:</p></td>
			<td class="info-text"><p>{{$pelanggan->kode_pelanggan}}  / {{$pengajuan->company_biaya}}</p></td>
		</tr>
		<tr>
			<td width="20%" class="info-text info-text-left "><p>Alamat Pelanggan</p></td>
			<td width="2%" class="info-text"><p>:</p></td>
			<td class="info-text"><p>{{$pengajuan->alamat_company_biaya}}</p></td>
		</tr>
		
		<tr>
			<td width="20%" class="info-text info-text-left "><p>Merek Contoh</p></td>
			<td width="2%" class="info-text info-text-right"><p>:</p></td>
			<td class="info-text"><p>{{$pengajuan->merek_sample}}</p></td>
		</tr>
		<tr>
			<td width="20%" class="info-text info-text-left"><p>Contoh Diambil Oleh</p></td>
			<td width="2%" class="info-text"><p>:</p></td>
			<td class="info-text"><p>{{$pengajuan->sample_oleh}}</p></td>
		</tr>
	</table>
					
		
		<table id="tabel-hasil" >
		<tr>
			<th width="5%">NO</th>
			<th width="20%">JENIS SAMPLE</th>
			<th width="20%">KETERANGAN SAMPLE</th>
			<th width="20%">PARAMETER UJI</th>		
			<th width="20%">HARGA (Rp)</th>
		</tr>
		<?php
			if(!empty($param)){
			$i = 1;
			
			foreach($param as $p){
				$total = $p->tarif_kriteria_uji;
				echo "<tr>
					<td>".$i."</td>
					<td>".$p->nama_bahan."</td>
					<td>".$p->ket_sample."</td>
					<td>".$p->kriteria_uji."</td>					
					<td>".number_format($total,2)."</td>
				</tr>";
				$i++;
				
				}
			}
		?>
	</table>
	<table id="tabel-hasil" >
					<thead><tr>
						<th style="text-align:center; width:4%">NO.</th>
						<th style="text-align:center; width:25%">KETERANGAN SAMPLE</th>
						<th style="text-align:center; width:40%">KETERANGAN UJI</th>
						<th style="text-align:center; width:37%">HARGA PAKET</th>					
					</tr>
					</thead>
				
                <?php 
							$i =1;
							$total = 0;
							if(!empty($sample)){
								$grandTotal = 0;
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
									echo '<td style="vertical-align: middle;">'.$n->nama_bahan.'</td>';
									echo '<td style="vertical-align: middle;">'.$ket.'</td>';
									echo '<td style="vertical-align: middle;">'.number_format($n->total_bayar,2).'</td>';				
									
								
							    echo '</tr>';	
								$grandTotal += $n->total_bayar;
							   }
								
								}
							}	
								

				?>				
				
				</table>
		<table id="sum-hasil">
		
		<tr>
			<td colspan="3" width="55%" style="text-align: left;">Total Biaya Pengujian</td>
			<td style="text-align: left;"></td>
			<td style="text-align: right;">Rp.{{ number_format($grandTotal, 2) }}</td>
		</tr>
		<?php
			if (!empty($biaya)) {
				foreach ($biaya as $b) {
					echo "<tr>
						<td colspan='3' width='55%' style='text-align: left;'>".$b->nama_biaya."</td>
						<td style='text-align: right;'></td>
						<td style='text-align: right;'>Rp.".number_format($b->nominal,2)."</td>
					</tr>";					

					$grandTotal += $b->nominal;
				}
			}
		?>

		<tr>
			<td colspan="3" width="55%" style='text-align: left;'>Biaya Keseluruhan</td>
			<td style="text-align: left;"></td>
			<td style="text-align: right;">Rp.{{ number_format($grandTotal,2) }}</td>
		</tr>
		
		<?php
		if ($pelanggan->type == 'student') {
			$diskon = $grandTotal * 0.25;
			echo "<tr>
			<td colspan='3' width='55%'>Diskon 25%</td>
			<td style='text-align: left;'></td>
			<td style='text-align: left;'>Rp.".$diskon."</td>
			</tr>";

			$bayar = $grandTotal - $diskon;
			echo "<tr>
				<td colspan='3' width='55%' style='text-align: left;'>Total Bayar</td>
				<td style='text-align: left;'></td>
				<td style='text-align: right;'>Rp.".number_format($bayar,2)."</td>
			</tr>";
		}
		?>

	</table>
	
	



<table>
<tr>
<td style="text-align: center; vertical-align: top;">Pembawa Contoh
</td>
<td style="text-align: center; vertical-align: top;">Penerima Contoh
</td>
</tr>
<tr>
<td style="text-align: center; vertical-align: top;"><br>
			<br>
			<br>
			<br>
			<br>
			<br>{{$pelanggan->nama_pelanggan}}
</td>
<td style="text-align: center; vertical-align: top;"><br>
			<br>
			<br>
			<br>
			<br>
			<br>{{Auth::user()->name}}
</td>
</tr>
</table>
 
  </div>
</body>
</html>