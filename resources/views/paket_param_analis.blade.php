@extends('layouts/app')
@section('title','Paket Param Analis')
@section('judul_utama','Paket Param Analis')
@section('judul_sub','List')


@section('isi')

<!-- Select2 -->
<link rel="stylesheet" href="{{url('lte/plugins/select2/css/select2.min.css')}}">
<link rel="stylesheet" href="{{url('lte/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css')}}">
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
			  <h4 class="modal-title"><strong>Konfirmasi</strong></h4>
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

<div class="modal fade" id="frm_user" role="dialog" style="overflow:hidden;">
		<div class="modal-dialog modal-xl">
			<div class="modal-content">
              <div class="modal-header">
               <h4 class="modal-title"><p id="title_frm"></p></h4>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>

              </div>

              <div class="modal-body" style="padding-bottom:2px;">
				<form role="form" id="form_users" autocomplete="off"  enctype="multipart/form-data">
				{{ csrf_field() }}
                <!-- text input -->

				<div class="row">

					<div class="form-group" style="width: 100%;">
					<label>Nama</label><span class="label label-danger pull-right nama_error"></span>
					<input type="text" class="form-control" name="nama" id="nama" value="" placeholder="Nama" autocomplete="off" />
					</div>

					<div class="form-group" style="width: 100%;">
						<label>Satuan Kerja</label><span class="label label-danger pull-right nama_satker_error"></span>
						<select class="form-control" name="id_satker" id="id_satker">
							<option value="" disabled selected>--Pilih Satuan Kerja--</option>
								@if(!empty($satker))
									@foreach($satker as $s)
										<option value="{{$s->id_satker}}">{{$s->kode_satker}} - {{$s->nama_satker}}</option>
									@endforeach
								@endif
						</select>
					</div>

					<div class="form-group" style="width: 100%;">
						<label>Kategori Peraturan</label><span class="label label-danger pull-right sample_uji_error"></span><br>
						<select name="kategori_peraturan" id="kategori_peraturan" class="form-control select2" data-dependent="kategori">
							@if(!empty($kategori_peraturan))
								<option selected value="">--Pilih Peraturan --</option>
								@foreach($kategori_peraturan as $l3)
									<option id="{{$l3->kode_peraturan}}" value="{{$l3->kode_peraturan}}">{{$l3->kode_peraturan}} | {{$l3->no_peraturan}}</option>
								@endforeach
							@endif
						</select>
					</div>

					<div class="form-group" style="width: 100%;">
						<label>Kategori Parameter</label><span class="label label-danger pull-right sample_uji_error"></span><br>
						<select name="kategori" id="kategori" class="form-control select2" data-dependent="parameter">
							<option value="" disabled selected>Pilih Kategori</option>
						</select>
		            </div>

					<div class="form-group" style="width: 100%;">		
						<label>Parameter</label><span class="label label-danger pull-right sample_uji_error"></span><br>
						<select name="parameter" id="parameter" class="form-control select2">
							<option value="" disabled selected>Pilih Parameter</option>
						</select>			 			 
		       		</div>

					<button type="button" class="btn btn-success" id="tbh_keterangan"><i class="fa fa-plus"></i></button>
					<div id="div_keterangan" class="form-group" style="width: 100%;"></div>

                </div>

				
			</div>
			<div class="modal-footer" style="margin-top:1px;">
				<input type="hidden" name="id" id="id">
				<input type="hidden" name="inc" id="inc" value="0">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success yes_save">Save</button>
			</div>
		</form>
		</div>
            <!-- /.modal-content -->
          </div>
          <!-- /.modal-dialog -->
</div>


 <div class="box box-success">
 <div class="box-header">
    <a href="#"><button class="btn btn-success add_user"><i class="fa fa-plus"></i> Add Paket Param Analis</button></a>

</div>
<div class="card-body">
<div class='alert alert-info alert-dismissable' id="success-alert" style="display: none;">

    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
    <div id="id_text"><b>Welcome</b></div>
</div>
	<div class="table-responsive">
	<table id="example88" class="table table-bordered table-striped" style="width: 100%;">
		<thead>
			<tr>			
			<th class="td-toggle-details border-0 bgc-white shadow-sm"></th>                 
			<th style="text-align:center; width:5%">No.</th>
			<th style="text-align:center; width:20%">Nama</th>
			<th style="text-align:center; width:15%">Satuan Kerja</th>
			<th style="text-align:center; width:15%">Parameter</th>
			<th style="text-align:center; width:15%">Keterangan</th>
			<th style="text-align:center; width:15%">Action</th>
		</tr>
		</thead>
		<tbody class="pos-rel">
			<?php
				$x =1;

				if(!empty($paket)){
					foreach($paket as $n){

						$ket = '<ul>';
						for ($i=0; $i < count(json_decode($n->keterangan)) ; $i++) { 

							$ket .= '<li>'.json_decode($n->keterangan)[$i].'</li>';
						}
						$ket .= '</ul>';
						$temp_ket = str_replace('"',"'",$n->keterangan);

						$info = $n->id.'Þ'.$n->nama.'Þ'.$n->id_satker.'Þ'.$n->param.'Þ'.$temp_ket.'Þ'.$n->kode_peraturan;

						echo '<tr>';
						echo '<td class="td-toggle-details pos-rel">
                       			<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
                      		</td>';
						echo '<td align="center" style="vertical-align: middle;">'.$x++.'.</td>';
						echo '<td style="vertical-align: middle;">'.$n->nama.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->nama_satker.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->ALIAS.'</td>'; 
						echo '<td style="vertical-align: middle;">'.$ket.'</td>';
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

</div>

<!-- Modal -->
<div class="modal fade" id="simbol" tabindex="-1" role="dialog" aria-labelledby="simbolLabel" aria-hidden="true">
  <div class="modal-dialog" role="document" >
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="simbolLabel">Simbol</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
		<div class="input-group">
			<input type="hidden" id="id_simbol" name="id_simbol" value="">
			@foreach($simbol as $row)
				<input type="button" onclick="simbol(this.value)" value="{{ $row->simbol }}">
			@endforeach
		</div>
      </div>
      <div class="modal-footer">
      </div>
    </div>
  </div>
</div>
<!-- Select2 -->
<script src="{{url('lte/plugins/select2/js/select2.full.min.js')}}"></script>
<script type="text/javascript">
$("#success-alert").hide();
$("input").attr("autocomplete", "off");

$('.select2').select2();

$(document).on('click', '.del_user', function (e) {
	e.preventDefault();
	e.stopPropagation();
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
	var url = "{{ URL('paket_param_analis/hapus') }}";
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
	var id	= $('#id').val();
	var nama = $('#nama').val();
	var id_satker = $('#id_satker').val();
	var parameter = $('#parameter').val();
	var keterangan = document.getElementsByName('keterangan[]');
	var tampung = "";
		for (var i = 0; i < keterangan.length; i++) {
			var a = keterangan[i];
			tampung = tampung + a.value + "Þ";
		}

	$('.nama_error').text('');
	$('.paket_error').text('');

	if(nama <= 0 || nama == '') {
		$('.nama_error').text('Nama harus diisi');
		return false;
	}

	var dt = $('#form_users').serialize();
	var url = "{{ URL('paket_param_analis/store') }}";

	$.ajax({
		data:{
        	"_token": "{{ csrf_token() }}",
			id : id,
			nama : nama,
			id_satker : id_satker,
			parameter : parameter,
			keterangan : tampung
		},
		type:'POST',
		url : url,
		success:function(response){
			if(response == 'taken'){
				$('.kode_lab_error').text('paket sudah digunakan');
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
	$('.kode_lab_error').text('');
	$('.nama_error').text('');
	$('.ket_error').text('');
	$('#id').val('');
	$('#form_users').find("input[type=text], select").val("");
	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
    $("#title_frm").text("Add Paket ");
	$('#frm_user').modal('show');
});
$(function() {
    $('#example88').dataTable({responsive: true});
});
$(document).on('click', '.edit_user', function (e) {
	e.preventDefault();
	e.stopPropagation();
	$('.kode_lab_error').text('');
	$('.nama_error').text('');
	$('#form_users').find("input[type=text], select").val("");
	var val = $(this).get(0).id;
	var dt = val.split('Þ');
	
	$('#id').val(dt[0]);
	$('#nama').val(dt[1]);
	$('#id_satker').val(dt[2]);
	
	$('#kategori_peraturan').val(dt[5]).trigger('change');
	kategori_peraturan(dt[3]);
	
	setTimeout(() => {
		keteranganss(dt[4]);
	}, 4000);

	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
    $("#title_frm").text("Edit Paket ");
	$('#frm_user').modal('show');
});

$('#kategori_peraturan').change(function(){
	if($(this).val()!=''){
		//alert('dev');
		var kode_peraturan 		= $(this).val();
		var _token				= $('input[name="_token"]').val();
		var dependent 			= $(this).data('dependent');
		var modul 				= '';

		$.ajax({
			url : "{{ route('kategori_fetch') }}",
			method: "POST",
			data: {kode_peraturan:kode_peraturan,modul:modul, _token:_token},
			success:function(response){
				$('#'+dependent).html(response);
			},
			error:function(XMLHttpRequest, textStatus, errorThrown){
				console.log(XMLHttpRequest);
			}
		});

	}
});

$('#kategori').change(function() {
	  var dependent 			= $(this).data('dependent');
      var kategori	= $("[name='kategori'] option:selected").val();
	  var sample	= $("[name='sample'] option:selected").val();
	  var _token				= $('input[name="_token"]').val();
	  if(sample == '' || sample == 0)
	  {
		alert('Pilih sample');
		return false;
	  }

	  $.ajax({
		url : "{{ url('getLayanansimponiPaket') }}",
		method: "POST",
		data: {kat:kategori,master:'master' , _token:_token},
		success:function(response){
			$('#'+dependent).html(response);
		},
		error:function(XMLHttpRequest, textStatus, errorThrown){
			console.log(XMLHttpRequest);
		}
	});

});

$('#tbh_keterangan').click(function(){
	const para = document.createElement("div");
	let nomerlur = $('#inc').val();
	var juml = parseInt(nomerlur) + parseInt(1);
	$('#inc').val(juml);

	var keterang = '<div class="col-md-8">';
		
	keterang +=' <div class="form-group"><label>Keterangan</label>	<input type="text" id="keterangan-'+juml+'" name="keterangan[]" class="form-control"></div> </div> <div class="col-md-4"><span class="input-group-btn"> <button type="button" class="btn btn-default" data-toggle="modal" data-target="#simbol" data-id="keterangan-'+juml+'">Simbol</button> </span> ';
			
	var incre = '<div class="row" id="tambah_ket_'+juml+'">';
	incre += keterang;
	incre += '<button class="btn btn-danger" type="button" onclick="myFunction('+juml+')"><i class="fa fa-times" aria-hidden="true"></i></button> </div></div>';
	html = incre.trim(); // Never return a space text node as a result
	para.innerHTML = html;	
	document.getElementById("div_keterangan").appendChild(para);	
});

function kategori_peraturan(param){
	var _token				= $('input[name="_token"]').val();
	$.ajax({
		url : "{{ route('kategori_fetch2single') }}",
		method: "POST",
		data: {param:param,modul:'', _token:_token},
		success:function(response){
			$('#kategori').val(response).trigger('change');
			
		},
		error:function(XMLHttpRequest, textStatus, errorThrown){
			console.log(XMLHttpRequest);
		}
	});
	setTimeout(() => {				
		$('#parameter').val(param).trigger('change');
	}, 3000);
}

function keteranganss(param){
	var tampung = JSON.stringify(param);
	var json = JSON.parse(tampung);
	var cut = json.substring(1, json.length-1);
	var remove = cut.replace(/'/g, '');
	var split = remove.split(',');

	const para = document.createElement("div");
	let nomerlur = $('#inc').val();
	var html = '';
	for (var i = 0; i < split.length; i++) {
		var juml = parseInt(nomerlur) + parseInt(1);
		$('#inc').val(juml);

		var keterang = '<div class="col-md-8">';			
		keterang +=' 		<div class="form-group"><label>Keterangan</label>	';
		keterang +=' 			<input type="text" id="keterangan-'+juml+'" name="keterangan[]" class="form-control" value="'+split[i]+'">';
		keterang +=' 		</div> ';
		keterang +='	</div> ';
		keterang +='	<div class="col-md-4"> ';
		keterang +='		<span class="input-group-btn"> ';
		keterang +='			<button type="button" class="btn btn-default" data-toggle="modal" data-target="#simbol" data-id="keterangan-'+juml+'">Simbol</button> ';
		keterang +='		</span> ';
				
		var incre = '<div class="row" id="tambah_ket_'+juml+'">';
		incre += keterang;
		incre += '<button class="btn btn-danger" type="button" onclick="myFunction('+juml+')"><i class="fa fa-times" aria-hidden="true"></i></button> </div></div>';
		html += incre.trim(); // Never return a space text node as a result
	}
		para.innerHTML = html;	
		document.getElementById("div_keterangan").appendChild(para);	
	
}

function myFunction(juml) {
	const element = document.getElementById("tambah_ket_"+juml);
  	element.remove()
}

$(document).ready(function() {
		$('#simbol').on('show.bs.modal', function (event) {
            var div = $(event.relatedTarget);
            var modal = $(this);
			modal.find('#id_simbol').val(div.data('id'));
        });
	});

function simbol(value) {
	var id = $('#id_simbol').val();
	var hasil = $('#'+id).val();
	var gabung = hasil+value;
	$('#'+id).val(gabung);
}

</script>
@endsection
