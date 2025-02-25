@extends('layouts.app')
@section('title','Pengaturan Format LHU Kalibrasi')
@section('judul_utama','Pengaturan')
@section('judul_sub','Format LHU Kalibrasi')
<link href="{{url('highcarts/code/css/highcharts.css')}}" rel="stylesheet" type="text/css" />
@section('isi')

<div class="card mt-2">
	<div class="card-body">
		<form id="sertifikat_pelatihan-form" action="<?= URL::to('/setting/save-survey-balai'); ?>" method="post" enctype="multipart/form-data" autocomplete="off">
			<div class="row">
				<div class="col-sm-12">
					<input type="hidden" name="id_unor" id="sertifikat_pelatihan-id_unor" value="<?= $id_unor ?>" readonly />
					<div class="form-group row">
						<div class="form-group col-sm-3">
							<label class=" col-form-label">Survey</label><br />
							<small class="text-muted">Isi Link Gfrom</small>
						</div>
						<div class="col-sm-9">
							<input type="text" name="survey" class="form-control" id="sertifikat_pelatihan-survey" value="<?= $satuan_kerja->survey ?>" />
						</div>
					</div>
					<div class="form-group row">
						<label class="col-sm-3 col-form-label">&nbsp;</label>
						<div class="col-sm-9">
							<button type="submit" class="btn btn-primary" id="sertifikat_pelatihan-submit">
								<i class="fa fa-save"></i> Simpan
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
			formData.append('id_unor', $("#" + prefix + "id_unor").val());
			formData.append('survey', $("#" + prefix + "survey").val());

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