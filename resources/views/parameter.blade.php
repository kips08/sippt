@extends('layouts/app')
@section('title','Parameter')
@section('judul_utama','Parameter')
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
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>
                <h4 class="modal-title"><strong>Confirmation</strong></h4>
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
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>
                <h4 class="modal-title">Add Parameter</h4>
              </div>
			 
              <div class="modal-body" style="padding-bottom:2px;">
				
				<form role="form" id="form_users" autocomplete="off">
				{{ csrf_field() }}
                <!-- text input -->
				
				<div class="row">
				<div class="form-group">
                  <label>Key</label><span class="label label-danger pull-right _key_error"></span>
                  <input type="text" class="form-control" name="_key" id="_key" value="" placeholder="Key" autocomplete="off" />
                  <input type="hidden" value="" name="id_param" id="id_param">
                </div>
               <div class="form-group">
                  <label>Value</label><span class="label label-danger pull-right _val_error"></span>
                  <input type="text" class="form-control" name="_val" id="_val" value="" placeholder="Value" autocomplete="off" />
                  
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
    <a href="#"><button class="btn btn-success add_user"><i class="fa fa-plus"></i> Add Parameter</button></a>
	
</div>
<div class="box-body">
<div class='alert alert-info alert-dismissable' id="success-alert">
   
    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
    <div id="id_text"><b>Welcome</b></div>
</div>

	<table id="example88" class="table table-bordered table-striped">
		<thead><tr>
			<th style="text-align:center; width:4%">No.</th>
			<th style="text-align:center; width:23%">Key</th>
			<th style="text-align:center; width:45%">Value</th>
			
			<th style="text-align:center; width:13%">Action</th>
		</tr>
		</thead>
		<tbody>
			<?php 
				$i =1;
				
				if(!empty($parameter)){
					foreach($parameter as $n){	
						$info = '';	
					
						$info = $n->id_param.'Þ'.$n->param.'Þ'.$n->val;
									
						echo '<tr>';
						echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
						echo '<td style="vertical-align: middle;">'.$n->param.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->val.'</td>';															
						echo '<td align="center" style="vertical-align: middle;">
						
			<a href="#" title="Edit" id="'.$info.'" class="edit_user"><button class="btn btn-xs btn-success"><i class="fa fa-edit"></i> Edit</button></a>
			<a href="#" title="Delete" id="'.$n->id_param.'" class="del_user"><button class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i> Delete</button></a></td>';
						echo '</tr>';
					}
				}
			?>
		</tbody>
	
	</table>
</div>

</div>
<script src="{{url('assets/theme_admin/js/plugins/datatables/jquery.dataTables.js')}}"></script>	
<script src="{{url('assets/theme_admin/js/plugins/datatables/dataTables.bootstrap.js')}}"></script>	
	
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
	var url = "{{ URL('parameter/hapus') }}";	
	$.ajax({
		data : {id_user : id, _token: "{{ csrf_token() }}",},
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
	var id_param	= $('#id_lab').val();
	var _key = $('#_key').val();
	var _val = $('#_key').val();	
	$('._key_error').text('');
	$('._val_error').text('');
	
	if(_key <= 0 || _key == '') {
		$('._key_error').text('Key harus diisi');
		return false;
	}
	if(_val <= 0 || _val == '') {
		$('._val_error').text('Value harus diisi');
		return false;
	}
	
	
	var dt = $('#form_users').serialize();
	var url = "{{ URL('parameter/store') }}";
	
	$.ajax({
		data:dt,
		type:'POST',
		url : url,
		success:function(response){
			if(response == 'taken'){
				$('._key_error').text('Key sudah digunakan');
				return false;
			}
			if(response > 0){
				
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
	$('._key_error').text('');
	$('._val_error').text('');
	$('#id_param').val('');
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
	$('._key_error').text('');
	$('._val_error').text('');	
	$('#form_users').find("input[type=text], select").val("");
	var val = $(this).get(0).id;
	var dt = val.split('Þ');
	$('#id_param').val(dt[0]);
	$('#_val').val(dt[2]);
	$('#_key').val(dt[1]);
	
	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
	$('#frm_user').modal('show');
});

</script>
@endsection