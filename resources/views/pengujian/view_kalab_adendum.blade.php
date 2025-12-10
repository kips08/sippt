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
$jml_sample  	= !empty($pengajuan->qty_pengujian) ? (int)$pengajuan->qty_pengujian : 0;
$rupiah 		= 'Rp '.number_format($total_bayar,0,',','.');
?>
<div class="modal fade" role="dialog" id="modallab">
          <div class="modal-dialog" style="width:500px">
            <div class="modal-content">
              <div class="modal-header">
			  <h4 class="modal-title"><strong>Cek Ketersedian Alat</strong></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>
              </div>
              <div class="modal-body">

	    <table id="example88" class="table table-bordered table-striped">
					<thead><tr>
						<th style="text-align:center; width:4%">No.</th>
						<th style="text-align:center; width:20%">Nama alat</th>
						<th style="text-align:center; width:15%">Merk</th>
						<th style="text-align:center; width:15%">Status</th>


					</tr>
					</thead>
					<tbody>
						<?php
							if(!empty($alat)){
								$i = 1;
								foreach($alat as $alat){
								echo '<tr>';
									echo '<td align="center" style="vertical-align: middle;">'.$i++.'</td>';
									echo '<td style="vertical-align: middle;">'.$alat->merek.'</td>';
									echo '<td style="vertical-align: middle;">'.$alat->lokasi_mesin_atau_peralatan.'</td>';
									echo '<td style="vertical-align: middle;"> Tersedia</td>';
									echo '</tr>';
								}
							}

						?>
					</tbody>
		     </table>


              </div>

            </div>
            <!-- /.modal-content -->
          </div>
          <!-- /.modal-dialog -->
</div>
<div class="modal fade" role="dialog" id="modalppc">
          <div class="modal-dialog" style="width:500px">
            <div class="modal-content">
              <div class="modal-header">
			  <h4 class="modal-title"><strong>Daftar PPC</strong></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>

              </div>

              <div class="modal-body">
	            <table id="example88" class="table table-bordered table-striped">
					<thead><tr>
						<th style="text-align:center; width:4%">No.</th>
						<th style="text-align:center; width:20%">Nama PPC</th>
						<th style="text-align:center; width:15%">Keahlian</th>
						<th style="text-align:center; width:15%">Status</th>


					</tr>
					</thead>
					<tbody>
						<?php
							if(!empty($pic_ppc)){
								$i = 1;
								foreach($ppc as $jdw){
								echo '<tr>';
									echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
									echo '<td style="vertical-align: middle;">'.$jdw->name.'</td>';
									echo '<td style="vertical-align: middle;">Bidang cair</td>';
									echo '<td style="vertical-align: middle;"> Tersedia</td>';
									echo '</tr>';
								}
							}

						?>
					</tbody>
		     </table>
              </div>
            </div>
            <!-- /.modal-content -->
          </div>
</div>

<div class="modal fade" role="dialog" id="modalkoord">
          <div class="modal-dialog" style="width:370px">
            <div class="modal-content">
              <div class="modal-header">
			  <h4 class="modal-title"><strong>Tentukan Koordinator PPC</strong></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>

              </div>

              <div class="modal-body">
                <label>Koordinator PPC</label>
			   <select name="koorppc" id="koorppc" class="form-control">
			   <option selected value="0" disabled>-- Pilih Koordinator PPC --</option>
				@if(!empty($jdwl))
				@foreach($ppc as $ppc)
				<option id="{{$ppc->id}}" value="{{$ppc->id}}"> {{$ppc->name}}</option>
				@endforeach
				@endif
				</select>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-warning tbh_koord" id="tbh_koord">Tambah KOOR PPC</button>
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
					<thead><tr>
						<th style="text-align:center; width:4%">No.</th>
						<th style="text-align:center; width:33%">Keterangan</th>
						<th style="text-align:center; width:37%">Jumlah</th>

					</tr>
					</thead>
					<tbody>
						<?php
							$i =1;
							if(!empty($sample)){
								foreach($sample as $h){
									$tgl = date("d-M-y H:i", strtotime($h->created_at));

									echo '<tr>';
									echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
									echo '<td style="vertical-align: middle;">'.$h->nama_bahan.'</td>';
									echo '<td style="vertical-align: middle;">'.$h->total_bayar.'</td>';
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
				<input type="hidden" name="no_lhu2" id="no_sample2" style="width:84%;"  value="">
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
				<input type="hidden" name="no_sample2" id="no_sample2" style="width:84%;"  value="">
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
				<input type="hidden" name="no_berita_acara" id="no_berita_acara" style="width:84%;"  value="">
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
								foreach($next_approver as $key => $n){
									$val = ''.
									$val = $n->id_user.'Þ'.$n->id_jns_uji.'Þ'.$n->urutan.'Þ'.$n->role_id.'Þ'.$n->id_satker;
									echo '<input type="radio" name="approver[]" value="'.$val.'"'.'id="appr'.$n->id_approval.'" checked ><label >'.$n->name.'</label><br>';
								}
							}elseif ($next_approver->count() == 1) {
								foreach($next_approver as $key => $n){
									$val = ''.
									$val = $n->id_user.'Þ'.$n->id_jns_uji.'Þ'.$n->urutan.'Þ'.$n->role_id.'Þ'.$n->id_satker;
									// echo '<input type="radio" name="approver[]" value="'.$val.'"'.'id="appr'.$n->id_approval.'" checked disabled><label >' .$n->name.'</label><br>';
									echo '<input type="radio" name="approver[]" value="'.$val.'"'.'id="appr'.$n->id_approval.'" ><label >' .$n->name.'</label><br>';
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
$rekomend = !empty($pengajuan->rekomendasi) ? $pengajuan->rekomendasi : "";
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
$pernyataan_perubahan = !empty($pengajuan->pernyataan_perubahan) && (int)$pengajuan->pernyataan_perubahan > 0 ? 'checked' : '';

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

$jmlkode_sample = DB::table('tbl_uji_sample')->select(DB::raw('count(tbl_uji_sample.id_sample) as count'))->join('tbl_uji_parameter', 'tbl_uji_parameter.id_sample','=', 'tbl_uji_sample.id_sample')->where('tbl_uji_sample.id_pengajuan', $id_pengajuan)->whereNull('tbl_uji_sample.kode_sample')->first();

$jmlkode_lhu = DB::table('tbl_uji_sample')->select(DB::raw('count(id_sample) as count'))->where('id_pengajuan', $id_pengajuan)->whereNull('kode_lhu')->first();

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
$jmlkode_samplek = DB::table('tbl_uji_sample')->select(DB::raw('count(id_sample) as count'))->where('id_pengajuan', $id_pengajuan)->whereNull('kode_sample')->first();
?>
<div class='alert alert-info alert-dismissable' id="success-alert">
    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
    <div id="id_text"><b>Welcome</b></div>
</div>
        <div class="row">
          <div class="col-lg-8">
            <div class="card">
             <div class="card-body">

<div class="table-responsive">
<table  class="table table-bordered table-reponsive table-putih-parent">
	<form name="frm_cat" id="frm_cat" method="post" class="form-horizontal" enctype="multipart/form-data" accept-charset="utf-8" autocomplete="off">


		<tr class="header_kolom">

			<th style="vertical-align: middle; text-align:center;"> RINGKASAN ORDER </th>
			{{-- <td>

		   </td> --}}

		</tr>
		<tr>

			<td>
			<table class="table  table-putih">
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



			@if($type == 'perusahaan')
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
			<td colspan="3" align="right" class="form-control-label">


				<table id="example88" class="table table-bordered table-striped">
					<thead><tr>
						<th style="text-align:center; width:4%">No.</th>
						<th style="text-align:center; width:20%">Jenis. Sample</th>
						<th style="text-align:center; width:20%">Ket. Sample</th>
						<th style="text-align:center; width:25%">Parameter Uji </th>
						<th style="text-align:center; width:20%">Catatan CS</th>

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
									echo '<td style="vertical-align: middle;">'.$n->nama_bahan.'</td>';
									echo '<td style="vertical-align: middle;">'.$n->ket_sample.'</td>';
									echo '<td style="vertical-align: middle;">'.$n->kriteria_uji.'</td>';
									echo '<td style="vertical-align: middle;">'.$n->catatan_cs.'</td>';

									echo '</tr>';
								}
							}

						$rupiah 	= 'Rp '.number_format($total_bayar,0,',','.');

						?>
					</tbody>
				</table>

			 




			</td>
			</tr>


			<tr style="vertical-align:middle;">
			<td width="100%" align="left" colspan="3" class="form-control-label">
			

				<h3>Nama Penyelia : {{$nama_penyelia}}</h3>

           

            

			@if($oto->ik == 1)
			<button type="button" class="btn btn-success" id="printP" style="margin-left:10px;"><i class="fa fa-print"></i> Cetak IK</button>
			@endif

			</td>
			</tr>

			</table>
			</td>
		   </tr>
		    @if ($next_urutan == 2)
		   <tr style="vertical-align:middle;">
			<td width="100%" align="right"  colspan="2" class="form-control-label">
             <label id="rekomendasi">Rekomendasi :</label>
			<input type="text" name="rkm" id="rkm" style="width:84%;">
			<button type="button" class="btn btn-success" id="tbl_rekomen" style="margin-left:10px;">Rekomendasi</button>

		    </td>
		   </tr>
		   @endif


		</form>

		<tr>
		<td>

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
										<!-- <th style="text-align:center; width:20%">Aksi</th> -->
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

		@if($pengajuan->adendum == 1 || $pengajuan->adendum == 3)
		<div class="box-footer" style="height:30px; float:right;">
		<button type="button" class="btn btn-danger btn_rej" style="margin-left:390px;"><i class="glyphicon glyphicon-remove"></i> Reject</button>
		<button type="button" class="btn btn-success btn_appr"><i class="fa fa-check"></i> Approve</button>
	    </div>
		@endif



			<button class="btn btn-success" id="unduh_order_excel" style="margin-left : 10px ;display : none;"><i class="fa fa-download"></i> Unduh Order</button>
			<form action="/pengajuan/unduhOrderExcel" method="POST" style="display : none;">
            {{ csrf_field() }}
            <input name="id_pengajuan" value="{{$id_pengajuan}}" />
            <input class="btn btn-primary btn-xs" type="submit" id="tbn_unduh_order">
    </form>
		</td>
		</tr>
	</table>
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
				@if($pengajuan->adendum > 0)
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
		</tr>
		<tr class="header_kolom">
			<th style="vertical-align: middle; text-align:left">PREVIEW LHU </th>
		</tr>				
		<tr>
			<td style='text-align:left;vertical-align:middle'>

				<button type="button" class="btn btn-success" id="printlhuasli" style="margin-left:10px;">PREVIEW LHU </button>

			</td>
		</tr>
		<tr class="header_kolom">
			<th style="vertical-align: middle; text-align:left">PREVIEW LHU ADENDUM</th>
		</tr>				
		<tr>
			<td style='text-align:left;vertical-align:middle'>

				<button type="button" class="btn btn-success" id="printlhu" style="margin-left:10px;">PREVIEW LHU ADENDUM</button>

			</td>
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
<link href="{{url('assets/datetimepicker/jquery.datetimepicker.css')}}" rel="stylesheet" type="text/css" />
<script src="{{url('assets/datetimepicker/jquery.datetimepicker.js')}}"></script>
<script>
$(document).ready(function () {
var date_now = '<?php echo date('d/m/Y');?>';
//$('#tgl_mulai').val(date_now);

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

$('.tambahkoord').click(function(){
var idjdw   = <?php echo isset($idjadwal)?$idjadwal:0;?>;
$('#modalkoord').modal({
backdrop: 'static',
keyboard: false
});
$('#modalkoord').modal('show');
});


$('#upload2').click(function(){

var id_pengajuan 	= "{{@$id_pengajuan}}";
$('#no_berita_acara').val(id_pengajuan);
var url 	= "{{ URL('Upload') }}/lhu"+"/"+id_pengajuan;
$(location).attr('href',url);

//$(location).attr('href',url);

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
					var url 	= "{{ URL('form_adendum/hasil_uji') }}/"+kodesample+"/"+template+"&"+kop+"&"+footer+"&"+footnote+"&"+ttd_kiri+"&"+ttd_kanan+"&"+watermark+"&"+judul+"&"+tembusan+"&"+opsi;
					window.open(url, '_blank');
					$('#confirm_printlhu_adendum').modal('hide');
					}else
					{
					var url 	= "{{ URL('form_adendum/hasil_uji2') }}/"+kodesample+"/"+template+"&"+kop+"&"+footer+"&"+footnote+"&"+ttd_kiri+"&"+ttd_kanan+"&"+watermark+"&"+judul+"&"+tembusan+"&"+opsi;
					window.open(url, '_blank');
					$('#confirm_printlhu_adendum').modal('hide');	
					}
			   }
			   else
			   {
				//alert('dev');
					if(template == 't1'){
					var url 	= "{{ URL('form_adendum/hasil_uji') }}/"+kodesample+"/"+template+"&"+kop+"&"+footer+"&"+footnote+"&"+ttd_kiri+"&"+ttd_kanan+"&"+watermark+"&"+judul+"&"+tembusan+"&"+opsi;
					window.open(url, '_blank');
					$('#confirm_printlhu_adendum').modal('hide');
					}else
					{
					var url 	= "{{ URL('form_adendum/hasil_uji2') }}/"+kodesample+"/"+template+"&"+kop+"&"+footer+"&"+footnote+"&"+ttd_kiri+"&"+ttd_kanan+"&"+watermark+"&"+judul+"&"+tembusan+"&"+opsi;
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

			$('.printlhu3').click(function(){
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

$('#printP').click(function(){
	var akses 			= "{{$akses}}";
	var id_pengajuan 	= "{{@$id_pengajuan}}";
	var form 			= '';
    var url 			= "{{ URL('form/ik') }}/"+id_pengajuan;
	window.open(url, '_blank');
});
$('#printlhu2').click(function(){
	var akses 			= "{{$akses}}";
	var id_pengajuan 	= "{{@$id_pengajuan}}";

	var url 			= "{{ URL('form/hasil_uji') }}/"+id_pengajuan;
	//var url 			= "/sippt-bppi/form/hasil_uji/"+id_pengajuan;
	window.open(url, '_blank');
});


$("#success-alert").hide();
$('.btn_appr').click(function(){
	var urutan = <?php echo $next_urutan;?>;
	var file_lhu = <?php echo $file_lhu;?>;

	// if (urutan == 12 && file_lhu == 0)
	// {
	// alert('Upload LHU yang sudah di tanda tangan');
	// return false;
	// }else
	// {


	$('#confirm_appr').modal({
		backdrop: 'static',
		keyboard: false
	});
	$('.next_approver_error').text('');
	$("#confirm_appr").modal('show');
	//alert(file_lhu);
//    }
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
		alert('Tidak ada approver yang dipilih');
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
var id_sample	= $("[name='id_sample2'] option:selected").val();
var id_ppc	= $("[name='id_ppc'] option:selected").val();
var id      = <?php echo $id_pengajuan;?>;
var url 	= "{{ URL('pengajuan/updatePPC') }}";
   $("#tbh_lab").attr("disabled", true);
	$.ajax({
		data : {id_pengajuan : id, id_sample: id_sample,id_ppc: id_ppc, _token: "{{ csrf_token() }}"},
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

$('.tbh_koord').click(function(){

var koorppc	= $("[name='koorppc'] option:selected").val();
var id      = <?php echo isset($idjadwal)?$idjadwal:0;?>;
var id_pengajuan    = <?php echo $id_pengajuan;?>;
//alert(koorppc);
//return false;
var url 	= "{{ URL('pengajuan/updateKOOR') }}";
   $("#tbh_lab").attr("disabled", true);
	$.ajax({
		data : {id_jdw : id, id_pengajuan: id_pengajuan,id_koor: koorppc, _token: "{{ csrf_token() }}"},
		url : url,
		type:'POST',
		url : url,
		error:function(XMLHttpRequest){console.log(XMLHttpRequest)},
		success:function(response){

			if(response != 'taken'){

				$('#frm_user').modal('hide');
				$("#id_text").html('<b>Success,</b> Tambah Koordinator PPC');
				$("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
					$("#success-alert").alert('close');
					location.reload();
					$("#tbh_koord").attr("disabled", false);
				});
			}
		}
	})
});


$('#tbl_rekomen').click(function(){
var id      = <?php echo $id_pengajuan;?>;
var url 	= "{{ URL('pengajuan/updateRKW') }}";
var rkm  = $('#rkm').val();
$.ajax({
		data : {id_pengajuan : id, rekomendasi: rkm, _token: "{{ csrf_token() }}"},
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
					$("#tbh_jdw").attr("disabled", false);
				});
			}
		}
})
});
$('.tbh_jdw').click(function(){
//alert('demo');
var id_ppc	= $("[name='id_ppc2'] option:selected").val();
var id      = <?php echo $id_pengajuan;?>;
var url 	= "{{ URL('pengajuan/updateJDW') }}";
var tgl_mulai  = $('#tgl_mulai').val();
var tgl_berakhir  = $('#tgl_berakhir').val();

    $("#tbh_jdw").attr("disabled", true);
	$.ajax({
		data : {id_pengajuan : id, tgl_mulai: tgl_mulai,tgl_berakhir: tgl_berakhir,id_ppc: id_ppc, _token: "{{ csrf_token() }}"},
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

	<?php //if($pengajuan->adendum == 3){ ?>
	if (approver.length == 0 && ada > 0) {
		alert('Tidak ada approver yang dipilih');
		return false;
	}
	<?php //} ?>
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

});

$("#unduh_order_excel").click(function(){
    $("#tbn_unduh_order").click();
    return false;
});

</script>
@endsection
