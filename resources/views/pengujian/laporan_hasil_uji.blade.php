<!-- asli elektronik -->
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
			if($pengajuan->adendum == 5){
				$url = URL('tte/verif-adendum/'.$sample->id_sample.'/'.$kodesample);
			}else{
				$url = URL('tte/verif/'.$sample->id_sample.'/'.$kodesample);
			}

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
			$normal = collect($normal);
			$pendukung = collect($pendukung);

			$jumlah_param = $normal->count();
			$jumlah_pendukung = $pendukung->count();
			$jumlah_param_total = $jml_param > 0 ? $jml_param : 5;
			if($jumlah_pendukung == 0){
				$total_page = ceil($jumlah_param / $jumlah_param_total) + 1;
			}else{
				$total_page = ceil(($jumlah_param + $jumlah_pendukung) / $jumlah_param_total) + 2;
			}

			$search = array('<', '>');
			$replace = array('&lt;','&gt;');
        ?>
		@php
			if (!function_exists('mappingParam')) {
				function mappingParam($item, $search, $replace, $pengajuan){
					$param2 = $pengajuan->tarif_baru == 'tidak'
						? explode('->', $item->kriteria_uji)
						: explode('|', $item->kriteria_uji);

					$param3 = $param2[count($param2)-1] ?? '';

					$tampung = ($item->catatan_analis == '' || $item->catatan_analis == '-' || $item->catatan_analis == ',')
						? $param3
						: $item->catatan_analis;

					// Akreditasi & Subkon handling
					$str_tampung = str_replace($search,$replace,$tampung);
					
					if ($item->akreditasi == 1){
						$ket = $item->subkon == 1
							? $str_tampung.'<sup> c)</sup>'
							: $str_tampung;
					} else {
						$ket = $item->subkon == 1
							? $str_tampung.'<sup> a)</sup><sup> c)</sup>'
							: $str_tampung.'<sup> a)</sup>';
					}

					return [
						'keterangan' => $ket,
						'satuan'     => $item->satuan,
						'standart'   => str_replace($search,$replace,$item->standart),
						'hasil'      => str_replace($search,$replace,$item->hasil_analisa),
						'metode'     => $item->metode_uji,
					];
				}
			}
		@endphp
		@php
			if ($jumlah_pendukung > 0) {
				if ($jumlah_param >= $jumlah_pendukung) {
					// normal lebih banyak → normal dikurangi pendukung
					$normal_first = $normal->slice(0, max(0, $jumlah_param));
					$pendukung_first = $pendukung->slice(0, max(0, $jumlah_pendukung - 5));
				} else {
					// pendukung lebih banyak → pendukung dikurangi normal
					$normal_first = $normal->slice(0, max(0, $jumlah_pendukung - $jumlah_param));
					$pendukung_first = $pendukung->slice(0, max(0, $jumlah_pendukung - 5));
				}

				// SET groups untuk halaman normal
				$groups_normal = [
					'normal' => [
						'data' => $normal,
						'title' => 'PARAMETER UJI',
						'title_en' => 'Parameter',
						'max_page' => $jumlah_param_total
					]
				];

				// SET groups untuk halaman pendukung
				$groups_pendukung = [
					'pendukung' => [
						'data' => $pendukung,
						'title' => 'PARAMETER PENDUKUNG',
						'title_en' => 'Supporting Parameter',
						'max_page' => $jumlah_param_total
					]
				];

				// LAST PAGE untuk halaman normal
				$groups_normal_last = [
					'normal' => [
						'data' => collect([]), // normal tidak punya last
						'title' => 'PARAMETER UJI',
						'title_en' => 'Parameter',
						'max_page' => $jumlah_param_total
					]
				];

				// LAST PAGE untuk halaman pendukung
				$groups_pendukung_last = [
					'pendukung' => [
						'data' => collect([]), // 'data' => $pendukung->take(-5),
						'title' => 'PARAMETER PENDUKUNG',
						'title_en' => 'Supporting Parameter',
						'max_page' => $jumlah_param_total
					]
				];

			} else {

				// SET groups untuk halaman normal (tidak ada pendukung)
				$groups_normal = [
					'normal' => [
						'data' => $normal,
						'title' => 'PARAMETER UJI',
						'title_en' => 'Parameter',
						'max_page' => $jumlah_param_total
					]
				];

				// SET groups untuk halaman pendukung (kosong)
				$groups_pendukung = [
					'pendukung' => [
						'data' => collect([]),
						'title' => 'PARAMETER PENDUKUNG',
						'title_en' => 'Supporting Parameter',
						'max_page' => $jumlah_param_total
					]
				];

				// LAST PAGE untuk halaman normal
				$groups_normal_last = [
					'normal' => [
						'data' => collect([]), // 'data' => $normal->take(-5),
						'title' => 'PARAMETER UJI',
						'title_en' => 'Parameter',
						'max_page' => $jumlah_param_total
					]
				];

				// LAST PAGE untuk halaman pendukung (kosong)
				$groups_pendukung_last = [
					'pendukung' => [
						'data' => collect([]),
						'title' => 'PARAMETER PENDUKUNG',
						'title_en' => 'Supporting Parameter',
						'max_page' => $jumlah_param_total
					]
				];
			}

			$startNumber = 1;
			$pageCurrent = 2;
		@endphp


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

			@foreach($groups_normal as $key => $grp)
				@php
					$items = $grp['data'];

					// pastikan kita punya Collection (jika $items sudah Collection, ini tidak merubah isi)
					$itemsCollection = collect($items);

					// chunk sebagai Collection of Collections
					$chunks = $itemsCollection->chunk($grp['max_page']);

					$total_pages = $chunks->count();
				@endphp

				@foreach($chunks as $page_index => $chunk)
					<div style="page-break-after: {{ ($page_index + 1 == $total_pages && count($groups_pendukung['pendukung']['data']) == 0) ? 'never' : 'always' }}">

						{{-- Kop & Watermark --}}
						@if($watermark != 'kosong')
							<img src="{{ public_path($watermark) }}" style="width:500px;position:absolute;opacity:0.5;left: 15%;top: 45%;z-index:-2;">
						@endif
						@if($kop_lampiran != 'kosong')
							<img src="{{ public_path($kop_lampiran) }}" style="width:100%;height:150px;">
						@endif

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
								<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>{{ $pageCurrent }} dari {{ $total_page }}</div></td>
							</tr>
						</table>
						{{-- Table --}}
						<div class="margin-left-25 margin-right-25">
							<table style="width:100%;text-align: center;" width="100%" cellpadding="0" cellspacing="0" class="table-content-2">
								<tr>
									<th width="5%">NO</th>
									<th width="40%">{{ $grp['title'] }}<br><span class="text-en">{{ $grp['title_en'] }}</span></th>
									<th width="5%">SATUAN<br><span class="text-en">Unit</span></th>
									<th width="15%">PERSYARATAN / BAKU MUTU <span class="text-en">Requirements / Quality Standards</span></th>
									<th width="15%">HASIL UJI<br><span class="text-en">Result</span></th>
									<th width="20%">METODE UJI<br><span class="text-en">Method</span></th>
								</tr>

								@foreach($chunk as $i => $item)
									@php
										$map = mappingParam($item,$search,$replace,$pengajuan);
									@endphp
									@if($map['keterangan'] != '-')
									<tr style='font-size: 7.5pt; font-weight: normal;'>
										<td><div style='font-size: 7.5pt; font-weight: normal;'>{{ $startNumber++ }}</div></td>
										<td style="text-align:left"><div style='font-size: 7.5pt; font-weight: normal;'>{!! $map['keterangan'] !!}</div></td>
										<td><div style='font-size: 7.5pt; font-weight: normal;'>{{ $map['satuan'] }}</div></td>
										<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! nl2br($map['standart']) !!}</div></td>
										<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! nl2br($map['hasil']) !!}</div></td>
										<td style="text-align:left"><div style='font-size: 7.5pt; font-weight: normal;'>{{ $map['metode'] }}</div></td>
									</tr>
									@endif
								@endforeach
							</table>
						</div>
						@if($pageCurrent == $total_page)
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
											<div style="text-align: center; font-size: 10pt; font-weight: bold;"><br><i></i><br>{{$jabatan_kiri}}  <br><i>{{$jabatan_inggris_kiri}}<br>{{$singkatan}}  </i></div>
										<?php } ?>
									</td>
									<td>
										<div style="text-align: center; font-size: 10pt; font-weight: bold;"><br><i></i><br>{{$jabatan_kanan}}  <br><i>{{$jabatan_inggris_kanan}}<br>{{$singkatan}}  </i></div>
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
										@if($tembusan_1 != '' && $tembusan_2 != '')
										<b>Tembusan</b> / <span class="text-en">Copy To</span> :<br>
											{{ $tembusan_1 }}<br>
											{{ $tembusan_2 }}<br>
										@elseif($tembusan_1 != '' && $tembusan_2 == '')
										<b>Tembusan</b> / <span class="text-en">Copy To</span> :<br>
											{{ $tembusan_1 }}<br>
										@eleif($tembusan_1 == '' && $tembusan_2 != '')
										<b>Tembusan</b> / <span class="text-en">Copy To</span> :<br>
											{{ $tembusan_2 }}<br>
										@else
										@endif                  
										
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
						@else
							<div style="position: fixed;bottom: 0px;width: 100%;">
								<div style="position: relative;width: 100%;">
									<label style="font-size: 7pt;float: right;margin-right: 25px;">{{ $footnote }}</label>
									<br>
									
										<img alt="" src="<?php echo public_path($footer); ?>" style="width: 100%; height: height: 80px;">	
									
								</div>
							</div>
						@endif

					</div>
					@php 
						$pageCurrent++;
					@endphp
				@endforeach
			@endforeach
			
			@foreach($groups_normal_last as $key => $grp)
				@php
					$items = $grp['data'];

					// pastikan kita punya Collection (jika $items sudah Collection, ini tidak merubah isi)
					$itemsCollection = collect($items);

					// chunk sebagai Collection of Collections
					$chunks = $itemsCollection->chunk($grp['max_page']);

					$total_pages = $chunks->count();
				@endphp

				@foreach($chunks as $page_index => $chunk)
					<div>

						{{-- Kop & Watermark --}}
						@if($watermark != 'kosong')
							<img src="{{ public_path($watermark) }}" style="width:500px;position:absolute;opacity:0.5;left: 15%;top: 45%;z-index:-2;">
						@endif
						@if($kop_lampiran != 'kosong')
							<img src="{{ public_path($kop_lampiran) }}" style="width:100%;height:150px;">
						@endif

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
								<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>{{ $pageCurrent }} dari {{ $total_page }}</div></td>
							</tr>
						</table>

						{{-- Table --}}
						<div class="margin-left-25 margin-right-25">
							<table style="width:100%;text-align: center;" width="100%" cellpadding="0" cellspacing="0" class="table-content-2">
								<tr>
									<th width="5%">NO</th>
									<th width="40%">{{ $grp['title'] }}<br><span class="text-en">{{ $grp['title_en'] }}</span></th>
									<th width="5%">SATUAN<br><span class="text-en">Unit</span></th>
									<th width="15%">PERSYARATAN / BAKU MUTU <span class="text-en">Requirements / Quality Standards</span></th>
									<th width="15%">HASIL UJI<br><span class="text-en">Result</span></th>
									<th width="20%">METODE UJI<br><span class="text-en">Method</span></th>
								</tr>

								@foreach($chunk as $i => $item)
									@php
										$map = mappingParam($item,$search,$replace,$pengajuan);
									@endphp
									@if($map['keterangan'] != '-')
									<tr style='font-size: 7.5pt; font-weight: normal;'>
										<td><div style='font-size: 7.5pt; font-weight: normal;'>{{ $startNumber++ }}</div></td>
										<td style="text-align:left"><div style='font-size: 7.5pt; font-weight: normal;'>{!! $map['keterangan'] !!}</div></td>
										<td><div style='font-size: 7.5pt; font-weight: normal;'>{{ $map['satuan'] }}</div></td>
										<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! nl2br($map['standart']) !!}</div></td>
										<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! nl2br($map['hasil']) !!}</div></td>
										<td style="text-align:left"><div style='font-size: 7.5pt; font-weight: normal;'>{{ $map['metode'] }}</div></td>
									</tr>
									@endif
								@endforeach
							</table>
						</div>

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
										@if($tembusan_1 != '' && $tembusan_2 != '')
										<b>Tembusan</b> / <span class="text-en">Copy To</span> :<br>
											{{ $tembusan_1 }}<br>
											{{ $tembusan_2 }}<br>
										@elseif($tembusan_1 != '' && $tembusan_2 == '')
										<b>Tembusan</b> / <span class="text-en">Copy To</span> :<br>
											{{ $tembusan_1 }}<br>
										@eleif($tembusan_1 == '' && $tembusan_2 != '')
										<b>Tembusan</b> / <span class="text-en">Copy To</span> :<br>
											{{ $tembusan_2 }}<br>
										@else
										@endif                 
										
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
						</table>

					</div>
					@php 
						$pageCurrent++;
					@endphp
				@endforeach
			@endforeach

			<!-- Halaman Parameter Pendukung -->
			@foreach($groups_pendukung as $key => $grp)
				@php
					$items = $grp['data'];

					// pastikan kita punya Collection (jika $items sudah Collection, ini tidak merubah isi)
					$itemsCollection = collect($items);

					// chunk sebagai Collection of Collections
					$chunks = $itemsCollection->chunk($grp['max_page']);

					$total_pages = $chunks->count();
				@endphp

				@foreach($chunks as $page_index => $chunk)
					<div style="page-break-after: {{ ($page_index + 1 == $total_pages) ? 'never' : 'always' }}">

						{{-- Kop & Watermark --}}
						@if($watermark != 'kosong')
							<img src="{{ public_path($watermark) }}" style="width:500px;position:absolute;opacity:0.5;left: 15%;top: 45%;z-index:-2;">
						@endif
						@if($kop_lampiran != 'kosong')
							<img src="{{ public_path($kop_lampiran) }}" style="width:100%;height:150px;">
						@endif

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
								<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>{{ $pageCurrent }} dari {{ $total_page }}</div></td>
							</tr>
						</table>
						{{-- Table --}}
						<div class="margin-left-25 margin-right-25">
							<table style="width:100%;text-align: center;" width="100%" cellpadding="0" cellspacing="0" class="table-content-2">
								<tr>
									<th width="5%">NO</th>
									<th width="40%">{{ $grp['title'] }}<br><span class="text-en">{{ $grp['title_en'] }}</span></th>
									<th width="5%">SATUAN<br><span class="text-en">Unit</span></th>
									<th width="15%">PERSYARATAN / BAKU MUTU <span class="text-en">Requirements / Quality Standards</span></th>
									<th width="15%">HASIL UJI<br><span class="text-en">Result</span></th>
									<th width="20%">METODE UJI<br><span class="text-en">Method</span></th>
								</tr>

								@foreach($chunk as $i => $item)
									@php
										$map = mappingParam($item,$search,$replace,$pengajuan);
									@endphp
									@if($map['keterangan'] != '-')
									<tr style='font-size: 7.5pt; font-weight: normal;'>
										<td><div style='font-size: 7.5pt; font-weight: normal;'>{{ $startNumber++ }}</div></td>
										<td style="text-align:left"><div style='font-size: 7.5pt; font-weight: normal;'>{!! $map['keterangan'] !!}</div></td>
										<td><div style='font-size: 7.5pt; font-weight: normal;'>{{ $map['satuan'] }}</div></td>
										<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! nl2br($map['standart']) !!}</div></td>
										<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! nl2br($map['hasil']) !!}</div></td>
										<td style="text-align:left"><div style='font-size: 7.5pt; font-weight: normal;'>{{ $map['metode'] }}</div></td>
									</tr>
									@endif
								@endforeach
							</table>
						</div>

						@if($pageCurrent == $total_page)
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
											<div style="text-align: center; font-size: 10pt; font-weight: bold;"><br><i></i><br>{{$jabatan_kiri}}  <br><i>{{$jabatan_inggris_kiri}}<br>{{$singkatan}}  </i></div>
										<?php } ?>
									</td>
									<td>
										<div style="text-align: center; font-size: 10pt; font-weight: bold;"><br><i></i><br>{{$jabatan_kanan}}  <br><i>{{$jabatan_inggris_kanan}}<br>{{$singkatan}}  </i></div>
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
										@if($tembusan_1 != '' && $tembusan_2 != '')
										<b>Tembusan</b> / <span class="text-en">Copy To</span> :<br>
											{{ $tembusan_1 }}<br>
											{{ $tembusan_2 }}<br>
										@elseif($tembusan_1 != '' && $tembusan_2 == '')
										<b>Tembusan</b> / <span class="text-en">Copy To</span> :<br>
											{{ $tembusan_1 }}<br>
										@eleif($tembusan_1 == '' && $tembusan_2 != '')
										<b>Tembusan</b> / <span class="text-en">Copy To</span> :<br>
											{{ $tembusan_2 }}<br>
										@else
										@endif                  
										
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
						@else
							<div style="position: fixed;bottom: 0px;width: 100%;">
								<div style="position: relative;width: 100%;">
									<label style="font-size: 7pt;float: right;margin-right: 25px;">{{ $footnote }}</label>
									<br>
									
										<img alt="" src="<?php echo public_path($footer); ?>" style="width: 100%; height: height: 80px;">	
									
								</div>
							</div>
						@endif

					</div>
					@php 
						$pageCurrent++;
					@endphp
				@endforeach
			@endforeach

			@foreach($groups_pendukung_last as $key => $grp)
				@php
					$items = $grp['data'];

					// pastikan kita punya Collection (jika $items sudah Collection, ini tidak merubah isi)
					$itemsCollection = collect($items);

					// chunk sebagai Collection of Collections
					$chunks = $itemsCollection->chunk($grp['max_page']);

					$total_pages = $chunks->count();
				@endphp

				@if($items->count() > 0)
					@foreach($chunks as $page_index => $chunk)
						<div style="page-break-after: never;">

							{{-- Kop & Watermark --}}
							@if($watermark != 'kosong')
								<img src="{{ public_path($watermark) }}" style="width:500px;position:absolute;opacity:0.5;left: 15%;top: 45%;z-index:-2;">
							@endif
							@if($kop_lampiran != 'kosong')
								<img src="{{ public_path($kop_lampiran) }}" style="width:100%;height:150px;">
							@endif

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
									<td class="info-text "><div style='font-size: 10pt; font-weight: normal;'>{{ $pageCurrent }} dari {{ $total_page }}</div></td>
								</tr>
							</table>
							{{-- Table --}}
							<div class="margin-left-25 margin-right-25">
								<table style="width:100%;text-align: center;" width="100%" cellpadding="0" cellspacing="0" class="table-content-2">
									<tr>
										<th width="5%">NO</th>
										<th width="40%">{{ $grp['title'] }}<br><span class="text-en">{{ $grp['title_en'] }}</span></th>
										<th width="5%">SATUAN<br><span class="text-en">Unit</span></th>
										<th width="15%">PERSYARATAN / BAKU MUTU <span class="text-en">Requirements / Quality Standards</span></th>
										<th width="15%">HASIL UJI<br><span class="text-en">Result</span></th>
										<th width="20%">METODE UJI<br><span class="text-en">Method</span></th>
									</tr>

									@foreach($chunk as $i => $item)
										@php
											$map = mappingParam($item,$search,$replace,$pengajuan);
										@endphp
										@if($map['keterangan'] != '-')
										<tr style='font-size: 7.5pt; font-weight: normal;'>
											<td><div style='font-size: 7.5pt; font-weight: normal;'>{{ $startNumber++ }}</div></td>
											<td style="text-align:left"><div style='font-size: 7.5pt; font-weight: normal;'>{!! $map['keterangan'] !!}</div></td>
											<td><div style='font-size: 7.5pt; font-weight: normal;'>{{ $map['satuan'] }}</div></td>
											<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! nl2br($map['standart']) !!}</div></td>
											<td><div style='font-size: 7.5pt; font-weight: normal;'>{!! nl2br($map['hasil']) !!}</div></td>
											<td style="text-align:left"><div style='font-size: 7.5pt; font-weight: normal;'>{{ $map['metode'] }}</div></td>
										</tr>
										@endif
									@endforeach
								</table>
							</div>

							@if($pageCurrent == $total_page)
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
												<div style="text-align: center; font-size: 10pt; font-weight: bold;"><br><i></i><br>{{$jabatan_kiri}}  <br><i>{{$jabatan_inggris_kiri}}<br>{{$singkatan}}  </i></div>
											<?php } ?>
										</td>
										<td>
											<div style="text-align: center; font-size: 10pt; font-weight: bold;"><br><i></i><br>{{$jabatan_kanan}}  <br><i>{{$jabatan_inggris_kanan}}<br>{{$singkatan}}  </i></div>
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
											@if($tembusan_1 != '' && $tembusan_2 != '')
											<b>Tembusan</b> / <span class="text-en">Copy To</span> :<br>
												{{ $tembusan_1 }}<br>
												{{ $tembusan_2 }}<br>
											@elseif($tembusan_1 != '' && $tembusan_2 == '')
											<b>Tembusan</b> / <span class="text-en">Copy To</span> :<br>
												{{ $tembusan_1 }}<br>
											@eleif($tembusan_1 == '' && $tembusan_2 != '')
											<b>Tembusan</b> / <span class="text-en">Copy To</span> :<br>
												{{ $tembusan_2 }}<br>
											@else
											@endif                  
											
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
							@else
								<div style="position: fixed;bottom: 0px;width: 100%;">
									<div style="position: relative;width: 100%;">
										<label style="font-size: 7pt;float: right;margin-right: 25px;">{{ $footnote }}</label>
										<br>
										
											<img alt="" src="<?php echo public_path($footer); ?>" style="width: 100%; height: height: 80px;">	
										
									</div>
								</div>
							@endif

						</div>
						@php 
							$pageCurrent++;
						@endphp
					@endforeach
				@endif
			@endforeach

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
