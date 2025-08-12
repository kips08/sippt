<!doctype html>
<html lang="en">

<head>
  @include('newlayouts.head')
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate, max-age=0">
  <meta http-equiv="Pragma" content="no-cache">
  <meta http-equiv="Expires" content="0">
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
			      <div class="page-tools d-flex align-items-end btn-group">
              <h1 class="page-title text-primary-d2 text-160">
                  ROLE
                  <small class="page-info text-secondary-d3">
                  <i class="fa fa-angle-double-right text-80"></i>   
                  {{Session::get('_LEVEL_NAME')}}               
                </small>
              </h1>                 
                <input type="hidden" id="roleid"/>
                <input type="hidden" id="akses"/>
                <div class="btn-group dropdown dd-backdrop dd-backdrop-none-md">
                  <button type="button" class="btn px-25 py-2 text-95 btn-text-info btn-lighter-default btn-h-lighter-info btn-a-lighter-info dropdown-toggle border-b-2" data-display="static" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-search text-110"></i>
                  </button>
                  <div class="dropdown-menu dropdown-menu-right dropdown-caret dropdown-animated animated-2 dd-slide-up dd-slide-none-md">
                    <div class="dropdown-inner">
                      @if(Session::get('_ROLE_SSO_EXIST')==1)             
                        @foreach(Session::get('_ROLE_SSO') as $item)
                        <a class="dropdown-item" href="#" data-id="{{$item->role_id}}" data-akses="{{$item->level_akses}}" data-name="{{$item->rolename}}">{{$item->rolename}}</a>
                        @endforeach
                      @else
                      <label>SSO Not Configure</label>
                      @endif
                    </div>
                  </div>
                </div>
              </div> 			
          </div>
          @yield('isi')
        </div>

        @include('newlayouts.footer')
      </div>

      @include('newlayouts.setting')
    </div>

  </div>

  @include('newlayouts.script')

  <script>

    var APP_URL = {!! json_encode(url('/')) !!}

    $(document).ready(function(){
	  var lvl = "{{Session::get('_AKSES')}}";
      $(".dropdown-item").click(function(e){
       // debugger;
        var _roleid = $(this).attr("data-id");
        var _name = $(this).attr("data-name");
        var _akses = lvl;
        
        var rawdata = {
          roleid : _roleid,
          akses : _akses,
          level_name : _name
        };
       // alert(_roleid);
        $.ajax({                    
          url: "{{url('do-sso')}}",
          data: rawdata,
          type: "get",
          dataType: 'json',
          success: function(data) {  
           // debugger;          
            console.log('changes successfully:');
            console.log(data);
            var url= data.url;
            window.location.href = APP_URL +"/"+ url ;

          },
          error: function(data) {
            console.log('Error:', data);
          }
        });

      });
    })

   
  </script>


</body>

</html>