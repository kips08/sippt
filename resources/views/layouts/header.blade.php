  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="#" class="nav-link">Home</a>
      </li>
      </ul>

    <?php
	$user_id = Auth::user()->id;
	$akses = Session::get('_AKSES');
	$role_id = Session::get('_ROLEID');
	$idsatker = Session::get('_ID_SATKER');

	if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan')
	{
	$proses = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as count'))->where('created_by', Auth::user()->id)->where('status',3)->get();
	$proses = $proses[0]->count;
	}else {
	$proses = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as count'))->where('id_satker', $idsatker)->where('status',3)->get();

	$proses = $proses[0]->count;
	}


	if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Analis' || substr(Session::get('_LEVEL_NAME'), 0, 7) == 'Auditor' || substr(Session::get('_LEVEL_NAME'), 0, 11) == 'Tim Penilai' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Lead Auditor')
	{
	$dataReq = DB::table('tbl_uji_sample')->select(DB::raw('count(DISTINCT tbl_uji_sample.id_sample) as count'))

	->join('tbl_inbox', 'tbl_uji_sample.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
	->where('tbl_inbox.approval_by', $user_id)
	->where('tbl_inbox.status', 1)
	->get();

	$proses = $dataReq[0]->count;

	$proses2 = DB::table('tbl_uji_sample')->select(DB::raw('count(DISTINCT tbl_uji_sample.id_sample) as count'))
				 ->join('tbl_inbox', 'tbl_uji_sample.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
			     ->where('tbl_inbox.approval_by', $user_id)
				 ->where('tbl_inbox.status', 2)
			      ->get();

	$proses2 = $proses2[0]->count;
	$total = $proses + $proses2;

	$link2 = "sampleon";
	$link = "samplein";

	}elseif(substr(Session::get('_LEVEL_NAME'), 0, 8) == 'Penyelia' || substr(Session::get('_LEVEL_NAME'), 0, 30) == 'Manajer/Pengelola Laboratorium')
	{
	$dataReq = DB::table('tbl_uji_sample')->select(DB::raw('count(DISTINCT tbl_uji_sample.id_sample) as count'))

				 ->join('tbl_uji_parameter', 'tbl_uji_sample.id_pengajuan', '=', 'tbl_uji_parameter.id_pengajuan')
				  ->where('tbl_uji_parameter.id_koorlab', $user_id)
				  ->where('tbl_uji_parameter.st',1)
				 ->distinct('tbl_uji_sample.kode_sample')
				 ->get();

	$proses = $dataReq[0]->count;

	$proses2 = DB::table('tbl_uji_sample')->select(DB::raw('count(DISTINCT tbl_uji_sample.id_sample) as count'))
				 ->join('tbl_uji_parameter', 'tbl_uji_sample.id_pengajuan', '=', 'tbl_uji_parameter.id_pengajuan')
				  ->where('tbl_uji_parameter.id_koorlab', $user_id)
				  ->where('tbl_uji_parameter.st',2)
				 ->distinct('tbl_uji_sample.kode_sample')
				 ->get();

	$proses2 = $proses2[0]->count;
	$total = $proses + $proses2;

	$link2 = "sampleon";
	$link = "samplein";

	}
	else
	{

	if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan')
	{
	$proses2 = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as count'))->where('created_by', Auth::user()->id)->where('status',4)->get();


	}else {
	$proses2 = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as count'))->where('id_satker', $idsatker)->where('status',4)->get();
	}
	$proses2 = $proses2[0]->count;
	$total = $proses + $proses2;

	$link = "pending";
	$link2 = "selesai";
	}

    $pengajuanTarif = 0;
    if(substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' || substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI'){
        $pengajuanTarif = DB::table("tbl_pengajuan_tarif")
        ->where("id_satker",$idsatker)
        ->where("status_persetujuan_pjt",0)
        ->where("status_persetujuan_kepala_balai",0)
        ->get()
        ->count();
    }else if(substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai'){
        $pengajuanTarif = DB::table("tbl_pengajuan_tarif")
        ->where("id_satker",$idsatker)
        ->where("status_persetujuan_pjt",2)
        ->where("status_persetujuan_kepala_balai",0)
        ->get()
        ->count();
    }

    $total = $total + $pengajuanTarif;

	?>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <!-- Messages Dropdown Menu -->
      <!-- Notifications Dropdown Menu -->
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
          <i class="far fa-bell"></i>
          <span class="badge badge-warning navbar-badge"><?php echo $total;?></span>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <div class="dropdown-divider"></div>
          <a href="{{ route('DataPengajuan') }}/<?php echo $link;?>" class="dropdown-item">
            <i class="fas fa-envelope mr-2"></i> <b><?php echo $proses;?></b>   Request dalam Proses

          </a>

          <div class="dropdown-divider"></div>
          <a href="{{ route('DataPengajuan') }}/<?php echo $link2;?>" class="dropdown-item">
            <i class="fas fa-file mr-2"></i> <b><?php echo $proses2;?></b>  Request Selesai
          </a>

          @if(substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai' || substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' || substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI')
            <div class="dropdown-divider"></div>
            <a href="{{ url('persetujuan_tarif') }}" class="dropdown-item">
                <i class="fas fa-money mr-2"></i> <b><?php echo $pengajuanTarif;?></b>  Pengajuan Tarif
            </a>
          @endif
        </div>
      </li>
      <li class="nav-item">
        <a class="nav-link" data-widget="control-sidebar" data-slide="true" href="#"><i
            class="fas fa-th-large"></i></a>

      </li>
    </ul>

  </nav>
  <!-- /.navbar -->

