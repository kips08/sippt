@extends('layouts/app')
@section('title','Provinsi')
@section('judul_utama','Provinsi')
@section('judul_sub','List')


@section('isi')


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
               {{-- <h4 class="modal-title">Add Negara</h4> --}}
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
                  <label>Kode Negara</label><span class="label label-danger pull-right kode_negara_error"></span>
                  <input type="text" class="form-control" name="kode_negara" id="kode_negara" value="" placeholder="Kode Negara" autocomplete="off" />
                  <input type="hidden" value="" name="id_negara" id="id_negara">
                </div>
               <div class="form-group">
                  <label>Negara</label><span class="label label-danger pull-right negara_error"></span>
                  <input type="text" class="form-control" name="negara" id="negara" value="" placeholder="Negara" autocomplete="off" />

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

    <div class="card-body">
        <!-- <a href="#"><button class="btn btn-success add_user"><i class="fa fa-plus"></i> Add Negara</button></a> -->
    </div>

	<!-- <ol class="breadcrumb hide">
        <li><a href="#">Negara</a></li>
        <li><a href="#">UI</a></li>
        <li class="active">General</li>
      </ol> -->
</div>
<div class="card-body">
<div class='alert alert-info alert-dismissable' id="success-alert" style="display: none;">

    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
    <div id="id_text"><b>Welcome</b></div>
</div>
	<div class="table-responsive">
	<table id="example88" class="table table-bordered table-striped">
		<thead><tr>
		<th class="td-toggle-details border-0 bgc-white shadow-sm"></th>                 
			<th style="text-align:center; width:4%">No.</th>
			<th style="text-align:center; width:33%">Kode Negara</th>
			<th style="text-align:center; width:37%">Negara</th>


			<!-- <th style="text-align:center; width:30%">Action</th> -->
		</tr>
		</thead>
		<tbody class="pos-rel">
			<?php
				$i =1;

				if(!empty($negara)){
					foreach($negara as $n){
						$info = '';

						$info = @$n->id_negara.'Þ'.$n->ID.'Þ'.$n->nama_negara;
						$view_sub = URL('provinsi/'.$n->ID);
						echo '<tr>';
						echo '<td class="td-toggle-details pos-rel">
                       			<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
                      		</td>';
						echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
						echo '<td style="vertical-align: middle;">'.$n->ID.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->nama_negara.'</td>';

			// 			echo '<td align="center" style="vertical-align: middle;">
			// 			<a href="'.$view_sub.'" title="Daftar Provinsi"><button class="btn btn-xs btn-info"><i class="fa fa-bars"></i> Daftar Provinsi</button></a>
			// <a href="#" title="Edit" id="'.$info.'" class="edit_user"><button class="btn btn-xs btn-success"><i class="fa fa-edit"></i> Edit</button></a>
			// <a href="#" title="Delete" id="'.$n->ID.'" class="del_user"><button class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i> Delete</button></a></td>';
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
	var url = "{{ URL('negara/hapus') }}";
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
	var id_negara	= $('#id_negara').val();
	var kode_negara = $('#kode_negara').val();
	var nama_negara = $('#negara').val();
	$('.kode_negara_error').text('');
	$('.negara_error').text('');

	if(kode_negara <= 0 || kode_negara == '') {
		$('.kode_negara_error').text('Kode Negara harus diisi');
		return false;
	}
	if(nama_negara <= 0 || nama_negara == '') {
		$('.negara_error').text('Nama Negara harus diisi');
		return false;
	}


	var dt = $('#form_users').serialize();
	var url = "{{ URL('negara/store') }}";

	$.ajax({
		data:dt,
		type:'POST',
		url : url,
		success:function(response){
			console.log(response);
			if(response == 'taken'){
				$('.kode_negara_error').text('Kode Negara sudah digunakan');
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
	$('.kode_negara_error').text('');
	$('.negara_error').text('');
	$('#id_negara').val('');
	$('#form_users').find("input[type=text], select").val("");
	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
    $("#title_frm").text("Add Negara");
	$('#frm_user').modal('show');
});
$(function() {
    $('#example88').dataTable({responsive: true});
});
$('.edit_user').click(function(){
	//alert('ddd');

	$('.kode_negara_error').text('');
	$('.negara_error').text('');
	$('#form_users').find("input[type=text], select").val("");
	var val = $(this).get(0).id;
	var dt = val.split('Þ');
	$('#id_negara').val(dt[0]);
	$('#negara').val(dt[2]);
	$('#kode_negara').val(dt[1]);

	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
    $("#title_frm").text("Edit Negara");
	$('#frm_user').modal('show');
});

</script>
@endsection
