<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DOWNLIX - BLOG-DETAIL</title>

    {{-- Local CSS --}}
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('css/blog.css') }}">

    {{-- Font Awesome --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@300;400;500;600;700&family=Open+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>

<body>

@include('include.header')

<!-- Hero Section -->
<section id="home" class="hero">
    <div class="hero-bg">
        <div class="hero-overlay"></div>
        <div class="hero-particles"></div>
    </div>

    <div class="hero-content">
        <div class="hero-text">

            <!-- FIXED -->
            <h1 class="hero-title">
                <span class="title-pink">BLOG DETAIL</span>
            </h1>

            <h3 class="hero-subtitle">DOWNLIX &gt; BLOG</h3>

        </div>
    </div>
</section>


<div class="detail-page">

    <!-- Detail Hero -->
    <section class="detail-hero">
        <div class="container">
            <div class="hero-meta">

                <span class="category-badge">
                    {{ $blog->category->name ?? 'UNCATEGORIZED' }}
                </span>

                <div class="meta-info">
                    <span><i class="fas fa-calendar"></i> {{ $blog->date->format('M d, Y') }}</span>
                    <span><i class="fas fa-eye"></i> {{ number_format($blog->views ?? 0) }}</span>
                    <span><i class="fas fa-comment"></i> {{ $blog->comments ?? 0 }}</span>
                    <span><i class="fas fa-heart"></i> {{ $blog->likes ?? 0 }}</span>
                </div>
            </div>

            <h1 class="detail-title">{{ $blog->title }}</h1>

            <p class="detail-subtitle">{{ $blog->excerpt }}</p>

        </div>
    </section>
</div>

    <!-- Content -->
    <section class="detail-content">
        <div class="container">
            <div class="content-layout">

                <!-- Main Content -->
                <div class="main-content">
                    <div class="content-section">
                        <h2>About This Experience</h2>
                        {!! nl2br(e($blog->content)) !!}
                    </div>
                </div>
            </div>
        </div>

    </section>


    <!-- More Blogs -->
    <section class="more-content-section">
        <div class="container">
            <h2 class="section-title">More Blogs</h2>

            <div class="more-content-grid">
                @foreach($moreBlogs as $item)
                    <a href="{{ url('blog/'.$item->id) }}" class="more-content-item">
                        <img src="{{ asset($item->image) }}" loading="lazy">
                        <div class="more-content-overlay">
                            <span class="more-category">{{ $item->category->name }}</span>
                            <h4>{{ $item->title }}</h4>
                            <span class="more-price">${{ $item->price }}</span>
                        </div>
                    </a>
                @endforeach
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
