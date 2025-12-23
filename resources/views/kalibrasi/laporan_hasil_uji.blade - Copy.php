<html>
<head>
  <style>
    @page { margin: 180px 50px; }
    #header { position: fixed; left: 0px; top: -180px; right: 0px; height: 100px; background-color: none; text-align: center; }
    #footer { position: fixed; left: 0px; bottom: -180px; right: 0px; height: 100px; background-color: lightblue; }
    #footer .page:after { content: counter(page, upper-roman); }
	.page_break { page-break-before: always; }
	div.page_break + div.page_break{
    page-break-before: always;
}
  </style>
 	<style type="text/css">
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
<body>
	<?php 
		$no_pengajuan				= !empty($pengajuan->id_pengajuan)? $pengajuan->id_pengajuan : 0;
		$company_pengusul 			= !empty($pengajuan->nama_kontak_pengusul)? $pengajuan->nama_kontak_pengusul: ''; 	
		$id_satker		 			= !empty($pengajuan->id_satker)? $pengajuan->id_satker: ''; 
		$nama 			            =  strtoupper($datasatker->nama_satker); 
		$singkatan 			        =  !empty($datasatker->singkatan)? $datasatker->singkatan: ''; 
		$alamat 			        =  strtoupper($datasatker->alamat); 
		$email 			            = !empty($pengajuan->email)? $pengajuan->email: ''; 
		$website 			        = !empty($pengajuan->website)? $pengajuan->website: ''; 
		$alamat_company_pengusul 	= !empty($pengajuan->alamat_kontak_pengusul)? $pengajuan->alamat_kontak_pengusul: '';
		$no_berita_acara			= !empty($pengajuan->no_berita_acara)? $pengajuan->no_berita_acara: '';
		$ket_pengujian 			   = !empty($pengajuan->ket_pengujian)? $pengajuan->ket_pengujian : '';
		$uraian_pengujian  			= !empty($pengajuan->uraian_pengujian)? $pengajuan->uraian_pengujian: ''; 
		$merk_sample  			    = !empty($pengajuan->merek_sample)? $pengajuan->merek_sample: ''; 
		
		$lhunote 		  			= !empty($pengajuan->lhunote)? $pengajuan->lhunote: ''; 
		$kesimpulan 		  		= !empty($pengajuan->lhu_simpul)? $pengajuan->lhu_simpul: '';
		
		$tgl_pengujian				= !empty($pengajuan->tgl_pengujian)? date_format(date_create($pengajuan->tgl_pengujian), 'd-m-Y'): '';
		$tgl_penerimaan 			= !empty($pengajuan->created_at)? (date_format(date_create($pengajuan->created_at), 'd-m-Y')): '';

        $kode_lhu					= DB::table('tbl_uji_sample')->where('sample_satker',  $id_satker)->whereNotNull('kode_lhu')->latest()->first();
		
		$tgl_ana			        = DB::table('tbl_history_pengajuan')->where('id_pengajuan',  $no_pengajuan)->where('urutan',7)->latest()->first();
		$tgl_samp			        = DB::table('tbl_history_pengajuan')->where('id_pengajuan',  $no_pengajuan)->where('urutan',6)->latest()->first();
		
		
		$kode_lab					= DB::table('tbl_uji_parameter')->join('tbl_laboratorium', 'tbl_laboratorium.id_koorlab','=', 'tbl_uji_parameter.id_koorlab')->groupBy('tbl_uji_parameter.id_koorlab')->where('tbl_uji_parameter.id_pengajuan',$no_pengajuan)->first();	
       // echo $kode_lab->kode_lab;		
		$kode_lhu = $kode_lhu->kode_lhu;
		$tgl_analisis = date_format(date_create($tgl_ana->created_at), 'd-m-Y');		
		$tgl_sampe = date_format(date_create($tgl_samp->created_at), 'd-m-Y');
		
		$kan = !empty($pengajuan->kan)? $pengajuan->kan: ''; 		
		
	?>
	<div id="header" style="height:100px;">
     <table id="header-rep">		
			<tr>
				@if($kan == 1)
				<th style="margin-right: -150px; border-left: 1px solid black;">
			       <!--<img src="/opt/lampp/htdocs/sippt_2020/assets/kemenperin_logo.jpg" style="width: 150px; height: 120px; background-color: white; vertical-align: middle;">-->
					<img src="{{ asset('assets/kemenperin_logo.jpg') }}" style="width: 200px; height: 160px; background-color: white; vertical-align: middle;">
				</th>
				<th colspan="3" width="65%" style="margin-right: -50px;">
					<p>
						{{ $nama }}						
						<br> LABOTARIUM KALIBRASI
						<br> {{ $alamat }}<span id="head_add">
						<br> E-mail: <span style="color: blue">{{ $email }}</span> Website: <span style="color: blue">{{ $website }}</span></span>
					</p>
				</th>
				
				<th style="margin-right: -100px; border-right: 3px solid black;">				
		     <!--<img src="/opt/lampp/htdocs/sippt_2020/assets/kan_logo.png" style="width: 110px; height: 100px; background-color: white;vertical-align: middle;">-->
			<img src="{{ asset('assets/kan_logo.png') }}" style="width: 110px; height: 100px; background-color: white;vertical-align: middle;">
          <br>
						
				</th>

        @else
        <th style="margin-right: -150px; border-left: 3px solid black;">
          <!--<img src="/opt/lampp/htdocs/sippt_2020/assets/kemenperin_logo.jpg" style="width: 150px; height: 120px; background-color: white; vertical-align: middle;">-->
		 <img src="{{ asset('assets/kemenperin_logo.jpg') }}" style="width: 230px; height: 150px; background-color: white; vertical-align: middle;">
				</th>
				<th colspan="3" width="65%" style="margin-right: -50px;">
					<p>
						<br> 						
						<br> {{ $nama }}
						<br> LABOTARIUM KALIBRASI
						<br>  {{ $alamat }}<span id="head_add">
						<br> E-mail: <span style="color: blue">{{ $email }}</span> Website: <span style="color: blue">{{ $website }}</span></span>
					</p>
				</th>		
	                					
				@endif
				
			</tr>
	</table>
   </div>
  <table>  
  <tr>
	<td colspan="5">	
	                	<p class="text-title">
						<span class="text-id" style="text-decoration: underline;">SERTIFIKAT KALIBRASI </span>
						<br><span style="font-size: 10pt;" class="text-en">CALIBRATION CERTIFICATE</span>
					</p>
				</td>
			</tr>
  </table>
  </div>
  
  <div id="content">
		
    <p>
	<table width="100%" cellpadding="0" cellspacing="0" style="margin-top: -1px;">
	    <tr><td colspan="3"><p style="text-decoration: underline;">IDENTITAS ALAT,<span class="text-en">Equipment Identity</span> </p></td></tr>
		<tr>		    
			<td width="40%" class="info-text info-text-left">Nama /<span class="text-en">Name</span></td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><?php echo $merk_sample;?><br></td>
		</tr>
        <tr>		    
			<td width="40%" class="info-text info-text-left ">Pabrik Pembuat /<span class="text-en">Manufacture</span></td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><?php echo $merk_sample; ?><br></td>
		</tr>
		
		<tr>		    
			<td width="40%" class="info-text info-text-left ">Tipe /<span class="text-en">Type</span></td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><?php echo $merk_sample; ?><br></td>
		</tr>
		
		<tr>		    
			<td width="40%" class="info-text info-text-left ">Nomor Seri /<span class="text-en">Serial Number</span></td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><?php echo $merk_sample; ?><br></td>
		</tr>
		
		<tr>		    
			<td width="40%" class="info-text info-text-left ">Resolusi /<span class="text-en">Resolution</span></td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><?php echo $ket_pengujian; ?><br></td>
		</tr>
		
		<tr>		    
		<td width="40%" class="info-text info-text-left ">Tanggal diterima alat /<span class="text-en">Date of Acceptance</span></td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><?php echo $tgl_penerimaan; ?><br></td>
		</tr>
		
		<tr>		    
		<td width="40%" class="info-text info-text-left ">Tanggal Kalibrasi /<span class="text-en">Date of Calibration</span></td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><?php echo $tgl_pengujian;?><br></td>
		</tr>
				
	   <tr><td colspan="3"><p style="text-decoration: underline;">IDENTITAS PEMILIK,<span class="text-en">Owner Identity</span> </p></td></tr>
		<tr>		    
			<td width="40%" class="info-text info-text-left">Nama /<span class="text-en">Name</span></td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><?php echo $company_pengusul; ?><br></td>
		</tr>
	    <tr>		    
			<td width="40%" class="info-text info-text-left">Alamat /<span class="text-en">Address</span></td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><?php echo $alamat_company_pengusul; ?><br></td>
		</tr>		
	   <tr><td colspan="3"><p>IDENTITAS STANDARD,<span class="text-en">Standard Identity</span> </p></td></tr>
		<tr>		    
			<td width="40%" class="info-text info-text-left">Nama /<span class="text-en">Name</span></td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><?php echo $merk_sample; ?><br></td>
		</tr>
		<tr>		    
			<td width="40%" class="info-text info-text-left">Ketertelusuran /<span class="text-en">Traceability</span></td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><?php echo $ket_pengujian; ?><br></td>
		</tr>
		
		<tr><td colspan="3"><br></td></tr>
		<tr>		    
			<td width="40%" class="info-text info-text-left " style="text-decoration: underline;">PARAMETER KALIBRASI,<span class="text-en">Item of Calibrations</span> </td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text">
					<?php $info = '';
					foreach($param as $p)
					{
						$info = $info.', '.$p->kriteria_uji;
					}
					echo substr($info, 2);
					?>
			<br><br></td>
			
		</tr>	
		<tr>		    
			<td width="40%" class="info-text info-text-left " style="text-decoration: underline;">HASIL KALIBRASI,<span class="text-en">Result of Calibrations</span> </td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text">Pada Halaman ke-2<br></td>
		</tr>		
	</table>
   
   <table>
     <tr>
    <td colspan="2">	
	
	</td>
	</tr>
	<tr>
    <td colspan="2">
	
	
	</td>
	</tr>
   <tr>
    <td>
	
	<p style="text-align:left; font-size: 10pt; font-weight: bold;"> 
    SCAN CODE</p>
	</td>
	 <td>
	 <p style="text-align: center; font-size: 10pt; font-weight: bold;">Diterbitkan tanggal <?php echo $tgl_analisis;?><br>
	 Manajer Teknis/LABBA,</p>
	</td>
   </tr>
  
      <tr>
    <td>
	<img height="70" width="70" src="data:image/png;base64,{{ DNS2D::getBarcodePNG($no_berita_acara,'QRCODE') }}" alt="barcode" />
<br>
     <br>
	</td>
	 <td>
	  <br>
     <br>  
 
	 <p style="font-size: 10pt; text-align: center; font-weight: bold;"><span style="text-decoration: underline;">(_________________________)</span></p>
	</td>
   </tr>
    </table>
   
<div class="page_break">
	
		<table id="tabel-hasil" >
		<tr>
			<th width="3%">NO</th>
			<th width="12%">PARAMETER</th>
			<th width="12%">METODE</th>
			<th width="12%">ACUAN</th>
			<th width="10%">NILAI ALAT</th>
			<th width="10%">NILAI ACUAN</th>
			<th width="10%">NILAI KOREKSI</th>
			<th width="10%">NILAI TIDAK PASTI</th>
		</tr>
		<?php
			if(!empty($param)){
			$i = 1;
			foreach($param as $p){
				$kriteria_uji 	= !empty($p->kriteria_uji)? $p->kriteria_uji : '';
				$kl_acuan		= !empty($p->kl_acuan)? $p->kl_acuan : '';
				$kl_metode		= !empty($p->kl_metode)? $p->kl_metode : '';
				$kl_nilai_alat 		= !empty($p->kl_nilai_alat)? $p->kl_nilai_alat : '';
				$kl_nilai_acuan		= !empty($p->kl_nilai_acuan)? $p->kl_nilai_acuan : '';
				$kl_nilai_koreksi 	= !empty($p->kl_nilai_koreksi)? $p->kl_nilai_koreksi : '';
				$kl_nilai_tidak_pasti	= !empty($p->kl_nilai_tidak_pasti)? $p->kl_nilai_tidak_pasti : '';

				
				echo "<tr>
					<td>".$i."</td>
					<td>".$kriteria_uji."</td>
					<td>".$kl_metode."</td>
					<td>".$kl_acuan."</td>
					<td>".$kl_nilai_alat."</td>
					<td>".$kl_nilai_acuan."</td>
					<td>".$kl_nilai_koreksi."</td>
					<td>".$kl_nilai_tidak_pasti."</td>
				</tr>";
				$i++;
				}
			}
		?>
	</table>
  	</div>	 
</body>
</html>