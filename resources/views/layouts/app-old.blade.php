<!DOCTYPE html>
<!--
This is a starter template page. Use this page to start your new project from
scratch. This page gets rid of all links and provides the needed markup only.
-->
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title>SIPPT-BSKJI</title>

  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="{{url('lte/plugins/fontawesome-free/css/all.min.css')}}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{url('lte/dist/css/adminlte.min.css')}}">
  <link rel="stylesheet" href="{{url('lte/plugins/datatables-bs4/css/dataTables.bootstrap4.css')}}">
  <link href="{{url('assets/theme_admin/css/jquery-ui-1.8.21.custom.css')}}" rel="stylesheet" type="text/css" />

  <link rel="stylesheet" href="{{url('lte/dist/css/paper-bootstrap-wizard.css')}}">
  <link href="https://netdna.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.css" rel="stylesheet">
   <link href='https://fonts.googleapis.com/css?family=Muli:400,300' rel='stylesheet' type='text/css'>



   <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Google Font: Source Sans Pro -->
  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
  <script src="https://ajax.aspnetcdn.com/ajax/jQuery/jquery-3.3.1.min.js"></script>

  <!-- jQuery -->
  <script src="{{url('lte/plugins/jquery/jquery.min.js')}}"></script>

	<!-- Bootstrap 4 -->
  <script src="{{url('lte/plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
	<!-- AdminLTE App -->
  <script src="{{url('lte/dist/js/adminlte.min.js')}}"></script>
	<!-- DataTables -->
  <script src="{{url('lte/plugins/datatables/jquery.dataTables.js')}}"></script>
  <script src="{{url('lte/plugins/datatables/jquery.dataTables.min.js')}}"></script>
  <script src="{{url('lte/plugins/datatables-bs4/js/dataTables.bootstrap4.js')}}"></script>
  <!-- AdminLTE App -->
  <script src="{{url('lte/dist/js/adminlte.min.js')}}"></script>
  <script src="{{url('js/jquery.number.js')}}"></script>





	</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">


@include('layouts/header');
@include('layouts/sidebar');

  <div class="content-wrapper">

    <div class="content">

       <section class="content" class="container-fluid">

       <div class="container-fluid">
        <div class="row">
          <div class="col-lg-12">
		  <div class="card">

				@yield('isi')
            </div>
            </div>
          </div>
          <!-- /.col-md-6 -->
        </div>
        <!-- /.row -->

      </div><!-- /.container-fluid -->

	 </section>
    </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
    <div class="p-3">

    </div>
  </aside>
  <!-- /.control-sidebar -->

  <!-- Main Footer -->
  <footer class="main-footer">
    <!-- To the right -->
    <div class="float-right d-none d-sm-inline">

    </div>
    <!-- Default to the left -->
    {{-- <strong>Copyright © 2020 @ SIPPT-BPPI Kemenperin All rights reserved. --}}
    <strong>Copyright © 2020 @ SIPPT-BSKJI Kemenperin All rights reserved.
  </footer>
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->
  <script src="{{url('js/jquery.number.js')}}"></script>

	<!-- Waktu -->


<!-- AdminLTE for demo purposes -->
<script src="{{url('lte/dist/js/demo.js')}}"></script>



<!-- AdminLTE for demo purposes -->


</body>
</html>
