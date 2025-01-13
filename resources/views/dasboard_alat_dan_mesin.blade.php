@extends('layouts/app')
@section('title','Jenis Bahan Kimia')
@section('judul_utama','Bahan Kimia')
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

        </div>
        <div class="card-body">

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
                            <th>Kondisi Baik</th>
                            <th>Kondisi Rusak</th>
                            <th>Total Alat</th>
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

    $("#tabel_persediaan_alat_dan_mesin").DataTable();

    //modal detail monitoring
    $("#tabel_persediaan_alat_dan_mesin").on('click','.show_detail_monitoring',function(){
        var data = JSON.parse($(this).attr('id'));
        console.log(data);
        console.log(data.id_jenis_alat_dan_mesin);
        var url = "{{ url('transaksi_alat_mesin_v4/get_detail_alat') }}"

        // calendar.destroy();

        //progress dialog
        //$("#modal_loading").modal('show');

        $.ajax({
            data : {id_jenis_alat : data.id_jenis_alat_dan_mesin , _token : "{{csrf_token()}}"},
            url : url,
            type : "POST",
            success : function(response){
                console.log(response);
                //hide progres dialog
                $("#modal_loading").modal('hide');
                dataDetailAlat = [];
                $('#table_detail_alat').DataTable().clear().draw();
                console.log("masukan row");
                for(var x=0; x<response.length ; x++){
                    var nomer = x+1;

                    $('#table_detail_alat').dataTable().fnAddData([
                        nomer,
                        response[x]['nama'],
                        response[x]['merek'],
                        // response[x]['status'],
                        response[x]['kondisi'],
                        "<table class='table'>"+
                            "<thead>"+
                                "<tr>"+
                                    "<th>No</th>"+
                                    "<th>Nomer Order</th>"+
                                    "<th>Nama Pengusul</th>"+
                                    "<th>Tanggal Pemakaian</th>"+
                                    "<th>Tanggal Pengembalian</th>"+
                                "</tr>"+
                            "</thead>"+
                            "<tbody id='table_penggunaan_alat_"+response[x]['id']+"'>"+
                            "</tbody>"+
                        "</table>"
                        // response[x]['perkiraan_pengembalian'],
                    ]);

                    //insert tanggal tanggal pemakaian alat
                    var num =1;
                    for(var d=0; d<response[x]['tanggal_pemakaian'].length ; d++){
                        $("#table_penggunaan_alat_"+response[x]['id'])
                        .append(
                            "<tr>"+
                                "<td>"+num+"</td>"+
                                "<td>"+response[x]['tanggal_pemakaian'][d].no_order+"</td>"+
                                "<td>"+response[x]['tanggal_pemakaian'][d].nama+"</td>"+
                                "<td>"+response[x]['tanggal_pemakaian'][d].tanggal_peminjaman+"</td>"+
                                "<td>"+response[x]['tanggal_pemakaian'][d].tanggal_pengembalian+"</td>"+
                            "</tr>"
                        );
                        num++;
                    }

                    dataDetailAlat[x] = response[x];
                    console.log("item : ");
                    console.log(response[x]);

                }
            }
        });
        //calenderKosong();
        $("#detail_nama_jenis").text(data.nama);
        $("#modal_detail_monitoring").modal('show');
        return false;
    });
</script>



@endsection
