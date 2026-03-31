@extends('layouts/app')
@section('title', $pengajuan->jns_pengujian)
@section('judul_utama', $pengajuan->jns_pengujian)
@section('judul_sub',$pengajuan->ket_jns_pengujian)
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
        padding: 6px;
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
//$total_bayar 	= !empty($pengajuan->total_bayar) ? (int)$pengajuan->total_bayar : 0;
$jml_sample  	= !empty($pengajuan->qty_pengujian) ? (int)$pengajuan->qty_pengujian : 0;

$rupiah 		= 'Rp '.number_format($total_bayar,0,',','.');
$sbayar = !empty($oto->sbayar ) ? $oto->sbayar  : 0;
$survey = !empty($oto->survey) ? $oto->survey   : 0;
?>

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

		<h4 class="text-center text_warning">Terima Sebesar untuk pembayaran</strong> pengajuan ini ?</h4>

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

<div class="modal fade" role="dialog" id="upload">
          <div class="modal-dialog" style="width:370px">
            <div class="modal-content">
              <div class="modal-header">
			  <h4 class="modal-title"><strong>Generate Kode Sample</strong></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-warning bayar">Process</button>
              </div>
            </div>
            <!-- /.modal-content -->
          </div>
          <!-- /.modal-dialog -->
</div>
<div class="modal fade" role="dialog" id="uploadfrm">
          <div class="modal-dialog" style="width:450px">

            <div class="modal-content">
              <div class="modal-header">
			  <h4 class="modal-title"><strong>Upload E-Billing</strong></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>

              </div>
			 <form class="kt-form kt-form--label-right" method="post" action="{{ url('Upload/store') }}" enctype="multipart/form-data">


				 <div class="form-group row">
                        <label class="col-lg-3 col-form-label file_billing">  Nomor E-BILLING:</label>
                        <div class="col-lg-6">
                             <input type="text" name="no_billing" class="form-control">
							 <input type="text" name="id_pengajuan"  class="form-control">
                        </div>
                    </div>

				   <div class="form-group row">
                        <label class="col-lg-3 col-form-label file_billing">  File</label>
                        <div class="col-lg-6">
                            <input type="file" name="gambar" id="gambar" accept=".pdf, .png, .jpg, .jpeg">
                            <small class="form-text text-muted">Tipe .pdf/.png/.jpeg dan besar file max 10 MB</small>
                        </div>
                    </div>


              <div class="modal-footer">


                <button class="btn btn-success upload-image" type="submit">Upload</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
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
                            // echo $oto->aktivitas;
							$hidden = '';
							$checked = '';
							if ($next_approver->count() > 1) {
								foreach($next_approver as $key => $n){
									$val = ''.
									$val = $n->id.'Þ'.$n->id_jns_uji.'Þ'.$n->urutan.'Þ'.$n->role_id.'Þ'.$n->id_satker;
									if( ((int)$pengajuan->next_urutan >= 3 &&  (int)$pengajuan->next_urutan <= 6) || (int)$pengajuan->next_urutan == 8 ){
										echo '<input type="checkbox" name="approver[]" value="'.$val.'"'.'id="appr'.$n->id_approval.'" '.$hidden.' checked disabled><label for="appr'.$n->id_approval.'">'.$n->name.'</label><br>';
									}else{
										echo '<input type="checkbox" name="approver[]" value="'.$val.'"'.'id="appr'.$n->id_approval.'" '.$hidden.'><label for="appr'.$n->id_approval.'">'.$n->name.'</label><br>';
									}
								}
							}elseif ($next_approver->count() == 1) {
								foreach($next_approver as $key => $n){
									$val = ''.
									$val = $n->id.'Þ'.$n->id_jns_uji.'Þ'.$n->urutan.'Þ'.$n->role_id.'Þ'.$n->id_satker;
									echo '<input type="checkbox" name="approver[]" value="'.$val.'"'.'id="appr'.$n->id_approval.'" checked disabled><label for="appr'.$n->id_approval.'">' .$n->name.'</label><br>';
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
<div class="modal fade" role="dialog" id="modaljdw">
	<div class="modal-dialog" style="width:370px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong> Jadwal</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span></button>

			</div>

			<div class="modal-body">
                <div class='alert alert-danger alert-dismissable' id="danger-alert" style="display: none;">
                    <!-- <button type='button' class='close' data-dismiss='alert'>×</button> -->
                    <div id="err_text"><b>Error</b></div>
                </div>
				<label>Jadwal Berangkat</label>
				<input type="text" id="tgl_mulai" name="tgl_mulai" class="form-control">
				<label>Jadwal Pulang</label>
				<input type="text" id="tgl_berakhir" name="tgl_berakhir" class="form-control">
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-warning tbh_jdw" id="tbh_jdw">Save</button>
			</div>
		</div>
	</div>
</div>
<?php

$user_id = Auth::user()->id;
$id_pengajuan = !empty($pengajuan->id_pengajuan) ? (int)$pengajuan->id_pengajuan : 0;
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
$pernyataan_perubahan = !empty($pengajuan->pernyataan_perubahan) && (int)$pengajuan->pernyataan_perubahan > 0 ? 'checked' : '';
$pernyataan_setuju = !empty($pengajuan->pernyataan_setuju) && (int)$pengajuan->pernyataan_setuju > 0 ? 'checked' : '';
$bahasa = !empty($pengajuan->bahasa) && (int)$pengajuan->bahasa > 1 ? 'Inggris' : 'Indonesia';
$sisa_sample = !empty($pengajuan->sisa_sample) && (int)$pengajuan->sisa_sample > 1 ? 'Tidak Diambil' : 'Diambil';
$next_urutan = !empty($pengajuan->next_urutan) ? (int)$pengajuan->next_urutan : 0;
$next_role = !empty($pengajuan->next_role) ? (int)$pengajuan->next_role : 0;
$id_jenis_pengujian = !empty($pengajuan->id_jenis_pengujian) ? (int)$pengajuan->id_jenis_pengujian : 0;
$status = !empty($pengajuan->status) ? (int)$pengajuan->status : 0;
$id_satker = !empty($pengajuan->id_satker) ? (int)$pengajuan->id_satker : 0;
$jml_approver = !empty($pengajuan->jml_approver) ? (int)$pengajuan->jml_approver : 0;
$akses = Session::get('_AKSES');
$lunas = !empty($pengajuan->lunas) ? (int)$pengajuan->lunas : 0;
$bsert = !empty($pengajuan->bsert) ? (int)$pengajuan->bsert : 0;
$updated_at = date("d-M-y H:i", strtotime($pengajuan->updated_at));
$role_urutan = DB::table('tbl_approval')->select('urutan')->where('id_jns_uji', $id_jenis_pengujian)->where('role_id', Session::get('_ROLEID'))->where('id_satker', $id_satker)->whereNull('deleted_at')->where('urutan', $next_urutan)->first();
$inbox		= DB::table('tbl_inbox')->where('id_pengajuan',$id_pengajuan)->where('role', Session::get('_ROLEID'))->where('urutan', $next_urutan)->first();
$file_billing = !empty($pengajuan->file_billing) ? $pengajuan->file_billing : 0;
$no_billing = !empty($pengajuan->no_billing) ? $pengajuan->no_billing : 0;

$type_bayar = !empty($pengajuan->type_bayar) ? $pengajuan->type_bayar : '';
$bukti_bayar = !empty($pengajuan->bukti_bayar) ? (int)$pengajuan->bukti_bayar : 0;
$bukti_bayar2 = !empty($pengajuan->bukti_bayar) ? $pengajuan->bukti_bayar : 0;
$next = DB::table('tbl_approval')->select(DB::raw('min(urutan) as urutan'))->where([['deleted_at', null],['id_jns_uji',$id_jenis_pengujian],['urutan','>', $next_urutan]])->where('id_satker', $id_satker)->orderBy('urutan', 'ASC')->first();

$jml_next = !empty($next->urutan)? $next->urutan : 0;
$type = !empty($pengajuan->type) ? $pengajuan->type : '';
if($status <> 4)
{
$jmlinbox		= DB::table('tbl_inbox')->where('id_pengajuan',$id_pengajuan)->where('status', 1);
$cekurutan		= DB::table('tbl_inbox')->where('id_pengajuan',$id_pengajuan)->where('status', 1)->first();
if($cekurutan->urutan < $next_urutan)
{
DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update(array('next_urutan'=>$cekurutan->urutan));
}
}

$tgl_mulai = !empty($jdwl->tgl_mulai) ? date('d-m-Y', strtotime($jdwl->tgl_mulai)) : '-';
$tgl_berakhir = !empty($jdwl->tgl_berakhir) ? date('d-m-Y', strtotime($jdwl->tgl_berakhir)) : '-';
$isi_survey = !empty($pengajuan->survey) ? $pengajuan->survey : 0;
?>
<div class='alert alert-info alert-dismissable' id="success-alert">
    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
    <div id="id_text"><b>Welcome</b></div>
</div>
        <div class="row">
          <div class="col-lg-8">
            <div class="card">
              <div class="card-body">
                <table  class="table table-bordered table-reponsive table-putih-parent">
	<form name="frm_cat" id="frm_cat" method="post" class="form-horizontal" enctype="multipart/form-data" accept-charset="utf-8" autocomplete="off">
		<tr class="header_kolom">
			<th style="vertical-align: middle; text-align:center">RINGKASAN ORDER</th>
		</tr>
		<tr>

			<td>
			<table class="table table-responsive table-putih" style="margin-bottom: 0px;">
			<tr style="vertical-align:middle;">
			<td width="25%" align="right" class="form-control-label"><label>Nomor Order</label> </td>
			<td width="2%" class="form-control-label"><label> :</label></td>
			<td class="form-control-label">
			<label style="color:#3A3838; font-weight:500;"><?php echo $no_berita_acara;?></label>
			</td>

            </tr>
            <tr style="vertical-align:middle;display:none;">
                <td width="25%" align="right" class="form-control-label"><label>Tipe Order</label> </td>
                <td width="2%" class="form-control-label"><label> :</label></td>
                <td class="form-control-label">
                <label style="color:#3A3838; font-weight:500;">{{$type_bayar}}</label>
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
			@if($next_urutan == 2)
            <tr style="vertical-align:middle;">
                <td width="25%" align="right" class="form-control-label"><label>Jadwal</label> </td>
                <td width="2%" class="form-control-label"><label> :</label></td>
                <td class="form-control-label">
					<button type="button" class="btn btn-danger tambahjdw" style="margin-left:10px; margin-bottom: 3px; width: 200px;"><i class="fa fa-money"></i> Jadwal</button>
					<b><?php echo $tgl_mulai; ?> s/d <?php echo $tgl_berakhir; ?></b>
				</td>
            </tr>
			@endif

			</table>
			</td>
		</tr>

		<tr class="header_kolom">

		<th style="vertical-align: middle; text-align:center"> PERMINTAAN SERTIFIKASI</th>
		</tr>
		<tr>

			<td>
			<table class="table table-responsive table-putih" style="margin-bottom: 0px;">




			<tr style="vertical-align:middle;">
			<td width="25%" align="right" class="form-control-label"><label>Nama Kontak (*)</label> </td>
			<td width="2%" class="form-control-label"><label> :</label></td>
			<td class="form-control-label">
			<label style="color:#3A3838; font-weight:500;"><?php echo $nama_kontak_pengusul;?></label>
			</td>

			</tr>

			<tr style="vertical-align:middle;">
			<td width="20%" align="right" class="form-control-label"><label>Alamat Kontak (*)</label> </td>
			<td width="2%" class="form-control-label"><label> :</label></td>
			<td class="form-control-label">
			<label style="color:#3A3838; font-weight:500;"><?php echo $alamat_kontak_pengusul;?></label>
			</td>
			</tr>

			<tr style="vertical-align:middle;">
			<td width="15%" align="right" class="form-control-label"><label>No Telepon / HP (*)</label> </td>
			<td width="2%" class="form-control-label"><label> :</label></td>
			<td class="form-control-label">
			<label style="color:#3A3838; font-weight:500;"><?php echo $hp_pengusul;?></label>
			</td>
			</tr>

			<tr style="vertical-align:middle;">
			<td width="15%" align="right" class="form-control-label"><label>Email (*)</label> </td>
			<td width="2%" class="form-control-label"><label> :</label></td>
			<td class="form-control-label">
			<label style="color:#3A3838; font-weight:500;"><?php echo $email_pengusul;?></label>
			</td>
			</tr>

            <tr style="vertical-align:middle;">
                <td width="25%" align="right" class="form-control-label"><label>Jenis Pelanggan</label> </td>
                <td width="2%" class="form-control-label"><label> :</label></td>
                <td class="form-control-label">
                <label style="color:#3A3838; font-weight:500;"><?php echo $pengajuan->nama_jp;?></label>
                </td>
            </tr>



			@if($type == 'perusahaan')
			<tr style="vertical-align:middle;">
			<td width="15%" align="right" class="form-control-label"><label>Nama Perusahaan</label> </td>
			<td width="2%" class="form-control-label"><label> :</label></td>
			<td class="form-control-label">
			<label style="color:#3A3838; font-weight:500;"><?php echo $company_pengusul;?></label>
			</td>
			</tr>

			<tr style="vertical-align:middle;">
			<td width="15%" align="right" class="form-control-label"><label>Alamat Perusahaan</label> </td>
			<td width="2%" class="form-control-label"><label> :</label></td>
			<td class="form-control-label">
			<label style="color:#3A3838; font-weight:500;"><?php echo $alamat_company_pengusul;?></label>
			</td>
			</tr>

			<tr style="vertical-align:middle;">
			<td width="15%" align="right" class="form-control-label"><label>No Telepon</label> </td>
			<td width="2%" class="form-control-label"><label> :</label></td>
			<td class="form-control-label">
			<label style="color:#3A3838; font-weight:500;"><?php echo $phone_company_pengusul;?></label>
			</td>
			</tr>
			@endif

			</table>
			</td>

		</tr>


		<tr class="header_kolom">

			<th style="vertical-align: middle; text-align:center">KETERANGAN SERTIFIKASI</th>
		</tr>
		<tr>

			<td>
			<table class="table table-responsive table-putih" style="margin-bottom: 0px;">

			<tr style="vertical-align:middle;">
			<td width="25%" align="right" class="form-control-label"><label>Tanggal</label> </td>
			<td width="2%" class="form-control-label"><label> :</label></td>
			<td class="form-control-label">
			<label style="color:#3A3838; font-weight:500;"><?php echo $tgl_pengujian;?></label>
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
			<td width="15%" align="right" class="form-control-label"><label>Jenis Sertifikasi</label> </td>
			<td width="2%" class="form-control-label"><label> :</label></td>
			<td class="form-control-label">
			<label style="color:#3A3838; font-weight:500;"><?php echo $pengajuan->ket_jns_pengujian;?></label>
			</td>
			</tr>

			<tr style="vertical-align:middle;">
			<td width="15%" align="right" class="form-control-label"><label>Parameter Sertifikasi</label> </td>
			<td width="2%" class="form-control-label"><label> :</label></td>
			<td class="form-control-label">
			<label style="color:#3A3838; font-weight:500;">
				<ol>
					<?php $info = '';
						foreach($parameter_uji as $p)
						{
							if($pengajuan->tarif_baru == 'tidak'){
								$param2 = explode('->', $p->kriteria_uji);
							}else{

								$param2 = explode('|', $p->kriteria_uji);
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

							$info .= '<li>'.$param.'</li>';
						}

						echo $info;
					?>
				</ol>
			</label>
			</td>
			</tr>

			<tr style="vertical-align:middle;">
			<td colspan="3">
							<table id="example88" class="table table-bordered table-striped">
					<thead><tr>
						<th style="text-align:center; width:4%">NO.</th>
						<th style="text-align:center; width:20%">Produk</th>
						<th style="text-align:center; width:20%">Parameter </th>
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
									echo '<tr>';
									echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
									echo '<td style="vertical-align: middle;">'.$n->ket_sample.'</td>';
									echo '<td style="vertical-align: middle;">'.$n->kriteria_uji.'</td>';
									echo '<td style="vertical-align: middle;">Rp.'.number_format($n->tarif_kriteria_uji,0,',','.').'</td>';

									$total =  $n->tarif_kriteria_uji;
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
						$total = $subtotal- ($diskon/100*$subtotal);

						$rupiah 	= 'Rp '.number_format($total,0,',','.');

                        ?>
						<tr style="display:none">
                            <td colspan="4"><b>DISKON</b></td>
                            <td>
                                {{$diskon}} %
                            </td>
                        </tr>
                        <tr style="display:none;">
                            <td colspan="4"><b>1. TOTAL BIAYA SERTIFIKASI</b></td>
                            <td>
                                {{$rupiah}}
                            </td>
                        </tr>
                    </tbody>

				</table>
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

				<div class="row">
                    <div class="col-lg-12">
                        <table id="example88" class="table table-bordered">
                            <tr>
                                <?php
                                    $totalall =  $total + $bsert ;
									DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update(array('total_bayar'=>$total));

                                ?>
                                <td><b>TOTAL BIAYA</b></td>
                                <td style="text-align: right;"><?php echo 'Rp '.number_format($total,0,',','.') ;?></td>
                            </tr>
                        </table>
                    </div>
                </div>

										<div class="row">
										<div class="col-md-12">
											<table id="example88" class="table table-bordered">
												<tr>
													<td><button type="button" class="btn btn-success" id="print" style="margin-left:10px; width: 175px;"><i class="fa fa-file-o"></i> Lihat Penawaran</button></td>
													<td><button class="btn btn-success" id="unduh_order_excel" style="margin-left: 10px;"><i class="fa fa-download"></i> Unduh Order</button></td>
												</tr>
											</table>
										</div>
									</div>

			</td>

			</tr>




			</table>
			</td>

		</tr>
		</form>
		<tr>
			<td>
				@if($next_urutan == 2)

                    @if( count($list_syarat_dokumen_kelengkapan) == 0)
                        <button type="button" id="kelengkapan dokumen" class="btn btn-success pull-left inputlamp" ><i class="fa fa-download fa-lg"></i> Upload Dokumen</button>
                    @endif
				@elseif($next_urutan == 18)
					<button type="button" id="kelengkapan audit tahap 2" class="btn btn-success pull-left inputlamp" ><i class="fa fa-download fa-lg"></i> Upload Dokumen</button>
				@elseif($next_urutan == 20)
					<button type="button" id="Surat hasil evaluasi sertifikat" class="btn btn-success pull-left inputlamp" ><i class="fa fa-download fa-lg"></i> Upload Dokumen</button>
				@elseif($next_urutan == 22)
					<button type="button" id="Bukti Tindakan Perbaikan (LK)" class="btn btn-success pull-left inputlamp" ><i class="fa fa-download fa-lg"></i> Upload Dokumen</button>
				@endif
				<table id="example99" class="table table-bordered table-striped">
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

                        $availabel_dokumen_syarat = [];

                        if( $next_urutan == 2 ){
                            if( count($list_syarat_dokumen_kelengkapan) > 0){
                                foreach($list_syarat_dokumen_kelengkapan as $itemsdk){

                                    if( $itemsdk->is_availabel == 0 ){
                                        echo '<tr>';
                                            echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
                                            echo '<td style="vertical-align: middle;">' . $itemsdk->dokumen . '</td>';
                                            echo '<td style="vertical-align: middle;">' . '</td>';
                                            echo '<td style="vertical-align: middle;">' . '</td>';
                                            echo '<td style="vertical-align: middle;">' .
                                                '<button type="button" id="'.$itemsdk->dokumen.'" class="btn btn-success inputlamp" data-toggle="tooltip" data-placement="top" title="Upload Dokumen ' .$itemsdk->dokumen. '" >
                                                    <i class="fa fa-upload fa-lg"></i>
                                                </button>'
                                            . '</td>';
                                        echo '</tr>';
                                    }else{
                                        $availabel_dokumen_syarat[] = $itemsdk->dokumen;
                                    }
                                }
                            }
                        }

						if (!empty($lampiran)) {
							foreach ($lampiran as $n) {
								$download = URL('sert/'.$n->file);
								echo '<tr>';
								echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
								echo '<td style="vertical-align: middle;">' . $n->dokumen . '</td>';
								echo '<td style="vertical-align: middle;">' . $n->file_name . '</td>';
								echo '<td style="vertical-align: middle;">' . $n->keterangan . '</td>';
								echo '<td style="vertical-align: middle;">';
								if($next_urutan == 2 && $user_id == $n->created_by && $n->dokumen == 'kelengkapan dokumen'){
									echo '<button type="button" id="' . $n->id . '" class="btn btn-danger btn_del_dokumen"><i class="fa fa-trash"></i></button>';
								}elseif($next_urutan == 2 && $user_id == $n->created_by && in_array($n->dokumen,$availabel_dokumen_syarat)){
									echo '<button type="button" id="' . $n->id . '" class="btn btn-danger btn_del_dokumen"><i class="fa fa-trash"></i></button>';
								}elseif (($next_urutan == 18 || $next_urutan == 22) && $user_id == $n->created_by && $n->dokumen == 'kelengkapan audit tahap 2') {
									echo '<button type="button" id="' . $n->id . '" class="btn btn-danger btn_del_dokumen"><i class="fa fa-trash"></i></button>';
								}elseif ($next_urutan == 20 && $user_id == $n->created_by && $n->dokumen == 'Surat hasil evaluasi sertifikat') {
									echo '<button type="button" id="' . $n->id . '" class="btn btn-danger btn_del_dokumen"><i class="fa fa-trash"></i></button>';
								}elseif ($next_urutan == 22 && $user_id == $n->created_by && $n->dokumen == 'Bukti Tindakan Perbaikan (LK)') {
									echo '<button type="button" id="' . $n->id . '" class="btn btn-danger btn_del_dokumen"><i class="fa fa-trash"></i></button>';
								}else{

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
		<tr>
		<td>
		@if($isi_survey == 0 && $survey == 1)
				@if($survey_balai->survey != null)
					<a href="{{ $survey_balai->survey }}" target="_blank" class="btn btn-primary" rel="noopener noreferrer">Survey Balai</a>
				@endif
			<button type="button" class="btn btn-danger" id="btn_survey" style="margin-left:10px;">Isi Survey</button>
		@else
			@if(!empty($role_urutan))
				@if ($next_urutan == $role_urutan->urutan && $inbox->status < 3)
					@if($type_bayar == "kontrak")
						<div class="box-footer" style="height:30px; float:right;">
							<button type="button" class="btn btn-danger btn_rej" style="margin-left:390px;"><i class="glyphicon glyphicon-remove"></i> Reject</button>
							<button type="button" class="btn btn-success btn_appr"><i class="fa fa-check"></i> Approve Kontrak</button>
						</div>
					@else
						@if($sbayar == 1)
						<div class="box-footer" style="height:30px; float:right;">
						<button type="button" class="btn btn-danger btn_rej" style="margin-left:390px;"><i class="glyphicon glyphicon-remove"></i> Reject </button>
						<button type="button" class="btn btn-success btn_appr"><i class="fa fa-check"></i>Sudah Membayar</button>

						</div>
						@elseif($next_urutan > 31)
				@if($survey_balai->survey != null)
					<a href="{{ $survey_balai->survey }}" target="_blank" class="btn btn-primary" rel="noopener noreferrer">Survey Balai</a>
				@endif
						<div class="box-footer" style="height:30px; float:right;">
						<button type="button" class="btn btn-success btn_appr"><i class="fa fa-check"></i> Permohonan Selesai</button>

						</div>
						@elseif($next_urutan == 7)
								<div class="box-footer" style="height:30px; float:right;">
									<button type="button" class="btn btn-danger btn_rej" style="margin-left:370px;"><i class="glyphicon glyphicon-remove"></i> Cancel Order</button>
									<button type="button" class="btn btn-success btn_appr"><i class="fa fa-check"></i> Request Billing</button>
								</div>
							@else
								<div class="box-footer" style="height:30px; float:right;">
									<button type="button" class="btn btn-danger btn_rej" style="margin-left:370px;"><i class="glyphicon glyphicon-remove"></i> Reject</button>
									<button type="button" class="btn btn-success btn_appr"><i class="fa fa-check"></i> Approve</button>
								</div>
							@endif
					@endif
				@endif
			@endif
		@endif
		</td>
		</tr>
	</table>
              </div>
            </div>


          </div>
          <!-- /.col-md-6 -->
          <div class="col-lg-3">
            <div class="card">
              <div class="card-header">

              </div>

	<form action="{{ url('/sertifikasi/unduhOrderExcel')}}" method="POST" style="display : none;">
            {{ csrf_field() }}
            <input name="id_pengajuan" value="{{@$id_pengajuan}}" />
            <input class="btn btn-primary btn-xs" type="submit" id="tbn_unduh_order">
    </form>


 <div class="card-body">

 	<table  class="table table-reponsive">
	<tr class="header_kolom">
		<tr class="header_kolom">
		<th style="vertical-align: middle; text-align:left"> STATUS APPROVAL  </th>
		</tr>
		<tr>
		<td style='text-align:left;vertical-align:left'>

					<ul class="todo-list ui-sortable">
					<?php

					if($status == 4){
							echo '<li style="background:#00a65a !important; font-size:12px; color:#fff;">
							<span class="text">Completed<br/>'.$updated_at.'</span>

							</li>';
					}else
					{
	                echo '<button type="button" class="btn btn-danger pull-left" style="margin-left:10px;" id="status" disabled>SEDANG PROSES</button>';
					}
					?>
					</ul>

  </td>
		</tr>
       		<tr class="header_kolom">
			<th style="vertical-align: middle; text-align:left"> STATUS BAYAR</th>
		</tr>

		<tr>
		<td style='text-align:left;vertical-align:middle'>
	   @if($type_bayar == "kontrak")
		 <button type="button" class="btn btn-success pull-left" id="status" style="margin-left:1px;" disabled>KONTRAKTUAL</button>
	   @else
				   @if($lunas == 0)
			       @if (Session::get('_WBAYAR') > 0 && $oto->bayar == 1)
						@if($bukti_bayar)
						<button type="button" class="btn btn-danger pull-left" id="bayar" style="margin-left:10px;">TERIMA BAYAR</button>
						@else
						<button type="button" class="btn btn-danger pull-left" id="bayar" style="margin-left:10px;" disabled>TERIMA BAYAR</button>
						@endif
					@else
				   <button type="button" class="btn btn-danger pull-left" style="margin-left:10px;" id="status" disabled>BELUM BAYAR</button>
				  @endif
				   @else
				   <button type="button" class="btn btn-success pull-left" id="status" style="margin-left:10px;" disabled>PEMBAYARAN LUNAS</button>
				 @endif
	   @endif

		</td>
		</tr>

		<tr class="header_kolom">
			<th style="vertical-align: middle; text-align:left">E-BILLING</th>
		</tr>

		<tr>
		<td style='text-align:left;vertical-align:middle'>


		<?PHP
		//echo $type_bayar;
		if($type_bayar == 'Kontrak'){
		echo "-";
		}else
        {

		if($file_billing){
			$download = '';
			$download = URL('BA/'.$file_billing);
			$link = '<a href="'.$download.'" target="_blank" ><i class="icon-download-alt"> </i> '.$file_billing.' </a>' ;
			echo "File :" .$link;
		}else
		{
			$billing2 = URL('billing/'.$id_pengajuan.'/'.$no_billing);
			$link2 = '<a href="'.$billing2.'" target="_blank" ><i class="icon-download-alt"> </i> '.$no_billing.' </a>' ;
			echo "File :" .$link2;
		}
		}
	    ?>

		</td>
		</tr>

<tr>
		<td style='text-align:left;vertical-align:middle'>

		<?PHP
		if($bukti_bayar){
			if($next_urutan < 5 && $next_urutan  > 0 ){
				echo '<p><button type="button" class="btn btn-danger pull-left" id="upload2" name="upload2" style="margin-left:10px;">Update BUKTI BAYAR </button></p>';

				echo "<br>";
				echo "<br>";
			}
			$download = '';
			$download = URL('BB/'.$bukti_bayar2);
			$link = '<a href="'.$download.'" target="_blank" ><i class="icon-download-alt"> </i> '.$bukti_bayar2.' </a>' ;
			//$no_billing
			echo "<p>Bukti Bayar :" .$link."</p>";
		}else {
			if ($next_urutan == 8){
				echo '<button type="button" class="btn btn-danger pull-left" id="upload2" name="upload2" style="margin-left:10px;">UPLOAD BUKTI BAYAR </button>';
			}else
			{
				echo "UPLOAD BUKTI BAYAR";
			}
		}
	    ?>

			</td>
		</tr>



		</table>

 	</div>

</div>



<div>


</div>


<div class="modal fade" role="dialog" id="confirm_del">
          <div class="modal-dialog" style="width:400px">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>
                <h4 class="modal-title"><strong>Konfirmasi</strong></h4>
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
					  <form method="post" id="upload_form_dok" enctype="multipart/form-data">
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

<div class="modal fade" role="dialog" id="upload_bayar">
          <div class="modal-dialog" style="width:800px">
            <div class="modal-content">
              <div class="modal-header">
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
						  <label>NTPN </label>
						  <input type="text" name="ntpn" id="ntpn" class="form-control" required>
						  </div>
						  <div class="form-group">

						  <input type="hidden" name="id_pengajuan" value ="{{@$id_pengajuan}}" class="form-control">
						  <label>File Bayar : (Max : 2 mb) (*Format File : jpeg,png,pdf,jpg,gif,svg)</label>
						  <input type="file" name="gambar" id="gambar" class="form-control" accept=".pdf, .png, .jpg, .jpeg, .gif, .svg">
						  </div>

						  {{-- <div class="form-group">
							  <input type="radio" name="ebayar" id="ebayar" value="simponi" checked="checked"><label for="">Simponi</label>&nbsp;&nbsp;&nbsp;
							  <input type="radio" name="ebayar" id="ebayar" value="manual"><label for="">Manual</label>
						  </div> --}}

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
<link href="{{url('assets/datetimepicker/jquery.datetimepicker.css')}}" rel="stylesheet" type="text/css" />
<script src="{{url('assets/datetimepicker/jquery.datetimepicker.js')}}"></script>
<script>
$('#btn_survey').click(function(){
///alert('isi survey');
var id_pengajuan 	= "{{@$id_pengajuan}}";
var url = "{{ URL('isisurvey') }}/3/"+id_pengajuan;
window.location.href = url;
});
	$(document).ready(function() {
		// var date_now = '<?php echo date('d/m/Y'); ?>';
		//$('#tgl_mulai').val(date_now);
        var date_now = new Date();
        date_now.setDate(date_now.getDate() + 1);

        var min_tgl_berakhir = new Date();
        min_tgl_berakhir.setDate(min_tgl_berakhir.getDate() + 1);

		$('#tgl_mulai').datetimepicker({
			dayOfWeekStart: 1,
			changeYear: false,
			timepicker: false,
			scrollInput: false,
			//format:'y-m-d',
			lang: 'en',
			minDate: date_now,
		});

        $("#tgl_mulai").change(() => {
            let _tgl_mulai = $('#tgl_mulai').val();
            // _tgl_mulai = _tgl_mulai.replace("/","-");

            var _min_tgl_berakhir = new Date( _tgl_mulai );
            $('#tgl_berakhir').val("")
            // console.log(_min_tgl_berakhir);

            _min_tgl_berakhir.setDate(_min_tgl_berakhir.getDate() + 1);
            // console.log(_min_tgl_berakhir);

            // $('#tgl_berakhir').datetimepicker('setOptions', {
            $('#tgl_berakhir').datetimepicker( {
                minDate: _min_tgl_berakhir
            });
        });

		$('#tgl_berakhir').datetimepicker({
			dayOfWeekStart: 1,
			changeYear: false,
			timepicker: false,
			scrollInput: false,
			//format:'d-m-Y',
			lang: 'en',
			minDate: min_tgl_berakhir
		});
	});
$("#unduh_order_excel").click(function(){
    $("#tbn_unduh_order").click();
    return false;
});

$('.tambahjdw').click(function() {
	$('#modaljdw').modal({
		backdrop: 'static',
		keyboard: false
	});
	$('#modaljdw').modal('show');

});

$('.tbh_jdw').click(function(e) {
	//alert('demo');
	e.preventDefault();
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
    if(tgl_mulai == '' || tgl_mulai == null || endDay < startDay){
        $("#err_text").html('<b>Jadwal Berangkat,</b> Harap di isi dengan benar.');
        $("#danger-alert").show();

	}else if(tgl_berakhir == '' || tgl_berakhir == null || endDay < startDay) {
        $("#err_text").html('<b>Jadwal Pulang,</b> Harap di isi dengan benar.');
        $("#danger-alert").show();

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
})

$('#bayar').click(function(){
	$('#confirm_bayar').modal({
		backdrop: 'static',
		keyboard: false
	});
	$('#confirm_bayar').modal('show');

	$('.bayar').click(function(){
		var url 			= "{{ URL('pengajuan/upd_bayar') }}";
		var id_pengajuan 	= "{{@$id_pengajuan}}";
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

$('#upload2').click(function(){

	$('#upload_bayar').modal({
		backdrop: 'static',
		keyboard: false
	});
	$('#upload_bayar').modal('show');
	 $('#upload_form').on('submit', function(event){
	   event.preventDefault();
	   $('.upload-image').text('Loading...');
	  var id_pengajuan = "{{@$id_pengajuan}}";
	  var lk = "{{ URL('DataPengajuan4/view') }}/"+ id_pengajuan;
	  // var file = $('#gambar2').val();
	  // if(file == '')
	  // {
	  // alert('File Tidak Boleh Kosong');
	  // return false
	  // }
	  var dt = $("#upload_form").serialize();
	  var formData = new FormData();
	  formData.append('id_pengajuan',id_pengajuan);
	  formData.append('gambar', document.querySelector('#gambar').files[0]);
	  $.ajax({
	   url:"{{route('Upload.store3')}}",
	   method:"POST",
	   data:new FormData(this),
	   dataType:'JSON',
	   contentType: false,
	   cache: false,
	   processData: false,
	   success:function(data)
	   {
	    // window.location = lk;
		$('#upload_bayar').modal('hide');
		$("#id_text").html(data.message);
		$("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
			$("#success-alert").alert('close');
			location.reload();
		});
	   }
	  })
	 });

});

$('#upload').click(function(){
var id_pengajuan 	= "{{@$id_pengajuan}}";
$('#no_berita_acara').val(id_pengajuan);
$('#uploadfrm').modal('show');
});

$('.del_sample').click(function(){
	alert('Delete kode Sample');
	return false;

});

$('#print').click(function(){
	var akses 			= "{{$akses}}";
	var id_pengajuan 	= "{{@$id_pengajuan}}";
	var form 			= '';
    var url 			= "{{ URL('form/penerimaan') }}/"+id_pengajuan;
	//var url 			= "/sippt-bppi/form/penerimaan/"+id_pengajuan;
	window.open(url, '_blank');
});

$('#printlhu').click(function(){
	$('#confirm_printlhu').modal({
		backdrop: 'static',
		keyboard: false
	});
	$('#confirm_printlhu').modal('show');
	$('.printlhu').click(function(){
		var opsi 			= $('input[name="opsiLayanan"]:checked').val();
		var kodesample		= $('#kodesample').val();

	   if (opsi == 2) {
		var id_pengajuan 	= "{{@$id_pengajuan}}";
	    var url 			= "{{ URL('frm/hasil_uji2') }}/"+id_pengajuan+"/"+kodesample;
	    window.open(url, '_blank');
	   }
	   else
	   {
		var id_pengajuan 	= "{{@$id_pengajuan}}";
	    var url 			= "{{ URL('form/hasil_uji') }}/"+id_pengajuan;
	    window.open(url, '_blank');

	   }
	});

});
$("#success-alert").hide();
$('.btn_appr').click(function(){
	//alert('01');
	var urutan = <?php echo $next_urutan;?>;
	var type_bayar = <?php echo $type_bayar;?>;
	var bukti_bayar = <?php echo $bukti_bayar;?>;
	// alert(urutan);
	if(type_bayar == '6' || type_bayar == '2'){
			$('#confirm_appr').modal({
					backdrop: 'static',
					keyboard: false
				});
				$('.next_approver_error').text('');
				$("#confirm_appr").modal('show');
	}else{
		if (urutan >= 8 && bukti_bayar == 0)
		{
			alert('Upload Bukti bayar dahulu');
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
	}
});

$('.btn_rej').click(function(){
	$('#confirm_rej').modal({
		backdrop: 'static',
		keyboard: false
	});
	$("#confirm_rej").modal('show');
});
$('.yes_app').click(function(){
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

	if (approver.length == 0 && ada > 0) {
		$('.next_approver_error').text('Tidak ada approver yang dipilih');
		return false;
	}
    $("#yes_app").attr("disabled", true);
	$("#output").html('<div style="padding:10px"><img src="<?php echo URL('assets/loading.gif'); ?>" alt="Please Wait"/> <span>Loading...</span></div>');
	var url = "{{ URL('pengajuan4/upd_status') }}";
	$.ajax({
		data : {id : id,nilai : nilai,urutan : urutan,role : role,note : note,id_jenis_pengujian : id_jenis_pengujian, approver:approver, id_satker : id_satker, jml_approver:jml_approver, _token: "{{ csrf_token() }}"},
		url : url,
		type : "POST",
		success:function(response){
			$('#confirm_appr').modal('hide');
			var status = 'approved';

			$("#id_text").html('<b>Success,</b> Pengajuan telah di '+status);
			$("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
				$("#success-alert").alert('close');
				location.reload();
				$("#yes_app").attr("disabled", false);
			});
		},
		error:function(XMLHttpRequest){
			console.log(XMLHttpRequest);
		}
	});
});
$('.yes_rej').click(function(){
	var id = <?php echo $id_pengajuan;?>;
	var nilai = 2;
	var urutan = <?php echo $next_urutan;?>;
	var role = <?php echo $next_role;?>;
	var id_jenis_pengujian = <?php echo $id_jenis_pengujian;?>;
	var note = $('#notes').val();
	$("#yes_rej").attr("disabled", true);
	var url = "{{ URL('pengajuan4/upd_status') }}";
	$.ajax({
		data : {id : id,nilai : nilai,urutan : urutan,role : role,note : note,id_jenis_pengujian : id_jenis_pengujian, _token: "{{ csrf_token() }}"},
		url : url,
		type : "POST",
		success:function(response){
			$('#confirm_rej').modal('hide');
			var status = 'rejected';

			$("#id_text").html('<b>Success,</b> Pengajuan telah di '+status);
			$("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
				$("#success-alert").alert('close');
				location.reload();
				$("#yes_rej").attr("disabled", false);
			});
		},
		error:function(XMLHttpRequest){
			console.log(XMLHttpRequest);
		}
	});
});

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

	$('#upload_form_dok').on('submit', function(event){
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
		var dt = $("#upload_form_dok").serialize();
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
