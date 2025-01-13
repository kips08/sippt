@extends('layouts/app')
@section('title','Kontrak')
@section('judul_utama','Kontrak')
@section('judul_sub','KOntrak')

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
{{-- <link rel="stylesheet" href="{{url('lte/plugins/fullcalendar/main.min.css')}}">
<link rel="stylesheet" href="{{url('lte/plugins/fullcalendar-daygrid/main.min.css')}}">
<link rel="stylesheet" href="{{url('lte/plugins/fullcalendar-timegrid/main.min.css')}}">
<link rel="stylesheet" href="{{url('lte/plugins/fullcalendar-bootstrap/main.min.css')}}"> --}}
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
            {{-- <h4>Detail Kontrak</h4> --}}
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

            <div class="card">
                <div class="card-header">
                    <h4>Detail Kontrak</h4>
                </div>
                <div class="card-body">
                    <div class="row">

                        <div class="col-lg-6 col-sm-12 col-xs-12">

                            <div class="row">
                                <div class="col-4">
                                    Nomor Kontrak
                                </div>
                                <div class="col-1">
                                    :
                                </div>
                                <div class="col-7">
                                    {{$kontrak->nomor_kontrak}}
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-4">
                                    Nama Satuan Kerja
                                </div>
                                <div class="col-1">
                                    :
                                </div>
                                <div class="col-7">
                                    {{$kontrak->nama_satker}}
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-4">
                                    Nama Pelanggan
                                </div>
                                <div class="col-1">
                                    :
                                </div>
                                <div class="col-7">
                                    {{$kontrak->nama_pelanggan}}
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-4">
                                    Keterangan Kontrak
                                </div>
                                <div class="col-1">
                                    :
                                </div>
                                <div class="col-7">
                                    {{$kontrak->Keterangan_kontrak}}
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-4">
                                    Nilai
                                </div>
                                <div class="col-1">
                                    :
                                </div>
                                <div class="col-7">
                                    {{-- {{$kontrak->nilai}} --}}
                                    {{number_format($kontrak->nilai,0,",",".")}}
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6 col-sm-12 col-xs-12">

                                <div class="row">
                                    <div class="col-4">
                                        Tanggal Mulai
                                    </div>
                                    <div class="col-1">
                                        :
                                    </div>
                                    <div class="col-7">
                                        {{$kontrak->tgl_mulai}}
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-4">
                                        Tanggal Berakhir
                                    </div>
                                    <div class="col-1">
                                        :
                                    </div>
                                    <div class="col-7">
                                        {{$kontrak->tgl_berakhir}}
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-4">
                                        File
                                    </div>
                                    <div class="col-1">
                                        :
                                    </div>
                                    <div class="col-7">
                                        <a id="value_file" href="#" style="color: blue;" class="unduh_file">{{$kontrak->file}}</a>
                                        <form action="{{ url('kontrakv2/downloadFile') }}" method="POST" style="display: none; ">
                                            {{ csrf_field() }}
                                            <input name="uri_file" id="uri_file" />
                                            <button class="btn btn-xs btn-primary" id="download_file">
                                                submit
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-4">
                                        Persetujuan Kepala Balai
                                    </div>
                                    <div class="col-1">
                                        :
                                    </div>
                                    <div class="col-7">
                                        @if($kontrak->approve_kep_balai == 2)
                                            <span class="bg-success" style="margin: 3x;">Diterima</span>
                                        @elseif($kontrak->approve_kep_balai == 1)
                                            <span class="bg-warning" style="margin: 3x;">Menunggu Persetujuan</span>
                                        @else
                                            <span class="bg-danger" style="margin: 3x;">Ditolak</span>
                                        @endif
                                    </div>
                                </div>

                        </div>

                        {{-- @if($kontrak->approve_kep_balai == 1)
                            <div class="col-12" style="margin-top: 20px; text-align: right;">
                                <button class="btn btn-danger" id="show_kfm_cancel">
                                    Reject
                                </button>
                                <button class="btn btn-success" id="approve">
                                    Approve
                                </button>
                            </div>
                        @endif --}}

                    </div>
                </div>
            </div>


            <div class="card">
                <div class="card-header">
                    <h4>Daftar Order</h4>
                </div>
                <div class="card-body">
                    <table class="table table-bordered" id="tbl_list_order">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nomor Order</th>
                                <th>Nama Pelanggan</th>
                                <th>Biaya</th>
                                <th>Status Billing</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $x=1; ?>
                            @foreach ($order as $or)
                                <tr>
                                    <td>{{$x}}</td>
                                    <td>{{$or["order"]->no_berita_acara}}</td>
                                    <td>{{$or["order"]->nama_kontak_pengusul}}</td>
                                    <td>
                                        {{-- Rp. {{ number_format($or["total_bayar"],0,',','.') }} --}}
                                        {{-- <br> --}}
                                        Rp. {{ number_format($or["order"]->total_bayar,0,',','.') }}
                                    </td>
                                    <td>
                                        @if ($or["bayar_kontrak"]->status == "0")
                                            Belum Diproses
                                        @elseif($or["bayar_kontrak"]->status == "1")
                                            {{$or["bayar_kontrak"]->nobil}} - Menuggu Pembayaran
                                        @elseif($or["bayar_kontrak"]->status == "2")
                                            {{$or["bayar_kontrak"]->nobil}} - Menuggu Konfirmasi
                                            @elseif($or["bayar_kontrak"]->status == "3")
                                            {{$or["bayar_kontrak"]->nobil}} - Lunas
                                        @else
                                             Belum Memiliki Biling
                                        @endif
                                    </td>
                                    <td>
                                        <a class="btn btn-xs btn-primary" href="{{ url('detailkontrak/order') }}/{{$or['order']->id_pengajuan}}">
                                            <i class="fa fa-eye"> View</i>
                                        </a>
                                    </td>
                                </tr>

                                <?php $x++; ?>
                            @endforeach
                            <tr>
                                <td colspan="4"><b>Total Biaya</b></td>
                                <td colspan="2">
                                    <?php //$totalBayar = 0 ; ?>
                                    @foreach ($order as $or)
                                        <?php $totalBayar = $totalBayar + $or["order"]->total_bayar ; ?>
                                    @endforeach
                                    Rp. {{ number_format($totalBayar,0,',','.') }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h4>Daftar Billing</h4>
                </div>
                <div class="card-body">
                    <table class="table table-bordered" id="tbl_billink">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nomor Billing</th>
                                <th>Nama Pelanggan</th>
                                <th>File Billing</th>
                                <th>File Bayar</th>
                                <th>Nominal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $x=1; ?>
                            @foreach ($billink as $item)
                                <tr>
                                        <td>{{$x}}</td>
                                        <td>{{$item["biling"]->nobil}}</td>
                                        <td>{{$item["biling"]->name}}</td>
                                        <td>
                                            <a href="{{ url('BA') }}/{{$item["biling"]->file_bill}}" target="_blank">
                                                {{$item["biling"]->file_bill}}
                                            </a>
                                        </td>
                                        <td>
                                            <a href="{{ url('BB') }}/{{$item["biling"]->file_bayar}}" target="_blank">
                                                {{$item["biling"]->file_bayar}}
                                            </a>
                                        </td>
                                        <td>
                                            Rp. {{ number_format($item["nominal"],0,',','.') }}
                                        </td>
                                        <td>

                                            @if ($item["biling"]->status == "0")
                                                Belum Diproses
                                            @elseif($item["biling"]->status == "1")
                                                Menunggu Pembayaran
                                            @elseif($item["biling"]->status == "2")
                                                Menunggu Konfirmasi
                                            @elseif($item["biling"]->status == "3")
                                                Lunas
                                            @endif
                                        </td>
                                </tr>
                            <?php $x++; ?>
                            @endforeach
                            <tr>
                                <td colspan="5"><b>Total</b></td>
                                <td colspan="2">Rp. {{ number_format($totalKontrak,0,',','.') }}</td>
                            </tr>
                            <tr>
                                <td colspan="5"><b>Terbayar</b></td>
                                <td colspan="2">Rp. {{ number_format($totalKontrakTerbayar,0,',','.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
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
{{-- <script src="{{url('lte/plugins/moment/moment.min.js')}}"></script>
<script src="{{url('lte/plugins/fullcalendar/main.min.js')}}"></script>
<script src="{{url('lte/plugins/fullcalendar-daygrid/main.min.js')}}"></script>
<script src="{{url('lte/plugins/fullcalendar-timegrid/main.min.js')}}"></script>
<script src="{{url('lte/plugins/fullcalendar-interaction/main.min.js')}}"></script>
<script src="{{url('lte/plugins/fullcalendar-bootstrap/main.min.js')}}"></script> --}}

<script>

    //$("#tbl_list_order").DataTable();

    // $("#tbl_list_order").DataTable(
    //     {
    //     "lengthMenu" : [5,10],
    //     "pageLength" : 5
    // }
    // );

    // $("#tbl_billink").DataTable(
    //     {
    //     "lengthMenu" : [5,10],
    //     "pageLength" : 5
    // }
    // );

</script>

@endsection
