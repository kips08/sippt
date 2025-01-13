@extends('layouts/app')
@section('title','Level')
@section('judul_utama','Level')
@section('judul_sub','List')
@section('isi')

<?php
$tanggal = date('Y-m');


$id_level = isset($level->id) ? $level->id : '';
$nama_level = isset($level->nama_level) ? ucwords($level->nama_level) : '';
$user = isset($level->users) && $level->users > 0 ? 'checked' : '';
$_level = isset($level->level) && $level->level > 0 ? 'checked' : '';
$area = isset($level->area) && $level->area > 0 ? 'checked' : '';
$jp = isset($level->jp) && $level->jp > 0 ? 'checked' : '';
$lab = isset($level->lab) && $level->lab > 0 ? 'checked' : '';
$pelanggan = isset($level->pelanggan) && $level->pelanggan > 0 ? 'checked' : '';
$param = isset($level->param) && $level->param > 0 ? 'checked' : '';
$tarif_kemenkeu = isset($level->tarif_kemenkeu) && $level->tarif_kemenkeu > 0 ? 'checked' : '';
$satker = isset($level->satker) && $level->satker > 0 ? 'checked' : '';
$layanan = isset($level->layanan) && $level->layanan > 0 ? 'checked' : '';
$survey = isset($level->survey) && $level->survey > 0 ? 'checked' : '';
$km = isset($level->km) && $level->km > 0 ? 'checked' : '';
$kat_km = isset($level->kat_km) && $level->kat_km > 0 ? 'checked' : '';
$data_pengujian = isset($level->data_pengujian) && $level->data_pengujian > 0 ? 'checked' : '';
$data_pengajuan = isset($level->data_pengajuan) && $level->data_pengajuan > 0 ? 'checked' : '';
$penerimaan = isset($level->penerimaan) && $level->penerimaan > 0 ? 'checked' : '';
$jns_uji = isset($level->jns_uji) && $level->jns_uji > 0 ? 'checked' : '';
$uji_parameter = isset($level->uji_parameter) && $level->uji_parameter > 0 ? 'checked' : '';

$input_hasil= isset($level->input_hasil) && $level->input_hasil > 0 ? 'checked' : '';
$biaya_lain = isset($level->biaya_lain) && $level->biaya_lain > 0 ? 'checked' : '';

$wlhu= isset($level->wlhu) && $level->wlhu > 0 ? 'checked' : '';
$wbayar= isset($level->wbayar) && $level->wbayar > 0 ? 'checked' : '';
$wfterima = isset($level->wfterima) && $level->wfterima > 0 ? 'checked' : '';
$no_berita_acara = isset($level->no_berita_acara) && $level->no_berita_acara > 0 ? 'checked' : '';

// $parameter_uji = isset($level->parameter_uji) && $level->parameter_uji > 0 ? 'checked' : '';
$target= isset($level->target) && $level->target > 0 ? 'checked' : '';

?>

<div class="box box-success">

<div class="box-body">
<form name="frm_editrole" id="frm_editrole"  method="post">
	{{ csrf_field() }}
	<table  class="table table-bordered table-reponsive">
		<tr class="header_kolom">
			<th style="vertical-align: middle; text-align:left">Level</th>
		</tr>
		<tr style="border:none;">
			<td class="h_tengah" style="vertical-align:middle; border:none;">
				<table class="table table-responsive">
					<tr style="vertical-align:middle; border:none;">
						<td style="border:none;" width="8%"><b>Nama Level</td>
						<td style="border:none;" width="2%">:</td>
						<td style="border:none;" width="40%">
						<input name="nama_level" value="<?php echo $nama_level;?>" type="text" style="width:100%; height:37px; padding-left: 5px;"/>
						</td>
						<input name="id_level" value="<?php echo $id_level;?>" type="hidden" style="width:100%; height:24px;"/>
						<td style="border:none;" width="50%">
							<select class="form-control" name="kode_satker" id="kode_satker">
								<option value="">--Pilih Satuan Kerja--</option>
								@if (!empty($satuankerja))
									@foreach ($satuankerja as $s)
										@if(!empty($level->kode_satker))
											@if($s->id_satker == $level->kode_satker)
												<option selected value="{{$s->id_satker}}">{{$s->nama_satker}}</option>;
											@else
												<option value="{{$s->id_satker}}">{{$s->nama_satker}}</option>;
											@endif
										@else
											<option value="{{$s->id_satker}}">{{$s->nama_satker}}</option>;
										@endif
									@endforeach
								@endif
							</select>
						</td>
					</tr>
				</table>
			</td>
		</tr>
	</table>

	<table  class="table table-bordered table-reponsive">
		<tr class="header_kolom">
			<th style="vertical-align: middle; text-align:left" colspan=2>Role(Hak akses management)</th>
		</tr>
		<tr style="border-top:none;">
			<td class="h_tengah" style="vertical-align:middle; border-top:none; width:50%;">
				<table class="table table-responsive">
					<tr style="border-bottom:1px solid #ddd;">
						<td style="border-top:none; text-align:left;" width="47%"><b>User</b></td>
						<td style="border-top:none;">
							<input name="user" <?php echo $user;?> type="checkbox" value=1 />
						</td>
					</tr>
					<tr style="border-bottom:1px solid #ddd;">
						<td style="border-top:none; text-align:left;" width="40%"><b>Area</b></td>
						<td style="border-top:none;">
							<input name="area" <?php echo $area;?> type="checkbox" value=1 />
						</td>
					</tr>
					<tr style="border-bottom:1px solid #ddd;">
						<td style="border-top:none; text-align:left;" width="40%"><b>Laboratorium</b></td>
						<td style="border-top:none;">
							<input name="lab" <?php echo $lab;?> type="checkbox" value=1 />
						</td>
					</tr>
					<tr style="border-bottom:1px solid #ddd;">
						<td style="border-top:none; text-align:left;" width="40%"><b>Parameter</b></td>
						<td style="border-top:none;">
							<input name="param" <?php echo $param;?> type="checkbox" value=1 />
						</td>
					</tr>
					<tr style="border-bottom:1px solid #ddd;">
						<td style="border-top:none; text-align:left;" width="40%"><b>Satuan Kerja</b></td>
						<td style="border-top:none;">
							<input name="satker" <?php echo $satker;?> type="checkbox" value=1 />
						</td>
					</tr>
					<tr style="border-bottom:1px solid #ddd;">
						<td style="border-top:none; text-align:left;" width="40%"><b>Knowledge Management</b></td>
						<td style="border-top:none;">
							<input name="km" <?php echo $km;?> type="checkbox" value=1 />
						</td>
					</tr>
					<tr style="border-bottom:1px solid #ddd;">
						<td style="border-top:none; text-align:left;" width="40%"><b>Pengujian/Kalibrasi</b></td>
						<td style="border-top:none;">
							<input name="data_pengujian" <?php echo $data_pengujian;?> type="checkbox" value=1 />
						</td>
					</tr>
					<tr style="border-bottom:1px solid #ddd;">
						<td style="border-top:none; text-align:left;" width="40%"><b>Layanan</b></td>
						<td style="border-top:none;">
							<input name="layanan" <?php echo $layanan;?> type="checkbox" value=1 />
						</td>
					</tr>
					<tr style="border-bottom:1px solid #ddd;">
						<td style="border-top:none; text-align:left;" width="40%"><b>Penerimaan Dashboard</b></td>
						<td style="border-top:none;">
							<input name="penerimaan" <?php echo $penerimaan;?> type="checkbox" value=1 />
						</td>
					</tr>

					<tr style="border-bottom:1px solid #ddd;">
						<td style="border-top:none; text-align:left;" width="40%"><b><b>Input Hasil Uji</td>
						<td style="border-top:none;">
							<input name="input_hasil" <?php echo $input_hasil;?> type="checkbox" value=1 />
						</td>
					</tr>
				</table>
			</td>
			<td class="h_tengah" style="width:50%; border-top:none;">
				<table class="table table-responsive">
					<tr style="border-bottom:1px solid #ddd;">
						<td style="border-top:none; text-align:left;" width="47%"><b>Level</b></td>
						<td style="border-top:none;">
							<input name="level" <?php echo $_level;?> type="checkbox" value=1 />
						</td>
					</tr>
					<tr style="border-bottom:1px solid #ddd;">
						<td style="border-top:none; text-align:left;" width="40%"><b>Jenis Pelanggan</b></td>
						<td style="border-top:none;">
							<input name="jp" <?php echo $jp;?> type="checkbox" value=1 />
						</td>
					</tr>
					<tr style="border-bottom:1px solid #ddd;">
						<td style="border-top:none; text-align:left;" width="40%"><b>Pelanggan</b></td>
						<td style="border-top:none;">
							<input name="pelanggan" <?php echo $pelanggan;?> type="checkbox" value=1 />
						</td>
					</tr>
					<tr style="border-bottom:1px solid #ddd;">
						<td style="border-top:none; text-align:left;" width="40%"><b>Tarif Kemenkeu</b></td>
						<td style="border-top:none;">
							<input name="tarif_kemenkeu" <?php echo $tarif_kemenkeu;?> type="checkbox" value=1 />
						</td>
					</tr>
					<tr style="border-bottom:1px solid #ddd;">
						<td style="border-top:none; text-align:left;" width="40%"><b>Survey</b></td>
						<td style="border-top:none;">
							<input name="survey" <?php echo $survey;?> type="checkbox" value=1  />
						</td>
					</tr>
					<tr style="border-bottom:1px solid #ddd;">
						<td style="border-top:none; text-align:left;" width="40%"><b>Kategori Knowledge Management</b></td>
						<td style="border-top:none;">
							<input name="kat_km" <?php echo $kat_km;?> type="checkbox" value=1 />
						</td>
					</tr>
					<tr style="border-bottom:1px solid #ddd;">
						<td style="border-top:none; text-align:left;" width="40%"><b>Jenis Pengujian</b></td>
						<td style="border-top:none;">
							<input name="jns_uji" <?php echo $jns_uji;?> type="checkbox" value=1 />
						</td>
					</tr>
					<tr style="border-bottom:1px solid #ddd;">
						<td style="border-top:none; text-align:left;" width="40%"><b>Data Pengajuan</b></td>
						<td style="border-top:none;">
							<input name="data_pengajuan" <?php echo $data_pengajuan;?> type="checkbox" value=1 />
						</td>
					</tr>

					<tr style="border-bottom:1px solid #ddd;">
						<td style="border-top:none; text-align:left;" width="40%"><b><b>Parameter Uji</td>
						<td style="border-top:none;">
							<input name="uji_parameter" <?php echo $uji_parameter;?> type="checkbox" value=1 />
						</td>
					</tr>


					<tr style="border-bottom:1px solid #ddd;">
						<td style="border-top:none; text-align:left;" width="40%"><b><b>Biaya Analis</td>
						<td style="border-top:none;">
							<input name="biaya_lain" <?php echo $biaya_lain;?> type="checkbox" value=1 />
						</td>
					</tr>



				</table>
			</td>
		</tr>


		<tr class="header_kolom">
			<th style="vertical-align: middle; text-align:left" colspan=2>Role(Wewenang)</th>
		</tr>
		<tr>


		<td class="h_tengah" style="vertical-align:middle; border-top:none; width:50%;">
				<table class="table table-responsive">
					<tr style="border-bottom:1px solid #ddd;">
						<td style="border-top:none; text-align:left;" width="47%"><b>PRINT LHU</b></td>
						<td style="border-top:none;">
							<input name="wlhu" <?php echo $wlhu;?> type="checkbox" value=1 />
						</td>
					</tr>
					</table>
        </td>

      <td class="h_tengah" style="vertical-align:middle; border-top:none; width:50%;">
				<table class="table table-responsive">
					<tr style="border-bottom:1px solid #ddd;">
						<td style="border-top:none; text-align:left;" width="47%"><b>FORM TERIMA</b></td>
						<td style="border-top:none;">
							<input name="wfterima" <?php echo $wfterima;?> type="checkbox" value=1 />
						</td>
					</tr>
					</table>
        </td>
		</tr>

		<tr>


		<td class="h_tengah" style="vertical-align:middle; border-top:none; width:50%;">
				<table class="table table-responsive">
					<tr style="border-bottom:1px solid #ddd;">
						<td style="border-top:none; text-align:left;" width="47%"><b>NOMOR BERITA ACARA</b></td>
						<td style="border-top:none;">
							<input name="no_berita_acara" <?php echo $no_berita_acara;?> type="checkbox" value=1 />
						</td>
					</tr>
					</table>
        </td>

      <td class="h_tengah" style="vertical-align:middle; border-top:none; width:50%;">

             <table class="table table-responsive">
					<tr style="border-bottom:1px solid #ddd;">
						<td style="border-top:none; text-align:left;" width="47%"><b>PROSES BAYAR</b></td>
						<td style="border-top:none;">
							<input name="wbayar" <?php echo $wbayar;?> type="checkbox" value=1 />
						</td>
					</tr>
					</table>


        </td>
		</tr>



				<tr>


		<td class="h_tengah" style="vertical-align:middle; border-top:none; width:50%;">
				<table class="table table-responsive">
					<tr style="border-bottom:1px solid #ddd;">
						<td style="border-top:none; text-align:left;" width="47%"><b>TARGET</b></td>
						<td style="border-top:none;">
							<input name="target" <?php echo $target;?> type="checkbox" value=1 />
						</td>
					</tr>
					</table>
        </td>

      <td class="h_tengah" style="vertical-align:middle; border-top:none; width:50%;">

             <table class="table table-responsive">
					<tr style="border-bottom:1px solid #ddd;">
						<td style="border-top:none; text-align:left;" width="47%"><b></b></td>
						<td style="border-top:none;">

						</td>
					</tr>
					</table>


        </td>
		</tr>

	</table>

</form>


</div>
<div class="box-footer" style="height:35px;">
	<div class="clearfix"></div>
	<div class="pull-right" style="margin-bottom: 10px; margin-right: 10px;">
		<button type="button" class="btn btn-danger canc"><i class="glyphicon glyphicon-remove"></i> Cancel</button>
		<button type="button" class="btn btn-success save"><i class="glyphicon glyphicon-ok"></i> Save</button>
	</div>
</div>
</div>



<script type="text/javascript">
$(".canc").click(function(){
	window.location = "{{ URL('level') }}";
});
$('.save').click(function(){
	var data = $("#frm_editrole").serialize();

	var url = "{{ URL('level/store') }}";
	$.ajax({
		url : url,
		type : 'POST',
		data : data,
		success:function(res){

			if(res > 0){
				window.location = "{{ URL('level') }}";
			}
		}
	});
});


</script>
@endsection
