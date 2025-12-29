<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
  <title>Downlix</title>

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
  background-color: #6c5ce7; /* purple-ish background */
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

<!-- Start wrapper-->
<div id="wrapper">

  <!-- Sidebar -->
  <div id="sidebar-wrapper">

    <div class="brand-logo text-center">
      <a href="{{ route('admin.dashboard') }}">
        <img src="/img/logo.png" class="logo-icon mb-2" alt="logo">
      </a>
    </div>

    <ul class="sidebar-menu do-nicescroll">
    <li class="sidebar-header">MAIN NAVIGATION</li>

    <li class="{{ Request::is('admin/dashboard') ? 'active' : '' }}">
        <a href="{{ route('admin.dashboard') }}">
            <i class="zmdi zmdi-view-dashboard text-info"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <li class="{{ Request::is('admin/customers*') ? 'active' : '' }}">
        <a href="{{ route('admin.customers.index') }}">
            <i class="zmdi zmdi-accounts text-info"></i>
            <span>Customers</span>
        </a>
    </li>

    <li class="{{ Request::is('admin/publishers*') ? 'active' : '' }}">
        <a href="{{ route('admin.publishers') }}">
            <i class="zmdi zmdi-accounts-list text-info"></i>
            <span>Publishers</span>
        </a>
    </li>

    <li class="nav-item dropdown">
        <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
            <i class="zmdi zmdi-collection-item text-info"></i> Categories
        </a>
        <ul class="dropdown-menu shadow border-rounded">
            <li><a class="dropdown-item" href="{{ route('admin.categories.index') }}">➕ Add Category</a></li>
            <li><a class="dropdown-item" href="{{ route('admin.subcategories.index') }}">➕ Add Subcategory</a></li>
        </ul>
    </li>

    <li class="{{ Request::is('admin/uploads*') ? 'active' : '' }}">
        <a href="{{ route('admin.uploads.index') }}">
            <i class="zmdi zmdi-cloud-upload text-info"></i>
            <span>Uploads</span>
        </a>
    </li>

     <li class="{{ Request::is('admin/blogs*') ? 'active' : '' }}">
    <a href="{{ route('admin.blogs.index') }}">
        <i class="zmdi zmdi-file-text zmdi-hc-fw text-info"></i>
        <span>Blogs</span>
    </a>
</li>

    <li class="{{ Request::is('admin/roles*') ? 'active' : '' }}">
        <a href="{{ route('roles.index') }}">
            <i class="zmdi zmdi-accounts-list text-info"></i>
            <span>Roles</span>
        </a>
    </li>

    <li class="{{ Request::is('admin/permissions*') ? 'active' : '' }}">
        <a href="{{ route('permissions.index') }}">
            <i class="zmdi zmdi-lock text-info"></i>
            <span>Permissions</span>
        </a>
    </li>

    <li class="{{ Request::is('admin/purchases*') ? 'active' : '' }}">
        <a href="{{ route('admin.purchases.index') }}">
            <i class="zmdi zmdi-shopping-cart text-info"></i>
            <span>Purchases</span>
        </a>
    </li>

    <li class="{{ Request::is('admin/wallet*') ? 'active' : '' }}">
        <a href="{{ route('admin.wallet') }}">
            <i class="zmdi zmdi-money text-info"></i>
            <span>My Wallet</span>
        </a>
    </li>

    <li class="{{ Request::is('admin/messages*') ? 'active' : '' }}">
        <a href="{{ route('admin.messages') }}">
            <i class="zmdi zmdi-email text-info"></i>
            <span>Messages</span>
        </a>
    </li>

    <li class="{{ Request::is('admin/profile*') ? 'active' : '' }}">
        <a href="{{ route('admin.profile') }}">
            <i class="zmdi zmdi-face text-info"></i>
            <span>Profile</span>
        </a>
    </li>

    {{-- Logout --}}
    <li>
        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            Logout
        </a>
    </li>
</ul>
<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
    @csrf
</form>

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
        <form class="search-bar" action="{{ route('admin.search') }}" method="GET">
            <input type="text" name="q" class="form-control" placeholder="Search here..." required>
            <a href="javascript:void(0);" onclick="this.closest('form').submit();">
                <i class="icon-magnifier text-info"></i>
            </a>
        </form>
    </li>
</ul>


      <ul class="navbar-nav align-items-center right-nav-link">
        <!-- Messages -->
        <li class="nav-item dropdown-lg">
          <a class="nav-link dropdown-toggle dropdown-toggle-nocaret waves-effect" data-toggle="dropdown" href="#">
            <i class="fa fa-envelope-open-o text-info"></i>
          </a>
          <div class="dropdown-menu dropdown-menu-right">
            <a class="dropdown-item">No new messages</a>
          </div>
        </li>

        <!-- Notifications -->
        <li class="nav-item dropdown-lg">
          <a class="nav-link dropdown-toggle dropdown-toggle-nocaret waves-effect" data-toggle="dropdown" href="#">
            <i class="fa fa-bell-o text-info"></i>
          </a>
          <div class="dropdown-menu dropdown-menu-right">
            <a class="dropdown-item">No new notifications</a>
          </div>
        </li>

        <!-- Profile -->
        <!-- Profile -->
<li class="nav-item">
  <a class="nav-link dropdown-toggle dropdown-toggle-nocaret" data-toggle="dropdown" href="#">
    <span class="user-profile">
      @if(Auth::user()->profile_pic)
        <img src="{{ asset(Auth::user()->profile_pic) }}" class="img-circle" alt="admin avatar">
      @else
        <div class="img-circle default-initial">
          {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
        </div>
      @endif
    </span>
  </a>
  <ul class="dropdown-menu dropdown-menu-right">
    <li class="dropdown-item user-details">
      <a href="javascript:void();">
        <div class="media">
          <div class="avatar">
            @if(Auth::user()->profile_pic)
              <img class="align-self-start mr-3" src="{{ asset(Auth::user()->profile_pic) }}">
            @else
              <div class="img-circle default-initial">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
              </div>
            @endif
          </div>
          <div class="media-body">
            <h6 class="mt-2 user-title">{{ Auth::user()->name }}</h6>
            <p class="user-subtitle">{{ Auth::user()->email }}</p>
          </div>
        </div>
      </a>
    </li>
    <li class="dropdown-divider"></li>
    <li class="dropdown-item">
      <a href="{{ route('admin.profile') }}" class="text-info">
        <i class="icon-settings mr-2"></i> Settings
      </a>
    </li>
  </ul>
</li>

<li class="dropdown-divider"></li>

<li class="dropdown-item">
    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="text-info">
        <i class="icon-power mr-2"></i> Logout
    </a>
</li>
  </ul>
</li>

      </ul>
    </nav>
  </header>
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
