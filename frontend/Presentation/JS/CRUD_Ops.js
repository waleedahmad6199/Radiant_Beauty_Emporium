// admin_products.js (converted to ES module)

export function initAdminProducts() {
  const API_URL = "../../Logic/Model/CRUD_Products.php";

  const formContainer = document.getElementById("productFormContainer");
  const toggleButton = document.getElementById("toggleFormButton");
  const cancelButton = document.getElementById("cancelButton");
  const formTitle = document.getElementById("formTitle");
  const submitButton = document.getElementById("submitProductButton");
  const productForm = document.getElementById("productForm");
  const productTableBody = document.getElementById("productTableBody");
  const actionTypeInput = document.getElementById("action_type");
  const productIdInput = document.getElementById("product_id"); // Hidden ID field
  const idInput = document.getElementById("id_input"); // Visible ID field (for create)

  if (!productTableBody || !productForm) {
    // Not on the admin products page, nothing to init
    return;
  }
  /**
   * Utility to show/hide and reset the product form.
   * @param {boolean} show - Explicitly set visibility (true/false). If null, it toggles.
   */
  function toggleForm(show = null) {
    const isHidden = formContainer.classList.contains("hidden");
    if (show === true || (show === null && isHidden)) {
      formContainer.classList.remove("hidden");
      if (toggleButton)
        toggleButton.innerHTML = '<i class="fa-solid fa-minus"></i> Hide Form';
    } else if (show === false || (show === null && !isHidden)) {
      formContainer.classList.add("hidden");
      if (toggleButton)
        toggleButton.innerHTML =
          '<i class="fa-solid fa-plus"></i> Add New Product';
      resetForm();
    }
  }

  /** Resets the form and sets it for a 'create' operation. */
  function resetForm() {
    productForm.reset();
    if (formTitle) formTitle.textContent = "Create New Product";
    if (submitButton)
      submitButton.innerHTML = '<i class="fa-solid fa-save"></i> Save Product';
    if (actionTypeInput) actionTypeInput.value = "create";
    if (productIdInput) productIdInput.value = "";
    if (idInput) idInput.readOnly = false; // Allow editing ID for a new product
  }

  /** Fetches all products from the server and updates the table. */
  async function fetchProducts() {
    productTableBody.innerHTML =
      '<tr><td colspan="7" class="text-center py-4 text-muted">Loading products...</td></tr>';

    // Read sort controls if present
    const sortByEl = document.getElementById("sort_by");
    const sortOrderEl = document.getElementById("sort_order");
    const sortBy = sortByEl ? sortByEl.value : "name";
    const sortOrder = sortOrderEl ? sortOrderEl.value : "ASC";

    try {
      const response = await fetch(
        `${API_URL}?action=read&sort_by=${encodeURIComponent(
          sortBy
        )}&order=${encodeURIComponent(sortOrder)}`
      );
      const data = await response.json();

      if (data.status === "success") {
        renderTable(data.products);
      } else {
        productTableBody.innerHTML = `<tr><td colspan="7" class="text-center py-4 text-red-500">${
          data.message || "Failed to load products."
        }</td></tr>`;
      }
    } catch (error) {
      console.error("Error fetching products:", error);
      productTableBody.innerHTML =
        '<tr><td colspan="7" class="text-center py-4 text-red-500">Network error. Check console.</td></tr>';
    }
  }

  /** Renders the product data into the HTML table. */
  function renderTable(products) {
    let html = "";
    if (!products || products.length === 0) {
      html =
        '<tr><td colspan="7" class="text-center py-4 text-muted">No products found.</td></tr>';
    } else {
      products.forEach((product) => {
        html += `
                  <tr class="hover:bg-surface/50 transition duration-150">
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-muted">${
                        product.id
                      }</td>
                      <td class="px-6 py-4 font-medium text-white">${
                        product.name
                      }</td>
                      <td class="px-6 py-4 text-muted">${product.brand}</td>
                      <td class="px-6 py-4 text-accent-2">PKR ${parseFloat(
                        product.price
                      ).toLocaleString()}</td>
                      <td class="px-6 py-4 text-${
                        product.stock > 0 ? "green" : "red"
                      }-400">${product.stock}</td>
                      <td class="px-6 py-4 text-yellow-400">${
                        product.rating
                      }★</td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm font-medium flex gap-2">
                          <button onclick="editProduct('${
                            product.id
                          }')" class="text-accent hover:text-accent-2 transition duration-200">
                              <i class="fa-solid fa-edit"></i> Edit
                          </button>
                          <button onclick="deleteProduct('${
                            product.id
                          }')" class="text-red-500 hover:text-red-700 transition duration-200 ml-2">
                              <i class="fa-solid fa-trash"></i> Delete
                          </button>
                      </td>
                  </tr>
              `;
      });
    }
    productTableBody.innerHTML = html;
  }

  /** Populates the form with product data for editing. */
  async function editProduct(id) {
    if (formContainer) toggleForm(true);
    if (formTitle) formTitle.textContent = "Loading Product...";
    if (submitButton)
      submitButton.innerHTML =
        '<i class="fa-solid fa-spinner fa-spin"></i> Loading';

    try {
      const response = await fetch(`${API_URL}?action=read_single&id=${id}`);
      const data = await response.json();

      if (data.status === "success" && data.product) {
        const product = data.product;

        // Populate form fields
        if (productIdInput) productIdInput.value = product.id; // Set hidden field for submission
        if (idInput) {
          idInput.value = product.id; // Set visible ID field
          idInput.readOnly = true; // Prevent changing primary key ID during update
        }
        if (document.getElementById("name"))
          document.getElementById("name").value = product.name;
        if (document.getElementById("brand"))
          document.getElementById("brand").value = product.brand;
        if (document.getElementById("pack_size"))
          document.getElementById("pack_size").value = product.pack_size;
        if (document.getElementById("price"))
          document.getElementById("price").value = parseFloat(product.price);
        if (document.getElementById("stock"))
          document.getElementById("stock").value = parseInt(product.stock);
        if (document.getElementById("rating"))
          document.getElementById("rating").value = parseFloat(product.rating);
        if (document.getElementById("description"))
          document.getElementById("description").value = product.description;
        if (document.getElementById("image_paths"))
          document.getElementById("image_paths").value =
            product.image_paths || "";

        // Update form context
        if (formTitle) formTitle.textContent = "Update Product ID: " + id;
        if (submitButton)
          submitButton.innerHTML =
            '<i class="fa-solid fa-save"></i> Update Product';
        if (actionTypeInput) actionTypeInput.value = "update";

        if (formContainer) formContainer.scrollIntoView({ behavior: "smooth" });
      } else {
        alert(`Error: ${data.message || "Product not found."}`);
        resetForm();
        toggleForm(false);
      }
    } catch (error) {
      console.error("Error fetching product for edit:", error);
      alert("An error occurred while fetching the product data.");
      resetForm();
      toggleForm(false);
    }
  }

  /** Submits the form data for Create or Update. */
  productForm.addEventListener("submit", async (e) => {
    e.preventDefault();

    const formData = new FormData(productForm);
    const data = Object.fromEntries(formData.entries());
    data.action = actionTypeInput ? actionTypeInput.value : "create";

    // Use the visible ID field as the primary ID for the database
    data.id = data.id_input;

    // Show loading state
    if (submitButton) {
      submitButton.disabled = true;
      submitButton.innerHTML = `<i class="fa-solid fa-spinner fa-spin"></i> ${
        data.action === "create" ? "Creating..." : "Updating..."
      }`;
    }

    try {
      const response = await fetch(API_URL, {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
        },
        body: JSON.stringify(data),
      });

      const result = await response.json();

      alert(result.message);

      if (result.status === "success") {
        toggleForm(false); // Hide form and reset
        fetchProducts(); // Refresh the table
      }
    } catch (error) {
      console.error("Submission error:", error);
      alert("An error occurred during submission.");
    } finally {
      if (submitButton) submitButton.disabled = false;
      // The text will be reset by toggleForm(false) on success, or manually on failure
      if (actionTypeInput && actionTypeInput.value === "create") {
        if (submitButton)
          submitButton.innerHTML =
            '<i class="fa-solid fa-save"></i> Save Product';
      } else {
        if (submitButton)
          submitButton.innerHTML =
            '<i class="fa-solid fa-save"></i> Update Product';
      }
    }
  });

  /** Deletes a product. */
  async function deleteProduct(id) {
    if (
      !confirm(
        `Are you sure you want to delete Product ID ${id}? This action cannot be undone and will delete all associated images.`
      )
    ) {
      return;
    }

    try {
      const response = await fetch(API_URL, {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
        },
        body: JSON.stringify({
          action: "delete",
          id: id,
        }),
      });

      const result = await response.json();

      alert(result.message);

      if (result.status === "success") {
        fetchProducts(); // Refresh the table
      }
    } catch (error) {
      console.error("Deletion error:", error);
      alert("An error occurred during deletion.");
    }
  }

  // Event listeners
  if (toggleButton) toggleButton.addEventListener("click", () => toggleForm());
  if (cancelButton)
    cancelButton.addEventListener("click", () => toggleForm(false));

  // Sorting controls
  const applySortButton = document.getElementById("applySortButton");
  if (applySortButton) {
    applySortButton.addEventListener("click", () => fetchProducts());
  }

  // Global functions for button clicks (retain for inline onclick handlers)
  window.editProduct = editProduct;
  window.deleteProduct = deleteProduct;

  // Initial load
  fetchProducts();
}
