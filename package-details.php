<!DOCTYPE html>
<html lang="en">
<?php include 'head.php' ?>

<body>


  <?php include 'menu.php' ?>


  <!-- ── LIGHTBOX ── -->
  <div class="lightbox" id="lightbox">
    <button class="lb-close" onclick="closeLb()"><i class="fas fa-times"></i></button>
    <button class="lb-nav lb-prev" onclick="lbNav(-1)"><i class="fas fa-chevron-left"></i></button>
    <img class="lightbox-img" id="lbImg" src="" alt="">
    <button class="lb-nav lb-next" onclick="lbNav(1)"><i class="fas fa-chevron-right"></i></button>
    <div class="lb-count" id="lbCount"></div>
  </div>

  <!-- ── DESTINATION HERO ── -->
  <div class="dest-hero" style="background-image:linear-gradient(to bottom,rgba(13,13,13,.82) 0%,rgba(13,13,13,.1) 35%,rgba(13,13,13,.05) 65%,var(--ink) 100%),url('images/boat.jpg');">
    <div class="container">

      <h1>International <em>Tours</em></h1>

    </div>
  </div>

  <!-- ── STICKY TAB BAR ── -->
  <div class="pkg-tab-bar" id="pkgTabBar">
    <div class="container">
      <div class="tab-inner">
        <div class="pkg-tabs">
          <button class="ptab active" data-tab="overview">Overview</button>
          <button class="ptab" data-tab="itinerary">Itinerary</button>
          <button class="ptab" data-tab="inclusions">Inclusions</button>
          <button class="ptab" data-tab="summary">Summary</button>
          <button class="ptab" data-tab="highlights">Highlights</button>
        </div>
        <div class="tab-actions">
          <div class="amen-icon-row">
            <div class="amen-icon-item">
              <div class="amen-icon-box">
                <span class="amen-optional-chip">Optional</span>
                <i class="fas fa-plane ic-flights"></i>
              </div>
              <span class="amen-icon-label">Flights</span>
            </div>
            <div class="amen-icon-item">
              <div class="amen-icon-box"><i class="fas fa-hotel ic-hotels"></i></div>
              <span class="amen-icon-label">Hotels</span>
            </div>
            <div class="amen-icon-item">
              <div class="amen-icon-box"><i class="fas fa-camera ic-sight"></i></div>
              <span class="amen-icon-label">Sightseeing</span>
            </div>
            <div class="amen-icon-item">
              <div class="amen-icon-box"><i class="fas fa-utensils ic-meal"></i></div>
              <span class="amen-icon-label">Meal</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ── MAIN BODY ── -->
  <div class="pkg-body">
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
                <!-- <p class="cc-note">Available 24/7 for queries and bookings</p> -->
              </div>
              <hr class="cc-divider">
              <div class="cc-section">
                <div class="cc-row">
                  <i class="fas fa-envelope cc-icon"></i>
                  <div class="cc-email">
                    <a href="mailto:info@crimsonholidays.com">info@crimsonholidays.com</a>
                  </div>
                </div>
                <p class="cc-note">We'll respond within 24 hours</p>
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
        <!-- LEFT: Tab Content -->
        <div class="col-12 col-lg-9" id="tab-content-wrapper">

          <!-- OVERVIEW TAB -->
          <div class="tab-section active" id="tab-overview">
            <div class="content-card">
              <div class="content-card-title"><i class="fas fa-info-circle"></i> Package Overview</div>
              <div class="overview-content">
                <div class="overview-grid">
                  <div class="overview-item">
                    <div class="overview-icon"><i class="fas fa-calendar-alt"></i></div>
                    <div class="overview-label">Duration</div>
                    <div class="overview-value">5 Days / 4 Nights</div>
                  </div>
                  <div class="overview-item">
                    <div class="overview-icon"><i class="fas fa-route"></i></div>
                    <div class="overview-label">Route</div>
                    <div class="overview-value">Amritsar → Asia → Amritsar</div>
                  </div>
                  <div class="overview-item">
                    <div class="overview-icon"><i class="fas fa-users"></i></div>
                    <div class="overview-label">Tour Type</div>
                    <div class="overview-value">Customised Tour</div>
                  </div>
                  <div class="overview-item">
                    <div class="overview-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="overview-label">Destinations</div>
                    <div class="overview-value">3 Cities</div>
                  </div>
                </div>
                <div class="overview-text">
                  <h5 style="color: #1a1a2e; margin-bottom: 12px;">About This Tour</h5>
                  <p>Experience the spiritual heart of Punjab and the scenic beauty of the Himalayas. This 5-day journey takes you through sacred temples, vibrant bazaars, and pristine mountain landscapes. From the golden reflection of the Golden Temple to the misty slopes of Asia, discover the rich cultural heritage and natural beauty of northern India.</p>
                  <p style="margin-top: 12px;">Perfect for travelers seeking a blend of spirituality, adventure, and authentic local experiences. Our dedicated tour manager ensures a seamless and enriching journey throughout your stay.</p>
                </div>
              </div>
            </div>
          </div>

          <!-- ITINERARY TAB -->
          <div class="tab-section" id="tab-itinerary">
            <div class="row g-3">
              <!-- Left Column: Day Sidebar + Contact Panel -->
              <div class="col-12 col-md-3 d-none d-md-block">
                <div class="day-sidebar">
                  <div class="day-sidebar-item active" data-day="1" onclick="jumpDay(1,this)">Day 1</div>
                  <div class="day-sidebar-item" data-day="2" onclick="jumpDay(2,this)">Day 2</div>
                  <div class="day-sidebar-item" data-day="3" onclick="jumpDay(3,this)">Day 3</div>
                  <div class="day-sidebar-item" data-day="4" onclick="jumpDay(4,this)">Day 4</div>
                  <div class="day-sidebar-item" data-day="5" onclick="jumpDay(5,this)">Day 5</div>
                </div>

                <div class="contact-panel" style="margin-top: 24px;">
                  <div class="contact-card">
                    <h4 class="cc-card-title">For more information, please contact us on</h4>
                    <div class="cc-section">
                      <div class="cc-row">
                        <i class="fas fa-phone-alt cc-icon"></i>
                        <div class="cc-phone">
                          <a href="tel:+919876543210">+91 9876 543 210</a>
                        </div>
                      </div>
                      <!-- <p class="cc-note">Available 24/7 for queries and bookings</p> -->
                    </div>
                    <hr class="cc-divider">
                    <div class="cc-section">
                      <div class="cc-row">
                        <i class="fas fa-envelope cc-icon"></i>
                        <div class="cc-email">
                          <a href="mailto:info@crimsonholidays.com">info@crimsonholidays.com</a>
                        </div>
                      </div>
                      <p class="cc-note">We'll respond within 24 hours</p>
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

              <!-- Right Column: Day Cards -->
              <div class="col-12 col-md-9">

                <div class="day-card open" id="daycard-1">
                  <div class="day-card-header" onclick="toggleDayCard(this)">
                    <span class="day-pill">Day 1</span>
                    <span class="day-card-title">Arrival Amritsar – Asia</span>
                    <i class="fas fa-chevron-down day-card-chevron"></i>
                  </div>
                  <div class="day-card-body">
                    <div class="day-meal-row"><span class="day-meal-chip"><i class="fas fa-moon"></i> Dinner</span></div>
                    <p class="day-body-text">Arrive at Sri Guru Ram Dass Jee International Airport, Amritsar. Meet your Crimson Holidays representative and board an air-conditioned vehicle for the scenic 4–5 hour drive to Asia through the Himalayan foothills. Check in to your hotel, freshen up, and take a relaxed evening stroll along Subhash Chowk. Enjoy dinner at the hotel and retire for the night with crisp mountain air all around.</p>
                    <ul class="day-highlights">
                      <li><i class="fas fa-check-circle"></i>Amritsar airport pickup &amp; transfer</li>
                      <li><i class="fas fa-check-circle"></i>Scenic drive through Pathankot foothills</li>
                      <li><i class="fas fa-check-circle"></i>Subhash Chowk evening stroll</li>
                      <li><i class="fas fa-check-circle"></i>Hotel check-in &amp; welcome dinner</li>
                    </ul>
                    <img class="day-place-img" src="images/tours-img1.jpg" alt="Asia">
                    <div><span class="day-hotel-chip"><i class="fas fa-bed"></i> Overnight: Hotel in Asia</span></div>
                  </div>
                </div>

                <div class="day-card" id="daycard-2">
                  <div class="day-card-header" onclick="toggleDayCard(this)">
                    <span class="day-pill">Day 2</span>
                    <span class="day-card-title">Asia (Excursion – Khajjiar)</span>
                    <i class="fas fa-chevron-down day-card-chevron"></i>
                  </div>
                  <div class="day-card-body">
                    <div class="day-meal-row"><span class="day-meal-chip"><i class="fas fa-sun"></i> Breakfast</span><span class="day-meal-chip"><i class="fas fa-moon"></i> Dinner</span></div>
                    <p class="day-body-text">After breakfast, drive to the famed Khajjiar — dubbed the 'Mini Switzerland of India'. Marvel at its vast circular meadow ringed by dense deodar forests and a small shimmering lake. Activities like zorbing, paragliding, and horse riding are available at extra cost. Return to Asia by afternoon and explore Satdhara Falls and Panchpula. In the evening, visit St. John's Church — a stunning colonial-era landmark.</p>
                    <ul class="day-highlights">
                      <li><i class="fas fa-check-circle"></i>Khajjiar meadow — Mini Switzerland of India</li>
                      <li><i class="fas fa-check-circle"></i>Zorbing &amp; paragliding (optional, at extra cost)</li>
                      <li><i class="fas fa-check-circle"></i>Satdhara Falls &amp; Panchpula picnic spot</li>
                      <li><i class="fas fa-check-circle"></i>St. John's Church — colonial architecture</li>
                    </ul>
                    <img class="day-place-img" src="images/tours-img2.jpg" alt="Khajjiar">
                    <div><span class="day-hotel-chip"><i class="fas fa-bed"></i> Overnight: Hotel in Asia</span></div>
                  </div>
                </div>

                <div class="day-card" id="daycard-3">
                  <div class="day-card-header" onclick="toggleDayCard(this)">
                    <span class="day-pill">Day 3</span>
                    <span class="day-card-title">Asia – Amritsar</span>
                    <i class="fas fa-chevron-down day-card-chevron"></i>
                  </div>
                  <div class="day-card-body">
                    <div class="day-meal-row"><span class="day-meal-chip"><i class="fas fa-sun"></i> Breakfast</span><span class="day-meal-chip"><i class="fas fa-moon"></i> Dinner</span></div>
                    <p class="day-body-text">Check out after breakfast and drive back towards Amritsar (approx. 165 km, 4–5 hrs). Arrive in Amritsar by afternoon. Visit the magnificent Golden Temple (Harmandir Sahib) — witness the golden reflection in the holy Amrit Sarovar and experience the Palki Sahib evening ceremony. Enjoy the community langar (free kitchen) experience.</p>
                    <ul class="day-highlights">
                      <li><i class="fas fa-check-circle"></i>Asia to Amritsar scenic drive</li>
                      <li><i class="fas fa-check-circle"></i>Golden Temple darshan &amp; Amrit Sarovar</li>
                      <li><i class="fas fa-check-circle"></i>Palki Sahib evening ceremony</li>
                      <li><i class="fas fa-check-circle"></i>Langar community kitchen experience</li>
                    </ul>
                    <img class="day-place-img" src="images/boat.jpg" alt="Golden Temple">
                    <div><span class="day-hotel-chip"><i class="fas fa-bed"></i> Overnight: Hotel in Amritsar</span></div>
                  </div>
                </div>

                <div class="day-card" id="daycard-4">
                  <div class="day-card-header" onclick="toggleDayCard(this)">
                    <span class="day-pill">Day 4</span>
                    <span class="day-card-title">Amritsar Sightseeing</span>
                    <i class="fas fa-chevron-down day-card-chevron"></i>
                  </div>
                  <div class="day-card-body">
                    <div class="day-meal-row"><span class="day-meal-chip"><i class="fas fa-sun"></i> Breakfast</span><span class="day-meal-chip"><i class="fas fa-moon"></i> Dinner</span></div>
                    <p class="day-body-text">Full day sightseeing. Visit Jallianwala Bagh memorial and Gobindgarh Fort. Browse the vibrant bazaars of Amritsar — famous for Phulkari embroidery, Punjabi juttis, pickles, and dry fruits. In the afternoon, drive to Wagah Border to witness the electrifying Beating Retreat ceremony.</p>
                    <ul class="day-highlights">
                      <li><i class="fas fa-check-circle"></i>Jallianwala Bagh memorial</li>
                      <li><i class="fas fa-check-circle"></i>Gobindgarh Fort &amp; Heritage Walk</li>
                      <li><i class="fas fa-check-circle"></i>Amritsar bazaars — Phulkari, juttis &amp; spices</li>
                      <li><i class="fas fa-check-circle"></i>Wagah Border Beating Retreat ceremony</li>
                    </ul>
                    <img class="day-place-img" src="images/tours-img3.jpg" alt="Amritsar">
                    <div><span class="day-hotel-chip"><i class="fas fa-bed"></i> Overnight: Hotel in Amritsar</span></div>
                  </div>
                </div>

                <div class="day-card" id="daycard-5">
                  <div class="day-card-header" onclick="toggleDayCard(this)">
                    <span class="day-pill">Day 5</span>
                    <span class="day-card-title">Amritsar Departure</span>
                    <i class="fas fa-chevron-down day-card-chevron"></i>
                  </div>
                  <div class="day-card-body">
                    <div class="day-meal-row"><span class="day-meal-chip"><i class="fas fa-sun"></i> Breakfast</span></div>
                    <p class="day-body-text">Enjoy a leisurely breakfast at the hotel. Check out and transfer to Amritsar Airport or Railway Station for your onward journey. If time permits, make one final visit to the Golden Temple at dawn. Your Crimson Holidays tour manager will ensure a smooth departure.</p>
                    <ul class="day-highlights">
                      <li><i class="fas fa-check-circle"></i>Optional early morning Golden Temple visit</li>
                      <li><i class="fas fa-check-circle"></i>Souvenir shopping at Hall Bazaar</li>
                      <li><i class="fas fa-check-circle"></i>Airport / Railway Station transfer</li>
                    </ul>
                    <div><span class="day-hotel-chip" style="background:rgba(200,169,110,.1);border-color:rgba(200,169,110,.25);color:var(--gold);"><i class="fas fa-plane-departure"></i> Tour Ends — Departure Day</span></div>
                  </div>
                </div>

                <div class="itinerary-cta">
                  <h3 class="itinerary-cta-title">Download Your Itinerary</h3>
                  <p class="itinerary-cta-sub">Enter your email and contact number to download this itinerary.</p>
                  <div class="itinerary-download-fields">
                    <div class="id-field">
                      <input type="email" id="itinEmail" placeholder="Email address" autocomplete="email">
                      <span class="id-error" id="itinEmailError"></span>
                    </div>
                    <div class="id-field">
                      <input type="tel" id="itinPhone" placeholder="Contact number" autocomplete="tel">
                      <span class="id-error" id="itinPhoneError"></span>
                    </div>
                  </div>
                  <button type="button" class="cta-btn-primary" id="downloadItineraryBtn" disabled>
                    <i class="fas fa-download"></i> Download Itinerary
                  </button>
                  <span class="itinerary-cta-hint" id="itinHint">Enter a valid email and contact number to enable download</span>
                </div>

              </div>
            </div>
          </div>

          <!-- INCLUSIONS TAB -->
          <div class="tab-section" id="tab-inclusions">
            <div class="content-card">
              <div class="content-card-title"><i class="fas fa-check-double"></i> Inclusions &amp; Exclusions</div>
              <div class="row g-4">
                <div class="col-md-6">
                  <div class="ie-section-title inc"><i class="fas fa-check-circle me-1"></i>What's Included</div>
                  <ul class="ie-list inc">
                    <li><i class="fas fa-check-circle"></i>4 nights' accommodation in twin-sharing rooms</li>
                    <li><i class="fas fa-check-circle"></i>Daily breakfast and dinner at hotel</li>
                    <li><i class="fas fa-check-circle"></i>All transfers in air-conditioned private vehicle</li>
                    <li><i class="fas fa-check-circle"></i>All sightseeing as per day-wise itinerary</li>
                    <li><i class="fas fa-check-circle"></i>Dedicated Crimson Holidays escort / tour manager</li>
                    <li><i class="fas fa-check-circle"></i>All toll, parking and driver allowances</li>
                    <li><i class="fas fa-check-circle"></i>GST and applicable service charges</li>
                    <li><i class="fas fa-check-circle"></i>Welcome kit &amp; travel itinerary booklet</li>
                  </ul>
                </div>
                <div class="col-md-6">
                  <div class="ie-section-title exc"><i class="fas fa-times-circle me-1"></i>Not Included</div>
                  <ul class="ie-list exc">
                    <li><i class="fas fa-times-circle"></i>Airfare / train fare (available as optional add-on)</li>
                    <li><i class="fas fa-times-circle"></i>Lunch at any destination</li>
                    <li><i class="fas fa-times-circle"></i>Adventure activities — paragliding, zorbing at Khajjiar</li>
                    <li><i class="fas fa-times-circle"></i>Personal expenses and shopping</li>
                    <li><i class="fas fa-times-circle"></i>Travel insurance (strongly recommended)</li>
                    <li><i class="fas fa-times-circle"></i>Monument entrance fees unless specified</li>
                    <li><i class="fas fa-times-circle"></i>Anything not mentioned in inclusions list</li>
                  </ul>
                </div>
              </div>
            </div>
          </div>

          <!-- SUMMARY TAB -->
          <div class="tab-section" id="tab-summary">
            <div class="content-card">
              <div class="content-card-title"><i class="fas fa-list-alt"></i> Package Summary</div>
              <table class="summary-table">
                <thead>
                  <tr>
                    <th>Day</th>
                    <th>Destination</th>
                    <th>Activities</th>
                    <th>Stay</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td><strong>Day 1</strong></td>
                    <td>Amritsar → Asia</td>
                    <td>Drive, Subhash Chowk walk</td>
                    <td>Asia</td>
                  </tr>
                  <tr>
                    <td><strong>Day 2</strong></td>
                    <td>Asia + Khajjiar</td>
                    <td>Khajjiar meadow, Satdhara Falls, Panchpula</td>
                    <td>Asia</td>
                  </tr>
                  <tr>
                    <td><strong>Day 3</strong></td>
                    <td>Asia → Amritsar</td>
                    <td>Drive, Golden Temple, Palki Sahib</td>
                    <td>Amritsar</td>
                  </tr>
                  <tr>
                    <td><strong>Day 4</strong></td>
                    <td>Amritsar</td>
                    <td>Jallianwala Bagh, Gobindgarh Fort, Wagah Border</td>
                    <td>Amritsar</td>
                  </tr>
                  <tr>
                    <td><strong>Day 5</strong></td>
                    <td>Amritsar Departure</td>
                    <td>Transfer to airport / station</td>
                    <td>—</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <!-- HIGHLIGHTS TAB -->
          <div class="tab-section" id="tab-highlights">
            <div class="content-card">
              <div class="content-card-title"><i class="fas fa-star"></i> Package Highlights</div>
              <div class="highlights-grid">
                <div class="highlight-item"><i class="fas fa-pray"></i><span>Golden Temple — spiritual heart of Sikhism</span></div>
                <div class="highlight-item"><i class="fas fa-flag"></i><span>Wagah Border Beating Retreat ceremony</span></div>
                <div class="highlight-item"><i class="fas fa-mountain"></i><span>Khajjiar — Mini Switzerland of India</span></div>
                <div class="highlight-item"><i class="fas fa-water"></i><span>Satdhara Falls &amp; Panchpula</span></div>
                <div class="highlight-item"><i class="fas fa-landmark"></i><span>Jallianwala Bagh memorial visit</span></div>
                <div class="highlight-item"><i class="fas fa-wind"></i><span>Paragliding &amp; zorbing (optional)</span></div>
                <div class="highlight-item"><i class="fas fa-shopping-bag"></i><span>Phulkari embroidery &amp; bazaar shopping</span></div>
                <div class="highlight-item"><i class="fas fa-utensils"></i><span>Authentic Amritsari kulcha &amp; lassi</span></div>
                <div class="highlight-item"><i class="fas fa-snowflake"></i><span>Crisp mountain air of the Dhauladhar range</span></div>
                <div class="highlight-item"><i class="fas fa-fort-awesome"></i><span>Gobindgarh Fort heritage experience</span></div>
              </div>
            </div>
          </div>

        </div><!-- /col left -->

      </div>
    </div>
  </div>

 

  <!-- ── FOOTER ── -->

  <?php include 'footer.php' ?>

  <!-- ── LOCAL SCRIPTS ── -->
  <script src="js/bootstrap.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script>
    /* Mobile layout reordering */
    const mobileOrderStyle = document.createElement('style');
    mobileOrderStyle.textContent = `
      @media (max-width: 991px) {
        #tab-content-wrapper {
          order: -1;
        }
        #main-contact-panel {
          order: 1;
        }
      }
    `;
    document.head.appendChild(mobileOrderStyle);

    /* Smaller icons in tab actions */
    const smallIconsStyle = document.createElement('style');
    smallIconsStyle.textContent = `
      .tab-actions .amen-icon-row {
        margin-top: 25px;
      }
      .tab-actions .amen-icon-item {
        gap: 4px;
      }
      .tab-actions .amen-icon-box {
        width: 40px;
        height: 40px;
        font-size: 18px;
      }
      .tab-actions .amen-icon-label {
        font-size: 11px;
      }
      .tab-actions .amen-optional-chip {
        font-size: 8px;
        padding: 2px 4px;
      }
    `;
    document.head.appendChild(smallIconsStyle);

    document.getElementById('year').textContent = new Date().getFullYear();

    /* LIGHTBOX */
    const lbImgs = [
      'images/tours-img6.jpg',
      'images/tours-img7.jpg',
      'images/tours-img8.jpg',
      'images/tours-img9.jpg'
    ];
    let lbI = 0;

    function openLb(i) {
      lbI = i;
      document.getElementById('lbImg').src = lbImgs[i];
      document.getElementById('lbCount').textContent = (i + 1) + ' / ' + lbImgs.length;
      document.getElementById('lightbox').classList.add('open');
      document.body.style.overflow = 'hidden';
    }

    function closeLb() {
      document.getElementById('lightbox').classList.remove('open');
      document.body.style.overflow = '';
    }

    function lbNav(d) {
      lbI = (lbI + d + lbImgs.length) % lbImgs.length;
      openLb(lbI);
    }
    document.getElementById('lightbox').addEventListener('click', e => {
      if (e.target === e.currentTarget) closeLb();
    });
    document.addEventListener('keydown', e => {
      if (e.key === 'Escape') closeLb();
      else if (e.key === 'ArrowLeft') lbNav(-1);
      else if (e.key === 'ArrowRight') lbNav(1);
    });

    /* TAB SWITCHING */
    document.querySelectorAll('.ptab').forEach(tab => {
      tab.addEventListener('click', () => {
        document.querySelectorAll('.ptab').forEach(t => t.classList.remove('active'));
        document.querySelectorAll('.tab-section').forEach(s => s.classList.remove('active'));
        tab.classList.add('active');
        document.getElementById('tab-' + tab.dataset.tab).classList.add('active');

        const mainContactPanel = document.getElementById('main-contact-panel');
        const tabContentWrapper = document.getElementById('tab-content-wrapper');

        if (tab.dataset.tab === 'itinerary') {
          mainContactPanel.style.display = 'none';
          tabContentWrapper.style.flex = '0 0 100%';
          tabContentWrapper.style.maxWidth = '100%';
        } else {
          mainContactPanel.style.display = '';
          tabContentWrapper.style.flex = '';
          tabContentWrapper.style.maxWidth = '';
        }
      });
    });

    /* DAY ACCORDION */
    function toggleDayCard(header) {
      const card = header.closest('.day-card');
      const isOpen = card.classList.contains('open');
      document.querySelectorAll('.day-card').forEach(c => c.classList.remove('open'));
      if (!isOpen) {
        card.classList.add('open');
        syncSidebar(card.id.replace('daycard-', ''));
      }
    }

    function jumpDay(n, el) {
      syncSidebar(n);
      const card = document.getElementById('daycard-' + n);
      if (card) {
        document.querySelectorAll('.day-card').forEach(c => c.classList.remove('open'));
        card.classList.add('open');
        card.scrollIntoView({
          behavior: 'smooth',
          block: 'start'
        });
      }
    }

    function syncSidebar(n) {
      document.querySelectorAll('.day-sidebar-item').forEach(i => i.classList.remove('active'));
      const active = document.querySelector(`.day-sidebar-item[data-day="${n}"]`);
      if (active) active.classList.add('active');
    }

    /* DOWNLOAD ITINERARY */
    (function () {
      const emailInput = document.getElementById('itinEmail');
      const phoneInput = document.getElementById('itinPhone');
      const emailError = document.getElementById('itinEmailError');
      const phoneError = document.getElementById('itinPhoneError');
      const downloadBtn = document.getElementById('downloadItineraryBtn');
      const hint = document.getElementById('itinHint');

      function isValidEmail(value) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value.trim());
      }

      function isValidPhone(value) {
        const digits = value.replace(/\D/g, '');
        const local = (digits.length === 12 && digits.startsWith('91')) ? digits.slice(2) : digits;
        return /^[6-9]\d{9}$/.test(local);
      }

      function validateField(input, errorEl, message, isValid) {
        const value = input.value.trim();
        if (!value) {
          errorEl.textContent = '';
          input.classList.remove('invalid');
          return false;
        }
        if (!isValid(value)) {
          errorEl.textContent = message;
          input.classList.add('invalid');
          return false;
        }
        errorEl.textContent = '';
        input.classList.remove('invalid');
        return true;
      }

      function validateForm() {
        const emailOk = validateField(emailInput, emailError, 'Please enter a valid email address.', isValidEmail);
        const phoneOk = validateField(phoneInput, phoneError, 'Please enter a valid 10-digit contact number.', isValidPhone);
        const valid = emailOk && phoneOk;
        downloadBtn.disabled = !valid;
        hint.style.display = valid ? 'none' : '';
        return valid;
      }

      function markMissingOnBlur(input, errorEl, fieldName) {
        input.addEventListener('blur', () => {
          if (!input.value.trim()) {
            errorEl.textContent = fieldName + ' is required.';
            input.classList.add('invalid');
          }
        });
      }

      emailInput.addEventListener('input', validateForm);
      phoneInput.addEventListener('input', validateForm);
      markMissingOnBlur(emailInput, emailError, 'Email address');
      markMissingOnBlur(phoneInput, phoneError, 'Contact number');

      function collectItineraryDays() {
        return Array.from(document.querySelectorAll('.day-card')).map(card => ({
          pill: card.querySelector('.day-pill')?.textContent.trim() || '',
          title: card.querySelector('.day-card-title')?.textContent.trim() || '',
          body: card.querySelector('.day-body-text')?.textContent.trim() || '',
          highlights: Array.from(card.querySelectorAll('.day-highlights li')).map(li => li.textContent.trim()),
          hotel: card.querySelector('.day-hotel-chip')?.textContent.trim() || ''
        }));
      }

      function generateItineraryPdf(email, phone) {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF({ unit: 'pt', format: 'a4' });
        const pageWidth = doc.internal.pageSize.getWidth();
        const pageHeight = doc.internal.pageSize.getHeight();
        const margin = 40;
        let y = 56;

        function ensureSpace(lineHeight) {
          if (y + lineHeight > pageHeight - margin) {
            doc.addPage();
            y = 56;
          }
        }

        doc.setFont('helvetica', 'bold');
        doc.setFontSize(18);
        doc.setTextColor(178, 34, 34);
        doc.text('Crimson Holidays', margin, y);
        y += 22;

        doc.setFont('helvetica', 'bold');
        doc.setFontSize(13);
        doc.setTextColor(26, 26, 46);
        const tourTitle = document.querySelector('.dest-hero h1')?.innerText.trim() || 'Your Itinerary';
        doc.text(tourTitle, margin, y);
        y += 18;

        doc.setFont('helvetica', 'normal');
        doc.setFontSize(10);
        doc.setTextColor(90, 90, 100);
        doc.text('Prepared for: ' + email + '  |  ' + phone, margin, y);
        y += 24;

        collectItineraryDays().forEach(day => {
          ensureSpace(30);
          doc.setFont('helvetica', 'bold');
          doc.setFontSize(12);
          doc.setTextColor(178, 34, 34);
          doc.text((day.pill ? day.pill + ': ' : '') + day.title, margin, y);
          y += 16;

          if (day.body) {
            doc.setFont('helvetica', 'normal');
            doc.setFontSize(10);
            doc.setTextColor(40, 40, 40);
            const bodyLines = doc.splitTextToSize(day.body, pageWidth - margin * 2);
            bodyLines.forEach(line => {
              ensureSpace(13);
              doc.text(line, margin, y);
              y += 13;
            });
            y += 4;
          }

          day.highlights.forEach(h => {
            const lines = doc.splitTextToSize('- ' + h, pageWidth - margin * 2 - 10);
            lines.forEach(line => {
              ensureSpace(12);
              doc.text(line, margin + 10, y);
              y += 12;
            });
          });

          if (day.hotel) {
            ensureSpace(16);
            y += 4;
            doc.setFont('helvetica', 'italic');
            doc.setFontSize(10);
            doc.setTextColor(90, 90, 100);
            doc.text(day.hotel, margin, y);
            y += 10;
          }
          y += 16;
        });

        doc.save('Crimson-Holidays-Itinerary.pdf');
      }

      const LEAD_SAVE_URL = 'save-lead.php';

      downloadBtn.addEventListener('click', () => {
        if (!validateForm()) return;
        const email = emailInput.value.trim();
        const phone = phoneInput.value.trim();
        const originalLabel = downloadBtn.innerHTML;

        downloadBtn.disabled = true;
        downloadBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
        hint.style.display = 'none';

        fetch(LEAD_SAVE_URL, {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: new URLSearchParams({ email, phone, page: document.title })
        })
          .then(res => res.json())
          .then(data => {
            if (data.success) {
              generateItineraryPdf(email, phone);
            } else {
              hint.textContent = data.message || 'Could not save your details. Please try again.';
              hint.style.display = '';
            }
          })
          .catch(() => {
            hint.textContent = 'Network error. Please try again.';
            hint.style.display = '';
          })
          .finally(() => {
            downloadBtn.disabled = false;
            downloadBtn.innerHTML = originalLabel;
          });
      });
    })();

    /* PRICE TIERS */
    const prices = {
      standard: {
        price: '25,000',
        strike: '27,778'
      },
      value: {
        price: '19,500',
        strike: '21,667'
      },
      premium: {
        price: '38,000',
        strike: '42,222'
      }
    };

    function onTourTypeChange(v) {
      const p = prices[v] || prices.standard;
      document.getElementById('bcPrice').textContent = '₹ ' + p.price;
      document.getElementById('bcStrike').textContent = '₹ ' + p.strike;
      document.getElementById('mobilePr').textContent = '₹ ' + p.price;
    }

    // function calcPrice() {
    //   alert('For a personalised quote, our journey designer will be in touch within one working day.');
    // }

    function toggleCallback() {
      document.getElementById('callbackForm').classList.toggle('open');
    }

    /* NAVBAR & INSPIRE */
    window.addEventListener('scroll', () => {
      document.getElementById('chNavbar').classList.toggle('scrolled', window.scrollY > 60);
      document.getElementById('inspireMeBtn').classList.toggle('show', window.scrollY > 200);
    });


    /* FADE UP */
    function checkFade() {
      document.querySelectorAll('.fade-up').forEach(el => {
        if (el.getBoundingClientRect().top < window.innerHeight - 40) el.classList.add('visible');
      });
    }
    window.addEventListener('scroll', checkFade);
    checkFade();
    document.getElementById('inspireMeBtn').addEventListener('click', () => window.scrollTo({
      top: 0,
      behavior: 'smooth'
    }));
  </script>
</body>

</html>