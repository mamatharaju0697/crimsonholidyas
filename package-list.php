<!DOCTYPE html>
<html lang="en">

<?php include 'head.php' ?>

<body class="pkg-list-page">
  <?php include 'menu.php' ?>

  <!-- ── DESTINATION HERO ── -->
  <div class="dest-hero" style="background-image:linear-gradient(to bottom,rgba(13,13,13,.82) 0%,rgba(13,13,13,.1) 35%,rgba(13,13,13,.05) 65%,var(--ink) 100%),url('images/boat.jpg');">
    <div class="container">
     
      <h1>International <em>Tours</em></h1>
     
    </div>
  </div>

  <!-- ── PAGE BODY ── -->
  <div style="padding: 0 0 60px;">
    <div class="container">

      <div class="results-header fade-up">
        <div class="results-sort-row">
          <div>
            <div class="results-title">International Holiday Packages</div>
            <div class="results-rating mt-2">
              <div class="rating-box">
                <span class="rating-score">4.8</span>
                <div>
                  <div class="rating-stars">★★★★★</div>
                  <div class="rating-count">1,240 Reviews</div>
                </div>
              </div>
              <span class="results-count-text ms-3"><strong id="resultCount">30</strong> packages found</span>
            </div>
          </div>
          <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="d-flex align-items-center gap-2">
              <i class="fas fa-sort-alt" style="font-size:14px;color:var(--muted);"></i>
              <span style="font-size:12px;font-weight:600;color:var(--muted);">Sort by:</span>
              <select class="sort-select" id="sortSelect">
                <option value="default">Select an option</option>
                <option value="price-asc">Price: Low to High</option>
                <option value="price-desc">Price: High to Low</option>
                <option value="duration-asc">Duration: Short First</option>
                <option value="duration-desc">Duration: Long First</option>
              </select>
            </div>
            <div class="view-toggles">
              <button class="view-btn active" id="gridViewBtn" title="Grid View"><i class="fas fa-th-large"></i></button>
              <button class="view-btn" id="listViewBtn" title="List View"><i class="fas fa-list"></i></button>
            </div>
          </div>
        </div>
      </div>

      <div class="tab-filter-bar fade-up mt-3">
        <button class="filter-trigger-btn" id="filterTrigger">
          Destinations
          <div class="ftb-arrows"><i class="fas fa-chevron-up"></i><i class="fas fa-chevron-down"></i></div>
        </button>
        <button class="tab-nav-btn" id="tabPrev"><i class="fas fa-chevron-left"></i></button>
        <div class="tab-scroll" id="tabScroll">
          <button class="tab-btn active" data-tab="all">All Destinations <span class="tab-count" id="cnt-all">30</span></button>
          <button class="tab-btn" data-tab="southeast">South East Asia <span class="tab-count" id="cnt-southeast">0</span></button>
          <button class="tab-btn" data-tab="europe">Europe <span class="tab-count" id="cnt-europe">0</span></button>
          <button class="tab-btn" data-tab="middleeast">Middle East <span class="tab-count" id="cnt-middleeast">0</span></button>
          <button class="tab-btn" data-tab="fareast">Far East - Japan &amp; Korea <span class="tab-count" id="cnt-fareast">0</span></button>
          <button class="tab-btn" data-tab="africa">Africa <span class="tab-count" id="cnt-africa">0</span></button>
          <button class="tab-btn" data-tab="americas">Americas <span class="tab-count" id="cnt-americas">0</span></button>
          <button class="tab-btn" data-tab="anz">ANZ <span class="tab-count" id="cnt-anz">0</span></button>
          <button class="tab-btn" data-tab="wildlife">Wildlife Destinations <span class="tab-count" id="cnt-wildlife">0</span></button>
        </div>
        <button class="tab-nav-btn" id="tabNext"><i class="fas fa-chevron-right"></i></button>
      </div>

      <div id="activeChips" class="d-flex flex-wrap gap-2 mt-3"></div>
      <div class="row g-4 pkg-grid" id="pkgGrid"></div>
      <div class="no-results d-none" id="noResults">
        <i class="fas fa-mountain"></i>
        <h4>No packages match</h4>
        <p>Try a different tab or filter.</p>
      </div>
      <div class="pagination-wrap" id="pagination"></div>
    </div>

    <!-- WHY STRIP -->
    <div class="why-strip">
      <div class="container">
        <div class="row g-4">
          <div class="col-6 col-md-3 fade-up">
            <div class="why-item">
              <div class="why-icon"><i class="fas fa-shield-alt"></i></div>
              <h5>Safe &amp; Vetted</h5>
              <p>Every property personally approved by our team</p>
            </div>
          </div>
          <div class="col-6 col-md-3 fade-up">
            <div class="why-item">
              <div class="why-icon"><i class="fas fa-pen-nib"></i></div>
              <h5>Fully Bespoke</h5>
              <p>No two journeys alike — crafted around you</p>
            </div>
          </div>
          <div class="col-6 col-md-3 fade-up">
            <div class="why-item">
              <div class="why-icon"><i class="fas fa-headset"></i></div>
              <h5>24/7 Support</h5>
              <p>A real person available throughout your journey</p>
            </div>
          </div>
          <div class="col-6 col-md-3 fade-up">
            <div class="why-item">
              <div class="why-icon"><i class="fas fa-award"></i></div>
              <h5>Since 2006</h5>
              <p>Nearly two decades of extraordinary journeys</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ── FOOTER ── -->
  <?php include 'footer.php' ?>
  <!-- ── LOCAL SCRIPTS ── -->
  <script src="js/bootstrap.bundle.min.js"></script>
  <script>
    document.getElementById('year').textContent = new Date().getFullYear();

    const packages = [{
        id: 1,
        title: "Japan — Land of the Rising Sun",
        tags: ["fareast"],
        region: "FAR EAST - JAPAN AND KOREA",
        duration: "7N/8D",
        type: "Customised Tour",
        tier: "Premium",
        price: 145000,
        strike: 161111,
        disc: 10,
        amenities: ["flights", "hotels", "sightseeing", "meal"],
        optional: ["flights"],
        imgs: ["images/package-list/1.jpg", "images/package-list/2.jpg"]
      },
      {
        id: 2,
        title: "South Korea — K-Culture & Royal Palaces",
        tags: ["fareast"],
        region: "FAR EAST - JAPAN AND KOREA",
        duration: "6N/7D",
        type: "Customised Tour",
        tier: "Standard",
        price: 98000,
        strike: 108889,
        disc: 10,
        amenities: ["flights", "hotels", "sightseeing", "meal"],
        optional: ["flights"],
        imgs: ["images/package-list/3.jpg", "images/package-list/4.jpg"]
      },
      {
        id: 3,
        title: "Philippines — Island Hopping Paradise",
        tags: ["southeast"],
        region: "SOUTH EAST ASIA",
        duration: "6N/7D",
        type: "Customised Tour",
        tier: "Standard",
        price: 78000,
        strike: 86667,
        disc: 10,
        amenities: ["flights", "hotels", "sightseeing", "meal"],
        optional: ["flights"],
        imgs: ["images/package-list/5.jpg", "images/package-list/6.jpg"]
      },
      {
        id: 4,
        title: "China — Imperial Wonders & Modern Marvels",
        tags: ["southeast"],
        region: "SOUTH EAST ASIA",
        duration: "8N/9D",
        type: "Group Tour",
        tier: "Standard",
        price: 112000,
        strike: 124444,
        disc: 10,
        amenities: ["flights", "hotels", "sightseeing", "meal"],
        optional: ["flights"],
        imgs: ["images/package-list/7.jpg", "images/package-list/8.jpg"]
      },
      {
        id: 5,
        title: "Borneo Islands — Rainforest & Wildlife",
        tags: ["southeast", "wildlife"],
        region: "SOUTH EAST ASIA",
        duration: "7N/8D",
        type: "Customised Tour",
        tier: "Value",
        price: 92000,
        strike: 102222,
        disc: 10,
        amenities: ["flights", "hotels", "sightseeing", "meal"],
        optional: ["flights"],
        imgs: ["images/package-list/9.jpg"]
      },
      {
        id: 6,
        title: "Taiwan — Mountains, Night Markets & Culture",
        tags: ["southeast"],
        region: "SOUTH EAST ASIA",
        duration: "5N/6D",
        type: "Customised Tour",
        tier: "Standard",
        price: 75000,
        strike: 83333,
        disc: 10,
        amenities: ["flights", "hotels", "sightseeing", "meal"],
        optional: ["flights"],
        imgs: ["images/package-list/10.jpg", "images/package-list/11.jpg"]
      },
      {
        id: 7,
        title: "Mongolia — Steppe, Nomads & Gobi Desert",
        tags: ["wildlife"],
        region: "WILDLIFE DESTINATIONS",
        duration: "8N/9D",
        type: "Group Tour",
        tier: "Value",
        price: 88000,
        strike: 97778,
        disc: 10,
        amenities: ["hotels", "sightseeing", "meal"],
        optional: [],
        imgs: ["images/package-list/12.jpg"]
      },
      {
        id: 8,
        title: "Russia — Moscow & Golden Ring",
        tags: ["europe"],
        region: "EUROPE",
        duration: "7N/8D",
        type: "Group Tour",
        tier: "Standard",
        price: 118000,
        strike: 131111,
        disc: 10,
        amenities: ["flights", "hotels", "sightseeing", "meal"],
        optional: ["flights"],
        imgs: ["images/package-list/13.jpg", "images/package-list/14.jpg"]
      },
      {
        id: 9,
        title: "Azerbaijan — Fire Country & Baku Delights",
        tags: ["middleeast"],
        region: "MIDDLE EAST",
        duration: "5N/6D",
        type: "Customised Tour",
        tier: "Standard",
        price: 65000,
        strike: 72222,
        disc: 10,
        amenities: ["flights", "hotels", "sightseeing", "meal"],
        optional: ["flights"],
        imgs: ["images/package-list/15.jpg"]
      },
      {
        id: 10,
        title: "Georgia — Caucasus Vineyards & Ancient Churches",
        tags: ["middleeast"],
        region: "MIDDLE EAST",
        duration: "6N/7D",
        type: "Customised Tour",
        tier: "Standard",
        price: 72000,
        strike: 80000,
        disc: 10,
        amenities: ["flights", "hotels", "sightseeing", "meal"],
        optional: ["flights"],
        imgs: ["images/package-list/16.jpg", "images/package-list/17.jpg"]
      },
      {
        id: 11,
        title: "Bold & Beautiful Botswana",
        tags: ["africa", "wildlife"],
        region: "AFRICA",
        duration: "7N/8D",
        type: "Customised Tour",
        tier: "Premium",
        price: 0,
        strike: 0,
        disc: 0,
        amenities: ["hotels", "sightseeing", "meal", "transfers"],
        optional: ["flights"],
        imgs: ["images/tours-img6.jpg", "images/tours-img7.jpg"],
        link: "botswana.php"
      }
    ];

    const amenityMap = {
      flights: {
        icon: 'fa-plane',
        label: 'Flights'
      },
      hotels: {
        icon: 'fa-bed',
        label: 'Hotels'
      },
      sightseeing: {
        icon: 'fa-camera',
        label: 'Sightseeing'
      },
      meal: {
        icon: 'fa-utensils',
        label: 'Meal'
      },
      transfers: {
        icon: 'fa-car',
        label: 'Transfers'
      }
    };

    let activeTab = 'all',
      currentSort = 'default',
      currentView = 'grid',
      currentPage = 1;
    const perPage = 9,
      imgIndexMap = {};

    function getFiltered() {
      let res = [...packages];
      if (activeTab !== 'all') res = res.filter(p => p.tags.includes(activeTab));
      if (currentSort === 'price-asc') res.sort((a, b) => a.price - b.price);
      if (currentSort === 'price-desc') res.sort((a, b) => b.price - a.price);
      if (currentSort === 'duration-asc') res.sort((a, b) => parseInt(a.duration) - parseInt(b.duration));
      if (currentSort === 'duration-desc') res.sort((a, b) => parseInt(b.duration) - parseInt(a.duration));
      return res;
    }

    function renderCard(pkg, isListView) {
      const imgIdx = imgIndexMap[pkg.id] || 0;
      const hasPrev = pkg.imgs.length > 1;
      const tierCls = pkg.tier === 'Premium' ? 'type' : pkg.tier === 'Value' ? 'hot' : 'tier';
      const dotsHtml = pkg.imgs.length > 1 ? pkg.imgs.map((_, i) =>
        `<span class="img-dot ${i===imgIdx?'active':''}" data-img="${i}" data-id="${pkg.id}"></span>`
      ).join('') : '';
      return `
  <div class="col-12 ${isListView ? '' : 'col-md-6 col-xl-4'} pkg-item" data-id="${pkg.id}">
    <div class="pkg-card ${isListView?'list-view':''}">
      <div class="pkg-img-wrap">
        <img src="${pkg.imgs[imgIdx]}" alt="${pkg.title}" loading="lazy" id="img-${pkg.id}">
        ${hasPrev ? `<button class="img-prev" data-id="${pkg.id}"><i class="fas fa-chevron-left"></i></button><button class="img-next" data-id="${pkg.id}"><i class="fas fa-chevron-right"></i></button>` : ''}
        <div class="img-dots">${dotsHtml}</div>
      </div>
      <div class="pkg-card-body">
        <div class="pkg-title" style="text-align: center;">${pkg.title}</div>
        <hr style="border: none; border-top: 1px solid #e0e0e0; margin: 16px 0;">
        <div class="pkg-footer" style="display: flex; justify-content: center; align-items: center;">
          <a href="${pkg.link || 'package-details.php'}" class="view-details-btn">VIEW DETAILS</a>
        </div>
      </div>
    </div>
  </div>`;
    }

    function renderAll() {
      const filtered = getFiltered();
      const page = filtered.slice((currentPage - 1) * perPage, currentPage * perPage);
      const grid = document.getElementById('pkgGrid');
      document.getElementById('resultCount').textContent = filtered.length;
      if (!filtered.length) {
        grid.innerHTML = '';
        document.getElementById('noResults').classList.remove('d-none');
      } else {
        document.getElementById('noResults').classList.add('d-none');
        grid.innerHTML = page.map(p => renderCard(p, currentView === 'list')).join('');
        Array.from(grid.querySelectorAll('.pkg-item')).forEach((el, i) => {
          el.style.opacity = '0';
          el.style.transform = 'translateY(16px)';
          setTimeout(() => {
            el.style.transition = 'opacity .4s ease,transform .4s ease';
            el.style.opacity = '1';
            el.style.transform = 'translateY(0)';
          }, i * 60);
        });
        bindImgSliders();
      }
      renderPagination(filtered.length);
      updateTabCounts();
    }

    function bindImgSliders() {
      document.querySelectorAll('.img-prev').forEach(btn => btn.addEventListener('click', e => {
        e.stopPropagation();
        slideImg(btn.dataset.id, -1);
      }));
      document.querySelectorAll('.img-next').forEach(btn => btn.addEventListener('click', e => {
        e.stopPropagation();
        slideImg(btn.dataset.id, 1);
      }));
      document.querySelectorAll('.img-dot').forEach(dot => dot.addEventListener('click', e => {
        e.stopPropagation();
        imgIndexMap[dot.dataset.id] = parseInt(dot.dataset.img);
        updateCardImg(dot.dataset.id);
      }));
    }

    function slideImg(id, dir) {
      const pkg = packages.find(p => p.id == id);
      if (!pkg || pkg.imgs.length < 2) return;
      imgIndexMap[id] = ((imgIndexMap[id] || 0) + dir + pkg.imgs.length) % pkg.imgs.length;
      updateCardImg(id);
    }

    function updateCardImg(id) {
      const pkg = packages.find(p => p.id == id);
      if (!pkg) return;
      const idx = imgIndexMap[id] || 0;
      const imgEl = document.getElementById('img-' + id);
      if (imgEl) {
        imgEl.style.opacity = '0';
        setTimeout(() => {
          imgEl.src = pkg.imgs[idx];
          imgEl.style.opacity = '1';
          imgEl.style.transition = 'opacity .3s';
        }, 150);
      }
      document.querySelectorAll(`.img-dot[data-id="${id}"]`).forEach((d, i) => d.classList.toggle('active', i === idx));
    }

    function renderPagination(total) {
      const pages = Math.ceil(total / perPage);
      const pg = document.getElementById('pagination');
      pg.innerHTML = '';
      if (pages <= 1) return;
      for (let i = 1; i <= pages; i++) {
        const btn = document.createElement('button');
        btn.className = 'pg-btn' + (i === currentPage ? ' active' : '');
        btn.textContent = i;
        btn.addEventListener('click', () => {
          currentPage = i;
          renderAll();
          window.scrollTo({
            top: 400,
            behavior: 'smooth'
          });
        });
        pg.appendChild(btn);
      }
    }

    function updateTabCounts() {
      ['all', 'southeast', 'europe', 'middleeast', 'fareast', 'africa', 'americas', 'anz', 'wildlife'].forEach(t => {
        const el = document.getElementById('cnt-' + t);
        if (!el) return;
        el.textContent = t === 'all' ? packages.length : packages.filter(p => p.tags.includes(t)).length;
      });
    }

    document.querySelectorAll('.tab-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        activeTab = btn.dataset.tab;
        currentPage = 1;
        renderAll();
      });
    });
    document.getElementById('sortSelect').addEventListener('change', function() {
      currentSort = this.value;
      currentPage = 1;
      renderAll();
    });
    document.getElementById('gridViewBtn').addEventListener('click', () => {
      currentView = 'grid';
      document.getElementById('gridViewBtn').classList.add('active');
      document.getElementById('listViewBtn').classList.remove('active');
      renderAll();
    });
    document.getElementById('listViewBtn').addEventListener('click', () => {
      currentView = 'list';
      document.getElementById('listViewBtn').classList.add('active');
      document.getElementById('gridViewBtn').classList.remove('active');
      renderAll();
    });
    document.getElementById('tabPrev').addEventListener('click', () => document.getElementById('tabScroll').scrollBy({
      left: -200,
      behavior: 'smooth'
    }));
    document.getElementById('tabNext').addEventListener('click', () => document.getElementById('tabScroll').scrollBy({
      left: 200,
      behavior: 'smooth'
    }));

    window.addEventListener('scroll', () => {
      document.getElementById('chNavbar').classList.toggle('scrolled', window.scrollY > 60);
      document.getElementById('inspireMeBtn').classList.toggle('show', window.scrollY > 200);
    });

    function checkFade() {
      document.querySelectorAll('.fade-up').forEach(el => {
        if (el.getBoundingClientRect().top < window.innerHeight - 40) el.classList.add('visible');
      });
    }
    window.addEventListener('scroll', checkFade);
    checkFade();

    document.getElementById('menuOpen').addEventListener('click', () => {
      document.getElementById('menuOverlay').classList.add('open');
      document.documentElement.style.overflow = 'hidden';
    });

    function closeMenu() {
      document.getElementById('menuOverlay').classList.remove('open');
      document.documentElement.style.overflow = '';
    }
    document.getElementById('menuCloseBtn').addEventListener('click', closeMenu);
    document.querySelectorAll('.menu-close-x').forEach(el => el.addEventListener('click', closeMenu));
    document.querySelectorAll('.overlay-nav .has-sub > a').forEach(function(a) {
      a.addEventListener('click', function(e) {
        e.preventDefault();
        const li = a.closest('li');
        const isOpen = li.classList.contains('open');
        document.querySelectorAll('.overlay-nav .has-sub').forEach(function(item) {
          item.classList.remove('open');
        });
        if (!isOpen) {
          li.classList.add('open');
        }
      });
    });
    document.getElementById('inspireMeBtn').addEventListener('click', () => window.scrollTo({
      top: 0,
      behavior: 'smooth'
    }));

    updateTabCounts();
    renderAll();
  </script>
</body>

</html>