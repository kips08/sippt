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

	.select2-container .select2-results__option--highlighted {
		background-color: #007bff; /* Saat di-hover */
		color: white;
	}
</style>

<?php
$jml_sample  = !empty($pengajuan->qty_pengujian) ? (int) $pengajuan->qty_pengujian : 0;
$rupiah 	= 'Rp ' . number_format($total_bayar, 0, ',', '.');
?>
<div class="modal fade" role="dialog" id="modalana" style="overflow:hidden;">
	<div class="modal-dialog" style="width:600px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Tambah Team Audit</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span></button>

			</div>

			<div class="modal-body" id="div_keterangan">
				<div class='alert alert-warning alert-dismissable mb-3 p-1'>
                    <small><b>Perhatian</b>, Team audit, harus terdiri dari lead auditor, auditor dan tim penilai</small>
                </div>
				<button class="btn btn-success" id="tbh_keterangan" style="margin-bottom: 10px;"><i class="fa fa-plus"></i></button>
			</div>
            <div id="loading_add_analis"></div>
			<div class="modal-footer">
				<input type="hidden" name="id_prm" id="id_prm">
                <input type="hidden" name="id_sample" id="id_sample">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-warning tbh_analis" id="tbh_analis">Tambah Team Audit</button>
			</div>
		</div>
	</div>
</div>
<div class="modal fade" role="dialog" id="modaljdw">
	<div class="modal-dialog" style="width:370px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Tambah Jadwal</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span></button>

			</div>

			<div class="modal-body">
                <div class='alert alert-danger alert-dismissable' id="danger-alert" style="display: none;">
                    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
                    <div id="err_text"><b>Error</b></div>
                </div>
				<label>Jadwal Berangkat</label>
				<input type="text" id="tgl_mulai" name="tgl_mulai" class="form-control">
				<label>Jadwal Pulang</label>
				<input type="text" id="tgl_berakhir" name="tgl_berakhir" class="form-control">
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-warning tbh_jdw" id="tbh_jdw">Tambah Jadwal</button>
			</div>
		</div>
	</div>
</div>
<div class="modal fade" role="dialog" id="modaljdwrpt">
	<div class="modal-dialog" style="width:370px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Tambah Jadwal Rapat</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span></button>

			</div>

			<div class="modal-body">
                <div class='alert alert-danger alert-dismissable' id="danger-alert-rpt" style="display: none;">
                    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
                    <div id="err_text_rpt"><b>Error</b></div>
                </div>
				<label>Jadwal Berangkat</label>
				<input type="text" id="tgl_mulai_rapat" name="tgl_mulai_rapat" class="form-control">
				<label>Jadwal Pulang</label>
				<input type="text" id="tgl_berakhir_rapat" name="tgl_berakhir_rapat" class="form-control">
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-warning tbh_jdw_rpt" id="tbh_jdw_rpt">Tambah Jadwal</button>
			</div>
		</div>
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
				<h4 class="text-center text_warning">Generate Kode LHU dengan nomor di bawah?</h4>
				<h3><label id="no_lhu">XXXXXX</label></h3>
				<input type="hidden" name="no_lhu2" id="no_sample2" style="width:84%;" value="">
			</div>

			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-warning update_lhu">Process</button>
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
					<label></label><span class="label label-danger pull-right next_approver_error"></span>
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

<div class="modal fade" role="dialog" id="confirm_appr_skip">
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
							<textarea name="note_skip" id="note_skip" class="form-control" style="width:94%;" rows="3">Approve oleh {{Auth::user()->name}}</textarea>
						</div>
					</div>
				</div>


				<div class="row">
					<label></label><span class="label label-danger pull-right next_approver_error"></span>
				</div>
				<div class="row">
					<div class="form-control-label">
						<?php
						$hidden = '';
						$checked = '';
						if ($next_approver_skip->count() > 1) {
							foreach ($next_approver_skip as $key => $n) {
								$val = '' .
									$val = $n->id . 'Þ' . $n->id_jns_uji . 'Þ' . $n->urutan . 'Þ' . $n->role_id . 'Þ' . $n->id_satker;
								echo '<input type="checkbox" name="approver_skip[]" value="' . $val . '"' . 'id="appr_skip' . $n->id_approval . '" ><label for="appr' . $n->id_approval . '">' . $n->name . '</label><br>';
							}
						} elseif ($next_approver_skip->count() == 1) {
							foreach ($next_approver_skip as $key => $n) {
								$val = '' .
									$val = $n->id . 'Þ' . $n->id_jns_uji . 'Þ' . $n->urutan . 'Þ' . $n->role_id . 'Þ' . $n->id_satker;
								echo '<input type="checkbox" name="approver_skip[]" value="' . $val . '"' . 'id="appr_skip' . $n->id_approval . '" checked disabled><label for="appr' . $n->id_approval . '">' . $n->name . '</label><br>';
							}
						}

						?>
					</div>
				</div>
				<!-- </form>		 -->

			</div>
			<div id="output_skip"></div>
            <div class='alert alert-success alert-dismissable' id="sukses-alert" style="display: none;">
                <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
                <div id="sukses_text"><b>Sukses</b></div>
            </div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-success yes_app_skip" id="yes_app_skip">Approve</button>
			</div>
		</div>
		<!-- /.modal-content -->
	</div>
	<!-- /.modal-dialog -->
</div>

<?php
$user_id = Auth::user()->id;
$id_pengajuan = !empty($pengajuan->id_pengajuan) ? (int) $pengajuan->id_pengajuan : 0;
$rekomend = !empty($pengajuan->rekomendasi) ? $pengajuan->rekomendasi : "";
$qty_ppc = !empty($pengajuan->qty_ppc) ? (int) $pengajuan->qty_ppc : 0;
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
$pernyataan_perubahan = !empty($pengajuan->pernyataan_perubahan) && (int) $pengajuan->pernyataan_perubahan > 0 ? 'checked' : '';
$jmlhari = !empty($pengajuan->jml_hari) ? $pengajuan->jml_hari : 0;
$bsert = !empty($pengajuan->bsert) ? $pengajuan->bsert : 0;
$sisa_sample = !empty($pengajuan->sisa_sample) && (int) $pengajuan->sisa_sample > 1 ? 'Tidak Diambil' : 'Diambil';
$next_urutan = !empty($pengajuan->next_urutan) ? (int) $pengajuan->next_urutan : 0;
$next_role = !empty($pengajuan->next_role) ? (int) $pengajuan->next_role : 0;
$id_jenis_pengujian = !empty($pengajuan->id_jenis_pengujian) ? (int) $pengajuan->id_jenis_pengujian : 0;
$status = !empty($pengajuan->status) ? (int) $pengajuan->status : 0;
$id_satker = !empty($pengajuan->id_satker) ? (int) $pengajuan->id_satker : 0;
$jml_approver = !empty($pengajuan->jml_approver) ? (int) $pengajuan->jml_approver : 0;
$akses = Session::get('_AKSES');
$lunas = !empty($pengajuan->lunas) ? (int) $pengajuan->lunas : 0;
$file_billing = !empty($pengajuan->file_billing) ? (int) $pengajuan->file_billing : 0;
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
$kode_ba		= DB::table('tbl_uji_kalibrasi')->where('id_satker',  $id_satker)->whereNotNull('no_berita_acara')->latest()->first();
$kode_sample	= DB::table('tbl_uji_sample')->where('sample_satker',  $id_satker)->whereNotNull('kode_sample')->latest('id_sample')->first();
$kode_lhu		= DB::table('tbl_uji_sample')->where('sample_satker',  $id_satker)->whereNotNull('kode_lhu')->latest()->first();
$jml_st		= DB::table('tbl_jadwalkomite')->select(DB::raw('count(id_tr) as count'))
	->where('id_pengajuan', $id_pengajuan)
	->Where('st', 1)
	->get();
$jml_st = $jml_st[0]->count;
$jml_rjt	= DB::table('tbl_jadwalkomite')->select(DB::raw('count(id_tr) as count'))->where('id_pengajuan', $id_pengajuan)
	->where('st', 3)
	->get();
$jml_rjt = $jml_rjt[0]->count;

$kode_satker = $kode_satker->kode_satker;
$kode_uji = !empty($kode_uji->kode_uji) ? $kode_uji->kode_uji : 0;
$kode_type = !empty($kode_type->kode_jp) ? $kode_type->kode_jp : 0;
$kode_bayar = !empty($kode_bayar->kode_bayar) ? $kode_bayar->kode_bayar : 0;
$kode_ba =  !empty($kode_ba->no_berita_acara) ? $kode_ba->no_berita_acara : 0;;
$kode_samp =  !empty($kode_sample->kode_sample) ? $kode_sample->kode_sample : 0;
$kode_lhu = !empty($kode_lhu->kode_lhu) ? $kode_lhu->kode_lhu : 0;

$jmlkode_lhu = DB::table('tbl_uji_sample')->select(DB::raw('count(id_sample) as count'))->where('id_pengajuan', $id_pengajuan)->whereNull('kode_lhu')->first();
$lhuu = !empty($oto->lhu) ? $oto->lhu  : 0;
$samplee = !empty($oto->sample) ? $oto->sample   : 0;
if ($status <> 4) {
	$jmlinbox		= DB::table('tbl_inbox')->where('id_pengajuan', $id_pengajuan)->where('status', 1);
	$cekurutan		= DB::table('tbl_inbox')->where('id_pengajuan', $id_pengajuan)->where('status', 1)->first();
	if ($cekurutan->urutan <> $next_urutan) {
		DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update(array('next_urutan' => $cekurutan->urutan));
	}
}
$jmlkode_samplek = DB::table('tbl_uji_sample')->select(DB::raw('count(id_sample) as count'))->where('id_pengajuan', $id_pengajuan)->whereNull('kode_sample')->first();

$tgl_mulai = !empty($jdwl->tgl_mulai) ? date('d-m-Y', strtotime($jdwl->tgl_mulai)) : '-';
$tgl_berakhir = !empty($jdwl->tgl_berakhir) ? date('d-m-Y', strtotime($jdwl->tgl_berakhir)) : '-';

$tgl_mulai_rapat = !empty($jdwl_rpt->tgl_mulai) ? date('d-m-Y', strtotime($jdwl_rpt->tgl_mulai)) : '-';
$tgl_berakhir_rapat = !empty($jdwl_rpt->tgl_berakhir) ? date('d-m-Y', strtotime($jdwl_rpt->tgl_berakhir)) : '-';

// $cek_ngaudit = DB::table('tbl_uji_parameter')
// 				->select('id')
// 				->where('id_pengajuan', $id_pengajuan)
// 				->whereRaw("(case when
// 				(select users.id
// 					from tbl_jadwalkomite
// 					join users on users.id = tbl_jadwalkomite.user_id
// 					join tbl_level on tbl_level.id = users.`level`
// 					where tbl_jadwalkomite.id_param = tbl_uji_parameter.id
// 					and SUBSTRING(nama_level,1,12) = 'Lead Auditor' limit 1) is not null
// 				then 1
// 				else 0 end +

// 				case when
// 				(select users.id
// 					from tbl_jadwalkomite
// 					join users on users.id = tbl_jadwalkomite.user_id
// 					join tbl_level on tbl_level.id = users.`level`
// 					where tbl_jadwalkomite.id_param = tbl_uji_parameter.id
// 					and SUBSTRING(nama_level,1,7) = 'Auditor' limit 1) is not null
// 				then 1
// 				else 0 end +

// 				case when
// 				(select users.id
// 					from tbl_jadwalkomite
// 					join users on users.id = tbl_jadwalkomite.user_id
// 					join tbl_level on tbl_level.id = users.`level`
// 					where tbl_jadwalkomite.id_param = tbl_uji_parameter.id
// 					and SUBSTRING(nama_level,1,11) = 'Tim Penilai' limit 1) is not null
// 				then 1
// 				else 0 end ) = 2")->first();

// $cek_ngaudit->id = null;

$param_with_role = DB::table('tbl_uji_parameter as tbl_uji_parameter_')
                    ->select([
                        "tbl_uji_parameter_.id", "tbl_uji_parameter_.id_sample","kriteria_uji",
                        "tbl_uji_sample.nama_bahan","tbl_uji_sample.ket_sample",
                        DB::raw("
                            (case
                                    when LOWER(REPLACE(kriteria_uji, ' ', '')) like '%a)auditorkepala%' then 'Lead Auditor'
                                    when LOWER(REPLACE(kriteria_uji, ' ', '')) like '%b)auditor%' then 'Auditor'
                                    when LOWER(REPLACE(kriteria_uji, ' ', '')) like '%c)tenagaahli%' then 'Tim Penilai'
                                    when LOWER(REPLACE(kriteria_uji, ' ', '')) like '%d)petugaspengambilcontoh%' then 'PPC'
                                    when LOWER(REPLACE(kriteria_uji, ' ', '')) like '%jasaperdiemuntuk%' then 'Lead Auditor|Auditor|Tim Penilai|PPC'
                                    ELSE (

                                        select GROUP_CONCAT(
                                            (case
                                                when LOWER(REPLACE(tup.kriteria_uji, ' ', '')) like '%a)auditorkepala%' then 'Lead Auditor'
                                                when LOWER(REPLACE(tup.kriteria_uji, ' ', '')) like '%b)auditor%' then 'Auditor'
                                                when LOWER(REPLACE(tup.kriteria_uji, ' ', '')) like '%c)tenagaahli%' then 'Tim Penilai'
                                                when LOWER(REPLACE(tup.kriteria_uji, ' ', '')) like '%d)petugaspengambilcontoh%' then 'PPC'
                                                when LOWER(REPLACE(tup.kriteria_uji, ' ', '')) like '%jasaperdiemuntuk%' then 'Lead Auditor|Auditor|Tim Penilai|PPC'
                                                ELSE NULL
                                            end)
                                            SEPARATOR '|'
                                        ) AS nama_level from tbl_uji_parameter as tup where tup.id_sample = tbl_uji_parameter_.id_sample GROUP BY tup.id_sample
                                    )
                            end) as levels
                        "),
                    ])
                    ->leftJoin('tbl_uji_sample','tbl_uji_sample.id_sample','tbl_uji_parameter_.id_sample')

                    // ->leftJoin("tbl_jadwalkomite",'tbl_jadwalkomite.id_param','tbl_uji_parameter_.id')
                    // ->leftJoin("users", "users.id", "tbl_jadwalkomite.user_id")
                    // ->leftJoin("tbl_level","tbl_level.id", "users.level")
                    // ->whereNot('users.user_id', 0)

                    ->where("tbl_uji_parameter_.id_pengajuan", $id_pengajuan)
                    ->get();

$jdwl_komite_ = DB::table('tbl_jadwalkomite')
    ->select(['id_tr','id_param','user_id','id_pengajuan','tbl_level.nama_level'])
    ->join("users", "users.id", "tbl_jadwalkomite.user_id")
    ->join("tbl_level","tbl_level.id", "users.level")
    ->where("id_pengajuan", $id_pengajuan)
    // ->whereNot('user_id', 0)
    ->get();

$newjdwlkomite = [];
foreach($jdwl_komite_ as $jdwlkomite_){
    $newjdwlkomite[$jdwlkomite_->id_param][] = $jdwlkomite_->nama_level;
}

$cek_ngaudit = (object)[];
$cek_ngaudit->id = null;
$level_unavailable_in_param = [];
foreach($param_with_role as $pwr){

    $user_levels = explode("|",$pwr->levels);
    $available_level = $newjdwlkomite[$pwr->id] ? $newjdwlkomite[$pwr->id] : [];

    foreach($user_levels as $ul){

        $needed_level_ = $ul;
        $needed_level = strtolower(str_replace(' ', '', $ul));
        $needed_level_caracter_length = strlen($needed_level);

        for($a = 0; $a < count($available_level) ; $a++){
            if($needed_level == substr( strtolower(str_replace(' ', '',  $available_level[$a])) , 0, $needed_level_caracter_length) || $needed_level == 'ppc' ){ // dan jika ppc boleh tidak di pilih
                break;
            }
            if( count($available_level) == ($a + 1) ){
                $level_unavailable_in_param[] = [
                    "id_param" => $pwr->id,
                    "sample" => $pwr->nama_bahan,
                    "ket_sample" => $pwr->ket_sample,
                    "param" => $pwr->kriteria_uji,
                    "level" => $needed_level_
                ];
                $cek_ngaudit->id = $pwr->id;
            }
        }
    }
}

?>
<div class='alert alert-info alert-dismissable' id="success-alert" style="display: none;">
	<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
	<div id="id_text"><b>Welcome</b></div>
</div>

<div class="row">
	<!-- <div class="col-lg-12"> -->
		<div class="col-lg-9">
			<div class="card">
				<div class="card-body">
					<form name="frm_cat" id="frm_cat" method="post" class="form-horizontal" enctype="multipart/form-data" accept-charset="utf-8" autocomplete="off">
						<div class="table-responsive">
							<table class="table table-bordered table-reponsive table-putih-parent">

								<tr class="header_kolom">
									<th style="vertical-align: middle; text-align:center"> RINGKASAN ORDER</th>
								</tr>
								<tr>
									<td>
										<table class="table table-responsive table-putih">
											<tr style="vertical-align:middle;">
												<td width="22%" align="right" class="form-control-label"><label>Nomor Order</label> </td>
												<td width="2%" class="form-control-label"><label> :</label></td>
												<td class="form-control-label">
													<label style="color:#3A3838; font-weight:500;"><?php echo $no_berita_acara; ?></label>
												</td>

											</tr>

											<tr style="vertical-align:middle;display: none;">
												<td width="22%" align="right" class="form-control-label"><label>Tipe Order</label> </td>
												<td width="2%" class="form-control-label"><label> :</label></td>
												<td class="form-control-label">
													<label style="color:#3A3838; font-weight:500;">{{ $pengajuan->type_bayar }}</label>
												</td>
											</tr>
											<tr style="vertical-align:middle;">
												<td width="25%" align="right" class="form-control-label"><label>Jenis Pembayaran</label> </td>
												<td width="2%" class="form-control-label"><label> :</label></td>
												<td class="form-control-label">
													@if (!empty($list_bayar))
														@foreach ($list_bayar as $s)
															<?php if($pengajuan->type_bayar == $s->kode_bayar){ ?>
															{{ $s->kode_bayar }} - {{ $s->nama_bayar }}
															<?php }else{ ?>
															<?php } ?>
														@endforeach
													@endif
												</td>
											</tr>
											<tr style="vertical-align:middle; display: none;">
												<td width="22%" align="right" class="form-control-label"><label>Nama Kontak (*)</label> </td>
												<td width="2%" class="form-control-label"><label> :</label></td>
												<td class="form-control-label">
													<label style="color:#3A3838; font-weight:500;"><?php echo $nama_kontak_pengusul; ?></label>
												</td>

											</tr>

											<tr style="vertical-align:middle; display: none;">
												<td width="20%" align="right" class="form-control-label"><label>Alamat Kontak (*)</label> </td>
												<td width="2%" class="form-control-label"><label> :</label></td>
												<td class="form-control-label">
													<label style="color:#3A3838; font-weight:500;"><?php echo $alamat_kontak_pengusul; ?></label>
												</td>
											</tr>

											<tr style="vertical-align:middle; display: none;">
												<td width="15%" align="right" class="form-control-label"><label>No Telepon / HP (*)</label> </td>
												<td width="2%" class="form-control-label"><label> :</label></td>
												<td class="form-control-label">
													<label style="color:#3A3838; font-weight:500;"><?php echo $hp_pengusul; ?></label>
												</td>
											</tr>

											<tr style="vertical-align:middle; display: none;">
												<td width="15%" align="right" class="form-control-label"><label>Email (*)</label> </td>
												<td width="2%" class="form-control-label"><label> :</label></td>
												<td class="form-control-label">
													<label style="color:#3A3838; font-weight:500;"><?php echo $email_pengusul; ?></label>
												</td>
											</tr>

											@if($type == 'perusahaan')
											<tr style="vertical-align:middle;">
												<td width="15%" align="right" class="form-control-label"><label>Nama Perusahaan</label> </td>
												<td width="2%" class="form-control-label"><label> :</label></td>
												<td class="form-control-label">
													<label style="color:#3A3838; font-weight:500;"><?php echo $company_pengusul; ?></label>
												</td>
											</tr>

											<tr style="vertical-align:middle;">
												<td width="15%" align="right" class="form-control-label"><label>Alamat Perusahaan</label> </td>
												<td width="2%" class="form-control-label"><label> :</label></td>
												<td class="form-control-label">
													<label style="color:#3A3838; font-weight:500;"><?php echo $alamat_company_pengusul; ?></label>
												</td>
											</tr>

											<tr style="vertical-align:middle;">
												<td width="15%" align="right" class="form-control-label"><label>No Telepon</label> </td>
												<td width="2%" class="form-control-label"><label> :</label></td>
												<td class="form-control-label">
													<label style="color:#3A3838; font-weight:500;"><?php echo $phone_company_pengusul; ?></label>
												</td>
											</tr>
											@endif

											<tr style="vertical-align:middle;">
												<td width="22%" align="right" class="form-control-label"><label>Tanggal Order</label> </td>
												<td width="2%" class="form-control-label"><label> :</label></td>
												<td class="form-control-label">
													<label style="color:#3A3838; font-weight:500;"><?php echo $tgl_pengujian; ?></label>
												</td>

											</tr>

											<tr style="vertical-align:middle;">
												<td width="15%" align="right" class="form-control-label"><label>Jenis Pengajuan</label> </td>
												<td width="2%" class="form-control-label"><label> :</label></td>
												<td class="form-control-label">
													<label style="color:#3A3838; font-weight:500;"><?php echo $jns_pengujian; ?>/<?php echo $pengajuan->ket_jns_pengujian;?></label>
												</td>
											</tr>

								   <tr style="vertical-align:middle;">
										<td width="25%" align="right" class="form-control-label"><label>Jadwal</label> </td>
										<td width="2%" class="form-control-label"><label> :</label></td>
										<td class="form-control-label">
											<b><?php echo $tgl_mulai; ?> s/d <?php echo $tgl_berakhir; ?></b>
										</td>
									</tr>
			@if($next_urutan == 25)
            <tr style="vertical-align:middle;">
                <td width="25%" align="right" class="form-control-label"><label>Jadwal Rapat</label> </td>
                <td width="2%" class="form-control-label"><label> :</label></td>
                <td class="form-control-label">
					<button type="button" class="btn btn-danger tambahjdwrpt" style="margin-left:10px; margin-bottom: 3px; width: 200px;"><i class="fa fa-money"></i> Jadwal</button>
					<b><?php echo $tgl_mulai_rapat; ?> s/d <?php echo $tgl_berakhir_rapat; ?></b>
				</td>
            </tr>
			@endif
															<tr style="vertical-align:middle;">
												<td colspan="3" align="right" class="form-control-label">
													@if($oto->analis == 1)
													<p class="card-text">
														<div class="table-responsive">
															<table id="example88" class="table table-bordered table-striped">
																<thead>
																	<tr>
																		<th style="text-align:center; width:4%">No.</th>
																		<th style="text-align:center; width:10%">Produk</th>
                                                                        <th style="text-align:center; width:10%">Keterangan</th>
																		<th style="text-align:center; width:15%">Parameter</th>
																		<th style="text-align:center; width:10%">Team Audit</th>
																	</tr>
																</thead>
																<tbody>
																	<?php
                                                                    $id_sample_sebelumnya = 0;
                                                                    $list_id_param_per_sample = [];

																	$i = 1;
																	if (!empty($parameter_uji)) {

                                                                        foreach ($parameter_uji as $i_) {
                                                                            $list_id_param_per_sample[$i_->id_sample][] = $i_->id;
                                                                        }

																		foreach ($parameter_uji as $indx => $h) {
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
                                                                            echo '<td style="vertical-align: middle;">' . $h->ket_sample . '</td>';
																			echo '<td style="vertical-align: middle;">' . $h->kriteria_uji . '</td>';
                                                                            if( $id_sample_sebelumnya != $h->id_sample){
                                                                                $str_id_params_persample = implode('|',$list_id_param_per_sample[$h->id_sample]);
																			    // echo '<td style="vertical-align: middle;"><button type="button" id="' . $info2 . '" class="btn btn-success btn_analis"><i class="fa fa-check"></i> Pilih Team Auditt</button></td>';
                                                                                echo '<td style="vertical-align: middle;"><button type="button" id="' . $str_id_params_persample . '" class="btn btn-success btn_analis" data-id-sample="'.$h->id_sample.'"><i class="fa fa-check"></i> Pilih Team Audit</button></td>';
                                                                            }else{
                                                                                echo '<td style="vertical-align: middle;"></td>';
                                                                            }
                                                                            $id_sample_sebelumnya = $h->id_sample;
                                                                            echo '</tr>';
																		}
																	}


																	?>
																</tbody>
															</table>
														</div>
													</p>

																										                                                <p class="card-text">
														{{-- <div class="table-responsive">
															<table id="example88" class="table table-bordered table-striped">
																<thead>
																	<tr>
																		<th style="text-align:center; width:4%">No.</th>
																		<th style="text-align:center; width:10%">Parameter</th>
																		<th style="text-align:center; width:15%">Nama Team</th>
																		<th style="text-align:center; width:10%">Action</th>
																	</tr>
																</thead>
																<tbody>
																	<?php
																	// $i = 1;
																	// if (!empty($pic_ppc)) {
																	// 	foreach ($pic_ppc as $h) {
																	// 		$info1 = $h->id_tr;     echo '<tr>';
																	// 		echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
																	// 		echo '<td style="vertical-align: middle;">' . $h->kriteria_uji . '</td>';
																	// 		echo '<td style="vertical-align: middle;"><b>' . $h->name . '</b> - '. $h->nama_level .' </td>';
																	// 		echo '<td style="vertical-align: middle;"><button type="button" id="' . $info1 . '" class="btn btn-danger btn_analis_del"><i class="fa fa-trash"></i> Delete</button></td>';
																	// 		echo '</tr>';
																	// 	}
																	// }


																	?>
																</tbody>
															</table>
														</div> --}}

                                                        {{-- tabel hasil penambahan analis terbaru telah di siapkan, agar tampilan analis per sample dan per parameter terlihat jelas --}}
                                                        <div class="table-responsive">
															<table id="example88" class="table table-bordered table-striped">
																<thead>
																	<tr>
																		<th style="text-align:center; width:4%">No.</th>
                                                                        <th style="text-align:center; width:10%">Produk</th>
                                                                        <th style="text-align:center; width:10%">Keterangan</th>
																		<th style="text-align:center; width:10%">Parameter</th>
																		<th style="text-align:center; width:15%">Nama Team</th>
																		<th style="text-align:center; width:10%">Action</th>
																	</tr>
																</thead>
																<tbody>
																	<?php

                                                                        if (!empty($pic_ppc)) {
                                                                            $model_data_pic_ppc = [];
                                                                            foreach($pic_ppc as $itemppc){
                                                                                $model_data_pic_ppc[$itemppc->id_sample][$itemppc->id_param][] = [
                                                                                    "nama_bahan" => $itemppc->nama_bahan,
                                                                                    "ket_sample" => $itemppc->ket_sample,
                                                                                    "id_tr" => $itemppc->id_tr,
                                                                                    "kriteria_uji" => $itemppc->kriteria_uji,
                                                                                    "user_id" => $itemppc->user_id,
                                                                                    "nama_level" => $itemppc->nama_level,
                                                                                    "name" => $itemppc->name,
                                                                                ];
                                                                            }

                                                                            if( count($model_data_pic_ppc) > 0 ){
                                                                                $iii = 1;
                                                                                foreach($model_data_pic_ppc as $item_id_sample => $item_ppc){

                                                                                    $sample_params = $model_data_pic_ppc[$item_id_sample];
                                                                                    $jmlrowpersample = 0;

                                                                                    foreach($sample_params as $item_id_param => $item_prm){
                                                                                        $jdwl_kmte = $model_data_pic_ppc[$item_id_sample][$item_id_param];
                                                                                        $jmlrowpersample = $jmlrowpersample + count($jdwl_kmte);
                                                                                    }

                                                                                    $idxsample_param = 0;
                                                                                    foreach($sample_params as $item_id_param => $item_prm){

                                                                                        $jdwl_kmte = $model_data_pic_ppc[$item_id_sample][$item_id_param];
                                                                                        $jmljdwl_kmte = count($jdwl_kmte);

                                                                                        $idxjdwl_kmte = 0;
                                                                                        foreach($jdwl_kmte as $item_jdwl_kmte){
                                                                                            $info1 = $item_jdwl_kmte['id_tr'];

                                                                                            echo '<tr>';

                                                                                            if( $idxsample_param == 0 && $idxjdwl_kmte == 0){
                                                                                                echo '<td rowspan="'.$jmlrowpersample.'" align="center" style="vertical-align: middle;">' . $iii++ . '.</td>';
                                                                                                echo '<td rowspan="'.$jmlrowpersample.'" style="vertical-align: middle;">' . $item_jdwl_kmte['nama_bahan'] . '</td>';
                                                                                                echo '<td rowspan="'.$jmlrowpersample.'" style="vertical-align: middle;">' . $item_jdwl_kmte['ket_sample'] . '</td>';
                                                                                            }else{

                                                                                            }

                                                                                            if( $idxjdwl_kmte == 0){
                                                                                                echo '<td rowspan="'.$jmljdwl_kmte.'" style="vertical-align: middle;">' . $item_jdwl_kmte['kriteria_uji'] . '</td>';
                                                                                            }else{

                                                                                            }

                                                                                            echo '<td style="vertical-align: middle;"><b>' . $item_jdwl_kmte['name'] . '</b> - '. $item_jdwl_kmte['nama_level'] .' </td>';
                                                                                            echo '<td style="vertical-align: middle;"><button type="button" id="' . $info1 . '" class="btn btn-danger btn_analis_del btn-sm"><i class="fa fa-trash"></i> Delete</button></td>';

                                                                                            echo '</tr>';

                                                                                            $idxjdwl_kmte++;
                                                                                        }

                                                                                        $idxsample_param++;
                                                                                    }
                                                                                }
                                                                            }
                                                                        }

																	?>
																</tbody>
															</table>
														</div>

													</p>
													@else

													<p class="card-text">
														<div class="table-responsive">
															<table id="example88" class="table table-bordered table-striped">
																<thead>
																	<tr>
																		<th style="text-align:center; width:4%">No.</th>
																		<th style="text-align:center; width:10%">Produk</th>
                                                                        <th style="text-align:center; width:10%">Keterangan</th>
																		<th style="text-align:center; width:15%">Parameter</th>
																		<th style="text-align:center; width:10%">Team Audit</th>
																	</tr>
																</thead>
																<tbody>
																	<?php
                                                                    $id_sample_sebelumnya = 0;
                                                                    $list_id_param_per_sample = [];

																	$i = 1;
																	if (!empty($parameter_uji)) {

                                                                        foreach ($parameter_uji as $i_) {
                                                                            $list_id_param_per_sample[$i_->id_sample][] = $i_->id;
                                                                        }

																		foreach ($parameter_uji as $indx => $h) {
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
                                                                            echo '<td style="vertical-align: middle;">' . $h->ket_sample . '</td>';
																			echo '<td style="vertical-align: middle;">' . $h->kriteria_uji . '</td>';
                                                                            if( $id_sample_sebelumnya != $h->id_sample){
                                                                                $str_id_params_persample = implode('|',$list_id_param_per_sample[$h->id_sample]);
																			    // echo '<td style="vertical-align: middle;"><button type="button" id="' . $info2 . '" class="btn btn-success btn_analis disabled"><i class="fa fa-check"></i> Pilih Team Audit</button></td>';
                                                                                echo '<td style="vertical-align: middle;"><button type="button" id="' . $str_id_params_persample . '" class="btn btn-success btn_analis disabled"><i class="fa fa-check"></i> Pilih Team Audit</button></td>';
                                                                            }else{
                                                                                echo '<td style="vertical-align: middle;"></td>';
                                                                            }
                                                                            $id_sample_sebelumnya = $h->id_sample;
                                                                            echo '</tr>';
																		}
																	}

																	?>
																</tbody>
															</table>
														</div>
													</p>
																										                                                                  <p class="card-text">
														{{-- <div class="table-responsive">
															<table id="example88" class="table table-bordered table-striped">											<thead>
																	<tr>
																		<th style="text-align:center; width:4%">No.</th>
																		<th style="text-align:center; width:10%">Parameter</th>
																		<th style="text-align:center; width:15%">Nama Team</th>
																		<th style="text-align:center; width:10%">Action</th>
																	</tr>
																</thead>
																<tbody>
																	<?php
																	// $i = 1;
																	// if (!empty($pic_ppc)) {
																	// 	foreach ($pic_ppc as $h) {
																	// 		$info1 = $h->id_tr;     echo '<tr>';
																	// 		echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
																	// 		echo '<td style="vertical-align: middle;">' . $h->kriteria_uji . '</td>';
																	// 		echo '<td style="vertical-align: middle;">' . $h->name . '</td>';
																	// 		echo '<td style="vertical-align: middle;"><button type="button" id="' . $info1 . '" class="btn btn-danger btn_analis disabled"><i class="fa fa-trash"></i> Delete</button></td>';
																	// 		echo '</tr>';
																	// 	}
																	// }


																	?>
																</tbody>
															</table>
														</div> --}}

                                                        <div class="table-responsive">
															<table id="example88" class="table table-bordered table-striped">
																<thead>
																	<tr>
																		<th style="text-align:center; width:4%">No.</th>
                                                                        <th style="text-align:center; width:10%">Produk</th>
                                                                        <th style="text-align:center; width:10%">Keterangan</th>
																		<th style="text-align:center; width:10%">Parameter</th>
																		<th style="text-align:center; width:15%">Nama Team</th>
																		<th style="text-align:center; width:10%">Action</th>
																	</tr>
																</thead>
																<tbody>
																	<?php

                                                                        if (!empty($pic_ppc)) {
                                                                            $model_data_pic_ppc = [];
                                                                            foreach($pic_ppc as $itemppc){
                                                                                $model_data_pic_ppc[$itemppc->id_sample][$itemppc->id_param][] = [
                                                                                    "nama_bahan" => $itemppc->nama_bahan,
                                                                                    "ket_sample" => $itemppc->ket_sample,
                                                                                    "id_tr" => $itemppc->id_tr,
                                                                                    "kriteria_uji" => $itemppc->kriteria_uji,
                                                                                    "user_id" => $itemppc->user_id,
                                                                                    "nama_level" => $itemppc->nama_level,
                                                                                    "name" => $itemppc->name,
                                                                                ];
                                                                            }

                                                                            if( count($model_data_pic_ppc) > 0 ){
                                                                                $iii = 1;
                                                                                foreach($model_data_pic_ppc as $item_id_sample => $item_ppc){

                                                                                    $sample_params = $model_data_pic_ppc[$item_id_sample];
                                                                                    $jmlrowpersample = 0;

                                                                                    foreach($sample_params as $item_id_param => $item_prm){
                                                                                        $jdwl_kmte = $model_data_pic_ppc[$item_id_sample][$item_id_param];
                                                                                        $jmlrowpersample = $jmlrowpersample + count($jdwl_kmte);
                                                                                    }

                                                                                    $idxsample_param = 0;
                                                                                    foreach($sample_params as $item_id_param => $item_prm){

                                                                                        $jdwl_kmte = $model_data_pic_ppc[$item_id_sample][$item_id_param];
                                                                                        $jmljdwl_kmte = count($jdwl_kmte);

                                                                                        $idxjdwl_kmte = 0;
                                                                                        foreach($jdwl_kmte as $item_jdwl_kmte){
                                                                                            $info1 = $item_jdwl_kmte['id_tr'];

                                                                                            echo '<tr>';

                                                                                            if( $idxsample_param == 0 && $idxjdwl_kmte == 0){
                                                                                                echo '<td rowspan="'.$jmlrowpersample.'" align="center" style="vertical-align: middle;">' . $iii++ . '.</td>';
                                                                                                echo '<td rowspan="'.$jmlrowpersample.'" style="vertical-align: middle;">' . $item_jdwl_kmte['nama_bahan'] . '</td>';
                                                                                                echo '<td rowspan="'.$jmlrowpersample.'" style="vertical-align: middle;">' . $item_jdwl_kmte['ket_sample'] . '</td>';
                                                                                            }else{

                                                                                            }

                                                                                            if( $idxjdwl_kmte == 0){
                                                                                                echo '<td rowspan="'.$jmljdwl_kmte.'" style="vertical-align: middle;">' . $item_jdwl_kmte['kriteria_uji'] . '</td>';
                                                                                            }else{

                                                                                            }

                                                                                            echo '<td style="vertical-align: middle;"><b>' . $item_jdwl_kmte['name'] . '</b> - '. $item_jdwl_kmte['nama_level'] .' </td>';
                                                                                            echo '<td style="vertical-align: middle;"><button type="button" id="' . $info1 . '" class="btn btn-danger btn_analis_del btn-sm disabled"><i class="fa fa-trash"></i> Delete</button></td>';

                                                                                            echo '</tr>';

                                                                                            $idxjdwl_kmte++;
                                                                                        }

                                                                                        $idxsample_param++;
                                                                                    }
                                                                                }
                                                                            }
                                                                        }

																	?>
																</tbody>
															</table>
														</div>
													</p>
													@endif

				@if($oto->huji == 1)
				 <p class="card-text" >
                <table id="example88" class="table table-bordered table-striped" style="display: none;">
					<thead><tr>
					<th style="text-align:center; width:4%">No.</th>
					<th style="text-align:center; width:30%">Parameter Uji</th>
					<th style="text-align:center; width:10%">Analis</th>
					<th style="text-align:center; width:10%">Hasil Uji</th>
				    <th style="text-align:center; width:20%">Action</th>
					</tr>
					</thead>
					<tbody>
						<?php
							$i =1;
								if (!empty($pic_ppc)) {
									foreach ($pic_ppc as $h) {
									//$info2 = $h->id_param;
									$info3 = $h->id_tr . 'Þ' . $h->user_id . 'Þ' . $h->id_pengajuan;

										if($h->hasil_analisa){
											echo '<tr>';
											echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
											echo '<td style="vertical-align: middle;">' . $h->kriteria_uji . '</td>';
											echo '<td style="vertical-align: middle;">' . $h->name . '</td>';
											echo '<td style="vertical-align: right;">' . $h->hasil_analisa . '</td>';
											echo '<td style="vertical-align: right;">';
											echo '<input type="hidden" id="ya_id" value="">';

											if ($h->st == 1) {
											echo '
											<button type="button" id="' . $info3 . '" class="btn btn-danger no_app" style="width : 95px; margin-top: 5px;"><i class="fa fa-trash-o"></i> Tolak</button>
											<button type="button" id="' . $info3 . '" class="btn btn-success ya_app" style="width : 95px; margin-top: 5px;"><i class="fa fa-check"></i> Terima</button>	</td>';
											}

											else {
											if ($h->st == 2 || $h->st == 4) {
											$stat = "Approve";
											} else if ($h->st == 3 || $h->st == 5) {
											$stat = "Reject";
											} else {
											$stat = "Menunggu Analis";
											}
											echo $stat;
											}
											echo '</tr>';
										}
									}

								}


						?>
					</tbody>
				</table>
                </p>
				@endif
								<div class="table-responsive">
								@if($next_urutan == 19)
									<button type="button" id="Evaluasi hasil pengujian" class="btn btn-success pull-left inputlamp"><i class="fa fa-upload fa-lg"></i> Upload Dokumen</button>
								@elseif($next_urutan == 29)
									<button type="button" id="Draft Sertifikat" class="btn btn-success pull-left inputlamp"><i class="fa fa-upload fa-lg"></i> Upload Dokumen</button>
								@elseif($next_urutan == 31)
									<button type="button" id="Sertifikat" class="btn btn-success pull-left inputlamp"><i class="fa fa-upload fa-lg"></i> Upload Dokumen</button>
								@endif
								<table id="example88" class="table table-bordered table-striped">
									<thead>
										<tr>
											<th style="text-align:center; width:4%">No.</th>
											<th style="text-align:center; width:80%">Nama Dokumen</th>
											<th style="text-align:center; width:80%">Nama Dokumen</th>
											<th style="text-align:center; width:80%">Keterangan</th>
											<th>Action</th>
										</tr>
									</thead>
									<tbody>
										<?php
										$i = 1;
										$total = 0;
										if (!empty($lampiran)) {
											foreach ($lampiran as $n) {
												$download = URL('sert/'.$n->file);
												echo '<tr>';
												echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
												echo '<td style="vertical-align: middle;">' . $n->dokumen . '</td>';
												echo '<td style="vertical-align: middle;">' . $n->file_name . '</td>';
												echo '<td style="vertical-align: middle;">' . $n->keterangan . '</td>';
												echo '<td style="vertical-align: middle;">';
												if($next_urutan == 19 && $user_id == $n->created_by && $n->dokumen == 'Evaluasi hasil pengujian'){
													echo '<button type="button" id="' . $n->id . '" class="btn btn-danger btn_del_dokumen"><i class="fa fa-trash"></i></button>';
												}elseif ($next_urutan == 29 && $user_id == $n->created_by && $n->dokumen == 'Draft Sertifikat') {
													echo '<button type="button" id="' . $n->id . '" class="btn btn-danger btn_del_dokumen"><i class="fa fa-trash"></i></button>';
												}elseif ($next_urutan == 31 && $user_id == $n->created_by && $n->dokumen == 'Sertifikat') {
													echo '<button type="button" id="' . $n->id . '" class="btn btn-danger btn_del_dokumen"><i class="fa fa-trash"></i></button>';
												}
												echo '<a href="'.$download.'" class="btn btn-success pull-left dlamp" target="_blank" ><i class="fa fa-download fa-lg"> </i></a>
												</td>';
												}
												echo '</tr>';
											}



										?>

									</tbody>
								</table>

												</td>
											</tr>



										</table><!--table-->
									</td>
								</tr>
								<tr>
									<td>
										@if(!empty($role_urutan))

											@if ($next_urutan == $role_urutan->urutan && $inbox->status < 3 && $no_berita_acara !='' )
												@if($next_urutan == '19')
													<div class="box-footer" style="height:30px; float:right;">
														<button type="button" class="btn btn-danger btn_rej" style="margin-left:390px;"><i class="glyphicon glyphicon-remove fa fa-times"></i> Reject</button>
														<button type="button" class="btn btn-warning btn_appr_maju_sekali"><i class="glyphicon glyphicon-remove fa fa-times"></i> Tidak Memenuhi Persyaratan</button>
														<button type="button" class="btn btn-success btn_appr_skip"><i class="fa fa-check"></i> Memenuhi Persyaratan</button>
													</div>
												@else
													<div class="box-footer" style="height:30px; float:right;">
														<button type="button" class="btn btn-danger btn_rej" style="margin-left:390px;"><i class="glyphicon glyphicon-remove fa fa-times"></i> Reject</button>
														<button type="button" class="btn btn-success btn_appr"><i class="fa fa-check"></i> Approve</button>
													</div>
												@endif
											@else
												<div class="box-footer" style="height:30px; float:right;">
													<button type="button" class="btn btn-danger btn_rej" style="margin-left:390px;"><i class="glyphicon glyphicon-remove"></i> Reject</button>
													<button type="button" class="btn btn-success btn_appr"><i class="fa fa-check"></i> Approve</button>
												</div>
											@endif
										@endif
									</td>
								</tr>
							</table><!--table-->
						</div>
					</form> <!--form-->
				</div>
			</div>
		</div> <!-- ./col-lg-9-->

		<div class="col-lg-3">
			<div class="card">
				<div class="card-header">
					<h5 class="m-0">HISTORY</h5>
				</div><!--./card-header-->
				<div class="card-body">
					<div class="table-responsive">
						<form name="frm_cat2" id="frm_cat2" method="post" class="form-horizontal" enctype="multipart/form-data" accept-charset="utf-8" autocomplete="off">
							<table class="table table-reponsive">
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


												echo	'<span class="text">' . $status_name . '' . $notes . '<br/>' . $date_point . '</span></li>';
												// echo '<span class="direct-chat-text"><b>'.ucwords($ph['nama_course']).'</b><br/>'.$date_point.'</span>';
												// echo '</div>';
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
													echo	'<span class="text">' . $status_name . ' : ' . $statuse . '</span></li>';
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
								@if (Session::get('_WLHU') > 0)
								@if ($next_urutan > 9)
								<tr class="header_kolom" style="display:none;">
									<th style="vertical-align: middle; text-align:left">PRINT HASIL </th>
								</tr>
								<tr style="display:none;">
									<td style='text-align:left;vertical-align:middle'>
											@if($status != 4 || $status != 2)
										<button type="button" class="btn btn-success" id="printlhu" style="margin-left:10px;">PRINT HASIL</button>
										@endif
									</td>
								</tr>
								@endif
								@endif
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
						</form>
					</div>
				</div><!--./card-body-->
			</div><!--./card-->
		</div><!-- ./col-lg-3-->
	<!-- </div>  ./col-lg-12 -->
</div><!-- ./row-->

<div class="modal fade" role="dialog" id="upload_dok">
          <div class="modal-dialog" style="width:800px">
            <div class="modal-content">
              <div class="modal-header">
			  <h4 class="modal-title"><strong>Upload </strong><strong id="judul-modal"></strong></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>
              </div>

		   <div class="modal-body">
		         <div class="row">
                	<div class="col-md-12">
					  <form method="post" id="upload_form" enctype="multipart/form-data">
						<div class="alert alert-danger print-error-msg" style="display:none">
						  <ul></ul>
						</div>

						 <input type="hidden" name="_token" value="{{ csrf_token() }}">
						 @if ($errors->any())
								<div class="alert alert-danger">
									<ul>
										@foreach ($errors->all() as $error)
											<li>{{ $error }}</li>
										@endforeach
									</ul>
								</div>
							@endif
						  <div class="form-group">

						  <input type="hidden" name="id_pengajuan" value ="{{@$id_pengajuan}}" class="form-control">
						   <label>File : (Max : 2 mb) (*Format File : jpeg,png,pdf,jpg,gif,svg)</label>
						  <input type="file" name="gambar" id="gambar" class="form-control" accept=".pdf, .png, .jpg, .jpeg, .gif, .svg" required>
						  <label>Keterangan</label>
						  <input type="text" name="doket" id="doket" class="form-control">
						  <input type="hidden" name="dokumen" id="dokumen" class="form-control">
						</div>

						<div class="form-group">
						  <button class="btn btn-success upload-image" type="submit">Upload</button>
						</div>
                      </form>
					  </div>
            </div>

		     </div>
              <div class="modal-footer">

              </div>
            </div>
            <!-- /.modal-content -->
          </div>
          <!-- /.modal-dialog -->
</div>



<div class="modal fade" role="dialog" id="confirm_del">
	<div class="modal-dialog" style="width:400px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Confirmation</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span></button>

			</div>

			<div class="modal-body">
				<h4 class="text-center">Apakah anda yakin untuk menghapusnya ? </h4>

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

<!-- Select2 -->
<script src="{{ url('lte/plugins/select2/js/select2.full.min.js') }}"></script>
<link href="{{ url('assets/datetimepicker/jquery.datetimepicker.css') }}" rel="stylesheet" type="text/css" />
<script src="{{ url('assets/datetimepicker/jquery.datetimepicker.js') }}"></script>
<script>
    function cekaudit(obj) {
        var idx = $(obj).parents().parents().index();
        console.log(idx);
        var id_analis2 = document.getElementsByName('id_analis[]');
        var tampungs = [];
        for (var i = 0; i < id_analis2.length; i++) {
            var a = id_analis2[i];
            tampungs.push(a.value);
        }

        // var nil = $(obj).val();
        // if(tampungs.filter(e => e == nil).length > 1) {
        //     alert('Team audit telah dipilih sebelumnya');
        //     $('#div_keterangan').children('div:eq('+(idx-1)+')').remove();
        //     return false;
        // }
    }

	$(document).ready(function() {
		var keterang = '<div class="form-group"><select name="id_analis[]" id="id_analis" class="form-control select2" onChange="cekaudit(this)"><option selected value="0" disabled>-- Pilih Team Audit --</option>';

		<?php if(!empty($analis)){ ?>
			<?php foreach($analis as $analisas){ ?>
				keterang += '<option value="<?= $analisas->id ?>"><?= $analisas->name ?> - <?= $analisas->nama_level ?></option>';
			<?php } ?>
		<?php } ?>

			keterang +='</select>	</div>  <div class="form-group"></div> <hr>';
		$('#tbh_keterangan').click(function(){

            let list_parameter_uji = @json($parameter_uji);
            let id_prm_ = $('#id_prm').val();
            let id_prms_ = id_prm_.split('|');
            // console.log(id_prms_);

            let list_param_per_sample = list_parameter_uji.filter(itemData =>
                id_prms_.includes(itemData.id.toString())
            );

            // console.log(list_param_per_sample);

            let name_level_param = {
                "Jasa perdiem untuk": "Lead Auditor|Auditor|Tim Penilai|PPC",
                "a) Auditor Kepala": "Lead Auditor",
                "b) Auditor": "Auditor",
                "c) Tenaga ahli": "Tim Penilai",
                "d) Petugas pengambil contoh": "PPC"
            };
            let jumlah_name_level_param = Object.keys(name_level_param).length;

            let general_param_ids = [];
            let user_levels_show = [];
            let sample_param_level = [];

            list_param_per_sample.forEach((itemData) => {

                let clean_kriteria_uji = itemData.kriteria_uji
                    .replace(/\s/g, "")
                    .toLowerCase();

                // console.log(clean_kriteria_uji);

                let idx_nlp = 1;

                for (let key in name_level_param) {

                    let clean_key = key.replace(/\s/g, "").toLowerCase();

                    // console.log("hasil dari " + itemData.id + " ke - "+ idx_nlp + " : " + (name_level_param.length == idx_nlp) +" dengan total "+ jumlah_name_level_param );

                    if (clean_kriteria_uji.includes(clean_key)) {

                        user_levels_show.push(name_level_param[key]);

                        if('Jasa perdiem untuk'.replace(/\s/g, "").toLowerCase() == clean_key ){
                            general_param_ids.push(itemData.id);
                        }else{
                            let level_k = name_level_param[key].replace(/\s/g, "").toLowerCase();
                            sample_param_level[level_k] = {
                                "id_sample" : itemData.id_sample,
                                "id_param" : itemData.id,
                                "nama_level" : name_level_param[key]
                            };
                        }

                        break; // keluar dari loop key
                    }

                    if(jumlah_name_level_param == idx_nlp ){
                        general_param_ids.push(itemData.id);
                    }

                    idx_nlp = idx_nlp + 1;
                }

            });

            // console.log(sample_param_level);
            // console.log(general_param_ids);
            // console.log(user_levels_show)


            var id_compnent_item_analis = Date.now() + Math.random().toString(16).slice(2);

            var keterang_ = '<div id="'+id_compnent_item_analis+'"> <div class="form-group row"> <div class="col-10"> <select name="id_analis[]" id="id_analis" class="form-control select2" onChange="cekaudit(this)"><option selected value="0" disabled>-- Pilih Team Audit --</option>';

            // <?php if(!empty($analis)){ ?>
            //     <?php foreach($analis as $analisas){ ?>
            //         // if (user_levels_show.includes("<?= $analisas->nama_level ?>")){
            //             keterang_ += '<option value="<?= $analisas->id ?>"><?= $analisas->name ?> - <?= $analisas->nama_level ?></option>';
            //         // }
            //     <?php } ?>
            // <?php } ?>

            let analis_ = @json($analis);
            // console.log(analis_);
            if( analis_.length > 0 ){
                analis_.forEach( (item_analis_) => {

                    let nama_level_analis = item_analis_.nama_level;
                    nama_level_analis = nama_level_analis.replace(/\s/g, "").toLowerCase();

                    for(i = 0 ; i < user_levels_show.length ; i++) {
                        let needed_level = user_levels_show[i].replace(/\s/g, "").toLowerCase();
                        let needed_level_caracter_length = needed_level.length;
                        // console.log("cek : "+ needed_level);
                        if(
                            needed_level == nama_level_analis.substring(0, needed_level_caracter_length) ||
                            (
                                needed_level == 'Lead Auditor|Auditor|Tim Penilai|PPC'.replace(/\s/g, "").toLowerCase()
                                // && needed_level.includes(nama_level_analis)
                            )
                        ){
                            // console.log("nah ketemu : "+ needed_level);
                            // // versi awal
                            // keterang_ += '<option value="'+ item_analis_.id + '">' + item_analis_.name + ' - ' + item_analis_.nama_level +'</option>';

                            let level_param_detail = sample_param_level[needed_level];
                            // console.log("cek ada gk ketika "+ needed_level)
                            // console.log(level_param_detail)
                            let addtional_param_ids = [];
                            if( level_param_detail != null ){
                                addtional_param_ids.push(level_param_detail.id_param);
                            }
                            addtional_param_ids = [...addtional_param_ids, ...general_param_ids];
                            addtional_param_ids = addtional_param_ids.join('|'); // array ke string | kalo string ke array str.split('|');
                            let param_ids_owned = addtional_param_ids;

                            keterang_ += '<option value="'+ item_analis_.id + "||" + param_ids_owned + '">' + item_analis_.name + ' - ' + item_analis_.nama_level +'</option>';
                            break;
                        }
                    }
                })
            }

			keterang_ +='</select></div> <div class="col-2"><button class="btn btn-danger btn-del-item-analis btn-sm" value="'+id_compnent_item_analis+'"><i class="fa fa-minus"></i></button></div>	</div>  <div class="form-group"></div> <hr></div>';

			const para = document.createElement("div");
            para.setAttribute("class", "dinamis_select_analis");
			html = keterang_.trim(); // Never return a space text node as a result
			para.innerHTML = html;
			document.getElementById("div_keterangan").appendChild(para);
			$('.select2').select2();
		});

         //Gunakan event delegation jika tombol berasal dari: AJAX, datatable, append()
        $(document).on("click", ".btn-del-item-analis", function(){
            // console.log("id component : "+ $(this).val() );
            let id_compnent_item_analis_ = $(this).val();
            $("#"+id_compnent_item_analis_).remove();
        });

		var date_now = '<?php echo date('d/m/Y'); ?>';
		//$('#tgl_mulai').val(date_now);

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

        var tanggal_saat_ini = new Date();
        tanggal_saat_ini.setDate(tanggal_saat_ini.getDate() + 1);

        var min_tgl_berakhir = new Date();
        min_tgl_berakhir.setDate(min_tgl_berakhir.getDate() + 1);

		$('#tgl_mulai_rapat').datetimepicker({
			dayOfWeekStart: 1,
			changeYear: false,
			timepicker: false,
			scrollInput: false,
			//format:'y-m-d',
			lang: 'en',
			// minDate: date_now
            minDate: tanggal_saat_ini
		});

         $("#tgl_mulai_rapat").change(() => {
            let _tgl_mulai_rapat = $('#tgl_mulai_rapat').val();

            var _min_tgl_berakhir = new Date( _tgl_mulai_rapat );
            $('#tgl_berakhir').val("")

            _min_tgl_berakhir.setDate(_min_tgl_berakhir.getDate() + 1);

            // $('#tgl_berakhir').datetimepicker('setOptions', {
            $('#tgl_berakhir_rapat').datetimepicker( {
                minDate: _min_tgl_berakhir
            });
        });

		$('#tgl_berakhir_rapat').datetimepicker({
			dayOfWeekStart: 1,
			changeYear: false,
			timepicker: false,
			scrollInput: false,
			//format:'d-m-Y',
			lang: 'en',
			// minDate: date_now
            minDate: min_tgl_berakhir
		});
       	$('.tambahjdw').click(function() {
			$('#modaljdw').modal({
				backdrop: 'static',
				keyboard: false
			});
			$('#modaljdw').modal('show');

		});
       	$('.tambahjdwrpt').click(function() {
			$('#modaljdwrpt').modal({
				backdrop: 'static',
				keyboard: false
			});
			$('#modaljdwrpt').modal('show');
			tambahjdwrpt
		});
	   	$('.tbh_jdw').click(function() {
			//alert('demo');
			var id = <?php echo $id_pengajuan; ?>;
			var url = "{{ URL('pengajuan/insertJDW') }}";
			var tgl_mulai = $('#tgl_mulai').val();
			var jml_hari = $('#jml_hari').val();
			var tgl_berakhir = $('#tgl_berakhir').val();

			var startDay = new Date(tgl_mulai);
			var endDay = new Date(tgl_berakhir);
			var millisecondsPerDay = 1000 * 60 * 60 * 24;
			var millisBetween = endDay.getTime() - startDay.getTime();
			var days = Math.round(millisBetween / millisecondsPerDay);
			days = days + 1;

            if(tgl_berakhir == '' || tgl_berakhir == null || endDay < startDay) {
                $("#err_text").html('<b>Jadwal Pulang,</b> Harap di isi dengan benar.');
                $("#danger-alert").fadeTo(2000, 500).slideUp(500, function() {
                    $("#danger-alert").alert('close');
                });
            } else {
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
    				url: url,
    				error: function(XMLHttpRequest) {
    					console.log(XMLHttpRequest)
    				},
    				success: function(response) {

    					if (response != 'taken') {

    						$('#frm_user').modal('hide');
    						$("#id_text").html('<b>Success,</b> Tambah Jadwal');
    						$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
    							$("#success-alert").alert('close');
    							location.reload();
    							$("#tbh_jdw").attr("disabled", false);
    						});
    					}
    				}
    			})
            }
		})
	   	$('.tbh_jdw_rpt').click(function() {
			//alert('demo');
			var id = <?php echo $id_pengajuan; ?>;
			var url = "{{ URL('pengajuan/insertJDWRPT') }}";
			var tgl_mulai = $('#tgl_mulai_rapat').val();
			var jml_hari = $('#jml_hari').val();
			var tgl_berakhir = $('#tgl_berakhir_rapat').val();

			var startDay = new Date(tgl_mulai);
			var endDay = new Date(tgl_berakhir);
			var millisecondsPerDay = 1000 * 60 * 60 * 24;
			var millisBetween = endDay.getTime() - startDay.getTime();
			var days = Math.round(millisBetween / millisecondsPerDay);
			days = days + 1;

            if(tgl_berakhir == '' || tgl_berakhir == null || endDay < startDay) {
                $("#err_text_rpt").html('<b>Jadwal Pulang,</b> Harap di isi dengan benar.');
                $("#danger-alert-rpt").fadeTo(2000, 500).slideUp(500, function() {
                    $("#danger-alert-rpt").alert('close');
                });
            } else {
        		$("#tbh_jdw_rpt").attr("disabled", true);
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
        			url: url,
        			error: function(XMLHttpRequest) {
        				console.log(XMLHttpRequest)
        			},
        			success: function(response) {

        				if (response != 'taken') {

        					$('#frm_user').modal('hide');
        					$("#id_text").html('<b>Success,</b> Tambah Jadwal');
        					$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
        						$("#success-alert").alert('close');
        						location.reload();
        						$("#tbh_jdw_rpt").attr("disabled", false);
        					});
        				}
        			}
        		})
            }
		})

$('.inputlamp').click(function(){
	//alert('01');
	$('#upload_dok').modal({
		backdrop: 'static',
		keyboard: false
	});
     $('#upload_dok').modal('show');
		var dokumen = $(this).get(0).id;
		$('#dokumen').val(dokumen);
		$('#judul-modal').text(dokumen);
    });
	 $('#upload_form').on('submit', function(event){
	   event.preventDefault();
	  var doket = $('#doket').val();
	  var id_pengajuan = "{{@$id_pengajuan}}";
	  var lk = "{{ URL('DataPengajuan4/view') }}/"+ id_pengajuan;
	  var file = $('#gambar2').val();
	  if(doket == '')
	  {
	  alert('Isi keterangan');
	  return false
	  }
	  if(file == '')
	  {
	  alert('File Tidak Boleh Kosong');
	  return false
	  }
	  var dt = $("#upload_form").serialize();
	  var formData = new FormData();
	  formData.append('id_pengajuan',id_pengajuan);
	  formData.append('gambar', document.querySelector('#gambar').files[0]);
	  $.ajax({
	   url:"{{route('Upload.storesert')}}",
	   method:"POST",
	   data:new FormData(this),
	   dataType:'JSON',
	   contentType: false,
	   cache: false,
	   processData: false,
	   success:function(data)
	   {
	    window.location = lk;
	   }
	  })
	 });

		$('.btn_analis').click(function() {
			var id_analis2 = 0;
			$('#modalana').modal({
				backdrop: 'static',
				keyboard: false
			});
			$('#modalana').modal('show');
			var val = $(this).get(0).id;
			var dt = val.split('Þ');
			$('#id_prm').val(dt[0]);

            let id_sample = $(this).data("id-sample");
            // console.log("id sample : "+ id_sample );
            $("#id_sample").val(id_sample);

            //hapus semua isi select pilihan team analis ketika pernah muncul agar daftarnya ke reset
            $(".dinamis_select_analis").remove();

		});

		$('.tbh_analis').click(function() {

			var url = "{{ URL('pengajuan4/updateanalis') }}";
			var id_pengajuan = "{{@$id_pengajuan}}";
			var id_analis2 = document.getElementsByName('id_analis[]');
			var id_prm = $('#id_prm').val();
            var id_prms = id_prm.split('|');
            var id_sample = $("#id_sample").val();

            // var tampungs = "";
            // for (var i = 0; i < id_analis2.length; i++) {
            //     var a = id_analis2[i];
            //     tampungs = tampungs + ((i > 0) ? "Þ " : "") + a.value;
            // }

            // if( id_prms.length == 1){
            //     $.ajax({
            //         data: {
            //             id: id_prm,
            //             id_analis: tampungs,
            //             id_pengajuan: id_pengajuan,
            //             _token: "{{ csrf_token() }}"
            //         },
            //         url: url,
            //         type: "POST",
            //         success: function(response) {
            //             $('#modalana').modal('hide');
            //             var status = 'diterima';

            //             $("#id_text").html('<b>Success,</b>seting analis ' + id_pengajuan + ' telah ' + status);
            //             $("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
            //                 $("#success-alert").alert('close');
            //                 location.reload();
            //             });
            //         },
            //         error: function(XMLHttpRequest) {
            //             console.log(XMLHttpRequest);
            //         }
            //     });

            // }else if( id_prms.length > 1){

            //     // disable
            //     $("#tbh_analis").prop("disabled", true);
            //     $("#loading_add_analis").html('<div style="padding:10px"><img src="<?php echo URL('assets/loading.gif'); ?>" alt="Please Wait"/> <span>Loading...</span></div>');

            //     let semuaIdx = id_prms.length - 1;

            //     id_prms.forEach((item, idx) => {

            //         $.ajax({
            //             data: {
            //                 id: item,
            //                 id_analis: tampungs,
            //                 id_pengajuan: id_pengajuan,
            //                 _token: "{{ csrf_token() }}"
            //             },
            //             url: url,
            //             type: "POST",
            //             success: function(response) {

            //                 if( idx == semuaIdx){
            //                     $('#modalana').modal('hide');
            //                     var status = 'diterima';

            //                     $("#id_text").html('<b>Success,</b>seting analis ' + id_pengajuan + ' telah ' + status);
            //                     $("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
            //                         $("#success-alert").alert('close');
            //                         location.reload();
            //                     });

            //                     // enable
            //                     $("#tbh_analis").prop("disabled", false);
            //                     $("#loading_add_analis").html('');
            //                 }
            //             },
            //             error: function(XMLHttpRequest) {
            //                 console.log(XMLHttpRequest);
            //             }
            //         });

            //     });
            // }

            // disable
            $("#tbh_analis").prop("disabled", true);
            $("#loading_add_analis").html('<div style="padding:10px"><img src="<?php echo URL('assets/loading.gif'); ?>" alt="Please Wait"/> <span>Loading...</span></div>');

            let semuaIdx = id_prms.length - 1;

            id_prms.forEach((item, idx) => {

                // let idAnalisAnalis = [];
                let strIdAnalisAnalis = "";
                let idxIdAnalisAnalis = 0;

                for (var i = 0; i < id_analis2.length; i++) {
                    var a = id_analis2[i].value;
                    let analisValueComponent = a.split('||'); // index 0 id analis, index 1 id params nya
                    let analisId = analisValueComponent[0];
                    let params = analisValueComponent[1] ?? [];
                    if( params.includes(item) ){
                        // idAnalisAnalis.push(analisId);
                        strIdAnalisAnalis = strIdAnalisAnalis + ((idxIdAnalisAnalis > 0) ? "Þ " : "") + analisId;
                        idxIdAnalisAnalis++;
                    }
                }

                // console.log("param : "+item+" analisnya "+ strIdAnalisAnalis);

                // let modelPost = {
                //     id: item,
                //     id_analis: strIdAnalisAnalis,
                //     id_pengajuan: id_pengajuan,
                //     id_sample: id_sample,
                //     _token: "{{ csrf_token() }}"
                // };
                // console.log(modelPost);

                $.ajax({
                    data: {
                        id: item,
                        id_analis: strIdAnalisAnalis,
                        id_pengajuan: id_pengajuan,
                        id_sample: id_sample,
                        _token: "{{ csrf_token() }}"
                    },
                    url: url,
                    type: "POST",
                    success: function(response) {

                        if( idx == semuaIdx){
                            $('#modalana').modal('hide');
                            var status = 'diterima';

                            $("#id_text").html('<b>Success,</b>seting analis ' + id_pengajuan + ' telah ' + status);
                            $("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
                                $("#success-alert").alert('close');
                                location.reload();
                            });

                            // enable
                            $("#tbh_analis").prop("disabled", false);
                            $("#loading_add_analis").html('');
                        }
                    },
                    error: function(XMLHttpRequest) {
                        console.log(XMLHttpRequest);
                    }
                });

            });

		});

		$('.ya_app').click(function() {

			var val = $(this).get(0).id;
			var dt = val.split('Þ');
			var id_prm = dt[0];
			var id_analis = dt[1];
			var id_pengajuan = dt[2];
			$("#ya_app").attr("disabled", true);

			var url2 = "{{ URL('pengajuan/inputhasil/update2') }}";

			$.ajax({
				data: {
					id: id_prm,
					st: 2,
					id_analis: id_analis,
					id_pengajuan: id_pengajuan,
					_token: "{{ csrf_token() }}"
				},
				url: url2,
				type: "POST",
				success: function(response) {
					var status = 'approved';
					$("#id_text").html('<b>Success,</b> Hasil uji ' + status);
					$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
						$("#success-alert").alert('close');
						location.reload();
						$("#ya_app").attr("disabled", false);
					});
				},
				error: function(XMLHttpRequest) {
					console.log(XMLHttpRequest);
				}
			});
		});

		$('.no_app').click(function() {
			var val = $(this).get(0).id;
			var dt = val.split('Þ');
			//alert(dt);
			var id_prm = dt[0];
			var id_analis = dt[1];
			var id_pengajuan = dt[2];

			var url = "{{ URL('pengajuan/inputhasil/update2') }}";
			$("#no_app").attr("disabled", true);
			$("#output2").html('<div style="padding:10px"><img src="<?php echo URL('assets/loading.gif'); ?>" alt="Please Wait"/> <span>Loading...</span></div>');
			$.ajax({
				data: {
					id: id_prm,
					st: 3,
					id_analis: id_analis,
					id_pengajuan: id_pengajuan,
					_token: "{{ csrf_token() }}"
				},
				url: url,
				type: "POST",
				success: function(response) {
					$('#confirm_appr').modal('hide');
					var status = 'Reject';
					$("#id_text").html('<b>Success,</b> Hasil uji ' + status);
					// $("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
					// 	$("#success-alert").alert('close');
					$("#no_app").attr("disabled", false);
					location.reload();
					// });
				},
				error: function(XMLHttpRequest) {
					console.log(XMLHttpRequest);
				}
			});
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

			$('.printlhu').click(function() {
				var opsi = $('input[name="opsiLayanan"]:checked').val();
				var kodesample = $('#kodesample').val();


				if (opsi == 2) {
					var id_pengajuan = "{{@$id_pengajuan}}";
					var url = "{{ URL('frm/hasil_uji2') }}/" + id_pengajuan + "/" + kodesample;
					window.open(url, '_blank');
				} else {
					var id_pengajuan = "{{@$id_pengajuan}}";
					var url = "{{ URL('form/hasil_uji') }}/" + id_pengajuan;
					window.open(url, '_blank');
				}
			});


		});
		$('#printlhu2').click(function() {
			var akses = "{{$akses}}";
			var id_pengajuan = "{{@$id_pengajuan}}";

			var url = "{{ URL('form/hasil_uji') }}/" + id_pengajuan;
			//var url 			= "/sippt-bppi/form/hasil_uji/"+id_pengajuan;
			window.open(url, '_blank');
		});


		$("#success-alert").hide();
		$('.btn_appr').click(function() {
			var urutan = <?php echo $next_urutan; ?>;
			var file_lhu = <?php echo $file_lhu; ?>;
			var cek_ngaudit = <?php echo isset($cek_ngaudit->id)? $cek_ngaudit->id : 0; ?>;

			if (cek_ngaudit != 0) {
				// alert('1 Param 1 Lead Auditor, 1 Auditor, 1 Tim Penilai');
                let unavailable = @json($level_unavailable_in_param);
                alert("Sampel "+ unavailable[0].sample + " " + unavailable[0].ket_sample + " pada param "+ unavailable[0].param +" harus memilih "+ unavailable[0].level +" dahulu");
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
		$('.btn_rej').click(function() {
			$('#confirm_rej').modal({
				backdrop: 'static',
				keyboard: false
			});

			$("#confirm_rej").modal('show');
		});
		$('.btn_appr_maju_sekali').click(function() {
			var urutan = <?php echo $next_urutan; ?>;
			var file_lhu = <?php echo $file_lhu; ?>;
			var cek_ngaudit = <?php echo isset($cek_ngaudit->id)? $cek_ngaudit->id : 0; ?>;

			if (cek_ngaudit != 0) {
				alert('1 Param 1 Lead Auditor, 1 Auditor, 1 Tim Penilai');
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
		$('.btn_appr_skip').click(function() {
			var urutan = <?php echo $next_urutan; ?>;
			var file_lhu = <?php echo $file_lhu; ?>;
			var cek_ngaudit = <?php echo isset($cek_ngaudit->id)? $cek_ngaudit->id : 0; ?>;

			if (cek_ngaudit != 0) {
				alert('1 Param 1 Lead Auditor, 1 Auditor, 1 Tim Penilai');
				return false;
			} else {


				$('#confirm_appr_skip').modal({
					backdrop: 'static',
					keyboard: false
				});
				$('.next_approver_error').text('');
				$("#confirm_appr_skip").modal('show');
				//alert(file_lhu);
			}
			//$("#yes_app").attr("disabled", true);

		});

		$('.yes_app').click(function() {
			var id = <?php echo $id_pengajuan; ?>;
			var nilai = 3;
			var urutan = <?php echo $next_urutan; ?>;
			var role = <?php echo $next_role; ?>;
			var id_jenis_pengujian = <?php echo $id_jenis_pengujian; ?>;
			var jml_approver = <?php echo $jml_approver; ?>;
			var note = $('#note').val();

			var jml_st = <?php echo $jml_st; ?>;
			var jml_rjt = <?php echo $jml_rjt; ?>;

			// if (jml_st > 0) {
			// 	alert('Hasil uji belum selesai, pilih approve atau reject');
			// 	$('#confirm_appr').modal('hide');
			// 	return false
			// }

			// if (jml_rjt > 0) {
			// 	alert("Ada hasil uji yang di reject,klik reject agar kembali ke tahap sebelumnya");
			// 	$('#confirm_appr').modal('hide');
			// 	return false
			// }


			var approver = [];
			var id_satker = <?php echo $id_satker; ?>;
			var ada = "{{$jml_next}}";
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

		$('.yes_app_skip').click(function() {
			var id = <?php echo $id_pengajuan; ?>;
			var nilai = 4;
			var urutan = <?php echo $next_urutan; ?>;
			var role = <?php echo $next_role; ?>;
			var id_jenis_pengujian = <?php echo $id_jenis_pengujian; ?>;
			var jml_approver = <?php echo $jml_approver; ?>;
			var note = $('#note').val();

			var jml_st = <?php echo $jml_st; ?>;
			var jml_rjt = <?php echo $jml_rjt; ?>;

			// if (jml_st > 0) {
			// 	alert('Hasil uji belum selesai, pilih approve atau reject');
			// 	$('#confirm_appr_skip').modal('hide');
			// 	return false
			// }

			// if (jml_rjt > 0) {
			// 	alert("Ada hasil uji yang di reject,klik reject agar kembali ke tahap sebelumnya");
			// 	$('#confirm_appr_skip').modal('hide');
			// 	return false
			// }


			var approver = [];
			var id_satker = <?php echo $id_satker; ?>;
			var ada = "{{$jml_next}}";
			$.each($("input[name='approver_skip[]']:checked"), function() {
				approver.push($(this).val());
			});
			$('.next_approver_error').text('');
			if (approver.length == 0 && ada > 0) {
				$('.next_approver_error').text('Tidak ada approver yang dipilih');
				return false;
			}
			$("#yes_app_skip").attr("disabled", true);
			$("#output_skip").html('<div style="padding:10px"><img src="<?php echo URL('assets/loading.gif'); ?>" alt="Please Wait"/> <span>Loading...</span></div>');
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
					$('#confirm_appr_skip').modal('hide');
					var status = 'approved';
					$("#output_skip").html('');
                    $("#sukses_text").html('<b>Success,</b> Pengajuan telah di ' + status);
                    $("#sukses-alert").fadeTo(2000, 500).slideUp(500, function() {
                        $("#sukses-alert").alert('close');
                        location.reload();
                        $("#yes_app_skip").attr("disabled", false);
                    });
				},
				error: function(XMLHttpRequest) {
					console.log(XMLHttpRequest);
				}
			});
		});

		$('.btn_analis_del').click(function() {
			$('#confirm_del').modal({
				backdrop: 'static',
				keyboard: false
			});
			$('#confirm_del').modal('show');
			var id = $(this).get(0).id;

			$('.yes_del').click(function() {

				var url = "{{ URL('analis/deleteParamByIdParam') }}";

				$.ajax({
					data: {
						id: id,
						_token: "{{ csrf_token() }}"
					},
					url: url,
					type: "POST",
					success: function(response) {
						$('#confirm_del').modal('hide');
						var status = 'dihapus';

						$("#id_text").html('<b>Success,</b>Audit telah ' + status);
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

    });

	$('.btn_del_dokumen').click(function() {
			$('#confirm_del').modal({
				backdrop: 'static',
				keyboard: false
			});
			$('#confirm_del').modal('show');
			var id = $(this).get(0).id;

			$('.yes_del').click(function() {

				var url = "{{ URL('dokumen/deleteById') }}";

				$.ajax({
					data: {
						id: id,
						_token: "{{ csrf_token() }}"
					},
					url: url,
					type: "POST",
					success: function(response) {
						$('#confirm_del').modal('hide');
						var status = 'dihapus';

						$("#id_text").html('<b>Success,</b>Audit telah ' + status);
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
</script>
@endsection
