<?php
// header.php - Reusable Header Component for Radiant Beauty Emporium
// NOTE: $currentPage must be defined in the calling file (e.g., $currentPage = 'Home';)
?>

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="robots" content="index, follow">
    <title>Radiant Beauty Emporium — Pure Skincare & Wellness</title>
    <meta name="description"
        content="Radiant Beauty: Your trusted source for ethically-sourced, luxurious, and pure skincare products. Glow naturally. Secure Delivery in Pakistan." />

    <meta name="keywords" content="luxury skincare, pure cosmetics, ethical beauty, anti-aging, serums, natural glow, Pakistan, Radiant Beauty, wellness">
    <link rel="canonical" href="https://yourdomain.com/">
    <link rel="icon" type="image/png" href="../../Lib/icons/favicon.png" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&family=Playfair+Display:wght@700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../CSS/main.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous"
        referrerpolicy="no-referrer" />
    <style>
        /* Styles needed for consistency and functionality across pages */
        #productCatalog {
            scroll-margin-top: 10rem;
        }

        @media (min-width: 768px) {
            #productCatalog {
                scroll-margin-top: 7rem;
            }
        }

        .select {
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='%23DAA520'%3E%3Cpath fill-rule='evenodd' d='M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z' clip-rule='evenodd' /%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 1.5em 1.5em;
            padding-right: 2.5rem;
        }

        .nav-active {
            color: var(--primary) !important;
            /* Forces active link color */
            font-weight: 700 !important;
        }

        /* Mobile Active Link Styles */
        .nav-mobile-active {
            text-decoration: underline;
            text-underline-offset: 4px;
            color: var(--primary) !important;
            font-weight: 700 !important;
        }
    </style>
</head>

<body class="bg-background text-foreground font-sans min-h-screen">
    <div id="app" class="relative">

        <div class="sticky top-0 z-40 bg-surface/90 backdrop-blur-sm border-b border-border shadow-lg">

            <div class="hidden md:flex w-full items-center justify-between gap-4 py-4">

                <div class="flex items-center gap-3 flex-1 flex-shrink-0 px-4" aria-label="site brand">
                    <div
                        class="w-16 ml-4 h-12 flex items-center justify-center rounded-md flex-shrink-0 font-serif">
                        <img src="../../Lib/icons/favicon.png" alt="">
                    </div>
                    <h1 class="text-2xl font-bold text-primary font-serif">Radiant Beauty Emporium</h1>
                </div>

                <div class="flex-grow max-w-xl w-full px-4">
                    <div class="flex items-stretch bg-background border border-border rounded-xl w-full relative" role="search"
                        aria-label="Search products">
                        <div class="p-3 text-muted flex items-center justify-center" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M21 21l-4.35-4.35" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                                <circle cx="11" cy="11" r="6" stroke="currentColor" stroke-width="2" />
                            </svg>
                        </div>
                        <input id="search" placeholder="Search serums, cleansers, or body glow"
                            aria-label="Search products"
                            class="flex-grow p-3 pr-10 bg-transparent text-foreground focus:outline-none placeholder-muted/60 text-sm" />
                        <button
                            class="clear absolute right-3 top-1/2 -translate-y-1/2 text-muted px-1 py-1 text-lg leading-none cursor-pointer hover:text-secondary transition duration-300"
                            id="clearSearch-desktop" title="Clear search">✕</button>
                        <div
                            class="absolute top-full left-0 right-0 bg-surface border border-border mt-1 rounded-lg shadow-glam-dark z-50"
                            id="suggestions"></div>
                    </div>
                </div>

                <div class="flex items-center gap-4 flex-1 justify-end px-4">
                    <nav class="hidden md:flex gap-6 font-serif text-sm">
                        <a href="index.php" data-section="home" class="nav-link text-muted hover:text-primary transition <?= ($currentPage === 'Home') ? 'nav-active' : '' ?>">Home</a>
                        <a href="index.php#productCatalog" data-section="catalog" class="nav-link text-muted hover:text-primary transition <?= ($currentPage === 'Skincare') ? 'nav-active' : '' ?>">Skincare</a>
                        <a href="Contact.php" class="text-muted hover:text-primary transition <?= ($currentPage === 'Consultation') ? 'nav-active' : '' ?>">Consultation</a>
                        <a href="About.php" class="text-muted hover:text-primary transition <?= ($currentPage === 'Our Story') ? 'nav-active' : '' ?>">Our Story</a>
                    </nav>

                    <div class="hidden md:block w-px h-6 bg-border"></div>
                    <div class="flex items-center gap-3 text-sm">
                        <a href="Auth.php"
                            class="text-transparent bg-clip-text bg-primary font-semibold hover:opacity-90 transition duration-300 flex text-sm items-center gap-1 font-serif">
                            <i class="fa-solid fa-user-circle text-lg"></i> <span class="hidden sm:inline">My Account</span>
                        </a>
                        <a href="Cart.php" class="relative text-primary font-semibold hover:text-secondary transition duration-300">
                            <i class="fa-solid fa-bag-shopping text-lg"></i>
                            <span id="cartCount"
                                class="absolute -top-2 -right-3 bg-secondary text-foreground text-xs font-bold w-5 h-5 flex items-center justify-center rounded-full">0</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="md:hidden w-full px-4 py-4 flex flex-col gap-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3" aria-label="site brand">
                    <div
                        class="w-10 h-10 flex items-center justify-center rounded-md flex-shrink-0 font-serif">
                        <img src="../../Lib/icons/favicon.png" alt="">/div>
                        <h1 class="text-xl font-bold text-primary font-serif">Radiant Beauty Emporium</h1>
                    </div>
                    <div class="flex items-center gap-3 text-sm flex-shrink-0">
                        <a href="LogIn.php"
                            class="text-transparent bg-clip-text text-primary font-semibold hover:opacity-90 transition duration-300 flex items-center gap-1 font-serif">
                            <i class="fa-solid fa-user-circle"></i>
                        </a>

                        <a href="Cart.php"
                            class="relative text-primary font-semibold hover:text-secondary transition duration-300">
                            <i class="fa-solid fa-bag-shopping"></i>
                            <span id="cartCount"
                                class="absolute -top-2 -right-3 bg-secondary text-foreground text-xs font-bold w-5 h-5 flex items-center justify-center rounded-full">0</span>
                        </a>
                    </div>


                </div>
                <div class="flex items-stretch bg-background border border-border rounded-xl w-full relative" role="search"
                    aria-label="Search products">
                    <div class="p-3 text-muted flex items-center justify-center" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M21 21l-4.35-4.35" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <circle cx="11" cy="11" r="6" stroke="currentColor" stroke-width="2" />
                        </svg>
                    </div>
                    <input id="search-mobile" placeholder="Search Radiant Beauty..." aria-label="Search products"
                        class="flex-grow p-3 pr-10 bg-transparent text-foreground focus:outline-none placeholder-muted/60 text-sm" />
                    <button
                        class="clear absolute right-3 top-1/2 -translate-y-1/2 text-muted px-1 py-1 text-lg leading-none cursor-pointer hover:text-secondary transition duration-300"
                        id="clearSearch-mobile" title="Clear search">✕</button>
                    <div
                        class="absolute top-full left-0 right-0 bg-surface border border-border mt-1 rounded-lg shadow-glam-dark z-50"
                        id="suggestions-mobile"></div>
                </div>
                <nav id="mainNav">
                    <ul class="flex justify-center space-x-4 text-sm py-2 overflow-x-auto">
                        <li><a id="homeLink" href="index.php" class="font-serif transition-colors duration-500 ease-in-out <?= ($currentPage === 'Home') ? 'nav-mobile-active' : 'text-secondary font-bold' ?>">Home</a></li>
                        <li><a id="catalogLink" href="#productCatalog" class="font-serif transition-colors duration-500 ease-in-out <?= ($currentPage === 'Skincare') ? 'nav-mobile-active' : 'text-secondary font-bold' ?>">Skincare</a></li>
                        <li><a href="Contact.php" class="font-serif transition-colors duration-500 ease-in-out <?= ($currentPage === 'Consultation') ? 'nav-mobile-active' : 'text-secondary font-bold' ?>">Consultation</a></li>
                        <li><a href=" About.php" class="font-serif transition-colors duration-500 ease-in-out <?= ($currentPage === 'Our Story') ? 'nav-mobile-active' : 'text-secondary font-bold' ?>">Our Story</a></li>
                    </ul>
                </nav>

            </div>
        </div>

        </section>