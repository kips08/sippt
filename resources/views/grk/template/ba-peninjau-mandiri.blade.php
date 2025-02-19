<html>

<head>
    <title>
        Berita Acara Tinjauan Mandiri
    </title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #ffffff;
        }

        .container {
            width: 100%;
            max-width: 800px;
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

        .content {
            font-size: 14px;
            line-height: 1.6;
        }

        .content .decision {
            margin: 20px 0;
        }

        .content .decision input {
            margin-right: 10px;
        }

        .content .signature {
            margin-top: 20px;
        }

        .content .signature table {
            width: 100%;
            border-collapse: collapse;
        }

        .content .signature table,
        .content .signature th,
        .content .signature td {
            border: 1px solid #000;
        }

        .content .signature th,
        .content .signature td {
            padding: 8px;
            text-align: left;
        }

        .footer {
            font-size: 12px;
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            {{-- <img alt="Logo Lembaga Validasi Verifikasi BBKKP" height="100"
                src="https://storage.googleapis.com/a1aa/image/MBGKBLlI6HpbEhSxANhDQxyflpTCSka2aferoBVIYgCFMqBoA.jpg"
                width="100" /> --}}
            <h1>
                BERITA ACARA TINJAUAN MANDIRI
            </h1>
            <p>
                Nomor: {{ $grk->no_order }}
            </p>
        </div>
        <div class="content">
            <p>
                Pada hari ini, {{ $grk->hari }} tanggal {{ $grk->day }} bulan {{ $grk->bulan }} tahun
                {{ $grk->tahun }} Tim Peninjau
                Mandiri telah melaksanakan tinjauan atas proses verifikasi/validasi dari:
            </p>
            <p style="text-align: center;">
                {{ $grk->nama_perusahaan }}
            </p>
            <p>
                memberikan keputusan
                <sup>
                    *)
                </sup>
                :
            </p>
            <div class="decision">
                <input type="checkbox" {{ $grk->menerbitkan_ba == 'true' ? 'checked' : '' }} />
                Menerbitkan Pernyataan, dengan kategori:
                @if (in_array($grk->ba_deskripsi, [
                        'Wajar Tanpa Pengecualian (Unmodified)',
                        'Wajar Dengan Pengecualian (Modified)',
                        'Tidak Wajar (Adverse)',
                    ]))
                    <ul>
                        <li>
                            <input type="checkbox"
                                {{ $grk->ba_deskripsi == 'Wajar Tanpa Pengecualian (Unmodified)' ? 'checked' : '' }} />
                            Wajar Tanpa Pengecualian (Unmodified)
                        </li>
                        <li>
                            <input type="checkbox"
                                {{ $grk->ba_deskripsi == 'Wajar Dengan Pengecualian (Modified)' ? 'checked' : '' }} />
                            Wajar Dengan Pengecualian (Modified)
                        </li>
                        <li>
                            <input type="checkbox"
                                {{ $grk->ba_deskripsi == 'Tidak Wajar (Adverse)' ? 'checked' : '' }} />
                            Tidak Wajar (Adverse)
                        </li>
                    </ul>
                @else
                    <ul>
                        <li><input type="checkbox" checked />
                            {{ Str::title($grk->ba_deskripsi) }}
                        </li>
                    </ul>
                    <input type="checkbox" {{ $grk->menerbitkan_ba == 'false' ? 'checked' : '' }} />
                    Tidak Menerbitkan Pernyataan
                @endif
            </div>
            <p>
                Demikian berita acara ini dibuat dengan sesungguhnya.
            </p>
            <p>
                Dibuat di : {{ Str::title($grk->alamat_satker)}}
                <br />
                Pada tanggal : {{ $grk->tanggal }}
            </p>
            <div class="signature">
                <p>
                    Yang membuat,
                </p>
                <table>
                    <tr>
                        <th>
                            No
                        </th>
                        <th>
                            Nama
                        </th>
                        <th>
                            Jabatan
                        </th>
                        <th>
                            Tanda Tangan
                        </th>
                    </tr>
                    @foreach ($peninjaus as $anggota)
                        <tr>
                            <td>
                                {{ $anggota->no }}
                            </td>
                            <td>
                                {{ $anggota->name }}
                            </td>
                            <td>
                                {{ Str::title($anggota->jabatan) }}
                            </td>
                            <td>
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>
</body>

</html>
