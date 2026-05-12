export async function init() {
  const mainImage = document.getElementById("mainProductImage");
  const thumbContainer = document.getElementById("productThumbnails");
  const year = document.getElementById("year");
  const addToCartButton = document.getElementById("addToCartButton");
  const quantityInput = document.getElementById("productQty");

  if (year) year.textContent = new Date().getFullYear();

  const urlParams = new URLSearchParams(window.location.search);
  const productId = urlParams.get("id");

  if (!productId) {
    console.warn("No product ID in URL");
    return;
  }

  try {
    const response = await fetch(
      `../../Logic/View/fetchProductById.php?id=${encodeURIComponent(
        productId
      )}`
    );
    const data = await response.json();

    if (!data.success || !data.product) throw new Error("Invalid product data");

    const p = data.product;

    // Convert comma-separated images to array
    const images =
      typeof p.images === "string" ? p.images.split(",") : p.images;

    // Populate DOM
    document.getElementById("breadcrumbProductName").textContent = p.name;
    document.getElementById("productTitle").textContent = p.name;
    document.getElementById("productMeta").textContent = `${p.brand} • ${
      p.packSize || ""
    } • ${p.rating}★`;
    document.getElementById("productPrice").textContent = `PKR ${p.price}`;
    document.getElementById("productAvailability").textContent = p.inStock
      ? "In Stock"
      : "Out of Stock";
    document.getElementById("productDescription").textContent = p.description;

    // Images
    if (images && images.length > 0) {
      mainImage.src = images[0];
      thumbContainer.innerHTML = "";
      thumbContainer.classList.remove("hidden");

      images.forEach((src, i) => {
        const img = document.createElement("img");
        img.src = src;
        img.className =
          "thumbnail-image border border-border-dark cursor-pointer";
        img.alt = `Product image ${i + 1}`;
        img.dataset.fullSrc = src;

        img.addEventListener("mouseenter", () => (mainImage.src = src));
        img.addEventListener("click", () => (mainImage.src = src));

        thumbContainer.appendChild(img);
      });
    }

    // Add to Cart functionality
    if (addToCartButton && quantityInput) {
      addToCartButton.addEventListener("click", () => {
        const quantity = parseInt(quantityInput.value) || 1;

        // Get cart from localStorage
        const CART_STORAGE_KEY = "cupidcover_cart";
        let cart = JSON.parse(localStorage.getItem(CART_STORAGE_KEY) || "[]");

        const itemIndex = cart.findIndex((item) => item.id === productId);

        if (itemIndex > -1) {
          // Update quantity if item exists
          cart[itemIndex].quantity += quantity;
        } else {
          // Add new item
          cart.push({
            id: productId,
            name: p.name,
            price: parseFloat(p.price),
            image_path: images && images[0] ? images[0] : "",
            quantity: quantity,
          });
        }

        // Save updated cart
        localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(cart));

        // Update cart count in header
        updateCartCount(cart);

        // Show success message
        showMessage(`${p.name} added to cart!`);
      });
    }
  } catch (err) {
    console.error("Error loading product:", err);
    const titleEl = document.getElementById("productTitle");
    if (titleEl) titleEl.textContent = "Product not found.";
  }
}

// Function to update cart count in header
function updateCartCount(cart) {
  const cartCountElement = document.getElementById("cartCount");
  if (cartCountElement) {
    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    cartCountElement.textContent = totalItems;
  }
}

// Function to show message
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

  setTimeout(() => {
    messageBox.remove();
  }, 3000);
}
