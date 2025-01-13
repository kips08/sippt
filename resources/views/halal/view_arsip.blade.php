@extends('layouts/app')
@section('title','Data Arsip ')
@section('judul_utama','Data Arsip ')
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
		<ul class="nav nav-tabs">
			<li class="nav-item ">
				<a class="nav-link active" data-toggle="tab" href="#home">List Arsip</a>
			</li>
			<li class="nav-item">
				<a class="nav-link" data-toggle="tab" href="#overview">Overview</a>
			</li>
			<li class="nav-item">
				<a class="nav-link" data-toggle="tab" href="#dokumen">Dokumen</a>
			</li>
			<li class="nav-item">
				<a class="nav-link" data-toggle="tab" href="#produk">Produk</a>
			</li>
			<li class="nav-item">
				<a class="nav-link" data-toggle="tab" href="#pabrik">Pabrik</a>
			</li>
		</ul>
		
		<div class="tab-content">
			<div id="home" class="tab-pane active">
				<div class="table-responsive">
					<table id="tbl_arsip" class="table table-bordered table-striped" style="width: 100%;">
						<thead>
							<tr>           
								<th style="text-align:center; width:5%">No.</th>
								<th style="text-align:center; width:20%">Arsip </th>
							</tr>
						</thead>
						<tbody class="pos-rel">
							
						</tbody>

					</table>
				</div>
			</div>
			<div id="overview" class="tab-pane fade">
				<table class="table">
					<tr>
						<td width="25%">NO. PENDAFTARAN</td>
						<td width="5%">:</td>
						<td width="70%"></td>
					</tr>
					<tr>
						<td>TANGGAL DAFTAR</td>
						<td>:</td>
						<td></td>
					</tr>
					<tr>
						<td>JENIS USAHA</td>
						<td>:</td>
						<td></td>
					</tr>
					<tr>
						<td>JENIS DAFTAR</td>
						<td>:</td>
						<td></td>
					</tr>
					<tr>
						<td>SKALA USAHA</td>
						<td>:</td>
						<td></td>
					</tr>
					<tr>
						<td>NAMA PJ</td>
						<td>:</td>
						<td></td>
					</tr>
					<tr>
						<td>TELP PJ</td>
						<td>:</td>
						<td></td>
					</tr>
					<tr>
						<td>EMAIL PJ</td>
						<td>:</td>
						<td></td>
					</tr>
					<tr>
						<td>JENIS PRODUK</td>
						<td>:</td>
						<td></td>
					</tr>
					<tr>
						<td>MERK DAGANG</td>
						<td>:</td>
						<td></td>
					</tr>
					<tr>
						<td>AREA PEMASARAN</td>
						<td>:</td>
						<td></td>
					</tr>
				</table>
			</div>
			<div id="dokumen" class="tab-pane fade">
				<div class="table-responsive">
					<table id="tbl_dokumen" class="table table-bordered table-striped" style="width: 100%;">
						<thead>
							<tr>           
								<th style="text-align:center; width:5%">No.</th>
								<th style="text-align:center; width:20%">Tipe Dokumen </th>
								<th style="text-align:center; width:20%">Keterangan</th>
								<th style="text-align:center; width:20%">Aksi</th>
							</tr>
						</thead>
						<tbody class="pos-rel">
							
						</tbody>

					</table>
				</div>
			</div>
			<div id="produk" class="tab-pane fade">
				<div class="table-responsive">
					<table id="tbl_produk" class="table table-bordered table-striped" style="width: 100%;">
						<thead>
							<tr>           
								<th style="text-align:center; width:5%">No.</th>
								<th style="text-align:center; width:20%">Nama Produk </th>
								<th style="text-align:center; width:20%">Foto Produk</th>
							</tr>
						</thead>
						<tbody class="pos-rel">
							
						</tbody>

					</table>
				</div>
			</div>
			<div id="pabrik" class="tab-pane fade">
				<div class="table-responsive">
					<table id="tbl_pabrik" class="table table-bordered table-striped" style="width: 100%;">
						<thead>
							<tr>           
								<th style="text-align:center; width:5%">No.</th>
								<th style="text-align:center; width:20%">Nama Pabrik </th>
								<th style="text-align:center; width:20%">Alamat</th>
								<th style="text-align:center; width:20%">Kode POS</th>
								<th style="text-align:center; width:20%">Status Milik</th>
								<th style="text-align:center; width:20%">Fasilitas ID</th>
							</tr>
						</thead>
						<tbody class="pos-rel">
							
						</tbody>

					</table>
				</div>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
$("#success-alert").hide();
$("input").attr("autocomplete", "off");


$(function() {
    $('#tbl_arsip').dataTable({responsive: true});
    $('#tbl_dokumen').dataTable({responsive: true});
    $('#tbl_produk').dataTable({responsive: true});
    $('#tbl_pabrik').dataTable({responsive: true});
});


</script>
@endsection
