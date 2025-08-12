@extends('layouts/app')
@section('title','Pengujian')
@section('judul_utama','Pengujian')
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









<div class="modal fade" role="dialog" id="uploadfrm">
          <div class="modal-dialog" style="width:450px">

            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>
                <h4 class="modal-title"><strong>Upload E-Billing</strong></h4>
              </div>
			  <form id="example-form" method="post" enctype="multipart/form-data">
                    <div class="form-group row">
                        <label class="col-lg-3 col-form-label file_billing"></label>
                        <div class="col-lg-6">
                            <input type="file" name="file_billing" id="file_billing" accept=".jpeg, .png, .pdf, .jpg">
                            <small class="form-text text-muted">Tipe .pdf/.png/.jpeg dan besar file max 1 MB</small>
                        </div>
                    </div>


              <div class="modal-footer">


              <button type="button" class="btn btn-warning uploadtbl">Upload</button>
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
				<h5 class="text-center text_warning">Apakah anda yakin untuk untuk proses selanjutnya ?</h5>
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
								foreach($next_approver as $key => $n){
									$val = ''.
									$val = $n->id.'Þ'.$n->id_jns_uji.'Þ'.$n->urutan.'Þ'.$n->role_id.'Þ'.$n->id_satker;
									echo '<input type="checkbox" name="approver[]" value="'.$val.'"'.'id="appr'.$n->id_approval.'" '.$hidden.'><label for="appr'.$n->id_approval.'">'.$n->name.'</label><br>';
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


<?php
$id_pengajuan = !empty($pengajuan->id_pengajuan) ? (int)$pengajuan->id_pengajuan : 0;
$qty_ppc = !empty($pengajuan->qty_ppc) ? (int)$pengajuan->qty_ppc : 0;
$jmlhari= !empty($pengajuan->jml_hari) ? $pengajuan->jml_hari : 0;
$bsert = !empty($pengajuan->bsert) ? $pengajuan->bsert : 0;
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

$updated_at = date("d-M-y H:i", strtotime($pengajuan->updated_at));
$role_urutan = DB::table('tbl_approval')->select('urutan')->where('id_jns_uji', $id_jenis_pengujian)->where('role_id', Session::get('_ROLEID'))->where('id_satker', $id_satker)->whereNull('deleted_at')->where('urutan', $next_urutan)->first();

$inbox		= DB::table('tbl_inbox')->where('id_pengajuan',$id_pengajuan)->where('role', Session::get('_ROLEID'))->where('urutan', $next_urutan)->first();

$file_billing = !empty($pengajuan->file_billing) ? $pengajuan->file_billing : 0;



$next = DB::table('tbl_approval')->select(DB::raw('min(urutan) as urutan'))->where([['deleted_at', null],['id_jns_uji',$id_jenis_pengujian],['urutan','>', $next_urutan]])->where('id_satker', $id_satker)->orderBy('urutan', 'ASC')->first();

$jml_next = !empty($next->urutan)? $next->urutan : 0;
$type = !empty($pengajuan->type) ? $pengajuan->type : '';
$isi_survey = !empty($pengajuan->survey) ? $pengajuan->survey : 0;
$no_billing = !empty($pengajuan->no_billing) ? $pengajuan->no_billing : 0;
$bukti_bayar = !empty($pengajuan->bukti_bayar) ? (int)$pengajuan->bukti_bayar : 0;
$bukti_bayar2 = !empty($pengajuan->bukti_bayar) ? $pengajuan->bukti_bayar : '';
$file_lhu= !empty($pengajuan->file_lhu) ? (int) $pengajuan->file_lhu : 0;
$file_lhu2= !empty($pengajuan->file_lhu) ? $pengajuan->file_lhu : 0;
$file_lhu_adendum = !empty($pengajuan->file_lhu_adendum) ? $pengajuan->file_lhu_adendum : 0;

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
<div class='alert alert-info alert-dismissable' id="success-alert" style="display: none;">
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

			<th style="vertical-align: middle; text-align:center">FORM PENGAJUAN</th>
			{{-- <td>

		   </td> --}}

		</tr>
		<tr>

			<td>
			<table class="table table-responsive table-putih" style="margin: 0px;">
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
                <label style="color:#3A3838; font-weight:500;"><?php echo $pengajuan->type_bayar;?></label>
                </td>

            </tr>

			<tr style="vertical-align:middle;">
			<td width="22%" align="right" class="form-control-label"><label>Nama Kontak (*)</label> </td>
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

            <tr style="vertical-align:middle;">
                <td width="22%" align="right" class="form-control-label"><label>Tanggal Order</label> </td>
                <td width="2%" class="form-control-label"><label> :</label></td>
                <td class="form-control-label">
                    <label style="color:#3A3838; font-weight:500;"><?php echo $tgl_pengujian;?></label>
                </td>
			</tr>

			<tr style="vertical-align:middle;">
                <td width="15%" align="right" class="form-control-label"><label>Jenis Pengajuan</label> </td>
                <td width="2%" class="form-control-label"><label> :</label></td>
                <td class="form-control-label">
                    <label style="color:#3A3838; font-weight:500;"><?php echo $jns_pengujian;?></label>
                </td>
			</tr>

            {{-- di disable agar jarak tidak terlalu rengang --}}
			{{-- </table>
			</td>

		</tr>

		<tr>

			<td>
			<table class="table table-responsive"> --}}

			<tr style="vertical-align:middle; display: none;">
                <td width="22%" align="right" class="form-control-label"><label>Tanggal</label> </td>
                <td width="2%" class="form-control-label"><label> :</label></td>
                <td class="form-control-label">
                    <label style="color:#3A3838; font-weight:500;">
                        <?php echo $tgl_pengujian;?>
                    </label>
                </td>
			</tr>

			<tr style="vertical-align:middle; display: none;">
                <td width="15%" align="right" class="form-control-label"><label>Jenis Pengajuan</label> </td>
                <td width="2%" class="form-control-label"><label> :</label></td>
                <td class="form-control-label">
                    <label style="color:#3A3838; font-weight:500;">
                        <?php echo $jns_pengujian;?>
                    </label>
                </td>
			</tr>

			<tr style="vertical-align:middle;">
			<td width="100%" align="right" colspan="3" class="form-control-label">

               {{-- @if ($next_urutan < 1 ) --}}
               @if ($next_urutan < 0 )

				<div class="row">
                	<table id="example88" class="table table-bordered table-striped">
					<thead>
                        <tr>
                            <th style="text-align:center; width:4%">No.</th>
                            <th style="text-align:center; width:20%">Jumlah PPC</th>
                            <th style="text-align:center; width:20%">Jumlah Hari</th>
                            <th style="text-align:center; width:25%">Tarif Pengambilan Sampling </th>
                        </tr>
                        <tr>
                            <td colspan="3">
                                BIAYA SAMPLING
                            </td>
                            <td colspan="3">
                                Belum Terisi
                            </td>
                        </tr>
					</thead>
					</table>

                    {{-- <div class="row col-12">
                        <div class="col-md-12">
                            <table class="table table-bordered">
                                <tr>
                                    <td>BIAYA SAMPLING</td>
                                    <td>Belum Terisi</td>
                                </tr>
                            </table>
                        </div>
                    </div> --}}
                    <table class="table table-bordered">
                        <tr>
                            <td>BIAYA SERTIFIKAT</td>
                            <td>Belum Terisi</td>
                        </tr>
                    </table>

					<div class="col-md-6" style="display: none;">
                        <table id="example88" class="table table-bordered">
                        <tr>
                        <td class="table-success">BIAYA SAMPLING:</td>
                        </tr>
                        </table>
                	</div>

				 <div class="col-md-3" style="display: none;">

	                  <input type="text" id="total" name="total" disabled class="form-control" value="Belum Terisi">

			      </div>
              </div>
				<div class="row" style="display: none;">
                	<div class="col-md-6">
                        <table id="example88" class="table table-bordered">
                            <tr>
                                <td class="table-success">BIAYA SERTIFICATE:</td>
                            </tr>
                        </table>
                	</div>

				 <div class="col-md-3">

	                  <input type="text" id="total" name="total" disabled class="form-control" value="Belum Terisi">

			      </div>
              </div>
             @else

			   	<table id="example88" class="table table-bordered table-striped">
					<thead><tr>
						<th style="text-align:center; width:4%">No.</th>
						<th style="text-align:center; width:15%">Nama Sample</th>
						<th style="text-align:center; width:25%">Parameter Uji </th>
                        <th style="text-align:center; width:10%">Jml. Titik</th>
						<th style="text-align:center; width:25%">Tarif parameter uji</th>
                        <th style="text-align:center; width:25%">Sub Total</th>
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
									echo '<td style="vertical-align: middle;">'.$n->kriteria_uji.'</td>';echo '<td style="vertical-align: middle;">'.$n->qty.'</td>';
									echo '<td style="vertical-align: middle;">Rp.'.number_format($n->tarif_kriteria_uji,0,',','.').'</td>';
									$subtotal = $n->tarif_kriteria_uji * $n->qty;
									echo '<td style="vertical-align: middle; text-align: right;">Rp.'.number_format($subtotal,0,',','.').'</td>';

									echo '</tr>';
									$total = $total + $subtotal;
								}
							}

						  $rupiah 	= 'Rp '.number_format($total,0,',','.');

                        ?>
                        <tr>
                            <td colspan="5">
                                <b>1. BIAYA PENGUJIAN</b>
                            </td>
                            <td style="text-align: right;">
                                {{$rupiah}}
                            </td>
                        </tr>
					</tbody>
                </table>

            {{-- original hide --}}
			<div class="row" style="display: none;">
                	<div class="col-md-4">
                	<table id="example88" class="table table-bordered">
					<tr>
					<td class="table-success">1.BIAYA PENGUJIAN:</td>
					</tr>
					</table>
                	</div>

				  <div class="col-md-8">
	                  <input type="text" id="total" name="total" disabled class="form-control" value="{{$rupiah}}">

			      </div>
            </div>

			 <div class="row">
                <div class="col-md-12">
                <div class="row">
                  <table id="example88" class="table table-bordered table-striped" style="margin-left: 8px; margin-right: 8px;">
					<thead>
					<tr>

						<th style="text-align:center; width:20%">Jumlah PPC</th>
						<th style="text-align:center; width:20%">Jumlah Hari</th>
						<th style="text-align:center; width:25%">Tarif Pengambilan Sampling </th>
					</tr>
					</thead>
					<tr style="vertical-align:middle;">
                        <td width="15%" align="right" class="form-control-label"><label><?php echo $qty_ppc;?></label> </td>
                        <td width="2%" class="form-control-label" style="text-align: right;"><label> <?php echo $jmlhari;?></label></td>
                        <td class="form-control-label" style="text-align: end;">
                        <?php echo 'Rp '.number_format(530000,0,',','.') ;?>
                        <?php
                            $totalsampling = ($jmlhari * $qty_ppc * 530000);
                        ?>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2"><b>2. BIAYA SAMPLING</b></td>
                        <td style="text-align: right;"><?php echo 'Rp '.number_format($totalsampling,0,',','.') ;?></td>
                    </tr>

				  </table>
				</div>

                {{-- original hide --}}
				<div class="row" style="display: none;">
					<div class="col-md-4">
                	<table id="example88" class="table table-bordered">
					<tr>
					<?php
					//$totalsampling = ($jmlhari * $qty_ppc * 530000);
					?>
					<td class="table-success">2.BIAYA SAMPLING</td>
					</tr>
					</table>
                	</div>
					<div class="col-md-8">
	                  <input type="text" id="total" name="total" disabled class="form-control" value="<?php echo 'Rp '.number_format($totalsampling,0,',','.') ;?>">
			      </div>

                 </div>

                 <div class="row">
                    <div class="col-lg-12">
                        <table id="example88" class="table table-bordered" style="margin: 0px;">
                            <tr>
                                <td><b>3. BIAYA SERTIFIKAT</b></td>
                                <td style="text-align: right;"><?php echo 'Rp '.number_format($bsert,0,',','.') ;?></td>
                            </tr>
                        </table>
                    </div>
                 </div>

                 {{-- original --}}
				 <div class="row" style="display: none;">
                	<div class="col-md-4">
                        <table id="example88" class="table table-bordered">
                            <tr>
                                <td class="table-success">3.BIAYA SERTIFIKAT:</td>
                            </tr>
                        </table>
                	</div>

				    <div class="col-md-8">

	                  <input type="text" id="totalsert" name="totalsert" disabled class="form-control" value="<?php echo 'Rp '.number_format($bsert,0,',','.') ;?>">

			        </div>
                </div>
                <hr>

                <div class="row">
                    <div class="col-lg-12">
                        <table id="example88" class="table table-bordered" style="margin: 0px;">
                            <tr>
                                <td><b>TOTAL BIAYA</b></td>
                                <?php
                                    $totalall =  $totalsampling + $total + $bsert ;
                                ?>
                                <td style="text-align: right;"><?php echo 'Rp '.number_format($totalall,0,',','.') ;?></td>
                            </tr>
                        </table>
                    </div>
                </div>

                {{-- original --}}
				<div class="row" style="display: none;">
                	<div class="col-md-8">
                	<table id="example88" class="table table-bordered">
					<tr>
					<td class="table-success">TOTAL BIAYA:</td>
					</tr>
					</table>
                	</div>
				<?php
				// $totalall =  $totalsampling + $total + $bsert ;
                ?>
				 <div class="col-md-4">

	                  <input type="text" id="totalsert" name="totalsert" disabled class="form-control" value="<?php echo 'Rp '.number_format($totalall,0,',','.') ;?>">

			      </div>
                </div>

			 @endif


			</td>
            </tr>

			<tr style="vertical-align:middle;">
                <td width="100%" align="right" colspan="3" class="form-control-label">

                @if($next_urutan == 1)

                @else
                    <button type="button" class="btn btn-success" id="print" style="margin-left:10px;">
                        <i class="fa fa-file-o"></i> Lihat Penawaran
                    </button>
                @endif

                </td>
			</tr>

			</table>
			</td>

		</tr>

		</form>
		<tr>
			<td class="col-md-12">
			@if($isi_survey == 0 && $survey == 1)
			<button type="button" class="btn btn-danger" id="btn_survey" style="margin-left:10px;">Isi Survey</button>
			@else
			@if(!empty($role_urutan))
			   @if ($next_urutan == $role_urutan->urutan && $inbox->status < 3)

					@if($sbayar == 1)
					<div class="box-footer" style="height:30px; float:right;">
					<button type="button" class="btn btn-danger btn_rej" style="margin-left:390px;"><i class="glyphicon glyphicon-remove"></i> Cancel </button>
					<button type="button" class="btn btn-success btn_appr"><i class="fa fa-check"></i>Sudah Membayar</button>

					</div>
                    @elseif($next_urutan > 20)
                      <div class="box-footer" style="height:30px; float:right;">
					<button type="button" class="btn btn-success btn_appr"><i class="fa fa-check"></i> Permohonan Selesai</button>

					</div>
                     @elseif($next_urutan == 4)
                   <div class="box-footer" style="height:30px; float:right;">
					<button type="button" class="btn btn-danger btn_rej" style="margin-left:390px;"><i class="glyphicon glyphicon-remove fa fa-times"></i> Cancel Order</button>
					<button type="button" class="btn btn-success btn_appr"><i class="fa fa-check"></i>Setuju</button>

					</div>
                     @else

					<div class="box-footer" style="height:30px; float:right;">
					<button type="button" class="btn btn-danger btn_rej" style="margin-left:390px;"><i class="glyphicon glyphicon-remove fa fa-times"></i> Cancel Order</button>
					<button type="button" class="btn btn-success btn_appr"><i class="fa fa-check"></i>Approve</button>

					</div>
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

            <div class="card-body">
			<table  class="table table-reponsive">
	         @if ($status == 4)
		<tr class="header_kolom">
		<th style="vertical-align: middle; text-align:left">PRINT HASIL </th>
		</tr>
		<tr>
		<td style='text-align:left;vertical-align:middle'>

				<button type="button" class="btn btn-success" id="printlhu" style="margin-left:10px;">PRINT LHU</button>

			</td>
		</tr>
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
		}
		if($file_lhu_adendum){
			$download_adendum = URL('LHU/'.$file_lhu_adendum);
			$link_adendum = '<br><a href="'.$download_adendum.'" target="_blank" ><i class="icon-download-alt"> </i> '.$file_lhu_adendum.' </a>' ;
			echo "File HASIL ADDENDUM :" .$link_adendum;
		}
		//if($no_billing){

		//echo "<br>No LHU : ".$no_billing;
		//}
	    ?>

			</td>
		</tr>
		@endif
		<tr class="header_kolom">
			<th style="vertical-align: middle; text-align:left"> STATUS BAYAR :</th>
		</tr>
		<tr>
		<td style='text-align:left;vertical-align:middle'>
		@if($lunas == 0)
			<label> BELUM BAYAR</label>
		@endif

       @if($lunas > 0)
		    <label> PEMBAYARAN LUNAS</label>

		@endif
			</td>
		</tr>
		<tr class="header_kolom">
			<th style="vertical-align: middle; text-align:left">E-Billing</th>
		</tr>

		<tr>
		<td style='text-align:left;vertical-align:middle'>
		<?PHP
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

	    ?>

			</td>
		</tr>

				<tr class="header_kolom">
			<th style="vertical-align: middle; text-align:left">BUKTI BAYAR</th>
		</tr>

		<tr>
		<td style='text-align:left;vertical-align:middle'>

		<?PHP
		if($bukti_bayar <> 0){
		if($status == 4 || $next_urutan  > 0 ){
      	$download = '';
		$download = URL('BB/'.$bukti_bayar2);
        $link = '<a href="'.$download.'" target="_blank" ><i class="icon-download-alt"> </i> '.$bukti_bayar2.' </a>' ;

		 echo "<b>Bukti Bayar :" .$link."</b>";
		}
		}else
		{

        if($next_urutan  == 6 ){
		echo '<button type="button" class="btn btn-danger pull-left" id="upload2" name="upload2" style="margin-left: 0px;"><i class="fa fa-upload"></i> Upload Bukti Bayar </button>';
		}
		}
	    ?>
        </td>
		</tr>
		

	</table>


 	</div>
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

<div class="modal fade" role="dialog" id="confirm_printlhu">
          <div class="modal-dialog" style="width:600px">
            <div class="modal-content">
              <div class="modal-header">
			    <h4 class="modal-title"><strong>Print LHu</strong></h4>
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
                				 Berdasarkan Kode Sample<br>
                			</label>
                		</div>
                	</div>
                </div>
				 <div class="row">
					<div class="col-md-12">
						<input type="hidden" name="id_pengajuan" id="id_pengajuan" value="{{@$id_pengajuan}}">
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

<script>
$('#btn_survey').click(function(){
///alert('isi survey');
var id_pengajuan 	= "{{@$id_pengajuan}}";
var url = "{{ URL('isisurvey') }}/3/"+id_pengajuan;
window.location.href = url;
});

$('#upload').click(function(){
var id_pengajuan 	= "{{@$id_pengajuan}}";
//alert(id_pengajuan);
var url 	= "{{ URL('Upload') }}"+"/"+id_pengajuan;
$(location).attr('href',url);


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
	//alert(url);
	//return false;
	window.open(url, '_blank');
});
$('#printlhu').click(function(){
	$('#confirm_printlhu').modal({
		backdrop: 'static',
		keyboard: false
	});
	$('#confirm_printlhu').modal('show');

	$('.printlhu2').click(function(){
		var opsi 			= $('input[name="opsiLayanan"]:checked').val();
		var kodesample		= $('#kodesample').val();
        var id_pengajuan 	= "{{@$id_pengajuan}}";

	   if (opsi == 2) {		   
		  
	    var url 	= "{{ URL('form3/hasil_uji') }}/"+kodesample+'/t1';
	    window.open(url, '_blank');   		

	   }
	   else
	   {
		 		
		var url 	= "{{ URL('form/hasil_uji') }}/"+id_pengajuan;
	    window.open(url, '_blank');
	   }
	});
});

$('#upload2').click(function(){

//alert('demo');

var id_pengajuan 	= "{{@$id_pengajuan}}";
$('#no_berita_acara').val(id_pengajuan);
var url 	= "{{ URL('Upload') }}/bb"+"/"+id_pengajuan;
$(location).attr('href',url);

//$(location).attr('href',url);

});


$("#success-alert").hide();
$('.btn_appr').click(function(){

	var urutan = <?php echo $next_urutan;?>;
	var bukti_bayar = <?php echo $bukti_bayar;?>;

	if (urutan == 6 && bukti_bayar == 0)
	{
	alert('Upload Bukti bayar');
	return false;
	}

	$('#confirm_appr').modal({
		backdrop: 'static',
		keyboard: false
	});
	$('.next_approver_error').text('');
	$("#confirm_appr").modal('show');
	//alert(file_lhu);


});

$('.btn_updateba').click(function(){
	$('#btn_appr2').modal({
		backdrop: 'static',
		keyboard: false
	});
	//$('.next_approver_error').text('');
	$("#updateba").modal('show');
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
        var id_pengajuan 	= "{{@$id_pengajuan}}";

	   if (opsi == 2) {		   
		  
	    var url 	= "{{ URL('form3/hasil_uji') }}/"+kodesample+'/t1';
	    window.open(url, '_blank');   		

	   }
	   else
	   {
		 		
		var url 	= "{{ URL('form/hasil_uji') }}/"+id_pengajuan;
	    window.open(url, '_blank');
	   }

	});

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

	//alert(urutan);

    $("#yes_app").attr("disabled", true);
	$("#output").html('<div style="padding:10px"><img src="<?php echo URL('assets/loading.gif'); ?>" alt="Please Wait"/> <span>Loading...</span></div>');
	var url = "{{ URL('pengajuan/upd_status') }}";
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
	var url = "{{ URL('pengajuan/upd_status') }}";
	$.ajax({
		data : {id : id,nilai : nilai,urutan : urutan,role : role,note : note,id_jenis_pengujian : id_jenis_pengujian, _token: "{{ csrf_token() }}"},
		url : url,
		type : "POST",
		success:function(response){
			$('#confirm_appr').modal('hide');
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
</script>
@endsection
