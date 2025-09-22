<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DOWNLIX - BLOG-DETAIL</title>

    {{-- Local CSS --}}
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('css/blog.css') }}">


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
                <span class="title-pink">BLOG DETAIL</span>
                 <h3 class="">DOWNLIX &gt; BLOG</h3>
            </h1>
            
            
        </div>
    </div>
</section>

    <div class="detail-page">
        
        

        <!-- Hero Section -->
  
        <section class="detail-hero">
            <!-- Navigation -->
      
            <div class="container">
                <div class="hero-meta">
                    <span class="category-badge">PARTY</span>
                    <div class="meta-info">
                        <span><i class="fas fa-calendar"></i> September 11, 2024</span>
                        <span><i class="fas fa-eye"></i> 5,847</span>
                        <span><i class="fas fa-comment"></i> 23</span>
                        <span><i class="fas fa-heart"></i> 342</span>
                    </div>
                </div>
                <h1 class="detail-title">A NIGHT WITH THE STARS</h1>
                <p class="detail-subtitle">Experience the ultimate celebrity party atmosphere with exclusive content and behind-the-scenes footage from Hollywood's most prestigious events.</p>
                <div class="hero-actions">
                    <button class="btn-primary">
                        <i class="fas fa-download"></i>
                        Download Now - $49.99
                    </button>
                    <button class="btn-secondary">
                        <i class="fas fa-play"></i>
                        Preview
                    </button>
                    <button class="btn-icon" title="Add to Favorites">
                        <i class="fas fa-heart"></i>
                    </button>
                    <button class="btn-icon" title="Share">
                        <i class="fas fa-share"></i>
                    </button>
                </div>
            </div>
        </section>



        <!-- Content Layout -->
        <section class="detail-content">
            <div class="container">
                <div class="content-layout">
                    
                    <!-- Main Content -->
                    <div class="main-content">
                        
                        <!-- Description -->
                        <div class="content-section">
                            <h2>About This Experience</h2>
                            <p>Step into the world of glamour and excitement with "A Night With The Stars" - an exclusive digital download package that captures the essence of Hollywood's most prestigious parties and events.</p>
                            <p>Our professional film crew captured every magical moment in stunning 4K Ultra HD quality, ensuring that you experience the event as if you were there in person. From intimate celebrity conversations to spectacular performances, this content package delivers the complete VIP experience.</p>
                            <p>This premium collection includes over 2.5 hours of carefully curated footage, featuring A-list celebrities, exclusive interviews, behind-the-scenes moments, and the most spectacular party highlights you've ever seen.</p>
                        </div>

                       

                       
                    </div>

                    <!-- Sidebar -->
                    <div class="sidebar">
                        
                       
                        <!-- Tags -->
                        <div class="sidebar-card">
                            <h3>Tags</h3>
                            <div class="tags-list">
                                <span class="tag">party</span>
                                <span class="tag">celebrities</span>
                                <span class="tag">exclusive</span>
                                <span class="tag">4k</span>
                                <span class="tag">premium</span>
                                <span class="tag">hollywood</span>
                                <span class="tag">vip</span>
                                <span class="tag">behind-scenes</span>
                            </div>
                        </div>

                        <!-- Support -->
                        <div class="sidebar-card">
                            <h3>Need Help?</h3>
                            <p>Our support team is available 24/7 to help you with any questions about your download.</p>
                            <button class="btn-support">
                                <i class="fas fa-headset"></i>
                                Contact Support
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- More Content -->
        <section class="more-content-section">
    <div class="container">
        <h2 class="section-title">More Blogs</h2>
        <div class="more-content-grid">
            <div class="more-content-item">
                <img src="{{ asset('img/game4.jpg') }}" alt="More Content 1" loading="lazy">
                <div class="more-content-overlay">
                    <span class="more-category">Games</span>
                    <h4>Exclusive Club</h4>
                    <span class="more-price">$29.99</span>
                </div>
            </div>
            <div class="more-content-item">
                <img src="{{ asset('img/ebook4.jpg') }}" alt="More Content 2" loading="lazy">
                <div class="more-content-overlay">
                    <span class="more-category">EBOOKS</span>
                    <h4>SOCIAL DEMANDS</h4>
                    <span class="more-price">$44.99</span>
                </div>
            </div>
            <div class="more-content-item">
                <img src="{{ asset('img/music4.jpg') }}" alt="More Content 3" loading="lazy">
                <div class="more-content-overlay">
                    <span class="more-category">MUSIC</span>
                    <h4>Music Festival</h4>
                    <span class="more-price">$34.99</span>
                </div>
            </div>
            <div class="more-content-item">
                <img src="{{ asset('img/software.jpg') }}" alt="More Content 4" loading="lazy">
                <div class="more-content-overlay">
                    <span class="more-category">SOFTWARE</span>
                    <h4>LATEST SOFTWARE</h4>
                    <span class="more-price">$24.99</span>
                </div>
            </div>
        </div>
    </div>
</section>


    </div>


    @include('include.footer')
<script>
 
const blogPosts = [
  {
    id: 1,
    title: "Cyber Siege 2049",
    excerpt: "A thrilling futuristic game with immersive graphics and intense multiplayer action.",
    image: "/img/game.jpg",
    category: "GAMES",
    date: "July 20, 2024",
    views: 7841,
    comments: 45,
    likes: 524,
    price: 19.99,
  },
  {
    id: 2,
    title: "Lo-Fi Chill Beats Vol.3",
    excerpt: "Relax and focus with this exclusive lo-fi music collection perfect for study and work.",
    image: "/img/music.jpg",
    category: "MUSIC",
    date: "July 18, 2024",
    views: 6203,
    comments: 27,
    likes: 341,
    price: 9.99,
  },
  {
    id: 3,
    title: "Mastering Python in 30 Days",
    excerpt: "An eBook that takes you from beginner to expert in Python programming with practical projects.",
    image: "/img/ebook.jpg",
    category: "EBOOKS",
    date: "July 15, 2024",
    views: 5330,
    comments: 32,
    likes: 476,
    price: 14.99,
  },
  {
    id: 4,
    title: "ProVideo Editor Suite",
    excerpt: "A powerful video editing software packed with features for creators and filmmakers.",
    image: "/img/software.jpg",
    category: "SOFTWARE",
    date: "July 12, 2024",
    views: 4572,
    comments: 22,
    likes: 389,
    price: 29.99,
  },
  {
    id: 5,
    title: "The Digital Startup Toolkit",
    excerpt: "A complete package of templates, assets, and tools for launching your online business.",
    image: "/img/ebook.jpg",
    category: "TOOLS",
    date: "July 10, 2024",
    views: 3984,
    comments: 19,
    likes: 318,
    price: 24.99,
  },
  {
    id: 6,
    title: "Infinite Runner X",
    excerpt: "Addictive arcade-style endless runner game with neon visuals and smooth controls.",
    image: "/img/ebook.jpg",
    category: "GAMES",
    date: "July 8, 2024",
    views: 5031,
    comments: 25,
    likes: 410,
    price: 7.99,
  },
  {
    id: 7,
    title: "Acoustic Covers Collection",
    excerpt: "Enjoy soothing acoustic renditions of popular hits in this digital music pack.",
    image: "/img/ebook.jpg",
    category: "MUSIC",
    date: "July 5, 2024",
    views: 4210,
    comments: 17,
    likes: 298,
    price: 6.99,
  },
  {
    id: 8,
    title: "Design Like a Pro",
    excerpt: "This eBook covers essential design principles, UI/UX tips, and real-world examples.",
    image: "/img/ebook.jpg",
    category: "EBOOKS",
    date: "July 3, 2024",
    views: 3480,
    comments: 15,
    likes: 260,
    price: 11.99,
  },
  {
    id: 9,
    title: "CodeCraft IDE",
    excerpt: "A lightweight, fast, and feature-rich code editor for web and software developers.",
    image: "/img/ebook.jpg",
    category: "SOFTWARE",
    date: "July 1, 2024",
    views: 4725,
    comments: 20,
    likes: 354,
    price: 39.99,
  },
  {
    id: 10,
    title: "Marketing Funnel Builder Kit",
    excerpt: "All-in-one tools for building high-converting sales funnels for any product or service.",
    image: "/img/ebook.jpg",
    category: "TOOLS",
    date: "June 28, 2024",
    views: 3592,
    comments: 18,
    likes: 289,
    price: 21.99,
  },
]



  // Get the current blog ID from the URL
  const currentPostId = parseInt(window.location.pathname.split("/").pop());

  // Find post by ID
  const currentPost = blogPosts.find(p => p.id === currentPostId);

  if (currentPost) {
    // Inject content dynamically
    document.querySelector(".category-badge").textContent = currentPost.category;
    document.querySelector(".meta-info").innerHTML = `
        <span><i class="fas fa-calendar"></i> ${currentPost.date}</span>
        <span><i class="fas fa-eye"></i> ${currentPost.views.toLocaleString()}</span>
        <span><i class="fas fa-comment"></i> ${currentPost.comments}</span>
        <span><i class="fas fa-heart"></i> ${currentPost.likes}</span>
    `;
    document.querySelector(".detail-title").textContent = currentPost.title;
    document.querySelector(".detail-subtitle").textContent = currentPost.excerpt;

    document.querySelector(".content-section").innerHTML = `
        <h2>About This Experience</h2>
        <p>${currentPost.excerpt}</p>
        <p>This is additional detail content for the post titled "${currentPost.title}".</p>
    `;

    document.querySelector(".btn-primary").innerHTML = `<i class="fas fa-download"></i> Download Now - $${currentPost.price}`;
  }
</script>

</body>
</html>
