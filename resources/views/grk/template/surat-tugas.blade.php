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
            SURAT TUGAS
        </h1>
        <p>
            Nomor : {{ $grk->no_order }}
        </p>
    </div>
    <div class="content">
        <p>
            (Jabatan) memberikan tugas kepada :
        </p>
        <div class="table-container">
            <table>
                <tr>
                    <th>
                        No.
                    </th>
                    <th>
                        Nama
                    </th>
                    <th>
                        Jabatan dalam tim
                    </th>
                </tr>
                @foreach ($grk_team as $anggota)
                    <tr>
                        <td>
                            {{ $anggota->no }}
                        </td>
                        <td>
                            {{ $anggota->nama }}
                        </td>
                        <td>
                            {{ $anggota->jabatan }}
                        </td>
                    </tr>
                @endforeach
            </table>
        </div>
        <p>
            Untuk melaksanakan
        </p>

        <table style="margin-left: 20px; border: none;">
            <tr>
                <td style="width: 40%; border: none;">Kegiatan</td>
                <td style="border: none;">:</td>
                <td style="border: none;">{{ $grk->jns_uji }}</td>
            </tr>
            <tr>
                <td style="width: 40%; border: none;">Tempat</td>
                <td style="border: none;">:</td>
                <td style="border: none;">{{ $grk->tempat }}</td>
            </tr>
            <tr>
                <td style="width: 40%; border: none;">Alamat</td>
                <td style="border: none;">:</td>
                <td style="border: none;">{{ $grk->alamat }}</td>
            </tr>
            <tr>
                <td style="width: 40%; border: none;">Hari</td>
                <td style="border: none;">:</td>
                <td style="border: none;">{{ $grk->hari }}</td>
            </tr>
            <tr>
                <td style="width: 40%; border: none;">Tanggal</td>
                <td style="border: none;">:</td>
                <td style="border: none;">{{ $grk->tanggal }}</td>
            </tr>
        </table>
        <p style="margin-top: 20px">
            Demikian surat tugas ini dibuat untuk dapat digunakan sebagaimana mestinya.
        </p>
    </div>
    <div class="footer">
        <table>
            <tr style="border: none;">
                <td style="width: 50%; border: none;"></td>
                <td style="border: none;">
                    <p>
                        Dikeluarkan di : {{ $grk->alamat_satker }}
                    </p>
                    <p>
                        Pada tanggal : {{ $grk->tanggal_generate }}
                    </p>
                </td>
            </tr>
        </table>
        <table style="width: 100%;">
            <tr style="border: none;" width="100%">
                <td style="border: none;">
                    <p>
                        Instansi/Perusahaan
                    </p>
                    <p>
                        Penerima,
                    </p>
                    <br>
                    <br>
                    <br>
                    <br>
                    <p>
                        .................................
                    </p>
                </td>
                <td style="border: none;">
                    <p>
                        (Jabatan)
                    </p>
                    <br>
                    <br>
                    <br>
                    <br>
                    <p>
                        ................................
                    </p>
                </td>
            </tr>
        </table>
    </div>
    <div class="footer-note">
        <p>
            F/LVV/VV/01
            &amp;
        </p>
    </div>
</body>

</html>
