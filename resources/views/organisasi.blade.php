@extends('layouts/app')
@section('title','Organisasi')
@section('judul_utama','Organisasi')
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
                <h4 class="modal-title">Add Organisasi</h4>
              </div>
			 
              <div class="modal-body" style="padding-bottom:2px;">
				
				<form role="form" id="form_users" autocomplete="off">
				{{ csrf_field() }}
                <!-- text input -->
				
				<div class="row">
				<div class="form-group">
                  <label>Kode Organisasi</label><span class="label label-danger pull-right kode_organisasi_error"></span>
                  <input type="text" class="form-control" name="kode_organisasi" id="kode_organisasi" value="" placeholder="Kode Organisasi" autocomplete="off" />
                  <input type="hidden" value="" name="id_organisasi" id="id_organisasi">
                </div>
               <div class="form-group">
                  <label>Nama Organisasi</label><span class="label label-danger pull-right nama_organisasi_error"></span>
                  <input type="text" class="form-control" name="nama_organisasi" id="nama_organisasi" value="" placeholder="Nama Organisasi" autocomplete="off" />
                  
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
    <a href="#"><button class="btn btn-success add_user"><i class="fa fa-plus"></i> Add Organisasi</button></a>
	
</div>
<div class="box-body">
<div class='alert alert-info alert-dismissable' id="success-alert">
   
    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
    <div id="id_text"><b>Welcome</b></div>
</div>

	<table id="example88" class="table table-bordered table-striped">
		<thead><tr>
			<th style="text-align:center; width:4%">No.</th>
			<th style="text-align:center; width:23%">Kode Organisasi</th>
			<th style="text-align:center; width:45%">Nama Organisasi</th>
			
			<th style="text-align:center; width:13%">Action</th>
		</tr>
		</thead>
		<tbody>
			<?php 
				$i =1;
				
				if(!empty($organisasi)){
					foreach($organisasi as $n){	
						$info = '';	
					
						$info = $n->id_organisasi.'Þ'.$n->kode_organisasi.'Þ'.$n->nama_organisasi;
									
						echo '<tr>';
						echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
						echo '<td style="vertical-align: middle;">'.$n->kode_organisasi.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->nama_organisasi.'</td>';															
						echo '<td align="center" style="vertical-align: middle;">
						
			<a href="#" title="Edit" id="'.$info.'" class="edit_user"><button class="btn btn-xs btn-success"><i class="fa fa-edit"></i> Edit</button></a>
			<a href="#" title="Delete" id="'.$n->id_organisasi.'" class="del_user"><button class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i> Delete</button></a></td>';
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
	var url = "{{ URL('organisasi/hapus') }}";	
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
	var id_organisasi = $('#id_organisasi').val();
	var kode_organisasi = $('#kode_organisasi').val();
	var nama_organisasi = $('#_key').val();	
	$('.kode_organisasi_error').text('');
	$('.nama_organisasi_error').text('');
	
	if(kode_organisasi <= 0 || kode_organisasi == '') {
		$('.kode_organisasi_error').text('Kode Organisasi harus diisi');
		return false;
	}
	if(nama_organisasi <= 0 || nama_organisasi == '') {
		$('.nama_organisasi_error').text('Nama Organisasi harus diisi');
		return false;
	}
	
	
	var dt = $('#form_users').serialize();
	var url = "{{ URL('organisasi/store') }}";
	
	$.ajax({
		data:dt,
		type:'POST',
		url : url,
		success:function(response){
			if(response == 'taken'){
				$('.kode_organisasi_error').text('Kode Organisasi sudah digunakan');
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
	$('.kode_organisasi_error').text('');
	$('.nama_organisasi_error').text('');
	$('#id_organisasi').val('');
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
	$('.kode_organisasi_error').text('');
	$('.nama_organisasi_error').text('');	
	$('#form_users').find("input[type=text], select").val("");
	var val = $(this).get(0).id;
	var dt = val.split('Þ');
	$('#id_organisasi').val(dt[0]);
	$('#nama_organisasi').val(dt[2]);
	$('#kode_organisasi').val(dt[1]);
	
	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
	$('#frm_user').modal('show');
});

</script>
@endsection