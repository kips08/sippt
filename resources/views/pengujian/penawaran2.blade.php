<?php
    header('Content-Type: text/html; charset=ISO-8859-1');
?>
<html>
<head>
<meta charset="utf-8"><!-- Your HTML file can still use UTF-8-->
  <style>
/*    @page { margin: 15px 10px; }*/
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
  
	
    </div>  
    <div>
        <div>
            <br>
            <table width="100%" border="0" >
                <tr>
                   <td colspan="5">
                	    <div class="text-title">
                            <span class="text-id" >TANDA TERIMA LAPORAN HASIL UJI</span>		
                		</div>
                    </td>
                </tr>
            </table>
        </div>
        <p></p>
        <p></p>
        <br>
        <br>
        <table width="100%" border="0" cellpadding="5" cellspacing="5">
            <tr>
                <td colspan="3">Nama Perusahaan : {{$nama}}</td>
                <td colspan="2"></td>
	        </tr>
	        <tr>
                <td colspan="3">Tanggal	       : <?php echo date('d-m-Y'); ?></td>
	            <td colspan="2"></td>
	        </tr>
        </table>

        <div id="content">
        	<table width="100%" border="1" cellpadding="5" cellspacing="5">
        		<tr>
            		<th width="10%" style="text-align: center;"> No.</th>			
                    <th width="20%" style="text-align:center;">Nomor LHU</th>
                    <th width="60%" style="text-align:center;">Catatan</th>		
        		</tr>
        		<?PHP
        		$no = 1;
        		foreach($sample as $p)
        		{
            		echo '
            	    <tr style="border-bottom-style: double;">
                	    <td width="10%" style="text-align: center;">'.$no++.' </td>
                        <td width="20%" style="text-align: center;">'.$p->kode_lhu.'</td>
                        <td width="60%" style="text-align: left;"></td>		
                 	</tr>';
        		}
        		?>
            </table>
	        <br><br>
	       
            <table width="100%" border="0" cellpadding="5" cellspacing="5">
                <tr>
                    <td width="50%" colspan="3">Diterima Oleh,</td>
	                <td colspan="2">Petugas yang Menyerahkan,</td>
	            </tr>
	            <tr>
                    <td colspan="3">Nama   :</td>
	                <td colspan="2">Nama   :</td>
	            </tr>
	            <tr>
                    <td colspan="3">Jabatan :</td>
	                <td rowspan="3" colspan="2" valign="top">Tanda Tangan</td>
	            </tr>
	            <tr>
                    <td colspan="3">Hp</td>	 
	            </tr>
                <tr>
                    <td colspan="3">Tanda Tangan<br><br></td>
	            </tr>
            </table>
        </div>
    </div>
</body>
</html>
