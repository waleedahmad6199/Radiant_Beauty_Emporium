const productGrid = document.getElementById("productGrid");
const brandFilter = document.getElementById("brandFilter");
const sizeFilter = document.getElementById("sizeFilter");
const sortBy = document.getElementById("sortBy");
const searchInput = document.getElementById("search");
const clearSearchButton = document.getElementById("clearSearch-desktop");
const searchButton = document.getElementById("searchButton");
const suggestionsDiv = document.getElementById("suggestions");
const heroSection = document.getElementById("heroSection");
const homeLink = document.querySelector('nav a[href="index.php"]');
const catalogLink = document.querySelector('nav a[href="#productCatalog"]');
const catalogSection = document.getElementById("productCatalog");
let PRODUCTS = [];
let filteredProducts = [];

window.applyFilters = applyFilters;
window.filteredProducts = filteredProducts;

const formatPKR = (n) =>
  new Intl.NumberFormat("en-PK", {
    style: "currency",
    currency: "PKR",
    maximumFractionDigits: 0,
  }).format(n);

function applyFilters() {
  let currentFiltered = PRODUCTS;
  const brand = brandFilter.value;
  const size = sizeFilter.value;
  const sort = sortBy.value;
  const query = searchInput ? searchInput.value.toLowerCase().trim() : "";
  if (query) {
    currentFiltered = currentFiltered.filter(
      (p) =>
        p.name.toLowerCase().includes(query) ||
        p.brand.toLowerCase().includes(query)
    );
  }
  if (brand) {
    currentFiltered = currentFiltered.filter((p) => p.brand === brand);
  }
  if (size) {
    currentFiltered = currentFiltered.filter((p) => p.pack === size);
  }
  currentFiltered.sort((a, b) => {
    if (sort === "price-asc") {
      return a.price - b.price;
    }
    if (sort === "price-desc") {
      return b.price - a.price;
    }
    if (sort === "rating") {
      return b.rating - a.rating;
    }
    return 0;
  });
  filteredProducts = currentFiltered;
  window.filteredProducts = filteredProducts;
  if (heroSection) {
    if (typeof getCurrentPage === "function" && getCurrentPage() > 1) {
      heroSection.style.display = "none";
    } else {
      heroSection.style.display = "block";
    }
  }
  if (
    typeof getCurrentPage !== "function" ||
    typeof PRODUCTS_PER_PAGE === "undefined"
  ) {
    console.error(
      "Pagination dependencies (getCurrentPage/PRODUCTS_PER_PAGE) are not loaded."
    ); // Color update: text-red-500 -> text-error, but retaining original text
    renderProducts(filteredProducts);
    return;
  }
  const currentPage = getCurrentPage();
  const start = (currentPage - 1) * PRODUCTS_PER_PAGE;
  const end = start + PRODUCTS_PER_PAGE;
  const productsToRender = filteredProducts.slice(start, end);
  renderProducts(productsToRender);
  if (typeof updatePaginationDisplay === "function") {
    updatePaginationDisplay();
  }
}

function displaySuggestions() {
  const query = searchInput.value.toLowerCase().trim();
  suggestionsDiv.innerHTML = "";
  if (query.length < 2) {
    suggestionsDiv.style.display = "none";
    return;
  }
  const relevantTerms = new Set();
  PRODUCTS.forEach((p) => {
    if (p.brand && p.brand.toLowerCase().includes(query)) {
      relevantTerms.add(p.brand);
    }
    if (p.name && p.name.toLowerCase().includes(query)) {
      relevantTerms.add(p.name);
    }
  });
  if ("satursages".includes(query)) {
    relevantTerms.add("satursages");
  }
  const suggestionsArray = Array.from(relevantTerms).slice(0, 5);
  if (suggestionsArray.length > 0) {
    suggestionsDiv.style.display = "block";
    let html = "";
    suggestionsArray.forEach((term) => {
      // Color update: text-white -> text-foreground
      html += `<div class="p-3 text-sm cursor-pointer hover:bg-surface/50 text-foreground suggestion-item" data-term="${term}">${term}</div>`;
    });
    suggestionsDiv.innerHTML = html;
  } else {
    suggestionsDiv.style.display = "none";
  }
}

function loadAndDisplayProducts() {
  if (typeof productData === "undefined" || !Array.isArray(productData)) {
    console.error(
      "Global productData is unavailable. Cannot initialize catalog. Ensure PHP decoded the JSON data successfully."
    );
    if (productGrid) {
      // Color update: text-red-500 -> text-error, keeping original text
      productGrid.innerHTML =
        '<p class="text-error col-span-full">Failed to load products. Product data (productData) not found.</p>';
    }
    return;
  }
  PRODUCTS = productData.map((p) => ({
    ...p,
    id: String(p.id || p.product_id || crypto.randomUUID()),
    price: Number(p.price),
    pack: p.packSize,
    brand: p.brand,
    rating: p.rating ? Number(p.rating) : 0,
    images: [p.image, ...(p.thumbnails || [])],
  }));
  const uniqueBrands = [...new Set(PRODUCTS.map((p) => p.brand))].sort();
  const uniqueSizes = [...new Set(PRODUCTS.map((p) => p.pack))].sort((a, b) => {
    const numA = parseInt(a.match(/\d+/)) || 0;
    const numB = parseInt(b.match(/\d+/)) || 0;
    return numA - numB;
  });
  uniqueBrands.forEach((brand) => {
    const option = document.createElement("option");
    option.value = brand;
    option.textContent = brand;
    brandFilter.appendChild(option);
  });
  uniqueSizes.forEach((size) => {
    const option = document.createElement("option");
    option.value = size;
    option.textContent = size;
    sizeFilter.appendChild(option);
  });
  applyFilters();
}

function renderProducts(list) {
  if (!productGrid) {
    console.warn("Product grid element (#productGrid) not found.");
    return;
  }
  productGrid.innerHTML = "";

  if (!list.length) {
    // Color update: text-gray-500 -> text-muted, keeping original text
    productGrid.innerHTML =
      '<p class="text-muted col-span-full text-center py-10">No products found to display.</p>';
    return;
  }

  list.forEach((p) => {
    const card = document.createElement("article"); // CRITICAL REVERSION: Restoring original utility class names (bg-white, border-gray-200, text-gray-500)
    card.className =
      "bg-white p-4 rounded-2xl shadow-sm border border-gray-200 hover:shadow-lg hover:-translate-y-1 transition duration-300 flex flex-col";

    const imgSrc = p.images?.[0]
      ? `../../${p.images[0]}`
      : "https://placehold.co/400x400/CCCCCC/000000?text=No+Image"; // Create product tile with link

    card.innerHTML = `
  <a href="ProductDetailView.php?id=${encodeURIComponent(p.id)}"
     class="block aspect-w-1 aspect-h-1 mb-3 overflow-hidden rounded-xl">
    <img src="${imgSrc}" 
         alt="${p.name}" 
         loading="lazy"
         class="w-full h-full object-cover transition duration-300 hover:scale-105">
  </a>

  <h3 class="text-base font-semibold mb-1 truncate">${p.name}</h3>
  <!-- CRITICAL REVERSION: Restoring original text and text-gray-500 class name -->
  <p class="text-gray-500 text-sm mb-2 truncate">${p.brand} • ${p.pack} • ${
      p.rating
    }★</p>

      <div class="flex justify-between items-center mt-auto">
        <!-- Color update: text-indigo-600 -> text-primary -->
        <div class="font-extrabold text-lg text-primary">${formatPKR(
      p.price
    )}</div>
        <!-- Color update: accent/accent-2 -> primary/secondary -->
        <button 
          class="bg-gradient-to-br from-primary to-secondary text-black px-4 py-1 rounded-full font-semibold hover:opacity-90 transition duration-300 add-to-cart-btn"
          data-id="${p.id}">
          Add <!-- CRITICAL REVERSION: Restoring 'Add' text -->
        </button>
      </div>
    `;

    productGrid.appendChild(card);
  });
}

function openProduct(id) {
  const modal = document.getElementById("productModal");
  const modalTitle = document.getElementById("modalTitle");
  const modalPrice = document.getElementById("modalPrice");
  const modalDesc = document.getElementById("modalDesc");
  const modalBrand = document.getElementById("modalBrand");
  const modalMainImg = document.getElementById("modalMainImg");
  const modalThumbs = document.getElementById("modalThumbs");
  const qtyInput = document.getElementById("qty");
  const addToCartModal = document.getElementById("addToCartModal");
  const modalCard = modal ? modal.querySelector(".modal-card") : null;
  const p = PRODUCTS.find((x) => String(x.id) === String(id));
  if (!p) {
    console.error("Product not found for ID:", id);
    return;
  }
  if (modalTitle) modalTitle.textContent = p.name;
  if (modalBrand)
    modalBrand.textContent = `${p.brand} • ${p.pack} • ${p.rating}★`; // CRITICAL REVERSION: Restoring original default description text
  if (modalDesc) modalDesc.textContent = p.desc || "No description available.";

  const mainImgSrc = p.images?.[0]
    ? `../../${p.images[0]}`
    : "../../Lib/listings/default.png";

  if (modalMainImg) modalMainImg.src = mainImgSrc;

  if (modalThumbs) {
    modalThumbs.innerHTML = "";
    (p.images || []).forEach((imgFile) => {
      const t = document.createElement("img");
      t.src = `../../${imgFile}`;
      t.alt = p.name;
      t.loading = "lazy"; // Color update: border-border-dark/accent -> border/primary
      t.className =
        "w-16 h-16 object-cover rounded-md border border-border hover:border-primary cursor-pointer transition duration-300";

      t.addEventListener("click", () => {
        if (modalMainImg) modalMainImg.src = t.src;
      });
      modalThumbs.appendChild(t);
    });
  }
  if (modalPrice)
    modalPrice.textContent =
      typeof formatPKR === "function" ? formatPKR(p.price) : `PKR ${p.price}`;

  if (qtyInput) qtyInput.value = 1;
  if (addToCartModal && typeof addToCart === "function") {
    addToCartModal.onclick = () => addToCart(p.id, Number(qtyInput.value || 1));
  } else if (addToCartModal) {
    console.warn("addToCart function is not defined.");
  }

  if (modal) {
    modal.classList.add("open");
    modal.setAttribute("aria-hidden", "false");
  }

  if (modalCard) {
    setTimeout(() => {
      modalCard.classList.remove("scale-95");
      modalCard.classList.add("scale-100");
    }, 10);
  }
}

document.addEventListener("DOMContentLoaded", () => {
  loadAndDisplayProducts();

  const filtersContainer = document.getElementById("filters");
  if (filtersContainer) {
    filtersContainer.addEventListener("change", (event) => {
      if (event.target.tagName === "SELECT") {
        if (typeof setCurrentPage === "function") {
          setCurrentPage(1);
        }
        applyFilters();
      }
    });
  }

  if (searchInput && clearSearchButton && suggestionsDiv) {
    const toggleClearButton = () => {
      if (searchInput.value.length > 0) {
        clearSearchButton.style.display = "block";
      } else {
        clearSearchButton.style.display = "none";
        suggestionsDiv.style.display = "none";
      }
    };

    searchInput.addEventListener("input", () => {
      toggleClearButton();
      displaySuggestions();
      if (typeof setCurrentPage === "function") {
        setCurrentPage(1);
      }
      applyFilters();
    });

    clearSearchButton.addEventListener("click", () => {
      searchInput.value = "";
      toggleClearButton();
      if (typeof setCurrentPage === "function") {
        setCurrentPage(1);
      }
      applyFilters();
    });

    if (searchButton) {
      searchButton.addEventListener("click", (e) => {
        e.preventDefault();
        suggestionsDiv.style.display = "none";
        if (typeof setCurrentPage === "function") {
          setCurrentPage(1);
        }
        applyFilters();
      });
    }

    suggestionsDiv.addEventListener("click", (event) => {
      const item = event.target.closest(".suggestion-item");
      if (item) {
        const term = item.dataset.term;
        searchInput.value = term;
        suggestionsDiv.style.display = "none";
        toggleClearButton();
        if (typeof setCurrentPage === "function") {
          setCurrentPage(1);
        }
        applyFilters();
      }
    });

    document.addEventListener("click", (e) => {
      const searchContainer = searchInput.closest(".flex-grow.max-w-xl");
      if (searchContainer && !searchContainer.contains(e.target)) {
        suggestionsDiv.style.display = "none";
      }
    });

    toggleClearButton();
  } else {
    console.error(
      "Search input, clear button, or suggestions container not found."
    );
  } // Color update: Replaced generic colors with custom names for navigation links

  const ACTIVE_CLASSES =
    "text-primary font-bold font-serif transition-colors duration-500 ease-in-out";
  const INACTIVE_CLASSES =
    "text-muted hover:text-primary font-serif transition-colors duration-500 ease-in-out";

  function updateActiveLink() {
    if (!homeLink || !catalogLink || !catalogSection) return;

    const catalogTop = catalogSection.offsetTop - 130;
    const scrollY = window.scrollY;

    // Add smooth fade between states
    if (scrollY >= catalogTop) {
      catalogLink.className = ACTIVE_CLASSES;
      homeLink.className = INACTIVE_CLASSES;
    } else {
      homeLink.className = ACTIVE_CLASSES;
      catalogLink.className = INACTIVE_CLASSES;
    }
  }

  // Smoothly transition as the user scrolls
  let ticking = false;
  window.addEventListener("scroll", () => {
    if (!ticking) {
      window.requestAnimationFrame(() => {
        updateActiveLink();
        ticking = false;
      });
      ticking = true;
    }
  });

  // Run once on page load
  updateActiveLink();

  window.addEventListener("scroll", updateActiveLink);
  updateActiveLink();

  productGrid.addEventListener("click", (e) => {
    const addButton = e.target.closest(".add-to-cart-btn");
    if (addButton) {
      const productId = addButton.dataset.id; // The redirect functionality was present in the user-provided code and is maintained.
      window.location.href = `ProductDetailView.php?id=${productId}`;
    }
  });
});
