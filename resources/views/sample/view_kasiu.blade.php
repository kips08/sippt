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
									$val = $n->id.'Þ'.$n->id_jns_uji.'Þ'.$n->urutan.'Þ'.$n->role_id.'Þ'.$n->id_satker;
									echo '<input type="checkbox" name="approver[]" value="'.$val.'"'.'id="appr'.$n->id_approval.'" checked ><label for="appr'.$n->id_approval.'">'.$n->name.'</label><br>';
								}
							}elseif ($next_approver->count() == 1) {
								foreach($next_approver as $key => $n){
									$val = ''.
									$val = $n->id.'Þ'.$n->id_jns_uji.'Þ'.$n->urutan.'Þ'.$n->role_id.'Þ'.$n->id_satker;
									// echo '<input type="checkbox" name="approver[]" value="'.$val.'"'.'id="appr'.$n->id_approval.'" checked disabled><label for="appr'.$n->id_approval.'">' .$n->name.'</label><br>';
									echo '<input type="checkbox" name="approver[]" value="'.$val.'"'.'id="appr'.$n->id_approval.'" ><label for="appr'.$n->id_approval.'">' .$n->name.'</label><br>';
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
$lhusimpul = !empty($oto->lhusimpul ) ? $oto->lhusimpul  : 0;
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

<table  class="table table-bordered table-reponsive table-putih-parent">
	<form name="frm_cat" id="frm_cat" method="post" class="form-horizontal" enctype="multipart/form-data" accept-charset="utf-8" autocomplete="off">


		<tr class="header_kolom">

			<th style="vertical-align: middle; text-align:center;"> RINGKASAN ORDER </th>
			{{-- <td>

		   </td> --}}

		</tr>
		<tr>

			<td>
			<table class="table table-responsive table-putih">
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

            {{-- di disable agar jarak tidak terlalu renggang --}}
			{{-- </table>
			</td>
		</tr>
		<tr>
			<td>
			<table class="table table-responsive"> --}}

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

            {{-- di disable agar jarak tidak rengang --}}
			{{-- </table>
			</td>
		</tr>
		<tr>

			<td>
			<table class="table table-responsive"> --}}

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

									echo '</tr>';
								}
							}

						$rupiah 	= 'Rp '.number_format($total_bayar,0,',','.');

						?>
					</tbody>
				</table>

			 <div class="row">
                <div class="col-md-12">
                <div class="row">
                  <table id="example88" class="table table-bordered table-striped" style="margin-left: 8px; margin-right: 8px;">
					<thead>
					<tr>

						<th style="text-align:center; width:20%">Jumlah PPC</th>
						<th style="text-align:center; width:20%">Jumlah Hari</th>

					</tr>
					</thead>
					<tr style="vertical-align:middle;">
					<td width="15%" align="right" class="form-control-label"><label><?php echo $qty_ppc;?></label> </td>
					<td width="2%" class="form-control-label" style="text-align: right;"><label> <?php echo $jmlhari;?></label></td>
					</tr>
					</table>
				</div>




			</td>
			</tr>


			<tr style="vertical-align:middle;">
			<td width="100%" align="right" colspan="3" class="form-control-label">
			@if($oto->ppc == 1)
			<button type="button" class="btn btn-success pull-left tambahkoord" style="margin-left:10px;"></i> Pilih Koordinator PPC</button>
			@endif
            @if($oto->cekppc == 1)
			<button type="button" class="btn btn-success pull-left tambahppc"></i> Cek Petugas PPC</button>
		    @endif
			@if($oto->cekalat == 1)
			<button type="button" style="margin-left:10px;" class="btn btn-success pull-left tambahlab"></i> Cek Ketersedian Alat </button>
			@endif



            <table id="example88" class="table table-bordered table-striped">
					<thead><tr>
						<th style="text-align:center; width:4%">No.</th>
						<th style="text-align:center; width:20%">Jumlah Hari</th>
						<th style="text-align:center; width:25%">Jadwal Berangkat</th>
						<th style="text-align:center; width:25%">Jadwal Berakhir</th>
						@if($oto->ppc == 1)
						<th style="text-align:center; width:25%">Koordinator PPC</th>
						@endif


					</tr>
					</thead>
					<tbody>
						<?php
							if(!empty($pic_ppc)){
								$i=1;
								foreach($pic_ppc as $jdw){
								echo '<tr>';
									echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
									echo '<td style="vertical-align: middle;">'.$jdw->jml_hari.'</td>';
									echo '<td style="vertical-align: middle;">'.$jdw->tgl_mulai.'</td>';
									echo '<td style="vertical-align: middle;"> '.$jdw->tgl_berakhir.'</td>';
									if($oto->ppc == 1){
									echo '<td style="vertical-align: middle;"> '.$jdw->name.'</td>';
									}

								}
							}

						?>
					</tbody>
		     </table>

            <table id="example88" class="table table-bordered table-striped">
					<thead><tr>
						<th style="text-align:center; width:4%">No.</th>
						<th style="text-align:center; width:20%">Nama PPC</th>
						<th style="text-align:center; width:25%">Status</th>


					</tr>
					</thead>
					<tbody>
						<?php
							if(!empty($list_ppc)){
								$i=1;
							foreach($list_ppc as $ppc){
                                $info = $ppc->id_tr;
								if($ppc->role == 1)
								{
                                 $st = "PPC";
								}else
                                {
								$st = "KOOR PPC";
								}
								echo '<tr>';
									echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
									echo '<td style="vertical-align: middle;">'.$ppc->name.'</td>';
									echo '<td style="vertical-align: middle;">'.$st.'</td>';


								}
							}

						?>
					</tbody>
		       </table>
			       @if ($oto->lhu == 1)
		       <table id="example88" class="table table-bordered table-striped">
					<thead><tr>
						<th style="text-align:center; width:4%">No</th>
						<th style="text-align:center; width:33%">Kode LHU</th>
						<th style="text-align:center; width:27%">Jenis Sample</th>
						<th style="text-align:center; width:27%">Keterangan Sample</th>
                        <th style="text-align:center; width:10%">Action</th> 



					</tr>
					</thead>
					<tbody>
						<?php
							$i =1;
							if(!empty($sample2)){
								foreach($sample as $h){
									$tgl = date("d-M-y H:i", strtotime($h->created_at));
									$info = $h->id_sample.'Þ'.$h->kode_lhu;
                                    $kode = $h->id_sample;
                                    if($h->kode_lhu == '')
									{
									echo '<tr>';
									echo '<td align="center" colspan="5" style="vertical-align: middle;">Waiting proses Generate LHU</td>';
                                    echo '</tr>';									
									}else{
									echo '<tr>';
									echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
									echo '<td style="vertical-align: middle;">'.$h->kode_lhu.'</td>';
									echo '<td style="vertical-align: middle;">'.$h->nama_bahan.'</td>';
									echo '<td style="vertical-align: middle;">'.$h->ket_sample.'</td>';
									echo '<td align="center" style="vertical-align: middle;">
                                     <button type="button" id='.$kode.' class="btn btn-success pull-left printlhu2"><i class="fa fa-file-text"></i> Cetak LHU</button>
   						            </td>';
									echo '</tr>';
									}
									

								}
							}

						?>
					</tbody>
				 </table>
                @endif 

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

		@if(!empty($role_urutan))

		@if ($next_urutan == $role_urutan->urutan && $inbox->status < 3
		&& $no_berita_acara != '')

		<div class="box-footer" style="height:30px; float:right;">
		<button type="button" class="btn btn-danger btn_rej" style="margin-left:390px;"><i class="glyphicon glyphicon-remove fa fa-times"></i> Reject</button>
		<button type="button" class="btn btn-success btn_appr"><i class="fa fa-check"></i> Approve</button>
	    </div>

		@endif
        @endif

			<button class="btn btn-success" id="unduh_order_excel" style="margin-left : 10px ;display : none;"><i class="fa fa-download"></i> Unduh Order</button>
			<form action="/pengajuan/unduhOrderExcel" method="POST" style="display : none;">
            {{ csrf_field() }}
            <input name="id_pengajuan" value="{{@$id_pengajuan}}" />
            <input class="btn btn-primary btn-xs" type="submit" id="tbn_unduh_order">
    </form>
		</td>
		</tr>
	</table>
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

							$date_point = date("d-M-y H:i", strtotime($ph->created_at));
							if($ph->status == 1){
								$status_name = "Pengajuan";
								echo '<li style="background:#d2d6de; font-size:12px; color:#0A2D93;">';
							}
							if($ph->status == 2){
								echo '<li style="background:#d2d6de; font-size:12px; color:#dd4b39;">';
								$status_name = "Rejected by ".$ph->name;
								$notes = !empty($ph->notes) ? $ph->notes : '-';
								$notes = '<br/>Note : '.$notes;
							}
							if($ph->status == 3){
								echo '<li style="background:#d2d6de; font-size:12px;">';
								$status_name = "Approved by ".$ph->name;
								$notes = !empty($ph->notes) ? $ph->notes : '-';
								$notes = '<br/>Note : '.$notes;
							}


					echo	'<span class="text">'.$status_name.''.$notes.'<br/>'.$date_point.'</span>

					</li>';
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

					if($status == 4){
							echo '<li style="background:#00a65a !important; font-size:12px; color:#fff;">
							<span class="text">Completed<br/>'.$updated_at.'</span>

							</li>';
					}else
					{
					foreach($statuse as $ph1){

						$status_name = "Menunggu Dari";
						If ($ph1->urutan == 1)
						{
						$statuse = "Customer Service ";
						}
						else
						{
						$statuse = $ph1->name;
						}
						echo '<li style="background:#d2d6de; font-size:12px; color:#0A2D93;">';
						echo	'<span class="text">'.$status_name.' : '.$statuse.'</span>

                    </li>';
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
		
		@if ($next_urutan > 20)
		<tr class="header_kolom">
		<th style="vertical-align: middle; text-align:left">PRINT HASIL </th>
		</tr>
		<tr>
		<td style='text-align:left;vertical-align:middle'>

				<button type="button" class="btn btn-success" id="printlhu" style="margin-left:10px;">PRINT HASIL</button>

			</td>
		</tr>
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


 	</div>

<div class="modal fade" role="dialog" id="confirm_printlhu">
          <div class="modal-dialog" style="width:600px">
            <div class="modal-content">
              <div class="modal-header">
			    <h4 class="modal-title"><strong>Print LHU</strong></h4>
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
<div class="modal fade" role="dialog" id="confirm_appr2">
          <div class="modal-dialog" style="width:500px">
            <div class="modal-content">
              <div class="modal-header">
			  <h4 class="modal-title"><strong>Confirmation</strong></h4>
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
								<label>Catatan Approval:</label>
								<textarea name="note" id="note" class="form-control" style="width:94%;" rows="2">Approve oleh {{Auth::user()->name}}</textarea>
							</div>
						</div>
					</div>
						
                   	<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label>Catatan LHU:</label>
								<textarea name="lhunote" id="lhunote" class="form-control" style="width:94%;" rows="3"> {{Auth::user()->name}}</textarea>
							</div>
						</div>
					</div>
					
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label>Kesimpulan LHU:</label>
								<textarea name="kesimpulan" id="kesimpulan" class="form-control" style="width:94%;" rows="3"> Kesimpulan LHU</textarea>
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
									echo '<input type="checkbox" name="approver2[]" value="'.$val.'"'.'id="appr'.$n->id_approval.'" checked><label for="appr'.$n->id_approval.'">'.$n->name.'</label><br>';
								}	
							}elseif ($next_approver->count() == 1) {
								foreach($next_approver as $key => $n){
									$val = ''.
									$val = $n->id.'Þ'.$n->id_jns_uji.'Þ'.$n->urutan.'Þ'.$n->role_id.'Þ'.$n->id_satker; 
									echo '<input type="checkbox" name="approver2[]" value="'.$val.'"'.'id="appr'.$n->id_approval.'" checked><label for="appr'.$n->id_approval.'">' .$n->name.'</label><br>';
								}
							}
							//echo '<input type="text" name="jml_app" id="jml_app" value="'.$next_approver->count().'">';
							
							?>           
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
var idjdw   = <?php echo $idjadwal;?>;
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

$('.yes_app2').click(function(){
	var id = <?php echo $id_pengajuan;?>;
	var nilai = 3;
	var urutan = <?php echo $next_urutan;?>;
	var role = <?php echo $next_role;?>;
	var id_jenis_pengujian = <?php echo $id_jenis_pengujian;?>;
	var jml_approver = <?php echo $jml_approver;?>;
	var note = $('#note').val();
	var lhunote = $('#lhunote').val();
	var kesimpulan = $('#kesimpulan').val();
	
	var approver2 = [];
	var id_satker = <?php echo $id_satker;?>;
	var ada = {{ $jml_next }};
	$.each($("input[name='approver2[]']:checked"), function(){
		approver2.push($(this).val());
	});
	$('.next_approver_error').text('');
	  
	//  aler
	if (approver2.length == 0 && ada > 0) {
		$('.next_approver_error').text('Tidak ada approver yang dipilih');
		return false;
	}
    $("#yes_app2").attr("disabled", true);
	$("#output").html('<div style="padding:10px"><img src="<?php echo URL('assets/loading.gif'); ?>" alt="Please Wait"/> <span>Loading...</span></div>');
	var url = "{{ URL('pengajuan/upd_status') }}";
	$.ajax({
		data : {id : id,lhu : 1,nilai : nilai,urutan : urutan,role : role,note : note,lhunote : lhunote,kesimpulan : kesimpulan,id_jenis_pengujian : id_jenis_pengujian, approver:approver2, id_satker : id_satker, jml_approver:jml_approver, _token: "{{ csrf_token() }}"},
		url : url,
		type : "POST",
		success:function(response){
			$('#confirm_appr').modal('hide');
			var status = 'approved';
			
			$("#id_text").html('<b>Success,</b> Pengajuan telah di '+status);
			$("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
				$("#success-alert").alert('close');
				location.reload();
				$("#yes_app").attr("disabled", true);
			});			
		},
		error:function(XMLHttpRequest){
			console.log(XMLHttpRequest);
		}
	});
});


$('#print').click(function(){
	var akses 			= "{{$akses}}";
	var id_pengajuan 	= "{{@$id_pengajuan}}";
	var form 			= '';
    var url 			= "{{ URL('form/penerimaan') }}/"+id_pengajuan;
	//var url 			= "/sippt-bppi/form/penerimaan/"+id_pengajuan;
	window.open(url, '_blank');
});
$('.printlhu2').click(function(){
	var val = $(this).get(0).id;
	//alert(val);
	
	var akses 			= "{{$akses}}";
	var id_pengajuan 	= "{{@$id_pengajuan}}";

	var url 			= "{{ URL('form3/hasil_uji') }}/"+val;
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
        var id_pengajuan 	= "{{@$id_pengajuan}}";

	   if (opsi == 2) {		   
		  
	    var url 	= "{{ URL('form3/hasil_uji') }}/"+kodesample;
	    window.open(url, '_blank');   		

	   }
	   else
	   {
		 		
		var url 	= "{{ URL('form/hasil_uji') }}/"+id_pengajuan;
	    window.open(url, '_blank');
	   }

	});

});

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
	
	var lhusimpul = <?php echo $lhusimpul;?>;
	
	//alert(lhusimpul);

	if (urutan == 26 && file_lhu == 0)
	{
	alert('Upload LHU yang sudah di tanda tangan');
	return false;
	}else
	{

  if(lhusimpul == 1){
   $('#confirm_appr2').modal({
		backdrop: 'static',
		keyboard: false
	});
	$('.next_approver_error').text('');
	$("#confirm_appr2").modal('show');	
   
  }else{ 
	$('#confirm_appr').modal({
		backdrop: 'static',
		keyboard: false
	});
	$('.next_approver_error').text('');
	$("#confirm_appr").modal('show');	
   }
   }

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
		$('.next_approver_error').text('Tidak ada approver yang dipilih');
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
var id      = <?php echo $idjadwal;?>;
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

});

$("#unduh_order_excel").click(function(){
    $("#tbn_unduh_order").click();
    return false;
});

</script>
@endsection
