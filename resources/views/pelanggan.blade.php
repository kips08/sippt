@extends('layouts/app')
@section('title','Pelanggan')
@section('judul_utama','Pelanggan')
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
          <div class="modal-dialog" style="width:700px">
            <div class="modal-content">
              <div class="modal-header">
               {{-- <h4 class="modal-title">Add Pelanggan</h4> --}}
               <h4 class="modal-title"><p id="title_frm"></p></h4>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>

              </div>

              <div class="modal-body" style="padding-bottom:2px;">

				<form role="form" id="form_users" autocomplete="off">
				{{ csrf_field() }}
                <!-- text input -->

				<div class="row">
				<div class="col-md-6">
                <div class="form-group">
                  <label>Kode Pelanggan</label><span class="label label-danger pull-right kp_error"></span>
                  <input type="text" class="form-control" name="kp" id="kp" value="" placeholder="Kode Pelanggan" autocomplete="off" />
                  <input type="hidden" value="" name="id_pelanggan" id="id_pelanggan">
                </div>

				 <div class="form-group">
                  <label>Nama Pelanggan</label><span class="label label-danger pull-right nama_pelanggan_error"></span>
                  <input type="text" class="form-control" name="nama_pelanggan" id="nama_pelanggan" value="" placeholder="Nama Pelanggan" autocomplete="off" />
                </div>
				<div class="form-group">
                  <label>Jenis Pelanggan</label><span class="label label-danger pull-right jp_error"></span>
                  <select class="form-control" name="jp" id="jp" >
					  <option value="">-- Pilih Jenis Pelanggan --</option>
					  <?php
					  	if(!empty($jns_pelanggan)){
							foreach($jns_pelanggan as $l){
								echo '<option value="'.$l->id_jp.'">'.$l->nama_jp.'</option>';
							}
						}
					  ?>
				  </select>
                </div>


				</div>

				<div class="col-md-6">
				<div class="form-group">
					<label>Email</label><span class="label label-danger pull-right email_error"></span>
					 <input type="email" class="form-control" name="email" id="email" value="" placeholder="Email" autocomplete="off" />
                </div>

				<div class="form-group">
                  <label>Hp.</label><span class="label label-danger pull-right hp_error"></span>
                  <input type="text" class="form-control" name="hp" id="hp" value="" placeholder="Hp." autocomplete="off" />
                </div>
				<div class="form-group">
					<label>Alamat</label><span class="label label-danger pull-right alamat_error"></span>
					<textarea name="alamat" id="alamat" class="form-control" style="width:100%;" rows="5"></textarea>
                </div>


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
    <a href="#"><button class="btn btn-success add_user"><i class="fa fa-plus"></i> Add Pelanggan</button></a>

</div>
<div class="card-body">
<div class='alert alert-info alert-dismissable' id="success-alert" style="display: none;">

    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
    <div id="id_text"><b>Welcome</b></div>
</div>
	<div class="table-responsive">
	<table id="example88" class="table table-bordered table-striped" style="width: 100%;">
		<thead><tr>
		<th class="td-toggle-details border-0 bgc-white shadow-sm"></th>
			<th style="width: 5%;">No.</th>
			<th style="width: 10%;">Kode Pelanggan</th>
			<th style="width: 20%;">Pelanggan</th>
			<th style="width: 20%;">Email</th>

			<th style="width: 25%;">Alamat</th>


			<th style="text-align:center; width:20%">Action</th>
		</tr>
		</thead>
		<tbody class="pos-rel">
			<?php
				$i =1;

				if(!empty($pelanggan)){
					foreach($pelanggan as $n){
						$info = '';

						$info = $n->id_pelanggan.'Þ'.$n->kode_pelanggan.'Þ'.$n->nama_pelanggan.'Þ'.$n->emails.'Þ'.$n->jp.'Þ'.$n->alamat.'Þ'.$n->hp;
						$view_sub = URL('provinsi/'.$n->id_pelanggan);
						echo '<tr>';
						echo '<td class="td-toggle-details pos-rel">
                       			<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
                      		</td>';
						echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
						echo '<td style="vertical-align: middle;">'.$n->kode_pelanggan.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->nama_pelanggan.'<br/>Jenis Pelanggan : '.$n->jp.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->emails.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->alamat.'<br/>Hp. : '.$n->hp.'</td>';

						echo '<td align="center" style="vertical-align: middle;">

			<a href="#" title="Edit" id="'.$info.'" class="edit_user"><button class="btn btn-xs btn-success"><i class="fa fa-edit"></i> Edit</button></a>
			<a href="#" title="Delete" id="'.$n->id_pelanggan.'" class="del_user"><button class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i> Delete</button></a></td>';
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
	var url = "{{ URL('pelanggan/hapus') }}";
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

function validateEmail(email) {
    var re = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
    return re.test(email);
}

$('.yes_save').click(function(){
	var id_pelanggan	= $('#id_pelanggan').val();
	var kode_pelanggan = $('#kp').val();
	var nama_pelanggan = $('#nama_pelanggan').val();
	var hp = $('#hp').val();
	var email = $('#email').val();
	var alamat = $('#alamat').val();
	var jp = $('#jp').val();
	$('.kp_error').text('');
	$('.nama_pelanggan_error').text('');
	$('.email_error').text('');
	$('.hp_error').text('');
	$('.alamat_error').text('');
	$('.jp_error').text('');

	if(kode_pelanggan <= 0 || kode_pelanggan == '') {
		$('.kp_error').text('Kode Pelanggan harus diisi');
		return false;
	}
	if(nama_pelanggan <= 0 || nama_pelanggan == '') {
		$('.nama_pelanggan_error').text('Nama Pelanggan harus diisi');
		return false;
	}
	if(jp == '') {
		$('.jp_error').text('Jenis Pelanggan harus dipilih');
		return false;
	}
	if(email <= 0 || email == '') {
		$('.email_error').text('Email harus diisi');
		return false;
	}
	if(!(validateEmail(email))){
		$('.email_error').text('Email tidak valid');
		return false;
	}
	if(hp <= 0 || hp == '') {
		$('.hp_error').text('No.Hp harus diisi');
		return false;
	}
	if(alamat <= 0 || alamat == '') {
		$('.alamat_error').text('Alamat harus diisi');
		return false;
	}
	var dt = $('#form_users').serialize();
	var url = "{{ URL('pelanggan/store') }}";

	$.ajax({
		data:dt,
		type:'POST',
		url : url,
		success:function(response){
			console.log(response);
			if(response == 'taken'){
				$('.kp_error').text('Kode Pelanggan sudah digunakan');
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
	$('.kp_error').text('');
	$('.nama_pelanggan_error').text('');
	$('.email_error').text('');
	$('.hp_error').text('');
	$('.alamat_error').text('');
	$('.jp_error').text('');
	$('#id_pelanggan').val('');
	$('#form_users').find("input[type=text], select").val("");
	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
    $("#title_frm").text("Add Pelanggan");
	$('#frm_user').modal('show');
});
$(function() {
    $('#example88').dataTable({responsive: true});
});
$('.edit_user').click(function(){
	$('.kp_error').text('');
	$('.nama_pelanggan_error').text('');
	$('.email_error').text('');
	$('.hp_error').text('');
	$('.alamat_error').text('');
	$('.jp_error').text('');
	$('#form_users').find("input[type=text], select").val("");
	var val = $(this).get(0).id;
	var dt = val.split('Þ');

	$('#id_pelanggan').val(dt[0]);
	$('#kp').val(dt[1]);
	$('#nama_pelanggan').val(dt[2]);
	$('#email').val(dt[3]);
	$('#jp').val(dt[4]);
	$('#alamat').val(dt[5]);
	$('#hp').val(dt[6]);

	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
    $("#title_frm").text("Edit Pelanggan");
	$('#frm_user').modal('show');
});

</script>
@endsection
