@extends('layouts/app')
@section('title','Provinsi')
@section('judul_utama','Provinsi')
@section('judul_sub','List')
@section('isi')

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
              {{-- <h4 class="modal-title">Add Provinsi</h4> --}}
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
                  <label>Kode Provinsi</label><span class="label label-danger pull-right kode_provinsi_error"></span>
                  <input type="text" class="form-control" name="kode_provinsi" id="kode_provinsi" value="" placeholder="Kode Provinsi" autocomplete="off" />
                  <input type="hidden" value="" name="id_provinsi" id="id_provinsi">
                  <input type="hidden" value="" name="id_negara" id="id_negara">
                </div>
               <div class="form-group">
                  <label>Provinsi</label><span class="label label-danger pull-right provinsi_error"></span>
                  <input type="text" class="form-control" name="provinsi" id="provinsi" value="" placeholder="Provinsi" autocomplete="off" />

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

    <!-- <div class="card-body">
        <a href="#"><button class="btn btn-success add_user"><i class="fa fa-plus"></i> Add Provinsi</button></a>
    </div> -->

</div>
<div class="card-body">
<div class='alert alert-info alert-dismissable' id="success-alert">

    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
    <div id="id_text"><b>Welcome</b></div>
</div>

	<table id="example88" class="table table-bordered table-striped">
		<thead><tr>
			<th style="text-align:center; width:4%">No.</th>
			<th style="text-align:center; width:33%">Kode Provinsi</th>
			<th style="text-align:center; width:36%">Provinsi</th>

			<!-- <th style="text-align:center; width:30%">Action</th> -->
		</tr>
		</thead>
		<tbody>
			<?php
				$i =1;

				if(!empty($provinsi)){
					foreach($provinsi as $n){
						$info = '';

						$info = $n->ID.'Þ'.$n->kode_provinsi.'Þ'.$n->nama_provinsi;
						$view_sub = URL('kabupaten/'.$n->kode_provinsi);
						echo '<tr>';
						echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
						echo '<td style="vertical-align: middle;">'.$n->kode_provinsi.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->nama_provinsi.'</td>';

			// 			echo '<td align="center" style="vertical-align: middle;">
			// 			<a href="'.$view_sub.'" title="Daftar Provinsi"><button class="btn btn-xs btn-info"><i class="fa fa-bars"></i> Daftar Kabupaten</button></a>
			// <a href="#" title="Edit" id="'.$info.'" class="edit_user"><button class="btn btn-xs btn-success"><i class="fa fa-edit"></i> Edit</button></a>
			// <a href="#" title="Delete" id="'.$n->ID.'" class="del_user"><button class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i> Delete</button></a></td>';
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
	var url = "{{ URL('provinsi/hapus') }}";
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
	var id_provinsi	= $('#id_provinsi').val();
	var kode_provinsi = $('#kode_provinsi').val();
	var provinsi = $('#provinsi').val();
	$('.kode_provinsi_error').text('');
	$('.provinsi_error').text('');

	if(kode_provinsi <= 0 || kode_provinsi == '') {
		$('.kode_provinsi_error').text('Kode Provinsi harus diisi');
		return false;
	}
	if(provinsi <= 0 || provinsi == '') {
		$('.provinsi_error').text('Provinsi harus diisi');
		return false;
	}
	$('#id_negara').val('<?php echo $negara->ID;?>');

	var dt = $('#form_users').serialize();
	var url = "{{ URL('provinsi/store') }}";

    console.log(dt);

	$.ajax({
		data:dt,
		type:'POST',
		url : url,
		success:function(response){
			console.log(response);
			if(response == 'taken'){
				$('.kode_negara_error').text('Kode Provinsi sudah digunakan');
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
	$('.kode_negara_error').text('');
	$('.negara_error').text('');
	$('#id_provinsi').val('');
	$('#form_users').find("input[type=text], select").val("");
	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
    $("#title_frm").text("Add Provinsi");
	$('#frm_user').modal('show');
});
$(function() {
    $('#example88').dataTable({});
});
$('.edit_user').click(function(){
	$('.kode_provinsi_error').text('');
	$('.provinsi_error').text('');
	$('#form_users').find("input[type=text], select").val("");
	var val = $(this).get(0).id;
	var dt = val.split('Þ');
	$('#id_provinsi').val(dt[0]);
	$('#provinsi').val(dt[2]);
	$('#kode_provinsi').val(dt[1]);

	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
    $("#title_frm").text("Edit Provinsi");
	$('#frm_user').modal('show');
});

</script>
@endsection
