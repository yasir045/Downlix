<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DOWNLIX - software</title>
     {{-- Logo favicon --}}
    <link rel="icon" href="{{ asset('img/favicon.png') }}" type="image/png">

    {{-- Local CSS --}}
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('css/categories.css') }}">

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
            <h1 class="hero-title">
                <span class="title-pink">software</span>
                <h3 class="">DOWNLIX &gt; software</h3>
            </h1>
        </div>
    </div>
</section>

<section class="software-section">
    <div class="container">
        <h1 class="section-title neon-glow">CODE MEETS CREATIVITY </h1>
        <p class="section-subtitle">Indie software designed to make life easier.</p>

      <div class="software-grid" id="softwareGrid">
    @forelse($software as $soft)
        <div class="software-card">
            <div class="software-image">
                <img src="{{ asset($soft->thumbnail ?? $soft->file_path) }}" alt="{{ $soft->title }}">
                <div class="software-overlay">
                    <form action="{{ route('cart.add', $soft->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="download-btn">🛒 Add to Cart</button>
                    </form>
                </div>
            </div>
            <a href="{{ route('product.show', $soft->id) }}" style="text-decoration: none; color: cyan;">
                <div class="product-info">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <h3 class="product-title">{{ $soft->title }}</h3>
                        <span class="product-price" style="color: rgb(245, 61, 85);">${{ number_format($soft->price, 2) }}</span>
                    </div>
                    <p class="product-description">{{ $soft->type ?? 'No description' }}</p>
                </div>
            </a>
        </div>
    @empty
        <p>No software available.</p>
    @endforelse
</div>


        </div>
    </div>
</section>

@include('include.footer')
</body>
</html>
