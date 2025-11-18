      <nav class="navbar navbar-expand-lg navbar-fixed navbar-blue">
          <div class="navbar-inner">


              <div class="navbar-intro justify-content-xl-between">

                  <button type="button" class="btn btn-burger burger-arrowed static collapsed ml-2 d-flex d-xl-none"
                      data-toggle-mobile="sidebar" data-target="#sidebar" aria-controls="sidebar" aria-expanded="false"
                      aria-label="Toggle sidebar">
                      <span class="bars"></span>
                  </button><!-- mobile sidebar toggler button -->

                  <a class="navbar-brand text-white" href="#">
                      <span>&nbsp;</span>
                      <span>SIPPT-</span>
                      <span>BSKJI</span>
                  </a><!-- /.navbar-brand -->

                  <button type="button" class="btn btn-burger mr-2 d-none d-xl-flex" data-toggle="sidebar"
                      data-target="#sidebar" aria-controls="sidebar" aria-expanded="true" aria-label="Toggle sidebar">
                      <span class="bars"></span>
                  </button><!-- sidebar toggler button -->
              </div><!-- /.navbar-intro -->

              <!-- mobile #navbarMenu toggler button -->
              <button class="navbar-toggler ml-1 mr-2 px-1" type="button" data-toggle="collapse"
                  data-target="#navbarMenu" aria-controls="navbarMenu" aria-expanded="false"
                  aria-label="Toggle navbar menu">
                  <span class="pos-rel">
                      <img class="border-2 brc-white-tp1 radius-round" width="36"
                          src="{{ asset('theme2021/assets/image/avatar/user.png') }}" alt="user">
                      <span class="bgc-warning radius-round border-2 brc-white p-1 position-tr mr-n1px mt-n1px"></span>
                  </span>
              </button>

              <?php
              $user_id = Auth::user()->id;
              $akses = Session::get('_AKSES');
              $role_id = Session::get('_ROLEID');
              $idsatker = Session::get('_ID_SATKER');
              
              if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan') {
                  $proses = DB::table('tbl_uji_kalibrasi')
                      ->select(DB::raw('count(id_pengajuan) as count'))
                      ->where('created_by', Auth::user()->id)
                      ->where('status', 3)
                      ->get();
                  $proses = $proses[0]->count;
              } else {
                  $proses = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as count'))->where('id_satker', $idsatker)->where('status', 3)->get();
              
                  $proses = $proses[0]->count;
              }
              
              if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Analis' || substr(Session::get('_LEVEL_NAME'), 0, 7) == 'Auditor' || substr(Session::get('_LEVEL_NAME'), 0, 11) == 'Tim Penilai' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Lead Auditor') {
                  $dataReq = DB::table('tbl_uji_sample')
                      ->select(DB::raw('count(DISTINCT tbl_uji_sample.id_sample) as count'))
              
                      ->join('tbl_inbox', 'tbl_uji_sample.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
                      ->where('tbl_inbox.approval_by', $user_id)
                      ->where('tbl_inbox.status', 1)
                      ->get();
              
                  $proses = $dataReq[0]->count;
              
                  $proses2 = DB::table('tbl_uji_sample')->select(DB::raw('count(DISTINCT tbl_uji_sample.id_sample) as count'))->join('tbl_inbox', 'tbl_uji_sample.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')->where('tbl_inbox.approval_by', $user_id)->where('tbl_inbox.status', 2)->get();
              
                  $proses2 = $proses2[0]->count;
                  $total = $proses + $proses2;
              
                  $link2 = 'sampleon';
                  $link = 'samplein';
              } elseif (substr(Session::get('_LEVEL_NAME'), 0, 8) == 'Penyelia' || substr(Session::get('_LEVEL_NAME'), 0, 30) == 'Manajer/Pengelola Laboratorium') {
                  $dataReq = DB::table('tbl_uji_sample')
                      ->select(DB::raw('count(DISTINCT tbl_uji_sample.id_sample) as count'))
              
                      ->join('tbl_uji_parameter', 'tbl_uji_sample.id_pengajuan', '=', 'tbl_uji_parameter.id_pengajuan')
                      ->where('tbl_uji_parameter.id_koorlab', $user_id)
                      ->where('tbl_uji_parameter.st', 1)
                      ->distinct('tbl_uji_sample.kode_sample')
                      ->get();
              
                  $proses = $dataReq[0]->count;
              
                  $proses2 = DB::table('tbl_uji_sample')->select(DB::raw('count(DISTINCT tbl_uji_sample.id_sample) as count'))->join('tbl_uji_parameter', 'tbl_uji_sample.id_pengajuan', '=', 'tbl_uji_parameter.id_pengajuan')->where('tbl_uji_parameter.id_koorlab', $user_id)->where('tbl_uji_parameter.st', 2)->distinct('tbl_uji_sample.kode_sample')->get();
              
                  $proses2 = $proses2[0]->count;
                  $total = $proses + $proses2;
              
                  $link2 = 'sampleon';
                  $link = 'samplein';
              } else {
                  if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan') {
                      $proses2 = DB::table('tbl_uji_kalibrasi')
                          ->select(DB::raw('count(id_pengajuan) as count'))
                          ->where('created_by', Auth::user()->id)
                          ->where('status', 4)
                          ->get();
                  } else {
                      $proses2 = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as count'))->where('id_satker', $idsatker)->where('status', 4)->get();
                  }
                  $proses2 = $proses2[0]->count;
                  $total = $proses + $proses2;
              
                  $link = 'pending';
                  $link2 = 'selesai';
              }
              
              $pengajuanTarif = 0;
              if (substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' || substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI') {
                  $pengajuanTarif = DB::table('tbl_pengajuan_tarif')->where('id_satker', $idsatker)->where('status_persetujuan_pjt', 0)->where('status_persetujuan_kepala_balai', 0)->get()->count();
              } elseif (substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai') {
                  $pengajuanTarif = DB::table('tbl_pengajuan_tarif')->where('id_satker', $idsatker)->where('status_persetujuan_pjt', 2)->where('status_persetujuan_kepala_balai', 0)->get()->count();
              }
              
              $total = $total + $pengajuanTarif;
              
              ?>
              <div class="navbar-menu collapse navbar-collapse navbar-backdrop" id="navbarMenu">

                  <div class="navbar-nav">
                      <ul class="nav">

                          <li class="nav-item dropdown dropdown-mega">
                              <div
                                  class="dropdown-menu p-0 dropdown-animated bgc-secondary-l4 brc-primary-m3 border-t-0 border-b-2 ace-scrollbar">
                                  <div class="d-flex flex-column">

                                      <div class="row mx-0">

                                          <div
                                              class="col-lg-4 col-12 p-2 p-lg-3 p-xl-4 d-flex flex-column align-items-center">
                                              <div class="w-100 mb-3">
                                                  <h5 class="col-lg-9 mx-auto text-dark-m2 px-0">
                                                      <i class="fa fa-clipboard-check mr-1 text-purple-m1"></i>
                                                      Current Tasks
                                                  </h5>
                                              </div>

                                              <div
                                                  class="col-lg-9 list-group px-0 border-1 brc-default-l2 radius-1 shadow-md">
                                                  <a href="#"
                                                      class="border-0 bgc-h-primary-l4 list-group-item list-group-item-action">
                                                      <i class="fab fa-facebook text-blue-m1 text-110 mr-2"></i>
                                                      Cras justo odio
                                                  </a>
                                                  <a href="#"
                                                      class="border-0 bgc-h-primary-l4 list-group-item list-group-item-action text-primary">
                                                      <i class="fa fa-user text-success-m1 text-110 mr-2"></i>
                                                      Dapibus ac facilisis in
                                                  </a>
                                                  <a href="#"
                                                      class="border-0 bgc-h-primary-l4 list-group-item list-group-item-action">
                                                      <i class="fa fa-clock text-purple-m1 text-110 mr-2"></i>
                                                      Morbi leo risus
                                                  </a>
                                                  <a href="#"
                                                      class="border-0 list-group-item list-group-item-action bgc-success-l2">
                                                      <i class="fa fa-check text-orange-d1 text-110 mr-2"></i>
                                                      Porta ac consectetur
                                                      <span
                                                          class="ml-2 badge badge-primary badge-pill badge-lg">14</span>
                                                  </a>
                                                  <a href="#"
                                                      class="border-0 list-group-item list-group-item-action disabled">Vestibulum
                                                      at eros</a>
                                              </div>
                                          </div><!-- .col:mega tasks -->



                                          <div class="bgc-white col-lg-4 col-12 p-4">
                                              <h5 class="text-dark-m2">
                                                  <i class="fas fa-bullhorn mr-1 text-primary-m1"></i>
                                                  Notifications
                                              </h5>

                                              <div class="mt-3">
                                                  <div class="media mt-2 px-3 pt-1 border-l-2 brc-purple-m2">
                                                      <div class="bgc-purple radius-1 mr-3 p-3">
                                                          <i class="fa fa-user text-white text-150"></i>
                                                      </div>
                                                      <div class="media-body pb-0 mb-0 text-90 text-grey-m1">
                                                          <div class="text-grey-d2 font-bolder">@username1</div>
                                                          Donec id elit non mi porta gravida at eget metus. Fusce
                                                          dapibus...
                                                      </div>
                                                  </div>

                                                  <hr />

                                                  <div class="media mt-2 px-3 pt-1 border-l-2 brc-warning-m2">
                                                      <div class="bgc-warning radius-1 mr-3 p-3">
                                                          <i class="fa fa-user text-white text-150"></i>
                                                      </div>
                                                      <div class="media-body pb-0 mb-0 text-90 text-grey-m1">
                                                          <div class="text-grey-d2 font-bolder">@username2</div>
                                                          Fusce dapibus, tellus ac cursus commodo, tortor mauris...
                                                      </div>
                                                  </div>

                                                  <hr />

                                                  <div class="media mt-2 px-3 pt-1 border-l-2 brc-success-m2">
                                                      <div class="bgc-success radius-1 mr-3 p-3">
                                                          <i class="fa fa-user text-white text-150"></i>
                                                      </div>
                                                      <div class="media-body pb-0 mb-0 text-90 text-grey-m1">
                                                          <div class="text-grey-d2 font-bolder">@username3</div>
                                                          Tortor mauris condimentum nibh, fusce dapibus...
                                                      </div>
                                                  </div>
                                              </div>

                                          </div><!-- .col:mega notifications -->


                                          <div class="col-lg-4 col-12 p-4 dropdown-clickable">
                                              <h5 class="text-dark-m2">
                                                  <i class="fa fa-envelope mr-1 text-green-m1"></i>
                                                  Contact Us
                                              </h5>

                                              <form class="my-3">
                                                  <div class="form-group mb-2">
                                                      <input placeholder="Name" type="text"
                                                          class="form-control border-l-2" />
                                                  </div>

                                                  <div class="form-group mb-2">
                                                      <input placeholder="Email" type="text"
                                                          class="form-control border-l-2" />
                                                  </div>

                                                  <div class="form-group mb-4">
                                                      <textarea class="form-control brc-primary-m2 border-l-2 text-grey-d1" rows="3" placeholder="Your message..."></textarea>
                                                  </div>

                                                  <div class="text-center">
                                                      <button type="reset"
                                                          class="btn px-3 btn-secondary btn-bold tex1t-110">
                                                          Reset
                                                      </button>

                                                      <button data-dismiss="dropdown" type="button"
                                                          class="btn btn-outline-primary btn-bgc-white px-3 btn-bold btn-text-slide-x"
                                                          style="width: 8rem;">
                                                          Submit<i
                                                              class="btn-text-2  move-right fa fa-arrow-right text-120 align-text-bottom ml-1"></i>
                                                      </button>
                                                  </div>
                                              </form>
                                          </div><!-- .col:mega contact -->

                                      </div><!-- .row: mega -->



                                      <!-- Big Action Buttons -->
                                      <div class="order-first order-lg-last ">
                                          <hr class="d-none d-lg-block brc-default-l1 my-0" />
                                          <!-- border above buttons in desktop mode -->

                                          <div class="row mx-0 bgc-primary-l4">
                                              <div
                                                  class="col-lg-8 offset-lg-2 d-flex justify-content-center py-4 d-flex">

                                                  <button
                                                      class="mx-2px btn btn-sm btn-app btn-outline-warning btn-h-outline-warning btn-a-outline-warning radius-1 border-2">
                                                      <i class="fa fa-cog text-190 d-block mb-2 h-4"></i>
                                                      <span class="text-muted">Settings</span>
                                                  </button>

                                                  <button
                                                      class="mx-2px btn btn-sm btn-app btn-outline-info btn-h-outline-info radius-1 border-2">
                                                      <i class="fa fa-edit text-190 d-block mb-2 h-4"></i>
                                                      Edit
                                                      <span class="position-tr text-danger-m2 text-130 mr-1">*</span>
                                                  </button>

                                                  <button class="mx-2px btn btn-sm btn-app btn-dark radius-1">
                                                      <i class="fa fa-lock text-150 d-block mb-2 h-4"></i>
                                                      Lock
                                                  </button>

                                              </div>
                                          </div><!-- .row:megamenu big buttons -->

                                          <hr class="d-lg-none brc-default-l1 mt-0" />
                                          <!-- border below buttons in mobile mode -->
                                      </div>


                                  </div>
                              </div>
                          </li>

                          <li class="nav-item dropdown dropdown-mega">
                              <a class="nav-link dropdown-toggle pl-lg-3 pr-lg-4 open-notif" data-toggle="dropdown"
                                  href="#" role="button" aria-haspopup="true" aria-expanded="false">
                                  <i class="fa fa-bell text-110 icon-animated-bell mr-lg-2"></i>

                                  <span
                                      class="d-inline-block d-lg-none ml-2">Notifications</span><!-- show only on mobile -->
                                  <span id="id-navbar-badge1"
                                      class="badge badge-sm bgc-warning radius-round text-85 border-1 brc-white-tp3 overall-notif"></span>

                                  <i class="caret fa fa-angle-left d-block d-lg-none"></i>
                                  <div class="dropdown-caret brc-white"></div>
                              </a>
                          </li>
                          <!-- handle image session -->
                          <?php if (Session::get('_POTO') == 0) {
                              $srcfoto = 'theme2021/assets/image/avatar/user.png';
                          } else {
                              $POTO = Session::get('_POTO');
                              $srcfoto = "user/$POTO";
                          } ?>
                          <!--end image-->

                          <li class="nav-item dropdown order-first order-lg-last dropdown-hover">
                              <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#"
                                  role="button" aria-haspopup="true" aria-expanded="false">
                                  <img id="id-navbar-user-image"
                                      class="d-none d-lg-inline-block radius-round border-2 brc-white-tp1 mr-2 w-6"
                                      src="{{ asset($srcfoto) }}" alt="user's Photo">
                                  <span class="d-inline-block d-lg-none d-xl-inline-block">
                                      <span class="text-90" id="id-user-welcome">Welcome,</span>
                                      <span class="nav-user-name">{{ Session::get('_NAME') }}</span>
                                  </span>

                                  <i class="caret fa fa-angle-down d-none d-xl-block"></i>
                                  <i class="caret fa fa-angle-left d-block d-lg-none"></i>
                              </a>

                              <div
                                  class="dropdown-menu dropdown-caret dropdown-menu-right dropdown-animated brc-primary-m3">
                                  <div class="d-none d-lg-block d-xl-none">
                                      <div class="dropdown-header">
                                          Welcome, <i>{{ Session::get('_NAME') }}</i>
                                      </div>
                                      <div class="dropdown-divider"></div>
                                  </div>

                                  <a class="dropdown-item btn btn-outline-grey btn-h-lighter-primary btn-a-lighter-primary"
                                      href="{{ url('/user/editprofile') }}">
                                      <i class="fa fa-user text-primary-m1 text-105 mr-1"></i>
                                      Profile
                                  </a>

                                  <a class="dropdown-item btn btn-outline-grey btn-h-lighter-success btn-a-lighter-success"
                                      href="#" data-toggle="modal" data-target="#id-ace-settings-modal">
                                      <i class="fa fa-cog text-success-m1 text-105 mr-1"></i>
                                      Settings
                                  </a>

                                  <div class="dropdown-divider brc-primary-l2"></div>

                                  <a class="dropdown-item btn btn-outline-grey btn-h-lighter-secondary btn-a-lighter-secondary"
                                      href="{{ url('/logout') }}">
                                      <i class="fa fa-power-off text-warning-d1 text-105 mr-1"></i>
                                      Logout
                                  </a>
                              </div>
                          </li><!-- .nav-item:last -->

                      </ul><!-- /.navbar-nav menu -->
                  </div><!-- /.navbar-nav -->

              </div><!-- /#navbarMenu -->


          </div><!-- /.navbar-inner -->
      </nav>

      <div class="m-2 notification-sidebar hidden p-2">
          <div class="notification-content">
              <div class="notification-header d-flex justify-content-between align-items-center">
                  <h5 class="mb-0" style="font-weight: 600">Notifications</h5>
                  <div class="mr-3">
                      <button class="btn btn-outline-info btn-sm mr-3 read-all" data-toggle="tooltip"
                          data-placement="top" title="Mark as read">
                          <i class="fas fa-check-double text-100">
                          </i>
                          <span>
                              Mark as read
                          </span>
                      </button>

                      <button class="btn btn-sm close-notif">
                          <i class="fas fa-times text-secondary text-110"></i>
                      </button>
                  </div>
              </div>
              <div class="notification-category pr-3 pl-3 mb-3">
                  <ul class="nav nav-pills custom-tabs d-flex justify-content-left p-1" style="width: 100%"
                      id="tabMenu">
                      <li class="nav-item">
                          <a class="nav-link active btn-sm view-all-filter" id="view-all-tab" data-toggle="pill"
                              href="#view-all" role="tab">
                              View All <span class="badge badge-primary view-all"></span>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a class="nav-link btn-sm app-filter" id="mentions-tab" data-toggle="pill"
                              href="#aplikasi" role="tab">
                              Aplikasi <span class="badge badge-secondary aplikasi"></span>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a class="nav-link btn-sm api-success-filter" id="api-success-tab" data-toggle="pill" href="#api-success" role="tab">
                              API Success <span class="badge badge-success api-success"></span>
                          </a>
                      </li>

                      <li class="nav-item">
                          <a class="nav-link btn-sm api-failed-filter" id="api-failed-tab" data-toggle="pill" href="#api-failed" role="tab">
                              API Failed <span class="badge badge-danger api-failed"></span>
                          </a>
                      </li>
                  </ul>
              </div>

                <div class="notification-body" style="max-height: 100%; overflow-y: auto;">
                  <!-- Notification Item -->
                  <div class="notification-item d-flex align-items-start">
                      {{-- <div class="mr-3">
                        <img src="https://via.placeholder.com/40" class="rounded-circle" alt="User Avatar">
                    </div>
                    <div>
                        <p class="mb-1"><strong>Monica</strong> shared a new document in <strong>Q3 Financials</strong></p>
                        <div class="d-flex align-items-center mb-2">
                            <span class="badge badge-success badge-category">Finance</span>
                            <small class="text-muted ml-2">Now</small>
                        </div>
                        <button class="btn btn-sm btn-outline-primary">Approve</button>
                        <button class="btn btn-sm btn-outline-secondary">Deny</button>
                    </div> --}}
                  </div>
                  <!-- More Notifications -->

              </div>
          </div>
      </div>

      <style>
          /* Sidebar Styles */
          .notification-sidebar {
              position: fixed;
              top: 0;
              right: 0;
              height: 99%;
              width: 500px;
              background-color: #fff;
              box-shadow: -8px 0px 16px rgb(100 95 131 / 66%);
              z-index: 1050;
              border-radius: 8px;
              transition: all 0.4s ease-in-out;
          }

          .notification-sidebar.hidden {
              transform: translateX(100%);
              visibility: hidden;
          }

          .notification-header {
              padding: 15px;
          }

          .notification-item {
              padding: 16px;
              border-bottom: 1px solid #e0e0e0;
          }

          .unread {
              background-color: #9bbbff42;
          }

          .notification-item:last-child {
              border-bottom: none;
          }

          .badge-category {
              font-size: 0.75rem;
              padding: 5px 10px;
          }

          .info {
              background-color: #d1e9fc;
              border-radius: 50%;
              padding: 8px;
              display: flex;
              align-items: center;
              justify-content: center;
              margin-right: 16px;
          }

          .custom-tabs {
              background-color: #e0e0e0;
              border-radius: 8px;
              box-shadow: rgb(230 230 230) 0px 0px 8px 2px inset, rgb(153 153 153 / 30%) 0px 0px 5px 4px inset;
          }

          .custom-tabs .nav-link {
              border: 1px solid #e0e0e0;
              padding: 5px 15px;
              color: #495057;
              font-weight: 400;
              display: flex;
              align-items: center;
          }

          .custom-tabs .nav-link.active {
              background-color: #f8f9fa;
              color: #495057;
              font-weight: 500;
              box-shadow: -4px 0 6px rgba(0, 0, 0, 0.1);
          }

          .custom-tabs .badge {
              font-size: 0.75rem;
              margin-left: 5px;
              padding: 3px 6px;
              color: #fff;
              background-color: #cdcdcd;
          }
      </style>

      <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
      <script src="https://js.pusher.com/5.0/pusher.min.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
      <script type="text/javascript">
          const userId = @json(Auth::user()->id);
          const Toast = Swal.mixin({
              toast: true,
              position: "top-end",
              showConfirmButton: false,
              timer: 3000,
              timerProgressBar: true,
              didOpen: (toast) => {
                  toast.onmouseenter = Swal.stopTimer;
                  toast.onmouseleave = Swal.resumeTimer;
              }
          });

          // Initialize Pusher
          Pusher.logToConsole = false;

          let pusher = new Pusher('09bfc4c164d268fa3a52', {
              cluster: 'ap1',
              encrypted: true,
          });

          // Subscribe to the notification channel
          let channel = pusher.subscribe(`user.${userId}`);

          // Listen for the NewNotification event
          channel.bind('notification-msg', function(data) {
              Toast.fire({
                  icon: "info",
                  title: data.message
              });

              const messageTemplate = `
                <div class="notification-item d-flex align-items-start {unread}" id="notification-{id}">
                    <div class="info">
                        <i class="fas fa-info-circle text-primary"></i>
                    </div>
                    <div>
                        <p class="mb-1">{message}</p>
                        <div class="d-flex align-items-center mb-2">
                            <span class="badge badge-info badge-category">{category}</span>
                            <small class="text-muted ml-2">{created_at}</small>
                        </div>
                    </div>
                </div>
            `

              $.ajax({
                  url: "{{ URL('notifications') }}", // Route URL
                  type: "GET", // HTTP Method
                  success: function(response) {
                      let messageItems = '';
                      $('.notification-body').empty();
                      response.data.forEach(item => {
                          messageItems += messageTemplate.replace("{unread}", item.is_read ==
                                  true ? null : 'unread')
                              .replace("{message}", item.pesan)
                              .replace("{category}", item.category)
                              .replace("{created_at}", new Date(item.created_at).toLocaleString('id-ID', { day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit' }))
                              .replace("{id}", item.id)
                      });

                      $('.notification-body').append(messageItems);
                  },
                  error: function(xhr) {
                      // Handle error
                      console.error(xhr.responseText);
                  }
              });

              $.ajax({
                  url: "{{ URL('notifications/get_counts') }}", // Route URL
                  type: "GET", // HTTP Method
                  success: function(response) {
                      const count = response.data;
                      $('.view-all').addClass(count.all > 0 ? 'unread' : '');
                      $('.api-success').addClass(count.api_success > 0 ? 'unread' : '');
                      $('.api-failed').addClass(count.api_failed > 0 ? 'unread' : '');
                      $('.aplikasi').addClass(count.app > 0 ? 'unread' : '');

                      $('.view-all').text(count.all > 0 ? count.all : '');
                      $('.overall-notif').text(count.all > 0 ? count.all : '');
                      $('.api-success').text(count.api_success > 0 ? count.api_success : '');
                      $('.api-failed').text(count.api_failed > 0 ? count.api_failed : '');
                      $('.aplikasi').text(count.app > 0 ? count.app : '');
                  },
                  error: function(xhr) {
                      // Handle error
                      console.error(xhr.responseText);
                  }
              });
          });

          $(document).ready(function() {
              function fetch(data = {}) {
                  const messageTemplate = `
                    <div class="notification-item d-flex align-items-start {unread}" id="notification-{id}">
                        <div class="info">
                            <i class="fas fa-info-circle text-primary"></i>
                        </div>
                        <div>
                            <p class="mb-1">{message}</p>
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge badge-info badge-category">{category}</span>
                                <small class="text-muted ml-2">{created_at}</small>
                            </div>
                        </div>
                    </div>
                `

                  $.ajax({
                      url: "{{ URL('notifications') }}", // Route URL
                      type: "GET", // HTTP Method
                      data: data,
                      success: function(response) {
                          $('.notification-body').empty();
                          let messageItems = '';
                          response.data.forEach(item => {
                              messageItems += messageTemplate.replace("{unread}", item.is_read ==
                                      true ? null : 'unread')
                                  .replace("{message}", item.pesan)
                                  .replace("{category}", item.category)
                                  .replace("{created_at}", new Date(item.created_at).toLocaleString('id-ID', { day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit' }))
                                  .replace("{id}", item.id)
                          });

                          $('.notification-body').append(messageItems);
                      },
                      error: function(xhr) {
                          // Handle error
                          console.error(xhr.responseText);
                      }
                  });

                  $.ajax({
                      url: "{{ URL('notifications/get_counts') }}", // Route URL
                      type: "GET", // HTTP Method
                      success: function(response) {
                          const count = response.data;
                          $('.view-all').addClass(count.all > 0 ? 'unread' : '');
                          $('.api-success').addClass(count.api_success > 0 ? 'unread' : '');
                          $('.api-failed').addClass(count.api_failed > 0 ? 'unread' : '');
                          $('.aplikasi').addClass(count.app > 0 ? 'unread' : '');

                          $('.view-all').text(count.all > 0 ? count.all : '');
                          $('.overall-notif').text(count.all > 0 ? count.all : '');
                          $('.api-success').text(count.api_success > 0 ? count.api_success : '');
                          $('.api-failed').text(count.api_failed > 0 ? count.api_failed : '');
                          $('.aplikasi').text(count.app > 0 ? count.app : '');
                      },
                      error: function(xhr) {
                          // Handle error
                          console.error(xhr.responseText);
                      }
                  });
              }

              fetch();

              // Hide the sidebar
              $('.close-notif').click(function() {
                  $('.notification-sidebar').addClass('hidden')
              });

              // Show the sidebar
              $('.open-notif').click(function() {
                  $('.notification-sidebar').removeClass('hidden');
              });

              $(document).on('click', '.view-all-filter', function() {
                  fetch()
              });

              $(document).on('click', '.app-filter', function() {
                  fetch({
                      category: 'app'
                  })
              });

              $(document).on('click', '.api-success-filter', function() {
                    fetch({ 
                        category: 'api',
                        status: 'success' 
                    });
              });

              $(document).on('click', '.api-failed-filter', function() {
                    fetch({ 
                        category: 'api',
                        status: 'failed' 
                    });
              });

              $(document).on('click', '.notification-item', function() {
                  const id = $(this).attr('id').split("-")[1];
                  $.ajax({
                      url: `{{ URL('notifications/${id}/read') }}`, // Route URL
                      type: "PATCH", // HTTP Method
                      headers: {
                          'X-CSRF-TOKEN': "{{ csrf_token() }}"
                      },
                      success: function(response) {
                          fetch()
                      },
                      error: function(xhr) {
                          // Handle error
                          console.error(xhr.responseText);
                      }
                  });
              });

              $('.read-all').click(function() {
                  $.ajax({
                      url: `{{ URL('notifications/read_all') }}`, // Route URL
                      type: "PATCH", // HTTP Method
                      headers: {
                          'X-CSRF-TOKEN': "{{ csrf_token() }}"
                      },
                      success: function(response) {
                          fetch()
                      },
                      error: function(xhr) {
                          // Handle error
                          console.error(xhr.responseText);
                      }
                  });
              });
          });
      </script>
