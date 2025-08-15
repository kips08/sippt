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
		padding: 5px;
	}
</style>

<?php
$jml_sample  	= !empty($pengajuan->qty_pengujian) ? $pengajuan->qty_pengujian : 0;
$rupiah 		= 'Rp ' . number_format($total_bayar, 0, ',', '.');
?>

<div class="modal fade" role="dialog" id="modalcetak">
	<div class="modal-dialog" style="width:300px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Cetak Barcode Kode Sample</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span></button>
			</div>

			<div class="modal-body">
				<input type="hidden" id="id_sample" name="id_sample">
				<label>Pilih Jumlah</label>
				<select name="jml" id="jml" class="form-control">

					<option id="1" value="1">1</option>
					<option id="2" value="2">2</option>
					<option id="3" value="3">3</option>
					<option id="4" value="4">4</option>
					<option id="5" value="5">5</option>
					<option id="6" value="6">6</option>
					<option id="7" value="7">7</option>
					<option id="8" value="8">8</option>
					<option id="9" value="9">9</option>
					<option id="10" value="10">10</option>
					<option id="11" value="1">12</option>
					<option id="12" value="12">12</option>
					<option id="13" value="13">13</option>
					<option id="14" value="14">14</option>
					<option id="15" value="13">15</option>
				</select>


			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-warning cetkkode2" id="cetakkode2">Cetak</button>
			</div>
		</div>
		<!-- /.modal-content -->
	</div>
	<!-- /.modal-dialog -->
</div>

<div class="modal fade" role="dialog" id="modallab">
	<div class="modal-dialog" style="width:370px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Tambah Laboratorium</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span></button>
			</div>
			<div class="modal-body">
				<label>Pilih Produk Sertifikasi</label>
				<select name="id_sample" id="id_sample" class="form-control">
					@if(!empty($sample2))
					<option selected value="0">-- Pilih Produk --</option>
					@foreach($sample2 as $sp)
					<option id="{{$sp->id_sample}}" value="{{$sp->id_sample}}">{{$sp->nama_bahan}} | {{$sp->ket_sample}}</option>
					@endforeach
					@endif
				</select>

				<label>Pilih Laboratorium</label>
				<select name="id_lab" id="id_lab" class="form-control">
					@if(!empty($lab))
					<option selected value="0">-- Pilih Laboratorium --</option>
					@foreach($lab as $lab)
					<option id="{{$lab->id_lab}}" value="{{$lab->id_lab}}">{{$lab->nama_lab}}</option>
					@endforeach
					@endif
				</select>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-warning tbh_lab" id="tbh_lab">Tambah</button>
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

<div class="modal fade" role="dialog" id="modalsert">
	<div class="modal-dialog" style="width:370px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Tentukan Biaya Sertifikat</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span></button>

			</div>

			<div class="modal-body">
				<label>Biaya Sertifikat</label>
				<input type="number" name="bsert" id="bsert" class="form-control">

			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-warning tbh_sert" id="tbh_sert">Update</button>
			</div>
		</div>
		<!-- /.modal-content -->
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
				<label>Jadwal Mulai</label>
				<input type="text" id="tgl_mulai" name="tgl_mulai" class="form-control">
				<label>Jadwal Selesai</label>
				<input type="text" id="tgl_berakhir" name="tgl_berakhir" class="form-control">

			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-warning tbh_jdw" id="tbh_jdw">Save</button>
			</div>
		</div>
	</div>

</div>
<div class="modal fade" role="dialog" id="modalspm">
	<div class="modal-dialog" style="width:370px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Standar Pelayanan Minimal (SPM)</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span></button>

			</div>

			<div class="modal-body">				
				<input type="number" name="jml_spm" id="jml_spm" class="form-control">

			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-warning tbh_spm" id="tbh_spm">Update</button>
			</div>
		</div>
		<!-- /.modal-content -->
	</div>
</div>

<div class="modal fade" role="dialog" id="modalnamattd">
	<div class="modal-dialog" style="width:370px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Tentukan Nama Penandatangan Penawaran</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span></button>
			</div>

			<div class="modal-body">
				<label>Nama Penandatangan</label>
				<input type="text" name="nama_ttd_penawaran" id="nama_ttd_penawaran" class="form-control" value="{{$pengajuan->nama_ttd_penawaran}}">

			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-warning save_nama_ttd_penawaran">Update</button>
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

<div class="modal fade" role="dialog" id="confirm_bayar">
	<div class="modal-dialog" style="width:500px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Pembayaran</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span></button>

			</div>

			<div class="modal-body">
				<div class="row">
					<div class="col-md-12">
						<tr>
							<td>

								<h4 class="text-center text_warning">Terima Sebesar <strong>{{$rupiah}} untuk pembayaran</strong> pengajuan ini ?<br>Berikut daftar Sample yang diajukan :</h4>

							</td>
						</tr>
					</div>
				</div>

				<div class="row">
					<div class="col-md-12">
						<tr>
							<td>
								<table id="example88" class="table table-bordered table-striped">
									<thead>
										<tr>
											<th style="text-align:center; width:4%">No.</th>
											<th style="text-align:center; width:33%">Keterangan</th>
											<th style="text-align:center; width:37%">Jumlah</th>

										</tr>
									</thead>
									<tbody>
										<?php
										$i = 1;
										if (!empty($sample)) {
											foreach ($sample as $h) {
												$tgl = date("d-M-y H:i", strtotime($h->created_at));
												//$info = $n->id.'Þ'.$n->id_pengajuan.'Þ'.$n->id_parameter_uji.'Þ'.$n->kriteria_uji.'Þ'.$n->tarif_kriteria_uji;

												//if($h->total_bayar > 0){
												echo '<tr>';
												echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
												echo '<td style="vertical-align: middle;">' . $h->nama_bahan . '</td>';
												echo '<td style="vertical-align: middle;">' . $h->total_bayar . '</td>';
												echo '</tr>';
												//}
											}
										}

										?>
									</tbody>
								</table>
							</td>
						</tr>
					</div>
				</div>
			</div>


			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-warning bayar">Yes</button>
			</div>
		</div>
		<!-- /.modal-content -->
	</div>
	<!-- /.modal-dialog -->
</div>


<div class="modal fade" role="dialog" id="gen_kode2">
	<div class="modal-dialog" style="width:370px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Generate Kode Sample</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span></button>

			</div>

			<div class="modal-body">
				<h4 class="text-center text_warning">Generate Kode dalam proses</h4>
			</div>
		</div>
		<!-- /.modal-content -->
	</div>
	<!-- /.modal-dialog -->
</div>


<div class="modal fade" role="dialog" id="gen_kode">
	<div class="modal-dialog" style="width:370px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Generate Kode Sample</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span></button>

			</div>

			<div class="modal-body">
				<h4 class="text-center text_warning">Generate Kode dengan Nomor Dibawah? (Mohon Dicek Jumlah Fisik Sample yang Diterima!)</h4>

				<input type="hidden" name="no_sample2" id="no_sample2" style="width:84%;" value="">
			</div>

		</div>
		<!-- /.modal-content -->
	</div>
	<!-- /.modal-dialog -->
</div>


<div class="modal fade" role="dialog" id="updateba">
	<div class="modal-dialog" style="width:450px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Generate Nomor Order</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span></button>

			</div>



			<div class="modal-body">
				<h4 class="text-center text_warning"></h4>
				<h4><label id="no_berita_acar">XXXXXX</label></h4>
				<input type="hidden" name="no_berita_acara" id="no_berita_acara" style="width:84%;" value="">
			</div>



			<div class="modal-footer">
				<button type="button" class="btn btn-warning updateBA">Update</button>
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>

			</div>
		</div>
		<!-- /.modal-content -->
	</div>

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
$jml_ppc = !empty($pengajuan->jml_ppc) ? $pengajuan->jml_ppc : '-';
$alamat_company_biaya = !empty($pengajuan->alamat_company_biaya) ? $pengajuan->alamat_company_biaya : '-';
$company_laporan = !empty($pengajuan->company_laporan) ? $pengajuan->company_laporan : '-';
$alamat_company_laporan = !empty($pengajuan->alamat_company_laporan) ? $pengajuan->alamat_company_laporan : '-';
$pernyataan_perubahan = !empty($pengajuan->pernyataan_perubahan) && (int) $pengajuan->pernyataan_perubahan > 0 ? 'checked' : '';
$pernyataan_setuju = !empty($pengajuan->pernyataan_setuju) && (int) $pengajuan->pernyataan_setuju > 0 ? 'checked' : '';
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
$jmlhari = !empty($pengajuan->jml_hari) ? $pengajuan->jml_hari : 0;
$bsert = !empty($pengajuan->bsert) ? $pengajuan->bsert : 0;
$updated_at = date("d-M-y H:i", strtotime($pengajuan->updated_at));
$role_urutan = DB::table('tbl_approval')->select('urutan')->where('id_jns_uji', $id_jenis_pengujian)->where('role_id', Session::get('_ROLEID'))->where('id_satker', $id_satker)->whereNull('deleted_at')->where('urutan', $next_urutan)->first();
$inbox		= DB::table('tbl_inbox')->where('id_pengajuan', $id_pengajuan)->where('role', Session::get('_ROLEID'))->where('urutan', $next_urutan)->first();
$next = DB::table('tbl_approval')->select(DB::raw('min(urutan) as urutan'))->where([['deleted_at', null], ['id_jns_uji', $id_jenis_pengujian], ['urutan', '>', $next_urutan]])->where('id_satker', $id_satker)->orderBy('urutan', 'ASC')->first();
$jml_next = !empty($next->urutan) ? $next->urutan : 0;

$type = !empty($pengajuan->type) ? $pengajuan->type : '';
$type_bayar = !empty($pengajuan->type_bayar) ? $pengajuan->type_bayar : '';

$kode_satker	   = DB::table('tbl_satuankerja')->where('id_satker',  $id_satker)->first();
$kode_uji		   = DB::table('tbl_jns_uji')->where('id_pengujian',  $id_jenis_pengujian)->first();
$kode_ba = DB::table('tbl_uji_kalibrasi')
	// ->select(DB::raw('max(substr(no_berita_acara,15,6)) as no_berita_acara'))
	->select(DB::raw(
					"max(case when (
							select LENGTH(max(substr(no_berita_acara,15)))  
							from `tbl_uji_kalibrasi` 
							where `id_satker` = 4 
							and DATE_FORMAT(created_at, '%Y') = DATE_FORMAT(NOW(), '%Y')
							and `no_berita_acara` is not null limit 1) = 6 
					then
						substr(no_berita_acara,15) 
					else 
						case when 
							(LENGTH(substr(no_berita_acara,17))) = 6
						then
							substr(no_berita_acara,17)
						ELSE 
							0
						end
					end) as no_berita_acara"
					)
			)
	->where('id_satker',  $id_satker)
	->whereRaw("DATE_FORMAT(created_at, '%Y') = DATE_FORMAT(NOW(), '%Y')")
	->whereNotNull('no_berita_acara')->first();
$kode_ba =  !empty($kode_ba->no_berita_acara) ? $kode_ba->no_berita_acara : 0;

$kode_sample	= DB::table('tbl_uji_sample')->where('sample_satker',  $id_satker)->whereNotNull('kode_sample')->latest('id_sample')->first();
$kode_lhu		= DB::table('tbl_uji_sample')->where('sample_satker',  $id_satker)->whereNotNull('kode_lhu')->latest('kode_lhu')->first();

$kode_satker = $kode_satker->kode_satker;
$kode_uji = !empty($kode_uji->kode_uji) ? $kode_uji->kode_uji : 0;


$kode_type = !empty($pengajuan->type) ? $pengajuan->type : 00;
//dd($kode_type);
$kode_bayar = !empty($pengajuan->type_bayar) ? $pengajuan->type_bayar : 0;

$kode_samp =  !empty($kode_sample->kode_sample) ? $kode_sample->kode_sample : 0;
$kode_lhu = !empty($kode_lhu->kode_lhu) ? $kode_lhu->kode_lhu : 0;
$isi_survey = !empty($pengajuan->survey) ? $pengajuan->survey : 0;
$jmlkode_sample = DB::table('tbl_uji_sample')->select(DB::raw('count(tbl_uji_sample.id_sample) as count'))->join('tbl_uji_parameter', 'tbl_uji_parameter.id_sample', '=', 'tbl_uji_sample.id_sample')->where('tbl_uji_sample.id_pengajuan', $id_pengajuan)->whereNull('tbl_uji_sample.kode_sample')->first();
$jmlkode_lhu = DB::table('tbl_uji_sample')->select(DB::raw('count(id_sample) as count'))->where('id_pengajuan', $id_pengajuan)->whereNull('kode_lhu')->first();
$spm = !empty($pengajuan->spm) ? $pengajuan->spm : 0;

$lhuu = !empty($oto->lhu) ? $oto->lhu  : 0;
$samplee = !empty($oto->sample) ? $oto->sample   : 0;
if ($status <> 4) {
	$jmlinbox		= DB::table('tbl_inbox')->where('id_pengajuan', $id_pengajuan)->where('status', 1);
	$cekurutan		= DB::table('tbl_inbox')->where('id_pengajuan', $id_pengajuan)->where('status', 1)->first();
	if ((int)$cekurutan->urutan <> $next_urutan) {
		DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update(array('next_urutan' => (int)$cekurutan->urutan));
	}
}
$jmlkode_samplek = DB::table('tbl_uji_sample')->select(DB::raw('count(id_sample) as count'))->where('id_pengajuan', $id_pengajuan)->whereNull('kode_sample')->first();

$tgl_order = date("Y-m-d",strtotime($pengajuan->created_at));	 
        $bln = date("m",strtotime($pengajuan->created_at));  
        $tgl = date("d",strtotime($pengajuan->created_at));  

        $inc_no_order = DB::table('tbl_uji_kalibrasi')
                ->selectRaw("id_pengajuan, DATE_FORMAT(created_at, '%Y-%m-%d') as created")
                ->whereRaw("DATE_FORMAT(created_at, '%Y-%m-%d') = '$tgl_order'")                        
                ->groupBy('id_pengajuan',DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d')"))
                ->orderBy("id_pengajuan", "asc")
                ->get();
                
        $ids = array_column(json_decode(json_encode($inc_no_order)), 'id_pengajuan');
        $index = array_search($pengajuan->id_pengajuan, $ids);

        $inc_no_order_parse = $index + 1;
        $pjg = strlen($inc_no_order_parse);

        if ($pjg == 1) {
            $inc = "000" . $inc_no_order_parse;
        } else if ($pjg == 2) {
            $inc = "00" . $inc_no_order_parse;
        } else if ($pjg == 3) {
            $inc = "0" . $inc_no_order_parse;
        } else {
            $inc = $inc_no_order_parse;
        }

        $tanpa_increment_ba = substr($pengajuan->no_berita_acara,0,14);		   
        $tanpa_huruf_depan = substr($tanpa_increment_ba,2);		   

        if($pengajuan->no_berita_acara != null || $pengajuan->no_berita_acara != "") {
            $nomor_final_internal = "IN".$tanpa_huruf_depan.$bln.$tgl.$inc;						
        }else{
            $nomor_final_internal = '';
        }	
?>
<div class='alert alert-info alert-dismissable' id="success-alert" style="display: none;">
	<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
	<div id="id_text"><b>Welcome</b></div>
</div>
<div class="row">

<div class="col-lg-9">
	<div class="card">
		<div class="card-body">
			<form name="frm_cat" id="frm_cat" method="post" class="form-horizontal" enctype="multipart/form-data" accept-charset="utf-8" autocomplete="off">
			<div class="table-responsive">	
				<table class="table table-bordered table-reponsive table-putih-parent">
					<tr class="header_kolom">

						<th colspan="3" style="vertical-align: middle; text-align:center"> RINGKASAN ORDER </th>
					</tr>
					<tr>
						<td width="25%" align="right" class="form-control-label"><label>Nomor Order</label> </td>
						<td width="2%" class="form-control-label"><label> :</label></td>
						<td class="form-control-label">
							<label style="color:#3A3838; font-weight:500;"><?php echo $no_berita_acara; ?></label>
						</td>
					</tr>
					<tr>
						<td width="25%" align="right" class="form-control-label"><label>Nomor Internal</label> </td>
						<td width="2%" class="form-control-label"><label> :</label></td>
						<td class="form-control-label">
							<label style="color:#3A3838; font-weight:500;"><?php echo $nomor_final_internal; ?></label>
						</td>
					</tr>
					<tr style="vertical-align:middle;display: none;">
						<td width="25%" align="right" class="form-control-label"><label>Tipe Order</label> </td>
						<td width="2%" class="form-control-label"><label> :</label></td>
						<td class="form-control-label">
							<label style="color:#3A3838; font-weight:500;">{{$pengajuan->type_bayar}}</label>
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
					<tr>
						<td width="25%" align="right" class="form-control-label"><label>Nama Kontak (*)</label> </td>
						<td width="2%" class="form-control-label"><label> :</label></td>
						<td class="form-control-label">
							<label style="color:#3A3838; font-weight:500;"><?php echo $nama_kontak_pengusul; ?></label>
						</td>

					</tr>
					<tr style="vertical-align:middle;">
						<td width="25%" align="right" class="form-control-label"><label>Alamat Kontak (*)</label> </td>
						<td width="2%" class="form-control-label"><label> :</label></td>
						<td class="form-control-label">
							<label style="color:#3A3838; font-weight:500;"><?php echo $alamat_kontak_pengusul; ?></label>
						</td>
					</tr>
					<tr style="vertical-align:middle;">
						<td width="25%" align="right" class="form-control-label"><label>No Telepon / HP (*)</label> </td>
						<td width="2%" class="form-control-label"><label> :</label></td>
						<td class="form-control-label">
							<label style="color:#3A3838; font-weight:500;"><?php echo $hp_pengusul; ?></label>
						</td>
					</tr>
					<tr style="vertical-align:middle;">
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
							<label style="color:#3A3838; font-weight:500;"><?php echo $jns_pengujian; ?>/<?php echo $pengajuan->ket_jns_pengujian;?></label>
						</td>
					</tr>
					<tr style="vertical-align:middle;">
						<td width="25%" align="right" class="form-control-label"><label>Jenis Pelanggan</label> </td>
						<td width="2%" class="form-control-label"><label> :</label></td>
						<td class="form-control-label">
							<label style="color:#3A3838; font-weight:500;"><?php echo $pengajuan->nama_jp; ?></label>
						</td>
					</tr>

					<tr style="vertical-align:left;">
						<td colspan="3" align="left" class="form-control-label">
                           @if ($oto->param == 1)
							<button type="button" class="btn btn-danger tambahparam" style="margin-left:10px; margin-bottom: 3px; width: 200px;"><i class="fa fa-money"></i> Tambah Parameter</button>
						   
						
						   @endif
						   
							<div class="table-responsive">
								<table id="example88" class="table table-bordered table-striped">
									<thead>
										<tr>
											<th style="text-align:center; width:4%">No.</th>
											<th style="text-align:center; width:20%">Produk</th>
											<th style="text-align:center; width:20%">Parameter </th>
											<th style="text-align:center; width:20%">Tarif</th>
											<th style="text-align:center; width:10%">Sub Total</th>
											<th style="text-align:center; width:10%">Catatan CS</th>
											<th>Action</th>
										</tr>
									</thead>
									<tbody>
										<?php
										$i = 1;
										$total = 0;
										if (!empty($parameter_uji)) {
											foreach ($parameter_uji as $n) {
												$info = $n->id . 'Þ' . $n->jenis;
												if ($n->jenis == 0) {
													$param = '<button type="button" id="' . $info . '" class="btn btn-primary pull-left btn_edit_param2">Petugas </i></button>';
												} else {
													$param = '<button type="button" id="' . $info . '" class="btn btn-success pull-left btn_edit_param2">Non Petugas </i></button>';
												} 
												echo '<tr>';
												echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
												echo '<td style="vertical-align: middle;">' . $n->ket_sample . '</td>';
												echo '<td style="vertical-align: middle;">' . $n->kriteria_uji . '<br>' . $param . '</td>';

												echo '<td style="vertical-align: middle;">Rp.' . number_format($n->tarif_kriteria_uji, 0, ',', '.') . '</td>';

												$total = $n->tarif_kriteria_uji;
												echo '<td style="vertical-align: middle;">Rp.' . number_format($total, 0, ',', '.') . '</td>';
												echo '<td style="vertical-align: middle;">' . $n->catatan_cs . '</td>';
												if ($oto->param == 1){
												echo '<td style="vertical-align: middle;">
														<button type="button" id=' . $n->id . ' class="btn btn-success pull-left btn_delete_param2"><i class="fa fa-trash"></i></button>
														<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#ModalEdit" data-id="'.$n->id.'" data-catatan_cs="'.$n->catatan_cs.'">
																<i class="fa fa-edit"></i>
															</button>
														</td>';
												}else
												{
													echo '<td></td>';
												}
												echo '</tr>';
												$subtotal = $total + $subtotal;
											}
										}
										if ($type == 04) {
											// $diskon = 25;
											$diskon = 0;
										} else {
											$diskon = 0;
										}
										$total = $subtotal - ($diskon / 100 * $subtotal);

										$rupiah 	= 'Rp ' . number_format($total, 0, ',', '.');

										?>
										<tr style="display:none">
											<td colspan="4"><b>DISKON</b></td>
											<td>
												{{$diskon}} %
											</td>
										</tr>
										<tr style="display:none;">
											<td colspan="4">
												<b>1. BIAYA SERTIFIKASI</b>
											</td>
											<td colspan="2">
												{{$rupiah}}
											</td>
										</tr>
									</tbody>
								</table>
							</div>


							{{-- original hide --}}
							<div class="row" style="display: none;">
								<div class="col-md-4">
									<table id="example88" class="table table-bordered">
										<tr>
											<td class="table-success">1.BIAYA SERTIFIKASI</td>
										</tr>
									</table>
								</div>

								<div class="col-md-8">
									<input type="text" id="total" name="total" disabled class="form-control" value="{{$rupiah}}">

								</div>
							</div>

							<div class="row" >
								<div class="col-md-12">
									<div class="row">
										@if ($oto->jadwal == 1)
										<button type="button" class="btn btn-danger tambahsert" style="margin-left:10px; margin-bottom: 3px; width: 200px;display:none;"><i class="fa fa-money"></i> Input Biaya Sertifikat</button>
									   <button type="button" class="btn btn-danger tambahppc" style="margin-left:10px; margin-bottom: 3px; width: 200px;display:none;"><i class="fas fa-user-alt"></i> Input Jumlah Petugas</button>
										@endif
										@if ($oto->spm == 1)
										<button type="button" class="btn btn-danger tambahspm" style="margin-left:10px; margin-bottom: 3px; width: 200px;"><i class="fa  	far fa-calendar-alt"></i> Input SPM</button>
										@endif
									</div>
										<div class="row"style="display:none;">
										<div class="col-md-12">
											<table id="example88" class="table table-bordered">
												<tr>
													<td><b>2. SERTIFIKAT</b></td>
													<td style="text-align: right;"><?php echo 'Rp ' . number_format($bsert, 0, ',', '.'); ?></td>
												</tr>
											</table>
										</div>
									</div>
									<?php
									$ppc = $pengajuan->qty_ppc * 530000 * $pengajuan->jml_hari;
									$totalall =  $total + $bsert + $ppc;
									?>
										<div class="row"style="display:none;">
										<div class="col-md-12">
											<table id="example88" class="table table-bordered">
												<tr>
													<td><b>3.JUMLAH PETUGAS</b></td>
													<td style="text-align: right;"><?php echo $pengajuan->qty_ppc; ?> * <?php echo $pengajuan->jml_hari; ?> OH * Rp.530.000 =<?php echo 'Rp ' . number_format($ppc, 0, ',', '.'); ?></td>
												</tr>
											</table>
										</div>
									</div>
									
									<hr>
									

									<div class="row">
										<div class="col">

											<table id="example88" class="table table-bordered">
												<tr>
													<td><b>TOTAL BIAYA </b></td>
													<td style="text-align: right;"><?php echo 'Rp ' . number_format($total, 0, ',', '.'); ?></td>
												</tr>
											</table>
										</div>
									</div>

									{{-- original hide --}}
									<div class="row" style="display: none;">
										<div class="col-md-8">
											<table id="example88" class="table table-bordered">
												<tr>
													<td class="table-success"> TOTAL BIAYA:</td>
												</tr>
											</table>
										</div>
										<?php
										//$totalall =  $totalsampling + $total + $bsert ;
										?>
										<div class="col-md-4">

											<input type="text" id="totalsert" name="totalsert" disabled class="form-control" value="<?php echo 'Rp ' . number_format($totalall, 0, ',', '.'); ?>">

										</div>
									</div>
								<div class="table-responsive">
								@if ($next_urutan == 3)
									<button type="button" id="inputlamp" class="btn btn-success pull-left inputlamp"><i class="fa fa-upload fa-lg"></i> Upload Dokumen</button>
								@endif
								<table id="example88" class="table table-bordered table-striped">
									<thead>
										<tr>
											<th style="text-align:center; width:4%">No.</th>
											<th style="text-align:center; width:80%">Dokumen</th>		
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
												echo '<td style="vertical-align: middle;">	
												<a href="'.$download.'" class="btn btn-success pull-left dlamp" target="_blank" ><i class="fa fa-download fa-lg"> </i></a></td>';							
												}
												echo '</tr>';												
											}
										
								

										?>
							
									</tbody>
								</table>
							</div>
									
									
								</div>
							</div>
						</td>
					</tr>
					{{-- Laboratorium hide --}}
					 <tr style="vertical-align:middle;display: none;">
						<td width="100%" align="right" colspan="3" class="form-control-label">
							@if($jmlkode_samplek > 0 && $samplee == 1)
								<button type="button" id='<?= $id_pengajuan ?>' class="btn btn-primary pull-left x_sample_all"><i class="fa fa-barcode"></i> Generate Kode Order ALL</button>
							@endif
							<div class="table-responsive">
								<table id="example88" class="table table-bordered table-striped">
									<thead>
										<tr>
											<th style="text-align:center; width:4%">No.</th>
											<th style="text-align:center; width:33%">Kode Sertifikasi.</th>
											<th style="text-align:center; width:27%">Keterangan Sertifikasi</th>
											<th style="text-align:center; width:27%">Nama Laboratorium</th>
										</tr>
									</thead>
									<tbody>
										<?php

										if (!empty($sample2)) {
											$i = 1;
											foreach ($sample2 as $lab) {
												$info = $lab->id_sample . 'Þ' . $lab->kode_lab;
												echo '<tr>';
												echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';

												if (is_null($lab->kode_sample) && $samplee == 1) {
													echo '<td align="center" style="vertical-align: middle;">
														<button type="button" id=' . $info . ' class="btn btn-success pull-left x_sample"><i class="fa fa-barcode"></i> Generate Kode Order</button>
														</td>';
												} else {
													echo '<td align="center" style="vertical-align: middle;">';
													if (is_null($lab->kode_sample)) {
														echo "Kode belum tergenerate";
													} else {
														echo '<button type="button" id=' . $lab->id_sample . ' class="btn btn-success pull-left cetakkode"></i>' . $lab->kode_sample . '</button>';
													}

													echo '</td>';
												}
												echo '<td style="vertical-align: middle;">' . $lab->ket_sample . '</td>';
												echo '<td style="vertical-align: middle;">';
												if ($lab->id_lab == 0) {
													echo '<button type="button" class="btn btn-success pull-left tambahlab" style="width : 200px;"><i class="fa fa-plus"></i> Tambah Laboratorium </button>';
													echo '</td>';
												} else {
													echo $lab->nama_lab;
												}
												echo '</tr>';
											}
										}


										?>
									</tbody>
								</table>
							</div>

						</td>
					</tr>
				

					<tr style="vertical-align:middle;display: none;">
						<td width="100%" align="right" colspan="3" class="form-control-label">

							@if($oto->huji == 1)
							<p class="card-text">
								<div class="table-responsive">
									<table id="example88" class="table table-bordered table-striped">
										<thead>
											<tr>
												<th style="text-align:center; width:4%">No.</th>
												<th style="text-align:center; width:10%">Kode Sertifikasi</th>
												<th style="text-align:center; width:15%">Parameter Sertifikasi</th>
												<th style="text-align:center; width:10%">Trainer</th>
												<th style="text-align:center; width:15%">Hasil Sertifikasi</th>
											</tr>
										</thead>
										<tbody>
											<?php
											$i = 1;
											if (!empty($parameter_uji)) {
												foreach ($parameter_uji as $h) {
													$info2 = $h->id_param;

													echo '<tr>';
													echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
													echo '<td style="vertical-align: middle;">' . $h->kode_sample . '</td>';
													echo '<td style="vertical-align: middle;">' . $h->kriteria_uji . '</td>';
													echo '<td style="vertical-align: middle;">' . $h->name . '</td>';
													echo '<td style="vertical-align: right;">' . $h->hasil_analisa . '</td>';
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

					<tr style="vertical-align:middle;display: none;">
						<td width="100%" align="right" colspan="3" class="form-control-label">


							@if ($oto->lhu == 1)
							<div class="table-responsive">
								<table id="example88" class="table table-bordered table-striped">
									<thead>
										<tr>
											<th style="text-align:center; width:4%">No</th>
											<th style="text-align:center; width:33%">Kode Sertifikasi</th>
											<th style="text-align:center; width:27%">Jenis Sertifikasi</th>
											<th style="text-align:center; width:27%">Keterangan Sertifikasi</th>
										</tr>
									</thead>
									<tbody>
										<?php
										$i = 1;
										if (!empty($sample2)) {
											foreach ($sample as $h) {
												$tgl = date("d-M-y H:i", strtotime($h->created_at));
												$info = $h->id_sample . 'Þ' . $h->kode_lhu;


												echo '<tr>';
												echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
												echo '<td style="vertical-align: middle;">' . $h->kode_lhu . '</td>';
												echo '<td style="vertical-align: middle;">' . $h->nama_bahan . '</td>';
												echo '<td style="vertical-align: middle;">' . $h->ket_sample . '</td>';
												echo '</tr>';
											}
										}

										?>
									</tbody>
								</table>
							</div>

							@endif

							@if ($oto->ik == 1)
							<button type="button" class="btn btn-success" id="printP" style="margin-left:10px; width: 200px;"><i class="fa fa-file-o"></i> Lihat Penawaran</button>
							@endif
						</td>
					</tr>
					<tr>
						<td width="100%" align="right" colspan="10" class="form-control-label">
							<?php
							//echo $next_urutan;
							//echo $role_urutan->urutan;
							?>

							@if(!empty($role_urutan))

								@if ($next_urutan == $role_urutan->urutan && $inbox->status < 3 && $no_berita_acara !='' ) 							
									@if ($next_urutan == 23)
									<div class="box-footer" style="height:30px; float:right; margin-top: 5px;">
										<button type="button" class="btn btn-danger btn_rej" style="margin-left:390px; width: 90px;"><i class="glyphicon glyphicon-remove fa fa-times"></i> Reject</button>
										<button type="button" class="btn btn-success btn_appr" style="width: 110px;"><i class="fa fa-check"></i> Selesai</button>
									</div>
									@else
									<div class="box-footer" style="height:30px; float:right; margin-top: 5px;">
										<button type="button" class="btn btn-danger btn_rej" style="margin-left:390px; width: 90px;"><i class="glyphicon glyphicon-remove fa fa-times"></i> Reject</button>
										<button type="button" class="btn btn-success btn_appr" style="width: 110px;"><i class="fa fa-check"></i> Aprove</button>
									</div>
									@endif	
									
								@else
									@if(($next_urutan == 1))
										<div class="box-footer" style="height:30px; float:right; margin-top: 5px;">
											<button type="button" class="btn btn-danger btn_rej" style="margin-left:390px; width: 90px;"><i class="glyphicon glyphicon-remove fa fa-times"></i> Reject</button>
											<button type="button" class="btn btn-success btn_appr" style="width: 110px;"><i class="fa fa-check"></i> Aprove</button>
										</div>
									@endif
								@endif
							@endif
						</td>
					</tr>
					<tr>
						<td>
							<button type="button" class="btn btn-success" id="modal-lihat-spk"
								style="margin-left:10px; width: 200px;" data-toggle="modal"
								data-target="#unduh-spk-modal">
								<i class="fa fa-download"></i>
								Unduh SPK
							</button>
						</td>
					</tr>
				</table>
			</div>
			</form>
		</div>
	</div>
		<form action="{{ url('/sertifikasi/unduhOrderExcel')}}" method="POST" style="display : none;">
            {{ csrf_field() }}
            <input name="id_pengajuan" value="{{@$id_pengajuan}}" />
            <input class="btn btn-primary btn-xs" type="submit" id="tbn_unduh_order">
    </form>

</div>

{{-- modal spk --}}
<div class="modal fade" id="unduh-spk-modal" data-backdrop="static"
	data-keyboard="false" tabindex="-1" aria-labelledby="unduh-spk-label"
	aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">
					Unduh SPK
				</h5>
				<button type="button" class="close" data-dismiss="modal"
					aria-label="Close">
				</button>
			</div>
			<div class="modal-body">
				<div class="form-group">
					<div class="form-line">
						<select name="footnote_id"
							class="form-control select2 footnote" id="footnote-spk">
							<option value="0" selected>
								-Pilih Footnote-
							</option>
						</select>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary"
					data-dismiss="modal">Kembali</button>
				<button type="button" class="btn btn-primary" id="printk">Unduh
					SPK</button>
			</div>
		</div>
	</div>
</div>

<div class="col-lg-3">
	<div class="card">
		<div class="card-header">
			<h5 class="m-0">HISTORY</h5>
		</div>
		<div class="card-body">
			<form name="frm_cat" id="frm_cat" method="post" class="form-horizontal" enctype="multipart/form-data" accept-charset="utf-8" autocomplete="off">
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

							@if (Session::get('_WBAYAR') > 0)
							@if($lunas == 0)
							<button type="button" class="btn btn-success" id="bayar" style="margin-left:10px;">Terima Bayar</button>
							@endif

							@endif
							@if (Session::get('_WFBACARA') > 0 && $no_berita_acara == '' && $next_urutan == '4')

							<button type="button" class="btn btn-success" id="updateBA" style="margin-left:10px;"><i class="fa fa-list-ol"></i> Generate No. Order</button>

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
					@if ($status == 4 || $next_urutan == 23)
					<tr class="header_kolom">
						<th style="vertical-align: middle; text-align:left"> HASIL</th>
					</tr>

					<tr>
						<td style='text-align:left;vertical-align:middle'>

							<?PHP

							//$no_billing
							if ($file_lhu) {
								$download = '';
								$download = URL('LHU/' . $file_lhu2);
								$link = '<a href="' . $download . '" target="_blank" ><i class="icon-download-alt"> </i> ' . $file_lhu2 . ' </a>';
								//$no_billing
								echo '<p class="text-break">File LHU :' . $link . '</p></br>';
							} else {
								if ($oto->upload == 1) {
									echo '<button type="button" class="btn btn-danger pull-left" id="upload2" name="upload2" style="margin-left:10px;">UPLOAD LHU </button>';
								} else {
									echo '<button type="button" class="btn btn-danger pull-left" disabled style="width: 100%;"><i class="fa fa-upload"></i> UPLOAD LHU </button>';
								}
							}
							?>
						</td>
					</tr>
					@endif
				</table>
			</form>

		</div>
	</div>
</div>
</div>
<div class="modal fade" role="dialog" id="confirm_printlhu">
	<div class="modal-dialog" style="width:600px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Print Hasil</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span></button>

			</div>

			<div class="modal-body">
				<div class="row">
					<div class="col-md-12">
						<label>Jenis Tampilan :</label><span class="label label-danger pull-right layanan_uji_error"></span><br>
						<div class="radio-inline">
							<label>
								<input type="radio" name="opsiLayanan" id="opsi1" value="1" checked="checked">
								Satu Lembar
							</label>
						</div>
						<div class="radio-inline">
							<label>
								<input type="radio" name="opsiLayanan" id="opsi2" value="2">
								Berdasarkan Produk<br>
							</label>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<input type="hidden" name="id_pengajuan" id="id_pengajuan" value="{{@$id_pengajuan}}">
						<div class="form-group">
							<label><br>Pilih Produk</label><span class="label label-danger pull-right sample_uji_error"></span>
							<select name="kodesample" id="kodesample" class="form-control">
								@if(!empty($sample))
								@foreach($sample as $l2)
								<option id="{{$l2->id_sample}}" value="{{$l2->id_sample}}">{{$l2->ket_sample}}</option>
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

<div class="modal fade" role="dialog" id="upload_dok">
          <div class="modal-dialog" style="width:800px">
            <div class="modal-content">
              <div class="modal-header">
			  <h4 class="modal-title"><strong>Upload Kelengkapan Dokumen</strong></h4>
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
				<h4 class="modal-title"><strong>Konfirmasi</strong></h4>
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
<div class="modal fade" role="dialog" id="modalppc">
	<div class="modal-dialog" style="width:370px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Tentukan Jumlah Petugas</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span></button>

			</div>

			<div class="modal-body">
			     
				<label>Jumlah Petugas</label>
				<input type="number" name="qty_ppc" id="qty_ppc" class="form-control">
				<label>Jumlah Hari</label>
				<input type="number" name="jml_hari" id="jml_hari" class="form-control">

			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-warning tbh_ppc" id="tbh_ppc">Update</button>
			</div>
		</div>
		<!-- /.modal-content -->
	</div>
</div>

<!-- Modal -->
<div class="modal fade" id="ModalEdit" role="dialog" aria-labelledby="ModalEditLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="ModalEditLabel">Catatan CS</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
	  <form id="form_edit" action="{{ url('parameteruji/cs') }}" method="POST">
		@csrf
      <div class="modal-body">
		<div class="form-group">
			<label>Catatan</label>
			<input type="text" name="catatan_cs" id="catatan_cs" class="form-control" autocomplete="on">
					<span class="input-group-btn">
			<button type="button" class="btn btn-default" data-toggle="modal" data-target="#simbol" data-id="catatan_cs">Simbol</button>
     </span>
		</div>
      </div>
      <div class="modal-footer">
		<input type="hidden" name="id" id="id">
		<input type="hidden" name="id_uji" id="id_uji" value="{{$pengajuan->id_pengajuan}}">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save changes</button>
      </div>
	  </form>
    </div>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="simbol" role="dialog" aria-labelledby="simbolLabel" aria-hidden="true">
  <div class="modal-dialog" role="document" style="top: 50%;">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="simbolLabel">Simbol</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
		<div class="input-group">
			<input type="hidden" id="id_simbol" name="id_simbol" value="">
			@foreach($simbol as $row)
				<input type="button" onclick="simbol(this.value)" value="{{ $row->simbol }}">
			@endforeach
		</div>
      </div>
      <div class="modal-footer">
      </div>
    </div>
  </div>
</div>

<div class="modal fade" role="dialog" id="modal_param2">
	<div class="modal-dialog" style="width:370px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Edit Parameter</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">X</span></button>

			</div>
			<input type="hidden" name="id_param2" id="id_param2" value="">
			<div class="modal-body">
				<select id="jenis2" name="jenis2" class="form-control">
					<option value="" disabled>Jenis Parameter</option>
					<option value="0">Petugas</option>
					<option value="1">Non Petugas</option>
				</select>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-warning yes_param2" id="yes_param2">Update</button>
			</div>
		</div>
		<!-- /.modal-content -->
	</div>
	<!-- /.modal-content -->
</div>
<script src="{{ asset('assets/jquery-1.9.1.js') }}"></script>
<script src="{{ asset('assets/1.10.3-jquery-ui.js') }}"></script>
<script src="{{ asset('assets/moment-with-locales.js') }}"></script>
<link href="{{url('assets/datetimepicker/jquery.datetimepicker.css')}}" rel="stylesheet" type="text/css" />
<script src="{{url('assets/datetimepicker/jquery.datetimepicker.js')}}"></script>
<script src="{{asset('assets/select2.min.js')}}" defer></script>
<script>
	$(document).ready(function() {
	$('#ModalEdit').on('show.bs.modal', function (event) {
		var button = $(event.relatedTarget) // Button that triggered the modal
		var id = button.data('id') // Extract info from data-* attributes
		var catatan_cs = button.data('catatan_cs') // Extract info from data-* attributes
		// If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
		// Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
		var modal = $(this)
		modal.find('#id').val(id)
		modal.find('#catatan_cs').val(catatan_cs)
	})
    var date_now = '<?php echo date('d/m/Y'); ?>';
    		$('#tgl_mulai').datetimepicker({
			dayOfWeekStart: 1,
			changeYear: false,
			timepicker: false,
			scrollInput: false,
			//format:'y-m-d',
			//format:'Y/m/d',
			lang: 'en',
			minDate: date_now
		});

		$('#tgl_berakhir').datetimepicker({
			dayOfWeekStart: 1,
			changeYear: false,
			timepicker: false,
			scrollInput: false,
			//format:'d-m-Y',
			//format:'Y/m/d',
			lang: 'en',
			minDate: date_now
		});
		
	    $('.tambahlab').click(function() {
			$('#modallab').modal({
				backdrop: 'static',
				keyboard: false
			});
			$('#modallab').modal('show');
		});
		
		$('.cetakkode').click(function() {
			var val = $(this).get(0).id;
			$('#id_sample').val(val);
			//alert(val);

			$('#modalcetak').modal({
				backdrop: 'static',
				keyboard: false
			});
			$('#modalcetak').modal('show');
		});
		
		$('.tambahppc').click(function() {
			//alert('01');
			$('#modalppc').modal({
				backdrop: 'static',
				keyboard: false
			});

			$('#modalppc').modal('show');
		});

		$('.tambahsert').click(function() {
			$('#modalsert').modal({
				backdrop: 'static',
				keyboard: false
			});
			$('#modalsert').modal('show');
		});
		
		$('.tambahjdw').click(function() {

			$('#modaljdw').modal({
				backdrop: 'static',
				keyboard: false
			});
			$('#modaljdw').modal('show');

		});
		
	$('.tbh_ppc').click(function() {
	        //alert('01');
			var qty_ppc = $('#qty_ppc').val();
			var jml_hari = $('#jml_hari').val();
			var id = <?php echo $id_pengajuan; ?>;
			var url = "{{ URL('pengajuan/updatePPC2') }}";
			$("#tbh_ppc").attr("disabled", true);
			$.ajax({
				data: {
					id_pengajuan: id,
					qty_ppc: qty_ppc,
					jml_hari: jml_hari,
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
						$("#id_text").html('<b>Success,</b> Tambah Petugas');
						$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
							$("#success-alert").alert('close');
							location.reload();
							$("#tbh_ppc").attr("disabled", false);
						});
					}
				}
			})
	});			
   $('.inputlamp').click(function(){
	//alert('01');
	$('#upload_dok').modal({
		backdrop: 'static',
		keyboard: false
	});	
	
     $('#upload_dok').modal('show');	
	$('#upload_form').on('submit', function(event){
	   event.preventDefault();
	  var doket = $('#doket').val();	 
	  var id_pengajuan = "{{@$id_pengajuan}}";
	 // alert(id_pengajuan);
	  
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
    });
	$('.btn_delete_param2').click(function() {			
			var id = $(this).attr('id');
			var url = "{{ URL('DataPengajuan/deleteParamByIdParam') }}";
			$.ajax({
				data: {
					id: id,
					_token: "{{ csrf_token() }}"
				},
				url: url,
				type: "POST",
				success: function(response) {
					location.reload();
				},
				error: function(XMLHttpRequest) {
					console.log(XMLHttpRequest);
				}
			});
			//});
		 });
		 $('.tambahparam').click(function() {
			var akses = "{{$akses}}";
			var id_pengajuan = "{{@$id_pengajuan}}";
			var url = "{{ URL('parameteruji4edit') }}/"+id_pengajuan;
	     	$("#submit").attr("disabled", false);
		     window.open(url, '_self');

		});
		$('.x_sample').click(function() {
			$('#gen_kode').modal({
				backdrop: 'static',
				keyboard: false
			});
			$('#gen_kode').modal('show');
			var val = $(this).get(0).id;
			var dt = val.split('Þ');
			var id_sample = dt[0];
			var kode_lab = dt[1];
			var kode_sampe = "{{$kode_samp}}";
			// alert(kode_lab);
			if (kode_lab == '') {
				alert('Kode Laboratorium yg dipilih pada pengajuan ini masih kosong');
				return false;
			}
			//	$('.update_sample').click(function(){
			var url = "{{ URL('pengajuan/gen_sample') }}";
			$("#update_sample").attr("disabled", true);
			$.ajax({
				data: {
					id_sample: id_sample,
					kode_lab: kode_lab,
					_token: "{{ csrf_token() }}"
				},
				url: url,
				type: "POST",
				success: function(response) {
					$('#sample_kode').modal('hide');
					var status = 'telah update';

					//$("#id_text").html('<b>Success,</b> kode sample  '+ nomor_sample +' telah '+status);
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
			//});
		});
     	$('.x_sample_all').click(function() {
			$('#gen_kode').modal({
				backdrop: 'static',
				keyboard: false
			});
			$('#gen_kode').modal('show');
			var id = $(this).get(0).id;
			//	$('.update_sample').click(function(){
			var url = "{{ URL('pengajuan/gen_sample_all') }}";
			$("#update_sample").attr("disabled", true);
			$.ajax({
				data: {
					id_pengajuan: id,
					_token: "{{ csrf_token() }}"
				},
				url: url,
				type: "POST",
				success: function(response) {
					$('#sample_kode').modal('hide');
					var status = 'telah update';

					//$("#id_text").html('<b>Success,</b> kode sample  '+ nomor_sample +' telah '+status);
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
			//});
		});
		
			$('#printlhu').click(function() {
			//alert('01');	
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

					var url = "{{ URL('form7/hasil_uji') }}/" + kodesample;
					window.open(url, '_blank');

				} else {

					var url = "{{ URL('form6/hasil_uji') }}/" + id_pengajuan;
					window.open(url, '_blank');
				}
			});
		});
		
		$('#upload2').click(function() {
			var id_pengajuan = "{{@$id_pengajuan}}";
			$('#no_berita_acara').val(id_pengajuan);
			var url = "{{ URL('Upload') }}/lhu" + "/" + id_pengajuan;
			$(location).attr('href', url);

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
		
   		    var no_berita_acara = kode_satker;
			var currentTime = new Date()
			var year = currentTime.getFullYear();
			year = year.toString().substr(-2);

			//kode_ba = kode_ba.toString();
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

			var kode = "O" + kode_satker + "" + kode_uji + kode_bayar + kode_type + "" + year + kode_ba;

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

		$('.cetkkode2').click(function() {
			//alert('cetakkode');
			var akses = "{{$akses}}";
			var id_pengajuan = "{{@$id_pengajuan}}";
			var id_sample = $('#id_sample').val();
			var jml = $("[name='jml'] option:selected").val();
			var form = '';
			var url = "{{ URL('form2/') }}/" + id_sample + "/" + jml;
			//var url 			= "/sippt-bppi/form/penerimaan/"+id_pengajuan;
			window.open(url, '_blank');
		});
		
		$('#print').click(function() {
			var akses = "{{$akses}}";
			var id_pengajuan = "{{@$id_pengajuan}}";
			var form = '';
			var url = "{{ URL('form/penerimaan') }}/" + id_pengajuan;
			//var url 			= "/sippt-bppi/form/penerimaan/"+id_pengajuan;
			window.open(url, '_blank');
		});
		
		$('#printk').click(function() {
			var akses = "{{ $akses }}";
			var id_pengajuan = "{{ @$id_pengajuan }}";
			var form = '';
			var footnote_id = $('#footnote-spk').val();
			var url = `{{ URL('form/ik') }}/${id_pengajuan}?footnoteId=${footnote_id}`;
			window.open(url, '_blank');
		});
		$('#printP').click(function() {
			var akses = "{{$akses}}";
			var id_pengajuan = "{{@$id_pengajuan}}";
			var form = '';
			var url = "{{ URL('form/penerimaan') }}/" + id_pengajuan;
			window.open(url, '_blank');
		});
		$('#printlhu2').click(function() {
			var akses = "{{$akses}}";
			var id_pengajuan = "{{@$id_pengajuan}}";

			var url = "{{ URL('form/hasil_uji') }}/" + id_pengajuan;
			//var url 			= "/sippt-bppi/form/hasil_uji/"+id_pengajuan;
			window.open(url, '_blank');
		});
		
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
			var ada =  <?php echo $jml_next; ?>;
			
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

			var url = "{{ URL('pengajuan4/upd_status') }}";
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

		$('.tbh_sert').click(function() {
			var bsert = $('#bsert').val();
			var id = <?php echo $id_pengajuan; ?>;
			var url = "{{ URL('pengajuan/updateSERT') }}";
			$("#tbh_ppc").attr("disabled", true);
			$.ajax({
				data: {
					id_pengajuan: id,
					bsert: bsert,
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
							$("#bsert").attr("disabled", false);
						});
					}
				}
			})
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
                $("#err_text").html('<b>Jadwal Mulai,</b> Harap di isi dengan benar.');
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
    						$("#id_text").html('<b>Success,</b> Tambah PPC');
    						$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
    							$("#success-alert").alert('close');
    							location.reload();
    							$("#tbh_jdw").attr("disabled", false);
    						});
    					}
    				}
    			})
            }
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

	$(".show_input_nama_ttd").click(function() {
		$("#modalnamattd").modal('show');
	});

	$(".save_nama_ttd_penawaran").click(function() {

		var idPengajuan = <?php echo $id_pengajuan; ?>;
		var namaTttPenawaran = $("#nama_ttd_penawaran").val();

		var data = {
			id_pengajuan: idPengajuan,
			nama_ttd_penawaran: namaTttPenawaran,
			_token: "{{ csrf_token() }}"
		};

		var url = "{{ url('pengajuan/updatenamattdpenawarang') }}"

		console.log(data);

		$.ajax({
			data: data,
			url: url,
			type: "POST",
			success: function(response) {
				console.log(response);
				window.location.reload();
			}
		});

		return false;
	});

	$(".unduh_order_excel").click(function() {
		$("#tbn_unduh_order").click();
		return false;
	});

	$('.btn_edit_param2').click(function() {
		var val = $(this).get(0).id;
		var dt = val.split('Þ');
		$('#id_param2').val(dt[0]);
		$('#jenis2').val(dt[1]);
		//alert(dt[1]);			
		$('#modal_param2').modal({
			backdrop: 'static',
			keyboard: false
		});
		$('#modal_param2').modal('show');
	});

	
	$('.yes_param2').click(function() {
		//   alert('01');
		var jenis = $('#jenis2').val();
		var id_param = $('#id_param2').val();
		var id = <?php echo $id_pengajuan; ?>;
		$("#yes_param2").attr("disabled", true);

		var url = "{{ URL('pengujian/editstore3') }}";
		$.ajax({
			data: {
				id_param: id_param,
				jenis: jenis,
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
					$("#id_text").html('<b>Success,</b> INPUT SPM');
					// $("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
					// 	$("#success-alert").alert('close');
					// 	location.reload();							
					// });
					$("#success-alert").show();
					location.reload();
				}
			}
		})
	});

	$(document).ready(function() {
		$('#simbol').on('show.bs.modal', function (event) {
            var div = $(event.relatedTarget);
            var modal = $(this);
			modal.find('#id_simbol').val(div.data('id'));
        });
	});

function simbol(value) {
	var id = $('#id_simbol').val();
	var hasil = $('#'+id).val();
	var gabung = hasil+value;
	$('#'+id).val(gabung);
}

$(document).ready(function() {
	$.ajax({
		url: '/footnote/list',
		method: 'GET',
		success: function(response) {
			$('.footnote').empty();
			$('.footnote').append('<option value="0" selected>-Pilih Footnote-</option>');
			$.each(response.data, function(key, value) {
				$('.footnote').append('<option value="' + value.id + '">' + value
					.footnote + '</option>');
			});
		},
		error: function(XMLHttpRequest, textStatus, errorThrown) {
			console.log(XMLHttpRequest);
		}
	});
});
</script>
@endsection