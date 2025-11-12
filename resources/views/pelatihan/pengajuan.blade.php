@extends('layouts/app2')
@section('title', $pengajuan->jns_pengujian)
@section('judul_utama', $pengajuan->jns_pengujian)
@section('isi')

                <div class="card">
                  <div class="card-header">
                    <div class="card-toolbar mr-auto no-border">
                      <label class="mb-0">
                       <input type="hidden" id="id-validate" class="input-lg text-secondary-l1 bgc-purple-d1 ml-2 ace-switch ace-switch-onoff align-middle" />
                      </label>
                    </div>

                    <div class="card-toolbar pl-3">
                      <!-- buttons used to control/navigate the wizard -->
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
                  </div>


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
                           Pelatihan Management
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
                             Jenis Pelatihan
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

                    <table class="table table-bordered table-reponsive table-putih" border="0" style="width: 100%;">

                        <tr style="vertical-align: middle; display: none;">
                            <td width="30%" align="right" class="form-control-label"><label>Nomor Order</label></td>
                            <td width="2%" class="form-control-label"><label>:</label></td>
                            <td>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="hidden" name="no_berita_acara" id="no_berita_acara" class="form-control" value="">
                                    </div>
                                </div>
                            </td>
                        </tr>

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
                    </table>
                </div>
                <div class="col-lg-6 col-sm-12 col-md-6">
                    <table class="table table-borderless table-reponsive table-putih" style="width: 100%;">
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
                            
                        </tr>
                    </table>
                </div>
            </div>

            @if($type == 'perusahaan' )
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-12">
                        <table  class="table table-borderless table-reponsive">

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
                                        <input type="text" name="tgl_pengujian" id="tgl_pengujian" class="form-control" placeholder="Please choose a date ..." required>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr style="vertical-align: middle;">
                            <td width="30%" align="right" class="form-control-label"><label>Baristand Tempat Pelatihan</label></td>
                            <td width="2%" class="form-control-label"><label>:</label></td>
                            <td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 satker_err"></span>
                                <div class="form-group" >
                                    <div class="form-line" >
                                        <select name="satker" id="satker" class="form-control layanan select2" data-dependent="jns_uji" style="width: 100%;height:300px;">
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
                            <td width="30%" align="right" class="form-control-label"><label>Jenis Pengajuan</label> </td>
                            <td width="2%" class="form-control-label"><label> :</label></td>
                            <td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 jns_uji_error"></span>
                                <div class="form-group">
                                    <div class="form-line">
                                        <select name="jns_uji" id="jns_uji" class="form-control dynamic" style="width: 100%;">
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
                                        <select class="form-control jns_pembayaran" name="type_bayar" id="type_bayar">
                                            <option value="" disabled selected>--Pilih Tipe Bayar--</option>
                                                @if(!empty($type_bayar))
                                                    @foreach($type_bayar as $s)
                                                        <option value="{{$s->kode_bayar}}">{{$s->kode_bayar}} - {{$s->nama_bayar}}</option>
                                                    @endforeach
                                                @endif
                                        </select>
                                    </div>
                                </div>
                                <input type="hidden" name="type" id="type" class="form-control" placeholder="Quantity" value="{{ $pelanggan->type }}">
                            </td>
                        </tr>
					    <tr style="vertical-align: middle;" id="grup_kontrak">
                            <td width="30%" align="right" class="form-control-label"><label>Dokumen Kontrak</label></td>
                            <td width="2%" class="form-control-label"><label>:</label></td>
                            <td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 satker_err"></span>
                                <div class="form-group" >
                                    <div class="form-line" >
                                     <select name="kontrak" id="kontrak" class="form-control" data-dependent="jns_uji" style="width: 100%;">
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
                            <td width="30%" align="right" class="form-control-label"><label> Sertifikasi Yang di inginkan</label> </td>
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
                                        <textarea class="form-control" name="keterangan" id="keterangan" rows="4" placeholder="Other Explanation"></textarea>
                                    </div>
                                </div>
                            </td>
                        </tr>

                        <tr style="vertical-align:middle;">
                            <td width="30%" align="right" class="form-control-label"><label>Uraian mengenai penawaran yang dikehendaki</label> </td>
                            <td width="2%" class="form-control-label"><label> :</label></td>
                            <td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 uraian_error"></span>
                                <div class="form-group">
                                    <div class="form-line">
                                        <textarea class="form-control" name="uraian" id="uraian" rows="4" placeholder="Description of testing / calibration required"></textarea>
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
                            <td width="30%" align="right" class="form-control-label"><label>Jenjang</label> </td>
                            <td width="2%" class="form-control-label"><label> :</label></td>
                            <td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                <div class="form-group">
                                    <div class="form-line">
                                        <select name="jjg" id="jjg" class="form-control" style="width: 100%;">
                                           <option value="0" selected>-Pilih Pendidikan Terakhir-</option>
                                           <option value="smp" selected>SMP</option>
										   <option value="sma" selected>SMA</option>
										   <option value="d3" selected>D3</option>
										   <option value="s1" selected>S1</option>                                          
                                        </select>
                                    </div>
                                </div>
                            </td>
                        </tr>
						
						 <tr style="vertical-align:middle;">
                            <td width="30%" align="right" class="form-control-label"><label>Nama Universitas/Sekolah</label> </td>
                            <td width="2%" class="form-control-label"><label> :</label></td>
                            <td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" name="name_sekolah" id="name_sekolah" class="form-control" placeholder="Nama Universitas/Sekolah" required="">
                                    </div>
                                </div>
                            </td>
                        </tr>			
						
                    </table>
                </div>
				
				<div class="col-lg-12 col-sm-12">
                    <table class="table table-borderless">
                        <tr style="vertical-align:middle;">
                            <td colspan="6" align="left" class="form-control-label" style="background-color:lightblue;"><label>KUALIFIKASI TEKNIS DAN AKADEMIS </label>&nbsp;
                             </td>
                        </tr>
						 <tr style="vertical-align:middle;">
                           <td>                      
                                <div class="form-group">                                
                             
								<label>Judul Kursus/Pelatihan</label>							   
                                    
                                </div>
                            </td>
							<td>                             
								<div class="form-group">                              
                             
								<label>Tanggal</label>							   
                                    
                                </div>
                           </td>
						   <td>
                           <div class="form-group">                         
						    <label>Durasi Kursus</label>                                  
                             </div>
                            </td>
								
							<td>
                              <div class="form-group">                         
						    <label>Ijazah/ Sertifikat</label>                                  
                             </div>
                            </td>
							
							<td>
                            <div class="form-group">                         
						    <label>Penyelenggara</label>                                  
                             </div>                                
                            </td>
							<td>
                            <div class="form-group">                         
						    <label>Tempat</label>                                  
                             </div>
                            </td>
                        </tr>		
						

                        <tr style="vertical-align:middle;">
                           <td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" name="nama_pelatihan1" id="nama_pelatihan1" class="form-control" placeholder="Judul Kursus/Pelatihan" required="">
									   
                                    </div>
                                </div>
                            </td>
							<td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" name="tanggal1" id="tanggal1" class="form-control" placeholder="Tanggal" required="">									   
                                    </div>
                                </div>
                            </td>
						   <td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                <div class="form-group">
                                        <select name="durasi" id="durasi" class="form-control" style="width: 100%;">
                                           <option value="0" selected>- Hari-</option>
                                           <option value="1" selected>1</option>
										   <option value="2" selected>2</option>
										   <option value="3" selected>3</option>
										   <option value="5" selected>4</option>           
										   <option value="6" selected>6</option>
										   <option value="7" selected>7</option>
										   <option value="8" selected>8</option>
										   <option value="9" selected>9</option>                                          
                                        </select>
                                </div>
                            </td>
								
							<td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                <div class="form-group">
                                    <div class="form-line">
                                       <select name="ijazah" id="ijazah" class="form-control" style="width: 100%;">
                                           <option value="0" selected>Tidak</option>
                                           <option value="1" selected>Ada Ijazah</option>                                        
                                        </select>
									   
                                    </div>
                                </div>
                            </td>
							
							<td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" name="penyelenggara" id="penyelenggara" class="form-control" placeholder="Penyelenggara" required="">
									   
                                    </div>
                                </div>
                            </td>
							<td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" name="tempat" id="tempat" class="form-control" placeholder="Tempat" required="">
									   
                                    </div>
                                </div>
                            </td>
                        </tr>		
						                        <tr style="vertical-align:middle;">
                           <td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" name="nama_pelatihan1" id="nama_pelatihan1" class="form-control" placeholder="Judul Kursus/Pelatihan" required="">
									   
                                    </div>
                                </div>
                            </td>
							<td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" name="tanggal1" id="tanggal1" class="form-control" placeholder="Tanggal" required="">									   
                                    </div>
                                </div>
                            </td>
						   <td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                <div class="form-group">
                                        <select name="durasi" id="durasi" class="form-control" style="width: 100%;">
                                           <option value="0" selected>- Hari-</option>
                                           <option value="1" selected>1</option>
										   <option value="2" selected>2</option>
										   <option value="3" selected>3</option>
										   <option value="5" selected>4</option>           
										   <option value="6" selected>6</option>
										   <option value="7" selected>7</option>
										   <option value="8" selected>8</option>
										   <option value="9" selected>9</option>                                          
                                        </select>
                                </div>
                            </td>
								
							<td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                <div class="form-group">
                                    <div class="form-line">
                                       <select name="ijazah" id="ijazah" class="form-control" style="width: 100%;">
                                           <option value="0" selected>Tidak</option>
                                           <option value="1" selected>Ada Ijazah</option>                                        
                                        </select>
									   
                                    </div>
                                </div>
                            </td>
							
							<td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" name="penyelenggara" id="penyelenggara" class="form-control" placeholder="Penyelenggara" required="">
									   
                                    </div>
                                </div>
                            </td>
							<td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" name="tempat" id="tempat" class="form-control" placeholder="Tempat" required="">
									   
                                    </div>
                                </div>
                            </td>
                        </tr>	
						
						                        <tr style="vertical-align:middle;">
                           <td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" name="nama_pelatihan1" id="nama_pelatihan1" class="form-control" placeholder="Judul Kursus/Pelatihan" required="">
									   
                                    </div>
                                </div>
                            </td>
							<td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" name="tanggal1" id="tanggal1" class="form-control" placeholder="Tanggal" required="">									   
                                    </div>
                                </div>
                            </td>
						   <td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                <div class="form-group">
                                        <select name="durasi" id="durasi" class="form-control" style="width: 100%;">
                                           <option value="0" selected>- Hari-</option>
                                           <option value="1" selected>1</option>
										   <option value="2" selected>2</option>
										   <option value="3" selected>3</option>
										   <option value="5" selected>4</option>           
										   <option value="6" selected>6</option>
										   <option value="7" selected>7</option>
										   <option value="8" selected>8</option>
										   <option value="9" selected>9</option>                                          
                                        </select>
                                </div>
                            </td>
								
							<td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                <div class="form-group">
                                    <div class="form-line">
                                       <select name="ijazah" id="ijazah" class="form-control" style="width: 100%;">
                                           <option value="0" selected>Tidak</option>
                                           <option value="1" selected>Ada Ijazah</option>                                        
                                        </select>
									   
                                    </div>
                                </div>
                            </td>
							
							<td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" name="penyelenggara" id="penyelenggara" class="form-control" placeholder="Penyelenggara" required="">
									   
                                    </div>
                                </div>
                            </td>
							<td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" name="tempat" id="tempat" class="form-control" placeholder="Tempat" required="">
									   
                                    </div>
                                </div>
                            </td>
                        </tr>	
						
                    </table>
                </div>
				
				<div class="col-lg-12 col-sm-12">
                    <table class="table table-borderless">
                     <tr style="vertical-align:middle;">
                            <td colspan="6" align="left" class="form-control-label" style="background-color:lightblue;"><label>PENGALAMAN KERJA</label>&nbsp;
                             </td>
                        </tr>
						 <tr style="vertical-align:middle;">
                           <td>                      
                                <div class="form-group">                                
                             
								<label>Nama perusahaan/instansi 
                               </label>							   
                                    
                                </div>
                            </td>
							<td>
                            <div class="form-group">                         
						    <label>Divisi</label>                                  
                             </div>
                            </td>
							<td>                             
								<div class="form-group">                              
                             
								<label>Posisi</label>							   
                                    
                                </div>
                           </td>
						   <td>
                           <div class="form-group">                         
						    <label>Mulai</label>                                  
                             </div>
                            </td>
								
							<td>
                              <div class="form-group">                         
						    <label>Berakhir</label>                                  
                             </div>
                            </td>
							
							<td>
                            <div class="form-group">                         
						    <label>Keterangan(Tanggung jawab yang berkaitan dengan mutu)
                           </label>                                  
                             </div>                                
                            </td>

                        </tr>		
						

                        <tr style="vertical-align:middle;">
                           <td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" name="perusahaan" id="perusahaan" class="form-control" placeholder="Nama Perusahaan" required="">
									   
                                    </div>
                                </div>
                            </td>
							<td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" name="divisi1" id="divisi1" class="form-control" placeholder="Divisi" required="">									   
                                    </div>
                                </div>
                            </td>
						   <td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                <div class="form-group">
                                  <input type="text" name="posisi1" id="posisi1" class="form-control" placeholder="Poisi" required="">      
                                </div>
                            </td>
								
							<td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                <div class="form-group">
                                    <div class="form-line">
                                       <input type="text" name="mulai1" id="mulai1" class="form-control" placeholder="Mulai" required="">   
									   
                                    </div>
                                </div>
                            </td>
							
							<td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" name="berakhir1" id="berakhir1" class="form-control" placeholder="Berakhir" required="">   
									   
                                    </div>
                                </div>
                            </td>
							<td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" name="tempat" id="tempat" class="form-control" placeholder="Tempat" required="">
									   
                                    </div>
                                </div>
                            </td>
                        </tr>	
						
						 <tr style="vertical-align:middle;">
                           <td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" name="perusahaan" id="perusahaan" class="form-control" placeholder="Nama Perusahaan" required="">
									   
                                    </div>
                                </div>
                            </td>
							<td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" name="divisi1" id="divisi1" class="form-control" placeholder="Divisi" required="">									   
                                    </div>
                                </div>
                            </td>
						   <td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                <div class="form-group">
                                  <input type="text" name="posisi1" id="posisi1" class="form-control" placeholder="Poisi" required="">      
                                </div>
                            </td>
								
							<td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                <div class="form-group">
                                    <div class="form-line">
                                       <input type="text" name="mulai1" id="mulai1" class="form-control" placeholder="Mulai" required="">   
									   
                                    </div>
                                </div>
                            </td>
							
							<td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" name="berakhir1" id="berakhir1" class="form-control" placeholder="Berakhir" required="">   
									   
                                    </div>
                                </div>
                            </td>
							<td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" name="tempat" id="tempat" class="form-control" placeholder="Tempat" required="">
									   
                                    </div>
                                </div>
                            </td>
                        </tr>
						  <tr style="vertical-align:middle;">
                           <td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" name="perusahaan" id="perusahaan" class="form-control" placeholder="Nama Perusahaan" required="">
									   
                                    </div>
                                </div>
                            </td>
							<td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" name="divisi1" id="divisi1" class="form-control" placeholder="Divisi" required="">									   
                                    </div>
                                </div>
                            </td>
						   <td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                <div class="form-group">
                                  <input type="text" name="posisi1" id="posisi1" class="form-control" placeholder="Poisi" required="">      
                                </div>
                            </td>
								
							<td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                <div class="form-group">
                                    <div class="form-line">
                                       <input type="text" name="mulai1" id="mulai1" class="form-control" placeholder="Mulai" required="">   
									   
                                    </div>
                                </div>
                            </td>
							
							<td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" name="berakhir1" id="berakhir1" class="form-control" placeholder="Berakhir" required="">   
									   
                                    </div>
                                </div>
                            </td>
							<td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" name="tempat" id="tempat" class="form-control" placeholder="Tempat" required="">
									   
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </table>
					
					
					<table class="table table-borderless">
                        <tr style="vertical-align:middle;">
                            <td colspan="3" align="left" class="form-control-label" style="background-color:lightblue;"><label>PEKERJAAN SAAT INI</label>&nbsp;
                             </td>

                        </tr>

                        <tr style="vertical-align:middle;">
                            <td width="30%" align="right" class="form-control-label"><label>Jenjang</label> </td>
                            <td width="2%" class="form-control-label"><label> :</label></td>
                            <td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input name="posisi" id="posisi"  class="form-control" placeholder="Posisi" required="">                                          
                                    </div>
                                </div>
                            </td>
                        </tr>
						
						 <tr style="vertical-align:middle;">
                            <td width="30%" align="right" class="form-control-label"><label>Uraian Pekerjaan</label> </td>
                            <td width="2%" class="form-control-label"><label> :</label></td>
                            <td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" name="uraian" id="uraian" class="form-control" placeholder="Uraian Pekerjaan" required="">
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
                            <td colspan="3" align="left" class="form-control-label" style="background-color:lightblue;"><label>Biaya Sertifikasi di Tanggung Oleh :</label>&nbsp;<input type="checkbox" name="ck1" id="ck1" value="1">
                                    <label for="ck1">Sama dengan profile </label> </td>

                        </tr>

                        <tr style="vertical-align:middle;">
                            <td width="30%" align="right" class="form-control-label"><label>Nama Perusahaan / Pribadi</label> </td>
                            <td width="2%" class="form-control-label"><label> :</label></td>
                            <td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 biaya_nama_error"></span>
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
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 alamat_biaya_error"></span>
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
                                    <label for="tos1">Sama dengan profile </label> </td>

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
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 tos1_error"></span>
                                <span id="error_tos1" class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 error_tos1"></span>
								
                                <div class="form-group">
                                    <div class="form-line" style="display: inline;">
                                        <input type="checkbox" name="tos1" id="tos1" value="1">
                                        <label for="tos1">Setelah Laporan*) diterbitkan, kami <b>tidak akan</b> meminta diadakannya perubahan pada laporan mengenai tanda-tanda contoh maupun alamat peminta sertifikasi.</label><br>    <br>
                                    </div>
                                </div>
                            </td>
                        </tr>

                        <input type="hidden" name="bahasa2" id="bahasa2" class="form-control" value="1">
                        <input type="hidden" name="bahasa" id="bahasa" class="form-control" value="1">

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
                                    <input type="hidden" name="sisa" id="sisa" class="form-control" required>
                            </td>
                        </tr>

                        <tr style="vertical-align:middle;">
                            <td width="30%" align="right" class="form-control-label"><label>Pernyataan Pemohon</label> </td>
                            <td width="2%" class="form-control-label"><label> :</label></td>
                            <td>
                                <span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 tos2_error"></span>
                                <p id="error_tos2" style="color: orange; display: none; font-weight: bold;"></p>
                                <div class="form-group">
                                    <div class="form-line">
                                     <input type="checkbox" name="tos2" id="tos2" value="1">
                                       <label for="tos2">Kami telah mengisi data dengan benar, agar digunakan sebagaimana mestinya.</label><br>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </table>
                </div> 
			</div>
        </div>
		
    </div>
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
				
				
<script src="{{ asset('assets/jquery-1.9.1.js') }}"></script>
<script src="{{ asset('assets/1.10.3-jquery-ui.js') }}"></script>
<script src="{{ asset('assets/moment-with-locales.js') }}"></script>
<link href="{{url('assets/datetimepicker/jquery.datetimepicker.css')}}" rel="stylesheet" type="text/css" />
<script src="{{url('assets/datetimepicker/jquery.datetimepicker.js')}}"></script>
<script src="{{asset('assets/select2.min.js')}}" defer></script>

<script>
 $(document).ready(function () {
    function disableBack() {
        window.history.forward()
    }
    window.onload = disableBack();
    window.onpageshow = function(e) {
        if (e.persisted)
            disableBack();
    }
    
 $('#satker').select2();
 $('#jns_uji').select2();	 
 var sisa = $('input[name="sisa2"]:checked').val();
 $('#sisa').val(sisa);

 $('input:radio[name=sisa2]').change(function () {
   var sis = $('input[name="sisa2"]:checked').val();
   $('#sisa').val(sis);
 });
//merek_error
 //$('#sample').selectpicker();
 
var date_now = '<?php echo date('d/m/Y');?>';
$('#tgl_pengujian').val(date_now);

var date_now = '<?php echo date('d/m/Y');?>';
$('#tgl_pengujian').val(date_now);
$('#tgl_pengujian').datetimepicker({
	dayOfWeekStart : 1,
	changeYear: false,
	timepicker:false,
	scrollInput:false,
	format:'d-m-Y',
	lang:'en',
	minDate: date_now
});
	 
 var stepCount = $('#smartwizard-1').find('li > a').length
  var left = (100 / (stepCount * 2))
  $('#smartwizard-1').find('.wizard-progressbar').css( {left: left+'%', right: left+'%'} )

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
      $('<button class="btn btn-outline-secondary sw-btn-prev radius-l-1 mr-2px"><i class="fa fa-arrow-left mr-15"></i> Sebelumnya </button>'),

     $('<button class="btn btn-outline-primary sw-btn-hide radius-r-1">Selanjutnya <i class="fa fa-arrow-right mr-15"></i></button>')
     .on('click', function(){			  
		var email = $('#email').val();
		var jns_uji = $('#jns_uji').val();
		var satker = $('#satker').val();
		var merek_sample = $('#merek_sample').val();
		var keterangan = $('#keterangan').val();
		var type_bayar = $('#type_bayar').val();
		
		$('.email_error').text('');
		$('.jns_uji_error').text('');
		$('.keterangan_error').text('');
		$('.satker_err').text('');
		$('.jns_uji_error').text('');
		$('.merek_error').text('');
	
    	if(email <= 0 || email == '') {
			$('.email_error').text('Email harus diisi');
			return false;
		}
		
	   if(merek_sample == '') {
			$('.merek_error').text('harus diisi');
			return false;
		}
		if(keterangan == '') {
			$('.keterangan_error').text('harus diisi');
		return false;}
		 if (satker <= 0)
		  {
			$('.satker_err').text('satker harus diisi');
			return false;
		  }

          
        if (type_bayar == null) {
            $('.type_bayar_error').text('harus diisi');
            return false;
        }
		if(!(validateEmail(email))){
			$('.email_error').text('Email tidak valid');
			return false;
		}
		if(jns_uji <= 0 || jns_uji == '') {
			$('.jns_uji_error').text('Jenis Pengujian harus dipilih');
			return false;
		}

		var PerubahanPadaPelaporanData = document.getElementById("tos1").checked;
		var PernyataanPemohon = document.getElementById("tos2").checked;

		if(PerubahanPadaPelaporanData == false){
			$("#error_tos1").text("Perubahan pada Laporan harus diceklis!");
			$("#error_tos1").show();
			return false;
		}else{
			$("#error_tos1").text("");
			$("#error_tos1").hide();
		}

		if(PernyataanPemohon == false){
			$("#error_tos2").text("Pernyataan Pemohon harus diceklis!");
			$("#error_tos2").show();
			return false;
		}else{
			$("#error_tos2").hide();
			$("#error_tos2").text("");
			$("#error_tos2").hide();
		}

		//alert(type_bayar);
		var dt = $('#frm_cat').serialize();
		//alert(dt);
		 var url = "{{ URL('Pelatihan/store') }}";
		 $('#frm_cat').attr('action', url);
		 $('#frm_cat').submit();	
	
          }),		  

          $('<button class="btn btn-green sw-btn-finish radius-r-1">Finish <i class="fa fa-check mr-15"></i></button>')
          .on('click', function(){
           alert('maju');
          }),
      ]
    }
  })
  .removeClass('d-none')// initially it is hidden, and we show it after it is properly rendered
  .on("showStep", function(e, anchorObject, stepNumber, stepDirection) {
    // move the progress bar by increasing its size (width)
    var progress = parseInt((stepNumber + 1) * 100 / stepCount)
    var halfStepWidth = parseInt(100 / stepCount) / 2
    progress -= halfStepWidth //because for example for the first step, we don't want progressbar to move all the way to next step

    $('#smartwizard-1').find('.wizard-progressbar').css('max-width', progress+'%')

    // hide/show card toolbar buttons
    // if we are not in the first step, previous button should be enabled, otherwise disabled
    if (stepNumber > 0) {
      $('#wizard-1-prev').removeAttr('disabled')  
    }
    else {
      $('#wizard-1-prev').attr('disabled', '')     
    }

    // if we are in the last step, next button should be hidden, and finish button shown instead
    if (stepNumber == stepCount - 1) {
      $('#wizard-1-next').addClass('d-none')
      $('#wizard-1-finish').removeClass('d-none')
    }
    else {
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
// hitung total tarif layanan
function simpan(){	

}	
function calculateTarif(){
	// var data = $('.selectpicker').selectpicker('val');
	var data = $('#layanan_l3').val();
	var total = 0;

	if (!data || !data.length) {
		total = 0;
	}
	else{
		data.forEach(function(item){
			dt = item.split('Þ');
			total += parseInt(dt[2]);
		});
	}
	$('#total').val(total);
}

$('.area').change(function(){
//	alert('demo');
	if ($(this).val() != '') {
		var select 		= $(this).attr('id');
		var value 		= $(this).val();
		var dependent 	= $(this).data('dependent');
		var _token 		= $('input[name="_token"]').val();

		$.ajax({
			url: "{{ route('area') }}",
			method: "POST",
			data : { select:select, value:value, dependent:dependent, _token:_token },
			success:function(result){
				$('#'+dependent).html(result);
			},
			error: function(XMLHttpRequest, textStatus, errorThrown){
				console.log(XMLHttpRequest);
			}
		});
	}
});
$('.layanan').change(function(){
	if($(this).val()!=''){
		var type		= $(this).attr('id_satker');
		var select 		= 'id_satker';
		var value 		= $(this).val();
		var kode 		= "06";
		var dependent 	= $(this).data('dependent');
		var _token		= $('input[name="_token"]').val();

		$.ajax({
			url : "{{ route('layanan_fetch2') }}",
			method: "POST",
			data: {select:select, value:value, kode:kode,type:type, dependent:dependent, _token:_token},
			success:function(response){
				$('#'+dependent).html(response);
			},
			error:function(XMLHttpRequest, textStatus, errorThrown){
				console.log(XMLHttpRequest);
			}
		});

	}
});


});

//hide kolom kontrak
$("#grup_kontrak").hide();
$(".jns_pembayaran").on("change",function(){
    console.log($(this).val());

    if($(this).val() == "02"){
        $("#kontrak").val("0");
        $("#grup_kontrak").show();
    }else if($(this).val() == "07"){
	    $("#kontrak").val("0");
        $("#grup_kontrak").show();
	}	
	else{
        $("#kontrak").val("0");
        $("#grup_kontrak").hide();
    }

});

</script>
@endsection


