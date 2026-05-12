export function clearSearch(
  searchInput,
  clearBtn,
  suggestionsDiv,
  applyFilters,
  setCurrentPage
) {
  searchInput.value = "";
  clearBtn.style.display = "none";
  suggestionsDiv.style.display = "none";

  if (typeof setCurrentPage === "function") {
    setCurrentPage(1);
  }

  applyFilters();
}
