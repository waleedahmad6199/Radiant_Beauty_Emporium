// Pagination module for ES module usage.
import { getFilteredProducts } from "./State.js";

export const PRODUCTS_PER_PAGE = 10;

const paginationBar = document.getElementById("paginationBar");
const pageNumbersContainer = document.getElementById("pageNumbers");

let currentPage = 1;

export function getCurrentPage() {
  return currentPage;
}

export function setCurrentPage(n) {
  currentPage = Math.max(1, Number(n) || 1);
  renderPagination();
}

export function updatePaginationDisplay() {
  renderPagination();
}

function renderPagination() {
  const filtered = getFilteredProducts();
  if (!Array.isArray(filtered)) {
    if (paginationBar) paginationBar.style.display = "none";
    return;
  }

  const totalProducts = filtered.length;
  const totalPages = Math.max(1, Math.ceil(totalProducts / PRODUCTS_PER_PAGE));

  if (!paginationBar) return;

  if (totalPages <= 1) {
    paginationBar.style.display = "none";
    return;
  }
  paginationBar.style.display = "flex";

  if (pageNumbersContainer) pageNumbersContainer.innerHTML = "";

  const maxVisiblePages = 5;
  let startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
  let endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);
  if (endPage - startPage + 1 < maxVisiblePages) {
    startPage = Math.max(1, endPage - maxVisiblePages + 1);
  }

  for (let i = startPage; i <= endPage; i++) {
    const button = document.createElement("button");
    button.textContent = i;
    button.dataset.page = i;
    button.className =
      "page-button p-3 w-10 h-10 flex items-center justify-center rounded-lg text-sm transition duration-200 shadow-md mx-1";
    if (i === currentPage)
      button.classList.add("bg-indigo-600", "text-white", "font-semibold");
    else
      button.classList.add("bg-gray-200", "text-gray-700", "hover:bg-gray-300");
    pageNumbersContainer && pageNumbersContainer.appendChild(button);
  }

  const prevButton = document.getElementById("prevPage");
  const nextButton = document.getElementById("nextPage");
  if (prevButton) prevButton.disabled = currentPage === 1;
  if (nextButton) nextButton.disabled = currentPage === totalPages;
}

export function attachPagination(applyFiltersCallback) {
  if (!paginationBar) {
    console.error("Pagination bar element (#paginationBar) not found.");
    return;
  }

  paginationBar.addEventListener("click", (e) => {
    const target = e.target.closest(
      '[id="prevPage"], [id="nextPage"], [data-page]'
    );
    if (!target || target.disabled) return;

    const filtered = getFilteredProducts();
    const totalPages = Math.max(
      1,
      Math.ceil(filtered.length / PRODUCTS_PER_PAGE)
    );
    let newPage = currentPage;

    if (target.id === "prevPage") newPage = currentPage - 1;
    else if (target.id === "nextPage") newPage = currentPage + 1;
    else if (target.dataset.page) newPage = Number(target.dataset.page);

    if (isNaN(newPage)) return;
    if (newPage >= 1 && newPage <= totalPages && newPage !== currentPage) {
      currentPage = newPage;
      if (typeof applyFiltersCallback === "function") applyFiltersCallback();
      const catalog = document.getElementById("productCatalog");
      if (catalog) catalog.scrollIntoView({ behavior: "smooth" });
    }
  });

  renderPagination();
}
