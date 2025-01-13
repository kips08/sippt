@extends('layouts/app')
@section('title','Edit Profil')
@section('judul_utama','Edit Profil')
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
            <h4>Edit Profil</h4>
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

            <form id="form_edit_profile">
                <div class="row">
                    <div class="col-sm-12 col-md-12 col-lg-6">
                        <div class="form-group">
                            <label for="jenis_kemasan">Password Baru</label>
                            <input name="new_password" type="password" class="form-control" id="new_password">
                            <span style="display: none;" id="error_new_password" class="text-danger"><b>Jenis Kemasan harus di isi</b></span>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-12 col-lg-6">
                        <div class="form-group">
                            <label for="jenis_kemasan">Ulangi Password</label>
                            <input name="ulang_password" type="password" class="form-control" id="ulang_password">
                            <span style="display: none;" id="error_ulang_password" class="text-danger"><b>Jenis Kemasan harus di isi</b></span>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-12 col-lg-12">
                        <button class="btn btn-success edit_password">
                           Submit
                        </button>
                    </div>
                </div>
            </form>
            <br><br>
            @if(substr(Session::get('_LEVEL_NAME'),0,6) == 'Admin_')
                <form action="{{ url('satuankerja/update/survey') }}" method="post">
                    @csrf
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <div class="form-group">
                                <label for="survey">Survey</label>
                                <input name="survey" type="text" class="form-control" id="survey" value="{{ $satker->survey }}">
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <button class="btn btn-success ">
                            Update
                            </button>
                        </div>
                    </div>
                </form>
            @endif

        </div>
    </div>

{{-- script tambahan --}}

<script>
    $(".edit_password").click(function(){

        var data = $("#form_edit_profile").serialize();

        var new_password = $("#new_password").val();
        var ulang_password = $("#ulang_password").val();


        if(new_password != "" && ulang_password != ""){
            $("#error_ulang_password").hide();
            $("#error_new_password").hide();


            if(new_password == ulang_password){
                $("#error_ulang_password").hide();
                // console.log("password sama");
                //console.log(data);
                var url = "{{ url('user/editprofile/edit') }}";

                $.ajax({
                    data : {new_password : new_password, _token : "{{ csrf_token() }}"},
                    url : url,
                    type : "POST",
                    success : function(response){
                        // console.log(response);
                        if(response.status == 200){
                            $("#id_text").html('<b>Success, </b> Password terubah');
                            $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
                                $("#success-alert").alert('close');
                                window.location.reload();
                                //location.reload();
                            });
                        }else{
                            $("#id_text_error").html('<b>Error, </b> '+response.pesan);
                            $("#error-alert").fadeTo(2000, 500).slideUp(500, function(){
                                $("#error-alert").alert('close');
                                window.location.reload();
                                //location.reload();
                            });
                        }
                    }
                });

            }else{
                // console.log("password tidak sama");
                $("#error_ulang_password").html("<b>Ulangi Password harus sama dengan Password Baru</b>")
                $("#error_ulang_password").show();
            }
        }else{
            $("#error_ulang_password").html("<b>Ulangi Password tidak boleh kosong</b>")
            $("#error_ulang_password").show();

            $("#error_new_password").html("<b>Password Baru tidak boleh kosong</b>")
            $("#error_new_password").show();
        }

        return false;
    });
</script>

@endsection
