@extends('layouts/app2')
@section('title', $pengajuan->jns_pengujian)
@section('judul_utama', $pengajuan->jns_pengujian)
@section('isi')

<?php $level = Session::get('_LEVEL_NAME'); ?>
<div class="card">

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
                        Deskripsi Konsultansi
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
                        Produk Konsultansi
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
                        Metode Konsultansi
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
                                                    <span class="label label-danger pull-right perusahaan_error"></span>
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
                                                    <span class="label label-danger pull-right al_prs_error"></span>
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
                                                    <span class="label label-danger pull-right tel_prs_error"></span>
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
                                                    <span class="label label-danger pull-right tgl_pengujian_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" name="tgl_pengujian" id="tgl_pengujian" class="form-control" placeholder="Please choose a date ..." required style="width: 70%;">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr style="vertical-align: middle;">
                                                <td width="30%" align="right" class="form-control-label"><label>Baristand Tempat Konsultansi</label></td>
                                                <td width="2%" class="form-control-label"><label>:</label></td>
                                                <td>
                                                    <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 satker_err"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <select name="satker" id="satker" class="form-control layanan" data-dependent="jns_uji" style="width: 70%;">
                                                                <option value="0" class="form-control" selected> - Pilih Baristand -</option>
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
                                                <td width="30%" align="right" class="form-control-label"><label>Jenis Pengajuan</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 jns_uji_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <select name="jns_uji" id="jns_uji" class="form-control dynamic" style="width: 70%;">
                                                                <option value="" disabled selected>Pilih Jenis Pengajuan</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label>Jenis Pembayaran</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td style="padding-top: 0px;">
                                                    <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 type_bayar_error"></span>
                                                    <br>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <select class="form-control jns_pembayaran" name="type_bayar" id="type_bayar" style="width: 70%;">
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
                                                <td width="30%" align="right" class="form-control-label"><label>Dokumen Kontrak</label></td>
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
                                                <td width="30%" align="right" class="form-control-label"><label> Konsultansi Yang di inginkan</label> </td>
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
                                                <span class="label label-danger pull-right merk_error"></span>
                                                <td width="30%" align="right" class="form-control-label"><label>Acuan Peraturan</label> </td>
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
                                                <td width="30%" align="right" class="form-control-label"><label>Ruang Lingkup yang di ajukan</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 keterangan_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <textarea class="form-control" name="keterangan" id="keterangan" rows="4" placeholder="Ruang Lingkup yang di ajukan"></textarea>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label>Uraian mengenai penawaran yang dikehendaki</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="label label-danger pull-right uraian_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <textarea class="form-control" name="uraian" id="uraian" rows="4" placeholder="Uraian mengenai penawaran yang dikehendaki"></textarea>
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
                                                <td colspan="3" align="left" class="form-control-label" style="background-color:lightblue;"><label>Profile Perusahaan :</label>&nbsp;<input type="checkbox" name="ck3" id="ck3" value="1">
                                                    <label for="ck1">Sama dengan profile </label>
                                                </td>

                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label>Nama Perusahaan / Pribadi</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="label label-danger pull-right nama_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" name="nama" id="nama" class="form-control" placeholder="Name" required="">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label>Alamat Perusahaan /Pribadi Note : * (nama perusahaan akan tercetak pada invoice)</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="label label-danger pull-right alamat_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" name="alamat" id="alamat" class="form-control" placeholder="Address">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label>Jumlah Personil</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="label label-danger pull-right alamat_biaya_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" name="personel" id="personel" class="form-control" placeholder="Personel">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label>Operational</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="label label-danger pull-right alamat_biaya_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" name="opr" id="opr" class="form-control" placeholder="Jam Operational">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                        </table>

                                    </div>
                                    <div class="col-lg-12 col-sm-12">
                                        <table class="table table-borderless">
                                            <tr style="vertical-align:middle;">
                                                <td colspan="3" align="left" class="form-control-label" style="background-color:lightblue;"><label>Informasi Tambahan</label>&nbsp;

                                            </tr>
                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label>Apakah organisasi yang akan dikonsultansi merupakan bagian dari organisasi lain/grup?</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="label label-danger pull-right laporan_nama_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <select id="info1" name="info1" class="form-control">
                                                                <option value="ya">ya</option>
                                                                <option value="tidak">tidak</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label>Apakah ada proses yang dikerjakan pihak kedua/ketiga (proses dikerjakan di luar organisasi/outsource/subkontrak)?</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="label label-danger pull-right laporan_alamat_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <select id="info2" name="info2" class="form-control">
                                                                <option value="ya">ya</option>
                                                                <option value="tidak">tidak</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label>Apakah ada kegiatan merancang atau desain?</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="label label-danger pull-right laporan_alamat_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <select id="info3" name="info3" class="form-control">
                                                                <option value="ya">ya</option>
                                                                <option value="tidak">tidak</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label>Apakah set up sistem manajemen menggunakan konsultan?</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="label label-danger pull-right laporan_alamat_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <select id="info4" name="info4" class="form-control">
                                                                <option value="ya">ya</option>
                                                                <option value="tidak">tidak</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label>Apakah organisasi pernah mendapatkan konsultansi terkait produk/jasa/sistem manajemen yang lain?</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="label label-danger pull-right laporan_alamat_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <select id="info5" name="info5" class="form-control">
                                                                <option value="ya">ya</option>
                                                                <option value="tidak">tidak</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label>Mohon tuliskan peraturan perundangan atau peraturan lainnya yang terkait dengan lingkup yang akan dikonsultansi.</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="label label-danger pull-right laporan_alamat_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" name="info6" id="info6" class="form-control" placeholder="Mohon tuliskan peraturan perundangan atau peraturan lainnya yang terkait dengan lingkup yang akan dikonsultansi.">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label>Sudah berapa lama sistem yang ingin dikonsultansi ini telah berjalan?</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="label label-danger pull-right laporan_alamat_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <select id="info7" name="info7" class="form-control">
                                                                <option value="1">1 Tahun</option>
                                                                <option value="2">2 Tahun</option>
                                                                <option value="3">3 Tahun</option>
                                                                <option value="4">4 Tahun</option>
                                                                <option value="5">5 Tahun</option>
                                                                <option value="6">6 Tahun</option>
                                                                <option value="7">7 Tahun</option>
                                                                <option value="8">8 Tahun</option>
                                                                <option value="9">9 Tahun</option>
                                                                <option value="10">10 Tahun</option>
                                                                <option value="10 lebih">Lebih 10 Tahun</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <!-- Temp hidden -->
                                                    <!-- Field dibawah ini sebelumnya ada, tetapi minta dihilangkan. Jadi inputan nya jgn di hapus biar gk error -->
                                                    <input type="hidden" name="spm" id="spm" class="form-control" placeholder="SPM" />
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label">
                                                    <label>Dokumen Lampiran <small>(Max. Size: 20 MB)</small></label> <br>
                                                    <small>Format file: jpg, jpeg, png, pdf, doc, docx, xls, xlsx</small>
                                                </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="label label-danger pull-right"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <button class="btn btn-primary btn-sm mb-2 action-add-lampiran">
                                                                <i class="fa fa-plus"></i> Tambah Dokumen
                                                            </button>
                                                            <!-- <input type="file" class="form-control mb-1" name="userfile[]" /> -->
                                                            <div class="lampiran-wrapper"></div>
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
                                    <div class="col-lg-6 col-sm-12">
                                        <table class="table table-borderless">
                                            <tr style="vertical-align:middle;">
                                                <td colspan="3" align="left" class="form-control-label" style="background-color:lightblue;"><label>Biaya Konsultansi di Tanggung Oleh :</label>&nbsp;<input type="checkbox" name="ck1" id="ck1" value="1">
                                                    <label for="ck1">Sama dengan profile </label>
                                                </td>

                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label>Nama Perusahaan / Pribadi</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="label label-danger pull-right biaya_nama_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" name="biaya_nama" id="biaya_nama"  oninput="this.value = this.value.replace(/[^A-Za-z\s]/g, '')"class="form-control" placeholder="Name" required="">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label>Alamat Perusahaan /Pribadi Note : * (nama perusahaan akan tercetak pada invoice)</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="label label-danger pull-right alamat_biaya_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" name="alamat_biaya" id="alamat_biaya" class="form-control" placeholder="Address">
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
                                                <td width="30%" align="right" class="form-control-label"><label>Nama Perusahaan / Proyek / Pribadi</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="label label-danger pull-right laporan_nama_error"></span>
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
                                                    <span class="label label-danger pull-right laporan_alamat_error"></span>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" name="laporan_alamat" id="laporan_alamat" class="form-control" placeholder="Address">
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
                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label>Perubahan pada Laporan</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="label label-danger pull-right tos1_error"></span>
                                                    <span id="error_tos1" class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 error_tos1"></span>

                                                    <div class="form-group">
                                                        <div class="form-line" style="display: inline;">
                                                            <input type="checkbox" name="tos1" id="tos1" value="1">
                                                            <label for="tos1">Setelah Laporan*) diterbitkan, kami tidak akan meminta diadakannya perubahan pada laporan akhir hasil Konsultansi.</label>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <input type="hidden" name="bahasa2" id="bahasa2" class="form-control" value="1">
                                            <input type="hidden" name="bahasa" id="bahasa" class="form-control" value="1">

                                            <!-- <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label>Sisa Contoh</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="label label-danger pull-right sisa_error"></span>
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
                                                    <input type="hidden" name="sisa" id="sisa" class="form-control" required>
                                                </td>
                                            </tr> -->

                                            <tr style="vertical-align:middle;">
                                                <td width="30%" align="right" class="form-control-label"><label>Pernyataan Pemohon</label> </td>
                                                <td width="2%" class="form-control-label"><label> :</label></td>
                                                <td>
                                                    <span class="label label-danger pull-right tos2_error"></span>
                                                    <p id="error_tos2" style="color: orange; display: none; font-weight: bold;"></p>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="checkbox" name="tos2" id="tos2" value="1">
                                                            <label for="tos2">Kami telah mengisi data dengan benar, agar digunakan sebagaimana mestinya.</label>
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
                    </form>
                </div>
                <div id="step-2">
                    <div class="row">
                        <div class="col-12">



                        </div>
                    </div>
                </div>


                <div id="step-3" class="text-center">
                    <h3 class="font-light text-primary my-4">
                        Select Payment Method
                    </h3>

                </div>


                <div id="step-4" class="text-center">
                    <h3 class="text-400 text-success mt-4"> Congrats! </h3>
                    Your product is ready to ship! Click finish to continue!
                </div>
            </div>
        </div><!-- /#smartwizard-1 -->

    </div><!-- /.card-body -->

</div><!-- .card -->


<!-- <script src="{{ asset('assets/jquery-1.9.1.js') }}"></script>
<script src="{{ asset('assets/1.10.3-jquery-ui.js') }}"></script>
<script src="{{ asset('assets/moment-with-locales.js') }}"></script> -->
<link href="{{url('assets/datetimepicker/jquery.datetimepicker.css')}}" rel="stylesheet" type="text/css" />
<script src="{{url('assets/datetimepicker/jquery.datetimepicker.js')}}"></script>
<!-- <script src="{{asset('assets/select2.min.js')}}" defer></script> -->

<script>
$(document).ready(function() {
    function disableBack() {
        window.history.forward()
    }
    window.onload = disableBack();
    window.onpageshow = function(e) {
        if (e.persisted)
            disableBack();
    }
    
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
        var lampiranIndex = 1;

        // Lampiran
        $(document).on("click", ".action-add-lampiran", function(e) {
            e.preventDefault();
            var wrapper = $(".lampiran-wrapper");
            var obj = `
                <div class="input-group cx__lampiranGroup-${lampiranIndex}">
                    <input type="file" class="form-control mb-1 cx__lampiran-${lampiranIndex}" name="userfile[]" accept=".pdf, .doc, .docx"/>
                    <div class="input-group-append action-delete-lampiran" data-ref="${lampiranIndex}" style="height: 38px; cursor: pointer;">
                        <span class="input-group-text" id="basic-addon2"><i class="fa fa-trash"></i></span>
                    </div>
                </div>
                <div class="input-group cx__lampiranGroup-${lampiranIndex}">
                    <input type="text" class="form-control mb-1 cx__lampiran-${lampiranIndex}" placeholder="Keterangan File" name="keteranganfile[]" />
                </div>
            `;
            wrapper.append(obj);
            lampiranIndex = lampiranIndex + 1;
        });
        $(document).on("click", ".action-delete-lampiran", function(e) {
            e.preventDefault();
            var ref = $(this).attr("data-ref");
            $(".cx__lampiranGroup-" + ref).remove();
        });
        // END ## Lampiran

        $('#satker').select2();
        // $('#satker').select2({
        // width: 'resolve' // need to override the changed default
        // });
        $('#jns_uji').select2();
        // var sisa = $('input[name="sisa2"]:checked').val();
        // $('#sisa').val(sisa);

        // $('input:radio[name=sisa2]').change(function() {
        //     var sis = $('input[name="sisa2"]:checked').val();
        //     $('#sisa').val(sis);
        // });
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
                            var email = $('#email').val();
                            var jns_uji = $('#jns_uji').val();
                            var satker = $('#satker').val();
                            var merek_sample = $('#merek_sample').val();
                            var keterangan = $('#keterangan').val();
                            var type_bayar = $('#type_bayar').val();
                            var jml_personel = $('#jml_personel').val();
                            var jam_operational = $('#jam_operational').val();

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
                            

                            if (type_bayar == null) {
                                $('.type_bayar_error').text('harus diisi');
                                return false;
                            }

                            if (!(validateEmail(email))) {
                                $('.email_error').text('Email tidak valid');
                                return false;
                            }
                            if (jns_uji <= 0 || jns_uji == '') {
                                $('.jns_uji_error').text('Jenis Pengujian harus dipilih');
                                return false;
                            }
                            if (info1 == '' || info2 == '' || info3 == '' || info4 == '' || info5 == '' || info6 == '' || info7 == '') {
                                alert('Data Belum Lengkap');
                                return false;
                            }
                            var PerubahanPadaPelaporanData = document.getElementById("tos1").checked;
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
                            var url = "{{ URL('Konsultasi/store') }}";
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
        $("#ck3").on('click', function() {
            //alert('dev');
            var nama = $("#kontak").val();
            var alamat = $("#al_kontak").val();

            if ($("#ck3:checked").length) {
                $("#nama").val(nama);
                $("#alamat").val(alamat);

            } else {
                $("#nama").val(null);
                $("#alamat").val(null);
            }
        });
        // hitung total tarif layanan
        function simpan() {

        }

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
                var kode = "09";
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