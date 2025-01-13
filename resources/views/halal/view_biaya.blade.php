@extends('layouts/app')
@section('title','Data Permohonan Sihalal ')
@section('judul_utama','Data Permohonan Sihalal ')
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




<div class="box box-success">
	<div class="card-body">
		<div class="table-responsive">
			<table id="example88" class="table table-bordered table-striped" style="width: 100%;">
				<thead>
					<tr>           
					<th style="text-align:center; width:5%">No.</th>
					<th style="text-align:center; width:20%">ID Registrasi</th>
					<th style="text-align:center; width:20%">Nama Pelaku Usaha </th>
					<th style="text-align:center; width:20%">Bidang Pelaku Usaha</th>
					<th style="text-align:center; width:20%">No Daftar </th>
					<th style="text-align:center; width:20%">Tanggal Daftar </th>
					<th style="text-align:center; width:20%">Jenis Pendaftaran </th>
					<th style="text-align:center; width:20%">Jenis Produk </th>
					<th style="text-align:center; width:20%">Status Registrasi </th>
					<th style="text-align:center; width:20%">Jenis Usaha  </th>
					<th style="text-align:center; width:15%">Action</th>
				</tr>
				</thead>
				<tbody class="pos-rel">
					
				</tbody>

			</table>
		</div>
	</div>
</div>


<script type="text/javascript">
$("#success-alert").hide();
$("input").attr("autocomplete", "off");


$(function() {
    $('#example88').dataTable({responsive: true});
});


</script>
@endsection
