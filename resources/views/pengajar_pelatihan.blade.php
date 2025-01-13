@extends('layouts/app')
@section('title','Pengajar Pelatihan')
@section('judul_utama','Pengajar Pelatihan')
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
<div class="modal fade" role="dialog" id="frm_user">
          <div class="modal-dialog" style="width:400px">
            <div class="modal-content">
              <div class="modal-header">
			   <h4 class="modal-title"><strong>Edit </strong></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>
              </div>

              <div class="modal-body">
			  		<form role="form" id="form_users" autocomplete="off">
					{{ csrf_field() }}
                	<!-- text input -->
					<div class="row">
						<div class="form-group">
                  			<label>Pengajar</label><span class="label label-danger pull-right biaya_error">
                  			</span>
                  			<input type="text" class="form-control" name="user_id" id="user_id" value="" placeholder="pengajar" autocomplete="off" />
                  			<input type="hidden" value="" name="id" id="id">
                		</div>

               			<div class="form-group">
                  			<label>Keahlian</label><span class="label label-danger pull-right nominal_error">
                  			</span>
                  			<input type="text" class="form-control" name="keahlian" id="keahlian" value="" placeholder="Keahlian" autocomplete="off" />
                		</div>
                	</div>
				</form>
				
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

<div class="modal fade" role="dialog" id="frm_view">
          <div class="modal-dialog" style="width:600px">
            <div class="modal-content">
              <div class="modal-header">
             
              <h4 class="modal-title"><p id="title_frm">List Materi</p></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>

              </div>

              <div class="modal-body" style="padding-bottom:2px;">

				<form role="form" id="form_users" autocomplete="off">
					{{ csrf_field() }}
                	<!-- text input -->
                    <input type="hidden" value="" name="id" id="id">
					<div class="row">						
                		<div class="form-group">
                  			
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

<div class="modal fade" role="dialog" id="frm_materi">
          <div class="modal-dialog" style="width:400px">
            <div class="modal-content">
              <div class="modal-header">
             
              <h4 class="modal-title">Pilih Materi Pelatihan<p id="title_frm"></p></h4>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>

              </div>

              <div class="modal-body" style="padding-bottom:2px;">

				<form role="form" id="form_materi" autocomplete="off">
					{{ csrf_field() }}
                	<!-- text input -->
                    <input type="hidden" value="" name="id2" id="id2">
					<div class="row">						
                		<div class="form-group">
                  			<label>Pilih Materi</label><span class="label label-danger pull-right satker_error">
                  			</span>
                  			<select name="id_materi" id="id_materi" class="form-control">
                  				@if($materi->isNotEmpty())
	                  				@foreach($materi as $s)
	                  					<option value="{{$s->id}}">{{$s->jenis_pelatihan}}</option>
	                  				@endforeach
	                  			@endif
                  			</select>
                		</div>
                	</div>
				</form>

              </div>
              <div class="modal-footer" style="margin-top:1px;">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success yes_materi">Save</button>
              </div>
            </div>
            <!-- /.modal-content -->
          </div>
          <!-- /.modal-dialog -->
</div>

 <div class="box box-success">
<div class="card-body">
<div class='alert alert-info alert-dismissable' id="success-alert" style="display: none;">

<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
    <div id="id_text"><b>Welcome</b></div>
</div>
	<div class="table-responsive">
	<table id="example88" class="table table-bordered table-striped">
		<thead><tr>
		<th class="td-toggle-details border-0 bgc-white shadow-sm"></th>                 
			<th style="text-align:center; width:5%">No.</th>
			<th style="text-align:center; width:15%">Nama Pengajar</th>
			<th style="text-align:center; width:30%">Keahlian</th>
			<th style="text-align:center; width:25%">Materi</th>			
			<th style="text-align:center; width:15%">Action</th>
		</tr>
		</thead>
		<tbody class="pos-rel">
			<?php
				$i =1;
				if($pengajar->isNotEmpty()){
					foreach($pengajar as $n){
						$info = '';
						$info = $n->id.'Þ'.$n->user_id.'Þ'.$n->keahlian.'Þ'.$n->materi_id.'Þ'.$n->id_satker;
			            $lampiran = DB::table('tbl_materi_pelatihan')    		       
    		           ->join('tbl_mpelatihan', 'tbl_mpelatihan.id', '=', 'tbl_materi_pelatihan.id_materi')->where('id_pengajar',$n->id)->first(); 
					  //  dd($lampiran->jenis_pelatihan);			
						echo '<tr>';
						echo '<td class="td-toggle-details pos-rel">
                       			<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
                      		</td>';
						echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
						echo '<td style="vertical-align: middle;">'.$n->user_id.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->keahlian.'</td>';
						echo '<td style="vertical-align: middle;">										<p><button type="button" id="'.$info.'" class="btn btn-success pull-left inputmateri"><i class="fa fa-plus fa-lg"></i></button>					
						'.$lampiran->jenis_pelatihan.'</p></td>';					
						echo '<td align="center" style="vertical-align: middle;">
							<a href="#" title="Edit" id="'.$info.'" class="edit"><button class="btn btn-xs btn-success"><i class="fa fa-edit"></i> Edit</button></a>
			</td>';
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

$('.viewmat').click(function(){
	var val = $(this).get(0).id;
	var dt = val.split('Þ');
	$('#id').val(dt[0]);
	//alert(dt[0]);
	$('#user_id').val(dt[1]);
	$('#del_id').val(val);
	$('#frm_view').modal({
		backdrop: 'static',
		keyboard: false
	});
	$("#frm_view").modal('show');
});

$('.yes_materi').click(function(){
	var id 	= $('#id').val();	
	var id_materi 	= $('#id_materi').val();
	var dt = $('#form_materi').serialize();
	//alert(dt);
	var url = "{{ URL('update-pengajar') }}";

	$.ajax({
		data:dt,
		type:'POST',
		url : url,
		success:function(response){
			console.log(response);
			if(response > 0){

				$('#frm_user').modal('hide');
				$("#id_text").html('<b>Success,</b> Data telah diupdate');
				$("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
					$("#success-alert").alert('close');
					location.reload();
				});
			}
		},
		error:function(XMLHttpRequest){
			console.log(XMLHttpRequest);
		}
	})
});

$('.add_user').click(function(){
	$('.id_satker').text('');	
	$('.satker_error').text('');
	$('#id_biaya').val('');
	$('#form_users').find("input[type=text], select").val("");
	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
    $("#title_frm").text("Add Pengajar");
	$('#frm_user').modal('show');
});
$(function() {
    $('#example88').dataTable({responsive: true});
});
$('.inputmateri').click(function(){
	$('.id_satker').text('');
	$('#form_users').find("input[type=text], select").val("");
	var val = $(this).get(0).id;
	var dt = val.split('Þ');
	$('#id2').val(dt[0]);
	$('#materi').val(dt[1]);

	$('#frm_materi').modal({
		backdrop: 'static',
		keyboard: false
	});
    $("#title_frm").text("Edit Pengajar");
	$('#frm_materi').modal('show');
});

$('.edit').click(function(){
	$('.id_satker').text('');
	$('#form_users').find("input[type=text], select").val("");
	var val = $(this).get(0).id;
	var dt = val.split('Þ');
	//alert(dt[0]);
	$('#id').val(dt[0]);
	$('#user_id').val(dt[1]);
	$('#keahlian').val(dt[2]);
	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
    $("#title_frm").text("Edit Pengajar");
	$('#frm_user').modal('show');
});

</script>
@endsection
