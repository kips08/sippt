@extends('layouts/app')
@section('title','Kelola LSPro')
@section('judul_utama','Kelola LSPro')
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
                    <input type="hidden" value="" name="id_satker" id="id_satker">
					<div class="row">						
                		<div class="form-group">
                  			<label>Pilih Ruang Lingkup</label><span class="label label-danger pull-right satker_error">
                  			</span>
                  			<select name="ruang_lingkup" id="ruang_lingkup" class="form-control">
                  				@if($satker->isNotEmpty())
	                  				@foreach($satker as $s)
	                  					<option value="{{$s->id}}">{{$s->komoditi}}-{{$s->nomor_sni}} - {{$s->judul_sni}}</option>
	                  				@endforeach
	                  			@endif
                  			</select>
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
			<th style="text-align:center; width:30%">Kode Balai</th>
			<th style="text-align:center; width:30%">Nama Balai</th>
			<th style="text-align:center; width:15%">Ruang Lingkup</th>
			<th style="text-align:center; width:20%">Alamat</th>
			<th style="text-align:center; width:15%">Action</th>
		</tr>
		</thead>
		<tbody class="pos-rel">
			<?php
				$i =1;
				if($lspro->isNotEmpty()){
					foreach($lspro as $n){
						$info = '';
						$info = $n->id_satker.'Þ'.$n->lingkup;
						$lampiran = DB::table('tbl_lspro')    		       
    		            ->where('id',$n->lingkup)->first();
						echo '<tr>';
						echo '<td class="td-toggle-details pos-rel">
                       			<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
                      		</td>';
						echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
						echo '<td style="vertical-align: middle;">'.$n->kode_satker.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->nama_satker.'</td>';
						echo '<td style="vertical-align: middle;">'.$lampiran->judul_sni.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->alamat.'</td>';
						echo '<td align="center" style="vertical-align: middle;">
						<a href="#" title="Edit" id="'.$info.'" class="edit_user"><button class="btn btn-xs btn-success"><i class="fa fa-edit"></i> Edit</button></a>
			</td>';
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

$('.yes_save').click(function(){
	var id_satker 	= $('#id_satker').val();	
	var ruang_lingkup 	= $('#ruang_lingkup').val();

	var dt = $('#form_users').serialize();
	//alert(dt);
	var url = "{{ URL('data-LSPro/update') }}";
 
	$.ajax({
		data:dt,
		type:'POST',
		url : url,
		success:function(response){
			location.reload();				
			
		},
		error:function(XMLHttpRequest){
			console.log(XMLHttpRequest);
		}
	})
});

$('.add_user').click(function(){
	$('.id_satker').text('');	
	$('.satker_error').text('');
	$('#id_biaya').val('');
	$('#form_users').find("input[type=text], select").val("");
	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
    $("#title_frm").text("Add Ruang Lingkup");
	$('#frm_user').modal('show');
});
$(function() {
    $('#example88').dataTable({responsive: true});
});
$('.edit_user').click(function(){
	//alert('01');
	$('.id_satker').text('');
	$('#form_users').find("input[type=text], select").val("");
	var val = $(this).get(0).id;
	//alert(val);
	var dt = val.split('Þ');
	$('#id_satker').val(dt[0]);
	$('#ruang_lingkup').val(dt[1]);

	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
    $("#title_frm").text("Edit Ruang Lingkup");
	$('#frm_user').modal('show');
});

</script>
@endsection
