@extends('layouts.public')
@section('title','Login')
@section('isi')
<div class="container-login100">
	<div class="wrap-login100 p-l-50 p-r-50 p-t-20 p-b-30">
		<h3 style="color:#1a9ed6;">
			Login Pengguna
		</h3>
		<form method="post" action="{{ url('/login') }}" class="login100-form validate-form">
			{{ csrf_field() }}
			@if ( session('success'))
			<div class="alert alert-success">
				{{ session('success') }}
			</div>
			@endif
			@if ( session('error'))
			<div class="alert alert-danger">
				{{ session('error') }}
			</div>
			@endif
			<span class="login100-form-title p-b-20"></span>
			<div class="wrap-input100 validate-input" data-validate="Username is required">
				<span class="label-input100">Username/E-mail</span>
				<input class="input100 @error('username') is-invalid @enderror" type="text" name="username" placeholder="Username/E-mail..." autocomplete="off">
				<span class="focus-input100"></span>
			</div>
			<div class="wrap-input100 validate-input" data-validate="Password is required">
				<span class="label-input100">Password</span>
				<input class="input100 @error('password') is-invalid @enderror" id="password" type="password" name="password" placeholder="*************" autocomplete="off">
				<span class="focus-input100"></span>
			</div>
			<div class="wrap-input100 ">
				<input type="checkbox" onclick="myFunction()">&nbsp;Show Password
			</div>
			<div class="contact100-form-checkbox mx-auto d-block">
				<div class="form-group">
					<div class="row">
						<div class="col-lg-6">
							<input type="text" name="capcha" class="form-control <?= (@$validation['capcha']) ? 'is-invalid' : '' ?>" placeholder="Kode Verifikasi">
							<div class="invalid-feedback"><?= @$validation['capcha']; ?></div>
						</div>
						<div class="col-lg-6">
							<div class="imgCaptcha">
								<a href="javascript:void(0)" class="refreshCaptcha" title="Klik untuk refresh">
									<img src="{{ url('create-captcha') }}" style="width: 110%">
								</a>
							</div>
						</div>
					</div>
				</div>
				<!-- {!! NoCaptcha::renderJs() !!}
				{!! NoCaptcha::display() !!}
				<span class="text-danger">{{ $errors->first('g-recaptcha-response') }}</span> -->
			</div>
			<div class="p-l-60">
				<a href="{{url('forgetpassword')}}" style="font-size: 15px;float: right;width: 100%;">Lupa Password?</a>
			</div>
			<div class="flex-m w-full p-b-25" style="border-bottom: 1px dashed rgb(155, 155, 155);">
				<div class="wrap-login100-form-btn2 mx-auto d-block m-t-5">
					<div class="login100-form-bgbtn"></div>
					<!-- <button type="submit" class="login100-form-btn2" style="color: white;" disabled>LOGIN <i class="fa fa-long-arrow-right m-l-5"></i></button> -->
					<button type="submit" class="login100-form-btn2" style="color: white;" >LOGINS<i class="fa fa-long-arrow-right m-l-5"></i></button>
				</div>
			</div>
			<div class="container-login100-form-btn">
				<p style="margin-left:40px; margin-bottom: 10px;">Belum memiliki akun? silahkan klik tombol Registrasi.</p>
				<div class="wrap-login100-form-btn">
					<div class="login100-form-bgbtn" style="background-color: rgb(226, 226, 226);"></div>
					<a class="login100-form-btn" href="{{ url('/registrasipelanggan') }}" style="color: rgb(110, 110, 110);">REGISTRASI</a>
				</div>
			</div>
		</form>
	</div>
	<div class="login100-more">
		@include('page.img_right')
	</div>
</div>

<script type="text/javascript">
	var url = "{{ url('create-captcha') }}";
	$(document).ready(function(){
        $(document).on('click','.refreshCaptcha', function(){
			$('.imgCaptcha').empty();
			$('.imgCaptcha').html('<a href="javascript:void(0)" class="refreshCaptcha" title="Klik untuk refresh"><img src="'+url+'"></a>');
        });

    });

	function myFunction() {
		var x = document.getElementById("password");
		if (x.type === "password") {
			x.type = "text";
		} else {
			x.type = "password";
		}
	}
</script>
@endsection
