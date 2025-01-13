{{-- reset password token {{$token}} --}}

@extends('layouts.public')
@section('title','Reset Password')
@section('isi')
<div class="container-login100">
	<div class="wrap-login100 p-l-50 p-r-50 p-t-20 p-b-30">
		<h3 style="color:#1a9ed6;">
			Reset Password
		</h3>
		<form method="post" action="{{url('resetpassword')}}" class="login100-form validate-form">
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
            <input type="hidden" name="token" value="{{$token ?? old('token') }}" />
			<div class="wrap-input100 validate-input" data-validate="Email is required">
				<span class="label-input100">E-mail</span>
				<input class="input100 @error('email') is-invalid @enderror" type="text" name="email" placeholder="E-mail..." autocomplete="off" value="{{ old('email') }}">
				<span class="focus-input100"></span>
			</div>
            <div class="wrap-input100 validate-input" data-validate="Password is required">
				<span class="label-input100">Password</span>
				<input class="input100 @error('password') is-invalid @enderror" type="password" name="password" placeholder="Password..." autocomplete="off" value="{{ old('password') }}">
				<span class="focus-input100"></span>
			</div>
            <div class="wrap-input100 validate-input" data-validate="Password Confirmation is required">
				<span class="label-input100">Password Confirmation</span>
				<input class="input100 @error('password_confirmation') is-invalid @enderror" type="password" name="password_confirmation" placeholder="Password Confirmation..." autocomplete="off" value="{{ old('password_confirmation') }}">
				<span class="focus-input100"></span>
			</div>
			<div class="flex-m w-full p-b-25" style="border-bottom: 1px dashed rgb(155, 155, 155);">
				<div class="wrap-login100-form-btn2 mx-auto d-block m-t-5">
					<div class="login100-form-bgbtn"></div>
					<button type="submit" class="login100-form-btn2" style="color: white;">Reset Password <i class="fa fa-long-arrow-right m-l-5"></i></button>
				</div>
			</div>
		</form>
	</div>
	<div class="login100-more">
		{{-- @include('page.img_right') --}}
	</div>
</div>
@endsection

