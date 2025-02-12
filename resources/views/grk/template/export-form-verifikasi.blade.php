<html>

<head>
    <title>
        Formulir Permohonan Verifikasi Gas Rumah Kaca
    </title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
    <style>
        @page {
            margin-top: 50px;
        }

        #header {
            position: fixed;
            top: -50px;
            left: 0px;
            right: 0px;
            padding: 10px;
            text-align: center;
            font-weight: bold;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #ffffff;
        }

        .container {
            width: 80%;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header img {
            width: 100px;
        }

        .header h1 {
            font-size: 18px;
            margin: 10px 0;
        }

        .section {
            margin-bottom: 20px;
        }

        .section h2 {
            font-size: 16px;
            margin-bottom: 10px;
        }

        .section table {
            width: 100%;
            border-collapse: collapse;
        }

        .section table td {
            padding: 5px;
            vertical-align: top;
        }

        .section table td input[type="text"] {
            width: 100%;
            padding: 5px;
            box-sizing: border-box;
        }

        .section table td input[type="checkbox"] {
            margin-right: 5px;
        }

        .footer {
            text-align: right;
            font-size: 12px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            {{-- <img alt="Logo Lembaga Validasi Verifikasi BBKBP" height="100"
                src="https://storage.googleapis.com/a1aa/image/RYG3uSJfUDVOXyO5LtbKdpGbhit6KcYKRPyxfWAj1hiWw3HUA.jpg"
                width="100" /> --}}
            <h1>
                FORMULIR PERMOHONAN VERIFIKASI GAS RUMAH KACA
            </h1>
        </div>
        <div class="section">
            <h2>
                I. INFORMASI ORGANISASI
            </h2>
            <table>
                <tr>
                    <td>
                        1. Nama Perusahaan
                    </td>
                    <td>
                        :
                    </td>
                    <td>
                        {{ $verifikasi->nama_pelanggan }}
                    </td>
                </tr>
                <tr>
                    <td>
                        2. Alamat
                    </td>
                    <td>
                        :
                    </td>
                    <td>
                        {{ $verifikasi->alamat_pelanggan }}
                    </td>
                </tr>
                <tr>
                    <td>
                        3. Nama Pemilik
                    </td>
                    <td>
                        :
                    </td>
                    <td>
                        {{ $verifikasi->nama_pemilik }}
                    </td>
                </tr>
                <tr>
                    <td>
                        4. Nama Pimpinan
                    </td>
                    <td>
                        :
                    </td>
                    <td>
                        {{ $verifikasi->nama_pimpinan }}
                    </td>
                </tr>
                <tr>
                    <td>
                        5. Nama Penanggungjawab Program
                    </td>
                    <td>
                        :
                    </td>
                    <td>
                        {{ $verifikasi->nama_pj }}
                    </td>
                </tr>
                <tr>
                    <td>
                        6. Jumlah Fasilitas
                    </td>
                    <td>
                        :
                    </td>
                    <td>
                        {{ $verifikasi->jumlah_fasilitas }}
                    </td>
                </tr>
                <tr>
                    <td>
                        7. Kriteria Verifikasi
                    </td>
                    <td>
                        :
                    </td>
                    <td>
                        <input type="checkbox" {{ $verifikasi->kriteria == '14064-1' ? 'checked' : '' }} disabled />
                        14064-1
                        <br />
                        <input type="checkbox" {{ $verifikasi->kriteria != '14064-1' ? 'checked' : '' }} disabled />
                        Lainnya {{ $verifikasi->kriteria != '14064-1' ? $verifikasi->kriteria : '…………………' }}
                    </td>
                </tr>
                <tr>
                    <td>
                        8. Periode Pelaporan
                    </td>
                    <td>
                        :
                    </td>
                    <td>
                        {{ $verifikasi->periode }}
                    </td>
                </tr>
                <tr>
                    <td>
                        9. Jumlah Karyawan
                    </td>
                    <td>
                        :
                    </td>
                    <td>
                        {{ $verifikasi->jumlah_karyawan }}
                    </td>
                </tr>
                <tr>
                    <td>
                        10. Deskripsi aktivitas perusahaan
                    </td>
                    <td>
                        :
                    </td>
                    <td>
                        <p>{{ $verifikasi->deskripsi_aktivitas }}</p>
                    </td>
                </tr>
            </table>
        </div>
        <div class="section">
            <h2>
                II. INFORMASI LINGKUP
            </h2>
            <table>
                <tr>
                    <td>
                        1. Batasan Organisasi (organizational boundary)
                    </td>
                    <td>
                        :
                    </td>
                    <td>
                        <input type="checkbox"
                            {{ $verifikasi->bt_organisasi == 'Pendekatan kendali (operational control)' ? 'checked' : '' }}
                            disabled />
                        Pendekatan kendali (operational control)
                        <br />
                        <input type="checkbox"
                            {{ $verifikasi->bt_organisasi == 'Pendekatan saham (equity share control)' ? 'checked' : '' }}
                            disabled />
                        Pendekatan saham (equity share control)
                    </td>
                </tr>
                <tr>
                    <td>
                        2. Batasan Pelaporan (reporting boundary)
                    </td>
                    <td>
                        :
                    </td>
                    <td>
                        @foreach (explode(',', $verifikasi->bt_pelaporan) as $pelaporan)
                            <ul>
                                <li>{{ $pelaporan }}</li>
                            </ul>
                        @endforeach
                    </td>
                </tr>
                <tr>
                    <td>
                        3. Jenis Inventarisasi GRK
                    </td>
                    <td>
                        :
                    </td>
                    <td>
                        @foreach (explode(',', $verifikasi->bt_jns_invetarisasi) as $invetarisasi)
                            <ul>
                                <li>{{ $invetarisasi }}</li>
                            </ul>
                        @endforeach
                    </td>
                </tr>
                <tr>
                    <td>
                        4. Jenis Emisi/Serapan GRK
                    </td>
                    <td>
                        :
                    </td>
                    <td>
                        <table>
                            <tr>
                                <td>
                                    <input type="checkbox"
                                        {{ in_array('CO2', $verifikasi->bt_jns_emisi) ? 'checked' : '' }} disabled>
                                    CO<sub>2</sub>
                                </td>
                                <td>
                                    <input type="checkbox"
                                        {{ in_array('HFCs', $verifikasi->bt_jns_emisi) ? 'checked' : '' }} disabled>
                                    HFC<sub>s</sub>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <input type="checkbox"
                                        {{ in_array('CH4', $verifikasi->bt_jns_emisi) ? 'checked' : '' }} disabled>
                                    CH<sub>4</sub>
                                </td>
                                <td>
                                    <input type="checkbox"
                                        {{ in_array('PFCs', $verifikasi->bt_jns_emisi) ? 'checked' : '' }} disabled>
                                    PFC<sub>s</sub>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <input type="checkbox"
                                        {{ in_array('N2O', $verifikasi->bt_jns_emisi) ? 'checked' : '' }} disabled>
                                    N<sub>2</sub>O
                                </td>
                                <td>
                                    <input type="checkbox"
                                        {{ in_array('SF6', $verifikasi->bt_jns_emisi) ? 'checked' : '' }} disabled>
                                    SF<sub>6</sub>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td>
                        5. Sumber Emisi GRK
                    </td>
                    <td>
                        :
                    </td>
                    <td>
                    </td>
                </tr>
                <tr>
                    <td colspan="3">
                        <p>
                            <i>
                                Lengkapi tabel berikut, apabila terdapat sub-kategori yang tidak dikuantifikasi, mohon
                                untuk memberikan justifikasi pada kolom yang disediakan.
                            </i>
                        </p>

                        <table style="border: 1px solid black;">
                            <thead id="header">
                                <tr>
                                    <th style="border: 1px solid black; font-size: 10px;">Kategori dan Sub Kategori</th>
                                    <th style="border: 1px solid black; font-size: 10px;">Sumber Emisi/Serapan</th>
                                    <th style="border: 1px solid black; font-size: 10px;">Jumlah Emisi/Serapan*(ton CO<sub>2</sub>e)</th>
                                    <th style="border: 1px solid black; font-size: 10px;">Justifikasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($verifikasi->emisi as $emisi)
                                    @if (in_array($emisi->code, ['1_1', '2_1', '3_1', '4_1', '5_1', '6_1']))
                                        <tr>
                                            <td colspan="4" style="border: 1px solid black; font-size: 10px;">
                                                @if ($emisi->code == '1_1')
                                                    <b>Kategori 1 Emisi dan Serapan GRK langsung</b>
                                                @elseif ($emisi->code == '2_1')
                                                    <b>Kategori 2 Emisi GRK tidak langsung dari energi yang diimpor</b>
                                                @elseif ($emisi->code == '3_1')
                                                    <b>Kategori 3 Emisi GRK tidak langsung dari transportasi</b>
                                                @elseif ($emisi->code == '4_1')
                                                    <b>Kategori 4 Emisi GRK tidak langsung dari produk yang digunakan
                                                        oleh organisasi</b>
                                                @elseif ($emisi->code == '5_1')
                                                    <b>Kategori 5 Emisi GRK tidak langsung yang terkait dengan
                                                        penggunaan produk organisasi</b>
                                                @elseif ($emisi->code == '6_1')
                                                    <b>Kategori 6 Emisi GRK tidak langsung dari sumber lain</b>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="border: 1px solid black; width: 30%; font-size: 10px;">{{ $emisi->kategori }}
                                            </td>
                                            <td style="border: 1px solid black; width: 30%; text-align: center; font-size: 10px;">
                                                {{ $emisi->emisi }}</td>
                                            <td style="border: 1px solid black; width: 10%; text-align: center; font-size: 10px;">
                                                {{ empty($emisi->jumlah) ? '-' : $emisi->jumlah }}</td>
                                            <td style="border: 1px solid black; width: 30%; font-size: 10px;">{{ $emisi->justifikasi ?? "-" }}
                                            </td>
                                        </tr>
                                    @else
                                        <tr>
                                            <td style="border: 1px solid black; width: 30%; font-size: 10px;">{{ $emisi->kategori }}
                                            </td>
                                            <td style="border: 1px solid black; width: 30%; text-align: center; font-size: 10px;">
                                                {{ $emisi->emisi }}</td>
                                            <td style="border: 1px solid black; width: 10%; text-align: center; font-size: 10px;">
                                                {{ empty($emisi->jumlah) ? '-' : $emisi->jumlah }}</td>
                                            <td style="border: 1px solid black; width: 30%; font-size: 10px;">{{ $emisi->justifikasi ?? "-" }}
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </td>
                </tr>
            </table>
        </div>
        <div class="section">
            <h2>
                III. INFORMASI TAMBAHAN
            </h2>
            <table>
                <tr>
                    <td>1. Apakah perusahaan telah mempekerjakan konsultan dalam membantu mempersiapkan inventarisasi
                        dan pelaporan emisi GRK perusahaan?</td>
                </tr>
                @if (!empty($verifikasi->konsultan_nama))
                    <tr>
                        <td style="border-bottom: 1px solid black;">Konsutlan {{ $verifikasi->konsultan_nama }}
                            Institusi
                            {{ $verifikasi->konsultan_institusi }}</td>
                    </tr>
                @else
                    <tr style="margin-bottom: 20px;">
                        <td style="border-bottom: 1px solid black;">Tidak Ada</td>
                    </tr>
                    <tr style="margin-bottom: 20px;">
                        <td style="border-bottom: 1px solid black;"><br></td>
                    </tr>
                    <tr style="margin-bottom: 20px;">
                        <td style="border-bottom: 1px solid black;"><br></td>
                    </tr>
                @endif
                <tr>
                    <td>2. Apakah perusahaan menyampaikan informasi terkait GRK kepada pihak eksternal? (Ya/Tidak). Jika
                        ya, tuliskan nama pihak eksternal tersebut.</td>
                </tr>
                @if (!empty($verifikasi->pihak_eksternal))
                    <tr>
                        <td style="border-bottom: 1px solid black;">{{ $verifikasi->pihak_eksternal }}</td>
                    </tr>
                @else
                    <tr style="margin-bottom: 20px;">
                        <td style="border-bottom: 1px solid black;">Tidak Ada</td>
                    </tr>
                    <tr style="margin-bottom: 20px;">
                        <td style="border-bottom: 1px solid black;"><br></td>
                    </tr>
                    <tr style="margin-bottom: 20px;">
                        <td style="border-bottom: 1px solid black;"><br></td>
                    </tr>
                @endif
            </table>
        </div>
        <div class="section">
            <h2>
                IV. INFORMASI KETERSEDIAAN DOKUMEN
            </h2>
            <table>
                <tr>
                    <td style="text-align: center; border: 1px solid black; align-content: center; width: 10%"
                        rowspan="2">
                        No
                    </td>
                    <td style="text-align: center; border: 1px solid black; align-content: center" rowspan="2">
                        Dokumen
                    </td>
                    <td style="text-align: center; border: 1px solid black; align-content: center" colspan="2">
                        Ketersediaan
                    </td>
                    <td style="text-align: center; border: 1px solid black; align-content: center" rowspan="2">
                        Keterangan (Judul dokumen, revisi, nomor dokumen, dll)
                    </td>
                </tr>
                <tr>
                    <td style="text-align: center; border: 1px solid black; align-content: center;">
                        Ada
                    </td>
                    <td style="text-align: center; border: 1px solid black; align-content: center;">
                        Tidak Ada
                    </td>
                </tr>
                @if (!empty($verifikasi->documents))
                    @foreach ($verifikasi->documents['ketersediaan'] as $document)
                        <tr>
                            <td style="border: 1px solid black; align-content: center; text-align: center;">
                                {{ $loop->iteration }}.</td>
                            <td style="border: 1px solid black; align-content: center">{{ $document->label }}</td>
                            <td style="border: 1px solid black; align-content: center; text-align: center;">
                                <input type="checkbox" {{ !empty($document->filename) ? 'checked' : '' }} disabled />
                            </td>
                            <td style="border: 1px solid black; align-content: center; text-align: center;">
                                <input type="checkbox" {{ empty($document->filename) ? 'checked' : '' }} disabled />
                            </td>
                            <td style="border: 1px solid black; align-content: center">{{ $document->keterangan }}</td>
                        </tr>
                    @endforeach
                @endif
            </table>

            <p>
                Kami yang bertanda tangan di bawah ini menyatakan bahwa semua data dan informasi dalam formulir
                permohonan ini telah dimuat secara lengkap dan bertanggung jawab penuh atas kebenaran data dan informasi
                yang diberikan.
            </p>
        </div>
        <div style="float: right;">
            _______, {{ $verifikasi->tanggal_pengajuan }}
            <br>
            <p style="text-align: center">Pemohon</p>
            <p style="text-align: center">{{ $verifikasi->nama_pelanggan }}</p>
            <br>
            <br>
            <br>
            <p style="text-align: center">...............................</p>
        </div>
</body>

</html>
