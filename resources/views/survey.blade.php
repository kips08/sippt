@extends('layouts/app')
@section('title','Survey')
@section('judul_utama','Survey')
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
               {{-- <h4 class="modal-title">Add Survey</h4> --}}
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
                  <label>Survey Name</label><span class="label label-danger pull-right survey_name_error"></span>
                  <input type="text" class="form-control" name="survey_name" id="survey_name" value="" placeholder="Survey Name" autocomplete="off" />
                  <input type="hidden" value="" name="id_survey" id="id_survey">
                </div>
               <div class="form-group" style="margin-left: 5px;">
                   <label>Status</label><span class="label label-danger pull-right status_error"></span>
                  <select class="form-control" name="status" id="status" >
					  <option value="">-- Pilih Status --</option>
					  <option value="1">Publish</option>
					  <option value="0">Draft</option>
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


<div class="card-body">
 <div class="box-header">
    <a href="#"><button class="btn btn-success add_user"><i class="fa fa-plus"></i> Add Survey</button></a>

</div>

<div class='alert alert-info alert-dismissable' id="success-alert">
<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
    <div id="id_text"><b>Welcome</b></div>
</div>
	<div class="table-responsive">
	<table id="example88" class="table table-bordered table-striped">
		<thead><tr>
		<th class="td-toggle-details border-0 bgc-white shadow-sm"></th>                 
			<th style="text-align:center; width:4%">No.</th>
			<th style="text-align:center; width:40%">Nama Survey</th>
			<th style="text-align:center; width:20%">Status</th>

			<th style="text-align:center; width:30%">Action</th>
		</tr>
		</thead>
		<tbody class="pos-rel">
			<?php
				$i =1;

				if(!empty($survey)){
					foreach($survey as $n){
						$info = '';
						$status = 'Draft';
						$view_sub = '';
						$info = $n->id_survey.'Þ'.$n->survey_name.'Þ'.$n->status;
						$view_sub = URL('question/'.$n->id_survey);
						$view_live = URL('survey-preview/'.$n->id_survey);
						$status = (int)$n->status > 0 ? 'Publish' : 'Draft';
						echo '<tr>';
						echo '<td class="td-toggle-details pos-rel">
                       			<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
                      		</td>';
						echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
						echo '<td style="vertical-align: middle;"><a href="'.$view_live.'" title="preview">'.$n->survey_name.'</a></td>';
						echo '<td style="vertical-align: middle;">'.$status.'</td>';
						echo '<td align="center" style="vertical-align: middle;">
						<a href="'.$view_sub.'" title="Daftar Pertanyaan"><button class="btn btn-xs btn-info"><i class="fa fa-bars"></i> Daftar Pertanyaan</button></a>
			<a href="#" title="Edit" id="'.$info.'" class="edit_user"><button class="btn btn-xs btn-success"><i class="fa fa-edit"></i> Edit</button></a>
			<a href="#" title="Delete" id="'.$n->id_survey.'" class="del_user"><button class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i> Delete</button></a></td>';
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
	var url = "{{ URL('survey/hapus') }}";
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
	var id_survey = $('#id_survey').val();
	var survey_name = $('#survey_name').val();
	var status = $('#status').val();
	$('.survey_name_error').text('');
	$('.status_error').text('');

	if(survey_name <= 0 || survey_name == '') {
		$('.survey_name_error').text('Nama Survey harus diisi');
		return false;
	}
	if(status == '') {
		$('.status_error').text('Status harus dipilih');
		return false;
	}


	var dt = $('#form_users').serialize();
	var url = "{{ URL('survey/store') }}";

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
	$('.survey_name_error').text('');
	$('.status_error').text('');
	$('#id_survey').val('');
	$('#form_users').find("input[type=text], select").val("");
	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
    $("#title_frm").text("Add Survey");
	$('#frm_user').modal('show');
});
$(function() {
    $('#example88').dataTable({responsive: true});
});
$('.edit_user').click(function(){
	$('.survey_name_error').text('');
	$('.status_error').text('');
	$('#form_users').find("input[type=text], select").val("");
	var val = $(this).get(0).id;
	var dt = val.split('Þ');
	$('#id_survey').val(dt[0]);
	$('#survey_name').val(dt[1]);
	$('#status').val(dt[2]);

	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
    $("#title_frm").text("Edit Survey");
	$('#frm_user').modal('show');
});

</script>
@endsection
