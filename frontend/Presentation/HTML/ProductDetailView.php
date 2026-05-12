<?php
// Presentation/Pages/Product.php

include '../../Logic/View/FetchProductById.php'; // Handles DB connection and product retrieval

$defaultImage = "https://placehold.co/400x400/121A1E/CCCCCC?text=Default+View";
$placeholderThumbs = [
    "https://placehold.co/400x400/36454F/FFFFFF?text=View+1",
    "https://placehold.co/400x400/36454F/FFFFFF?text=View+2",
    "https://placehold.co/400x400/36454F/FFFFFF?text=View+3",
];
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?php echo $product ? htmlspecialchars($product['name']) : 'Product Not Found'; ?> - CupidCover</title>
    <link rel="icon" type="image/png" href="../../Lib/icons/favicon.png" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../CSS/main.css">
    <style>
        #productImagesWrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
        }

        #productThumbnails {
            display: flex;
            flex-direction: column;
            gap: 10px;
            align-items: center;
        }

        .main-image-container {
            flex: 1;
            max-width: 450px;
            border: 1px dashed rgba(255, 255, 255, 0.1);
            background: linear-gradient(135deg, #0c1415, #081014);
            height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border-radius: 12px;
        }

        #mainProductImage {
            max-height: 400px;
            width: 100%;
            object-fit: contain;
            transition: opacity 0.2s ease-in-out;
        }

        .thumbnail-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            transition: border 0.15s ease-in-out, transform 0.15s ease-in-out;
        }

        .thumbnail-image:hover {
            border: 1px solid var(--accent);
            transform: scale(1.05);
        }

        @media (max-width: 768px) {
            #productImagesWrapper {
                flex-direction: column;
                align-items: center;
            }

            #productThumbnails {
                flex-direction: row;
                justify-content: center;
                margin-bottom: 1rem;
            }

            .main-image-container {
                height: 300px;
                max-width: 90%;
            }

            #mainProductImage {
                max-height: 300px;
            }

            #productTitle {
                font-size: 1.75rem;
                text-align: center;
            }

            #productMeta {
                text-align: center;
                font-size: 0.9rem;
            }

            #productPrice {
                font-size: 1.75rem;
            }

            .thumbnail-image {
                width: 70px;
                height: 70px;
            }
        }

        @media (max-width: 480px) {
            #productTitle {
                font-size: 1.4rem;
            }

            #productMeta {
                font-size: 0.85rem;
            }

            #productPrice {
                font-size: 1.5rem;
            }

            .main-image-container {
                height: 250px;
            }

            #addToCartButton {
                font-size: 1rem;
            }
        }
    </style>
</head>

<body class="bg-surface text-white font-sans antialiased min-h-screen flex flex-col">
    <div id="app" class="flex flex-col flex-grow">
        <!-- ===== HEADER ===== -->
        <header class="bg-card shadow-lg sticky top-0 z-40">
            <div class="max-w-7xl mx-auto px-4 flex flex-col md:flex-row items-center justify-between gap-4 py-4">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 flex items-center justify-center bg-gradient-to-br from-accent to-accent-2 text-black font-extrabold text-xl rounded-md">CC</div>
                    <div>
                        <h1 class="text-xl font-bold text-accent md:text-2xl">CupidCover Pakistan</h1>
                        <p class="text-xs text-muted">Discreet. Trusted. Fast Delivery.</p>
                    </div>
                </div>

                <div class="flex items-center gap-3 text-sm flex-shrink-0 order-1 md:order-none">
                    <a href="LogIn.php" class="text-transparent bg-clip-text bg-gradient-to-r from-accent to-accent-2 font-semibold hover:opacity-90 transition duration-300 flex items-center gap-1">
                        <i class="fa-solid fa-user"></i> <span class="hidden sm:inline">Sign In</span>
                    </a>
                    <a href="SignUp.php" class="text-muted hover:text-accent-2 transition duration-300 hidden sm:inline">Create</a>
                    <a href="Cart.php" class="relative text-accent font-semibold transition duration-300">
                        <i class="fa-solid fa-shopping-cart"></i> Cart
                        <span id="cartCount" class="absolute -top-2 -right-3 bg-accent-2 text-white text-xs font-bold w-5 h-5 flex items-center justify-center rounded-full">0</span>
                    </a>
                </div>
            </div>

            <nav class="bg-card border-t border-border-dark">
                <ul class="max-w-7xl mx-auto px-4 flex justify-center space-x-6 text-sm py-3 overflow-x-auto">
                    <li><a href="index.php" class="text-muted hover:text-accent-2">Home</a></li>
                    <li><a href="index.php#productCatalog" class="text-accent-2 font-bold">Catalog</a></li>
                    <li><a href="Contact.php" class="text-muted hover:text-accent-2">Contact</a></li>
                    <li><a href="About.php" class="text-muted hover:text-accent-2">About</a></li>
                </ul>
            </nav>
        </header>

        <!-- ===== MAIN CONTENT ===== -->
        <main>
            <section class="bg-surface py-12 md:py-16">
                <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                    <p class="mb-6 text-sm text-muted">
                        <a href="index.php" class="hover:text-accent-2">Home</a> /
                        <a href="index.php#productCatalog" class="hover:text-accent-2">Catalog</a> /
                        <span id="breadcrumbProductName" class="text-white"><?php echo $product ? htmlspecialchars($product['name']) : 'Product Not Found'; ?></span>
                    </p>

                    <div class="bg-card p-8 rounded-xl shadow-xl-dark border border-border-dark">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-x-6 items-center">

                            <!-- IMAGE AREA -->
                            <div class="md:col-span-1 lg:col-span-2 flex items-center justify-center" id="productImagesWrapper">
                                <div id="productThumbnails" class="hidden lg:flex flex-col">
                                    <?php if ($product && !empty($product['images'])):
                                        $thumbs = explode(',', $product['images']);
                                        foreach ($thumbs as $index => $src): ?>
                                            <img src="<?php echo trim($src); ?>" class="thumbnail-image border border-border-dark cursor-pointer" data-full-src="<?php echo trim($src); ?>" alt="Product thumbnail <?php echo $index + 1; ?>" />
                                        <?php endforeach;
                                    else:
                                        foreach ($placeholderThumbs as $index => $src): ?>
                                            <img src="<?php echo $src; ?>" class="thumbnail-image border border-border-dark cursor-pointer" data-full-src="<?php echo $src; ?>" alt="Placeholder thumbnail <?php echo $index + 1; ?>" />
                                    <?php endforeach;
                                    endif; ?>
                                </div>

                                <div class="main-image-container">
                                    <img id="mainProductImage" src="<?php echo $product && !empty($product['main_image']) ? $product['main_image'] : $defaultImage; ?>" alt="<?php echo $product ? htmlspecialchars($product['name']) : 'Default Image'; ?>" class="p-2 mx-auto" />
                                </div>
                            </div>

                            <!-- DESCRIPTION AREA -->
                            <div class="md:col-span-1 lg:col-span-2 flex flex-col ml-2 pt-2 gap-4">
                                <h1 id="productTitle" class="text-4xl sm:text-5xl font-extrabold mb-2 text-transparent bg-clip-text bg-gradient-to-r from-accent to-accent-2">
                                    <?php echo $product ? htmlspecialchars($product['name']) : 'Product Not Found'; ?>
                                </h1>

                                <p id="productMeta" class="text-muted text-lg mb-4">
                                    <?php echo $product ? htmlspecialchars($product['brand'] . ' • ' . ($product['packSize'] ?? '') . ' • ' . $product['rating'] . '★') : ''; ?>
                                </p>

                                <div class="flex items-center justify-between border-b border-border-dark pb-4 mb-4">
                                    <span id="productPrice" class="text-4xl font-extrabold text-white">
                                        <?php echo $product ? 'PKR ' . number_format($product['price']) : ''; ?>
                                    </span>
                                    <span id="productAvailability" class="text-sm font-semibold <?php echo $product && !empty($product['inStock']) ? 'text-green-500' : 'text-red-500'; ?>">
                                        <?php echo $product && !empty($product['inStock']) ? 'In Stock' : 'Out of Stock'; ?>
                                    </span>
                                </div>

                                <p id="productDescription" class="text-muted leading-relaxed mb-6">
                                    <?php echo $product ? nl2br(htmlspecialchars($product['description'])) : $error; ?>
                                </p>

                                <h3 class="text-xl font-semibold text-white mb-3">Key Features:</h3>
                                <ul class="text-muted list-disc list-inside space-y-2 mb-8 ml-4">
                                    <li>Discreet packaging</li>
                                    <li>High safety standards</li>
                                    <li>Fast, reliable delivery across Pakistan</li>
                                </ul>

                                <div class="flex items-center gap-4 mt-auto pt-6 border-t border-border-dark">
                                    <label for="productQty" class="font-medium text-lg text-white">Qty:</label>
                                    <input id="productQty" type="number" min="1" value="1"
                                        class="w-20 p-3 border border-border-dark rounded-lg bg-surface text-white focus:outline-none focus:border-accent text-lg text-center">

                                    <button id="addToCartButton"
                                        class="flex-grow p-4 border-none rounded-xl bg-gradient-to-br from-accent to-accent-2 text-black text-xl font-bold cursor-pointer hover:opacity-90 transition duration-300">
                                        <i class="fa-solid fa-shopping-cart mr-2"></i> Add to Cart
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <!-- ===== FOOTER ===== -->
        <footer class="mt-12 py-7 text-center text-sm text-muted border-t border-border-dark">
            <p>© <span id="year"></span> CupidCover Pakistan — Discreet delivery across Pakistan</p>
        </footer>
    </div>

    <script type="module">
        import {
            initCart
        } from '../JS/cartInit.js';
        import {
            init as initProductView
        } from '../JS/productView.js';
        initCart();
        initProductView();
        const yearEl = document.getElementById('year');
        if (yearEl) yearEl.textContent = new Date().getFullYear();
    </script>
</body>

</html>