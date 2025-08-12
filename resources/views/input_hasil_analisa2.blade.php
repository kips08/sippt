@extends('layouts/app')
@section('title','Pengujian')
@section('judul_utama','Pengujian')
@section('judul_sub',$pengajuan->ket_jns_pengujian)

@section('isi')
<style>


label {
    display: inline-block;
    max-width: 100%;
    margin-bottom: 5px;
    font-weight: bold;
	
}
.table>tbody>tr>td{
	border:none;
	padding:2px;
	
}
.card .body {
    font-size: 14px;
    color: #555;
    padding: 20px;
}
[type="checkbox"]:not(:checked), [type="checkbox"]:checked {
    position: absolute;

}
input[type="radio"], input[type="checkbox"] {
    margin: 4px 0 0;
    margin-top: 12px;
    line-height: normal;
}
[type="checkbox"] + label {
    padding-left: 16px;
    height: 25px;
    line-height: 21px;
    font-size: 13px;
    font-weight: normal;
}
[type="checkbox"] + label {
    position: relative;
   
    cursor: pointer;
    display: inline-block;
   
    
   
    -webkit-user-select: none;
    -moz-user-select: none;
    -khtml-user-select: none;
    -ms-user-select: none;
}
.direct-chat-msg:before, .direct-chat-msg:after {
		content: " ";
		display: table;
	}
	:after, :before {
		-webkit-box-sizing: border-box;
		-moz-box-sizing: border-box;
		box-sizing: border-box;
	}
	
	.direct-chat-msg:before, .direct-chat-msg:after {
		content: " ";
		display: table;
	}
	:after, :before {
		-webkit-box-sizing: border-box;
		-moz-box-sizing: border-box;
		box-sizing: border-box;
	}
	
	.direct-chat-messages, .direct-chat-contacts {
		-webkit-transition: -webkit-transform .5s ease-in-out;
		-moz-transition: -moz-transform .5s ease-in-out;
		-o-transition: -o-transform .5s ease-in-out;
		transition: transform .5s ease-in-out;
	}
	.direct-chat-messages {
		-webkit-transform: translate(0, 0);
		-ms-transform: translate(0, 0);
		-o-transform: translate(0, 0);
		transform: translate(0, 0);
		padding: 1px;
		height: auto 100%;
		overflow: auto;
	}
	
	.direct-chat-msg, .direct-chat-text {
		display: block;
	}	
	.direct-chat-info {
		display: block;
		margin-bottom: 2px;
		font-size: 12px;
	}
	
	.direct-chat-text:before {
		border-width: 8px !important;
		margin-top: 3px;
	}
	.direct-chat-text:before {
		position: absolute;
		right: 100%;		
		
		border-right-color: #d2d6de;
		content: ' ';
		height: 0;
		width: 0;
		pointer-events: none;
	}
	
	.direct-chat-text {
		display: block;
	}
	.direct-chat-text {
		border-radius: 5px;
		position: relative;
		padding: 5px 10px;
		background: #d2d6de;
		border: 1px solid #d2d6de;
		margin: 5px 0 0 5px;
		color: #444;
	}
	.direct-chat-warning .right>.direct-chat-text{
		background: #ddd;
		border-color: #ddd;
		color: #000;
	}
</style>

<div class="modal fade" role="dialog" id="confirm_save">
          <div class="modal-dialog" style="width:400px">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>
                <h4 class="modal-title"><strong>Proses Hasil Pengujian</strong></h4>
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
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>
                <h4 class="modal-title"><strong>Confirmation</strong></h4>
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

<div class="modal fade" role="dialog" id="confirm_appr">
          <div class="modal-dialog" style="width:370px">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>
                <h4 class="modal-title"><strong>Confirmation</strong></h4>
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
$id_pengajuan 			= !empty($pengajuan->id_pengajuan) ? (int)$pengajuan->id_pengajuan : 0;
$nama_kontak_pengusul 	= !empty($pengajuan->nama_kontak_pengusul) ? $pengajuan->nama_kontak_pengusul : '-';
$alamat_kontak_pengusul = !empty($pengajuan->alamat_kontak_pengusul) ? $pengajuan->alamat_kontak_pengusul : '-';
$hp_pengusul 			= !empty($pengajuan->hp_pengusul) ? $pengajuan->hp_pengusul : '-';
$email_pengusul 		= !empty($pengajuan->email_pengusul) ? $pengajuan->email_pengusul : '-';
$company_pengusul 		= !empty($pengajuan->company_pengusul) ? $pengajuan->company_pengusul : '-';
$alamat_company_pengusul 	= !empty($pengajuan->alamat_company_pengusul) ? $pengajuan->alamat_company_pengusul : '-';
$phone_company_pengusul 	= !empty($pengajuan->phone_company_pengusul) ? $pengajuan->phone_company_pengusul : '-';
$tgl_pengujian 			= !empty($pengajuan->tgl_pengujian) ? date('d-m-Y', strtotime($pengajuan->tgl_pengujian)) : '-';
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
$status 				= !empty($pengajuan->status) ? (int)$pengajuan->status : 0;
$id_satker 				= !empty($pengajuan->id_satker) ? (int)$pengajuan->id_satker : 0;
$jml_approver 			= !empty($pengajuan->jml_approver) ? (int)$pengajuan->jml_approver : 0;
$akses 					= Session::get('_AKSES');
$lunas 					= !empty($pengajuan->lunas) ? (int)$pengajuan->lunas : 0;

$updated_at 			= date("d-M-y H:i", strtotime($pengajuan->updated_at));
$role_urutan 			= DB::table('tbl_approval')->select('urutan')->where('id_jns_uji', $id_jenis_pengujian)->where('role_id', Session::get('_ROLEID'))->where('id_satker', $id_satker)->whereNull('deleted_at')->first();
$inbox					= DB::table('inbox')->where('id_pengajuan',$id_pengajuan)->where('approval_by', Auth::user()->id)->first();

$check = array('tbl_uji_kalibrasi.*', 'tbl_uji_parameter.*');
$selected_check = DB::table('tbl_uji_kalibrasi')
				->select($check)
				->leftJoin('tbl_uji_parameter','tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_uji_parameter.id_pengajuan')
				->where('tbl_uji_kalibrasi.id_pengajuan', $id_pengajuan)
				//->where('tbl_uji_parameter.id_analis', Auth::user()->id)
				->whereNull('tbl_uji_parameter.updated_by')
				->whereNull('deleted_at')->get();
?>
<div class='alert alert-info alert-dismissable' id="success-alert">
    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
    <div id="id_text"><b>Welcome</b></div>
</div>
 <div class="col-sm-7">
 <div class="box box-success">
 </div>

<div class="box-body">

<table  class="table table-bordered table-reponsive">
		
		<tr class="header_kolom">
			
			<th style="vertical-align: middle; text-align:center">PENGUJIAN</th>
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
			<tr style="vertical-align: middle;">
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
			
			<tr style="vertical-align:middle;">
			<td width="15%" align="right" class="form-control-label"><label>Nama Barang / Bahan</label> </td>
			<td width="2%" class="form-control-label"><label> :</label></td>
			<td class="form-control-label">
			<label style="color:#3A3838; font-weight:500;"><?php echo $sample_pengujian;?></label>            
			</td>          
			</tr>
			
			<tr style="vertical-align:middle;">
			<td width="15%" align="right" class="form-control-label"><label>Banyaknya</label> </td>
			<td width="2%" class="form-control-label"><label> :</label></td>
			<td class="form-control-label">
			<label style="color:#3A3838; font-weight:500;"><?php echo $qty_pengujian;?></label>            
			</td>           
			</tr>
			
			<tr style="vertical-align:middle;">
			<td width="15%" align="right" class="form-control-label"><label>Keterangan Lainnya</label> </td>
			<td width="2%" class="form-control-label"><label> :</label></td>
			<td class="form-control-label">
			<label style="color:#3A3838; font-weight:500;"><?php echo $ket_pengujian;?></label>            
			</td>         
			</tr>
			
			<tr style="vertical-align:middle;">
			<td width="15%" align="right" class="form-control-label"><label>Uraian mengenai pengujian</label> </td>
			<td width="2%" class="form-control-label"><label> :</label></td>
			<td class="form-control-label">
			<label style="color:#3A3838; font-weight:500;"><?php echo $uraian_pengujian;?></label>            
			</td>       
			</tr>
			
			</table>
			</td>

		</tr>
		@if(!empty($role_urutan))
        @if ($next_urutan == $role_urutan->urutan && $inbox->status < 3) 
		@if($selected_param->isNotEmpty())
		<tr class="header_kolom">
			<th style="vertical-align: middle; text-align:center">INPUT HASIL ANALISA </th>
		</tr>
		<tr>
			<td>
				<div class="row">
					<div class="col-md-12">
							<form role="form" id="form_users" autocomplete="off">
							{{ csrf_field() }}
									<input type="hidden" name="id_pengajuan" id="id_pengajuan" value="{{$pengajuan->id_pengajuan}}">
									<div class="row">
									<div class="col-md-12">
										<div class="form-group">
								   <table class="table table-responsive">
										@foreach($selected_param as $s)
										
										<tr>
										<td width="10%" class="form-control-label"><label></label></td>	
										<td width="22%" align="left" class="form-control-label"><?php $error_place = 'kriteria_'.$s->id.'_error';?>
											<label>{{$s->kriteria_uji}}</label><span class="label label-danger pull-right {{$error_place}}"></span></td>
										<td width="2%" class="form-control-label"><label> :</label></td>
										<td width="50%" class="form-control-label">
										<input type="text" id="hasil{{$s->id}}" name="hasil[{{$s->id_pengajuan}}][{{$s->id}}]" class="form-control" value="{{$s->hasil_analisa}}" required="">           
										</td>
										<td width="10%" class="form-control-label"><label></label></td>										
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
										<button class="btn btn-danger" id="draft"> Save Draft</button>
			                            <button class="btn btn-success" id="save">Simpan Hasil</button>										           
									</div>
								</div>
							</form>
						@endif
					</div>		
				</div>
			</td>
		</tr>
		@endif
@endif
		
	</table>
</div>
@if(!empty($role_urutan))
@if ($next_urutan == $role_urutan->urutan && $inbox->status < 3) 
@if($selected_param->isEmpty())	
<div class="box-footer" style="height:30px; float:right;">
	<button type="button" class="btn btn-danger btn_rej" style="margin-left:390px;"><i class="glyphicon glyphicon-remove"></i> Reject</button>
	<button type="button" class="btn btn-success btn_appr"><i class="fa fa-check"></i> Approve</button>	
</div>
@endif	
@endif
@endif

</div>

<div class="col-md-4">
 <div class="box box-success">
 	<div class="box-body">
 	<table  class="table table-reponsive">


	<tr class="header_kolom">
		
		<th style="vertical-align: middle; text-align:center"> STATUS APPROVAL  </th>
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
						echo	'<span class="text">'.$status_name.' : '.$ph1->name.'</span>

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
		<tr>
			<td>
				@if (Session::get('_WFTERIMA') > 0)
					@if($lunas == 0)
						<button type="button" class="btn btn-danger pull-right" id="bayar" style="margin-left:10px;">Terima Bayar</button>
					@endif
					<button type="button" class="btn btn-success pull-right" id="print">Print Form</button>
				@endif
				@if (Session::get('_WLHU') > 0)
					<button type="button" class="btn btn-success pull-right" id="printlhu">Print Hasil</button>
				@endif
			</td>
		</tr>
		
		
		
		
 	</div>
 </div>
 </div>

<script>
$('#draft').click(function(){
		var dt = $('#form_users').serialize();
		var url = "{{ URL('pengajuan/inputhasil/store') }}";
		$.ajax({
		data: dt,
		type:'POST',
		url : url,
		error:function(XMLHttpRequest){console.log(XMLHttpRequest)},
		success:function(response){
			if(response != 'taken'){
				
				$('#frm_user').modal('hide');
				$("#id_text").html('<b>Success,</b> Data telah disimpan');
				$("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
					$("#success-alert").alert('close');
					location.reload();
				});								
			}
		}
	});
});


$('#save').click(function(){		
   //  alert('demo');
	$('#confirm_save').modal({
		backdrop: 'static',
		keyboard: false
	});
	$("#confirm_save").modal('show');
	$('.yes_save').click(function(){		
		var dt = $('#form_users').serialize();
		var url = "{{ URL('pengajuan/inputhasil/proses') }}";
		$.ajax({
		data: dt,
		type:'POST',
		url : url,
		error:function(XMLHttpRequest){console.log(XMLHttpRequest)},
		success:function(response){		
			if(response != 'taken'){				
				 $('#confirm_save').modal('hide');
				$("#id_text").html('<b>Success,</b> Data telah disimpan');
				$("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
					$("#success-alert").alert('close');
					location.reload();
				});								
			}
		}
	});
});	
});



$("#success-alert").hide();

$('.btn_appr').click(function(){		
	$('#confirm_appr').modal({
		backdrop: 'static',
		keyboard: false
	});
	$("#confirm_appr").modal('show');
});




$('#btn_rej').click(function(){
	//alert('test');
	$('#confirm_rej').modal({
		backdrop: 'static',
		keyboard: false
	});
	$("#confirm_rej").modal('show');
	$('.yes_rej').click(function(){
	//alert('test');
	var id = <?php echo $id_pengajuan;?>;
	var nilai = 2;
	var urutan = <?php echo $next_urutan;?>;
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
	
	
	
});

</script>
@endsection
