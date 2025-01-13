@extends('layouts/app')
@section('title','User')
@section('judul_utama','User')
@section('judul_sub','List')


@section('isi')
    <div class="card-body">
        <h4>1. Profil :</h4>
        <form action="{{ URL('user/update') }}" method="POST" role="form" id="form_users" autocomplete="off" enctype="multipart/form-data">
            {{ csrf_field() }}
            <input type="hidden" value="{{$users->id}}" name="id_user" id="id_user">

            <div class="form-group">
                <label>
                    @if ($users->type == '01' || $users->type == '02')
                        NPWP
                    @elseif($users->type == '03')
                        Kartu Mahasiswa
                    @else
                        NIK
                    @endif
                </label> <span class="label label-danger pull-right"></span>
                <input type="text" class="form-control" name="NIK" id="NIK" value="{{$users->NIK}}" autocomplete="off" required/>
            </div>
            <div class="form-group">
                <label>Nama Lengkap</label> <span class="label label-danger pull-right fullname_error"></span>
                <input type="text" class="form-control" name="fullname" id="fullname" value="{{$users->name}}" placeholder="Fullname" autocomplete="off" required/>
            </div>

            <div class="form-group">
                <label>No. Handphone </label> <span class="label label-danger pull-right"></span>
                <input type="number" class="form-control" name="hp" id="hp" value="{{$users->hp}}" placeholder="Masukan No Handphone" autocomplete="off" required  data-maxlength="13" oninput="this.value=this.value.slice(0,this.dataset.maxlength)"/>
            </div>

            <div class="form-group">
                <label>Negara (kosongkan jika tidak dirubah)</label><br>
                <select name="negara" id="negara" class="form-control area " data-dependent="provinsi">
                    <option value="" disabled selected>Pilih Negara</option>
                    @if(!empty($negara))
                    @foreach ($negara as $n)
                    <option value="{{$n->id_negara}}">{{$n->nama_negara}}</option>
                    @endforeach
                    @endif
                </select>
            </div>
            <div class="form-group">
                <label>Provinsi (kosongkan jika tidak dirubah)</label><br>
                <select name="provinsi" id="provinsi" class="form-control area " data-dependent="kabupaten">
                    <option value="" disabled selected>Pilih Provinsi</option>
                </select>
            </div>

            <div class="form-group">
                <label>Kabupaten/Kota (kosongkan jika tidak dirubah)</label><br>
                <select name="kabupaten" id="kabupaten" class="form-control area ">
                    <option value="" disabled selected>Pilih Kabupaten/Kota</option>
                </select>
            </div>

            <div class="form-group">
                <label>Alamat </label> <span class="label label-danger pull-right"></span>
                <input type="text" class="form-control" name="alamat" id="alamat" value="{{$users->alamat}}" placeholder="Masukan Alamat Lengkap" autocomplete="off" required/>
            </div>

            <div class="form-group">
                <label>
                    @if ($users->type == '01' || $users->type == '02')
                        Berkas NPWP (kosongkan jika tidak dirubah)
                    @elseif($users->type == '03')
                        Berkas Kartu Mahasiswa (kosongkan jika tidak dirubah)
                    @else
                        Berkas KTP (kosongkan jika tidak dirubah)
                    @endif
                </label> <span class="label label-danger pull-right"></span>
                <input type="file" class="form-control-file" name="file_ktp" id="file_ktp" accept=".jpeg, .png, .jpg" />
            </div>

            <h4>2. Narahubung :</h4>
            <div class="form-group form-check">
                <input type="checkbox" id="same_as_profile" name="same_as" value="{{ old('same_as') }}" class="form-check-input" {{$users->kontak_person == $users->name ? 'checked' : ''}}>
                <label class="form-check-label">Sama dengan profil</label>
            </div>
            <div class="form-group" data-validate="Name is required">
                <label>Nama Lengkap</label>
                <input type="text" id="kontak_person" name="kontak_person" class="form-control" value="{{ $users->kontak_person}}" placeholder="Nama Narahubung">
            </div>
            <div class="form-group" data-validate="No. Handphone is required">
                <label>No. Handphone</label>
                <input type="number" id="hp_kontak_person" name="hp_kontak_person" class="form-control" value="{{ $users->hp_kontak_person }}" placeholder="HP Narahubung" data-maxlength="13" oninput="this.value=this.value.slice(0,this.dataset.maxlength)">
            </div>

            <h4>3. Akun : </h4>
            <div class="form-group">
                <label>Email </label> <span class="label label-danger pull-right"></span>
                <input type="email" class="form-control" name="email" id="email" value="{{$users->email}}" placeholder="Masukan Email Valid" autocomplete="off" required/>
            </div>

            <div class="form-group">
                <label>Username </label> <span class="label label-danger pull-right"></span>
                <input type="text" class="form-control" name="username" id="username" value="{{$users->username}}" placeholder="Masukan Username" autocomplete="off" required/>
            </div>

            <div class="form-group">
                <label>Password (kosongkan jika tidak dirubah)</label> <span class="label label-danger pull-right password_error"></span>
                <input type="text" class="form-control" name="password" id="password" value="" placeholder="Password" autocomplete="off" />
            </div>

            <button type="submit" class="btn btn-success yes_save"> Update</button>
        </form>
        </div>
    </div>



<script type="text/javascript">
$('.edit_user').click(function(){
	$('.username_error').text('');
	$('.fullname_error').text('');

	$('.password_error').text('');
	$('.level_error').text('');
	$('.status_error').text('');
	$('.email_error').text('');
	$('#form_users').find("input[type=text], select").val("");


	var val = $(this).get(0).id;
	var dt = val.split('Þ');
	$('#id_user').val(dt[0]);
	$('#username').val(dt[1]);
	$('#fullname').val(dt[2]);
	$('#status').val(dt[5]);
	$('#email').val(dt[3]);
	$('#level').val(dt[4]);
	$('#password').val(dt[6]);
	$('#akses').val(dt[7]);
	$('#frm_user').modal({
		backdrop: 'static',
		keyboard: false
	});
	$('#frm_user').modal('show');
});

    function validateEmail(email) {
        var re = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
        return re.test(email);
    }

    $('#fullname').on('change', function(){
       if($('#same_as_profile').prop('checked')){
        $('#kontak_person').val($(this).val());
       }
    });

    $("#same_as_profile").on('click', function() {
        var nama = $("#fullname").val();
        var hp = $("#hp").val();
        var lnama = $(".label-nama-pelanggan").text();
        var lhp = $(".label-hp").text();
        if ($("#same_as_profile:checked").length) {
            if (nama != '' && hp != '') {
                $("#kontak_person").val(nama);
                $("#hp_kontak_person").val(hp);
            } else {
                alert('Nama lengkap dan no hp tidak boleh kosong!');
                return false;
            }
        } else {
            $("#kontak_person").val(null);
            $("#hp_kontak_person").val(null);
        }
    });

    $('.area').change(function() {
        if ($(this).val() != '') {
            var select = $(this).attr('id');
            var value = $(this).val();
            var dependent = $(this).data('dependent');
            var _token = $('input[name="_token"]').val();
            $.ajax({
                url: "{{ route('area') }}",
                method: "POST",
                data: {
                    select: select,
                    value: value,
                    dependent: dependent,
                    _token: _token
                },
                success: function(result) {
                    console.log('#' + dependent);
                    $('#' + dependent).html(result);
                },
                error: function(XMLHttpRequest, textStatus, errorThrown) {
                    console.log(XMLHttpRequest);
                }
            });
        }
    });
    $('#negara').change(function() {
        $('#provinsi').val(' ');
        $('#kota').val(' ');
    });

    $('#provinsi').change(function() {
        $('#kota').val(' ');
    });

// $('.yes_save').click(function(){
// 	var fullname = $('#fullname').val();
// 	var password = $('#password').val();
// 	$('.fullname_error').text('');
// 	$('.password_error').text('');
// 	if(fullname <= 0 || fullname == '') {
// 		$('.fullname_error').text('Fullname harus diisi');
// 		return false;
// 	}

// 	var dt = $('#form_users').serialize();
// 	var url = "{{ URL('user/update') }}";

// 	$.ajax({
// 		data:dt,
// 		type:'POST',
// 		url : url,
// 		success:function(response){
//             console.log(response);
// 			if(response == 'taken'){
// 				$('.username_error').text('Username sudah digunakan');
// 				return false;
// 			}
// 			if(response > 0){
//                 alert('Profil berhasil di update');
//                 location.reload();
// 				// $('#frm_user').modal('hide');
// 				// $("#id_text").html('<b>Success,</b> Data user telah diupdate');
// 				// $("#success-alert").fadeTo(2000, 500).slideUp(500, function(){
// 				// 	$("#success-alert").alert('close');
// 				// 	location.reload();
//                 // });

// 			}
//         },
//         error:function(error){
//             message = error.responseJSON.errors[Object.keys(error.responseJSON.errors)[0]];
//             console.log(message[0]);
//             alert(message[0]);
//         }
// 	})
// });
</script>
@endsection
