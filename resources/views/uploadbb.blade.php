@extends('layouts/app')
@section('title','Upload File')
@section('judul_utama','Bukti Bayar')
@section('judul_sub','Upload')
@section('isi')
<style type="text/css">
	.row * {
		box-sizing: border-box;
	}
	.kotak_judul {
		 border-bottom: 1px solid #fff; 
		 padding-bottom: 2px;
		 margin: 0;
	}
	.box-header {
		color: #444;
		display: block;
		padding: 10px;
		position: relative;
	}
</style>
<?php
$tanggal = date('Y-m');

?>

 <div class="box box-success">

<div class="card-body">

      <div class="col-lg-6">
            <div class="card">
              <div class="card-body">
              
                <p class="card-text">
				
<form class="kt-form kt-form--label-right" method="post" action="{{ url('Upload/store3') }}" enctype="multipart/form-data">
    <div class="alert alert-danger print-error-msg" style="display:none">
      <ul></ul>
    </div>

     <input type="hidden" name="_token" value="{{ csrf_token() }}">
      <div class="form-group">
     
	  <input type="hidden" name="id_pengajuan" value ="{{$id}}" class="form-control">
	    <label>Upload Bukti Bayar (Max : 2 mb) (*Format File : jpeg,png,pdf,jpg,gif,svg)</label>
      <input type="file" name="gambar" class="form-control" accept=".jpeg, .png, .jpg, .pdf, .gif, .svg">
	  
    </div>

    <div class="form-group">
      <button class="btn btn-success upload-image" type="submit">Upload</button>
    </div>
  </form>
                
</p>

              
  </div>
 </div>
</div>	
			

</div>

</div>
<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
<script src="http://malsup.github.com/jquery.form.js"></script>

@endsection