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
  <div class="dest-hero" style="background-image:linear-gradient(to bottom,rgba(13,13,13,.82) 0%,rgba(13,13,13,.1) 35%,rgba(13,13,13,.05) 65%,var(--ink) 100%),url('images/africa/botswana.jpg');">
    <div class="container">

      <h1>Bold &amp; Beautiful <em>Botswana</em></h1>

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
              </div>
              <hr class="cc-divider">
              <div class="cc-section">
                <div class="cc-row">
                  <i class="fas fa-envelope cc-icon"></i>
                  <div class="cc-email">
                    <a href="mailto:info@crimsonholidays.com">info@crimsonholidays.com</a>
                  </div>
                </div>
                <!-- <p class="cc-note">We'll respond within 24 hours</p> -->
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
                    <div class="overview-value">7 Nights / 8 Days</div>
                  </div>
                  <div class="overview-item">
                    <div class="overview-icon"><i class="fas fa-route"></i></div>
                    <div class="overview-label">Route</div>
                    <div class="overview-value">Maun &rarr; Moremi &rarr; Chobe &rarr; Victoria Falls</div>
                  </div>
                  <div class="overview-item">
                    <div class="overview-icon"><i class="fas fa-users"></i></div>
                    <div class="overview-label">Tour Type</div>
                    <div class="overview-value">Customised Tour</div>
                  </div>
                  <div class="overview-item">
                    <div class="overview-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="overview-label">Destinations</div>
                    <div class="overview-value">4 Destinations</div>
                  </div>
                </div>
                <div class="overview-text">
                  <h5 style="color: #1a1a2e; margin-bottom: 12px;">About This Tour</h5>
                  <p>Wildlife tourism in Botswana is world-renowned for its pristine wilderness, rich biodiversity, and exclusive safari experiences. The country is home to iconic destinations like the Okavango Delta, a UNESCO-listed wetland teeming with elephants, lions, leopards, and diverse birdlife, and Chobe National Park, famous for one of the largest elephant populations in Africa. Botswana follows a &ldquo;low-volume, high-value&rdquo; tourism model, ensuring minimal environmental impact while offering intimate encounters with wildlife in their natural habitats.</p>
                  <p style="margin-top: 12px;">Visitors can enjoy activities such as game drives, mokoro (canoe) safaris, and guided walking tours, making it a top destination for eco-conscious travelers seeking authentic African safari experiences.</p>
                  <p style="margin-top: 12px;"><strong>Highlights:</strong> The Okavango Delta, The Wildlife of Moremi &amp; Chobe, The Majestic Victoria Falls</p>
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
                  <div class="day-sidebar-item" data-day="6" onclick="jumpDay(6,this)">Day 6</div>
                  <div class="day-sidebar-item" data-day="7" onclick="jumpDay(7,this)">Day 7</div>
                  <div class="day-sidebar-item" data-day="8" onclick="jumpDay(8,this)">Day 8</div>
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
                    <span class="day-card-title">Arrival in Maun</span>
                    <i class="fas fa-chevron-down day-card-chevron"></i>
                  </div>
                  <div class="day-card-body">
                    <div class="day-meal-row"><span class="day-meal-chip"><i class="fas fa-moon"></i> Dinner</span></div>
                    <p class="day-body-text">Welcome to Botswana! Upon arrival at Maun International Airport, you will be met by the representatives of the ground team and transfer to your hotel in Maun. Maun is a vibrant town in northern Botswana, often referred to as the gateway to the famous Okavango Delta. Once a small rural village, Maun has grown into a bustling tourism hub while still retaining its traditional charm and relaxed atmosphere. It serves as the main entry point for safaris, offering access to breathtaking wildlife experiences and scenic flights over the delta. The town is known for its unique blend of modern facilities and rustic beauty, where donkeys and cattle still roam freely alongside shops and lodges. In the afternoon/evening, enjoy a half day tour of Maun Town and return to your hotel by evening for dinner.</p>
                    <ul class="day-highlights">
                      <li><i class="fas fa-check-circle"></i>Maun International Airport pickup &amp; transfer</li>
                      <li><i class="fas fa-check-circle"></i>Half day tour of Maun Town</li>
                      <li><i class="fas fa-check-circle"></i>Hotel check-in &amp; dinner</li>
                    </ul>
                    <div><span class="day-hotel-chip"><i class="fas fa-bed"></i> Overnight: Hotel in Maun</span></div>
                  </div>
                </div>

                <div class="day-card" id="daycard-2">
                  <div class="day-card-header" onclick="toggleDayCard(this)">
                    <span class="day-pill">Day 2</span>
                    <span class="day-card-title">The Okavango Delta</span>
                    <i class="fas fa-chevron-down day-card-chevron"></i>
                  </div>
                  <div class="day-card-body">
                    <div class="day-meal-row"><span class="day-meal-chip"><i class="fas fa-sun"></i> Breakfast</span><span class="day-meal-chip"><i class="fas fa-moon"></i> Dinner</span></div>
                    <p class="day-body-text">Breakfast at the hotel in Maun. Start your day with a Mokoro Boat Safari on the Okavango River Delta and return to your hotel by afternoon. The Okavango Delta is one of the world's largest inland deltas, located in northern Botswana. Formed by the seasonal flooding of the Okavango River, it creates a unique wetland ecosystem in the middle of the Kalahari Desert. This rich habitat supports an incredible diversity of wildlife, including elephants, lions, hippos, crocodiles, and hundreds of bird species. The delta's maze of lagoons, channels, and islands provides ideal conditions for safaris, especially traditional mokoro (dugout canoe) rides that allow visitors to explore its serene waterways. In the evening, some time at leisure — you can choose to rest or indulge in optional activities like Okavango Delta By Air &amp; more. Dinner at hotel and rest.</p>
                    <ul class="day-highlights">
                      <li><i class="fas fa-check-circle"></i>Mokoro (dugout canoe) safari on the Okavango Delta</li>
                      <li><i class="fas fa-check-circle"></i>Optional: Okavango Delta by air</li>
                      <li><i class="fas fa-check-circle"></i>Evening at leisure &amp; dinner at hotel</li>
                    </ul>
                    <div><span class="day-hotel-chip"><i class="fas fa-bed"></i> Overnight: Hotel in Maun</span></div>
                  </div>
                </div>

                <div class="day-card" id="daycard-3">
                  <div class="day-card-header" onclick="toggleDayCard(this)">
                    <span class="day-pill">Day 3</span>
                    <span class="day-card-title">Maun &ndash; Moremi Game Reserve</span>
                    <i class="fas fa-chevron-down day-card-chevron"></i>
                  </div>
                  <div class="day-card-body">
                    <div class="day-meal-row"><span class="day-meal-chip"><i class="fas fa-sun"></i> Breakfast</span><span class="day-meal-chip"><i class="fas fa-utensils"></i> Lunch</span><span class="day-meal-chip"><i class="fas fa-moon"></i> Dinner</span></div>
                    <p class="day-body-text">Breakfast at the hotel and check out in the morning. Drive northwards from Maun for around 3 hours to reach Moremi Game Reserve. Upon arrival, check in at the lodge and enjoy lunch. Moremi Game Reserve is one of Africa's most spectacular wildlife destinations, located within the lush Okavango Delta. Known for its remarkable diversity of habitats — ranging from floodplains and lagoons to woodlands and grasslands — the reserve supports an incredible variety of wildlife, including elephants, lions, leopards, buffalo, and rare species like African wild dogs. Unlike many other reserves, Moremi combines both land and water-based safari experiences, such as game drives and mokoro excursions. In the afternoon, enjoy a game drive inside Moremi Game Reserve and return to your lodge in the evening for dinner and rest.</p>
                    <ul class="day-highlights">
                      <li><i class="fas fa-check-circle"></i>Scenic drive from Maun to Moremi Game Reserve</li>
                      <li><i class="fas fa-check-circle"></i>Afternoon game drive inside Moremi</li>
                      <li><i class="fas fa-check-circle"></i>Lodge check-in, lunch &amp; dinner</li>
                    </ul>
                    <div><span class="day-hotel-chip"><i class="fas fa-bed"></i> Overnight: Moremi Game Reserve</span></div>
                  </div>
                </div>

                <div class="day-card" id="daycard-4">
                  <div class="day-card-header" onclick="toggleDayCard(this)">
                    <span class="day-pill">Day 4</span>
                    <span class="day-card-title">Moremi Game Reserve &ndash; Chobe National Park</span>
                    <i class="fas fa-chevron-down day-card-chevron"></i>
                  </div>
                  <div class="day-card-body">
                    <div class="day-meal-row"><span class="day-meal-chip"><i class="fas fa-sun"></i> Breakfast</span><span class="day-meal-chip"><i class="fas fa-utensils"></i> Lunch</span><span class="day-meal-chip"><i class="fas fa-moon"></i> Dinner</span></div>
                    <p class="day-body-text">Breakfast at the lodge and enjoy another game drive inside the majestic Moremi Game Reserve. Back to your lodge in the afternoon for lunch and then check out. By late afternoon, depart for Chobe National Park. Upon arrival, enjoy time at leisure by the river and spot elephant herds from afar. Dinner at the lodge and rest.</p>
                    <ul class="day-highlights">
                      <li><i class="fas fa-check-circle"></i>Morning game drive in Moremi Game Reserve</li>
                      <li><i class="fas fa-check-circle"></i>Drive to Chobe National Park</li>
                      <li><i class="fas fa-check-circle"></i>Riverside leisure time &amp; elephant spotting</li>
                    </ul>
                    <div><span class="day-hotel-chip"><i class="fas fa-bed"></i> Overnight: Chobe National Park</span></div>
                  </div>
                </div>

                <div class="day-card" id="daycard-5">
                  <div class="day-card-header" onclick="toggleDayCard(this)">
                    <span class="day-pill">Day 5</span>
                    <span class="day-card-title">Chobe National Park</span>
                    <i class="fas fa-chevron-down day-card-chevron"></i>
                  </div>
                  <div class="day-card-body">
                    <div class="day-meal-row"><span class="day-meal-chip"><i class="fas fa-sun"></i> Breakfast</span><span class="day-meal-chip"><i class="fas fa-utensils"></i> Lunch</span><span class="day-meal-chip"><i class="fas fa-moon"></i> Dinner</span></div>
                    <p class="day-body-text">Breakfast at the hotel and start with a morning game drive inside Chobe National Park. Back to the lodge after the drive and enjoy lunch before some afternoon rest. Chobe National Park is one of Africa's premier wildlife destinations, renowned for having one of the largest concentrations of elephants in the world, along with lions, leopards, buffalo, and diverse birdlife. Its varied ecosystems — ranging from floodplains and swamps to woodlands — support rich biodiversity and create stunning landscapes. Boat safaris on the Chobe River are especially popular, allowing visitors to observe animals gathering at the water's edge. In the late afternoon, depart again for a game drive and return to the lodge by evening. Dinner at the lodge and rest.</p>
                    <ul class="day-highlights">
                      <li><i class="fas fa-check-circle"></i>Morning game drive in Chobe National Park</li>
                      <li><i class="fas fa-check-circle"></i>Afternoon/evening game drive</li>
                      <li><i class="fas fa-check-circle"></i>One of Africa's largest elephant populations</li>
                    </ul>
                    <div><span class="day-hotel-chip"><i class="fas fa-bed"></i> Overnight: Chobe National Park</span></div>
                  </div>
                </div>

                <div class="day-card" id="daycard-6">
                  <div class="day-card-header" onclick="toggleDayCard(this)">
                    <span class="day-pill">Day 6</span>
                    <span class="day-card-title">Chobe National Park &ndash; Victoria Falls</span>
                    <i class="fas fa-chevron-down day-card-chevron"></i>
                  </div>
                  <div class="day-card-body">
                    <div class="day-meal-row"><span class="day-meal-chip"><i class="fas fa-sun"></i> Breakfast</span><span class="day-meal-chip"><i class="fas fa-utensils"></i> Lunch</span><span class="day-meal-chip"><i class="fas fa-moon"></i> Dinner</span></div>
                    <p class="day-body-text">Breakfast at the hotel and then start with a morning game drive. Post the game drive, return to the lodge for lunch and check out. Cross the border from Botswana into Zimbabwe and arrive in Victoria Falls by late afternoon. Check in at the hotel and rest for some time. In the evening, enjoy a Boma Dinner — a vibrant cultural experience that immerses visitors in the rich traditions of Zimbabwe, hosted at venues like The Boma &ndash; Dinner &amp; Drum Show, with a feast of local delicacies, energetic drumming performances, traditional dance, and interactive storytelling. Get driven to the Boma Center for dinner and back to your hotel by late evening.</p>
                    <ul class="day-highlights">
                      <li><i class="fas fa-check-circle"></i>Final morning game drive in Chobe</li>
                      <li><i class="fas fa-check-circle"></i>Border crossing from Botswana into Zimbabwe</li>
                      <li><i class="fas fa-check-circle"></i>Boma Dinner &ndash; drums, dance &amp; local cuisine</li>
                    </ul>
                    <div><span class="day-hotel-chip"><i class="fas fa-bed"></i> Overnight: Victoria Falls</span></div>
                  </div>
                </div>

                <div class="day-card" id="daycard-7">
                  <div class="day-card-header" onclick="toggleDayCard(this)">
                    <span class="day-pill">Day 7</span>
                    <span class="day-card-title">Victoria Falls</span>
                    <i class="fas fa-chevron-down day-card-chevron"></i>
                  </div>
                  <div class="day-card-body">
                    <div class="day-meal-row"><span class="day-meal-chip"><i class="fas fa-sun"></i> Breakfast</span><span class="day-meal-chip"><i class="fas fa-moon"></i> Dinner</span></div>
                    <p class="day-body-text">Breakfast at the hotel and a guided tour of Victoria Falls. Visit the falls from both the Zimbabwe &amp; Zambian side. Back to Victoria Falls by late afternoon, with time at leisure to explore or indulge in optional activities like the Gorge Swing, Zipline, or Victoria Falls by Helicopter. Victoria Falls is one of the most spectacular natural wonders in the world, located on the border between Zambia and Zimbabwe along the mighty Zambezi River. Known locally as Mosi-oa-Tunya, meaning &ldquo;The Smoke That Thunders,&rdquo; the falls are famous for their immense width and powerful cascade of water. Discovered by the Scottish explorer David Livingstone in 1855, Victoria Falls is a major tourist attraction and a UNESCO World Heritage Site. In the evening, enjoy a sunset dinner cruise on the Zambezi River and return to your hotel by late evening.</p>
                    <ul class="day-highlights">
                      <li><i class="fas fa-check-circle"></i>Guided tour of Victoria Falls &ndash; Zimbabwe &amp; Zambia side</li>
                      <li><i class="fas fa-check-circle"></i>Optional: Gorge Swing, Zipline, Helicopter ride</li>
                      <li><i class="fas fa-check-circle"></i>Sunset Zambezi River dinner cruise</li>
                    </ul>
                    <div><span class="day-hotel-chip"><i class="fas fa-bed"></i> Overnight: Victoria Falls</span></div>
                  </div>
                </div>

                <div class="day-card" id="daycard-8">
                  <div class="day-card-header" onclick="toggleDayCard(this)">
                    <span class="day-pill">Day 8</span>
                    <span class="day-card-title">Departure</span>
                    <i class="fas fa-chevron-down day-card-chevron"></i>
                  </div>
                  <div class="day-card-body">
                    <div class="day-meal-row"><span class="day-meal-chip"><i class="fas fa-sun"></i> Breakfast</span></div>
                    <p class="day-body-text">Breakfast at the hotel and, according to your flight timings, transfer to Victoria Falls International Airport for your flight back home.</p>
                    <ul class="day-highlights">
                      <li><i class="fas fa-check-circle"></i>Breakfast at hotel</li>
                      <li><i class="fas fa-check-circle"></i>Transfer to Victoria Falls International Airport</li>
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
                    <li><i class="fas fa-check-circle"></i>2 nights in Victoria Falls &amp; Maun on HB (Half Board)</li>
                    <li><i class="fas fa-check-circle"></i>1 night in Moremi &amp; 2 nights in Chobe on FB (Full Board)</li>
                    <li><i class="fas fa-check-circle"></i>Visit to Victoria Falls from Zimbabwe &amp; Zambia</li>
                    <li><i class="fas fa-check-circle"></i>Sunset Zambezi Dinner Cruise</li>
                    <li><i class="fas fa-check-circle"></i>Boma Center Dinner</li>
                    <li><i class="fas fa-check-circle"></i>Transport in a 4x4 safari land cruiser (open roof &amp; windows, non-AC) for game viewing in Botswana</li>
                    <li><i class="fas fa-check-circle"></i>Water in the vehicle while on safari (500 ml per person per day)</li>
                    <li><i class="fas fa-check-circle"></i>Services of an English-speaking driver guide</li>
                    <li><i class="fas fa-check-circle"></i>All airport transfers (on private basis)</li>
                    <li><i class="fas fa-check-circle"></i>All park entry fees</li>
                    <li><i class="fas fa-check-circle"></i>GST (5%) as per government regulation</li>
                    <li><i class="fas fa-check-circle"></i>TCS (2%) as per government regulation</li>
                    <li><i class="fas fa-check-circle"></i>Travel insurance (for Indian Nationals / OCI Holders)</li>
                  </ul>
                </div>
                <div class="col-md-6">
                  <div class="ie-section-title exc"><i class="fas fa-times-circle me-1"></i>Not Included</div>
                  <ul class="ie-list exc">
                    <li><i class="fas fa-times-circle"></i>Botswana &amp; Zimbabwe E-Visa / ETA fees</li>
                    <li><i class="fas fa-times-circle"></i>International flight fares</li>
                    <li><i class="fas fa-times-circle"></i>Early check-in &amp; late check-out charges unless specifically mentioned</li>
                    <li><i class="fas fa-times-circle"></i>Tips, gratuities &amp; personal expenses</li>
                    <li><i class="fas fa-times-circle"></i>Meals not mentioned in the itinerary</li>
                    <li><i class="fas fa-times-circle"></i>Anything not mentioned in the inclusions</li>
                    <li><i class="fas fa-times-circle"></i>Entrance fees if not mentioned in particular</li>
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
                    <td>Arrival in Maun</td>
                    <td>Airport transfer, half day Maun town tour</td>
                    <td>Maun</td>
                  </tr>
                  <tr>
                    <td><strong>Day 2</strong></td>
                    <td>The Okavango Delta</td>
                    <td>Mokoro boat safari on the Okavango Delta</td>
                    <td>Maun</td>
                  </tr>
                  <tr>
                    <td><strong>Day 3</strong></td>
                    <td>Maun &rarr; Moremi Game Reserve</td>
                    <td>Drive to Moremi, afternoon game drive</td>
                    <td>Moremi Game Reserve</td>
                  </tr>
                  <tr>
                    <td><strong>Day 4</strong></td>
                    <td>Moremi &rarr; Chobe National Park</td>
                    <td>Morning game drive, drive to Chobe, riverside leisure</td>
                    <td>Chobe National Park</td>
                  </tr>
                  <tr>
                    <td><strong>Day 5</strong></td>
                    <td>Chobe National Park</td>
                    <td>Morning &amp; evening game drives</td>
                    <td>Chobe National Park</td>
                  </tr>
                  <tr>
                    <td><strong>Day 6</strong></td>
                    <td>Chobe &rarr; Victoria Falls</td>
                    <td>Game drive, border crossing, Boma Dinner</td>
                    <td>Victoria Falls</td>
                  </tr>
                  <tr>
                    <td><strong>Day 7</strong></td>
                    <td>Victoria Falls</td>
                    <td>Guided falls tour (Zimbabwe &amp; Zambia), sunset Zambezi cruise</td>
                    <td>Victoria Falls</td>
                  </tr>
                  <tr>
                    <td><strong>Day 8</strong></td>
                    <td>Departure</td>
                    <td>Transfer to Victoria Falls International Airport</td>
                    <td>&mdash;</td>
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
                <div class="highlight-item"><i class="fas fa-water"></i><span>The Okavango Delta &ndash; UNESCO-listed wetland</span></div>
                <div class="highlight-item"><i class="fas fa-paw"></i><span>Wildlife of Moremi Game Reserve &amp; Chobe National Park</span></div>
                <div class="highlight-item"><i class="fas fa-mountain"></i><span>The Majestic Victoria Falls &ndash; Mosi-oa-Tunya</span></div>
                <div class="highlight-item"><i class="fas fa-ship"></i><span>Mokoro (dugout canoe) safari on the Delta</span></div>
                <div class="highlight-item"><i class="fas fa-binoculars"></i><span>Game drives in a 4x4 open-roof safari vehicle</span></div>
                <div class="highlight-item"><i class="fas fa-drum"></i><span>Boma Center Dinner &amp; Drum Show</span></div>
                <div class="highlight-item"><i class="fas fa-glass-cheers"></i><span>Sunset Zambezi Dinner Cruise</span></div>
                <div class="highlight-item"><i class="fas fa-flag"></i><span>Victoria Falls from both Zimbabwe &amp; Zambia</span></div>
                <div class="highlight-item"><i class="fas fa-elephant"></i><span>One of Africa's largest elephant populations in Chobe</span></div>
                <div class="highlight-item"><i class="fas fa-wind"></i><span>Optional: Gorge Swing, Zipline &amp; Helicopter over the Falls</span></div>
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
        const tourTitle = document.querySelector('.dest-hero h1')?.textContent.trim() || 'Your Itinerary';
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
