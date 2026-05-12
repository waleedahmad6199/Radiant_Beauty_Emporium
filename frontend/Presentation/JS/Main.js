import { setProducts, getUniqueBrands, getUniqueSizes } from "./State.js";
import { applyFilters } from "./Filters.js";
import {
  attachPagination,
  setCurrentPage,
  PRODUCTS_PER_PAGE,
} from "./Pagination.js";
import { initCart } from "./cartInit.js";
import { openProduct } from "./Modal.js";
import { clearSearch } from "./clearSearch.js";

// Cache DOM references once
const searchInput = document.getElementById("search");
const searchInputMobile = document.getElementById("search-mobile");
const clearSearchButtonDesktop = document.getElementById("clearSearch-desktop");
const clearSearchButtonMobile = document.getElementById("clearSearch-mobile");
const suggestionsDiv = document.getElementById("suggestions");
const suggestionsDivMobile = document.getElementById("suggestions-mobile");
const filtersContainer = document.getElementById("filters");
const productGrid = document.getElementById("productGrid");
const brandFilter = document.getElementById("brandFilter");
const sizeFilter = document.getElementById("sizeFilter");

/* Initialize filter dropdowns with options */
function initializeFilters() {
  // Populate brand filter
  if (brandFilter) {
    const brands = getUniqueBrands();
    brands.forEach((brand) => {
      const option = document.createElement("option");
      option.value = brand;
      option.textContent = brand;
      brandFilter.appendChild(option);
    });
  }

  // Populate size filter
  if (sizeFilter) {
    const sizes = getUniqueSizes();
    sizes.forEach((size) => {
      const option = document.createElement("option");
      option.value = size;
      option.textContent = size;
      sizeFilter.appendChild(option);
    });
  }
}

/* Load & display product data */
export function loadAndDisplayProducts() {
  // First render based on currently set products in State
  applyFilters();
}

/* Initialize App */
export function init(productData) {
  setProducts(productData || []);

  // Initialize filter dropdowns
  initializeFilters();
  // Setup pagination (reapply filters when page changes)
  attachPagination(() => applyFilters());

  // Setup cart system
  initCart();

  // If filters exist (brand, size etc.)
  if (filtersContainer) {
    filtersContainer.addEventListener("change", (event) => {
      if (event.target.tagName === "SELECT") {
        setCurrentPage(1);
        applyFilters();
      }
    });
  }

  // Global filtering + live search
  document.addEventListener("input", (e) => {
    if (
      e.target.id === "search" ||
      e.target.id === "brandFilter" ||
      e.target.id === "sizeFilter"
    ) {
      setCurrentPage(1);
      applyFilters();
    }
  });

  // Sorting dropdown change
  document.addEventListener("change", (e) => {
    if (e.target.id === "sortBy") {
      applyFilters();
    }
  });

  // Product click events (open modal/view)
  if (productGrid) {
    productGrid.addEventListener("click", (e) => {
      const btn = e.target.closest(
        ".add-to-cart-btn, a[href*='ProductDetailView.php']"
      );
      if (btn && btn.dataset?.id) {
        if (typeof openProduct === "function") {
          openProduct(btn.dataset.id);
        } else {
          window.location.href = `ProductDetailView.php?id=${btn.dataset.id}`;
        }
      }
    });
  }

  // Toggle "clear search" button visibility
  const toggleClearButton = (input, button) => {
    if (!button || !input) return;
    button.style.display = input.value.length > 0 ? "block" : "none";
  };

  // Setup desktop search clear
  if (searchInput && clearSearchButtonDesktop) {
    searchInput.addEventListener("input", () =>
      toggleClearButton(searchInput, clearSearchButtonDesktop)
    );
    toggleClearButton(searchInput, clearSearchButtonDesktop);

    clearSearchButtonDesktop.addEventListener("click", () =>
      clearSearch(
        searchInput,
        clearSearchButtonDesktop,
        suggestionsDiv,
        applyFilters,
        setCurrentPage
      )
    );
  }

  // Setup mobile search clear
  if (searchInputMobile && clearSearchButtonMobile) {
    searchInputMobile.addEventListener("input", () =>
      toggleClearButton(searchInputMobile, clearSearchButtonMobile)
    );
    toggleClearButton(searchInputMobile, clearSearchButtonMobile);

    clearSearchButtonMobile.addEventListener("click", () =>
      clearSearch(
        searchInputMobile,
        clearSearchButtonMobile,
        suggestionsDivMobile,
        applyFilters,
        setCurrentPage
      )
    );
  }

  // Initial render
  loadAndDisplayProducts();
}
