{{-- Header/Navbar --}}
<header class="header">
    <nav class="navbar">
        <div class="nav-container">

            <!-- Hamburger (only for mobile) -->
            <div class="hamburger" id="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>

            <!-- Logo Center -->
            <div class="logo">
                <img src="/img/logo.png" alt="Logo">
            </div>

            <!-- Nav Menu (visible for tablet/desktop) -->
            <ul class="nav-menu">
                <li class="nav-item {{ Request::is('/') ? 'active' : '' }}">
                    <a href="{{ url('/') }}">HOME</a>
                </li>
                <li class="nav-item {{ Request::is('about') ? 'active' : '' }}">
                    <a href="{{ url('/about') }}">ABOUT</a>
                </li>
                <li class="nav-item {{ Request::is('blog') || Request::is('blog/*') ? 'active' : '' }}">
                    <a href="{{ url('/blog') }}">BLOG</a>
                </li>
                <li class="nav-item dropdown 
        {{ Request::is('games') || Request::is('software') || Request::is('ebooks') || Request::is('music') || Request::is('tools') ? 'active' : '' }}">
        <a href="/downloads">Downloads <i class="fas fa-chevron-down"></i></a>
        <div class="dropdown-menu">
            <a href="{{ url('/games') }}">Games</a>
            <a href="{{ url('/software') }}">Software</a>
            <a href="{{ url('/ebooks') }}">eBooks</a>
            <a href="{{ url('/music') }}">Music</a>
            <a href="{{ url('/tools') }}">Utilities</a>
        </div>
    </li>
                <li class="nav-item {{ Request::is('contact') ? 'active' : '' }}">
                    <a href="{{ url('/contact') }}">CONTACTS</a>
                </li>
            </ul>

            <!-- Icons Right -->
            <div class="nav-icons">
                <a href="{{ url('/checkout') }}" class="nav-icon cart">
                    <i class="fas fa-save"></i>
                    <span class="cart-count">{{ count(session('cart', [])) }}</span>
                </a>

                @guest
                <div class="nav-icon">
                    <a class="btn read-more-btn" href="{{ url('/auths') }}">Login</a>
                </div>
                @endguest

                @auth
                <div class="nav-icon">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn read-more-btn">Logout</button>
                    </form>
                </div>
                @endauth
            </div>
        </div>
    </nav>
</header>

<!-- Sidebar (only for mobile) -->
<div class="sidebar" id="sidebar">
    <ul>
        <li><a href="{{ url('/') }}">HOME</a></li>
        <li><a href="{{ url('/about') }}">ABOUT</a></li>
        <li><a href="{{ url('/blog') }}">BLOG</a></li>
        <li><a href="{{ url('/downloads') }}">DOWNLOADS</a></li>
        <li><a href="{{ url('/contact') }}">CONTACTS</a></li>
    </ul>
</div>
<div class="overlay" id="overlay"></div>
<script>
  const hamburger = document.getElementById("hamburger");
  const sidebar = document.getElementById("sidebar");
  const overlay = document.getElementById("overlay");

  hamburger.addEventListener("click", () => {
    sidebar.classList.toggle("active");
    overlay.classList.toggle("active");
    hamburger.classList.toggle("open");
  });

  overlay.addEventListener("click", () => {
    sidebar.classList.remove("active");
    overlay.classList.remove("active");
    hamburger.classList.remove("open");
  });
</script>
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
