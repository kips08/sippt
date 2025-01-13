@extends('layouts.public')
@section('title','Lupa Password')
@section('isi')
<div class="container-login100">
	<div class="wrap-login100 p-l-50 p-r-50 p-t-20 p-b-30">
		<h3 style="color:#1a9ed6;">
			Lupa Password
		</h3>
		<form method="post" action="{{url('forgetpassword')}}" class="login100-form validate-form">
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

            @foreach ($errors->all() as $error)
                    <li style="color: red;">{{ $error }}</li>
            @endforeach

			<span class="login100-form-title p-b-20"></span>
			<div class="wrap-input100 validate-input" data-validate="Email is required">
				<span class="label-input100">E-mail</span>
				<input class="input100 @error('email') is-invalid @enderror" type="text" name="email" placeholder="E-mail..." autocomplete="off" value="{{ old('email') }}">
				<span class="focus-input100"></span>
			</div>
			<div class="flex-m w-full p-b-25" style="border-bottom: 1px dashed rgb(155, 155, 155);">
				<div class="wrap-login100-form-btn2 mx-auto d-block m-t-5">
					<div class="login100-form-bgbtn"></div>
					<button type="submit" class="login100-form-btn2" style="color: white;">Send Password Reset Link <i class="fa fa-long-arrow-right m-l-5"></i></button>
				</div>
			</div>
		</form>
	</div>
	<div class="login100-more">
		@include('page.img_right')
	</div>
</div>
@endsection
