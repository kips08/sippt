@extends('layouts/app')
@section('title','Pemakaian Bahan')
@section('judul_utama','Pemakaian Bahan')
@section('judul_sub','List')

@section('isi')
{{-- <link rel="stylesheet" href="{{url('lte/plugins/select2/css/select2.min.css')}}">
<link rel="stylesheet" href="{{url('lte/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css')}}">
<link rel="stylesheet" href="{{url('lte/plugins/bootstrap4-duallistbox/bootstrap-duallistbox.min.css')}}">  --}}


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
            <h4>Transaksi Bahan</h4>
        </div>

        <div class="card-body">

            {{-- <div class='alert alert-info alert-dismissable' id="success-alert">
                <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
                <div id="id_text"><b>Welcome</b></div>
            </div>

            <div class='alert alert-danger alert-dismissable' id="error-alert">
                <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
                <div id="id_text_error"><b>Welcome</b></div>
            </div> --}}

            <div class="card">
                <div class="card-header">
                    <h4>Persediaan Bahan Kimia</h4>
                </div>
                <div class="card-body">
                    <table class="table table-striped" id="tbl_persediaan_bahan">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Jenis Bahan Kimia</th>
                                <th>Persediaan</th>
                                <th>Satuan</th>
                            </tr>
                        </thead>

                        <tbody>
                        <?php $x=1; ?>
                        @foreach ($daftarPersediaanBahanKimia as $item)
                            <tr>
                                <th>{{$x}}</th>
                                <td>
                                    {{$item->bahasa_pasar}} {{$item->rumus_kimia}}
                                </td>
                                <td>{{$item->jumlah}}</td>
                                <td>{{$item->satuan}}</td>
                            </tr>
                            <?php $x++; ?>
                        @endforeach
                        </tbody>

                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h4>Form Transaksi</h4>
                </div>
                <div class="card-body">
                    <div id="pemakaian">
                        <form id="form_pemakaian" role="form" autocomplete="off">
                            <div class="form-group" id="kredit">
                                <label for="tanggal">Tanggal</label>
                                <div class="input-group date" id="format_tanggal" data-target-input="nearest">
                                    <input name="tanggal" type="text" id="tanggal" class="form-control datetimepicker-input" data-target="#format_tanggal"/>
                                    <div class="input-group-append" data-target="#format_tanggal" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="jenis_transaksi">Jenis Transaksi</label>
                                <select name="jenis_transaksi" id="jenis_transaksi" class="form-control">
                                    <option value="0">Pilih Jenis Transaksi</option>
                                    <option value="penambahan">Penambahan</option>
                                    <option value="pengurangan">Pemakaian</option>
                                </select>
                            </div>

                            <div class="form-group" id="group_penerima">
                                <label for="id_penerima_bahan_kimia">Penerima Bahan Kimia</label>
                                <select name="id_penerima_bahan_kimia" id="id_penerima_bahan_kimia" class="form-control select2">
                                    <?php $i=0; ?>
                                    @foreach ($usersInSatker as $item)
                                        @if ($i == 0)
                                            <option value="0" selected>Pilih Penerima Bahan Kimia</option>
                                            <option value="{{$item->id}}">
                                                {{$item->name}} - {{$item->nama_level}}
                                            </option>
                                        @else
                                            <option value="{{$item->id}}">
                                                {{$item->name}} - {{$item->nama_level}}
                                            </option>
                                        @endif

                                        <?php $i++; ?>
                                    @endforeach
                                </select>
                            </div>

                            {{-- form penambahan bahan kimia --}}
                            <div class="card" id="form_penambahan_bahan_kimia">
                                <div class="card-header">
                                    <b>Bahan Kimia</b>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="id_jenis_bahan_kimia">Jenis Bahan Kimia
                                            <span id="error_lb_jenis_bahan_kimia" class="text-danger" style="display: inline;">
                                            </span>
                                        </label>
                                        <select name="id_jenis_kimia" type="text" class="form-control select2" id="id_bahan_kimia">
                                            <?php $i=0; ?>
                                            @foreach ($daftarBahanKimia as $item)
                                                @if ($i == 0)
                                                    <option value="0" selected>Pilih Bahan Kimia</option>
                                                    <option value="{{$item->id}}">
                                                        {{$item->bahasa_pasar}} - {{$item->rumus_kimia}} - {{$item->ukuran_kemasan}} {{$item->satuan_ukuran_kemasan}}
                                                    </option>
                                                @else
                                                    <option value="{{$item->id}}">
                                                        {{$item->bahasa_pasar}} - {{$item->rumus_kimia}} - {{$item->ukuran_kemasan}} {{$item->satuan_ukuran_kemasan}}
                                                    </option>
                                                @endif

                                                <?php $i++; ?>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label for="jumlah">Jumlah</label>
                                        <input name="jumlah" type="number" class="form-control" id="jumlah">
                                    </div>

                                    <button class="btn btn-success float-right gunakan">
                                        <i class="fa fa-plus"></i> Tambah
                                    </button>
                                </div>
                            </div>

                            {{-- form penggunaan bahan kimia --}}
                            <div class="card" id="form_penggunaan_bahan_kimia">
                                <div class="card-header">
                                    <b>Bahan Kimia</b>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="id_jenis_bahan_kimia">Jenis Bahan Kimia
                                            <span id="error_lb_jenis_bahan_kimia" class="text-danger" style="display: inline;">
                                            </span>
                                        </label>
                                        <select name="id_jenis_kimia" type="text" class="form-control select2" id="id_jenis_kimia">
                                            <?php $i=0; ?>
                                            @foreach ($daftarPersediaanBahanKimia as $item)
                                                @if ($i == 0)
                                                    <option value="0" selected>Pilih Bahan Kimia</option>
                                                    <option value="{{$item->id_jenis_kimia}}">
                                                        {{$item->bahasa_pasar}} - {{$item->rumus_kimia}}
                                                    </option>
                                                @else
                                                    <option value="{{$item->id_jenis_kimia}}">
                                                        {{$item->bahasa_pasar}} - {{$item->rumus_kimia}}
                                                    </option>
                                                @endif

                                                <?php $i++; ?>
                                            @endforeach
                                        </select>
                                    </div>
                                    <script>
                                        $("#id_jenis_kimia").on('change', function(){
                                            var idJenisKimia = $(this).val();
                                            var daftarPersediaanBahanKimia = JSON.parse('<?php echo json_encode($daftarPersediaanBahanKimia); ?>');
                                            console.log(idJenisKimia);
                                            var satuan;

                                            for(var x=0 ; x<daftarPersediaanBahanKimia.length ; x++){
                                                if(daftarPersediaanBahanKimia[x].id_jenis_kimia == idJenisKimia){
                                                    satuan = daftarPersediaanBahanKimia[x].satuan;
                                                    console.log("satuan");
                                                    console.log(satuan);
                                                    break;
                                                }
                                            }

                                            $("#satuan_bahan_pengunaan").text(satuan);
                                        });
                                    </script>

                                    <div class="form-group">
                                        <label for="jumlah">Volume ( <span id="satuan_bahan_pengunaan"></span> )</label>
                                        <input name="jumlah" type="number" class="form-control" id="volume">
                                    </div>

                                    <button class="btn btn-success float-right gunakan">
                                        <i class="fa fa-plus"></i> Tambah
                                    </button>
                                </div>
                            </div>

                            {{-- table penambahan bahan kimia --}}
                            <div class="card" id="table_penambahan_bahan_kimia">
                                <div class="card-header">
                                    <b>Bahan yang ditambahkan</b>
                                </div>
                                <div class="card-body">
                                    <table class="table table-striped" id="tbl_bahan_yang_digunakan">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                {{-- <th>id Transaksi bahan kimia</th>
                                                <th>kode satuan kerja</th>
                                                <th>id jenis kimia</th> --}}
                                                {{-- <th>id Bahan Kimia</th>
                                                <th>id Jenis Bahan Kimia</th> --}}
                                                <th>Bahasa Pasar</th>
                                                <th>Jumlah</th>
                                                <th>Satuan</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody id="tbody_penambahan_bahan_kimia">

                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            {{-- table penggunaan bahan kimia --}}
                            <div class="card" id="table_penggunaan_bahan_kimia">
                                <div class="card-header">
                                    <b>Bahan yang digunakan</b>
                                </div>
                                <div class="card-body">
                                    <table class="table table-striped" id="tbl_bahan_yang_digunakan">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                {{-- <th>id Transaksi bahan kimia</th>
                                                <th>kode satuan kerja</th>
                                                <th>id jenis kimia</th> --}}
                                                {{-- <th>id Bahan Kimia</th>
                                                <th>id Jenis Bahan Kimia</th> --}}
                                                <th>Bahasa Pasar</th>
                                                <th>Jumlah</th>
                                                <th>Satuan</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody id="tbody_penggunaan_bahan_kimia">

                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <button class="btn btn-success float-right submit_bahan">
                                Submit
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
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

    var tanggal = new Date();
    var bulan = tanggal.getMonth() + 1;

    console.log(JSON.parse('<?php echo json_encode($daftarBahanKimia); ?>'));

    $("#tanggal").val(tanggal.getFullYear()+"-"+bulan+"-"+tanggal.getDate());

    $("#tbl_persediaan_bahan").DataTable({
        "lengthMenu" : [5,10],
        "pageLength" : 5
    });

    $('.select2').select2();
    $("#group_penerima").hide();
    $("#success-alert").hide();
    $("#error-alert").hide();

    $("#form_penambahan_bahan_kimia").hide();
    $("#table_penambahan_bahan_kimia").hide();


    $("#form_penggunaan_bahan_kimia").hide();
    $("#table_penggunaan_bahan_kimia").hide();


    //format tanggal
    $('#format_tanggal').datetimepicker({
        format: 'YYYY-MM-DD',
    });

    $("#jenis_transaksi").on('change', function(){
        console.log($(this).val());
        if($(this).val() == "pengurangan"){
            $(".row_bahan_digunakan").remove();
            $("#form_penambahan_bahan_kimia").hide();
            $("#table_penambahan_bahan_kimia").hide();
            $("#form_penggunaan_bahan_kimia").show();
            $("#table_penggunaan_bahan_kimia").show();
            listData = [];
            $("#group_penerima").show();
        }else if($(this).val() == "penambahan"){
            $(".row_bahan_digunakan").remove();
            listData = [];
            $("#group_penerima").hide();
            $("#id_penerima_bahan_kimia").val("0");
            $("#id_penerima_bahan_kimia").select2().trigger('change');
            $("#form_penambahan_bahan_kimia").show();
            $("#table_penambahan_bahan_kimia").show();
            $("#form_penggunaan_bahan_kimia").hide();
            $("#table_penggunaan_bahan_kimia").hide();
        }else{
            $("#group_penerima").hide();
            $("#id_penerima_bahan_kimia").val("0");
            $("#id_penerima_bahan_kimia").select2().trigger('change');
            $("#form_penambahan_bahan_kimia").hide();
            $("#form_penggunaan_bahan_kimia").hide();
            $("#table_penambahan_bahan_kimia").hide();
            $("#table_penggunaan_bahan_kimia").hide();
        }
    });

    //array untuk menampung daftar penambahan atau penggunaan bahan kimia
    var listData = [];
    $(".gunakan").click(function(){

        var jenisTransaksi = $("#jenis_transaksi").val();
        if(jenisTransaksi == "penambahan"){
            console.log("penambahan");
            var jumlah = $("#jumlah").val();
            var idBahanKimia = $("#id_bahan_kimia").val();
            if(idBahanKimia == "0"){
                $("#pesan_error").text("Pilih bahan kimia");
                $("#modal_error").modal("show");
            }else if(jumlah == "" || jumlah == 0 || jumlah == " "){
                $("#pesan_error").text("Jumlah tidak boleh kosong");
                $("#modal_error").modal("show");
                return false
            }else{
                jenisTransaksiPenambahan();
            }
        }else if(jenisTransaksi == "pengurangan"){
            console.log("pengurangan");
            var volume = $("#volume").val();
            var idJenisKimia = $("#id_jenis_kimia").val();

            if(idJenisKimia == "0"){
                $("#pesan_error").text("Pilih jenis kimia");
                $("#modal_error").modal("show");
            }else if(volume == "" ||volume == 0 || volume == " "){
                $("#pesan_error").text("Volume tidak boleh kosong");
                $("#modal_error").modal("show");
                return false
            }else{
                jenisTransaksiPenggunaan();
            }
        }

        return false;
    });

    $(".submit_bahan").click(function(){
        var jenisTransaksi = $("#jenis_transaksi").val();
        var tanggal = $("#tanggal").val();
        console.log(tanggal);
        var idPenerimaBahanKimia = $("#id_penerima_bahan_kimia").val();
        console.log(idPenerimaBahanKimia);
        // var listBahanJsonString = JSON.stringify(listData);
        // var listBahanJson = JSON.parse(listBahanJsonString)
        //console.log(listBahanJsonString);

        if(jenisTransaksi == "pengurangan"){
            if(idPenerimaBahanKimia == "0"){
                $("#pesan_error").text("Penerima bahan kimia harus dipilih");
                $("#modal_error").modal('show');
                return false;
            }else if(listData.length == 0){
                $("#pesan_error").text("Pilih salah satu jenis bahan kimia");
                $("#modal_error").modal('show');
                return false;
            }
        }

        if(jenisTransaksi == "penambahan"){
            if(listData.length == 0){
                $("#pesan_error").text("Pilih salah satu jenis bahan kimia");
                $("#modal_error").modal('show');
                return false;
            }
        }

        var dataJson = {
            jenis_transaksi : jenisTransaksi,
            tanggal : tanggal,
            id_penerima_bahan : idPenerimaBahanKimia,
            listBahan : listData,
            _token : "{{ csrf_token() }}"
        };

        console.log(dataJson);

        //var url = "{{ url('pemakaian_bahan/create') }}";
        var url = "{{ url('pemakaian_bahan/createv2') }}";

        $.ajax({
            data:dataJson,
            url:url,
            type:"POST",
            success : function(response){
                console.log(response);
                if(response.status == 200){
                    $("#pesan_berhasil").text(response.pesan);
                    $("#modal_berhasil").modal("show");
                    setTimeout(
                        () => {
                            window.location.reload();
                        },
                        2000
                    )
                }else{
                    $("#pesan_error").text(response.pesan);
                    $("#modal_error").modal("show");
                    setTimeout(
                        () => {
                            window.location.reload();
                        },
                        2000
                    )
                }
            }
        })

        return false;
    });


</script>

<script>
    //fungsi jenis transaksi penambahan
    function jenisTransaksiPenambahan(){
        var idBahanKimia = $("#id_bahan_kimia").val();
        var jumlah = $("#jumlah").val();

        //daftar bahan kimia
        var daftarBahanKimia = JSON.parse('<?php echo json_encode($daftarBahanKimia); ?>');
        console.log(daftarBahanKimia);

        //mecari id jenis Kimia
        for(var i=0; i<daftarBahanKimia.length ; i++){
            console.log("loop ke - "+i);
            //cocokan id
            if(idBahanKimia == daftarBahanKimia[i].id){
                //set data
                var totalJumlah = parseInt(jumlah) * daftarBahanKimia[i].ukuran_kemasan;
                var data = {
                    id_bahan_kimia : daftarBahanKimia[i].id,
                    id_jenis_bahan_kimia : daftarBahanKimia[i].id_jenis_bahan_kimia,
                    nama_bahan_kimia : daftarBahanKimia[i].bahasa_pasar,
                    jumlah : totalJumlah,
                    satuan : daftarBahanKimia[i].satuan_ukuran_kemasan
                };

                console.log("data : ");
                console.log(data);

                //cek jumlah data
                console.log("count : ");
                console.log(listData.length);

                //penambahan data
                listData[listData.length] = data;

                break;
            }
        }

        console.log(listData);

        //hapus row bahan yang digunakan
        $(".row_bahan_digunakan").remove();

        //tampilkan di table bahan yang digunakan
        for(var x=0; x<listData.length ; x++){
            console.log("id_bahan_kimia ="+listData[x]['id_bahan_kimia']);
            console.log("id_jenis_bahan_kimia = "+listData[x]['id_jenis_bahan_kimia']);
            console.log("nama kimia = "+listData[x]['nama_bahan_kimia']);
            console.log("jumlah = "+listData[x]['jumlah']);
            console.log("satuan = "+listData[x]['satuan']);
            console.log("");

            var nomer = x+1;

            $("#tbody_penambahan_bahan_kimia")
            .append(
                "<tr class='row_bahan_digunakan'>"+
                    "<th>"+ nomer +"</th>"+
                    // "<td>"+ listData[x]['id_bahan_kimia'] +"</td>"+
                    // "<td>"+ listData[x]['id_jenis_bahan_kimia'] +"</td>"+
                    "<td>"+ listData[x]['nama_bahan_kimia'] +"</td>"+
                    "<td>"+ listData[x]['jumlah'] +"</td>"+
                    "<td>"+ listData[x]['satuan'] +"</td>"+
                    "<td><a class='btn btn-danger btn-xs text-light' id='"+x+"' onclick='deleteItemPenambahan("+x+")'>"+
                            "<i class='fa fa-trash-o'></i> hapus"+
                        "</a>"+
                    "</td>"+
                "</tr>"
            );

        }
        return false;
    }
</script>

<script>
    //fungsi jenis transaksi penggunaan
    function jenisTransaksiPenggunaan(){
        var idJenisKimia = $("#id_jenis_kimia").val();
        var jumlah = $("#volume").val();

        //daftar bahan kimia
        // var daftarBahanKimia = JSON.parse('<?php echo json_encode($daftarBahanKimia); ?>');
        // console.log(daftarBahanKimia);
        var daftarPersediaanBahanKimia = JSON.parse('<?php echo json_encode($daftarPersediaanBahanKimia); ?>');
        console.log(daftarPersediaanBahanKimia);

        for(var x=0 ; x<daftarPersediaanBahanKimia.length ; x++){
            //cek id jenis bahan kimia
            if(idJenisKimia == daftarPersediaanBahanKimia[x].id_jenis_kimia){
                //cek persediaan jumlah bahan
                if(jumlah > daftarPersediaanBahanKimia[x].jumlah){
                    $("#pesan_error").text("Jumlah bahan melanpaui persediaan");
                    $("#modal_error").modal("show");
                    break;
                }else{
                    //jika list data tidak kosong
                    if(listData.length != 0){
                        //cek pemakaian bahan kimia
                        var cek = "";
                        for(var y = 0 ; y < listData.length ; y++){
                            console.log("liat data : "+y);
                            console.log("id bahan kimia");
                            console.log(listData[y]['id_jenis_bahan_kimia']);
                            if(listData[y]['id_jenis_bahan_kimia'] == idJenisKimia){
                                cek = "ada";
                                break;
                            }else{
                                cek = "tidak";
                            }
                        }

                        if(cek == "ada"){
                            $("#pesan_error").text("Tidak bisa ditmabahkan, bahan telah digunakan");
                            $("#modal_error").modal("show");
                        }else if(cek == "tidak"){
                            //set data
                            var data = {
                                id_bahan_kimia : 0,
                                id_jenis_bahan_kimia : daftarPersediaanBahanKimia[x].id_jenis_kimia,
                                nama_bahan_kimia : daftarPersediaanBahanKimia[x].bahasa_pasar,
                                jumlah : jumlah,
                                satuan : daftarPersediaanBahanKimia[x].satuan
                            };

                            console.log("data : ");
                            console.log(data);

                            //cek jumlah data
                            console.log("count : ");
                            console.log(listData.length);

                            //penambahan data
                            listData[listData.length] = data;
                        }
                    }else{
                        //set data
                        var data = {
                            id_bahan_kimia : 0,
                            id_jenis_bahan_kimia : daftarPersediaanBahanKimia[x].id_jenis_kimia,
                            nama_bahan_kimia : daftarPersediaanBahanKimia[x].bahasa_pasar,
                            jumlah : jumlah,
                            satuan : daftarPersediaanBahanKimia[x].satuan
                        };

                        console.log("data : ");
                        console.log(data);

                        //cek jumlah data
                        console.log("count : ");
                        console.log(listData.length);

                        //penambahan data
                        listData[listData.length] = data;
                        break;
                    }

                    break;
                }

            }
        }

        console.log(listData);

        //hapus row bahan yang digunakan
        $(".row_bahan_digunakan").remove();

        //tampilkan di table bahan yang digunakan
        for(var x=0; x<listData.length ; x++){
            console.log("id_bahan_kimia ="+listData[x]['id_bahan_kimia']);
            console.log("id_jenis_bahan_kimia = "+listData[x]['id_jenis_bahan_kimia']);
            console.log("nama kimia = "+listData[x]['nama_bahan_kimia']);
            console.log("jumlah = "+listData[x]['jumlah']);
            console.log("satuan = "+listData[x]['satuan']);
            console.log("");

            var nomer = x+1;

            $("#tbody_penggunaan_bahan_kimia")
            .append(
                "<tr class='row_bahan_digunakan'>"+
                    "<th>"+ nomer +"</th>"+
                    // "<td>"+ listData[x]['id_bahan_kimia'] +"</td>"+
                    // "<td>"+ listData[x]['id_jenis_bahan_kimia'] +"</td>"+
                    "<td>"+ listData[x]['nama_bahan_kimia'] +"</td>"+
                    "<td>"+ listData[x]['jumlah'] +"</td>"+
                    "<td>"+ listData[x]['satuan'] +"</td>"+
                    "<td><a class='btn btn-danger btn-xs text-light' id='"+x+"' onclick='deleteItemPenambahanV2("+x+")'>"+
                            "<i class='fa fa-trash-o'></i> hapus"+
                        "</a>"+
                    "</td>"+
                "</tr>"
            );

        }

        return false;
    }
</script>

<script>
//delete item bahan yang digunakan
function deleteItemPenambahan(index){
    console.log(index);
    //console.log(listData.toString());
    listData.splice(index,1);

    var newListData = [];
    for(var x=0; x<listData.length ; x++){
        console.log("index ke :");
        console.log(x);
        newListData[x] = listData[x];
    }

    listData = newListData;

    //hapus row bahan yang digunakan
    $(".row_bahan_digunakan").remove();

    //tampilkan di table bahan yang digunakan
    for(var x=0; x<listData.length ; x++){
        console.log("id_bahan_kimia ="+listData[x]['id_bahan_kimia']);
        console.log("id_jenis_bahan_kimia = "+listData[x]['id_jenis_bahan_kimia']);
        console.log("nama kimia = "+listData[x]['nama_bahan_kimia']);
        console.log("jumlah = "+listData[x]['jumlah']);
        console.log("satuan = "+listData[x]['satuan']);
        console.log("");

        var nomer = x+1;

        $("#tbody_penambahan_bahan_kimia")
        .append(
            "<tr class='row_bahan_digunakan'>"+
                "<th>"+ nomer +"</th>"+
                // "<td>"+ listData[x]['id_bahan_kimia'] +"</td>"+
                // "<td>"+ listData[x]['id_jenis_bahan_kimia'] +"</td>"+
                "<td>"+ listData[x]['nama_bahan_kimia'] +"</td>"+
                "<td>"+ listData[x]['jumlah'] +"</td>"+
                "<td>"+ listData[x]['satuan'] +"</td>"+
                "<td><a class='btn btn-danger btn-xs text-light' id='"+x+"' onclick='deleteItemPenambahan("+x+")'>"+
                        "<i class='fa fa-trash-o'></i> hapus"+
                    "</a>"+
                "</td>"+
            "</tr>"
        );

    }

    return false;
}
</script>

<script>
    //delete item bahan yang digunakan
    function deleteItemPenambahanV2(index){
        console.log(index);
        //console.log(listData.toString());
        listData.splice(index,1);

        var newListData = [];
        for(var x=0; x<listData.length ; x++){
            console.log("index ke :");
            console.log(x);
            newListData[x] = listData[x];
        }

        listData = newListData;

        //hapus row bahan yang digunakan
        $(".row_bahan_digunakan").remove();

        //tampilkan di table bahan yang digunakan
        for(var x=0; x<listData.length ; x++){
            console.log("id_bahan_kimia ="+listData[x]['id_bahan_kimia']);
            console.log("id_jenis_bahan_kimia = "+listData[x]['id_jenis_bahan_kimia']);
            console.log("nama kimia = "+listData[x]['nama_bahan_kimia']);
            console.log("jumlah = "+listData[x]['jumlah']);
            console.log("satuan = "+listData[x]['satuan']);
            console.log("");

            var nomer = x+1;

            $("#tbody_penggunaan_bahan_kimia")
            .append(
                "<tr class='row_bahan_digunakan'>"+
                    "<th>"+ nomer +"</th>"+
                    // "<td>"+ listData[x]['id_bahan_kimia'] +"</td>"+
                    // "<td>"+ listData[x]['id_jenis_bahan_kimia'] +"</td>"+
                    "<td>"+ listData[x]['nama_bahan_kimia'] +"</td>"+
                    "<td>"+ listData[x]['jumlah'] +"</td>"+
                    "<td>"+ listData[x]['satuan'] +"</td>"+
                    "<td><a class='btn btn-danger btn-xs text-light' id='"+x+"' onclick='deleteItemPenambahan("+x+")'>"+
                            "<i class='fa fa-trash-o'></i> hapus"+
                        "</a>"+
                    "</td>"+
                "</tr>"
            );

        }

        return false;
    }
    </script>

@endsection
