<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Farhan">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SIJARU') }}</title>

    <link rel="icon" href="{{ asset('images/favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <script src="{{ asset('js/app.js') }}"></script>
</head>

<body>

    <div class="d-flex" id="wrapper">
        <div class="bg-primary border-right" id="sidebar-wrapper">
            <div class="sidebar-heading text-white">SI JALAN RUSAK</div>

            <div class="list-group list-group-flush">
                <a href="{{ url('dashboard') }}" class="list-group-item list-group-item-action {{ Request::is('dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ url('jalan') }}" class="list-group-item list-group-item-action {{ Request::is('jalan') ? 'active' : '' }}">Jalan</a>
                <a href="{{ url('laporan') }}" class="list-group-item list-group-item-action {{ Request::is('laporan') ? 'active' : '' }}">Laporan Kerusakan</a>
                <a href="{{ url('perbaikan') }}" class="list-group-item list-group-item-action {{ Request::is('perbaikan') ? 'active' : '' }}">Perbaikan Jalan</a>

                <a class="list-group-item list-group-item-action" href="{{ route('logout') }}"
                    onclick="event.preventDefault();
                             if(confirm('Apakah Anda yakin ingin keluar dari sistem?')) {
                                 document.getElementById('logout-form').submit();
                             }">
                    {{ __('Logout') }}
                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>
        </div>

        <div id="page-content-wrapper">
            <div class="container-fluid p-4">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="{{ asset('bootstrap/js/bootstrap.min.js') }}"></cript>
    <script src="{{ asset('js/app.js') }}"></script>

</body>
</html>
