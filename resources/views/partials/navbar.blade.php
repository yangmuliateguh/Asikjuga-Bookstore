<nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
    <!-- Navbar Brand-->
    <a class="navbar-brand ps-3" href="{{ url('/') }}">{{ config('app.name') }}</a>
    <!-- Navbar-->
    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link " aria-current="page" href="{{ route('dashboard.index') }}">Dashboard</a>
        </li>
    </ul>
</nav>
