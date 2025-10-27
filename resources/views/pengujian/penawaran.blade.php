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

        .uang {
            text-align: right;
            font-weight: bold;
        }

        .header {
            font-size: 16px;
            text-align: center;
            font-weight: bold;
        }

        .fontStyle {
            font-family: arial;
        }

        .button1 {
            background-color: #4CAF50;
        }

        /* Green */
        .button2 {
            background-color: #008CBA;
        }

        /* Blue */
    </style>
</head>

<body>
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
    $keterangan = !empty($pengajuan->ket_pengujian) ? $pengajuan->ket_pengujian : '';
    $uraian = !empty($pengajuan->uraian_pengujian) ? $pengajuan->uraian_pengujian : '';
    $tgl_pengujian = !empty($pengajuan->created_at) ? date_format(date_create($pengajuan->tgl_pengujian), 'd-m-Y') : '';
    $tgl_penerimaan = !empty($pengajuan->created_at) ? date_format(date_create($pengajuan->created_at), 'd-m-Y H:i:s') : '';
    
    ?>
    <table align="center">
        <tr style="border-left: 1px;height=200px">
            <td>

                <div id="header" style="height:100px;">
                    @if ($kop)
                        <img alt="logo" src="<?php echo URL($kop); ?>"
                            style="width: 790px; height: 150px;margin-left:0px; background-color: white; vertical-align: middle;">
                    @endif
                </div>
            </td>
        </tr>
        <tr>
            <td>

                <table width="770" border="0" class="fontStyle">
                    <tr>
                        <td colspan="3" style="white-space:nowrap" width="100%" align="left">
                            <div align="center"><b>
                                    <hr><br><br>Berita Acara Penerimaan
                                </b></div><br><br>
                        </td>
                    </tr>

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
            </td>
        </tr>
        <tr>
            <td>

                <table width="770" align="left" border="1"
                    style="border:1px solid black;border-collapse:collapse;" class="fontStyle">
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
                        echo '<tr>
                    	<td width="2%" style="padding-left: 10px;">c.</td><td width="20%" colspan="2">Sub Biaya Pengujian</td><td width="40%"></td><td width="20%"><div class="uang"> Rp. ' .
                            number_format($sub_bayar, 0, ',', '.') .
                            '</div></td>
                    	</tr>';
                    
                        $total_bayar = $total_bayar + $sub_bayar;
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
        <tr>
            <td>
                <table width="770" border="0" class="fontStyle">
                    <tr>
                        <td colspan="4">

                        </td>
                        <td colspan="1">
                            <div align="right">
                                <p>
                                    <b>
                                        <?php //echo $datasatker->singkatan;
                                        ?>
                                        {{-- ,  --}}
                                        <?php //echo $tgl_penerimaan;
                                        ?>
                                    </b>
                                </p>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="4">
                        </td>
                        <td colspan="1">
                            <div align="right">
                                <p><b><?php echo $datasatker->singkatan; ?> , <?php echo $tgl_penerimaan; ?></b></p>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="4">
                            <div align="left" style="margin-left:50px;">
                                <p><b>Menyerahkan</b></p>
                            </div>
                            <p>&nbsp;</p>
                            <p>&nbsp;</p>
                            <div align="left">
                                <p><b>(&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)</b>
                                </p>
                            </div>
                        </td>
                        <td style="text-align: center;">
                            <div align="right" style="margin-right:50px;">
                                <p><b>Menerima</b></p>
                            </div>
                            <p>&nbsp;</p>
                            <p>&nbsp;</p>

                            @if ($pengajuan->nama_ttd_penawaran != null)
                                <b>{{ $pengajuan->nama_ttd_penawaran }}<b>
                                    @else
                                        <div align="right">
                                            <p><b>({{ Auth::user()->name }})</b></p>
                                        </div>
                            @endif
                        </td>
                    </tr>
					<tr>
						<td colspan="4"></td>
						<td style="text-align: right;">
							<br>
							<br>
							<br>
							{{ $pengajuan->footnote->footnote }}
						</td>
					</tr>
                </table>
            </td>
        </tr>
    </table>
    </div>
</body>

</html>
