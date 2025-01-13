@extends('layouts/app')
@section('title','Pelayanan')
@section('judul_utama','Pelayanan')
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
	.breadcrumb{
		float:right;
		background:transparent;
	}
</style>

<div class="modal fade" role="dialog" id="confirm_del">
          <div class="modal-dialog" style="width:400px">
            <div class="modal-content">
              <div class="modal-header">
			  <h4 class="modal-title"><strong>Confirmation</strong></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>
                
              </div>
			 
              <div class="modal-body">
				<h4 class="text-center">Apakah anda yakin untuk menghapusnya ? </h4>
				{{ csrf_field() }}
				<input type="hidden" id="del_id" value="">
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>               
                <button type="button" class="btn btn-success yes_del">Delete</button>               
              </div>
            </div>
            <!-- /.modal-content -->
          </div>
          <!-- /.modal-dialog -->
</div>

<div class="modal fade" role="dialog" id="frm_user">
          <div class="modal-dialog" style="width:400px">
            <div class="modal-content">
              <div class="modal-header">
			  <h4 class="modal-title">Add Layanan</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>
                
              </div>
			 
              <div class="modal-body" style="padding-bottom:2px;">
				
				<form role="form" id="form_users" autocomplete="off">
				{{ csrf_field() }}
                <!-- text input -->
				
					<div class="row">
						<div class="form-group">
		                  <label>Kode Layanan</label><span class="label label-danger pull-right kode_layanan_error"></span>
		                  <input type="text" class="form-control" name="kode_layanan" id="kode_layanan" value="" placeholder="Kode Layanan" autocomplete="off" />
		                  <input type="hidden" value="" name="id_layanan" id="id_layanan">
		                </div>
		               <div class="form-group">
		                  <label>Nama Layanan</label><span class="label label-danger pull-right nama_layanan_error"></span>
		                  <input type="text" class="form-control" name="nama_layanan" id="nama_layanan" value="" placeholder="Nama Layanan" autocomplete="off" />
		                </div>
		                <div class="form-group">
		                  <label>Satuan Kerja</label><span class="label label-danger pull-right nama_satker_error"></span>
		                  <select class="form-control" name="id_satker" id="id_satker" data-dependent="lab">
		                  	<option value="">--Pilih Satuan Kerja--</option>
		                  	@if(!empty($satker))
		                  		@foreach($satker as $s)
		                  			<option value="{{$s->id_satker}}" > {{$s->kode_satker}} - {{$s->nama_satker}}</option>
		                  		@endforeach
		                  	@endif
		                  </select>
		                </div>

		                <div class="form-group">
		                  <label>Laboratorium</label><span class="label label-danger pull-right lab_error"></span>
		                  <select class="form-control" name="lab" id="lab">
		                  	<option value="">--Pilih Laboratorium--</option>
		                  </select>
		                </div>

	                </div>
				</form>

              </div>
              <div class="modal-footer" style="margin-top:1px;">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>               
                <button type="button" class="btn btn-success yes_save">Save</button>               
              </div>
            </div>
            <!-- /.modal-content -->
          </div>
          <!-- /.modal-dialog -->
</div>


 <div class="box box-success">
 <div class="box-header">
    <a href="#"><button class="btn btn-success add_user"><i class="fa fa-plus"></i> Add Layanan</button></a>
	
</div>
<div class="card-body">
<div class='alert alert-info alert-dismissable' id="success-alert">
   
    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
    <div id="id_text"><b>Welcome</b></div>
</div>

	<table id="example88" class="table table-bordered table-striped">
		<thead><tr>
			<th style="text-align:center; width:5%">No.</th>
			<th style="text-align:center; width:15%">Kode Layanan</th>
			<th style="text-align:center; width:25%">Nama Layanan</th>
			<th style="text-align:center; width:25%">Satuan Kerja</th>
			<th style="text-align:center; width:15%">Kode Lab</th>
			<th style="text-align:center; width:15%">Action</th>
		</tr>
		</thead>
		<tbody>
			<?php 
				$i =1;
				
				if(!empty($layanan)){
					foreach($layanan as $n){	
						$info = '';	
					
						$info = $n->id_layanan.'Þ'.$n->kode_layanan.'Þ'.$n->nama_layanan.'Þ'.$n->id_satker.'Þ'.$n->id_lab.'Þ'.$n->nama_lab;
									
						echo '<tr>';
						echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
						echo '<td style="vertical-align: middle;">'.$n->kode_layanan.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->nama_layanan.'</td>';	
						echo '<td style="vertical-align: middle;">'.$n->nama_satker.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->kode_lab.'</td>';														
						echo '<td align="center" style="vertical-align: middle;">
						
			<a href="#" title="Edit" id="'.$info.'" class="edit_user"><button class="btn btn-xs btn-success"><i class="fa fa-edit"></i> Edit</button></a>
			<a href="#" title="Delete" id="'.$n->id_layanan.'" class="del_user"><button class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i> Delete</button></a></td>';
						echo '</tr>';
					}
				}
			?>
		</tbody>
	
	</table>
</div>

</div>

	
<script type="text/javascript">
$("#success-alert").hide();
$("input").attr("autocomplete", "off"); 
	
$('.del_user').click(function(){
	var val = $(this).get(0).id;
	$('#del_id').val(val);
	$('#confirm_del').modal({
		backdrop: 'static',
		keyboard: false
	});
	$("#confirm_del").modal('show');
});

$('.yes_del').click(function(){
	var id = $('#del_id').val();
	var url = "{{ URL('layanan/hapus') }}";	
	$.ajax({
		data : {id_layanan : id, _token: "{{ csrf_token() }}",},
		url : url,
		type : "POST",
		success:function(response){
			$('#confirm_del').modal('hide');
			$("#id_text").html('<b>Success,</b> Data telah dihapus');
			$("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
				$("#success-alert").alert('close');
				location.reload();
			});			
		}
	});
	
});



$('.yes_save').click(function(){
	var id_layanan		= $('#id_layanan').val();
	var kode_layanan 	= $('#kode_layanan').val();
	var nama_layanan 	= $('#nama_layanan').val();
	var id_satker		= $('#id_satker').val();
	var lab				= $('#lab').val();	

	$('.kode_layanan_error').text('');
	$('.nama_layanan_error').text('');	
	
	if(kode_layanan <= 0 || kode_layanan == '') {
		$('.kode_layanan_error').text('Kode Layanan harus diisi');
		return false;
	}
	if(nama_layanan <= 0 || nama_layanan == '') {
		$('.nama_layanan_error').text('Nama Layanan harus diisi');
		return false;
	}
	
	
	var dt = $('#form_users').serialize();
	var url = "{{ URL('layanan/store') }}";
	
	$.ajax({
		data: dt,
		type:'POST',
		url : url,
		success:function(response){

			if(response == 'taken'){
				$('.kode_layanan_error').text('Kode Layanan sudah digunakan');
				return false;
			}
			if(response != 'taken'){
				
				$('#frm_user').modal('hide');
				$("#id_text").html('<b>Success,</b> Data telah disimpan');
				$("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
					$("#success-alert").alert('close');
					location.reload();
				});								
			}
		}
	})
});

$('.add_user').click(function(){
	$('.kode_layanan_error').text('');
	$('.nama_layanan_error').text('');		
	$('#id_layanan').val('');
	$('#form_users').find("input[type=text], select").val("");
	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
	$('#frm_user').modal('show');
});
$(function() {               
    $('#example88').dataTable({});
});
$('.edit_user').click(function(){
	$('.kode_layanan_error').text('');
	$('.nama_layanan_error').text('');		
	$('#form_users').find("input[type=text], select").val("");
	var val = $(this).get(0).id;
	var dt = val.split('Þ');
	$('#id_layanan').val(dt[0]);
	$('#kode_layanan').val(dt[1]);
	$('#nama_layanan').val(dt[2]);
	$('#id_satker').val(dt[3]);
	output = '<option value="'+dt[4]+'">'+dt[5]+'</option>';
	$('#lab').html(output);
	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
	$('#frm_user').modal('show');
});

$('#id_satker').change(function(){
	if ($(this).val != '') {
		var id_satker = $(this).val();
		var dependent = $(this).data('dependent');
		var _token	  = $('input[name="_token"]').val();

		$.ajax({
			url:"{{route('fetchLab')}}",
			data: {id_satker:id_satker, dependent:dependent, _token:_token},
			method: "POST",
			success:function(response){
				$('#'+dependent).html(response);
			},
			error:function(XMLHttpRequest){
				console.log(XMLHttpRequest);
			}
		});
	}
});

</script>
@endsection