<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <title>@yield('title', 'Admin Dashboard')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="{{ asset('adminlte/css/adminlte.css') }}" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
    @vite('resources/css/app.css')
  </head>

  <body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
    <div class="app-wrapper">

      {{-- Header --}}
      <nav class="app-header navbar navbar-expand bg-body">
  <div class="container-fluid ">
    <li class="nav-item m-1 list-none ">
      <a href="#" class="nav-link disabled text-black-100 flex items-center space-x-2 ml-4">
        <i class="nav-icon bi bi-person-circle text-2xl"></i>
        <span class=" text-lg">Welcome {{ $name }}</span>
      </a>
    </li>
  </div>
</nav>


      {{-- Sidebar --}}
      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
          <a href="{{ url('dashboard') }}" class="brand-link d-flex align-items-center">
            <img src="{{ asset('adminlte/assets/img/AdminLTELogo.png') }}" class="brand-image opacity-75 shadow me-2" />
            <span class="brand-text fw-light">Admin Dashboard</span>
          </a>
        </div>

        <div class="sidebar-wrapper">
          <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation">
              <li class="nav-item rounded-md hover:bg-blue-400 transition-colors duration-200">
                  <a href="/dashboard" class="nav-link  {{ Request::is('dashboard') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-speedometer2 mr-2"></i>
                    <p class="m-0">Dashboard</p>
                  </a>
              </li>

              <li class="nav-item rounded-md hover:bg-blue-400 transition-colors duration-200">
                <a href="/admin-categories" class="nav-link  {{ Request::is('admin-categories') ? 'active' : '' }}">
                  <i class="nav-icon bi bi-folder2-open"></i>
                  <p>Categories</p>
                </a>
              </li>
              <li class="nav-item rounded-md hover:bg-blue-400 transition-colors duration-200">
                <a href="/add-quiz" class="nav-link {{ Request::is('add-quiz') ? 'active' : '' }}">
                  <i class="nav-icon bi bi-question-circle-fill"></i>
                  <p>Quiz</p>
                </a>
              </li>
              <li class="nav-item rounded-md hover:bg-blue-400 transition-colors duration-200">
                <a href="/admin-logout" class="nav-link text-danger ">
                  <i class="nav-icon bi bi-box-arrow-right"></i>
                  <p>Logout</p>
                </a>
              </li>
            </ul>
          </nav>
        </div>
      </aside>

      {{-- Main Content --}}
      <main class="app-main p-4">
        @yield('content')
      </main>

      {{-- Footer --}}
      <footer class="app-footer mt-auto">
        <div class="float-end d-none d-sm-inline">Anything you want</div>
        <strong>&copy; 2014-2025 <a href="https://adminlte.io">AdminLTE.io</a>.</strong> All rights reserved.
      </footer>

    </div>

    <script src="{{ asset('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('adminlte/js/adminlte.min.js') }}"></script>
   


  </body>
</html>
