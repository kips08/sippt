<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>@yield('title')- SIPPT BPPI</title>
	
	<meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>

<!-- bootstrap 3.0.2 -->
	<link href="{{url('assets/theme_admin/css/bootstrap.min.css')}}" rel="stylesheet" type="text/css" />
	<link href="{{url('assets/theme_admin/css/font-awesome.min.css')}}" rel="stylesheet" type="text/css" />
	<link href="{{url('assets/theme_admin/css/ionicons.min.css')}}" rel="stylesheet" type="text/css" />
	<link href="{{url('assets/theme_admin/css/AdminLTE.css')}}" rel="stylesheet" type="text/css" />
	<link href="{{url('assets/theme_admin/css/jquery-ui-1.8.21.custom.css')}}" rel="stylesheet" type="text/css" />
	<link href="{{url('assets/bootstrap-toggle/css/bootstrap-toggle.css')}}" rel="stylesheet" type="text/css" />
	<link href="{{url('assets/theme_admin/css/custome.css')}}" rel="stylesheet" type="text/css" />
	
	 <!-- external libs from cdnjs -->
      <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
      <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.11.4/jquery-ui.min.js"></script>
      <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/PapaParse/4.1.2/papaparse.min.js"></script>
      <script src="https://cdn.plot.ly/plotly-basic-latest.min.js"></script>
        <!-- PivotTable.js libs from ../dist -->
      <link rel="stylesheet" type="text/css" href="dist/pivot.css">
      <script type="text/javascript" src="dist/pivot.js"></script>
	  <script type="text/javascript" src="dist/plotly_renderers.js"></script>
       <style>
            body {font-family: Verdana;}
       </style>

        <!-- optional: mobile support with jqueryui-touch-punch -->
      <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui-touch-punch/0.2.3/jquery.ui.touch-punch.min.js"></script>
		
	
	<!-- AdminLTE App -->
	
	 <script type="text/javascript">
    // This example loads the "Canadian Parliament 2012"
    // dataset from a CSV instead of from JSON.

      $(function(){

        var derivers = $.pivotUtilities.derivers;
        var renderers = $.extend($.pivotUtilities.renderers,
            $.pivotUtilities.plotly_renderers);

        $.getJSON("mps.json", function(mps) {
            $("#output").pivotUI(mps, {
                renderers: renderers,
                cols: ["Party"], rows: ["Province"],
                rendererName: "Horizontal Stacked Bar Chart",
                rowOrder: "value_a_to_z", colOrder: "value_z_to_a",
            });
        });
     });
        </script>
	
	<!-- Waktu -->
	<script type="text/javascript">
    $(document).ready(function(){    
      $(".jam").clock({"format":"24","calendar":"false"});
    });    
  </script>
	
</head>
<body class="skin-blue layout-top-nav">
	<!-- header logo: style can be found in header.less -->
	<header class="header">
		<a href="home" class="logo" style="text-align:center;">
			<!-- Add the class icon to your logo image or logo icon to add the margining -->
			<div>SIPPT BPPI</div>
		</a>

		<!-- Header Navbar: style can be found in header.less -->
		<nav class="navbar navbar-static-top" role="navigation">
			<!-- Sidebar toggle button-->
			
			<div class="navbar-right">
				
			</div>
		</nav>
	</header>
	<div class="wrapper row-offcanvas row-offcanvas-left">
		<!-- Left side column. contains the logo and sidebar -->
		

		<!-- Right side column. Contains the navbar and content of the page -->
		<aside class="right-side">                
			<!-- Content Header (Page header) -->
					<section class="content-header">
				<h1>Dashboard Pelanggan
								
				</h1>
				<ol class="breadcrumb">
					<li> 
						<i class="fa fa-calendar"></i> <?php echo date('d F Y'); ?> &nbsp; 
						<i class="fa fa-clock-o"></i> <span  class="jam"></span>
					</li>
				</ol>
			</section>

			<!-- Main content -->
			<section class="content">
				  <div id="output" style="margin: 30px;"></div>

			</section><!-- /.content -->
		</aside><!-- /.right-side -->
	</div><!-- ./wrapper -->
</body>
</html>