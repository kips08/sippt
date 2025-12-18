@extends('layouts/app')
@section('title','TTD ')
@section('judul_utama','TTD ')
@section('judul_sub','List')


@section('isi')
<link rel="stylesheet" href="{{url('lte/plugins/select2/css/select2.min.css')}}">
<link rel="stylesheet" href="{{url('lte/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css')}}">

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
	canvas {
		border: 1px solid #ccc;
		border-radius: 0.5rem;
		width: 100%;
		height: 150px;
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

<div class="modal fade" role="dialog" id="frm_user" style="overflow:hidden;">
          <div class="modal-dialog" style="width:400px">
            <div class="modal-content">
              <div class="modal-header">
               <h4 class="modal-title"><p id="title_frm"></p></h4>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>

              </div>

              <div class="modal-body" style="padding-bottom:2px;">
				<form role="form" id="form_users" autocomplete="off"  enctype="multipart/form-data">
				{{ csrf_field() }}
                <!-- text input -->

				<div class="row">

               <div class="form-group" style="width: 100%;">
                  <label>Nama</label><span class="label label-danger pull-right nama_error"></span>
				  <select class="form-control select2" name="user_id" id="user_id">
		              	<option value="" disabled selected>--Pilih User--</option>
		                  	@if(!empty($users))
		                  		@foreach($users as $u)
		                  			<option value="{{$u->id}}">{{$u->name}} - {{$u->nama_level}}</option>
		                  		@endforeach
		                  	@endif
		            </select>
                  <input type="hidden" class="form-control" name="nama" id="nama" value="" placeholder="Nama" autocomplete="off" />
                </div>

               <div class="form-group" style="width: 100%;display:none;">
                  <label>NIP</label><span class="label label-danger pull-right nip_error"></span>
                  <input type="text" class="form-control" name="nip" id="nip" value="" placeholder="NIP" autocomplete="off" />
                </div>

                <div class="form-group">
		            <label>Satuan Kerja</label><span class="label label-danger pull-right nama_satker_error"></span>
		            <select class="form-control" name="id_satker" id="id_satker">
		              	<option value="" disabled selected>--Pilih Satuan Kerja--</option>
		                  	@if(!empty($satker))
		                  		@foreach($satker as $s)
		                  			<option value="{{$s->id_satker}}">{{$s->kode_satker}} - {{$s->nama_satker}}</option>
		                  		@endforeach
		                  	@endif
		            </select>
		        </div>

			   <div class="form-group" style="width: 100%;">
                  <label>Jabatan</label><span class="label label-danger pull-right jabatan_error"></span>
                  <input type="text" class="form-control" name="jabatan" id="jabatan" value="" placeholder="Jabatan" autocomplete="off" />
	
                  <label>Jabatan Inggris</label><span class="label label-danger pull-right jabatan_inggris_error"></span>
                  <input type="text" class="form-control" name="jabatan_inggris" id="jabatan_inggris" value="" placeholder="Jabatan_inggris" autocomplete="off" />

                  <label style="display:none">TTD</label><span class="label label-danger pull-right ttd_error"></span>
                  <canvas id="canvas" class="canvas" style="display:none"></canvas>
				  <button onclick="javascript:clearArea();return false;"class="btn btn-danger" id="clear" style="display:none">
						<span class="fas fa-eraser"></span>
						Clear
					</button>
                </div>

                </div>

				
			</div>
			<div class="modal-footer" style="margin-top:1px;">
				<input type="hidden" name="id" id="id">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success yes_save">Save</button>
			</div>
		</form>
		</div>
            <!-- /.modal-content -->
          </div>
          <!-- /.modal-dialog -->
</div>


 <div class="box box-success">
 <div class="box-header">
    <a href="#"><button class="btn btn-success add_user"><i class="fa fa-plus"></i> Add ttd </button></a>

</div>
<div class="card-body">
<div class='alert alert-info alert-dismissable' id="success-alert" style="display: none;">

    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
    <div id="id_text"><b>Welcome</b></div>
</div>
	<div class="table-responsive">
	<table id="example88" class="table table-bordered table-striped" style="width: 100%;">
		<thead>
			<tr>			
			<th class="td-toggle-details border-0 bgc-white shadow-sm"></th>                 
			<th style="text-align:center; width:5%">No.</th>
			<th style="text-align:center; width:20%">Nama</th>
			<th style="text-align:center; width:15%">Satuan Kerja</th>
			<th style="text-align:center; width:15%">Jabatan</th>
			<th style="text-align:center; width:15%">Jabatan Inggris</th>
			<th style="text-align:center; width:15%">Action</th>
		</tr>
		</thead>
		<tbody class="pos-rel">
			<?php
				$i =1;

				if(!empty($ttd)){
					foreach($ttd as $n){
						$info = '';

						$info = $n->id.'Þ'.$n->nama.'Þ'.$n->nip.'Þ'.$n->id_satker.'Þ'.$n->jabatan.'Þ'.$n->jabatan_inggris.'Þ'.$n->user_id;

						echo '<tr>';
						echo '<td class="td-toggle-details pos-rel">
                       			<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
                      		</td>';
						echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
						echo '<td style="vertical-align: middle;">'.$n->nama.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->nama_satker.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->jabatan.'</td>'; //<img src="'.$n->ttd.'" alt="">
						echo '<td style="vertical-align: middle;">'.$n->jabatan_inggris.'</td>'; //<img src="'.$n->ttd.'" alt="">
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


<script src="{{url('lte/plugins/select2/js/select2.full.min.js')}}"></script>
<script type="text/javascript">

$('.select2').select2();

$("#success-alert").hide();
$("input").attr("autocomplete", "off");

	const canvas = document.getElementById('canvas');
	const context = canvas.getContext('2d');
	let isDrawing = false;
	let x = 0;
	let y = 0;
	var offsetX;
	var offsetY;

function startup() {
  canvas.addEventListener('touchstart', handleStart);
  canvas.addEventListener('touchend', handleEnd);
  canvas.addEventListener('touchcancel', handleCancel);
  canvas.addEventListener('touchmove', handleMove);
  canvas.addEventListener('mousedown', (e) => {
    x = e.offsetX;
    y = e.offsetY;
    isDrawing = true;
  });

  canvas.addEventListener('mousemove', (e) => {
    if (isDrawing) {
      drawLine(context, x, y, e.offsetX, e.offsetY);
      x = e.offsetX;
      y = e.offsetY;
    }
  });

  canvas.addEventListener('mouseup', (e) => {
    if (isDrawing) {
      drawLine(context, x, y, e.offsetX, e.offsetY);
      x = 0;
      y = 0;
      isDrawing = false;
    }
  });
}

document.addEventListener("DOMContentLoaded", startup);

const ongoingTouches = [];

function handleStart(evt) {
  evt.preventDefault();
  const touches = evt.changedTouches;
  offsetX = canvas.getBoundingClientRect().left;
  offsetY = canvas.getBoundingClientRect().top;
  for (let i = 0; i < touches.length; i++) {
    ongoingTouches.push(copyTouch(touches[i]));
  }
}

function handleMove(evt) {
  evt.preventDefault();
  const touches = evt.changedTouches;
  for (let i = 0; i < touches.length; i++) {
    const color = "black";
    const idx = ongoingTouchIndexById(touches[i].identifier);
    if (idx >= 0) {
      context.beginPath();
      context.moveTo(ongoingTouches[idx].clientX - offsetX, ongoingTouches[idx].clientY - offsetY);
      context.lineTo(touches[i].clientX - offsetX, touches[i].clientY - offsetY);
      context.lineWidth = 3;
      context.strokeStyle = color;
      context.lineJoin = "round";
      context.closePath();
      context.stroke();
      ongoingTouches.splice(idx, 1, copyTouch(touches[i]));  // swap in the new touch record
    }
  }
}

function handleEnd(evt) {
  evt.preventDefault();
  const touches = evt.changedTouches;
  for (let i = 0; i < touches.length; i++) {
    const color = "black";
    let idx = ongoingTouchIndexById(touches[i].identifier);
    if (idx >= 0) {
      context.lineWidth = 3;
      context.fillStyle = color;
      ongoingTouches.splice(idx, 1);  // remove it; we're done
    }
  }
}

function handleCancel(evt) {
  evt.preventDefault();
  const touches = evt.changedTouches;
  for (let i = 0; i < touches.length; i++) {
    let idx = ongoingTouchIndexById(touches[i].identifier);
    ongoingTouches.splice(idx, 1);  // remove it; we're done
  }
}

function copyTouch({ identifier, clientX, clientY }) {
  return { identifier, clientX, clientY };
}

function ongoingTouchIndexById(idToFind) {
  for (let i = 0; i < ongoingTouches.length; i++) {
    const id = ongoingTouches[i].identifier;
    if (id === idToFind) {
      return i;
    }
  }
  return -1;    // not found
}

function drawLine(context, x1, y1, x2, y2) {
  context.beginPath();
  context.strokeStyle = "black";
  context.lineWidth = 3;
  context.lineJoin = "round";
  context.moveTo(x1, y1);
  context.lineTo(x2, y2);
  context.closePath();
  context.stroke();
}

function clearArea() {
    context.setTransform(1, 0, 0, 1, 0, 0);
    context.clearRect(0, 0, context.canvas.width, context.canvas.height);
}

$(document).on('click', '.del_user', function (e) {
	e.preventDefault();
	e.stopPropagation();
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
	var url = "{{ URL('ttd/hapus') }}";
	$.ajax({
		data : {id_del : id, _token: "{{ csrf_token() }}",},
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
	var id	= $('#id').val();
	var nama = $('#nama').val();
	// var nip = $('#nip').val();
	var id_satker = $('#id_satker').val();
	var jabatan = $('#jabatan').val();
	var jabatan_inggris = $('#jabatan_inggris').val();
	var user_id = $('#user_id').val();
	var ttd = canvas.toDataURL("image/png").replace("image/png", "image/octet-stream");
	
	$('.nama_error').text('');
	$('.ttd_error').text('');

	if(nama <= 0 || nama == '') {
		$('.nama_error').text('Nama harus diisi');
		return false;
	}

	var dt = $('#form_users').serialize();
	var url = "{{ URL('ttd/store') }}";

	$.ajax({
		data:{
        	"_token": "{{ csrf_token() }}",
			id : id,
			nama : nama,
			// nip : nip,
			id_satker : id_satker,
			jabatan : jabatan,
			jabatan_inggris : jabatan_inggris,
			user_id : user_id,
			ttd : ttd
		},
		type:'POST',
		url : url,
		success:function(response){
			if(response == 'taken'){
				$('.kode_lab_error').text('ttd sudah digunakan');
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
	$('.kode_lab_error').text('');
	$('.nama_error').text('');
	$('.ket_error').text('');
	$('#id').val('');
	$('#form_users').find("input[type=text], select").val("");
	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
    $("#title_frm").text("Add ttd ");
	$('#frm_user').modal('show');
});
$(function() {
    $('#example88').dataTable({responsive: true});
});
$(document).on('click', '.edit_user', function (e) {
	e.preventDefault();
	e.stopPropagation();
	$('.kode_lab_error').text('');
	$('.nama_error').text('');
	$('#form_users').find("input[type=text], select").val("");
	var val = $(this).get(0).id;
	var dt = val.split('Þ');
	$('#id').val(dt[0]);
	$('#nama').val(dt[1]);
	// $('#nip').val(dt[2]);
	$('#id_satker').val(dt[3]);
	$('#jabatan').val(dt[4]);
	$('#jabatan_inggris').val(dt[5]);
	$('#user_id').val(dt[6]).change();

	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
    $("#title_frm").text("Edit ttd ");
	$('#frm_user').modal('show');
});

$("#user_id").on("change",function(){
	var tampung = $(this).find('option:selected').text();
	var split = tampung.split(' - ');
	$('#nama').val(split[0]);
});
</script>
@endsection
