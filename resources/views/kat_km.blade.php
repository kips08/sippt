@extends('layouts/app')
@section('title','Kategori')
@section('judul_utama','Kategori')
@section('judul_sub','Knowledge Management')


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
			    <h4 class="modal-title"><strong>Konfirmasi</strong></h4>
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
              {{-- <h4 class="modal-title">Add</h4> --}}
              <h4 class="modal-title"><p id="titel_frm_user"></p></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>

              </div>

              <div class="modal-body" style="padding-bottom:2px;">

				<form role="form" id="form_users" autocomplete="off">
				{{ csrf_field() }}
                <!-- text input -->

				<div class="row">

               <div class="form-group">
                  <label>Kategori</label><span class="label label-danger pull-right kategori_error"></span>
                  <input type="text" class="form-control" name="kategori" id="kategori" value="" placeholder="Kategori" autocomplete="off" />
                  <input type="hidden" value="" name="id_kategori" id="id_kategori">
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
    <a href="#"><button class="btn btn-success add_user"><i class="fa fa-plus"></i> Add Kategori</button></a>

</div>
<div class="card-body">
<div class='alert alert-info alert-dismissable' id="success-alert">

    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
    <div id="id_text"><b>Welcome</b></div>
</div>
<div class="table-responsive">
	<table id="example88" class="table table-bordered table-striped">
		<thead><tr>
			<th></th>
			<th style="text-align:center; width:4%">No.</th>

			<th style="text-align:center; width:50%">Kategori</th>


			<th style="text-align:center; width:14%">Action</th>
		</tr>
		</thead>
		<tbody class="pos-rel">
			<?php
				$i =1;

				if(!empty($kategori)){
					foreach($kategori as $n){
						$info = '';

						$info = $n->id_kat.'Þ'.$n->nama_kat;

						echo '<tr>';
						echo '<td></td>';
						echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';

						echo '<td style="vertical-align: middle;">'.$n->nama_kat.'</td>';

						echo '<td align="center" style="vertical-align: middle;">

			<a href="#" title="Edit" id="'.$info.'" class="edit_user"><button class="btn btn-xs btn-success"><i class="fa fa-edit"></i> Edit</button></a>
			<a href="#" title="Delete" id="'.$n->id_kat.'" class="del_user"><button class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i> Delete</button></a></td>';
						echo '</tr>';
					}
				}
			?>
		</tbody>

	</table>
</div>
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
	var url = "{{ URL('kategori_km/hapus_kat') }}";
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
	var id_kategori	= $('#id_jp').val();
	var kategori = $('#kategori').val();
	$('.kategori_error').text('');

	if(kategori <= 0 || kategori == '') {
		$('.kategori_error').text('Kategori harus diisi');
		return false;
	}


	var dt = $('#form_users').serialize();
	var url = "{{ URL('kategori_km/store_kat') }}";

	$.ajax({
		data:dt,
		type:'POST',
		url : url,
		success:function(response){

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
	$('.kategori_error').text('');
	$('#id_kategori').val('');
	$('#form_users').find("input[type=text], select").val("");
	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
    $("#titel_frm_user").text("Add Kategori KM")
	$('#frm_user').modal('show');
});
$(function() {
    $('#example88').dataTable({responsive: true});
});
$('.edit_user').click(function(){
	$('.kategori_error').text('');
	$('#form_users').find("input[type=text], select").val("");
	var val = $(this).get(0).id;
	var dt = val.split('Þ');
	$('#id_kategori').val(dt[0]);
	$('#kategori').val(dt[1]);

	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
    $("#titel_frm_user").text("Edit Kategori KM")
	$('#frm_user').modal('show');
});

</script>
@endsection
