<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INVOICE </title>
    <style>
    
        /* style.css */
    
        /* Basic Reset */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }
    
        body {
            background-color: #f4f4f4;
            padding: 20px;
        }
    
        /* Invoice Container */
        .invoice-container {
            width: 210mm; /* A4 width standard for print */
            min-height: 297mm; /* A4 height standard for print */
            margin: 0 auto;
            background-color: #fff;
            padding: 30px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
    
        /* Header Styling */
        .invoice-header {
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
    
        .logo-info h1 {
            font-size: 16px;
            margin: 5px 0 0;
        }
    
        .logo-info h2 {
            font-size: 14px;
            margin-top: 2px;
        }
    
        .logo-info .logo-text {
            font-size: 18px;
            font-weight: bold;
            color: #004d99; /* Example color for 'Kementerian' */
        }
    
        .contact-info {
            text-align: right;
            font-size: 10px;
        }
    
        .contact-info p {
            margin: 1px 0;
        }
    
        /* Invoice Title Box */
        .invoice-title-box {
            text-align: center;
            padding: 10px;
            background-color: #f0f0f0;
            margin-bottom: 20px;
            border: 1px solid #ddd;
        }
    
        .invoice-title-box .title-label {
            font-size: 24px;
            font-weight: bold;
            margin-right: 10px;
        }
    
        .invoice-title-box .invoice-number {
            font-size: 20px;
            color: #555;
        }
    
        /* Details and Addresses */
        .details-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }
    
        .invoice-details table {
            width: 300px;
            font-size: 12px;
        }
    
        .invoice-details td {
            padding: 2px 0;
        }
    
        .address-group {
            display: flex;
            gap: 30px;
            font-size: 12px;
        }
    
        .billing-address h3,
        .shipping-address h3 {
            font-size: 14px;
            margin-bottom: 5px;
            color: #333;
            border-bottom: 1px solid #ccc;
            padding-bottom: 3px;
        }
    
        .billing-address p,
        .shipping-address p {
            margin: 2px 0;
        }
    
    
        /* Items Table Section */
        .items-section table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            font-size: 12px;
        }
    
        .items-section th, .items-section td {
            border: 1px solid #ccc;
            padding: 8px 10px;
            text-align: left;
        }
    
        .items-section th {
            background-color: #e9e9e9;
            font-weight: bold;
            text-align: center;
        }
    
        .items-section td:nth-child(3), /* Price */
        .items-section td:nth-child(4), /* Quantity */
        .items-section td:nth-child(5), /* Total */
        .items-section th:nth-child(3),
        .items-section th:nth-child(4),
        .items-section th:nth-child(5) {
            text-align: right;
            width: 15%;
        }
    
        .items-section th:first-child,
        .items-section td:first-child {
            text-align: center;
            width: 5%;
        }
    
        .items-section .item-col {
            width: 45%;
            text-align: left;
        }
    
    
        /* Footer Section */
        .invoice-footer {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
        }
    
        .summary-box {
            width: 45%;
        }
    
        .summary-box .terbilang {
            background-color: #fffacd; /* Light yellow background */
            padding: 8px;
            border: 1px dashed #d4c180;
            margin-bottom: 10px;
            font-size: 12px;
        }
    
        .summary-box table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
    
        .summary-box td {
            padding: 5px 10px;
            border: 1px solid #ccc;
        }
    
        .summary-box td:last-child {
            text-align: right;
            font-weight: bold;
            width: 40%;
        }
    
        .summary-box .grand-total td {
            background-color: #e9e9e9;
            font-size: 14px;
        }
    
        .payment-signature {
            width: 50%;
            font-size: 12px;
        }
    
        .payment-info {
            margin-bottom: 20px;
        }
    
        .payment-info p {
            margin: 3px 0;
        }
    
        .signature-box {
            text-align: center;
            float: right;
            margin-right: 20px;
        }
    
        .signature-box p {
            margin: 2px 0;
        }
    
        .signature-box .signer-name {
            border-top: 1px solid #000;
            display: inline-block;
            padding-top: 3px;
            font-weight: bold;
        }
            /* style.css */
    
        /* ... Semua CSS sebelumnya untuk tampilan layar ... */
    
        /* ------------------------------------------------------------------ */
        /* PRINTER MEDIA QUERIES (A4 Optimization) */
        /* ------------------------------------------------------------------ */
    
        @media print {
            /* Set ukuran kertas ke A4 dan atur margin */
            @page {
                size: A4;
                margin: 10mm 15mm 10mm 15mm; /* Margin atas, kanan, bawah, kiri */
            }
    
            body {
                /* Hapus latar belakang dan shadow agar bersih saat dicetak */
                background-color: #fff;
                padding: 0;
            }
    
            .invoice-container {
                /* Pastikan container mengambil lebar penuh kertas A4 dengan margin yang sudah ditentukan */
                width: 100%;
                min-height: auto;
                box-shadow: none; /* Hapus bayangan */
                margin: 0;
                padding: 0; /* Hapus padding container jika sudah diatur di @page */
            }
            
            /* Pastikan semua elemen dicetak */
            header, section, footer, table {
                page-break-inside: avoid; /* Hindari pemisahan elemen di halaman baru */
            }
    
            /* Penyesuaian font agar terbaca baik di cetak */
            body, p, td {
                font-size: 11pt;
                color: #000;
            }
    
            /* Penyesuaian tata letak untuk menghemat ruang vertikal */
            .invoice-header {
                margin-bottom: 10px;
                padding-bottom: 10px;
            }
    
            .invoice-details table {
                font-size: 10pt;
            }
            
            .address-group {
                /* Pastikan alamat tetap di samping detail invoice jika ada ruang */
                font-size: 10pt;
            }
    
            /* Hapus warna latar belakang yang tidak perlu saat dicetak */
            .invoice-title-box, .summary-box .grand-total td {
                background-color: #fff !important; 
                -webkit-print-color-adjust: exact; /* Paksa cetak warna latar belakang jika perlu (opsional) */
                border: 1px solid #000; /* Perjelas batas kotak jika warna latar belakang dihapus */
            }
            
            /* Pastikan garis tabel dicetak dengan jelas */
            .items-section th, .items-section td {
                border-color: #000;
                padding: 6px 8px;
            }
            
            .summary-box td {
                border-color: #000;
            }
            
            .signature-box {
                /* Pindahkan tanda tangan ke kanan bawah halaman jika memungkinkan */
                margin-top: 30px;
            }
        }
    </style>
</head>
@php
    if (!function_exists('terbilang')) {
        function terbilang($angka) {
            $angka = abs($angka);
            $huruf = [
                "", "satu", "dua", "tiga", "empat", "lima",
                "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas"
            ];

            $temp = "";
            if ($angka < 12) {
                $temp = " " . $huruf[$angka];
            } else if ($angka < 20) {
                $temp = terbilang($angka - 10) . " belas ";
            } else if ($angka < 100) {
                $temp = terbilang(floor($angka / 10)) . " puluh " . terbilang($angka % 10);
            } else if ($angka < 200) {
                $temp = " seratus" . terbilang($angka - 100);
            } else if ($angka < 1000) {
                $temp = terbilang(floor($angka / 100)) . " ratus " . terbilang($angka % 100);
            } else if ($angka < 2000) {
                $temp = " seribu" . terbilang($angka - 1000);
            } else if ($angka < 1000000) {
                $temp = terbilang(floor($angka / 1000)) . " ribu " . terbilang($angka % 1000);
            } else if ($angka < 1000000000) {
                $temp = terbilang(floor($angka / 1000000)) . " juta " . terbilang($angka % 1000000);
            } else if ($angka < 1000000000000) {
                $temp = terbilang(floor($angka / 1000000000)) . " miliar " . terbilang(fmod($angka, 1000000000));
            } else if ($angka < 1000000000000000) {
                $temp = terbilang(floor($angka / 1000000000000)) . " triliun " . terbilang(fmod($angka, 1000000000000));
            }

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

        <header class="invoice-header">
            @if ($kop)
                <img alt="logo" src="<?php echo URL($kop); ?>" style="width: 100%;">
            @endif
        </header>

        <div class="invoice-title-box">
            <span class="title-label">INVOICE</span>
            <span class="invoice-number">{{ $pengajuan->no_billing }}</span> 
        </div>

        <section class="details-section">
            <div class="invoice-details">
                <table>
                    <tr><td>Status</td><td>: {{ $pengajuan->lunas == 1 ? 'Lunas' : 'Belum Lunas'}}</td></tr> 
                    <tr><td>Created at</td><td>: {{ date('d M Y') }}</td></tr> 
                    <tr><td>Customer Name</td><td>: {{ $pengajuan->company_biaya }}</td></tr> 
                    <tr><td>Note</td><td>: {{ $catatan }}</td></tr>
                </table>
            </div>

            <div class="address-group">
                <div class="billing-address">
                    <h3>Billing Address </h3>
                    <p><strong>{{ $pengajuan->company_biaya }}</strong> </p>
                    <p>{{ $pengajuan->alamat_company_biaya }}</p>
                </div>
                <div class="shipping-address">
                    <h3>Shipping Address </h3>
                    <p><strong>{{ $datasatker->nama_satker }}</strong> </p>
                    <p>{{ $datasatker->alamat }}</p>
                </div>
            </div>
        </section>

        <section class="items-section">
            <table>
                <thead>
                    <tr>
                        <th># </th>
                        <th class="item-col">Parameter </th>
                        <th>Price </th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $no = 1;
                        $total = 0;
                    @endphp
                    @foreach ($sample as $item_sample)
                        <tr style="background-color: #f5f5f5;">
                            <td>#</td>
                            <td class="item-col" colspan="2">
                                Kode Sample: {{ $item_sample->kode_sample }} <br>
                                Nama Sample: {{ $item_sample->ket_sample }}
                            </td>
                        </tr>
                        @foreach ($parameter as $item_param)
                            @if ($item_param->id_sample == $item_sample->id_sample)
                                @php
                                    $total += $item_param->tarif_kriteria_uji;
                                @endphp
                                <tr>
                                    <td>{{ $no++ }}</td>
                                    <td class="item-col">{{ $item_param->kriteria_uji }}</td>
                                    <td>Rp. {{ number_format($item_param->tarif_kriteria_uji, 0, ',', '.') }}</td>
                                </tr>
                            @endif                            
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </section>

        <footer class="invoice-footer">
            <div class="summary-box">
                <p class="terbilang"><strong>Terbilang:</strong> {{ ucwords(terbilang($total)) }} Rupiah</p>
                <table>
                    <!-- <tr>
                        <td>Total</td>
                        <td>Rp. 5.807.000</td> 
                    </tr>
                    <tr>
                        <td>Discount</td>
                        <td>Rp. 0</td> 
                    </tr> -->
                    <tr class="grand-total">
                        <td><strong>Grand Total</strong></td>
                        <td><strong>Rp. {{ number_format($total, 0, ',', '.') }}</strong></td> 
                    </tr>
                </table>
            </div>

            <div class="payment-signature">
                <div class="payment-info">
                    <p>Pembayaran telah diterima <strong>secara lunas.</strong></p>
                    <p><strong>Kwitansi ini berlaku sebagai bukti pembayaran yang sah.</strong> </p>
                </div>
                <div class="signature-box">
                    <p>{{$jabatan_kanan}}</p>
                    <p>
                        <i>
                            {{$jabatan_inggris_kanan}} <br>
                            {{ $datasatker->singkatan }}
                        </i>
                    </p> 
                    @if ($layanan == 1) 
                        <p style="font-size: 10pt; text-align: center; font-weight: bold;"><img height="70" width="70" src="data:image/png;base64,{{ DNS2D::getBarcodePNG($url,'QRCODE') }}" alt="barcode" /></p>
                    @else
                        <p style="font-size: 10pt; text-align: center; font-weight: bold;height: 70px;">SALINAN</p>
                    @endif
                    <p class="signer-name">{{$nama_kanan}}</p>
                </div>
            </div>
        </footer>

    </div>
</body>
</html>