<?php
/**
 * ThinkAI Builder Carousel Landing Page
 *
 * Shown when no AI-generated site has been published yet.
 * Sells the AI-powered website builder experience with high-end marketing slides.
 */

declare(strict_types=1);

// ── Try to load site name from Studio settings ──
$siteName = 'ThinkAI Builder';
$tagline  = '';

$studioDbPath = __DIR__ . '/_studio/data/studio.db';
if (file_exists($studioDbPath)) {
    try {
        $db = new PDO('sqlite:' . $studioDbPath);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $db->prepare('SELECT key, value FROM settings WHERE key IN (?, ?)');
        $stmt->execute(['site_name', 'site_tagline']);

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $val = json_decode($row['value'], true) ?? $row['value'];
            if ($row['key'] === 'site_name' && !empty($val)) {
                $siteName = $val;
            }
            if ($row['key'] === 'site_tagline' && !empty($val)) {
                $tagline = $val;
            }
        }
    } catch (Throwable $e) {
        // Silently fall back to defaults
    }
}

// ── Check if Studio is installed ──
$configPath = __DIR__ . '/_studio/data/config.json';
$isInstalled = file_exists($configPath);
$studioUrl = $isInstalled ? '/_studio/' : '/_studio/install.php';

// Pre-install: show ThinkAI Builder branding with box icon + default tagline
$isDefault = ($siteName === 'ThinkAI Builder');
if ($isDefault && empty($tagline)) {
    $tagline = 'The AI Website Forge.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($siteName) ?> — Forge Your Digital World</title>
  <style>
    @font-face {
      font-family: 'Inter';
      src: url('/_studio/ui/fonts/inter/Inter-Variable.woff2') format('woff2');
      font-weight: 100 900;
      font-display: swap;
    }

    :root {
      --bg: #09090b;
      --surface: rgba(24, 24, 27, 0.4);
      --border: rgba(255, 255, 255, 0.08);
      --accent: #ea580c;
      --accent-hover: #c2410c;
      --accent-glow: rgba(234, 88, 12, 0.2);
      --text-main: #f4f4f5;
      --text-muted: #a1a1aa;
      --font-sans: 'Inter', system-ui, sans-serif;
    }

    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      font-family: var(--font-sans);
      background-color: var(--bg);
      color: var(--text-main);
      overflow-x: hidden;
      -webkit-font-smoothing: antialiased;
    }

    /* Layout Components */
    nav {
      position: fixed;
      top: 0; width: 100%; height: 72px;
      display: flex; align-items: center; justify-content: space-between;
      padding: 0 5%; z-index: 1000;
      background: rgba(9, 9, 11, 0.6);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid var(--border);
    }

    .logo {
      display: flex; align-items: center; gap: 10px;
      text-decoration: none; color: inherit;
    }

    .logo-icon { width: 28px; height: 28px; color: var(--accent); }
    .logo-text { font-weight: 700; font-size: 1.25rem; letter-spacing: -0.02em; }

    .nav-actions { display: flex; gap: 16px; align-items: center; }

    .btn {
      padding: 10px 20px; border-radius: 10px; font-weight: 600;
      font-size: 0.9rem; text-decoration: none; cursor: pointer;
      transition: all 0.2s ease; border: none;
    }

    .btn-secondary { background: transparent; color: var(--text-main); border: 1px solid var(--border); }
    .btn-secondary:hover { background: var(--surface); border-color: var(--text-muted); }

    .btn-primary { background: var(--accent); color: white; box-shadow: 0 4px 12px var(--accent-glow); }
    .btn-primary:hover { background: var(--accent-hover); transform: translateY(-1px); }

    /* Carousel */
    .carousel-container {
      position: relative;
      height: 100vh;
      width: 100vw;
      overflow: hidden;
    }

    .carousel-track {
      display: flex;
      height: 100%;
      width: 300%; /* 3 slides */
      transition: transform 0.8s cubic-bezier(0.65, 0, 0.35, 1);
    }

    .slide {
      width: 100vw;
      height: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 0 5%;
      position: relative;
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
    }

    .slide::before {
      content: '';
      position: absolute;
      inset: 0;
      background: radial-gradient(circle at center, rgba(9, 9, 11, 0.4) 0%, rgba(9, 9, 11, 0.9) 100%);
      z-index: 1;
    }

    .slide-content { 
      position: relative;
      text-align: center;
      max-width: 900px; 
      z-index: 2; 
      opacity: 0;
      transform: translateY(30px);
      transition: all 0.8s ease 0.4s;
    }

    .slide.active-animation .slide-content {
      opacity: 1;
      transform: translateY(0);
    }

    .slide-title {
      font-size: clamp(3rem, 10vw, 5.5rem);
      font-weight: 900; line-height: 1; letter-spacing: -0.05em;
      margin-bottom: 24px;
      text-shadow: 0 10px 30px rgba(0,0,0,0.5);
    }

    .slide-title span { color: var(--accent); }

    .slide-desc {
      font-size: 1.5rem; color: var(--text-muted);
      margin-bottom: 48px; margin-inline: auto;
      max-width: 650px;
      line-height: 1.6;
    }

    /* Controls */
    .carousel-controls {
      position: absolute;
      bottom: 60px; left: 50%;
      transform: translateX(-50%);
      display: flex; gap: 12px;
      z-index: 10;
    }

    .dot {
      width: 12px; height: 12px;
      background: var(--border);
      border-radius: 50%;
      cursor: pointer;
      transition: all 0.3s ease;
      border: 2px solid transparent;
    }

    .dot.active { border-color: var(--accent); background: transparent; transform: scale(1.2); }

    /* Auth Modals */
    .modal-overlay {
      position: fixed; inset: 0;
      background: rgba(0,0,0,0.85);
      backdrop-filter: blur(12px);
      display: none; align-items: center; justify-content: center;
      z-index: 2000; padding: 20px;
    }

    .modal-overlay.active { display: flex; }

    .modal-card {
      background: #18181b;
      border: 1px solid var(--border);
      width: 100%; max-width: 420px;
      padding: 40px; border-radius: 24px;
      box-shadow: 0 40px 100px rgba(0,0,0,0.6);
      position: relative;
    }

    .modal-close {
      position: absolute; top: 20px; right: 20px;
      background: none; border: none; color: var(--text-muted);
      cursor: pointer; font-size: 1.5rem;
    }

    .modal-title { font-size: 1.75rem; font-weight: 700; margin-bottom: 8px; }
    .modal-subtitle { color: var(--text-muted); margin-bottom: 32px; font-size: 0.95rem; }

    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; margin-bottom: 8px; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); }
    .form-group input {
      width: 100%; padding: 12px 16px; background: rgba(255,255,255,0.03);
      border: 1px solid var(--border); border-radius: 12px;
      color: white; font-size: 1rem; transition: all 0.2s ease;
    }
    .form-group input:focus { border-color: var(--accent); outline: none; background: rgba(255,255,255,0.05); }

    .form-footer { margin-top: 24px; text-align: center; }
    .form-link { color: var(--accent); text-decoration: none; font-weight: 600; font-size: 0.9rem; }

    .error-msg {
      background: rgba(239, 68, 68, 0.1); color: #f87171;
      padding: 12px; border-radius: 8px; font-size: 0.85rem;
      margin-bottom: 20px; display: none;
    }

    /* Responsive */
    @media (max-width: 968px) {
      .slide { flex-direction: column; text-align: center; padding-top: 120px; }
      .slide-visual { margin-top: 40px; }
      .nav-actions { display: none; }
    }
  </style>
</head>
<body>

  <nav>
    <a href="/" class="logo">
      <svg class="logo-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/>
      </svg>
      <span class="logo-text"><?= htmlspecialchars($siteName) ?></span>
    </a>
    <div class="nav-actions">
      <button class="btn btn-secondary" onclick="toggleModal('login')">Sign In</button>
      <button class="btn btn-primary" onclick="toggleModal('register')">Join the Forge</button>
    </div>
  </nav>

  <div class="carousel-container">
    <div class="carousel-track" id="track">
      <!-- Slide 1: AI Assistant -->
      <section class="slide active-animation" style="background-image: url('/assets/slide1.jpg');">
        <div class="slide-content">
          <h1 class="slide-title">Forge with <span>Intelligence</span>.</h1>
          <p class="slide-desc">Experience the first AI-native website builder where the "ghost in the machine" becomes your most powerful creative collaborator.</p>
          <button class="btn btn-primary" style="padding: 16px 40px; font-size: 1.1rem;" onclick="toggleModal('register')">Start Forging Now</button>
        </div>
      </section>

      <!-- Slide 2: Environment -->
      <section class="slide" style="background-image: url('/assets/slide2.jpg');">
        <div class="slide-content">
          <h1 class="slide-title">Engineered for <span>Deep Focus</span>.</h1>
          <p class="slide-desc">A professional dark-mode studio designed for productivity. Let the AI handle the complex syntax while you solve the real problems.</p>
          <button class="btn btn-primary" style="padding: 16px 40px; font-size: 1.1rem;" onclick="toggleModal('register')">Enter the Studio</button>
        </div>
      </section>

      <!-- Slide 3: Interface -->
      <section class="slide" style="background-image: url('/assets/slide3.jpg');">
        <div class="slide-content">
          <h1 class="slide-title">Intuitive. <span>Autonomous</span>. Extraordinary.</h1>
          <p class="slide-desc">From prompt to production in seconds. Witness the convergence of interface and intuition in the most advanced web forge ever built.</p>
          <button class="btn btn-primary" style="padding: 16px 40px; font-size: 1.1rem;" onclick="toggleModal('register')">Join the Community</button>
        </div>
      </section>
    </div>

    <div class="carousel-controls">
      <div class="dot active" onclick="goToSlide(0)"></div>
      <div class="dot" onclick="goToSlide(1)"></div>
      <div class="dot" onclick="goToSlide(2)"></div>
    </div>
  </div>

  <!-- Login Modal -->
  <div id="login-modal" class="modal-overlay">
    <div class="modal-card">
      <button class="modal-close" onclick="closeModals()">&times;</button>
      <h2 class="modal-title">Welcome Back</h2>
      <p class="modal-subtitle">Continue forging your vision.</p>
      <div id="login-error" class="error-msg"></div>
      <form id="login-form" onsubmit="handleAuth(event, 'login')">
        <div class="form-group">
          <label>Email Address</label>
          <input type="email" name="email" placeholder="email@example.com" required>
        </div>
        <div class="form-group">
          <label>Password</label>
          <input type="password" name="password" placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 14px;">Sign In</button>
      </form>
      <div class="form-footer">
        Don't have an account? <a href="#" class="form-link" onclick="toggleModal('register')">Register</a>
      </div>
    </div>
  </div>

  <!-- Register Modal -->
  <div id="register-modal" class="modal-overlay">
    <div class="modal-card">
      <button class="modal-close" onclick="closeModals()">&times;</button>
      <h2 class="modal-title">Join the Forge</h2>
      <p class="modal-subtitle">Start your 14-day free trial today.</p>
      <div id="register-error" class="error-msg"></div>
      <form id="register-form" onsubmit="handleAuth(event, 'register')">
        <div class="form-group">
          <label>Full Name</label>
          <input type="text" name="name" placeholder="John Doe" required>
        </div>
        <div class="form-group">
          <label>Email Address</label>
          <input type="email" name="email" placeholder="email@example.com" required>
        </div>
        <div class="form-group">
          <label>Password</label>
          <input type="password" name="password" placeholder="At least 8 characters" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 14px;">Create Account</button>
      </form>
      <div class="form-footer">
        Already have an account? <a href="#" class="form-link" onclick="toggleModal('login')">Sign In</a>
      </div>
    </div>
  </div>

  <script>
    let currentSlide = 0;
    const track = document.getElementById('track');
    const dots = document.querySelectorAll('.dot');
    const slides = document.querySelectorAll('.slide');

    function goToSlide(index) {
      currentSlide = index;
      track.style.transform = `translateX(-${index * 100}vw)`;
      
      dots.forEach((dot, i) => dot.classList.toggle('active', i === index));
      
      slides.forEach((slide, i) => {
        slide.classList.toggle('active-animation', i === index);
      });
    }

    // Auto Advance
    setInterval(() => {
      goToSlide((currentSlide + 1) % 3);
    }, 8000);

    function toggleModal(type) {
      closeModals();
      document.getElementById(`${type}-modal`).classList.add('active');
    }

    function closeModals() {
      document.querySelectorAll('.modal-overlay').forEach(m => m.classList.remove('active'));
    }

    async function handleAuth(event, type) {
      event.preventDefault();
      const form = event.target;
      const errorEl = document.getElementById(`${type}-error`);
      const btn = form.querySelector('button');
      
      errorEl.style.display = 'none';
      btn.disabled = true;
      btn.innerText = type === 'login' ? 'Signing in...' : 'Creating account...';

      const formData = new FormData(form);
      const data = Object.fromEntries(formData.entries());

      try {
        const response = await fetch(`/_studio/api/router.php?_path=/auth/${type}`, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(data)
        });

        const result = await response.json();

        if (result.ok) {
          window.location.href = '/_studio/';
        } else {
          errorEl.innerText = result.error.message || 'An error occurred. Please try again.';
          errorEl.style.display = 'block';
        }
      } catch (err) {
        errorEl.innerText = 'Network error. Please check your connection.';
        errorEl.style.display = 'block';
      } finally {
        btn.disabled = false;
        btn.innerText = type === 'login' ? 'Sign In' : 'Create Account';
      }
    }
  </script>

</body>
</html>
