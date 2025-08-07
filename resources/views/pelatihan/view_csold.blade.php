@extends('layouts/app')
@section('title','Pengujian')
@section('judul_utama','Pengujian')
@section('judul_sub',$pengajuan->ket_jns_pengujian)

@section('isi')

<?php
//$total_bayar 	= !empty($pengajuan->total_bayar) ? (int)$pengajuan->total_bayar : 0;
$jml_sample  	= !empty($pengajuan->qty_pengujian) ? (int)$pengajuan->qty_pengujian : 0;
$rupiah 		= 'Rp '.number_format($total_bayar,0,',','.');
?>

<div class="modal fade" role="dialog" id="confirm_rej">
          <div class="modal-dialog" style="width:370px">
            <div class="modal-content">
              <div class="modal-header">
			  <h4 class="modal-title"><strong>Confirmation</strong></h4>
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
                <button type="button" class="btn btn-warning yes_rej">Reject</button>               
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
                <button type="button" class="btn btn-warning update_sample">Process</button>               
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
			  <h4 class="modal-title"><strong>Generate Nomor Berita Acara</strong></h4>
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
		  
		  
		  
          <!-- /.modal-dialog -->
</div>

<div class="modal fade" role="dialog" id="confirm_appr">
          <div class="modal-dialog" style="width:370px">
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
								<label>Note:</label>
								<textarea name="note" id="note" class="form-control" style="width:94%;" rows="3">Approve oleh {{Auth::user()->name}}</textarea>
							</div>
						</div>
					</div>
						

					
					
					<div class="row">
						<label></label><span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 next_approver_error"></span>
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
									echo '<input type="checkbox" name="approver[]" value="'.$val.'"'.'id="appr'.$n->id_approval.'" checked disabled><label for="appr'.$n->id_approval.'">'.$n->name.'</label><br>';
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
              <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success yes_app">Approve</button>               
              </div>
            </div>
            <!-- /.modal-content -->
          </div>
          <!-- /.modal-dialog -->
</div>
<?php 
$id_pengajuan = !empty($pengajuan->id_pengajuan) ? (int)$pengajuan->id_pengajuan : 0;
$nama_kontak_pengusul = !empty($pengajuan->nama_kontak_pengusul) ? $pengajuan->nama_kontak_pengusul : '-';
$alamat_kontak_pengusul = !empty($pengajuan->alamat_kontak_pengusul) ? $pengajuan->alamat_kontak_pengusul : '-';
$hp_pengusul = !empty($pengajuan->hp_pengusul) ? $pengajuan->hp_pengusul : '-';
$email_pengusul = !empty($pengajuan->email_pengusul) ? $pengajuan->email_pengusul : '-';
$company_pengusul = !empty($pengajuan->company_pengusul) ? $pengajuan->company_pengusul : '-';
$alamat_company_pengusul = !empty($pengajuan->alamat_company_pengusul) ? $pengajuan->alamat_company_pengusul : '-';
$phone_company_pengusul = !empty($pengajuan->phone_company_pengusul) ? $pengajuan->phone_company_pengusul : '-';
$tgl_pengujian = !empty($pengajuan->tgl_pengujian) ? date('d-m-Y', strtotime($pengajuan->tgl_pengujian)) : '-';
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
$file_billing = !empty($pengajuan->file_billing) ? (int)$pengajuan->file_billing : 0;

$updated_at = date("d-M-y H:i", strtotime($pengajuan->updated_at));
$role_urutan = DB::table('tbl_approval')->select('urutan')->where('id_jns_uji', $id_jenis_pengujian)->where('role_id', Session::get('_ROLEID'))->where('id_satker', $id_satker)->whereNull('deleted_at')->where('urutan', $next_urutan)->first();
$inbox		= DB::table('inbox')->where('id_pengajuan',$id_pengajuan)->where('role', Session::get('_ROLEID'))->where('urutan', $next_urutan)->first();

//$inbox		= DB::table('inbox')->where('id_pengajuan',$id_pengajuan)->where('role', Session::get('_ROLEID'))->first();
$next = DB::table('tbl_approval')->select(DB::raw('min(urutan) as urutan'))->where([['deleted_at', null],['id_jns_uji',$id_jenis_pengujian],['urutan','>', $next_urutan]])->where('id_satker', $id_satker)->orderBy('urutan', 'ASC')->first();
$jml_next = !empty($next->urutan)? $next->urutan : 0; 
$type = !empty($pengajuan->type) ? $pengajuan->type : '';
$type_bayar = !empty($pengajuan->type_bayar) ? $pengajuan->type_bayar : '';

$kode_satker	   = DB::table('tbl_satuankerja')->where('id_satker',  $id_satker)->first();
$kode_uji		   = DB::table('tbl_jns_uji')->where('id_pengujian',  $id_jenis_pengujian)->first();


$kode_type		   = DB::table('tbl_jenis_pelanggan')->where('id_jp',  $type)->first();


$kode_bayar		   = DB::table('tbl_type_bayar')->where('id_jp',  $type_bayar)->first();
//$kode_type_bayar	= DB::table('tbl_satuankerja')->where('id_satker',  $id_satker)->first();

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

$jmlkode_sample = DB::table('tbl_uji_sample')->select(DB::raw('count(id_sample) as count'))->where('id_pengajuan', $id_pengajuan)->whereNull('kode_sample')->first();

$jmlkode_lhu = DB::table('tbl_uji_sample')->select(DB::raw('count(id_sample) as count'))->where('id_pengajuan', $id_pengajuan)->whereNull('kode_lhu')->first();

//echo $kode_sample->kode_sample; $oto->sample 
//$oto->lhu = 1;
$lhu = !empty($oto->lhu ) ? $oto->lhu  : 0;
$sample = !empty($oto->sample) ? $oto->sample   : 0;
?>
<div class='alert alert-info alert-dismissable' id="success-alert">
    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
    <div id="id_text"><b>Welcome</b></div>
</div>
        <div class="row">
          <div class="col-lg-8">
            <div class="card">
             <div class="card-body">

<table  class="table table-bordered table-reponsive">
	<form name="frm_cat" id="frm_cat" method="post" class="form-horizontal" enctype="multipart/form-data" accept-charset="utf-8" autocomplete="off">
		
		
		<tr class="header_kolom">
		
			<th style="vertical-align: middle; text-align:center"> RINGKASAN ORDER </th>
			<td> 
			
		   </td>  
          		
		</tr>
		<tr>
			
			<td> 
			<table class="table table-responsive">
			<tr style="vertical-align:middle;">
			<td width="22%" align="right" class="form-control-label"><label>Nomor Order</label> </td>
			<td width="2%" class="form-control-label"><label> :</label></td>
			<td class="form-control-label">
			<label style="color:#3A3838; font-weight:500;"><?php echo $no_berita_acara;?></label>            
			</td>
           
			</tr>
			</table>
			</td>
		</tr>	
		
		<tr class="header_kolom">
		
		<th style="vertical-align: middle; text-align:center"> PERMINTAAN PELATIHAN</th>
		</tr>
		<tr>
			
			<td> 
			<table class="table table-responsive">
			
	
			
			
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
			
			</table>
			</td>

		</tr>
		
		
		<tr class="header_kolom">
			
			<th style="vertical-align: middle; text-align:center">PELATIHAN</th>
		</tr>
		<tr>
			
			<td> 
			<table class="table table-responsive">
			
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
			<td width="15%" align="right" class="form-control-label"><label>Parameter Uji</label> </td>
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
			</table>
			</td>

		</tr>
		
		</form>
		<tr class="header_kolom">
		
		<th style="vertical-align: middle; text-align:center"> KODE SAMPLE  </th>
		</tr>
		@if(Session::get('_AKSES') == 'cs')
		<tr>
		<td>
		
		<table id="example88" class="table table-bordered table-striped">
					<thead><tr>
						<th style="text-align:center; width:4%">No.</th>
						<th style="text-align:center; width:33%">Kode Sample</th>
						<th style="text-align:center; width:8%">Jenis Sample</th>	
						<th style="text-align:center; width:27%">Keterangan</th>
									
						<th style="text-align:center; width:20%">Action</th>
						
						
	
		 
					</tr>
					</thead>
					<tbody>
						<?php 
							$i =1;
							if(!empty($sample)){
								foreach($sample as $h){	
									$tgl = date("d-M-y H:i", strtotime($h->created_at)); 								
									$info = $h->id_sample.'Þ'.$h->kode_lab;
									
									if($h->total_bayar > 0){
									echo '<tr>';
									echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
									echo '<td style="vertical-align: middle;">'.$h->kode_sample.'</td>';
									echo '<td style="vertical-align: middle;">'.$h->nama_bahan.'</td>';
									echo '<td style="vertical-align: middle;">'.$h->ket_sample.'</td>';
			                        
									if(is_null($h->kode_sample) && $sample == 1){
									echo '<td align="center" style="vertical-align: middle;">									
						<a href="#" title="Generate" id="'.$info.'" class="x_sample"><button class="btn btn-xs btn-danger"><i class="glyphicon glyphicon-plus"></i> Generate Kode sample</button></a>			
						
						</td>';
									}else
									{
									echo '<td align="center" style="vertical-align: middle;">
									
						<a href="#" title="Generate" id="'.$info.'" class="x_sample2">-</a>			
						
						</td>';	
										
									}
									
									
									echo '</tr>';
									}
								}
							}
						
						?>
					</tbody>
				</table>
		</td>
		</tr>
		
		@endif
		@if(Session::get('_AKSES') == 'cs' || Session::get('_AKSES') == 'pjt')
		<tr class="header_kolom">		
		<th style="vertical-align: middle; text-align:center"> KODE LHU  </th>
		</tr>
				
		<tr>
		<td>
		
		<table id="example88" class="table table-bordered table-striped">
					<thead><tr>
						<th style="text-align:center; width:4%">No.</th>
						<th style="text-align:center; width:33%">Kode LHU</th>
						<th style="text-align:center; width:27%">Jenis Sample</th>
						<th style="text-align:center; width:27%">Keterangan Sample</th>
									
						<th style="text-align:center; width:20%">Action</th>	
	
		 
					</tr>
					</thead>
					<tbody>
						<?php 
							$i =1;
							if(!empty($sample)){
								foreach($sample as $h){	
									$tgl = date("d-M-y H:i", strtotime($h->created_at)); 								
									$info = $h->id_sample.'Þ'.$h->kode_lhu;
									
									if($h->total_bayar > 0){
									echo '<tr>';
									echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
									echo '<td style="vertical-align: middle;">'.$h->kode_lhu.'</td>';
									echo '<td style="vertical-align: middle;">'.$h->nama_bahan.'</td>';
									echo '<td style="vertical-align: middle;">'.$h->ket_sample.'</td>';
			                       
									//if( isset($h->kode_lhu) )
									if(is_null($h->kode_lhu) && $lhu == 1){
									echo '<td align="center" style="vertical-align: middle;">
									
						<a href="#" title="Generate" id="'.$info.'" class="x_lhu"><button class="btn btn-xs btn-danger"><i class="glyphicon glyphicon-plus"></i> Generate Kode LHU</button></a>			
						
						</td>';
									}else
									{
									echo '<td align="center" style="vertical-align: middle;">
									
						<a href="#" title="Generate" id="'.$info.'" class="x_sample2">-</a>			
						
						</td>';	
										
									}
									
									
									echo '</tr>';
									}
								}
							}
						
						?>
					</tbody>
				</table>
		</td>
		</tr>
		
		@endif
		
		<tr>
		<td>

		@if(!empty($role_urutan))
		@if ($next_urutan == $role_urutan->urutan && $inbox->status < 3 && $no_berita_acara != '') 	  
		@if($sample == 1)	
		@if($jmlkode_sample->count == 0)	
		<div class="box-footer" style="height:30px; float:right;">
		<button type="button" class="btn btn-danger btn_rej" style="margin-left:390px;"><i class="glyphicon glyphicon-remove"></i> Reject</button>
		<button type="button" class="btn btn-success btn_appr"><i class="fa fa-check"></i> Approve</button>	
	    </div>
		@endif
        @elseif($lhu == 1)
		@if($jmlkode_lhu->count == 0)
		<div class="box-footer" style="height:30px; float:right;">
		<button type="button" class="btn btn-danger btn_rej" style="margin-left:390px;"><i class="glyphicon glyphicon-remove"></i> Reject</button>
		<button type="button" class="btn btn-success btn_appr"><i class="fa fa-check"></i> Approve</button>	
	
	    </div>
		@endif
        @else
		<div class="box-footer" style="height:30px; float:right;">
		<button type="button" class="btn btn-danger btn_rej" style="margin-left:390px;"><i class="glyphicon glyphicon-remove"></i> Reject</button>
		<button type="button" class="btn btn-success btn_appr"><i class="fa fa-check"></i> Approve</button>	
	
	    </div>
			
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
		
				@if (Session::get('_WFTERIMA') > 0 && $sample == 1)							
					<button type="button" class="btn btn-success" id="print" style="margin-left:10px;">Print Form</button>
				@endif
				@if (Session::get('_WBAYAR') > 0)
					@if($lunas == 0)
						<button type="button" class="btn btn-success" id="bayar" style="margin-left:10px;">Terima Bayar</button>
					@endif
				
				@endif
				@if (Session::get('_WFBACARA') > 0 && $no_berita_acara == '')
				@if ($oto->ba == 1)	
				<button type="button" class="btn btn-success" id="updateBA" style="margin-left:10px;">Generate BA</button>
				@endif				
			   @endif
				
		
			</td>		
		</tr>
		@if (Session::get('_WLHU') > 0 && $lhu == 1)
		<tr class="header_kolom">
		
			<th style="vertical-align: middle; text-align:left">PRINT HASIL </th>
		</tr>
		<tr>
		<td style='text-align:left;vertical-align:middle'>

		
				<button type="button" class="btn btn-success" id="printlhu" style="margin-left:10px;">Print Hasil</button>
		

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



<div class="modal fade" role="dialog" id="confirm_del">
          <div class="modal-dialog" style="width:400px">
            <div class="modal-content">
              <div class="modal-header">
			  <h4 class="modal-title"><strong>Confirmation</strong></h4>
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
					<label>Jenis Tampilan :</label><span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 layanan_uji_error"></span><br>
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
		                  <label><br>Pilih Kode Sample</label><span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 sample_uji_error"></span>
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
                <button type="button" class="btn btn-warning printlhu">Proses Print</button>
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
	
	if(kode_lhu > 0){
	kode_lhu = kode_sampe.toString().substr(-6);
	kode_lhu = parseInt(kode_lhu)+1;
	}else{
	kode_lhu = 000001;
    }	
	//alert(parseInt(kode_lhu));
	
	
	
	var pjg = (''+kode_lhu).length;
	if(pjg == 1)
	{
	kode_lhu = "00000" + kode_lhu; 	
	}else if(pjg == 2)
    {
	kode_lhu = "0000" + kode_lhu; 	
	}else if(pjg == 3)
    {
	kode_lhu = "000" + kode_lhu; 		
	}else if(pjg == 4)		
	{
	kode_lhu = "00" + kode_lhu; 
	}else if(pjg == 5)		
	{
	kode_lhu = "0" + kode_lhu; 
	}	
	else
	{
	kode_lhu =  kode_lhu; 	
	}
	
	var currentTime = new Date()
	var year = currentTime.getFullYear();
	var bln = currentTime.getMonth();
	var bln = bln +1;
	year = year.toString().substr(-2);
	//bln = m.toString();
	var pbln = (''+bln).length;
	//alert(bln);
	
	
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
	
	var nomor_lhu = kode_lhu+ '/LHU' + '/' +kode_satker + '/'+ year +'/' + blne;
	$("#no_lhu").text(nomor_lhu);
	$('#no_lhu2').val(nomor_lhu);
	
	$('.update_lhu').click(function(){
		var url 			= "{{ URL('pengajuan/gen_lhu') }}";
		$.ajax({
			data : {id_sample : id_sample,kode:nomor_lhu, _token: "{{ csrf_token() }}"},
			url : url,
			type : "POST",
			success:function(response){
				$('#x_lhu').modal('hide');
				var status = 'LHU telah update';
				
				$("#id_text").html('<b>Success,</b> kode LHU  '+ nomor_lhu +' telah '+status);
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

$('.x_sample').click(function(){
	$('#sample_kode').modal({
		backdrop: 'static',
		keyboard: false
	});
	$('#sample_kode').modal('show');
	var val = $(this).get(0).id;
	//$('#del_id').val(val);
	//var kode = "XXXX";

	//var val = $(this).get(0).id;
	var dt = val.split('Þ');
	//$('#id_sample').val(dt[0]);
	//$('#kode_lab').val(dt[1]);
	var id_sample  = dt[0];
	var kode_lab = dt[1];
	var kode_sampe = "{{$kode_samp}}";
	
	
	kode_sampe = kode_sampe.toString().substr(-6);
	kode_sampe = parseInt(kode_sampe)+1;
	alert(kode_sampe);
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
	var nomor_sample = kode_lab+kode_sampe;
	
	$("#no_sample").text(nomor_sample);
	$('#no_sample2').val(nomor_sample);
	
	
	
	$('.update_sample').click(function(){
		var url 			= "{{ URL('pengajuan/gen_sample') }}";
		//var id_sample 	= id_sample;
		//var kode = nomor_sample;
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
				});			
			},
			error:function(XMLHttpRequest){
				console.log(XMLHttpRequest);
			}
		});
	});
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
	
	console.log(kode_ba);
	
	var no_berita_acara = kode_satker;
	var currentTime = new Date()
	var year = currentTime.getFullYear();
	year = year.toString().substr(-2);
	
	kode_ba = kode_ba.toString().substr(-6);
	
	//alert(kode_ba);
	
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
	
	var kode = kode_satker+ ""+kode_uji+kode_type+kode_bayar+ "" +kode_ba;
	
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
				
				$("#id_text").html('<b>Success,</b> Update BA untuk pengajuan no '+id_pengajuan+' telah '+status);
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


$('#printlhu2').click(function(){
	var akses 			= "{{$akses}}";
	var id_pengajuan 	= "{{@$id_pengajuan}}";
	
	var url 			= "{{ URL('form/hasil_uji') }}/"+id_pengajuan;
	//var url 			= "/sippt-bppi/form/hasil_uji/"+id_pengajuan;
	window.open(url, '_blank');
});


$("#success-alert").hide();
$('.btn_appr').click(function(){
	$('#confirm_appr').modal({
		backdrop: 'static',
		keyboard: false
	});
	$('.next_approver_error').text('');
	$("#confirm_appr").modal('show');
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
			});			
		},
		error:function(XMLHttpRequest){
			console.log(XMLHttpRequest);
		}
	});
});
</script>
@endsection
