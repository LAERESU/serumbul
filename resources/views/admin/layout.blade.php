<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Panel — @yield('title')</title>
  @vite(['resources/css/admin.css'])
</head>
<body>
  <div class="sidebar">
    <h2>Web Desa</h2>
    <ul>
      <li>
        <a href="{{ route('admin.dashboard') }}" 
            class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            Dashboard
        </a>
        </li>

        <li>
        <a href="{{ route('kegiatan.index') }}" 
            class="{{ request()->routeIs('kegiatan.*') ? 'active' : '' }}">
            Kegiatan
        </a>
        </li>

        <li>
        <a href="{{ route('data_desa.index') }}" 
            class="{{ request()->routeIs('data_desa.*') ? 'active' : '' }}">
            Data Desa
        </a>
        </li>
      {{-- <li><a href="{') }}">Lembaga</a></li> --}}
    </ul>
  </div>
  <div class="main-content">
    @yield('content')
  </div>
</body>
</html>
