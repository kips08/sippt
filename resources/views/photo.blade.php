@extends('layouts/app')
@section('title','Upload File Billing')
@section('judul_utama','Billing')
@section('judul_sub','List')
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
    <p class="card-text"><form method="post" id="upload_form" enctype="multipart/form-data">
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
	   <label>Upload Photo : (Max : 2 mb) (*Format File : jpeg,png,jpg)</label>
      <input type="file" name="gambar" id="gambar" class="form-control" accept=".jpeg, .png, .jpg">
	  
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
<script>
$(document).ready(function(){
 $('#upload_form').on('submit', function(event){
  event.preventDefault();
  var lk = "{{ URL('depan') }}"
  var file = $('#gambar').val()
  if(file == '')
  {
  alert('File Tidak Boleh Kosong');
  return false  
  }
  $.ajax({
   url:"{{route('Upload.store4')}}",
   method:"POST",
   data:new FormData(this),
   dataType:'JSON',
   contentType: false,
   cache: false,
   processData: false,
   success:function(data)
   {
    window.location = lk;
   }
  })
 });

});
</script>

@endsection