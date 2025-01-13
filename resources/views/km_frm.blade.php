@extends('layouts/app')
@section('title','Knowledge Management')
@section('judul_utama','Knowledge Management')
@section('judul_sub','')
@section('isi')
<style type="text/css">
	.row * {
		box-sizing: border-box;
	}
	.kotak_judul {
		 border-bottom: 1px solid #fff; 
		 padding-bottom: 2px;
		 margin: 0;
	}
	.table > tbody > tr > td{
		vertical-align : middle;
	}
	.custom-file-input::-webkit-file-upload-button {
		visibility: hidden;
	}
	.custom-file-input::before {
	  content: 'Select File';
	  display: inline-block;
	  background: -webkit-linear-gradient(top, #f9f9f9, #e3e3e3);
	  border: 1px solid #999;
	  border-radius: 3px;
	  padding: 1px 4px;
	  outline: none;
	  white-space: nowrap;
	  -webkit-user-select: none;
	  cursor: pointer;
	  text-shadow: 1px 1px #fff;
	  font-weight: 700;  
	}
	.custom-file-input:hover::before {	 
	  color: #d3394c;
	}

	.custom-file-input:active::before {
	  background: -webkit-linear-gradient(top, #e3e3e3, #f9f9f9);
	  color: #d3394c;
	}

</style>
<?php
$tanggal = date('Y-m');
$id_km = isset($km->id_km) ? (int)$km->id_km : '';
$judul = isset($km->judul) ? ucwords($km->judul) : '';
$lampiran = isset($km->lampiran) ? ucwords($km->lampiran) : '';
$berita = isset($km->berita) ? $km->berita : '';
$tgl = isset($km->tgl) ? date('d-m-Y', strtotime($km->tgl)) : '';
$expired = isset($km->expired_at) ? date('d-m-Y', strtotime($km->expired_at)) : '';
$file_name = !empty($km->file_name) ? $km->file_name.' &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="#" id="'.$id_km.'" class="del_img" style="color:red; cursor: pointer;" title="Delete File"><i class="fa fa-trash-o"></i></a>' : '-';
$_kategori = isset($km->kategori) ? (int)$km->kategori : '';

?>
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
<div class="box box-success">

<div class="box-body">	
	<table  class="table table-bordered table-reponsive">
	<form name="frm_cat" id="frm_cat" method="post" enctype="multipart/form-data" accept-charset="utf-8" autocomplete="off">
		<tr class="header_kolom">
			{{ csrf_field() }}
			<th style="vertical-align: middle; text-align:center"> Knowledge Management  </th>
		</tr>
		<tr>
			
			<td> 
			<table class="table table-responsive">
			<tr style="vertical-align:middle;">
			<td width="13%"><b>Judul </b> </td>
			<td width="2%">:</td>
			<td>
            <input type="hidden" name="id_km" id="id_km" value="<?php echo $id_km;?>"  />
			<span class="label label-danger pull-right judul_error"></span>
			<input class="form-control" name="judul" id="judul" placeholder="Judul"  type="text" value="<?php echo $judul;?>">
			</td>
            <td width="8%" align="right"><b>Tanggal </b></td>
			<td width="2%">:</td>
            <td>
			<span class="label label-danger pull-right harga_error"></span>
			<input class="form-control tgl datepicker" name="tgl" id="tgl" placeholder="Tanggal"  type="text" value="<?php echo $tgl;?>" > 
			</td>	
            
			
			</tr>
            
            <tr style="vertical-align:middle;">
				<td><b>Kategori</b> </td><td width="2%">:</td>
				<td><span class="label label-danger pull-right kategori_error"></span>
					<select class="form-control" name="kategori" id="kategori" >
						<option value="">- Kategori -</option>
						<?php 
					  	if(!empty($kategori)){
							foreach($kategori as $l){
								if($_kategori == $l->id_kat){
									echo '<option value="'.$l->id_kat.'" selected>'.$l->nama_kat.'</option>';
								}else{
									echo '<option value="'.$l->id_kat.'">'.$l->nama_kat.'</option>';
								}
							}
						}
					  ?>
					</select>
				</td>
				<td width="8%" align="right"><b>Expired at </b></td>
				<td width="2%">:</td>
		        <td>
				<span class="label label-danger pull-right expired_error"></span>
				<input class="form-control tgl datepicker" name="tgl_exp" id="tgl_exp" placeholder="Expired at"  type="text" value="<?php echo $expired;?>" > 
				</td>
			</tr>		
            
			<tr>
			
			</tr>
			
			
			
			<tr><td><b>Berita</b></td><td width="2%">:</td><td colspan=4>
				<textarea name="berita" id="berita" class="form-control"  rows="5"><?php echo $berita;?></textarea>
			</td></tr>
			<tr><td><b>File</b></td><td width="2%">:</td><td colspan=4>
				<input type="file" style="width:97%;" name="userfile" id="userfile" accept="image/*,.pdf" />
			</td></tr>	
			<tr><td><b>Nama File</b></td><td width="2%">:</td><td colspan=4 id="file_name">
				<?php echo $file_name;?>
			</td></tr>	
			
			</table>
			</td>

		</tr>
	</table>
	
	</form>
	

</div>
<div class="box-footer" style="height:35px;">
	<div class="clearfix"></div>
	<div class="pull-right">
    	<a href="" > <button type="button" class="btn btn-danger"><i class="glyphicon glyphicon-remove"></i> Cancel</button></a>	
		
		<button type="button" class="btn btn-success btn_save"><i class="glyphicon glyphicon-ok"></i> Save</button>		
	</div>
</div>
</div>

<link href="{{url('assets/datetimepicker/jquery.datetimepicker.css')}}" rel="stylesheet" type="text/css" />
<script src="{{url('assets/datetimepicker/jquery.datetimepicker.js')}}"></script>
<script>
var date_now = '<?php echo date('d/m/Y');?>';
$('.del_img').click(function(){
	var val = $(this).get(0).id;
	$('#del_id').val(val);
	$('#confirm_del').modal({
		backdrop: 'static',
		keyboard: false
	});
	$("#confirm_del").modal('show');
});
$('.yes_del').click(function(){
	var id = $('#del_id').val();
	var url = "{{ URL('knowledge_management/hapus_img') }}";
	$.ajax({
		data : {id_user : id, _token: "{{ csrf_token() }}",},
		url : url,
		type : "POST",
		success:function(response){
			$('#confirm_del').modal('hide');
			('#file_name').text('-');		
		}
	});
	
});
$('.tgl').datetimepicker({
	dayOfWeekStart : 1,
	changeYear: false,
	timepicker:false,
	scrollInput:false,
	format:'d-m-Y',
	lang:'en',
	minDate: date_now	
});
$('.btn_save').click(function(){
	var judul = $('#judul').val();
	var kategori = $('#kategori').val();
	$('.judul_error').text('');
	$('.kategori_error').text('');
	if(judul <= 0 || judul == '') {
		$('.judul_error').text('Judul harus diisi');
		return false;
	}
	
	if(kategori <= 0 || kategori == '') {
		$('.kategori_error').text('Kategori harus dipilih');
		return false;
	}
	
	var url = "{{ URL('knowledge_management/store') }}";
	$('#frm_cat').attr('action', url);
	$('#frm_cat').submit();
 });

$('#userfile').change(function(e){
    var fileName = e.target.files[0].name;
    $('#file_name').text(fileName);
});
</script>
@endsection