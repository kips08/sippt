@extends('layouts/app')
@section('title','User')
@section('judul_utama','User')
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



<div class="modal fade" role="dialog" id="frm_user2" style="overflow:hidden;">
	<div class="modal-dialog" style="width:600px">
		<div class="modal-content">
			<div class="modal-header">

				<h4 class="modal-title">
					<p id="title_frm"></p>
				</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span></button>

			</div>

			<div class="modal-body" style="padding-bottom:2px;">

				<form role="form" id="form_users" autocomplete="off" method="post" enctype="multipart/form-data" action="{{ URL('user/store2') }}">
					{{ csrf_field() }}
					<!-- text input -->
					<div class="row">
						<div class="col-md-6">
							<div class="form-group" display="none">
								<label>Jenis Pelanggan</label><span class="label label-danger pull-right jenis_pelanggan_error"></span>
								<select class="form-control" name="jenis_pelanggan" id="jenis_pelanggan" onchange="nomorunik(this.value)">
									<option value="">-- Jenis Pelanggan --</option>

									@foreach ($jenisPelanggan as $jenis)
									<option value="{{$jenis->kode_jp}}">{{$jenis->nama_jp}}</option>
									@endforeach
								</select>
							</div>	
							<div class="form-group">
								<label>Fullname</label><span class="label label-danger pull-right fullname_error"></span>
								<input type="text" class="form-control" name="fullname" id="fullname" value="" placeholder="Fullname" autocomplete="off" required />
							</div>
							<div class="form-group">
								<label>Negara</label><span class="label label-danger pull-right negara_error"></span>
								<select name="negara" id="negara" class="form-control area {{ $errors->has('negara') ? 'is-invalid' : ''}}" data-dependent="provinsi">
									<option value="" disabled selected>Pilih Negara</option>
									@if(!empty($negara))
									@foreach ($negara as $n)
									<option value="{{$n->ID}}">{{$n->nama_negara}}</option>
									@endforeach
									@endif
								</select>
							</div>
							<div class="form-group" id="g_kabupaten">
								<label>Kabupaten/Kota</label><span class="label label-danger pull-right kabupaten_error"></span>
								<select name="kabupaten" id="kabupaten" class="form-control area {{ $errors->has('kabupaten') ? 'is-invalid' : ''}}" >
									<option value="" disabled selected>Pilih Kabupaten/Kota</option>
								</select>
							</div>
							<!-- <div class="form-group">
								<label>latitude</label><span class="label label-danger pull-right password_error"></span>
								<input type="text" class="form-control" name="password" id="password" value="" placeholder="Password" autocomplete="off" />
							</div> -->

							<div class="form-group">
								<label>Username</label><span class="label label-danger pull-right username_error"></span>
								<input type="text" class="form-control" name="username2" id="username2" value="" placeholder="Username" autocomplete="off" disabled>
								<input type="hidden" value="" name="username" id="username">
								<input type="hidden" value="" name="id_user" id="id_user">
								<input type="hidden" value="pengguna" name="akses" id="akses">
							</div>

							

							<div class="form-group">
								<label>Email</label><span class="label label-danger pull-right email_error"></span>
								<input type="email" class="form-control" name="email" id="email" value="" placeholder="Email" autocomplete="off" required />
							</div>
							<div class="form-group" id="file_input_nik">
								<label></label><span class="label label-danger pull-right file_error"></span>
								<input type="file" name="file_ktp" id="filektp" class="form-control" accept=".jpeg, .png, .jpg">
							</div>

						</div>



						<div class="col-md-6">
							<div class="form-group" id="input_nik">
								<label></label><span class="label label-danger pull-right nik_error"></span>
								<input type="number" class="form-control" name="nik" id="nik" value="" autocomplete="off" data-maxlength="16" oninput="this.value=this.value.slice(0,this.dataset.maxlength)"/>
							</div>
							<div class="form-group">
								<label>No Hp</label><span class="label label-danger pull-right no_hp_error"></span>
								<input type="number" class="form-control" name="no_hp" id="no_hp" value="" placeholder="No Handphone" data-maxlength="13" oninput="this.value=this.value.slice(0,this.dataset.maxlength)"/>
							</div>
							<div class="form-group" id="g_provinsi">
								<label>Provinsi</label><span class="label label-danger pull-right email_error"></span>
								<select name="provinsi" id="provinsi" data-dependent="kabupaten" class="form-control area {{ $errors->has('provinsi') ? 'is-invalid' : ''}}" data-dependent="kabupaten">
									<option value="" disabled selected>Pilih Provinsi</option>
								</select>
							</div>
							<div class="form-group">
								<label>Alamat</label><span class="label label-danger pull-right email_error"></span>
								<input type="alamat" class="form-control" name="alamat" id="alamat" value="" placeholder="alamat" autocomplete="off" />
							</div>
							<!-- <div class="form-group">
								<label>longitude</label><span class="label label-danger pull-right password_error"></span>
								<input type="text" class="form-control" name="password" id="password" value="" placeholder="Password" autocomplete="off" />
							</div> -->
							<div class="form-group">
								<label>Password</label><span class="label label-danger pull-right password_error"></span>
								<input type="text" class="form-control" name="password" id="password" value="" placeholder="Password" autocomplete="off" />
							</div>


							<div class="form-group" display="none">
								<label>Status</label><span class="label label-danger pull-right status_error"></span>
								<select class="form-control" name="status" id="status" required>
									<option value="">-- Pilih Status --</option>
									<option value="1">Active</option>
									<option value="0">Inactive</option>
								</select>
							</div>

													
							<input type="hidden" value="16" name="level" id="level">
						</div>

						
					</div>


			</div>
			<div class="modal-footer" style="margin-top:1px;">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				<button type="submit" class="btn btn-success yes_save">Save</button>
			</div>
				</form>
		</div>
		<!-- /.modal-content -->
	</div>
	<!-- /.modal-dialog -->
</div>


<div class="box box-success">
	<!-- <div class="box-header">
		<a href="#"><button class="btn btn-success add_user"><i class="fa fa-plus"></i> Add User</button></a>
	</div>						 -->
	<div class='alert alert-info alert-dismissable' id="success-alert" style="display: none;">

			<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
			<div id="id_text"><b>Welcome</b></div>
	</div>

	<div class="row pt-3">
		<div class="col-md-12">
			<div class="card">
				<div class="card-header">
					<h5 class="card-title">
					Filter
					</h5>
					<div class="card-toolbar">
						<a href="#" data-action="toggle" class="card-toolbar-btn text-grey-d1">
							<i class="fa fa-chevron-up"></i>
						</a>
					</div>
				</div>

				<div class="card-body">
					<form method="get" id="form1" name="form1" action="{{ url('user/pelanggan') }}">
					
						<div class="form-group row">
							<div class="col-md-2">
								<label for="tgl1_daftar" class="mb-0">
								Satker
								</label>
							</div>
							<div class="col-md-6">
								<select name="satker" id="satker" 
									class="form-control" 
									style="{{ $satker > 0 ? 'pointer-events:none;' : '' }}">
									<option value="0">-- Semua Satker --</option>
									@foreach ($satkers as $s)
										<option value="{{ $s->id_satker }}" {{ $s->id_satker == $satker ? 'selected' : '' }}>
											{{ $s->nama_satker }}
										</option>
									@endforeach
								</select>

							</div>
						</div>

						<div class="form-group row">
							<div class="col-md-2">
								<label for="tgl1_daftar" class="mb-0">
								Tanggal Daftar
								</label>
							</div>
							<div class="col-md-6">
								<div class="input-group">
									<input class="form-control tgl datepicker" name="tgl1_daftar" id="tgl1_daftar" placeholder="Tgl Awal"  type="date" value="{{$tgl1_daftar}}" > 
									<span class="input-group-text">s/d</span>
									<input class="form-control tgl datepicker" name="tgl2_daftar" id="tgl2_daftar" placeholder="Tgl Akhir"  type="date"  value="{{$tgl2_daftar}}" > 
								</div>
							</div>
						</div>

						<div class="form-group row">
							<div class="col-md-2">
								<label for="tgl1_transaksi" class="mb-0">
								Tanggal Transaksi
								</label>
							</div>
							<div class="col-md-6">
								<div class="input-group">
									<input class="form-control tgl datepicker" name="tgl1_transaksi" id="tgl1_transaksi" placeholder="Tgl Awal"  type="date" value="{{$tgl1_transaksi}}" > 
									<span class="input-group-text">s/d</span>
									<input class="form-control tgl datepicker" name="tgl2_transaksi" id="tgl2_transaksi" placeholder="Tgl Akhir"  type="date"  value="{{$tgl2_transaksi}}" > 
								</div>
							</div>
						</div>

						<div class="form-group row">
							<div class="offset-md-2 col-md-10 text-nowrap">
								<button class="btn btn-outline-primary" type="button" id="btnFilter">
									<i class="fa fa-search mr-1"></i>
									Filter
								</button>

								<button class="btn btn-outline-secondary" type="button"  id="btnReset">
									<i class="fa fa-undo mr-1"></i>
									Reset
								</button>

								<button class="btn btn-outline-secondary" type="button"  id="btnExcel">
									<i class="fa fa-file-excel mr-1"></i>
									Excel
								</button>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>  
	<!-- <a href="{{route('cetak.pelanggan')}}" target="_blank" class="btn btn-success"><i class="fa fa-file-excel mr-1"></i>Excel</a> -->

	<div class="table-responsive">	
	<table id="example1" class="d-style w-100 table text-dark-m1 text-95 border-y-1 brc-black-tp11 collapsed dtr-table" style="width: 100%;">
		<thead>
			<tr>
				<th class="td-toggle-details border-0 bgc-white shadow-sm"></th>
				<th style="width: 5%;">No</th>
				<th style="width: 10%;">Username</th>
				<th style="width: 10%;">Tanggal Daftar</th>
				<th style="width: 10%;">Kode Pelanggan</th>
				<th style="width: 20%;">Fullname</th>
				<th style="width: 15%;">No HP</th>
				<th style="width: 15%;">Email/Alamat</th>
				<th style="width: 10%;">No Informasi</th>
				<th style="width: 5%;">File Informasi</th>
				<th style="width: 10%;">Action</th>				
			</tr>
		</thead>
		<tbody class="pos-rel">
			<?php
			$akses = Session::get('_AKSES');
			$satker = Session::get('_KODESATKER');
			$i = 1;
			$status = null;
			if (!empty($users)) {
				foreach ($users as $u) {
					$info = '1';
					// $password = !empty($u->_pass) ? Crypt::decryptString($u->_pass) : '';
					//$info = $u->id;
					$info = $u->id . 'Þ' //0
							. $u->type. 'Þ' //1
							. $u->NIK . 'Þ' //2
							. $u->name . 'Þ' //3
							. $u->hp . 'Þ' //4
							. $u->id_negara . 'Þ' //5 
							. $u->id_provinsi . 'Þ' //6
							. $u->id_kabupaten . 'Þ' //7
							. $u->alamat. 'Þ' //8
							. $u->email . 'Þ' //9
							. $u->username . 'Þ' //10
							. @$password . 'Þ' //11
							. $u->level . 'Þ' //12
							. $u->status . 'Þ' //13
							. $u->akses . 'Þ' //14
							. $u->file_ktp; //15

					$status = null;
					if ($u->status == 1) {
						$status = '<small class="label label-success bg-green">Active</small>';
					} else if ($u->status == 0) {
						$status = '<small class="label label-danger">Inactive</small>';
					} else {
						$status = '';
					}
					echo '<tr>';
					echo '<td class="td-toggle-details pos-rel">
                       			<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
                      		</td>';
					echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
					echo '<td style="vertical-align: middle;">' . $u->username . ' ' . $status . '</td>';
					echo '<td style="vertical-align: middle;">' . $u->tgl_daftar . '</td>';
					echo '<td style="vertical-align: middle;">' . $u->kode_pelanggan . '</td>';
					echo '<td style="vertical-align: middle;">' . $u->name . '</td>';
					echo '<td style="vertical-align: middle;">' . $u->hp . '</td>';
					echo '<td style="vertical-align: middle;">' . $u->email . '<br>'.$u->alamat.'</td>';

					if (substr($u->nama_level,0,9) == 'Pelanggan') {
						if (!empty($u->file_ktp)) {
							$download = '';
							$download = URL('uploads/' . $u->file_ktp);
							$link = '<a href="' . $download . '" target="_blank"><i class="icon-download-alt"> </i> View KTP </a>';
						} else {
							$link = 'KTP KOSONG';
						}


						echo '<td style="vertical-align: middle;">' . $u->NIK . '</td>';
						echo '<td style="vertical-align: middle;">' . $link . '</td>';
					} else {
						echo '<td style="vertical-align: middle;">' . $u->akses . '</td>';
						echo '<td style="vertical-align: middle;">' . $u->nama_level . '</td>';
					}
					if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_') {
						echo '<td align="center" style="vertical-align: middle;"><a href="#" title="Edit" id="' . $info . '" class="edit_user"><button class="btn btn-xs btn-success"><i class="fa fa-edit"></i> Edit</button></a>';
					} else {
						echo '<td align="center">
			            <a href="#" title="Edit" id="' . $info . '" class="edit_user"><button class="btn btn-xs btn-success"><i class="fa fa-edit"></i></button></a>			            
						<a href="#" title="Delete" id="' . $u->id . '" class="del_user"><button class="btn btn-xs btn-danger"><i class="fa fa-trash"></i></button></a></td>';
					}
					echo '</tr>';
				}
			}
			?>
		</tbody>

	</table>
	</div>
</div>
<script type="text/javascript">
	$(document).ready(function() {
		$("#example1").dataTable({
			responsive: true,			
		});		
		$('.area').change(function() {
			//alert('demo');
            if ($(this).val() != '') {
                var select = $(this).attr('id');
				//alert('demo');
                var value = $(this).val();
                var dependent = $(this).data('dependent');
                var _token = $('input[name="_token"]').val();
                $.ajax({
                    url: "{{ route('area') }}",
                    method: "POST",
                    data: {
                        select: select,
                        value: value,
                        dependent: dependent,
                        _token: _token
                    },
                    success: function(result) {
						
                        
                            $('#' + dependent).html(result);
                        
                    },
                    error: function(XMLHttpRequest, textStatus, errorThrown) {
                        console.log(errorThrown);
                    }
                });
            }
        });
		$('#negara').change(function() {
            $('#provinsi').val(' ');
            $('#kota').val(' ');

            var id = $(this).val();
            //console.log(id);
            if(id == 62){
                $("#g_provinsi").show();
                $("#g_kabupaten").show();
            }else{
                $("#g_provinsi").hide();
                $("#g_kabupaten").hide();
            }

        });
		$('#provinsi').change(function() {
            $('#kota').val('');
        });
	})
	$("#example1").on('click', '.edit_user', function() {
			$('.username_error').text('');
			$('.fullname_error').text('');

			$('.password_error').text('');
			$('.level_error').text('');
			$('.status_error').text('');
			$('.email_error').text('');
			$('#form_users').find("input[type=text], select").val("");

			var _token = $('input[name="_token"]').val();
			var val = $(this).get(0).id;
			var dt = val.split('Þ');
			$('#jenis_pelanggan').val(dt[1]);
			if(dt[1] == '01'){
				$('#file_input_nik label').text('File NPWP');
				$('#input_nik label').text('NPWP');
			}else if(dt[1] == '02'){
				$('#file_input_nik label').text('File NPWP');
				$('#input_nik label').text('NPWP');
			}else if(dt[1] == '04'){
				$('#file_input_nik label').text('File NIK');
				$('#input_nik label').text('NIK');
			}else if(dt[1] == '03'){
				$('#file_input_nik label').text('File Kartu Mahasiswa');
				$('#input_nik label').text('Kartu Mahasiswa');
			}else{
				$('#file_input_nik label').text('File NIK');
				$('#input_nik label').text('NIK');
			}
			$("#nik").val(dt[2]);
			$('#fullname').val(dt[3]);
			$('#no_hp').val(dt[4]);
			$('#negara').val(dt[5]);
			$.ajax({
				url: "{{ route('area') }}",
				method: "POST",
				data: {
					select: 'negara',
					value: dt[5],
					dependent: 'provinsi',
					_token: _token
				},
				success: function(result) {
					$('#provinsi').html(result);
					$('#provinsi').val(dt[6]);
				},
				error: function(XMLHttpRequest, textStatus, errorThrown) {
					console.log(errorThrown);
				}
			});
			$.ajax({
				url: "{{ route('area') }}",
				method: "POST",
				data: {
					select: 'provinsi',
					value: dt[6],
					dependent: 'kabupaten',
					_token: _token
				},
				success: function(result) {
					$('#kabupaten').html(result);
					$('#kabupaten').val(dt[7]);
				},
				error: function(XMLHttpRequest, textStatus, errorThrown) {
					console.log(errorThrown);
				}
			});
			$('#alamat').val(dt[8]);
			$('#email').val(dt[9]);
			$('#username').val(dt[10]);
			$('#username2').val(dt[10]);
			$('#password').val(dt[11]);
			$('#status').val(dt[13]);

			$('#id_user').val(dt[0]);
			
			$('#frm_user2').modal({
				backdrop: 'static',
				keyboard: false
			});

			//console.log(dt[7]);

			$("#title_frm").text("Edit User");
			$('#frm_user2').modal('show');
		});

	$("#success-alert").hide();
	$("input").attr("autocomplete", "off");

	$("#example1").on('click', '.del_user', function() {
		var val = $(this).get(0).id;
		$('#del_id').val(val);
		$('#confirm_del').modal({
			backdrop: 'static',
			keyboard: false
		});
		$("#confirm_del").modal('show');
	});

	$('.yes_del').click(function() {
		var id = $('#del_id').val();
		var url = "{{ URL('user/hapus') }}";
		$.ajax({
			data: {
				id_user: id,
				_token: "{{ csrf_token() }}",
			},
			url: url,
			type: "POST",
			success: function(response) {
				$('#confirm_del').modal('hide');
				$("#id_text").html('<b>Success,</b> Data user telah dihapus');
				$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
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

	// $('.yes_save').click(function() {
	// 	var id_user = $('#id_user').val();
	// 	var username = $('#username').val();
	// 	var fullname = $('#fullname').val();
	// 	var password = $('#password').val();
	// 	//var conf_password = $('#conf_password').val();
	// 	var level = $('#level').val();

	// 	var status = $('#status').val();
	// 	var akses = $('#akses').val();
	//  	//alert(akses);
		
	// 	var email = $('#email').val();
	// 	$('.username_error').text('');
	// 	$('.fullname_error').text('');

	// 	$('.password_error').text('');
	// 	$('.level_error').text('');
	// 	$('.status_error').text('');
	// 	$('.email_error').text('');
	// 	if (username <= 0 || username == '') {
	// 		$('.username_error').text('Username harus diisi');
	// 		return false;
	// 	}
	// 	if (fullname <= 0 || fullname == '') {
	// 		$('.fullname_error').text('Fullname harus diisi');
	// 		return false;
	// 	}

	// 	if (username != 'admin') {
	// 		if (level <= 0 || level == '') {
	// 			$('.level_error').text('Level harus diisi');
	// 			return false;
	// 		}
	// 	}

	// 	if (status == '') {
	// 		$('.status_error').text('Status harus dipilih');
	// 		return false;
	// 	}
	// 	if (email <= 0 || email == '') {
	// 		$('.email_error').text('Email harus dipilih');
	// 		return false;
	// 	}
	// 	if (!(validateEmail(email))) {
	// 		$('.email_error').text('Email tidak valid');
	// 		return false;
	// 	}
	// 	if (id_user <= 0 || id_user == '') {
	// 		if (password <= 0 || password == '') {
	// 			$('.password_error').text('Password harus diisi');
	// 			return false;
	// 		}
	// 	}
	// 	// var dt = $('#form_users').serialize();
	// 	//alert(dt);
	// 	// console.log(dt);
	// 	var url = "{{ URL('user/store2') }}";
	// 	$.ajax({
	// 		data: new FormData(this),
   	// 		dataType:'JSON',
	// 		type: 'POST',
	// 		url: url,
	// 		success: function(response) {
	// 			if (response == 'taken') {
	// 				$('.username_error').text('Username sudah digunakan');
	// 				return false;
	// 			}
	// 			if (response > 0) {
	// 				// console.log(response);
	// 				$('#frm_user').modal('hide');
	// 				$("#id_text").html('<b>Success,</b> Data user telah disimpan');
	// 				$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
	// 					$("#success-alert").alert('close');
	// 					location.reload();
	// 				});
	// 			}
	// 		}
	// 	})
	// });

	$('#btnFilter').click(function(){
		document.form1.target = "_self";
		if ($('#export').length) { $('#export').remove(); }
		document.form1.submit();
	});

	$('#btnExcel').click(function(){
		if ($('#export').length) { $('#export').remove(); }
		$('#form1').append('<input type="hidden" id="export" name="export" value="xls" />');
		document.form1.target = "_blank";
		document.form1.submit();
	});

	$('#btnReset').click(function(){
		document.form1.target = "_self";
		window.location.href = "{{ url('user/pelanggan') }}";
	});

	$('.add_user').click(function() {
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
		$("#title_frm").text("Add User");

		$("#input_nik").hide();

		$('#frm_user').modal('show');
	});

	$(".on_pengguna").on("change", function() {

		if ($(this).val() == "pengguna") {
			$("#input_nik").show();
		} else {
			$("#input_nik").hide();
		}

	});

	function nomorunik(value) {
		if(value == '01'){
			$('#file_input_nik label').text('File NPWP');
			$('#input_nik label').text('NPWP');
		}else if(value == '02'){
			$('#file_input_nik label').text('File NPWP');
			$('#input_nik label').text('NPWP');
		}else if(value == '04'){
			$('#file_input_nik label').text('File NIK');
			$('#input_nik label').text('NIK');
		}else if(value == '03'){
			$('#file_input_nik label').text('File Kartu Mahasiswa');
			$('#input_nik label').text('Kartu Mahasiswa');
		}else{
			$('#file_input_nik label').text('File NIK');
			$('#input_nik label').text('NIK');
		}
	}
</script>

<script>
	
</script>
@endsection