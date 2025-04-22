@extends('layouts/app')
@section('title','Paket Param ')
@section('judul_utama','Paket Param ')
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

<div class="modal fade" role="dialog" id="frm_user" style="overflow:hidden;">
          <div class="modal-dialog modal-xl modal-dialog-scrollable">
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

				
					<div id="div_param" class="form-group" style="width: 100%;">
						<div class="form-group">
							<label>Kategori Peraturan</label><span class="label label-danger pull-right sample_uji_error"></span>
							<!-- <select name="kategori_peraturan" id="kategori_peraturan" class="form-control" data-dependent="kategori_lvl1"> -->
							<select name="kategori_peraturan" id="kategori_peraturan" class="form-control select2" data-dependent="kategori">
									@if(!empty($kategori_peraturan))
										<option selected value="">--Pilih Peraturan --</option>
										@foreach($kategori_peraturan as $l3)
											<option id="{{$l3->kode_peraturan}}" value="{{$l3->kode_peraturan}}">{{$l3->kode_peraturan}} | {{$l3->no_peraturan}}</option>
										@endforeach
									@endif
							</select>
		                </div>

						<div class="form-group">
							<label>Kategori Parameter</label><span class="label label-danger pull-right sample_uji_error"></span>
							<select name="kategori" id="kategori" class="form-control select2">
									<option value="" disabled selected>Pilih Kategori</option>
							</select>
		                </div>

						<div class="form-group">
							<div class="form-group" id="showtableLayanan"></div>
		               </div>
					</div>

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
    <a href="#"><button class="btn btn-success add_user"><i class="fa fa-plus"></i> Add Paket Param </button></a>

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
			<th style="text-align:center; width:15%">Action</th>
		</tr>
		</thead>
		<tbody class="pos-rel">
			<?php
				$x =1;

				if(!empty($paket)){
					foreach($paket as $n){
						$deco = json_decode($n->param);
						$ket = '<ul>';

						if($n->param == 0){
							$ket .= '<li>Parameter Belum Dipilih</li>';
						}else{
							for ($i=0; $i < count($deco) ; $i++) { 
								$cek_data = DB::table('t_simponi')->where('id', $deco[$i])->first();
					
								$param2 = explode('|', $cek_data->ALIAS);
								
								   $jml = count($param2);
								if($jml == 4){
									$param = $param2[2].'->'.$param2[3];
								}elseif($jml == 3){
									$param = $param2[1].'->'.$param2[2];
								}elseif($jml == 2){
									$param = $param2[0].'->'.$param2[1];	
								}else{
									$param = $param2[3].'->'.$param2[4];
								}
								
								$ket .= '<li>'.$param.'</li>';
	
							}
						}
						$ket .= '</ul>';

						$info = $n->id.'Þ'.$n->nama.'Þ'.$n->id_satker;

						echo '<tr>';
						echo '<td class="td-toggle-details pos-rel">
                       			<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
                      		</td>';
						echo '<td align="center" style="vertical-align: middle;">'.$x++.'.</td>';
						echo '<td style="vertical-align: middle;">'.$n->nama.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->nama_satker.'</td>';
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


<!-- Select2 -->
<script src="{{url('lte/plugins/select2/js/select2.full.min.js')}}"></script>
<script type="text/javascript">
$("#success-alert").hide();
$("input").attr("autocomplete", "off");

$('.select2').select2();

_token = "{{ csrf_token() }}";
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
	var url = "{{ URL('paket_params/hapus') }}";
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
	var parameter = document.getElementsByName('parameter[]');
	// var tampung = "";
	// 	for (var i = 0; i < parameter.length; i++) {
	// 		var a = parameter[i];
	// 		tampung = tampung + a.value + "Þ";
	// 	}

	var i=1;
	tampung=[];
	dataTable = $("#example89").DataTable();
	dataTable.rows().nodes().to$().find('input[type="checkbox"]').each(function(){
		if(this.checked){
			tampung.push($(this).val());
			i++;
		}		
	})

	tampungnya = "";
	for(i=0;i<tampung.length;i++){
		if(tampungnya==""){
			tampungnya=tampung[i];
		}
		else{
			tampungnya+="##"+tampung[i];
		}
	}

	$('.nama_error').text('');
	$('.paket_error').text('');

	if(nama <= 0 || nama == '') {
		$('.nama_error').text('Nama harus diisi');
		return false;
	}

	var dt = $('#form_users').serialize();
	var url = "{{ URL('paket_params/store') }}";

	$.ajax({
		data:{
        	"_token": "{{ csrf_token() }}",
			id : id,
			nama : nama,
			id_satker : id_satker,
			parameter : tampungnya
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
$('.edit_user').click(function(){
	$('.kode_lab_error').text('');
	$('.nama_error').text('');
	$('#form_users').find("input[type=text], select").val("");
	var val = $(this).get(0).id;
	var dt = val.split('Þ');
	$('#id').val(dt[0]);
	$('#nama').val(dt[1]);
	$('#id_satker').val(dt[2]);
	
	$.ajax({
		url : "{{ url('paket_params/show') }}",
		type : "POST",
		data : {id:dt[0], _token: "{{ csrf_token() }}"},
		success:function(response){
			var data = JSON.parse(response);
			$('#kategori_peraturan').val(data[0].kode_peraturan).trigger('change');
			kategori_peraturan(data[0].id);
		}
	});

	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
    $("#title_frm").text("Edit Paket ");
	$('#frm_user').modal('show');
});





$('#kategori_peraturan').change(function(){
	var dependent 			= $(this).data('dependent');
	if($(this).val()!=''){
		//alert('dev');
		var kode_peraturan 		= $(this).val();
		var _token				= $('input[name="_token"]').val();

		$.ajax({
			url : "{{ route('kategori_fetch') }}",
			method: "POST",
			data: {kode_peraturan:kode_peraturan, _token: "{{ csrf_token() }}"},
			success:function(response){
				$('#'+dependent).html(response);
			},
			error:function(XMLHttpRequest, textStatus, errorThrown){
				console.log(XMLHttpRequest);
			}
		});

	}else{
		$('#'+dependent).empty();
		$("#showtableLayanan").empty();
	}
});

$('#kategori').change(function() {
      var kategori	= $("[name='kategori'] option:selected").val();
	  var sample	= $("[name='sample'] option:selected").val();
	  if(sample == '' || sample == 0)
	  {
	  alert('Pilih sample');
      return false;
	  }
	 // alert('demo');
	  var id = 0;
	//   var url = "{{ URL('parameteruji') }}/"+id+'/'+kategori+'/'+sample;
	//   window.location = url;
	//alert(kategori);
	readLayanan(id,kategori);

});

function readLayanan(id,kategori) {
	//alert('01');
	$("#showtableLayanan").empty();
	var url = "{{url('/getLayanansimponi')}}"+"/"+id+"/"+kategori;
	$.get(url, {}, function(data, status) {
		//alert(data);		
		$("#showtableLayanan").html(data);
		//console.log(data);
	});
}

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

function get_kategori(id, obj){

	var _token				= $('input[name="_token"]').val();
	var dependent 			= $(obj).data('dependent');
	var kategori			= obj.value;
	
	$.ajax({
		url : "{{ url('getLayanansimponiPaket') }}",
		method: "POST",
		data: {kat:kategori,master:'master' , _token:_token},
		success:function(response){
			$('#'+dependent+'-'+id).html(response);
		},
		error:function(XMLHttpRequest, textStatus, errorThrown){
			console.log(XMLHttpRequest);
		}
	});

}

function myFunction(juml) {
	const element = document.getElementById("tambah_ket_"+juml);
  	element.remove()
}

</script>
@endsection
