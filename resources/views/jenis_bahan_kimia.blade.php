@extends('layouts/app')
@section('title','Jenis Bahan Kimia')
@section('judul_utama','Bahan Kimia')
@section('judul_sub','List')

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
<!-- Theme style -->
<link rel="stylesheet" href="/lte/dist/css/adminlte.min.css">
<!-- summernote -->
<link rel="stylesheet" href="/lte/plugins/summernote/summernote-bs4.css">

    <div class="box box-success">



        <div class="box-header">

            <h4>Kategori Bahan Kimia</h4>

            <button class="btn btn-success show_form_tambah" style="margin-top: 10px;">
                <i class="fa fa-plus"></i> Tambah Kategori Bahan Kimia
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

            <table class="table table-striped" id="tbl_jenis_kimia">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Bahan Pasar</th>
                        <th>Bahasa Kimia</th>
                        <th>Rumus Kimia</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                <?php $x=1; ?>
                @foreach ($list as $item)
                    <tr>
                        <th>{{$x}}</th>
                        <td>{{$item->bahasa_pasar}}</td>
                        <td>{{$item->bahasa_kimia}}</td>
                        <td>{{$item->rumus_kimia}}</td>
                        <td>
                            <button id="{{$item}}" class="bt btn-warning btn-xs show_edit_form">
                                <i class="fa fa-edit"></i> Edit
                            </button>
                            <button id="{{$item->id}}" class="btn btn-xs btn-danger btn_kfrm_del" style="color: white;">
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
            <h5 class="modal-title" id="exampleModalLabel">Tambah Kategori Bahan Kimia</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>
            <div class="modal-body">
                <form role="form" id="form_tambah" autocomplete="off">
                    {{ csrf_field() }}
                    <div class="form-group">
                      <label for="bahasa_pasar">Bahasa Pasar</label>
                      <input name="bahasa_pasar" type="text" class="form-control" id="bahasa_pasar">
                      <span style="display: none;" id="error_bahasa_pasar" class="text-danger"><b>Bahasa pasar tidak boleh kosong</b></span>
                    </div>
                    <div class="form-group">
                      <label for="bahasa_kimia">Bahasa Kimia</label>
                      <input name="bahasa_kimia" type="text" class="form-control" id="bahasa_kimia">
                      <span style="display: none;" id="error_bahasa_kimia" class="text-danger"><b>Bahasa kimia tidak boleh kosong</b></span>
                    </div>
                    <div class="form-group">
                        <label for="rumus_kimia">Rumus Kimia</label>
                        <input name="rumus_kimia" type="text" class="form-control" id="rumus_kimia">
                        <span style="display: none;" id="error_rumus_kimia" class="text-danger"><b>Rumus kimia tidak boleh kosong</b></span>
                        <label id="nilai_rumus_kimia"></label>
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
              <input type="hidden" id="id_jenis_kimia">
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-danger" data-dismiss="modal">Tidak</button>
              <button type="button" class="btn btn-success delete_jenis_kimia">Ya</button>
            </div>
          </div>
        </div>
    </div>

    <!-- Modal edit bahan kimia-->
    <div class="modal fade" id="edit_bahan_kimia" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Edit Kategori Bahan Kimia</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>
            <div class="modal-body">
                <form role="form" id="form_edit" autocomplete="off">
                    {{ csrf_field() }}

                    <input name="id" type="hidden" id="edit_id_bahan_kimia">
                    <div class="form-group">
                      <label for="edit_bahasa_pasar">Bahasa Pasar</label>
                      <input name="bahasa_pasar" type="text" class="form-control" id="edit_bahasa_pasar">
                      <span style="display: none;" id="edit_error_bahasa_pasar" class="text-danger"><b>Bahasa pasar tidak boleh kosong</b></span>
                    </div>
                    <div class="form-group">
                      <label for="edit_bahasa_kimia">Bahasa Kimia</label>
                      <input name="bahasa_kimia" type="text" class="form-control" id="edit_bahasa_kimia">
                      <span style="display: none;" id="edit_error_bahasa_kimia" class="text-danger"><b>Bahasa kimia tidak boleh kosong</b></span>
                    </div>
                    <div class="form-group">
                        <label for="edit_rumus_kimia">Rumus Kimia</label>
                        <input name="rumus_kimia" type="text" class="form-control" id="edit_rumus_kimia">
                        <span style="display: none;" id="edit_error_rumus" class="text-danger"><b>Rumus kimia tidak boleh kosong</b></span>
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

<!-- AdminLTE App -->
<script src="/lte/dist/js/adminlte.min.js"></script>
<!-- Summernote -->
<script src="/lte/plugins/summernote/summernote-bs4.min.js"></script>
<script>

    // $('#rumus_kimia').summernote({
    //     toolbar: [
    //         ['font', ['superscript', 'subscript']],
    //         ['fontsize', ['fontsize']],
    //     ]
    // });

    $("#success-alert").hide();
    $("#error-alert").hide();
    $("#tbl_jenis_kimia").dataTable();

    $(".show_form_tambah").click(function (){
        $("#tambah_bahan_kimia").modal('show');
        $("#error_bahasa_pasar").hide();
        $("#error_bahasa_kimia").hide();
        $("#error_rumus_kimia").hide();

    });

    $(".simpan").click(function(){

        var data = $("#form_tambah").serialize();
        var url = "{{ url('jenis_kimia/create') }}";

        //validasi
        var stateValidation = false;
        if($("#bahasa_pasar").val().length == 0){
            $("#error_bahasa_pasar").html('<b>Bahasa pasar tidak boleh kosong</b>');
            $("#error_bahasa_pasar").show();
            stateValidation = true;
        }else if($("#bahasa_pasar").val().length > 30){
            $("#error_bahasa_pasar").html('<b>Jumlah huruf terlalu banyak, max 30 karakter</b>');
            $("#error_bahasa_pasar").show();
            stateValidation = true;
        }else{
            $("#error_bahasa_pasar").hide();
        }

        if($("#bahasa_kimia").val().length == 0){
            $("#error_bahasa_kimia").html("<b>Bahasa kimia tidak boleh kosong</b>");
            $("#error_bahasa_kimia").show();
            stateValidation = true;
        }else if($("#bahasa_kimia").val().length > 30){
            $("#error_bahasa_kimia").html("<b>Jumlah huruf terlalu banyak, max 30 karakter</b>")
            $("#error_bahasa_kimia").show();
            stateValidation = true;
        }else{
            $("#error_bahasa_kimia").hide();
        }

        if($("#rumus_kimia").val().length == 0){
            $("#error_rumus_kimia").html("<b>Rumus kimia tidak boleh kosong</b>");
            $("#error_rumus_kimia").show();
            stateValidation = true;
        }else if($("#rumus_kimia").val().length > 20){
            $("#error_rumus_kimia").html("<b>Jumlah huruf terlalu banyak, max 20 karakter</b>");
            $("#error_rumus_kimia").show();
            stateValidation = true;
        }else{
            $("#error_rumus_kimia").hide();
        }

        if(stateValidation){
            return false;
        }
        //mendapatkan code html
        // var rumusKimia = $("#rumus_kimia").summernote('code');
        // console.log(rumusKimia);
        // var nilaiRumusKimia = $("#nilai_rumus_kimia").html(rumusKimia);
        // var nilaiRumusKimiaKeText = $("#nilai_rumus_kimia").text();
        // console.log("Rumus Kimia : ");
        // console.log(nilaiRumusKimiaKeText);

        // console.log(data);
        // return false;

        $.ajax({
            data: data,
            type: "POST",
            url: url,
            success: function(response){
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

    //show modal edit
    $("#tbl_jenis_kimia").on("click",".btn_kfrm_del",function(){
        var idJenisKimia = $(this).attr("id");
        $("#id_jenis_kimia").val(idJenisKimia);
        $("#knfm_delete").modal('show');
    });

    //show modal edit
    // $('.btn_kfrm_del').click(function(){
    //     var idJenisKimia = $(this).attr("id");
    //     $("#id_jenis_kimia").val(idJenisKimia);
    //     $("#knfm_delete").modal('show');
    // });

    $(".delete_jenis_kimia").click(function(){

        var idJenisKimia = $("#id_jenis_kimia").val();
        console.log(idJenisKimia);

        var url = "{{ url('jenis_kimia/delete') }}";

        $.ajax({
            data : {id : idJenisKimia, _token : "{{ csrf_token() }}"},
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

    //show modal edit
    $("#tbl_jenis_kimia").on("click",".show_edit_form",function(){
        var data = $(this).attr("id");
        var dataJson = JSON.parse(data);
        console.log(dataJson);

        edit_id_bahan_kimia
        var bahasaPasar = $("#edit_id_bahan_kimia").val(dataJson.id);
        var bahasaPasar = $("#edit_bahasa_pasar").val(dataJson.bahasa_pasar);
        var bahasaKimia = $("#edit_bahasa_kimia").val(dataJson.bahasa_kimia);
        var rumusKimia = $("#edit_rumus_kimia").val(dataJson.rumus_kimia);

        validationEdit();

        $("#edit_bahan_kimia").modal('show');
    })

    //show modal edit
    // $('.show_edit_form').click(function(){
    //     var data = $(this).attr("id");
    //     var dataJson = JSON.parse(data);
    //     console.log(dataJson);

    //     edit_id_bahan_kimia
    //     var bahasaPasar = $("#edit_id_bahan_kimia").val(dataJson.id);
    //     var bahasaPasar = $("#edit_bahasa_pasar").val(dataJson.bahasa_pasar);
    //     var bahasaKimia = $("#edit_bahasa_kimia").val(dataJson.bahasa_kimia);
    //     var rumusKimia = $("#edit_rumus_kimia").val(dataJson.rumus_kimia);

    //     $("#edit_bahan_kimia").modal('show');
    // });

    $(".simpan_edit").click(function(){
        console.log("simpan edit");
        var data = $("#form_edit").serialize();
        var url = "{{ url('jenis_kimia/update') }}";

        if(validationEdit() == false){
            return false;
        }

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
    //validaition edit
    function validationEdit(){
        //jika kondisi validasi benar
        var stateValidation = true;
        if($("#edit_bahasa_pasar").val().length == 0){
            $("#edit_error_bahasa_pasar").html("<b>Bahasa pasar tidak boleh kosong</b>");
            $("#edit_error_bahasa_pasar").show();
            stateValidation = false;
        }else if($("#edit_bahasa_pasar").val().length > 30){
            $("#edit_error_bahasa_pasar").html("<b>Jumlah huruf terlalu banyak, max 30 karakter</b>");
            $("#edit_error_bahasa_pasar").show();
            stateValidation = false;
        }else{
            $("#edit_error_bahasa_pasar").hide();
        }

        if($("#edit_bahasa_kimia").val().length == 0){
            $("#edit_error_bahasa_kimia").html("<b>Bahasa kimia tidak boleh kosong</b>");
            $("#edit_error_bahasa_kimia").show();
            stateValidation = false;
        }else if($("#edit_bahasa_kimia").val().length > 30){
            $("#edit_error_bahasa_kimia").html("<b>Jumlah huruf terlalu banyak, max 30 karakter</b>");
            $("#edit_error_bahasa_kimia").show();
            stateValidation = false;
        }else{
            $("#edit_error_bahasa_kimia").hide();
        }

        if($("#edit_rumus_kimia").val().length == 0){
            $("#edit_error_rumus").html("<b>Rumus kimia tidak boleh kosong</b>");
            $("#edit_error_rumus").show();
            stateValidation = false;
        }else if($("#edit_rumus_kimia").val().length > 20){
            $("#edit_error_rumus").html("<b>Jumlah huruf terlalu banyak, max 20 karakter</b>");
            $("#edit_error_rumus").show();
            stateValidation = false;
        }else{
            $("#edit_error_rumus").hide();
        }

        return stateValidation;
    }
</script>

@endsection
