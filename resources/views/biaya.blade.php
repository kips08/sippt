@extends('layouts/app')
@section('title','Kelola Biaya')
@section('judul_utama','Kelola Biaya')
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
              {{-- <h4 class="modal-title">Add Biaya</h4> --}}
              <h4 class="modal-title"><p id="title_frm">Add Biaya</p></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>

              </div>

              <div class="modal-body" style="padding-bottom:2px;">

				<form role="form" id="form_users" autocomplete="off">
					{{ csrf_field() }}
                	<!-- text input -->

					<div class="row">
						<div class="form-group">
                  			<label>Nama Biaya</label><span class="label label-danger pull-right biaya_error">
                  			</span>
                  			<input type="text" class="form-control" name="nama_biaya" id="nama_biaya" value="" placeholder="Nama Biaya" autocomplete="off" />
                  			<input type="hidden" value="" name="id_biaya" id="id_biaya">
                		</div>

               			<div class="form-group">
                  			<label>Nominal</label><span class="label label-danger pull-right nominal_error">
                  			</span>
                  			<input type="text" class="form-control" name="nominal" id="nominal" value="" placeholder="Nominal" autocomplete="off" />
                		</div>

                		<div class="form-group">
                  			<label>Satuan Kerja</label><span class="label label-danger pull-right satker_error">
                  			</span>
                  			<select name="satker" id="satker" class="form-control">
                  				@if($satker->isNotEmpty())
	                  				@foreach($satker as $s)
	                  					<option value="{{$s->id_satker}}">{{$s->nama_satker}}</option>
	                  				@endforeach
	                  			@endif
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


 <div class="box box-success">
 <div class="box-header">
    <a href="#"><button class="btn btn-success add_user"><i class="fa fa-plus"></i> Add Biaya</button></a>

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
			<th style="text-align:center; width:5%">No.</th>
			<th style="text-align:center; width:30%">Satuan Kerja</th>
			<th style="text-align:center; width:15%">Nama Biaya</th>
			<th style="text-align:center; width:20%">Nominal</th>

			<th style="text-align:center; width:15%">Action</th>
		</tr>
		</thead>
		<tbody class="pos-rel">
			<?php
				$i =1;
				if($biaya->isNotEmpty()){
					foreach($biaya as $n){
						$info = '';

						$info = $n->id.'Þ'.$n->nama_biaya.'Þ'.$n->nominal.'Þ'.$n->id_satker.'Þ'.$n->nama_satker;

						echo '<tr>';
						echo '<td class="td-toggle-details pos-rel">
                       			<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
                      		</td>';
						echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
						echo '<td style="vertical-align: middle;">'.$n->nama_satker.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->nama_biaya.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->nominal.'</td>';

						echo '<td align="center" style="vertical-align: middle;">

			<a href="#" title="Edit" id="'.$info.'" class="edit_user"><button class="btn btn-xs btn-success"><i class="fa fa-edit"></i> Edit</button></a>
			<a href="#" title="Delete" id="'.$n->id.'" class="del_user"><button class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i> Delete</button></a></td>';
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
	var url = "{{ URL('kelola-biaya/delete') }}";
	$.ajax({
		data : {id : id, _token: "{{ csrf_token() }}",},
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
	var id_biaya 	= $('#id_biaya').val();
	var nama_biaya 	= $('#nama_biaya').val();
	var nominal 	= $('#nominal').val();
	$('.biaya_error').text('');
	$('.nominal_error').text('');
	$('.satker_error').text('');

	if(nama_biaya <= 0 || nama_biaya == '') {
		$('.biaya_error').text('Nama Biaya harus diisi');
		return false;
	}
	if(nominal <= 0 || nominal == '') {
		$('.nominal_error').text('Nominal harus diisi');
		return false;
	}
	if(satker <= 0 || satker == '') {
		$('.satker_error').text('Harus Pilih Satuan Kerja');
		return false;
	}

	var dt = $('#form_users').serialize();
	var url = "{{ URL('kelola-biaya') }}";

	$.ajax({
		data:dt,
		type:'POST',
		url : url,
		success:function(response){
			console.log(response);
			if(response > 0){

				$('#frm_user').modal('hide');
				$("#id_text").html('<b>Success,</b> Data telah disimpan');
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
	$('.biaya_error').text('');
	$('.nominal_error').text('');
	$('.satker_error').text('');
	$('#id_biaya').val('');
	$('#form_users').find("input[type=text], select").val("");
	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
    $("#title_frm").text("Add Biaya");
	$('#frm_user').modal('show');
});
$(function() {
    $('#example88').dataTable({responsive: true});
});
$('.edit_user').click(function(){
	$('.biaya_error').text('');
	$('.nominal_error').text('');
	$('.satker_error').text('');
	$('#form_users').find("input[type=text], select").val("");
	var val = $(this).get(0).id;
	var dt = val.split('Þ');
	$('#id_biaya').val(dt[0]);
	$('#nama_biaya').val(dt[1]);
	$('#nominal').val(dt[2]);
	$('#satker').val(dt[3]);

	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
    $("#title_frm").text("Edit Biaya");
	$('#frm_user').modal('show');
});

</script>
@endsection
