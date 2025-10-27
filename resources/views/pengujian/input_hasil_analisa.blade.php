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
                  <span aria-hidden="true">X</span></button>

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
                  <span aria-hidden="true">X</span></button>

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
<div class="modal fade" role="dialog" id="modalres3">
          <div class="modal-dialog" style="width:600px">
            <div class="modal-content">
              <div class="modal-header">
			  <h4 class="modal-title"><strong>Edit Keterangan</strong></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">X</span></button>

              </div>

              <div class="modal-body">
            	<form role="form" id="form_usere">
				{{ csrf_field() }}
                <!-- text input -->
			           <input type="hidden" class="form-control" id="id_tr2" name="id_tr2" value="">	     
					   <span class="label label-danger pull-right al_prs_error"></span>
                        <div class="row align-items-center" style="margin-top: 20px;">
                            <div class="col-4">
                                <label>Keterangan</label><span class="label label-danger pull-right kl_titik_error"></span>
                            </div>
                            <div class="col-8">
                                <input type="text" id="catatan_analis2" name="catatan_analis2" class="form-control">								
								<span class="input-group-btn">
									<button type="button" class="btn btn-default" data-toggle="modal" data-target="#simbol" data-id="catatan_analis2">Simbol</button>
								</span>
                            </div>
                        </div>						
						
						<span class="label label-danger pull-right al_prs_error"></span>
			  </div>  
				<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-success yes_param3">Simpan</button>
			</div>
			
			</form>
             
            </div>
          </div>

</div>
<div class="modal fade" role="dialog" id="modalhasiluji">
          <div class="modal-dialog" style="width:370px">
            <div class="modal-content">
              <div class="modal-header">
			  <h4 class="modal-title"><strong>Input Hasil Uji</strong></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">X</span></button>

              </div>

              <div class="modal-body">
                <label>Tipe Pengujian</label>
			   <select name="tipe" id="tipe" class="form-control">

				<option id="2" value="2" selected>Laboratorium</option>
				</select>
				<input type="hidden" class="form-control" id="id_prm" name="id_prm" value="">
                <div id="hs" name="hs" >
				 <label>Hasil Pengujian</label>
				 <div class="input-group">
				 	<!-- <input type="text" class="form-control" id="hasiluji" name="hasiluji"> -->
					<textarea class="form-control" id="hasiluji" name="hasiluji" rows="3" autocomplete="on"></textarea>
					<span class="input-group-btn">
						<button type="button" class="btn btn-default" data-toggle="modal" data-target="#simbol" data-id="hasiluji">Simbol</button>
					</span>
				</div>
				 <label>Persyaratan/Baku Mutu</label>
				 <div class="input-group">
				 	<!-- <input type="text" class="form-control" id="standart" name="standart"> -->
					<textarea class="form-control" id="standart" name="standart" rows="3" autocomplete="on"></textarea>
					<span class="input-group-btn">
						<button type="button" class="btn btn-default" data-toggle="modal" data-target="#simbol" data-id="standart">Simbol</button>
					</span>
				</div>
                 <label>Metode Uji</label>
				 <input type="text" class="form-control" id="metode_uji" name="metode_uji" autocomplete="on">

				 <label style="display: none;">Baku Mutu</label>
				 <input type="hidden" class="form-control" id="bakumutu" name="bakumutu">

				 <label>Satuan</label>
				 <div class="input-group">
				 	<input type="text" class="form-control" id="satuan" name="satuan" autocomplete="on">
					<span class="input-group-btn">
						<button type="button" class="btn btn-default" data-toggle="modal" data-target="#simbol" data-id="satuan">Simbol</button>
					</span>
				</div>
				 
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-warning tbh_uji" id="tbh_uji">Update</button>
              </div>
            </div>
          </div>

</div>

<!-- Modal -->
<div class="modal fade" id="simbol" tabindex="-1" role="dialog" aria-labelledby="simbolLabel" aria-hidden="true">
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

<div class="modal fade" role="dialog" id="confirm_appr">
          <div class="modal-dialog" style="width:370px">
            <div class="modal-content">
              <div class="modal-header">
			   <h4 class="modal-title"><strong>Konfirmasi</strong></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">X</span></button>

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
									if($prev_approver_penyelia->id == $n->id){
										echo '<input type="checkbox" name="approver[]" value="'.$val.'"'.'id="appr'.$n->id_approval.'" '.$hidden.'><b><label>'.$n->name.'</label></b><br>';
									}else{
										echo '<input type="checkbox" name="approver[]" value="'.$val.'"'.'id="appr'.$n->id_approval.'" '.$hidden.'><label>'.$n->name.'</label><br>';
									}
								}
							}elseif ($next_approver->count() == 1) {
								foreach($next_approver as $key => $n){
									$val = ''.
									$val = $n->id.'Þ'.$n->id_jns_uji.'Þ'.$n->urutan.'Þ'.$n->role_id.'Þ'.$n->id_satker;
									// echo '<input type="checkbox" name="approver[]" value="'.$val.'"'.'id="appr'.$n->id_approval.'" checked disabled><label>' .$n->name.'</label><br>';
									if($prev_approver_penyelia->id == $n->id){
										echo '<input type="checkbox" name="approver[]" value="'.$val.'"'.'id="appr'.$n->id_approval.'" checked disabled><b><label>' .$n->name.'</label></b><br>';
									}else{
										echo '<input type="checkbox" name="approver[]" value="'.$val.'"'.'id="appr'.$n->id_approval.'" checked disabled><label>' .$n->name.'</label><br>';
									}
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
$user_id =  Auth::user()->id;
$id_pengajuan 			= !empty($pengajuan->id_pengajuan) ? (int)$pengajuan->id_pengajuan : 0;
$nama_kontak_pengusul 	= !empty($pengajuan->nama_kontak_pengusul) ? $pengajuan->nama_kontak_pengusul : '-';
$alamat_kontak_pengusul = !empty($pengajuan->alamat_kontak_pengusul) ? $pengajuan->alamat_kontak_pengusul : '-';
$hp_pengusul 			= !empty($pengajuan->hp_pengusul) ? $pengajuan->hp_pengusul : '-';
$email_pengusul 		= !empty($pengajuan->email_pengusul) ? $pengajuan->email_pengusul : '-';
$company_pengusul 		= !empty($pengajuan->company_pengusul) ? $pengajuan->company_pengusul : '-';
$alamat_company_pengusul 	= !empty($pengajuan->alamat_company_pengusul) ? $pengajuan->alamat_company_pengusul : '-';
$phone_company_pengusul 	= !empty($pengajuan->phone_company_pengusul) ? $pengajuan->phone_company_pengusul : '-';
$tgl_pengujian 			= !empty($pengajuan->created_at) ? date('d-m-Y', strtotime($pengajuan->created_at)) : '-';
$spm 	= !empty($pengajuan->spm) ? $pengajuan->spm : '-';
$no_berita_acara = !empty($pengajuan->no_berita_acara) ? $pengajuan->no_berita_acara : '';
$nomor = substr($pengajuan->no_berita_acara,2, 18);  // returns "cde"                        
$digit = substr($pengajuan->no_berita_acara,17, 3); 
$digit2 = date("d",strtotime($pengajuan->created_at));	   
$nomor2 = "IN".$nomor.''.$digit2;
$digit3 = substr($nomor2,20, 2);
$nomor3 = substr($nomor2,0, -5);					   
$digit4 = (int)$digit3 + (int)$digit;

$tgl_order = date("Y-m-d",strtotime($pengajuan->created_at));	 
$bln = date("m",strtotime($pengajuan->created_at));  
$tgl = date("d",strtotime($pengajuan->created_at));  
$increment = substr($pengajuan->no_berita_acara,14);		   
$nomor_internal = "IN".$nomor.$tgl_order.$increment;
		$nomor4 = $nomor3.''.$digit4;

		$kode_ba = DB::table('tbl_uji_kalibrasi')
		->selectRaw("id_pengajuan, DATE_FORMAT(created_at, '%Y-%m-%d') as created")
		->whereRaw("DATE_FORMAT(created_at, '%Y-%m-%d') = '$tgl_order'")                        
		->groupBy('id_pengajuan',DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d')"))
		->orderBy("id_pengajuan", "asc")
		->get();
		
$ids = array_column(json_decode(json_encode($kode_ba)), 'id_pengajuan');
$index = array_search($pengajuan->id_pengajuan, $ids);

$kode_ba_parse = $index + 1;
$pjg = strlen($kode_ba_parse);

if ($pjg == 1) {
$inc = "000" . $kode_ba_parse;
} else if ($pjg == 2) {
$inc = "00" . $kode_ba_parse;
} else if ($pjg == 3) {
$inc = "0" . $kode_ba_parse;
} else {
$inc = $kode_ba_parse;
}

$tanpa_increment_ba = substr($pengajuan->no_berita_acara,0,14);		   
$tanpa_huruf_depan = substr($tanpa_increment_ba,2);		   

if($pengajuan->no_berita_acara != null || $pengajuan->no_berita_acara != "") {
$nomor_final_internal = "IN".$tanpa_huruf_depan.$bln.$tgl.$inc;						
}else{
$nomor_final_internal = '';
}		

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
$role_urutan 	= DB::table('tbl_approval')->select('urutan')->where('id_jns_uji', $id_jenis_pengujian)->where('role_id', Session::get('_ROLEID'))->where('id_satker', $id_satker)->whereNull('deleted_at')->first();

if($next_urutan == $role_urutan->urutan){
	$next_urutan = $next_urutan;
	$urutan_tolak = $next_urutan;
}elseif ($next_urutan == 11) {
	$next_urutan = 10;
	$urutan_tolak = 11;
}else{}

$inbox		= DB::table('tbl_inbox')->where('id_pengajuan', $id_pengajuan)->where('role', Session::get('_ROLEID'))->where('approval_by', Session::get('_ID'))->where('urutan', $next_urutan)->latest()->first();

$next = DB::table('tbl_approval')->select(DB::raw('min(urutan) as urutan'))->where([['deleted_at', null],['id_jns_uji',$id_jenis_pengujian],['urutan','>', $next_urutan]])->where('id_satker', $id_satker)->orderBy('urutan', 'ASC')->first();
$jml_next = !empty($next->urutan)? $next->urutan : 0;
//Pengajuan   	Approval By   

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
$jml_st		= DB::table('tbl_uji_parameter')->select(DB::raw('count(id) as count'))
->where('id_pengajuan', $id_pengajuan)
->where('id_analis', Auth::user()->id)
->where('st',0)
->get();
$jml_st = $jml_st[0]->count;
$jml_st2 = DB::table('tbl_uji_parameter')->select(DB::raw('count(id) as count'))
->where('id_pengajuan', $id_pengajuan)
->where('id_analis', Auth::user()->id)
->where('st',3)
->get();
$jml_st2 = $jml_st2[0]->count;
$jml_input_analis = DB::table('tbl_jadwalkomite')->select(DB::raw('count(id_tr) as count'))
->where('id_pengajuan', $id_pengajuan)
->where('user_id', Auth::user()->id)
->where('st',0)
->get();
$jml_input_analis = $jml_input_analis[0]->count;

$jml_input_analis_tolak = DB::table('tbl_jadwalkomite')->select(DB::raw('count(id_tr) as count'))
->where('id_pengajuan', $id_pengajuan)
->where('user_id', Auth::user()->id)
->where('st',3)
->get();
$jml_input_analis_tolak = $jml_input_analis_tolak[0]->count;
// if($status <> 4)
// {
// $jmlinbox		= DB::table('tbl_inbox')->where('id_pengajuan',$id_pengajuan)->where('status', 1);
// $cekurutan		= DB::table('tbl_inbox')->where('id_pengajuan',$id_pengajuan)->where('status', 1)->first();
// if($cekurutan->urutan <> $next_urutan)
// {
// DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update(array('next_urutan'=>$cekurutan->urutan));
// }
// }

$tbl_jadwalkomite = DB::table('tbl_jadwalkomite')->where('id_pengajuan', $id_pengajuan)->get();

?>        
<div class="row">
          <div class="col-lg-8">
            <div class="card">
              <div class="card-body">
             <table class="table table-responsive table-putih-parent">

			

			<tr style="vertical-align:middle;">
			<td width="22%" align="right" class="form-control-label"><label>No order Internal</label> </td>
			<td width="2%" class="form-control-label"><label> :</label></td>
			<td class="form-control-label">
			<label style="color:#3A3838; font-weight:500;"><?php echo $nomor_final_internal;?></label>
			</td>					   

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
			<tr style="vertical-align:middle;display:none">
			<td width="15%" align="right" class="form-control-label"><label>Jenis Layanan</label> </td>
			<td width="2%" class="form-control-label"><label> :</label></td>
			<td class="form-control-label">
			<label style="color:#3A3838; font-weight:500;">
				<?php $info = '';
					foreach($parameter_uji as $p)
					{
						// $param = explode('->',$p->kriteria_uji);
						if($pengajuan->tarif_baru == 'tidak'){
							$param = explode('->', $p->kriteria_uji);
						}else{

							$param = explode('|', $p->kriteria_uji);
						}
						if($param2[3] == ''){
						$param = $param[2];
						}else{
						$param = $param[3];
						}
						$info = $info.', '.$param;
					}
					echo substr($info, 2);
					?>
			</label>
			</td>
            </tr>

            <tr style="vertical-align:middle;display:none">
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

            <tr style="vertical-align:middle;">
                <td width="15%" align="right" class="form-control-label"><label>SPM</label> </td>
                <td width="2%" class="form-control-label"><label> :</label></td>
                <td class="form-control-label">
                    <label style="color:#3A3838; font-weight:500;"><?php echo $spm;?> Hari Kerja</label>
                </td>
            </tr>

			</table>
              </div>
            </div>

            <div class="card card-primary card-outline">
              <div class="card-body">
                <h5 class="card-title">INPUT HASIL ANALISA</h5>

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
										<th style="text-align:left; width:15%">Kode Sample</th>
										<th style="text-align:left; width:20%">Parameter Uji</th>
										<th style="text-align:left; width:20%">Catatan CS</th>
										<th style="text-align:left; width:10%">Acuan</th>
										<th style="text-align:left; min-width:130px">Keterangan</th>
										<th style="text-align:left; min-width:130px">Hasil Uji</th>
									    <th style="text-align:left; width:10%">Persyaratan/Baku Mutu</th>
										<th style="text-align:left; width:10%">Status</th>
										<th style="text-align:left; width:10%">Catatan Tolak</th>
										<th style="text-align:left; width:15%">Lampiran Laporan</th>
										<th style="text-align:left; width:10%">Hasil Terkait</th>

									</tr>

									@foreach($selected_param as $s)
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
											$acuan =  !empty($stu->acuan) ? $stu->acuan : "";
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

											
											$info = $s->id_tr.'Þ'.$s->hasil_analisa.'Þ'.$s->standart.'Þ'.$s->bakumutu.'Þ'. $s->satuan.'Þ'.$s->metode_uji;
											$info2 = $s->id_tr.'Þ'.$s->catatan_analis;
											// $param2 = explode('->', $s->kriteria_uji);
											if($pengajuan->tarif_baru == 'tidak'){
												$param2 = explode('->', $s->kriteria_uji);
											}else{
			
												$param2 = explode('|', $s->kriteria_uji);
											}
											//$jml = count($param2);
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

											$info_lampiran = $s->id_tr .'Þ'. $kodesamp;
										?>
										<tr>								
											<td width="10%" class="form-control-label"><div style="word-wrap: break-word; width: 200px;"><b>{{$kodesamp}}<br>{{$ketsamp}} </b></div></td>
											<td width="10%" class="form-control-label"><label>{{$param}} </label></td>
											<td width="10%" class="form-control-label"><label>{{$s->catatan_cs}} </label></td>
											<td width="10%" class="form-control-label"><label>{{$acuan}} </label></td>
											<td width="10%" class="form-control-label"><label>{!! $catatan_analis !!} <button type="button" id='{{$info2}}' class="btn btn-success pull-left edit_param3"><i class="fa fa-edit"> Update</i></button></label></td>
											<td width="15%" class="form-control-label">
												@if(!empty($role_urutan))
													@if ($next_urutan == $role_urutan->urutan && $inbox->status < 3)

														@if ($s->st == 0 || $s->st == 3 || $s->st == 1)
															<input type="text" id="hasil{{$s->id_tr}}" name="hasil{{$s->id_tr}}" class="form-control" value="{{$s->hasil_analisa}}">
														@else
															<label>{{$s->hasil_analisa}}</label>
														@endif

													@else
														<label>{{$s->hasil_analisa}} </label>

													@endif
												@endif
											</td>
											
											<td width="20%" class="form-control-label"><label>{{$s->standart}} </label></td>

											<td width="20%" class="form-control-label">
												@if(!empty($role_urutan))
													@if ($next_urutan == $role_urutan->urutan && $inbox->status < 3)

														@if($oto->isihasiluji == 1 && $s->st != 2)
															<button type="button" id="{{$info}}" class="btn btn-success pull-left inputhasil"><i class="fa fa-file-text"></i> Input Hasil Uji </button>
														@else
															<label>{{$status}}</label>

														@endif
													@elseif ($next_urutan == 11 && $inbox->status < 3)
														@if($oto->isihasiluji == 1 && $s->st != 2)
															<button type="button" id="{{$info}}" class="btn btn-success pull-left inputhasil"><i class="fa fa-file-text"></i> Input Hasil Uji </button>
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
											<td width="10%" class="form-control-label"><label>{{$s->catatan_reject}} </label></td>
											<td width="15%" class="form-control-label">
														
												@if($oto->isihasiluji == 1)
													<p><button type="button" id="{{$s->id_tr}}" class="btn btn-primary pull-left viewlamp"><i class="fa fa-search fa-lg" aria-hidden="true"></i></i></button></p>
													<p><button type="button" id="{{$info_lampiran}}" class="btn btn-success pull-left inputlamp"><i class="fa fa-upload fa-lg"></i></button></p>
													<?php
														// $download = '';
														// $file = URL('UJI/'.$s->kl_lampiran.'');
														// if($file == "-"){
														// 	// echo $link = '<a href="#" target="_blank" >			
															
														// 	// <button type="button" class="btn btn-danger pull-left"><i class="fa fa-download fa-lg" aria-hidden="true"></i></i></button>										
														// 	// </a>' ;	
														// }else
														// {
														// // echo $link = '<a href="'.$file.'" target="_blank" >									
														// // <button type="button" class="btn btn-success pull-left"><i class="fa fa-download fa-lg" aria-hidden="true"></i></i></button>
														// //  </a>' ;		
														// }	
													
													?>

												@else
													<?php
													$download = '';
													$file = URL('UJI/'.$s->kl_lampiran.'');
													echo $link = '<p>
													<button type="button" id="'.$s->id_tr.'" class="btn btn-primary pull-left viewlamp"><i class="fa fa-search fa-lg" aria-hidden="true"></i></i></button></p>';								      
													?>

												@endif					

											</td>
											<td> <button type="button" id="{{$s->id_sample}}" class="btn btn-danger pull-left viewsample"><i class="fa fa-search fa-lg" aria-hidden="true"></i></i></button></td>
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
     //   echo $next_urutan;
     //   echo $role_urutan->urutan;
      //  echo $inbox->status;
				?>
				@if(!empty($role_urutan))
					@if ($next_urutan == $role_urutan->urutan && $inbox->status < 3 && $urutan_tolak == $role_urutan->urutan)
						<div  style="height:30px; float:right;">
							<button type="button" class="btn btn-danger btn_rej"><i class="glyphicon glyphicon-remove fa fa-times"></i> Reject</button>	
							@if($jml_st == 0 && $jml_st2 == 0 && $jml_input_analis == 0 && $jml_input_analis_tolak == 0)
								@if($inbox)
								<button type="button" class="btn btn-success btn_appr"><i class="fa fa-check"></i> Approve</button>									
								@endif
							@endif								
						</div>
					@elseif ($next_urutan == $role_urutan->urutan && $inbox->status < 3 && $urutan_tolak == 11)
						<div  style="height:30px; float:right;">
							@if($jml_st == 0 && $jml_st2 == 0 && $jml_input_analis == 0 && $jml_input_analis_tolak == 0)
								@if($inbox)
								<button type="button" class="btn btn-success btn_appr"><i class="fa fa-check"></i> Approve</button>									
								@endif
							@endif								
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
		</tr><tr>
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
</div>
</div>
</div>
</div>

<div class="modal modal-xl" id="modal_vlamp">
   <div class="modal-dialog" style="width:1250px;">
      <div class="modal-content">
	     <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">X</span></button>               
          </div>
         <div class="modal-body">
		        <div class="row">
                <div class="col-md-12">
	            <input type="hidden" name="id_pengajuan" value ="{{@$id_pengajuan}}" class="form-control">
				<input type="hidden" class="form-control" id="id_prm4" name="id_prm4" value="">
		
	               <div class="form-group" id="showtable">				  
				</div>
                </div>	
		     </div>            
            </div>

        </div>
     </div>
</div>

<div class="modal fade" role="dialog" id="modal_vlamp_lampiran">
    <div class="modal-dialog" >
		<div class="modal-content" style="width:150%">
			<div class="modal-header">
				<h4 class="modal-title"><strong>File Lampiran</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
				<span aria-hidden="true">×</span>
				</button>               
			</div>

		   	<div class="modal-body">
		        <div class="row">
                	<div class="col-md-12">
						<input type="hidden" name="id_pengajuan" value ="{{@$id_pengajuan}}" class="form-control">
						<input type="hidden" class="form-control" id="id_prm4_lampiran" name="id_prm4_lampiran" value="">
						<table id="example88" class="table table-bordered table-striped">
							<thead>
								<tr>
									<th style="text-align:center; width:4%">No.</th>
									<th style="text-align:center; width:40%">Parameter</th>
									<th style="text-align:center; width:40%">Nama File</th>
									<th style="text-align:center; width:30%">Action </th>                       
								</tr>
							</thead>
							<tbody id="lampiran_lampiran">	
							</tbody>
	
       					</table>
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

<div class="modal fade" role="dialog" id="modal_lamp" >
          <div class="modal-dialog" >
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>               
              </div>

		   <div class="modal-body">
		         <div class="row">
                	<div class="col-md-12">
					  <form method="post" id="upload_form2" enctype="multipart/form-data">					  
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
						   <input type="hidden" class="form-control" id="id_prm2" name="id_prm2" value="">
						   <input type="hidden" class="form-control" id="kode_sample" name="kode_sample" value="">
						  <label>Lampiran : (Max : 20 mb) *jpg, *png, *jpeg</label>
						  <input type="file" name="gambar" id="gambar" class="form-control" accept=".jpeg, .png, .jpg">
						  
						</div>

						<div class="form-group">
						  <button class="btn btn-success upload-image" id="upload2" name="upload2" type="submit">Upload</button>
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

<script>
$(document).ready(function () {
//console.log('demo');
});

$('.inputhasil').click(function(){
	var val = $(this).get(0).id;
	var dt = val.split('Þ');
	//alert(val);
	$('#id_prm').val(dt[0]);
	$('#hasiluji').val(dt[1]);
	$('#standart').val(dt[2]);
	$('#bakumutu').val(dt[3]);
	$('#satuan').val(dt[4]);
	$('#metode_uji').val(dt[5]);	 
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
 var standart	= $('#standart').val();
 var metode_uji	= $('#metode_uji').val();
 if(hs == '' || satuan == '' || metode_uji == '' || standart == '')
 {
 alert('isian harus lengkap');
 return false; 
 } 

	var url 	= "{{ URL('pengajuan/HASIL3') }}";
	$("#tbh_uji").attr("disabled", true);
	$.ajax({
		data : {id_prm : id_prm,metode_uji: metode_uji, hs: hs,tipe: tipe,bakumutu:bakumutu,satuan:satuan,standart:standart, _token: "{{ csrf_token() }}"},
		url : url,
		type:'POST',
		url : url,
		error:function(XMLHttpRequest){console.log(XMLHttpRequest)},
		success:function(response){
			location.reload();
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
			window.location = lk;
			//location.reload(lk);
		},
		success:function(response){
			//if(response != 'taken'){
			location.reload(lk);
			//window.location = lk;

			//}
		}
	});
//});
});
$('.edit_param3').click(function() {
		var val = $(this).get(0).id;
		var dt = val.split('Þ');
		$('#id_tr2').val(dt[0]);
		$('#catatan_analis2').val(dt[1]);
		$('#parameter_uji2').val(dt[2]);
		$('#modalres3').modal('show');	
        $('.yes_param3').click(function(){		   
		var dt = $('#form_usere').serialize();
		var id_tr2	 = $('#id_tr2').val();
		var catatan_analis2 = $('#catatan_analis2').val();		
		var url = "{{ URL('pengajuan/HASIL_keterangan')}}";		
		$.ajax({
				data : {id_prm : id_tr2,catatan_analis: catatan_analis2, _token : "{{ csrf_token() }}"},	
				url: url,
				type: 'POST',
				url: url,
				error: function(XMLHttpRequest) {
					console.log(XMLHttpRequest)
				},
				success: function(response) {					
					location.reload();
		
				}
			})
		});
      		
		});
$('.viewsample').click(function(){
	var val = $(this).get(0).id;
	//alert(val);
	var id = <?php echo $id_pengajuan;?>;
	$('#id_prm4').val(val);
	$('#modal_vlamp').modal({
		backdrop: 'static',
		keyboard: false
	});
	$("#showtable").empty();
	var url = "{{url('/getLayanan2')}}"+"/"+val+"/"+id;
	$.get(url, {}, function(data, status) {
		//set content
		$("#showtable").html(data);
		//console.log(data);
	});
	$("#modal_vlamp").modal('show');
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

$('.viewlamp').click(function(){
	var id = $(this).get(0).id;
	//alert(val);
	$.ajax({
		data : {id : id, _token : "{{ csrf_token() }}"},
		url : "{{ URL('analis/getLamp') }}",
		type : "POST",
		success : function(response){
			$('#lampiran_lampiran').html(response);
		},
		error : function(XMLHttpRequest){
			console.log(XMLHttpRequest);
		}
	});
	$('#id_prm4_lampiran').val(id);
	$('#modal_vlamp_lampiran').modal({
		backdrop: 'static',
		keyboard: false
	});
	$("#modal_vlamp_lampiran").modal('show');
});

$('.inputlamp').click(function(){
	var val = $(this).get(0).id;
	var dt = val.split('Þ');	
	$('#id_prm2').val(dt[0]);
	$('#kode_sample').val(dt[1]);
	$('#modal_lamp').modal({
		backdrop: 'static',
		keyboard: false
	});
	$("#modal_lamp").modal('show');
});

$('#upload_form2').on('submit', function(event){
	event.preventDefault();
	// $('#id_prm').val(val);
	var id_pengajuan = "{{$id_pengajuan}}";
	var lk = "{{ URL('DataPengajuan/view') }}/"+ id_pengajuan;
	var file = $('#gambar').val();
	var id_tr = $('#id_prm2').val();	  
	//var dt = $("#upload_form").serialize();
	//alert(id_tr);
	$('.upload-image').text("Proses....");
	$('.upload-image').prop('disabled', true);
	
	var formData = new FormData();
	formData.append('id_pengajuan',id_pengajuan);
	formData.append('id_tr',id_tr);	  
	formData.append('gambar', document.querySelector('#gambar').files[0]);
	$.ajax({
		url:"{{route('Upload.store33')}}",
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

</script>
@endsection
