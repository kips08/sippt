@extends('layouts.app')
@section('title','Pengaturan Sertifikat Pelatihan')
@section('judul_utama','Pengaturan')
@section('judul_sub','Sertifikat Pelatihan')
<link href="{{url('highcarts/code/css/highcharts.css')}}" rel="stylesheet" type="text/css" />
@section('isi')

<div class="card mt-2">
	<div class="card-body">
		<form id="sertifikat_pelatihan-form" action="<?= URL::to('/setting/save-sertifikat-pelatihan'); ?>" method="post" enctype="multipart/form-data" autocomplete="off">
			<div class="row">
				<div class="col-sm-4">
					<ul class="nav nav-tabs" id="myTab" role="tablist">
						<li class="nav-item">
							<a class="nav-link active" id="tab-info_param1" data-toggle="tab" href="#tab_cotent-info_param1" role="tab" aria-controls="tab_cotent-info_param1" aria-selected="true">Nomor Sertifikat</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" id="tab-info_param2" data-toggle="tab" href="#tab_cotent-info_param2" role="tab" aria-controls="tab_cotent-info_param2" aria-selected="false">Template</a>
						</li>
					</ul>
					<div class="tab-content" id="myTabContent">
						<div class="tab-pane fade show active" id="tab_cotent-info_param1" role="tabpanel" aria-labelledby="tab-info_param1">
							<table class="table table-sm table-bordered mb-0">
								<tr>
									<td>
										<b class="text-primary">{INC}</b>
										<p class="m-0">
											Auto increment, nomor akan ditambah 1 mengikuti format yang sama.<br />
											<small class="text-muted">Contoh: 0001, 0002, etc...</small>
										</p>
									</td>
								</tr>
								<tr>
									<td>
										<b class="text-primary">{MONTH}</b>
										<p class="m-0">
											Menampilkan urutan bulan dalam format romawi. <br />
											<small class="text-muted">Contoh: I, II, III, etc...</small>
										</p>
									</td>
								</tr>
								<tr>
									<td>
										<b class="text-primary">{MONTH_NUM}</b>
										<p class="m-0">
											Menampilkan urutan bulan dalam format nomor. <br />
											<small class="text-muted">Contoh: 1, 2, 3, etc...</small>
										</p>
									</td>
								</tr>
								<tr>
									<td>
										<b class="text-primary">{YEAR}</b>
										<p class="m-0">
											Menampilkan tahun dalam 4 digit. <br />
											<small class="text-muted">Contoh: <?= date('Y') ?></small>
										</p>
									</td>
								</tr>
								<tr>
									<td>
										<b class="text-primary">{YEAR_2}</b>
										<p class="m-0">
											Menampilkan tahun dalam 2 digit. <br />
											<small class="text-muted">Contoh: <?= date('y') ?></small>
										</p>
									</td>
								</tr>
							</table>
						</div>
						<div class="tab-pane fade" id="tab_cotent-info_param2" role="tabpanel" aria-labelledby="tab-info_param2">
							<table class="table table-sm table-bordered mb-0">
								<tr>
									<td>
										<b class="text-primary">${nomor}</b>
										<p class="m-0">Menampilkan nomor sertifikat.</p>
									</td>
								</tr>
								<tr>
									<td>
										<b class="text-primary">${nama_peserta}</b>
										<p class="m-0">Menampilkan nama penerima sertifikat.</p>
									</td>
								</tr>
								<tr>
									<td>
										<b class="text-primary">${tipe}</b>
										<p class="m-0">Menampilkan tipe penerima sertifikat.</p>
									</td>
								</tr>
								<tr>
									<td>
										<b class="text-primary">${nama_pelatihan}</b>
										<p class="m-0">Menampilkan nama pelatihan.</p>
									</td>
								</tr>
								<tr>
									<td>
										<b class="text-primary">${tanggal_pelatihan}</b>
										<p class="m-0">Menampilkan tanggal pelatihan (data diambil dari jadwal kegiatan yang di input CS).</p>
									</td>
								</tr>
								<tr>
									<td>
										<b class="text-primary">${tanggal_pengesahan}</b>
										<p class="m-0">Menampilkan tanggal pengesahan.</p>
									</td>
								</tr>
								<tr>
									<td>
										<b class="text-primary">${ttd}</b>
										<p class="m-0">Menampilkan TTD & Cap Basah dari hasil upload.</p>
									</td>
								</tr>
								<!-- <tr>
									<td>
										<b class="text-primary">${qrcode}</b>
										<p class="m-0">Menampilkan QrCode dari hasil generate, output dalam bentuk gambar.</p>
									</td>
								</tr> -->
							</table>
						</div>
					</div>
				</div>
				<div class="col-sm-8">
					<input type="hidden" name="id_unor" id="sertifikat_pelatihan-id_unor" value="<?= $id_unor ?>" readonly />
					<input type="hidden" name="id_pengajuan" id="sertifikat_pelatihan-id_pengajuan" value="<?= $id_pengajuan ?>" readonly />
					<div class="form-group row">
						<label class="col-sm-3 col-form-label">Satuan Kerja</label>
						<div class="col-sm-9">
							<input type="text" name="nama_satker" class="form-control" id="sertifikat_pelatihan-nama_satker" value="<?= $satuan_kerja->nama_satker ?>" style="color: #51575d;" readonly />
						</div>
					</div>
					<div class="form-group row">
						<label class="col-sm-3 col-form-label">Format Nomor</label>
						<div class="col-sm-9">
							<input type="text" name="format_nomor" class="form-control" id="sertifikat_pelatihan-format_nomor" value="<?= (!is_null($setting_sertifikat)) ? $setting_sertifikat->format_nomor : '' ?>" />
						</div>
					</div>
					<div class="form-group row">
						<label class="col-sm-3 col-form-label">Nomor Sertifikat Terakhir + 1</label>
						<div class="col-sm-9">
							<div class="input-group mb-1">
								<input type="number" name="last_nomor" class="form-control" id="sertifikat_pelatihan-last_nomor" min="1" value="<?= (!is_null($setting_sertifikat)) ? $setting_sertifikat->last_nomor : '' ?>" />
								<div class="input-group-append">
									<span class="input-group-text">Sistem : <?= $last_sistem_nomor ?></span>
								</div>
							</div>
							<small>*Nomor yang diinput harus lebih besar dari nomor terakhir saat ini.</small> <br>
							<small>*Contoh => Input : 001, Sistem : 005 => Digunakan Sistem</small> <br>
							<small>*Contoh => Input : 005, Sistem : 001 => Digunakan Input</small>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-sm-3 col-form-label">TTD & Cap Basah</label>
						<div class="col-sm-9">
							<input type="file" name="file_ttd" class="form-control mb-1" id="sertifikat_pelatihan-file_ttd" accept="image/jpeg,image/png" />
							<small>*Format file: jpg, jpeg, png. Silahkan Upload Ulang</small>
							<?php if ((!is_null($setting_sertifikat)) && (!is_null($setting_sertifikat->file_ttd))) : ?>
								<div class="mt-1">
									Contoh File Sebelumnya: <a href="<?= URL::to('/templates/' . $setting_sertifikat->file_ttd) ?>" target="_blank">Download</a>
								</div>
							<?php endif ?>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-sm-3 col-form-label">Template Sertifikat</label>
						<div class="col-sm-9">
							<input type="file" name="file_template" class="form-control mb-1" id="sertifikat_pelatihan-file_template" accept="application/vnd.openxmlformats-officedocument.wordprocessingml.document" />
							<small>*Format file: docx. Silahkan Upload Ulang</small>
							<?php if ((!is_null($setting_sertifikat)) && (!is_null($setting_sertifikat->file_template))) : ?>
								<div class="mt-1">
									Contoh File Sebelumnya: <a href="<?= URL::to('/templates/' . $setting_sertifikat->file_template) ?>" target="_blank">Download</a>
								</div>
							<?php endif ?>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-sm-3 col-form-label">&nbsp;</label>
						<div class="col-sm-9">
							<button type="submit" class="btn btn-primary" id="sertifikat_pelatihan-submit">
								<i class="fa fa-save"></i> Simpan Perubahan
							</button>
						</div>
					</div>
				</div>
			</div>
		</form>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function() {
		$(document).on("submit", "#sertifikat_pelatihan-form", function(e) {
			e.preventDefault();
			var prefix = "sertifikat_pelatihan-";
			var submitButton = $("#" + prefix + "submit");
			var form = $("#" + prefix + "form");
			var formUrl = form.attr("action");

			var formData = new FormData();
			formData.append("_token", "{{ csrf_token() }}");
			formData.append('id_pengajuan', $("#" + prefix + "id_pengajuan").val());
			formData.append('id_unor', $("#" + prefix + "id_unor").val());
			formData.append('last_nomor', $("#" + prefix + "last_nomor").val());
			formData.append('format_nomor', $("#" + prefix + "format_nomor").val());
			formData.append('file_ttd', $("#" + prefix + "file_ttd").prop("files")[0]);
			formData.append('file_template', $("#" + prefix + "file_template").prop("files")[0]);

			$.ajax({
				type: "POST",
				url: formUrl,
				data: formData,
				dataType: "json",
				cache: false,
				contentType: false,
				processData: false,
				beforeSend: function() {
					submitButton.attr("disabled", true);
					submitButton.html('Sedang menyimpan...');
				},
				complete: function() {
					submitButton.removeAttr("disabled");
					submitButton.html('<i class="fa fa-save"></i> Simpan Perubahan');
				},
				success: function(response) {
					if (response.status) {
						new Sweetalert2("Sukses!", response.data, "success");
						location.reload();
					} else {
						new Sweetalert2("Oops!", response.data, "error")
					};
				}
			});
		});
	});
</script>

@endsection