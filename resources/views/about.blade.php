<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DOWNLIX - ABOUT-US</title>

     {{-- Logo favicon --}}
    <link rel="icon" href="{{ asset('img/favicon.png') }}" type="image/png">

    {{-- Local CSS --}}
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">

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
                <span class="title-pink">ABOUT US</span>
                 <h3 class="">DOWNLIX &gt; ABOUT US</h3>
            </h1>
            
            
        </div>
    </div>
</section>

    <!-- About Club Section -->
    <section class="about-section">
    <div class="container">
        <div class="about-content">
    <div class="about-text">
        <span class="section-label">About Me</span>
        <h2 class="section-title">Hi, I’m Downlix</h2>
        <p class="main-description">
            Hey there, I’m Downlix, your digital buddy built by the creative minds at Softex Solutions. I was designed to make your digital life easier, bringing apps, games, eBooks, music, movies, and more right to your fingertips.
        </p>
        <p class="sub-description">
            I’m fast, secure, and always ready when you are. Whether you’re a student, gamer, developer, or entrepreneur, I’ve got something for you. My mission? To give you instant access to high-quality digital content while keeping things smooth, simple, and enjoyable.
        </p>
        <button class="read-more-btn" onclick="window.location='{{ route('downloads') }}'">Explore Resources</button>

    </div>
    <div class="about-image">
        <img src="img/2.jpg" alt="Digital Downloads" />
    </div>
</div>

    </div>

<div class="container">
        <p class="about-text">
            I’ve got a whole world of digital goodies waiting for you  apps, music, games, books, and more. With instant access, safe downloads, and a smooth ride, I’m built for people who truly love digital content.
        </p>

        <div class="features-grid">
            <div class="feature-item" data-aos="fade-up" data-aos-delay="100">
                <div class="feature-icon">
                    <img src="{{ asset('img/Untitled-1-01.png') }}" alt="">
                </div>
                <h3 class="feature-title">INSTANT ACCESS</h3>
            </div>
            <div class="feature-item" data-aos="fade-up" data-aos-delay="200">
                <div class="feature-icon">
                    <img src="{{ asset('img/Untitled-1-02.png') }}" alt="">
                </div>
                <h3 class="feature-title">GAMES</h3>
            </div>
            <div class="feature-item" data-aos="fade-up" data-aos-delay="300">
                <div class="feature-icon">
                    <img src="{{ asset('img/Untitled-1-03.png') }}" alt="">
                </div>
                <h3 class="feature-title">MUSIC</h3>
            </div>
            <div class="feature-item" data-aos="fade-up" data-aos-delay="400">
                <div class="feature-icon">
                    <img src="{{ asset('img/Untitled-1-04.png') }}" alt="">
                </div>
                <h3 class="feature-title">EBOOKS</h3>
            </div>
            <div class="feature-item" data-aos="fade-up" data-aos-delay="500">
                <div class="feature-icon">
                    <img src="{{ asset('img/Untitled-1-05.png') }}" alt="">
                </div>
                <h3 class="feature-title">SECURE DOWNLOADS</h3>
            </div>
        </div>
    </div>
</section>


    <!-- Features Section -->
    <section class="features-section">
    <div class="container">
        <div class="features-header text-center">
            <span class="section-label">WHY I'M BUILT FOR YOU</span>
            <h2 class="section-title">Everything I’m here to offer</h2>
            <div class="title-decoration">
                <div class="sound-wave">
                    <span></span><span></span><span></span><span></span><span></span>
                </div>
            </div>
        </div>
        
        <div class="features-content">
            <div class="features-left">
                <div class="feature-item1">
                    <span class="feature-number">01.</span>
                    <span class="feature-title1">Instant Downloads</span>
                    <p class="feature-description">
                        I don’t keep you waiting—the moment you place an order, your files are ready to download right away.
                    </p>
                </div>
                
                <div class="feature-item1">
                    <span class="feature-number">02.</span>
                    <span class="feature-title1">Secure Payments</span>
                    <p class="feature-description">
                        Your trust means everything to me. That’s why I use strong encryption and safe gateways for every single payment.
                    </p>
                </div>
                
                <div class="feature-item1">
                    <span class="feature-number">03.</span>
                    <span class="feature-title1">Lifetime Access</span>
                    <p class="feature-description">
                        Once you grab something, it’s yours for life. You can always head back to your dashboard and re-download whenever you like.
                    </p>
                </div>
            </div>
            
            <div class="download-grid">
                <div class="download-item"> <img src="{{ asset('img/instant download.png') }}" alt=""></div>
                <div class="download-item"> <img src="{{ asset('img/creator friendly.png') }}" alt=""></div>
                <div class="download-item"> <img src="{{ asset('img/secure payment.png') }}" alt=""></div>
                <div class="download-item"> <img src="{{ asset('img/multiple formet.png') }}" alt=""></div>
                <div class="download-item"> <img src="{{ asset('img/lifetime access.png') }}" alt=""></div>
                <div class="download-item"> <img src="{{ asset('img/premium file.png') }}" alt=""></div>
            </div>

            <div class="features-right">
                <div class="feature-item1">
                    <span class="feature-number">04.</span>
                    <span class="feature-title1">Creator-Friendly</span>
                    <p class="feature-description">
                        I’m here for creators too. Upload, manage, and sell your digital content with tools that make the process simple.
                    </p>
                </div>
                
                <div class="feature-item1">
                    <span class="feature-number">05.</span>
                    <span class="feature-title1">Multiple Formats</span>
                    <p class="feature-description">
                        I speak your language: PSDs, ZIPs, MP3s, PDFs, and plenty more. Whatever you need, I’ve got it covered.
                    </p>
                </div>
                
                <div class="feature-item1">
                    <span class="feature-number">06.</span>
                    <span class="feature-title1">Free & Premium Files</span>
                    <p class="feature-description">
                        Sometimes you want freebies, sometimes premium gems — I offer both, always upfront, with no hidden tricks.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="testimonials-section">
    <div class="container">
        <div class="section-header">
                <span class="section-label">WHAT PEOPLE SAY</span>
                <h2 class="section-title white">WHY THEY LOVE IS</h2>
                <div class="title-decoration white">
                    <div class="decoration-line"></div>
                    <div class="decoration-dots"><span></span><span></span><span></span></div>
                    <div class="decoration-line"></div>
                </div>
            </div>
        <div class="testimonials-slider">
            <button class="nav-arrow nav-prev" id="prevBtn"><i class="fas fa-chevron-left"></i></button>
            <button class="nav-arrow nav-next" id="nextBtn"><i class="fas fa-chevron-right"></i></button>

            <div class="slider-container">
                <div class="slider-track" id="sliderTrack">
                    @php
    $testimonials = [
            [
        'name' => 'Downlix',
        'img' => 'home page.png',
        'text' => 'New testimonials coming soon!'
    ],

    [
        'name' => 'Downlix',
        'img' => 'home page.png',
        'text' => 'New testimonials coming soon!'
    ],
        // [
        //     'name' => 'Muhammad Tayyab',
        //     'img' => 'tayyab.jpg',
        //     'text' => 'I’m impressed by how easy it is to manage my downloads. A great solution for creators and freelancers.'
        // ],
        // [
        //     'name' => 'Muhammad Abdullah',
        //     'img' => 'abdullah.jpg',
        //     'text' => 'Everything just works perfectly. From product uploads to customer access—super smooth and professional.'
        // ],
        // [
        //     'name' => 'Affan Asim',
        //     'img' => 'Affan.jpg',
        //     'text' => 'The user interface is clean and intuitive. I’ve received great feedback from my clients as well.'
        // ],
    ];
@endphp

                    @foreach ($testimonials as $i => $t)
                        <div class="testimonial-slide {{ $i === 0 ? 'active' : '' }}">
                            <div class="testimonial-content">
                                <div class="profile-section">
                                    <div class="profile-image">
                                        <img src="{{ asset('img/' . $t['img']) }}" alt="{{ $t['name'] }}">
                                    </div>
                                    <h3 class="profile-name">{{ $t['name'] }}</h3>
                                </div>
                                <div class="testimonial-text">
                                    <p>{{ $t['text'] }}</p>
                                </div>
                                
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="slider-indicators">
                @foreach ($testimonials as $index => $_)
                    <button class="indicator {{ $index === 0 ? 'active' : '' }}" data-slide="{{ $index }}"></button>
                @endforeach
            </div>
        </div>
    </div>
</section>

    <!-- Team Section -->
    {{-- <section class="team-section">
        <div class="container">
            <div class="features-header text-center">
        <span class="section-label">The Minds Behind Downlix</span>
        <h2 class="team-title">The brilliant folks who brought me to life</h2>
        <div class="title-decoration">
            <div class="sound-wave">
                <span></span><span></span><span></span><span></span><span></span>
            </div>
        </div>
    </div>
        </div>
            <div class="team-grid">
                <div class="team-member">
                    <div class="member-photo">
                        <img src="{{ asset('img/ceo.jpg') }}" alt="" class="img-fluid rounded-circle mb-3">
                    </div>
                    <h5 class="member-name">Mehmood(CEO)</h5>
                    <p class="member-role">Vision Maker</p>
                    <div class="social-links">
                         <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
                
                <div class="team-member">
                     <div class="member-photo">
                        <img src="{{ asset('img/yasirali1.jpg') }}" alt="Yasir ali" class="img-fluid rounded-circle mb-3">
                    </div>
                    <h5 class="member-name">Yasir Ali</h5>
                    <p class="member-role">Code Wizard</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
                
                <div class="team-member">
                    <div class="member-photo">
                        <img src="{{ asset('img/tayyab.jpg') }}" alt="Tayyab Ahmed" class="img-fluid rounded-circle mb-3">
                    </div>
                    <h5 class="member-name">Muhammad Tayyab</h5>
                    <p class="member-role">Design Magician</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
                
                <div class="team-member">
                    <div class="member-photo">
                        <img src="{{ asset('img/ayesha.jpg') }}" alt="Affan Asim" class="img-fluid rounded-circle mb-3">
                    </div>
                    <h5 class="member-name">Ayesha</h5>
                    <p class="member-role">Growth Hacker</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}
   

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
        <img src="img/about us.png" alt="Home Page" class="fixed-image">
        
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



</body>
</html>
