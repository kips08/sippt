@extends('layouts/app')
@section('title','Persediaan Alat dan Mesin')
@section('judul_utama','Alat dan Mesin')
@section('judul_sub','List')

@section('isi')

{{-- css tambahan --}}
<!-- daterange picker -->
<link rel="stylesheet" href="{{url('lte/plugins/daterangepicker/daterangepicker.css')}}">
<!-- iCheck for checkboxes and radio inputs -->
<link rel="stylesheet" href="{{url('lte/plugins/icheck-bootstrap/icheck-bootstrap.min.css')}}">
<!-- Bootstrap Color Picker -->
<link rel="stylesheet" href="{{url('lte/plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css')}}">
<!-- Tempusdominus Bbootstrap 4 -->
<link rel="stylesheet" href="{{url('lte/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css')}}">
<!-- Select2 -->
<link rel="stylesheet" href="{{url('lte/plugins/select2/css/select2.min.css')}}">
<link rel="stylesheet" href="{{url('lte/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css')}}">
<!-- Bootstrap4 Duallistbox -->
<link rel="stylesheet" href="{{url('lte/plugins/bootstrap4-duallistbox/bootstrap-duallistbox.min.css')}}">
<!-- fullCalendar -->
<link rel="stylesheet" href="{{url('lte/plugins/fullcalendar/main.min.css')}}">
<link rel="stylesheet" href="{{url('lte/plugins/fullcalendar-daygrid/main.min.css')}}">
<link rel="stylesheet" href="{{url('lte/plugins/fullcalendar-timegrid/main.min.css')}}">
<link rel="stylesheet" href="{{url('lte/plugins/fullcalendar-bootstrap/main.min.css')}}">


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
            <h4>Persediaan Alat atau Mesin</h4>
            <button class="btn btn-success show_form_tambah">
                <i class="fa fa-plus"></i> Tambah Alat atau Mesin
            </button>
        </div>
        <div class="card-body">

            <div class='alert alert-info alert-dismissable' id="success-alert" style="display: none;">
                <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
                <div id="id_text"><b>Welcome</b></div>
            </div>

            <div class='alert alert-danger alert-dismissable' id="error-alert" style="display: none;">
                <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
                <div id="id_text_error"><b>Welcome</b></div>
            </div>

            <table class="table table-striped" id="tbl_persediaan_alat_dan_mesin">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Alat Atau Mesin</th>
                        {{-- <th>Kode Satker</th> --}}
                        <th>Merek</th>
                        <th>Tahun Pembuatan</th>
                        <th>Lokasi</th>
                        <th>Kalibrasi Akhir</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                <?php $x=1; ?>
                @foreach ($listAlat as $item)
                    <tr>
                        <th>{{$x}}</th>
                        <th>
                            <?php $gambar = substr($item->gambar,1,strlen($item->gambar)); ?>
                            <?php //echo $gambar; ?>
                            <?php //echo $item->gambar; ?>
                            <img src="{{ url($gambar) }}" width="35" height="35">
                        </th>
                        <td>
                            @foreach ($listJenisAlatDanMesin as $alat)
                                @if($alat->id == $item->id_jenis_alat_dan_mesin)
                                    {{$alat->nama}}
                                @endif
                            @endforeach
                        </td>
                        {{-- <td>{{$item->kode_satker}}</td> --}}
                        <td>{{$item->merek}}</td>
                        <td>{{$item->tahun_pembuatan}}</td>
                        <td>{{$item->lokasi_mesin_atau_peralatan}}</td>
                        <td>{{$item->kalibrasi_akhir}}</td>
                        <td>
                            <button id="{{$item}}" class="btn btn-xs btn-primary show_info">
                                <i class="fa fa-info-circle"></i> Detail
                            </button>
                            <button id="{{$item}}" class="bt btn-warning btn-xs show_form_edit">
                                <i class="fa fa-edit"></i> Edit
                            </button>
                            <button id="{{$item->id}}" class="btn btn-xs btn-danger show_konfm_delete" style="color: white;">
                                <i class="fa fa-trash-o"></i>Delete
                            </button>
                        </td>
                    </tr>
                    <?php $x++; ?>
                @endforeach
                </tbody>

            </table>
        </div>

    </div>

    <!-- Modal tambah Persediaan-->
    <div class="modal fade" id="tambah_persediaan" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Tambah Alat Atau Mesin</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>

            <div class="modal-body">
                <form role="form" id="form_tambah" autocomplete="off" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="form-group">
                        <label for="id_jenis_alat_dan_mesin">Jenis Alat atau Mesin
                            {{-- <span id="error_lb_jenis_alat_dan_mesin" class="text-danger" style="display: inline;">
                            </span> --}}
                        </label>
                        <select name="id_jenis_alat_dan_mesin" type="text" class="form-control select2" style="width: 100%;" id="id_jenis_alat_dan_mesin">
                            <?php $i=0; ?>
                            @foreach ($listJenisAlatDanMesin as $item)
                                @if ($i == 0)
                                    <option value="0" selected>Pilih Jenis Alat atau Mesin</option>
                                    <option value="{{$item->id}}">{{$item->nama}}</option>
                                @else
                                    <option value="{{$item->id}}">{{$item->nama}}</option>
                                @endif

                                <?php $i++; ?>
                            @endforeach
                        </select>
                        <span id="error_id_jenis_alat_dan_mesin" style="display: none;" class="text-danger"><b>Jenis alat atau mesin harus dipilih</b></span>
                    </div>
                    <div class="form-group">
                      <label for="merek">Merek</label>
                      <input name="merek" type="text" class="form-control" id="merek">
                      <span id="error_merek" style="display: none;" class="text-danger"><b>Merek tidak boleh kosong</b></span>
                    </div>
                    <div class="form-group">
                      <label for="tahun_pembuatan">Tahun Pembuatan</label>
                      <input name="tahun_pembuatan" type="number" class="form-control" id="tahun_pembuatan">
                      <span id="error_tahun_pembuatan" style="display: none;" class="text-danger"><b>Tahun pembuatan tidak boleh kosong</b></span>
                    </div>
                    <div class="form-group">
                        <label for="tahun_pembelian">Tahun Pembelian</label>
                        <input name="tahun_pembelian" type="number" class="form-control" id="tahun_pembelian">
                        <span id="error_tahun_pembelian" style="display: none;" class="text-danger"><b>Tahun pembelian tidak boleh kosong</b></span>
                    </div>
                    <div class="form-group">
                        <label for="tipe">Tipe</label>
                        <input name="tipe" type="text" class="form-control" id="tipe">
                        <span id="error_tipe" style="display: none;" class="text-danger"><b>Tipe tidak boleh kosong</b></span>
                    </div>
                    <div class="form-group">
                        <label for="range_ukur">Range Ukur</label>
                        <input name="range_ukur" type="text" class="form-control" id="range_ukur">
                        <span id="error_range_ukur" style="display: none;" class="text-danger"><b>Range ukur tidak boleh kosong</b></span>
                    </div>
                    <div class="form-group">
                        <label for="lokasi_mesin_atau_peralatan">Lokasi Mesin Atau Peralatan</label>
                        <input name="lokasi_mesin_atau_peralatan" type="text" class="form-control" id="lokasi_mesin_atau_peralatan">
                        <span id="error_lokasi_mesin_atau_peralatan" style="display: none;" class="text-danger"><b>Lokasi mesin atau peralatan tidak boleh kosong</b></span>
                    </div>
                    <div class="form-group">
                        <label>Kalibrasi Awal</label>
                          <div class="input-group date" id="inputan_kalibrasi_awal" data-target-input="nearest">
                              <input name="kalibrasi_awal" type="text" id="kalibrasi_awal" class="form-control datetimepicker-input" data-target="#inputan_kalibrasi_awal"/>
                              <div class="input-group-append" data-target="#inputan_kalibrasi_awal" data-toggle="datetimepicker">
                                  <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                              </div>
                          </div>
                          <span id="error_kalibrasi_awal" style="display: none;" class="text-danger"><b>Kalibrasi awal tidak boleh kosong</b></span>
                    </div>
                    <div class="form-group">
                        <label>Kalibrasi Akhir</label>
                          <div class="input-group date" id="inputan_kalibrasi_akhir" data-target-input="nearest">
                              <input name="kalibrasi_akhir" id="kalibrasi_akhir" type="text" class="form-control datetimepicker-input" data-target="#inputan_kalibrasi_akhir"/>
                              <div class="input-group-append" data-target="#inputan_kalibrasi_akhir" data-toggle="datetimepicker">
                                  <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                              </div>
                          </div>
                          <span id="error_kalibrasi_akhir" style="display: none;" class="text-danger"><b>Kalibrasi akhir tidak boleh kosong</b></span>
                    </div>
                    {{-- <div class="form-group">
                        <label for="kalibrasi_awal">Kalibrasi Awal</label>
                        <input name="kalibrasi_awal" type="date" class="form-control datetimepicker-input" id="kalibrasi_awal">
                    </div>
                    <div class="form-group">
                        <label for="kalibrasi_akhir">Kalibrasi Akhir</label>
                        <input name="kalibrasi_akhir" type="date" class="form-control datetimepicker-input" id="kalibrasi_akhir">
                    </div> --}}
                    <div class="form-group">
                        <label for="keteragan">Keterangan</label>
                        <input name="keteragan" type="text" class="form-control" id="keteragan">
                        <span id="error_keteragan" style="display: none;" class="text-danger"><b>Keterangan tidak boleh kosong</b></span>
                    </div>
                    <div class="form-group">
                        <label for="kondisi">Kondisi Alat atau Mesin</label>
                        <select name="kondisi" class="form-control" id="kondisi">
                            <option value="0">Pilih Kondisi</option>
                            <option value="baik">Baik</option>
                            <option value="rusak">Rusak</option>
                        </select>
                        <span id="error_kondisi" style="display: none;" class="text-danger"><b>Kondisi harus dipilih</b></span>
                    </div>
                    <div class="form-group">
                        <label for="gambar">Gambar</label>
                        {{-- <input name="gambar" type="file" class="form-control-file" id="gambar" accept=".jpeg, .png, .jpg"> --}}
                        <div class="input-group">
                            <div class="custom-file">
                              <input name="gambar" type="file" class="custom-file-input" id="gambar" accept=".jpeg,.jpg,.png">
                              <label class="custom-file-label" for="gambar">Pilih Gambar</label>
                            </div>
                            {{-- <div class="input-group-append">
                              <span class="input-group-text" id="">Upload</span>
                            </div> --}}
                        </div>
                        <span id="error_gambar" style="display: none;" class="text-danger"><b>Gambar harus dimasukan</b></span>
                    </div>
                    <div class="form-group">
                        <img src="#" id="lihat_gambar" width="200" height="200" alt="Preview Gambar"/>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <a href="#"><button class="btn btn-primary simpan">Save</button></a>
                </form>
            </div>
        </div>
        </div>
    </div>

    <!-- modal confir delete -->
    <div class="modal fade" tabindex="-1" id="knfm_delete">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Konfirmasi Hapus</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <p>Yakin Akan dihapus?</p>
              <input type="hidden" id="id_persediaan_alat">
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-danger" data-dismiss="modal">Tidak</button>
              <button type="button" class="btn btn-success action_delete">Ya</button>
            </div>
          </div>
        </div>
    </div>

    <!-- Modal Edit Peralatan-->
    <div class="modal fade" id="edit_persediaan" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Edit Alat Atau Mesin</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>
            <div class="modal-body">
                <form role="form" id="form_edit" autocomplete="off" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <input type="hidden" id="edit_id_persediaan">
                    <div class="form-group">
                        <label for="edit_id_jenis_alat_dan_mesin">Jenis Alat atau Mesin
                            <span id="error_lb_jenis_alat_dan_mesin" class="text-danger" style="display: inline;">
                            </span>
                        </label>
                        <select name="id_jenis_alat_dan_mesin" type="text" class="form-control select2" id="edit_id_jenis_alat_dan_mesin">
                            <?php $i=0; ?>
                            @foreach ($listJenisAlatDanMesin as $item)
                                @if ($i == 0)
                                    <option value="0" selected>Pilih Jenis Alat atau Mesin</option>
                                    <option value="{{$item->id}}">{{$item->nama}}</option>
                                @else
                                    <option value="{{$item->id}}">{{$item->nama}}</option>
                                @endif

                                <?php $i++; ?>
                            @endforeach
                        </select>
                        <span id="error_edit_id_jenis_alat_dan_mesin" style="display: none;" class="text-danger"><b>Pilih salah satu jenis alat atau mesin</b></span>
                    </div>
                    <div class="form-group">
                      <label for="edit_merek">Merek</label>
                      <input name="merek" type="text" class="form-control" id="edit_merek">
                      <span id="error_edit_merek" style="display: none;" class="text-danger"><b>Merek tidak boleh kosong</b></span>
                    </div>
                    <div class="form-group">
                      <label for="edit_tahun_pembuatan">Tahun Pembuatan</label>
                      <input name="tahun_pembuatan" type="number" class="form-control" id="edit_tahun_pembuatan">
                      <span id="error_edit_tahun_pembuatan" style="display: none;" class="text-danger"><b>Tahun pembuatan tidak boleh kosong</b></span>
                    </div>
                    <div class="form-group">
                        <label for="edit_tahun_pembelian">Tahun Pembelian</label>
                        <input name="tahun_pembelian" type="number" class="form-control" id="edit_tahun_pembelian">
                        <span id="error_edit_tahun_pembelian" style="display: none;" class="text-danger"><b>Tahun pembelian tidak boleh kosong</b></span>
                    </div>
                    <div class="form-group">
                        <label for="edit_tipe">Tipe</label>
                        <input name="tipe" type="text" class="form-control" id="edit_tipe">
                        <span id="error_edit_tipe" style="display: none;" class="text-danger"><b>Tipe tidak boleh kosong</b></span>
                    </div>
                    <div class="form-group">
                        <label for="edit_range_ukur">Range Ukur</label>
                        <input name="range_ukur" type="text" class="form-control" id="edit_range_ukur">
                        <span id="error_edit_range_ukur" style="display: none;" class="text-danger"><b>Range ukur tidak boleh kosong</b></span>
                    </div>
                    <div class="form-group">
                        <label for="edit_lokasi_mesin_atau_peralatan">Lokasi Mesin Atau Peralatan</label>
                        <input name="lokasi_mesin_atau_peralatan" type="text" class="form-control" id="edit_lokasi_mesin_atau_peralatan">
                        <span id="error_edit_lokasi_mesin_atau_peralatan" style="display: none;" class="text-danger"><b>Lokasi mesin atau peralatan tidak boleh kosong</b></span>
                    </div>
                    <div class="form-group">
                        <label>Kalibrasi Awal</label>
                          <div class="input-group date" id="edit_inputan_kalibrasi_awal" data-target-input="nearest">
                              <input name="kalibrasi_awal" type="text" id="edit_kalibrasi_awal" class="form-control datetimepicker-input" data-target="#edit_inputan_kalibrasi_awal"/>
                              <div class="input-group-append" data-target="#edit_inputan_kalibrasi_awal" data-toggle="datetimepicker">
                                  <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                              </div>
                          </div>
                          <span id="error_edit_kalibrasi_awal" style="display: none;" class="text-danger"><b>Kalibrasi awal tidak boleh kosong</b></span>
                    </div>
                    <div class="form-group">
                        <label>Kalibrasi Akhir</label>
                          <div class="input-group date" id="edit_inputan_kalibrasi_akhir" data-target-input="nearest">
                              <input name="kalibrasi_awal" type="text" id="edit_kalibrasi_akhir" class="form-control datetimepicker-input" data-target="#edit_inputan_kalibrasi_akhir"/>
                              <div class="input-group-append" data-target="#edit_inputan_kalibrasi_akhir" data-toggle="datetimepicker">
                                  <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                              </div>
                          </div>
                          <span id="error_edit_kalibrasi_akhir" style="display: none;" class="text-danger"><b>Kalibrasi akhir tidak boleh kosong</b></span>
                    </div>
                    {{-- <div class="form-group">
                        <label for="edit_kalibrasi_awal">Kalibrasi Awal</label>
                        <input name="kalibrasi_awal" type="date" class="form-control" id="edit_kalibrasi_awal">
                    </div>
                    <div class="form-group">
                        <label for="edit_kalibrasi_akhir">Kalibrasi Akhir</label>
                        <input name="kalibrasi_akhir" type="date" class="form-control" id="edit_kalibrasi_akhir">
                    </div> --}}
                    <div class="form-group">
                        <label for="edit_keteragan">Keterangan</label>
                        <input name="keteragan" type="text" class="form-control" id="edit_keteragan">
                        <span id="error_edit_keteragan" style="display: none;" class="text-danger"><b>Keterangan tidak boleh kosong</b></span>
                    </div>
                    <div class="form-group">
                        <label for="edit_kondisi">Kondisi Alat atau Mesin</label>
                        <select name="kondisi" class="form-control" id="edit_kondisi">
                            <option value="0">Pilih Kondisi</option>
                            <option value="baik">Baik</option>
                            <option value="rusak">Rusak</option>
                        </select>
                        <span id="error_edit_kondisi" style="display: none;" class="text-danger"><b>kondisi alat tidak boleh kosong</b></span>
                    </div>
                    <div class="form-group">
                        <label for="edit_gambar">Gambar</label>
                        {{-- <input name="gambar" type="file" class="form-control-file" id="edit_gambar" accept=".jpeg,.jpg,.png"> --}}
                        <div class="input-group">
                            <div class="custom-file">
                              <input name="gambar" type="file" class="custom-file-input" id="edit_gambar" accept=".jpeg,.jpg,.png">
                              <label class="custom-file-label" for="edit_gambar">Pilih Gambar</label>
                            </div>
                            {{-- <div class="input-group-append">
                              <span class="input-group-text" id="">Upload</span>
                            </div> --}}
                        </div>
                        <span id="error_edit_gambar" style="display: none;" class="text-danger"><b>Gambar harus dimasukan</b></span>
                    </div>
                    <div class="form-group">
                        <img src="#" id="edit_lihat_gambar" width="200" height="200" alt="Preview Gambar"/>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <a href="#"><button class="btn btn-primary action_simpan_edit">Save</button></a>
                </form>
            </div>
        </div>
        </div>
    </div>

    <!-- Modal info Persediaan-->
    <div class="modal fade" id="info_persediaan" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Detail Alat atau Mesin</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>
            <div class="modal-body">
                <form role="form" id="info_tambah" autocomplete="off" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="form-group">

                        <div class="form-group">
                            <center>
                                <img src="#" id="info_lihat_gambar" width="200" height="200" alt="Preview Gambar"/>
                            </center>
                        </div>

                        <label for="id_jenis_alat_dan_mesin">Jenis Alat atau Mesin
                            {{-- <span id="error_lb_jenis_alat_dan_mesin" class="text-danger" style="display: inline;">
                            </span> --}}
                        </label>
                        <select name="id_jenis_alat_dan_mesin" type="text" class="form-control select2" style="width: 100%;" id="info_id_jenis_alat_dan_mesin" disabled>
                            <?php $i=0; ?>
                            @foreach ($listJenisAlatDanMesin as $item)
                                @if ($i == 0)
                                    <option value="0" selected>Pilih Jenis Alat atau Mesin</option>
                                    <option value="{{$item->id}}">{{$item->nama}}</option>
                                @else
                                    <option value="{{$item->id}}">{{$item->nama}}</option>
                                @endif

                                <?php $i++; ?>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                      <label for="info_merek">Merek</label>
                      <input name="merek" type="text" class="form-control" id="info_merek" readonly>
                    </div>
                    <div class="form-group">
                      <label for="info_tahun_pembuatan">Tahun Pembuatan</label>
                      <input name="tahun_pembuatan" type="number" class="form-control" id="info_tahun_pembuatan" readonly>
                    </div>
                    <div class="form-group">
                        <label for="info_tahun_pembelian">Tahun Pembelian</label>
                        <input name="tahun_pembelian" type="number" class="form-control" id="info_tahun_pembelian" readonly>
                    </div>
                    <div class="form-group">
                        <label for="info_lokasi_mesin_atau_peralatan">Lokasi Mesin Atau Peralatan</label>
                        <input name="lokasi_mesin_atau_peralatan" type="text" class="form-control" id="info_lokasi_mesin_atau_peralatan" readonly>
                    </div>
                    <div class="form-group">
                        <label>Kalibrasi Awal</label>
                          <div class="input-group date" id="info_inputan_kalibrasi_awal" data-target-input="nearest">
                              <input name="kalibrasi_awal" type="text" id="info_kalibrasi_awal" class="form-control datetimepicker-input" data-target="#info_inputan_kalibrasi_awal" readonly/>
                              <div class="input-group-append" data-target="#info_inputan_kalibrasi_awal" data-toggle="datetimepicker">
                                  <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                              </div>
                          </div>
                    </div>
                    <div class="form-group">
                        <label>Kalibrasi Akhir</label>
                          <div class="input-group date" id="info_inputan_kalibrasi_akhir" data-target-input="nearest">
                              <input name="kalibrasi_akhir" id="info_kalibrasi_akhir" type="text" class="form-control datetimepicker-input" data-target="#info_inputan_kalibrasi_akhir" readonly/>
                              <div class="input-group-append" data-target="#info_inputan_kalibrasi_akhir" data-toggle="datetimepicker">
                                  <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                              </div>
                          </div>
                    </div>
                    <div class="form-group">
                        <label for="info_tipe">Tipe</label>
                        <input name="tipe" type="text" class="form-control" id="info_tipe" readonly>
                    </div>
                    <div class="form-group">
                        <label for="info_range_ukur">Range Ukur</label>
                        <input name="range_ukur" type="text" class="form-control" id="info_range_ukur" readonly>
                    </div>
                    {{-- <div class="form-group">
                        <label for="kalibrasi_awal">Kalibrasi Awal</label>
                        <input name="kalibrasi_awal" type="date" class="form-control datetimepicker-input" id="kalibrasi_awal">
                    </div>
                    <div class="form-group">
                        <label for="kalibrasi_akhir">Kalibrasi Akhir</label>
                        <input name="kalibrasi_akhir" type="date" class="form-control datetimepicker-input" id="kalibrasi_akhir">
                    </div> --}}
                    <div class="form-group">
                        <label for="info_keterangan">Keterangan</label>
                        <input name="keterangan" type="text" class="form-control" id="info_keterangan" readonly>
                    </div>
                    <div class="form-group">
                        <label for="kondisi">Kondisi Alat atau Mesin</label>
                        <select name="kondisi" class="form-control" id="info_kondisi" disabled>
                            <option value="0">Pilih Kondisi</option>
                            <option value="baik">Baik</option>
                            <option value="rusak">Rusak</option>
                        </select>
                    </div>
                    {{-- <div class="form-group">
                        <label for="gambar">gambar</label>
                        <div class="input-group">
                            <div class="custom-file">
                              <input name="gambar" type="file" class="custom-file-input" id="info_gambar" accept=".jpeg,.jpg,.png">
                              <label class="custom-file-label" for="gambar">Pilih gambar</label>
                            </div>
                        </div>
                    </div> --}}
            </div>
            {{-- <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <a href="#"><button class="btn btn-primary simpan">Simpan</button></a>
                </form>
            </div> --}}
        </div>
        </div>
    </div>

{{-- <script src="{{url('lte/plugins/select2/js/select2.full.min.js')}}"></script>
<script src="{{url('lte/plugins/bootstrap4-duallistbox/jquery.bootstrap-duallistbox.min.js')}}"></script> --}}

{{-- script tambahan --}}
<!-- jquery -->
<script src="{{url('lte/plugins/jquery/jquery.js')}}"></script>
<script src="{{url('lte/plugins/jquery/jquery.min.js')}}"></script>
<script src="{{url('lte/plugins/datatables/jquery.dataTables.js')}}"></script>
<script src="{{url('lte/plugins/datatables/jquery.dataTables.min.js')}}"></script>
<!-- Select2 -->
<script src="{{url('lte/plugins/select2/js/select2.full.min.js')}}"></script>
<!-- Bootstrap4 Duallistbox -->
<script src="{{url('lte/plugins/bootstrap4-duallistbox/jquery.bootstrap-duallistbox.min.js')}}"></script>
<!-- InputMask -->
<script src="{{url('lte/plugins/moment/moment.min.js')}}"></script>
<script src="{{url('lte/plugins/inputmask/min/jquery.inputmask.bundle.min.js')}}"></script>
<!-- date-range-picker -->
<script src="{{url('lte/plugins/daterangepicker/daterangepicker.js')}}"></script>
<!-- bootstrap color picker -->
<script src="{{url('lte/plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.min.js')}}"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="{{url('lte/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js')}}"></script>
<!-- Bootstrap Switch -->
<script src="{{url('lte/plugins/bootstrap-switch/js/bootstrap-switch.min.js')}}"></script>
<!-- fullCalendar 2.2.5 -->
<script src="{{url('lte/plugins/moment/moment.min.js')}}"></script>
<script src="{{url('lte/plugins/fullcalendar/main.min.js')}}"></script>
<script src="{{url('lte/plugins/fullcalendar-daygrid/main.min.js')}}"></script>
<script src="{{url('lte/plugins/fullcalendar-timegrid/main.min.js')}}"></script>
<script src="{{url('lte/plugins/fullcalendar-interaction/main.min.js')}}"></script>
<script src="{{url('lte/plugins/fullcalendar-bootstrap/main.min.js')}}"></script>

<script>

    $(document).ready(function () {
        // bsCustomFileInput.init();
    });

    //Initialize Select2 Elements
    $('.select2').select2()

    //Initialize Select2 Elements
    $('.select2bs4').select2({
      theme: 'bootstrap4'
    })

    //Date range picker
    $('#inputan_kalibrasi_awal').datetimepicker({
        format: 'YYYY-MM-DD'
    });

    $('#inputan_kalibrasi_akhir').datetimepicker({
        format: 'YYYY-MM-DD'
    });

    $('#edit_inputan_kalibrasi_awal').datetimepicker({
        format: 'YYYY-MM-DD'
    });

    $('#edit_inputan_kalibrasi_akhir').datetimepicker({
        format: 'YYYY-MM-DD'
    });

    $('#info_inputan_kalibrasi_awal').datetimepicker({
        format: 'YYYY-MM-DD'
    });

    $('#info_inputan_kalibrasi_akhir').datetimepicker({
        format: 'YYYY-MM-DD'
    });

    $("#success-alert").hide();
    $("#error-alert").hide();
    $("#tbl_persediaan_alat_dan_mesin").dataTable();

    $("#gambar").change(function(){
        var reader = new FileReader();
        reader.onload = function (e) {
            $('#lihat_gambar').attr('src', e.target.result);
        }
        reader.readAsDataURL(this.files[0]);
    });

    //event menampilkan gambar
    $("#edit_gambar").change(function(){
        var reader = new FileReader();
        reader.onload = function (e) {
            $('#edit_lihat_gambar').attr('src', e.target.result);
        }
        reader.readAsDataURL(this.files[0]);
    })

    $(".show_form_tambah").click(function(){

        $("#error_id_jenis_alat_dan_mesin").hide();
        $("#error_merek").hide();
        $("#error_tahun_pembuatan").hide();
        $("#error_tahun_pembelian").hide();
        $("#error_lokasi_mesin_atau_peralatan").hide();
        $("#error_kalibrasi_awal").hide();
        $("#error_kalibrasi_akhir").hide();
        $("#error_tipe").hide();
        $("#error_range_ukur").hide();
        $("#error_keteragan").hide();
        $("#error_kondisi").hide();
        $("#error_gambar").hide();
        $("#tambah_persediaan").modal("show");
    })

    $(".simpan").click(function(){
        var data = $("#form_tambah")[0];
        var formData = new FormData();

        //validasi form input
        if(validationFormInput() == false){
            return false;
        }

        //console.log($("#id_jenis_alat_dan_mesin").val());
        formData.append('id_jenis_alat_dan_mesin',$("#id_jenis_alat_dan_mesin").val());
        formData.append('merek',$("#merek").val());
        formData.append('tahun_pembuatan',$("#tahun_pembuatan").val());
        formData.append('tahun_pembelian',$("#tahun_pembelian").val());
        formData.append('lokasi_mesin_atau_peralatan',$("#lokasi_mesin_atau_peralatan").val());
        formData.append('kalibrasi_awal',$("#kalibrasi_awal").val());
        formData.append('kalibrasi_akhir',$("#kalibrasi_akhir").val());
        formData.append('tipe',$("#tipe").val());
        formData.append('range_ukur',$("#range_ukur").val());
        formData.append('keterangan',$("#keteragan").val());
        formData.append('kondisi',$("#kondisi").val());
        formData.append('gambar', document.querySelector('#gambar').files[0]);
        formData.append('_token', "{{ csrf_token() }}");

        console.log(formData.get('kalibrasi_awal'));
        console.log(formData.get('kalibrasi_akhir'));


        //reader.readAsDataURL(this.files[0]);

        var url = "{{ url('persediaan_alat_dan_mesin/create') }}"

        console.log(formData.get("gambar"));

        $.ajax({
            //data:{id:"22", _token:"{{ csrf_token() }}"},
            data:formData,
            url:url,
            cache: false,
            contentType: false,
            processData: false,
            type:"POST",
            success : function(response){
                console.log(response);
                if(response.status == 200){
                    $('#tambah_persediaan').modal('hide');
                    $("#id_text").html('<b>Success, </b> Data telah disimpan');
                    $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                        $("#success-alert").alert('close');
                        window.location.reload();
                        //location.reload();
                    });
                }else{
                    $('#tambah_persediaan').modal('hide');
                    $("#id_text_error").html('<b>Error, </b> '+response.pesan);
                    $("#error-alert").fadeTo(2000, 500).slideUp(500, function(){
                        $("#error-alert").alert('close');
                        window.location.reload();
                        //location.reload();
                    });
                }
            }
        });

        return false;
    });

    //tampilkan konfirmasi delete
    $("#tbl_persediaan_alat_dan_mesin").on('click','.show_konfm_delete',function(){
        var idPersediaanAlat = $(this).attr('id');
        $("#id_persediaan_alat").val(idPersediaanAlat);
        $("#knfm_delete").modal("show");
    });

    // $(".show_konfm_delete").click(function(){
    //     var idPersediaanAlat = $(this).attr('id');
    //     $("#id_persediaan_alat").val(idPersediaanAlat);
    //     $("#knfm_delete").modal("show");
    // });

    $(".action_delete").click(function(){
        var idPersediaan = $("#id_persediaan_alat").val();
        var url = "{{ url('persediaan_alat_dan_mesin/delete') }}";
        console.log(idPersediaan);

        $.ajax({
            data:{id:idPersediaan,_token: "{{ csrf_token() }}"},
            url:url,
            type:"POST",
            success : function(response){
                console.log(response);
                if(response.status == 200){
                    $('#knfm_delete').modal('hide');
                    $("#id_text").html('<b>Success, </b> Data telah dihapus');
                    $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                        $("#success-alert").alert('close');
                        window.location.reload();
                        //location.reload();
                    });
                }else{
                    $('#knfm_delete').modal('hide');
                    $("#id_text_error").html('<b>Error, </b> '+response.pesan);
                    $("#error-alert").fadeTo(2000, 500).slideUp(500, function(){
                        $("#error-alert").alert('close');
                        window.location.reload();
                        //location.reload();
                    });
                }
            }
        });

        return false;
    });

    //show modal Edit
    $("#tbl_persediaan_alat_dan_mesin").on('click','.show_form_edit',function(){
        var dataJson = JSON.parse($(this).attr('id'));
        console.log(dataJson);

        $("#edit_id_persediaan").val(dataJson.id);
        $("#edit_id_jenis_alat_dan_mesin").val(dataJson.id_jenis_alat_dan_mesin);
        $("#edit_merek").val(dataJson.merek);
        $("#edit_tahun_pembuatan").val(dataJson.tahun_pembuatan);
        $("#edit_tahun_pembelian").val(dataJson.tahun_pembelian);
        $("#edit_lokasi_mesin_atau_peralatan").val(dataJson.lokasi_mesin_atau_peralatan);
        $("#edit_kalibrasi_awal").val(dataJson.kalibrasi_awal);
        $("#edit_kalibrasi_akhir").val(dataJson.kalibrasi_akhir);
        $("#edit_keteragan").val(dataJson.keterangan);
        $("#edit_kondisi").val(dataJson.kondisi);
        $("#edit_tipe").val(dataJson.tipe);
        $("#edit_range_ukur").val(dataJson.range_ukur);
        //$("#edit_gambar").val(dataJson.gambar);

        //$("#edit_lihat_gambar").attr('src',window.location.origin+""+dataJson.gambar);
        $("#edit_lihat_gambar").attr('src',"{{url('')}}"+dataJson.gambar);

        $("#edit_id_jenis_alat_dan_mesin").select2().trigger('change');

        validationFormEdit();

        $("#edit_persediaan").modal('show');
    });

    //show modal edit
    // $(".show_form_edit").click(function(){
    //     var dataJson = JSON.parse($(this).attr('id'));
    //     console.log(dataJson);

    //     $("#edit_id_persediaan").val(dataJson.id);
    //     $("#edit_id_jenis_alat_dan_mesin").val(dataJson.id_jenis_alat_dan_mesin);
    //     $("#edit_merek").val(dataJson.merek);
    //     $("#edit_tahun_pembuatan").val(dataJson.tahun_pembuatan);
    //     $("#edit_tahun_pembelian").val(dataJson.tahun_pembelian);
    //     $("#edit_lokasi_mesin_atau_peralatan").val(dataJson.lokasi_mesin_atau_peralatan);
    //     $("#edit_kalibrasi_awal").val(dataJson.kalibrasi_awal);
    //     $("#edit_kalibrasi_akhir").val(dataJson.kalibrasi_akhir);
    //     $("#edit_keteragan").val(dataJson.keterangan);
    //     //$("#edit_gambar").val(dataJson.gambar);
    //     $("#edit_lihat_gambar").attr('src',dataJson.gambar);

    //     $("#edit_id_jenis_alat_dan_mesin").select2().trigger('change');

    //     $("#edit_persediaan").modal('show');
    // });

    $(".action_simpan_edit").click(function(){
        var formData = new FormData();

        //validasi form
        if(validationFormEdit() == false){
            return false;
        }

        //console.log($("#id_jenis_alat_dan_mesin").val());
        formData.append('id',$("#edit_id_persediaan").val());
        formData.append('id_jenis_alat_dan_mesin',$("#edit_id_jenis_alat_dan_mesin").val());
        formData.append('merek',$("#edit_merek").val());
        formData.append('tahun_pembuatan',$("#edit_tahun_pembuatan").val());
        formData.append('tahun_pembelian',$("#edit_tahun_pembelian").val());
        formData.append('lokasi_mesin_atau_peralatan',$("#edit_lokasi_mesin_atau_peralatan").val());
        formData.append('kalibrasi_awal',$("#edit_kalibrasi_awal").val());
        formData.append('kalibrasi_akhir',$("#edit_kalibrasi_akhir").val());
        formData.append('keterangan',$("#edit_keteragan").val());
        formData.append('kondisi',$("#edit_kondisi").val());
        formData.append('gambar', document.querySelector('#edit_gambar').files[0]);
        formData.append('_token', "{{ csrf_token() }}");
        formData.append('tipe',$("#edit_tipe").val());
        formData.append('range_ukur',$("#edit_range_ukur").val());

        var url = "{{ url('persediaan_alat_dan_mesin/edit') }}";

        $.ajax({
            data:formData,
            cache: false,
            contentType: false,
            processData: false,
            url:url,
            type:"POST",
            success : function(response){
                console.log(response);
                if(response.status == 200){
                    $('#edit_persediaan').modal('hide');
                    $("#id_text").html('<b>Success, </b> Data telah diubah');
                    $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                        $("#success-alert").alert('close');
                        window.location.reload();
                        //location.reload();
                    });
                }else{
                    $('#edit_persediaan').modal('hide');
                    $("#id_text_error").html('<b>Error, </b> '+response.pesan);
                    $("#error-alert").fadeTo(2000, 500).slideUp(500, function(){
                        $("#error-alert").alert('close');
                        window.location.reload();
                        //location.reload();
                    });
                }
            }
        });

        return false;
    });

    $("#tbl_persediaan_alat_dan_mesin").on("click",".show_info", function(){
        var data = $(this).attr('id');
        var dataJson = JSON.parse("<?php echo json_encode("+data+") ?>");
        console.log(dataJson);
        console.log("merek : "+dataJson.merek);
        //console.log(dataJson.merek);

        $("#info_id_jenis_alat_dan_mesin").val(dataJson.id_jenis_alat_dan_mesin);
        $("#info_id_jenis_alat_dan_mesin").select2().trigger("change");
        $("#info_merek").val(dataJson.merek);
        $("#info_tahun_pembuatan").val(dataJson.tahun_pembuatan);
        $("#info_tahun_pembelian").val(dataJson.tahun_pembelian);
        $("#info_tipe").val(dataJson.tipe);
        $("#info_range_ukur").val(dataJson.range_ukur);
        $("#info_lokasi_mesin_atau_peralatan").val(dataJson.lokasi_mesin_atau_peralatan);
        $("#info_kalibrasi_awal").val(dataJson.kalibrasi_awal);
        $("#info_kalibrasi_akhir").val(dataJson.kalibrasi_akhir);
        $("#info_kondisi").val(dataJson.kondisi);
        $("#info_keterangan").val(dataJson.keterangan);
        //$("#info_gambar").attr('src',dataJson.gambar);
        var gambar = ""+dataJson.gambar;

        //$("#info_lihat_gambar").attr('src',window.location.origin+""+gambar);
        $("#info_lihat_gambar").attr('src',"{{url('')}}"+gambar);

        $("#info_persediaan").modal("show");
    });
</script>

<script>
    function validationFormInput(){

        var stateVaidation = true;

        if($("#id_jenis_alat_dan_mesin").val() == 0){
            $("#error_id_jenis_alat_dan_mesin").show();
            stateVaidation = false;
        }else{
            $("#error_id_jenis_alat_dan_mesin").hide();
        }

        if($("#merek").val().length == 0){
            $("#error_merek").html("<b>Merek tidak boleh kosong</b>");
            $("#error_merek").show();
            stateVaidation = false;
        }else if($("#merek").val().length > 60){
            $("#error_merek").html("<b>Jumlah huruf terlalu panjang, max 60 karakter</b>");
            $("#error_merek").show();
            stateVaidation = false;
        }
        else{
            $("#error_merek").hide();
        }

        if($("#tahun_pembuatan").val().length == 0){
            $("#error_tahun_pembuatan").html("<b>Tahun pembuatan tidak boleh kosong</b>");
            $("#error_tahun_pembuatan").show();
            stateVaidation = false;
        }else if($("#tahun_pembuatan").val().length > 4){
            $("#error_tahun_pembuatan").html("<b>Jumlah huruf terlalu panjang, max 4 karakter</b>");
            $("#error_tahun_pembuatan").show();
            stateVaidation = false;
        }else if($("#tahun_pembuatan").val() < 1950){
            $("#error_tahun_pembuatan").html("<b>Minimal input tahun 1950</b>");
            $("#error_tahun_pembuatan").show();
            stateVaidation = false;
        }else if($("#tahun_pembuatan").val() > 2200){
            $("#error_tahun_pembuatan").html("<b>Maximal input tahun 2200</b>");
            $("#error_tahun_pembuatan").show();
            stateVaidation = false;
        }else{
            $("#error_tahun_pembuatan").hide();
        }

        if($("#tahun_pembelian").val().length == 0){
            $("#error_tahun_pembelian").html("<b>Tahun pembelian tidak boleh kosong</b>");
            $("#error_tahun_pembelian").show();
            stateVaidation = false;
        }else if($("#tahun_pembelian").val() < 1950){
            $("#error_tahun_pembelian").html("<b>Minimal input tahun 1950</b>");
            $("#error_tahun_pembelian").show();
            stateVaidation = false;
        }else if($("#tahun_pembelian").val() > 2200){
            $("#error_tahun_pembelian").html("<b>Maximal input tahun 2200</b>");
            $("#error_tahun_pembelian").show();
            stateVaidation = false;
        }else if($("#tahun_pembelian").val().length > 4){
            $("#error_tahun_pembelian").html("<b>Jumlah huruf terlalu panjang, max 4 karakter</b>");
            $("#error_tahun_pembelian").show();
            stateVaidation = false;
        }else{
            $("#error_tahun_pembelian").hide();
        }

        if($("#lokasi_mesin_atau_peralatan").val().length == 0){
            $("#error_lokasi_mesin_atau_peralatan").html("<b>Lokasi mesin atau peralatan tidak boleh kosong</b>");
            $("#error_lokasi_mesin_atau_peralatan").show();
            stateVaidation = false;
        }else if($("#lokasi_mesin_atau_peralatan").val().length > 40){
            $("#error_lokasi_mesin_atau_peralatan").html("<b>Jumlah huruf terlalu panjang, max 40 karakter</b>");
            $("#error_lokasi_mesin_atau_peralatan").show();
            stateVaidation = false;
        }else{
            $("#error_lokasi_mesin_atau_peralatan").hide();
        }

        if($("#kalibrasi_awal").val().length == 0){
            $("#error_kalibrasi_awal").show();
            stateVaidation = false;
        }else{
            $("#error_kalibrasi_awal").hide();
        }

        if($("#kalibrasi_akhir").val().length == 0){
            $("#error_kalibrasi_akhir").show();
            stateVaidation = false;
        }else{
            $("#error_kalibrasi_akhir").hide();
        }

        if($("#tipe").val().length == 0){
            $("#error_tipe").html("<b>Tipe tidak boleh kosong</b>");
            $("#error_tipe").show();
            stateVaidation = false;
        }else if($("#tipe").val().length > 40){
            $("#error_tipe").html("<b>Jumlah huruf terlalu panjang, max 40 karakter</b>");
            $("#error_tipe").show();
            stateVaidation = false;
        }else{
            $("#error_tipe").hide();
        }

        if($("#range_ukur").val().length == 0){
            $("#error_range_ukur").html("<b>Range ukur tidak boleh kosong</b>");
            $("#error_range_ukur").show();
            stateVaidation = false;
        }else if($("#range_ukur").val().length > 40){
            $("#error_range_ukur").html("<b>Jumlah huruf terlalu panjang, max 40 karakter</b>");
            $("#error_range_ukur").show();
            stateVaidation = false;
        }else{
            $("#error_range_ukur").hide();
        }

        if($("#keteragan").val().length == 0){
            $("#error_keteragan").html("<b>Keterangan tidak boleh kosong</b>");
            $("#error_keteragan").show();
            stateVaidation = false;
        }else{
            $("#error_keteragan").hide();
        }

        if($("#kondisi").val() == 0){
            $("#error_kondisi").show();
            stateVaidation = false;
        }else{
            $("#error_kondisi").hide();
        }

        if(document.querySelector('#gambar').files[0] == null){
            $("#error_gambar").show();
            stateVaidation = false;
        }else{
            $("#error_gambar").hide();
        }

        console.log("gambar : ");
        console.log(document.querySelector('#gambar').files[0]);

        return stateVaidation;
    }
</script>

<script>
    function validationFormEdit(){

        var stateVaidation = true;

        if($("#edit_id_jenis_alat_dan_mesin").val() == 0){
            $("#error_edit_id_jenis_alat_dan_mesin").show();
            stateVaidation = false;
        }else{
            $("#error_edit_id_jenis_alat_dan_mesin").hide();
        }

        if($("#edit_merek").val().length == 0){
            $("#error_edit_merek").html("<b>Merek tidak boleh kosong</b>");
            $("#error_edit_merek").show();
            stateVaidation = false;
        }else if($("#edit_merek").val().length > 60){
            $("#error_edit_merek").html("<b>Jumlah huruf terlalu panjang, max 60 karakter</b>");
            $("#error_edit_merek").show();
            stateVaidation = false;
        }else{
            $("#error_edit_merek").hide();
        }

        if($("#edit_tahun_pembuatan").val().length == 0){
            $("#error_edit_tahun_pembuatan").html("<b>Tahun pembuatan tidak boleh kosong</b>");
            $("#error_edit_tahun_pembuatan").show();
            stateVaidation = false;
        }else if($("#edit_tahun_pembuatan").val() < 1950){
            $("#error_edit_tahun_pembuatan").html("<b>Minimal input tahun 1950</b>");
            $("#error_edit_tahun_pembuatan").show();
            stateVaidation = false;
        }else if($("#edit_tahun_pembuatan").val() > 2200){
            $("#error_edit_tahun_pembuatan").html("<b>Maximal input tahun 2200</b>");
            $("#error_edit_tahun_pembuatan").show();
            stateVaidation = false;
        }else if($("#edit_tahun_pembuatan").val().length > 4){
            $("#error_edit_tahun_pembuatan").html("<b>Jumlah huruf terlalu panjang, max 4 karakter</b>");
            $("#error_edit_tahun_pembuatan").show();
            stateVaidation = false;
        }else{
            $("#error_edit_tahun_pembuatan").hide();
        }

        if($("#edit_tahun_pembelian").val().length == 0){
            $("#error_edit_tahun_pembelian").html("<b>Tahun pembelian tidak boleh kosong</b>");
            $("#error_edit_tahun_pembelian").show();
            stateVaidation = false;
        }else if($("#edit_tahun_pembelian").val() < 1950){
            $("#error_edit_tahun_pembelian").html("<b>Minimal input tahun 1950</b>");
            $("#error_edit_tahun_pembelian").show();
            stateVaidation = false;
        }else if($("#edit_tahun_pembelian").val() > 2200){
            $("#error_edit_tahun_pembelian").html("<b>Maximal input tahun 2200</b>");
            $("#error_edit_tahun_pembelian").show();
            stateVaidation = false;
        }else if($("#edit_tahun_pembelian").val().length > 4){
            $("#error_edit_tahun_pembelian").html("<b>Jumlah huruf terlalu panjang, max 4 karakter</b>");
            $("#error_edit_tahun_pembelian").show();
            stateVaidation = false;
        }else{
            $("#error_edit_tahun_pembelian").hide();
        }

        if($("#edit_lokasi_mesin_atau_peralatan").val().length == 0){
            $("#error_edit_lokasi_mesin_atau_peralatan").html("<b>Lokasi mesin atau peralatan tidak boleh kosong</b>");
            $("#error_edit_lokasi_mesin_atau_peralatan").show();
            stateVaidation = false;
        }else if($("#edit_lokasi_mesin_atau_peralatan").val().length > 40){
            $("#error_edit_lokasi_mesin_atau_peralatan").html("<b>Jumlah huruf terlalu panjang, max 40 karakter</b>");
            $("#error_edit_lokasi_mesin_atau_peralatan").show();
            stateVaidation = false;
        }else{
            $("#error_edit_lokasi_mesin_atau_peralatan").hide();
        }

        if($("#edit_kalibrasi_awal").val().length == 0){
            $("#error_edit_kalibrasi_awal").show();
            stateVaidation = false;
        }else{
            $("#error_edit_kalibrasi_awal").hide();
        }

        if($("#edit_kalibrasi_akhir").val().length == 0){
            $("#error_edit_kalibrasi_akhir").show();
            stateVaidation = false;
        }else{
            $("#error_edit_kalibrasi_akhir").hide();
        }

        if($("#edit_tipe").val().length == 0){
            $("#error_edit_tipe").html("<b>Tipe tidak boleh kosong</b>");
            $("#error_edit_tipe").show();
            stateVaidation = false;
        }else if($("#edit_tipe").val().length > 40){
            $("#error_edit_tipe").html("<b>Jumlah huruf terlalu panjang, max 40 karakter</b>");
            $("#error_edit_tipe").show();
            stateVaidation = false;
        }else{
            $("#error_edit_tipe").hide();
        }

        if($("#edit_range_ukur").val().length == 0){
            $("#error_edit_range_ukur").html("<b>Range ukur tidak boleh kosong</b>");
            $("#error_edit_range_ukur").show();
            stateVaidation = false;
        }else if($("#edit_range_ukur").val().length > 40){
            $("#error_edit_range_ukur").html("<b>Jumlah huruf terlalu panjang, max 40 karakter</b>");
            $("#error_edit_range_ukur").show();
            stateVaidation = false;
        }else{
            $("#error_edit_range_ukur").hide();
        }

        if($("#edit_keteragan").val().length == 0){
            $("#error_edit_keteragan").show();
            stateVaidation = false;
        }else{
            $("#error_edit_keteragan").hide();
        }

        if($("#edit_kondisi").val() == 0){
            $("#error_edit_kondisi").show();
            stateVaidation = false;
        }else{
            $("#error_edit_kondisi").hide();
        }

        if(document.querySelector('#edit_gambar').files[0] == null && $("#edit_lihat_gambar").attr ==""){
            $("#error_edit_gambar").show();
            stateVaidation = false;
        }else{
            $("#error_edit_gambar").hide();
        }

        // console.log("gambar : ");
        // console.log(document.querySelector('#gambar').files[0]);

        return stateVaidation;
    }
</script>

@endsection
