@extends('layouts/app')
@section('title','Jenis Pengujian')
@section('judul_utama','Jenis Pengujian')
@section('judul_sub','List')


@section('isi')

<div class="modal fade" role="dialog" id="confirm_del">
          <div class="modal-dialog" style="width:400px">
            <div class="modal-content">
              <div class="modal-header">
                <h4 class="modal-title"><strong>Konfirmasi</strong></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span>
                </button>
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

<div class="modal fade" role="dialog" id="frm_uji">
          <div class="modal-dialog" style="width:400px">
            <div class="modal-content">
              <div class="modal-header">
               <h4 class="modal-title"><p id="title_frm_uji"></p></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>

              </div>

              <div class="modal-body" style="padding-bottom:2px;">

				<form role="form" id="form_users" autocomplete="off">
				{{ csrf_field() }}
                <!-- text input -->

				<div class="row">
				 <input type="hidden" class="form-control" name="jns_uji" id="jns_uji" value="" placeholder="Jenis Pengujian" autocomplete="off" />
                  <input type="hidden" value="" name="id_uji" id="id_uji">
                  <input type="hidden" class="form-control" name="kode_uji" id="kode_uji" value="" placeholder="Kode Pengujian" autocomplete="off" />
             			
                  <div class="form-group">
					<label>Target</label><span class="label label-danger pull-right jns_kode_error"></span>
					<input type="text" class="form-control" name="target" id="target" value="" placeholder="Target tahun ini" autocomplete="off" />
                </div>	
				
				<div class="form-group">
					<label>Target API/UPLOAD</label><span class="label label-danger pull-right jns_kode_error"></span>
					<input type="text" class="form-control" name="target_external" id="target_external" value="" placeholder="Target tahun ini" autocomplete="off" />
                </div>	

				<div class="form-group">
					<label>Tahun</label><span class="label label-danger pull-right jns_kode_error"></span>
					<input type="text" class="form-control" name="tahun" id="tahun" value="" placeholder="Tahun ini" autocomplete="off" />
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

<!-- Modal -->
<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">List Target</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
		<div class="table-responsive">
			<table class="d-style w-100 table text-dark-m1 text-95 border-y-1 brc-black-tp11 collapsed dtr-table" id="list-target">
				<thead>
					<tr>
						<th>Tahun</th>
						<th>Target</th>
						<th>Target API/UPLOAD</th>
					</tr>
				</thead>
			</table>
		</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<div class="card-body">

<div class='alert alert-info alert-dismissable' id="success-alert">

    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
    <div id="id_text"><b>Welcome</b></div>
</div>
	<div class="table-responsive">

	<table id="example88" class="table table-bordered table-striped">
		<thead>
			<tr>
			<th class="td-toggle-details border-0 bgc-white shadow-sm"></th>                 
			<th>No.</th>
			<th>Kode Pengujian</th>
			<th>Jenis Pengujian</th>
			<th>Satker</th>
			<th>Jenis Tarif</th>
			<!-- <th>Target tahun berjalan</th>
			<th>Target tahun berjalan API/UPLOAD</th> -->

			<th style="text-align:center; width:35%">Action</th>
		</tr>
		</thead>
		<tbody class="pos-rel">
			<?php
				$i =1;

				if(!empty($jns_uji)){
					foreach($jns_uji as $n){
						$info = '';

						$info = $n->id_pengujian.'Þ'.$n->jns_pengujian.'Þ'.$n->id_satker.'Þ'.$n->kode_uji.'Þ'.$n->jns_tarif.'Þ'.$n->target.'Þ'.$n->target_external;
						$view_sub = URL('approval/'.$n->id_pengujian);
						echo '<tr>';
						echo '<td class="td-toggle-details pos-rel">
                       			<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
                      		</td>';
						echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
						echo '<td style="vertical-align: middle;">'.$n->kode_uji.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->jns_pengujian.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->nama_satker.'</td>';
						echo '<td style="vertical-align: middle;">'.$n->jns_tarif.'</td>';
						// echo '<td style="vertical-align: middle;">Rp.'.number_format($n->target,0,',','.').'<br></td>';
						// echo '<td style="vertical-align: middle;">Rp.'.number_format($n->target_external,0,',','.').'<br></td>';
						echo '<td align="center" style="vertical-align: middle;">
						<a href="'.$view_sub.'" title="View Approval"><button class="btn btn-xs btn-info"><i class="fa fa-bars"></i> View Approval</button></a>			
						<a href="#" title="Edit" id="' . $info . '" class="edit_user"><button class="btn btn-xs btn-success"><i class="fa fa-edit"></i> Target</button></a>
						<a href="#" title="Edit" id="' . $info . '" class="user"><button class="btn btn-xs btn-success"><i class="fa fa-list"></i> List Target</button></a>
		                </td>';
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
	var url = "{{ URL('jns_uji/hapus') }}";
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
	var id_uji	= $('#id_uji').val();

	var jns_uji = $('#jns_uji').val();
	var target = $('#target').val();
	var id_satker = $('#id_satker').val();
	var jenis_tarif = $('#Jenis_tarif').val();
	$('.jns_uji_error').text('');
	if(target <= 0 || target == '') {
		$('.jns_kode_error').text('isi Target');
		return false;
	}
	
	var dt = $('#form_users').serialize();
	var url = "{{ URL('jns_uji/storetarget') }}";

	$.ajax({
		data:dt,
		type:'POST',
		url : url,
		success:function(response){

			// if(response == 0){

				$('#frm_uji').modal('hide');
				$("#id_text").html('<b>Success,</b> Data telah disimpan');
				$("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
					$("#success-alert").alert('close');
					location.reload();
				});
			// }else{
			// 	$('#frm_uji').modal('hide');
			// 	$("#id_text").html('<b>Gagal,</b> Data gagal disimpan');
			// 	$("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
			// 		$("#success-alert").alert('close');
			// 		location.reload();
			// 	});
			// }
		}
	})
});

$('.add_user').click(function(){
	$('.jns_uji_error').text('');
	$('#id_uji').val('');
	$('#Jenis_tarif').val('');
	$('#form_users').find("input[type=text], select").val("");

	$('#frm_uji').modal({
		backdrop: 'static',
		keyboard: false
	});
    $("#title_frm_uji").text("Add Jenis Pengujian");
	$('#frm_uji').modal('show');
});
$(function() {
    $('#example88').dataTable({responsive: true});
});
$('.edit_user').click(function(){
	// debugger;
	$('.jns_uji_error').text('');
	$('#form_users').find("input[type=text], select").val("");
	var val = $(this).get(0).id;
	var dt = val.split('Þ');
	$('#id_uji').val(dt[0]);
	$('#jns_uji').val(dt[1]);
	$('#id_satker').val(dt[2]);
	$('#kode_uji').val(dt[3]);
	// $('#Jenis_tarif').val(dt[4]);
    // $('#target').val(dt[5]);	
    // $('#target_external').val(dt[6]);	
	$('#frm_uji').modal({
		backdrop: 'static',
		keyboard: false
	});
    $("#title_frm_uji").text("Target Tahun Berjalan");
	$('#frm_uji').modal('show');
});

$('.user').click(function(){
	// debugger;
	var val = $(this).get(0).id;
	var dt = val.split('Þ');

	$('#exampleModalCenter').modal('show');
	var urls = "{{ URL('jns_uji/listtarget') }}"+"/"+dt[0];
	$('#list-target').DataTable( {
		ajax: {
			url: urls,
			dataSrc: 'data'		
				
		},columns: [
				{data: 'tahun'},
				{data: 'target'},
				{data: 'target_external'}
		],
		"bDestroy": true
	});

});

</script>
@endsection
