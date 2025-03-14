<?php
    header('Content-Type: text/html; charset=ISO-8859-1');
?>
<html>
<head>
<meta charset="utf-8"><!-- Your HTML file can still use UTF-8-->
  <style>
    @page { margin: 150px 10px; }
    #header { position: fixed; left: 0px; top: -155px; right: 0px; height: 80px; background-color: none; text-align: center; }
    #footer { position: fixed; left: 0px; bottom: -160px; right: 0px; height: 100px; background-color: lightblue; }
    #footer .page:after { content: counter(page, upper-roman); }
	.page_break { page-break-before: always; }
	div.page_break + div.page_break{
    page-break-before: always;
}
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
			font-size: 8pt;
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
		$no_pengajuan	= !empty($pengajuan->id_pengajuan)? $pengajuan->id_pengajuan : 0;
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
		$nama2 			            =  strtoupper($datasatker->nama_satker);
        $alamat2 			        =  strtoupper($datasatker->alamat);		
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

	<div id="header" style="height:100px;">
	@if($kop)
		<img alt="logo" src="<?php echo public_path($kop); ?>" style="width: 790px; height: 150px;margin-left:0px; background-color: white; vertical-align: middle;">
		@endif
   </div>  
  <div>
  <div>
  <br>
  <table>
  
  <tr>
   <td colspan="5">
	   <div class="text-title">
		<span class="text-id" >KAJI ULANG</span>		
		</div>
     </td>
	</tr>
  </table>
  </div>
 <p></p>
 <p></p>
 <br>
 <br>
  <div id="content">
   	<table width="100%" cellpadding="0" cellspacing="0" style="margin-top: -1px;">
	</table>
	</td>
	</tr>
	</table>
	<table id="tabel-hasil">
		<tr>
			<th width="2%">NO</th>			
			<th width="10%"  style="text-align: left;"> KODE SAMPLE</th>	
			<th width="10%"  style="text-align: left;"> KETERANGAN SAMPLE</th>
            <th width="30%"  style="text-align: left;"> PARAMETER UJI</th>			
			<th width="10%"  style="text-align: left;"> STANDART</th>	
			<th width="10%"  style="text-align: left;"> METODE</th>
			<th width="28%"  style="text-align: left;"> KECUKUPAN SUMBER DAYA</th>
			<!-- <th width="18%"  style="text-align: center;"> HASIL UJI</th>	
			<th width="10%"  style="text-align: left;"> ANALIS</th>				 -->
		</tr>
		<?PHP
		$no = 1;
		foreach($param as $p)
		{
            echo '
            <tr style="border-bottom-style: double;">
                <td width="2%" style="padding-left: 3px;">'.$no++.'</td>
                <td width="10%" style="text-align: left;"><b>'.ucwords($p->kode_sample).'<b></td>	   
                <td width="10%" style="text-align: left;"><b>'.ucwords($p->ket_sample).'<b></td>
                <td width="30%" style="text-align: left;"><b>'.ucwords($p->kriteria_uji).'<b></td>
				<td width="10%" style="text-align: left;"><b>'.ucwords($p->acuan).'<b></td>
                <td width="9%" style="text-align: left;"><b>'.ucwords($p->kl_name_metode).'<b></td>
                <td width="10%" style="text-align: left;"></td>
         	</tr>';
		}
		?>
    </table>
	@if($pengajuan->kode_uji == '05')
		<table style="margin-top: -1px;width: 100%;border: 0px solid;">
			<tr>
				<td style="margin-top: -1px;width: 40%;border: 0px solid;">	
					<div style="text-align: center; font-size: 10pt; font-weight: bold;">KETUA TIM KERJA SS,</div>
				</td>    
				<td style="margin-top: -1px;width: 40%;border: 0px solid;">
					<div style="text-align: center; font-size: 10pt; font-weight: bold;"><?php echo date('d-m-Y'); ?><br>KETUA TIM KERJA PJI,</div>
				</td>
			</tr>
			<tr>
				<td style="margin-top: -1px;width: 40%;border: 0px solid;">	
					<br>
					<br>
					<br>
					<br>
					<p style="text-align: center; font-size: 10pt; font-weight: bold;"><br>(.................................................)</p>	
				</td>
				<td style="margin-top: -1px;width: 40%;border: 0px solid;">	  
					<br>
					<br>
					<br>
					<br>
					<p style="text-align: center; font-size: 10pt; font-weight: bold;"><br>(.................................................)</p>		
				</td>
			</tr>
		
		
		</table>
	@else
		<table style="margin-top: -1px;width: 100%;border: 0px solid;">
			<tr>
				<td style="margin-top: -1px;width: 40%;border: 0px solid;">	
					<div style="text-align: center; font-size: 10pt; font-weight: bold;">KETUA TIM KERJA PKIV,</div>
				</td>    
				<td style="margin-top: -1px;width: 40%;border: 0px solid;">
					<div style="text-align: center; font-size: 10pt; font-weight: bold;"><?php echo date('d-m-Y'); ?><br>KETUA TIM KERJA PJI,</div>
				</td>
			</tr>
			<tr>
				<td style="margin-top: -1px;width: 40%;border: 0px solid;">	
					<br>
					<br>
					<br>
					<br>
					<p style="text-align: center; font-size: 10pt; font-weight: bold;"><br>(.................................................)</p>	
				</td>
				<td style="margin-top: -1px;width: 40%;border: 0px solid;">	  
					<br>
					<br>
					<br>
					<br>
					<p style="text-align: center; font-size: 10pt; font-weight: bold;"><br>(.................................................)</p>		
				</td>
			</tr>
		
		
		</table>
	@endif

	<div style="position: fixed; bottom: 0; right: 0; font-size: 8pt; margin-right: 64px">
		{{$pengajuan->footnote->footnote}}
	</div>

</body>
</html>
