@extends('layouts/app')
@section('title','Jenis Pelanggan')
@section('judul_utama','Jenis Pelanggan')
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
              <h4 class="modal-title"><p id="title_frm"></p></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>

              </div>

              <div class="modal-body" style="padding-bottom:2px;">

				<form role="form" id="form_users" autocomplete="off">
				{{ csrf_field() }}
                <!-- text input -->

				<div class="row">
				   <div class="form-group">
                  <label>Kode Pelanggan</label><span class="label label-danger pull-right status_error"></span>
                   <input type="text" class="form-control" name="kjp" id="kjp" value="" placeholder="Kode Pelanggan" autocomplete="off" />
                   <input type="hidden" class="form-control" name="id_jp" id="id_jp" value="" autocomplete="off" />
                </div>
               <div class="form-group">
                  <label>Keterangan</label><span class="label label-danger pull-right jp_error"></span>
                  <input type="text" class="form-control" name="jp" id="jp" value="" placeholder="Jenis Pelanggan" autocomplete="off" />

                </div>

                 <!-- <div class="form-group" style="display:none;">
                  <label>Diskon</label><span class="label label-danger pull-right jp_error"></span>
                  <input type="text" class="form-control" name="diskon" id="diskon" value="" placeholder="Diskon" autocomplete="off" />

                </div> -->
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
    <a href="#"><button class="btn btn-success add_user"><i class="fa fa-plus"></i> Add</button></a>

</div>
<div class="card-body">
<div class='alert alert-info alert-dismissable' id="success-alert" style="display: none;">

    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
    <div id="id_text"><b>Welcome</b></div>
</div>
	<div class="table-responsive">
	<table id="example88" class="table table-bordered table-striped">	
		<thead class="sticky-nav text-secondary-m1 text-uppercase text-85">
			<tr>
			<th class="td-toggle-details border-0 bgc-white shadow-sm"></th>                 
			<th style="text-align:center; width:4%">No.</th>
			<th style="text-align:center; width:10%">Jenis Pelanggan</th>
			<th style="text-align:center; width:50%">Keterangan Pelanggan</th>
			<!-- <th style="text-align:center; width:10%;display:none">Diskon</th> -->


			<th style="text-align:center; width:20%">Action</th>
			</tr>
		</thead>
		<tbody class="pos-rel">
			<?php
				$i =1;

				if(!empty($jns_pelanggan)){
					foreach($jns_pelanggan as $n){
						$info = '';

						$info = $n->id_jp.'Þ'.$n->kode_jp.'Þ'.$n->nama_jp.'Þ'.$n->diskon;

						echo '<tr>';
						echo '<td class="td-toggle-details pos-rel">
                       			<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
                      		</td>';
						echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
						echo '<td style="vertical-align: middle;">'.$n->kode_jp.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->nama_jp.'</td>';
						// echo '<td style="vertical-align: middle;display:none;">'.$n->diskon.'</td>';
						echo '<td align="center" style="vertical-align: middle;">

			<a href="#" title="Edit" id="'.$info.'" class="edit_user"><button class="btn btn-xs btn-success"><i class="fa fa-edit"></i> Edit</button></a>
			<a href="#" title="Delete" id="'.$n->id_jp.'" class="del_user"><button class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i> Delete</button></a></td>';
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
	var url = "{{ URL('jenis_pelanggan/hapus') }}";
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
	var id_jp	= $('#id_jp').val();
	var kjp = $('#kjp').val();
	var nama_jp = $('#jp').val();
	var diskon = $('#diskon').val();
	$('.kjp_error').text('');
	$('.jp_error').text('');

	if(kjp <= 0 || kjp == '') {
		$('.kjp_error').text('Kode Pelanggan harus pilih');
		return false;
	}
	if(nama_jp <= 0 || nama_jp == '') {
		$('.jp_error').text('Jenis Pelanggan harus diisi');
		return false;
	}


	var dt = $('#form_users').serialize();
	var url = "{{ URL('jenis_pelanggan/store') }}";

	$.ajax({
		data:dt,
		type:'POST',
		url : url,
		success:function(response){

			if(response == 'taken'){
				$('.kjp_error').text('Kode Jenis Pelanggan sudah digunakan');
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
	$('.kjp_error').text('');
	$('.jp_error').text('');
	$('#id_jp').val('');
	$('#form_users').find("input[type=text], select").val("");
	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
    $("#title_frm").text("Add Jenis Pelanggan");
	$('#frm_user').modal('show');
});
$(function() {
    $('#example88').dataTable({responsive: true});	  
});
$('.edit_user').click(function(){
	$('.kjp_error').text('');
	$('.jp_error').text('');
	$('#form_users').find("input[type=text], select").val("");
	var val = $(this).get(0).id;
	var dt = val.split('Þ');
	$('#id_jp').val(dt[0]);
	$('#jp').val(dt[2]);
	$('#kjp').val(dt[1]);
	$('#diskon').val(dt[3]);

	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
    $("#title_frm").text("Edit Jenis Pelanggan");
	$('#frm_user').modal('show');
});

</script>


@endsection
