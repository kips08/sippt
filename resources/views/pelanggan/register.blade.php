@extends('layouts.public')
@section('title','Registrasi')
@section('isi')
<span class="login100-form-title p-b-20" style="border-bottom: 1px solid rgb(163, 163, 163);">
    Form Registrasi Pelanggan
</span><br>
@if ( $errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
<div class="container-login100">
    <form class="login100-form" method="post" action="{{ url('registrasipelanggan/store') }}" enctype="multipart/form-data">
        {{ csrf_field() }}
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 wrap-login1000 mx-auto d-block">
            <span class="p-b-25 p-t-25" style="font-size: 20px;">
                1. Profil :
            </span>
            <div class="wrap-input100 validate-input m-t-20" data-validate="kategori is required">
                <span class="label-input100">Kategori *</span><br>
                <label for="" class="label1"><input type="radio" name="type" value="01">Industri</label>
                <label for="" class="label1"><input type="radio" name="type" value="02">Pemerintah</label>
                <label for="" class="label1"><input type="radio" name="type" value="03">Mahasiswa</label>
                <label for="" class="label1"><input type="radio" name="type" value="04">WNI/Perorangan</label>
                <label for="" class="label1"><input type="radio" name="type" value="05">Lain-lain</label>
            </div>
            <div class="wrap-input100 validate-input" data-validate="NIK is required">
                <span class="label-input100 nik"></span>
                <input id="nik" type="number" name="nik" class="input100 {{ $errors->has('nik') ? 'is-invalid' : ''}}" value="{{ old('nik') }}" placeholder="NIK" data-maxlength="16" oninput="this.value=this.value.slice(0,this.dataset.maxlength)" required>
                <!-- <input id="npwp" style="display:none" type="text" name="npwp" data-mask="00.000.000.0-000.000" class="input100 {{ $errors->has('nik') ? 'is-invalid' : ''}}" value="{{ old('nik') }}" placeholder="NPWP"> -->
                <input id="npwp" style="display:none" type="number" name="npwp" class="input100 {{ $errors->has('nik') ? 'is-invalid' : ''}}" value="{{ old('nik') }}" placeholder="NPWP" maxlength="16" >
                <input id="kartu" style="display:none" type="number" name="kartu" class="input100 {{ $errors->has('nik') ? 'is-invalid' : ''}}" value="{{ old('nik') }}" placeholder="Kartu Mahasiswa" maxlength="16">
                <span class="focus-input100"></span>
            </div>

            <div class="wrap-input100 validate-input" data-validate="Name is required">
                <span class="label-input100 nama_label">Nama Lengkap *</span>
                <input type="text" id="nama_pelanggan" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" class="input100 {{ $errors->has('nama_pelanggan') ? 'is-invalid' : ''}}" placeholder="Nama Lengkap" oninput="this.value = this.value.replace(/[^A-Za-z\s]/g, '')" required>
                <span class="focus-input100"></span>
            </div>

            <div class="wrap-input100 validate-input" data-validate="No. Handphone is required">
                <span class="label-input100">No. Handphone *</span>
                <span class="label-input100" style="font-size: 14px;"><br>*Tidak Pakai 0 di awal atau +62</span>
                <input type="number" id="hp" name="hp" class="input100 {{ $errors->has('hp') ? 'is-invalid' : ''}}" value="{{ old('hp') }}" placeholder="Contoh : 8123456789" data-maxlength="13" oninput="this.value=this.value.slice(0,this.dataset.maxlength);this.value = this.value.replace(/^0+/, '')" required>
                <span class="focus-input100"></span>
            </div>
            <div class="wrap-input100 validate-input" data-validate="No. Handphone is required">
                <span class="label-input100 p-b-20">Negara *</span><br>
                <select name="negara" id="negara" class="m-t-5 m-b-10 area {{ $errors->has('negara') ? 'is-invalid' : ''}}" data-dependent="provinsi" required>
                    <option value="" disabled selected>Pilih Negara</option>
                    @if(!empty($negara))
                    @foreach ($negara as $n)
                    <option value="{{$n->ID}}">{{$n->nama_negara}}</option>
                    @endforeach
                    @endif
                </select>
                <span class="focus-input100"></span>
            </div>
            <div id="g_provinsi" class="wrap-input100 validate-input" data-validate="No. Provinsi is required">
                <span class="label-input100 p-b-20">Provinsi *</span><br>
                <select name="provinsi" id="provinsi" class="m-t-5 m-b-10 area {{ $errors->has('provinsi') ? 'is-invalid' : ''}}" data-dependent="kabupaten">
                    <option value="" disabled selected>Pilih Provinsi</option>
                </select>
                <span class="focus-input100"></span>
            </div>

            <div id="g_kabupaten" class="wrap-input100 validate-input" data-validate="No. Kabupaten/Kota is required">
                <span class="label-input100 p-b-20">Kabupaten/Kota *</span><br>
                <select name="kabupaten" id="kabupaten" class="m-t-5 m-b-10 area {{ $errors->has('kabupaten') ? 'is-invalid' : ''}}">
                    <option value="" disabled selected>Pilih Kabupaten/Kota</option>
                </select>
                <span class="focus-input100"></span>
            </div>

            <div class="wrap-input100 validate-input" data-validate="Alamat is required">
                <span class="label-input100 p-b-20">Alamat *</span><br>
                <textarea id="alamat" name="alamat" class="input100 {{ $errors->has('alamat') ? 'is-invalid' : ''}}" rows="3" placeholder="Masukkan Alamat Lengkap" required>{{ old('alamat') }}</textarea>
                <span class="focus-input100"></span>
            </div>
            <div class="wrap-input100 validate-input" data-validate="No. File is required">
                <span class="label-input100 p-b-20 file_ktp"></span><br>
                <input type="file" name="file_ktp" id="filektp" required accept=".png, .jpg, .jpeg, .pdf">
                <small class="form-text text-muted">Tipe .pdf/.png/.jpeg dan besar file max 1 MB</small>
                <span class="focus-input100"></span>
            </div>
            <span class="p-b-25 p-t-25" style="font-size: 20px;">
                2. Narahubung :
            </span>
            <div class="wrap-input100 validate-input m-t-20">
                <span class="label-input100">Sama dengan profil</span>&nbsp;
                <input type="checkbox" id="same_as_profile" name="same_as" value="{{ old('same_as') }}">
            </div>
            <div class="wrap-input100 validate-input m-t-20" data-validate="Name is required">
                <span class="label-input100">Nama Lengkap *</span>
                <input type="text" id="kontak_person" name="kontak_person" class="input100 {{ $errors->has('kontak_person') ? 'is-invalid' : ''}}" value="{{ old('kontak_person') }}" placeholder="Nama Narahubung" required>
                <span class="focus-input100"></span>
            </div>
            <div class="wrap-input100 validate-input" data-validate="No. Handphone is required">
                <span class="label-input100">No. Handphone *</span>
                <input type="number" id="hp_kontak_person" name="hp_kontak_person" class="input100 {{ $errors->has('hp_kontak_person') ? 'is-invalid' : ''}}" value="{{ old('hp_kontak_person') }}" placeholder="HP Narahubung" data-maxlength="13" oninput="this.value=this.value.slice(0,this.dataset.maxlength)" required>
                <span class="focus-input100"></span>
            </div>
            <div class="col-l-12">
                <span class="w-full d-block p-t-20" style="font-size: 20px; border-top: 2px dashed rgb(163, 163, 163);">
                    3. Akun :
                </span>
            </div>
            <div class="wrap-input100 validate-input m-t-20" data-validate="Valid email is required: ex@abc.xyz">
                <span class="label-input100">Email *</span>
                <input type="email" name="emails" class="input100 {{ $errors->has('emails') ? 'is-invalid' : ''}}" value="{{ old('emails') }}" placeholder="Masukkan Email Valid" required>
                <span class="focus-input100"></span>
            </div>
			<div class="wrap-input100 validate-input m-t-20" data-validate="Valid lat is required">
                <span class="label-input100">latitude *</span>
                <input type="text" name="lat" id="lat"  class="input100 {{ $errors->has('lat') ? 'is-invalid' : ''}}" value="{{ old('lat') }}" placeholder="Masukkan latitude" required>
                <span class="focus-input100"></span>
            </div>
			
			 <div class="wrap-input100 validate-input m-t-20" data-validate="Valid lot is required">
                <span class="label-input100">longitude  *</span>
                <input type="text" name="lot" id="lot"  class="input100 {{ $errors->has('lat') ? 'is-invalid' : ''}}" value="{{ old('lot') }}" placeholder="Masukkan longitude" required>
                <span class="focus-input100"></span>
            </div>

            <div class="wrap-input100 validate-input" data-validate="Password is required">
                <span class="label-input100">Password *</span>
                <input type="password" name="password" class="input100 {{ $errors->has('password') ? 'is-invalid' : ''}}" placeholder="Masukkan Password" required>
                <span class="focus-input100"></span>
            </div>

            <div class="wrap-input100 validate-input" data-validate="Ulangi Password is required">
                <span class="label-input100">Ulangi Password *</span>
                <input type="password" name="password_confirmation" class="input100 {{ $errors->has('password_confirmation') ? 'is-invalid' : ''}}" placeholder="Ulangi Password" required>
                <span class="focus-input100"></span>
            </div>

            <div class="wrap-input100">
                <div class="form-group">
					<div class="row">
						<div class="col-lg-6">
							<input type="text" name="capcha" class="form-control <?= (@$validation['capcha']) ? 'is-invalid' : '' ?>" placeholder="Kode Verifikasi" required>
							<div class="invalid-feedback"><?= @$validation['capcha']; ?></div>
						</div>
						<div class="col-lg-6">
							<div class="imgCaptcha">
								<a href="javascript:void(0)" class="refreshCaptcha" title="Klik untuk refresh">
									<img src="{{ url('create-captcha') }}" >
								</a>
							</div>
						</div>
					</div>
				</div>
            </div>
            <!-- {!! NoCaptcha::renderJs() !!}
            {!! NoCaptcha::display() !!}
            <span class="text-danger col-lg-3 col-form-label">{{ $errors->first('g-recaptcha-response') }}</span> -->
        </div>
        <div class="flex-m w-full m-b-10">
            <div class="wrap-login100-form-btn2 mx-auto d-block m-t-2 ">
                <div class="login100-form-bgbtn"></div>
                <!-- <button type="submit" class="login100-form-btn2" style="color: white;" disabled>REGISTRASI <i class="fa fa-long-arrow-right m-l-5"></i></button> -->
                <button type="submit" class="login100-form-btn2" style="color: white;" >REGISTRASI <i class="fa fa-long-arrow-right m-l-5"></i></button>
            </div>
        </div>
        <div class="flex-m w-full m-b-20">
            <div class="wrap-login100-form-btn2 mx-auto d-block">
                <div class="login100-form-bgbtn" style="background-color: rgb(226, 226, 226);"></div>
                <a class="login100-form-btn2" href="{{ url('/') }}" style="color: rgb(110, 110, 110);">BATAL</a>
            </div>
        </div>
    </form>
</div>
<script src="{{url('assets/js/jquery.mask.min.js')}}"></script>
<script type="text/javascript">
    function isJsonObject(strData) {
        try {
            JSON.parse(strData);
        } catch (e) {
            return false;
        }
        return true;
    }

	var url = "{{ url('create-captcha') }}";
    $(document).ready(function() {
        $(document).on('click','.refreshCaptcha', function(){
			$('.imgCaptcha').empty();
			$('.imgCaptcha').html('<a href="javascript:void(0)" class="refreshCaptcha" title="Klik untuk refresh"><img src="'+url+'"></a>');
        });
		//showPosition(); 		
        $(".nik").text('NIK *');
        $(".file_ktp").text('Berkas KTP');
        $("input[name='type']").on('click', function() {
            var cat = $(this).val();
            if (cat == '01') {
                $("#kartu").val('').prop('required', false).hide();
                $("#nik").val('').prop('required', false).hide();
                $(".nik").text('NPWP *');
                $(".nama_label").text('Nama Perusahaan *');
                $(".file_ktp").text('Berkas NPWP *');
                $("#npwp").show().prop('required', true);
                //hanyaAngka();
            } else if (cat == '02') {
                $("#kartu").val('').prop('required', false).hide();
                $("#nik").val('').prop('required', false).hide();
                $(".nik").text('NPWP *');
                $(".nama_label").text('Nama Lengkap *');
                $(".file_ktp").text('Berkas NPWP *');
                $("#npwp").show().prop('required', true);
                //hanyaAngka();
            } else if (cat == '03') {
                //hanyaAngka();
                $("#nik").val('').prop('required', false).hide();
                $("#npwp").val('').prop('required', false).hide();
                $(".nik").text('Kartu Mahasiswa *');
                $(".nama_label").text('Nama Lengkap *');
                $(".file_ktp").text('Berkas Kartu Mahasiswa *');
                $("#kartu").show().prop('required', true);
            } else if (cat == '04') {
                //hanyaAngka();
                $("#kartu").val('').prop('required', false).hide();
                $("#npwp").val('').prop('required', false).hide();
                $(".nik").text('NIK *');
                $(".nama_label").text('Nama Lengkap *');
                $(".file_ktp").text('Berkas KTP *');
                $("#nik").show().prop('required', true);
            } else {
                $("#kartu").val('').prop('required', false).hide();
                $("#npwp").val('').prop('required', false).hide();
                $(".nik").text('NIK *');
                $(".nama_label").text('Nama Lengkap *');
                $(".file_ktp").text('Berkas KTP *');
                $("#nik").show().prop('required', true);
            }
        });
        //negara-prov-kota selector
        function hanyaAngka(evt) {
            var charCode = (evt.which) ? evt.which : event.keyCode
            if (charCode > 31 && (charCode < 48 || charCode > 57))

                return false;
            return true;
        }

        $('.area').change(function() {
			//alert('demo');
            if ($(this).val() != '') {
                var select = $(this).attr('id');
				//alert('demo');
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
                        if (isJsonObject(result)) {
                            var koord = JSON.parse(result);
                            $('#lat').val(koord.lat);
                            $('#lot').val(koord.long);
                        } else {
                            $('#' + dependent).html(result);
                        }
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

            var id = $(this).val();
            //console.log(id);
            if(id == 62){
                $("#g_provinsi").show();
                $("#g_kabupaten").show();
            }else{
                $("#g_provinsi").hide();
                $("#g_kabupaten").hide();
            }

        });
	function showPosition() {
		if (navigator.geolocation) {
			var location_timeout = setTimeout("geolocFail()", 10000);

			navigator.geolocation.getCurrentPosition(function(position) {
				clearTimeout(location_timeout);

				var lat = position.coords.latitude;
				var lng = position.coords.longitude;
				$('#lat').val(lat);
				$('#lot').val(lng);

				//geocodeLatLng(lat, lng);
			}, function(error) {
				clearTimeout(location_timeout);
				geolocFail();
			});
		} else {
			// Fallback for no geolocation
			geolocFail();
		}
	}
	
		
      function showPosition2() {
		//  alert('cek lokasi');
        if(navigator.geolocation) {
			//alert('cek lokasi');
            navigator.geolocation.getCurrentPosition(function(position) {
                //var positionInfo = "Your current position is (" + "Latitude: " + position.coords.latitude + ", " + "Longitude: " + position.coords.longitude + ")";
               // document.getElementById("result").innerHTML = positionInfo;
			   //  alert(position.coords.latitude);
			    $('#lat').val(position.coords.latitude);
				$('#lot').val(position.coords.longitude);
				//$(".lat").text(position.coords.latitude);
            });
        } else {
            alert("Sorry, your browser does not support HTML5 geolocation.");
        }
		
		
       } 
        $('#provinsi').change(function() {
            $('#kota').val('');
        });

        $("#same_as_profile").on('click', function() {
            var nama = $("#nama_pelanggan").val();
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
    });
</script>
@endsection
