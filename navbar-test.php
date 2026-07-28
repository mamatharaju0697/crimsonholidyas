<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Navbar Test</title>
<link href="css/all.min.css" rel="stylesheet">
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: Arial; background: #0d0d0d; color: #f5ede0; overflow-x: hidden; }

.ch-navbar {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  width: 100%;
  z-index: 9999;
  padding: 12px 16px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  background: rgba(13,13,13,0.95);
  border-bottom: 1px solid rgba(200,169,110,0.2);
}

.ch-brand {
  display: flex;
  align-items: center;
  gap: 12px;
  text-decoration: none;
  color: #f5ede0;
  font-weight: bold;
}

.ch-brand img {
  height: 36px;
  width: auto;
}

.nav-links {
  display: none;
}

.nav-right {
  display: flex;
  align-items: center;
  gap: 10px;
}

.search-toggle, .hamburger-btn {
  background: none;
  border: none;
  color: #f5ede0;
  cursor: pointer;
  padding: 6px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 16px;
  transition: color 0.3s;
}

.search-toggle:hover, .hamburger-btn:hover {
  color: #C8A96E;
}

.hamburger-btn {
  flex-direction: column;
  gap: 5px;
}

.hamburger-btn span {
  width: 22px;
  height: 2px;
  background: #f5ede0;
  transition: all 0.3s;
  display: block;
}

.menu-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  width: 100%;
  height: 100vh;
  background: #0d0d0d;
  z-index: 10000;
  display: flex;
  opacity: 0;
  visibility: hidden;
  transition: opacity 0.4s, visibility 0.4s;
}

.menu-overlay.open {
  opacity: 1;
  visibility: visible;
}

.menu-right {
  width: 100%;
  padding: 60px 20px;
  overflow-y: auto;
  display: flex;
  flex-direction: column;
  justify-content: center;
}

.overlay-brand {
  font-size: 24px;
  color: #C8A96E;
  margin-bottom: 20px;
}

.overlay-nav {
  list-style: none;
  padding: 0;
  margin: 0;
}

.overlay-nav li {
  margin-bottom: 15px;
}

.overlay-nav a {
  color: #f5ede0;
  text-decoration: none;
  font-size: 18px;
  display: block;
  padding: 8px 0;
  transition: color 0.3s;
}

.overlay-nav a:hover {
  color: #C8A96E;
}

.menu-close-btn {
  position: absolute;
  top: 20px;
  right: 20px;
  cursor: pointer;
  font-size: 28px;
  color: #f5ede0;
  width: 36px;
  height: 36px;
  display: flex;
  align-items: center;
  justify-content: center;
  border: 1px solid #f5ede0;
  border-radius: 50%;
  transition: all 0.3s;
}

.menu-close-btn:hover {
  background: #FF5733;
  border-color: #FF5733;
}

.hero {
  margin-top: 60px;
  padding: 40px 20px;
  text-align: center;
  min-height: 100vh;
  background: linear-gradient(135deg, #1a1a1a, #0d0d0d);
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
}

.hero h1 {
  font-size: 32px;
  color: #C8A96E;
  margin-bottom: 20px;
}

.hero p {
  font-size: 16px;
  color: #f5ede0;
  margin: 10px 0;
}

.viewport-info {
  background: rgba(255,87,51,0.1);
  border: 1px solid #FF5733;
  padding: 15px;
  border-radius: 5px;
  margin-top: 20px;
  font-family: monospace;
}
</style>
</head>
<body>

<!-- Navbar -->
<nav class="ch-navbar" id="chNavbar">
    <a href="#" class="ch-brand">
        <span>Crimson</span>
    </a>
    <div class="nav-right">
        <button class="search-toggle"><i class="fas fa-search"></i></button>
        <button class="hamburger-btn" id="menuOpen">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
</nav>

<!-- Menu Overlay -->
<div class="menu-overlay" id="menuOverlay">
    <div class="menu-right">
        <div class="overlay-brand">Crimson Holidays</div>
        <ul class="overlay-nav">
            <li><a href="#">Home</a></li>
            <li><a href="#">About</a></li>
            <li><a href="#">Destinations</a></li>
            <li><a href="#">Contact</a></li>
        </ul>
        <div class="menu-close-btn" id="menuCloseBtn">&times;</div>
    </div>
</div>

<!-- Hero Section -->
<section class="hero">
    <h1>Hamburger Menu Test</h1>
    <p>This is a minimal test page to verify the hamburger menu works</p>
    <p>Click the hamburger button (☰) in the top-right corner</p>

    <div class="viewport-info">
        <p>Viewport Size: <span id="viewport"></span></p>
        <p>Menu Status: <span id="menuStatus">CLOSED</span></p>
    </div>
</section>

<script src="js/jquery.min.js"></script>
<script>
$(function() {
    const menuBtn = document.getElementById('menuOpen');
    const menuOverlay = document.getElementById('menuOverlay');
    const closeBtn = document.getElementById('menuCloseBtn');
    const viewportSpan = document.getElementById('viewport');
    const statusSpan = document.getElementById('menuStatus');

    // Update viewport info
    function updateViewport() {
        viewportSpan.textContent = window.innerWidth + 'x' + window.innerHeight + 'px';
    }
    updateViewport();
    window.addEventListener('resize', updateViewport);

    // Menu functions
    function openMenu() {
        menuOverlay.classList.add('open');
        statusSpan.textContent = 'OPEN';
        document.body.style.overflow = 'hidden';
    }

    function closeMenu() {
        menuOverlay.classList.remove('open');
        statusSpan.textContent = 'CLOSED';
        document.body.style.overflow = '';
    }

    // Event listeners
    if (menuBtn) {
        menuBtn.addEventListener('click', openMenu);
        console.log('✓ Menu button event listener attached');
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', closeMenu);
    }

    // Debug info
    console.log('Menu button:', menuBtn ? '✓ EXISTS' : '✗ MISSING');
    console.log('Menu overlay:', menuOverlay ? '✓ EXISTS' : '✗ MISSING');
    console.log('Close button:', closeBtn ? '✓ EXISTS' : '✗ MISSING');
});
</script>

</body>
</html>
