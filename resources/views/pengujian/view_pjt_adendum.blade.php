@extends('layouts/app')
@section('title','Adendum')
@section('judul_utama','Adendum')
@section('judul_sub','Adendum')
@section('isi')
<style>
    table.table-putih{
        border:1px solid white;
    }
    table.table-putih > thead > tr > th{
        border:1px solid white;
    }
    table.table-putih > tbody > tr > td{
        border:1px solid white;
        padding: 8px;
    }

    table.table-putih-parent{
        border:1px solid white;
    }
    table.table-putih-parent > thead > tr > th{
        border:1px solid white;
        /* padding: 5px; */
    }
    table.table-putih-parent > tbody > tr > th{
        border:1px solid white;
        /* padding: 5px; */
    }
    table.table-putih-parent > tbody > tr > td{
        border:1px solid white;
        /* padding: 5px; */
    }
</style>

<?php
$jml_sample  	= !empty($pengajuan->qty_pengujian) ? (int)$pengajuan->qty_pengujian : 0;
$rupiah 		= 'Rp '.number_format($total_bayar,0,',','.');
?>
<div class="modal fade" role="dialog" id="modalppc">
	<div class="modal-dialog" style="width:370px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Tentukan Jumlah PPC</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>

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
	</div>
</div>

<div class="modal fade" role="dialog" id="confirm_rej">
	<div class="modal-dialog" style="width:370px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Konfirmasi</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>

			</div>

			<div class="modal-body">
				<h4 class="text-center text_warning">Apakah anda yakin untuk <br><strong> membatalkan</strong> pengajuan ini ?</h4>
				<label>Note:</label>
				<textarea name="notes" id="notes" class="form-control" style="width:94%;" rows="5">Reject Adendum oleh {{Auth::user()->name}}</textarea>
				<div class="row">
					<label></label><span class="label label-danger pull-right next_approver_errors"></span>
				</div>
				<div class="row">
					<div class="form-control-label">
						<?php
						$hidden = '';
						$checked = '';
						if ($next_approver_reject->count() > 1) {
							foreach($next_approver_reject as $key => $n){
								$val = ''.
								$val = $n->id_user.'Þ'.$n->id_jns_uji.'Þ'.$n->urutan.'Þ'.$n->role_id.'Þ'.$n->id_satker;
								echo '<input type="checkbox" name="approvers[]" value="'.$val.'"'.'id="appr'.$n->id_approval.'"><label >'.$n->name.'</label><br>';
							}
						}elseif ($next_approver_reject->count() == 1) {
							foreach($next_approver_reject as $key => $n){
								$val = ''.
								$val = $n->id_user.'Þ'.$n->id_jns_uji.'Þ'.$n->urutan.'Þ'.$n->role_id.'Þ'.$n->id_satker;
								echo '<input type="checkbox" name="approvers[]" value="'.$val.'"'.'id="appr'.$n->id_approval.'"><label >' .$n->name.'</label><br>';
							}
						}

						?>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-warning yes_rej" id="yes_rej">Reject</button>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" role="dialog" id="sample_lhu">
	<div class="modal-dialog" style="width:370px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Generate Kode LHU</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>

			<div class="modal-body">
				<h5><label id="no_lhu">Proses Generate Kode LHU</label></h5>
				<input type="hidden" name="no_lhu2" id="no_sample2" style="width:84%;"  value="">
			</div>
		</div>
	</div>
</div>

<div class="modal fade" role="dialog" id="sample_kode">
	<div class="modal-dialog" style="width:370px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Generate Kode Sample</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>

			</div>

			<div class="modal-body">
				<h4 class="text-center text_warning">Generate Kode dengan nomor di bawah? (Mohon Di cek Jumlah Fisik Sample Yang di terima !)</h4>
					<h4><label id="no_sample">XXXXXX</label></h4>
				<input type="hidden" name="no_sample2" id="no_sample2" style="width:84%;"  value="">
			</div>

			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-warning update_sample" id="update_sample">Process</button>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" role="dialog" id="done_appr">
	<div class="modal-dialog" style="width:370px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Konfirmasi</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>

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
							
						</div>
					</div>
				<!-- </form>		 -->

			</div>

			<div id="output"></div>

			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-success yes_app2" id="yes_app2">Approve</button>
			</div>
		</div>
	</div>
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

	$jmlhari= !empty($pengajuan->jml_hari) ? $pengajuan->jml_hari : 0;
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
	$file_lhu= !empty($pengajuan->file_lhu) ? (int) $pengajuan->file_lhu : 0;
	$file_lhu2= !empty($pengajuan->file_lhu) ? $pengajuan->file_lhu : 0;
	$file_lhu_adendum = !empty($pengajuan->file_lhu_adendum) ? $pengajuan->file_lhu_adendum : 0;
	$file_ba_adendum = !empty($pengajuan->file_ba_adendum) ? $pengajuan->file_ba_adendum : 0;
	$updated_at = date("d-M-y H:i", strtotime($pengajuan->updated_at));
	$role_urutan = DB::table('tbl_approval')->select('urutan')->where('id_jns_uji', $id_jenis_pengujian)->where('role_id', Session::get('_ROLEID'))->where('id_satker', $id_satker)->whereNull('deleted_at')->where('urutan', $next_urutan)->first();
	$inbox		= DB::table('tbl_inbox')->where('id_pengajuan',$id_pengajuan)->where('role', Session::get('_ROLEID'))->where('urutan', $next_urutan)->first();
	$next = DB::table('tbl_approval')->select(DB::raw('min(urutan) as urutan'))->where([['deleted_at', null],['id_jns_uji',$id_jenis_pengujian],['urutan','>', $next_urutan]])->where('id_satker', $id_satker)->orderBy('urutan', 'ASC')->first();
	$jml_next = !empty($next->urutan)? $next->urutan : 0;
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
	$kode_ba =  !empty($kode_ba->no_berita_acara) ? $kode_ba->no_berita_acara : 0; ;
	$kode_samp =  !empty($kode_sample->kode_sample) ? $kode_sample->kode_sample : 0;
	$kode_lhu = !empty($kode_lhu->kode_lhu) ? $kode_lhu->kode_lhu : 0;
	$isi_survey = !empty($pengajuan->survey) ? $pengajuan->survey : 0;

	//echo $kode_sample->kode_sample; $oto->sample
	//$oto->lhu = 1;
	$lhuu = !empty($oto->lhu ) ? $oto->lhu  : 0;
	$samplee = !empty($oto->sample) ? $oto->sample   : 0;
	if($status <> 4)
	{
		$jmlinbox		= DB::table('tbl_inbox')->where('id_pengajuan',$id_pengajuan)->where('status', 1);
		$cekurutan		= DB::table('tbl_inbox')->where('id_pengajuan',$id_pengajuan)->where('status', 1)->first();
	if($cekurutan->urutan <> $next_urutan)
	{
		DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update(array('next_urutan'=>$cekurutan->urutan));
	}
	}

?>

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
				<form role="form" id="form_approve" method="post" enctype="multipart/form-data" action="{{url('pengajuan/upd_status_adendum')}}">
					@csrf
					<!-- text input -->
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label>Penyelia:</label>
								@if($pengajuan->adendum == 4)
									<textarea name="note" id="note" class="form-control" style="width:94%;" rows="3">Approve oleh {{Auth::user()->name}}</textarea>
								@else
									<select class="form-control" name="note" id="note" required>
										@foreach($penyelia_adendum as $raw)
											<option id="{{$raw->id_user}}" value="{{$raw->id_user}}">{{$raw->name}}</option>
										@endforeach
									</select>
								@endif
							</div>
							
							@if($pengajuan->adendum < 4)
								<!-- <div class="form-group">
									<label for="">No Surat</label>
									<input type="text" name="no_surat" id="no_surat" class="form-control" required>
								</div>
								<div class="form-group">
									<label for="">Keterangan</label>
									<input type="text" name="keterangan" id="keterangan" class="form-control" required>
								</div>
								<div class="form-group">
									<label for="">File BA</label>
									<input type="file" name="file" id="file" class="form-control" required>
								</div> -->
							@endif
								<input type="hidden" id="id" name="id" value ="<?php echo $id_pengajuan;?>" />
								<input type="hidden" id="nilai" name="nilai" value ="3" />
								<input type="hidden" id="urutan" name="urutan" value ="<?php echo $next_urutan;?>" />
								<input type="hidden" id="role" name="role" value ="<?php echo $next_role;?>" />
								<input type="hidden" id="id_jenis_pengujian" name="id_jenis_pengujian" value ="<?php echo $id_jenis_pengujian;?>" />
								<input type="hidden" id="jml_approver" name="jml_approver" value ="<?php echo $jml_approver;?>" />
								<input type="hidden" id="id_satker" name="id_satker" value ="<?php echo $id_satker;?>" />
							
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
								foreach($next_approver as $key => $n){
									$val = ''.
									$val = $n->id_user.'Þ'.$n->id_jns_uji.'Þ'.$n->urutan.'Þ'.$n->role_id.'Þ'.$n->id_satker;
									echo '<input type="checkbox" required name="approver[]" value="'.$val.'"'.'id="appr'.$n->id_approval.'"><label >'.$n->name.'</label><br>';
								}
							}elseif ($next_approver->count() == 1) {
								foreach($next_approver as $key => $n){
									$val = ''.
									$val = $n->id_user.'Þ'.$n->id_jns_uji.'Þ'.$n->urutan.'Þ'.$n->role_id.'Þ'.$n->id_satker;
									echo '<input type="checkbox" required name="approver[]" value="'.$val.'"'.'id="appr'.$n->id_approval.'"><label >' .$n->name.'</label><br>';
								}
							}

							?>
						</div>
					</div>
				</form>		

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

<div class="modal fade" id="sampleModal" tabindex="-1" role="dialog" aria-labelledby="sampleModalLabel" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="sampleModalLabel">Addendum</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
				<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<form id="form_addendum" method="post" enctype="multipart/form-data" action="{{url('adendum/upload_ba_adendum')}}">
				@csrf
				<div class="modal-body">
					<div class="form-group">
						<label for="">No Surat</label>
						<input type="text" name="no_surat" id="no_surat" class="form-control" required>
					</div>
					<div class="form-group">
						<label for="">Keterangan Adendum</label>
						<input type="text" name="keterangan" id="keterangan" class="form-control" required>
					</div>
					<div class="form-group">
						<label for="">File BA</label>
						<input type="file" name="file" id="file" class="form-control" required>
					</div>
				</div>
				<div class="modal-footer">
					<input type="hidden" name="id" value="<?php echo $id_pengajuan;?>" />
					<input type="hidden" id="id_sample" name="id_sample" />
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
					<button type="submit" class="btn btn-primary">Save changes</button>
				</div>
			</form>
		</div>
	</div>
</div>

<div class='alert alert-info alert-dismissable' id="success-alert" style="display: none;">
    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
    <div id="id_text"><b>Welcome</b></div>
</div>

<div class="row">
	<div class="col-lg-8">
		<div class="card">
			<div class="card-body">

				<div class="table-responsive">
					<table  class="table table-bordered table-putih-parent">
						<!-- <form name="frm_cat" id="frm_cat" method="post" class="form-horizontal" enctype="multipart/form-data" accept-charset="utf-8" autocomplete="off"> -->


							<tr class="header_kolom">

								<th style="vertical-align: middle; text-align:center"> RINGKASAN ORDER </th>

							</tr>
							<tr>

								<td>
									<table class="table table-putih">
										<tr style="vertical-align:middle;">
											<td width="25%" align="right" class="form-control-label"><label>Nomor Order</label> </td>
											<td width="2%" class="form-control-label"><label> :</label></td>
											<td class="form-control-label">
												<label style="color:#3A3838; font-weight:500;"><?php echo $no_berita_acara;?></label>
											</td>

										</tr>

										<tr style="vertical-align:middle;">
											<td width="25%" align="right" class="form-control-label"><label>Tipe Order</label> </td>
											<td width="2%" class="form-control-label"><label> :</label></td>
											<td class="form-control-label">
												<label style="color:#3A3838; font-weight:500;">{{ $pengajuan->type_bayar }}</label>
											</td>
										</tr>


										<tr style="vertical-align:middle; display: none;">
											<td width="25%" align="right" class="form-control-label"><label>Nama Kontak (*)</label> </td>
											<td width="2%" class="form-control-label"><label> :</label></td>
											<td class="form-control-label">
												<label style="color:#3A3838; font-weight:500;"><?php echo $nama_kontak_pengusul;?></label>
											</td>

										</tr>

										<tr style="vertical-align:middle; display: none;">
											<td width="25%" align="right" class="form-control-label"><label>Alamat Kontak (*)</label> </td>
											<td width="2%" class="form-control-label"><label> :</label></td>
											<td class="form-control-label">
												<label style="color:#3A3838; font-weight:500;"><?php echo $alamat_kontak_pengusul;?></label>
											</td>
										</tr>

										<tr style="vertical-align:middle; display: none;">
											<td width="25%" align="right" class="form-control-label"><label>No Telepon / HP (*)</label> </td>
											<td width="2%" class="form-control-label"><label> :</label></td>
											<td class="form-control-label">
												<label style="color:#3A3838; font-weight:500;"><?php echo $hp_pengusul;?></label>
											</td>
										</tr>

										<tr style="vertical-align:middle; display: none;">
											<td width="25%" align="right" class="form-control-label"><label>Email (*)</label> </td>
											<td width="2%" class="form-control-label"><label> :</label></td>
											<td class="form-control-label">
												<label style="color:#3A3838; font-weight:500;"><?php echo $email_pengusul;?></label>
											</td>
										</tr>



										@if($type == '01')
											<tr style="vertical-align:middle;">
												<td width="25%" align="right" class="form-control-label"><label>Nama Perusahaan</label> </td>
												<td width="2%" class="form-control-label"><label> :</label></td>
												<td class="form-control-label">
												<label style="color:#3A3838; font-weight:500;"><?php echo $company_pengusul;?></label>
												</td>
											</tr>

											<tr style="vertical-align:middle;">
												<td width="25%" align="right" class="form-control-label"><label>Alamat Perusahaan</label> </td>
												<td width="2%" class="form-control-label"><label> :</label></td>
												<td class="form-control-label">
												<label style="color:#3A3838; font-weight:500;"><?php echo $alamat_company_pengusul;?></label>
												</td>
											</tr>

											<tr style="vertical-align:middle;">
												<td width="25%" align="right" class="form-control-label"><label>No Telepon</label> </td>
												<td width="2%" class="form-control-label"><label> :</label></td>
												<td class="form-control-label">
												<label style="color:#3A3838; font-weight:500;"><?php echo $phone_company_pengusul;?></label>
												</td>
											</tr>
										@endif
						

										<tr style="vertical-align:middle;">
											<td width="25%" align="right" class="form-control-label"><label>Tanggal Order</label> </td>
											<td width="2%" class="form-control-label"><label> :</label></td>
											<td class="form-control-label">
											<label style="color:#3A3838; font-weight:500;"><?php echo $tgl_pengujian;?></label>
											</td>

										</tr>

										<tr style="vertical-align:middle;">
											<td width="25%" align="right" class="form-control-label"><label>Jenis Pengajuan</label> </td>
											<td width="2%" class="form-control-label"><label> :</label></td>
											<td class="form-control-label">
											<label style="color:#3A3838; font-weight:500;"><?php echo $jns_pengujian;?></label>
											</td>
										</tr>

										<tr style="vertical-align:middle;">
											<td width="25%" align="right" class="form-control-label"><label>Jenis Pelanggan</label> </td>
											<td width="2%" class="form-control-label"><label> :</label></td>
											<td class="form-control-label">
											<label style="color:#3A3838; font-weight:500;"><?php echo $pengajuan->nama_jp;?></label>
											</td>
										</tr>

										<tr style="vertical-align:middle;">
											<td colspan="3" align="right" class="form-control-label">


												<table id="example88" class="table table-bordered table-striped">
													<thead>
														<tr>
															<th style="text-align:center; width:4%">No.</th>
															<th style="text-align:center; width:20%">Keterangan Alat</th>
															<th style="text-align:center; width:25%">Parameter </th>
															<th style="text-align:center; width:20%">Catatan CS</th>
															<th style="text-align:center; width:20%">Tarif</th>
															<th style="text-align:center; width:10%">Sub Total</th>
														</tr>
													</thead>
													<tbody>
														<?php
															$i =1;
															$total = 0;
															if(!empty($parameter_uji)){
																foreach($parameter_uji as $n){
																	if($n->jenis == 0)
																	$info = '<button type="button" disabled id="info" class="btn btn-primary pull-left btn_edit_param2">Parameter Uji</i></button>';	
																	elseif($n->jenis == 1){
																	$info = '<button type="button" disabled id="info" class="btn btn-success pull-left btn_edit_param2">Alat</i></button>';	
																	}else
																	{
																	$info = '<button type="button" disabled id="info" class="btn btn-warning pull-left btn_edit_param2">Orang</i></button>';		
																	}
																	echo '<tr>';
																	echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
																	echo '<td style="vertical-align: middle;">'.$n->ket_sample.'</td>';
																	echo '<td style="vertical-align: middle;">'.$n->kriteria_uji.'<br>'.$info.'</td>';
																	echo '<td style="vertical-align: middle;">'.$n->catatan_cs.'</td>';
																	echo '<td style="vertical-align: middle;">Rp.'.number_format($n->tarif_kriteria_uji,0,',','.').'</td>';

																	$total = $n->qty * $n->tarif_kriteria_uji;
																	echo '<td style="vertical-align: middle;">Rp.'.number_format($total,0,',','.').'</td>';
																	echo '</tr>';
																	$subtotal = $total + $subtotal;
																}
															}

														if($type == 04)
														{
														$diskon = 0;
														// $diskon = 25;
														}else
														{
														$diskon = 0;
														}
														$total = $subtotal - ($diskon/100*$subtotal);

														$rupiah 	= 'Rp '.number_format($total,0,',','.');

														?>
														<tr style="display:none">
															<td colspan="4"><b>DISKON</b></td>
															<td>
																{{$diskon}} %
															</td>
														</tr>
														<tr>
															<td colspan="5"><b>1. BIAYA</b></td>
															<td>{{$rupiah}}</td>
														</tr>
													</tbody>
												</table>
											
												<div class="row" style="display: none;">
													<div class="col-md-4">
														<table id="example88" class="table table-bordered">
															<tr>
																<td class="table-success">1.BIAYA KALIBRASI:</td>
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
																<td style="text-align: right;"><?php echo 'Rp '.number_format($bsert,0,',','.') ;?></td>
															</tr>
														</table>
													</div>
												</div>   

												<?php
													$ppc = $pengajuan->qty_ppc * 530000 * $pengajuan->jml_hari ;
													$totalall =  $total + $bsert ;
												?>
												
												<div class="row" style="display: none;">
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
													<div class="col-lg-12">
														<table id="example88" class="table table-bordered">
															<tr> 
																<td><b>TOTAL BIAYA</b></td>
																<td style="text-align: right;">
																	<?php echo 'Rp '.number_format($total,0,',','.'); ?>
																</td>
															</tr>
														</table>
													</div>
												</div>


											</td>
										</tr>
							
										<tr style="vertical-align:middle;">
											<td width="100%" align="right" colspan="3" class="form-control-label">
											</td>
										</tr>
									

										<tr style="vertical-align:middle;">
											<td width="100%" align="right" colspan="3" class="form-control-label">
												@if($oto->huji == 1)
													<p class="card-text">
														<table id="example88" class="table table-bordered table-striped">
															<thead>
																<tr>
																	<th style="text-align:left; width:15%">Kode Alat</th>
																	<th style="text-align:left; width:15%">Nama Alat</th>
																	<th style="text-align:left; width:15%">Parameter</th>
																	<th style="text-align:left; width:15%">Acuan</th>
																	<th style="text-align:left; width:10%">Nilai Alat</th>
																	<th style="text-align:left; width:10%">Resolusi</th>
																	<th style="text-align:left; width:10%">Nilai Acuan</th>															
																</tr>
															</thead>
															<tbody>
																<?php
																	$i =1;
																		if (!empty($pic_ppc)) {
																		foreach ($pic_ppc as $h) {
																			$idsampee = $h->id_sample;
																			$idparam = $h->id_parameter_uji;
																			$stu = DB::table('tbl_uji_sample')
																			->where('id_sample',$idsampee)->first();
																			$pra = DB::table('tbl_uji_parameter')
																			->where('id',$idparam)->first();
																			$kodesamp =  !empty($stu->kode_sample) ? $stu->kode_sample : 0;
																			$baku_mutu =  !empty($pra->baku_mutu) ? $pra->baku_mutu : 0;
																			// $param2 = explode('->', $h->kriteria_uji);
																			if($pengajuan->tarif_baru == 'tidak'){
																				$param2 = explode('->', $h->kriteria_uji);
																			}else{
											
																				$param2 = explode('|', $h->kriteria_uji);
																			}
																			$jml = count($param2);
																			if($jml == 2){
																				$param = $param2[0].'->'.$param2[1];	
																			}elseif($jml == 3){
																				$param = $param2[1].'->'.$param2[2];
																			}elseif($jml == 4){
																				$param = $param2[2].'->'.$param2[3];
																			}elseif($jml == 5){
																				$param = $param2[3].'->'.$param2[4];
																			}elseif($jml == 6){
																				$param = $param2[4].'->'.$param2[5];
																			}elseif($jml == 7){
																				$param = $param2[5].'->'.$param2[6];
																			}elseif($jml == 8){
																				$param = $param2[6].'->'.$param2[7];
																			}elseif($jml == 9){
																				$param = $param2[7].'->'.$param2[8];
																			}else{
																				$param = $param2[8].'->'.$param2[9];
																			}
																			echo '<tr>';
																			echo '<td align="center" style="vertical-align: middle;">' . $kodesamp . '.</td>';
																			echo '<td style="vertical-align: middle;"><div style="word-wrap: break-word; width: 90px;">' . $stu->ket_sample. '</div></td>';
																			echo '<td style="vertical-align: middle;">' . $param . '</td>';
																			echo '<td style="vertical-align: middle;">' . $h->kl_acuan . '</td>';
																			echo '<td style="vertical-align: middle;">' . $h->kl_nilai_alat . '</td>';
																		echo '<td style="vertical-align: middle;">' . $stu->kl_resolusi . '</td>';
																			echo '<td style="vertical-align: middle;">' . $h->kl_nilai_acuan . '</td>';
																			
																			echo '</tr>';
																			}
																		}


																?>
															</tbody>
														</table>
													</p>
												@endif											

												<button type="button" class="btn btn-success" id="print" style="margin-left:10px; width: 175px;"><i class="fa fa-file-o"></i> Lihat Penawaran</button>
												<button class="btn btn-success" id="unduh_order_excel" style="margin-left: 10px;"><i class="fa fa-download"></i> Unduh Order</button>

											</td>
										</tr>

									</table>
								</td>
							</tr>
							
						<!-- </form> -->
							<tr>
								<td>

									<h5 class="card-title">SAMPLE</h5>
									<div class="row">
										<div class="col-md-12">
											<div class="form-group">
													<table id="example88" class="table table-bordered table-striped">
														<thead>
															<tr>
																<th style="text-align:center; width:4%">No</th>
																<th style="text-align:center; width:20%">Kode LHU</th>
																<th style="text-align:center; width:20%">Kode Sample</th>
																<th style="text-align:center; width:27%">Jenis Sample</th>
																<th style="text-align:center; width:27%">Nama Sample</th>
																<th style="text-align:center; width:35%">Acuan</th>
																<th style="text-align:center; width:20%">Keterangan Sample</th>
																<th style="text-align:center; width:20%">Keterangan LHU</th>
																<th style="text-align:center; width:20%">Aksi</th>
															</tr>
														</thead>
														<tbody>
															<?php
															$i = 1;
															if (!empty($sample)) {
																foreach ($sample as $h) {
																	$tgl = date("d-M-y H:i", strtotime($h->created_at));
																	$info = '';
																	$info = $h->id_sample;
																	$lat = '';
																	$lot = '';
																	if($h->latlot != '-' && $h->latlot != null && $h->latlot != ''){
																		$lat = 'LAT : <p id="latlot-'.$h->id_sample.'">'.$h->latlot.'</p>';
																	}else{
																		$lat = '';
																	}
																	if($h->latlot2 != '-' && $h->latlot2 != null && $h->latlot2 != ''){
																		$lot = 'LOT : <p id="latlot2-'.$h->id_sample.'">'.$h->latlot2. '</p>';
																	}else{
																		$lot = '';
																	}
															?>
																
																<tr>
																	<td align="center" style="vertical-align: middle;"> <?= $i++ ?></td>
																	<td style="vertical-align: middle;"> <?= $h->kode_lhu ?></td>
																	<td style="vertical-align: middle;"> <?= $h->kode_sample ?></td>
																	<td style="vertical-align: middle;"> <?= $h->nama_bahan ?></td>
																	<td style="vertical-align: middle;"> <?= $h->ket_sample ?> <br><?php echo $lat.$lot; ?></td>
																	<td style="vertical-align: middle;"> <?= $h->acuan ?></td>
																	
																	<td style="vertical-align: middle;"> <?= $h->keterangan ?></td>
																	<td style="vertical-align: middle;"> <?= $h->ket_standart ?></td>
																	<td style="vertical-align: middle;">															
																		<button type='button' id="<?php echo $info; ?>" class='btn btn-success pull-left inputres2'> <i class='fa fa fa-upload'></i></button>																												
																	</td>
																</tr>
															<?php													
																	}
																}
															?>
														</tbody>
													</table>
											</div>
										</div>
									</div>
											

									<h5 class="card-title">SAMPLE ADDENDUM</h5>
									
									<p class="card-text">

										<input type="hidden" name="id_pengajuan" id="id_pengajuan" value="{{$pengajuan->id_pengajuan}}">
										<div class="row">
											<div class="col-md-12">
												<div class="form-group">
														<table id="example88" class="table table-bordered table-striped">
															<thead>
																<tr>
																	<th style="text-align:center; width:4%">No</th>
																	<th style="text-align:center; width:20%">Kode LHU</th>
																	<th style="text-align:center; width:27%">Jenis Sample</th>
																	<th style="text-align:center; width:27%">Nama Sample</th>
																	<th style="text-align:center; width:35%">Acuan</th>
																	<th style="text-align:center; width:20%">Keterangan Sample</th>
																	<th style="text-align:center; width:20%">Keterangan LHU</th>
																	<th style="text-align:center; width:20%">Keterangan Adendum</th>
																	<th style="text-align:center; width:20%">No Surat</th>
																	<th style="text-align:center; width:20%">File BA</th>
																	<th style="text-align:center; width:20%">Tanggal Addendum</th>
																	<th style="text-align:center; width:20%">Aksi</th>
																</tr>
															</thead>
															<tbody>
																<?php
																$i = 1;
																if (!empty($sample_adendum)) {
																	foreach ($sample_adendum as $h) {
																		$tgl = date("d-M-y H:i", strtotime($h->created_at));
																		$info = '';
																		$info = $h->id_sample_adendum.'Þ'.$h->nama_bahan.'Þ'.$h->ket_sample.'Þ'.$h->lokasi.'Þ'.$h->acuan.'Þ'.$h->ket_standart.'Þ'.$h->keterangan;
																		$lat = '';
																		$lot = '';
																		if($h->latlot != '-' && $h->latlot != null && $h->latlot != ''){
																			$lat = 'LAT : <p id="latlot-'.$h->id_sample.'">'.$h->latlot.'</p>';
																		}else{
																			$lat = '';
																		}
																		if($h->latlot2 != '-' && $h->latlot2 != null && $h->latlot2 != ''){
																			$lot = 'LOT : <p id="latlot2-'.$h->id_sample.'">'.$h->latlot2. '</p>';
																		}else{
																			$lot = '';
																		}

																		if($h->file_ba_adendum){
																			$download = '';
																			$download = URL('LHU/'.$h->file_ba_adendum);
																			$link = '<a href="'.$download.'" target="_blank" ><i class="icon-download-alt"> </i> '.$h->file_ba_adendum.' </a>' ;
																			$file_ba_adendum_sample = $link;									
																		}
																?>
																	
																	<tr>
																		<td align="center" style="vertical-align: middle;"> <?= $i++ ?></td>
																		<td style="vertical-align: middle;"> <?= $h->kode_lhu ?></td>
																		<td style="vertical-align: middle;"> <?= $h->nama_bahan ?></td>
																		<td style="vertical-align: middle;"> <?= $h->ket_sample ?> <br><?php echo $lat.$lot; ?></td>
																		<td style="vertical-align: middle;"> <?= $h->acuan ?></td>
																		
																		<td style="vertical-align: middle;"> <?= $h->keterangan ?></td>
																		<td style="vertical-align: middle;"> <?= $h->ket_standart ?></td>
																		<td style="vertical-align: middle;"> <?= $h->keterangan_adendum ?></td>
																		<td style="vertical-align: middle;"> <?= $h->no_surat_adendum ?></td>
																		<td style="vertical-align: middle;"> <?= $file_ba_adendum_sample ?></td>
																		<td style="vertical-align: middle;"> <?= $h->tgl_adendum ?></td>
																		<td>
																			@if($pengajuan->adendum == 4 and $h->kode_lhu == null)
																				<form role="form" action="{{url('pengajuan/HASILSAMPLEADENDUM')}}" method="post">
																					@csrf
																					<input type="hidden" name="id" id="id" value="{{$h->id_sample_adendum}}">
																					<button type="submit" class="btn btn-success" id="save">Generate Kode LHU</button>
																				</form>
																			@endif
																		</td>
																	</tr>
																<?php													
																		}
																	}
																?>
															</tbody>
														</table>
												</div>
											</div>
										</div>
											
									</p>

									<h5 class="card-title"> HASIL ADDENDUM</h5>

									<p class="card-text">

											@if($selected_param_adendum->isNotEmpty())

												<form role="form" id="form_users" autocomplete="off">
													{{ csrf_field() }}
													<input type="hidden" name="id_pengajuan" id="id_pengajuan" value="{{$pengajuan->id_pengajuan}}">
													<div class="row">
														<div class="col-md-12">
															<div class="form-group">
																	<table class="table table-responsive table-bordered">
																		<tr>
																			<th style="text-align:left; width:10%">Kode Sample</th>
																			<th style="text-align:left; width:10%">Parameter Uji</th>
																			<th style="text-align:left; width:10%">Keterangan</th>
																			<th style="text-align:left; width:15%">Hasil Uji</th>
																			<th style="text-align:left; width:15%">Satuan</th>
																			<th style="text-align:left; width:10%">Persyaratan/Baku Mutu</th>
																			<th style="text-align:left; width:10%">Metode Uji</th>
																			<th style="text-align:left; width:10%">Status</th>

																		</tr>

																		@foreach($selected_param_adendum as $s)
																			<?php
																			if($s->tipe == 1){
																				$st = "Insitu";
																			}else{
																				$st = "Laboratorium";
																			}
																			$idsampee = $s->id_sample;
																			$idparam = $s->id_parameter_uji;
																			$stu = DB::table('tbl_uji_sample')
																			->where('id_sample',$idsampee)->first();
																			$pra = DB::table('tbl_uji_parameter')
																			->where('id',$idparam)->first();
																			$kodesamp =  !empty($stu->kode_sample) ? $stu->kode_sample : 0;
																			$ketsamp =  !empty($stu->ket_sample) ? $stu->ket_sample : "";
																			$catatan_analis =  !empty($s->catatan_analis) ? $s->catatan_analis : 0;
																			$baku_mutu =  !empty($pra->baku_mutu) ? $pra->baku_mutu : 0;

																			if($s->st == 2)
																			{
																			$status = "Approve";
																			}
																			else if($s->st == 3)
																			{
																			$status = "Reject";
																			}
																			else
																			{
																			$status = "Update Analis";
																			}
																			?>
																			<tr>
																				<?php
																				$info = $s->id_tr.'Þ'.$s->hasil_analisa.'Þ'.$s->standart.'Þ'.$s->bakumutu.'Þ'. $s->satuan.'Þ'.$s->metode_uji.'Þ'.$s->id_pengajuan.'Þ'.$s->id_param.'Þ'.$s->user_id.'Þ'.$catatan_analis;
																				$info2 = $s->id_tr.'Þ'.$s->catatan_analis;
																				// $param2 = explode('->', $s->kriteria_uji);
																				if($pengajuan->tarif_baru == 'tidak'){
																					$param2 = explode('->', $s->kriteria_uji);
																				}else{
												
																					$param2 = explode('|', $s->kriteria_uji);
																				}
																				$jml = count($param2);
																					
																				if($jml == 3){
																					$param = $param2[1].'->'.$param2[2];
																				}elseif($jml == 2)
																				{
																					$param = $param2[0].'->'.$param2[1];	
																				}
																				elseif($jml == 4){
																					$param = $param2[2].'->'.$param2[3];
																				}else {
																					$param = $param2[3].'->'.$param2[4];
																				}

																				?>										
																				<td width="10%" class="form-control-label"><div style="word-wrap: break-word; width: 90px;"><b>{{$kodesamp}}<br>{{$ketsamp}} </b></div></td>
																				<td width="10%" class="form-control-label"><label>{{$param}} </label></td>
																				<td width="10%" class="form-control-label"><label>{!! $catatan_analis !!} <!--<button type="button" id='{{$info2}}' class="btn btn-success pull-left edit_param3"><i class="fa fa-edit"> Update</i></button> --></label></td>
																				<td width="15%" class="form-control-label">
																				
																								<label>{{$s->hasil_analisa}}</label>
																				</td>
																			
																				<td width="20%" class="form-control-label"><label>{{$s->satuan}} </label></td>
																				<td width="20%" class="form-control-label"><label>{{$s->standart}} </label></td>
																				<td width="20%" class="form-control-label"><label>{{$s->metode_uji}} </label></td>

																				<td width="20%" class="form-control-label">
																					@if(!empty($role_urutan))
																						@if ($next_urutan == $role_urutan->urutan && $inbox->status < 3)
																							@if($oto->isihasiluji == 1 && $s->st != 2)
																							@else
																								<label>{{$status}}</label>
																							@endif
																						@else
																							<label>{{$status}}</label>
																						@endif
																					@else
																						<label>{{$status}}</label>
																					@endif
																				</td>
																			</tr>

																		@endforeach
																	</table>
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-md-8">
														</div>
														<div class="col-md-4">
															<?php
															if($jml_st > 0 || $jml_st2 > 0 && $next_urutan == 8)
															{

																// echo '<button class="btn btn-success" id="save">Proses Hasil</button>';
																//<a href="#" title="save" id="{{$info}}" class="save"><button class="btn btn-success"> Update</button></a>
															}
															?>
														</div>
													</div>
												</form>
											@endif
									</p>
									
									
									@if($pengajuan->adendum == 0 && $file_ba_adendum)
										<div class="box-footer" style="height:30px; float:right;">
											<button type="button" class="btn btn-success btn_apprs"><i class="fa fa-check"></i> Approve</button>
										</div>
									@elseif($pengajuan->adendum == 4)
										<div class="box-footer" style="height:30px; float:right;">
											<button type="button" class="btn btn-danger btn_rej" style="margin-left:390px;"><i class="glyphicon glyphicon-remove"></i> Reject</button>
										
											<button type="button" class="btn btn-success btn_appr"><i class="fa fa-check"></i> Approve</button>
										
										</div>
									@endif

								</td>
							</tr>
					</table>
				</div>

				<form action="{{ url('/kalibrasi/unduhOrderExcel')}}" method="POST" style="display : none;">
						{{ csrf_field() }}
						<input name="id_pengajuan" value="{{$id_pengajuan}}" />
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
				<table  class="table table-reponsive">
					<form name="frm_cat" id="frm_cat" method="post" class="form-horizontal" enctype="multipart/form-data" accept-charset="utf-8" autocomplete="off">

						<tr>

							<td style="border:none;">

								<ul class="todo-list ui-sortable">
									<?php
										$status_name = '';
										$date_point = '';
										if($status == 4){
											echo '<li style="background:#00a65a !important; font-size:12px; color:#fff;">
											<span class="text">Completed<br/>'.$updated_at.'</span>

											</li>';
										}
										if($status == 2){
											echo '<li style="background:#dd4b39 !important; font-size:12px; color:#fff;">
											<span class="text">Rejected<br/>'.$updated_at.'</span>

											</li>';
										}
										foreach($history as $ph){
											$date_point = '';
											$notes = '';
											
											if(($ph->status == 3 || $ph->status == 2) && $ph->urutan == 0){
											}else{
												$date_point = date("d-M-y H:i", strtotime($ph->created_at));
												if($ph->status == 1){
													$status_name = "Pengajuan";
													echo '<li style="background:#d2d6de; font-size:12px; color:#0A2D93;">';
												}
												if($ph->status == 2){
													echo '<li style="background:#d2d6de; font-size:12px; color:#dd4b39;">';
													$status_name = "Rejected by ".$ph->name." - $ph->nama_level";
													$notes = !empty($ph->notes) ? $ph->notes : '-';
													$notes = '<br/>Note : '.$notes;
												}
												if($ph->status == 3){
													echo '<li style="background:#d2d6de; font-size:12px;">';
													$status_name = "Approved by ".$ph->name." - $ph->nama_level";
													$notes = !empty($ph->notes) ? $ph->notes : '-';
													$notes = '<br/>Note : '.$notes;
												}
													echo	'<span class="text">'.$status_name.''.$notes.'<br/>'.$date_point.'</span>
												</li>'; 
											}
											// echo '<span class="direct-chat-text"><b>'.ucwords($ph['nama_course']).'</b><br/>'.$date_point.'</span>';
											// echo '</div>';
										}

										echo '<li style="background:#4aa0df !important; font-size:12px; color:#fff;">
											<span class="text">ADENDUM<br/>'.$updated_at.'</span>

											</li>';
										foreach($history as $ph){
											$date_point = '';
											$notes = '';
											
											if(($ph->status == 3 || $ph->status == 2) && $ph->urutan == 0){
												$date_point = date("d-M-y H:i", strtotime($ph->created_at));
												if($ph->status == 1){
													$status_name = "Pengajuan";
													echo '<li style="background:#d2d6de; font-size:12px; color:#0A2D93;">';
												}
												if($ph->status == 2){
													echo '<li style="background:#d2d6de; font-size:12px; color:#dd4b39;">';
													$status_name = "Rejected by ".$ph->name." - $ph->nama_level";
													$notes = !empty($ph->notes) ? $ph->notes : '-';
													$notes = '<br/>Note : '.$notes;
												}
												if($ph->status == 3){
													echo '<li style="background:#d2d6de; font-size:12px;">';
													$status_name = "Approved by ".$ph->name." - $ph->nama_level";
													$notes = !empty($ph->notes) ? $ph->notes : '-';
													$notes = '<br/>Note : '.$notes;
												}
													echo	'<span class="text">'.$status_name.''.$notes.'<br/>'.$date_point.'</span>
												</li>'; 
											}else{
											}
											// echo '<span class="direct-chat-text"><b>'.ucwords($ph['nama_course']).'</b><br/>'.$date_point.'</span>';
											// echo '</div>';
										}
									?>
								</ul>

							</td>
						</tr>
						<tr class="header_kolom">

							<th style="vertical-align: middle; text-align:left"> STATUS APPROVAL  </th>
						</tr>
						<tr>
							<td style='text-align:left;vertical-align:middle'>

								<ul class="todo-list ui-sortable">
									<?php

										// if($status == 4){
										// 	echo '<li style="background:#00a65a !important; font-size:12px; color:#fff;">
										// 	<span class="text">Completed<br/>'.$updated_at.'</span>

										// 	</li>';
										// }else
										// {
											// foreach($statuse as $ph1){
												if($status_adendum){
													$status_name = "Menunggu Dari";
												echo '<li style="background:#d2d6de; font-size:12px; color:#0A2D93;">';
												echo	'<span class="text">'.$status_name.' : '.$status_adendum->name.'</span>
						
											</li>';
												}
											// }
										// }
									?>
								</ul>

							</td>
						</tr>
						@if ($status == 4 || $next_urutan > 12)
							<tr class="header_kolom">
								<th style="vertical-align: middle; text-align:left">DOWNLOAD FILE LHU </th>
							</tr>

							<tr>
								<td style='text-align:left;vertical-align:middle'>

									<?PHP
									//.echo '<button type="button" class="btn btn-danger pull-right" id="upload2" name="upload2"  style="margin-left:10px;">UPLOAD E-Billing </button>';
									//$no_billing
									if($file_lhu){
										$download = '';
										$download = URL('LHU/'.$file_lhu2);
										$link = '<a href="'.$download.'" target="_blank" ><i class="icon-download-alt"> </i> '.$file_lhu2.' </a>' ;
										//$no_billing
										echo "File LHu :" .$link;
									}else
									{
										echo "Menunggu Upload";	
									}	
									//if($no_billing){

									//echo "<br>No LHU : ".$no_billing;
									//}
									?>
								</td>
							</tr>

							<tr class="header_kolom">
								<th style="vertical-align: middle; text-align:left">PREVIEW HASIL </th>
							</tr>

							<tr>
								<td style='text-align:left;vertical-align:middle'>

									<button type="button" class="btn btn-success" id="printlhu" style="margin-left:10px;">PREVIEW HASIL</button>

								</td>
							</tr>

							@if($pengajuan->adendum >= 4)
								<tr class="header_kolom">
									<th style="vertical-align: middle; text-align:left">PREVIEW HASIL ADDENDUM</th>
								</tr>
								<tr>
									<td style='text-align:left;vertical-align:middle'>

										<button type="button" class="btn btn-success" id="printlhu_aden" style="margin-left:10px;">PREVIEW HASIL ADDENDUM</button>

									</td>
								</tr>
							@endif
						@endif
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

						<tr class="header_kolom">
							<th style="vertical-align: middle; text-align:left">Upload HASIL</th>
						</tr>

						<tr class="header_kolom">
							<th style="vertical-align: middle; text-align:left">File BA</th>
						</tr>

						<tr>
							<td style='text-align:left;vertical-align:middle'>
								<?PHP
									if($file_ba_adendum){
										$download = '';
										$download = URL('LHU/'.$file_ba_adendum);
										$link = '<a href="'.$download.'" target="_blank" ><i class="icon-download-alt"> </i> '.$file_ba_adendum.' </a>' ;
										echo "File BA :" .$link."<br><br>";									
									}
								?>
							</td>
						</tr>
				</table>
			</div>

			<div class="modal fade" role="dialog" id="modalttd">
					<div class="modal-dialog" style="width:370px">
						<div class="modal-content">
						<div class="modal-header">
						<h4 class="modal-title"><strong>Tanda Tangan LHU</strong></h4>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">×</span></button>
						</div>
						<div class="modal-body">
						
							<label>Username</label>
							<input type="hidden" name="id_sample2" id="id_sample2" value="" class="form-control">
							<input type="text" name="username" id="username" class="form-control">				

							<label>Password</label>
							<input type="text" name="pss" id="pass" class="form-control">		

							<label>Nama Lengkap</label>
							<input type="text" name="nama_ttd" id="nama_ttd" class="form-control">					
							<label><p class="text-danger">** Fitur ini pengganti tanda tangan basah, mohon jangan dishare username dan password (username : admin password : admin)</p></label>
									
						</div>
						
						<div class="modal-footer">
							<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
							<button type="button" class="btn btn-warning tbh_ttd" id="tbh_ttd">Sign</button>
						</div>
						</div>
						<!-- /.modal-content -->
					</div>
					<!-- /.modal-dialog -->
			</div>

			<div class="modal fade" role="dialog" id="confirm_printlhu">
				<div class="modal-dialog" style="width:600px">
					<div class="modal-content">
						<div class="modal-header">
							<h4 class="modal-title"><strong>Print LHU</strong></h4>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">X</span></button>

						</div>

						<div class="modal-body">
							<div class="row">
								<div class="col-md-12">
									<label>Jenis Tampilan :</label><span class="label label-danger pull-right layanan_uji_error"></span><br>
									<div class="radio-inline">
										<label>
											<input type="radio" name="opsiLayanan" id="opsi1" value="1" checked="checked">
											Asli
										</label>
									</div>
									<div class="radio-inline">
										<label>
											<input type="radio" name="opsiLayanan" id="opsi2" value="2">
											Salinan<br>
										</label>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-12">
									<input type="hidden" name="id_pengajuan" id="id_pengajuan" value="{{$id_pengajuan}}">
									<div class="form-group">
										<label><br>Pilih Kode Sample</label><span class="label label-danger pull-right sample_uji_error"></span>
										<select name="kodesample" id="kodesample" class="form-control">
											@if(!empty($sample))
											@foreach($sample as $l2)
											<option id="{{$l2->id_sample}}" value="{{$l2->id_sample}}">{{$l2->kode_sample}} | {{$l2->ket_sample}}</option>
											@endforeach
											@endif
										</select>
									</div>
									<div class="form-group">
										<label><br>Pilih Template</label><span class="label label-danger pull-right sample_uji_error"></span>
										<select name="template" id="template" class="form-control">								
										<option id="t1" value="t1">Elektronik</option>
										<option id="t2" value="t2">Cap Basah</option>
										</select>
									</div>
									<div class="form-group">
									<label><br>Pilih KOP</label><span class="label label-danger pull-right sample_uji_error"></span>
									<select name="kop" id="kop" class="form-control">
											@if(!empty($kop))
											@foreach($kop as $data)
											<option value="{{$data->id}}">{{$data->nama}}</option>
											@endforeach
											@endif
										</select>
									</div>
                            <div class="form-group">
                                <label><br>Pilih KOP Lampiran</label><span
                                    class="label label-danger pull-right sample_uji_error"></span>
                                <select name="kop_lampiran" id="kop_lampiran" class="form-control">
                                    <option value="0">Kosong</option>
                                    @if (!empty($kop))
                                        @foreach ($kop as $data)
                                            <option value="{{ $data->id }}">{{ $data->nama }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
									<div class="form-group">
									<label><br>Pilih Judul</label><span class="label label-danger pull-right sample_uji_error"></span>
									<select name="judul" id="judul" class="form-control">
											<option value="0">Kosong</option>
											@if(!empty($judul))
											@foreach($judul as $data)
											<option value="{{$data->id}}">{{$data->nama}}</option>
											@endforeach
											@endif
										</select>
									</div>
									<div class="form-group">
									<label><br>Pilih Footer</label><span class="label label-danger pull-right sample_uji_error"></span>
									<select name="footer" id="footer" class="form-control">
											@if(!empty($footer))
											@foreach($footer as $data)
											<option value="{{$data->id}}">{{$data->nama}}</option>
											@endforeach
											@endif
										</select>
									</div>
									<div class="form-group">
									<label><br>Pilih Footnote</label><span class="label label-danger pull-right sample_uji_error"></span>
									<select name="footnote" id="footnote" class="form-control">
											@if(!empty($footnote))
											@foreach($footnote as $data)
											<option value="{{$data->id}}">{{$data->nama}}</option>
											@endforeach
											@endif
										</select>
									</div>
									<div class="form-group">
									<label><br>Pilih Tembusan</label><span class="label label-danger pull-right sample_uji_error"></span>
									<select name="tembusan" id="tembusan" class="form-control">
											@if(!empty($tembusan))
											@foreach($tembusan as $data)
											<option value="{{$data->id}}">{{$data->nama}}</option>
											@endforeach
											@endif
										</select>
									</div>
									<div class="form-group">
									<label><br>Pilih Watermark</label><span class="label label-danger pull-right sample_uji_error"></span>
									<select name="watermark" id="watermark" class="form-control">
											<option value="0">Kosong</option>
											@if(!empty($watermark))
											@foreach($watermark as $data)
											<option value="{{$data->id}}">{{$data->nama}}</option>
											@endforeach
											@endif
										</select>
									</div>
									<div class="form-group">
									<label><br>Pilih TTD Kiri</label><span class="label label-danger pull-right sample_uji_error"></span>
									<select name="ttd_kiri" id="ttd_kiri" class="form-control">
											<option value="0">Kosong</option>
											@if(!empty($ttd))
											@foreach($ttd as $data)
											<option value="{{$data->id}}">{{$data->nama}}</option>
											@endforeach
											@endif
										</select>
									</div>
									<div class="form-group">
									<label><br>Pilih TTD Kanan</label><span class="label label-danger pull-right sample_uji_error"></span>
									<select name="ttd_kanan" id="ttd_kanan" class="form-control">
											@if(!empty($ttd))
											@foreach($ttd as $data)
											<option value="{{$data->id}}">{{$data->nama}}</option>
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
</div>
<link href="{{url('assets/datetimepicker/jquery.datetimepicker.css')}}" rel="stylesheet" type="text/css" />
<script src="{{url('assets/datetimepicker/jquery.datetimepicker.js')}}"></script>
<script>

	$("#unduh_order_excel").click(function(){
		$("#tbn_unduh_order").click();
		return false;
	});

	$(document).ready(function () {
	var date_now = '<?php echo date('d/m/Y');?>';
	$('#tgl_mulai').datetimepicker({
		dayOfWeekStart : 1,
		changeYear: false,
		timepicker:false,
		scrollInput:false,
		//format:'y-m-d',
		lang:'en',
		minDate: date_now
	});

	$('#tgl_berakhir').datetimepicker({
		dayOfWeekStart : 1,
		changeYear: false,
		timepicker:false,
		scrollInput:false,
		//format:'d-m-Y',
		lang:'en',
		minDate: date_now
	});

	$('#btn_survey').click(function(){
	//alert('isi survey');
	var id_pengajuan 	= "{{$id_pengajuan}}";
	var url = "{{ URL('isisurvey') }}/3/"+id_pengajuan;
	window.location.href = url;
	});
	$('#bayar').click(function(){
		$('#confirm_bayar').modal({
			backdrop: 'static',
			keyboard: false
		});
		$('#confirm_bayar').modal('show');

		$('.bayar').click(function(){
			var url 			= "{{ URL('pengajuan/upd_bayar') }}";
			var id_pengajuan 	= "{{$id_pengajuan}}";
			var lunas			= 1;
			$.ajax({
				data : {id_pengajuan : id_pengajuan, lunas: lunas, _token: "{{ csrf_token() }}"},
				url : url,
				type : "POST",
				success:function(response){
					$('#confirm_bayar').modal('hide');
					var status = 'diterima';

					$("#id_text").html('<b>Success,</b> Pembayaran untuk pengajuan no '+id_pengajuan+' telah '+status);
					$("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
						$("#success-alert").alert('close');
						location.reload();
					});
				},
				error:function(XMLHttpRequest){
					console.log(XMLHttpRequest);
				}
			});
		});
	});

	$('.x_lhu').click(function(){
		$('#sample_lhu').modal({
			backdrop: 'static',
			keyboard: false
		});
		$('#sample_lhu').modal('show');
		var val = $(this).get(0).id;
		var dt = val.split('Þ');
		var id_sample  = dt[0];
		var kode_lab = dt[1];
		var kode_lhu = "{{$kode_lhu}}";
		var id_pengajuan 	= "{{$id_pengajuan}}";

		var currentTime = new Date()
		var year = currentTime.getFullYear();
		var bln = currentTime.getMonth();
		var bln = bln +1;
		year = year.toString().substr(-2);
		//bln = m.toString();
		var pbln = (''+bln).length;

		if(bln == 1)
		{
		blne = "I";
		}else if(bln == 2)
		{
		blne = "II";
		}
		else if(bln == 3)
		{
		blne = "III";
		}
		else if(bln == 4)
		{
		blne = "IV";
		}
		else if(bln == 5)
		{
		blne = "V";
		}
		else if(bln == 6)
		{
		blne = "VI";
		}
		else if(bln == 7)
		{
		blne = "VII";
		}
		else if(bln == 8)
		{
		blne = "VIII";
		}
		else if(bln == 9)
		{
		blne = "IX";
		}
		else if(bln == 10)
		{
		blne = "X";
		}
		else if(bln == 11)
		{
		blne = "XI";
		}
		else
		{
		blne = "XII";
		}
			var kode_satker = "{{$kode_satker}}";
			var url 	= "{{ URL('pengajuan/gen_lhu') }}";
			$.ajax({
				data : {kode_satker:kode_satker,id_sample:id_sample,id_pengajuan : id_pengajuan,bln:blne,year:year, _token: "{{ csrf_token() }}"},
				url : url,
				type : "POST",
				success:function(response){
					$('#x_lhu').modal('hide');
					var status = 'LHU telah update';
				//	$("#id_text").html('<b>Success,</b> Generate kode LHU');
					$("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
						$("#success-alert").alert('close');
						location.reload();
					});
				},
				error:function(XMLHttpRequest){
					console.log(XMLHttpRequest);
				}
			});

	});
	$('.printlhu2').click(function(){
		var val = $(this).get(0).id;
		//alert(val);

		var akses 			= "{{$akses}}";
		var id_pengajuan 	= "{{$id_pengajuan}}";

		var url 			= "{{ URL('form3/hasil_uji') }}/"+val+'/t1';
		window.open(url, '_blank');

	});
	$('.printlhuadendum').click(function(){
		var val = $(this).get(0).id;
		//alert(val);

		var akses 			= "{{$akses}}";
		var id_pengajuan 	= "{{$id_pengajuan}}";

		var url 			= "{{ URL('form_adendum/hasil_uji') }}/"+val+'/t1';
		window.open(url, '_blank');

	});

	$('.tambahlab').click(function(){
	$('#modallab').modal({
	backdrop: 'static',
	keyboard: false
	});
	$('#modallab').modal('show');

	});

	$('.tambahppc').click(function(){
	$('#modalppc').modal({
	backdrop: 'static',
	keyboard: false
	});

	$('#modalppc').modal('show');
	});

	$('.tambahjdw').click(function(){
	$('#modaljdw').modal({
	backdrop: 'static',
	keyboard: false
	});
	$('#modaljdw').modal('show');
	});

	$('.x_sample').click(function(){
		$('#sample_kode').modal({
			backdrop: 'static',
			keyboard: false
		});
		$('#sample_kode').modal('show');
		var val = $(this).get(0).id;
		var dt = val.split('Þ');
		var id_sample  = dt[0];
		var kode_lab = dt[1];
		var kode_sampe = "{{$kode_samp}}";


		kode_sampe = kode_sampe.toString().substr(-6);
		kode_sampe = parseInt(kode_sampe)+1;
		//alert(kode_sampe);
		var pjg = (''+kode_sampe).length;
		if(pjg == 1)
		{
		kode_sampe = "00000" + kode_sampe;
		}else if(pjg == 2)
		{
		kode_sampe = "0000" + kode_sampe;
		}else if(pjg == 3)
		{
		kode_sampe = "000" + kode_sampe;
		}else if(pjg == 4)
		{
		kode_sampe = "00" + kode_sampe;
		}else if(pjg == 5)
		{
		kode_sampe = "0" + kode_sampe;
		}
		else
		{
		kode_sampe =  kode_sampe;
		}
		var nomor_sample = "S"+kode_lab+kode_sampe;

		$("#no_sample").text(nomor_sample);
		$('#no_sample2').val(nomor_sample);

		//alert('sarwo');

		$('.update_sample').click(function(){
			var url 			= "{{ URL('pengajuan/gen_sample') }}";
			$("#update_sample").attr("disabled", true);
			$.ajax({
				data : {id_sample : id_sample,kode:nomor_sample, _token: "{{ csrf_token() }}"},
				url : url,
				type : "POST",
				success:function(response){
					$('#sample_kode').modal('hide');
					var status = 'telah update';

					$("#id_text").html('<b>Success,</b> kode sample  '+ nomor_sample +' telah '+status);
					$("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
						$("#success-alert").alert('close');
						location.reload();
						$("#update_sample").attr("disabled", false);
					});
				},
				error:function(XMLHttpRequest){
					console.log(XMLHttpRequest);
				}
			});
		});
	});
	$('.tbh_ttd').click(function(){
		
	var id_sample	= $('#id_sample2').val();
	var username	= $('#username').val();
	var nama_ttd	= $('#nama_ttd').val();
	var pass	= $('#pass').val();
	if(username != 'admin' && pass != 'admin'){
	alert('username dan password tidak sesuai');
	return false;	
	}

	var id      = <?php echo $id_pengajuan;?>;
	var url 	= "{{ URL('pengajuan/ttdlhu') }}";
	$("#tbh_ttd").attr("disabled", true);

		$.ajax({
			data : {id_pengajuan : id, id_sample: id_sample,nama_ttd:nama_ttd,username: username,pass: pass , _token: "{{ csrf_token() }}"},
			url : url,
			type:'POST',
			url : url,
			error:function(XMLHttpRequest){console.log(XMLHttpRequest)},
			success:function(response){

				if(response != 'taken'){

					$('#frm_user').modal('hide');
					$("#id_text").html('<b>Success,</b> Tambah TTD LHU');
					$("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
						$("#success-alert").alert('close');
						location.reload();
						$("#tbh_ttd").attr("disabled", false);
					});
				}
			}
		})

	});
	$('#upload2').click(function(){
	var id_pengajuan 	= "{{$id_pengajuan}}";
	$('#no_berita_acara').val(id_pengajuan);
	var url 	= "{{ URL('Upload') }}/adendum"+"/"+id_pengajuan;
	$(location).attr('href',url);
	//$(location).attr('href',url);

	});

	$('#upload').click(function(){
	var id_pengajuan 	= "{{$id_pengajuan}}";
	$('#no_berita_acara').val(id_pengajuan);
	$('#uploadfrm').modal('show');
	});

	$('#updateBA').click(function(){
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
		kode_ba = parseInt(kode_ba)+1;
		var pjg = (''+kode_ba).length;

		if(pjg == 1)
		{
		kode_ba = "00000" + kode_ba;
		}else if(pjg == 2)
		{
		kode_ba = "0000" + kode_ba;
		}else if(pjg == 3)
		{
		kode_ba = "000" + kode_ba;
		}else if(pjg == 4)
		{
		kode_ba = "00" + kode_ba;
		}else if(pjg == 5)
		{
		kode_ba = "0" + kode_ba;
		}
		else
		{
		kode_ba =  kode_ba;
		}

		var kode = "O"+kode_satker+ ""+kode_uji+kode_type+kode_bayar+ "" +kode_ba;

		$("#no_berita_acar").text(kode);
		$('#no_berita_acara').val(kode);

		$('.updateBA').click(function(){
			var url 			= "{{ URL('pengajuan/updateBA') }}";
			var id_pengajuan 	= "{{$id_pengajuan}}";
			var no_berita_acara = $('#no_berita_acara').val();
			//alert(no_berita_acara);

			if (no_berita_acara != '')
			{
			$.ajax({
				data : {id_pengajuan : id_pengajuan, no_berita_acara: no_berita_acara, _token: "{{ csrf_token() }}"},
				url : url,
				type : "POST",
				success:function(response){
					$('#updateba').modal('hide');
					var status = 'Telah di update';

					$("#id_text").html('<b>Success,</b> Update Generate No. Order untuk pengajuan no '+id_pengajuan+' telah '+status);
					$("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
						$("#success-alert").alert('close');
						location.reload();
					});
				},
				error:function(XMLHttpRequest){
					console.log(XMLHttpRequest);
				}
			});
			}
			else

			{
			alert('Data Tidak Boleh Kosong');

			}
		});
	});

	$('.del_sample').click(function(){
		alert('Delete kode Sample');
		return false;

	});

	$('#print').click(function(){
		var akses 			= "{{$akses}}";
		var id_pengajuan 	= "{{$id_pengajuan}}";
		var form 			= '';
		var url 			= "{{ URL('form5/penerimaan') }}/"+id_pengajuan;
		//var url 			= "/sippt-bppi/form/penerimaan/"+id_pengajuan;
		window.open(url, '_blank');
	});


	$('#printlhu').click(function(){
		$('#confirm_printlhu').modal({
			backdrop: 'static',
			keyboard: false
		});
		$('#confirm_printlhu').modal('show');

		$('.printlhu3').click(function(){
			var opsi 			= $('input[name="opsiLayanan"]:checked').val();
			var kodesample		= $('#kodesample').val();
			var template		= $('#template').val();
			var id_pengajuan 	= "{{$id_pengajuan}}";
			var kop				= $('#kop').val();
			var footer 			= $('#footer').val();
			var footnote 		= $('#footnote').val();
			var ttd_kiri 		= $('#ttd_kiri').val();
			var ttd_kanan 		= $('#ttd_kanan').val();
			
			//alert(opsi);
			
			if (opsi == 2) {
				if(template == 't1'){
				var url 	= "{{ URL('form3/hasil_uji') }}/"+kodesample+"/"+template+"&"+kop+"&"+footer+"&"+footnote+"&"+ttd_kiri+"&"+ttd_kanan;
				window.open(url, '_blank');
				}else
				{
				var url 	= "{{ URL('form3/hasil_uji2') }}/"+kodesample+"/"+template+"&"+kop+"&"+footer+"&"+footnote+"&"+ttd_kiri+"&"+ttd_kanan;
				window.open(url, '_blank');	
				}
		}
		else
		{
				if(template == 't1'){
				var url 	= "{{ URL('form4/hasil_uji') }}/"+kodesample+"/"+template+"&"+kop+"&"+footer+"&"+footnote+"&"+ttd_kiri+"&"+ttd_kanan;
				window.open(url, '_blank');
				}else
				{
				var url 	= "{{ URL('form4/hasil_uji2') }}/"+kodesample+"/"+template+"&"+kop+"&"+footer+"&"+footnote+"&"+ttd_kiri+"&"+ttd_kanan;
				window.open(url, '_blank');	
				}
		}

		});

	});
	$('#printlhu_aden').click(function(){
		$('#confirm_printlhu').modal({
			backdrop: 'static',
			keyboard: false
		});
		$('#confirm_printlhu').modal('show');

		$('.printlhu3').click(function(){
					var opsi 			= $('input[name="opsiLayanan"]:checked').val();
					var kodesample		= $('#kodesample').val();
					var template		= $('#template').val();
					var id_pengajuan 	= "{{$id_pengajuan}}";
					var kop				= $('#kop').val();
					var kop_lampiran = $('#kop_lampiran').val();
					var footer 			= $('#footer').val();
					var footnote 		= $('#footnote').val();
					var ttd_kiri 		= $('#ttd_kiri').val();
					var ttd_kanan 		= $('#ttd_kanan').val();
					var watermark 		= $('#watermark').val();
					var judul 			= $('#judul').val();
					var tembusan 			= $('#tembusan').val();
					
					var id_pengajuan 	= "{{$id_pengajuan}}";
					
					//alert('dee');
					
					if (opsi == 2) {
						if(template == 't1'){
						var url 	= "{{ URL('form_adendum/hasil_uji') }}/"+kodesample+"/"+template+"&"+kop+"&"+footer+"&"+footnote+"&"+ttd_kiri+"&"+ttd_kanan+"&"+watermark+"&"+judul+"&"+tembusan+"&"+opsi+ "&" + kop_lampiran;
						window.open(url, '_blank');
						$('#confirm_printlhu').modal('hide');
						}else
						{
						var url 	= "{{ URL('form_adendum/hasil_uji2') }}/"+kodesample+"/"+template+"&"+kop+"&"+footer+"&"+footnote+"&"+ttd_kiri+"&"+ttd_kanan+"&"+watermark+"&"+judul+"&"+tembusan+"&"+opsi+ "&" + kop_lampiran;
						window.open(url, '_blank');
						$('#confirm_printlhu').modal('hide');	
						}
				}
				else
				{
					//alert('dev');
						if(template == 't1'){
						var url 	= "{{ URL('form_adendum/hasil_uji') }}/"+kodesample+"/"+template+"&"+kop+"&"+footer+"&"+footnote+"&"+ttd_kiri+"&"+ttd_kanan+"&"+watermark+"&"+judul+"&"+tembusan+"&"+opsi+ "&" + kop_lampiran;
						window.open(url, '_blank');
						$('#confirm_printlhu').modal('hide');
						}else
						{
						var url 	= "{{ URL('form_adendum/hasil_uji2') }}/"+kodesample+"/"+template+"&"+kop+"&"+footer+"&"+footnote+"&"+ttd_kiri+"&"+ttd_kanan+"&"+watermark+"&"+judul+"&"+tembusan+"&"+opsi+ "&" + kop_lampiran;
						window.open(url, '_blank');
						$('#confirm_printlhu').modal('hide');	
						}
				}

				});

		});

	});

	$('.tt_lhu').click(function(){
		var val2 = $(this).get(0).id;
		//alert(val2);
		$('#id_sample2').val(val2);
		$('#modalttd').modal({
		backdrop: 'static',
		keyboard: false
		});
		$('#modalttd').modal('show');

	});
	$("#success-alert").hide();
	$('.btn_apprs').click(function(){
		alert('Jika approve addendum ini, maka flow akan kembali ke tahap 1 addendum (tidak menghapus data yang sudah diinput sebelumnya)');
		var urutan = <?php echo $next_urutan;?>;
		var file_lhu = <?php echo $file_lhu;?>;
		var upload = '<?php echo $oto->upload;?>';

		if (upload == 1 && file_lhu == 0)
		{
		alert('Upload LHU yang sudah di tanda tangan');
		return false;

		}else
		{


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
	$('.btn_appr').click(function(){
		var urutan = <?php echo $next_urutan;?>;
		var file_lhu = <?php echo $file_lhu;?>;
		var upload = '<?php echo $oto->upload;?>';

		if (upload == 1 && file_lhu == 0)
		{
		alert('Upload LHU yang sudah di tanda tangan');
		return false;

		}else
		{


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
	$('.done_appr').click(function(){
		var urutan = <?php echo $next_urutan;?>;
		var file_lhu = <?php echo $file_lhu;?>;
		var upload = '<?php echo $oto->upload;?>';

		if (upload == 1 && file_lhu == 0)
		{
		alert('Upload LHU yang sudah di tanda tangan');
		return false;

		}else
		{


		$('#done_appr').modal({
			backdrop: 'static',
			keyboard: false
		});
		$('.next_approver_error').text('');
		$("#done_appr").modal('show');
		//alert(file_lhu);
	}
		//$("#yes_app").attr("disabled", true);

	});

	$('.btn_updateba').click(function(){
		$('#btn_appr2').modal({
			backdrop: 'static',
			keyboard: false
		});
		//$('.next_approver_error').text('');
		$("#updateba").modal('show');
	});
	$('.btn_rej').click(function(){
		$('#confirm_rej').modal({
			backdrop: 'static',
			keyboard: false
		});
		$("#confirm_rej").modal('show');
	});


	$('.yes_app').click(function(){
		
		var approver = [];
		var ada = {{ $jml_next }};
		$.each($("input[name='approver[]']:checked"), function(){
			approver.push($(this).val());
		});
		<?php if($pengajuan->adendum == 4){ ?>
		if (approver.length == 0 && ada > 0) {
			alert('Tidak ada approver yang dipilih');
			return false;
		}
		<?php } ?>
		$('.btn_appr').attr("disabled", true);
		$('.btn_rej').attr("disabled", true);
		$("#yes_app").attr("disabled", true);
		$("#yes_app").text('Loading...');
		$("#output").html('<div style="padding:10px"><img src="<?php echo URL('assets/loading.gif'); ?>" alt="Please Wait"/> <span>Loading...</span></div>');
		$('#form_approve').submit();
		var url = "{{ URL('pengajuan/upd_status_adendum') }}";
		$.ajax({
			data : {
				id : id,
				nilai : nilai,
				urutan : urutan,
				role : role,
				note : note,
				id_jenis_pengujian : id_jenis_pengujian,
				approver:approver, 
				id_satker : id_satker, 
				jml_approver:jml_approver, 
				_token: "{{ csrf_token() }}"
			},
			url : url,
			type : "POST",
			success:function(response){
				// $('#confirm_appr').modal('hide');
				var status = 'approved';
				$("#id_text").html('<b>Success,</b> Pengajuan telah di '+status);
				// $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
				// 	$("#success-alert").alert('close');
					location.reload();
					// $("#yes_app").attr("disabled", false);
				// });
			},
			error:function(XMLHttpRequest){
				console.log(XMLHttpRequest);
			}
		});

	});
	$('.yes_app2').click(function(){

		var id = <?php echo $id_pengajuan;?>;
		var nilai = 3;
		var urutan = <?php echo $next_urutan;?>;
		var role = <?php echo $next_role;?>;
		var id_jenis_pengujian = <?php echo $id_jenis_pengujian;?>;
		var jml_approver = <?php echo $jml_approver;?>;
		var note = $('#note').val();
		var approver = [];
		var id_satker = <?php echo $id_satker;?>;
		var ada = {{ $jml_next }};
		$.each($("input[name='approver[]']:checked"), function(){
			approver.push($(this).val());
		});
		$('.next_approver_error').text('');
		<?php if($pengajuan->adendum == 4){ ?>
		// if (approver.length == 0 && ada > 0) {
		// 	$('.next_approver_error').text('Tidak ada approver yang dipilih');
		// 	return false;
		// }
		<?php } ?>
		$("#yes_app2").attr("disabled", true);
		$("#output").html('<div style="padding:10px"><img src="<?php echo URL('assets/loading.gif'); ?>" alt="Please Wait"/> <span>Loading...</span></div>');

		var url = "{{ URL('pengajuan/upd_status_adendum') }}";
		$.ajax({
			data : {id : id,nilai : nilai,urutan : urutan,role : role,note : note,id_jenis_pengujian : id_jenis_pengujian, approver:approver, id_satker : id_satker, jml_approver:jml_approver, _token: "{{ csrf_token() }}"},
			url : url,
			type : "POST",
			success:function(response){
				// $('#confirm_appr').modal('hide');
				var status = 'approved';
				$("#id_text").html('<b>Success,</b> Pengajuan telah di '+status);
				// $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
				// 	$("#success-alert").alert('close');
					location.reload();
					$("#yes_app2").attr("disabled", false);
				// });
			},
			error:function(XMLHttpRequest){
				console.log(XMLHttpRequest);
			}
		});

	});

	$('.tbh_lab').click(function(){
	var id_sample	= $("[name='id_sample'] option:selected").val();
	var id_lab	= $("[name='id_lab'] option:selected").val();
	var id      = <?php echo $id_pengajuan;?>;
	var url 	= "{{ URL('pengajuan/updateLAB') }}";

	$("#tbh_lab").attr("disabled", true);
		$.ajax({
			data : {id_pengajuan : id, id_sample: id_sample,id_lab: id_lab, _token: "{{ csrf_token() }}"},
			url : url,
			type:'POST',
			url : url,
			error:function(XMLHttpRequest){console.log(XMLHttpRequest)},
			success:function(response){

				if(response != 'taken'){

					$('#frm_user').modal('hide');
					$("#id_text").html('<b>Success,</b> Tambah Laboratorium');
					$("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
						$("#success-alert").alert('close');
						location.reload();
						$("#tbh_lab").attr("disabled", false);
					});
				}
			}
		})

	});

	$('.tbh_ppc').click(function(){
	var qty_ppc	= $('#qty_ppc').val();
	var id      = <?php echo $id_pengajuan;?>;
	var url 	= "{{ URL('pengajuan/updatePPC') }}";
	$("#tbh_ppc").attr("disabled", true);
		$.ajax({
			data : {id_pengajuan : id, qty_ppc: qty_ppc, _token: "{{ csrf_token() }}"},
			url : url,
			type:'POST',
			url : url,
			error:function(XMLHttpRequest){console.log(XMLHttpRequest)},
			success:function(response){

				if(response != 'taken'){

					$('#frm_user').modal('hide');
					$("#id_text").html('<b>Success,</b> Tambah PPC');
					$("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
						$("#success-alert").alert('close');
						location.reload();
						$("#tbh_ppc").attr("disabled", false);
					});
				}
			}
		})
	});
	$('.tbh_jdw').click(function(){
	//alert('demo');
	var id      = <?php echo $id_pengajuan;?>;

	var tgl_mulai  = $('#tgl_mulai').val();
	var jml_hari  = $('#jml_hari').val();
	var tgl_berakhir  = $('#tgl_berakhir').val();


	//alert(url)

	var startDay = new Date(tgl_mulai);
	var endDay = new Date(tgl_berakhir);
	var millisecondsPerDay = 1000 * 60 * 60 * 24;
	var millisBetween = endDay.getTime()-startDay.getTime();
	var days = Math.round(millisBetween / millisecondsPerDay);
	days = days + 1;

	var url 	= "{{ URL('pengajuan/insertJDW') }}";

		$("#tbh_jdw").attr("disabled", true);
		$.ajax({
			data : {id_pengajuan : id, tgl_mulai: tgl_mulai,tgl_berakhir: tgl_berakhir,jml_hari: days, _token: "{{ csrf_token() }}"},
			url : url,
			type:'POST',
			error:function(XMLHttpRequest){console.log(XMLHttpRequest)},
			success:function(response){

				if(response != 'taken'){

					$('#frm_user').modal('hide');
					$("#id_text").html('<b>Success,</b> Tambah PPC');
					$("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
						$("#success-alert").alert('close');
						location.reload();
						$("#tbh_jdw").attr("disabled", false);
					});
				}
			}
		})
	});

	$('.yes_rej').click(function(){
		var id = <?php echo $id_pengajuan;?>;
		var nilai = 2;
		var urutan = <?php echo $next_urutan;?>;
		var role = <?php echo $next_role;?>;
		var id_jenis_pengujian = <?php echo $id_jenis_pengujian;?>;
		var jml_approver = <?php echo $jml_approver;?>;
		var note = $('#notes').val();
		var approver = [];
		var id_satker = <?php echo $id_satker;?>;
		var ada = {{ $jml_next }};
		$.each($("input[name='approvers[]']:checked"), function(){
			approver.push($(this).val());
		});
		$('.next_approver_errors').text('');
		<?php if($pengajuan->adendum == 4){ ?>
		if (approver.length == 0 && ada > 0) {
			alert('Tidak ada approver yang dipilih');
			return false;
		}
		<?php } ?>
		$('.btn_appr').attr("disabled", true);
		$('.btn_rej').attr("disabled", true);
		$("#yes_rej").attr("disabled", true);
		$("#yes_rej").text('Loading...');
		$("#output").html('<div style="padding:10px"><img src="<?php echo URL('assets/loading.gif'); ?>" alt="Please Wait"/> <span>Loading...</span></div>');

		var url = "{{ URL('pengajuan/upd_status_adendum') }}";
		$.ajax({
			data : {id : id,nilai : nilai,urutan : urutan,role : role,note : note,id_jenis_pengujian : id_jenis_pengujian, approver:approver, id_satker : id_satker, jml_approver:jml_approver, _token: "{{ csrf_token() }}"},
			url : url,
			type : "POST",
			success:function(response){
				// $('#confirm_appr').modal('hide');
				var status = 'approved';
				$("#id_text").html('<b>Success,</b> Pengajuan telah di '+status);
				// $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
				// 	$("#success-alert").alert('close');
					location.reload();
					// $("#yes_rej").attr("disabled", false);
				// });
			},
			error:function(XMLHttpRequest){
				console.log(XMLHttpRequest);
			}
		});
	});

	$('.inputres2').click(function(){
		alert('Jika input form addendum ini, maka flow akan kembali ke tahap 1 addendum (tidak menghapus data yang sudah diinput sebelumnya)');
		var val = $(this).get(0).id;
		// var dt = val.split('Þ');	

		$('#id_sample').val(val);		

		$('#sampleModal').modal({
			backdrop: 'static',
			keyboard: false
		});
		$("#sampleModal").modal('show');
	});

</script>
@endsection
