@extends('layouts/app')
@section('title','transaksi Bahan Kimia')
@section('judul_utama','transaksi bahan Kimia')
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

{{-- set tanggal --}}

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
            <button class="btn btn-success show_form_tambah">
                <i class="fa fa-plus"></i> Tambah Transaksi
            </button>
        </div>
        <div class="card-body">

            <div class='alert alert-info alert-dismissable' id="success-alert">
                <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
                <div id="id_text"><b>Welcome</b></div>
            </div>

            <div class='alert alert-danger alert-dismissable' id="error-alert">
                <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
                <div id="id_text_error"><b>Welcome</b></div>
            </div>

            <table class="table table-striped" id="tbl_transaksi_bahan">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Satuan Kerja</th>
                        <th>Jenis Bahan Kimia</th>
                        <th>Tanggal</th>
                        <th>Jenis Transaksi</th>
                        <th>Jumlah</th>
                        <th>Saldo</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                <?php $x=1; ?>
                @foreach ($transaksi as $item)
                    <tr>
                        <th>{{$x}}</th>
                        <td>{{$item->kode_satuan_kerja}}</td>
                        <td>
                            @foreach ($daftarJenisBahanKimia as $itemJenisKimia)
                                @if($item->id_jenis_kimia == $itemJenisKimia->id)
                                    {{$itemJenisKimia->bahasa_kimia}} - {{$itemJenisKimia->rumus_kimia}}
                                @endif
                            @endforeach
                        </td>
                        <td>{{$item->tanggal}}</td>
                        <td>{{$item->jenis_transaksi}}</td>
                        <td>{{$item->jumlah}}</td>
                        <td>{{$item->saldo}}</td>
                        <td>
                            <button id="{{$item}}" class="bt btn-warning btn-xs show_form_edit">
                                <i class="fa fa-edit"></i> Edit
                            </button>
                            <button id="{{$item->id}}" class="btn btn-xs btn-danger show_knfrm_delete" style="color: white; display: inline;">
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

    <!-- Modal tambah Transaksi -->
    <div class="modal fade" id="tambah_transaksi" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Tambah Transaksi</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>
            <div class="modal-body">
                <form role="form" id="form_tambah" autocomplete="off">
                    {{ csrf_field() }}

                    <div class="form-group" id="kredit">
                        <label for="tanggal">Tanggal</label>
                        <input name="tanggal" type="date" class="form-control" id="tanggal">
                    </div>

                    <div class="form-group">
                        <label for="id_jenis_bahan_kimia">Jenis Bahan Kimia
                            <span id="error_lb_jenis_bahan_kimia" class="text-danger" style="display: inline;">
                            </span>
                        </label>
                        <select name="id_jenis_kimia" type="text" class="form-control" data-select2-id="1" id="id_bahan_kimia">
                            <?php $i=0; ?>
                            @foreach ($daftarJenisBahanKimia as $item)
                                @if ($i == 0)
                                    <option value="0" selected>Pilih bahan kimia</option>
                                    <option value="{{$item->id}}">
                                        {{$item->bahasa_kimia}} - {{$item->rumus_kimia}}
                                    </option>
                                @else
                                    <option value="{{$item->id}}">
                                        {{$item->bahasa_kimia}} - {{$item->rumus_kimia}}
                                    </option>
                                @endif

                                <?php $i++; ?>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="jenis_transaksi">Jenis Transaksi</label>
                        <select name="jenis_transaksi" id="jenis_transaksi" class="form-control">
                            <option value="0">Pilih jenis Transaksi</option>
                            <option value="penambahan">Penambahan</option>
                            <option value="pengurangan">Pengurangan</option>
                        </select>
                    </div>

                    <div class="form-group" id="kredit">
                      <label for="jumlah">Jumlah (ml)</label>
                      <input name="jumlah" type="number" class="form-control" id="jumlah">
                    </div>
                    <div class="form-group" id="group_penerima">
                        <label for="id_penerima_bahan_kimia">Penerima Penerima Bahan Kimia</label>
                        <select name="id_penerima_bahan_kimia" id="id_penerima_bahan_kimia" class="form-control select2">
                            <?php $i=0; ?>
                            @foreach ($usersInSatker as $item)
                                @if ($i == 0)
                                    <option value="0" selected>Pilih penerima bahan kimia</option>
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

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <a href="#"><button class="btn btn-primary simpan">Simpan</button></a>
                </form>
            </div>
        </div>
        </div>
    </div>

    <!-- modal confir delete transaksi-->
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
              <input type="hidden" id="id_transaksi">
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-danger" data-dismiss="modal">Tidak</button>
              <button type="button" class="btn btn-success action_delete">Ya</button>
            </div>
          </div>
        </div>
    </div>

    <!-- Modal edit Transaksi -->
    <div class="modal fade" id="edit_transaksi" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Edit Transaksi</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>
            <div class="modal-body">
                <form role="form" id="form_edit" autocomplete="off">
                    {{ csrf_field() }}

                    <input name="id" id="edit_id_transaksi" type="hidden">

                    <div class="form-group" id="kredit">
                        <label for="edit_tanggal">Tanggal</label>
                        <input name="tanggal" type="date" class="form-control" id="edit_tanggal" readonly>
                    </div>

                    <div class="form-group">
                        <label for="edit_id_jenis_bahan_kimia">Jenis Bahan Kimia
                            <span id="edit_error_lb_jenis_bahan_kimia" class="text-danger" style="display: inline;">
                            </span>
                        </label>
                        <select name="id_jenis_kimia" type="text" class="form-control" data-select2-id="1" id="edit_id_jenis_kimia" disabled>
                            <?php $i=0; ?>
                            @foreach ($daftarJenisBahanKimia as $item)
                                @if ($i == 0)
                                    <option value="0" selected>Pilih bahan kimia</option>
                                    <option value="{{$item->id}}">
                                        {{$item->bahasa_kimia}} - {{$item->rumus_kimia}}
                                    </option>
                                @else
                                    <option value="{{$item->id}}">
                                        {{$item->bahasa_kimia}} - {{$item->rumus_kimia}}
                                    </option>
                                @endif

                                <?php $i++; ?>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="edit_jenis_transaksi">Jenis Transaksi</label>
                        <select name="jenis_transaksi" id="edit_jenis_transaksi" class="form-control">
                            <option value="0">Pilih jenis Transaksi</option>
                            <option value="penambahan">Penambahan</option>
                            <option value="pengurangan">Pengurangan</option>
                        </select>
                    </div>

                    <div class="form-group" id="kredit">
                      <label for="edit_jumlah">Jumlah (ml)</label>
                      <input name="jumlah" type="number" class="form-control" id="edit_jumlah">
                    </div>
                    <div class="form-group" id="group_edit_penerima">
                        <label for="edit_id_penerima_bahan_kimia">Penerima Penerima Bahan Kimia</label>
                        <select name="id_penerima_bahan_kimia" id="edit_id_penerima_bahan_kimia" class="form-control select2">
                            <?php $i=0; ?>
                            @foreach ($usersInSatker as $item)
                                @if ($i == 0)
                                    <option value="0" selected>Pilih penerima bahan kimia</option>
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

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <a href="#"><button class="btn btn-primary action_edit">Simpan</button></a>
                </form>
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
    var tanggal = new Date();
    var bulan = tanggal.getMonth() + 1;

    $("#tanggal").val(tanggal.getFullYear()+"-"+bulan+"-"+tanggal.getDate());

    $(".select2").select2();

    $("#success-alert").hide();
    $("#error-alert").hide();
    $("#tbl_transaksi_bahan").dataTable();
    $("#group_penerima").hide();
    $("#group_edit_penerima").hide();

    $(".show_form_tambah").click(function(){
        $("#tambah_transaksi").modal('show');
    });

    $("#jenis_transaksi").on('change', function(){
        console.log($(this).val());
        if($(this).val() == "pengurangan"){
            $("#group_penerima").show();
        }else if($(this).val() == "penambahan"){
            $("#group_penerima").hide();
        }else{
            $("#group_penerima").hide();
        }
    });

    $('.simpan').click(function(){

        var data = $("#form_tambah").serialize();
        var url = "{{ url('transaksi_bahan/create') }}";

        console.log(data);
        console.log("simpan");

        $.ajax({
            data:data,
            url:url,
            type:"POST",
            success : function(response){
                console.log(response)
                if(response.status == 200){
                    $('#tambah_transaksi').modal('hide');
                    $("#id_text").html('<b>Success, </b> Data telah disimpan');
                    $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                        $("#success-alert").alert('close');
                        window.location.reload();
                        //location.reload();
                    });
                }else{
                    $('#tambah_transaksi').modal('hide');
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
    })

    //show modal confir delete
    $("#tbl_transaksi_bahan").on('click',".show_knfrm_delete",function(){
        var idTransaksi = $(this).attr("id");
        $("#id_transaksi").val(idTransaksi);

        $("#knfm_delete").modal("show");
    });

    // $(".show_knfrm_delete").click(function(){
    //     var idTransaksi = $(this).attr("id");
    //     $("#id_transaksi").val(idTransaksi);

    //     $("#knfm_delete").modal("show");
    // });

    $(".action_delete").click(function(){
        var idTransaksi = $("#id_transaksi").val();
        var url = "{{ url('transaksi_bahan/delete') }}";
        console.log(idTransaksi);

        $.ajax({
            data:{id:idTransaksi, _token: "{{ csrf_token() }}"},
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

    //show modal edit
    $("#tbl_transaksi_bahan").on("click", ".show_form_edit", function() {
        // var href = $(this).attr('href');
        // $( ".modal-body" ).load( href );
        var dataJson = JSON.parse($(this).attr("id"));

        $("#edit_tanggal").val(dataJson.tanggal);
        $("#edit_id_transaksi").val(dataJson.id);
        $("#edit_id_jenis_kimia").val(dataJson.id_jenis_kimia);
        $("#edit_jenis_transaksi").val(dataJson.jenis_transaksi);
        $("#edit_jumlah").val(dataJson.jumlah);

        if(dataJson.jenis_transaksi == "penambahan"){
            $("#edit_id_penerima_bahan_kimia").val("0");
            $("#group_edit_penerima").hide();
        }else if(dataJson.jenis_transaksi == "pengurangan"){
            $("#edit_id_penerima_bahan_kimia").val(dataJson.id_petugas_penerima);
            $("#edit_id_penerima_bahan_kimia").select2().trigger('change');
            $("#group_edit_penerima").show();
        }else{
            $("#edit_id_penerima_bahan_kimia").val("0");
            $("#group_edit_penerima").hide();
        }
        $('#edit_transaksi').modal('show') //<-- you should use show in this situation
    });

    // $(".show_form_edit").click(function(){
    //     var dataJson = JSON.parse($(this).attr("id"));
    //     //console.log(dataJson.id);

    //     // if(dataJson.jenis_transaksi == "penambahan"){
    //     //     $("#group_edit_penerima").show();
    //     // }else{
    //     //     $("#group_edit_penerima").hide();
    //     // }

    //     $("#edit_tanggal").val(dataJson.tanggal);
    //     $("#edit_id_transaksi").val(dataJson.id);
    //     $("#edit_id_jenis_kimia").val(dataJson.id_jenis_kimia);
    //     $("#edit_jenis_transaksi").val(dataJson.jenis_transaksi);
    //     $("#edit_jumlah").val(dataJson.jumlah);

    //     if(dataJson.jenis_transaksi == "penambahan"){
    //         $("#edit_id_penerima_bahan_kimia").val("0");
    //         $("#group_edit_penerima").hide();
    //     }else if(dataJson.jenis_transaksi == "pengurangan"){
    //         $("#edit_id_penerima_bahan_kimia").val(dataJson.id_petugas_penerima);
    //         $("#edit_id_penerima_bahan_kimia").select2().trigger('change');
    //         $("#group_edit_penerima").show();
    //     }else{
    //         $("#edit_id_penerima_bahan_kimia").val("0");
    //         $("#group_edit_penerima").hide();
    //     }

    //     $("#edit_transaksi").modal("show");
    // })

    $("#edit_jenis_transaksi").on('change', function(){
        console.log($(this).val());
        if($(this).val() == "pengurangan"){
            $("#group_edit_penerima").show();
        }else if($(this).val() == "penambahan"){
            $("#edit_id_penerima_bahan_kimia").val("0");
            $("#group_edit_penerima").hide();
        }else{
            $("#edit_id_penerima_bahan_kimia").val("0");
            $("#group_edit_penerima").hide();
        }
    });

    $(".action_edit").click(function(response){

        var dataForm = $("#form_edit").serialize();
        var url = "{{ url('transaksi_bahan/edit') }}";
        console.log("edit");
        console.log(dataForm);

        $.ajax({
            data:dataForm,
            url:url,
            type:"POST",
            success:function(response){
                console.log(response)
                if(response.status == 200){
                    $('#edit_transaksi').modal('hide');
                    $("#id_text").html('<b>Success, </b> Data telah diupdate');
                    $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                        $("#success-alert").alert('close');
                        window.location.reload();
                        //location.reload();
                    });
                }else{
                    $('#edit_transaksi').modal('hide');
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
    })


</script>
@endsection
