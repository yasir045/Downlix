<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Downlix-tools</title>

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
                    <span class="title-pink">TOOLS</span>
                    <h3 class="">DOWNLIX &gt; OTHER UTILITY TOOLS</h3>
                </h1>
            </div>
        </div>
    </section>

    <section class="tools-section">
        <div class="container">
            <h1 class="section-title neon-glow">YOUR TOOLKIT</h1>
            <p class="section-subtitle">From system utilities to productivity boosters , we’ve got the tools you need.</p>
            
            <div class="tools-grid">
                @forelse($tools as $tool)
                    <div class="tool-card">
                        <div class="tool-image">
                            <img src="{{ asset($tool->thumbnail ?? $tool->file_path) }}" alt="{{ $tool->title }}">
                            <div class="tool-overlay">
                                <form action="{{ route('cart.add', $tool->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="download-btn">🔧 Add to Cart</button>
                                </form>
                            </div>
                        </div>
                        <a href="{{ route('product.show', $tool->id) }}" style="text-decoration: none; color: cyan;">
                            <div class="tool-info">
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <h3 class="tool-title">{{ $tool->title }}</h3>
                                    <span class="tool-price" style="color: rgb(245, 61, 85);">
                                        ${{ number_format($tool->price, 2) }}
                                    </span>
                                </div>
                                <p class="tool-description">{{ $tool->type ?? 'No description' }}</p>
                            </div>
                        </a>
                    </div>
                @empty
                    <p>No tools available.</p>
                @endforelse
            </div>
        </div>
    </section>

    @include('include.footer')

</body>
</html>
