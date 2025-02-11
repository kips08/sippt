<html>

<head>
    <title>
        Surat Tugas Peninjau Mandiri
    </title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        .container {
            max-width: 800px;
            margin: auto;
            padding: 20px;
        }

        .header {
            text-align: center;
        }

        .header img {
            width: 100px;
        }

        .header h1 {
            font-size: 18px;
            margin: 10px 0;
        }

        .content {
            margin-top: 20px;
        }

        .content p {
            margin: 5px 0;
        }

        .content .bold {
            font-weight: bold;
        }

        .content .underline {
            text-decoration: underline;
        }

        .content .signature {
            margin-top: 40px;
        }

        .content .signature p {
            margin: 5px 0;
        }

        .footer {
            margin-top: 40px;
            padding-top: 10px;
        }

        .footer p {
            margin: 5px 0;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            {{-- <img alt="Logo of Lembaga Validasi Verifikasi BBKKP" height="100"
                src="https://storage.googleapis.com/a1aa/image/rL6ASzcAGtrFAZSCxzY477MlnQXyCoZnkLLMBu9944PfyEAKA.jpg"
                width="100" /> --}}
            <h1>
                SURAT TUGAS PENINJAU MANDIRI
            </h1>
        </div>
        <div class="content">
            <p>
                Nomor : {{ $grk->no_order }}
            </p>
            <p>
                Lampiran : -
            </p>
            <p>
                Hal :
                <span class="underline">
                    <b>Peninjau Mandiri</b>
                </span>
            </p>
            <p class="margin-top:20px;">
                Kepada Yth.
            </p>
            <div style="margin-left: 20px">
                @foreach ($peninjaus as $peninjau)
                    <p>{{ $peninjau->no }}. {{ $peninjau->name }}</p>
                @endforeach
            </div>
            <p>
                Mohon untuk bisa dilakukan tinjauan mandiri terhadap kecukupan dokumen validasi/verifikasi, guna
                keputusan penerbitan pernyataan atas klaim dari:
            </p>
            <p style="text-align: center; margin-top: 20px; margin-bottom: 20px">
                {{ $grk->nama_perusahaan}}
            </p>
            <p>
                Demikian, atas perhatian Bapak/Ibu kami sampaikan terima kasih.
            </p>
            <table>
                <tr>
                    <td style="width: 50%">
                        <br>
                        <br>
                        <br>
                        <br>
                    </td>
                    <td style="width: 50%">
                        <p>
                            {{ Str::title($grk->alamat_satker) }},{{ $grk->tanggal_generate }}
                        </p>
                        <p style="text-align: center">
                            Manajer Lembaga
                        </p>
                        <br>
                        <br>
                        <br>
                        <br>
                        <p style="text-align: center">
                            {{ $grk->manajer_lembaga }}
                        </p>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <p>
                            Berdasarkan surat tugas dari {{ $grk->manajer_lembaga }}, akan dilakukan tinjauan mandiri oleh Peninjau
                            Mandiri
                            pada tanggal {{ $grk->tanggal_mulai }} sd {{$grk->tanggal_selesai}}
                        </p>
                    </td>
                </tr>
                <tr>
                    <td style="width: 50%"></td>
                    <td style="width: 50%">
                        <p>
                            {{ Str::title($grk->alamat_satker) }}, {{ $grk->tanggal_generate }}
                        </p>
                        <p style="text-align: center">
                            Ketua Peninjau Mandiri
                        </p>
                        <br>
                        <br>
                        <br>
                        <br>
                        <p style="text-align: center">
                            {{ $ketua_peninjau }}
                        </p>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>

</html>
