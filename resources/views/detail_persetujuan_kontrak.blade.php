@extends('layouts/app')
@section('title','Kontrak')
@section('judul_utama','Kontrak')
@section('judul_sub','KOntrak')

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
            <h4>Detail Kontrak</h4>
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
                                        Persetujuan Kepala Instansi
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

                        @if($kontrak->approve_kep_balai == 1)
                            <div class="col-12" style="margin-top: 20px; text-align: right;">
                                <button class="btn btn-danger" id="show_kfm_cancel">
                                    Reject
                                </button>
                                <button class="btn btn-success" id="approve">
                                    Approve
                                </button>
                            </div>
                        @endif

                    </div>
                </div>
            </div>

        </div>
    </div>

      <div class="modal fade" tabindex="-1" id="kfm_cancel">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Konfirmasi Tolak</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <p>Alasan Penolakan</p>
              <input type="text" id="ket_penolakan" class="form-control">
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-success" id="reject">Reject</button>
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

    $("#uri_file").val("file_kontrak/"+'<?php echo $kontrak->file; ?>');

    $(".unduh_file").click(function(){
        $("#download_file").click();
    });

    $("#approve").click(function(){

        var data = {
            id_kontrak : '<?php echo $kontrak->id_kontrak; ?>',
            _token : "{{ csrf_token() }}"
        };

        var url = "{{ url('pengajuan_kontrak/approve') }}";

        $.ajax({
            data : data,
            url : url,
            type : "POST",
            success : function(response){
                console.log(response);
                if(response.status == 200){
                    // $('#knfm_delete').modal('hide');
                    $("#id_text").html('<b>Success, </b> Berhasil diterima');
                    $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                        $("#success-alert").alert('close');
                        window.location.reload();
                        //location.reload();
                    });
                }else{
                    // $('#knfm_delete').modal('hide');
                    $("#id_text_error").html('<b>Error, </b> '+response.pesan);
                    $("#error-alert").fadeTo(2000, 500).slideUp(500, function(){
                        $("#error-alert").alert('close');
                        window.location.reload();
                        //location.reload();
                    });
                }
                //window.location.reload();
            }
        });

        return false;
    });

    $("#show_kfm_cancel").click(function(){
        $("#kfm_cancel").modal("show");

        return false;
    });

    $("#reject").click(function(){

        var ketPenolakan = $("#ket_penolakan").val();

        var data = {
            id_kontrak : '<?php echo $kontrak->id_kontrak; ?>',
            _token : "{{ csrf_token() }}",
            ket_penolakan : ketPenolakan
        };

        var url = "{{ url('pengajuan_kontrak/cancel') }}";

        $.ajax({
            data : data,
            url : url,
            type : "POST",
            success : function(response){
                console.log(response);
                if(response.status == 200){
                    // $('#knfm_delete').modal('hide');
                    $("#kfm_cancel").modal("hide");
                    $("#id_text").html('<b>Success, </b> Berhasil ditolak');
                    $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                        $("#success-alert").alert('close');
                        window.location.reload();
                        //location.reload();
                    });
                }else{
                    // $('#knfm_delete').modal('hide');
                    $("#kfm_cancel").modal("hide");
                    $("#id_text_error").html('<b>Error, </b> '+response.pesan);
                    $("#error-alert").fadeTo(2000, 500).slideUp(500, function(){
                        $("#error-alert").alert('close');
                        window.location.reload();
                        //location.reload();
                    });
                }
                //window.location.reload();
            }
        });

        return false;
    });
</script>
@endsection
