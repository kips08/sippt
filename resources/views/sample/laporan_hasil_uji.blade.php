<?php
   header('Content-Type: text/html; charset=ISO-8859-1');
?>
<html>
<head>
<meta charset="utf-8"><!-- Your HTML file can still use UTF-8-->
  <style>
    @page { margin: 140px 10px; }
    #header { position: fixed; left: 0px; top: -155px; right: 0px; height: 80px; background-color: none; text-align: center; }   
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
	    setlocale(LC_ALL, 'id-ID', 'id_ID');
		$no_pengajuan				= !empty($pengajuan->id_pengajuan)? $pengajuan->id_pengajuan : 0;
		$ket_sample				    = !empty($pengajuan->ket_pengujian)? $pengajuan->ket_pengujian : 0;
		$acuan				        = !empty($sample->acuan)? $sample->acuan : 0;
		$penerima_contoh		     = !empty($pengajuan->penerima_contoh)? $pengajuan->penerima_contoh : 0;
		$company_pengusul 			= !empty($pengajuan->nama_kontak_pengusul)? $pengajuan->nama_kontak_pengusul: ''; 	
		$id_satker		 			= !empty($pengajuan->id_satker)? $pengajuan->id_satker: ''; 
		$nama 			            =  strtoupper($datasatker->nama_satker); 
		$singkatan 			        =  !empty($datasatker->singkatan)? $datasatker->singkatan: ''; 
		$alamat 			        =  strtoupper($datasatker->alamat); 
		$email 			            = !empty($pengajuan->email)? $pengajuan->email: ''; 
		$website 			        = !empty($pengajuan->website)? $pengajuan->website: ''; 
		$alamat_company_pengusul 	= !empty($pengajuan->alamat_kontak_pengusul)? $pengajuan->alamat_kontak_pengusul: '';
		$no_berita_acara			= !empty($pengajuan->no_berita_acara)? $pengajuan->no_berita_acara: '';
		$ket_pengujian 			   = !empty($sample->keterangan)? $sample->keterangan : '';
		$uraian_pengujian  			= !empty($pengajuan->uraian_pengujian)? $pengajuan->uraian_pengujian: ''; 
		$merk_sample  			    = !empty($pengajuan->merek_sample)? $pengajuan->merek_sample: '';
 		
		$lhunote 		  			= !empty($pengajuan->lhunote)? $pengajuan->lhunote: ''; 
		$lhuno 		  			    = !empty($sample->kode_lhu)? $sample->kode_lhu: ''; 
		$kesimpulan 		  		= !empty($pengajuan->lhu_simpul)? $pengajuan->lhu_simpul: '';
		$ttd_lhu 		  	   = !empty($sample->namattd)? $sample->namattd: ''; 
		$kodesample 		   = !empty($sample->kode_sample)? $sample->kode_sample: '';
        //dd($kodesample);
		$kode_lhu              = !empty($sample->kode_lhu)? $sample->kode_lhu: '';
        $ket_sample2            = !empty($sample->ket_sample)? $sample->ket_sample: ''; 		
		$tgl_ttd				= !empty($sample->tglttd)? date_format(date_create($sample->tglttd), 'd F, Y'): '';
        $lokasi              = !empty($sample->lokasi)? $sample->lokasi: ''; 
		$titik              = !empty($sample->latlot)? $sample->latlot: ''; 
		$titik2              = !empty($sample->latlot2)? $sample->latlot2: ''; 
		//$tgl_ttd                    = date_format(date_create($sample->tgl_ttd), 'd-m-Y');
        $tgl_ttd				= !empty($sample->tglttd)? date_format(date_create($sample->tglttd), 'd F, Y'): '';		
		//dd($sample->id_sample);		
		$tgl_pengujian				= !empty($pengajuan->tgl_pengujian)? date_format(date_create($pengajuan->tgl_pengujian), 'd F Y'): '';
		$tgl_penerimaan 			= !empty($pengajuan->created_at)? (date_format(date_create($pengajuan->created_at), 'd F Y')): '';       
		
		$tgl_ana	= DB::table('tbl_history_pengajuan')->where('id_pengajuan',  $no_pengajuan)->where('urutan',7)->latest()->first();
		$tgl_samp			        = DB::table('tbl_history_pengajuan')->where('id_pengajuan',  $no_pengajuan)->where('urutan',9)->latest()->first();	
		$kode_lab					= DB::table('tbl_uji_parameter')->join('tbl_laboratorium', 'tbl_laboratorium.id_koorlab','=', 'tbl_uji_parameter.id_koorlab')->groupBy('tbl_uji_parameter.id_koorlab')->where('tbl_uji_parameter.id_pengajuan',$no_pengajuan)->first();	
       // echo $kode_lab->kode_lab;		
		//$kode_lhu = $kode_lhu->kode_lhu;
		$tgl_analisis = date_format(date_create($tgl_ana->created_at),'d-m-Y');
		$tgl_analisis = App\Http\Controllers\DataPengajuanController::tglindo($tgl_analisis);
		$tgl_sampe = date_format(date_create($tgl_samp->created_at), 'd-m-Y');	
		$tgl_sampe = App\Http\Controllers\DataPengajuanController::tglindo($tgl_sampe);	
		$kan = !empty($pengajuan->kan)? $pengajuan->kan: ''; 
		$noseri = explode('/', $kode_lhu);
		$noseri = $noseri[0];		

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
              <!-- <img src="/opt/lampp/htdocs/sippt_2020/assets/kemenperin_logo.jpg" style="width: 150px; height: 120px; background-color: white; vertical-align: middle;"> -->
			<img src="{{ asset('assets/kemenperin_logo.jpg') }}" style="width: 230px; height: 150px; background-color: white; vertical-align: middle;">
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
  <div>
  <br>
  <br>
   <table width="100%" cellpadding="0" cellspacing="0" style="margin-top: 2 px;padding-left:25 px">
		    <tr>			
			<td width="10%" class="info-text info-text-left ">Kepada<br><span class="text-en">To</span></td>
			<td width="2%" class="info-text info-text-left">:</td>
			<td class="info-text info-text-left">{{$company_pengusul}}<br>{{$alamat_company_pengusul}}</td>
			<td width="40%" class="info-text info-text-left"></td>			
		</tr>
	</table>
 <p></p>
 <p></p>
 <br>
  <table>
  <tr>
   <td colspan="5">
	   <div class="text-title">
		<span class="text-id" >LAPORAN HASIL UJI</span>
		<br><span style="font-size: 13pt;" class="text-en">Report of Analysis</span>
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
	<table width="100%" cellpadding="0" cellspacing="0" style="margin-top: 4 px;padding-left:25 px">
	   	<tr>		    
			<td width="30%" class="info-text info-text-left">Nomor /<span class="text-en">Number</span></td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'>{{ $lhuno }}</div><br><br></td>
		</tr>
		<tr>		    
			<td width="30%" class="info-text info-text-left">Nomor Tanda Terima Contoh /<br> <span class="text-en">Received Order Number</span><br><br></td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'>{{$no_berita_acara }}</div><br><br></td>
		</tr>
		<tr>		    
			<td width="30%" class="info-text info-text-left">Nomor Seri / <span class="text-en">Serial Number</span></td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'>{{$noseri }}</div><br><br></td>
		</tr>
		<tr>		    
			<td width="30%" class="info-text info-text-left ">Halaman / <span class="text-en"> Page(s)</span></td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'>1 dari 2</div><br><br></td>
		</tr>
		<tr>		    
			<td width="30%" class="info-text info-text-left ">Tanggal Penerbitan /<span class="text-en">Date of issued</span></td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'><?php echo date('d F Y'); ?></div><br><br></td>
		</tr>	
			
	   <tr><td colspan="3"><p style="padding-right:20 px">Yang bertanda tangan di bawah ini menerangkan, bahwa hasil pengujian dari :<br>
      <span class="text-en">The undersigned here by states  that the testing of :</span></p></td></tr>
		<tr>		    
			<td width="30%" class="info-text info-text-left">Contoh /<span class="text-en">Sample (s)</span></td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'>{{$merk_sample}}</div><br><br></td>
		</tr>
		<tr>		    
			<td width="30%" class="info-text info-text-left">Kode / <span class="text-en">Code</span></td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'>{{$kodesample }}</div><br><br></td>
		</tr>
		<tr>		    
		<td width="30%" class="info-text info-text-left">Status Penerimaan Contoh
         <span class="text-en"><br>Status Sample Admission</span><br><br></td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'>{{$penerima_contoh}}</div><br><br></td>
		</tr>
        <tr>		    
		<td width="30%" class="info-text info-text-left">Keterangan Contoh
        <span class="text-en"><br>Description of Sample</span><br><br></td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'>{{$ket_pengujian}}</div><br><br></td>
		</tr>
		<tr>		    
			<td width="30%" class="info-text info-text-left ">Lokasi / <span class="text-en">Location</span></td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'>{{$lokasi}}</div><br><br></td>
		</tr>
		<tr>		    
		<td width="30%" class="info-text info-text-left">Tanggal di terima <br>
       <span class="text-en">Date of Acceptance</span><br><br></td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'>{{ $tgl_analisis }}</div><br><br></td>
		</tr>
		<tr>		    
		<td width="30%" class="info-text info-text-left">Tanggal pengujian <br>
       <span class="text-en">Date of testing</span><br><br></td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'>{{ $tgl_sampe }}</div><br><br></td>
		</tr>		
		<tr>		    
		<td width="30%" class="info-text info-text-left">Dengan hasil sebagai berikut<br>
       <span class="text-en">The result to as follows</span></td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text"><br><br></td>
		</tr>
	</table>
    </div>
  <div class="page_break">
    <table width="100%" cellpadding="0" cellspacing="0" style="margin-top: -1px;">
		<tr>
			<td width="20%" class="info-text info-text-right ">Nomor  Seri
           <br><span class="text-en">Serial Number</span></td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text">{{$noseri}}</td>

			<td width="20%" class="info-text info-text-right">Nomor /<br><span class="text-en">Number</span></td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text ">{{ $lhuno }}</td>
		</tr>
		<tr>
			<td width="20%" class="info-text info-text-right ">
           <br><span class="text-en"></span></td>
			<td width="2%" class="info-text"></td>
			<td class="info-text"></td>

			<td width="20%" class="info-text info-text-right">Nomor Tanda Terima Contoh /<br><span class="text-en">Received Order  Number</span></td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text ">{{$no_berita_acara}}</td>
		</tr>
				<tr>
			<td width="20%" class="info-text info-text-right ">
           <br><span class="text-en"></span></td>
			<td width="2%" class="info-text"></td>
			<td class="info-text"></td>

			<td width="20%" class="info-text info-text-right">Halaman/<br><span class="text-en">Page (s)</span></td>
			<td width="2%" class="info-text">:</td>
			<td class="info-text ">2 dari 2</td>
		</tr>
	</table>
  
	<table id="tabel-hasil">
		<tr>
			<th width="3%">NO</th>			
			<th width="20%">PARAMETER UJI</th>			
			<th width="10%">SATUAN</th>
			<th width="10%">PERSYARATAN/BAKU MUTU</th>						
			<th width="10%">HASIL UJI</th>
			<th width="10%">METODE UJI</th>
		</tr>
		<?php
		 $cekakre	= DB::table('tbl_uji_parameter')->where('id_sample', $sample->id_sample)->where('akreditasi', 1)
		->count();
			if(!empty($param)){
			$i = 1;
			foreach($param as $p){
				$kriteria_uji 	= !empty($p->kriteria_uji)? $p->kriteria_uji : '';
				$akreditasi 	= $p->akreditasi;
				$metode_uji		= !empty($p->metode_uji)? $p->metode_uji : '';
				$satuan 		= !empty($p->satuan)? $p->satuan : '';
				$metode_uji 	= !empty($p->metode_uji)? $p->metode_uji : '';
				$baku_mutu		= !empty($p->bakumutu)? $p->bakumutu : '';
				$keterangan 	= !empty($p->catatan_analis)? $p->catatan_analis : '';
				$hasil_analisa 	= !empty($p->hasil_analisa)? $p->hasil_analisa : '';
				$id_sample	= !empty($p->id_sample2)? $p->id_sample2 : '';
				$standart = !empty($p->standart)? $p->standart : '';
				$kode_sample	 = DB::table('tbl_uji_sample')->where('id_sample', $id_sample)->first();
				$param2 = explode('->', $p->kriteria_uji);
				$jml = count($param2);
	            if($jml == 3){
				$param = $param2[1].'->'.$param2[2];
				}elseif($jml == 2)
				{
				$param = $param2[0].'->'.$param2[1];	
				}
				else{
				$param = $param2[2].'->'.$param2[3];
				}
				if($akreditasi  == 1){
                $keterangan = $keterangan.'<sup> a)</sup>';
                }else
                {
				$keterangan = $keterangan;
                }
                $search = array('<', '>');
				$replace = array('&lt;','&gt;');				
				$hasil_analisa2 = str_replace($search, $replace, $hasil_analisa);
				echo "<tr>
					<td><div style='font-size: 10pt; font-weight: normal;'>".$i."</div></td>	
					<td><div style='font-size: 10pt; font-weight: normal;'>".$keterangan."</div></td>
					<td><div style='font-size: 10pt; font-weight: normal;'>".$satuan."</div></td>	
					<td><div style='font-size: 10pt; font-weight: normal;'>".$standart."</div></td>								
					<td><div style='font-size: 10pt; font-weight: normal;'>".$hasil_analisa2."</div></td>
					<td><div style='font-size: 10pt; font-weight: normal;'>".$metode_uji."</div></td>
				</tr>";
				$i++;
				}
			}
		?>
	</table>
   <table>
    <tr>
    <td colspan="2">
	<div style="text-align:left;padding-left:10px; font-size: 10pt; font-weight: normal;">
    Keterangan : <br>{{ $kodesample }} : {{ $ket_sample2 }}<br>{{$titik}}<br>{{$titik2}}<br> 
	@if($cekakre > 0)
	<p><sup> a)</sup>Tidak Terakreditasi</p>
    @endif
	<br>Standar yang digunakan berdasarkan Peraturan Menteri Kesehatan <br>{{ $acuan }} </div>
	</td>
	</tr>
	<tr>
    <td colspan="2">
	</td>
	</tr>
    @if($ttd_lhu == '-')
    <tr>
    <td>	
	<p style="text-align:left; font-size: 10pt; font-weight: bold;">
    </p>
	</td>
	 <td>
	<div style="text-align: center; font-size: 10pt; font-weight: bold;">ASLI<br>Original<br>Kepala BSPJI {{$singkatan}}</div>
	 <div style="text-align: center; font-size: 10pt; font-weight: normal;">Head of BSPJI {{$singkatan}}</div>
	</td>
   </tr>
      <tr>
    <td>	
   <br>
     <br>
	</td>
	 <td>	  
	 <p style="text-align: center; font-size: 10pt; font-weight: bold;"><br>.............................................................</p>		
	</td>
   </tr>
   @else
	 <tr>
    <td>	
	<p style="text-align:left; font-size: 10pt; font-weight: bold;">
    </p>
	</td>
	 <td>
	 <div style="text-align: center; font-size: 10pt; font-weight: bold;">ASLI<br>Original<br>Kepala BSPJI {{$singkatan}}</div>
	 <div style="text-align: center; font-size: 10pt; font-weight: normal;">Head of BSPJI {{$singkatan}}</div>
	</td>
   </tr>
      <tr>
    <td>	
<br>
	</td>
	 <td>	  
	<!-- <p style="font-size: 10pt; text-align: center; font-weight: bold;"><img height="70" width="70" src="data:image/png;base64,{{ DNS2D::getBarcodePNG($no_berita_acara,'QRCODE') }}" alt="barcode" /></span> -->
   	 <p style="font-size: 10pt; text-align: center; font-weight: bold;"><span style="text-decoration: underline;">{{$ttd_lhu}}</span></p>
	</td>
   </tr>   
   @endif  
	<tr>
    <td colspan="2">
	<div style="text-align:left;padding-left:20px; font-size: 9pt; font-weight:normal;">
    Tembusan :<br>           
    1.Koordinator Pengembangan Jasa Industri<br>
    2.Koordinator Pengujian Kalibrasi Inspeksi dan Verifikasi<br>
 </div>
	</td>
	</tr>    
 </table>

</div>
</body>
</html>
