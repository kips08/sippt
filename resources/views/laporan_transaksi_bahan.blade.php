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
            <h4>Laporan Transaksi Bahan Kimia</h4>
        </div>

        <div class="card-body">

            <div class="card">
                <div class="card-header">
                    <h5>Daftar Transaksi Bahan Kimia</h5>
                </div>
                <div class="card-body">

                    {{-- <div class="form-group">
                        <label>Tanggal Awal</label>
                          <div class="input-group date" id="tanggal_awal" data-target-input="nearest">
                              <input onchange="date()" name="kalibrasi_awal" type="text" id="input_tanggal_awal" class="form-control datetimepicker-input" data-target="#tanggal_awal"/>
                              <div class="input-group-append" data-target="#tanggal_awal" data-toggle="datetimepicker">
                                  <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                              </div>
                          </div>
                    </div> --}}

                    {{-- <div class="form-group">
                        <label>Tanggal Akhir</label>
                          <div class="input-group date" id="tanggal_akhir" data-target-input="nearest">
                              <input name="kalibrasi_awal" type="text" id="input_tanggal_akhir" class="form-control datetimepicker-input" data-target="#tanggal_akhir" />
                              <div class="input-group-append" data-target="#tanggal_akhir" data-toggle="datetimepicker">
                                  <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                              </div>
                          </div>
                    </div> --}}

                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Tanggal Awal</label>
                                <input name="kalibrasi_awal" type="date" id="input_tanggal_awal" class="form-control event_tanggal"/>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Tanggal Akhir</label>
                                <input name="kalibrasi_awal" type="date" id="input_tanggal_akhir" class="form-control event_tanggal"/>
                            </div>
                        </div>
                    </div>

                    <table class="table" id="table_laporan">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Jenis Transaksi</th>
                                <th>Bahan Kimia</th>
                                <th>Jumlah</th>
                                <th>Saldo Awal</th>
                                <th>Saldo</th>
                                <th>Satuan</th>
                            </tr>
                        </thead>
                        <tbody id="tbody_laporan">

                        </tbody>
                    </table>

                    <a class="btn btn-success text-light float-right unduh" style="margin-top: 15px;">
                        <i class="fa fa-download"></i> Unduh Laporan
                    </a>
                </div>
            </div>

        </div>
    </div>

    <!-- modal warning-->
    <div class="modal fade" tabindex="-1" id="modal_warning">
        <div class="modal-dialog">
          <div class="modal-content bg-warning">
            <div class="modal-header">
              <h5 class="modal-title"><b>Peringatan</b></h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <p id="pesan_warning" >pesan error</p>
              <button type="button" class="btn btn-info" data-dismiss="modal" style="margin-top: 20px;">Ok</button>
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
          <div class="modal-content bg-success">
            <div class="modal-header">
              <h5 class="modal-title"><b>Berhasil</b></h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <p id="pesan_berhasil">pesan berhasil</p>
              <button type="button" class="btn btn-info" data-dismiss="modal" style="margin-top: 20px;">Ok</button>
            </div>
            {{-- <div class="modal-footer">
              <button type="button" class="btn btn-danger" data-dismiss="modal">Tidak</button>
              <button type="button" class="btn btn-success action_delete">Ya</button>
            </div> --}}
          </div>
        </div>
    </div>

    <form action="{{ url('laporan_transaksi_bahan_kimia/unduh_laporan_v3') }}" method="POST" style="display: none; ">
        {{ csrf_field() }}
        <input name="tanggal_awal" id="input_tanggal_awal_file" style="width: 100%;"/>
        <input name="tanggal_akhir" id="input_tanggal_akhir_file" style="width: 100%;"/>
        <input name="listReport"  id="input_listReport_file" style="width: 100%;"/>
        <input class="btn btn-primary" type="submit" id="btn_submit_file" value="Submit">
    </form>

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

    $("#tanggal_awal").datetimepicker({
        format : "YYYY-MM-DD",
    });

    $("#tanggal_akhir").datetimepicker({
        format : "YYYY-MM-DD"
    });

    // $('#tanggal_awal')
    // .on('changeDate', function(ev){
    //     console.log("terubah");
    //     if (ev.date.valueOf() < date-start-display.valueOf()){

    //     }
    // });

    //array list report
    var listReport = [];

    $('.event_tanggal').on('change', function(e){
         console.log("change");
         console.log($(this).val());
         var tanggalAwal = $("#input_tanggal_awal").val();
         var tanggalAkhir = $("#input_tanggal_akhir").val();
        if(tanggalAkhir != "" && tanggalAwal != ""){
            console.log("EXECUTE..");

            var url = "{{ url('laporan_transaksi_bahan_kimia/getreport') }}";
            var data = {
                _token : "{{ csrf_token() }}",
                tanggal_awal : tanggalAwal,
                tanggal_akhir : tanggalAkhir
            };

            $.ajax({
                data : data,
                url : url,
                type : "POST",
                success : function(response){
                    console.log("response : ");
                    console.log(response);

                    //re initial array
                    listReport = [];

                    //$("#table_laporan").dataTable().clear();
                    console.log("hapus row");
                    $('#table_laporan').DataTable().clear().draw();
                    console.log("masukan row");
                    for(var x=0; x<response.length ; x++){
                        var nomer = x+1;
                        $('#table_laporan').dataTable().fnAddData( [
                            nomer,
                            response[x].tanggal,
                            response[x].jenis_transaksi,
                            response[x].bahasa_pasar,
                            response[x].jumlah,
                            response[x].saldo_awal,
                            response[x].saldo,
                            response[x].satuan
                        ]);

                        listReport[x] = response[x];
                    }
                    //$("#table_laporan").dataTable().draw(true);
                }
            });
        }
    });

    $("#table_laporan").DataTable();

    $(".unduh").click(function(){
        var countListReport = listReport.length;
        if(countListReport == 0){
            $("#pesan_warning").text('Laporan Kosong, Silahkan pilih periode laporan terlebih dahulu');
            $("#modal_warning").modal('show');
        }else{
            console.log(listReport);
            for(var x=0; x<listReport.length ; x++){
                console.log(listReport[x].bahasa_pasar+"-"+listReport[x].jumlah);
            }

            var data = {
                tanggal_awal : $("#input_tanggal_awal").val(),
                tanggal_akhir : $("#input_tanggal_akhir").val(),
                listReport : listReport,
                _token : "{{ csrf_token() }}"
            };

            var url = "{{ url('laporan_transaksi_bahan_kimia/unduh_laporan_v2') }}";

            $("#input_tanggal_awal_file").val($("#input_tanggal_awal").val());
            $("#input_tanggal_akhir_file").val($("#input_tanggal_akhir").val());
            document.getElementById("btn_submit_file").click();

            // $.ajax({
            //     cache: false,
            //     data : data,
            //     url : url,
            //     type : "POST",
            //     success : function(response){
            //         console.log("response");
            //         console.log(response);

            //         var downloadData = new Blob ([data], {type: 'application/vnd.ms-excel'});
            //         var filename = 'list.xlsx'
            //         if (window.navigator.msSaveBlob) {
            //             window.navigator.msSaveBlob (downloadData, filename);
            //         } else {
            //             var downloadUrl = (window.URL || window.webkitURL) .createObjectURL (downloadData);
            //             var link = document.createElement ('a');
            //             link.href = downloadUrl;
            //             link.download = filename;
            //             link.click ();
            //             (window.URL || window.webkitURL) .revokeObjectURL (downloadUrl);
            //         }

            //         $("#pesan_berhasil").text('Laporan Tersedia');
            //         $("#modal_berhasil").modal('show');
            //     }
            // });
        }

        return false;
    });
</script>

<script>
    function date(){
        console.log("changed.....");
    }
</script>
@endsection
