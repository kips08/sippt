@extends('layouts/app2')
@section('title', 'Verifikasi GRK')
@section('judul_utama', 'Verifikasi GRK')
@section('isi')
    <?php $level = Session::get('_LEVEL_NAME'); ?>

    <div class="card">
        <div class="card-header">
            <div class="card-toolbar mr-auto no-border">
                <label class="mb-0">
                    <input type="hidden" id="id-validate"
                        class="input-lg text-secondary-l1 bgc-purple-d1 ml-2 ace-switch ace-switch-onoff align-middle" />
                </label>
            </div>

            <div class="card-toolbar pl-3">
                <!-- buttons used to control/navigate the wizard -->
                <button id="wizard-1-prev" type="button"
                    class="mx-2px btn btn-outline-default btn-h-outline-primary btn-bgc-white btn-a-primary border-2 radius-1"
                    disabled>
                    <i class="fa fa-chevron-left"></i>
                </button>

                <button id="wizard-1-next" type="button"
                    class="mx-2px btn btn-outline-default btn-h-outline-primary btn-bgc-white btn-a-primary border-2 radius-1">
                    <i class="fa fa-chevron-right"></i>
                </button>

                <button id="wizard-1-finish" type="button"
                    class="d-none mx-2px px-3 btn btn-outline-success btn-h-outline-success btn-bgc-white border-2 radius-1">
                    <i class="fa fa-arrow-right"></i>
                </button>
            </div>
        </div>


        <div class="card-body">
            <div class="px-2 py-2 mb-12">
                <div>
                    <form name="frm_cat" id="frm_cat" method="post" class="form-horizontal" enctype="multipart/form-data"
                        accept-charset="utf-8" novalidate>
                        {{ csrf_field() }}
                        <div class="card" style="margin-left: 10px; margin-right: 10px;">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-6 col-sm-12 col-md-6">

                                        <table class="table table-borderless table-reponsive table-putih" border="0"
                                            style="width: 100%;">

                                            <tr style="vertical-align: middle; display: none;">
                                                <td width="30%" align="right" class="form-control-label"><label>Nomor Order</label></td>
                                                <td width="2%" class="form-control-label"><label>:</label></td>
                                                <td>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="hidden" name="no_berita_acara" id="no_berita_acara" class="form-control" value="">
                                                            <input type="hidden" name="ket_jns_pengujian" id="ket_jns_pengujian" class="form-control" value="Verifikasi">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            @if ($level == 'Pelanggan')
                                                <tr style="vertical-align: middle;">
                                                    <td width="35%" align="right" class="form-control-label">
                                                        <label>Kode Pelanggan</label>
                                                    </td>
                                                    <td width="2%" class="form-control-label"><label>:</label></td>
                                                    <td>
                                                        <input type="hidden" name="kode_pelanggan" id="kode_pelanggan"
                                                            class="form-control" value="{{ Session::get('_KDPEL') }}"
                                                            disabled>
                                                        {{ $pelanggan->kode_pelanggan }}
                                                        <input type="hidden" name="type" id="type"
                                                            class="form-control" value="{{ $pelanggan->type }}"
                                                            required="">
                                                    </td>
                                                </tr>

                                                <tr style="vertical-align:middle;">
                                                    <td width="30%" align="right" class="form-control-label">
                                                        <label>Nama Kontak (*)</label>
                                                    </td>
                                                    <td width="2%" class="form-control-label"><label> :</label></td>
                                                    <td>
                                                        <input type="hidden" name="kontak" id="kontak"
                                                            class="form-control" value="{{ $pelanggan->nama_pelanggan }}"
                                                            required="">
                                                        {{ $pelanggan->nama_pelanggan }}
                                                    </td>
                                                </tr>

                                                <tr style="vertical-align:middle;">
                                                    <td width="30%" align="right" class="form-control-label">
                                                        <label>Alamat Kontak (*)</label>
                                                    </td>
                                                    <td width="2%" class="form-control-label"><label> :</label></td>
                                                    <td>
                                                        {{ $pelanggan->alamat }}
                                                        <input type="hidden" name="al_kontak" id="al_kontak"
                                                            value="{{ $pelanggan->alamat }}" class="form-control"
                                                            placeholder="Enter your address" required="">
                                                    </td>
                                                </tr>
                                            @else
                                                <tr style="vertical-align: middle;">
                                                    <td width="35%" align="right" class="form-control-label">
                                                        <label>Pilih Pelanggan</label>
                                                    </td>
                                                    <td width="2%" class="form-control-label"><label>:</label>
                                                    </td>
                                                    <td width="73%">
                                                        <div class="form-group">
                                                            <div class="form-line">
                                                                <select style="width: 100%;" name="dtpelanggan"
                                                                    id="dtpelanggan" class="form-control dtpelanggan"
                                                                    required>
                                                                    <option value="0" selected>-Pilih Pelanggan-
                                                                    </option>
                                                                    @if (!empty($pelanggan))
                                                                        @foreach ($pelanggan as $p)
                                                                            <option
                                                                                value="{{ $p->id }}Þ{{ $p->kode_pelanggan }}Þ{{ $p->nama_pelanggan }}Þ{{ $p->alamat }}Þ{{ $p->hp }}Þ{{ $p->emails }}Þ{{ $p->type }}">
                                                                                {{ $p->nama_pelanggan }}
                                                                            </option>
                                                                        @endforeach
                                                                    @endif
                                                                </select>

                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>

                                                <tr style="vertical-align: middle;">
                                                    <td width="25%" align="right" class="form-control-label">
                                                        <label>Kode Pelanggan</label>
                                                    </td>
                                                    <td width="2%" class="form-control-label"><label>:</label>
                                                    </td>
                                                    <td>
                                                        <div class="form-group">
                                                            <div class="form-line">
                                                                <label id="l1"></label>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>

                                                <tr style="vertical-align:middle;">
                                                    <td width="25%" align="right" class="form-control-label">
                                                        <label>Nama Kontak (*)</label>
                                                    </td>
                                                    <td width="2%" class="form-control-label"><label> :</label>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="label text-danger form-text pull-right kontak_error"></span>
                                                        <div class="form-group">
                                                            <div class="form-line">
                                                                <label id="l2"></label>
                                                                <input type="hidden" name="kontak" id="kontak"
                                                                    class="form-control" value="" required="">
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endif
                                        </table>
                                    </div>
                                    <div class="col-lg-6 col-sm-12 col-md-6">
                                        <table class="table table-borderless table-reponsive table-putih"
                                            style="width: 100%;">
                                            @if ($level == 'Pelanggan')
                                                <tr style="vertical-align:middle;">
                                                    <td width="35%" align="right" class="form-control-label">
                                                        <label>No Telepon / HP (*)</label>
                                                    </td>
                                                    <td width="2%" class="form-control-label"><label> :</label>
                                                    </td>
                                                    <td>
                                                        {{ $pelanggan->hp }}
                                                        <input type="hidden" name="tel_kontak" id="tel_kontak"
                                                            class="form-control" value="{{ $pelanggan->hp }}"
                                                            required="">
                                                    </td>
                                                </tr>

                                                <tr style="vertical-align:middle;">
                                                    <td width="30%" align="right" class="form-control-label">
                                                        <label>Email (*)</label>
                                                    </td>
                                                    <td width="2%" class="form-control-label"><label> :</label>
                                                    </td>
                                                    <td>
                                                        <input type="hidden" name="email" id="email"
                                                            class="form-control" value="{{ $pelanggan->emails }}"
                                                            required="">
                                                        {{ $pelanggan->emails }}
                                                    </td>
                                                </tr>
                                            @else
                                                <tr style="vertical-align:middle;">
                                                    <td width="25%" align="right" class="form-control-label">
                                                        <label>Alamat Kontak (*)</label>
                                                    </td>
                                                    <td width="2%" class="form-control-label"><label> :</label>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="label text-danger form-text pull-right al_kontak_error"></span>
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
                                                    <td width="15%" align="right" class="form-control-label">
                                                        <label>No Telepon / HP (*)</label>
                                                    </td>
                                                    <td width="2%" class="form-control-label"><label> :</label>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="label text-danger form-text pull-right tel_kontak_error"></span>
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
                                                    <td width="15%" align="right" class="form-control-label">
                                                        <label>Email (*)</label>
                                                    </td>
                                                    <td width="2%" class="form-control-label"><label> :</label>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="label text-danger form-text pull-right email_error"></span>
                                                        <div class="form-group">
                                                            <div class="form-line">
                                                                <label id="l5"></label>
                                                                <input type="hidden" name="email" id="email"
                                                                    class="form-control" value="" required="">
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endif
                                        </table>
                                    </div>
                                </div>

                                @if ($type == 'perusahaan')
                                    <div class="row">
                                        <div class="col-lg-6 col-md-6 col-sm-12">
                                            <table class="table table-borderless table-reponsive">

                                                <tr style="vertical-align:middle;">
                                                    <td width="30%" align="right" class="form-control-label">
                                                        <label>Nama Perusahaan</label>
                                                    </td>
                                                    <td width="2%" class="form-control-label"><label> :</label>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="label text-danger form-text pull-right perusahaan_error"></span>
                                                        <div class="form-group">
                                                            <div class="form-line">
                                                                <input type="text" name="perusahaan" id="perusahaan"
                                                                    class="form-control" placeholder="Enter your company"
                                                                    required="">
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>

                                                <tr style="vertical-align:middle;">
                                                    <td width="30%" align="right" class="form-control-label">
                                                        <label>Nama Kontak Person</label>
                                                    </td>
                                                    <td width="2%" class="form-control-label"><label> :</label>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="label text-danger form-text pull-right al_prs_error"></span>
                                                        <div class="form-group">
                                                            <div class="form-line">
                                                                <input type="hidden" name="al_prs" id="al_prs"
                                                                    class="form-control"
                                                                    placeholder="Enter your company address"
                                                                    required="">
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>

                                                <tr style="vertical-align:middle;">
                                                    <td width="30%" align="right" class="form-control-label">
                                                        <label>No Kontak Person </label>
                                                    </td>
                                                    <td width="2%" class="form-control-label"><label> :</label>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="label text-danger form-text pull-right tel_prs_error"></span>
                                                        <div class="form-group">
                                                            <div class="form-line">
                                                                <input type="text" name="tel_prs" id="tel_prs"
                                                                    class="form-control"
                                                                    placeholder="Enter your company phone" required="">
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>

                                            </table>
                                        </div>
                                    </div>
                                @endif

                            </div>
                        </div>

                        <div class="card" style="margin-left: 10px; margin-right: 10px;">
                            <div class="card-body">

                                <div class="row">

                                    <div class="col-lg-6 col-sm-12">
                                        <table class="table table-borderless">
                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label">
                                                    <label>Tanggal*</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td width="82%">
                                                    <span
                                                        class="label text-danger form-text pull-right tgl_pengujian_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" name="tgl_pengujian" id="tgl_pengujian"
                                                                class="form-control"
                                                                placeholder="Please choose a date ..." required
                                                                style="width: 70%;">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align: middle;">
                                                <td width="30%" align="right" class="form-control-label">
                                                    <label>Balai Verifikasi*</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label>:</label></td>
                                                <td>
                                                    <span
                                                        class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 satker_err"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <select name="satker" id="satker"
                                                                class="form-control layanan select2"
                                                                data-dependent="jns_uji" style="width: 70%;">
                                                                <option value="0" selected>-Pilih Balai Verifikasi-
                                                                </option>
                                                                @if (!empty($satker))
                                                                    @foreach ($satker as $s)
                                                                        <option value="{{ $s->id_satker }}">
                                                                            {{ $s->nama_satker }}
                                                                        </option>
                                                                    @endforeach
                                                                @endif
                                                            </select>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label">
                                                    <label>Jenis Pengajuan*</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span
                                                        class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 jns_uji_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <select name="jns_uji" id="jns_uji"
                                                                class="form-control dynamic" style="width: 70%;">
                                                                <option value="" disabled selected>
                                                                    Pilih Jenis Pengajuan
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            {{-- <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label">
                                                    <label>Jenis Pembayaran</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td style="padding-top: 0px;">
                                                    <span
                                                        class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 type_bayar_error"></span>
                                                    <br>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <select class="form-control jns_pembayaran" name="type_bayar"
                                                                id="type_bayar" style="width: 70%;">
                                                                <option value="" disabled selected>--Pilih Tipe
                                                                    Bayar--</option>
                                                                @if (!empty($type_bayar))
                                                                    @foreach ($type_bayar as $s)
                                                                        <option value="{{ $s->kode_bayar }}">
                                                                            {{ $s->kode_bayar }} -
                                                                            {{ $s->nama_bayar }}
                                                                        </option>
                                                                    @endforeach
                                                                @endif
                                                            </select>
                                                        </div>
                                                    </div>
                                                    @if ($level == 'Pelanggan')
                                                        <input type="hidden" name="type" id="type"
                                                            class="form-control" placeholder="Quantity"
                                                            value="{{ $pelanggan->type }}">
                                                    @else
                                                        <input type="hidden" name="type" id="type"
                                                            class="form-control" placeholder="Quantity" value="">
                                                        <input type="hidden" name="id_pelanggan" id="id_pelanggan"
                                                            class="form-control" value="">
                                                    @endif
                                                </td>
                                            </tr> --}}

                                            <tr style="vertical-align: middle;" id="grup_kontrak">
                                                <td width="30%" align="right" class="form-control-label">
                                                    <label>Dokumen Kontrak</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label>:</label></td>
                                                <td>
                                                    <span
                                                        class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 satker_err"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <select name="kontrak" id="kontrak" class="form-control"
                                                                data-dependent="jns_uji" style="width: 70%;">
                                                                <option value="0" selected>-Pilih Kontrak-
                                                                </option>
                                                                @if (!empty($kontrak))
                                                                    @foreach ($kontrak as $s)
                                                                        <option value="{{ $s->id_kontrak }}">
                                                                            {{ $s->nomor_kontrak }} -
                                                                            {{ $s->Keterangan_kontrak }}
                                                                        </option>
                                                                    @endforeach
                                                                @endif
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
                                                <td width="30%" align="right" class="form-control-label">
                                                    <label>
                                                        Verifikasi GRK*
                                                    </label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span
                                                        class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 merek_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" name="merek_sample" id="merek_sample"
                                                                class="form-control" placeholder="Merek Contoh" required>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr style="vertical-align:middle;">
                                                <span class="label text-danger form-text pull-right merk_error"></span>
                                                <td width="30%" align="right" class="form-control-label">
                                                    <label>Acuan Peraturan*</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span
                                                        class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 merek_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" name="acuan" id="acuan"
                                                                class="form-control" placeholder="Acuan Peraturan"
                                                                required>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <input type="hidden" name="nama_barang" id="nama_barang"
                                                class="form-control" placeholder="Sample" required>


                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label">
                                                    <label>Ruang Lingkup yang di ajukan*</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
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
                                                <td width="30%" align="right" class="form-control-label">
                                                    <label>Uraian mengenai penawaran yang dikehendaki*</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span
                                                        class="label text-danger form-text pull-right uraian_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <textarea class="form-control" name="uraian" id="uraian" rows="4"
                                                                placeholder="Description of the certification required"></textarea>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card" style="margin-left: 10px; margin-right: 10px;">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-12 col-sm-12">
                                        <table class="table table-borderless">
                                            <tr style="vertical-align:middle;">
                                                <td colspan="3" align="left" class="form-control-label"
                                                    style="background-color:lightblue;">
                                                    <label>
                                                        Informasi Organisasi*
                                                    </label>
                                                    <input type="hidden" name="submission_type" value="verifikasi">
                                                </td>

                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label">
                                                    <label>Nama Pemilik*</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span
                                                        class="label text-danger form-text pull-right nama_pemilik_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" name="nama_pemilik" id="nama_pemilik"
                                                                class="form-control" placeholder="Nama Pemilik"
                                                                required="">

                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label">
                                                    <label>Nama Pimpinan*</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span
                                                        class="label text-danger form-text pull-right nama_pimpinan_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" name="nama_pimpinan" id="nama_pimpinan"
                                                                class="form-control" placeholder="Nama Pimpinan"
                                                                required="">

                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label">
                                                    <label>Nama Penanggung Jawab Program*</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span
                                                        class="label text-danger form-text pull-right nama_pj_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" name="nama_pj" id="nama_pj"
                                                                class="form-control" placeholder="Nama Penanggung Jawab"
                                                                required="">

                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label">
                                                    <label>Jumlah Fasilitas*</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span
                                                        class="label text-danger form-text pull-right jumlah_fasilitas_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="number" name="jumlah_fasilitas"
                                                                id="jumlah_fasilitas" class="form-control"
                                                                placeholder="Jumlah fasilitas" required="">

                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label">
                                                    <label>Kriteria Verifikasi*</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span
                                                        class="label text-danger form-text pull-right kriteria_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-inline">
                                                            <input class="form-check-input" type="radio"
                                                                name="kriteria" id="kriteria1" value="14064-1">

                                                            <label class="form-check-label" for="kriteria1">
                                                                14064-1
                                                            </label>
                                                        </div>

                                                        <div class="form-inline">
                                                            <input class="form-check-input" type="radio"
                                                                name="kriteria" id="kriteria2" value="lainnya">

                                                            <label class="form-check-label" for="kriteria2">
                                                                Lainnya
                                                            </label>
                                                        </div>

                                                        <div class="form-inline d-none kriteria_lain">
                                                            <input type="text" name="kriteria_lainnya"
                                                                id="kriteria_lainnya" class="form-control"
                                                                placeholder="Kirteria">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label">
                                                    <label>Periode Pelaporan*</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span
                                                        class="label text-danger form-text pull-right periode_error"></span>
                                                    <div class="d-flex justify-content-around">
                                                        <input type="text" name="periode_start" id="periode_start"
                                                            class="form-control mr-2" placeholder="Tgl Mulai"
                                                            required="">

                                                        <input type="text" name="periode_end" id="periode_end"
                                                            class="form-control ml-2" placeholder="Tgl Selesai"
                                                            required="">
                                                    </div>

                                                    <script>
                                                        $(document).ready(function() {
                                                            $('#periode_start').datetimepicker({
                                                                format: 'd-m-Y',
                                                                timepicker: false,
                                                                scrollInput: false
                                                            });

                                                            $('#periode_end').datetimepicker({
                                                                format: 'd-m-Y',
                                                                timepicker: false,
                                                                scrollInput: false,
                                                                onShow: function(ct) {
                                                                    this.setOptions({
                                                                        minDate: $('#periode_start').val() ? $('#periode_start').val() : false
                                                                    })
                                                                }
                                                            });
                                                        });
                                                    </script>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label">
                                                    <label>Jumlah Karyawan*</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span
                                                        class="label text-danger form-text pull-right jumlah_karyawan_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="number" name="jumlah_karyawan"
                                                                id="jumlah_karyawan" class="form-control"
                                                                placeholder="Jumlah Karyawan" required="">

                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label">
                                                    <label>Deskripsi aktivitas perusahaan*</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span
                                                        class="label text-danger form-text pull-right deskripsi_aktivitas_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <textarea name="deskripsi_aktivitas" id="deskripsi_aktivitas" class="form-control" required=""></textarea>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card" style="margin-left: 10px; margin-right: 10px;">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-12 col-sm-12">
                                        <table class="table table-borderless">
                                            <tr style="vertical-align:middle;">
                                                <td colspan="3" align="left" class="form-control-label"
                                                    style="background-color:lightblue;">
                                                    <label>
                                                        Informasi Lingkup
                                                    </label>
                                                </td>

                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label">
                                                    <label>Batasan Organisasi (organizational
                                                        boundary)*</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span
                                                        class="label text-danger form-text pull-right bt_organisasi_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-inline">
                                                            <input class="form-check-input" type="radio"
                                                                name="bt_organisasi" id="bt_organisasi1"
                                                                value="Pendekatan kendali (operational control)">

                                                            <label class="form-check-label" for="bt_organisasi1">
                                                                Pendekatan kendali (operational control)
                                                            </label>
                                                        </div>

                                                        <div class="form-inline">
                                                            <input class="form-check-input" type="radio"
                                                                name="bt_organisasi" id="bt_organisasi2"
                                                                value="Pendekatan saham (equity share control)">

                                                            <label class="form-check-label" for="bt_organisasi2">
                                                                Pendekatan saham (equity share control)
                                                            </label>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label">
                                                    <label>Batasan Pelaporan (reporting boundary)*</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span
                                                        class="label text-danger form-text pull-right bt_pelaporan_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-inline">
                                                            <input class="form-check-input" type="checkbox"
                                                                name="bt_pelaporan[]" id="bt_pelaporan1"
                                                                value="Kategori 1 (Emisi langsung)">

                                                            <label class="form-check-label"
                                                                for="Kategori 1 (Emisi langsung)">
                                                                Kategori 1 (Emisi langsung)
                                                            </label>
                                                        </div>

                                                        <div class="form-inline">
                                                            <input class="form-check-input" type="checkbox"
                                                                name="bt_pelaporan[]" id="bt_pelaporan2"
                                                                value="Kategori 2 (Emisi tidak langsung dari energi yang diimpor)">

                                                            <label class="form-check-label" for="bt_pelaporan2">
                                                                Kategori 2 (Emisi tidak langsung dari energi yang
                                                                diimpor)
                                                            </label>
                                                        </div>

                                                        <div class="form-inline">
                                                            <input class="form-check-input" type="checkbox"
                                                                name="bt_pelaporan[]" id="bt_pelaporan3"
                                                                value="Kategori 3 (Emisi tidak langsung dari transportasi)">

                                                            <label class="form-check-label" for="bt_pelaporan3">
                                                                Kategori 3 (Emisi tidak langsung dari transportasi)
                                                            </label>
                                                        </div>

                                                        <div class="form-inline">
                                                            <input class="form-check-input" type="checkbox"
                                                                name="bt_pelaporan[]" id="bt_pelaporan4"
                                                                value="Kategori 4 (Emisi tidak langsung dari produk yang digunakan oleh organisasi)">

                                                            <label class="form-check-label" for="bt_pelaporan4">
                                                                Kategori 4 (Emisi tidak langsung dari produk yang
                                                                digunakan oleh organisasi)
                                                            </label>
                                                        </div>

                                                        <div class="form-inline">
                                                            <input class="form-check-input" type="checkbox"
                                                                name="bt_pelaporan[]" id="bt_pelaporan5"
                                                                value="Kategori 5 (Emisi tidak langsung dari penggunaan produk organisasi)">

                                                            <label class="form-check-label" for="bt_pelaporan5">
                                                                Kategori 5 (Emisi tidak langsung dari penggunaan produk
                                                                organisasi)
                                                            </label>
                                                        </div>

                                                        <div class="form-inline">
                                                            <input class="form-check-input" type="checkbox"
                                                                name="bt_pelaporan[]" id="bt_pelaporan6"
                                                                value="Kategori 6 (Emisi tidak langsung dari sumber lain)">

                                                            <label class="form-check-label" for="bt_pelaporan6">
                                                                Kategori 6 (Emisi tidak langsung dari sumber lain)
                                                            </label>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label">
                                                    <label>Jenis Inventarisasi GRK*</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span
                                                        class="label text-danger form-text pull-right bt_jns_invetarisasi_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-inline">
                                                            <input class="form-check-input" type="checkbox"
                                                                name="bt_jns_invetarisasi[]" id="bt_jns_invetarisasi1"
                                                                value="Emisi GRK">

                                                            <label class="form-check-label" for="bt_jns_invetarisasi1">
                                                                Emisi GRK
                                                            </label>
                                                        </div>

                                                        <div class="form-inline">
                                                            <input class="form-check-input" type="checkbox"
                                                                name="bt_jns_invetarisasi[]" id="bt_jns_invetarisasi2"
                                                                value="Serapan GRK">

                                                            <label class="form-check-label" for="bt_jns_invetarisasi2">
                                                                Serapan GRK
                                                            </label>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label">
                                                    <label>Jenis Emisi/Serapan GRK*</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span
                                                        class="label text-danger form-text pull-right bt_jns_emisi_error"></span>
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <div class="form-inline">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="bt_jns_emisi[]" id="bt_jns_emisi1"
                                                                    value="CO2">

                                                                <label class="form-check-label" for="bt_jns_emisi1">
                                                                    CO<sub>2<sub>
                                                                </label>

                                                            </div>

                                                            <div class="form-inline">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="bt_jns_emisi[]" id="bt_jns_emisi2"
                                                                    value="CH4">

                                                                <label class="form-check-label" for="bt_jns_emisi2">
                                                                    CH<sub>4<sub>
                                                                </label>
                                                            </div>
                                                            <div class="form-inline">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="bt_jns_emisi[]" id="bt_jns_emisi3"
                                                                    value="N2O">

                                                                <label class="form-check-label" for="bt_jns_emisi3">
                                                                    N<sub>2</sub>O
                                                                </label>
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="form-inline">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="bt_jns_emisi[]" id="bt_jns_emisi4"
                                                                    value="HFCS">

                                                                <label class="form-check-label" for="bt_jns_emisi4">
                                                                    HFC<sub>s<sub>
                                                                </label>
                                                            </div>
                                                            <div class="form-inline">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="bt_jns_emisi[]" id="bt_jns_emisi5"
                                                                    value="PFCS">

                                                                <label class="form-check-label" for="bt_jns_emisi5">
                                                                    PFC<sub>s<sub>
                                                                </label>
                                                            </div>
                                                            <div class="form-inline">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="bt_jns_emisi[]" id="bt_jns_emisi6"
                                                                    value="SF6">

                                                                <label class="form-check-label" for="bt_jns_emisi6">
                                                                    SF<sub>6<sub>
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label">
                                                    <label>Metodologi Pengumpulan Data*</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span
                                                        class="label text-danger form-text pull-right metodologi_pengumpulan_data_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-inline">
                                                            <input class="form-check-input" type="radio"
                                                                name="metodologi_pengumpulan_data"
                                                                id="metodologi_pengumpulan_data1" value="Sistem manual">

                                                            <label class="form-check-label"
                                                                for="metodologi_pengumpulan_data1">
                                                                Sistem manual
                                                            </label>
                                                        </div>

                                                        <div class="form-inline">
                                                            <input class="form-check-input" type="radio"
                                                                name="metodologi_pengumpulan_data"
                                                                id="metodologi_pengumpulan_data2"
                                                                value="Sistem terkomputerisasi">

                                                            <label class="form-check-label"
                                                                for="metodologi_pengumpulan_data2">
                                                                Sistem terkomputerisasi
                                                            </label>
                                                        </div>

                                                        <div class="form-inline">
                                                            <input class="form-check-input" type="radio"
                                                                name="metodologi_pengumpulan_data"
                                                                id="metodologi_pengumpulan_data3" value="Kombinasi">

                                                            <label class="form-check-label"
                                                                for="metodologi_pengumpulan_data3">
                                                                Kombinasi
                                                            </label>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label">
                                                    <label>Tingkat Transfer Data*</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span
                                                        class="label text-danger form-text pull-right tingkat_transfer_data_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="tel" name="tingkat_transfer_data"
                                                                id="tingkat_transfer_data" class="form-control"
                                                                placeholder="Tingkat Transfer Data" required=""
                                                                maxlength="2">

                                                        </div>
                                                    </div>
                                                    <span class="text-secondary"><i class="fa fa-info-circle mr-2"></i>Jumlah tingkat level transferdata dari
                                                        paling Bawah sampai sentral data</span>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label">
                                                    <label>Materialitas (materiality)*</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span
                                                        class="label text-danger form-text pull-right materialitas_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-inline">
                                                            <input class="form-check-input" type="radio"
                                                                name="materialitas" id="materialitas1" value="5">

                                                            <label class="form-check-label" for="materialitas1">
                                                                ≤ 5% (jika tidak ditetapkan oleh program)
                                                            </label>
                                                        </div>

                                                        <div class="form-inline">
                                                            <input class="form-check-input" type="radio"
                                                                name="materialitas" id="materialitas2" value="lainya">


                                                            <div class="form-inline mr-2">
                                                                <label class="form-check-label" for="materialitas2">
                                                                    ≤
                                                                </label>
                                                                <input type="number" name="materialitas_lain"
                                                                    id="materialitas_lain" class="form-control"
                                                                    placeholder="Kriteria">
                                                                <label class="form-check-label" for="materialitas2">
                                                                    % (jika ditetapkan oleh program)
                                                                </label>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label">
                                                    <label>Tingkat Jaminan (level of assurance)*</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span
                                                        class="label text-danger form-text pull-right tingkat_jaminan_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-inline">
                                                            <input class="form-check-input" type="radio"
                                                                name="tingkat_jaminan" id="tingkat_jaminan1"
                                                                value="Tingkat wajar (reasonable level)">

                                                            <label class="form-check-label" for="tingkat_jaminan1">
                                                                Tingkat wajar (reasonable level)
                                                            </label>
                                                        </div>

                                                        <div class="form-inline">
                                                            <input class="form-check-input" type="radio"
                                                                name="tingkat_jaminan" id="tingkat_jaminan1"
                                                                value="Tingkat terbatas (limited level)">

                                                            <label class="form-check-label" for="tingkat_jaminan1">
                                                                Tingkat terbatas (limited level)
                                                            </label>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td colspan="3">
                                                    <span class="text-secondary"><i class="fa fa-info-circle mr-2"></i>Apabila perusahaan terdapat emisi yang di
                                                        hasilkan dari 1.1 s/d 1.5 maka wajib dilaporkan</span>
                                                </td>
                                            </tr>
                                            <!-- table Kategori -->
                                            <tr>
                                                <table class="needs-validation">
                                                    <thead>
                                                        <tr>
                                                            <th>Kategori dan Sub Kategori</th>
                                                            <th>Sumber Emisi/Serapan</th>
                                                            <th>Jumlah Emisi/Serapan* (ton CO<sub>2</sub>e)</th>
                                                            <th>Justifikasi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="category-header">
                                                            <td colspan="4">Kategori 1 Emisi dan Serapan GRK
                                                                langsung</td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="form-check">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="checkbox" id="1_1">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="hidden" name="kategori_emisi[0][code]"
                                                                        value="1_1">
                                                                    <label class="form-check-label" for="defaultCheck1">
                                                                        1.1 Pembakaran tidak bergerak
                                                                    </label>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[0][emisi]"
                                                                            id="kategori_1_1_emisi" class="form-control"
                                                                            disabled>
                                                                        <span class="error-feedback"></span>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="number"
                                                                            name="kategori_emisi[0][jumlah]"
                                                                            id="kategori_1_1_jumlah" class="form-control"
                                                                            disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[0][justifikasi]"
                                                                            id="kategori_1_1_justifikasi"
                                                                            class="form-control" required>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="form-check">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="hidden" name="kategori_emisi[1][code]"
                                                                        value="1_2">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="checkbox" id="1_2" value=""
                                                                        id="defaultCheck1"> 1.2 Pembakaran bergerak
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[1][emisi]"
                                                                            id="kategori_1_2_emisi" class="form-control"
                                                                            disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="number"
                                                                            name="kategori_emisi[1][jumlah]"
                                                                            id="kategori_1_2_jumlah" class="form-control"
                                                                            disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[1][justifikasi]"
                                                                            id="kategori_1_2_justifikasi"
                                                                            class="form-control" required>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="form-check">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="hidden" name="kategori_emisi[2][code]"
                                                                        value="1_3">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="checkbox" id="1_3" value=""
                                                                        id="defaultCheck1"> 1.3 Proses Industri
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[2][emisi]"
                                                                            id="kategori_1_3_emisi" class="form-control"
                                                                            disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="number"
                                                                            name="kategori_emisi[2][jumlah]"
                                                                            id="kategori_1_3_jumlah" class="form-control"
                                                                            disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[2][justifikasi]"
                                                                            id="kategori_1_3_justifikasi"
                                                                            class="form-control" required>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="form-check">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="hidden" name="kategori_emisi[3][code]"
                                                                        value="1_5">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="checkbox" id="1_4" value=""
                                                                        id="defaultCheck1"> 1.4 Fugitive
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[3][emisi]"
                                                                            id="kategori_1_4_emisi" class="form-control"
                                                                            disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="number"
                                                                            name="kategori_emisi[3][jumlah]"
                                                                            id="kategori_1_4_jumlah" class="form-control"
                                                                            disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[3][justifikasi]"
                                                                            id="kategori_1_4_justifikasi"
                                                                            class="form-control" required>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="form-check">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="hidden" name="kategori_emisi[4][code]"
                                                                        value="1_5">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="checkbox" id="1_5" value=""
                                                                        id="defaultCheck1"> 1.5 Penggunaan lahan
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[4][emisi]"
                                                                            id="kategori_1_5_emisi" class="form-control"
                                                                            disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="number"
                                                                            name="kategori_emisi[4][jumlah]"
                                                                            id="kategori_1_5_jumlah" class="form-control"
                                                                            disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[4][justifikasi]"
                                                                            id="kategori_1_5_justifikasi"
                                                                            class="form-control" required>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr class="category-header">
                                                            <td colspan="4">Kategori 2 Emisi GRK tidak langsung dari
                                                                energi yang diimpor</td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="form-check">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="hidden" name="kategori_emisi[5][code]"
                                                                        value="2_1">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="checkbox" id="2_1" value=""
                                                                        id="defaultCheck1"> 2.1 Penggunaan listrik dan
                                                                    energi yang diimpor (seperti dari PLN, dll)
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[5][emisi]"
                                                                            id="kategori_2_1_emisi" class="form-control"
                                                                            disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="number"
                                                                            name="kategori_emisi[5][jumlah]"
                                                                            id="kategori_2_1_jumlah" class="form-control"
                                                                            disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[5][justifikasi]"
                                                                            id="kategori_2_1_justifikasi"
                                                                            class="form-control" required>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="form-check">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="hidden" name="kategori_emisi[6][code]"
                                                                        value="2_2">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="checkbox" id="2_2" value=""
                                                                        id="defaultCheck1"> 2.2 Penggunaan energi yang
                                                                    diimpor selain listrik
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[6][emisi]"
                                                                            id="kategori_2_2_emisi" class="form-control"
                                                                            disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="number"
                                                                            name="kategori_emisi[6][jumlah]"
                                                                            id="kategori_2_2_jumlah"
                                                                            class="form-control" disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[6][justifikasi]"
                                                                            id="kategori_2_2_justifikasi"
                                                                            class="form-control" required>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr class="category-header">
                                                            <td colspan="4">Kategori 3 Emisi GRK tidak langsung dari
                                                                transportasi</td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="form-check">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="hidden" name="kategori_emisi[7][code]"
                                                                        value="3_1">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="checkbox" id="3_1" value=""
                                                                        id="defaultCheck1"> 3.1 Transportasi dan
                                                                    distribusi di hulu
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[7][emisi]"
                                                                            id="kategori_3_1_emisi" class="form-control"
                                                                            disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="number"
                                                                            name="kategori_emisi[7][jumlah]"
                                                                            id="kategori_3_1_jumlah"
                                                                            class="form-control" disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[7][justifikasi]"
                                                                            id="kategori_3_1_justifikasi"
                                                                            class="form-control" required>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="form-check">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="hidden" name="kategori_emisi[8][code]"
                                                                        value="3_2">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="checkbox" id="3_2" value=""
                                                                        id="defaultCheck1"> 3.2 Transportasi dan
                                                                    distribusi di hilir
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[8][emisi]"
                                                                            id="kategori_3_2_emisi" class="form-control"
                                                                            disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="number"
                                                                            name="kategori_emisi[8][jumlah]"
                                                                            id="kategori_3_2_jumlah"
                                                                            class="form-control" disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[8][justifikasi]"
                                                                            id="kategori_3_2_justifikasi"
                                                                            class="form-control" required>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="form-check">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="hidden" name="kategori_emisi[9][code]"
                                                                        value="3_3">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="checkbox" id="3_3" value=""
                                                                        id="defaultCheck1"> 3.3 Transportasi perjalanan
                                                                    karyawan
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[9][emisi]"
                                                                            id="kategori_3_3_emisi" class="form-control"
                                                                            disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="number"
                                                                            name="kategori_emisi[9][jumlah]"
                                                                            id="kategori_3_3_jumlah"
                                                                            class="form-control" disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[9][justifikasi]"
                                                                            id="kategori_3_3_justifikasi"
                                                                            class="form-control" required>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="form-check">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="hidden" name="kategori_emisi[10][code]"
                                                                        value="3_4">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="checkbox" id="3_4" value=""
                                                                        id="defaultCheck1"> 3.4 Transportasi klien dan
                                                                    pengunjung
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[10][emisi]"
                                                                            id="kategori_3_4_emisi" class="form-control"
                                                                            disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="number"
                                                                            name="kategori_emisi[10][jumlah]"
                                                                            id="kategori_3_4_jumlah"
                                                                            class="form-control" disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[10][justifikasi]"
                                                                            id="kategori_3_4_justifikasi"
                                                                            class="form-control" required>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="form-check">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="hidden" name="kategori_emisi[11][code]"
                                                                        value="3_5">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="checkbox" id="3_5" value=""
                                                                        id="defaultCheck1"> 3.5 Transportasi perjalanan
                                                                    bisnis
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[11][emisi]"
                                                                            id="kategori_3_5_emisi" class="form-control"
                                                                            disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="number"
                                                                            name="kategori_emisi[11][jumlah]"
                                                                            id="kategori_3_5_jumlah"
                                                                            class="form-control" disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[11][justifikasi]"
                                                                            id="kategori_3_5_justifikasi"
                                                                            class="form-control" required>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr class="category-header">
                                                            <td colspan="4">
                                                                Kategori 4 Emisi GRK tidak langsung dari produk yang
                                                                digunakan oleh organisasi
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="form-check">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="hidden" name="kategori_emisi[12][code]"
                                                                        value="4_1">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="checkbox" id="4_1" value=""
                                                                        id="defaultCheck1"> 4.1 Pengadaan barang produksi
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[12][emisi]"
                                                                            id="kategori_4_1_emisi" class="form-control"
                                                                            disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="number"
                                                                            name="kategori_emisi[12][jumlah]"
                                                                            id="kategori_4_1_jumlah"
                                                                            class="form-control" disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[12][justifikasi]"
                                                                            id="kategori_4_1_justifikasi"
                                                                            class="form-control" required>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="form-check">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="hidden" name="kategori_emisi[13][code]"
                                                                        value="4_2">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="checkbox" id="4_2" value=""
                                                                        id="defaultCheck1"> 4.2 Pengadaan barang modal
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[13][emisi]"
                                                                            id="kategori_4_2_emisi" class="form-control"
                                                                            disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="number"
                                                                            name="kategori_emisi[13][jumlah]"
                                                                            id="kategori_4_2_jumlah"
                                                                            class="form-control" disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[13][justifikasi]"
                                                                            id="kategori_4_2_justifikasi"
                                                                            class="form-control" required>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="form-check">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="hidden" name="kategori_emisi[14][code]"
                                                                        value="4_3">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="checkbox" id="4_3" value=""
                                                                        id="defaultCheck1"> 4.3 Pemusnahan limbah padat
                                                                    dan cair
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[14][emisi]"
                                                                            id="kategori_4_3_emisi" class="form-control"
                                                                            disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="number"
                                                                            name="kategori_emisi[14][jumlah]"
                                                                            id="kategori_4_3_jumlah"
                                                                            class="form-control" disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[14][justifikasi]"
                                                                            id="kategori_4_3_justifikasi"
                                                                            class="form-control" required>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="form-check">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="hidden" name="kategori_emisi[15][code]"
                                                                        value="4_4">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="checkbox" id="4_4" value=""
                                                                        id="defaultCheck1"> 4.4 Penggunaan aset-aset
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[15][emisi]"
                                                                            id="kategori_4_4_emisi" class="form-control"
                                                                            disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="number"
                                                                            name="kategori_emisi[15][jumlah]"
                                                                            id="kategori_4_4_jumlah"
                                                                            class="form-control" disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[15][justifikasi]"
                                                                            id="kategori_4_4_justifikasi"
                                                                            class="form-control" required>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="form-check">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="hidden" name="kategori_emisi[16][code]"
                                                                        value="4_5">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="checkbox" id="4_5" value=""
                                                                        id="defaultCheck1"> 4.5 Penggunaan jasa lainnya
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[16][emisi]"
                                                                            id="kategori_4_5_emisi" class="form-control"
                                                                            disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="number"
                                                                            name="kategori_emisi[16][jumlah]"
                                                                            id="kategori_4_5_jumlah"
                                                                            class="form-control" disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[16][justifikasi]"
                                                                            id="kategori_4_5_justifikasi"
                                                                            class="form-control" required>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr class="category-header">
                                                            <td colspan="4">
                                                                Kategori 5 Emisi GRK tidak langsung yang terkait dengan
                                                                penggunaan produk organisasi
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="form-check">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="hidden" name="kategori_emisi[17][code]"
                                                                        value="5_1">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="checkbox" id="5_1" value=""
                                                                        id="defaultCheck1"> 5.1 Penggunaan produk
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[17][emisi]"
                                                                            id="kategori_5_1_emisi" class="form-control"
                                                                            disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="number"
                                                                            name="kategori_emisi[17][jumlah]"
                                                                            id="kategori_5_1_jumlah"
                                                                            class="form-control" disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[17][justifikasi]"
                                                                            id="kategori_5_1_justifikasi"
                                                                            class="form-control" required>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td>
                                                                <div class="form-check">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="hidden" name="kategori_emisi[18][code]"
                                                                        value="5_2">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="checkbox" id="5_2" value=""
                                                                        id="defaultCheck1"> 5.2 Aset sewaan
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[18][emisi]"
                                                                            id="kategori_5_2_emisi" class="form-control"
                                                                            disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="number"
                                                                            name="kategori_emisi[18][jumlah]"
                                                                            id="kategori_5_2_jumlah"
                                                                            class="form-control" disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[18][justifikasi]"
                                                                            id="kategori_5_2_justifikasi"
                                                                            class="form-control" required>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td>
                                                                <div class="form-check">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="hidden" name="kategori_emisi[19][code]"
                                                                        value="5_3">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="checkbox" id="5_3" value=""
                                                                        id="defaultCheck1"> 5.3 Produk fase masa akhir
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[19][emisi]"
                                                                            id="kategori_5_3_emisi" class="form-control"
                                                                            disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="number"
                                                                            name="kategori_emisi[19][jumlah]"
                                                                            id="kategori_5_3_jumlah"
                                                                            class="form-control" disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[19][justifikasi]"
                                                                            id="kategori_5_3_justifikasi"
                                                                            class="form-control" required>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td>
                                                                <div class="form-check">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="hidden" name="kategori_emisi[20][code]"
                                                                        value="5_4">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="checkbox" id="5_4" value=""
                                                                        id="defaultCheck1"> 5.4 Investasi perusahaan
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[20][emisi]"
                                                                            id="kategori_5_4_emisi" class="form-control"
                                                                            disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="number"
                                                                            name="kategori_emisi[20][jumlah]"
                                                                            id="kategori_5_4_jumlah"
                                                                            class="form-control" disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[20][justifikasi]"
                                                                            id="kategori_5_4_justifikasi"
                                                                            class="form-control" required>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr class="category-header">
                                                            <td colspan="4">
                                                                Kategori 6 Emisi GRK tidak langsung dari sumber lain
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="form-check">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="hidden" name="kategori_emisi[21][code]"
                                                                        value="6_1">
                                                                    <input class="form-check-input kategori-emisi"
                                                                        type="checkbox" id="6_1" value=""
                                                                        id="defaultCheck1"> 6.1 Lainnya.....
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[21][emisi]"
                                                                            id="kategori_6_1_emisi" class="form-control"
                                                                            disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="number"
                                                                            name="kategori_emisi[21][jumlah]"
                                                                            id="kategori_6_1_jumlah"
                                                                            class="form-control" disabled>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <div class="form-line">
                                                                        <input type="text"
                                                                            name="kategori_emisi[21][justifikasi]"
                                                                            id="kategori_6_1_justifikasi"
                                                                            class="form-control" required>
                                                                        <span class="error-feedback"></span>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card" style="margin-left: 10px; margin-right: 10px;">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-12 col-sm-12">
                                        <table class="table table-borderless">
                                            <tr style="vertical-align:middle;">
                                                <td colspan="3" align="left" class="form-control-label"
                                                    style="background-color:lightblue;">
                                                    <label>
                                                        Informasi Tambahan
                                                    </label>
                                                </td>

                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="40%" align="right" class="form-control-label">
                                                    <label>Apakah perusahaan telah melibatkan konsultan untuk inventarisasi
                                                        dan pelaporan emisi GRK?</label>
                                                </td>
                                                <td width="2%" class="form-control-label "><label> :</label></td>
                                                <td>
                                                    <div class="form-check form-check-inline">
                                                        <select id="isUseKonsultan" class="form-control">
                                                            <option value="tidak" selected>Tidak</option>
                                                            <option value="ya">Ya</option>
                                                        </select>
                                                    </div>
                                                    <div class="row konsultan_form d-none mt-2">
                                                        <div class="col">
                                                            <div class="form-group">
                                                                <label for="konsultan_nama">Nama Konsultan</label>
                                                                <input type="text" class="form-control"
                                                                    name="konsultan_nama" id="konsultan_nama">
                                                                <span
                                                                    class="label text-danger form-text pull-right konsultan_nama_error"></span>
                                                            </div>
                                                        </div>

                                                        <div class="col">
                                                            <div class="form-group">
                                                                <label for="konsultan_institusi">Institusi</label>
                                                                <input type="text" class="form-control"
                                                                    name="konsultan_institusi" id="konsultan_institusi">
                                                                <span
                                                                    class="label text-danger form-text pull-right konsultan_institusi_error"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="40%" align="right" class="form-control-label">
                                                    <label>Apakah perusahaan membagikan informasi GRK ke pihak
                                                        eksternal.</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span
                                                        class="label text-danger form-text pull-right konsultan_institusi_error"></span>
                                                    <div class="form-check form-check-inline">
                                                        <select id="isShareExternal" class="form-control">
                                                            <option value="tidak" selected>Tidak</option>
                                                            <option value="ya">Ya</option>
                                                        </select>
                                                    </div>
                                                    <div class="form-group pihak_eksternal_form d-none mt-2">
                                                        <label for="pihak_eksternal">Pihak Eksternal</label>
                                                        <input type="text" class="form-control"
                                                            name="pihak_eksternal" id="pihak_eksternal">
                                                        <span
                                                            class="label text-danger form-text pull-right pihak_eksternal_error"></span>
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card" style="margin-left: 10px; margin-right: 10px;">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-12 col-sm-12">
                                        <table class="table table-borderless">
                                            <tr style="vertical-align:middle;">
                                                <td colspan="3" align="left" class="form-control-label"
                                                    style="background-color:lightblue;">
                                                    <label>
                                                        Ketersediaan Dokumen
                                                    </label>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <p class="font-weight-light">Dokumen Dapat di upload setelah kajian
                                                        permohonan</p>
                                                    <span class="text-secondary"><i class="fa fa-info-circle mr-2"></i>Jika ada maka sebutkan nomor dokumen,
                                                        jika tidak ada berikan keterangan tidak ada</span>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>

                                    <div class="col">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th scope="col" colspan="2">Dokumen</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    {{-- <td>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input mb-3" type="checkbox"
                                                                id="chkDokumenOrganisasi">
                                                        </div>
                                                    </td> --}}
                                                    <td width="40%">Struktur organisasi manajemen mutu data-informasi
                                                        GRK</td>
                                                    {{-- <td width="20%">
                                                        <input type="file" id=""
                                                            accept="application/pdf,image/*"
                                                            name="dokumenOrganisasi[file]"
                                                            class="form-control-file file-input dokumen-organisasi"
                                                            disabled>
                                                        </td> --}}
                                                    <p id="errorMessage" style="color: red;"></p>
                                                    <td>
                                                        <div class="form-group">
                                                            <label for="exampleFormControlTextarea1">Keterangan</label>
                                                            <textarea class="form-control dokumen-organisasi" name="dokumenOrganisasi[keterangan]" id=""
                                                                rows="3"></textarea>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    {{-- <td>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input mb-3" type="checkbox"
                                                                id="chkDokumenProbis">
                                                        </div>
                                                    </td> --}}
                                                    <td width="40%">Proses bisnis perusahaan</td>
                                                    {{-- <td width="20%"><input type="file" id=""
                                                            accept="application/pdf,image/*" name="dokumenProbis[file]"
                                                            class="form-control-file dokumen-probis" disabled>
                                                            <p id="errorMessage" style="col file-inputor: red;"></p>
                                                        </td> --}}
                                                    <td>
                                                        <div class="form-group">
                                                            <label for="exampleFormControlTextarea1">Keterangan</label>
                                                            <textarea class="form-control dokumen-probis" name="dokumenProbis[keterangan]" rows="3"></textarea>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    {{-- <td>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input mb-3" type="checkbox"
                                                                id="chkDokumenQc">
                                                        </div>
                                                    </td> --}}
                                                    <td width="40%">Prosedur manajemen mutu data-informasi GRK (QA/QC)
                                                    </td>
                                                    {{-- <td width="20%"><input type="file" id=""
                                                            accept="application/pdf,image/*" name="dokumenQc[file]"
                                                            class="form-control-file dokumen-qc" disabled>
                                                            <p id="errorMessage" style="col file-inputor: red;"></p>
                                                        </td> --}}
                                                    <td>
                                                        <div class="form-group">
                                                            <label for="exampleFormControlTextarea1">Keterangan</label>
                                                            <textarea class="form-control dokumen-qc" name="dokumenQc[keterangan]" rows="3"></textarea>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    {{-- <td>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input mb-3" type="checkbox"
                                                                id="chkDokumenProsedur">
                                                        </div>
                                                    </td> --}}
                                                    <td width="40%">Prosedur pengelolaan rekaman</td>
                                                    {{-- <td width="20%"><input type="file" id=""
                                                            accept="application/pdf,image/*"
                                                            name="dokumenProsedur[file]"
                                                            class="form-control-file file-input dokumen-prosedur"
                                                            disabled>
                                                            <p id="errorMessage" style="color: red;"></p>
                                                        </td> --}}
                                                    <td>
                                                        <div class="form-group">
                                                            <label for="exampleFormControlTextarea1">Keterangan</label>
                                                            <textarea class="form-control dokumen-prosedur" name="dokumenProsedur[keterangan]" rows="3"></textarea>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    {{-- <td>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input mb-3" type="checkbox"
                                                                id="chkDokumenTinjauan">
                                                        </div>
                                                    </td> --}}
                                                    <td width="40%">Prosedur tinjauan dan perhitungan ulang tahun dasar
                                                    </td>
                                                    {{-- <td width="20%"><input type="file" id=""
                                                            accept="application/pdf,image/*"
                                                            name="dokumenTinjauan[file]"
                                                            class="form-control-file file-input dokumen-tinjauan"
                                                            disabled>
                                                            <p id="errorMessage" style="color: red;"></p>
                                                        </td> --}}
                                                    <td>
                                                        <div class="form-group">
                                                            <label for="exampleFormControlTextarea1">Keterangan</label>
                                                            <textarea class="form-control dokumen-tinjauan" name="dokumenTinjauan[keterangan]" rows="3"></textarea>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    {{-- <td>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input mb-3" type="checkbox"
                                                                id="chkDokumenInstruksi">
                                                        </div>
                                                    </td> --}}
                                                    <td width="40%">Instruksi Kerja/Prosedur/Kriteria/Proses
                                                        pengecualian emisi tidak langsung (Kategori 3, 4, dan 5)</td>
                                                    {{-- <td width="20%"><input type="file" id=""
                                                            accept="application/pdf,image/*"
                                                            name="dokumenInstruksi[file]"
                                                            class="form-control-file file-input dokumen-instruksi"
                                                            disabled>
                                                            <p id="errorMessage" style="color: red;"></p>
                                                        </td> --}}
                                                    <td>
                                                        <div class="form-group">
                                                            <label for="exampleFormControlTextarea1">Keterangan</label>
                                                            <textarea class="form-control dokumen-instruksi" name="dokumenInstruksi[keterangan]" rows="3"></textarea>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card" style="margin-left: 10px; margin-right: 10px;">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-12 col-sm-12">
                                        <table class="table table-bordered">
                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label">
                                                    <label>Perubahan pada Laporan</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span
                                                        class="label text-danger form-text pull-right tos1_error"></span>
                                                    <span id="error_tos1"
                                                        class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 error_tos1"></span>

                                                    <div class="form-group">
                                                        <div class="form-line" style="display: inline;">
                                                            <input type="checkbox" name="tos1" id="tos1"
                                                                value="1">
                                                            <label for="tos1">Setelah Laporan*) diterbitkan, kami
                                                                <b>tidak akan</b> meminta diadakannya perubahan pada
                                                                laporan mengenai tanda-tanda contoh maupun alamat
                                                                peminta Sertifikasi.</label><br> <br>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <input type="hidden" name="bahasa2" id="bahasa2" class="form-control"
                                                value="1">
                                            <input type="hidden" name="bahasa" id="bahasa" class="form-control"
                                                value="1">

                                            <tr style="vertical-align:middle;display:none">
                                                <td width="30%" align="right" class="form-control-label">
                                                    <label>Sisa Contoh</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span
                                                        class="label text-danger form-text pull-right sisa_error"></span>
                                                    <div class="radio-inline">
                                                        <label>
                                                            <input type="radio" name="sisa2" id="2"
                                                                value="2" checked="checked">
                                                            Tidak Diambil
                                                        </label>
                                                    </div>
                                                    <div class="radio-inline">
                                                        <label>
                                                            <input type="radio" name="sisa2" id="1"
                                                                value="1">
                                                            Diambil
                                                        </label>
                                                    </div>
                                                    <input type="hidden" name="sisa" id="sisa"
                                                        class="form-control" required>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label">
                                                    <label>Pernyataan Pemohon</label>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span
                                                        class="label text-danger form-text pull-right tos2_error"></span>
                                                    <p id="error_tos2"
                                                        style="color: orange; display: none; font-weight: bold;">
                                                    </p>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="checkbox" name="tos2" id="tos2"
                                                                value="1">
                                                            <label for="tos2">Kami telah mengisi data dengan
                                                                benar,
                                                                agar digunakan sebagaimana mestinya.</label><br>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <input type="hidden" name="tarif_baru" value="ya">
                        <button class="btn btn-primary float-right mt-3 submit-grk">Submit</button>
                    </form>
                </div>

                <div id="step-2">
                </div>

                <div id="step-3" class="text-center">
                </div>

                <div id="step-4" class="text-center">
                </div>
            </div>

        </div><!-- /#smartwizard-1 -->
    </div><!-- /.card-body -->
    </div><!-- .card -->


    <link href="{{ url('assets/datetimepicker/jquery.datetimepicker.css') }}" rel="stylesheet" type="text/css" />
    <script src="{{ url('assets/datetimepicker/jquery.datetimepicker.js') }}"></script>

    <script>
        $(document).ready(function() {
            let isUsedKonsultan = false;
            let isSharedExternal = false;

            $('#dtpelanggan').select2();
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

            $('#satker').select2();
            $('#jns_uji').select2();
            var sisa = $('input[name="sisa2"]:checked').val();
            $('#sisa').val(sisa);

            $('input:radio[name=sisa2]').change(function() {
                var sis = $('input[name="sisa2"]:checked').val();
                $('#sisa').val(sis);
            });
            //merek_error
            //$('#sample').selectpicker();

            var date_now = '<?php echo date('d/m/Y'); ?>';
            $('#tgl_pengujian').val(date_now);

            var date_now = '<?php echo date('d/m/Y'); ?>';
            $('#tgl_pengujian').val(date_now);
            $('#tgl_pengujian').datetimepicker({
                dayOfWeekStart: 1,
                changeYear: false,
                timepicker: false,
                scrollInput: false,
                format: 'd-m-Y',
                lang: 'en',
                minDate: date_now
            });

            $('.submit-grk').on('click', function() {
                var email = $('#email').val();
                var jns_uji = $('#jns_uji').val();
                var satker = $('#satker').val();
                var merek_sample = $('#merek_sample').val();
                var keterangan = $('#keterangan').val();
                var type_bayar = $('#type_bayar').val();
                var jml_personel = $('#jml_personel').val();
                var jam_operational = $('#jam_operational').val();
                let konsultan_nama = $('#konsultan_nama').val();
                let konsultan_institusi = $('#konsultan_institusi').val();
                let pihak_eksternal = $('#pihak_eksternal').val();

                var info1 = $('#info1').val();
                var info2 = $('#info2').val();
                var info3 = $('#info3').val();
                var info4 = $('#info4').val();
                var info5 = $('#info5').val();
                var info6 = $('#info6').val();
                var info7 = $('#info7').val();

                $('.email_error').text('');
                $('.jns_uji_error').text('');
                $('.keterangan_error').text('');
                $('.satker_err').text('');
                $('.jns_uji_error').text('');
                $('.merek_error').text('');

                let isValid = true;
                $('.needs-validation input[required]').each(function() {
                    if (!$(this).val().trim()) {
                        isValid = false;
                        $(this).addClass('is-invalid')
                    }
                });

                if (!isValid) return false

                if (isUsedKonsultan && (!konsultan_nama || !konsultan_institusi)) {
                    W
                    $('.konsultan_institusi_error').text(
                        'Konsultan institusi harus di isi!');
                    $('.konsultan_nama_error').text('Konsultan nama harus di isi!');
                    return false;
                }

                if (isSharedExternal && !pihak_eksternal) {
                    $('.pihak_eksternal_error').text('Pihak Eksternal harus di isi!');
                    return false;
                }

                if (jml_personel == '') {
                    alert('jml personel error');
                    return false;
                }
                if (jam_operational == '') {
                    alert('Jam Operational error');
                    return false;
                }

                if (email <= 0 || email == '') {
                    $('.email_error').text('Email harus diisi');
                    return false;
                }

                if (merek_sample == '') {
                    $('.merek_error').text('harus diisi');
                    return false;
                }
                if (keterangan == '') {
                    $('.keterangan_error').text('harus diisi');
                    return false;
                }
                if (satker <= 0) {
                    $('.satker_err').text('satker harus diisi');
                    return false;
                }


                if (!(validateEmail(email))) {
                    $('.email_error').text('Email tidak valid');
                    return false;
                }

                if (info1 == '' || info2 == '' || info3 == '' || info4 == '' || info5 ==
                    '' || info6 == '' || info7 == '') {
                    alert('Data Belum Lengkap');
                    return false;
                }
                if (jns_uji <= 0 || jns_uji == '') {
                    $('.jns_uji_error').text('Jenis Pengujian harus dipilih');
                    return false;
                }

                var PerubahanPadaPelaporanData = document.getElementById("tos1")
                    .checked;
                var PernyataanPemohon = document.getElementById("tos2").checked;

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

                //alert(type_bayar);
                var dt = $('#frm_cat').serialize();
                //alert(dt);
                var url = "{{ URL('/grk/verifikasi') }}";
                $('#frm_cat').attr('action', url);
                $('#frm_cat').submit();

            });

            $('.file-input').on('change', function() {
                console.log(1);
                const allowedTypes = ['application/pdf', 'image/png', 'image/jpeg', 'image/jpg',
                    'image/gif'
                ];
                const file = this.files[0];
                const errorMessage = $('#errorMessage');

                if (file) {
                    if (!allowedTypes.includes(file.type)) {
                        errorMessage.text('Only PDF and image files are allowed.');
                        this.value = ''; // Clear the input
                    } else {
                        errorMessage.text(''); // Clear any previous error message
                    }
                }
            });

            var stepCount = $('#smartwizard-1').find('li > a').length
            var left = (100 / (stepCount * 2))
            $('#smartwizard-1').find('.wizard-progressbar').css({
                left: left + '%',
                right: left + '%'
            })

            // enable wizard
            var selectedStep = 0
            $('#smartwizard-1').smartWizard({
                    theme: 'circles',
                    useURLhash: false,
                    showStepURLhash: false,
                    autoAdjustHeight: true,
                    transitionSpeed: 150,

                    //errorSteps: [0,1],
                    // disabledSteps: [2,3],
                    selected: selectedStep,
                    toolbarSettings: {
                        toolbarPosition: 'bottom', // none, top, bottom, both
                        toolbarButtonPosition: 'right', // left, right
                        showNextButton: false, // show/hide a Next button
                        showPreviousButton: false, // show/hide a Previous button
                        toolbarExtraButtons: [
                            $(
                                '<button class="btn btn-outline-secondary sw-btn-prev radius-l-1 mr-2px"><i class="fa fa-arrow-left mr-15"></i> Sebelumnya </button>'
                            ),

                            $(
                                '<button class="btn btn-outline-primary sw-btn-hide radius-r-1">Selanjutnya <i class="fa fa-arrow-right mr-15"></i></button>'
                            )
                            .on('click', function() {
                                var email = $('#email').val();
                                var jns_uji = $('#jns_uji').val();
                                var satker = $('#satker').val();
                                var merek_sample = $('#merek_sample').val();
                                var keterangan = $('#keterangan').val();
                                var type_bayar = $('#type_bayar').val();
                                var jml_personel = $('#jml_personel').val();
                                var jam_operational = $('#jam_operational').val();
                                let konsultan_nama = $('#konsultan_nama').val();
                                let konsultan_institusi = $('#konsultan_institusi').val();
                                let pihak_eksternal = $('#pihak_eksternal').val();

                                var info1 = $('#info1').val();
                                var info2 = $('#info2').val();
                                var info3 = $('#info3').val();
                                var info4 = $('#info4').val();
                                var info5 = $('#info5').val();
                                var info6 = $('#info6').val();
                                var info7 = $('#info7').val();

                                $('.email_error').text('');
                                $('.jns_uji_error').text('');
                                $('.keterangan_error').text('');
                                $('.satker_err').text('');
                                $('.jns_uji_error').text('');
                                $('.merek_error').text('');

                                let isValid = true;
                                $('.needs-validation input[required]').each(function() {
                                    if (!$(this).val().trim()) {
                                        isValid = false;
                                        $(this).addClass('is-invalid')
                                    }
                                });

                                if (!isValid) return false

                                if (isUsedKonsultan && (!konsultan_nama || !konsultan_institusi)) {
                                    W
                                    $('.konsultan_institusi_error').text(
                                        'Konsultan institusi harus di isi!');
                                    $('.konsultan_nama_error').text('Konsultan nama harus di isi!');
                                    return false;
                                }

                                if (isSharedExternal && !pihak_eksternal) {
                                    $('.pihak_eksternal_error').text('Pihak Eksternal harus di isi!');
                                    return false;
                                }

                                if (jml_personel == '') {
                                    alert('jml personel error');
                                    return false;
                                }
                                if (jam_operational == '') {
                                    alert('Jam Operational error');
                                    return false;
                                }

                                if (email <= 0 || email == '') {
                                    $('.email_error').text('Email harus diisi');
                                    return false;
                                }

                                if (merek_sample == '') {
                                    $('.merek_error').text('harus diisi');
                                    return false;
                                }
                                if (keterangan == '') {
                                    $('.keterangan_error').text('harus diisi');
                                    return false;
                                }
                                if (satker <= 0) {
                                    $('.satker_err').text('satker harus diisi');
                                    return false;
                                }


                                if (!(validateEmail(email))) {
                                    $('.email_error').text('Email tidak valid');
                                    return false;
                                }

                                if (info1 == '' || info2 == '' || info3 == '' || info4 == '' || info5 ==
                                    '' || info6 == '' || info7 == '') {
                                    alert('Data Belum Lengkap');
                                    return false;
                                }
                                if (jns_uji <= 0 || jns_uji == '') {
                                    $('.jns_uji_error').text('Jenis Pengujian harus dipilih');
                                    return false;
                                }

                                var PerubahanPadaPelaporanData = document.getElementById("tos1")
                                    .checked;
                                var PernyataanPemohon = document.getElementById("tos2").checked;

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

                                //alert(type_bayar);
                                var dt = $('#frm_cat').serialize();
                                //alert(dt);
                                var url = "{{ URL('/grk/verifikasi') }}";
                                $('#frm_cat').attr('action', url);
                                $('#frm_cat').submit();

                            }),

                            $(
                                '<button class="btn btn-green sw-btn-finish radius-r-1">Finish <i class="fa fa-check mr-15"></i></button>'
                            )
                            .on('click', function() {
                                alert('maju');
                            }),
                        ]
                    }
                })
                .removeClass('d-none') // initially it is hidden, and we show it after it is properly rendered
                .on("showStep", function(e, anchorObject, stepNumber, stepDirection) {
                    // move the progress bar by increasing its size (width)
                    var progress = parseInt((stepNumber + 1) * 100 / stepCount)
                    var halfStepWidth = parseInt(100 / stepCount) / 2
                    progress -=
                        halfStepWidth //because for example for the first step, we don't want progressbar to move all the way to next step

                    $('#smartwizard-1').find('.wizard-progressbar').css('max-width', progress + '%')

                    // hide/show card toolbar buttons
                    // if we are not in the first step, previous button should be enabled, otherwise disabled
                    if (stepNumber > 0) {
                        $('#wizard-1-prev').removeAttr('disabled')
                    } else {
                        $('#wizard-1-prev').attr('disabled', '')
                    }

                    // if we are in the last step, next button should be hidden, and finish button shown instead
                    if (stepNumber == stepCount - 1) {
                        $('#wizard-1-next').addClass('d-none')
                        $('#wizard-1-finish').removeClass('d-none')
                    } else {
                        $('#wizard-1-next').removeClass('d-none')
                        $('#wizard-1-finish').addClass('d-none')
                    }
                })


            function validateEmail(email) {
                var re =
                    /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
                return re.test(email);
            }

            $("#ck1").on('click', function() {
                var nama = $("#kontak").val();
                var alamat = $("#al_kontak").val();

                if ($("#ck1:checked").length) {
                    $("#nama").val(nama);
                    $("#alamat").val(alamat);

                } else {
                    $("#nama").val(null);
                    $("#alamat").val(null);
                }
            });

            $("#ck2").on('click', function() {
                //alert('dev');
                var nama = $("#kontak").val();
                var alamat = $("#al_kontak").val();

                if ($("#ck2:checked").length) {
                    $("#biaya_nama").val(nama);
                    $("#alamat_biaya").val(alamat);

                } else {
                    $("#biaya_nama").val(null);
                    $("#alamat_biaya").val(null);
                }
            });

            $("#ck3").on('click', function() {
                //alert('dev');
                var nama = $("#kontak").val();
                var alamat = $("#al_kontak").val();

                if ($("#ck3:checked").length) {
                    $("#laporan_nama").val(nama);
                    $("#laporan_alamat").val(alamat);

                } else {
                    $("#laporan_nama").val(null);
                    $("#laporan_alamat").val(null);
                }
            });

            $('#kriteria2').change(function() {
                if ($(this).is(':checked')) {
                    $('.kriteria_lain').removeClass('d-none')
                }
            })

            $('#isUseKonsultan').change(function() {
                if ($(this).val() == 'ya') {
                    isUsedKonsultan = true;
                    $('.konsultan_form').removeClass('d-none')
                } else {
                    isUsedKonsultan = false;
                    $('.konsultan_form').addClass('d-none')
                }
            })

            $('#isShareExternal').change(function() {
                if ($(this).val() == 'ya') {
                    isSharedExternal = true;
                    $('.pihak_eksternal_form').removeClass('d-none')
                } else {
                    isSharedExternal = false;
                    $('.pihak_eksternal_form').addClass('d-none')
                }
            })

            // $('#chkDokumenOrganisasi').change(function() {
            //     if ($(this).is(':checked')) {
            //         $('.dokumen-organisasi').prop('required')
            //         $('.dokumen-organisasi').removeAttr('disabled')
            //     } else {
            //         $('.dokumen-organisasi').attr('disabled', true)
            //         $('.dokumen-organisasi').val(null)
            //         $('.dokumen-organisasi').removeProp('required')
            //     }
            // })

            // $('#chkDokumenProbis').change(function() {
            //     if ($(this).is(':checked')) {
            //         $('.dokumen-probis').prop('required')
            //         $('.dokumen-probis').removeAttr('disabled')
            //     } else {
            //         $('.dokumen-probis').attr('disabled', true)
            //         $('.dokumen-probis').removeProp('required')
            //         $('.dokumen-probis').val(null)
            //     }
            // })

            // $('#chkDokumenQc').change(function() {
            //     if ($(this).is(':checked')) {
            //         $('.dokumen-qc').prop('required')
            //         $('.dokumen-qc').removeAttr('disabled')
            //     } else {
            //         $('.dokumen-qc').attr('disabled', true)
            //         $('.dokumen-qc').removeProp('required')
            //         $('.dokumen-qc').val(null)
            //     }
            // })

            // $('#chkDokumenProsedur').change(function() {
            //     if ($(this).is(':checked')) {
            //         $('.dokumen-prosedur').prop('required')
            //         $('.dokumen-prosedur').removeAttr('disabled')
            //     } else {
            //         $('.dokumen-prosedur').attr('disabled', true)
            //         $('.dokumen-prosedur').removeProp('required')
            //         $('.dokumen-prosedur').val(null)
            //     }
            // })

            // $('#chkDokumenTinjauan').change(function() {
            //     if ($(this).is(':checked')) {
            //         $('.dokumen-tinjauan').prop('required')
            //         $('.dokumen-tinjauan').removeAttr('disabled')
            //     } else {
            //         $('.dokumen-tinjauan').attr('disabled', true)
            //         $('.dokumen-tinjauan').removeProp('required')
            //         $('.dokumen-tinjauan').val(null)
            //     }
            // })

            // $('#chkDokumenInstruksi').change(function() {
            //     if ($(this).is(':checked')) {
            //         $('.dokumen-instruksi').prop('required')
            //         $('.dokumen-instruksi').removeAttr('disabled')
            //     } else {
            //         $('.dokumen-instruksi').attr('disabled', true)
            //         $('.dokumen-instruksi').removeProp('required')
            //         $('.dokumen-instruksi').val(null)
            //     }
            // })

            $('#tel_kontak').on('input', function() {
                this.value = this.value.replace(/[^0-9]/g, '');
            });

            $('#tingkat_transfer_data').on('input', function() {
                this.value = this.value.replace(/[^0-9]/g, '');
            });

            $('#kriteria1').change(function() {
                if ($(this).is(':checked')) {
                    $('.kriteria_lain').addClass('d-none')
                }
            })

            $('#jumlah_fasilitas').change((item) => {
                setTimeout(() => {
                    $('#jumlah_fasilitas').val($('#jumlah_fasilitas').val() > 0 ? $(
                        '#jumlah_fasilitas').val() : 1)
                }, 150);
            })

            $('#jumlah_karyawan').change((item) => {
                setTimeout(() => {
                    $('#jumlah_karyawan').val($('#jumlah_karyawan').val() > 0 ? $(
                        '#jumlah_karyawan').val() : 1)
                }, 150);
            })

            $('.kategori-emisi').change(function() {
                if ($(this).is(':checked')) {
                    const formId = $(this).attr('id');
                    $(`#kategori_${formId}_emisi`).removeAttr('disabled')
                    $(`#kategori_${formId}_emisi`).prop('required', true)

                    $(`#kategori_${formId}_jumlah`).removeAttr('disabled')
                    $(`#kategori_${formId}_jumlah`).prop('required', true)

                    $(`#kategori_${formId}_justifikasi`).attr('required', false)
                    $(`#kategori_${formId}_justifikasi`).attr('disabled', true)
                    $(`#kategori_${formId}_justifikasi`).val(null)

                } else {
                    const formId = $(this).attr('id');
                    $(`#kategori_${formId}_jumlah`).attr('required', false)
                    $(`#kategori_${formId}_jumlah`).attr('disabled', true)
                    $(`#kategori_${formId}_jumlah`).val(null)

                    $(`#kategori_${formId}_emisi`).attr('required', false)
                    $(`#kategori_${formId}_emisi`).attr('disabled', true)
                    $(`#kategori_${formId}_emisi`).val(null)

                    $(`#kategori_${formId}_justifikasi`).removeAttr('disabled')
                    $(`#kategori_${formId}_justifikasi`).prop('required', true)
                }

            })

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
            $('.layanan').change(function() {
                if ($(this).val() != '') {
                    var type = $(this).attr('id_satker');
                    var select = 'id_satker';
                    var kode = '18';
                    var value = $(this).val();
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
            } else if ($(this).val() == "07") {
                $("#kontrak").val("0");
                $("#grup_kontrak").show();
            } else {
                $("#kontrak").val("0");
                $("#grup_kontrak").hide();
            }

        });
    </script>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .category-header {
            background-color: #e6e6e6;
            font-weight: bold;
        }
    </style>
@endsection
