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
                FORMULIR PERMOHONAN VALIDASI GAS RUMAH KACA
            </h1>
        </div>
        <div class="section">
            <h2>
                I. INFORMASI ORGANISASI
            </h2>
            <table>
                <tr>
                    <td width="50%">
                        1. Nama Perusahaan
                    </td>
                    <td width="5%">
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
                        5. Nama Penanggungjawab Program Proyek
                    </td>
                    <td>
                        :
                    </td>
                    <td>
                        {{ $verifikasi->deskripsi_aktivitas }}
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
                    <td width="50%">
                        1. Batasan Proyek
                    </td>
                    <td width="5%">
                        :
                    </td>
                    <td>
                        {{ $verifikasi->bt_organisasi }}
                    </td>
                </tr>
                <tr>
                    <td>
                        2. Jenis Proyek GRK
                    </td>
                    <td>
                        :
                    </td>
                    <td>
                        @foreach (explode(',', $verifikasi->bt_jns_invetarisasi) as $inventarisasi)
                            <ul>
                                <li>{{ $inventarisasi }}</li>
                            </ul>
                        @endforeach
                    </td>
                </tr>
                <tr>
                    <td>
                        3. Periode Waktu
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
                        4. Kriteria Validasi
                    </td>
                    <td>
                        :
                    </td>
                    <td>
                        <input type="checkbox" {{ $verifikasi->kriteria == '14064-2' ? 'checked' : '' }} disabled />
                        14064-1
                        <br />
                        <input type="checkbox" {{ $verifikasi->kriteria != '14064-2' ? 'checked' : '' }} disabled />
                        Program GRK {{ $verifikasi->kriteria != '14064-2' ? $verifikasi->kriteria : '…………………' }}
                    </td>
                </tr>
                <tr>
                    <td>
                        5. Jumlah Fasilitas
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
                        6. Sumber/Source, Penyerap/Sink, dan/atau Penampung/Reservoir (SSR) GRK yang dikuantifikasi
                    </td>
                    <td>
                        :
                    </td>
                    <td>
                        {{ $verifikasi->sumber_grk }}
                    </td>
                </tr>
                <tr>
                    <td>
                        7. Jenis GRK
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
                                        {{ in_array('HFCS', $verifikasi->bt_jns_emisi) ? 'checked' : '' }} disabled>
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
                                        {{ in_array('PFCS', $verifikasi->bt_jns_emisi) ? 'checked' : '' }} disabled>
                                    PFC<sub>s</sub>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <input type="checkbox"
                                        {{ in_array('C2O', $verifikasi->bt_jns_emisi) ? 'checked' : '' }} disabled>
                                    C<sub>2</sub>O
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
                        8. Jumlah Emisi/Serapan GRK Proyek (kgCO<sub>2</sub>eq)
                    </td>
                    <td>
                        :
                    </td>
                    <td>
                        {{ $verifikasi->jumlah_emisi_serapan }}
                    </td>
                </tr>
                <tr>
                    <td>
                        9. Jumlah Emisi/Serapan GRK Baseline (kgCO<sub>2</sub>eq)
                    </td>
                    <td>
                        :
                    </td>
                    <td>
                        {{ $verifikasi->jumlah_emisi_serapan_baseline }}
                    </td>
                </tr>
                <tr>
                    <td>
                        10. Materialitas
                    </td>
                    <td>
                        :
                    </td>
                    <td>
                        {{ $verifikasi->materialitas }}%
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
                    <td>1. Apakah mempekerjakan konsultan dalam membantu mempersiapkan penyusunan proyek
                        pengurangan emisi/peningkatan serapan GRK?</td>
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
                    <td>2.Apakah pemilik proyek menyampaikan informasi terkait proyek GRK kepada pihak
                        eksternal?</td>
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
        <table style="float: right;">
            <tr>
                <td>
                    _______, {{ $verifikasi->tanggal_pengajuan }}
                    <br>
                    <p style="text-align: center">Pemohon</p>
                    <p style="text-align: center">{{ $verifikasi->nama_pelanggan }}</p>
                    <br>
                    <br>
                    <br>
                    <p style="text-align: center">...............................</p>
                </td>
            </tr>
        </table>
</body>

</html>
