@extends('layouts/app')
@section('title','Data Invoice ')
@section('judul_utama','Data Invoice ')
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
	<div class="box-header">
	</div>
	<div class="card-body">
		<div class="table-responsive">
			<table id="tbl_invoice" class="table table-bordered table-striped" style="width: 100%;">
				<thead>
					<tr>           
						<th class="td-toggle-details border-0 bgc-white shadow-sm"></th>
						<th style="text-align:center; width:5%">No.</th>
						<th style="text-align:center; width:20%">No. Invoice </th>
						<th style="text-align:center; width:20%">No. Daftar</th>
						<th style="text-align:center; width:20%">Tanggal Invoice</th>
						<th style="text-align:center; width:20%">Status Paymen</th>
						<th style="text-align:center; width:20%">Pelanggan</th>
						<th style="text-align:center; width:20%">Alamat Pelanggan</th>
						<th style="text-align:center; width:20%">Aksi</th>
					</tr>
				</thead>
				<tbody class="pos-rel">
					@foreach($invoice as $key => $data)
						<tr>
							<td class="td-toggle-details pos-rel">
								<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
							</td>
							<td style="text-align:center;">{{ $key+1 }}</td>
							<td style="text-align:center;">{{ $data['no_inv'] }}</td>
							<td style="text-align:center;">{{ $data['no_daftar'] }}</td>
							<td style="text-align:center;">{{ $data['tgl_inv'] }}</td>
							<td style="text-align:center;">{{ $data['status_payment'] }}</td>
							<td style="text-align:center;">{{ $data['nama_pu'] }}</td>
							<td style="text-align:center;">{{ $data['alamat1'] }}, {{ $data['alamat2'] }}, {{ $data['alamat3'] }}</td>
							<td style="text-align:center;">
								<a href="{{ url('invoice/edit/'.$data->id) }}" class="btn btn-primary btn-sm">Edit</a>
								<a href="{{ url('invoice/delete/'.$data->id) }}" class="btn btn-danger btn-sm">Delete</a>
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
    $('#tbl_invoice').dataTable({responsive: true});
});


</script>
@endsection
