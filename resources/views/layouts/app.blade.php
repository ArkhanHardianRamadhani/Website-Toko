<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'TokoIn'))</title>

    {{-- Icon --}}
    <link rel="icon" href="{{ asset('assets/img/shop2.png') }}" type="image/svg+xml">

    {{-- Web Font --}}
    <script src="{{ asset('assets/js/plugin/webfont/webfont.min.js') }}"></script>
    <script>
      WebFont.load({
        google: { families: ["Public Sans:300,400,500,600,700"] },
        custom: {
          families: [
            "Font Awesome 5 Solid",
            "Font Awesome 5 Regular",
            "Font Awesome 5 Brands",
            "simple-line-icons",
          ],
          urls: ["{{ asset('assets/css/fonts.min.css') }}"],
        },
        active: function () {
          sessionStorage.fonts = true;
        },
      });
    </script>

    {{-- Styles --}}
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/plugins.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/kaiadmin.min.css') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    
    @stack('styles')
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
      footer {
        position: fixed;
        bottom: 0;
        width: 100%;   
        background-color: #f8f9fa;
        text-align: center;
        padding: 10px 0;
        font-size: 14px;
      }

      /* Semua tombol pagination jadi kotak */
      .pagination .page-link {
        border-radius: 0 !important; /* Hilangkan bentuk bulat */
        border: 1px solid #dee2e6;
        color: #0d6efd;
      }

      /* Aktif (halaman yang sedang dipilih) */
      .pagination .page-item.active .page-link {
        background-color: #0d6efd;
        border-color: #0d6efd;
        color: #fff;
      }

      /* Hover efek */
      .pagination .page-link:hover {
        background-color: #e9ecef;
      }

      /* Hilangkan bulatan dari panah kiri/kanan */
      .pagination .page-item .page-link {
        border-radius: 0 !important;
      }
    </style>
  </head>

  <body class="font-sans antialiased">
    <div class="wrapper">
      {{-- Sidebar --}}
      @include('layouts.partials.sidebar')

      {{-- Main Panel --}}
      <div class="main-panel">
        {{-- Navbar --}}
        @include('layouts.partials.navbar')

        {{-- Page Content --}}
        <div class="container mt-4 ">
          @yield('content')
        </div>

        {{-- Footer --}}
        @include('layouts.partials.footer')
      </div>
    </div>

    {{-- Scripts --}}
    <script src="{{ asset('assets/js/core/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/chart.js/chart.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/chart-circle/circles.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/datatables/datatables.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/jsvectormap/jsvectormap.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/jsvectormap/world.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/sweetalert/sweetalert.min.js') }}"></script>
    <script src="{{ asset('assets/js/kaiadmin.min.js') }}"></script>

    @stack('scripts')

    {{-- Toastr for notifications --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>
        @if (session('success'))
            toastr.success("{{ session('success') }}");
        @endif

        @if (session('error'))
            toastr.error("{{ session('error') }}");
        @endif
    </script>
  </body>
</html>
