@extends('layouts.public')
@section('title','Home')
@section('isi')
<!--begin::Signin-->
<div class="kt-login__form">
	<div class="kt-login__title">
		<h4>Login Pengguna</h4>
	</div>

	<!--begin::Form-->
	<form method="post" action="{{ url('/login') }}" class="kt-form">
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
		<div class="form-group">
			<input class="form-control @error('username') is-invalid @enderror" type="text" placeholder="Username" name="username" autocomplete="off">
		</div>
		<div class="form-group">
			<input class="form-control @error('password') is-invalid @enderror" type="password" placeholder="Password" name="password" autocomplete="off">
		</div>
		<div class="form-group">
			<label for="captcha"></label>
			{!! NoCaptcha::renderJs() !!}
			{!! NoCaptcha::display() !!}
			<span class="text-danger">{{ $errors->first('g-recaptcha-response') }}</span>
		</div>
		<!--begin::Action-->
		<div class="kt-login__actions">
			<a href="#" class="kt-link kt-login__link-forgot">
				Lupa Password ?
			</a>
			<input type="submit" class="btn btn-primary btn-elevate kt-login__btn-primary" value="Login">
		</div>
		<!--end::Action-->
	</form>
	<!--end::Form-->

	<!--begin::Divider-->
	<div class="kt-login__divider">
		<div class="kt-divider">
			<span></span>
			<span>Belum memiliki akun? silahkan klik tombol Registrasi</span>
			<span></span>
		</div>
	</div>
	<!--end::Divider-->

	<!--begin::Options-->
	<div class="kt-login__options">
		<a href="{{ url('/registrasipelanggan') }}" class="btn btn-info kt-btn">
			<i class="fa fa-twitter"></i>
			Registrasi
		</a>
	</div>
	<!--end::Options-->
</div>
<!--end::Signin-->
@endsection