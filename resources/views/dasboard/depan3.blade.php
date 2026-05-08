@extends('layouts.app')
@section('title','Dashboard Sertifikasi')
@section('judul_utama','Dashboard')
@section('judul_sub', 'Sertifikasi')
<link href="{{url('highcarts/code/css/highcharts.css')}}" rel="stylesheet" type="text/css" />
@section('isi')
<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Message</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="table-responsive">
        <table class="d-style w-100 table text-dark-m1 text-95 border-y-1 brc-black-tp11 collapsed dtr-table" id="upload-res">
            <thead>
              <tr>
                <th>No</th>
                <th>No Order</th>
                <th>Nama Pelanggan</th>
                <th>Jenis Pelanggan</th>
                <th>Tanggal Order</th>
                <th>Tanggal Selesai</th>
                <th>Tanggal Bayar</th>
                <th>Tanggal Pengesahan</th>
                <th>Negara</th>
                <th>Provinsi</th>
                <th>Kabupaten</th>
                <th>Keterangan</th>
                <th>Uraian</th>
                <th>Keterangan Lainnya</th>
                <th>Jenis Sertifikasi</th>
                <th>Jumlah</th>
                <th>Total Bayar</th>
                <th>Status</th>
              </tr>
            </thead>
        </table>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
<!-- Modal -->
<div class="modal fade" id="exampleModalgagal" tabindex="-1" role="dialog" aria-labelledby="exampleModalgagalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalgagalLabel">Message</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <p>Data Gagal Ditambahkan mohon cek kembali format file, format data dan sheet harus 1</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
<div class="card-body">
  <div class="row  pt-3">
	   <div class="col-md-6">
       <button id="upload" name="upload" class="btn btn-danger">Upload Data</button> 
	   <button id="upload" onclick="document.location='{{url('/template/Data_upload3.xlsx')}}'" class="btn btn-primary">Download Template</button>
	   <button id="api" name="api" class="btn btn-danger">Sinkronisasi API</button> 
	   <button id="btnJenisSertifikasi" class="btn btn-info" data-toggle="modal" data-target="#modalJenisSertifikasi"><i class="fa fa-list mr-1"></i>Jenis Sertifikasi</button>
	   
	   </div>
	</div>
  <div class="row pt-3">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header">
            <h5 class="card-title">
            Filter
            </h5>
          <div class="card-toolbar">
            <a href="#" data-action="toggle" class="card-toolbar-btn text-grey-d1">
              <i class="fa fa-chevron-up"></i>
            </a>
          </div>
        </div>
        <div class="card-body">
        <form method="get" id="form1" name="form1" action="{{ url('non-transaksi/sertifikasi') }}">
		<?php
		$akses = Session::get('_AKSES');
		?>
		  @if (Session::get('_LEVEL_NAME') == 'Admin') 
		    <div class="form-group row">
            <div class="col-md-2">
              <label for="based-on" class="mb-0">
                Satker
              </label>
            </div>
            <div class="col-md-6">
			
              <select class="ace-select text-dark-m1 bgc-default-l5 bgc-h-warning-l3 brc-default-m3 brc-h-warning-m1" id="idsatker" name="idsatker">
                <option value="All" <?php echo $idsatker=="All"?"selected":""?> >Semua Balai</option>
                @foreach ($satker as $s)
				<option value="{{ $s->id_satker }}" <?php echo $s->id_satker == $idsatker?"selected":""?> > {{$s->nama_satker}}</option>
                @endforeach
              </select>
            </div>
          </div>
		  @endif
          <div class="form-group row">
            <div class="col-md-2">
              <label for="based-on" class="mb-0">
                Berdasarkan
              </label>
            </div>
			
            <div class="col-md-6">
              <select class="ace-select text-dark-m1 bgc-default-l5 bgc-h-warning-l3 brc-default-m3 brc-h-warning-m1" id="based" name="based">
                <option value="order" <?php echo $based=="order"?"selected":""?> >Tanggal Order</option>
                <option value="selesai" <?php echo $based=="selesai"?"selected":""?> >Tanggal Selesai</option>
                <option value="bayar" <?php echo $based=="bayar"?"selected":""?> >Tanggal Bayar</option>
              </select>
            </div>
          </div>
          <div class="form-group row">
            <div class="col-md-2">
                <label for="tgl1" class="mb-0">
                  Tanggal
                </label>
            </div>
            <div class="col-md-6">
              <div class="input-group">
                <input class="form-control tgl datepicker" name="tgl1" id="tgl1" placeholder="Tgl Mulai"  type="text" value="{{$tgl1}}" > 
                <span class="input-group-text">s/d</span>
                <input class="form-control tgl datepicker" name="tgl2" id="tgl2" placeholder="Tgl Selesai"  type="text"  value="{{$tgl2}}" > 
              </div>
            </div>
          </div>
          <div class="form-group row">
            <div class="col-md-2">
                <label for="metode" class="mb-0">
                  Metode Laporan
                </label>
            </div>
            <div class="col-md-6">
              <div class="input-group">
                <select class="form-control" name="metode" id="metode">
                  <option <?php if($metode == "0"){echo 'selected';} ?> value="0">SEMUA</option>
                  <option <?php if($metode == "1"){echo 'selected';} ?> value="1">API</option>
                  <option <?php if($metode == "2"){echo 'selected';} ?> value="2">UPLOAD</option>
                  <option <?php if($metode == "3"){echo 'selected';} ?> value="3">Tidak Diketahui</option>
                </select>
              </div>
            </div>
          </div>
          <div class="form-group row">
            <div class="col-md-2">
                <label for="kode_uji" class="mb-0">
                  Jenis Pengajuan
                </label>
            </div>
            <div class="col-md-6">
              <div class="input-group">
                <select class="form-control" name="kode_uji" id="kode_uji">                  
                  <option <?php if($kode_uji == "ALL"){echo 'selected';} ?> value="ALL">ALL</option>
                  <option <?php if($kode_uji == "OLD"){echo 'selected';} ?> value="OLD">OLD</option>
                  <option <?php if($kode_uji == "PRODUK"){echo 'selected';} ?> value="PRODUK">Sertifikasi Produk</option>
                  <option <?php if($kode_uji == "SISTEM MANAJEMEN MUTU"){echo 'selected';} ?> value="SISTEM MANAJEMEN MUTU">Sertifikasi Sistem Manajemen Mutu</option>
                  <option <?php if($kode_uji == "INDUSTRI HIJAU"){echo 'selected';} ?> value="INDUSTRI HIJAU">Sertifikasi Industri Hijau</option>
                  <option <?php if($kode_uji == "PROFESI"){echo 'selected';} ?> value="PROFESI">Sertifikasi Profesi</option>
                  <option <?php if($kode_uji == "EKOLABEL"){echo 'selected';} ?> value="EKOLABEL">Sertifikasi Ekolabel</option>
                  <option <?php if($kode_uji == "SKEM"){echo 'selected';} ?> value="SKEM">Sertifikasi Sistem Kinerja Energi Minimum</option>
                  <option <?php if($kode_uji == "SISTEM HACCP"){echo 'selected';} ?> value="SISTEM HACCP">Sertifikasi Sistem HACCP</option>
                  <option <?php if($kode_uji == "SISTEM K3"){echo 'selected';} ?> value="SISTEM K3">Sertifikasi Sistem Manajemen Kesehatan dan Keselamatan Kerja</option>
                  <option <?php if($kode_uji == "SISTEM MANAJEMEN LINGKUNGAN"){echo 'selected';} ?> value="SISTEM MANAJEMEN LINGKUNGAN">Sertifikasi Sistem Manajemen Lingkungan</option>
                  <option <?php if($kode_uji == "SISTEM MANAJEMEN KEAMANAN PANGAN"){echo 'selected';} ?> value="SISTEM MANAJEMEN KEAMANAN PANGAN">Sertifikasi Sistem Manajemen Keamanan Pangan</option>
                  <option <?php if($kode_uji == "LAINNYA"){echo 'selected';} ?> value="LAINNYA">Sertifikasi Lainnya</option>
                </select>
              </div>
            </div>
          </div>
          <div class="form-group row">
            <div class="offset-md-2 col-md-10 text-nowrap">
              <button class="btn btn-outline-primary" type="button" id="btnFilter">
              <i class="fa fa-search mr-1"></i>
              Filter
            </button>

            <button class="btn btn-outline-secondary" type="button"  id="btnExcel">
              <i class="fa fa-file-excel mr-1"></i>
              Excel
            </button>
            <button class="btn btn-outline-secondary" type="button"  id="btnPdf">
              <i class="fa fa-file-pdf mr-1"></i>
              PDF
            </button>
            </div>
          </div>
          </form>
        </div>
      </div>
    </div>
  </div> 
  <br>
  <div class="row">
          <div class="col-lg-4 col-xs-6">
            <!-- small box -->
            <div class="small-box bg-red">
              <div class="inner">
                  <h3><label id="totalbox21">{{$order}}</label></h3>
                <!--<h3><a href="{{ route('DataPengajuan') }}" id="totalbox2"></a></h3>-->

                <p>JUMLAH ORDER </p>
              </div>
              <div class="icon">
                <i class="ion-android-people"></i>
              </div>
              <!-- <a href="#" class="small-box-footer">
                <i class="fa fa-arrow-circle-right"></i>
              </a> -->
            </div>
          </div>   
          
        
		      <div class="col-lg-4 col-xs-6">
            <!-- small box -->
            <div class="small-box bg-blue">
              <div class="inner">
                <h3><label id="totalbox11">{{$sample}}</label></h3>
                <!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox1"></a></h3>-->

                <p>JUMLAH SERTIFIKAT</p>
              </div>
              <div class="icon">
                <i class="ion ion-erlenmeyer-flask-bubbles"></i>
              </div>
              <!-- <a href="{{url('plg-detail/01')}}" class="small-box-footer">
                <i class="fa fa-arrow-circle-right"></i>
              </a> -->
            </div>
          </div>

		  
		  <div class="col-lg-4 col-xs-6">          
          <a href="#">
            <div id="container-speed" style="width: 350px; height: 170px; float: left"></div>
          </a>           
		   <input type="hidden" value="" name="plan" id="plan">
		    <input type="hidden" value="" name="pnbp" id="pnbp">        
         </div>
		 
		 
   </div>  
   <div class="row">
          <div class="col-lg-4 col-xs-6">
            <!-- small box -->
            <div class="small-box bg-green">
              <div class="inner">
			          <?php 
              // $pnbp = $pnbp/1000;
              $pnbp 	= 'Rp '.number_format($pnbp,0,',','.'); ?>
                <h3><label id="totalbox41">{{$pnbp}}</label><sup style="font-size: 20px"></sup></h3> 
            <!--<font color="white"><h3><a href="{{ route('DataPengajuan') }}" id="totalbox4"></a></h3></font>-->
                  
                <p>Nilai PNBP (Rp.)</p>
              </div>
              <div class="icon">
                <i class="ion ion-bag"></i>
              </div>
              <!-- <a href="#" class="small-box-footer">
                <i class="fa fa-arrow-circle-right"></i>
              </a> -->
            </div>
          </div>     
          
      
          <div class="col-lg-4 col-xs-6">
            <!-- small box -->
            <div class="small-box bg-blue">
              <div class="inner">
			      <h3><label id="totalbox11">{{$pelanggan}}</label></h3>
                 <!-- <h3><a href="{{ route('DataPengajuan') }}" id="totalbox1"></a></h3>-->
                <p>INDUSTRI : {{$pelanggan1}}  || NON INDUSTRI : {{$pelanggan2}} </p>
              </div>
              <div class="icon">
			  
                <i class="ion ion-android-people"></i>
              </div>
              <!-- <a href="#" class="small-box-footer">
                <i class="fa fa-arrow-circle-right"></i>
              </a> -->
            </div>
          </div>

		  <div class="col-lg-4 col-xs-6">
		   <table class="d-style w-100 table text-dark-m1 text-95 border-y-1 brc-black-tp11 collapsed dtr-table">
          <thead>
            <tr>              						
              <th style="text-align:left; width:40%">Target</th>
              <th style="text-align:left; width:40%">Actual/Pencapaian</th>
			  
			 </tr>
			 
			  <tbody class="pos-rel">
			   <?php
			    echo '<tr>'; 
                echo '<td style="text-align: left;">'. number_format($target, 0,",",".").'</td>';
                echo '<td style="text-align: left;">'. number_format($hasil, 0,",",".").'</td>'; 
				echo '<tr>';
				?>
			  </tbody>
			 </table>			  
		  </div>
  </div> 
	
  <div class="row pt-3">
    <div class="col-md-12">
      <div class="table-responsive">
        <form id="form-delete" action="{{ url('delete-data-api') }}" method="post">
          {{csrf_field()}}
        <table id="example88" class="d-style w-100 table text-dark-m1 text-95 border-y-1 brc-black-tp11 collapsed dtr-table">
          <thead>
            <tr>
              <th class="td-toggle-details border-0 bgc-white shadow-sm"></th>				
                        
              <th style="text-align:center; width:4%">No.</th>
              <th style="text-align:center; width:4%">Pilih</th>
              <th style="text-align:center; width:17%">Satker</th>
              <th style="text-align:center; width:10%">Nomor Order</th>
              <th style="text-align:center; width:10%">Nama Pelanggan/Jenis Pelanggan</th>
              <th style="text-align:center; width:10%">Negara</th>
              <th style="text-align:center; width:10%">Provinsi</th>
              <th style="text-align:center; width:10%">Kabupaten</th>
			        <th style="text-align:center; width:12%">Tanggal Order</th>
              <th style="text-align:center; width:12%">Tanggal Selesai</th>
              <th style="text-align:center; width:12%">Tanggal Bayar</th>
              <th style="text-align:center; width:12%">Tanggal Pengesahan</th>
              <th style="text-align:center; width:10%">Jenis Sertifikasi</th>      
              <th style="text-align:center; width:17%">Keterangan Sertifikasi</th>
              <th style="text-align:center; width:17%">Uraian Sertifikasi</th>
			        <th style="text-align:center; width:17%">Keterangan Lainya</th>  				
              <th style="text-align:center; width:10%">Total Bayar</th>
              <th style="text-align:center; width:7%">Jml Sertifikat</th>			  
              <th style="text-align:center; width:17%">Delete/Update On</th>
            </tr>
          </thead>
          <tbody class="pos-rel">
            <?php
            $i = 1;
            if (!empty($pengajuan)) {				
              foreach ($pengajuan as $n) {
                 if($n->st==1){
                  $st = "API: ".$n->name;	 
                  }elseif($n->st==2)
                  {
                    $st = "Upload : ".$n->name;	 
                  }else
                          {
                  $st = "NAN";		 
                  }				  
                if($n->jns_pengujian=="Pengujian"){
                  $jenisUji = "<div style='background-color:grey;color:white;padding: 2px;'> " . $n->jns_pengujian . "</div>";
                } else { 
                  $jenisUji = "<div style='background-color:yellow;color:black;padding: 2px;'> " . $n->jns_pengujian . "</div>";
                }
                echo '<tr>';
                echo '<td class="td-toggle-details pos-rel">
                              <div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
                            </td>';
                echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
                echo '<td align="center" style="vertical-align: middle;"><input type="checkbox" name="id_api[]" id="id_api" value="'.$n->id_pengajuan.'"></td>';
                echo '<td style="vertical-align: middle;">' . $n->nama_satker. '</td>';
                echo '<td style="vertical-align: middle;">'. $n->no_berita_acara . '</td>'; 
                echo '<td style="vertical-align: middle;">Nama : '. $n->nama_pelanggan . '<br> Jenis : '. $n->jenis_pelanggan . '</td>';
                echo '<td style="vertical-align: middle;">'. ($n->nama_negara ?? '') . '</td>';
                echo '<td style="vertical-align: middle;">'. $n->nama_provinsi . '</td>'; 
                echo '<td style="vertical-align: middle;">'. $n->nama_kabupaten . '</td>';          
                echo '<td style="vertical-align: middle;">'.date("d-m-Y", strtotime($n->tanggal)).'</td>';
                echo '<td style="vertical-align: middle;">'.date("d-m-Y", strtotime($n->tanggal_selesai)).'</td>';
                echo '<td style="vertical-align: middle;">'. ($n->tanggal_bayar ? date("d-m-Y", strtotime($n->tanggal_bayar)) : '').'</td>';
                echo '<td style="vertical-align: middle;">'. ($n->tanggal_pengesahan ? date("d-m-Y", strtotime($n->tanggal_pengesahan)) : '').'</td>';
                echo '<td style="vertical-align: middle;">' . $n->jenis_sertifikasi. '</td>';
                echo '<td style="vertical-align: middle;">'. $n->merek_sample . '</td>';
                echo '<td style="vertical-align: middle;">'.$n->uraian_pengujian . '</td>'; 
                echo '<td style="vertical-align: middle;">'.$n->ket_pengujian . '</td>'; 
				        echo '<td style="vertical-align: middle;">'. number_format($n->total_bayar, 0,",","."). '</td>';
                echo '<td style="vertical-align: middle;">'. $n->jml_sample . '</td>';				
                echo '<td style="vertical-align: middle;"><a href="#" onClick="DeleteRpt('. $n->id_pengajuan.')" class="btn btn-danger"><span class="fa fa-trash"></span></a> <br>Tgl : '.date("d-m-Y h:i:s", strtotime($n->tgl_upload_ext)).'<br>'.$st.'</td>';
                echo '</tr>';
              }
            }
            ?>
          </tbody>
        </table>
        <input type="hidden" name="rpt" id="rpt" value="rpt3">
        <button type="button" class="btn btn-primary" id="btn_cek_all">Ceklis All</button>
        <button type="button" class="btn btn-danger " data-toggle="modal" data-target="#deletemodal">
          Hapus
        </button>
        </form>
      </div>			
    </div>
  </div>
<!-- Modal -->
<div class="modal fade" id="deletemodal" tabindex="-1" role="dialog" aria-labelledby="deletemodalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="deletemodalLabel">Konfirmasi</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        Yakin Untuk Hapus Data?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary btn-submit">Delete</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Jenis Sertifikasi -->
<div class="modal fade" id="modalJenisSertifikasi" tabindex="-1" role="dialog" aria-labelledby="modalJenisSertifikasiLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header bg-info text-white">
        <h5 class="modal-title" id="modalJenisSertifikasiLabel"><i class="fa fa-list mr-2"></i>Daftar Jenis Sertifikasi</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <table class="table table-bordered table-striped">
          <thead class="thead-dark">
            <tr>
              <th style="width:5%; text-align:center;">No</th>
              <th style="text-align:center;">Nama Sertifikasi</th>
              <th style="text-align:center;">Kode</th>
            </tr>
          </thead>
          <tbody>
            <tr><td style="text-align:center;">1</td><td>Sertifikasi Produk</td><td><span class="badge badge-primary">PRODUK</span></td></tr>
            <tr><td style="text-align:center;">2</td><td>Sertifikasi Sistem Manajemen Mutu</td><td><span class="badge badge-primary">SISTEM MANAJEMEN MUTU</span></td></tr>
            <tr><td style="text-align:center;">3</td><td>Sertifikasi Industri Hijau</td><td><span class="badge badge-success">INDUSTRI HIJAU</span></td></tr>
            <tr><td style="text-align:center;">4</td><td>Sertifikasi Profesi</td><td><span class="badge badge-primary">PROFESI</span></td></tr>
            <tr><td style="text-align:center;">5</td><td>Sertifikasi Ekolabel</td><td><span class="badge badge-success">EKOLABEL</span></td></tr>
            <tr><td style="text-align:center;">6</td><td>Sertifikasi Sistem Kinerja Energi Minimum</td><td><span class="badge badge-warning">SKEM</span></td></tr>
            <tr><td style="text-align:center;">7</td><td>Sertifikasi Sistem HACCP</td><td><span class="badge badge-info">SISTEM HACCP</span></td></tr>
            <tr><td style="text-align:center;">8</td><td>Sertifikasi Sistem Manajemen Kesehatan dan Keselamatan Kerja</td><td><span class="badge badge-danger">SISTEM K3</span></td></tr>
            <tr><td style="text-align:center;">9</td><td>Sertifikasi Sistem Manajemen Lingkungan</td><td><span class="badge badge-success">SISTEM MANAJEMEN LINGKUNGAN</span></td></tr>
            <tr><td style="text-align:center;">10</td><td>Sertifikasi Sistem Manajemen Keamanan Pangan</td><td><span class="badge badge-info">SISTEM MANAJEMEN KEAMANAN PANGAN</span></td></tr>
            <tr><td style="text-align:center;">11</td><td>Sertifikasi Lainnya</td><td><span class="badge badge-secondary">LAINNYA</span></td></tr>
          </tbody>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

	 <div class="modal fade modal-lg" id="api2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel2" aria-hidden="true">
              <div class="modal-dialog modal-dialog-scrollable" role="document">
                <div class="modal-content custom2">
                  <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel2">
                      API Sinkronisasi
                    </h5>

                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>

                  <div class="modal-body">
                  <div class="mt-3 alert text-white bgc-purple-d3 radius-0 border-0 text-105 py-3 pos-rel shadow">
                  <div class="position-tl h-100 w-100 bgc-green-tp1 opacity-5 border-none border-l-4 brc-black-tp5"></div>
                  <div class="pos-rel">
                    <i class="fa fa-check text-140 mr-2 text-yellow-l4 align-sub"></i>
                    Untuk GET gunakan api berikut :<br>	
                    TRIAL :<br>					
					https://newtesting-bskji.kemenperin.go.id/api/sertifikasi/{{$kode}}<br>	
					PRODUCTION :<br>	
					https://sippt-bskji.kemenperin.go.id/api/sertifikasi/{{$kode}}<br>	
                  </div>
                    </div>
		             <div role="alert" class="alert alert-warning bgc-warning-l4 brc-warning-m3 border-2 d-flex align-items-center">
                      <i class="fas fa-exclamation-circle mr-3 fa-2x text-orange"></i>
                      <div class="text-dark-tp2">
                   	    POST TRIAL :<br>https://newtesting-bskji.kemenperin.go.id/api/sertifikasi/insert/{{$kode}}<br>
						POST PRODUCTION :<br>						https://sippt-bskji.kemenperin.go.id/api/sertifikasi/insert/{{$kode}}<br>
                      </div>

                      <button type="button" class="close align-self-start ml-auto text-danger-d2 text-150" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>	
                  </div>

                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                      Close
                    </button>                 
                  </div>
                </div>
              </div>
            </div>	
<div class="modal fade" id="upload2" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Upload Data Sertifkasi</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="col-md-12">
					  <form method="post" id="upload_form05" enctype="multipart/form-data">					  
						<div class="alert alert-danger print-error-msg" style="display:none">
						  <ul></ul>
						</div>

						 <input type="hidden" name="_token" value="{{ csrf_token() }}">
						 @if ($errors->any())
								<div class="alert alert-danger">
									<ul>
										@foreach ($errors->all() as $error)
											<li>{{ $error }}</li>
										@endforeach
									</ul>
								</div>
							@endif
						  <div class="form-group">						 
						  <input type="hidden" name="id_pengajuan" value ="{{@$id_pengajuan}}" class="form-control">
						  <input type="hidden" name="kode_uji" value ="05" class="form-control">
						  <label>Upload File: (Max : 2 mb) (*Format File : .xls)</label>
						  <input type="file" name="gambar" id="gambar" class="form-control" accept=".xls, .xlsx">
						  
						</div>

						<div class="form-group">
						  <button class="btn btn-success upload-image" type="submit">Upload</button>
						</div>
                      </form>
					  </div>
      </div>      
    </div>
  </div>
</div>	
</div>
<link href="{{url('assets/datetimepicker/jquery.datetimepicker.css')}}" rel="stylesheet" type="text/css" />
<script src="{{url('assets/datetimepicker/jquery.datetimepicker.js')}}"></script>
<script src="{{ asset('assets/highcharts.js') }}"></script>
<script src="{{ asset('assets/highcharts-more.js') }}"></script>
<script src="{{ asset('assets/solid-gauge.js') }}"></script>
<script src="{{ asset('assets/drilldown.js') }}"></script>
<link href="{{ asset('assets/1.12.1-jquery-ui.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('assets/3.2.1-font-awesome.css') }}" rel="stylesheet" type="text/css" />
<script type="text/javascript">
	$(document).ready(function(){  
	 // alert('dev');
	  reloadGauge(); 
	 $('.tgl').datetimepicker({
		dayOfWeekStart : 1,
		changeYear: false,
		timepicker:false,
		scrollInput:false,
		format:'d-m-Y',
		lang:'en',
		maxDate: new Date()
	  });	  
	});
	function reloadGauge(){
	  // var url = "{{ url('dashboard/sum-plan-vs-actual') }}";       
	  //  $.ajax({      
		//   url: url,
		//   type:'GET',
		//   error:function(XMLHttpRequest){
		// 	  console.log(XMLHttpRequest);
		//   },
		//   success:function(response){
		// 	// debugger;
		//    var plan = response.plan/1000000;
		//    var actual = response.actual/1000000;
		//    getgaug(2022,plan,actual);
		//   }
	  // });
    var plan = <?php echo $target ? : 0; ?>;
    var actual = <?php echo $hasil ? $hasil : 0; ?>;
    var tahun = <?php echo date('Y', strtotime($tgl1)); ?>;
    getgaug(tahun,plan,actual);
	 }
 
  function getgaug(tahun, plan, pnbp){
            var chartype = {
                type: 'solidgauge'
            }
            var chartitle = null
            var chartpane = {
                center: ['50%', '85%'],
                size: '140%',
                startAngle: -90,
                endAngle: 90,
                background: {
                    backgroundColor: (Highcharts.theme && Highcharts.theme.background2) || '#EEE',
                    innerRadius: '60%',
                    outerRadius: '100%',
                    shape: 'arc'
                }
            }
            var chartooltip = {
                enabled: false
            }
            var chartyaxis = {
                stops: [
                    [0.1, '#55BF3B'], // green
                    [0.5, '#DDDF0D'], // yellow
                    [0.9, '#DF5353'] // red
                ],
                lineWidth: 0,
                minorTickInterval: null,
                tickPixelInterval: 400,
                tickWidth: 0,
                title: {
                    y: -70
                },
                labels: {
                    y: 16
                }
            }
            var chartplotoptions = {
                solidgauge: {
                    dataLabels: {
                        y: 5,
                        borderWidth: 0,
                        useHTML: true
                    }
                }
            }
            var gaugeOptions = {
                chart:chartype,
                title: chartitle,
                pane: chartpane,
                tooltip:chartooltip,
                yAxis: chartyaxis,
                plotOptions: chartplotoptions
            };	
			
            // The speed gauge
			//var plan = 100; //parseFloat($('#plan').val());
			//var pnbp = 50;// parseFloat($('#pnbp').val());
			console.log(pnbp);
            $('#container-speed').highcharts(Highcharts.merge(gaugeOptions, {

                yAxis: {
                    min: 0,
                    max: plan,
                    title: {
                        text: 'Target Vs Actual'
                    }
                },
                credits: {
                    enabled: false
                },
                series: [{
                    name: 'Target',
                    data: [pnbp],
                    dataLabels: {
                        format: '<div style="text-align:center"><span style="font-size:25px;color:' +
                            ((Highcharts.theme && Highcharts.theme.contrastTextColor) || 'black') + '">{y}</span><br/>' +
                               '<span style="font-size:12px;color:silver">(Rp.)</span></div>'
                    },
                    tooltip: {
                        valueSuffix: ' (Rp.)'
                    }
                }]
            }));
			
			
			var chartitle = {
                text: 'Sumber Pendapatan PNPB'
            }
            $('#pnpb').highcharts({
                title: chartitle
                // series: treeseries
            });		
	
	}

	function DeleteRpt(id){
		
		$.ajax({
            url: "{{url('destroy-rpt-kalibrasi')}}/" + id,
            type: "GET",
            dataType: 'json',
            success: function(data) {
                //console.log(data);
                //read();
				window.location.reload();
                swal("success", "data berhasil di delete", "success");


            },
            error: function(data) {
                console.log('Error:', data);
                swal("error", "error delete data.er:" + data, "error");
            }
        });   
	}
	$('#api').click(function(){
		$('#api2').modal({
			backdrop: 'static',
			keyboard: false
		});
	  $('#api2').modal('show');	

	});

	$("#success-alert").hide();
	$("input").attr("autocomplete", "off");
	$(function() {
		$('#example88').dataTable({
			responsive: true
		});
	});
    getJml1();
    getJml2();
    getJml3();
  $('#exampleModal').on('hidden.bs.modal', function () {
    window.location.reload();
  });
  $('#exampleModalgagal').on('hidden.bs.modal', function () {
    window.location.reload();
  });
	$('#upload').click(function(){
		$('#upload2').modal({
			backdrop: 'static',
			keyboard: false
		});
		$('#upload2').modal('show');	
	  $('#upload_form05').on('submit', function(event){
	   event.preventDefault();		 
	  var id_pengajuan = "{{@$id_pengajuan}}";
	  var lk = "{{ URL('non-transaksi/sertifikasi') }}";
	  var kode_uji = "05";
	  var dt = $("#upload_form05").serialize();
	  var formData = new FormData();
    
		$(".upload-image").attr("disabled", true);
		$(".upload-image").text("Proses....");
	  formData.append('id_pengajuan',id_pengajuan);
	  formData.append('kode_uji',kode_uji);
	  formData.append('gambar', document.querySelector('#gambar').files[0]);
	  $.ajax({
	   url:"{{route('Upload.store7')}}",
	   method:"POST",
	   data:new FormData(this),
	   dataType:'JSON',
	   contentType: false,
	   cache: false,
	   processData: false,
	   success:function(data)
	   {
	    // window.location = lk;
		  $(".upload-image").attr("disabled", false);
		  $(".upload-image").text("Upload");
	    $('#upload2').modal('hide');
      if(data.status == 200){
        $('#exampleModal').modal('show');
        var jum = data.pesan.length;
        var kode_uji = data.kode_uji;

        var html = "<tbody>";
        var satu = 0;
        for (let i = 0; i < jum; i++) {
          satu++;
            html += "<tr>"; 
            html += "<td>"+satu+"</td>";
            html += "<td>"+data.pesan[i]["No order"] ?? '' +"</td>";
            html += "<td>"+data.pesan[i]["NAMA PELANGGAN"] ?? '' +"</td>";
            html += "<td>"+data.pesan[i]["JENIS PELANGGAN"] ?? '' +"</td>";
            html += "<td>"+data.pesan[i]["tgl_order"] ?? '' +"</td>";
            html += "<td>"+data.pesan[i]["tgl_selesai"] ?? '' +"</td>";
            html += "<td>"+data.pesan[i]["tgl_bayar"] ?? '' +"</td>";
            html += "<td>"+data.pesan[i]["tgl_pengesahan"] ?? '' +"</td>";
            html += "<td>"+(data.pesan[i]["NEGARA"] ?? '')+"</td>";
            html += "<td>"+data.pesan[i]["PROVINSI"] ?? ''+"</td>";
            html += "<td>"+data.pesan[i]["KABKOT"] ?? ''+"</td>";
            html += "<td>"+data.pesan[i]["KETERANGAN SERTIFIKASI"] ?? '' +"</td>";
            html += "<td>"+data.pesan[i]["URAIAN  SERTIFIKASI"] ?? '' +"</td>";
            html += "<td>"+data.pesan[i]["KETERANGAN  LAINYA"] ?? '' +"</td>";
            html += "<td>"+data.pesan[i]["JENIS SERTIFIKASI"] ?? '' +"</td>";
            html += "<td>"+data.pesan[i]["JUMLAH  SERTIFIKAT"] ?? '' +"</td>";
            html += "<td>"+data.pesan[i]["TOTAL BAYAR"] ?? '' +"</td>";
            html += "<td>"+data.pesan[i]["data"] ?? '' +"</td>";
            html += "</tr>";
        }
        html += "<tbody>";

        $('#upload-res').append(html);
      }else{
        $('#exampleModalgagal').modal('show');
      }
	   }
	  })
	 });
	});

  $('#btnFilter').click(function(){
		document.form1.target = "_self";
		if ($('#export').length) { $('#export').remove(); }
		document.form1.submit();
	});

	$('#btnExcel').click(function(){
		if ($('#export').length) { $('#export').remove(); }
		$('#form1').append('<input type="hidden" id="export" name="export" value="xls" />');
		document.form1.target = "_blank";
		document.form1.submit();
	});
	$('#btnPdf').click(function(){
		if ($('#export').length) { $('#export').remove(); }
		$('#form1').append('<input type="hidden" id="export" name="export" value="pdf" />');
		document.form1.target = "_blank";
		document.form1.submit();
	});
	
 function getJml1(){
    var url = "{{ route('data_request4') }}"; 

    $.ajax({
        data: {dataRequest:'plg',kode:'05', _token: "{{ csrf_token() }}",},
        url: url,
        type:'POST',
        // dataType:'json',
        error:function(XMLHttpRequest){
            console.log(XMLHttpRequest);
        },
        success:function(response){
            $("#totalbox1").text(response);
        }
    });
}
function getJml2(){
    var url = "{{ route('data_request3') }}";       

    $.ajax({
        data: {dataRequest:'plg',kode:'05', _token: "{{ csrf_token() }}",},
        url: url,
        type:'POST',
        // dataType:'json',
        error:function(XMLHttpRequest){
            console.log(XMLHttpRequest);
        },
        success:function(response){           
            $("#totalbox2").text(response);
			//$("#tahun").text(tahun);
        }
    });
}

//box 4 (waiting)
function getJml3(){
    var url = "{{ route('data_request3') }}";       

    $.ajax({
        data: {dataRequest:'pnpb',kode:'05', _token: "{{ csrf_token() }}",},
        url: url,
        type:'POST',
        // dataType:'json',
        error:function(XMLHttpRequest){
            console.log(XMLHttpRequest);
        },
        success:function(response){   
            //error_log('sarwo');
            // debugger;
            console.log(response);			
          	var pnbp = parseFloat(response)/1000000;
			var rp = new Intl.NumberFormat('id-ID', {
    maximumFractionDigits: 0
}).format(parseInt(pnbp || 0));
			$('#pnbp').val(pnbp);	
      if(rp==''){
        rp="0";
      }
			$("#totalbox4").text(rp);	
            //error_log			
        }
    });
}


$('.btn-submit').click(function(){
      document.getElementById('form-delete').submit();
  });

$('#btn_cek_all').click(function(){
  if($('input:checkbox').is(':checked')){
    $('input:checkbox').attr('checked', false);   
  }else{
    $('input:checkbox').attr('checked', true);   
  }
});
</script>

 
@endsection