@extends('layouts/app')
@section('title','Pengajuan')
@section('judul_utama','Pengajuan')

@section('isi')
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


<table  class="table table-bordered table-reponsive">
	<form name="frm_cat" id="frm_cat" method="post" class="form-horizontal" enctype="multipart/form-data" accept-charset="utf-8" autocomplete="off">
  		<tr class="header_kolom">
			{{ csrf_field() }}
			<th style="vertical-align: middle; text-align:center"> PERMINTAAN PELATIHAN / PELATIHAN  </th>
		</tr>
		<tr>
			
			<td> 
			<table class="table table-responsive">
			
			<tr style="vertical-align: middle;">
				<td width="15%" align="right" class="form-control-label"><label>No Berita Acara</label></td>	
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
				<td width="15%" align="right" class="form-control-label"><label>Kode Pelanggan</label></td>	
				<td width="2%" class="form-control-label"><label>:</label></td>
				<td>
					<div class="form-group">
						<div class="form-line">
							<input type="text" name="kode_pelanggan" id="kode_pelanggan" class="form-control" value="{{ Session::get('_KDPEL') }}" disabled>
						</div>
					</div>
				</td>
			</tr>

			<tr style="vertical-align:middle;">
			<td width="15%" align="right" class="form-control-label"><label>Nama Kontak (*)</label> </td>
			<td width="2%" class="form-control-label"><label> :</label></td>
			<td>
            
			<span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 kontak_error"></span>
			<div class="form-group">
                <div class="form-line">
                    <input type="text" name="kontak" id="kontak" class="form-control" value="{{ $pelanggan->nama_pelanggan }}"  required="">
                </div>
            </div>
			</td>
           
			</tr>
        
			<tr style="vertical-align:middle;">
			<td width="15%" align="right" class="form-control-label"><label>Alamat Kontak (*)</label> </td>
			<td width="2%" class="form-control-label"><label> :</label></td>
			<td>
            
			<span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 al_kontak_error"></span>
			<div class="form-group">
                <div class="form-line">
                    <input type="text" name="al_kontak" id="al_kontak" value="{{ $pelanggan->alamat }}" class="form-control" placeholder="Enter your address" required="">
                </div>
            </div>
			</td>            
			</tr>
			
			<tr style="vertical-align:middle;">
			<td width="15%" align="right" class="form-control-label"><label>No Telepon / HP (*)</label> </td>
			<td width="2%" class="form-control-label"><label> :</label></td>
			<td>
            
			<span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 tel_kontak_error"></span>
			<div class="form-group">
                <div class="form-line">
                    <input type="text" name="tel_kontak" id="tel_kontak" class="form-control" value="{{ $pelanggan->hp }}"  required="">
                </div>
            </div>
			</td>            
			</tr>
			
			<tr style="vertical-align:middle;">
			<td width="15%" align="right" class="form-control-label"><label>Email (*)</label> </td>
			<td width="2%" class="form-control-label"><label> :</label></td>
			<td>
            
			<span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 email_error"></span>
			<div class="form-group">
                <div class="form-line">
                    <input type="text" name="email" id="email" class="form-control" value="{{ $pelanggan->emails }}" required="">
                </div>
            </div>
			</td>            
			</tr>		
	
			@if($type == 'perusahaan' )
			<tr style="vertical-align:middle;">
			<td width="15%" align="right" class="form-control-label"><label>Nama Perusahaan</label> </td>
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
			<td width="15%" align="right" class="form-control-label"><label>Nama Kontak Person</label> </td>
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
			<td width="15%" align="right" class="form-control-label"><label>No Kontak Person </label> </td>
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
			@endif
			</table>
			</td>

		</tr>
		<tr class="header_kolom">
			
			<th style="vertical-align: middle; text-align:center">PELATIHAN / PELATIHAN  </th>
		</tr>
		<tr>
			
			<td> 
			<table class="table table-responsive">
			
			<tr style="vertical-align:middle;">
			<td width="15%" align="right" class="form-control-label"><label>Tanggal</label> </td>
			<td width="2%" class="form-control-label"><label> :</label></td>
			<td>
            
			<span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 tgl_pengujian_error"></span>
			<div class="form-group">
                <div class="form-line">
                    <input type="text" name="tgl_pengujian" id="tgl_pengujian" class="form-control" placeholder="Please choose a date ..." required>
                </div>
            </div>
			</td>
           
			</tr>
			<tr style="vertical-align: middle;">
				<td width="15%" align="right" class="form-control-label"><label>Baristand Tempat Uji</label></td>
				<td width="2%" class="form-control-label"><label>:</label></td>
				<td>
					<span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 satker_err"></span>
					<div class="form-group">
						<div class="form-line">
							<select name="satker" id="satker" class="form-control layanan" data-dependent="jns_uji">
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
			<td width="15%" align="right" class="form-control-label"><label>Jenis Pengujian</label> </td>
			<td width="2%" class="form-control-label"><label> :</label></td>
			<td>
            
			<span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 jns_uji_error"></span>
			<div class="form-group">
                <div class="form-line">
                    <select name="jns_uji" id="jns_uji" class="form-control dynamic">
					<option value="" disabled selected>Pilih Jenis Pengujian</option>
					</select>
                </div>
            </div>
			</td>
           
			</tr>
	
           	<tr style="vertical-align:middle;">
			<td width="15%" align="right" class="form-control-label"><label>Jenis Pembayaran</label> </td>
			<td width="2%" class="form-control-label"><label> :</label></td>
			<td>		
			<span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 type_bayar_error"></span><br>
			<div class="radioStyle clearfix selected bayare">
			 <div class="radio-inline">
                <label>
                <input type="radio" name="type_bayar" id = "regular" value="regular" checked="checked">
                	Regular
                </label>	
              </div>
               <div class="radio-inline">
                <label>
                 <input type="radio" name="type_bayar" id="kontrak" value="kontrak">
                	Kontrak
                </label>	
                </div>
				
				<div class="radio-inline">
                <label>
                 <input type="radio" name="type_bayar" id="penelitian" value="penelitian">
                	Penelitian
                </label>	
                </div>
				
				<div class="radio-inline">
                <label>
                 <input type="radio" name="type_bayar" id="ujibanding" value="ujibanding">
                	Uji Banding
					</label>	
                </div>
				</div>
				 <input type="hidden" name="typebayar" id="typebayar" class="form-control" required>
			</td>            
			</tr>
			
			
			<tr style="vertical-align:middle;">
			<span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 merk_error"></span>
			<td width="15%" align="right" class="form-control-label"><label>Pilih Jenis Pelanggan</label> </td>
			<td width="2%" class="form-control-label"><label> :</label></td>
			<td>
            
			<span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 type"></span>
			<div class="form-group">
                <div class="form-line">
                    <select class="form-control" name="type" id="type">
		              	<option value="" disabled selected>--Pilih Jenis Pelanggan--</option>
		                  	@if(!empty($type))
		                  		@foreach($type as $s)
		                  			<option value="{{$s->kode_jp}}">{{$s->kode_jp}} - {{$s->nama_jp}}</option>
		                  		@endforeach
		                  	@endif
		            </select>
                </div>
            </div>
			</td>            
			</tr>	
			
			<tr style="vertical-align:middle;">
			<span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 merk_error"></span>
			<td width="15%" align="right" class="form-control-label"><label>Merek Contoh</label> </td>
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
			
			
			<input type="hidden" name="qty" id="qty" class="form-control" placeholder="Quantity" required="">
			<input type="hidden" name="nama_barang" id="nama_barang" class="form-control" placeholder="Sample" required>
			
			
			<tr style="vertical-align:middle;">
			<span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 keterangan_error"></span>
			<td width="15%" align="right" class="form-control-label"><label>Keterangan Lainnya</label> </td>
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
			<td width="15%" align="right" class="form-control-label"><label>Uraian mengenai pengujian / kalibrasi yang dikehendaki</label> </td>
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
			
			<tr style="vertical-align:middle;">
			<td width="15%" align="right" class="form-control-label" style="background-color:lightblue;"><label>Biaya pengujian / kalibrasi ditanggung oleh</label> </td>
			<td width="2%" class="form-control-label"></td>
			<td>
            
			
			</td>            
			</tr>
			
			<tr style="vertical-align:middle;">
			<td width="15%" align="right" class="form-control-label"><label>Nama Perusahaan / Pribadi</label> </td>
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
			<td width="15%" align="right" class="form-control-label"><label>Alamat Perusahaan /Pribadi Note : * (nama perusahaan akan tercetak pada invoice)</label> </td>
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
			
			<tr style="vertical-align:middle;">
			<td width="15%" align="right" class="form-control-label" style="background-color:lightblue;"><label>Laporan pengujian / sertifikat kalibrasi dibuat untuk</label> </td>
			<td width="2%" class="form-control-label"></td>
			<td>
            
			
			</td>            
			</tr>
			
			<tr style="vertical-align:middle;">
			<td width="15%" align="right" class="form-control-label"><label>Nama Perusahaan / Proyek / Pribadi</label> </td>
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
			<td width="15%" align="right" class="form-control-label"><label>Alamat Perusahaan / Proyek</label> </td>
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
			
			<tr style="vertical-align:middle;">
			<td width="15%" align="right" class="form-control-label" style="background-color:lightblue;"><label>Pernyataan Pemohon</label> </td>
			<td width="2%" class="form-control-label"></td>
			<td>
            
			
			</td>            
			</tr>
			
			<tr style="vertical-align:middle;">
			<td width="15%" align="right" class="form-control-label"><label>Perubahan pada Laporan</label> </td>
			<td width="2%" class="form-control-label"><label> :</label></td>
			<td>
            
			<span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 tos1_error"></span>
			<div class="form-group">
                <div class="form-line">
                    <input type="checkbox" name="tos1" id="tos1" value="1" checked>
                       <label for="tos1">Setelah Laporan Pengujian / Sertifikat Pelatihan *) diterbitkan, kami <b>tidak akan</b> meminta diadakannya perubahan pada laporan mengenai tanda-tanda contoh maupun alamat peminta uji.</label><br>    <br> 
                </div>
            </div>
			</td>            
			</tr>
			<tr style="vertical-align:middle;">
			<td width="15%" align="right" class="form-control-label"><label>Laporan pengujian / sertifikat kalibrasi supaya disusun dalam bahasa</label> </td>
			<td width="2%" class="form-control-label"><label> :</label></td>
			<td>
            
			<span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 bahasa_error"></span>
			<div class="radio-inline">
			  <label>
                <input type="radio" name="bahasa2" id="1" value="1" checked="checked">
                	Indonesia
                </label>	
              </div>
               <div class="radio-inline">
                <label>
                 <input type="radio" name="bahasa2" id="2" value="2" disabled>
                	English
                </label>	
                </div>
				 <input type="hidden" name="bahasa" id="bahasa" class="form-control" value="1" required>
			</div>
			</td>            
			</tr>
			
			<tr style="vertical-align:middle;">
			<td width="15%" align="right" class="form-control-label"><label>Pengambilan Sisa Contoh</label> </td>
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
			<td width="15%" align="right" class="form-control-label"><label>Dokumen (maksimal 5MB)</label> </td>
			<td width="2%" class="form-control-label"><label> :</label></td>
			<td>
            
			
			<div class="form-group">
				<input type="file" class="form-control" name="userfile[]" multiple="" accept=".jpeg, .png, .pdf, .jpg, .gif, .svg">
			</div>
			</td>            
			</tr>
			
			<tr style="vertical-align:middle;">
			<td width="15%" align="right" class="form-control-label"><label>Pernyataan</label> </td>
			<td width="2%" class="form-control-label"><label> :</label></td>
			<td>
            
			<span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 tos2_error"></span>
			<div class="form-group">
				<div class="form-line">
                   <input type="checkbox" name="tos2" id="tos2" value="1" checked>
                   <label for="tos2">Demikian permintaan ini dibuat, agar digunakan sebagaimana mestinya.</label><br>     
                   </div>
			</div>
			</td>            
			</tr>
			<tr style="vertical-align:middle;">
			<td colspan="2">
			</br>
			<button type="button" class="btn btn-primary" id="btn_save" style="margin-left:220px;">Proses Selanjutnya</button>
			</td>
			</tr>
			</table>
			</td>

		</tr>
		
	</table>
	
	</form>
</div>
<div class="box-footer" style="height:30px;">
	
	
</div>
</div>
<script src="{{asset('assets/jquery.min.js')}}"></script>
<script src="{{asset('assets/jquery-ui.js')}}"></script>
<link href="{{url('assets/datetimepicker/jquery.datetimepicker.css')}}" rel="stylesheet" type="text/css" />
<script src="{{url('assets/datetimepicker/jquery.datetimepicker.js')}}"></script>

<script>
 $(document).ready(function () {
	 
 var typebayar = $('input[name="type_bayar"]:checked').val();
 $('#typebayar').val(typebayar);  
 
 $('input:radio[name=type_bayar]').change(function () {   
   var type_bayar = $('input[name="type_bayar"]:checked').val(); 
   $('#typebayar').val(type_bayar);            
 });
 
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
		//alert('isi satker');
		$('.satker_err').text('satker harus diisi');
		return false;
	  }	
	if (type_bayar <= 0)
	  {
		//alert('isi satker');
		$('.type_bayar_err').text('Pilih type bayar');
		return false;
	  }	 
	if (type <= 0)
	  {
		//alert('isi satker');
		$('.type_err').text('type pelanggan harus diisi');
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
	
	//alert(type_bayar);
	var dt = $('#frm_cat').serialize();
	//alert(dt);	
    var url = "{{ URL('pengajuan/store') }}";
	$('#frm_cat').attr('action', url);
	$('#frm_cat').submit();	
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

//satker-layanan-jenis layanan selector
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
</script>
@endsection
