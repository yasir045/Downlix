<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DOWNLIX - ebooks</title>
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
                <span class="title-pink">ebooks</span>
                <h3 class="">DOWNLIX &gt; ebooks</h3>
            </h1>
        </div>
    </div>
</section>

<section class="ebooks-section">
    <div class="container">
        <h1 class="section-title neon-glow">YOUR e LIBRARY</h1>
        <p class="section-subtitle">Fresh reads, quick downloads, endless inspiration.</p>

      <div class="ebooks-grid" id="ebooksGrid">
    @forelse($ebooks as $ebooks)
        <div class="ebooks-card">
            <div class="ebooks-image">
                <img src="{{ asset($ebooks->thumbnail ?? $ebooks->file_path) }}" alt="{{ $ebooks->title }}">
                <div class="ebooks-overlay">
                    <form action="{{ route('cart.add', $ebooks->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="download-btn">🛒 Add to Cart</button>
                    </form>
                </div>
            </div>
            <a href="{{ route('product.show', $ebooks->id) }}" style="text-decoration: none; color: cyan;">
    <div class="product-info">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h3 class="product-title">{{ $ebooks->title }}</h3>
            <span class="product-price" style="color: rgb(245, 61, 85);">${{ number_format($ebooks->price, 2) }}</span>
        </div>
        <p class="product-description">{{ $ebooks->type ?? 'No description' }}</p>
    </div>
</a>
        </div>
    @empty
        <p>No ebooks available.</p>
    @endforelse
</div>

        </div>
    </div>
</section>

@include('include.footer')
</body>
</html>
