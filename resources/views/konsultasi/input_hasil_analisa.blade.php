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
        border:1px solid black;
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
        padding: 5px;
    }
</style>

<div class="modal fade" role="dialog" id="confirm_save">
          <div class="modal-dialog" style="width:400px">
            <div class="modal-content">
              <div class="modal-header">
			  <h4 class="modal-title"><strong>Proses Hasil Pengujian</strong></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>

              </div>

              <div class="modal-body">
				<h4 class="text-center">Apakah Hasil Analisa akan di proses? Cek Hasil Analisa yang masih Kosong </h4>
				<input type="hidden" id="save_res" value="">
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success yes_save">Proses Selanjutnya</button>
              </div>
            </div>
            <!-- /.modal-content -->
          </div>
          <!-- /.modal-dialog -->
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
				<h4 class="text-center text_warning">Apakah anda yakin untuk <br><strong> membatalkan</strong> pengajuan ini ? dengan memilih reject, hasil analisa akan di reset ulang</h4>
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

<div class="modal fade" role="dialog" id="modalhasiluji">
          <div class="modal-dialog" style="width:370px">
            <div class="modal-content">
              <div class="modal-header">
			  <h4 class="modal-title"><strong>Input Hasil</strong></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>

              </div>

              <div class="modal-body">              
               <input type="hidden" class="form-control" id="tipe" name="tipe" value="2">
			 	<input type="hidden" class="form-control" id="id_prm" name="id_prm" value="">
                <div id="hs" name="hs" >
				 <label>Hasil</label>
				 <input type="text" class="form-control" id="hasiluji" name="hasiluji">
                 <label>Metode</label>
				 <input type="text" class="form-control" id="metode_uji" name="metode_uji">

				 <label>Baku Mutu</label>
				 <input type="text" class="form-control" id="bakumutu" name="bakumutu">				 
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-warning tbh_uji" id="tbh_uji">Update</button>
              </div>
            </div>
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
$id_pengajuan 			= !empty($pengajuan->id_pengajuan) ? (int)$pengajuan->id_pengajuan : 0;
$nama_kontak_pengusul 	= !empty($pengajuan->nama_kontak_pengusul) ? $pengajuan->nama_kontak_pengusul : '-';
$alamat_kontak_pengusul = !empty($pengajuan->alamat_kontak_pengusul) ? $pengajuan->alamat_kontak_pengusul : '-';
$hp_pengusul 			= !empty($pengajuan->hp_pengusul) ? $pengajuan->hp_pengusul : '-';
$email_pengusul 		= !empty($pengajuan->email_pengusul) ? $pengajuan->email_pengusul : '-';
$company_pengusul 		= !empty($pengajuan->company_pengusul) ? $pengajuan->company_pengusul : '-';
$alamat_company_pengusul 	= !empty($pengajuan->alamat_company_pengusul) ? $pengajuan->alamat_company_pengusul : '-';
$phone_company_pengusul 	= !empty($pengajuan->phone_company_pengusul) ? $pengajuan->phone_company_pengusul : '-';
$tgl_pengujian 			= !empty($pengajuan->created_at) ? date('d-m-Y', strtotime($pengajuan->created_at)) : '-';
$jns_pengujian 			= !empty($pengajuan->jns_pengujian) ? $pengajuan->jns_pengujian : '-';
$sample_pengujian 		= !empty($pengajuan->sample_pengujian) ? $pengajuan->sample_pengujian : '-';
$qty_pengujian 			= !empty($pengajuan->qty_pengujian) ? $pengajuan->qty_pengujian : '-';
$ket_pengujian 			= !empty($pengajuan->ket_pengujian) ? $pengajuan->ket_pengujian : '-';
$uraian_pengujian 		= !empty($pengajuan->uraian_pengujian) ? $pengajuan->uraian_pengujian : '-';
$company_biaya 			= !empty($pengajuan->company_biaya) ? $pengajuan->company_biaya : '-';
$alamat_company_biaya 	= !empty($pengajuan->alamat_company_biaya) ? $pengajuan->alamat_company_biaya : '-';
$company_laporan 		= !empty($pengajuan->company_laporan) ? $pengajuan->company_laporan : '-';
$alamat_company_laporan = !empty($pengajuan->alamat_company_laporan) ? $pengajuan->alamat_company_laporan : '-';
$pernyataan_perubahan 	= !empty($pengajuan->pernyataan_perubahan) && (int)$pengajuan->pernyataan_perubahan > 0 ? 'checked' : '';
$pernyataan_setuju 		= !empty($pengajuan->pernyataan_setuju) && (int)$pengajuan->pernyataan_setuju > 0 ? 'checked' : '';
$bahasa 				= !empty($pengajuan->bahasa) && (int)$pengajuan->bahasa > 1 ? 'Inggris' : 'Indonesia';
$sisa_sample 			= !empty($pengajuan->sisa_sample) && (int)$pengajuan->sisa_sample > 1 ? 'Tidak Diambil' : 'Diambil';
$next_urutan 			= !empty($pengajuan->next_urutan) ? (int)$pengajuan->next_urutan : 0;
$next_role 				= !empty($pengajuan->next_role) ? (int)$pengajuan->next_role : 0;
$id_jenis_pengujian 	= !empty($pengajuan->id_jenis_pengujian) ? (int)$pengajuan->id_jenis_pengujian : 0;
$status = !empty($pengajuan->status) ? (int)$pengajuan->status : 0;
$id_satker 	= !empty($pengajuan->id_satker) ? (int)$pengajuan->id_satker : 0;
$jml_approver 	= !empty($pengajuan->jml_approver) ? (int)$pengajuan->jml_approver : 0;
$akses 		= Session::get('_AKSES');
$lunas 		= !empty($pengajuan->lunas) ? (int)$pengajuan->lunas : 0;
$acuan 			= !empty($pengajuan->acuan) ? (string)$pengajuan->acuan : '';

$updated_at = date("d-M-y H:i", strtotime($pengajuan->updated_at));

//$role_urutan = DB::table('tbl_approval')->select('urutan')->where('id_jns_uji', $id_jenis_pengujian)->where('role_id', Session::get('_ROLEID'))->where('id_satker', $id_satker)->whereNull('deleted_at')->where('urutan', $next_urutan)->first();
//$inbox		= DB::table('tbl_inbox')->where('id_pengajuan', $id_pengajuan)->where('role', Session::get('_ROLEID'))->where('urutan', $next_urutan)->first();
//$role_urutan 	= DB::table('tbl_approval')->select('urutan')->where('id_jns_uji', $id_jenis_pengujian)->where('role_id', Session::get('_ROLEID'))->where('id_satker', $id_satker)->whereNull('deleted_at')->first();

$role_urutan = DB::table('tbl_approval')->select('urutan')->where('id_jns_uji', $id_jenis_pengujian)->where('role_id', Session::get('_ROLEID'))->where('id_satker', $id_satker)->whereNull('deleted_at')->where('urutan', $next_urutan)->first();

$inbox		= DB::table('tbl_inbox')->where('id_pengajuan', $id_pengajuan)->where('role', Session::get('_ROLEID'))->where('urutan', $next_urutan)->first();

//dd($inbox);

$next = DB::table('tbl_approval')->select(DB::raw('min(urutan) as urutan'))->where([['deleted_at', null],['id_jns_uji',$id_jenis_pengujian],['urutan','>', $next_urutan]])->where('id_satker', $id_satker)->orderBy('urutan', 'ASC')->first();
$jml_next = !empty($next->urutan)? $next->urutan : 0;


$check = array('tbl_uji_kalibrasi.*', 'tbl_uji_parameter.*');
$selected_check = DB::table('tbl_uji_kalibrasi')
				->select($check)
				->leftJoin('tbl_uji_parameter','tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_uji_parameter.id_pengajuan')
				->where('tbl_uji_kalibrasi.id_pengajuan', $id_pengajuan)
				//->where('tbl_uji_parameter.id_analis', Auth::user()->id)
				->whereNull('tbl_uji_parameter.updated_by')
				->whereNull('deleted_at')->get();

$urutan = !empty($inbox->urutan) ? (int)$inbox->urutan : 0;
$status  = !empty($inbox->status) ? (int)$inbox->status : 0;

$jml_st		= DB::table('tbl_jadwalkomite')->select(DB::raw('count(id_tr) as count'))
->where('id_pengajuan', $id_pengajuan)
->where('user_id', Auth::user()->id)
->where('st',0)
->get();
$jml_st = $jml_st[0]->count;

$jml_st2		= DB::table('tbl_jadwalkomite')->select(DB::raw('count(id_tr) as count'))
->where('id_pengajuan', $id_pengajuan)
->where('user_id', Auth::user()->id)
->where('st',3)
->get();

$jml_st2 = $jml_st2[0]->count;


if($status <> 4)
{
$jmlinbox		= DB::table('tbl_inbox')->where('id_pengajuan',$id_pengajuan)->where('status', 1);
$cekurutan		= DB::table('tbl_inbox')->where('id_pengajuan',$id_pengajuan)->where('status', 1)->first();
if($cekurutan->urutan <> $next_urutan)
{
DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update(array('next_urutan'=>$cekurutan->urutan));
}
}
?>        <div class="row">
          <div class="col-lg-8">
            <div class="card">
              <div class="card-body">
             <table class="table table-responsive table-putih-parent">

			<tr style="vertical-align:middle;">
			<td width="22%" align="right" class="form-control-label"><label>Tanggal</label> </td>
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

			<tr style="vertical-align:middle;">
			<td width="15%" align="right" class="form-control-label"><label>Jenis Layanan</label> </td>
			<td width="2%" class="form-control-label"><label> :</label></td>
			<td class="form-control-label">
			<label style="color:#3A3838; font-weight:500;">
				<?php $info = '';
					foreach($parameter_uji as $p)
					{
						$info = $info.', '.$p->kriteria_uji;
					}
					echo substr($info, 2);
					?>
			</label>
			</td>
            </tr>

            <tr style="vertical-align:middle;">
                <td width="15%" align="right" class="form-control-label"><label>Acuan Peraturan</label> </td>
                <td width="2%" class="form-control-label"><label> :</label></td>
                <td class="form-control-label">
                    <label style="color:#3A3838; font-weight:500;"><?php echo $acuan;?></label>
                </td>
            </tr>

			<tr style="vertical-align: middle; display: none;">
			<td width="10%" align="right" class="form-control-label"><label>Total Tarif</label> </td>
			<td width="2%" class="form-control-label"><label> :</label></td>
			<td class="form-control-label">
				<label style="color:#3A3838; font-weight:500;">
					<?php $tarif = 0;
					foreach($parameter_uji as $p)
					{
						$tarif += $p->tarif_kriteria_uji;
					}
					echo number_format($tarif, 0, ",",".");
					?>
				</label>
			</td>
			</tr>

			<tr style="vertical-align:middle; display: none;">
			<td width="15%" align="right" class="form-control-label"><label>Nama Barang / Bahan</label> </td>
			<td width="2%" class="form-control-label"><label> :</label></td>
			<td class="form-control-label">
			<label style="color:#3A3838; font-weight:500;"><?php echo $sample_pengujian;?></label>
			</td>
			</tr>

			<tr style="vertical-align:middle; display: none;">
			<td width="15%" align="right" class="form-control-label"><label>Banyaknya</label> </td>
			<td width="2%" class="form-control-label"><label> :</label></td>
			<td class="form-control-label">
			<label style="color:#3A3838; font-weight:500;"><?php echo $qty_pengujian;?></label>
			</td>
			</tr>

			<tr style="vertical-align:middle; display: none;">
			<td width="15%" align="right" class="form-control-label"><label>Keterangan Lainnya</label> </td>
			<td width="2%" class="form-control-label"><label> :</label></td>
			<td class="form-control-label">
			<label style="color:#3A3838; font-weight:500;"><?php echo $ket_pengujian;?></label>
			</td>
			</tr>

			<tr style="vertical-align:middle; display: none;">
			<td width="15%" align="right" class="form-control-label"><label>Uraian mengenai pengujian</label> </td>
			<td width="2%" class="form-control-label"><label> :</label></td>
			<td class="form-control-label">
			<label style="color:#3A3838; font-weight:500;"><?php echo $uraian_pengujian;?></label>
			</td>
			</tr>

			</table>
              </div>
            </div>

            <div class="card card-primary card-outline">
              <div class="card-body">
                <h5 class="card-title">INPUT HASIL AUDIT</h5>

                <p class="card-text">

						@if($selected_param->isNotEmpty())

							<form role="form" id="form_users" autocomplete="off">
							{{ csrf_field() }}
									<input type="hidden" name="id_pengajuan" id="id_pengajuan" value="{{$pengajuan->id_pengajuan}}">
									<div class="row">
									<div class="col-md-12">
										<div class="form-group">
								   <table class="table table-responsive table-bordered">
								   <tr>
										<th style="text-align:left; width:20%">ID</th>							
										<th style="text-align:left; width:20%">Metode</th>
										<th style="text-align:left; width:25%">Hasil</th>							   
										<th style="text-align:left; width:20%">Status</th>

									</tr>

										@foreach($selected_param as $s)
										<?php										
                                         $idsampee = $s->id_param;
										$idparam = $s->id_parameter_uji;
									    $pra = DB::table('tbl_uji_parameter')
										->where('id',$idsampee)->first();
										$stu = DB::table('tbl_uji_sample')
										->where('id_sample',$pra->id_sample)->first();
										$kodesamp =  !empty($stu->kode_sample) ? $stu->kode_sample : 0;			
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
										$info = $s->id;
										//echo $info;

										?>
										<td width="3%" class="form-control-label"><label>{{$s->id_tr}} </label></td>										
										<td width="20%" class="form-control-label"><label>{{$s->kriteria_uji}} </label></td>
										<td width="25%" class="form-control-label">


										@if(!empty($role_urutan))
				                        @if ($next_urutan == $role_urutan->urutan && $inbox->status < 3)

										@if ($s->st == 0 || $s->st == 3 || $s->st == 1)
										<input type="text" id="hasil{{$s->id}}" name="hasil{{$s->id}}" class="form-control" value="{{$s->hasiluji}}">
										@else
										<label>{{$s->hasiluji}}</label>
										@endif
									    @else
										<label>{{$s->hasiluji}} </label>

										@endif
										@else
										<label>{{$s->hasiluji}} </label>	
                                        @endif
										</td>										

										<td width="20%" class="form-control-label">
										
										@if(!empty($role_urutan))
				                        @if ($next_urutan == $role_urutan->urutan && $inbox->status < 3)

										@if($oto->isihasiluji == 1 && $s->st != 2)
										<button type="button" id="{{$s->id_tr}}" class="btn btn-success pull-left inputhasil"><i class="fa fa-file-text"></i> Hasil Konsultansi </button>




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
				<?php
				//echo $jml_st;
				//echo $jml_st2;
				//echo $next_urutan ;
				//echo  $role_urutan->urutan;
				?>
				@if(!empty($role_urutan))
				@if ($next_urutan == $role_urutan->urutan && $inbox->status < 3)
				
				<div class="box-footer" style="height:30px; float:right;">
					<button type="button" class="btn btn-danger btn_rej" style="margin-left:390px;"><i class="glyphicon glyphicon-remove fa fa-times"></i> Reject</button>
					<button type="button" class="btn btn-success btn_appr"><i class="fa fa-check"></i> Approve</button>
				</div>
			
				@endif
				@endif

              </div>
            </div><!-- /.card -->



          </div>
          <!-- /.col-md-6 -->
          <div class="col-lg-3">
            <div class="card">
              <div class="card-header">
                <h5 class="m-0">HISTORY</h5>
              </div>
              <div class="card-body">
                		<table>
		<tr class="header_kolom">

		</tr>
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
							if($ph->urutan > 7){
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
						//	}


					echo	'<span class="text">'.$status_name.''.$notes.'<br/>'.$date_point.'</span>

					</li>';
							// echo '<span class="direct-chat-text"><b>'.ucwords($ph['nama_course']).'</b><br/>'.$date_point.'</span>';
							// echo '</div>';
						}
						}
					?>
				</ul>

			</td>
		</tr>

		<tr>
		<td style='text-align:center;vertical-align:middle'>
		 		<div class="box direct-chat direct-chat-warning">
                <div class="box-body">
                  <div class="direct-chat-messages">
					<ul class="todo-list ui-sortable">
					<?php
					if($status == 4){
							echo '<li style="background:#00a65a !important; font-size:12px; color:#fff;">
							<span class="text">Completed<br/>'.$updated_at.'</span>

							</li>';
					}else
					{
					foreach($statuse as $ph1){
						 $status_name = "Menunggu Dari";
						echo '<li style="background:#d2d6de; font-size:12px; color:#0A2D93;">';
						echo	'<span class="text">'.$status_name.' : '.$ph1->name." - $ph1->nama_level".'</span>

                    </li>';
					}
					}
					?>
					</ul>
				</div>
               	</div>
				</div>
        </td>
		</tr>
			</table>
              </div>
            </div>

          </div>
          <!-- /.col-md-6 -->
        </div>


</div>
</div>
<script>
$(document).ready(function () {
//console.log('demo');
});

$('.inputhasil').click(function(){
	var val = $(this).get(0).id;
	//alert(val);
	$('#id_prm').val(val);
	$('#modalhasiluji').modal({
		backdrop: 'static',
		keyboard: false
	});
	$("#modalhasiluji").modal('show');
});

$('.tbh_uji').click(function(){
 var tipe	= $("[name='tipe'] option:selected").val();
 var hs	= $('#hasiluji').val();
 var id_prm	= $('#id_prm').val();
 var bakumutu	= $('#bakumutu').val();
 var satuan	= $('#satuan').val();
 var metode_uji	= $('#metode_uji').val();
 if(hs == '' || bakumutu == '' || satuan == '' || metode_uji == '')
 {
 alert('isian harus lengkap');
 return false; 
 } 

	var url 	= "{{ URL('pengajuan5/HASIL2') }}";
	$("#tbh_uji").attr("disabled", true);
	$.ajax({
		data : {id_prm : id_prm,metode_uji: metode_uji, hs: hs,tipe: tipe,bakumutu:bakumutu,satuan:satuan, _token: "{{ csrf_token() }}"},
		url : url,
		type:'POST',
		url : url,
		error:function(XMLHttpRequest){console.log(XMLHttpRequest)},
		success:function(response){

			if(response != 'taken'){
			location.reload();

			}
		}
	})
});
$('.save2').click(function(){
	   // alert('click');
	    var idpr = $(this).get(0).id;
        //alert(idpr);
		var analisa	= $('#hasil'+idpr).val();
       	var url = "{{ URL('pengajuan/inputhasil/proses') }}";
		var id = <?php echo $id_pengajuan;?>;
		var lk = "{{ URL('DataPengajuan/view') }}/"+ id;
		$.ajax({
		data : {id : idpr,hasil : analisa, _token: "{{ csrf_token() }}"},
		type:'POST',
		url : url,
		error:function(XMLHttpRequest){
			//alert('sarwosssssssssssss');
		//	window.location = lk;
			//location.reload(lk);
		},
		success:function(response){
			//if(response != 'taken'){
		//	location.reload(lk);
			//window.location = lk;

			//}
		}
	});
//});
});


$('.btn_appr').click(function(){
	$('#confirm_appr').modal({
		backdrop: 'static',
		keyboard: false
	});
	$("#confirm_appr").modal('show');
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
	$.each($("input[name='approver[]']:checked"), function(){
		approver.push($(this).val());
	});
	var ada = {{ $jml_next }};
	if (approver.length == 0) {
		alert('tidak ada Approval yang dituju');
		return false;
	}
	$("#yes_app").attr("disabled", true);
	$("#output").html('<div style="padding:10px"><img src="<?php echo URL('assets/loading.gif'); ?>" alt="Please Wait"/> <span>Loading...</span></div>');
	var url = "{{ URL('pengajuan/upd_status') }}";
	$.ajax({
		data : {id : id,nilai : nilai,urutan : urutan,role : role,note : note,id_jenis_pengujian : id_jenis_pengujian, approver:approver, id_satker : id_satker, jml_approver:jml_approver, _token: "{{ csrf_token() }}"},
		url : url,
		type : "POST",
		success:function(response){
		location.reload();
        $("#yes_app").attr("disabled", false);
		},
		error:function(XMLHttpRequest){
			console.log(XMLHttpRequest);
		}
	});
});


$('.btn_rej').click(function(){
	//alert('test');
	$('#confirm_rej').modal({
		backdrop: 'static',
		keyboard: false
	});
	$("#confirm_rej").modal('show');
});
$('.yes_rej').click(function(){
	//alert('test');
	var id = <?php echo $id_pengajuan;?>;
	var nilai = 2;
	var urutan = <?php echo $next_urutan;?>;
	var id_jenis_pengujian = <?php echo $id_jenis_pengujian;?>;
	var role = <?php echo $next_role;?>;
	var note = $('#notes').val();
	var url = "{{ URL('pengajuan/upd_status') }}";
	$("#yes_rej").attr("disabled", true);
	$.ajax({
		data : {id : id,nilai : nilai,urutan : urutan,role : role,note : note,id_jenis_pengujian : id_jenis_pengujian, _token: "{{ csrf_token() }}"},
		url : url,
		type : "POST",
		success:function(response){
			$('#confirm_rej').modal('hide');
				$("#success-alert").alert('close');
				location.reload();
				$("#yes_rej").attr("disabled", false);
			//});
		},
		error:function(XMLHttpRequest){
			console.log(XMLHttpRequest);
		}
	});
});
</script>
@endsection
