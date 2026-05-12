import { PRODUCTS, formatPKR } from "./State.js";

export function openProduct(id) {
  const p = PRODUCTS.find((x) => x.id == id);
  if (!p) return;

  document.getElementById("modalTitle").textContent = p.name;
  document.getElementById(
    "modalBrand"
  ).textContent = `${p.brand} • ${p.pack} • ${p.rating}★`;
  document.getElementById("modalDesc").textContent =
    p.desc || "No description available";
  document.getElementById("modalPrice").textContent = formatPKR(p.price);

  const mainImg = document.getElementById("modalMainImg");
  mainImg.src = `Lib/listings/${p.images[0]}`;

  const thumbContainer = document.getElementById("modalThumbs");
  thumbContainer.innerHTML = "";

  p.images.forEach((img) => {
    const t = document.createElement("img");
    t.src = `Lib/listings/${img}`;
    t.className =
      "w-16 h-16 rounded-md cursor-pointer transition hover:border-primary border";
    t.onclick = () => (mainImg.src = t.src);
    thumbContainer.appendChild(t);
  });

  document.getElementById("productModal").classList.add("open");
}
