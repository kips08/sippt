<!-- search form -->
<a href="#" class="logo">
			<!-- Add the class icon to your logo image or logo icon to add the margining -->
			 <div style="text-align:center; color:#01DF3A; font-weight:600;">Selamat Datang {{Session::get('_LEVEL_NAME')}} SIPPT BPPI</div>
		</a>
<!-- /.search form -->

<ul class="sidebar-menu">
<li class="">
		<a href="{{ url('/') }}">
			<img height="20" src="{{url('assets/theme_admin/img/home.png')}}"> <span>Beranda</span>
		</a>
</li>

<li class="{{ Request::is('demo') ||  Request::is('penerimaan*') ? 'active' : '' }} treeview">

	
	<ul class="treeview-menu">	
	<a href="#">
		<i class="glyphicon glyphicon-stats"></i>
		<span>Dashboard</span>
		<i class="fa fa-angle-left pull-right"></i>
	</a>
	@if(Session::get('_PELANGGAN')>0)
		<li class="{{ Request::is('demo*') ? 'active' : '' }}"><a href="{{ url('/demo') }}"><i class="fa fa-folder-open-o"></i> Pelanggan</a></li>
        <li class="{{ Request::is('penerimaan*') ? 'active' : '' }}"><a href="{{ url('/penerimaan') }}"><i class="fa fa-folder-open-o"></i>Penerimaan</a></li> 	
	@endif	
	
	 
	
    
	</ul>
</li>

<li class="{{ Request::is('demo') ||  Request::is('penerimaan*') ? 'active' : '' }} treeview">

	<a href="#">
		<i class="glyphicon glyphicon-stats"></i>
		<span>Pengajuan</span></span>
		<i class="fa fa-angle-left pull-right"></i>
	</a>
	<ul class="treeview-menu">	



	 @if(Session::get('_PENGAJUAN')>0)
	 	<li class="{{ Request::is('pengajuan')? 'active' : '' }}"><a href="{{ URL('/pengajuan') }}"><i class="fa fa-folder-open-o"></i>Pengajuan</a></li>
	 @endif
	
	
	 @if(Session::get('_INPUTHASIL')>0)
	 	<li class="{{ Request::is('pengajuan')? 'active' : '' }}"><a href="{{ URL('/pengajuan/list') }}"><i class="fa fa-folder-open-o"></i>Input Hasil Uji</a></li>
	 @endif
    
	</ul>
</li>

@if (Session::get('_JNSUJI') > 0 || Session::get('_DTUJI') > 0)
<li class="{{ Request::is('data_pengajuan*') ||  Request::is('jns_uji*') || Request::is('approval*') ? 'active' : '' }} treeview">
 @if (Session::get('_LEVEL_NAME') == 'Admin')
	<a href="#">
		<i class="glyphicon glyphicon-stats"></i>
		<span>Workflow</span>
		<i class="fa fa-angle-left pull-right"></i>
	</a>
	@else
		
	<a href="#">
		<i class="glyphicon glyphicon-stats"></i>
		<span>Data Pengajuan</span>
		<i class="fa fa-angle-left pull-right"></i>
	</a>
	
@endif	
	<ul class="treeview-menu">
	@if (Session::get('_JNSUJI') > 0)
	<li class="{{ Request::is('jns_uji*') || Request::is('approval*') ? 'active' : '' }}"><a href="{{ url('/jns_uji') }}"><i class="fa fa-folder-open-o"></i> Jenis Pengujian</a></li> 
	@endif
	@if (Session::get('_DTUJI') > 0)
	<li class="{{ Request::is('DataPengajuan*') ? 'active' : '' }}"><a href="{{ url('/DataPengajuan') }}"><i class="fa fa-folder-open-o"></i> Pengujian/Kalibrasi</a></li>    
	@endif  
	</ul>
</li>
@endif


@if (Session::get('_KM') > 0 || Session::get('_KAT_KM') > 0) 
<li class="{{ Request::is('knowledge_managemnent*') || Request::is('kategori_km*') ? 'active' : '' }} treeview">

	<a href="#">
		<i class="glyphicon glyphicon-stats"></i>
		<span>Knowledge Management</span>
		<i class="fa fa-angle-left pull-right"></i>
	</a>
	<ul class="treeview-menu">
	@if (Session::get('_KAT_KM') > 0) 
	<li class="{{ Request::is('negara*') || Request::is('kategori_km*') ? 'active' : '' }}"><a href="{{ url('/kategori_km') }}"><i class="fa fa-folder-open-o"></i> Kategori</a></li>    
	@endif
	@if (Session::get('_KM') > 0) 
	<li class="{{ Request::is('knowledge_management*') ? 'active' : '' }}"><a href="{{ url('/knowledge_management') }}"><i class="fa fa-folder-open-o"></i> Knowledge Management</a></li>
	@endif	
	
    
	</ul>
</li>
@endif


@if (Session::get('_SURVEY') > 0) 
<li class="{{ Request::is('survey*') || Request::is('question*') || Request::is('choice*') ? 'active' : '' }}">
		
			<a href="{{url('/survey')}}">
		
			<i class="glyphicon glyphicon-stats"></i> <span>Survey</span>
		</a>
</li>
@endif

@if (Session::get('_AREA') > 0 || Session::get('_JP') > 0 || Session::get('_PELANGGAN') > 0 || Session::get('_LAB') > 0 || Session::get('_PARAM') > 0 || Session::get('_TARIF_KEMENKEU') > 0 || Session::get('_UJIPAM') > 0 || Session::get('_LAYANAN') > 0 || Session::get('_ANALIS') > 0 || Session::get('_BIAYA_LAIN') > 0 || Session::get('_BIAYA_LAIN') > 0 || Session::get('_SATKER') >0  || Session::get('_TARGET') >0)
<li class="{{ Request::is('negara*') || Request::is('provinsi*') || Request::is('kabupaten*') || Request::is('jenis_pelanggan*') || Request::is('pelanggan*') || Request::is('laboratorium*') || Request::is('parameter*') || Request::is('tarif_kemenkeu*') || Request::is('organisasi*')? 'active' : '' }} treeview">

	<a href="#">
		<i class="glyphicon glyphicon-stats"></i>
		<span>Master Data</span>
		<i class="fa fa-angle-left pull-right"></i>
	</a>
	<ul class="treeview-menu">
	@if (Session::get('_AREA') > 0) 
	<li class="{{ Request::is('negara*') || Request::is('provinsi*') || Request::is('kabupaten*') ? 'active' : '' }}"><a href="{{ url('/negara') }}"><i class="fa fa-folder-open-o"></i> Area</a></li>    
	@endif
	@if (Session::get('_JP') > 0) 
	<li class="{{ Request::is('jenis_pelanggan*') ? 'active' : '' }}"><a href="{{ url('/jenis_pelanggan') }}"><i class="fa fa-folder-open-o"></i> Jenis Pelanggan</a></li>
	@endif	
	@if (Session::get('_PELANGGAN') > 0) 
	<li class="{{ Request::is('pelanggan*') ? 'active' : '' }}"><a href="{{ url('/pelanggan') }}"><i class="fa fa-folder-open-o"></i> Pelanggan</a></li>   
	@endif
	@if (Session::get('_LAB') > 0) 
	<li class="{{ Request::is('laboratorium*') ? 'active' : '' }}"><a href="{{ url('/laboratorium') }}"><i class="fa fa-folder-open-o"></i> Laboratorium</a></li>  
	@endif
	@if (Session::get('_TARIF_KEMENKEU') > 0)
	<li class="{{ Request::is('tarif_kemenkeu*') ? 'active' : '' }}"><a href="{{ url('/tarif_kemenkeu') }}"><i class="fa fa-folder-open-o"></i> Tarif Kemenkeu</a></li>  
	@endif
	@if (Session::get('_SATKER') > 0)
	<li class="{{ Request::is('satuankerja*') ? 'active' : '' }}"><a href="{{ url('/satuankerja') }}"><i class="fa fa-folder-open-o"></i> Satuan Kerja</a></li>    
	@endif
	
	@if (Session::get('_LAYANAN') > 0)
	<li class="{{ Request::is('layanan*') ? 'active' : '' }}"><a href="{{ url('/layanan') }}"><i class="fa fa-folder-open-o"></i> Layanan</a></li>    
	@endif
	
		
	@if (Session::get('_UJIPAM') > 0)
	<li class="{{ Request::is('parameter_uji*') ? 'active' : '' }}"><a href="{{ url('/parameter_uji') }}"><i class="fa fa-folder-open-o"></i> Parameter Uji</a></li>    
	@endif
	
	@if (Session::get('_BIAYA_LAIN') > 0)
	<li class="{{ Request::is('kelola-biaya*') ? 'active' : '' }}"><a href="{{ url('/kelola-biaya') }}"><i class="fa fa-folder-open-o"></i> Daftar Biaya Lain-Lain</a></li>    
	@endif
	
    @if (Session::get('_TARGET') > 0)
	<li class="{{ Request::is('kelola-target*') ? 'active' : '' }}"><a href="{{ url('/kelola-target') }}"><i class="fa fa-folder-open-o"></i> Kelola Target</a></li>    
	@endif
    
	</ul>
</li>
@endif

@if (Session::get('_USERS') > 0 || Session::get('_LEVEL') > 0) 
<li class="{{ Request::is('user') ||  Request::is('level*') ? 'active' : '' }} treeview">

	<a href="#">
		<i class="glyphicon glyphicon-stats"></i>
		<span>User Management</span>
		<i class="fa fa-angle-left pull-right"></i>
	</a>
	<ul class="treeview-menu">
	
	@if (Session::get('_LEVEL') > 0)   
	<li class="{{ Request::is('level*') ? 'active' : '' }}"><a href="{{ url('/level') }}"><i class="fa fa-folder-open-o"></i> Role</a></li> 
	@endif
	@if (Session::get('_USERS') > 0) 	
	<li class="{{ Request::is('user') ? 'active' : '' }}"><a href="{{ url('/user') }}"><i class="fa fa-folder-open-o"></i> Users</a></li>   
	@endif   
	
    
	</ul>
</li>
@endif


@if (Session::get('_USERS') > 0) 	
<li class="{{ Request::is('pages') || Request::is('manage-sop') ? 'active' : '' }} treeview">
	<a href="#">
		<i class="glyphicon glyphicon-stats"></i>
		<span>Pages</span></span>
		<i class="fa fa-angle-left pull-right"></i>
	</a>
	<ul class="treeview-menu">	
	 	<li class="{{ Request::is('pages')? 'active' : '' }}"><a href="{{ URL('/pages') }}"><i class="fa fa-folder-open-o"></i>Halaman Statis</a></li>
	 	<li class="{{ Request::is('manage-sop')? 'active' : '' }}"><a href="{{ URL('/manage-sop') }}"><i class="fa fa-folder-open-o"></i>SOP</a></li>
	</ul>
</li>
@endif
</ul>