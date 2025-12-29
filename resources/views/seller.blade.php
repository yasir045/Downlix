<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DOWNLIX - SELLERS</title>
     {{-- Logo favicon --}}
    <link rel="icon" href="{{ asset('img/favicon.png') }}" type="image/png">

    {{-- Local CSS --}}
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('css/categories.css') }}">

    {{-- Font Awesome --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@300;400;500;600;700&family=Open+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        /* Publishers Section */
.publishers-section {
  padding: 60px 0;
  background: #1a1a2e;
}

.publishers-section .section-title {
  color: #f02076;
  font-size: 36px;
}

.publishers-section .title-decoration {
  margin: 15px auto 40px;
  text-align: center;
}

.publishers-section .title-decoration .decoration-line {
  width: 50px;
  height: 2px;
  background: #f02076;
  display: inline-block;
}

.publishers-section .title-decoration .decoration-dots {
  display: inline-block;
  margin: 0 10px;
}

.publishers-section .title-decoration .decoration-dots span {
  width: 6px;
  height: 6px;
  background: #f02076;
  border-radius: 50%;
  display: inline-block;
  margin: 0 2px;
}

.publishers-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 30px;
  margin-top: 20px;
}

.publisher-card {
  background: #111133;
  border: 1px solid #00bcd4;
  border-radius: 15px;
  padding: 20px;
  text-align: center;
  color: #fff;
  box-shadow: 0 0 15px rgba(240,32,118,0.4);
  transition: transform 0.3s, box-shadow 0.3s;
}

.publisher-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 0 25px rgba(240,32,118,0.8);
}

.publisher-img {
  width: 100px;
  height: 100px;
  border-radius: 50%;
  object-fit: cover;
  margin-bottom: 15px;
  border: 2px solid #f02076;
}

.publisher-fallback {
  width: 100px;
  height: 100px;
  border-radius: 50%;
  background: #f02076;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 40px;
  font-weight: bold;
  margin: 0 auto 15px;
  border: 2px solid #fff;
  box-shadow: 0 0 10px rgba(240,32,118,0.6);
}

.publisher-name {
  margin-bottom: 5px;
  color: #fff;
  font-size: 20px;
}

.publisher-email {
  margin-bottom: 10px;
  font-size: 14px;
  color: #ccc;
}

.publisher-joined {
  color: #aaa;
}

.publisher-btn .btn {
  background: #f02076;
  border: none;
  padding: 8px 15px;
  font-size: 14px;
  border-radius: 5px;
  text-transform: uppercase;
  margin-top: 15px;
}

.no-publishers {
  text-align: center;
  color: #fff;
  font-size: 16px;
}

    </style>
</head>
<body>
@include('include.header')
<!-- Hero Section -->
<section id="home" class="hero">
    <div class="hero-bg">
        <div class="hero-overlay"></div>
    </div>
    
    <div class="hero-content">
        <div class="hero-text">
            <h1 class="hero-title">
                <span class="title-pink">SELLERS</span>
                <h3>DOWNLIX &gt; SELLERS</h3>
            </h1>
        </div>
    </div>
</section>

<!-- Publishers Section -->
<section id="publishers" class="publishers-section">
  <div class="container">
    <div class="section-header text-center">
      <h2 class="section-title">Our Sellers</h2>
      <div class="title-decoration">
        <div class="decoration-line"></div>
        <div class="decoration-dots">
          <span></span><span></span><span></span>
        </div>
        <div class="decoration-line"></div>
      </div>
    </div>

    @if($publishers->count() > 0)
    <div class="publishers-grid">
      @foreach($publishers as $publisher)
      <div class="publisher-card">
        
        <!-- Profile Image / Fallback Letter -->
        @if($publisher->profile_pic && file_exists(public_path('storage/'.$publisher->profile_pic)))
        <img src="{{ asset('storage/'.$publisher->profile_pic) }}" alt="{{ $publisher->name }}" class="publisher-img">
        @else
        <div class="publisher-fallback">
          {{ strtoupper(substr($publisher->name,0,1)) }}
        </div>
        @endif

        <h3 class="publisher-name">{{ $publisher->name }}</h3>
        
        <small class="publisher-joined">Joined: {{ $publisher->created_at->format('d M Y') }}</small>

        <div class="publisher-btn">
          <a href="{{ route('seller.profile', $publisher->id) }}" class="btn btn-pink booking-btn">View Profile</a>
        </div>

      </div>
      @endforeach
    </div>
    @else
      <p class="no-publishers">No sellers found.</p>
    @endif
  </div>
</section>


@include('include.footer')