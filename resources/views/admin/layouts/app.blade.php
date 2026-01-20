<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mapiklas</title>
  <link rel="shortcut icon" type="image/png" href="{{asset('template-admin/src/assets/images/logos/logo.jpeg')}}" />
  <link rel="stylesheet" href="{{asset('template-admin/src/assets/css/styles.min.css')}}" />
  <style>
    @media print {

      .left-sidebar,
      .app-header,
      .btn,
      .d-print-none,
      .alert {
        display: none !important;
      }

      .body-wrapper {
        margin-left: 0 !important;
        padding-top: 0 !important;
      }

      .container-fluid {
        padding: 0 !important;
        margin: 0 !important;
        max-width: 100% !important;
      }

      .card {
        border: none !important;
        box-shadow: none !important;
        margin-bottom: 0 !important;
      }

      .card-body {
        padding: 0 !important;
      }

      .table-responsive {
        overflow: visible !important;
      }

      table {
        width: 100% !important;
        border-collapse: collapse !important;
      }

      th,
      td {
        border: 1px solid #dee2e6 !important;
        padding: 8px !important;
      }

      .card-title {
        font-size: 24px !important;
        text-align: center !important;
        margin-bottom: 20px !important;
        width: 100% !important;
      }
    }
  </style>
  @yield('css')
</head>

<body>
  <!-- Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">
    <!-- Sidebar Start -->
    @include('admin.layouts.sidebar')
    <!--  Sidebar End -->
    <!--  Main wrapper -->
    <div class="body-wrapper">
      <!--  Header Start -->
      @include('admin.layouts.header')
      <!--  Header End -->
      <div class="container-fluid">
        <!--  Content Start -->
        @yield('content')
        <!--  Content End -->
      </div>
    </div>
    <script src="{{asset('template-admin/src/assets/libs/jquery/dist/jquery.min.js')}}"></script>
    <script src="{{asset('template-admin/src/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{asset('template-admin/src/assets/js/sidebarmenu.js')}}"></script>
    <script src="{{asset('template-admin/src/assets/js/app.min.js')}}"></script>
    <script src="{{asset('template-admin/src/assets/libs/simplebar/dist/simplebar.js')}}"></script>
    @auth
      <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
      </form>
    @endauth
    @yield('js')
</body>

</html>