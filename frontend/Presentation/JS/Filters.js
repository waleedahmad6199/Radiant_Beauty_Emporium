import { PRODUCTS, setFilteredProducts } from "./State.js";
import { renderProducts } from "./Render.js";

// ✅ Cache DOM elements ONCE (no repeated lookups)
const brandFilter = document.getElementById("brandFilter");
const sizeFilter = document.getElementById("sizeFilter");
const sortBy = document.getElementById("sortBy");
const searchInput = document.getElementById("search");

/**
 * Apply filters efficiently in one pass.
 */
export function applyFilters() {
  let list = PRODUCTS;

  // ✅ Normalize search query once
  const query = searchInput?.value.trim().toLowerCase() || "";
  const brand = brandFilter?.value || "";
  const size = sizeFilter?.value || "";
  const sort = sortBy?.value || "";

  // ✅ Single-pass filtering
  list = list.filter((p) => {
    if (brand && p.brand !== brand) return false;
    if (size && p.pack !== size) return false;
    if (query) {
      const nameMatch = p.name?.toLowerCase().includes(query);
      const brandMatch = p.brand?.toLowerCase().includes(query);
      if (!nameMatch && !brandMatch) return false;
    }
    return true;
  });

  // ✅ Sorting (if selected)
  switch (sort) {
    case "price-asc":
      list = [...list].sort((a, b) => a.price - b.price);
      break;
    case "price-desc":
      list = [...list].sort((a, b) => b.price - a.price);
      break;
    case "rating":
      list = [...list].sort((a, b) => b.rating - a.rating);
      break;
  }

  // ✅ Store and render once
  setFilteredProducts(list);
  renderProducts(list);
}
