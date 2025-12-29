<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DOWNLIX - {{ $publisher->name }}'s Uploads</title>

    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('css/categories.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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
                <span class="title-pink">{{ $publisher->name }}</span>
                <h3>DOWNLIX &gt; {{ $publisher->name }}'s Uploads</h3>
            </h1>
        </div>
    </div>
</section>
<!-- Seller Details Section -->
<section class="seller-details-section" style="padding:60px 0; background:#1a1a2e; color:#fff;">
    <div class="container">
        <h2 style="color:#f02076; font-size:36px; text-align:center; margin-bottom:20px;">
            Seller Details
        </h2>
        
        <div style="display:flex; flex-wrap:wrap; align-items:center; gap:30px; justify-content:center; margin-bottom:40px;">
            
            <!-- Profile Image / Fallback -->
            @if($publisher->profile_pic && file_exists(public_path('storage/'.$publisher->profile_pic)))
                <img src="{{ asset('storage/'.$publisher->profile_pic) }}" alt="{{ $publisher->name }}"
                     style="width:150px; height:150px; border-radius:50%; object-fit:cover; border:3px solid #f02076;">
            @else
                <div style="width:150px; height:150px; border-radius:50%; background:#f02076; 
                            display:flex; align-items:center; justify-content:center; 
                            font-size:60px; font-weight:bold; border:3px solid #fff;">
                    {{ strtoupper(substr($publisher->name,0,1)) }}
                </div>
            @endif
            
            <!-- Seller Info -->
            <div style="min-width:250px;">
                <h3 style="font-size:28px; margin-bottom:10px;">{{ $publisher->name }}</h3>
                
                @if($publisher->contact)
                    <p>Contact: {{ $publisher->contact }}</p>
                @endif
                
                @if($publisher->location)
                    <p>Location: {{ $publisher->location }}</p>
                @endif
                
                <p style="color:#aaa;">Joined: {{ $publisher->created_at->format('d M Y') }}</p>
            </div>
            
        </div>
    </div>
</section>

<section class="main-section">
    <div class="container">

        <!-- Search -->
        <div class="search-section">
            <div class="search-container">
                <input type="text" class="search-input" placeholder="Search uploads..." id="searchInput">
                <button class="search-btn" onclick="searchProducts()"><i class="fa fa-search"></i></button>
            </div>
        </div>

        <!-- Filters -->
        <div class="filter-section">

            <!-- CATEGORY BUTTONS -->
            <div class="category-buttons">
                <button class="cat-btn active" data-id="all">All Categories</button>
                @foreach($categories as $cat)
                    <button class="cat-btn" data-id="{{ $cat->id }}">{{ $cat->name }}</button>
                @endforeach
            </div>

            <!-- SUBCATEGORY BUTTONS -->
            <div class="subcategory-buttons" style="display:none;">
                <button class="sub-btn active" data-id="all">All Subcategories</button>
            </div>

        </div>

        <!-- UPLOADS GRID -->
        <div class="all-products-wrapper">
            @foreach($categories as $category)
                @php
                    $uploads = $category->uploads->where('publisher_id', $publisher->id);
                @endphp

                @if($uploads->count() > 0)
                <div class="category-section" id="category-{{ $category->id }}">
                    <div class="category-header">
                        <h2 class="category-title">{{ $category->name }}</h2>
                    </div>

                    <div class="products-grid">
                        @foreach($uploads as $upload)
                            <div class="product-card"
                                data-category="{{ $category->id }}"
                                data-subcategory="{{ $upload->subcategory_id ?? 'none' }}"
                                data-title="{{ strtolower($upload->title) }}"
                                data-type="{{ strtolower($upload->type) }}">

                                <div class="product-image">
                                    <img src="{{ asset($upload->thumbnail ?? $upload->file_path) }}" alt="{{ $upload->title }}">
                                    <div class="product-category">
                                        {{ $category->name }}
                                        @if($upload->subcategory)
                                            &gt; {{ $upload->subcategory->name }}
                                        @endif
                                    </div>

                                    <div class="product-overlay">
                                        <form action="{{ route('cart.add', $upload->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="download-btn">🛒 Add to Cart</button>
                                        </form>
                                    </div>
                                </div>

                                <a href="{{ route('product.show', $upload->id) }}" style="text-decoration:none;color:cyan;">
                                    <div class="product-info">
                                        <div style="display:flex; justify-content: space-between;">
                                            <h3 class="product-title">{{ $upload->title }}</h3>
                                            <span class="product-price" style="color:#f53d55;">
                                                ${{ number_format($upload->price, 2) }}
                                            </span>
                                        </div>

                                        <p class="product-description">
                                            {{ $upload->type ?? 'No description' }}
                                        </p>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif
            @endforeach
        </div>

    </div>
</section>

<script src="{{ asset('js/category.js') }}"></script>
@include('include.footer')
</body>
</html>
