<div id="sidebar" class="sidebar sidebar-fixed expandable sidebar-color sidebar-darkblue sidebar-top sidebar-backdrop"
    data-swipe="true" data-dismiss="true">
    <div class="sidebar-inner">
        <div class="ace-scroll flex-grow-1" data-ace-scroll="{}">
            <div class="sidebar-section my-2">
                <!-- the shortcut buttons -->
                <div class="sidebar-section-item fadeable-left">
                    <div class="fadeinable sidebar-shortcuts-mini">
                        <!-- show this small buttons when collapsed -->
                        <span class="btn btn-success p-0 opacity-1"></span>
                        <span class="btn btn-info p-0 opacity-1"></span>
                        <span class="btn btn-orange p-0 opacity-1"></span>
                        <span class="btn btn-danger p-0 opacity-1"></span>
                    </div>

                    <div class="fadeable">
                        <!-- show this small buttons when not collapsed -->
                        <div class="sub-arrow"></div>
                        <div>
                            <button class="btn px-25 py-2 text-95 btn-success opacity-1">
                                <i class="fa fa-signal f-n-hover"></i>
                            </button>

                            <button class="btn px-25 py-2 text-95 btn-info opacity-1">
                                <i class="fa fa-edit f-n-hover"></i>
                            </button>

                            <button class="btn px-25 py-2 text-95 btn-orange opacity-1">
                                <i class="fa fa-users f-n-hover"></i>
                            </button>

                            <button class="btn px-25 py-2 text-95 btn-danger opacity-1">
                                <i class="fa fa-cogs f-n-hover"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <ul class="nav flex-column has-active-border active-on-top active-on-right">
                <li class="nav-item">
                    <a href="{{ url('/') }}" class="nav-link">
                        <i class="nav-icon fa fa-tachometer-alt"></i>
                        <span class="nav-text fadeable">
                            <span>Dashboard</span>
                        </span>
                    </a>

                    <b class="sub-arrow"></b>

                </li>

                @if (Session::get('_PENGAJUAN') > 0)
                    @if (substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' ||
                            substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan' ||
                            substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan')
                        <li class="nav-item has-treeview {{ Request::is('pengajuan*') ? 'active' : '' }}">
                            <a href="{{ url('/pengajuan') }}" class="nav-link">
                                <i class="nav-icon fa fa-cube"></i>
                                <span class="nav-text fadeable">
                                    <span>Pengujian</span>
                                </span>
                            </a>
                            <b class="sub-arrow"></b>
                        </li>
                        <li class="nav-item has-treeview {{ Request::is('kalibrasi*') ? 'active' : '' }}">
                            <a href="{{ url('/kalibrasi') }}" class="nav-link">
                                <i class="nav-icon fa fa-cube"></i>
                                <span class="nav-text fadeable">
                                    <span>Kalibrasi</span>
                                </span>
                            </a>
                            <b class="sub-arrow"></b>
                        </li>
                        <li class="nav-item has-treeview menu-open open">
                            <a href="#" class="nav-link dropdown-toggle">
                                <i class="nav-icon fa fa-cube"></i>
                                <span class="nav-text fadeable">
                                    <span>Sertifikasi</span>
                                </span>
                                <b class="caret fa fa-angle-left rt-n90"></b>
                            </a>
                            <div
                                class="hideable submenu collapse {{ Request::is('Individu*') ? 'show' : '' }} {{ Request::is('Produk*') ? 'show' : '' }} {{ Request::is('Industri*') ? 'show' : '' }} {{ Request::is('Sni*') ? 'show' : '' }}">
                                <ul class="submenu-inner">
                                    <li class="nav-item {{ Request::is('Sni*') ? 'active' : '' }}">
                                        <a href="{{ url('/Sni') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Sertifikasi Produk </span>
                                                <span></span>
                                            </span>
                                        </a>
                                    </li>
                                </ul>
                                <ul class="submenu-inner">
                                    <li class="nav-item {{ Request::is('Individu*') ? 'active' : '' }}">
                                        <a href="{{ url('/Individu') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Sertifikasi Profesi</span>
                                                <span></span>
                                            </span>
                                        </a>
                                    </li>
                                </ul>
                                <ul class="submenu-inner">
                                    <li class="nav-item {{ Request::is('Mutu*') ? 'active' : '' }}">
                                        <a href="{{ url('/Mutu') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Sertifikasi Mutu</span>
                                            </span>
                                        </a>
                                    </li>
                                </ul>
                                <ul class="submenu-inner">
                                    <li class="nav-item {{ Request::is('Industri*') ? 'active' : '' }}}">
                                        <a href="{{ url('/Industri') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Industri Hijau</span>
                                            </span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        <li class="nav-item has-treeview menu-open open">
                            <a href="#" class="nav-link dropdown-toggle">
                                <i class="nav-icon fa fa-cube"></i>
                                <span class="nav-text fadeable">
                                    <span>GRK</span>
                                </span>
                                <b class="caret fa fa-angle-left rt-n90"></b>
                            </a>
                            <div
                                class="hideable submenu collapse {{ Request::is('grk*') ? 'show' : '' }} {{ Request::is('Produk*') ? 'show' : '' }} {{ Request::is('Industri*') ? 'show' : '' }} {{ Request::is('Sni*') ? 'show' : '' }}">
                                <ul class="submenu-inner">
                                    <li class="nav-item {{ Request::is('grk/verifikasi') ? 'active' : '' }}">
                                        <a href="{{ url('/grk/verifikasi') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Verifikasi</span>
                                            </span>
                                        </a>
                                    </li>
                                </ul>
                                <ul class="submenu-inner">
                                    <li class="nav-item {{ Request::is('grk/validasi') ? 'active' : '' }}">
                                        <a href="{{ url('/grk/validasi') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Validasi</span>
                                            </span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        <li class="nav-item has-treeview menu-open open">
                            <a href="#" class="nav-link dropdown-toggle">
                                <i class="nav-icon fa fa-cube"></i>
                                <span class="nav-text fadeable">
                                    <span>Pelatihan</span>
                                </span>
                                <b class="caret fa fa-angle-left rt-n90"></b>
                            </a>

                            <div
                                class="hideable submenu collapse {{ Request::is('IDV*') ? 'show' : '' }} {{ Request::is('CPT*') ? 'show' : '' }}">
                                <ul class="submenu-inner">
                                    <li class="nav-item {{ Request::is('IDV*') ? 'active' : '' }}">
                                        <a href="{{ url('/IDV') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Individu</span>
                                                <span></span>
                                            </span>
                                        </a>
                                    </li>
                                </ul>
                                <ul class="submenu-inner">
                                    <li class="nav-item {{ Request::is('CPT*') ? 'active' : '' }}">
                                        <a href="{{ url('/CPT') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Perusahaan</span>
                                            </span>
                                        </a>
                                    </li>
                                </ul>
                            </div>

                        </li>

                        <li class="nav-item has-treeview {{ Request::is('Inspeksi*') ? 'active' : '' }}">
                            <a href="{{ url('/Inspeksi') }}" class="nav-link">
                                <i class="nav-icon fa fa-cube"></i>
                                <span class="nav-text fadeable">
                                    <span>Inspeksi Teknis</span>
                                </span>
                            </a>
                            <b class="sub-arrow"></b>
                        </li>

                        <li class="nav-item has-treeview {{ Request::is('rekayasa*') ? 'active' : '' }}">
                            <a href="{{ url('/rekayasa') }}" class="nav-link">
                                <i class="nav-icon fa fa-cube"></i>
                                <span class="nav-text fadeable">
                                    <span>Teknologi Proses dan Mesin</span>
                                </span>
                            </a>
                            <b class="sub-arrow"></b>
                        </li>
                        <li class="nav-item has-treeview {{ Request::is('Konsultasi*') ? 'active' : '' }}">
                            <a href="{{ url('/Konsultasi') }}" class="nav-link">
                                <i class="nav-icon fa fa-cube"></i>
                                <span class="nav-text fadeable">
                                    <span>Konsultansi</span>
                                </span>
                            </a>
                            <b class="sub-arrow"></b>
                        </li>
                        <li class="nav-item has-treeview {{ Request::is('Inkubator*') ? 'active' : '' }}">
                            <a href="{{ url('/Inkubator') }}" class="nav-link">
                                <i class="nav-icon fa fa-cube"></i>
                                <span class="nav-text fadeable">
                                    <span>Inkubator Bisnis</span>
                                </span>
                            </a>
                            <b class="sub-arrow"></b>
                        </li>

                        <li class="nav-item has-treeview {{ Request::is('rancangbangun*') ? 'active' : '' }}">
                            <a href="{{ url('/rancangbangun') }}" class="nav-link">
                                <i class="nav-icon fa fa-cube"></i>
                                <span class="nav-text fadeable">
                                    <span>Rancang Bangun </span>
                                </span>
                            </a>
                            <b class="sub-arrow"></b>
                        </li>

                        <li class="nav-item has-treeview {{ Request::is('ti*') ? 'active' : '' }}">
                            <a href="{{ url('/ti') }}" class="nav-link">
                                <i class="nav-icon fa fa-cube"></i>
                                <span class="nav-text fadeable">
                                    <span>Teknologi Informasi (TI)</span>
                                </span>
                            </a>
                            <b class="sub-arrow"></b>
                        </li>

                        <li class="nav-item has-treeview {{ Request::is('LL*') ? 'active' : '' }}">
                            <a href="{{ url('/LL') }}" class="nav-link">
                                <i class="nav-icon fa fa-cube"></i>
                                <span class="nav-text fadeable">
                                    <span>Jasa Lainya</span>
                                </span>
                            </a>
                            <b class="sub-arrow"></b>
                        </li>
                    @endif
                @endif

                @if (Session::get('_JNSUJI') > 0 || Session::get('_DTUJI') > 0)
                    @if (Session::get('_LEVEL_NAME') == 'Admin')
                        <li
                            class="nav-item {{ Request::is('data_pengajuan*') || Request::is('jns_uji*') || Request::is('approval*') ? 'active open' : '' }}">

                            <a href="#" class="nav-link dropdown-toggle collapsed">
                                <i class="nav-icon fa fa-desktop"></i>
                                <span class="nav-text fadeable">
                                    <span>Workflow</span>
                                </span>

                                <b class="caret fa fa-angle-left rt-n90"></b>

                            </a>

                            <div class="hideable submenu collapse">
                                <ul class="submenu-inner">
                                    @if (Session::get('_JNSUJI') > 0)
                                        <li
                                            class="nav-item {{ Request::is('jns_uji*') || Request::is('approval*') ? 'active' : '' }}">
                                            <a href="{{ url('/jns_uji') }}" class="nav-link">
                                                <span class="nav-text">
                                                    <span>Modul Layanan</span>
                                                </span>
                                            </a>
                                        </li>
                                    @endif
                                    @if (Session::get('_DTUJI') > 0)
                                        <li class="nav-item {{ Request::is('DataPengajuan*') ? 'active' : '' }}">
                                            <a href="{{ url('/DataPengajuan') }}" class="nav-link">
                                                <span class="nav-text">
                                                    <span>Pengujian</span>
                                                </span>
                                            </a>
                                        </li>
                                    @endif
                                </ul>
                            </div>

                            <b class="sub-arrow"></b>

                        </li>
                    @endif

                    @if (substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' ||
                            substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan' ||
                            substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Bendahara' ||
                            substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' ||
                            substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI' ||
                            substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan')

                        <li class="nav-item has-treeview menu-open">

                            <a href="#" class="nav-link dropdown-toggle collapsed">
                                <i class="nav-icon fa fa-desktop"></i>
                                <span class="nav-text fadeable">
                                    <span>Kontrak</span>
                                </span>
                                <b class="caret fa fa-angle-left rt-n90"></b>
                            </a>
                            <div class="hideable submenu collapse">
                                <ul class="submenu-inner">
                                    @if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Bendahara')
                                        <li class="nav-item {{ Request::is('depan2*') ? 'active' : '' }}">
                                            <a href="{{ url('/kontrakv1') }}" class="nav-link">
                                                <span class="nav-text">
                                                    <span>Order Kontrak</span>
                                                </span>
                                            </a>
                                        </li>
                                    @endif

                                    <li class="nav-item {{ Request::is('kontrak*') ? 'active' : '' }}">
                                        <a href="{{ url('/kontrakv2') }}" class="nav-link">
                                            <span class="nav-text">
                                                @if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan')
                                                    <span>Daftar Kontrak</span>
                                                @else
                                                    <span>Master Kontrak</span>
                                                @endif
                                            </span>
                                        </a>
                                    </li>

                                    @if (substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai')
                                        <li class="nav-item {{ Request::is('pengajuan_kontrak*') ? 'active' : '' }}">
                                            <a href="{{ url('/pengajuan_kontrak') }}" class="nav-link">
                                                <span class="nav-text">
                                                    <span>Daftar Pengajuan Kontrak</span>
                                                </span>
                                            </a>
                                        </li>
                                    @endif
                                </ul>
                            </div>
                            <b class="sub-arrow"></b>
                        </li>


                    @endif


                @endif
                <!--end for row 182-->


                @if (substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai')
                    <li class="nav-item has-treeview menu-open">

                        <a href="#" class="nav-link dropdown-toggle collapsed">
                            <i class="nav-icon fa fa-desktop"></i>
                            <span class="nav-text fadeable">
                                <span>Kontrak</span>
                            </span>
                            <b class="caret fa fa-angle-left rt-n90"></b>
                        </a>
                        <div class="hideable submenu collapse">
                            <ul class="submenu-inner">
                                <li class="nav-item {{ Request::is('pengajuan_kontrak*') ? 'active' : '' }}">
                                    <a href="{{ url('/pengajuan_kontrak') }}" class="nav-link">
                                        <span class="nav-text">
                                            <span>Daftar Pengajuan Kontrak</span>
                                        </span>
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <b class="sub-arrow"></b>

                    </li>
                @endif

                <!-- region KM  -->
                @if (Session::get('_KM') > 0 || Session::get('_KAT_KM') > 0)
                    <li
                        class="nav-item {{ Request::is('knowledge_managemnent*') || Request::is('kategori_km*') ? 'active open' : '' }}">

                        <a href="#" class="nav-link dropdown-toggle collapsed">
                            <i class="nav-icon fa fa-table"></i>
                            <span class="nav-text fadeable">
                                <span>KM</span>
                            </span>
                            <b class="caret fa fa-angle-left rt-n90"></b>
                        </a>
                        <div class="hideable submenu collapse">
                            <ul class="submenu-inner">
                                @if (Session::get('_KAT_KM') > 0)
                                    <li
                                        class="nav-item {{ Request::is('negara*') || Request::is('kategori_km*') ? 'active' : '' }}">
                                        <a href="{{ url('/kategori_km') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Kategori</span>
                                            </span>
                                        </a>
                                    </li>
                                @endif
                                @if (Session::get('_KM') > 0)
                                    <li class="nav-item {{ Request::is('knowledge_management*') ? 'active' : '' }}">
                                        <a href="{{ url('/knowledge_management') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Knowlegde Management</span>
                                            </span>
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </div>

                        <b class="sub-arrow"></b>

                    </li>
                @endif
                <!-- endregion -->

                @if (Session::get('_LEVEL_NAME') == 'Admin')
                    <li
                        class="nav-item {{ Request::is('survey*') || Request::is('question*') || Request::is('choice*') ? 'active' : '' }}">
                        <a href="{{ url('/survey') }}" class="nav-link">
                            <i class="nav-icon far fa-plus-square"></i>
                            <span class="nav-text fadeable">
                                <span>Survey</span>
                            </span>
                        </a>
                        <b class="sub-arrow"></b>
                    </li>
                @endif


                @if (Session::get('_AREA') > 0 ||
                        Session::get('_JP') > 0 ||
                        Session::get('_PELANGGAN') > 0 ||
                        Session::get('_LAB') > 0 ||
                        Session::get('_PARAM') > 0 ||
                        Session::get('_TARIF_KEMENKEU') > 0 ||
                        Session::get('_UJIPAM') > 0 ||
                        Session::get('_LAYANAN') > 0 ||
                        Session::get('_ANALIS') > 0 ||
                        Session::get('_BIAYA_LAIN') > 0 ||
                        Session::get('_BIAYA_LAIN') > 0 ||
                        Session::get('_SATKER') > 0 ||
                        Session::get('_TARGET') > 0)
                    <!--region Master-->
                    <li class="nav-item">
                        <a href="#" class="nav-link dropdown-toggle collapsed">
                            <i class="nav-icon fa fa-edit"></i>
                            <span class="nav-text fadeable">
                                <span>Master</span>
                            </span>
                            <b class="caret fa fa-angle-left rt-n90"></b>
                        </a>

                        <div class="hideable submenu collapse">
                            <ul class="submenu-inner">
                                @if (Session::get('_AREA') > 0)
                                    <li class="nav-item {{ Request::is('negara*') ? 'active' : '' }}">
                                        <a href="{{ url('/negara') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Area</span>
                                            </span>
                                        </a>
                                    </li>
                                @endif
                                @if (Session::get('_JP') > 0)
                                    <li class="nav-item {{ Request::is('jenis_pelanggan*') ? 'active' : '' }}">
                                        <a href="{{ url('/jenis_pelanggan') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Jenis Pelanggan</span>
                                            </span>
                                        </a>
                                    </li>
                                @endif
                                @if (Session::get('_PELANGGAN') > 0)
                                    <li class="nav-item {{ Request::is('pelanggan*') ? 'active' : '' }}">
                                        <a href="{{ url('/pelanggan') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Pelanggan</span>
                                            </span>
                                        </a>
                                    </li>
                                @endif
                                @if (Session::get('_SATKER') > 0)
                                    <li class="nav-item {{ Request::is('satuankerja*') ? 'active' : '' }}">
                                        <a href="{{ url('/satuankerja') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Satuan Kerja</span>
                                            </span>
                                        </a>
                                    </li>
                                @endif
                                @if (Session::get('_LAB') > 0)
                                    <li class="nav-item {{ Request::is('laboratorium*') ? 'active' : '' }}">
                                        <a href="{{ url('/laboratorium') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Laboratorium</span>
                                            </span>
                                        </a>
                                    </li>
                                @endif
                                @if (Session::get('_BIAYA_LAIN') > 0)
                                    <li class="nav-item {{ Request::is('kelola-biaya*') ? 'active' : '' }}">
                                        <a href="{{ url('/kelola-biaya') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Daftar Biaya Lain-Lain</span>
                                            </span>
                                        </a>
                                    </li>
                                @endif
                                @if (Session::get('_TARGET') > 0)
                                    <li class="nav-item {{ Request::is('kelola-target*') ? 'active' : '' }}">
                                        <a href="{{ url('/kelola-target') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Kelola Target</span>
                                            </span>
                                        </a>
                                    </li>
                                @endif


                                @if (Session::get('_LEVEL_NAME') == 'Admin')
                                    <li class="nav-item {{ Request::is('sertifikasi*') ? 'active' : '' }}">
                                        <a href="#" class="nav-link">
                                            <span class="nav-text">
                                                <span>Jenis Sertifikasi</span>
                                            </span>
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </div>

                        <b class="sub-arrow"></b>

                    </li>

                    <!-- endmaster -->

                    <!-- sampai disini disebelah row 251 -->
                    {{-- @if (Session::get('_AKSES') != 'analis' || Session::get('_AKSES') != 'ppc')
        <!-- <li class="nav-item {{ Request::is('jenis_tarif*','tarif*') ? 'active open' : '' }}">
        <a href="#" class="nav-link dropdown-toggle collapsed">
          <i class="nav-icon fa fa-table"></i>
          <span class="nav-text fadeable">
            <span>Tarif</span>
          </span>
          <b class="caret fa fa-angle-left rt-n90"></b>
        </a>
        <div class="hideable submenu collapse">
          <ul class="submenu-inner">
            <li class="nav-item {{ Request::is('jenis_tarif*') ? 'active' : '' }}">
              <a href="{{ url('/jenis_tarif') }}" class="nav-link">
                <span class="nav-text">
                  <span>Jenis Tarif</span>
                </span>
              </a>
            </li>
            <li class="nav-item {{ Request::is('tarif*') ? 'active' : '' }}">
              <a href="{{ url('/tarif') }}" class="nav-link">
                <span class="nav-text">
                  <span>Tarif</span>
                </span>
              </a>
            </li>
          </ul>
        </div>

        <b class="sub-arrow"></b>

        </li> -->
        @endif --}}


                    <!-- edit -->
                    @if (Session::get('_LEVEL_NAME') == 'Admin')
                        <li class="nav-item {{ Request::is('logs*') ? 'active open' : '' }}">
                            <a href="{{ url('/logs') }}"
                                class="nav-link {{ Request::is('logs*') ? 'active' : '' }}">
                                <i class="nav-icon far fa-window-restore"></i>
                                <span class="nav-text fadeable">
                                    <span>Logs</span>
                                </span>
                            </a>
                            <b class="sub-arrow"></b>
                        </li>
                    @endif

                @endif

                @if (substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' ||
                        substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan' ||
                        substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' ||
                        substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI')
                    <li class="nav-item">

                        <a href="#" class="nav-link dropdown-toggle collapsed">
                            <i class="nav-icon fa fa-tag"></i>
                            <span class="nav-text fadeable">
                                <span>Tarif</span>
                            </span>

                            <b class="caret fa fa-angle-left rt-n90"></b>
                        </a>

                        <div class="hideable submenu collapse">
                            <ul class="submenu-inner">

                                <!-- <li class="nav-item {{ Request::is('jenis_tarif*') ? 'active' : '' }}">
                <a href="{{ url('/jenis_tarif') }}" class="nav-link">
                  <span class="nav-text">
                    <span>Jenis Tarif</span>
                  </span>
                </a>
              </li> -->
                                <li class="nav-item {{ Request::is('mtarif*') ? 'active' : '' }}">
                                    <a href="{{ url('/mtarif') }}" class="nav-link">
                                        <span class="nav-text">
                                            <span>Tarif</span>
                                        </span>
                                    </a>
                                </li>
                                <!-- <li class="nav-item {{ Request::is('tarif*') ? 'active' : '' }}">
                <a href="{{ url('/parameterujis') }}" class="nav-link">
                  <span class="nav-text">
                    <span>Simulasi Tarif</span>
                  </span>
                </a>
              </li> -->



                            </ul>
                        </div>

                        <b class="sub-arrow"></b>

                    </li>
                @endif

                @if (substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai' ||
                        substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' ||
                        substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI')
                    <li class="nav-item {{ Request::is('persetujuan_tarif*') ? 'active open' : '' }}">

                        <a href="#" class="nav-link dropdown-toggle collapsed">
                            <i class="nav-icon fa fa-tag"></i>
                            <span class="nav-text fadeable">
                                <span>Persetujuan Pengajuan Tarif</span>
                            </span>

                            <b class="caret fa fa-angle-left rt-n90"></b>
                        </a>

                        <div class="hideable submenu collapse">
                            <ul class="submenu-inner">

                                <li class="nav-item {{ Request::is('persetujuan_tarif*') ? 'active' : '' }}">
                                    <a href="{{ url('/persetujuan_tarif') }}" class="nav-link">
                                        <span class="nav-text">
                                            <span>Daftar Pengajuan Tarif</span>
                                        </span>
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <b class="sub-arrow"></b>

                    </li>
                @endif

                @if (Session::get('_AKSES') == 'adminbahan')
                    <li
                        class="nav-item {{ Request::is('jenis_kimia*', 'bahan_kimia*', 'pemakaian_bahan*', 'laporan_transaksi_bahan_kimia*') ? 'active open' : '' }}">

                        <a href="#" class="nav-link dropdown-toggle collapsed">
                            <i class="nav-icon fa fa-tag"></i>
                            <span class="nav-text fadeable">
                                <span>Manajemen Bahan</span>
                            </span>

                            <b class="caret fa fa-angle-left rt-n90"></b>
                        </a>

                        <div class="hideable submenu collapse">
                            <ul class="submenu-inner">

                                <li class="nav-item {{ Request::is('jenis_kimia*') ? 'active' : '' }}">
                                    <a href="{{ url('/jenis_kimia') }}" class="nav-link">
                                        <span class="nav-text">
                                            <span>Ketegori Bahan Kimia</span>
                                        </span>
                                    </a>
                                </li>
                                <li class="nav-item {{ Request::is('bahan_kimia*') ? 'active' : '' }}">
                                    <a href="{{ url('/bahan_kimia') }}" class="nav-link">
                                        <span class="nav-text">
                                            <span>Bahan Kimia</span>
                                        </span>
                                    </a>
                                </li>
                                <li class="nav-item {{ Request::is('pemakaian_bahan*') ? 'active' : '' }}">
                                    <a href="{{ url('/pemakaian_bahan') }}" class="nav-link">
                                        <span class="nav-text">
                                            <span>Transaksi Bahan</span>
                                        </span>
                                    </a>
                                </li>
                                <li
                                    class="nav-item {{ Request::is('laporan_transaksi_bahan_kimia*') ? 'active' : '' }}">
                                    <a href="{{ url('/laporan_transaksi_bahan_kimia') }}" class="nav-link">
                                        <span class="nav-text">
                                            <span>Laporan Transaksi Bahan</span>
                                        </span>
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <b class="sub-arrow"></b>

                    </li>
                @endif

                @if (Session::get('_AKSES') == 'adminalat')
                    <li
                        class="nav-item {{ Request::is('jenis_alat_dan_mesin*', 'persediaan_alat_dan_mesin*', 'transaksi_alat_mesin_v4*', 'laporan_persediaan_peralatan_v2*') ? 'active open' : '' }}">

                        <a href="#" class="nav-link dropdown-toggle collapsed">
                            <i class="nav-icon fa fa-tag"></i>
                            <span class="nav-text fadeable">
                                <span>Manajemen Alat</span>
                            </span>

                            <b class="caret fa fa-angle-left rt-n90"></b>
                        </a>

                        <div class="hideable submenu collapse">
                            <ul class="submenu-inner">

                                <li class="nav-item {{ Request::is('jenis_alat_dan_mesin*') ? 'active' : '' }}">
                                    <a href="{{ url('/jenis_alat_dan_mesin') }}" class="nav-link">
                                        <span class="nav-text">
                                            <span>Jenis Alat atau Mesin</span>
                                        </span>
                                    </a>
                                </li>
                                <li class="nav-item {{ Request::is('persediaan_alat_dan_mesin*') ? 'active' : '' }}">
                                    <a href="{{ url('/persediaan_alat_dan_mesin') }}" class="nav-link">
                                        <span class="nav-text">
                                            <span>Persediaan Alat atau Mesin</span>
                                        </span>
                                    </a>
                                </li>
                                <li class="nav-item {{ Request::is('transaksi_alat_mesin_v4*') ? 'active' : '' }}">
                                    <a href="{{ url('/transaksi_alat_mesin_v4') }}" class="nav-link">
                                        <span class="nav-text">
                                            <span>Transaksi Alat atau Mesin</span>
                                        </span>
                                    </a>
                                </li>
                                <li
                                    class="nav-item {{ Request::is('laporan_persediaan_peralatan_v2*') ? 'active' : '' }}">
                                    <a href="{{ url('/laporan_persediaan_peralatan_v2') }}" class="nav-link">
                                        <span class="nav-text">
                                            <span>Rekap Peralatan</span>
                                        </span>
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <b class="sub-arrow"></b>

                    </li>
                @endif

                @if (substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai')
                    {{--
        <li class="nav-item has-treeview menu-open">

          <a href="#" class="nav-link dropdown-toggle collapsed">
            <i class="nav-icon fa fa-desktop"></i>
            <span class="nav-text fadeable">
              <span>Kontrak</span>
            </span>
            <b class="caret fa fa-angle-left rt-n90"></b>
          </a>
          <div class="hideable submenu collapse">
            <ul class="submenu-inner">
              <li class="nav-item {{ Request::is('pengajuan_kontrak*') ? 'active' : '' }}">
        <a href="{{ url('/pengajuan_kontrak') }}" class="nav-link">
          <span class="nav-text">
            <span>Daftar Pengajuan Kontrak</span>
          </span>
        </a>
        </li>
      </ul>
    </div>

    <b class="sub-arrow"></b>

    </li>
    --}}
                @endif

                @if (Session::get('_USERS') > 0 || Session::get('_LEVEL') > 0)

                    <li class="nav-item">

                        <a href="#" class="nav-link dropdown-toggle collapsed">
                            <i class="nav-icon fa fa-tag"></i>
                            <span class="nav-text fadeable">
                                <span>User Management</span>
                            </span>
                            <b class="caret fa fa-angle-left rt-n90"></b>
                        </a>

                        <div class="hideable submenu collapse">
                            <ul class="submenu-inner">
                                @if (Session::get('_LEVEL') > 0)
                                    <li class="nav-item {{ Request::is('level*') ? 'active' : '' }}">
                                        <a href="{{ url('/level') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Role</span>
                                            </span>
                                        </a>
                                    </li>
                                @endif
                                @if (Session::get('_USERS') > 0)
                                    <li class="nav-item {{ Request::is('users') ? 'active' : '' }}">
                                        <a href="{{ url('/users') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Pengguna</span>
                                            </span>
                                        </a>
                                    </li>
                                    <li class="nav-item {{ Request::is('user/pelanggan') ? 'active' : '' }}">
                                        <a href="{{ url('/user/pelanggan') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Pelanggan</span>
                                            </span>
                                        </a>
                                    </li>
                                @endif


                            </ul>
                        </div>

                        <b class="sub-arrow"></b>

                    </li>

                @endif

                @if (Session::get('_LEVEL_NAME') == 'Admin')
                    <li class="nav-item">

                        <a href="#" class="nav-link dropdown-toggle collapsed">
                            <i class="nav-icon fa fa-file"></i>
                            <span class="nav-text fadeable">
                                <span>Pages</span>
                            </span>
                            <b class="caret fa fa-angle-left rt-n90"></b>
                        </a>

                        <div class="hideable submenu collapse">
                            <ul class="submenu-inner">
                                <li class="nav-item {{ Request::is('pages') ? 'active' : '' }}">
                                    <a href="{{ URL('/pages') }}" class="nav-link">
                                        <span class="nav-text">
                                            <span>Halaman Statis</span>
                                        </span>
                                    </a>
                                </li>
                                <li class="nav-item {{ Request::is('manage-sop') ? 'active' : '' }}">
                                    <a href="{{ URL('/manage-sop') }}" class="nav-link">
                                        <span class="nav-text">
                                            <span>SOP</span>
                                        </span>
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <b class="sub-arrow"></b>

                    </li>
                @endif

                <?php //if (Session::get('_LEVEL_NAME') == 'Admin' || Session::get('_AKSES') == 'adminsatker' || substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan')
                ?>
                <li class="nav-item">
                    <a href="{{ url('user/pusat-bantuan') }}" class="nav-link">
                        <i class="nav-icon fa fa-tachometer-alt"></i>
                        <span class="nav-text fadeable">
                            <span>PUSAT BANTUAN</span>
                        </span>
                    </a>
                    <b class="sub-arrow"></b>
                </li>
                <?php //}
                ?>
            </ul>

        </div><!-- /.sidebar scroll -->
        <?php if (Session::get('_POTO') == 0) {
            $srcfoto = 'theme2021/assets/image/avatar/user.png';
        } else {
            $POTO = Session::get('_POTO');
            $srcfoto = "user/$POTO";
        } ?>

        <div class="sidebar-section">
            <div class="sidebar-section-item fadeable-bottom">
                <div class="fadeinable">
                    <div class="pos-rel">
                        <img alt="Alexa's Photo" src="{{ asset($srcfoto) }}" width="42"
                            class="px-1px radius-round mx-2 border-2 brc-secondary-m2" />
                        <span class="bgc-success-tp2 radius-round border-2 brc-white p-1 position-tr mr-1"></span>
                    </div>
                </div>

                <div class="fadeable hideable w-100 bg-transparent shadow-none border-0">
                    <div id="sidebar-footer-bg"
                        class="d-flex align-items-center bgc-primary-tp2 shadow-sm mx-2 mt-2px py-2 radius-t-1 border-x-1 border-t-2 brc-white-tp2">
                        <div class="d-flex mr-auto py-1">
                            <div class="pos-rel">
                                <img alt="Alexa's Photo" src="{{ asset($srcfoto) }}" width="42"
                                    class="px-1px radius-round mx-2 border-2 brc-default-m4" />
                                <span
                                    class="bgc-success-tp2 radius-round border-2 brc-white p-1 position-tr mr-1 mt-1"></span>
                            </div>

                            <div>
                                <span class="text-white font-bolder">Welcome</span>
                                <div class="text-80 text-white-tp1">
                                    {{ Session::get('_NAME') }}
                                </div>
                            </div>
                        </div>

                        <a href="#" class="btn btn-outline-white border-0 p-2 mr-2px ml-4" title="Settings"
                            data-toggle="modal" data-target="#id-ace-settings-modal">
                            <i class="fa fa-cog text-150"></i>
                        </a>

                        <a href="{{ url('/logout') }}" class="btn btn-outline-white border-0 p-2 mr-1"
                            title="Logout">
                            <i class="fa fa-sign-out-alt text-150"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
