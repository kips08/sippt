@extends('layouts/app')
@section('title','Transaksi Alat dan Mesin')
@section('judul_utama','Transaksi Alat dan Mesin')
@section('judul_sub','List')

@section('isi')

<!-- {{-- css tambahan --}} -->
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
            <h4>Transaksi Alat atau Mesin</h4>
            {{-- <button class="btn btn-success show_form_tambah">
                <i class="fa fa-plus"></i> Tambah
            </button> --}}
        </div>
        <div class="card-body">
            <div class="card-header">
            </div>
            <div class="card" style="display: none;">
                <div class="card-header">
                    <h4>Persediaan Alat atau Mesin</h4>
                </div>
                <div class="card-body">
                    <table id="tabel_persediaan_alat_dan_mesin_dulu" class="table">
                        <thead>
                            <th>No</th>
                            <th>Nama Alat atau Mesin</th>
                            <th>Merek</th>
                            <th>Fungsi</th>
                            <th>Status</th>
                        </thead>
                        <tbody>
                            <?php $x=1; ?>
                            @foreach ($persediaanAlatDanMesin as $item)
                                <tr>
                                    <td> {{$x}}</td>
                                    <td> {{$item->nama}}</td>
                                    <td> {{$item->merek}}</td>
                                    <td> {{$item->fungsi}}</td>
                                    <td> {{$item->status}}</td>
                                </tr>
                                <?php $x++; ?>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h4>Persediaan Alat atau Mesin</h4>
                </div>
                <div class="card-body">
                    <table id="tabel_persediaan_alat_dan_mesin" class="table">
                        <thead>
                            <th>No</th>
                            <th>Nama Alat atau Mesin</th>
                            <th>Tersedia</th>
                            <th>Terpakai</th>
                            <th>Terkalibrasi</th>
                            <th>Kondisi_baik</th>
                            <th>Kondisi_rusak</th>
                            <th>Total alat</th>
                            <th>Detail</th>
                        </thead>
                        <tbody>
                            <?php $x=1; ?>
                            @foreach ($monitoring_jumlah_persediaan as $item)
                                <tr>
                                    <td> {{$x}}</td>
                                    <td> {{$item->nama}}</td>
                                    <td> {{$item->tersedia}}</td>
                                    <td> {{$item->terpakai}}</td>
                                    <td> {{$item->kedaluarsa}}</td>
                                    <td> {{$item->kondisi_baik}}</td>
                                    <td> {{$item->kondisi_rusak}}</td>
                                    <td> {{$item->total}}</td>
                                    <td>
                                        <a id='<?php echo json_encode((array)$item); ?>' class="btn btn-primary btn-xs text-light show_detail_monitoring">
                                            <i class="fa fa-info-circle"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                                <?php $x++; ?>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h4>Periksa Ketersediaan Alat</h4>
                </div>
                <div class="card-body">

                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Tanggal Awal</label>
                                <input name="tanggal_awal" type="date" id="input_tanggal_awal" class="form-control event_ubah_tanggal_cek_persediaan" value="<?php echo date('Y-m-d') ?>" />
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Tanggal Akhir</label>
                                <input name="tanggal_awal" type="date" id="input_tanggal_akhir" class="form-control event_ubah_tanggal_cek_persediaan" value="<?php echo date('Y-m-d') ?>"/>
                            </div>
                        </div>
                    </div>
                    <br/>
                    {{-- <h5>Daftar Alat Tersedia</h5> --}}
                    <table class="table" id="table_cek_keterdiaan_alat">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Gambar</th>
                                <th>Nama Alat</th>
                                <th>Merek Alat</th>
                                <th>Tipe</th>
                                <th>Range Ukur</th>
                                {{-- <th>Status</th> --}}
                                <th>Kondisi</th>
                                {{-- <th>Tanggal Pinjam</th>
                                <th>Tanggal Pengembalian</th> --}}
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>

                    <!-- <button id="btn_cek_ketersediaan_alat" class="btn btn-xs btn-primary" >
                        Cek
                    </button> -->

                </div>
            </div>

            <div class="card" style="margin-top: 30px;">

                <div class="card-header">
                    {{-- <b>Pemakaian</b> --}}
                    <h4>Form Transaksi</h4>
                </div>

                <div class="card-body">
                    <div class="form-group">
                        <label for="tanggal">Tanggal</label>
                        <div class="input-group">
                            <input name="tanggal" type="date" id="tanggal" class="form-control perubahan_tanggal_dan_tanggal_pengembalian" value="<?php echo date('Y-m-d') ?>" />
                            {{-- <div class="input-group-append" data-target="#format_tanggal" data-toggle="datetimepicker">
                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                            </div> --}}
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="jenis_transaksi">Jenis Transaksi</label>
                        <select name="jenis_transaksi" id="jenis_transaksi" class="form-control select2">
                            <option value="0">Pilih jenis Transaksi</option>
                            <option value="pemakaian">Pemakaian</option>
                            <option value="pengembalian">Pengembalian</option>
                        </select>
                    </div>

                    <div class="form-group inputan_peminjam_alat">
                        <label for="id_pengajuan">Nomor Order</label>
                        <select name="id_pengajuan" id="id_pengajuan" class="form-control select2">
                            <?php $i=1; ?>

                            @if(count($daftarUjiKalibrasi) != 0)
                                @foreach ($daftarUjiKalibrasi as $ujiKalibrasi)
                                    <option value="{{$ujiKalibrasi->id_pengajuan}}">{{$ujiKalibrasi->no_berita_acara}} - {{$ujiKalibrasi->nama_kontak_pengusul}}</option>
                                    {{-- @if($i == 1)
                                        <option value="{{$ujiKalibrasi->id_pengajuan}}" selected>{{$ujiKalibrasi->no_berita_acara}} - {{$ujiKalibrasi->nama_kontak_pengusul}}</option>
                                    @else
                                        <option value="{{$ujiKalibrasi->id_pengajuan}}">{{$ujiKalibrasi->no_berita_acara}} - {{$ujiKalibrasi->nama_kontak_pengusul}}</option>
                                    @endif --}}

                                    <?php $i++; ?>
                                @endforeach
                            @else
                                <option value="0">Tidak ada nomer order, Nomer order telah digunakan</option>
                            @endif
                        </select>
                    </div>

                    <div class="form-group inputan_peminjam_alat">
                        <label for="id_peminjaman">Peminjam Alat</label>
                        <select name="id_peminjaman" id="id_peminjaman" class="form-control select2">
                            <?php $i=1; ?>
                            @foreach ($userInSatker as $user)
                                @if($i == 1)
                                    <option value="0">Pilih Peminjam Alat</option>
                                    <option value="{{$user->id}}">{{$user->name}} - {{$user->nama_level}}</option>
                                @else
                                    <option value="{{$user->id}}">{{$user->name}} - {{$user->nama_level}}</option>
                                @endif

                                <?php $i++; ?>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group inputan_peminjam_alat">
                        <label for="tanggal">Tanggal Pengembalian</label>
                        <div class="input-group">
                            <input value="<?php echo date('Y-m-d') ?>" name="tanggal_pengembalian" type="date" id="tanggal_pengembalian" class="form-control perubahan_tanggal_dan_tanggal_pengembalian"/>
                            {{-- <div class="input-group-append" data-target="#format_tanggal_pengembalian" data-toggle="datetimepicker">
                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                            </div> --}}
                        </div>
                    </div>

                    <button style="display: none;" id="otomatis_cek_alat_untuk_dipinjam" class="btn btn-primary btn-xs" onclick="otomatisCekKetersediaan()">
                        cek ketersediaan
                    </button>

                    <div class="form-group inputan_peminjam_alat">
                        <label for="lokasi_peminjaman">Lokasi Peminjaman</label>
                        <input name="lokasi_peminjaman" type="text" class="form-control" id="lokasi_peminjaman"/>
                    </div>

                    {{-- form pemakaian alat --}}
                    <div class="card inputan_peminjam_alat" id="form_pemakaian">
                        <div class="card-header">
                            <b>Pemakaian</b>
                        </div>
                        <div class="card-body">
                            <label>Pilih Alat atau Mesin</label>
                            <br/>
                            <table class="table" id="tabel_pemilihan_pemakaian_alat" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Pilih</th>
                                        <th>Gambar</th>
                                        <th>id alat atau mesin</th>
                                        <th>Nama</th>
                                        <th>Merek</th>
                                        <th>Tipe</th>
                                        <th>Range Ukur</th>
                                        <th>id</th>
                                        <th>state</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $y=1; ?>
                                    {{-- @foreach ($persediaanAlatDanMesin as $alat)
                                        @if($alat->kondisi == "baik")
                                            @if($alat->status == "tersedia")
                                                <tr>
                                                    <th>{{$y}}</th>
                                                    <td>
                                                        <div class="custom-control custom-checkbox"> --}}
                                                            {{-- custom-control-input --}}
                                                            {{-- <input class="custom-control-input on_selected_pemakaian_alat" type="checkbox" id="selected_alat_{{$alat->id}}" value="{{$alat->id}}">
                                                            <label for="selected_alat_{{$alat->id}}" class="custom-control-label"></label>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <img src="{{$alat->gambar}}" style="width: 45px; height: 45px;"/>
                                                    </td>
                                                    <td>{{$alat->id}}</td>
                                                    <td>{{$alat->nama}}</td>
                                                    <td>{{$alat->merek}}</td>
                                                    <td style="display: none;">{{$alat->id}}</td>
                                                    <td style="display: none;" id="val_id_{{$alat->id}}">0</td>
                                                </tr> --}}
                                                <?php $y++; ?>
                                            {{-- @endif
                                        @else

                                        @endif
                                    @endforeach --}}
                                </tbody>
                            </table>
                            {{-- <a class="btn btn-success float-right text-light pakai">
                                <i class="fa fa-plus"></i>Pakai
                            </a> --}}
                        </div>
                    </div>

                    <div class="card inputan_peminjam_alat" id="tabel_pemakaian">
                        <div class="card-header">
                            <b>Daftar Pemakaian</b>
                        </div>
                        <div class="card-body">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        {{-- <th>id alat dan mesin</th> --}}
                                        <th>Gambar</th>
                                        <th>Nama</th>
                                        <th>Merek</th>
                                        <th>Tipe</th>
                                        <th>Range Ukur</th>
                                        {{-- <th></th> --}}
                                    </tr>
                                </thead>
                                <tbody id="tbody_pemakaian">

                                </tbody>
                            </table>
                        </div>
                    </div>
                    {{-- end form pemakaian alat --}}

                    <div class="form-group inputan_pengembalian_alat">
                        <label for="id_pengajuan_untuk_pengembalian">Nomor Order</label>
                        <select name="id_pengajuan" id="id_pengajuan_untuk_pengembalian" class="form-control select2">
                            <?php $i=1; ?>
                            @foreach ($daftarHeadTransaksi as $headTransaksi)
                                @if($i == 1)
                                    <option value="0">Pilih Nomor Order</option>
                                    <option value="{{$headTransaksi['uji_kalibrasi']->id_pengajuan}}">{{$headTransaksi['uji_kalibrasi']->no_berita_acara}} - {{$headTransaksi['uji_kalibrasi']->nama_kontak_pengusul}}</option>
                                @else
                                    <option value="{{$headTransaksi['uji_kalibrasi']->id_pengajuan}}">{{$headTransaksi['uji_kalibrasi']->no_berita_acara}} - {{$headTransaksi['uji_kalibrasi']->nama_kontak_pengusul}}</option>
                                @endif

                                <?php $i++; ?>
                            @endforeach
                        </select>
                    </div>

                    <div class="card inputan_pengembalian_alat">
                        <div class="card-header">
                            <b>Daftar Pegembalian</b>
                        </div>
                        <div class="card-body">
                            <table class="table">
                                <thead>
                                    <th>No</th>
                                    {{-- <th>Id persediaan alat</th> --}}
                                    <th>gambar</th>
                                    <th>Nama</th>
                                    <th>Merek</th>
                                    <th>Tipe</th>
                                    <th>Range Ukur</th>
                                    {{-- <th></th> --}}
                                </thead>
                                <tbody id="tbody_pegembalian">

                                </tbody>
                            </table>
                        </div>
                    </div>
                    {{-- end form pengembalian alat --}}

                    <a class="btn btn-success text-light float-right submit">Submit</a>
                </div>

            </div>
        </div>
    </div>

    <!-- modal detail monitoring -->
    <div class="modal fade" id="modal_detail_monitoring" aria-labelledby="exampleModalLongTitle">
        <div class="modal-dialog modal-xl">
          <div class="modal-content" >
            <div class="modal-header">
              <h4 class="modal-title">Detail <span id="detail_nama_jenis"></span></h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body" style="height: 100%;">
              <div class="row">
                <div class="col-sm-12">
                    <h4>Daftar Alat atau Mesin</h4>
                    <br>
                    <table class="table" id="table_detail_alat" >
                        <thead>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Merek</th>
                            {{-- <th>Status</th> --}}
                            <th>Kondisi</th>
                            <th>Tanggal Pemakaian Alat</th>
                            {{-- <th>Tanggal Peminjaman</th>
                            <th>Tanggal Pengembalian</th> --}}
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
                <div class="col-sm-0" style="display: none;">
                    <h4>Waktu Peminjaman</h4>
                    <div id="calendar"></div>
                </div>
              </div>
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default float-right" data-dismiss="modal">Close</button>
              {{-- <button type="button" class="btn btn-primary">Save changes</button> --}}
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>

    <!-- modal loading -->
    <div class="modal fade" id="modal_loading">
        <div class="modal-dialog modal-sm">
          <div class="modal-content">
            <div class="overlay d-flex justify-content-center align-items-center">
                <i class="fas fa-2x fa-sync fa-spin"></i>
            </div>
            <div class="modal-header">
              {{-- <h4 class="modal-title"></h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button> --}}
            </div>
            <div class="modal-body">
              <p><h1></h1></p>
            </div>
            <div class="modal-footer justify-content-between">

            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>

    <!-- modal error-->
    <div class="modal fade" tabindex="-1" id="modal_error">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title text-danger"><b>Error</b></h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <p id="pesan_error">pesan error</p>
              <button type="button" class="btn btn-danger" data-dismiss="modal" style="margin-top: 20px;">Ok</button>
            </div>
            {{-- <div class="modal-footer">
              <button type="button" class="btn btn-danger" data-dismiss="modal">Tidak</button>
              <button type="button" class="btn btn-success action_delete">Ya</button>
            </div> --}}
          </div>
        </div>
    </div>

    <!-- modal berhasil-->
    <div class="modal fade" tabindex="-1" id="modal_berhasil">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title text-success"><b>Berhasil</b></h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <p id="pesan_berhasil">pesan berhasil</p>
              <button type="button" class="btn btn-success" data-dismiss="modal" style="margin-top: 20px;">Ok</button>
            </div>
            {{-- <div class="modal-footer">
              <button type="button" class="btn btn-danger" data-dismiss="modal">Tidak</button>
              <button type="button" class="btn btn-success action_delete">Ya</button>
            </div> --}}
          </div>
        </div>
    </div>

<!-- {{-- script tambahan --}} -->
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
<!-- tet -->
    <script>

        //daftar pemakaian atau pengembalian
        var listData = [];

        var jsonPersediaanAlatDanMesin = JSON.parse('<?php echo $persediaanAlatDanMesin; ?>');
        // console.log("persediaan : ");
        // console.log(jsonPersediaanAlatDanMesin);

        var daftarTransaksi = JSON.parse('<?php echo json_encode($daftarTransaksi); ?>');
        // console.log("daftar Transaksi : ");
        // console.log(daftarTransaksi);
        //console.log(daftarTransaksi[0]['alat'].nama);

        var daftarHeadTransaksi = JSON.parse('<?php echo json_encode($daftarHeadTransaksi); ?>');
        // console.log("daftar head Transaksi : ");
        // console.log(daftarHeadTransaksi);

        var monitoring_jumlah_persediaan = '<?php echo json_encode($monitoring_jumlah_persediaan); ?>';
        // console.log("monitoring_jumlah_persediaan : ");
        // console.log(monitoring_jumlah_persediaan);

        var tanggalAwal = JSON.parse('<?php echo json_encode($tanggal_awal); ?>');
        var tanggalAkhir = JSON.parse('<?php echo json_encode($tanggal_akhir); ?>');
        // console.log("jadwal : ");
        // console.log(tanggalAwal);
        // console.log(tanggalAkhir);

        //hide form
        $(".inputan_peminjam_alat").hide();
        $(".inputan_pengembalian_alat").hide();

        //init data table
        $("#tabel_persediaan_alat_dan_mesin").dataTable({
            "lengthMenu" : [5,10],
            "pageLength" : 5,
        });

        // $("#table_cek_keterdiaan_alat").DataTable({
        //     "lengthMenu" : [5,10],
        //     "pageLength" : 5
        // });

        // var tablePemilihanPemakaianAlat = $("#tabel_pemilihan_pemakaian_alat").DataTable({
        //     "lengthMenu" : [5,10],
        //     "pageLength" : 5,

        //     //hide colom
        //     // "columnDefs": [
        //     //     {
        //     //         "targets": [6],
        //     //         "visible": false,
        //     //         "searchable": false
        //     //     },
        //     //     {
        //     //         "targets": [7],
        //     //         "visible": false,
        //     //         "searchable": false
        //     //     }
        //     // ]
        // });
        // Hide two columns
        // tablePemilihanPemakaianAlat.columns( [3,8,9] ).visible( false );

        $("#tabel_pemilihan_pengembalian_alat").DataTable({
            "lengthMenu" : [5,10],
            "pageLength" : 5,
        });

        //set format tanggal
        $("#format_tanggal").datetimepicker({
            format : "YYYY-MM-DD"
            // format : "YYYY-MM-DD HH:mm:ss"
        });

        //set taenggl hari ini
        // var date = new Date();
        // var bulan = date.getMonth() + 1;
        // $("#tanggal").val(date.getFullYear()+"-"+bulan+"-"+date.getDate());
        // console.log(date.getFullYear()+"-"+bulan+"-"+date.getDate());
        //document.getElementById("tanggal").value = date.getFullYear()+"-"+bulan+"-"+date.getDate();


        $("#format_tanggal_pengembalian").datetimepicker({
            format : "YYYY-MM-DD"
        });

        //set select 2
        $(".select2").select2();

        //set select id pengajuan
        var daftarPengajuan = JSON.parse('<?php echo json_encode($daftarUjiKalibrasi); ?>');
        for(var x=0; x < daftarPengajuan.length ; x++ ){
            // console.log(daftarPengajuan[x].id_pengajuan);
            $("#id_pengajuan").val(daftarPengajuan[x].id_pengajuan);
            $("#id_pengajuan").select2().trigger("change");
        }

        //onchange jenis transaksi
        $("#jenis_transaksi").on("change",function(){
            console.log($(this).val());
            if($(this).val() == "pemakaian"){
                listData = [];
                $(".inputan_peminjam_alat").show();
                $(".inputan_pengembalian_alat").hide();

                $("#id_pengajuan_untuk_pengembalian").val("0");
                $("#id_pengajuan_untuk_pengembalian").select2().trigger('change');

                // $("#id_pengajuan").val("0");
                // $("#id_pengajuan").select2().trigger('change');

            }else if($(this).val() == "pengembalian"){
                listData = [];
                $(".inputan_peminjam_alat").hide();
                $(".inputan_pengembalian_alat").show();
                $("#id_peminjaman").val("0");
                $("#id_peminjaman").select2().trigger("change");

                $("#id_pengajuan_untuk_pengembalian").val("0");
                $("#id_pengajuan_untuk_pengembalian").select2().trigger('change');

                // $("#id_pengajuan").val("0");
                // $("#id_pengajuan").select2().trigger('change');

                $("#tanggal_pengembalian").val(null);
            }
        });

        //set form  jenis peminjaman
        $("#jenis_transaksi").val("pemakaian");
        $("#jenis_transaksi").select2().trigger("change");
        $("#jenis_transaksi").attr('disabled',true);

        //pakai alat dan mesin
        $(".pakai").click(function(){
            var idPersediaanAlat = $("#id_persediaan_alat").val();

            //jika tidak memilih alat
            if(idPersediaanAlat == "0"){
                $("#pesan_error").text("Alat atau mesin harus dipilih")
                $("#modal_error").modal("show");

                //jika memilih alat
            }else{
                console.log(idPersediaanAlat);
                for(var x=0 ; x<jsonPersediaanAlatDanMesin.length ; x++){
                    if(idPersediaanAlat == jsonPersediaanAlatDanMesin[x].id){

                        var statePemakaian = true;
                        //cek pemakaian alat
                        for(var y =0 ; y < listData.length ;y++){
                            //jika alat terpakan state true
                            if(idPersediaanAlat == listData[y]['id_persediaan_alat_dan_mesin']){
                                statePemakaian = false;
                                break;
                            }
                        }

                        if(statePemakaian == true){
                            var data = {
                                id_persediaan_alat_dan_mesin : jsonPersediaanAlatDanMesin[x].id,
                                nama : jsonPersediaanAlatDanMesin[x].nama,
                                merek : jsonPersediaanAlatDanMesin[x].merek,
                            };
                            //tambah data
                            listData[listData.length] = data;
                            break;
                        }else{
                            $("#pesan_error").text("Alat atau mesin telah digunakan");
                            $("#modal_error").modal("show");
                            break;
                        }
                    }
                }

                showDaftarPeminjaman();
            }

        });

        //tambah pengembalian
        $(".kembalikan").click(function(){
            var idAlatDanMesin = $("#id_persediaan_alat_pengembalian").val();

            //jika tidak memilih alat
            if(idAlatDanMesin == "0"){
                $("#pesan_error").text("Alat atau mesin yang dipinjam harus dipilih");
                $("#modal_error").modal("show");

            //jika memilih alat
            }else{
                console.log("tambah kembalikan");
                for(var x=0; x<jsonPersediaanAlatDanMesin.length ; x++ ){
                    console.log("loop : - "+x);
                    if(idAlatDanMesin == jsonPersediaanAlatDanMesin[x].id){
                        if(jsonPersediaanAlatDanMesin[x].status == "terpakai"){
                            var statePilihBarang = false;
                            for(var y =0; y<listData.length ; y++){
                                console.log("cari id di listdata loop : "+y);
                                if(listData[y]['id_persediaan_alat_dan_mesin'] == idAlatDanMesin){
                                    statePilihBarang = true;
                                    break;
                                }else{
                                    statePilihBarang = false;
                                }
                            }

                            if(statePilihBarang == true){
                                $("#pesan_error").text("Alat atau mesin telah dipilih");
                                $("#modal_error").modal("show");
                            }else{
                                console.log("tambah kembalikan");
                                var data = {
                                    id_persediaan_alat_dan_mesin : jsonPersediaanAlatDanMesin[x].id,
                                    nama : jsonPersediaanAlatDanMesin[x].nama,
                                    merek : jsonPersediaanAlatDanMesin[x].merek,
                                };
                                listData[listData.length] = data;
                                break;
                            }

                            break;
                        }
                    }
                }

                showDaftarPengembalian();
            }
        });

        //ketika alat di pilih dan di cheked ketika pemakaian
        $("#tabel_pemilihan_pemakaian_alat").on("click",".on_selected_pemakaian_alat",function(){
            // console.log("ter pilih..");
            // console.log($(this).val());

            //reinitial array
            listData = [];
            // var data = $("#table_detail_alat").DataTable().row(this).data();
            var data = $("#tabel_pemilihan_pemakaian_alat").DataTable().rows().data();
            // console.log(data);
            // console.log(data[0]);
            //jika di cekked

            var id = $(this).val();
            if(document.getElementById("selected_alat_"+$(this).val()).checked == true){
                $("#val_id_"+id).html(id);
                console.log("terklik");
                for(var x=0; x < data.length ; x++ ){
                    if(id == data[x][8]){
                        $("#tabel_pemilihan_pemakaian_alat").DataTable().cell({ row: x, column: 9 }).data(id);
                    }
                }
            }else{
                console.log("tidak terklik");
                for(var x=0; x < data.length ; x++ ){
                    if(id == data[x][8]){
                        $("#tabel_pemilihan_pemakaian_alat").DataTable().cell({ row: x, column: 9 }).data(0);
                    }
                }
            }


            // setTimeout(() => {
            //     var data = tablePemilihanPemakaianAlat.rows().data();
            //     console.log(data);
            // },1000);

            // console.log(data.length);
            for(var x=0; x< data.length; x++){
                // console.log("loop ke - "+x);
                // console.log("loop ke - "+jsonPersediaanAlatDanMesin[x].id);

                if(data[x][9] != 0){
                    var item = {
                        id_persediaan_alat_dan_mesin : data[x][8],
                        nama : data[x][4],
                        merek : data[x][5],
                        gambar : data[x][2],
                        tipe : data[x][6],
                        range_ukur : data[x][7]
                    };
                    //tambah data
                    listData[listData.length] = item;
                }
            }

            // console.log(listData.length);

            showDaftarPeminjaman();

        });

    </script>

    <script>

        //ketika alat di pilih dan di cheked ketika pengembalian
        $("#tabel_pemilihan_pengembalian_alat").on("click",".on_selected_pengembalian_alat",function(){
            console.log($(this).val());
            listData = [];
            for(var x=0 ; x<jsonPersediaanAlatDanMesin.length ; x++){

                var cekboxElement = document.getElementById("selected_alat_pengembalian_"+jsonPersediaanAlatDanMesin[x].id);

                if(cekboxElement == null){

                }else{
                    if(cekboxElement.checked){
                        var data = {
                            id_persediaan_alat_dan_mesin : jsonPersediaanAlatDanMesin[x].id,
                            nama : jsonPersediaanAlatDanMesin[x].nama,
                            merek : jsonPersediaanAlatDanMesin[x].merek,
                            gambar : jsonPersediaanAlatDanMesin[x].gambar,
                            tipe : jsonPersediaanAlatDanMesin[x].tipe,
                            range_ukur : jsonPersediaanAlatDanMesin[x].range_ukur
                        };
                        //tambah data
                        listData[listData.length] = data;
                    }
                }
            }

            showDaftarPengembalian();
        });

        //id pengejuan untuk pengembalian alat
        $("#id_pengajuan_untuk_pengembalian").on("change",function(){
            var idPengajuan = $(this).val();
            console.log(idPengajuan);

            listData = [];

            for(var x=0 ; x< daftarTransaksi.length ; x++){
                if(idPengajuan == daftarTransaksi[x]['head'].id_pengajuan){
                    var data = {
                            id_persediaan_alat_dan_mesin : daftarTransaksi[x]['alat'].id,
                            nama : daftarTransaksi[x]['alat'].nama,
                            merek : daftarTransaksi[x]['alat'].merek,
                            gambar : daftarTransaksi[x]['alat'].gambar,
                            tipe : daftarTransaksi[x]['alat'].tipe,
                            range_ukur : daftarTransaksi[x]['alat'].range_ukur,
                        };
                        //tambah data
                    listData[listData.length] = data;
                }
            }

            showDaftarPengembalian();
        });

        $(".submit").click(function(){

            var tanggal = $("#tanggal").val();
            var idPeminjam = $("#id_peminjaman").val();
            var tanggalPengembalian = $("#tanggal_pengembalian").val();
            var lokasiPeminjaman = $("#lokasi_peminjaman").val();
            var jenisTransaksi = $("#jenis_transaksi").val();
            var idPengajuan = $("#id_pengajuan").val();
            var idPengajuanUntukPengembalian = $("#id_pengajuan_untuk_pengembalian").val();

            if(jenisTransaksi == "pemakaian"){
                if(idPengajuan == "0"){
                    $("#pesan_error").text("Pilih Nomor Order");
                    $("#modal_error").modal("show");
                    return false;
                }else if(idPeminjam == "0"){
                    $("#pesan_error").text("Peminjam alat harus dipilih");
                    $("#modal_error").modal("show");
                    return false;
                }else if(tanggalPengembalian == ""){
                    $("#pesan_error").text("Tanggal pengembalian harus dipilih");
                    $("#modal_error").modal("show");
                    return false;
                }else if(lokasiPeminjaman == ""){
                    $("#pesan_error").text("Lokasi peminjaman harus diisi");
                    $("#modal_error").modal("show");
                    return false;
                }else if(listData.length == 0){
                    $("#pesan_error").text("Pilih salah satu alat");
                    $("#modal_error").modal("show");
                    return false;
                }else if(lokasiPeminjaman.length > 30){
                    $("#pesan_error").text("Jumlah huruf pada lokasi peminjaman terlalu panjang, max 30 karakter");
                    $("#modal_error").modal("show");
                    return false;
                }
            }else if(jenisTransaksi == "pengembalian"){
                if(listData.length == 0){
                    $("#pesan_error").text("Pilih salah satu alat");
                    $("#modal_error").modal("show");
                    return false;
                }
            }

            var data = {
                _token : "{{ csrf_token() }}",
                id_pengajuan : idPengajuan,
                id_pengejuan_pengembalian : idPengajuanUntukPengembalian,
                daftarData : listData,
                tanggal : tanggal,
                id_peminjam : idPeminjam,
                perkiraan_pengembalian : tanggalPengembalian,
                lokasi_peminjaman : lokasiPeminjaman,
                jenis_transaksi : jenisTransaksi
            }
            console.log(data);
            var url = "{{ url('transaksi_alat_mesin_v4/create') }}";
            var url2= "{{ url('DataPengajuan/view') }}/"+id_pengajuan;

            $.ajax({
                data : data,
                url : url,
                type : "POST",
                success : function(response){
                    console.log("response : ");
                    console.log(response);
                    if(response.status == "200"){
                        $("#pesan_berhasil").text(response.pesan);
                        $("#modal_berhasil").modal("show");
                        setTimeout(
                            () => {
                                //window.location.reload();
                                //window.location = url2;
                                //window.location = window.location.origin+"/DataPengajuan/view/"+idPengajuan;
                                window.location = "{{url('DataPengajuan/view')}}"+"/"+idPengajuan;
                            },2000
                        );
                    }else{
                        $("#pesan_error").text(response.pesan);
                        $("#modal_error").modal("show");
                        setTimeout(
                            () => {
                                window.location.reload();
                            },2000
                        );
                    }
                }
            });

            return false;
        });

    </script>
    
    <script>
        function showDaftarPeminjaman(){
            $(".item_pemakaian_pengembalian").remove();
            // console.log('test');
            // console.log(listData);
            for(var x=0; x<listData.length ; x++){

                var nomer = x +1;
                $("#tbody_pemakaian")
                .append("<tr class='item_pemakaian_pengembalian'>"+
                            "<th>"+nomer +"</th>"+
                            // "<td>"+listData[x]['id_persediaan_alat_dan_mesin'] +"</td>"+
                            // "<td>"+ "<img style='width : 45px; height : 45px;' src='"+listData[x]['gambar']+"'"+"</td>"+
                            "<td>"+listData[x]['gambar']+"</td>"+
                            "<td>"+listData[x]['nama'] +"</td>"+
                            "<td>"+listData[x]['merek'] +"</td>"+
                            "<td>"+listData[x]['tipe'] +"</td>"+
                            "<td>"+listData[x]['range_ukur'] +"</td>"+
                            // "<td class='text-light'>"+
                            //     "<a class='btn btn-xs btn-danger' onclick='deleteItemPeminjaman("+x+")'>"+
                            //         "<i class='fa fa-trash-o'></i> delete"+
                            //     "</a>"+
                            // "</td>"+
                        "</tr>");
            }
        }
    </script>

    <script>
        function showDaftarPengembalian(){
            $(".item_pemakaian_pengembalian").remove();

            for(var x=0; x<listData.length ; x++){

                var nomer = x +1;
                $("#tbody_pegembalian")
                .append("<tr class='item_pemakaian_pengembalian'>"+
                            "<th>"+nomer +"</th>"+
                            // "<td>"+listData[x]['id_persediaan_alat_dan_mesin'] +"</td>"+
                            "<td>"+ "<img style='width : 45px; height : 45px;' src='"+"{{url('')}}"+listData[x]['gambar']+"'"+"</td>"+
                            "<td>"+listData[x]['nama'] +"</td>"+
                            "<td>"+listData[x]['merek'] +"</td>"+
                            "<td>"+listData[x]['tipe'] +"</td>"+
                            "<td>"+listData[x]['range_ukur'] +"</td>"+
                            // "<td class='text-light'>"+
                            //     "<a class='btn btn-xs btn-danger' onclick='deleteItemPegembalian("+x+")'>"+
                            //         "<i class='fa fa-trash-o'></i> delete"+
                            //     "</a>"+
                            // "</td>"+
                        "</tr>");
            }
        }
    </script>

    <script>
        function deleteItemPeminjaman(index){
            listData.splice(index,1);
            showDaftarPeminjaman();
        }
    </script>

    <script>
        function deleteItemPegembalian(index){
            listData.splice(index,1);
            showDaftarPengembalian();
        }
    </script>

    <script>
            //table detail alat
            // var tableDetailAlat =$("#table_detail_alat").DataTable();

            //event alat
            var eventAlat = [];
            var date = new Date();
            var d    = date.getDate(),
                m    = date.getMonth(),
                y    = date.getFullYear();
            var Calendar = FullCalendar.Calendar;
            var calendar = new Calendar(document.getElementById("calendar"), {
                height : 500,
                plugins: [ 'bootstrap', 'interaction', 'dayGrid', 'timeGrid' ],
                header    : {
                    //left  : 'prev,next today',
                    left  : 'prev,next',
                    center: 'title',
                    //right : 'dayGridMonth,timeGridWeek,timeGridDay'
                    right : 'dayGridMonth'
                },
                'themeSystem': 'bootstrap',
                //Random default events
                events    : eventAlat,
                editable  : false,
                droppable : false,
            });

            //daftar data row detail alat
            var dataDetailAlat = [];

        //modal detail monitoring
        $("#tabel_persediaan_alat_dan_mesin").on('click','.show_detail_monitoring',function(){
            var data = JSON.parse($(this).attr('id'));
            // console.log(data);
            // console.log(data.id_jenis_alat_dan_mesin);
            var url = "{{ url('transaksi_alat_mesin_v4/get_detail_alat') }}"
            calendar.destroy();
            //progress dialog
            //$("#modal_loading").modal('show');

            calenderKosong();
            $("#detail_nama_jenis").text(data.nama);
            $("#modal_detail_monitoring").modal('show');
            $('#table_detail_alat').DataTable().destroy();
            
            $("#table_detail_alat").DataTable({
                serverSide: true,
                processing: true,
                ajax: {
                    data : {id_jenis_alat : data.id_jenis_alat_dan_mesin , _token : "{{csrf_token()}}"},
                    url : url,
                    type : "POST",
                    dataSrc: 'data'
                },
                columns : [
                    { 
                        data: null,
                        sortable: false, 
                        render: function (data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }  
                    },
                    {
                        render: function(data, type, row) {		
                            return row.nama;
                        }
                    },
                    {
                        render: function(data, type, row) {		
                            return row.merek;
                        }
                    },
                    {
                        render: function(data, type, row) {		
                            return row.kondisi;
                        }
                    },
                    {
                        render: function(data, type, row) {
                            var html = "<table class='table'>"+
                                    "<thead>"+
                                        "<tr>"+
                                            "<th>No</th>"+
                                            "<th>Tanggal Pemakaian</th>"+
                                            "<th>Tanggal Pengembalian</th>"+
                                        "</tr>"+
                                    "</thead>"+
                                    "<tbody id='table_penggunaan_alat_"+row.id+"'>";
                            var num =1;
                            for(var d=0; d<row.tanggal_pemakaian.length ; d++){
                            
                                html += "<tr>"+
                                    "<td>"+num+"</td>"+
                                    "<td>"+row.tanggal_pemakaian[d].tanggal_peminjaman+"</td>"+
                                    "<td>"+row.tanggal_pemakaian[d].tanggal_pengembalian+"</td>"+
                                "</tr>";
                                
                            }

                            html += "</tbody>"+
                                "</table>";
                            return html;
                        }
                    }
                ]
            });
            // $.ajax({
            //     data : {id_jenis_alat : data.id_jenis_alat_dan_mesin , _token : "{{csrf_token()}}"},
            //     url : url,
            //     type : "POST",
            //     success : function(response){
            //         // console.log(response);
            //         //hide progres dialog
            //         $("#modal_loading").modal('hide');
            //         dataDetailAlat = [];
            //         // $('#table_detail_alat').DataTable().clear().draw();
            //         // console.log("masukan row");
            //         for(var x=0; x<response.length ; x++){
            //             // var nomer = x+1;

            //             // $("#table_detail_alat")
            //             //     .append(
            //             //         "<tr>"+
            //             //             "<td>"+nomer+"</td>"+
            //             //             "<td>"+response[x]['nama']+"</td>"+
            //             //             "<td>"+response[x]['merek']+"</td>"+
            //             //             "<td>"+response[x]['kondisi']+"</td>"+
            //             //             "<td>"+
            //             //                 "<table class='table'>"+
            //             //                     "<thead>"+
            //             //                         "<tr>"+
            //             //                             "<th>No</th>"+
            //             //                             "<th>Tanggal Pemakaian</th>"+
            //             //                             "<th>Tanggal Pengembalian</th>"+
            //             //                         "</tr>"+
            //             //                     "</thead>"+
            //             //                     "<tbody id='table_penggunaan_alat_"+response[x]['id']+"'>"+
            //             //                     "</tbody>"+
            //             //                 "</table>"+
            //             //             "</td>"+
            //             //         "</tr>"
            //             //     );

            //             $('#table_detail_alat').dataTable().fnAddData([
            //                 nomer,
            //                 response[x]['nama'],
            //                 response[x]['merek'],
            //                 response[x]['kondisi'],
            //                 "<table class='table'>"+
            //                     "<thead>"+
            //                         "<tr>"+
            //                             "<th>No</th>"+
            //                             "<th>Tanggal Pemakaian</th>"+
            //                             "<th>Tanggal Pengembalian</th>"+
            //                         "</tr>"+
            //                     "</thead>"+
            //                     "<tbody id='table_penggunaan_alat_"+response[x]['id']+"'>"+
            //                     "</tbody>"+
            //                 "</table>"
            //                 // response[x]['perkiraan_pengembalian'],
            //             ]);

            //             //insert tanggal tanggal pemakaian alat
            //             var num =1;
            //             for(var d=0; d<response[x]['tanggal_pemakaian'].length ; d++){
            //                 $("#table_penggunaan_alat_"+response[x]['id'])
            //                 .append(
            //                     "<tr>"+
            //                         "<td>"+num+"</td>"+
            //                         "<td>"+response[x]['tanggal_pemakaian'][d].tanggal_peminjaman+"</td>"+
            //                         "<td>"+response[x]['tanggal_pemakaian'][d].tanggal_pengembalian+"</td>"+
            //                     "</tr>"
            //                 );
            //                 num++;
            //             }

            //             dataDetailAlat[x] = response[x];
            //             // console.log("item : ");
            //             // console.log(response[x]);

            //         }
            //     }
            // });
            return false;
        });

        //action row click
        $('#table_detail_alat tbody').on('click', 'tr', function () {
            var data = $("#table_detail_alat").DataTable().row(this).data();
            //alert( 'You clicked on '+data[0]+'\'s row' );
            // console.log(data.tanggal_pemakaian[0].tanggal_peminjaman);
            // console.log(data.nama);
            // var index = data;
            // console.log("index ke - "+index);
            // console.log(dataDetailAlat[index]);
            //alert( 'You clicked on '+dataDetailAlat[index]['perkiraan_pengembalian']+'\'s row' );
            var tanggalPinjam = null;
            var tanggalRencanaPengembalia = null;
            if(data.tanggal_pemakaian[0] != null){
                tanggalPinjam = data.tanggal_pemakaian[0].tanggal_peminjaman;
            }
            if(data.tanggal_pemakaian[0] != null){
                tanggalRencanaPengembalia = data.tanggal_pemakaian[0].perkiraan_pengembalian;
            }
            // y = tanggalRencanaPengembalia.substring(0,4);
            // m = tanggalRencanaPengembalia.substring(5,7);
            // d = tanggalRencanaPengembalia.substring(8,10);
            // console.log("tahun : "+y);
            // console.log("bulan : "+m);
            // console.log("tanggal : "+d);

            // var date = new Date();
            // date.setFullYear(y,m,d);

            if(data.status == "tersedia"){
                calenderKosong();
                console.log("tersedia")
            }else{
                //console.log("new date : "+date.getFullYear+"-"+date.getMonth+"-"+date.getDate);
                eventAlat[eventAlat.length] = {
                        title          : 'Lama Pinjam',
                        // start          : new Date(y, m, d - 5),
                        // end            : new Date(y, m, d - 2),
                        start          : tanggalPinjam,
                        end            : tanggalRencanaPengembalia,
                        backgroundColor: '#0073b7', //biru
                        borderColor    : '#0073b7', //biru
                        display: 'background'
                };
                eventAlat[eventAlat.length] = {
                        title          : 'Pengembalian',
                        start          : tanggalRencanaPengembalia,
                        backgroundColor: '#00a65a', //hijau
                        borderColor    : '#00a65a', //hijau
                        display: 'background'
                };

                calendar.destroy();
                calendar = new Calendar(document.getElementById("calendar"), {
                    height : 500,
                    plugins: [ 'bootstrap', 'interaction', 'dayGrid', 'timeGrid' ],
                    header    : {
                        //left  : 'prev,next today',
                        left  : 'prev,next',
                        center: 'title',
                        //right : 'dayGridMonth,timeGridWeek,timeGridDay'
                        right : 'dayGridMonth'
                    },
                    'themeSystem': 'bootstrap',
                    //Random default events
                    events    : eventAlat,
                    editable  : false,
                    droppable : false,
                });

                //gambar calendar
                calendar.render();
                eventAlat = [];
            }
        } );
    </script>

    <script>
        function calenderKosong(){
            calendar.destroy();
            eventAlat = [];
            Calendar = FullCalendar.Calendar;
            calendar = new Calendar(document.getElementById("calendar"), {
                height : 500,
                plugins: [ 'bootstrap', 'interaction', 'dayGrid', 'timeGrid' ],
                header    : {
                    //left  : 'prev,next today',
                    left  : 'prev,next',
                    center: 'title',
                    //right : 'dayGridMonth,timeGridWeek,timeGridDay'
                    right : 'dayGridMonth'
                },
                'themeSystem': 'bootstrap',
                //Random default events
                events    : eventAlat,
                editable  : false,
                droppable : false,
            });
            calendar.render();
        }
    </script>

    <script>
        $(".event_ubah_tanggal_cek_persediaan").on('change',function(){
            // console.log($(this).val());
            var tanggalAwal = $("#input_tanggal_awal").val();
            var tanggalAkhir = $("#input_tanggal_akhir").val();

            if(tanggalAwal != "" && tanggalAkhir != ""){
                // console.log("tanggal awal : "+tanggalAwal);
                // console.log("tanggal akhir : "+tanggalAkhir);
                var url = "{{ url('transaksi_alat_mesin_v4/cek_keter_sediaan_alat') }}";
                var data = {
                    tanggal_awal : tanggalAwal,
                    tanggal_akhir : tanggalAkhir,
                    _token : "{{csrf_token()}}"
                };
                // console.log(data);

                $('#table_cek_keterdiaan_alat').DataTable().destroy();
                $("#table_cek_keterdiaan_alat").DataTable({
                    serverSide: true,
                    processing: true,
                    ajax: {
                        data : data,
                        url : url,
                        type : "POST",
                        dataSrc: 'data'
                    },
                    columns : [
                        { 
                            data: null,
                            sortable: false, 
                            render: function (data, type, row, meta) {
                                return meta.row + meta.settings._iDisplayStart + 1;
                            }  
                        },
                        {
                            render: function(data, type, row) {
                                var html = "<img src='"+"{{url('')}}"+row.gambar+"' style='width : 40px; height: 40px;'/>";
                                return html;
                            }
                        },
                        {
                            render: function(data, type, row) {		
                                return row.nama;
                            }
                        },
                        {
                            render: function(data, type, row) {		
                                return row.merek;
                            }
                        },
                        {
                            render: function(data, type, row) {		
                                return row.tipe;
                            }
                        },
                        {
                            render: function(data, type, row) {		
                                return row.range_ukur;
                            }
                        },
                        {
                            render: function(data, type, row) {		
                                return row.kondisi;
                            }
                        }
                    ]
                });

                // $.ajax({
                //     data : data,
                //     url : url,
                //     type : "POST",
                //     success : function(response){
                //         // console.log("response");
                //         // console.log(response);
                //         //masukan daftar alat ke table cek persediaan
                //         // console.log("masukan row");
                //         var listAlat = response.data;
                //         for(var x=0; x<listAlat.length ; x++){
                //             var nomer = x+1;

                //             $('#table_cek_keterdiaan_alat').dataTable().fnAddData([
                //                     nomer,
                //                     "<img src='"+"{{url('')}}"+listAlat[x].gambar+"' style='width : 40px; height: 40px;'/>",
                //                     listAlat[x].nama,
                //                     listAlat[x].merek,
                //                     // listAlat[x].status,
                //                     listAlat[x].tipe,
                //                     listAlat[x].range_ukur,
                //                     listAlat[x].kondisi
                //             ]);
                //                 nomer++;

                //             // if(listAlat[x].status == "tersedia"){

                //             // }else{
                //             //     $('#table_cek_keterdiaan_alat').dataTable().fnAddData([
                //             //         nomer,
                //             //         "<img src='"+listAlat[x].gambar+"' style='width : 40px; height: 40px;'/>",
                //             //         listAlat[x].nama,
                //             //         listAlat[x].merek,
                //             //         // listAlat[x].status,
                //             //         listAlat[x].kondisi,
                //             //         // listAlat[x].tanggal_pemakaian,
                //             //         // listAlat[x].perkiraan_pengembalian,
                //             //     ]);
                //             //     nomer++;
                //             // }
                //         }
                //         //end
                //     }
                // });

                return false;
            }

            return false;
        });
    </script>

    <script>

        $(".perubahan_tanggal_dan_tanggal_pengembalian").on("change", function(){

            listData = [];
            showDaftarPeminjaman();

            // console.log($(this).val());
            var tanggalAwal = $("#tanggal").val();
            var tanggalAkhir = $("#tanggal_pengembalian").val();
            if(tanggalAwal != "" && tanggalAkhir != ""){
                console.log("cek");
                // console.log("tanggal awal : "+tanggalAwal);
                // console.log("tanggal akhir : "+tanggalAkhir);

                var url = "{{ url('transaksi_alat_mesin_v4/daftar_alat_berdasarkan_tanggal') }}"
                var data = {
                    tanggal_awal : tanggalAwal,
                    tanggal_akhir : tanggalAkhir,
                    _token : "{{ csrf_token() }}"
                };

                // $('#tabel_pemilihan_pemakaian_alat').DataTable().destroy();
                // $("#tabel_pemilihan_pemakaian_alat").DataTable({
                //     serverSide: true,
                //     processing: true,
                //     ajax: {
                //         data : data,
                //         url : url,
                //         type : "POST",
                //         dataSrc: 'data'
                //     },
                //     columns : [
                //         { 
                //             data: null,
                //             sortable: false, 
                //             render: function (data, type, row, meta) {
                //                 return meta.row + meta.settings._iDisplayStart + 1;
                //             }  
                //         },
                //         {
                //             render: function(data, type, row) {
                //                 var html = "<div class='custom-control custom-checkbox'>"+
                //                     "<input class='custom-control-input on_selected_pemakaian_alat' type='checkbox' id='selected_alat_"+row.id+"' value='"+row.id+"'>"+
                //                     "<label for='selected_alat_"+row.id+"' class='custom-control-label'></label>"+
                //                 "</div>";
                //                 return html;
                //             }
                //         },
                //         {
                //             render: function(data, type, row) {
                //                 var html = "<img src='"+"{{url('')}}"+row.gambar+"' style='width: 45px; height: 45px;'/>";
                //                 return html;
                //             }
                //         },
                //         {
                //             render: function(data, type, row) {		
                //                 return row.id;
                //             }
                //         },
                //         {
                //             render: function(data, type, row) {		
                //                 return row.nama;
                //             }
                //         },
                //         {
                //             render: function(data, type, row) {		
                //                 return row.merek;
                //             }
                //         },
                //         {
                //             render: function(data, type, row) {		
                //                 return row.tipe;
                //             }
                //         },
                //         {
                //             render: function(data, type, row) {		
                //                 return row.range_ukur;
                //             }
                //         },
                //         {
                //             render: function(data, type, row) {		
                //                 return row.id;
                //             }
                //         },
                //         {
                //             render: function(data, type, row) {		
                //                 return 0;
                //             }
                //         }
                //     ]
                // });
                $.ajax({
                    data : data,
                    url : url,
                    type : "POST",
                    success : function(response){
                        // console.log("response");
                        // console.log(response);

                        $('#tabel_pemilihan_pemakaian_alat').DataTable().clear().draw();
                        console.log("masukan row");
                        var listAlat = response.data;
                        for(var x=0; x<listAlat.length ; x++){
                            var nomer = x+1;

                            $('#tabel_pemilihan_pemakaian_alat').dataTable().fnAddData([
                                nomer,
                                "<div class='custom-control custom-checkbox'>"+
                                    "<input class='custom-control-input on_selected_pemakaian_alat' type='checkbox' id='selected_alat_"+listAlat[x].id+"' value='"+listAlat[x].id+"'>"+
                                    "<label for='selected_alat_"+listAlat[x].id+"' class='custom-control-label'></label>"+
                                "</div>",
                                "<img src='"+"{{url('')}}"+listAlat[x].gambar+"' style='width: 45px; height: 45px;'/>",
                                listAlat[x].id,
                                listAlat[x].nama,
                                listAlat[x].merek,
                                listAlat[x].tipe,
                                listAlat[x].range_ukur,
                                listAlat[x].id,
                                0
                            ]);
                            nomer++;
                        }


                    }
                });

            }

        });
    </script>

    <script>
        //untuk otomatis cek ketersediaan alat
        $("#btn_cek_ketersediaan_alat").click(function(){

            var tanggalAwal = $("#input_tanggal_awal").val();
            var tanggalAkhir = $("#input_tanggal_akhir").val();

            if(tanggalAwal != "" && tanggalAkhir != ""){
                // console.log("tanggal awal : "+tanggalAwal);
                // console.log("tanggal akhir : "+tanggalAkhir);
                var url = "{{ url('transaksi_alat_mesin_v4/cek_keter_sediaan_alat') }}";
                var data = {
                    tanggal_awal : tanggalAwal,
                    tanggal_akhir : tanggalAkhir,
                    _token : "{{csrf_token()}}"
                };
                // console.log(data);

                $.ajax({
                    data : data,
                    url : url,
                    type : "POST",
                    success : function(response){
                        // console.log("response");
                        // console.log(response);
                        //masukan daftar alat ke table cek persediaan
                        // $('#table_cek_keterdiaan_alat').DataTable().clear().draw();
                        // console.log("masukan row");
                        var listAlat = response.data;
                        for(var x=0; x<listAlat.length ; x++){
                            var nomer = x+1;

                            $('#table_cek_keterdiaan_alat').dataTable().fnAddData([
                                    nomer,
                                    "<img src='"+"{{url('')}}"+listAlat[x].gambar+"' style='width : 40px; height: 40px;'/>",
                                    listAlat[x].nama,
                                    listAlat[x].merek,
                                    // listAlat[x].status,
                                    listAlat[x].tipe,
                                    listAlat[x].range_ukur,
                                    listAlat[x].kondisi
                            ]);
                                nomer++;

                            // if(listAlat[x].status == "tersedia"){

                            // }else{
                            //     $('#table_cek_keterdiaan_alat').dataTable().fnAddData([
                            //         nomer,
                            //         "<img src='"+listAlat[x].gambar+"' style='width : 40px; height: 40px;'/>",
                            //         listAlat[x].nama,
                            //         listAlat[x].merek,
                            //         // listAlat[x].status,
                            //         listAlat[x].kondisi,
                            //         // listAlat[x].tanggal_pemakaian,
                            //         // listAlat[x].perkiraan_pengembalian,
                            //     ]);
                            //     nomer++;
                            // }
                        }
                        //end
                    }
                });


            }

            return false;
        });

        $("#btn_cek_ketersediaan_alat").click();
    </script>

    <script>
        //untuk otomatis cek persediaan untuk peminjaman alat
        function otomatisCekKetersediaan(){
            listData = [];
            showDaftarPeminjaman();

            //console.log($(this).val());
            var tanggalAwal = $("#tanggal").val();
            var tanggalAkhir = $("#tanggal_pengembalian").val();
            if(tanggalAwal != "" && tanggalAkhir != ""){
                // console.log("cek");
                // console.log("tanggal awal : "+tanggalAwal);
                // console.log("tanggal akhir : "+tanggalAkhir);

                var url = "{{ url('transaksi_alat_mesin_v4/daftar_alat_berdasarkan_tanggal') }}"
                var data = {
                    tanggal_awal : tanggalAwal,
                    tanggal_akhir : tanggalAkhir,
                    _token : "{{ csrf_token() }}"
                };

                $.ajax({
                    data : data,
                    url : url,
                    type : "POST",
                    success : function(response){
                        // console.log("response");
                        // console.log(response);

                        // $('#tabel_pemilihan_pemakaian_alat').DataTable().clear().draw();
                        // console.log("masukan row");
                        var listAlat = response.data;
                        for(var x=0; x<listAlat.length ; x++){
                            var nomer = x+1;

                            $('#tabel_pemilihan_pemakaian_alat').dataTable().fnAddData([
                                nomer,
                                "<div class='custom-control custom-checkbox'>"+
                                    "<input class='custom-control-input on_selected_pemakaian_alat' type='checkbox' id='selected_alat_"+listAlat[x].id+"' value='"+listAlat[x].id+"'>"+
                                    "<label for='selected_alat_"+listAlat[x].id+"' class='custom-control-label'></label>"+
                                "</div>",
                                "<img src='"+"{{url('')}}"+listAlat[x].gambar+"' style='width: 45px; height: 45px;'/>",
                                listAlat[x].id,
                                listAlat[x].nama,
                                listAlat[x].merek,
                                listAlat[x].tipe,
                                listAlat[x].range_ukur,
                                listAlat[x].id,
                                0
                            ]);
                            nomer++;
                        }


                    }
                });

            }

            return false;
        }

        //otomatis click cek alat
        var cekalat = $("#otomatis_cek_alat_untuk_dipinjam");
        cekalat.click();

    </script>
<!-- tet -->
@endsection
