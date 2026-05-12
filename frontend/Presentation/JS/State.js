export let PRODUCTS = [];
let _filteredProducts = [];

export function formatPKR(n) {
  return new Intl.NumberFormat("en-PK", {
    style: "currency",
    currency: "PKR",
    maximumFractionDigits: 0,
  }).format(n);
}

export function setProducts(data) {
  PRODUCTS = (data || []).map((p) => ({
    ...p,
    id: String(p.id || p.product_id || (p.id && String(p.id))),
    price: Number(p.price || 0),
    pack: p.packSize || p.pack || "",
    brand: p.brand || "",
    rating: p.rating ? Number(p.rating) : 0,
    images: [p.image, ...(p.thumbnails || [])].filter(Boolean),
  }));
}

export function setFilteredProducts(list) {
  _filteredProducts = Array.isArray(list) ? list : [];
}

export function getFilteredProducts() {
  return _filteredProducts;
}

// Expose helper to get unique brands/sizes from PRODUCTS
export function getUniqueBrands() {
  return [...new Set(PRODUCTS.map((p) => p.brand).filter(Boolean))].sort();
}

export function getUniqueSizes() {
  return [...new Set(PRODUCTS.map((p) => p.pack).filter(Boolean))].sort(
    (a, b) => {
      const numA = parseInt((a || "").match(/\d+/)) || 0;
      const numB = parseInt((b || "").match(/\d+/)) || 0;
      return numA - numB;
    }
  );
}
