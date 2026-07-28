<!DOCTYPE html>
<html lang="en">

<?php include 'head.php' ?>
</head>

<body>



  <?php include 'menu.php' ?>
  <!-- ── HERO (FULL-SCREEN VIDEO) ── -->
  <section class="hero-section">
    <div class="hero-video-wrap">
      <div class="hero-fallback"></div>
      <video id="heroVideo" autoplay muted loop playsinline preload="metadata">
        <source src="https://videos.pexels.com/video-files/3571264/3571264-uhd_2560_1440_30fps.mp4" type="video/mp4">
      </video>
    </div>
    <!--
  <button class="hero-mute-btn" id="heroMuteBtn" aria-label="Toggle sound">
    <i class="fas fa-volume-mute" id="muteIcon"></i>
  </button>
  -->
    <div class="hero-scroll" id="heroScroll" style="cursor: pointer;">
      <div class="hero-scroll-line"></div>
      <span>scroll</span>
    </div>
    <div class="hero-content">
      <span class="hero-tag">Bespoke Luxury Travel since 2006</span>
      <h1 class="hero-title">
        <span class="d-block">travelll</span>
        <span class="d-block"><em>to feel</em></span>
      </h1>
      <p class="hero-sub">Journeys curated for those who seek more than a destination</p>
    </div>
  </section>

  <!-- ── INTRO ── -->
  <section class="intro-section container">
    <div class="row justify-content-center">
      <div class="col-12 col-md-9 fade-up">
        <div class="section-label mb-4">
          <span class="label-line"></span>
          <span>Who We Are</span>
          <span class="label-line"></span>
        </div>
        <h2>Would you rather be somewhere extraordinary? Let us take you there.</h2>
        <p>Travel is not just movement — it is transformation. At Crimson Holidays, we believe every journey should change you in some small, beautiful way. We seek out the rare, the remarkable, and the deeply personal, then weave them into experiences that last a lifetime.</p>
        <div class="brand-wordmark">Crimson Holidays</div>
      </div>
    </div>
  </section>

  <hr class="section-divider">

  <!-- ── CURATE THE WILD ── -->
  <section class="full-bg-section">
    <div class="full-bg-text">
      We craft journeys that are rare,<br>deeply personal,<br>and utterly<br>unforgettable
    </div>
  </section>

  <!-- ── KNOW THE UNKNOWN + EXP SLIDER ── -->
  <section class="know-section container-fluid px-0">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-12 col-md-9">
          <div class="section-label fade-up">
            <span class="label-line"></span>
            <span>Signature Experiences</span>
            <span class="label-line"></span>
          </div>
          <h2 class="text-center text-gold mb-3 fade-up" style="font-size:clamp(22px,3vw,36px);">Discover the world's finest corners</h2>
          <p class="body-text text-center fade-up" style="max-width:700px;margin:0 auto 50px;font-size:15px;">Every experience we offer has been lived by our team first — tested, refined, and elevated. We bring you only what has moved us deeply, knowing it will move you too.</p>
        </div>
      </div>
    </div>
    <div class="exp-slider-wrap">
      <div class="exp-slider" id="expSlider">
        <div class="exp-slide">
          <div class="exp-image-det"><img src="images/tours-img1.jpg" alt="Amalfi Coast"></div>
          <div class="exp-content">
            <p class="exp-h1">Amalfi</p>
            <p class="exp-h2">Private Coast Villa Experience</p><a href="#" class="exp-explore">EXPLORE <i class="fas fa-arrow-right"></i></a>
          </div>
        </div>
        <div class="exp-slide">
          <div class="exp-image-det"><img src="images/tours-img2.jpg" alt="Kyoto"></div>
          <div class="exp-content">
            <p class="exp-h1">Kyoto</p>
            <p class="exp-h2">Temples &amp; Tea Ceremony Retreat</p><a href="#" class="exp-explore">EXPLORE <i class="fas fa-arrow-right"></i></a>
          </div>
        </div>
        <div class="exp-slide">
          <div class="exp-image-det"><img src="images/tours-img1.jpg" alt="Serengeti"></div>
          <div class="exp-content">
            <p class="exp-h1">Serengeti</p>
            <p class="exp-h2">Private Safari Under the Stars</p><a href="#" class="exp-explore">EXPLORE <i class="fas fa-arrow-right"></i></a>
          </div>
        </div>
        <div class="exp-slide">
          <div class="exp-image-det"><img src="images/tours-img3.jpg" alt="Patagonia"></div>
          <div class="exp-content">
            <p class="exp-h1">Patagonia</p>
            <p class="exp-h2">Edge of the World Expedition</p><a href="#" class="exp-explore">EXPLORE <i class="fas fa-arrow-right"></i></a>
          </div>
        </div>
      </div>
      <div class="exp-arrows">
        <button class="exp-arr" id="expPrev"><i class="fas fa-long-arrow-alt-left"></i></button>
        <button class="exp-arr" id="expNext"><i class="fas fa-long-arrow-alt-right"></i></button>
      </div>
    </div>
  </section>

  <!-- ── READ OUR STORY ── -->
  <section class="story-cta">
    <div class="section-label mb-3 fade-up"><span class="label-line"></span><span>Our Story</span><span class="label-line"></span></div>
    <h2 class="fade-up">Curators of extraordinary travel experiences, trusted by discerning travellers since 2006</h2>
    <a href="#" class="btn-ch mt-3 fade-up">read our story <i class="fas fa-arrow-right"></i></a>
  </section>

  <hr class="section-divider">

  <!-- ── SIGNATURE PROMISE ── -->
  <section class="signature-section">
    <div class="signature-content fade-up">
      <h2>The <span class="crimson-word">Crimson Promise,</span></h2>
      <p>When you travel with Crimson Holidays, no detail is too small. Every room, every table, every private guide has been arranged with you in mind. That is the Crimson Promise.</p>
      <a href="#" class="btn-ch">OUR PROMISES <i class="fas fa-arrow-right"></i></a>
    </div>
  </section>

  <!-- ── PROMISE ── -->
  <section class="promise-section">
    <h2 class="fade-up">If you are reading this, you already know you deserve better than ordinary.</h2>
    <a href="#" class="btn-ch mt-3 fade-up">yes, take me somewhere extraordinary <i class="fas fa-arrow-right"></i></a>
  </section>

  <hr class="section-divider">

 
  <!-- ── TRAVEL JOURNALS ── -->
  <section class="stories-section" style="padding:55px 0 0;">
    <div class="container">
      <div class="ch-stories-title fade-up"><span class="t1">Crimson </span><span class="t2">Journals</span></div>
      <p class="stories-intro fade-up">Travel leaves its mark long after the bags are unpacked. Our Journals are a space to relive, reimagine, and be inspired.</p>
    </div>
    <div class="newblog-wrap mb-5">
      <div class="newblog" id="newblog">
        <div class="nb-slide" style="background-image:linear-gradient(rgba(0,0,0,0) 15%,#0d0d0d 100%),url('images/tours-img7.jpg');">
          <div class="nb-meta">
            <h4>Venice &amp; the Dolomites</h4><span class="nb-date">18 – 26 September 2025</span>
          </div>
          <p class="nb-excerpt"><strong style="color:var(--gold);font-size:16px;font-family:'Cormorant Garamond',serif;font-style:italic;">Into the soul of northern Italy.</strong><br><br>From the shimmering canals of Venice to the dramatic peaks of the Dolomites, this nine-day journey moves at the pace of poetry.<br><br><a href="#">ENQUIRE NOW &emsp;<i class="fas fa-arrow-right"></i></a></p>
        </div>
        <div class="nb-slide" style="background-image:linear-gradient(rgba(0,0,0,0) 15%,#0d0d0d 100%),url('images/tours-img5.jpg');">
          <div class="nb-meta">
            <h4>Rajasthan in Royal Style</h4><span class="nb-date">3 – 12 November 2025</span>
          </div>
          <p class="nb-excerpt"><strong style="color:var(--gold);font-size:16px;font-family:'Cormorant Garamond',serif;font-style:italic;">Palaces, deserts &amp; living heritage.</strong><br><br>Sleep in converted maharaja palaces, ride camels at sunrise, and dine under the stars in a private desert camp.<br><br><a href="#">ENQUIRE NOW &emsp;<i class="fas fa-arrow-right"></i></a></p>
        </div>
        <div class="nb-slide" style="background-image:linear-gradient(rgba(0,0,0,0) 15%,#0d0d0d 100%),url('images/tours-img7.jpg');">
          <div class="nb-meta">
            <h4>Peru: Inca Trails</h4><span class="nb-date">8 – 17 February 2026</span>
          </div>
          <p class="nb-excerpt"><strong style="color:var(--gold);font-size:16px;font-family:'Cormorant Garamond',serif;font-style:italic;">Ancient civilisation, modern wonder.</strong><br><br>Private access to Machu Picchu at first light, boutique haciendas, and a cooking class in Cusco.<br><br><a href="#">ENQUIRE NOW &emsp;<i class="fas fa-arrow-right"></i></a></p>
        </div>
        <div class="nb-slide" style="background-image:linear-gradient(rgba(0,0,0,0) 15%,#0d0d0d 100%),url('images/tours-img6.jpg');">
          <div class="nb-meta">
            <h4>Morocco: Medinas &amp; Mountains</h4><span class="nb-date">22 – 30 March 2026</span>
          </div>
          <p class="nb-excerpt"><strong style="color:var(--gold);font-size:16px;font-family:'Cormorant Garamond',serif;font-style:italic;">Where ancient meets extraordinary.</strong><br><br>Wander the souks of Fez, sip mint tea in a riad, and trek the Atlas Mountains with a Berber guide.<br><br><a href="#">ENQUIRE NOW &emsp;<i class="fas fa-arrow-right"></i></a></p>
        </div>
      </div>
    </div>
    <div class="posts-slider-wrap">
      <div class="posts-slider" id="postSlider">
        <div class="ps-slide">
          <div class="ps-feat-img"><img src="images/tours-img9.jpg" alt="Maldives"></div>
          <div class="ps-content">
            <div class="ps-title-col"><a href="#">
                <h3 class="ps-title">Why the Maldives is Best Experienced by Private Seaplane</h3>
              </a></div>
            <div class="ps-excerpt-col">
              <p class="ps-excerpt">Arriving over turquoise atolls at altitude changes how you see the islands before you've even touched down.</p><a class="ps-read" href="#">Read the Journal <i class="fas fa-arrow-right"></i></a>
            </div>
          </div>
        </div>
        <div class="ps-slide">
          <div class="ps-feat-img"><img src="images/boat.jpg" alt="Alps"></div>
          <div class="ps-content">
            <div class="ps-title-col"><a href="#">
                <h3 class="ps-title">A Week in the Swiss Alps: Silence, Snow, and the World's Best Hot Chocolate</h3>
              </a></div>
            <div class="ps-excerpt-col">
              <p class="ps-excerpt">High altitude, low crowds, and an alpine chalet that felt like stepping into a fairytale.</p><a class="ps-read" href="#">Read the Journal <i class="fas fa-arrow-right"></i></a>
            </div>
          </div>
        </div>
        <div class="ps-slide">
          <div class="ps-feat-img"><img src="images/tours-img1.jpg" alt="Serengeti"></div>
          <div class="ps-content">
            <div class="ps-title-col"><a href="#">
                <h3 class="ps-title">The Great Migration: What Nobody Tells You About Witnessing It Up Close</h3>
              </a></div>
            <div class="ps-excerpt-col">
              <p class="ps-excerpt">One million wildebeest and the stillness of an African dawn. Our guide to seeing the migration without the crowds.</p><a class="ps-read" href="#">Read the Journal <i class="fas fa-arrow-right"></i></a>
            </div>
          </div>
        </div>
      </div>
      <div class="ps-arrows">
        <button class="ps-arr" id="psPrev"><i class="fas fa-long-arrow-alt-left"></i></button>
        <button class="ps-arr" id="psNext"><i class="fas fa-long-arrow-alt-right"></i></button>
      </div>
    </div>
  </section>

  <!-- ── GET STARTED ── -->
  <section class="get-started-section">
    <div class="container">
      <div class="get-started-box fade-up">
        <div class="section-label mb-3"><span class="label-line"></span><span>Begin Your Journey</span><span class="label-line"></span></div>
        <h2>Let us get to know you</h2>
        <p>Our journey designers would love to understand your travel dreams. Share a little about yourself and we'll craft something truly personal.</p>
        <a href="#step-form" class="btn-ch-solid">Start the Conversation</a>
      </div>
    </div>
  </section>

  <hr class="section-divider">

  <!-- ── TESTIMONIALS ── -->
  <section style="padding:55px 0 20px;">
    <div class="container">
      <div class="ch-stories-title fade-up"><span class="t1">Traveller </span><span class="t2">Stories</span></div>
    </div>
    <div class="review-wrap">
      <div id="review">
        <div class="rv-slide">
          <div class="review-card" style="background-image:linear-gradient(rgba(0,0,0,0) 45%,rgba(13,13,13,.98) 100%),url('images/boat.jpg?w=900&q=80');">
            <div class="rv-meta"><span class="rv-region">Switzerland</span>
              <div class="rv-stars">★★★★★</div>
              <h4>Eleanor &amp; James H.</h4>
            </div>
            <p class="rv-quote">"Our tenth wedding anniversary was everything we had dreamed of and more. Every detail was perfect. Crimson Holidays understood what we needed before we did."</p>
          </div>
        </div>
        <div class="rv-slide">
          <div class="review-card" style="background-image:linear-gradient(rgba(0,0,0,0) 45%,rgba(13,13,13,.98) 100%),url('images/tours-img6.jpg?w=900&q=80');background-position:center;">
            <div class="rv-meta"><span class="rv-region">Rajasthan, India</span>
              <div class="rv-stars">★★★★★</div>
              <h4>Priya &amp; Ravi M.</h4>
            </div>
            <p class="rv-quote">"We have been to India many times but Rajasthan through Crimson's eyes was completely new. It was India at its very finest."</p>
          </div>
        </div>
        <div class="rv-slide">
          <div class="review-card" style="background-image:linear-gradient(rgba(0,0,0,0) 45%,rgba(13,13,13,.98) 100%),url('images/boat.jpg?w=900&q=80');background-position:center;">
            <div class="rv-meta"><span class="rv-region">Tanzania</span>
              <div class="rv-stars">★★★★★</div>
              <h4>The Okafor Family</h4>
            </div>
            <p class="rv-quote">"Seeing the migration with our children was a life-changing moment. Our guide was exceptional and nothing was left to chance. We will be back."</p>
          </div>
        </div>
        <div class="rv-slide">
          <div class="review-card" style="background-image:linear-gradient(rgba(0,0,0,0) 45%,rgba(13,13,13,.98) 100%),url('images/tours-img1.jpg?w=900&q=80');">
            <div class="rv-meta"><span class="rv-region">Amalfi Coast, Italy</span>
              <div class="rv-stars">★★★★★</div>
              <h4>Sophie &amp; Thomas L.</h4>
            </div>
            <p class="rv-quote">"Our honeymoon was simply flawless. We expected luxury — we received magic. Thank you, Crimson Holidays."</p>
          </div>
        </div>
        <div class="rv-slide">
          <div class="review-card" style="background-image:linear-gradient(rgba(0,0,0,0) 45%,rgba(13,13,13,.98) 100%),url('images/tours-img7.jpg?w=900&q=80');">
            <div class="rv-meta"><span class="rv-region">Peru</span>
              <div class="rv-stars">★★★★★</div>
              <h4>Marcus R.</h4>
            </div>
            <p class="rv-quote">"Machu Picchu at sunrise with only our guide and the mist — that moment alone was worth everything. Crimson Holidays are simply the best."</p>
          </div>
        </div>
      </div>
      <div class="rv-arrows">
        <button class="rv-arr" id="rvPrev"><i class="fas fa-long-arrow-alt-left"></i></button>
        <button class="rv-arr" id="rvNext"><i class="fas fa-long-arrow-alt-right"></i></button>
      </div>
    </div>
  </section>

  <!-- ── GALLERY STRIP ── -->
  <div class="gallery-strip">
    <img src="images/tours-img9.jpg?w=500&q=70" alt="Beach">
    <img src="images/boat.jpg?w=500&q=70" alt="Mountains">
    <img src="images/tours-img1.jpg?w=500&q=70" alt="Safari">
    <img src="images/tours-img8.jpg?w=500&q=70" alt="Japan">
    <img src="images/tours-img1.jpg?w=500&q=70" alt="Amalfi">
  </div>

  <hr class="section-divider">

  <!-- ── STEP-WISE FORM ── -->
  <!-- <section class="step-form-section" id="step-form">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-lg-8">
        <div class="section-label mb-3"><span class="label-line"></span><span>Your Journey Begins Here</span><span class="label-line"></span></div>
        <span class="form-title-span">Tell us about your dream journey</span>
        <span class="form-sub-span">Our journey designers will read every word and craft something personal just for you.<br>No templates. No shortcuts. Just exceptional travel.</span>
        <form id="stepWiseForm" novalidate>
          <div class="step-tab active" data-step="1"><span class="q-no">1</span><h4>How do you prefer to travel?</h4><div class="options-grid"><button type="button" class="opt-btn" data-name="Travel style" data-val="Meticulously planned, every detail confirmed">I like every detail confirmed in advance</button><button type="button" class="opt-btn" data-name="Travel style" data-val="Planned but with room for spontaneity">Planned, but I love a little spontaneity</button><button type="button" class="opt-btn" data-name="Travel style" data-val="Guide me — I trust your expertise">Guide me completely — I trust your expertise</button></div></div>
          <div class="form-path" id="path1"></div>
          <div class="step-tab" data-step="2"><span class="q-no">2</span><h4>Who will be joining you?</h4><div class="options-grid"><button type="button" class="opt-btn" data-name="Travellers" data-val="Family with children" data-addl="paxFields">Family with children</button><button type="button" class="opt-btn" data-name="Travellers" data-val="Couple or honeymoon">Couple or honeymoon</button><button type="button" class="opt-btn" data-name="Travellers" data-val="Solo traveller">Solo traveller</button><button type="button" class="opt-btn" data-name="Travellers" data-val="Group of friends" data-addl="paxFields">Group of friends</button></div><div id="paxFields" style="display:none;margin-top:16px;"><h4 style="font-size:16px;padding-top:0;">How many in your group?</h4><div class="pax-row"><label>Adults</label><input type="number" value="2" min="1" name="Adults" class="step-input" style="width:110px;margin:0;"></div><div class="pax-row"><label>Children</label><input type="number" value="0" min="0" name="Children" class="step-input" style="width:110px;margin:0;"></div><button type="button" class="form-next-btn" data-goto="3">Next</button></div></div>
          <div class="form-path" id="path2"></div>
          <div class="step-tab" data-step="3"><span class="q-no">3</span><h4>How long would you like to travel?</h4><div class="options-grid"><button type="button" class="opt-btn" data-name="Duration" data-val="Short escape (4–6 nights)">Short escape — 4 to 6 nights</button><button type="button" class="opt-btn" data-name="Duration" data-val="Classic journey (7–10 nights)">Classic journey — 7 to 10 nights</button><button type="button" class="opt-btn" data-name="Duration" data-val="Grand adventure (11+ nights)">Grand adventure — 11 nights or more</button></div></div>
          <div class="form-path" id="path3"></div>
          <div class="step-tab" data-step="4"><span class="q-no">4</span><h4>What kind of property suits you best?</h4><div class="options-grid"><button type="button" class="opt-btn" data-name="Property" data-val="Grand five-star hotels">Grand five-star hotels and iconic brands</button><button type="button" class="opt-btn" data-name="Property" data-val="Boutique and intimate luxury">Boutique and intimate luxury lodges</button><button type="button" class="opt-btn" data-name="Property" data-val="Private villas">Private villas with exclusive use</button><button type="button" class="opt-btn" data-name="Property" data-val="Eco-luxury retreats">Eco-luxury camps and retreats</button></div></div>
          <div class="form-path" id="path4"></div>
          <div class="step-tab" data-step="5"><span class="q-no">5</span><h4>What do you most want from this journey?</h4><div class="options-grid"><button type="button" class="opt-btn" data-name="Journey goal" data-val="Complete rest and relaxation">Complete rest and deep relaxation</button><button type="button" class="opt-btn" data-name="Journey goal" data-val="Adventure and new experiences">Adventure and transformative new experiences</button><button type="button" class="opt-btn" data-name="Journey goal" data-val="Culture and connection">Cultural immersion and local connection</button><button type="button" class="opt-btn" data-name="Journey goal" data-val="Romance and celebration">Romance, intimacy or celebration</button></div></div>
          <div class="form-path" id="path5"></div>
          <div class="step-tab" data-step="6"><span class="q-no">6</span><h4>How experienced a traveller are you?</h4><div class="options-grid"><button type="button" class="opt-btn" data-name="Experience" data-val="Very well-travelled">Very well-travelled — I've seen a great deal</button><button type="button" class="opt-btn" data-name="Experience" data-val="Moderately travelled">Moderately travelled — always seeking more</button><button type="button" class="opt-btn" data-name="Experience" data-val="First real luxury journey">This would be my first real luxury journey</button></div></div>
          <div class="form-path" id="path6"></div>
          <div class="step-tab" data-step="7"><span class="q-no">7</span><h4>Do you have any destinations in mind?</h4><textarea class="form-textarea" id="destText" placeholder="Tell us which corners of the world are calling to you…"></textarea><button type="button" class="form-next-btn" data-goto="8" id="destNext">Next</button></div>
          <div class="form-path" id="path7"></div>
          <div class="step-tab" data-step="8"><span class="q-no">8</span><h4>Do you have any dietary or accessibility requirements?</h4><div class="options-grid"><button type="button" class="opt-btn" data-name="Requirements" data-val="Yes" data-addl="reqField">Yes, I have requirements</button><button type="button" class="opt-btn" data-name="Requirements" data-val="No">No special requirements</button></div><div id="reqField" style="display:none;margin-top:14px;"><input type="text" name="Requirements detail" class="step-input" placeholder="Please share any dietary, mobility, or other needs…"><button type="button" class="form-next-btn" data-goto="9">Next</button></div></div>
          <div class="form-path" id="path8"></div>
          <div class="step-tab" data-step="9"><span class="q-no">9</span><h4>Is this journey celebrating a special occasion?</h4><div class="options-grid"><button type="button" class="opt-btn" data-name="Occasion" data-val="Yes" data-addl="occasionField">Yes — and we'd love it to be special</button><button type="button" class="opt-btn" data-name="Occasion" data-val="No">No special occasion</button></div><div id="occasionField" style="display:none;margin-top:14px;"><input type="text" name="Occasion detail" class="step-input" placeholder="Tell us about the celebration…"><button type="button" class="form-next-btn" data-goto="10">Next</button></div></div>
          <div class="form-path" id="path9"></div>
          <div class="step-tab" data-step="10"><span class="q-no">10</span><h4>What is your approximate budget per person, excluding flights?</h4><div class="options-grid"><button type="button" class="opt-btn" data-name="Budget" data-val="£500–£1,000 pp/night">£500 – £1,000 per person per night</button><button type="button" class="opt-btn" data-name="Budget" data-val="£1,000–£2,000 pp/night">£1,000 – £2,000 per person per night</button><button type="button" class="opt-btn" data-name="Budget" data-val="£2,000–£4,000 pp/night">£2,000 – £4,000 per person per night</button><button type="button" class="opt-btn" data-name="Budget" data-val="£4,000+ pp/night">£4,000+ per person per night — no limit</button></div></div>
          <div class="form-path" id="path10"></div>
          <div class="step-tab" data-step="11"><span class="q-no">11</span><h4>How would you prefer us to get in touch?</h4><div class="options-grid"><button type="button" class="opt-btn" data-name="Contact method" data-val="Email">Email</button><button type="button" class="opt-btn" data-name="Contact method" data-val="Phone call">Phone call</button><button type="button" class="opt-btn" data-name="Contact method" data-val="WhatsApp">WhatsApp</button><button type="button" class="opt-btn" data-name="Contact method" data-val="Video call">Video call</button></div></div>
          <div class="form-path" id="path11"></div>
          <div class="step-tab" data-step="12"><span class="q-no" style="font-size:16px;border-radius:4px;width:auto;height:auto;padding:8px 16px;background:var(--crimson);">✦</span><h4>Almost there — let us know how to reach you</h4><p style="font-weight:300;font-size:14px;color:var(--muted);">Your journey designer will be in touch personally within one working day.</p><div class="row g-3 mt-1"><div class="col-6"><input type="text" name="First Name" class="step-input" placeholder="First name" required></div><div class="col-6"><input type="text" name="Last Name" class="step-input" placeholder="Last name" required></div><div class="col-12"><input type="email" name="Email" class="step-input" placeholder="Email address"></div><div class="col-12"><input type="tel" name="Phone" class="step-input" placeholder="Phone or WhatsApp number"></div><div class="col-12"><input type="text" name="Location" class="step-input" placeholder="Where are you based?"></div></div><button type="submit" class="form-submit-btn">Send My Journey Brief</button></div>
          <div class="form-success" id="formSuccess">✦ Your journey brief has been received. Your dedicated journey designer will be in touch within one working day.</div>
          <div class="form-error" id="formError">Something went wrong. Please refresh the page and try again.</div>
        </form>
      </div>
    </div>
  </div>
</section> -->

  <hr class="section-divider">
  <?php include 'footer.php' ?>

  <!-- ── SCRIPTS ── -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>