// DOM elements
const searchInput = document.getElementById("searchInput");
const filterBtns = document.querySelectorAll(".filter-btn");
const loadMoreBtn = document.getElementById("loadMoreBtn");
const viewBtns = document.querySelectorAll(".view-btn");
const currentCountSpan = document.getElementById("currentCount");
const totalCountSpan = document.getElementById("totalCount");
const blogGrid = document.getElementById("blogGrid");

// State
let currentFilter = "all";
let currentView = "grid";
let displayedPosts = 6;
let filteredPosts = [...blogPosts];

// Initialize
document.addEventListener("DOMContentLoaded", () => {
    renderPosts();
    initEvents();
});

// Render posts
function renderPosts() {
    const postsToShow = filteredPosts.slice(0, displayedPosts);
    blogGrid.innerHTML = postsToShow.map((post, index) => `
        <article class="blog-card ${currentView === 'list' ? 'list-view' : ''}" onclick="openBlogDetail(${post.id})" data-category="${post.category}" style="animation-delay: ${index * 0.1}s">
            <div class="blog-card-image">
                ${post.image ? `<img src="${post.image}" alt="${post.title}" loading="lazy">` : ''}
                <span class="blog-category">${post.category_name}</span>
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
    `).join("");

    // Show/hide Load More
    if(loadMoreBtn) loadMoreBtn.style.display = displayedPosts >= filteredPosts.length ? "none" : "inline-flex";

    updateLoadInfo();
}

// Open blog detail
function openBlogDetail(id) {
    window.location.href = `/blog/${id}`;
}

// Initialize events
function initEvents() {
    if(searchInput) searchInput.addEventListener("input", debounce(handleSearch, 300));
    filterBtns.forEach(btn => btn.addEventListener("click", handleFilter));
    if(loadMoreBtn) loadMoreBtn.addEventListener("click", handleLoadMore);
    viewBtns.forEach(btn => btn.addEventListener("click", handleViewToggle));
}

// Handle search
function handleSearch(e) {
    const term = e.target.value.toLowerCase().trim();
    filteredPosts = blogPosts.filter(post => {
        const matchesCategory = currentFilter === "all" || post.category === currentFilter;
        const matchesTerm = post.title.toLowerCase().includes(term) || post.excerpt.toLowerCase().includes(term);
        return matchesCategory && matchesTerm;
    });
    displayedPosts = 6;
    renderPosts();
}

// Handle filter
function handleFilter(e) {
    currentFilter = e.target.dataset.filter;
    filterBtns.forEach(btn => btn.classList.remove("active"));
    e.target.classList.add("active");
    handleSearch({ target: searchInput });
}

// Handle load more
function handleLoadMore() {
    displayedPosts += 6;
    renderPosts();
}

// Handle view toggle
function handleViewToggle(e) {
    currentView = e.target.dataset.view;
    viewBtns.forEach(btn => btn.classList.remove("active"));
    e.target.classList.add("active");
    renderPosts();
}

// Update load info
function updateLoadInfo() {
    currentCountSpan.textContent = Math.min(displayedPosts, filteredPosts.length);
    totalCountSpan.textContent = filteredPosts.length;
}

// Debounce utility
function debounce(func, wait) {
    let timeout;
    return function(...args) {
        clearTimeout(timeout);
        timeout = setTimeout(() => func.apply(this, args), wait);
    }
}
