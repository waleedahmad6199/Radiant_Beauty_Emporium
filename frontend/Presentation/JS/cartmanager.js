// cart.js

// --- Constants and DOM Elements ---
const CART_STORAGE_KEY = "cupidcover_cart";
const API_URL = "cart_api.php"; // PHP endpoint for server-side cart operations

const cartItemList = document.getElementById("cartItemList");
const emptyCartMessage = document.getElementById("emptyCartMessage");
const cartCountElement = document.getElementById("cartCount");
const subtotalElement = document.getElementById("subtotal");
const taxElement = document.getElementById("tax");
const shippingElement = document.getElementById("shipping");
const totalElement = document.getElementById("total");
const itemCountElement = document.getElementById("itemCount");
const checkoutBtn = document.getElementById("checkoutBtn");

const TAX_RATE = 0.05; // 5%
const SHIPPING_FEE = 300; // Fixed PKR shipping fee
const CURRENCY = "PKR";

// ... inside updateTotals(cart) in cart.js
let subtotal = 0;
let totalUnits = 0;

cart.forEach((item) => {
  subtotal += item.price * item.quantity;
  totalUnits += item.quantity;
});

const taxAmount = subtotal * TAX_RATE;
const shipping = subtotal > 0 ? SHIPPING_FEE : 0;
const orderTotal = subtotal + taxAmount + shipping;
// ... UI updates follow

// --- Utility Functions ---

/**
 * Shows a temporary notification message.
 * @param {string} message
 * @param {boolean} isError
 */
function showMessage(message, isError = false) {
  const messageBox = document.getElementById("messageBox");
  const messageText = document.getElementById("messageText");

  messageText.textContent = message;

  // Simple styling based on success/error
  if (isError) {
    messageBox.classList.remove("bg-card");
    messageBox.classList.add("bg-red-800", "border-red-600");
  } else {
    messageBox.classList.remove("bg-red-800", "border-red-600");
    messageBox.classList.add("bg-card");
  }

  messageBox.style.display = "flex";
  setTimeout(() => {
    messageBox.style.display = "none";
  }, 4000);
}

/** Loads cart data from Local Storage. */
function loadCart() {
  const cartJson = localStorage.getItem(CART_STORAGE_KEY);
  return cartJson ? JSON.parse(cartJson) : [];
}

/** Saves cart data to Local Storage. */
function saveCart(cart) {
  localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(cart));
  updateCartUI(cart);
}

// --- Cart Core Logic ---

/**
 * Renders the cart items and updates the summary.
 * @param {Array<Object>} cart - The current array of cart items.
 */
function renderCartItems(cart) {
  cartItemList.innerHTML = "";

  if (cart.length === 0) {
    emptyCartMessage.style.display = "block";
    checkoutBtn.disabled = true;
    checkoutBtn.textContent = "Cart is Empty";
    return;
  }

  emptyCartMessage.style.display = "none";
  checkoutBtn.disabled = false;
  checkoutBtn.innerHTML =
    '<i class="fa-solid fa-credit-card"></i> Proceed to Checkout';

  cart.forEach((item) => {
    const itemTotal = item.price * item.quantity;

    // Use a default image if image_path is missing
    const imagePath = item.image_path || "/path/to/default/image.jpg";

    const itemHtml = `
            <div class="flex items-center justify-between p-4 bg-surface rounded-lg shadow-md border border-border-dark">
                <div class="flex items-center gap-4 flex-grow">
                    <img src="${imagePath}" alt="${
      item.name
    }" class="w-16 h-16 object-cover rounded-md flex-shrink-0 border border-muted/50">
                    <div class="flex-grow">
                        <h4 class="font-semibold text-white">${item.name}</h4>
                        <p class="text-sm text-muted">Price: ${CURRENCY} ${item.price.toFixed(
      2
    )}</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-4 flex-shrink-0">
                    <div class="flex items-center bg-card rounded-md border border-border-dark">
                        <button class="qty-btn p-2 text-accent hover:text-accent-2 transition" onclick="updateQuantity('${
                          item.id
                        }', ${item.quantity - 1})">
                            <i class="fa-solid fa-minus"></i>
                        </button>
                        <input type="number" 
                                class="qty-input w-12 text-center bg-transparent border-x border-border-dark focus:outline-none" 
                                value="${item.quantity}" min="1" 
                                data-product-id="${item.id}"
                                onchange="handleQtyInputChange(this)">
                        <button class="qty-btn p-2 text-accent hover:text-accent-2 transition" onclick="updateQuantity('${
                          item.id
                        }', ${item.quantity + 1})">
                            <i class="fa-solid fa-plus"></i>
                        </button>
                    </div>

                    <p class="font-bold text-lg text-accent-2 w-24 text-right">${CURRENCY} ${itemTotal.toFixed(
      2
    )}</p>

                    <button class="text-red-500 hover:text-red-700 transition duration-300" onclick="removeItem('${
                      item.id
                    }')">
                        <i class="fa-solid fa-trash-alt"></i>
                    </button>
                </div>
            </div>
        `;
    cartItemList.innerHTML += itemHtml;
  });
}

/** Calculates and updates the cart totals in the UI. */
function updateTotals(cart) {
  let subtotal = 0;
  let totalUnits = 0;

  cart.forEach((item) => {
    subtotal += item.price * item.quantity;
    totalUnits += item.quantity;
  });

  const taxAmount = subtotal * TAX_RATE;
  // Shipping is only applied if there are items in the cart
  const shipping = subtotal > 0 ? SHIPPING_FEE : 0;
  const orderTotal = subtotal + taxAmount + shipping;

  subtotalElement.textContent = `${CURRENCY} ${subtotal.toFixed(2)}`;
  taxElement.textContent = `${CURRENCY} ${taxAmount.toFixed(2)}`;
  shippingElement.textContent = `${CURRENCY} ${shipping.toFixed(2)}`;
  totalElement.textContent = `${CURRENCY} ${orderTotal.toFixed(2)}`;

  // Update the header cart count
  cartCountElement.textContent = totalUnits;
  itemCountElement.textContent = totalUnits;
}

/** Main function to update the UI. */
function updateCartUI(cart) {
  renderCartItems(cart);
  updateTotals(cart);
}

// --- Cart Interaction Handlers ---

/**
 * Handles the manual input change for quantity.
 * @param {HTMLInputElement} inputElement
 */
function handleQtyInputChange(inputElement) {
  const productId = inputElement.getAttribute("data-product-id");
  const newQuantity = parseInt(inputElement.value);

  if (isNaN(newQuantity) || newQuantity < 1) {
    // Revert to current quantity if input is invalid
    const cart = loadCart();
    const item = cart.find((i) => i.id === productId);
    inputElement.value = item ? item.quantity : 1;
    return;
  }
  updateQuantity(productId, newQuantity);
}

/**
 * Updates the quantity of a product in the cart.
 * @param {string} productId
 * @param {number} newQuantity
 */
function updateQuantity(productId, newQuantity) {
  let cart = loadCart();
  newQuantity = Math.max(1, newQuantity); // Ensure quantity is at least 1

  const itemIndex = cart.findIndex((item) => item.id === productId);

  if (itemIndex > -1) {
    cart[itemIndex].quantity = newQuantity;
    saveCart(cart);
    showMessage(`${cart[itemIndex].name} quantity updated to ${newQuantity}.`);

    // OPTIONAL: Send update to server (See function below)
    // sendCartUpdateToServer(productId, newQuantity);
  }
}

/**
 * Removes a product from the cart.
 * @param {string} productId
 */
function removeItem(productId) {
  if (!confirm("Are you sure you want to remove this item from your cart?")) {
    return;
  }

  let cart = loadCart();
  const item = cart.find((i) => i.id === productId);

  if (item) {
    cart = cart.filter((item) => item.id !== productId);
    saveCart(cart);
    showMessage(`${item.name} removed from cart.`);

    // OPTIONAL: Send removal to server (See function below)
    // sendCartUpdateToServer(productId, 0);
  }
}

// --- Placeholder/Example Functions for Server Interaction (AJAX) ---

/**
 * Placeholder for sending cart updates to the PHP backend.
 * In a real app, this ensures session cart syncs with client cart.
 * @param {string} productId
 * @param {number} quantity - Use 0 to indicate removal
 */
async function sendCartUpdateToServer(productId, quantity) {
  try {
    const response = await fetch(API_URL, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({
        action: "update_item",
        product_id: productId,
        quantity: quantity,
      }),
    });
    const result = await response.json();

    // Handle server response (e.g., if stock is too low)
    if (result.status === "error") {
      showMessage(`Server Error: ${result.message}`, true);
      // Optionally, reload the cart from the server if client state is wrong
    }
  } catch (error) {
    console.error("Server cart update failed:", error);
    // Show a generic error to the user
  }
}

/** Placeholder for the checkout process. */
checkoutBtn.addEventListener("click", async () => {
  const cart = loadCart();
  if (cart.length === 0) {
    showMessage("Your cart is empty!", true);
    return;
  }

  // 1. Disable button and show loading state
  checkoutBtn.disabled = true;
  checkoutBtn.innerHTML =
    '<i class="fa-solid fa-spinner fa-spin"></i> Processing...';

  // 2. Send current cart contents to the server for final validation and order creation
  try {
    const response = await fetch(API_URL, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({
        action: "checkout",
        cart_items: cart,
        total: parseFloat(
          totalElement.textContent.replace(CURRENCY, "").trim()
        ),
      }),
    });
    const result = await response.json();

    if (result.status === "success") {
      showMessage("Order placed successfully! Redirecting...", false);
      // Clear the client-side cart after successful order
      saveCart([]);
      // 3. Redirect to a confirmation page
      window.location.href =
        "OrderConfirmation.php?order_id=" + result.order_id;
    } else {
      showMessage(`Checkout Failed: ${result.message}`, true);
    }
  } catch (error) {
    showMessage("A network error occurred during checkout.", true);
    console.error("Checkout error:", error);
  } finally {
    // Re-enable button on failure or error
    if (checkoutBtn.disabled) {
      checkoutBtn.disabled = false;
      checkoutBtn.innerHTML =
        '<i class="fa-solid fa-credit-card"></i> Proceed to Checkout';
    }
  }
});

// --- Initialization ---

/**
 * Example function to simulate adding an item from a different page (e.g., index.php).
 * This structure is typically used on 'Add to Cart' buttons across the site.
 */
window.addToCart = function (productId, name, price, imagePath) {
  let cart = loadCart();
  const itemIndex = cart.findIndex((item) => item.id === productId);

  if (itemIndex > -1) {
    cart[itemIndex].quantity += 1;
  } else {
    cart.push({
      id: productId,
      name: name,
      price: price,
      image_path: imagePath,
      quantity: 1,
    });
  }

  saveCart(cart);
  showMessage(`${name} added to cart!`);
};

// Initial load of the cart data when the page loads
document.addEventListener("DOMContentLoaded", () => {
  const initialCart = loadCart();
  updateCartUI(initialCart);
});
