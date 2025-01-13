@extends('layouts/app')
@section('title','Master LSPro')
@section('judul_utama','Master LSPro')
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

<div class="modal fade" role="dialog" id="frm_user">
          <div class="modal-dialog" style="width:400px">
            <div class="modal-content">
              <div class="modal-header">
             
              <h4 class="modal-title"><p id="title_frm"></p></h4>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>

              </div>

              <div class="modal-body" style="padding-bottom:2px;">

				<form role="form" id="form_users" autocomplete="off">
					{{ csrf_field() }}
                	<!-- text input -->

					<div class="row">
						<div class="form-group">
                  			<label>komoditi</label><span class="label label-danger pull-right biaya_error">
                  			</span>
                  			<input type="text" class="form-control" name="komoditi" id="komoditi" value="" placeholder="komoditi" autocomplete="off" />
                  			<input type="hidden" value="" name="id" id="id">
                		</div>

               			<div class="form-group">
                  			<label>nomor sni</label><span class="label label-danger pull-right nominal_error">
                  			</span>
                  			<input type="text" class="form-control" name="nomor_sni" id="nomor_sni" value="" placeholder="nomor sni" autocomplete="off" />
                		</div>
						
						<div class="form-group">
                  			<label>Judul sni</label><span class="label label-danger pull-right nominal_error">
                  			</span>
                  			<input type="text" class="form-control" name="judul_sni" id="judul_sni" value="" placeholder="judul sni" autocomplete="off" />
                		</div>
						
						<div class="form-group">
                  			<label>Sistem Sertifikasi</label><span class="label label-danger pull-right nominal_error">
                  			</span>
                  			<input type="text" class="form-control" name="sistem_sertifikasi" id="sistem_sertifikasi" value="" placeholder="Sistem Sertifikasi" autocomplete="off" />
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
    <a href="#"><button class="btn btn-success add_user"><i class="fa fa-plus"></i> Master LsPro</button></a>

</div>
<div class="card-body">
<div class='alert alert-info alert-dismissable' id="success-alert" style="display: none;">

    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
    <div id="id_text"><b>Welcome</b></div>
</div>
	<div class="table-responsive">
	<table id="example88" class="table table-bordered table-striped">
		<thead><tr>
		<th class="td-toggle-details border-0 bgc-white shadow-sm"></th>                 
			<th style="text-align:center; width:5%">No.</th>
			<th style="text-align:center; width:30%">Komoditi</th>
			<th style="text-align:center; width:30%">SNI</th>
			<th style="text-align:center; width:15%">Judul</th>
			<th style="text-align:center; width:20%">Sistem Sertifikasi</th>
			<th style="text-align:center; width:15%">Action</th>
		</tr>
		</thead>
		<tbody class="pos-rel">
			<?php
				$i =1;
				if($lspro->isNotEmpty()){
					foreach($lspro as $n){
						$info = '';

						$info = $n->id.'Þ'.$n->komoditi.'Þ'.$n->nomor_sni.'Þ'.$n->judul_sni.'Þ'.$n->sistem_sertifikasi;

						echo '<tr>';
						echo '<td class="td-toggle-details pos-rel">
                       			<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
                      		</td>';
						echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
						echo '<td style="vertical-align: middle;">'.$n->komoditi.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->nomor_sni.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->judul_sni.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->sistem_sertifikasi.'</td>';

						echo '<td align="center" style="vertical-align: middle;">

			    <a href="#" title="Edit" id="'.$info.'" class="edit_user"><button class="btn btn-xs btn-success"><i class="fa fa-edit"></i> Edit</button></a>
			<a href="#" title="Delete" id="'.$n->id_target.'" class="del_user"><button class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i> Delete</button></a></td>';
						echo '</tr>';
					}
				}
			?>
		</tbody>

	</table>
	</div>
	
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
	var url = "{{ URL('data-LSPro/delete') }}";
	$.ajax({
		data : {id : id, _token: "{{ csrf_token() }}",},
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
	var id 	= $('#id').val();
	var komoditi 	= $('#komoditi').val();
	var nomor_sni 	= $('#nomor_sni').val();
	var judul_sni 	= $('#judul_sni').val();
	var sistem_sertifikasi 	= $('#sistem_sertifikasi').val();


	var dt = $('#form_users').serialize();
	var url = "{{ URL('data-LSPro') }}";

	$.ajax({
		data:dt,
		type:'POST',
		url : url,
		success:function(response){
			console.log(response);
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
	$('.komoditi').text('');
	$('.nomor_sni').text('');
	$('.judul_sni').text('');
	$('.sistem_sertifikasi').text('');
	$('#form_users').find("input[type=text], select").val("");
	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
    $("#title_frm").text("Add LsPro");
	$('#frm_user').modal('show');
});
$(function() {
    $('#example88').dataTable({responsive: true});
});
$('.edit_user').click(function(){
	$('.biaya_error').text('');
	$('.nominal_error').text('');
	$('.satker_error').text('');
	$('#form_users').find("input[type=text], select").val("");
	var val = $(this).get(0).id;
	var dt = val.split('Þ');
	$('#id').val(dt[0]);
	
	$('#komoditi').val(dt[1]);
	$('#nomor_sni').val(dt[2]);
	$('#judul_sni').val(dt[3]);
	$('#sistem_sertifikasi').val(dt[4]);
	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
    $("#title_frm").text("Edit LsPro");
	$('#frm_user').modal('show');
});

</script>
@endsection
