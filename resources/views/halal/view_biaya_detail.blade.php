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
	<div class="box-header">
		@if (substr(Session::get('_LEVEL_NAME'),0,9) == 'Bendahara')
			<button class="btn btn-primary" id="btn_ajukan">Ajukan Permohonan</button>
		@endif
	</div>
	<div class="card-body">
		<ul class="nav nav-tabs">
			<li class="nav-item ">
				<a class="nav-link active" data-toggle="tab" href="#home">Biaya</a>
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
				@if (substr(Session::get('_LEVEL_NAME'),0,9) == 'Bendahara')
					<button type="button" class="btn btn-success" id="btn_add_biaya"><i class="fa fa-plus"></i></button>	
					<!-- <button type="button" class="btn btn-danger ml-3" id="btn_delete_biaya"><i class="fa fa-trash"></i></button>	 -->
				@endif
				<div class="table-responsive">
					<table id="tbl_biaya" class="table table-bordered table-striped" style="width: 100%;">
						<thead>
							<tr>           
								<th class="td-toggle-details border-0 bgc-white shadow-sm"></th>
								<th style="text-align:center; width:5%">No.</th>
								<th style="text-align:center; width:20%">Keterangan </th>
								<th style="text-align:center; width:20%">Jumlah </th>
								<th style="text-align:center; width:20%">Harga (Rp)</th>
								<th style="text-align:center; width:20%">Total Biaya (Rp) </th>
								<th style="text-align:center; width:20%">Aksi</th>
							</tr>
						</thead>
						<tbody class="pos-rel">
							@foreach($biaya as $key => $row)
								<tr>
									<td class="td-toggle-details pos-rel">
										<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
									</td>
									<td style="text-align:center; width:5%">{{ $key+1 }}</td>
									<td style="text-align:center; width:20%">{{ $row['keterangan'] }}</td>
									<td style="text-align:center; width:20%">{{ $row['qty'] }}</td>
									<td style="text-align:right; width:20%">{{ number_format($row['harga']) }}</td>
									<td style="text-align:right; width:20%">{{ number_format($row['total']) }}</td>
									<td style="text-align:center; width:20%">
										<a href="{{url('halal/biaya/delete/'.$row['id_biaya'])}}" class="btn btn-danger btn-sm" title="Delete" onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')"><i class="fa fa-trash"></i></a>
									</td>
								</tr>
							@endforeach
						</tbody>

					</table>
				</div>
			</div>
			<div id="overview" class="tab-pane fade">
				<table class="table">
					<tr>
						<td width="25%">NO. PENDAFTARAN</td>
						<td width="5%">:</td>
						<td width="70%">{{ $list_data['no_daftar'] }}</td>
					</tr>
					<tr>
						<td>TANGGAL DAFTAR</td>
						<td>:</td>
						<td>{{ $list_data['tgl_daftar'] }}</td>
					</tr>
					<tr>
						<td>JENIS USAHA</td>
						<td>:</td>
						<td>{{ $list_data['jenis_usaha'] }}</td>
					</tr>
					<tr>
						<td>JENIS DAFTAR</td>
						<td>:</td>
						<td>{{ $list_data['jenis_daftar'] }}</td>
					</tr>
					<tr>
						<td>SKALA USAHA</td>
						<td>:</td>
						<td>{{ $list_data['skala_usaha'] }}</td>
					</tr>
					<tr>
						<td>NAMA PJ</td>
						<td>:</td>
						<td>{{ $list_data['nama_pj'] }}</td>
					</tr>
					<tr>
						<td>TELP PJ</td>
						<td>:</td>
						<td>{{ $list_data['no_kontak_pj'] }}</td>
					</tr>
					<tr>
						<td>EMAIL PJ</td>
						<td>:</td>
						<td>{{ $list_data['email_pj'] }}</td>
					</tr>
					<tr>
						<td>JENIS PRODUK</td>
						<td>:</td>
						<td>{{ $list_data['jenis_produk'] }}</td>
					</tr>
					<tr>
						<td>MERK DAGANG</td>
						<td>:</td>
						<td>{{ $list_data['merek_dagang'] }}</td>
					</tr>
					<tr>
						<td>AREA PEMASARAN</td>
						<td>:</td>
						<td>{{ $list_data['area_pemasaran'] }}</td>
					</tr>
				</table>
			</div>
			<div id="dokumen" class="tab-pane fade">
				<div class="table-responsive">
					<table id="tbl_dokumen" class="table table-bordered table-striped" style="width: 100%;">
						<thead>
							<tr>           
								<th class="td-toggle-details border-0 bgc-white shadow-sm"></th>
								<th style="text-align:center; width:5%">No.</th>
								<th style="text-align:center; width:20%">Tipe Dokumen </th>
								<th style="text-align:center; width:20%">Keterangan</th>
								<th style="text-align:center; width:20%">Aksi</th>
							</tr>
						</thead>
						<tbody class="pos-rel">
							@foreach($documents as $key => $row)
								<tr>
									<td class="td-toggle-details pos-rel">
										<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
									</td>
									<td style="text-align:center; width:5%">{{ $key+1 }}</td>
									<td style="text-align:center; width:20%">{{ $row['tipe_dok'] }}</td>
									<td style="text-align:center; width:20%">{{ $row['ket_lainnya'] }}</td>
									<td style="text-align:center; width:20%">
										<a href="{{url('halal/download/'.$row['file_dok'])}}" class="btn btn-primary btn-sm" title="Download"><i class="fa fa-download"></i></a>
									</td>
								</tr>
							@endforeach
						</tbody>

					</table>
				</div>
			</div>
			<div id="produk" class="tab-pane fade">
				<div class="table-responsive">
					<table id="tbl_produk" class="table table-bordered table-striped" style="width: 100%;">
						<thead>
							<tr>          
								<th class="td-toggle-details border-0 bgc-white shadow-sm"></th> 
								<th style="text-align:center; width:5%">No.</th>
								<th style="text-align:center; width:20%">Nama Produk </th>
								<th style="text-align:center; width:20%">Foto Produk</th>
							</tr>
						</thead>
						<tbody class="pos-rel">
							@foreach($products as $key => $row)
								<tr>
									<td class="td-toggle-details pos-rel">
										<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
									</td>
									<td style="text-align:center; width:5%">{{ $key+1 }}</td>
									<td style="text-align:center; width:20%">{{ $row['reg_prod_name'] }}</td>
									<td style="text-align:center; width:20%">
										<img src="{{url('uploads/'.$row['foto_produk'])}}" width="100px" height="100px">
									</td>
								</tr>
							@endforeach
						</tbody>

					</table>
				</div>
			</div>
			<div id="pabrik" class="tab-pane fade">
				<div class="table-responsive">
					<table id="tbl_pabrik" class="table table-bordered table-striped" style="width: 100%;">
						<thead>
							<tr>           
								<th class="td-toggle-details border-0 bgc-white shadow-sm"></th> 
								<th style="text-align:center; width:5%">No.</th>
								<th style="text-align:center; width:20%">Nama Pabrik </th>
								<th style="text-align:center; width:20%">Alamat</th>
								<th style="text-align:center; width:20%">Kode POS</th>
								<th style="text-align:center; width:20%">Status Milik</th>
								<th style="text-align:center; width:20%">Fasilitas ID</th>
							</tr>
						</thead>
						<tbody class="pos-rel">
							@foreach($factories as $key => $row)
								<tr>
									<td class="td-toggle-details pos-rel">
										<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
									</td>
									<td style="text-align:center; width:5%">{{ $key+1 }}</td>
									<td style="text-align:center; width:20%">{{ $row['nama'] }}</td>
									<td style="text-align:center; width:20%">{{ $row['alamat'] }}</td>
									<td style="text-align:center; width:20%">{{ $row['kode_pos'] }}</td>
									<td style="text-align:center; width:20%">{{ $row['status_milik'] }}</td>
									<td style="text-align:center; width:20%">{{ $row['fasil_id'] }}</td>
								</tr>
							@endforeach
						</tbody>

					</table>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Modal Permohonan -->
<div class="modal fade" id="permohonanModal" aria-hidden="true" aria-labelledby="permohonanModalLabel" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="permohonanModalLabel">Permohonan</h5>
		<button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">×</span>
		</button>
      </div>
      <div class="modal-body">		
        <h1>Ajukan Permohonan ?</h1>
		<p>Ajukan ke tahap invoice permohoanan dengan no pengajuan ....</p>
      </div>
      <div class="modal-footer">
		<form method="post" action="{{url('halal/ajuan')}}">
			@csrf
			<input type="hidden" name="id_reg" value="{{ $list_data['id_reg'] }}">
			<button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
			<button type="submit" class="btn btn-success">Setuju</button>
		</form>
      </div>
    </div>
  </div>
</div>

<!-- Modal Tambah Biaya -->
<div class="modal fade" id="biayaModal" tabindex="-1" aria-labelledby="biayaModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="biayaModalLabel">Tambah Biaya</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<form id="form_biaya" method="post" action="{{url('halal/biaya')}}">
				@csrf
				<div class="modal-body">
					<div class="form-group">
						<div class="input-group mb-3">
							<input type="text" class="form-control" placeholder="Keterangan" id="Keterangan" name="keterangan">
						</div>
						<div class="input-group mb-3">
							<input type="text" class="form-control" placeholder="Jumlah" id="Jumlah" name="jumlah">
						</div>
						<div class="input-group mb-3">
							<input type="text" class="form-control" placeholder="Harga" id="Harga" name="biaya">
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<input type="hidden" name="id_reg" id="id_reg" value="{{ $list_data['id_reg'] }}">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
					<button type="submit" class="btn btn-primary">Save changes</button>
				</div>
			</form>
		</div>
	</div>
</div>

<script type="text/javascript">
$("#success-alert").hide();
$("input").attr("autocomplete", "off");


$(function() {
    $('#tbl_biaya').dataTable({responsive: true});
    $('#tbl_dokumen').dataTable({responsive: true});
    $('#tbl_produk').dataTable({responsive: true});
    $('#tbl_pabrik').dataTable({responsive: true});
});

$('#btn_add_biaya').click(function(){
	$('#biayaModal').modal({
		backdrop: 'static',
		keyboard: false
	});
	$('#biayaModal').modal('show');
});

$('#btn_ajukan').click(function(){
	$('#permohonanModal').modal({
		backdrop: 'static',
		keyboard: false
	});
	$('#permohonanModal').modal('show');
});


</script>
@endsection
