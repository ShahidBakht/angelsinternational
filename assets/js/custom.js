jQuery(
  (function ($) {
    "use strict";
    jQuery(".mean-menu").meanmenu({ meanScreenWidth: "991" });
    $(window).on("scroll", function () {
      if ($(this).scrollTop() > 150) {
        $(".main-nav").addClass("menu-shrink");
      } else {
        $(".main-nav").removeClass("menu-shrink");
      }
    });
    $(".banner-slider").owlCarousel({
      items: 1,
      loop: true,
      margin: 15,
      singleItem: true,
      nav: true,
      dots: false,
      smartSpeed: 1000,
      autoplay: false,
      autoplayTimeout: 4000,
      autoplayHoverPause: true,
      navText: [
        "<i class='bx bx-chevron-left'></i>",
        "<i class='bx bx-chevron-right'></i>",
      ],
    });
    new WOW().init();
    $(".odometer").appear(function (e) {
      var odo = $(".odometer");
      odo.each(function () {
        var countNumber = $(this).attr("data-count");
        $(this).html(countNumber);
      });
    });
    $(".review-slider").owlCarousel({
      items: 1,
      loop: true,
      margin: 15,
      singleItem: true,
      nav: false,
      dots: true,
      smartSpeed: 1000,
      autoplay: false,
      autoplayTimeout: 4000,
      autoplayHoverPause: true,
    });
    $(".review-slider-two").owlCarousel({
      loop: true,
      margin: 0,
      singleItem: true,
      nav: false,
      dots: true,
      smartSpeed: 1000,
      autoplay: false,
      autoplayTimeout: 4000,
      autoplayHoverPause: true,
      responsive: { 0: { items: 1 }, 768: { items: 2 }, 992: { items: 2 } },
    });
    $(".partner-slider").owlCarousel({
      loop: true,
      margin: 30,
      singleItem: true,
      nav: false,
      dots: false,
      smartSpeed: 1000,
      autoplay: false,
      autoplayTimeout: 4000,
      autoplayHoverPause: true,
      responsive: { 0: { items: 2 }, 768: { items: 4 }, 992: { items: 6 } },
    });
    $(".js-modal-btn").modalVideo();
    var $grid = $(".portfolio-active").isotope({
      itemSelector: ".grid-item",
      percentPosition: true,
      masonry: { columnWidth: 1 },
    });
    $(".portfolio-menu").on("click", "li", function () {
      var filterValue = $(this).attr("data-filter");
      $grid.isotope({ filter: filterValue });
    });
    $(".portfolio-menu li").on("click", function (event) {
      $(this).siblings(".active").removeClass("active");
      $(this).addClass("active");
      event.preventDefault();
    });
    $(".accordion > li:eq(0) .faq-head").addClass("active").next().slideDown();
    $(".accordion .faq-head").on("click", function (j) {
      var dropDown = $(this).closest("li").find(".faq-content");
      $(this)
        .closest(".accordion")
        .find(".faq-content")
        .not(dropDown)
        .slideUp(300);
      if ($(this).hasClass("active")) {
        $(this).removeClass("active");
      } else {
        $(this)
          .closest(".accordion")
          .find(".faq-head.active")
          .removeClass("active");
        $(this).addClass("active");
      }
      dropDown.stop(false, true).slideToggle(300);
      j.preventDefault();
    });
    $(function () {
      $(window).on("scroll", function () {
        var scrolled = $(window).scrollTop();
        if (scrolled > 500) $(".go-top").addClass("active");
        if (scrolled < 500) $(".go-top").removeClass("active");
      });
      $(".go-top").on("click", function () {
        $("html, body").animate({ scrollTop: "0" }, 500);
      });
    });
    jQuery(window).on("load", function () {
      jQuery(".loader").fadeOut(500);
    });
    $(".newsletter-form")
      .validator()
      .on("submit", function (event) {
        if (event.isDefaultPrevented()) {
          formErrorSub();
          submitMSGSub(false, "Please enter your email correctly.");
        } else {
          event.preventDefault();
        }
      });
    function callbackFunction(resp) {
      if (resp.result === "success") {
        formSuccessSub();
      } else {
        formErrorSub();
      }
    }
    function formSuccessSub() {
      $(".newsletter-form")[0].reset();
      submitMSGSub(true, "Thank you for subscribing!");
      setTimeout(function () {
        $("#validator-newsletter").addClass("hide");
      }, 4000);
    }
    function formErrorSub() {
      $(".newsletter-form").addClass("animated shake");
      setTimeout(function () {
        $(".newsletter-form").removeClass("animated shake");
      }, 1000);
    }
    
  })(jQuery)
);
function setTheme(themeName) {
  localStorage.setItem("spurx_theme", themeName);
  document.documentElement.className = themeName;
}
function toggleTheme() {
  if (localStorage.getItem("spurx_theme") === "theme-dark") {
    setTheme("theme-light");
  } else {
    setTheme("theme-dark");
  }
}
(function () {
  if (localStorage.getItem("spurx_theme") === "theme-dark") {
    setTheme("theme-dark");
    document.getElementById("slider").checked = false;
  } else {
    setTheme("theme-light");
    document.getElementById("slider").checked = true;
  }
})();
