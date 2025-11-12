@extends('layouts/app')
@section('title','TTE ')
@section('judul_utama','TTE ')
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
	canvas {
		border: 1px solid #ccc;
		border-radius: 0.5rem;
		width: 100%;
		height: 150px;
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
			  <!-- <form action="" ></form> -->
				<form role="form" id="form_users" autocomplete="off"  enctype="multipart/form-data">
				{{ csrf_field() }}
                <!-- text input -->

				<div class="row">

               <!-- <div class="form-group" style="width: 100%;">
                  <label>Nama</label><span class="label label-danger pull-right nama_error"></span>
				  <select class="form-control" name="user_id" id="user_id">
		              	<option value="" disabled selected>--Pilih User--</option>
		                  	@if(!empty($users))
		                  		@foreach($users as $u)
		                  			<option value="{{$u->id}}">{{$u->name}}</option>
		                  		@endforeach
		                  	@endif
		            </select>
                  <input type="hidden" class="form-control" name="nama" id="nama" value="" placeholder="Nama" autocomplete="off" />
                </div> -->

               <!-- <div class="form-group" style="width: 100%;display:none;">
                  <label>NIP</label><span class="label label-danger pull-right nip_error"></span>
                  <input type="text" class="form-control" name="nip" id="nip" value="" placeholder="NIP" autocomplete="off" />
                </div> -->

                <!-- <div class="form-group">
		            <label>Satuan Kerja</label><span class="label label-danger pull-right nama_satker_error"></span>
		            <select class="form-control" name="id_satker" id="id_satker">
		              	<option value="" disabled selected>--Pilih Satuan Kerja--</option>
		                  	@if(!empty($satker))
		                  		@foreach($satker as $s)
		                  			<option value="{{$s->id_satker}}">{{$s->kode_satker}} - {{$s->nama_satker}}</option>
		                  		@endforeach
		                  	@endif
		            </select>
		        </div> -->

			   <div class="form-group" style="width: 100%;">
					<label>Passphrase</label><span class="label label-danger pull-right passphrase_error"></span>
						<div class="input-group mb-3">
						<input type="password" class="form-control" name="passphrase" id="passphrase" placeholder="Passphrase" autocomplete="off" >
						<span class="input-group-text"><i class="fa fa-eye"></i></span>
					</div>
	
                  <!-- <label>File</label><span class="label label-danger pull-right jabatan_inggris_error"></span>
                  <input type="file" class="form-control" name="file" id="file"/> -->

                  <!-- <label style="display:none">TTD</label><span class="label label-danger pull-right ttd_error"></span>
                  <canvas id="canvas" class="canvas" style="display:none"></canvas>
				  <button onclick="javascript:clearArea();return false;"class="btn btn-danger" id="clear" style="display:none">
						<span class="fas fa-eraser"></span>
						Clear
					</button> -->
                </div>

                </div>

				
			</div>
			<div class="modal-footer" style="margin-top:1px;">
				<input type="hidden" name="id" id="id">
                <!-- <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button> -->
                <!-- <button type="submit" class="btn btn-success">Kirim</button> -->
                <button type="button" class="btn btn-success yes_save">Kirim</button>
			</div>
		</form>
		</div>
            <!-- /.modal-content -->
          </div>
          <!-- /.modal-dialog -->
</div>

<div class="modal fade" role="dialog" id="frm_user_adendum">
          <div class="modal-dialog" style="width:400px">
            <div class="modal-content">
              <div class="modal-header">
               <h4 class="modal-title"><p id="title_frm_adendum"></p></h4>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>

              </div>

              <div class="modal-body" style="padding-bottom:2px;">
			  <!-- <form action="" ></form> -->
				<form role="form" id="form_users_adendum" autocomplete="off"  enctype="multipart/form-data">
				{{ csrf_field() }}
                <!-- text input -->

				<div class="row">

               <!-- <div class="form-group" style="width: 100%;">
                  <label>Nama</label><span class="label label-danger pull-right nama_error"></span>
				  <select class="form-control" name="user_id" id="user_id">
		              	<option value="" disabled selected>--Pilih User--</option>
		                  	@if(!empty($users))
		                  		@foreach($users as $u)
		                  			<option value="{{$u->id}}">{{$u->name}}</option>
		                  		@endforeach
		                  	@endif
		            </select>
                  <input type="hidden" class="form-control" name="nama" id="nama" value="" placeholder="Nama" autocomplete="off" />
                </div> -->

               <!-- <div class="form-group" style="width: 100%;display:none;">
                  <label>NIP</label><span class="label label-danger pull-right nip_error"></span>
                  <input type="text" class="form-control" name="nip" id="nip" value="" placeholder="NIP" autocomplete="off" />
                </div> -->

                <!-- <div class="form-group">
		            <label>Satuan Kerja</label><span class="label label-danger pull-right nama_satker_error"></span>
		            <select class="form-control" name="id_satker" id="id_satker">
		              	<option value="" disabled selected>--Pilih Satuan Kerja--</option>
		                  	@if(!empty($satker))
		                  		@foreach($satker as $s)
		                  			<option value="{{$s->id_satker}}">{{$s->kode_satker}} - {{$s->nama_satker}}</option>
		                  		@endforeach
		                  	@endif
		            </select>
		        </div> -->

			   <div class="form-group" style="width: 100%;">
					<label>Passphrase</label><span class="label label-danger pull-right passphrase_error"></span>
						<div class="input-group mb-3">
						<input type="password" class="form-control" name="passphrase" id="passphrase_adendum" placeholder="Passphrase" autocomplete="off" >
						<span class="input-group-text"><i class="fa fa-eye"></i></span>
					</div>
	
                  <!-- <label>File</label><span class="label label-danger pull-right jabatan_inggris_error"></span>
                  <input type="file" class="form-control" name="file" id="file"/> -->

                  <!-- <label style="display:none">TTD</label><span class="label label-danger pull-right ttd_error"></span>
                  <canvas id="canvas" class="canvas" style="display:none"></canvas>
				  <button onclick="javascript:clearArea();return false;"class="btn btn-danger" id="clear" style="display:none">
						<span class="fas fa-eraser"></span>
						Clear
					</button> -->
                </div>

                </div>

				
			</div>
			<div class="modal-footer" style="margin-top:1px;">
				<input type="hidden" name="id" id="id_adendum">
                <!-- <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button> -->
                <!-- <button type="submit" class="btn btn-success">Kirim</button> -->
                <button type="button" class="btn btn-success yes_save_adendum">Kirim</button>
			</div>
		</form>
		</div>
            <!-- /.modal-content -->
          </div>
          <!-- /.modal-dialog -->
</div>

<div class="modal fade" role="dialog" id="frm_user_kwitansi">
          <div class="modal-dialog" style="width:400px">
            <div class="modal-content">
              <div class="modal-header">
               <h4 class="modal-title"><p id="title_frm_kwitansi"></p></h4>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>

              </div>

              <div class="modal-body" style="padding-bottom:2px;">
			  <!-- <form action="" ></form> -->
				<form role="form" id="form_users_kwitansi" autocomplete="off"  enctype="multipart/form-data">
				{{ csrf_field() }}
                <!-- text input -->

				<div class="row">

               <!-- <div class="form-group" style="width: 100%;">
                  <label>Nama</label><span class="label label-danger pull-right nama_error"></span>
				  <select class="form-control" name="user_id" id="user_id">
		              	<option value="" disabled selected>--Pilih User--</option>
		                  	@if(!empty($users))
		                  		@foreach($users as $u)
		                  			<option value="{{$u->id}}">{{$u->name}}</option>
		                  		@endforeach
		                  	@endif
		            </select>
                  <input type="hidden" class="form-control" name="nama" id="nama" value="" placeholder="Nama" autocomplete="off" />
                </div> -->

               <!-- <div class="form-group" style="width: 100%;display:none;">
                  <label>NIP</label><span class="label label-danger pull-right nip_error"></span>
                  <input type="text" class="form-control" name="nip" id="nip" value="" placeholder="NIP" autocomplete="off" />
                </div> -->

                <!-- <div class="form-group">
		            <label>Satuan Kerja</label><span class="label label-danger pull-right nama_satker_error"></span>
		            <select class="form-control" name="id_satker" id="id_satker">
		              	<option value="" disabled selected>--Pilih Satuan Kerja--</option>
		                  	@if(!empty($satker))
		                  		@foreach($satker as $s)
		                  			<option value="{{$s->id_satker}}">{{$s->kode_satker}} - {{$s->nama_satker}}</option>
		                  		@endforeach
		                  	@endif
		            </select>
		        </div> -->

			   <div class="form-group" style="width: 100%;">
					<label>Passphrase</label><span class="label label-danger pull-right passphrase_error"></span>
						<div class="input-group mb-3">
						<input type="password" class="form-control" name="passphrase" id="passphrase_kwitansi" placeholder="Passphrase" autocomplete="off" >
						<span class="input-group-text"><i class="fa fa-eye"></i></span>
					</div>
	
                  <!-- <label>File</label><span class="label label-danger pull-right jabatan_inggris_error"></span>
                  <input type="file" class="form-control" name="file" id="file"/> -->

                  <!-- <label style="display:none">TTD</label><span class="label label-danger pull-right ttd_error"></span>
                  <canvas id="canvas" class="canvas" style="display:none"></canvas>
				  <button onclick="javascript:clearArea();return false;"class="btn btn-danger" id="clear" style="display:none">
						<span class="fas fa-eraser"></span>
						Clear
					</button> -->
                </div>

                </div>

				
			</div>
			<div class="modal-footer" style="margin-top:1px;">
				<input type="hidden" name="id" id="id_kwitansi">
                <!-- <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button> -->
                <!-- <button type="submit" class="btn btn-success">Kirim</button> -->
                <button type="button" class="btn btn-success yes_save_kwitansi">Kirim</button>
			</div>
		</form>
		</div>
            <!-- /.modal-content -->
          </div>
          <!-- /.modal-dialog -->
</div>

 <div class="box box-success">
 <div class="box-header">
    <!-- <a href="#"><button class="btn btn-success add_user"><i class="fa fa-plus"></i> Add ttd </button></a> -->

</div>
<div class="card-body">
<div class='alert alert-info alert-dismissable' id="success-alert" style="display: none;">

    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
    <div id="id_text"><b>Welcome</b></div>
</div>
		@if($akun == 'balai')
			<h1>TTE</h1>
			<div class="table-responsive">
				<table id="example88" class="table table-bordered table-striped" style="width: 100%;">
					<thead>
						<tr>			
							<th class="td-toggle-details border-0 bgc-white shadow-sm"></th>                 
							<th style="text-align:center; width:5%">No.</th>
							<th style="text-align:center; width:20%">Tanggal Order</th>
							<th style="text-align:center; width:20%">Tanggal TTE</th>
							<th style="text-align:center; width:20%">No Order</th>
							<th style="text-align:center; width:20%">Kode Sample</th>
							<th style="text-align:center; width:15%">Kode LHU</th>
							<th style="text-align:center; width:15%">Jenis Sample</th>
							<th style="text-align:center; width:15%">Keterangan</th>
							<th style="text-align:center; width:15%">File Asli</th>
							<th style="text-align:center; width:15%">File TTE</th>
							<th style="text-align:center; width:15%">Action</th>
						</tr>
					</thead>
					<tbody class="pos-rel">
						<?php
							$i =1;

							if(!empty($tte)){
								foreach($tte as $n){
									$info = '';

									$info = $n->id_sample;
									$tgl = isset($n->tgl_tte)?date('d-m-Y h:i:s',strtotime($n->tgl_tte)):'';
									$file = URL('LHU/ori/'.$n->lhu_original);
									$file_tte = URL('LHU/sign/'.$n->lhu_tte);

									// $filePath = base_path('LHU/sign/'.$n->lhu_tte);
									// $headers = get_headers($filePath, 1);
									
									// if (strpos($headers[0], '200') !== false) {
									// 	$filesize = $headers["Content-Length"];									
									// 	if ($filesize < 1048576) {
									// 		$rowColor = 'style="vertical-align: middle;background-color: yellow;"';
									// 	} else {
									// 		$rowColor = 'style="vertical-align: middle;"';
									// 	}
																				
									// } else {
									// 	// Jika file tidak ada, set warna default atau beri pesan kesalahan
									// 	$fileSize = 0;
									// 	$rowColor = 'style="vertical-align: middle;background-color: red;"';
									// }								

									// $ch = curl_init($filePath);
									// curl_setopt($ch, CURLOPT_NOBODY, true);  // Hanya mendapatkan header
									// curl_setopt($ch, CURLOPT_HEADER, true);
									// curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
									// curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);  // Jika URL redirect

									// $data = curl_exec($ch);
									// $filesize = curl_getinfo($ch, CURLINFO_CONTENT_LENGTH_DOWNLOAD);  // Mendapatkan ukuran file
									// $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
									// curl_close($ch);

									// if ($httpCode == 200) {
									// 	if ($filesize < 1048576) {
									// 		$rowColor = 'style="vertical-align: middle;background-color: yellow;"';
									// 	} else {
									// 		$rowColor = 'style="vertical-align: middle;"';
									// 	}
									// } else {
									// 	$rowColor = 'style="vertical-align: middle;background-color: red;"';
									// }

									
									$filePath = public_path('LHU/sign/'.$n->lhu_tte);
									if (File::exists($filePath)) {
										$fileSize = filesize($filePath); // Hanya jika file ada
										$isFileSmall = $fileSize < 1 * 50 * 1024; // Cek apakah ukuran file di bawah 1MB
										$rowColor = $isFileSmall ? 'style="vertical-align: middle;background-color: yellow;"' : 'style="vertical-align: middle;"';
									} else {
										// Jika file tidak ada, set warna default atau beri pesan kesalahan
										$fileSize = 0;
										$rowColor = 'style="vertical-align: middle;background-color: red;"';
									}

																	
									echo '<tr>';
									echo '<td class="td-toggle-details pos-rel">
											<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
										</td>';
									echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
									echo '<td style="vertical-align: middle;">'.date('d-m-Y h:i:s',strtotime($n->tgl_order)).'</td>';
									if($n->lhu_tte != null && $n->lhu_tte != ''){
										echo '<td style="vertical-align: middle;">'.$tgl.'</td>';
									}else{
										echo '<td style="vertical-align: middle;"></td>';
									}
									echo '<td style="vertical-align: middle;">'.$n->no_berita_acara.'</td>';
									echo '<td style="vertical-align: middle;">'.$n->kode_sample.'</td>';
									echo '<td style="vertical-align: middle;">'.$n->kode_lhu.'</td>';
									echo '<td style="vertical-align: middle;">'.$n->nama_bahan.'</td>'; //<img src="'.$n->ttd.'" alt="">
									echo '<td style="vertical-align: middle;">'.$n->ket_sample.'</td>'; //<img src="'.$n->ttd.'" alt="">
									echo '<td style="vertical-align: middle;"><a href="' . $file . '" target="_blank" >' . $n->kode_sample . ' </a></td>'; //<img src="'.$n->ttd.'" alt="">
									if($n->status_tte_kanan > 0 && $n->status_tte_kiri > 0){
										echo '<td '.$rowColor.'><a href="' . $file_tte . '" target="_blank" >' . $n->kode_sample . ' </a></td>'; //<img src="'.$n->ttd.'" alt="">
										if($fileSize == 0){
											echo '<td align="center" style="vertical-align: middle;"><a href="#" title="Edit" id="'.$info.'" class="edit_user" onClick="showModalAdendum(this)"><button class="btn btn-xs btn-success"><i class="fa fa-edit"></i>Signed</button></a></td>';
										}else{
											echo '<td align="center" style="vertical-align: middle;">Signed</td>';
										}
										echo '</tr>';
									}elseif($n->status_tte_kanan > 0){
										echo '<td '.$rowColor.'><a href="' . $file_tte . '" target="_blank" >' . $n->kode_sample . ' </a></td>'; //<img src="'.$n->ttd.'" alt="">
										if($fileSize == 0){
											echo '<td align="center" style="vertical-align: middle;"><a href="#" title="Edit" id="'.$info.'" class="edit_user" onClick="showModalAdendum(this)"><button class="btn btn-xs btn-success"><i class="fa fa-edit"></i>Signed</button></a></td>';
										}else{
											echo '<td align="center" style="vertical-align: middle;">Signed</td>';
										}
										echo '</tr>';
									}elseif($n->status_tte_kiri > 0) {
										echo '<td '.$rowColor.'><a href="' . $file_tte . '" target="_blank" >' . $n->kode_sample . ' </a></td>'; //<img src="'.$n->ttd.'" alt="">
										if($fileSize == 0){
											echo '<td align="center" style="vertical-align: middle;"><a href="#" title="Edit" id="'.$info.'" class="edit_user" onClick="showModalAdendum(this)"><button class="btn btn-xs btn-success"><i class="fa fa-edit"></i>Signed</button></a></td>';
										}else{
											echo '<td align="center" style="vertical-align: middle;">Signed</td>';
										}
										echo '</tr>';
									}else{
										echo '<td style="vertical-align: middle;"></td>'; //<img src="'.$n->ttd.'" alt="">
										echo '<td align="center" style="vertical-align: middle;"><a href="#" title="Edit" id="'.$info.'" class="edit_user" onClick="showModal(this)"><button class="btn btn-xs btn-success"><i class="fa fa-edit"></i>Signed</button></a></td>';
										echo '</tr>';
									}
								}
							}
						?>
					</tbody>

				</table>
			</div>

			<h1>TTE ADENDUM</h1>
			<div class="table-responsive">
				<table id="example89" class="table table-bordered table-striped" style="width: 100%;">
					<thead>
						<tr>			
							<th class="td-toggle-details border-0 bgc-white shadow-sm"></th>                 
							<th style="text-align:center; width:5%">No.</th>
							<th style="text-align:center; width:20%">Tanggal Order</th>
							<th style="text-align:center; width:20%">Tanggal TTE</th>
							<th style="text-align:center; width:20%">No Order</th>
							<th style="text-align:center; width:20%">Kode Sample</th>
							<th style="text-align:center; width:15%">Kode LHU</th>
							<th style="text-align:center; width:15%">Jenis Sample</th>
							<th style="text-align:center; width:15%">Keterangan</th>
							<th style="text-align:center; width:15%">File Asli</th>
							<th style="text-align:center; width:15%">File TTE</th>
							<th style="text-align:center; width:15%">Action</th>
						</tr>
					</thead>
					<tbody class="pos-rel">
						<?php
							$i =1;

							if(!empty($tte_adendum)){
								foreach($tte_adendum as $n){
									$info = '';

									$info = $n->id_sample;
									$tgl = isset($n->tgl_tte)?date('d-m-Y h:i:s',strtotime($n->tgl_tte)):'';
									$file = URL('LHU/ori/'.$n->lhu_original);
									$file_tte = URL('LHU/sign/'.$n->lhu_tte);

									$filePath = public_path('LHU/sign/'.$n->lhu_tte);
									if (File::exists($filePath)) {
										$fileSize = filesize($filePath); // Hanya jika file ada
										$isFileSmall = $fileSize < 1 * 50 * 1024; // Cek apakah ukuran file di bawah 1MB
										$rowColor = $isFileSmall ? 'style="vertical-align: middle;background-color: yellow;"' : 'style="vertical-align: middle;"';
									} else {
										// Jika file tidak ada, set warna default atau beri pesan kesalahan
										$fileSize = 0;
										$rowColor = 'style="vertical-align: middle;background-color: red;"';
									}

									echo '<tr>';
									echo '<td class="td-toggle-details pos-rel">
											<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
										</td>';
									echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
									echo '<td style="vertical-align: middle;">'.date('d-m-Y h:i:s',strtotime($n->tgl_order)).'</td>';
									if($n->lhu_tte != null && $n->lhu_tte != ''){
										echo '<td style="vertical-align: middle;">'.$tgl.'</td>';
									}else{
										echo '<td style="vertical-align: middle;"></td>';
									}
									echo '<td style="vertical-align: middle;">'.$n->no_berita_acara.'</td>';
									echo '<td style="vertical-align: middle;">'.$n->kode_sample.'</td>';
									echo '<td style="vertical-align: middle;">'.$n->kode_lhu.'</td>';
									echo '<td style="vertical-align: middle;">'.$n->nama_bahan.'</td>'; //<img src="'.$n->ttd.'" alt="">
									echo '<td style="vertical-align: middle;">'.$n->ket_sample.'</td>'; //<img src="'.$n->ttd.'" alt="">
									echo '<td style="vertical-align: middle;"><a href="' . $file . '" target="_blank" >' . $n->kode_sample . ' </a></td>'; //<img src="'.$n->ttd.'" alt="">
									if($n->status_tte_kanan > 0 && $n->status_tte_kiri > 0){
										echo '<td '.$rowColor.'><a href="' . $file_tte . '" target="_blank" >' . $n->kode_sample . ' </a></td>'; //<img src="'.$n->ttd.'" alt="">
										if($fileSize == 0){
											echo '<td align="center" style="vertical-align: middle;"><a href="#" title="Edit" id="'.$info.'" class="edit_user" onClick="showModalAdendum(this)"><button class="btn btn-xs btn-success"><i class="fa fa-edit"></i>Signed</button></a></td>';
										}else{
											echo '<td align="center" style="vertical-align: middle;">Signed</td>';
										}
										echo '</tr>';
									}elseif($n->status_tte_kanan > 0){
										echo '<td '.$rowColor.'><a href="' . $file_tte . '" target="_blank" >' . $n->kode_sample . ' </a></td>'; //<img src="'.$n->ttd.'" alt="">
										if($fileSize == 0){
											echo '<td align="center" style="vertical-align: middle;"><a href="#" title="Edit" id="'.$info.'" class="edit_user" onClick="showModalAdendum(this)"><button class="btn btn-xs btn-success"><i class="fa fa-edit"></i>Signed</button></a></td>';
										}else{
											echo '<td align="center" style="vertical-align: middle;">Signed</td>';
										}
										echo '</tr>';
									}elseif($n->status_tte_kiri > 0) {
										echo '<td '.$rowColor.'><a href="' . $file_tte . '" target="_blank" >' . $n->kode_sample . ' </a></td>'; //<img src="'.$n->ttd.'" alt="">
										if($fileSize == 0){
											echo '<td align="center" style="vertical-align: middle;"><a href="#" title="Edit" id="'.$info.'" class="edit_user" onClick="showModalAdendum(this)"><button class="btn btn-xs btn-success"><i class="fa fa-edit"></i>Signed</button></a></td>';
										}else{
											echo '<td align="center" style="vertical-align: middle;">Signed</td>';
										}
										echo '</tr>';
									}else{
										echo '<td style="vertical-align: middle;"></td>'; //<img src="'.$n->ttd.'" alt="">
										echo '<td align="center" style="vertical-align: middle;"><a href="#" title="Edit" id="'.$info.'" class="edit_user" onClick="showModalAdendum(this)"><button class="btn btn-xs btn-success"><i class="fa fa-edit"></i>Signed</button></a></td>';
										echo '</tr>';
									}
								}
							}
						?>
					</tbody>

				</table>
			</div>

			<h1>TTE Kwitansi</h1>
			<div class="table-responsive">
				<table id="example89" class="table table-bordered table-striped" style="width: 100%;">
					<thead>
						<tr>			
							<th class="td-toggle-details border-0 bgc-white shadow-sm"></th>                 
							<th style="text-align:center; width:5%">No.</th>
							<th style="text-align:center; width:20%">Tanggal Order</th>
							<th style="text-align:center; width:20%">Tanggal TTE</th>
							<th style="text-align:center; width:20%">No Order</th>
							<th style="text-align:center; width:20%">No Billing</th>
							<th style="text-align:center; width:15%">File Asli</th>
							<th style="text-align:center; width:15%">File TTE</th>
							<th style="text-align:center; width:15%">Action</th>
						</tr>
					</thead>
					<tbody class="pos-rel">
						<?php
							$i =1;

							if(!empty($tte_kwitansi)){
								foreach($tte_kwitansi as $n){
									$info = '';

									$info = $n->id_pengajuan;
									$tgl = isset($n->tgl_tte)?date('d-m-Y h:i:s',strtotime($n->tgl_tte)):'';
									$file = URL('LHU/ori/'.$n->file_kwitansi);
									$file_tte = URL('LHU/sign/'.$n->file_kwitansi);

									$filePath = public_path('LHU/sign/'.$n->file_kwitansi);
									if (File::exists($filePath)) {
										$fileSize = filesize($filePath); // Hanya jika file ada
										$isFileSmall = $fileSize < 1 * 50 * 1024; // Cek apakah ukuran file di bawah 1MB
										$rowColor = $isFileSmall ? 'style="vertical-align: middle;background-color: yellow;"' : 'style="vertical-align: middle;"';
									} else {
										// Jika file tidak ada, set warna default atau beri pesan kesalahan
										$fileSize = 0;
										$rowColor = 'style="vertical-align: middle;background-color: red;"';
									}

									echo '<tr>';
									echo '<td class="td-toggle-details pos-rel">
											<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
										</td>';
									echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
									echo '<td style="vertical-align: middle;">'.date('d-m-Y h:i:s',strtotime($n->tgl_order)).'</td>';
									if($n->file_kwitansi != null && $n->file_kwitansi != '' && $n->status_tte_kwitansi > 0){
										echo '<td style="vertical-align: middle;">'.$tgl.'</td>';
									}else{
										echo '<td style="vertical-align: middle;"></td>';
									}
									echo '<td style="vertical-align: middle;">'.$n->no_berita_acara.'</td>';
									echo '<td style="vertical-align: middle;">'.$n->no_billing.'</td>';
									echo '<td style="vertical-align: middle;"><a href="' . $file . '" target="_blank" >' . $n->no_billing . ' </a></td>'; //<img src="'.$n->ttd.'" alt="">
									if($n->status_tte_kwitansi > 0){
										echo '<td '.$rowColor.'><a href="' . $file_tte . '" target="_blank" >' . $n->no_billing . ' </a></td>'; //<img src="'.$n->ttd.'" alt="">
										if($fileSize == 0){
											echo '<td align="center" style="vertical-align: middle;"><a href="#" title="Edit" id="'.$info.'" class="edit_user" onClick="showModalKwitansi(this)"><button class="btn btn-xs btn-success"><i class="fa fa-edit"></i>Signed</button></a></td>';
										}else{
											echo '<td align="center" style="vertical-align: middle;">Signed</td>';
										}
										echo '</tr>';
									}else{
										echo '<td style="vertical-align: middle;"></td>'; //<img src="'.$n->ttd.'" alt="">
										echo '<td align="center" style="vertical-align: middle;"><a href="#" title="Edit" id="'.$info.'" class="edit_user" onClick="showModalKwitansi(this)"><button class="btn btn-xs btn-success"><i class="fa fa-edit"></i>Signed</button></a></td>';
										echo '</tr>';
									}
								}
							}
						?>
					</tbody>

				</table>
			</div>
		@else
			<div class="table-responsive">
				<table id="example88" class="table table-bordered table-striped" style="width: 100%;">
					<thead>
						<tr>			
						<th class="td-toggle-details border-0 bgc-white shadow-sm"></th>                 
						<th style="text-align:center; width:5%">No.</th>
						<th style="text-align:center; width:20%">Nama.</th>
						<th style="text-align:center; width:20%">Tanggal Order</th>
						<th style="text-align:center; width:20%">Tanggal Aksi</th>
						<th style="text-align:center; width:20%">Tanggal TTE</th>
						<th style="text-align:center; width:20%">No Order</th>
						<th style="text-align:center; width:20%">Kode Sample</th>
						<th style="text-align:center; width:15%">Kode LHU</th>
						<th style="text-align:center; width:15%">Jenis Sample</th>
						<th style="text-align:center; width:15%">Keterangan</th>
						<th style="text-align:center; width:15%">File Asli</th>
						<th style="text-align:center; width:15%">Status</th>
						<th style="text-align:center; width:15%">Deskripsi Status</th>
					</tr>
					</thead>
					<tbody class="pos-rel">
						<?php
							$i =1;

							if(!empty($tte)){
								foreach($tte as $n){
									$info = '';

									$info = $n->id_sample;
									$tgl = isset($n->tgl_tte)?date('d-m-Y h:i:s',strtotime($n->tgl_tte)):'';
									$file = URL('LHU/ori/'.$n->tte);

									echo '<tr>';
									echo '<td class="td-toggle-details pos-rel">
											<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
										</td>';
									echo '<td align="center" style="vertical-align: middle;">'.$i++.'.</td>';
									echo '<td style="vertical-align: middle;">'.$n->name.'</td>';
									echo '<td style="vertical-align: middle;">'.date('d-m-Y h:i:s',strtotime($n->tgl_order)).'</td>';
									echo '<td style="vertical-align: middle;">'.date('d-m-Y h:i:s',strtotime($n->created_at)).'</td>';
									echo '<td style="vertical-align: middle;">'.$tgl.'</td>';
									echo '<td style="vertical-align: middle;">'.$n->no_order.'</td>';
									echo '<td style="vertical-align: middle;">'.$n->kode_sample.'</td>';
									echo '<td style="vertical-align: middle;">'.$n->kode_lhu.'</td>';
									echo '<td style="vertical-align: middle;">'.$n->nama_bahan.'</td>'; //<img src="'.$n->ttd.'" alt="">
									echo '<td style="vertical-align: middle;">'.$n->ket_sample.'</td>'; //<img src="'.$n->ttd.'" alt="">
									echo '<td style="vertical-align: middle;"><a href="' . $file . '" target="_blank" >' . $n->kode_sample . ' </a></td>'; //<img src="'.$n->ttd.'" alt="">								
									echo '<td align="center" style="vertical-align: middle;">'.$n->status.'</td>';
									echo '<td align="center" style="vertical-align: middle;">'.$n->deskripsi.'</td>';
									echo '</tr>';
									
								}
							}
						?>
					</tbody>

				</table>
			</div>
		@endif
	
</div>

</div>


<script type="text/javascript">
$("#success-alert").hide();
$("input").attr("autocomplete", "off");

	// const canvas = document.getElementById('canvas');
	// const context = canvas.getContext('2d');
	// let isDrawing = false;
	// let x = 0;
	// let y = 0;
	// var offsetX;
	// var offsetY;

// function startup() {
//   canvas.addEventListener('touchstart', handleStart);
//   canvas.addEventListener('touchend', handleEnd);
//   canvas.addEventListener('touchcancel', handleCancel);
//   canvas.addEventListener('touchmove', handleMove);
//   canvas.addEventListener('mousedown', (e) => {
//     x = e.offsetX;
//     y = e.offsetY;
//     isDrawing = true;
//   });

//   canvas.addEventListener('mousemove', (e) => {
//     if (isDrawing) {
//       drawLine(context, x, y, e.offsetX, e.offsetY);
//       x = e.offsetX;
//       y = e.offsetY;
//     }
//   });

//   canvas.addEventListener('mouseup', (e) => {
//     if (isDrawing) {
//       drawLine(context, x, y, e.offsetX, e.offsetY);
//       x = 0;
//       y = 0;
//       isDrawing = false;
//     }
//   });
// }

// document.addEventListener("DOMContentLoaded", startup);

// const ongoingTouches = [];

// function handleStart(evt) {
//   evt.preventDefault();
//   const touches = evt.changedTouches;
//   offsetX = canvas.getBoundingClientRect().left;
//   offsetY = canvas.getBoundingClientRect().top;
//   for (let i = 0; i < touches.length; i++) {
//     ongoingTouches.push(copyTouch(touches[i]));
//   }
// }

// function handleMove(evt) {
//   evt.preventDefault();
//   const touches = evt.changedTouches;
//   for (let i = 0; i < touches.length; i++) {
//     const color = "black";
//     const idx = ongoingTouchIndexById(touches[i].identifier);
//     if (idx >= 0) {
//       context.beginPath();
//       context.moveTo(ongoingTouches[idx].clientX - offsetX, ongoingTouches[idx].clientY - offsetY);
//       context.lineTo(touches[i].clientX - offsetX, touches[i].clientY - offsetY);
//       context.lineWidth = 3;
//       context.strokeStyle = color;
//       context.lineJoin = "round";
//       context.closePath();
//       context.stroke();
//       ongoingTouches.splice(idx, 1, copyTouch(touches[i]));  // swap in the new touch record
//     }
//   }
// }

// function handleEnd(evt) {
//   evt.preventDefault();
//   const touches = evt.changedTouches;
//   for (let i = 0; i < touches.length; i++) {
//     const color = "black";
//     let idx = ongoingTouchIndexById(touches[i].identifier);
//     if (idx >= 0) {
//       context.lineWidth = 3;
//       context.fillStyle = color;
//       ongoingTouches.splice(idx, 1);  // remove it; we're done
//     }
//   }
// }

// function handleCancel(evt) {
//   evt.preventDefault();
//   const touches = evt.changedTouches;
//   for (let i = 0; i < touches.length; i++) {
//     let idx = ongoingTouchIndexById(touches[i].identifier);
//     ongoingTouches.splice(idx, 1);  // remove it; we're done
//   }
// }

// function copyTouch({ identifier, clientX, clientY }) {
//   return { identifier, clientX, clientY };
// }

// function ongoingTouchIndexById(idToFind) {
//   for (let i = 0; i < ongoingTouches.length; i++) {
//     const id = ongoingTouches[i].identifier;
//     if (id === idToFind) {
//       return i;
//     }
//   }
//   return -1;    // not found
// }

// function drawLine(context, x1, y1, x2, y2) {
//   context.beginPath();
//   context.strokeStyle = "black";
//   context.lineWidth = 3;
//   context.lineJoin = "round";
//   context.moveTo(x1, y1);
//   context.lineTo(x2, y2);
//   context.closePath();
//   context.stroke();
// }

// function clearArea() {
//     context.setTransform(1, 0, 0, 1, 0, 0);
//     context.clearRect(0, 0, context.canvas.width, context.canvas.height);
// }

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
	var url = "{{ URL('tte/hapus') }}";
	$.ajax({
		data : {id_del : id, _token: "{{ csrf_token() }}",},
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

$('#frm_user').on('hidden.bs.modal', function () {
	$('.yes_save').attr("disabled", false);
	$('.yes_save').text('Kirim');
})

function showAlert(type, title, message, reload = true) {
    Swal.fire({
        icon: type, // 'success' | 'error' | 'warning' | 'info'
        title: title,
        text: message,
        showConfirmButton: (type === 'error'),
        timer: (type === 'success') ? 2000 : undefined
    }).then(() => {
        if (reload) location.reload();
    });
}

$('.yes_save').click(function(){
	var id	= $('#id').val();
	var passphrase = $('#passphrase').val();

	$('.yes_save').attr("disabled", true);
	$('.yes_save').text('Loading...');
	// var nip = $('#nip').val();
	// var id_satker = $('#id_satker').val();
	// var jabatan = $('#jabatan').val();
	// var jabatan_inggris = $('#jabatan_inggris').val();
	// var user_id = $('#user_id').val();
	// var tte = canvas.toDataURL("image/png").replace("image/png", "image/octet-stream");
	
	$('.passphrase_error').text('');
	$('.tte_error').text('');

	if(passphrase <= 0 || passphrase == '') {
		$('.passphrase_error').text('passphrase harus diisi');
		return false;
	}

	var dt = $('#form_users').serialize();
	var url = "{{ URL('tte/store') }}";

	$.ajax({
		data:{
        	"_token": "{{ csrf_token() }}",
			id : id,
			passphrase : passphrase
			// nip : nip,
			// id_satker : id_satker,
			// jabatan : jabatan,
			// jabatan_inggris : jabatan_inggris,
			// user_id : user_id,
			// tte : tte
		},
		type:'POST',
		url : url,
		success:function(response){
			// console.log(response);
			$('#frm_user').modal('hide');

			if (response == 'taken') {
				showAlert('error', 'Gagal', 'Jaringan Atau Server Bermasalah');
			} else if (response == 'pass') {
				showAlert('error', 'Gagal', 'Passphrase Salah');
			} else if (response == 'nik') {
				showAlert('error', 'Gagal', 'Akun Tidak Terdaftar');
			} else if (response == 'file') {
				showAlert('error', 'Gagal', 'File Bermasalah');
			} else if (response == 'error') {
				showAlert('error', 'Gagal', 'Error');
			} else if (response == 'server') {
				showAlert('error', 'Gagal', 'Server BSRE Bermasalah');
			} else if (response == 'akun') {
				showAlert('error', 'Gagal', 'Akun Tidak Memiliki Sertifikat Aktif');
			} else if (response == 'sertifikat') {
				showAlert('error', 'Gagal', 'Status Sertifikat Anda Expired');
			} else {
				showAlert('success', 'Berhasil', 'Data telah disimpan');
			}
			// if(response > 0){

				
			// }
		},
		error: function(xhr, status, error) {
			$('#frm_user').modal('hide');
			showAlert('error', 'Gagal', 'Terjadi kesalahan: ' + error);
		}
	})
});

$('.fa-eye').click(function(){
    if('password' == $('#passphrase').attr('type') || 'password' == $('#passphrase_adendum').attr('type') || 'password' == $('#passphrase_kwitansi').attr('type')){
         $('#passphrase').prop('type', 'text');
         $('#passphrase_adendum').prop('type', 'text');
         $('#passphrase_kwitansi').prop('type', 'text');
    }else{
         $('#passphrase').prop('type', 'password');
         $('#passphrase_adendum').prop('type', 'password');
         $('#passphrase_kwitansi').prop('type', 'password');
    }
});

$('#frm_user_adendum').on('hidden.bs.modal', function () {
	$('.yes_save_adendum').attr("disabled", false);
	$('.yes_save_adendum').text('Kirim');
})

$('#frm_user_kwitansi').on('hidden.bs.modal', function () {
	$('.yes_save_kwitansi').attr("disabled", false);
	$('.yes_save_kwitansi').text('Kirim');
})

$('.yes_save_adendum').click(function(){
	var id	= $('#id_adendum').val();
	var passphrase = $('#passphrase_adendum').val();

	$('.yes_save_adendum').attr("disabled", true);
	$('.yes_save_adendum').text('Loading...');
	// var nip = $('#nip').val();
	// var id_satker = $('#id_satker').val();
	// var jabatan = $('#jabatan').val();
	// var jabatan_inggris = $('#jabatan_inggris').val();
	// var user_id = $('#user_id').val();
	// var tte = canvas.toDataURL("image/png").replace("image/png", "image/octet-stream");
	
	$('.passphrase_error').text('');
	$('.tte_error').text('');

	if(passphrase <= 0 || passphrase == '') {
		$('.passphrase_error').text('passphrase harus diisi');
		return false;
	}

	var dt = $('#form_users_adendum').serialize();
	var url = "{{ URL('tte/store_adendum') }}";

	$.ajax({
		data:{
        	"_token": "{{ csrf_token() }}",
			id : id,
			passphrase : passphrase
			// nip : nip,
			// id_satker : id_satker,
			// jabatan : jabatan,
			// jabatan_inggris : jabatan_inggris,
			// user_id : user_id,
			// tte : tte
		},
		type:'POST',
		url : url,
		success:function(response){
			// console.log(response);
			$('#frm_user').modal('hide');

			if (response == 'taken') {
				showAlert('error', 'Gagal', 'Jaringan Atau Server Bermasalah');
			} else if (response == 'pass') {
				showAlert('error', 'Gagal', 'Passphrase Salah');
			} else if (response == 'nik') {
				showAlert('error', 'Gagal', 'Akun Tidak Terdaftar');
			} else if (response == 'file') {
				showAlert('error', 'Gagal', 'File Bermasalah');
			} else if (response == 'error') {
				showAlert('error', 'Gagal', 'Error');
			} else if (response == 'server') {
				showAlert('error', 'Gagal', 'Server BSRE Bermasalah');
			} else if (response == 'akun') {
				showAlert('error', 'Gagal', 'Akun Tidak Memiliki Sertifikat Aktif');
			} else if (response == 'sertifikat') {
				showAlert('error', 'Gagal', 'Status Sertifikat Anda Expired');
			} else {
				showAlert('success', 'Berhasil', 'Data telah disimpan');
			}
			// if(response > 0){

				
			// }
		},
		error: function(xhr, status, error) {
			$('#frm_user').modal('hide');
			showAlert('error', 'Gagal', 'Terjadi kesalahan: ' + error);
		}
	})
});

$('.yes_save_kwitansi').click(function(){
	var id	= $('#id_kwitansi').val();
	var passphrase = $('#passphrase_kwitansi').val();

	$('.yes_save_kwitansi').attr("disabled", true);
	$('.yes_save_kwitansi').text('Loading...');
	// var nip = $('#nip').val();
	// var id_satker = $('#id_satker').val();
	// var jabatan = $('#jabatan').val();
	// var jabatan_inggris = $('#jabatan_inggris').val();
	// var user_id = $('#user_id').val();
	// var tte = canvas.toDataURL("image/png").replace("image/png", "image/octet-stream");
	
	$('.passphrase_error').text('');
	$('.tte_error').text('');

	if(passphrase <= 0 || passphrase == '') {
		$('.passphrase_error').text('passphrase harus diisi');
		return false;
	}

	var dt = $('#form_users_kwitansi').serialize();
	var url = "{{ URL('tte/store_kwitansi') }}";

	$.ajax({
		data:{
        	"_token": "{{ csrf_token() }}",
			id : id,
			passphrase : passphrase
			// nip : nip,
			// id_satker : id_satker,
			// jabatan : jabatan,
			// jabatan_inggris : jabatan_inggris,
			// user_id : user_id,
			// tte : tte
		},
		type:'POST',
		url : url,
		success:function(response){
			// console.log(response);
			$('#frm_user').modal('hide');

			if (response == 'taken') {
				showAlert('error', 'Gagal', 'Jaringan Atau Server Bermasalah');
			} else if (response == 'pass') {
				showAlert('error', 'Gagal', 'Passphrase Salah');
			} else if (response == 'nik') {
				showAlert('error', 'Gagal', 'Akun Tidak Terdaftar');
			} else if (response == 'file') {
				showAlert('error', 'Gagal', 'File Bermasalah');
			} else if (response == 'error') {
				showAlert('error', 'Gagal', 'Error');
			} else if (response == 'server') {
				showAlert('error', 'Gagal', 'Server BSRE Bermasalah');
			} else if (response == 'akun') {
				showAlert('error', 'Gagal', 'Akun Tidak Memiliki Sertifikat Aktif');
			} else if (response == 'sertifikat') {
				showAlert('error', 'Gagal', 'Status Sertifikat Anda Expired');
			} else {
				showAlert('success', 'Berhasil', 'Data telah disimpan');
			}
			// if(response > 0){

				
			// }
		},
		error: function(xhr, status, error) {
			$('#frm_user').modal('hide');
			showAlert('error', 'Gagal', 'Terjadi kesalahan: ' + error);
		}
	})
});

// $('.add_user').click(function(){
// 	$('.kode_lab_error').text('');
// 	$('.nama_error').text('');
// 	$('.ket_error').text('');
// 	$('#id').val('');
// 	$('#form_users').find("input[type=text], select").val("");
// 	$('#frm_user').modal({
// 		backdrop: 'static',
// 		keyboard: false
// 	});
//     $("#title_frm").text("Add tte ");
// 	$('#frm_user').modal('show');
// });
$(function() {
    $('#example88').dataTable({responsive: true});
    $('#example89').dataTable({responsive: true});
});
// $('.edit_user').click(function(){
// 	$('.kode_lab_error').text('');
// 	$('.passphrase_error').text('');
// 	$('#form_users').find("input[type=text], select").val("");
// 	var val = $(this).get(0).id;
// 	var dt = val.split('Þ');
// 	$('#id').val(dt[0]);
// 	// console.log(dt[0]);
// 	// $('#nama').val(dt[1]);
// 	// // $('#nip').val(dt[2]);
// 	// $('#id_satker').val(dt[3]);
// 	// $('#jabatan').val(dt[4]);
// 	// $('#jabatan_inggris').val(dt[5]);
// 	// $('#user_id').val(dt[6]).change();

// 	$('#frm_user').modal({
// 		backdrop: 'static',
// 		keyboard: false
// 	});
//     $("#title_frm").text("TTE");
// 	$('#frm_user').modal('show');
// });

// $("#user_id").on("change",function(){
// 	$('#nama').val($(this).find('option:selected').text());
// });

function showModal(e){
	
	$('.kode_lab_error').text('');
	$('.passphrase_error').text('');
	$('#form_users').find("input[type=text], select").val("");
	var val = $(e).get(0).id;
	var dt = val.split('Þ');
	// console.log(dt);
	$('#id').val(dt[0]);

	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
    $("#title_frm").text("TTE");
	$('#frm_user').modal('show');
}
function showModalAdendum(e){
	
	$('.kode_lab_error').text('');
	$('.passphrase_error').text('');
	$('#form_users_adendum').find("input[type=text], select").val("");
	var val = $(e).get(0).id;
	var dt = val.split('Þ');
	// console.log(dt);
	$('#id_adendum').val(dt[0]);

	$('#frm_user_adendum').modal({
		backdrop: 'static',
		keyboard: false
	});
    $("#title_frm_adendum").text("TTE Adendum");
	$('#frm_user_adendum').modal('show');
}
function showModalKwitansi(e){
	
	$('.kode_lab_error').text('');
	$('.passphrase_error').text('');
	$('#form_users_kwitansi').find("input[type=text], select").val("");
	var val = $(e).get(0).id;
	var dt = val.split('Þ');
	// console.log(dt);
	$('#id_kwitansi').val(dt[0]);

	$('#frm_user_kwitansi').modal({
		backdrop: 'static',
		keyboard: false
	});
    $("#title_frm_kwitansi").text("TTE kwitansi");
	$('#frm_user_kwitansi').modal('show');
}
</script>
@endsection
