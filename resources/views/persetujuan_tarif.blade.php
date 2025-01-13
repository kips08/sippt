@extends('layouts/app')
@section('title','Persetujuan Tarif')
@section('judul_utama','Persetujuan Tarif')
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
            <h4>Persetujuan Tarif</h4>
        </div>
        <div class="card-body">
            <div class="card">
                <div class="card-body">
                    <table class="table" id="daftar_persetujuan">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Jenis Tarif</th>
                                <th>Uraian</th>
                                <th>Harga Tarif</th>
                                <th>Nama Pengaju</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $x=1; ?>
                            @foreach ($dataPengajuan as $pengajuan)
                                <tr>
                                    <td>{{$x}}</td>
                                    <td>{{$pengajuan->nama}}</td>
                                    <td>{{$pengajuan->uraian}}</td>
                                    <td>
                                        <?php echo number_format($pengajuan->harga_tarif,0,",","."); ?>
                                    </td>
                                    <td>{{$pengajuan->name}}</td>
                                    <td>
                                        @if($pengajuan->status == 1)
                                            Aktif
                                        @else
                                            Tidak Aktif
                                        @endif

                                    </td>
                                    <td>
                                        <button id='<?php echo json_encode((array)$pengajuan); ?>' class="btn btn-xs btn-success terima">
                                            Setujui
                                        </button>
                                        <button id="{{$pengajuan->id}}" class="btn btn-xs btn-danger tolak_pengajuan">
                                            Tolak
                                        </button>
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

    <!-- modal confir delete -->
    <div class="modal fade" tabindex="-1" id="modal_tolak">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Tolak Pengajuan</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <input id="id_pengajuan" type="hidden"/>
                    <label for="alasan_penolakan">Alasan Penolakan</label>
                    <textarea class="form-control" id="alasan_penolakan"></textarea>
                    <span style="display: none;" id="error_alasan_penolakan" class="text-danger"><b>Alasan penolakan harus diisi<b></span>
                </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-success tolak">Submit</button>
            </div>
          </div>
        </div>
    </div>

    <!-- modal berhasil -->
    <div class="modal fade" tabindex="-1" id="modal_berhasil">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Berhasil</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
                <b id="pesan_berhasil" class="text-success"></b>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-success" data-dismiss="modal">Ok</button>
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
<script src="{{url('lte/plugins/moment/moment.min.js')}}"></script>
<script src="{{url('lte/plugins/fullcalendar/main.min.js')}}"></script>
<script src="{{url('lte/plugins/fullcalendar-daygrid/main.min.js')}}"></script>
<script src="{{url('lte/plugins/fullcalendar-timegrid/main.min.js')}}"></script>
<script src="{{url('lte/plugins/fullcalendar-interaction/main.min.js')}}"></script>
<script src="{{url('lte/plugins/fullcalendar-bootstrap/main.min.js')}}"></script>

<script>
    $("#daftar_persetujuan").DataTable();

    $("#daftar_persetujuan").on("click",".tolak_pengajuan",function(){
        var id = $(this).attr("id");
        $("#id_pengajuan").val(id);
        $("#modal_tolak").modal("show");
    });

    $(".tolak").click(function(){

        var alasanPenolakan = $("#alasan_penolakan").val();
        if(alasanPenolakan == "" || alasanPenolakan == " "){
            $("#error_alasan_penolakan").show();
            return false;
        }else{
            $("#error_alasan_penolakan").hide();
        }

        var idPengajuanTarif = $("#id_pengajuan").val();
        var url = "{{ url('persetujuan_tarif/tolak') }}";

        $.ajax({
            data : {id : idPengajuanTarif, alasan_penolakan : alasanPenolakan ,_token : "{{ csrf_token() }}" },
            url : url,
            type : "POST",
            success : function(response){
                console.log(response);
                $("#modal_tolak").modal("hide");
                $("#pesan_berhasil").text("Berhasil ditolak");
                $("#modal_berhasil").modal("show");

                setTimeout(() => {
                    $("#alasan_penolakan").val("");
                    window.location.reload();
                },2000);
            }
        });

        return false;
    });

    $("#daftar_persetujuan").on("click",".terima", function(){

        var dataPengajuan = JSON.parse($(this).attr("id"));
        console.log(dataPengajuan.id);

        var url = "{{ url('persetujuan_tarif/terima') }}";

        $.ajax({
            data : {id : dataPengajuan.id, data : dataPengajuan ,_token : "{{ csrf_token() }}" },
            url : url,
            type : "POST",
            success : function(response){
                console.log(response);
                $("#pesan_berhasil").text("Berhasil disetujui");
                $("#modal_berhasil").modal("show");

                setTimeout(() => {
                    window.location.reload();
                },2000);
            }
        });

        return false;

    });

</script>
@endsection
