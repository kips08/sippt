<!-- salian elektronik -->
<html>
    <head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" /> 
        <style>
            /** 
                Set the margins of the page to 0, so the footer and the header
                can be of the full height and width !
             **/
			* {
				font-family: DejaVu Sans, Verdana, Arial, sans-serif;
			}
            @page {
                margin: 0cm 0cm;
            }

            /** Define now the real margins of every page in the PDF **/
            body {
            }

            /** Define the header rules **/
            header {
                position: fixed;
                top: 0cm;
                left: 0cm;
                right: 0cm;
                height: 2cm;

                /** Extra personal styles **/
                background-color: #03a9f4;
                color: white;
                text-align: center;
                line-height: 1.5cm;
            }

            /** Define the footer rules **/
            footer {
                position: fixed; 
                bottom: 0cm; 
                left: 0cm; 
                right: 0cm;
                height: 2cm;
            }
			.table{
				width: 100%;
				margin-left: 15px;
				border-collapse: collapse;
				empty-cells: show;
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
			}
			.info-text-right{
				text-align: right;
			}
			
			/* .table-content-1, .table-content-1 th, .table-content-1 td{
				border: 1px solid black;
			} */
			.margin-left-25{
				margin-left: 25px;
			}
			.margin-right-25{
				margin-right: 25px;
			}
			
			table tr td{
				font-size: 8pt;
				font-weight: bold;
				padding-left:5px;
				padding-right: 2px;
			}
			table tr th{
				font-size: 8pt;
				vertical-align: middle;
				text-align: center;
			}
			
			.table-content-2, .table-content-2 th, .table-content-2 td{
				border: 1px solid black;
			}
        </style>
    </head>
    <body>
        <?php
            setlocale(LC_ALL, 'id-ID', 'id_ID');
            $no_pengajuan				= !empty($pengajuan->id_pengajuan)? $pengajuan->id_pengajuan : 0;
            $ket_sample				    = !empty($pengajuan->ket_pengujian)? $pengajuan->ket_pengujian : 0;
            $acuan				        = !empty($sample->acuan)? $sample->acuan : 0;
            $penerima_contoh		     = !empty($pengajuan->penerima_contoh)? $pengajuan->penerima_contoh : 0;
            $company_pengusul 			= !empty($pengajuan->company_biaya)? $pengajuan->company_biaya: ''; 	
            $nama 			            =  strtoupper($datasatker->nama_satker); 
            $singkatan 			        =  !empty($datasatker->singkatan)? $datasatker->singkatan: ''; 
            $alamat 			        =  strtoupper($datasatker->alamat); 
            $alamat_company_laporan 	= !empty($pengajuan->alamat_company_laporan)? $pengajuan->alamat_company_laporan: '';
            $company_laporan 	= !empty($pengajuan->company_laporan)? $pengajuan->company_laporan: '';
            $alamat_company_pengusul 	= !empty($pengajuan->alamat_company_biaya)? $pengajuan->alamat_company_biaya: '';
            $no_berita_acara			= !empty($pengajuan->no_berita_acara)? $pengajuan->no_berita_acara: '';
            $ket_pengujian 			   = !empty($sample->keterangan)? $sample->keterangan : '';
            $merk_sample  			    = !empty($pengajuan->merek_sample)? $pengajuan->merek_sample: '';
            
            $lhuno 		  			    = !empty($sample->kode_lhu)? $sample->kode_lhu: ''; 
            $nama_bahan 		  			    = !empty($sample->nama_bahan)? $sample->nama_bahan: ''; 
            $detail_nama_bahan 		  			    = !empty($sample->detail_nama_bahan)? '('.$sample->detail_nama_bahan.')': '';  
            $lokasi              = !empty($sample->lokasi)? $sample->lokasi: ''; 
            $titik              = !empty($sample->latlot)? $sample->latlot: '-'; 
            $titik2              = !empty($sample->latlot2)? $sample->latlot2: '-';
            $ket_sample2            = !empty($sample->ket_sample)? $sample->ket_sample: '';
            $kodesample 		   = !empty($sample->kode_sample)? $sample->kode_sample: ''; 
            $kode_lhu              = !empty($sample->kode_lhu)? $sample->kode_lhu: ''; 
            $kl_name_metode              = !empty($sample->kl_name_metode)? $sample->kl_name_metode: ''; 
            $ket_standart              = !empty($sample->ket_standart)? nl2br(htmlspecialchars($sample->ket_standart)): ''; 
           
           
            $tgl_ana	= DB::table('tbl_history_pengajuan')->where('id_pengajuan',  $no_pengajuan)->where('urutan',7)->latest()->first();
            $tgl_samp	= DB::table('tbl_history_pengajuan')->where('id_pengajuan',  $no_pengajuan)->where('urutan',9)->latest()->first();	
            $tgl_akh	= DB::table('tbl_history_pengajuan')->where('id_pengajuan',  $no_pengajuan)->where('urutan',12)->latest()->first();	
            
            $tgl_penerbitan = date('d-m-Y');
			$tgl_penerbitan = App\Http\Controllers\DataPengajuanController::tglindo($tgl_penerbitan);

            $tgl_analisis = date_format(date_create($tgl_ana->created_at),'d-m-Y');
            $tgl_analisis = App\Http\Controllers\DataPengajuanController::tglindo($tgl_analisis);
            $tgl_sampe = date_format(date_create($tgl_samp->created_at), 'd-m-Y');	
            $tgl_sampe = App\Http\Controllers\DataPengajuanController::tglindo($tgl_sampe);	
            if($tgl_akh == null){
				$tgl_akhir = '';
			}else{
				$tgl_akhir = date_format(date_create($tgl_akh->created_at), 'd-m-Y');	
				$tgl_akhir = ' - '.App\Http\Controllers\DataPengajuanController::tglindo($tgl_akhir);	
			}			
            $kan = !empty($pengajuan->kan)? $pengajuan->kan: ''; 
            $noseri = explode('/', $kode_lhu);
            $noseri = $noseri[0];
            $cekakre	= DB::table('tbl_jadwalkomite')->where('id_pengajuan', $no_pengajuan)->where('akreditasi', 0)->count();		
            $ceksubkon	 = DB::table('tbl_jadwalkomite')->where('id_pengajuan', $no_pengajuan)->where('subkon', 1)->count();
            $url = 'salinan';

			// Array untuk menampung tipe 1 dan tipe 2
			$normal = [];
			$pendukung = [];
			
			// Loop melalui array untuk memisahkan berdasarkan tipe
			foreach ($param as $item) {
				if ($item->jenis == 0) {
					$normal[] = $item;
				} elseif ($item->jenis == 3) {
					$pendukung[] = $item;
				}
			}

			$jumlah_param = count($normal);
			$jumlah_pendukung = count($pendukung);
			if($jumlah_param <= 20){
				$total_page = 2;
				$total_pendukung = 3;
			}elseif ($jumlah_param <= 40) {
				$total_page = 3;
				$total_pendukung = 4;
			}elseif ($jumlah_param <= 60) {
				$total_page = 4;
				$total_pendukung = 5;
			}elseif ($jumlah_param <= 80) {
				$total_page = 5;
				$total_pendukung = 6;
			}elseif ($jumlah_param <= 100) {
				$total_page = 6;
				$total_pendukung = 7;
			}elseif ($jumlah_param <= 120) {
				$total_page = 7;
				$total_pendukung = 8;
			}else{
				$total_page = 8;
				$total_pendukung = 9;
			}
			$search = array('<', '>');
			$replace = array('&lt;','&gt;');
        ?>

        <!-- Wrap the content of your PDF inside a main tag -->
        <main>
			<div style='page-break-after: always;'>
				@if($watermark != 'kosong')
					<img src="<?php echo public_path($watermark); ?>" alt="" style="width:500px;position:absolute;opacity:0.5;display: block;left: 15%;top: 45%;z-index: -2;">
				@endif
				
			
				<?php  //if (@getimagesize(asset($kop))) {  ?>
						<img alt="" src="<?php echo public_path($kop); ?>" style="width: 100%; height: 150px; margin-right: 70px; background-color: white;">
					<?php //}else{ ?>
						<!-- <img alt="" src="<?php //echo asset('kop/blank.png'); ?>" style="width: 100%; height: 150px; margin-right: 70px;background-color: white;"> -->
				<?php //} ?>

				<center>
					<div style="margin-top: 20px;">
						<label style="font-size: 15px;color: #48bf53;font-weight: bold;">{{$judul}}</label><br>
						<label style="font-size: 15px;color: #48bf53;font-weight: bold;">{{$sub_judul}}</label>
					</div>
				</center>

				<div class="margin-left-25">
                    <br>
                    <br>
                    <br>
            
                    <table width="100%;" cellpadding="0" cellspacing="0" style="margin-top: 0px;" >
                        <tr>	
							<td>
								<table style="margin-top: -50px;width:500px; border: 1px solid black" cellpadding="0" cellspacing="0">			
									<td width="10%" class="info-text info-text-left ">Kepada<br><span class="text-en">To</span></td>
									<td width="2%"  class="info-text info-text-left">:</td>
									<td class="info-text info-text-left" >{{$company_laporan}}<br>{{$alamat_company_laporan}}</td>
								</table>
							</td>
                            <td width="0%" class="info-text info-text-left"></td>			
                        </tr>
                    </table>
                    <br>
                    <table class="table">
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

				<div class="margin-left-25">
					<br>
					<table style="width:100%;" width="100%" cellpadding="0" cellspacing="0" class="table-content-1" >
						<tr>		    
							<td width="30%" class="info-text info-text-left">Nomor /<span class="text-en">Number</span></td>
							<td width="2%" class="info-text">:</td>
							<td class="info-text"><div style='font-size: 8pt; font-weight: normal;'>{{ $lhuno }}</div><br></td>
						</tr>
						<tr>		    
							<td width="30%" class="info-text info-text-left">Nomor Tanda Terima Contoh / <span class="text-en">Received Order Number</span><br></td>
							<td width="2%" class="info-text">:</td>
							<td class="info-text"><div style='font-size: 8pt; font-weight: normal;'>{{$no_berita_acara }}</div><br></td>
						</tr>
						<tr>		    
							<td width="30%" class="info-text info-text-left">Nomor Seri / <span class="text-en">Serial Number</span></td>
							<td width="2%" class="info-text">:</td>
							<td class="info-text"><div style='font-size: 8pt; font-weight: normal;'>{{$noseri }}</div><br></td>
						</tr>
						<tr>		    
							<td width="30%" class="info-text info-text-left ">Halaman / <span class="text-en"> Page(s)</span></td>
							<td width="2%" class="info-text">:</td>
							<td class="info-text"><div style='font-size: 8pt; font-weight: normal;'>1 dari <?= $total_page ?></div><br></td>
						</tr>
						<tr>		    
							<td width="30%" class="info-text info-text-left ">Tanggal Penerbitan /<span class="text-en">Date of issued</span></td>
							<td width="2%" class="info-text">:</td>
							<td class="info-text"><div style='font-size: 8pt; font-weight: normal;'><?php echo $tgl_penerbitan; ?></div><br></td>
						</tr> 
						<tr>
							<td colspan="3" style="padding-right:20px">Yang bertanda tangan di bawah ini menerangkan, bahwa hasil pengujian dari :<br>
								<span class="text-en">The undersigned here by states  that the testing of :</span>
							</td>
						</tr>
						<tr>		    
							<td width="30%" class="info-text info-text-left">Contoh /<span class="text-en">Sample (s)</span></td>
							<td width="2%" class="info-text">:</td>
							<td class="info-text"><div style='font-size: 8pt; font-weight: normal;'>{{$merk_sample}}</div><br></td>
						</tr>
						<tr>		    
							<td width="30%" class="info-text info-text-left">Kode / <span class="text-en">Code</span></td>
							<td width="2%" class="info-text">:</td>
							<td class="info-text"><div style='font-size: 8pt; font-weight: normal;'>{{$kodesample }}</div><br></td>
						</tr>
						<tr>		    
							<td width="30%" class="info-text info-text-left">Status Penerimaan Contoh / 
								<span class="text-en">Status Sample Admission</span><br>
							</td>
							<td width="2%" class="info-text">:</td>
							<td class="info-text"><div style='font-size: 8pt; font-weight: normal;'>{{$penerima_contoh}}</div><br></td>
						</tr>
						<tr>		    
							<td width="30%" class="info-text info-text-left">Jenis Contoh / 
								<span class="text-en">Sample Type</span><br>
							</td>
							<td width="2%" class="info-text">:</td>
							<td class="info-text"><div style='font-size: 8pt; font-weight: normal;'>{{$nama_bahan}} {{ $detail_nama_bahan }}</div><br></td>
						</tr>
						<tr>		    
							<td width="30%" class="info-text info-text-left">Keterangan Contoh / 
							<span class="text-en">Description of Sample</span><br>
							</td>
							<td width="2%" class="info-text">:</td>
							<td class="info-text"><div style='font-size: 8pt; font-weight: normal;'>{{$ket_pengujian}}</div><br></td>
						</tr>
						<tr>		    
							<td width="30%" class="info-text info-text-left ">Lokasi / <span class="text-en">Location</span></td>
							<td width="2%" class="info-text">:</td>
							<td class="info-text"><div style='font-size: 8pt; font-weight: normal;'>{{$lokasi}}</div><br></td>
						</tr>
						<tr>		    
							<td width="30%" class="info-text info-text-left">Tanggal di terima / 
								<span class="text-en">Date of Acceptance</span><br>
							</td>
							<td width="2%" class="info-text">:</td>
							<td class="info-text"><div style='font-size: 8pt; font-weight: normal;'>{{ $tgl_analisis }}</div><br></td>
						</tr>
						<tr>		    
							<td width="30%" class="info-text info-text-left">Tanggal pengujian / 
								<span class="text-en">Date of testing</span><br>
							</td>
							<td width="2%" class="info-text">:</td>
							<td class="info-text"><div style='font-size: 8pt; font-weight: normal;'>{{ $tgl_sampe }}{{ $tgl_akhir }}</div><br></td>
						</tr>		
						<tr>		    
							<td width="30%" class="info-text info-text-left">Dengan hasil sebagai berikut /
								<span class="text-en">The result to as follows</span>
							</td>
							<td width="2%" class="info-text">:</td>
							<td class="info-text"><br><br></td>
						</tr>
						<?php if($pengajuan->catatan_adendum != null && $pengajuan->catatan_adendum != ''){ ?>
							<tr>		    
								<td width="30%" class="info-text info-text-left">Catatan / 
									<span class="text-en">Note</span><br>
								</td>
								<td width="2%" class="info-text">:</td>
								<td class="info-text"><div style='font-size: 8pt; font-weight: normal;'>{{ $pengajuan->catatan_adendum }}</div></td>
							</tr>	
						<?php } ?>
					</table>
				</div>
                
				<div style="position: fixed;bottom: 0px;width: 100%;">
					<div style="position: relative;width: 100%;">
						<label style="font-size: 7pt;float: right;margin-right: 25px;">{{ $footnote }}</label>
						<br>
						<!-- <hr style="margin-top: -20px;height: 3px;"> -->
						
							<img alt="" src="<?php echo public_path($footer); ?>" style="width: 100%; height: 80px;">
						
					</div>
				</div>
			</div>

			<!-- normal 0 -->
				<?php if($jumlah_param <= 15 && $jumlah_pendukung == 0){ ?>				
					<div style='page-break-after: never;'>
				<?php }else{ ?>				
					<div style='page-break-after: always;'>					
				<?php } ?>
					@if($watermark != 'kosong')
						<img src="<?php echo public_path($watermark); ?>" alt="" style="width:500px;position:absolute;opacity:0.5;display: block;left: 15%;top: 45%;z-index: -2;">
					@endif
					@if($kop_lampiran != 'kosong')
					<img alt="" src="<?php echo public_path($kop_lampiran); ?>" style="width: 100%; height: 150px; margin-right: 70px; background-color: white;">
					@endif
					<div>
						<br>
						<br>

						<table style="width:100%;font-size: 7pt;" width="100%" cellpadding="0" cellspacing="0">
							<tr>
								<td width="20%" class="info-text info-text-right ">Nomor  Seri<br><span class="text-en">Serial Number</span></td>
								<td width="2%" class="info-text">:</td>
								<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'>{{ $noseri }}</div></td>

								<td width="20%" class="info-text info-text-right">Nomor /<br><span class="text-en">Number</span></td>
								<td width="2%" class="info-text">:</td>
								<?php if($pengajuan->catatan_adendum_2 != null && $pengajuan->catatan_adendum_2 != ''){ ?>
									<td class="info-text ">
										<div style='font-size: 10pt; font-weight: normal;'>
											{{ $lhuno }}
										</div>
										<span class="text-en"><?php echo $pengajuan->catatan_adendum_2; ?></span>
									</td>
								<?php }else{ ?>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>{{ $lhuno }}</div></td>
								<?php } ?>
							</tr>
							<tr>
								<td width="20%" class="info-text info-text-right "><br><span class="text-en"></span></td>
								<td width="2%" class="info-text"></td>
								<td class="info-text"></td>

								<td width="20%" class="info-text info-text-right">Nomor Tanda Terima Contoh /<br><span class="text-en">Received Order  Number</span></td>
								<td width="2%" class="info-text">:</td>
								<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>{{ $no_berita_acara }}</div></td>
							</tr>
							<tr>
								<td width="20%" class="info-text info-text-right "><br><span class="text-en"></span></td>
								<td width="2%" class="info-text"></td>
								<td class="info-text"></td>

								<td width="20%" class="info-text info-text-right">Halaman/<br><span class="text-en">Page (s)</span></td>
								<td width="2%" class="info-text">:</td>
								<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>2 dari <?= $total_page ?></div></td>
							</tr>
						</table>


						<div class="margin-left-25 margin-right-25">
							<table style="width:100%;text-align: center;" width="100%" cellpadding="0" cellspacing="0" class="table-content-2">
								<tr>
									<th width="5%">NO</th>			
									<th width="40%">PARAMETER UJI / <span class="text-en">Parameter</span></th>			
									<th width="5%">SATUAN / <span class="text-en">Unit</span></th>
									<th width="15%">PERSYARATAN / BAKU MUTU <span class="text-en">Requirements / Quality Standards</span></th>				
									<th width="15%">HASIL UJI / <span class="text-en">Result</span></th>
									<th width="20%">METODE UJI / <span class="text-en">Method</span></th>
								</tr>
								<?php
									
									if(!empty($normal)){
									$i = 1;
									if($jumlah_param > 15){
										$for_loop = 15;
									}else{
										$for_loop = $jumlah_param;
									}
									for ($x=0; $x < $for_loop; $x++) { 
										$kriteria_uji 	= isset($normal[$x]->kriteria_uji)? $normal[$x]->kriteria_uji : '';
										$akreditasi 	= $normal[$x]->akreditasi;
										$subkon 	= $normal[$x]->subkon;
										$metode_uji		= isset($normal[$x]->metode_uji)? $normal[$x]->metode_uji : '';
										$satuan 		= isset($normal[$x]->satuan)? $normal[$x]->satuan : '';
										$metode_uji 	= isset($normal[$x]->metode_uji)? $normal[$x]->metode_uji : '';
										$baku_mutu		= isset($normal[$x]->bakumutu)? $normal[$x]->bakumutu : '';
										$hasil_analisa 	= isset($normal[$x]->hasil_analisa)? $normal[$x]->hasil_analisa : '';
										$id_sample	= isset($normal[$x]->id_sample2)? $normal[$x]->id_sample2 : '';
										$standart = isset($normal[$x]->standart)? str_replace($search, $replace, $normal[$x]->standart) : '';
										$catatan_analis 	= isset($normal[$x]->catatan_analis)? $normal[$x]->catatan_analis : '';
										$keterangans 	= isset($normal[$x]->kriteria_uji)? $normal[$x]->kriteria_uji : '';
										$keterangan 	= '';
										$tampung = '';
										$tampung_deui = '';
										$kode_sample	 = DB::table('tbl_uji_sample')->where('id_sample', $id_sample)->first();
										// $param2 = explode('->', $normal[$x]->kriteria_uji);
										if($pengajuan->tarif_baru == 'tidak'){
											$param2 = explode('->', $normal[$x]->kriteria_uji);
										}else{
	
											$param2 = explode('|', $normal[$x]->kriteria_uji);
										}
										$jml = count($param2);

										if($jml == 4){
											$param3 = $param2[3];
										}elseif($jml == 3){
											$param3 = $param2[2];
										}elseif($jml == 2)
										{
											$param3 = $param2[1];	
										}
										else{
											$param3 = $param2[4];
										}

										if($catatan_analis == '' || $catatan_analis == null || $catatan_analis == '-' || $catatan_analis == ','){
											// $tampung = $param; 
											$explode = explode(".",$param3);
											if($explode == null){
												$tampung = $explode[1];
											}else{
												$tampung = $param3;
											}
										}else{
											$tampung = $catatan_analis;
										}

										if($akreditasi  == 1){
												$tampung_deui = $tampung;

												if($subkon  == 1){
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> c)</sup>';
												}else
												{
													$keterangan = str_replace($search, $replace, $tampung_deui);
												}

											}else
											{
												$tampung_deui = $tampung;
												if($subkon  == 1){
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> a)</sup>'.'<sup> c)</sup>';
												}else
												{
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> a)</sup>';
												}
											}

										
										$hasil_analisa2 = str_replace($search, $replace, $hasil_analisa);
										$test = 'Parameter <sup> a)</sup>';
									?>	
										
										<?php if($keterangan != '-'){ ?>
										<tr>
											<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! $i!!}</div></td>	
											<td><div style='font-size: 7.5pt; font-weight: normal;text-align: left;'><?php echo $keterangan;?></div></td>
											<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! $satuan!!}</div></td>	
											<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! nl2br($standart) !!}</div></td>								
											<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! nl2br($hasil_analisa2) !!}</div></td>
											<td><div style='font-size: 7.5pt; font-weight: normal;text-align: left;'>{!! $metode_uji!!}</div></td>
										</tr>
										<?php }else{} ?>
										<?php
										$i++;
										}
									}
								?>
							</table>
						</div>

						<?php if($jumlah_param <= 15 && $jumlah_pendukung == 0){ ?>
								
								<table style="width:100%;font-size: 7pt;" width="100%" cellpadding="0" cellspacing="0">
									<tr>
										<td colspan="2">
											<br>
											<div style="text-align:justify;padding-left:12px; font-size: 7.5pt; font-weight: normal;width:700px;">
												<b>Keterangan</b> / <span class="text-en">Description</span>  : <br>{{ $kodesample }} : {{ $ket_sample2 }}<br><?php echo $ket_standart; ?><br>
												
												@if($titik != '-')
												@if($titik2 != '-')
														<?php $titik = 'LAT: '.$titik.' LOT: '.$titik2; ?>
													@else
														<?php $titik = $titik; ?>
													@endif
													<br>{{$titik}},&nbsp;
												
												@endif
												
		
												
												@if($cekakre > 0)												
													<sup> a) </sup>Tidak Terakreditasi, &nbsp;
												@endif
												
												
												@if($ceksubkon > 0)												
													<sup> c) </sup>Tersubkon<br>
												@endif
												
												<br><b>Acuan</b> / <span class="text-en">Standard</span> : {{ $acuan }}
												<br>{{ $kl_name_metode }}
												<br>
											</div>
										</td>
									</tr>
									<tr>
										<td>	
											<?php if($jabatan_kiri != null){ ?>
												<div style="text-align: center; font-size: 10pt; font-weight: bold;">SALINAN<br><i>Copy</i><br>{{$jabatan_kiri}}  <br><i>{{$jabatan_inggris_kiri}}<br>{{$singkatan}}  </i></div>
											<?php } ?>
										</td>
										<td>
											<div style="text-align: center; font-size: 10pt; font-weight: bold;">SALINAN<br><i>Copy</i><br>{{$jabatan_kanan}}  <br><i>{{$jabatan_inggris_kanan}}<br>{{$singkatan}}  </i></div>
										</td>
									</tr>
									<tr>
										<td>	
											<?php if($nama_kiri != null){ ?>
												
												<p style="font-size: 10pt; text-align: center; font-weight: bold;"><img height="70" width="70" src="data:image/png;base64,{{ DNS2D::getBarcodePNG($url,'QRCODE') }}" alt="barcode" /></p>
												<div style="font-size: 10pt; text-align: center; font-weight: bold;"><p >{{$nama_kiri}}</p></div>
											<?php } ?>
										</td>
										<td>	  
											
												<p style="font-size: 10pt; text-align: center; font-weight: bold;"><img height="70" width="70" src="data:image/png;base64,{{ DNS2D::getBarcodePNG($url,'QRCODE') }}" alt="barcode" /></p>
											<div style="font-size: 10pt; text-align: center; font-weight: bold;"><p >{{$nama_kanan}}</p></div>
										</td>
									</tr>   
									<tr>
										<td colspan="2">
											<div style="text-align:left;padding-left:20px; font-size: 9pt; font-weight:normal;">
											<b>Tembusan</b> / <span class="text-en">Copy To</span> :<br>
										{{ $tembusan_1 }}<br>
										{{ $tembusan_2 }}<br>                   
											
											</div>
										</td>
									</tr>   
								</table>
								<div style="position: fixed;bottom: 0px;width: 100%;">
									<div style="position: relative;width: 100%;">
										<label style="font-size: 7pt;float: right;margin-right: 25px;">{{ $footnote }}</label>
										<br>
										<!-- <hr style="margin-top: -20px;height: 3px;"> -->
										
										<img alt="" src="<?php echo public_path($footer); ?>" style="width: 100%; height: 80px;">											
									</div>
								</div>
						<?php }else{ ?>
							<div style="position: fixed;bottom: 0px;width: 100%;">
								<div style="position: relative;width: 100%;">
									<label style="font-size: 7pt;float: right;margin-right: 25px;">{{ $footnote }}</label>
									<br>
									<!-- <hr style="margin-top: -20px;height: 3px;"> -->
									
										<img alt="" src="<?php echo public_path($footer); ?>" style="width: 100%; height: height: 80px;">	
									
								</div>
							</div>
						<?php } ?>
					</div>
				</div>
			<!-- pendukung 0 -->
				<?php if($jumlah_pendukung > 0){ ?>
					<?php if($jumlah_pendukung <= 15){ ?>				
						<div style='page-break-after: never;'>
					<?php }else{ ?>				
						<div style='page-break-after: always;'>					
					<?php } ?>
						@if($watermark != 'kosong')
							<img src="<?php echo public_path($watermark); ?>" alt="" style="width:500px;position:absolute;opacity:0.5;display: block;left: 15%;top: 45%;z-index: -2;">
						@endif
						@if($kop_lampiran != 'kosong')
						<img alt="" src="<?php echo public_path($kop_lampiran); ?>" style="width: 100%; height: 150px; margin-right: 70px; background-color: white;">
						@endif
						<div>
							<br>
							<br>

							<table style="width:100%;font-size: 7pt;" width="100%" cellpadding="0" cellspacing="0">
								<tr>
									<td width="20%" class="info-text info-text-right ">Nomor  Seri<br><span class="text-en">Serial Number</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'>{{ $noseri }}</div></td>

									<td width="20%" class="info-text info-text-right">Nomor /<br><span class="text-en">Number</span></td>
									<td width="2%" class="info-text">:</td>
									<?php if($pengajuan->catatan_adendum_2 != null && $pengajuan->catatan_adendum_2 != ''){ ?>
										<td class="info-text ">
											<div style='font-size: 10pt; font-weight: normal;'>
												{{ $lhuno }}
											</div>
											<span class="text-en"><?php echo $pengajuan->catatan_adendum_2; ?></span>
										</td>
									<?php }else{ ?>
										<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>{{ $lhuno }}</div></td>
									<?php } ?>
								</tr>
								<tr>
									<td width="20%" class="info-text info-text-right "><br><span class="text-en"></span></td>
									<td width="2%" class="info-text"></td>
									<td class="info-text"></td>

									<td width="20%" class="info-text info-text-right">Nomor Tanda Terima Contoh /<br><span class="text-en">Received Order  Number</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>{{ $no_berita_acara }}</div></td>
								</tr>
								<tr>
									<td width="20%" class="info-text info-text-right "><br><span class="text-en"></span></td>
									<td width="2%" class="info-text"></td>
									<td class="info-text"></td>

									<td width="20%" class="info-text info-text-right">Halaman/<br><span class="text-en">Page (s)</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>3 dari <?= $total_pendukung ?></div></td>
								</tr>
							</table>


							<div class="margin-left-25 margin-right-25">
								<table style="width:100%;text-align: center;" width="100%" cellpadding="0" cellspacing="0" class="table-content-2">
									<tr>
										<th width="5%">NO</th>			
										<th width="40%">PARAMETER PENDUKUNG / <span class="text-en">Supporting Parameter</span></th>			
										<th width="5%">SATUAN / <span class="text-en">Unit</span></th>
										<th width="15%">PERSYARATAN / BAKU MUTU <span class="text-en">Requirements / Quality Standards</span></th>				
										<th width="15%">HASIL UJI / <span class="text-en">Result</span></th>
										<th width="20%">METODE UJI / <span class="text-en">Method</span></th>
									</tr>
									<?php
										
										if(!empty($pendukung)){
										$i = 1;
										if($jumlah_pendukung > 15){
											$for_loop = 15;
										}else{
											$for_loop = $jumlah_pendukung;
										}
										for ($x=0; $x < $for_loop; $x++) { 
											$kriteria_uji 	= isset($pendukung[$x]->kriteria_uji)? $pendukung[$x]->kriteria_uji : '';
											$akreditasi 	= $pendukung[$x]->akreditasi;
											$subkon 	= $pendukung[$x]->subkon;
											$metode_uji		= isset($pendukung[$x]->metode_uji)? $pendukung[$x]->metode_uji : '';
											$satuan 		= isset($pendukung[$x]->satuan)? $pendukung[$x]->satuan : '';
											$metode_uji 	= isset($pendukung[$x]->metode_uji)? $pendukung[$x]->metode_uji : '';
											$baku_mutu		= isset($pendukung[$x]->bakumutu)? $pendukung[$x]->bakumutu : '';
											$hasil_analisa 	= isset($pendukung[$x]->hasil_analisa)? $pendukung[$x]->hasil_analisa : '';
											$id_sample	= isset($pendukung[$x]->id_sample2)? $pendukung[$x]->id_sample2 : '';
											$standart = isset($pendukung[$x]->standart)? str_replace($search, $replace, $pendukung[$x]->standart) : '';
											$catatan_analis 	= isset($pendukung[$x]->catatan_analis)? $pendukung[$x]->catatan_analis : '';
											$keterangans 	= isset($pendukung[$x]->kriteria_uji)? $pendukung[$x]->kriteria_uji : '';
											$keterangan 	= '';
											$tampung = '';
											$tampung_deui = '';
											$kode_sample	 = DB::table('tbl_uji_sample')->where('id_sample', $id_sample)->first();
											// $param2 = explode('->', $pendukung[$x]->kriteria_uji);
											if($pengajuan->tarif_baru == 'tidak'){
												$param2 = explode('->', $pendukung[$x]->kriteria_uji);
											}else{
		
												$param2 = explode('|', $pendukung[$x]->kriteria_uji);
											}
											$jml = count($param2);

											if($jml == 4){
												$param3 = $param2[3];
											}elseif($jml == 3){
												$param3 = $param2[2];
											}elseif($jml == 2)
											{
												$param3 = $param2[1];	
											}
											else{
												$param3 = $param2[4];
											}

											if($catatan_analis == '' || $catatan_analis == null || $catatan_analis == '-' || $catatan_analis == ','){
												// $tampung = $param; 
												$explode = explode(".",$param3);
												if($explode == null){
													$tampung = $explode[1];
												}else{
													$tampung = $param3;
												}
											}else{
												$tampung = $catatan_analis;
											}

											if($akreditasi  == 1){
													$tampung_deui = $tampung;

													if($subkon  == 1){
														$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> c)</sup>';
													}else
													{
														$keterangan = str_replace($search, $replace, $tampung_deui);
													}

												}else
												{
													$tampung_deui = $tampung;
													if($subkon  == 1){
														$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> a)</sup>'.'<sup> c)</sup>';
													}else
													{
														$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> a)</sup>';
													}
												}

											
											$hasil_analisa2 = str_replace($search, $replace, $hasil_analisa);
											$test = 'Parameter <sup> a)</sup>';
										?>	
											
											<?php if($keterangan != '-'){ ?>
											<tr>
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! $i!!}</div></td>	
												<td><div style='font-size: 7.5pt; font-weight: normal;text-align: left;'><?php echo $keterangan;?></div></td>
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! $satuan!!}</div></td>	
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! nl2br($standart) !!}</div></td>								
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! nl2br($hasil_analisa2) !!}</div></td>
												<td><div style='font-size: 7.5pt; font-weight: normal;text-align: left;'>{!! $metode_uji!!}</div></td>
											</tr>
											<?php }else{} ?>
											<?php
											$i++;
											}
										}
									?>
								</table>
							</div>

							<?php if($jumlah_pendukung <= 15){ ?>
									
									<table style="width:100%;font-size: 7pt;" width="100%" cellpadding="0" cellspacing="0">
										<tr>
											<td colspan="2">
												<br>
												<div style="text-align:justify;padding-left:12px; font-size: 7.5pt; font-weight: normal;width:700px;">
													<b>Keterangan</b> / <span class="text-en">Description</span>  : <br>{{ $kodesample }} : {{ $ket_sample2 }}<br><?php echo $ket_standart; ?><br>
													
													@if($titik != '-')
													@if($titik2 != '-')
														<?php $titik = 'LAT: '.$titik.' LOT: '.$titik2; ?>
													@else
														<?php $titik = $titik; ?>
													@endif
													<br>{{$titik}},&nbsp;
													
													@endif
													
			
													
													@if($cekakre > 0)												
														<sup> a) </sup>Tidak Terakreditasi, &nbsp;
													@endif
													
													
													@if($ceksubkon > 0)												
														<sup> c) </sup>Tersubkon<br>
													@endif
													
													<br><b>Acuan</b> / <span class="text-en">Standard</span> : {{ $acuan }}
													<br>{{ $kl_name_metode }}
													<br>
												</div>
											</td>
										</tr>
										<tr>
											<td>	
												<?php if($jabatan_kiri != null){ ?>
													<div style="text-align: center; font-size: 10pt; font-weight: bold;">SALINAN<br><i>Copy</i><br>{{$jabatan_kiri}}  <br><i>{{$jabatan_inggris_kiri}}<br>{{$singkatan}}  </i></div>
												<?php } ?>
											</td>
											<td>
												<div style="text-align: center; font-size: 10pt; font-weight: bold;">SALINAN<br><i>Copy</i><br>{{$jabatan_kanan}}  <br><i>{{$jabatan_inggris_kanan}}<br>{{$singkatan}}  </i></div>
											</td>
										</tr>
										<tr>
											<td>	
												<?php if($nama_kiri != null){ ?>
													
													<p style="font-size: 10pt; text-align: center; font-weight: bold;"><img height="70" width="70" src="data:image/png;base64,{{ DNS2D::getBarcodePNG($url,'QRCODE') }}" alt="barcode" /></p>
													<div style="font-size: 10pt; text-align: center; font-weight: bold;"><p >{{$nama_kiri}}</p></div>
												<?php } ?>
											</td>
											<td>	  
												
													<p style="font-size: 10pt; text-align: center; font-weight: bold;"><img height="70" width="70" src="data:image/png;base64,{{ DNS2D::getBarcodePNG($url,'QRCODE') }}" alt="barcode" /></p>
												<div style="font-size: 10pt; text-align: center; font-weight: bold;"><p >{{$nama_kanan}}</p></div>
											</td>
										</tr>   
										<tr>
											<td colspan="2">
												<div style="text-align:left;padding-left:20px; font-size: 9pt; font-weight:normal;">
												<b>Tembusan</b> / <span class="text-en">Copy To</span> :<br>
											{{ $tembusan_1 }}<br>
											{{ $tembusan_2 }}<br>                   
												
												</div>
											</td>
										</tr>   
									</table>
									<div style="position: fixed;bottom: 0px;width: 100%;">
										<div style="position: relative;width: 100%;">
											<label style="font-size: 7pt;float: right;margin-right: 25px;">{{ $footnote }}</label>
											<br>
											<!-- <hr style="margin-top: -20px;height: 3px;"> -->
											
											<img alt="" src="<?php echo public_path($footer); ?>" style="width: 100%; height: 80px;">											
										</div>
									</div>
							<?php }else{ ?>
								<div style="position: fixed;bottom: 0px;width: 100%;">
									<div style="position: relative;width: 100%;">
										<label style="font-size: 7pt;float: right;margin-right: 25px;">{{ $footnote }}</label>
										<br>
										<!-- <hr style="margin-top: -20px;height: 3px;"> -->
										
											<img alt="" src="<?php echo public_path($footer); ?>" style="width: 100%; height: height: 80px;">	
										
									</div>
								</div>
							<?php } ?>
						</div>
					</div>
				<?php } ?>
			<!-- end -->

			<!-- normal 15 -->
				<?php if($jumlah_param > 15){ ?>
					<?php if($jumlah_param <= 30 && $jumlah_pendukung == 0){ ?>
						<div style='page-break-after: never;'>
					<?php }else{ ?>
						<div style='page-break-after: always;'>	
					<?php } ?>
					@if($watermark != 'kosong')
						<img src="<?php echo public_path($watermark); ?>" alt="" style="width:500px;position:absolute;opacity:0.5;display: block;left: 15%;top: 45%;z-index: -2;">
					@endif
					@if($kop_lampiran != 'kosong')
					<img alt="" src="<?php echo public_path($kop_lampiran); ?>" style="width: 100%; height: 150px; margin-right: 70px; background-color: white;">
					@endif
						<div>
							<br>
							<br>

							<table style="width:100%;font-size: 7pt;" width="100%" cellpadding="0" cellspacing="0">
								<tr>
									<td width="20%" class="info-text info-text-right ">Nomor  Seri<br><span class="text-en">Serial Number</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'>{{ $noseri }}</div></td>

									<td width="20%" class="info-text info-text-right">Nomor /<br><span class="text-en">Number</span></td>
									<td width="2%" class="info-text">:</td>
									<?php if($pengajuan->catatan_adendum_2 != null && $pengajuan->catatan_adendum_2 != ''){ ?>
									<td class="info-text ">
										<div style='font-size: 10pt; font-weight: normal;'>
											{{ $lhuno }}
										</div>
										<span class="text-en"><?php echo $pengajuan->catatan_adendum_2; ?></span>
									</td>
								<?php }else{ ?>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>{{ $lhuno }}</div></td>
								<?php } ?>
								</tr>
								<tr>
									<td width="20%" class="info-text info-text-right "><br><span class="text-en"></span></td>
									<td width="2%" class="info-text"></td>
									<td class="info-text"></td>

									<td width="20%" class="info-text info-text-right">Nomor Tanda Terima Contoh /<br><span class="text-en">Received Order  Number</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>{{ $no_berita_acara }}</div></td>
								</tr>
								<tr>
									<td width="20%" class="info-text info-text-right "><br><span class="text-en"></span></td>
									<td width="2%" class="info-text"></td>
									<td class="info-text"></td>

									<td width="20%" class="info-text info-text-right">Halaman/<br><span class="text-en">Page (s)</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>3 dari <?= $total_page ?></div></td>
								</tr>
							</table>


							<div class="margin-left-25 margin-right-25">
								<table style="width:100%;text-align: center;" width="100%" cellpadding="0" cellspacing="0" class="table-content-2">
									<tr>
										<th width="5%">NO</th>			
										<th width="40%">PARAMETER UJI / <span class="text-en">Parameter</span></th>			
										<th width="5%">SATUAN / <span class="text-en">Unit</span></th>
										<th width="15%">PERSYARATAN / BAKU MUTU <span class="text-en">Requirements / Quality Standards</span></th>				
										<th width="15%">HASIL UJI / <span class="text-en">Result</span></th>
										<th width="20%">METODE UJI / <span class="text-en">Method</span></th>
									</tr>
									<?php
										
										if(!empty($normal)){
										$i = 16;
										if($jumlah_param > 30){
											$for_loop = 30;
										}else{
											$for_loop = $jumlah_param;
										}
										for ($x=15; $x < $for_loop; $x++) { 
											$kriteria_uji 	= isset($normal[$x]->kriteria_uji)? $normal[$x]->kriteria_uji : '';
											$akreditasi 	= $normal[$x]->akreditasi;
											$subkon 	= $normal[$x]->subkon;
											$metode_uji		= isset($normal[$x]->metode_uji)? $normal[$x]->metode_uji : '';
											$satuan 		= isset($normal[$x]->satuan)? $normal[$x]->satuan : '';
											$metode_uji 	= isset($normal[$x]->metode_uji)? $normal[$x]->metode_uji : '';
											$baku_mutu		= isset($normal[$x]->bakumutu)? $normal[$x]->bakumutu : '';
											$hasil_analisa 	= isset($normal[$x]->hasil_analisa)? $normal[$x]->hasil_analisa : '';
											$id_sample	= isset($normal[$x]->id_sample2)? $normal[$x]->id_sample2 : '';
											$standart = isset($normal[$x]->standart)? str_replace($search, $replace, $normal[$x]->standart) : '';
											$catatan_analis 	= isset($normal[$x]->catatan_analis)? $normal[$x]->catatan_analis : '';
											$keterangans 	= isset($normal[$x]->kriteria_uji)? $normal[$x]->kriteria_uji : '';
											$keterangan 	= '';
											$tampung = '';
											$tampung_deui = '';
											$kode_sample	 = DB::table('tbl_uji_sample')->where('id_sample', $id_sample)->first();
											// $param2 = explode('->', $normal[$x]->kriteria_uji);
											if($pengajuan->tarif_baru == 'tidak'){
												$param2 = explode('->', $normal[$x]->kriteria_uji);
											}else{
		
												$param2 = explode('|', $normal[$x]->kriteria_uji);
											}
											$jml = count($param2);

											if($jml == 4){
												$param3 = $param2[3];
											}elseif($jml == 3){
												$param3 = $param2[2];
											}elseif($jml == 2)
											{
												$param3 = $param2[1];	
											}
											else{
												$param3 = $param2[4];
											}

											if($catatan_analis == '' || $catatan_analis == null || $catatan_analis == '-' || $catatan_analis == ','){
												// $tampung = $param; 
												$explode = explode(".",$param3);
												if($explode == null){
													$tampung = $explode[1];
												}else{
													$tampung = $param3;
												}
											}else{
												$tampung = $catatan_analis;
											}

											if($akreditasi  == 1){
												$tampung_deui = $tampung;

												if($subkon  == 1){
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> c)</sup>';
												}else
												{
													$keterangan = str_replace($search, $replace, $tampung_deui);
												}

											}else
											{
												$tampung_deui = $tampung;
												if($subkon  == 1){
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> a)</sup>'.'<sup> c)</sup>';
												}else
												{
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> a)</sup>';
												}
											}

											
											$hasil_analisa2 = str_replace($search, $replace, $hasil_analisa);
											$test = 'Parameter <sup> a)</sup>';
										?>	
											
											<?php if($keterangan != '-'){ ?>
											<tr>
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! $i!!}</div></td>	
												<td><div style='font-size: 7.5pt; font-weight: normal;text-align: left;'><?php echo $keterangan;?></div></td>
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! $satuan!!}</div></td>	
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! nl2br($standart) !!}</div></td>								
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! nl2br($hasil_analisa2) !!}</div></td>
												<td><div style='font-size: 7.5pt; font-weight: normal;text-align: left;'>{!! $metode_uji!!}</div></td>
											</tr>
											<?php }else{} ?>
											<?php
											$i++;
											}
										}
									?>
								</table>
							</div>

							<?php if($jumlah_param <= 30 && $jumlah_pendukung == 0){ ?>
								
										<table style="width:100%;font-size: 7pt;" width="100%" cellpadding="0" cellspacing="0">
											<tr>
												<td colspan="2">
													<br>
													<div style="text-align:justify;padding-left:12px; font-size: 7.5pt; font-weight: normal;width:700px;">
														<b>Keterangan</b> / <span class="text-en">Description</span>  : <br>{{ $kodesample }} : {{ $ket_sample2 }}<br><?php echo $ket_standart; ?><br>
														
														@if($titik != '-')
														@if($titik2 != '-')
														<?php $titik = 'LAT: '.$titik.' LOT: '.$titik2; ?>
													@else
														<?php $titik = $titik; ?>
													@endif
													<br>{{$titik}},&nbsp;
														
														@endif
														
				
														
														@if($cekakre > 0)												
															<sup> a) </sup>Tidak Terakreditasi, &nbsp;
														@endif
														
														
														@if($ceksubkon > 0)												
															<sup> c) </sup>Tersubkon<br>
														@endif
														
														<br><b>Acuan</b> / <span class="text-en">Standard</span> : {{ $acuan }}
														<br>{{ $kl_name_metode }}
														<br>
													</div>
												</td>
											</tr>
											<tr>
												<td>	
													<?php if($jabatan_kiri != null){ ?>
														<div style="text-align: center; font-size: 10pt; font-weight: bold;">SALINAN<br><i>Copy</i><br>{{$jabatan_kiri}}  <br><i>{{$jabatan_inggris_kiri}}<br>{{$singkatan}}  </i></div>
													<?php } ?>
												</td>
												<td>
													<div style="text-align: center; font-size: 10pt; font-weight: bold;">SALINAN<br><i>Copy</i><br>{{$jabatan_kanan}}  <br><i>{{$jabatan_inggris_kanan}}<br>{{$singkatan}}  </i></div>
												</td>
											</tr>
											<tr>
												<td>	
													<?php if($nama_kiri != null){ ?>
														
														<p style="font-size: 10pt; text-align: center; font-weight: bold;"><img height="70" width="70" src="data:image/png;base64,{{ DNS2D::getBarcodePNG($url,'QRCODE') }}" alt="barcode" /></p>
														<div style="font-size: 10pt; text-align: center; font-weight: bold;"><p >{{$nama_kiri}}</p></div>
													<?php } ?>
												</td>
												<td>	  
													
														<p style="font-size: 10pt; text-align: center; font-weight: bold;"><img height="70" width="70" src="data:image/png;base64,{{ DNS2D::getBarcodePNG($url,'QRCODE') }}" alt="barcode" /></p>
													<div style="font-size: 10pt; text-align: center; font-weight: bold;"><p >{{$nama_kanan}}</p></div>
												</td>
											</tr>   
											<tr>
												<td colspan="2">
													<div style="text-align:left;padding-left:20px; font-size: 9pt; font-weight:normal;">
													<b>Tembusan</b> / <span class="text-en">Copy To</span> :<br>
												{{ $tembusan_1 }}<br>
												{{ $tembusan_2 }}<br>                   
													
													</div>
												</td>
											</tr>   
										</table>
										<div style="position: fixed;bottom: 0px;width: 100%;">
											<div style="position: relative;width: 100%;">
												<label style="font-size: 7pt;float: right;margin-right: 25px;">{{ $footnote }}</label>
												<br>
												<!-- <hr style="margin-top: -20px;height: 3px;"> -->
												
												<img alt="" src="<?php echo public_path($footer); ?>" style="width: 100%; height: 80px;">											
											</div>
										</div>
							<?php }else{ ?>
								<div style="position: fixed;bottom: 0px;width: 100%;">
									<div style="position: relative;width: 100%;">
										<label style="font-size: 7pt;float: right;margin-right: 25px;">{{ $footnote }}</label>
										<br>
										<!-- <hr style="margin-top: -20px;height: 3px;"> -->
										
											<img alt="" src="<?php echo public_path($footer); ?>" style="width: 100%; height: height: 80px;">	
										
									</div>
								</div>
							<?php } ?>
						</div>
					</div>
				<?php } ?>
			<!-- pendukung 15 -->
			 
				<?php if($jumlah_pendukung > 0){ ?>
				<?php if($jumlah_pendukung > 15){ ?>
					<?php if($jumlah_pendukung <= 30){ ?>
						<div style='page-break-after: never;'>
					<?php }else{ ?>
						<div style='page-break-after: always;'>	
					<?php } ?>
					@if($watermark != 'kosong')
						<img src="<?php echo public_path($watermark); ?>" alt="" style="width:500px;position:absolute;opacity:0.5;display: block;left: 15%;top: 45%;z-index: -2;">
					@endif
					@if($kop_lampiran != 'kosong')
					<img alt="" src="<?php echo public_path($kop_lampiran); ?>" style="width: 100%; height: 150px; margin-right: 70px; background-color: white;">
					@endif
						<div>
							<br>
							<br>

							<table style="width:100%;font-size: 7pt;" width="100%" cellpadding="0" cellspacing="0">
								<tr>
									<td width="20%" class="info-text info-text-right ">Nomor  Seri<br><span class="text-en">Serial Number</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'>{{ $noseri }}</div></td>

									<td width="20%" class="info-text info-text-right">Nomor /<br><span class="text-en">Number</span></td>
									<td width="2%" class="info-text">:</td>
									<?php if($pengajuan->catatan_adendum_2 != null && $pengajuan->catatan_adendum_2 != ''){ ?>
									<td class="info-text ">
										<div style='font-size: 10pt; font-weight: normal;'>
											{{ $lhuno }}
										</div>
										<span class="text-en"><?php echo $pengajuan->catatan_adendum_2; ?></span>
									</td>
								<?php }else{ ?>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>{{ $lhuno }}</div></td>
								<?php } ?>
								</tr>
								<tr>
									<td width="20%" class="info-text info-text-right "><br><span class="text-en"></span></td>
									<td width="2%" class="info-text"></td>
									<td class="info-text"></td>

									<td width="20%" class="info-text info-text-right">Nomor Tanda Terima Contoh /<br><span class="text-en">Received Order  Number</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>{{ $no_berita_acara }}</div></td>
								</tr>
								<tr>
									<td width="20%" class="info-text info-text-right "><br><span class="text-en"></span></td>
									<td width="2%" class="info-text"></td>
									<td class="info-text"></td>

									<td width="20%" class="info-text info-text-right">Halaman/<br><span class="text-en">Page (s)</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>4 dari <?= $total_pendukung ?></div></td>
								</tr>
							</table>


							<div class="margin-left-25 margin-right-25">
								<table style="width:100%;text-align: center;" width="100%" cellpadding="0" cellspacing="0" class="table-content-2">
									<tr>
										<th width="5%">NO</th>			
										<th width="40%">PARAMETER PENDUKUNG / <span class="text-en">Supporting Parameter</span></th>			
										<th width="5%">SATUAN / <span class="text-en">Unit</span></th>
										<th width="15%">PERSYARATAN / BAKU MUTU <span class="text-en">Requirements / Quality Standards</span></th>				
										<th width="15%">HASIL UJI / <span class="text-en">Result</span></th>
										<th width="20%">METODE UJI / <span class="text-en">Method</span></th>
									</tr>
									<?php
										
										if(!empty($pendukung)){
										$i = 16;
										if($jumlah_pendukung > 30){
											$for_loop = 30;
										}else{
											$for_loop = $jumlah_pendukung;
										}
										for ($x=15; $x < $for_loop; $x++) { 
											$kriteria_uji 	= isset($pendukung[$x]->kriteria_uji)? $pendukung[$x]->kriteria_uji : '';
											$akreditasi 	= $pendukung[$x]->akreditasi;
											$subkon 	= $pendukung[$x]->subkon;
											$metode_uji		= isset($pendukung[$x]->metode_uji)? $pendukung[$x]->metode_uji : '';
											$satuan 		= isset($pendukung[$x]->satuan)? $pendukung[$x]->satuan : '';
											$metode_uji 	= isset($pendukung[$x]->metode_uji)? $pendukung[$x]->metode_uji : '';
											$baku_mutu		= isset($pendukung[$x]->bakumutu)? $pendukung[$x]->bakumutu : '';
											$hasil_analisa 	= isset($pendukung[$x]->hasil_analisa)? $pendukung[$x]->hasil_analisa : '';
											$id_sample	= isset($pendukung[$x]->id_sample2)? $pendukung[$x]->id_sample2 : '';
											$standart = isset($pendukung[$x]->standart)? str_replace($search, $replace, $pendukung[$x]->standart) : '';
											$catatan_analis 	= isset($pendukung[$x]->catatan_analis)? $pendukung[$x]->catatan_analis : '';
											$keterangans 	= isset($pendukung[$x]->kriteria_uji)? $pendukung[$x]->kriteria_uji : '';
											$keterangan 	= '';
											$tampung = '';
											$tampung_deui = '';
											$kode_sample	 = DB::table('tbl_uji_sample')->where('id_sample', $id_sample)->first();
											// $param2 = explode('->', $pendukung[$x]->kriteria_uji);
											if($pengajuan->tarif_baru == 'tidak'){
												$param2 = explode('->', $pendukung[$x]->kriteria_uji);
											}else{
		
												$param2 = explode('|', $pendukung[$x]->kriteria_uji);
											}
											$jml = count($param2);

											if($jml == 4){
												$param3 = $param2[3];
											}elseif($jml == 3){
												$param3 = $param2[2];
											}elseif($jml == 2)
											{
												$param3 = $param2[1];	
											}
											else{
												$param3 = $param2[4];
											}

											if($catatan_analis == '' || $catatan_analis == null || $catatan_analis == '-' || $catatan_analis == ','){
												// $tampung = $param; 
												$explode = explode(".",$param3);
												if($explode == null){
													$tampung = $explode[1];
												}else{
													$tampung = $param3;
												}
											}else{
												$tampung = $catatan_analis;
											}

											if($akreditasi  == 1){
												$tampung_deui = $tampung;

												if($subkon  == 1){
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> c)</sup>';
												}else
												{
													$keterangan = str_replace($search, $replace, $tampung_deui);
												}

											}else
											{
												$tampung_deui = $tampung;
												if($subkon  == 1){
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> a)</sup>'.'<sup> c)</sup>';
												}else
												{
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> a)</sup>';
												}
											}

											
											$hasil_analisa2 = str_replace($search, $replace, $hasil_analisa);
											$test = 'Parameter <sup> a)</sup>';
										?>	
											
											<?php if($keterangan != '-'){ ?>
											<tr>
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! $i!!}</div></td>	
												<td><div style='font-size: 7.5pt; font-weight: normal;text-align: left;'><?php echo $keterangan;?></div></td>
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! $satuan!!}</div></td>	
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! nl2br($standart) !!}</div></td>								
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! nl2br($hasil_analisa2) !!}</div></td>
												<td><div style='font-size: 7.5pt; font-weight: normal;text-align: left;'>{!! $metode_uji!!}</div></td>
											</tr>
											<?php }else{} ?>
											<?php
											$i++;
											}
										}
									?>
								</table>
							</div>

							<?php if($jumlah_pendukung <= 30){ ?>
								
										<table style="width:100%;font-size: 7pt;" width="100%" cellpadding="0" cellspacing="0">
											<tr>
												<td colspan="2">
													<br>
													<div style="text-align:justify;padding-left:12px; font-size: 7.5pt; font-weight: normal;width:700px;">
														<b>Keterangan</b> / <span class="text-en">Description</span>  : <br>{{ $kodesample }} : {{ $ket_sample2 }}<br><?php echo $ket_standart; ?><br>
														
														@if($titik != '-')
														@if($titik2 != '-')
														<?php $titik = 'LAT: '.$titik.' LOT: '.$titik2; ?>
													@else
														<?php $titik = $titik; ?>
													@endif
													<br>{{$titik}},&nbsp;
														
														@endif
														
				
														
														@if($cekakre > 0)												
															<sup> a) </sup>Tidak Terakreditasi, &nbsp;
														@endif
														
														
														@if($ceksubkon > 0)												
															<sup> c) </sup>Tersubkon<br>
														@endif
														
														<br><b>Acuan</b> / <span class="text-en">Standard</span> : {{ $acuan }}
														<br>{{ $kl_name_metode }}
														<br>
													</div>
												</td>
											</tr>
											<tr>
												<td>	
													<?php if($jabatan_kiri != null){ ?>
														<div style="text-align: center; font-size: 10pt; font-weight: bold;">SALINAN<br><i>Copy</i><br>{{$jabatan_kiri}}  <br><i>{{$jabatan_inggris_kiri}}<br>{{$singkatan}}  </i></div>
													<?php } ?>
												</td>
												<td>
													<div style="text-align: center; font-size: 10pt; font-weight: bold;">SALINAN<br><i>Copy</i><br>{{$jabatan_kanan}}  <br><i>{{$jabatan_inggris_kanan}}<br>{{$singkatan}}  </i></div>
												</td>
											</tr>
											<tr>
												<td>	
													<?php if($nama_kiri != null){ ?>
														
														<p style="font-size: 10pt; text-align: center; font-weight: bold;"><img height="70" width="70" src="data:image/png;base64,{{ DNS2D::getBarcodePNG($url,'QRCODE') }}" alt="barcode" /></p>
														<div style="font-size: 10pt; text-align: center; font-weight: bold;"><p >{{$nama_kiri}}</p></div>
													<?php } ?>
												</td>
												<td>	  
													
														<p style="font-size: 10pt; text-align: center; font-weight: bold;"><img height="70" width="70" src="data:image/png;base64,{{ DNS2D::getBarcodePNG($url,'QRCODE') }}" alt="barcode" /></p>
													<div style="font-size: 10pt; text-align: center; font-weight: bold;"><p >{{$nama_kanan}}</p></div>
												</td>
											</tr>   
											<tr>
												<td colspan="2">
													<div style="text-align:left;padding-left:20px; font-size: 9pt; font-weight:normal;">
													<b>Tembusan</b> / <span class="text-en">Copy To</span> :<br>
												{{ $tembusan_1 }}<br>
												{{ $tembusan_2 }}<br>                   
													
													</div>
												</td>
											</tr>   
										</table>
										<div style="position: fixed;bottom: 0px;width: 100%;">
											<div style="position: relative;width: 100%;">
												<label style="font-size: 7pt;float: right;margin-right: 25px;">{{ $footnote }}</label>
												<br>
												<!-- <hr style="margin-top: -20px;height: 3px;"> -->
												
												<img alt="" src="<?php echo public_path($footer); ?>" style="width: 100%; height: 80px;">											
											</div>
										</div>
							<?php }else{ ?>
								<div style="position: fixed;bottom: 0px;width: 100%;">
									<div style="position: relative;width: 100%;">
										<label style="font-size: 7pt;float: right;margin-right: 25px;">{{ $footnote }}</label>
										<br>
										<!-- <hr style="margin-top: -20px;height: 3px;"> -->
										
											<img alt="" src="<?php echo public_path($footer); ?>" style="width: 100%; height: height: 80px;">	
										
									</div>
								</div>
							<?php } ?>
						</div>
					</div>
				<?php } ?>
				<?php } ?>
			<!-- end -->

			<!-- normal 30 -->
				<?php if($jumlah_param > 30){ ?>
					<?php if($jumlah_param <= 45 && $jumlah_pendukung == 0){ ?>
						<div style='page-break-after: never;'>
					<?php }else{ ?>
						<div style='page-break-after: always;'>	
					<?php } ?>
					@if($watermark != 'kosong')
						<img src="<?php echo public_path($watermark); ?>" alt="" style="width:500px;position:absolute;opacity:0.5;display: block;left: 15%;top: 45%;z-index: -2;">
					@endif
					@if($kop_lampiran != 'kosong')
					<img alt="" src="<?php echo public_path($kop_lampiran); ?>" style="width: 100%; height: 150px; margin-right: 70px; background-color: white;">
					@endif
						<div>
							<br>
							<br>

							<table style="width:100%;font-size: 7pt;" width="100%" cellpadding="0" cellspacing="0">
								<tr>
									<td width="20%" class="info-text info-text-right ">Nomor  Seri<br><span class="text-en">Serial Number</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'>{{ $noseri }}</div></td>

									<td width="20%" class="info-text info-text-right">Nomor /<br><span class="text-en">Number</span></td>
									<td width="2%" class="info-text">:</td>
									<?php if($pengajuan->catatan_adendum_2 != null && $pengajuan->catatan_adendum_2 != ''){ ?>
									<td class="info-text ">
										<div style='font-size: 10pt; font-weight: normal;'>
											{{ $lhuno }}
										</div>
										<span class="text-en"><?php echo $pengajuan->catatan_adendum_2; ?></span>
									</td>
								<?php }else{ ?>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>{{ $lhuno }}</div></td>
								<?php } ?>
								</tr>
								<tr>
									<td width="20%" class="info-text info-text-right "><br><span class="text-en"></span></td>
									<td width="2%" class="info-text"></td>
									<td class="info-text"></td>

									<td width="20%" class="info-text info-text-right">Nomor Tanda Terima Contoh /<br><span class="text-en">Received Order  Number</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>{{ $no_berita_acara }}</div></td>
								</tr>
								<tr>
									<td width="20%" class="info-text info-text-right "><br><span class="text-en"></span></td>
									<td width="2%" class="info-text"></td>
									<td class="info-text"></td>

									<td width="20%" class="info-text info-text-right">Halaman/<br><span class="text-en">Page (s)</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>4 dari <?= $total_page ?></div></td>
								</tr>
							</table>


							<div class="margin-left-25 margin-right-25">
								<table style="width:100%;text-align: center;" width="100%" cellpadding="0" cellspacing="0" class="table-content-2">
									<tr>
										<th width="5%">NO</th>			
										<th width="40%">PARAMETER UJI / <span class="text-en">Parameter</span></th>			
										<th width="5%">SATUAN / <span class="text-en">Unit</span></th>
										<th width="15%">PERSYARATAN / BAKU MUTU <span class="text-en">Requirements / Quality Standards</span></th>				
										<th width="15%">HASIL UJI / <span class="text-en">Result</span></th>
										<th width="20%">METODE UJI / <span class="text-en">Method</span></th>
									</tr>
									<?php
										
										if(!empty($normal)){
										$i = 31;
										if($jumlah_param > 45){
											$for_loop = 45;
										}else{
											$for_loop = $jumlah_param;
										}
										for ($x=30; $x < $for_loop; $x++) { 
											$kriteria_uji 	= isset($normal[$x]->kriteria_uji)? $normal[$x]->kriteria_uji : '';
											$akreditasi 	= $normal[$x]->akreditasi;
											$subkon 	= $normal[$x]->subkon;
											$metode_uji		= isset($normal[$x]->metode_uji)? $normal[$x]->metode_uji : '';
											$satuan 		= isset($normal[$x]->satuan)? $normal[$x]->satuan : '';
											$metode_uji 	= isset($normal[$x]->metode_uji)? $normal[$x]->metode_uji : '';
											$baku_mutu		= isset($normal[$x]->bakumutu)? $normal[$x]->bakumutu : '';
											$hasil_analisa 	= isset($normal[$x]->hasil_analisa)? $normal[$x]->hasil_analisa : '';
											$id_sample	= isset($normal[$x]->id_sample2)? $normal[$x]->id_sample2 : '';
											$standart = isset($normal[$x]->standart)? str_replace($search, $replace, $normal[$x]->standart) : '';
											$catatan_analis 	= isset($normal[$x]->catatan_analis)? $normal[$x]->catatan_analis : '';
											$keterangans 	= isset($normal[$x]->kriteria_uji)? $normal[$x]->kriteria_uji : '';
											$keterangan 	= '';
											$tampung = '';
											$tampung_deui = '';
											$kode_sample	 = DB::table('tbl_uji_sample')->where('id_sample', $id_sample)->first();
											// $param2 = explode('->', $normal[$x]->kriteria_uji);
											if($pengajuan->tarif_baru == 'tidak'){
												$param2 = explode('->', $normal[$x]->kriteria_uji);
											}else{
		
												$param2 = explode('|', $normal[$x]->kriteria_uji);
											}
											$jml = count($param2);

											if($jml == 4){
												$param3 = $param2[3];
											}elseif($jml == 3){
												$param3 = $param2[2];
											}elseif($jml == 2)
											{
												$param3 = $param2[1];	
											}
											else{
												$param3 = $param2[4];
											}

											if($catatan_analis == '' || $catatan_analis == null || $catatan_analis == '-' || $catatan_analis == ','){
												// $tampung = $param; 
												$explode = explode(".",$param3);
												if($explode == null){
													$tampung = $explode[1];
												}else{
													$tampung = $param3;
												}
											}else{
												$tampung = $catatan_analis;
											}

											if($akreditasi  == 1){
												$tampung_deui = $tampung;

												if($subkon  == 1){
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> c)</sup>';
												}else
												{
													$keterangan = str_replace($search, $replace, $tampung_deui);
												}

											}else
											{
												$tampung_deui = $tampung;
												if($subkon  == 1){
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> a)</sup>'.'<sup> c)</sup>';
												}else
												{
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> a)</sup>';
												}
											}

											
											$hasil_analisa2 = str_replace($search, $replace, $hasil_analisa);
											$test = 'Parameter <sup> a)</sup>';
										?>	
											
											<?php if($keterangan != '-'){ ?>
											<tr>
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! $i!!}</div></td>	
												<td><div style='font-size: 7.5pt; font-weight: normal;text-align: left;'><?php echo $keterangan;?></div></td>
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! $satuan!!}</div></td>	
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! nl2br($standart) !!}</div></td>								
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! nl2br($hasil_analisa2) !!}</div></td>
												<td><div style='font-size: 7.5pt; font-weight: normal;text-align: left;'>{!! $metode_uji!!}</div></td>
											</tr>
											<?php }else{} ?>
											<?php
											$i++;
											}
										}
									?>
								</table>
							</div>

							<?php if($jumlah_param <= 45 && $jumlah_pendukung == 0){ ?>
								
										<table style="width:100%;font-size: 7pt;" width="100%" cellpadding="0" cellspacing="0">
											<tr>
												<td colspan="2">
													<br>
													<div style="text-align:justify;padding-left:12px; font-size: 7.5pt; font-weight: normal;width:700px;">
														<b>Keterangan</b> / <span class="text-en">Description</span>  : <br>{{ $kodesample }} : {{ $ket_sample2 }}<br><?php echo $ket_standart; ?><br>
														
														@if($titik != '-')
														@if($titik2 != '-')
														<?php $titik = 'LAT: '.$titik.' LOT: '.$titik2; ?>
													@else
														<?php $titik = $titik; ?>
													@endif
													<br>{{$titik}},&nbsp;
														
														@endif
														
				
														
														@if($cekakre > 0)												
															<sup> a) </sup>Tidak Terakreditasi, &nbsp;
														@endif
														
														
														@if($ceksubkon > 0)												
															<sup> c) </sup>Tersubkon<br>
														@endif
														
														<br><b>Acuan</b> / <span class="text-en">Standard</span> : {{ $acuan }}
														<br>{{ $kl_name_metode }}
														<br>
													</div>
												</td>
											</tr>
											<tr>
												<td>	
													<?php if($jabatan_kiri != null){ ?>
														<div style="text-align: center; font-size: 10pt; font-weight: bold;">SALINAN<br><i>Copy</i><br>{{$jabatan_kiri}}  <br><i>{{$jabatan_inggris_kiri}}<br>{{$singkatan}}  </i></div>
													<?php } ?>
												</td>
												<td>
													<div style="text-align: center; font-size: 10pt; font-weight: bold;">SALINAN<br><i>Copy</i><br>{{$jabatan_kanan}}  <br><i>{{$jabatan_inggris_kanan}}<br>{{$singkatan}}  </i></div>
												</td>
											</tr>
											<tr>
												<td>	
													<?php if($nama_kiri != null){ ?>
														
														<p style="font-size: 10pt; text-align: center; font-weight: bold;"><img height="70" width="70" src="data:image/png;base64,{{ DNS2D::getBarcodePNG($url,'QRCODE') }}" alt="barcode" /></p>
														<div style="font-size: 10pt; text-align: center; font-weight: bold;"><p >{{$nama_kiri}}</p></div>
													<?php } ?>
												</td>
												<td>	  
													
														<p style="font-size: 10pt; text-align: center; font-weight: bold;"><img height="70" width="70" src="data:image/png;base64,{{ DNS2D::getBarcodePNG($url,'QRCODE') }}" alt="barcode" /></p>
													<div style="font-size: 10pt; text-align: center; font-weight: bold;"><p >{{$nama_kanan}}</p></div>
												</td>
											</tr>   
											<tr>
												<td colspan="2">
													<div style="text-align:left;padding-left:20px; font-size: 9pt; font-weight:normal;">
													<b>Tembusan</b> / <span class="text-en">Copy To</span> :<br>
												{{ $tembusan_1 }}<br>
												{{ $tembusan_2 }}<br>                   
													
													</div>
												</td>
											</tr>   
										</table>
										<div style="position: fixed;bottom: 0px;width: 100%;">
											<div style="position: relative;width: 100%;">
												<label style="font-size: 7pt;float: right;margin-right: 25px;">{{ $footnote }}</label>
												<br>
												<!-- <hr style="margin-top: -20px;height: 3px;"> -->
												
												<img alt="" src="<?php echo public_path($footer); ?>" style="width: 100%; height: 80px;">											
											</div>
										</div>
							<?php }else{ ?>
								<div style="position: fixed;bottom: 0px;width: 100%;">
									<div style="position: relative;width: 100%;">
										<label style="font-size: 7pt;float: right;margin-right: 25px;">{{ $footnote }}</label>
										<br>
										<!-- <hr style="margin-top: -20px;height: 3px;"> -->
										
											<img alt="" src="<?php echo public_path($footer); ?>" style="width: 100%; height: height: 80px;">	
										
									</div>
								</div>
							<?php } ?>
						</div>
					</div>
				<?php } ?>
			<!-- pendukung 30 -->
			 
				<?php if($jumlah_pendukung > 0){ ?>
				<?php if($jumlah_pendukung > 30){ ?>
					<?php if($jumlah_pendukung <= 45){ ?>
						<div style='page-break-after: never;'>
					<?php }else{ ?>
						<div style='page-break-after: always;'>	
					<?php } ?>
					@if($watermark != 'kosong')
						<img src="<?php echo public_path($watermark); ?>" alt="" style="width:500px;position:absolute;opacity:0.5;display: block;left: 15%;top: 45%;z-index: -2;">
					@endif
					@if($kop_lampiran != 'kosong')
					<img alt="" src="<?php echo public_path($kop_lampiran); ?>" style="width: 100%; height: 150px; margin-right: 70px; background-color: white;">
					@endif
						<div>
							<br>
							<br>

							<table style="width:100%;font-size: 7pt;" width="100%" cellpadding="0" cellspacing="0">
								<tr>
									<td width="20%" class="info-text info-text-right ">Nomor  Seri<br><span class="text-en">Serial Number</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'>{{ $noseri }}</div></td>

									<td width="20%" class="info-text info-text-right">Nomor /<br><span class="text-en">Number</span></td>
									<td width="2%" class="info-text">:</td>
									<?php if($pengajuan->catatan_adendum_2 != null && $pengajuan->catatan_adendum_2 != ''){ ?>
									<td class="info-text ">
										<div style='font-size: 10pt; font-weight: normal;'>
											{{ $lhuno }}
										</div>
										<span class="text-en"><?php echo $pengajuan->catatan_adendum_2; ?></span>
									</td>
								<?php }else{ ?>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>{{ $lhuno }}</div></td>
								<?php } ?>
								</tr>
								<tr>
									<td width="20%" class="info-text info-text-right "><br><span class="text-en"></span></td>
									<td width="2%" class="info-text"></td>
									<td class="info-text"></td>

									<td width="20%" class="info-text info-text-right">Nomor Tanda Terima Contoh /<br><span class="text-en">Received Order  Number</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>{{ $no_berita_acara }}</div></td>
								</tr>
								<tr>
									<td width="20%" class="info-text info-text-right "><br><span class="text-en"></span></td>
									<td width="2%" class="info-text"></td>
									<td class="info-text"></td>

									<td width="20%" class="info-text info-text-right">Halaman/<br><span class="text-en">Page (s)</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>5 dari <?= $total_page ?></div></td>
								</tr>
							</table>


							<div class="margin-left-25 margin-right-25">
								<table style="width:100%;text-align: center;" width="100%" cellpadding="0" cellspacing="0" class="table-content-2">
									<tr>
										<th width="5%">NO</th>			
										<th width="40%">PARAMETER PENDUKUNG / <span class="text-en">Supporting Parameter</span></th>			
										<th width="5%">SATUAN / <span class="text-en">Unit</span></th>
										<th width="15%">PERSYARATAN / BAKU MUTU <span class="text-en">Requirements / Quality Standards</span></th>				
										<th width="15%">HASIL UJI / <span class="text-en">Result</span></th>
										<th width="20%">METODE UJI / <span class="text-en">Method</span></th>
									</tr>
									<?php
										
										if(!empty($pendukung)){
										$i = 31;
										if($jumlah_pendukung > 45){
											$for_loop = 45;
										}else{
											$for_loop = $jumlah_pendukung;
										}
										for ($x=30; $x < $for_loop; $x++) { 
											$kriteria_uji 	= isset($pendukung[$x]->kriteria_uji)? $pendukung[$x]->kriteria_uji : '';
											$akreditasi 	= $pendukung[$x]->akreditasi;
											$subkon 	= $pendukung[$x]->subkon;
											$metode_uji		= isset($pendukung[$x]->metode_uji)? $pendukung[$x]->metode_uji : '';
											$satuan 		= isset($pendukung[$x]->satuan)? $pendukung[$x]->satuan : '';
											$metode_uji 	= isset($pendukung[$x]->metode_uji)? $pendukung[$x]->metode_uji : '';
											$baku_mutu		= isset($pendukung[$x]->bakumutu)? $pendukung[$x]->bakumutu : '';
											$hasil_analisa 	= isset($pendukung[$x]->hasil_analisa)? $pendukung[$x]->hasil_analisa : '';
											$id_sample	= isset($pendukung[$x]->id_sample2)? $pendukung[$x]->id_sample2 : '';
											$standart = isset($pendukung[$x]->standart)? str_replace($search, $replace, $pendukung[$x]->standart) : '';
											$catatan_analis 	= isset($pendukung[$x]->catatan_analis)? $pendukung[$x]->catatan_analis : '';
											$keterangans 	= isset($pendukung[$x]->kriteria_uji)? $pendukung[$x]->kriteria_uji : '';
											$keterangan 	= '';
											$tampung = '';
											$tampung_deui = '';
											$kode_sample	 = DB::table('tbl_uji_sample')->where('id_sample', $id_sample)->first();
											// $param2 = explode('->', $pendukung[$x]->kriteria_uji);
											if($pengajuan->tarif_baru == 'tidak'){
												$param2 = explode('->', $pendukung[$x]->kriteria_uji);
											}else{
		
												$param2 = explode('|', $pendukung[$x]->kriteria_uji);
											}
											$jml = count($param2);

											if($jml == 4){
												$param3 = $param2[3];
											}elseif($jml == 3){
												$param3 = $param2[2];
											}elseif($jml == 2)
											{
												$param3 = $param2[1];	
											}
											else{
												$param3 = $param2[4];
											}

											if($catatan_analis == '' || $catatan_analis == null || $catatan_analis == '-' || $catatan_analis == ','){
												// $tampung = $param; 
												$explode = explode(".",$param3);
												if($explode == null){
													$tampung = $explode[1];
												}else{
													$tampung = $param3;
												}
											}else{
												$tampung = $catatan_analis;
											}

											if($akreditasi  == 1){
												$tampung_deui = $tampung;

												if($subkon  == 1){
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> c)</sup>';
												}else
												{
													$keterangan = str_replace($search, $replace, $tampung_deui);
												}

											}else
											{
												$tampung_deui = $tampung;
												if($subkon  == 1){
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> a)</sup>'.'<sup> c)</sup>';
												}else
												{
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> a)</sup>';
												}
											}

											
											$hasil_analisa2 = str_replace($search, $replace, $hasil_analisa);
											$test = 'Parameter <sup> a)</sup>';
										?>	
											
											<?php if($keterangan != '-'){ ?>
											<tr>
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! $i!!}</div></td>	
												<td><div style='font-size: 7.5pt; font-weight: normal;text-align: left;'><?php echo $keterangan;?></div></td>
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! $satuan!!}</div></td>	
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! nl2br($standart) !!}</div></td>								
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! nl2br($hasil_analisa2) !!}</div></td>
												<td><div style='font-size: 7.5pt; font-weight: normal;text-align: left;'>{!! $metode_uji!!}</div></td>
											</tr>
											<?php }else{} ?>
											<?php
											$i++;
											}
										}
									?>
								</table>
							</div>

							<?php if($jumlah_pendukung <= 45){ ?>
								
										<table style="width:100%;font-size: 7pt;" width="100%" cellpadding="0" cellspacing="0">
											<tr>
												<td colspan="2">
													<br>
													<div style="text-align:justify;padding-left:12px; font-size: 7.5pt; font-weight: normal;width:700px;">
														<b>Keterangan</b> / <span class="text-en">Description</span>  : <br>{{ $kodesample }} : {{ $ket_sample2 }}<br><?php echo $ket_standart; ?><br>
														
														@if($titik != '-')
														@if($titik2 != '-')
														<?php $titik = 'LAT: '.$titik.' LOT: '.$titik2; ?>
													@else
														<?php $titik = $titik; ?>
													@endif
													<br>{{$titik}},&nbsp;
														
														@endif
														
				
														
														@if($cekakre > 0)												
															<sup> a) </sup>Tidak Terakreditasi, &nbsp;
														@endif
														
														
														@if($ceksubkon > 0)												
															<sup> c) </sup>Tersubkon<br>
														@endif
														
														<br><b>Acuan</b> / <span class="text-en">Standard</span> : {{ $acuan }}
														<br>{{ $kl_name_metode }}
														<br>
													</div>
												</td>
											</tr>
											<tr>
												<td>	
													<?php if($jabatan_kiri != null){ ?>
														<div style="text-align: center; font-size: 10pt; font-weight: bold;">SALINAN<br><i>Copy</i><br>{{$jabatan_kiri}}  <br><i>{{$jabatan_inggris_kiri}}<br>{{$singkatan}}  </i></div>
													<?php } ?>
												</td>
												<td>
													<div style="text-align: center; font-size: 10pt; font-weight: bold;">SALINAN<br><i>Copy</i><br>{{$jabatan_kanan}}  <br><i>{{$jabatan_inggris_kanan}}<br>{{$singkatan}}  </i></div>
												</td>
											</tr>
											<tr>
												<td>	
													<?php if($nama_kiri != null){ ?>
														
														<p style="font-size: 10pt; text-align: center; font-weight: bold;"><img height="70" width="70" src="data:image/png;base64,{{ DNS2D::getBarcodePNG($url,'QRCODE') }}" alt="barcode" /></p>
														<div style="font-size: 10pt; text-align: center; font-weight: bold;"><p >{{$nama_kiri}}</p></div>
													<?php } ?>
												</td>
												<td>	  
													
														<p style="font-size: 10pt; text-align: center; font-weight: bold;"><img height="70" width="70" src="data:image/png;base64,{{ DNS2D::getBarcodePNG($url,'QRCODE') }}" alt="barcode" /></p>
													<div style="font-size: 10pt; text-align: center; font-weight: bold;"><p >{{$nama_kanan}}</p></div>
												</td>
											</tr>   
											<tr>
												<td colspan="2">
													<div style="text-align:left;padding-left:20px; font-size: 9pt; font-weight:normal;">
													<b>Tembusan</b> / <span class="text-en">Copy To</span> :<br>
												{{ $tembusan_1 }}<br>
												{{ $tembusan_2 }}<br>                   
													
													</div>
												</td>
											</tr>   
										</table>
										<div style="position: fixed;bottom: 0px;width: 100%;">
											<div style="position: relative;width: 100%;">
												<label style="font-size: 7pt;float: right;margin-right: 25px;">{{ $footnote }}</label>
												<br>
												<!-- <hr style="margin-top: -20px;height: 3px;"> -->
												
												<img alt="" src="<?php echo public_path($footer); ?>" style="width: 100%; height: 80px;">											
											</div>
										</div>
							<?php }else{ ?>
								<div style="position: fixed;bottom: 0px;width: 100%;">
									<div style="position: relative;width: 100%;">
										<label style="font-size: 7pt;float: right;margin-right: 25px;">{{ $footnote }}</label>
										<br>
										<!-- <hr style="margin-top: -20px;height: 3px;"> -->
										
											<img alt="" src="<?php echo public_path($footer); ?>" style="width: 100%; height: height: 80px;">	
										
									</div>
								</div>
							<?php } ?>
						</div>
					</div>
				<?php } ?>
				<?php } ?>
			<!-- end -->

			<!-- normal 45 -->
				<?php if($jumlah_param > 45){ ?>
					<?php if($jumlah_param <= 60 && $jumlah_pendukung == 0){ ?>
						<div style='page-break-after: never;'>
					<?php }else{ ?>
						<div style='page-break-after: always;'>	
					<?php } ?>
					@if($watermark != 'kosong')
						<img src="<?php echo public_path($watermark); ?>" alt="" style="width:500px;position:absolute;opacity:0.5;display: block;left: 15%;top: 45%;z-index: -2;">
					@endif
					@if($kop_lampiran != 'kosong')
					<img alt="" src="<?php echo public_path($kop_lampiran); ?>" style="width: 100%; height: 150px; margin-right: 70px; background-color: white;">
					@endif
						<div>
							<br>
							<br>

							<table style="width:100%;font-size: 7pt;" width="100%" cellpadding="0" cellspacing="0">
								<tr>
									<td width="20%" class="info-text info-text-right ">Nomor  Seri<br><span class="text-en">Serial Number</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'>{{ $noseri }}</div></td>

									<td width="20%" class="info-text info-text-right">Nomor /<br><span class="text-en">Number</span></td>
									<td width="2%" class="info-text">:</td>
									<?php if($pengajuan->catatan_adendum_2 != null && $pengajuan->catatan_adendum_2 != ''){ ?>
									<td class="info-text ">
										<div style='font-size: 10pt; font-weight: normal;'>
											{{ $lhuno }}
										</div>
										<span class="text-en"><?php echo $pengajuan->catatan_adendum_2; ?></span>
									</td>
								<?php }else{ ?>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>{{ $lhuno }}</div></td>
								<?php } ?>
								</tr>
								<tr>
									<td width="20%" class="info-text info-text-right "><br><span class="text-en"></span></td>
									<td width="2%" class="info-text"></td>
									<td class="info-text"></td>

									<td width="20%" class="info-text info-text-right">Nomor Tanda Terima Contoh /<br><span class="text-en">Received Order  Number</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>{{ $no_berita_acara }}</div></td>
								</tr>
								<tr>
									<td width="20%" class="info-text info-text-right "><br><span class="text-en"></span></td>
									<td width="2%" class="info-text"></td>
									<td class="info-text"></td>

									<td width="20%" class="info-text info-text-right">Halaman/<br><span class="text-en">Page (s)</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>5 dari <?= $total_page ?></div></td>
								</tr>
							</table>


							<div class="margin-left-25 margin-right-25">
								<table style="width:100%;text-align: center;" width="100%" cellpadding="0" cellspacing="0" class="table-content-2">
									<tr>
										<th width="5%">NO</th>			
										<th width="40%">PARAMETER UJI / <span class="text-en">Parameter</span></th>			
										<th width="5%">SATUAN / <span class="text-en">Unit</span></th>
										<th width="15%">PERSYARATAN / BAKU MUTU <span class="text-en">Requirements / Quality Standards</span></th>				
										<th width="15%">HASIL UJI / <span class="text-en">Result</span></th>
										<th width="20%">METODE UJI / <span class="text-en">Method</span></th>
									</tr>
									<?php
										
										if(!empty($normal)){
										$i = 46;
										if($jumlah_param > 60){
											$for_loop = 60;
										}else{
											$for_loop = $jumlah_param;
										}
										for ($x=45; $x < $for_loop; $x++) { 
											$kriteria_uji 	= isset($normal[$x]->kriteria_uji)? $normal[$x]->kriteria_uji : '';
											$akreditasi 	= $normal[$x]->akreditasi;
											$subkon 	= $normal[$x]->subkon;
											$metode_uji		= isset($normal[$x]->metode_uji)? $normal[$x]->metode_uji : '';
											$satuan 		= isset($normal[$x]->satuan)? $normal[$x]->satuan : '';
											$metode_uji 	= isset($normal[$x]->metode_uji)? $normal[$x]->metode_uji : '';
											$baku_mutu		= isset($normal[$x]->bakumutu)? $normal[$x]->bakumutu : '';
											$hasil_analisa 	= isset($normal[$x]->hasil_analisa)? $normal[$x]->hasil_analisa : '';
											$id_sample	= isset($normal[$x]->id_sample2)? $normal[$x]->id_sample2 : '';
											$standart = isset($normal[$x]->standart)? str_replace($search, $replace, $normal[$x]->standart) : '';
											$catatan_analis 	= isset($normal[$x]->catatan_analis)? $normal[$x]->catatan_analis : '';
											$keterangans 	= isset($normal[$x]->kriteria_uji)? $normal[$x]->kriteria_uji : '';
											$keterangan 	= '';
											$tampung = '';
											$tampung_deui = '';
											$kode_sample	 = DB::table('tbl_uji_sample')->where('id_sample', $id_sample)->first();
											// $param2 = explode('->', $normal[$x]->kriteria_uji);
											if($pengajuan->tarif_baru == 'tidak'){
												$param2 = explode('->', $normal[$x]->kriteria_uji);
											}else{
		
												$param2 = explode('|', $normal[$x]->kriteria_uji);
											}
											$jml = count($param2);

											if($jml == 4){
												$param3 = $param2[3];
											}elseif($jml == 3){
												$param3 = $param2[2];
											}elseif($jml == 2)
											{
												$param3 = $param2[1];	
											}
											else{
												$param3 = $param2[4];
											}

											if($catatan_analis == '' || $catatan_analis == null || $catatan_analis == '-' || $catatan_analis == ','){
												// $tampung = $param; 
												$explode = explode(".",$param3);
												if($explode == null){
													$tampung = $explode[1];
												}else{
													$tampung = $param3;
												}
											}else{
												$tampung = $catatan_analis;
											}

											if($akreditasi  == 1){
												$tampung_deui = $tampung;

												if($subkon  == 1){
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> c)</sup>';
												}else
												{
													$keterangan = str_replace($search, $replace, $tampung_deui);
												}

											}else
											{
												$tampung_deui = $tampung;
												if($subkon  == 1){
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> a)</sup>'.'<sup> c)</sup>';
												}else
												{
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> a)</sup>';
												}
											}

											
											$hasil_analisa2 = str_replace($search, $replace, $hasil_analisa);
											$test = 'Parameter <sup> a)</sup>';
										?>	
											
											<?php if($keterangan != '-'){ ?>
											<tr>
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! $i!!}</div></td>	
												<td><div style='font-size: 7.5pt; font-weight: normal;text-align: left;'><?php echo $keterangan;?></div></td>
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! $satuan!!}</div></td>	
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! nl2br($standart) !!}</div></td>								
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! nl2br($hasil_analisa2) !!}</div></td>
												<td><div style='font-size: 7.5pt; font-weight: normal;text-align: left;'>{!! $metode_uji!!}</div></td>
											</tr>
											<?php }else{} ?>
											<?php
											$i++;
											}
										}
									?>
								</table>
							</div>

							<?php if($jumlah_param <= 60 && $jumlah_pendukung == 0){ ?>
								
										<table style="width:100%;font-size: 7pt;" width="100%" cellpadding="0" cellspacing="0">
											<tr>
												<td colspan="2">
													<br>
													<div style="text-align:justify;padding-left:12px; font-size: 7.5pt; font-weight: normal;width:700px;">
														<b>Keterangan</b> / <span class="text-en">Description</span>  : <br>{{ $kodesample }} : {{ $ket_sample2 }}<br><?php echo $ket_standart; ?><br>
														
														@if($titik != '-')
														@if($titik2 != '-')
														<?php $titik = 'LAT: '.$titik.' LOT: '.$titik2; ?>
													@else
														<?php $titik = $titik; ?>
													@endif
													<br>{{$titik}},&nbsp;
														
														@endif
														
				
														
														@if($cekakre > 0)												
															<sup> a) </sup>Tidak Terakreditasi, &nbsp;
														@endif
														
														
														@if($ceksubkon > 0)												
															<sup> c) </sup>Tersubkon<br>
														@endif
														
														<br><b>Acuan</b> / <span class="text-en">Standard</span> : {{ $acuan }}
														<br>{{ $kl_name_metode }}
														<br>
													</div>
												</td>
											</tr>
											<tr>
												<td>	
													<?php if($jabatan_kiri != null){ ?>
														<div style="text-align: center; font-size: 10pt; font-weight: bold;">SALINAN<br><i>Copy</i><br>{{$jabatan_kiri}}  <br><i>{{$jabatan_inggris_kiri}}<br>{{$singkatan}}  </i></div>
													<?php } ?>
												</td>
												<td>
													<div style="text-align: center; font-size: 10pt; font-weight: bold;">SALINAN<br><i>Copy</i><br>{{$jabatan_kanan}}  <br><i>{{$jabatan_inggris_kanan}}<br>{{$singkatan}}  </i></div>
												</td>
											</tr>
											<tr>
												<td>	
													<?php if($nama_kiri != null){ ?>
														
														<p style="font-size: 10pt; text-align: center; font-weight: bold;"><img height="70" width="70" src="data:image/png;base64,{{ DNS2D::getBarcodePNG($url,'QRCODE') }}" alt="barcode" /></p>
														<div style="font-size: 10pt; text-align: center; font-weight: bold;"><p >{{$nama_kiri}}</p></div>
													<?php } ?>
												</td>
												<td>	  
													
														<p style="font-size: 10pt; text-align: center; font-weight: bold;"><img height="70" width="70" src="data:image/png;base64,{{ DNS2D::getBarcodePNG($url,'QRCODE') }}" alt="barcode" /></p>
													<div style="font-size: 10pt; text-align: center; font-weight: bold;"><p >{{$nama_kanan}}</p></div>
												</td>
											</tr>   
											<tr>
												<td colspan="2">
													<div style="text-align:left;padding-left:20px; font-size: 9pt; font-weight:normal;">
													<b>Tembusan</b> / <span class="text-en">Copy To</span> :<br>
												{{ $tembusan_1 }}<br>
												{{ $tembusan_2 }}<br>                   
													
													</div>
												</td>
											</tr>   
										</table>
										<div style="position: fixed;bottom: 0px;width: 100%;">
											<div style="position: relative;width: 100%;">
												<label style="font-size: 7pt;float: right;margin-right: 25px;">{{ $footnote }}</label>
												<br>
												<!-- <hr style="margin-top: -20px;height: 3px;"> -->
												
												<img alt="" src="<?php echo public_path($footer); ?>" style="width: 100%; height: 80px;">											
											</div>
										</div>
							<?php }else{ ?>
								<div style="position: fixed;bottom: 0px;width: 100%;">
									<div style="position: relative;width: 100%;">
										<label style="font-size: 7pt;float: right;margin-right: 25px;">{{ $footnote }}</label>
										<br>
										<!-- <hr style="margin-top: -20px;height: 3px;"> -->
										
											<img alt="" src="<?php echo public_path($footer); ?>" style="width: 100%; height: height: 80px;">	
										
									</div>
								</div>
							<?php } ?>
						</div>
					</div>
				<?php } ?>
			<!-- pendukung 45 -->
			 
				<?php if($jumlah_pendukung > 0){ ?>
				<?php if($jumlah_pendukung > 45){ ?>
					<?php if($jumlah_pendukung <= 60){ ?>
						<div style='page-break-after: never;'>
					<?php }else{ ?>
						<div style='page-break-after: always;'>	
					<?php } ?>
					@if($watermark != 'kosong')
						<img src="<?php echo public_path($watermark); ?>" alt="" style="width:500px;position:absolute;opacity:0.5;display: block;left: 15%;top: 45%;z-index: -2;">
					@endif
					@if($kop_lampiran != 'kosong')
					<img alt="" src="<?php echo public_path($kop_lampiran); ?>" style="width: 100%; height: 150px; margin-right: 70px; background-color: white;">
					@endif
						<div>
							<br>
							<br>

							<table style="width:100%;font-size: 7pt;" width="100%" cellpadding="0" cellspacing="0">
								<tr>
									<td width="20%" class="info-text info-text-right ">Nomor  Seri<br><span class="text-en">Serial Number</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'>{{ $noseri }}</div></td>

									<td width="20%" class="info-text info-text-right">Nomor /<br><span class="text-en">Number</span></td>
									<td width="2%" class="info-text">:</td>
									<?php if($pengajuan->catatan_adendum_2 != null && $pengajuan->catatan_adendum_2 != ''){ ?>
									<td class="info-text ">
										<div style='font-size: 10pt; font-weight: normal;'>
											{{ $lhuno }}
										</div>
										<span class="text-en"><?php echo $pengajuan->catatan_adendum_2; ?></span>
									</td>
								<?php }else{ ?>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>{{ $lhuno }}</div></td>
								<?php } ?>
								</tr>
								<tr>
									<td width="20%" class="info-text info-text-right "><br><span class="text-en"></span></td>
									<td width="2%" class="info-text"></td>
									<td class="info-text"></td>

									<td width="20%" class="info-text info-text-right">Nomor Tanda Terima Contoh /<br><span class="text-en">Received Order  Number</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>{{ $no_berita_acara }}</div></td>
								</tr>
								<tr>
									<td width="20%" class="info-text info-text-right "><br><span class="text-en"></span></td>
									<td width="2%" class="info-text"></td>
									<td class="info-text"></td>

									<td width="20%" class="info-text info-text-right">Halaman/<br><span class="text-en">Page (s)</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>6 dari <?= $total_pendukung ?></div></td>
								</tr>
							</table>


							<div class="margin-left-25 margin-right-25">
								<table style="width:100%;text-align: center;" width="100%" cellpadding="0" cellspacing="0" class="table-content-2">
									<tr>
										<th width="5%">NO</th>			
										<th width="40%">PARAMETER PENDUKUNG / <span class="text-en">Supporting Parameter</span></th>			
										<th width="5%">SATUAN / <span class="text-en">Unit</span></th>
										<th width="15%">PERSYARATAN / BAKU MUTU <span class="text-en">Requirements / Quality Standards</span></th>				
										<th width="15%">HASIL UJI / <span class="text-en">Result</span></th>
										<th width="20%">METODE UJI / <span class="text-en">Method</span></th>
									</tr>
									<?php
										
										if(!empty($pendukung)){
										$i = 46;
										if($jumlah_pendukung > 60){
											$for_loop = 60;
										}else{
											$for_loop = $jumlah_pendukung;
										}
										for ($x=45; $x < $for_loop; $x++) { 
											$kriteria_uji 	= isset($pendukung[$x]->kriteria_uji)? $pendukung[$x]->kriteria_uji : '';
											$akreditasi 	= $pendukung[$x]->akreditasi;
											$subkon 	= $pendukung[$x]->subkon;
											$metode_uji		= isset($pendukung[$x]->metode_uji)? $pendukung[$x]->metode_uji : '';
											$satuan 		= isset($pendukung[$x]->satuan)? $pendukung[$x]->satuan : '';
											$metode_uji 	= isset($pendukung[$x]->metode_uji)? $pendukung[$x]->metode_uji : '';
											$baku_mutu		= isset($pendukung[$x]->bakumutu)? $pendukung[$x]->bakumutu : '';
											$hasil_analisa 	= isset($pendukung[$x]->hasil_analisa)? $pendukung[$x]->hasil_analisa : '';
											$id_sample	= isset($pendukung[$x]->id_sample2)? $pendukung[$x]->id_sample2 : '';
											$standart = isset($pendukung[$x]->standart)? str_replace($search, $replace, $pendukung[$x]->standart) : '';
											$catatan_analis 	= isset($pendukung[$x]->catatan_analis)? $pendukung[$x]->catatan_analis : '';
											$keterangans 	= isset($pendukung[$x]->kriteria_uji)? $pendukung[$x]->kriteria_uji : '';
											$keterangan 	= '';
											$tampung = '';
											$tampung_deui = '';
											$kode_sample	 = DB::table('tbl_uji_sample')->where('id_sample', $id_sample)->first();
											// $param2 = explode('->', $pendukung[$x]->kriteria_uji);
											if($pengajuan->tarif_baru == 'tidak'){
												$param2 = explode('->', $pendukung[$x]->kriteria_uji);
											}else{
		
												$param2 = explode('|', $pendukung[$x]->kriteria_uji);
											}
											$jml = count($param2);

											if($jml == 4){
												$param3 = $param2[3];
											}elseif($jml == 3){
												$param3 = $param2[2];
											}elseif($jml == 2)
											{
												$param3 = $param2[1];	
											}
											else{
												$param3 = $param2[4];
											}

											if($catatan_analis == '' || $catatan_analis == null || $catatan_analis == '-' || $catatan_analis == ','){
												// $tampung = $param; 
												$explode = explode(".",$param3);
												if($explode == null){
													$tampung = $explode[1];
												}else{
													$tampung = $param3;
												}
											}else{
												$tampung = $catatan_analis;
											}

											if($akreditasi  == 1){
												$tampung_deui = $tampung;

												if($subkon  == 1){
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> c)</sup>';
												}else
												{
													$keterangan = str_replace($search, $replace, $tampung_deui);
												}

											}else
											{
												$tampung_deui = $tampung;
												if($subkon  == 1){
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> a)</sup>'.'<sup> c)</sup>';
												}else
												{
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> a)</sup>';
												}
											}

											
											$hasil_analisa2 = str_replace($search, $replace, $hasil_analisa);
											$test = 'Parameter <sup> a)</sup>';
										?>	
											
											<?php if($keterangan != '-'){ ?>
											<tr>
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! $i!!}</div></td>	
												<td><div style='font-size: 7.5pt; font-weight: normal;text-align: left;'><?php echo $keterangan;?></div></td>
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! $satuan!!}</div></td>	
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! nl2br($standart) !!}</div></td>								
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! nl2br($hasil_analisa2) !!}</div></td>
												<td><div style='font-size: 7.5pt; font-weight: normal;text-align: left;'>{!! $metode_uji!!}</div></td>
											</tr>
											<?php }else{} ?>
											<?php
											$i++;
											}
										}
									?>
								</table>
							</div>

							<?php if($jumlah_pendukung <= 60){ ?>
								
										<table style="width:100%;font-size: 7pt;" width="100%" cellpadding="0" cellspacing="0">
											<tr>
												<td colspan="2">
													<br>
													<div style="text-align:justify;padding-left:12px; font-size: 7.5pt; font-weight: normal;width:700px;">
														<b>Keterangan</b> / <span class="text-en">Description</span>  : <br>{{ $kodesample }} : {{ $ket_sample2 }}<br><?php echo $ket_standart; ?><br>
														
														@if($titik != '-')
														@if($titik2 != '-')
														<?php $titik = 'LAT: '.$titik.' LOT: '.$titik2; ?>
													@else
														<?php $titik = $titik; ?>
													@endif
													<br>{{$titik}},&nbsp;
														
														@endif
														
				
														
														@if($cekakre > 0)												
															<sup> a) </sup>Tidak Terakreditasi, &nbsp;
														@endif
														
														
														@if($ceksubkon > 0)												
															<sup> c) </sup>Tersubkon<br>
														@endif
														
														<br><b>Acuan</b> / <span class="text-en">Standard</span> : {{ $acuan }}
														<br>{{ $kl_name_metode }}
														<br>
													</div>
												</td>
											</tr>
											<tr>
												<td>	
													<?php if($jabatan_kiri != null){ ?>
														<div style="text-align: center; font-size: 10pt; font-weight: bold;">SALINAN<br><i>Copy</i><br>{{$jabatan_kiri}}  <br><i>{{$jabatan_inggris_kiri}}<br>{{$singkatan}}  </i></div>
													<?php } ?>
												</td>
												<td>
													<div style="text-align: center; font-size: 10pt; font-weight: bold;">SALINAN<br><i>Copy</i><br>{{$jabatan_kanan}}  <br><i>{{$jabatan_inggris_kanan}}<br>{{$singkatan}}  </i></div>
												</td>
											</tr>
											<tr>
												<td>	
													<?php if($nama_kiri != null){ ?>
														
														<p style="font-size: 10pt; text-align: center; font-weight: bold;"><img height="70" width="70" src="data:image/png;base64,{{ DNS2D::getBarcodePNG($url,'QRCODE') }}" alt="barcode" /></p>
														<div style="font-size: 10pt; text-align: center; font-weight: bold;"><p >{{$nama_kiri}}</p></div>
													<?php } ?>
												</td>
												<td>	  
													
														<p style="font-size: 10pt; text-align: center; font-weight: bold;"><img height="70" width="70" src="data:image/png;base64,{{ DNS2D::getBarcodePNG($url,'QRCODE') }}" alt="barcode" /></p>
													<div style="font-size: 10pt; text-align: center; font-weight: bold;"><p >{{$nama_kanan}}</p></div>
												</td>
											</tr>   
											<tr>
												<td colspan="2">
													<div style="text-align:left;padding-left:20px; font-size: 9pt; font-weight:normal;">
													<b>Tembusan</b> / <span class="text-en">Copy To</span> :<br>
												{{ $tembusan_1 }}<br>
												{{ $tembusan_2 }}<br>                   
													
													</div>
												</td>
											</tr>   
										</table>
										<div style="position: fixed;bottom: 0px;width: 100%;">
											<div style="position: relative;width: 100%;">
												<label style="font-size: 7pt;float: right;margin-right: 25px;">{{ $footnote }}</label>
												<br>
												<!-- <hr style="margin-top: -20px;height: 3px;"> -->
												
												<img alt="" src="<?php echo public_path($footer); ?>" style="width: 100%; height: 80px;">											
											</div>
										</div>
							<?php }else{ ?>
								<div style="position: fixed;bottom: 0px;width: 100%;">
									<div style="position: relative;width: 100%;">
										<label style="font-size: 7pt;float: right;margin-right: 25px;">{{ $footnote }}</label>
										<br>
										<!-- <hr style="margin-top: -20px;height: 3px;"> -->
										
											<img alt="" src="<?php echo public_path($footer); ?>" style="width: 100%; height: height: 80px;">	
										
									</div>
								</div>
							<?php } ?>
						</div>
					</div>
				<?php } ?>
				<?php } ?>
			<!-- end -->

			<!-- normal 60 -->
				<?php if($jumlah_param > 60){ ?>
					<?php if($jumlah_param <= 75 && $jumlah_pendukung == 0){ ?>
						<div style='page-break-after: never;'>
					<?php }else{ ?>
						<div style='page-break-after: always;'>	
					<?php } ?>
					@if($watermark != 'kosong')
						<img src="<?php echo public_path($watermark); ?>" alt="" style="width:500px;position:absolute;opacity:0.5;display: block;left: 15%;top: 45%;z-index: -2;">
					@endif
					@if($kop_lampiran != 'kosong')
					<img alt="" src="<?php echo public_path($kop_lampiran); ?>" style="width: 100%; height: 150px; margin-right: 70px; background-color: white;">
					@endif
						<div>
							<br>
							<br>

							<table style="width:100%;font-size: 7pt;" width="100%" cellpadding="0" cellspacing="0">
								<tr>
									<td width="20%" class="info-text info-text-right ">Nomor  Seri<br><span class="text-en">Serial Number</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'>{{ $noseri }}</div></td>

									<td width="20%" class="info-text info-text-right">Nomor /<br><span class="text-en">Number</span></td>
									<td width="2%" class="info-text">:</td>
									<?php if($pengajuan->catatan_adendum_2 != null && $pengajuan->catatan_adendum_2 != ''){ ?>
									<td class="info-text ">
										<div style='font-size: 10pt; font-weight: normal;'>
											{{ $lhuno }}
										</div>
										<span class="text-en"><?php echo $pengajuan->catatan_adendum_2; ?></span>
									</td>
								<?php }else{ ?>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>{{ $lhuno }}</div></td>
								<?php } ?>
								</tr>
								<tr>
									<td width="20%" class="info-text info-text-right "><br><span class="text-en"></span></td>
									<td width="2%" class="info-text"></td>
									<td class="info-text"></td>

									<td width="20%" class="info-text info-text-right">Nomor Tanda Terima Contoh /<br><span class="text-en">Received Order  Number</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>{{ $no_berita_acara }}</div></td>
								</tr>
								<tr>
									<td width="20%" class="info-text info-text-right "><br><span class="text-en"></span></td>
									<td width="2%" class="info-text"></td>
									<td class="info-text"></td>

									<td width="20%" class="info-text info-text-right">Halaman/<br><span class="text-en">Page (s)</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>6 dari <?= $total_page ?></div></td>
								</tr>
							</table>


							<div class="margin-left-25 margin-right-25">
								<table style="width:100%;text-align: center;" width="100%" cellpadding="0" cellspacing="0" class="table-content-2">
									<tr>
										<th width="5%">NO</th>			
										<th width="40%">PARAMETER UJI / <span class="text-en">Parameter</span></th>			
										<th width="5%">SATUAN / <span class="text-en">Unit</span></th>
										<th width="15%">PERSYARATAN / BAKU MUTU <span class="text-en">Requirements / Quality Standards</span></th>				
										<th width="15%">HASIL UJI / <span class="text-en">Result</span></th>
										<th width="20%">METODE UJI / <span class="text-en">Method</span></th>
									</tr>
									<?php
										
										if(!empty($normal)){
										$i = 61;
										if($jumlah_param > 75){
											$for_loop = 75;
										}else{
											$for_loop = $jumlah_param;
										}
										for ($x=60; $x < $for_loop; $x++) { 
											$kriteria_uji 	= isset($normal[$x]->kriteria_uji)? $normal[$x]->kriteria_uji : '';
											$akreditasi 	= $normal[$x]->akreditasi;
											$subkon 	= $normal[$x]->subkon;
											$metode_uji		= isset($normal[$x]->metode_uji)? $normal[$x]->metode_uji : '';
											$satuan 		= isset($normal[$x]->satuan)? $normal[$x]->satuan : '';
											$metode_uji 	= isset($normal[$x]->metode_uji)? $normal[$x]->metode_uji : '';
											$baku_mutu		= isset($normal[$x]->bakumutu)? $normal[$x]->bakumutu : '';
											$hasil_analisa 	= isset($normal[$x]->hasil_analisa)? $normal[$x]->hasil_analisa : '';
											$id_sample	= isset($normal[$x]->id_sample2)? $normal[$x]->id_sample2 : '';
											$standart = isset($normal[$x]->standart)? str_replace($search, $replace, $normal[$x]->standart) : '';
											$catatan_analis 	= isset($normal[$x]->catatan_analis)? $normal[$x]->catatan_analis : '';
											$keterangans 	= isset($normal[$x]->kriteria_uji)? $normal[$x]->kriteria_uji : '';
											$keterangan 	= '';
											$tampung = '';
											$tampung_deui = '';
											$kode_sample	 = DB::table('tbl_uji_sample')->where('id_sample', $id_sample)->first();
											// $param2 = explode('->', $normal[$x]->kriteria_uji);
											if($pengajuan->tarif_baru == 'tidak'){
												$param2 = explode('->', $normal[$x]->kriteria_uji);
											}else{
		
												$param2 = explode('|', $normal[$x]->kriteria_uji);
											}
											$jml = count($param2);

											if($jml == 4){
												$param3 = $param2[3];
											}elseif($jml == 3){
												$param3 = $param2[2];
											}elseif($jml == 2)
											{
												$param3 = $param2[1];	
											}
											else{
												$param3 = $param2[4];
											}

											if($catatan_analis == '' || $catatan_analis == null || $catatan_analis == '-' || $catatan_analis == ','){
												// $tampung = $param; 
												$explode = explode(".",$param3);
												if($explode == null){
													$tampung = $explode[1];
												}else{
													$tampung = $param3;
												}
											}else{
												$tampung = $catatan_analis;
											}

											if($akreditasi  == 1){
												$tampung_deui = $tampung;

												if($subkon  == 1){
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> c)</sup>';
												}else
												{
													$keterangan = str_replace($search, $replace, $tampung_deui);
												}

											}else
											{
												$tampung_deui = $tampung;
												if($subkon  == 1){
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> a)</sup>'.'<sup> c)</sup>';
												}else
												{
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> a)</sup>';
												}
											}

											
											$hasil_analisa2 = str_replace($search, $replace, $hasil_analisa);
											$test = 'Parameter <sup> a)</sup>';
										?>	
											
											<?php if($keterangan != '-'){ ?>
											<tr>
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! $i!!}</div></td>	
												<td><div style='font-size: 7.5pt; font-weight: normal;text-align: left;'><?php echo $keterangan;?></div></td>
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! $satuan!!}</div></td>	
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! nl2br($standart) !!}</div></td>								
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! nl2br($hasil_analisa2) !!}</div></td>
												<td><div style='font-size: 7.5pt; font-weight: normal;text-align: left;'>{!! $metode_uji!!}</div></td>
											</tr>
											<?php }else{} ?>
											<?php
											$i++;
											}
										}
									?>
								</table>
							</div>

							<?php if($jumlah_param <= 75 && $jumlah_pendukung == 0){ ?>
								
										<table style="width:100%;font-size: 7pt;" width="100%" cellpadding="0" cellspacing="0">
											<tr>
												<td colspan="2">
													<br>
													<div style="text-align:justify;padding-left:12px; font-size: 7.5pt; font-weight: normal;width:700px;">
														<b>Keterangan</b> / <span class="text-en">Description</span>  : <br>{{ $kodesample }} : {{ $ket_sample2 }}<br><?php echo $ket_standart; ?><br>
														
														@if($titik != '-')
														@if($titik2 != '-')
														<?php $titik = 'LAT: '.$titik.' LOT: '.$titik2; ?>
													@else
														<?php $titik = $titik; ?>
													@endif
													<br>{{$titik}},&nbsp;
														
														@endif
														
				
														
														@if($cekakre > 0)												
															<sup> a) </sup>Tidak Terakreditasi, &nbsp;
														@endif
														
														
														@if($ceksubkon > 0)												
															<sup> c) </sup>Tersubkon<br>
														@endif
														
														<br><b>Acuan</b> / <span class="text-en">Standard</span> : {{ $acuan }}
														<br>{{ $kl_name_metode }}
														<br>
													</div>
												</td>
											</tr>
											<tr>
												<td>	
													<?php if($jabatan_kiri != null){ ?>
														<div style="text-align: center; font-size: 10pt; font-weight: bold;">SALINAN<br><i>Copy</i><br>{{$jabatan_kiri}}  <br><i>{{$jabatan_inggris_kiri}}<br>{{$singkatan}}  </i></div>
													<?php } ?>
												</td>
												<td>
													<div style="text-align: center; font-size: 10pt; font-weight: bold;">SALINAN<br><i>Copy</i><br>{{$jabatan_kanan}}  <br><i>{{$jabatan_inggris_kanan}}<br>{{$singkatan}}  </i></div>
												</td>
											</tr>
											<tr>
												<td>	
													<?php if($nama_kiri != null){ ?>
														
														<p style="font-size: 10pt; text-align: center; font-weight: bold;"><img height="70" width="70" src="data:image/png;base64,{{ DNS2D::getBarcodePNG($url,'QRCODE') }}" alt="barcode" /></p>
														<div style="font-size: 10pt; text-align: center; font-weight: bold;"><p >{{$nama_kiri}}</p></div>
													<?php } ?>
												</td>
												<td>	  
													
														<p style="font-size: 10pt; text-align: center; font-weight: bold;"><img height="70" width="70" src="data:image/png;base64,{{ DNS2D::getBarcodePNG($url,'QRCODE') }}" alt="barcode" /></p>
													<div style="font-size: 10pt; text-align: center; font-weight: bold;"><p >{{$nama_kanan}}</p></div>
												</td>
											</tr>   
											<tr>
												<td colspan="2">
													<div style="text-align:left;padding-left:20px; font-size: 9pt; font-weight:normal;">
													<b>Tembusan</b> / <span class="text-en">Copy To</span> :<br>
												{{ $tembusan_1 }}<br>
												{{ $tembusan_2 }}<br>                   
													
													</div>
												</td>
											</tr>   
										</table>
										<div style="position: fixed;bottom: 0px;width: 100%;">
											<div style="position: relative;width: 100%;">
												<label style="font-size: 7pt;float: right;margin-right: 25px;">{{ $footnote }}</label>
												<br>
												<!-- <hr style="margin-top: -20px;height: 3px;"> -->
												
												<img alt="" src="<?php echo public_path($footer); ?>" style="width: 100%; height: 80px;">											
											</div>
										</div>
							<?php }else{ ?>
								<div style="position: fixed;bottom: 0px;width: 100%;">
									<div style="position: relative;width: 100%;">
										<label style="font-size: 7pt;float: right;margin-right: 25px;">{{ $footnote }}</label>
										<br>
										<!-- <hr style="margin-top: -20px;height: 3px;"> -->
										
											<img alt="" src="<?php echo public_path($footer); ?>" style="width: 100%; height: height: 80px;">	
										
									</div>
								</div>
							<?php } ?>
						</div>
					</div>
				<?php } ?>
			<!-- pendukung 60 -->
			 
				<?php if($jumlah_pendukung > 0){ ?>
				<?php if($jumlah_pendukung > 60){ ?>
					<?php if($jumlah_pendukung <= 75){ ?>
						<div style='page-break-after: never;'>
					<?php }else{ ?>
						<div style='page-break-after: always;'>	
					<?php } ?>
					@if($watermark != 'kosong')
						<img src="<?php echo public_path($watermark); ?>" alt="" style="width:500px;position:absolute;opacity:0.5;display: block;left: 15%;top: 45%;z-index: -2;">
					@endif
					@if($kop_lampiran != 'kosong')
					<img alt="" src="<?php echo public_path($kop_lampiran); ?>" style="width: 100%; height: 150px; margin-right: 70px; background-color: white;">
					@endif
						<div>
							<br>
							<br>

							<table style="width:100%;font-size: 7pt;" width="100%" cellpadding="0" cellspacing="0">
								<tr>
									<td width="20%" class="info-text info-text-right ">Nomor  Seri<br><span class="text-en">Serial Number</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'>{{ $noseri }}</div></td>

									<td width="20%" class="info-text info-text-right">Nomor /<br><span class="text-en">Number</span></td>
									<td width="2%" class="info-text">:</td>
									<?php if($pengajuan->catatan_adendum_2 != null && $pengajuan->catatan_adendum_2 != ''){ ?>
									<td class="info-text ">
										<div style='font-size: 10pt; font-weight: normal;'>
											{{ $lhuno }}
										</div>
										<span class="text-en"><?php echo $pengajuan->catatan_adendum_2; ?></span>
									</td>
								<?php }else{ ?>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>{{ $lhuno }}</div></td>
								<?php } ?>
								</tr>
								<tr>
									<td width="20%" class="info-text info-text-right "><br><span class="text-en"></span></td>
									<td width="2%" class="info-text"></td>
									<td class="info-text"></td>

									<td width="20%" class="info-text info-text-right">Nomor Tanda Terima Contoh /<br><span class="text-en">Received Order  Number</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>{{ $no_berita_acara }}</div></td>
								</tr>
								<tr>
									<td width="20%" class="info-text info-text-right "><br><span class="text-en"></span></td>
									<td width="2%" class="info-text"></td>
									<td class="info-text"></td>

									<td width="20%" class="info-text info-text-right">Halaman/<br><span class="text-en">Page (s)</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>7 dari <?= $total_page ?></div></td>
								</tr>
							</table>


							<div class="margin-left-25 margin-right-25">
								<table style="width:100%;text-align: center;" width="100%" cellpadding="0" cellspacing="0" class="table-content-2">
									<tr>
										<th width="5%">NO</th>			
										<th width="40%">PARAMETER PENDUKUNG / <span class="text-en">Supporting Parameter</span></th>			
										<th width="5%">SATUAN / <span class="text-en">Unit</span></th>
										<th width="15%">PERSYARATAN / BAKU MUTU <span class="text-en">Requirements / Quality Standards</span></th>				
										<th width="15%">HASIL UJI / <span class="text-en">Result</span></th>
										<th width="20%">METODE UJI / <span class="text-en">Method</span></th>
									</tr>
									<?php
										
										if(!empty($pendukung)){
										$i = 61;
										if($jumlah_pendukung > 75){
											$for_loop = 75;
										}else{
											$for_loop = $jumlah_pendukung;
										}
										for ($x=60; $x < $for_loop; $x++) { 
											$kriteria_uji 	= isset($pendukung[$x]->kriteria_uji)? $pendukung[$x]->kriteria_uji : '';
											$akreditasi 	= $pendukung[$x]->akreditasi;
											$subkon 	= $pendukung[$x]->subkon;
											$metode_uji		= isset($pendukung[$x]->metode_uji)? $pendukung[$x]->metode_uji : '';
											$satuan 		= isset($pendukung[$x]->satuan)? $pendukung[$x]->satuan : '';
											$metode_uji 	= isset($pendukung[$x]->metode_uji)? $pendukung[$x]->metode_uji : '';
											$baku_mutu		= isset($pendukung[$x]->bakumutu)? $pendukung[$x]->bakumutu : '';
											$hasil_analisa 	= isset($pendukung[$x]->hasil_analisa)? $pendukung[$x]->hasil_analisa : '';
											$id_sample	= isset($pendukung[$x]->id_sample2)? $pendukung[$x]->id_sample2 : '';
											$standart = isset($pendukung[$x]->standart)? str_replace($search, $replace, $pendukung[$x]->standart) : '';
											$catatan_analis 	= isset($pendukung[$x]->catatan_analis)? $pendukung[$x]->catatan_analis : '';
											$keterangans 	= isset($pendukung[$x]->kriteria_uji)? $pendukung[$x]->kriteria_uji : '';
											$keterangan 	= '';
											$tampung = '';
											$tampung_deui = '';
											$kode_sample	 = DB::table('tbl_uji_sample')->where('id_sample', $id_sample)->first();
											// $param2 = explode('->', $pendukung[$x]->kriteria_uji);
											if($pengajuan->tarif_baru == 'tidak'){
												$param2 = explode('->', $pendukung[$x]->kriteria_uji);
											}else{
		
												$param2 = explode('|', $pendukung[$x]->kriteria_uji);
											}
											$jml = count($param2);

											if($jml == 4){
												$param3 = $param2[3];
											}elseif($jml == 3){
												$param3 = $param2[2];
											}elseif($jml == 2)
											{
												$param3 = $param2[1];	
											}
											else{
												$param3 = $param2[4];
											}

											if($catatan_analis == '' || $catatan_analis == null || $catatan_analis == '-' || $catatan_analis == ','){
												// $tampung = $param; 
												$explode = explode(".",$param3);
												if($explode == null){
													$tampung = $explode[1];
												}else{
													$tampung = $param3;
												}
											}else{
												$tampung = $catatan_analis;
											}

											if($akreditasi  == 1){
												$tampung_deui = $tampung;

												if($subkon  == 1){
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> c)</sup>';
												}else
												{
													$keterangan = str_replace($search, $replace, $tampung_deui);
												}

											}else
											{
												$tampung_deui = $tampung;
												if($subkon  == 1){
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> a)</sup>'.'<sup> c)</sup>';
												}else
												{
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> a)</sup>';
												}
											}

											
											$hasil_analisa2 = str_replace($search, $replace, $hasil_analisa);
											$test = 'Parameter <sup> a)</sup>';
										?>	
											
											<?php if($keterangan != '-'){ ?>
											<tr>
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! $i!!}</div></td>	
												<td><div style='font-size: 7.5pt; font-weight: normal;text-align: left;'><?php echo $keterangan;?></div></td>
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! $satuan!!}</div></td>	
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! nl2br($standart) !!}</div></td>								
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! nl2br($hasil_analisa2) !!}</div></td>
												<td><div style='font-size: 7.5pt; font-weight: normal;text-align: left;'>{!! $metode_uji!!}</div></td>
											</tr>
											<?php }else{} ?>
											<?php
											$i++;
											}
										}
									?>
								</table>
							</div>

							<?php if($jumlah_pendukung <= 75){ ?>
								
										<table style="width:100%;font-size: 7pt;" width="100%" cellpadding="0" cellspacing="0">
											<tr>
												<td colspan="2">
													<br>
													<div style="text-align:justify;padding-left:12px; font-size: 7.5pt; font-weight: normal;width:700px;">
														<b>Keterangan</b> / <span class="text-en">Description</span>  : <br>{{ $kodesample }} : {{ $ket_sample2 }}<br><?php echo $ket_standart; ?><br>
														
														@if($titik != '-')
														@if($titik2 != '-')
														<?php $titik = 'LAT: '.$titik.' LOT: '.$titik2; ?>
													@else
														<?php $titik = $titik; ?>
													@endif
													<br>{{$titik}},&nbsp;
														
														@endif
														
				
														
														@if($cekakre > 0)												
															<sup> a) </sup>Tidak Terakreditasi, &nbsp;
														@endif
														
														
														@if($ceksubkon > 0)												
															<sup> c) </sup>Tersubkon<br>
														@endif
														
														<br><b>Acuan</b> / <span class="text-en">Standard</span> : {{ $acuan }}
														<br>{{ $kl_name_metode }}
														<br>
													</div>
												</td>
											</tr>
											<tr>
												<td>	
													<?php if($jabatan_kiri != null){ ?>
														<div style="text-align: center; font-size: 10pt; font-weight: bold;">SALINAN<br><i>Copy</i><br>{{$jabatan_kiri}}  <br><i>{{$jabatan_inggris_kiri}}<br>{{$singkatan}}  </i></div>
													<?php } ?>
												</td>
												<td>
													<div style="text-align: center; font-size: 10pt; font-weight: bold;">SALINAN<br><i>Copy</i><br>{{$jabatan_kanan}}  <br><i>{{$jabatan_inggris_kanan}}<br>{{$singkatan}}  </i></div>
												</td>
											</tr>
											<tr>
												<td>	
													<?php if($nama_kiri != null){ ?>
														
														<p style="font-size: 10pt; text-align: center; font-weight: bold;"><img height="70" width="70" src="data:image/png;base64,{{ DNS2D::getBarcodePNG($url,'QRCODE') }}" alt="barcode" /></p>
														<div style="font-size: 10pt; text-align: center; font-weight: bold;"><p >{{$nama_kiri}}</p></div>
													<?php } ?>
												</td>
												<td>	  
													
														<p style="font-size: 10pt; text-align: center; font-weight: bold;"><img height="70" width="70" src="data:image/png;base64,{{ DNS2D::getBarcodePNG($url,'QRCODE') }}" alt="barcode" /></p>
													<div style="font-size: 10pt; text-align: center; font-weight: bold;"><p >{{$nama_kanan}}</p></div>
												</td>
											</tr>   
											<tr>
												<td colspan="2">
													<div style="text-align:left;padding-left:20px; font-size: 9pt; font-weight:normal;">
													<b>Tembusan</b> / <span class="text-en">Copy To</span> :<br>
												{{ $tembusan_1 }}<br>
												{{ $tembusan_2 }}<br>                   
													
													</div>
												</td>
											</tr>   
										</table>
										<div style="position: fixed;bottom: 0px;width: 100%;">
											<div style="position: relative;width: 100%;">
												<label style="font-size: 7pt;float: right;margin-right: 25px;">{{ $footnote }}</label>
												<br>
												<!-- <hr style="margin-top: -20px;height: 3px;"> -->
												
												<img alt="" src="<?php echo public_path($footer); ?>" style="width: 100%; height: 80px;">											
											</div>
										</div>
							<?php }else{ ?>
								<div style="position: fixed;bottom: 0px;width: 100%;">
									<div style="position: relative;width: 100%;">
										<label style="font-size: 7pt;float: right;margin-right: 25px;">{{ $footnote }}</label>
										<br>
										<!-- <hr style="margin-top: -20px;height: 3px;"> -->
										
											<img alt="" src="<?php echo public_path($footer); ?>" style="width: 100%; height: height: 80px;">	
										
									</div>
								</div>
							<?php } ?>
						</div>
					</div>
				<?php } ?>
				<?php } ?>
			<!-- end -->

			<!-- normal 75 -->
				<?php if($jumlah_param > 75){ ?>
					<?php if($jumlah_param <= 90 && $jumlah_pendukung == 0){ ?>
						<div style='page-break-after: never;'>
					<?php }else{ ?>
						<div style='page-break-after: always;'>	
					<?php } ?>
					@if($watermark != 'kosong')
						<img src="<?php echo public_path($watermark); ?>" alt="" style="width:500px;position:absolute;opacity:0.5;display: block;left: 15%;top: 45%;z-index: -2;">
					@endif
					@if($kop_lampiran != 'kosong')
					<img alt="" src="<?php echo public_path($kop_lampiran); ?>" style="width: 100%; height: 150px; margin-right: 70px; background-color: white;">
					@endif
						<div>
							<br>
							<br>

							<table style="width:100%;font-size: 7pt;" width="100%" cellpadding="0" cellspacing="0">
								<tr>
									<td width="20%" class="info-text info-text-right ">Nomor  Seri<br><span class="text-en">Serial Number</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'>{{ $noseri }}</div></td>

									<td width="20%" class="info-text info-text-right">Nomor /<br><span class="text-en">Number</span></td>
									<td width="2%" class="info-text">:</td>
									<?php if($pengajuan->catatan_adendum_2 != null && $pengajuan->catatan_adendum_2 != ''){ ?>
									<td class="info-text ">
										<div style='font-size: 10pt; font-weight: normal;'>
											{{ $lhuno }}
										</div>
										<span class="text-en"><?php echo $pengajuan->catatan_adendum_2; ?></span>
									</td>
								<?php }else{ ?>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>{{ $lhuno }}</div></td>
								<?php } ?>
								</tr>
								<tr>
									<td width="20%" class="info-text info-text-right "><br><span class="text-en"></span></td>
									<td width="2%" class="info-text"></td>
									<td class="info-text"></td>

									<td width="20%" class="info-text info-text-right">Nomor Tanda Terima Contoh /<br><span class="text-en">Received Order  Number</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>{{ $no_berita_acara }}</div></td>
								</tr>
								<tr>
									<td width="20%" class="info-text info-text-right "><br><span class="text-en"></span></td>
									<td width="2%" class="info-text"></td>
									<td class="info-text"></td>

									<td width="20%" class="info-text info-text-right">Halaman/<br><span class="text-en">Page (s)</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>7 dari <?= $total_page ?></div></td>
								</tr>
							</table>


							<div class="margin-left-25 margin-right-25">
								<table style="width:100%;text-align: center;" width="100%" cellpadding="0" cellspacing="0" class="table-content-2">
									<tr>
										<th width="5%">NO</th>			
										<th width="40%">PARAMETER UJI / <span class="text-en">Parameter</span></th>			
										<th width="5%">SATUAN / <span class="text-en">Unit</span></th>
										<th width="15%">PERSYARATAN / BAKU MUTU <span class="text-en">Requirements / Quality Standards</span></th>				
										<th width="15%">HASIL UJI / <span class="text-en">Result</span></th>
										<th width="20%">METODE UJI / <span class="text-en">Method</span></th>
									</tr>
									<?php
										
										if(!empty($normal)){
										$i = 76;
										if($jumlah_param > 90){
											$for_loop = 90;
										}else{
											$for_loop = $jumlah_param;
										}
										for ($x=75; $x < $for_loop; $x++) { 
											$kriteria_uji 	= isset($normal[$x]->kriteria_uji)? $normal[$x]->kriteria_uji : '';
											$akreditasi 	= $normal[$x]->akreditasi;
											$subkon 	= $normal[$x]->subkon;
											$metode_uji		= isset($normal[$x]->metode_uji)? $normal[$x]->metode_uji : '';
											$satuan 		= isset($normal[$x]->satuan)? $normal[$x]->satuan : '';
											$metode_uji 	= isset($normal[$x]->metode_uji)? $normal[$x]->metode_uji : '';
											$baku_mutu		= isset($normal[$x]->bakumutu)? $normal[$x]->bakumutu : '';
											$hasil_analisa 	= isset($normal[$x]->hasil_analisa)? $normal[$x]->hasil_analisa : '';
											$id_sample	= isset($normal[$x]->id_sample2)? $normal[$x]->id_sample2 : '';
											$standart = isset($normal[$x]->standart)? str_replace($search, $replace, $normal[$x]->standart) : '';
											$catatan_analis 	= isset($normal[$x]->catatan_analis)? $normal[$x]->catatan_analis : '';
											$keterangans 	= isset($normal[$x]->kriteria_uji)? $normal[$x]->kriteria_uji : '';
											$keterangan 	= '';
											$tampung = '';
											$tampung_deui = '';
											$kode_sample	 = DB::table('tbl_uji_sample')->where('id_sample', $id_sample)->first();
											// $param2 = explode('->', $normal[$x]->kriteria_uji);
											if($pengajuan->tarif_baru == 'tidak'){
												$param2 = explode('->', $normal[$x]->kriteria_uji);
											}else{
		
												$param2 = explode('|', $normal[$x]->kriteria_uji);
											}
											$jml = count($param2);

											if($jml == 4){
												$param3 = $param2[3];
											}elseif($jml == 3){
												$param3 = $param2[2];
											}elseif($jml == 2)
											{
												$param3 = $param2[1];	
											}
											else{
												$param3 = $param2[4];
											}

											if($catatan_analis == '' || $catatan_analis == null || $catatan_analis == '-' || $catatan_analis == ','){
												// $tampung = $param; 
												$explode = explode(".",$param3);
												if($explode == null){
													$tampung = $explode[1];
												}else{
													$tampung = $param3;
												}
											}else{
												$tampung = $catatan_analis;
											}

											if($akreditasi  == 1){
												$tampung_deui = $tampung;

												if($subkon  == 1){
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> c)</sup>';
												}else
												{
													$keterangan = str_replace($search, $replace, $tampung_deui);
												}

											}else
											{
												$tampung_deui = $tampung;
												if($subkon  == 1){
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> a)</sup>'.'<sup> c)</sup>';
												}else
												{
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> a)</sup>';
												}
											}

											
											$hasil_analisa2 = str_replace($search, $replace, $hasil_analisa);
											$test = 'Parameter <sup> a)</sup>';
										?>	
											
											<?php if($keterangan != '-'){ ?>
											<tr>
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! $i!!}</div></td>	
												<td><div style='font-size: 7.5pt; font-weight: normal;text-align: left;'><?php echo $keterangan;?></div></td>
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! $satuan!!}</div></td>	
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! nl2br($standart) !!}</div></td>								
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! nl2br($hasil_analisa2) !!}</div></td>
												<td><div style='font-size: 7.5pt; font-weight: normal;text-align: left;'>{!! $metode_uji!!}</div></td>
											</tr>
											<?php }else{} ?>
											<?php
											$i++;
											}
										}
									?>
								</table>
							</div>

							<?php if($jumlah_param <= 90 && $jumlah_pendukung == 0){ ?>
								
										<table style="width:100%;font-size: 7pt;" width="100%" cellpadding="0" cellspacing="0">
											<tr>
												<td colspan="2">
													<br>
													<div style="text-align:justify;padding-left:12px; font-size: 7.5pt; font-weight: normal;width:700px;">
														<b>Keterangan</b> / <span class="text-en">Description</span>  : <br>{{ $kodesample }} : {{ $ket_sample2 }}<br><?php echo $ket_standart; ?><br>
														
														@if($titik != '-')
														@if($titik2 != '-')
														<?php $titik = 'LAT: '.$titik.' LOT: '.$titik2; ?>
													@else
														<?php $titik = $titik; ?>
													@endif
													<br>{{$titik}},&nbsp;
														
														@endif
														
				
														
														@if($cekakre > 0)												
															<sup> a) </sup>Tidak Terakreditasi, &nbsp;
														@endif
														
														
														@if($ceksubkon > 0)												
															<sup> c) </sup>Tersubkon<br>
														@endif
														
														<br><b>Acuan</b> / <span class="text-en">Standard</span> : {{ $acuan }}
														<br>{{ $kl_name_metode }}
														<br>
													</div>
												</td>
											</tr>
											<tr>
												<td>	
													<?php if($jabatan_kiri != null){ ?>
														<div style="text-align: center; font-size: 10pt; font-weight: bold;">SALINAN<br><i>Copy</i><br>{{$jabatan_kiri}}  <br><i>{{$jabatan_inggris_kiri}}<br>{{$singkatan}}  </i></div>
													<?php } ?>
												</td>
												<td>
													<div style="text-align: center; font-size: 10pt; font-weight: bold;">SALINAN<br><i>Copy</i><br>{{$jabatan_kanan}}  <br><i>{{$jabatan_inggris_kanan}}<br>{{$singkatan}}  </i></div>
												</td>
											</tr>
											<tr>
												<td>	
													<?php if($nama_kiri != null){ ?>
														
														<p style="font-size: 10pt; text-align: center; font-weight: bold;"><img height="70" width="70" src="data:image/png;base64,{{ DNS2D::getBarcodePNG($url,'QRCODE') }}" alt="barcode" /></p>
														<div style="font-size: 10pt; text-align: center; font-weight: bold;"><p >{{$nama_kiri}}</p></div>
													<?php } ?>
												</td>
												<td>	  
													
														<p style="font-size: 10pt; text-align: center; font-weight: bold;"><img height="70" width="70" src="data:image/png;base64,{{ DNS2D::getBarcodePNG($url,'QRCODE') }}" alt="barcode" /></p>
													<div style="font-size: 10pt; text-align: center; font-weight: bold;"><p >{{$nama_kanan}}</p></div>
												</td>
											</tr>   
											<tr>
												<td colspan="2">
													<div style="text-align:left;padding-left:20px; font-size: 9pt; font-weight:normal;">
													<b>Tembusan</b> / <span class="text-en">Copy To</span> :<br>
												{{ $tembusan_1 }}<br>
												{{ $tembusan_2 }}<br>                   
													
													</div>
												</td>
											</tr>   
										</table>
										<div style="position: fixed;bottom: 0px;width: 100%;">
											<div style="position: relative;width: 100%;">
												<label style="font-size: 7pt;float: right;margin-right: 25px;">{{ $footnote }}</label>
												<br>
												<!-- <hr style="margin-top: -20px;height: 3px;"> -->
												
												<img alt="" src="<?php echo public_path($footer); ?>" style="width: 100%; height: 80px;">											
											</div>
										</div>
							<?php }else{ ?>
								<div style="position: fixed;bottom: 0px;width: 100%;">
									<div style="position: relative;width: 100%;">
										<label style="font-size: 7pt;float: right;margin-right: 25px;">{{ $footnote }}</label>
										<br>
										<!-- <hr style="margin-top: -20px;height: 3px;"> -->
										
											<img alt="" src="<?php echo public_path($footer); ?>" style="width: 100%; height: height: 80px;">	
										
									</div>
								</div>
							<?php } ?>
						</div>
					</div>
				<?php } ?>
			<!-- pendukung 75 -->
			 
				<?php if($jumlah_pendukung > 0){ ?>
				<?php if($jumlah_pendukung > 75){ ?>
					<?php if($jumlah_pendukung <= 90){ ?>
						<div style='page-break-after: never;'>
					<?php }else{ ?>
						<div style='page-break-after: always;'>	
					<?php } ?>
					@if($watermark != 'kosong')
						<img src="<?php echo public_path($watermark); ?>" alt="" style="width:500px;position:absolute;opacity:0.5;display: block;left: 15%;top: 45%;z-index: -2;">
					@endif
					@if($kop_lampiran != 'kosong')
					<img alt="" src="<?php echo public_path($kop_lampiran); ?>" style="width: 100%; height: 150px; margin-right: 70px; background-color: white;">
					@endif
						<div>
							<br>
							<br>

							<table style="width:100%;font-size: 7pt;" width="100%" cellpadding="0" cellspacing="0">
								<tr>
									<td width="20%" class="info-text info-text-right ">Nomor  Seri<br><span class="text-en">Serial Number</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'>{{ $noseri }}</div></td>

									<td width="20%" class="info-text info-text-right">Nomor /<br><span class="text-en">Number</span></td>
									<td width="2%" class="info-text">:</td>
									<?php if($pengajuan->catatan_adendum_2 != null && $pengajuan->catatan_adendum_2 != ''){ ?>
									<td class="info-text ">
										<div style='font-size: 10pt; font-weight: normal;'>
											{{ $lhuno }}
										</div>
										<span class="text-en"><?php echo $pengajuan->catatan_adendum_2; ?></span>
									</td>
								<?php }else{ ?>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>{{ $lhuno }}</div></td>
								<?php } ?>
								</tr>
								<tr>
									<td width="20%" class="info-text info-text-right "><br><span class="text-en"></span></td>
									<td width="2%" class="info-text"></td>
									<td class="info-text"></td>

									<td width="20%" class="info-text info-text-right">Nomor Tanda Terima Contoh /<br><span class="text-en">Received Order  Number</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>{{ $no_berita_acara }}</div></td>
								</tr>
								<tr>
									<td width="20%" class="info-text info-text-right "><br><span class="text-en"></span></td>
									<td width="2%" class="info-text"></td>
									<td class="info-text"></td>

									<td width="20%" class="info-text info-text-right">Halaman/<br><span class="text-en">Page (s)</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>8 dari <?= $total_page ?></div></td>
								</tr>
							</table>


							<div class="margin-left-25 margin-right-25">
								<table style="width:100%;text-align: center;" width="100%" cellpadding="0" cellspacing="0" class="table-content-2">
									<tr>
										<th width="5%">NO</th>			
										<th width="40%">PARAMETER PENDUKUNG / <span class="text-en">Supporting Parameter</span></th>			
										<th width="5%">SATUAN / <span class="text-en">Unit</span></th>
										<th width="15%">PERSYARATAN / BAKU MUTU <span class="text-en">Requirements / Quality Standards</span></th>				
										<th width="15%">HASIL UJI / <span class="text-en">Result</span></th>
										<th width="20%">METODE UJI / <span class="text-en">Method</span></th>
									</tr>
									<?php
										
										if(!empty($pendukung)){
										$i = 76;
										if($jumlah_pendukung > 90){
											$for_loop = 90;
										}else{
											$for_loop = $jumlah_pendukung;
										}
										for ($x=75; $x < $for_loop; $x++) { 
											$kriteria_uji 	= isset($pendukung[$x]->kriteria_uji)? $pendukung[$x]->kriteria_uji : '';
											$akreditasi 	= $pendukung[$x]->akreditasi;
											$subkon 	= $pendukung[$x]->subkon;
											$metode_uji		= isset($pendukung[$x]->metode_uji)? $pendukung[$x]->metode_uji : '';
											$satuan 		= isset($pendukung[$x]->satuan)? $pendukung[$x]->satuan : '';
											$metode_uji 	= isset($pendukung[$x]->metode_uji)? $pendukung[$x]->metode_uji : '';
											$baku_mutu		= isset($pendukung[$x]->bakumutu)? $pendukung[$x]->bakumutu : '';
											$hasil_analisa 	= isset($pendukung[$x]->hasil_analisa)? $pendukung[$x]->hasil_analisa : '';
											$id_sample	= isset($pendukung[$x]->id_sample2)? $pendukung[$x]->id_sample2 : '';
											$standart = isset($pendukung[$x]->standart)? str_replace($search, $replace, $pendukung[$x]->standart) : '';
											$catatan_analis 	= isset($pendukung[$x]->catatan_analis)? $pendukung[$x]->catatan_analis : '';
											$keterangans 	= isset($pendukung[$x]->kriteria_uji)? $pendukung[$x]->kriteria_uji : '';
											$keterangan 	= '';
											$tampung = '';
											$tampung_deui = '';
											$kode_sample	 = DB::table('tbl_uji_sample')->where('id_sample', $id_sample)->first();
											// $param2 = explode('->', $pendukung[$x]->kriteria_uji);
											if($pengajuan->tarif_baru == 'tidak'){
												$param2 = explode('->', $pendukung[$x]->kriteria_uji);
											}else{
		
												$param2 = explode('|', $pendukung[$x]->kriteria_uji);
											}
											$jml = count($param2);

											if($jml == 4){
												$param3 = $param2[3];
											}elseif($jml == 3){
												$param3 = $param2[2];
											}elseif($jml == 2)
											{
												$param3 = $param2[1];	
											}
											else{
												$param3 = $param2[4];
											}

											if($catatan_analis == '' || $catatan_analis == null || $catatan_analis == '-' || $catatan_analis == ','){
												// $tampung = $param; 
												$explode = explode(".",$param3);
												if($explode == null){
													$tampung = $explode[1];
												}else{
													$tampung = $param3;
												}
											}else{
												$tampung = $catatan_analis;
											}

											if($akreditasi  == 1){
												$tampung_deui = $tampung;

												if($subkon  == 1){
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> c)</sup>';
												}else
												{
													$keterangan = str_replace($search, $replace, $tampung_deui);
												}

											}else
											{
												$tampung_deui = $tampung;
												if($subkon  == 1){
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> a)</sup>'.'<sup> c)</sup>';
												}else
												{
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> a)</sup>';
												}
											}

											
											$hasil_analisa2 = str_replace($search, $replace, $hasil_analisa);
											$test = 'Parameter <sup> a)</sup>';
										?>	
											
											<?php if($keterangan != '-'){ ?>
											<tr>
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! $i!!}</div></td>	
												<td><div style='font-size: 7.5pt; font-weight: normal;text-align: left;'><?php echo $keterangan;?></div></td>
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! $satuan!!}</div></td>	
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! nl2br($standart) !!}</div></td>								
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! nl2br($hasil_analisa2) !!}</div></td>
												<td><div style='font-size: 7.5pt; font-weight: normal;text-align: left;'>{!! $metode_uji!!}</div></td>
											</tr>
											<?php }else{} ?>
											<?php
											$i++;
											}
										}
									?>
								</table>
							</div>

							<?php if($jumlah_pendukung <= 90){ ?>
								
										<table style="width:100%;font-size: 7pt;" width="100%" cellpadding="0" cellspacing="0">
											<tr>
												<td colspan="2">
													<br>
													<div style="text-align:justify;padding-left:12px; font-size: 7.5pt; font-weight: normal;width:700px;">
														<b>Keterangan</b> / <span class="text-en">Description</span>  : <br>{{ $kodesample }} : {{ $ket_sample2 }}<br><?php echo $ket_standart; ?><br>
														
														@if($titik != '-')
														@if($titik2 != '-')
														<?php $titik = 'LAT: '.$titik.' LOT: '.$titik2; ?>
													@else
														<?php $titik = $titik; ?>
													@endif
													<br>{{$titik}},&nbsp;
														
														@endif
														
				
														
														@if($cekakre > 0)												
															<sup> a) </sup>Tidak Terakreditasi, &nbsp;
														@endif
														
														
														@if($ceksubkon > 0)												
															<sup> c) </sup>Tersubkon<br>
														@endif
														
														<br><b>Acuan</b> / <span class="text-en">Standard</span> : {{ $acuan }}
														<br>{{ $kl_name_metode }}
														<br>
													</div>
												</td>
											</tr>
											<tr>
												<td>	
													<?php if($jabatan_kiri != null){ ?>
														<div style="text-align: center; font-size: 10pt; font-weight: bold;">SALINAN<br><i>Copy</i><br>{{$jabatan_kiri}}  <br><i>{{$jabatan_inggris_kiri}}<br>{{$singkatan}}  </i></div>
													<?php } ?>
												</td>
												<td>
													<div style="text-align: center; font-size: 10pt; font-weight: bold;">SALINAN<br><i>Copy</i><br>{{$jabatan_kanan}}  <br><i>{{$jabatan_inggris_kanan}}<br>{{$singkatan}}  </i></div>
												</td>
											</tr>
											<tr>
												<td>	
													<?php if($nama_kiri != null){ ?>
														
														<p style="font-size: 10pt; text-align: center; font-weight: bold;"><img height="70" width="70" src="data:image/png;base64,{{ DNS2D::getBarcodePNG($url,'QRCODE') }}" alt="barcode" /></p>
														<div style="font-size: 10pt; text-align: center; font-weight: bold;"><p >{{$nama_kiri}}</p></div>
													<?php } ?>
												</td>
												<td>	  
													
														<p style="font-size: 10pt; text-align: center; font-weight: bold;"><img height="70" width="70" src="data:image/png;base64,{{ DNS2D::getBarcodePNG($url,'QRCODE') }}" alt="barcode" /></p>
													<div style="font-size: 10pt; text-align: center; font-weight: bold;"><p >{{$nama_kanan}}</p></div>
												</td>
											</tr>   
											<tr>
												<td colspan="2">
													<div style="text-align:left;padding-left:20px; font-size: 9pt; font-weight:normal;">
													<b>Tembusan</b> / <span class="text-en">Copy To</span> :<br>
												{{ $tembusan_1 }}<br>
												{{ $tembusan_2 }}<br>                   
													
													</div>
												</td>
											</tr>   
										</table>
										<div style="position: fixed;bottom: 0px;width: 100%;">
											<div style="position: relative;width: 100%;">
												<label style="font-size: 7pt;float: right;margin-right: 25px;">{{ $footnote }}</label>
												<br>
												<!-- <hr style="margin-top: -20px;height: 3px;"> -->
												
												<img alt="" src="<?php echo public_path($footer); ?>" style="width: 100%; height: 80px;">											
											</div>
										</div>
							<?php }else{ ?>
								<div style="position: fixed;bottom: 0px;width: 100%;">
									<div style="position: relative;width: 100%;">
										<label style="font-size: 7pt;float: right;margin-right: 25px;">{{ $footnote }}</label>
										<br>
										<!-- <hr style="margin-top: -20px;height: 3px;"> -->
										
											<img alt="" src="<?php echo public_path($footer); ?>" style="width: 100%; height: height: 80px;">	
										
									</div>
								</div>
							<?php } ?>
						</div>
					</div>
				<?php } ?>
				<?php } ?>
			<!-- end -->

			<!-- normal 90 -->
				<?php if($jumlah_param > 90){ ?>
					<?php if($jumlah_param <= 105 && $jumlah_pendukung == 0){ ?>
						<div style='page-break-after: never;'>
					<?php }else{ ?>
						<div style='page-break-after: always;'>	
					<?php } ?>
					@if($watermark != 'kosong')
						<img src="<?php echo public_path($watermark); ?>" alt="" style="width:500px;position:absolute;opacity:0.5;display: block;left: 15%;top: 45%;z-index: -2;">
					@endif
					@if($kop_lampiran != 'kosong')
					<img alt="" src="<?php echo public_path($kop_lampiran); ?>" style="width: 100%; height: 150px; margin-right: 70px; background-color: white;">
					@endif
						<div>
							<br>
							<br>

							<table style="width:100%;font-size: 7pt;" width="100%" cellpadding="0" cellspacing="0">
								<tr>
									<td width="20%" class="info-text info-text-right ">Nomor  Seri<br><span class="text-en">Serial Number</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'>{{ $noseri }}</div></td>

									<td width="20%" class="info-text info-text-right">Nomor /<br><span class="text-en">Number</span></td>
									<td width="2%" class="info-text">:</td>
									<?php if($pengajuan->catatan_adendum_2 != null && $pengajuan->catatan_adendum_2 != ''){ ?>
									<td class="info-text ">
										<div style='font-size: 10pt; font-weight: normal;'>
											{{ $lhuno }}
										</div>
										<span class="text-en"><?php echo $pengajuan->catatan_adendum_2; ?></span>
									</td>
								<?php }else{ ?>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>{{ $lhuno }}</div></td>
								<?php } ?>
								</tr>
								<tr>
									<td width="20%" class="info-text info-text-right "><br><span class="text-en"></span></td>
									<td width="2%" class="info-text"></td>
									<td class="info-text"></td>

									<td width="20%" class="info-text info-text-right">Nomor Tanda Terima Contoh /<br><span class="text-en">Received Order  Number</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>{{ $no_berita_acara }}</div></td>
								</tr>
								<tr>
									<td width="20%" class="info-text info-text-right "><br><span class="text-en"></span></td>
									<td width="2%" class="info-text"></td>
									<td class="info-text"></td>

									<td width="20%" class="info-text info-text-right">Halaman/<br><span class="text-en">Page (s)</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>8 dari <?= $total_page ?></div></td>
								</tr>
							</table>


							<div class="margin-left-25 margin-right-25">
								<table style="width:100%;text-align: center;" width="100%" cellpadding="0" cellspacing="0" class="table-content-2">
									<tr>
										<th width="5%">NO</th>			
										<th width="40%">PARAMETER UJI / <span class="text-en">Parameter</span></th>			
										<th width="5%">SATUAN / <span class="text-en">Unit</span></th>
										<th width="15%">PERSYARATAN / BAKU MUTU <span class="text-en">Requirements / Quality Standards</span></th>				
										<th width="15%">HASIL UJI / <span class="text-en">Result</span></th>
										<th width="20%">METODE UJI / <span class="text-en">Method</span></th>
									</tr>
									<?php
										
										if(!empty($normal)){
										$i = 91;
										if($jumlah_param > 105){
											$for_loop = 105;
										}else{
											$for_loop = $jumlah_param;
										}
										for ($x=90; $x < $for_loop; $x++) { 
											$kriteria_uji 	= isset($normal[$x]->kriteria_uji)? $normal[$x]->kriteria_uji : '';
											$akreditasi 	= $normal[$x]->akreditasi;
											$subkon 	= $normal[$x]->subkon;
											$metode_uji		= isset($normal[$x]->metode_uji)? $normal[$x]->metode_uji : '';
											$satuan 		= isset($normal[$x]->satuan)? $normal[$x]->satuan : '';
											$metode_uji 	= isset($normal[$x]->metode_uji)? $normal[$x]->metode_uji : '';
											$baku_mutu		= isset($normal[$x]->bakumutu)? $normal[$x]->bakumutu : '';
											$hasil_analisa 	= isset($normal[$x]->hasil_analisa)? $normal[$x]->hasil_analisa : '';
											$id_sample	= isset($normal[$x]->id_sample2)? $normal[$x]->id_sample2 : '';
											$standart = isset($normal[$x]->standart)? str_replace($search, $replace, $normal[$x]->standart) : '';
											$catatan_analis 	= isset($normal[$x]->catatan_analis)? $normal[$x]->catatan_analis : '';
											$keterangans 	= isset($normal[$x]->kriteria_uji)? $normal[$x]->kriteria_uji : '';
											$keterangan 	= '';
											$tampung = '';
											$tampung_deui = '';
											$kode_sample	 = DB::table('tbl_uji_sample')->where('id_sample', $id_sample)->first();
											// $param2 = explode('->', $normal[$x]->kriteria_uji);
											if($pengajuan->tarif_baru == 'tidak'){
												$param2 = explode('->', $normal[$x]->kriteria_uji);
											}else{
		
												$param2 = explode('|', $normal[$x]->kriteria_uji);
											}
											$jml = count($param2);

											if($jml == 4){
												$param3 = $param2[3];
											}elseif($jml == 3){
												$param3 = $param2[2];
											}elseif($jml == 2)
											{
												$param3 = $param2[1];	
											}
											else{
												$param3 = $param2[4];
											}

											if($catatan_analis == '' || $catatan_analis == null || $catatan_analis == '-' || $catatan_analis == ','){
												// $tampung = $param; 
												$explode = explode(".",$param3);
												if($explode == null){
													$tampung = $explode[1];
												}else{
													$tampung = $param3;
												}
											}else{
												$tampung = $catatan_analis;
											}

											if($akreditasi  == 1){
												$tampung_deui = $tampung;

												if($subkon  == 1){
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> c)</sup>';
												}else
												{
													$keterangan = str_replace($search, $replace, $tampung_deui);
												}

											}else
											{
												$tampung_deui = $tampung;
												if($subkon  == 1){
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> a)</sup>'.'<sup> c)</sup>';
												}else
												{
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> a)</sup>';
												}
											}

											
											$hasil_analisa2 = str_replace($search, $replace, $hasil_analisa);
											$test = 'Parameter <sup> a)</sup>';
										?>	
											
											<?php if($keterangan != '-'){ ?>
											<tr>
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! $i!!}</div></td>	
												<td><div style='font-size: 7.5pt; font-weight: normal;text-align: left;'><?php echo $keterangan;?></div></td>
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! $satuan!!}</div></td>	
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! nl2br($standart) !!}</div></td>								
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! nl2br($hasil_analisa2) !!}</div></td>
												<td><div style='font-size: 7.5pt; font-weight: normal;text-align: left;'>{!! $metode_uji!!}</div></td>
											</tr>
											<?php }else{} ?>
											<?php
											$i++;
											}
										}
									?>
								</table>
							</div>

							<?php if($jumlah_param <= 105 && $jumlah_pendukung == 0){ ?>
								
										<table style="width:100%;font-size: 7pt;" width="100%" cellpadding="0" cellspacing="0">
											<tr>
												<td colspan="2">
													<br>
													<div style="text-align:justify;padding-left:12px; font-size: 7.5pt; font-weight: normal;width:700px;">
														<b>Keterangan</b> / <span class="text-en">Description</span>  : <br>{{ $kodesample }} : {{ $ket_sample2 }}<br><?php echo $ket_standart; ?><br>
														
														@if($titik != '-')
														@if($titik2 != '-')
														<?php $titik = 'LAT: '.$titik.' LOT: '.$titik2; ?>
													@else
														<?php $titik = $titik; ?>
													@endif
													<br>{{$titik}},&nbsp;
														
														@endif
														
				
														
														@if($cekakre > 0)												
															<sup> a) </sup>Tidak Terakreditasi, &nbsp;
														@endif
														
														
														@if($ceksubkon > 0)												
															<sup> c) </sup>Tersubkon<br>
														@endif
														
														<br><b>Acuan</b> / <span class="text-en">Standard</span> : {{ $acuan }}
														<br>{{ $kl_name_metode }}
														<br>
													</div>
												</td>
											</tr>
											<tr>
												<td>	
													<?php if($jabatan_kiri != null){ ?>
														<div style="text-align: center; font-size: 10pt; font-weight: bold;">SALINAN<br><i>Copy</i><br>{{$jabatan_kiri}}  <br><i>{{$jabatan_inggris_kiri}}<br>{{$singkatan}}  </i></div>
													<?php } ?>
												</td>
												<td>
													<div style="text-align: center; font-size: 10pt; font-weight: bold;">SALINAN<br><i>Copy</i><br>{{$jabatan_kanan}}  <br><i>{{$jabatan_inggris_kanan}}<br>{{$singkatan}}  </i></div>
												</td>
											</tr>
											<tr>
												<td>	
													<?php if($nama_kiri != null){ ?>
														
														<p style="font-size: 10pt; text-align: center; font-weight: bold;"><img height="70" width="70" src="data:image/png;base64,{{ DNS2D::getBarcodePNG($url,'QRCODE') }}" alt="barcode" /></p>
														<div style="font-size: 10pt; text-align: center; font-weight: bold;"><p >{{$nama_kiri}}</p></div>
													<?php } ?>
												</td>
												<td>	  
													
														<p style="font-size: 10pt; text-align: center; font-weight: bold;"><img height="70" width="70" src="data:image/png;base64,{{ DNS2D::getBarcodePNG($url,'QRCODE') }}" alt="barcode" /></p>
													<div style="font-size: 10pt; text-align: center; font-weight: bold;"><p >{{$nama_kanan}}</p></div>
												</td>
											</tr>   
											<tr>
												<td colspan="2">
													<div style="text-align:left;padding-left:20px; font-size: 9pt; font-weight:normal;">
													<b>Tembusan</b> / <span class="text-en">Copy To</span> :<br>
												{{ $tembusan_1 }}<br>
												{{ $tembusan_2 }}<br>                   
													
													</div>
												</td>
											</tr>   
										</table>
										<div style="position: fixed;bottom: 0px;width: 100%;">
											<div style="position: relative;width: 100%;">
												<label style="font-size: 7pt;float: right;margin-right: 25px;">{{ $footnote }}</label>
												<br>
												<!-- <hr style="margin-top: -20px;height: 3px;"> -->
												
												<img alt="" src="<?php echo public_path($footer); ?>" style="width: 100%; height: 80px;">											
											</div>
										</div>
							<?php }else{ ?>
								<div style="position: fixed;bottom: 0px;width: 100%;">
									<div style="position: relative;width: 100%;">
										<label style="font-size: 7pt;float: right;margin-right: 25px;">{{ $footnote }}</label>
										<br>
										<!-- <hr style="margin-top: -20px;height: 3px;"> -->
										
											<img alt="" src="<?php echo public_path($footer); ?>" style="width: 100%; height: height: 80px;">	
										
									</div>
								</div>
							<?php } ?>
						</div>
					</div>
				<?php } ?>
			<!-- pendukung 90 -->
			 
				<?php if($jumlah_pendukung > 0){ ?>
				<?php if($jumlah_pendukung > 90){ ?>
					<?php if($jumlah_pendukung <= 105){ ?>
						<div style='page-break-after: never;'>
					<?php }else{ ?>
						<div style='page-break-after: always;'>	
					<?php } ?>
					@if($watermark != 'kosong')
						<img src="<?php echo public_path($watermark); ?>" alt="" style="width:500px;position:absolute;opacity:0.5;display: block;left: 15%;top: 45%;z-index: -2;">
					@endif
					@if($kop_lampiran != 'kosong')
					<img alt="" src="<?php echo public_path($kop_lampiran); ?>" style="width: 100%; height: 150px; margin-right: 70px; background-color: white;">
					@endif
						<div>
							<br>
							<br>

							<table style="width:100%;font-size: 7pt;" width="100%" cellpadding="0" cellspacing="0">
								<tr>
									<td width="20%" class="info-text info-text-right ">Nomor  Seri<br><span class="text-en">Serial Number</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'>{{ $noseri }}</div></td>

									<td width="20%" class="info-text info-text-right">Nomor /<br><span class="text-en">Number</span></td>
									<td width="2%" class="info-text">:</td>
									<?php if($pengajuan->catatan_adendum_2 != null && $pengajuan->catatan_adendum_2 != ''){ ?>
									<td class="info-text ">
										<div style='font-size: 10pt; font-weight: normal;'>
											{{ $lhuno }}
										</div>
										<span class="text-en"><?php echo $pengajuan->catatan_adendum_2; ?></span>
									</td>
								<?php }else{ ?>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>{{ $lhuno }}</div></td>
								<?php } ?>
								</tr>
								<tr>
									<td width="20%" class="info-text info-text-right "><br><span class="text-en"></span></td>
									<td width="2%" class="info-text"></td>
									<td class="info-text"></td>

									<td width="20%" class="info-text info-text-right">Nomor Tanda Terima Contoh /<br><span class="text-en">Received Order  Number</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>{{ $no_berita_acara }}</div></td>
								</tr>
								<tr>
									<td width="20%" class="info-text info-text-right "><br><span class="text-en"></span></td>
									<td width="2%" class="info-text"></td>
									<td class="info-text"></td>

									<td width="20%" class="info-text info-text-right">Halaman/<br><span class="text-en">Page (s)</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>9 dari <?= $total_page ?></div></td>
								</tr>
							</table>


							<div class="margin-left-25 margin-right-25">
								<table style="width:100%;text-align: center;" width="100%" cellpadding="0" cellspacing="0" class="table-content-2">
									<tr>
										<th width="5%">NO</th>			
										<th width="40%">PARAMETER PENDUKUNG / <span class="text-en">Supporting Parameter</span></th>			
										<th width="5%">SATUAN / <span class="text-en">Unit</span></th>
										<th width="15%">PERSYARATAN / BAKU MUTU <span class="text-en">Requirements / Quality Standards</span></th>				
										<th width="15%">HASIL UJI / <span class="text-en">Result</span></th>
										<th width="20%">METODE UJI / <span class="text-en">Method</span></th>
									</tr>
									<?php
										
										if(!empty($pendukung)){
										$i = 91;
										if($jumlah_pendukung > 105){
											$for_loop = 105;
										}else{
											$for_loop = $jumlah_pendukung;
										}
										for ($x=90; $x < $for_loop; $x++) { 
											$kriteria_uji 	= isset($pendukung[$x]->kriteria_uji)? $pendukung[$x]->kriteria_uji : '';
											$akreditasi 	= $pendukung[$x]->akreditasi;
											$subkon 	= $pendukung[$x]->subkon;
											$metode_uji		= isset($pendukung[$x]->metode_uji)? $pendukung[$x]->metode_uji : '';
											$satuan 		= isset($pendukung[$x]->satuan)? $pendukung[$x]->satuan : '';
											$metode_uji 	= isset($pendukung[$x]->metode_uji)? $pendukung[$x]->metode_uji : '';
											$baku_mutu		= isset($pendukung[$x]->bakumutu)? $pendukung[$x]->bakumutu : '';
											$hasil_analisa 	= isset($pendukung[$x]->hasil_analisa)? $pendukung[$x]->hasil_analisa : '';
											$id_sample	= isset($pendukung[$x]->id_sample2)? $pendukung[$x]->id_sample2 : '';
											$standart = isset($pendukung[$x]->standart)? str_replace($search, $replace, $pendukung[$x]->standart) : '';
											$catatan_analis 	= isset($pendukung[$x]->catatan_analis)? $pendukung[$x]->catatan_analis : '';
											$keterangans 	= isset($pendukung[$x]->kriteria_uji)? $pendukung[$x]->kriteria_uji : '';
											$keterangan 	= '';
											$tampung = '';
											$tampung_deui = '';
											$kode_sample	 = DB::table('tbl_uji_sample')->where('id_sample', $id_sample)->first();
											// $param2 = explode('->', $pendukung[$x]->kriteria_uji);
											if($pengajuan->tarif_baru == 'tidak'){
												$param2 = explode('->', $pendukung[$x]->kriteria_uji);
											}else{
		
												$param2 = explode('|', $pendukung[$x]->kriteria_uji);
											}
											$jml = count($param2);

											if($jml == 4){
												$param3 = $param2[3];
											}elseif($jml == 3){
												$param3 = $param2[2];
											}elseif($jml == 2)
											{
												$param3 = $param2[1];	
											}
											else{
												$param3 = $param2[4];
											}

											if($catatan_analis == '' || $catatan_analis == null || $catatan_analis == '-' || $catatan_analis == ','){
												// $tampung = $param; 
												$explode = explode(".",$param3);
												if($explode == null){
													$tampung = $explode[1];
												}else{
													$tampung = $param3;
												}
											}else{
												$tampung = $catatan_analis;
											}

											if($akreditasi  == 1){
												$tampung_deui = $tampung;

												if($subkon  == 1){
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> c)</sup>';
												}else
												{
													$keterangan = str_replace($search, $replace, $tampung_deui);
												}

											}else
											{
												$tampung_deui = $tampung;
												if($subkon  == 1){
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> a)</sup>'.'<sup> c)</sup>';
												}else
												{
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> a)</sup>';
												}
											}

											
											$hasil_analisa2 = str_replace($search, $replace, $hasil_analisa);
											$test = 'Parameter <sup> a)</sup>';
										?>	
											
											<?php if($keterangan != '-'){ ?>
											<tr>
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! $i!!}</div></td>	
												<td><div style='font-size: 7.5pt; font-weight: normal;text-align: left;'><?php echo $keterangan;?></div></td>
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! $satuan!!}</div></td>	
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! nl2br($standart) !!}</div></td>								
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! nl2br($hasil_analisa2) !!}</div></td>
												<td><div style='font-size: 7.5pt; font-weight: normal;text-align: left;'>{!! $metode_uji!!}</div></td>
											</tr>
											<?php }else{} ?>
											<?php
											$i++;
											}
										}
									?>
								</table>
							</div>

							<?php if($jumlah_pendukung <= 105){ ?>
								
										<table style="width:100%;font-size: 7pt;" width="100%" cellpadding="0" cellspacing="0">
											<tr>
												<td colspan="2">
													<br>
													<div style="text-align:justify;padding-left:12px; font-size: 7.5pt; font-weight: normal;width:700px;">
														<b>Keterangan</b> / <span class="text-en">Description</span>  : <br>{{ $kodesample }} : {{ $ket_sample2 }}<br><?php echo $ket_standart; ?><br>
														
														@if($titik != '-')
														@if($titik2 != '-')
														<?php $titik = 'LAT: '.$titik.' LOT: '.$titik2; ?>
													@else
														<?php $titik = $titik; ?>
													@endif
													<br>{{$titik}},&nbsp;
														
														@endif
														
				
														
														@if($cekakre > 0)												
															<sup> a) </sup>Tidak Terakreditasi, &nbsp;
														@endif
														
														
														@if($ceksubkon > 0)												
															<sup> c) </sup>Tersubkon<br>
														@endif
														
														<br><b>Acuan</b> / <span class="text-en">Standard</span> : {{ $acuan }}
														<br>{{ $kl_name_metode }}
														<br>
													</div>
												</td>
											</tr>
											<tr>
												<td>	
													<?php if($jabatan_kiri != null){ ?>
														<div style="text-align: center; font-size: 10pt; font-weight: bold;">SALINAN<br><i>Copy</i><br>{{$jabatan_kiri}}  <br><i>{{$jabatan_inggris_kiri}}<br>{{$singkatan}}  </i></div>
													<?php } ?>
												</td>
												<td>
													<div style="text-align: center; font-size: 10pt; font-weight: bold;">SALINAN<br><i>Copy</i><br>{{$jabatan_kanan}}  <br><i>{{$jabatan_inggris_kanan}}<br>{{$singkatan}}  </i></div>
												</td>
											</tr>
											<tr>
												<td>	
													<?php if($nama_kiri != null){ ?>
														
														<p style="font-size: 10pt; text-align: center; font-weight: bold;"><img height="70" width="70" src="data:image/png;base64,{{ DNS2D::getBarcodePNG($url,'QRCODE') }}" alt="barcode" /></p>
														<div style="font-size: 10pt; text-align: center; font-weight: bold;"><p >{{$nama_kiri}}</p></div>
													<?php } ?>
												</td>
												<td>	  
													
														<p style="font-size: 10pt; text-align: center; font-weight: bold;"><img height="70" width="70" src="data:image/png;base64,{{ DNS2D::getBarcodePNG($url,'QRCODE') }}" alt="barcode" /></p>
													<div style="font-size: 10pt; text-align: center; font-weight: bold;"><p >{{$nama_kanan}}</p></div>
												</td>
											</tr>   
											<tr>
												<td colspan="2">
													<div style="text-align:left;padding-left:20px; font-size: 9pt; font-weight:normal;">
													<b>Tembusan</b> / <span class="text-en">Copy To</span> :<br>
												{{ $tembusan_1 }}<br>
												{{ $tembusan_2 }}<br>                   
													
													</div>
												</td>
											</tr>   
										</table>
										<div style="position: fixed;bottom: 0px;width: 100%;">
											<div style="position: relative;width: 100%;">
												<label style="font-size: 7pt;float: right;margin-right: 25px;">{{ $footnote }}</label>
												<br>
												<!-- <hr style="margin-top: -20px;height: 3px;"> -->
												
												<img alt="" src="<?php echo public_path($footer); ?>" style="width: 100%; height: 80px;">											
											</div>
										</div>
							<?php }else{ ?>
								<div style="position: fixed;bottom: 0px;width: 100%;">
									<div style="position: relative;width: 100%;">
										<label style="font-size: 7pt;float: right;margin-right: 25px;">{{ $footnote }}</label>
										<br>
										<!-- <hr style="margin-top: -20px;height: 3px;"> -->
										
											<img alt="" src="<?php echo public_path($footer); ?>" style="width: 100%; height: height: 80px;">	
										
									</div>
								</div>
							<?php } ?>
						</div>
					</div>
				<?php } ?>
				<?php } ?>
			<!-- end -->

			<!-- normal 105 -->
				<?php if($jumlah_param > 105){ ?>
					<?php if($jumlah_param <= 120 && $jumlah_pendukung == 0){ ?>
						<div style='page-break-after: never;'>
					<?php }else{ ?>
						<div style='page-break-after: always;'>	
					<?php } ?>
					@if($watermark != 'kosong')
						<img src="<?php echo public_path($watermark); ?>" alt="" style="width:500px;position:absolute;opacity:0.5;display: block;left: 15%;top: 45%;z-index: -2;">
					@endif
					@if($kop_lampiran != 'kosong')
					<img alt="" src="<?php echo public_path($kop_lampiran); ?>" style="width: 100%; height: 150px; margin-right: 70px; background-color: white;">
					@endif
						<div>
							<br>
							<br>

							<table style="width:100%;font-size: 7pt;" width="100%" cellpadding="0" cellspacing="0">
								<tr>
									<td width="20%" class="info-text info-text-right ">Nomor  Seri<br><span class="text-en">Serial Number</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'>{{ $noseri }}</div></td>

									<td width="20%" class="info-text info-text-right">Nomor /<br><span class="text-en">Number</span></td>
									<td width="2%" class="info-text">:</td>
									<?php if($pengajuan->catatan_adendum_2 != null && $pengajuan->catatan_adendum_2 != ''){ ?>
									<td class="info-text ">
										<div style='font-size: 10pt; font-weight: normal;'>
											{{ $lhuno }}
										</div>
										<span class="text-en"><?php echo $pengajuan->catatan_adendum_2; ?></span>
									</td>
								<?php }else{ ?>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>{{ $lhuno }}</div></td>
								<?php } ?>
								</tr>
								<tr>
									<td width="20%" class="info-text info-text-right "><br><span class="text-en"></span></td>
									<td width="2%" class="info-text"></td>
									<td class="info-text"></td>

									<td width="20%" class="info-text info-text-right">Nomor Tanda Terima Contoh /<br><span class="text-en">Received Order  Number</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>{{ $no_berita_acara }}</div></td>
								</tr>
								<tr>
									<td width="20%" class="info-text info-text-right "><br><span class="text-en"></span></td>
									<td width="2%" class="info-text"></td>
									<td class="info-text"></td>

									<td width="20%" class="info-text info-text-right">Halaman/<br><span class="text-en">Page (s)</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>8 dari <?= $total_page ?></div></td>
								</tr>
							</table>


							<div class="margin-left-25 margin-right-25">
								<table style="width:100%;text-align: center;" width="100%" cellpadding="0" cellspacing="0" class="table-content-2">
									<tr>
										<th width="5%">NO</th>			
										<th width="40%">PARAMETER UJI / <span class="text-en">Parameter</span></th>			
										<th width="5%">SATUAN / <span class="text-en">Unit</span></th>
										<th width="15%">PERSYARATAN / BAKU MUTU <span class="text-en">Requirements / Quality Standards</span></th>				
										<th width="15%">HASIL UJI / <span class="text-en">Result</span></th>
										<th width="20%">METODE UJI / <span class="text-en">Method</span></th>
									</tr>
									<?php
										
										if(!empty($normal)){
										$i = 106;
										if($jumlah_param > 120){
											$for_loop = 120;
										}else{
											$for_loop = $jumlah_param;
										}
										for ($x=105; $x < $for_loop; $x++) { 
											$kriteria_uji 	= isset($normal[$x]->kriteria_uji)? $normal[$x]->kriteria_uji : '';
											$akreditasi 	= $normal[$x]->akreditasi;
											$subkon 	= $normal[$x]->subkon;
											$metode_uji		= isset($normal[$x]->metode_uji)? $normal[$x]->metode_uji : '';
											$satuan 		= isset($normal[$x]->satuan)? $normal[$x]->satuan : '';
											$metode_uji 	= isset($normal[$x]->metode_uji)? $normal[$x]->metode_uji : '';
											$baku_mutu		= isset($normal[$x]->bakumutu)? $normal[$x]->bakumutu : '';
											$hasil_analisa 	= isset($normal[$x]->hasil_analisa)? $normal[$x]->hasil_analisa : '';
											$id_sample	= isset($normal[$x]->id_sample2)? $normal[$x]->id_sample2 : '';
											$standart = isset($normal[$x]->standart)? str_replace($search, $replace, $normal[$x]->standart) : '';
											$catatan_analis 	= isset($normal[$x]->catatan_analis)? $normal[$x]->catatan_analis : '';
											$keterangans 	= isset($normal[$x]->kriteria_uji)? $normal[$x]->kriteria_uji : '';
											$keterangan 	= '';
											$tampung = '';
											$tampung_deui = '';
											$kode_sample	 = DB::table('tbl_uji_sample')->where('id_sample', $id_sample)->first();
											// $param2 = explode('->', $normal[$x]->kriteria_uji);
											if($pengajuan->tarif_baru == 'tidak'){
												$param2 = explode('->', $normal[$x]->kriteria_uji);
											}else{
		
												$param2 = explode('|', $normal[$x]->kriteria_uji);
											}
											$jml = count($param2);

											if($jml == 4){
												$param3 = $param2[3];
											}elseif($jml == 3){
												$param3 = $param2[2];
											}elseif($jml == 2)
											{
												$param3 = $param2[1];	
											}
											else{
												$param3 = $param2[4];
											}

											if($catatan_analis == '' || $catatan_analis == null || $catatan_analis == '-' || $catatan_analis == ','){
												// $tampung = $param; 
												$explode = explode(".",$param3);
												if($explode == null){
													$tampung = $explode[1];
												}else{
													$tampung = $param3;
												}
											}else{
												$tampung = $catatan_analis;
											}

											if($akreditasi  == 1){
												$tampung_deui = $tampung;

												if($subkon  == 1){
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> c)</sup>';
												}else
												{
													$keterangan = str_replace($search, $replace, $tampung_deui);
												}

											}else
											{
												$tampung_deui = $tampung;
												if($subkon  == 1){
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> a)</sup>'.'<sup> c)</sup>';
												}else
												{
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> a)</sup>';
												}
											}

											
											$hasil_analisa2 = str_replace($search, $replace, $hasil_analisa);
											$test = 'Parameter <sup> a)</sup>';
										?>	
											
											<?php if($keterangan != '-'){ ?>
											<tr>
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! $i!!}</div></td>	
												<td><div style='font-size: 7.5pt; font-weight: normal;text-align: left;'><?php echo $keterangan;?></div></td>
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! $satuan!!}</div></td>	
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! nl2br($standart) !!}</div></td>								
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! nl2br($hasil_analisa2) !!}</div></td>
												<td><div style='font-size: 7.5pt; font-weight: normal;text-align: left;'>{!! $metode_uji!!}</div></td>
											</tr>
											<?php }else{} ?>
											<?php
											$i++;
											}
										}
									?>
								</table>
							</div>

							<?php if($jumlah_param <= 120 && $jumlah_pendukung == 0){ ?>
								
										<table style="width:100%;font-size: 7pt;" width="100%" cellpadding="0" cellspacing="0">
											<tr>
												<td colspan="2">
													<br>
													<div style="text-align:justify;padding-left:12px; font-size: 7.5pt; font-weight: normal;width:700px;">
														<b>Keterangan</b> / <span class="text-en">Description</span>  : <br>{{ $kodesample }} : {{ $ket_sample2 }}<br><?php echo $ket_standart; ?><br>
														
														@if($titik != '-')
														@if($titik2 != '-')
														<?php $titik = 'LAT: '.$titik.' LOT: '.$titik2; ?>
													@else
														<?php $titik = $titik; ?>
													@endif
													<br>{{$titik}},&nbsp;
														
														@endif
														
				
														
														@if($cekakre > 0)												
															<sup> a) </sup>Tidak Terakreditasi, &nbsp;
														@endif
														
														
														@if($ceksubkon > 0)												
															<sup> c) </sup>Tersubkon<br>
														@endif
														
														<br><b>Acuan</b> / <span class="text-en">Standard</span> : {{ $acuan }}
														<br>{{ $kl_name_metode }}
														<br>
													</div>
												</td>
											</tr>
											<tr>
												<td>	
													<?php if($jabatan_kiri != null){ ?>
														<div style="text-align: center; font-size: 10pt; font-weight: bold;">SALINAN<br><i>Copy</i><br>{{$jabatan_kiri}}  <br><i>{{$jabatan_inggris_kiri}}<br>{{$singkatan}}  </i></div>
													<?php } ?>
												</td>
												<td>
													<div style="text-align: center; font-size: 10pt; font-weight: bold;">SALINAN<br><i>Copy</i><br>{{$jabatan_kanan}}  <br><i>{{$jabatan_inggris_kanan}}<br>{{$singkatan}}  </i></div>
												</td>
											</tr>
											<tr>
												<td>	
													<?php if($nama_kiri != null){ ?>
														
														<p style="font-size: 10pt; text-align: center; font-weight: bold;"><img height="70" width="70" src="data:image/png;base64,{{ DNS2D::getBarcodePNG($url,'QRCODE') }}" alt="barcode" /></p>
														<div style="font-size: 10pt; text-align: center; font-weight: bold;"><p >{{$nama_kiri}}</p></div>
													<?php } ?>
												</td>
												<td>	  
													
														<p style="font-size: 10pt; text-align: center; font-weight: bold;"><img height="70" width="70" src="data:image/png;base64,{{ DNS2D::getBarcodePNG($url,'QRCODE') }}" alt="barcode" /></p>
													<div style="font-size: 10pt; text-align: center; font-weight: bold;"><p >{{$nama_kanan}}</p></div>
												</td>
											</tr>   
											<tr>
												<td colspan="2">
													<div style="text-align:left;padding-left:20px; font-size: 9pt; font-weight:normal;">
													<b>Tembusan</b> / <span class="text-en">Copy To</span> :<br>
												{{ $tembusan_1 }}<br>
												{{ $tembusan_2 }}<br>                   
													
													</div>
												</td>
											</tr>   
										</table>
										<div style="position: fixed;bottom: 0px;width: 100%;">
											<div style="position: relative;width: 100%;">
												<label style="font-size: 7pt;float: right;margin-right: 25px;">{{ $footnote }}</label>
												<br>
												<!-- <hr style="margin-top: -20px;height: 3px;"> -->
												
												<img alt="" src="<?php echo public_path($footer); ?>" style="width: 100%; height: 80px;">											
											</div>
										</div>
							<?php }else{ ?>
								<div style="position: fixed;bottom: 0px;width: 100%;">
									<div style="position: relative;width: 100%;">
										<label style="font-size: 7pt;float: right;margin-right: 25px;">{{ $footnote }}</label>
										<br>
										<!-- <hr style="margin-top: -20px;height: 3px;"> -->
										
											<img alt="" src="<?php echo public_path($footer); ?>" style="width: 100%; height: height: 80px;">	
										
									</div>
								</div>
							<?php } ?>
						</div>
					</div>
				<?php } ?>
			<!-- pendukung 105 -->
			 
				<?php if($jumlah_pendukung > 0){ ?>
				<?php if($jumlah_pendukung > 105){ ?>
					<?php if($jumlah_pendukung <= 120){ ?>
						<div style='page-break-after: never;'>
					<?php }else{ ?>
						<div style='page-break-after: always;'>	
					<?php } ?>
					@if($watermark != 'kosong')
						<img src="<?php echo public_path($watermark); ?>" alt="" style="width:500px;position:absolute;opacity:0.5;display: block;left: 15%;top: 45%;z-index: -2;">
					@endif
					@if($kop_lampiran != 'kosong')
					<img alt="" src="<?php echo public_path($kop_lampiran); ?>" style="width: 100%; height: 150px; margin-right: 70px; background-color: white;">
					@endif
						<div>
							<br>
							<br>

							<table style="width:100%;font-size: 7pt;" width="100%" cellpadding="0" cellspacing="0">
								<tr>
									<td width="20%" class="info-text info-text-right ">Nomor  Seri<br><span class="text-en">Serial Number</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text"><div style='font-size: 10pt; font-weight: normal;'>{{ $noseri }}</div></td>

									<td width="20%" class="info-text info-text-right">Nomor /<br><span class="text-en">Number</span></td>
									<td width="2%" class="info-text">:</td>
									<?php if($pengajuan->catatan_adendum_2 != null && $pengajuan->catatan_adendum_2 != ''){ ?>
									<td class="info-text ">
										<div style='font-size: 10pt; font-weight: normal;'>
											{{ $lhuno }}
										</div>
										<span class="text-en"><?php echo $pengajuan->catatan_adendum_2; ?></span>
									</td>
								<?php }else{ ?>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>{{ $lhuno }}</div></td>
								<?php } ?>
								</tr>
								<tr>
									<td width="20%" class="info-text info-text-right "><br><span class="text-en"></span></td>
									<td width="2%" class="info-text"></td>
									<td class="info-text"></td>

									<td width="20%" class="info-text info-text-right">Nomor Tanda Terima Contoh /<br><span class="text-en">Received Order  Number</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>{{ $no_berita_acara }}</div></td>
								</tr>
								<tr>
									<td width="20%" class="info-text info-text-right "><br><span class="text-en"></span></td>
									<td width="2%" class="info-text"></td>
									<td class="info-text"></td>

									<td width="20%" class="info-text info-text-right">Halaman/<br><span class="text-en">Page (s)</span></td>
									<td width="2%" class="info-text">:</td>
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>9 dari <?= $total_page ?></div></td>
								</tr>
							</table>


							<div class="margin-left-25 margin-right-25">
								<table style="width:100%;text-align: center;" width="100%" cellpadding="0" cellspacing="0" class="table-content-2">
									<tr>
										<th width="5%">NO</th>			
										<th width="40%">PARAMETER PENDUKUNG / <span class="text-en">Supporting Parameter</span></th>			
										<th width="5%">SATUAN / <span class="text-en">Unit</span></th>
										<th width="15%">PERSYARATAN / BAKU MUTU <span class="text-en">Requirements / Quality Standards</span></th>				
										<th width="15%">HASIL UJI / <span class="text-en">Result</span></th>
										<th width="20%">METODE UJI / <span class="text-en">Method</span></th>
									</tr>
									<?php
										
										if(!empty($pendukung)){
										$i = 106;
										if($jumlah_pendukung > 120){
											$for_loop = 120;
										}else{
											$for_loop = $jumlah_pendukung;
										}
										for ($x=105; $x < $for_loop; $x++) { 
											$kriteria_uji 	= isset($pendukung[$x]->kriteria_uji)? $pendukung[$x]->kriteria_uji : '';
											$akreditasi 	= $pendukung[$x]->akreditasi;
											$subkon 	= $pendukung[$x]->subkon;
											$metode_uji		= isset($pendukung[$x]->metode_uji)? $pendukung[$x]->metode_uji : '';
											$satuan 		= isset($pendukung[$x]->satuan)? $pendukung[$x]->satuan : '';
											$metode_uji 	= isset($pendukung[$x]->metode_uji)? $pendukung[$x]->metode_uji : '';
											$baku_mutu		= isset($pendukung[$x]->bakumutu)? $pendukung[$x]->bakumutu : '';
											$hasil_analisa 	= isset($pendukung[$x]->hasil_analisa)? $pendukung[$x]->hasil_analisa : '';
											$id_sample	= isset($pendukung[$x]->id_sample2)? $pendukung[$x]->id_sample2 : '';
											$standart = isset($pendukung[$x]->standart)? str_replace($search, $replace, $pendukung[$x]->standart) : '';
											$catatan_analis 	= isset($pendukung[$x]->catatan_analis)? $pendukung[$x]->catatan_analis : '';
											$keterangans 	= isset($pendukung[$x]->kriteria_uji)? $pendukung[$x]->kriteria_uji : '';
											$keterangan 	= '';
											$tampung = '';
											$tampung_deui = '';
											$kode_sample	 = DB::table('tbl_uji_sample')->where('id_sample', $id_sample)->first();
											// $param2 = explode('->', $pendukung[$x]->kriteria_uji);
											if($pengajuan->tarif_baru == 'tidak'){
												$param2 = explode('->', $pendukung[$x]->kriteria_uji);
											}else{
		
												$param2 = explode('|', $pendukung[$x]->kriteria_uji);
											}
											$jml = count($param2);

											if($jml == 4){
												$param3 = $param2[3];
											}elseif($jml == 3){
												$param3 = $param2[2];
											}elseif($jml == 2)
											{
												$param3 = $param2[1];	
											}
											else{
												$param3 = $param2[4];
											}

											if($catatan_analis == '' || $catatan_analis == null || $catatan_analis == '-' || $catatan_analis == ','){
												// $tampung = $param; 
												$explode = explode(".",$param3);
												if($explode == null){
													$tampung = $explode[1];
												}else{
													$tampung = $param3;
												}
											}else{
												$tampung = $catatan_analis;
											}

											if($akreditasi  == 1){
												$tampung_deui = $tampung;

												if($subkon  == 1){
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> c)</sup>';
												}else
												{
													$keterangan = str_replace($search, $replace, $tampung_deui);
												}

											}else
											{
												$tampung_deui = $tampung;
												if($subkon  == 1){
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> a)</sup>'.'<sup> c)</sup>';
												}else
												{
													$keterangan = str_replace($search, $replace, $tampung_deui).'<sup> a)</sup>';
												}
											}

											
											$hasil_analisa2 = str_replace($search, $replace, $hasil_analisa);
											$test = 'Parameter <sup> a)</sup>';
										?>	
											
											<?php if($keterangan != '-'){ ?>
											<tr>
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! $i!!}</div></td>	
												<td><div style='font-size: 7.5pt; font-weight: normal;text-align: left;'><?php echo $keterangan;?></div></td>
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! $satuan!!}</div></td>	
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! nl2br($standart) !!}</div></td>								
												<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! nl2br($hasil_analisa2) !!}</div></td>
												<td><div style='font-size: 7.5pt; font-weight: normal;text-align: left;'>{!! $metode_uji!!}</div></td>
											</tr>
											<?php }else{} ?>
											<?php
											$i++;
											}
										}
									?>
								</table>
							</div>

							<?php if($jumlah_pendukung <= 120){ ?>
								
										<table style="width:100%;font-size: 7pt;" width="100%" cellpadding="0" cellspacing="0">
											<tr>
												<td colspan="2">
													<br>
													<div style="text-align:justify;padding-left:12px; font-size: 7.5pt; font-weight: normal;width:700px;">
														<b>Keterangan</b> / <span class="text-en">Description</span>  : <br>{{ $kodesample }} : {{ $ket_sample2 }}<br><?php echo $ket_standart; ?><br>
														
														@if($titik != '-')
														@if($titik2 != '-')
														<?php $titik = 'LAT: '.$titik.' LOT: '.$titik2; ?>
													@else
														<?php $titik = $titik; ?>
													@endif
													<br>{{$titik}},&nbsp;
														
														@endif
														
				
														
														@if($cekakre > 0)												
															<sup> a) </sup>Tidak Terakreditasi, &nbsp;
														@endif
														
														
														@if($ceksubkon > 0)												
															<sup> c) </sup>Tersubkon<br>
														@endif
														
														<br><b>Acuan</b> / <span class="text-en">Standard</span> : {{ $acuan }}
														<br>{{ $kl_name_metode }}
														<br>
													</div>
												</td>
											</tr>
											<tr>
												<td>	
													<?php if($jabatan_kiri != null){ ?>
														<div style="text-align: center; font-size: 10pt; font-weight: bold;">SALINAN<br><i>Copy</i><br>{{$jabatan_kiri}}  <br><i>{{$jabatan_inggris_kiri}}<br>{{$singkatan}}  </i></div>
													<?php } ?>
												</td>
												<td>
													<div style="text-align: center; font-size: 10pt; font-weight: bold;">SALINAN<br><i>Copy</i><br>{{$jabatan_kanan}}  <br><i>{{$jabatan_inggris_kanan}}<br>{{$singkatan}}  </i></div>
												</td>
											</tr>
											<tr>
												<td>	
													<?php if($nama_kiri != null){ ?>
														
														<p style="font-size: 10pt; text-align: center; font-weight: bold;"><img height="70" width="70" src="data:image/png;base64,{{ DNS2D::getBarcodePNG($url,'QRCODE') }}" alt="barcode" /></p>
														<div style="font-size: 10pt; text-align: center; font-weight: bold;"><p >{{$nama_kiri}}</p></div>
													<?php } ?>
												</td>
												<td>	  
													
														<p style="font-size: 10pt; text-align: center; font-weight: bold;"><img height="70" width="70" src="data:image/png;base64,{{ DNS2D::getBarcodePNG($url,'QRCODE') }}" alt="barcode" /></p>
													<div style="font-size: 10pt; text-align: center; font-weight: bold;"><p >{{$nama_kanan}}</p></div>
												</td>
											</tr>   
											<tr>
												<td colspan="2">
													<div style="text-align:left;padding-left:20px; font-size: 9pt; font-weight:normal;">
													<b>Tembusan</b> / <span class="text-en">Copy To</span> :<br>
												{{ $tembusan_1 }}<br>
												{{ $tembusan_2 }}<br>                   
													
													</div>
												</td>
											</tr>   
										</table>
										<div style="position: fixed;bottom: 0px;width: 100%;">
											<div style="position: relative;width: 100%;">
												<label style="font-size: 7pt;float: right;margin-right: 25px;">{{ $footnote }}</label>
												<br>
												<!-- <hr style="margin-top: -20px;height: 3px;"> -->
												
												<img alt="" src="<?php echo public_path($footer); ?>" style="width: 100%; height: 80px;">											
											</div>
										</div>
							<?php }else{ ?>
								<div style="position: fixed;bottom: 0px;width: 100%;">
									<div style="position: relative;width: 100%;">
										<label style="font-size: 7pt;float: right;margin-right: 25px;">{{ $footnote }}</label>
										<br>
										<!-- <hr style="margin-top: -20px;height: 3px;"> -->
										
											<img alt="" src="<?php echo public_path($footer); ?>" style="width: 100%; height: height: 80px;">	
										
									</div>
								</div>
							<?php } ?>
						</div>
					</div>
				<?php } ?>
				<?php } ?>
			<!-- end -->

			<!-- lampiran -->
				@if($lampiran != null && count($lampiran) > 0 && $lampiran)
					<div style='page-break-before: always;'>
					@if($kop_lampiran != 'kosong')	
					<img alt="" src="<?php echo public_path($kop_lampiran); ?>" style="width: 100%; height: 150px; margin-right: 70px; background-color: white;">
					@endif
						<center>
							<h1>LAMPIRAN</h1>
							@foreach($lampiran as $l)
								<img alt="" src="<?php echo public_path('UJI/'.$l->file_name); ?>" style="width: 300px;margin-left: 25px;"> <br>
							@endforeach
						</center>
					</div>
				@endif
			<!-- end -->

        </main>
    </body>
</html>
