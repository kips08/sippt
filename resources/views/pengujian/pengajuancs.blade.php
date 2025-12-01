@extends('layouts/app2')
@section('title', 'Pengajuan')
@section('judul_utama', 'Pengajuan')
@section('isi')

    <style>
        table.table-putih {
            border: 1px solid white;
        }

        table.table-putih>thead>tr>th {
            border: 1px solid white;
        }

        table.table-putih>tbody>tr>td {
            border: 1px solid white;
            padding: 8px;
        }

        table.table-putih-parent {
            border: 1px solid white;
        }

        table.table-putih-parent>thead>tr>th {
            border: 1px solid white;
            /* padding: 5px; */
        }

        table.table-putih-parent>tbody>tr>th {
            border: 1px solid white;
            /* padding: 5px; */
        }

        table.table-putih-parent>tbody>tr>td {
            border: 1px solid white;
            /* padding: 5px; */
        }
    </style>

    <div class="box box-success">

        <div class="box-body">
            @if (session('success'))
                <div class='alert alert-info alert-dismissable' id="success-alert">
                    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
                    {{ session('success') }}
                </div>
            @endif


            @if (count($errors) > 0)
                <div class="alert alert-danger">
                    <strong>Whoops!</strong> There were some problems with your input.<br><br>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form name="frm_cat" id="frm_cat" method="post" class="form-horizontal" enctype="multipart/form-data"
                accept-charset="utf-8" autocomplete="off">
                {{ csrf_field() }}
                <center style="margin-top: 10px; margin-bottom: 10px;">
                    <h4><b>PERMINTAAN PENAWARAN</b></h4>
                </center>
                <input type="hidden" name="ket_jns_pengujian" id="ket_jns_pengujian" class="form-control"
                    value="Pengujian">
                <div class="card" style="margin: 10px;">
                    <div class="card-body">
                        <div class="row">

                            <div class="col-lg-6 col-md-12 col-sm-12">
                                <table class="table table-bordered table-responsive table-putih">

                                    <tr style="vertical-align: middle;">
                                        <td width="25%" align="right" class="form-control-label"><label>Pilih
                                                Pelanggan</label></td>
                                        <td width="2%" class="form-control-label"><label>:</label></td>
                                        <td width="73%">
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <select name="dtpelanggan" id="dtpelanggan"
                                                        class="form-control dtpelanggan getKontrak" required>
                                                        <option value="0" selected>-Pilih Pelanggan-</option>
                                                        @if (!empty($pelanggan))
                                                            @foreach ($pelanggan as $p)
                                                                <option
                                                                    value="{{ $p->id }}Þ{{ $p->kode_pelanggan }}Þ{{ $p->nama_pelanggan }}Þ{{ $p->alamat }}Þ{{ $p->hp }}Þ{{ $p->emails }}Þ{{ $p->type }}">
                                                                    {{ $p->nama_pelanggan }}</option>
                                                            @endforeach
                                                        @endif
                                                    </select>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr style="vertical-align: middle; display: none;">
                                        <td width="25%" align="right" class="form-control-label"><label>Nomor
                                                Order</label></td>
                                        <td width="2%" class="form-control-label"><label>:</label></td>
                                        <td>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <input type="hidden" name="no_berita_acara" id="no_berita_acara"
                                                        class="form-control" value="">
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr style="vertical-align: middle;">
                                        <td width="25%" align="right" class="form-control-label"><label>Kode
                                                Pelanggan</label></td>
                                        <td width="2%" class="form-control-label"><label>:</label></td>
                                        <td>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <label id="l1"></label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr style="vertical-align:middle;">
                                        <td width="25%" align="right" class="form-control-label"><label>Nama Kontak
                                                (*)</label> </td>
                                        <td width="2%" class="form-control-label"><label> :</label></td>
                                        <td>
                                            <span class="label label-danger pull-right kontak_error"></span>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <label id="l2"></label>
                                                    <input type="hidden" name="kontak" id="kontak" class="form-control"
                                                        value="" required="">
                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                                </table>
                            </div>

                            <div class="col-lg-6 col-md-12 col-sm-12">
                                <table class="table table-bordered table-responsive table-putih">

                                    <tr style="vertical-align:middle;">
                                        <td width="25%" align="right" class="form-control-label"><label>Alamat Kontak
                                                (*)</label> </td>
                                        <td width="2%" class="form-control-label"><label> :</label></td>
                                        <td>
                                            <span class="label label-danger pull-right al_kontak_error"></span>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <label id="l3"></label>
                                                    <input type="hidden" name="al_kontak" id="al_kontak"
                                                        class="form-control" value="">
                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr style="vertical-align:middle;">
                                        <td width="15%" align="right" class="form-control-label"><label>No Telepon / HP
                                                (*)</label> </td>
                                        <td width="2%" class="form-control-label"><label> :</label></td>
                                        <td>
                                            <span class="label label-danger pull-right tel_kontak_error"></span>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <label id="l4"></label>
                                                    <input type="hidden" name="tel_kontak" id="tel_kontak"
                                                        class="form-control" value="" required="">
                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr style="vertical-align:middle;">
                                        <td width="15%" align="right" class="form-control-label"><label>Email
                                                (*)</label> </td>
                                        <td width="2%" class="form-control-label"><label> :</label></td>
                                        <td>
                                            <span class="label text-danger text-95 text-600 ml-sm-2 pull-right email_error"></span>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <label id="l5"></label>
                                                    <input type="hidden" name="email" id="email"
                                                        class="form-control" value="" required="">
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="card" style="margin: 10px;">
                    <div class="card-body">
                        <div class="row">

                            <div class="col-lg-6 col-md-12 col-sm-12">
                                <table class="table table-borderless table-responsive">

                                    <tr style="vertical-align:middle;">
                                        <td width="25%" align="right" class="form-control-label">
                                            <label>Tanggal</label>
                                        </td>
                                        <td width="2%" class="form-control-label"><label> :</label></td>
                                        <td>
                                            <span class="label label-danger pull-right tgl_pengujian_error"></span>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <input type="date" name="tgl_pengujian" id="tgl_pengujian"
                                                        class="form-control" placeholder="Please choose a date ..."
                                                        required>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr style="vertical-align: middle;">
                                        <td width="25%" align="right" class="form-control-label"><label>Baristand
                                                Tempat Uji</label></td>
                                        <td width="2%" class="form-control-label"><label>:</label></td>
                                        <td>
                                            <span class="label text-danger text-95 text-600 ml-sm-2 pull-right satker_err"></span>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <select name="satker" id="satker" class="form-control layanan"
                                                        data-dependent="jns_uji">
                                                        <option value="0" selected>-Pilih Baristand-</option>
                                                        @if (!empty($satker))
                                                            @foreach ($satker as $s)
                                                                <option value="{{ $s->id_satker }}">{{ $s->nama_satker }}
                                                                </option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr style="vertical-align:middle;">
                                        <td width="25%" align="right" class="form-control-label"><label>Jenis
                                                Pengajuan</label> </td>
                                        <td width="2%" class="form-control-label"><label> :</label></td>
                                        <td>
                                            <span class="label label-danger pull-right jns_uji_error"></span>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <select name="jns_uji" id="jns_uji" class="form-control dynamic">
                                                        <option value="" disabled selected>Pilih Jenis Pengajuan
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr style="vertical-align:middle;">
                                        <td width="25%" align="right" class="form-control-label"><label>Jenis
                                                Pembayaran</label> </td>
                                        <td width="2%" class="form-control-label"><label> :</label></td>
                                        <td style="padding-top: 0px;">
                                            <span class="label label-danger pull-right type_bayar_error"></span><br>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <select class="form-control jns_pembayaran" name="type_bayar"
                                                        id="type_bayar">
                                                        <option value="" disabled selected>--Pilih Tipe Bayar--
                                                        </option>
                                                        @if (!empty($type_bayar))
                                                            @foreach ($type_bayar as $s)
                                                                <option value="{{ $s->kode_bayar }}">{{ $s->kode_bayar }}
                                                                    - {{ $s->nama_bayar }}</option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>
                                            </div>
                                            <input type="hidden" name="type" id="type" class="form-control"
                                                placeholder="Quantity" value="">
                                            <input type="hidden" name="id_pelanggan" id="id_pelanggan"
                                                class="form-control" value="">
                                        </td>
                                    </tr>

                                    <tr style="vertical-align: middle;" id="grup_kontrak">
                                        <td width="30%" align="right" class="form-control-label"><label>Dokumen
                                                Kontrak</label></td>
                                        <td width="2%" class="form-control-label"><label>:</label></td>
                                        <td>
                                            <span class="label label-danger pull-right satker_err"></span>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <select name="kontrak" id="kontrak" class="form-control"
                                                        data-dependent="jns_uji" style="width: 100%;">

                                                        <option value="0" id="item_kontrak_pelanggan_0" selected>
                                                            -Pilih Kontrak-</option>

                                                    </select>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                                </table>
                            </div>

                            <div class="col-lg-6 col-sm-12">
                                <table class="table table-borderless">
                                    <tr style="vertical-align:middle;">
                                        <td width="30%" align="right" class="form-control-label"><label><br>Merek
                                                Contoh </label> </td>
                                        <td width="2%" class="form-control-label"><label> <br>:</label></td>
                                        <td>
                                            <span
                                                class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 merek_error"></span>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <input type="text" name="merek_sample" id="merek_sample"
                                                        class="form-control" placeholder="Merek Contoh" required>
                                                    <span class="input-group-btn">
                                                        <button type="button" class="btn btn-default"
                                                            data-toggle="modal" data-target="#simbol"
                                                            data-id="merek_sample">Simbol</button>
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr style="vertical-align:middle;">
                                        <td width="30%" align="right" class="form-control-label"><label><br>Penerima
                                                Contoh </label> </td>
                                        <td width="2%" class="form-control-label"><label> <br>:</label></td>
                                        <td>
                                            <span
                                                class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 merek_error"></span>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <select name="penerima_contoh" id="penerima_contoh"
                                                        class="form-control">
                                                        <option value="Diantar pemilik contoh">Diantar pemilik
                                                                        contoh</option>
                                                                    <option value="Delivered by the owner of the example">Delivered by the owner of the
                                                                        example</option>
                                                                    <option value="Diambil oleh PPC Internal">Diambil oleh
                                                                        PPC Internal</option>
                                                                    <option value="Taken by Internal PPC">Taken by Internal
                                                                        PPC</option>
                                                                    <option value="Diambil oleh PPC Eksternal">Diambil oleh
                                                                        PPC Eksternal</option>
                                                                    <option value="Taken by External PPC">Taken by External
                                                                        PPC</option>
                                                                    <option value="Dikirim jasa pengiriman">Dikirim jasa
                                                                        pengiriman</option>
                                                                    <option value="Sent by courier service">Sent by courier
                                                                        service</option>
                                                                    <option
                                                                        value="Diterima dibagian penerimaan contoh setelah diambil oleh PPC">
                                                                        Diterima dibagian penerimaan contoh setelah diambil oleh PPC</option>
                                                                    <option value="Received at the sample receiving section after being taken by PPC">
                                                                        Received at the sample receiving section after being taken by PPC</option>
                                                                    <option value="Diterima dibagian penerimaan contoh setelah diambil oleh PPC LSPro">Diterima dibagian penerimaan contoh setelah diambil oleh PPC LSPro</option>
                                                                    <option value="Received at the sample receiving section after being taken by PPC LSPro">Received at the sample receiving section after being taken by PPC LSPro</option>
                                                                    <option
                                                                        value="Diterima dibagian penerimaan contoh setelah diantar oleh pelanggan">
                                                                        Diterima dibagian penerimaan contoh setelah diantar oleh pelanggan</option>
                                                                    <option value="Received at the sample receiving section after being delivered by the customer">Received at the sample receiving section after being delivered by the customer</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr style="vertical-align:middle;">
                                        <span class="label label-danger pull-right merk_error"></span>
                                        <td width="30%" align="right" class="form-control-label"><label><br>Acuan
                                                Peraturan</label> </td>
                                        <td width="2%" class="form-control-label"><label> <br>:</label></td>
                                        <td>
                                            <span
                                                class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 merek_error"></span>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <input type="text" name="acuan" id="acuan"
                                                        class="form-control" placeholder="Acuan Peraturan" required>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <input type="hidden" name="nama_barang" id="nama_barang" class="form-control"
                                        placeholder="Sample" required>


                                    <tr style="vertical-align:middle;">
                                        <td width="30%" align="right" class="form-control-label">
                                            <label><br>Keterangan Lainnya</label>
                                        </td>
                                        <td width="2%" class="form-control-label"><label><br> :</label></td>
                                        <td>
                                            <span
                                                class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 keterangan_error"></span>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <textarea class="form-control" name="keterangan" id="keterangan" rows="4" placeholder="Other Explanation"></textarea>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr style="vertical-align:middle;">
                                        <td width="30%" align="right" class="form-control-label"><label>Uraian
                                                mengenai penawaran yang dikehendaki</label> </td>
                                        <td width="2%" class="form-control-label"><label> :</label></td>
                                        <td>
                                            <span class="label label-danger pull-right uraian_error"></span>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <textarea class="form-control" name="uraian" id="uraian" rows="4"
                                                        placeholder="Description of testing / calibration required"></textarea>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                                </table>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="card" style="margin: 10px;">
                    <div class="card-body">
                        <div class="row">

                            <div class="col-lg-6 col-md-12 col-sm-12">
                                <table class="table table-borderless table-responsive">

                                    <tr style="vertical-align:middle;">
                                        <td colspan="3" align="left" class="form-control-label"
                                            style="background-color:lightblue;"><label>Biaya Pengujian di Tanggung Oleh
                                                :</label>&nbsp;<input type="checkbox" name="ck1" id="ck1"
                                                value="1">
                                            <label for="ck1">Sama dengan profile </label>
                                        </td>
                                    </tr>

                                    <tr style="vertical-align:middle;">
                                        <td width="25%" align="right" class="form-control-label"><label>Nama
                                                Perusahaan / Pribadi</label> </td>
                                        <td width="2%" class="form-control-label"><label> :</label></td>
                                        <td>
                                            <span class="label label-danger pull-right biaya_nama_error"></span>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <input type="text" name="biaya_nama" id="biaya_nama" oninput="this.value = this.value.replace(/[^A-Za-z\s]/g, '')"
                                                        class="form-control" placeholder="Name" required="">
                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr style="vertical-align:middle;">
                                        <td width="25%" align="right" class="form-control-label"><label>Alamat
                                                Perusahaan /Pribadi Note : * (nama perusahaan akan tercetak pada
                                                invoice)</label> </td>
                                        <td width="2%" class="form-control-label"><label> :</label></td>
                                        <td>
                                            <span class="label label-danger pull-right alamat_biaya_error"></span>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <input type="text" name="alamat_biaya" id="alamat_biaya"
                                                        class="form-control" placeholder="Address">
                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                                </table>
                            </div>

                            <div class="col-lg-6 col-md-12 col-sm-12">
                                <table class="table table-borderless table-responsive">

                                    {{-- <tr style="vertical-align:middle;"> --}}

                                    <tr style="vertical-align:middle;">
                                        <td colspan="3" align="left" class="form-control-label"
                                            style="background-color:lightblue;"><label>Laporan dibuat
                                                untuk</label>&nbsp;<input type="checkbox" name="ck2" id="ck2"
                                                value="1">
                                            <label for="tos1">Sama dengan profile </label>
                                        </td>
                                    </tr>


                                    <tr style="vertical-align:middle;">
                                        <td width="25%" align="right" class="form-control-label"><label>Nama
                                                Perusahaan / Proyek / Pribadi</label> </td>
                                        <td width="2%" class="form-control-label"><label> :</label></td>
                                        <td>
                                            <span class="label label-danger pull-right laporan_nama_error"></span>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <input type="text" name="laporan_nama" id="laporan_nama"
                                                        class="form-control" placeholder="Name" required="">

                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr style="vertical-align:middle;">
                                        <td width="25%" align="right" class="form-control-label"><label>Alamat
                                                Perusahaan / Proyek</label> </td>
                                        <td width="2%" class="form-control-label"><label> :</label></td>
                                        <td>
                                            <span class="label label-danger pull-right laporan_alamat_error"></span>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <input type="text" name="laporan_alamat" id="laporan_alamat"
                                                        class="form-control" placeholder="Address">
                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                                </table>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="card" style="margin: 10px;">
                    <div class="card-body">

                        {{-- <b>Pernyataan Pemohon</b> --}}

                        <div class="row" style="margin-top: 10px;">

                            <div class="col-lg-12 col-md-12 col-sm-12">
                                <table class="table table-borderless table-responsive">

                                    {{-- <tr style="vertical-align:left;">
                            <th colspan="3" style="vertical-align: left; text-align:left" style="background-color:lightblue;"><label>Pernyataan Pemohon</label>  </th>
                        </tr> --}}

                                    <tr style="vertical-align:middle;">
                                        <td width="15%" align="right" class="form-control-label"><label>Perubahan
                                                pada Laporan</label> </td>
                                        <td width="2%" class="form-control-label"><label> :</label></td>
                                        <td>
                                            <span class="label label-danger pull-right tos1_error"></span>
                                            <p id="error_tos1" style="color: orange; display: none; font-weight: bold;">
                                            </p>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <input type="checkbox" name="tos1" id="tos1" value="1">
                                                    <label for="tos1">Setelah Laporan*) diterbitkan, kami <b>tidak
                                                            akan</b> meminta diadakannya perubahan pada laporan mengenai
                                                        tanda-tanda contoh maupun alamat peminta uji.</label><br> <br>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                                    <input type="hidden" name="bahasa2" id="bahasa2" class="form-control"
                                        value="1">
                                    <input type="hidden" name="bahasa" id="bahasa" class="form-control"
                                        value="1">

                                    <tr style="vertical-align:middle;">
                                        <td width="15%" align="right" class="form-control-label"><label>Sisa
                                                Contoh</label> </td>
                                        <td width="2%" class="form-control-label"><label> :</label></td>
                                        <td>
                                            <span class="label label-danger pull-right sisa_error"></span>
                                            <div class="radio-inline">
                                                <label>
                                                    <input type="radio" name="sisa2" id="2" value="2"
                                                        checked="checked">
                                                    Tidak Diambil
                                                </label>
                                            </div>
                                            <div class="radio-inline">
                                                <label>
                                                    <input type="radio" name="sisa2" id="1" value="1">
                                                    Diambil
                                                </label>
                                            </div>
                                            <input type="hidden" name="sisa" id="sisa" class="form-control"
                                                required>
                                        </td>
                                    </tr>

                                    <tr style="vertical-align:middle;">
                                        <td width="15%" align="right" class="form-control-label"><label>Pernyataan
                                                Pemohon</label> </td>
                                        <td width="2%" class="form-control-label"><label> :</label></td>
                                        <td>
                                            <span class="label label-danger pull-right tos2_error"></span>
                                            <p id="error_tos2" style="color: orange; display: none; font-weight: bold;">
                                            </p>
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <input type="checkbox" name="tos2" id="tos2" value="1">
                                                    {{-- <label for="tos2">Demikian permintaan ini dibuat, agar digunakan sebagaimana mestinya.</label> --}}
                                                    <label for="tos2">Kami telah mengisi data dengan benar, agar
                                                        digunakan sebagaimana mestinya.</label>
                                                    <br>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                                </table>
                            </div>

                            {{-- <div class="col-lg-6 col-md-12 col-sm-12">
                    <table class="table table-borderless table-responsive">

                        <tr style="vertical-align:middle;">
                            <td width="15%" align="right" class="form-control-label"><label>Pernyataan</label> </td>
                            <td width="2%" class="form-control-label"><label> :</label></td>
                            <td>
                                <span class="label label-danger pull-right tos2_error"></span>
                                <div class="form-group">
                                    <div class="form-line">
                                    <input type="checkbox" name="tos2" id="tos2" value="1" checked>
                                    <label for="tos2">Demikian permintaan ini dibuat, agar digunakan sebagaimana mestinya.</label><br>
                                    </div>
                                </div>
                            </td>
                        </tr>

                    </table>
                </div> --}}

                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-6">

                    </div>
                    <div class="col-lg-6">
                        <center><button type="button" class="btn btn-primary" id="btn_save">Proses Selanjutnya <i
                                    class="fa fa-arrow-right"></i></button></center>
                    </div>
                </div>

                <input type="hidden" name="tarif_baru" value="ya">
            </form>




        </div>
        <div class="box-footer" style="height:30px;">
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="simbol" role="dialog" aria-labelledby="simbolLabel" aria-hidden="true">
        <div class="modal-dialog" role="document" style="top: 50%;">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="simbolLabel">Simbol</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="input-group">
                        <input type="hidden" id="id_simbol" name="id_simbol" value="">
                        @foreach ($simbol as $row)
                            <input type="button" onclick="simbol(this.value)" value="{{ $row->simbol }}">
                        @endforeach
                    </div>
                </div>
                <div class="modal-footer">
                </div>
            </div>
        </div>
    </div>

    <script src="{{ url('assets/jquery.min.js') }}"></script>
    <script src="{{ url('assets/jquery-ui.js') }}"></script>
    <link href="{{ url('assets/datetimepicker/jquery.datetimepicker.css') }}" rel="stylesheet" type="text/css" />
    <script src="{{ url('assets/datetimepicker/jquery.datetimepicker.js') }}"></script>
    <script src="{{ url('assets/select2.min.js') }}"></script>
    <link href="{{ url('css/select2.min.css') }}" rel="stylesheet" type="text/css" />
    <script>
        $(document).ready(function() {
            $('#satker').select2();
            $('#jns_uji').select2();
            $('#dtpelanggan').select2();
            var sisa = $('input[name="sisa2"]:checked').val();
            $('#sisa').val(sisa);

            $('input:radio[name=sisa2]').change(function() {
                var sis = $('input[name="sisa2"]:checked').val();
                $('#sisa').val(sis);
            });
            //merek_error

            var date_now = '<?php echo date('Y-m-d'); ?>';

            $('#tgl_pengujian').val(date_now).trigger('change');
            $('#tgl_pengujian').attr('min', date_now);


            // $('#tgl_pengujian').datetimepicker({
            // 	dayOfWeekStart : 1,
            // 	changeYear: false,
            // 	timepicker:false,
            // 	scrollInput:false,
            // 	format:'d-m-Y',
            // 	lang:'en',
            // 	minDate: date_now
            // });


            function validateEmail(email) {
                var re =
                    /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
                return re.test(email);
            }

            $('#btn_save2').click(function() {
                alert('demo');
            });

            $('#btn_save').click(function() {
                var dtpelanggan = $('#dtpelanggan').val();
                var jns_uji = $('#jns_uji').val();
                var satker = $('#satker').val();
                var merek_sample = $('#merek_sample').val();
                var keterangan = $('#keterangan').val();
                var id_pelanggan = $('#id_pelanggan').val();
                var type_bayar = $('#type_bayar').val();

                $('.email_error').text('');
                $('.jns_uji_error').text('');
                if (id_pelanggan == '') {
                    $('.email_error').text('harus diisi');
                    return false;
                }
                if (merek_sample == '') {
                    $('.merek_error').text('harus diisi');
                    return false;
                }
                // if(keterangan == '') {
                // $('.keterangan_error').text('harus diisi');
                // return false;
                // }
                if (satker <= 0) {
                    $('.satker_err').text('satker harus diisi');
                    return false;
                }

                if (jns_uji <= 0 || jns_uji == '') {
                    $('.jns_uji_error').text('Jenis Pengujian harus dipilih');
                    return false;
                }

                if (type_bayar == null) {
                    $('.type_bayar_error').text('harus diisi');
                    return false;
                }

                var PerubahanPadaPelaporanData = document.getElementById("tos1").checked;
                var PernyataanPemohon = document.getElementById("tos2").checked;

                // console.log("tos1 : "+PerubahanPadaPelaporanData);
                // console.log("tos2 : "+PernyataanPemohon);

                if (PerubahanPadaPelaporanData == false) {
                    $("#error_tos1").text("Perubahan pada Laporan harus diceklis!");
                    $("#error_tos1").show();
                    return false;
                } else {
                    $("#error_tos1").text("");
                    $("#error_tos1").hide();
                }

                if (PernyataanPemohon == false) {
                    $("#error_tos2").text("Pernyataan Pemohon harus diceklis!");
                    $("#error_tos2").show();
                    return false;
                } else {
                    $("#error_tos2").hide();
                    $("#error_tos2").text("");
                    $("#error_tos2").hide();
                }
                var dt = $('#frm_cat').serialize();
                var dt = dt + '&id_pelanggan=' + id_pelanggan;
                //alert(dt);
                var url = "{{ URL('pengajuan/store') }}";
                $('#frm_cat').attr('action', url);
                $('#frm_cat').submit();
            });


            $("#ck1").on('click', function() {
                var nama = $("#kontak").val();
                var alamat = $("#al_kontak").val();

                if ($("#ck1:checked").length) {
                    $("#biaya_nama").val(nama);
                    $("#alamat_biaya").val(alamat);

                } else {
                    $("#biaya_nama").val(null);
                    $("#alamat_biaya").val(null);
                }
            });

            $("#ck2").on('click', function() {
                var nama = $("#kontak").val();
                var alamat = $("#al_kontak").val();

                if ($("#ck2:checked").length) {
                    $("#laporan_nama").val(nama);
                    $("#laporan_alamat").val(alamat);

                } else {
                    $("#laporan_nama").val(null);
                    $("#laporan_alamat").val(null);
                }
            });
            // hitung total tarif layanan
            function calculateTarif() {
                // var data = $('.selectpicker').selectpicker('val');
                var data = $('#layanan_l3').val();
                var total = 0;

                if (!data || !data.length) {
                    total = 0;
                } else {
                    data.forEach(function(item) {
                        dt = item.split('Þ');
                        total += parseInt(dt[2]);
                    });
                }
                $('#total').val(total);
            }

            $('.area').change(function() {
                //	alert('demo');
                if ($(this).val() != '') {
                    var select = $(this).attr('id');
                    var value = $(this).val();
                    var dependent = $(this).data('dependent');
                    var _token = $('input[name="_token"]').val();

                    $.ajax({
                        url: "{{ route('area') }}",
                        method: "POST",
                        data: {
                            select: select,
                            value: value,
                            dependent: dependent,
                            _token: _token
                        },
                        success: function(result) {
                            $('#' + dependent).html(result);
                        },
                        error: function(XMLHttpRequest, textStatus, errorThrown) {
                            console.log(XMLHttpRequest);
                        }
                    });
                }
            });
            $("#biaya_nama").autocomplete({
                source: function(request, response) {
                    $.ajax({
                        url: "{{ url('autocomplete') }}",
                        data: {
                            term: request.term
                        },
                        dataType: "json",
                        success: function(data) {
                            var resp = $.map(data, function(obj) {
                                $('#alamat_biaya').val(obj.alamat);
                                return obj.nama_pelanggan;
                            });

                            response(resp);
                        }
                    });
                },
                minLength: 1
            });

            $("#laporan_nama").autocomplete({
                source: function(request, response) {
                    $.ajax({
                        url: "{{ url('autocomplete') }}",
                        data: {
                            term: request.term
                        },
                        dataType: "json",
                        success: function(data) {
                            var resp = $.map(data, function(obj) {
                                $('#laporan_alamat').val(obj.alamat);
                                return obj.nama_pelanggan;
                            });

                            response(resp);
                        }
                    });
                },
                minLength: 1
            });
            $('.dtpelanggan').change(function() {
                //var idpelanggan	= $(this).attr('dtpelanggan');
                var value = $("[name='dtpelanggan'] option:selected").val();
                var dt = value.split('Þ');
                var kode_pelanggan = dt[1];
                var id_pelanggan = dt[0];
                var nama_pelanggan = dt[2];
                var alamat = dt[3];
                var hp = dt[4];
                var emails = dt[5];
                var type = dt[6];
                $("#l1").text(kode_pelanggan);
                $("#l2").text(nama_pelanggan);
                $("#l3").text(alamat);
                $("#l4").text(hp);
                $("#l5").text(emails);
                $("#kontak").val(nama_pelanggan);
                $("#id_pelanggan").val(id_pelanggan);
                $("#al_kontak").val(alamat);
                $("#type").val(type);
                $("#email").val(emails);
                $("#tel_kontak").val(hp);

            });
            //satker-layanan-jenis layanan selector
            $('.layanan').change(function() {
                if ($(this).val() != '') {
                    //alert('dev');
                    var type = $(this).attr('id_satker');
                    var select = 'id_satker';
                    var value = $(this).val();
                    var kode = "01";
                    var dependent = $(this).data('dependent');
                    var _token = $('input[name="_token"]').val();

                    $.ajax({
                        url: "{{ route('layanan_fetch2') }}",
                        method: "POST",
                        data: {
                            select: select,
                            value: value,
                            kode: kode,
                            type: type,
                            dependent: dependent,
                            _token: _token
                        },
                        success: function(response) {
                            $('#' + dependent).html(response);
                        },
                        error: function(XMLHttpRequest, textStatus, errorThrown) {
                            console.log(XMLHttpRequest);
                        }
                    });

                }
            });

        });


        //hide kolom kontrak
        $("#grup_kontrak").hide();
        $(".jns_pembayaran").on("change", function() {
            console.log($(this).val());

            if ($(this).val() == "02") {
                $("#kontrak").val("0");
                $("#grup_kontrak").show();
            } else {
                $("#kontrak").val("0");
                $("#grup_kontrak").hide();
            }

        });

        $(".getKontrak").on("change", function() {

            var data = $(this).val();
            var dt = data.split('Þ');

            //console.log(dt[0]);

            var url = "{{ url('pengajuan/getcontrak') }}"
            var datas = {
                _token: "{{ csrf_token() }}",
                id_user: dt[0]
            }

            var parentContrak = document.getElementById("kontrak");

            console.log(parentContrak);

            // for(var xy = 0 ; xy < parentContrak.length ; xy++){
            //         console.log(parentContrak.options[xy].value);
            // }

            $('#kontrak').find('option').remove().end();

            var selectKontrak = $("#kontrak");

            selectKontrak.append("<option value='" + 0 +
                "' id='item_kontrak_pelanggan_0' selected>-Pilih Kontrak-</option>");


            $.ajax({
                data: datas,
                url: url,
                type: "POST",
                success: function(response) {
                    console.log(response);

                    var listKontrak = response.data;

                    for (var x = 0; x < listKontrak.length; x++) {
                        selectKontrak.append("<option value='" + listKontrak[x].id_kontrak +
                            "' id='item_kontrak_pelanggan_" + listKontrak[x].id_kontrak + "'>" +
                            listKontrak[x].nomor_kontrak + "</option>");
                    }

                }
            });

            return false;
        });

        $(document).ready(function() {
            $('#simbol').on('show.bs.modal', function(event) {
                var div = $(event.relatedTarget);
                var modal = $(this);
                modal.find('#id_simbol').val(div.data('id'));
            });
        });

        function simbol(value) {
            var id = $('#id_simbol').val();
            var hasil = $('#' + id).val();
            var gabung = hasil + value;
            $('#' + id).val(gabung);
        }
    </script>
@endsection
