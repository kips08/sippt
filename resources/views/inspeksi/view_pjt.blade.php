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

<div class="modal fade" role="dialog" id="modalana">
	<div class="modal-dialog" style="width:370px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Tambah Team Audit</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span></button>

			</div>

			<div class="modal-body">
				<select name="id_analis" id="id_analis" class="form-control">
					<option selected value="0" disabled>-- Pilih Team Audit --</option>
					@if(!empty($analis))
					@foreach($analis as $analis)
					<option value="{{$analis->id}}"> {{$analis->id}} - {{$analis->name}}</option>
					@endforeach
					@endif
				</select>
			</div>
			<div class="modal-footer">
				<input type="hidden" name="id_prm" id="id_prm">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-warning tbh_analis" id="tbh_analis">Tambah Team Audit</button>
			</div>
		</div>
	</div>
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
                <label>Pilih Kode Sample</label>
			    <select name="id_sample" id="id_sample" class="form-control">
								@if(!empty($sample2))
								<option selected value="0">-- Pilih Sample --</option>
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

<div class="modal fade" role="dialog" id="modalppc">
          <div class="modal-dialog" style="width:370px">
            <div class="modal-content">
              <div class="modal-header">
			  <h4 class="modal-title"><strong>Tentukan Jumlah PPC</strong></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>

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
		        <label>Jadwal Berangkat</label>
			   <input type="text" id="tgl_mulai" name="tgl_mulai"  class="form-control">
			   <label>Jadwal Pulang</label>
			   <input type="text" id="tgl_berakhir" name="tgl_berakhir"  class="form-control">



              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-warning tbh_jdw" id="tbh_jdw"> Update Jadwal</button>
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
									//$info = $n->id.'Þ'.$n->id_pengajuan.'Þ'.$n->id_parameter_uji.'Þ'.$n->kriteria_uji.'Þ'.$n->tarif_kriteria_uji;

									//if($h->total_bayar > 0){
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
				  {{-- <h3><label id="no_lhu">XXXXXX</label></h3> --}}
                  <h5><label id="no_lhu">Proses Generate Kode LHU</label></h5>
				<input type="hidden" name="no_lhu2" id="no_sample2" style="width:84%;"  value="">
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
									echo '<input type="checkbox" name="approver[]" value="'.$val.'"'.'id="appr'.$n->id_approval.'" ><label for="appr'.$n->id_approval.'">'.$n->name.'</label><br>';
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

			<th style="vertical-align: middle; text-align:center"> RINGKASAN ORDER </th>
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
                <label style="color:#3A3838; font-weight:500;">{{ $pengajuan->type_bayar }}</label>
                </td>
            </tr>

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
                <td width="25%" align="right" class="form-control-label"><label>Jenis Pelanggan</label> </td>
                <td width="2%" class="form-control-label"><label> :</label></td>
                <td class="form-control-label">
                <label style="color:#3A3838; font-weight:500;"><?php echo $pengajuan->nama_jp;?></label>
                </td>
            </tr>

			<tr style="vertical-align:middle;">
			<td colspan="3" align="right" class="form-control-label">


				<table id="example88" class="table table-bordered table-striped">
					<thead><tr>
						<th style="text-align:center; width:4%">No.</th>
						<th style="text-align:center; width:20%">Produk Inspeksi</th>
						<th style="text-align:center; width:20%">Metode Inspeksi </th>
                        <th style="text-align:center; width:20%">Tarif Inspeksi</th>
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

									$total = $n->qty * $n->tarif_kriteria_uji;
                                    echo '<td style="vertical-align: middle;">Rp.'.number_format($total,0,',','.').'</td>';
									echo '</tr>';
									$subtotal = $total + $subtotal;
								}
							}

					    if($type == 04)
                        {
						// $diskon = 25;
						$diskon = 0;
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
                        <tr style="display:none;">
                            <td colspan="4"><b>1. BIAYA SERTIFIKAT</b></td>
                            <td>{{$rupiah}}</td>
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

                <hr>

                <div class="row">
                    <div class="col-lg-12">
                        <table id="example88" class="table table-bordered">
                            <tr>
                                <?php
                                    $totalall =  $total + $bsert ;
                                ?>
                                <td><b>TOTAL BIAYA</b></td>
                                <td style="text-align: right;">
                                    <?php echo 'Rp '.number_format($total,0,',','.') ;?>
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
												@if($oto->analis == 1)
													<p class="card-text">
														<div class="table-responsive">
															<table id="example88" class="table table-bordered table-striped">
																<thead>
																	<tr>
																		<th style="text-align:center; width:4%">No.</th>
																		<th style="text-align:center; width:10%">Keterangan Inspeksi</th>
																		<th style="text-align:center; width:15%">Metode Inspeksi</th>
																		<th style="text-align:center; width:10%">Team Audit</th>	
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
																			echo '<td style="vertical-align: middle;"><button type="button" id="' . $info2 . '" class="btn btn-success btn_analis"><i class="fa fa-check"></i> Pilih Team Audit</button></td>';	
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
															<table id="example88" class="table table-bordered table-striped" >											<thead>
																	<tr>
																		<th style="text-align:center; width:4%">No.</th>
																		<th style="text-align:center; width:10%">Metode Inspeksi</th>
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
																			echo '<td style="vertical-align: middle;">
																			<button type="button" id="' . $info1 . '" class="btn btn-danger btn_delete_param"><i class="fa fa-trash"></i> Delete</button></td>';	
																			echo '</tr>';
																		}
																	}


																	?>
																</tbody>
															</table>
														</div>
													</p>										@else				                              <p class="card-text">
														<div class="table-responsive">
															<table id="example88" class="table table-bordered table-striped">
																<thead>
																	<tr>
																		<th style="text-align:center; width:4%">No.</th>
																		<th style="text-align:center; width:10%">Keterangan Inspeksi</th>
																		<th style="text-align:center; width:15%">Metode Inspeksi</th>
																		<th style="text-align:center; width:10%">Team Audit</th>	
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
																			echo '<td style="vertical-align: middle;"><button type="button" id="' . $info2 . '" class="btn btn-success btn_analis disabled"><i class="fa fa-check"></i> Pilih Team Audit</button></td>';	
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
																		<th style="text-align:center; width:10%">Metode Inspeksi</th>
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
			@if($oto->huji == 1)
				 <p class="card-text">
                <table id="example88" class="table table-bordered table-striped">
					<thead><tr>
						<th style="text-align:center; width:4%">No.</th>
						<th style="text-align:center; width:10%">Kode Sample</th>
						<th style="text-align:center; width:15%">Parameter Uji</th>
						<th style="text-align:center; width:10%">Analis</th>
						<th style="text-align:center; width:15%">Hasil Uji</th>
					</tr>
					</thead>
					<tbody>
						<?php
							$i =1;
							if(!empty($parameter_uji)){
								foreach($parameter_uji as $h){
                                   	$info2 = $h->id_param;

									echo '<tr>';
									echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
									echo '<td style="vertical-align: middle;">'.$h->kode_sample.'</td>';
									echo '<td style="vertical-align: middle;">'.$h->kriteria_uji.'</td>';
									echo '<td style="vertical-align: middle;">'.$h->name.'</td>';
									echo '<td style="vertical-align: right;">'.$h->hasil_analisa.'</td>';
									echo '</tr>';
									}
								}


						?>
					</tbody>
				</table>
                </p>
				@endif

				@if ($oto->lhu == 1)
					<!-- <table id="example88" class="table table-bordered table-striped">
					<thead><tr>
						<th style="text-align:center; width:4%">No.</th>
						<th style="text-align:center; width:33%">Kode LHU</th>
						<th style="text-align:center; width:27%">Jenis Sample</th>
						<th style="text-align:center; width:27%">Keterangan Sample</th>

						<th style="text-align:center; width:20%">Action</th>


					</tr>
					</thead>
					<tbody> -->
						<?php

							$i =1;
							// if(!empty($sample)){
							// 	foreach($sample as $h){
							// 		$tgl = date("d-M-y H:i", strtotime($h->created_at));
							// 		$info = $h->id_sample.'Þ'.$h->kode_lhu;
                            //         $kode = $h->id_sample;
							// 		echo '<tr>';
							// 		echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
							// 		echo '<td style="vertical-align: middle;">'.$h->kode_lhu.'</td>';
							// 		echo '<td style="vertical-align: middle;">'.$h->nama_bahan.'</td>';
							// 		echo '<td style="vertical-align: middle;">'.$h->ket_sample.'</td>';

							// 	    if(is_null($h->kode_lhu) && $oto->lhu == 1){
							// 		echo '<td align="center" style="vertical-align: middle;">
							// 	    <button type="button" id='.$info.' class="btn btn-success pull-left x_lhu"><i class="fa fa-file-text"></i> Generate LHU</button>


							// 		</td>';
							// 		}else
							// 		{
							// 		echo '<td align="center" style="vertical-align: middle;">
                            //          <button type="button" id='.$kode.' class="btn btn-success pull-left printlhu2"><i class="fa fa-file-text"></i> Cetak LHU</button>
   						    //         </td>';

							// 	    }



							// 		echo '</tr>';

							// 	}
							// }

						?>
					<!-- </tbody>
				</table> -->
			@endif

									


				<button type="button" class="btn btn-success" id="print" style="margin-left:10px; width: 175px;"><i class="fa fa-file-o"></i> Lihat Penawaran</button>
				<button class="btn btn-success" id="unduh_order_excel" style="margin-left: 10px;"><i class="fa fa-download"></i> Unduh Order</button>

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
			</table>
			</td>
		</tr>
		</form>
		<tr>
		<td>

		@if(!empty($role_urutan))

		@if ($next_urutan == $role_urutan->urutan && $inbox->status < 3 && $no_berita_acara != '')


		<div class="box-footer" style="height:30px; float:right;">
		<button type="button" class="btn btn-danger btn_rej" style="margin-left:390px;"><i class="glyphicon glyphicon-remove fa fa-times"></i> Reject</button>
		<button type="button" class="btn btn-success btn_appr"><i class="fa fa-check"></i> Approve</button>
	    </div>



        @else

		<div class="box-footer" style="height:30px; float:right;">
		<button type="button" class="btn btn-danger btn_rej" style="margin-left:390px;"><i class="glyphicon glyphicon-remove"></i> Reject</button>
		<button type="button" class="btn btn-success btn_appr"><i class="fa fa-check"></i> Approve</button>
	    </div>

		@endif
		@endif




		</td>
		</tr>
	</table>

	<form action="/pengajuan/unduhOrderExcel" method="POST" style="display : none;">
            {{ csrf_field() }}
            <input name="id_pengajuan" value="{{@$id_pengajuan}}" />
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
					?>
				</ul>

			</td>
		</tr>
       @if ($status == 4 || $next_urutan > 12)
		<!-- <tr class="header_kolom">
		<th style="vertical-align: middle; text-align:left">PRINT LHU </th>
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
		<td style='text-align:left;vertical-align:middle'> -->

		<?PHP
		//.echo '<button type="button" class="btn btn-danger pull-right" id="upload2" name="upload2"  style="margin-left:10px;">UPLOAD E-Billing </button>';
		//$no_billing
	// 	if($file_lhu){
	// 	$download = '';
	// 	$download = URL('LHU/'.$file_lhu2);
    //     $link = '<a href="'.$download.'" target="_blank" ><i class="icon-download-alt"> </i> '.$file_lhu2.' </a>' ;
	// //$no_billing
	// 	echo "File LHu :" .$link;
	// 	}
		//if($no_billing){

		//echo "<br>No LHU : ".$no_billing;
		//}
	    ?>

			<!-- </td>
		</tr> -->
		@endif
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
						$statuse = $ph1->name." - $ph1->nama_level";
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
		<tr class="header_kolom" style="display: none;">
			<th style="vertical-align: middle; text-align:left">UPLOAD SERTIFIKAT</th>
		</tr>

		<tr>
		<td style='text-align:left;vertical-align:middle'>

		<?PHP
        // echo $oto->upload;
		//$no_billing
	// 	if($file_lhu){
	// 	$download = '';
	// 	$download = URL('LHU/'.$file_lhu2);
    //     $link = '<a href="'.$download.'" target="_blank" ><i class="icon-download-alt"> </i> '.$file_lhu2.' </a>' ;
	// //$no_billing
	// 	echo "File SERTIFIKAT :" .$link;
	// 	}else
	// 	{
	// 	if ($oto->upload == 1){
	// 	echo '<button type="button" class="btn btn-danger pull-left" id="upload2" name="upload2" style="margin-left:10px;"><i class="fa fa-upload"></i> Upload SERTIFIKAT</button>';
	// 	}else
    //     {
	// 	echo '<button type="button" class="btn btn-danger pull-left" disabled style="width: 100%;"><i class="fa fa-upload"></i> Upload SERTIFIKAT </button>';
	// 	}
	// 	}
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
var id_pengajuan 	= "{{@$id_pengajuan}}";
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
    var id_pengajuan 	= "{{@$id_pengajuan}}";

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
		var url 			= "{{ URL('pengajuan/gen_lhu') }}";
		$.ajax({
			data : {kode_satker:kode_satker,id_pengajuan : id_pengajuan,bln:blne,year:year, _token: "{{ csrf_token() }}"},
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
	var id_pengajuan 	= "{{@$id_pengajuan}}";

	var url 			= "{{ URL('form3/hasil_uji') }}/"+val+'/t1';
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
		var id_pengajuan 	= "{{@$id_pengajuan}}";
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
	var id_pengajuan 	= "{{@$id_pengajuan}}";
	var form 			= '';
    var url 			= "{{ URL('form/penerimaan') }}/"+id_pengajuan;
	//var url 			= "/sippt-bppi/form/penerimaan/"+id_pengajuan;
	window.open(url, '_blank');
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
	$('#id_prm').val(id_prm);
	var id_pengajuan = dt[1];
	//alert(dt);
	

});
$('.tbh_analis').click(function() {

	var url = "{{ URL('pengajuan4/updateanalis') }}";
	var id_pengajuan = "{{@$id_pengajuan}}";
	var id_analis2 = $("[name='id_analis'] option:selected").val();
	var id_prm = $('#id_prm').val();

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

			$("#id_text").html('<b>Success,</b>' + id_pengajuan + ' telah ' + status);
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

$(".btn_delete_param").click(function() {
	var id = $(this).attr('id');
	var url = "{{ url('analis/deleteParamByIdParam') }}";
	$.ajax({
		data: {
			id: id,
			_token: "{{ csrf_token() }}"
		},
		url: url,
		type: "POST",
		success: function(response) {
			console.log(response);
			if (response.status == 200) {
				$("#id_text").html('<b>Success,</b> Data telah dihapus');
				$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
					$("#success-alert").alert('close');
					window.location.reload();
				});
			} else {
				$("#id_text").html('<b>Error,</b>' + response.pesan);
				$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
					$("#success-alert").alert('close');
					window.location.reload();
				});
			}
		}
	});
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

$("#success-alert").hide();
$('.btn_appr').click(function(){
	var urutan = <?php echo $next_urutan;?>;
	var file_lhu = <?php echo $file_lhu;?>;
	var upload = '<?php echo $oto->upload;?>';


	// if (upload == 1 && file_lhu == 0)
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

if(tgl_berakhir == '' || tgl_berakhir == null || endDay < startDay) {
    $("#err_text").html('<b>Jadwal Pulang,</b> Harap di isi dengan benar.');
    $("#danger-alert").fadeTo(2000, 500).slideUp(500, function() {
        $("#danger-alert").alert('close');
    });
} else {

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
}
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

</script>
@endsection
