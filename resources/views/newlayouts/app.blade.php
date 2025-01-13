<!doctype html>
<html lang="en">

<head>
  @include('newlayouts.head')
</head>

<body>
  <div class="body-container">
    @include('newlayouts.navbar')

    <div class="main-container bgc-white">

      @include('newlayouts.sidebar')

      <div role="main" class="main-content">
        <div class="page-content">
          <div class="page-header border-0">
            <h1 class="page-title text-primary-d2 text-160">
              @yield('judul_utama')
              <small class="page-info text-secondary-d3">
                <i class="fa fa-angle-double-right text-80"></i>
              @yield('judul_sub')
              </small>
            </h1>            
          </div>
          @yield('isi')
        </div>

        @include('newlayouts.footer')
      </div>

      @include('newlayouts.setting')
    </div>

  </div>

  @include('newlayouts.script')

</body>

</html>