@extends('layouts/app')
@section('title','Approval')
@section('judul_utama','Approval')
@section('judul_sub','List')
@section('isi')

<style type="text/css">
	.breadcrumb {
		float: right;
		background: transparent;
	}
</style>

<div class="modal fade" role="dialog" id="confirm_del">
	<div class="modal-dialog" style="width:400px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Konfirmasi</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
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
	<div class="modal-dialog" style="width:800px">
		<div class="modal-content">

			<div class="modal-header">
				<h4 class="modal-title">
					<p id="title_frm"></p>
				</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span></button>

			</div>

			<div class="modal-body" style="padding-bottom:2px;">

				<form role="form" id="form_users" autocomplete="off">
					{{ csrf_field() }}
					<!-- text input -->

					<div class="row">
						<div class="form-group">
							<label>Role</label><span class="label label-danger pull-right level_error"></span>
							<select class="form-control" name="level" id="level">
								<option value="">- Role -</option>
								<?php
								if (!empty($level)) {
									foreach ($level as $l) {
										echo '<option value="' . $l->id . '">' . $l->nama_level . '</option>';
									}
								}
								?>
							</select>
							<input type="hidden" value="" name="id_appr" id="id_appr">
							<input type="hidden" value="" name="id_jns_uji" id="id_jns_uji">
						</div>
					</div>
					<div class="row">
						<div class="col">
							<div class="form-group">
								<label>Urutan</label><span class="label label-danger pull-right urutan_error"></span>
								<input type="text" class="form-control" name="urutan" id="urutan" value="" placeholder="Urutan" autocomplete="off" />
							</div>
						</div>
						<div class="col">
							<div class="form-group">
								<label>Urutan</label><span class="label label-danger pull-right urutan_error"></span>
								<input type="text" class="form-control" name="urutan" id="urutan" value="" placeholder="Urutan" autocomplete="off" />
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col">
							<div class="form-group">
								<label>Survei</label><span class="label label-danger pull-right urutan_error"></span>
								<input type="text" class="form-control" name="survey" id="survey" value="" placeholder="Survei" autocomplete="off" />
							</div>
						</div>
						<div class="col">
							<div class="form-group">
								<label>Terima Bayar</label><span class="label label-danger pull-right urutan_error"></span>
								<input type="text" class="form-control" name="bayar" id="bayar" value="" placeholder="Bayar" autocomplete="off" />
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col">
							<div class="form-group">
								<label>Upload Billing</label><span class="label label-danger pull-right urutan_error"></span>
								<input type="text" class="form-control" name="upload" id="upload" value="" placeholder="Billing" autocomplete="off" />
							</div>
						</div>
						<div class="col">
							<div class="form-group">
								<label>Generate LHU</label><span class="label label-danger pull-right urutan_error"></span>
								<input type="text" class="form-control" name="lhu" id="lhu" value="" placeholder="LHU" autocomplete="off" />
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col">
							<div class="form-group">
								<label>Generate Sample</label><span class="label label-danger pull-right urutan_error"></span>
								<input type="text" class="form-control" name="sample" id="sample" value="" placeholder="Sample" autocomplete="off" />
							</div>
						</div>
						<div class="col">
							<div class="form-group">
								<label>Berita Acara</label><span class="label label-danger pull-right urutan_error"></span>
								<input type="text" class="form-control" name="ba" id="ba" value="" placeholder="Berita Acara" autocomplete="off" />
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col">
							<div class="form-group">
								<label>Output</label><span class="label label-danger pull-right urutan_error"></span>
								<input type="text" class="form-control" name="output" id="output" value="" placeholder="Output" autocomplete="off" />
							</div>
						</div>
						<div class="col">
							<div class="form-group">
								<label>Waktu (Jam)</label><span class="label label-danger pull-right urutan_error"></span>
								<input type="text" class="form-control" name="waktu" id="waktu" value="" placeholder="Waktu" autocomplete="off" />
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col">
							<div class="form-group">
								<label>Kelengkapan</label><span class="label label-danger pull-right urutan_error"></span>
								<input type="text" class="form-control" name="kelengkapan" id="kelengkapan" value="" placeholder="Kelengkapan" autocomplete="off" />
							</div>
						</div>
						<div class="col">
							<div class="form-group">
								<label>Aktivitas</label><span class="label label-danger pull-right urutan_error"></span>
								<input type="text" class="form-control" name="aktivitas" id="aktivitas" value="" placeholder="Aktivitas" autocomplete="off" />
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col">
							<div class="form-group">
								<label>LHU Simpul</label><span class="label label-danger pull-right urutan_error"></span>
								<input type="text" class="form-control" name="lhusimpul" id="lhusimpul" value="" placeholder="Kelengkapan" autocomplete="off" />
							</div>
						</div>
						<div class="col">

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
		<!-- <a href="#"><button class="btn btn-success add_user"><i class="fa fa-plus"></i> Add Approval</button></a> -->

	</div>
	<div class="card-body">
		<div class='alert alert-info alert-dismissable' id="success-alert">

			<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
			<div id="id_text"><b>Welcome</b></div>
		</div>
		
	</div>

	<div class="table-responsive">
			<table id="example88" class="table table-bordered table-striped">
				<thead>
					<tr>
						<th class="td-toggle-details border-0 bgc-white shadow-sm"></th>
						<th style="text-align:center; width:4%">No.</th>
						<th style="text-align:center; width:12%">Aktivitas</th>
						<th style="text-align:center; width:10%">Role ID</th>
						<th style="text-align:center; width:10%">Urutan</th>
						<th style="text-align:center; width:10%">Waktu</th>
						<th style="text-align:center; width:5%">Output</th>
						<th style="text-align:center; width:5%">Sample</th>
						<th style="text-align:center; width:5%">LHU</th>
						<th style="text-align:center; width:5%">Upload</th>
						<th style="text-align:center; width:5%">Bayar</th>
						<th style="text-align:center; width:5%">BA</th>
						<!-- <th style="text-align:center; width:15%">Action</th> -->
					</tr>
				</thead>
				<tbody>
					<?php
					$i = 1;

					if (!empty($approval)) {
						foreach ($approval as $n) {
							$info = '';

							$info = $n->id_approval . 'Þ' . $n->role_id . 'Þ' . $n->urutan . 'Þ' . $n->aktivitas . 'Þ' . $n->kelengkapan . 'Þ' . $n->waktu . 'Þ' . $n->output . 'Þ' . $n->sample . 'Þ' . $n->lhu . 'Þ' . $n->upload . 'Þ' . $n->bayar . 'Þ' . $n->ba . 'Þ' . $n->survey . 'Þ' . $n->lhusimpul;
							$view_sub = '';
							echo '<tr>';
							echo '<td class="td-toggle-details pos-rel">
                       			<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
                      		</td>';
							echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
							echo '<td style="vertical-align: middle;">' . $n->aktivitas . '</td>';
							echo '<td style="vertical-align: middle;">' . $n->nama_level . '</td>';
							echo '<td align="center" style="vertical-align: middle;">' . $n->urutan . '</td>';
							echo '<td style="vertical-align: middle;">' . $n->waktu . '</td>';
							echo '<td style="vertical-align: middle;">' . $n->output . '</td>';
							echo '<td style="vertical-align: middle;">' . $n->sample . '</td>';
							echo '<td style="vertical-align: middle;">' . $n->lhu . '
						</td>';
							echo '<td style="vertical-align: middle;">' . $n->upload . '
						</td>';
							echo '<td style="vertical-align: middle;">' . $n->bayar . '
						</td>';
							echo '<td style="vertical-align: middle;">' . $n->ba . '
						</td>';


			// 				echo '<td align="center" style="vertical-align: middle;">

			// <a href="#" title="Edit" id="' . $info . '" class="edit_user"><button class="btn btn-xs btn-success"><i class="fa fa-edit"></i> Edit</button></a>
			// <a href="#" title="Delete" id="' . $n->id_approval . '" class="del_user"><button class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i> Delete</button></a></td>';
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

	$("#example88").on('click', '.del_user', function() {
	//$('.del_user').click(function() {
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
		var url = "{{ URL('approval/hapus') }}";
		$.ajax({
			data: {
				id_user: id,
				_token: "{{ csrf_token() }}",
			},
			url: url,
			type: "POST",
			success: function(response) {
				$('#confirm_del').modal('hide');
				$("#id_text").html('<b>Success,</b> Data telah dihapus');
				$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
					$("#success-alert").alert('close');
					location.reload();
				});
			}
		});

	});
	$('.yes_save').click(function() {
		var id_appr = $('#id_appr').val();
		var level = $('#level').val();
		var urutan = $('#urutan').val();
		var aktivitas = $('#aktivitas').val();
		var waktu = $('#waktu').val();
		var output = $('#output').val();
		var kelengkapan = $('#kelengkapan').val();

		$('.level_error').text('');
		$('.urutan_error').text('');

		if (level <= 0 || level == '') {
			$('.level_error').text('Role ID harus diisi');
			return false;
		}
		if (urutan <= 0 || urutan == '') {
			$('.urutan_error').text('Urutan harus diisi');
			return false;
		}
		$('#id_jns_uji').val('<?php echo $jns_uji->id_pengujian; ?>');
		var dt = $('#form_users').serialize();
		var url = "{{ URL('approval/store') }}";

		$.ajax({
			data: dt,
			type: 'POST',
			url: url,
			success: function(response) {
				if (response == 'taken') {
					$('.urutan_error').text('Nomor urutan sudah ada');
					return false;
				}
				if (response > 0) {

					$('#frm_user').modal('hide');
					$("#id_text").html('<b>Success,</b> Data telah disimpan');
					$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
						$("#success-alert").alert('close');
						location.reload();
					});
				}
			},
			error: function(XMLHttpRequest) {
				console.log(XMLHttpRequest);
			}
		})
	});

	$('.add_user').click(function() {
		$('.level_error').text('');
		$('.urutan_error').text('');
		$('#id_appr').val('');
		$('#form_users').find("input[type=text], select").val("");
		$('#urutan').removeAttr("disabled");
		$('#frm_user').modal({
			backdrop: 'static',
			keyboard: false
		});

		$("#title_frm").text("Add Approval");
		$('#frm_user').modal('show');
	});
	$(function() {
		$('#example88').dataTable({
			//"scrollX": true,
			responsive: true,
			// Bfrtip tanpa page length
			// Blfrtip dengan page length
			dom: 'Blfrtip',
			responsive: true,
            // lengthMenu: [10, 20, 50, 100, 200, 500],
			buttons: [
				'excel'
			]
		});
	});
	$("#example88").on('click', '.edit_user', function() {
	//$('.edit_user').click(function() {
		$('.level_error').text('');
		$('.urutan_error').text('');
		$('#form_users').find("input[type=text], select").val("");
		var val = $(this).get(0).id;
		var dt = val.split('Þ');
		//alert(dt);
		$('#id_appr').val(dt[0]);
		$('#level').val(dt[1]);
		$('#urutan').val(dt[2]);
		$('#aktivitas').val(dt[3]);
		$('#waktu').val(dt[5]);
		$('#kelengkapan').val(dt[4]);
		$('#output').val(dt[6]);
		$('#sample').val(dt[7]);
		$('#lhu').val(dt[8]);
		$('#upload').val(dt[9]);
		$('#bayar').val(dt[10]);
		$('#ba').val(dt[11]);
		$('#survey').val(dt[12]);
		$('#lhusimpul').val(dt[13]);
		$('#urutan').prop('disabled', true);
		$('#frm_user').modal({
			backdrop: 'static',
			keyboard: false
		});
		$("#title_frm").text("Edit Approval");
		$('#frm_user').modal('show');
	});
	$('#urutan').keyup(function(event) {

		// format number
		$(this).val(function(index, value) {
			return value
				.replace(/\D/g, "")
				.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
		});
	});
</script>
@endsection