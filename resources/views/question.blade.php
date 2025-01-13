@extends('layouts/app')
@section('title','Question')
@section('judul_utama','Question')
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
                  <label>Order Number</label><span class="label label-danger pull-right ord_numb_error"></span>
                  <input type="text" class="form-control" name="ord_numb" id="ord_numb" value="" placeholder="Order Number" autocomplete="off" />
                  <input type="hidden" value="" name="id_question" id="id_question">
                  <input type="hidden" value="" name="id_survey" id="id_survey">
				  <input type="hidden" value="radiogroup" name="ans_type" id="ans_type">
                </div>

               <div class="form-group">
                  <label>Question</label><span class="label label-danger pull-right question_error"></span>
                  <textarea name="question" id="question" class="form-control" style="width:100%;" rows="5"></textarea>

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
    <a href="#"><button class="btn btn-success add_user"><i class="fa fa-plus"></i> Add Question</button></a>
	<ol class="breadcrumb">
        <li><a href="{{ url('/survey') }}">Survey</a></li>
        <li class="active"><a>{{ $survey->survey_name }}</a></li>
      </ol>
</div>
<div class="card-body">
<div class='alert alert-info alert-dismissable' id="success-alert">

    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
    <div id="id_text"><b>Welcome</b></div>
</div>

	<table id="example88" class="table table-bordered table-striped">
		<thead><tr>
			<th style="text-align:center; width:4%">No.</th>
			<th style="text-align:center; width:43%">Question</th>
			<th style="text-align:center; width:15%">Question Type</th>
			<th style="text-align:center; width:15%">Order Number</th>

			<th style="text-align:center; width:33%">Action</th>
		</tr>
		</thead>
		<tbody>
			<?php
				$i =1;

				if(!empty($question)){
					foreach($question as $n){
						$info = '';
						$view_choice = '';
						$info = $n->id_question.'Þ'.$n->question.'Þ'.$n->order_number;
						$view_sub = URL('choice/'.$n->id_question);
						echo '<tr>';
						echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
						echo '<td style="vertical-align: middle;">'.$n->question.'</td>';
						echo '<td style="vertical-align: middle;">'.ucwords($n->question_type).'</td>';
						echo '<td style="vertical-align: middle;">'.$n->order_number.'</td>';
						$view_choice = '<button class="btn btn-xs btn-info" disabled><i class="fa fa-bars"></i> Daftar Choice</button>';
						if($n->question_type != 'comment'){
							$view_choice = '<a href="'.$view_sub.'" title="Daftar Choice"><button class="btn btn-xs btn-info"><i class="fa fa-bars"></i> Daftar Choice</button></a>';
						}
						echo '<td align="center" style="vertical-align: middle;">
						'.$view_choice.'
			<a href="#" title="Edit" id="'.$info.'" class="edit_user"><button class="btn btn-xs btn-success"><i class="fa fa-edit"></i> Edit</button></a>
			<a href="#" title="Delete" id="'.$n->id_question.'" class="del_user"><button class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i> Delete</button></a></td>';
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
	var url = "{{ URL('question/hapus') }}";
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
	var id_question	= $('#id_question').val();
	var ord_numb = $('#ord_numb').val();
	var ans_type = "radiogroup";
	var question = $('#question').val();
	$('.ord_numb_error').text('');
	$('.question_error').text('');

	if(ord_numb <= 0 || ord_numb == '') {
		$('.ord_numb_error').text('Order Number harus diisi');
		return false;
	}
	// if(ans_type <= 0 || ans_type == '') {
		// $('.ans_type_error').text('Answer type harus dipilih');
		// return false;
	// }
	if(question <= 0 || question == '') {
		$('.question_error').text('Question harus diisi');
		return false;
	}
	$('#id_survey').val('<?php echo $survey->id_survey;?>');

	var dt = $('#form_users').serialize();
	var url = "{{ URL('question/store') }}";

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
	$('.ord_numb_error').text('');
	$('.question_error').text('');
	$('#id_question').val('');
	$('#form_users').find("input[type=text], select").val("");
	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
    $("#title_frm").text("Add Question");
	$('#frm_user').modal('show');
});
$(function() {
    $('#example88').dataTable({});
});
$('.edit_user').click(function(){
	$('.ord_numb_error').text('');
	$('.question_error').text('');
	$('#form_users').find("input[type=text], select").val("");
	var val = $(this).get(0).id;
	var dt = val.split('Þ');
	$('#id_question').val(dt[0]);
	$('#question').val(dt[1]);
	$('#ord_numb').val(dt[2]);

	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
    $("#title_frm").text("Edit Question");
	$('#frm_user').modal('show');
});

 $('#ord_numb').keyup(function(event) {

  // format number
	$(this).val(function(index, value) {
		return value
		.replace(/\D/g, "")
		.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
	});
});
</script>
@endsection
