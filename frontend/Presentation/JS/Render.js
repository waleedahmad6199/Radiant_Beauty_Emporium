import { formatPKR } from "./State.js";

export function renderProducts(list) {
  const grid = document.getElementById("productGrid");
  grid.innerHTML = "";

  if (!list.length) {
    grid.innerHTML =
      '<p class="text-muted col-span-full text-center py-10">No products found.</p>';
    return;
  }

  list.forEach((p) => {
    const card = document.createElement("article");
    card.className =
      "bg-white p-4 rounded-2xl shadow-sm border border-gray-200 hover:shadow-lg transition flex flex-col h-64"; // <- FIXED HEIGHT

    const img = p.images?.[0]
      ? `../../Lib/listings/${p.images[0]}`
      : "../../Lib/listings/default.png";

    card.innerHTML = `
      <a href="ProductDetailView.php?id=${encodeURIComponent(
        p.id
      )}" class="flex-[3] flex items-center justify-center overflow-hidden rounded-xl">
        <img src="${img}"
          class="w-full h-full object-contain hover:scale-105 transition-transform duration-300"
          alt="${p.name}"
        />
      </a>

      <div class="flex-[2] flex flex-col mt-2">
        <h3 class="text-base font-semibold truncate">${p.name}</h3>
        <p class="text-gray-500 text-sm truncate">${p.brand} • ${p.pack} • ${
      p.rating
    }★</p>

        <div class="flex justify-between items-center mt-auto">
          <div class="font-extrabold text-lg text-primary">${formatPKR(
            p.price
          )}</div>
          <button class="add-to-cart-btn bg-primary text-white px-4 py-1 rounded-full"
            data-id="${p.id}">
            Add
          </button>
        </div>
      </div>
    `;

    grid.appendChild(card);
  });
}
