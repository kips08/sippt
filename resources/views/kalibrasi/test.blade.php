@extends('pengajuan.app')
@section('title','Home')
@section('judul_utama','Home')

@section('isi')

 <div class="box box-success">
 
<div class="box-body">
<div class='alert alert-info alert-dismissable' id="success-alert">
   
    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
    <div id="id_text"><b>Welcome</b></div>
</div>

<?php 
print_r($data);
?>
</div>

</div>

<script src="{{url('highcarts/code/highcharts.js')}}"></script>
<script>
$("#success-alert").hide();

		</script>
@endsection
