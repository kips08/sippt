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
	  .center {
		border: 5px solid #FFFF00;
		text-align: center;
		width: 100%;
		font-size: 20pt;
		margin-left: 80px;
		}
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
		$lhuno 		  			    = !empty($pengajuan->kode_lhu)? $pengajuan->kode_lhu: ''; 
		$kesimpulan 		  		= !empty($pengajuan->lhu_simpul)? $pengajuan->lhu_simpul: '';
		
		$ttd_lhu 		  			= !empty($sample->namattd)? $sample->namattd: ''; 
		//$tgl_ttd                    = date_format(date_create($sample->tgl_ttd), 'd-m-Y');
        $tgl_ttd				= !empty($sample->tglttd)? date_format(date_create($sample->tglttd), 'd-m-Y'): '';		
		//dd($sample->namattd);		
		$tgl_pengujian				= !empty($pengajuan->tgl_pengujian)? date_format(date_create($pengajuan->tgl_pengujian), 'd-m-Y'): '';
		$tgl_penerimaan 			= !empty($pengajuan->created_at)? (date_format(date_create($pengajuan->created_at), 'd-m-Y')): '';

        $kode_lhu	= DB::table('tbl_uji_sample')->where('sample_satker',  $id_satker)->whereNotNull('kode_lhu')->latest()->first();
		
		$tgl_ana	= DB::table('tbl_history_pengajuan')->where('id_pengajuan',  $no_pengajuan)->where('urutan',7)->latest()->first();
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
					<img src="{{ asset('assets/kemenperin_logo.jpg') }}" style="width: 230px; height: 150px; background-color: white; vertical-align: middle;">
				</th>
				<th colspan="3" width="65%" style="margin-right: -50px;">
					<p>
						{{ $nama }}						
						<br> LABORATORIUM PENGUJIAN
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
              <img src="/opt/lampp/htdocs/sippt_2020/assets/kemenperin_logo.jpg" style="width: 150px; height: 120px; background-color: white; vertical-align: middle;">
			<!--<img src="{{ asset('assets/kemenperin_logo.jpg') }}" style="width: 230px; height: 150px; background-color: white; vertical-align: middle;">-->
				</th>
				<th colspan="3" width="65%" style="margin-right: -50px;">
					<p>
						<br> 						
						<br> {{ $nama }}
						<br> LABORATORIUM PENGUJIAN
						<br>  {{ $alamat }}<span id="head_add">
						<br> E-mail: <span style="color: blue">{{ $email }}</span> Website: <span style="color: blue">{{ $website }}</span></span>
					</p>
				</th>		
	                					
				@endif
				
			</tr>
	</table>
   </div>
  <div>
</div>
<div id="content">
<br><br><br><br><br><br><br><br><br>
<span class="center">UNTUK ASLI HANYA BISA SATU KALI CETAK</span>

</div>
</body>
</html>
