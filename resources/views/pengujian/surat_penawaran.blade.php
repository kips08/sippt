<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Penawaran - BSPJI Palembang</title>
    <style>
        /* ---------------------------------------------------------------------- */
        /* DEFAULT STYLES (for Screen/View) */
        /* ---------------------------------------------------------------------- */
        body {
            font-family: 'Times New Roman', Times, serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4; /* Background abu-abu hanya untuk tampilan di layar */
        }

        .document-page {
            width: 210mm; /* A4 width */
            min-height: 297mm; /* A4 height */
            margin: 30px auto;
            padding: 15mm 10mm 15mm 20mm; /* Margins untuk tampilan di layar (Top, Right, Bottom, Left) */
            background-color: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); /* Shadow hanya untuk tampilan di layar */
        }

        /* ---------------------------------------------------------------------- */
        /* STYLES FOR PRINTING (@media print) */
        /* ---------------------------------------------------------------------- */
        @media print {
            body {
                background-color: white; /* Hapus background abu-abu saat cetak */
                margin: 0;
                padding: 0;
            }
            
            /* Atur dimensi dan margin A4 untuk setiap halaman/konten yang akan dicetak */
            .document-page {
                width: 210mm; /* Lebar A4 */
                height: 297mm; /* Tinggi A4 */
                margin: 0;
                padding: 15mm 10mm 15mm 20mm; /* Margins untuk tampilan di layar (Top, Right, Bottom, Left) */
                box-shadow: none; /* Hilangkan shadow saat dicetak */
                page-break-after: always; /* Pastikan setiap .document-page menjadi halaman baru */
                overflow: hidden; /* Mencegah konten melebihi batas halaman */
            }
            
            /* Pastikan elemen cetak menggunakan font Times New Roman */
            * {
                -webkit-print-color-adjust: exact; /* Untuk cetak warna latar belakang jika ada */
                print-color-adjust: exact;
                font-family: 'Times New Roman', Times, serif !important;
            }

            /* Hilangkan elemen yang tidak perlu, seperti URL */
            a[href]:after {
                content: none;
            }

            /* Header dan table cetak dengan baik */
            .header-kop, table {
                page-break-inside: avoid;
            }

            /* Nomor halaman pada lampiran */
            .document-page:last-child p:first-child {
                text-align: right;
            }
        }


        /* ---------------------------------------------------------------------- */
        /* LETTER & TABLE LAYOUT STYLES (Applies to both Screen & Print) */
        /* ---------------------------------------------------------------------- */
        .header-kop {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
            height: 100px;
            width: 100%;
        }

        .alamat {
            font-size: 10pt;
            margin-top: 5px;
        }

        .subject-info {
            margin-bottom: 20px;
            font-size: 11pt;
        }

        .subject-info div {
            padding: 2px 0;
        }

        .content-body {
            font-size: 12pt;
        }

        .content-body p {
            text-align: justify;
            text-indent: 0.5in;
            margin-bottom: 10px;
        }

        .tujuan {
            margin-bottom: 20px;
            text-indent: 0;
        }

        .tujuan strong {
            display: block;
            margin-top: 10px;
        }

        .salutation {
            margin-bottom: 20px;
            text-indent: 0;
        }

        .closing {
            margin-top: 30px;
            text-align: right;
            text-indent: 0;
        }

        .signature {
            margin-top: 50px;
            text-indent: 0;
        }

        .signature p {
            margin: 0;
            text-align: center;
        }

        .signature .nama-kepala {
            margin-top: 5px;
            font-weight: bold;
        }

        .tembusan {
            margin-top: 30px;
            font-size: 10pt;
            text-align: left;
            text-indent: 0;
        }

        .tembusan ol {
            margin: 5px 0 0 20px;
            padding: 0;
        }

        /* --- Page 2 Specific Styles (Attachment) --- */
        .page-header {
            text-align: center;
            margin-bottom: 20px;
            font-size: 12pt;
        }

        .page-header p {
            margin: 0;
        }

        .kepada {
            margin-bottom: 20px;
            font-size: 12pt;
            font-weight: bold;
        }

        /* table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 11pt;
        }

        th, td {
            border: 1px solid #000;
            padding: 5px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
            text-align: center;
        } */

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .sub-total-row td {
            font-weight: bold;
            text-align: right;
        }

        .grand-total-row td {
            font-weight: bold;
            background-color: #e6e6e6;
            text-align: right;
        }

        .ketentuan {
            font-size: 10pt;
        }
    </style>
</head>
    <?php
    $no_pengajuan = !empty($pengajuan->id_pengajuan) ? $pengajuan->id_pengajuan : 0;
    $acuan = !empty($pengajuan->acuan) ? $pengajuan->acuan : '';
    $periode = !empty($pengajuan->periode) ? $pengajuan->periode : 0;
    $jmlhari = !empty($pengajuan->jml_hari) ? (int) $pengajuan->jml_hari : 0;
    $qty_ppc = !empty($pengajuan->qty_ppc) ? (int) $pengajuan->qty_ppc : 0;
    $qty = !empty($pengajuan->qty_pengujian) ? (int) $pengajuan->qty_pengujian : '';
    $bsert = !empty($pengajuan->bsert) ? $pengajuan->bsert : 0;
    $type = !empty($pengajuan->type) ? $pengajuan->type : '';
    $spm = !empty($pengajuan->spm) ? $pengajuan->spm : '';
    $kode_uji = !empty($pengajuan->kode_uji) ? $pengajuan->kode_uji : '';
    $merek_sample = !empty($pengajuan->merek_sample) ? $pengajuan->merek_sample : '';
    $email = !empty($datasatker->email) ? $datasatker->email : '';
    $website = !empty($datasatker->website) ? $datasatker->website : '';
    $nama_satker = !empty($datasatker->nama_satker) ? $datasatker->nama_satker : '';
    
    $nama = !empty($pengajuan->nama_kontak_pengusul) ? $pengajuan->nama_kontak_pengusul : '';
    $alamat = !empty($pengajuan->alamat_kontak_pengusul) ? $pengajuan->alamat_kontak_pengusul : '';
    $nama_penerima = !empty($pengajuan->company_laporan) ? $pengajuan->company_laporan : '';
    $alamat_penerima = !empty($pengajuan->alamat_company_laporan) ? $pengajuan->alamat_company_laporan : '';

    $no_berita_acara = !empty($pengajuan->no_berita_acara) ? $pengajuan->no_berita_acara : '';
    $kode_pelanggan = !empty($pelanggan->kode_pelanggan) ? $pelanggan->kode_pelanggan : '';
    
    $sample_pengujian = !empty($pengajuan->sample_pengujian) ? $pengajuan->sample_pengujian : '';
    // $keterangan = !empty($pengajuan->ket_pengujian) ? $pengajuan->ket_pengujian : '';
    $uraian = !empty($pengajuan->uraian_pengujian) ? $pengajuan->uraian_pengujian : '';
    $tgl_pengujian = !empty($pengajuan->created_at) ? date_format(date_create($pengajuan->tgl_pengujian), 'd-m-Y') : '';
    $tgl_penerimaan = !empty($pengajuan->created_at) ? date_format(date_create($pengajuan->created_at), 'd-m-Y H:i:s') : '';
    
    ?>
<body>

    <div class="document-page">
        <div class="header-kop">
            @if ($kop)
                <img alt="logo" src="<?php echo URL($kop); ?>" style="width: 100%;">
            @endif
        </div>

        <div class="subject-info">
            <table style="border: 0px solid #000;float: left" cellpadding="0" cellspacing="0">
                <tr>
                    <td style="width: 10%;">Nomor</td>
                    <td style="width: 1%;">:</td>
                    <td style="width: 85%;">{{ $nomor_surat }}</td>
                </tr>
                <tr>
                    <td>Lampiran</td>
                    <td>:</td>
                    <td>1 (satu) lembar</td>
                </tr>
                <tr>
                    <td>Hal</td>
                    <td>:</td>
                    <td>{{ $hal_surat }}</td>
                </tr>            
            </table>
            <p style="text-indent: 0; float: right">{{ $datasatker->singkatan.', '.date('d F Y') }}</p>
        </div>
        <br><br><br><br>
        <div class="content-body">

            <div class="tujuan">
                Yth. {{ $pengajuan->nama_kontak_pengusul }}<br>
                di tempat
            </div>


            <p style="white-space: pre-line;width: 100%;">{{ $isi }}</p>


            <div class="signature">
                <div style="float: left; text-align: center; margin-left: 50px;">
                    <img height="70" width="70" src="data:image/png;base64,{{ DNS2D::getBarcodePNG('url url','QRCODE') }}" alt="barcode" />
                </div>
                <div style="float: right; text-align: center; margin-right: 50px;">
                    <p><center>{{ $tte->jabatan }}<br><i>{{ $tte->jabatan_inggris }}<br>{{ $datasatker->singkatan }}  </i></center></p>
                    <br>
                    <p class="nama-kepala">{{ $tte->nama }}</p>
                </div>
            </div>
            <br><br><br><br>

            <div class="tembusan">
                Tembusan :<br>
                <ol>
                    <li>{{ $tembusan_1 }}</li>
                    <li>{{ $tembusan_2 }}</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="document-page">

        <!-- <div class="page-header">
            [cite_start]<p><strong>Lampiran Surat</strong> [cite: 23]</p>
            [cite_start]<p>Nomor: B/726/BSPJI-Palembang/LP/VIII/2025 [cite: 23]</p>
            [cite_start]<p>Tanggal 14 Agustus 2025 [cite: 23]</p>
        </div>

        [cite_start]<p class="kepada">PT Surya Artha Sentosa [cite: 24]</p> -->

        <table width="770" border="0" class="fontStyle">

            <tr>
                <td width="25%">Kode Pelanggan</td>
                <td width="2%">:</td>
                <td width="80%"><b><?php echo $kode_pelanggan; ?></b></td>
            </tr>
            <tr>
                <td width="25%">Nama Pelanggan</td>
                <td width="2%">:</td>
                <td width="80%"><b><?php echo $nama; ?></b></td>
            </tr>
            <tr>
                <td width="25%">Alamat Pelanggan</td>
                <td width="2%">:</td>
                <td width="80%"><b><?php echo $alamat; ?></b></td>
            </tr>
            <tr>
                <td width="25%">Nama Penerima</td>
                <td width="2%">:</td>
                <td width="80%"><b><?php echo $nama_penerima; ?></b></td>
            </tr>
            <tr>
                <td width="25%">Alamat Penerima</td>
                <td width="2%">:</td>
                <td width="80%"><b><?php echo $alamat_penerima; ?></b></td>
            </tr>
            <tr>
                <td width="25%">Nomor Order</td>
                <td width="2%">:</td>
                <td width="80%"><b><?php echo $no_berita_acara; ?></b></td>
            </tr>
            @if($kode_uji != '03')
                <tr>
                    <td width="25%">Merek Sample</td>
                    <td width="2%">:</td>
                    <td width="80%"><b><?php echo $merek_sample; ?></b></td>
                </tr>
            @endif
            <tr>
                <td width="25%">SPM (Hari Kerja)</td>
                <td width="2%">:</td>
                <td width="80%"><b><?php echo $spm; ?></b></td>
            </tr>

        </table>

        <table width="770" align="left" border="1" style="border:1px solid black;border-collapse:collapse;" class="fontStyle">
            <tr style="background-color:#CCC;">
                <td width="2%" height="30">
                    <div class="header">No.</div>
                </td>
                <td width="78%" colspan="3">
                    <div class="header">Uraian</div>
                </td>
                <td width="20%">
                    <div class="header">Harga</div>
                </td>
            </tr>
            <?php
                    $total_bayar = 0;
                    $no = 1;
                    foreach ($sample as $sp) {
                        $param = DB::table('tbl_uji_parameter')->where('id_sample', $sp->id_sample)->get();
                        $sub_bayar = DB::table('tbl_uji_parameter')->select(DB::raw('sum(tarif_kriteria_uji) as jml'))->where('id_sample', $sp->id_sample)->first();
                        $sub_bayar = $sub_bayar->jml;
                        $lokas = $sp->lokasi;
                        if ($kode_uji != '03') {
                            $lokasi = !empty($sp->lokasi) ? 'Lokasi : '.$sp->lokasi : '';
                        }else{
                            $lokasi = !empty($sp->tempat_kalibrasi) ? 'Lokasi : '.$sp->tempat_kalibrasi : '';
                        }

                        echo '<tr style="border-bottom-style: double;">
                        <td width="2%" style="padding-left: 3px;">' .
                            $no++ .
                            '<td colspan="5" ><b>' .
                            ucwords($sp->ket_sample) .
                            '</b> <br>
                             ' . $lokasi . '
                            </td>
                    	</tr>
                    	<tr>
                    	<td width="2%" style="padding-left: 10px;">a.</td> <td width="20%" colspan="2">Parameter Uji</td>
                    	<td width="40%">';
                        //$info = '';
                        echo '<ol>';
                        foreach ($param as $p) {
                            echo '<li>' . $p->kriteria_uji . '</li>';
                            echo '<br>';
                        }
                        echo '</ol>';
                    
                        echo '</td>';
                        echo '<td width="20%">';
                        echo '<ol>';
                        foreach ($param as $p) {
                            $harga = 'Rp. ' . number_format($p->tarif_kriteria_uji, 0, ',', '.') . '';
                            echo '<li>' . $harga . '</li>';
                            echo '<br>';
                        }
                        echo '</ol>';
                        echo '</td>';
                    
                        echo '<tr>
                    	<td width="2%" style="padding-left: 10px;">b.</td><td width="20%" colspan="2">Acuan Peraturan</td><td width="40%">' .
                            $acuan .
                            '</td><td width="20%"></td>
                    	</tr>';
                        // echo '<tr>
                    	// <td width="2%" style="padding-left: 10px;">c.</td><td width="20%" colspan="2">Sub Biaya Pengujian</td><td width="40%"></td><td width="20%"><div class="uang"> Rp. ' .
                        //     number_format($sub_bayar, 0, ',', '.') .
                        //     '</div></td>
                    	// </tr>';
                    
                        $total_bayar = $total_bayar + $sub_bayar;
                        // $total_bayar = $total_bayar;
                    }
                    if ($type == 03) {
                        $diskon = 25;
                    } else {
                        $diskon = 0;
                    }
                    $total_bayar = $total_bayar;
                    // $total_bayar = $total_bayar - ($diskon / 100) * $total_bayar;
                    $total = $total_bayar + $bsert;
                    // echo '<tr>
                    // 	<td width="20%" colspan="4">Diskon.</td>
                    // 	<td width="20%"><div class="uang">' .
                    //     $diskon .
                    //     '%</div></td>
                    // 	</tr>';
                    // echo '<tr>
                    // <td width="20%" colspan="4">Total Biaya Pengujian</td>
                    // <td width="20%"><div class="uang">Rp. '.number_format($total_bayar,0,',','.').'</div></td>
                    // </tr>';
                    // echo '<tr>
                    // <td width="20%" colspan="4">Biaya Sertifikat</td><td width="20%"><div class="uang">Rp. '.number_format($bsert,0,',','.').'</div></td>
                    // </tr>';
                    echo '<tr>
                    	<td width="20%" colspan="4">Total Biaya Keseluruhan</td>
                    	<td width="20%"><div class="uang">Rp. ' .
                        number_format($total, 0, ',', '.') .
                        '</b></td>
                    	</tr>';
                    ?>
        </table>
        <br><br><br><br><br>
        <br><br><br><br><br>
        <br><br>

        <div class="ketentuan">
            <p style="white-space: pre-line;width: 100%;text-align: left"><b>Ket:</b></p>
            <p style="white-space: pre-line;width: 100%;">{{ $keterangan }}</p>
        </div>

        <div class="signature">
            <div style="float: left; text-align: center; margin-left: 50px;">
                <img height="70" width="70" src="data:image/png;base64,{{ DNS2D::getBarcodePNG('url url','QRCODE') }}" alt="barcode" />
            </div>
            <div style="float: right; text-align: center; margin-right: 50px;">
                <p><center>{{ $tte->jabatan }}<br><i>{{ $tte->jabatan_inggris }}<br>{{ $datasatker->singkatan }}  </i></center></p>
                <br>
                <p class="nama-kepala">{{ $tte->nama }}</p>
            </div>
        </div>
    </div>

</body>
</html>