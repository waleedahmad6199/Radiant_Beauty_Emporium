<?php
// PHP logic from the original Cart.php file - MUST BE RETAINED
// Any necessary PHP includes or initializations for the cart data go here.
// e.g., session_start(); include 'db_connection.php'; 

// 1. Define the current page for the header component to highlight the active link
$currentPage = 'Cart';

// 2. Include the shared header file (includes <html>, <head>, <body>, and the navigation/search bar)
include './header.php';
?>

<!-- Custom styles and message box element for this page, placed inside <body>, after header.php -->
<!-- These styles are specific to the cart page UI elements and are not in header.php -->
<style>
    /* Keep CSS utilities identical to preserve existing class dependencies */
    .message-box {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 1000;
        display: none;
    }

    /* Hide default number input arrows */
    .qty-input::-webkit-outer-spin-button,
    .qty-input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .qty-input {
        appearance: textfield;
        -moz-appearance: textfield;
    }
</style>

<!-- Message Box UI - retained as it is specific to handling cart errors/messages -->
<div id="messageBox" class="message-box bg-card text-white p-4 rounded-xl shadow-xl-dark border border-border-dark flex items-center gap-2 transition duration-300">
    <p id="messageText"></p>
    <button onclick="document.getElementById('messageBox').style.display='none';" class="text-muted hover:text-secondary transition duration-300 ml-2 text-xl leading-none">
        <i class="fa-solid fa-times"></i>
    </button>
</div>

<!-- Main content starts here, continuing inside the <div id="app"> started in header.php -->

<main class="flex-grow">
    <div class="max-w-7xl mx-auto px-4 py-12 sm:px-6 lg:px-8">
        <div class="bg-card p-6 md:p-12 rounded-xl shadow-xl-dark border border-border-dark">

            <h2 class="text-4xl font-extrabold mb-2 text-transparent bg-clip-text bg-gradient-to-r from-accent to-accent-2">
                <i class="fa-solid fa-bag-shopping mr-3 opacity-70"></i> Your Shopping Bag
            </h2>
            <p class="text-muted mb-10 text-lg">Indulge in your selections. Review items before checkout.</p>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

                <div class="lg:col-span-2">
                    <h3 class="text-2xl font-bold mb-6 border-b border-border-dark pb-3 text-white">Products in Bag</h3>

                    <div class="flex flex-col gap-6" id="cartItemList">
                        <div class="text-center text-muted p-8 text-lg" id="emptyCartMessage" style="display: none;">
                            Your bag is empty. Explore our luxury collection!
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-1">
                    <div class="bg-surface p-6 rounded-lg shadow-inner-dark border border-border-dark sticky top-28">
                        <h3 class="text-2xl font-bold mb-5 text-accent border-b border-border-dark pb-3">Order Summary</h3>

                        <div class="flex flex-col gap-3">
                            <div class="flex justify-between text-lg text-muted">
                                <span>Subtotal:</span>
                                <span id="subtotal" class="font-semibold text-white">PKR 0</span>
                            </div>

                            <div class="flex justify-between text-lg text-muted">
                                <span>Item Count:</span>
                                <span id="itemCount" class="font-semibold text-white">0 units</span>
                            </div>

                            <div class="flex justify-between text-lg text-muted">
                                <span>Shipping:</span>
                                <span id="shipping" class="font-semibold text-white">PKR 300</span>
                            </div>

                            <div class="flex justify-between text-lg text-green-500 font-semibold">
                                <span>Loyalty Discount (10%):</span>
                                <span id="discount">-PKR 0</span>
                            </div>

                            <div class="flex justify-between text-lg text-muted">
                                <span>Tax (5%):</span>
                                <span id="tax" class="font-semibold text-white">PKR 0</span>
                            </div>

                            <div class="flex justify-between py-4 mt-3 text-3xl font-extrabold border-t-2 border-accent/50 text-transparent bg-clip-text bg-gradient-to-r from-accent to-accent-2">
                                <span>Grand Total:</span>
                                <span id="total">PKR 0</span>
                            </div>

                            <div class="mt-8">
                                <button id="checkoutBtn" class="flex items-center justify-center gap-2 w-full p-4 rounded-full font-bold text-lg text-black bg-gradient-to-br from-accent to-accent-2 hover:opacity-90 hover:shadow-2xl hover:shadow-accent-2/30 transition duration-300 tracking-wider">
                                    <i class="fa-solid fa-basket-shopping"></i> Complete Purchase
                                </button>
                            </div>

                            <p class="text-xs text-center text-muted mt-3">Discreet packaging & secure payment processing.</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</main>

<script type="module">
    // Preserve the necessary JavaScript imports and initialization calls
    import {
        initCart
    } from '../JS/cartInit.js';
    import {
        init as initCartPage
    } from '../JS/cart.js';

    initCart();
    initCartPage();
</script>

<?php
// Include the shared footer file (which handles the closing </div>, </body>, and </html> tags)
include './footer.php';
?>