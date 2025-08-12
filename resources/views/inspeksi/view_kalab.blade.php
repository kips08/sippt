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
</style>

<?php
$jml_sample  = !empty($pengajuan->qty_pengujian) ? (int) $pengajuan->qty_pengujian : 0;
$rupiah 	= 'Rp ' . number_format($total_bayar, 0, ',', '.');
$survey = !empty($oto->survey) ? $oto->survey   : 0;
?>
<div class="modal fade" role="dialog" id="modalana">
	<div class="modal-dialog" style="width:370px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Tambah Team Pengajar</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span></button>

			</div>

			<div class="modal-body">
				<select name="id_analis" id="id_analis" class="form-control">
					<option selected value="0" disabled>-- Pilih Team Pengajar --</option>
					@if(!empty($analis))
					@foreach($analis as $analis)
					<option value="{{$analis->id}}"> {{$analis->id}} - {{$analis->name}}</option>
					@endforeach
					@endif
				</select>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-warning tbh_analis" id="tbh_analis">Tambah Team Pengajar</button>
			</div>
		</div>
	</div>
</div>
<div class="modal fade" role="dialog" id="modaljdw">
	<div class="modal-dialog" style="width:370px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Tambah Jadwal Pengambilan Sample</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span></button>

			</div>

			<div class="modal-body">

                <div class='alert alert-danger alert-dismissable' id="danger-alert" style="display: none;">
                    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
                    <div id="err_text"><b>Error</b></div>
                </div>
                
				<label>Pilih Petugas PPC</label>
				<select name="id_ppc2" id="id_ppc2" class="form-control">
					<option selected value="0">-- Pilih PPC --</option>
					@if(!empty($jdwl))
					@foreach($jdwl as $ppc)
					<option id="{{$ppc->id_ppc}}" value="{{$ppc->id_ppc}}">{{$ppc->nama_bahan}} - {{$ppc->name}}</option>
					@endforeach
					@endif
				</select>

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
<?php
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
$jml_st		= DB::table('tbl_uji_parameter')->select(DB::raw('count(id) as count'))
	->where('id_pengajuan', $id_pengajuan)
	->Where('st', 1)
	->get();
$jml_st = $jml_st[0]->count;
$jml_rjt	= DB::table('tbl_uji_parameter')->select(DB::raw('count(id) as count'))->where('id_pengajuan', $id_pengajuan)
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

//echo $oto->analis;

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

											<tr style="vertical-align:middle;">
												<td width="22%" align="right" class="form-control-label"><label>Tipe Order</label> </td>
												<td width="2%" class="form-control-label"><label> :</label></td>
												<td class="form-control-label">
													<label style="color:#3A3838; font-weight:500;">{{ $pengajuan->type_bayar }}</label>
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
													<label style="color:#3A3838; font-weight:500;">

														<?php echo $jns_pengujian; ?>/<?php echo $pengajuan->ket_jns_pengujian;?></label>
												</td>
											</tr>
                                     
																     
											<tr style="vertical-align:middle;">
												<td colspan="3" align="right" class="form-control-label">
													@if($oto->analis == 1)
													<p class="card-text">
														<div class="table-responsive">
															<table id="example88" class="table table-bordered table-striped">
																<thead>
																	<tr>
																		<th style="text-align:center; width:4%">No.</th>
																		<th style="text-align:center; width:10%">Produk Pelatihan</th>
																		<th style="text-align:center; width:15%">Metode Pelatihan</th>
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
																			echo '<td style="vertical-align: middle;"><button type="button" id="' . $info2 . '" class="btn btn-success btn_analis"><i class="fa fa-check"></i> Pilih Team Pengajar</button></td>';	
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
															<table id="example88" class="table table-bordered table-striped">															
																<thead>
																	<tr>
																		<th style="text-align:center; width:4%">No.</th>
																		<th style="text-align:center; width:10%">Metode Pelatihan</th>
																		<th style="text-align:center; width:15%">Nama Pengajar</th>
																		<th style="text-align:center; width:10%">Action</th>	
																	</tr>
																</thead>
																<tbody>
																	<?php
																	$i = 1;
																	if (!empty($pic_ppc)) {
																		foreach ($pic_ppc as $h) {
																			$info1 = $h->id_tr;     echo '<tr>';
																			echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
																			echo '<td style="vertical-align: middle;">' . $h->kriteria_uji . '</td>';
																			echo '<td style="vertical-align: middle;">' . $h->name . '</td>';
																			echo '<td style="vertical-align: middle;"><button type="button" id="' . $info1 . '" class="btn btn-danger btn_analis"><i class="fa fa-trash"></i> Delete</button></td>';	
																			echo '</tr>';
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
																		<th style="text-align:center; width:10%">Produk Pelatihan</th>
																		<th style="text-align:center; width:15%">Metode Pelatihan</th>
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
																			echo '<td style="vertical-align: middle;"><button type="button" id="' . $info2 . '" class="btn btn-success btn_analis disabled"><i class="fa fa-check"></i> Pilih Team Pengajar</button></td>';	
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
															<table id="example88" class="table table-bordered table-striped">											<thead>
																	<tr>
																		<th style="text-align:center; width:4%">No.</th>
																		<th style="text-align:center; width:10%">Metode Pelatihan</th>
																		<th style="text-align:center; width:15%">Nama Team</th>
																		<th style="text-align:center; width:10%">Action</th>	
																	</tr>
																</thead>
																<tbody>
																	<?php
																	$i = 1;
																	if (!empty($pic_ppc)) {
																		foreach ($pic_ppc as $h) {
																			$info1 = $h->id_tr;     echo '<tr>';
																			echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
																			echo '<td style="vertical-align: middle;">' . $h->kriteria_uji . '</td>';
																			echo '<td style="vertical-align: middle;">' . $h->name . '</td>';
																			echo '<td style="vertical-align: middle;"><button type="button" id="' . $info1 . '" class="btn btn-danger btn_analis disabled"><i class="fa fa-trash"></i> Delete</button></td>';	
																			echo '</tr>';
																		}
																	}


																	?>
																</tbody>
															</table>
														</div>
													</p>	
													@endif
												</td>
											</tr>
											
											

										</table><!--table-->
									</td>
								</tr>
								
			<tr style="background-color:#ddd!important">
			<td colspan="3" align="left" class="form-control-label">
			Hasil Evaluasi
			</td>
			</tr>	
											
					<tr style="vertical-align:middle;">
						<td width="100%" align="right" colspan="3" class="form-control-label">

							@if($oto->huji == 1)
							<p class="card-text">
								<div class="table-responsive">
									<table id="example88" class="table table-bordered table-striped">
										<thead>
											<tr>
												<th style="text-align:center; width:4%">No.</th>
												<th style="text-align:center; width:10%">Kode Produk</th>					
												<th style="text-align:center; width:10%">Nama Team</th>
												<th style="text-align:center; width:15%">Nilai</th>
												
											</tr>
										</thead>
										<tbody>
											<?php
											$i = 1;
											if (!empty($parameter_uji)) {
												foreach ($parameter_uji as $h) {
													$info2 = $h->id_param;
													if($h->st == 2)
													{
													$status = "Approve";
													}
													else if($h->st == 3)
													{
													$status = "Reject";
													}
													else
													{
													$status = "Update Analis";
													}

													echo '<tr>';
													echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
													echo '<td style="vertical-align: middle;">'.$h->kode_sample . '</td>';
													echo '<td style="vertical-align: middle;">'.$h->name.'</td>';
													echo '<td style="vertical-align: right;">';										
										             if ($h->st == 0 || $h->st == 3 || $h->st == 1)
										             {
													 echo '<input type="text" id="hasil'.$h->id.'" name="hasil'.$h->id.'" class="form-control" value="'.$h->hasil_analisa.'">'; 														 
													 }else
													 {
														echo $h->hasil_analisa;		 
													 }
										             
													
										echo '</td>';																						
													
										echo '</tr>';
									}
									}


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
								<tr>
									<td>
										@if(!empty($role_urutan))

										@if ($next_urutan == $role_urutan->urutan && $inbox->status < 3 && $no_berita_acara !='' ) 
										<div class="box-footer" style="height:30px; float:right;">
											<button type="button" class="btn btn-danger btn_rej" style="margin-left:390px;"><i class="glyphicon glyphicon-remove fa fa-times"></i> Reject</button>
											<button type="button" class="btn btn-success btn_appr"><i class="fa fa-check"></i> Approve</button>
										</div>
										@else
										<div class="box-footer" style="height:30px; float:right;">
											<button type="button" class="btn btn-danger btn_rej" style="margin-left:390px;"><i class="glyphicon glyphicon-remove"></i> Reject
											</button>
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
								<tr class="header_kolom">
									<th style="vertical-align: middle; text-align:left">PRINT HASIL </th>
								</tr>
								<tr>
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

<link href="{{url('assets/datetimepicker/jquery.datetimepicker.css')}}" rel="stylesheet" type="text/css" />
<script src="{{url('assets/datetimepicker/jquery.datetimepicker.js')}}"></script>
<script>
	$(document).ready(function() {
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


		$('.btn_analis').click(function() {
			var id_analis2 = 0;
			$('#modalana').modal({
				backdrop: 'static',
				keyboard: false
			});
			$('#modalana').modal('show');
			var val = $(this).get(0).id;
			var dt = val.split('Þ');
			var id_prm = dt[0];
			var id_pengajuan = dt[1];
			//alert(dt);
			
			$('.tbh_analis').click(function() {

				var url = "{{ URL('pengajuan4/updateanalis') }}";
				var id_pengajuan = "{{@$id_pengajuan}}";
				var id_analis2 = $("[name='id_analis'] option:selected").val();

				$.ajax({
					data: {
						id: id_prm,
						id_analis: id_analis2,
						id_pengajuan: id_pengajuan,
						_token: "{{ csrf_token() }}"
					},
					url: url,
					type: "POST",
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
			});

		});

		$('.ya_app').click(function() {

			var val = $(this).get(0).id;
			var dt = val.split('Þ');
			var id_prm = dt[0];
			var id_analis = dt[1];
			var id_pengajuan = dt[2];
			$("#ya_app").attr("disabled", true);

			var url2 = "{{ URL('pengajuan/inputhasil/update') }}";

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

			var url = "{{ URL('pengajuan/inputhasil/update') }}";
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
					$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
						$("#success-alert").alert('close');
						location.reload();
						$("#no_app").attr("disabled", false);
					});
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

			// if (urutan == 23 && file_lhu == 0) {
				// alert('Upload LHU yang sudah di tanda tangan');
				// return false;
			// } else {


				$('#confirm_appr').modal({
					backdrop: 'static',
					keyboard: false
				});
				$('.next_approver_error').text('');
				$("#confirm_appr").modal('show');
				//alert(file_lhu);
		//	}
			//$("#yes_app").attr("disabled", true);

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

			var jml_st = <?php echo $jml_st; ?>;
			var jml_rjt = <?php echo $jml_rjt; ?>;

			// if (jml_st > 0) {
				// alert('Hasil uji belum selesai, pilih approve atau reject');
				// $('#confirm_appr').modal('hide');
				// return false
			// }

			// if (jml_rjt > 0) {
				// alert("Ada hasil uji yang di reject,klik reject agar kembali ke tahap sebelumnya");
				// $('#confirm_appr').modal('hide');
				// return false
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

	
});
</script>
@endsection