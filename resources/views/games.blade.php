<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DOWNLIX - GAMES</title>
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
                <span class="title-pink">GAMES</span>
                <h3 class="">DOWNLIX &gt; GAMES</h3>
            </h1>
        </div>
    </div>
</section>

<section class="games-section">
    <div class="container">
        <h1 class="section-title neon-glow">FUEL YOUR PLAY</h1>
        <p class="section-subtitle">Games that light up your world, fast, fun, and ready to go.</p>

      <div class="games-grid" id="gamesGrid">
    @forelse($games as $game)
        <div class="game-card">
            <div class="game-image">
                <img src="{{ asset($game->thumbnail ?? $game->file_path) }}" alt="{{ $game->title }}">
                <div class="game-overlay">
                    <form action="{{ route('cart.add', $game->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="download-btn">🛒 Add to Cart</button>
                    </form>
                </div>
            </div>
            <a href="{{ route('product.show', $game->id) }}" style="text-decoration: none; color: cyan;">
                <div class="product-info">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <h3 class="product-title">{{ $game->title }}</h3>
                        <span class="product-price" style="color: rgb(245, 61, 85);">${{ number_format($game->price, 2) }}</span>
                    </div>
                    <p class="product-description">{{ $game->type ?? 'No description' }}</p>
                </div>
            </a>
        </div>
    @empty
        <p>No games available.</p>
    @endforelse
</div>

        </div>
    </div>
</section>

@include('include.footer')
</body>
</html>
