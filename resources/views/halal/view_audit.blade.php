@extends('layouts/app')
@section('title','Data Audit ')
@section('judul_utama','Data Audit ')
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
				<a class="nav-link active" data-toggle="tab" href="#home">Jadwal Audit</a>
			</li>
			<li class="nav-item">
				<a class="nav-link" data-toggle="tab" href="#auditor">List Auditor</a>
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
				@if(substr(Session::get('_LEVEL_NAME'),0,16) == "Customer Service")
					<button type="button" class="btn btn-success" id="btn_add_jadwal"><i class="fa fa-plus"></i></button>	
					<button type="button" class="btn btn-danger ml-3" id="btn_delete_jadwal"><i class="fa fa-trash"></i></button>	
				@endif
				<div class="table-responsive">
					<table id="tbl_jadwal" class="table table-bordered table-striped" style="width: 100%;">
						<thead>
							<tr>           
								<th style="text-align:center; width:5%"></th>
								<th style="text-align:center; width:5%">No.</th>
								<th style="text-align:center; width:20%">Jadwal Awal </th>
								<th style="text-align:center; width:20%">Jadwal Akhir </th>
								<th style="text-align:center; width:20%">Jumlah Hari</th>
							</tr>
						</thead>
						<tbody class="pos-rel">
							
						</tbody>

					</table>
				</div>
			</div>
			<div id="auditor" class="tab-pane fade">
				@if(substr(Session::get('_LEVEL_NAME'),0,16) == "Customer Service")
					<button type="button" class="btn btn-success" id="btn_add_audit"><i class="fa fa-plus"></i></button>	
					<button type="button" class="btn btn-danger ml-3" id="btn_delete_audit"><i class="fa fa-trash"></i></button>	
				@endif
				<div class="table-responsive">
					<table id="tbl_audit" class="table table-bordered table-striped" style="width: 100%;">
						<thead>
							<tr>           
								<th style="text-align:center; width:5%"></th>
								<th style="text-align:center; width:5%">No.</th>
								<th style="text-align:center; width:20%">Auditor</th>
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

<!-- Modal Tambah Jadwal -->
<div class="modal fade" id="jadwalModal" tabindex="-1" aria-labelledby="jadwalModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="jadwalModalLabel">Tambah Jadwal</h5>
		<button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">×</span>
		</button>
      </div>
      <div class="modal-body">
        <div class="form-group">
			<div class="row">
				<div class="col-md-12">
					<label for="">Jadwal Awal</label>
					<input type="date" class="form-control" id="">
				</div>
			</div>
			<div class="row">
				<div class="col-md-12">
					<label for="">Jadwal Akhir</label>
					<input type="date" class="form-control" id="">
				</div>
			</div>
			<div class="row">
				<div class="col-md-12">
					<label for="">Jumlah Hari</label>
					<input type="number" class="form-control" id="" readonly>
				</div>
			</div>
		</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Tambah Audit -->
<div class="modal fade" id="auditModal" tabindex="-1" aria-labelledby="auditModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="auditModalLabel">Tambah Auditor</h5>
		<button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">×</span>
		</button>
      </div>
      <div class="modal-body">
        <div class="form-group">
			<div class="row">
				<div class="col-md-12">
					<label for="">Auditor</label>
					<select name="" id="" class="form-control">
						<option value="">Pilih Auditor</option>
					</select>
				</div>
			</div>
		</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
$("#success-alert").hide();
$("input").attr("autocomplete", "off");


$(function() {
    $('#tbl_jadwal').dataTable({responsive: true});
    $('#tbl_audit').dataTable({responsive: true});
    $('#tbl_dokumen').dataTable({responsive: true});
    $('#tbl_produk').dataTable({responsive: true});
    $('#tbl_pabrik').dataTable({responsive: true});
});

$('#btn_add_jadwal').click(function(){
	$('#jadwalModal').modal({
		backdrop: 'static',
		keyboard: false
	});
	$('#jadwalModal').modal('show');
});

$('#btn_add_audit').click(function(){
	$('#auditModal').modal({
		backdrop: 'static',
		keyboard: false
	});
	$('#auditModal').modal('show');
});

</script>
@endsection
