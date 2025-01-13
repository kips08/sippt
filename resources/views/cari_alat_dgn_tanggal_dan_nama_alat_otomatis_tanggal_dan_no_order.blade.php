@extends('layouts/app')
@section('title','Cari Alat dengan tanggal dan nama alat')
@section('judul_utama','Cari Alat dengan tanggal dan nama alat')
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
        </div>
        <div class="card-body">
            <div class="card">
                <div class="card-header">
                    <h4>Cari Alat</h4>

                    <div class="row" style="margin-top: 10px;">
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label>Tanggal Awal</label>
                                <input name="tanggal_awal" type="date" id="input_tanggal_awal" class="form-control cari_ketersediaan_alat" />
                                {{-- {{$tanggalAwal}} --}}
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label>Tanggal Akhir</label>
                                <input name="tanggal_awal" type="date" id="input_tanggal_akhir" class="form-control cari_ketersediaan_alat" />
                                {{-- {{$tanggalAkhir}} --}}
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label for="id_jenis_alat">Pilih Alat</label>
                                <select name="id_jenis_alat" class="select2 form-control cari_ketersediaan_alat" id="id_jenis_alat">
                                    <?php $x=0; ?>
                                    @foreach ($jenisAlat as $jAlat)
                                        @if ($x == 0)
                                            <option value="0">Pilih Jenis Alat</option>
                                            <option value="{{$jAlat->id}}">{{$jAlat->nama}}</option>
                                        @else
                                            <option value="{{$jAlat->id}}">{{$jAlat->nama}}</option>
                                        @endif
                                        <?php $x++; ?>
                                    @endforeach
                                </select>
                            </div>
                            <button class="btn btn-xs btn-primary" id="cari" style="display: none;">
                                Cari
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">

                    <table class="table" id="alat_tersedia">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Gambar</th>
                                <th>Nama</th>
                                <th>Merek</th>
                                <th>Tipe</th>
                                <th>Range Ukur</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-2">
                            <b>Rekomendasi Alat</b>
                        </div>
                        <div class="col-lg-9">
                            <input class="form-control" id="rekomendasi" value="{{$rekomendasi_alat}}" />
                        </div>
                        <div class="col-lg-1">
                            <button class="btn btn-success submit_rekomendasi">
                                Submit
                            </button>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-12" style="margin-top: 10px;">
                            <button class="btn btn-success back">
                                Ringkasan Order <i class="fa fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>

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
    $("#alat_tersedia").DataTable({
        "lengthMenu" : [5,10],
        "pageLength" : 5,
    });
    $(".select2").select2();

    $(".cari_ketersediaan_alat").on("change", function(){
        cariAlat();
        // console.log($(this).val());
        // var tanggalAwal = $("#input_tanggal_awal").val();
        // var tanggalAkhir = $("#input_tanggal_akhir").val();
        // var idJenisAlat = $("#id_jenis_alat").val();

        // if(tanggalAwal != "" && tanggalAkhir != ""){
        //     console.log("tanggal awal : "+tanggalAwal);
        //     console.log("tanggal akhir : "+tanggalAkhir);
        //     console.log("tanggal id jenis Alat : "+idJenisAlat);

        //     var data = {
        //         tanggal_awal : tanggalAwal,
        //         tanggal_akhir : tanggalAkhir,
        //         id_jenis_alat : idJenisAlat,
        //         _token : "{{ csrf_token() }}"
        //     };
        //     var url = "{{ url('cari_alat/tanggal/get_ketersediaan') }}";

        //     $.ajax({
        //         data : data,
        //         url : url,
        //         type : "POST",
        //         success : function(response){
        //             console.log(response)

        //             $('#alat_tersedia').DataTable().clear().draw();
        //             console.log("masukan row");
        //             var listAlat = response.data;
        //             for(var x=0; x<listAlat.length ; x++){
        //                 var nomer = x+1;

        //                 $('#alat_tersedia').dataTable().fnAddData([
        //                     nomer,
        //                     "<img src='"+window.location.origin+""+listAlat[x].gambar+"' style='width: 45px; height: 45px;'/>",
        //                     listAlat[x].nama,
        //                     listAlat[x].merek,
        //                     listAlat[x].tipe,
        //                     listAlat[x].range_ukur
        //                 ]);
        //                 nomer++;
        //             }

        //         }
        //     });

        //     return false;
        // }

        // return false;

    });


    //set tanggal awal dan akhir
    // document.getElementById("input_tanggal_awal").value = "{{$tanggalAwal}}";
    // document.getElementById("input_tanggal_akhir").value = "{{$tanggalAkhir}}";
    var tanggalAwal = '<?php echo $tanggalAwal; ?>';
    var tanggalAkhir = '<?php echo $tanggalAkhir; ?>';
    console.log(tanggalAwal);
    $("#input_tanggal_awal").val(tanggalAwal);
    $("#input_tanggal_akhir").val(tanggalAkhir);

    $("#cari").click(function(){
        cariAlat();
        return false;
    });

</script>

<script>
    function cariAlat(){
        //console.log($(this).val());
        var tanggalAwal = $("#input_tanggal_awal").val();
        var tanggalAkhir = $("#input_tanggal_akhir").val();
        var idJenisAlat = $("#id_jenis_alat").val();

        if(tanggalAwal != "" && tanggalAkhir != ""){
            console.log("tanggal awal : "+tanggalAwal);
            console.log("tanggal akhir : "+tanggalAkhir);
            console.log("tanggal id jenis Alat : "+idJenisAlat);

            var data = {
                tanggal_awal : tanggalAwal,
                tanggal_akhir : tanggalAkhir,
                id_jenis_alat : idJenisAlat,
                _token : "{{ csrf_token() }}"
            };
            var url = "{{ url('cari_alat/tanggal/get_ketersediaan/order') }}";

            $.ajax({
                data : data,
                url : url,
                type : "POST",
                success : function(response){
                    console.log(response)

                    $('#alat_tersedia').DataTable().clear().draw();
                    console.log("masukan row");
                    var listAlat = response.data;
                    for(var x=0; x<listAlat.length ; x++){
                        var nomer = x+1;

                        $('#alat_tersedia').dataTable().fnAddData([
                            nomer,
                            "<img src='"+"{{url('')}}"+listAlat[x].gambar+"' style='width: 45px; height: 45px;'/>",
                            listAlat[x].nama,
                            listAlat[x].merek,
                            listAlat[x].tipe,
                            listAlat[x].range_ukur
                        ]);
                        nomer++;
                    }

                }
            });

            return false;
        }

        return false;
    }

    $("#cari").click();

    $(".submit_rekomendasi").click(function(){

        //var url = "/pengajuan/updateRekomendasiAlat";
		var url = "{{ URL('pengajuan/updateRekomendasiAlat') }}";
        var data = {
            id_pengajuan : '<?php echo $id_pengajuan; ?>',
            rekomendasi : $("#rekomendasi").val(),
            _token : "{{ csrf_token() }}"
        }

        console.log(data);

        $.ajax({
            data : data,
            url : url,
            type : "POST",
            success : function(response){
                console.log(response);
                window.location.reload();
            }
        })

        return false;
    });

    $(".back").click(function(){

        window.location = "{{url('')}}"+"/DataPengajuan/view/"+'<?php echo $id_pengajuan; ?>';

        return false;
    });
</script>
@endsection
