<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Sistem Parkir')</title>

  {{-- Bootstrap 5 CDN --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  {{-- Style Global --}}
  <style>
    body {
      min-height: 100vh;
      display: flex;
      background: #f1f3f6;
      font-family: Arial, sans-serif;
    }
    .sidebar {
      width: 300px;
      background: #0d6efd;
      color: #fff;
      flex-shrink: 0; /* biar sidebar tetap 300px */
      height: 100vh; /* full tinggi layar */
      position: fixed; /* nempel kiri */
      top: 0;
      left: 0;
    }
    .sidebar h4 {
      color: #fff;
      font-weight: 600;
    }
    .sidebar .nav-link {
      color: #cfd8ef;
      font-weight: 500;
      border-radius: .5rem;
      margin-bottom: 5px;
      transition: 0.2s;
    }
    .sidebar .nav-link:hover {
      background: rgba(255,255,255,0.15);
      color: #fff;
    }
    .sidebar .nav-link.active {
      background-color: #fff;
      color: #0d6efd !important;
    }
    .content {
      flex: 1;
      padding: 40px;
      font-size: 1.1rem;
      margin-left: 300px; /* geser isi biar ga ketiban sidebar */
    }
    .content h3 {
      font-size: 2rem;
      font-weight: 700;
    }
  </style>

  @stack('styles')
</head>
<body>
  {{-- Sidebar --}}
  <div class="sidebar d-flex flex-column p-3">
    @php
      $setting = \App\Models\Setting::first();
    @endphp

    <div class="mb-4 text-center">
      @if($setting && $setting->logo)
        <img src="{{ asset('storage/'.$setting->logo) }}" 
             alt="Logo" 
             style="max-height: 60px; margin-bottom: 10px;">
      @else
        <span style="font-size: 2rem;">🚗</span>
      @endif
      <h4 class="mt-2">{{ $setting->company_name ?? 'Sistem Parkir' }}</h4>
    </div>

    <ul class="nav nav-pills flex-column mb-auto">
      <li>
        <a href="{{ route('parking.scan') }}" 
           class="nav-link {{ request()->routeIs('parking.scan') ? 'active' : '' }}">
          Scan
        </a>
      </li>
      <li>
        <a href="{{ route('parking.form') }}" 
           class="nav-link {{ request()->routeIs('parking.form') ? 'active' : '' }}">
          Form
        </a>
      </li>
      <li>
        <a href="{{ route('parking.report') }}" 
           class="nav-link {{ request()->routeIs('parking.report') ? 'active' : '' }}">
          Laporan
        </a>
      </li>
      <li>
        <a href="{{ route('parking.setting') }}" 
           class="nav-link {{ request()->routeIs('parking.setting') ? 'active' : '' }}">
          Setting
        </a>
      </li>
    </ul>
  </div>

  {{-- Content --}}
  <div class="content">
    @yield('content')
  </div>

  {{-- Bootstrap JS CDN --}}
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')
</body>
</html>
