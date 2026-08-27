<!DOCTYPE html>
<html lang="en">

<?php include 'head.php' ?>

<body class="pkg-list-page">
  <?php include 'menu.php' ?>

  <!-- ── DESTINATION HERO ── -->
  <div class="dest-hero" style="background-image:linear-gradient(to bottom,rgba(13,13,13,.82) 0%,rgba(13,13,13,.1) 35%,rgba(13,13,13,.05) 65%,var(--ink) 100%),url('images/africa.jpg');">
    <div class="container">

      <h1>Africa <em>Tours</em></h1>

    </div>
  </div>

  <!-- ── PAGE BODY ── -->
  <div style="padding: 0 0 60px;">
    <div class="container">
      <div class="row g-4">
        <!-- RIGHT: Contact Panel -->
        <div class="col-12 col-lg-3" id="main-contact-panel">
          <div class="contact-panel">
            <div class="contact-card">
              <h4 class="cc-card-title">For more information, please contact us on</h4>
              <div class="cc-section">
                <div class="cc-row">
                  <i class="fas fa-phone-alt cc-icon"></i>
                  <div class="cc-phone">
                    <a href="tel:+919876543210">+91 9876 543 210</a>
                  </div>
                </div>
              </div>
              <hr class="cc-divider">
              <div class="cc-section">
                <div class="cc-row">
                  <i class="fas fa-envelope cc-icon"></i>
                  <div class="cc-email">
                    <a href="mailto:info@crimsonholidays.com">info@crimsonholidays.com</a>
                  </div>
                </div>
              </div>
              <hr class="cc-divider">
              <div class="cc-section">
                <h4>Follow Us</h4>
                <div class="cc-social">
                  <a href="#" title="Facebook" target="_blank"><i class="fab fa-facebook-f"></i></a>
                  <a href="#" title="Twitter" target="_blank"><i class="fab fa-twitter"></i></a>
                  <a href="#" title="Instagram" target="_blank"><i class="fab fa-instagram"></i></a>
                  <a href="#" title="WhatsApp" target="_blank"><i class="fab fa-whatsapp"></i></a>
                </div>
              </div>
              <div class="cc-features">
                <div class="cc-feature"><i class="fas fa-check-circle"></i>Expert Travel Consultants</div>
                <div class="cc-feature"><i class="fas fa-check-circle"></i>Personalized Itineraries</div>
                <div class="cc-feature"><i class="fas fa-check-circle"></i>Best Price Guarantee</div>
              </div>
            </div>
          </div>
        </div>

        <!-- LEFT: Package Grid -->
        <div class="col-12 col-lg-9">
          <div class="results-header fade-up">
            <div class="results-sort-row">
              <div>
                <div class="results-title">Africa Holiday Packages</div>
                <div class="results-rating mt-2">
                  <div class="rating-box">
                    <span class="rating-score">4.8</span>
                    <div>
                      <div class="rating-stars">★★★★★</div>
                      <div class="rating-count">1,240 Reviews</div>
                    </div>
                  </div>
                  <span class="results-count-text ms-3"><strong id="resultCount">1</strong> package found</span>
                </div>
              </div>
            </div>
          </div>

          <div class="row g-4 pkg-grid" id="pkgGrid">

            <div class="col-12 col-md-6 col-xl-4 pkg-item">
              <div class="pkg-card">
                <div class="pkg-img-wrap">
                  <img src="images/tours-img6.jpg" alt="Bold & Beautiful Botswana" loading="lazy">
                </div>
                <div class="pkg-card-body">
                  <div class="pkg-title" style="text-align: center;">Bold &amp; Beautiful Botswana</div>
                  <p style="text-align:center;color:var(--muted);font-size:13px;margin:6px 0 0;">Maun &middot; Moremi Game Reserve &middot; Chobe National Park &middot; Victoria Falls</p>
                  <hr style="border: none; border-top: 1px solid #e0e0e0; margin: 16px 0;">
                  <div class="pkg-footer" style="display: flex; justify-content: center; align-items: center;">
                    <a href="botswana.php" class="view-details-btn">VIEW DETAILS</a>
                  </div>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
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
  </script>
</body>

</html>
