<html>
<head>
<style>
.button {
  border: none;
  color: white;
  padding: 15px 32px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 16px;
  margin: 4px 2px;
  cursor: pointer;
}

.button1 {background-color: #4CAF50;} /* Green */
.button2 {background-color: #008CBA;} /* Blue */
</style>
</head>
<body>
	<?php 
		$no_pengajuan				= !empty($pengajuan->id_pengajuan)? $pengajuan->id_pengajuan : 0;		  
		$acuan = !empty($pengajuan->acuan)? $pengajuan->acuan: '';
		$periode = !empty($pengajuan->periode)? $pengajuan->periode: 0;
		$jmlhari = !empty($pengajuan->jml_hari)? (int)$pengajuan->jml_hari: 0;
		$qty_ppc = !empty($pengajuan->qty_ppc)? (int)$pengajuan->qty_ppc: 0;
		$qty = !empty($pengajuan->qty_pengujian)? (int)$pengajuan->qty_pengujian: ''; 
		$bsert = !empty($pengajuan->bsert)? $pengajuan->bsert: 0;
		$email = !empty($pengajuan->email)? $pengajuan->email: ''; 
		$website 			        = !empty($pengajuan->website)? $pengajuan->website: ''; 
		
		$alamat	= !empty($pengajuan->alamat_kontak_pengusul)? $pengajuan->alamat_kontak_pengusul: '';
		
		$nama 	= !empty($pengajuan->nama_kontak_pengusul)? $pengajuan->nama_kontak_pengusul: '';		
		$no_berita_acara= !empty($pengajuan->no_berita_acara)? $pengajuan->no_berita_acara: '';
		$kode_pelanggan = !empty($pelanggan->kode_pelanggan)? $pelanggan->kode_pelanggan: '';		
		
		$sample_pengujian 			= !empty($pengajuan->sample_pengujian)? $pengajuan->sample_pengujian : '';
		$keterangan		  			= !empty($pengajuan->ket_pengujian)? $pengajuan->ket_pengujian: ''; 
		$uraian 		  			= !empty($pengajuan->uraian_pengujian)? $pengajuan->uraian_pengujian: ''; 
		$tgl_pengujian				= !empty($pengajuan->tgl_pengujian)? date_format(date_create($pengajuan->tgl_pengujian), 'd-m-Y'): '';
		$tgl_penerimaan 			= !empty($pengajuan->created_at)? (date_format(date_create($pengajuan->created_at), 'd-m-Y')): '';
		 
	?>
           <table  align="center">
			<tr>
			<td style="border-left: 1px;">
            <table>
			<tr>
				<td style="border-left: 1px;">
			  <!-- <img src="/var/www/sippt-bppi/assets/kemenperin_logo.jpg" style="width: 150px; height: 120px; background-color: white; vertical-align: middle;">-->
			  <img src="{{ asset('assets/kemenperin_logo.jpg') }}" style="width: 150px; height: 120px; background-color: white; vertical-align: middle;">
				</td>
				<td>
					 <div align="center">
						BADAN PENELITIAN DAN PENGEMBANGAN INDUSTRI
						<br> BALAI RISET DAN STANDARDISASI INDUSTRI
						<br> LABORATORIUM PENGUJI BARISTAND INDUSTRI {{ $datasatker->singkatan }}
						<br> <span id="head_add"> {{ $alamat }}
						<br> E-mail: <span style="color: blue">{{ $email }}</span> Website: <span style="color: blue">{{ $website }}</span></span>
					 </div>
				</td>
				<td>
				<!--<img src="/var/www/sippt-bppi/assets/kan_logo.png" style="width: 110px; height: 100px; background-color: white;vertical-align: middle;">-->
						
				<img src="{{ asset('assets/kan_logo.png') }}" style="width: 110px; height: 100px; background-color: white;vertical-align: middle;">
						
			</td>
			</tr>
			<tr>
			<td colspan="3">
			
			<hr>
			
			</td>
            </tr>			
            
	</table>
	</td>
	</tr>
     <tr>
	 <td>
  
    <table width="770" border="0">	
	<tr>
	<td colspan="3"  style="white-space:nowrap" width="100%" align="left"><div align="center"><b><br><br>PERSIAPAN PPC</div><br><br></b></td>
	</tr>
	
	<tr>
	<td width="15%">Kode Pelanggan</td><td width="2%">:</td><td width="80%"><b><?php echo $kode_pelanggan; ?></b></td>
	</tr>
	<tr>
	<td width="15%">Nama</td><td width="2%">:</td><td width="80%"><b><?php echo $nama; ?></b></td>
	</tr>
	<tr>
	<td width="15%">Alamat</td><td width="2%">:</td><td width="80%"><b><?php echo $alamat; ?></b></td>
	</tr>
	<tr>
	<td width="15%">Nomor Order</td><td width="2%">:</td><td width="80%"><b><?php echo $no_berita_acara; ?></b></td>
	</tr>
	
	</table>
	</td>
	</tr>    
    <tr>
    <td>
	
    <table width="770"   align="left" border="1" >
	<tr >
	<td width="2%" >No</td><td width="78%" colspan="3">Contoh</td>
	</tr>
		<tr>
	<td width="2%" ></td><td width="20%" colspan="2">Parameter Uji</td><td width="40%"> 
	   <?php $info = ''; 
					foreach($param as $p)
					{ 
						$info = $info.', '.$p->kriteria_uji; 
					} 
					echo substr($info, 2);
					?>
					</td>
	</tr>
	<tr>
	<td width="2%" ></td><td width="20%" colspan="2">Acuan Peraturan</td><td width="40%"><?php echo $acuan; ?></td>
	</tr>
	<tr>
	<td width="2%" ></td><td width="20%" colspan="2">Lokasi Sampling</td><td width="40%"></td>
	</tr>	
	<tr>
	<td width="2%" ></td><td width="20%" colspan="2">Periode Pengukuran</td><td width="40%"><?php echo $periode; ?></td>
	</tr>
	<tr>
	<td width="2%" ></td><td width="20%" colspan="2">Jumlah Titik Sampling</td><td width="40%"><?php echo $qty; ?></td>
	</tr>
	<tr>
	
	</tr>
	<tr>
	
	<td width="2%" ></td><td width="20%" colspan="2">Biaya Sampling</td><td width="40%"></td>
	</tr>
	<tr>
	<td width="2%" ></td><td width="20%" colspan="2">Biaya Sertificate</td><td width="40%"></td>
	</tr>

	<tr>
	<td width="30%" colspan="3">Jumlah Biaya Keseluruhan</td><td width="20%"></td>
	</tr>
	<tr>
	
	</tr>
	</table>
     </tr>
	 </td>	
	 <tr>
	 <td>
	 <table width="770" border="0">
	 <tr>
	 <td colspan="4">
    ** Akomodasi team selama sampling di tanggung perusahaan
    </td>
	<td colspan="1">
	<div align="right"><p><b><?php echo $dinas->singkatan; ?> , <?php echo $tgl_penerimaan; ?></b></p></div>	
	</td>
	</tr>
    </table>
	</td>
	 </tr>
	</table> 
</div>
</body>
</html>
