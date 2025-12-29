<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DOWNLIX - HOME</title>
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
        <div class="hero-text text-center">
            <span class="hero-label">YOUR SPOT IS READY</span>
            <h1 class="hero-title">
                <span class="title-pink">DOWNLIX</span>
                <h3 class="title-white">DIGITAL DOWNLOADS</h3>
            </h1>
            <p class="hero-description">
                Looking for something exciting? I’ve lined up apps, books, games, and more ready to explore, safe to grab, and all in one place.
            </p>

            <!-- Example buttons -->
            <a href="{{ route('downloads') }}" class="btn btn-pink">Browse Downloads</a>
            <a href="{{ url('/about') }}" class="btn btn-cyan">Tell Me More</a>
        </div>
    </div>
</section>


<!-- About Section -->
<section id="about" class="about-section">
    <div class="container">
       <div class="section-header text-center">
    <span class="section-label">START EXPLORING</span>
    <h2 class="section-title">PICK YOUR DIGITAL WORLD</h2>
    <div class="title-decoration">
        <div class="decoration-line"></div>
        <div class="decoration-dots">
            <span></span><span></span><span></span>
        </div>
        <div class="decoration-line"></div>
    </div>
</div>

<p class="about-text text-center">
    Find everything you need in one place: apps, music, games, movies, and more. Instant access, safe downloads, and categories made simple just for you.
</p>


        <div class="features-grid">
    <a href="{{ route('downloads') }}" class="feature-item" data-aos="fade-up" data-aos-delay="100">
        <div class="feature-icon">
            <img src="{{ asset('/img/Untitled-1-01.png') }}" alt="">
        </div>
        <h3 class="feature-title">INSTANT ACCESS</h3>
    </a>
    <a href="{{ route('games') }}" class="feature-item" data-aos="fade-up" data-aos-delay="200">
        <div class="feature-icon">
            <img src="{{ asset('/img/Untitled-1-02.png') }}" alt="">
        </div>
        <h3 class="feature-title">GAMES</h3>
    </a>
    <a href="{{ route('musics') }}" class="feature-item" data-aos="fade-up" data-aos-delay="300">
        <div class="feature-icon">
            <img src="{{ asset('/img/Untitled-1-03.png') }}" alt="">
        </div>
        <h3 class="feature-title">MUSIC</h3>
    </a>
    <a href="{{ route('ebooks') }}" class="feature-item" data-aos="fade-up" data-aos-delay="400">
        <div class="feature-icon">
            <img src="{{ asset('/img/Untitled-1-04.png') }}" alt="">
        </div>
        <h3 class="feature-title">EBOOKS</h3>
    </a>
    <a href="{{ route('software') }}" class="feature-item" data-aos="fade-up" data-aos-delay="500">
        <div class="feature-icon">
            <img src="{{ asset('/img/Untitled-1-05.png') }}" alt="">
        </div>
        <h3 class="feature-title">SOFTWARES</h3>
    </a>
</div>


        
    <!-- Text above video -->
    <div class="video-section overlap-dj">
    <!-- Text overlay -->
    

    <!-- Video container -->
    <div class="video-container" style="margin-bottom: 12px">
        <div class="video-thumbnail"  style="border: 3px solid #00ffff; border-radius: 12px; box-shadow: 0 0 20px #00ffff;">
            <video src="{{ asset('img/onalo media video.mp4') }}" style=" border-radius: 8px;" controls></video>
        </div>
    </div>
</div>

</div>

    </div>
</section>



   <!-- DJ Sets Section -->
<section class="dj-sets-section">
    <div class="container">
        <div class="section-header text-center">
            
            <h2 class="section-title white">PLAY YOUR WAY</h2>
            <div class="title-decoration white">
                <div class="decoration-line"></div>
                <div class="decoration-dots">
                    <span></span><span></span><span></span>
                </div>
                <div class="decoration-line"></div>
            </div>
        </div>

        <div class="playlist-container">
            @php
                // Only get music files
                $musicDownloads = $musics; // assuming $musics is passed from controller
            @endphp

            @foreach ($musicDownloads as $music)
                <div class="track-item">
                    <div class="track-number">{{ $loop->iteration < 10 ? '0'.$loop->iteration : $loop->iteration }}</div>
                    <div class="track-details">
                        <h4 class="track-artist">{{ $music->title }}</h4>
                        
                    </div>
                    <div class="track-time">{{ $music->type ?? 'N/A' }}</div>
                    <button class="track-play-btn" onclick="window.location='{{ route('musics') }}'"><i class="fas fa-play"></i></button>

                </div>
            @endforeach
        </div>

        <!-- Button to music page -->
        <div style="text-align: center; margin-top: 30px;">
            <a href="{{ route('musics') }}" class="btn btn-cyan">Start Listening</a>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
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
        //     'name' => 'Downlix',
        //     'img' => 'Home Page.png',
        //     'text' => 'Coming Soon'
        // ],
        // [
        //     'name' => 'Muhammad Tayyab',
        //     'img' => 'tayyab.jpg',
        //     'text' => 'I’m impressed by how easy it is to manage my downloads. A great solution for creators and freelancers.'
        // ],
        // [
        //     'name' => 'Yasir Ali',
        //     'img' => 'yasir.jpg',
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
                                <button class="read-more-btn">Read more</button>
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

<!-- Gallery Section -->
<section id="gallery" class="gallery-section">
    <div class="container">
        <div class="section-header">
            <span class="section-label">EXPLORE CATEGORIES  </span>
            <h2 class="section-title white">PICK YOUR VIBE</h2>
            <div class="title-decoration white">
                <div class="decoration-line"></div>
                <div class="decoration-dots"><span></span><span></span><span></span></div>
                <div class="decoration-line"></div>
            </div>
        </div>

        <div class="gallery-filters">
            <button class="filter-btn active" data-filter="all">All</button>
            @foreach($categories as $cat)
                <button class="filter-btn" data-filter="{{ $cat->slug }}">{{ $cat->name }}</button>
            @endforeach
        </div>

        <div class="gallery-grid">
            @foreach($categories as $cat)
                <div class="gallery-item" data-category="{{ $cat->slug }}">
                    <a href="{{ url('/'.$cat->slug) }}">
    <img src="{{ asset($cat->image) }}" alt="{{ $cat->name }}">
    <div class="gallery-overlay">
        <p>{{ $cat->name }}</p>
    </div>
</a>

                </div>
            @endforeach
        </div>

        <div class="gallery-btn-container">
            <a href="{{ url('/downloads') }}" class="btn btn-pink">View All Downloads</a>
        </div>
    </div>
</section>

<!-- Booking Section -->
<section id="booking" class="booking-section">
    <div class="container">
        <div class="booking-container">
           <div class="section-header text-center">
    <span class="section-label">MISSING SOMETHING?</span>
    <h2 class="section-title white">Tell Us What You Need</h2>
    <div class="title-decoration white">
        <div class="decoration-line"></div>
        <div class="decoration-dots"><span></span><span></span><span></span></div>
        <div class="decoration-line"></div>
    </div>
</div>

<p class="booking-description text-center">
    Can’t spot your file? Submit a request for apps, games, videos, or tools and we’ll do our best to make it available for you.
</p>

           <form class="booking-form" method="POST" action="{{ route('contact.send') }}">
        @csrf
        <div class="form-group">
    <input type="text" name="name" placeholder="Your Name" required class="form-input"
           value="{{ Auth::check() ? Auth::user()->name : '' }}">
    <input type="email" name="email" placeholder="Your E-mail" required class="form-input"
           value="{{ Auth::check() ? Auth::user()->email : '' }}">
</div>
        <div class="form-group">
          <input type="tel" name="phone" placeholder="Your Phone (Optional)" class="form-input">
          <input type="text" name="subject" placeholder="Subject (e.g. Support, Feedback, Inquiry)" required class="form-input">
        </div>
        <div class="form-group">
          <textarea name="message" placeholder="Your Message" required class="form-input" style="height: 120px; resize: vertical;"></textarea>
        </div>
        <button type="submit" class="btn btn-pink booking-btn">Send Message</button>
      </form>
        </div>
    </div>
</section>

@include('include.footer')
</body>
</html>