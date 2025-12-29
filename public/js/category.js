
let allCards = document.querySelectorAll('.product-card');
const searchInput = document.getElementById('searchInput');
const catContainer = document.querySelector('.category-buttons');
const subContainer = document.querySelector('.subcategory-buttons');

/* SEARCH FILTER */
function searchProducts() {
    const term = searchInput.value.toLowerCase().trim();
    const allSections = document.querySelectorAll('.category-section');

    allSections.forEach(section => {
        const cards = section.querySelectorAll('.product-card');
        let anyVisible = false;

        cards.forEach(card => {
            const title = card.dataset.title;
            const type = card.dataset.type;

            const show = title.includes(term) || type.includes(term);
            card.style.display = show ? "block" : "none";

            if (show) anyVisible = true;
        });

        // Show or hide the category header & section
        section.style.display = anyVisible ? "block" : "none";
    });
}


searchInput.addEventListener("input", searchProducts);

/* FILTER BY CATEGORY + SUBCATEGORY */
/* FILTER BY CATEGORY + SUBCATEGORY (Updated to handle headers) */
function filter(categoryId, subId) {
    const allSections = document.querySelectorAll('.category-section');

    allSections.forEach(section => {
        const cards = section.querySelectorAll('.product-card');
        let anyVisible = false;

        cards.forEach(card => {
            const c = card.dataset.category;
            const s = card.dataset.subcategory;
            const show = (categoryId === "all" || c === categoryId) && (subId === "all" || s === subId);
            card.style.display = show ? "block" : "none";
            if (show) anyVisible = true;
        });

        // Show or hide the whole section (including header) based on visible cards
        section.style.display = anyVisible ? "block" : "none";
    });
}


/* CATEGORY BUTTON CLICK */
catContainer.addEventListener("click", async function(e) {
    const btn = e.target.closest(".cat-btn");
    if (!btn) return;

    document.querySelectorAll(".cat-btn").forEach(b => b.classList.remove("active"));
    btn.classList.add("active");

    const catId = btn.dataset.id;

    if (catId === "all") {
        subContainer.style.display = "none";
        filter("all", "all");
        return;
    }

    /* FETCH SUBCATEGORIES */
    let subs = [];
    let response = await fetch(`/get-subcategories/${catId}`);
    if (response.ok) subs = await response.json();

    /* RENDER SUBCATEGORY BUTTONS */
    subContainer.innerHTML = `
        <button class="sub-btn active" data-id="all">All Subcategories</button>
    `;

    subs.forEach(s => {
        subContainer.innerHTML += `<button class="sub-btn" data-id="${s.id}">${s.name}</button>`;
    });

    subContainer.style.display = "flex";

    filter(catId, "all");
});

/* SUBCATEGORY BUTTON CLICK */
subContainer.addEventListener("click", function(e) {
    const btn = e.target.closest(".sub-btn");
    if (!btn) return;

    document.querySelectorAll(".sub-btn").forEach(b => b.classList.remove("active"));
    btn.classList.add("active");

    const catId = document.querySelector(".cat-btn.active").dataset.id;
    const subId = btn.dataset.id;

    filter(catId, subId);
});

