@extends('layouts/app')
@section('title','Laporan Transaksi Bahan Kimia')
@section('judul_utama','Laporan Transaksi Bahan Kimia')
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
<!-- Theme style -->
<link rel="stylesheet" href="{{url('lte/dist/css/adminlte.min.css')}}">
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
            {{-- <button class="btn btn-success show_form_tambah">
                <i class="fa fa-plus"></i> Tambah
            </button> --}}
            <h4>Rekap Peralatan</h4>
        </div>

        <div class="card-body">
            <div class="card">
                <div class="card-header">
                    <form action="{{ url('unduh_laporan_persediaan_peralatan_v2') }}" method="POST">
                        {{ csrf_field() }}
                        <button class="btn btn-xs btn-success float-right text-light" type="submit">
                            <i class="fa fa-download"></i>
                            Unduh Laporan
                        </button>
                    </form>
                </div>
                <div class="card-body">
                    <table class="table" id="tabel_peralatan">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Gambar</th>
                                <th>Nama</th>
                                {{-- <th>Tipe</th>
                                <th>Range Ukur</th>
                                <th>Fungsi</th> --}}
                                <th>Merek</th>
                                <th>Nomer Order</th>
                                <th>Nama Pengaju</th>
                                <th>Status</th>
                                <th>Tanggal Pemakaian</th>
                                <th>Tanggal Pengembalian</th>
                                {{-- <th>Tahun Pembuatan</th>
                                <th>Tahun Pembelian</th>
                                <th>Lokasi Mesin atau Peralatan</th>
                                <th>Kalirasi Awal</th>
                                <th>Kalirasi Akhir</th>
                                <th>Kondisi</th>
                                <th>Status</th> --}}
                                <th>Detail</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $x=1; ?>
                            @foreach ($peratalan as $alat)

                                @if($alat->daftar_tanggal_transaksi != null)
                                    @foreach ($alat->daftar_tanggal_transaksi as $tanggal)
                                        <tr>
                                            <th>{{$x}}</th>
                                            <td>
                                                <img src="{{$alat->persediaan->gambar}}" style="width: 45px; height: 45px;"/>
                                            </td>
                                            <td>{{$alat->persediaan->nama}}</td>
                                            {{-- <td>{{$alat->persediaan->tipe}}</td>
                                            <td>{{$alat->persediaan->range_ukur}}</td>
                                            <td>{{$alat->persediaan->fungsi}}</td> --}}
                                            <td>{{$alat->persediaan->merek}}</td>
                                            <td>{{$tanggal->no_order}}</td>
                                            <td>{{$tanggal->nama}}</td>
                                            <td>Terpakai</td>
                                            <td>{{$tanggal->tanggal_pemakaian}}</td>
                                            <td>{{$tanggal->tanggal_pengembalian}}</td>
                                            {{-- <td>{{$alat->tahun_pembuatan}}</td>
                                            <td>{{$alat->tahun_pembelian}}</td>
                                            <td>{{$alat->lokasi_mesin_atau_peralatan}}</td>
                                            <td>{{$alat->kalibrasi_awal}}</td>
                                            <td>{{$alat->kalibrasi_akhir}}</td>
                                            <td>{{$alat->kondisi}}</td>
                                            <td>{{$alat->status}}</td> --}}

                                            <td>
                                                <a class="btn btn-xs btn-info text-light show_detail" id='<?php echo json_encode($alat->persediaan); ?>'>
                                                    <i class="fa fa-info"></i> Detail
                                                </a>
                                            </td>
                                        </tr>

                                        <?php $x++; ?>
                                    @endforeach
                                @else
                                    <tr>
                                        <th>{{$x}}</th>
                                        <td>
                                            <img src="{{url('')}}{{$alat->persediaan->gambar}}" style="width: 45px; height: 45px;"/>
                                        </td>
                                        <td>{{$alat->persediaan->nama}}</td>
                                        {{-- <td>{{$alat->persediaan->tipe}}</td>
                                        <td>{{$alat->persediaan->range_ukur}}</td>
                                        <td>{{$alat->persediaan->fungsi}}</td> --}}
                                        <td>{{$alat->persediaan->merek}}</td>

                                        <td></td>
                                        <td></td>
                                        <td>Tersedia</td>
                                        <td></td>
                                        <td></td>
                                        {{-- <td>{{$alat->tahun_pembuatan}}</td>
                                        <td>{{$alat->tahun_pembelian}}</td>
                                        <td>{{$alat->lokasi_mesin_atau_peralatan}}</td>
                                        <td>{{$alat->kalibrasi_awal}}</td>
                                        <td>{{$alat->kalibrasi_akhir}}</td>
                                        <td>{{$alat->kondisi}}</td>
                                        <td>{{$alat->status}}</td> --}}

                                        <td>
                                            <a class="btn btn-xs btn-info text-light show_detail" id='<?php echo json_encode($alat->persediaan); ?>'>
                                                <i class="fa fa-info"></i> Detail
                                            </a>
                                        </td>
                                    </tr>
                                    <?php $x++; ?>
                                @endif

                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal info Persediaan-->
    <div class="modal fade" id="info_persediaan" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Detail Alat dan Mesin</h5>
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
                        </label>
                        <select name="id_jenis_alat_dan_mesin" type="text" class="form-control select2" style="width: 100%;" id="info_id_jenis_alat_dan_mesin" disabled>
                            <?php $i=0; ?>
                            @foreach ($listJenisAlatDanMesin as $item)
                                @if ($i == 0)
                                    <option value="0" selected>Pilih jenis alat dan mesin</option>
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
                    <div class="form-group" style="display: none;">
                        <label for="info_status">Status</label>
                        <input name="keterangan" type="text" class="form-control" id="info_status" readonly>
                    </div>
            </div>
            {{-- <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <a href="#"><button class="btn btn-primary simpan">Simpan</button></a>
                </form>
            </div> --}}
        </div>
        </div>
    </div>

{{-- script tambahan --}}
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
    $("#tabel_peralatan").DataTable({
        "scrollX" : true
    });

    $(".select2").select2();

    $("#tabel_peralatan").on("click",".show_detail",function(){
        $("#info_persediaan").modal('show');
        var data = JSON.parse($(this).attr('id'));
        console.log(data);

        $("#info_lihat_gambar").attr('src',"{{url('')}}"+data.gambar);
        $("#info_id_jenis_alat_dan_mesin").val(data.id_jenis_alat_dan_mesin);
        $("#info_id_jenis_alat_dan_mesin").select2().trigger('change');
        $("#info_merek").val(data.merek);
        $("#info_tahun_pembuatan").val(data.tahun_pembelian);
        $("#info_tahun_pembelian").val(data.tahun_pembuatan);
        $("#info_lokasi_mesin_atau_peralatan").val(data.lokasi_mesin_atau_peralatan);
        $("#info_kalibrasi_awal").val(data.kalibrasi_awal);
        $("#info_kalibrasi_akhir").val(data.kalibrasi_akhir);
        $("#info_keterangan").val(data.keterangan);
        $("#info_kondisi").val(data.kondisi);
        $("#info_status").val(data.status);

    });
</script>

@endsection
