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
                  <span aria-hidden="true">×</span></button>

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
				<input type="hidden" class="form-control" id="id_pengajuan" name="id_pengajuan" value="">
				<input type="hidden" class="form-control" id="id_param" name="id_param" value="">
				<input type="hidden" class="form-control" id="id_user" name="id_user" value="">
				<!-- <input type="hidden" class="form-control" id="catatan" name="catatan" value=""> -->
                <div id="hs" name="hs" >
				 <label>Hasil Pengujian</label>
				 <div class="input-group">
				 	<input type="text" class="form-control" id="hasiluji" name="hasiluji">
					<span class="input-group-btn">
						<button type="button" class="btn btn-default" data-toggle="modal" data-target="#simbol" data-id="hasiluji">Simbol</button>
					</span>
				</div>
				 <label>Persyaratan/Baku Mutu</label>
				 <div class="input-group">
				 	<input type="text" class="form-control" id="standart" name="standart">
					<span class="input-group-btn">
						<button type="button" class="btn btn-default" data-toggle="modal" data-target="#simbol" data-id="standart">Simbol</button>
					</span>
				</div>
                 <label>Metode Uji</label>
				 <input type="text" class="form-control" id="metode_uji" name="metode_uji" autocomplete="on">

				 <label style="display: none;">Baku Mutu</label>
				 <input type="hidden" class="form-control" id="bakumutu" name="bakumutu">

				 <label>Satuan</label>
				 <input type="text" class="form-control" id="satuan" name="satuan" autocomplete="on">
				 
				 <label>Keterangan</label>
				 <input type="text" class="form-control" id="catatan_analis" name="catatan_analis" autocomplete="on">
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-warning tbh_uji" id="tbh_uji">Save</button>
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

			<input type="button" onclick="simbol(this.value)" value="+">
			<input type="button" onclick="simbol(this.value)" value="-">
			<input type="button" onclick="simbol(this.value)" value="×">
			<input type="button" onclick="simbol(this.value)" value="÷">
			<!-- <input type="button" onclick="simbol(this.value)" value="√"> -->
			
			<input type="button" onclick="simbol(this.value)" value="=">
			<!-- <input type="button" onclick="simbol(this.value)" value="≠"> -->
			<input type="button" onclick="simbol(this.value)" value="~">
			<!-- <input type="button" onclick="simbol(this.value)" value="≈"> -->
			<input type="button" onclick="simbol(this.value)" value=":=">
			<!-- <input type="button" onclick="simbol(this.value)" value="≡">
			<input type="button" onclick="simbol(this.value)" value=":⇔">
			<input type="button" onclick="simbol(this.value)" value="⇔">
			<input type="button" onclick="simbol(this.value)" value="↔"> -->
			
			<input type="button" onclick="simbol(this.value)" value="<">
			<input type="button" onclick="simbol(this.value)" value=">">
			<!-- <input type="button" onclick="simbol(this.value)" value="≤">
			<input type="button" onclick="simbol(this.value)" value="≥">
			<input type="button" onclick="simbol(this.value)" value="⇒">
			<input type="button" onclick="simbol(this.value)" value="→">
			<input type="button" onclick="simbol(this.value)" value="⊃"> -->
			<input type="button" onclick="simbol(this.value)" value="¬">
			<input type="button" onclick="simbol(this.value)" value="˜">
			<!-- <input type="button" onclick="simbol(this.value)" value="∧">
			<input type="button" onclick="simbol(this.value)" value="∨"> -->
			
			<input type="button" onclick="simbol(this.value)" value="|">
			<input type="button" onclick="simbol(this.value)" value="o">
			<!-- <input type="button" onclick="simbol(this.value)" value="∞">
			<input type="button" onclick="simbol(this.value)" value="⊕">
			<input type="button" onclick="simbol(this.value)" value="⊻">
			<input type="button" onclick="simbol(this.value)" value="∅">

			<input type="button" onclick="simbol(this.value)" value="∈">
			<input type="button" onclick="simbol(this.value)" value="∉">
			<input type="button" onclick="simbol(this.value)" value="⊆">
			<input type="button" onclick="simbol(this.value)" value="⊂">
			<input type="button" onclick="simbol(this.value)" value="⊇">
			<input type="button" onclick="simbol(this.value)" value="⊃">

			<input type="button" onclick="simbol(this.value)" value="∪">
			<input type="button" onclick="simbol(this.value)" value="∩"> -->
			<input type="button" onclick="simbol(this.value)" value="\">
			<input type="button" onclick="simbol(this.value)" value="/">
			<input type="button" onclick="simbol(this.value)" value="?">
			<input type="button" onclick="simbol(this.value)" value="!">

			<input type="button" onclick="simbol(this.value)" value="@">
			<input type="button" onclick="simbol(this.value)" value="#">
			<input type="button" onclick="simbol(this.value)" value="$">
			<input type="button" onclick="simbol(this.value)" value="%">
			<input type="button" onclick="simbol(this.value)" value="*">
			<input type="button" onclick="simbol(this.value)" value="(">
			<input type="button" onclick="simbol(this.value)" value=")">
			<input type="button" onclick="simbol(this.value)" value="_">

			<input type="button" onclick="simbol(this.value)" value="{">
			<input type="button" onclick="simbol(this.value)" value="}">
			<input type="button" onclick="simbol(this.value)" value="[">
			<input type="button" onclick="simbol(this.value)" value="]">
			<input type="button" onclick="simbol(this.value)" value=";">
			<input type="button" onclick="simbol(this.value)" value=":">
			<!-- <input type="button" onclick="simbol(this.value)" value="'">
			<input type="button" onclick="simbol(this.value)" value='"'> -->
			<input type="button" onclick="simbol(this.value)" value=".">
			<input type="button" onclick="simbol(this.value)" value=",">

			<!-- <input type="button" onclick="simbol(this.value)" value="∀">
			<input type="button" onclick="simbol(this.value)" value="∃">
			<input type="button" onclick="simbol(this.value)" value="∃!"> -->
			<input type="button" onclick="simbol(this.value)" value="N">
			<!-- <input type="button" onclick="simbol(this.value)" value="ℕ"> -->
			<input type="button" onclick="simbol(this.value)" value="Z">
			<!-- <input type="button" onclick="simbol(this.value)" value="ℤ"> -->
			<input type="button" onclick="simbol(this.value)" value="Q">
			<!-- <input type="button" onclick="simbol(this.value)" value="ℚ"> -->
			<input type="button" onclick="simbol(this.value)" value="R">
			<!-- <input type="button" onclick="simbol(this.value)" value="ℝ"> -->
			<input type="button" onclick="simbol(this.value)" value="C">
			<!-- <input type="button" onclick="simbol(this.value)" value="ℂ">

			<input type="button" onclick="simbol(this.value)" value="π">
			<input type="button" onclick="simbol(this.value)" value="∑">
			<input type="button" onclick="simbol(this.value)" value="∏">
			<input type="button" onclick="simbol(this.value)" value="∫">
			<input type="button" onclick="simbol(this.value)" value="∇">
			<input type="button" onclick="simbol(this.value)" value="∂">
			<input type="button" onclick="simbol(this.value)" value="⊥"> -->
			<input type="button" onclick="simbol(this.value)" value="|=">
			<input type="button" onclick="simbol(this.value)" value="|-">
			<!-- <input type="button" onclick="simbol(this.value)" value="◅"> -->

			<input type="button" onclick="simbol(this.value)" value="²">
			<input type="button" onclick="simbol(this.value)" value="³">
			<input type="button" onclick="simbol(this.value)" value="ª">
			<input type="button" onclick="simbol(this.value)" value="°">
			<input type="button" onclick="simbol(this.value)" value="¼">
			<input type="button" onclick="simbol(this.value)" value="½">
			<input type="button" onclick="simbol(this.value)" value="¾">
			
			<input type="button" onclick="simbol(this.value)" value="^">
			<input type="button" onclick="simbol(this.value)" value="™">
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
									$val = $n->id_user.'Þ'.$n->id_jns_uji.'Þ'.$n->urutan.'Þ'.$n->role_id.'Þ'.$n->id_satker;
									echo '<input type="checkbox" name="approver[]" value="'.$val.'"'.'id="appr'.$n->id_approval.'" '.$hidden.'><label>'.$n->name.'</label><br>';
								}
							}elseif ($next_approver->count() == 1) {
								foreach($next_approver as $key => $n){
									$val = ''.
									$val = $n->id_user.'Þ'.$n->id_jns_uji.'Þ'.$n->urutan.'Þ'.$n->role_id.'Þ'.$n->id_satker;
									// echo '<input type="checkbox" name="approver[]" value="'.$val.'"'.'id="appr'.$n->id_approval.'" checked disabled><label>' .$n->name.'</label><br>';
									echo '<input type="checkbox" name="approver[]" value="'.$val.'"'.'id="appr'.$n->id_approval.'" ><label>' .$n->name.'</label><br>';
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
$no_berita_acara = !empty($pengajuan->no_berita_acara) ? $pengajuan->no_berita_acara : '';
$nomor = substr($pengajuan->no_berita_acara,2, 18);  // returns "cde"                        
$digit = substr($pengajuan->no_berita_acara,17, 3); 
$digit2 = date("d",strtotime($pengajuan->created_at));	   
$nomor2 = "IN".$nomor.''.$digit2;
$digit3 = substr($nomor2,20, 2);
$nomor3 = substr($nomor2,0, -5);					   
$digit4 = $digit3 + $digit;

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
if($status <> 4)
{
$jmlinbox		= DB::table('tbl_inbox')->where('id_pengajuan',$id_pengajuan)->where('status', 1);
$cekurutan		= DB::table('tbl_inbox')->where('id_pengajuan',$id_pengajuan)->where('status', 1)->first();
if($cekurutan->urutan <> $next_urutan)
{
DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update(array('next_urutan'=>$cekurutan->urutan));
}
}

$tbl_jadwalkomite = DB::table('tbl_jadwalkomite')->where('id_pengajuan', $id_pengajuan)->get();

?>        
<div class="row">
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
					echo $info;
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
			<td width="15%" align="right" class="form-control-label"><label>Keterangan Order</label> </td>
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
					<h5 class="card-title">INPUT HASIL ANALISA</h5>

					<p class="card-text">

							@if($selected_param->isNotEmpty())

								<!-- <form role="form" id="form_users" autocomplete="off"> -->
									
									<input type="hidden" name="id_pengajuan" id="id_pengajuan" value="{{$pengajuan->id_pengajuan}}">
									<div class="row">
										<div class="col-md-12">
											<div class="form-group">
												<div class="table-responsive">
													<table class="table table-bordered">
														<tr>
															<th style="text-align:left; width:20%">Kode Sample</th>
															<th style="text-align:left; width:10%">Parameter Uji</th>
															<th style="text-align:left; width:10%">Keterangan</th>
															<th style="text-align:left; width:15%">Hasil Uji</th>
															<th style="text-align:left; width:15%">Satuan</th>
															<th style="text-align:left; width:10%">Persyaratan/Baku Mutu</th>
															<th style="text-align:left; width:10%">Metode Uji</th>
															<th style="text-align:left; width:10%">Status</th>
															<!-- <th style="text-align:left; width:10%">Hasil Terkait</th> -->
	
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
															$catatan_analis =  !empty($s->catatan_analis) ? $s->catatan_analis : 0;
															$baku_mutu =  !empty($pra->baku_mutu) ? $pra->baku_mutu : 0;
															$metode_uji =  !empty($s->metode_uji) ? $s->metode_uji : 0;
	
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
	
																?>										
																<td class="form-control-label"><div><b>{{$kodesamp}}<br>{{$ketsamp}} </b></div></td>
																<!-- <td class="form-control-label"><div style="word-wrap: break-word; width: 90px;"><b>{{$kodesamp}}<br>{{$ketsamp}} </b></div></td> -->
																<td class="form-control-label"><label>{{$param}} </label></td>
																<td class="form-control-label"><label>{!! $catatan_analis !!} <!--<button type="button" id='{{$info2}}' class="btn btn-success pull-left edit_param3"><i class="fa fa-edit"> Update</i></button> --></label></td>
																<td class="form-control-label">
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
															
																<td class="form-control-label"><label>{{$s->satuan}} </label></td>
																<td class="form-control-label"><label>{{$s->standart}} </label></td>
																<td class="form-control-label"><label>{{$s->metode_uji}} </label></td>
																
																<td class="form-control-label">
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
																<!-- <td>  -->
																	@if($pengajuan->adendum == 2)
																		<!-- <button type="button" id="{{$info}}" class="btn btn-success pull-left inputhasil"><i class="fa fa-file-text"></i> Input Hasil Uji </button><button type="button" id="{{$s->id_sample}}" class="btn btn-danger pull-left viewsample"><i class="fa fa-search fa-lg" aria-hidden="true"></i></i></button> -->
																	@endif
																<!-- </td> -->
															</tr>
	
														@endforeach
													</table>
												</div>
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-md-8">
											@if($pengajuan->adendum == 2)
												<!-- <form role="form" action="{{url('pengajuan/HASILALLADENDUM')}}" method="post">
													@csrf
													<input type="hidden" name="id" id="id" value="{{$id_pengajuan}}">
													<button type="submit" class="btn btn-success" id="save">Proses Hasil ALL</button>
												</form> -->
											@endif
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
								<!-- </form> -->
							@endif
					</p>
					<h5 class="card-title">INPUT HASIL ADDENDUM</h5>

					<p class="card-text">

							@if($selected_param_adendum->isNotEmpty())

							
									
									<input type="hidden" name="id_pengajuan" id="id_pengajuan" value="{{$pengajuan->id_pengajuan}}">
									<div class="row">
										<div class="col-md-12">
											<div class="form-group">
												<div class="table-responsive">
													<table class="table table-bordered">
														<tr>
															<th style="text-align:left; width:10%">Kode Sample</th>
															<th style="text-align:left; width:10%">Parameter Uji</th>
															<th style="text-align:left; width:10%">Keterangan</th>
															<th style="text-align:left; width:15%">Hasil Uji</th>
															<th style="text-align:left; width:15%">Satuan</th>
															<th style="text-align:left; width:10%">Persyaratan/Baku Mutu</th>
															<th style="text-align:left; width:10%">Metode Uji</th>
															<th style="text-align:left; width:10%">Status</th>
															<th style="text-align:left; width:10%">Hasil Terkait</th>
	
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
															$stu = DB::table('tbl_uji_sample')->select('kode_sample','ket_sample','id_sample')
																	->where('id_sample',$idsampee)->first();
															$pra = DB::table('tbl_uji_parameter')
																	->where('id',$idparam)->first();
															$kodesamp =  !empty($stu->kode_sample) ? $stu->kode_sample : 0;
															$ketsamp =  !empty($stu->ket_sample) ? $stu->ket_sample : "";
															$catatan_analis =  !empty($s->catatan_analis) ? $s->catatan_analis : 0;
															$baku_mutu =  !empty($pra->baku_mutu) ? $pra->baku_mutu : 0;
															$metode_uji =  !empty($s->metode_uji) ? $s->metode_uji : 0;
	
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
																$info = $s->id_jadwal.'Þ'.$s->hasil_analisa.'Þ'.$s->standart.'Þ'.$s->bakumutu.'Þ'. $s->satuan.'Þ'.$s->metode_uji.'Þ'.$s->id_pengajuan.'Þ'.$s->id_param.'Þ'.$s->user_id.'Þ'.$catatan_analis;
																$info2 = $s->id_tr.'Þ'.$s->catatan_analis;
																// $param2 = explode('->', $s->kriteria_uji);
																if($pengajuan->tarif_baru == 'tidak'){
																	$param2 = explode('->', $s->kriteria_uji);
																}else{
							  
																	$param2 = explode('|', $s->kriteria_uji);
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
	
																?>										
																<td class="form-control-label"><div><b>{{$kodesamp}}<br>{{$ketsamp}} </b></div></td>
																<!-- <td class="form-control-label"><div style="word-wrap: break-word; width: 90px;"><b>{{$kodesamp}}<br>{{$ketsamp}} </b></div></td> -->
																<td class="form-control-label"><label>{{$param}} </label></td>
																<td class="form-control-label"><label>{!! $catatan_analis !!} <!--<button type="button" id='{{$info2}}' class="btn btn-success pull-left edit_param3"><i class="fa fa-edit"> Update</i></button> --></label></td>
																<td class="form-control-label">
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
															
																<td class="form-control-label"><label>{{$s->satuan}} </label></td>
																<td class="form-control-label"><label>{{$s->standart}} </label></td>
																<td class="form-control-label"><label>{{$s->metode_uji}} </label></td>
	
																<td class="form-control-label">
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
																<td> 
																	
																	@if($pengajuan->adendum == 2)
																		<button type="button" id="{{$info}}" class="btn btn-success pull-left inputhasil2"><i class="fa fa-file-text"></i> Ubah Hasil Uji </button>
																		<!-- <button type="button" id="{{$s->id_sample}}" class="btn btn-info pull-left viewsample"><i class="fa fa-search fa-lg" aria-hidden="true"></i></i></button> -->
																		<!-- <form action="{{url('adendum-lhu/delete/'.$s->id_tr)}}" method="POST">
																			@csrf
																			<button type="submit" class="btn btn-danger pull-left" onClick="return confirm('Are you sure?')"><i class="fa fa-trash"></i> </button>
																		</form> -->
																	@endif
																</td>
															</tr>
	
														@endforeach
													</table>
												</div>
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
							
							@endif
					</p>

					<br><br>
					<h5 class="card-title">SAMPLE</h5>
					<p class="card-text">

						<input type="hidden" name="id_pengajuan" id="id_pengajuan" value="{{$pengajuan->id_pengajuan}}">
						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<div class="table-responsive">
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
													<th style="text-align:center; width:20%">Aksi</th>
												</tr>
											</thead>
											<tbody>
												<?php
												$i = 1;
												if (!empty($sample)) {
													foreach ($sample as $h) {														
														if (!empty($sample_adendum)) {
															foreach ($sample_adendum as $h_adendum) {
																if($h->id_sample == $h_adendum->id_sample_adendum){																																	
																	$tgl = date("d-M-y H:i", strtotime($h->created_at));
																	$info = '';
																	$info = $h->id_sample.'Þ'.$h->nama_bahan.'Þ'.$h->ket_sample.'Þ'.$h->lokasi.'Þ'.$h->acuan.'Þ'.$h->ket_standart.'Þ'.$h->keterangan;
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
																	} ?>
																	<tr>
																		<td align="center" style="vertical-align: middle;"><?= $i++ ?></td>
																		<td style="vertical-align: middle;"><?= $h->kode_lhu ?></td>
																		<td style="vertical-align: middle;"><?= $h->nama_bahan ?></td>								
																		<td style="vertical-align: middle;"><?= $h->ket_sample ?><br><?= $lat.$lot ?> </td>
																		<td style="vertical-align: middle;"><?= $h->acuan ?></td>
																		
																		<td style="vertical-align: middle;"><?= $h->keterangan ?></td>
																		<td style="vertical-align: middle;"><?= $h->ket_standart ?></td>
																		<td>
																			@if($pengajuan->adendum == 2)
																			<form role="form" action="{{url('pengajuan/HASILALLADENDUM')}}" method="post">
																				@csrf
																				<input type="hidden" name="id" id="id" value="{{ $h->id_sample }}">
																				<button type="submit" class="btn btn-success" id="save">Proses Hasil</button>
																			</form>
																			@endif
																		</td>
																	</tr>
															
												<?php 
																}
															}
														}
													}
												}

												?>
											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-8">
								@if($pengajuan->adendum == 2)
									<!-- <form role="form" action="{{url('pengajuan/HASILSAMPLEALLADENDUM')}}" method="post">
										@csrf
										<input type="hidden" name="id" id="id" value="{{$id_pengajuan}}">
										<button type="submit" class="btn btn-success" id="save">Proses Hasil Sample</button>
									</form> -->
								@endif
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
					</p>

					<h5 class="card-title">SAMPLE ADDENDUM</h5>
					<p class="card-text">

						<input type="hidden" name="id_pengajuan" id="id_pengajuan" value="{{$pengajuan->id_pengajuan}}">
						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<div class="table-responsive">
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
															$lat = 'LAT : <p id="latlot-'.$h->id_sample_adendum.'">'.$h->latlot.'</p>';
														}else{
															$lat = '';
														}
														if($h->latlot2 != '-' && $h->latlot2 != null && $h->latlot2 != ''){
															$lot = 'LOT : <p id="latlot2-'.$h->id_sample_adendum.'">'.$h->latlot2. '</p>';
														}else{
															$lot = '';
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
														<td style="vertical-align: middle;">															
															@if($pengajuan->adendum == 2)
																<button type='button' id="<?php echo $info; ?>" class='btn btn-success pull-left inputres2'> <i class='fa fa fa-edit'></i></button>
																<!-- <form action="{{url('adendum-lhu/sample/delete/'.$h->id_sample_adendum)}}" method="POST">
																	@csrf
																	<button type="submit" class="btn btn-danger pull-left" onClick="return confirm('Are you sure?')"><i class="fa fa-trash"></i> </button>
																</form> -->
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
						</div>
							
					</p>
					
					@if($pengajuan->adendum == 2)
						<div class="box-footer" style="height:30px; float:right;">
							<button type="button" class="btn btn-danger btn_rej" style="margin-left:390px;"><i class="glyphicon glyphicon-remove"></i> Reject</button>
							<button type="button" class="btn btn-success btn_appr"><i class="fa fa-check"></i> Approve</button>
						</div>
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
				
		<tr>
		<td style='text-align:center;vertical-align:middle'>
		 		<div class="box direct-chat direct-chat-warning">
                <div class="box-body">
                  <div class="direct-chat-messages">
					<ul class="todo-list ui-sortable">
					<?php
					// if($status == 4){
					// 		echo '<li style="background:#00a65a !important; font-size:12px; color:#fff;">
					// 		<span class="text">Completed<br/>'.$updated_at.'</span>

					// 		</li>';
					// }else
					// {
					// foreach($statuse as $ph1){
						if($status_adendum){
							if($pengajuan->adendum == 1){
								$role = "Kepala Balai";
							}elseif($pengajuan->adendum == 2){
								$role = "Penyelia";
							}elseif($pengajuan->adendum == 3){
								$role = "Kepala Balai";
							}elseif($pengajuan->adendum == 4){
								$role = "PJT";
							}elseif($pengajuan->adendum == 5){
								$role = "Customer Service";
							}else{
								$role = "";
							}
							$status_name = "Menunggu Dari";
							echo '<li style="background:#d2d6de; font-size:12px; color:#0A2D93;">';
							echo	'<span class="text">'.$status_name.' : '.$status_adendum->name. ' - '. $role. '</span>
								</li>';
						}
					// }
					// }
					?>
					</ul>
				</div>
               	</div>
				</div>
        </td>
		</tr>
		<tr class="header_kolom">
			<th style="vertical-align: middle; text-align:left">PRINT LHU </th>
		</tr>		
		<tr>
			<td style='text-align:left;vertical-align:middle'>

				<button type="button" class="btn btn-success" id="printlhuasli" style="margin-left:10px;">PRINT LHU </button>

			</td>
		</tr>
		<tr class="header_kolom">
			<th style="vertical-align: middle; text-align:left">PRINT LHU ADENDUM</th>
		</tr>				
		<tr>
			<td style='text-align:left;vertical-align:middle'>

				<button type="button" class="btn btn-success" id="printlhu" style="margin-left:10px;">PRINT LHU ADENDUM</button>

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
	            <input type="hidden" name="id_pengajuan" value ="{{$id_pengajuan}}" class="form-control">
				<input type="hidden" class="form-control" id="id_prm4" name="id_prm4" value="">
		
	               <div class="form-group" id="showtable">				  
				</div>
                </div>	
		     </div>            
            </div>

        </div>
     </div>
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
						<!-- <div class="radio-inline">
							<label>
								<input type="radio" name="opsiLayanan" id="opsi1" value="1" checked="checked">
								Asli
							</label>
						</div> -->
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
							<option value="0">Kosong</option>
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

<div class="modal fade" role="dialog" id="confirm_printlhu_adendum">
	<div class="modal-dialog" style="width:600px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Print LHU ADDENDUM</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">X</span></button>

			</div>

			<div class="modal-body">
				<div class="row">
					<div class="col-md-12">
						<label>Jenis Tampilan :</label><span class="label label-danger pull-right layanan_uji_error"></span><br>
						<!-- <div class="radio-inline">
							<label>
								<input type="radio" name="opsiLayanan" id="opsi1" value="1" checked="checked">
								Asli
							</label>
						</div> -->
						<div class="radio-inline">
							<label>
								<input type="radio" name="opsiLayanan_adendum" id="opsi2" value="2">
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
							<select name="kodesample" id="kodesample_adendum" class="form-control">
								@if(!empty($sample_adendum))
								@foreach($sample_adendum as $l2)
								<option id="{{$l2->id_sample_adendum}}" value="{{$l2->id_sample_adendum}}">{{$l2->kode_sample}} | {{$l2->ket_sample}}</option>
								@endforeach
								@endif
							</select>
						</div>
						<div class="form-group">
							<label><br>Pilih Template</label><span class="label label-danger pull-right sample_uji_error"></span>
							<select name="template" id="template_adendum" class="form-control">								
							<option id="t1" value="t1">Elektronik</option>
							<option id="t2" value="t2">Cap Basah</option>
							</select>
		                </div>
						<div class="form-group">
		                  <label><br>Pilih KOP</label><span class="label label-danger pull-right sample_uji_error"></span>
		                  <select name="kop" id="kop_adendum" class="form-control">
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
		                  <select name="judul" id="judul_adendum" class="form-control">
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
		                  <select name="footer" id="footer_adendum" class="form-control">
								@if(!empty($footer))
								@foreach($footer as $data)
								<option value="{{$data->id}}">{{$data->nama}}</option>
								@endforeach
								@endif
							</select>
		                </div>
						<div class="form-group">
		                  <label><br>Pilih Footnote</label><span class="label label-danger pull-right sample_uji_error"></span>
		                  <select name="footnote" id="footnote_adendum" class="form-control">
								@if(!empty($footnote))
								@foreach($footnote as $data)
								<option value="{{$data->id}}">{{$data->nama}}</option>
								@endforeach
								@endif
							</select>
		                </div>
						<div class="form-group">
		                  <label><br>Pilih Tembusan</label><span class="label label-danger pull-right sample_uji_error"></span>
		                  <select name="tembusan" id="tembusan_adendum" class="form-control">
							<option value="0">Kosong</option>
								@if(!empty($tembusan))
								@foreach($tembusan as $data)
								<option value="{{$data->id}}">{{$data->nama}}</option>
								@endforeach
								@endif
							</select>
		                </div>
						<div class="form-group">
		                  <label><br>Pilih Watermark</label><span class="label label-danger pull-right sample_uji_error"></span>
		                  <select name="watermark" id="watermark_adendum" class="form-control">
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
		                  <select name="ttd_kiri" id="ttd_kiri_adendum" class="form-control">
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
		                  <select name="ttd_kanan" id="ttd_kanan_adendum" class="form-control">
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
						<button type="button" class="btn btn-warning printlhu3_adendum">Proses Print</button>
					</div>
				</div>
			</div>


		</div>
		<!-- /.modal-content -->
	</div>
	<!-- /.modal-dialog -->
</div>

<div class="modal fade" role="dialog" id="modalres2">
          <div class="modal-dialog" style="width:600px">
            <div class="modal-content">
              <div class="modal-header">
			  <h4 class="modal-title"><strong>Edit Acuan</strong></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>

              </div>

              <div class="modal-body">
            	<form role="form" id="form_useres">
				{{ csrf_field() }}
                <!-- text input -->
			           <input type="hidden" class="form-control" id="id_sample_adendum" name="id_sample_adendum" value="">	     
					   <span class="label label-danger pull-right al_prs_error"></span>
                       <div class="row align-items-center">
                            <div class="col-4">
                                <label>Jenis Sample</label><span class="label label-danger pull-right total_tarif_error"></span>
                            </div>
                            <div class="col-8">
                                <input type="text" id="nama_bahan" name="nama_bahan" class="form-control">
                            </div>
                        </div>        

                        <div class="row align-items-center" style="margin-top: 20px;">
                            <div class="col-4">
                                <label>Nama Sample</label><span class="label label-danger pull-right total_tarif_error"></span>
                            </div>
                            <div class="col-8">
                                <input type="text" id="ket_sample" name="ket_sample" class="form-control">
                            </div>
                        </div>	
                        <div class="row align-items-center" style="margin-top: 20px;">
                            <div class="col-4">
                                <label>Acuan</label><span class="label label-danger pull-right kl_titik_error"></span>
                            </div>
                            <div class="col-8">
                                <input type="text" id="acuan" name="acuan" class="form-control">
                            </div>
                        </div>						
						<div class="row align-items-center" style="margin-top: 20px;">
                            <div class="col-4">
                                <label>Lokasi</label><span class="label label-danger pull-right kl_titik_error"></span>
                            </div>
                            <div class="col-8">
                                <input type="text" id="lokasi" name="lokasi" class="form-control">
                            </div>
                        </div>
						<div class="row align-items-center" style="margin-top: 20px;">
                            <div class="col-4">
                                <label>Lat</label><span class="label label-danger pull-right kl_titik_error"></span>
                            </div>
                            <div class="col-8">
                                <input type="text" id="latlot" name="latlot" class="form-control">
                            </div>
                        </div>	
                       <div class="row align-items-center" style="margin-top: 20px;">
                            <div class="col-4">
                                <label>Lot</label><span class="label label-danger pull-right kl_titik_error"></span>
                            </div>
                            <div class="col-8">
                                <input type="text" id="latlot2" name="latlot2" class="form-control">
                            </div>
                        </div>						
						<div class="row align-items-center" style="margin-top: 20px;">
                            <div class="col-4">
                                <label>Keterangan LHU</label><span class="label label-danger pull-right kl_titik_error"></span>
                            </div>
                            <div class="col-8">
                                <input type="text" id="ket_standart" name="ket_standart" class="form-control">
                            </div>
                        </div>	
						<div class="row align-items-center" style="margin-top: 20px;">
                            <div class="col-4">
                                <label>Keterangan Contoh</label><span class="label label-danger pull-right kl_titik_error"></span>
                            </div>
                            <div class="col-8">
                                <input type="text" id="keterangan" name="keterangan" class="form-control">
                            </div>
                        </div>	
						<span class="label label-danger pull-right al_prs_error"></span>
			  </div>  
				<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-success yes_param">Simpan</button>
			</div>
			
			</form>
             
            </div>
          </div>

</div>
<script>
$(document).ready(function () {
//console.log('demo');
});

		$('.inputres2').click(function(){
			var val = $(this).get(0).id;
			var dt = val.split('Þ');	
			// console.log(dt)	
			// alert(dt[0]);
			var latlot = $('#latlot-'+dt[0]).text();			
			var latlot2 = $('#latlot2-'+dt[0]).text();			
			// console.log(latlot)
			$('#id_sample_adendum').val(dt[0]);			
			$('#nama_bahan').val(dt[1]);
			$('#ket_sample').val(dt[2]);
			$('#lokasi').val(dt[3]);
			$('#latlot').val(latlot);
			$('#latlot2').val(latlot2);
			$('#acuan').val(dt[4]);
			$('#ket_standart').val(dt[5]);		
			$('#keterangan').val(dt[6]);		
			$('#modalres2').modal({
				backdrop: 'static',
				keyboard: false
			});
			$("#modalres2").modal('show');
		});

		$('.yes_param').click(function(){
		   var dt = $('#form_useres').serialize();
			// alert(dt);
			$(".yes_param").attr("disabled", true);
			$(".yes_param").text("Loading...");
			var url = "{{ URL('pengajuan/HASILSAMPLEALLADENDUM') }}";
			$.ajax({
				data: dt,
				type:'POST',
				url : url,
				error:function(XMLHttpRequest){console.log(XMLHttpRequest)},
				success:function(response){
					if(response != 'taken'){			
						location.reload();
						// $("#yes_param").attr("disabled", false);						
					}
				}
			})			
    	});		
		$('#printlhu').click(function(e){
			e.preventDefault();
			//alert('dev');
			$('#confirm_printlhu_adendum').modal({
				backdrop: 'static',
				keyboard: false
			});
			$('#confirm_printlhu_adendum').modal('show');

			$('.printlhu3_adendum').click(function(){
				var opsi 			= $('input[name="opsiLayanan_adendum"]:checked').val();
				var kodesample		= $('#kodesample_adendum').val();
				var template		= $('#template_adendum').val();
				var id_pengajuan 	= "{{$id_pengajuan}}";
				var kop				= $('#kop_adendum').val();
				var kop_lampiran = $('#kop_lampiran').val();
				var footer 			= $('#footer_adendum').val();
				var footnote 		= $('#footnote_adendum').val();
				var ttd_kiri 		= $('#ttd_kiri_adendum').val();
				var ttd_kanan 		= $('#ttd_kanan_adendum').val();
				var watermark 		= $('#watermark_adendum').val();
				var judul 			= $('#judul_adendum').val();
				var tembusan 			= $('#tembusan_adendum').val();
				
				var id_pengajuan 	= "{{$id_pengajuan}}";
				
				//alert('dee');
				
				if (opsi == 2) {
					if(template == 't1'){
					var url 	= "{{ URL('form_adendum/hasil_uji') }}/"+kodesample+"/"+template+"&"+kop+"&"+footer+"&"+footnote+"&"+ttd_kiri+"&"+ttd_kanan+"&"+watermark+"&"+judul+"&"+tembusan+"&"+opsi+ "&" + kop_lampiran;
					window.open(url, '_blank');
					$('#confirm_printlhu_adendum').modal('hide');
					}else
					{
					var url 	= "{{ URL('form_adendum/hasil_uji2') }}/"+kodesample+"/"+template+"&"+kop+"&"+footer+"&"+footnote+"&"+ttd_kiri+"&"+ttd_kanan+"&"+watermark+"&"+judul+"&"+tembusan+"&"+opsi+ "&" + kop_lampiran;
					window.open(url, '_blank');
					$('#confirm_printlhu_adendum').modal('hide');	
					}
			   }
			   else
			   {
				//alert('dev');
					if(template == 't1'){
					var url 	= "{{ URL('form_adendum/hasil_uji') }}/"+kodesample+"/"+template+"&"+kop+"&"+footer+"&"+footnote+"&"+ttd_kiri+"&"+ttd_kanan+"&"+watermark+"&"+judul+"&"+tembusan+"&"+opsi+ "&" + kop_lampiran;
					window.open(url, '_blank');
					$('#confirm_printlhu_adendum').modal('hide');
					}else
					{
					var url 	= "{{ URL('form_adendum/hasil_uji2') }}/"+kodesample+"/"+template+"&"+kop+"&"+footer+"&"+footnote+"&"+ttd_kiri+"&"+ttd_kanan+"&"+watermark+"&"+judul+"&"+tembusan+"&"+opsi+ "&" + kop_lampiran;
					window.open(url, '_blank');
					$('#confirm_printlhu_adendum').modal('hide');	
					}
			   }

			});

		});
		$('#printlhuasli').click(function(e){
			e.preventDefault();
			//alert('dev');
			$('#confirm_printlhu').modal({
				backdrop: 'static',
				keyboard: false
			});
			$('#confirm_printlhu').modal('show');

			$('.printlhu3').click(function(e){
				e.preventDefault();
				var opsi 			= $('input[name="opsiLayanan"]:checked').val();
				var kodesample		= $('#kodesample').val();
				var template		= $('#template').val();
				var id_pengajuan 	= "{{@$id_pengajuan}}";
				var kop				= $('#kop').val();
				var footer 			= $('#footer').val();
				var footnote 		= $('#footnote').val();
				var ttd_kiri 		= $('#ttd_kiri').val();
				var ttd_kanan 		= $('#ttd_kanan').val();
				var watermark 		= $('#watermark').val();
				var judul 			= $('#judul').val();
				var tembusan 			= $('#tembusan').val();
				
				//alert('dee');
				
				if (opsi == 2) {
					if(template == 't1'){
					var url 	= "{{ URL('form3/hasil_uji') }}/"+kodesample+"/"+template+"&"+kop+"&"+footer+"&"+footnote+"&"+ttd_kiri+"&"+ttd_kanan+"&"+watermark+"&"+judul+"&"+tembusan;
					window.open(url, '_blank');
					$('#confirm_printlhu').modal('hide');
					}else
					{
					var url 	= "{{ URL('form3/hasil_uji2') }}/"+kodesample+"/"+template+"&"+kop+"&"+footer+"&"+footnote+"&"+ttd_kiri+"&"+ttd_kanan+"&"+watermark+"&"+judul+"&"+tembusan;
					window.open(url, '_blank');
					$('#confirm_printlhu').modal('hide');	
					}
			   }
			   else
			   {
				//alert('dev');
					if(template == 't1'){
					var url 	= "{{ URL('form4/hasil_uji') }}/"+kodesample+"/"+template+"&"+kop+"&"+footer+"&"+footnote+"&"+ttd_kiri+"&"+ttd_kanan+"&"+watermark+"&"+judul+"&"+tembusan;
					window.open(url, '_blank');
					$('#confirm_printlhu').modal('hide');
					}else
					{
					var url 	= "{{ URL('form4/hasil_uji2') }}/"+kodesample+"/"+template+"&"+kop+"&"+footer+"&"+footnote+"&"+ttd_kiri+"&"+ttd_kanan+"&"+watermark+"&"+judul+"&"+tembusan;
					window.open(url, '_blank');
					$('#confirm_printlhu').modal('hide');	
					}
			   }

			});

		});
		$('#confirm_printlhu').on('hidden.bs.modal', function () {
			window.location.reload();
		})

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
	$('#id_pengajuan').val(dt[6]);
	$('#id_param').val(dt[7]);
	$('#id_user').val(dt[8]);	 
	$('#catatan').val(dt[9]);	 
	$('#modalhasiluji').modal({
		backdrop: 'static',
		keyboard: false
	});
	$("#modalhasiluji").modal('show');
});
$('.inputhasil2').click(function(){
	var val = $(this).get(0).id;
	var dt = val.split('Þ');
	//alert(val);
	$('#id_prm').val(dt[0]);
	$('#hasiluji').val(dt[1]);
	$('#standart').val(dt[2]);
	$('#bakumutu').val(dt[3]);
	$('#satuan').val(dt[4]);
	$('#metode_uji').val(dt[5]);
	$('#id_pengajuan').val(dt[6]);
	$('#id_param').val(dt[7]);
	$('#id_user').val(dt[8]);	 
	$('#catatan_analis').val(dt[9]);	 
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
 var id_pengajuan = $('#id_pengajuan').val();
 var id_param = $('#id_param').val();
 var id_user = $('#id_user').val();
 var catatan = $('#catatan_analis').val();
 
 if(id_pengajuan == '' || id_param == '' || id_user == '' || hs == '' || satuan == '' || metode_uji == '' || standart == '')
 {
 alert('isian harus lengkap');
 return false; 
 } 

	var url 	= "{{ URL('pengajuan/HASILADENDUM') }}";
	$("#tbh_uji").attr("disabled", true);
	$.ajax({
		data : {catatan_analis:catatan,id_pengajuan :id_pengajuan, id_param :id_param, id_user :id_user, id_prm : id_prm,metode_uji: metode_uji, hs: hs,tipe: tipe,bakumutu:bakumutu,satuan:satuan,standart:standart, _token: "{{ csrf_token() }}"},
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
		var url = "{{ URL('pengajuan/HASIL33')}}";		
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
	var url = "{{url('/getLayananAdendum')}}"+"/"+val+"/"+id;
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
	$('.btn_appr').attr("disabled", true);
	$('.btn_rej').attr("disabled", true);
	$("#yes_app").attr("disabled", true);

	$("#yes_app").text('Loading...');
	$("#output").html('<div style="padding:10px"><img src="<?php echo URL('assets/loading.gif'); ?>" alt="Please Wait"/> <span>Loading...</span></div>');
	var url = "{{ URL('pengajuan/upd_status_adendum') }}";
	$.ajax({
		data : {id : id,nilai : nilai,urutan : urutan,role : role,note : note,id_jenis_pengujian : id_jenis_pengujian, approver:approver, id_satker : id_satker, jml_approver:jml_approver, _token: "{{ csrf_token() }}"},
		url : url,
		type : "POST",
		success:function(response){
			location.reload();
			// $("#yes_app").attr("disabled", false);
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
	if (approver.length == 0) {
		alert('tidak ada Approval yang dituju');
		return false;
	}
	$('.btn_appr').attr("disabled", true);
	$('.btn_rej').attr("disabled", true);
	$('.next_approver_errors').text('');
	
    $("#yes_rej").attr("disabled", true);
    $("#yes_rej").text("loading...");
	$("#output").html('<div style="padding:10px"><img src="<?php echo URL('assets/loading.gif'); ?>" alt="Please Wait"/> <span>Loading...</span></div>');

	var url = "{{ URL('pengajuan/upd_status_adendum') }}";
	$.ajax({
		data : {id : id,nilai : nilai,urutan : urutan,role : role,note : note,id_jenis_pengujian : id_jenis_pengujian, approver:approver, id_satker : id_satker, jml_approver:jml_approver, _token: "{{ csrf_token() }}"},
		url : url,
		type : "POST",
		success:function(response){
			
			// $('#confirm_appr').modal('hide');
			var status = 'approved';
			location.reload();
			$("#id_text").html('<b>Success,</b> Pengajuan telah di '+status);
			// $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
			// 	$("#success-alert").alert('close');
				// location.reload();
				// $("#yes_rej").attr("disabled", false);
			// });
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

</script>
@endsection
