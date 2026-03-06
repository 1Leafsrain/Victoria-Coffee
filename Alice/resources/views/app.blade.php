<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Schwarzkaffee — Victorian Coffee House</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;1,300;1,400&family=IM+Fell+English:ital@0;1&display=swap" rel="stylesheet">
<style>
  :root {
    --ink: #1a1208;
    --parchment: #f5efe2;
    --cream: #ede4cf;
    --sepia: #7a5c3a;
    --gold: #c8a96e;
    --rust: #8b3a2a;
    --smoke: #2e2418;
    --border: rgba(122,92,58,0.25);
    --thin-line: 0.5px solid var(--gold);
  }

  * { margin: 0; padding: 0; box-sizing: border-box; }

  html { scroll-behavior: smooth; }

  body {
    background: var(--parchment);
    color: var(--ink);
    font-family: 'Cormorant Garamond', serif;
    font-size: 17px;
    line-height: 1.7;
    overflow-x: hidden;
  }

  /* NOISE TEXTURE OVERLAY */
  body::before {
    content: '';
    position: fixed;
    inset: 0;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
    pointer-events: none;
    z-index: 9999;
    opacity: 0.6;
  }

  /* ORNAMENTAL DIVIDER */
  .ornament {
    display: flex;
    align-items: center;
    gap: 16px;
    justify-content: center;
    margin: 20px 0;
    color: var(--gold);
    font-size: 13px;
    letter-spacing: 0.2em;
  }
  .ornament::before, .ornament::after {
    content: '';
    flex: 1;
    height: 0.5px;
    background: linear-gradient(to right, transparent, var(--gold), transparent);
    max-width: 120px;
  }

  /* NAV */
  nav {
    position: fixed;
    top: 0; left: 0; right: 0;
    z-index: 100;
    background: rgba(245,239,226,0.92);
    backdrop-filter: blur(8px);
    border-bottom: var(--thin-line);
    padding: 0 48px;
    height: 64px;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .nav-logo {
    font-family: 'Playfair Display', serif;
    font-size: 20px;
    font-style: italic;
    letter-spacing: 0.05em;
    color: var(--ink);
    text-decoration: none;
  }

  .nav-links {
    display: flex;
    gap: 40px;
    list-style: none;
  }

  .nav-links a {
    font-family: 'Cormorant Garamond', serif;
    font-size: 13px;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: var(--sepia);
    text-decoration: none;
    position: relative;
    transition: color 0.3s;
  }

  .nav-links a::after {
    content: '';
    position: absolute;
    bottom: -2px; left: 0; right: 0;
    height: 0.5px;
    background: var(--gold);
    transform: scaleX(0);
    transition: transform 0.4s ease;
  }

  .nav-links a:hover { color: var(--ink); }
  .nav-links a:hover::after { transform: scaleX(1); }

  .nav-cta {
    font-family: 'Cormorant Garamond', serif;
    font-size: 12px;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--parchment);
    background: var(--ink);
    border: none;
    padding: 9px 22px;
    cursor: pointer;
    transition: background 0.3s;
  }
  .nav-cta:hover { background: var(--sepia); }

  /* HERO */
  .hero {
    min-height: 100vh;
    display: grid;
    grid-template-columns: 1fr 1fr;
    padding-top: 64px;
  }

  .hero-left {
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 80px 64px 80px 80px;
    position: relative;
  }

  .hero-left::after {
    content: '';
    position: absolute;
    right: 0; top: 15%; bottom: 15%;
    width: 0.5px;
    background: linear-gradient(to bottom, transparent, var(--gold) 30%, var(--gold) 70%, transparent);
  }

  .hero-eyebrow {
    font-size: 11px;
    letter-spacing: 0.35em;
    text-transform: uppercase;
    color: var(--gold);
    margin-bottom: 28px;
    display: flex;
    align-items: center;
    gap: 12px;
  }
  .hero-eyebrow::before {
    content: '';
    width: 32px; height: 0.5px;
    background: var(--gold);
  }

  .hero-title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(52px, 6vw, 82px);
    line-height: 1.05;
    letter-spacing: -0.01em;
    color: var(--ink);
    margin-bottom: 8px;
  }

  .hero-title em {
    font-style: italic;
    color: var(--sepia);
  }

  .hero-subtitle {
    font-family: 'IM Fell English', serif;
    font-style: italic;
    font-size: 19px;
    color: var(--sepia);
    margin-bottom: 36px;
    opacity: 0.8;
  }

  .hero-body {
    font-size: 15.5px;
    color: var(--sepia);
    max-width: 380px;
    margin-bottom: 48px;
    line-height: 1.8;
  }

  .hero-actions {
    display: flex;
    gap: 20px;
    align-items: center;
  }

  .btn-primary {
    font-family: 'Cormorant Garamond', serif;
    font-size: 12px;
    letter-spacing: 0.22em;
    text-transform: uppercase;
    background: var(--ink);
    color: var(--parchment);
    border: none;
    padding: 14px 36px;
    cursor: pointer;
    transition: all 0.3s;
    position: relative;
    overflow: hidden;
  }
  .btn-primary::before {
    content: '';
    position: absolute;
    inset: 0;
    background: var(--sepia);
    transform: translateX(-100%);
    transition: transform 0.4s ease;
  }
  .btn-primary:hover::before { transform: translateX(0); }
  .btn-primary span { position: relative; z-index: 1; }

  .btn-ghost {
    font-family: 'Cormorant Garamond', serif;
    font-size: 13px;
    letter-spacing: 0.15em;
    color: var(--sepia);
    background: none;
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: color 0.3s;
  }
  .btn-ghost:hover { color: var(--ink); }
  .btn-ghost .arrow { transition: transform 0.3s; }
  .btn-ghost:hover .arrow { transform: translateX(4px); }

  .hero-right {
    position: relative;
    overflow: hidden;
    background: var(--smoke);
  }

  .hero-image-container {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  /* SVG VICTORIAN ILLUSTRATION */
  .hero-illustration {
    width: 65%;
    height: auto;
    opacity: 0.85;
    filter: sepia(30%);
  }

  .hero-badge {
    position: absolute;
    bottom: 48px; left: 48px;
    border: var(--thin-line);
    padding: 20px 28px;
    background: rgba(245,239,226,0.08);
    backdrop-filter: blur(4px);
  }
  .hero-badge-year {
    font-family: 'Playfair Display', serif;
    font-size: 36px;
    font-weight: 700;
    color: var(--gold);
    line-height: 1;
  }
  .hero-badge-text {
    font-size: 11px;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: rgba(245,239,226,0.5);
    margin-top: 4px;
  }

  /* MARQUEE */
  .marquee-section {
    border-top: var(--thin-line);
    border-bottom: var(--thin-line);
    background: var(--ink);
    padding: 14px 0;
    overflow: hidden;
  }
  .marquee-track {
    display: flex;
    gap: 0;
    animation: marquee 20s linear infinite;
    white-space: nowrap;
  }
  .marquee-item {
    font-size: 11px;
    letter-spacing: 0.3em;
    text-transform: uppercase;
    color: var(--gold);
    padding: 0 48px;
    flex-shrink: 0;
  }
  .marquee-dot {
    color: var(--rust);
    padding: 0 8px;
  }
  @keyframes marquee {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
  }

  /* SECTION BASE */
  section { padding: 120px 80px; }

  .section-label {
    font-size: 10px;
    letter-spacing: 0.4em;
    text-transform: uppercase;
    color: var(--gold);
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 16px;
  }
  .section-label::after {
    content: '';
    width: 40px; height: 0.5px;
    background: var(--gold);
  }

  .section-title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(36px, 4vw, 52px);
    line-height: 1.1;
    color: var(--ink);
    margin-bottom: 24px;
  }

  /* MENU SECTION */
  .menu-section {
    background: var(--cream);
  }

  .menu-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-bottom: 64px;
  }

  .menu-tabs {
    display: flex;
    gap: 0;
    border: 0.5px solid var(--border);
  }
  .menu-tab {
    font-family: 'Cormorant Garamond', serif;
    font-size: 12px;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    padding: 10px 24px;
    background: none;
    border: none;
    cursor: pointer;
    color: var(--sepia);
    transition: all 0.3s;
    border-right: 0.5px solid var(--border);
  }
  .menu-tab:last-child { border-right: none; }
  .menu-tab.active, .menu-tab:hover {
    background: var(--ink);
    color: var(--parchment);
  }

  .menu-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 2px;
    background: var(--border);
  }

  .menu-card {
    background: var(--parchment);
    padding: 36px 32px;
    position: relative;
    transition: background 0.3s;
    cursor: pointer;
    display: none;
  }
  .menu-card.visible { display: block; }
  .menu-card:hover { background: var(--ink); }
  .menu-card:hover .menu-card-name,
  .menu-card:hover .menu-card-price,
  .menu-card:hover .menu-card-desc { color: var(--parchment); }
  .menu-card:hover .menu-card-line { background: var(--gold); }

  .menu-card-num {
    font-family: 'Playfair Display', serif;
    font-size: 11px;
    color: var(--gold);
    letter-spacing: 0.2em;
    margin-bottom: 20px;
  }
  .menu-card-name {
    font-family: 'Playfair Display', serif;
    font-size: 22px;
    font-style: italic;
    color: var(--ink);
    margin-bottom: 8px;
    transition: color 0.3s;
  }
  .menu-card-line {
    width: 28px; height: 0.5px;
    background: var(--sepia);
    margin: 12px 0;
    transition: background 0.3s;
  }
  .menu-card-desc {
    font-size: 13.5px;
    color: var(--sepia);
    line-height: 1.7;
    margin-bottom: 24px;
    transition: color 0.3s;
  }
  .menu-card-price {
    font-family: 'Playfair Display', serif;
    font-size: 18px;
    color: var(--ink);
    transition: color 0.3s;
  }

  /* ABOUT SECTION */
  .about-section {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0;
    padding: 0;
    min-height: 600px;
  }

  .about-visual {
    background: var(--smoke);
    position: relative;
    overflow: hidden;
    min-height: 600px;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .about-decor {
    position: absolute;
    inset: 40px;
    border: 0.5px solid rgba(200,169,110,0.2);
    pointer-events: none;
  }

  .about-decor::before {
    content: '';
    position: absolute;
    top: -1px; left: 20px; right: 20px;
    height: 1px;
    background: var(--gold);
    opacity: 0.4;
  }
  .about-decor::after {
    content: '';
    position: absolute;
    bottom: -1px; left: 20px; right: 20px;
    height: 1px;
    background: var(--gold);
    opacity: 0.4;
  }

  .about-content {
    padding: 100px 80px;
    display: flex;
    flex-direction: column;
    justify-content: center;
  }

  .about-quote {
    font-family: 'IM Fell English', serif;
    font-style: italic;
    font-size: 24px;
    color: var(--sepia);
    line-height: 1.5;
    border-left: 2px solid var(--gold);
    padding-left: 28px;
    margin: 32px 0;
  }

  .about-text {
    font-size: 15px;
    color: var(--sepia);
    line-height: 1.9;
    margin-bottom: 20px;
  }

  /* STATS ROW */
  .stats-row {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    margin-top: 48px;
    border-top: var(--thin-line);
    padding-top: 36px;
    gap: 0;
  }
  .stat {
    padding-right: 32px;
    border-right: var(--thin-line);
  }
  .stat:last-child { border-right: none; padding-left: 32px; padding-right: 0; }
  .stat:nth-child(2) { padding: 0 32px; }
  .stat-num {
    font-family: 'Playfair Display', serif;
    font-size: 42px;
    font-weight: 700;
    color: var(--ink);
    line-height: 1;
  }
  .stat-label {
    font-size: 11px;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--gold);
    margin-top: 6px;
  }

  /* RESERVATION SECTION */
  .reservation-section {
    background: var(--ink);
    text-align: center;
    padding: 120px 80px;
    position: relative;
    overflow: hidden;
  }

  .reservation-section::before {
    content: '';
    position: absolute;
    top: 40px; left: 40px; right: 40px; bottom: 40px;
    border: 0.5px solid rgba(200,169,110,0.15);
    pointer-events: none;
  }

  .reservation-section .section-label {
    justify-content: center;
    color: var(--gold);
  }
  .reservation-section .section-label::after {
    display: none;
  }
  .reservation-section .section-label::before {
    content: '';
    width: 40px; height: 0.5px;
    background: var(--gold);
  }

  .reservation-section .section-title {
    color: var(--parchment);
    max-width: 600px;
    margin: 0 auto 16px;
  }

  .reservation-desc {
    font-size: 16px;
    color: rgba(245,239,226,0.5);
    max-width: 440px;
    margin: 0 auto 56px;
  }

  .reservation-form {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 2px;
    max-width: 860px;
    margin: 0 auto 24px;
    background: rgba(200,169,110,0.1);
    padding: 2px;
  }

  .form-field {
    display: flex;
    flex-direction: column;
  }

  .form-field label {
    font-size: 9px;
    letter-spacing: 0.3em;
    text-transform: uppercase;
    color: var(--gold);
    padding: 14px 20px 4px;
    background: var(--smoke);
  }

  .form-field input, .form-field select {
    font-family: 'Cormorant Garamond', serif;
    font-size: 15px;
    color: var(--parchment);
    background: var(--smoke);
    border: none;
    padding: 4px 20px 14px;
    outline: none;
    appearance: none;
    width: 100%;
  }

  .form-field select option {
    background: var(--smoke);
  }

  .btn-reserve {
    font-family: 'Cormorant Garamond', serif;
    font-size: 12px;
    letter-spacing: 0.25em;
    text-transform: uppercase;
    background: var(--gold);
    color: var(--ink);
    border: none;
    padding: 18px 48px;
    cursor: pointer;
    margin-top: 8px;
    transition: background 0.3s;
    font-weight: 600;
  }
  .btn-reserve:hover { background: var(--parchment); }

  /* TESTIMONIALS */
  .testimonials-section {
    padding: 120px 80px;
    background: var(--parchment);
  }

  .testimonials-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 40px;
    margin-top: 64px;
  }

  .testimonial {
    padding: 40px;
    border: 0.5px solid var(--border);
    position: relative;
  }

  .testimonial::before {
    content: '\201C';
    font-family: 'Playfair Display', serif;
    font-size: 80px;
    color: var(--gold);
    opacity: 0.3;
    position: absolute;
    top: 20px; left: 28px;
    line-height: 1;
  }

  .testimonial-text {
    font-family: 'IM Fell English', serif;
    font-style: italic;
    font-size: 16px;
    color: var(--sepia);
    line-height: 1.7;
    margin-bottom: 28px;
    padding-top: 36px;
  }

  .testimonial-author {
    display: flex;
    align-items: center;
    gap: 14px;
  }

  .author-avatar {
    width: 40px; height: 40px;
    border-radius: 50%;
    background: var(--cream);
    border: 0.5px solid var(--gold);
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Playfair Display', serif;
    font-size: 16px;
    color: var(--sepia);
    font-style: italic;
  }

  .author-name {
    font-family: 'Playfair Display', serif;
    font-size: 15px;
    font-style: italic;
    color: var(--ink);
  }
  .author-title {
    font-size: 11px;
    letter-spacing: 0.15em;
    color: var(--gold);
    text-transform: uppercase;
  }

  /* FOOTER */
  footer {
    background: var(--smoke);
    padding: 80px;
    border-top: var(--thin-line);
  }

  .footer-top {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr 1fr;
    gap: 60px;
    margin-bottom: 64px;
    padding-bottom: 64px;
    border-bottom: 0.5px solid rgba(200,169,110,0.1);
  }

  .footer-brand {
    font-family: 'Playfair Display', serif;
    font-size: 28px;
    font-style: italic;
    color: var(--parchment);
    margin-bottom: 16px;
  }

  .footer-tagline {
    font-size: 13px;
    color: rgba(245,239,226,0.4);
    line-height: 1.8;
    max-width: 260px;
  }

  .footer-col-title {
    font-size: 10px;
    letter-spacing: 0.3em;
    text-transform: uppercase;
    color: var(--gold);
    margin-bottom: 24px;
  }

  .footer-links {
    list-style: none;
    display: flex;
    flex-direction: column;
    gap: 12px;
  }

  .footer-links a {
    font-size: 14px;
    color: rgba(245,239,226,0.5);
    text-decoration: none;
    transition: color 0.3s;
    letter-spacing: 0.05em;
  }
  .footer-links a:hover { color: var(--parchment); }

  .footer-bottom {
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .footer-copy {
    font-size: 11px;
    letter-spacing: 0.15em;
    color: rgba(245,239,226,0.25);
  }

  .footer-tech {
    font-size: 11px;
    letter-spacing: 0.1em;
    color: rgba(245,239,226,0.2);
    display: flex;
    gap: 20px;
  }
  .footer-tech span {
    padding: 5px 12px;
    border: 0.5px solid rgba(200,169,110,0.1);
  }

  /* ANIMATIONS */
  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
  }

  .hero-eyebrow { animation: fadeUp 0.8s ease 0.1s both; }
  .hero-title { animation: fadeUp 0.8s ease 0.25s both; }
  .hero-subtitle { animation: fadeUp 0.8s ease 0.4s both; }
  .hero-body { animation: fadeUp 0.8s ease 0.55s both; }
  .hero-actions { animation: fadeUp 0.8s ease 0.7s both; }
  .hero-badge { animation: fadeUp 0.8s ease 0.9s both; }

  /* RESPONSIVE */
  @media (max-width: 1024px) {
    nav { padding: 0 24px; }
    .nav-links { gap: 24px; }
    section { padding: 80px 40px; }
    .hero { grid-template-columns: 1fr; }
    .hero-left { padding: 60px 40px; }
    .hero-left::after { display: none; }
    .hero-right { min-height: 400px; }
    .about-section { grid-template-columns: 1fr; }
    .menu-grid { grid-template-columns: repeat(2, 1fr); }
    .reservation-form { grid-template-columns: repeat(2, 1fr); }
    .testimonials-grid { grid-template-columns: 1fr; }
    .footer-top { grid-template-columns: 1fr 1fr; }
  }
</style>
</head>
<body>

<!-- NAVIGATION -->
<nav>
  <a href="#" class="nav-logo">Schwarzkaffee</a>
  <ul class="nav-links">
    <li><a href="#menu">Menu</a></li>
    <li><a href="#tentang">Kisah Kami</a></li>
    <li><a href="#reservasi">Reservasi</a></li>
    <li><a href="#kontak">Kontak</a></li>
  </ul>
  <button class="nav-cta">Pesan Meja</button>
</nav>

<!-- HERO -->
<section class="hero" style="padding:0;">
  <div class="hero-left">
    <div class="hero-eyebrow">Est. 1887 — Bandung, Jawa Barat</div>
    <h1 class="hero-title">Di mana <em>Waktu</em><br>Berhenti</h1>
    <p class="hero-subtitle">A Victorian Coffee House</p>
    <p class="hero-body">
      Sebuah ruang persemayaman bagi jiwa-jiwa pencari keteduhan. 
      Kami menyeduh kopi dengan cara kuno, dalam suasana yang membawa Anda 
      ke era keemasan abad kesembilan belas.
    </p>
    <div class="hero-actions">
      <button class="btn-primary" onclick="document.getElementById('menu').scrollIntoView({behavior:'smooth'})">
        <span>Jelajahi Menu</span>
      </button>
      <button class="btn-ghost" onclick="document.getElementById('tentang').scrollIntoView({behavior:'smooth'})">
        Kisah Kami <span class="arrow">→</span>
      </button>
    </div>
  </div>
  <div class="hero-right">
    <div class="hero-image-container">
      <!-- Victorian Coffee Illustration SVG -->
      <svg class="hero-illustration" viewBox="0 0 400 500" fill="none" xmlns="http://www.w3.org/2000/svg">
        <!-- Steam lines -->
        <path d="M160 140 Q155 120 160 100 Q165 80 160 60" stroke="#c8a96e" stroke-width="1" fill="none" opacity="0.5">
          <animate attributeName="d" values="M160 140 Q155 120 160 100 Q165 80 160 60;M160 140 Q165 120 160 100 Q155 80 160 60;M160 140 Q155 120 160 100 Q165 80 160 60" dur="3s" repeatCount="indefinite"/>
        </path>
        <path d="M185 130 Q180 110 185 90 Q190 70 185 50" stroke="#c8a96e" stroke-width="1" fill="none" opacity="0.4">
          <animate attributeName="d" values="M185 130 Q190 110 185 90 Q180 70 185 50;M185 130 Q180 110 185 90 Q190 70 185 50;M185 130 Q190 110 185 90 Q180 70 185 50" dur="2.5s" repeatCount="indefinite"/>
        </path>
        <path d="M210 135 Q205 115 210 95 Q215 75 210 55" stroke="#c8a96e" stroke-width="1" fill="none" opacity="0.35">
          <animate attributeName="d" values="M210 135 Q215 115 210 95 Q205 75 210 55;M210 135 Q205 115 210 95 Q215 75 210 55;M210 135 Q215 115 210 95 Q205 75 210 55" dur="3.5s" repeatCount="indefinite"/>
        </path>

        <!-- Cup -->
        <ellipse cx="185" cy="145" rx="60" ry="18" fill="#3a2810" stroke="#c8a96e" stroke-width="0.8"/>
        <path d="M125 145 L130 195 Q185 215 240 195 L245 145" fill="#2e2010" stroke="#c8a96e" stroke-width="0.8"/>
        <path d="M125 145 Q185 158 245 145" stroke="#c8a96e" stroke-width="0.5" fill="none"/>

        <!-- Handle -->
        <path d="M245 155 Q275 155 275 175 Q275 195 245 190" stroke="#c8a96e" stroke-width="1.5" fill="none"/>

        <!-- Saucer -->
        <ellipse cx="185" cy="202" rx="75" ry="14" fill="#3a2810" stroke="#c8a96e" stroke-width="0.8"/>
        <ellipse cx="185" cy="202" rx="65" ry="11" fill="none" stroke="#c8a96e" stroke-width="0.4" opacity="0.4"/>

        <!-- Coffee surface -->
        <ellipse cx="185" cy="145" rx="55" ry="14" fill="#1a0d00"/>
        <ellipse cx="185" cy="145" rx="30" ry="8" fill="#2a1500" opacity="0.6"/>

        <!-- Latte art - leaf pattern -->
        <path d="M185 138 Q190 143 185 148 Q180 143 185 138" fill="#7a5c3a" opacity="0.5"/>
        <path d="M178 141 Q185 143 192 141" stroke="#7a5c3a" stroke-width="0.5" fill="none" opacity="0.4"/>

        <!-- Ornamental frame top -->
        <rect x="60" y="240" width="250" height="0.5" fill="#c8a96e" opacity="0.3"/>
        
        <!-- Victorian ornament -->
        <path d="M185 248 L192 256 L185 264 L178 256 Z" fill="none" stroke="#c8a96e" stroke-width="0.8" opacity="0.5"/>
        <circle cx="185" cy="256" r="3" fill="#c8a96e" opacity="0.3"/>

        <!-- Typography element -->
        <text x="185" y="295" text-anchor="middle" fill="#c8a96e" font-family="serif" font-size="11" opacity="0.5" letter-spacing="8">SCHWARZKAFFEE</text>
        <text x="185" y="315" text-anchor="middle" fill="#c8a96e" font-family="serif" font-size="7" opacity="0.3" letter-spacing="4" font-style="italic">— Kedai Kopi Victoria —</text>

        <rect x="60" y="325" width="250" height="0.5" fill="#c8a96e" opacity="0.3"/>

        <!-- Bottom ornamental border -->
        <path d="M60 335 Q122.5 345 185 335 Q247.5 325 310 335" stroke="#c8a96e" stroke-width="0.5" fill="none" opacity="0.25"/>

        <!-- Corner ornaments -->
        <path d="M60 240 L60 250 L70 250" stroke="#c8a96e" stroke-width="0.8" fill="none" opacity="0.4"/>
        <path d="M310 240 L310 250 L300 250" stroke="#c8a96e" stroke-width="0.8" fill="none" opacity="0.4"/>
        <path d="M60 335 L60 325 L70 325" stroke="#c8a96e" stroke-width="0.8" fill="none" opacity="0.4"/>
        <path d="M310 335 L310 325 L300 325" stroke="#c8a96e" stroke-width="0.8" fill="none" opacity="0.4"/>

        <!-- Botanical element - leaves -->
        <path d="M70 380 Q85 360 100 370 Q90 385 70 380Z" fill="#3a4a2a" opacity="0.25"/>
        <path d="M75 380 Q87 367 98 372" stroke="#5a6a3a" stroke-width="0.5" fill="none" opacity="0.3"/>
        <path d="M60 390 Q80 365 105 375 Q92 395 60 390Z" fill="#3a4a2a" opacity="0.2"/>
        
        <path d="M270 380 Q255 360 240 370 Q250 385 270 380Z" fill="#3a4a2a" opacity="0.25"/>
        <path d="M265 380 Q253 367 242 372" stroke="#5a6a3a" stroke-width="0.5" fill="none" opacity="0.3"/>
        <path d="M280 390 Q260 365 235 375 Q248 395 280 390Z" fill="#3a4a2a" opacity="0.2"/>
      </svg>
    </div>
    <div class="hero-badge">
      <div class="hero-badge-year">1887</div>
      <div class="hero-badge-text">Warisan yang Tak Lekang</div>
    </div>
  </div>
</section>

<!-- MARQUEE -->
<div class="marquee-section">
  <div class="marquee-track">
    <span class="marquee-item">Arabika Gayo</span><span class="marquee-dot">✦</span>
    <span class="marquee-item">Toraja Kalosi</span><span class="marquee-dot">✦</span>
    <span class="marquee-item">Flores Bajawa</span><span class="marquee-dot">✦</span>
    <span class="marquee-item">Java Preanger</span><span class="marquee-dot">✦</span>
    <span class="marquee-item">Mandheling</span><span class="marquee-dot">✦</span>
    <span class="marquee-item">Kintamani Bali</span><span class="marquee-dot">✦</span>
    <span class="marquee-item">Arabika Gayo</span><span class="marquee-dot">✦</span>
    <span class="marquee-item">Toraja Kalosi</span><span class="marquee-dot">✦</span>
    <span class="marquee-item">Flores Bajawa</span><span class="marquee-dot">✦</span>
    <span class="marquee-item">Java Preanger</span><span class="marquee-dot">✦</span>
    <span class="marquee-item">Mandheling</span><span class="marquee-dot">✦</span>
    <span class="marquee-item">Kintamani Bali</span><span class="marquee-dot">✦</span>
  </div>
</div>

<!-- MENU -->
<section id="menu" class="menu-section">
  <div class="menu-header">
    <div>
      <div class="section-label">Persembahan Kami</div>
      <h2 class="section-title">Menu Pilihan</h2>
    </div>
    <div class="menu-tabs">
      <button class="menu-tab active" onclick="filterMenu('semua', this)">Semua</button>
      <button class="menu-tab" onclick="filterMenu('panas', this)">Panas</button>
      <button class="menu-tab" onclick="filterMenu('dingin', this)">Dingin</button>
      <button class="menu-tab" onclick="filterMenu('makanan', this)">Makanan</button>
    </div>
  </div>

  <div class="menu-grid" id="menuGrid">
    <!-- Hot drinks -->
    <div class="menu-card visible" data-cat="panas">
      <div class="menu-card-num">No. 01</div>
      <div class="menu-card-name">Black Victorian</div>
      <div class="menu-card-line"></div>
      <div class="menu-card-desc">Single origin Arabika Gayo, diseduh dengan metode pour-over ala Victorian. Hitam pekat, aroma seperti kenangan.</div>
      <div class="menu-card-price">Rp 38.000</div>
    </div>

    <div class="menu-card visible" data-cat="panas">
      <div class="menu-card-num">No. 02</div>
      <div class="menu-card-name">Café au Lait</div>
      <div class="menu-card-line"></div>
      <div class="menu-card-desc">Kopi Toraja dengan susu segar yang dipanaskan perlahan di atas bara kayu. Perpaduan klasik yang tak lekang waktu.</div>
      <div class="menu-card-price">Rp 45.000</div>
    </div>

    <div class="menu-card visible" data-cat="panas">
      <div class="menu-card-num">No. 03</div>
      <div class="menu-card-name">Kapuchino Victoria</div>
      <div class="menu-card-line"></div>
      <div class="menu-card-desc">Double espresso dengan busa susu yang disusun setinggi mahkota. Ditaburi cacao dari Jawa Tengah.</div>
      <div class="menu-card-price">Rp 52.000</div>
    </div>

    <!-- Cold drinks -->
    <div class="menu-card visible" data-cat="dingin">
      <div class="menu-card-num">No. 04</div>
      <div class="menu-card-name">Cold Drip Noir</div>
      <div class="menu-card-line"></div>
      <div class="menu-card-desc">Diteteskan dalam keheningan selama 12 jam penuh. Sedingin malam musim dingin di London, segelap rahasia.</div>
      <div class="menu-card-price">Rp 58.000</div>
    </div>

    <div class="menu-card visible" data-cat="dingin">
      <div class="menu-card-num">No. 05</div>
      <div class="menu-card-name">Es Kopi Hindia</div>
      <div class="menu-card-line"></div>
      <div class="menu-card-desc">Resep warisan era koloni. Kopi Mandheling encer manis dengan es batu yang dibungkus kain linen.</div>
      <div class="menu-card-price">Rp 42.000</div>
    </div>

    <div class="menu-card visible" data-cat="dingin">
      <div class="menu-card-num">No. 06</div>
      <div class="menu-card-name">Victorian Milk Tea</div>
      <div class="menu-card-line"></div>
      <div class="menu-card-desc">Teh Darjeeling yang diseduh kuat, dicampur susu evaporasi dan batu es. Hidangan sore bagi kaum intelektual.</div>
      <div class="menu-card-price">Rp 40.000</div>
    </div>

    <!-- Food -->
    <div class="menu-card visible" data-cat="makanan">
      <div class="menu-card-num">No. 07</div>
      <div class="menu-card-name">Scone dengan Selai</div>
      <div class="menu-card-line"></div>
      <div class="menu-card-desc">Dipanggang setiap pagi buta. Disajikan dengan selai stroberi buatan sendiri dan krim mentega.</div>
      <div class="menu-card-price">Rp 35.000</div>
    </div>

    <div class="menu-card visible" data-cat="makanan">
      <div class="menu-card-num">No. 08</div>
      <div class="menu-card-name">Roti Brioche</div>
      <div class="menu-card-line"></div>
      <div class="menu-card-desc">Brioche mentega dengan topping aprikot kering dan madu randu. Lembut seperti puisi.</div>
      <div class="menu-card-price">Rp 48.000</div>
    </div>

    <div class="menu-card visible" data-cat="makanan">
      <div class="menu-card-num">No. 09</div>
      <div class="menu-card-name">Kue Spekulaas</div>
      <div class="menu-card-line"></div>
      <div class="menu-card-desc">Biskuit rempah rempah warisan Belanda. Kayu manis, cengkeh, dan jahe bertemu dalam cetakan ukiran kuno.</div>
      <div class="menu-card-price">Rp 28.000</div>
    </div>
  </div>
</section>

<!-- ABOUT -->
<section id="tentang" class="about-section" style="padding:0;">
  <div class="about-visual">
    <div class="about-decor"></div>
    <svg viewBox="0 0 300 400" width="220" fill="none" xmlns="http://www.w3.org/2000/svg">
      <!-- Victorian coffee pot -->
      <path d="M100 160 Q95 100 110 80 Q150 60 190 80 Q205 100 200 160" fill="#2e2010" stroke="#c8a96e" stroke-width="0.8"/>
      <ellipse cx="150" cy="160" rx="50" ry="15" fill="#3a2810" stroke="#c8a96e" stroke-width="0.8"/>
      <path d="M100 160 L95 240 Q150 265 205 240 L200 160" fill="#2e2010" stroke="#c8a96e" stroke-width="0.8"/>
      <!-- Spout -->
      <path d="M100 180 Q70 175 65 195 Q60 215 80 220" stroke="#c8a96e" stroke-width="1.5" fill="none"/>
      <!-- Handle -->
      <path d="M200 175 Q230 175 230 200 Q230 225 200 225" stroke="#c8a96e" stroke-width="1.5" fill="none"/>
      <!-- Lid -->
      <path d="M120 80 Q150 70 180 80" stroke="#c8a96e" stroke-width="0.8" fill="none"/>
      <path d="M135 70 Q150 55 165 70" fill="none" stroke="#c8a96e" stroke-width="0.8"/>
      <circle cx="150" cy="55" r="5" fill="none" stroke="#c8a96e" stroke-width="0.8"/>
      <!-- Decorative band -->
      <path d="M100 200 Q150 213 200 200" stroke="#c8a96e" stroke-width="0.5" fill="none" opacity="0.5"/>
      <!-- Victorian floral pattern on pot -->
      <path d="M130 190 Q140 185 150 190 Q160 195 170 190" stroke="#c8a96e" stroke-width="0.4" fill="none" opacity="0.4"/>
      <circle cx="150" cy="210" r="8" fill="none" stroke="#c8a96e" stroke-width="0.4" opacity="0.3"/>
      <path d="M142 210 L158 210 M150 202 L150 218" stroke="#c8a96e" stroke-width="0.3" opacity="0.25"/>
      <!-- Steam -->
      <path d="M140 75 Q136 60 140 45 Q144 30 140 15" stroke="#c8a96e" stroke-width="0.8" fill="none" opacity="0.4">
        <animate attributeName="d" values="M140 75 Q136 60 140 45 Q144 30 140 15;M140 75 Q144 60 140 45 Q136 30 140 15;M140 75 Q136 60 140 45 Q144 30 140 15" dur="3s" repeatCount="indefinite"/>
      </path>
      <path d="M158 72 Q154 57 158 42 Q162 27 158 12" stroke="#c8a96e" stroke-width="0.8" fill="none" opacity="0.3">
        <animate attributeName="d" values="M158 72 Q162 57 158 42 Q154 27 158 12;M158 72 Q154 57 158 42 Q162 27 158 12;M158 72 Q162 57 158 42 Q154 27 158 12" dur="2.5s" repeatCount="indefinite"/>
      </path>
      <!-- Border frame -->
      <rect x="20" y="280" width="260" height="0.5" fill="#c8a96e" opacity="0.25"/>
      <text x="150" y="310" text-anchor="middle" fill="#c8a96e" font-family="serif" font-size="9" opacity="0.4" letter-spacing="5">WARISAN • 1887</text>
      <rect x="20" y="325" width="260" height="0.5" fill="#c8a96e" opacity="0.25"/>
    </svg>
  </div>

  <div class="about-content">
    <div class="section-label">Kisah Kami</div>
    <h2 class="section-title">Tradisi yang Mengalir<br>dalam Setiap Tegukan</h2>
    <blockquote class="about-quote">
      "Kopi yang baik adalah puisi yang bisa diminum — 
      setiap cangkir adalah bait yang tak berulang."
    </blockquote>
    <p class="about-text">
      Schwarzkaffee lahir dari sebuah percakapan di antara dua pedagang pada tahun 1887. 
      Di sudut sempit Bandung, mereka mendirikan kedai kecil yang menjadi tempat berkumpul 
      para pemikir, seniman, dan penyair era Victorian.
    </p>
    <p class="about-text">
      Lebih dari seabad kemudian, kami masih menjaga resep dan filosofi yang sama: 
      bahwa kopi bukan sekadar minuman, melainkan sebuah ritual — sebuah jeda suci 
      dari hiruk pikuk kehidupan modern.
    </p>

    <div class="stats-row">
      <div class="stat">
        <div class="stat-num">137</div>
        <div class="stat-label">Tahun Berdiri</div>
      </div>
      <div class="stat">
        <div class="stat-num">12</div>
        <div class="stat-label">Origin Kopi</div>
      </div>
      <div class="stat">
        <div class="stat-num">4,800+</div>
        <div class="stat-label">Pelanggan Setia</div>
      </div>
    </div>
  </div>
</section>

<!-- RESERVATION -->
<section id="reservasi" class="reservation-section">
  <div class="section-label">Reservasi Meja</div>
  <h2 class="section-title">Pesan Tempat Duduk<br>Anda</h2>
  <p class="reservation-desc">Setiap sudut ruangan adalah cerita. Pilih tempat favorit Anda, dan biarkan kami menyiapkan sisanya.</p>

  <div class="reservation-form">
    <div class="form-field">
      <label>Nama Tamu</label>
      <input type="text" placeholder="Nama lengkap">
    </div>
    <div class="form-field">
      <label>Tanggal</label>
      <input type="date">
    </div>
    <div class="form-field">
      <label>Waktu</label>
      <select>
        <option>08:00 — Pagi</option>
        <option>10:00 — Siang</option>
        <option>14:00 — Sore</option>
        <option>17:00 — Petang</option>
      </select>
    </div>
    <div class="form-field">
      <label>Jumlah Tamu</label>
      <select>
        <option>1 Orang</option>
        <option>2 Orang</option>
        <option>3–4 Orang</option>
        <option>5+ Orang</option>
      </select>
    </div>
  </div>

  <button class="btn-reserve">Konfirmasi Reservasi</button>
</section>

<!-- TESTIMONIALS -->
<section class="testimonials-section">
  <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:64px;">
    <div>
      <div class="section-label">Kata Mereka</div>
      <h2 class="section-title">Pengakuan Para Tamu</h2>
    </div>
  </div>

  <div class="testimonials-grid">
    <div class="testimonial">
      <p class="testimonial-text">Mengunjungi Schwarzkaffee seperti membuka buku tua yang wangi — setiap halaman membawa kenangan yang belum pernah kau alami, namun terasa sangat familiar.</p>
      <div class="testimonial-author">
        <div class="author-avatar">A</div>
        <div>
          <div class="author-name">Ariana Dewi</div>
          <div class="author-title">Penyair — Bandung</div>
        </div>
      </div>
    </div>

    <div class="testimonial">
      <p class="testimonial-text">Kopi hitamnya adalah yang terbaik yang pernah saya cicipi di Nusantara. Ada kedalaman rasa yang tidak bisa dijelaskan dengan kata-kata biasa — hanya bisa dirasakan.</p>
      <div class="testimonial-author">
        <div class="author-avatar">R</div>
        <div>
          <div class="author-name">Raden Mas Harto</div>
          <div class="author-title">Kolektor Seni — Jogjakarta</div>
        </div>
      </div>
    </div>

    <div class="testimonial">
      <p class="testimonial-text">Interior Victorian yang autentik, kopi yang luar biasa, dan pelayanan seperti berada di zaman keemasan. Saya selalu kembali setiap minggu tanpa gagal.</p>
      <div class="testimonial-author">
        <div class="author-avatar">S</div>
        <div>
          <div class="author-name">Sinta Maharani</div>
          <div class="author-title">Arsitek — Jakarta</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer id="kontak">
  <div class="footer-top">
    <div>
      <div class="footer-brand">Schwarzkaffee</div>
      <p class="footer-tagline">Kedai kopi bergaya Victorian di jantung kota Bandung. Tempat di mana waktu berhenti dan rasa berbicara.</p>
    </div>
    <div>
      <div class="footer-col-title">Navigasi</div>
      <ul class="footer-links">
        <li><a href="#">Beranda</a></li>
        <li><a href="#">Menu</a></li>
        <li><a href="#">Kisah Kami</a></li>
        <li><a href="#">Reservasi</a></li>
        <li><a href="#">Kontak</a></li>
      </ul>
    </div>
    <div>
      <div class="footer-col-title">Kunjungi</div>
      <ul class="footer-links">
        <li><a href="#">Jl. Braga No. 42</a></li>
        <li><a href="#">Bandung, Jawa Barat</a></li>
        <li><a href="#">08:00 – 22:00 WIB</a></li>
        <li><a href="#">Senin – Minggu</a></li>
      </ul>
    </div>
    <div>
      <div class="footer-col-title">Hubungi</div>
      <ul class="footer-links">
        <li><a href="#">+62 22 4207 1887</a></li>
        <li><a href="#">hallo@schwarzkaffee.id</a></li>
        <li><a href="#">@schwarzkaffee_bdg</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <p class="footer-copy">© 1887–2024 Schwarzkaffee. Semua hak dilindungi.</p>
    <div class="footer-tech">
      <span>Laravel 11</span>
      <span>Vue 3</span>
      <span>MySQL 8</span>
    </div>
  </div>
</footer>

<script>
function filterMenu(cat, btn) {
  // Update active tab
  document.querySelectorAll('.menu-tab').forEach(t => t.classList.remove('active'));
  btn.classList.add('active');

  // Show/hide cards
  document.querySelectorAll('.menu-card').forEach(card => {
    if (cat === 'semua' || card.dataset.cat === cat) {
      card.classList.add('visible');
    } else {
      card.classList.remove('visible');
    }
  });
}

// Smooth reveal on scroll
const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.style.animation = 'fadeUp 0.7s ease both';
    }
  });
}, { threshold: 0.1 });

document.querySelectorAll('.menu-card, .testimonial, .stat').forEach(el => {
  el.style.opacity = '0';
  observer.observe(el);
});
</script>
</body>
</html>
