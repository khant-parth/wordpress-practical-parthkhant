jQuery(document).ready(function ($) {
  if ($(".title__slider-box").length && $(".slider__card-box").length) {
    $(".title__slider-box").slick({
      slidesToShow: 1,
      slidesToScroll: 1,
      arrows: false,
      fade: true,
      dots: true,
      infinite: false,
      asNavFor: ".slider__card-box",
    });

    $(".slider__card-box")
      .on("init afterChange", function (event, slick, currentSlide) {
        let index = currentSlide || 0;
        let totalSlides = slick.slideCount;

        let nextArrow = $(this).find(".slick-next");
        let prevArrow = $(this).find(".slick-prev");

        // next arrow (bottom)
        if (index === totalSlides - 1) {
          nextArrow.addClass("force-disabled");
        } else {
          nextArrow.removeClass("force-disabled");
        }

        // 👉 prev arrow (top)
        if (index === 0) {
          prevArrow.addClass("force-disabled");
        } else {
          prevArrow.removeClass("force-disabled");
        }
      })

      .slick({
        slidesToShow: 2,
        slidesToScroll: 1,
        vertical: true,
        asNavFor: ".title__slider-box",
        dots: false,
        arrows: true,
        infinite: false,
        focusOnSelect: true,
        adaptiveHeight: false,
        verticalSwiping: true,

        prevArrow: `<button class="slick-prev custom-arrow">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="10" viewBox="0 0 16 10" fill="none">
                <path d="M1 8.41431L8 1.41431L15 8.41431" stroke="#3E2E4D" stroke-width="2" stroke-linecap="round"/>
            </svg>
        </button>`,

        nextArrow: `<button class="slick-next custom-arrow">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="10" viewBox="0 0 16 10" fill="none">
                <path d="M1 1L8 8L15 1" stroke="#3E2E4D" stroke-width="2" stroke-linecap="round"/>
            </svg>
        </button>`,
      });
  }
});
