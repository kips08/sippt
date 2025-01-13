@extends('layouts/app')
@section('title','Parameter')
@section('judul_utama','Penilaian Parameter Konsultansi Uji')
@section('judul_sub','Pilih Pengajuan')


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
                  <span aria-hidden="true">×</span></button>
                <h4 class="modal-title"><strong>Confirmation</strong></h4>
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
          <div class="modal-dialog" style="width:800px">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>
                <h4 class="modal-title">Add Layanan</h4>
              </div>
			 
              <div class="modal-body" style="padding-bottom:2px;">
				<form role="form" id="form_users" autocomplete="off">
				{{ csrf_field() }}
                	
                	<div class="row">
						<div class="col-md-4">
							<select name="layanan" id="layanan" class="form-control layanan" data-dependent="kriteria_uji">
								@if(!empty($layanan))
								<option disabled selected value="">--Pilih Layanan--</option>
									@foreach($layanan as $l)
										<option id="{{$l->id_layanan}}" value="{{$l->id_layanan}}Þ{{$l->kode_layanan}}Þ{{$l->nama_layanan}}Þ{{$l->id_satker}}Þ{{$l->id_lab}}">{{$l->nama_lab}} | {{$l->nama_layanan}}</option>
									@endforeach
								@endif
							</select>
						</div>
						<div class="col-md-8">
							<select multiple name="kriteria_uji[]" id="kriteria_uji" class="form-control layanan">
								<option value="" disabled selected>-Pilih kriteria uji-</option>
							</select>
						</div>
					</div>
					<div class="row">
						<div class="form-group col-xs-4">
							<div class="form-line">
								<label class="form-control-label">Total</label>
								<input type="text" class="form-control" name="total" id="total" disabled>
							</div>
						</div>
					</div>
					<input type="hidden" name="id_pengajuan" id="id_pengajuan" value="">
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
 	@if (session('sukses'))
    <div class="alert alert-success">
        {{ session('sukses') }}
    </div>
	@endif
 <div class="box-header">
    
</div>
<div class="box-body">
<div class='alert alert-info alert-dismissable' id="success-alert">
   
    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
    <div id="id_text"><b>Welcome</b></div>
</div>

	<table id="example88" class="table table-bordered table-striped">
		<thead><tr>
			<th style="text-align:center; width:5%">No.</th>
			<th style="text-align:center; width:5%">ID Pengajuan</th>
			<th style="text-align:center; width:5%">Sample Uji</th>
			<th style="text-align:center; width:10%">Jenis Pengujian</th>
			<th style="text-align:center; width:10%">Tanggal Pengujian</th>
			<th style="text-align:center; width:10%">Uraian Pengujian</th>
			<th style="text-align:center; width:15%">Action</th>
		</tr>
		</thead>
		<tbody>
			<?php 
				$i =1;
				
				if(!empty($list)){
					foreach($list as $n){	
						$info = '';	
					
						$info = $n->id_pengajuan.'Þ'.$n->jns_pengujian.'Þ'.$n->nama_kontak_pengusul.'Þ'.$n->company_pengusul.'Þ'.$n->tgl_pengujian;
						$date = date_format(date_create($n->tgl_pengujian), "d-m-Y");			
						echo '<tr>';
						echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
						echo '<td style="vertical-align: middle; text-align: center;">'.$n->id_pengajuan.'</td>';
						echo '<td style="vertical-align: middle; text-align: center;">'.$n->sample_pengujian.'</td>';
						echo '<td style="vertical-align: middle; text-align: center;">'.$n->jns_pengujian.'</td>';	
						echo '<td style="vertical-align: middle; text-align: center;">'.$date.'</td>';	
						echo '<td style="vertical-align: middle;">'.$n->uraian_pengujian.'</td>';														
						echo '<td align="center" style="vertical-align: middle;">
						
			<a href="#" title="Edit" id="'.$info.'" class="edit_user" hidden><button class="btn btn-xs btn-success"><i class="fa fa-edit"></i> Edit</button></a>
			<a href="#" title="Parameter Konsultansi Parameter" class="add_param" id="'.$n->id_pengajuan.'"><button class="btn btn-xs btn-info"><i class="fa fa-bars"></i> Input Parameter Konsultansi</button></a></td>';
						echo '</tr>';
					}
				}
			?>
		</tbody>
	
	</table>
</div>

</div>
<script src="{{url('assets/theme_admin/js/plugins/datatables/jquery.dataTables.js')}}"></script>	
<script src="{{url('assets/theme_admin/js/plugins/datatables/dataTables.bootstrap.js')}}"></script>		

<script type="text/javascript">
$("#success-alert").hide();
$("input").attr("autocomplete", "off"); 
	

$('.add_param').click(function(){
	$('#form_users').find("input[type=text], select").val("");
	var _id = $(this).get(0).id;
	$("#id_pengajuan").val(_id);
	console.log(_id);
	var url = "{{ URL('pengajuan/inputhasil') }}"+'/'+_id;	
	$(location).attr('href', url);
});

$('.yes_del').click(function(){
	var id = $('#del_id').val();
	var url = "{{ URL('layanan/hapus') }}";	
	$.ajax({
		data : {id_layanan : id, _token: "{{ csrf_token() }}",},
		url : url,
		type : "POST",
		error:function(XMLHttpRequest){
			console.log(XMLHttpRequest);
		},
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
	var param_selected	= $('#kriteria_uji').val();
	var id_pengajuan	= $('#id_pengajuan').val();
	var dt = $('#form_users').serialize();
	var url = "{{ URL('pengajuan/list_pengajuan/store') }}";
	
	$.ajax({
		data: dt,
		type:'POST',
		url : url,
		error:function(XMLHttpRequest){console.log(XMLHttpRequest)},
		success:function(response){
			console.log(response);
			if(response != 'taken'){
				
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
	$('.kode_layanan_error').text('');
	$('.nama_layanan_error').text('');		
	$('#id_layanan').val('');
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

//pilih kriteria uji
$('#layanan').change(function(){
	if($(this).val()!=''){
		var type		= $(this).attr('id');
		var select 		= 'id_layanan';
		var val 		= $(this).val();
		var dependent 	= $(this).data('dependent');
		var _token		= $('input[name="_token"]').val();
		var value		= '';
		var dt 			= '';

		dt = val.split('Þ');
		value = dt[0];
		
		// if (type == 'satker') {
		// 	//alert(val.charAt(0));
			
		// 	value = '3';
		// }else if(type == 'layanan_l2'){
 	// 		value = dt[1].concat('_%');
		// }else{
		// 	value = dt[1].concat('___');
		// }

		$.ajax({
			url : "{{ route('layanan_fetch') }}",
			method: "POST",
			data: {select:select, value:value, type:type, dependent:dependent, _token:_token},
			success:function(response){
				$('#'+dependent).html(response);
			},
			error:function(XMLHttpRequest, textStatus, errorThrown){
				console.log(XMLHttpRequest);
			}
		});

	}
});
// hitung total tarif layanan
function calculateTarif(){
	// var data = $('.selectpicker').selectpicker('val');
	var data = $('#kriteria_uji').val();
	var total = 0;

	if (!data || !data.length) {
		total = 0;	
	}
	else{
		data.forEach(function(item){
			dt = item.split('Þ');
			total += parseInt(dt[1]);
		});
	}
	$('#total').val(total);
}
$('#kriteria_uji').change(calculateTarif);
calculateTarif();
</script>
@endsection