@extends('layouts/app')
@section('title', $pengajuan->jns_pengujian)
@section('judul_utama', $pengajuan->jns_pengujian)
@section('judul_sub',$pengajuan->ket_jns_pengujian)
@section('isi')

<style>
	table.table-putih {
		border: 1px solid white;
	}

	table.table-putih>thead>tr>th {
		border: 1px solid white;
	}

	table.table-putih>tbody>tr>td {
		border: 1px solid white;
		padding: 8px;
	}

	table.table-putih-parent {
		border: 1px solid white;
	}

	table.table-putih-parent>thead>tr>th {
		border: 1px solid white;
		/* padding: 5px; */
	}

	table.table-putih-parent>tbody>tr>th {
		border: 1px solid white;
		/* padding: 5px; */
	}

	table.table-putih-parent>tbody>tr>td {
		border: 1px solid white;
		padding: 5px;
	}

	input[type=radio]::after {
		width: 13px;
	}

	label[required]:after {
		content: " *";
		color: red;
	}
</style>

<?php

$jml_sample = !empty($pengajuan->qty_pengujian) ? $pengajuan->qty_pengujian : 0;
$rupiah = 'Rp ' . number_format($total_bayar, 0, ',', '.');
$id_pengajuan = !empty($pengajuan->id_pengajuan) ? (int) $pengajuan->id_pengajuan : 0;
$qty_ppc = !empty($pengajuan->qty_ppc) ? (int) $pengajuan->qty_ppc : 0;
$nama_kontak_pengusul = !empty($pengajuan->nama_kontak_pengusul) ? $pengajuan->nama_kontak_pengusul : '-';
$alamat_kontak_pengusul = !empty($pengajuan->alamat_kontak_pengusul) ? $pengajuan->alamat_kontak_pengusul : '-';
$hp_pengusul = !empty($pengajuan->hp_pengusul) ? $pengajuan->hp_pengusul : '-';
$email_pengusul = !empty($pengajuan->email_pengusul) ? $pengajuan->email_pengusul : '-';
$company_pengusul = !empty($pengajuan->company_pengusul) ? $pengajuan->company_pengusul : '-';
$alamat_company_pengusul = !empty($pengajuan->alamat_company_pengusul) ? $pengajuan->alamat_company_pengusul : '-';
$phone_company_pengusul = !empty($pengajuan->phone_company_pengusul) ? $pengajuan->phone_company_pengusul : '-';
$tgl_pengujian = !empty($pengajuan->created_at) ? date('d-m-Y', strtotime($pengajuan->created_at)) : '-';
$no_berita_acara = !empty($pengajuan->no_berita_acara) ? $pengajuan->no_berita_acara : '';
$jns_pengujian = !empty($pengajuan->jns_pengujian) ? $pengajuan->jns_pengujian : '-';
$sample_pengujian = !empty($pengajuan->sample_pengujian) ? $pengajuan->sample_pengujian : '-';
$qty_pengujian = !empty($pengajuan->qty_pengujian) ? $pengajuan->qty_pengujian : '-';
$ket_pengujian = !empty($pengajuan->ket_pengujian) ? $pengajuan->ket_pengujian : '-';
$uraian_pengujian = !empty($pengajuan->uraian_pengujian) ? $pengajuan->uraian_pengujian : '-';
$company_biaya = !empty($pengajuan->company_biaya) ? $pengajuan->company_biaya : '-';
$jml_ppc = !empty($pengajuan->jml_ppc) ? $pengajuan->jml_ppc : '-';
$alamat_company_biaya = !empty($pengajuan->alamat_company_biaya) ? $pengajuan->alamat_company_biaya : '-';
$company_laporan = !empty($pengajuan->company_laporan) ? $pengajuan->company_laporan : '-';
$alamat_company_laporan = !empty($pengajuan->alamat_company_laporan) ? $pengajuan->alamat_company_laporan : '-';
$pernyataan_perubahan = !empty($pengajuan->pernyataan_perubahan) && (int) $pengajuan->pernyataan_perubahan > 0 ? 'checked' : '';
$pernyataan_setuju = !empty($pengajuan->pernyataan_setuju) && (int) $pengajuan->pernyataan_setuju > 0 ? 'checked' : '';
$next_urutan = !empty($pengajuan->next_urutan) ? (int) $pengajuan->next_urutan : 0;
$next_role = !empty($pengajuan->next_role) ? (int) $pengajuan->next_role : 0;
$id_jenis_pengujian = !empty($pengajuan->id_jenis_pengujian) ? (int) $pengajuan->id_jenis_pengujian : 0;
$status = !empty($pengajuan->status) ? (int) $pengajuan->status : 0;
$id_satker = !empty($pengajuan->id_satker) ? (int) $pengajuan->id_satker : 0;
$jml_approver = !empty($pengajuan->jml_approver) ? (int) $pengajuan->jml_approver : 0;
$akses = Session::get('_AKSES');
$lunas = !empty($pengajuan->lunas) ? (int) $pengajuan->lunas : 0;
$file_billing = !empty($pengajuan->file_billing) ? (int) $pengajuan->file_billing : 0;
$file_lhu = !empty($pengajuan->file_lhu) ? (int) $pengajuan->file_lhu : 0;
$file_lhu2 = !empty($pengajuan->file_lhu) ? $pengajuan->file_lhu : 0;
$jmlhari = !empty($pengajuan->jml_hari) ? $pengajuan->jml_hari : 0;
$bsert = !empty($pengajuan->bsert) ? $pengajuan->bsert : 0;
$updated_at = date("d-M-y H:i", strtotime($pengajuan->updated_at));
$role_urutan = DB::table('tbl_approval')->select('urutan')->where('id_jns_uji', $id_jenis_pengujian)->where('role_id', Session::get('_ROLEID'))->where('id_satker', $id_satker)->whereNull('deleted_at')->where('urutan', $next_urutan)->first();
$inbox		= DB::table('tbl_inbox')->where('id_pengajuan', $id_pengajuan)->where('role', Session::get('_ROLEID'))->where('urutan', $next_urutan)->first();
$next = DB::table('tbl_approval')->select(DB::raw('min(urutan) as urutan'))->where([['deleted_at', null], ['id_jns_uji', $id_jenis_pengujian], ['urutan', '>', $next_urutan]])->where('id_satker', $id_satker)->orderBy('urutan', 'ASC')->first();
$jml_next = !empty($next->urutan) ? $next->urutan : 0;

$type = !empty($pengajuan->type) ? $pengajuan->type : '';
$type_bayar = !empty($pengajuan->type_bayar) ? $pengajuan->type_bayar : '';

$kode_satker	   = DB::table('tbl_satuankerja')->where('id_satker',  $id_satker)->first();
$kode_uji		   = DB::table('tbl_jns_uji')->where('id_pengujian',  $id_jenis_pengujian)->first();
$kode_ba = DB::table('tbl_uji_kalibrasi')
	// ->select(DB::raw('max(substr(no_berita_acara,15,6)) as no_berita_acara'))
	->select(DB::raw(
					"max(case when (
							select LENGTH(max(substr(no_berita_acara,15)))  
							from `tbl_uji_kalibrasi` 
							where `id_satker` = 4 
							and DATE_FORMAT(created_at, '%Y') = DATE_FORMAT(NOW(), '%Y')
							and `no_berita_acara` is not null limit 1) = 6 
					then
						substr(no_berita_acara,15) 
					else 
						case when 
							(LENGTH(substr(no_berita_acara,17))) = 6
						then
							substr(no_berita_acara,17)
						ELSE 
							0
						end
					end) as no_berita_acara"
					)
			)
	->where('id_satker',  $id_satker)
	->whereRaw("DATE_FORMAT(created_at, '%Y') = DATE_FORMAT(NOW(), '%Y')")
	->whereNotNull('no_berita_acara')->first();
$kode_ba =  !empty($kode_ba->no_berita_acara) ? $kode_ba->no_berita_acara : 0;
//dd($kode_ba);

$kode_sample	= DB::table('tbl_uji_sample')->where('sample_satker',  $id_satker)->whereNotNull('kode_sample')->latest('id_sample')->first();
$kode_lhu		= DB::table('tbl_uji_sample')->where('sample_satker',  $id_satker)->whereNotNull('kode_lhu')->latest('kode_lhu')->first();
$kode_satker = $kode_satker->kode_satker;
$kode_uji = !empty($kode_uji->kode_uji) ? $kode_uji->kode_uji : 0;

$kode_type = !empty($pengajuan->type) ? $pengajuan->type : 00;
//dd($kode_type);
$kode_bayar = !empty($pengajuan->type_bayar) ? $pengajuan->type_bayar : 0;

$kode_samp =  !empty($kode_sample->kode_sample) ? $kode_sample->kode_sample : 0;
$kode_lhu = !empty($kode_lhu->kode_lhu) ? $kode_lhu->kode_lhu : 0;
$isi_survey = !empty($pengajuan->survey) ? $pengajuan->survey : 0;
$jmlkode_sample = DB::table('tbl_uji_sample')->select(DB::raw('count(tbl_uji_sample.id_sample) as count'))->join('tbl_uji_parameter', 'tbl_uji_parameter.id_sample', '=', 'tbl_uji_sample.id_sample')->where('tbl_uji_sample.id_pengajuan', $id_pengajuan)->whereNull('tbl_uji_sample.kode_sample')->first();
$jmlkode_lhu = DB::table('tbl_uji_sample')->select(DB::raw('count(id_sample) as count'))->where('id_pengajuan', $id_pengajuan)->whereNull('kode_lhu')->first();

$lhuu = !empty($oto->lhu) ? $oto->lhu  : 0;
$samplee = !empty($oto->sample) ? $oto->sample   : 0;
$jmlkode_samplek = DB::table('tbl_uji_sample')->select(DB::raw('count(id_sample) as count'))->where('id_pengajuan', $id_pengajuan)->whereNull('kode_sample')->first();
$spm = !empty($pengajuan->spm) ? $pengajuan->spm : 0;

		$tgl_order = date("Y-m-d",strtotime($pengajuan->created_at));	 
        $bln = date("m",strtotime($pengajuan->created_at));  
        $tgl = date("d",strtotime($pengajuan->created_at));  

        $inc_no_order = DB::table('tbl_uji_kalibrasi')
                ->selectRaw("id_pengajuan, DATE_FORMAT(created_at, '%Y-%m-%d') as created")
                ->whereRaw("DATE_FORMAT(created_at, '%Y-%m-%d') = '$tgl_order'")                        
                ->groupBy('id_pengajuan',DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d')"))
                ->orderBy("id_pengajuan", "asc")
                ->get();
                
        $ids = array_column(json_decode(json_encode($inc_no_order)), 'id_pengajuan');
        $index = array_search($pengajuan->id_pengajuan, $ids);

        $inc_no_order_parse = $index + 1;
        $pjg = strlen($inc_no_order_parse);

        if ($pjg == 1) {
            $inc = "000" . $inc_no_order_parse;
        } else if ($pjg == 2) {
            $inc = "00" . $inc_no_order_parse;
        } else if ($pjg == 3) {
            $inc = "0" . $inc_no_order_parse;
        } else {
            $inc = $inc_no_order_parse;
        }

        $tanpa_increment_ba = substr($pengajuan->no_berita_acara,0,14);		   
        $tanpa_huruf_depan = substr($tanpa_increment_ba,2);		   

        if($pengajuan->no_berita_acara != null || $pengajuan->no_berita_acara != "") {
            $nomor_final_internal = "IN".$tanpa_huruf_depan.$bln.$tgl.$inc;						
        }else{
            $nomor_final_internal = '';
        }	

?>

<div class="modal fade" role="dialog" id="modalana">
	<div class="modal-dialog">
		<div class="modal-content" >
			<div class="modal-header">
				<h4 class="modal-title"><strong>Tambah Team Pengajar</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
			</div>
			<div class="modal-body" >
				<div class="row">
					<div class="form-group col-md-2">
						<button class="btn btn-success" id="tbh_keterangan"><i class="fa fa-plus"></i></button>&nbsp;
					</div>
				</div>
				<input type="hidden" name="inc" id="inc" value="0">
				<div id="div_keterangan">
					<div id="div_tampung_paket"></div>
				</div>				
			</div>
			<div class="modal-footer">
				<input type="hidden" name="id_prm" id="id_prm">
				<button type="button" class="btn btn-danger cx__pengajar-btn_cancel" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-warning tbh_analis cx__pengajar-btn_save" id="tbh_analis">Tambah Team Pengajar</button>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" role="dialog" id="modal-materi">
	<div class="modal-dialog" style="max-width:650px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Materi</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
			</div>
			<div class="modal-body">
				<select name="materi_id" id="materi_id" class="form-control" style="width: 100%;">
					<option selected value="0" disabled>-- Pilih Materi --</option>
					@if(!empty($materi))
					@foreach($materi as $item)
					<option value="{{$item->id}}"> {{$item->id}} - {{$item->jenis_pelatihan}}</option>
					@endforeach
					@endif
				</select>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-warning action-save-materi" id="save_materi">Simpan</button>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" role="dialog" id="modal-rundown">
	<div class="modal-dialog" style="max-width:650px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Rundown</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
			</div>
			<div class="modal-body">
				<div class="form-group">
					<label for="rundown">Rundown</label>
					<input type="file" name="rundown" id="rundown" />
				</div>
				<div class="form-group">
					<label for="keterangan">Keterangan</label>
					<input type="text" name="keterangan" id="keterangan" class="form-control" />
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-warning action-save-rundown" id="save_rundown">Simpan</button>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" role="dialog" id="modal-dok_pelaksanaan">
	<div class="modal-dialog" style="max-width:800px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Dokumen Pelaksanaan</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
			</div>
			<form id="form-dok_pelaksanaan" action="{{ URL('DataPengajuan5/setdokpelaksanaan') }}" method="post" enctype="multipart/form-data">
				<?php $dokPelaksanaanStatus = ($pengajuan->next_urutan == 13) ? 'Draft' : 'Final' ?>
				{{ csrf_field() }}
				<div class="modal-body">
					<input type="hidden" name="id" id="id" readonly />
					<input type="hidden" name="id_uji" value="<?= $pengajuan->id_pengajuan ?>" readonly />
					<div id="not-tanda">
						<div class="form-group row">
							<label for="staticEmail" class="col-sm-4 col-form-label">Status</label>
							<div class="col-sm-8">
								<input type="text" name="status" class="form-control text-dark" placeholder="Status" value="<?= $dokPelaksanaanStatus ?>" readonly />
							</div>
						</div>
						<div class="form-group row">
							<label for="staticEmail" class="col-sm-4 col-form-label">Daftar Hadir</label>
							<div class="col-sm-8">
								<input type="file" name="file_daftar_hadir" class="form-control" accept=".pdf, .doc, .docx"/>
							</div>
						</div>
						<div class="form-group row">
							<label for="staticEmail" class="col-sm-4 col-form-label">Evaluasi Kegiatan</label>
							<div class="col-sm-8">
								<input type="file" name="file_evaluasi_kegiatan" class="form-control" accept=".pdf, .doc, .docx"/>
							</div>
						</div>
						<div class="form-group row">
							<label for="staticEmail" class="col-sm-4 col-form-label">Pre Test</label>
							<div class="col-sm-8">
								<input type="text" name="pre_test" class="form-control" placeholder="Pre Test" />
							</div>
						</div>
						<div class="form-group row">
							<label for="staticEmail" class="col-sm-4 col-form-label">Post Test</label>
							<div class="col-sm-8">
								<input type="text" name="post_test" class="form-control" placeholder="Post Test" />
							</div>
						</div>
					</div>
					<div id="tanda">
						<div class="form-group row">
							<label for="staticEmail" class="col-sm-4 col-form-label">Tanda Terima Seminar Kit</label>
							<div class="col-sm-8">
								<input type="file" name="file_tanda_terima_seminar" class="form-control" />
							</div>
						</div>
						<div class="form-group row">
							<label for="staticEmail" class="col-sm-4 col-form-label">Tanda Terima Sertifikat</label>
							<div class="col-sm-8">
								<input type="file" name="file_tanda_terima_sertifikat" class="form-control" accept=".pdf, .doc, .docx"/>
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
					<button type="submit" class="btn btn-warning" >Simpan</button>
				</div>
			</form>
		</div>
	</div>
</div>

<div class="modal fade" role="dialog" id="modalcetak">
	<div class="modal-dialog" style="width:300px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Cetak Barcode Kode Sample</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span></button>
			</div>

			<div class="modal-body">
				<input type="hidden" id="id_sample" name="id_sample">
				<label>Pilih Jumlah</label>
				<select name="jml" id="jml" class="form-control">

					<option id="1" value="1">1</option>
					<option id="2" value="2">2</option>
					<option id="3" value="3">3</option>
					<option id="4" value="4">4</option>
					<option id="5" value="5">5</option>
					<option id="6" value="6">6</option>
					<option id="7" value="7">7</option>
					<option id="8" value="8">8</option>
					<option id="9" value="9">9</option>
					<option id="10" value="10">10</option>
					<option id="11" value="1">12</option>
					<option id="12" value="12">12</option>
					<option id="13" value="13">13</option>
					<option id="14" value="14">14</option>
					<option id="15" value="13">15</option>
				</select>


			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-warning cetkkode2" id="cetakkode2">Cetak</button>
			</div>
		</div>
		<!-- /.modal-content -->
	</div>
	<!-- /.modal-dialog -->
</div>

<div class="modal fade" role="dialog" id="modallab">
	<div class="modal-dialog" style="width:370px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Tambah Laboratorium</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span></button>
			</div>
			<div class="modal-body">
				<label>Pilih Kode Produk</label>
				<select name="id_sample" id="id_sample" class="form-control">
					@if(!empty($sample2))
					<option selected value="0">-- Pilih Produk --</option>
					@foreach($sample2 as $sp)
					<option id="{{$sp->id_sample}}" value="{{$sp->id_sample}}">{{$sp->nama_bahan}} | {{$sp->ket_sample}}</option>
					@endforeach
					@endif
				</select>

				<label>Pilih Laboratorium</label>
				<select name="id_lab" id="id_lab" class="form-control">
					@if(!empty($lab))
					<option selected value="0">-- Pilih Laboratorium --</option>
					@foreach($lab as $lab)
					<option id="{{$lab->id_lab}}" value="{{$lab->id_lab}}">{{$lab->nama_lab}}</option>
					@endforeach
					@endif
				</select>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-warning tbh_lab" id="tbh_lab">Tambah</button>
			</div>
		</div>
		<!-- /.modal-content -->
	</div>
	<!-- /.modal-dialog -->
</div>

<div class="modal fade" role="dialog" id="modalspm">
	<div class="modal-dialog" style="width:370px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Standar Pelayanan Minimal (SPM)</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span></button>

			</div>

			<div class="modal-body">
				<input type="number" name="jml_spm" id="jml_spm" class="form-control">

			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-warning tbh_spm" id="tbh_spm">Update</button>
			</div>
		</div>
		<!-- /.modal-content -->
	</div>
</div>

<div class="modal fade" role="dialog" id="sample_lhu">
	<div class="modal-dialog" style="width:370px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Generate Kode LHU</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span></button>

			</div>

			<div class="modal-body">
				<h4 class="text-center text_warning">Generate Kode LHU dengan nomor di bawah?</h4>
				<h3><label id="no_lhu">XXXXXX</label></h3>
				<input type="hidden" name="no_lhu2" id="no_sample2" style="width:84%;" value="">
			</div>

			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-warning update_lhu">Process</button>
			</div>
		</div>
		<!-- /.modal-content -->
	</div>
	<!-- /.modal-dialog -->
</div>

<div class="modal fade" role="dialog" id="modalsert">
	<div class="modal-dialog" style="width:370px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Input Biaya Sertifikat</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">
				<label>Biaya Sertifikat</label>
				<input type="number" name="bsert" id="bsert" class="form-control" value="<?= $bsert ?>" />
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-warning tbh_sert" id="tbh_sert">Update</button>
			</div>
		</div>
		<!-- /.modal-content -->
	</div>
</div>

<div class="modal fade" role="dialog" id="modaljdw">
	<div class="modal-dialog" style="width:370px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Tambah Jadwal Kegiatan</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span></button>

			</div>

			<div class="modal-body">
                <div class='alert alert-danger alert-dismissable' id="danger-alert" style="display: none;">
                    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
                    <div id="err_text"><b>Error</b></div>
                </div>

				<label>Tanggal Mulai</label>
				<input type="text" id="tgl_mulai" name="tgl_mulai" class="form-control">
				<label>Tanggal Selesai</label>
				<input type="text" id="tgl_berakhir" name="tgl_berakhir" class="form-control">

			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-warning tbh_jdw" id="tbh_jdw">Save</button>
			</div>
		</div>
	</div>

</div>

<div class="modal fade" role="dialog" id="modalnamattd">
	<div class="modal-dialog" style="width:370px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Tentukan Nama Penandatangan Penawaran</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span></button>
			</div>

			<div class="modal-body">
				<label>Nama Penandatangan</label>
				<input type="text" name="nama_ttd_penawaran" id="nama_ttd_penawaran" class="form-control" value="{{$pengajuan->nama_ttd_penawaran}}">

			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-warning save_nama_ttd_penawaran">Update</button>
			</div>
		</div>
		<!-- /.modal-content -->
	</div>
</div>

<div class="modal fade" role="dialog" id="confirm_rej">
	<div class="modal-dialog" style="width:370px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Konfirmasi</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span></button>

			</div>

			<div class="modal-body">
				<h4 class="text-center text_warning">Apakah anda yakin untuk <br><strong> membatalkan</strong> pengajuan ini ?</h4>
				<label>Note:</label>
				<textarea name="notes" id="notes" class="form-control" style="width:94%;" rows="5"></textarea>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-warning yes_rej" id="yes_rej">Reject</button>
			</div>
		</div>
		<!-- /.modal-content -->
	</div>
	<!-- /.modal-dialog -->
</div>

<div class="modal fade" role="dialog" id="confirm_bayar">
	<div class="modal-dialog" style="width:500px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Pembayaran</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span></button>

			</div>

			<div class="modal-body">
				<div class="row">
					<div class="col-md-12">
						<tr>
							<td>

								<h4 class="text-center text_warning">Terima Sebesar <strong>{{$rupiah}} untuk pembayaran</strong> pengajuan ini ?<br>Berikut daftar Sample yang diajukan :</h4>

							</td>
						</tr>
					</div>
				</div>

				<div class="row">
					<div class="col-md-12">
						<tr>
							<td>
								<table id="example88" class="table table-bordered table-striped">
									<thead>
										<tr>
											<th style="text-align:center; width:4%">No.</th>
											<th style="text-align:center; width:33%">Keterangan Produk</th>
											<th style="text-align:center; width:37%">Jumlah</th>

										</tr>
									</thead>
									<tbody>
										<?php
										$i = 1;
										if (!empty($sample)) {
											foreach ($sample as $h) {
												$tgl = date("d-M-y H:i", strtotime($h->created_at));
												//$info = $n->id.'Þ'.$n->id_pengajuan.'Þ'.$n->id_parameter_uji.'Þ'.$n->kriteria_uji.'Þ'.$n->tarif_kriteria_uji;

												//if($h->total_bayar > 0){
												echo '<tr>';
												echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
												echo '<td style="vertical-align: middle;">' . $h->nama_bahan . '</td>';
												echo '<td style="vertical-align: middle;">' . $h->total_bayar . '</td>';
												echo '</tr>';
												//}
											}
										}

										?>
									</tbody>
								</table>
							</td>
						</tr>
					</div>
				</div>
			</div>


			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-warning bayar">Yes</button>
			</div>
		</div>
		<!-- /.modal-content -->
	</div>
	<!-- /.modal-dialog -->
</div>

<div class="modal fade" role="dialog" id="gen_kode2">
	<div class="modal-dialog" style="width:370px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Generate Kode Sample</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span></button>

			</div>

			<div class="modal-body">
				<h4 class="text-center text_warning">Generate Kode dalam proses</h4>
			</div>
		</div>
		<!-- /.modal-content -->
	</div>
	<!-- /.modal-dialog -->
</div>

<div class="modal fade" role="dialog" id="gen_kode">
	<div class="modal-dialog" style="width:370px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Generate Kode Sample</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span></button>

			</div>

			<div class="modal-body">
				<h4 class="text-center text_warning">Generate Kode dengan Nomor Dibawah? (Mohon Dicek Jumlah Fisik Sample yang Diterima!)</h4>

				<input type="hidden" name="no_sample2" id="no_sample2" style="width:84%;" value="">
			</div>

		</div>
		<!-- /.modal-content -->
	</div>
	<!-- /.modal-dialog -->
</div>

<div class="modal fade" role="dialog" id="updateba">
	<div class="modal-dialog" style="width:450px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Generate Nomor Order</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span></button>

			</div>



			<div class="modal-body">
				<h4 class="text-center text_warning"></h4>
				<h4><label id="no_berita_acar">XXXXXX</label></h4>
				<input type="hidden" name="no_berita_acara" id="no_berita_acara" style="width:84%;" value="">
			</div>



			<div class="modal-footer">
				<button type="button" class="btn btn-warning updateBA">Update</button>
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>

			</div>
		</div>
		<!-- /.modal-content -->
	</div>

</div>

<div class="modal fade" role="dialog" id="confirm_appr">
	<div class="modal-dialog" style="width:370px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Konfirmasi</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span></button>

			</div>

			<div class="modal-body">
				<h5 class="text-center text_warning">Apakah anda yakin untuk <br><strong> memproses</strong> pengajuan ini ?</h5>
				<!-- <form role="form" id="form_approve" autocomplete="off"> -->

				<!-- text input -->
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label>Note:</label>
							<textarea name="note" id="note" class="form-control" style="width:94%;" rows="3">Approve oleh {{Auth::user()->name}}</textarea>
						</div>
					</div>
				</div>


				<div class="row">
					<label></label><span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 next_approver_error"></span>
				</div>
				<div class="row">
					<div class="form-control-label">
						<?php
						$hidden = '';
						$checked = '';
						if ($next_approver->count() > 1) {
							foreach ($next_approver as $key => $n) {
								$val = '' .
									$val = $n->id . 'Þ' . $n->id_jns_uji . 'Þ' . $n->urutan . 'Þ' . $n->role_id . 'Þ' . $n->id_satker;
								echo '<input type="checkbox" name="approver[]" value="' . $val . '"' . 'id="appr' . $n->id_approval . '" ><label for="appr' . $n->id_approval . '">' . $n->name . '</label><br>';
							}
						} elseif ($next_approver->count() == 1) {
							foreach ($next_approver as $key => $n) {
								$val = '' .
									$val = $n->id . 'Þ' . $n->id_jns_uji . 'Þ' . $n->urutan . 'Þ' . $n->role_id . 'Þ' . $n->id_satker;
								echo '<input type="checkbox" name="approver[]" value="' . $val . '"' . 'id="appr' . $n->id_approval . '" checked disabled><label for="appr' . $n->id_approval . '">' . $n->name . '</label><br>';
							}
						}

						?>
					</div>
				</div>
				<!-- </form>		 -->

			</div>
			<div id="output"></div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-success yes_app" id="yes_app">Approve</button>
			</div>
		</div>
		<!-- /.modal-content -->
	</div>
	<!-- /.modal-dialog -->
</div>

<div class='alert alert-info alert-dismissable' id="success-alert" style="display: none;">
	<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
	<div id="id_text"><b>Welcome</b></div>
</div>
<div class="row">

	<div class="col-lg-9">
		<div class="card">
			<div class="card-body">
				<form name="frm_cat" id="frm_cat" method="post" class="form-horizontal" enctype="multipart/form-data" accept-charset="utf-8" autocomplete="off">
					<div class="table-responsive">
						<table class="table table-bordered table-reponsive table-putih-parent">
							<tr class="header_kolom">

								<th colspan="3" style="vertical-align: middle; text-align:center"> RINGKASAN ORDER </th>
							</tr>
							<tr>
								<td width="25%" align="right" class="form-control-label"><label>Nomor Order</label> </td>
								<td width="2%" class="form-control-label"><label> :</label></td>
								<td class="form-control-label">
									<label style="color:#3A3838; font-weight:500;"><?php echo $no_berita_acara; ?></label>
								</td>
							</tr>
							<tr>
								<td width="25%" align="right" class="form-control-label"><label>Nomor Internal</label> </td>
								<td width="2%" class="form-control-label"><label> :</label></td>
								<td class="form-control-label">
									<label style="color:#3A3838; font-weight:500;"><?php echo $nomor_final_internal; ?></label>
								</td>
							</tr>
							<tr>
								<td width="25%" align="right" class="form-control-label"><label>Tipe Order</label> </td>
								<td width="2%" class="form-control-label"><label> :</label></td>
								<td class="form-control-label">
									<label style="color:#3A3838; font-weight:500;">{{$pengajuan->type_bayar}}</label>
								</td>
							</tr>
							<tr>
								<td width="25%" align="right" class="form-control-label"><label>Nama Kontak (*)</label> </td>
								<td width="2%" class="form-control-label"><label> :</label></td>
								<td class="form-control-label">
									<label style="color:#3A3838; font-weight:500;"><?php echo $nama_kontak_pengusul; ?></label>
								</td>

							</tr>
							<tr style="vertical-align:middle;">
								<td width="25%" align="right" class="form-control-label"><label>Alamat Kontak (*)</label> </td>
								<td width="2%" class="form-control-label"><label> :</label></td>
								<td class="form-control-label">
									<label style="color:#3A3838; font-weight:500;"><?php echo $alamat_kontak_pengusul; ?></label>
								</td>
							</tr>
							<tr style="vertical-align:middle;">
								<td width="25%" align="right" class="form-control-label"><label>No Telepon / HP (*)</label> </td>
								<td width="2%" class="form-control-label"><label> :</label></td>
								<td class="form-control-label">
									<label style="color:#3A3838; font-weight:500;"><?php echo $hp_pengusul; ?></label>
								</td>
							</tr>
							<tr style="vertical-align:middle;">
								<td width="25%" align="right" class="form-control-label"><label>Email (*)</label> </td>
								<td width="2%" class="form-control-label"><label> :</label></td>
								<td class="form-control-label">
									<label style="color:#3A3838; font-weight:500;"><?php echo $email_pengusul; ?></label>
								</td>
							</tr>
							@if($type == 'perusahaan')
							<tr style="vertical-align:middle;">
								<td width="25%" align="right" class="form-control-label"><label>Nama Perusahaan</label> </td>
								<td width="2%" class="form-control-label"><label> :</label></td>
								<td class="form-control-label">
									<label style="color:#3A3838; font-weight:500;"><?php echo $company_pengusul; ?></label>
								</td>
							</tr>
							<tr style="vertical-align:middle;">
								<td width="25%" align="right" class="form-control-label"><label>Alamat Perusahaan</label> </td>
								<td width="2%" class="form-control-label"><label> :</label></td>
								<td class="form-control-label">
									<label style="color:#3A3838; font-weight:500;"><?php echo $alamat_company_pengusul; ?></label>
								</td>
							</tr>
							<tr style="vertical-align:middle;">
								<td width="25%" align="right" class="form-control-label"><label>No Telepon</label> </td>
								<td width="2%" class="form-control-label"><label> :</label></td>
								<td class="form-control-label">
									<label style="color:#3A3838; font-weight:500;"><?php echo $phone_company_pengusul; ?></label>
								</td>
							</tr>
							@endif
							<tr style="vertical-align:middle;">
								<td width="25%" align="right" class="form-control-label"><label>Tanggal Order</label> </td>
								<td width="2%" class="form-control-label"><label> :</label></td>
								<td class="form-control-label">
									<label style="color:#3A3838; font-weight:500;"><?php echo $tgl_pengujian; ?></label>
								</td>

							</tr>
							<tr style="vertical-align:middle;">
								<td width="25%" align="right" class="form-control-label"><label>Jenis Pengajuan</label> </td>
								<td width="2%" class="form-control-label"><label> :</label></td>
								<td class="form-control-label">
									<label style="color:#3A3838; font-weight:500;"><?php echo $jns_pengujian; ?> - <?php echo $pengajuan->ket_jns_pengujian; ?></label>
								</td>
							</tr>
							<tr style="vertical-align:middle;">
								<td width="25%" align="right" class="form-control-label"><label>Jenis Pelanggan</label> </td>
								<td width="2%" class="form-control-label"><label> :</label></td>
								<td class="form-control-label">
									<label style="color:#3A3838; font-weight:500;"><?php echo $pengajuan->nama_jp; ?></label>
								</td>
							</tr>

							@if ($pengajuan->is_perusahaan == 1)
							<tr class="header_kolom">
								<th colspan="3" style="vertical-align: middle; text-align:center">DAFTAR PESERTA</th>
							</tr>
							<tr>
								<td colspan="3" style="width: 100%;">
									<div class="table-responsive">
										<table class="table table-bordered table-striped" style="width: 100%;">
											<thead>
												<tr>
													<th style="width: 60px;">No</th>
													<th>Nama Lengkap</th>
												</tr>
											</thead>
											<tbody>
												<?php $daftarPeserta_no = 1 ?>
												<?php if (isset($daftar_peserta_exist) && count($daftar_peserta_exist) > 0) : ?>
													<?php foreach ($daftar_peserta_exist as $index => $item) : ?>
														<tr>
															<td><?= $daftarPeserta_no++ ?></td>
															<td><?= $item->nama_lengkap ?></td>
														</tr>
													<?php endforeach ?>
												<?php else : ?>
													<tr>
														<td colspan="2">Tidak ditemukan data</td>
													</tr>
												<?php endif ?>
											</tbody>
										</table>
									</div>
								</td>
							</tr>
							@endif

							<tr style="vertical-align:left;">
								<td colspan="3" align="left" class="form-control-label">
									@if ($oto->param == 1)
									<button type="button" class="btn btn-success tambahparam" style="margin-bottom: 3px; width: 230px;"><i class="fa fa-edit"></i> Atur Jenis Pelatihan</button>
									@endif
									<div class="table-responsive">
										<table id="example88" class="table table-bordered table-striped">
											<thead>
												@if ($pengajuan->is_perusahaan == 1)
												<tr>
													<th colspan="6">
														Jumlah Peserta : {{ count($daftar_peserta_exist) }} Orang
													</th>
												</tr>
												@endif
												<tr>
													<th style="text-align:center; width:50px;">No.</th>
													<th style="text-align:center; width:auto;">Jenis Pelatihan</th>
													<th style="text-align:center; width:auto;">Nama Pelatihan </th>
													<th style="text-align:center; width:150px;">Tarif</th>
													<!-- <th style="text-align:center; width:150px;">
														Sub Total
														@if ($pengajuan->is_perusahaan == 1)
														<br><small>(Tarif x Jumlah Peserta)</small>
														@endif
													</th> -->
													<th style="text-align:center; width:50px;">Action</th>
												</tr>
											</thead>
											<tbody>
												<?php
												$i = 1;
												$total = 0;
												$totalAmount = 0;

												if (!empty($parameter_uji)) {
													foreach ($parameter_uji as $n) {
														$tarif = $n->tarif_kriteria_uji;
														// $subtotal = $tarif * ($pengajuan->is_perusahaan == 1 ? count($daftar_peserta_exist) : 1);
														$subtotal = $tarif ;
														$total = $total + $subtotal;
														$totalAmount = $totalAmount + $subtotal;
														// $diskon = (isset($n->diskon_all)) ? $n->diskon_all : 0;
														$diskon = 0;

														echo '<tr>';
														echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
														echo '<td style="vertical-align: middle;">' . $n->ket_sample . '</td>';
														echo '<td style="vertical-align: middle;">' . $n->kriteria_uji . '</td>';
														echo '<td style="vertical-align: middle;">Rp ' . number_format($tarif, 0, ',', '.') . '</td>';
														// echo '<td style="vertical-align: middle;">Rp ' . number_format($subtotal, 0, ',', '.') . '</td>';
														if ($oto->param == 1) {
															echo '<td style="vertical-align: middle;"><button type="button" id=' . $n->id . ' class="btn btn-danger pull-left btn_delete_param2"><i class="fa fa-trash"></i></button></td>';
														} else {
															echo '<td style="vertical-align: middle;"><button type="button" id=' . $n->id . ' class="btn btn-danger pull-left btn_delete_param2" disabled><i class="fa fa-trash"></i></button></td>';
														};
														echo '</tr>';
													};
												};

												// $total = $total - ($diskon / 100 * $total);
												$rupiah = 'Rp ' . number_format($total, 0, ',', '.');
												?>
												<tr style="display:none">
													<td colspan="4"><b>DISKON</b></td>
													<td>
														<?php if ($pengajuan->lunas === null) : ?>
															<div class="input-group">
																<input type="number" name="parameter_uji_diskon" class="form-control parameter_uji-diskon" value="<?= $diskon ?>" min="0" max="100" />
																<div class="input-group-append">
																	<span class="input-group-text">%</span>
																</div>
															</div>
														<?php else : ?>
															{{ $diskon }} %
														<?php endif ?>
													</td>
													<td></td>
												</tr>
												<tr style="display:none;">
													<td colspan="4">
														<b>1. BIAYA PELATIHAN</b>
													</td>
													<td colspan="2">
														<div class="parameter_uji-biaya_pelatihan">{{$rupiah}}</div>
														<!-- Temp field -->
														<input type="hidden" class="parameter_uji-biaya_pelatihan_temp" value="<?= $totalAmount ?>" readonly />
													</td>
												</tr>
											</tbody>
										</table>
									</div>


									{{-- original hide --}}
									<div class="row" style="display: none;">
										<div class="col-md-4">
											<table id="example88" class="table table-bordered">
												<tr>
													<td class="table-success">1.BIAYA PELATIHAN:</td>
												</tr>
											</table>
										</div>

										<div class="col-md-8">
											<input type="text" id="total" name="total" disabled class="form-control" value="{{$rupiah}}">

										</div>
									</div>

									<div class="row">
										<div class="col-md-12">
											<div class="row">
												<div class="col-md-12">
													<table id="example88" class="table table-bordered" style="display:none">
														<tr>
															<td><b>2. BIAYA SERTIFIKAT</b></td>
															<td style="text-align: right;">
																@if ($oto->jadwal == 1)
																<a href="javascript:;" class="tambahsert">
																	<i class="fa fa-edit mr-1"></i> <?php echo 'Rp ' . number_format($bsert, 0, ',', '.'); ?>
																</a>
																@else
																<?php echo 'Rp ' . number_format($bsert, 0, ',', '.'); ?>
																@endif
																<!-- Temp field -->
																<input type="hidden" class="parameter_uji-biaya_sertifikat_temp" value="<?= $bsert ?>" readonly />
															</td>
														</tr>
													</table>
												</div>
											</div>

											<div class="row">
												<div class="col">
													<table id="example88" class="table table-bordered">
														<tr>
															<td><b>TOTAL BIAYA </b></td>
															<td style="text-align: right;">
																<div class="parameter_uji-total_biaya">
																	<?php
																	$totalall =  $total + $bsert;
																	echo 'Rp ' . number_format($total, 0, ',', '.');
																	?>
																</div>
															</td>
														</tr>
													</table>
												</div>
											</div>

											{{-- original hide --}}
											<div class="row" style="display: none;">
												<div class="col-md-8">
													<table id="example88" class="table table-bordered">
														<tr>
															<td class="table-success"> TOTAL BIAYA:</td>
														</tr>
													</table>
												</div>
												<?php
												//$totalall =  $totalsampling + $total + $bsert ;
												?>
												<div class="col-md-4">
													<input type="text" id="totalsert" name="totalsert" disabled class="form-control" value="<?php echo 'Rp ' . number_format($totalall, 0, ',', '.'); ?>">
												</div>
											</div>
										</div>
									</div>
								</td>
							</tr>

							<!-- <tr style="background-color:#ddd!important">
								<td colspan="3" align="left" class="form-control-label">
									Laboratorium (jika Ada)
								</td>
							</tr>
							<tr style="vertical-align:middle;">
								<td width="100%" align="right" colspan="3" class="form-control-label">
									<div class="table-responsive">
										<table id="example88" class="table table-bordered table-striped">
											<thead>
												<tr>
													<th style="text-align:center; width:4%">No.</th>
													<th style="text-align:center; width:33%">Nomor Pekerjaan</th>
													<th style="text-align:center; width:27%">Keterangan</th>
												</tr>
											</thead>
											<tbody>
												<?php
												// if (!empty($sample2)) {
												// 	$i = 1;
												// 	foreach ($sample2 as $lab) {
												// 		$info = $lab->id_sample . 'Þ' . $lab->kode_lab;
												// 		echo '<tr>';
												// 		echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';

												// 		if (is_null($lab->kode_sample) && $samplee == 1) {
												// 			echo '<td align="center" style="vertical-align: middle;">
												// 		<button type="button" id=' . $info . ' class="btn btn-success pull-left x_sample"><i class="fa fa-barcode"></i> Generate Kode Sample</button>
												// 		</td>';
												// 		} else {
												// 			echo '<td align="center" style="vertical-align: middle;">';
												// 			if (is_null($lab->kode_sample)) {
												// 				echo "Kode belum tergenerate";
												// 			} else {
												// 				echo '<button type="button" id=' . $lab->id_sample . ' class="btn btn-success pull-left cetakkode"></i>' . $lab->kode_sample . '</button>';
												// 			}

												// 			echo '</td>';
												// 		}
												// 		echo '<td style="vertical-align: middle;">' . $lab->ket_sample . '</td>';
												// 		echo '</tr>';
												// 	}
												// }
												?>
											</tbody>
										</table>
									</div>
								</td>
							</tr> -->

							<tr style="background-color:#ddd!important">
								<td colspan="3" align="left" class="form-control-label">
									Team Pengajar/Instruktur
								</td>
							</tr>
							<tr style="vertical-align:middle;">
								<td colspan="3" align="right" class="form-control-label">
									@if($oto->analis == 1)
									<p class="card-text">
									<div class="table-responsive">
										<table id="example88" class="table table-bordered table-striped m-0">
											<thead>
												<tr>
													<th style="text-align:center; width:4%">No.</th>
													<th style="text-align:center; width:10%">Jenis Pelatihan</th>
													<th style="text-align:center; width:15%">Nama Pelatihan</th>
													<th style="text-align:center; width:10%">Team Pengajar (jml)</th>
													<th style="text-align:center; width:10%">Aksi</th>
												</tr>
											</thead>
											<tbody>
												<?php
												$i = 1;
												if (!empty($parameter_uji)) {
													foreach ($parameter_uji as $h) {
														$info2 = $h->id;
														if ($h->st == 2 || $h->st == 4) {
															$stat = "Approve";
														} else if ($h->st == 3 || $h->st == 5) {
															$stat = "Reject";
														} else {
															$stat = "Sedang Proses";
														}

														$val_ana = DB::table('tbl_jadwalkomite')
																	->select(DB::raw('count(user_id) as count'))
																	->where('id_param', $h->id)->first();
														$name_ana = DB::table('tbl_jadwalkomite')
																	->selectRaw('DISTINCT users.name, tbl_pengajar_external.nama_lengkap as external_nama_lengkap, tbl_jadwalkomite.external_user_id')
																	->LeftJoin("users","users.id","=","tbl_jadwalkomite.user_id")
																	->LeftJoin('tbl_pengajar_external', 'tbl_pengajar_external.id', '=', 'tbl_jadwalkomite.external_user_id')
																	->where('tbl_jadwalkomite.id_param', $h->id)->get();															

														echo '<tr>';
														echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
														echo '<td style="vertical-align: middle;">' . $h->nama_bahan . '</td>';
														echo '<td style="vertical-align: middle;">' . $h->kriteria_uji . '</td>';
														echo '<td style="vertical-align: middle;">';
															$info3 = '';
															foreach($name_ana as $p2)
															{
																if($p2->external_user_id != null){
																	$info3 = $info3.', '.$p2->external_nama_lengkap;
																}else{
																	$info3 = $info3.', '.$p2->name;
																}																
															}
															echo substr($info3, 2);
															echo ' <b>('.$val_ana->count.')</b>';			
														echo '</td>';
														if($pengajuan->next_urutan == 9){
															echo '<td style="vertical-align: middle;"><button type="button" id="' . $info2 . '" class="btn btn-success btn_analis"><i class="fa fa-check"></i> Pilih Team Pengajar</button></td>';
														}else {
															echo '<td style="vertical-align: middle;"></td>';
														}
														echo '</tr>';
													}
												}
												?>
											</tbody>
										</table>
									</div>
									</p>

									<p class="card-text">
									<div class="table-responsive">
										<table id="example88" class="table table-bordered">
											<thead>
												<tr>
													<th style="text-align:center; width:2%">No.</th>
													<th style="text-align:center; width:10%">Nama Pelatihan</th>
													<th style="text-align:center; width:15%">Nama Pengajar</th>
													<th style="text-align:center; width:2%">Action</th>
												</tr>
											</thead>
											<tbody>
												<?php
												$i = 0;
												if (!empty($pic_ppc)) {
													// Set rowspan group no
													$paramGrop = null;
													$paramGrop2 = null;
													$rowspanGroup = array();
													$rowspanGroupNo = 0;

													foreach ($pic_ppc as $index => $item) {
														$rowspanGroupNo = ($item->id_param != $paramGrop2) ? 1 : $rowspanGroupNo + 1;
														$rowspanGroup[$item->id_param] = $rowspanGroupNo;
														$paramGrop2 = $item->id_param;
													};
													// END ## Set rowspan group no

													foreach ($pic_ppc as $h) {
														$info1 = $h->id_tr;
														$suratTugas = '';
														$tipe = (!is_null($h->tipe)) ? '<button class="btn btn-light btn-sm" style="opacity: 1;" disabled>' . $h->tipe . '</button>' : '';
														$i = ($h->id_param != $paramGrop) ? $i + 1 : $i;
														$kriteriaUji = ($h->id_param != $paramGrop) ? $h->kriteria_uji : '';
														$kriteriaNo = ($h->id_param != $paramGrop) ? $i : '';
														$deleteButton = '<button type="button" id="' . $info1 . '" class="btn btn-danger btn-block btn_delete_param"><i class="fa fa-trash"></i> Delete</button>';

														if (is_null($h->external_user_id)) {
															// Internal
															if (!is_null($h->file_surat_tugas)) {
																$suratTugas_path = URL::to('/') . '/surat_tugas/' . $h->file_surat_tugas;
																$suratTugas = '<a href="' . $suratTugas_path . '" target="_blank" class="btn btn-default btn-sm mr-1"><i class="fa fa-download"></i> Surat Tugas</a>';
															};
															echo '<tr>';
															if ($h->id_param != $paramGrop) {
																echo '<td align="center" style="vertical-align: top;" rowspan="' . $rowspanGroup[$h->id_param] . '">' . $kriteriaNo . '.</td>';
																echo '<td style="vertical-align: top;" rowspan="' . $rowspanGroup[$h->id_param] . '">' . $kriteriaUji . '</td>';
															};
															echo '<td style="vertical-align: top;">' . $h->name . '<div class="mb-1"></div>' . $suratTugas . $tipe . '</td>';
															if($pengajuan->next_urutan == 9){
																echo '<td style="vertical-align: top;">' . $deleteButton . '</td>';																
															}else {
																echo '<td style="vertical-align: top;"></td>';
															}
															echo '</tr>';
														} else {
															// External
															if (!is_null($h->external_file_cv)) {
																$fileCv_path = URL::to('/') . '/pengajar/' . $h->external_file_cv;
																$fileCv = '<a href="' . $fileCv_path . '" target="_blank" class="btn btn-default btn-sm mr-1"><i class="fa fa-download"></i> Curriculum Vitae</a>';
															};
															$viewButton = '<span class="badge badge-warning ml-2"><a class="text-white" data-toggle="collapse" href="#cx__pengajar-detail-' . $info1 . '" title="Lihat Rincian">External</a></span>';
															$viewContent = '
																<div class="collapse" id="cx__pengajar-detail-' . $info1 . '">
																	<div class="card card-body mt-2 p-2" style="font-size: 10pt;">
																		Nama Lengkap : ' . $h->external_nama_lengkap . ' <br>
																		NIP : ' . $h->external_nip . ' <br>
																		NPWP : ' . $h->external_npwp . ' <br>
																		No. Telp : ' . $h->external_no_telp . ' <br>
																		Email : ' . $h->external_email . '
																	</div>
																</div>
															';
															echo '<tr>';
															if ($h->id_param != $paramGrop) {
																echo '<td align="center" style="vertical-align: top;" rowspan="' . $rowspanGroup[$h->id_param] . '">' . $kriteriaNo . '.</td>';
																echo '<td style="vertical-align: top;" rowspan="' . $rowspanGroup[$h->id_param] . '">' . $kriteriaUji . '</td>';
															};
															echo '<td style="vertical-align: top;">' . $h->external_nama_lengkap . $viewButton . '<div class="mb-1"></div>' . $fileCv . $tipe . $viewContent . '</td>';
															if($pengajuan->next_urutan == 9){
																echo '<td style="vertical-align: top;">' . $deleteButton . '</td>';																
															}else {
																echo '<td style="vertical-align: top;"></td>';
															}
															echo '</tr>';
														};
														$paramGrop = $h->id_param;
													};
												};
												?>
											</tbody>
										</table>
									</div>
									</p>
									@else
									<p class="card-text">
									<div class="table-responsive">
										<table id="example88" class="table table-bordered">
											<thead>
												<tr>
													<th style="text-align:center; width:2%">No.</th>
													<th style="text-align:center; width:10%">Nama Pelatihan</th>
													<th style="text-align:center; width:15%">Nama Pengajar</th>
												</tr>
											</thead>
											<tbody>
												<?php
												$i = 0;
												if (!empty($pic_ppc)) {
													// Set rowspan group no
													$paramGrop = null;
													$paramGrop2 = null;
													$rowspanGroup = array();
													$rowspanGroupNo = 0;

													foreach ($pic_ppc as $index => $item) {
														$rowspanGroupNo = ($item->id_param != $paramGrop2) ? 1 : $rowspanGroupNo + 1;
														$rowspanGroup[$item->id_param] = $rowspanGroupNo;
														$paramGrop2 = $item->id_param;
													};
													// END ## Set rowspan group no

													foreach ($pic_ppc as $h) {
														$info1 = $h->id_tr;
														$suratTugas = '';
														$tipe = (!is_null($h->tipe)) ? '<button class="btn btn-light btn-sm" style="opacity: 1;" disabled>' . $h->tipe . '</button>' : '';
														$i = ($h->id_param != $paramGrop) ? $i + 1 : $i;
														$kriteriaUji = ($h->id_param != $paramGrop) ? $h->kriteria_uji : '';
														$kriteriaNo = ($h->id_param != $paramGrop) ? $i : '';

														if (is_null($h->external_user_id)) {
															// Internal
															if (!is_null($h->file_surat_tugas)) {
																$suratTugas_path = URL::to('/') . '/surat_tugas/' . $h->file_surat_tugas;
																$suratTugas = '<a href="' . $suratTugas_path . '" target="_blank" class="btn btn-default btn-sm mr-1"><i class="fa fa-download"></i> Surat Tugas</a>';
															};
															echo '<tr>';
															if ($h->id_param != $paramGrop) {
																echo '<td align="center" style="vertical-align: top;" rowspan="' . $rowspanGroup[$h->id_param] . '">' . $kriteriaNo . '.</td>';
																echo '<td style="vertical-align: top;" rowspan="' . $rowspanGroup[$h->id_param] . '">' . $kriteriaUji . '</td>';
															};
															echo '<td style="vertical-align: top;">' . $h->name . '<div class="mb-1"></div>' . $suratTugas . $tipe . '</td>';
															echo '</tr>';
														} else {
															// External
															if (!is_null($h->external_file_cv)) {
																$fileCv_path = URL::to('/') . '/pengajar/' . $h->external_file_cv;
																$fileCv = '<a href="' . $fileCv_path . '" target="_blank" class="btn btn-default btn-sm mr-1"><i class="fa fa-download"></i> Curriculum Vitae</a>';
															};
															$viewButton = '<span class="badge badge-warning ml-2"><a class="text-white" data-toggle="collapse" href="#cx__pengajar-detail-' . $info1 . '" title="Lihat Rincian">External</a></span>';
															$viewContent = '
																		<div class="collapse" id="cx__pengajar-detail-' . $info1 . '">
																			<div class="card card-body mt-2 p-2" style="font-size: 10pt;">
																				Nama Lengkap : ' . $h->external_nama_lengkap . ' <br>
																				NIP : ' . $h->external_nip . ' <br>
																				NPWP : ' . $h->external_npwp . ' <br>
																				No. Telp : ' . $h->external_no_telp . ' <br>
																				Email : ' . $h->external_email . '
																			</div>
																		</div>
																	';
															echo '<tr>';
															if ($h->id_param != $paramGrop) {
																echo '<td align="center" style="vertical-align: top;" rowspan="' . $rowspanGroup[$h->id_param] . '">' . $kriteriaNo . '.</td>';
																echo '<td style="vertical-align: top;" rowspan="' . $rowspanGroup[$h->id_param] . '">' . $kriteriaUji . '</td>';
															};
															echo '<td style="vertical-align: top;">' . $h->external_nama_lengkap . $viewButton . '<div class="mb-1"></div>' . $fileCv . $tipe . $viewContent . '</td>';
															echo '</tr>';
														};
														$paramGrop = $h->id_param;
													};
												};
												?>
											</tbody>
										</table>
									</div>
									</p>
									@endif
								</td>
							</tr>
							<!-- Jadwal Kegiatan -->
							<tr style="background-color:#ddd!important">
								<td colspan="3" align="left" class="form-control-label">
									Jadwal Kegiatan
								</td>
							</tr>
							<tr style="vertical-align:middle;">
								<td colspan="3" align="right" class="form-control-label">
									@if($oto->jadwal == 1)
									<button type="button" class="btn btn-success float-left tambahjdw" style="margin-bottom: 3px; width: 200px;"><i class="fa fa-calendar"></i> Penentuan Jadwal</button>
									@endif
									<table id="example88" class="table table-bordered table-striped">
										<thead>
											<tr>
												<th style="text-align:center; width:4%">No.</th>
												<th style="text-align:center; width:10%">Jumlah Hari</th>
												<th style="text-align:center; width:27%">Tanggal Mulai</th>
												<th style="text-align:center; width:27%">Tanggal Selesai</th>
											</tr>
										</thead>
										<tbody>
											<?php
											if (!empty($jadwal)) {
												$i = 1;
												foreach ($jadwal as $jdw) {
													echo '<tr class="cx__jadwalKegiatan-item">';
													echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
													echo '<td style="vertical-align: middle;">' . $jdw->jml_hari . '</td>';
													echo '<td style="vertical-align: middle;">' . date('Y-m-d', strtotime($jdw->tgl_mulai)) . '</td>';
													echo '<td style="vertical-align: middle;"> ' . date('Y-m-d', strtotime($jdw->tgl_berakhir)) . '</td>';
													echo '</tr>';
												}
											}
											?>
										</tbody>
									</table>
								</td>
							</tr>
							<!-- END ## Jadwal Kegiatan -->

							<!-- Materi -->
								@if($pengajuan->next_urutan >= 12)
								<tr style="background-color:#ddd!important">
									<td colspan="3" align="left" class="form-control-label">
										Link Materi
									</td>
								</tr>
								<tr style="vertical-align:middle;">
									<td colspan="3" align="left" class="form-control-label">
										@if($pengajuan->next_urutan == 12)
										<button type="button" class="btn btn-success action-add-materi" style="margin-bottom: 3px; width: 200px;"><i class="fa fa-plus"></i> Tambah Materi</button>
										@endif

										<table id="example88" class="table table-bordered table-striped">
											<thead>
												<tr>
													<th style="text-align:center; width:4%">No.</th>
													<th style="text-align:center; width:20%">Judul</th>
													<th style="text-align:center; width:20%">Berkas</th>
													@if($pengajuan->next_urutan == 12)
													<th style="text-align:center; width:5%">Action</th>
													@endif
												</tr>
											</thead>
											<tbody>
												<?php
												if (!empty($materi_exist)) {
													$i = 1;
													foreach ($materi_exist as $itemMateri) {
														$materiLampiran = DB::table('tbl_dok_materi')->where('id_materi', $itemMateri->materi_id)->get();

														echo '<tr>';
														echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
														echo '<td style="vertical-align: middle;">' . $itemMateri->jenis_pelatihan . '</td>';
														echo '<td style="vertical-align: middle;">';
														if (count($materiLampiran) > 0) {
															foreach ($materiLampiran as $index => $itemMateriLampiran) {
																$lampiranPath = URL('sert2/' . $itemMateriLampiran->filename);
																$lampiranLink = '<a href="' . $lampiranPath . '" target="_blank" ><i class="fa fa-download"></i> Download </a>';
																$lampiranKeterangan = (!is_null($itemMateriLampiran->keterangan) && !empty($itemMateriLampiran->keterangan)) ? $itemMateriLampiran->keterangan : '-';

																echo '
																	' . $lampiranLink . ' <br>
																	Keterangan: ' . $lampiranKeterangan . '
																	<hr class="mb-1 mt-1 border-dashed">
																';
															};
														} else {
															echo '-';
														};
														echo '</td>';
														if ($pengajuan->next_urutan == 12) {
															echo '<td style="vertical-align: middle;"><button type="button" id="' . $itemMateri->id . '" class="btn btn-danger action-delete-materi"><i class="fa fa-trash"></i> Delete</button></td>';
														}
														echo '</tr>';
													};
												};
												?>
											</tbody>
										</table>
									</td>
								</tr>
								@endif
							<!-- END ## Materi -->

							<!-- Materi -->
							@if($pengajuan->next_urutan >= 12)
								<tr style="background-color:#ddd!important">
									<td colspan="3" align="left" class="form-control-label">
										Rundown
									</td>
								</tr>
								<tr style="vertical-align:middle;">
									<td colspan="3" align="left" class="form-control-label">
										@if($pengajuan->next_urutan == 12)
										<button type="button" class="btn btn-success action-add-rundown" style="margin-bottom: 3px; width: 200px;"><i class="fa fa-plus"></i> Tambah Rundown</button>
										@endif

										<table id="example88" class="table table-bordered table-striped">
											<thead>
												<tr>
													<th style="text-align:center; width:4%">No.</th>
													<th style="text-align:center; width:20%">Rundown</th>
													<th style="text-align:center; width:20%">Keterangan</th>
													@if($pengajuan->next_urutan == 12)
													<th style="text-align:center; width:5%">Action</th>
													@endif
												</tr>
											</thead>
											<tbody>
												<?php
												if (!empty($rundown)) {
													$i = 1;
													foreach ($rundown as $row) {
														echo '<tr>';
														echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
														echo '<td style="vertical-align: middle;">';
															$lampiranPath = URL('rundown/' . $row->rundown);
															$lampiranLink = '<a href="' . $lampiranPath . '" target="_blank" ><i class="fa fa-download"></i> Download </a>';

															echo $lampiranLink;
														echo '</td>';
														echo '<td style="vertical-align: middle;">' . $row->keterangan . '</td>';
														if ($pengajuan->next_urutan == 12) {
															echo '<td style="vertical-align: middle;"><button type="button" id="' . $row->id . '" class="btn btn-danger action-delete-rundown"><i class="fa fa-trash"></i> Delete</button></td>';
														}
														echo '</tr>';
													};
												};
												?>
											</tbody>
										</table>
									</td>
								</tr>
								@endif
							<!-- END ## Materi -->

							<!-- Dokumen Pelaksanaan -->
								@if($pengajuan->next_urutan >= 13)
								<tr style="background-color:#ddd!important">
									<td colspan="3" align="left" class="form-control-label">
										Dokumen Pelaksanaan
									</td>
								</tr>
								<tr style="vertical-align:middle;">
									<td colspan="3" align="left" class="form-control-label">
										@if($pengajuan->next_urutan == 13 || $pengajuan->next_urutan == 15)
										<button type="button" class="btn btn-success action-add-dok_pelaksanaan" style="margin-bottom: 3px; width: 200px;"><i class="fa fa-plus"></i> Tambah Dokumen</button>
										@endif
										<table id="example88" class="table table-bordered table-striped">
											<thead>
												<tr>
													<th style="text-align:center; width:4%">No.</th>
													<th style="text-align:center; width:25%">Berkas</th>
													<th style="text-align:center;">Pre Test</th>
													<th style="text-align:center;">Post Test</th>
													<th style="text-align:center; width:10%">Status</th>
													@if($pengajuan->next_urutan == 13 || $pengajuan->next_urutan == 15)
													<th style="text-align:center; width:23%">Action</th>
													@endif
												</tr>
											</thead>
											<tbody>
												<?php
												if (!empty($dok_pelaksanaan_exist)) {
													$i = 1;
													foreach ($dok_pelaksanaan_exist as $item) {
														$dokPelaksanaan_path = URL::to('dok_pelaksanaan/');
														$daftarHadir_link = (!is_null($item->file_daftar_hadir)) ? '<a href="' . $dokPelaksanaan_path . $item->file_daftar_hadir . '" target="_blank"><i class="fa fa-download"></i> Daftar Hadir</a><br/>' : null;
														$evaluasiKegiatan_link = (!is_null($item->file_evaluasi_kegiatan)) ? '<a href="' . $dokPelaksanaan_path . $item->file_evaluasi_kegiatan . '" target="_blank"><i class="fa fa-download"></i> Evaluasi Kegiatan</a><br/>' : null;
														$tandaTerimaSeminar_link = (!is_null($item->file_tanda_terima_seminar)) ? '<a href="' . $dokPelaksanaan_path . $item->file_tanda_terima_seminar . '" target="_blank"><i class="fa fa-download"></i> Tanda Terima Seminar Kit</a><br/>' : null;
														$tandaTerimaSertifikat_link = (!is_null($item->file_tanda_terima_sertifikat)) ? '<a href="' . $dokPelaksanaan_path . $item->file_tanda_terima_sertifikat . '" target="_blank"><i class="fa fa-download"></i> Tanda Terima Sertifikat</a>' : null;

														echo '<tr class="cx__dokumenPelaksanaan-item">';
														echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
														echo '<td style="vertical-align: middle;">
															' . $daftarHadir_link . '
															' . $evaluasiKegiatan_link . '
															' . $tandaTerimaSeminar_link . '
															' . $tandaTerimaSertifikat_link . '
														</td>';
														echo '<td style="vertical-align: middle;">' . $item->pre_test . '</td>';
														echo '<td style="vertical-align: middle;">' . $item->post_test . '</td>';
														echo '<td style="vertical-align: middle;">' . $item->status . '</td>';
														if ($pengajuan->next_urutan == 13 || $pengajuan->next_urutan == 15) {
															echo '<td style="vertical-align: middle;">';
																if(is_null($item->file_tanda_terima_seminar) && is_null($item->file_tanda_terima_sertifikat)){
																	echo '<button type="button" id="' . $item->id . '" class="btn btn-primary action-update-dok_pelaksanaan"><i class="fa fa-plus"></i> Upload Tanda Terima</button>';
																}
																echo '<button type="button" id="' . $item->id . '" class="btn btn-danger action-delete-dok_pelaksanaan"><i class="fa fa-trash"></i> Delete</button>';
															echo '</td>';
														}
														echo '</tr>';
													}
												}
												?>
											</tbody>
										</table>
									</td>
								</tr>
								@endif
							<!-- END ## Dokumen Pelaksanaan -->

							<!-- Hasil Evaluasi -- OLD -->
								<!-- <tr style="background-color:#ddd!important">
									<td colspan="3" align="left" class="form-control-label">
										Hasil Evaluasi
									</td>
								</tr>
								<tr style="vertical-align:middle;">
									<td width="100%" align="right" colspan="3" class="form-control-label">
										@if($oto->huji == 1)
										<p class="card-text">
										<div class="table-responsive">
											<table id="example88" class="table table-bordered table-striped">
												<thead>
													<tr>
														<th style="text-align:center; width:4%">No.</th>
														<th style="text-align:center; width:10%">Kode Produk</th>
														<th style="text-align:center; width:10%">Nama Pelatih</th>
														<th style="text-align:center; width:8%">Kehadiran</th>
														<th style="text-align:center; width:15%">Mendapatkan Sertifikat?</th>
													</tr>
												</thead>
												<tbody>
													<?php
													// $i = 1;
													// if (!empty($pic_ppc)) {
													// 	foreach ($pic_ppc as $h) {
													// 		$info2 = $h->id_param;
													// 		if ($h->st == 2) {
													// 			$status = "Approve";
													// 		} else if ($h->st == 3) {
													// 			$status = "Reject";
													// 		} else {
													// 			$status = "Update Analis";
													// 		}

													// 		echo '<tr>';
													// 		echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
													// 		echo '<td style="vertical-align: middle;">' . $h->kode_sample . '</td>';
													// 		echo '<td style="vertical-align: middle;">' . $h->name . '</td>';

													// 		$temp_jumlahKehadiran = ($h->jumlah_kehadiran) ? $h->jumlah_kehadiran : 0;
													// 		$temp_mendapatSertifikat_1 = ($h->mendapat_sertifikat === 1) ? 'checked' : '';
													// 		$temp_mendapatSertifikat_2 = ($h->mendapat_sertifikat === 0) ? 'checked' : '';
													// 		$temp_mendapatSertifikat_label = ($h->mendapat_sertifikat === 1) ? 'Ya' : 'Tidak';

													// 		if (!empty($role_urutan) && ($next_urutan == $role_urutan->urutan && $inbox->status < 3 && $no_berita_acara != '')) {
													// 			echo '
													// 				<td>
													// 					<div class="input-group mb-3">
													// 						<input type="number" name="hasil_evaluasi[jumlah_kehadiran][' . $h->id . ']" class="form-control hasil_evaluasi-jumlah_kehadiran" data-index="' . $h->id . '" value="' . $temp_jumlahKehadiran . '" min="0" max="100" placeholder="%" />
													// 						<div class="input-group-append">
													// 							<span class="input-group-text">%</span>
													// 						</div>
													// 					</div>
													// 				</td>
													// 				<td>
													// 					<div class="form-group">
													// 						<div class="form-check form-check-inline">
													// 							<input class="form-check-input hasil_evaluasi-mendapat_sertifikat" type="radio" name="hasil_evaluasi[mendapat_sertifikat][' . $h->id . ']" data-index="' . $h->id . '" id="mendapat_sertifikat-' . $h->id . '-1" value="1" ' . $temp_mendapatSertifikat_1 . '>
													// 							<label class="form-check-label" for="mendapat_sertifikat-' . $h->id . '-1">Ya</label>
													// 						</div>
													// 						<div class="form-check form-check-inline">
													// 							<input class="form-check-input hasil_evaluasi-mendapat_sertifikat" type="radio" name="hasil_evaluasi[mendapat_sertifikat][' . $h->id . ']" data-index="' . $h->id . '" id="mendapat_sertifikat-' . $h->id . '-2" value="0" ' . $temp_mendapatSertifikat_2 . '>
													// 							<label class="form-check-label" for="mendapat_sertifikat-' . $h->id . '-2">Tidak</label>
													// 						</div>
													// 					</div>
													// 				</td>
													// 			';
													// 		} else {
													// 			echo '
													// 				<td>' . $temp_jumlahKehadiran . ' %</td>
													// 				<td>' . $temp_mendapatSertifikat_label . '</td>
													// 			';
													// 		};

													// 		echo '</tr>';
													// 	}
													// }
													?>
												</tbody>
												@if(!empty($role_urutan))
												@if ($next_urutan == $role_urutan->urutan && $inbox->status < 3 && $no_berita_acara !='' ) <tfoot>
													<tr>
														<td colspan="5" class="text-right">
															<button class="btn btn-success hasil_evaluasi-action-save" disabled>
																<i class="fa fa-save"></i> Simpan Hasil Evaluasi
															</button>
														</td>
													</tr>
													</tfoot>
													@endif
													@endif
											</table>
										</div>
										</p>
										@endif
									</td>
								</tr> -->
							<!-- END ## Hasil Evaluasi -- OLD -->

							<!-- Hasil Evaluasi -->
								<tr style="background-color:#ddd!important">
									<td colspan="3" align="left" class="form-control-label">
										Hasil Evaluasi
									</td>
								</tr>
								<tr style="vertical-align:middle;">
									<td width="100%" colspan="3">
										@if ($pengajuan->next_urutan == 15 && is_null($hasil_evaluasi_exist))
										<div class="form-group row">
											<label class="col-sm-2 col-form-label" required>Hasil Evaluasi</label>
											<div class="col-sm-10">
												<input type="file" name="file_hasil_evaluasi" id="he-file_hasil_evaluasi" class="form-control" />
												<!-- Jangan di hapus biar gk error -->
												<input type="file" name="file_draft_sertifikat" id="he-file_draft_sertifikat" class="form-control" style="display: none;" />
												<!-- END ## Jangan di hapus biar gk error -->
												@if (!is_null($hasil_evaluasi_exist->file_hasil_evaluasi))
												<div class="mt-1">
													<small>
														<a href="#" target="_blank" class="he-file_hasil_evaluasi-exist">
															<i class="fa fa-download"></i>
															{{ $hasil_evaluasi_exist->file_hasil_evaluasi }}
														</a>
													</small>
												</div>
												@endif
											</div>
										</div>
										<div class="form-group row">
											<label class="col-sm-2 col-form-label">Sertifikat</label>
											<div class="col-sm-10">
												<div class="row">
													<div class="col-sm-12">
														<div class="p-2" style="border: 1px solid #ccc;">
															
															<div class="row">
																<div class="col-sm-12 mb-1"></div>
																<label class="col-sm-3 col-form-label" required>Tanggal Pelatihan</label>
																<div class="col-sm-9">
																	<input type="text" name="sertifikat_tanggal_pelatihan" class="form-control pelatihan_sertifikat-tanggal_pelatihan" value="<?= isset($sertifikat_tanggal_pelatihan) ? $sertifikat_tanggal_pelatihan : '-' ?>" style="color:#51575d;" readonly />
																</div>
																<div class="col-sm-12 mb-1"></div>
																<label class="col-sm-3 col-form-label" required>Nama Pelatihan</label>
																<div class="col-sm-9">
																	<select name="sertifikat_nama_pelatihan" id="sertifikat_nama_pelatihan" class="form-control pelatihan_sertifikat-nama_pelatihan">
																		<option value="">-- Pilih --</option>
																		@foreach($sample as $row)
																			<option value="<?= $row->ket_sample ?>"><?= $row->ket_sample ?></option>
																		@endforeach
																	</select>
																	<!-- <input type="text" name="sertifikat_nama_pelatihan" class="form-control pelatihan_sertifikat-nama_pelatihan" value="<?php //(count($sertifikat_exist) > 0) ? $sertifikat_exist[0]->nama_pelatihan : '' ?>" <?php //(count($sertifikat_exist) > 0) && isset($sertifikat_exist[0]->nama_pelatihan) ? 'readonly' : '' ?> style="color:#51575d;" /> -->
																</div>
																<div class="col-sm-12 mb-1"></div>
																<label class="col-sm-3 col-form-label" required>Tanggal Pengesahan</label>
																<div class="col-sm-9">
																	<input type="text" name="sertifikat_tanggal_pengesahan" class="form-control pelatihan_sertifikat-tanggal_pengesahan date-picker" value="<?= (count($sertifikat_exist) > 0) ? $sertifikat_exist[0]->tanggal_pengesahan : '' ?>" <?php //(count($sertifikat_exist) > 0) && isset($sertifikat_exist[0]->tanggal_pengesahan) ? 'readonly' : '' ?> style="color:#51575d;" />
																</div>
																<div class="col-sm-12 mt-3">
																	<table class="table table-sm table-bordered table-hover">
																		<thead>
																			<tr>
																				<th>Sertifikat</th>
																				<th>Pelatihan</th>
																				<th width="220">Status Team Pengajar</th>
																				<th width="180">Action</th>
																			</tr>
																		</thead>
																		<tbody>
																				<!-- Generate Peserta -->
																					@if ($pengajuan->is_perusahaan == 1)
																						<!-- Perusahaan -->
																						<?php if (!is_null($daftar_peserta_exist) && !empty($daftar_peserta_exist) && count($daftar_peserta_exist) > 0) : ?>
																							<?php if(count($sertifikat_exist) == 0){ ?>
																								<?php foreach ($daftar_peserta_exist as $index => $item) : ?>
																									<?php $pesertaPerusahaan_refId = 'P' . $item->id ?>
																									<?php foreach ($sample as $sampleRow) { ?>
																										<tr class="sertifikat-item-<?= $pesertaPerusahaan_refId ?>">
																											<td>
																												Nomor: <span class="sertifikat-item-nomor-<?= $pesertaPerusahaan_refId ?>">-</span> <br>
																												Nama : <?= (!is_null($item->nama_lengkap) && !empty($item->nama_lengkap)) ? $item->nama_lengkap : '-' ?>
																												<input type="hidden" name="sertifikat_item_nama[<?= $pesertaPerusahaan_refId ?>]" class="sertifikat-item-nama-<?= $pesertaPerusahaan_refId ?>" value="<?= (!is_null($item->nama_lengkap) && !empty($item->nama_lengkap)) ? $item->nama_lengkap : '' ?>" readonly />
																												<input type="hidden" name="sertifikat_item_tipe[<?= $pesertaPerusahaan_refId ?>]" class="sertifikat-item-tipe-<?= $pesertaPerusahaan_refId ?>" value="Peserta" readonly />
																											</td>
																											<td><?= $sampleRow->ket_sample ?></td>
																											<td>Peserta</td>
																											<td>
																												<button class="btn btn-primary btn-sm action-generate-sertifikat action-generate-sertifikat-<?= $pesertaPerusahaan_refId ?>" ref-id="<?= $pesertaPerusahaan_refId ?>">
																													Generate Sertifikat
																												</button>
																												<div class="sertifikat-item-link-<?= $pesertaPerusahaan_refId ?>"></div>
																											</td>
																										</tr>
																									<?php } ?>
																								<?php endforeach ?>
																							<?php } else { ?>
																								<?php 
																									$processedCombinations = [];

																									// Menyimpan kombinasi nama, tipe, dan ket_sample dari sertifikat yang sudah ada
																									foreach ($sertifikat_exist as $row) {
																										$existingName = $row->nama_peserta;
																										$existingTipe = $row->tipe;
																										$existingPelatihan = $row->nama_pelatihan;  // Pastikan ini merujuk ke pelatihan yang benar
																										$processedCombinations[] = $existingName . '-' . $existingTipe . '-' . $existingPelatihan;
																									}
																									

																									// Cek setiap peserta dan sample untuk memastikan apakah sudah ada kombinasi yang cocok
																									foreach ($daftar_peserta_exist as $index => $item) {
																										$pesertaPerusahaan_refId = 'P' . $item->id;
																										foreach ($sample as $sampleRow) {
																											$combinationToCheck = $item->nama_lengkap . '-' . 'Peserta' . '-' . $sampleRow->ket_sample;

																											// Jika kombinasi belum ada, tampilkan
																											if (!in_array($combinationToCheck, $processedCombinations)): ?>
																												<tr class="sertifikat-item-<?= $pesertaPerusahaan_refId ?>">
																													<td>
																														Nomor: <span class="sertifikat-item-nomor-<?= $pesertaPerusahaan_refId ?>">-</span> <br>
																														Nama : <?= (!is_null($item->nama_lengkap) && !empty($item->nama_lengkap)) ? $item->nama_lengkap : '-' ?>
																														<input type="hidden" name="sertifikat_item_nama[<?= $pesertaPerusahaan_refId ?>]" class="sertifikat-item-nama-<?= $pesertaPerusahaan_refId ?>" value="<?= (!is_null($item->nama_lengkap) && !empty($item->nama_lengkap)) ? $item->nama_lengkap : '' ?>" readonly />
																														<input type="hidden" name="sertifikat_item_tipe[<?= $pesertaPerusahaan_refId ?>]" class="sertifikat-item-tipe-<?= $pesertaPerusahaan_refId ?>" value="Peserta" readonly />
																													</td>
																													<td><?= $sampleRow->ket_sample ?></td> <!-- Menampilkan ket_sample -->
																													<td>Peserta</td>
																													<td>
																														<button class="btn btn-primary btn-sm action-generate-sertifikat action-generate-sertifikat-<?= $pesertaPerusahaan_refId ?>" ref-id="<?= $pesertaPerusahaan_refId ?>">
																															Generate Sertifikat
																														</button>
																														<div class="sertifikat-item-link-<?= $pesertaPerusahaan_refId ?>"></div>
																													</td>
																												</tr>
																											<?php endif;
																										}
																									}
																								?>
																							<?php } ?>

																						<?php endif ?>
																					@else
																						<!-- individu -->
																							<?php if($datas->nama_peserta != $pengajuan->nama_lengkap_ijazah) : ?>
																								<?php if(count($sertifikat_exist) == 0){ ?>
																									<!-- Jika belum ada sertifikat, tampilkan semua sample -->
																									<?php foreach ($sample as $sampleRow) { ?>
																									<tr class="sertifikat-item-0">
																										<td>
																											Nomor: <span class="sertifikat-item-nomor-0">-</span> <br>
																											Nama: <?= !is_null($pengajuan->nama_lengkap_ijazah) ? $pengajuan->nama_lengkap_ijazah : '-' ?>
																											<input type="hidden" name="sertifikat_item_nama[0]" class="sertifikat-item-nama-0" value="<?= !is_null($pengajuan->nama_lengkap_ijazah) ? $pengajuan->nama_lengkap_ijazah : '' ?>" readonly />
																											<input type="hidden" name="sertifikat_item_tipe[0]" class="sertifikat-item-tipe-0" value="Peserta" readonly />
																										</td>
																										<td><?= $sampleRow->ket_sample ?></td> <!-- Menampilkan ket_sample -->
																										<td>Peserta</td>
																										<td>
																											<button class="btn btn-primary btn-sm action-generate-sertifikat action-generate-sertifikat-0" ref-id="0">
																												Generate Sertifikat
																											</button>
																											<div class="sertifikat-item-link-0"></div>
																										</td>
																									</tr>
																									<?php } ?>
																								<?php } else { ?>
																									<!-- Jika sudah ada sertifikat, cek kombinasi yang sudah ada -->
																									<?php 
																										$processedCombinations = [];

																										// Menyimpan kombinasi nama, tipe, dan pelatihan dari sertifikat yang sudah ada
																										foreach ($sertifikat_exist as $row) {
																											$existingName = $row->nama_peserta;
																											$existingTipe = $row->tipe;
																											$existingPelatihan = $row->nama_pelatihan;  // Pastikan ini merujuk ke pelatihan yang benar
																											$processedCombinations[] = $existingName . '-' . $existingTipe . '-' . $existingPelatihan;
																										}

																										// Cek setiap sampleRow untuk memastikan apakah sudah ada kombinasi yang cocok
																										foreach ($sample as $sampleRow) {
																											$combinationToCheck = $pengajuan->nama_lengkap_ijazah . '-' . 'Peserta' . '-' . $sampleRow->ket_sample;

																											// Jika kombinasi belum ada, tampilkan
																											if (!in_array($combinationToCheck, $processedCombinations)):
																									?>
																										<tr class="sertifikat-item-0">
																											<td>
																												Nomor: <span class="sertifikat-item-nomor-0">-</span> <br>
																												Nama: <?= !is_null($pengajuan->nama_lengkap_ijazah) ? $pengajuan->nama_lengkap_ijazah : '-' ?>
																												<input type="hidden" name="sertifikat_item_nama[0]" class="sertifikat-item-nama-0" value="<?= !is_null($pengajuan->nama_lengkap_ijazah) ? $pengajuan->nama_lengkap_ijazah : '' ?>" readonly />
																												<input type="hidden" name="sertifikat_item_tipe[0]" class="sertifikat-item-tipe-0" value="Peserta" readonly />
																											</td>
																											<td><?= $sampleRow->ket_sample ?></td> <!-- Menampilkan ket_sample -->
																											<td>Peserta</td>
																											<td>
																												<button class="btn btn-primary btn-sm action-generate-sertifikat action-generate-sertifikat-0" ref-id="0">
																													Generate Sertifikat
																												</button>
																												<div class="sertifikat-item-link-0"></div>
																											</td>
																										</tr>
																									<?php endif; } ?>
																								<?php } ?>
																							<?php else: ?>
																							<?php endif ?>
																					@endif
																				<!-- Generate Pengajar -->
																					<?php if (!is_null($pic_ppc) && !empty($pic_ppc)) : ?>
																						<?php if(count($sertifikat_exist) == 0){ ?>
																							<?php foreach ($pic_ppc as $index => $item) : ?>
																								<?php if($datas->nama_peserta != $item->name && is_null($item->external_user_id) || $datas->nama_peserta != $item->external_nama_lengkap && !is_null($item->external_user_id)) : ?>
																									<?php foreach ($sample as $sampleRow) { ?>
																										<tr class="sertifikat-item-<?= $item->id ?>">
																											<td>
																												<?php if (!is_null($item->external_user_id)) : ?>
																													<!-- External -->
																													Nomor: <span class="sertifikat-item-nomor-<?= $item->id ?>">-</span> <br>
																													Nama : <?= (!is_null($item->external_nama_lengkap) && !empty($item->external_nama_lengkap)) ? $item->external_nama_lengkap : '-' ?>
																													<input type="hidden" name="sertifikat_item_nama[<?= $item->id ?>]" class="sertifikat-item-nama-<?= $item->id ?>" value="<?= (!is_null($item->external_nama_lengkap) && !empty($item->external_nama_lengkap)) ? $item->external_nama_lengkap : '' ?>" readonly />
																													<input type="hidden" name="sertifikat_item_tipe[<?= $item->id ?>]" class="sertifikat-item-tipe-<?= $item->id ?>" value="<?= $item->tipe ?>" readonly />
																												<?php else : ?>
																													<!-- Internal -->
																													Nomor: <span class="sertifikat-item-nomor-<?= $item->id ?>">-</span> <br>
																													Nama : <?= (!is_null($item->name) && !empty($item->name)) ? $item->name : '-' ?>
																													<input type="hidden" name="sertifikat_item_nama[<?= $item->id ?>]" class="sertifikat-item-nama-<?= $item->id ?>" value="<?= (!is_null($item->name) && !empty($item->name)) ? $item->name : '' ?>" readonly />
																													<input type="hidden" name="sertifikat_item_tipe[<?= $item->id ?>]" class="sertifikat-item-tipe-<?= $item->id ?>" value="<?= $item->tipe ?>" readonly />
																												<?php endif ?>
																											</td>
																											<td><?= $sampleRow->ket_sample ?></td>
																											<td>
																												<div class="cx__sertifikat-tipe-displayed" style="display: none;">
																													<span class="cx__sertifikat-tipe-label-temp-<?= $item->id_tr ?>"><?= $item->tipe ?></span>
																												</div>
																												<div class="cx__sertifikat-tipe-editable">
																													<a href="javascript:;" class="cx__sertifikat-tipe-label cx__sertifikat-tipe-label-<?= $item->id_tr ?>" ref-id="<?= $item->id_tr ?>">
																														<span class="cx__sertifikat-tipe-label-temp-<?= $item->id_tr ?>"><?= $item->tipe ?></span>
																														<i class="fa fa-edit" style="font-size: 11px;"></i>
																													</a>
																													<div class="cx__sertifikat-tipe-input-wrapper-<?= $item->id_tr ?>" style="display: none;">
																														<input type="text" class="form-control cx__sertifikat-tipe-input cx__sertifikat-tipe-input-<?= $item->id_tr ?>" ref-id="<?= $item->id_tr ?>" value="<?= $item->tipe ?>" />
																														<small>*Tekan <b>Enter</b> untuk menyimpan.</small>
																													</div>
																												</div>
																											</td>
																											<td>
																												<button class="btn btn-primary btn-sm action-generate-sertifikat action-generate-sertifikat-<?= $item->id ?>" ref-id="<?= $item->id ?>">
																													Generate Sertifikat
																												</button>
																												<div class="sertifikat-item-link-<?= $item->id ?>"></div>
																											</td>
																										</tr>
																									<?php } ?>
																								<?php endif ?>
																							<?php endforeach ?>
																						<?php }else{ ?>
																							<?php 
																								// Inisialisasi array untuk melacak kombinasi nama, tipe, dan pelatihan yang sudah diproses
																								$processedCombinations = [];
																								
																								// Menyimpan kombinasi nama, tipe, dan pelatihan dari sertifikat yang sudah ada
																								foreach ($sertifikat_exist as $row) {
																									$existingName = $row->nama_peserta;
																									$existingTipe = $row->tipe;
																									$existingPelatihan = $row->nama_pelatihan;  // Pastikan ini merujuk ke pelatihan yang benar
																									$processedCombinations[] = $existingName . '-' . $existingTipe . '-' . $existingPelatihan;
																								}
																							?>

																							<?php foreach ($pic_ppc as $index => $item) : ?>
																								<?php 
																									// Tentukan nama dan tipe yang digunakan untuk pengecekan
																									$nameToCheck = !is_null($item->external_user_id) ? $item->external_nama_lengkap : $item->name;
																									$tipeToCheck = $item->tipe;
																									
																									// Cek setiap item dari $sample untuk mendapatkan ket_sample
																									foreach ($sample as $sampleRow) {
																										$combinationToCheck = $nameToCheck . '-' . $tipeToCheck . '-' . $sampleRow->ket_sample;

																										// Cek jika kombinasi nama, tipe, dan pelatihan belum ada dalam sertifikat yang sudah ada
																										if (!in_array($combinationToCheck, $processedCombinations)) :
																											// Jika belum ada, maka tampilkan data ini dan tambahkan kombinasi ke dalam array yang sudah diproses
																											$processedCombinations[] = $combinationToCheck;
																								?>
																											<tr class="sertifikat-item-<?= $item->id ?>">
																												<td>
																													<?php if (!is_null($item->external_user_id)) : ?>
																														<!-- External -->
																														Nomor: <span class="sertifikat-item-nomor-<?= $item->id ?>">-</span> <br>
																														Nama : <?= (!is_null($item->external_nama_lengkap) && !empty($item->external_nama_lengkap)) ? $item->external_nama_lengkap : '-' ?>
																														<input type="hidden" name="sertifikat_item_nama[<?= $item->id ?>]" class="sertifikat-item-nama-<?= $item->id ?>" value="<?= (!is_null($item->external_nama_lengkap) && !empty($item->external_nama_lengkap)) ? $item->external_nama_lengkap : '' ?>" readonly />
																														<input type="hidden" name="sertifikat_item_tipe[<?= $item->id ?>]" class="sertifikat-item-tipe-<?= $item->id ?>" value="<?= $item->tipe ?>" readonly />
																													<?php else : ?>
																														<!-- Internal -->
																														Nomor: <span class="sertifikat-item-nomor-<?= $item->id ?>">-</span> <br>
																														Nama : <?= (!is_null($item->name) && !empty($item->name)) ? $item->name : '-' ?>
																														<input type="hidden" name="sertifikat_item_nama[<?= $item->id ?>]" class="sertifikat-item-nama-<?= $item->id ?>" value="<?= (!is_null($item->name) && !empty($item->name)) ? $item->name : '' ?>" readonly />
																														<input type="hidden" name="sertifikat_item_tipe[<?= $item->id ?>]" class="sertifikat-item-tipe-<?= $item->id ?>" value="<?= $item->tipe ?>" readonly />
																													<?php endif ?>
																												</td>
																												<td><?= $sampleRow->ket_sample ?></td>
																												<td>
																													<div class="cx__sertifikat-tipe-displayed" style="display: none;">
																														<span class="cx__sertifikat-tipe-label-temp-<?= $item->id_tr ?>"><?= $item->tipe ?></span>
																													</div>
																													<div class="cx__sertifikat-tipe-editable">
																														<a href="javascript:;" class="cx__sertifikat-tipe-label cx__sertifikat-tipe-label-<?= $item->id_tr ?>" ref-id="<?= $item->id_tr ?>">
																															<span class="cx__sertifikat-tipe-label-temp-<?= $item->id_tr ?>"><?= $item->tipe ?></span>
																															<i class="fa fa-edit" style="font-size: 11px;"></i>
																														</a>
																														<div class="cx__sertifikat-tipe-input-wrapper-<?= $item->id_tr ?>" style="display: none;">
																															<input type="text" class="form-control cx__sertifikat-tipe-input cx__sertifikat-tipe-input-<?= $item->id_tr ?>" ref-id="<?= $item->id_tr ?>" value="<?= $item->tipe ?>" />
																															<small>*Tekan <b>Enter</b> untuk menyimpan.</small>
																														</div>
																													</div>
																												</td>
																												<td>
																													<button class="btn btn-primary btn-sm action-generate-sertifikat action-generate-sertifikat-<?= $item->id ?>" ref-id="<?= $item->id ?>">
																														Generate Sertifikat
																													</button>
																													<div class="sertifikat-item-link-<?= $item->id ?>"></div>
																												</td>
																											</tr>
																										<?php endif; ?>
																									<?php } ?>
																							<?php endforeach; ?>
																						<?php } ?>

																					<?php endif ?>
																				
																					<?php foreach ($sertifikat_exist as $index => $item) : ?>
																						<tr class="sertifikat-item-<?= $item->id ?>">
																							<td>
																								Nomor: <?= $item->nomor ?> <br>
																								Nama: <?= $item->nama_peserta ?>
																							</td>
																							<td><?= $item->nama_pelatihan ?></td>
																							<td><?= $item->tipe ?></td>
																							<td>
																								<a href="{{URL::to('/')}}/templates/_temp_sertifikat_pelatihan/{{$item->file_name}}" target="_blank" class="btn btn-sm btn-pink">
																									Download Sertifikat
																								</a>
																								<input type="hidden" name="sertifikat_item_nama[0]" class="sertifikat-item-nama-0" value="<?= !is_null($pengajuan->nama_lengkap_ijazah) ? $pengajuan->nama_lengkap_ijazah : '' ?>" readonly />
																								<input type="hidden" name="sertifikat_item_tipe[0]" class="sertifikat-item-tipe-0" value="Peserta" readonly />
																								<button class="btn btn-primary btn-sm action-generate-sertifikat-ulang action-generate-sertifikat-ulang-0" ref-id="0">
																									Generate Ulang Sertifikat
																								</button>
																							</td>
																						</tr>
																					<?php endforeach ?>
																				<!-- END Generate Pengajar -->
																		</tbody>
																	</table>
																</div>
															</div>
															
															<b>Silakan Tambah Pengaturan Sertifikat Terlebih Dahulu</b>
															<a href="<?= URL::to('/setting/sertifikat-pelatihan/'.$pengajuan->id_pengajuan) ?>" target="_blank">Klik Disini</a>
															
														</div>
													</div>
												</div>
											</div>
										</div>
										<div class="form-group row">
											<label class="col-sm-2 col-form-label">Sertifikat Lembar Ke-2</label>
											<div class="col-sm-10">
												<input type="file" name="file_sertifikat_lembar2" id="he-file_sertifikat_lembar2" class="form-control" />
												<!-- END ## Jangan di hapus biar gk error -->
												@if (!is_null($hasil_evaluasi_exist->file_sertifikat_lembar2))
												<div class="mt-1">
													<small>
														<a href="#" target="_blank">
															<i class="fa fa-download"></i>
															{{ $hasil_evaluasi_exist->file_sertifikat_lembar2 }}
														</a>
													</small>
												</div>
												@endif
											</div>
										</div>
										<div class="row">
											<div class="col-sm-2">&nbsp;</div>
											<div class="col-sm-10">
												<button type="button" class="btn btn-warning action-save-hasil_evaluasi" <?= ((count($sertifikat_exist) == 0)) ? 'disabled' : '' ?>>Simpan Hasil Evaluasi</button>
											</div>
										</div>
										@else
										@if (!is_null($hasil_evaluasi_exist->file_hasil_evaluasi))
										<a href="{{URL::to('hasil_evaluasi')}}/{{$hasil_evaluasi_exist->file_hasil_evaluasi}}" target="_blank" class="btn btn-default he-file_hasil_evaluasi-exist">
											<i class="fa fa-download"></i> Hasil Evaluasi
										</a>
										@endif
										@if (!is_null($hasil_evaluasi_exist->file_draft_sertifikat))
										<a href="{{URL::to('hasil_evaluasi')}}/{{$hasil_evaluasi_exist->file_draft_sertifikat}}" target="_blank" class="btn btn-info">
											<i class="fa fa-download"></i> Draft Sertifikat
										</a>
										@endif
										<!-- Download sertifikat by generate -->
										@if ((count($sertifikat_exist) > 0))
										<table class="table table-sm table-bordered table-hover mt-2">
											<thead>
												<tr>
													<th>Sertifikat</th>
													<th>Status Team Pengajar</th>
													<th width="180">Action</th>
												</tr>
											</thead>
											<tbody>
												<?php foreach ($sertifikat_exist as $index => $item) : ?>
													<tr class="sertifikat-item-<?= $item->id ?>">
														<td>
															Nomor: <?= $item->nomor ?> <br>
															Nama: <?= $item->nama_peserta ?>
														</td>
														<td><?= $item->tipe ?></td>
														<td>
															<a href="{{URL::to('/')}}/templates/_temp_sertifikat_pelatihan/{{$item->file_name}}" target="_blank" class="btn btn-sm btn-pink">
																Download Sertifikat
															</a>
														</td>
													</tr>
												<?php endforeach ?>
											</tbody>
										</table>
										@endif
										<!-- END ## Download sertifikat by generate -->
										@if (!is_null($hasil_evaluasi_exist->file_sertifikat_lembar2))
										<a href="{{URL::to('hasil_evaluasi')}}/{{$hasil_evaluasi_exist->file_sertifikat_lembar2}}" target="_blank" class="btn btn-default">
											<i class="fa fa-download"></i> Sertifikat Lembar Ke-2
										</a>
										@endif
										@endif

										@if ($pengajuan->next_urutan == 18 && (is_null($hasil_evaluasi_exist->file_draft_laporan_penyelenggaraan)))
											<div class="form-group row mt-3">
												<label class="col-sm-2 col-form-label" required>Draft Laporan Penyelenggaraan Pelatihan</label>
												<div class="col-sm-10">
													<input type="file" name="file_draft_laporan_penyelenggaraan" id="he-file_draft_laporan_penyelenggaraan" class="form-control" />
													@if (!is_null($hasil_evaluasi_exist->file_draft_laporan_penyelenggaraan))
													<div class="mt-1">
														<small>
															<a href="#" target="_blank">
																<i class="fa fa-download"></i>
																{{ $hasil_evaluasi_exist->file_draft_laporan_penyelenggaraan }}
															</a>
														</small>
													</div>
													@endif
												</div>
											</div>
											<div class="row">
												<div class="col-sm-2">&nbsp;</div>
												<div class="col-sm-10">
													<button type="button" class="btn btn-warning action-save-hasil_evaluasi_2">Simpan Hasil Evaluasi</button>
												</div>
											</div>
										@else
											<div class="mt-1">
												@if (!is_null($hasil_evaluasi_exist->file_draft_laporan_penyelenggaraan))
												<a href="{{URL::to('hasil_evaluasi')}}/{{$hasil_evaluasi_exist->file_draft_laporan_penyelenggaraan}}" target="_blank" class="btn btn-info">
													<i class="fa fa-download"></i> Draft Laporan Penyelenggaraan Pelatihan
												</a>
												@endif
											</div>
										@endif
										
										@if ($pengajuan->next_urutan == 21 && (is_null($hasil_evaluasi_exist->file_final_sertifikat)))
											<div class="form-group row mt-3">
												<label class="col-sm-2 col-form-label">Sertifikat Final</label>
												<div class="col-sm-10">
													<input type="file" name="file_final_sertifikat" id="he-file_final_sertifikat" class="form-control" />
													@if (!is_null($hasil_evaluasi_exist->file_final_sertifikat))
													<div class="mt-1">
														<small>
															<a href="#" target="_blank">
																<i class="fa fa-download"></i>
																{{ $hasil_evaluasi_exist->file_final_sertifikat }}
															</a>
														</small>
													</div>
													@endif
												</div>
											</div>
											
											<div class="row">
												<div class="col-sm-2">&nbsp;</div>
												<div class="col-sm-10">
													<button type="button" class="btn btn-warning action-save-hasil_evaluasi_2">Simpan Hasil Evaluasi</button>
												</div>
											</div>
										@else
											<div class="mt-1">
												@if (!is_null($hasil_evaluasi_exist->file_final_sertifikat))
												<a href="{{URL::to('hasil_evaluasi')}}/{{$hasil_evaluasi_exist->file_final_sertifikat}}" target="_blank" class="btn btn-default">
													<i class="fa fa-download"></i> Sertifikat Final
												</a>
												@endif
											</div>
										@endif
										
									</td>
								</tr>
							<!-- END ## Hasil Evaluasi -->

							<!-- <tr style="vertical-align:middle;">
								<td width="100%" align="right" colspan="3" class="form-control-label">
									@if ($oto->lhu == 1)
									<div class="table-responsive">
										<table id="example88" class="table table-bordered table-striped">
											<thead>
												<tr>
													<th style="text-align:center; width:4%">No</th>
													<th style="text-align:center; width:33%">Kode LHU</th>
													<th style="text-align:center; width:27%">Jenis Produk</th>
													<th style="text-align:center; width:27%">Keterangan Produk</th>
												</tr>
											</thead>
											<tbody>
												<?php
												// $i = 1;
												// if (!empty($sample2)) {
												// 	foreach ($sample as $h) {
												// 		$tgl = date("d-M-y H:i", strtotime($h->created_at));
												// 		$info = $h->id_sample . 'Þ' . $h->kode_lhu;
												// 		echo '<tr>';
												// 		echo '<td align="center" style="vertical-align: middle;">' . $i++ . '.</td>';
												// 		echo '<td style="vertical-align: middle;">' . $h->kode_lhu . '</td>';
												// 		echo '<td style="vertical-align: middle;">' . $h->nama_bahan . '</td>';
												// 		echo '<td style="vertical-align: middle;">' . $h->ket_sample . '</td>';
												// 		echo '</tr>';
												// 	}
												// }

												?>
											</tbody>
										</table>
									</div>

									@endif

									@if ($oto->ik == 1)
									<button type="button" class="btn btn-success" id="printP" style="margin-left:10px; width: 200px;"><i class="fa fa-file-o"></i> Lihat Penawaran</button>
									@endif
								</td>
							</tr> -->


							<tr>
								<td width="100%" align="right" colspan="3" class="form-control-label">
									<hr>
									<?php
									//echo $next_urutan;
									?>

									@if(!empty($role_urutan))

								@if ($next_urutan == $role_urutan->urutan && $inbox->status < 3) 
									<div class="box-footer" style="height:30px; float:right; margin-top: 5px;">
										<button type="button" class="btn btn-danger btn_rej" style="margin-left:390px; width: 90px;"><i class="glyphicon glyphicon-remove fa fa-times"></i> Reject</button>
										@if($no_berita_acara !='')
											<button type="button" class="btn btn-success btn_appr" style="width: 110px;"><i class="fa fa-check"></i> Approve</button>											
										@endif
									</div>

								@endif
							@endif
					</td>
					</tr>
					</table>
			</div>
			</form>
		</div>
	</div>
</div>

<div class="col-lg-3">
	<div class="card">
		<div class="card-header">
			<h5 class="m-0">HISTORY</h5>
		</div>
		<div class="card-body">
			<form name="frm_cat" id="frm_cat" method="post" class="form-horizontal" enctype="multipart/form-data" accept-charset="utf-8" autocomplete="off">
				<table class="table table-reponsive">
					<tr>
						<td style="border:none;">
							<ul class="todo-list ui-sortable">
								<?php
								$status_name = '';
								$date_point = '';
								if ($status == 4) {
									echo '<li style="background:#00a65a !important; font-size:12px; color:#fff;">
											<span class="text">Completed<br/>' . $updated_at . '</span>

											</li>';
								}
								if ($status == 2) {
									echo '<li style="background:#dd4b39 !important; font-size:12px; color:#fff;">
											<span class="text">Rejected<br/>' . $updated_at . '</span>

											</li>';
								}
								foreach ($history as $ph) {
									$date_point = '';
									$notes = '';

									$date_point = date("d-M-y H:i", strtotime($ph->created_at));
									if ($ph->status == 1) {
										$status_name = "Pengajuan";
										echo '<li style="background:#d2d6de; font-size:12px; color:#0A2D93;">';
									}
									if ($ph->status == 2) {
										echo '<li style="background:#d2d6de; font-size:12px; color:#dd4b39;">';
										$status_name = "Rejected by " . $ph->name." - $ph->nama_level";
										$notes = !empty($ph->notes) ? $ph->notes : '-';
										$notes = '<br/>Note : ' . $notes;
									}
									if ($ph->status == 3) {
										echo '<li style="background:#d2d6de; font-size:12px;">';
										$status_name = "Approved by " . $ph->name." - $ph->nama_level";
										$notes = !empty($ph->notes) ? $ph->notes : '-';
										$notes = '<br/>Note : ' . $notes;
									}


									echo	'<span class="text">' . $status_name . '' . $notes . '<br/>' . $date_point . '</span></li>';
								}
								?>
							</ul>
						</td>
					</tr>

					<tr class="header_kolom">

						<th style="vertical-align: middle; text-align:left"> STATUS APPROVAL </th>
					</tr>
					<tr>
						<td style='text-align:left;vertical-align:middle'>

							<ul class="todo-list ui-sortable">
								<?php

								if ($status == 4) {
									echo '<li style="background:#00a65a !important; font-size:12px; color:#fff;">
										<span class="text">Completed<br/>' . $updated_at . '</span>

										</li>';
								} else {
									foreach ($statuse as $ph1) {

										$status_name = "Menunggu Dari";
										if ($ph1->urutan == 1) {
											$statuse = "Customer Service ";
										} else {
											$statuse = $ph1->name." - $ph1->nama_level";
										}
										echo '<li style="background:#d2d6de; font-size:12px; color:#0A2D93;">';
										echo	'<span class="text">' . $status_name . ' : ' . $statuse . '</span></li>';
									}
								}
								?>
							</ul>

						</td>
					</tr>
					<tr>

						<td style='text-align:left;vertical-align:left'>

							@if (Session::get('_WBAYAR') > 0)
							@if($lunas == 0)
							<button type="button" class="btn btn-success" id="bayar" style="margin-left:10px;">Terima Bayar</button>
							@endif

							@endif
							@if (Session::get('_WFBACARA') > 0 && $no_berita_acara == '')

							<button type="button" class="btn btn-success" id="updateBA" style="margin-left:10px;"><i class="fa fa-list-ol"></i> Generate No. Order</button>

							@endif


						</td>
					</tr>

					<tr class="header_kolom">

						<th style="vertical-align: middle; text-align:left"> STATUS BAYAR</th>
					</tr>
					<tr>
						<td style='text-align:left;vertical-align:middle'>
							@if($lunas == 0)
							<label>BELUM BAYAR</label>
							@endif

							@if($lunas > 0)

							<label>PEMBAYARAN LUNAS</label>
							@endif
						</td>
					</tr>
				</table>
			</form>

		</div>
	</div>
</div>

</div>





<div class="modal fade" role="dialog" id="confirm_printlhu">
	<div class="modal-dialog" style="width:600px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Print HASIL</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span></button>

			</div>

			<div class="modal-body">
				<div class="row">
					<div class="col-md-12">
						<label>Jenis Tampilan :</label><span class="form-text d-inline-block text-danger text-95 text-600 ml-sm-2 layanan_uji_error"></span><br>
						<div class="radio-inline">
							<label>
								<input type="radio" name="opsiLayanan" id="opsi1" value="1" checked="checked">
								Satu Lembar
							</label>
						</div>
						<div class="radio-inline">
							<label>
								<input type="radio" name="opsiLayanan" id="opsi2" value="2">
								Berdasarkan Kode Produk<br>
							</label>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<input type="hidden" name="id_pengajuan" id="id_pengajuan" value="{{@$id_pengajuan}}">
						<div class="form-group">
							<label><br>Pilih Produk</label><span class="label label-danger pull-right sample_uji_error"></span>
							<select name="kodesample" id="kodesample" class="form-control">
								@if(!empty($sample))
								@foreach($sample as $l2)
								<option id="{{$l2->id_sample}}" value="{{$l2->id_sample}}">{{$l2->ket_sample}}</option>
								@endforeach
								@endif
							</select>

						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
						<button type="button" class="btn btn-warning printlhu3">Proses Print</button>
					</div>
				</div>
			</div>


		</div>
		<!-- /.modal-content -->
	</div>
	<!-- /.modal-dialog -->
</div>

<div class="modal fade" role="dialog" id="modalhasiluji">
	<div class="modal-dialog" style="width:370px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><strong>Input Hasil Pelatihan</strong></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span></button>

			</div>

			<div class="modal-body">
				<input type="hidden" class="form-control" id="id_prm" name="id_prm" value="">
				<div id="hs" name="hs">
					<label>Hasil Pelatihan</label>
					<input type="text" class="form-control" id="hasiluji" name="hasiluji">
					<label>Baku Mutu</label>
					<input type="text" class="form-control" id="bakumutu" name="bakumutu">

				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-warning tbh_uji" id="tbh_uji">Update</button>
			</div>
		</div>
	</div>

</div>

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

<link href="{{url('assets/datetimepicker/jquery.datetimepicker.css')}}" rel="stylesheet" type="text/css" />
<script src="{{url('assets/datetimepicker/jquery.datetimepicker.js')}}"></script>
<script>
	var timer;
	var isChangeHasilEvaluasi = false;

	$(document).ready(function() {
		var date_now = '<?php echo date('d/m/Y'); ?>';

		// Pengajar
		// $(".cx__pengajar-id").on("change", function() {
		// 	var value = $(this).val();
		// 	var inputGroup1 = $(".cx__pengajar-group1");
		// 	var inputGroup2 = $(".cx__pengajar-group2");

		// 	if (value === "f184a4905563118908e739e3cc003466") {
		// 		inputGroup1.hide();
		// 		inputGroup2.show();
		// 	} else {
		// 		inputGroup1.show();
		// 		inputGroup2.hide();
		// 	};
		// });
		// END ## Pengajar

		// Handle tipe sertifikat
		$(document).on("click", ".cx__sertifikat-tipe-label", function(e) {
			e.preventDefault();
			var index = $(this).attr("ref-id");
			var inputWrapper = $(".cx__sertifikat-tipe-input-wrapper-" + index);
			var inputCmp = $(".cx__sertifikat-tipe-input-" + index);

			$(this).hide();
			inputWrapper.show();
			inputCmp.focus();
		});

		$(document).on("blur", ".cx__sertifikat-tipe-input", function() {
			var index = $(this).attr("ref-id");
			var inputLabel = $(".cx__sertifikat-tipe-label-" + index);
			var inputWrapper = $(".cx__sertifikat-tipe-input-wrapper-" + index);

			inputLabel.show();
			inputWrapper.hide();
		});

		$(".cx__sertifikat-tipe-input").keypress(function(e) {
			if (e.which == 13) {
				var index = $(this).attr("ref-id");
				var value = $(this).val();
				var inputLabel = $(".cx__sertifikat-tipe-label-" + index);
				var inputLabelTemp = $(".cx__sertifikat-tipe-label-temp-" + index);
				var inputWrapper = $(".cx__sertifikat-tipe-input-wrapper-" + index);
				var inputCmp = $(".cx__sertifikat-tipe-input-" + index);

				if (value.trim() != "") {
					$.ajax({
						type: "post",
						url: "<?= URL::to('DataPengajuan5/cxupdatetipepengajar') ?>",
						data: {
							_token: "{{ csrf_token() }}",
							id_tr: index,
							tipe: value
						},
						dataType: "json",
						beforeSend: function() {
							inputCmp.attr("readonly", true);
						},
						success: function(response) {
							if (response.status) {
								inputLabel.show();
								inputLabelTemp.html(value);
								inputCmp.removeAttr("readonly");
								inputWrapper.hide();
							} else {
								alert(response.data);
							};
						},
						error: function() {
							alert("Terjadi kesalahan ketika mengubah tipe.");
						}
					});
				} else {
					alert("Tipe tidak boleh kosong!");
				};

				return false;
			};
		});
		// END ## Handle tipe sertifikat

		$('#tgl_mulai').datetimepicker({
			dayOfWeekStart: 1,
			changeYear: false,
			timepicker: false,
			scrollInput: false,
			//format:'y-m-d',
			format: 'Y/m/d',
			lang: 'en',
			minDate: date_now
		});

		$('#tgl_berakhir').datetimepicker({
			dayOfWeekStart: 1,
			changeYear: false,
			timepicker: false,
			scrollInput: false,
			//format:'d-m-Y',
			format: 'Y/m/d',
			lang: 'en',
			minDate: date_now
		});
		$('.tambahparam').click(function() {
			var akses = "{{$akses}}";
			var id_pengajuan = "{{@$id_pengajuan}}";
			var url = "{{ URL('parameteruji5edit') }}/" + id_pengajuan;
			$("#submit").attr("disabled", false);
			window.open(url, '_self');

		});

		$('.tambahlab').click(function() {
			$('#modallab').modal({
				backdrop: 'static',
				keyboard: false
			});
			$('#modallab').modal('show');
		});

		$('.cetakkode').click(function() {

			var val = $(this).get(0).id;
			$('#id_sample').val(val);
			//alert(val);

			$('#modalcetak').modal({
				backdrop: 'static',
				keyboard: false
			});
			$('#modalcetak').modal('show');
		});

		$('.tambahppc').click(function() {
			$('#modalppc').modal({
				backdrop: 'static',
				keyboard: false
			});

			$('#modalppc').modal('show');
		});

		$('.tambahsert').click(function() {
			$('#modalsert').modal({
				backdrop: 'static',
				keyboard: false
			});
			$('#modalsert').modal('show');
		});

		$('.tambahjdw').click(function() {

			$('#modaljdw').modal({
				backdrop: 'static',
				keyboard: false
			});
			$('#modaljdw').modal('show');

		});
		$('.btn_delete_param2').click(function() {
			var id = $(this).attr('id');
			var url = "{{ URL('DataPengajuan/deleteParamByIdParam') }}";
			$.ajax({
				data: {
					id: id,
					_token: "{{ csrf_token() }}"
				},
				url: url,
				type: "POST",
				success: function(response) {
					location.reload();
				},
				error: function(XMLHttpRequest) {
					console.log(XMLHttpRequest);
				}
			});
			//});
		});

		$('.btn_analis').click(function() {
			var id_analis2 = 0;
			$('#modalana').modal({
				backdrop: 'static',
				keyboard: false
			});
			$('#modalana').modal('show');
			$('#id_analis').select2();
			$(".cx__pengajar-id").val($(".cx__pengajar-id option:first").val()).trigger("change");

			var val = $(this).get(0).id;
			var dt = val.split('Þ');
			var id_prm = dt[0];
			$('#id_prm').val(id_prm);
			var id_pengajuan = dt[1];
			//alert(dt);

		});
		$('.tbh_analis').click(function() {
			var id_pengajuan = "{{@$id_pengajuan}}";
			var id_prm = $('#id_prm').val();

			
			// if (id_analis2 === "f184a4905563118908e739e3cc003466") {
			// 	// External
			// 	var url = "{{ URL('DataPengajuan5/cxstorepengajar') }}";			
			// 	var get_namaLengkap = document.getElementsByName('cx__pengajar-nama_lengkap[]');
			// 	var nama_lengkap = "";
			// 	for (var i = 0; i < get_namaLengkap.length; i++) {
			// 		var a = get_namaLengkap[i];
			// 		nama_lengkap = nama_lengkap + ((i > 0) ? "Þ " : "") + a.value;
			// 	}

			// 	var get_nip = document.getElementsByName("cx__pengajar-nip[]");
			// 	var nip = "";
			// 	for (var i = 0; i < get_nip.length; i++) {
			// 		var a = get_nip[i];
			// 		nip = nip + ((i > 0) ? "Þ " : "") + a.value;
			// 	}
				
			// 	var get_npwp = document.getElementsByName("cx__pengajar-npwp[]");
			// 	var npwp = "";
			// 	for (var i = 0; i < get_npwp.length; i++) {
			// 		var a = get_npwp[i];
			// 		npwp = npwp + ((i > 0) ? "Þ " : "") + a.value;
			// 	}
				
			// 	var get_no_telp = document.getElementsByName("cx__pengajar-no_telp[]");
			// 	var no_telp = "";
			// 	for (var i = 0; i < get_no_telp.length; i++) {
			// 		var a = get_no_telp[i];
			// 		no_telp = no_telp + ((i > 0) ? "Þ " : "") + a.value;
			// 	}
				
			// 	var get_email = document.getElementsByName("cx__pengajar-email[]");
			// 	var email = "";
			// 	for (var i = 0; i < get_email.length; i++) {
			// 		var a = get_email[i];
			// 		email = email + ((i > 0) ? "Þ " : "") + a.value;
			// 	}
				
			// 	var get_tipe = document.getElementsByName("cx__pengajar-tipe[]");
			// 	var tipe = "";
			// 	for (var i = 0; i < get_tipe.length; i++) {
			// 		var a = get_tipe[i];
			// 		tipe = tipe + ((i > 0) ? "Þ " : "") + a.value;
			// 	}			

			// 	var file_cv = $("#cx__pengajar-file_cv").prop("files");					

			// 	if ($.trim(nama_lengkap) == "" || $.trim(tipe) == "") {
			// 		alert("Silahkan lengkapi data terlebih dahulu !");
			// 	} else {
			// 		var formData = new FormData();
			// 		formData.append("_token", "{{ csrf_token() }}");
			// 		formData.append("id_pengajuan", id_pengajuan);
			// 		formData.append("id_param", id_prm);
			// 		formData.append("nama_lengkap", nama_lengkap);
			// 		formData.append("nip", nip);
			// 		formData.append("npwp", npwp);
			// 		formData.append("no_telp", no_telp);
			// 		formData.append("email", email);
			// 		formData.append("tipe", tipe);

			// 		// formData.append("file_cv", file_cv);
			// 		// Loop semua input file dengan name "file_surat_tugas[]"
			// 		$("input[name='cx__pengajar-file_cv[]']").each(function() {
			// 			$.each(this.files, function(_, file) {
			// 				formData.append("file_cv[]", file);
			// 			});
			// 		});

			// 		$.ajax({
			// 			type: "POST",
			// 			url: url,
			// 			data: formData,
			// 			dataType: "json",
			// 			cache: false,
			// 			contentType: false,
			// 			processData: false,
			// 			beforeSend: function() {
			// 				$(".cx__pengajar-btn_cancel").attr("disabled", true);
			// 				$(".cx__pengajar-btn_save").attr("disabled", true);
			// 				$(".cx__pengajar-btn_save").html("Sedang menyimpan...");
			// 			},
			// 			success: function(response) {
			// 				if (response.status) {
			// 					$('#modalana').modal('hide');
			// 					var status = 'diterima';

			// 					$("#id_text").html('<b>Success,</b>seting analis ' + id_pengajuan + ' telah ' + status);
			// 					$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
			// 						$("#success-alert").alert('close');
			// 						location.reload();
			// 					});
			// 				} else {
			// 					alert(response.data);
			// 				};
			// 			},
			// 			complete: function() {
			// 				$(".cx__pengajar-btn_cancel").removeAttr("disabled");
			// 				$(".cx__pengajar-btn_save").removeAttr("disabled");
			// 				$(".cx__pengajar-btn_save").html("Tambah Team Pengajar");
			// 			},
			// 			error: function(XMLHttpRequest) {
			// 				console.log(XMLHttpRequest);
			// 			}
			// 		});
			// 	};
			// } else {
				// Internal
					var url = "{{ URL('pengajuan5/updateanalis') }}";
					var get_tipe = document.getElementsByName('cx__pengajar-group1-tipe[]');
					var tipe = "";
					for (var i = 0; i < get_tipe.length; i++) {
						var a = get_tipe[i];
						tipe = tipe + ((i > 0) ? "Þ " : "") + a.value;
					}

					var get_id_analis2 = document.getElementsByName('id_analis[]');
					var id_analis2 = "";
					for (var i = 0; i < get_id_analis2.length; i++) {
						var a = get_id_analis2[i];
						id_analis2 = id_analis2 + ((i > 0) ? "Þ " : "") + a.value;
					}				

					var file_surat_tugas = $("#file_surat_tugas").prop("files");
				// end internal

				// External
					// var url = "{{ URL('DataPengajuan5/cxstorepengajar') }}";			
					var get_namaLengkap = document.getElementsByName('cx__pengajar-nama_lengkap[]');

					var nama_lengkap = "";
					for (var i = 0; i < get_namaLengkap.length; i++) {
						var a = get_namaLengkap[i];
						nama_lengkap = nama_lengkap + ((i > 0) ? "Þ " : "") + a.value;
					}

					var get_nip = document.getElementsByName("cx__pengajar-nip[]");

					var nip = "";
					for (var i = 0; i < get_nip.length; i++) {
						var a = get_nip[i];
						nip = nip + ((i > 0) ? "Þ " : "") + a.value;
					}
					var get_npwp = document.getElementsByName("cx__pengajar-npwp[]");
					var npwp = "";
					for (var i = 0; i < get_npwp.length; i++) {
						var a = get_npwp[i];
						npwp = npwp + ((i > 0) ? "Þ " : "") + a.value;
					}
					
					var get_no_telp = document.getElementsByName("cx__pengajar-no_telp[]");
					var no_telp = "";
					for (var i = 0; i < get_no_telp.length; i++) {
						var a = get_no_telp[i];
						no_telp = no_telp + ((i > 0) ? "Þ " : "") + a.value;
					}
					
					var get_email = document.getElementsByName("cx__pengajar-email[]");
					var email = "";
					for (var i = 0; i < get_email.length; i++) {
						var a = get_email[i];
						email = email + ((i > 0) ? "Þ " : "") + a.value;
					}
					
					var get_tipe2 = document.getElementsByName("cx__pengajar-tipe[]");
					var tipe2 = "";
					for (var i = 0; i < get_tipe2.length; i++) {
						var a = get_tipe2[i];
						tipe2 = tipe2 + ((i > 0) ? "Þ " : "") + a.value;
					}			
					
					var file_cv = $("#cx__pengajar-file_cv").prop("files");		
				// end external

				// if ($.trim(id_analis2) == "" || $.trim(id_analis2) == "0" || $.trim(tipe) == "" || file_surat_tugas == "" || file_surat_tugas == undefined) {
				// 	alert("Silahkan lengkapi data terlebih dahulu !");
				// } else {
					var formData = new FormData();
					formData.append("_token", "{{ csrf_token() }}");
					formData.append("id", id_prm);
					formData.append("id_analis", id_analis2);
					formData.append("id_pengajuan", id_pengajuan);
					formData.append("tipe", tipe);
					// formData.append("file_surat_tugas", file_surat_tugas);
					// Loop semua input file dengan name "file_surat_tugas[]"
					$("input[name='file_surat_tugas[]']").each(function() {
						$.each(this.files, function(_, file) {
							formData.append("file_surat_tugas[]", file);
						});
					});

					formData.append("id_param", id_prm);
					formData.append("nama_lengkap", nama_lengkap);
					formData.append("nip", nip);
					formData.append("npwp", npwp);
					formData.append("no_telp", no_telp);
					formData.append("email", email);
					formData.append("tipe2", tipe2);

					// formData.append("file_cv", file_cv);
					// Loop semua input file dengan name "file_surat_tugas[]"
					$("input[name='cx__pengajar-file_cv[]']").each(function() {
						$.each(this.files, function(_, file) {
							formData.append("file_cv[]", file);
						});
					});

					$.ajax({
						type: "POST",
						url: url,
						data: formData,
						dataType: "json",
						cache: false,
						contentType: false,
						processData: false,
						success: function(response) {
							$('#modalana').modal('hide');
							var status = 'diterima';

							$("#id_text").html('<b>Success,</b>seting analis ' + id_pengajuan + ' telah ' + status);
							$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
								$("#success-alert").alert('close');
								location.reload();
							});
						},
						error: function(XMLHttpRequest) {
							console.log(XMLHttpRequest);
						}
					});
				// };
			// };
		});

		$('.action-add-materi').click(function() {
			$('#modal-materi').modal({
				backdrop: 'static',
				keyboard: false
			});
			$('#modal-materi').modal('show');
			$('#materi_id').select2();

			var val = $(this).get(0).id;
			var dt = val.split('Þ');
			var id_prm = dt[0];
			var id_pengajuan = dt[1];

		});
		$('.action-save-materi').click(function() {
			var url = "{{ URL('DataPengajuan5/setmateri') }}";
			var id_pengajuan = "{{@$id_pengajuan}}";
			var materi_id = $("[name='materi_id'] option:selected").val();

			if (materi_id != 0 && materi_id != null && materi_id != "") {
				$.ajax({
					type: "POST",
					url: url,
					data: {
						id_uji: id_pengajuan,
						materi_id: materi_id,
						_token: "{{ csrf_token() }}"
					},
					dataType: "json",
					success: function(response) {
						if (response.status == true) {
							$('#modal-materi').modal('hide');
							$("#id_text").html('<b>Success,</b>materi berhasil disimpan.');
							$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
								$("#success-alert").alert('close');
								location.reload();
							});
						} else {
							alert(response.data);
						};
					},
					error: function(XMLHttpRequest) {
						console.log(XMLHttpRequest);
					}
				});
			} else {
				alert("Silahkan pilih materi terlebih dahulu!");
			};
		});

		$(".action-delete-materi").click(function(e) {
			e.preventDefault();
			var obj = $(this);
			var id = $(this).attr('id');
			var url = "{{ url('DataPengajuan5/deletemateri') }}";

			// Focus to current component
			$("html, body").animate({
				scrollTop: $(this).offset().top
			}, 100);

			new swal({
				title: "Konfirmasi",
				text: "Anda akan menghapus link materi, lanjutkan?",
				type: "warning",
				showCancelButton: true,
				confirmButtonColor: '#DD6B55',
				confirmButtonText: "Ya",
				cancelButtonText: "Tidak",
				closeOnConfirm: false
			}).then((result) => {
				if (result.value) {
					$.ajax({
						type: "POST",
						url: url,
						data: {
							id: id,
							_token: "{{ csrf_token() }}"
						},
						dataType: "json",
						success: function(response) {
							if (response.status) {
								$("#id_text").html('<b>Success,</b> ' + response.data);
							} else {
								$("#id_text").html('<b>Error,</b> ' + response.data);
							};
							$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
								$("#success-alert").alert('close');
								window.location.reload();
							});
						}
					});
				};
			});
		});

		$('.action-add-rundown').click(function() {
			$('#modal-rundown').modal({
				backdrop: 'static',
				keyboard: false
			});
			$('#modal-rundown').modal('show');

		});
		$('.action-save-rundown').click(function() {
			var url = "{{ URL('DataPengajuan5/setrundown') }}";
			var id_pengajuan = "{{$id_pengajuan}}";
			var rundown = $("#rundown").prop("files")[0];
			var keterangan = $("#keterangan").val();

			if (materi_id != 0 && materi_id != null && materi_id != "") {
				
				var formData = new FormData();
				formData.append("_token", "{{ csrf_token() }}");
				formData.append("id_pengajuan", id_pengajuan);
				formData.append("rundown", rundown);
				formData.append("keterangan", keterangan);

				$.ajax({
					type: "POST",
					url: url,
					data: formData,
					dataType: "json",
					cache: false,
					contentType: false,
					processData: false,
					success: function(response) {
						if (response.status == true) {
							$('#modal-rundown').modal('hide');
							$("#id_text").html('<b>Success,</b>rundown berhasil disimpan.');
							$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
								$("#success-alert").alert('close');
								location.reload();
							});
						} else {
							alert(response.data);
						};
					},
					error: function(XMLHttpRequest) {
						console.log(XMLHttpRequest);
					}
				});
			} else {
				alert("Silahkan pilih rundown terlebih dahulu!");
			};
		});
		$(".action-delete-rundown").click(function(e) {
			e.preventDefault();
			var obj = $(this);
			var id = $(this).attr('id');
			var url = "{{ url('DataPengajuan5/deleterundown') }}";

			// Focus to current component
			$("html, body").animate({
				scrollTop: $(this).offset().top
			}, 100);

			new swal({
				title: "Konfirmasi",
				text: "Anda akan menghapus link rundown, lanjutkan?",
				type: "warning",
				showCancelButton: true,
				confirmButtonColor: '#DD6B55',
				confirmButtonText: "Ya",
				cancelButtonText: "Tidak",
				closeOnConfirm: false
			}).then((result) => {
				if (result.value) {
					$.ajax({
						type: "POST",
						url: url,
						data: {
							id: id,
							_token: "{{ csrf_token() }}"
						},
						dataType: "json",
						success: function(response) {
							if (response.status) {
								$("#id_text").html('<b>Success,</b> ' + response.data);
							} else {
								$("#id_text").html('<b>Error,</b> ' + response.data);
							};
							$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
								$("#success-alert").alert('close');
								window.location.reload();
							});
						}
					});
				};
			});
		});

		$(".btn_delete_param").click(function() {
			var id = $(this).attr('id');
			var url = "{{ url('analis/deleteParamByIdParam') }}";
			$.ajax({
				data: {
					id: id,
					_token: "{{ csrf_token() }}"
				},
				url: url,
				type: "POST",
				success: function(response) {
					console.log(response);
					if (response.status == 200) {
						$("#id_text").html('<b>Success,</b> Data telah dihapus');
						$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
							$("#success-alert").alert('close');
							window.location.reload();
						});
					} else {
						$("#id_text").html('<b>Error,</b>' + response.pesan);
						$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
							$("#success-alert").alert('close');
							window.location.reload();
						});
					}
				}
			});
		});

		$('.action-add-dok_pelaksanaan').click(function() {
			$('#modal-dok_pelaksanaan').modal({
				backdrop: 'static',
				keyboard: false
			});
			$('#modal-dok_pelaksanaan').modal('show');
			$('#not-tanda').show();
			$('#tanda').hide();
			var val = $(this).get(0).id;
			var dt = val.split('Þ');
			var id_prm = dt[0];
			var id_pengajuan = dt[1];

		});
		$('.action-save-dok_pelaksanaan').click(function() {
			var url = "{{ URL('DataPengajuan5/setdokpelaksanaan') }}";
			var formData = new FormData($("#form-dok_pelaksanaan")[0]);

			$.ajax({
				type: "POST",
				url: url,
				data: formData,
				dataType: "json",
				cache: false,
				contentType: false,
				processData: false,
				success: function(response) {
					if (response.status == true) {
						$('#modal-dok_pelaksanaan').modal('hide');
						$("#id_text").html('<b>Success,</b>dokumen pelaksanaan berhasil disimpan.');
						$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
							$("#success-alert").alert('close');
							location.reload();
						});
					} else {
						alert(response.data);
					};
				},
				error: function(XMLHttpRequest) {
					console.log(XMLHttpRequest);
				}
			});
		});

		$('.action-update-dok_pelaksanaan').click(function() {
			var id = $(this).attr('id');
			$('#id').val(id);
			$('#modal-dok_pelaksanaan').modal({
				backdrop: 'static',
				keyboard: false
			});
			$('#modal-dok_pelaksanaan').modal('show');
			$('#not-tanda').hide();
			$('#tanda').show();
		});	

		$(".action-delete-dok_pelaksanaan").click(function() {
			var id = $(this).attr('id');
			var url = "{{ url('DataPengajuan5/deletedokpelaksanaan') }}";
			$.ajax({
				data: {
					id: id,
					_token: "{{ csrf_token() }}"
				},
				url: url,
				type: "POST",
				success: function(response) {
					if (response.status == 200) {
						$("#id_text").html('<b>Success,</b> Data telah dihapus');
						$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
							$("#success-alert").alert('close');
							window.location.reload();
						});
					} else {
						$("#id_text").html('<b>Error,</b>' + response.pesan);
						$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
							$("#success-alert").alert('close');
							window.location.reload();
						});
					}
				}
			});
		});

		$('.date-picker').datetimepicker({
			dayOfWeekStart: 1,
			changeYear: false,
			timepicker: false,
			scrollInput: false,
			format: 'Y-m-d',
			lang: 'en',
			maxDate: new Date()
		});

		$('.action-generate-sertifikat').click(function(e) {
			e.preventDefault();

			var url = "{{ URL('DataPengajuan5/previewsertifikat') }}";
			var refId = $(this).attr("ref-id");
			var nomor = $(".sertifikat-item-nomor-" + refId);
			var nama_peserta = $(".sertifikat-item-nama-" + refId);
			var tipe = $(".sertifikat-item-tipe-" + refId);
			var nama_pelatihan = $(".pelatihan_sertifikat-nama_pelatihan");
			var tanggal_pelatihan = $(".pelatihan_sertifikat-tanggal_pelatihan");
			var tanggal_pengesahan = $(".pelatihan_sertifikat-tanggal_pengesahan");
			var cxTipeDisplayed = $(".cx__sertifikat-tipe-displayed");
			var cxTipeEditable = $(".cx__sertifikat-tipe-editable");
			var error = 0;

			if (nama_peserta.val().trim() == "") {
				alert("Nama sertifikat kosong!")
				error = error + 1;
			} else if (nama_pelatihan.val().trim() == "") {
				nama_pelatihan.focus();
				error = error + 1;
			} else if (tanggal_pelatihan.val().trim() == "") {
				tanggal_pelatihan.focus();
				error = error + 1;
			} else if (tanggal_pengesahan.val().trim() == "") {
				tanggal_pengesahan.focus();
				error = error + 1;
			};

			if (error === 0) {
				$.ajax({
					type: "POST",
					url: url,
					data: {
						_token: "{{ csrf_token() }}",
						id_uji: "{{@$id_pengajuan}}",
						nama_peserta: nama_peserta.val(),
						nama_pelatihan: nama_pelatihan.val(),
						tanggal_pelatihan: tanggal_pelatihan.val(),
						tanggal_pengesahan: tanggal_pengesahan.val(),
						tipe: tipe.val(),
						ref_id: refId
					},
					dataType: "json",
					beforeSend: function() {
						$('.action-generate-sertifikat-' + refId).html("Generating...");
						// $('.action-generate-sertifikat-' + refId).attr("disabled", true);
					},
					success: function(response) {
						if (response.status) {
							// var sertifikatNomor = response.sertifikat_nomor;
							// var sertifikatLink = `<a href="${response.file_path}" class="btn btn-sm btn-pink" target="_blank">Download Sertifikat</a>`;

							// $(".sertifikat-item-nomor-" + refId).html(sertifikatNomor);
							// $(".sertifikat-item-link-" + refId).html(sertifikatLink);
							// $('.action-generate-sertifikat-' + refId).hide();
							// $(".action-save-hasil_evaluasi").removeAttr("disabled");
							// // nama_pelatihan.attr("disabled", true);
							// // tanggal_pengesahan.attr("disabled", true);
							// cxTipeDisplayed.show();
							// cxTipeEditable.hide();
							location.reload();
						} else {
							alert(response.data);
						};
					},
					error: function(XMLHttpRequest) {
						console.log(XMLHttpRequest);
					}
				});
			};
		});

		$('.action-generate-sertifikat-ulang').click(function(e) {
			e.preventDefault();

			if (!confirm("Apakah anda yakin?")) return false;

			var url = "{{ URL('DataPengajuan5/previewsertifikat') }}";
			var refId = $(this).attr("ref-id");
			console.log(refId);
			var nomor = $(".sertifikat-item-nomor-" + refId);
			var nama_peserta = $(".sertifikat-item-nama-" + refId);
			var tipe = $(".sertifikat-item-tipe-" + refId);
			var nama_pelatihan = $(".pelatihan_sertifikat-nama_pelatihan");
			var tanggal_pelatihan = $(".pelatihan_sertifikat-tanggal_pelatihan");
			var tanggal_pengesahan = $(".pelatihan_sertifikat-tanggal_pengesahan");
			var cxTipeDisplayed = $(".cx__sertifikat-tipe-displayed");
			var cxTipeEditable = $(".cx__sertifikat-tipe-editable");
			var error = 0;

			if (nama_peserta.val().trim() == "") {
				alert("Nama sertifikat kosong!")
				error = error + 1;
			} else if (nama_pelatihan.val().trim() == "") {
				nama_pelatihan.focus();
				error = error + 1;
			} else if (tanggal_pelatihan.val().trim() == "") {
				tanggal_pelatihan.focus();
				error = error + 1;
			} else if (tanggal_pengesahan.val().trim() == "") {
				tanggal_pengesahan.focus();
				error = error + 1;
			};

			if (error === 0) {
				$.ajax({
					type: "POST",
					url: url,
					data: {
						_token: "{{ csrf_token() }}",
						id_uji: "{{$id_pengajuan}}",
						nama_peserta: nama_peserta.val(),
						nama_pelatihan: nama_pelatihan.val(),
						tanggal_pelatihan: tanggal_pelatihan.val(),
						tanggal_pengesahan: tanggal_pengesahan.val(),
						tipe: tipe.val(),
						jenis: "ulang",
						ref_id: refId
					},
					dataType: "json",
					beforeSend: function() {
						$('.action-generate-sertifikat-' + refId).html("Generating...");
						// $('.action-generate-sertifikat-' + refId).attr("disabled", true);
					},
					success: function(response) {
						if (response.status) {
							// var sertifikatNomor = response.sertifikat_nomor;
							// var sertifikatLink = `<a href="${response.file_path}" class="btn btn-sm btn-pink" target="_blank">Download Sertifikat</a>`;

							// $(".sertifikat-item-nomor-" + refId).html(sertifikatNomor);
							// $(".sertifikat-item-link-" + refId).html(sertifikatLink);
							// $('.action-generate-sertifikat-' + refId).hide();
							// $(".action-save-hasil_evaluasi").removeAttr("disabled");
							// // nama_pelatihan.attr("disabled", true);
							// // tanggal_pengesahan.attr("disabled", true);
							// cxTipeDisplayed.show();
							// cxTipeEditable.hide();
							location.reload();
						} else {
							alert(response.data);
						};
					},
					error: function(XMLHttpRequest) {
						console.log(XMLHttpRequest);
					}
				});
			};
		});		

		$('.action-save-hasil_evaluasi').click(function() {
			var url = "{{ URL('DataPengajuan5/uploadhasilevaluasi') }}";
			var nextUrutan = <?= isset($pengajuan->next_urutan) ? $pengajuan->next_urutan : null ?>;
			var count_hasilEvaluasi = $("#he-file_hasil_evaluasi")[0].files.length;

			if (count_hasilEvaluasi == 0 && nextUrutan == 15) {
				swal({
					title: "Peringatan!",
					text: "Silahkan input hasil evaluasi terlebih dahulu!",
					type: "warning",
					showCancelButton: false,
					confirmButtonColor: '#DD6B55',
					confirmButtonText: "Oke",
				});
				return false;
			} else {
				var file_hasil_evaluasi = $("#he-file_hasil_evaluasi").prop("files")[0];
				var file_draft_sertifikat = $("#he-file_draft_sertifikat").prop("files")[0];
				var file_sertifikat_lembar2 = $("#he-file_sertifikat_lembar2").prop("files")[0];

				var formData = new FormData();
				formData.append("_token", "{{ csrf_token() }}");
				formData.append("id_uji", "{{@$id_pengajuan}}");
				formData.append("file_hasil_evaluasi", file_hasil_evaluasi);
				formData.append("file_draft_sertifikat", file_draft_sertifikat);
				formData.append("file_sertifikat_lembar2", file_sertifikat_lembar2);

				$.ajax({
					type: "POST",
					url: url,
					data: formData,
					dataType: "json",
					cache: false,
					contentType: false,
					processData: false,
					success: function(response) {
						if (response.status == true) {
							$("#id_text").html('<b>Success,</b>hasil evaluasi berhasil disimpan.');
							$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
								$("#success-alert").alert('close');
								location.reload();
							});
						} else {
							alert(response.data);
						};
					},
					error: function(XMLHttpRequest) {
						console.log(XMLHttpRequest);
					}
				});
			};
		});

		$('.action-save-hasil_evaluasi_2').click(function() {
			var url = "{{ URL('DataPengajuan5/uploadhasilevaluasi2') }}";
			var nextUrutan = <?= isset($pengajuan->next_urutan) ? $pengajuan->next_urutan : null ?>;
			if(nextUrutan == 18){
				var count_laporanPenyelenggaraan = $("#he-file_draft_laporan_penyelenggaraan")[0].files.length;

				if (count_laporanPenyelenggaraan == 0) {
					swal({
						title: "Peringatan!",
						text: "Silahkan input laporan penyelenggaraan terlebih dahulu!",
						type: "warning",
						showCancelButton: false,
						confirmButtonColor: '#DD6B55',
						confirmButtonText: "Oke",
					});
					return false;
				} else {
					var file_draft_laporan_penyelenggaraan = $("#he-file_draft_laporan_penyelenggaraan").prop("files")[0];
		
					var formData = new FormData();
					formData.append("_token", "{{ csrf_token() }}");
					formData.append("id_uji", "{{$id_pengajuan}}");
					formData.append("file_draft_laporan_penyelenggaraan", file_draft_laporan_penyelenggaraan);
		
					$.ajax({
						type: "POST",
						url: url,
						data: formData,
						dataType: "json",
						cache: false,
						contentType: false,
						processData: false,
						success: function(response) {
							if (response.status == true) {
								$("#id_text").html('<b>Success,</b>hasil evaluasi berhasil disimpan.');
								$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
									$("#success-alert").alert('close');
									location.reload();
								});
							} else {
								alert(response.data);
							};
						},
						error: function(XMLHttpRequest) {
							console.log(XMLHttpRequest);
						}
					});
				};
			}else{
				var count_laporanPenyelenggaraan = $("#he-file_final_sertifikat")[0].files.length;

				if (count_laporanPenyelenggaraan == 0) {
					swal({
						title: "Peringatan!",
						text: "Silahkan input laporan penyelenggaraan terlebih dahulu!",
						type: "warning",
						showCancelButton: false,
						confirmButtonColor: '#DD6B55',
						confirmButtonText: "Oke",
					});
					return false;
				} else {
					var file_final_sertifikat = $("#he-file_final_sertifikat").prop("files")[0];
		
					var formData = new FormData();
					formData.append("_token", "{{ csrf_token() }}");
					formData.append("id_uji", "{{$id_pengajuan}}");
					formData.append("file_final_sertifikat", file_final_sertifikat);
		
					$.ajax({
						type: "POST",
						url: url,
						data: formData,
						dataType: "json",
						cache: false,
						contentType: false,
						processData: false,
						success: function(response) {
							if (response.status == true) {
								$("#id_text").html('<b>Success,</b>hasil evaluasi berhasil disimpan.');
								$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
									$("#success-alert").alert('close');
									location.reload();
								});
							} else {
								alert(response.data);
							};
						},
						error: function(XMLHttpRequest) {
							console.log(XMLHttpRequest);
						}
					});
				};
			}
		});

		$('.x_sample').click(function() {
			$('#gen_kode').modal({
				backdrop: 'static',
				keyboard: false
			});
			$('#gen_kode').modal('show');
			var val = $(this).get(0).id;
			var dt = val.split('Þ');
			var id_sample = dt[0];
			var kode_lab = dt[1];
			var kode_sampe = "{{$kode_samp}}";
			// alert(kode_lab);
			if (kode_lab == '') {
				alert('Kode Laboratorium yg dipilih pada pengajuan ini masih kosong');
				return false;
			}
			//	$('.update_sample').click(function(){
			var url = "{{ URL('pengajuan/gen_sample') }}";
			$("#update_sample").attr("disabled", true);
			$.ajax({
				data: {
					id_sample: id_sample,
					kode_lab: kode_lab,
					_token: "{{ csrf_token() }}"
				},
				url: url,
				type: "POST",
				success: function(response) {
					$('#sample_kode').modal('hide');
					var status = 'telah update';

					//$("#id_text").html('<b>Success,</b> kode sample  '+ nomor_sample +' telah '+status);
					$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
						$("#success-alert").alert('close');
						location.reload();
						$("#update_sample").attr("disabled", false);
					});
				},
				error: function(XMLHttpRequest) {
					console.log(XMLHttpRequest);
				}
			});
			//});
		});
     	$('.x_sample_all').click(function() {
			$('#gen_kode').modal({
				backdrop: 'static',
				keyboard: false
			});
			$('#gen_kode').modal('show');
			var id = $(this).get(0).id;
			//	$('.update_sample').click(function(){
			var url = "{{ URL('pengajuan/gen_sample_all') }}";
			$("#update_sample").attr("disabled", true);
			$.ajax({
				data: {
					id_pengajuan: id,
					_token: "{{ csrf_token() }}"
				},
				url: url,
				type: "POST",
				success: function(response) {
					$('#sample_kode').modal('hide');
					var status = 'telah update';

					//$("#id_text").html('<b>Success,</b> kode sample  '+ nomor_sample +' telah '+status);
					$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
						$("#success-alert").alert('close');
						location.reload();
						$("#update_sample").attr("disabled", false);
					});
				},
				error: function(XMLHttpRequest) {
					console.log(XMLHttpRequest);
				}
			});
			//});
		});

		$('#printlhu').click(function() {
			//alert('01');	
			$('#confirm_printlhu').modal({
				backdrop: 'static',
				keyboard: false
			});
			$('#confirm_printlhu').modal('show');

			$('.printlhu3').click(function() {
				var opsi = $('input[name="opsiLayanan"]:checked').val();
				var kodesample = $('#kodesample').val();
				var id_pengajuan = "{{@$id_pengajuan}}";

				if (opsi == 2) {

					var url = "{{ URL('form9/hasil_uji') }}/" + kodesample;
					window.open(url, '_blank');

				} else {

					var url = "{{ URL('form8/hasil_uji') }}/" + id_pengajuan;
					window.open(url, '_blank');
				}
			});
		});

		$('#upload2').click(function() {
			var id_pengajuan = "{{@$id_pengajuan}}";
			$('#no_berita_acara').val(id_pengajuan);
			var url = "{{ URL('Upload') }}/lhu" + "/" + id_pengajuan;
			$(location).attr('href', url);

		});

		$('#upload').click(function() {
			var id_pengajuan = "{{@$id_pengajuan}}";
			$('#no_berita_acara').val(id_pengajuan);
			$('#uploadfrm').modal('show');
		});


		$('#updateBA').click(function() {
			$('#updateba').modal({
				backdrop: 'static',
				keyboard: false
			});
			$('#updateba').modal('show');
			var kode_satker = "{{$kode_satker}}";
			var kode_uji = "{{$kode_uji}}";
			var kode_type = "{{$kode_type}}";
			var kode_bayar = "{{$kode_bayar}}";
			var kode_ba = "{{$kode_ba}}";

			var no_berita_acara = kode_satker;
			var currentTime = new Date()
			var year = currentTime.getFullYear();
			year = year.toString().substr(-2);

			//kode_ba = kode_ba.toString();
			kode_ba = parseInt(kode_ba) + 1;
			var pjg = ('' + kode_ba).length;

			if (pjg == 1) {
				kode_ba = "00000" + kode_ba;
			} else if (pjg == 2) {
				kode_ba = "0000" + kode_ba;
			} else if (pjg == 3) {
				kode_ba = "000" + kode_ba;
			} else if (pjg == 4) {
				kode_ba = "00" + kode_ba;
			} else if (pjg == 5) {
				kode_ba = "0" + kode_ba;
			} else {
				kode_ba = kode_ba;
			}

			var kode = "O" + kode_satker + "" + kode_uji + kode_bayar + kode_type + "" + year + kode_ba;

			$("#no_berita_acar").text(kode);
			$('#no_berita_acara').val(kode);

			$('.updateBA').click(function() {
				var url = "{{ URL('pengajuan/updateBA') }}";
				var id_pengajuan = "{{@$id_pengajuan}}";
				var no_berita_acara = $('#no_berita_acara').val();
				//alert(no_berita_acara);

				if (no_berita_acara != '') {
					$.ajax({
						data: {
							id_pengajuan: id_pengajuan,
							no_berita_acara: no_berita_acara,
							_token: "{{ csrf_token() }}"
						},
						url: url,
						type: "POST",
						success: function(response) {
							$('#updateba').modal('hide');
							var status = 'Telah di update';

							$("#id_text").html('<b>Success,</b> Update Generate No. Order untuk pengajuan no ' + id_pengajuan + ' telah ' + status);
							$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
								$("#success-alert").alert('close');
								location.reload();
							});
						},
						error: function(XMLHttpRequest) {
							console.log(XMLHttpRequest);
						}
					});
				} else {
					alert('Data Tidak Boleh Kosong');

				}
			});
		});

		$('.del_sample').click(function() {
			alert('Delete kode Sample');
			return false;
		});

		$('.cetkkode2').click(function() {
			//alert('cetakkode');
			var akses = "{{$akses}}";
			var id_pengajuan = "{{@$id_pengajuan}}";
			var id_sample = $('#id_sample').val();
			var jml = $("[name='jml'] option:selected").val();
			var form = '';
			var url = "{{ URL('form2/') }}/" + id_sample + "/" + jml;
			//var url 			= "/sippt-bppi/form/penerimaan/"+id_pengajuan;
			window.open(url, '_blank');
		});

		$('#print').click(function() {
			var akses = "{{$akses}}";
			var id_pengajuan = "{{@$id_pengajuan}}";
			var form = '';
			var url = "{{ URL('form/penerimaan') }}/" + id_pengajuan;
			//var url 			= "/sippt-bppi/form/penerimaan/"+id_pengajuan;
			window.open(url, '_blank');
		});

		$('#printk').click(function() {
			var akses = "{{$akses}}";
			var id_pengajuan = "{{@$id_pengajuan}}";
			var form = '';
			var url = "{{ URL('form/ik') }}/" + id_pengajuan;
			window.open(url, '_blank');
		});
		$('#printP').click(function() {
			var akses = "{{$akses}}";
			var id_pengajuan = "{{@$id_pengajuan}}";
			var form = '';
			var url = "{{ URL('form/penerimaan') }}/" + id_pengajuan;
			window.open(url, '_blank');
		});
		$('#printlhu2').click(function() {
			var akses = "{{$akses}}";
			var id_pengajuan = "{{@$id_pengajuan}}";

			var url = "{{ URL('form8/hasil_uji') }}/" + id_pengajuan;
			window.open(url, '_blank');
		});

		$('.btn_appr').click(function() {
			var urutan = <?php echo $next_urutan; ?>;
			var file_lhu = <?php echo $file_lhu; ?>;
			var nextUrutan = <?= isset($pengajuan->next_urutan) ? $pengajuan->next_urutan : null ?>;

			// Validation
			var count_jadwalKegiatan = $(".cx__jadwalKegiatan-item").length;
			var count_dokumenKegiatan = $(".cx__dokumenPelaksanaan-item").length;
			var count_hasilEvaluasi = $(".he-file_hasil_evaluasi-exist").length;

			if (count_jadwalKegiatan == 0) {
				swal({
					title: "Peringatan!",
					text: "Silahkan input jadwal kegiatan terlebih dahulu!",
					type: "warning",
					showCancelButton: false,
					confirmButtonColor: '#DD6B55',
					confirmButtonText: "Oke",
				});
				return false;
			} else if (count_dokumenKegiatan == 0 && nextUrutan == 13) {
				swal({
					title: "Peringatan!",
					text: "Silahkan input dokumen kegiatan terlebih dahulu!",
					type: "warning",
					showCancelButton: false,
					confirmButtonColor: '#DD6B55',
					confirmButtonText: "Oke",
				});
				return false;
			} else if (count_hasilEvaluasi == 0 && nextUrutan == 15) {
				swal({
					title: "Peringatan!",
					text: "Silahkan input hasil evaluasi terlebih dahulu!",
					type: "warning",
					showCancelButton: false,
					confirmButtonColor: '#DD6B55',
					confirmButtonText: "Oke",
				});
				return false;
			} else {
				if (urutan == 23 && file_lhu == 0) {
					alert('Upload LHU yang sudah di tanda tangan');
					return false;
				} else {
					$('#confirm_appr').modal({
						backdrop: 'static',
						keyboard: false
					});
					$('.next_approver_error').text('');
					$("#confirm_appr").modal('show');
				};
			};
		});

		$('.btn_updateba').click(function() {
			$('#btn_appr2').modal({
				backdrop: 'static',
				keyboard: false
			});
			//$('.next_approver_error').text('');
			$("#updateba").modal('show');
		});
		$('.btn_rej').click(function() {
			$('#confirm_rej').modal({
				backdrop: 'static',
				keyboard: false
			});
			$("#confirm_rej").modal('show');
		});

		$('.inputhasil').click(function() {
			var val = $(this).get(0).id;
			//alert(val);
			$('#id_prm').val(val);
			$('#modalhasiluji').modal({
				backdrop: 'static',
				keyboard: false
			});
			$("#modalhasiluji").modal('show');
		});
		$('.yes_app').click(function() {
			var id = <?php echo $id_pengajuan; ?>;
			var nilai = 3;
			var urutan = <?php echo $next_urutan; ?>;
			var role = <?php echo $next_role; ?>;
			var id_jenis_pengujian = <?php echo $id_jenis_pengujian; ?>;
			var jml_approver = <?php echo $jml_approver; ?>;
			var note = $('#note').val();
			var approver = [];
			var id_satker = <?php echo $id_satker; ?>;
			var ada = <?php echo $jml_next; ?>;

			$.each($("input[name='approver[]']:checked"), function() {
				approver.push($(this).val());
			});
			$('.next_approver_error').text('');
			if (approver.length == 0 && ada > 0) {
				$('.next_approver_error').text('Tidak ada approver yang dipilih');
				return false;
			}

			$("#yes_app").attr("disabled", true);
			$("#output").html('<div style="padding:10px"><img src="<?php echo URL('assets/loading.gif'); ?>" alt="Please Wait"/> <span>Loading...</span></div>');

			var url = "{{ URL('pengajuan/upd_status') }}";
			$.ajax({
				data: {
					id: id,
					nilai: nilai,
					urutan: urutan,
					role: role,
					note: note,
					id_jenis_pengujian: id_jenis_pengujian,
					approver: approver,
					id_satker: id_satker,
					jml_approver: jml_approver,
					_token: "{{ csrf_token() }}"
				},
				url: url,
				type: "POST",
				success: function(response) {
					$('#confirm_appr').modal('hide');
					var status = 'approved';
					$("#id_text").html('<b>Success,</b> Pengajuan telah di ' + status);
					// $("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
					// 	$("#success-alert").alert('close');
					// 	location.reload();
					// 	$("#yes_app").attr("disabled", false);
					// });

                    $("#success-alert").show();
                    $("#yes_app").attr("disabled", false);
                    location.reload();    
				},
				error: function(XMLHttpRequest) {
					console.log(XMLHttpRequest);
				}
			});
		});


		$('.tbh_lab').click(function() {
			var id_sample = $("[name='id_sample'] option:selected").val();
			var id_lab = $("[name='id_lab'] option:selected").val();
			var id = <?php echo $id_pengajuan; ?>;
			var url = "{{ URL('pengajuan/updateLAB') }}";

			$("#tbh_lab").attr("disabled", true);
			$.ajax({
				data: {
					id_pengajuan: id,
					id_sample: id_sample,
					id_lab: id_lab,
					_token: "{{ csrf_token() }}"
				},
				url: url,
				type: 'POST',
				url: url,
				error: function(XMLHttpRequest) {
					console.log(XMLHttpRequest)
				},
				success: function(response) {

					if (response != 'taken') {

						$('#frm_user').modal('hide');
						$("#id_text").html('<b>Success,</b> Tambah Laboratorium');
						$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
							$("#success-alert").alert('close');
							location.reload();
							$("#tbh_lab").attr("disabled", false);
						});
					}
				}
			})

		});

		$('.tbh_ppc').click(function() {
			var qty_ppc = $('#qty_ppc').val();
			var id = <?php echo $id_pengajuan; ?>;
			var url = "{{ URL('pengajuan/updatePPC') }}";
			$("#tbh_ppc").attr("disabled", true);
			$.ajax({
				data: {
					id_pengajuan: id,
					qty_ppc: qty_ppc,
					_token: "{{ csrf_token() }}"
				},
				url: url,
				type: 'POST',
				url: url,
				error: function(XMLHttpRequest) {
					console.log(XMLHttpRequest)
				},
				success: function(response) {

					if (response != 'taken') {

						$('#frm_user').modal('hide');
						$("#id_text").html('<b>Success,</b> Tambah PPC');
						$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
							$("#success-alert").alert('close');
							location.reload();
							$("#tbh_ppc").attr("disabled", false);
						});
					}
				}
			})
		});

		$('.tbh_sert').click(function() {
			var bsert = $('#bsert').val();
			var id = <?php echo $id_pengajuan; ?>;
			var url = "{{ URL('pengajuan/updateSERT') }}";
			$("#tbh_ppc").attr("disabled", true);
			$.ajax({
				data: {
					id_pengajuan: id,
					bsert: bsert,
					_token: "{{ csrf_token() }}"
				},
				url: url,
				type: 'POST',
				url: url,
				error: function(XMLHttpRequest) {
					console.log(XMLHttpRequest)
				},
				success: function(response) {

					if (response != 'taken') {

						$('#frm_user').modal('hide');
						$("#id_text").html('<b>Success,</b> Tambah PPC');
						$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
							$("#success-alert").alert('close');
							location.reload();
							$("#bsert").attr("disabled", false);
						});
					}
				}
			})
		});

		$('.tbh_uji').click(function() {
			var tipe = 1;
			var hs = $('#hasiluji').val();
			var id_prm = $('#id_prm').val();
			var bakumutu = $('#bakumutu').val();
			var satuan = $('#satuan').val();
			var metode_uji = $('#metode_uji').val();
			if (hs == '' || bakumutu == '' || satuan == '' || metode_uji == '') {
				alert('isian harus lengkap');
				return false;
			}

			var url = "{{ URL('pengajuan5/HASIL2') }}";
			$("#tbh_uji").attr("disabled", true);
			$.ajax({
				data: {
					id_prm: id_prm,
					metode_uji: metode_uji,
					hs: hs,
					tipe: tipe,
					bakumutu: bakumutu,
					satuan: satuan,
					_token: "{{ csrf_token() }}"
				},
				url: url,
				type: 'POST',
				url: url,
				error: function(XMLHttpRequest) {
					console.log(XMLHttpRequest)
				},
				success: function(response) {

					if (response != 'taken') {
						location.reload();

					}
				}
			})
		});
		$('.tbh_jdw').click(function() {
			//alert('demo');
			var id = <?php echo $id_pengajuan; ?>;
			var url = "{{ URL('pengajuan/insertJDW') }}";
			var tgl_mulai = $('#tgl_mulai').val();
			var jml_hari = $('#jml_hari').val();
			var tgl_berakhir = $('#tgl_berakhir').val();

			var startDay = new Date(tgl_mulai);
			var endDay = new Date(tgl_berakhir);
			var millisecondsPerDay = 1000 * 60 * 60 * 24;
			var millisBetween = endDay.getTime() - startDay.getTime();
			var days = Math.round(millisBetween / millisecondsPerDay);
			days = days + 1;

            if(tgl_berakhir == '' || tgl_berakhir == null || endDay < startDay) {
                $("#err_text").html('<b>Tanggal Selesai,</b> Harap di isi dengan benar.');
                $("#danger-alert").fadeTo(2000, 500).slideUp(500, function() {
                    $("#danger-alert").alert('close');
                });
            } else {
    			$("#tbh_jdw").attr("disabled", true);
    			$.ajax({
    				data: {
    					id_pengajuan: id,
    					tgl_mulai: tgl_mulai,
    					tgl_berakhir: tgl_berakhir,
    					jml_hari: days,
    					_token: "{{ csrf_token() }}"
    				},
    				url: url,
    				type: 'POST',
    				url: url,
    				error: function(XMLHttpRequest) {
    					console.log(XMLHttpRequest)
    				},
    				success: function(response) {

    					if (response != 'taken') {

    						$('#frm_user').modal('hide');
    						$("#id_text").html('<b>Success,</b> Tambah PPC');
    						$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
    							$("#success-alert").alert('close');
    							location.reload();
    							$("#tbh_jdw").attr("disabled", false);
    						});
    					}
    				}
    			})
            }
		});

		$('.yes_rej').click(function() {
			var id = <?php echo $id_pengajuan; ?>;
			var nilai = 2;
			var urutan = <?php echo $next_urutan; ?>;
			var role = <?php echo $next_role; ?>;
			var id_jenis_pengujian = <?php echo $id_jenis_pengujian; ?>;
			var note = $('#notes').val();
			$("#yes_rej").attr("disabled", true);
			var url = "{{ URL('pengajuan/upd_status') }}";
			$.ajax({
				data: {
					id: id,
					nilai: nilai,
					urutan: urutan,
					role: role,
					note: note,
					id_jenis_pengujian: id_jenis_pengujian,
					_token: "{{ csrf_token() }}"
				},
				url: url,
				type: "POST",
				success: function(response) {
					$('#confirm_appr').modal('hide');
					var status = 'rejected';

					$("#id_text").html('<b>Success,</b> Pengajuan telah di ' + status);
					$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
						$("#success-alert").alert('close');
						location.reload();
						$("#yes_rej").attr("disabled", false);
					});
				},
				error: function(XMLHttpRequest) {
					console.log(XMLHttpRequest);
				}
			});
		});
	});

	$(".show_input_nama_ttd").click(function() {
		$("#modalnamattd").modal('show');
	});

	$(".save_nama_ttd_penawaran").click(function() {

		var idPengajuan = <?php echo $id_pengajuan; ?>;
		var namaTttPenawaran = $("#nama_ttd_penawaran").val();

		var data = {
			id_pengajuan: idPengajuan,
			nama_ttd_penawaran: namaTttPenawaran,
			_token: "{{ csrf_token() }}"
		};

		var url = "{{ url('pengajuan/updatenamattdpenawarang') }}"

		console.log(data);

		$.ajax({
			data: data,
			url: url,
			type: "POST",
			success: function(response) {
				console.log(response);
				window.location.reload();
			}
		});

		return false;
	});

	$(".unduh_order_excel").click(function() {
		$("#tbn_unduh_order").click();
		return false;
	});

	// Handle calculate biaya by diskon
	$(document).on("keyup click blur", ".parameter_uji-diskon", function(e) {
		e.preventDefault();
		clearTimeout(timer);

		var diskon = 0;
		diskon = (diskon == "") ? 0 : diskon;
		var biayaPelatihan_temp = $(".parameter_uji-biaya_pelatihan_temp").val();
		var biayaSertifikat_temp = $(".parameter_uji-biaya_sertifikat_temp").val();
		var biayaPelatihan = $(".parameter_uji-biaya_pelatihan");
		var totalBiaya = $(".parameter_uji-total_biaya");

		var diskonTotal = (parseFloat(biayaPelatihan_temp) * diskon) / 100;
		var totalBiayaPelatihan = parseFloat(biayaPelatihan_temp) - parseFloat(diskonTotal);
		var totalBiataTemp = totalBiayaPelatihan + parseFloat(biayaSertifikat_temp);

		biayaPelatihan.html("Rp " + totalBiayaPelatihan.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1."));
		totalBiaya.html("Rp " + totalBiataTemp.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1."));

		// Update diskon after few second
		timer = setTimeout(function() {
			var idPengajuan = "{{@$id_pengajuan}}";
			var url = "{{ URL('DataPengajuan5/setdiskon') }}";

			$.ajax({
				url: url,
				type: "post",
				data: {
					_token: "{{ csrf_token() }}",
					ref: idPengajuan,
					diskon: diskon
				},
				dataType: "json",
				success: function(response) {
					if (response.status === false) {
						alert(response.data);
					};
				}
			});
		}, 500);
	});

	// Handle state
	$(document).on("keyup click", ".hasil_evaluasi-jumlah_kehadiran", function(e) {
		isChangeHasilEvaluasi = true;
		$(".hasil_evaluasi-action-save").removeAttr("disabled");
	});
	$(document).on("click", ".hasil_evaluasi-mendapat_sertifikat", function(e) {
		isChangeHasilEvaluasi = true;
		$(".hasil_evaluasi-action-save").removeAttr("disabled");
	});

	// Handle hasil evaluasi
	$(document).on("click", ".hasil_evaluasi-action-save", function(e) {
		e.preventDefault();
		var idPengajuan = "{{@$id_pengajuan}}";
		var url = "{{ URL('DataPengajuan5/sethasilevaluasi') }}";
		var payload = [];

		// Collect Jumlah Kehadiran
		$(".hasil_evaluasi-jumlah_kehadiran").each((index, item) => {
			var ref = $(item).attr("data-index");
			var value = $(item).val();

			payload[ref] = {
				user_id: ref,
				jumlah_kehadiran: value,
				mendapat_sertifikat: 0,
			};
		});

		// Collect Mendapatkan Sertifikat
		$(".hasil_evaluasi-mendapat_sertifikat:checked").each((index, item) => {
			var ref = $(item).attr("data-index");
			var value = $(item).val();

			payload[ref].mendapat_sertifikat = value;
		});

		// Reset index by zero
		var payloadFiltered = payload.filter(Boolean);

		$.ajax({
			url: url,
			type: "post",
			data: {
				_token: "{{ csrf_token() }}",
				ref: idPengajuan,
				hasil_evaluasi: payloadFiltered,
			},
			dataType: "json",
			success: function(response) {
				if (response.status === false) {
					alert(response.data);
					$(".hasil_evaluasi-action-save").removeAttr("disabled");
				};

				isChangeHasilEvaluasi = false;
			},
			beforeSend: function() {
				$(".hasil_evaluasi-action-save").attr("disabled", true);
			},
		});
	});

	$('#tbh_keterangan').click(function(){
		const para = document.createElement("div");
		let nomerlur = $('#inc').val();
		var juml = parseInt(nomerlur) + parseInt(1);
		$('#inc').val(juml);
		var	keterang = `	<div class="form-group row">
					<label class="control-label col-sm-12" required>Pengajar</label>
					<div class="col-sm-12">
						<select name="id_analis[]" id="id_analis" class="form-control cx__pengajar-id_`+juml+` select2_`+juml+`" style="width: 100%;" onchange="mychange(this.value,`+juml+`)">
							<option selected value="0" >-- Pilih --</option>
							<option value="f184a4905563118908e739e3cc003466">+ Tambah Baru (External)</option>`;
							<?php
								if(!empty($analis)){
									foreach($analis as $analis) {
							?>
										keterang +=	`<option value="{{$analis->id}}"> {{$analis->id}} - {{$analis->name}}</option>`;
							<?php 		
									}
								}
							?>
							
				keterang +=		`</select>
					</div>
				</div>`;
				
			keterang +=	`<div class="cx__pengajar-group1_`+juml+`">
					<div class="form-group row">
						<label class="control-label col-sm-12" required>Surat Tugas</label>
						<div class="col-sm-12">
							<input type="file" name="file_surat_tugas[]" id="file_surat_tugas" class="form-control" accept=".pdf, .doc, .docx" />
						</div>
					</div>
					<div class="form-group row">
						<label class="control-label col-sm-12" required>Status Team Pengajar</label>
						<div class="col-sm-12">
							<input type="text" name="cx__pengajar-group1-tipe[]" id="cx__pengajar-group1-tipe" class="form-control" maxlength="100" />
						</div>
					</div>
				</div>`;
				
			keterang +=	`<div class="cx__pengajar-group2_`+juml+`" style="display: none;">
					<div class="form-group row">
						<label class="control-label col-sm-12" required>Nama Lengkap</label>
						<div class="col-sm-12">
							<input type="text" name="cx__pengajar-nama_lengkap[]" id="cx__pengajar-nama_lengkap" class="form-control" maxlength="255" />
						</div>
					</div>
					<div class="form-group row">
						<label class="control-label col-sm-12">NIP</label>
						<div class="col-sm-12">
							<input type="text" name="cx__pengajar-nip[]" id="cx__pengajar-nip" class="form-control" maxlength="20" />
						</div>
					</div>
					<div class="form-group row">
						<label class="control-label col-sm-12">NPWP</label>
						<div class="col-sm-12">
							<input type="text" name="cx__pengajar-npwp[]" id="cx__pengajar-npwp" class="form-control" maxlength="20" />
						</div>
					</div>
					<div class="form-group row">
						<label class="control-label col-sm-12">No. Telepon</label>
						<div class="col-sm-12">
							<input type="text" name="cx__pengajar-no_telp[]" id="cx__pengajar-no_telp" class="form-control" maxlength="20" />
						</div>
					</div>
					<div class="form-group row">
						<label class="control-label col-sm-12">Email</label>
						<div class="col-sm-12">
							<input type="text" name="cx__pengajar-email[]" id="cx__pengajar-email" class="form-control" maxlength="150" />
						</div>
					</div>
					<div class="form-group row">
						<label class="control-label col-sm-12" required>Status Team Pengajar</label>
						<div class="col-sm-12">
							<input type="text" name="cx__pengajar-tipe[]" id="cx__pengajar-tipe" class="form-control" maxlength="100" />
						</div>
					</div>
					<div class="form-group row">
						<label class="control-label col-sm-12">Dokumen CV</label>
						<div class="col-sm-12">
							<input type="file" name="cx__pengajar-file_cv[]" id="cx__pengajar-file_cv" class="form-control" accept=".pdf, .doc, .docx"/>
						</div>
					</div>
				</div>`;

		var incre = '<div class="row" id="tambah_analis_'+juml+'">';
		incre += keterang;
		incre += '<button class="btn btn-danger" onclick="myFunction('+juml+')"><i class="fa fa-times" aria-hidden="true"></i></button> </div></div>';
		html = incre.trim(); // Never return a space text node as a result
		para.innerHTML = html;	
		document.getElementById("div_keterangan").appendChild(para);
		$(".select2_"+juml).select2({ dropdownParent: $('#modalana') });			
	});

	function myFunction(juml) {
		const element = document.getElementById("tambah_analis_"+juml);
		element.remove()
	}

	function mychange(value,juml){
		// $(".cx__pengajar-id_"+juml).on("change", function() {
			// var value = $(this).val();
			var inputGroup1 = $(".cx__pengajar-group1_"+juml);
			var inputGroup2 = $(".cx__pengajar-group2_"+juml);

			if (value === "f184a4905563118908e739e3cc003466") {
				inputGroup1.hide();
				inputGroup2.show();
			} else {
				inputGroup1.show();
				inputGroup2.hide();
			};
		// });
	}
</script>
@endsection