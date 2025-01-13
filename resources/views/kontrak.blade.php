@extends('layouts/app')
@section('title','Provinsi')
@section('judul_utama','Provinsi')
@section('judul_sub','List')


@section('isi')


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
				{{ csrf_field() }}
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

<div class="modal fade" role="dialog" id="frm_user">
          <div class="modal-dialog" style="width:600px">
            <div class="modal-content">
              <div class="modal-header">
			   <h4 class="modal-title">Tambah Kontrak</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>
               
              </div>
			 
              <div class="modal-body" style="padding-bottom:2px;">
				
				<form role="form" id="form_users" autocomplete="off">
				{{ csrf_field() }}
                <!-- text input -->
				
				<div class="row">
				<div class="col-12">
			    <div class="form-group">
                  <label>Pelanggan</label><span class="label label-danger pull-right negara_error"></span>
                  <input type="text" class="form-control" name="kd_lg" id="kd_lg" value="" placeholder="Pelanggan" autocomplete="off" />
                  
                </div>
				</div>
				<div class="col-12">
				 <div class="form-group">
                  <label>Keterangan Kontrak</label><span class="label label-danger pull-right negara_error"></span>
                  <input type="text" class="form-control" name="kd_lg" id="kd_lg" value="" placeholder="Pelanggan" autocomplete="off" />
                  
                </div>
				</div>
				<div class="col-12">
				 <div class="form-group">
                  <label>Tgl Mulai</label><span class="label label-danger pull-right negara_error"></span>
                  <input type="text" class="form-control" name="kd_lg" id="kd_lg" value="" placeholder="Pelanggan" autocomplete="off" />
                  
                </div>
				</div>
				<div class="col-12">
				<div class="form-group">
                  <label>Tgl Selesai</label><span class="label label-danger pull-right negara_error"></span>
                  <input type="text" class="form-control" name="kd_lg" id="kd_lg" value="" placeholder="Pelanggan" autocomplete="off" />
                  
                </div>
				</div>
				<div class="col-12">
				<div class="form-group">
                  <label>Nilai</label><span class="label label-danger pull-right negara_error"></span>
                  <input type="text" class="form-control" name="kd_lg" id="kd_lg" value="" placeholder="Pelanggan" autocomplete="off" />
                  
                </div>
				 </div>
               
       			<div class="col-12">
				<div class="form-group">
                  <label>Lampiran</label><span class="label label-danger pull-right negara_error"></span>
                  <input type="file" class="form-control" name="file" id="file" value="" placeholder="Lampiran" autocomplete="off" accept=".jpeg, .png, .jpg, .pdf" />
                  
                </div>
				 </div>          
                </div>
				
				</form>

              </div>
              <div class="modal-footer" style="margin-top:1px;">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>               
                <button type="button" class="btn btn-success yes_save">Save</button>               
              </div>
            </div>
            <!-- /.modal-content -->
          </div>
          <!-- /.modal-dialog -->
</div>


 <div class="box box-success">
 <div class="box-header">
    
	<ol class="breadcrumb hide">
        <a href="#"><button class="btn btn-success add_user"><i class="fa fa-plus"></i> Tambah Kontrak</button></a>
      </ol>
</div>
<div class="card-body">
<div class='alert alert-info alert-dismissable' id="success-alert">
   
    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
    <div id="id_text"><b>Welcome</b></div>
</div>

	<table id="example88" class="table table-bordered table-striped">
		<thead><tr>
			<th style="text-align:center; width:4%">No.</th>
			<th style="text-align:center; width:10%">Pelanggan</th>
			<th style="text-align:center; width:10%">Keterangan Kontrak</th>
			<th style="text-align:center; width:10%">Tgl Mulai</th>
			<th style="text-align:center; width:10%">Tgl Selesai</th>
			<th style="text-align:center; width:10%">Keterangan Kontrak</th>
			<th style="text-align:center; width:10%">Lampiran</th>
			<th style="text-align:center; width:10%">Status</th>
			<th style="text-align:center; width:30%">Action</th>
		</tr>
		</thead>
		<tbody>
			<?php 
				$i =1;
				
				if(!empty($kontrak)){
					foreach($kontrak as $n){	
						$info = '';	
					
						$info = $n->id_negara.'Þ'.$n->kode_negara.'Þ'.$n->nama_negara;
						$view_sub = URL('provinsi/'.$n->kode_negara);				
						echo '<tr>';
						echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
						echo '<td style="vertical-align: middle;">Demo nama</td>';
						echo '<td style="vertical-align: middle;">'.$n->Keterangan_kontrak.'</td>';
                        echo '<td style="vertical-align: middle;">'.$n->tgl_mulai.'</td>';	
                        echo '<td style="vertical-align: middle;">'.$n->tgl_berakhir.'</td>';
                        echo '<td style="vertical-align: middle;">'.$n->nilai.'</td>';	
                        echo '<td style="vertical-align: middle;">'.$n->file.'</td>';
						echo '<td style="vertical-align: middle;">Aktif</td>';							
						
						echo '<td align="center" style="vertical-align: middle;">
						<a href="#" title="Edit" id="'.$info.'" class="edit_user"><button class="btn btn-xs btn-success"><i class="fa fa-edit"></i> Edit</button></a><a href="#" title="Delete" id="'.$n->id_negara.'" class="del_user"><button class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i> Delete</button></a></td>';
						echo '</tr>';
					}
				}
			?>
		</tbody>
	
	</table>
</div>

</div>

	
<script type="text/javascript">
$("#success-alert").hide();
$("input").attr("autocomplete", "off"); 
	
$('.del_user').click(function(){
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
	var url = "{{ URL('negara/hapus') }}";	
	$.ajax({
		data : {id_user : id, _token: "{{ csrf_token() }}",},
		url : url,
		type : "POST",
		success:function(response){
			$('#confirm_del').modal('hide');
			$("#id_text").html('<b>Success,</b> Data telah dihapus');
			$("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
				$("#success-alert").alert('close');
				location.reload();
			});			
		}
	});
	
});



$('.yes_save').click(function(){
	var id_negara	= $('#id_negara').val();
	var kode_negara = $('#kode_negara').val();
	var nama_negara = $('#negara').val();	
	$('.kode_negara_error').text('');
	$('.negara_error').text('');	
	
	if(kode_negara <= 0 || kode_negara == '') {
		$('.kode_negara_error').text('Kode Negara harus diisi');
		return false;
	}
	if(nama_negara <= 0 || nama_negara == '') {
		$('.negara_error').text('Nama Negara harus diisi');
		return false;
	}
	
	
	var dt = $('#form_users').serialize();
	var url = "{{ URL('negara/store') }}";
	
	$.ajax({
		data:dt,
		type:'POST',
		url : url,
		success:function(response){
			console.log(response);
			if(response == 'taken'){
				$('.kode_negara_error').text('Kode Negara sudah digunakan');
				return false;
			}
			if(response > 0){
				
				$('#frm_user').modal('hide');
				$("#id_text").html('<b>Success,</b> Data telah disimpan');
				$("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
					$("#success-alert").alert('close');
					location.reload();
				});								
			}
		}
	})
});

$('.add_user').click(function(){
	$('.kode_negara_error').text('');
	$('.negara_error').text('');	
	$('#id_negara').val('');
	$('#form_users').find("input[type=text], select").val("");
	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
	$('#frm_user').modal('show');
});
$(function() {               
    $('#example88').dataTable({});
});
$('.edit_user').click(function(){
	//alert('ddd');
	
	$('.kode_negara_error').text('');
	$('.negara_error').text('');	
	$('#form_users').find("input[type=text], select").val("");
	var val = $(this).get(0).id;
	var dt = val.split('Þ');
	$('#id_negara').val(dt[0]);
	$('#negara').val(dt[2]);
	$('#kode_negara').val(dt[1]);
	
	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
	$('#frm_user').modal('show');
});

</script>
@endsection