$(document).ready(function () {
  $(".menulinks, .closeicon").hide();

  $(".menuopen").click(function () {
    $(".menulinks").toggle();
    $(".menuopen").toggle();
    $(".closeicon").toggle();
  });

  $(".closeicon").click(function () {
    $(".menulinks").toggle();
    $(".menuopen").toggle();
    $(".closeicon").toggle();
  });
});

$(window).scroll(function () {
  if ($(this).scrollTop() > 50) {
    $("header").addClass("fixed");
  } else {
    $("header").removeClass("fixed");
  }
});

// -----Country Code Selection
$(".mobile_code").intlTelInput({
  initialCountry: "us",
  separateDialCode: true,
  // utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/11.0.4/js/utils.js"
});

var swiper = new Swiper(".bannersider", {
  pagination: {
    el: ".swiper-pagination",
  },
});

var swiper = new Swiper(".fantasyfeatureslider", {
  pagination: {
    el: ".swiper-pagination",
  },
});
var swiper = new Swiper(".featureslider", {
  pagination: {
    el: ".swiper-pagination",
  },
});
