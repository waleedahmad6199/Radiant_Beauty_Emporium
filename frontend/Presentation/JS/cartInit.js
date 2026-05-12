// cartInit.js - module-based cart initialization
export function initCart() {
  const CART_STORAGE_KEY = "cupidcover_cart";
  const cartCountElement = document.getElementById("cartCount");
  if (cartCountElement) {
    const cart = JSON.parse(localStorage.getItem(CART_STORAGE_KEY) || "[]");
    const totalItems = cart.reduce(
      (sum, item) => sum + (item.quantity || 0),
      0
    );
    cartCountElement.textContent = totalItems;
  }
}
