// Blog posts data
const blogPosts = [
  {
    id: 1,
    title: "Cyber Siege 2049",
    excerpt: "A thrilling futuristic game with immersive graphics and intense multiplayer action.",
    image: "/placeholder.svg?height=250&width=380&text=Cyber+Siege+2049",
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
    image: "/placeholder.svg?height=250&width=380&text=LoFi+Chill+Beats+Vol3",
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
    image: "/placeholder.svg?height=250&width=380&text=Mastering+Python",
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
    image: "/placeholder.svg?height=250&width=380&text=ProVideo+Editor+Suite",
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
    image: "/placeholder.svg?height=250&width=380&text=Startup+Toolkit",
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
    image: "/placeholder.svg?height=250&width=380&text=Infinite+Runner+X",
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
    image: "/placeholder.svg?height=250&width=380&text=Acoustic+Covers",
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
    image: "/placeholder.svg?height=250&width=380&text=Design+Like+a+Pro",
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
    image: "/placeholder.svg?height=250&width=380&text=CodeCraft+IDE",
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
    image: "/placeholder.svg?height=250&width=380&text=Funnel+Builder+Kit",
    category: "TOOLS",
    date: "June 28, 2024",
    views: 3592,
    comments: 18,
    likes: 289,
    price: 21.99,
  },
]


// DOM elements
const blogGrid = document.getElementById("blogGrid")
const searchInput = document.getElementById("searchInput")
const filterBtns = document.querySelectorAll(".filter-btn")
const loadMoreBtn = document.getElementById("loadMoreBtn")
const viewBtns = document.querySelectorAll(".view-btn")
const currentCountSpan = document.getElementById("currentCount")
const totalCountSpan = document.getElementById("totalCount")

// State management
let currentFilter = "all"
let currentView = "grid"
let displayedPosts = 6
let filteredPosts = [...blogPosts]
let isLoading = false

// Initialize the application
document.addEventListener("DOMContentLoaded", () => {
  initializeApp()
})

function initializeApp() {
  renderBlogPosts()
  initializeEventListeners()
  initializeAnimations()
  animateStats()
  initializeIntersectionObserver()
  updateLoadInfo()
}

// Render blog posts
function renderBlogPosts() {
  if (!blogGrid) return

  const postsToShow = filteredPosts.slice(0, displayedPosts)

  blogGrid.innerHTML = postsToShow
    .map(
      (post, index) => `
        <article class="blog-card" onclick="openBlogDetail(${post.id})" data-category="${post.category.toLowerCase()}" style="animation-delay: ${index * 0.1}s">
            <div class="blog-card-image">
                <img src="${post.image}" alt="${post.title}" loading="lazy">
                <span class="blog-category">${post.category}</span>
            </div>
            <div class="blog-card-content">
                <h3 class="blog-card-title">${post.title}</h3>
                <p class="blog-card-excerpt">${post.excerpt}</p>
                <div class="blog-card-meta">
                    <span><i class="fas fa-calendar"></i> ${post.date}</span>
                    <span><i class="fas fa-eye"></i> ${post.views.toLocaleString()}</span>
                    <span><i class="fas fa-comment"></i> ${post.comments}</span>
                    <span><i class="fas fa-dollar-sign"></i> $${post.price}</span>
                </div>
            </div>
        </article>
    `,
    )
    .join("")

  // Add animation class to new cards
  const cards = blogGrid.querySelectorAll(".blog-card")
  cards.forEach((card, index) => {
    setTimeout(() => {
      card.classList.add("animate-fade-in")
    }, index * 100)
  })

  updateLoadMoreButton()
  updateLoadInfo()
}

// Open blog detail page
function openBlogDetail(postId) {
  localStorage.setItem("currentPostId", postId)

  // Add loading animation
  showNotification("Loading content details...", "info")

  setTimeout(() => {
    window.location.href = "blog-detail.html"
  }, 500)
}

// Initialize event listeners
function initializeEventListeners() {
  // Search functionality
  if (searchInput) {
    searchInput.addEventListener("input", debounce(handleSearch, 300))
  }

  // Filter functionality
  filterBtns.forEach((btn) => {
    btn.addEventListener("click", handleFilter)
  })

  // Load more functionality
  if (loadMoreBtn) {
    loadMoreBtn.addEventListener("click", handleLoadMore)
  }

  // View toggle functionality
  viewBtns.forEach((btn) => {
    btn.addEventListener("click", handleViewToggle)
  })

  // Category cards click
  const categoryCards = document.querySelectorAll(".category-card")
  categoryCards.forEach((card) => {
    card.addEventListener("click", function () {
      const category = this.dataset.category
      filterByCategory(category)
    })
  })

  // Package selection
  document.addEventListener("click", (e) => {
    if (e.target.closest(".btn-package")) {
      handlePackageSelection(e.target.closest(".btn-package"))
    }
  })

  // Download buttons
  document.addEventListener("click", (e) => {
    if (e.target.closest(".btn-secondary")) {
      handleDownload(e.target.closest(".btn-secondary"))
    }
  })

  // Like/favorite buttons
  document.addEventListener("click", (e) => {
    if (e.target.closest(".btn-icon")) {
      const btn = e.target.closest(".btn-icon")
      if (btn.title === "Add to Favorites") {
        handleFavorite(btn)
      } else if (btn.title === "Share") {
        handleShare()
      }
    }
  })

  // Helpful buttons
  document.addEventListener("click", (e) => {
    if (e.target.closest(".review-helpful")) {
      handleHelpfulClick(e.target.closest(".review-helpful"))
    }
  })

  // Support button
  const supportBtn = document.querySelector(".btn-support")
  if (supportBtn) {
    supportBtn.addEventListener("click", handleSupportClick)
  }

  // Gallery thumbnails
  const galleryThumbs = document.querySelectorAll(".gallery-thumb")
  galleryThumbs.forEach((thumb) => {
    thumb.addEventListener("click", function () {
      const mainImage = document.getElementById("mainGalleryImage")
      if (mainImage) {
        mainImage.src = this.src.replace("height=100&width=150", "height=400&width=700")

        // Add active state
        galleryThumbs.forEach((t) => t.classList.remove("active"))
        this.classList.add("active")
      }
    })
  })

  // Play buttons
  document.addEventListener("click", (e) => {
    if (e.target.closest(".play-button-large, .gallery-play-btn, .play-btn-large")) {
      handlePreview()
    }
  })
}

// Handle search functionality
function handleSearch(e) {
  const searchTerm = e.target.value.toLowerCase().trim()

  if (searchTerm === "") {
    filteredPosts =
      currentFilter === "all"
        ? [...blogPosts]
        : blogPosts.filter((post) => post.category.toLowerCase() === currentFilter)
  } else {
    const posts =
      currentFilter === "all"
        ? [...blogPosts]
        : blogPosts.filter((post) => post.category.toLowerCase() === currentFilter)

    filteredPosts = posts.filter(
      (post) =>
        post.title.toLowerCase().includes(searchTerm) ||
        post.excerpt.toLowerCase().includes(searchTerm) ||
        post.category.toLowerCase().includes(searchTerm),
    )
  }

  displayedPosts = 6
  renderBlogPosts()

  if (searchTerm) {
    showNotification(`Found ${filteredPosts.length} results for "${searchTerm}"`, "info")
  }
}

// Handle filter buttons
function handleFilter(e) {
  if (isLoading) return

  const filter = e.target.dataset.filter
  currentFilter = filter

  // Update active filter button
  filterBtns.forEach((btn) => btn.classList.remove("active"))
  e.target.classList.add("active")

  // Filter posts
  if (filter === "all") {
    filteredPosts = [...blogPosts]
  } else {
    filteredPosts = blogPosts.filter((post) => post.category.toLowerCase() === filter.toLowerCase())
  }

  // Apply search if active
  const searchTerm = searchInput ? searchInput.value.toLowerCase().trim() : ""
  if (searchTerm) {
    filteredPosts = filteredPosts.filter(
      (post) => post.title.toLowerCase().includes(searchTerm) || post.excerpt.toLowerCase().includes(searchTerm),
    )
  }

  displayedPosts = 6
  renderBlogPosts()

  // Add button animation
  e.target.style.transform = "scale(0.95)"
  setTimeout(() => {
    e.target.style.transform = "scale(1)"
  }, 150)

  const categoryName = filter === "all" ? "all content" : filter + " content"
  showNotification(`Showing ${filteredPosts.length} ${categoryName} posts`, "info")
}

// Filter by category from category cards
function filterByCategory(category) {
  currentFilter = category

  // Update filter buttons
  filterBtns.forEach((btn) => {
    if (btn.dataset.filter === category) {
      btn.classList.add("active")
    } else {
      btn.classList.remove("active")
    }
  })

  // Filter posts
  filteredPosts = blogPosts.filter((post) => post.category.toLowerCase() === category.toLowerCase())

  displayedPosts = 6
  renderBlogPosts()

  // Scroll to blog section
  const blogSection = document.querySelector(".blog-posts-section")
  if (blogSection) {
    blogSection.scrollIntoView({ behavior: "smooth", block: "start" })
  }

  showNotification(`Showing ${category.toUpperCase()} content`, "success")
}

// Handle load more
function handleLoadMore() {
  if (isLoading) return

  isLoading = true
  const originalText = loadMoreBtn.innerHTML

  // Show loading state
  loadMoreBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading More...'
  loadMoreBtn.disabled = true

  setTimeout(() => {
    displayedPosts += 6
    renderBlogPosts()

    loadMoreBtn.innerHTML = originalText
    loadMoreBtn.disabled = false
    isLoading = false

    showNotification(`Loaded ${Math.min(6, filteredPosts.length - (displayedPosts - 6))} more posts`, "success")
  }, 1000)
}

// Handle view toggle
function handleViewToggle(e) {
  const view = e.target.dataset.view
  currentView = view

  // Update active view button
  viewBtns.forEach((btn) => btn.classList.remove("active"))
  e.target.classList.add("active")

  // Update grid class
  if (blogGrid) {
    if (view === "list") {
      blogGrid.classList.add("list-view")
    } else {
      blogGrid.classList.remove("list-view")
    }
  }

  showNotification(`Switched to ${view} view`, "info")
}

// Update load more button visibility
function updateLoadMoreButton() {
  if (!loadMoreBtn) return

  if (displayedPosts >= filteredPosts.length) {
    loadMoreBtn.style.display = "none"
  } else {
    loadMoreBtn.style.display = "inline-flex"
  }
}

// Update load info
function updateLoadInfo() {
  if (currentCountSpan) {
    currentCountSpan.textContent = Math.min(displayedPosts, filteredPosts.length)
  }
  if (totalCountSpan) {
    totalCountSpan.textContent = filteredPosts.length
  }
}

// Handle package selection
function handlePackageSelection(btn) {
  const packageCard = btn.closest(".package-card")
  const packageName = packageCard.querySelector("h3").textContent
  const price = packageCard.querySelector(".package-price").textContent

  // Remove selection from other packages
  document.querySelectorAll(".package-card").forEach((card) => {
    card.classList.remove("selected")
  })

  // Add selection to current package
  packageCard.classList.add("selected")

  // Show loading state
  const originalText = btn.innerHTML
  btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...'
  btn.disabled = true

  setTimeout(() => {
    showNotification(`${packageName} package selected! (${price})`, "success")
    btn.innerHTML = '<i class="fas fa-check"></i> Selected!'
    btn.style.background = "#4caf50"
    btn.style.borderColor = "#4caf50"

    setTimeout(() => {
      btn.innerHTML = originalText
      btn.disabled = false
      btn.style.background = ""
      btn.style.borderColor = ""
    }, 3000)
  }, 1500)
}

// Handle download
function handleDownload(btn) {
  const originalText = btn.innerHTML

  // Show loading state
  btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Preparing Download...'
  btn.disabled = true

  setTimeout(() => {
    btn.innerHTML = '<i class="fas fa-check"></i> Download Started!'
    showNotification("Your download has started successfully!", "success")

    setTimeout(() => {
      btn.innerHTML = originalText
      btn.disabled = false
    }, 3000)
  }, 2000)
}

// Handle favorite button
function handleFavorite(btn) {
  const icon = btn.querySelector("i")
  const isFavorited = btn.classList.contains("favorited")

  if (isFavorited) {
    btn.classList.remove("favorited")
    icon.classList.remove("fas")
    icon.classList.add("far")
    btn.style.color = ""
    showNotification("Removed from favorites", "info")
  } else {
    btn.classList.add("favorited")
    icon.classList.remove("far")
    icon.classList.add("fas")
    btn.style.color = "#e91e63"
    showNotification("Added to favorites!", "success")
  }

  // Add animation
  btn.style.transform = "scale(1.2)"
  setTimeout(() => {
    btn.style.transform = "scale(1)"
  }, 200)
}

// Handle share
function handleShare() {
  if (navigator.share) {
    navigator
      .share({
        title: "Amazing Party Content",
        text: "Check out this incredible party content!",
        url: window.location.href,
      })
      .then(() => {
        showNotification("Content shared successfully!", "success")
      })
      .catch(() => {
        fallbackShare()
      })
  } else {
    fallbackShare()
  }
}

function fallbackShare() {
  navigator.clipboard
    .writeText(window.location.href)
    .then(() => {
      showNotification("Link copied to clipboard!", "success")
    })
    .catch(() => {
      showNotification("Unable to share at this time", "error")
    })
}

// Handle preview
function handlePreview() {
  showNotification("Opening preview player...", "info")

  // Simulate preview loading
  setTimeout(() => {
    showNotification("Preview feature coming soon! Full version available after purchase.", "info")
  }, 1500)
}

// Handle helpful click
function handleHelpfulClick(btn) {
  if (btn.classList.contains("helpful-clicked")) {
    showNotification("You already found this helpful", "info")
    return
  }

  const countText = btn.textContent
  const currentCount = Number.parseInt(countText.match(/\d+/)[0])
  const newCount = currentCount + 1

  btn.innerHTML = btn.innerHTML.replace(/\d+/, newCount)
  btn.classList.add("helpful-clicked")
  btn.style.color = "#e91e63"
  btn.style.borderColor = "#e91e63"

  // Add animation
  btn.style.transform = "scale(1.1)"
  setTimeout(() => {
    btn.style.transform = "scale(1)"
  }, 200)

  showNotification("Thank you for your feedback!", "success")
}

// Handle support click
function handleSupportClick() {
  showNotification("Connecting to support...", "info")

  setTimeout(() => {
    showNotification("Support chat opened! Our team will assist you shortly.", "success")
  }, 2000)
}

// Animate statistics
function animateStats() {
  const statNumbers = document.querySelectorAll(".stat-number[data-count]")

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        const stat = entry.target
        const target = Number.parseInt(stat.dataset.count)
        const duration = 2000
        const increment = target / (duration / 16)
        let current = 0

        const timer = setInterval(() => {
          current += increment
          if (current >= target) {
            current = target
            clearInterval(timer)
          }

          if (target >= 1000000) {
            stat.textContent = (current / 1000000).toFixed(1) + "M+"
          } else if (target >= 1000) {
            stat.textContent = (current / 1000).toFixed(0) + "K+"
          } else {
            stat.textContent = Math.floor(current) + "+"
          }
        }, 16)

        observer.unobserve(stat)
      }
    })
  })

  statNumbers.forEach((stat) => observer.observe(stat))
}

// Initialize intersection observer for animations
function initializeIntersectionObserver() {
  const observerOptions = {
    threshold: 0.1,
    rootMargin: "0px 0px -50px 0px",
  }

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add("animate-fade-in")
        observer.unobserve(entry.target)
      }
    })
  }, observerOptions)

  // Observe elements for animation
  const animateElements = document.querySelectorAll(".info-card, .category-card, .popular-item, .sidebar-card")
  animateElements.forEach((el) => {
    observer.observe(el)
  })
}

// Initialize animations
function initializeAnimations() {
  // Add CSS for list view if not already present
  if (!document.querySelector("#dynamic-styles")) {
    const style = document.createElement("style")
    style.id = "dynamic-styles"
    style.textContent = `
            .blog-grid.list-view {
                display: flex;
                flex-direction: column;
                gap: 25px;
            }
            
            .blog-grid.list-view .blog-card {
                display: flex;
                align-items: center;
                height: auto;
            }
            
            .blog-grid.list-view .blog-card-image {
                width: 20px;
                height: 150px;
                flex-shrink: 0;
                margin-right: 25px;
            }
            
            .blog-grid.list-view .blog-card-content {
                flex: 1;
            }
            
            .package-card.selected {
                border-color: #e91e63 !important;
                background: rgba(233, 30, 99, 0.1) !important;
                transform: translateY(-5px);
                box-shadow: 0 15px 40px rgba(233, 30, 99, 0.3) !important;
            }
            
            .gallery-thumb.active {
                border-color: #e91e63 !important;
                transform: scale(1.05);
            }
            
            .btn-icon.favorited {
                background: rgba(233, 30, 99, 0.2) !important;
                border-color: #e91e63 !important;
            }
        `
    document.head.appendChild(style)
  }
}

// Show notification system
function showNotification(message, type = "info") {
  // Remove existing notifications
  const existingNotifications = document.querySelectorAll(".notification")
  existingNotifications.forEach((notification) => notification.remove())

  const notification = document.createElement("div")
  notification.className = `notification notification-${type}`

  const icons = {
    success: "check-circle",
    error: "exclamation-circle",
    info: "info-circle",
    warning: "exclamation-triangle",
  }

  const colors = {
    success: "#4caf50",
    error: "#f44336",
    info: "#2196f3",
    warning: "#ff9800",
  }

  notification.innerHTML = `
        <i class="fas fa-${icons[type] || icons.info}"></i>
        <span>${message}</span>
        <button class="notification-close"><i class="fas fa-times"></i></button>
    `

  // Add styles
  notification.style.cssText = `
        position: fixed;
        top: 25px;
        right: 25px;
        background: ${colors[type] || colors.info};
        color: white;
        padding: 16px 20px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        gap: 12px;
        z-index: 10000;
        animation: slideInRight 0.3s ease;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        max-width: 400px;
        font-size: 0.9rem;
        font-weight: 500;
        backdrop-filter: blur(10px);
    `

  document.body.appendChild(notification)

  // Close button functionality
  const closeBtn = notification.querySelector(".notification-close")
  closeBtn.style.cssText = `
        background: none;
        border: none;
        color: white;
        cursor: pointer;
        padding: 0;
        margin-left: 8px;
        opacity: 0.8;
        transition: opacity 0.3s ease;
        font-size: 0.9rem;
    `

  closeBtn.addEventListener("click", () => {
    notification.style.animation = "slideOutRight 0.3s ease forwards"
    setTimeout(() => notification.remove(), 300)
  })

  closeBtn.addEventListener("mouseenter", () => {
    closeBtn.style.opacity = "1"
  })

  closeBtn.addEventListener("mouseleave", () => {
    closeBtn.style.opacity = "0.8"
  })

  // Auto remove after 5 seconds
  setTimeout(() => {
    if (notification.parentNode) {
      notification.style.animation = "slideOutRight 0.3s ease forwards"
      setTimeout(() => notification.remove(), 300)
    }
  }, 5000)
}

// Debounce function for search
function debounce(func, wait) {
  let timeout
  return function executedFunction(...args) {
    const later = () => {
      clearTimeout(timeout)
      func(...args)
    }
    clearTimeout(timeout)
    timeout = setTimeout(later, wait)
  }
}

// Smooth scrolling for anchor links
document.addEventListener("click", (e) => {
  if (e.target.matches('a[href^="#"]')) {
    e.preventDefault()
    const target = document.querySelector(e.target.getAttribute("href"))
    if (target) {
      target.scrollIntoView({
        behavior: "smooth",
        block: "start",
      })
    }
  }
})

// Add scroll to top functionality
function addScrollToTop() {
  const scrollBtn = document.createElement("button")
  scrollBtn.innerHTML = '<i class="fas fa-arrow-up"></i>'
  scrollBtn.className = "scroll-to-top"
  scrollBtn.style.cssText = `
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 55px;
        height: 55px;
        background: linear-gradient(45deg, #e91e63, #9c27b0);
        color: white;
        border: none;
        border-radius: 50%;
        cursor: pointer;
        display: none;
        z-index: 1000;
        transition: all 0.3s ease;
        box-shadow: 0 10px 25px rgba(233, 30, 99, 0.4);
        font-size: 1.2rem;
        align-items: center;
        justify-content: center;
    `

  document.body.appendChild(scrollBtn)

  // Show/hide scroll button
  window.addEventListener("scroll", () => {
    if (window.pageYOffset > 400) {
      scrollBtn.style.display = "flex"
    } else {
      scrollBtn.style.display = "none"
    }
  })

  // Scroll to top functionality
  scrollBtn.addEventListener("click", () => {
    window.scrollTo({
      top: 0,
      behavior: "smooth",
    })
  })

  // Hover effects
  scrollBtn.addEventListener("mouseenter", () => {
    scrollBtn.style.transform = "translateY(-3px) scale(1.1)"
    scrollBtn.style.boxShadow = "0 15px 35px rgba(233, 30, 99, 0.6)"
  })

  scrollBtn.addEventListener("mouseleave", () => {
    scrollBtn.style.transform = "translateY(0) scale(1)"
    scrollBtn.style.boxShadow = "0 10px 25px rgba(233, 30, 99, 0.4)"
  })
}

// Initialize scroll to top
addScrollToTop()

// Add notification animations
const notificationStyles = document.createElement("style")
notificationStyles.textContent = `
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
`
document.head.appendChild(notificationStyles)

// Handle page visibility change
document.addEventListener("visibilitychange", () => {
  if (document.hidden) {
    document.title = "🎉 Come back for more party content!"
  } else {
    document.title = "Digital Party Downloads - Premium Content"
  }
})

// Add loading states for images
document.addEventListener("DOMContentLoaded", () => {
  const images = document.querySelectorAll("img")
  images.forEach((img) => {
    img.addEventListener("load", function () {
      this.style.opacity = "1"
      this.style.transform = "scale(1)"
    })

    img.addEventListener("error", function () {
      this.src = "/placeholder.svg?height=200&width=300&text=Image+Not+Found"
    })

    // Initial state
    img.style.opacity = "0"
    img.style.transform = "scale(0.9)"
    img.style.transition = "opacity 0.3s ease, transform 0.3s ease"
  })
})

// Initialize detail page specific functionality
if (window.location.pathname.includes("blog-detail.html")) {
  document.addEventListener("DOMContentLoaded", () => {
    // Load post data from localStorage
    const postId = localStorage.getItem("currentPostId")
    if (postId) {
      const post = blogPosts.find((p) => p.id == postId)
      if (post) {
        // Update page title and meta info
        document.title = `${post.title} - Digital Download`

        // You can update other elements here based on the post data
        console.log("Loaded post:", post)
      }
    }
  })
}

// Performance optimization: Lazy load images
function initializeLazyLoading() {
  if ("IntersectionObserver" in window) {
    const imageObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          const img = entry.target
          img.src = img.dataset.src
          img.classList.remove("lazy")
          imageObserver.unobserve(img)
        }
      })
    })

    document.querySelectorAll("img[data-src]").forEach((img) => {
      imageObserver.observe(img)
    })
  }
}

// Initialize lazy loading
initializeLazyLoading()
