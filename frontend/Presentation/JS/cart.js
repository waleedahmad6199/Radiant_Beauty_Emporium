// Constants
const CART_STORAGE_KEY = "cupidcover_cart";
const DELIVERY_CHARGE = 300;
const TAX_RATE = 0.05; // 5%
const DISCOUNT_RATE = 0.1; // 10%
const CURRENCY = "PKR";

// DOM Elements
const cartItemList = document.getElementById("cartItemList");
const emptyCartMessage = document.getElementById("emptyCartMessage");
const subtotalElement = document.getElementById("subtotal");
const itemCountElement = document.getElementById("itemCount");
const taxElement = document.getElementById("tax");
const shippingElement = document.getElementById("shipping");
const discountElement = document.getElementById("discount");
const totalElement = document.getElementById("total");
const checkoutBtn = document.getElementById("checkoutBtn");

// Load and display cart
function loadCart() {
  const cartJson = localStorage.getItem(CART_STORAGE_KEY);
  return cartJson ? JSON.parse(cartJson) : [];
}

// Save cart
function saveCart(cart) {
  localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(cart));
  updateCartUI(cart);
}

// Format currency
function formatCurrency(amount) {
  return `${CURRENCY} ${amount.toFixed(2)}`;
}

// Calculate totals
function calculateTotals(cart) {
  const subtotal = cart.reduce(
    (sum, item) => sum + item.price * item.quantity,
    0
  );
  const totalUnits = cart.reduce((sum, item) => sum + item.quantity, 0);
  const discount = subtotal * DISCOUNT_RATE;
  const afterDiscount = subtotal - discount;
  const tax = afterDiscount * TAX_RATE;
  const shipping = cart.length > 0 ? DELIVERY_CHARGE : 0;
  const total = afterDiscount + tax + shipping;

  return {
    subtotal,
    totalUnits,
    discount,
    tax,
    shipping,
    total,
  };
}

// Update cart UI
function updateCartUI(cart) {
  if (cart.length === 0) {
    cartItemList.innerHTML = "";
    emptyCartMessage.style.display = "block";
    checkoutBtn.disabled = true;
    checkoutBtn.innerHTML =
      '<i class="fa-solid fa-shopping-cart"></i> Cart is Empty';
  } else {
    emptyCartMessage.style.display = "none";
    renderCartItems(cart);
    checkoutBtn.disabled = false;
    checkoutBtn.innerHTML =
      '<i class="fa-solid fa-credit-card"></i> Proceed to Checkout';
  }

  const totals = calculateTotals(cart);

  // Update summary elements
  subtotalElement.textContent = formatCurrency(totals.subtotal);
  itemCountElement.textContent = `${totals.totalUnits} units`;
  discountElement.textContent = `-${formatCurrency(totals.discount)}`;
  taxElement.textContent = formatCurrency(totals.tax);
  shippingElement.textContent = formatCurrency(totals.shipping);
  totalElement.textContent = formatCurrency(totals.total);

  // Update cart count in header
  const cartCountElement = document.getElementById("cartCount");
  if (cartCountElement) {
    cartCountElement.textContent = totals.totalUnits;
  }
}

// Render cart items
function renderCartItems(cart) {
  cartItemList.innerHTML = cart
    .map(
      (item) => `
        <div class="bg-surface p-4 rounded-xl border border-border-dark flex flex-wrap gap-4 items-center">
            <!-- Product Image -->
            <div class="w-20 h-20 flex-shrink-0">
                <img src="${item.image_path}" alt="${item.name}" 
                     class="w-full h-full object-cover rounded-lg border border-border-dark">
            </div>
            
            <!-- Product Details -->
            <div class="flex-grow min-w-[200px]">
                <h4 class="font-semibold text-lg mb-1">${item.name}</h4>
                <p class="text-muted text-sm">Unit Price: ${formatCurrency(
                  item.price
                )}</p>
            </div>
            
            <!-- Quantity Controls -->
            <div class="flex items-center gap-2">
                <button onclick="updateQuantity('${item.id}', ${
        item.quantity - 1
      })" 
                        class="w-8 h-8 flex items-center justify-center rounded-lg bg-card border border-border-dark text-accent hover:text-accent-2 transition">
                    <i class="fa-solid fa-minus"></i>
                </button>
                
                <input type="number" value="${item.quantity}" min="1" 
                       onchange="handleQuantityInput(this, '${item.id}')"
                       class="w-16 p-2 text-center bg-card border border-border-dark rounded-lg focus:outline-none focus:border-accent">
                
                <button onclick="updateQuantity('${item.id}', ${
        item.quantity + 1
      })"
                        class="w-8 h-8 flex items-center justify-center rounded-lg bg-card border border-border-dark text-accent hover:text-accent-2 transition">
                    <i class="fa-solid fa-plus"></i>
                </button>
            </div>
            
            <!-- Item Total -->
            <div class="flex items-center gap-4">
                <span class="font-bold text-lg text-accent-2">
                    ${formatCurrency(item.price * item.quantity)}
                </span>
                
                <button onclick="removeItem('${item.id}')"
                        class="text-red-500 hover:text-red-700 transition p-2">
                    <i class="fa-solid fa-trash"></i>
                </button>
            </div>
        </div>
    `
    )
    .join("");
}

// Handle quantity input
function handleQuantityInput(input, productId) {
  const newQuantity = parseInt(input.value) || 1;
  updateQuantity(productId, newQuantity);
}

// Update quantity
function updateQuantity(productId, newQuantity) {
  if (newQuantity < 1) return;

  let cart = loadCart();
  const itemIndex = cart.findIndex((item) => item.id === productId);

  if (itemIndex > -1) {
    cart[itemIndex].quantity = newQuantity;
    saveCart(cart);
    showMessage(`Quantity updated for ${cart[itemIndex].name}`);
  }
}

// Remove item
function removeItem(productId) {
  if (!confirm("Are you sure you want to remove this item from your cart?"))
    return;

  let cart = loadCart();
  const itemIndex = cart.findIndex((item) => item.id === productId);

  if (itemIndex > -1) {
    const item = cart[itemIndex];
    cart.splice(itemIndex, 1);
    saveCart(cart);
    showMessage(`${item.name} removed from cart`);
  }
}

// Show message
function showMessage(message, isError = false) {
  const messageBox = document.createElement("div");
  messageBox.className = `fixed top-5 right-5 z-50 p-4 rounded-xl shadow-xl-dark border ${
    isError ? "bg-red-800 border-red-600" : "bg-card border-border-dark"
  } text-white flex items-center gap-2`;
  messageBox.innerHTML = `
        <p>${message}</p>
        <button onclick="this.parentElement.remove()" class="text-muted hover:text-accent-2 transition duration-300 ml-2 text-xl leading-none">
            <i class="fa-solid fa-times"></i>
        </button>
    `;
  document.body.appendChild(messageBox);

  setTimeout(() => messageBox.remove(), 3000);
}

export function init() {
  const cart = loadCart();
  updateCartUI(cart);

  // Expose helpers to global scope so inline onclick attributes keep working
  window.updateQuantity = updateQuantity;
  window.removeItem = removeItem;
  window.handleQuantityInput = handleQuantityInput;
  window.showMessage = showMessage;

  // Setup checkout button
  if (checkoutBtn) {
    checkoutBtn.addEventListener("click", async () => {
      const cart = loadCart();
      if (cart.length === 0) {
        showMessage("Your cart is empty!", true);
        return;
      }

      try {
        const totals = calculateTotals(cart);
        const response = await fetch("../../Logic/View/fetchCart.php", {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
          },
          body: JSON.stringify({
            action: "checkout",
            cart_items: cart,
            total: totals.total,
          }),
        });

        const result = await response.json();

        if (result.status === "success") {
          showMessage("Order placed successfully! Redirecting...");
          localStorage.removeItem(CART_STORAGE_KEY);
          setTimeout(() => {
            window.location.href = `OrderConfirmation.php?order_id=${result.order_id}`;
          }, 1500);
        } else {
          showMessage(result.message || "Checkout failed", true);
        }
      } catch (error) {
        console.error("Checkout error:", error);
        showMessage("An error occurred during checkout", true);
      }
    });
  }
}
