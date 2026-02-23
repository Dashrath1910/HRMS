<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />


<meta name="csrf-token" content="{{ csrf_token() }}">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=0" />
    <meta name="description" content="Smarthr - Bootstrap Admin Template" />
    <meta
        name="keywords"
        content="admin, estimates, bootstrap, business, html5, responsive, Projects" />
    <meta
        name="author"
        content="Dreams technologies - Bootstrap Admin Template" />
    <meta name="robots" content="noindex, nofollow" />
    <title>Document</title>

    <!-- Favicon -->
    <link
        rel="shortcut icon"
        type="image/x-icon"
        href="https://smarthr.dreamstechnologies.com/laravel/template/public/build/img/favicon.png" />

    <!-- Apple Touch Icon -->
    <link
        rel="apple-touch-icon"
        sizes="180x180"
        href="https://smarthr.dreamstechnologies.com/laravel/template/public/build/img/apple-touch-icon.png" />


    <!-- Bootstrap CSS -->
    <link
        rel="stylesheet"
        href="{{asset('css/bootstrap.min.css')}}" />

    <!-- Feather CSS -->
    <link
        rel="stylesheet"
        href="{{asset('css/feather.css')}}" />

  

    <!-- Select2 CSS -->
    <link
        rel="stylesheet"
        href="{{asset('css/select2.min.css')}}" />

    <!-- Fontawesome CSS -->
    <link
        rel="stylesheet"
        href="{{asset('css/fontawesome.min.css')}}" />
    <link
        rel="stylesheet"
        href="{{asset('css/all.min.css')}}" />
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous"
        referrerpolicy="no-referrer" />

    <!-- Color Picker Css -->
    <link
        rel="stylesheet"
        href="{{asset('css/flatpickr.min.css')}}" />

    <link
        rel="stylesheet"
        href="{{asset('css/nano.min.css')}}" />

    <!-- Daterangepikcer CSS -->
    <link
        rel="stylesheet"
        href="{{asset('css/daterangepicker.css')}}" />

    <!-- Datatable CSS -->
    <link
        rel="stylesheet"
        href="{{asset('css/dataTables.bootstrap5.min.css')}}" />

    <!-- Summernote CSS -->
    <link
        rel="stylesheet"
        href="{{asset('css/summernote-lite.min.css')}}" />

    <!-- Datetimepicker CSS -->
    <link
        rel="stylesheet"
        href="{{asset('css/bootstrap-datetimepicker.min.css')}}" />

    <!-- Bootstrap Tagsinput CSS -->
    <link
        rel="stylesheet"
        href="{{asset('css/bootstrap-tagsinput.css')}}" />

    <!-- Main CSS -->
    <link
        rel="stylesheet"
        href="{{ asset('css/style.css') }}" type="text/css" rel="stylesheet" />
   

  

    @stack('styles')
</head>

<body>

    <div class="main-wrapper">
        @include('layouts.partials.header')
        @include('layouts.partials.sidebar')
        <div class="page-wrapper">
            <div class="content">
                @yield('content')
            </div>
            @include('layouts.partials.footer')
        </div>
    </div>

    <script src="
    https://cdn.jsdelivr.net/npm/ti-icons@0.1.2/ie7/ie7.min.js
    "></script>


    <!-- jQuery -->
    <script
        src="{{asset('js/jquery-3.7.1.min.js')}}"
        type="text/javascript"></script>

    <!-- Bootstrap Core JS -->
    <script
        src="{{asset('js/bootstrap.bundle.min.js')}}"
        type="text/javascript"></script>

    <!-- Feather Icon JS -->
    <script
        src="{{asset('js/feather.min.js')}}"
        type="text/javascript"></script>

    <!-- Slimscroll JS -->
    <script
        src="{{asset('js/jquery.slimscroll.min.js')}}"
        type="text/javascript"></script>

    <!-- Summernote JS -->
    <script
        src="{{asset('js/summernote-lite.min.js')}}"
        type="text/javascript"></script>

    <!-- Daterangepikcer JS -->
    <script
        src="{{asset('js/moment.min.js')}}"
        type="text/javascript"></script>
    <script
        src="{{asset('js/daterangepicker.js')}}"
        type="text/javascript"></script>

    <!-- Color Picker JS -->
    <script
        src="{{asset('js/pickr.es5.min.js')}}"
        type="text/javascript"></script>

    <!-- Datatable JS -->
    <script
        src="{{asset('js/jquery.dataTables.min.js')}}"
        type="text/javascript"></script>
    <script
        src="{{asset('js/dataTables.bootstrap5.min.js')}}"
        type="text/javascript"></script>

        @yield('scripts')

    

    <!-- Bootstrap Tagsinput JS -->
    <script
        src="{{asset('js/bootstrap-tagsinput.js')}}"
        type="text/javascript"></script>

    <!-- Datetimepicker JS -->
    <script
        src="{{asset('js/bootstrap-datetimepicker.min.js')}}"
        type="text/javascript"></script>

    <!-- Select2 JS -->
    <script
        src="{{asset('js/select2.min.js')}}"
        type="text/javascript"></script>

    <!-- Chart JS -->
    <script
        src="{{asset('js/apexcharts.min.js')}}"
        type="text/javascript"></script>
    <script
        src="{{asset('js/chart-data.js')}}"
        type="text/javascript"></script>

    <!-- Chart JS -->
    <script
        src="{{asset('js/chart.min.js')}}"
        type="text/javascript"></script>
    <script
        src="{{asset('js/chart-data(1).js')}}"
        type="text/javascript"></script>

    <!-- Sticky Sidebar JS -->
    <script
        src="{{asset('js/ResizeSensor.js')}}"
        type="text/javascript"></script>
    <script
        src="{{asset('js/theia-sticky-sidebar.js')}}"
        type="text/javascript"></script>

    <!-- Todo JS -->
    <script
        src="{{asset('js/todo.js')}}"
        type="text/javascript"></script>

    <!-- Custom JS -->
    <script
        src="{{asset('js/script.js')}}"
        type="text/javascript"></script>
    @stack('scripts')

    <!-- Attendance -->
    <script src="{{ asset('js/attendance.js') }}"></script>


</body>

</html>