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
.header {
  font-size: 16px;
  text-align: center;
  font-weight: bold;
}

.fontStyle {
    font-family: Arial;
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

		$email = !empty($datasatker->email)? $datasatker->email: '';
		$website = !empty($datasatker->website)? $datasatker->website: '';
		$nama_satker = !empty($datasatker->nama_satker)? $datasatker->nama_satker: '';

		$alamat	= !empty($pengajuan->alamat_kontak_pengusul)? $pengajuan->alamat_kontak_pengusul: '';

		$nama 	= !empty($pengajuan->nama_kontak_pengusul)? $pengajuan->nama_kontak_pengusul: '';
		$no_berita_acara= !empty($pengajuan->no_berita_acara)? $pengajuan->no_berita_acara: '';
		$kode_pelanggan = !empty($pelanggan->kode_pelanggan)? $pelanggan->kode_pelanggan: '';

		$sample_pengujian 			= !empty($pengajuan->sample_pengujian)? $pengajuan->sample_pengujian : '';
		$keterangan		  			= !empty($pengajuan->ket_pengujian)? $pengajuan->ket_pengujian: '';
		$uraian 		  			= !empty($pengajuan->uraian_pengujian)? $pengajuan->uraian_pengujian: '';
		$tgl_pengujian				= !empty($pengajuan->tgl_pengujian)? date_format(date_create($pengajuan->tgl_pengujian), 'd-m-Y'): '';
		$tgl_penerimaan 			= !empty($pengajuan->created_at)? (date_format(date_create($pengajuan->created_at), 'd-m-Y')): '';
		$tgl_mulai	= !empty($jdw->tgl_mulai)? date_format(date_create($jdw->tgl_mulai), 'd-m-Y'): '';
		$tgl_berakhir	= !empty($jdw->tgl_berakhir)? (date_format(date_create($jdw->tgl_berakhir), 'd-m-Y')): '';


	?>
           <table  align="center">
			<tr>
			<td style="border-left: 1px;">
            <p>&nbsp;</p>
			  <p>&nbsp;</p>
			  <p>&nbsp;</p>
			  <p>&nbsp;</p>
			  <p>&nbsp;</p>
			</td>
			</tr>
			 <tr>
			 <td>

    <table width="770" border="0" class="fontStyle">
	<tr>
	<td colspan="3"  style="white-space:nowrap" width="100%" align="left"><div align="center"><b><hr><br><br>PERMINTAAN PERALATAN SAMPLING</div><br><br></b></td>
	</tr>

	<tr>
	<td width="25%">Kode Pelanggan</td><td width="2%">:</td><td width="80%"><b><?php echo $kode_pelanggan; ?></b></td>
	</tr>
	<tr>
	<td width="25%">Nama</td><td width="2%">:</td><td width="80%"><b><?php echo $nama; ?></b></td>
	</tr>
	<tr>
	<td width="25%">Alamat</td><td width="2%">:</td><td width="80%"><b><?php echo $alamat; ?></b></td>
	</tr>
	<tr>
	<td width="25%">Nomor Order</td><td width="2%">:</td><td width="80%"><b><?php echo $no_berita_acara; ?></b></td>
	</tr>
		<tr>
	<td width="25%">Tanggal Berangkat</td><td width="2%">:</td><td width="80%"><b><?php echo $tgl_mulai; ?></b></td>
	</tr>
	<tr>
	<td width="25%">Tanggal Kembali</td><td width="2%">:</td><td width="80%"><b><?php echo $tgl_berakhir; ?></b></td>
	</tr>

	</table>
	</td>
	</tr>
    <tr>
    <td>


    <table width="770"   align="left" border="1" style="border:1px solid black;border-collapse:collapse;" class="fontStyle">
	{{-- <tr style="background-color:#CCC;color:#ffffff;"> --}}
    <tr style="background-color:#CCC;">
	<td width="2%" height="30"><div class="header">No</div></td><td width="20%"><div class="header">Nama Alat</div></td><td width="20%"><div class="header">Merk</div></td>
	<td width="20%" ><div class="header">Keterangan</div></td>
	</tr>
	<tr>
	<?php
	//$ppc = '';
	$no=1;
	foreach($listalat as $alat)
	{

	echo '<tr >
	<td width="2%" style="padding-left: 3px;">'.$no++.'</td>
	<td width="20%">'.$alat->nama." ".$alat->tipe.'</td>
	<td width="20%" >'.$alat->merek.' '.$alat->range_ukur.'</td>
	<td width="20%" >'.$alat->kondisi.'</td>
	</tr>';
	}

	?>
	</table>
     </tr>
	 </td>
	 <tr>
	 <td>
	 <table width="770" border="0" class="fontStyle">
	 <tr>
	 <td colspan="4">

    </td>
	<td colspan="1">
	<div align="right"><p><b><?php echo $datasatker->singkatan; ?> , <?php echo $tgl_penerimaan; ?></b></p></div>
	</td>
	</tr>
		<tr>
	 <td colspan="4">
    </td>
	<td>
	<p>&nbsp;</p>
	<p>&nbsp;</p>

	<div align="right"><p><b>(&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)</b></p></div>
	</td>
	</tr>



    </table>
	</td>
	 </tr>
	</table>
</div>
</body>
</html>
