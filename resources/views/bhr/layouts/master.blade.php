<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
@env('production')
  <title>RunAtlas - the backoffice</title>
@else
  <title>RunAtlas - {{ app()->environment() }}</title>
@endenv
	

  <meta name="author" content="Loopreizen.nl">
  <meta name="robots" content="noindex, nofollow">

  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
	<link rel="stylesheet" type="text/css" href="{{ asset('css/app.css') }}">

  <!-- CSRF Token -->
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <style type="text/css">
    [v-cloak] {display: none;}
  </style>
	@stack('style')
</head>

<body>
  <header id="app_head"></header>
  <main id="app">
    <div class="app-dashboard shrink-medium">
      <div class="grid-x grid-padding-x app-dashboard-top-nav-bar">
        <div class="cell medium-2">
          <button data-toggle="app-dashboard-sidebar" class="menu-icon hide-for-medium"></button>
          <a class="app-dashboard-logo" href="{{ route('bhr-home') }}">RunAtlas</a>
        </div>
        <div class="cell auto show-for-medium">
            {{-- <search-component></search-component> --}}
        </div>
        <div class="cell auto shrink app-dashboard-top-bar-actions">
{{-- 
          <button href="#" class="button hollow">Logout</button>
          <a href="#" class="text white" style="font-size: 16pt;">@icon('b-square-empty-info')</a>
--}}
        </div>
      </div>

      <div class="app-dashboard-body off-canvas-wrapper">
        <div id="app-dashboard-sidebar" class="app-dashboard-sidebar position-left off-canvas off-canvas-absolute reveal-for-medium" data-off-canvas>
          <div class="app-dashboard-sidebar-title-area">
            <div class="app-dashboard-close-sidebar">
              <h3 class="app-dashboard-sidebar-block-title">Menu</h3>
              <!-- Close button -->
              <button id="close-sidebar" data-app-dashboard-toggle-shrink class="app-dashboard-sidebar-close-button show-for-medium" aria-label="Close menu" type="button">
                <span aria-hidden="true"><a href="#">@icon('b-chevron-last-left')</a></span>
              </button>
            </div>
            <div class="app-dashboard-open-sidebar">
              <button id="open-sidebar" data-app-dashboard-toggle-shrink class="app-dashboard-open-sidebar-button show-for-medium" aria-label="open menu" type="button">
                <span aria-hidden="true"><a href="#">@icon('b-chevron-last-right')</a></span>
              </button>
            </div>
          </div>
          <div class="app-dashboard-sidebar-inner">
            @include('bhr.layouts.partials.sidebar');
          </div>
        </div>

        <div class="app-dashboard-body-content off-canvas-content" data-off-canvas-content>
          @yield('main')
        </div>
      </div>
    </div>

    @include('bhr.layouts.partials.notify')
    
  </main>
  <footer id="app_feet"></footer>
  <script type="text/javascript" src="{{ asset('js/app.js') }}"></script>
  <script type="text/javascript">
    function msieversion() {
        var ua = window.navigator.userAgent;
        var msie = ua.indexOf("MSIE ");

        if (msie > 0 || !!navigator.userAgent.match(/Trident.*rv\:11\./))  // If Internet Explorer, return version number
        {
            // alert(parseInt(ua.substring(msie + 5, ua.indexOf(".", msie))));
            alert('Browser is too ancient. \nWe do not support it anymore. Please use a different browser than Internet Explorer!');
            history.go(-1);
        }
        return false;
    }
    msieversion();
  </script>
  
  @stack('scripts')
</body>
</html>