{{-- Header/Navbar --}}
<header class="header">
<!-- ======= TOPBAR START ======= -->
<div class="topbar">
    <div class="topbar-left">
        <div class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" id="languageDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="fas fa-globe"></i>
    </a>
    <ul class="dropdown-menu" aria-labelledby="languageDropdown" style="z-index:9999; list-style:none; padding-left:0;">
        <li><a class="dropdown-item lang-select" href="#" data-lang="en"><img src="https://flagcdn.com/w20/us.png">&nbsp; English</a></li>
        <li><a class="dropdown-item lang-select" href="#" data-lang="fr"><img src="https://flagcdn.com/w20/fr.png"> &nbsp;French</a></li>
        <li><a class="dropdown-item lang-select" href="#" data-lang="es"><img src="https://flagcdn.com/w20/es.png">&nbsp; Spanish</a></li>
        <li><a class="dropdown-item lang-select" href="#" data-lang="ur"><img src="https://flagcdn.com/w20/pk.png">&nbsp; Urdu</a></li>
        <li><a class="dropdown-item lang-select" href="#" data-lang="ar"><img src="https://flagcdn.com/w20/sa.png">&nbsp; Arabic</a></li>
        <li><a class="dropdown-item lang-select" href="#" data-lang="zh-CN"><img src="https://flagcdn.com/w20/cn.png">&nbsp; Chinese</a></li>
    </ul>
</div>
    </div>

    <div class="topbar-right">
        <span><i class="fas fa-envelope"></i> info@downlix.com</span>
        <span><i class="fas fa-phone"></i> +1 316 712-8886</span>

       <a href="https://www.facebook.com/profile.php?id=61584249478611" target="_blank">
    <i class="fab fa-facebook"></i>
</a>

<a href="https://www.reddit.com/u/Beautiful-Cheek-4965/s/UGVuY4PKnC" target="_blank">
    <i class="fab fa-reddit"></i>
</a>

<a href="https://www.instagram.com/downlix25?igsh=OGFmZHp1bnVuZWZv" target="_blank">
    <i class="fab fa-instagram"></i>
</a>

<a href="https://www.youtube.com/@Downlix25" target="_blank">
    <i class="fab fa-youtube"></i>
</a>

    </div>
</div>
<!-- ======= TOPBAR END ======= -->

    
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
        <a href="/downloads">DOWNLOADS</a>
        <div class="dropdown-menu">
            <a href="{{ url('/games') }}">Games</a>
            <a href="{{ url('/software') }}">Software</a>
            <a href="{{ url('/ebooks') }}">eBooks</a>
            <a href="{{ url('/music') }}">Music</a>
            <a href="{{ url('/tools') }}">Utilities</a>
        </div>
    </li>
    <li class="nav-item {{ Request::is('sellers') ? 'active' : '' }}">
                    <a href="{{ url('/sellers') }}">SELLERS</a>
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
<li class="nav-item dropdown">
    <a href="#" class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="display:flex; align-items:center; justify-content:center; width:40px; height:40px; border-radius:50%; background:#f02076; color:#fff; font-weight:bold;">
        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
    </a>
    <div class="dropdown-menu" style="margin-right:20px;">
        <a class="dropdown-item" href="
            @if(Auth::user()->role === 'admin')
                {{ route('admin.dashboard') }}
            @elseif(Auth::user()->role === 'publisher')
                {{ route('publisher.dashboard') }}
            @else
                {{ route('user.dashboard') }}
            @endif
        ">Dashboard</a>
        <div class="nav-icon"  style="margin: 10px;">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn read-more-btn">Logout</button>
                    </form>
                </div>
    </div>
</li>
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
<style>
  body > .skiptranslate:nth-child(1),
  body > .skiptranslate iframe.goog-te-banner-frame {
    display: none !important;
    height: 0 !important;
    width: 0 !important;
    visibility: hidden !important;
  }

  body {
    top: 0px !important;
  }

  .goog-logo-link,
  .goog-te-gadget {
    display: none !important;
  }
</style>
<script>
  function triggerTranslate(lang) {
    const combo = document.querySelector(".goog-te-combo");
    if (combo) {
      combo.value = lang;
      combo.dispatchEvent(new Event("change"));
    } else {
      alert("Google Translate not ready yet.");
    }
  }

  // Dropdown link click
  document.addEventListener("DOMContentLoaded", function () {
    const links = document.querySelectorAll(".lang-select");
    links.forEach(function (link) {
      link.addEventListener("click", function (e) {
        e.preventDefault();
        const lang = link.getAttribute("data-lang");
        triggerTranslate(lang);
      });
    });
  });
</script>
<div id="google_translate_element" style="display:none;"></div>
<script type="text/javascript">
  function googleTranslateElementInit() {
    new google.translate.TranslateElement({
      pageLanguage: 'en',
      includedLanguages: 'en,fr,es,ur,ar,zh-CN'
    }, 'google_translate_element');
  }
</script>
<script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
<script>
  const topbar = document.querySelector(".topbar");
const navbar = document.querySelector(".navbar");

function adjustNavbar() {
    const topbarHeight = topbar.offsetHeight;
    navbar.style.top = topbarHeight + "px"; // navbar topbar ke niche
}

// Page load aur resize par adjust karo
window.addEventListener("load", adjustNavbar);
window.addEventListener("resize", adjustNavbar);

// Scroll behavior
let prevScrollpos = window.pageYOffset;
window.addEventListener("scroll", function() {
    let currentScrollPos = window.pageYOffset;
    const topbarHeight = topbar.offsetHeight;

    if(prevScrollpos > currentScrollPos){
        topbar.style.top = "0";
        navbar.style.top = topbarHeight + "px";
    } else {
        topbar.style.top = "-" + topbarHeight + "px";
        navbar.style.top = "0";
    }
    prevScrollpos = currentScrollPos;
});

</script>