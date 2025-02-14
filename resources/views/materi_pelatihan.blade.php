@extends('layouts/app')
@section('title','Kelola Materi')
@section('judul_utama','Kelola Materi')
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

	.breadcrumb {
		float: right;
		background: transparent;
	}
</style>

<div class="modal fade" role="dialog" id="materi-form-modal" data-backdrop="static" data-keyboard="false">
	<div class="modal-dialog" style="width:800px">
		<div class="modal-content">
			<div class="modal-header">
				<h5>Materi</h5>
			</div>
			<form id="materi-form" method="POST" enctype="multipart/form-data">
				<div class="modal-body">
					<input type="hidden" name="_token" value="{{ csrf_token() }}" readonly />
					<div class="form-group">
						<label required>Jenis Pelatihan</label>
						<input type="text" name="jenis_pelatihan" id="materi-jenis_pelatihan" class="form-control" maxlength="250" required />
					</div>
					<div class="form-group">
						<label>
							Dokumen
							<a href="javascript:;" class="action-add-materi_dok" title="Tambah Dokumen"><i class="fa fa-plus-circle"></i></a>
						</label>
						<div class="border p-2 materi-list_dok"></div>
						<div class="border p-2 materi-list_dok_existing"></div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="reset" class="btn btn-danger action-cancel-materi" data-dismiss="modal">Close</button>
					<button type="submit" class="btn btn-warning action-save-materi">Save</button>
				</div>
			</form>
		</div>
		<!-- /.modal-content -->
	</div>
	<!-- /.modal-dialog -->
</div>

<div class="box box-success">
	<div class="box-header">
		<button class="btn btn-success action-add-materi">
			<i class="fa fa-plus"></i> Tambah Materi
		</button>
	</div>
	<div class="card-body">
		<div class="table-responsive">
			<table id="example88" class="table table-bordered table-striped">
				<thead>
					<tr>
						<th class="td-toggle-details border-0 bgc-white shadow-sm"></th>
						<th style="text-align:center; width:2%">No.</th>
						<!-- <th style="text-align:center; width:10%">Kode Tarif</th> -->
						<th style="text-align:center; width:20%">Jenis Pelatihan</th>
						<th style="text-align:center; width:20%">Materi</th>
						<th style="text-align:center; width:4%">Action</th>
					</tr>
				</thead>
				<tbody class="pos-rel">
					<?php
					$i = 1;
					if ($materi->isNotEmpty()) {
						foreach ($materi as $n) {
							$info = '';
							$info = $n->id . 'Þ' . $n->kode_tarif . 'Þ' . $n->jenis_pelatihan;
							$lampiran = DB::table('tbl_dok_materi')->where('id_materi', $n->id)->get();

							echo '<tr>';
							echo '<td class="td-toggle-details pos-rel"><div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div></td>';
							echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
							// echo '<td style="vertical-align: middle;">' . $n->kode_tarif . '</td>';
							echo '<td style="vertical-align: middle;">' . $n->jenis_pelatihan . '</td>';
							echo '<td style="vertical-align: middle;">';

							if (count($lampiran) > 0) {
								foreach ($lampiran as $index => $item) {
									$lampiranPath = URL('sert2/' . $item->filename);
									$lampiranLink = '<a href="' . $lampiranPath . '" target="_blank" ><i class="fa fa-download"></i> Download </a>';
									$lampiranKeterangan = (!is_null($item->keterangan) && !empty($item->keterangan)) ? $item->keterangan : '-';

									echo '
										' . $lampiranLink . ' <br>
										Keterangan: ' . $lampiranKeterangan . '
										<hr class="mb-1 mt-1 border-dashed">
									';
								};
							};

							echo '</td>';
							echo '<td align="center" style="vertical-align: middle;">
										<a href="javascript:;" title="Edit" id="' . $info . '" data-ref="' . $n->id . '" data-jenis_pelatihan="' . $n->jenis_pelatihan . '" class="btn btn-xs btn-success action-edit-materi"><i class="fa fa-edit"></i> Edit</a>
										<div class="mb-1"></div>
										<a href="javascript:;" title="Delete" data-ref="' . $n->id . '" class="btn btn-xs btn-danger action-delete-materi"><i class="fa fa-trash"></i> Delete</a>
									</td>';
							echo '</tr>';
						};
					};
					?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<script type="text/javascript">
	var indexMateriDok = 0;
	var keyMateri = null;

	$(function() {
		$('#example88').dataTable({
			responsive: true
		});
		$("input").attr("autocomplete", "off");
	});

	$(document).on("click", ".action-add-materi", function(e) {
		e.preventDefault();

		// Set key, important!
		keyMateri = null;

		$("#materi-form-modal").modal("show");
		$("#materi-form").trigger("reset");
		$(".materi-list_dok").html("");
		$(".materi-list_dok_existing").html("").hide();
		$(".action-add-materi_dok").click();
	});

	$(document).on("click", ".action-edit-materi", function(e) {
		e.preventDefault();
		var ref = $(this).attr("data-ref");
		var jenis_pelatihan = $(this).attr("data-jenis_pelatihan");

		// Set key, important!
		keyMateri = ref;

		$("#materi-form-modal").modal("show");
		$("#materi-form").trigger("reset");
		$("#materi-form #materi-jenis_pelatihan").val(jenis_pelatihan).trigger("input");
		$(".materi-list_dok").html("");
		$(".materi-list_dok_existing").html("").hide();

		_getMateriDok();
	});

	$(document).on("click", ".action-add-materi_dok", function(e) {
		e.preventDefault();
		var list = $(".materi-list_dok");
		var dom = `
			<div class="materi-list_dok_new-${indexMateriDok}">
				<div class="input-group">
					<input type="file" name="materi_dok[${indexMateriDok}]" id="materi_dok${indexMateriDok}" class="form-control" accept=".pdf, .doc, .docx"/>
					<div class="input-group-append">
						<span class="input-group-text" style="height: 38px;">
							<a href="javascript:;" class="action-delete-materi_dok_new" data-ref="${indexMateriDok}" title="Delete"><i class="fa fa-trash"></i></a>
						</span>
					</div>
				</div>
				<input type="text" name="materi_dok_keterangan[${indexMateriDok}]" class="form-control" maxlength="200" placeholder="Keterangan" />
				<hr class="mb-2 mt-2 border-dashed">
			</div>
		`;

		list.append(dom);
		indexMateriDok++;
	});

	$(document).on("click", ".action-delete-materi_dok", function(e) {
		e.preventDefault();
		var ref = $(this).attr("data-ref");

		new swal({
			title: "Confirm",
			text: "Anda akan menghapus data, lanjutkan?",
			type: "warning",
			showCancelButton: true,
			confirmButtonColor: '#DD6B55',
			confirmButtonText: "Yes",
			cancelButtonText: "No",
			closeOnConfirm: false
		}).then((result) => {
			if (result.value) {
				$.ajax({
					type: "post",
					url: "<?= URL::to('/list-materi/delete-dok') ?>",
					data: {
						_token: "{{ csrf_token() }}",
						id: ref,
					},
					dataType: "json",
					beforeSend: function() {
						$(".action-cancel-materi").attr("disabled", true);
						$(".action-save-materi").attr("disabled", true);
						$(".action-save-materi").html("Sedang menghapus...");
					},
					complete: function() {
						$(".action-cancel-materi").removeAttr("disabled");
						$(".action-save-materi").removeAttr("disabled");
						$(".action-save-materi").html("Save");
					},
					success: function(response) {
						if (response.status) {
							$(".materi-list_dok_existing_item-" + ref).remove();
						} else {
							new swal("Oops!", response.data, "error");
						};
					},
					error: function() {
						new swal("Oops!", "Terjadi kesalahan ketika menghapus data.", "error");
					}
				});
			};
		});
	});

	$(document).on("click", ".action-save-materi", function(e) {
		e.preventDefault();
		var formData = new FormData($(this).parents("form")[0]);

		$.ajax({
			type: "POST",
			url: "<?= URL::to('/list-materi/store-dok?ref=') ?>" + keyMateri,
			data: formData,
			dataType: "json",
			cache: false,
			contentType: false,
			processData: false,
			beforeSend: function() {
				$(".action-cancel-materi").attr("disabled", true);
				$(".action-save-materi").attr("disabled", true);
				$(".action-save-materi").html("Sedang menyimpan...");
			},
			complete: function() {
				$(".action-cancel-materi").removeAttr("disabled");
				$(".action-save-materi").removeAttr("disabled");
				$(".action-save-materi").html("Save");
			},
			success: function(response) {
				if (response.status) {
					$("#materi-form-modal").modal("hide");
					new swal("Success", response.data, "success");
					// setTimeout(function() {
						location.reload();
					// }, 1500);
				} else {
					new swal("Oops!", response.data, "error");
				};
			},
			error: function(XMLHttpRequest) {
				new swal("Oops!", "Terjadi kesalahan ketika menyimpan data.", "error");
			}
		});
	});

	$(document).on("click", ".action-cancel-materi", function(e) {
		e.preventDefault();
		location.reload();
	});

	$(document).on("click", ".action-delete-materi", function(e) {
		e.preventDefault();
		var ref = $(this).attr("data-ref");

		new swal({
			title: "Confirm",
			text: "Anda akan menghapus data, lanjutkan?",
			type: "warning",
			showCancelButton: true,
			confirmButtonColor: '#DD6B55',
			confirmButtonText: "Yes",
			cancelButtonText: "No",
			closeOnConfirm: false
		}).then((result) => {
			if (result.value) {
				$.ajax({
					type: "post",
					url: "<?= URL::to('/list-materi/delete-materi') ?>",
					data: {
						_token: "{{ csrf_token() }}",
						id: ref,
					},
					dataType: "json",
					success: function(response) {
						if (response.status) {
							new swal("Success", response.data, "success");
							// setTimeout(function() {
								location.reload();
							// }, 1500);
						} else {
							new swal("Oops!", response.data, "error");
						};
					},
					error: function() {
						new swal("Oops!", "Terjadi kesalahan ketika menghapus data.", "error");
					}
				});
			};
		});
	});

	$(document).on("click", ".action-delete-materi_dok_new", function(e) {
		e.preventDefault();
		var ref = $(this).attr("data-ref");
		var item = $(".materi-list_dok_new-" + ref);
		item.remove();
	});

	function _getMateriDok() {
		$.ajax({
			type: "get",
			url: "<?= URL::to('list-materi/get-dok') ?>",
			data: {
				id_materi: keyMateri,
			},
			beforeSend: function() {
				$(".materi-list_dok").html("<i>Sedang mengambil data...</i>");
				$(".action-add-materi_dok").hide();
				$(".action-save-materi").hide();
			},
			complete: function() {
				$(".materi-list_dok").html("");
				$(".action-add-materi_dok").show();
				$(".action-save-materi").show();
			},
			success: function(response) {
				var list = $(".materi-list_dok_existing");
				var dom = '';

				if (response.length > 0) {
					response.map((item, index) => {
						var path = "<?= URL('sert2') ?>" + "/" + item.filename;
						var keterangan = (item.keterangan != null && item.keterangan != "") ? item.keterangan : "-";
						dom += `
							<div class="materi-list_dok_existing_item-${item.id}">
								<a href="${path}" target="_blank"><i class="fa fa-download"></i> Download</a> &nbsp;&#8212;&nbsp;
								<a href="javascript:;" data-ref="${item.id}" class="action-delete-materi_dok">Delete</a> <br>
								Keterangan: ${keterangan}
								<hr class="mb-1 mt-1 border-dashed">
							</div>
						`;
					});
					list.html(dom).show();
				} else {
					setTimeout(function() {
						$(".action-add-materi_dok").click();
					}, 100);
				};
			},
			error: function() {
				new swal("Oops!", "Terjadi kesalahan ketika mengambil data dokumen.", "error");
			}
		});
	};
</script>
@endsection