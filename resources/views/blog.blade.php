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
                 <h3 class="">DOWNLIX &gt; BLOGS</h3>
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
                <div class="media-overlay">
                  
                   
                    
                </div>
            </div>
            <div class="featured-content">
                
                <div class="section-header">
        
        <h2 class="section-title white">Top digital Downloads</h2>
        <div class="title-decoration white">
          <div class="decoration-line"></div>
          <div class="decoration-dots">
            <span></span>
            <span></span>
            <span></span>
          </div>
          <div class="decoration-line"></div>
        </div>
      </div>
                <p class="featured-description">Download an exclusive bundle of premium games with enhanced graphics, exciting missions, and non-stop action. Compatible with Windows and macOS, this bundle offers value-packed entertainment for all ages.</p>
                <div class="post-stats">
                    <span><i class="fas fa-eye"></i> 12,785</span>
                    <span><i class="fas fa-comment"></i> 89</span>
                    <span><i class="fas fa-heart"></i> 1,234</span>
                    <span><i class="fas fa-download"></i> 3,402</span>
                </div>
                <div class="featured-actions">
                    <button class="btn-primary" onclick="window.location.href='#'">
                        <i class="fas fa-eye"></i>
                        View Details
                    </button>
                    <button class="btn-secondary">
                        <i class="fas fa-download"></i>
                        Download - $39.99
                    </button>
                    <button class="btn-icon" title="Add to Favorites">
                        <i class="fas fa-heart"></i>
                    </button>
                    <button class="btn-icon" title="Share">
                        <i class="fas fa-share"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quick Info Cards -->
<section class="info-cards-section">
    <div class="container">
        <div class="info-cards-grid">
            <div class="info-card">
                <div class="info-icon">
                    <i class="fas fa-gamepad"></i>
                </div>
                <div class="info-content">
                    <h3>Games</h3>
                    <p>Get trending action, adventure, and strategy games with one click.</p>
                </div>
            </div>
            <div class="info-card">
                <div class="info-icon">
                    <i class="fas fa-book"></i>
                </div>
                <div class="info-content">
                    <h3>eBooks</h3>
                    <p>Access best-selling eBooks and educational material instantly.</p>
                </div>
            </div>
            <div class="info-card">
                <div class="info-icon">
                    <i class="fas fa-cogs"></i>
                </div>
                <div class="info-content">
                    <h3>Software</h3>
                    <p>Explore essential tools for design, coding, productivity & more.</p>
                </div>
            </div>
            <div class="info-card">
                <div class="info-icon">
                    <i class="fas fa-music"></i>
                </div>
                <div class="info-content">
                    <h3>Music</h3>
                    <p>Download your favorite tracks, albums, and DJ remixes in HQ.</p>
                </div>
            </div>
            
        </div>
    </div>
</section>

<!-- Search and Filter Section -->
<section class="search-filter-section">
    <div class="container">
        <div class="search-wrapper">
            <div class="search-bar">
                <i class="fas fa-search search-icon"></i>
                <input type="text" id="searchInput" placeholder="Search games, software, music...">
                <button class="search-btn">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>
        <div class="filter-section">
            <div class="filter-tabs">
                <button class="filter-btn active" data-filter="all">
                    <i class="fas fa-th"></i>
                    All
                </button>
                <button class="filter-btn" data-filter="games">
                    <i class="fas fa-gamepad"></i>
                    Games
                </button>
                <button class="filter-btn" data-filter="ebooks">
                    <i class="fas fa-book"></i>
                    eBooks
                </button>
                <button class="filter-btn" data-filter="software">
                    <i class="fas fa-cogs"></i>
                    Software
                </button>
                <button class="filter-btn" data-filter="music">
                    <i class="fas fa-music"></i>
                    Music
                </button>
                <button class="filter-btn" data-filter="tools">
                    <i class="fas fa-toolbox"></i>
                    Other Tools
                </button>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Latest Digital Downloads</h2>
            <div class="view-controls">
                <button class="view-btn active" data-view="grid" title="Grid View">
                    <i class="fas fa-th"></i>
                </button>
                <button class="view-btn" data-view="list" title="List View">
                    <i class="fas fa-list"></i>
                </button>
            </div>
        </div>

        <div class="blog-grid" id="blogGrid">
            {{-- Items will be dynamically loaded via JS --}}
        </div>

        <div class="load-more-section">
            <button class="btn-load-more" id="loadMoreBtn">
                <i class="fas fa-plus"></i>
                Load More Downloads
            </button>
            <p class="load-info">Showing <span id="currentCount">6</span> of <span id="totalCount">24</span> downloads</p>
        </div>
    </div>
</section>



<section class="stats-section">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-gamepad"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number" data-count="1250">0</div>
                    <div class="stat-label">Games Uploaded</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-book"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number" data-count="500">0</div>
                    <div class="stat-label">eBooks Available</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-download"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number" data-count="2500000">0</div>
                    <div class="stat-label">Total Downloads</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-star"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">4.9</div>
                    <div class="stat-label">Average Rating</div>
                </div>
            </div>
        </div>
    </div>
</section>



<section class="categories-section">
    <div class="container">
        <h2 class="section-title">Browse by Category</h2>
        <div class="categories-grid">
            @php
                $categories = [
                    ['key' => 'games', 'title' => 'Games', 'desc' => 'Action, adventure, and more', 'count' => '350+', 'img' => '/img/game5.jpg'],
                    ['key' => 'ebooks', 'title' => 'eBooks', 'desc' => 'Study, fiction & learning', 'count' => '220+', 'img' => '/img/eBook5.jpg'],
                    ['key' => 'software', 'title' => 'Software', 'desc' => 'Tools for every task', 'count' => '180+', 'img' => '/img/software5.jpg'],
                    ['key' => 'music', 'title' => 'Music', 'desc' => 'MP3s, albums & beats', 'count' => '300+', 'img' => '/img/music5.jpg'],
                ];
            @endphp

            @foreach($categories as $cat)
            <div class="category-card" data-category="{{ $cat['key'] }}">
                <div class="category-image">
                    <img src="{{ asset('' . $cat['img']) }}" alt="{{ $cat['title'] }}" loading="lazy">
                    <div class="category-overlay">
                        <div class="category-info">
                            <h3>{{ $cat['title'] }}</h3>
                            <p>{{ $cat['desc'] }}</p>
                            <span class="category-count">{{ $cat['count'] }} Downloads</span>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>




<section class="popular-section">
    <div class="container">
        <h2 class="section-title">Most Popular Downloads</h2>
        <div class="popular-grid">
            @php
                $popular = [
                    ['rank' => 1, 'title' => 'Pro Game Bundle', 'desc' => 'Top action & racing games', 'price' => '$39.99', 'rating' => '4.9', 'trend' => 'up', 'img' => 'Games'],
                    ['rank' => 2, 'title' => 'Design Toolkit', 'desc' => 'Photoshop, Illustrator, etc.', 'price' => '$59.99', 'rating' => '4.8', 'trend' => 'up', 'img' => 'Design'],
                    ['rank' => 3, 'title' => 'Learn Laravel eBook', 'desc' => 'Master Laravel step-by-step', 'price' => '$14.99', 'rating' => '4.7', 'trend' => 'down', 'img' => 'Laravel']
                ];
            @endphp

            @foreach($popular as $item)
            <div class="popular-item">
                <div class="popular-rank">{{ $item['rank'] }}</div>
                <img src="{{ asset("/img/software5.jpg") }}?height=80&width=120&text={{ urlencode($item['img']) }}" alt="{{ $item['title'] }}">
                <div class="popular-info">
                    <h4>{{ $item['title'] }}</h4>
                    <p>{{ $item['desc'] }}</p>
                    <div class="popular-meta">
                        <span class="popular-price">{{ $item['price'] }}</span>
                        <span class="popular-rating">
                            <i class="fas fa-star"></i> {{ $item['rating'] }}
                        </span>
                    </div>
                </div>
                <div class="popular-trend {{ $item['trend'] }}">
                    <i class="fas fa-arrow-{{ $item['trend'] }}"></i>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

@include('include.footer')
<script src="{{ asset('js/blog.js') }}"></script>
</body>
</html>
