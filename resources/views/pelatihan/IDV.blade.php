@extends('layouts/app2')
@section('title','Pelatihan Individu')
@section('judul_utama','Pelatihan Individu')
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

    <input type="hidden" id="id-validate" class="input-lg text-secondary-l1 bgc-purple-d1 ml-2 ace-switch ace-switch-onoff align-middle" />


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
                                                <td width="30%" align="right" class="form-control-label"><label >Tanggal</label> </td>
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
                                                <td width="30%" align="right" class="form-control-label"><label >Baristand Tempat Pelatihan</label></td>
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
                                                <td width="30%" align="right" class="form-control-label"><label required>Dokumen Kontrak</label></td>
                                                <td width="2%" class="form-control-label"><label>:</label></td>
                                                <td>
                                                    <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 satker_err"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <select name="kontrak" id="kontrak" class="form-control" data-dependent="jns_uji" style="width: 70%;" required>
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
                                                <td width="30%" align="right" class="form-control-label"><label > Pelatihan Yang di Inginkan</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 merek_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" name="merek_sample" id="merek_sample" class="form-control" placeholder="Pelatihan Yang di Inginkan" required>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <!-- <tr style="vertical-align:middle;">
                                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 merk_error"></span>
                                                <td width="30%" align="right" class="form-control-label"><label>Acuan Peraturan</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 merek_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" name="acuan" id="acuan" class="form-control" placeholder="Acuan Peraturan">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr> -->
                                            <!-- Di hidden untuk memastikan revisi field ter-set -->
                                            <input type="hidden" name="acuan" id="acuan" class="form-control" placeholder="Acuan Peraturan">

                                            <input type="hidden" name="nama_barang" id="nama_barang" class="form-control" placeholder="Sample" required>
                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label >Silabus Pelatihan yang diajukan</label> </td>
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
                                                <td width="30%" align="right" class="form-control-label"><label>Uraian</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 uraian_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <textarea class="form-control" name="uraian" id="uraian" rows="4" placeholder="Uraian"></textarea>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label >Output Yang Diharapkan</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 output_diharapkan_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <textarea class="form-control" name="output_diharapkan" id="output_diharapkan" rows="4" placeholder="Output Yang Diharapkan" required></textarea>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label >Kontrak</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 kontrak_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio" name="kontrak" id="kontrak-1" value="Internal" checked>
                                                            <label class="form-check-label" for="kontrak-1">Internal</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio" name="kontrak" id="kontrak-2" value="Eksternal">
                                                            <label class="form-check-label" for="kontrak-2">Eksternal</label>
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
                                                <td colspan="3" align="left" class="form-control-label" style="background-color:lightblue;"><label>PENDIDIKAN TERAKHIR</label>&nbsp;
                                                </td>

                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label required>Jenjang</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 Jenjang_error"></span>
                                                    <div class="form-group">
                                                        <!-- <div class="form-line">
                                                            <select name="jenjang" id="jenjang" class="form-control" style="width: 100%;">
                                                                <option value="0" selected>-Pilih Pendidikan Terakhir-</option>
                                                                <option value="smp" selected>SMP</option>
                                                                <option value="sma" selected>SMA</option>
                                                                <option value="d3" selected>D3</option>
                                                                <option value="s1" selected>S1</option>
                                                                <option value="s2" selected>S2</option>
                                                            </select>
                                                        </div> -->
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio" name="jenjang" id="jenjang-1" value="sma" checked>
                                                            <label class="form-check-label" for="jenjang-1">SMA</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio" name="jenjang" id="jenjang-2" value="d3">
                                                            <label class="form-check-label" for="jenjang-2">D3</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio" name="jenjang" id="jenjang-3" value="s1">
                                                            <label class="form-check-label" for="jenjang-3">S1</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio" name="jenjang" id="jenjang-4" value="s2">
                                                            <label class="form-check-label" for="jenjang-4">S2</label>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label required>Nama Universitas/Sekolah</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 name_sekolah_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" name="name_sekolah" id="name_sekolah" class="form-control" placeholder="Nama Universitas/Sekolah" required>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label required>Nama Lengkap Sesuai Ijazah</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 nama_lengkap_ijazah_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" name="nama_lengkap_ijazah" id="nama_lengkap_ijazah" class="form-control" placeholder="Nama Lengkap Sesuai Ijazah" required>
                                                            <small class="text-secondary"><i>*Nama yang terinput akan dipakai pada saat pencetakan sertifikat.</i></small>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                        </table>
                                    </div>

                                    <div class="col-lg-12 col-sm-12">
                                        <table class="table table-borderless">
                                            <thead>
                                                <tr style="vertical-align:middle;">
                                                    <td colspan="7" align="left" class="form-control-label" style="background-color:lightblue;"><label>KUALIFIKASI TEKNIS DAN AKADEMIS </label>&nbsp;
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="7">
                                                        <button class="btn btn-secondary btn-sm action-add-kualifikasi_teknis">
                                                            <i class="fa fa-plus-circle"></i> Tambah
                                                        </button>
                                                    </td>
                                                </tr>
                                                <tr class="kualifikasi_teknis-header" style="vertical-align:middle; display: none;">
                                                    <td>
                                                        <div class="form-group">

                                                            <label required>Judul Kursus/Pelatihan</label>

                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-group">

                                                            <label required>Tanggal</label>

                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-group">
                                                            <label required>Durasi Kursus</label>
                                                        </div>
                                                    </td>

                                                    <td>
                                                        <div class="form-group">
                                                            <label required>Sertifikat</label>
                                                        </div>
                                                    </td>

                                                    <td>
                                                        <div class="form-group">
                                                            <labe required>Penyelenggara</label>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-group">
                                                            <label required>Tempat</label>
                                                        </div>
                                                    </td>
                                                    <td width="30">Action</td>
                                                </tr>
                                            </thead>
                                            <tbody class="kualifikasi_teknis-body"></tbody>
                                        </table>
                                    </div>

                                    <div class="col-lg-12 col-sm-12">
                                        <table class="table table-borderless">
                                            <tr style="vertical-align:middle;">
                                                <td colspan="6" align="left" class="form-control-label" style="background-color:lightblue;"><label>PENGALAMAN KERJA</label>&nbsp;
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="6">
                                                    <button class="btn btn-secondary btn-sm action-add-pengalaman_kerja">
                                                        <i class="fa fa-plus-circle"></i> Tambah
                                                    </button>
                                                </td>
                                            </tr>
                                            <tr class="pengalaman_kerja-header" style="vertical-align:middle; display: none;">
                                                <td>
                                                    <div class="form-group">

                                                        <label required>Nama perusahaan/instansi
                                                        </label>

                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <label required>Divisi</label>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">

                                                        <label required>Posisi</label>

                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <label required>Mulai</label>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <label required>Berakhir</label>
                                                    </div>
                                                </td>
                                                <td width="30">Action</td>
                                            </tr>
                                            <tbody class="pengalaman_kerja-body"></tbody>
                                        </table>


                                        <table class="table table-borderless mb-0">
                                            <tr style="vertical-align:middle;">
                                                <td colspan="3" align="left" class="form-control-label" style="background-color:lightblue;"><label>PEKERJAAN SAAT INI</label>&nbsp;
                                                </td>
                                            </tr>
                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label required>Pekerjaan Saat Ini</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 jenis_pekerjaan_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio" name="jenis_pekerjaan" id="jenis_pekerjaan-1" value="Pelajar/Mahasiswa" onclick="handleJenisPekerjaan(1)" checked>
                                                            <label class="form-check-label" for="jenis_pekerjaan-1">Pelajar/Mahasiswa</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio" name="jenis_pekerjaan" id="jenis_pekerjaan-2" value="Umum" onclick="handleJenisPekerjaan(2)">
                                                            <label class="form-check-label" for="jenis_pekerjaan-2">Umum</label>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr class="wrapper-jenis_pekerjaan-1" style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label>Upload KTM</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 ktm_error"></span>
                                                    <input type="file" name="ktm" id="ktm" class="form-control" accept=".jpeg, .png, .pdf, .jpg, .gif, .svg"/>
                                                </td>
                                            </tr>
                                            <tr class="wrapper-jenis_pekerjaan-2" style="vertical-align:middle; display: none;">
                                                <td width="30%" align="right" class="form-control-label"><label required>Posisi Saat Ini</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 posisi_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input name="posisi" id="posisi" class="form-control" placeholder="Posisi Saat Ini" required="">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <!-- <tr class="wrapper-jenis_pekerjaan-2" style="vertical-align:middle; display: none;">
                                                <td width="30%" align="right" class="form-control-label"><label required>Uraian Pekerjaan</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 uraian_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" name="uraian" id="uraian" class="form-control" placeholder="Uraian Pekerjaan" required="">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr> -->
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
                                                            <small class="text-secondary"><i>*Nama yang terinput akan tercetak pada invoice.</i></small>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label required>Alamat Perusahaan / Pribadi</label> </td>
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
                                    <!-- <div class="col-lg-6 col-sm-12">
                                        <table class="table table-borderless">
                                            <tr style="vertical-align:middle;">
                                                <td colspan="3" align="left" class="form-control-label" style="background-color:lightblue;"><label>Laporan dibuat untuk</label>&nbsp;<input type="checkbox" name="ck2" id="ck2" value="1">
                                                    <label for="tos1">Sama dengan profile </label>
                                                </td>

                                            </tr>
                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label>Nama Perusahaan / Proyek / Pribadi</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 laporan_nama_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" name="laporan_nama" id="laporan_nama" class="form-control" placeholder="Name" required="">

                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label>Alamat Perusahaan / Proyek</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 laporan_alamat_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" name="laporan_alamat" id="laporan_alamat" class="form-control" placeholder="Address">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </div> -->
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
                        <div class="col-12"></div>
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
    var index_kualifikasi_teknis = 0;
    var index_pengalaman_kerja = 0;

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
            // minDate: date_now
        });

        $('#mulai2').datetimepicker({
            dayOfWeekStart: 1,
            changeYear: false,
            timepicker: false,
            scrollInput: false,
            format: 'd-m-Y',
            lang: 'en',
            // minDate: date_now
        });

        $('#mulai3').datetimepicker({
            dayOfWeekStart: 1,
            changeYear: false,
            timepicker: false,
            scrollInput: false,
            format: 'd-m-Y',
            lang: 'en',
            // minDate: date_now
        });

        $('#berakhir1').datetimepicker({
            dayOfWeekStart: 1,
            changeYear: false,
            timepicker: false,
            scrollInput: false,
            format: 'd-m-Y',
            lang: 'en',
            // minDate: date_now
        });
        $('#berakhir2').datetimepicker({
            dayOfWeekStart: 1,
            changeYear: false,
            timepicker: false,
            scrollInput: false,
            format: 'd-m-Y',
            lang: 'en',
            // minDate: date_now
        });

        $('#berakhir3').datetimepicker({
            dayOfWeekStart: 1,
            changeYear: false,
            timepicker: false,
            scrollInput: false,
            format: 'd-m-Y',
            lang: 'en',
            // minDate: date_now
        });

        $('.date-time-picker').datetimepicker({
            dayOfWeekStart: 1,
            changeYear: false,
            timepicker: false,
            scrollInput: false,
            format: 'd-m-Y',
            lang: 'en',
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
            });

        function validateEmail(email) {
            var re = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
            return re.test(email);
        };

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
        };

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

        // Handle add kualifikasi teknis & akademis
        $(document).on("click", ".action-add-kualifikasi_teknis", function(e) {
            e.preventDefault();
            var header = $(".kualifikasi_teknis-header");
            var body = $(".kualifikasi_teknis-body");
            var dom = `
                <tr class="kualifikasi_teknis kualifikasi_teknis-${index_kualifikasi_teknis}" style="vertical-align:middle;">
                    <td>
                        <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 nama_pelatihan${index_kualifikasi_teknis}_error"></span>
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" name="kualifikasi_teknis[${index_kualifikasi_teknis}][nama_pelatihan]" id="nama_pelatihan${index_kualifikasi_teknis}" class="form-control" placeholder="Judul Kursus/Pelatihan" required>

                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 tanggal${index_kualifikasi_teknis}_error"></span>
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" name="kualifikasi_teknis[${index_kualifikasi_teknis}][tanggal]" id="tanggal${index_kualifikasi_teknis}" class="form-control date-time-picker" placeholder="Tanggal" required autocomplete="off">
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama${index_kualifikasi_teknis}_error"></span>
                        <div class="form-group">
                            <input type="number" name="kualifikasi_teknis[${index_kualifikasi_teknis}][durasi]" id="durasi${index_kualifikasi_teknis}" class="form-control" min="0" placeholder="Durasi Hari">                            
                        </div>
                    </td>
                    <td>
                        <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 ijazah${index_kualifikasi_teknis}_error"></span>
                        <div class="form-group">
                            <div class="form-line">
                                <select name="kualifikasi_teknis[${index_kualifikasi_teknis}][ijazah]" id="ijazah${index_kualifikasi_teknis}" class="form-control" style="width: 100%;">
                                    <option value="0">Tidak Ada</option>
                                    <option value="1" selected>Ada</option>
                                </select>

                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 penyelenggara${index_kualifikasi_teknis}_error"></span>
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" name="kualifikasi_teknis[${index_kualifikasi_teknis}][penyelenggara]" id="penyelenggara${index_kualifikasi_teknis}" class="form-control" placeholder="Penyelenggara" required>

                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 tempat${index_kualifikasi_teknis}_error"></span>
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" name="kualifikasi_teknis[${index_kualifikasi_teknis}][tempat]" id="tempat${index_kualifikasi_teknis}" class="form-control" placeholder="Tempat" required="">

                            </div>
                        </div>
                    </td>
                    <td>
                        <button class="btn btn-danger btn-sm action-delete-kualifikasi_teknis" data-index="${index_kualifikasi_teknis}" title="Hapus">
                            <i class="fa fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;

            header.show();
            body.append(dom);

            // Initialize dateTimePicker
            $('.date-time-picker').datetimepicker({
                dayOfWeekStart: 1,
                changeYear: false,
                timepicker: false,
                scrollInput: false,
                format: 'd-m-Y',
                lang: 'en',
                maxDate: date_now
            });

            index_kualifikasi_teknis++;
        });

        // Handle delete kualifikasi teknis & akademis
        $(document).on("click", ".action-delete-kualifikasi_teknis", function(e) {
            e.preventDefault();
            var index = $(this).attr("data-index");
            var visibleCount = $(".kualifikasi_teknis:visible").length;
            var header = $(".kualifikasi_teknis-header");

            // Delete row
            $(".kualifikasi_teknis-" + index).remove();

            if ((visibleCount - 1) === 0) {
                header.hide();
            };
        });

        // Handle add pengalaman kerja
        $(document).on("click", ".action-add-pengalaman_kerja", function(e) {
            e.preventDefault();
            var header = $(".pengalaman_kerja-header");
            var body = $(".pengalaman_kerja-body");
            var dom = `
                <tr class="pengalaman_kerja pengalaman_kerja-${index_pengalaman_kerja}" style="vertical-align:middle;">
                    <td>
                        <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 perusahaan${index_pengalaman_kerja}_error"></span>
                        <div class="form-group">
                        <div class="form-line">
                            <input type="text" name="pengalaman_kerja[${index_pengalaman_kerja}][perusahaan]" id="perusahaan${index_pengalaman_kerja}" class="form-control" placeholder="Nama Perusahaan" required="">
                        </div>
                        </div>
                    </td>
                    <td>
                        <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 divisi${index_pengalaman_kerja}_error"></span>
                        <div class="form-group">
                        <div class="form-line">
                            <input type="text" name="pengalaman_kerja[${index_pengalaman_kerja}][divisi]" id="divisi${index_pengalaman_kerja}" class="form-control" placeholder="Divisi" required="">
                        </div>
                        </div>
                    </td>
                    <td>
                        <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 posisi${index_pengalaman_kerja}_error"></span>
                        <div class="form-group">
                        <input type="text" name="pengalaman_kerja[${index_pengalaman_kerja}][posisi]" id="posisi${index_pengalaman_kerja}" class="form-control" placeholder="Posisi" required="">
                        </div>
                    </td>

                    <td>
                        <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 mulai${index_pengalaman_kerja}_error"></span>
                        <div class="form-group">
                        <div class="form-line">
                            <input type="text" name="pengalaman_kerja[${index_pengalaman_kerja}][mulai]" id="mulai${index_pengalaman_kerja}" class="form-control date-time-picker" placeholder="Mulai" required="" autocomplete="off">
                        </div>
                        </div>
                    </td>

                    <td>
                        <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 berakhir${index_pengalaman_kerja}_error"></span>
                        <div class="form-group">
                        <div class="form-line">
                            <input type="text" name="pengalaman_kerja[${index_pengalaman_kerja}][berakhir]" id="berakhir${index_pengalaman_kerja}" class="form-control date-time-picker_last" placeholder="Berakhir" required="" autocomplete="off">

                            <!-- Temp keterangan setelah revisi dihapus, buat jaga2 kalau error -->
                            <input type="hidden" name="pengalaman_kerja[${index_pengalaman_kerja}][keterangan]" id="keterangan${index_pengalaman_kerja}" value="-" />
                        </div>
                        </div>
                    </td>
                    <td>
                        <button class="btn btn-danger btn-sm action-delete-pengalaman_kerja" data-index="${index_pengalaman_kerja}" title="Hapus">
                            <i class="fa fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;

            header.show();
            body.append(dom);

            // Initialize dateTimePicker
            $('.date-time-picker').datetimepicker({
                dayOfWeekStart: 1,
                changeYear: false,
                timepicker: false,
                scrollInput: false,
                format: 'd-m-Y',
                lang: 'en',
                maxDate: date_now
            });

            $('.date-time-picker_last').datetimepicker({
                dayOfWeekStart: 1,
                changeYear: false,
                timepicker: false,
                scrollInput: false,
                format: 'd-m-Y',
                lang: 'en',
                minDate: date_now
            });

            index_pengalaman_kerja++;
        });

        // Handle delete pengalaman kerja
        $(document).on("click", ".action-delete-pengalaman_kerja", function(e) {
            e.preventDefault();
            var index = $(this).attr("data-index");
            var visibleCount = $(".pengalaman_kerja:visible").length;
            var header = $(".pengalaman_kerja-header");

            // Delete row
            $(".pengalaman_kerja-" + index).remove();

            if ((visibleCount - 1) === 0) {
                header.hide();
            };
        });
    });

    // Handle jenis pekerjaan
    function handleJenisPekerjaan(index) {
        if (index === 1) {
            // Pelajar/Mahasiswa
            $(".wrapper-jenis_pekerjaan-1").show();
            $(".wrapper-jenis_pekerjaan-2").hide();
        } else {
            // Pelajar/Mahasiswa
            $(".wrapper-jenis_pekerjaan-1").hide();
            $(".wrapper-jenis_pekerjaan-2").show();
        };
    };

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