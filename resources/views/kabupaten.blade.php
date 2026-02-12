@extends('layouts/app')
@section('title','Kabupaten/Kota')
@section('judul_utama','Kabupaten/Kota')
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
               {{-- <h4 class="modal-title">Add Kabupaten/Kota</h4> --}}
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
                  <label>Kode Kabupaten/Kota</label><span class="label label-danger pull-right kode_kabupaten_error"></span>
                  <input type="text" class="form-control" name="kode_kabupaten" id="kode_kabupaten" value="" placeholder="Kode Kabupaten" autocomplete="off" />
                  <input type="hidden" value="" name="id_provinsi" id="id_provinsi">
                  <input type="hidden" value="" name="id_kabupaten" id="id_kabupaten">
                </div>
               <div class="form-group">
                  <label>Kabupaten/Kota</label><span class="label label-danger pull-right kabupaten_error"></span>
                  <input type="text" class="form-control" name="kabupaten" id="kabupaten" value="" placeholder="Kabupaten" autocomplete="off" />

                </div>
               <div class="form-group">
                  <label>Latitude</label><span class="label label-danger pull-right lat_error"></span>
                  <input type="text" class="form-control" name="lat" id="lat" value="" placeholder="Latitude" autocomplete="off" />
                </div>
               <div class="form-group">
                  <label>Longitude</label><span class="label label-danger pull-right long_error"></span>
                  <input type="text" class="form-control" name="long" id="long" value="" placeholder="Longitude" autocomplete="off" />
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



<div class="card-body">
<div class='alert alert-info alert-dismissable' id="success-alert" style="display: none;"

    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
    <div id="id_text"><b>Welcome</b></div>
</div>

    <!-- <button class="btn btn-success add_user" style="margin-bottom: 10px;">
        Add Kabupaten
    </button> -->

	<table id="example88" class="table table-bordered table-striped">
		<thead><tr>
			<th style="text-align:center; width:4%">No.</th>
			<th style="text-align:center; width:33%">Kode Kabupaten/Kota</th>
			<th style="text-align:center;">Provinsi</th>
			<th style="text-align:center;">Kabupaten/Kota</th>
			<!-- <th style="text-align:center;">Latitude</th>
			<th style="text-align:center;">Longitude</th> -->
			<!-- <th style="text-align:center; width:20%">Action</th> -->
		</tr>
		</thead>
		<tbody>
			<?php
				$i =1;

				if(!empty($kabupaten)){
					foreach($kabupaten as $n){
						$info = '';

						$info = $n->ID.'Þ'.$n->kode_kabupaten.'Þ'.$n->nama_kabupaten.'Þ'.$n->lat.'Þ'.$n->long;

						echo '<tr>';
						echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
						echo '<td style="vertical-align: middle;">'.$n->kode_kabupaten.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->nama_provinsi.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->nama_kabupaten.'</td>';
						// echo '<td style="vertical-align: middle;">'.$n->lat.'</td>';
						// echo '<td style="vertical-align: middle;">'.$n->long.'</td>';

			// 			echo '<td align="center" style="vertical-align: middle;">

			// <a href="#" title="Edit" id="'.$info.'" class="edit_user"><button class="btn btn-xs btn-success"><i class="fa fa-edit"></i> Edit</button></a>
			// <a href="#" title="Delete" id="'.$n->ID.'" class="del_user"><button class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i> Delete</button></a></td>';
						echo '</tr>';
					}
				}
			?>
		</tbody>

	</table>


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
	var url = "{{ URL('kabupaten/hapus') }}";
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
	var id_kabupaten	= $('#id_kabupaten').val();
	var kode_kabupaten = $('#kode_kabupaten').val();
	var kabupaten = $('#kabupaten').val();
	var lat = $('#lat').val();
	var long = $('#long').val();
	$('.kode_kabupaten_error').text('');
	$('.kabupaten_error').text('');
	$('.lat_error').text('');
	$('.long_error').text('');

	if(kode_kabupaten <= 0 || kode_kabupaten == '') {
		$('.kode_kabupaten_error').text('Kode Kabupaten harus diisi');
		return false;
	}
	if(kabupaten <= 0 || kabupaten == '') {
		$('.kabupaten_error').text('Kabupaten harus diisi');
		return false;
	}
	if(lat == '') {
		$('.lat_error').text('Latitude harus diisi');
		return false;
	}
	if(long == '') {
		$('.long_error').text('Longitude harus diisi');
		return false;
	}
	$('#id_provinsi').val('<?php echo $provinsi->kode_provinsi;?>');

	var dt = $('#form_users').serialize();
	var url = "{{ URL('kabupaten/store') }}";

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
	$('.kode_kabupaten_error').text('');
	$('.kabupaten_error').text('');
	$('.lat_error').text('');
	$('.long_error').text('');
	$('#id_kabupaten').val('');
	$('#form_users').find("input[type=text], select").val("");
	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
    $("#title_frm").text("Add Kabupaten/Kota");
	$('#frm_user').modal('show');
});
$(function() {
    $('#example88').dataTable({});
});
$('.edit_user').click(function(){
	$('.kode_kabupaten_error').text('');
	$('.kabupaten_error').text('');
	$('.lat_error').text('');
	$('.long_error').text('');
	$('#form_users').find("input[type=text], select").val("");
	var val = $(this).get(0).id;
	var dt = val.split('Þ');
	$('#id_kabupaten').val(dt[0]);
	$('#kabupaten').val(dt[2]);
	$('#kode_kabupaten').val(dt[1]);
	$('#lat').val(dt[3]);
	$('#long').val(dt[4]);

	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
    $("#title_frm").text("Edit Kabupaten/Kota");
	$('#frm_user').modal('show');
});

</script>
@endsection
