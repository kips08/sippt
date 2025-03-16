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
					<th class="td-toggle-details border-0 bgc-white shadow-sm"></th>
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
					@foreach($list_data as $key => $row)
						<tr>
                       		<td class="td-toggle-details pos-rel">
								<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
							</td>
							<td style="text-align:center; width:5%">{{$key+1}}</td>
							<td style="text-align:center; width:20%">{{$row['id_reg']}}</td>
							<td style="text-align:center; width:20%">{{$row['nama_pu']}}</td>
							<td style="text-align:center; width:20%">{{$row['nama_pu_alt']}}</td>							
							<td style="text-align:center; width:20%">{{$row['no_daftar']}}</td>
							<td style="text-align:center; width:20%">{{$row['tgl_daftar']}}</td>
							<td style="text-align:center; width:20%">{{$row['nama_jenis_daftar']}}</td>
							<td style="text-align:center; width:20%">{{$row['nama_jenis_produk']}}</td>
							<td style="text-align:center; width:20%">{{$row['nama_status_reg']}}</td>							
							<td style="text-align:center; width:20%">{{$row['nama_jenis_usaha']}}</td>														
							<td style="text-align:center; width:15%">
								<a href="{{url('halal/laporan/detail/'.$row['id_reg'])}}" class="btn btn-primary btn-sm" title="Detail"><i class="fa fa-eye"></i></a>
							</td>
						</tr>
					@endforeach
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
