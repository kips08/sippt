@extends('layouts/app')
@section('title','Level')
@section('judul_utama','Level')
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
</style>
<?php
$tanggal = date('Y-m');

?>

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
	<div class="box-header">
		<a href="{{ URL('level/add') }}"><button class="btn btn-success add_user"><i class="fa fa-plus"></i> Add Level</button></a>
	</div>
	<div class="card-body">
		<div class='alert alert-info alert-dismissable' id="success-alert" style="display: none;">

			<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
			<div id="id_text"><b>Welcome</b></div>
		</div>
		<div class="table-responsive">
			<table id="example1" class="table table-bordered table-striped">
				<thead>
					<tr>
						<th class="td-toggle-details border-0 bgc-white shadow-sm"></th>
						<th style="text-align:center; width:5%">No.</th>
						<th style="text-align:center; width:40%">Nama Level</th>
						<th style="text-align:center; width:30%">Satuan Kerja</th>
						<th style="text-align:center; width:15%">Action</th>
					</tr>
				</thead>
				<tbody class="pos-rel">
					<?php
					$i = 1;
					if (!empty($level)) {
						$link = '';
						foreach ($level as $l) {
							$info = 0;
							$infoSatker = '';
							if (!empty($l->id_satker)) {
								$infoSatker = '(' . $l->id_satker . ') ' . $l->nama_satker;
							}
							echo '<tr>';
							echo '<td class="td-toggle-details pos-rel">
                       			<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
                      		</td>';
							echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
							echo '<td style="vertical-align: middle;">' . $l->nama_level . '</td>';
							echo '<td style="vertical-align: middle;">' . $infoSatker . '</td>';
							$link = URL('level/add/' . $l->id);
							echo '<td align="center" style="vertical-align: middle;">
			<a href="' . $link . '" title="Edit Level" class="edit_user"><button class="btn btn-xs btn-success"><i class="fa fa-edit"></i> Edit</button></a>
			<a href="#" title="Delete Level" id="' . $l->id . '" class="del_level"><button class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i> Delete</button></a>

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
	$('.del_level').click(function() {
		var val = $(this).get(0).id;
		$('#del_id').val(val);
		$('#confirm_del').modal({
			backdrop: 'static',
			keyboard: false
		});
		$("#confirm_del").modal('show');
	});
	$('.yes_del').click(function() {
		var id = $('#del_id').val();
		var url = "{{ URL('level/hapus') }}";
		$.ajax({
			data: {
				id_level: id,
				_token: "{{ csrf_token() }}",
			},
			url: url,
			type: "POST",
			success: function(response) {
				console.log(response);
				$('#confirm_del').modal('hide');
				$("#id_text").html('<b>Success,</b> Data level telah dihapus');
				$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
					$("#success-alert").alert('close');
					location.reload();
				});
			}
		});

	});


	$(document).ready(function(){
		$("#example1").dataTable({
			responsive: true
		});
	})

	
	// $('#example2').dataTable({
	//       "paging": true,
	//       "lengthChange": false,
	//       "searching": false,
	//       "ordering": true,
	//       "info": true,
	//       "autoWidth": false,
	//     });
</script>
@endsection