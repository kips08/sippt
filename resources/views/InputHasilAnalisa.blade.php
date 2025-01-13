@extends('layouts/app')
@section('title','Input Hasil Analisa')
@section('judul_utama','Hasil Uji Parameter')
@section('judul_sub','Input Hasil')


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

<div class="modal fade" role="dialog" id="confirm_save">
          <div class="modal-dialog" style="width:400px">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>
                <h4 class="modal-title"><strong>Confirmation</strong></h4>
              </div>
			 
              <div class="modal-body">
				<h4 class="text-center">Simpan Hasil ? </h4>
				{{ csrf_field() }}
				<input type="hidden" id="save_res" value="">
              </div>
              <div class="modal-footer">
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
</div>

<div class="box-body">
	<div class='alert alert-info alert-dismissable' id="success-alert">
	   
	    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
	    <div id="id_text"><b>Welcome</b></div>
	</div>
	<div class="row">
		<div class="col-md-12">

			@if($selected_param->isNotEmpty())
				<form role="form" id="form_users" autocomplete="off">
						{{csrf_field()}}
						<input type="hidden" name="id_pengajuan" id="id_pengajuan" value="{{@$id_pengajuan}}">
				@foreach($selected_param as $s)
					<div class="row">
						<div class="col-md-6">
							<div class="form-group">
								<label>{{$s->kriteria_uji}}</label><span class="label label-danger pull-right kriteria_uji_error"></span>
	                  			<input type="text" id="hasil{{$s->id}}" name="hasil[{{$s->id_pengajuan}}][{{$s->id}}]" class="form-control" value="{{$s->hasil_analisa}}">
							</div>
						</div>
					</div>
				@endforeach
					<div class="row">
						<div class="col-md-6">
							<button type="button" class="btn btn-success pull-right" id="save">Save</button>               
						</div>
					</div>
				</form>
			@endif
		</div>		
	</div>
			
</div>

</div>
<script src="{{url('assets/theme_admin/js/plugins/datatables/jquery.dataTables.js')}}"></script>	
<script src="{{url('assets/theme_admin/js/plugins/datatables/dataTables.bootstrap.js')}}"></script>	
	
<script type="text/javascript">
$("#success-alert").hide();
$("input").attr("autocomplete", "off"); 
	
$('#save').click(function(){
	$('#confirm_save').modal({
		backdrop: 'static',
		keyboard: false
	});
	$("#confirm_save").modal('show');

	$('.yes_save').click(function(){
		$("#confirm_save").modal('hide');		
		var dt = $('#form_users').serialize();
		var url = "{{ URL('pengajuan/inputhasil/store') }}";
	$.ajax({
		data: dt,
		type:'POST',
		url : url,
		error:function(XMLHttpRequest){console.log(XMLHttpRequest)},
		success:function(response){
			console.log(response);
			if(response != 'taken'){
				
				$('#frm_user').modal('hide');
				$("#id_text").html('<b>Success,</b> Data telah disimpan');
				$("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
					$("#success-alert").alert('close');
					// location.reload();
					window.location = "{{url('pengajuan/list')}}";
				});								
			}
		}
	})
	});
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
	$('#frm_user').modal('show');
});
$(function() {               
    $('#example88').dataTable({});
});
$('.edit_user').click(function(){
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
	$('#frm_user').modal('show');
});

</script>
@endsection