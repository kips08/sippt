<html>

<head>
    <title>
        Surat Tugas
    </title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        .header {
            text-align: center;
        }

        .header img {
            width: 100px;
        }

        .header h1 {
            font-size: 18px;
            margin: 0;
        }

        .header p {
            margin: 0;
        }

        .content {
            margin-top: 20px;
        }

        .content p {
            margin: 5px 0;
        }

        .table-container {
            margin-top: 20px;
        }

        .table-container table {
            width: 100%;
            border-collapse: collapse;
        }

        .table-container table,
        th,
        td {
            border: 1px solid black;
        }

        .table-container th,
        td {
            padding: 8px;
            text-align: left;
        }

        .footer {
            margin-top: 40px;
        }

        .footer p {
            margin: 5px 0;
        }

        .footer-note {
            margin-top: 20px;
            text-align: left;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>
            <b>PENUNJUKAN DAN KESANGGUPAN TIM {{ Str::upper($grk->submission_type) }}</b>
        </h1>
    </div>
    <div class="content">
        <table>
            <tr>
            <tr>
                <td style="width: 40%; border: none;">Dari</td>
                <td style="border: none;">:</td>
                <td style="border: none;">{{ Str::title($grk->from_name) }} - Koordinator Lembagai Validasi Verifikasi
                </td>
            </tr>
            <tr>
                <td style="width: 40%; border: none;">Kepada</td>
                <td style="border: none;">:</td>
                <td style="border: none;">{{ Str::title($grk_team->nama ?? $grk_team->witness_name) }}</td>
            </tr>
            </tr>
        </table>

        <br>
        <h4 style="text-align: center">ISI</h4>
        <br>

        <p>Untuk pelaksanaan {{ $grk->submission_type }}, kami menunjuk Saudara menjadi Tim {{ $grk->submission_type }}
        </p>
        <p style="margin-left: 20px">Pada : </p>
        <table style="margin-left: 10px; border: none;">
            <tr>
                <td style="width: 10%; border: none;">Nama Perusahaan</td>
                <td style="width: 5%; border: none;">:</td>
                <td style="border: none;">{{ $grk->nama_perusahaan }}</td>
            </tr>
            <tr>
                <td style="width: 10%; border: none;">Alamat</td>
                <td style="width: 5%; border: none;">:</td>
                <td style="border: none;">{{ $grk->alamat }}</td>
            </tr>
            <tr>
                <td style="width: 10%; border: none;">Lingkup</td>
                <td style="width: 5%; border: none;">:</td>
                <td style="border: none;">
                    @if (count($grk->bt_pelaporan) > 0)
                        <ul>
                            @foreach ($grk->bt_pelaporan as $bt)
                                <li>
                                    {{ $bt }}
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p>-</p>
                    @endif
                </td>
            </tr>
            <tr>
                <td style="width: 40%; border: none;">Kriteria Standar/Program</td>
                <td style="border: none;">:</td>
                <td style="border: none;">{{ Str::title($grk->submission_type) }} - {{ $grk->kriteria }}</td>
            </tr>
            <tr>
                <td style="width: 40%; border: none;">Waktu Pelaksanaan</td>
                <td style="border: none;">:</td>
                <td style="border: none;">{{ $grk->tgl_mulai_perbaikan }} s/d {{ $grk->tgl_selesai_perbaikan }}</td>
            </tr>
        </table>
    </div>

    @if (Auth::user()->id == $grk->from_id)
        <div class="footer">
            <table style="width: 100%;">
                <tr style="border: none;">
                    <td style="border: none;width: 50%"></td>
                    <td style="border: none;width: 50%">
                        <p>
                            {{ Str::title($grk->alamat_satker) }}, {{ $grk->tanggal }}
                        </p>
                        <br>
                        <br>
                        <br>
                        <br>
                        <p style="text-align: center">
                            {{ $grk->from_name }}
                        </p>
                    </td>
                </tr>
            </table>
        </div>

        <hr>

        <p>1. Saya menyatakan {{ $grk->approve_desc }} ditunjuk sebagai Tim {{ $grk->submission_type }}</p>
        <p>2. Saya menyatakan {{ $grk->first_time_desc }} layanan konsultansi terkait
            penyiapan atau
            penyajian klaim informasi lingkungan terhadap perusahaan ini dalam 2 (dua) tahun terakhir.</p>
        <div class="footer">
            <table style="width: 100%;">
                <tr style="border: none;">
                    <td style="border: none;width: 50%"></td>
                    <td style="border: none;width: 50%">
                        <p>
                            {{ Str::title($grk->alamat_satker) }}, {{ $grk->tanggal_approve }}
                        </p>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <p style="text-align: center">
                            {{ $grk_team->nama ?? $grk_team->witness_name }}
                        </p>
                    </td>
                </tr>
            </table>
        </div>
    @else
        <p>1. Saya menyatakan {{ $grk->approve_desc }} ditunjuk sebagai Tim {{ $grk->submission_type }}</p>
        <p>2. Saya menyatakan {{ $grk->first_time_desc }} layanan konsultansi terkait
            penyiapan atau
            penyajian klaim informasi lingkungan terhadap perusahaan ini dalam 2 (dua) tahun terakhir.</p>
        <div class="footer">
            <table style="width: 100%;">
                <tr style="border: none;">
                    <td style="border: none;width: 50%"></td>
                    <td style="border: none;width: 50%">
                        <p>
                            {{ Str::title($grk->alamat_satker) }}, {{ $grk->tanggal_approve }}
                        </p>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <p style="text-align: center">
                            {{ $grk_team->nama ?? $grk_team->witness_name }}
                        </p>
                    </td>
                </tr>
            </table>
        </div>
    @endif
</body>

</html>
