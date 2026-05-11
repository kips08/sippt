<div id="sidebar" class="sidebar sidebar-fixed expandable sidebar-color sidebar-darkblue sidebar-top sidebar-backdrop"
    data-swipe="true" data-dismiss="true">
    <div class="sidebar-inner">
        <div class="ace-scroll flex-grow-1" data-ace-scroll="{}">


            <ul class="nav flex-column has-active-border active-on-top active-on-right">
                @if (Session::get('_LEVEL_NAME') == 'Pimpinan' || substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Pimpinan Satker')
                    <li class="nav-item">
                        <a href="{{ url('/') }}" class="nav-link">
                            <i class="nav-icon fa fa-tachometer-alt"></i>
                            <span class="nav-text fadeable">
                                <span>Home</span>
                            </span>
                        </a>
                        <b class="sub-arrow"></b>
                    </li>
                    <li class="nav-item has-treeview menu-open {{ Request::is('non-transaksi/*') ? 'open' : '' }}">
                        <a href="#" class="nav-link dropdown-toggle">
                            <i class="nav-icon fa fa-tachometer-alt"></i>
                            <span class="nav-text fadeable">
                                <span>Dashboard</span>
                            </span>
                            <b class="caret fa fa-angle-left rt-n90"></b>
                        </a>
                        <div class="hideable submenu collapse {{ Request::is('non-transaksi/*') ? 'show' : '' }}"">
                            <ul class="submenu-inner">
                                <li class="nav-item {{ Request::is('non-transaksi/pengujian') ? 'active' : '' }}">
                                    <a href="{{ url('/non-transaksi/pengujian') }}" class="nav-link">
                                        <span class="nav-text">
                                            <span>Pengujian</span>
                                            <span></span>
                                        </span>
                                    </a>
                                </li>
                            </ul>
                            <ul class="submenu-inner">
                                <li class="nav-item {{ Request::is('non-transaksi/penyelenggara-uji-profisiensi') ? 'active' : '' }}">
                                    <a href="{{ url('/non-transaksi/penyelenggara-uji-profisiensi') }}" class="nav-link">
                                        <span class="nav-text">
                                            <span>Uji Profisiensi</span>
                                            <span></span>
                                        </span>
                                    </a>
                                </li>
                            </ul>
                            <ul class="submenu-inner">
                                <li class="nav-item {{ Request::is('non-transaksi/produsen-bahan-acuan') ? 'active' : '' }}">
                                    <a href="{{ url('/non-transaksi/produsen-bahan-acuan') }}" class="nav-link">
                                        <span class="nav-text">
                                            <span>Produsen Bahan Acuan</span>
                                            <span></span>
                                        </span>
                                    </a>
                                </li>
                            </ul>
                            <ul class="submenu-inner">
                                <li class="nav-item {{ Request::is('non-transaksi/kalibrasi*') ? 'active' : '' }}">
                                    <a href="{{ url('/non-transaksi/kalibrasi') }}" class="nav-link">
                                        <span class="nav-text">
                                            <span>Kalibrasi</span>
                                            <span></span>
                                        </span>
                                    </a>
                                </li>
                            </ul>
                            <ul class="submenu-inner">
                                <li class="nav-item {{ Request::is('non-transaksi/sertifikasi*') ? 'active' : '' }}">
                                    <a href="{{ url('/non-transaksi/sertifikasi') }}" class="nav-link">
                                        <span class="nav-text">
                                            <span>Sertifikasi</span>
                                        </span>
                                    </a>
                                </li>
                            </ul>
                            <ul class="submenu-inner">
                                <li class="nav-item {{ Request::is('non-transaksi/verifikasi*') ? 'active' : '' }}">
                                    <a href="{{ url('/non-transaksi/verifikasi') }}" class="nav-link">
                                        <span class="nav-text">
                                            <span>Verifikasi</span>
                                        </span>
                                    </a>
                                </li>
                            </ul>
                            <ul class="submenu-inner">
                                <li class="nav-item {{ Request::is('non-transaksi/halal*') ? 'active' : '' }}">
                                    <a href="{{ url('/non-transaksi/halal') }}" class="nav-link">
                                        <span class="nav-text">
                                            <span>Halal</span>
                                        </span>
                                    </a>
                                </li>
                            </ul>
                            <ul class="submenu-inner">
                                <li class="nav-item {{ Request::is('non-transaksi/pelatihan*') ? 'active' : '' }}">
                                    <a href="{{ url('/non-transaksi/pelatihan') }}" class="nav-link">
                                        <span class="nav-text">
                                            <span>Pelatihan Teknis</span>
                                        </span>
                                    </a>
                                </li>
                            </ul>
                            <ul class="submenu-inner">
                                <li class="nav-item {{ Request::is('non-transaksi/inspeksi-teknis*') ? 'active' : '' }}">
                                    <a href="{{ url('/non-transaksi/inspeksi-teknis') }}" class="nav-link">
                                        <span class="nav-text">
                                            <span>Inspeksi Teknis</span>
                                        </span>
                                    </a>
                                </li>
                            </ul>
                            <ul class="submenu-inner">
                                <li class="nav-item {{ Request::is('non-transaksi/teknologi-proses-dan-mesin*') ? 'active' : '' }}">
                                    <a href="{{ url('/non-transaksi/teknologi-proses-dan-mesin') }}" class="nav-link">
                                        <span class="nav-text">
                                            <span>Teknologi Proses dan Mesin</span>
                                        </span>
                                    </a>
                                </li>
                            </ul>

                            <ul class="submenu-inner">
                                <li class="nav-item {{ Request::is('non-transaksi/konsultansi*') ? 'active' : '' }}">
                                    <a href="{{ url('/non-transaksi/konsultansi') }}" class="nav-link">
                                        <span class="nav-text">
                                            <span>Konsultansi</span>
                                        </span>
                                    </a>
                                </li>
                            </ul>
                            <ul class="submenu-inner">
                                <li class="nav-item {{ Request::is('non-transaksi/rancang-bangun*') ? 'active' : '' }}">
                                    <a href="{{ url('/non-transaksi/rancang-bangun') }}" class="nav-link">
                                        <span class="nav-text">
                                            <span>Rancang Bangun</span>
                                        </span>
                                    </a>
                                </li>
                            </ul>
                            <ul class="submenu-inner">
                                <li class="nav-item {{ Request::is('non-transaksi/inkubator-bisnis*') ? 'active' : '' }}">
                                    <a href="{{ url('/non-transaksi/inkubator-bisnis') }}" class="nav-link">
                                        <span class="nav-text">
                                            <span>Inkubator Bisnis</span>
                                        </span>
                                    </a>
                                </li>
                            </ul>

                            <ul class="submenu-inner">
                                <li class="nav-item {{ Request::is('non-transaksi/teknologi-informasi*') ? 'active' : '' }}">
                                    <a href="{{ url('/non-transaksi/teknologi-informasi') }}" class="nav-link">
                                        <span class="nav-text">
                                            <span>Teknologi Informasi (TI)</span>
                                        </span>
                                    </a>
                                </li>
                            </ul>

                            <ul class="submenu-inner">
                                <li class="nav-item {{ Request::is('non-transaksi/jasa-lainnya*') ? 'active' : '' }}">
                                    <a href="{{ url('/non-transaksi/jasa-lainnya') }}" class="nav-link">
                                        <span class="nav-text">
                                            <span>Jasa Lainnya</span>
                                        </span>
                                    </a>
                                </li>
                            </ul>
                            <ul class="submenu-inner">
                                <li class="nav-item {{ Request::is('non-transaksi/proyeksi-penerimaan*') ? 'active' : '' }}">
                                    <a href="{{ url('/non-transaksi/proyeksi-penerimaan') }}" class="nav-link">
                                        <span class="nav-text">
                                            <span>Proyeksi Penerimaan</span>
                                        </span>
                                    </a>
                                </li>
                            </ul>


                        </div>
                    </li>
                @else
                    @if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan')
                    @endif

                    @if (Session::get('_LEVEL_NAME') == 'Admin' ||
                            substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_' ||
                            substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai' ||
                            substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' ||
                            substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI' ||
                            substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Manajer Lembaga')
                        <li class="nav-item">
                            <a href="{{ url('/') }}" class="nav-link">
                                <i class="nav-icon fa fa-tachometer-alt"></i>
                                <span class="nav-text fadeable">
                                    <span>Home</span>
                                </span>
                            </a>
                            <b class="sub-arrow"></b>
                        </li>
                        <li class="nav-item has-treeview menu-open {{ Request::is('non-transaksi/*') ? 'open' : '' }}">
                            <a href="#" class="nav-link dropdown-toggle">
                                <i class="nav-icon fa fa-tachometer-alt"></i>
                                <span class="nav-text fadeable">
                                    <span>Dashboard</span>
                                </span>
                                <b class="caret fa fa-angle-left rt-n90"></b>
                            </a>
                            <div class="hideable submenu collapse {{ Request::is('non-transaksi/*') ? 'show' : '' }}">
                                <ul class="submenu-inner">
                                    <li class="nav-item {{ Request::is('non-transaksi/pengujian') ? 'active' : '' }}">
                                        <a href="{{ url('/non-transaksi/pengujian') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Pengujian</span>
                                                <span></span>
                                            </span>
                                        </a>
                                    </li>
                                </ul>
                                <ul class="submenu-inner">
                                    <li class="nav-item {{ Request::is('non-transaksi/penyelenggara-uji-profisiensi') ? 'active' : '' }}">
                                        <a href="{{ url('/non-transaksi/penyelenggara-uji-profisiensi') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Uji Profisiensi</span>
                                                <span></span>
                                            </span>
                                        </a>
                                    </li>
                                </ul>
                                <ul class="submenu-inner">
                                    <li class="nav-item {{ Request::is('non-transaksi/produsen-bahan-acuan') ? 'active' : '' }}">
                                        <a href="{{ url('/non-transaksi/produsen-bahan-acuan') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Produsen Bahan Acuan</span>
                                                <span></span>
                                            </span>
                                        </a>
                                    </li>
                                </ul>
                                <ul class="submenu-inner">
                                    <li class="nav-item {{ Request::is('non-transaksi/kalibrasi*') ? 'active' : '' }}">
                                        <a href="{{ url('/non-transaksi/kalibrasi') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Kalibrasi</span>
                                                <span></span>
                                            </span>
                                        </a>
                                    </li>
                                </ul>
                                <ul class="submenu-inner">
                                    <li class="nav-item {{ Request::is('non-transaksi/sertifikasi*') ? 'active' : '' }}">
                                        <a href="{{ url('/non-transaksi/sertifikasi') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Sertifikasi</span>
                                            </span>
                                        </a>
                                    </li>
                                </ul>
                                <ul class="submenu-inner">
                                    <li class="nav-item {{ Request::is('non-transaksi/verifikasi*') ? 'active' : '' }}">
                                        <a href="{{ url('/non-transaksi/verifikasi') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Verifikasi</span>
                                            </span>
                                        </a>
                                    </li>
                                </ul>
                                <ul class="submenu-inner">
                                    <li class="nav-item {{ Request::is('non-transaksi/halal*') ? 'active' : '' }}">
                                        <a href="{{ url('/non-transaksi/halal') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Halal</span>
                                            </span>
                                        </a>
                                    </li>
                                </ul>
                                <ul class="submenu-inner">
                                    <li class="nav-item {{ Request::is('non-transaksi/pelatihan*') ? 'active' : '' }}">
                                        <a href="{{ url('/non-transaksi/pelatihan') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Pelatihan Teknis</span>
                                            </span>
                                        </a>
                                    </li>
                                </ul>
                                <ul class="submenu-inner">
                                    <li class="nav-item {{ Request::is('non-transaksi/inspeksi-teknis*') ? 'active' : '' }}">
                                        <a href="{{ url('/non-transaksi/inspeksi-teknis') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Inspeksi Teknis</span>
                                            </span>
                                        </a>
                                    </li>
                                </ul>
                                <ul class="submenu-inner">
                                    <li class="nav-item {{ Request::is('non-transaksi/teknologi-proses-dan-mesin*') ? 'active' : '' }}">
                                        <a href="{{ url('/non-transaksi/teknologi-proses-dan-mesin') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Teknologi Proses dan Mesin</span>
                                            </span>
                                        </a>
                                    </li>
                                </ul>

                                <ul class="submenu-inner">
                                    <li class="nav-item {{ Request::is('non-transaksi/konsultansi*') ? 'active' : '' }}">
                                        <a href="{{ url('/non-transaksi/konsultansi') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Konsultansi</span>
                                            </span>
                                        </a>
                                    </li>
                                </ul>
                                <ul class="submenu-inner">
                                    <li class="nav-item {{ Request::is('non-transaksi/rancang-bangun*') ? 'active' : '' }}">
                                        <a href="{{ url('/non-transaksi/rancang-bangun') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Rancang Bangun</span>
                                            </span>
                                        </a>
                                    </li>
                                </ul>
                                <ul class="submenu-inner">
                                    <li class="nav-item {{ Request::is('non-transaksi/inkubator-bisnis*') ? 'active' : '' }}">
                                        <a href="{{ url('/non-transaksi/inkubator-bisnis') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Inkubator Bisnis</span>
                                            </span>
                                        </a>
                                    </li>
                                </ul>

                                <ul class="submenu-inner">
                                    <li class="nav-item {{ Request::is('non-transaksi/teknologi-informasi*') ? 'active' : '' }}">
                                        <a href="{{ url('/non-transaksi/teknologi-informasi') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Teknologi Informasi (TI)</span>
                                            </span>
                                        </a>
                                    </li>
                                </ul>

                                <ul class="submenu-inner">
                                    <li class="nav-item {{ Request::is('non-transaksi/jasa-lainnya*') ? 'active' : '' }}">
                                        <a href="{{ url('/non-transaksi/jasa-lainnya') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Jasa Lainnya</span>
                                            </span>
                                        </a>
                                    </li>
                                </ul>
                                <ul class="submenu-inner">
                                    <li class="nav-item {{ Request::is('non-transaksi/proyeksi-penerimaan*') ? 'active' : '' }}">
                                        <a href="{{ url('/non-transaksi/proyeksi-penerimaan') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Proyeksi Penerimaan</span>
                                            </span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @else
                        <li class="nav-item">
                            <a href="{{ url('/') }}" class="nav-link">
                                <i class="nav-icon fa fa-tachometer-alt"></i>
                                <span class="nav-text fadeable">
                                    <span>Dashboard</span>
                                </span>
                            </a>
                            <b class="sub-arrow"></b>
                        </li>
                    @endif

                    @if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_')
                        <li class="nav-item has-treeview menu-open {{ Request::is('halal/*') ? 'open' : '' }}">
                            <a href="#" class="nav-link dropdown-toggle">
                                <i class="nav-icon fa fa-cube"></i>
                                <span class="nav-text fadeable">
                                    <span>Pemeriksaan Halal</span>
                                </span>
                                <b class="caret fa fa-angle-left rt-n90"></b>
                            </a>
                            <div
                                class="hideable submenu collapse {{ Request::is('halal/*') ? 'show' : '' }} ">
                                <ul class="submenu-inner">
                                    <li class="nav-item {{ Request::is('halal/login*') ? 'active' : '' }}">
                                        <a href="{{ url('/halal/login') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Login SIHALAL</span>
                                                <span></span>
                                            </span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif

                    @if (substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' ||
                            substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI' ||
                            substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Manajer Lembaga' ||
                            substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai' ||
                            substr(Session::get('_LEVEL_NAME'), 0, 8) == 'Penyelia' ||
                            substr(Session::get('_LEVEL_NAME'), 0, 30) == 'Manajer/Pengelola Laboratorium' ||
                            substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' ||
                            substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan' ||
                            substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Admin Eksekutif')
                        <li class="nav-item {{ Request::is('adendum-lhu*') ? 'active' : '' }}">
                            <a href="{{ url('/adendum-lhu') }}" class="nav-link">
                                <i class="nav-icon fa fa-tachometer-alt"></i>
                                <span class="nav-text fadeable">
                                    <span>Addendum LHU</span>
                                </span>
                            </a>
                            <b class="sub-arrow"></b>
                        </li>
                    @endif

                    @if (substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' ||
                            substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan' ||
                            substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Admin Eksekutif')
                        <li class="nav-item {{ Request::is('lhus*') ? 'active' : '' }}">
                            <a href="{{ url('/lhus') }}" class="nav-link">
                                <i class="nav-icon fa fa-tachometer-alt"></i>
                                <span class="nav-text fadeable">
                                    <span>Laporan LHU</span>
                                </span>
                            </a>
                            <b class="sub-arrow"></b>
                        </li>
                    @endif

                    @if (Session::get('_PENGAJUAN') > 0)

                        @if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan')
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
                            <li class="nav-item has-treeview menu-open {{ Request::is('sertifikasi*') ? 'open' : '' }}">
                                <a href="#" class="nav-link dropdown-toggle">
                                    <i class="nav-icon fa fa-cube"></i>
                                    <span class="nav-text fadeable">
                                        <span>Sertifikasi</span>
                                    </span>
                                    <b class="caret fa fa-angle-left rt-n90"></b>
                                </a>

                                <div class="submenu collapse {{ Request::is('Sni*') ? 'show' : '' }} {{ Request::is('Individu*') ? 'show' : '' }} {{ Request::is('Mutu*') ? 'show' : '' }} {{ Request::is('Industri*') ? 'show' : '' }}">
                                    <ul class="submenu-inner">
                                        <li class="nav-item {{ Request::is('Sni*') ? 'active' : '' }}">
                                            <a href="{{ url('/Sni') }}" class="nav-link">
                                                <span class="nav-text">
                                                    <span>Sertifikasi Produk </span>
                                                </span>
                                            </a>
                                        </li>
                                    </ul>
                                    <ul class="submenu-inner">
                                        <li class="nav-item {{ Request::is('Individu*') ? 'active' : '' }}">
                                            <a href="{{ url('/Individu') }}" class="nav-link">
                                                <span class="nav-text">
                                                    <span>Sertifikasi Profesi</span>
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
                                        <li class="nav-item {{ Request::is('Industri*') ? 'active' : '' }}">
                                            <a href="{{ url('/Industri') }}" class="nav-link">
                                                <span>Industri Hijau</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <li class="nav-item has-treeview menu-open {{ Request::is('grk/*') ? 'open' : '' }} ">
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
                                                    <span></span>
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
                            <li class="nav-item has-treeview menu-open {{ Request::is('IDV*') || Request::is('CPT*') ? 'open' : '' }}">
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
                            <li class="nav-item has-treeview {{ Request::is('rancangbangun*') ? 'active' : '' }}">
                                <a href="{{ url('/rancangbangun') }}" class="nav-link">
                                    <i class="nav-icon fa fa-cube"></i>
                                    <span class="nav-text fadeable">
                                        <span>Rancangbangun </span>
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
                                            @endif @if (Session::get('_DTUJI') > 0)
                                                <li
                                                    class="nav-item {{ Request::is('DataPengajuan*') ? 'active' : '' }}">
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

                        @if (Session::get('_PENGAJUAN') > 0)

                            @if (substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' ||
                                    substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan' ||
                                    substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Admin Eksekutif')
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
                                <li class="nav-item has-treeview menu-open {{ Request::is('Individu*') || Request::is('Produk*') || Request::is('Industri*') || Request::is('Sni*') || Request::is('Mutu*') ? 'open' : '' }}">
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
                                            <li class="nav-item {{ Request::is('Industri*') ? 'active' : '' }}">
                                                <a href="{{ url('/Industri') }}" class="nav-link">
                                                    <span class="nav-text">
                                                        <span>Industri Hijau</span>
                                                    </span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                                <li class="nav-item has-treeview menu-open {{ Request::is('grk*') ? 'open' : '' }}">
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
                                <li class="nav-item has-treeview menu-open {{ Request::is('halal/*') ? 'open' : '' }}">
                                    <a href="#" class="nav-link dropdown-toggle">
                                        <i class="nav-icon fa fa-cube"></i>
                                        <span class="nav-text fadeable">
                                            <span>Pemeriksaan Halal</span>
                                        </span>
                                        <b class="caret fa fa-angle-left rt-n90"></b>
                                    </a>
                                    <div
                                        class="hideable submenu collapse {{ Request::is('halal/biaya*') ? 'show' : '' }} {{ Request::is('halal/biaya/detail*') ? 'show' : '' }} {{ Request::is('halal/audit*') ? 'show' : '' }} {{ Request::is('halal/laporan*') ? 'show' : '' }}  {{ Request::is('halal/invoice*') ? 'show' : '' }} {{ Request::is('halal/arsip*') ? 'show' : '' }}">
                                        <ul class="submenu-inner">
                                            <li class="nav-item {{ Request::is('halal/biaya*') ? 'active' : '' }}">
                                                <a href="{{ url('/halal/biaya') }}" class="nav-link">
                                                    <span class="nav-text">
                                                        <span>Biaya Pelaku Usaha</span>
                                                        <span></span>
                                                    </span>
                                                </a>
                                            </li>
                                        </ul>
                                        <ul class="submenu-inner">
                                            <li class="nav-item {{ Request::is('halal/audit*') ? 'active' : '' }}">
                                                <a href="{{ url('/halal/audit') }}" class="nav-link">
                                                    <span class="nav-text">
                                                        <span>Audit</span>
                                                        <span></span>
                                                    </span>
                                                </a>
                                            </li>
                                        </ul>
                                        <ul class="submenu-inner">
                                            <li class="nav-item {{ Request::is('halal/arsip*') ? 'active' : '' }}">
                                                <a href="{{ url('/halal/arsip') }}" class="nav-link">
                                                    <span class="nav-text">
                                                        <span>Arsip</span>
                                                    </span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                                <li class="nav-item has-treeview menu-open {{ Request::is('IDV*') || Request::is('CPT*') ? 'open' : '' }}">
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

                                <li
                                    class="nav-item has-treeview {{ Request::is('rancangbangun*') ? 'active' : '' }}">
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

                        @if (substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' ||
                                substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan' ||
                                substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Admin Eksekutif' ||
                                substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Bendahara' ||
                                substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' ||
                                substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI' ||
                                substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Manajer Lembaga' ||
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
                                            <li
                                                class="nav-item {{ Request::is('pengajuan_kontrak*') ? 'active' : '' }}">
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
                        <li style="display: none;"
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
                                        @endif @if (Session::get('_KM') > 0)
                                            <li
                                                class="nav-item {{ Request::is('knowledge_management*') ? 'active' : '' }}">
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

                    @if (Session::get('_LEVEL_NAME') == 'Admin' && substr(Session::get('_LEVEL_NAME'), 0, 6) != 'Admin_')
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
                            Session::get('_TARGET') > 0 ||
                            Session::get('_JNSSERT') > 0)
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
                                    @if (Session::get('_LEVEL_NAME') == 'Admin' || substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_')
                                        <li class="nav-item {{ Request::is('negara*') ? 'active' : '' }}">
                                            <a href="{{ url('/negara') }}" class="nav-link">
                                                <span class="nav-text">
                                                    <span>Negara</span>
                                                </span>
                                            </a>
                                        </li>
                                        <li class="nav-item {{ Request::is('provinsi*') ? 'active' : '' }}">
                                            <a href="{{ url('/provinsi') }}" class="nav-link">
                                                <span class="nav-text">
                                                    <span>Provinsi</span>
                                                </span>
                                            </a>
                                        </li>
                                        <li class="nav-item {{ Request::is('kabupaten*') ? 'active' : '' }}">
                                            <a href="{{ url('/kabupaten') }}" class="nav-link">
                                                <span class="nav-text">
                                                    <span>Kabupaten</span>
                                                </span>
                                            </a>
                                        </li>
                                    @endif

                                    @if (Session::get('_LEVEL_NAME') == 'Admin')
                                        <!-- <li class="nav-item {{ Request::is('data-LSPro*') ? 'active' : '' }}">
                                    <a href="{{ url('/data-LSPro') }}" class="nav-link">
                                      <span class="nav-text">
                                        <span>List LSPro</span>
                                      </span>
                                    </a>
                                  </li>
                                  <li class="nav-item {{ Request::is('list-LSPro*') ? 'active' : '' }}">
                                    <a href="{{ url('/list-LSPro') }}" class="nav-link">
                                      <span class="nav-text">
                                        <span>Master LSPro</span>
                                      </span>
                                    </a>
                                  </li>

                                  <li class="nav-item {{ Request::is('list-materi*') ? 'active' : '' }}">
                                    <a href="{{ url('/list-materi') }}" class="nav-link">
                                      <span class="nav-text">
                                        <span>List Materi</span>
                                      </span>
                                    </a>
                                  </li>
                                  <li class="nav-item {{ Request::is('list-pengajar*') ? 'active' : '' }}">
                                    <a href="{{ url('/list-pengajar') }}" class="nav-link">
                                      <span class="nav-text">
                                        <span>Data Pengajar</span>
                                      </span>
                                    </a>
                                </li> -->
                                    @endif

                                    @if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_')
                                        <li class="nav-item {{ Request::is('lhumanage*') ? 'active' : '' }}">
                                            <a href="{{ url('/lhumanage') }}" class="nav-link">
                                                <span class="nav-text">
                                                    <span>LHU</span>
                                                </span>
                                            </a>
                                        </li>
                                        <li class="nav-item {{ Request::is('jns_uji*') ? 'active' : '' }}">
                                            <a href="{{ url('/jns_uji') }}" class="nav-link">
                                                <span class="nav-text">
                                                    <span>Workflow Manage</span>
                                                </span>
                                            </a>
                                        </li>
                                        <li class="nav-item {{ Request::is('kop_surat*') ? 'active' : '' }}">
                                            <a href="{{ url('/kop_surat') }}" class="nav-link">
                                                <span class="nav-text">
                                                    <span>KOP Surat</span>
                                                </span>
                                            </a>
                                        </li>
                                        <li class="nav-item {{ Request::is('isi_surat*') ? 'active' : '' }}">
                                            <a href="{{ url('/isi_surat') }}" class="nav-link">
                                                <span class="nav-text">
                                                    <span>Isi Surat</span>
                                                </span>
                                            </a>
                                        </li>
                                        <li class="nav-item {{ Request::is('keterangan_surat*') ? 'active' : '' }}">
                                            <a href="{{ url('/keterangan_surat') }}" class="nav-link">
                                                <span class="nav-text">
                                                    <span>Keterangan Surat</span>
                                                </span>
                                            </a>
                                        </li>
                                        <li class="nav-item {{ Request::is('judul*') ? 'active' : '' }}">
                                            <a href="{{ url('/judul') }}" class="nav-link">
                                                <span class="nav-text">
                                                    <span>Judul</span>
                                                </span>
                                            </a>
                                        </li>
                                        <li class="nav-item {{ Request::is('logos*') ? 'active' : '' }}">
                                            <a href="{{ url('/logos') }}" class="nav-link">
                                                <span class="nav-text">
                                                    <span>Logo</span>
                                                </span>
                                            </a>
                                        </li>
                                        <li class="nav-item {{ Request::is('footers*') ? 'active' : '' }}">
                                            <a href="{{ url('/footers') }}" class="nav-link">
                                                <span class="nav-text">
                                                    <span>Footers</span>
                                                </span>
                                            </a>
                                        </li>
                                        <li class="nav-item {{ Request::is('footnote*') ? 'active' : '' }}">
                                            <a href="{{ url('/footnote') }}" class="nav-link">
                                                <span class="nav-text">
                                                    <span>Footnote</span>
                                                </span>
                                            </a>
                                        </li>
                                        <li class="nav-item {{ Request::is('wm*') ? 'active' : '' }}">
                                            <a href="{{ url('/wm') }}" class="nav-link">
                                                <span class="nav-text">
                                                    <span>Watermark</span>
                                                </span>
                                            </a>
                                        </li>
                                        <li class="nav-item {{ Request::is('ttd*') ? 'active' : '' }}">
                                            <a href="{{ url('/ttd') }}" class="nav-link">
                                                <span class="nav-text">
                                                    <span>TTD</span>
                                                </span>
                                            </a>
                                        </li>
                                        <li class="nav-item {{ Request::is('simbol*') ? 'active' : '' }}">
                                            <a href="{{ url('/simbol') }}" class="nav-link">
                                                <span class="nav-text">
                                                    <span>Simbol</span>
                                                </span>
                                            </a>
                                        </li>
                                        <li class="nav-item {{ Request::is('tembusan*') ? 'active' : '' }}">
                                            <a href="{{ url('/tembusan') }}" class="nav-link">
                                                <span class="nav-text">
                                                    <span>Tembusan</span>
                                                </span>
                                            </a>
                                        </li>
                                        <li
                                            class="nav-item {{ Request::is('paket_param_analis*') ? 'active' : '' }}">
                                            <a href="{{ url('/paket_param_analis') }}" class="nav-link">
                                                <span class="nav-text">
                                                    <span>Paket Parameter Analis</span>
                                                </span>
                                            </a>
                                        </li>
                                        <li class="nav-item {{ Request::is('paket_params*') ? 'active' : '' }}">
                                            <a href="{{ url('/paket_params') }}" class="nav-link">
                                                <span class="nav-text">
                                                    <span>Paket Parameter</span>
                                                </span>
                                            </a>
                                        </li>
                                        <li class="nav-item {{ Request::is('acuan*') ? 'active' : '' }}">
                                            <a href="{{ url('/acuan') }}" class="nav-link">
                                                <span class="nav-text">
                                                    <span>Acuan</span>
                                                </span>
                                            </a>
                                        </li>
                                        <li class="nav-item {{ Request::is('ketelusuran*') ? 'active' : '' }}">
                                            <a href="{{ url('/ketelusuran') }}" class="nav-link">
                                                <span class="nav-text">
                                                    <span>Ketertelusuran</span>
                                                </span>
                                            </a>
                                        </li>
                                        <li class="nav-item {{ Request::is('nama_alat*') ? 'active' : '' }}">
                                            <a href="{{ url('/nama_alat') }}" class="nav-link">
                                                <span class="nav-text">
                                                    <span>Nama Alat</span>
                                                </span>
                                            </a>
                                        </li>
                                        <li class="nav-item {{ Request::is('metode/pengujian') ? 'active' : '' }}">
                                            <a href="{{ url('/metode/pengujian') }}" class="nav-link">
                                                <span class="nav-text">
                                                    <span>Metode Pengujian</span>
                                                </span>
                                            </a>
                                        </li>
                                        <li class="nav-item {{ Request::is('metode/kalibrasi') ? 'active' : '' }}">
                                            <a href="{{ url('/metode/kalibrasi') }}" class="nav-link">
                                                <span class="nav-text">
                                                    <span>Metode Kalibrasi</span>
                                                </span>
                                            </a>
                                        </li>
                                        <li class="nav-item {{ Request::is('persyaratan-dokumen-sertifikasi') ? 'active' : '' }}">
                                            <a href="{{ url('/persyaratan-dokumen-sertifikasi') }}" class="nav-link">
                                                <span class="nav-text">
                                                        <span>Persyaratan Dokumen <br/>
                                                            Sertifikasi</span>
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
                        @endif

                    @endif

                    @if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Bendahara' || substr(Session::get('_LEVEL_NAME'), 0, 7) == 'Auditor' || substr(Session::get('_LEVEL_NAME'), 0, 21) == 'Verifikator/Validator')
                        <li class="nav-item has-treeview menu-open">
                            <a href="#" class="nav-link dropdown-toggle">
                                <i class="nav-icon fa fa-cube"></i>
                                <span class="nav-text fadeable">
                                    <span>Pemeriksaan Halal</span>
                                </span>
                                <b class="caret fa fa-angle-left rt-n90"></b>
                            </a>
                            <div
                                class="hideable submenu collapse {{ Request::is('halal/biaya*') ? 'show' : '' }} {{ Request::is('halal/biaya/detail*') ? 'show' : '' }} {{ Request::is('halal/audit*') ? 'show' : '' }} {{ Request::is('halal/laporan*') ? 'show' : '' }}  {{ Request::is('halal/invoice*') ? 'show' : '' }} {{ Request::is('halal/arsip*') ? 'show' : '' }}">
                                @if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Bendahara')
                                    <ul class="submenu-inner">
                                        <li class="nav-item {{ Request::is('halal/biaya*') ? 'active' : '' }}">
                                            <a href="{{ url('/halal/biaya') }}" class="nav-link">
                                                <span class="nav-text">
                                                    <span>Biaya Pelaku Usaha</span>
                                                    <span></span>
                                                </span>
                                            </a>
                                        </li>
                                    </ul>
                                    <ul class="submenu-inner">
                                        <li class="nav-item {{ Request::is('halal/invoice*') ? 'active' : '' }}">
                                            <a href="{{ url('/halal/invoice') }}" class="nav-link">
                                                <span class="nav-text">
                                                    <span>Invoice</span>
                                                    <span></span>
                                                </span>
                                            </a>
                                        </li>
                                    </ul>
                                @else
                                    <ul class="submenu-inner">
                                        <li class="nav-item {{ Request::is('halal/laporan*') ? 'active' : '' }}">
                                            <a href="{{ url('/halal/laporan') }}" class="nav-link">
                                                <span class="nav-text">
                                                    <span>Laporan</span>
                                                    <span></span>
                                                </span>
                                            </a>
                                        </li>
                                    </ul>
                                @endif
                            </div>
                        </li>
                    @endif

                    @if (substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' ||
                            substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan' ||
                            substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Admin Eksekutif' ||
                            substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' ||
                            substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI' ||
                            substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Manajer Lembaga' ||
                            Session::get('_LEVEL_NAME') == 'Admin' ||
                            substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_' ||
                            substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Bendahara')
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
                                    {{-- <li class="nav-item {{ Request::is('jenis_tarif*') ? 'active' : '' }}">
                                        <a href="{{ url('/jenis_tarif') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Jenis Tarif</span>
                                            </span>
                                        </a>
                                    </li> --}}

                                    <li class="nav-item {{ Request::is('mtarif*') ? 'active' : '' }}">
                                        <a href="{{ url('/mtarif') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Tarif</span>
                                            </span>
                                        </a>
                                    </li>

                                    <li class="nav-item {{ Request::is('import-tarif*') ? 'active' : '' }}">
                                        <a href="{{ url('/import-tarif') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Tarif BLU</span>
                                            </span>
                                        </a>
                                    </li>

                                    {{-- <li class="nav-item {{ Request::is('mtarif') ? 'active' : '' }}">
                                        <a href="{{ url('/mtarif') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Tarif SIPPT</span>
                                            </span>
                                        </a>
                                    </li> --}}
                                    {{-- <li class="nav-item {{ Request::is('mtarifall*') ? 'active' : '' }}">
                                        <a href="{{ url('/mtarifall') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Tarif SIPPT SINKRON</span>
                                            </span>
                                        </a>
                                    </li> --}}
                                    {{-- <li class="nav-item {{ Request::is('mtarifs*') ? 'active' : '' }}">
                                        <a href="{{ url('/mtarifs') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Tarif Simponi</span>
                                            </span>
                                        </a>
                                    </li> --}}
                                    {{-- <li class="nav-item {{ Request::is('mtarifaktivasi*') ? 'active' : '' }}">
                                        <a href="{{ url('/mtarifaktivasi') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Aktivasi Tarif</span>
                                            </span>
                                        </a>
                                    </li> --}}
                                    {{-- <li class="nav-item {{ Request::is('parameterujis*') ? 'active' : '' }}">
                                        <a href="{{ url('/parameterujis') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Simulasi Tarif</span>
                                            </span>
                                        </a>
                                    </li> --}}
                                </ul>
                            </div>

                            <b class="sub-arrow"></b>
                        </li>
                    @endif

                    <!-- Added by sani -->
                    @if (substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' ||
                            substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan' ||
                            substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Admin Eksekutif')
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
                                    <li class="nav-item {{ Request::is('list-materi*') ? 'active' : '' }}">
                                        <a href="{{ url('/list-materi') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>List Materi</span>
                                            </span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <b class="sub-arrow"></b>
                        </li>
                        <!-- <li class="nav-item">
                            <a href="#" class="nav-link dropdown-toggle collapsed">
                                <i class="nav-icon fa fa-cog"></i>
                                <span class="nav-text fadeable">
                                    <span>Pengaturan</span>
                                </span>
                                <b class="caret fa fa-angle-left rt-n90"></b>
                            </a>
                            <div class="hideable submenu collapse">
                                <ul class="submenu-inner">
                                    <li
                                        class="nav-item {{ Request::is('setting/sertifikat-pelatihan*') ? 'active' : '' }}">
                                        <a href="{{ url('/setting/sertifikat-pelatihan') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Sertifikat Pelatihan</span>
                                            </span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <b class="sub-arrow"></b>
                        </li> -->
                    @endif
                    <!-- END ## Added by sani -->

                    @if (substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' ||
                            substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan' ||
                            substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Admin Eksekutif' ||
                            substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' ||
                            substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI' ||
                            substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Manajer Lembaga' ||
                            substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_' ||
                            Session::get('_LEVEL_NAME') == 'Admin')
                        <li class="nav-item">
                            <a href="#" class="nav-link dropdown-toggle collapsed">
                                <i class="nav-icon fa fa-cog"></i>
                                <span class="nav-text fadeable">
                                    <span>Survey</span>
                                </span>
                                <b class="caret fa fa-angle-left rt-n90"></b>
                            </a>
                            <div class="hideable submenu collapse">
                                <ul class="submenu-inner">
                                    <li class="nav-item {{ Request::is('survey-hasil*') ? 'active' : '' }}">
                                        <a href="{{ url('/survey-hasil') }}" class="nav-link">
                                            <span class="nav-text">
                                                <span>Hasil Survey</span>
                                            </span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <b class="sub-arrow"></b>
                        </li>
                    @endif

                    @if (substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai' ||
                            substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' ||
                            substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI' ||
                            substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Manajer Lembaga')
                        <!-- <li class="nav-item {{ Request::is('persetujuan_tarif*') ? 'active open' : '' }}">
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
                  </li> -->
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
                        @endif @if (Session::get('_AKSES') == 'adminalat')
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
                                        <li
                                            class="nav-item {{ Request::is('jenis_alat_dan_mesin*') ? 'active' : '' }}">
                                            <a href="{{ url('/jenis_alat_dan_mesin') }}" class="nav-link">
                                                <span class="nav-text">
                                                    <span>Jenis Alat atau Mesin</span>
                                                </span>
                                            </a>
                                        </li>
                                        <li
                                            class="nav-item {{ Request::is('persediaan_alat_dan_mesin*') ? 'active' : '' }}">
                                            <a href="{{ url('/persediaan_alat_dan_mesin') }}" class="nav-link">
                                                <span class="nav-text">
                                                    <span>Persediaan Alat atau Mesin</span>
                                                </span>
                                            </a>
                                        </li>
                                        <li
                                            class="nav-item {{ Request::is('transaksi_alat_mesin_v4*') ? 'active' : '' }}">
                                            <a href="{{ url('/transaksi_alat_mesin_v4') }}" class="nav-link">
                                                <span class="nav-text">
                                                    <span>Transaksi Alat atau Mesin</span>
                                                </span>
                                            </a>
                                        </li>
                                        <li
                                            class="nav-item {{ Request::is('laporan_persediaan_peralatan_v2*') ? 'active' : '' }}">
                                            <a href="{{ url('/laporan_persediaan_peralatan_v2') }}"
                                                class="nav-link">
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


                        @if (Session::get('_LEVEL_NAME') == 'Admin' || substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_')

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
                                        @if (Session::get('_LEVEL_NAME') == 'Admin')
                                            <li class="nav-item {{ Request::is('level*') ? 'active' : '' }}">
                                                <a href="{{ url('/level') }}" class="nav-link">
                                                    <span class="nav-text">
                                                        <span>Role</span>
                                                    </span>
                                                </a>
                                            </li>
                                        @endif

                                        <li class="nav-item {{ Request::is('user-role') ? 'active' : '' }}">
                                            <a href="{{ url('/user-role') }}" class="nav-link">
                                                <span class="nav-text">
                                                    <span>User Role</span>
                                                </span>
                                            </a>
                                        </li>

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


                        <?php //if (substr(Session::get('_LEVEL_NAME'),0,5) == 'Admin' || substr(Session::get('_LEVEL_NAME'),0,6) == 'Admin_' || substr(Session::get('_LEVEL_NAME'),0,9) == 'Pelanggan')
                        ?>
                        @if (Session::get('_LEVEL_NAME') == 'Admin' ||
                                substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_' ||
                                substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan')
                            <li class="nav-item">
                                <a href="{{ url('user/pusat-bantuan') }}" class="nav-link">
                                    <i class="nav-icon fa fa-tachometer-alt"></i>
                                    <span class="nav-text fadeable">
                                        <span>PUSAT BANTUAN</span>
                                    </span>
                                </a>
                                <b class="sub-arrow"></b>
                            </li>
                        @endif
                        @if (Session::get('_LEVEL_NAME') == 'Admin' ||
                                substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_' ||
                                substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' ||
                                substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI' ||
                                substr(Session::get('_LEVEL_NAME'), 0, 15) == 'Manajer Lembaga' ||
                                substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai' ||
                                substr(Session::get('_LEVEL_NAME'), 0, 8) == 'Penyelia' ||
                                substr(Session::get('_LEVEL_NAME'), 0, 30) == 'Manajer/Pengelola Laboratorium' ||
                                substr(Session::get('_LEVEL_NAME'), 0, 14) == 'Manajer Teknis' ||
                                substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Bendahara')
                            <li class="nav-item">
                                <a href="{{ url('tte') }}" class="nav-link">
                                    <i class="nav-icon fa fa-tachometer-alt"></i>
                                    <span class="nav-text fadeable">
                                        <span>TTE</span>
                                    </span>
                                </a>
                                <b class="sub-arrow"></b>
                            </li>
                        @endif
                        @if (Session::get('_LEVEL_NAME') == 'Admin')
                            <li class="nav-item">
                                <a href="{{ url('user/log-activity') }}" class="nav-link">
                                    <i class="nav-icon fa fa-tachometer-alt"></i>
                                    <span class="nav-text fadeable">
                                        <span>LOG APLIKASI</span>
                                    </span>
                                </a>
                                <b class="sub-arrow"></b>
                            </li>
                            <li class="nav-item">
                                <a href="{{ url('data-aplikasi') }}" class="nav-link">
                                    <i class="nav-icon fa fa-tachometer-alt"></i>
                                    <span class="nav-text fadeable">
                                        <span>DATA APLIKASI</span>
                                    </span>
                                </a>
                                <b class="sub-arrow"></b>
                            </li>
                            <li class="nav-item">
                                <a href="{{ url('proyeksi-penerimaan') }}" class="nav-link">
                                    <i class="nav-icon fa fa-tachometer-alt"></i>
                                    <span class="nav-text fadeable">
                                        <span>PROYEKSI PENERIMAAN</span>
                                    </span>
                                </a>
                                <b class="sub-arrow"></b>
                            </li>
                        @endif
                        <?php //}
                        ?>

                        @if (Session::get('_LEVEL_NAME') == 'Admin' || substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_')                        
                            <li class="nav-item">
                                <a href="{{ url('/notification-list') }}" class="nav-link">
                                    <i class="nav-icon fa fa-bell"></i>
                                    <span class="nav-text fadeable">
                                        <span>Notification List</span>
                                    </span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link dropdown-toggle collapsed">
                                    <i class="nav-icon fa fa-cog"></i>
                                    <span class="nav-text fadeable">
                                        <span>Pengaturan</span>
                                    </span>
                                    <b class="caret fa fa-angle-left rt-n90"></b>
                                </a>
                                <div class="hideable submenu collapse">
                                    <ul class="submenu-inner">
                                        <li
                                            class="nav-item {{ Request::is('setting/lhu-kalibrasi*') ? 'active' : '' }}">
                                            <a href="{{ url('/setting/lhu-kalibrasi') }}" class="nav-link">
                                                <span class="nav-text">
                                                    <span>Format LHU Kalibrasi</span>
                                                </span>
                                            </a>
                                        </li>
                                        <li
                                            class="nav-item {{ Request::is('setting/survey-balai*') ? 'active' : '' }}">
                                            <a href="{{ url('/setting/survey-balai') }}" class="nav-link">
                                                <span class="nav-text">
                                                    <span>Format Survey Balai</span>
                                                </span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                                <b class="sub-arrow"></b>
                            </li>
                        @endif

                        <li class="nav-item">
                            <h1 style="text-align: center;">
                                <img src="{{ asset('assets/logo-bsre.png') }}" alt=""
                                    style="width: 150px;">
                            </h1>
                        </li>
                    @endif
            </ul>
        </div>
        <!-- .sidebar scroll -->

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

                <div class="fadeable hideable w-100 bg-transparent shadow-none border-0" style="display: none;">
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
                                <div class="text-80 text-white-tp1"
                                    style="width: 75px; overflow: hidden; text-overflow: ellipsis">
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
