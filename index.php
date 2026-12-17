<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Unique Servicceshere — Grow deeper, garden smarter</title>
  <meta name="description" content="Botanical Earth Craft is an authority blog for gardeners of all levels. Explore deep guides, forest gardening, soil science, plant care, and seasonal wisdom.">
  <meta name="author" content="Botanical Earth Craft">
  <link rel="canonical" href="https://botanicalearthcraft.com/">
  <!-- Open Graph -->
  <meta property="og:title" content="Botanical Earth Craft — Grow deeper, garden smarter">
  <meta property="og:description" content="In-depth gardening guides, forest garden design, soil health, and plant wisdom for the modern grower.">
  <meta property="og:type" content="website">
  <meta property="og:url" content="https://botanicalearthcraft.com/">
  <meta property="og:image" content="https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=1200&q=80">
  <meta name="twitter:card" content="summary_large_image">
  <!-- Structured Data -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Blog",
    "name": "Botanical Earth Craft",
    "description": "Authority gardening blog with deep guides on soil, forest gardens, plant care, and sustainable growing.",
    "url": "https://botanicalearthcraft.com/",
    "publisher": {
      "@type": "Organization",
      "name": "Botanical Earth Craft"
    }
  }
  </script>
  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&family=Lora:ital,wght@0,400;0,500;0,600;1,400&display=swap" rel="stylesheet">
  <style>
    /* ---------- RESET & BASE ---------- */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    :root {
      --yellow-bg: #fef9e7;
      --yellow-soft: #fdf2d0;
      --yellow-accent: #e6b800;
      --yellow-deep: #c99a00;
      --yellow-highlight: #fff4c2;
      --brown-dark: #2d2418;
      --brown-mid: #4a3f2e;
      --green-dark: #1e3a2a;
      --green-mid: #2e5e3e;
      --green-light: #d9e8d4;
      --text-dark: #1e1b14;
      --text-soft: #4a4438;
      --border-light: #efe6cc;
      --card-bg: #ffffff;
      --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.03);
      --shadow-md: 0 8px 24px rgba(0, 0, 0, 0.05);
      --shadow-lg: 0 16px 40px rgba(0, 0, 0, 0.07);
      --radius-sm: 6px;
      --radius-md: 12px;
      --radius-lg: 20px;
      --font-sans: 'Inter', system-ui, -apple-system, sans-serif;
      --font-serif: 'Lora', Georgia, serif;
    }

    body {
      font-family: var(--font-sans);
      background-color: var(--yellow-bg);
      color: var(--text-dark);
      line-height: 1.7;
      font-size: 17px;
      -webkit-font-smoothing: antialiased;
    }

    img {
      max-width: 100%;
      height: auto;
      display: block;
      border-radius: var(--radius-sm);
    }

    a {
      color: var(--green-dark);
      text-decoration: none;
      transition: color 0.15s ease;
    }

    a:hover {
      color: var(--yellow-deep);
      text-decoration: underline;
      text-underline-offset: 3px;
    }

    /* ---------- TYPOGRAPHY ---------- */
    h1, h2, h3, h4 {
      font-family: var(--font-serif);
      font-weight: 500;
      line-height: 1.25;
      color: var(--brown-dark);
      letter-spacing: -0.01em;
    }

    h1 {
      font-size: 2.6rem;
      font-weight: 600;
      margin-bottom: 1rem;
    }

    h2 {
      font-size: 1.9rem;
      margin-bottom: 1rem;
      margin-top: 2.2rem;
    }

    h3 {
      font-size: 1.4rem;
      margin-bottom: 0.75rem;
      margin-top: 1.8rem;
    }

    h4 {
      font-size: 1.15rem;
      margin-bottom: 0.5rem;
      margin-top: 1.2rem;
      font-weight: 600;
    }

    p {
      margin-bottom: 1.2rem;
      color: var(--text-soft);
    }

    ul, ol {
      margin-bottom: 1.2rem;
      padding-left: 1.6rem;
      color: var(--text-soft);
    }

    li {
      margin-bottom: 0.4rem;
    }

    blockquote {
      border-left: 4px solid var(--yellow-accent);
      background: var(--yellow-highlight);
      padding: 1.2rem 1.5rem;
      margin: 1.8rem 0;
      border-radius: 0 var(--radius-sm) var(--radius-sm) 0;
      font-family: var(--font-serif);
      font-style: italic;
      color: var(--brown-mid);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin: 1.8rem 0;
      font-size: 0.95rem;
      background: var(--card-bg);
      border-radius: var(--radius-sm);
      overflow: hidden;
      box-shadow: var(--shadow-sm);
    }

    th {
      background: var(--green-dark);
      color: #fff;
      padding: 0.8rem 1rem;
      text-align: left;
      font-weight: 600;
    }

    td {
      padding: 0.75rem 1rem;
      border-bottom: 1px solid var(--border-light);
      color: var(--text-soft);
    }

    tr:last-child td {
      border-bottom: none;
    }

    /* ---------- LAYOUT ---------- */
    .wrapper {
      max-width: 1280px;
      margin: 0 auto;
      padding: 0 1.5rem;
    }

    .content-grid {
      display: grid;
      grid-template-columns: 1fr 340px;
      gap: 3rem;
      margin: 3rem 0;
    }

    @media (max-width: 900px) {
      .content-grid {
        grid-template-columns: 1fr;
        gap: 2rem;
      }
    }

    /* ---------- HEADER ---------- */
    .site-header {
      background: var(--yellow-soft);
      border-bottom: 1px solid var(--border-light);
      padding: 1.2rem 0;
      position: sticky;
      top: 0;
      z-index: 50;
      backdrop-filter: blur(10px);
      background: rgba(253, 242, 208, 0.92);
    }

    .header-inner {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 1rem;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 0.7rem;
    }

    .brand-icon {
      width: 42px;
      height: 42px;
      background: var(--green-dark);
      border-radius: 50% 50% 50% 0;
      position: relative;
      display: flex;
      align-items: center;
      justify-content: center;
      transform: rotate(-10deg);
    }

    .brand-icon::after {
      content: "🌿";
      font-size: 1.3rem;
      transform: rotate(10deg);
    }

    .brand-name {
      font-family: var(--font-serif);
      font-size: 1.5rem;
      font-weight: 600;
      color: var(--green-dark);
      letter-spacing: -0.02em;
    }

    .brand-tagline {
      font-size: 0.7rem;
      text-transform: uppercase;
      letter-spacing: 0.12em;
      color: var(--brown-mid);
      font-weight: 500;
      display: block;
      margin-top: -2px;
    }

    .main-nav ul {
      display: flex;
      list-style: none;
      gap: 1.8rem;
      padding: 0;
      margin: 0;
      flex-wrap: wrap;
    }

    .main-nav a {
      font-weight: 500;
      font-size: 0.95rem;
      color: var(--brown-dark);
      text-decoration: none;
      position: relative;
    }

    .main-nav a::after {
      content: '';
      position: absolute;
      bottom: -4px;
      left: 0;
      width: 0;
      height: 2px;
      background: var(--yellow-accent);
      transition: width 0.2s ease;
    }

    .main-nav a:hover::after {
      width: 100%;
    }

    .nav-toggle {
      display: none;
      background: none;
      border: 2px solid var(--green-dark);
      border-radius: var(--radius-sm);
      padding: 0.4rem 0.8rem;
      font-size: 1.2rem;
      cursor: pointer;
      color: var(--green-dark);
    }

    @media (max-width: 800px) {
      .main-nav {
        display: none;
        width: 100%;
      }
      .main-nav.active {
        display: block;
      }
      .main-nav ul {
        flex-direction: column;
        gap: 0.8rem;
        padding-top: 1rem;
      }
      .nav-toggle {
        display: block;
      }
    }

    /* ---------- HERO / INTRO ---------- */
    .hero {
      background: linear-gradient(135deg, var(--yellow-soft) 0%, var(--yellow-highlight) 100%);
      padding: 3.5rem 0 3rem;
      border-bottom: 1px solid var(--border-light);
    }

    .hero-grid {
      display: grid;
      grid-template-columns: 1.2fr 0.8fr;
      gap: 2.5rem;
      align-items: center;
    }

    @media (max-width: 800px) {
      .hero-grid {
        grid-template-columns: 1fr;
      }
    }

    .hero h1 {
      font-size: 3rem;
      margin-bottom: 1.2rem;
      line-height: 1.15;
    }

    .hero-sub {
      font-size: 1.15rem;
      color: var(--brown-mid);
      margin-bottom: 1.8rem;
      max-width: 550px;
    }

    .hero-image img {
      border-radius: var(--radius-lg);
      box-shadow: var(--shadow-lg);
      width: 100%;
      height: 320px;
      object-fit: cover;
    }

    .hero-stats {
      display: flex;
      gap: 2rem;
      margin-top: 2rem;
      flex-wrap: wrap;
    }

    .stat-item {
      font-size: 0.9rem;
    }

    .stat-number {
      display: block;
      font-family: var(--font-serif);
      font-size: 1.8rem;
      font-weight: 600;
      color: var(--green-dark);
      line-height: 1.2;
    }

    .stat-label {
      color: var(--brown-mid);
      text-transform: uppercase;
      letter-spacing: 0.06em;
      font-size: 0.7rem;
      font-weight: 600;
    }

    /* ---------- CARDS ---------- */
    .card {
      background: var(--card-bg);
      border-radius: var(--radius-md);
      padding: 1.8rem;
      box-shadow: var(--shadow-sm);
      border: 1px solid var(--border-light);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
      height: 100%;
    }

    .card:hover {
      transform: translateY(-3px);
      box-shadow: var(--shadow-md);
    }

    .card h3 {
      margin-top: 0;
      font-size: 1.3rem;
    }

    .card-meta {
      font-size: 0.8rem;
      color: var(--brown-mid);
      text-transform: uppercase;
      letter-spacing: 0.06em;
      font-weight: 600;
      margin-bottom: 0.6rem;
    }

    .card-img {
      margin: -1.8rem -1.8rem 1.2rem -1.8rem;
      border-radius: var(--radius-md) var(--radius-md) 0 0;
      overflow: hidden;
      height: 180px;
    }

    .card-img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      border-radius: 0;
    }

    /* ---------- SECTION STYLES ---------- */
    .section {
      margin: 4rem 0;
    }

    .section-header {
      display: flex;
      align-items: baseline;
      justify-content: space-between;
      margin-bottom: 2rem;
      flex-wrap: wrap;
      gap: 1rem;
      border-bottom: 2px solid var(--yellow-accent);
      padding-bottom: 0.75rem;
    }

    .section-header h2 {
      margin: 0;
      font-size: 1.8rem;
    }

    .section-header .view-all {
      font-size: 0.9rem;
      font-weight: 600;
      color: var(--green-dark);
    }

    .card-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 1.8rem;
    }

    /* ---------- ARTICLE ---------- */
    .article-full {
      background: var(--card-bg);
      border-radius: var(--radius-lg);
      padding: 2.5rem 3rem;
      box-shadow: var(--shadow-sm);
      border: 1px solid var(--border-light);
      margin-bottom: 2.5rem;
    }

    @media (max-width: 700px) {
      .article-full {
        padding: 1.8rem 1.5rem;
      }
    }

    .article-full h1 {
      font-size: 2.4rem;
      margin-bottom: 0.5rem;
    }

    .article-meta {
      font-size: 0.85rem;
      color: var(--brown-mid);
      margin-bottom: 1.8rem;
      display: flex;
      gap: 1.2rem;
      flex-wrap: wrap;
      align-items: center;
    }

    .article-meta span {
      display: flex;
      align-items: center;
      gap: 0.3rem;
    }

    .article-img {
      margin: 1.8rem 0;
      border-radius: var(--radius-md);
      overflow: hidden;
      box-shadow: var(--shadow-sm);
    }

    .article-img img {
      width: 100%;
      height: auto;
      max-height: 450px;
      object-fit: cover;
      border-radius: 0;
    }

    .article-img figcaption {
      font-size: 0.8rem;
      color: var(--brown-mid);
      padding: 0.6rem 1rem;
      background: var(--yellow-soft);
      text-align: center;
      border-radius: 0 0 var(--radius-sm) var(--radius-sm);
    }

    .callout {
      background: var(--yellow-highlight);
      border-left: 4px solid var(--yellow-accent);
      padding: 1.2rem 1.5rem;
      margin: 1.8rem 0;
      border-radius: 0 var(--radius-sm) var(--radius-sm) 0;
      font-size: 0.95rem;
    }

    .callout strong {
      color: var(--green-dark);
    }

    .tip-box {
      background: var(--green-light);
      border-left: 4px solid var(--green-mid);
      padding: 1.2rem 1.5rem;
      margin: 1.8rem 0;
      border-radius: 0 var(--radius-sm) var(--radius-sm) 0;
      font-size: 0.95rem;
    }

    .tip-box strong {
      color: var(--green-dark);
    }

    /* ---------- SIDEBAR ---------- */
    .sidebar {
      position: sticky;
      top: 100px;
      align-self: start;
    }

    .sidebar-widget {
      background: var(--card-bg);
      border-radius: var(--radius-md);
      padding: 1.5rem;
      box-shadow: var(--shadow-sm);
      border: 1px solid var(--border-light);
      margin-bottom: 1.8rem;
    }

    .sidebar-widget h4 {
      font-family: var(--font-serif);
      font-size: 1.1rem;
      margin-top: 0;
      margin-bottom: 1rem;
      padding-bottom: 0.6rem;
      border-bottom: 2px solid var(--yellow-accent);
    }

    .sidebar-widget ul {
      list-style: none;
      padding: 0;
      margin: 0;
    }

    .sidebar-widget li {
      margin-bottom: 0.7rem;
      font-size: 0.92rem;
      line-height: 1.5;
    }

    .sidebar-widget li a {
      color: var(--text-soft);
    }

    .sidebar-widget li a:hover {
      color: var(--green-dark);
    }

    /* ---------- NEWSLETTER ---------- */
    .newsletter-box {
      background: var(--green-dark);
      color: #fff;
      border-radius: var(--radius-lg);
      padding: 2.5rem 2rem;
      text-align: center;
      margin: 3rem 0;
    }

    .newsletter-box h2 {
      color: #fff;
      margin-top: 0;
    }

    .newsletter-box p {
      color: #d9e8d4;
      max-width: 500px;
      margin: 0 auto 1.5rem;
    }

    .newsletter-form {
      display: flex;
      gap: 0.8rem;
      max-width: 480px;
      margin: 0 auto;
      flex-wrap: wrap;
      justify-content: center;
    }

    .newsletter-form input {
      flex: 1;
      min-width: 200px;
      padding: 0.8rem 1.2rem;
      border: none;
      border-radius: var(--radius-sm);
      font-size: 0.95rem;
      font-family: var(--font-sans);
    }

    .newsletter-form button {
      background: var(--yellow-accent);
      color: var(--brown-dark);
      border: none;
      padding: 0.8rem 1.8rem;
      border-radius: var(--radius-sm);
      font-weight: 600;
      font-size: 0.95rem;
      cursor: pointer;
      transition: background 0.2s ease;
      font-family: var(--font-sans);
    }

    .newsletter-form button:hover {
      background: #f0c800;
    }

    /* ---------- FOOTER ---------- */
    .site-footer {
      background: var(--brown-dark);
      color: #d9d2c2;
      padding: 3.5rem 0 1.5rem;
      margin-top: 4rem;
    }

    .footer-grid {
      display: grid;
      grid-template-columns: 2fr 1fr 1fr 1fr;
      gap: 2.5rem;
      margin-bottom: 2.5rem;
    }

    @media (max-width: 800px) {
      .footer-grid {
        grid-template-columns: 1fr 1fr;
      }
    }

    @media (max-width: 500px) {
      .footer-grid {
        grid-template-columns: 1fr;
      }
    }

    .footer-brand .brand-name {
      color: #fef9e7;
      font-size: 1.4rem;
    }

    .footer-brand p {
      color: #b8ae9a;
      font-size: 0.9rem;
      margin-top: 0.8rem;
      max-width: 300px;
    }

    .footer-col h5 {
      color: #fef9e7;
      font-family: var(--font-serif);
      font-size: 1rem;
      margin-bottom: 1rem;
      font-weight: 500;
    }

    .footer-col ul {
      list-style: none;
      padding: 0;
      margin: 0;
    }

    .footer-col li {
      margin-bottom: 0.6rem;
      font-size: 0.88rem;
    }

    .footer-col a {
      color: #b8ae9a;
    }

    .footer-col a:hover {
      color: var(--yellow-accent);
    }

    .footer-bottom {
      border-top: 1px solid #4a3f2e;
      padding-top: 1.5rem;
      display: flex;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 1rem;
      font-size: 0.8rem;
      color: #8a7f6a;
    }

    .footer-bottom a {
      color: #b8ae9a;
    }

    /* ---------- MISC ---------- */
    .badge {
      display: inline-block;
      background: var(--yellow-accent);
      color: var(--brown-dark);
      font-size: 0.7rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.06em;
      padding: 0.2rem 0.6rem;
      border-radius: 20px;
      margin-right: 0.5rem;
    }

    .fade-in {
      opacity: 0;
      transform: translateY(12px);
      transition: opacity 0.5s ease, transform 0.5s ease;
    }

    .fade-in.visible {
      opacity: 1;
      transform: translateY(0);
    }

    .visually-hidden {
      position: absolute;
      width: 1px;
      height: 1px;
      padding: 0;
      margin: -1px;
      overflow: hidden;
      clip: rect(0, 0, 0, 0);
      border: 0;
    }
  </style>
</head>
<body>
  <!-- ========== HEADER ========== -->
  <header class="site-header">
    <div class="wrapper header-inner">
      <div class="brand">
        <div class="brand-icon" aria-hidden="true"></div>
        <div>
          <span class="brand-name">Unique Servicceshere</span>
          <span class="brand-tagline">Grow deeper · Garden smarter</span>
        </div>
      </div>
      <button class="nav-toggle" aria-label="Toggle navigation" onclick="document.querySelector('.main-nav').classList.toggle('active')">☰</button>
      <nav class="main-nav" aria-label="Main navigation">
        <ul>
          <li><a href="index.html">Home</a></li>
                    <li><a href="about.html">About</a></li>
                    <li><a href="contact.html">Contact</a></li>
                    <li><a href="terms.html">Terms Of Privacy</a></li>
                    <li><a href="privacy.html">Privacy Policy</a></li>
					<li><a href="cookies.html">Cookies Policy</a></li> 
                    <li><a href="disclaimer.html">Disclaimer</a></li>
                    <li><a href="categories.html">Categories</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main>
    <!-- ========== HERO ========== -->
    <section class="hero" id="home">
      <div class="wrapper hero-grid">
        <div>
          <span class="badge">Est. 2018 · Independent</span>
          <h1>Where forest wisdom meets the garden bed.</h1>
          <p class="hero-sub">Botanical Earth Craft is a deep-dive gardening publication for growers who want to understand the <em>why</em> behind the <em>how</em>. From mycorrhizal networks to no-dig beds, we explore the craft of cultivating living landscapes.</p>
          <div class="hero-stats">
            <div class="stat-item">
              <span class="stat-number">240+</span>
              <span class="stat-label">Field guides</span>
            </div>
            <div class="stat-item">
              <span class="stat-number">18k</span>
              <span class="stat-label">Growers reading</span>
            </div>
            <div class="stat-item">
              <span class="stat-number">7 yrs</span>
              <span class="stat-label">Hands in soil</span>
            </div>
          </div>
        </div>
        <div class="hero-image">
          <img src="https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?w=800&q=80" alt="Lush forest garden with layered edible plants and dappled sunlight" loading="eager">
        </div>
      </div>
    </section>

    <!-- ========== MAIN CONTENT AREA ========== -->
    <div class="wrapper content-grid">
      <!-- PRIMARY COLUMN -->
      <div>
        <!-- FEATURED GUIDE -->
        <section class="section fade-in" id="forest">
          <div class="section-header">
            <h2>Featured: The Forest Garden Handbook</h2>
            <a href="#forest" class="view-all">All forest guides →</a>
          </div>
          <article class="article-full">
            <h1>Designing a Temperate Forest Garden: A Complete Guide to Layered Edible Ecosystems</h1>
            <div class="article-meta">
              <span>📅 March 12, 2025</span>
              <span>⏱ 22 min read</span>
              <span>🏷 Forest Gardens</span>
            </div>
            <figure class="article-img">
              <img src="https://images.unsplash.com/photo-1441974231531-c6227db76b6e?w=1000&q=80" alt="Sunlight filtering through a mature forest garden canopy with understory plants">
              <figcaption>A mature temperate forest garden in late spring — seven layers working together.</figcaption>
            </figure>
            <p>A forest garden is not a wild forest. It is a <strong>designed ecosystem</strong> that mimics the structure and function of a young woodland while producing food, medicine, fuel, and habitat. Unlike annual vegetable beds that require yearly replanting, a forest garden is a perennial polyculture that becomes more resilient and self-regulating with age.</p>
            <h2>Why Forest Gardens Matter</h2>
            <p>Conventional agriculture simplifies landscapes. Forest gardens do the opposite — they stack functions. A single apple tree can provide fruit, shade, habitat, leaf litter, and a trellis for climbing beans. When you plant in guilds, you create relationships that reduce pest pressure, build soil, and retain water.</p>
            <blockquote>“The forest garden is the highest form of gardening — it asks not what you can take, but what you can co-create.” — <em>Robert Hart, pioneer of temperate forest gardening</em></blockquote>
            <h3>The Seven Layers</h3>
            <ul>
              <li><strong>Canopy:</strong> Tall fruit and nut trees (apple, pear, walnut, chestnut)</li>
              <li><strong>Sub-canopy:</strong> Smaller fruit trees (plum, cherry, hazel)</li>
              <li><strong>Shrub layer:</strong> Berry bushes (currant, gooseberry, blueberry)</li>
              <li><strong>Herbaceous layer:</strong> Perennial vegetables and herbs (asparagus, comfrey, mint)</li>
              <li><strong>Ground cover:</strong> Creeping plants that protect soil (strawberry, clover, ajuga)</li>
              <li><strong>Rhizosphere:</strong> Root crops and tubers (jerusalem artichoke, groundnut)</li>
              <li><strong>Vertical layer:</strong> Climbers and vines (grape, hop, nasturtium)</li>
            </ul>
            <div class="callout">
              <strong>Field note:</strong> Start small. A 10x10 metre forest garden takes 3–5 years to establish. Begin with the canopy and shrub layers, then fill in the understory as the trees mature.
            </div>
            <h2>Site Selection &amp; Preparation</h2>
            <p>Before you plant a single tree, observe your site for a full year if possible. Note sun angles, water flow, frost pockets, prevailing winds, and existing vegetation. Forest gardens thrive on <strong>well-drained, deep soil</strong> with a pH between 5.5 and 7.0 for most temperate species.</p>
            <h3>Soil Prep Without Tillage</h3>
            <p>Sheet mulching is the forest gardener's best friend. Lay cardboard or newspaper over existing grass, cover with 10–15 cm of compost, then 15–20 cm of wood chips. Plant directly into this layer. The cardboard smothers weeds, the compost feeds soil life, and the wood chips suppress regrowth while slowly decomposing.</p>
            <div class="tip-box">
              <strong>🌱 Tip:</strong> Don't skip the cardboard. Without it, perennial grasses like couch will punch through your mulch for years. Overlap edges by 20 cm.
            </div>
            <figure class="article-img">
              <img src="https://images.unsplash.com/photo-1466692476868-aef1dfb1e735?w=1000&q=80" alt="Hands planting a young fruit tree in a mulched forest garden bed">
              <figcaption>Planting a young pear tree into a sheet-mulched bed — the first step in a 20-year relationship.</figcaption>
            </figure>
            <h2>Choosing Species for Temperate Climates</h2>
            <table>
              <thead>
                <tr><th>Layer</th><th>Species</th><th>Function</th><th>Notes</th></tr>
              </thead>
              <tbody>
                <tr><td>Canopy</td><td>Apple, Pear, Walnut</td><td>Fruit, shade, timber</td><td>Walnut inhibits some neighbours — plant carefully</td></tr>
                <tr><td>Sub-canopy</td><td>Plum, Hazel, Cherry</td><td>Nuts, fruit, early blossom</td><td>Hazel coppices well for stakes</td></tr>
                <tr><td>Shrub</td><td>Currant, Gooseberry, Blueberry</td><td>Berries, habitat</td><td>Blueberries need acidic soil</td></tr>
                <tr><td>Herbaceous</td><td>Comfrey, Asparagus, Lovage</td><td>Nutrient accumulators, food</td><td>Comfrey is a potassium powerhouse</td></tr>
                <tr><td>Ground</td><td>Strawberry, Clover, Mint</td><td>Weed suppression, nitrogen</td><td>Mint spreads aggressively — use pots</td></tr>
                <tr><td>Vertical</td><td>Grape, Hops, Nasturtium</td><td>Food, pest confusion</td><td>Nasturtium traps aphids</td></tr>
              </tbody>
            </table>
            <h2>Guild Design: The Apple Guild Example</h2>
            <p>A guild is a group of plants that support a central element. Here is a classic apple guild:</p>
            <ul>
              <li><strong>Apple tree</strong> — the anchor</li>
              <li><strong>Comfrey</strong> — dynamic accumulator, mulch producer</li>
              <li><strong>Chives</strong> — pest deterrent, edible</li>
              <li><strong>Daffodils</strong> — bulb layer, early nectar</li>
              <li><strong>Clover</strong> — nitrogen fixer, ground cover</li>
              <li><strong>Nasturtium</strong> — aphid trap crop, edible flowers</li>
            </ul>
            <p>This guild works because each plant occupies a different niche, reducing competition and creating multiple yields.</p>
            <h2>Maintenance Through the Years</h2>
            <p>Year 1: Water deeply during dry spells. Keep mulch topped up. Remove competing grass around young trees.</p>
            <p>Year 2–3: Begin light pruning to shape trees. Harvest comfrey for mulch. Allow ground covers to establish.</p>
            <p>Year 4+: The system begins to self-regulate. Your main tasks are harvesting, occasional pruning, and adding mulch. Pests are kept in check by birds, predatory insects, and habitat diversity.</p>
            <div class="callout">
              <strong>Common mistake:</strong> Over-planting in year one. Forest gardens are slow. Give each plant room to mature — you can always add more later.
            </div>
            <h2>Frequently Asked Questions</h2>
            <h3>How long until I get a harvest?</h3>
            <p>Annuals and herbs can be harvested in year one. Berries typically produce in year two or three. Fruit trees take 4–8 years depending on rootstock. The forest garden is a long-term investment.</p>
            <h3>Can I do this in a small backyard?</h3>
            <p>Absolutely. A forest garden can be as small as 5x5 metres. Scale the layers — use dwarf rootstocks, choose compact shrubs, and grow vertically.</p>
            <h3>What about rabbits and deer?</h3>
            <p>Fencing is essential in most areas. Tree guards for trunks and a perimeter fence are the most reliable methods. Diversion plantings can help but are not foolproof.</p>
            <div class="tip-box">
              <strong>📚 Related reading:</strong> <a href="#soil">Building Soil Life: The Underground Economy</a> · <a href="#plants">Perennial Vegetables for the Lazy Gardener</a>
            </div>
          </article>
        </section>

        <!-- SOIL & COMPOST SECTION -->
        <section class="section fade-in" id="soil">
          <div class="section-header">
            <h2>Soil &amp; Compost</h2>
            <a href="#soil" class="view-all">All soil guides →</a>
          </div>
          <div class="card-grid">
            <article class="card">
              <div class="card-img">
                <img src="https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=600&q=80" alt="Rich dark compost held in cupped hands with visible organic matter">
              </div>
              <div class="card-meta">Soil Science</div>
              <h3><a href="#soil">The Living Soil: Understanding the Soil Food Web</a></h3>
              <p>Bacteria, fungi, protozoa, nematodes — your soil is a jungle. Learn how to feed the underground economy and your plants will thrive.</p>
            </article>
            <article class="card">
              <div class="card-img">
                <img src="https://images.unsplash.com/photo-1581578731548-c64695cc6952?w=600&q=80" alt="Thermophilic compost pile steaming in the morning air">
              </div>
              <div class="card-meta">Composting</div>
              <h3><a href="#soil">Hot Composting: A Step-by-Step Tutorial</a></h3>
              <p>Turn waste into black gold in 18 days. The ratios, the temperatures, and the turning schedule that actually works.</p>
            </article>
            <article class="card">
              <div class="card-img">
                <img src="https://images.unsplash.com/photo-1591857177580-dc82b9ac4e1e?w=600&q=80" alt="No-dig garden bed with layers of compost and mulch">
              </div>
              <div class="card-meta">No-Dig</div>
              <h3><a href="#soil">No-Dig Gardening: Why We Stopped Turning Soil</a></h3>
              <p>Tilling destroys fungal networks and releases carbon. Here's how to build fertility without breaking your back.</p>
            </article>
          </div>
        </section>

        <!-- PLANT CARE SECTION -->
        <section class="section fade-in" id="plants">
          <div class="section-header">
            <h2>Plant Care</h2>
            <a href="#plants" class="view-all">All plant guides →</a>
          </div>
          <div class="card-grid">
            <article class="card">
              <div class="card-img">
                <img src="https://images.unsplash.com/photo-1463936575829-25148e1db1b8?w=600&q=80" alt="Pruning shears cutting a branch at the correct angle">
              </div>
              <div class="card-meta">Pruning</div>
              <h3><a href="#plants">Pruning Fruit Trees: The Definitive Guide</a></h3>
              <p>When to prune, where to cut, and the three D's — dead, diseased, damaged. Plus why summer pruning beats winter for apples.</p>
            </article>
            <article class="card">
              <div class="card-img">
                <img src="https://images.unsplash.com/photo-1523348837708-15d4a09cfac2?w=600&q=80" alt="Healthy tomato plant with deep green leaves and fruit">
              </div>
              <div class="card-meta">Vegetables</div>
              <h3><a href="#plants">Growing Tomatoes from Seed to Harvest</a></h3>
              <p>Variety selection, seedling care, transplanting, feeding, and the one mistake that causes blossom end rot.</p>
            </article>
            <article class="card">
              <div class="card-img">
                <img src="https://images.unsplash.com/photo-1509423350716-97f2360af2e4?w=600&q=80" alt="Indoor houseplants with variegated leaves near a bright window">
              </div>
              <div class="card-meta">Houseplants</div>
              <h3><a href="#plants">Houseplant Care: Light, Water, and Humidity</a></h3>
              <p>Stop killing your fiddle leaf fig. Understand what your plants actually need, not what the label says.</p>
            </article>
          </div>
        </section>

        <!-- SEASONAL SECTION -->
        <section class="section fade-in" id="seasonal">
          <div class="section-header">
            <h2>Seasonal Wisdom</h2>
            <a href="#seasonal" class="view-all">All seasonal guides →</a>
          </div>
          <div class="card-grid">
            <article class="card">
              <div class="card-img">
                <img src="https://images.unsplash.com/photo-1508739773434-c26b3d09e071?w=600&q=80" alt="Spring blossom on a fruit tree with blue sky">
              </div>
              <div class="card-meta">Spring</div>
              <h3><a href="#seasonal">Spring Garden Checklist: 24 Tasks for a Strong Start</a></h3>
              <p>From soil testing to seed starting, here's what to do before the last frost.</p>
            </article>
            <article class="card">
              <div class="card-img">
                <img src="https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?w=600&q=80" alt="Summer garden in full bloom with bees pollinating flowers">
              </div>
              <div class="card-meta">Summer</div>
              <h3><a href="#seasonal">Watering Wisely: How to Irrigate Without Waste</a></h3>
              <p>Deep watering, drip lines, ollas, and the best time of day to water.</p>
            </article>
            <article class="card">
              <div class="card-img">
                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=600&q=80" alt="Autumn leaves falling on a garden bed with pumpkins">
              </div>
              <div class="card-meta">Autumn</div>
              <h3><a href="#seasonal">Putting the Garden to Bed: Autumn Preparation</a></h3>
              <p>Leave the leaves, plant garlic, and protect soil life through winter.</p>
            </article>
          </div>
        </section>

        <!-- EDITORIAL HIGHLIGHTS -->
        <section class="section fade-in">
          <div class="section-header">
            <h2>Editorial Highlights</h2>
          </div>
          <div class="card-grid">
            <article class="card">
              <div class="card-img">
                <img src="https://images.unsplash.com/photo-1501004318641-b39e6451bec6?w=600&q=80" alt="Close-up of mycelium growing on forest floor">
              </div>
              <div class="card-meta">Mycology</div>
              <h3><a href="#soil">Mycorrhizal Fungi: The Wood Wide Web</a></h3>
              <p>How fungi connect plants, trade nutrients, and why fungicides are a last resort.</p>
            </article>
            <article class="card">
              <div class="card-img">
                <img src="https://images.unsplash.com/photo-1464226184884-fa280b87c399?w=600&q=80" alt="Water droplets on a leaf with sunlight refracted">
              </div>
              <div class="card-meta">Water</div>
              <h3><a href="#seasonal">Rain Gardens and Swales: Catching Water on Site</a></h3>
              <p>Design earthworks that turn runoff into a resource instead of a problem.</p>
            </article>
            <article class="card">
              <div class="card-img">
                <img src="https://images.unsplash.com/photo-1523301343968-6a6ebf63c672?w=600&q=80" alt="Seed packets and seeds scattered on a wooden table">
              </div>
              <div class="card-meta">Seeds</div>
              <h3><a href="#plants">Saving Seeds: A Beginner's Guide to Seed Sovereignty</a></h3>
              <p>Which plants to save from, how to avoid cross-pollination, and storage that works.</p>
            </article>
          </div>
        </section>

        <!-- NEWSLETTER -->
        <section class="newsletter-box fade-in">
          <h2>The Underground</h2>
          <p>Monthly field notes, new guides, and one practical tip you can use this week. No spam, no fluff — just soil, leaves, and honest growing.</p>
          <form class="newsletter-form" onsubmit="event.preventDefault(); alert('Thank you! You are now subscribed to The Underground.');">
            <input type="email" placeholder="your@email.com" required aria-label="Email address">
            <button type="submit">Subscribe →</button>
          </form>
        </section>
      </div>

      <!-- SIDEBAR -->
      <aside class="sidebar" aria-label="Sidebar">
        <div class="sidebar-widget">
          <h4>🌿 Start Here</h4>
          <ul>
            <li><a href="#forest">Forest Garden Design 101</a></li>
            <li><a href="#soil">No-Dig Gardening for Beginners</a></li>
            <li><a href="#plants">Pruning Fruit Trees Made Simple</a></li>
            <li><a href="#seasonal">Spring Garden Checklist</a></li>
            <li><a href="#soil">Composting at Home: 3 Methods</a></li>
          </ul>
        </div>
        <div class="sidebar-widget">
          <h4>📖 Popular Guides</h4>
          <ul>
            <li><a href="#soil">The Living Soil: Soil Food Web</a></li>
            <li><a href="#plants">Growing Tomatoes: Complete Guide</a></li>
            <li><a href="#forest">Seven Layers of a Forest Garden</a></li>
            <li><a href="#seasonal">Watering Wisely: Irrigation</a></li>
            <li><a href="#plants">Houseplant Care: Light &amp; Water</a></li>
          </ul>
        </div>
        <div class="sidebar-widget">
          <h4>🏷 Browse by Topic</h4>
          <ul>
            <li><a href="#forest">Forest Gardens</a></li>
            <li><a href="#soil">Soil &amp; Compost</a></li>
            <li><a href="#plants">Plant Care</a></li>
            <li><a href="#seasonal">Seasonal</a></li>
            <li><a href="#about">About Us</a></li>
          </ul>
        </div>
        <div class="sidebar-widget">
          <h4>✉️ The Underground</h4>
          <p style="font-size:0.9rem; margin-bottom:1rem;">Monthly field notes and practical tips.</p>
          <form onsubmit="event.preventDefault(); alert('Subscribed!');" style="display:flex; gap:0.5rem; flex-wrap:wrap;">
            <input type="email" placeholder="Email" required style="flex:1; padding:0.5rem 0.8rem; border:1px solid var(--border-light); border-radius:var(--radius-sm); font-size:0.9rem;">
            <button type="submit" style="background:var(--green-dark); color:#fff; border:none; padding:0.5rem 1rem; border-radius:var(--radius-sm); font-weight:600; cursor:pointer;">Join</button>
          </form>
        </div>
      </aside>
    </div>

    <!-- ========== ABOUT / CONTACT / LEGAL SECTIONS ========== -->
    <div class="wrapper">
      <!-- ABOUT -->
      <section class="section fade-in" id="about">
        <div class="section-header">
          <h2>About Botanical Earth Craft</h2>
        </div>
        <div style="background: var(--card-bg); border-radius: var(--radius-lg); padding: 2.5rem 3rem; box-shadow: var(--shadow-sm); border: 1px solid var(--border-light);">
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2.5rem; align-items: center;">
            <div>
              <p>Botanical Earth Craft began in 2018 as a personal notebook — a place to record what worked, what failed, and why. Seven years later, it has grown into a library of field-tested gardening knowledge read by over 18,000 growers each month.</p>
              <p>We are independent, reader-supported, and proudly non-commercial. No sponsored content, no affiliate links disguised as advice. When we recommend a tool or variety, it's because we use it ourselves.</p>
              <p>Our approach is rooted in <strong>ecological literacy</strong>. We believe that understanding soil biology, plant relationships, and water cycles leads to better gardens and a healthier planet. Whether you have a windowsill or ten acres, we're here to help you grow deeper.</p>
              <div class="tip-box">
                <strong>Our promise:</strong> Every guide is written by a human who has dirt under their fingernails. We test, observe, and revise. If something doesn't work, we tell you.
              </div>
            </div>
            <div>
              <img src="https://images.unsplash.com/photo-1466692476868-aef1dfb1e735?w=600&q=80" alt="Hands working rich garden soil with a trowel" style="border-radius: var(--radius-md); width: 100%; height: 300px; object-fit: cover;">
            </div>
          </div>
        </div>
      </section>

      <!-- CONTACT -->
      <section class="section fade-in" id="contact">
        <div class="section-header">
          <h2>Contact</h2>
        </div>
        <div style="background: var(--card-bg); border-radius: var(--radius-lg); padding: 2.5rem 3rem; box-shadow: var(--shadow-sm); border: 1px solid var(--border-light);">
          <p>We love hearing from readers. Whether you have a question, a correction, or a story to share, drop us a line.</p>
          <ul style="list-style: none; padding: 0;">
            <li style="margin-bottom: 0.8rem;"><strong>Email:</strong> hello@botanicalearthcraft.com</li>
            <li style="margin-bottom: 0.8rem;"><strong>Editorial:</strong> editors@botanicalearthcraft.com</li>
            <li style="margin-bottom: 0.8rem;"><strong>Post:</strong> PO Box 441, Greenfield, MA 01301, USA</li>
          </ul>
          <p style="margin-top: 1.5rem; font-size: 0.9rem; color: var(--brown-mid);">We aim to reply within 3 working days. For urgent plant emergencies, please consult your local extension service.</p>
        </div>
      </section>

      <!-- PRIVACY / TERMS / COOKIES -->
      <section class="section fade-in" id="legal">
        <div class="section-header">
          <h2>Privacy, Terms &amp; Cookies</h2>
        </div>
        <div style="background: var(--card-bg); border-radius: var(--radius-lg); padding: 2.5rem 3rem; box-shadow: var(--shadow-sm); border: 1px solid var(--border-light);">
          <h3>Privacy Policy</h3>
          <p>We collect only the data you voluntarily provide (e.g., email address for our newsletter). We never sell or share your information. Our site uses privacy-respecting analytics that do not track individual users. You can request deletion of your data at any time by emailing privacy@botanicalearthcraft.com.</p>
          <h3>Terms of Use</h3>
          <p>All content on Botanical Earth Craft is for informational purposes. Gardening involves inherent risks — always use common sense, wear appropriate protection, and consult local experts for region-specific advice. We are not liable for any loss or damage resulting from the use of our content.</p>
          <h3>Cookie Policy</h3>
          <p>We use a single functional cookie to remember your newsletter subscription preference. No third-party tracking cookies. You can clear cookies at any time via your browser settings.</p>
          <p style="font-size: 0.85rem; color: var(--brown-mid); margin-top: 1.5rem;">Last updated: January 2025.</p>
        </div>
      </section>
    </div>
  </main>

  <!-- ========== FOOTER ========== -->
  <footer class="site-footer">
    <div class="wrapper">
      <div class="footer-grid">
        <div class="footer-brand">
          <span class="brand-name">Botanical Earth Craft</span>
          <p>An independent gardening publication for growers who want to understand the living world beneath their feet.</p>
        </div>
        <div class="footer-col">
          <h5>Explore</h5>
          <ul>
            <li><a href="#forest">Forest Gardens</a></li>
            <li><a href="#soil">Soil &amp; Compost</a></li>
            <li><a href="#plants">Plant Care</a></li>
            <li><a href="#seasonal">Seasonal</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h5>About</h5>
          <ul>
            <li><a href="#about">Our Story</a></li>
            <li><a href="#contact">Contact</a></li>
            <li><a href="#legal">Privacy</a></li>
            <li><a href="#legal">Terms</a></li>
            <li><a href="#legal">Cookies</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h5>Connect</h5>
          <ul>
            <li><a href="#newsletter">Newsletter</a></li>
            <li><a href="#contact">Email Us</a></li>
            <li><a href="#about">Write for Us</a></li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <span>© 2025 Botanical Earth Craft. All rights reserved.</span>
        <span>Made with soil, sunlight, and stubborn hope.</span>
      </div>
    </div>
  </footer>

  <!-- ========== JAVASCRIPT ========== -->
  <script>
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function(e) {
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          e.preventDefault();
          target.scrollIntoView({ behavior: 'smooth', block: 'start' });
          // Close mobile nav if open
          document.querySelector('.main-nav')?.classList.remove('active');
        }
      });
    });

    // Fade-in on scroll
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

    document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));

    // Nav toggle (handled inline via onclick, but ensure aria)
    document.querySelector('.nav-toggle')?.setAttribute('aria-expanded', 'false');
    document.querySelector('.nav-toggle')?.addEventListener('click', function() {
      const expanded = this.getAttribute('aria-expanded') === 'true';
      this.setAttribute('aria-expanded', !expanded);
    });

    // Add a bit of reading progress for article pages (subtle)
    window.addEventListener('scroll', () => {
      const header = document.querySelector('.site-header');
      if (window.scrollY > 80) {
        header.style.boxShadow = '0 2px 12px rgba(0,0,0,0.06)';
      } else {
        header.style.boxShadow = 'none';
      }
    });
  </script>
</body>
</html>
