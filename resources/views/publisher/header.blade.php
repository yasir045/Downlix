<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
  <title>Downlix - Publisher</title>

  {{-- Favicon --}}
  <link rel="icon" href="{{ asset('/img/favicon.png') }}" type="image/x-icon">

  {{-- CSS --}}
  <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet"/>
  <link href="{{ asset('assets/css/animate.css') }}" rel="stylesheet"/>
  <link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet"/>
  <link href="{{ asset('assets/css/sidebar-menu.css') }}" rel="stylesheet"/>
  <link href="{{ asset('assets/css/app-style.css') }}" rel="stylesheet"/>
  <style>
    .default-initial {
  width: 40px;
  height: 40px;
  background-color: #0d0164; /* purple-ish background */
  color: #fff;
  display: flex;
  justify-content: center;
  align-items: center;
  font-weight: bold;
  font-size: 18px;
  border-radius: 50%;
}

  </style>
</head>

<body class="bg-theme" style="background: linear-gradient(90deg, #000428, #004e92);">

<div id="wrapper">

  <!-- Sidebar -->
  <div id="sidebar-wrapper" data-simplebar data-simplebar-auto-hide="true">
    <div class="brand-logo text-center">
      <a href="{{ route('publisher.dashboard') }}">
        <img src="/img/logo.png" class="logo-icon mb-2" alt="logo">
      </a>
    </div>

    @php
        $publisher = \App\Models\Publisher::with('user')->where('user_id', auth()->id())->first();
    @endphp

    <ul class="sidebar-menu do-nicescrol">
      <li class="sidebar-header">MAIN NAVIGATION</li>

      <li class="{{ Request::is('publisher/dashboard') ? 'active' : '' }}">
        <a href="{{ route('publisher.dashboard') }}">
          <i class="zmdi zmdi-view-dashboard text-info"></i> 
          <span>Dashboard</span>
        </a>
      </li>

      <li class="{{ Request::is('publisher/uploads/create') ? 'active' : '' }}">
        <a href="{{ route('publisher.uploads.create') }}">
          <i class="zmdi zmdi-cloud-upload text-info"></i> 
          <span>Upload Content</span>
        </a>
      </li>

      <li class="{{ Request::is('publisher/uploads') ? 'active' : '' }}">
        <a href="{{ route('publisher.uploads.index') }}">
          <i class="zmdi zmdi-cloud text-info"></i> 
          <span>My Uploads</span>
        </a>
      </li>

      <!-- Categories Dropdown -->
      <li class="nav-item dropdown">
        <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
          <i class="zmdi zmdi-collection-item text-info"></i> Categories
        </a>
        <ul class="dropdown-menu shadow border-rounded" style="background: linear-gradient(90deg, #000428fd, #004e92b0); border: none; min-width: 220px;">
          @foreach(\App\Models\Category::all() as $category)
            <li>
              <a class="dropdown-item" href="{{ route('publisher.uploads.index') }}?category={{ $category->id }}">
                {{ $category->name }}
              </a>
            </li>
          @endforeach
        </ul>
      </li>

      <li class="{{ Request::is('publisher/wallet*') ? 'active' : '' }}">
        <a href="{{ route('publisher.wallet') }}">
          <i class="zmdi zmdi-money text-info"></i> 
          <span>My Wallet</span>
        </a>
      </li>

      <li class="{{ Request::is('publisher/profile*') ? 'active' : '' }}">
        <a href="{{ route('publisher.profile', ['id' => $publisher->id]) }}">
          <i class="zmdi zmdi-face text-info"></i> 
          <span>Profile</span>
        </a>
      </li>

      <li>
        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
          <i class="zmdi zmdi-power text-info"></i> 
          <span>Logout</span>
        </a>
      </li>

      <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
      </form>
    </ul>
  </div>
  <!-- End Sidebar -->

  <!-- Topbar Header -->
  <header class="topbar-nav">
    <nav class="navbar navbar-expand fixed-top">
      <ul class="navbar-nav mr-auto align-items-center">
        <li class="nav-item">
          <a class="nav-link toggle-menu" href="javascript:void();">
            <i class="icon-menu menu-icon text-info"></i>
          </a>
        </li>

        <li class="nav-item">
          <form class="search-bar" action="{{ route('publisher.uploads.index') }}" method="GET">
            <input type="text" name="q" class="form-control" placeholder="Search your uploads">
            <a href="javascript:void(0);" onclick="this.closest('form').submit();">
              <i class="icon-magnifier text-info"></i>
            </a>
          </form>
        </li>
      </ul>

      <ul class="navbar-nav align-items-center right-nav-link">
  <!-- Profile -->
  <li class="nav-item">
    <a class="nav-link dropdown-toggle dropdown-toggle-nocaret" data-toggle="dropdown" href="#">
      <span class="user-profile">
        @if(auth()->user()->profile_pic)
          <img src="{{ asset(auth()->user()->profile_pic) }}" class="img-circle" alt="publisher avatar">
        @else
          <div class="img-circle default-initial">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
          </div>
        @endif
      </span>
    </a>
    <ul class="dropdown-menu dropdown-menu-right">
      <li class="dropdown-item user-details">
        <a href="javascript:void();">
          <div class="media">
            <div class="avatar">
              @if(auth()->user()->profile_pic)
                <img class="align-self-start mr-3" src="{{ asset(auth()->user()->profile_pic) }}">
              @else
                <div class="img-circle default-initial">
                  {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
              @endif
            </div>
            <div class="media-body">
              <h6 class="mt-2 user-title">{{ auth()->user()->name }}</h6>
              <p class="user-subtitle">{{ auth()->user()->email }}</p>
            </div>
          </div>
        </a>
      </li>
      <li class="dropdown-divider"></li>
      <li class="dropdown-item"><a href="{{ url('/') }}"><i class="icon-home mr-2 text-info"></i> Home Page</a></li>
      <li class="dropdown-divider"></li>
      <li class="dropdown-item">
        <i class="icon-power mr-2 text-info"></i>
        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
      </li>
    </ul>
  </li>
</ul>

    </nav>
  </header>
  <!-- End Topbar Header -->

    <!-- Toast Container -->
<div id="toast-container"></div>

@if(session('success'))
<script>
    showToast("{{ session('success') }}", "success");
</script>
@endif

@if(session('error'))
<script>
    showToast("{{ session('error') }}", "error");
</script>
@endif
