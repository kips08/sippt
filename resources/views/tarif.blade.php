@extends('layouts/app')
@section('title','Tarif')
@section('judul_utama','Manage Tarif')
@section('judul_sub','List')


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
	.box-header {
		color: #444;
		display: block;
		padding: 10px;
		position: relative;
	}
	.breadcrumb{
		float:right;
		background:transparent;
	}
</style>

<div class="modal fade" role="dialog" id="confirm_del">
          <div class="modal-dialog" style="width:400px">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
				<h4 class="modal-title"><strong>Confirmation</strong></h4>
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
          <div class="modal-dialog" style="width:400px">
            <div class="modal-content">
              <div class="modal-header">
			  <h4 class="modal-title">Add</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
				
                  <span aria-hidden="true">×</span></button>
                
              </div>
			 
              <div class="modal-body" style="padding-bottom:2px;">
				
				<form role="form" id="form_users" autocomplete="off">
				{{ csrf_field() }}
                <!-- text input -->
				
				<div class="row">
				<div class="form-group">
                  <label>Kode Level</label><span class="label label-danger pull-right kode_level_error"></span>
                  <input type="text" class="form-control" name="kode_level" id="kode_level" value="" placeholder="Kode Level" autocomplete="off" />
                  <input type="hidden" value="" name="id_tarif" id="id_tarif">
                </div>
               <div class="form-group">
                  <label>Satuan</label><span class="label label-danger pull-right satuan_error"></span>
                  <select class="form-control" name="satuan" id="satuan" >
					  <option value="">-- Pilih Satuan --</option>
					  <option value="IDR">IDR</option>
					  <option value="USD">USD</option>
				  </select>
                  
                </div>
               <div class="form-group">
                  <label>Jumlah Tarif</label><span class="label label-danger pull-right jml_tarif_error"></span>
                  <input type="text" class="form-control" name="jml_tarif" id="jml_tarif" value="" placeholder="Jumlah Tarif" autocomplete="off" />
                  
                </div>
			   <div class="form-group">
                  <label>Uraian</label><span class="label label-danger pull-right ket_error"></span>
                  <textarea name="ket" id="ket" class="form-control" style="width:100%;" rows="5"></textarea>
                  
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
    <a href="#"><button class="btn btn-success add_user"><i class="fa fa-plus"></i> Add</button></a>
	
</div>
<div class="card-body">
<div class='alert alert-info alert-dismissable' id="success-alert">
   
    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
    <div id="id_text"><b>Welcome</b></div>
</div>	
	<table id="example88" class="d-style w-100 table text-dark-m1 text-95 border-y-1 brc-black-tp11 collapsed dtr-table">
		<thead><tr>
		<th class="td-toggle-details border-0 bgc-white shadow-sm"></th>                 
			<th style="text-align:center; width:4%">No</th>			
			<th style="text-align:center; width:30%">Uraian</th>
			<th style="text-align:center; width:15%">Satuan</th>
			<th style="text-align:center; width:18%">Jumlah Tarif</th>			
            <th style="text-align:center; width:20%">Kode Tarif</th>	
		    <th style="text-align:center; width:20%">Simponi</th>	
			<th style="text-align:center; width:15%">Action</th>
		</tr>
		</thead>
		<tbody>
			<?php 
				$i =1;
				
				if(!empty($tarif)){
					foreach($tarif as $n){	
						$info = '';	
						$jml_tarif = !empty($n->jml_tarif) ? number_format($n->jml_tarif,0,',','.') : '';
						$info = $n->id_tarif.'Þ'.$n->kode_level.'Þ'.$n->satuan.'Þ'.$jml_tarif.'Þ'.$n->uraian;
								
						echo '<tr>';
						echo '<td class="td-toggle-details pos-rel">
                       			<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
                      		</td>';
						echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
						echo '<td style="vertical-align: middle;">'.$n->kode_level.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->uraian.'</td>';	
							echo '<td style="vertical-align: middle;">'.$n->satuan.'</td>';	
						echo '<td style="vertical-align: middle;">'.$jml_tarif.'</td>';
						echo '<td style="vertical-align: middle;">'.$jns_tarif.'</td>';
						echo '<td align="center" style="vertical-align: middle;">
						
			<a href="#" title="Edit" id="'.$info.'" class="edit_user"><button class="btn btn-xs btn-success"><i class="fa fa-edit"></i> Update Simponi</button></a>
			</a></td>';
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
	var url = "{{ URL('tarif_kemenkeu/hapus') }}";	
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
	var id_tarif	= $('#id_tarif').val();
	var kode_level = $('#kode_level').val();
	var satuan = $('#satuan').val();	
	var jml_tarif = $('#jml_tarif').val();	
	var uraian = $('#uraian').val();	
	$('.kode_level_error').text('');
	$('.satuan_error').text('');	
	$('.jml_tarif_error').text('');	
	$('.ket_error').text('');	
	
	if(kode_level <= 0 || kode_level == '') {
		$('.kode_level_error').text('Kode Level harus diisi');
		return false;
	}
	if(satuan <= 0 || satuan == '') {
		$('.satuan_error').text('Satuan harus dipilih');
		return false;
	}
	if(jml_tarif <= 0 || jml_tarif == '') {
		$('.jml_tarif_error').text('Jumlah Tarif harus diisi');
		return false;
	}
	
	var dt = $('#form_users').serialize();
	var url = "{{ URL('tarif_kemenkeu/store') }}";
	
	$.ajax({
		data:dt,
		type:'POST',
		url : url,
		success:function(response){
			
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
	$('.kode_level_error').text('');
	$('.satuan_error').text('');	
	$('.jml_tarif_error').text('');	
	$('.ket_error').text('');		
	$('#id_tarif').val('');
	$('#form_users').find("input[type=text], select").val("");
	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
	$('#frm_user').modal('show');
});
$(function() {               
    $('#example88').dataTable({responsive:true});
});
$('.edit_user').click(function(){
	$('.kode_level_error').text('');
	$('.satuan_error').text('');	
	$('.jml_tarif_error').text('');	
	$('.ket_error').text('');	
	$('#form_users').find("input[type=text], select").val("");
	var val = $(this).get(0).id;
	var dt = val.split('Þ');
	$('#id_tarif').val(dt[0]);
	$('#satuan').val(dt[2]);
	$('#kode_level').val(dt[1]);
	$('#jml_tarif').val(dt[3]);
	$('#uraian').val(dt[4]);
	
	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
	$('#frm_user').modal('show');
});
 $('#jml_tarif').keyup(function(event) {
  
  // format number
	$(this).val(function(index, value) {
		return value
		.replace(/\D/g, "")
		.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
	});
});
</script>
@endsection