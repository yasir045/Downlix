<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Softex - Digital Downloads</title>
     {{-- Logo favicon --}}
    <link rel="icon" href="{{ asset('img/favicon.png') }}" type="image/png">


    {{-- Local CSS --}}
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">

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
        @if(session('success'))
    <div class="alert alert-success mt-3">
        {{ session('success') }}
    </div>
@endif

            <h1 class="hero-title">
                <span class="title-pink">CONTACT US</span>
                 <h3 class="">DOWNLIX &gt; CONTACT</h3>
            </h1>
            
            
        </div>
    </div>
</section>


<!-- Contact Section -->
<section id="contact" class="booking-section">
  <div class="container">
    <div class="booking-container">
      <div class="section-header">
        
        <h2 class="section-title white">TALK TO ME </h2>
        <div class="title-decoration white">
          <div class="decoration-line"></div>
          <div class="decoration-dots">
            <span></span><span></span><span></span>
          </div>
          <div class="decoration-line"></div>
        </div>
      </div>

      <p class="booking-description">
       Got a question, idea, or problem? My Team is here to help with anything about your downloads,  just reach out and say hi!
      </p>

      <form class="booking-form" method="POST" action="{{ route('contact.send') }}">
        @csrf
        <div class="form-group">
    <input type="text" name="name" placeholder="Your Name" required class="form-input"
           value="{{ Auth::check() ? Auth::user()->name : '' }}">
    <input type="email" name="email" placeholder="Your E-mail" required class="form-input"
           value="{{ Auth::check() ? Auth::user()->email : '' }}">
</div>
        <div class="form-group">
          <input type="tel" name="phone" placeholder="Your Phone (Optional)" class="form-input">
          <input type="text" name="subject" placeholder="Subject (e.g. Support, Feedback, Inquiry)" required class="form-input">
        </div>
        <div class="form-group">
          <textarea name="message" placeholder="Your Message" required class="form-input" style="height: 120px; resize: vertical;"></textarea>
        </div>
        <button type="submit" class="btn btn-pink booking-btn">Send Message</button>
      </form>
    </div>
  </div>
</section>

<!-- Address + Map Section -->
<section class="contact-section">
  <div class="contact-container">
    <div class="contact-box">
      <h2 class="contact-title">Get in Touch</h2>
      <div class="contact-item">
        <i class="fa fa-map-marker"></i>
        <p>3050, Manhattan, Kansas 66506, USA</p>
      </div>
      <div class="contact-item">
        <i class="fa fa-phone"></i>
        <p>+1 316 712-8886</p>
      </div>
      <div class="contact-item">
        <i class="fa fa-envelope"></i>
        <p>info@downlix.com</p>
      </div>
    </div>

    <div class="map-box">
      <iframe 
        src="https://maps.google.com/maps?q=Manhattan%2C%20KS%2066506&t=&z=13&ie=UTF8&iwloc=&output=embed" 
        width="100%" height="100%" style="border:0;" 
        allowfullscreen loading="lazy">
      </iframe>
    </div>
  </div>
</section>

@include('include.footer')

</body>
</html>
