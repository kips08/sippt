<?php 
$status_name = '';
$disabled = '';
if($survey->status <= 0){
	$status_name = "(Draft)";
	$disabled = 'disabled';
}
?>
@extends('layouts/app')
@section('title',$survey->survey_name)
@section('judul_utama',$survey->survey_name.''.$status_name)
@section('judul_sub','Preview')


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
	.callout{
		border-left:none;
	}
</style>




 <div class="box box-success">
 
<div class="box-body">
<div class='alert alert-info alert-dismissable' id="success-alert">
   
    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
    <div id="id_text"><b>Welcome</b></div>
</div>
<form name="frm_cat" id="frm_cat" method="post" accept-charset="utf-8" autocomplete="off">
{{ csrf_field() }}
<input type="hidden" name="survey_name" value="<?php echo $survey->survey_name;?>" />
<input type="hidden" name="id_survey" value="<?php echo $survey->id_survey;?>" />

    <?php
		$i=1;
		if(!empty($question)){
			foreach($question as $q){
				if($i % 2 == 0){
					echo '<div class="callout callout-info">';
				}else{
					echo '<div class="callout">';
				}
				echo '<h4>'.$i.'. '.$q->question.'</h4>';
				$info = '';
				echo '<input type="hidden" name="question[]" value="'.$q->id_question.'" />';
				echo '<input type="hidden" name="_question['.$q->id_question.']" value="'.$q->question.'" />';
				echo '<input type="hidden" name="_type['.$q->id_question.']" value="'.$q->question_type.'" />';
				if($q->question_type == 'checkbox' && count($choice) > 0){
					foreach($choice as $n){
						$info = '';
						if($n->id_question == $q->id_question){
							echo '<div class="checkbox" id="'.$info.'">
							<label><input type="checkbox" name="checkboxÞ'.$q->id_question.'[]" '.$disabled.' style="margin-left:15px; margin-right:5px;" value="'.$n->id_sqc.'">'.ucfirst($n->choice).'</label>
							</div>';
						}
					}
				}
				if($q->question_type == 'radiogroup' && count($choice) > 0){
					foreach($choice as $n){
						$info = '';
						if($n->id_question == $q->id_question){
							echo '<div class="radio" id="'.$info.'">
							<label><input type="radio" name="radiogroupÞ'.$q->id_question.'" '.$disabled.' value="'.$n->id_sqc.'" style="margin-left:15px; margin-right:5px;">'.ucfirst($n->choice).'</label>
							</div>';
						}
					}
				}
				if($q->question_type == 'comment'){
					echo ' <textarea name="commentÞ'.$q->id_question.'" class="form-control" rows="4" '.$disabled.' placeholder="'.$q->question.'"></textarea>';
				}
				
				echo '</div>';
				$i++;
			}
		}else{
			$disabled = 'disabled';
		}
	?>
</form>
<div class="box-footer" style="height:35px;">
	<div class="clearfix"></div>
	<div class="pull-right">
    	<a href="{{ url('/survey') }}" > <button type="button" class="btn btn-danger"><i class="glyphicon glyphicon-remove"></i> Kembali</button></a>	
		
		<!-- <button type="button" class="btn btn-success btn_save"><i class="glyphicon glyphicon-ok"></i> Save</button>		 -->
	</div>
</div>				
                

	
</div>

</div>
<script src="{{url('assets/theme_admin/js/plugins/datatables/jquery.dataTables.js')}}"></script>	
<script src="{{url('assets/theme_admin/js/plugins/datatables/dataTables.bootstrap.js')}}"></script>	
	
<script type="text/javascript">
$("#success-alert").hide();
$("input").attr("autocomplete", "off"); 
$('.btn_save').click(function(){
	var dt = $('#frm_cat').serialize();

	var url = "{{ URL('simpan_answer') }}";

	var redir = "{{ URL('home') }}"
	$.ajax({
		data:dt,
		type:'POST',
		url : url,
		success:function(response){
				
			if(response > 0){
				alert('Terima kasih sudah mengisi survey, respon anda sudah kami simpan.');
				window.location.replace(redir);
			}else{
				alert('Terima kasih sudah mengisi survey, respon anda sudah kami simpan');
				window.location.replace(redir);
			}
		}
	});
});
</script>
@endsection