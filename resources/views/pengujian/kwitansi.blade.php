<!DOCTYPE html>
<html lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>INVOICE</title>
    <style>
        * {
            font-family: DejaVu Sans, Verdana, Arial, sans-serif;
            font-size: 11px;
        }

        @page {
            size: A4;
            margin: 5mm 5mm;
        }

        body {
            margin: 0;
            padding: 0;
        }

        .invoice-container {
            width: 100%;
        }

        header {
            text-align: center;
            margin-bottom: 5px;
        }

        header img {
            width: 100%;
            height: auto;
            max-height: 90px;
        }

        .invoice-title-box {
            text-align: center;
            border: 1px solid #000;
            padding: 5px 0;
            margin-bottom: 8px;
        }

        .invoice-title-box .title-label {
            font-size: 16px;
            font-weight: bold;
        }

        .invoice-title-box .invoice-number {
            font-size: 13px;
            display: block;
        }

        .details-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .invoice-details table {
            width: 100%;
            font-size: 10px;
        }

        .invoice-details td {
            padding: 2px 0;
        }

        .address-group {
            display: flex;
            gap: 20px;
        }

        .address-box {
            width: 100%;
        }

        .address-box h3 {
            font-size: 11px;
            border-bottom: 1px solid #000;
            margin-bottom: 3px;
        }

        .address-box p {
            margin: 0;
            line-height: 1.3;
        }

        table.items {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
            font-size: 10px;
        }

        table.items th, table.items td {
            border: 0.5px solid #000;
            padding: 4px 6px;
        }

        table.items th {
            text-align: center;
            background-color: #f0f0f0;
        }

        table.items td:nth-child(3) {
            text-align: right;
            width: 25%;
        }

        .summary-footer {
            margin-top: 5px;
            display: flex;
            justify-content: space-between;
        }

        .terbilang-box {
            width: 60%;
            border: 0.5px dashed #aaa;
            background-color: #fffacd;
            padding: 4px;
            font-size: 10px;
        }

        .summary-table {
            width: 35%;
            border-collapse: collapse;
            font-size: 10px;
        }

        .summary-table td {
            border: 0.5px solid #000;
            padding: 4px 6px;
        }

        .summary-table .grand-total td {
            background-color: #e9e9e9;
            font-weight: bold;
        }

        .payment-section {
            margin-top: 8px;
            font-size: 10px;
        }

        .signature-box {
            text-align: center;
            float: right;
            width: 180px;
            margin-top: 10px;
        }

        .signature-box img {
            margin: 3px auto;
        }

        .signature-box .signer-name {
            border-top: 1px solid #000;
            display: inline-block;
            margin-top: 3px;
            font-weight: bold;
        }
    </style>
</head>

@php
    // fungsi terbilang di-blade
    if (!function_exists('terbilang')) {
        function terbilang($angka) {
            $angka = abs($angka);
            $huruf = ["", "satu", "dua", "tiga", "empat", "lima",
                      "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas"];
            $temp = "";
            if ($angka < 12) $temp = " " . $huruf[$angka];
            else if ($angka < 20) $temp = terbilang($angka - 10) . " belas ";
            else if ($angka < 100) $temp = terbilang($angka / 10) . " puluh " . terbilang($angka % 10);
            else if ($angka < 200) $temp = " seratus" . terbilang($angka - 100);
            else if ($angka < 1000) $temp = terbilang($angka / 100) . " ratus " . terbilang($angka % 100);
            else if ($angka < 2000) $temp = " seribu" . terbilang($angka - 1000);
            else if ($angka < 1000000) $temp = terbilang($angka / 1000) . " ribu " . terbilang($angka % 1000);
            else if ($angka < 1000000000) $temp = terbilang($angka / 1000000) . " juta " . terbilang($angka % 1000000);
            else if ($angka < 1000000000000) $temp = terbilang($angka / 1000000000) . " miliar " . terbilang(fmod($angka, 1000000000));
            return trim($temp);
        }
    }

    if ($layanan == 1) {
        $url = URL('tte/verif/'.$pengajuan->no_berita_acara.'/'.$pengajuan->no_billing);
    } else {
        $url = '';
    }
@endphp

<body>
<div class="invoice-container">

    <header>
        @if ($kop)
            <img src="{{ public_path($kop) }}" alt="logo">
        @endif
    </header>

    <div class="invoice-title-box">
        <span class="title-label">INVOICE</span><br>
        <span class="invoice-number">{{ $pengajuan->no_billing }}</span>
    </div>

    <section class="details-section">
        <div class="invoice-details">
            <table width="100%" cellpadding="0" cellspacing="0">
                <tr>
                    <td width="30%">
                        <table>
                            <tr><td>Status</td><td>: {{ $pengajuan->lunas == 1 ? 'Lunas' : 'Belum Lunas'}}</td></tr>
                            <tr><td>Tanggal</td><td>: {{ date('d M Y') }}</td></tr>
                            <tr><td>Pelanggan</td><td>: {{ $pengajuan->company_biaya }}</td></tr>
                        </table>
                    </td>
                    <td width="70%">
                        <table cellpadding="0" cellspacing="0">
                            <tr>
                                <td><label style="border-bottom: 1px solid #000;font-size: 12px;font-weight: bold">Billing Address</label></td>
                                <td><label style="border-bottom: 1px solid #000;font-size: 12px;font-weight: bold">Shipping Address</label></td>
                            </tr>
                            <tr>
                                <td>
                                    <strong>{{ $pengajuan->company_biaya }}</strong><br>
                                    {{ $pengajuan->alamat_company_biaya }}
                                </td>
                                <td>
                                    <strong>{{ $datasatker->nama_satker }}</strong><br>
                                    {{ $datasatker->alamat }}
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </div>

        
    </section>

    <table class="items">
        <thead>
        <tr>
            <th>#</th>
            <th>Parameter</th>
            <th>Harga (Rp)</th>
        </tr>
        </thead>
        <tbody>
        @php $no = 1; $total = 0; @endphp
        @foreach ($sample as $s)
            <tr style="background-color: #f9f9f9;">
                <td colspan="3"><strong>Kode Sample:</strong> {{ $s->kode_sample }} — {{ $s->ket_sample }}</td>
            </tr>
            @foreach ($parameter as $p)
                @if ($p->id_sample == $s->id_sample)
                    @php $total += $p->tarif_kriteria_uji; @endphp
                    <tr>
                        <td width="5%" align="center">{{ $no++ }}</td>
                        <td width="90%">{{ $p->kriteria_uji }}</td>
                        <td width="5%" align="right">{{ number_format($p->tarif_kriteria_uji, 0, ',', '.') }}</td>
                    </tr>
                @endif
            @endforeach
        @endforeach
        </tbody>
    </table>

    <div class="summary-footer">
        <div class="terbilang-box">
            <strong>Terbilang:</strong> {{ ucwords(terbilang($total)) }} Rupiah
        </div>
        <table class="summary-table">
            <tr class="grand-total">
                <td>Grand Total</td>
                <td>Rp {{ number_format($total, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    <div class="payment-section">
        <p><strong>Pembayaran telah diterima secara lunas.</strong></p>
        <p>Kwitansi ini berlaku sebagai bukti pembayaran yang sah.</p>

        <div class="signature-box">
            <p>{{ $jabatan_kanan }}</p>
            <i>{{ $jabatan_inggris_kanan }} <br>{{ $datasatker->singkatan }}</i>
            @if ($layanan == 1)
                <br><img height="65" width="65" src="data:image/png;base64,{{ DNS2D::getBarcodePNG($url,'QRCODE') }}" alt="QR">
            @else
                <p><strong>SALINAN</strong></p>
            @endif
            <p class="signer-name">{{ $nama_kanan }}</p>
        </div>
    </div>

</div>
</body>
</html>
