@extends('layouts/app')
@section('title','Hasil Survey')
@section('judul_utama','Hasil Survey')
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

<div class="modal fade" role="dialog" id="frm_user">
          <div class="modal-dialog" style="width:400px">
            <div class="modal-content">
              <div class="modal-header">
               <h4 class="modal-title"><p id="title_frm"></p></h4>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>

              </div>

              <div class="modal-body" style="padding-bottom:2px;">
			  <!-- <form action="" ></form> -->
				<form role="form" id="form_users" autocomplete="off"  enctype="multipart/form-data">
				{{ csrf_field() }}
                <!-- text input -->

				<div class="row">

               <!-- <div class="form-group" style="width: 100%;">
                  <label>Nama</label><span class="label label-danger pull-right nama_error"></span>
				  <select class="form-control" name="user_id" id="user_id">
		              	<option value="" disabled selected>--Pilih User--</option>
		                  	@if(!empty($users))
		                  		@foreach($users as $u)
		                  			<option value="{{$u->id}}">{{$u->name}}</option>
		                  		@endforeach
		                  	@endif
		            </select>
                  <input type="hidden" class="form-control" name="nama" id="nama" value="" placeholder="Nama" autocomplete="off" />
                </div> -->

               <!-- <div class="form-group" style="width: 100%;display:none;">
                  <label>NIP</label><span class="label label-danger pull-right nip_error"></span>
                  <input type="text" class="form-control" name="nip" id="nip" value="" placeholder="NIP" autocomplete="off" />
                </div> -->

                <!-- <div class="form-group">
		            <label>Satuan Kerja</label><span class="label label-danger pull-right nama_satker_error"></span>
		            <select class="form-control" name="id_satker" id="id_satker">
		              	<option value="" disabled selected>--Pilih Satuan Kerja--</option>
		                  	@if(!empty($satker))
		                  		@foreach($satker as $s)
		                  			<option value="{{$s->id_satker}}">{{$s->kode_satker}} - {{$s->nama_satker}}</option>
		                  		@endforeach
		                  	@endif
		            </select>
		        </div> -->

			   <div class="form-group" style="width: 100%;">
					<label>Passphrase</label><span class="label label-danger pull-right passphrase_error"></span>
						<div class="input-group mb-3">
						<input type="password" class="form-control" name="passphrase" id="passphrase" placeholder="Passphrase" autocomplete="off" >
						<span class="input-group-text"><i class="fa fa-eye"></i></span>
					</div>
	
                  <!-- <label>File</label><span class="label label-danger pull-right jabatan_inggris_error"></span>
                  <input type="file" class="form-control" name="file" id="file"/> -->

                  <!-- <label style="display:none">TTD</label><span class="label label-danger pull-right ttd_error"></span>
                  <canvas id="canvas" class="canvas" style="display:none"></canvas>
				  <button onclick="javascript:clearArea();return false;"class="btn btn-danger" id="clear" style="display:none">
						<span class="fas fa-eraser"></span>
						Clear
					</button> -->
                </div>

                </div>

				
			</div>
			<div class="modal-footer" style="margin-top:1px;">
				<input type="hidden" name="id" id="id">
                <!-- <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button> -->
                <!-- <button type="submit" class="btn btn-success">Kirim</button> -->
                <button type="button" class="btn btn-success yes_save">Kirim</button>
			</div>
		</form>
		</div>
            <!-- /.modal-content -->
          </div>
          <!-- /.modal-dialog -->
</div>



 <div class="box box-success">
 <div class="box-header">
    <!-- <a href="#"><button class="btn btn-success add_user"><i class="fa fa-plus"></i> Add ttd </button></a> -->

</div>
<div class="card-body">
<div class='alert alert-info alert-dismissable' id="success-alert" style="display: none;">

    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
    <div id="id_text"><b>Welcome</b></div>
</div>

	<form method="get" id="form1" name="form1" action="{{ url('survey-hasil') }}">
		<div class="form-group row">
			<div class="col-md-2">
				<label for="tgl1" class="mb-0">
					Tanggal
				</label>
			</div>
			<div class="col-md-6">
				<div class="input-group">
				<input class="form-control tgl datepicker" name="tgl1" id="tgl1" placeholder="Tgl Mulai"  type="text" value="{{$tgl1}}" > 
				<span class="input-group-text">s/d</span>
				<input class="form-control tgl datepicker" name="tgl2" id="tgl2" placeholder="Tgl Selesai"  type="text"  value="{{$tgl2}}" > 
				</div>
			</div>
		</div>
		<div class="row ml-1">
			<button class="btn btn-outline-primary" type="submit" id="btnFilter">
				<i class="fa fa-search mr-1"></i>
				Filter
			</button>

			<a href="{{ url('survey-hasil-cetak')}}" target="_blank" class="btn btn-success ml-1"><i class="fa fa-file-excel mr-1"></i>Excel</a>
		</div>
	</form>

	<div class="table-responsive">
		<table id="example88" class="table table-bordered table-striped" style="width: 100%;">
			<thead>
				<tr>			
				<th class="td-toggle-details border-0 bgc-white shadow-sm"></th>                 
				<th style="text-align:center; width:5%">No</th>
				<th style="text-align:center; width:20%">Satuan kerja</th>
				<th style="text-align:center; width:20%">Nama</th>
				<th style="text-align:center; width:20%">No Order</th>
				<th style="text-align:center; width:20%">Tanggal Order</th>
				<th style="text-align:center; width:20%">Tanggal Survey</th>
				<th style="text-align:center; width:15%">Aksi</th>
			</tr>
			</thead>
			<tbody class="pos-rel">
				<?php
					$i =1;

					if(!empty($survey)){
						foreach($survey as $n){
							$info = '';

							echo '<tr>';
							echo '<td class="td-toggle-details pos-rel">
									<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
								</td>';
							echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
							echo '<td style="vertical-align: middle;">'.$n->nama_satker.'</td>';
							echo '<td style="vertical-align: middle;">'.$n->name.'</td>';
							echo '<td style="vertical-align: middle;">'.$n->no_berita_acara.'</td>';
							echo '<td style="vertical-align: middle;">'.date('d-m-Y h:i:s',strtotime($n->created_at)).'</td>';
							echo '<td style="vertical-align: middle;">'.date('d-m-Y h:i:s',strtotime($n->survey_date)).'</td>';
							echo '<td align="center" style="vertical-align: middle;">'.
								'<a href="survey-hasil/'.$n->id_answer.'" class="btn btn-success btn-xs"><i class="fa fa-eye"></i></a>'
							.'</td>';
							echo '</tr>';
							
						}
					}
				?>
			</tbody>

		</table>
	</div>
	
</div>

</div>

<link href="{{url('assets/datetimepicker/jquery.datetimepicker.css')}}" rel="stylesheet" type="text/css" />
<script src="{{url('assets/datetimepicker/jquery.datetimepicker.js')}}"></script>

<script type="text/javascript">
$("#success-alert").hide();
$("input").attr("autocomplete", "off");

	// const canvas = document.getElementById('canvas');
	// const context = canvas.getContext('2d');
	// let isDrawing = false;
	// let x = 0;
	// let y = 0;
	// var offsetX;
	// var offsetY;

// function startup() {
//   canvas.addEventListener('touchstart', handleStart);
//   canvas.addEventListener('touchend', handleEnd);
//   canvas.addEventListener('touchcancel', handleCancel);
//   canvas.addEventListener('touchmove', handleMove);
//   canvas.addEventListener('mousedown', (e) => {
//     x = e.offsetX;
//     y = e.offsetY;
//     isDrawing = true;
//   });

//   canvas.addEventListener('mousemove', (e) => {
//     if (isDrawing) {
//       drawLine(context, x, y, e.offsetX, e.offsetY);
//       x = e.offsetX;
//       y = e.offsetY;
//     }
//   });

//   canvas.addEventListener('mouseup', (e) => {
//     if (isDrawing) {
//       drawLine(context, x, y, e.offsetX, e.offsetY);
//       x = 0;
//       y = 0;
//       isDrawing = false;
//     }
//   });
// }

// document.addEventListener("DOMContentLoaded", startup);

// const ongoingTouches = [];

// function handleStart(evt) {
//   evt.preventDefault();
//   const touches = evt.changedTouches;
//   offsetX = canvas.getBoundingClientRect().left;
//   offsetY = canvas.getBoundingClientRect().top;
//   for (let i = 0; i < touches.length; i++) {
//     ongoingTouches.push(copyTouch(touches[i]));
//   }
// }

// function handleMove(evt) {
//   evt.preventDefault();
//   const touches = evt.changedTouches;
//   for (let i = 0; i < touches.length; i++) {
//     const color = "black";
//     const idx = ongoingTouchIndexById(touches[i].identifier);
//     if (idx >= 0) {
//       context.beginPath();
//       context.moveTo(ongoingTouches[idx].clientX - offsetX, ongoingTouches[idx].clientY - offsetY);
//       context.lineTo(touches[i].clientX - offsetX, touches[i].clientY - offsetY);
//       context.lineWidth = 3;
//       context.strokeStyle = color;
//       context.lineJoin = "round";
//       context.closePath();
//       context.stroke();
//       ongoingTouches.splice(idx, 1, copyTouch(touches[i]));  // swap in the new touch record
//     }
//   }
// }

// function handleEnd(evt) {
//   evt.preventDefault();
//   const touches = evt.changedTouches;
//   for (let i = 0; i < touches.length; i++) {
//     const color = "black";
//     let idx = ongoingTouchIndexById(touches[i].identifier);
//     if (idx >= 0) {
//       context.lineWidth = 3;
//       context.fillStyle = color;
//       ongoingTouches.splice(idx, 1);  // remove it; we're done
//     }
//   }
// }

// function handleCancel(evt) {
//   evt.preventDefault();
//   const touches = evt.changedTouches;
//   for (let i = 0; i < touches.length; i++) {
//     let idx = ongoingTouchIndexById(touches[i].identifier);
//     ongoingTouches.splice(idx, 1);  // remove it; we're done
//   }
// }

// function copyTouch({ identifier, clientX, clientY }) {
//   return { identifier, clientX, clientY };
// }

// function ongoingTouchIndexById(idToFind) {
//   for (let i = 0; i < ongoingTouches.length; i++) {
//     const id = ongoingTouches[i].identifier;
//     if (id === idToFind) {
//       return i;
//     }
//   }
//   return -1;    // not found
// }

// function drawLine(context, x1, y1, x2, y2) {
//   context.beginPath();
//   context.strokeStyle = "black";
//   context.lineWidth = 3;
//   context.lineJoin = "round";
//   context.moveTo(x1, y1);
//   context.lineTo(x2, y2);
//   context.closePath();
//   context.stroke();
// }

// function clearArea() {
//     context.setTransform(1, 0, 0, 1, 0, 0);
//     context.clearRect(0, 0, context.canvas.width, context.canvas.height);
// }
	$('.tgl').datetimepicker({
		dayOfWeekStart : 1,
		changeYear: false,
		timepicker:false,
		scrollInput:false,
		format:'d-m-Y',
		lang:'en',
		maxDate: new Date()
	});

$('.del_user').click(function(){
	var val = $(this).get(0).id;
	$('#del_id').val(val);
	$('#confirm_del').modal({
		backdrop: 'static',
		keyboard: false
	});
	$("#confirm_del").modal('show');
});



$('#frm_user').on('hidden.bs.modal', function () {
	$('.yes_save').attr("disabled", false);
	$('.yes_save').text('Kirim');
})


$('.fa-eye').click(function(){
    if('password' == $('#passphrase').attr('type') || 'password' == $('#passphrase_adendum').attr('type')){
         $('#passphrase').prop('type', 'text');
         $('#passphrase_adendum').prop('type', 'text');
    }else{
         $('#passphrase').prop('type', 'password');
         $('#passphrase_adendum').prop('type', 'password');
    }
});

$('#frm_user_adendum').on('hidden.bs.modal', function () {
	$('.yes_save_adendum').attr("disabled", false);
	$('.yes_save_adendum').text('Kirim');
})



$(function() {
    $('#example88').dataTable({responsive: true});
});


function showModal(e){
	
	$('.kode_lab_error').text('');
	$('.passphrase_error').text('');
	$('#form_users').find("input[type=text], select").val("");
	var val = $(e).get(0).id;
	var dt = val.split('Þ');
	// console.log(dt);
	$('#id').val(dt[0]);

	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
    $("#title_frm").text("TTE");
	$('#frm_user').modal('show');
}
function showModalAdendum(e){
	
	$('.kode_lab_error').text('');
	$('.passphrase_error').text('');
	$('#form_users_adendum').find("input[type=text], select").val("");
	var val = $(e).get(0).id;
	var dt = val.split('Þ');
	// console.log(dt);
	$('#id_adendum').val(dt[0]);

	$('#frm_user_adendum').modal({
		backdrop: 'static',
		keyboard: false
	});
    $("#title_frm_adendum").text("TTE Adendum");
	$('#frm_user_adendum').modal('show');
}
</script>
@endsection
