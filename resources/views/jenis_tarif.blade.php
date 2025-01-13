@extends('layouts/app')
@section('title','Jenis Tarif')
@section('judul_utama','Jenis Tarif')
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
            <button class="btn btn-success show_form_tambah">
                <i class="fa fa-plus"></i> Tambah Jenis Tarif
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
            <div class="table-responsive">
            <table class="table" id="table_jenis_tarif">
                <thead>
                    <tr>
                    <th class="td-toggle-details border-0 bgc-white shadow-sm"></th>                 
                        <th>No</th>
                        {{-- <th>Kode Kategori Uji</th> --}}
                        <th>Kode Jenis Tarif</th>
                        <th>Nama Jenis Tarif</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $x=1; ?>
                    @foreach ($daftarTarif as $tarif)
                    <tr>
                    <td class="td-toggle-details pos-rel">
                       			<div class="position-lc h-95 ml-1px border-l-3 brc-purple-m1"></div>
                      		</td>
                        <td>{{$x}}</td>
                        <td>{{$tarif->id_kode_kategori_uji}}</td>
                        <td>{{$tarif->nama}}</td>
                        <td>
                            <a id="{{$tarif}}" class="btn btn-xs btn-warning text-light show_form_edit">
                                <i class="fa fa-edit"></i> Edit
                            </a>
                            <a id="{{$tarif->id}}" class="btn btn-xs btn-danger text-light show_confirm_delete">
                                <i class="fa fa-trash-o"></i> Delete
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

    <!-- Modal tambah jenis tarif-->
    <div class="modal fade" id="tambah_jenis_tarif" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Tambah Jenis Tarif</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>
            <div class="modal-body">
                <form role="form" id="form_tambah" autocomplete="off">
                    {{ csrf_field() }}
                    <div class="form-group">
                        {{-- <label for="kode_kategori_uji">Kode Kategori Uji</label> --}}
                        <label for="kode_kategori_uji">Kode Jenis Tarif</label>
                        <input name="id_kode_kategori_uji" type="number" class="form-control" id="kode_kategori_uji">
                        <span style="display: none;" id="error_kode_kategori_uji" class="text-danger"><b>Kode Jenis Tarif harus di isi</b></span>
                    </div>
                    <div class="form-group">
                      <label for="nama_jenis_tarif">Nama Jenis Tarif</label>
                      <input name="nama" type="text" class="form-control" id="nama_jenis_tarif">
                      <span style="display: none;" id="error_nama_jenis_tarif" class="text-danger"><b>Nama jenis tarif harus di isi</b></span>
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
              <input type="hidden" id="id_jenis_tarif">
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-danger" data-dismiss="modal">Tidak</button>
              <button type="button" class="btn btn-success action_delete">Ya</button>
            </div>
          </div>
        </div>
    </div>

    <!-- Modal edit jenis tarif-->
    <div class="modal fade" id="edit_jenis_tarif" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Edit jenis Tarif</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>
            <div class="modal-body">
                <form role="form" id="form_edit" autocomplete="off">
                    {{ csrf_field() }}
                    <input name="id" type="hidden" id="edit_id_jenis_tarif">
                    <div class="form-group">
                        {{-- <label for="edit_kode_kategori_uji">Kode Kategori Uji</label> --}}
                        <label for="edit_kode_kategori_uji">Kode Jenis Tarif</label>
                        <input name="id_kode_kategori_uji" type="number" class="form-control" id="edit_kode_kategori_uji">
                        <span style="display: none;" id="error_edit_kode_kategori_uji" class="text-danger"><b>Kode Jenis Tarif harus di isi</b></span>
                    </div>
                    <div class="form-group">
                      <label for="edit_nama_jenis_tarif">Nama Jenis Tarif</label>
                      <input name="nama" type="text" class="form-control" id="edit_nama_jenis_tarif">
                      <span style="display: none;" id="error_edit_nama_jenis_tarif" class="text-danger"><b>Nama jenis tarif harus di isi</b></span>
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

    $(document).ready(function(){
        $("#table_jenis_tarif").dataTable({responsive:true});
    })
    

    $(".show_form_tambah").click(function(){
        $("#tambah_jenis_tarif").modal("show");
        $("#error_kode_kategori_uji").hide();
        $("#error_nama_jenis_tarif").hide();
    });

    $(".simpan").click(function(){
        console.log("simpan..");
        var data = $("#form_tambah").serialize();
        var url = "{{ url('jenis_tarif/create') }}";

        console.log(data);

        //validasi input
        var stateValidasi = true;
        if($("#kode_kategori_uji").val().length == 0){
            $("#error_kode_kategori_uji").html("<b>Kode Jenis Tarif harus diisi</b>");
            $("#error_kode_kategori_uji").show();
            stateValidasi = false;
        }else if($("#kode_kategori_uji").val().length > 11){
            $("#error_kode_kategori_uji").html("<b>Jumlah huruf telalu panjang, max 11 karakter</b>");
            $("#error_kode_kategori_uji").show();
            stateValidasi = false;
        }else{
            $("#error_kode_kategori_uji").hide();
        }

        if($("#nama_jenis_tarif").val().length == 0){
            $("#error_nama_jenis_tarif").html("<b>Nama jenis tarif harus diisi</b>");
            $("#error_nama_jenis_tarif").show();
            stateValidasi = false;
        }else if($("#nama_jenis_tarif").val().length > 50){
            $("#error_nama_jenis_tarif").html("<b>Jumlah huruf telalu panjang, max 50 karakter</b>");
            $("#error_nama_jenis_tarif").show();
            stateValidasi = false;
        }else{
            $("#error_nama_jenis_tarif").hide();
        }

        if(stateValidasi == false){
            return false;
        }

        $.ajax({
            data : data,
            url : url,
            type : "POST",
            success : function(response){
                console.log(response);
                if(response.status == 200){
                    $('#tambah_jenis_tarif').modal('hide');
                    $("#id_text").html('<b>Success, </b> Data telah disimpan');
                    $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                        $("#success-alert").alert('close');
                        window.location.reload();
                        //location.reload();
                    });
                }else{
                    $('#tambah_jenis_tarif').modal('hide');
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

    $("#table_jenis_tarif").on('click','.show_confirm_delete',function(){
        var idJenisTarif = $(this).attr('id');
        $("#id_jenis_tarif").val(idJenisTarif);
        $("#knfm_delete").modal("show");
    });

    $(".action_delete").click(function(){
        var idTarif = $("#id_jenis_tarif").val();
        console.log(idTarif);
        var url = "{{ url('jenis_tarif/delete') }}";

        $.ajax({
            data : {id : idTarif, _token:"{{ csrf_token() }}"},
            url : url,
            type : "POST",
            success : function(response){
                console.log("response : ..")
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

    $("#table_jenis_tarif").on("click",".show_form_edit",function(){
        var dataJson = JSON.parse($(this).attr("id"));
        console.log(dataJson);

        $("#edit_id_jenis_tarif").val(dataJson.id);
        $("#edit_nama_jenis_tarif").val(dataJson.nama);
        $("#edit_kode_kategori_uji").val(dataJson.id_kode_kategori_uji);

        validationEdit();

        $("#edit_jenis_tarif").modal("show");
    });

    $(".simpan_edit").click(function(){
        var data = $("#form_edit").serialize();
        console.log(data);
        var url = "{{  url('jenis_tarif/update') }}";

        //validasi input edit

        if(validationEdit() == false){
            return false;
        }

        $.ajax({
            data : data,
            url : url,
            type :"POST",
            success : function(response){
                console.log(response);
                if(response.status == 200){
                    $('#edit_jenis_tarif').modal('hide');
                    $("#id_text").html('<b>Success, </b> Data telah diupdate');
                    $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                        $("#success-alert").alert('close');
                        window.location.reload();
                        //location.reload();
                    });
                }else{
                    $('#edit_jenis_tarif').modal('hide');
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
        var stateValidation = true;
        if($("#edit_kode_kategori_uji").val().length == 0){
            $("#error_edit_kode_kategori_uji").html("<b>Kode Jenis Tarif harus diisi</b>");
            $("#error_edit_kode_kategori_uji").show();
            stateValidation = false;
        }else if($("#edit_kode_kategori_uji").val().length > 11){
            $("#error_edit_kode_kategori_uji").html("<b>jumlah angka telalu panjang, max 11 karakter</b>");
            $("#error_edit_kode_kategori_uji").show();
            stateValidation = false;
        }else{
            $("#error_edit_kode_kategori_uji").hide();
        }

        if($("#edit_nama_jenis_tarif").val().length == 0){
            $("#error_edit_nama_jenis_tarif").html("<b>Nama jenis tarif harus diisi</b>");
            $("#error_edit_nama_jenis_tarif").show();
            stateValidation = false;
        }else if($("#edit_nama_jenis_tarif").val().length > 50){
            $("#error_edit_nama_jenis_tarif").html("<b>jumlah huruf telalu panjang, max 50 karakter</b>");
            $("#error_edit_nama_jenis_tarif").show();
            stateValidation = false;
        }else{
            $("#error_edit_nama_jenis_tarif").hide();
        }

        return stateValidation;
    }
</script>
@endsection
