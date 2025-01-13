@extends('layouts/app2')
@section('title','Pelatihan Corporate')
@section('judul_utama','Pelatihan Corporate')
@section('isi')

<?php $level = Session::get('_LEVEL_NAME'); ?>
<style type="text/css">
    input[type=radio]::after {
        width: 12px;
    }

    label[required]:after {
        content: " *";
        color: red;
    }
</style>

<div class="card">
    <!-- <div class="card-header">
        <div class="card-toolbar mr-auto no-border">
            <label class="mb-0">
                <input type="hidden" id="id-validate" class="input-lg text-secondary-l1 bgc-purple-d1 ml-2 ace-switch ace-switch-onoff align-middle" />
            </label>
        </div>

        <div class="card-toolbar pl-3">
            <button id="wizard-1-prev" type="button" class="mx-2px btn btn-outline-default btn-h-outline-primary btn-bgc-white btn-a-primary border-2 radius-1" disabled>
                <i class="fa fa-chevron-left"></i>
            </button>

            <button id="wizard-1-next" type="button" class="mx-2px btn btn-outline-default btn-h-outline-primary btn-bgc-white btn-a-primary border-2 radius-1">
                <i class="fa fa-chevron-right"></i>
            </button>

            <button id="wizard-1-finish" type="button" class="d-none mx-2px px-3 btn btn-outline-success btn-h-outline-success btn-bgc-white border-2 radius-1">
                <i class="fa fa-arrow-right"></i>
            </button>
        </div>
    </div> -->


    <div class="card-body">

        <div id="smartwizard-1" class="d-none mx-n3 mx-sm-auto">
            <ul class="mx-auto">
                <li class="wizard-progressbar"></li><!-- the progress line connecting wizard steps -->

                <li>
                    <a href="#step-1">
                        <span class="step-title">
                            1
                        </span>

                        <span class="step-title-done">
                            <i class="fa fa-check text-success"></i>
                        </span>
                    </a>

                    <span class="step-description">
                        Deskripsi Pelatihan
                    </span>
                </li>


                <li>
                    <a href="#step-2">
                        <span class="step-title">
                            2
                        </span>

                        <span class="step-title-done">
                            <i class="fa fa-check text-success"></i>
                        </span>
                    </a>
                    <span class="step-description">
                        Jenis Pelatihan
                    </span>
                </li>


                <li>
                    <a href="#step-3">
                        <span class="step-title">
                            3
                        </span>

                        <span class="step-title-done">
                            <i class="fa fa-check text-success"></i>
                        </span>
                    </a>
                    <span class="step-description">
                        Nama Pelatihan
                    </span>
                </li>


                <li>
                    <a href="#step-4">
                        <span class="step-title">
                            4
                        </span>

                        <span class="step-title-done">
                            <i class="fa fa-check text-success"></i>
                        </span>
                    </a>

                    <span class="step-description">
                        Proses Order
                    </span>
                </li>
            </ul>


            <div class="px-2 py-2 mb-12">
                <div id="step-1">

                    <form name="frm_cat" id="frm_cat" method="post" class="form-horizontal" enctype="multipart/form-data" accept-charset="utf-8">
                        {{ csrf_field() }}

                        <!-- Temp -->
                        <input type="hidden" name="is_perusahaan" value="1" readonly />

                        <div class="card" style="margin-left: 10px; margin-right: 10px;">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-6 col-sm-12 col-md-6">
                                        <table class="table table-borderless table-reponsive table-putih" border="0" style="width: 100%;">
                                            @if($level == 'Pelanggan')
                                                <tr style="vertical-align: middle;">
                                                    <td width="35%" align="right" class="form-control-label"><label>Kode Pelanggan</label></td>
                                                    <td width="2%" class="form-control-label"><label>:</label></td>
                                                    <td>                               
                                                    <input type="hidden" name="kode_pelanggan" id="kode_pelanggan" class="form-control" value="{{ Session::get('_KDPEL') }}" disabled>
                                                    {{ $pelanggan->kode_pelanggan }}  
                                                    </td>
                                                </tr>

                                                <tr style="vertical-align:middle;">
                                                    <td width="30%" align="right" class="form-control-label"><label>Nama Kontak (*)</label> </td>
                                                    <td width="2%" class="form-control-label"><label> :</label></td>
                                                    <td>  
                                                    <input type="hidden" name="kontak" id="kontak" class="form-control" value="{{ $pelanggan->nama_pelanggan }}"  required="">
                                                    {{ $pelanggan->nama_pelanggan }}                            
                                                    </td>
                                                </tr>

                                                <tr style="vertical-align:middle;">
                                                    <td width="30%" align="right" class="form-control-label"><label>Alamat Kontak (*)</label> </td>
                                                    <td width="2%" class="form-control-label"><label> :</label></td>
                                                    <td>    
                                                    {{ $pelanggan->alamat }}
                                                    <input type="hidden" name="al_kontak" id="al_kontak" value="{{ $pelanggan->alamat }}" class="form-control" placeholder="Enter your address" required="">                            
                                                    </td>
                                                </tr>
                                            @else
                                                <tr style="vertical-align: middle;">
                                                    <td width="35%" align="right" class="form-control-label"><label>Pilih Pelanggan</label></td>
                                                    <td width="2%" class="form-control-label"><label>:</label></td>
                                                    <td width="73%">
                                                        <div class="form-group">
                                                            <div class="form-line">
                                                                <select style="width: 100%;" name="dtpelanggan" id="dtpelanggan" class="form-control dtpelanggan" required>
                                                                    <option value="0" selected>-Pilih Pelanggan-</option>
                                                                    @if(!empty($pelanggan))
                                                                        @foreach ($pelanggan as $p)
                                                                        <option value="{{$p->id}}Þ{{$p->kode_pelanggan}}Þ{{$p->nama_pelanggan}}Þ{{$p->alamat}}Þ{{$p->hp}}Þ{{$p->emails}}Þ{{$p->type}}">{{$p->nama_pelanggan}}</option>
                                                                        @endforeach
                                                                    @endif
                                                                </select>

                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>

                                                <tr style="vertical-align: middle;">
                                                    <td width="25%" align="right" class="form-control-label"><label>Kode Pelanggan</label></td>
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
                                                    <td width="25%" align="right" class="form-control-label"><label>Nama Kontak (*)</label> </td>
                                                    <td width="2%" class="form-control-label"><label> :</label></td>
                                                    <td>
                                                        <span class="label label-danger pull-right kontak_error"></span>
                                                        <div class="form-group">
                                                            <div class="form-line">
                                                                <label id="l2"></label>
                                                                <input type="hidden" name="kontak" id="kontak" class="form-control" value=""  required="">
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endif
                                        </table>
                                    </div>
                                    <div class="col-lg-6 col-sm-12 col-md-6">
                                        <table class="table table-borderless table-reponsive table-putih" style="width: 100%;">
                                            @if($level == 'Pelanggan')
                                                <tr style="vertical-align:middle;">
                                                    <td width="35%" align="right" class="form-control-label"><label>No Telepon / HP (*)</label> </td>
                                                    <td width="2%" class="form-control-label"><label> :</label></td>
                                                    <td>  
                                                    {{ $pelanggan->hp }}
                                                    <input type="hidden" name="tel_kontak" id="tel_kontak" class="form-control" value="{{ $pelanggan->hp }}"  required="">							
                                                    </td>
                                                </tr>

                                                <tr style="vertical-align:middle;">
                                                    <td width="30%" align="right" class="form-control-label"><label>Email (*)</label> </td>
                                                    <td width="2%" class="form-control-label"><label> :</label></td>
                                                    <td>                              
                                                        <input type="hidden" name="email" id="email" class="form-control" value="{{ $pelanggan->emails }}" required="">
                                                        {{ $pelanggan->emails }}
                                                    </td>
                                                </tr>
                                            @else
                                                <tr style="vertical-align:middle;">
                                                    <td width="25%" align="right" class="form-control-label"><label>Alamat Kontak (*)</label> </td>
                                                    <td width="2%" class="form-control-label"><label> :</label></td>
                                                    <td>
                                                        <span class="label label-danger pull-right al_kontak_error"></span>
                                                        <div class="form-group">
                                                            <div class="form-line">
                                                                <label id="l3"></label>
                                                                <input type="hidden" name="al_kontak" id="al_kontak" class="form-control" value="">
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>

                                                <tr style="vertical-align:middle;">
                                                    <td width="15%" align="right" class="form-control-label"><label>No Telepon / HP (*)</label> </td>
                                                    <td width="2%" class="form-control-label"><label> :</label></td>
                                                    <td>
                                                        <span class="label label-danger pull-right tel_kontak_error"></span>
                                                        <div class="form-group">
                                                            <div class="form-line">
                                                                <label id="l4"></label>
                                                    <input type="hidden" name="tel_kontak" id="tel_kontak" class="form-control" value=""  required="">	
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>

                                                <tr style="vertical-align:middle;">
                                                    <td width="15%" align="right" class="form-control-label"><label>Email (*)</label> </td>
                                                    <td width="2%" class="form-control-label"><label> :</label></td>
                                                    <td>
                                                        <span class="label label-danger pull-right email_error"></span>
                                                        <div class="form-group">
                                                            <div class="form-line">
                                                                <label id="l5"></label>
                                                                <input type="hidden" name="email" id="email" class="form-control" value="" required="">
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endif
                                        </table>
                                    </div>
                                </div>

                                @if($type == 'perusahaan' )
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-12">
                                        <table class="table table-borderless table-reponsive">

                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label>Nama Perusahaan</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 perusahaan_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" name="perusahaan" id="perusahaan" class="form-control" placeholder="Enter your company" required="">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label>Nama Kontak Person</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 al_prs_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="hidden" name="al_prs" id="al_prs" class="form-control" placeholder="Enter your company address" required="">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label>No Kontak Person </label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 tel_prs_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" name="tel_prs" id="tel_prs" class="form-control" placeholder="Enter your company phone" required="">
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
                                                <td width="30%" align="right" class="form-control-label"><label>Tanggal</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td width="82%">
                                                    <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 tgl_pengujian_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" name="tgl_pengujian" id="tgl_pengujian" class="form-control" placeholder="Please choose a date ..." required style="width: 70%;">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr style="vertical-align: middle;">
                                                <td width="30%" align="right" class="form-control-label"><label>Baristand Tempat Pelatihan</label></td>
                                                <td width="2%" class="form-control-label"><label>:</label></td>
                                                <td>
                                                    <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 satker_err"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <select name="satker" id="satker" class="form-control layanan select2" data-dependent="jns_uji" style="width: 70%;" required>
                                                                <option value="0" selected> - Pilih Baristand -</option>
                                                                @if(!empty($satker))
                                                                @foreach ($satker as $s)
                                                                <option value="{{ $s->id_satker }}">{{$s->nama_satker}}</option>
                                                                @endforeach
                                                                @endif
                                                            </select>

                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label required>Jenis Pengajuan</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 jns_uji_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <select name="jns_uji" id="jns_uji" class="form-control dynamic" style="width: 70%;" required>
                                                                <option value="" disabled selected>Pilih Jenis Pengajuan</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label required>Jenis Pembayaran</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td style="padding-top: 0px;">
                                                    <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 type_bayar_error"></span>
                                                    <br>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <select class="form-control jns_pembayaran" name="type_bayar" id="type_bayar" required style="width: 70%;">
                                                                <option value="" disabled selected>--Pilih Tipe Bayar--</option>
                                                                @if(!empty($type_bayar))
                                                                @foreach($type_bayar as $s)
                                                                <option value="{{$s->kode_bayar}}">{{$s->kode_bayar}} - {{$s->nama_bayar}}</option>
                                                                @endforeach
                                                                @endif
                                                            </select>
                                                        </div>
                                                    </div>
                                                    @if($level == 'Pelanggan')
                                                        <input type="hidden" name="type" id="type" class="form-control" placeholder="Quantity" value="{{ $pelanggan->type }}">
                                                    @else
                                                        <input type="hidden" name="type" id="type" class="form-control" placeholder="Quantity" value="">
                                                        <input type="hidden" name="id_pelanggan" id="id_pelanggan" class="form-control" value="">
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr style="vertical-align: middle;" id="grup_kontrak">
                                                <td width="30%" align="right" class="form-control-label"><label >Dokumen Kontrak</label></td>
                                                <td width="2%" class="form-control-label"><label>:</label></td>
                                                <td>
                                                    <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 satker_err"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <select name="kontrak" id="kontrak" class="form-control" data-dependent="jns_uji" style="width: 70%;">
                                                                <option value="0" selected>-Pilih Kontrak-</option>
                                                                @if(!empty($kontrak))
                                                                @foreach ($kontrak as $s)
                                                                <option value="{{ $s->id_kontrak }}">{{$s->nomor_kontrak}} - {{$s->Keterangan_kontrak}}</option>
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
                                                <td width="30%" align="right" class="form-control-label"><label > Pelatihan Yang di inginkan</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 merek_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" name="merek_sample" id="merek_sample" class="form-control" placeholder="Merek Contoh" required>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr style="vertical-align:middle;">
                                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 merk_error"></span>
                                                <td width="30%" align="right" class="form-control-label"><label >Acuan Peraturan</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 merek_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" name="acuan" id="acuan" class="form-control" placeholder="Acuan Peraturan" required>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <input type="hidden" name="nama_barang" id="nama_barang" class="form-control" placeholder="Sample" required>
                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label >Ruang Lingkup yang di ajukan</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 keterangan_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <textarea class="form-control" name="keterangan" id="keterangan" rows="4" placeholder="Other Explanation" required></textarea>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label >Uraian</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 uraian_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <textarea class="form-control" name="uraian" id="uraian" rows="4" placeholder="Uraian" required></textarea>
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
                                            <thead>
                                                <tr style="vertical-align:middle;">
                                                    <td colspan="7" align="left" class="form-control-label" style="background-color:lightblue;"><label>DAFTAR PESERTA</label>&nbsp;
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="7">
                                                        <button class="btn btn-secondary btn-sm action-add-daftar_peserta">
                                                            <i class="fa fa-plus-circle"></i> Tambah
                                                        </button>
                                                    </td>
                                                </tr>
                                                <tr class="daftar_peserta-header" style="vertical-align:middle; display: none;">
                                                    <td>
                                                        <div class="form-group mb-0">
                                                            <label required>Nama Lengkap (Dipakai pada saat pencetakan sertifikat)</label>
                                                        </div>
                                                    </td>
                                                    <td width="30">Action</td>
                                                </tr>
                                            </thead>
                                            <tbody class="daftar_peserta-body"></tbody>
                                        </table>
                                    </div>

                                    <div class="col-lg-6 col-sm-12">
                                        <table class="table table-borderless">
                                            <tr style="vertical-align:middle;">
                                                <td colspan="3" align="left" class="form-control-label" style="background-color:lightblue;"><label>Biaya Pelatihan di Tanggung Oleh :</label>&nbsp;<input type="checkbox" name="ck1" id="ck1" value="1">
                                                    <label for="ck1">Sama dengan profile </label>
                                                </td>

                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label required>Nama Perusahaan / Pribadi</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" name="biaya_nama" id="biaya_nama" class="form-control" placeholder="Name" required>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label required>Alamat Perusahaan /Pribadi Note : * (nama perusahaan akan tercetak pada invoice)</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 alamat_biaya_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" name="alamat_biaya" id="alamat_biaya" class="form-control" placeholder="Address" required>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>

                                    </div>
                                    <div class="col-lg-6 col-sm-12">
                                        <table class="table table-borderless">
                                            <tr style="vertical-align:middle;">
                                                <td colspan="3" align="left" class="form-control-label" style="background-color:lightblue;"><label>Laporan dibuat untuk</label>&nbsp;<input type="checkbox" name="ck2" id="ck2" value="1">
                                                    <label for="tos1">Sama dengan profile </label>
                                                </td>

                                            </tr>
                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label required>Nama Perusahaan / Proyek / Pribadi</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 laporan_nama_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" name="laporan_nama" id="laporan_nama" class="form-control" placeholder="Name" required>

                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label required>Alamat Perusahaan / Proyek</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 laporan_alamat_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" name="laporan_alamat" id="laporan_alamat" class="form-control" placeholder="Address" required>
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
                                        <table class="table table-bordered">
                                            <!-- <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label>Perubahan pada Laporan</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 tos1_error"></span>
                                                    <span id="error_tos1" class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 error_tos1"></span>

                                                    <div class="form-group">
                                                        <div class="form-line" style="display: inline;">
                                                            <input type="checkbox" name="tos1" id="tos1" value="1">
                                                            <label for="tos1">Setelah Laporan*) diterbitkan, kami <b>tidak akan</b> meminta diadakannya perubahan pada laporan mengenai tanda-tanda contoh maupun alamat peminta sertifikasi.</label><br> <br>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr> -->

                                            <input type="hidden" name="bahasa2" id="bahasa2" class="form-control" value="1">
                                            <input type="hidden" name="bahasa" id="bahasa" class="form-control" value="1">
                                            <input type="hidden" name="tos1" id="tos1" class="form-control" value="1">
                                            <input type="hidden" name="sisa" id="sisa" class="form-control" value="2">

                                            <!-- 
                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label>Sisa Contoh</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 sisa_error"></span>
                                                    <div class="radio-inline">
                                                        <label>
                                                            <input type="radio" name="sisa2" id="2" value="2" checked="checked">
                                                            Tidak Diambil
                                                        </label>
                                                    </div>
                                                    <div class="radio-inline">
                                                        <label>
                                                            <input type="radio" name="sisa2" id="1" value="1">
                                                            Diambil
                                                        </label>
                                                    </div>
                                                </td>
                                            </tr> -->

                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label required>Pernyataan Pemohon</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 tos2_error"></span>
                                                    <p id="error_tos2" style="color: orange; display: none; font-weight: bold;"></p>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="checkbox" name="tos2" id="tos2" value="1" required>
                                                            <label class="label-tos2" for="tos2">Kami telah mengisi data dengan benar, agar digunakan sebagaimana mestinya.</label><br>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="info ml-2 mt-4">
                            <i class="fa fa-info-circle"></i>
                            Field dengan bintang merah (<label required></label>) wajib diisi.
                        </div>
                        <input type="hidden" name="tarif_baru" value="ya">
                    </form>
                </div>
                <div id="step-2">
                    <div class="row">
                        <div class="col-12">



                        </div>
                    </div>
                </div>
            </div>
        </div><!-- /#smartwizard-1 -->

    </div><!-- /.card-body -->

</div><!-- .card -->

<!-- <script src="http://code.jquery.com/jquery-1.9.1.js"></script>
<script src="http://code.jquery.com/ui/1.10.3/jquery-ui.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/moment.js/2.9.0/moment-with-locales.js"></script> -->
<link href="{{url('assets/datetimepicker/jquery.datetimepicker.css')}}" rel="stylesheet" type="text/css" />
<script src="{{url('assets/datetimepicker/jquery.datetimepicker.js')}}"></script>
<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.8/js/select2.min.js" defer></script> -->
<script>
    $(document).ready(function() {
$('#dtpelanggan').select2();
$('.dtpelanggan').change(function(){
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

        var index_daftar_peserta = 0;

        // Handle add daftar peserta
        $(document).on("click", ".action-add-daftar_peserta", function(e) {
            e.preventDefault();
            var header = $(".daftar_peserta-header");
            var body = $(".daftar_peserta-body");
            var dom = `
                <tr class="daftar_peserta daftar_peserta-${index_daftar_peserta}" style="vertical-align:middle;">
                    <td class="pt-0">
                        <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 nama_lengkap${index_daftar_peserta}_error"></span>
                        <div class="form-group mb-0">
                            <div class="form-line">
                                <input type="text" name="daftar_peserta[${index_daftar_peserta}][nama_lengkap]" id="nama_lengkap${index_daftar_peserta}" class="form-control daftar_perserta-nama_lengkap" placeholder="Nama Lengkap" required />
                            </div>
                        </div>
                    </td>
                    <td>
                        <button class="btn btn-danger btn-sm action-delete-daftar_peserta" data-index="${index_daftar_peserta}" title="Hapus">
                            <i class="fa fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;

            header.show();
            body.append(dom);
            index_daftar_peserta++;
        });

        // Handle delete daftar peserta
        $(document).on("click", ".action-delete-daftar_peserta", function(e) {
            e.preventDefault();
            var index = $(this).attr("data-index");
            var visibleCount = $(".daftar_peserta:visible").length;
            var header = $(".daftar_peserta-header");

            // Delete row
            $(".daftar_peserta-" + index).remove();

            if ((visibleCount - 1) === 0) {
                header.hide();
            };
        });

        $('#satker').select2();
        $('#jns_uji').select2();
        var sisa = $('input[name="sisa2"]:checked').val();
        $('#sisa').val(sisa);

        $('input:radio[name=sisa2]').change(function() {
            var sis = $('input[name="sisa2"]:checked').val();
            $('#sisa').val(sis);
        });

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
        $('#tanggal1').datetimepicker({
            dayOfWeekStart: 1,
            changeYear: false,
            timepicker: false,
            scrollInput: false,
            format: 'd-m-Y',
            lang: 'en',
            minDate: date_now
        });
        $('#tanggal2').datetimepicker({
            dayOfWeekStart: 1,
            changeYear: false,
            timepicker: false,
            scrollInput: false,
            format: 'd-m-Y',
            lang: 'en',
            minDate: date_now
        });

        $('#tanggal3').datetimepicker({
            dayOfWeekStart: 1,
            changeYear: false,
            timepicker: false,
            scrollInput: false,
            format: 'd-m-Y',
            lang: 'en',
            minDate: date_now
        });

        $('#mulai1').datetimepicker({
            dayOfWeekStart: 1,
            changeYear: false,
            timepicker: false,
            scrollInput: false,
            format: 'd-m-Y',
            lang: 'en',
            minDate: date_now
        });

        $('#mulai2').datetimepicker({
            dayOfWeekStart: 1,
            changeYear: false,
            timepicker: false,
            scrollInput: false,
            format: 'd-m-Y',
            lang: 'en',
            minDate: date_now
        });

        $('#mulai3').datetimepicker({
            dayOfWeekStart: 1,
            changeYear: false,
            timepicker: false,
            scrollInput: false,
            format: 'd-m-Y',
            lang: 'en',
            minDate: date_now
        });

        $('#berakhir1').datetimepicker({
            dayOfWeekStart: 1,
            changeYear: false,
            timepicker: false,
            scrollInput: false,
            format: 'd-m-Y',
            lang: 'en',
            minDate: date_now
        });
        $('#berakhir2').datetimepicker({
            dayOfWeekStart: 1,
            changeYear: false,
            timepicker: false,
            scrollInput: false,
            format: 'd-m-Y',
            lang: 'en',
            minDate: date_now
        });

        $('#berakhir3').datetimepicker({
            dayOfWeekStart: 1,
            changeYear: false,
            timepicker: false,
            scrollInput: false,
            format: 'd-m-Y',
            lang: 'en',
            minDate: date_now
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
                anchorSettings: {
                    anchorClickable: false,
                    enableAllAnchors: false,
                },
                keyNavigation: false,
                toolbarSettings: {
                    toolbarPosition: 'bottom', // none, top, bottom, both
                    toolbarButtonPosition: 'right', // left, right
                    showNextButton: false, // show/hide a Next button
                    showPreviousButton: false, // show/hide a Previous button
                    toolbarExtraButtons: [
                        $('<button class="btn btn-outline-secondary sw-btn-prev radius-l-1 mr-2px"><i class="fa fa-arrow-left mr-15"></i> Sebelumnya </button>'),
                        $('<button class="btn btn-outline-primary sw-btn-hide radius-r-1">Selanjutnya <i class="fa fa-arrow-right mr-15"></i></button>')
                        .on('click', function() {
                            // Form Validation
                            // ----
                            var isRequiredStatus = true;
                            var isRequiredErrorCount = 0;
                            var fieldRequired = $('input,textarea,select').filter('[required]:visible');
                            var pernyataanPemohon = $("#tos2").is(":checked");
                            var count_daftarPeserta = $(".daftar_perserta-nama_lengkap").length;

                            // Manual
                            if (pernyataanPemohon === true) {
                                $(".label-tos2").css("color", "#212529");
                                isRequiredStatus = true;
                            } else {
                                $(".label-tos2").css("color", "red");
                                isRequiredStatus = false;
                            };

                            // Auto
                            if (fieldRequired.length > 0) {
                                fieldRequired.each((index, elem) => {
                                    var value = $(elem).val();

                                    if (value == "" || value == null) {
                                        $(elem).css("border", "1px solid red");
                                        $(elem).css("color", "red");
                                        isRequiredErrorCount++;
                                    } else {
                                        $(elem).css("border", "1px solid #d3d5d7");
                                        $(elem).css("color", "#212529");
                                    };
                                });
                            };

                            if (isRequiredErrorCount > 0) {
                                isRequiredStatus = false;
                            };

                            // Stop proccess when validation is false
                            if (isRequiredStatus === false) {
                                return isRequiredStatus;
                            };
                            // ----

                            if (count_daftarPeserta == 0) {
                                swal({
                                    title: "Peringatan!",
                                    text: "Silahkan input daftar peserta terlebih dahulu!",
                                    type: "warning",
                                    showCancelButton: false,
                                    confirmButtonColor: '#DD6B55',
                                    confirmButtonText: "Oke",
                                });
                                return false;
                            };
                            // END ## Form Validation

                            // Submit form
                            var dt = $('#frm_cat').serialize();
                            var url = "{{ URL('Pelatihan/store') }}";

                            $('#frm_cat').attr('action', url);
                            $('#frm_cat').submit();
                        }),
                        $('<button class="btn btn-green sw-btn-finish radius-r-1">Finish <i class="fa fa-check mr-15"></i></button>')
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
                progress -= halfStepWidth //because for example for the first step, we don't want progressbar to move all the way to next step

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
            var re = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
            return re.test(email);
        }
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
                var value = $(this).val();
                var kode = "06";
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
@endsection