$(function () {
  /* MENU */
  var menuOpenBtn = document.getElementById('menuOpen');
  var menuOverlay = document.getElementById('menuOverlay');
  var menuCloseBtn = document.getElementById('menuCloseBtn');

  function closeMenu() {
    if (menuOverlay) {
      menuOverlay.classList.remove('open');
      document.documentElement.style.overflow = '';
    }
  }

  function openMenu() {
    if (menuOverlay) {
      menuOverlay.classList.add('open');
      document.documentElement.style.overflow = 'hidden';
    }
  }

  if (menuOpenBtn) {
    menuOpenBtn.addEventListener('click', openMenu);
  }

  if (menuCloseBtn) {
    menuCloseBtn.addEventListener('click', closeMenu);
  }

  document.querySelectorAll('.menu-close-x').forEach(function(el) {
    el.addEventListener('click', closeMenu);
  });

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

  document.querySelectorAll('.overlay-nav > li > a').forEach(function(link) {
    if (!link.closest('.has-sub')) {
      link.addEventListener('click', closeMenu);
    }
  });
  /* NAVBAR SCROLL */
  $(window).on("scroll.nav", function () {
    var y = $(this).scrollTop();
    $("#chNavbar").toggleClass("scrolled", y > 60);
    $("#inspireMeBtn").toggleClass("show", y > 200);
  });

  /* INSPIRE BTN */
  $("#inspireMeBtn").on("click", function () {
    $("html,body").animate({ scrollTop: 0 }, 600);
  });

  /* FADE UP */
  function checkFade() {
    var wb = $(window).scrollTop() + $(window).height();
    $(".fade-up").each(function () {
      if ($(this).offset().top < wb - 50) $(this).addClass("visible");
    });
  }
  $(window).on("scroll.fade", checkFade);
  checkFade();

  /* EXPERIENCE SLIDER */
  var $exp = $("#expSlider");
  $exp.slick({
    infinite: true,
    slidesToShow: 1,
    slidesToScroll: 1,
    centerMode: true,
    centerPadding: "26vw",
    arrows: false,
    dots: false,
    autoplay: true,
    autoplaySpeed: 3800,
    speed: 650,
    responsive: [
      { breakpoint: 900, settings: { centerPadding: "10vw" } },
      { breakpoint: 600, settings: { centerPadding: "5vw" } },
    ],
  });
  $("#expPrev").on("click", function () {
    $exp.slick("slickPrev");
  });
  $("#expNext").on("click", function () {
    $exp.slick("slickNext");
  });

  /* LIMITED DEPARTURES */
  var $nb = $("#newblog");
  $nb.slick({
    infinite: true,
    slidesToShow: 1,
    slidesToScroll: 1,
    variableWidth: true,
    arrows: false,
    dots: false,
    autoplay: true,
    autoplaySpeed: 5500,
    speed: 750,
    swipe: true,
    touchThreshold: 20,
    responsive: [
      {
        breakpoint: 768,
        settings: {
          variableWidth: false,
          centerMode: true,
          centerPadding: "5vw",
        },
      },
    ],
  });

  /* BLOG POSTS SLIDER */
  var $ps = $("#postSlider");
  $ps.slick({
    infinite: true,
    slidesToShow: 1,
    slidesToScroll: 1,
    variableWidth: true,
    arrows: false,
    dots: false,
    autoplay: true,
    autoplaySpeed: 6500,
    speed: 750,
    swipe: true,
    touchThreshold: 20,
    responsive: [
      {
        breakpoint: 768,
        settings: {
          variableWidth: false,
          centerMode: true,
          centerPadding: "4vw",
        },
      },
    ],
  });
  $("#psPrev").on("click", function () {
    $ps.slick("slickPrev");
  });
  $("#psNext").on("click", function () {
    $ps.slick("slickNext");
  });

  /* TESTIMONIALS */
  var $rv = $("#review");
  $rv.slick({
    infinite: true,
    slidesToShow: 2,
    slidesToScroll: 1,
    arrows: false,
    dots: false,
    autoplay: true,
    autoplaySpeed: 4500,
    speed: 650,
    responsive: [
      { breakpoint: 1024, settings: { slidesToShow: 1 } },
      { breakpoint: 600, settings: { slidesToShow: 1 } },
    ],
  });
  $("#rvPrev").on("click", function () {
    $rv.slick("slickPrev");
  });
  $("#rvNext").on("click", function () {
    $rv.slick("slickNext");
  });

  /* HERO VIDEO */
  var $video = document.getElementById("heroVideo");
  if ($video) {
    var pp = $video.play();
    if (pp !== undefined) pp.catch(function () {});
  }

  /* SCROLL TO NEXT SECTION */
  var heroScroll = document.getElementById("heroScroll");
  if (heroScroll) {
    heroScroll.addEventListener("click", function (e) {
      e.preventDefault();
      window.scrollBy({ top: window.innerHeight, behavior: "smooth" });
    });
  }

  /* YEAR */
  var yearEl = document.getElementById("year");
  if (yearEl) {
    yearEl.innerHTML = new Date().getFullYear();
  }
});