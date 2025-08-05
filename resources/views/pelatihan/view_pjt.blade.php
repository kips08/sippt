@extends('layouts/app')
@section('title', $pengajuan->jns_pengujian)
@section('judul_utama', $pengajuan->jns_pengujian)
@section('judul_sub',$pengajuan->ket_jns_pengujian)
@section('isi')

<style>
	table.table-putih {
		border: 1px solid white;
	}

	table.table-putih>thead>tr>th {
		border: 1px solid white;
	}

	table.table-putih>tbody>tr>td {
		border: 1px solid white;
		padding: 8px;
	}

	table.table-putih-parent {
		border: 1px solid white;
	}

	table.table-putih-parent>thead>tr>th {
		border: 1px solid white;
		/* padding: 5px; */
	}

	table.table-putih-parent>tbody>tr>th {
		border: 1px solid white;
		/* padding: 5px; */
	}

	table.table-putih-parent>tbody>tr>td {
		border: 1px solid white;
		/* padding: 5px; */
	}

	label[required]:after {
		content: " *";
		color: red;
	}
</style>

<?php
$jml_sample  	= !empty($pengajuan->qty_pengujian) ? (int)$pengajuan->qty_pengujian : 0;
$rupiah 		= 'Rp ' . number_format($total_bayar, 0, ',', '.');
?>

<div class="modal fade" role="dialog" id="modalana">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Tambah Team Pengajar</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
			</div>
			<div class="modal-body">
				<div class="form-group row">
					<label class="control-label col-sm-12" required>Pengajar</label>
					<div class="col-sm-12">
						<select name="id_analis" id="id_analis" class="form-control cx__pengajar-id" style="width: 100%;">
							<option selected value="0" disabled>-- Pilih --</option>
							<option value="f184a4905563118908e739e3cc003466">+ Tambah Baru (External)</option>
							@if(!empty($analis))
							@foreach($analis as $analis)
							<option value="{{$analis->id}}"> {{$analis->id}} - {{$analis->name}}</option>
							@endforeach
							@endif
						</select>
					</div>
				</div>
				<!-- Group 1 -->
				<div class="cx__pengajar-group1">
					<div class="form-group row">
						<label class="control-label col-sm-12" required>Surat Tugas</label>
						<div class="col-sm-12">
							<input type="file" name="file_surat_tugas" id="file_surat_tugas" class="form-control" accept=".pdf, .png, .jpg, .jpeg"/>
						</div>
					</div>
					<div class="form-group row">
						<label class="control-label col-sm-12" required>Status Team Pengajar</label>
						<div class="col-sm-12">
							<input type="text" name="tipe" id="cx__pengajar-group1-tipe" class="form-control" maxlength="100" />
						</div>
					</div>
				</div>
				<!-- Group 2 -->
				<div class="cx__pengajar-group2" style="display: none;">
					<div class="form-group row">
						<label class="control-label col-sm-12" required>Nama Lengkap</label>
						<div class="col-sm-12">
							<input type="text" name="cx__pengajar[nama_lengkap]" id="cx__pengajar-nama_lengkap" class="form-control" maxlength="255" />
						</div>
					</div>
					<div class="form-group row">
						<label class="control-label col-sm-12">NIP</label>
						<div class="col-sm-12">
							<input type="text" name="cx__pengajar[nip]" id="cx__pengajar-nip" class="form-control" maxlength="20" />
						</div>
					</div>
					<div class="form-group row">
						<label class="control-label col-sm-12">NPWP</label>
						<div class="col-sm-12">
							<input type="text" name="cx__pengajar[npwp]" id="cx__pengajar-npwp" class="form-control" maxlength="20" />
						</div>
					</div>
					<div class="form-group row">
						<label class="control-label col-sm-12">No. Telepon</label>
						<div class="col-sm-12">
							<input type="text" name="cx__pengajar[no_telp]" id="cx__pengajar-no_telp" class="form-control" maxlength="20" />
						</div>
					</div>
					<div class="form-group row">
						<label class="control-label col-sm-12">Email</label>
						<div class="col-sm-12">
							<input type="text" name="cx__pengajar[email]" id="cx__pengajar-email" class="form-control" maxlength="150" />
						</div>
					</div>
					<div class="form-group row">
						<label class="control-label col-sm-12" required>Status Team Pengajar</label>
						<div class="col-sm-12">
							<input type="text" name="cx__pengajar[tipe]" id="cx__pengajar-tipe" class="form-control" maxlength="100" />
						</div>
					</div>
					<div class="form-group row">
						<label class="control-label col-sm-12">Dokumen CV</label>
						<div class="col-sm-12">
							<input type="file" name="cx__pengajar[file_cv]" id="cx__pengajar-file_cv" class="form-control" accept=".pdf, .png, .jpg, .jpeg"/>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<input type="hidden" name="id_prm" id="id_prm">
				<button type="button" class="btn btn-danger cx__pengajar-btn_cancel" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-warning tbh_analis cx__pengajar-btn_save" id="tbh_analis">Tambah Team Pengajar</button>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" role="dialog" id="modalppc">
	<div class="modal-dialog" style="width:370px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Tentukan Jumlah PPC</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span></button>

			</div>

			<div class="modal-body">
				<label>Jumlah PPC</label>
				<input type="number" name="qty_ppc" id="qty_ppc" class="form-control">

			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-warning tbh_ppc" id="tbh_ppc">Update</button>
			</div>
		</div>
		<!-- /.modal-content -->
	</div>
</div>

<div class="modal fade" role="dialog" id="confirm_rej">
	<div class="modal-dialog" style="width:370px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Konfirmasi</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span></button>

			</div>

			<div class="modal-body">
				<h4 class="text-center text_warning">Apakah anda yakin untuk <br><strong> membatalkan</strong> pengajuan ini ?</h4>
				<label>Note:</label>
				<textarea name="notes" id="notes" class="form-control" style="width:94%;" rows="5"></textarea>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-warning yes_rej" id="yes_rej">Reject</button>
			</div>
		</div>
		<!-- /.modal-content -->
	</div>
	<!-- /.modal-dialog -->
</div>
<div class="modal fade" role="dialog" id="sample_lhu">
	<div class="modal-dialog" style="width:370px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Generate Kode LHU</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span></button>
			</div>

			<div class="modal-body">
				{{-- <h3><label id="no_lhu">XXXXXX</label></h3> --}}
				<h5><label id="no_lhu">Proses Generate Kode LHU</label></h5>
				<input type="hidden" name="no_lhu2" id="no_sample2" style="width:84%;" value="">
			</div>
		</div>
		<!-- /.modal-content -->
	</div>
	<!-- /.modal-dialog -->
</div>

<div class="modal fade" role="dialog" id="sample_kode">
	<div class="modal-dialog" style="width:370px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Generate Kode Sample</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span></button>

			</div>

			<div class="modal-body">
				<h4 class="text-center text_warning">Generate Kode dengan nomor di bawah? (Mohon Di cek Jumlah Fisik Sample Yang di terima !</h4>
				<h4><label id="no_sample">XXXXXX</label></h4>
				<input type="hidden" name="no_sample2" id="no_sample2" style="width:84%;" value="">
			</div>

			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-warning update_sample" id="update_sample">Process</button>
			</div>
		</div>
		<!-- /.modal-content -->
	</div>
	<!-- /.modal-dialog -->
</div>

<div class="modal fade" role="dialog" id="confirm_appr">
	<div class="modal-dialog" style="width:370px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Konfirmasi</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span></button>

			</div>

			<div class="modal-body">
				<h5 class="text-center text_warning">Apakah anda yakin untuk <br><strong> memproses</strong> pengajuan ini ?</h5>
				<!-- <form role="form" id="form_approve" autocomplete="off"> -->

				<!-- text input -->
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label>Note:</label>
							<textarea name="note" id="note" class="form-control" style="width:94%;" rows="3">Approve oleh {{Auth::user()->name}}</textarea>
						</div>
					</div>
				</div>


				<div class="row">
					<label></label><span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 next_approver_error"></span>
				</div>
				<div class="row">
					<div class="form-control-label">
						<?php
						$hidden = '';
						$checked = '';
						if ($next_approver->count() > 1) {
							foreach ($next_approver as $key => $n) {
								$val = '' .
									$val = $n->id . 'Þ' . $n->id_jns_uji . 'Þ' . $n->urutan . 'Þ' . $n->role_id . 'Þ' . $n->id_satker;
								echo '<input type="checkbox" name="approver[]" value="' . $val . '"' . 'id="appr' . $n->id_approval . '" ><label for="appr' . $n->id_approval . '">' . $n->name . '</label><br>';
							}
						} elseif ($next_approver->count() == 1) {
							foreach ($next_approver as $key => $n) {
								$val = '' .
									$val = $n->id . 'Þ' . $n->id_jns_uji . 'Þ' . $n->urutan . 'Þ' . $n->role_id . 'Þ' . $n->id_satker;
								echo '<input type="checkbox" name="approver[]" value="' . $val . '"' . 'id="appr' . $n->id_approval . '" checked disabled><label for="appr' . $n->id_approval . '">' . $n->name . '</label><br>';
							}
						}

						?>
					</div>
				</div>
				<!-- </form>		 -->

			</div>
			<div id="output"></div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-success yes_app" id="yes_app">Approve</button>
			</div>
		</div>
		<!-- /.modal-content -->
	</div>
	<!-- /.modal-dialog -->
</div>
<?php
$rekomend = !empty($pengajuan->rekomendasi) ? $pengajuan->rekomendasi : "";
$id_pengajuan = !empty($pengajuan->id_pengajuan) ? (int)$pengajuan->id_pengajuan : 0;
$qty_ppc = !empty($pengajuan->qty_ppc) ? (int)$pengajuan->qty_ppc : 0;
$nama_kontak_pengusul = !empty($pengajuan->nama_kontak_pengusul) ? $pengajuan->nama_kontak_pengusul : '-';
$alamat_kontak_pengusul = !empty($pengajuan->alamat_kontak_pengusul) ? $pengajuan->alamat_kontak_pengusul : '-';
$hp_pengusul = !empty($pengajuan->hp_pengusul) ? $pengajuan->hp_pengusul : '-';
$email_pengusul = !empty($pengajuan->email_pengusul) ? $pengajuan->email_pengusul : '-';
$company_pengusul = !empty($pengajuan->company_pengusul) ? $pengajuan->company_pengusul : '-';
$alamat_company_pengusul = !empty($pengajuan->alamat_company_pengusul) ? $pengajuan->alamat_company_pengusul : '-';
$phone_company_pengusul = !empty($pengajuan->phone_company_pengusul) ? $pengajuan->phone_company_pengusul : '-';
$tgl_pengujian = !empty($pengajuan->created_at) ? date('d-m-Y', strtotime($pengajuan->created_at)) : '-';
$no_berita_acara = !empty($pengajuan->no_berita_acara) ? $pengajuan->no_berita_acara : '';
$jns_pengujian = !empty($pengajuan->jns_pengujian) ? $pengajuan->jns_pengujian : '-';
$sample_pengujian = !empty($pengajuan->sample_pengujian) ? $pengajuan->sample_pengujian : '-';
$qty_pengujian = !empty($pengajuan->qty_pengujian) ? $pengajuan->qty_pengujian : '-';
$ket_pengujian = !empty($pengajuan->ket_pengujian) ? $pengajuan->ket_pengujian : '-';
$uraian_pengujian = !empty($pengajuan->uraian_pengujian) ? $pengajuan->uraian_pengujian : '-';
$company_biaya = !empty($pengajuan->company_biaya) ? $pengajuan->company_biaya : '-';
$alamat_company_biaya = !empty($pengajuan->alamat_company_biaya) ? $pengajuan->alamat_company_biaya : '-';
$company_laporan = !empty($pengajuan->company_laporan) ? $pengajuan->company_laporan : '-';
$alamat_company_laporan = !empty($pengajuan->alamat_company_laporan) ? $pengajuan->alamat_company_laporan : '-';
$pernyataan_perubahan = !empty($pengajuan->pernyataan_perubahan) && (int)

$jmlhari = !empty($pengajuan->jml_hari) ? $pengajuan->jml_hari : 0;
$bsert = !empty($pengajuan->bsert) ? $pengajuan->bsert : 0;

$sisa_sample = !empty($pengajuan->sisa_sample) && (int)$pengajuan->sisa_sample > 1 ? 'Tidak Diambil' : 'Diambil';
$next_urutan = !empty($pengajuan->next_urutan) ? (int)$pengajuan->next_urutan : 0;
$next_role = !empty($pengajuan->next_role) ? (int)$pengajuan->next_role : 0;
$id_jenis_pengujian = !empty($pengajuan->id_jenis_pengujian) ? (int)$pengajuan->id_jenis_pengujian : 0;
$status = !empty($pengajuan->status) ? (int)$pengajuan->status : 0;
$id_satker = !empty($pengajuan->id_satker) ? (int)$pengajuan->id_satker : 0;
$jml_approver = !empty($pengajuan->jml_approver) ? (int)$pengajuan->jml_approver : 0;

$akses = Session::get('_AKSES');
$lunas = !empty($pengajuan->lunas) ? (int)$pengajuan->lunas : 0;
$file_billing = !empty($pengajuan->file_billing) ? (int)$pengajuan->file_billing : 0;
$file_lhu = !empty($pengajuan->file_lhu) ? (int) $pengajuan->file_lhu : 0;
$file_lhu2 = !empty($pengajuan->file_lhu) ? $pengajuan->file_lhu : 0;
$updated_at = date("d-M-y H:i", strtotime($pengajuan->updated_at));
$role_urutan = DB::table('tbl_approval')->select('urutan')->where('id_jns_uji', $id_jenis_pengujian)->where('role_id', Session::get('_ROLEID'))->where('id_satker', $id_satker)->whereNull('deleted_at')->where('urutan', $next_urutan)->first();
$inbox		= DB::table('tbl_inbox')->where('id_pengajuan', $id_pengajuan)->where('role', Session::get('_ROLEID'))->where('urutan', $next_urutan)->first();
$next = DB::table('tbl_approval')->select(DB::raw('min(urutan) as urutan'))->where([['deleted_at', null], ['id_jns_uji', $id_jenis_pengujian], ['urutan', '>', $next_urutan]])->where('id_satker', $id_satker)->orderBy('urutan', 'ASC')->first();
$jml_next = !empty($next->urutan) ? $next->urutan : 0;



$type = !empty($pengajuan->type) ? $pengajuan->type : '';
$type_bayar = !empty($pengajuan->type_bayar) ? $pengajuan->type_bayar : '';

$kode_satker	   = DB::table('tbl_satuankerja')->where('id_satker',  $id_satker)->first();
$kode_uji		   = DB::table('tbl_jns_uji')->where('id_pengujian',  $id_jenis_pengujian)->first();

$kode_type		   = DB::table('tbl_jenis_pelanggan')->where('id_jp',  $type)->first();

$kode_bayar		   = DB::table('tbl_type_bayar')->where('id_jp',  $type_bayar)->first();
$kode_ba		= DB::table('tbl_uji_kalibrasi')->where('id_satker',  $id_satker)->whereNotNull('no_berita_acara')->latest()->first();
$kode_sample	= DB::table('tbl_uji_sample')->where('sample_satker',  $id_satker)->whereNotNull('kode_sample')->latest('id_sample')->first();
$kode_lhu		= DB::table('tbl_uji_sample')->where('sample_satker',  $id_satker)->whereNotNull('kode_lhu')->latest()->first();

$kode_satker = $kode_satker->kode_satker;
$kode_uji = !empty($kode_uji->kode_uji) ? $kode_uji->kode_uji : 0;
$kode_type = !empty($kode_type->kode_jp) ? $kode_type->kode_jp : 0;
$kode_bayar = !empty($kode_bayar->kode_bayar) ? $kode_bayar->kode_bayar : 0;
$kode_ba =  !empty($kode_ba->no_berita_acara) ? $kode_ba->no_berita_acara : 0;;
$kode_samp =  !empty($kode_sample->kode_sample) ? $kode_sample->kode_sample : 0;
$kode_lhu = !empty($kode_lhu->kode_lhu) ? $kode_lhu->kode_lhu : 0;
$isi_survey = !empty($pengajuan->survey) ? $pengajuan->survey : 0;

//echo $kode_sample->kode_sample; $oto->sample
//$oto->lhu = 1;
$lhuu = !empty($oto->lhu) ? $oto->lhu  : 0;
$samplee = !empty($oto->sample) ? $oto->sample   : 0;
if ($status <> 4) {
	$jmlinbox		= DB::table('tbl_inbox')->where('id_pengajuan', $id_pengajuan)->where('status', 1);
	$cekurutan		= DB::table('tbl_inbox')->where('id_pengajuan', $id_pengajuan)->where('status', 1)->first();
	if ($cekurutan->urutan <> $next_urutan) {
		DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update(array('next_urutan' => $cekurutan->urutan));
	}
}

?>
<div class='alert alert-info alert-dismissable' id="success-alert" style="display: none;">
	<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
	<div id="id_text"><b>Welcome</b></div>
</div>
<div class="row">
	<div class="col-lg-8">
		<div class="card">
			<div class="card-body">

				<table class="table table-bordered table-reponsive table-putih-parent">
					<form name="frm_cat" id="frm_cat" method="post" class="form-horizontal" enctype="multipart/form-data" accept-charset="utf-8" autocomplete="off">


						<tr class="header_kolom">

							<th style="vertical-align: middle; text-align:center"> RINGKASAN ORDER </th>
							{{-- <td>

		   </td> --}}

						</tr>
						<tr>

							<td>
								<table class="table table-responsive table-putih">
									<tr style="vertical-align:middle;">
										<td width="25%" align="right" class="form-control-label"><label>Nomor Order</label> </td>
										<td width="2%" class="form-control-label"><label> :</label></td>
										<td class="form-control-label">
											<label style="color:#3A3838; font-weight:500;"><?php echo $no_berita_acara; ?></label>
										</td>

									</tr>

									<tr style="vertical-align:middle;">
										<td width="25%" align="right" class="form-control-label"><label>Tipe Order</label> </td>
										<td width="2%" class="form-control-label"><label> :</label></td>
										<td class="form-control-label">
											<label style="color:#3A3838; font-weight:500;">{{ $pengajuan->type_bayar }}</label>
										</td>
									</tr>

									{{-- </table>
			</td>
		</tr>
		<tr>
			<td>
			<table class="table table-responsive"> --}}

									<tr style="vertical-align:middle; display: none;">
										<td width="25%" align="right" class="form-control-label"><label>Nama Kontak (*)</label> </td>
										<td width="2%" class="form-control-label"><label> :</label></td>
										<td class="form-control-label">
											<label style="color:#3A3838; font-weight:500;"><?php echo $nama_kontak_pengusul; ?></label>
										</td>

									</tr>

									<tr style="vertical-align:middle; display: none;">
										<td width="25%" align="right" class="form-control-label"><label>Alamat Kontak (*)</label> </td>
										<td width="2%" class="form-control-label"><label> :</label></td>
										<td class="form-control-label">
											<label style="color:#3A3838; font-weight:500;"><?php echo $alamat_kontak_pengusul; ?></label>
										</td>
									</tr>

									<tr style="vertical-align:middle; display: none;">
										<td width="25%" align="right" class="form-control-label"><label>No Telepon / HP (*)</label> </td>
										<td width="2%" class="form-control-label"><label> :</label></td>
										<td class="form-control-label">
											<label style="color:#3A3838; font-weight:500;"><?php echo $hp_pengusul; ?></label>
										</td>
									</tr>

									<tr style="vertical-align:middle; display: none;">
										<td width="25%" align="right" class="form-control-label"><label>Email (*)</label> </td>
										<td width="2%" class="form-control-label"><label> :</label></td>
										<td class="form-control-label">
											<label style="color:#3A3838; font-weight:500;"><?php echo $email_pengusul; ?></label>
										</td>
									</tr>



									@if($type == 'perusahaan')
									<tr style="vertical-align:middle;">
										<td width="25%" align="right" class="form-control-label"><label>Nama Perusahaan</label> </td>
										<td width="2%" class="form-control-label"><label> :</label></td>
										<td class="form-control-label">
											<label style="color:#3A3838; font-weight:500;"><?php echo $company_pengusul; ?></label>
										</td>
									</tr>

									<tr style="vertical-align:middle;">
										<td width="25%" align="right" class="form-control-label"><label>Alamat Perusahaan</label> </td>
										<td width="2%" class="form-control-label"><label> :</label></td>
										<td class="form-control-label">
											<label style="color:#3A3838; font-weight:500;"><?php echo $alamat_company_pengusul; ?></label>
										</td>
									</tr>

									<tr style="vertical-align:middle;">
										<td width="25%" align="right" class="form-control-label"><label>No Telepon</label> </td>
										<td width="2%" class="form-control-label"><label> :</label></td>
										<td class="form-control-label">
											<label style="color:#3A3838; font-weight:500;"><?php echo $phone_company_pengusul; ?></label>
										</td>
									</tr>
									@endif


									<tr style="vertical-align:middle;">
										<td width="25%" align="right" class="form-control-label"><label>Tanggal Order</label> </td>
										<td width="2%" class="form-control-label"><label> :</label></td>
										<td class="form-control-label">
											<label style="color:#3A3838; font-weight:500;"><?php echo $tgl_pengujian; ?></label>
										</td>

									</tr>

									<tr style="vertical-align:middle;">
										<td width="25%" align="right" class="form-control-label"><label>Jenis Pengajuan</label> </td>
										<td width="2%" class="form-control-label"><label> :</label></td>
										<td class="form-control-label">
											<label style="color:#3A3838; font-weight:500;"><?php echo $jns_pengujian; ?> /<?php echo $pengajuan->ket_jns_pengujian; ?></label>
										</td>
									</tr>

									<tr style="vertical-align:middle;">
										<td width="25%" align="right" class="form-control-label"><label>Jenis Pelanggan</label> </td>
										<td width="2%" class="form-control-label"><label> :</label></td>
										<td class="form-control-label">
											<label style="color:#3A3838; font-weight:500;"><?php echo $pengajuan->nama_jp; ?></label>
										</td>
									</tr>

									@if ($pengajuan->is_perusahaan == 1)
									<tr class="header_kolom">
										<th colspan="3" style="vertical-align: middle; text-align:center; border: 0;">DAFTAR PESERTA</th>
									</tr>
									<tr>
										<td colspan="3" style="width: 100%;">
											<div class="table-responsive">
												<table class="table table-bordered table-striped" style="width: 100%;">
													<thead>
														<tr>
															<th style="width: 60px;">No</th>
															<th>Nama Lengkap</th>
														</tr>
													</thead>
													<tbody>
														<?php $daftarPeserta_no = 1 ?>
														<?php if (isset($daftar_peserta_exist) && count($daftar_peserta_exist) > 0) : ?>
															<?php foreach ($daftar_peserta_exist as $index => $item) : ?>
																<tr>
																	<td><?= $daftarPeserta_no++ ?></td>
																	<td><?= $item->nama_lengkap ?></td>
																</tr>
															<?php endforeach ?>
														<?php else : ?>
															<tr>
																<td colspan="2">Tidak ditemukan data</td>
															</tr>
														<?php endif ?>
													</tbody>
												</table>
											</div>
										</td>
									</tr>
									@endif

									<tr style="vertical-align:middle;">
										<td colspan="3" align="right" class="form-control-label">
											<table id="example88" class="table table-bordered table-striped">
												<thead>
													@if ($pengajuan->is_perusahaan == 1)
													<tr>
														<th colspan="6">
															Jumlah Peserta : {{ count($daftar_peserta_exist) }} Orang
														</th>
													</tr>
													@endif
													<tr>
														<th style="text-align:center; width:50px;">No.</th>
														<th style="text-align:center; width:auto;">Jenis Pelatihan</th>
														<th style="text-align:center; width:auto;">Nama Pelatihan </th>
														<th style="text-align:center; width:150px;">Tarif</th>
														<!-- <th style="text-align:center; width:150px;">
															Sub Total
															@if ($pengajuan->is_perusahaan == 1)
															<br><small>(Tarif x Jumlah Peserta)</small>
															@endif
														</th> -->
													</tr>
												</thead>
												<tbody>
													<?php
													$i = 1;
													$total = 0;
													$totalAmount = 0;

													if (!empty($parameter_uji)) {
														foreach ($parameter_uji as $n) {
															$tarif = $n->tarif_kriteria_uji;
															// $subtotal = $tarif * ($pengajuan->is_perusahaan == 1 ? count($daftar_peserta_exist) : 1);
															$subtotal = $tarif ;
															$total = $total + $subtotal;
															$totalAmount = $totalAmount + $subtotal;
															// $diskon = (isset($n->diskon_all)) ? $n->diskon_all : 0;
															$diskon = 0;

															echo '<tr>';
															echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
															echo '<td style="vertical-align: middle;">' . $n->ket_sample . '</td>';
															echo '<td style="vertical-align: middle;">' . $n->kriteria_uji . '</td>';
															echo '<td style="vertical-align: middle;">Rp ' . number_format($tarif, 0, ',', '.') . '</td>';
															// echo '<td style="vertical-align: middle;">Rp ' . number_format($subtotal, 0, ',', '.') . '</td>';
															echo '</tr>';
														}
													}

													$total = $total - ($diskon / 100 * $total);
													$rupiah = 'Rp ' . number_format($total, 0, ',', '.');
													?>
													<tr style="display:none">
														<td colspan="4"><b>DISKON</b></td>
														<td>
															{{$diskon}} %
														</td>
													</tr>
													<tr style="display:none;">
														<td colspan="4"><b>1. BIAYA PELATIHAN</b></td>
														<td>{{$rupiah}}</td>
													</tr>
												</tbody>
											</table>

											{{-- original hide --}}
											<div class="row" style="display: none;">
												<div class="col-md-4">
													<table id="example88" class="table table-bordered">
														<tr>
															<td class="table-success">1.BIAYA PELATIHAN:</td>
														</tr>
													</table>
												</div>
												<div class="col-md-8">
													<input type="text" id="total" name="total" disabled class="form-control" value="{{$rupiah}}">
												</div>
											</div>

											<div class="row" style="display:none;">
												<div class="col-lg-12">
													<table id="example88" class="table table-bordered">
														<tr>
															<td><b>2. BIAYA SERTIFIKAT</b></td>
															<td style="text-align: right;"><?php echo 'Rp ' . number_format($bsert, 0, ',', '.'); ?></td>
														</tr>
													</table>
												</div>
											</div>

											<div class="row">
												<div class="col-lg-12">
													<table id="example88" class="table table-bordered">
														<tr>
															<td><b>TOTAL BIAYA</b></td>
															<td style="text-align: right;">
																<?php
																$totalall =  $total + $bsert;
																echo 'Rp ' . number_format($total, 0, ',', '.');
																?>
															</td>
														</tr>
													</table>
												</div>
											</div>


										</td>
									</tr>

									<tr style="background-color:#ddd!important">
										<td colspan="3" align="left" class="form-control-label">
											Team Pengajar/Instruktur
										</td>
									</tr>
									<tr style="vertical-align:middle;">
										<td colspan="3" align="right" class="form-control-label">
											@if($oto->analis == 1)
											<p class="card-text">
											<div class="table-responsive">
												<table id="example88" class="table table-bordered table-striped m-0">
													<thead>
														<tr>
															<th style="text-align:center; width:4%">No.</th>
															<th style="text-align:center; width:10%">Jenis Pelatihan</th>
															<th style="text-align:center; width:15%">Nama Pelatihan</th>
															<th style="text-align:center; width:10%">Team Pengajar</th>
														</tr>
													</thead>
													<tbody>
														<?php
														$i = 1;
														if (!empty($parameter_uji)) {
															foreach ($parameter_uji as $h) {
																$info2 = $h->id;
																if ($h->st == 2 || $h->st == 4) {
																	$stat = "Approve";
																} else if ($h->st == 3 || $h->st == 5) {
																	$stat = "Reject";
																} else {
																	$stat = "Sedang Proses";
																}
																echo '<tr>';
																echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
																echo '<td style="vertical-align: middle;">' . $h->nama_bahan . '</td>';
																echo '<td style="vertical-align: middle;">' . $h->kriteria_uji . '</td>';
																if ($pengajuan->next_urutan > 9) {
																	echo '<td style="vertical-align: middle;"><button type="button" id="' . $info2 . '" class="btn btn-success btn_analis"><i class="fa fa-check"></i> Pilih Team Pengajar</button></td>';
																} else {
																	echo '<td style="vertical-align: middle;"><button type="button" id="' . $info2 . '" class="btn btn-success" disabled><i class="fa fa-check"></i> Pilih Team Pengajar</button></td>';
																};
																echo '</tr>';
															}
														}
														?>
													</tbody>
												</table>
											</div>
											</p>

											<p class="card-text">
											<div class="table-responsive">
												<table id="example88" class="table table-bordered">
													<thead>
														<tr>
															<th style="text-align:center; width:2%">No.</th>
															<th style="text-align:center; width:10%">Nama Pelatihan</th>
															<th style="text-align:center; width:15%">Nama Pengajar</th>
															<th style="text-align:center; width:2%">Action</th>
														</tr>
													</thead>
													<tbody>
														<?php
														$i = 0;
														if (!empty($pic_ppc)) {
															// Set rowspan group no
															$paramGrop = null;
															$paramGrop2 = null;
															$rowspanGroup = array();
															$rowspanGroupNo = 0;

															foreach ($pic_ppc as $index => $item) {
																$rowspanGroupNo = ($item->id_param != $paramGrop2) ? 1 : $rowspanGroupNo + 1;
																$rowspanGroup[$item->id_param] = $rowspanGroupNo;
																$paramGrop2 = $item->id_param;
															};
															// END ## Set rowspan group no

															foreach ($pic_ppc as $h) {
																$info1 = $h->id_tr;
																$suratTugas = '';
																$tipe = (!is_null($h->tipe)) ? '<button class="btn btn-light btn-sm" style="opacity: 1;" disabled>' . $h->tipe . '</button>' : '';
																$i = ($h->id_param != $paramGrop) ? $i + 1 : $i;
																$kriteriaUji = ($h->id_param != $paramGrop) ? $h->kriteria_uji : '';
																$kriteriaNo = ($h->id_param != $paramGrop) ? $i : '';
																$deleteButton = '<button type="button" id="' . $info1 . '" class="btn btn-danger btn-block btn_delete_param"><i class="fa fa-trash"></i> Delete</button>';

																if (is_null($h->external_user_id)) {
																	// Internal
																	if (!is_null($h->file_surat_tugas)) {
																		$suratTugas_path = URL::to('/') . '/surat_tugas/' . $h->file_surat_tugas;
																		$suratTugas = '<a href="' . $suratTugas_path . '" target="_blank" class="btn btn-default btn-sm mr-1"><i class="fa fa-download"></i> Surat Tugas</a>';
																	};
																	echo '<tr>';
																	if ($h->id_param != $paramGrop) {
																		echo '<td align="center" style="vertical-align: top;" rowspan="' . $rowspanGroup[$h->id_param] . '">' . $kriteriaNo . '.</td>';
																		echo '<td style="vertical-align: top;" rowspan="' . $rowspanGroup[$h->id_param] . '">' . $kriteriaUji . '</td>';
																	};
																	echo '<td style="vertical-align: top;">' . $h->name . '<div class="mb-1"></div>' . $suratTugas . $tipe . '</td>';
																	echo '<td style="vertical-align: top;">' . $deleteButton . '</td>';
																	echo '</tr>';
																} else {
																	// External
																	if (!is_null($h->external_file_cv)) {
																		$fileCv_path = URL::to('/') . '/pengajar/' . $h->external_file_cv;
																		$fileCv = '<a href="' . $fileCv_path . '" target="_blank" class="btn btn-default btn-sm mr-1"><i class="fa fa-download"></i> Curriculum Vitae</a>';
																	};
																	$viewButton = '<span class="badge badge-warning ml-2"><a class="text-white" data-toggle="collapse" href="#cx__pengajar-detail-' . $info1 . '" title="Lihat Rincian">External</a></span>';
																	$viewContent = '
																		<div class="collapse" id="cx__pengajar-detail-' . $info1 . '">
																			<div class="card card-body mt-2 p-2" style="font-size: 10pt;">
																				Nama Lengkap : ' . $h->external_nama_lengkap . ' <br>
																				NIP : ' . $h->external_nip . ' <br>
																				NPWP : ' . $h->external_npwp . ' <br>
																				No. Telp : ' . $h->external_no_telp . ' <br>
																				Email : ' . $h->external_email . '
																			</div>
																		</div>
																	';
																	echo '<tr>';
																	if ($h->id_param != $paramGrop) {
																		echo '<td align="center" style="vertical-align: top;" rowspan="' . $rowspanGroup[$h->id_param] . '">' . $kriteriaNo . '.</td>';
																		echo '<td style="vertical-align: top;" rowspan="' . $rowspanGroup[$h->id_param] . '">' . $kriteriaUji . '</td>';
																	};
																	echo '<td style="vertical-align: top;">' . $h->external_nama_lengkap . $viewButton . '<div class="mb-1"></div>' . $fileCv . $tipe . $viewContent . '</td>';
																	echo '<td style="vertical-align: top;">' . $deleteButton . '</td>';
																	echo '</tr>';
																};
																$paramGrop = $h->id_param;
															};
														};
														?>
													</tbody>
												</table>
											</div>
											</p>
											@else
											<p class="card-text">
											<div class="table-responsive">
												<table id="example88" class="table table-bordered">
													<thead>
														<tr>
															<th style="text-align:center; width:2%">No.</th>
															<th style="text-align:center; width:10%">Nama Pelatihan</th>
															<th style="text-align:center; width:15%">Nama Pengajar</th>
														</tr>
													</thead>
													<tbody>
														<?php
														$i = 0;
														if (!empty($pic_ppc)) {
															// Set rowspan group no
															$paramGrop = null;
															$paramGrop2 = null;
															$rowspanGroup = array();
															$rowspanGroupNo = 0;

															foreach ($pic_ppc as $index => $item) {
																$rowspanGroupNo = ($item->id_param != $paramGrop2) ? 1 : $rowspanGroupNo + 1;
																$rowspanGroup[$item->id_param] = $rowspanGroupNo;
																$paramGrop2 = $item->id_param;
															};
															// END ## Set rowspan group no

															foreach ($pic_ppc as $h) {
																$info1 = $h->id_tr;
																$suratTugas = '';
																$tipe = (!is_null($h->tipe)) ? '<button class="btn btn-light btn-sm" style="opacity: 1;" disabled>' . $h->tipe . '</button>' : '';
																$i = ($h->id_param != $paramGrop) ? $i + 1 : $i;
																$kriteriaUji = ($h->id_param != $paramGrop) ? $h->kriteria_uji : '';
																$kriteriaNo = ($h->id_param != $paramGrop) ? $i : '';

																if (is_null($h->external_user_id)) {
																	// Internal
																	if (!is_null($h->file_surat_tugas)) {
																		$suratTugas_path = URL::to('/') . '/surat_tugas/' . $h->file_surat_tugas;
																		$suratTugas = '<a href="' . $suratTugas_path . '" target="_blank" class="btn btn-default btn-sm mr-1"><i class="fa fa-download"></i> Surat Tugas</a>';
																	};
																	echo '<tr>';
																	if ($h->id_param != $paramGrop) {
																		echo '<td align="center" style="vertical-align: top;" rowspan="' . $rowspanGroup[$h->id_param] . '">' . $kriteriaNo . '.</td>';
																		echo '<td style="vertical-align: top;" rowspan="' . $rowspanGroup[$h->id_param] . '">' . $kriteriaUji . '</td>';
																	};
																	echo '<td style="vertical-align: top;">' . $h->name . '<div class="mb-1"></div>' . $suratTugas . $tipe . '</td>';
																	echo '</tr>';
																} else {
																	// External
																	if (!is_null($h->external_file_cv)) {
																		$fileCv_path = URL::to('/') . '/pengajar/' . $h->external_file_cv;
																		$fileCv = '<a href="' . $fileCv_path . '" target="_blank" class="btn btn-default btn-sm mr-1"><i class="fa fa-download"></i> Curriculum Vitae</a>';
																	};
																	$viewButton = '<span class="badge badge-warning ml-2"><a class="text-white" data-toggle="collapse" href="#cx__pengajar-detail-' . $info1 . '" title="Lihat Rincian">External</a></span>';
																	$viewContent = '
																		<div class="collapse" id="cx__pengajar-detail-' . $info1 . '">
																			<div class="card card-body mt-2 p-2" style="font-size: 10pt;">
																				Nama Lengkap : ' . $h->external_nama_lengkap . ' <br>
																				NIP : ' . $h->external_nip . ' <br>
																				NPWP : ' . $h->external_npwp . ' <br>
																				No. Telp : ' . $h->external_no_telp . ' <br>
																				Email : ' . $h->external_email . '
																			</div>
																		</div>
																	';
																	echo '<tr>';
																	if ($h->id_param != $paramGrop) {
																		echo '<td align="center" style="vertical-align: top;" rowspan="' . $rowspanGroup[$h->id_param] . '">' . $kriteriaNo . '.</td>';
																		echo '<td style="vertical-align: top;" rowspan="' . $rowspanGroup[$h->id_param] . '">' . $kriteriaUji . '</td>';
																	};
																	echo '<td style="vertical-align: top;">' . $h->external_nama_lengkap . $viewButton . '<div class="mb-1"></div>' . $fileCv . $tipe . $viewContent . '</td>';
																	echo '</tr>';
																};
																$paramGrop = $h->id_param;
															};
														};
														?>
													</tbody>
												</table>
											</div>
											</p>
											@endif
										</td>
									</tr>

									<!-- Dokumen Pelaksanaan -->
									@if($pengajuan->next_urutan >= 13)
									<tr style="background-color:#ddd!important">
										<td colspan="3" align="left" class="form-control-label">
											Dokumen Pelaksanaan
										</td>
									</tr>
									<tr style="vertical-align:middle;">
										<td colspan="3" align="left" class="form-control-label">
											@if($pengajuan->next_urutan == 13)
											<button type="button" class="btn btn-success action-add-dok_pelaksanaan" style="margin-bottom: 3px; width: 200px;"><i class="fa fa-plus"></i> Tambah Dokumen</button>
											@endif

											<table id="example88" class="table table-bordered table-striped">
												<thead>
													<tr>
														<th style="text-align:center; width:4%">No.</th>
														<th style="text-align:center; width:35%">Berkas</th>
														<th style="text-align:center;">Pre Test</th>
														<th style="text-align:center;">Post Test</th>
														<th style="text-align:center; width:10%">Status</th>
														@if($pengajuan->next_urutan == 13)
														<th style="text-align:center; width:13%">Action</th>
														@endif
													</tr>
												</thead>
												<tbody>
													<?php
													if (!empty($dok_pelaksanaan_exist)) {
														$i = 1;
														foreach ($dok_pelaksanaan_exist as $item) {
															$dokPelaksanaan_path = URL::to('/') . '/dok_pelaksanaan/';
															$daftarHadir_link = (!is_null($item->file_daftar_hadir)) ? '<a href="' . $dokPelaksanaan_path . $item->file_daftar_hadir . '" target="_blank"><i class="fa fa-download"></i> Daftar Hadir</a><br/>' : null;
															$evaluasiKegiatan_link = (!is_null($item->file_evaluasi_kegiatan)) ? '<a href="' . $dokPelaksanaan_path . $item->file_evaluasi_kegiatan . '" target="_blank"><i class="fa fa-download"></i> Evaluasi Kegiatan</a><br/>' : null;
															$tandaTerimaSeminar_link = (!is_null($item->file_tanda_terima_seminar)) ? '<a href="' . $dokPelaksanaan_path . $item->file_tanda_terima_seminar . '" target="_blank"><i class="fa fa-download"></i> Tanda Terima Seminar Kit</a><br/>' : null;
															$tandaTerimaSertifikat_link = (!is_null($item->file_tanda_terima_sertifikat)) ? '<a href="' . $dokPelaksanaan_path . $item->file_tanda_terima_sertifikat . '" target="_blank"><i class="fa fa-download"></i> Tanda Terima Sertifikat</a>' : null;

															echo '<tr class="cx__dokumenPelaksanaan-item">';
															echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
															echo '<td style="vertical-align: middle;">
																' . $daftarHadir_link . '
																' . $evaluasiKegiatan_link . '
																' . $tandaTerimaSeminar_link . '
																' . $tandaTerimaSertifikat_link . '
															</td>';
															echo '<td style="vertical-align: middle;">' . $item->pre_test . '</td>';
															echo '<td style="vertical-align: middle;">' . $item->post_test . '</td>';
															echo '<td style="vertical-align: middle;">' . $item->status . '</td>';
															if ($pengajuan->next_urutan == 13) {
																echo '<td style="vertical-align: middle;"><button type="button" id="' . $item->id . '" class="btn btn-danger action-delete-dok_pelaksanaan"><i class="fa fa-trash"></i> Delete</button></td>';
															}
															echo '</tr>';
														}
													}
													?>
												</tbody>
											</table>
										</td>
									</tr>
									@endif
									<!-- END ## Dokumen Pelaksanaan -->

									<!-- Hasil Evaluasi -->
									<tr style="background-color:#ddd!important">
										<td colspan="3" align="left" class="form-control-label">
											Hasil Evaluasi
										</td>
									</tr>
									<tr style="vertical-align:middle;">
										<td width="100%" colspan="3">
											@if (!is_null($hasil_evaluasi_exist->file_hasil_evaluasi))
											<a href="{{URL::to('/')}}/hasil_evaluasi/{{$hasil_evaluasi_exist->file_hasil_evaluasi}}" target="_blank" class="btn btn-default">
												<i class="fa fa-download"></i> Hasil Evaluasi
											</a>
											@endif
											@if (!is_null($hasil_evaluasi_exist->file_draft_sertifikat))
											<a href="{{URL::to('/')}}/hasil_evaluasi/{{$hasil_evaluasi_exist->file_draft_sertifikat}}" target="_blank" class="btn btn-info">
												<i class="fa fa-download"></i> Draft Sertifikat
											</a>
											@endif
											<!-- Download sertifikat by generate -->
											@if ((count($sertifikat_exist) > 0))
											<table class="table table-sm table-bordered table-hover mt-2">
												<thead>
													<tr>
														<th>Sertifikat</th>
														<th>Tipe</th>
														<th width="180">Action</th>
													</tr>
												</thead>
												<tbody>
													<?php foreach ($sertifikat_exist as $index => $item) : ?>
														<tr class="sertifikat-item-<?= $item->id ?>">
															<td>
																Nomor: <?= $item->nomor ?> <br>
																Nama: <?= $item->nama_peserta ?>
															</td>
															<td><?= $item->tipe ?></td>
															<td>
																<a href="{{URL::to('/')}}/templates/_temp_sertifikat_pelatihan/{{$item->file_name}}" target="_blank" class="btn btn-sm btn-pink">
																	Download Sertifikat
																</a>
															</td>
														</tr>
													<?php endforeach ?>
												</tbody>
											</table>
											@endif
											<!-- END ## Download sertifikat by generate -->
											@if (!is_null($hasil_evaluasi_exist->file_sertifikat_lembar2))
											<a href="{{URL::to('/')}}/hasil_evaluasi/{{$hasil_evaluasi_exist->file_sertifikat_lembar2}}" target="_blank" class="btn btn-default">
												<i class="fa fa-download"></i> Sertifikat Lembar Ke-2
											</a>
											@endif
											<div class="mt-1">
												@if (!is_null($hasil_evaluasi_exist->file_final_sertifikat))
												<a href="{{URL::to('/')}}/hasil_evaluasi/{{$hasil_evaluasi_exist->file_final_sertifikat}}" target="_blank" class="btn btn-default">
													<i class="fa fa-download"></i> Sertifikat Final
												</a>
												@endif
												@if (!is_null($hasil_evaluasi_exist->file_draft_laporan_penyelenggaraan))
												<a href="{{URL::to('/')}}/hasil_evaluasi/{{$hasil_evaluasi_exist->file_draft_laporan_penyelenggaraan}}" target="_blank" class="btn btn-info">
													<i class="fa fa-download"></i> Draft Laporan Penyelenggaraan Pelatihan
												</a>
												@endif
											</div>
										</td>
									</tr>
									<!-- END ## Hasil Evaluasi -->

								</table>
							</td>
						</tr>
					</form>
					<tr>
						<td>

							@if(!empty($role_urutan))

							@if ($next_urutan == $role_urutan->urutan && $inbox->status < 3 && $no_berita_acara !='' ) <div class="box-footer" style="height:30px; float:right;">
								<button type="button" class="btn btn-danger btn_rej" style="margin-left:390px;"><i class="glyphicon glyphicon-remove fa fa-times"></i> Reject</button>
								<button type="button" class="btn btn-success btn_appr"><i class="fa fa-check"></i> Approve</button>
			</div>



			@else

			<div class="box-footer" style="height:30px; float:right;">
				<button type="button" class="btn btn-danger btn_rej" style="margin-left:390px;"><i class="glyphicon glyphicon-remove"></i> Reject</button>
				<button type="button" class="btn btn-success btn_appr"><i class="fa fa-check"></i> Approve</button>
			</div>

			@endif
			@endif




			</td>
			</tr>
			</table>

			<form action="/pengajuan/unduhOrderExcel" method="POST" style="display : none;">
				{{ csrf_field() }}
				<input name="id_pengajuan" value="{{@$id_pengajuan}}" />
				<input class="btn btn-primary btn-xs" type="submit" id="tbn_unduh_order">
			</form>

		</div>


	</div>
</div>


<div class="col-lg-3">
	<div class="card">
		<div class="card-header">
			<h5 class="m-0">HISTORY</h5>
		</div>
		<div class="card-body">
			<table class="table table-reponsive">
				<form name="frm_cat" id="frm_cat" method="post" class="form-horizontal" enctype="multipart/form-data" accept-charset="utf-8" autocomplete="off">

					<tr>

						<td style="border:none;">

							<ul class="todo-list ui-sortable">
								<?php
								$status_name = '';
								$date_point = '';
								if ($status == 4) {
									echo '<li style="background:#00a65a !important; font-size:12px; color:#fff;">
							<span class="text">Completed<br/>' . $updated_at . '</span>

							</li>';
								}
								if ($status == 2) {
									echo '<li style="background:#dd4b39 !important; font-size:12px; color:#fff;">
							<span class="text">Rejected<br/>' . $updated_at . '</span>

							</li>';
								}
								foreach ($history as $ph) {
									$date_point = '';
									$notes = '';

									$date_point = date("d-M-y H:i", strtotime($ph->created_at));
									if ($ph->status == 1) {
										$status_name = "Pengajuan";
										echo '<li style="background:#d2d6de; font-size:12px; color:#0A2D93;">';
									}
									if ($ph->status == 2) {
										echo '<li style="background:#d2d6de; font-size:12px; color:#dd4b39;">';
										$status_name = "Rejected by " . $ph->name." - $ph->nama_level";
										$notes = !empty($ph->notes) ? $ph->notes : '-';
										$notes = '<br/>Note : ' . $notes;
									}
									if ($ph->status == 3) {
										echo '<li style="background:#d2d6de; font-size:12px;">';
										$status_name = "Approved by " . $ph->name." - $ph->nama_level";
										$notes = !empty($ph->notes) ? $ph->notes : '-';
										$notes = '<br/>Note : ' . $notes;
									}


									echo	'<span class="text">' . $status_name . '' . $notes . '<br/>' . $date_point . '</span>

					</li>';
								}
								?>
							</ul>

						</td>
					</tr>
					<tr class="header_kolom">
						<th style="vertical-align: middle; text-align:left"> STATUS APPROVAL </th>
					</tr>
					<tr>
						<td style='text-align:left;vertical-align:middle'>

							<ul class="todo-list ui-sortable">
								<?php

								if ($status == 4) {
									echo '<li style="background:#00a65a !important; font-size:12px; color:#fff;">
							<span class="text">Completed<br/>' . $updated_at . '</span>

							</li>';
								} else {
									foreach ($statuse as $ph1) {

										$status_name = "Menunggu Dari";
										if ($ph1->urutan == 1) {
											$statuse = "Customer Service ";
										} else {
											$statuse = $ph1->name." - $ph1->nama_level";
										}
										echo '<li style="background:#d2d6de; font-size:12px; color:#0A2D93;">';
										echo	'<span class="text">' . $status_name . ' : ' . $statuse . '</span>

                    </li>';
									}
								}
								?>
							</ul>

						</td>
					</tr>
					<tr>

						<td style='text-align:left;vertical-align:left'>

							@if (Session::get('_WFTERIMA') > 0 && $samplee == 1)
							<button type="button" class="btn btn-success" id="print" style="margin-left:10px;">Print Form</button>
							@endif
							@if (Session::get('_WBAYAR') > 0)
							@if($lunas == 0)
							<button type="button" class="btn btn-success" id="bayar" style="margin-left:10px;">Terima Bayar</button>
							@endif

							@endif
							@if (Session::get('_WFBACARA') > 0 && $no_berita_acara == '')
							@if ($oto->ba == 1)
							<button type="button" class="btn btn-success" id="updateBA" style="margin-left:10px;">Generate No. Order</button>
							@endif
							@endif


						</td>
					</tr>



					<tr class="header_kolom">

						<th style="vertical-align: middle; text-align:left"> STATUS BAYAR</th>
					</tr>
					<tr>
						<td style='text-align:left;vertical-align:middle'>
							@if($lunas == 0)
							<label>BELUM BAYAR</label>
							@endif

							@if($lunas > 0)

							<label>PEMBAYARAN LUNAS</label>
							@endif
						</td>
					</tr>
			</table>
		</div>



		<div class="modal fade" role="dialog" id="confirm_printlhu">
			<div class="modal-dialog" style="width:600px">
				<div class="modal-content">
					<div class="modal-header">
						<h4 class="modal-title"><strong>Print LHU</strong></h4>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">×</span></button>

					</div>

					<div class="modal-body">
						<div class="row">
							<div class="col-md-12">
								<label>Jenis Tampilan :</label><span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 layanan_uji_error"></span><br>
								<div class="radio-inline">
									<label>
										<input type="radio" name="opsiLayanan" id="opsi1" value="1" checked="checked">
										Satu Lembar
									</label>
								</div>
								<div class="radio-inline">
									<label>
										<input type="radio" name="opsiLayanan" id="opsi2" value="2">
										Berdasarkan Kode Sample<br>
									</label>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">
								<input type="hidden" name="id_pengajuan" id="id_pengajuan" value="{{@$id_pengajuan}}">
								<div class="form-group">
									<label><br>Pilih Kode Sample</label><span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 sample_uji_error"></span>
									<select name="kodesample" id="kodesample" class="form-control">
										@if(!empty($sample))
										@foreach($sample as $l2)
										<option id="{{$l2->id_sample}}" value="{{$l2->id_sample}}">{{$l2->kode_sample}} | {{$l2->ket_sample}}</option>
										@endforeach
										@endif
									</select>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">
								<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
								<button type="button" class="btn btn-warning printlhu3">Proses Print</button>
							</div>
						</div>
					</div>
				</div>
				<!-- /.modal-content -->
			</div>
			<!-- /.modal-dialog -->
		</div>
	</div>
</div>
<link href="{{url('assets/datetimepicker/jquery.datetimepicker.css')}}" rel="stylesheet" type="text/css" />
<script src="{{url('assets/datetimepicker/jquery.datetimepicker.js')}}"></script>
<script>
	// Pengajar
	$(".cx__pengajar-id").on("change", function() {
		var value = $(this).val();
		var inputGroup1 = $(".cx__pengajar-group1");
		var inputGroup2 = $(".cx__pengajar-group2");

		if (value === "f184a4905563118908e739e3cc003466") {
			inputGroup1.hide();
			inputGroup2.show();
		} else {
			inputGroup1.show();
			inputGroup2.hide();
		};
	});
	// END ## Pengajar

	$("#unduh_order_excel").click(function() {
		$("#tbn_unduh_order").click();
		return false;
	});

	$(document).ready(function() {
		var date_now = '<?php echo date('d/m/Y'); ?>';
		$('#tgl_mulai').datetimepicker({
			dayOfWeekStart: 1,
			changeYear: false,
			timepicker: false,
			scrollInput: false,
			//format:'y-m-d',
			lang: 'en',
			minDate: date_now
		});

		$('#tgl_berakhir').datetimepicker({
			dayOfWeekStart: 1,
			changeYear: false,
			timepicker: false,
			scrollInput: false,
			//format:'d-m-Y',
			lang: 'en',
			minDate: date_now
		});

		$('#btn_survey').click(function() {
			//alert('isi survey');
			var id_pengajuan = "{{@$id_pengajuan}}";
			var url = "{{ URL('isisurvey') }}/3/" + id_pengajuan;
			window.location.href = url;
		});
		$('#bayar').click(function() {
			$('#confirm_bayar').modal({
				backdrop: 'static',
				keyboard: false
			});
			$('#confirm_bayar').modal('show');

			$('.bayar').click(function() {
				var url = "{{ URL('pengajuan/upd_bayar') }}";
				var id_pengajuan = "{{@$id_pengajuan}}";
				var lunas = 1;
				$.ajax({
					data: {
						id_pengajuan: id_pengajuan,
						lunas: lunas,
						_token: "{{ csrf_token() }}"
					},
					url: url,
					type: "POST",
					success: function(response) {
						$('#confirm_bayar').modal('hide');
						var status = 'diterima';

						$("#id_text").html('<b>Success,</b> Pembayaran untuk pengajuan no ' + id_pengajuan + ' telah ' + status);
						$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
							$("#success-alert").alert('close');
							location.reload();
						});
					},
					error: function(XMLHttpRequest) {
						console.log(XMLHttpRequest);
					}
				});
			});
		});
		$('#modalana').on('hidden.bs.modal', function (e) {
			e.preventDefault();
			$('#modalana').modal({show: false});
		})
		$('.btn_analis').click(function(e) {
			e.preventDefault();
			$('#modalana').modal({show: false});
			var id_analis2 = 0;
			$('#modalana').modal({
				backdrop: 'static',
				keyboard: false
			});
			$('#modalana').modal('show');
			$('#id_analis').select2();
			$(".cx__pengajar-id").val($(".cx__pengajar-id option:first").val()).trigger("change");

			var val = $(this).get(0).id;
			var dt = val.split('Þ');
			var id_prm = dt[0];
			$('#id_prm').val(id_prm);
			var id_pengajuan = dt[1];
			//alert(dt);

			
		});

		$('.tbh_analis').click(function(e) {
			e.preventDefault();
			var url = "{{ URL('pengajuan4/updateanalis') }}";
			var id_pengajuan = "{{@$id_pengajuan}}";
			var id_analis2 = $("[name='id_analis'] option:selected").val();
			var file_surat_tugas = $("#file_surat_tugas").prop("files")[0];
			var id_prm = $('#id_prm').val();

			if (id_analis2 === "f184a4905563118908e739e3cc003466") {
				// External
				var url = "{{ URL('DataPengajuan5/cxstorepengajar') }}";
				var nama_lengkap = $("#cx__pengajar-nama_lengkap").val();
				var nip = $("#cx__pengajar-nip").val();
				var npwp = $("#cx__pengajar-npwp").val();
				var no_telp = $("#cx__pengajar-no_telp").val();
				var email = $("#cx__pengajar-email").val();
				var tipe = $("#cx__pengajar-tipe").val();
				var file_cv = $("#cx__pengajar-file_cv").prop("files")[0];

				if ($.trim(nama_lengkap) == "" || $.trim(tipe) == "") {
					alert("Silahkan lengkapi data terlebih dahulu !");
				} else {
					var formData = new FormData();
					formData.append("_token", "{{ csrf_token() }}");
					formData.append("id_pengajuan", id_pengajuan);
					formData.append("id_param", id_prm);
					formData.append("nama_lengkap", nama_lengkap);
					formData.append("nip", nip);
					formData.append("npwp", npwp);
					formData.append("no_telp", no_telp);
					formData.append("email", email);
					formData.append("tipe", tipe);
					formData.append("file_cv", file_cv);

					$.ajax({
						type: "POST",
						url: url,
						data: formData,
						dataType: "json",
						cache: false,
						contentType: false,
						processData: false,
						beforeSend: function() {
							$(".cx__pengajar-btn_cancel").attr("disabled", true);
							$(".cx__pengajar-btn_save").attr("disabled", true);
							$(".cx__pengajar-btn_save").html("Sedang menyimpan...");
						},
						success: function(response) {
							if (response.status) {
								$('#modalana').modal('hide');
								var status = 'diterima';

								$("#id_text").html('<b>Success,</b>seting analis ' + id_pengajuan + ' telah ' + status);
								$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
									$("#success-alert").alert('close');
									location.reload();
								});
							} else {
								alert(response.data);
							};
						},
						complete: function() {
							$(".cx__pengajar-btn_cancel").removeAttr("disabled");
							$(".cx__pengajar-btn_save").removeAttr("disabled");
							$(".cx__pengajar-btn_save").html("Tambah Team Pengajar");
						},
						error: function(XMLHttpRequest) {
							console.log(XMLHttpRequest);
						}
					});
				};
			} else {
				// Internal
				var tipe = $("#cx__pengajar-group1-tipe").val();

				if ($.trim(id_analis2) == "" || $.trim(id_analis2) == "0" || $.trim(tipe) == "" || file_surat_tugas == "" || file_surat_tugas == undefined) {
					alert("Silahkan lengkapi data terlebih dahulu !");
				} else {
					var formData = new FormData();
					formData.append("_token", "{{ csrf_token() }}");
					formData.append("id", id_prm);
					formData.append("id_analis", id_analis2);
					formData.append("id_pengajuan", id_pengajuan);
					formData.append("file_surat_tugas", file_surat_tugas);
					formData.append("tipe", tipe);

					$.ajax({
						type: "POST",
						url: url,
						data: formData,
						dataType: "json",
						cache: false,
						contentType: false,
						processData: false,
						success: function(response) {
							$('#modalana').modal('hide');
							var status = 'diterima';

							$("#id_text").html('<b>Success,</b>seting analis ' + id_pengajuan + ' telah ' + status);
							$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
								$("#success-alert").alert('close');
								location.reload();
							});
						},
						error: function(XMLHttpRequest) {
							console.log(XMLHttpRequest);
						}
					});
				};
			};
		});

		$(".btn_delete_param").click(function() {
			var id = $(this).attr('id');
			var url = "{{ url('analis/deleteParamByIdParam') }}";
			$.ajax({
				data: {
					id: id,
					_token: "{{ csrf_token() }}"
				},
				url: url,
				type: "POST",
				success: function(response) {
					console.log(response);
					if (response.status == 200) {
						$("#id_text").html('<b>Success,</b> Data telah dihapus');
						$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
							$("#success-alert").alert('close');
							window.location.reload();
						});
					} else {
						$("#id_text").html('<b>Error,</b>' + response.pesan);
						$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
							$("#success-alert").alert('close');
							window.location.reload();
						});
					}
				}
			});
		});

		$('.x_lhu').click(function() {
			$('#sample_lhu').modal({
				backdrop: 'static',
				keyboard: false
			});
			$('#sample_lhu').modal('show');
			var val = $(this).get(0).id;
			var dt = val.split('Þ');
			var id_sample = dt[0];
			var kode_lab = dt[1];
			var kode_lhu = "{{$kode_lhu}}";
			var id_pengajuan = "{{@$id_pengajuan}}";

			var currentTime = new Date()
			var year = currentTime.getFullYear();
			var bln = currentTime.getMonth();
			var bln = bln + 1;
			year = year.toString().substr(-2);
			//bln = m.toString();
			var pbln = ('' + bln).length;

			if (bln == 1) {
				blne = "I";
			} else if (bln == 2) {
				blne = "II";
			} else if (bln == 3) {
				blne = "III";
			} else if (bln == 4) {
				blne = "IV";
			} else if (bln == 5) {
				blne = "V";
			} else if (bln == 6) {
				blne = "VI";
			} else if (bln == 7) {
				blne = "VII";
			} else if (bln == 8) {
				blne = "VIII";
			} else if (bln == 9) {
				blne = "IX";
			} else if (bln == 10) {
				blne = "X";
			} else if (bln == 11) {
				blne = "XI";
			} else {
				blne = "XII";
			}
			var kode_satker = "{{$kode_satker}}";
			var url = "{{ URL('pengajuan/gen_lhu') }}";
			$.ajax({
				data: {
					kode_satker: kode_satker,
					id_pengajuan: id_pengajuan,
					bln: blne,
					year: year,
					_token: "{{ csrf_token() }}"
				},
				url: url,
				type: "POST",
				success: function(response) {
					$('#x_lhu').modal('hide');
					var status = 'LHU telah update';
					//	$("#id_text").html('<b>Success,</b> Generate kode LHU');
					$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
						$("#success-alert").alert('close');
						location.reload();
					});
				},
				error: function(XMLHttpRequest) {
					console.log(XMLHttpRequest);
				}
			});

		});

		$('.printlhu2').click(function() {
			var val = $(this).get(0).id;
			//alert(val);

			var akses = "{{$akses}}";
			var id_pengajuan = "{{@$id_pengajuan}}";

			var url = "{{ URL('form3/hasil_uji') }}/" + val+'/t1';
			window.open(url, '_blank');

		});

		$('.tambahlab').click(function() {
			$('#modallab').modal({
				backdrop: 'static',
				keyboard: false
			});
			$('#modallab').modal('show');

		});

		$('.tambahppc').click(function() {
			$('#modalppc').modal({
				backdrop: 'static',
				keyboard: false
			});

			$('#modalppc').modal('show');
		});

		$('.tambahjdw').click(function() {
			$('#modaljdw').modal({
				backdrop: 'static',
				keyboard: false
			});
			$('#modaljdw').modal('show');
		});

		$('.x_sample').click(function() {
			$('#sample_kode').modal({
				backdrop: 'static',
				keyboard: false
			});
			$('#sample_kode').modal('show');
			var val = $(this).get(0).id;
			var dt = val.split('Þ');
			var id_sample = dt[0];
			var kode_lab = dt[1];
			var kode_sampe = "{{$kode_samp}}";


			kode_sampe = kode_sampe.toString().substr(-6);
			kode_sampe = parseInt(kode_sampe) + 1;
			//alert(kode_sampe);
			var pjg = ('' + kode_sampe).length;
			if (pjg == 1) {
				kode_sampe = "00000" + kode_sampe;
			} else if (pjg == 2) {
				kode_sampe = "0000" + kode_sampe;
			} else if (pjg == 3) {
				kode_sampe = "000" + kode_sampe;
			} else if (pjg == 4) {
				kode_sampe = "00" + kode_sampe;
			} else if (pjg == 5) {
				kode_sampe = "0" + kode_sampe;
			} else {
				kode_sampe = kode_sampe;
			}
			var nomor_sample = "S" + kode_lab + kode_sampe;

			$("#no_sample").text(nomor_sample);
			$('#no_sample2').val(nomor_sample);

			//alert('sarwo');

			$('.update_sample').click(function() {
				var url = "{{ URL('pengajuan/gen_sample') }}";
				$("#update_sample").attr("disabled", true);
				$.ajax({
					data: {
						id_sample: id_sample,
						kode: nomor_sample,
						_token: "{{ csrf_token() }}"
					},
					url: url,
					type: "POST",
					success: function(response) {
						$('#sample_kode').modal('hide');
						var status = 'telah update';

						$("#id_text").html('<b>Success,</b> kode sample  ' + nomor_sample + ' telah ' + status);
						$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
							$("#success-alert").alert('close');
							location.reload();
							$("#update_sample").attr("disabled", false);
						});
					},
					error: function(XMLHttpRequest) {
						console.log(XMLHttpRequest);
					}
				});
			});
		});

		$('#upload2').click(function() {

			var id_pengajuan = "{{@$id_pengajuan}}";
			$('#no_berita_acara').val(id_pengajuan);
			var url = "{{ URL('Upload') }}/lhu" + "/" + id_pengajuan;
			$(location).attr('href', url);

			//$(location).attr('href',url);

		});

		$('#upload').click(function() {
			var id_pengajuan = "{{@$id_pengajuan}}";
			$('#no_berita_acara').val(id_pengajuan);
			$('#uploadfrm').modal('show');
		});

		$('#updateBA').click(function() {
			$('#updateba').modal({
				backdrop: 'static',
				keyboard: false
			});
			$('#updateba').modal('show');
			var kode_satker = "{{$kode_satker}}";
			var kode_uji = "{{$kode_uji}}";
			var kode_type = "{{$kode_type}}";
			var kode_bayar = "{{$kode_bayar}}";
			var kode_ba = "{{$kode_ba}}";

			//console.log(kode_ba);

			var no_berita_acara = kode_satker;
			var currentTime = new Date()
			var year = currentTime.getFullYear();
			year = year.toString().substr(-2);

			kode_ba = kode_ba.toString().substr(-6);
			kode_ba = parseInt(kode_ba) + 1;
			var pjg = ('' + kode_ba).length;

			if (pjg == 1) {
				kode_ba = "00000" + kode_ba;
			} else if (pjg == 2) {
				kode_ba = "0000" + kode_ba;
			} else if (pjg == 3) {
				kode_ba = "000" + kode_ba;
			} else if (pjg == 4) {
				kode_ba = "00" + kode_ba;
			} else if (pjg == 5) {
				kode_ba = "0" + kode_ba;
			} else {
				kode_ba = kode_ba;
			}

			var kode = "O" + kode_satker + "" + kode_uji + kode_type + kode_bayar + "" + kode_ba;

			$("#no_berita_acar").text(kode);
			$('#no_berita_acara').val(kode);

			$('.updateBA').click(function() {
				var url = "{{ URL('pengajuan/updateBA') }}";
				var id_pengajuan = "{{@$id_pengajuan}}";
				var no_berita_acara = $('#no_berita_acara').val();
				//alert(no_berita_acara);

				if (no_berita_acara != '') {
					$.ajax({
						data: {
							id_pengajuan: id_pengajuan,
							no_berita_acara: no_berita_acara,
							_token: "{{ csrf_token() }}"
						},
						url: url,
						type: "POST",
						success: function(response) {
							$('#updateba').modal('hide');
							var status = 'Telah di update';

							$("#id_text").html('<b>Success,</b> Update Generate No. Order untuk pengajuan no ' + id_pengajuan + ' telah ' + status);
							$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
								$("#success-alert").alert('close');
								location.reload();
							});
						},
						error: function(XMLHttpRequest) {
							console.log(XMLHttpRequest);
						}
					});
				} else

				{
					alert('Data Tidak Boleh Kosong');

				}
			});
		});

		$('.del_sample').click(function() {
			alert('Delete kode Sample');
			return false;

		});

		$('#print').click(function() {
			var akses = "{{$akses}}";
			var id_pengajuan = "{{@$id_pengajuan}}";
			var form = '';
			var url = "{{ URL('form/penerimaan') }}/" + id_pengajuan;
			//var url 			= "/sippt-bppi/form/penerimaan/"+id_pengajuan;
			window.open(url, '_blank');
		});


		$('#printlhu').click(function() {
			$('#confirm_printlhu').modal({
				backdrop: 'static',
				keyboard: false
			});
			$('#confirm_printlhu').modal('show');

			$('.printlhu3').click(function() {
				var opsi = $('input[name="opsiLayanan"]:checked').val();
				var kodesample = $('#kodesample').val();
				var id_pengajuan = "{{@$id_pengajuan}}";

				if (opsi == 2) {

					var url = "{{ URL('form3/hasil_uji') }}/" + kodesample+'/t1';
					window.open(url, '_blank');

				} else {

					var url = "{{ URL('form/hasil_uji') }}/" + id_pengajuan;
					window.open(url, '_blank');
				}

			});

		});

		$("#success-alert").hide();
		$('.btn_appr').click(function() {
			var urutan = <?php echo $next_urutan; ?>;
			var file_lhu = <?php echo $file_lhu; ?>;
			var upload = '<?php echo $oto->upload; ?>';


			if (upload == 1 && file_lhu == 0) {
				alert('Upload LHU yang sudah di tanda tangan');
				return false;

			} else {


				$('#confirm_appr').modal({
					backdrop: 'static',
					keyboard: false
				});
				$('.next_approver_error').text('');
				$("#confirm_appr").modal('show');
				//alert(file_lhu);
			}
			//$("#yes_app").attr("disabled", true);

		});

		$('.btn_updateba').click(function() {
			$('#btn_appr2').modal({
				backdrop: 'static',
				keyboard: false
			});
			//$('.next_approver_error').text('');
			$("#updateba").modal('show');
		});
		$('.btn_rej').click(function() {
			$('#confirm_rej').modal({
				backdrop: 'static',
				keyboard: false
			});
			$("#confirm_rej").modal('show');
		});


		$('.yes_app').click(function() {

			var id = <?php echo $id_pengajuan; ?>;
			var nilai = 3;
			var urutan = <?php echo $next_urutan; ?>;
			var role = <?php echo $next_role; ?>;
			var id_jenis_pengujian = <?php echo $id_jenis_pengujian; ?>;
			var jml_approver = <?php echo $jml_approver; ?>;
			var note = $('#note').val();
			var approver = [];
			var id_satker = <?php echo $id_satker; ?>;
			var ada = <?= $jml_next ?>;
			$.each($("input[name='approver[]']:checked"), function() {
				approver.push($(this).val());
			});
			$('.next_approver_error').text('');
			if (approver.length == 0 && ada > 0) {
				$('.next_approver_error').text('Tidak ada approver yang dipilih');
				return false;
			}
			$("#yes_app").attr("disabled", true);
			$("#output").html('<div style="padding:10px"><img src="<?php echo URL('assets/loading.gif'); ?>" alt="Please Wait"/> <span>Loading...</span></div>');

			var url = "{{ URL('pengajuan/upd_status') }}";
			$.ajax({
				data: {
					id: id,
					nilai: nilai,
					urutan: urutan,
					role: role,
					note: note,
					id_jenis_pengujian: id_jenis_pengujian,
					approver: approver,
					id_satker: id_satker,
					jml_approver: jml_approver,
					_token: "{{ csrf_token() }}"
				},
				url: url,
				type: "POST",
				success: function(response) {
					$('#confirm_appr').modal('hide');
					var status = 'approved';
					$("#id_text").html('<b>Success,</b> Pengajuan telah di ' + status);
					$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
						$("#success-alert").alert('close');
						location.reload();
						$("#yes_app").attr("disabled", false);
					});
				},
				error: function(XMLHttpRequest) {
					console.log(XMLHttpRequest);
				}
			});

		});

		$('.tbh_lab').click(function() {
			var id_sample = $("[name='id_sample'] option:selected").val();
			var id_lab = $("[name='id_lab'] option:selected").val();
			var id = <?php echo $id_pengajuan; ?>;
			var url = "{{ URL('pengajuan/updateLAB') }}";

			$("#tbh_lab").attr("disabled", true);
			$.ajax({
				data: {
					id_pengajuan: id,
					id_sample: id_sample,
					id_lab: id_lab,
					_token: "{{ csrf_token() }}"
				},
				url: url,
				type: 'POST',
				url: url,
				error: function(XMLHttpRequest) {
					console.log(XMLHttpRequest)
				},
				success: function(response) {

					if (response != 'taken') {

						$('#frm_user').modal('hide');
						$("#id_text").html('<b>Success,</b> Tambah Laboratorium');
						$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
							$("#success-alert").alert('close');
							location.reload();
							$("#tbh_lab").attr("disabled", false);
						});
					}
				}
			})

		});

		$('.tbh_ppc').click(function() {
			var qty_ppc = $('#qty_ppc').val();
			var id = <?php echo $id_pengajuan; ?>;
			var url = "{{ URL('pengajuan/updatePPC') }}";
			$("#tbh_ppc").attr("disabled", true);
			$.ajax({
				data: {
					id_pengajuan: id,
					qty_ppc: qty_ppc,
					_token: "{{ csrf_token() }}"
				},
				url: url,
				type: 'POST',
				url: url,
				error: function(XMLHttpRequest) {
					console.log(XMLHttpRequest)
				},
				success: function(response) {

					if (response != 'taken') {

						$('#frm_user').modal('hide');
						$("#id_text").html('<b>Success,</b> Tambah PPC');
						$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
							$("#success-alert").alert('close');
							location.reload();
							$("#tbh_ppc").attr("disabled", false);
						});
					}
				}
			})
		});
		$('.tbh_jdw').click(function() {
			//alert('demo');
			var id = <?php echo $id_pengajuan; ?>;

			var tgl_mulai = $('#tgl_mulai').val();
			var jml_hari = $('#jml_hari').val();
			var tgl_berakhir = $('#tgl_berakhir').val();


			//alert(url)

			var startDay = new Date(tgl_mulai);
			var endDay = new Date(tgl_berakhir);
			var millisecondsPerDay = 1000 * 60 * 60 * 24;
			var millisBetween = endDay.getTime() - startDay.getTime();
			var days = Math.round(millisBetween / millisecondsPerDay);
			days = days + 1;

			var url = "{{ URL('pengajuan/insertJDW') }}";

			$("#tbh_jdw").attr("disabled", true);
			$.ajax({
				data: {
					id_pengajuan: id,
					tgl_mulai: tgl_mulai,
					tgl_berakhir: tgl_berakhir,
					jml_hari: days,
					_token: "{{ csrf_token() }}"
				},
				url: url,
				type: 'POST',
				error: function(XMLHttpRequest) {
					console.log(XMLHttpRequest)
				},
				success: function(response) {

					if (response != 'taken') {

						$('#frm_user').modal('hide');
						$("#id_text").html('<b>Success,</b> Tambah PPC');
						$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
							$("#success-alert").alert('close');
							location.reload();
							$("#tbh_jdw").attr("disabled", false);
						});
					}
				}
			})
		});

		$('.yes_rej').click(function() {
			var id = <?php echo $id_pengajuan; ?>;
			var nilai = 2;
			var urutan = <?php echo $next_urutan; ?>;
			var role = <?php echo $next_role; ?>;
			var id_jenis_pengujian = <?php echo $id_jenis_pengujian; ?>;
			var note = $('#notes').val();
			$("#yes_rej").attr("disabled", true);
			var url = "{{ URL('pengajuan/upd_status') }}";
			$.ajax({
				data: {
					id: id,
					nilai: nilai,
					urutan: urutan,
					role: role,
					note: note,
					id_jenis_pengujian: id_jenis_pengujian,
					_token: "{{ csrf_token() }}"
				},
				url: url,
				type: "POST",
				success: function(response) {
					$('#confirm_appr').modal('hide');
					var status = 'rejected';

					$("#id_text").html('<b>Success,</b> Pengajuan telah di ' + status);
					$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
						$("#success-alert").alert('close');
						location.reload();
						$("#yes_rej").attr("disabled", false);
					});
				},
				error: function(XMLHttpRequest) {
					console.log(XMLHttpRequest);
				}
			});
		});

	});
</script>
@endsection