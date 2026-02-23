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
            margin: 5px;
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

        .table {
            width: 100%;
            margin-left: 15px;
            border-collapse: collapse;
            empty-cells: show;
        }

        .text-en {
            font-style: italic;
            font-weight: normal;
        }

        .text-title {
            text-align: center;
            font-size: 14pt;
        }

        .info-text {
            vertical-align: top;
            height: 1%;
        }

        .info-text-right {
            text-align: right;
        }

        /* .table-content-1, .table-content-1 th, .table-content-1 td{
    border: 1px solid black;
   } */
        .margin-left-25 {
            margin-left: 25px;
        }

        .margin-right-25 {
            margin-right: 25px;
        }

        table tr td {
            font-size: 7.5pt;
            font-weight: bold;
            padding-left: 5px;
            padding-right: 2px;
        }

        table tr th {
            font-size: 7.5pt;
            vertical-align: middle;
            text-align: center;
        }

        .table-content-2,
        .table-content-2 th,
        .table-content-2 td {
            border: 1px solid black;
        }

        table#tabel-hasil {
            width: 90%;
            margin-left: 30px;
            padding: 10px;
        }

        table#tabel-hasil tr th {
            border: 1px solid black;
        }

        table#tabel-hasil tr td {
            border: 1px solid black;
            vertical-align: middle;
            text-align: center;
        }
    </style>
</head>

<body>
    <?php
    use Carbon\Carbon;
    $no_pengajuan = !empty($pengajuan->id_pengajuan) ? $pengajuan->id_pengajuan : 0;
    $company_pengusul = !empty($pengajuan->nama_kontak_pengusul) ? $pengajuan->nama_kontak_pengusul : '';
    $alamat_company_pengusul = !empty($pengajuan->alamat_kontak_pengusul) ? $pengajuan->alamat_kontak_pengusul : '';
    $company_laporan = !empty($pengajuan->company_laporan) ? $pengajuan->company_laporan : '';
    $alamat_company_laporan = !empty($pengajuan->alamat_company_laporan) ? $pengajuan->alamat_company_laporan : '';
    $id_satker = !empty($pengajuan->id_satker) ? $pengajuan->id_satker : '';
    $nama = strtoupper($datasatker->nama_satker);
    $singkatan = !empty($datasatker->singkatan) ? $datasatker->singkatan : '';
    $alamat = strtoupper($datasatker->alamat);
    $email = !empty($pengajuan->email) ? $pengajuan->email : '';
    $website = !empty($pengajuan->website) ? $pengajuan->website : '';
    
    $no_berita_acara = !empty($pengajuan->no_berita_acara) ? $pengajuan->no_berita_acara : '';
    $ket_pengujian = !empty($pengajuan->ket_pengujian) ? $pengajuan->ket_pengujian : '';
    $uraian_pengujian = !empty($pengajuan->uraian_pengujian) ? $pengajuan->uraian_pengujian : '';
    $merk_sample = !empty($sample->ket_sample) ? $sample->ket_sample : '';
    
    $lhunote = !empty($pengajuan->lhunote) ? $pengajuan->lhunote : '';
    $lhuno = !empty($pengajuan->kode_lhu) ? $pengajuan->kode_lhu : '';
    $kesimpulan = !empty($pengajuan->lhu_simpul) ? $pengajuan->lhu_simpul : '';
    $ttd_lhu = !empty($pengajuan->nama_ttd) ? $pengajuan->nama_ttd : '';
    //$tgl_ttd                    = date_format(date_create($sample->tgl_ttd), 'd-m-Y');
    $tgl_ttd = !empty($sample->tglttd) ? date_format(date_create($sample->tglttd), 'd-m-Y') : '';
    $sampleno = !empty($sample->kode_sample) ? $sample->kode_sample : '';
    $kl_nomor = !empty($sample->kl_nomor) ? $sample->kl_nomor : '';
    $kl_pabrik = !empty($sample->kl_pabrik) ? $sample->kl_pabrik : '';
    $kl_tipe = !empty($sample->kl_tipe) ? $sample->kl_tipe : '';
    $kl_seri = !empty($sample->kl_seri) ? $sample->kl_seri : '';
    $kl_kapasitas = !empty($sample->kl_kapasitas) ? $sample->kl_kapasitas : '';
    $kl_resolusi = !empty($sample->kl_resolusi) ? $sample->kl_resolusi : '';
    $tgl_pengujian = !empty($pengajuan->tgl_pengujian) ? date_format(date_create($pengajuan->tgl_pengujian), 'd-m-Y') : '';
    $tgl_penerimaan = !empty($sample->tgl_terima) ? date_format(date_create($sample->tgl_terima), 'd-m-Y') : '';
    // $tgl_terima_sample = !empty($pengajuan->tgl_terima_sample) ? Carbon::parse($pengajuan->tgl_terima_sample)->locale('id')->day . ' ' . Carbon::parse($pengajuan->tgl_terima_sample)->locale('id')->monthName . ' ' . Carbon::parse($pengajuan->tgl_terima_sample)->locale('id')->year : '';
    // $tgl_kalibrasi = !empty($pengajuan->tgl_kalibrasi) ? Carbon::parse($pengajuan->tgl_kalibrasi)->locale('id')->day . ' ' . Carbon::parse($pengajuan->tgl_kalibrasi)->locale('id')->monthName . ' ' . Carbon::parse($pengajuan->tgl_kalibrasi)->locale('id')->year : '';
    
    $kl_name_standart = !empty($sample->kl_name_standart) ? $sample->kl_name_standart : '';
    $kl_val_standart = !empty($sample->kl_val_standart) ? $sample->kl_val_standart : '';
    $kl_name_metode = !empty($sample->kl_name_metode) ? $sample->kl_name_metode : '';
    $kl_val_metode = !empty($sample->kl_val_metode) ? $sample->kl_val_metode : '';
    $acuan = !empty($sample->acuan) ? $sample->acuan : '';
    $keterangan = !empty($sample->keterangan) ? $sample->keterangan : '';
    $kodesample = !empty($sample->kode_sample) ? $sample->kode_sample : '';
    
    $kode_lhu = DB::table('tbl_uji_sample')->where('sample_satker', $id_satker)->whereNotNull('kode_lhu')->latest()->first();
    
    $tgl_ana = DB::table('tbl_history_pengajuan')->where('id_pengajuan', $no_pengajuan)->where('urutan', 10)->latest()->first();
    $tgl_samp = DB::table('tbl_history_pengajuan')->where('id_pengajuan', $no_pengajuan)->where('urutan', 8)->latest()->first();
    
    $kode_lab = DB::table('tbl_uji_parameter')->join('tbl_laboratorium', 'tbl_laboratorium.id_koorlab', '=', 'tbl_uji_parameter.id_koorlab')->groupBy('tbl_uji_parameter.id_koorlab')->where('tbl_uji_parameter.id_pengajuan', $no_pengajuan)->first();
    // echo $kode_lab->kode_lab;
    $kode_lhu = $kode_lhu->kode_lhu;
    $tgl_analisis = date_format(date_create($tgl_ana->created_at),'d-m-Y');
    $tgl_analisis = App\Http\Controllers\DataPengajuanController::tglindo($tgl_analisis);
    $tgl_sampe = date_format(date_create($tgl_samp->created_at), 'd-m-Y');	
    $tgl_sampe = App\Http\Controllers\DataPengajuanController::tglindo($tgl_sampe);	
    
    $kan = !empty($pengajuan->kan) ? $pengajuan->kan : '';
    $url = URL('tte/verif/' . $sample->id_sample . '/' . $kodesample);
    $jumlah_param = count($param);
    
    $tanggal_penerbitan = Carbon::now()->locale('id')->day . ' ' . Carbon::now()->locale('id')->monthName . ' ' . Carbon::now()->locale('id')->year;
    
    ?>
    <!-- Define header and footer blocks before your content -->
    <!-- <header>
            Our Code World
        </header> -->

    <footer>
        <!-- <p style="font-size: 8pt;float: right;margin-top: -45px;margin-right: 10px;">{{ $footnote }}</p> -->
        <hr style="margin-top: -20px;height: 3px;">

        <?php if (@getimagesize(asset($footer))) {  ?>
        <!-- <div style="width: 100%; height: 100px; margin-right: 70px;margin-top: -30px; background-color: white;">&nbsp;</div> -->
        <!-- <img alt="" src="<?php //echo public_path($footer);
        ?>" style="width: 100%; height: 100px; margin-right: 70px;margin-top: -30px; background-color: white;"> -->
        <?php }else{ ?>
        <!-- <div style="width: 100%; height: 100px; margin-right: 70px;margin-top: -30px; background-color: white;">&nbsp;</div> -->
        <!-- <img alt="" src="<?php //echo asset('blank.png');
        ?>" style="width: 100%; height: 100px; margin-right: 70px;margin-top: -30px; background-color: white;"> -->
        <?php } ?>

    </footer>

    <!-- Wrap the content of your PDF inside a main tag -->
    <main>
        <div style="page-break-after: never;">

            @if ($watermark != 'kosong')
                <img src="<?php echo public_path($watermark); ?>" alt=""
                    style="width:500px;position:absolute;opacity:0.5;display: block;left: 15%;top: 45%;z-index: -2;">
            @endif

            <img alt="" src="<?php echo public_path($kop); ?>" style="width: 100%; height: 150px; margin-right: 70px; background-color: white;">
            <!-- <div style="width: 100%; height: 150px; margin-right: 70px;margin-top: -30px; background-color: white;">
                &nbsp;</div> -->


            <div>

                <div align="center">
                    <p class="text-title">
                        <span class="text-id" style="text-decoration: underline;">SERTIFIKAT KALIBRASI</span>
                        <br><span style="font-size: 8pt;" class="text-en">CALIBRATION CERTIFICATE</span>
                        <!-- <br><span style="font-size: 8pt;" class="text-en">$lhuno</span> -->
                    </p>
                </div>

                <!-- <div>
      <p style="text-decoration: underline;text-align: right;">
       <table style="posision: relative; float: right; margin-right: 25px;"  cellpadding="0" cellspacing="0">
        <tr>
         <td rowspan="2">WO:</td>
         <td style="font-size: 8pt;" class="text-en">$sampleno <hr></td>
        </tr>
        <tr>
         <td style="font-size: 8pt;" class="text-en">$kl_nomor</td>
        </tr>
       </table>
       <table style="posision: relative; float: left;"  cellpadding="0" cellspacing="0">
        <tr>
         <td>&nbsp;</td>
        </tr>
       </table>
      </p>
     </div>	 -->

                <table width="100%" cellpadding="0" cellspacing="0"
                    style="margin-top: 10px; margin-left: 25px;width: 95%;">
                    <tr>
                        <td colspan="3">
                            <p style="text-decoration: underline;margin-bottom: 0px;">IDENTITAS SERTIFIKAT /<span
                                    class="text-en">Certificate Identity</span> </p>
                        </td>
                    </tr>
                    <tr>
                        <td width="40%" class="info-text info-text-left">Nomor /<span class="text-en">Number</span>
                        </td>
                        <td width="2%" class="info-text">:</td>
                        <td class="info-text"><?php echo $lhuno; ?></td>
                    </tr>
                    <tr>
                        <td width="40%" class="info-text info-text-left ">Tanggal Penerbitan /<span
                                class="text-en">Date of Issued</span></td>
                        <td width="2%" class="info-text">:</td>
                        <td class="info-text">{{ $tanggal_penerbitan }}</td>
                    </tr>
                    <tr>
                        <td width="40%" class="info-text info-text-left ">Nomor Order /<span class="text-en">Received
                                Order Number</span></td>
                        <td width="2%" class="info-text">:</td>
                        <td class="info-text"><?php echo $no_berita_acara; ?></td>
                    </tr>
                    <tr>
                        <td width="40%" class="info-text info-text-left ">Kode Alat /<span class="text-en">Equipment
                                Code</span></td>
                        <td width="2%" class="info-text">:</td>
                        <td class="info-text"><?php echo $sampleno; ?></td>
                    </tr>
                    <tr>
                        <td width="40%" class="info-text info-text-left ">Nomor Kalibrasi /<span class="text-en">Calibration
                                Number</span></td>
                        <td width="2%" class="info-text">:</td>
                        <td class="info-text"><?php echo $kl_nomor; ?></td>
                    </tr>


                    <tr>
                        <td colspan="3">
                            <p style="text-decoration: underline;margin-bottom: 0px;">IDENTITAS ALAT /<span
                                    class="text-en">Equipment Identity</span> </p>
                        </td>
                    </tr>
                    <tr>
                        <td width="40%" class="info-text info-text-left ">Nama /<span class="text-en">Name</span>
                        </td>
                        <td width="2%" class="info-text">:</td>
                        <td class="info-text"><?php echo $merk_sample; ?></td>
                    </tr>
                    <tr>
                        <td width="40%" class="info-text info-text-left ">Pabrik Pembuat /<span
                                class="text-en">Manufacture</span></td>
                        <td width="2%" class="info-text">:</td>
                        <td class="info-text"><?php echo $kl_pabrik; ?></td>
                    </tr>
                    <tr>
                        <td width="40%" class="info-text info-text-left ">Tipe /<span class="text-en">Type</span>
                        </td>
                        <td width="2%" class="info-text">:</td>
                        <td class="info-text"><?php echo $kl_tipe; ?></td>
                    </tr>
                    <tr>
                        <td width="40%" class="info-text info-text-left ">Nomor Seri /<span class="text-en">Serial
                                Number</span></td>
                        <td width="2%" class="info-text">:</td>
                        <td class="info-text"><?php echo $kl_seri; ?></td>
                    </tr>
                    <tr>
                        <td width="40%" class="info-text info-text-left ">Kapasitas /<span
                                class="text-en">Capacity</span></td>
                        <td width="2%" class="info-text">:</td>
                        <td class="info-text"><?php echo $kl_kapasitas; ?></td>
                    </tr>
                    <tr>
                        <td width="40%" class="info-text info-text-left ">Resolusi /<span
                                class="text-en">Resolution</span></td>
                        <td width="2%" class="info-text">:</td>
                        <td class="info-text"><?php echo $kl_resolusi; ?></td>
                    </tr>
                    <tr>
                        <td width="40%" class="info-text info-text-left ">Tanggal Diterima Alat /<span
                                class="text-en">Date of Acceptance</span></td>
                        <td width="2%" class="info-text">:</td>
                        <td class="info-text"><?php echo $tgl_sampe; ?></td>
                    </tr>
                    <tr style="display: none;">
                        <td width="40%" class="info-text info-text-left ">Tanggal Kalibrasi /<span
                                class="text-en">Date of Calibration</span></td>
                        <td width="2%" class="info-text">:</td>
                        <td class="info-text"><?php echo $tgl_analisis; ?></td>
                    </tr>
                    <tr>
                        <td width="40%" class="info-text info-text-left ">Tempat Kalibrasi /<span
                                class="text-en">Place of Calibration</span></td>
                        <td width="2%" class="info-text">:</td>
                        <td class="info-text">{{ $sample->tempat_kalibrasi }}</td>
                    </tr>


                    <tr>
                        <td colspan="3">
                            <p style="text-decoration: underline;margin-bottom: 0px;">IDENTITAS PEMILIK /<span
                                    class="text-en">Owner Identity</span> </p>
                        </td>
                    </tr>
                    <tr>
                        <td width="40%" class="info-text info-text-left">Nama /<span class="text-en">Name</span>
                        </td>
                        <td width="2%" class="info-text">:</td>
                        <td class="info-text"><?php echo $company_laporan; ?></td>
                    </tr>
                    <tr>
                        <td width="40%" class="info-text info-text-left">Alamat /<span
                                class="text-en">Address</span></td>
                        <td width="2%" class="info-text">:</td>
                        <td class="info-text"><?php echo $alamat_company_laporan; ?></td>
                    </tr>


                    <tr>
                        <td colspan="3">
                            <p style="text-decoration: underline;margin-bottom: 0px;">IDENTITAS STANDARD /<span
                                    class="text-en">Standard Identity</span></p>
                        </td>
                    </tr>
                    <tr>
                        <td width="40%" class="info-text info-text-left">Nama /<span class="text-en">Name</span>
                        </td>
                        <td width="2%" class="info-text">:</td>
                        <td class="info-text"><?php echo $kl_name_standart; ?></td>
                    </tr>
                    <tr>
                        <td width="40%" class="info-text info-text-left">Ketertelusuran /<span
                                class="text-en">Traceability</span></td>
                        <td width="2%" class="info-text">:</td>
                        <td class="info-text"><?php echo $kl_val_standart; ?></td>
                    </tr>


                    <tr>
                        <td colspan="3">
                            <p style="text-decoration: underline;margin-bottom: 0px;">METODE KALIBRASI /<span
                                    class="text-en">Calibration Method</span></p>
                        </td>
                    </tr>
                    <tr>
                        <td width="40%" class="info-text info-text-left">Nama /<span class="text-en">Name</span>
                        </td>
                        <td width="2%" class="info-text">:</td>
                        <td class="info-text"><?php echo $kl_name_metode; ?></td>
                    </tr>
                    <tr>
                        <td width="40%" class="info-text info-text-left">Acuan /<span
                                class="text-en">References</span></td>
                        <td width="2%" class="info-text">:</td>
                        <td class="info-text">
                            <?php echo $kl_val_metode; ?></td>
                    </tr>

                    <!-- <tr><td colspan="3"></td></tr>
      <tr>
       <td width="40%" class="info-text info-text-left " style="text-decoration: underline;">PARAMETER KALIBRASI,<span class="text-en">Item of Calibrations</span> </td>
       <td width="2%" class="info-text">:</td>
       <td class="info-text">
         <?php
         // $info = '';
         // foreach($param as $p)
         // {
         // 	if($pengajuan->tarif_baru == 'tidak'){
         // 		$param2 = explode('->', $p->kriteria_uji);
         // 	}else{
         
         // 		$param2 = explode('|', $p->kriteria_uji);
         // 	}
         // 	$jml = count($param2);
         
         // 	if($jml == 4){
         // 		$param3 = $param2[3];
         // 	}elseif($jml == 3){
         // 		$param3 = $param2[2];
         // 	}elseif($jml == 2)
         // 	{
         // 		$param3 = $param2[1];
         // 	}
         // 	else{
         // 		$param3 = $param2[4];
         // 	}
         // 	$info = $info.', '.$param3;
         // }
         // echo substr($info, 2);
         ?>
       </td>
      </tr>	 -->

                    <tr>
                        <td colspan="3">&nbsp;</td>
                    </tr>
                    <tr>
                        <td width="40%" class="info-text info-text-left " style="text-decoration: underline;">
                            HASIL KALIBRASI /<span class="text-en">Result of Calibrations</span> </td>
                        <td width="2%" class="info-text">:</td>
                        <td class="info-text">Pada Halaman ke-2</td>
                    </tr>
                    <tr>
                        <td colspan="3">
                            <p style="text-align:left; font-size: 7.5pt; font-weight: bold;">
                                KETERANGAN : {{ $keterangan }}</p>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <?php if($jabatan_kiri != null){ ?>
                            <div style="text-align: center; font-size: 9pt; font-weight: bold;">{{ $jabatan_kiri }}
                                <br><i>{{ $jabatan_inggris_kiri }}<br>{{ $singkatan }} </i></div>
                            <?php } ?>
                        </td>
                        <td></td>
                        <td>
                            <div style="text-align: center; font-size: 9pt; font-weight: bold;">{{ $jabatan_kanan }}
                                <br><i>{{ $jabatan_inggris_kanan }}<br>{{ $singkatan }} </i></div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <?php if($nama_kiri != null && $logos == 'kosong'){ ?>
                                <p style="font-size: 9pt; text-align: center; font-weight: bold;"><img height="70"
                                        width="70"
                                        src="data:image/png;base64,{{ DNS2D::getBarcodePNG($url, 'QRCODE') }}"
                                        alt="barcode" /></p>
                                <div style="font-size: 9pt; text-align: center; font-weight: bold;">
                                    <p>{{ $nama_kiri }}</p>
                                </div>
                            <?php }elseif($nama_kiri == null && $logos != 'kosong'){ ?>
                            <div style="text-align: center; font-size: 9pt; font-weight: bold;">
                                <img alt="" src="<?php echo public_path($logos); ?>" style="width: 80px; height: 80px;">
                            <?php }else{ ?>
                            
                            <?php } ?>
                        </td>
                        <td></td>
                        <td>

                            <p style="font-size: 9pt; text-align: center; font-weight: bold;"><img height="70"
                                    width="70"
                                    src="data:image/png;base64,{{ DNS2D::getBarcodePNG($url, 'QRCODE') }}"
                                    alt="barcode" /></p>
                            <div style="font-size: 9pt; text-align: center; font-weight: bold;">
                                <p>{{ $nama_kanan }}</p>
                            </div>
                        </td>
                    </tr>
                </table>


            </div>

        </div>


    </main>
</body>

</html>
