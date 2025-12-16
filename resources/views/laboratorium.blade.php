@extends('layouts/app')
@section('title','Laboratorium')
@section('judul_utama','Laboratorium')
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
               {{-- <h4 class="modal-title">Add Laboratorium</h4> --}}
               <h4 class="modal-title"><p id="title_frm"></p></h4>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>

              </div>

              <div class="modal-body" style="padding-bottom:2px;">

				<form role="form" id="form_users" autocomplete="off">
				{{ csrf_field() }}
                <!-- text input -->

				<div class="row">
				<div class="form-group" style="width: 100%;">
                  <label>Kode Laboratorium</label><span class="label label-danger pull-right kode_lab_error"></span>
                  <input type="text" class="form-control" name="kode_lab" id="kode_lab" value="" placeholder="Kode Laboratorium" autocomplete="off" />
                  <input type="hidden" value="" name="id_lab" id="id_lab">
                </div>

               <div class="form-group" style="width: 100%;">
                  <label>Nama Laboratorium</label><span class="label label-danger pull-right nama_lab_error"></span>
                  <input type="text" class="form-control" name="nama_lab" id="nama_lab" value="" placeholder="Nama Laboratorium" autocomplete="off" />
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
		        	{{-- <label>Koor Lab</label><span class="label label-danger pull-right koor_lab_error"></span> --}}
                    <label>Penyelia</label><span class="label label-danger pull-right koor_lab_error"></span>
		            <select class="form-control" name="koorlab" id="koorlab">
		              	    {{-- <option value="" disabled selected>--Pilih Koor Laboratorium--</option> --}}
                            <option value="" disabled selected>--Pilih Penyelia--</option>
		                  	@if(!empty($koorlab))
		                  		@foreach($koorlab as $k)
		                  			<option value="{{$k->id}}">{{$k->name}} - {{$k->nama_level}}</option>
		                  		@endforeach
		                  	@endif
		            </select>
		        </div>
			   <div class="form-group" style="width: 100%;">
                  <label>Keterangan</label><span class="label label-danger pull-right ket_error"></span>
                  <textarea name="ket" id="ket" class="form-control" style="width:100%;" rows="5"></textarea>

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
    <a href="#"><button class="btn btn-success add_user"><i class="fa fa-plus"></i> Add Laboratorium</button></a>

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
			<th style="text-align:center; width:15%">Kode Laboratorium</th>
			<th style="text-align:center; width:20%">Nama Laboratorium</th>
			<th style="text-align:center; width:10%">Nama Penyelia</th>
			<th style="text-align:center; width:15%">Satuan Kerja</th>
			<th style="text-align:center; width:15%">Keterangan</th>
			<th style="text-align:center; width:15%">Action</th>
		</tr>
		</thead>
		<tbody class="pos-rel">
			<?php
				$i =1;

				if(!empty($lab)){
					foreach($lab as $n){
						$info = '';

						$info = $n->id_lab.'Þ'.$n->kode_lab.'Þ'.$n->nama_lab.'Þ'.$n->id_satker.'Þ'.$n->ket.'Þ'.$n->id_koorlab;

						echo '<tr>';
						echo '<td class="td-toggle-details pos-rel">
                       			<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
                      		</td>';
						echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
						echo '<td style="vertical-align: middle;">'.$n->kode_lab.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->nama_lab.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->name.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->nama_satker.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->ket.'</td>';
						echo '<td align="center" style="vertical-align: middle;">

			<a href="#" title="Edit" id="'.$info.'" class="edit_user"><button class="btn btn-xs btn-success"><i class="fa fa-edit"></i> Edit</button></a>
			<a href="#" title="Delete" id="'.$n->id_lab.'" class="del_user"><button class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i> Delete</button></a></td>';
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
	var url = "{{ URL('laboratorium/hapus') }}";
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
	var id_lab	= $('#id_lab').val();
	var kode_lab = $('#kode_lab').val();
	var nama_lab = $('#nama_lab').val();
	$('.kode_lab_error').text('');
	$('.nama_lab_error').text('');
	$('.ket_error').text('');

	if(kode_lab <= 0 || kode_lab == '') {
		$('.kode_lab_error').text('Kode Laboratorium harus diisi');
		return false;
	}
	if(nama_lab <= 0 || nama_lab == '') {
		$('.nama_lab_error').text('Nama Laboratorium harus diisi');
		return false;
	}


	var dt = $('#form_users').serialize();
	var url = "{{ URL('laboratorium/store') }}";

	$.ajax({
		data:dt,
		type:'POST',
		url : url,
		success:function(response){
			console.log(response);
			if(response == 'taken'){
				$('.kode_lab_error').text('Kode Laboratorium sudah digunakan');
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
	$('.nama_lab_error').text('');
	$('.ket_error').text('');
	$('#id_lab').val('');
	$('#form_users').find("input[type=text], select").val("");
	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
    $("#title_frm").text("Add Laboratorium");
	$('#frm_user').modal('show');
});
$(function() {
    $('#example88').dataTable({responsive: true});
});
$(document).on('click', '.edit_user', function (e) {
	e.preventDefault();
	e.stopPropagation();
	$('.kode_lab_error').text('');
	$('.nama_lab_error').text('');
	$('.ket_error').text('');
	$('#form_users').find("input[type=text], select").val("");
	var val = $(this).get(0).id;
	var dt = val.split('Þ');
	$('#id_lab').val(dt[0]);
	$('#kode_lab').val(dt[1]);
	$('#nama_lab').val(dt[2]);
	$('#id_satker').val(dt[3]);
	$('#koorlab').val(dt[5]);
	$('#ket').val(dt[4]);

	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
    $("#title_frm").text("Edit Laboratorium");
	$('#frm_user').modal('show');
});

</script>
@endsection
