@extends('layouts/app')
@section('title','Master Parameter Uji')
@section('judul_utama','Parameter Uji')
@section('judul_sub','Kriteria')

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
          </div>
</div>

<div class="modal fade" role="dialog" id="frm_user">
    <div class="modal-dialog" style="width:600px">
        <div class="modal-content">
            <div class="modal-header">
			<h4 class="modal-title">Add Parameter Uji</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>
                
            </div>
			 
            <div class="modal-body" style="padding-bottom:2px;">
				
				<form role="form" id="form_users" autocomplete="off">
				{{ csrf_field() }}
                <!-- text input -->
				
				<div class="row">
					<input type="hidden" value="" name="id_parameter" id="id_parameter">
                	<div class="col-md-6">
                		<div class="form-group">
		                  <label>Laboratorium</label><span class="label label-danger pull-right lab_error"></span>
		                  <select class="form-control" name="id_lab" id="id_lab">
		                  	@if(!empty($lab))
		                  		@foreach($lab as $l)
		                  			<option value="{{$l->id_lab}}">{{$l->nama_lab}}</option>
		                  		@endforeach
		                  	@endif
		                  </select>
                		</div>
                	</div>

                	<div class="col-md-6">
                		<div class="form-group">
		                  <label>Kriteria Uji</label><span class="label label-danger pull-right kriteria_uji_error"></span>
		                  <input type="text" class="form-control" name="kriteria_uji" id="kriteria_uji" value="" placeholder="Kriteria Uji" autocomplete="off" />
		                </div>
                	</div>
            	</div>

            	<div class="row">
            		<div class="col-md-6">
            			<div class="form-group">
            				<label>Satuan</label><span class="label label-danger pull-right satuan_error"></span>
            				<input type="text" class="form-control" name="satuan" id="satuan" value="" placeholder="Satuan" autocomplete="off">
            			</div>
            		</div>

            		<div class="col-md-6">
            			<div class="form-group">
		                  <label>Metode Uji</label><span class="label label-danger pull-right metode_uji_error"></span>
		                  <input type="text" class="form-control" name="metode_uji" id="metode_uji" value="" placeholder="Metode Uji" autocomplete="off" />
		                </div>
            		</div>
            		
            	</div>

            	<div class="row">
            		<div class="col-md-6">
            			<div class="form-group">
		                  <label>Tarif per Kriteria Uji</label><span class="label label-danger pull-right tarif_error"></span>
		                  <input type="text" class="form-control" name="tarif_kriteria" id="tarif_kriteria" value="" placeholder="Tarif per Kriteria Uji" autocomplete="off" />
		                </div>
            		</div>

            		<div class="col-md-6">
            			<div class="form-group">
		                  <label>Alat Uji Utama</label><span class="label label-danger pull-right alat_uji_error"></span>
		                  <input type="text" class="form-control" name="alat_uji" id="alat_uji" value="" placeholder="Alat Uji Utama" autocomplete="off" />
		                </div>
            		</div>
            		
            	</div>

            	<div class="row">
            		<div class="col-md-6">
            			<div class="form-group">
                  				<label>Nama Analis</label><span class="label label-danger pull-right nama_analis_error"></span>
			                  	<select class="form-control" name="nama_analis" id="nama_analis">
			                  	@if(!empty($analis))
			                  		@foreach($analis as $a)
			                  			<option value="{{$a->id}}Þ{{$a->name}}">{{$a->name}}</option>
			                  		@endforeach
			                  	@endif
			                  	</select>
			            </div>
            		</div>

            		<div class="col-md-6">
            			<div class="form-group">
		                  <label>Wajib SNI</label><span class="label label-danger pull-right wajib_sni_error"></span>
		                  <select class="form-control" name="wajib_sni" id="wajib_sni">
		                  		<option value="Y">Ya</option>
		                  		<option value="N">Tidak</option>
		                  </select>
		                </div>
            		</div>

            	</div>

            	<div class="row">
            		<div class="col-md-6">
            			<div class="form-group">
				        	<label>Layanan</label><span class="label label-danger pull-right layanan_error"></span>
				            <select class="form-control" name="layanan" id="layanan">
				              	<option value="" disabled selected>--Pilih Layanan--</option>
				                  	@if(!empty($layanan))
				                  		@foreach($layanan as $l)
				                  			<option value="{{$l->id_layanan}}Þ{{$l->nama_layanan}}">{{$l->nama_layanan}}</option>
				                  		@endforeach
				                  	@endif
				            </select>
				        </div>
            		</div>
            		<div class="col-md-6">
            			<div class="form-group">
		                  <label>Tarif per Layanan</label><span class="label label-danger pull-right tarif_layanan_error"></span>
		                  <input type="text" class="form-control" name="tarif_layanan" id="tarif_layanan" value="" placeholder="Tarif per Layanan" autocomplete="off" />
		                </div>
            		</div>
            		
            	</div>

            	<div class="row">
            		<div class="col-md-6">
            			<div class="form-group">
            				<label>Baku Mutu</label><span class="label label-danger pull-right baku_error"></span>
            				<input type="text" class="form-control" name="baku_mutu" id="baku_mutu" value="" placeholder="Baku Mutu" autocomplete="off">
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
    <a href="#"><button class="btn btn-success add_user"><i class="fa fa-plus"></i> Add Parameter Uji</button></a>	
</div>

<div class="card-body">
<div class='alert alert-info alert-dismissable' id="success-alert">
   
    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>   
</div>

	<table id="example88" class="table table-bordered table-striped">
		<thead><tr>
			<th style="text-align:center; width:2%">No.</th>
			<th style="text-align:center; width:7%">Laboratorium</th>
			<th style="text-align:center; width:10%">Nama Layanan</th>
			<th style="text-align:center; width:7%">Kriteria Uji</th>
			<th style="text-align:center; width:7%">Satuan</th>
			<th style="text-align:center; width:10%">Tarif Kriteria Uji</th>
			<th style="text-align:center; width:10%">Alat Uji Utama</th>
			<th style="text-align:center; width:10%">Nama Analis</th>
			<th style="text-align:center; width:8%">Wajib SNI</th>
			
			<th style="text-align:center; width:10%">Tarif per Layanan</th>
			
			<th style="text-align:center; width:10%">Action</th>
		</tr>
		</thead>
		<tbody>
			<?php 
				$i =1;
				
				if(!empty($parameter)){
					foreach($parameter as $n){	
						$info = '';	
						$sni  = '';
						$info = $n->id.'Þ'.$n->kriteria_uji.'Þ'.$n->metode_uji.'Þ'.$n->tarif_kriteria_uji.'Þ'.$n->alat_uji_utama.'Þ'.$n->nama_analis.'Þ'.$n->wajib_sni.'Þ'.$n->id_layanan.'Þ'.$n->nama_layanan.'Þ'.$n->tarif_layanan.'Þ'.$n->id_analis.'Þ'.$n->id_lab;
						$sni = ($n->wajib_sni=='Y')? 'Ya': 'Tidak';			
						
						echo '<tr>';
						echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
						echo '<td style="vertical-align: middle;">'.$n->nama_lab.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->nama_layanan.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->kriteria_uji.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->satuan.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->tarif_kriteria_uji.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->alat_uji_utama.'</td>';								
						echo '<td style="vertical-align: middle;">'.$n->nama_analis.'</td>';									
						echo '<td style="vertical-align: middle; text-align: center">'.$sni.'</td>';						
						echo '<td style="vertical-align: middle;">'.$n->tarif_layanan.'</td>';
						echo '<td align="center" style="vertical-align: middle;">
						
			<a href="#" title="Edit" id="'.$info.'" class="edit_user"><button class="btn btn-xs btn-success"><i class="fa fa-edit"></i> Edit</button></a>
			<a href="#" title="Delete" id="'.$n->id.'" class="del_user"><button class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i> Delete</button></a></td>';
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
	var url = "{{ URL('parameter_uji/delete') }}";	
	$.ajax({
		data : {id_del : id, _token: "{{ csrf_token() }}",},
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
	var id				= $('#id_parameter').val();
	var kriteria_uji 	= $('#kriteria_uji').val();
	var metode_uji 		= $('#metode_uji').val();	
	$('.kriteria_uji_error').text('');
	$('.metode_uji_error').text('');	
	
	if(kriteria_uji <= 0 || kriteria_uji == '') {
		$('.kriteria_uji_error').text('Kriteria Pengujian harus diisi');
		return false;
	}
	if(metode_uji <= 0 || metode_uji == '') {
		$('.metode_uji_error').text('Metode Pengujian harus diisi');
		return false;
	}
	
	
	var dt = $('#form_users').serialize();
	var url = "{{ URL('parameter_uji') }}";
	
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
		},
		error:function(XMLHttpRequest){
			console.log(XMLHttpRequest);
		}
	})
});

$('.add_user').click(function(){
	$('.kriteria_uji_error').text('');
	$('.metode_uji_error').text('');	
	$('#id_parameter').val('');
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
	$('.kriteria_uji_error').text('');
	$('.metode_uji_error').text('');	
	$('#form_users').find("input[type=text], select").val("");
	var val = $(this).get(0).id;
	var dt = val.split('Þ');
	var layanan  = dt[7]+'Þ'+dt[8];
	var analis = dt[10]+'Þ'+dt[5];
	$('#id_parameter').val(dt[0]);
	$('#kriteria_uji').val(dt[1]);
	$('#metode_uji').val(dt[2]);
	$('#tarif_kriteria').val(dt[3]);
	$('#alat_uji').val(dt[4]);
	$('#nama_analis').val(analis);
	$('#wajib_sni').val(dt[6]);
	$('#layanan').val(layanan);
	$('#tarif_layanan').val(dt[9]);
	$('#id_lab').val(dt[11]);
	
	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
	$('#frm_user').modal('show');
});

</script>
@endsection