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
   

    .heading{
      text-align: center;
      margin-bottom: 30px;
      color: cyan;
      
    }

    /* Grid container */
    .sample-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr); 
      gap: 15px;
      max-width: 1200px;
      margin: 0 auto;
    }

    /* Stylish Sample Images */
    .sample-grid img {
      width: 100%;
      height: 250px;
      object-fit: cover;
      border-radius: 12px; /* more rounded */
      cursor: pointer;
      margin-bottom: 40px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      border: 2px solid transparent;
      box-shadow: 0 4px 8px rgba(0,0,0,0.3);
    }

    .sample-grid img:hover {
      transform: scale(1.07);
      border-color: #00ffff;
      box-shadow: 0 0 15px #00ffff, 0 0 25px #ff00ff;
    }

    /* Responsive */
    @media screen and (max-width: 900px) {
      .sample-grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media screen and (max-width: 600px) {
      .sample-grid {
        grid-template-columns: 1fr;
      }
    }

    /* Image popup */
    .img-popup {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.8);
      justify-content: center;
      align-items: center;
      z-index: 9999;
    }

    .img-popup img {
      max-width: 90%;
      max-height: 90%;
      border-radius: 12px;
    }
  </style>
</head>
<body>

@include('include.header')

<section id="home" class="hero">
  <div class="hero-bg">
    <div class="hero-overlay"></div>
    <div class="hero-particles"></div>
  </div>
  <div class="hero-content">
    <div class="hero-text">
      <h1 class="hero-title">
        <span class="title-pink">Preview</span>
        <h3>DOWNLIX &gt; DOWNLOADS</h3>
      </h1>
    </div>
  </div>
</section>

<h1 class="heading">Preview: {{ $product->title }}</h1>

<div class="sample-grid">
  @forelse($samples as $img)
      <img src="{{ asset($img) }}" alt="Sample Image" onclick="showPopup(this.src)">
  @empty
      <p>No preview images available.</p>
  @endforelse
</div>

<!-- Image Popup -->
<div class="img-popup" id="imgPopup" onclick="closePopup()">
  <img id="popupImg" src="" alt="Preview">
</div>

@include('include.footer')

<script>
  function showPopup(src) {
    document.getElementById('popupImg').src = src;
    document.getElementById('imgPopup').style.display = 'flex';
  }

  function closePopup() {
    document.getElementById('imgPopup').style.display = 'none';
  }
</script>

</body>
</html>
