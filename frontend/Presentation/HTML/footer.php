<?php
// footer.php - Reusable Footer Component for Radiant Beauty Emporium
// Note: This component is designed to be included immediately before </body> in your main page file.
?>

<footer class="mt-16 p-10 border-t border-border text-sm text-muted">
    <div class="max-w-6xl mx-auto px-4">

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-10 text-left">

            <div>
                <h3 class="text-lg font-semibold text-foreground mb-3 font-serif">Radiant Beauty Emporium</h3>
                <p class="text-muted-foreground leading-relaxed">
                    Pure skincare and luxury essentials delivered across Pakistan.<br>
                    Embrace your natural, confident glow.
                </p>
            </div>

            <div>
                <h4 class="text-foreground font-semibold mb-3">Quick Links</h4>
                <ul class="space-y-2">
                    <li><a href="About.php" class="hover:text-foreground transition">Our Story</a></li>
                    <li><a href="index.php#productCatalog" class="hover:text-foreground transition">Skincare</a></li>
                    <li><a href="Contact.php" class="hover:text-foreground transition">Consultation</a></li>
                    <li><a href="#" class="hover:text-foreground transition">Refund Policy</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-foreground font-semibold mb-3">Get in Touch</h4>
                <ul class="space-y-2">
                    <li>Email: <a href="mailto:contact@radiantbeauty.com" class="hover:text-foreground">contact@radiantbeauty.com</a></li>
                    <li>Phone: <a href="tel:+923000000000" class="hover:text-foreground">+92 300 0000000</a></li>
                    <li>Location: Pakistan</li>
                </ul>
            </div>

            <div>
                <h4 class="text-foreground font-semibold mb-3">Follow The Glow</h4>
                <ul class="space-y-2">
                    <li><a href="https://instagram.com/radiantbeauty" target="_blank" class="hover:text-foreground">Instagram</a></li>
                    <li><a href="https://facebook.com/radiantbeauty" target="_blank" class="hover:text-foreground">Facebook</a></li>
                    <li><a href="https://tiktok.com/@radiantbeauty" target="_blank" class="hover:text-foreground">TikTok</a></li>
                </ul>
            </div>

        </div>

        <div class="mt-10 py-4 border-t border-border text-center text-xs text-muted-foreground">
            © <span id="year"></span> Radiant Beauty Emporium — All rights reserved.
        </div>

    </div>
</footer>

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

<script>
    document.getElementById('year').textContent = new Date().getFullYear();
</script>
</body>

</html>