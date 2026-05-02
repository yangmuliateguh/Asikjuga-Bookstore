<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />

        <title>{{ config('app.name') }}</title>

        {{-- bootstrap 5 css --}}
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

        {{-- font awesome icons --}}
        <script src="https://use.fontawesome.com/releases/v6.1.0/js/all.js" crossorigin="anonymous"></script>

        {{-- dashboard css --}}
        <link href="{{ asset('css/dashboard/styles.css') }}" rel="stylesheet" />
    </head>
    <body class="sb-nav-fixed">
        @include('partials.navbar')
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <div class="sb-sidenav-menu-heading">Menu</div>
                            <a class="nav-link" href="{{ route('dashboard.index') }}">
                                <div class="sb-nav-link-icon"><i class="fa-solid fa-database"></i></div>
                                Index
                            </a>
                            <a class="nav-link" href="{{ route('dashboard.books.index') }}">
                                <div class="sb-nav-link-icon"><i class="fa-solid fa-book"></i></div>
                                Daftar Buku
                            </a>
                            <a class="nav-link" href="{{ route('dashboard.jenis.index') }}">
                                <div class="sb-nav-link-icon"><i class="fa-solid fa-font"></i></div>
                                Daftar Jenis Buku
                            </a>
                            <a class="nav-link" href="{{ route('dashboard.identitas.index') }}">
                                <div class="sb-nav-link-icon"><i class="fa-solid fa-fingerprint"></i></div>
                                Daftar Identitas Buku
                            </a>
                        </div>
                    </div>
                </nav>
            </div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <button class="btn btn-outline-primary btn-sm order-1 order-lg-0 me-4 me-lg-0 mt-4" id="sidebarToggle" href="#!">
                            <i class="fas fa-bars"></i> Sidebar Menu
                        </button>
                        @yield('content')
                    </div>
                </main>
                @include('partials.footer')
            </div>
        </div>

        {{-- bootstrap 5 js --}}
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>

        {{-- dashboard script --}}
        <script src="{{ asset('js/dashboard/scripts.js') }}"></script>
    </body>
</html>
