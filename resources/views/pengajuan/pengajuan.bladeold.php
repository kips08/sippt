@extends('layouts/app')
@section('title','Pengajuan')
@section('judul_utama','Pengajuan')
@section('isi')
<style>
    table.table-putih {
        /* border:1px solid white; */
        padding: 7px;
    }
    table.table-putih > thead > tr > th{
        border:1px solid white;
        padding: 7px;
    }
    table.table-putih > tbody > tr > td{
        border:1px solid white;
        padding: 7px;
    }

    .select2-selection--single {
        height: 100% !important;
    }
    .select2-selection__rendered{
        word-wrap: break-word !important;
        text-overflow: inherit !important;
        white-space: normal !important;
    }
</style>

          <div class="page-content container container-plus">
            <div class="page-header border-0">
              <h1 class="page-title text-primary-d2 text-160">
                  Pengajuan Layanan
                  <small class="page-info text-secondary-d3">
                  <i class="fa fa-angle-double-right text-80"></i>
                  Pengujian
                </small>
              </h1>

              <div class="page-tools d-flex align-items-end btn-group">
                <button type="button" class="btn px-25 py-2 text-95 btn-text-purple btn-lighter-default btn-h-lighter-purple btn-a-lighter-purple border-b-2">
                  <i class="fa fa-save text-120"></i>
                </button>

                <button type="button" class="btn px-25 py-2 text-95 btn-text-success btn-lighter-default btn-h-lighter-success btn-a-lighter-success border-b-2">
                  <i class="fa fa-undo text-110"></i>
                </button>

                <div class="btn-group dropdown dd-backdrop dd-backdrop-none-md">
                  <button type="button" class="btn px-25 py-2 text-95 btn-text-info btn-lighter-default btn-h-lighter-info btn-a-lighter-info dropdown-toggle border-b-2" data-display="static" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-search text-110"></i>
                  </button>
                 
                </div>
              </div>
            </div>
            <div class="row mt-4">
              <div class="col-12">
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
                            Deskripsi Pengujian
                        </span>
                        </li>


                        <li>
                          <a href="#step-2">
                            <span class="step-title">
                                2.
                            </span>

                            <span class="step-title-done">
                                <i class="fa fa-check text-success"></i>
                            </span>
                          </a>

                          <span class="step-description">
                            Pemilihan sample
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
                            Pemilihan Parameter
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
                            Persetujuan Order
                        </span>
                        </li>
                      </ul>


                 <div class="px-2 py-2 mb-12">
                  <div id="step-1">
			      <form>
				  
				
				  <div class="col-sm-12">
				  <div class="card">
                  <div class="card-header">
                    <h4 class="card-title text-120">Informasi Pelanggan</h4>
                  </div>
				  <div class="card-body">
				  <div class="form-group row">
				  <div class="col-lg-6 mt-3 mt-lg-0"> 
                      <p class="text-dark"> Kode Pelanggan :  P 1101 03 0000189 </p>  
                   </div><!-- /.col 1 -->
				  <div class="col-lg-6 mt-3 mt-lg-0">              
                      <p class="text-dark"> 
                        No Telepon / HP (*)    : 081212 21212 63                    
                      </p>                               
                  </div><!-- /.col 1 -->
				  
				  <div class="col-lg-6 mt-3 mt-lg-0"> 
                      <p class="text-dark"> Nama Kontak (*) :  SARWO </p>  
                   </div><!-- /.col 1 -->
				  <div class="col-lg-6 mt-3 mt-lg-0">              
                      <p class="text-dark"> 
                        Email   : 081212 21212 63                    
                      </p>                               
                  </div><!-- /.col 1 -->
				  
				   <div class="col-lg-10 mt-3 mt-lg-0"> 
                      <p class="text-dark"> Alamat :  Jl. Sawo Matang </p>  
                   </div><!-- /.col 1 -->				  
				  </div><!-- /.card -->
				  </div><!-- /.card -->
				   </div><!-- /.card -->
                 </div><!-- /.col 1 --> 
                  <br>				 
				  <div class="col-sm-12">
				  <div class="card">
                  <div class="card-header">
                    <h4 class="card-title text-120">Informasi Pengujian</h4>
                  </div>
				  <div class="card-body">
				  
                  <div class="form-group row">
				   <div class="col-lg-6 mt-3 mt-lg-0">              
                      <label for="form-field-mask-1">
                        Tanggal                        
                      </label>                     
                     <div class="input-group input-group-fade">
                        <input type="text" class="form-control form-control-lg" id="form-field-mask-4" value="26-08-2021"/>                       
                      </div>                  
                  </div><!-- /.col 1 -->
				 
                  <div class="col-lg-6 mt-3 mt-lg-0">                  
                      <label for="form-field-mask-1">
                        Merk Contoh                        
                      </label>                    
                      <div class="input-group input-group-fade">
                        <input type="text" class="form-control form-control-lg" id="form-field-mask-4" />                       
                      </div>                
                 </div><!-- /.col -->
				 </div><!-- /.row -->
				 
				   <div class="form-group row">
				   <div class="col-lg-6 mt-3 mt-lg-0">              
                       <label for="form-field-mask-1">
                        Baristand Tempat Uji
                       </label>                     
                      <div class="input-group input-group-fade">
                        <input type="text" class="form-control form-control-lg" id="form-field-mask-4" />                       
                      </div>                  
                  </div><!-- /.col 1 -->
				 
                  <div class="col-lg-6 mt-3 mt-lg-0">                  
                      <label for="form-field-mask-1">
                        Acuan Peraturan                        
                      </label>                    
                      <div class="input-group input-group-fade">
                        <input type="text" class="form-control form-control-lg" id="form-field-mask-4" />                       
                      </div>                
                 </div><!-- /.col -->
				 </div><!-- /.row -->
				 
				 <div class="form-group row">
				   <div class="col-lg-6 mt-3 mt-lg-0">              
                      <label for="form-field-mask-1">
                        Jenis Pengajuan                       
                      </label>                     
                      <div class="input-group input-group-fade">
                       <select class="ace-select text-dark-m1 bgc-default-l5 bgc-h-warning-l3 brc-default-m3 brc-h-warning-m1" id="form-field-select-11">
                        <option value="">&nbsp;</option>
                        <option value='AL'>Alabama</option>
                        <option value='AK'>Alaska</option>
                        <option value='AZ'>Arizona</option>
                        <option value='AR'>Arkansas</option>
                        <option value='CA'>California</option>
                        <option value='CO'>Colorado</option>
                        <option value='CT'>Connecticut</option>
                        <option value='DE'>Delaware</option>     
                     
                        <option value='WY'>Wyoming</option>
                      </select>                   
                      </div>                  
                  </div><!-- /.col 1 -->
				 
                  <div class="col-lg-6 mt-3 mt-lg-0">                  
                      <label for="form-field-mask-1">
                        Keterangan Lainnya                        
                      </label>                    
                      <div class="input-group input-group-fade">
                         <div class="input-group input-group-fade">
                       <textarea class="form-control" id="id-textarea-autosize" placeholder="Autosize ...&#10;Automatic textarea height" style="overflow: hidden; overflow-wrap: break-word; resize: horizontal;"></textarea>                      
                      </div>                        
                      </div>                
                 </div><!-- /.col -->
				 </div><!-- /.row -->
				 
			<div class="form-group row">
				   <div class="col-lg-6 mt-3 mt-lg-0">              
                      <label for="form-field-mask-1">
                        Jenis Pembayaran
                    </label>                     
                    <div class="input-group date" id="id-timepicker">
                <select class="ace-select text-dark-m1 bgc-default-l5 bgc-h-warning-l3 brc-default-m3 brc-h-warning-m1" id="form-field-select-11">
                        <option value="">&nbsp;</option>
                        <option value='AL'>Alabama</option>
                        <option value='AK'>Alaska</option>
                        <option value='AZ'>Arizona</option>
                        <option value='AR'>Arkansas</option>
                        <option value='CA'>California</option>
                        <option value='CO'>Colorado</option>
                        <option value='CT'>Connecticut</option>
                        <option value='DE'>Delaware</option>     
                     
                        <option value='WY'>Wyoming</option>
                      </select>
                    </div>               
                  </div><!-- /.col 1 -->
				 
                  <div class="col-lg-6 mt-3 mt-lg-0">                  
                      <label for="form-field-mask-1">
                        Uraian mengenai penawaran yang dikehendaki                       
                      </label>                    
                      <div class="input-group input-group-fade">
                       <textarea class="form-control" id="id-textarea-autosize" placeholder="Autosize ...&#10;Automatic textarea height" style="overflow: hidden; overflow-wrap: break-word; resize: horizontal;"></textarea>                      
                      </div>                
                 </div><!-- /.col -->			 
				 </div><!-- /.row -->
				 
				 
						 
				 
				 </div><!-- /.col -->
				 </div><!-- /.row -->
				 </div><!-- /.col -->
			
				 
                           
             </form>				  
            </div>


                        <div id="step-2">
                          <div class="row">
                            <div class="col-12 col-xl-10 offset-xl-1">

                              <div role="alert" class="alert alert-lg bgc-success-l3 border-0 border-l-4 brc-success mt-4 mb-3 pr-3 py-3 d-flex">
                                <div class="flex-grow-1">
                                  <i class="fas fa-check mr-1 text-120 text-success-m1"></i>
                                  <strong class="text-success-d1">Well done!</strong>
                                  <span class="text-105 text-dark-tp2">You successfully read this important alert message.</span>
                                </div>

                                <button type="button" class="close align-self-start" data-dismiss="alert" aria-label="Close">
                                  <span aria-hidden="true"><i class="fa fa-times text-80"></i></span>
                                </button>
                              </div>


                              <div role="alert" class="alert alert-lg bgc-secondary-l4 text-dark-m3 border-0 border-l-4 brc-danger-m1 mb-3 pr-3 py-3 d-flex">
                                <div class="flex-grow-1">
                                  <i class="fas fa-times mr-1 text-danger"></i>
                                  <strong class="text-danger-m1">Oh snap!</strong>
                                  Change a few things up and try submitting again.
                                </div>

                                <button type="button" class="close text-danger align-self-start" data-dismiss="alert" aria-label="Close">
                                  <span aria-hidden="true"><i class="fa fa-times text-80"></i></span>
                                </button>
                              </div>


                              <div role="alert" class="alert alert-warning alert-lg mb-3 border-0 pr-3 py-3 d-flex">
                                <div class="flex-grow-1">
                                  <i class="fas fa-exclamation mr-2px text-orange-d2"></i>
                                  <strong class="text-orange-d3">Warning !</strong>
                                  Best check yo self, you're not looking too good.
                                </div>

                                <button type="button" class="close text-brown align-self-start" data-dismiss="alert" aria-label="Close">
                                  <span aria-hidden="true"><i class="fa fa-times text-80"></i></span>
                                </button>
                              </div>


                              <div role="alert" class="alert alert-lg bgc-blue-l4 border-0 border-t-3 brc-blue-m2 mb-3 radius-0 pr-3 py-3 d-flex">
                                <div class="flex-grow-1">
                                  <strong class="text-blue-d2">Heads up!</strong>
                                  This alert needs your attention, but it's not super important.
                                </div>

                                <button type="button" class="close align-self-start" data-dismiss="alert" aria-label="Close">
                                  <span aria-hidden="true"><i class="fa fa-times text-80"></i></span>
                                </button>
                              </div>

                            </div>
                          </div>
                        </div>


                        <div id="step-3" class="text-center">
                          <h3 class="font-light text-primary my-4">
                            Select Payment Method
                          </h3>

                          <form autocomplete="off" class="col-sm-9 col-lg-6 col-xl-5 mx-auto d-block btn-group btn-group-toggle" data-toggle="buttons">

                            <div role="button" class="d-block d-style border-l-3 py-3 mb-2 btn btn-outline-light btn-h-outline-purple btn-a-outline-purple btn-h-bgc-tp radius-1">
                              <input type="radio" name="payments" id="payments1" />
                              <div class="d-flex align-items-center">

                                <div class="w-6 pos-rel">
                                  <div class="v-active bgc-success-tp1 radius-round py-1 position-lc">
                                    <i class="fa fa-check text-white px-2"></i>
                                  </div>
                                  <div class="v-n-active px-2 position-lc">
                                    <i class="fa fa-circle text-secondary-l3 text-90"></i>
                                  </div>
                                </div>

                                <div class="text-600 text-purple-d1 text-left flex-grow-1">
                                  Visa/Mastercard
                                  <br />
                                  <span class="text-dark-l1 text-400">
                                            flexible
                                        </span>
                                </div>

                                <div class="mr-3">
                                  <i class="fab fa-cc-mastercard text-200 text-purple-d1"></i>
                                </div>

                              </div>
                            </div>



                            <div role="button" class="d-block d-style border-l-3 py-3 mb-2 btn btn-outline-light btn-h-outline-primary btn-a-outline-primary btn-h-bgc-tp radius-1">
                              <input type="radio" name="payments" id="payments2" />
                              <div class="d-flex align-items-center">

                                <div class="w-6 pos-rel">
                                  <div class="v-active bgc-success-tp1 radius-round py-1 position-lc">
                                    <i class="fa fa-check text-white px-2"></i>
                                  </div>
                                  <div class="v-n-active px-2 position-lc">
                                    <i class="fa fa-circle text-secondary-l3 text-90"></i>
                                  </div>
                                </div>

                                <div class="text-600 text-blue-d1 text-left flex-grow-1">
                                  Paypal
                                  <br />
                                  <span class="text-dark-l1 text-400">
                                            fast &amp; easy
                                        </span>
                                </div>

                                <div class="mr-3">
                                  <i class="fab fa-cc-paypal text-200 text-blue-m1"></i>
                                </div>

                              </div>
                            </div>



                            <div role="button" class="d-block d-style border-l-3 py-3 mb-2 btn btn-outline-light btn-h-outline-warning btn-a-outline-warning btn-h-bgc-tp radius-1">
                              <input type="radio" name="payments" id="payments3" />
                              <div class="d-flex align-items-center">

                                <div class="w-6 pos-rel">
                                  <div class="v-active bgc-success-tp1 radius-round py-1 position-lc">
                                    <i class="fa fa-check text-white px-2"></i>
                                  </div>
                                  <div class="v-n-active px-2 position-lc">
                                    <i class="fa fa-circle text-secondary-l3 text-90"></i>
                                  </div>
                                </div>

                                <div class="text-600 text-orange-d2 text-left flex-grow-1">
                                  Bitcoin
                                  <br />
                                  <span class="text-dark-l1 text-400">
                                            state of the art
                                        </span>
                                </div>

                                <div class="mr-3">
                                  <i class="fab fa-bitcoin text-200 text-orange-d1"></i>
                                </div>

                              </div>
                            </div>

                          </form>
                        </div>


                        <div id="step-4" class="text-center">
                          <h3 class="text-400 text-success mt-4"> Congrats! </h3>
                          Your product is ready to ship! Click finish to continue!
                          <br />
                          <br />
                          <br />
                          <br />
                          <br />
                          <br />
                          <br />
                        </div>
                      </div>
                    </div><!-- /#smartwizard-1 -->

                  </div><!-- /.card-body -->
                </div><!-- .card -->

              </div>
            </div>
          </div>
		  



 <div class="box box-success">

<div class="box-body">
	@if(session('success'))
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

<center style="margin-bottom: 10px; margin-top: 10px;"><h4><b>PERMINTAAN PENAWARAN</b></h4></center>

<form name="frm_cat" id="frm_cat" method="post" class="form-horizontal" enctype="multipart/form-data" accept-charset="utf-8" autocomplete="off">
    {{ csrf_field() }}
    <div class="card" style="margin-left: 10px; margin-right: 10px;">
        {{-- <div class="card-header">
            <h5 style="display: none;"><b>Data Pelanggan</b></h5>
        </div> --}}
        <div class="card-body">
            <div class="row">
                <div class="col-lg-6 col-sm-12 col-md-6">

                    <table class="table table-bordered table-reponsive table-putih" style="width: 100%;">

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
                                {{-- <div class="form-group">
                                    <div class="form-line"> --}}
                                        <input type="hidden" name="kode_pelanggan" id="kode_pelanggan" class="form-control" value="{{ Session::get('_KDPEL') }}" disabled>
                                        {{ $pelanggan->kode_pelanggan }}
                                    {{-- </div>
                                </div> --}}
                            </td>
                        </tr>

                        <tr style="vertical-align:middle;">
                            <td width="30%" align="right" class="form-control-label"><label>Nama Kontak (*)</label> </td>
                            <td width="2%" class="form-control-label"><label> :</label></td>
                            <td>
                                {{-- <span class="label label-danger pull-right kontak_error"></span>
                                <div class="form-group">
                                    <div class="form-line"> --}}
                                        <input type="hidden" name="kontak" id="kontak" class="form-control" value="{{ $pelanggan->nama_pelanggan }}"  required="">
                                        {{ $pelanggan->nama_pelanggan }}
                                    {{-- </div>
                                </div> --}}
                            </td>
                        </tr>

                        <tr style="vertical-align:middle;">
                            <td width="30%" align="right" class="form-control-label"><label>Alamat Kontak (*)</label> </td>
                            <td width="2%" class="form-control-label"><label> :</label></td>
                            <td>
                                {{-- <span class="label label-danger pull-right al_kontak_error"></span>
                                <div class="form-group">
                                    <div class="form-line"> --}}
                                        {{ $pelanggan->alamat }}
                                        <input type="hidden" name="al_kontak" id="al_kontak" value="{{ $pelanggan->alamat }}" class="form-control" placeholder="Enter your address" required="">
                                    {{-- </div>
                                </div> --}}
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
                                        <input type="text" name="tgl_pengujian" id="tgl_pengujian" class="form-control" placeholder="Please choose a date ..." required>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr style="vertical-align: middle;">
                            <td width="30%" align="right" class="form-control-label"><label>Baristand Tempat Uji</label></td>
                            <td width="2%" class="form-control-label"><label>:</label></td>
                            <td>
                                <span class="label label-danger pull-right satker_err"></span>
                                <div class="form-group" >
                                    <div class="form-line" >
                                        <select name="satker" id="satker" class="form-control layanan select2" data-dependent="jns_uji" style="width: 100%;">
                                            <option value="0" selected>-Pilih Baristand-</option>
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
                                <span class="label label-danger pull-right jns_uji_error"></span>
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
                                <span class="label label-danger pull-right type_bayar_error"></span><br>
                                <div class="form-group">
                                    <div class="form-line">
                                        <select class="form-control jns_pembayaran" name="type_bayar" id="type">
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
                                <span class="label label-danger pull-right satker_err"></span>
                                <div class="form-group" >
                                    <div class="form-line" >
                                        {{-- <select name="kontrak" id="kontrak" class="form-control layanan" data-dependent="jns_uji" style="width: 100%;"> --}}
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
                            <span class="label label-danger pull-right merk_error"></span>
                            <td width="30%" align="right" class="form-control-label"><label>Merek Contoh</label> </td>
                            <td width="2%" class="form-control-label"><label> :</label></td>
                            <td>
                                <span class="label label-danger pull-right merek_error"></span>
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
                                <span class="label label-danger pull-right merek_error"></span>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" name="acuan" id="acuan" class="form-control" placeholder="Acuan Peraturan" required>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <input type="hidden" name="nama_barang" id="nama_barang" class="form-control" placeholder="Sample" required>


                        <tr style="vertical-align:middle;">
                            <span class="label label-danger pull-right keterangan_error"></span>
                            <td width="30%" align="right" class="form-control-label"><label>Keterangan Lainnya</label> </td>
                            <td width="2%" class="form-control-label"><label> :</label></td>
                            <td>
                                <span class="label label-danger pull-right keterangan_error"></span>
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
                                <span class="label label-danger pull-right uraian_error"></span>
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
        {{-- <div class="card-header">

        </div> --}}
        <div class="card-body">
            <div class="row">
                <div class="col-lg-6 col-sm-12">
                    <table class="table table-borderless">
                        <tr style="vertical-align:middle;">
                            <td colspan="3" align="left" class="form-control-label" style="background-color:lightblue;"><label>Biaya Pengujian di Tanggung Oleh :</label>&nbsp;<input type="checkbox" name="ck1" id="ck1" value="1">
                                    <label for="ck1">Sama dengan profile </label> </td>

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
                                    <label for="tos1">Sama dengan profile </label> </td>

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
        {{-- <div class="card-header">

        </div> --}}
        <div class="card-body">
            {{-- <label><b>Pernyataan Pemohon</b></label> --}}
            <div class="row">
                <div class="col-lg-12 col-sm-12">
                    <table class="table table-bordered">        
                        <tr style="vertical-align:middle;">
                            <td width="30%" align="right" class="form-control-label"><label>Perubahan pada Laporan</label> </td>
                            <td width="2%" class="form-control-label"><label> :</label></td>
                            <td>
                                <span class="label label-danger pull-right tos1_error"></span>
                                <p id="error_tos1" style="color: orange; display: none; font-weight: bold;"></p>
                                <div class="form-group">
                                    <div class="form-line" style="display: inline;">
                                       <input type="checkbox" name="tos1" id="tos1" value="1">
                                        <label for="tos1">Setelah Laporan*) diterbitkan, kami <b>tidak akan</b> meminta diadakannya perubahan pada laporan mengenai tanda-tanda contoh maupun alamat peminta uji.</label><br>    <br>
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
                        </tr>

                        <tr style="vertical-align:middle;">
                            <td width="30%" align="right" class="form-control-label"><label>Pernyataan Pemohon</label> </td>
                            <td width="2%" class="form-control-label"><label> :</label></td>
                            <td>
                                <span class="label label-danger pull-right tos2_error"></span>
                                <p id="error_tos2" style="color: orange; display: none; font-weight: bold;"></p>
                                <div class="form-group">
                                    <div class="form-line">
                                 <label for="tos2">Kami telah mengisi data dengan benar, agar digunakan sebagaimana mestinya.</label><br>
                                    </div>
                                </div>
                            </td>
                        </tr>

                    </table>
                </div>      </div>

        </div>
    </div>
    <div class="row">
        <div class="col">
        </div>
        <div class="col" align="center">
            <button type="button" class="btn btn-primary" id="btn_save">
                Proses Selanjutnya <i class="fa fa-arrow-right"></i>
            </button>
        </div>
    </div>
</form>

</div>
<div class="box-footer" style="height:30px;">
</div>
</div>
<script>
 $(document).ready(function () {
//	 $('#satker').select2();
//	 $('#jns_uji').select2();
 var sisa = $('input[name="sisa2"]:checked').val();
 $('#sisa').val(sisa);

 $('input:radio[name=sisa2]').change(function () {
   var sis = $('input[name="sisa2"]:checked').val();
   $('#sisa').val(sis);
 });
//merek_error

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


function validateEmail(email) {
    var re = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
    return re.test(email);
}

$('#btn_save2').click(function(){
alert('demo');
});

$('#btn_save').click(function(){
	var email = $('#email').val();
	var jns_uji = $('#jns_uji').val();
    var satker = $('#satker').val();
	var merek_sample = $('#merek_sample').val();
    var keterangan = $('#keterangan').val();
	//console.log($('#kode_pelanggan').val());
	//var type_bayar = $('input[name="type_bayar"]:checked').val();
	var type_bayar = $('#type_bayar').val();
	$('.email_error').text('');
	$('.jns_uji_error').text('');
	
	//alert(jns_uji);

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
		return false;
	}

	 if (satker <= 0)
	  {
    	$('.satker_err').text('satker harus diisi');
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
$( "#biaya_nama" ).autocomplete({
    source: function(request, response) {
     $.ajax({
            url: "{{url('autocomplete')}}",
            data: {
                    term : request.term
             },
            dataType: "json",
            success: function(data){
               var resp = $.map(data,function(obj){
               $('#alamat_biaya').val(obj.alamat);
                return obj.nama_pelanggan;
               });

               response(resp);
            }
        });
    },
    minLength: 1
 });

 $( "#laporan_nama" ).autocomplete({
    source: function(request, response) {
     $.ajax({
            url: "{{url('autocomplete')}}",
            data: {
                    term : request.term
             },
            dataType: "json",
            success: function(data){
               var resp = $.map(data,function(obj){
               $('#laporan_alamat').val(obj.alamat);
                return obj.nama_pelanggan;
               });

               response(resp);
            }
        });
    },
    minLength: 1
 });

$('.layanan').change(function(){
	if($(this).val()!=''){
		var type		= $(this).attr('id_satker');
		var select 		= 'id_satker';
		var value 		= $(this).val();
		var dependent 	= $(this).data('dependent');
		var _token		= $('input[name="_token"]').val();

		$.ajax({
			url : "{{ route('layanan_fetch2') }}",
			method: "POST",
			data: {select:select, value:value, type:type, dependent:dependent, _token:_token},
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
