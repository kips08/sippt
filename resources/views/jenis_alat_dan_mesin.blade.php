@extends('layouts/app')
@section('title','Alat dan mesin')
@section('judul_utama','alat dan mesin')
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

    <div class="box box-success">
        <div class="box-header">
            <h4>Jenis Alat atau Mesin</h4>
            <button class="btn btn-success show_form_tambah">
                <i class="fa fa-plus"></i> Tambah Jenis Alat atau Mesin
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

            <table class="table table-striped" id="tbl_alat_dan_mesin">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Fungsi</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                <?php $x=1; ?>
                    @foreach ($listAlatDanMesin as $item)
                        <tr>
                            <th>{{$x}}</th>
                            <td>{{$item->nama}}</td>
                            <td>{{$item->fungsi}}</td>
                            <td>
                                <button id="{{$item}}" class="bt btn-warning btn-xs show_form_edit_alat_dan_mesin">
                                    <i class="fa fa-edit"></i> Edit
                                </button>
                                <button id="{{$item->id}}" class="btn btn-xs btn-danger show_kfrm_del" style="color: white;">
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

    <!-- Modal tambah jenis alat dan mesin-->
    <div class="modal fade" id="tambah_alat_dan_mesin" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Tambah Jenis Alat atau Mesin</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>
            <div class="modal-body">
                <form role="form" id="form_tambah" autocomplete="off">
                    {{ csrf_field() }}
                    <div class="form-group">
                      <label for="nama">Nama</label>
                      <input name="nama" type="text" class="form-control" id="nama">
                      <span style="display: none;" id="error_nama" class="text-danger"><b>Nama tidak boleh kosong</b></span>
                    </div>
                    <div class="form-group">
                      <label for="fungsi">Fungsi</label>
                      <input name="fungsi" type="text" class="form-control" id="fungsi">
                      <span style="display: none;" id="error_fungsi" class="text-danger"><b>Fungsi tidak boleh kosong</b></span>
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
              <input type="hidden" id="id_alat_dan_mesin">
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-danger" data-dismiss="modal">Tidak</button>
              <button type="button" class="btn btn-success delete_alat_dan_mesin">Ya</button>
            </div>
          </div>
        </div>
    </div>

    <!-- Modal edit jenis alat dan mesin-->
    <div class="modal fade" id="edit_alat_dan_mesin" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Edit Jenis Alat atau Mesin</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>
            <div class="modal-body">
                <form role="form" id="form_edit" autocomplete="off">
                    {{ csrf_field() }}
                    <input type="hidden" id="edit_id_alat_dan_mesin" name="id"/>
                    <div class="form-group">
                      <label for="edit_nama">Nama</label>
                      <input name="nama" type="text" class="form-control" id="edit_nama">
                      <span style="display: none;" id="error_edit_nama" class="text-danger"><b>Nama tidak boleh kosong</b></span>
                    </div>
                    <div class="form-group">
                      <label for="edit_fungsi">Fungsi</label>
                      <input name="fungsi" type="text" class="form-control" id="edit_fungsi">
                      <span style="display: none;" id="error_edit_fungsi" class="text-danger"><b>Fungsi tidak boleh kosong</b></span>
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


<script>
    $("#success-alert").hide();
    $("#error-alert").hide();
    $("#tbl_alat_dan_mesin").dataTable();

    $(".show_form_tambah").click(function(){
        $("#tambah_alat_dan_mesin").modal('show');
        $("#error_nama").hide();
        $("#error_fungsi").hide();
    });

    $(".simpan").click(function(){
        var data = $("#form_tambah").serialize();
        var url = " {{url('jenis_alat_dan_mesin/create')}} ";
        console.log(data);
        console.log("simpan");

        var stateValidation = true;

        if($("#nama").val().length == 0){
            $("#error_nama").html("<b>Nama tidak boleh kosong</b>");
            $("#error_nama").show();
            stateValidation = false;
        }else if($("#nama").val().length > 40){
            $("#error_nama").html("<b>Jumlah huruf terlalu banyak, max 40 karakter</b>");
            $("#error_nama").show();
            stateValidation = false;
        }else{
            $("#error_nama").hide();
        }

        if($("#fungsi").val().length == 0){
            $("#error_fungsi").show();
            stateValidation = false;
        }else{
            $("#error_fungsi").hide();
        }

        if(stateValidation == false){
            return false;
        }

        $.ajax({
            data:data,
            url:url,
            type:"POST",
            success:function(response){
                console.log(response);
                if(response.status == 200){
                    $('#tambah_alat_dan_mesin').modal('hide');
                    $("#id_text").html('<b>Success, </b> Data telah disimpan');
                    $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                        $("#success-alert").alert('close');
                        window.location.reload();
                        //location.reload();
                    });
                }else{
                    $('#tambah_alat_dan_mesin').modal('hide');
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

    //show konfir modal delete
    $("#tbl_alat_dan_mesin").on("click",".show_kfrm_del",function(){
        var id = $(this).attr("id");
        $("#id_alat_dan_mesin").val(id);

        $("#knfm_delete").modal('show');
    });

    //show konfir modal delete
    // $(".show_kfrm_del").click(function(){

    //     var id = $(this).attr("id");
    //     $("#id_alat_dan_mesin").val(id);

    //     $("#knfm_delete").modal('show');
    // });

    $(".delete_alat_dan_mesin").click(function(){
        var idAlat = $("#id_alat_dan_mesin").val();
        var url = "{{ url('jenis_alat_dan_mesin/delete') }}";
        console.log(idAlat);

        $.ajax({
            data:{id : idAlat, _token : "{{ csrf_token() }}"},
            url:url,
            type:"POST",
            success: function(response){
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

    });

    //show form edit alat dan mesin
    $("#tbl_alat_dan_mesin").on("click",".show_form_edit_alat_dan_mesin",function(){
        var dataJson = JSON.parse($(this).attr('id'));
        console.log(dataJson);

        $("#edit_id_alat_dan_mesin").val(dataJson.id);
        $("#edit_nama").val(dataJson.nama);
        $("#edit_fungsi").val(dataJson.fungsi);

        validationEdit();

        $("#edit_alat_dan_mesin").modal('show');
    });

    //show form edit alat dan mesin
    // $(".show_form_edit_alat_dan_mesin").click(function(){
    //     var dataJson = JSON.parse($(this).attr('id'));
    //     console.log(dataJson);

    //     $("#edit_id_alat_dan_mesin").val(dataJson.id);
    //     $("#edit_nama").val(dataJson.nama);
    //     $("#edit_fungsi").val(dataJson.fungsi);

    //     $("#edit_alat_dan_mesin").modal('show');
    // });

    $(".simpan_edit").click(function(){
        var data = $("#form_edit").serialize();
        console.log(data);

        //validation form edit
        if(validationEdit() == false){
            return false;
        }

        var url = "{{ url('jenis_alat_dan_mesin/edit') }}";

        $.ajax({
            data:data,
            url:url,
            type:"POST",
            success: function(response){
                console.log(response);
                if(response.status == 200){
                    $('#edit_alat_dan_mesin').modal('hide');
                    $("#id_text").html('<b>Success, </b> Data telah update');
                    $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                        $("#success-alert").alert('close');
                        window.location.reload();
                        //location.reload();
                    });
                }else{
                    $('#edit_alat_dan_mesin').modal('hide');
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
        if($("#edit_nama").val().length == 0){
            $("#error_edit_nama").html("<b>Nama tidak boleh kosong</b>");
            $("#error_edit_nama").show();
            stateValidate = false;
        }else if($("#edit_nama").val().length > 40){
            $("#error_edit_nama").html("<b>Jumlah huruf terlalu panjang, max 40 karakter</b>");
            $("#error_edit_nama").show();
            stateValidate = false;
        }
        else{
            $("#error_edit_nama").hide();
        }

        if($("#edit_fungsi").val().length == 0){
            $("#error_edit_fungsi").show();
            stateValidate = false;
        }else{
            $("#error_edit_fungsi").hide();
        }

        return stateValidate;
    }
</script>
@endsection
