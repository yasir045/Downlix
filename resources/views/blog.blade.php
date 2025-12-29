<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DOWNLIX - BLOGS</title>
    
    {{-- Logo favicon --}}
    <link rel="icon" href="{{ asset('img/favicon.png') }}" type="image/png">

    {{-- Local CSS --}}
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('css/blog.css') }}">

    {{-- Font Awesome --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@300;400;500;600;700&family=Open+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body>

    <!-- Header -->
    @include('include.header')

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-bg">
            <div class="hero-overlay"></div>
            <div class="hero-particles"></div>
        </div>
        <div class="hero-content">
            <div class="hero-text">
                <h1 class="hero-title">
                    <span class="title-pink">OUR BLOGS</span>
                    <h3>DOWNLIX &gt; BLOGS</h3>
                </h1>
            </div>
        </div>
    </section>

    <div class="main-container">

        <!-- Featured Recent Post -->
        <section class="featured-section">
            <div class="container">
                <div class="featured-post">
                    <div class="featured-media">
                        <img src="{{ asset('/img/software2.jpg') }}" alt="Top Digital Download">
                        <div class="media-overlay"></div>
                    </div>
                    <div class="featured-content">
                        <div class="section-header">
                            <h2 class="section-title white">Top digital Downloads</h2>
                            <div class="title-decoration white">
                                <div class="decoration-line"></div>
                                <div class="decoration-dots"><span></span><span></span><span></span></div>
                                <div class="decoration-line"></div>
                            </div>
                        </div>
                        <p class="featured-description">
                            Download an exclusive bundle of premium games with enhanced graphics, exciting missions, and non-stop action. Compatible with Windows and macOS, this bundle offers value-packed entertainment for all ages.
                        </p>
                        <div class="featured-actions">
                            <button class="btn-primary" onclick="window.location.href='#'">
                                <i class="fas fa-eye"></i> View Details
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Info Cards Section -->
        <section class="info-cards-section">
            <div class="container">
                <div class="info-cards-grid">
                    <div class="info-card"><div class="info-icon"><i class="fas fa-gamepad"></i></div><div class="info-content"><h3>Games</h3><p>Get trending action, adventure, and strategy games with one click.</p></div></div>
                    <div class="info-card"><div class="info-icon"><i class="fas fa-book"></i></div><div class="info-content"><h3>eBooks</h3><p>Access best-selling eBooks and educational material instantly.</p></div></div>
                    <div class="info-card"><div class="info-icon"><i class="fas fa-cogs"></i></div><div class="info-content"><h3>Software</h3><p>Explore essential tools for design, coding, productivity & more.</p></div></div>
                    <div class="info-card"><div class="info-icon"><i class="fas fa-music"></i></div><div class="info-content"><h3>Music</h3><p>Download your favorite tracks, albums, and DJ remixes in HQ.</p></div></div>
                </div>
            </div>
        </section>

        <!-- Search & Filter -->
        <section class="search-filter-section">
            <div class="container">
                <div class="search-wrapper">
                    <div class="search-bar">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" id="searchInput" placeholder="Search blogs...">
                        <button class="search-btn"><i class="fas fa-search"></i></button>
                    </div>
                </div>

                <div class="filter-section">
                    <div class="filter-tabs">
                        <button class="filter-btn active" data-filter="all"><i class="fas fa-th"></i> All</button>
                        @foreach($categories as $category)
                        <button class="filter-btn" data-filter="{{ $category->slug }}"><i class="fas fa-folder"></i> {{ $category->name }}</button>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="container">
                <div class="section-header d-flex justify-content-between align-items-center mb-3">
                    <h2 class="section-title">Latest Blogs</h2>
                    <div class="view-controls">
                        <button class="view-btn active" data-view="grid" title="Grid View"><i class="fas fa-th"></i></button>
                        <button class="view-btn" data-view="list" title="List View"><i class="fas fa-list"></i></button>
                    </div>
                </div>

                <!-- Blog Grid -->
                <div class="blog-grid" id="blogGrid"></div>

                <!-- Load More -->
                @if($blogs->count() > 6)
                <div class="load-more-section text-center mt-4">
                    <button class="btn-load-more" id="loadMoreBtn"><i class="fas fa-plus"></i> Load More Blogs</button>
                    <p class="load-info">Showing <span id="currentCount">0</span> of <span id="totalCount">{{ $blogs->count() }}</span> blogs</p>
                </div>
                @endif
            </div>
        </section>
    </div>

 <!-- Newsletter Section -->
<section class="newsletter-section">
    <div class="container">
        <div class="newsletter-content text-center">
            <h3 class="newsletter-title">STAY IN THE LOOP</h3>
            <form class="newsletter-form" method="POST" action="{{ route('newsletter.subscribe') }}">
                @csrf
                <input type="email" name="email" placeholder="Enter your email" class="newsletter-input" required>
                <button type="submit" class="btn btn-dark">Let’s Go</button>
            </form>
        </div>
    </div>
</section>


<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-brand">
                <div class="footer-logo">
                    <img src="/img/favicon.png" alt="">
                    <div class="footer-logo-text">
                        <h4>DOWNLIX</h4>                        
                    </div>
                </div>
                <p class="footer-description">
                    Your go-to place for top digital content—games, apps, eBooks, movies, and more. Keep discovering with our newest updates and offers.
                </p>
                <!-- Added link to User/Platform Guide -->
                <p style="margin-top:10px;">
                    <a href="{{ url('/user-guide') }}" style="color:#ff2e63; text-decoration:underline;">
                        How to Use DOWNLIX (Guide)
                    </a>
                </p>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p class="copyright">&copy; All Rights Reserved - Downlix {{ date('Y') }}</p>
            <div class="social-links">
                <a href="https://www.facebook.com/profile.php?id=61584249478611" class="social-link" target="_blank">
    <i class="fab fa-facebook-f"></i>
</a>

<a href="https://www.reddit.com/u/Beautiful-Cheek-4965/s/UGVuY4PKnC" class="social-link" target="_blank">
    <i class="fab fa-twitter"></i> <!-- Using twitter icon for reddit link -->
</a>

<a href="https://www.instagram.com/downlix25?igsh=OGFmZHp1bnVuZWZv" class="social-link" target="_blank">
    <i class="fab fa-instagram"></i>
</a>

<a href="https://www.youtube.com/@Downlix25" class="social-link" target="_blank">
    <i class="fab fa-youtube"></i>
</a>

            </div>
        </div>
    </div>
</footer>

<style>
       

        /* Fixed Image Wrapper */
        .fixed-image-wrapper {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 200px;
            height: 200px;
            z-index: 999;
            cursor: pointer;
        }

        /* Circular Image */
        .fixed-image-wrapper img.fixed-image {
            width: 100%;
            height: 100%;
           
            display: block;
            position: absolute;
            top: 0;
            left: 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
            transition: transform 0.3s ease;
        }

        .fixed-image-wrapper:hover img.fixed-image {
            transform: scale(1.1);
        }

        /* Scroll Ring */
        .fixed-image-wrapper svg.scroll-ring {
            width: 100%;
            height: 100%;
            transform: rotate(-90deg);
            position: absolute;
            top: 0;
            left: 0;
        }

        .fixed-image-wrapper svg.scroll-ring circle.progress {
            transition: stroke-dasharray 0.3s ease;
            stroke-linecap: round;
        }
    </style>


    <!-- Fixed Image with Scroll Ring -->
    <div class="fixed-image-wrapper" id="scrollTopBtn">
        <img src="img/blog page.png" alt="Home Page" class="fixed-image">
        
    </div>

    <script>
        // Update scroll progress
        window.addEventListener('scroll', function() {
            const scrollTop = window.scrollY;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const scrollPercent = (scrollTop / docHeight) * 100;

            const progressCircle = document.querySelector('.fixed-image-wrapper .progress');
            progressCircle.setAttribute('stroke-dasharray', scrollPercent + ', 100');
        });

        // Scroll to top on click
        document.getElementById('scrollTopBtn').addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    </script>



<script src="{{ asset('js/script.js') }}"></script>


@if(session('success'))
<script>
    window.onload = function() {
        showToast("{{ session('success') }}", "success");
    }
</script>
@endif

@if(session('error'))
<script>
    window.onload = function() {
        showToast("{{ session('error') }}", "error");
    }
</script>
@endif

<script>
function showToast(message, type = 'success') {
    const container = document.getElementById('toast-container');

    // Create toast
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.innerHTML = `
        <span>${message}</span>
        <button class="close">&times;</button>
    `;

    // Close button event
    toast.querySelector('.close').addEventListener('click', () => {
        toast.classList.add('hide');
        setTimeout(() => toast.remove(), 400);
    });

    container.appendChild(toast);

    // Auto remove
    setTimeout(() => {
        toast.classList.add('hide');
        setTimeout(() => toast.remove(), 400);
    }, 3000);
}
</script>

<style>
#toast-container {
    position: fixed;
    top: 1rem;
    right: 1rem;
    z-index: 9999;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}
.toast {
    display: flex;
    justify-content: space-between;
    align-items: center;
    min-width: 250px;
    max-width: 300px;
    padding: 0.7rem 1rem;
    border-radius: 6px;
    color: #fff;
    font-family: sans-serif;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    opacity: 0;
    transform: translateX(120%);
    animation: slide-in 0.2s forwards;
}
.toast.success { background: #28a745; }
.toast.error { background: #dc3545; }
.toast .close {
    background: transparent;
    border: none;
    color: #fff;
    font-size: 1rem;
    cursor: pointer;
}
.toast.hide {
    opacity: 0;
    transform: translateX(120%);
    transition: all 0.4s ease;
}
@keyframes slide-in {
    from { transform: translateX(120%); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}
</style>




  <script>
    const blogPosts = @json($blogPosts);
</script>



    <script src="{{ asset('js/blog.js') }}"></script>
</body>
</html>
