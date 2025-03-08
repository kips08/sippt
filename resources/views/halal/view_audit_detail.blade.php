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
					<!-- <button type="button" class="btn btn-danger ml-3" id="btn_delete_jadwal"><i class="fa fa-trash"></i></button>	 -->
				@endif
				<div class="table-responsive">
					<table id="tbl_jadwal" class="table table-bordered table-striped" style="width: 100%;">
						<thead>
							<tr>           
								<th class="td-toggle-details border-0 bgc-white shadow-sm"></th> 
								<th style="text-align:center; width:5%">No.</th>
								<th style="text-align:center; width:20%">Jadwal Awal </th>
								<th style="text-align:center; width:20%">Jadwal Akhir </th>
								<th style="text-align:center; width:20%">Jumlah Hari</th>
								<th style="text-align:center; width:20%">Aksi</th>
							</tr>
						</thead>
						<tbody class="pos-rel">
							@foreach($jadwal_audit as $key => $value)
								<tr>
									<td class="td-toggle-details pos-rel">
										<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
									</td>
									<td style="text-align:center; width:5%">{{$key+1}}</td>
									<td style="text-align:center; width:20%">{{$value['jadwal_awal']}}</td>
									<td style="text-align:center; width:20%">{{$value['jadwal_akhir']}}</td>
									<td style="text-align:center; width:20%">{{$value['jml_hari']}}</td>
									<td style="text-align:center; width:20%">
										<a href="{{url('halal/audit/delete/'.$value['id_audit'])}}" class="btn btn-danger btn-sm" title="Delete" onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')"><i class="fa fa-trash"></i></a>
									</td>
								</tr>
							@endforeach
						</tbody>

					</table>
				</div>
			</div>
			<div id="auditor" class="tab-pane fade">
				@if(substr(Session::get('_LEVEL_NAME'),0,16) == "Customer Service")
					<button type="button" class="btn btn-success" id="btn_add_audit"><i class="fa fa-plus"></i></button>	
					<!-- <button type="button" class="btn btn-danger ml-3" id="btn_delete_audit"><i class="fa fa-trash"></i></button>	 -->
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
		<form action="{{url('halal/audit')}}" method="post">
			@csrf
			<div class="modal-body">
				<div class="form-group">
					<div class="row">
						<div class="col-md-12">
							<label for="">Jadwal Awal</label>
							<input type="date" class="form-control" id="jadwal_awal" name="jadwal_awal" onchange="hitungHari()">
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<label for="">Jadwal Akhir</label>
							<input type="date" class="form-control" id="jadwal_akhir" name="jadwal_akhir" onchange="hitungHari()">
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<label for="">Jumlah Hari</label>
							<input type="number" class="form-control" id="jml_hari" name="jml_hari" readonly>
						</div>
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

function hitungHari(){
	var jadwal_awal = $('#jadwal_awal').val();
	var jadwal_akhir = $('#jadwal_akhir').val();
	var date1 = new Date(jadwal_awal);
	var date2 = new Date(jadwal_akhir);
	var Difference_In_Time = date2.getTime() - date1.getTime();
	var Difference_In_Days = Difference_In_Time / (1000 * 3600 * 24);
	$('#jml_hari').val(Difference_In_Days);
}

</script>
@endsection
