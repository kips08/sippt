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
            <h4>Bahan Kimia</h4>

            <button class="btn btn-success show_form_tambah" style="margin-top: 10px;">
                <i class="fa fa-plus"></i> Tambah Bahan Kimia
            </button>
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

            <table class="table table-striped" id="tbl_bahan_kimia">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Ketegori Bahan Kimia</th>
                        <th>Jenis Kemasan</th>
                        <th>Ukuran Kemasan</th>
                        <th>Satuan Ukuran Kemasan</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                <?php $x=1; ?>
                @foreach ($listBahanKimia as $item)
                    <tr>
                        <th>{{$x}}</th>
                        <td>
                            @foreach ($listJenisBahanKimia as $itemJenisKimia)
                                @if($item->id_jenis_bahan_kimia == $itemJenisKimia->id)
                                    {{$itemJenisKimia->bahasa_pasar}} - {{$itemJenisKimia->rumus_kimia}}
                                    @break
                                @endif
                            @endforeach
                        </td>
                        <td>{{$item->jenis_kemasan}}</td>
                        <td>{{$item->ukuran_kemasan}}</td>
                        <td>{{$item->satuan_ukuran_kemasan}}</td>
                        <td>
                            <button id="{{$item}}" class="bt btn-warning btn-xs show_form_edit">
                                <i class="fa fa-edit"></i> Edit
                            </button>
                            <button id="{{$item->id}}" class="btn btn-xs btn-danger confir_delete" style="color: white;">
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

    <!-- Modal tambah bahan kimia-->
    <div class="modal fade" id="tambah_bahan_kimia" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Tambah Bahan Kimia</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>
            <div class="modal-body">
                <form role="form" id="form_tambah" autocomplete="off">
                    {{ csrf_field() }}
                    <div class="form-group">
                        <label for="id_jenis_bahan_kimia">Kategori Bahan Kimia
                        </label>
                        <select name="id_jenis_bahan_kimia" type="text" class="form-control select2" id="id_jenis_bahan_kimia">
                            <?php $i=0; ?>
                            @foreach ($listJenisBahanKimia as $item)
                                @if ($i == 0)
                                    <option value="0" selected>Pilih Bahasa Pasar</option>
                                    <option value="{{$item->id}}">{{$item->bahasa_pasar}} - {{$item->rumus_kimia}}</option>
                                @else
                                    <option value="{{$item->id}}">{{$item->bahasa_pasar}} - {{$item->rumus_kimia}}</option>
                                @endif

                                <?php $i++; ?>
                            @endforeach
                        </select>
                        <span style="display: none;" id="error_id_jenis_bahan_kimia" class="text-danger"><b>Pilih salah satu kategori bahan kimia</b></span>
                    </div>
                    <div class="form-group">
                      <label for="jenis_kemasan">Jenis Kemasan</label>
                      <input name="jenis_kemasan" type="text" class="form-control" id="jenis_kemasan">
                      <span style="display: none;" id="error_jenis_kemasan" class="text-danger"><b>Jenis Kemasan harus di isi</b></span>
                    </div>
                    <div class="form-group">
                      <label for="ukuran_kemasan">Ukuran Kemasan</label>
                      <input name="ukuran_kemasan" type="number" class="form-control" id="ukuran_kemasan">
                      <span style="display: none;" id="error_ukuran_kemasan" class="text-danger"><b>Ukuran Kemasan harus di isi</b></span>
                    </div>
                    <div class="form-group">
                        <label for="satuan_ukuran_kemasan">Satuan Ukuran Kemasan</label>
                        <input name="satuan_ukuran_kemasan" type="text" class="form-control" id="satuan_ukuran_kemasan">
                        <span style="display: none;" id="error_satuan_ukuran_kemasan" class="text-danger"><b>Satuan Ukuran Kemasan harus di isi</b></span>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <a href="#"><button class="btn btn-primary simpan">Save</button></a>
                </form>
            </div>
        </div>
        </div>
    </div>

    <!-- modal confir delete -->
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
              <input type="hidden" id="id_bahan_kimia">
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-danger" data-dismiss="modal">Tidak</button>
              <button type="button" class="btn btn-success delete_bahan_kimia">Ya</button>
            </div>
          </div>
        </div>
    </div>

    <!-- Modal edit bahan kimia-->
    <div class="modal fade" id="edit_bahan_kimia" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Edit Bahan Kimia</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>
            <div class="modal-body">
                <form role="form" id="form_edit" autocomplete="off">
                    {{ csrf_field() }}
                    <input type="hidden" id="edit_id_bahan_kimia" name="id">
                    <div class="form-group">
                        <label for="edit_id_jenis_bahan_kimia">Kategiri Bahan Kimia
                            <span id="error_edit_lb_jenis_bahan_kimia" class="text-danger" style="display: inline;">
                            </span>
                        </label>
                        <select name="id_jenis_bahan_kimia" type="text" class="form-control select2" id="edit_id_jenis_bahan_kimia">
                            <?php $i=0; ?>
                            @foreach ($listJenisBahanKimia as $item)
                                @if ($i == 0)
                                    <option value="0" selected>Pilih Bahasa Pasar</option>
                                    <option value="{{$item->id}}">{{$item->bahasa_pasar}} - {{$item->rumus_kimia}}</option>
                                @else
                                    <option value="{{$item->id}}">{{$item->bahasa_pasar}} - {{$item->rumus_kimia}}</option>
                                @endif

                                <?php $i++; ?>
                            @endforeach
                        </select>
                        <span style="display: none;" id="edit_error_id_jenis_bahan_kimia" class="text-danger"><b>Pilih salah satu kategori bahan kimia</b></span>
                    </div>
                    <div class="form-group">
                      <label for="edit_jenis_kemasan">Jenis Kemasan</label>
                      <input name="jenis_kemasan" type="text" class="form-control" id="edit_jenis_kemasan">
                      <span style="display: none;" id="edit_error_jenis_kemasan" class="text-danger"><b>Jenis kemasan tidak boleh kosong</b></span>
                    </div>
                    <div class="form-group">
                      <label for="edit_ukuran_kemasan">Ukuran Kemasan</label>
                      <input name="ukuran_kemasan" type="number" class="form-control" id="edit_ukuran_kemasan">
                      <span style="display: none;" id="edit_error_ukuran_kemasan" class="text-danger"><b>Ukuran kemasan tidak boleh kosong</b></span>
                    </div>
                    <div class="form-group">
                        <label for="edit_satuan_ukuran_kemasan">Satuan Ukuran Kemasan</label>
                        <input name="satuan_ukuran_kemasan" type="text" class="form-control" id="edit_satuan_ukuran_kemasan">
                        <span style="display: none;" id="edit_error_satuan_ukuran_kemasan" class="text-danger"><b>Satuan ukuran kemasan tidak boleh kosong</b></span>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <a href="#"><button class="btn btn-primary simpan_edit">Save</button></a>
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

    $(".select2").select2();

    $("#success-alert").hide();
    $("#error-alert").hide();
    $("#tbl_bahan_kimia").dataTable();

    $('.show_form_tambah').click(function(){
        $("#tambah_bahan_kimia").modal('show');
        $("#error_lb_jenis_bahan_kimia").text("");

        $("#error_id_jenis_bahan_kimia").hide();
        $("#error_jenis_kemasan").hide();
        $("#error_ukuran_kemasan").hide();
        $("#error_satuan_ukuran_kemasan").hide();

    });

    $('.simpan').click(function(){

        var id_jenis_kimia = $("#id_jenis_bahan_kimia").val();

        //validasi input
        var stateValidation = true;
        if($("#id_jenis_bahan_kimia").val() == 0){
            $("#error_id_jenis_bahan_kimia").show();
            stateValidation = false;
        }else{
            $("#error_id_jenis_bahan_kimia").hide();
        }

        if($("#jenis_kemasan").val().length == 0){
            $("#error_jenis_kemasan").html("<b>Jenis kemasan harus diisi</b>");
            $("#error_jenis_kemasan").show();
            stateValidation = false;
        }else if($("#jenis_kemasan").val().length > 30){
            $("#error_jenis_kemasan").html("<b>Jumlah huruf terlalu banyak, max 30 karakter</b>");
            $("#error_jenis_kemasan").show();
            stateValidation = false;
        }else{
            $("#error_jenis_kemasan").hide();
        }

        if($("#ukuran_kemasan").val().length == 0){
            $("#error_ukuran_kemasan").html("<b>Ukuran kemasan harus diisi</b>");
            $("#error_ukuran_kemasan").show();
            stateValidation = false;
        }else if($("#ukuran_kemasan").val().length > 11){
            $("#error_ukuran_kemasan").html("<b>Jumlah huruf terlalu banyak, max 11 karakter</b>");
            $("#error_ukuran_kemasan").show();
            stateValidation = false;
        }
        else{
            $("#error_ukuran_kemasan").hide();
        }

        if($("#satuan_ukuran_kemasan").val().length == 0){
            $("#error_satuan_ukuran_kemasan").html("<b>Satuan kemasan harus diisi</b>");
            $("#error_satuan_ukuran_kemasan").show();
            stateValidation = false;
        }else if($("#satuan_ukuran_kemasan").val().length > 10){
            $("#error_satuan_ukuran_kemasan").html("<b>Jumlah huruf terlalu banyak, max 10 karakter</b>");
            $("#error_satuan_ukuran_kemasan").show();
            stateValidation = false;
        }else{
            $("#error_satuan_ukuran_kemasan").hide();
        }

        if(stateValidation == false){
            return false;
        }

        var url = "{{ url('bahan_kimia/create') }}";
        var data = $("#form_tambah").serialize();
        console.log(data);

        $.ajax({
            data : data,
            url : url,
            type : "POST",
            success : function(response){
                console.log(response);
                if(response.status == 200){
                    $('#tambah_bahan_kimia').modal('hide');
                    $("#id_text").html('<b>Success, </b> Data telah disimpan');
                    $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                        $("#success-alert").alert('close');
                        window.location.reload();
                        //location.reload();
                    });
                }else{
                    $('#tambah_bahan_kimia').modal('hide');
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

    //show konfir delete
    $("#tbl_bahan_kimia").on('click','.confir_delete', function(){
        var idBahanKimia = $(this).attr("id");
        $("#id_bahan_kimia").val(idBahanKimia);
        $("#knfm_delete").modal('show');
    });

    //show konfir delete
    // $('.confir_delete').click(function(){
    //     var idBahanKimia = $(this).attr("id");
    //     $("#id_bahan_kimia").val(idBahanKimia);
    //     $("#knfm_delete").modal('show');
    // });

    $('.delete_bahan_kimia').click(function(){
        var idBahanKimia = $("#id_bahan_kimia").val();
        console.log(idBahanKimia);

        var url = "{{ url('bahan_kimia/delete')}}";

        $.ajax({
            data : {id : idBahanKimia, _token : "{{ csrf_token() }}"},
            url : url,
            type : "POST",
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

    //show confir edit
    $("#tbl_bahan_kimia").on('click',".show_form_edit",function(){
        $("#error_edit_lb_jenis_bahan_kimia").text("");

        var data = $(this).attr("id");
        var dataJson = JSON.parse(data);
        console.log(dataJson);
        $("#edit_id_bahan_kimia").val(dataJson.id);
        $("#edit_id_jenis_bahan_kimia").val(dataJson.id_jenis_bahan_kimia);
        $("#edit_id_jenis_bahan_kimia").select2().trigger('change');
        $("#edit_jenis_kemasan").val(dataJson.jenis_kemasan);
        $("#edit_ukuran_kemasan").val(dataJson.ukuran_kemasan);
        $("#edit_satuan_ukuran_kemasan").val(dataJson.satuan_ukuran_kemasan);

        validationEdit();

        $("#edit_bahan_kimia").modal('show');
    });

    //show konfir edit
    // $(".show_form_edit").click(function(){

    //     $("#error_edit_lb_jenis_bahan_kimia").text("");

    //     var data = $(this).attr("id");
    //     var dataJson = JSON.parse(data);
    //     console.log(dataJson);
    //     $("#edit_id_bahan_kimia").val(dataJson.id);
    //     $("#edit_id_jenis_bahan_kimia").val(dataJson.id_jenis_bahan_kimia);
    //     $("#edit_jenis_kemasan").val(dataJson.jenis_kemasan);
    //     $("#edit_ukuran_kemasan").val(dataJson.ukuran_kemasan);
    //     $("#edit_satuan_ukuran_kemasan").val(dataJson.satuan_ukuran_kemasan);

    //     $("#edit_bahan_kimia").modal('show');
    // });

    $('.simpan_edit').click(function(){

        var idJenisBahanKimia = $("#edit_id_jenis_bahan_kimia").val();

        //validation form edit
        if(validationEdit() == false){
            return false;
        }

        var data = $("#form_edit").serialize();
        console.log(data);
        var url = "{{ url('bahan_kimia/edit') }}";

        $.ajax({
            data : data,
            url : url,
            type : "POST",
            success : function(response){
                console.log(response);
                if(response.status == 200){
                    $('#edit_bahan_kimia').modal('hide');
                    $("#id_text").html('<b>Success, </b> Data telah diupdate');
                    $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                        $("#success-alert").alert('close');
                        window.location.reload();
                        //location.reload();
                    });
                }else{
                    $('#edit_bahan_kimia').modal('hide');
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
</script>

<script>
    function validationEdit(){

        var stateValidate = true;
        if($("#edit_id_jenis_bahan_kimia").val() == 0){
            $("#edit_error_id_jenis_bahan_kimia").show();
            stateValidate = false;
        }else{
            $("#edit_error_id_jenis_bahan_kimia").hide();
        }

        if($("#edit_jenis_kemasan").val().length == 0){
            $("#edit_error_jenis_kemasan").html("<b>Jenis kemasan harus diisi</b>");
            $("#edit_error_jenis_kemasan").show();
            stateValidate = false;
        }else if($("#edit_jenis_kemasan").val().length > 30){
            $("#edit_error_jenis_kemasan").html("<b>Jumlah huruf terlalu banyak, max 30 karakter</b>");
            $("#edit_error_jenis_kemasan").show();
            stateValidate = false;
        }else{
            $("#edit_error_jenis_kemasan").hide();
        }

        if($("#edit_ukuran_kemasan").val().length == 0){
            $("#edit_error_ukuran_kemasan").html("<b>Ukuran kemasan harus diisi</b>");
            $("#edit_error_ukuran_kemasan").show();
            stateValidate = false;
        }else if($("#edit_ukuran_kemasan").val().length > 11){
            $("#edit_error_ukuran_kemasan").html("<b>Jumlah huruf terlalu banyak, max 11 karakter</b>");
            $("#edit_error_ukuran_kemasan").show();
            stateValidate = false;
        }
        else{
            $("#edit_error_ukuran_kemasan").hide();
        }

        if($("#edit_satuan_ukuran_kemasan").val().length == 0){
            $("#edit_error_satuan_ukuran_kemasan").html("<b>Satuan ukuran kemasan harus diisi</b>");
            $("#edit_error_satuan_ukuran_kemasan").show();
            stateValidate = false;
        }else if($("#edit_satuan_ukuran_kemasan").val().length > 10){
            $("#edit_error_satuan_ukuran_kemasan").html("<b>Jumlah huruf terlalu banyak, max 10 karakter</b>");
            $("#edit_error_satuan_ukuran_kemasan").show();
            stateValidate = false;
        }else{
            $("#edit_error_satuan_ukuran_kemasan").hide();
        }

        return stateValidate;
    }
</script>
@endsection
