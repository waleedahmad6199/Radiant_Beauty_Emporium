<?php
// Presentation/Pages/Contact.php
// PHP code retained exactly as is to preserve functionality hooks

// 1. Define the current page for the header component to highlight the active link
$currentPage = 'Consultation';

// 2. Include the shared header file (Adjust path to where you saved header.php)
include './header.php';
?>

<main class="flex-grow">
    <section class="bg-surface py-16 md:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl sm:text-5xl font-extrabold text-center uppercase tracking-wider mb-3 text-transparent bg-clip-text bg-gradient-to-r from-accent to-accent-2">
                Client Care & Consultation
            </h1>
            <p class="text-center text-muted mb-12 text-lg">We are here to help you achieve your radiant glow.</p>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

                <div class="lg:col-span-1 bg-card p-8 rounded-xl shadow-xl-dark border border-border-dark h-fit">
                    <h3 class="text-2xl text-white font-semibold mb-6 border-b border-border-dark pb-3">Connect With Us</h3>

                    <div class="flex items-start mb-6">
                        <i class="fa-solid fa-headset text-accent-2 text-2xl mt-1 mr-4"></i>
                        <div>
                            <strong class="block text-lg text-white mb-1">Customer Support Line</strong>
                            <a href="tel:+923001234567" class="text-muted hover:text-accent-2 transition duration-300">+92 300 1234567</a>
                        </div>
                    </div>

                    <div class="flex items-start mb-6">
                        <i class="fa-solid fa-envelope-open-text text-accent-2 text-2xl mt-1 mr-4"></i>
                        <div>
                            <strong class="block text-lg text-white mb-1">Email Inquiry</strong>
                            <a href="mailto:care@radiantbeauty.pk" class="text-muted hover:text-accent-2 transition duration-300">care@radiantbeauty.pk</a>
                        </div>
                    </div>

                    <div class="flex items-start mb-6">
                        <i class="fa-solid fa-store-alt text-accent-2 text-2xl mt-1 mr-4"></i>
                        <div>
                            <strong class="block text-lg text-white mb-1">Studio Address</strong>
                            <p class="text-muted leading-relaxed">Luxury Distribution Suite,<br> F-8, Islamabad, Pakistan</p>
                        </div>
                    </div>

                    <!-- The Google Map section has been successfully removed here -->

                </div>

                <div class="lg:col-span-2 bg-card p-8 rounded-xl shadow-xl-dark border border-border-dark">
                    <h2 class="text-3xl font-bold text-accent mb-8 border-b border-border-dark pb-3">Request a Consultation</h2>

                    <form action="#" method="POST">
                        <div class="mb-5">
                            <label for="name" class="block mb-2 text-muted text-sm">Your Name</label>
                            <input type="text" id="name" name="name" required
                                class="w-full p-3.5 border border-border-dark rounded-lg bg-surface text-white text-base focus:border-accent focus:ring-accent/5 transition duration-300 outline-none placeholder-muted">
                        </div>

                        <div class="mb-5">
                            <label for="email" class="block mb-2 text-muted text-sm">Your Email</label>
                            <input type="email" id="email" name="email" required
                                class="w-full p-3.5 border border-border-dark rounded-lg bg-surface text-white text-base focus:border-accent focus:ring-accent/5 transition duration-300 outline-none placeholder-muted">
                        </div>

                        <div class="mb-6">
                            <label for="message" class="block mb-2 text-muted text-sm">Your Inquiry (e.g., product advice, order tracking)</label>
                            <textarea id="message" name="message" rows="5" required
                                class="w-full p-3.5 border border-border-dark rounded-lg bg-surface text-white text-base focus:border-accent focus:ring-accent/5 transition duration-300 outline-none resize-y placeholder-muted"></textarea>
                        </div>

                        <button type="submit" class="w-full p-4 border-none rounded-xl bg-gradient-to-br from-accent to-accent-2 text-black text-lg font-bold cursor-pointer hover:opacity-90 transition duration-300">
                            <i class="fa-solid fa-paper-plane mr-2"></i> Submit Inquiry
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
// Include the shared footer file (which handles the closing </div>, </body>, and </html> tags)
include './footer.php';
?>