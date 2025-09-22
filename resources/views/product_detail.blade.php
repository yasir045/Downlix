<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $product->title }} - DOWNLIX</title>
  <link rel="icon" href="{{ asset('img/favicon.png') }}" type="image/png">
  {{-- Local CSS --}}
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <link rel="stylesheet" href="{{ asset('css/blog.css') }}">

  {{-- Font Awesome --}}
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

  {{-- Google Fonts --}}
  <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@300;400;500;600;700&family=Open+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>

  .content-layout {
  display: flex;
  gap: 30px;
  align-items: flex-start;
}

/* Main content width kam karo */
.main-content {
  flex: 0 0 70%;   /* 70% width le lega */
  max-width: 70%;
}

/* Sidebar */
.sidebar {
  flex: 0 0 30%;   /* 30% width le lega */
  max-width: 30%;
}
.main-thumbnail {
  width: 100%;
  border-radius: 8px;
  margin-top: 20px; /* ✅ thoda neeche ho jayegi */
}

    .sample-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr); /* 3 per row */
  gap: 15px; /* spacing between images */
}

.sample-grid img {
  width: 80%;
  height: 200px;
  object-fit: cover;
  border-radius: 8px;
  cursor: pointer;
  transition: transform 0.2s ease;
}

.sample-grid img:hover {
  transform: scale(1.05);
}

</style>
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
        <span class="title-pink">PRODUCT DETAIL</span>
        <h3>DOWNLIX &gt; DOWNLOADS</h3>
      </h1>
    </div>
  </div>
</section>

<div class="detail-page">

  <!-- Product Hero -->
  <section class="detail-hero">
    <div class="container">
      <div class="hero-meta">
        <span class="category-badge">{{ strtoupper($product->category->name ?? 'DIGITAL') }}</span>
        <div class="meta-info">
          <span><i class="fas fa-dollar-sign"></i> {{ number_format($product->price, 2) }}</span>
          <span><i class="fas fa-user"></i>{{ $product->publisher && $product->publisher->user ? $product->publisher->user->name : 'Unknown Publisher' }}</span>
          <span><i class="fas fa-download"></i> {{ $product->downloads_count ?? 0 }}</span>
          <span><i class="fas fa-star"></i> 0 Rating</span>
        </div>
      </div>
      <h1 class="detail-title">{{ $product->title }}</h1>
      <p class="detail-subtitle">{{ $product->short_description ?? 'Premium digital download' }}</p>
      <div class="hero-actions">
        <form action="{{ route('cart.add', $product->id) }}" method="POST">
          @csrf
          <button class="btn-primary"><i class="fas fa-shopping-cart"></i> Add to Cart - ${{ number_format($product->price, 2) }}</button>
        </form>
        <a href="{{ route('product.preview', $product->id) }}" class="btn-secondary">
  <i class="fas fa-eye"></i> Preview
</a>

        <button class="btn-icon"><i class="fas fa-heart"></i></button>
        <button class="btn-icon"><i class="fas fa-share"></i></button>
      </div>
    </div>
  </section>

  <!-- Content Layout -->
  <section class="detail-content">
    <div class="container">
      <div class="content-layout">

        <!-- Main Content -->
        <div class="main-content">

          <!-- Thumbnail -->
          <div class="content-section">
            <img src="{{ asset($product->thumbnail ?? $product->file_path) }}" alt="{{ $product->title }}" class="main-thumbnail">
          </div>

          <!-- Sample Images Gallery -->
          @if($product->sample_images)
          <div class="content-section">
            <h2>Preview Samples</h2>
            <div class="sample-grid">
  @foreach(json_decode($product->sample_images) as $img)
    <img src="{{ asset($img) }}" alt="Sample" onclick="openLightbox(this.src)">
  @endforeach
</div>

          </div>
          @endif

          <!-- Description -->
          <div class="content-section">
            <h2>About This Product</h2>
            <p>{{ $product->description ?? 'No description available.' }}</p>
          </div>
        </div>

        <!-- Sidebar -->
        <div class="sidebar">
          <div class="sidebar-card">
    <h3>Publisher</h3>
    <p>{{ $product->publisher && $product->publisher->user ? $product->publisher->user->name : 'Unknown Publisher' }}</p>
</div>


          <div class="sidebar-card">
            <h3>Need Help?</h3>
            <p>Our support team is available 24/7 for your queries.</p>
           <a href="{{ url('/contact') }}" class="btn-support">
  <i class="fas fa-headset"></i> Contact Support
</a>

          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- More Products -->
  <!-- Related Products Section -->
<section class="more-content-section">
    <div class="container">
        <h2 class="section-title">Related Products</h2>
        <div class="more-content-grid">
            @forelse($relatedProducts as $related)
                <div class="more-content-item">
                    <a href="{{ route('product.show', $related->id) }}">
                        <img src="{{ asset($related->thumbnail ?? $related->file_path) }}" alt="{{ $related->title }}">
                             alt="{{ $related->title }}" loading="lazy">
                        <div class="more-content-overlay">
                            <span class="more-category">
                                {{ strtoupper($related->category->name ?? 'PRODUCT') }}
                            </span>
                            <h4>{{ $related->title }}</h4>
                            <span class="more-price">
                                ${{ number_format($related->price, 2) }}
                            </span>
                        </div>
                    </a>
                </div>
            @empty
                <p>No related products found.</p>
            @endforelse
        </div>
    </div>
</section>

</div>



@include('include.footer')

</body>
</html>
