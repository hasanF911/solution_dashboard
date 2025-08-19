<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('vendor/adminlte/dist/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}">
</head>
<body class="hold-transition layout-top-nav">
<div class="wrapper">
    {{-- Optional Navbar --}}
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <span class="navbar-brand" style="font-weight: bold;">@yield('title')</span>
    </nav>

    {{-- Content --}}
    <div class="content-wrapper">
        <div class="container-fluid pt-4">
            @yield('content')
        </div>
    </div>
</div>
<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendor/adminlte/dist/js/adminlte.min.js') }}"></script>
</body>
</html>