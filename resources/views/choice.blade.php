@extends('layouts/app')
@section('title','Choice')
@section('judul_utama','Choice')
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
			  <h4 class="modal-title">Add Choice</h4>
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
                  <input type="hidden" value="" name="id_choice" id="id_choice">
                </div>
				
               <div class="form-group">
                  <label>Choice</label><span class="label label-danger pull-right choice_error"></span>
                  <textarea name="choice" id="choice" class="form-control" style="width:100%;" rows="5"></textarea>
                  
                </div>
               
                 
                </div>
				
				</form>

              </div>
              <div class="modal-footer" style="margin-top:1px;">
                <button type="button" class="btn btn-warning" data-dismiss="modal">Cancel</button>  
                       
                <button type="button" class="btn btn-success yes_save">Save</button>               
              </div>
            </div>
            <!-- /.modal-content -->
          </div>
          <!-- /.modal-dialog -->
</div>


 <div class="box box-success">
 <div class="box-header">
    <a href="#"><button class="btn btn-success add_user"><i class="fa fa-plus"></i> Add Choices</button></a>

</div>
<div class="box-body">
<div class='alert alert-info alert-dismissable' id="success-alert">
   
    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
    <div id="id_text"><b>Welcome</b></div>
</div>
<div class="callout callout-info">
                <h4>{{ $question->order_number.'. '.$question->question }}</h4>
				<?php 
					if(count($choice) > 0){
						foreach($choice as $n){
							$info = '';
							$info = $n->id_sqc.'Þ'.$n->choice.'Þ'.$n->order_number;
							if($question->question_type == 'checkbox'){
								echo '<div class="checkbox edit_user" id="'.$info.'">
								<label><input type="checkbox" disabled name="'.$question->id_question.'Þ'.$n->order_number.'" style="margin-left:15px; margin-right:5px;" value="'.$n->choice.'">'.ucfirst($n->choice).' ('.$n->order_number.')</label>
								</div>';
							}
							if($question->question_type == 'radiogroup'){
								echo '<div class="radio edit_user" id="'.$info.'">
								<label><input type="radio" disabled name="'.$question->id_question.'" value="'.$n->choice.'" style="margin-left:15px; margin-right:5px;">'.ucfirst($n->choice).' ('.$n->order_number.')</label>
								</div>';
							}
						}
					}else{
						echo '<p>No Choice</p>';
					}
					
				?>
                
              </div>
	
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
	var id = $('#id_choice').val();
	var url = "{{ URL('choice/hapus') }}";	
	$.ajax({
		data : {id_user : id, _token: "{{ csrf_token() }}",},
		url : url,
		type : "POST",
		success:function(response){
			$('#frm_user').modal('hide');
			$("#id_text").html('<b>Success,</b> Data telah dihapus');
			$("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
				$("#success-alert").alert('close');
				location.reload();
			});			
		}
	});
	
});



$('.yes_save').click(function(){
	var id_choice	= $('#id_question').val();
	var choice = $('#question').val();	
	var ord_numb = $('#ord_numb').val();	
	$('.ord_numb_error').text('');
	$('.choice_error').text('');		
	if(ord_numb <= 0 || ord_numb == '') {
		$('.ord_numb_error').text('Order Number harus diisi');
		return false;
	}
	
	if(choice <= 0 || choice == '') {
		$('.choice_error').text('Choice harus diisi');
		return false;
	}
	$('#id_question').val('<?php echo $question->id_question;?>');
	
	var dt = $('#form_users').serialize();
	var url = "{{ URL('choice/store') }}";
	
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
		},
		error:function(response){
			alert(response);
		}
	})
});

$('.add_user').click(function(){
	$('.ord_numb_error').text('');
	$('.question_error').text('');	
	$('#id_choice').val('');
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
	$('.ord_numb_error').text('');
	$('.question_error').text('');	
	$('#form_users').find("input[type=text], select").val("");
	var val = $(this).get(0).id;
	var dt = val.split('Þ');
	$('#id_choice').val(dt[0]);
	$('#choice').val(dt[1]);
	$('#ord_numb').val(dt[2]);
	
	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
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