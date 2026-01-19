@extends('layouts/app')
@section('title','User')
@section('judul_utama','User')
@section('judul_sub','List')
@section('isi')
<!-- Select2 -->
<link rel="stylesheet" href="{{url('lte/plugins/select2/css/select2.min.css')}}">
<link rel="stylesheet" href="{{url('lte/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css')}}">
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
          <div class="modal-dialog" style="width:600px">
            <div class="modal-content">
              <div class="modal-header">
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
                  <label>Username</label><span class="label label-danger pull-right username_error"></span>
                  <input type="text" class="form-control" name="username" id="username" value="" placeholder="Username" autocomplete="off">
				  
                  <input type="hidden" value="" name="id_user" id="id_user">
		
                </div>

				 <div class="form-group">
                  <label>Fullname</label><span class="label label-danger pull-right fullname_error"></span>
                  <input type="text" class="form-control" name="fullname" id="fullname" value="" placeholder="Fullname" autocomplete="off" />
                </div>

				<div class="form-group">
					  <label>Email</label><span class="label label-danger pull-right email_error"></span>
					  <input type="email" class="form-control" name="email" id="email" value="" placeholder="Email" autocomplete="off" />
					</div>

				<div class="form-group">
					  <label>NIK</label><span class="label label-danger pull-right nik_error"></span>
					  <input type="number" class="form-control" name="nik" id="nik" value="" placeholder="NIK" autocomplete="off" data-maxlength="16" oninput="this.value=this.value.slice(0,this.dataset.maxlength)"/>
				</div>

				<div class="form-group">
					  <label>No Hp</label><span class="label label-danger pull-right no_hp_error"></span>
					  <input type="number" class="form-control" name="no_hp" id="no_hp" value="" placeholder="89xxxxx" autocomplete="off" data-maxlength="13" oninput="this.value=this.value.slice(0,this.dataset.maxlength)"/>
				</div>

				</div>



				<div class="col-md-6">
				<div class="form-group">
                  <label>Password</label><span class="label label-danger pull-right password_error"></span>
                  <input type="text" class="form-control" name="password" id="password" value="" placeholder="Password" autocomplete="off" />
                </div>


				<div class="form-group">
                  <label>Level Utama</label><span class="label label-danger pull-right level_error"></span>
                  <select class="form-control select2" name="level" id="level">
					  <option value="">- Level -</option>
					  <?php
					  	if(!empty($level)){
							foreach($level as $l){
								echo '<option value="'.$l->id.'">'.$l->kode_satker.'-'.$l->nama_level.'</option>';
							}
						}
					  ?>
				  </select>
                </div>


				<div class="form-group">
                  <label>Status</label><span class="label label-danger pull-right status_error"></span>
                  <select class="form-control" name="status" id="status" >
					  <option value="">-- Pilih Status --</option>
					  <option value="1">Active</option>
					  <option value="0">Inactive</option>
				  </select>
                </div>

              <div class="form-group" style="display:none">
                  <label>Hak Akses</label><span class="label label-danger pull-right status_error"></span>
                  <select class="form-control on_pengguna" name="aksesi" id="aksesi">
					  <option value="">-- Hak Akses--</option>
					  <?php
					  	if(!empty($akses)){
							foreach($akses as $l2){
								echo '<option value="'.$l2->level.'">'.$l2->level_name.'</option>';
							}
						}
					  ?>
				  </select>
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


<!-- style="" -->
 <div class="card-body">
 <div class="box-header">
	<a href="#"><button class="btn btn-success add_user"><i class="fa fa-plus"></i> Add User</button></a>
</div>

<div class='alert alert-info alert-dismissable' id="success-alert" style="display: none;">

    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
    <div id="id_text"><b>Welcome</b></div>
</div>
  <div class="card-body">
	<table id="example1" class="table table-bordered table-striped" style="width: 100%;">
		<thead><tr>
		<th class="td-toggle-details border-0 bgc-white shadow-sm"></th>                 
			<th style="text-align:center; width:4%">No.</th>
			<th style="text-align:center; width:14%">Username</th>
			<th style="text-align:center; width:20%">Fullname</th>
			<th style="text-align:center; width:15%">Email</th>
			<th style="text-align:center; width:15%">No Hp</th>
			<th style="text-align:center; width:15%">NIK</th>
			<!-- <th style="text-align:center; width:10%">Akses</th> -->
			<th style="text-align:center; width:10%">Level Utama</th>

			<th style="text-align:center; width:35%">Action</th>
		</tr>
		</thead>
		<tbody>
			<?php
			   
				$akses = Session::get('_AKSES');
		        $satker = Session::get('_KODESATKER');
				$i =1;
				$status = null;
				if(!empty($users)){
					foreach($users as $u){
						$data = array(
							'user_id' => $u->id,
							'role_id'=> $u->level,
							'st'=> 1
						);
                        //$save = DB::table('tbl_role_permissions')->insert($data);		
						$info = '1';
						$password = !empty($u->_pass) ? Crypt::decryptString($u->_pass):'';

						//$info = $u->id;
						$info = $u->id.'Þ'.$u->username.'Þ'.$u->name.'Þ'.$u->email.'Þ'.$u->level.'Þ'.$u->status.'Þ'.$password.'Þ'.$u->akses.'Þ'.$u->niks.'Þ'.$u->no_hp.'Þ'.$u->file_ktp;

						$status = null;
						if($u->status == 1){
							$status = '<small class="label label-success bg-success">Active</small>';
						}else if($u->status == 0){
							$status = '<small class="label label-danger bg-grey">Inactive</small>';
						}else{
							$status = '';
						}
						echo '<tr>';
						echo '<td class="td-toggle-details pos-rel">
                       			<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
                      		</td>';
						echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
						echo '<td style="vertical-align: middle;">'.$u->username.' '.$status.'</td>';
						echo '<td style="vertical-align: middle;">'.$u->name.'</td>';
						echo '<td style="vertical-align: middle;">'.$u->email.'</td>';
						echo '<td style="vertical-align: middle;">'.$u->no_hp.'</td>';
						echo '<td style="vertical-align: middle;">'.$u->niks.'</td>';

						if (substr($u->nama_level,0,9) == 'Pelanggan')
						{
                        if(!empty($u->file_ktp)){
                        $download = '';
						$download = URL('uploads/'.$u->file_ktp);
                        $link = '<a href="'.$download.'" ><i class="icon-download-alt"> </i> View KTP </a>' ;
                        }
						else
						{
						$link = 'KTP KOSONG';
						}


						echo '<td style="vertical-align: middle;">'.$u->NIK.'</td>';
						echo '<td style="vertical-align: middle;">'.$link.'</td>';
						}else
						{
						// echo '<td style="vertical-align: middle;">'.$u->akses.'</td>';
						echo '<td style="vertical-align: middle;">'.$u->nama_level.'</td>';
						}
                         if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_')
			            {
						echo '<td align="center" style="vertical-align: middle;">
						
			<a href="#" title="Edit" id="'.$info.'" class="edit_user"><button class="btn btn-xs btn-success"><i class="fa fa-edit"></i> Edit</button></a>
			';
						}else
						{
			            echo '<td align="center" style="vertical-align: middle;">
						
			            <a href="#" title="Edit" id="'.$info.'" class="edit_user"><button class="btn btn-xs btn-success"><i class="fa fa-edit"></i> Edit</button></a>
			            <a href="#" title="Delete" id="'.$u->id.'" class="del_user"><button class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i> Delete</button></a></td>';
	
						}	
						echo '</tr>';
					}
				}
			?>
		</tbody>

	</table>
</div>
</div>

<!-- Select2 -->
<script src="{{url('lte/plugins/select2/js/select2.full.min.js')}}"></script>
<script type="text/javascript">

$(document).ready(function(){
	$('#example1').dataTable({responsive: true});
})

    //set select 2
    $(".select2").select2();
$(document).on('click', '.edit_user', function (e) {
	e.preventDefault();
	e.stopPropagation();
	$('.username_error').text('');
	$('.fullname_error').text('');

	$('.password_error').text('');
	$('.level_error').text('');
	$('.status_error').text('');
	$('.email_error').text('');
	$('#form_users').find("input[type=text], select").val("");

	var val = $(this).get(0).id;
	var dt = val.split('Þ');
	$('#id_user').val(dt[0]);
	$('#username').val(dt[1]);
	$('#username2').val(dt[1]);
	$('#fullname').val(dt[2]);
	$('#status').val(dt[5]);
	$('#aksesi').val(dt[7]);
	$('#email').val(dt[3]);
	$('#level').val(dt[4]).change();
	$('#password').val(dt[6]);	
	$('#nik').val(dt[8]);	
	$('#no_hp').val(dt[9]);	
	// console.log(dt[8])
	$('#frm_user2').modal({
		backdrop: 'static',
		keyboard: false
	});

    //console.log(dt[7]);
    // $("#nik").val("");
    if(dt[7] == "pengguna"){
        //console.log("pelanggan");
        $("#nik").val(dt[8]);
    }

    if(dt[7] == "pengguna"){
        $("#input_nik").show();
    }else{
        $("#input_nik").hide();
    }

    $("#title_frm").text("Edit User");
	$('#frm_user').modal('show');
});

// $("#example1").DataTable();
// $('#example2').DataTable({
//       "paging": true,
//       "lengthChange": false,
//       "searching": false,
//       "ordering": true,
//       "info": true,
//       "autoWidth": false,
//     });

$("#success-alert").hide();
$("input").attr("autocomplete", "off");

// $('.del_user').click(function(){
// 	var val = $(this).get(0).id;
// 	$('#del_id').val(val);
// 	$('#confirm_del').modal({
// 		backdrop: 'static',
// 		keyboard: false
// 	});
// 	$("#confirm_del").modal('show');
// });

$("#example1").on('click','.del_user',function(){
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
	var url = "{{ URL('user/hapus') }}";
	$.ajax({
		data : {id_user : id, _token: "{{ csrf_token() }}",},
		url : url,
		type : "POST",
		success:function(response){
			$('#confirm_del').modal('hide');
			$("#id_text").html('<b>Success,</b> Data user telah dihapus');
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
	var id_user = $('#id_user').val();
	var username = $('#username').val();
	var fullname = $('#fullname').val();
	var password = $('#password').val();
	//var conf_password = $('#conf_password').val();
	var level = $('#level').val();

	var status = $('#status').val();
    var akses = $('#aksesi').val();
	var email = $('#email').val();
	$('.username_error').text('');
	$('.fullname_error').text('');

	$('.password_error').text('');
	$('.level_error').text('');
	$('.status_error').text('');
	$('.email_error').text('');
	if(username <= 0 || username == '') {
		$('.username_error').text(' harus diisi');
		return false;
	}
	if(fullname <= 0 || fullname == '') {
		$('.fullname_error').text(' harus diisi');
		return false;
	}

	if(username!= 'admin')
	{
	 if(level <= 0 || level  == '') {
		$('.level_error').text(' harus diisi');
		return false;
	}
	}

	if(status == '') {
		$('.status_error').text(' harus dipilih');
		return false;
	}
	if(email <= 0 || email == '') {
		$('.email_error').text(' harus dipilih');
		return false;
	}
	if(!(validateEmail(email))){
		$('.email_error').text(' tidak valid');
		return false;
	}
	if(id_user <=0 || id_user == ''){
		if(password <=0 || password == ''){
			$('.password_error').text('Password harus diisi');
			return false;
		}
		//if(conf_password <=0 || conf_password == ''){
		//	$('.conf_password_error').text('Confirm Password harus diisi');
		//	return false;
		//}
		//if(conf_password != password){
		//	$('.password_error').text('Confirm Password not match');
			//$('.conf_password_error').text('Confirm Password not match');
		//	return false;
		//}
	}//else{
		//if(password !=''){
			//if(conf_password != password){
				//$('.password_error').text('Confirm Password not match');
				//$('.conf_password_error').text('Confirm Password not match');
				//return false;
			//}
		//}
	//}
	//alert(level)

	var dt = $('#form_users').serialize();
	var url = "{{ URL('user/store') }}";

	$.ajax({
		data:dt,
		type:'POST',
		url : url,
		success:function(response){
			console.log(response)
			if(response == 'taken'){
				$('.username_error').text(' sudah digunakan');
				return false;
			}
			if(response == 'takens'){
				$('.email_error').text(' sudah digunakan');
				return false;
			}
			if(response > 0){
				$('#frm_user').modal('hide');
				$("#id_text").html('<b>Success,</b> Data user telah disimpan');
				$("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
					$("#success-alert").alert('close');
					location.reload();
				});
			}else{
				$('#frm_user').modal('hide');
				$("#id_text").html('<b>Gagal,</b> Data user gagal disimpan');
				$("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
					$("#success-alert").alert('close');
					location.reload();
				});
			}
		},
		error:function(XMLHttpRequest){
			$('#frm_user').modal('hide');
			$("#id_text").html('<b>Gagal,</b> Data user gagal disimpan');
			$("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
				$("#success-alert").alert('close');
				location.reload();
			});
		}
	})
});

$('.add_user').click(function(){
	$('.username_error').text('');
	$('.fullname_error').text('');
	$('.password_error').text('');
	$('.level_error').text('');
	$('.status_error').text('');
	$('.email_error').text('');
	$('#id_user').val('');
	$('#form_users').find("input[type=text], select").val("");
	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
    $("#nik").val("");
    $("#email").val("");
    $("#no_hp").val("");
    $("#level").val("").change();
    $("#title_frm").text("Add User");

    $("#input_nik").hide();

	$('#frm_user').modal('show');
});
</script>

<script>

    $(".on_pengguna").on("change",function(){

        if($(this).val() == "pengguna"){
            $("#input_nik").show();
        }else{
            $("#input_nik").hide();
        }

    });
</script>
@endsection
