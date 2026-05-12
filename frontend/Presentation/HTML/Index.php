<?php
ob_start();
// Define the current page for the header include to set the active link
$currentPage = 'Home'; // Set this to 'Home' for the index page
// Include the shared header file (adjust path as necessary)
include './header.php';

$products = include '../../Logic/View/FetchProducts.php';
?>

<!doctype html>
<html lang="en">

<section id="hero-content" class="w-full bg-surface shadow-lg min-h-[60vh] md:min-h-[70vh] flex flex-col">
  <div class=" relative max-w-7xl w-full mx-auto flex-grow flex items-center px-4 py-16 sm:px-6 lg:px-8">
    <div class="w-full md:w-1/2 lg:w-2/3 text-center md:text-left">
      <h2 class="text-5xl sm:text-6xl lg:text-8xl font-bold text-primary font-serif drop-shadow-lg">
        Radiant Beauty
      </h2>
      <p class="text-lg sm:text-xl md:text-2xl text-muted mt-4 font-sans uppercase tracking-widest">
        Pure. Ethical. Effective.
      </p>
      <a href="#productCatalog"
        class="mt-10 inline-block px-8 py-3 bg-gradient-to-br from-primary to-primary-hover text-background font-bold text-lg rounded-lg shadow-lg hover:opacity-90 transition-all duration-300 ease-in-out font-serif active:scale-90">
        Shop Skincare Essentials
      </a>
    </div>
  </div>
</section>

<main class="max-w-7xl mx-auto px-4 py-8">
  <section id="productCatalog"
    class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4 pt-8">
    <div class="flex flex-wrap gap-4" id="filters">
      <select id="brandFilter"
        class="p-2 border border-border rounded-lg bg-surface text-foreground text-sm focus:border-primary focus:ring-1 focus:ring-primary select">
        <option value="">All Brands</option>
      </select>
      <select id="sizeFilter"
        class="p-2 border border-border rounded-lg bg-surface text-foreground text-sm focus:border-primary focus:ring-1 focus:ring-primary select">
        <option value="">All Volumes / Sizes</option>
      </select>
      <select id="sortBy"
        class="p-2 border border-border rounded-lg bg-surface text-foreground text-sm focus:border-primary focus:ring-1 focus:ring-primary select">
        <option value="featured">Featured Essentials</option>
        <option value="price-asc">Price: Low → High</option>
        <option value="price-desc">Price: High → Low</option>
        <option value="rating">Top Rated</option>
      </select>
    </div>

    <small id="resultsMeta" class="text-muted text-sm"></small>
  </section>

  <section id="catalog">
    <section id="productCatalogGrid" class="py-12">
      <div class="container mx-auto px-6">
        <div id="productGrid" class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4"></div>
      </div>
    </section>

    <div id="paginationBar" class="flex justify-center items-center gap-2 mt-8 py-4">
      <button id="prevPage"
        class="p-3 bg-surface border border-border rounded-lg text-muted hover:bg-background hover:text-primary transition duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
        aria-label="Previous page">
        <i class="fa-solid fa-arrow-left"></i>
      </button>

      <div id="pageNumbers" class="flex gap-2">
        <button
          class="page-button p-3 w-10 h-10 flex items-center justify-center rounded-lg text-sm bg-primary text-background font-semibold font-serif"
          data-page="1">1</button>
        <button
          class="page-button p-3 w-10 h-10 flex items-center justify-center rounded-lg text-sm bg-surface border border-border text-foreground hover:text-primary transition duration-200"
          data-page="2">2</button>
        <button
          class="page-button p-3 w-10 h-10 flex items-center justify-center rounded-lg text-sm bg-surface border border-border text-foreground hover:text-primary transition duration-200"
          data-page="3">3</button>
      </div>

      <button id="nextPage"
        class="p-3 bg-surface border border-border rounded-lg text-muted hover:bg-background hover:text-primary transition duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
        aria-label="Next page">
        <i class="fa-solid fa-arrow-right"></i>
      </button>
    </div>
  </section>

</main>
</div>

<section
  class="fixed inset-0 bg-black/70 z-50 flex items-center justify-center p-4 opacity-0 pointer-events-none transition-opacity duration-300"
  id="productModal" aria-hidden="true">
  <div
    class="bg-surface rounded-xl shadow-glam-dark flex flex-col lg:flex-row max-w-4xl w-full p-6 lg:p-8 transform scale-95 transition-transform duration-300 modal-card">
    <div class="w-full lg:w-1/2 flex flex-col gap-4 mb-6 lg:mb-0 lg:pr-6 modal-left">
      <div class="aspect-w-1 aspect-h-1 overflow-hidden rounded-lg bg-background card-img">
        <img id="modalMainImg" alt="Product" class="w-full h-full object-contain" />
      </div>
      <div class="flex gap-2 overflow-x-auto p-1 thumbs" id="modalThumbs"></div>
    </div>

    <div class="w-full lg:w-1/2 flex flex-col modal-right">
      <div class="flex justify-between items-start">
        <h2 id="modalTitle" class="text-3xl font-bold text-primary font-serif">Skincare Essential</h2>
        <button class="text-2xl text-muted hover:text-secondary transition duration-300 ml-4 close-x"
          id="modalClose">✕</button>
      </div>
      <p id="modalBrand" class="text-muted mt-1.5 text-sm">Brand</p>
      <h3 id="modalPrice" class="text-3xl font-extrabold mt-3 text-primary">PKR 0</h3>
      <p id="modalDesc" class="text-muted mt-3 leading-relaxed"></p>

      <div class="flex gap-3 items-center mt-4">
        <label for="qty" class="font-medium text-lg">Qty</label>
        <input id="qty" type="number" min="1" value="1"
          class="w-20 p-2 border border-border rounded-lg bg-background text-foreground focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
        <button id="addToCartModal"
          class="bg-gradient-to-br from-primary to-secondary text-background px-6 py-2 rounded-lg font-bold hover:opacity-90 transition duration-300 flex-grow add font-serif">
          Add to Bag
        </button>
      </div>
    </div>
  </div>
</section>

</section>

</main>
</div>

<?php
include './footer.php';
?>

<script type="module">
  import {
    init
  } from '../JS/Main.js';
  import {
    initNav
  } from '../JS/nav.js';
  const productData = <?php echo json_encode($products ?? []); ?>;
  // set year text and bootstrap app
  // document.getElementById('year').textContent = new Date().getFullYear(); // MOVED TO FOOTER.PHP
  init(productData);
  // initialize navbar active handling
  initNav();
</script>


</body>

</html>
<?php
ob_end_flush();
?>