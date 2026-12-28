<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>RESTROVA | Experience Fine Dining, Delivered Fresh</title>

  <!-- Fonts: Cormorant Garamond & Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

  <!-- Bootstrap 5.3 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

  <!-- Font Awesome 6.5 Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

  <!-- Chart.js 4.4 -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>

  <style>
    :root {
      --bg-obsidian: #0b0b0d;
      --bg-charcoal: #131318;
      --bg-cream: #f6f0e4;
      --gold: #d4af37;
      --gold-light: #edd174;
      --gold-dark: #a6861e;
      --saffron: #f97316;
      --saffron-hover: #fb8b3c;
      --text-light: #f6f0e4;
      --text-muted-lux: #a8a194;
      --text-dark: #171614;
      --border-gold: rgba(212, 175, 55, 0.25);
      --border-subtle: rgba(246, 240, 228, 0.08);
      --font-serif: 'Cormorant Garamond', Georgia, serif;
      --font-sans: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
      --transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
    }

    * { box-sizing: border-box; }
    html { scroll-behavior: smooth; }

    body {
      background-color: var(--bg-obsidian);
      color: var(--text-light);
      font-family: var(--font-sans);
      line-height: 1.65;
      overflow-x: hidden;
    }

    h1, h2, h3, h4, .font-serif {
      font-family: var(--font-serif);
      letter-spacing: -0.01em;
    }

    .text-gold { color: var(--gold) !important; }
    .text-saffron { color: var(--saffron) !important; }
    .text-cream { color: var(--bg-cream) !important; }
    .text-muted-lux { color: var(--text-muted-lux) !important; }
    .bg-obsidian { background-color: var(--bg-obsidian) !important; }
    .bg-charcoal { background-color: var(--bg-charcoal) !important; }
    .bg-cream-panel {
      background-color: var(--bg-cream);
      color: var(--text-dark);
    }

    .eyebrow {
      display: inline-flex;
      align-items: center;
      gap: 0.45rem;
      padding: 0.35rem 0.92rem;
      border-radius: 50px;
      font-size: 0.72rem;
      font-weight: 700;
      letter-spacing: 0.14em;
      text-transform: uppercase;
      color: var(--gold);
      background: rgba(212, 175, 55, 0.11);
      border: 1px solid rgba(212, 175, 55, 0.32);
    }
    .eyebrow-dark {
      color: #8b6910;
      background: rgba(212, 175, 55, 0.18);
      border: 1px solid rgba(139, 105, 16, 0.35);
    }

    .section-heading {
      font-size: clamp(2.05rem, 3.8vw, 3.15rem);
      font-weight: 700;
      line-height: 1.12;
    }

    .gold-rule {
      width: 66px;
      height: 2px;
      background: linear-gradient(90deg, var(--gold), var(--saffron));
      border-radius: 2px;
    }

    /* Buttons */
    .btn-gold {
      background: linear-gradient(135deg, var(--gold) 0%, #b48f22 100%);
      color: #0b0b0d;
      font-weight: 600;
      border: none;
      border-radius: 50px;
      padding: 0.68rem 1.55rem;
      transition: var(--transition);
      box-shadow: 0 8px 24px rgba(212, 175, 55, 0.22);
    }
    .btn-gold:hover {
      background: linear-gradient(135deg, var(--gold-light) 0%, var(--gold) 100%);
      color: #0b0b0d;
      transform: translateY(-2px);
    }

    .btn-saffron {
      background: linear-gradient(135deg, var(--saffron) 0%, #d45a08 100%);
      color: #fff;
      font-weight: 600;
      border: none;
      border-radius: 50px;
      padding: 0.68rem 1.55rem;
      transition: var(--transition);
      box-shadow: 0 8px 24px rgba(249, 115, 22, 0.26);
    }
    .btn-saffron:hover {
      background: linear-gradient(135deg, var(--saffron-hover) 0%, var(--saffron) 100%);
      color: #fff;
      transform: translateY(-2px);
    }

    .btn-outline-gold {
      background: rgba(212, 175, 55, 0.05);
      color: var(--gold);
      border: 1px solid rgba(212, 175, 55, 0.48);
      border-radius: 50px;
      padding: 0.64rem 1.5rem;
      font-weight: 500;
      transition: var(--transition);
    }
    .btn-outline-gold:hover {
      background: var(--gold);
      color: #0b0b0d;
      border-color: var(--gold);
    }

    /* Navbar */
    .navbar-lux {
      background: rgba(11, 11, 13, 0.88);
      backdrop-filter: blur(18px);
      -webkit-backdrop-filter: blur(18px);
      border-bottom: 1px solid var(--border-gold);
      padding: 0.85rem 0;
    }

    .brand-mark {
      display: inline-flex;
      align-items: center;
      gap: 0.65rem;
      text-decoration: none;
    }
    .brand-crest {
      width: 40px;
      height: 40px;
      border-radius: 12px;
      background: linear-gradient(135deg, rgba(212, 175, 55, 0.22), rgba(249, 115, 22, 0.22));
      border: 1px solid var(--gold);
      display: grid;
      place-items: center;
      color: var(--gold);
      font-size: 1.05rem;
    }
    .brand-title {
      font-family: var(--font-serif);
      font-size: 1.62rem;
      font-weight: 700;
      letter-spacing: 0.14em;
      color: var(--bg-cream);
      line-height: 1;
    }
    .brand-tagline {
      font-size: 0.58rem;
      letter-spacing: 0.26em;
      text-transform: uppercase;
      color: var(--gold);
      display: block;
      margin-top: 2px;
    }

    .navbar-lux .nav-link {
      color: rgba(246, 240, 228, 0.84);
      font-size: 0.88rem;
      font-weight: 500;
      padding: 0.45rem 0.82rem !important;
      border-radius: 50px;
      transition: var(--transition);
      cursor: pointer;
    }
    .navbar-lux .nav-link:hover,
    .navbar-lux .nav-link.active {
      color: var(--gold);
      background: rgba(212, 175, 55, 0.1);
    }

    .icon-circle-btn {
      position: relative;
      width: 42px;
      height: 42px;
      border-radius: 50%;
      background: rgba(246, 240, 228, 0.05);
      border: 1px solid var(--border-gold);
      color: var(--bg-cream);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      transition: var(--transition);
    }
    .icon-circle-btn:hover {
      background: var(--gold);
      color: #0b0b0d;
      transform: translateY(-2px);
    }
    .cart-count-pill {
      position: absolute;
      top: -4px;
      right: -4px;
      min-width: 20px;
      height: 20px;
      padding: 0 5px;
      border-radius: 50px;
      background: var(--saffron);
      color: #fff;
      font-size: 0.68rem;
      font-weight: 700;
      display: flex;
      align-items: center;
      justify-content: center;
      border: 2px solid var(--bg-obsidian);
    }

    /* Hero */
    .hero-banner {
      position: relative;
      min-height: 88vh;
      display: flex;
      align-items: center;
      overflow: hidden;
      padding: 4.5rem 0;
    }
    .hero-photo {
      position: absolute;
      inset: 0;
      background-image: url('https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?auto=format&fit=crop&w=1920&q=85');
      background-size: cover;
      background-position: center;
      transform: scale(1.03);
      animation: heroZoom 22s ease-in-out infinite alternate;
    }
    @keyframes heroZoom {
      from { transform: scale(1.02); }
      to { transform: scale(1.09); }
    }
    .hero-scrim {
      position: absolute;
      inset: 0;
      background:
        radial-gradient(circle at 78% 30%, rgba(249, 115, 22, 0.16), transparent 45%),
        linear-gradient(95deg, rgba(11, 11, 13, 0.96) 0%, rgba(11, 11, 13, 0.84) 55%, rgba(11, 11, 13, 0.55) 100%);
    }
    .hero-h1 {
      font-size: clamp(2.85rem, 5.6vw, 4.9rem);
      font-weight: 700;
      line-height: 1.06;
      color: var(--bg-cream);
    }

    .glass-box {
      background: rgba(19, 19, 24, 0.8);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      border: 1px solid var(--border-gold);
      border-radius: 22px;
    }

    .lux-input, .lux-select {
      background-color: rgba(246, 240, 228, 0.04);
      border: 1px solid rgba(212, 175, 55, 0.28);
      color: var(--bg-cream);
      border-radius: 14px;
      padding: 0.7rem 1rem;
    }
    .lux-input:focus, .lux-select:focus {
      background-color: rgba(246, 240, 228, 0.08);
      border-color: var(--gold);
      color: var(--bg-cream);
      box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.18);
    }
    .lux-input::placeholder { color: rgba(246, 240, 228, 0.42); }
    .lux-select option { background-color: var(--bg-charcoal); color: var(--bg-cream); }

    /* Category Cards */
    .cat-tile {
      position: relative;
      border-radius: 18px;
      overflow: hidden;
      height: 165px;
      border: 1px solid var(--border-gold);
      cursor: pointer;
      transition: var(--transition);
      background: var(--bg-charcoal);
    }
    .cat-tile img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      filter: brightness(0.72);
      transition: transform 0.6s ease;
    }
    .cat-tile::after {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(180deg, rgba(11,11,13,0.12) 0%, rgba(11,11,13,0.9) 100%);
    }
    .cat-tile:hover {
      transform: translateY(-5px);
      border-color: var(--gold);
      box-shadow: 0 16px 32px rgba(212, 175, 55, 0.16);
    }
    .cat-tile:hover img { transform: scale(1.09); }
    .cat-tile-caption {
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      padding: 1rem;
      z-index: 2;
    }

    /* Dish Cards */
    .dish-card {
      background: var(--bg-charcoal);
      border: 1px solid var(--border-subtle);
      border-radius: 20px;
      overflow: hidden;
      height: 100%;
      display: flex;
      flex-direction: column;
      transition: var(--transition);
    }
    .dish-card:hover {
      transform: translateY(-6px);
      border-color: rgba(212, 175, 55, 0.45);
      box-shadow: 0 20px 42px rgba(0, 0, 0, 0.55);
    }
    .dish-img-box {
      position: relative;
      height: 210px;
      overflow: hidden;
      cursor: pointer;
    }
    .dish-img-box img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.55s ease;
    }
    .dish-card:hover .dish-img-box img { transform: scale(1.07); }

    .badge-cat {
      position: absolute;
      top: 12px;
      left: 12px;
      z-index: 2;
      background: rgba(11, 11, 13, 0.85);
      color: var(--gold);
      border: 1px solid var(--border-gold);
      font-size: 0.7rem;
      font-weight: 600;
      padding: 0.26rem 0.7rem;
      border-radius: 50px;
    }
    .badge-avail {
      position: absolute;
      top: 12px;
      right: 12px;
      z-index: 2;
      font-size: 0.68rem;
      font-weight: 600;
      padding: 0.26rem 0.7rem;
      border-radius: 50px;
    }
    .st-available { background: rgba(16, 185, 129, 0.22); color: #6ee7b7; border: 1px solid rgba(110,231,183,0.35); }
    .st-limited { background: rgba(249, 115, 22, 0.25); color: #fdba74; border: 1px solid rgba(253,186,116,0.4); }
    .st-soldout { background: rgba(239, 68, 68, 0.25); color: #fca5a5; border: 1px solid rgba(252,165,165,0.35); }

    .dish-card-body {
      padding: 1.25rem;
      display: flex;
      flex-direction: column;
      flex-grow: 1;
    }

    /* Special Menu Cream Board */
    .special-board {
      background: #fffcf7;
      color: var(--text-dark);
      border: 1px solid rgba(23, 22, 20, 0.1);
      border-radius: 22px;
      padding: 1.85rem;
      box-shadow: 0 16px 38px rgba(23, 22, 20, 0.06);
      height: 100%;
    }
    .special-row {
      padding: 0.9rem 0;
      border-bottom: 1px dashed rgba(23, 22, 20, 0.18);
    }
    .special-row:last-child { border-bottom: none; padding-bottom: 0; }

    /* Chef Cards */
    .chef-card {
      background: var(--bg-charcoal);
      border: 1px solid var(--border-subtle);
      border-radius: 20px;
      overflow: hidden;
      height: 100%;
      transition: var(--transition);
    }
    .chef-card:hover {
      border-color: var(--gold);
      transform: translateY(-5px);
    }
    .chef-card img {
      width: 100%;
      height: 250px;
      object-fit: cover;
      object-position: top;
    }

    /* Filter Pills */
    .pill-btn {
      background: rgba(246, 240, 228, 0.04);
      color: var(--text-muted-lux);
      border: 1px solid var(--border-subtle);
      border-radius: 50px;
      padding: 0.45rem 1.05rem;
      font-size: 0.82rem;
      font-weight: 500;
      cursor: pointer;
      transition: var(--transition);
    }
    .pill-btn:hover { border-color: var(--gold); color: var(--bg-cream); }
    .pill-btn.active {
      background: linear-gradient(135deg, var(--gold), #b48f22);
      color: #0b0b0d;
      border-color: var(--gold);
      font-weight: 600;
    }

    /* Protected Views (Hidden until authenticated) */
    .protected-section {
      display: none;
    }
    .protected-section.unlocked {
      display: block;
      animation: fadeSec 0.35s ease;
    }
    @keyframes fadeSec {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* Toast Stack */
    .toast-box {
      position: fixed;
      bottom: 22px;
      right: 22px;
      z-index: 9999;
      display: flex;
      flex-direction: column;
      gap: 8px;
    }
    .lux-toast {
      background: #17171e;
      border: 1px solid var(--gold);
      color: var(--bg-cream);
      padding: 0.85rem 1.2rem;
      border-radius: 14px;
      box-shadow: 0 14px 36px rgba(0, 0, 0, 0.65);
      font-size: 0.84rem;
      display: flex;
      align-items: center;
      gap: 0.65rem;
      min-width: 260px;
    }

    .thumb-pic {
      width: 78px;
      height: 64px;
      object-fit: cover;
      border-radius: 10px;
      border: 2px solid transparent;
      opacity: 0.65;
      cursor: pointer;
      transition: var(--transition);
    }
    .thumb-pic:hover, .thumb-pic.active {
      opacity: 1;
      border-color: var(--gold);
    }
  </style>
</head>
<body>

  <!-- Navigation -->
  <nav class="navbar navbar-expand-lg navbar-dark navbar-lux sticky-top">
    <div class="container">
      <a class="brand-mark" href="#home">
        <div class="brand-crest"><i class="fa-solid fa-crown"></i></div>
        <div>
          <span class="brand-title">RESTROVA</span>
          <span class="brand-tagline">Fine Dining &amp; Delivery</span>
        </div>
      </a>

      <div class="d-flex align-items-center gap-2 order-lg-3">
        <!-- Protected Account / Dashboard Trigger (Requires Login/Register) -->
        <button type="button" class="btn btn-outline-gold btn-sm d-none d-sm-inline-flex align-items-center gap-1" id="dashboardNavButton" onclick="handleProtectedNav('dashboard')">
          <i class="fa-solid fa-gauge-high text-saffron"></i>
          <span>Dashboard</span>
        </button>

        <!-- Cart Button (Requires Login/Register to open/order) -->
        <button type="button" class="icon-circle-btn" onclick="handleCartButtonClick()" aria-label="Shopping Cart">
          <i class="fa-solid fa-bag-shopping"></i>
          <span class="cart-count-pill" id="navCartBadge">0</span>
        </button>

        <!-- Auth Button / Logged-in User Badge -->
        <div id="navAuthArea">
          <button type="button" class="btn btn-gold btn-sm px-3 py-2" onclick="openAuthModal('login')">
            <i class="fa-regular fa-user me-1"></i> Login / Register
          </button>
        </div>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#restrovaNav">
          <span class="navbar-toggler-icon"></span>
        </button>
      </div>

      <div class="collapse navbar-collapse order-lg-2 justify-content-center" id="restrovaNav">
        <ul class="navbar-nav gap-1 my-2 my-lg-0">
          <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#menu-section">Menu</a></li>
          <li class="nav-item"><a class="nav-link" href="#about-section">About</a></li>
          <li class="nav-item"><a class="nav-link" href="#chefs-section">Chefs</a></li>
          <li class="nav-item"><a class="nav-link" href="#reservations-section">Reservations</a></li>
          <li class="nav-item"><a class="nav-link" href="#contact-section">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- ========================================================================
       STOREFRONT HOMEPAGE & HERO
       ======================================================================== -->
  <header id="home" class="hero-banner">
    <div class="hero-photo"></div>
    <div class="hero-scrim"></div>
    <div class="container position-relative" style="z-index:2;">
      <div class="row align-items-center g-5">
        <div class="col-lg-7">
          <div class="eyebrow mb-3">
            <i class="fa-solid fa-utensils"></i> RESTROVA Luxury Kitchen &amp; Table
          </div>
          <h1 class="hero-h1 mb-3">
            Experience Fine Dining, <span class="text-gold fst-italic">Delivered Fresh.</span>
          </h1>
          <p class="lead text-cream opacity-75 mb-4" style="max-width:610px;">
            Discover delicious meals, explore our signature dishes and enjoy an unforgettable dining experience with RESTROVA.
          </p>
          <div class="d-flex flex-wrap gap-3 mb-4">
            <a href="#menu-section" class="btn btn-gold btn-lg">
              <i class="fa-solid fa-compass me-2"></i> Explore Menu
            </a>
            <button type="button" class="btn btn-saffron btn-lg" onclick="handleOrderNowClick(1)">
              <i class="fa-solid fa-bolt me-2"></i> Order Now
            </button>
            <a href="#reservations-section" class="btn btn-outline-gold btn-lg">
              <i class="fa-regular fa-calendar-check me-2"></i> Book a Table
            </a>
          </div>
          <div class="small text-muted-lux">
            <i class="fa-solid fa-shield-halved text-gold me-1"></i>
            Browse freely anytime &bull; Login or Register required for Cart, Checkout, Order Tracking &amp; Dashboard.
          </div>
        </div>

        <div class="col-lg-5">
          <div class="glass-box p-4">
            <div class="position-relative rounded-4 overflow-hidden mb-3" style="height:230px;">
              <img src="https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=900&q=85" alt="24K Gold Wagyu Ribeye" class="w-100 h-100 object-fit-cover" />
              <span class="badge-cat"><i class="fa-solid fa-crown text-gold me-1"></i> Signature Dish</span>
            </div>
            <div class="d-flex justify-content-between align-items-start gap-2">
              <div>
                <h4 class="mb-1 text-cream">24K Gold Wagyu &amp; Truffle Ribeye</h4>
                <p class="small text-muted-lux mb-0">Charcoal-seared A5 ribeye, black truffle jus &amp; 24K gold leaf.</p>
              </div>
              <span class="fs-4 fw-bold text-gold">$68.00</span>
            </div>
            <div class="d-flex gap-2 mt-3">
              <button type="button" class="btn btn-gold flex-grow-1" onclick="handleAddToCartClick(1)">
                <i class="fa-solid fa-cart-plus me-1"></i> Add to Cart
              </button>
              <button type="button" class="btn btn-outline-gold" onclick="openDishModal(1)">
                View Details
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- ========================================================================
       9 FOOD CATEGORIES
       ======================================================================== -->
  <section id="categories-section" class="py-5 bg-charcoal border-top border-bottom" style="border-color:var(--border-gold)!important;">
    <div class="container py-3">
      <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
        <div>
          <div class="eyebrow mb-2">Culinary Selection</div>
          <h2 class="section-heading mb-0">Food Categories</h2>
        </div>
        <span class="small text-muted-lux">Select a category to filter the menu below</span>
      </div>
      <div class="row g-3" id="categoriesGrid"></div>
    </div>
  </section>

  <!-- ========================================================================
       POPULAR DISHES & FULL INTERACTIVE MENU
       ======================================================================== -->
  <section id="popular-section" class="py-5 bg-obsidian">
    <div class="container py-3">
      <div class="text-center mb-5">
        <div class="eyebrow mb-2">Guest Favorites</div>
        <h2 class="section-heading">Popular Dishes</h2>
        <div class="gold-rule mx-auto my-3"></div>
      </div>
      <div class="row g-4" id="popularDishesGrid"></div>
    </div>
  </section>

  <!-- Our Special Menu (Warm Cream Section) -->
  <section id="special-menu-section" class="py-5 bg-cream-panel">
    <div class="container py-3">
      <div class="text-center mb-5">
        <div class="eyebrow eyebrow-dark mb-2">Tasting Highlights</div>
        <h2 class="section-heading text-dark">Our Special Menu</h2>
        <div class="gold-rule mx-auto my-3"></div>
      </div>
      <div class="row g-4">
        <div class="col-lg-6">
          <div class="special-board">
            <h3 class="fw-bold text-dark mb-3"><i class="fa-solid fa-fire-flame-curved text-saffron me-2"></i>Hearth &amp; Royal Mains</h3>
            <div id="specialLeftCol"></div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="special-board">
            <h3 class="fw-bold text-dark mb-3"><i class="fa-solid fa-martini-glass-citrus text-gold me-2"></i>Artisanal Classics &amp; Desserts</h3>
            <div id="specialRightCol"></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Interactive Menu Catalog (Search, Category Filter, Price Sort, Featured, Offers, Pagination) -->
  <section id="menu-section" class="py-5 bg-obsidian border-top" style="border-color:var(--border-gold)!important;">
    <div class="container py-3">
      <div class="text-center mb-4">
        <div class="eyebrow mb-2">Full Culinary Catalog</div>
        <h2 class="section-heading">RESTROVA Menu</h2>
        <div class="gold-rule mx-auto my-3"></div>
      </div>

      <div class="glass-box p-4 mb-4">
        <div class="row g-3 align-items-center">
          <div class="col-md-4">
            <input type="text" id="menuSearchInput" class="form-control lux-input" placeholder="Search dishes or ingredients..." oninput="resetMenuPageAndRender()" />
          </div>
          <div class="col-md-3">
            <select id="menuSortSelect" class="form-select lux-select" onchange="renderMenuCatalog()">
              <option value="default">Sort: Featured First</option>
              <option value="price-asc">Price: Low to High</option>
              <option value="price-desc">Price: High to Low</option>
            </select>
          </div>
          <div class="col-md-5 d-flex flex-wrap gap-2 justify-content-md-end">
            <button type="button" id="btnFilterFeatured" class="pill-btn" onclick="toggleMenuFlag('featured')"><i class="fa-solid fa-crown me-1"></i>Featured Dishes</button>
            <button type="button" id="btnFilterOffers" class="pill-btn" onclick="toggleMenuFlag('offers')"><i class="fa-solid fa-tag me-1"></i>Special Offers</button>
            <button type="button" class="pill-btn text-saffron" onclick="resetAllMenuFilters()"><i class="fa-solid fa-rotate-left me-1"></i>Reset</button>
          </div>
        </div>

        <div class="d-flex flex-wrap gap-2 mt-3 pt-3 border-top border-secondary border-opacity-25" id="menuCategoryPills"></div>
      </div>

      <div class="d-flex justify-content-between align-items-center mb-3 small text-muted-lux">
        <span id="menuStatusText">Showing dishes...</span>
        <span class="text-gold"><i class="fa-solid fa-lock me-1"></i>Sign in to place orders</span>
      </div>

      <div class="row g-4" id="menuCatalogGrid"></div>

      <div class="d-flex justify-content-center align-items-center gap-3 mt-5" id="menuPaginationControls"></div>
    </div>
  </section>

  <!-- Chef's Recommendations -->
  <section id="chefs-section" class="py-5 bg-charcoal border-top" style="border-color:var(--border-gold)!important;">
    <div class="container py-3">
      <div class="mb-4">
        <div class="eyebrow mb-2">Culinary Leadership</div>
        <h2 class="section-heading mb-0">Chef’s Recommendations</h2>
        <div class="gold-rule my-3"></div>
      </div>

      <div class="row g-4 mb-5" id="chefRecsGrid"></div>

      <div class="row g-4 pt-2">
        <div class="col-md-4">
          <div class="chef-card">
            <img src="https://media.licdn.com/dms/image/v2/D5603AQHiVwQiKtxDvw/profile-displayphoto-shrink_200_200/profile-displayphoto-shrink_200_200/0/1698067600501?e=2147483647&v=beta&t=oLNWhryrnEr62WIwvOI3Rmc6qhAE0RfXmWQq19xPLCg" alt="Chef Tariq Al-Mansoor" />
            <div class="p-4">
              <h5 class="text-cream mb-1">Chef Saadat-Siddiqi</h5>
              <small class="text-gold d-block mb-2">Executive Chef &bull; Open-Fire &amp; Wagyu</small>
              <p class="small text-muted-lux mb-0">Specializes in charcoal-seared cuts, truffle reductions, and precision plating.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="chef-card">
            <img src="https://images.unsplash.com/photo-1583394293214-28ded15ee548?auto=format&fit=crop&w=800&q=80" alt="Chef Elena Conti" />
            <div class="p-4">
              <h5 class="text-cream mb-1">Chef Elena Conti</h5>
              <small class="text-gold d-block mb-2">Master of Handmade Pasta &amp; Hearth Pizza</small>
              <p class="small text-muted-lux mb-0">Crafts 72-hour fermented sourdough doughs and delicate saffron egg pastas.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="chef-card">
            <img src="https://images.unsplash.com/photo-1566554273541-37a9ca77b91f?auto=format&fit=crop&w=800&q=80" alt="Chef Farhan Siddiqui" />
            <div class="p-4">
              <h5 class="text-cream mb-1">Chef Farhan Siddiqui</h5>
              <small class="text-gold d-block mb-2">Head of Royal Dum &amp; Culinary Spice</small>
              <p class="small text-muted-lux mb-0">Balances aged basmati, whole spices, and slow-simmered aromatic stocks.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- About Our Restaurant, Why Choose RESTROVA, Customer Reviews, Special Offers & Newsletter -->
  <section id="about-section" class="py-5 bg-obsidian border-top" style="border-color:var(--border-gold)!important;">
    <div class="container py-3">
      <div class="row align-items-center g-5 mb-5">
        <div class="col-lg-6">
          <img src="https://images.unsplash.com/photo-1550966871-3ed3cdb5ed0c?auto=format&fit=crop&w=1000&q=85" alt="About RESTROVA" class="img-fluid rounded-4 border border-warning border-opacity-25 shadow-lg" />
        </div>
        <div class="col-lg-6">
          <div class="eyebrow mb-2">About Our Restaurant</div>
          <h2 class="section-heading mb-3">Why Choose RESTROVA</h2>
          <p class="text-muted-lux mb-4">
            RESTROVA blends warm fine-dining hospitality with fresh ingredients, seamless table reservations, and reliable doorstep delivery.
          </p>
          <div class="row g-3">
            <div class="col-sm-6">
              <div class="glass-box p-3 h-100">
                <i class="fa-solid fa-leaf text-gold fs-5 mb-2"></i>
                <h6 class="text-cream mb-1">Farm-to-Table Ingredients</h6>
                <p class="small text-muted-lux mb-0">Sourced daily for peak flavor and freshness.</p>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="glass-box p-3 h-100">
                <i class="fa-solid fa-fire text-saffron fs-5 mb-2"></i>
                <h6 class="text-cream mb-1">Made-to-Order Craft</h6>
                <p class="small text-muted-lux mb-0">Prepared fresh by specialized culinary stations.</p>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="glass-box p-3 h-100">
                <i class="fa-solid fa-truck-fast text-gold fs-5 mb-2"></i>
                <h6 class="text-cream mb-1">Insulated Delivery</h6>
                <p class="small text-muted-lux mb-0">Arrives hot, crisp, and carefully presented.</p>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="glass-box p-3 h-100">
                <i class="fa-solid fa-wine-glass text-saffron fs-5 mb-2"></i>
                <h6 class="text-cream mb-1">Memorable Dining Room</h6>
                <p class="small text-muted-lux mb-0">Intimate candlelit ambiance for every occasion.</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Customer Reviews -->
      <div class="mb-5">
        <div class="text-center mb-4">
          <div class="eyebrow mb-2">Guest Testimonials</div>
          <h3 class="section-heading fs-1">Customer Reviews</h3>
        </div>
        <div class="row g-4">
          <div class="col-md-4">
            <div class="glass-box p-4 h-100">
              <div class="text-gold mb-2"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
              <p class="small text-cream fst-italic mb-3">“The Wagyu ribeye and saffron biryani were extraordinary. Ordering after signing in took seconds.”</p>
              <strong class="small text-gold">Nadia Hussain &bull; Verified Diner</strong>
            </div>
          </div>
          <div class="col-md-4">
            <div class="glass-box p-4 h-100">
              <div class="text-gold mb-2"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
              <p class="small text-cream fst-italic mb-3">“Rich flavors, attentive service, and a refined dining atmosphere that feels truly special.”</p>
              <strong class="small text-gold">Omar Farooq &bull; Regular Guest</strong>
            </div>
          </div>
          <div class="col-md-4">
            <div class="glass-box p-4 h-100">
              <div class="text-gold mb-2"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
              <p class="small text-cream fst-italic mb-3">“From wood-fired pizza to warm molten chocolate fondant, every course hits the mark.”</p>
              <strong class="small text-gold">Sara Mahmood &bull; Guest</strong>
            </div>
          </div>
        </div>
      </div>

      <!-- Special Offers & Newsletter -->
      <div class="row g-4">
        <div class="col-lg-6">
          <div class="glass-box p-4 h-100 d-flex flex-column justify-content-between" style="border-color:rgba(249,115,22,0.45)!important;">
            <div>
              <span class="badge bg-warning text-dark rounded-pill px-3 py-1 fw-bold mb-2">SPECIAL OFFER</span>
              <h3 class="text-cream">Complimentary Delivery on Orders $60+</h3>
              <p class="small text-muted-lux">Browse our Special Offers selection in the menu and sign in when ready to order.</p>
            </div>
            <div>
              <a href="#menu-section" class="btn btn-saffron btn-sm" onclick="enableOffersFromBanner()">Explore Special Offers</a>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="glass-box p-4 h-100">
            <span class="eyebrow mb-2">Newsletter Subscription</span>
            <h3 class="text-cream">Seasonal Menu Alerts</h3>
            <p class="small text-muted-lux">Subscribe for seasonal chef specials and dining announcements.</p>
            <form id="newsletterForm" class="d-flex gap-2 mt-3">
              <input type="email" id="newsletterEmail" class="form-control lux-input" placeholder="you@example.com" required />
              <button type="submit" class="btn btn-gold px-4">Subscribe</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Table Reservations Section -->
  <section id="reservations-section" class="py-5 bg-charcoal border-top" style="border-color:var(--border-gold)!important;">
    <div class="container py-3">
      <div class="row g-4 align-items-start">
        <div class="col-lg-6">
          <div class="eyebrow mb-2">Dine With Us</div>
          <h2 class="section-heading mb-3">Table Reservations</h2>
          <p class="text-muted-lux mb-4">
            Reserve a table for intimate dinners, family gatherings, or chef counter tasting evenings.
          </p>
          <div class="glass-box p-4">
            <h5 class="text-gold mb-3"><i class="fa-solid fa-clock me-2"></i>Dining Hours</h5>
            <div class="d-flex justify-content-between small py-2 border-bottom border-secondary border-opacity-25">
              <span class="text-muted-lux">Monday – Thursday</span>
              <span class="text-cream fw-semibold">12:30 PM – 11:30 PM</span>
            </div>
            <div class="d-flex justify-content-between small py-2 border-bottom border-secondary border-opacity-25">
              <span class="text-muted-lux">Friday – Saturday</span>
              <span class="text-cream fw-semibold">12:30 PM – 12:30 AM</span>
            </div>
            <div class="d-flex justify-content-between small pt-2">
              <span class="text-muted-lux">Sunday</span>
              <span class="text-gold fw-semibold">01:00 PM – 11:00 PM</span>
            </div>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="glass-box p-4 p-md-5">
            <h4 class="text-cream mb-3">Book a Table</h4>
            <form id="homeReservationForm">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label small text-muted-lux">Customer Name</label>
                  <input type="text" id="resName" class="form-control lux-input" required />
                </div>
                <div class="col-md-6">
                  <label class="form-label small text-muted-lux">Email</label>
                  <input type="email" id="resEmail" class="form-control lux-input" required />
                </div>
                <div class="col-md-6">
                  <label class="form-label small text-muted-lux">Phone</label>
                  <input type="tel" id="resPhone" class="form-control lux-input" required />
                </div>
                <div class="col-md-6">
                  <label class="form-label small text-muted-lux">Number of Guests</label>
                  <select id="resGuests" class="form-select lux-select">
                    <option value="2 Guests">2 Guests</option>
                    <option value="4 Guests">4 Guests</option>
                    <option value="6 Guests">6 Guests</option>
                    <option value="8 Guests">8 Guests</option>
                  </select>
                </div>
                <div class="col-md-6">
                  <label class="form-label small text-muted-lux">Reservation Date</label>
                  <input type="date" id="resDate" class="form-control lux-input" required />
                </div>
                <div class="col-md-6">
                  <label class="form-label small text-muted-lux">Reservation Time</label>
                  <select id="resTime" class="form-select lux-select">
                    <option value="07:00 PM">07:00 PM</option>
                    <option value="08:00 PM">08:00 PM</option>
                    <option value="09:00 PM">09:00 PM</option>
                  </select>
                </div>
                <div class="col-12">
                  <label class="form-label small text-muted-lux">Special Request</label>
                  <textarea id="resRequest" rows="2" class="form-control lux-input" placeholder="Window table, dietary preference, celebration..."></textarea>
                </div>
                <div class="col-12 mt-2">
                  <button type="submit" class="btn btn-gold w-100">Confirm Table Reservation</button>
                </div>
              </div>
            </form>
            <div id="recentReservationNotice" class="mt-3 small text-gold"></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact Section -->
  <section id="contact-section" class="py-5 bg-obsidian border-top" style="border-color:var(--border-gold)!important;">
    <div class="container py-3">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="glass-box p-4 p-md-5">
            <div class="eyebrow mb-2">Get In Touch</div>
            <h2 class="section-heading mb-3">Contact RESTROVA</h2>
            <form id="contactForm">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label small text-muted-lux">Name</label>
                  <input type="text" id="contactName" class="form-control lux-input" required />
                </div>
                <div class="col-md-6">
                  <label class="form-label small text-muted-lux">Email</label>
                  <input type="email" id="contactEmail" class="form-control lux-input" required />
                </div>
                <div class="col-12">
                  <label class="form-label small text-muted-lux">Subject</label>
                  <input type="text" id="contactSubject" class="form-control lux-input" required />
                </div>
                <div class="col-12">
                  <label class="form-label small text-muted-lux">Message</label>
                  <textarea id="contactMessage" rows="4" class="form-control lux-input" required></textarea>
                </div>
                <div class="col-12">
                  <button type="submit" class="btn btn-gold px-5">Send Message</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================================================================
       PROTECTED SECTIONS (UNLOCKED ONLY AFTER LOGIN OR REGISTRATION)
       ======================================================================== -->
  <section id="protected-customer-zone" class="protected-section py-5 bg-charcoal border-top border-warning border-opacity-50">
    <div class="container py-3">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
          <div class="eyebrow mb-2"><i class="fa-solid fa-user-check"></i> Authenticated Member Area</div>
          <h2 class="section-heading mb-0">Order Checkout, Tracking &amp; Customer Dashboard</h2>
        </div>
        <button type="button" class="btn btn-outline-gold btn-sm" onclick="logoutUser()">
          <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
        </button>
      </div>

      <div class="row g-4">
        <!-- Active Cart & Cash on Delivery Checkout -->
        <div class="col-lg-6">
          <div class="glass-box p-4 h-100">
            <h4 class="text-gold mb-3"><i class="fa-solid fa-bag-shopping me-2"></i>Cart &amp; Cash on Delivery Checkout</h4>
            <div id="authCartItems" class="mb-3"></div>
            <div class="border-top border-secondary border-opacity-25 pt-2 mb-3 small">
              <div class="d-flex justify-content-between"><span>Subtotal</span><span id="authSubtotal">$0.00</span></div>
              <div class="d-flex justify-content-between"><span>Delivery</span><span id="authDelivery">$0.00</span></div>
              <div class="d-flex justify-content-between fw-bold text-gold fs-6 pt-1"><span>Total</span><span id="authTotal">$0.00</span></div>
            </div>

            <form id="authCheckoutForm">
              <div class="row g-2">
                <div class="col-sm-6"><input type="text" id="authChkName" class="form-control lux-input form-control-sm" placeholder="Customer Name" required /></div>
                <div class="col-sm-6"><input type="email" id="authChkEmail" class="form-control lux-input form-control-sm" placeholder="Email" required /></div>
                <div class="col-sm-6"><input type="tel" id="authChkPhone" class="form-control lux-input form-control-sm" placeholder="Phone Number" required /></div>
                <div class="col-sm-6"><input type="text" id="authChkCity" class="form-control lux-input form-control-sm" placeholder="City" required /></div>
                <div class="col-12"><input type="text" id="authChkAddress" class="form-control lux-input form-control-sm" placeholder="Delivery Address" required /></div>
                <div class="col-12"><input type="text" id="authChkNotes" class="form-control lux-input form-control-sm" placeholder="Order Notes (Optional)" /></div>
                <div class="col-12 mt-2">
                  <button type="submit" class="btn btn-gold w-100">Place Order (Cash on Delivery)</button>
                </div>
              </div>
            </form>
          </div>
        </div>

        <!-- Order Tracking & Profile -->
        <div class="col-lg-6">
          <div class="glass-box p-4 mb-4">
            <h4 class="text-saffron mb-3"><i class="fa-solid fa-truck-fast me-2"></i>My Orders &amp; Live Status Tracking</h4>
            <div id="authOrdersList" class="small"></div>
          </div>

          <div class="glass-box p-4">
            <h5 class="text-gold mb-3"><i class="fa-solid fa-user-pen me-2"></i>Customer Profile</h5>
            <form id="authProfileForm" class="row g-2">
              <div class="col-sm-6"><input type="text" id="authProfName" class="form-control lux-input form-control-sm" required /></div>
              <div class="col-sm-6"><input type="tel" id="authProfPhone" class="form-control lux-input form-control-sm" placeholder="Phone" /></div>
              <div class="col-12"><button type="submit" class="btn btn-outline-gold btn-sm">Update Profile</button></div>
            </form>
          </div>

          <div class="glass-box p-4 mt-4" id="adminRequestBox">
            <h5 class="text-gold mb-2"><i class="fa-solid fa-user-shield me-2"></i>Become an Admin</h5>
            <p class="small text-muted-lux">Request admin access to manage RESTROVA. Your request will be reviewed by the Main Admin.</p>
            <button type="button" class="btn btn-gold btn-sm" id="adminRequestButton" onclick="submitAdminRequest()">Request Admin Access</button>
            <div id="adminRequestStatus" class="small mt-3"></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Admin Dashboard (Visible ONLY when signed in as Admin) -->
  <section id="protected-admin-zone" class="protected-section py-5 bg-obsidian border-top border-warning">
    <div class="container py-3">
      <div class="eyebrow mb-2"><i class="fa-solid fa-shield-halved"></i> Admin Control Panel</div>
      <h2 class="section-heading mb-4">RESTROVA Admin Dashboard</h2>

      <div class="row g-3 mb-4" id="adminStatsRow"></div>

      <div class="row g-4 mb-4">
        <div class="col-lg-6">
          <div class="glass-box p-4">
            <h5 class="text-gold mb-3">Daily Revenue ($)</h5>
            <canvas id="revChartCanvas" height="190"></canvas>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="glass-box p-4">
            <h5 class="text-saffron mb-3">Monthly Orders</h5>
            <canvas id="ordChartCanvas" height="190"></canvas>
          </div>
        </div>
      </div>

      <div class="glass-box p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
          <h5 class="text-gold mb-0">Registered Users</h5>
          <span class="small text-muted-lux" id="adminUserSummary">Loading users...</span>
        </div>
        <div class="table-responsive">
          <table class="table table-dark table-hover small align-middle mb-0">
            <thead><tr class="text-gold"><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Registered</th></tr></thead>
            <tbody id="adminUsersBody"><tr><td colspan="6" class="text-center">Loading users...</td></tr></tbody>
          </table>
        </div>
      </div>

      <div class="glass-box p-4 mb-4 d-none" id="adminRequestsPanel">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
          <h5 class="text-gold mb-0"><i class="fa-solid fa-user-shield me-2"></i>Admin Access Requests</h5>
          <span class="small text-muted-lux" id="adminRequestSummary">Loading requests...</span>
        </div>
        <div class="table-responsive">
          <table class="table table-dark table-hover small align-middle mb-0">
            <thead><tr class="text-gold"><th>ID</th><th>Name</th><th>Email</th><th>Status</th><th>Requested At</th><th>Action</th></tr></thead>
            <tbody id="adminRequestsBody"><tr><td colspan="6" class="text-center">No requests loaded.</td></tr></tbody>
          </table>
        </div>
      </div>

      <div class="glass-box p-4">
        <h5 class="text-gold mb-3">Orders Status Management</h5>
        <div class="table-responsive">
          <table class="table table-dark table-hover small align-middle mb-0">
            <thead>
              <tr class="text-gold"><th>Order #</th><th>Customer</th><th>Total</th><th>Status</th><th>Action</th></tr>
            </thead>
            <tbody id="adminOrdersBody"></tbody>
          </table>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="py-4 border-top" style="background:#070709;border-color:var(--border-gold)!important;">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2 small text-muted-lux">
      <span><strong class="text-cream">RESTROVA</strong> &bull; Fine Dining &amp; Online Ordering</span>
      <span>Burgers &bull; Pizza &bull; Pasta &bull; Sandwiches &bull; BBQ &bull; Rice &amp; Biryani &bull; Desserts &bull; Beverages &bull; Fast Food</span>
    </div>
  </footer>

  <!-- ========================================================================
       DISH DETAILS MODAL
       ======================================================================== -->
  <div class="modal fade" id="dishDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content bg-charcoal text-cream border border-warning border-opacity-25 rounded-4">
        <div class="modal-header border-secondary border-opacity-25">
          <h5 class="modal-title text-gold" id="modalDishTitle">Dish Details</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body" id="modalDishBody"></div>
      </div>
    </div>
  </div>

  <!-- ========================================================================
       LOGIN / REGISTER / FORGOT / RESET MODAL (AUTH GATE)
       ======================================================================== -->
  <div class="modal fade" id="authGateModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content bg-charcoal text-cream border border-warning border-opacity-40 rounded-4">
        <div class="modal-header border-secondary border-opacity-25">
          <div>
            <span class="eyebrow mb-1"><i class="fa-solid fa-lock"></i> Account Required</span>
            <h5 class="modal-title text-gold mb-0">Login or Register to RESTROVA</h5>
          </div>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body p-4">
          <div id="authGateAlert" class="alert alert-dark border-warning text-warning small rounded-3 mb-3">
            Please log in or register first to place orders, view your cart/checkout, track orders, or open your dashboard.
          </div>

          <div class="d-flex gap-2 mb-3">
            <button type="button" class="pill-btn active flex-fill" id="tabLoginBtn" onclick="switchAuthTab('login')">Login</button>
            <button type="button" class="pill-btn flex-fill" id="tabRegisterBtn" onclick="switchAuthTab('register')">Register</button>
          </div>

          <!-- Login Form -->
          <form id="modalLoginForm">
            <div class="mb-2">
              <label class="form-label small text-muted-lux">Email</label>
              <input type="email" id="mLoginEmail" class="form-control lux-input" placeholder="guest@restrova.com" required />
            </div>
            <div class="mb-3">
              <label class="form-label small text-muted-lux">Password</label>
              <input type="password" id="mLoginPass" class="form-control lux-input" placeholder="••••••••" required />
            </div>
            <button type="submit" class="btn btn-gold w-100 mb-2">Login</button>
            </form>

          <!-- Register Form -->
          <form id="modalRegisterForm" class="d-none">
            <div class="mb-2">
              <label class="form-label small text-muted-lux">Full Name</label>
              <input type="text" id="mRegName" class="form-control lux-input" required />
            </div>
            <div class="mb-2">
              <label class="form-label small text-muted-lux">Email</label>
              <input type="email" id="mRegEmail" class="form-control lux-input" required />
            </div>
            <div class="mb-2">
              <label class="form-label small text-muted-lux">Password (min 6 chars)</label>
              <input type="password" id="mRegPass" class="form-control lux-input" minlength="6" required />
            </div>
            <div class="mb-3">
              <label class="form-label small text-muted-lux">Confirm Password</label>
              <input type="password" id="mRegPassConfirm" class="form-control lux-input" minlength="6" required />
            </div>
            <button type="submit" class="btn btn-saffron w-100">Create Account &amp; Continue</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Toast Container -->
  <div class="toast-box" id="toastBox"></div>

  <!-- Bootstrap 5.3 JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script src="{{ asset('js/script.js') }}?v={{ filemtime(public_path('js/script.js')) }}"></script>
</body>
</html>