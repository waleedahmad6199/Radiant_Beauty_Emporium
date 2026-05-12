<?php
// PHP file to be included in the HTML file for the admin dashboard.
// This file is mostly static HTML for the admin interface.
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>RB Admin Panel | Inventory & Product Sourcing</title>
    <link rel="icon" type="image/png" href="../../Lib/icons/favicon.png" />

    <link rel="stylesheet" href="../CSS/main.css" />
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

    <style>
        /* Custom styles for table/form interactions - kept identical */
        .admin-input-dark {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid var(--border-dark);
            border-radius: 0.5rem;
            background-color: var(--surface);
            color: white;
            transition: all 300ms;
        }

        .admin-input-dark:focus {
            border-color: var(--accent);
            outline: none;
            box-shadow: 0 0 0 2px rgba(var(--accent-rgb), 0.3);
        }

        .admin-input-dark::placeholder {
            color: var(--muted);
        }

        /* Custom input style block retained */
        .admin-input-dark {
            background-color: #111;
            color: white;
            border: 1px solid #333;
        }
    </style>
</head>

<body class="bg-surface text-white font-sans antialiased min-h-screen flex flex-col">
    <div id="app" class="flex flex-col flex-grow">

        <header class="bg-card border-b border-accent-2/50 shadow-xl z-40">
            <div class="max-w-7xl mx-auto px-4 flex items-center justify-between py-4">
                <div class="flex items-center gap-3" aria-label="site brand">
                    <div class="w-12 h-12 flex items-center justify-center bg-gradient-to-br from-accent to-accent-2 text-black font-extrabold text-xl rounded-md flex-shrink-0" aria-hidden="true">RB</div>
                    <div>
                        <h1 class="text-xl font-bold text-accent-2">Radiant Beauty Admin</h1>
                        <p class="text-xs text-muted">Inventory & Product Sourcing Management</p>
                    </div>
                </div>

                <div class="flex items-center gap-4 text-sm">
                    <a href="#" class="text-muted hover:text-accent transition duration-300 flex items-center gap-2">
                        <i class="fa-solid fa-user-lock"></i> <span class="hidden sm:inline">Product Curator</span>
                    </a>
                    <a href="index.php" class="bg-red-600 hover:bg-red-700 text-white p-2 rounded-lg font-semibold transition duration-300">
                        <i class="fa-solid fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex-grow">

            <div class="flex justify-between items-center mb-8">
                <h2 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-accent to-accent-2">
                    Skincare Catalog (CRUD)
                </h2>

                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-2 bg-card p-2 rounded-md">
                        <label for="sort_by" class="text-sm text-muted mr-2">Sort by:</label>
                        <select id="sort_by" class="admin-input-dark" aria-label="Sort by">
                            <option value="name">Name</option>
                            <option value="price">Price</option>
                            <option value="pack_size">Volume/Size</option>
                            <option value="brand">Brand</option>
                            <option value="rating">Rating</option>
                        </select>
                        <select id="sort_order" class="admin-input-dark ml-2" aria-label="Sort order">
                            <option value="ASC">Ascending</option>
                            <option value="DESC">Descending</option>
                        </select>
                        <button id="applySortButton" class="bg-accent-2 text-black p-2 rounded-md ml-2">Apply</button>
                    </div>

                    <button id="toggleFormButton" class="bg-gradient-to-br from-accent to-accent-2 text-black p-3 rounded-xl font-bold hover:opacity-90 transition duration-300 flex items-center gap-2 shadow-lg">
                        <i class="fa-solid fa-sparkles"></i> Source New Product
                    </button>
                </div>
            </div>

            <div id="productFormContainer" class="bg-card p-6 rounded-xl shadow-xl-dark border border-border-dark mb-10 hidden">
                <h3 class="text-2xl font-bold text-white mb-6" id="formTitle">Source New Product</h3>
                <form id="productForm" class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <input type="hidden" id="product_id" name="product_id">
                    <input type="hidden" id="action_type" name="action_type" value="create">

                    <div class="col-span-1">
                        <label for="id_input" class="block mb-2 font-semibold text-muted text-sm">SKU/Source ID (VARCHAR)</label>
                        <input type="text" id="id_input" name="id_input" required class="admin-input-dark">
                    </div>

                    <div class="col-span-1">
                        <label for="name" class="block mb-2 font-semibold text-muted text-sm">Product Name</label>
                        <input type="text" id="name" name="name" required class="admin-input-dark">
                    </div>

                    <div class="col-span-1">
                        <label for="brand" class="block mb-2 font-semibold text-muted text-sm">Brand / Vendor</label>
                        <input type="text" id="brand" name="brand" required class="admin-input-dark">
                    </div>

                    <div class="col-span-1">
                        <label for="pack_size" class="block mb-2 font-semibold text-muted text-sm">Volume / Size (e.g., 50ml, 120g)</label>
                        <input type="text" id="pack_size" name="pack_size" required class="admin-input-dark">
                    </div>

                    <div class="col-span-1">
                        <label for="price" class="block mb-2 font-semibold text-muted text-sm">Retail Price (PKR)</label>
                        <input type="number" id="price" name="price" required min="0" step="0.01" class="admin-input-dark">
                    </div>

                    <div class="col-span-1">
                        <label for="stock" class="block mb-2 font-semibold text-muted text-sm">Inventory Quantity</label>
                        <input type="number" id="stock" name="stock" required min="0" class="admin-input-dark">
                    </div>

                    <div class="col-span-1">
                        <label for="rating" class="block mb-2 font-semibold text-muted text-sm">User Rating (0.0 to 5.0)</label>
                        <input type="number" id="rating" name="rating" required min="0" max="5" step="0.1" class="admin-input-dark">
                    </div>

                    <div class="col-span-2">
                        <label for="description" class="block mb-2 font-semibold text-muted text-sm">Product Description / Benefits</label>
                        <textarea id="description" name="description" rows="3" required class="admin-input-dark resize-none"></textarea>
                    </div>

                    <div class="col-span-2">
                        <label for="image_paths" class="block mb-2 font-semibold text-muted text-sm">Image Paths (Comma-separated URLs)</label>
                        <input type="text" id="image_paths" name="image_paths" class="admin-input-dark" placeholder="e.g., /img/serum.jpg, /img/serum-texture.jpg">
                    </div>

                    <div class="col-span-2 flex justify-end gap-3 pt-4">
                        <button type="button" id="cancelButton" class="bg-muted text-black p-3 rounded-xl font-semibold hover:bg-muted/80 transition duration-300">
                            Cancel
                        </button>
                        <button type="submit" id="submitProductButton" class="bg-accent-2 text-black p-3 rounded-xl font-bold hover:opacity-90 transition duration-300">
                            <i class="fa-solid fa-save"></i> Save Product Details
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-card p-6 rounded-xl shadow-xl-dark border border-border-dark overflow-x-auto">
                <h3 class="text-2xl font-bold text-white mb-6">Current Inventory</h3>
                <table class="min-w-full divide-y divide-border-dark">
                    <thead>
                        <tr class="text-left text-sm text-accent-2 uppercase tracking-wider">
                            <th class="px-6 py-3">SKU</th>
                            <th class="px-6 py-3">Product Name</th>
                            <th class="px-6 py-3">Vendor</th>
                            <th class="px-6 py-3">Price</th>
                            <th class="px-6 py-3">Stock</th>
                            <th class="px-6 py-3">Rating</th>
                            <th class="px-6 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-dark" id="productTableBody">
                    </tbody>
                </table>
            </div>

        </main>

        </section>

        </main>
    </div>

    <?php
    include './footer.php';
    ?>
    </div>

    <script type="module">
        // Script block retained exactly as is to preserve JavaScript functionality
        import {
            initAdminProducts
        } from "../JS/CRUD_Ops.js";

        document.addEventListener("DOMContentLoaded", () => {
            initAdminProducts();
        });
    </script>
</body>

</html>