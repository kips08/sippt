<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    {{-- <title>@yield('title') | SIPPT-BPPI</title> --}}
    <title>@yield('title') | SIPPT-BSKJI</title>

	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!--===============================================================================================-->
	<link rel="icon" type="image/png" href="{{url('assets/theme_home2/images/icons/favicon.ico')}}" />
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="{{url('assets/theme_home2/vendor/bootstrap/css/bootstrap.min.css')}}">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="{{url('assets/theme_home2/fonts/font-awesome-4.7.0/css/font-awesome.min.css')}}">
	<!--===============================================================================================-->
	<!-- <link rel="stylesheet" type="text/css" href="{{url('assets/theme_home2/fonts/Linearicons-Free-v1.0.0/icon-font.min.css')}}"> -->
	<!--===============================================================================================-->
	<!-- <link rel="stylesheet" type="text/css" href="{{url('assets/theme_home2/fonts/iconic/css/material-design-iconic-font.min.css')}}"> -->
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="{{url('assets/theme_home2/vendor/animate/animate.css')}}">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="{{url('assets/theme_home2/vendor/css-hamburgers/hamburgers.min.css')}}">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="{{url('assets/theme_home2/vendor/animsition/css/animsition.min.css')}}">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="{{url('assets/theme_home2/vendor/select2/select2.min.css')}}">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="{{url('assets/theme_home2/vendor/daterangepicker/daterangepicker.css')}}">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="{{url('assets/theme_home2/css/util.css')}}">
	<link rel="stylesheet" type="text/css" href="{{url('assets/theme_home2/css/main.css')}}">
	<!--===============================================================================================-->

	<!-- jQuery 2.0.2 -->
	<script src="{{url('assets/theme_admin/js/jquery.min.js')}}"></script>
	<script src="{{url('assets/theme_admin/js/jquery-ui-1.10.3.js')}}"></script>
	<script src="{{url('assets/theme_admin/js/jquery-ui-1.10.3.min.js')}}"></script>
	<script src="{{url('assets/theme_admin/js/bootstrap.min.js')}}"></script>
</head>

<body style="background-color: #ffffff;">
	<header class="header">
		<nav class="navbar">
			<div class="navbar-header">
				<div class="row">
					<a class="navbar-brand" href="{{ url('/') }}"><img src="{{url('assets/theme_home2/images/litbang_logo_2.png')}}"></a>				
					<img src="{{asset('assets/logo-bsre.png')}}" alt="" style="width: 150px;background: #fff;margin-left: -150px;">
				</div>
			</div>
			<div class="navbar-header">
				<a class="navbar-brand" href="{{ url('/') }}"><img src="{{url('assets/theme_home2/images/sipipit.png')}}"></a>
			</div>
		</nav><!-- end nav -->
	</header><!-- end header -->
	<div class="limiter">
		@yield('isi')
	</div>
	<!--===============================================================================================-->
	<script src="{{url('assets/theme_home2/vendor/jquery/jquery-3.2.1.min.js')}}"></script>
	<script src="{{url('assets/theme_home2/js/main.js')}}"></script>
</body>

</html>
