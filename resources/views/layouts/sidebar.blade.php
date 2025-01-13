  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="#" class="brand-link">
       <img src="{{url('lte/dist/img/sipipit2.png')}}" alt="AdminLTE Logo">
    </a>
    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
		  <?PHP
		  if (Session::get('_POTO') == 0){
		  $POTO = "user.png";
		  }else
		  {
		  $POTO = Session::get('_POTO');
		  }
		  ?>
          <a href="{{ url('/photo') }}" class="d-block"><img src="{{url('user')}}/{{$POTO}}" class="img-circle elevation-2" alt="User Image"></a>
        </div>
        <div class="info">
          <a href="{{ url('/photo') }}" class="d-block">Selamat Datang <br> {{Session::get('_NAME')}}</a>
          <a href="{{ url('/user/editprofile') }}" class="d-block">Edit Profil</a>
		  <a href="{{ url('/logout') }}" class="d-block">Logout</a>

        </div>
      </div>
	 <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->

		    <li class="nav-item">
            <a href="{{ url('/') }}" class="nav-link">
              <i class="nav-icon fas fa-th"></i>
			 <span>Beranda</span>
            </a>
             </li>

		 @if(Session::get('_PENGAJUAN')>0)
		 @if (substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan' || substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan')
		 <li class="nav-item has-treeview menu-open">
		 <a href="#" class="nav-link">
            <i class="nav-icon fas fas fa-edit"></i>
              <p>
                Pengajuan Layanan
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
	    <ul class="nav nav-treeview">

		<li class="nav-item"><a href="{{ url('/pengajuan') }}" class="nav-link {{ Request::is('pengajuan*')? 'active' : '' }}"><i class="far fa-circle nav-icon"></i> Pengujian</a></li>


        <li class="{{ Request::is('kalibrasi*')? 'active' : '' }} nav-item"><a href="#" class="nav-link"><i class="far fa-circle nav-icon"></i> Kalibrasi</a></li>
		<li class="{{ Request::is('Sertifikasip*')? 'active' : '' }} nav-item"><a href="#" class="nav-link"><i class="far fa-circle nav-icon"></i> Sertifikasi Produk</a></li>
		<li class="{{ Request::is('Sertifikasim*')? 'active' : '' }} nav-item"><a href="#" class="nav-link"><i class="far fa-circle nav-icon"></i> Sertifikasi Mutu</a></li>
		<li class="{{ Request::is('Pelatihan*')? 'active' : '' }} nav-item"><a href="#" class="nav-link"><i class="far fa-circle nav-icon"></i>Pelatihan</a></li>
		<li class="{{ Request::is('Konsultasi*')? 'active' : '' }} nav-item"><a href="#" class="nav-link"><i class="far fa-circle nav-icon"></i>Konsultasi</a></li>
		<li class="{{ Request::is('RancangBangun*')? 'active' : '' }} nav-item"><a href="#" class="nav-link"><i class="far fa-circle nav-icon"></i>Rancang Bangun</a></li>
		<li class="{{ Request::is('Rekayasa*')? 'active' : '' }} nav-item"><a href="#" class="nav-link"><i class="far fa-circle nav-icon"></i>Rekayasa dan Penelitian</a></li>
		<li class="{{ Request::is('Lainya*')? 'active' : '' }} nav-item"><a href="#" class="nav-link"><i class="far fa-circle nav-icon"></i>Lainya</a></li>

		 @if(Session::get('_INPUTHASIL')>0)
				<li class="{{ Request::is('pengajuan')? 'active' : '' }} nav-item" class="nav-item"><a href="{{ URL('/pengajuan/list') }}"><i class="fa fa-folder-open-o"></i>Input Hasil Uji</a></li>
		 @endif

	    </ul>
	</li>
	 @endif
	 @endif

	@if (Session::get('_JNSUJI') > 0 || Session::get('_DTUJI') > 0)
	<li class="{{ Request::is('data_pengajuan*') ||  Request::is('jns_uji*') || Request::is('approval*') ? 'active' : '' }} nav-item has-treeview">

	 @if (Session::get('_LEVEL_NAME') == 'Admin')
		<a href="#" class="nav-link">
			<i class="nav-icon fas fa-credit-card"></i>
			<span>Workflow</span>
			<i class="right fas fa-angle-left"></i>
		</a>
		@else



	@endif
		<ul class="nav nav-treeview">
		@if (Session::get('_JNSUJI') > 0)
		    <li class="{{ Request::is('jns_uji*') || Request::is('approval*') ? 'active' : '' }} nav-item"><a href="{{ url('/jns_uji') }}" class="nav-link"><i class="far fa-circle nav-icon"></i> Jenis Pengujian</a></li>
		@endif
		@if (Session::get('_DTUJI') > 0)
		    <li class="nav-item"><a href="{{ url('/DataPengajuan') }}" class="nav-link {{ Request::is('DataPengajuan*') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i> Pengujian</a></li>
		@endif
		</ul>
		@endif


     @if(substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan' || substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Bendahara' || substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' || substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI' || substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan')

		 <li class="nav-item has-treeview menu-open">
		 <a href="#" class="nav-link">
            <i class="nav-icon fas fas fa-edit"></i>
              <p>
                Kontrak
              </p>
            </a>

	    <ul class="nav nav-treeview">
		 @if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Bendahara')
        <li class="nav-item">
		<a href="{{ url('/kontrakv1') }}" class="nav-link {{ Request::is('depan2*')? 'active' : '' }}"><i class="far fa-circle nav-icon"></i> Order Kontrak</a></li>
        @endif
			<li class="nav-item">
        <a href="{{ url('/kontrakv2') }}" class="nav-link {{ Request::is('kontrak*')? 'active' : '' }}">
            <i class="far fa-circle nav-icon"></i>

            @if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan')
                Daftar Kontrak
            @else
                Master Kontrak
            @endif

            </a>
        </li>

        @if(substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai')
            <li class="nav-item"><a href="{{ url('/pengajuan_kontrak') }}" class="nav-link {{ Request::is('pengajuan_kontrak*') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i>Daftar Pengajuan Kontrak</a></li>
        @endif


	    </ul>

	</li>

 @endif

 @if(substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai')

	<li class="nav-item has-treeview menu-open">
		 <a href="#" class="nav-link">
            <i class="nav-icon fas fas fa-edit"></i>
              <p>
                Kontrak
              </p>
            </a>
	    <ul class="nav nav-treeview">
            <li class="nav-item"><a href="{{ url('/pengajuan_kontrak') }}" class="nav-link {{ Request::is('pengajuan_kontrak*') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i>Daftar Pengajuan Kontrak</a></li>
	    </ul>
	</li>
 @endif


	@if (Session::get('_KM') > 0 || Session::get('_KAT_KM') > 0)
	<li class="{{ Request::is('knowledge_managemnent*') || Request::is('kategori_km*') ? 'active' : '' }} nav-item has-treeview">

		<a href="#" class="nav-link">
			<i class="nav-icon fas fa-tree"></i>
			<span>KM</span>
			<i class="fas fa-angle-left right"></i>
		</a>
		<ul class="nav nav-treeview">
		@if (Session::get('_KAT_KM') > 0)
		<li class="{{ Request::is('negara*') || Request::is('kategori_km*') ? 'active' : '' }} nav-item"><a href="{{ url('/kategori_km') }}" class="nav-link"><i class="far fa-circle nav-icon"></i></i> Kategori</a></li>
		@endif
		@if (Session::get('_KM') > 0)
		<li class="{{ Request::is('knowledge_management*') ? 'active' : '' }} nav-item"><a href="{{ url('/knowledge_management') }}" class="nav-link"><i class="far fa-circle nav-icon"></i> Knowledge Management</a></li>
		@endif
		</ul>
	</li>
	@endif

	@if (Session::get('_LEVEL_NAME') == 'Admin')
	<li class="{{ Request::is('survey*') || Request::is('question*') || Request::is('choice*') ? 'active' : '' }} nav-item has-treeview">
       <a href="{{url('/survey')}}" class="nav-link">
              <i class="nav-icon far fa-plus-square"></i>
              <p>
                Survey
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>

	</li>
	@endif


	@if (Session::get('_AREA') > 0 || Session::get('_JP') > 0 || Session::get('_PELANGGAN') > 0 || Session::get('_LAB') > 0 || Session::get('_PARAM') > 0 || Session::get('_TARIF_KEMENKEU') > 0 || Session::get('_UJIPAM') > 0 || Session::get('_LAYANAN') > 0 || Session::get('_ANALIS') > 0 || Session::get('_BIAYA_LAIN') > 0 || Session::get('_BIAYA_LAIN') > 0 || Session::get('_SATKER') >0  || Session::get('_TARGET') >0)
	  <li class="nav-item has-treeview">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-table"></i>
              <p>
                Master
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>


            <ul class="nav nav-treeview">

			@if (Session::get('_AREA') > 0)
			<li class="{{ Request::is('negara*') ? 'active' : '' }} nav-item">
                <a href="{{ url('/negara') }}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Area</p>
                </a>
              </li>

			@endif
			@if (Session::get('_JP') > 0)
			 <li class="{{ Request::is('jenis_pelanggan*') ? 'active' : '' }} nav-item">
                <a href="{{ url('/jenis_pelanggan') }}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Jenis Pelanggan</p>
                </a>
              </li>

			@endif
			@if (Session::get('_PELANGGAN') > 0)

			 <li class="{{ Request::is('pelanggan*') ? 'active' : '' }} nav-item">
                <a href="{{ url('/pelanggan') }}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Pelanggan</p>
                </a>
              </li>

			@endif

			@if (Session::get('_SATKER') > 0)
			<li class="{{ Request::is('satuankerja*') ? 'active' : '' }} nav-item"><a href="{{ url('/satuankerja') }}" class="nav-link"><i class="far fa-circle nav-icon"></i> Satuan Kerja</a></li>
			@endif

			@if (Session::get('_LAB') > 0)
			<li class="{{ Request::is('laboratorium*') ? 'active' : '' }} nav-item">
		    <a href="{{ url('/laboratorium') }}" class="nav-link">
			<i class="far fa-circle nav-icon"></i> Laboratorium</a>
		    </li>
			@endif

			@if (Session::get('_BIAYA_LAIN') > 0)
			<li class="{{ Request::is('kelola-biaya*') ? 'active' : '' }} nav-item"><a href="{{ url('/kelola-biaya') }}" class="nav-link"><i class="far fa-circle nav-icon"></i> Daftar Biaya Lain-Lain</a></li>
			@endif

			@if (Session::get('_TARGET') > 0)
			<li class="{{ Request::is('kelola-target*') ? 'active' : '' }} nav-item"><a href="{{ url('/kelola-target') }}" class="nav-link"><i class="far fa-circle nav-icon"></i> Kelola Target</a></li>
            @endif

            </ul>

          </li>

        {{-- @if(substr(Session::get('_LEVEL_NAME'), 0, 6) != 'Analis' || substr(Session::get('_LEVEL_NAME'), 0, 7) != 'Auditor' || 
          substr(Session::get('_LEVEL_NAME'), 0, 11) != 'Tim Penilai' || substr(Session::get('_LEVEL_NAME'), 0, 12) != 'Lead Auditor' || 
          Session::get('_AKSES') != "ppc")
		      <li class="nav-item has-treeview {{ Request::is('jenis_tarif*','tarif*') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ Request::is('jenis_tarif*','tarif*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-receipt"></i>
                <p>
                Tarif
                <i class="fas fa-angle-left right"></i>
                </p>
            </a>
            <ul class="nav nav-treeview">
                <li class="nav-item"><a href="{{ url('/jenis_tarif') }}" class="nav-link {{ Request::is('jenis_tarif*') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i>Jenis Tarif</a></li>
                <li class="nav-item"><a href="{{ url('/tarif') }}" class="nav-link {{ Request::is('tarif*') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i> Tarif</a></li>
            </ul>
          </li>
        @endif --}}

        @if(Session::get('_LEVEL_NAME') == 'Admin')
            <li class="nav-item has-treeview {{ Request::is('logs*') ? 'menu-open' : '' }}">
                <a href="#" class="nav-link {{ Request::is('logs*') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-user-clock"></i>
                    <p>
                    Log
                    <i class="fas fa-angle-left right"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview">
                    <li class="nav-item"><a href="{{ url('/logs') }}" class="nav-link {{ Request::is('logs*') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i> Log</a></li>
                </ul>
            </li>
        @endif

	@endif

	<li class="nav-item has-treeview">

    @if(substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan' || substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' || substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI')
        <li class="nav-item has-treeview {{ Request::is('jenis_tarif*','tarif*') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ Request::is('jenis_tarif*','tarif*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-receipt"></i>
                <p>
                Tarif
                <i class="fas fa-angle-left right"></i>
                </p>
            </a>
            <ul class="nav nav-treeview">
                <li class="nav-item"><a href="{{ url('/jenis_tarif') }}" class="nav-link {{ Request::is('jenis_tarif*') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i>Jenis Tarif</a></li>
                <li class="nav-item"><a href="{{ url('/tarif') }}" class="nav-link {{ Request::is('tarif*') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i> Tarif SIPPT</a></li>
				<li class="nav-item"><a href="{{ url('/tarifs') }}" class="nav-link {{ Request::is('tarif*') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i> Tarif Simponi</a></li>
				<li class="nav-item"><a href="{{ url('/parameterujis') }}" class="nav-link {{ Request::is('parameterujis*') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i> Simulasi Tarif</a></li>
            </ul>
        </li>
    @endif

    @if(substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai' || substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' || substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI')
        <li class="nav-item has-treeview {{ Request::is('persetujuan_tarif*') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ Request::is('persetujuan_tarif*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-table"></i>
                <p>
                Persetujuan Pengajuan Tarif
                <i class="fas fa-angle-left right"></i>
                </p>
            </a>
            <ul class="nav nav-treeview">
                <li class="nav-item"><a href="{{ url('/persetujuan_tarif') }}" class="nav-link {{ Request::is('persetujuan_tarif*') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i>Daftar Pengajuan Tarif</a></li>
            </ul>
        </li>
    @endif

    @if(Session::get('_AKSES') == "adminbahan")
        <li class="nav-item has-treeview {{ Request::is('jenis_kimia*','bahan_kimia*','pemakaian_bahan*','laporan_transaksi_bahan_kimia*') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ Request::is('jenis_kimia*','bahan_kimia*','pemakaian_bahan*','laporan_transaksi_bahan_kimia*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-cubes"></i>
                <p>
                Manajemen Bahan
                <i class="fas fa-angle-left right"></i>
                </p>
            </a>
            <ul class="nav nav-treeview">
                    {{-- <li class="{{ Request::is('jenis_kimia*') ? 'active' : '' }} nav-item"><a href="{{ url('/jenis_kimia') }}" class="nav-link"><i class="far fa-circle nav-icon"></i> Jenis Kimia</a></li> --}}
                    <li class="nav-item"><a href="{{ url('/jenis_kimia') }}" class="nav-link {{ Request::is('jenis_kimia*') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i> Ketegori Bahan Kimia</a></li>
                    <li class="nav-item"><a href="{{ url('/bahan_kimia') }}" class="nav-link {{ Request::is('bahan_kimia*') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i> Bahan Kimia</a></li>
                    <li class="nav-item"><a href="{{ url('/pemakaian_bahan') }}" class="nav-link {{ Request::is('pemakaian_bahan*') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i> Transaksi Bahan</a></li>
                    <li class="nav-item"><a href="{{ url('/laporan_transaksi_bahan_kimia') }}" class="nav-link {{ Request::is('laporan_transaksi_bahan_kimia*') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i> Laporan Transaksi Bahan</a></li>
            </ul>
        </li>
    @endif



    @if(Session::get('_AKSES') == "adminalat")
        <li class="nav-item has-treeview {{ Request::is('jenis_alat_dan_mesin*','persediaan_alat_dan_mesin*','transaksi_alat_mesin_v4*','laporan_persediaan_peralatan_v2*') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ Request::is('jenis_alat_dan_mesin*','persediaan_alat_dan_mesin*','transaksi_alat_mesin_v4*','laporan_persediaan_peralatan_v2*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-tools"></i>
                <p>
                Manajemen Alat
                <i class="fas fa-angle-left right"></i>
                </p>
            </a>
            <ul class="nav nav-treeview">
                <li class="nav-item"><a href="{{ url('/jenis_alat_dan_mesin') }}" class="nav-link {{ Request::is('jenis_alat_dan_mesin*') ? 'active' : '' }} "><i class="far fa-circle nav-icon"></i> Jenis Alat atau Mesin</a></li>
                <li class="nav-item"><a href="{{ url('/persediaan_alat_dan_mesin') }}" class="nav-link {{ Request::is('persediaan_alat_dan_mesin*') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i> Persediaan Alat atau Mesin</a></li>
                <li class="nav-item"><a href="{{ url('/transaksi_alat_mesin_v4') }}" class="nav-link {{ Request::is('transaksi_alat_mesin_v4*') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i> Transaksi Alat atau Mesin</a></li>
                <li class="nav-item"><a href="{{ url('/laporan_persediaan_peralatan_v2') }}" class="nav-link {{ Request::is('laporan_persediaan_peralatan_v2*') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i> Rekap Peralatan</a></li>
            </ul>
        </li>
    @endif

    @if(substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai')
        {{-- <li class="nav-item has-treeview {{ Request::is('pengajuan_kontrak*') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ Request::is('pengajuan_kontrak*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-table"></i>
                <p>
                Kontrak
                <i class="fas fa-angle-left right"></i>
                </p>
            </a>
            <ul class="nav nav-treeview">
                <li class="nav-item"><a href="{{ url('/pengajuan_kontrak') }}" class="nav-link {{ Request::is('pengajuan_kontrak*') ? 'active' : '' }}"><i class="far fa-circle nav-icon"></i>Daftar Pengajuan Kontrak</a></li>
            </ul>
        </li> --}}
    @endif

	@if (Session::get('_USERS') > 0 || Session::get('_LEVEL') > 0)
	<a href="#" class="nav-link">
      <i class="nav-icon fas fa-users"></i>
        User Management
       <i class="right fas fa-angle-left"></i>
       </p>
       </a>
	   @endif



	   @if (Session::get('_USERS') > 0 || Session::get('_LEVEL') > 0)
		<ul class="nav nav-treeview">

    	@if (Session::get('_LEVEL') > 0)
		<li class="{{ Request::is('level*') ? 'active' : '' }} nav-item"><a href="{{ url('/level') }}" class="nav-link"><i class="far fa-circle nav-icon"></i> Role</a></li>
		@endif

		@if (Session::get('_USERS') > 0)
		<li class="{{ Request::is('users') ? 'active' : '' }} nav-item"><a href="{{ url('/users') }}" class="nav-link"><i class="far fa-circle nav-icon"></i> Pengguna</a></li>
		<li class="{{ Request::is('user/pelanggan') ? 'active' : '' }} nav-item"><a href="{{ url('/user/pelanggan') }}" class="nav-link"><i class="far fa-circle nav-icon"></i> Pelanggan</a></li>
		@endif
		@endif

		</ul>
	</li>

  	  @if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan')

		<a href="{{ url('/User/Profile') }}" class="nav-link"><i class="nav-icon fas fa-users"></i>
		Update Profile

       </p>
       </a>
	  @endif

	 @if (Session::get('_LEVEL_NAME') == 'Admin')
	 <li class="nav-item has-treeview">
      <a href="#" class="nav-link">

			  <i class="nav-icon fas fa-users"></i>
              <p>
                 Pages
                <i class="right fas fa-angle-left"></i>
              </p>
       </a>

		<ul class="nav nav-treeview">
			<li class="{{ Request::is('pages')? 'active' : '' }} nav-item"><a href="{{ URL('/pages') }}" class="nav-link"><i class="far fa-circle nav-icon"></i></i>Halaman Statis</a></li>
			<li class="{{ Request::is('manage-sop')? 'active' : '' }} nav-item"><a href="{{ URL('/manage-sop') }}" class="nav-link"><i class="far fa-circle nav-icon"></i></i>SOP</a></li>
		</ul>
	</li>
	@endif
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>
