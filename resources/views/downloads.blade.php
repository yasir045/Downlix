<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DOWNLIX - DOWNLOADS</title>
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
                <span class="title-pink">DOWNLOADS</span>
                <h3>DOWNLIX &gt; DOWNLOADS</h3>
            </h1>
        </div>
    </div>
</section>

<section class="main-section">
    <div class="container">
        <!-- Hero Section -->
        <div class="hero-section">
            <h1 class="main-title">YOUR DIGITAL PLAYGROUND</h1>
            <p class="main-subtitle">Your one-stop spot for downloads, always ready when you are.</p>
            
            <!-- Search Section -->
            <div class="search-section">
                <div class="search-container">
                    <input type="text" class="search-input" placeholder="Search games, ebooks, software, tools..." id="searchInput">
                    <button class="search-btn" onclick="searchProducts()"><i class="fa fa-search"></i></button>
                </div>
            </div>

            <!-- Category Navigation -->
            <div class="category-nav">
                <button class="category-btn active" data-category="all">All Products</button>
                @foreach($categories as $cat)
                    <button class="category-btn" data-category="{{ strtolower($cat->slug) }}">{{ $cat->name }}</button>
                @endforeach
            </div>
        </div>

        <!-- Dynamic Categories -->
        @foreach($categories as $category)
            <div class="category-section" id="{{ strtolower($category->slug) }}-section">
                <div class="category-header">
                    <h2 class="category-title {{ strtolower($category->slug) }}">{{ $category->name }}</h2>
                    <button class="view-all-btn">View All {{ $category->name }}</button>
                </div>
                <div class="products-grid">
                    @forelse($category->uploads as $upload)
                        <div class="product-card {{ strtolower($category->slug) }}">
                            <div class="product-image">
                                {{-- ✅ Thumbnail first, else file --}}
                                <img src="{{ asset($upload->thumbnail ?? $upload->file_path) }}" alt="{{ $upload->title }}">
                                <div class="product-category {{ strtolower($category->slug) }}">
    {{ $category->name }}
</div>

                                <div class="product-overlay">
                                    {{-- ✅ Add to Cart Form --}}
                                    <form action="{{ route('cart.add', $upload->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="download-btn">
                                            🛒 Add to Cart
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <a href="{{ route('product.show', $upload->id) }}" style="text-decoration: none; color: cyan;">
                            <div class="product-info">
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                   <h3 class="product-title" >
    {{ $upload->title }}
</h3>

                                    <span class="product-price" style="color: rgb(245, 61, 85);">${{ number_format($upload->price, 2) }}</span>
                                </div>
                                <p class="product-description" >{{ $upload->type ?? 'No description' }}</p>
                            </div>
                        </div></a>
                    @empty
                        <p>No uploads available in {{ $category->name }}.</p>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>
</section>

<script>
    // 🔎 Search Products
    function searchProducts() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const allCards = document.querySelectorAll('.product-card');
        
        allCards.forEach(card => {
            const title = card.querySelector('.product-title').textContent.toLowerCase();
            const description = card.querySelector('.product-description').textContent.toLowerCase();
            
            if (title.includes(searchTerm) || description.includes(searchTerm)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    }

    // 🔄 Category Filtering
    document.querySelectorAll('.category-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.category-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            
            const category = btn.getAttribute('data-category');
            const sections = document.querySelectorAll('.category-section');
            
            if (category === 'all') {
                sections.forEach(section => section.style.display = 'block');
            } else {
                sections.forEach(section => {
                    if (section.id === `${category}-section`) {
                        section.style.display = 'block';
                    } else {
                        section.style.display = 'none';
                    }
                });
            }
        });
    });

    // 🔍 Search on Enter key
    document.getElementById('searchInput').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            searchProducts();
        }
    });
</script>
<script>
    const searchInput = document.getElementById('searchInput');
    const allCards = document.querySelectorAll('.product-card');

    searchInput.addEventListener('input', () => {
        const searchTerm = searchInput.value.toLowerCase().trim();

        allCards.forEach(card => {
            const title = card.querySelector('.product-title').textContent.toLowerCase();
            const description = card.querySelector('.product-description').textContent.toLowerCase();
            
            if (searchTerm === '' || title.includes(searchTerm) || description.includes(searchTerm)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });
</script>


@include('include.footer')

</body>
</html>
